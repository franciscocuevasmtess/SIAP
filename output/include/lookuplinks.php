<?php

/**
* getLookupMainTableSettings - tests whether the lookup link exists between the tables
*
*  returns array with ProjectSettings class for main table if the link exists in project settings.
*  returns NULL otherwise
*/
function getLookupMainTableSettings($lookupTable, $mainTableShortName, $mainField, $desiredPage = "")
{
	global $lookupTableLinks;
	if(!isset($lookupTableLinks[$lookupTable]))
		return null;
	if(!isset($lookupTableLinks[$lookupTable][$mainTableShortName.".".$mainField]))
		return null;
	$arr = &$lookupTableLinks[$lookupTable][$mainTableShortName.".".$mainField];
	$effectivePage = $desiredPage;
	if(!isset($arr[$effectivePage]))
	{
		$effectivePage = PAGE_EDIT;
		if(!isset($arr[$effectivePage]))
		{
			if($desiredPage == "" && 0 < count($arr))
			{
				$effectivePage = $arr[0];
			}
			else
				return null;
		}
	}
	return new ProjectSettings($arr[$effectivePage]["table"], $effectivePage);
}

/** 
* $lookupTableLinks array stores all lookup links between tables in the project
*/
function InitLookupLinks()
{
	global $lookupTableLinks;

	$lookupTableLinks = array();

		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["codigos_reloj.rel_cod_persona"] )) {
			$lookupTableLinks["public.personales"]["codigos_reloj.rel_cod_persona"] = array();
		}
		$lookupTableLinks["public.personales"]["codigos_reloj.rel_cod_persona"]["edit"] = array("table" => "public.codigos_reloj", "field" => "rel_cod_persona", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["codigos_reloj.rel_estado"] )) {
			$lookupTableLinks["public.referenciales"]["codigos_reloj.rel_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["codigos_reloj.rel_estado"]["edit"] = array("table" => "public.codigos_reloj", "field" => "rel_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["public.relojes"] ) ) {
			$lookupTableLinks["public.relojes"] = array();
		}
		if( !isset( $lookupTableLinks["public.relojes"]["codigos_reloj.rel_reloj"] )) {
			$lookupTableLinks["public.relojes"]["codigos_reloj.rel_reloj"] = array();
		}
		$lookupTableLinks["public.relojes"]["codigos_reloj.rel_reloj"]["edit"] = array("table" => "public.codigos_reloj", "field" => "rel_reloj", "page" => "edit");
		if( !isset( $lookupTableLinks["public.departamentos"] ) ) {
			$lookupTableLinks["public.departamentos"] = array();
		}
		if( !isset( $lookupTableLinks["public.departamentos"]["personales.departamentos_dep_cod"] )) {
			$lookupTableLinks["public.departamentos"]["personales.departamentos_dep_cod"] = array();
		}
		$lookupTableLinks["public.departamentos"]["personales.departamentos_dep_cod"]["edit"] = array("table" => "public.personales", "field" => "departamentos_dep_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["personales.dependencias_dep_cod"] )) {
			$lookupTableLinks["public.dependencias"]["personales.dependencias_dep_cod"] = array();
		}
		$lookupTableLinks["public.dependencias"]["personales.dependencias_dep_cod"]["edit"] = array("table" => "public.personales", "field" => "dependencias_dep_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.paises"] ) ) {
			$lookupTableLinks["public.paises"] = array();
		}
		if( !isset( $lookupTableLinks["public.paises"]["personales.paises_pai_cod"] )) {
			$lookupTableLinks["public.paises"]["personales.paises_pai_cod"] = array();
		}
		$lookupTableLinks["public.paises"]["personales.paises_pai_cod"]["edit"] = array("table" => "public.personales", "field" => "paises_pai_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.ciudades"] ) ) {
			$lookupTableLinks["public.ciudades"] = array();
		}
		if( !isset( $lookupTableLinks["public.ciudades"]["personales.ciudades_ciu_cod"] )) {
			$lookupTableLinks["public.ciudades"]["personales.ciudades_ciu_cod"] = array();
		}
		$lookupTableLinks["public.ciudades"]["personales.ciudades_ciu_cod"]["edit"] = array("table" => "public.personales", "field" => "ciudades_ciu_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.profesiones"] ) ) {
			$lookupTableLinks["public.profesiones"] = array();
		}
		if( !isset( $lookupTableLinks["public.profesiones"]["personales.profesiones_pro_cod"] )) {
			$lookupTableLinks["public.profesiones"]["personales.profesiones_pro_cod"] = array();
		}
		$lookupTableLinks["public.profesiones"]["personales.profesiones_pro_cod"]["edit"] = array("table" => "public.personales", "field" => "profesiones_pro_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipo_funcionario"] ) ) {
			$lookupTableLinks["public.tipo_funcionario"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipo_funcionario"]["personales.tipo_funcionario_tfun_cod"] )) {
			$lookupTableLinks["public.tipo_funcionario"]["personales.tipo_funcionario_tfun_cod"] = array();
		}
		$lookupTableLinks["public.tipo_funcionario"]["personales.tipo_funcionario_tfun_cod"]["edit"] = array("table" => "public.personales", "field" => "tipo_funcionario_tfun_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.instituciones_origen"] ) ) {
			$lookupTableLinks["public.instituciones_origen"] = array();
		}
		if( !isset( $lookupTableLinks["public.instituciones_origen"]["personales.per_institucion_origen"] )) {
			$lookupTableLinks["public.instituciones_origen"]["personales.per_institucion_origen"] = array();
		}
		$lookupTableLinks["public.instituciones_origen"]["personales.per_institucion_origen"]["edit"] = array("table" => "public.personales", "field" => "per_institucion_origen", "page" => "edit");
		if( !isset( $lookupTableLinks["public.cargos"] ) ) {
			$lookupTableLinks["public.cargos"] = array();
		}
		if( !isset( $lookupTableLinks["public.cargos"]["personales.cargos_car_cod"] )) {
			$lookupTableLinks["public.cargos"]["personales.cargos_car_cod"] = array();
		}
		$lookupTableLinks["public.cargos"]["personales.cargos_car_cod"]["edit"] = array("table" => "public.personales", "field" => "cargos_car_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.sexos"] ) ) {
			$lookupTableLinks["public.sexos"] = array();
		}
		if( !isset( $lookupTableLinks["public.sexos"]["personales.per_sexo"] )) {
			$lookupTableLinks["public.sexos"]["personales.per_sexo"] = array();
		}
		$lookupTableLinks["public.sexos"]["personales.per_sexo"]["edit"] = array("table" => "public.personales", "field" => "per_sexo", "page" => "edit");
		if( !isset( $lookupTableLinks["estado_civil"] ) ) {
			$lookupTableLinks["estado_civil"] = array();
		}
		if( !isset( $lookupTableLinks["estado_civil"]["personales.per_est_civil"] )) {
			$lookupTableLinks["estado_civil"]["personales.per_est_civil"] = array();
		}
		$lookupTableLinks["estado_civil"]["personales.per_est_civil"]["edit"] = array("table" => "public.personales", "field" => "per_est_civil", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["personales.per_gruposangre"] )) {
			$lookupTableLinks["public.referenciales"]["personales.per_gruposangre"] = array();
		}
		$lookupTableLinks["public.referenciales"]["personales.per_gruposangre"]["edit"] = array("table" => "public.personales", "field" => "per_gruposangre", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["personales.per_estado"] )) {
			$lookupTableLinks["public.referenciales"]["personales.per_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["personales.per_estado"]["edit"] = array("table" => "public.personales", "field" => "per_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["public.sedes"] ) ) {
			$lookupTableLinks["public.sedes"] = array();
		}
		if( !isset( $lookupTableLinks["public.sedes"]["personales.per_sede"] )) {
			$lookupTableLinks["public.sedes"]["personales.per_sede"] = array();
		}
		$lookupTableLinks["public.sedes"]["personales.per_sede"]["edit"] = array("table" => "public.personales", "field" => "per_sede", "page" => "edit");
		if( !isset( $lookupTableLinks["public.departamentos"] ) ) {
			$lookupTableLinks["public.departamentos"] = array();
		}
		if( !isset( $lookupTableLinks["public.departamentos"]["ciudades.ciu_cod_departamento"] )) {
			$lookupTableLinks["public.departamentos"]["ciudades.ciu_cod_departamento"] = array();
		}
		$lookupTableLinks["public.departamentos"]["ciudades.ciu_cod_departamento"]["edit"] = array("table" => "public.ciudades", "field" => "ciu_cod_departamento", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["dependencias.dep_padre"] )) {
			$lookupTableLinks["public.dependencias"]["dependencias.dep_padre"] = array();
		}
		$lookupTableLinks["public.dependencias"]["dependencias.dep_padre"]["edit"] = array("table" => "public.dependencias", "field" => "dep_padre", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["dependencias.dep_estado"] )) {
			$lookupTableLinks["public.referenciales"]["dependencias.dep_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["dependencias.dep_estado"]["edit"] = array("table" => "public.dependencias", "field" => "dep_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["contratos.con_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["contratos.con_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["contratos.con_cod_personal"]["edit"] = array("table" => "public.contratos", "field" => "con_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["legajos.leg_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["legajos.leg_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["legajos.leg_cod_personal"]["edit"] = array("table" => "public.legajos", "field" => "leg_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_legajos"] ) ) {
			$lookupTableLinks["public.tipos_legajos"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_legajos"]["legajos.leg_cod_tipo"] )) {
			$lookupTableLinks["public.tipos_legajos"]["legajos.leg_cod_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_legajos"]["legajos.leg_cod_tipo"]["edit"] = array("table" => "public.legajos", "field" => "leg_cod_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.estados"] ) ) {
			$lookupTableLinks["public.estados"] = array();
		}
		if( !isset( $lookupTableLinks["public.estados"]["tipos_legajos.tip_eliminable"] )) {
			$lookupTableLinks["public.estados"]["tipos_legajos.tip_eliminable"] = array();
		}
		$lookupTableLinks["public.estados"]["tipos_legajos.tip_eliminable"]["edit"] = array("table" => "public.tipos_legajos", "field" => "tip_eliminable", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_turnos"] ) ) {
			$lookupTableLinks["public.tipos_turnos"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_turnos"]["turnos.tur_tipo"] )) {
			$lookupTableLinks["public.tipos_turnos"]["turnos.tur_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_turnos"]["turnos.tur_tipo"]["edit"] = array("table" => "public.turnos", "field" => "tur_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["turnos.tur_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["turnos.tur_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["turnos.tur_cod_personal"]["edit"] = array("table" => "public.turnos", "field" => "tur_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["turnos.tur_estado"] )) {
			$lookupTableLinks["public.referenciales"]["turnos.tur_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["turnos.tur_estado"]["edit"] = array("table" => "public.turnos", "field" => "tur_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tolerancias_entrada"] ) ) {
			$lookupTableLinks["public.tolerancias_entrada"] = array();
		}
		if( !isset( $lookupTableLinks["public.tolerancias_entrada"]["turnos.tur_tolerancia"] )) {
			$lookupTableLinks["public.tolerancias_entrada"]["turnos.tur_tolerancia"] = array();
		}
		$lookupTableLinks["public.tolerancias_entrada"]["turnos.tur_tolerancia"]["edit"] = array("table" => "public.turnos", "field" => "tur_tolerancia", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["cumplea_os.dependencias_dep_cod"] )) {
			$lookupTableLinks["public.dependencias"]["cumplea_os.dependencias_dep_cod"] = array();
		}
		$lookupTableLinks["public.dependencias"]["cumplea_os.dependencias_dep_cod"]["edit"] = array("table" => "cumpleaños", "field" => "dependencias_dep_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.departamentos"] ) ) {
			$lookupTableLinks["public.departamentos"] = array();
		}
		if( !isset( $lookupTableLinks["public.departamentos"]["funcionarios.departamentos_dep_cod"] )) {
			$lookupTableLinks["public.departamentos"]["funcionarios.departamentos_dep_cod"] = array();
		}
		$lookupTableLinks["public.departamentos"]["funcionarios.departamentos_dep_cod"]["edit"] = array("table" => "funcionarios", "field" => "departamentos_dep_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["funcionarios.dependencias_dep_cod"] )) {
			$lookupTableLinks["public.dependencias"]["funcionarios.dependencias_dep_cod"] = array();
		}
		$lookupTableLinks["public.dependencias"]["funcionarios.dependencias_dep_cod"]["edit"] = array("table" => "funcionarios", "field" => "dependencias_dep_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.paises"] ) ) {
			$lookupTableLinks["public.paises"] = array();
		}
		if( !isset( $lookupTableLinks["public.paises"]["funcionarios.paises_pai_cod"] )) {
			$lookupTableLinks["public.paises"]["funcionarios.paises_pai_cod"] = array();
		}
		$lookupTableLinks["public.paises"]["funcionarios.paises_pai_cod"]["edit"] = array("table" => "funcionarios", "field" => "paises_pai_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.ciudades"] ) ) {
			$lookupTableLinks["public.ciudades"] = array();
		}
		if( !isset( $lookupTableLinks["public.ciudades"]["funcionarios.ciudades_ciu_cod"] )) {
			$lookupTableLinks["public.ciudades"]["funcionarios.ciudades_ciu_cod"] = array();
		}
		$lookupTableLinks["public.ciudades"]["funcionarios.ciudades_ciu_cod"]["edit"] = array("table" => "funcionarios", "field" => "ciudades_ciu_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.profesiones"] ) ) {
			$lookupTableLinks["public.profesiones"] = array();
		}
		if( !isset( $lookupTableLinks["public.profesiones"]["funcionarios.profesiones_pro_cod"] )) {
			$lookupTableLinks["public.profesiones"]["funcionarios.profesiones_pro_cod"] = array();
		}
		$lookupTableLinks["public.profesiones"]["funcionarios.profesiones_pro_cod"]["edit"] = array("table" => "funcionarios", "field" => "profesiones_pro_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipo_funcionario"] ) ) {
			$lookupTableLinks["public.tipo_funcionario"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipo_funcionario"]["funcionarios.tipo_funcionario_tfun_cod"] )) {
			$lookupTableLinks["public.tipo_funcionario"]["funcionarios.tipo_funcionario_tfun_cod"] = array();
		}
		$lookupTableLinks["public.tipo_funcionario"]["funcionarios.tipo_funcionario_tfun_cod"]["edit"] = array("table" => "funcionarios", "field" => "tipo_funcionario_tfun_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.instituciones_origen"] ) ) {
			$lookupTableLinks["public.instituciones_origen"] = array();
		}
		if( !isset( $lookupTableLinks["public.instituciones_origen"]["funcionarios.per_institucion_origen"] )) {
			$lookupTableLinks["public.instituciones_origen"]["funcionarios.per_institucion_origen"] = array();
		}
		$lookupTableLinks["public.instituciones_origen"]["funcionarios.per_institucion_origen"]["edit"] = array("table" => "funcionarios", "field" => "per_institucion_origen", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["funcionarios.per_sexo"] )) {
			$lookupTableLinks["public.referenciales"]["funcionarios.per_sexo"] = array();
		}
		$lookupTableLinks["public.referenciales"]["funcionarios.per_sexo"]["edit"] = array("table" => "funcionarios", "field" => "per_sexo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["funcionarios.per_est_civil"] )) {
			$lookupTableLinks["public.referenciales"]["funcionarios.per_est_civil"] = array();
		}
		$lookupTableLinks["public.referenciales"]["funcionarios.per_est_civil"]["edit"] = array("table" => "funcionarios", "field" => "per_est_civil", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["funcionarios.per_estado"] )) {
			$lookupTableLinks["public.referenciales"]["funcionarios.per_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["funcionarios.per_estado"]["edit"] = array("table" => "funcionarios", "field" => "per_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["public.sedes"] ) ) {
			$lookupTableLinks["public.sedes"] = array();
		}
		if( !isset( $lookupTableLinks["public.sedes"]["funcionarios.per_sede"] )) {
			$lookupTableLinks["public.sedes"]["funcionarios.per_sede"] = array();
		}
		$lookupTableLinks["public.sedes"]["funcionarios.per_sede"]["edit"] = array("table" => "funcionarios", "field" => "per_sede", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["funcionarios_codigo_reloj.rel_cod_persona"] )) {
			$lookupTableLinks["public.personales"]["funcionarios_codigo_reloj.rel_cod_persona"] = array();
		}
		$lookupTableLinks["public.personales"]["funcionarios_codigo_reloj.rel_cod_persona"]["edit"] = array("table" => "funcionarios_codigo_reloj", "field" => "rel_cod_persona", "page" => "edit");
		if( !isset( $lookupTableLinks["public.relojes"] ) ) {
			$lookupTableLinks["public.relojes"] = array();
		}
		if( !isset( $lookupTableLinks["public.relojes"]["importar_marcaciones.reg_reloj"] )) {
			$lookupTableLinks["public.relojes"]["importar_marcaciones.reg_reloj"] = array();
		}
		$lookupTableLinks["public.relojes"]["importar_marcaciones.reg_reloj"]["edit"] = array("table" => "importar_marcaciones", "field" => "reg_reloj", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"] ) ) {
			$lookupTableLinks["public.tipos_ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"]["marcaciones.reg_observacion_tipo"] )) {
			$lookupTableLinks["public.tipos_ocurrencias"]["marcaciones.reg_observacion_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_ocurrencias"]["marcaciones.reg_observacion_tipo"]["edit"] = array("table" => "marcaciones", "field" => "reg_observacion_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.anhos"] ) ) {
			$lookupTableLinks["public.anhos"] = array();
		}
		if( !isset( $lookupTableLinks["public.anhos"]["marcaciones.reg_buscar_anho"] )) {
			$lookupTableLinks["public.anhos"]["marcaciones.reg_buscar_anho"] = array();
		}
		$lookupTableLinks["public.anhos"]["marcaciones.reg_buscar_anho"]["edit"] = array("table" => "marcaciones", "field" => "reg_buscar_anho", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"] ) ) {
			$lookupTableLinks["public.tipos_ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"]["marcaciones_funcionarios.reg_observacion_tipo"] )) {
			$lookupTableLinks["public.tipos_ocurrencias"]["marcaciones_funcionarios.reg_observacion_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_ocurrencias"]["marcaciones_funcionarios.reg_observacion_tipo"]["edit"] = array("table" => "marcaciones_funcionarios", "field" => "reg_observacion_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.anhos"] ) ) {
			$lookupTableLinks["public.anhos"] = array();
		}
		if( !isset( $lookupTableLinks["public.anhos"]["marcaciones_funcionarios.reg_buscar_anho"] )) {
			$lookupTableLinks["public.anhos"]["marcaciones_funcionarios.reg_buscar_anho"] = array();
		}
		$lookupTableLinks["public.anhos"]["marcaciones_funcionarios.reg_buscar_anho"]["edit"] = array("table" => "marcaciones_funcionarios", "field" => "reg_buscar_anho", "page" => "edit");
		if( !isset( $lookupTableLinks["public.anhos"] ) ) {
			$lookupTableLinks["public.anhos"] = array();
		}
		if( !isset( $lookupTableLinks["public.anhos"]["marcaciones_funcionarios_horas.reg_observacion_hasta"] )) {
			$lookupTableLinks["public.anhos"]["marcaciones_funcionarios_horas.reg_observacion_hasta"] = array();
		}
		$lookupTableLinks["public.anhos"]["marcaciones_funcionarios_horas.reg_observacion_hasta"]["edit"] = array("table" => "marcaciones_funcionarios_horas", "field" => "reg_observacion_hasta", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"] ) ) {
			$lookupTableLinks["public.tipos_ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"]["marcaciones_funcionarios_horas.reg_observacion_tipo"] )) {
			$lookupTableLinks["public.tipos_ocurrencias"]["marcaciones_funcionarios_horas.reg_observacion_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_ocurrencias"]["marcaciones_funcionarios_horas.reg_observacion_tipo"]["edit"] = array("table" => "marcaciones_funcionarios_horas", "field" => "reg_observacion_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.anhos"] ) ) {
			$lookupTableLinks["public.anhos"] = array();
		}
		if( !isset( $lookupTableLinks["public.anhos"]["marcaciones_funcionarios_horas.reg_buscar_anho"] )) {
			$lookupTableLinks["public.anhos"]["marcaciones_funcionarios_horas.reg_buscar_anho"] = array();
		}
		$lookupTableLinks["public.anhos"]["marcaciones_funcionarios_horas.reg_buscar_anho"]["edit"] = array("table" => "marcaciones_funcionarios_horas", "field" => "reg_buscar_anho", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["marcaciones_mensuales.reg_funcionario_buscar"] )) {
			$lookupTableLinks["personales_lista"]["marcaciones_mensuales.reg_funcionario_buscar"] = array();
		}
		$lookupTableLinks["personales_lista"]["marcaciones_mensuales.reg_funcionario_buscar"]["edit"] = array("table" => "marcaciones_mensuales", "field" => "reg_funcionario_buscar", "page" => "edit");
		if( !isset( $lookupTableLinks["public.anhos"] ) ) {
			$lookupTableLinks["public.anhos"] = array();
		}
		if( !isset( $lookupTableLinks["public.anhos"]["marcaciones_mensuales.reg_anho_buscar"] )) {
			$lookupTableLinks["public.anhos"]["marcaciones_mensuales.reg_anho_buscar"] = array();
		}
		$lookupTableLinks["public.anhos"]["marcaciones_mensuales.reg_anho_buscar"]["edit"] = array("table" => "marcaciones_mensuales", "field" => "reg_anho_buscar", "page" => "edit");
		if( !isset( $lookupTableLinks["public.meses"] ) ) {
			$lookupTableLinks["public.meses"] = array();
		}
		if( !isset( $lookupTableLinks["public.meses"]["marcaciones_mensuales.reg_mes_buscar"] )) {
			$lookupTableLinks["public.meses"]["marcaciones_mensuales.reg_mes_buscar"] = array();
		}
		$lookupTableLinks["public.meses"]["marcaciones_mensuales.reg_mes_buscar"]["edit"] = array("table" => "marcaciones_mensuales", "field" => "reg_mes_buscar", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["ocurrencias_compensacion.ocu_cod_persona"] )) {
			$lookupTableLinks["personales_lista"]["ocurrencias_compensacion.ocu_cod_persona"] = array();
		}
		$lookupTableLinks["personales_lista"]["ocurrencias_compensacion.ocu_cod_persona"]["edit"] = array("table" => "ocurrencias_compensacion", "field" => "ocu_cod_persona", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["ocurrencias_compensacion.ocu_funcionarios_afectados"] )) {
			$lookupTableLinks["personales_lista"]["ocurrencias_compensacion.ocu_funcionarios_afectados"] = array();
		}
		$lookupTableLinks["personales_lista"]["ocurrencias_compensacion.ocu_funcionarios_afectados"]["edit"] = array("table" => "ocurrencias_compensacion", "field" => "ocu_funcionarios_afectados", "page" => "edit");
		if( !isset( $lookupTableLinks["public.sedes"] ) ) {
			$lookupTableLinks["public.sedes"] = array();
		}
		if( !isset( $lookupTableLinks["public.sedes"]["ocurrencias_compensacion.ocu_tipo_grupo_sede"] )) {
			$lookupTableLinks["public.sedes"]["ocurrencias_compensacion.ocu_tipo_grupo_sede"] = array();
		}
		$lookupTableLinks["public.sedes"]["ocurrencias_compensacion.ocu_tipo_grupo_sede"]["edit"] = array("table" => "ocurrencias_compensacion", "field" => "ocu_tipo_grupo_sede", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["ocurrencias_reporte.ocu_cod_persona"] )) {
			$lookupTableLinks["personales_lista"]["ocurrencias_reporte.ocu_cod_persona"] = array();
		}
		$lookupTableLinks["personales_lista"]["ocurrencias_reporte.ocu_cod_persona"]["edit"] = array("table" => "ocurrencias_reporte", "field" => "ocu_cod_persona", "page" => "edit");
		if( !isset( $lookupTableLinks["public.meses"] ) ) {
			$lookupTableLinks["public.meses"] = array();
		}
		if( !isset( $lookupTableLinks["public.meses"]["ocurrencias_reporte.det_mes_gasto"] )) {
			$lookupTableLinks["public.meses"]["ocurrencias_reporte.det_mes_gasto"] = array();
		}
		$lookupTableLinks["public.meses"]["ocurrencias_reporte.det_mes_gasto"]["edit"] = array("table" => "ocurrencias_reporte", "field" => "det_mes_gasto", "page" => "edit");
		if( !isset( $lookupTableLinks["public.anhos"] ) ) {
			$lookupTableLinks["public.anhos"] = array();
		}
		if( !isset( $lookupTableLinks["public.anhos"]["ocurrencias_reporte.det_anho_gasto"] )) {
			$lookupTableLinks["public.anhos"]["ocurrencias_reporte.det_anho_gasto"] = array();
		}
		$lookupTableLinks["public.anhos"]["ocurrencias_reporte.det_anho_gasto"]["edit"] = array("table" => "ocurrencias_reporte", "field" => "det_anho_gasto", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"] ) ) {
			$lookupTableLinks["public.tipos_ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"]["ocurrencias_reporte.ocu_tipo"] )) {
			$lookupTableLinks["public.tipos_ocurrencias"]["ocurrencias_reporte.ocu_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_ocurrencias"]["ocurrencias_reporte.ocu_tipo"]["edit"] = array("table" => "ocurrencias_reporte", "field" => "ocu_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.departamentos"] ) ) {
			$lookupTableLinks["public.departamentos"] = array();
		}
		if( !isset( $lookupTableLinks["public.departamentos"]["personales_inactivos.departamentos_dep_cod"] )) {
			$lookupTableLinks["public.departamentos"]["personales_inactivos.departamentos_dep_cod"] = array();
		}
		$lookupTableLinks["public.departamentos"]["personales_inactivos.departamentos_dep_cod"]["edit"] = array("table" => "personales_inactivos", "field" => "departamentos_dep_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["personales_inactivos.dependencias_dep_cod"] )) {
			$lookupTableLinks["public.dependencias"]["personales_inactivos.dependencias_dep_cod"] = array();
		}
		$lookupTableLinks["public.dependencias"]["personales_inactivos.dependencias_dep_cod"]["edit"] = array("table" => "personales_inactivos", "field" => "dependencias_dep_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.paises"] ) ) {
			$lookupTableLinks["public.paises"] = array();
		}
		if( !isset( $lookupTableLinks["public.paises"]["personales_inactivos.paises_pai_cod"] )) {
			$lookupTableLinks["public.paises"]["personales_inactivos.paises_pai_cod"] = array();
		}
		$lookupTableLinks["public.paises"]["personales_inactivos.paises_pai_cod"]["edit"] = array("table" => "personales_inactivos", "field" => "paises_pai_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.ciudades"] ) ) {
			$lookupTableLinks["public.ciudades"] = array();
		}
		if( !isset( $lookupTableLinks["public.ciudades"]["personales_inactivos.ciudades_ciu_cod"] )) {
			$lookupTableLinks["public.ciudades"]["personales_inactivos.ciudades_ciu_cod"] = array();
		}
		$lookupTableLinks["public.ciudades"]["personales_inactivos.ciudades_ciu_cod"]["edit"] = array("table" => "personales_inactivos", "field" => "ciudades_ciu_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.profesiones"] ) ) {
			$lookupTableLinks["public.profesiones"] = array();
		}
		if( !isset( $lookupTableLinks["public.profesiones"]["personales_inactivos.profesiones_pro_cod"] )) {
			$lookupTableLinks["public.profesiones"]["personales_inactivos.profesiones_pro_cod"] = array();
		}
		$lookupTableLinks["public.profesiones"]["personales_inactivos.profesiones_pro_cod"]["edit"] = array("table" => "personales_inactivos", "field" => "profesiones_pro_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipo_funcionario"] ) ) {
			$lookupTableLinks["public.tipo_funcionario"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipo_funcionario"]["personales_inactivos.tipo_funcionario_tfun_cod"] )) {
			$lookupTableLinks["public.tipo_funcionario"]["personales_inactivos.tipo_funcionario_tfun_cod"] = array();
		}
		$lookupTableLinks["public.tipo_funcionario"]["personales_inactivos.tipo_funcionario_tfun_cod"]["edit"] = array("table" => "personales_inactivos", "field" => "tipo_funcionario_tfun_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["personales_inactivos.per_ci"] )) {
			$lookupTableLinks["public.personales"]["personales_inactivos.per_ci"] = array();
		}
		$lookupTableLinks["public.personales"]["personales_inactivos.per_ci"]["edit"] = array("table" => "personales_inactivos", "field" => "per_ci", "page" => "edit");
		if( !isset( $lookupTableLinks["public.sexos"] ) ) {
			$lookupTableLinks["public.sexos"] = array();
		}
		if( !isset( $lookupTableLinks["public.sexos"]["personales_inactivos.per_sexo"] )) {
			$lookupTableLinks["public.sexos"]["personales_inactivos.per_sexo"] = array();
		}
		$lookupTableLinks["public.sexos"]["personales_inactivos.per_sexo"]["edit"] = array("table" => "personales_inactivos", "field" => "per_sexo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.sedes"] ) ) {
			$lookupTableLinks["public.sedes"] = array();
		}
		if( !isset( $lookupTableLinks["public.sedes"]["personales_inactivos.per_sede"] )) {
			$lookupTableLinks["public.sedes"]["personales_inactivos.per_sede"] = array();
		}
		$lookupTableLinks["public.sedes"]["personales_inactivos.per_sede"]["edit"] = array("table" => "personales_inactivos", "field" => "per_sede", "page" => "edit");
		if( !isset( $lookupTableLinks["public.cargos"] ) ) {
			$lookupTableLinks["public.cargos"] = array();
		}
		if( !isset( $lookupTableLinks["public.cargos"]["personales_jefes.car_descri"] )) {
			$lookupTableLinks["public.cargos"]["personales_jefes.car_descri"] = array();
		}
		$lookupTableLinks["public.cargos"]["personales_jefes.car_descri"]["edit"] = array("table" => "personales_jefes", "field" => "car_descri", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["turnos_actuales.tur_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["turnos_actuales.tur_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["turnos_actuales.tur_cod_personal"]["edit"] = array("table" => "turnos_actuales", "field" => "tur_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["turnos_actuales.tur_estado"] )) {
			$lookupTableLinks["public.referenciales"]["turnos_actuales.tur_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["turnos_actuales.tur_estado"]["edit"] = array("table" => "turnos_actuales", "field" => "tur_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["public.parametros"] ) ) {
			$lookupTableLinks["public.parametros"] = array();
		}
		if( !isset( $lookupTableLinks["public.parametros"]["turnos_actuales.tur_tolerancia"] )) {
			$lookupTableLinks["public.parametros"]["turnos_actuales.tur_tolerancia"] = array();
		}
		$lookupTableLinks["public.parametros"]["turnos_actuales.tur_tolerancia"]["edit"] = array("table" => "turnos_actuales", "field" => "tur_tolerancia", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_turnos"] ) ) {
			$lookupTableLinks["public.tipos_turnos"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_turnos"]["turnos_funcionarios.tur_tipo"] )) {
			$lookupTableLinks["public.tipos_turnos"]["turnos_funcionarios.tur_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_turnos"]["turnos_funcionarios.tur_tipo"]["edit"] = array("table" => "turnos_funcionarios", "field" => "tur_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["turnos_funcionarios.tur_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["turnos_funcionarios.tur_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["turnos_funcionarios.tur_cod_personal"]["edit"] = array("table" => "turnos_funcionarios", "field" => "tur_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["turnos_funcionarios.tur_estado"] )) {
			$lookupTableLinks["public.referenciales"]["turnos_funcionarios.tur_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["turnos_funcionarios.tur_estado"]["edit"] = array("table" => "turnos_funcionarios", "field" => "tur_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipo_cargos"] ) ) {
			$lookupTableLinks["public.tipo_cargos"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipo_cargos"]["cargos.car_cod_tipo_cargo"] )) {
			$lookupTableLinks["public.tipo_cargos"]["cargos.car_cod_tipo_cargo"] = array();
		}
		$lookupTableLinks["public.tipo_cargos"]["cargos.car_cod_tipo_cargo"]["edit"] = array("table" => "public.cargos", "field" => "car_cod_tipo_cargo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.ocurrencias"] ) ) {
			$lookupTableLinks["public.ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.ocurrencias"]["compensaciones.com_cod_ocurrencia"] )) {
			$lookupTableLinks["public.ocurrencias"]["compensaciones.com_cod_ocurrencia"] = array();
		}
		$lookupTableLinks["public.ocurrencias"]["compensaciones.com_cod_ocurrencia"]["edit"] = array("table" => "public.compensaciones", "field" => "com_cod_ocurrencia", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["compensaciones.com_cod_personal"] )) {
			$lookupTableLinks["public.personales"]["compensaciones.com_cod_personal"] = array();
		}
		$lookupTableLinks["public.personales"]["compensaciones.com_cod_personal"]["edit"] = array("table" => "public.compensaciones", "field" => "com_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.paises"] ) ) {
			$lookupTableLinks["public.paises"] = array();
		}
		if( !isset( $lookupTableLinks["public.paises"]["departamentos.dep_cod_pais"] )) {
			$lookupTableLinks["public.paises"]["departamentos.dep_cod_pais"] = array();
		}
		$lookupTableLinks["public.paises"]["departamentos.dep_cod_pais"]["edit"] = array("table" => "public.departamentos", "field" => "dep_cod_pais", "page" => "edit");
		if( !isset( $lookupTableLinks["public.ocurrencias"] ) ) {
			$lookupTableLinks["public.ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.ocurrencias"]["detalle_ocurrencias.det_cod_ocurrencia"] )) {
			$lookupTableLinks["public.ocurrencias"]["detalle_ocurrencias.det_cod_ocurrencia"] = array();
		}
		$lookupTableLinks["public.ocurrencias"]["detalle_ocurrencias.det_cod_ocurrencia"]["edit"] = array("table" => "public.detalle_ocurrencias", "field" => "det_cod_ocurrencia", "page" => "edit");
		if( !isset( $lookupTableLinks["public.meses"] ) ) {
			$lookupTableLinks["public.meses"] = array();
		}
		if( !isset( $lookupTableLinks["public.meses"]["detalle_ocurrencias.det_mes_gasto"] )) {
			$lookupTableLinks["public.meses"]["detalle_ocurrencias.det_mes_gasto"] = array();
		}
		$lookupTableLinks["public.meses"]["detalle_ocurrencias.det_mes_gasto"]["edit"] = array("table" => "public.detalle_ocurrencias", "field" => "det_mes_gasto", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["detalle_ocurrencias.det_cod_persona"] )) {
			$lookupTableLinks["public.personales"]["detalle_ocurrencias.det_cod_persona"] = array();
		}
		$lookupTableLinks["public.personales"]["detalle_ocurrencias.det_cod_persona"]["edit"] = array("table" => "public.detalle_ocurrencias", "field" => "det_cod_persona", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["faltas.fal_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["faltas.fal_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["faltas.fal_cod_personal"]["edit"] = array("table" => "public.faltas", "field" => "fal_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["faltas.fal_cedula"] )) {
			$lookupTableLinks["public.personales"]["faltas.fal_cedula"] = array();
		}
		$lookupTableLinks["public.personales"]["faltas.fal_cedula"]["edit"] = array("table" => "public.faltas", "field" => "fal_cedula", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["faltas.fal_cod_tipo"] )) {
			$lookupTableLinks["public.referenciales"]["faltas.fal_cod_tipo"] = array();
		}
		$lookupTableLinks["public.referenciales"]["faltas.fal_cod_tipo"]["edit"] = array("table" => "public.faltas", "field" => "fal_cod_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.meses"] ) ) {
			$lookupTableLinks["public.meses"] = array();
		}
		if( !isset( $lookupTableLinks["public.meses"]["faltas.fal_mes"] )) {
			$lookupTableLinks["public.meses"]["faltas.fal_mes"] = array();
		}
		$lookupTableLinks["public.meses"]["faltas.fal_mes"]["edit"] = array("table" => "public.faltas", "field" => "fal_mes", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipo_feriados"] ) ) {
			$lookupTableLinks["public.tipo_feriados"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipo_feriados"]["feriados.fer_cod_tipo"] )) {
			$lookupTableLinks["public.tipo_feriados"]["feriados.fer_cod_tipo"] = array();
		}
		$lookupTableLinks["public.tipo_feriados"]["feriados.fer_cod_tipo"]["edit"] = array("table" => "public.feriados", "field" => "fer_cod_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.numeros"] ) ) {
			$lookupTableLinks["public.numeros"] = array();
		}
		if( !isset( $lookupTableLinks["public.numeros"]["generar_compensaciones.gen_dias"] )) {
			$lookupTableLinks["public.numeros"]["generar_compensaciones.gen_dias"] = array();
		}
		$lookupTableLinks["public.numeros"]["generar_compensaciones.gen_dias"]["edit"] = array("table" => "public.generar_compensaciones", "field" => "gen_dias", "page" => "edit");
		if( !isset( $lookupTableLinks["public.ocurrencias"] ) ) {
			$lookupTableLinks["public.ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.ocurrencias"]["generar_compensaciones.gen_cod_ocurrencia"] )) {
			$lookupTableLinks["public.ocurrencias"]["generar_compensaciones.gen_cod_ocurrencia"] = array();
		}
		$lookupTableLinks["public.ocurrencias"]["generar_compensaciones.gen_cod_ocurrencia"]["edit"] = array("table" => "public.generar_compensaciones", "field" => "gen_cod_ocurrencia", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["generar_compensaciones.gen_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["generar_compensaciones.gen_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["generar_compensaciones.gen_cod_personal"]["edit"] = array("table" => "public.generar_compensaciones", "field" => "gen_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["horas_personales.hor_cod_personal"] )) {
			$lookupTableLinks["public.personales"]["horas_personales.hor_cod_personal"] = array();
		}
		$lookupTableLinks["public.personales"]["horas_personales.hor_cod_personal"]["edit"] = array("table" => "public.horas_personales", "field" => "hor_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["horas_personales.hor_cedula"] )) {
			$lookupTableLinks["public.personales"]["horas_personales.hor_cedula"] = array();
		}
		$lookupTableLinks["public.personales"]["horas_personales.hor_cedula"]["edit"] = array("table" => "public.horas_personales", "field" => "hor_cedula", "page" => "edit");
		if( !isset( $lookupTableLinks["public.meses"] ) ) {
			$lookupTableLinks["public.meses"] = array();
		}
		if( !isset( $lookupTableLinks["public.meses"]["horas_personales.hor_mes"] )) {
			$lookupTableLinks["public.meses"]["horas_personales.hor_mes"] = array();
		}
		$lookupTableLinks["public.meses"]["horas_personales.hor_mes"]["edit"] = array("table" => "public.horas_personales", "field" => "hor_mes", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["observaciones.obs_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["observaciones.obs_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["observaciones.obs_cod_personal"]["edit"] = array("table" => "public.observaciones", "field" => "obs_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.anhos"] ) ) {
			$lookupTableLinks["public.anhos"] = array();
		}
		if( !isset( $lookupTableLinks["public.anhos"]["observaciones.obs_anho"] )) {
			$lookupTableLinks["public.anhos"]["observaciones.obs_anho"] = array();
		}
		$lookupTableLinks["public.anhos"]["observaciones.obs_anho"]["edit"] = array("table" => "public.observaciones", "field" => "obs_anho", "page" => "edit");
		if( !isset( $lookupTableLinks["public.meses"] ) ) {
			$lookupTableLinks["public.meses"] = array();
		}
		if( !isset( $lookupTableLinks["public.meses"]["observaciones.obs_mes"] )) {
			$lookupTableLinks["public.meses"]["observaciones.obs_mes"] = array();
		}
		$lookupTableLinks["public.meses"]["observaciones.obs_mes"]["edit"] = array("table" => "public.observaciones", "field" => "obs_mes", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["observaciones_asistencia.obs_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["observaciones_asistencia.obs_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["observaciones_asistencia.obs_cod_personal"]["edit"] = array("table" => "public.observaciones_asistencia", "field" => "obs_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["observaciones_comisionamiento.obs_funcionario"] )) {
			$lookupTableLinks["personales_lista"]["observaciones_comisionamiento.obs_funcionario"] = array();
		}
		$lookupTableLinks["personales_lista"]["observaciones_comisionamiento.obs_funcionario"]["edit"] = array("table" => "public.observaciones_comisionamiento", "field" => "obs_funcionario", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["ocurrencias.ocu_cod_persona"] )) {
			$lookupTableLinks["personales_lista"]["ocurrencias.ocu_cod_persona"] = array();
		}
		$lookupTableLinks["personales_lista"]["ocurrencias.ocu_cod_persona"]["edit"] = array("table" => "public.ocurrencias", "field" => "ocu_cod_persona", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"] ) ) {
			$lookupTableLinks["public.tipos_ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"]["ocurrencias.ocu_tipo"] )) {
			$lookupTableLinks["public.tipos_ocurrencias"]["ocurrencias.ocu_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_ocurrencias"]["ocurrencias.ocu_tipo"]["edit"] = array("table" => "public.ocurrencias", "field" => "ocu_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["ocurrencias.ocu_tipo_grupo"] )) {
			$lookupTableLinks["public.referenciales"]["ocurrencias.ocu_tipo_grupo"] = array();
		}
		$lookupTableLinks["public.referenciales"]["ocurrencias.ocu_tipo_grupo"]["edit"] = array("table" => "public.ocurrencias", "field" => "ocu_tipo_grupo", "page" => "edit");
		if( !isset( $lookupTableLinks["funcionarios"] ) ) {
			$lookupTableLinks["funcionarios"] = array();
		}
		if( !isset( $lookupTableLinks["funcionarios"]["ocurrencias.ocu_funcionarios_afectados"] )) {
			$lookupTableLinks["funcionarios"]["ocurrencias.ocu_funcionarios_afectados"] = array();
		}
		$lookupTableLinks["funcionarios"]["ocurrencias.ocu_funcionarios_afectados"]["edit"] = array("table" => "public.ocurrencias", "field" => "ocu_funcionarios_afectados", "page" => "edit");
		if( !isset( $lookupTableLinks["public.sedes"] ) ) {
			$lookupTableLinks["public.sedes"] = array();
		}
		if( !isset( $lookupTableLinks["public.sedes"]["ocurrencias.ocu_tipo_grupo_sede"] )) {
			$lookupTableLinks["public.sedes"]["ocurrencias.ocu_tipo_grupo_sede"] = array();
		}
		$lookupTableLinks["public.sedes"]["ocurrencias.ocu_tipo_grupo_sede"]["edit"] = array("table" => "public.ocurrencias", "field" => "ocu_tipo_grupo_sede", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["parametros.par_estado"] )) {
			$lookupTableLinks["public.referenciales"]["parametros.par_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["parametros.par_estado"]["edit"] = array("table" => "public.parametros", "field" => "par_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["public.anhos"] ) ) {
			$lookupTableLinks["public.anhos"] = array();
		}
		if( !isset( $lookupTableLinks["public.anhos"]["parametros.par_anho"] )) {
			$lookupTableLinks["public.anhos"]["parametros.par_anho"] = array();
		}
		$lookupTableLinks["public.anhos"]["parametros.par_anho"]["edit"] = array("table" => "public.parametros", "field" => "par_anho", "page" => "edit");
		if( !isset( $lookupTableLinks["public.usuarios"] ) ) {
			$lookupTableLinks["public.usuarios"] = array();
		}
		if( !isset( $lookupTableLinks["public.usuarios"]["parametros.par_usuario"] )) {
			$lookupTableLinks["public.usuarios"]["parametros.par_usuario"] = array();
		}
		$lookupTableLinks["public.usuarios"]["parametros.par_usuario"]["edit"] = array("table" => "public.parametros", "field" => "par_usuario", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["tipos_ocurrencias.tip_dias"] )) {
			$lookupTableLinks["public.referenciales"]["tipos_ocurrencias.tip_dias"] = array();
		}
		$lookupTableLinks["public.referenciales"]["tipos_ocurrencias.tip_dias"]["edit"] = array("table" => "public.tipos_ocurrencias", "field" => "tip_dias", "page" => "edit");
		if( !isset( $lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"] ) ) {
			$lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"] = array();
		}
		if( !isset( $lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"]["tipos_ocurrencias.tip_presentacion_referencia"] )) {
			$lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"]["tipos_ocurrencias.tip_presentacion_referencia"] = array();
		}
		$lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"]["tipos_ocurrencias.tip_presentacion_referencia"]["edit"] = array("table" => "public.tipos_ocurrencias", "field" => "tip_presentacion_referencia", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["usuarios.usu_dependencia"] )) {
			$lookupTableLinks["public.dependencias"]["usuarios.usu_dependencia"] = array();
		}
		$lookupTableLinks["public.dependencias"]["usuarios.usu_dependencia"]["edit"] = array("table" => "public.usuarios", "field" => "usu_dependencia", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["usuarios.usu_personal"] )) {
			$lookupTableLinks["personales_lista"]["usuarios.usu_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["usuarios.usu_personal"]["edit"] = array("table" => "public.usuarios", "field" => "usu_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.roles"] ) ) {
			$lookupTableLinks["public.roles"] = array();
		}
		if( !isset( $lookupTableLinks["public.roles"]["usuarios.rol"] )) {
			$lookupTableLinks["public.roles"]["usuarios.rol"] = array();
		}
		$lookupTableLinks["public.roles"]["usuarios.rol"]["edit"] = array("table" => "public.usuarios", "field" => "rol", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["usuarios.active"] )) {
			$lookupTableLinks["public.referenciales"]["usuarios.active"] = array();
		}
		$lookupTableLinks["public.referenciales"]["usuarios.active"]["edit"] = array("table" => "public.usuarios", "field" => "active", "page" => "edit");
		if( !isset( $lookupTableLinks["public.cargos"] ) ) {
			$lookupTableLinks["public.cargos"] = array();
		}
		if( !isset( $lookupTableLinks["public.cargos"]["tolerancias.tol_cod_cargo"] )) {
			$lookupTableLinks["public.cargos"]["tolerancias.tol_cod_cargo"] = array();
		}
		$lookupTableLinks["public.cargos"]["tolerancias.tol_cod_cargo"]["edit"] = array("table" => "public.tolerancias", "field" => "tol_cod_cargo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_turnos"] ) ) {
			$lookupTableLinks["public.tipos_turnos"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_turnos"]["tolerancias.tol_cod_turno"] )) {
			$lookupTableLinks["public.tipos_turnos"]["tolerancias.tol_cod_turno"] = array();
		}
		$lookupTableLinks["public.tipos_turnos"]["tolerancias.tol_cod_turno"]["edit"] = array("table" => "public.tolerancias", "field" => "tol_cod_turno", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["tolerancias_especiales.tol_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["tolerancias_especiales.tol_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["tolerancias_especiales.tol_cod_personal"]["edit"] = array("table" => "public.tolerancias_especiales", "field" => "tol_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["tolerancias_especiales.tol_tipo"] )) {
			$lookupTableLinks["public.referenciales"]["tolerancias_especiales.tol_tipo"] = array();
		}
		$lookupTableLinks["public.referenciales"]["tolerancias_especiales.tol_tipo"]["edit"] = array("table" => "public.tolerancias_especiales", "field" => "tol_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.sedes"] ) ) {
			$lookupTableLinks["public.sedes"] = array();
		}
		if( !isset( $lookupTableLinks["public.sedes"]["tolerancias_especiales.tol_sed_cod"] )) {
			$lookupTableLinks["public.sedes"]["tolerancias_especiales.tol_sed_cod"] = array();
		}
		$lookupTableLinks["public.sedes"]["tolerancias_especiales.tol_sed_cod"]["edit"] = array("table" => "public.tolerancias_especiales", "field" => "tol_sed_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["vacaciones.vac_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["vacaciones.vac_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["vacaciones.vac_cod_personal"]["edit"] = array("table" => "public.vacaciones", "field" => "vac_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.anhos"] ) ) {
			$lookupTableLinks["public.anhos"] = array();
		}
		if( !isset( $lookupTableLinks["public.anhos"]["vacaciones.vac_periodo"] )) {
			$lookupTableLinks["public.anhos"]["vacaciones.vac_periodo"] = array();
		}
		$lookupTableLinks["public.anhos"]["vacaciones.vac_periodo"]["edit"] = array("table" => "public.vacaciones", "field" => "vac_periodo", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["idiomas.personales_per_cod"] )) {
			$lookupTableLinks["personales_lista"]["idiomas.personales_per_cod"] = array();
		}
		$lookupTableLinks["personales_lista"]["idiomas.personales_per_cod"]["edit"] = array("table" => "public.idiomas", "field" => "personales_per_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["ocurrencias_acumulado.ocu_cod_persona"] )) {
			$lookupTableLinks["personales_lista"]["ocurrencias_acumulado.ocu_cod_persona"] = array();
		}
		$lookupTableLinks["personales_lista"]["ocurrencias_acumulado.ocu_cod_persona"]["edit"] = array("table" => "ocurrencias_acumulado", "field" => "ocu_cod_persona", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"] ) ) {
			$lookupTableLinks["public.tipos_ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"]["ocurrencias_acumulado.ocu_tipo"] )) {
			$lookupTableLinks["public.tipos_ocurrencias"]["ocurrencias_acumulado.ocu_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_ocurrencias"]["ocurrencias_acumulado.ocu_tipo"]["edit"] = array("table" => "ocurrencias_acumulado", "field" => "ocu_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["admin_usuarios.usu_dependencia"] )) {
			$lookupTableLinks["public.dependencias"]["admin_usuarios.usu_dependencia"] = array();
		}
		$lookupTableLinks["public.dependencias"]["admin_usuarios.usu_dependencia"]["edit"] = array("table" => "admin_usuarios", "field" => "usu_dependencia", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["admin_usuarios.usu_personal"] )) {
			$lookupTableLinks["personales_lista"]["admin_usuarios.usu_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["admin_usuarios.usu_personal"]["edit"] = array("table" => "admin_usuarios", "field" => "usu_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["designaciones.des_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["designaciones.des_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["designaciones.des_cod_personal"]["edit"] = array("table" => "public.designaciones", "field" => "des_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.cargos"] ) ) {
			$lookupTableLinks["public.cargos"] = array();
		}
		if( !isset( $lookupTableLinks["public.cargos"]["designaciones.des_cod_cargo"] )) {
			$lookupTableLinks["public.cargos"]["designaciones.des_cod_cargo"] = array();
		}
		$lookupTableLinks["public.cargos"]["designaciones.des_cod_cargo"]["edit"] = array("table" => "public.designaciones", "field" => "des_cod_cargo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["designaciones.des_estado"] )) {
			$lookupTableLinks["public.referenciales"]["designaciones.des_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["designaciones.des_estado"]["edit"] = array("table" => "public.designaciones", "field" => "des_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_turnos"] ) ) {
			$lookupTableLinks["public.tipos_turnos"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_turnos"]["turnos1.tur_tipo"] )) {
			$lookupTableLinks["public.tipos_turnos"]["turnos1.tur_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_turnos"]["turnos1.tur_tipo"]["edit"] = array("table" => "turnos", "field" => "tur_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["turnos1.tur_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["turnos1.tur_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["turnos1.tur_cod_personal"]["edit"] = array("table" => "turnos", "field" => "tur_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["turnos1.tur_estado"] )) {
			$lookupTableLinks["public.referenciales"]["turnos1.tur_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["turnos1.tur_estado"]["edit"] = array("table" => "turnos", "field" => "tur_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tolerancias_entrada"] ) ) {
			$lookupTableLinks["public.tolerancias_entrada"] = array();
		}
		if( !isset( $lookupTableLinks["public.tolerancias_entrada"]["turnos1.tur_tolerancia"] )) {
			$lookupTableLinks["public.tolerancias_entrada"]["turnos1.tur_tolerancia"] = array();
		}
		$lookupTableLinks["public.tolerancias_entrada"]["turnos1.tur_tolerancia"]["edit"] = array("table" => "turnos", "field" => "tur_tolerancia", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["contratos1.con_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["contratos1.con_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["contratos1.con_cod_personal"]["edit"] = array("table" => "contratos", "field" => "con_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["usuarios1.usu_dependencia"] )) {
			$lookupTableLinks["public.dependencias"]["usuarios1.usu_dependencia"] = array();
		}
		$lookupTableLinks["public.dependencias"]["usuarios1.usu_dependencia"]["edit"] = array("table" => "usuarios", "field" => "usu_dependencia", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["usuarios1.usu_personal"] )) {
			$lookupTableLinks["personales_lista"]["usuarios1.usu_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["usuarios1.usu_personal"]["edit"] = array("table" => "usuarios", "field" => "usu_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["designaciones1.des_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["designaciones1.des_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["designaciones1.des_cod_personal"]["edit"] = array("table" => "designaciones", "field" => "des_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.cargos"] ) ) {
			$lookupTableLinks["public.cargos"] = array();
		}
		if( !isset( $lookupTableLinks["public.cargos"]["designaciones1.des_cod_cargo"] )) {
			$lookupTableLinks["public.cargos"]["designaciones1.des_cod_cargo"] = array();
		}
		$lookupTableLinks["public.cargos"]["designaciones1.des_cod_cargo"]["edit"] = array("table" => "designaciones", "field" => "des_cod_cargo", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["designaciones1.des_estado"] )) {
			$lookupTableLinks["public.referenciales"]["designaciones1.des_estado"] = array();
		}
		$lookupTableLinks["public.referenciales"]["designaciones1.des_estado"]["edit"] = array("table" => "designaciones", "field" => "des_estado", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["compensaciones_completas.com_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["compensaciones_completas.com_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["compensaciones_completas.com_cod_personal"]["edit"] = array("table" => "public.compensaciones_completas", "field" => "com_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.ocurrencias"] ) ) {
			$lookupTableLinks["public.ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.ocurrencias"]["compensaciones_completas.com_cod_ocurrencia"] )) {
			$lookupTableLinks["public.ocurrencias"]["compensaciones_completas.com_cod_ocurrencia"] = array();
		}
		$lookupTableLinks["public.ocurrencias"]["compensaciones_completas.com_cod_ocurrencia"]["edit"] = array("table" => "public.compensaciones_completas", "field" => "com_cod_ocurrencia", "page" => "edit");
		if( !isset( $lookupTableLinks["public.compensaciones_completas"] ) ) {
			$lookupTableLinks["public.compensaciones_completas"] = array();
		}
		if( !isset( $lookupTableLinks["public.compensaciones_completas"]["compensaciones_detalles.com_cod"] )) {
			$lookupTableLinks["public.compensaciones_completas"]["compensaciones_detalles.com_cod"] = array();
		}
		$lookupTableLinks["public.compensaciones_completas"]["compensaciones_detalles.com_cod"]["edit"] = array("table" => "public.compensaciones_detalles", "field" => "com_cod", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["permisos_funcionarios.id_funcionario"] )) {
			$lookupTableLinks["public.personales"]["permisos_funcionarios.id_funcionario"] = array();
		}
		$lookupTableLinks["public.personales"]["permisos_funcionarios.id_funcionario"]["edit"] = array("table" => "rrhh_permisos.permisos_funcionarios", "field" => "id_funcionario", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipo_funcionario"] ) ) {
			$lookupTableLinks["public.tipo_funcionario"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipo_funcionario"]["permisos_funcionarios.tipo_vinculacion"] )) {
			$lookupTableLinks["public.tipo_funcionario"]["permisos_funcionarios.tipo_vinculacion"] = array();
		}
		$lookupTableLinks["public.tipo_funcionario"]["permisos_funcionarios.tipo_vinculacion"]["edit"] = array("table" => "rrhh_permisos.permisos_funcionarios", "field" => "tipo_vinculacion", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["permisos_funcionarios.dependencia_id"] )) {
			$lookupTableLinks["public.dependencias"]["permisos_funcionarios.dependencia_id"] = array();
		}
		$lookupTableLinks["public.dependencias"]["permisos_funcionarios.dependencia_id"]["edit"] = array("table" => "rrhh_permisos.permisos_funcionarios", "field" => "dependencia_id", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"] ) ) {
			$lookupTableLinks["public.tipos_ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"]["permisos_funcionarios.motivo_id"] )) {
			$lookupTableLinks["public.tipos_ocurrencias"]["permisos_funcionarios.motivo_id"] = array();
		}
		$lookupTableLinks["public.tipos_ocurrencias"]["permisos_funcionarios.motivo_id"]["edit"] = array("table" => "rrhh_permisos.permisos_funcionarios", "field" => "motivo_id", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["permisos_funcionarios.solicitado_por"] )) {
			$lookupTableLinks["public.personales"]["permisos_funcionarios.solicitado_por"] = array();
		}
		$lookupTableLinks["public.personales"]["permisos_funcionarios.solicitado_por"]["edit"] = array("table" => "rrhh_permisos.permisos_funcionarios", "field" => "solicitado_por", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["permisos_funcionarios.decidido_por"] )) {
			$lookupTableLinks["public.personales"]["permisos_funcionarios.decidido_por"] = array();
		}
		$lookupTableLinks["public.personales"]["permisos_funcionarios.decidido_por"]["edit"] = array("table" => "rrhh_permisos.permisos_funcionarios", "field" => "decidido_por", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["permisos_funcionarios.rrhh_decidido_por"] )) {
			$lookupTableLinks["public.personales"]["permisos_funcionarios.rrhh_decidido_por"] = array();
		}
		$lookupTableLinks["public.personales"]["permisos_funcionarios.rrhh_decidido_por"]["edit"] = array("table" => "rrhh_permisos.permisos_funcionarios", "field" => "rrhh_decidido_por", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["vacacion.id_funcionario"] )) {
			$lookupTableLinks["public.personales"]["vacacion.id_funcionario"] = array();
		}
		$lookupTableLinks["public.personales"]["vacacion.id_funcionario"]["edit"] = array("table" => "vacacion", "field" => "id_funcionario", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipo_funcionario"] ) ) {
			$lookupTableLinks["public.tipo_funcionario"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipo_funcionario"]["vacacion.tipo_vinculacion"] )) {
			$lookupTableLinks["public.tipo_funcionario"]["vacacion.tipo_vinculacion"] = array();
		}
		$lookupTableLinks["public.tipo_funcionario"]["vacacion.tipo_vinculacion"]["edit"] = array("table" => "vacacion", "field" => "tipo_vinculacion", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["vacacion.dependencia_id"] )) {
			$lookupTableLinks["public.dependencias"]["vacacion.dependencia_id"] = array();
		}
		$lookupTableLinks["public.dependencias"]["vacacion.dependencia_id"]["edit"] = array("table" => "vacacion", "field" => "dependencia_id", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias_vacaciones"] ) ) {
			$lookupTableLinks["public.tipos_ocurrencias_vacaciones"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias_vacaciones"]["vacacion.motivo_id"] )) {
			$lookupTableLinks["public.tipos_ocurrencias_vacaciones"]["vacacion.motivo_id"] = array();
		}
		$lookupTableLinks["public.tipos_ocurrencias_vacaciones"]["vacacion.motivo_id"]["edit"] = array("table" => "vacacion", "field" => "motivo_id", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["vacacion.solicitado_por"] )) {
			$lookupTableLinks["public.personales"]["vacacion.solicitado_por"] = array();
		}
		$lookupTableLinks["public.personales"]["vacacion.solicitado_por"]["edit"] = array("table" => "vacacion", "field" => "solicitado_por", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["vacacion.decidido_por"] )) {
			$lookupTableLinks["public.personales"]["vacacion.decidido_por"] = array();
		}
		$lookupTableLinks["public.personales"]["vacacion.decidido_por"]["edit"] = array("table" => "vacacion", "field" => "decidido_por", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["vacacion.rrhh_decidido_por"] )) {
			$lookupTableLinks["public.personales"]["vacacion.rrhh_decidido_por"] = array();
		}
		$lookupTableLinks["public.personales"]["vacacion.rrhh_decidido_por"]["edit"] = array("table" => "vacacion", "field" => "rrhh_decidido_por", "page" => "edit");
		if( !isset( $lookupTableLinks["public.referenciales"] ) ) {
			$lookupTableLinks["public.referenciales"] = array();
		}
		if( !isset( $lookupTableLinks["public.referenciales"]["tipos_ocurrencias_vacaciones.tip_dias"] )) {
			$lookupTableLinks["public.referenciales"]["tipos_ocurrencias_vacaciones.tip_dias"] = array();
		}
		$lookupTableLinks["public.referenciales"]["tipos_ocurrencias_vacaciones.tip_dias"]["edit"] = array("table" => "public.tipos_ocurrencias_vacaciones", "field" => "tip_dias", "page" => "edit");
		if( !isset( $lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"] ) ) {
			$lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"] = array();
		}
		if( !isset( $lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"]["tipos_ocurrencias_vacaciones.tip_presentacion_referencia"] )) {
			$lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"]["tipos_ocurrencias_vacaciones.tip_presentacion_referencia"] = array();
		}
		$lookupTableLinks["rrhh_permisos.tipos_referencia_presentacion"]["tipos_ocurrencias_vacaciones.tip_presentacion_referencia"]["edit"] = array("table" => "public.tipos_ocurrencias_vacaciones", "field" => "tip_presentacion_referencia", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["legajos_funcionarios.leg_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["legajos_funcionarios.leg_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["legajos_funcionarios.leg_cod_personal"]["edit"] = array("table" => "public.legajos_funcionarios", "field" => "leg_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_legajos"] ) ) {
			$lookupTableLinks["public.tipos_legajos"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_legajos"]["legajos_funcionarios.leg_cod_tipo"] )) {
			$lookupTableLinks["public.tipos_legajos"]["legajos_funcionarios.leg_cod_tipo"] = array();
		}
		$lookupTableLinks["public.tipos_legajos"]["legajos_funcionarios.leg_cod_tipo"]["edit"] = array("table" => "public.legajos_funcionarios", "field" => "leg_cod_tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["personales_lista"] ) ) {
			$lookupTableLinks["personales_lista"] = array();
		}
		if( !isset( $lookupTableLinks["personales_lista"]["legajos_admin.leg_cod_personal"] )) {
			$lookupTableLinks["personales_lista"]["legajos_admin.leg_cod_personal"] = array();
		}
		$lookupTableLinks["personales_lista"]["legajos_admin.leg_cod_personal"]["edit"] = array("table" => "public.legajos_admin", "field" => "leg_cod_personal", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.id_funcionario"] )) {
			$lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.id_funcionario"] = array();
		}
		$lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.id_funcionario"]["edit"] = array("table" => "rrhh_permisos.permisos_pendiente_aprobacion_jefe", "field" => "id_funcionario", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipo_funcionario"] ) ) {
			$lookupTableLinks["public.tipo_funcionario"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipo_funcionario"]["permisos_pendiente_aprobacion_jefe.tipo_vinculacion"] )) {
			$lookupTableLinks["public.tipo_funcionario"]["permisos_pendiente_aprobacion_jefe.tipo_vinculacion"] = array();
		}
		$lookupTableLinks["public.tipo_funcionario"]["permisos_pendiente_aprobacion_jefe.tipo_vinculacion"]["edit"] = array("table" => "rrhh_permisos.permisos_pendiente_aprobacion_jefe", "field" => "tipo_vinculacion", "page" => "edit");
		if( !isset( $lookupTableLinks["public.dependencias"] ) ) {
			$lookupTableLinks["public.dependencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.dependencias"]["permisos_pendiente_aprobacion_jefe.dependencia_id"] )) {
			$lookupTableLinks["public.dependencias"]["permisos_pendiente_aprobacion_jefe.dependencia_id"] = array();
		}
		$lookupTableLinks["public.dependencias"]["permisos_pendiente_aprobacion_jefe.dependencia_id"]["edit"] = array("table" => "rrhh_permisos.permisos_pendiente_aprobacion_jefe", "field" => "dependencia_id", "page" => "edit");
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"] ) ) {
			$lookupTableLinks["public.tipos_ocurrencias"] = array();
		}
		if( !isset( $lookupTableLinks["public.tipos_ocurrencias"]["permisos_pendiente_aprobacion_jefe.motivo_id"] )) {
			$lookupTableLinks["public.tipos_ocurrencias"]["permisos_pendiente_aprobacion_jefe.motivo_id"] = array();
		}
		$lookupTableLinks["public.tipos_ocurrencias"]["permisos_pendiente_aprobacion_jefe.motivo_id"]["edit"] = array("table" => "rrhh_permisos.permisos_pendiente_aprobacion_jefe", "field" => "motivo_id", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.solicitado_por"] )) {
			$lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.solicitado_por"] = array();
		}
		$lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.solicitado_por"]["edit"] = array("table" => "rrhh_permisos.permisos_pendiente_aprobacion_jefe", "field" => "solicitado_por", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.decidido_por"] )) {
			$lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.decidido_por"] = array();
		}
		$lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.decidido_por"]["edit"] = array("table" => "rrhh_permisos.permisos_pendiente_aprobacion_jefe", "field" => "decidido_por", "page" => "edit");
		if( !isset( $lookupTableLinks["public.personales"] ) ) {
			$lookupTableLinks["public.personales"] = array();
		}
		if( !isset( $lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.rrhh_decidido_por"] )) {
			$lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.rrhh_decidido_por"] = array();
		}
		$lookupTableLinks["public.personales"]["permisos_pendiente_aprobacion_jefe.rrhh_decidido_por"]["edit"] = array("table" => "rrhh_permisos.permisos_pendiente_aprobacion_jefe", "field" => "rrhh_decidido_por", "page" => "edit");
		if( !isset( $lookupTableLinks["siap_calculo.version_reglas"] ) ) {
			$lookupTableLinks["siap_calculo.version_reglas"] = array();
		}
		if( !isset( $lookupTableLinks["siap_calculo.version_reglas"]["valor_parametro.version_id"] )) {
			$lookupTableLinks["siap_calculo.version_reglas"]["valor_parametro.version_id"] = array();
		}
		$lookupTableLinks["siap_calculo.version_reglas"]["valor_parametro.version_id"]["edit"] = array("table" => "siap_calculo.valor_parametro", "field" => "version_id", "page" => "edit");
		if( !isset( $lookupTableLinks["siap_calculo.parametro_definicion"] ) ) {
			$lookupTableLinks["siap_calculo.parametro_definicion"] = array();
		}
		if( !isset( $lookupTableLinks["siap_calculo.parametro_definicion"]["valor_parametro.codigo"] )) {
			$lookupTableLinks["siap_calculo.parametro_definicion"]["valor_parametro.codigo"] = array();
		}
		$lookupTableLinks["siap_calculo.parametro_definicion"]["valor_parametro.codigo"]["edit"] = array("table" => "siap_calculo.valor_parametro", "field" => "codigo", "page" => "edit");
		if( !isset( $lookupTableLinks["siap_calculo.parametro_definicion"] ) ) {
			$lookupTableLinks["siap_calculo.parametro_definicion"] = array();
		}
		if( !isset( $lookupTableLinks["siap_calculo.parametro_definicion"]["valor_parametro.tipo"] )) {
			$lookupTableLinks["siap_calculo.parametro_definicion"]["valor_parametro.tipo"] = array();
		}
		$lookupTableLinks["siap_calculo.parametro_definicion"]["valor_parametro.tipo"]["edit"] = array("table" => "siap_calculo.valor_parametro", "field" => "tipo", "page" => "edit");
		if( !isset( $lookupTableLinks["siap_calculo.version_reglas"] ) ) {
			$lookupTableLinks["siap_calculo.version_reglas"] = array();
		}
		if( !isset( $lookupTableLinks["siap_calculo.version_reglas"]["decision_regla.version_id"] )) {
			$lookupTableLinks["siap_calculo.version_reglas"]["decision_regla.version_id"] = array();
		}
		$lookupTableLinks["siap_calculo.version_reglas"]["decision_regla.version_id"]["edit"] = array("table" => "siap_calculo.decision_regla", "field" => "version_id", "page" => "edit");
		if( !isset( $lookupTableLinks["siap_calculo.regla_definicion"] ) ) {
			$lookupTableLinks["siap_calculo.regla_definicion"] = array();
		}
		if( !isset( $lookupTableLinks["siap_calculo.regla_definicion"]["decision_regla.codigo"] )) {
			$lookupTableLinks["siap_calculo.regla_definicion"]["decision_regla.codigo"] = array();
		}
		$lookupTableLinks["siap_calculo.regla_definicion"]["decision_regla.codigo"]["edit"] = array("table" => "siap_calculo.decision_regla", "field" => "codigo", "page" => "edit");
}

?>