<?php
class DB
{
	public static function CurrentConnection()
	{
		global $currentConnection;
		return $currentConnection ? $currentConnection : DB::DefaultConnection();
	}

	public static function CurrentConnectionId()
	{
		$conn = DB::CurrentConnection();
		return $conn->connId;
	}

	public static function DefaultConnection()
	{
		global $cman;
		return $cman->getDefault();
	}

	public static function ConnectionByTable( $table )
	{
		global $cman;
		return $cman->byTable($table);
	}

	public static function ConnectionByName( $name )
	{
		global $cman;
		return $cman->byName( $name );
	}

	public static function SetConnection( $connection )
	{
		global $currentConnection;
		if ( is_string( $connection ) )
		{
			$currentConnection = DB::ConnectionByName( $connection );
		}
		else if ( is_a($connection, 'Connection') ) {
		 	$currentConnection = $connection;
		}
	}

	public static function LastId()
	{
		return DB::CurrentConnection()->getInsertedId();
	}

	public static function Query( $sql )
	{
		return DB::CurrentConnection()->querySilent( $sql );
	}

	public static function Exec( $sql )
	{
		return DB::CurrentConnection()->execSilent( $sql ) != NULL;
	}

	public static function LastError()
	{
		return DB::CurrentConnection()->lastError();
	}
	/**
	 * @param Array $userOrders array("field1", "field2") -> ORDER BY field1, field2
	 * array( array( "field1", "d" ), "field2" ) -> ORDER BY field1 DESC, field2
	 * array( array( "field1", "a" ), array( "field2", "d" ) ) -> ORDER BY field1 ASC, field2 DESC
	*/
	public static function Select( $table, $userConditions = array(), $userOrders = array() )
	{
		$dataSource = getDbTableDataSource( $table, DB::CurrentConnectionId() );
		if( !$dataSource )
			return false;

		$dc = new DsCommand();
		$dc->filter = DB::_createFilterCondition( $userConditions );
		$dc->order = array();

		foreach( $userOrders as $userOrder ){
			if( is_array( $userOrder ) ){
				$orderClause = array( "column" => $userOrder[0] );
				$dir = $userOrder[1];
				switch ( $dir ) {
					case "a":
						$orderClause["dir"] = "ASC";
						break;
					case "d":
						$orderClause["dir"] = "DESC";
						break;
				}
			}
			else
				$orderClause = array( "column" => $userOrder );

			$dc->order[] = $orderClause;
		}
		$queryResult = $dataSource->getList( $dc );
		return $queryResult;
	}

	public static function SelectValue( $field, $table, $userConditions = array(), $order = array() ){
		$rs = DB::Select( $table, $userConditions, $order );
		if( !$rs )
			return false;
		$data = $rs->fetchAssoc();
		if( $data[ $field ] )
			return $data[ $field ];
		return false;
	}

	public static function Delete($table, $userConditions = array() )
	{
		$dataSource = getDbTableDataSource( $table, DB::CurrentConnectionId() );
		if( !$dataSource )
			return false;

		$dc = new DsCommand();
		$dc->filter = DB::_createFilterCondition( $userConditions );
		$prep = $dataSource->prepareSQL( $dc );
		if( $prep["where"] == "" )
			return false;
		$ret = $dataSource->deleteSingle( $dc, false );
		return $ret;
	}

	public static function Insert($table, $data)
	{
		$dataSource = getDbTableDataSource( $table, DB::CurrentConnectionId() );
		if( !$dataSource ) {
			return false;
		}
		$dc = new DsCommand();
		$dc->values = $data;
		$result = $dataSource->insertSingle( $dc );
		return !!$result;
	}

	public static function Update($table, $data, $userConditions)
	{
		$dataSource = getDbTableDataSource( $table, DB::CurrentConnectionId() );
		if( !$dataSource ) {
			return false;
		}
		if( !$userConditions ) {
			return false;
		}
		$dc = new DsCommand();
		$dc->values = $data;
		$dc->filter = DB::_createFilterCondition( $userConditions );
		$result = $dataSource->updateSingle( $dc, false );
		return !!$result;
	}

