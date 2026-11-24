<?php

$dal_info = array();

/**
 * User API function
 * @param String sql
 */
function UsersTableName()
{
	global $cman;
	$connection = $cman->getForLogin();
	return $connection->addTableWrappers(Security::loginTable());
}

/**
 * User API function
 * It uses the default db connection
 * @param String dalSQL
 */
function CustomQuery($dalSQL)
{
	$connection = getDefaultConnection();
	$result = $connection->query( $dalSQL );
	if($result)
		return $result;
}

/**
 * User API function
 * It uses the default db connection 
 * @param String sql
 */
function DBLookup($sql)
{
	$connection = getDefaultConnection();
	$data = $connection->query( $sql )->fetchAssoc();

	if( $data )
		return reset($data);
	  
	return null;
}

/**
  * Data Access Layer.
  */
class tDAL
{
	var $tbldbtalentos_at_192_168_70_223_public_anhos;
	var $tbldbtalentos_at_192_168_70_223_public_cargos;
	var $tbldbtalentos_at_192_168_70_223_public_ciudades;
	var $tbldbtalentos_at_192_168_70_223_public_codigos_reloj;
	var $tbldbtalentos_at_192_168_70_223_public_compensaciones;
	var $tbldbtalentos_at_192_168_70_223_public_compensaciones_completas;
	var $tbldbtalentos_at_192_168_70_223_public_compensaciones_detalles;
	var $tbldbtalentos_at_192_168_70_223_public_configuracion;
	var $tbldbtalentos_at_192_168_70_223_public_contratos;
	var $tbldbtalentos_at_192_168_70_223_public_departamentos;
	var $tbldbtalentos_at_192_168_70_223_public_dependencias;
	var $tbldbtalentos_at_192_168_70_223_public_designaciones;
	var $tbldbtalentos_at_192_168_70_223_public_detalle_ocurrencias;
	var $tbldbtalentos_at_192_168_70_223_public_dias;
	var $tbldbtalentos_at_192_168_70_223_public_estados;
	var $tbldbtalentos_at_192_168_70_223_public_faltas;
	var $tbldbtalentos_at_192_168_70_223_public_feriados;
	var $tbldbtalentos_at_192_168_70_223_public_generar_compensaciones;
	var $tbldbtalentos_at_192_168_70_223_public_horas_funcionarios;
	var $tbldbtalentos_at_192_168_70_223_public_horas_personales;
	var $tbldbtalentos_at_192_168_70_223_public_idiomas;
	var $tbldbtalentos_at_192_168_70_223_public_instituciones_origen;
	var $tbldbtalentos_at_192_168_70_223_public_legajos;
	var $tbldbtalentos_at_192_168_70_223_public_marcaciones_observaciones;
	var $tbldbtalentos_at_192_168_70_223_public_meses;
	var $tbldbtalentos_at_192_168_70_223_public_meses_anho;
	var $tbldbtalentos_at_192_168_70_223_public_novedades;
	var $tbldbtalentos_at_192_168_70_223_public_numeros;
	var $tbldbtalentos_at_192_168_70_223_public_observaciones;
	var $tbldbtalentos_at_192_168_70_223_public_observaciones_asistencia;
	var $tbldbtalentos_at_192_168_70_223_public_observaciones_comisionamiento;
	var $tbldbtalentos_at_192_168_70_223_public_ocurrencias;
	var $tbldbtalentos_at_192_168_70_223_public_ocurrencias_acumulado;
	var $tbldbtalentos_at_192_168_70_223_public_paises;
	var $tbldbtalentos_at_192_168_70_223_public_parametros;
	var $tbldbtalentos_at_192_168_70_223_public_personales;
	var $tbldbtalentos_at_192_168_70_223_public_profesiones;
	var $tbldbtalentos_at_192_168_70_223_public_referenciales;
	var $tbldbtalentos_at_192_168_70_223_public_registro_entrada_salida_usuarios;
	var $tbldbtalentos_at_192_168_70_223_public_registros_entrada_salida;
	var $tbldbtalentos_at_192_168_70_223_public_relojes;
	var $tbldbtalentos_at_192_168_70_223_public_roles;
	var $tbldbtalentos_at_192_168_70_223_public_sedes;
	var $tbldbtalentos_at_192_168_70_223_public_sexos;
	var $tbldbtalentos_at_192_168_70_223_public_siap_auditoria_audit;
	var $tbldbtalentos_at_192_168_70_223_public_tipo_cargos;
	var $tbldbtalentos_at_192_168_70_223_public_tipo_feriados;
	var $tbldbtalentos_at_192_168_70_223_public_tipo_funcionario;
	var $tbldbtalentos_at_192_168_70_223_public_tipos_legajos;
	var $tbldbtalentos_at_192_168_70_223_public_tipos_ocurrencias;
	var $tbldbtalentos_at_192_168_70_223_public_tipos_turnos;
	var $tbldbtalentos_at_192_168_70_223_public_tolerancias;
	var $tbldbtalentos_at_192_168_70_223_public_tolerancias_entrada;
	var $tbldbtalentos_at_192_168_70_223_public_tolerancias_especiales;
	var $tbldbtalentos_at_192_168_70_223_public_turnos;
	var $tbldbtalentos_at_192_168_70_223_public_usuarios;
	var $tbldbtalentos_at_192_168_70_223_public_vacaciones;
	var $tbldbtalentos_at_192_168_70_223_rrhh_permisos_permisos_funcionarios;
	var $tbldbtalentos_at_192_168_70_223_rrhh_permisos_tipos_referencia_presentacion;
	var $tbldbtalentos_at_192_168_70_223_siap_calculo_decision_regla;
	var $tbldbtalentos_at_192_168_70_223_siap_calculo_parametro_definicion;
	var $tbldbtalentos_at_192_168_70_223_siap_calculo_regla_definicion;
	var $tbldbtalentos_at_192_168_70_223_siap_calculo_valor_parametro;
	var $tbldbtalentos_at_192_168_70_223_siap_calculo_version_reglas;
	var $lstTables;
	var $Table = array();

