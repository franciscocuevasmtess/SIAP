<?php
@ini_set("display_errors","1");
@ini_set("display_startup_errors","1");

require_once("include/dbcommon.php");
header("Expires: Thu, 01 Jan 1970 00:00:01 GMT"); 

//	CSRF protection
if( !isPostRequest() )
	return;

if(!isLogged())
{ 
	return;
}
if( !Security::isAdmin() )
{
	return;
}
$nonAdminTablesArr = array();
$nonAdminTablesArr[] = "public.codigos_reloj";
$nonAdminTablesArr[] = "public.personales";
$nonAdminTablesArr[] = "public.ciudades";
$nonAdminTablesArr[] = "public.dependencias";
$nonAdminTablesArr[] = "public.contratos";
$nonAdminTablesArr[] = "public.legajos";
$nonAdminTablesArr[] = "public.tipos_legajos";
$nonAdminTablesArr[] = "public.paises";
$nonAdminTablesArr[] = "public.turnos";
$nonAdminTablesArr[] = "public.profesiones";
$nonAdminTablesArr[] = "cumpleaños";
$nonAdminTablesArr[] = "dependencias_arbol";
$nonAdminTablesArr[] = "estado_civil";
$nonAdminTablesArr[] = "funcionarios";
$nonAdminTablesArr[] = "funcionarios_codigo_reloj";
$nonAdminTablesArr[] = "funcionarios_pcd";
$nonAdminTablesArr[] = "funcionarios_por_sexo";
$nonAdminTablesArr[] = "funcionarios_profesional";
$nonAdminTablesArr[] = "funcionarios_tipo";
$nonAdminTablesArr[] = "importar_marcaciones";
$nonAdminTablesArr[] = "marcaciones";
$nonAdminTablesArr[] = "marcaciones_funcionarios";
$nonAdminTablesArr[] = "marcaciones_fechas";
$nonAdminTablesArr[] = "marcaciones_funcionarios_horas";
$nonAdminTablesArr[] = "marcaciones_informe_diario";
$nonAdminTablesArr[] = "marcaciones_informe_por_dia";
$nonAdminTablesArr[] = "marcaciones_mensuales";
$nonAdminTablesArr[] = "ocurrencias_compensacion";
$nonAdminTablesArr[] = "ocurrencias_reporte";
$nonAdminTablesArr[] = "ocurrencias_vacaciones";
$nonAdminTablesArr[] = "personales_dependencia";
$nonAdminTablesArr[] = "personales_inactivos";
$nonAdminTablesArr[] = "personales_jefes";
$nonAdminTablesArr[] = "personales_lista_nombres";
$nonAdminTablesArr[] = "turnos_actuales";
$nonAdminTablesArr[] = "turnos_funcionarios";
$nonAdminTablesArr[] = "usuarios_dependencias";
$nonAdminTablesArr[] = "personales_lista";
$nonAdminTablesArr[] = "public.anhos";
$nonAdminTablesArr[] = "public.cargos";
$nonAdminTablesArr[] = "public.compensaciones";
$nonAdminTablesArr[] = "public.configuracion";
$nonAdminTablesArr[] = "public.departamentos";
$nonAdminTablesArr[] = "public.detalle_ocurrencias";
$nonAdminTablesArr[] = "public.dias";
$nonAdminTablesArr[] = "public.estados";
$nonAdminTablesArr[] = "public.faltas";
$nonAdminTablesArr[] = "public.feriados";
$nonAdminTablesArr[] = "public.generar_compensaciones";
$nonAdminTablesArr[] = "public.horas_personales";
$nonAdminTablesArr[] = "public.instituciones_origen";
$nonAdminTablesArr[] = "public.meses";
$nonAdminTablesArr[] = "public.meses_anho";
$nonAdminTablesArr[] = "public.numeros";
$nonAdminTablesArr[] = "public.novedades";
$nonAdminTablesArr[] = "public.observaciones";
$nonAdminTablesArr[] = "public.observaciones_asistencia";
$nonAdminTablesArr[] = "public.observaciones_comisionamiento";
$nonAdminTablesArr[] = "public.ocurrencias";
$nonAdminTablesArr[] = "public.sedes";
$nonAdminTablesArr[] = "public.parametros";
$nonAdminTablesArr[] = "public.referenciales";
$nonAdminTablesArr[] = "public.relojes";
$nonAdminTablesArr[] = "public.tipo_cargos";
$nonAdminTablesArr[] = "public.tipo_feriados";
$nonAdminTablesArr[] = "public.tipo_funcionario";
$nonAdminTablesArr[] = "public.tipos_ocurrencias";
$nonAdminTablesArr[] = "public.tipos_turnos";
$nonAdminTablesArr[] = "public.usuarios";
$nonAdminTablesArr[] = "public.tolerancias";
$nonAdminTablesArr[] = "public.tolerancias_entrada";
$nonAdminTablesArr[] = "public.tolerancias_especiales";
$nonAdminTablesArr[] = "public.vacaciones";
$nonAdminTablesArr[] = "public.registro_entrada_salida_usuarios";
$nonAdminTablesArr[] = "public.idiomas";
$nonAdminTablesArr[] = "public.sexos";
$nonAdminTablesArr[] = "ocurrencias_acumulado";
$nonAdminTablesArr[] = "admin_usuarios";