	public static function Count( $table, $userConditions = array() ){
		$dataSource = getDbTableDataSource( $table, DB::CurrentConnectionId() );
        if( !$dataSource )
            return false;
        $dc = new DsCommand();
        $dc->filter = DB::_createFilterCondition( $userConditions );
        $count = $dataSource->getCount( $dc );
        return $count;
	}
	protected static function _createFilterCondition( $userConditions )
	{
		if( !is_array( $userConditions ) ) {
			return DataCondition::SQLCondition( $userConditions );
		}

		$conditions = array();
		foreach($userConditions as $fieldName => $value)
		{
			if ( is_null($value) ) {
				$conditions[] = DataCondition::FieldIs( $fieldName, dsopEMPTY, '' );
			} else {
				$conditions[] = DataCondition::FieldEquals( $fieldName, $value );
			}
		}
		return DataCondition::_And( $conditions );
	}


	/**
	 * @param Array blobs
	 * @param String dalSQL
	 * @param Array tableinfo
	 */
	protected static function _execSilentWithBlobProcessing($blobs, $dalSQL, $tableinfo, $autoincField = null)
	{
		$blobTypes = array();
		if( DB::CurrentConnection()->dbType == nDATABASE_Informix )
		{
			foreach( $blobs as $fname => $fvalue )
			{
				$blobTypes[ $fname ] = $tableinfo[ $fname ]["type"];
			}
		}

		DB::CurrentConnection()->execSilentWithBlobProcessing( $dalSQL, $blobs, $blobTypes, $autoincField );
	}

	protected static function _prepareValue($value, $type)
	{
		if ( is_null($value) )
			return "NULL";

		if( DB::CurrentConnection()->dbType == nDATABASE_Oracle || DB::CurrentConnection()->dbType == nDATABASE_DB2 || DB::CurrentConnection()->dbType == nDATABASE_Informix )
		{
			if( IsBinaryType($type) )
			{
				if( DB::CurrentConnection()->dbType == nDATABASE_Oracle )
					return "EMPTY_BLOB()";

				return "?";
			}

			if( DB::CurrentConnection()->dbType == nDATABASE_Informix  && IsTextType($type) )
				return "?";
		}

		if( IsNumberType($type) && !is_numeric($value) )
		{
			$value = trim($value);
			$value = str_replace(",", ".", $value);
			if ( !is_numeric($value) )
				return "NULL";
		}

		if( IsDateFieldType($type) || IsTimeType($type) )
		{
			if( !$value )
				return "NULL";

			// timestamp
			if ( is_int($value) )
			{
				if ( IsDateFieldType($type) )
				{
					$value = getYMDdate($value) . " " . getHISdate($value);
				}
				else if ( IsTimeType($type) )
				{
					$value = getHISdate($value);
				}
			}

			return DB::CurrentConnection()->addDateQuotes( $value );
		}

		if( NeedQuotes($type) )
			return DB::CurrentConnection()->prepareString( $value );

		return $value;
	}

	/**
	 * 	Find table info stored in the project file
	 *
	 */
	public static function _findDalTable( $table, $conn = null )
	{
		global $dalTables;
		if( !$conn )
			$conn = DB::CurrentConnection();
		$tableName = $conn->getTableNameComponents( $table );

		DB::_fillTablesList( $conn );

		//	exact match
		foreach( $dalTables[$conn->connId] as $t ) {
			if( ( !$tableName["schema"] || $t["schema"] == $tableName["schema"] )
				&& $t["name"] == $tableName["table"] )
				return $t;
		}

		//	case-insensitive
		$tableName["schema"] = strtoupper( $tableName["schema"] );
		$tableName["table"] = strtoupper( $tableName["table"] );

		foreach( $dalTables[$conn->connId] as $t )
		{
			if( ( !$tableName["schema"] || strtoupper( $t["schema"] ) == $tableName["schema"] )
				&& strtoupper( $t["name"] ) == $tableName["table"] )
				return $t;
		}
		return null;
	}