	function FillTablesList()
	{
		if($this->lstTables)
			return;
		$this->lstTables[] = array("name" => "anhos", "varname" => "dbtalentos_at_192_168_70_223_public_anhos", "altvarname" => "anhos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "cargos", "varname" => "dbtalentos_at_192_168_70_223_public_cargos", "altvarname" => "cargos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "ciudades", "varname" => "dbtalentos_at_192_168_70_223_public_ciudades", "altvarname" => "ciudades", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "codigos_reloj", "varname" => "dbtalentos_at_192_168_70_223_public_codigos_reloj", "altvarname" => "codigos_reloj", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "compensaciones", "varname" => "dbtalentos_at_192_168_70_223_public_compensaciones", "altvarname" => "compensaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "compensaciones_completas", "varname" => "dbtalentos_at_192_168_70_223_public_compensaciones_completas", "altvarname" => "compensaciones_completas", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "compensaciones_detalles", "varname" => "dbtalentos_at_192_168_70_223_public_compensaciones_detalles", "altvarname" => "compensaciones_detalles", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "configuracion", "varname" => "dbtalentos_at_192_168_70_223_public_configuracion", "altvarname" => "configuracion", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "contratos", "varname" => "dbtalentos_at_192_168_70_223_public_contratos", "altvarname" => "contratos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "departamentos", "varname" => "dbtalentos_at_192_168_70_223_public_departamentos", "altvarname" => "departamentos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "dependencias", "varname" => "dbtalentos_at_192_168_70_223_public_dependencias", "altvarname" => "dependencias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "designaciones", "varname" => "dbtalentos_at_192_168_70_223_public_designaciones", "altvarname" => "designaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "detalle_ocurrencias", "varname" => "dbtalentos_at_192_168_70_223_public_detalle_ocurrencias", "altvarname" => "detalle_ocurrencias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "dias", "varname" => "dbtalentos_at_192_168_70_223_public_dias", "altvarname" => "dias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "estados", "varname" => "dbtalentos_at_192_168_70_223_public_estados", "altvarname" => "estados", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "faltas", "varname" => "dbtalentos_at_192_168_70_223_public_faltas", "altvarname" => "faltas", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "feriados", "varname" => "dbtalentos_at_192_168_70_223_public_feriados", "altvarname" => "feriados", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "generar_compensaciones", "varname" => "dbtalentos_at_192_168_70_223_public_generar_compensaciones", "altvarname" => "generar_compensaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "horas_funcionarios", "varname" => "dbtalentos_at_192_168_70_223_public_horas_funcionarios", "altvarname" => "horas_funcionarios", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "horas_personales", "varname" => "dbtalentos_at_192_168_70_223_public_horas_personales", "altvarname" => "horas_personales", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "idiomas", "varname" => "dbtalentos_at_192_168_70_223_public_idiomas", "altvarname" => "idiomas", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "instituciones_origen", "varname" => "dbtalentos_at_192_168_70_223_public_instituciones_origen", "altvarname" => "instituciones_origen", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "legajos", "varname" => "dbtalentos_at_192_168_70_223_public_legajos", "altvarname" => "legajos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "marcaciones_observaciones", "varname" => "dbtalentos_at_192_168_70_223_public_marcaciones_observaciones", "altvarname" => "marcaciones_observaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "meses", "varname" => "dbtalentos_at_192_168_70_223_public_meses", "altvarname" => "meses", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "meses_anho", "varname" => "dbtalentos_at_192_168_70_223_public_meses_anho", "altvarname" => "meses_anho", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "novedades", "varname" => "dbtalentos_at_192_168_70_223_public_novedades", "altvarname" => "novedades", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "numeros", "varname" => "dbtalentos_at_192_168_70_223_public_numeros", "altvarname" => "numeros", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "observaciones", "varname" => "dbtalentos_at_192_168_70_223_public_observaciones", "altvarname" => "observaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "observaciones_asistencia", "varname" => "dbtalentos_at_192_168_70_223_public_observaciones_asistencia", "altvarname" => "observaciones_asistencia", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "observaciones_comisionamiento", "varname" => "dbtalentos_at_192_168_70_223_public_observaciones_comisionamiento", "altvarname" => "observaciones_comisionamiento", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "ocurrencias", "varname" => "dbtalentos_at_192_168_70_223_public_ocurrencias", "altvarname" => "ocurrencias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "ocurrencias_acumulado", "varname" => "dbtalentos_at_192_168_70_223_public_ocurrencias_acumulado", "altvarname" => "ocurrencias_acumulado", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "paises", "varname" => "dbtalentos_at_192_168_70_223_public_paises", "altvarname" => "paises", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "parametros", "varname" => "dbtalentos_at_192_168_70_223_public_parametros", "altvarname" => "parametros", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "personales", "varname" => "dbtalentos_at_192_168_70_223_public_personales", "altvarname" => "personales", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "profesiones", "varname" => "dbtalentos_at_192_168_70_223_public_profesiones", "altvarname" => "profesiones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "referenciales", "varname" => "dbtalentos_at_192_168_70_223_public_referenciales", "altvarname" => "referenciales", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "registro_entrada_salida_usuarios", "varname" => "dbtalentos_at_192_168_70_223_public_registro_entrada_salida_usuarios", "altvarname" => "registro_entrada_salida_usuarios", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "registros_entrada_salida", "varname" => "dbtalentos_at_192_168_70_223_public_registros_entrada_salida", "altvarname" => "registros_entrada_salida", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "relojes", "varname" => "dbtalentos_at_192_168_70_223_public_relojes", "altvarname" => "relojes", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "roles", "varname" => "dbtalentos_at_192_168_70_223_public_roles", "altvarname" => "roles", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "sedes", "varname" => "dbtalentos_at_192_168_70_223_public_sedes", "altvarname" => "sedes", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "sexos", "varname" => "dbtalentos_at_192_168_70_223_public_sexos", "altvarname" => "sexos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "siap_auditoria_audit", "varname" => "dbtalentos_at_192_168_70_223_public_siap_auditoria_audit", "altvarname" => "siap_auditoria_audit", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tipo_cargos", "varname" => "dbtalentos_at_192_168_70_223_public_tipo_cargos", "altvarname" => "tipo_cargos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tipo_feriados", "varname" => "dbtalentos_at_192_168_70_223_public_tipo_feriados", "altvarname" => "tipo_feriados", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tipo_funcionario", "varname" => "dbtalentos_at_192_168_70_223_public_tipo_funcionario", "altvarname" => "tipo_funcionario", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tipos_legajos", "varname" => "dbtalentos_at_192_168_70_223_public_tipos_legajos", "altvarname" => "tipos_legajos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tipos_ocurrencias", "varname" => "dbtalentos_at_192_168_70_223_public_tipos_ocurrencias", "altvarname" => "tipos_ocurrencias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tipos_turnos", "varname" => "dbtalentos_at_192_168_70_223_public_tipos_turnos", "altvarname" => "tipos_turnos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tolerancias", "varname" => "dbtalentos_at_192_168_70_223_public_tolerancias", "altvarname" => "tolerancias", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tolerancias_entrada", "varname" => "dbtalentos_at_192_168_70_223_public_tolerancias_entrada", "altvarname" => "tolerancias_entrada", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tolerancias_especiales", "varname" => "dbtalentos_at_192_168_70_223_public_tolerancias_especiales", "altvarname" => "tolerancias_especiales", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "turnos", "varname" => "dbtalentos_at_192_168_70_223_public_turnos", "altvarname" => "turnos", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "usuarios", "varname" => "dbtalentos_at_192_168_70_223_public_usuarios", "altvarname" => "usuarios", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "vacaciones", "varname" => "dbtalentos_at_192_168_70_223_public_vacaciones", "altvarname" => "vacaciones", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "public", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "permisos_funcionarios", "varname" => "dbtalentos_at_192_168_70_223_rrhh_permisos_permisos_funcionarios", "altvarname" => "permisos_funcionarios", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "rrhh_permisos", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "tipos_referencia_presentacion", "varname" => "dbtalentos_at_192_168_70_223_rrhh_permisos_tipos_referencia_presentacion", "altvarname" => "tipos_referencia_presentacion", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "rrhh_permisos", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "decision_regla", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_decision_regla", "altvarname" => "decision_regla", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "parametro_definicion", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_parametro_definicion", "altvarname" => "parametro_definicion", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "regla_definicion", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_regla_definicion", "altvarname" => "regla_definicion", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "valor_parametro", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_valor_parametro", "altvarname" => "valor_parametro", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
		$this->lstTables[] = array("name" => "version_reglas", "varname" => "dbtalentos_at_192_168_70_223_siap_calculo_version_reglas", "altvarname" => "version_reglas", "connId" => "dbtalentos_at_192_168_70_223", "schema" => "siap_calculo", "connName" => "dbtalentos2 at 192.168.123.51");
	}

	/**
      * Returns table object by table name.
      * @intellisense
      */
	function & Table($strTable, $schema = "", $connName = "")
	{
		$this->FillTablesList();
		foreach($this->lstTables as $tbl)
		{
			if(strtoupper($strTable)==strtoupper($tbl["name"]) &&
				( $schema == "" || strtoupper($schema) == strtoupper($tbl["schema"]) ) &&
				($connName == "" || strtoupper($connName) == strtoupper($tbl["connName"]) ) )
			{
				$this->CreateClass($tbl);
				return $this->{"tbl".$tbl["varname"]};
			}
		}
//	check table names without dbo. and other prefixes
		foreach($this->lstTables as $tbl)
		{
			if(strtoupper(cutprefix($strTable))==strtoupper(cutprefix($tbl["name"])))
			{
				$this->CreateClass($tbl);
				return $this->{"tbl".$tbl["varname"]};
			}
		}
		$dummy=null;
		return $dummy;
	}
	
	function CreateClass(&$tbl)
	{
		if($this->{"tbl".$tbl["varname"]})
			return;
//	load table info
		global $dal_info;
		include(getabspath("include/dal/".($tbl["varname"]).".php"));
//	create class and object

		$classname="class_".$tbl["varname"];
		$str = "class ".$classname." extends tDALTable  {";
		foreach($dal_info[$tbl["varname"]] as $fld)
		{
			$str.=' var $'.$fld["varname"].'; ';
		}
		
		$tableName = $tbl["name"];
		if( $tbl["schema"] )
			$tableName = $tbl["schema"] . "." . $tbl["name"];
		$str.=' function __construct()
			{
				$this->m_TableName = \''.escapesq( $tableName ).'\';
				$this->infoKey = \'' . $tbl["varname"] . '\';
				$this->setConnection(\''. $tbl["connId"] .'\');
			}
		};';
		eval($str);
		$this->{"tbl".$tbl["varname"]} = new $classname;
		$this->{$tbl["altvarname"]} = $this->{"tbl".$tbl["varname"]};
		$this->Table[$tbl["name"]]=&$this->{"tbl".$tbl["varname"]};
	}
	
	/**
      * Returns list of table names.
      * @intellisense
      */
	function GetTablesList()
	{
		$this->FillTablesList();
		$res=array();
		foreach($this->lstTables as $tbl)
			$res[]=$tbl["name"];
		return $res;
	}
	
	/**
      * Get list of table fields by table name.
      * @intellisense
      */
	function GetFieldsList($table)
	{
		$tbl = $this->Table($table);
		return $tbl->GetFieldsList();
	}
	
	/**
      * Get field type by table name and field name.
      * @intellisense
      */
	function GetFieldType($table,$field)
	{
		$tbl = $this->Table($table);
		return $tbl->GetFieldType($field);
	}

	/**
      * Get table key fields by table name.
      * @intellisense
      */
	function GetDBTableKeys($table)
	{
		$tbl = $this->Table($table);
		return $tbl->GetDBTableKeys();
	}
}

$dal = new tDAL;

/**
 * Data Access Layer table class.
 */ 
class tDALTable
{
	var $m_TableName;
	var $infoKey;
	var $Param = array();
	var $Value = array();
	/**
	 * @type Connection
	 */
	var $_connection;
	
