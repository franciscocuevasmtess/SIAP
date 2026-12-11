<?php
$tdatapermisos_funcionarios = array();
$tdatapermisos_funcionarios[".searchableFields"] = array();
$tdatapermisos_funcionarios[".ShortName"] = "permisos_funcionarios";
$tdatapermisos_funcionarios[".OwnerID"] = "";
$tdatapermisos_funcionarios[".OriginalTable"] = "rrhh_permisos.permisos_funcionarios";


$tdatapermisos_funcionarios[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatapermisos_funcionarios[".originalPagesByType"] = $tdatapermisos_funcionarios[".pagesByType"];
$tdatapermisos_funcionarios[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatapermisos_funcionarios[".originalPages"] = $tdatapermisos_funcionarios[".pages"];
$tdatapermisos_funcionarios[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"import\":\"import\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatapermisos_funcionarios[".originalDefaultPages"] = $tdatapermisos_funcionarios[".defaultPages"];

//	field labels
$fieldLabelspermisos_funcionarios = array();
$fieldToolTipspermisos_funcionarios = array();
$pageTitlespermisos_funcionarios = array();
$placeHolderspermisos_funcionarios = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelspermisos_funcionarios["Spanish"] = array();
	$fieldToolTipspermisos_funcionarios["Spanish"] = array();
	$placeHolderspermisos_funcionarios["Spanish"] = array();
	$pageTitlespermisos_funcionarios["Spanish"] = array();
	$fieldLabelspermisos_funcionarios["Spanish"]["id"] = "Id. Solicitud";
	$fieldToolTipspermisos_funcionarios["Spanish"]["id"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["id"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["id_funcionario"] = "👤 Funcionario";
	$fieldToolTipspermisos_funcionarios["Spanish"]["id_funcionario"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["id_funcionario"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["tipo_vinculacion"] = "Tipo de Vinculación";
	$fieldToolTipspermisos_funcionarios["Spanish"]["tipo_vinculacion"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["tipo_vinculacion"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["dependencia_id"] = "🏢 Dependencia";
	$fieldToolTipspermisos_funcionarios["Spanish"]["dependencia_id"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["dependencia_id"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["fecha_desde"] = "📅 Fecha de inicio del permiso";
	$fieldToolTipspermisos_funcionarios["Spanish"]["fecha_desde"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["fecha_desde"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["hora_desde"] = "🕒 Hora Desde";
	$fieldToolTipspermisos_funcionarios["Spanish"]["hora_desde"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["hora_desde"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["fecha_hasta"] = "📅 Fecha de fin del permiso";
	$fieldToolTipspermisos_funcionarios["Spanish"]["fecha_hasta"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["fecha_hasta"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["hora_hasta"] = "🕒 Hora Hasta";
	$fieldToolTipspermisos_funcionarios["Spanish"]["hora_hasta"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["hora_hasta"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["motivo_id"] = "📌 Tipo de permiso / Motivo";
	$fieldToolTipspermisos_funcionarios["Spanish"]["motivo_id"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["motivo_id"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["comision_servicios"] = "Comision Servicios";
	$fieldToolTipspermisos_funcionarios["Spanish"]["comision_servicios"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["comision_servicios"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["comision_servicios_descripcion"] = "📄 Descripción de la comisión de servicios";
	$fieldToolTipspermisos_funcionarios["Spanish"]["comision_servicios_descripcion"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["comision_servicios_descripcion"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["observacion"] = "💬 Observaciones adicionales";
	$fieldToolTipspermisos_funcionarios["Spanish"]["observacion"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["observacion"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["estado"] = "Estado";
	$fieldToolTipspermisos_funcionarios["Spanish"]["estado"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["estado"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["fecha_actualizacion"] = "Fecha Actualizacion";
	$fieldToolTipspermisos_funcionarios["Spanish"]["fecha_actualizacion"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["fecha_actualizacion"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["archivo_adjunto"] = "📎 Documentos Adjuntos";
	$fieldToolTipspermisos_funcionarios["Spanish"]["archivo_adjunto"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["archivo_adjunto"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["solicitado_por"] = "Solicitado Por";
	$fieldToolTipspermisos_funcionarios["Spanish"]["solicitado_por"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["solicitado_por"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["fecha_solicitud"] = "📅 Fecha de solicitud";
	$fieldToolTipspermisos_funcionarios["Spanish"]["fecha_solicitud"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["fecha_solicitud"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["fecha_decision"] = "📅 Fecha de Aprobación del jefe";
	$fieldToolTipspermisos_funcionarios["Spanish"]["fecha_decision"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["fecha_decision"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["decidido_por"] = "👨‍💼 Decidido por (Jefe)";
	$fieldToolTipspermisos_funcionarios["Spanish"]["decidido_por"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["decidido_por"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["resultado_decision"] = "👨‍💼 Aprobación del jefe inmediato";
	$fieldToolTipspermisos_funcionarios["Spanish"]["resultado_decision"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["resultado_decision"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["horas_compensar"] = "⏱ Horas a compensar";
	$fieldToolTipspermisos_funcionarios["Spanish"]["horas_compensar"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["horas_compensar"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["acompensar"] = "Acompensar";
	$fieldToolTipspermisos_funcionarios["Spanish"]["acompensar"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["acompensar"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["rrhh_decidido_por"] = "👤 Responsable de aprobación RRHH";
	$fieldToolTipspermisos_funcionarios["Spanish"]["rrhh_decidido_por"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["rrhh_decidido_por"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["rrhh_fecha_decision"] = "📅 Fecha de Aprobación RRHH";
	$fieldToolTipspermisos_funcionarios["Spanish"]["rrhh_fecha_decision"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["rrhh_fecha_decision"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["rrhh_resultado_decision"] = "🏢 Aprobación de Recursos Humanos";
	$fieldToolTipspermisos_funcionarios["Spanish"]["rrhh_resultado_decision"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["rrhh_resultado_decision"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["rrhh_motivo_rechazo"] = "📝 Motivo del rechazo RRHH";
	$fieldToolTipspermisos_funcionarios["Spanish"]["rrhh_motivo_rechazo"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["rrhh_motivo_rechazo"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["nombre_completo"] = "👤 Funcionario";
	$fieldToolTipspermisos_funcionarios["Spanish"]["nombre_completo"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["nombre_completo"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["descripcion_tipo_funcionario"] = "🔗 Tipo de Vinculación";
	$fieldToolTipspermisos_funcionarios["Spanish"]["descripcion_tipo_funcionario"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["descripcion_tipo_funcionario"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["descripcion_dependencia"] = "🏢 Dependencia";
	$fieldToolTipspermisos_funcionarios["Spanish"]["descripcion_dependencia"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["descripcion_dependencia"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["motivo_id_descripcion"] = "📌 Motivo del permiso";
	$fieldToolTipspermisos_funcionarios["Spanish"]["motivo_id_descripcion"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["motivo_id_descripcion"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["decidido_por_nombre_completo"] = "👤 Jefe que realizo aprobación";
	$fieldToolTipspermisos_funcionarios["Spanish"]["decidido_por_nombre_completo"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["decidido_por_nombre_completo"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["fecha_decision2"] = "📅 Fecha de Aprobación del jefe";
	$fieldToolTipspermisos_funcionarios["Spanish"]["fecha_decision2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["fecha_decision2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["resultado_decision2"] = "👨‍💼 Aprobación del jefe inmediato";
	$fieldToolTipspermisos_funcionarios["Spanish"]["resultado_decision2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["resultado_decision2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["per_ci"] = "🆔 Nro. Documento";
	$fieldToolTipspermisos_funcionarios["Spanish"]["per_ci"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["per_ci"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_sin_horas_extras"] = "Sin Horas Extras";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_sin_horas_extras"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_sin_horas_extras"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_asueto"] = "Asueto";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_asueto"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_asueto"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_compensar"] = "Compensar";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_compensar"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_compensar"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_compensacion"] = "Horas a Compensar";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_compensacion"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_compensacion"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_compensa"] = "Suma para Compensación";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_compensa"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_compensa"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_dia_completo"] = "Día Completo";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_dia_completo"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_dia_completo"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_estaticas"] = "Horas Estáticas";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_estaticas"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_estaticas"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_extras"] = "Horas Extras";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_extras"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_extras"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_adicionales"] = "Horas Adicionales";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_adicionales"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_adicionales"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_adicionales_100"] = "Horas Adicionales 100%";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_adicionales_100"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_adicionales_100"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["fecha_solicitud2"] = "📅 Fecha de solicitud";
	$fieldToolTipspermisos_funcionarios["Spanish"]["fecha_solicitud2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["fecha_solicitud2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_sin_horas_extras2"] = "Sin Horas Extras";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_sin_horas_extras2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_sin_horas_extras2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_compensar2"] = "Compensar";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_compensar2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_compensar2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_compensa2"] = "Suma para Compensación";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_compensa2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_compensa2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_asueto2"] = "Asueto";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_asueto2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_asueto2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_dia_completo2"] = "Día Completo";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_dia_completo2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_dia_completo2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_estaticas2"] = "Horas Estáticas";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_estaticas2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_estaticas2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_extras2"] = "Horas Extras";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_extras2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_extras2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_adicionales2"] = "Horas Adicionales";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_adicionales2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_adicionales2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_adicionales_1002"] = "Horas Adicionales 100%";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_adicionales_1002"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_adicionales_1002"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["ocu_horas_compensacion2"] = "⏱ Horas a Compensar";
	$fieldToolTipspermisos_funcionarios["Spanish"]["ocu_horas_compensacion2"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["ocu_horas_compensacion2"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["antiguedad_laboral"] = "⏳ Antiguedad Laboral";
	$fieldToolTipspermisos_funcionarios["Spanish"]["antiguedad_laboral"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["antiguedad_laboral"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["car_descri"] = "💼 Cargo Actual";
	$fieldToolTipspermisos_funcionarios["Spanish"]["car_descri"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["car_descri"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["sed_descripcion"] = "📍 Sede Laboral";
	$fieldToolTipspermisos_funcionarios["Spanish"]["sed_descripcion"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["sed_descripcion"] = "";
	$fieldLabelspermisos_funcionarios["Spanish"]["cantidad_permisos_mes"] = "📊 Cantidad de permisos solicitados en el mes";
	$fieldToolTipspermisos_funcionarios["Spanish"]["cantidad_permisos_mes"] = "";
	$placeHolderspermisos_funcionarios["Spanish"]["cantidad_permisos_mes"] = "";
	$pageTitlespermisos_funcionarios["Spanish"]["view"] = "<h3>📄 FICHA INSTITUCIONAL DE PERMISO,  Nº {%id}</h3><br><hr>";
	if (count($fieldToolTipspermisos_funcionarios["Spanish"]))
		$tdatapermisos_funcionarios[".isUseToolTips"] = true;
}


	$tdatapermisos_funcionarios[".NCSearch"] = true;



$tdatapermisos_funcionarios[".shortTableName"] = "permisos_funcionarios";
$tdatapermisos_funcionarios[".nSecOptions"] = 0;

$tdatapermisos_funcionarios[".mainTableOwnerID"] = "";
$tdatapermisos_funcionarios[".entityType"] = 0;
$tdatapermisos_funcionarios[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatapermisos_funcionarios[".strOriginalTableName"] = "rrhh_permisos.permisos_funcionarios";

	



$tdatapermisos_funcionarios[".showAddInPopup"] = false;

$tdatapermisos_funcionarios[".showEditInPopup"] = false;

$tdatapermisos_funcionarios[".showViewInPopup"] = false;

$tdatapermisos_funcionarios[".listAjax"] = false;
//	temporary
//$tdatapermisos_funcionarios[".listAjax"] = false;

	$tdatapermisos_funcionarios[".audit"] = false;

	$tdatapermisos_funcionarios[".locking"] = false;


$pages = $tdatapermisos_funcionarios[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatapermisos_funcionarios[".edit"] = true;
	$tdatapermisos_funcionarios[".afterEditAction"] = 1;
	$tdatapermisos_funcionarios[".closePopupAfterEdit"] = 1;
	$tdatapermisos_funcionarios[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatapermisos_funcionarios[".add"] = true;
$tdatapermisos_funcionarios[".afterAddAction"] = 1;
$tdatapermisos_funcionarios[".closePopupAfterAdd"] = 1;
$tdatapermisos_funcionarios[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatapermisos_funcionarios[".list"] = true;
}



$tdatapermisos_funcionarios[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatapermisos_funcionarios[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatapermisos_funcionarios[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatapermisos_funcionarios[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatapermisos_funcionarios[".printFriendly"] = true;
}



$tdatapermisos_funcionarios[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatapermisos_funcionarios[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatapermisos_funcionarios[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatapermisos_funcionarios[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatapermisos_funcionarios[".ajaxCodeSnippetAdded"] = false;

$tdatapermisos_funcionarios[".buttonsAdded"] = false;

$tdatapermisos_funcionarios[".addPageEvents"] = true;

// use timepicker for search panel
$tdatapermisos_funcionarios[".isUseTimeForSearch"] = true;


$tdatapermisos_funcionarios[".badgeColor"] = "6493EA";


$tdatapermisos_funcionarios[".allSearchFields"] = array();
$tdatapermisos_funcionarios[".filterFields"] = array();
$tdatapermisos_funcionarios[".requiredSearchFields"] = array();

$tdatapermisos_funcionarios[".googleLikeFields"] = array();
$tdatapermisos_funcionarios[".googleLikeFields"][] = "id";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "id_funcionario";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "nombre_completo";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "per_ci";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "tipo_vinculacion";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "descripcion_tipo_funcionario";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "dependencia_id";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "descripcion_dependencia";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "fecha_desde";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "hora_desde";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "fecha_hasta";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "hora_hasta";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "motivo_id";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "motivo_id_descripcion";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "comision_servicios";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "comision_servicios_descripcion";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "observacion";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "estado";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "fecha_actualizacion";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "archivo_adjunto";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "solicitado_por";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "fecha_solicitud";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "fecha_solicitud2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "fecha_decision";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "fecha_decision2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "decidido_por";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "decidido_por_nombre_completo";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "resultado_decision";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "resultado_decision2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "horas_compensar";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "acompensar";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "rrhh_decidido_por";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "rrhh_fecha_decision";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "rrhh_resultado_decision";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "rrhh_motivo_rechazo";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_sin_horas_extras";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_asueto";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_compensar";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_compensacion";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_compensa";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_dia_completo";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_estaticas";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_extras";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_adicionales";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_adicionales_100";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_sin_horas_extras2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_compensar2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_compensa2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_asueto2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_dia_completo2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_estaticas2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_extras2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_adicionales2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_adicionales_1002";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "ocu_horas_compensacion2";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "antiguedad_laboral";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "car_descri";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "sed_descripcion";
$tdatapermisos_funcionarios[".googleLikeFields"][] = "cantidad_permisos_mes";



$tdatapermisos_funcionarios[".tableType"] = "list";

$tdatapermisos_funcionarios[".printerPageOrientation"] = 0;
$tdatapermisos_funcionarios[".nPrinterPageScale"] = 100;

$tdatapermisos_funcionarios[".nPrinterSplitRecords"] = 40;

$tdatapermisos_funcionarios[".geocodingEnabled"] = false;










$tdatapermisos_funcionarios[".pageSize"] = 20;

$tdatapermisos_funcionarios[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY pf.id DESC";
$tdatapermisos_funcionarios[".strOrderBy"] = $tstrOrderBy;

$tdatapermisos_funcionarios[".orderindexes"] = array();
			$tdatapermisos_funcionarios[".orderindexes"][] = array(1, (0 ? "ASC" : "DESC"), "pf.id");


$tdatapermisos_funcionarios[".sqlHead"] = "SELECT pf.id,  	pf.id_funcionario,  	p.per_nombre || ' ' || p.per_apellido AS nombre_completo,  	p.per_ci,  	pf.tipo_vinculacion,  	tf.tfun_descri AS descripcion_tipo_funcionario,  	pf.dependencia_id,  	d.dep_descripcion || ' - ' || d.dep_descripcion_corta AS descripcion_dependencia,  	pf.fecha_desde,  	pf.hora_desde,  	pf.fecha_hasta,  	pf.hora_hasta,  	pf.motivo_id,  	to2.tip_descripcion AS motivo_id_descripcion,  	pf.comision_servicios,  	pf.comision_servicios_descripcion,  	pf.observacion,  	pf.estado,  	pf.fecha_actualizacion,  	pf.archivo_adjunto,  	pf.solicitado_por,  	pf.fecha_solicitud,  	pf.fecha_solicitud AS fecha_solicitud2,  	pf.fecha_decision,  	pf.fecha_decision AS fecha_decision2,  	pf.decidido_por,  	p2.per_nombre || ' ' || p2.per_apellido AS decidido_por_nombre_completo,  	pf.resultado_decision,  	pf.resultado_decision AS resultado_decision2,  	pf.horas_compensar,  	pf.acompensar,  	pf.rrhh_decidido_por,  	pf.rrhh_fecha_decision,  	pf.rrhh_resultado_decision,  	pf.rrhh_motivo_rechazo,  	'' AS ocu_sin_horas_extras,  	'' AS ocu_asueto,  	'' AS ocu_compensar,  	'' AS ocu_horas_compensacion,  	'' AS ocu_compensa,  	'' AS ocu_dia_completo,  	'' AS ocu_horas_estaticas,  	'' AS ocu_horas_extras,  	'' AS ocu_horas_adicionales,  	'' AS ocu_horas_adicionales_100,  	o.ocu_sin_horas_extras AS ocu_sin_horas_extras2,  	o.ocu_compensar AS ocu_compensar2,  	o.ocu_compensa AS ocu_compensa2,  	o.ocu_asueto AS ocu_asueto2,  	o.ocu_dia_completo AS ocu_dia_completo2,  	o.ocu_horas_estaticas AS ocu_horas_estaticas2,  	o.ocu_horas_extras AS ocu_horas_extras2,  	o.ocu_horas_adicionales AS ocu_horas_adicionales2,  	o.ocu_horas_adicionales_100 AS ocu_horas_adicionales_1002,  	o.ocu_horas_compensacion AS ocu_horas_compensacion2,  	'' AS antiguedad_laboral,  	'' AS car_descri,  	'' AS sed_descripcion,  	'' AS cantidad_permisos_mes";
$tdatapermisos_funcionarios[".sqlFrom"] = "FROM rrhh_permisos.permisos_funcionarios AS pf  LEFT JOIN \"public\".personales AS p ON pf.id_funcionario = p.per_cod  LEFT JOIN dependencias d ON d.dep_cod = p.dependencias_dep_cod  LEFT JOIN tipo_funcionario tf ON tf.tfun_cod = p.tipo_funcionario_tfun_cod  LEFT JOIN tipos_ocurrencias to2 ON to2.tip_cod::varchar = pf.motivo_id  LEFT JOIN \"public\".personales AS p2 ON p2.per_cod = pf.decidido_por  LEFT JOIN \"public\".ocurrencias o ON pf.ocu_cod = o.ocu_cod";
$tdatapermisos_funcionarios[".sqlWhereExpr"] = "pf.estado = 'APROBADO'  AND pf.motivo_id <> '1'";
$tdatapermisos_funcionarios[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapermisos_funcionarios[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapermisos_funcionarios[".arrGroupsPerPage"] = $arrGPP;

$tdatapermisos_funcionarios[".highlightSearchResults"] = true;

$tableKeyspermisos_funcionarios = array();
$tableKeyspermisos_funcionarios[] = "id";
$tdatapermisos_funcionarios[".Keys"] = $tableKeyspermisos_funcionarios;


$tdatapermisos_funcionarios[".hideMobileList"] = array();




//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","id");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "id";

		$fdata["sourceSingle"] = "id";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.id";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
							
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["id"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "id";
//	id_funcionario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "id_funcionario";
	$fdata["GoodName"] = "id_funcionario";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","id_funcionario");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "id_funcionario";

		$fdata["sourceSingle"] = "id_funcionario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.id_funcionario";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.personales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "per_nombre || '  ' || per_apellido";

	

		$edata["CustomDisplay"] = "true";

	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
							
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["id_funcionario"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "id_funcionario";
//	nombre_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "nombre_completo";
	$fdata["GoodName"] = "nombre_completo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","nombre_completo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "nombre_completo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p.per_nombre || ' ' || p.per_apellido";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["nombre_completo"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "nombre_completo";
//	per_ci
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "per_ci";
	$fdata["GoodName"] = "per_ci";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","per_ci");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_ci";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p.per_ci";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["per_ci"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "per_ci";
//	tipo_vinculacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "tipo_vinculacion";
	$fdata["GoodName"] = "tipo_vinculacion";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","tipo_vinculacion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tipo_vinculacion";

		$fdata["sourceSingle"] = "tipo_vinculacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.tipo_vinculacion";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.tipo_funcionario";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tfun_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tfun_descri";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["tipo_vinculacion"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "tipo_vinculacion";
//	descripcion_tipo_funcionario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "descripcion_tipo_funcionario";
	$fdata["GoodName"] = "descripcion_tipo_funcionario";
	$fdata["ownerTable"] = "public.tipo_funcionario";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","descripcion_tipo_funcionario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tfun_descri";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tf.tfun_descri";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["descripcion_tipo_funcionario"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "descripcion_tipo_funcionario";
//	dependencia_id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "dependencia_id";
	$fdata["GoodName"] = "dependencia_id";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","dependencia_id");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "dependencia_id";

		$fdata["sourceSingle"] = "dependencia_id";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.dependencia_id";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.dependencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "dep_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "dep_descripcion || ' - ' || dep_descripcion_corta";

	

		$edata["CustomDisplay"] = "true";

	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
							
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["dependencia_id"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "dependencia_id";
//	descripcion_dependencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "descripcion_dependencia";
	$fdata["GoodName"] = "descripcion_dependencia";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","descripcion_dependencia");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "descripcion_dependencia";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "d.dep_descripcion || ' - ' || d.dep_descripcion_corta";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["descripcion_dependencia"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "descripcion_dependencia";
//	fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "fecha_desde";
	$fdata["GoodName"] = "fecha_desde";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "fecha_desde";

		$fdata["sourceSingle"] = "fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.fecha_desde";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["fecha_desde"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "fecha_desde";
//	hora_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "hora_desde";
	$fdata["GoodName"] = "hora_desde";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","hora_desde");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "hora_desde";

		$fdata["sourceSingle"] = "hora_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.hora_desde";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["hora_desde"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "hora_desde";
//	fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "fecha_hasta";
	$fdata["GoodName"] = "fecha_hasta";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "fecha_hasta";

		$fdata["sourceSingle"] = "fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.fecha_hasta";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["fecha_hasta"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "fecha_hasta";
//	hora_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "hora_hasta";
	$fdata["GoodName"] = "hora_hasta";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","hora_hasta");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "hora_hasta";

		$fdata["sourceSingle"] = "hora_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.hora_hasta";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["hora_hasta"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "hora_hasta";
//	motivo_id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "motivo_id";
	$fdata["GoodName"] = "motivo_id";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","motivo_id");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "motivo_id";

		$fdata["sourceSingle"] = "motivo_id";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.motivo_id";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.tipos_ocurrencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tip_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tip_descripcion";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["motivo_id"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "motivo_id";
//	motivo_id_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "motivo_id_descripcion";
	$fdata["GoodName"] = "motivo_id_descripcion";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","motivo_id_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_descripcion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "to2.tip_descripcion";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["motivo_id_descripcion"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "motivo_id_descripcion";
//	comision_servicios
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "comision_servicios";
	$fdata["GoodName"] = "comision_servicios";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","comision_servicios");
	$fdata["FieldType"] = 11;


	
	
			

		$fdata["strField"] = "comision_servicios";

		$fdata["sourceSingle"] = "comision_servicios";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.comision_servicios";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdatapermisos_funcionarios["comision_servicios"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "comision_servicios";
//	comision_servicios_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "comision_servicios_descripcion";
	$fdata["GoodName"] = "comision_servicios_descripcion";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","comision_servicios_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "comision_servicios_descripcion";

		$fdata["sourceSingle"] = "comision_servicios_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.comision_servicios_descripcion";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["comision_servicios_descripcion"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "comision_servicios_descripcion";
//	observacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "observacion";
	$fdata["GoodName"] = "observacion";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","observacion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "observacion";

		$fdata["sourceSingle"] = "observacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.observacion";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["observacion"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "observacion";
//	estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "estado";
	$fdata["GoodName"] = "estado";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","estado");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "estado";

		$fdata["sourceSingle"] = "estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.estado";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["estado"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "estado";
//	fecha_actualizacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "fecha_actualizacion";
	$fdata["GoodName"] = "fecha_actualizacion";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","fecha_actualizacion");
	$fdata["FieldType"] = 135;


	
	
			

		$fdata["strField"] = "fecha_actualizacion";

		$fdata["sourceSingle"] = "fecha_actualizacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.fecha_actualizacion";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Date");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 13;
	$edata["InitialYearFactor"] = 100;
	$edata["LastYearFactor"] = 10;

	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["fecha_actualizacion"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "fecha_actualizacion";
//	archivo_adjunto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "archivo_adjunto";
	$fdata["GoodName"] = "archivo_adjunto";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","archivo_adjunto");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "archivo_adjunto";

		$fdata["sourceSingle"] = "archivo_adjunto";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.archivo_adjunto";

	
	
		$fdata["UploadCodeExpression"] = true;

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Document Download");

	
	
	
											
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Document upload");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["archivo_adjunto"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "archivo_adjunto";
//	solicitado_por
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "solicitado_por";
	$fdata["GoodName"] = "solicitado_por";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","solicitado_por");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "solicitado_por";

		$fdata["sourceSingle"] = "solicitado_por";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.solicitado_por";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.personales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "per_nombre";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
							
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["solicitado_por"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "solicitado_por";
//	fecha_solicitud
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "fecha_solicitud";
	$fdata["GoodName"] = "fecha_solicitud";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","fecha_solicitud");
	$fdata["FieldType"] = 135;


	
	
			

		$fdata["strField"] = "fecha_solicitud";

		$fdata["sourceSingle"] = "fecha_solicitud";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.fecha_solicitud";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["fecha_solicitud"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "fecha_solicitud";
//	fecha_solicitud2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "fecha_solicitud2";
	$fdata["GoodName"] = "fecha_solicitud2";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","fecha_solicitud2");
	$fdata["FieldType"] = 135;


	
	
			

		$fdata["strField"] = "fecha_solicitud";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.fecha_solicitud";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Date");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 13;
	$edata["InitialYearFactor"] = 100;
	$edata["LastYearFactor"] = 10;

	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["fecha_solicitud2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "fecha_solicitud2";
//	fecha_decision
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "fecha_decision";
	$fdata["GoodName"] = "fecha_decision";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","fecha_decision");
	$fdata["FieldType"] = 135;


	
	
			

		$fdata["strField"] = "fecha_decision";

		$fdata["sourceSingle"] = "fecha_decision";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.fecha_decision";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["fecha_decision"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "fecha_decision";
//	fecha_decision2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "fecha_decision2";
	$fdata["GoodName"] = "fecha_decision2";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","fecha_decision2");
	$fdata["FieldType"] = 135;


	
	
			

		$fdata["strField"] = "fecha_decision";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.fecha_decision";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["fecha_decision2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "fecha_decision2";
//	decidido_por
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "decidido_por";
	$fdata["GoodName"] = "decidido_por";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","decidido_por");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "decidido_por";

		$fdata["sourceSingle"] = "decidido_por";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.decidido_por";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.personales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "per_nombre || '  ' || per_apellido";

	

		$edata["CustomDisplay"] = "true";

	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
							
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["decidido_por"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "decidido_por";
//	decidido_por_nombre_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "decidido_por_nombre_completo";
	$fdata["GoodName"] = "decidido_por_nombre_completo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","decidido_por_nombre_completo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "decidido_por_nombre_completo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p2.per_nombre || ' ' || p2.per_apellido";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["decidido_por_nombre_completo"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "decidido_por_nombre_completo";
//	resultado_decision
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "resultado_decision";
	$fdata["GoodName"] = "resultado_decision";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","resultado_decision");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "resultado_decision";

		$fdata["sourceSingle"] = "resultado_decision";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.resultado_decision";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Custom");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["resultado_decision"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "resultado_decision";
//	resultado_decision2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "resultado_decision2";
	$fdata["GoodName"] = "resultado_decision2";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","resultado_decision2");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "resultado_decision";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.resultado_decision";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Custom");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["resultado_decision2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "resultado_decision2";
//	horas_compensar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 30;
	$fdata["strName"] = "horas_compensar";
	$fdata["GoodName"] = "horas_compensar";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","horas_compensar");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "horas_compensar";

		$fdata["sourceSingle"] = "horas_compensar";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.horas_compensar";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["horas_compensar"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "horas_compensar";
//	acompensar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 31;
	$fdata["strName"] = "acompensar";
	$fdata["GoodName"] = "acompensar";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","acompensar");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "acompensar";

		$fdata["sourceSingle"] = "acompensar";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.acompensar";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Number");
							
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["acompensar"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "acompensar";
//	rrhh_decidido_por
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 32;
	$fdata["strName"] = "rrhh_decidido_por";
	$fdata["GoodName"] = "rrhh_decidido_por";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","rrhh_decidido_por");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "rrhh_decidido_por";

		$fdata["sourceSingle"] = "rrhh_decidido_por";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.rrhh_decidido_por";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.personales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "per_nombre || '  ' || per_apellido";

	

		$edata["CustomDisplay"] = "true";

	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
							
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["rrhh_decidido_por"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "rrhh_decidido_por";
//	rrhh_fecha_decision
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 33;
	$fdata["strName"] = "rrhh_fecha_decision";
	$fdata["GoodName"] = "rrhh_fecha_decision";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","rrhh_fecha_decision");
	$fdata["FieldType"] = 135;


	
	
			

		$fdata["strField"] = "rrhh_fecha_decision";

		$fdata["sourceSingle"] = "rrhh_fecha_decision";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.rrhh_fecha_decision";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Date");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 13;
	$edata["InitialYearFactor"] = 100;
	$edata["LastYearFactor"] = 10;

	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["rrhh_fecha_decision"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "rrhh_fecha_decision";
//	rrhh_resultado_decision
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 34;
	$fdata["strName"] = "rrhh_resultado_decision";
	$fdata["GoodName"] = "rrhh_resultado_decision";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","rrhh_resultado_decision");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "rrhh_resultado_decision";

		$fdata["sourceSingle"] = "rrhh_resultado_decision";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.rrhh_resultado_decision";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Custom");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
		$edata["LookupType"] = 0;
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 4;

	
	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "✅ Aprobar definitivamente";
	$edata["LookupValues"][] = "❌ Rechazar";

	
	
// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["rrhh_resultado_decision"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "rrhh_resultado_decision";
//	rrhh_motivo_rechazo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 35;
	$fdata["strName"] = "rrhh_motivo_rechazo";
	$fdata["GoodName"] = "rrhh_motivo_rechazo";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","rrhh_motivo_rechazo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "rrhh_motivo_rechazo";

		$fdata["sourceSingle"] = "rrhh_motivo_rechazo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.rrhh_motivo_rechazo";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text area");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["rrhh_motivo_rechazo"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "rrhh_motivo_rechazo";
//	ocu_sin_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 36;
	$fdata["strName"] = "ocu_sin_horas_extras";
	$fdata["GoodName"] = "ocu_sin_horas_extras";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_sin_horas_extras");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_sin_horas_extras";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_sin_horas_extras"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_sin_horas_extras";
//	ocu_asueto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 37;
	$fdata["strName"] = "ocu_asueto";
	$fdata["GoodName"] = "ocu_asueto";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_asueto");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_asueto";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_asueto"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_asueto";
//	ocu_compensar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 38;
	$fdata["strName"] = "ocu_compensar";
	$fdata["GoodName"] = "ocu_compensar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_compensar");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_compensar";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_compensar"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_compensar";
//	ocu_horas_compensacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 39;
	$fdata["strName"] = "ocu_horas_compensacion";
	$fdata["GoodName"] = "ocu_horas_compensacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_compensacion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_horas_compensacion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Time");
							
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 1,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 1);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_compensacion"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_compensacion";
//	ocu_compensa
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 40;
	$fdata["strName"] = "ocu_compensa";
	$fdata["GoodName"] = "ocu_compensa";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_compensa");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_compensa";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_compensa"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_compensa";
//	ocu_dia_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 41;
	$fdata["strName"] = "ocu_dia_completo";
	$fdata["GoodName"] = "ocu_dia_completo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_dia_completo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_dia_completo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_dia_completo"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_dia_completo";
//	ocu_horas_estaticas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 42;
	$fdata["strName"] = "ocu_horas_estaticas";
	$fdata["GoodName"] = "ocu_horas_estaticas";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_estaticas");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_horas_estaticas";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_estaticas"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_estaticas";
//	ocu_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 43;
	$fdata["strName"] = "ocu_horas_extras";
	$fdata["GoodName"] = "ocu_horas_extras";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_extras");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_horas_extras";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 1,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_extras"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_extras";
//	ocu_horas_adicionales
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 44;
	$fdata["strName"] = "ocu_horas_adicionales";
	$fdata["GoodName"] = "ocu_horas_adicionales";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_adicionales");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_horas_adicionales";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 1,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_adicionales"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_adicionales";
//	ocu_horas_adicionales_100
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 45;
	$fdata["strName"] = "ocu_horas_adicionales_100";
	$fdata["GoodName"] = "ocu_horas_adicionales_100";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_adicionales_100");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_horas_adicionales_100";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 1,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_adicionales_100"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_adicionales_100";
//	ocu_sin_horas_extras2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 46;
	$fdata["strName"] = "ocu_sin_horas_extras2";
	$fdata["GoodName"] = "ocu_sin_horas_extras2";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_sin_horas_extras2");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_sin_horas_extras";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_sin_horas_extras";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Number");
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_sin_horas_extras2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_sin_horas_extras2";
//	ocu_compensar2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 47;
	$fdata["strName"] = "ocu_compensar2";
	$fdata["GoodName"] = "ocu_compensar2";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_compensar2");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_compensar";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_compensar";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Number");
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_compensar2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_compensar2";
//	ocu_compensa2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 48;
	$fdata["strName"] = "ocu_compensa2";
	$fdata["GoodName"] = "ocu_compensa2";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_compensa2");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_compensa";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_compensa";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Number");
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_compensa2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_compensa2";
//	ocu_asueto2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 49;
	$fdata["strName"] = "ocu_asueto2";
	$fdata["GoodName"] = "ocu_asueto2";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_asueto2");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_asueto";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_asueto";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Number");
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_asueto2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_asueto2";
//	ocu_dia_completo2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 50;
	$fdata["strName"] = "ocu_dia_completo2";
	$fdata["GoodName"] = "ocu_dia_completo2";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_dia_completo2");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_dia_completo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_dia_completo";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Number");
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_dia_completo2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_dia_completo2";
//	ocu_horas_estaticas2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 51;
	$fdata["strName"] = "ocu_horas_estaticas2";
	$fdata["GoodName"] = "ocu_horas_estaticas2";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_estaticas2");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_horas_estaticas";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_horas_estaticas";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Number");
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_estaticas2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_estaticas2";
//	ocu_horas_extras2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 52;
	$fdata["strName"] = "ocu_horas_extras2";
	$fdata["GoodName"] = "ocu_horas_extras2";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_extras2");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_extras";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_horas_extras";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_extras2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_extras2";
//	ocu_horas_adicionales2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 53;
	$fdata["strName"] = "ocu_horas_adicionales2";
	$fdata["GoodName"] = "ocu_horas_adicionales2";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_adicionales2");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_adicionales";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_horas_adicionales";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_adicionales2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_adicionales2";
//	ocu_horas_adicionales_1002
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 54;
	$fdata["strName"] = "ocu_horas_adicionales_1002";
	$fdata["GoodName"] = "ocu_horas_adicionales_1002";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_adicionales_1002");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_adicionales_100";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_horas_adicionales_100";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_adicionales_1002"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_adicionales_1002";
//	ocu_horas_compensacion2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 55;
	$fdata["strName"] = "ocu_horas_compensacion2";
	$fdata["GoodName"] = "ocu_horas_compensacion2";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","ocu_horas_compensacion2");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_compensacion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "o.ocu_horas_compensacion";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["ocu_horas_compensacion2"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "ocu_horas_compensacion2";
//	antiguedad_laboral
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 56;
	$fdata["strName"] = "antiguedad_laboral";
	$fdata["GoodName"] = "antiguedad_laboral";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","antiguedad_laboral");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "antiguedad_laboral";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["antiguedad_laboral"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "antiguedad_laboral";
//	car_descri
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 57;
	$fdata["strName"] = "car_descri";
	$fdata["GoodName"] = "car_descri";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","car_descri");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "car_descri";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["car_descri"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "car_descri";
//	sed_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 58;
	$fdata["strName"] = "sed_descripcion";
	$fdata["GoodName"] = "sed_descripcion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","sed_descripcion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "sed_descripcion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["sed_descripcion"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "sed_descripcion";
//	cantidad_permisos_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 59;
	$fdata["strName"] = "cantidad_permisos_mes";
	$fdata["GoodName"] = "cantidad_permisos_mes";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios","cantidad_permisos_mes");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "cantidad_permisos_mes";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Readonly");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
	
	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatapermisos_funcionarios["cantidad_permisos_mes"] = $fdata;
		$tdatapermisos_funcionarios[".searchableFields"][] = "cantidad_permisos_mes";


$tables_data["rrhh_permisos.permisos_funcionarios"]=&$tdatapermisos_funcionarios;
$field_labels["rrhh_permisos_permisos_funcionarios"] = &$fieldLabelspermisos_funcionarios;
$fieldToolTips["rrhh_permisos_permisos_funcionarios"] = &$fieldToolTipspermisos_funcionarios;
$placeHolders["rrhh_permisos_permisos_funcionarios"] = &$placeHolderspermisos_funcionarios;
$page_titles["rrhh_permisos_permisos_funcionarios"] = &$pageTitlespermisos_funcionarios;


changeTextControlsToDate( "rrhh_permisos.permisos_funcionarios" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["rrhh_permisos.permisos_funcionarios"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["rrhh_permisos.permisos_funcionarios"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_permisos_funcionarios()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "pf.id,  	pf.id_funcionario,  	p.per_nombre || ' ' || p.per_apellido AS nombre_completo,  	p.per_ci,  	pf.tipo_vinculacion,  	tf.tfun_descri AS descripcion_tipo_funcionario,  	pf.dependencia_id,  	d.dep_descripcion || ' - ' || d.dep_descripcion_corta AS descripcion_dependencia,  	pf.fecha_desde,  	pf.hora_desde,  	pf.fecha_hasta,  	pf.hora_hasta,  	pf.motivo_id,  	to2.tip_descripcion AS motivo_id_descripcion,  	pf.comision_servicios,  	pf.comision_servicios_descripcion,  	pf.observacion,  	pf.estado,  	pf.fecha_actualizacion,  	pf.archivo_adjunto,  	pf.solicitado_por,  	pf.fecha_solicitud,  	pf.fecha_solicitud AS fecha_solicitud2,  	pf.fecha_decision,  	pf.fecha_decision AS fecha_decision2,  	pf.decidido_por,  	p2.per_nombre || ' ' || p2.per_apellido AS decidido_por_nombre_completo,  	pf.resultado_decision,  	pf.resultado_decision AS resultado_decision2,  	pf.horas_compensar,  	pf.acompensar,  	pf.rrhh_decidido_por,  	pf.rrhh_fecha_decision,  	pf.rrhh_resultado_decision,  	pf.rrhh_motivo_rechazo,  	'' AS ocu_sin_horas_extras,  	'' AS ocu_asueto,  	'' AS ocu_compensar,  	'' AS ocu_horas_compensacion,  	'' AS ocu_compensa,  	'' AS ocu_dia_completo,  	'' AS ocu_horas_estaticas,  	'' AS ocu_horas_extras,  	'' AS ocu_horas_adicionales,  	'' AS ocu_horas_adicionales_100,  	o.ocu_sin_horas_extras AS ocu_sin_horas_extras2,  	o.ocu_compensar AS ocu_compensar2,  	o.ocu_compensa AS ocu_compensa2,  	o.ocu_asueto AS ocu_asueto2,  	o.ocu_dia_completo AS ocu_dia_completo2,  	o.ocu_horas_estaticas AS ocu_horas_estaticas2,  	o.ocu_horas_extras AS ocu_horas_extras2,  	o.ocu_horas_adicionales AS ocu_horas_adicionales2,  	o.ocu_horas_adicionales_100 AS ocu_horas_adicionales_1002,  	o.ocu_horas_compensacion AS ocu_horas_compensacion2,  	'' AS antiguedad_laboral,  	'' AS car_descri,  	'' AS sed_descripcion,  	'' AS cantidad_permisos_mes";
$proto0["m_strFrom"] = "FROM rrhh_permisos.permisos_funcionarios AS pf  LEFT JOIN \"public\".personales AS p ON pf.id_funcionario = p.per_cod  LEFT JOIN dependencias d ON d.dep_cod = p.dependencias_dep_cod  LEFT JOIN tipo_funcionario tf ON tf.tfun_cod = p.tipo_funcionario_tfun_cod  LEFT JOIN tipos_ocurrencias to2 ON to2.tip_cod::varchar = pf.motivo_id  LEFT JOIN \"public\".personales AS p2 ON p2.per_cod = pf.decidido_por  LEFT JOIN \"public\".ocurrencias o ON pf.ocu_cod = o.ocu_cod";
$proto0["m_strWhere"] = "pf.estado = 'APROBADO'  AND pf.motivo_id <> '1'";
$proto0["m_strOrderBy"] = "ORDER BY pf.id DESC";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "pf.estado = 'APROBADO'  AND pf.motivo_id <> '1'";
$proto2["m_uniontype"] = "SQLL_AND";
	$obj = new SQLNonParsed(array(
	"m_sql" => "pf.estado = 'APROBADO'  AND pf.motivo_id <> '1'"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
						$proto4=array();
$proto4["m_sql"] = "pf.estado = 'APROBADO'";
$proto4["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "estado",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto4["m_column"]=$obj;
$proto4["m_contained"] = array();
$proto4["m_strCase"] = "= 'APROBADO'";
$proto4["m_havingmode"] = false;
$proto4["m_inBrackets"] = false;
$proto4["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto4);

			$proto2["m_contained"][]=$obj;
						$proto6=array();
$proto6["m_sql"] = "pf.motivo_id <> '1'";
$proto6["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "motivo_id",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto6["m_column"]=$obj;
$proto6["m_contained"] = array();
$proto6["m_strCase"] = "<> '1'";
$proto6["m_havingmode"] = false;
$proto6["m_inBrackets"] = false;
$proto6["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto6);

			$proto2["m_contained"][]=$obj;
$proto2["m_strCase"] = "";
$proto2["m_havingmode"] = false;
$proto2["m_inBrackets"] = false;
$proto2["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto2);

$proto0["m_where"] = $obj;
$proto8=array();
$proto8["m_sql"] = "";
$proto8["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto8["m_column"]=$obj;
$proto8["m_contained"] = array();
$proto8["m_strCase"] = "";
$proto8["m_havingmode"] = false;
$proto8["m_inBrackets"] = false;
$proto8["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto8);

$proto0["m_having"] = $obj;
$proto0["m_fieldlist"] = array();
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "id",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto10["m_sql"] = "pf.id";
$proto10["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "id_funcionario",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto12["m_sql"] = "pf.id_funcionario";
$proto12["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "p.per_nombre || ' ' || p.per_apellido"
));

$proto14["m_sql"] = "p.per_nombre || ' ' || p.per_apellido";
$proto14["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "nombre_completo";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ci",
	"m_strTable" => "p",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto16["m_sql"] = "p.per_ci";
$proto16["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "tipo_vinculacion",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto18["m_sql"] = "pf.tipo_vinculacion";
$proto18["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "tfun_descri",
	"m_strTable" => "tf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto20["m_sql"] = "tf.tfun_descri";
$proto20["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "descripcion_tipo_funcionario";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "dependencia_id",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto22["m_sql"] = "pf.dependencia_id";
$proto22["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "d.dep_descripcion || ' - ' || d.dep_descripcion_corta"
));

$proto24["m_sql"] = "d.dep_descripcion || ' - ' || d.dep_descripcion_corta";
$proto24["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "descripcion_dependencia";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_desde",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto26["m_sql"] = "pf.fecha_desde";
$proto26["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "hora_desde",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto28["m_sql"] = "pf.hora_desde";
$proto28["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_hasta",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto30["m_sql"] = "pf.fecha_hasta";
$proto30["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "hora_hasta",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto32["m_sql"] = "pf.hora_hasta";
$proto32["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "motivo_id",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto34["m_sql"] = "pf.motivo_id";
$proto34["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_descripcion",
	"m_strTable" => "to2",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto36["m_sql"] = "to2.tip_descripcion";
$proto36["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "motivo_id_descripcion";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "comision_servicios",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto38["m_sql"] = "pf.comision_servicios";
$proto38["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "comision_servicios_descripcion",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto40["m_sql"] = "pf.comision_servicios_descripcion";
$proto40["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "observacion",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto42["m_sql"] = "pf.observacion";
$proto42["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "estado",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto44["m_sql"] = "pf.estado";
$proto44["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_actualizacion",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto46["m_sql"] = "pf.fecha_actualizacion";
$proto46["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLField(array(
	"m_strName" => "archivo_adjunto",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto48["m_sql"] = "pf.archivo_adjunto";
$proto48["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLField(array(
	"m_strName" => "solicitado_por",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto50["m_sql"] = "pf.solicitado_por";
$proto50["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_solicitud",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto52["m_sql"] = "pf.fecha_solicitud";
$proto52["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_solicitud",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto54["m_sql"] = "pf.fecha_solicitud";
$proto54["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "fecha_solicitud2";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto56["m_sql"] = "pf.fecha_decision";
$proto56["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
						$proto58=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto58["m_sql"] = "pf.fecha_decision";
$proto58["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto58["m_expr"]=$obj;
$proto58["m_alias"] = "fecha_decision2";
$obj = new SQLFieldListItem($proto58);

$proto0["m_fieldlist"][]=$obj;
						$proto60=array();
			$obj = new SQLField(array(
	"m_strName" => "decidido_por",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto60["m_sql"] = "pf.decidido_por";
$proto60["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto60["m_expr"]=$obj;
$proto60["m_alias"] = "";
$obj = new SQLFieldListItem($proto60);

$proto0["m_fieldlist"][]=$obj;
						$proto62=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "p2.per_nombre || ' ' || p2.per_apellido"
));

$proto62["m_sql"] = "p2.per_nombre || ' ' || p2.per_apellido";
$proto62["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto62["m_expr"]=$obj;
$proto62["m_alias"] = "decidido_por_nombre_completo";
$obj = new SQLFieldListItem($proto62);

$proto0["m_fieldlist"][]=$obj;
						$proto64=array();
			$obj = new SQLField(array(
	"m_strName" => "resultado_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto64["m_sql"] = "pf.resultado_decision";
$proto64["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto64["m_expr"]=$obj;
$proto64["m_alias"] = "";
$obj = new SQLFieldListItem($proto64);

$proto0["m_fieldlist"][]=$obj;
						$proto66=array();
			$obj = new SQLField(array(
	"m_strName" => "resultado_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto66["m_sql"] = "pf.resultado_decision";
$proto66["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto66["m_expr"]=$obj;
$proto66["m_alias"] = "resultado_decision2";
$obj = new SQLFieldListItem($proto66);

$proto0["m_fieldlist"][]=$obj;
						$proto68=array();
			$obj = new SQLField(array(
	"m_strName" => "horas_compensar",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto68["m_sql"] = "pf.horas_compensar";
$proto68["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto68["m_expr"]=$obj;
$proto68["m_alias"] = "";
$obj = new SQLFieldListItem($proto68);

$proto0["m_fieldlist"][]=$obj;
						$proto70=array();
			$obj = new SQLField(array(
	"m_strName" => "acompensar",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto70["m_sql"] = "pf.acompensar";
$proto70["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto70["m_expr"]=$obj;
$proto70["m_alias"] = "";
$obj = new SQLFieldListItem($proto70);

$proto0["m_fieldlist"][]=$obj;
						$proto72=array();
			$obj = new SQLField(array(
	"m_strName" => "rrhh_decidido_por",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto72["m_sql"] = "pf.rrhh_decidido_por";
$proto72["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto72["m_expr"]=$obj;
$proto72["m_alias"] = "";
$obj = new SQLFieldListItem($proto72);

$proto0["m_fieldlist"][]=$obj;
						$proto74=array();
			$obj = new SQLField(array(
	"m_strName" => "rrhh_fecha_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto74["m_sql"] = "pf.rrhh_fecha_decision";
$proto74["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto74["m_expr"]=$obj;
$proto74["m_alias"] = "";
$obj = new SQLFieldListItem($proto74);

$proto0["m_fieldlist"][]=$obj;
						$proto76=array();
			$obj = new SQLField(array(
	"m_strName" => "rrhh_resultado_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto76["m_sql"] = "pf.rrhh_resultado_decision";
$proto76["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto76["m_expr"]=$obj;
$proto76["m_alias"] = "";
$obj = new SQLFieldListItem($proto76);

$proto0["m_fieldlist"][]=$obj;
						$proto78=array();
			$obj = new SQLField(array(
	"m_strName" => "rrhh_motivo_rechazo",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto78["m_sql"] = "pf.rrhh_motivo_rechazo";
$proto78["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto78["m_expr"]=$obj;
$proto78["m_alias"] = "";
$obj = new SQLFieldListItem($proto78);

$proto0["m_fieldlist"][]=$obj;
						$proto80=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto80["m_sql"] = "''";
$proto80["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto80["m_expr"]=$obj;
$proto80["m_alias"] = "ocu_sin_horas_extras";
$obj = new SQLFieldListItem($proto80);

$proto0["m_fieldlist"][]=$obj;
						$proto82=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto82["m_sql"] = "''";
$proto82["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto82["m_expr"]=$obj;
$proto82["m_alias"] = "ocu_asueto";
$obj = new SQLFieldListItem($proto82);

$proto0["m_fieldlist"][]=$obj;
						$proto84=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto84["m_sql"] = "''";
$proto84["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto84["m_expr"]=$obj;
$proto84["m_alias"] = "ocu_compensar";
$obj = new SQLFieldListItem($proto84);

$proto0["m_fieldlist"][]=$obj;
						$proto86=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto86["m_sql"] = "''";
$proto86["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto86["m_expr"]=$obj;
$proto86["m_alias"] = "ocu_horas_compensacion";
$obj = new SQLFieldListItem($proto86);

$proto0["m_fieldlist"][]=$obj;
						$proto88=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto88["m_sql"] = "''";
$proto88["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto88["m_expr"]=$obj;
$proto88["m_alias"] = "ocu_compensa";
$obj = new SQLFieldListItem($proto88);

$proto0["m_fieldlist"][]=$obj;
						$proto90=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto90["m_sql"] = "''";
$proto90["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto90["m_expr"]=$obj;
$proto90["m_alias"] = "ocu_dia_completo";
$obj = new SQLFieldListItem($proto90);

$proto0["m_fieldlist"][]=$obj;
						$proto92=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto92["m_sql"] = "''";
$proto92["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto92["m_expr"]=$obj;
$proto92["m_alias"] = "ocu_horas_estaticas";
$obj = new SQLFieldListItem($proto92);

$proto0["m_fieldlist"][]=$obj;
						$proto94=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto94["m_sql"] = "''";
$proto94["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto94["m_expr"]=$obj;
$proto94["m_alias"] = "ocu_horas_extras";
$obj = new SQLFieldListItem($proto94);

$proto0["m_fieldlist"][]=$obj;
						$proto96=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto96["m_sql"] = "''";
$proto96["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto96["m_expr"]=$obj;
$proto96["m_alias"] = "ocu_horas_adicionales";
$obj = new SQLFieldListItem($proto96);

$proto0["m_fieldlist"][]=$obj;
						$proto98=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto98["m_sql"] = "''";
$proto98["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto98["m_expr"]=$obj;
$proto98["m_alias"] = "ocu_horas_adicionales_100";
$obj = new SQLFieldListItem($proto98);

$proto0["m_fieldlist"][]=$obj;
						$proto100=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_sin_horas_extras",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto100["m_sql"] = "o.ocu_sin_horas_extras";
$proto100["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto100["m_expr"]=$obj;
$proto100["m_alias"] = "ocu_sin_horas_extras2";
$obj = new SQLFieldListItem($proto100);

$proto0["m_fieldlist"][]=$obj;
						$proto102=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_compensar",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto102["m_sql"] = "o.ocu_compensar";
$proto102["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto102["m_expr"]=$obj;
$proto102["m_alias"] = "ocu_compensar2";
$obj = new SQLFieldListItem($proto102);

$proto0["m_fieldlist"][]=$obj;
						$proto104=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_compensa",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto104["m_sql"] = "o.ocu_compensa";
$proto104["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto104["m_expr"]=$obj;
$proto104["m_alias"] = "ocu_compensa2";
$obj = new SQLFieldListItem($proto104);

$proto0["m_fieldlist"][]=$obj;
						$proto106=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_asueto",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto106["m_sql"] = "o.ocu_asueto";
$proto106["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto106["m_expr"]=$obj;
$proto106["m_alias"] = "ocu_asueto2";
$obj = new SQLFieldListItem($proto106);

$proto0["m_fieldlist"][]=$obj;
						$proto108=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_dia_completo",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto108["m_sql"] = "o.ocu_dia_completo";
$proto108["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto108["m_expr"]=$obj;
$proto108["m_alias"] = "ocu_dia_completo2";
$obj = new SQLFieldListItem($proto108);

$proto0["m_fieldlist"][]=$obj;
						$proto110=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_estaticas",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto110["m_sql"] = "o.ocu_horas_estaticas";
$proto110["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto110["m_expr"]=$obj;
$proto110["m_alias"] = "ocu_horas_estaticas2";
$obj = new SQLFieldListItem($proto110);

$proto0["m_fieldlist"][]=$obj;
						$proto112=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_extras",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto112["m_sql"] = "o.ocu_horas_extras";
$proto112["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto112["m_expr"]=$obj;
$proto112["m_alias"] = "ocu_horas_extras2";
$obj = new SQLFieldListItem($proto112);

$proto0["m_fieldlist"][]=$obj;
						$proto114=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_adicionales",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto114["m_sql"] = "o.ocu_horas_adicionales";
$proto114["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto114["m_expr"]=$obj;
$proto114["m_alias"] = "ocu_horas_adicionales2";
$obj = new SQLFieldListItem($proto114);

$proto0["m_fieldlist"][]=$obj;
						$proto116=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_adicionales_100",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto116["m_sql"] = "o.ocu_horas_adicionales_100";
$proto116["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto116["m_expr"]=$obj;
$proto116["m_alias"] = "ocu_horas_adicionales_1002";
$obj = new SQLFieldListItem($proto116);

$proto0["m_fieldlist"][]=$obj;
						$proto118=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_compensacion",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto118["m_sql"] = "o.ocu_horas_compensacion";
$proto118["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto118["m_expr"]=$obj;
$proto118["m_alias"] = "ocu_horas_compensacion2";
$obj = new SQLFieldListItem($proto118);

$proto0["m_fieldlist"][]=$obj;
						$proto120=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto120["m_sql"] = "''";
$proto120["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto120["m_expr"]=$obj;
$proto120["m_alias"] = "antiguedad_laboral";
$obj = new SQLFieldListItem($proto120);

$proto0["m_fieldlist"][]=$obj;
						$proto122=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto122["m_sql"] = "''";
$proto122["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto122["m_expr"]=$obj;
$proto122["m_alias"] = "car_descri";
$obj = new SQLFieldListItem($proto122);

$proto0["m_fieldlist"][]=$obj;
						$proto124=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto124["m_sql"] = "''";
$proto124["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto124["m_expr"]=$obj;
$proto124["m_alias"] = "sed_descripcion";
$obj = new SQLFieldListItem($proto124);

$proto0["m_fieldlist"][]=$obj;
						$proto126=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto126["m_sql"] = "''";
$proto126["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto126["m_expr"]=$obj;
$proto126["m_alias"] = "cantidad_permisos_mes";
$obj = new SQLFieldListItem($proto126);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto128=array();
$proto128["m_link"] = "SQLL_MAIN";
			$proto129=array();
$proto129["m_strName"] = "rrhh_permisos.permisos_funcionarios";
$proto129["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto129["m_columns"] = array();
$proto129["m_columns"][] = "id";
$proto129["m_columns"][] = "id_funcionario";
$proto129["m_columns"][] = "tipo_vinculacion";
$proto129["m_columns"][] = "dependencia_id";
$proto129["m_columns"][] = "fecha_desde";
$proto129["m_columns"][] = "hora_desde";
$proto129["m_columns"][] = "fecha_hasta";
$proto129["m_columns"][] = "hora_hasta";
$proto129["m_columns"][] = "motivo_id";
$proto129["m_columns"][] = "comision_servicios";
$proto129["m_columns"][] = "comision_servicios_descripcion";
$proto129["m_columns"][] = "observacion";
$proto129["m_columns"][] = "estado";
$proto129["m_columns"][] = "fecha_actualizacion";
$proto129["m_columns"][] = "archivo_adjunto";
$proto129["m_columns"][] = "solicitado_por";
$proto129["m_columns"][] = "fecha_solicitud";
$proto129["m_columns"][] = "fecha_decision";
$proto129["m_columns"][] = "decidido_por";
$proto129["m_columns"][] = "resultado_decision";
$proto129["m_columns"][] = "horas_compensar";
$proto129["m_columns"][] = "acompensar";
$proto129["m_columns"][] = "rrhh_decidido_por";
$proto129["m_columns"][] = "rrhh_fecha_decision";
$proto129["m_columns"][] = "rrhh_resultado_decision";
$proto129["m_columns"][] = "rrhh_motivo_rechazo";
$proto129["m_columns"][] = "ocu_cod";
$proto129["m_columns"][] = "intentos_correccion";
$proto129["m_columns"][] = "vac_dias_pedidos";
$proto129["m_columns"][] = "vac_periodo_solicitado";
$proto129["m_columns"][] = "jefe_motivo_rechazo";
$proto129["m_columns"][] = "intentos_correccion_jefatura";
$proto129["m_columns"][] = "vacacion_excepcional";
$proto129["m_columns"][] = "vacacion_excepcional_motivo";
$proto129["m_columns"][] = "vacacion_excepcional_archivo";
$obj = new SQLTable($proto129);

$proto128["m_table"] = $obj;
$proto128["m_sql"] = "rrhh_permisos.permisos_funcionarios AS pf";
$proto128["m_alias"] = "pf";
$proto128["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto130=array();
$proto130["m_sql"] = "";
$proto130["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto130["m_column"]=$obj;
$proto130["m_contained"] = array();
$proto130["m_strCase"] = "";
$proto130["m_havingmode"] = false;
$proto130["m_inBrackets"] = false;
$proto130["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto130);

$proto128["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto128);

$proto0["m_fromlist"][]=$obj;
												$proto132=array();
$proto132["m_link"] = "SQLL_LEFTJOIN";
			$proto133=array();
$proto133["m_strName"] = "public.personales";
$proto133["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto133["m_columns"] = array();
$proto133["m_columns"][] = "per_cod";
$proto133["m_columns"][] = "categoria_cat_codigo";
$proto133["m_columns"][] = "departamentos_dep_cod";
$proto133["m_columns"][] = "dependencias_dep_cod";
$proto133["m_columns"][] = "paises_pai_cod";
$proto133["m_columns"][] = "ciudades_ciu_cod";
$proto133["m_columns"][] = "profesiones_pro_cod";
$proto133["m_columns"][] = "per_profesional";
$proto133["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto133["m_columns"][] = "per_institucion_origen";
$proto133["m_columns"][] = "cargos_car_cod";
$proto133["m_columns"][] = "per_nombre";
$proto133["m_columns"][] = "per_apellido";
$proto133["m_columns"][] = "per_ci";
$proto133["m_columns"][] = "per_sexo";
$proto133["m_columns"][] = "per_nacimiento";
$proto133["m_columns"][] = "per_est_civil";
$proto133["m_columns"][] = "per_gruposangre";
$proto133["m_columns"][] = "per_pcd";
$proto133["m_columns"][] = "per_domicilio";
$proto133["m_columns"][] = "per_barrio";
$proto133["m_columns"][] = "per_teleparticular";
$proto133["m_columns"][] = "per_telecelular";
$proto133["m_columns"][] = "per_email_part";
$proto133["m_columns"][] = "per_email_instit";
$proto133["m_columns"][] = "per_ruc";
$proto133["m_columns"][] = "per_contacto_eme";
$proto133["m_columns"][] = "per_tele_emer";
$proto133["m_columns"][] = "per_ingreso";
$proto133["m_columns"][] = "per_nombramiento";
$proto133["m_columns"][] = "per_estado";
$proto133["m_columns"][] = "per_usuario";
$proto133["m_columns"][] = "per_sede";
$obj = new SQLTable($proto133);

$proto132["m_table"] = $obj;
$proto132["m_sql"] = "LEFT JOIN \"public\".personales AS p ON pf.id_funcionario = p.per_cod";
$proto132["m_alias"] = "p";
$proto132["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto134=array();
$proto134["m_sql"] = "p.per_cod = pf.id_funcionario";
$proto134["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "p",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto134["m_column"]=$obj;
$proto134["m_contained"] = array();
$proto134["m_strCase"] = "= pf.id_funcionario";
$proto134["m_havingmode"] = false;
$proto134["m_inBrackets"] = false;
$proto134["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto134);

$proto132["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto132);

$proto0["m_fromlist"][]=$obj;
												$proto136=array();
$proto136["m_link"] = "SQLL_LEFTJOIN";
			$proto137=array();
$proto137["m_strName"] = "public.dependencias";
$proto137["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto137["m_columns"] = array();
$proto137["m_columns"][] = "dep_cod";
$proto137["m_columns"][] = "dep_descripcion_corta";
$proto137["m_columns"][] = "dep_descripcion";
$proto137["m_columns"][] = "dep_padre";
$proto137["m_columns"][] = "dep_estado";
$obj = new SQLTable($proto137);

$proto136["m_table"] = $obj;
$proto136["m_sql"] = "LEFT JOIN dependencias d ON d.dep_cod = p.dependencias_dep_cod";
$proto136["m_alias"] = "d";
$proto136["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto138=array();
$proto138["m_sql"] = "d.dep_cod = p.dependencias_dep_cod";
$proto138["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "dep_cod",
	"m_strTable" => "d",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto138["m_column"]=$obj;
$proto138["m_contained"] = array();
$proto138["m_strCase"] = "= p.dependencias_dep_cod";
$proto138["m_havingmode"] = false;
$proto138["m_inBrackets"] = false;
$proto138["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto138);

$proto136["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto136);

$proto0["m_fromlist"][]=$obj;
												$proto140=array();
$proto140["m_link"] = "SQLL_LEFTJOIN";
			$proto141=array();
$proto141["m_strName"] = "public.tipo_funcionario";
$proto141["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto141["m_columns"] = array();
$proto141["m_columns"][] = "tfun_cod";
$proto141["m_columns"][] = "tfun_descri";
$obj = new SQLTable($proto141);

$proto140["m_table"] = $obj;
$proto140["m_sql"] = "LEFT JOIN tipo_funcionario tf ON tf.tfun_cod = p.tipo_funcionario_tfun_cod";
$proto140["m_alias"] = "tf";
$proto140["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto142=array();
$proto142["m_sql"] = "tf.tfun_cod = p.tipo_funcionario_tfun_cod";
$proto142["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "tfun_cod",
	"m_strTable" => "tf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto142["m_column"]=$obj;
$proto142["m_contained"] = array();
$proto142["m_strCase"] = "= p.tipo_funcionario_tfun_cod";
$proto142["m_havingmode"] = false;
$proto142["m_inBrackets"] = false;
$proto142["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto142);

$proto140["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto140);

$proto0["m_fromlist"][]=$obj;
												$proto144=array();
$proto144["m_link"] = "SQLL_LEFTJOIN";
			$proto145=array();
$proto145["m_strName"] = "public.tipos_ocurrencias";
$proto145["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto145["m_columns"] = array();
$proto145["m_columns"][] = "tip_cod";
$proto145["m_columns"][] = "tip_descripcion";
$proto145["m_columns"][] = "tip_cantidad_maxima_mes";
$proto145["m_columns"][] = "tip_cantidad_maxima_anho";
$proto145["m_columns"][] = "tip_dias";
$proto145["m_columns"][] = "tip_codigo";
$proto145["m_columns"][] = "tip_horas_extras";
$proto145["m_columns"][] = "tip_sin_horas";
$proto145["m_columns"][] = "tip_asistencia";
$proto145["m_columns"][] = "tip_llegada_tardia";
$proto145["m_columns"][] = "tip_salida_temprana";
$proto145["m_columns"][] = "tip_asueto";
$proto145["m_columns"][] = "tip_compensacion";
$proto145["m_columns"][] = "tip_estado";
$proto145["m_columns"][] = "tip_cod_tipo_sumatoria";
$proto145["m_columns"][] = "tip_horario_compensatorio";
$proto145["m_columns"][] = "tip_presentacion_cantidad";
$proto145["m_columns"][] = "tip_presentacion_referencia";
$proto145["m_columns"][] = "tip_genero_permitido";
$obj = new SQLTable($proto145);

$proto144["m_table"] = $obj;
$proto144["m_sql"] = "LEFT JOIN tipos_ocurrencias to2 ON to2.tip_cod::varchar = pf.motivo_id";
$proto144["m_alias"] = "to2";
$proto144["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto146=array();
$proto146["m_sql"] = "to2.tip_cod::varchar = pf.motivo_id";
$proto146["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLNonParsed(array(
	"m_sql" => "to2.tip_cod::varchar"
));

$proto146["m_column"]=$obj;
$proto146["m_contained"] = array();
$proto146["m_strCase"] = "= pf.motivo_id";
$proto146["m_havingmode"] = false;
$proto146["m_inBrackets"] = false;
$proto146["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto146);

$proto144["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto144);

$proto0["m_fromlist"][]=$obj;
												$proto148=array();
$proto148["m_link"] = "SQLL_LEFTJOIN";
			$proto149=array();
$proto149["m_strName"] = "public.personales";
$proto149["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto149["m_columns"] = array();
$proto149["m_columns"][] = "per_cod";
$proto149["m_columns"][] = "categoria_cat_codigo";
$proto149["m_columns"][] = "departamentos_dep_cod";
$proto149["m_columns"][] = "dependencias_dep_cod";
$proto149["m_columns"][] = "paises_pai_cod";
$proto149["m_columns"][] = "ciudades_ciu_cod";
$proto149["m_columns"][] = "profesiones_pro_cod";
$proto149["m_columns"][] = "per_profesional";
$proto149["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto149["m_columns"][] = "per_institucion_origen";
$proto149["m_columns"][] = "cargos_car_cod";
$proto149["m_columns"][] = "per_nombre";
$proto149["m_columns"][] = "per_apellido";
$proto149["m_columns"][] = "per_ci";
$proto149["m_columns"][] = "per_sexo";
$proto149["m_columns"][] = "per_nacimiento";
$proto149["m_columns"][] = "per_est_civil";
$proto149["m_columns"][] = "per_gruposangre";
$proto149["m_columns"][] = "per_pcd";
$proto149["m_columns"][] = "per_domicilio";
$proto149["m_columns"][] = "per_barrio";
$proto149["m_columns"][] = "per_teleparticular";
$proto149["m_columns"][] = "per_telecelular";
$proto149["m_columns"][] = "per_email_part";
$proto149["m_columns"][] = "per_email_instit";
$proto149["m_columns"][] = "per_ruc";
$proto149["m_columns"][] = "per_contacto_eme";
$proto149["m_columns"][] = "per_tele_emer";
$proto149["m_columns"][] = "per_ingreso";
$proto149["m_columns"][] = "per_nombramiento";
$proto149["m_columns"][] = "per_estado";
$proto149["m_columns"][] = "per_usuario";
$proto149["m_columns"][] = "per_sede";
$obj = new SQLTable($proto149);

$proto148["m_table"] = $obj;
$proto148["m_sql"] = "LEFT JOIN \"public\".personales AS p2 ON p2.per_cod = pf.decidido_por";
$proto148["m_alias"] = "p2";
$proto148["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto150=array();
$proto150["m_sql"] = "p2.per_cod = pf.decidido_por";
$proto150["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "p2",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto150["m_column"]=$obj;
$proto150["m_contained"] = array();
$proto150["m_strCase"] = "= pf.decidido_por";
$proto150["m_havingmode"] = false;
$proto150["m_inBrackets"] = false;
$proto150["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto150);

$proto148["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto148);

$proto0["m_fromlist"][]=$obj;
												$proto152=array();
$proto152["m_link"] = "SQLL_LEFTJOIN";
			$proto153=array();
$proto153["m_strName"] = "public.ocurrencias";
$proto153["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto153["m_columns"] = array();
$proto153["m_columns"][] = "ocu_cod";
$proto153["m_columns"][] = "ocu_cod_persona";
$proto153["m_columns"][] = "ocu_fecha_desde";
$proto153["m_columns"][] = "ocu_fecha_hasta";
$proto153["m_columns"][] = "ocu_hora_desde";
$proto153["m_columns"][] = "ocu_hora_hasta";
$proto153["m_columns"][] = "ocu_dias";
$proto153["m_columns"][] = "ocu_descripcion";
$proto153["m_columns"][] = "ocu_tipo";
$proto153["m_columns"][] = "ocu_cantidad_periodo";
$proto153["m_columns"][] = "ocu_periodo";
$proto153["m_columns"][] = "ocu_tipo_grupo";
$proto153["m_columns"][] = "ocu_tipo_grupo_sede";
$proto153["m_columns"][] = "ocu_funcionarios_afectados";
$proto153["m_columns"][] = "ocu_tipo_grupo_digito";
$proto153["m_columns"][] = "ocu_cod_referencia";
$proto153["m_columns"][] = "ocu_sin_horas_extras";
$proto153["m_columns"][] = "ocu_asueto";
$proto153["m_columns"][] = "ocu_asueto_sin_horas";
$proto153["m_columns"][] = "ocu_asueto_dia_completo";
$proto153["m_columns"][] = "ocu_dias_gastados";
$proto153["m_columns"][] = "ocu_compensar";
$proto153["m_columns"][] = "ocu_horas_compensacion";
$proto153["m_columns"][] = "ocu_compensa";
$proto153["m_columns"][] = "ocu_horas_estaticas";
$proto153["m_columns"][] = "ocu_horas_extras";
$proto153["m_columns"][] = "ocu_horas_adicionales";
$proto153["m_columns"][] = "ocu_horas_adicionales_100";
$proto153["m_columns"][] = "ocu_dia_completo";
$proto153["m_columns"][] = "ocu_usuario";
$proto153["m_columns"][] = "ocu_archivo";
$obj = new SQLTable($proto153);

$proto152["m_table"] = $obj;
$proto152["m_sql"] = "LEFT JOIN \"public\".ocurrencias o ON pf.ocu_cod = o.ocu_cod";
$proto152["m_alias"] = "o";
$proto152["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios";
$proto154=array();
$proto154["m_sql"] = "o.ocu_cod = pf.ocu_cod";
$proto154["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ocu_cod",
	"m_strTable" => "o",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto154["m_column"]=$obj;
$proto154["m_contained"] = array();
$proto154["m_strCase"] = "= pf.ocu_cod";
$proto154["m_havingmode"] = false;
$proto154["m_inBrackets"] = false;
$proto154["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto154);

$proto152["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto152);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto156=array();
						$obj = new SQLField(array(
	"m_strName" => "id",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios"
));

$proto156["m_column"]=$obj;
$proto156["m_bAsc"] = 0;
$proto156["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto156);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="rrhh_permisos.permisos_funcionarios";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_permisos_funcionarios = createSqlQuery_permisos_funcionarios();


	
		;

																																																											

$tdatapermisos_funcionarios[".sqlquery"] = $queryData_permisos_funcionarios;



include_once(getabspath("include/permisos_funcionarios_events.php"));
$tdatapermisos_funcionarios[".hasEvents"] = true;

?>