	/**
	 * 	Get list of table field names and types
	 *	Check tables stored in the project first, then fetch it from the database.
	 *
	 */
	public static function _getTableInfo($table, $connId = null )
	{
		global $dal_info, $tableinfo_cache, $cman;
		if( !$connId )
			$connId = DB::CurrentConnectionId();

		//	prepare cache
		if( !isset($tableinfo_cache[ $connId ] ) )
			$tableinfo_cache[ $connId ] = array();

		$tableInfo = array();


		$tableDescriptor = DB::_findDalTable( $table, $cman->byId( $connId ) );

		if ( $tableDescriptor )
		{
			importTableInfo( $tableDescriptor["varname"] );

			$tableInfo["fields"] = $dal_info[ $tableDescriptor["varname"] ];

			if( $tableDescriptor["schema"] )
				$tableInfo["fullName"] = $tableDescriptor["schema"] . "." . $tableDescriptor["name"];
			else
				$tableInfo["fullName"] = $tableDescriptor["name"];
		}
		else
		{
			//	check cache first
			if( isset($tableinfo_cache[ $connId ][ $table ] ) )
				return $tableinfo_cache[ $connId ][ $table ];

			//	fetch table info from the database
			$helpSql = "select * from " . DB::CurrentConnection()->addTableWrappers( $table ) . " where 1=0";

			$tableInfo["fullName"] = $table;
			$tableInfo["fields"] = array();

			// in case getFieldsList throws error
			$tableinfo_cache[ $connId ][ $table ] = false;

			$fieldList = DB::CurrentConnection()->getFieldsList($helpSql);
			foreach ($fieldList as $f )
			{
				$tableInfo["fields"][ $f["fieldname"] ] = array( "type" => $f["type"], "name" => $f["fieldname"] );
			}
			$tableinfo_cache[ $connId ][ $table ] = $tableInfo;
		}

		return $tableInfo;
	}