	/**
	 * Set the connection property
	 * @param String connId
	 */
	function setConnection( $connId )
	{
		global $cman;
		$this->_connection = $cman->byId( $connId );
	}
	
	/**
      * Get table key fields.
      * @intellisense
      */
	function GetDBTableKeys()
	{
		global $dal_info;
		if( !array_key_exists($this->infoKey, $dal_info) || !is_array($dal_info[ $this->infoKey ]) )
			return array();
		
		$ret = array();
		foreach($dal_info[ $this->infoKey ] as $fname=>$f)
		{
			if( @$f["key"] )
				$ret[] = $fname;
		}
		return $ret;
	}
	
	/**
      * Get list of table fields.
      * @intellisense
      */
	function GetFieldsList()
	{
		global $dal_info;
		return array_keys( $dal_info[ $this->infoKey ] );
	}

	/**
      * Get field type.
      * @intellisense
      */
	function GetFieldType($field)
	{
		global $dal_info;
		
		if( !array_key_exists( $field, $dal_info[ $this->infoKey ]) )
			return 200;
			
		return $dal_info[ $this->infoKey ][ $field ]["type"];
	}
	
	/**
	 *
	 */
	function PrepareValue($value, $type)
	{
		if( $this->_connection->dbType == nDATABASE_Oracle || $this->_connection->dbType == nDATABASE_DB2 || $this->_connection->dbType == nDATABASE_Informix )
		{
			if( IsBinaryType($type) )
			{
				if( $this->_connection->dbType == nDATABASE_Oracle )
					return "EMPTY_BLOB()";
					
				return "?";
			}
			
			if( $this->_connection->dbType == nDATABASE_Informix  && IsTextType($type) )
				return "?";
		}
	
		if( IsDateFieldType($type) )
		{
			if( !$value )
				return "null";
			else
				$this->_connection->addDateQuotes( $value );
		}
		
		if( NeedQuotes($type) )
			return $this->_connection->prepareString( $value );

		return 0 + $value;
	}
	