$ug_connection = $cman->getForUserGroups();

$cbxNames = array('add' => array('mask' => 'A', 'rightName' => 'add')
	, 'edt' => array('mask' => 'E', 'rightName' => 'edit')
	, 'del' => array('mask' => 'D', 'rightName' => 'delete')
	, 'lst' => array('mask' => 'S', 'rightName' => 'list')
	, 'exp' => array('mask' => 'P', 'rightName' => 'export')
	, 'imp' => array('mask' => 'I', 'rightName' => 'import')
	, 'adm' => array('mask' => 'M'));

$wGroupTableName = $ug_connection->addTableWrappers( "public.talentos_permisos_uggroups" );
	
switch(postvalue("a"))
{
	case "add":
		$sql = "insert into ". $wGroupTableName ." (". $ug_connection->addFieldWrappers( "Label" ) .")"
			." values (". $ug_connection->prepareString( postvalue("name") ). ")";		
		$ug_connection->exec( $sql );

		$sql = "select max(". $ug_connection->addFieldWrappers( "GroupID") .") from ". $wGroupTableName;
		$data = $ug_connection->query( $sql )->fetchNumeric();
		
		echo printJSON( array('success' => true, 'id' => $data[0]) );
		break;
		
	case "del":
		$sql = "delete from ". $wGroupTableName ." where ". $ug_connection->addFieldWrappers("GroupID") ."=".(postvalue_number("id"));
		$ug_connection->exec( $sql );
		
		$sql = "delete from ". $ug_connection->addTableWrappers( "public.talentos_permisos_ugrights" ) 
			." where ". $ug_connection->addFieldWrappers( "GroupID" ) ."=".(postvalue_number("id"));
		$ug_connection->exec( $sql );

		// delete records from ugmembers table	
		$dataSource = Security::getUgMembersDatasource();
		$dc = new DsCommand();
		$dc->filter = DataCondition::FieldEquals( "GroupID", postvalue_number("id") ); 
		$dataSource->deleteSingle( $dc, false );
		
		echo printJSON( array('success' => true) );
		break;
		
	case "rename":
		$sql = "update ". $wGroupTableName  
			." set ". $ug_connection->addFieldWrappers( "Label" ) ."=". $ug_connection->prepareString( postvalue("name") )
			." where ". $ug_connection->addFieldWrappers( "GroupID" ) ."=".(postvalue_number("id"));
		$ug_connection->exec( $sql );
		
		echo printJSON( array('success' => true) );
		break;
	
	// @deprecated 
	// see ug_rights
	case 'saveRights':
		$error = '';
		if( postvalue('state') )
		{	
			$allRights = array();
			$sql = "select ". $ug_connection->addFieldWrappers( "GroupID" ) 
				.", ". $ug_connection->addFieldWrappers( "TableName" ) 
				.", ". $ug_connection->addFieldWrappers( "AccessMask" ) ." from ". $wGroupTableName;
			
			$qResult = $ug_connection->query( $sql );
			// don't use fetchAssoc! because of ORACLE and PostgreSQL
			while( $rightsRow = $qResult->fetchNumeric() )
			{
				$allRights[] = $rightsRow;
			}
			
			$wRightsTableName = $ug_connection->addTableWrappers( "public.talentos_permisos_ugrights" );
			
			$delGroupId = 0;
			$state = my_json_decode( postvalue('state') );
			// delete all extra permissions from db
			foreach($allRights as $i => $rightValue)
			{
				$groupIDInt = (int) $rightValue[0];
				
				if($groupIDInt == $delGroupId)
					continue;
					
				//delete all extra permissions for group
				if( !array_key_exists($groupIDInt, $state) )
				{
					$sql = "delete from ". $wRightsTableName 
						." where ". $ug_connection->addFieldWrappers( "GroupID" ) ."=". $groupIDInt;
					$ug_connection->exec( $sql );
				}
				//delete all extra permissions for table in group
				else if(!array_key_exists(GetTableId($data[1]), $state[$groupIDInt]))
				{
					$sql = "delete from ". $wRightsTableName 
						." where ". $ug_connection->addFieldWrappers( "GroupID" ) ."=". $groupIDInt 
						." and ". $ug_connection->addFieldWrappers( "TableName" ) ."=".$ug_connection->prepareString( html_special_decode($data[1]) );				
					$ug_connection->exec( $sql );
				}
			}
			
			$realTables = GetRealValues();
			foreach ($state as $groupId => $groupRights)
			{
				foreach ($groupRights as $table => $mask)
				{
					if( !array_key_exists($table, $realTables) )
						continue;
					
					$ins = true;
					foreach($allRights as $i => $rightValue)
					{	
						if($rightValue[0] == $groupId && $rightValue[1] == $realTables[$table])	
						{
							$ins = false;
							if($data[2]!= $mask)
							{
								$sql ="update". $wRightsTableName 
									." set ". $ug_connection->addFieldWrappers( "AccessMask" ) ."=". $ug_connection->prepareString( $mask )
									." where ". $ug_connection->addFieldWrappers( "GroupID" ) ."=". $groupId 
									." and ". $ug_connection->addFieldWrappers( "TableName" ) ."=". $ug_connection->prepareString( html_special_decode($realTables[$table]) );
								$ug_connection->exec( $sql );
							}
						}
					}
					if($ins)
					{
						$sql = "insert into ". $wRightsTableName
							." (". $ug_connection->addFieldWrappers( "TableName" ) 
							.", ". $ug_connection->addFieldWrappers( "GroupID" ) 
							.", ". $ug_connection->addFieldWrappers( "AccessMask" ) .") " 
							."values (". $ug_connection->prepareString(html_special_decode($realTables[$table])) .", ". $groupId .", ". $ug_connection->prepareString($mask)  .")";
						$ug_connection->exec( $sql );
					}
					
					$error = $ug_connection->lastError();
				}
			}
		}
		
		getJSONResult($error);
		break;
}

function GetTableId($name)
{
	$tbls = GetRealValues();
	for($i = 0;$i < count($tbls); $i++)
	{
		if($tbls[$i] == $name)
			return $i;
	}
	return -1;
}

/**
 * GetRealValues
 * Form array with real users or tables names
 * @return {array} array of reaf names
 */
function GetRealValues()
{
	$result = array();
	if(postvalue('realValues'))
		$realValues = my_json_decode(postvalue('realValues'));
		foreach ($realValues as $key =>$value)
			$result[$key] = $value;
	return $result;
}

/**
 * getJSONResult
 * Form result as a JSON object according of errors
 * @param {string} list of errors
 */
function getJSONResult($error)
{
	$result['success'] = $error == '';
	$result['error'] = $error;	
	echo printJSON($result);
}