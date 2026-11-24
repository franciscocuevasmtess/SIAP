<?php
class ConnectionManager_Base
{
	/**
	 * Cached Connection objects
	 * @type Array
	 */
	protected $cache = array();

	/**
	 * Project connections data
	 * @type Array
	 */
	protected $_connectionsData;

	/**
	 * Project connections data
	 * @type Array
	 */
	protected $_connectionsIdByName = array();


	/**
	 * An array storing the correspondence between project
	 * datasource tables names and connections ids
	 * @type Array
	 */
	protected $_tablesConnectionIds;


	/**
	 * @constructor
	 */
	function __construct()
	{
		$this->_setConnectionsData();
		$this->_setTablesConnectionIds();
	}

	/**
	 * Get connection id by the table name
	 * @param String tName
	 * @return Connection
	 */
	public function getTableConnId( $tName )
	{
		return $this->_tablesConnectionIds[ $tName ];
	}


	/**
	 * Get connection object by the table name
	 * @param String tName
	 * @return Connection
	 */
	public function byTable( $tName )
	{
		$connId = $this->_tablesConnectionIds[ $tName ];
		if( !$connId )
			return $this->getDefault();
		return $this->byId( $connId );
	}

	/**
	 * Get connection object by the connection name
	 * @param String connName
	 * @return Connection
	 */
	public function byName( $connName )
	{
		$connId = $this->getIdByName( $connName );
		if( !$connId )
			return $this->getDefault();
		return $this->byId( $connId );
	}

	/**
	 * Get connection id by the connection name
	 * @param String connName
	 * @return String
	 */
	protected function getIdByName( $connName )
	{
		return $this->_connectionsIdByName[ $connName ];
	}

	/**
	 * Get connection object by the connection id
	 * @param String connId
	 * @return Connection
	 */
	public function byId( $connId )
	{
		if( !isset( $this->cache[ $connId ] ) ) {
			$conn = $this->getConnection( $connId );
			if( !$conn ) {
				global $restApis;
				$conn = $restApis->getConnection( $connId );
			}
			if( !$conn ) {
				$conn = $this->getDefault();
			}
			$this->cache[ $connId ] = $conn;
		}

		return $this->cache[ $connId ];
	}

	/**
	 * Get the default db connection class
	 * @return Connection
	 */
	public function getDefault()
	{
		return $this->byId( "dbtalentos_at_192_168_70_223" );
	}

	/**
	 * Get the default db connection id
	 * @return String
	 */
	public function getDefaultConnId()
	{
		return "dbtalentos_at_192_168_70_223";
	}



	/**
	 * Get the users table db connection
	 * @return Connection
	 */
	public function getForLogin() {
		return $this->byId( $this->getLoginConnId() );
	}

	public function getLoginConnId() {
		$db = &Security::dbProvider();		
		if( $db ) {
			return $db["table"]["connId"];
		}
		return "";
	}


	/**
	 * Get the log table db connection
	 * @return Connection
	 */
	public function getForAudit()
	{
		return $this->byId( "dbtalentos_at_192_168_70_223" );
	}

	/**
	 * Get the locking table db connection
	 * @return Connection
	 */
	public function getForLocking()
	{
		return $this->byId( "dbtalentos_at_192_168_70_223" );
	}

	/**
	 * Get the 'ug_groups' table db connection
	 * @return Connection
	 */
	public function getForUserGroups() {
		return $this->byId( $this->getUserGroupsConnId() );
	}

	public function getUserGroupsConnId() {
		return "dbtalentos_at_192_168_70_223";
	}

	/**
	 * Get the saved searches table db connection
	 * @return Connection
	 */
	public function getForSavedSearches()
	{
		return $this->byId( $this->getSavedSearchesConnId() );
	}
	
	/**
	 * Get the saved searches table db connection
	 * @return Connection
	 */
	public function getSavedSearchesConnId()
	{
		return "dbtalentos_at_192_168_70_223";
	}	

	/**
	 * Get the webreports tables db connection
	 * @return Connection
	 */
	public function getForWebReports() 
	{
		return $this->byId( $this->getSavedSearchesConnId() );
	}

	/**
	 * Get the webreports tables db connection id
	 * @return String
	 */
	public function getWebReportsConnId() {
		return "dbtalentos_at_192_168_70_223";
	}	
	