	/**
      * Get table name.
      * @intellisense
      */
	function TableName()
	{
		return $this->_connection->addTableWrappers( $this->m_TableName );
	} 

	/**
	 * @param Array blobs
	 * @param String dalSQL
	 * @param Array tableinfo
	 */
	protected function Execute_Query($blobs, $dalSQL, $tableinfo)
	{		
		$blobTypes = array();
		if( $this->_connection->dbType == nDATABASE_Informix )
		{		
			foreach( $blobs as $fname => $fvalue )
			{
				$blobTypes[ $fname ] = $tableinfo[ $fname ]["type"];
			}
		}

		$this->_connection->execWithBlobProcessing( $dalSQL, $blobs, $blobTypes );
	}

	/**
      * Add new record to the table.
      * @intellisense
      */
	function Add() 
	{
		global $dal_info;
		
		$insertFields = "";
		$insertValues = "";
		$tableinfo = &$dal_info[ $this->infoKey ];
		$blobs = array();
		//	prepare parameters		
		foreach($tableinfo as $fieldname => $fld)
		{
			if( isset($this->{$fld['varname']}) )
			{
				$this->Value[ $fieldname ] = $this->{$fld['varname']};
			}
			
			foreach($this->Value as $field => $value)
			{
				if( strtoupper($field) != strtoupper($fieldname) )
					continue;
					
				$insertFields.= $this->_connection->addFieldWrappers( $fieldname ).",";
				$insertValues.= $this->PrepareValue($value,$fld["type"]) . ",";
				
				if( $this->_connection->dbType == nDATABASE_Oracle || $this->_connection->dbType == nDATABASE_DB2 || $this->_connection->dbType == nDATABASE_Informix )
				{
					if( IsBinaryType( $fld["type"] ) )
						$blobs[ $fieldname ] = $value;
						
					if( $this->_connection->dbType == nDATABASE_Informix && IsTextType( $fld["type"] ) )
						$blobs[ $fieldname ] = $value;
				}
				break;
			}
		}
		//	prepare and exec SQL
		if( $insertFields != "" && $insertValues != "" )		
		{
			$insertFields = substr($insertFields, 0, -1);
			$insertValues = substr($insertValues, 0, -1);
			$dalSQL = "insert into ".$this->_connection->addTableWrappers( $this->m_TableName )." (".$insertFields.") values (".$insertValues.")";
			$this->Execute_Query($blobs, $dalSQL, $tableinfo);
		}
		//	cleanup		
	    $this->Reset();
	}