	protected static function _fillTablesList( $conn )
	{
		global $dalTables;
		if( !$conn )
			$conn = DB::CurrentConnection();
		if( isset($dalTables[ $conn->connId ]) )
			return;
		$dalTables[ $conn->connId ] = array();
		if( "dbtalentos_at_192_168_70_223" == $conn->connId )
		{
			$dalTables[$conn->connId][] = array("name" => "anhos", "varname" => "dbtalentos_at_192_168_70_223_public_anhos", "altvarname" => "anhos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "cargos", "varname" => "dbtalentos_at_192_168_70_223_public_cargos", "altvarname" => "cargos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "ciudades", "varname" => "dbtalentos_at_192_168_70_223_public_ciudades", "altvarname" => "ciudades", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "codigos_reloj", "varname" => "dbtalentos_at_192_168_70_223_public_codigos_reloj", "altvarname" => "codigos_reloj", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "compensaciones", "varname" => "dbtalentos_at_192_168_70_223_public_compensaciones", "altvarname" => "compensaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "compensaciones_completas", "varname" => "dbtalentos_at_192_168_70_223_public_compensaciones_completas", "altvarname" => "compensaciones_completas", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "compensaciones_detalles", "varname" => "dbtalentos_at_192_168_70_223_public_compensaciones_detalles", "altvarname" => "compensaciones_detalles", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "configuracion", "varname" => "dbtalentos_at_192_168_70_223_public_configuracion", "altvarname" => "configuracion", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "contratos", "varname" => "dbtalentos_at_192_168_70_223_public_contratos", "altvarname" => "contratos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "departamentos", "varname" => "dbtalentos_at_192_168_70_223_public_departamentos", "altvarname" => "departamentos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "dependencias", "varname" => "dbtalentos_at_192_168_70_223_public_dependencias", "altvarname" => "dependencias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "designaciones", "varname" => "dbtalentos_at_192_168_70_223_public_designaciones", "altvarname" => "designaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "detalle_ocurrencias", "varname" => "dbtalentos_at_192_168_70_223_public_detalle_ocurrencias", "altvarname" => "detalle_ocurrencias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "dias", "varname" => "dbtalentos_at_192_168_70_223_public_dias", "altvarname" => "dias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "estados", "varname" => "dbtalentos_at_192_168_70_223_public_estados", "altvarname" => "estados", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "faltas", "varname" => "dbtalentos_at_192_168_70_223_public_faltas", "altvarname" => "faltas", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "feriados", "varname" => "dbtalentos_at_192_168_70_223_public_feriados", "altvarname" => "feriados", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "generar_compensaciones", "varname" => "dbtalentos_at_192_168_70_223_public_generar_compensaciones", "altvarname" => "generar_compensaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "horas_funcionarios", "varname" => "dbtalentos_at_192_168_70_223_public_horas_funcionarios", "altvarname" => "horas_funcionarios", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "horas_personales", "varname" => "dbtalentos_at_192_168_70_223_public_horas_personales", "altvarname" => "horas_personales", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "idiomas", "varname" => "dbtalentos_at_192_168_70_223_public_idiomas", "altvarname" => "idiomas", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "instituciones_origen", "varname" => "dbtalentos_at_192_168_70_223_public_instituciones_origen", "altvarname" => "instituciones_origen", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "legajos", "varname" => "dbtalentos_at_192_168_70_223_public_legajos", "altvarname" => "legajos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "marcaciones_observaciones", "varname" => "dbtalentos_at_192_168_70_223_public_marcaciones_observaciones", "altvarname" => "marcaciones_observaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "meses", "varname" => "dbtalentos_at_192_168_70_223_public_meses", "altvarname" => "meses", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "meses_anho", "varname" => "dbtalentos_at_192_168_70_223_public_meses_anho", "altvarname" => "meses_anho", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "novedades", "varname" => "dbtalentos_at_192_168_70_223_public_novedades", "altvarname" => "novedades", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "numeros", "varname" => "dbtalentos_at_192_168_70_223_public_numeros", "altvarname" => "numeros", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "observaciones", "varname" => "dbtalentos_at_192_168_70_223_public_observaciones", "altvarname" => "observaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "observaciones_asistencia", "varname" => "dbtalentos_at_192_168_70_223_public_observaciones_asistencia", "altvarname" => "observaciones_asistencia", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "observaciones_comisionamiento", "varname" => "dbtalentos_at_192_168_70_223_public_observaciones_comisionamiento", "altvarname" => "observaciones_comisionamiento", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "ocurrencias", "varname" => "dbtalentos_at_192_168_70_223_public_ocurrencias", "altvarname" => "ocurrencias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "ocurrencias_acumulado", "varname" => "dbtalentos_at_192_168_70_223_public_ocurrencias_acumulado", "altvarname" => "ocurrencias_acumulado", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "paises", "varname" => "dbtalentos_at_192_168_70_223_public_paises", "altvarname" => "paises", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "parametros", "varname" => "dbtalentos_at_192_168_70_223_public_parametros", "altvarname" => "parametros", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "personales", "varname" => "dbtalentos_at_192_168_70_223_public_personales", "altvarname" => "personales", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "profesiones", "varname" => "dbtalentos_at_192_168_70_223_public_profesiones", "altvarname" => "profesiones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "referenciales", "varname" => "dbtalentos_at_192_168_70_223_public_referenciales", "altvarname" => "referenciales", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "registro_entrada_salida_usuarios", "varname" => "dbtalentos_at_192_168_70_223_public_registro_entrada_salida_usuarios", "altvarname" => "registro_entrada_salida_usuarios", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "registros_entrada_salida", "varname" => "dbtalentos_at_192_168_70_223_public_registros_entrada_salida", "altvarname" => "registros_entrada_salida", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "relojes", "varname" => "dbtalentos_at_192_168_70_223_public_relojes", "altvarname" => "relojes", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "roles", "varname" => "dbtalentos_at_192_168_70_223_public_roles", "altvarname" => "roles", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "sedes", "varname" => "dbtalentos_at_192_168_70_223_public_sedes", "altvarname" => "sedes", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "sexos", "varname" => "dbtalentos_at_192_168_70_223_public_sexos", "altvarname" => "sexos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "siap_auditoria_audit", "varname" => "dbtalentos_at_192_168_70_223_public_siap_auditoria_audit", "altvarname" => "siap_auditoria_audit", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tipo_cargos", "varname" => "dbtalentos_at_192_168_70_223_public_tipo_cargos", "altvarname" => "tipo_cargos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tipo_feriados", "varname" => "dbtalentos_at_192_168_70_223_public_tipo_feriados", "altvarname" => "tipo_feriados", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tipo_funcionario", "varname" => "dbtalentos_at_192_168_70_223_public_tipo_funcionario", "altvarname" => "tipo_funcionario", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tipos_legajos", "varname" => "dbtalentos_at_192_168_70_223_public_tipos_legajos", "altvarname" => "tipos_legajos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tipos_ocurrencias", "varname" => "dbtalentos_at_192_168_70_223_public_tipos_ocurrencias", "altvarname" => "tipos_ocurrencias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tipos_turnos", "varname" => "dbtalentos_at_192_168_70_223_public_tipos_turnos", "altvarname" => "tipos_turnos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tolerancias", "varname" => "dbtalentos_at_192_168_70_223_public_tolerancias", "altvarname" => "tolerancias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tolerancias_entrada", "varname" => "dbtalentos_at_192_168_70_223_public_tolerancias_entrada", "altvarname" => "tolerancias_entrada", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tolerancias_especiales", "varname" => "dbtalentos_at_192_168_70_223_public_tolerancias_especiales", "altvarname" => "tolerancias_especiales", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "turnos", "varname" => "dbtalentos_at_192_168_70_223_public_turnos", "altvarname" => "turnos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "usuarios", "varname" => "dbtalentos_at_192_168_70_223_public_usuarios", "altvarname" => "usuarios", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "vacaciones", "varname" => "dbtalentos_at_192_168_70_223_public_vacaciones", "altvarname" => "vacaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "permisos_funcionarios", "varname" => "dbtalentos_at_192_168_70_223_rrhh_permisos_permisos_funcionarios", "altvarname" => "permisos_funcionarios", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "rrhh_permisos", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "tipos_referencia_presentacion", "varname" => "dbtalentos_at_192_168_70_223_rrhh_permisos_tipos_referencia_presentacion", "altvarname" => "tipos_referencia_presentacion", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "rrhh_permisos", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "decision_regla", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_decision_regla", "altvarname" => "decision_regla", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "parametro_definicion", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_parametro_definicion", "altvarname" => "parametro_definicion", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "regla_definicion", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_regla_definicion", "altvarname" => "regla_definicion", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "valor_parametro", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_valor_parametro", "altvarname" => "valor_parametro", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
			$dalTables[$conn->connId][] = array("name" => "version_reglas", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_version_reglas", "altvarname" => "version_reglas", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
		}
	}

	public static function PrepareConnectionSQL( $conn, $sql,
		$arg1 = null,
		$arg2 = null,
		$arg3 = null,
		$arg4 = null,
		$arg5 = null,
		$arg6 = null,
		$arg7 = null,
		$arg8 = null,
		$arg9 = null,
		$arg10 = null ) {

		$prevConn = DB::CurrentConnection();
		DB::SetConnection( $conn );
		$result = DB::PrepareSQL( $sql, $arg1, $arg2, $arg3, $arg4, $arg5, $arg6, $arg7, $arg8, $arg9, $arg10 );
		DB::SetConnection( $prevConn );
		return $result;
	}

	public static function PrepareSQL( $sql )
	{
		$args = func_get_args();

		$conn = DB::CurrentConnection();

		$tokens = DB::scanTokenString($sql);

		$replacements = array();
		// build array of replacements in this format:
		//	"offset" => position in the string where replacement should be done
		//  "len" => length of original substring to cut out
		//  "insert" => string to insert in place of cut out

		foreach ($tokens["matches"] as $i => $match) {
			$offset = $tokens["offsets"][$i];
			$token = $tokens["tokens"][$i];

			$repl = array(
				"offset" => $offset,
				"len" => strlen($match)
			);

			$val = "";
			if (is_numeric($token) && count( $args ) > $token) {
				$val = $args[(int)$token];
			} else {
				$val = RunnerContext::getValue($token);
			}


			/**
			 * Don't ever dare to alter this code!
			 * Everything outside quotes must be converted to number to avoid SQL injection
			 */
			 $inQuotes = $conn->positionQuoted( $sql, $offset );
			 if( is_array( $val ) ) {
				$_values = array();
				foreach( $val as $v ) {
					if ( $inQuotes ) {
						$_values[] = '\''.$conn->addSlashes( $v ).'\'';
					} else {
						$_values[] = DB::prepareNumberValue( $v );
					}
				}
				$glued = implode( ",", $_values );
				$repl["insert"] = $inQuotes ? substr( $glued, 1, strlen( $glued ) - 2 ) : $glued;
			} else {
				if( $inQuotes ) {
					$repl["insert"] = $conn->addSlashes( $val );
				} else {
					$repl["insert"] = DB::prepareNumberValue( $val );
				}
			}

			$replacements[] = $repl;
		}

		//	do replacements
		return RunnerContext::doReplacements( $sql, $replacements );
	}

	/**
	 *	@return Array
	 */
	public static function readSQLTokens( $sql )
	{
		$arr = DB::scanTokenString( $sql );
		return $arr["tokens"];
	}

	/**
	 *	@return Array
	 */
	public static function readMasterTokens( $sql )
	{
		$masterTokens = array();

		$allTokens = DB::readSQLTokens( $sql );
		foreach ( $allTokens as $key => $token )
		{
			$dotPos = strpos(  $token, "." );
			if( $dotPos !== FALSE && strtolower( substr( $token, 0, $dotPos ) ) == "master")
			{
				$masterTokens[] = $token;
			}
		}

		return $masterTokens;
	}

	/**
	 *	Scans SQL string, finds all tokens. Returns three arrays - 'tokens', 'matches' and 'offsets'
	 *  Offsets are positions of corresponding 'matches' items in the string
	 *  Example:
	 *  insert into table values (':aaa', :old.bbb, ':{master.order date}')
	 *  tokens: ["aaa", "old.bbb", "master.order date"]
	 *  matches: [":aaa", ":old.bbb", ":{master.order date}"]
	 *  offsets: [28, 35, 46]
	 *
	 *	Exceptions for tokens without {}
	 *	1. shouldn't start with number
	*		:62aaa
	 *	2. shouldn't follow letter
	 *		x:aaa
	 *	3. shouldn't follow :
	 *		::aaa
	 *
 	 *	@return Array [ "tokens" => Array, "matches" => Array, "offsets" => Array ]
	 */
	public static function scanTokenString($sql)
	{
		$tokens = array();
		$offsets = array();
		$matches = array();

		//	match aaa, old.bbb, master.order date from:
		//	insert into table values (':aaa', :old.bbb, ':{master.order date}')

		$pattern = '/(?:[^\w\:]|^)(\:([a-zA-Z_]{1}[\w\.]*))|\:\{([^\:]*?)\}|(?:[^\w\:]|^)(\:([1-9]+[0-9]*))/';

		$result = findMatches($pattern, $sql);
		foreach ($result as $m) {
			if ($m["submatches"][0] != "") {
				// first variant, no {}
				$matches[] = $m["submatches"][0];
				$tokens[] = $m["submatches"][1];
				$offsets[] = $m["offset"] + strpos($m["match"], $m["submatches"][0]);
			} else if ($m["submatches"][2] != "") {
				// second variant, in {}
				$matches[] = $m["match"];
				$tokens[] = $m["submatches"][2];
				$offsets[] = $m["offset"];
			} else if ($m["submatches"][3] != "") {
				// third variant, numeric like (:1, ':2')
				$matches[] = $m["submatches"][3];
				$tokens[] = $m["submatches"][4];
				$offsets[] = $m["offset"] + strpos($m["match"], $m["submatches"][3]);
			}
		}

		return array("tokens" => $tokens, "matches" => $matches, "offsets" => $offsets);
	}

	public static function scanNewTokenString($sql)
	{
		$tokens = array();
		$offsets = array();
		$matches = array();

		//	match aaa, old.bbb, master.order date from:
		//	insert into table values (':aaa', :old.bbb, ':{master.order date}')

		$pattern = "/\\\${[^\\s\{\\}]+}/";


		$result = findMatches($pattern, $sql);
		foreach ($result as $m) {
			$match = $m["match"];
			if ( $match != "" ) {
				$matches[] = $match;
				$tokens[] = substr( $match, 2, strlen( $match ) - 3 );
				$offsets[] = $m["offset"];
			}
		}

		return array("tokens" => $tokens, "matches" => $matches, "offsets" => $offsets);
	}


	public static function prepareNumberValue( $value )
	{
		$strvalue = str_replace( ",", ".", (string)$value );
		if( is_numeric($strvalue) )
			return $strvalue;
		return 0;
	}

	public static function Lookup( $sql ) {
		$result = DB::Query( $sql );
		if( !$result ) {
			return null;
		}
		$data = $result->fetchNumeric();
		if( !$data ) {
			return null;
		}
		return $data[0];
	}

	public static function DBLookup( $sql ) {
		return DB::Lookup( $sql );
	}

}

?>