	/**
	 * @param String connId
	 * @return Connection
	 */
	protected function getConnection( $connId )
	{
		return false;
	}

	public function getConectionsIds()
	{
		$connectionsIds = array();
		foreach ($this->_connectionsData as $connId => $data) {
			$connectionsIds[] = $connId;
		}

		return $connectionsIds;
	}

	/**
	 * Set the data representing the project's
	 * db connection properties
	 */
	protected function _setConnectionsData()
	{
        return null;
	}

	/**
	 * Set the data representing the correspondence between
	 * the project's table names and db connections
	 */
	protected function _setTablesConnectionIds()
	{
		$connectionsIds = array();
		$connectionsIds["public.codigos_reloj"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.personales"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.ciudades"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.dependencias"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.contratos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.legajos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tipos_legajos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.paises"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.turnos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.profesiones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["cumpleaños"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["dependencias_arbol"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["estado_civil"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["funcionarios"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["funcionarios_codigo_reloj"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["funcionarios_pcd"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["funcionarios_por_sexo"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["funcionarios_profesional"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["funcionarios_tipo"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["importar_marcaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["marcaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["marcaciones_funcionarios"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["marcaciones_fechas"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["marcaciones_funcionarios_horas"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["marcaciones_informe_diario"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["marcaciones_informe_por_dia"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["marcaciones_mensuales"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["ocurrencias_compensacion"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["ocurrencias_reporte"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["ocurrencias_vacaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["personales_dependencia"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["personales_inactivos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["personales_jefes"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["personales_lista_nombres"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["turnos_actuales"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["turnos_funcionarios"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["usuarios_dependencias"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["personales_lista"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.anhos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.cargos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.compensaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.configuracion"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.departamentos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.detalle_ocurrencias"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.dias"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.estados"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.faltas"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.feriados"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.generar_compensaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.horas_personales"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.instituciones_origen"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.meses"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.meses_anho"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.numeros"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.novedades"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.observaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.observaciones_asistencia"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.observaciones_comisionamiento"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.ocurrencias"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.sedes"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.parametros"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.referenciales"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.relojes"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tipo_cargos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tipo_feriados"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tipo_funcionario"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tipos_ocurrencias"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tipos_turnos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.usuarios"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tolerancias"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tolerancias_entrada"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tolerancias_especiales"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.vacaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.registro_entrada_salida_usuarios"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.idiomas"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.sexos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["ocurrencias_acumulado"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["admin_usuarios"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["marcaciones_resumen_general"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.designaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["turnos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["contratos"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["usuarios"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["designaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.compensaciones_completas"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.compensaciones_detalles"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.siap_auditoria_audit"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.roles"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["rrhh_permisos.permisos_funcionarios"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["rrhh_permisos.tipos_referencia_presentacion"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["vacacion"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.tipos_ocurrencias_vacaciones"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.legajos_funcionarios"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["public.legajos_admin"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["rrhh_permisos.permisos_pendiente_aprobacion_jefe"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["siap_calculo.version_reglas"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["siap_calculo.valor_parametro"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["siap_calculo.decision_regla"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["siap_calculo.parametro_definicion"] = "dbtalentos_at_192_168_70_223";
		$connectionsIds["siap_calculo.regla_definicion"] = "dbtalentos_at_192_168_70_223";

		$this->_tablesConnectionIds = &$connectionsIds;
	}

	/**
	 * Check if It's possible to add to one table's sql query
	 * an sql subquery to another table.
	 * Access doesn't support subqueries from the same table as main.
	 * @param String dataSourceTName1
	 * @param String dataSourceTName2
	 * @return Boolean
	 */
	public function checkTablesSubqueriesSupport( $dataSourceTName1, $dataSourceTName2 )
	{
		$connId1 = $this->_tablesConnectionIds[ $dataSourceTName1 ];
		$connId2 = $this->_tablesConnectionIds[ $dataSourceTName2 ];

		if( $connId1 != $connId2 )
			return false;

		if( $this->_connectionsData[ $connId1 ]["dbType"] == nDATABASE_Access && $dataSourceTName1 == $dataSourceTName2 )
			return false;

		return true;
	}

	/**
	 * Close db connections
    */
	function CloseConnections()
	{
		foreach( $this->cache as $connection )
		{
			if( $connection )
				$connection->close();
		}
	}
}
?>