	/**
      * Query all records from the table.
      * @intellisense
      */
	function QueryAll()
	{
		$dalSQL = "select * from ".$this->_connection->addTableWrappers( $this->m_TableName );
		return $this->_connection->query( $dalSQL );
	}

	/**
      * Do a custom query on the table.
      * @intellisense
      */
	function Query($swhere = "", $orderby = "")
	{
		if ($swhere)
			$swhere = " where ".$swhere;
			
		if ($orderby)
			$orderby = " order by ".$orderby;
			
		$dalSQL = "select * from ".$this->_connection->addTableWrappers( $this->m_TableName ).$swhere.$orderby;
		return $this->_connection->query( $dalSQL );
	}

	/**
      * Delete a record from the table.
      * @intellisense
      */
	function Delete()
	{
		global $dal_info;
		
		$deleteFields = "";
		$tableinfo = &$dal_info[ $this->infoKey ];
		//	prepare parameters		
		foreach($tableinfo as $fieldname => $fld)
		{
			if( isset($this->{$fld['varname']}) )
			{
				$this->Param[ $fieldname ] = $this->{$fld['varname']};
			}
			
			foreach($this->Param as $field => $value)
			{
				if( strtoupper($field) != strtoupper($fieldname) )
					continue;
					
				$deleteFields.= $this->_connection->addFieldWrappers( $fieldname )."=". $this->PrepareValue($value, $fld["type"]) . " and ";
				break;
			}
		}
		//	do delete
		if ($deleteFields)
		{
			$deleteFields = substr($deleteFields, 0, -5);
			$dalSQL = "delete from ".$this->_connection->addTableWrappers( $this->m_TableName )." where ".$deleteFields;
			$this->_connection->exec( $dalSQL );
		}
	
		//	cleanup
	    $this->Reset();
	}

	/**
      * Reset table object.
      * @intellisense
      */
	function Reset()
	{
		global $dal_info;
		
		$this->Value = array();
		$this->Param = array();
		
		$tableinfo = &$dal_info[ $this->infoKey ];
		//	prepare parameters		
		foreach($tableinfo as $fieldname => $fld)
		{
			unset($this->{$fld["varname"]});
		}
	}	

	/**
      * Update record in the table.
      * @intellisense
      */
	function Update()
	{
		global $dal_info;
		
		$tableinfo = &$dal_info[ $this->infoKey ];
		$updateParam = "";
		$updateValue = "";
		$blobs = array();

		foreach($tableinfo as $fieldname => $fld)
		{
			$command = 'if(isset($this->'.$fld['varname'].')) { ';
			if( $fld["key"] )
				$command.= '$this->Param[\''.escapesq($fieldname).'\'] = $this->'.$fld['varname'].';';
			else
				$command.= '$this->Value[\''.escapesq($fieldname).'\'] = $this->'.$fld['varname'].';';
			$command.= ' }';
			
			eval($command);
			
			if( !$fld["key"] && !array_key_exists( strtoupper($fieldname), array_change_key_case($this->Param, CASE_UPPER) ) )
			{
				foreach($this->Value as $field => $value)
				{
					if( strtoupper($field) != strtoupper($fieldname) )
						continue;
						
					$updateValue.= $this->_connection->addFieldWrappers( $fieldname )."=".$this->PrepareValue($value, $fld["type"]) . ", ";
					
					if( $this->_connection->dbType == nDATABASE_Oracle || $this->_connection->dbType == nDATABASE_DB2 || $this->_connection->dbType == nDATABASE_Informix )
					{
						if( IsBinaryType( $fld["type"] ) )
							$blobs[ $fieldname ] = $value;
							
						if( $this->_connection->dbType == nDATABASE_Informix && IsTextType( $fld["type"] ) )	
							$blobs[ $fieldname ] = $value;		
					}
					break;
				}
			}
			else
			{
				foreach($this->Param as $field=>$value)
				{
					if( strtoupper($field) != strtoupper($fieldname) )
						continue;
						
					$updateParam.= $this->_connection->addFieldWrappers( $fieldname )."=".$this->PrepareValue($value, $fld["type"]) . " and ";
					break;
				}
			}
		}

		//	construct SQL and do update	
		if ($updateParam)
			$updateParam = substr($updateParam, 0, -5);
		if ($updateValue)
			$updateValue = substr($updateValue, 0, -2);
			
		if ($updateValue && $updateParam)
		{
			$dalSQL = "update ".$this->_connection->addTableWrappers( $this->m_TableName )." set ".$updateValue." where ".$updateParam;
			$this->Execute_Query($blobs, $dalSQL, $tableinfo);
		}

		//	cleanup
		$this->Reset();
	}
	
	/**
	 * Select one or more records matching the condition
	 */
	function FetchByID()
	{
		global $dal_info;
		$tableinfo = &$dal_info[ $this->infoKey ];

		$dal_where = "";
		foreach($tableinfo as $fieldname => $fld)
		{
			$command = 'if(isset($this->'.$fld['varname'].')) { ';
			$command.= '$this->Value[\''.escapesq($fieldname).'\'] = $this->'.$fld['varname'].';';
			$command.= ' }';
			
			eval($command);
			
			foreach($this->Param as $field => $value)
			{
				if( strtoupper($field) != strtoupper($fieldname) )
					continue;
					
				$dal_where.= $this->_connection->addFieldWrappers( $fieldname )."=".$this->PrepareValue($value, $fld["type"]) . " and ";
				break;
			}
		}
		// cleanup
		$this->Reset();
		// construct and run SQL
		if ($dal_where)
			$dal_where = " where ".substr($dal_where, 0, -5);
			
		$dalSQL = "select * from ".$this->_connection->addTableWrappers( $this->m_TableName ).$dal_where;
		return $this->_connection->query( $dalSQL );
	}
}

function cutprefix($table)
{
	$pos = strpos($table,".");
	if( $pos === false )
		return $table;
		
	return substr($table, $pos + 1);
}

function escapesq($str)
{
	return str_replace(array("\\","'"),array("\\\\","\\'"),$str);
}

?>