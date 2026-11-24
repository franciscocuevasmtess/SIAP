<?php
$tdatapermisos_funcionarios_vacacion = array();
$tdatapermisos_funcionarios_vacacion[".searchableFields"] = array();
$tdatapermisos_funcionarios_vacacion[".ShortName"] = "permisos_funcionarios_vacacion";
$tdatapermisos_funcionarios_vacacion[".OwnerID"] = "";
$tdatapermisos_funcionarios_vacacion[".OriginalTable"] = "rrhh_permisos.permisos_funcionarios";


$tdatapermisos_funcionarios_vacacion[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatapermisos_funcionarios_vacacion[".originalPagesByType"] = $tdatapermisos_funcionarios_vacacion[".pagesByType"];
$tdatapermisos_funcionarios_vacacion[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatapermisos_funcionarios_vacacion[".originalPages"] = $tdatapermisos_funcionarios_vacacion[".pages"];
$tdatapermisos_funcionarios_vacacion[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"import\":\"import\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatapermisos_funcionarios_vacacion[".originalDefaultPages"] = $tdatapermisos_funcionarios_vacacion[".defaultPages"];

//	field labels
$fieldLabelspermisos_funcionarios_vacacion = array();
$fieldToolTipspermisos_funcionarios_vacacion = array();
$pageTitlespermisos_funcionarios_vacacion = array();
$placeHolderspermisos_funcionarios_vacacion = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"] = array();
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"] = array();
	$placeHolderspermisos_funcionarios_vacacion["Spanish"] = array();
	$pageTitlespermisos_funcionarios_vacacion["Spanish"] = array();
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["id"] = "Id. Solicitud";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["id"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["id"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["id_funcionario"] = "👤 Funcionario";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["id_funcionario"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["id_funcionario"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["tipo_vinculacion"] = "Tipo de Vinculación";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["tipo_vinculacion"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["tipo_vinculacion"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["dependencia_id"] = "🏢 Dependencia";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["dependencia_id"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["dependencia_id"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["fecha_desde"] = "📅 Fecha de inicio del permiso";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["fecha_desde"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["fecha_desde"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["hora_desde"] = "🕒 Hora Desde";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["hora_desde"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["hora_desde"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["fecha_hasta"] = "📅 Fecha de fin del permiso";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["fecha_hasta"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["fecha_hasta"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["hora_hasta"] = "🕒 Hora Hasta";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["hora_hasta"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["hora_hasta"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["motivo_id"] = "Tipo de permiso / Motivo";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["motivo_id"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["motivo_id"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["observacion"] = "💬 Observaciones adicionales";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["observacion"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["observacion"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["estado"] = "Estado";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["estado"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["estado"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["fecha_actualizacion"] = "Fecha Actualizacion";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["fecha_actualizacion"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["fecha_actualizacion"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["archivo_adjunto"] = "📎 Documentos Adjuntos";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["archivo_adjunto"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["archivo_adjunto"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["solicitado_por"] = "Solicitado Por";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["solicitado_por"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["solicitado_por"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["fecha_solicitud"] = "📅 Fecha de solicitud";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["fecha_solicitud"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["fecha_solicitud"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["fecha_decision"] = "📅 Fecha de Aprobación del jefe";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["fecha_decision"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["fecha_decision"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["decidido_por"] = "👨‍💼 Decidido por (Jefe)";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["decidido_por"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["decidido_por"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["resultado_decision"] = "👨‍💼 Aprobación del jefe inmediato";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["resultado_decision"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["resultado_decision"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["acompensar"] = "Acompensar";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["acompensar"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["acompensar"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["rrhh_decidido_por"] = "👤 Responsable de aprobación RRHH";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["rrhh_decidido_por"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["rrhh_decidido_por"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["rrhh_fecha_decision"] = "📅 Fecha de Aprobación RRHH";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["rrhh_fecha_decision"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["rrhh_fecha_decision"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["rrhh_resultado_decision"] = "🏢 Aprobación de Recursos Humanos";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["rrhh_resultado_decision"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["rrhh_resultado_decision"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["rrhh_motivo_rechazo"] = "📝 Motivo del rechazo RRHH";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["rrhh_motivo_rechazo"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["rrhh_motivo_rechazo"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["nombre_completo"] = "👤 Funcionario";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["nombre_completo"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["nombre_completo"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["descripcion_tipo_funcionario"] = "🔗 Tipo de Vinculación";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["descripcion_tipo_funcionario"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["descripcion_tipo_funcionario"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["descripcion_dependencia"] = "🏢 Dependencia";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["descripcion_dependencia"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["descripcion_dependencia"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["motivo_id_descripcion"] = "📌 Motivo del permiso";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["motivo_id_descripcion"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["motivo_id_descripcion"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["decidido_por_nombre_completo"] = "👤 Jefe que realizo aprobación";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["decidido_por_nombre_completo"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["decidido_por_nombre_completo"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["fecha_decision2"] = "📅 Fecha de Aprobación del jefe";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["fecha_decision2"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["fecha_decision2"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["resultado_decision2"] = "👨‍💼 Aprobación del jefe inmediato";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["resultado_decision2"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["resultado_decision2"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["per_ci"] = "🆔 Nro. Documento";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["per_ci"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["per_ci"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["fecha_solicitud2"] = "📅 Fecha de solicitud";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["fecha_solicitud2"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["fecha_solicitud2"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["antiguedad_laboral"] = "⏳ Antiguedad Laboral";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["antiguedad_laboral"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["antiguedad_laboral"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["car_descri"] = "💼 Cargo Actual";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["car_descri"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["car_descri"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["sed_descripcion"] = "📍 Sede Laboral";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["sed_descripcion"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["sed_descripcion"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["cantidad_permisos_mes"] = "Cantidad de permisos solicitados en el mes";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["cantidad_permisos_mes"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["cantidad_permisos_mes"] = "";
	$fieldLabelspermisos_funcionarios_vacacion["Spanish"]["vac_dias_pedidos"] = "🔢 Días Solicitados";
	$fieldToolTipspermisos_funcionarios_vacacion["Spanish"]["vac_dias_pedidos"] = "";
	$placeHolderspermisos_funcionarios_vacacion["Spanish"]["vac_dias_pedidos"] = "";
	$pageTitlespermisos_funcionarios_vacacion["Spanish"]["view"] = "<h3>📄 FICHA INSTITUCIONAL DE VACACIONES,  Nº {%id}</h3><br><hr>";
	if (count($fieldToolTipspermisos_funcionarios_vacacion["Spanish"]))
		$tdatapermisos_funcionarios_vacacion[".isUseToolTips"] = true;
}


	$tdatapermisos_funcionarios_vacacion[".NCSearch"] = true;



$tdatapermisos_funcionarios_vacacion[".shortTableName"] = "permisos_funcionarios_vacacion";
$tdatapermisos_funcionarios_vacacion[".nSecOptions"] = 0;

$tdatapermisos_funcionarios_vacacion[".mainTableOwnerID"] = "";
$tdatapermisos_funcionarios_vacacion[".entityType"] = 1;
$tdatapermisos_funcionarios_vacacion[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatapermisos_funcionarios_vacacion[".strOriginalTableName"] = "rrhh_permisos.permisos_funcionarios";

	



$tdatapermisos_funcionarios_vacacion[".showAddInPopup"] = false;

$tdatapermisos_funcionarios_vacacion[".showEditInPopup"] = false;

$tdatapermisos_funcionarios_vacacion[".showViewInPopup"] = false;

$tdatapermisos_funcionarios_vacacion[".listAjax"] = false;
//	temporary
//$tdatapermisos_funcionarios_vacacion[".listAjax"] = false;

	$tdatapermisos_funcionarios_vacacion[".audit"] = false;

	$tdatapermisos_funcionarios_vacacion[".locking"] = false;


$pages = $tdatapermisos_funcionarios_vacacion[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatapermisos_funcionarios_vacacion[".edit"] = true;
	$tdatapermisos_funcionarios_vacacion[".afterEditAction"] = 1;
	$tdatapermisos_funcionarios_vacacion[".closePopupAfterEdit"] = 1;
	$tdatapermisos_funcionarios_vacacion[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatapermisos_funcionarios_vacacion[".add"] = true;
$tdatapermisos_funcionarios_vacacion[".afterAddAction"] = 1;
$tdatapermisos_funcionarios_vacacion[".closePopupAfterAdd"] = 1;
$tdatapermisos_funcionarios_vacacion[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatapermisos_funcionarios_vacacion[".list"] = true;
}



$tdatapermisos_funcionarios_vacacion[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatapermisos_funcionarios_vacacion[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatapermisos_funcionarios_vacacion[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatapermisos_funcionarios_vacacion[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatapermisos_funcionarios_vacacion[".printFriendly"] = true;
}



$tdatapermisos_funcionarios_vacacion[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatapermisos_funcionarios_vacacion[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatapermisos_funcionarios_vacacion[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatapermisos_funcionarios_vacacion[".isUseAjaxSuggest"] = true;



																																																																																																

$tdatapermisos_funcionarios_vacacion[".ajaxCodeSnippetAdded"] = false;

$tdatapermisos_funcionarios_vacacion[".buttonsAdded"] = false;

$tdatapermisos_funcionarios_vacacion[".addPageEvents"] = true;

// use timepicker for search panel
$tdatapermisos_funcionarios_vacacion[".isUseTimeForSearch"] = true;


$tdatapermisos_funcionarios_vacacion[".badgeColor"] = "1E90FF";


$tdatapermisos_funcionarios_vacacion[".allSearchFields"] = array();
$tdatapermisos_funcionarios_vacacion[".filterFields"] = array();
$tdatapermisos_funcionarios_vacacion[".requiredSearchFields"] = array();

$tdatapermisos_funcionarios_vacacion[".googleLikeFields"] = array();
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "id";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "id_funcionario";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "nombre_completo";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "per_ci";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "tipo_vinculacion";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "descripcion_tipo_funcionario";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "dependencia_id";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "descripcion_dependencia";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "fecha_desde";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "hora_desde";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "fecha_hasta";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "hora_hasta";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "motivo_id";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "vac_dias_pedidos";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "motivo_id_descripcion";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "observacion";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "estado";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "fecha_actualizacion";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "archivo_adjunto";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "solicitado_por";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "fecha_solicitud";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "fecha_solicitud2";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "fecha_decision";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "fecha_decision2";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "decidido_por";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "decidido_por_nombre_completo";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "resultado_decision";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "resultado_decision2";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "acompensar";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "rrhh_decidido_por";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "rrhh_fecha_decision";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "rrhh_resultado_decision";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "rrhh_motivo_rechazo";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "antiguedad_laboral";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "car_descri";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "sed_descripcion";
$tdatapermisos_funcionarios_vacacion[".googleLikeFields"][] = "cantidad_permisos_mes";



$tdatapermisos_funcionarios_vacacion[".tableType"] = "list";

$tdatapermisos_funcionarios_vacacion[".printerPageOrientation"] = 0;
$tdatapermisos_funcionarios_vacacion[".nPrinterPageScale"] = 100;

$tdatapermisos_funcionarios_vacacion[".nPrinterSplitRecords"] = 40;

$tdatapermisos_funcionarios_vacacion[".geocodingEnabled"] = false;










$tdatapermisos_funcionarios_vacacion[".pageSize"] = 20;

$tdatapermisos_funcionarios_vacacion[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY pf.id DESC";
$tdatapermisos_funcionarios_vacacion[".strOrderBy"] = $tstrOrderBy;

$tdatapermisos_funcionarios_vacacion[".orderindexes"] = array();
			$tdatapermisos_funcionarios_vacacion[".orderindexes"][] = array(1, (0 ? "ASC" : "DESC"), "pf.id");


$tdatapermisos_funcionarios_vacacion[".sqlHead"] = "SELECT pf.id,  	pf.id_funcionario,  	p.per_nombre || ' ' || p.per_apellido AS nombre_completo,  	p.per_ci,  	pf.tipo_vinculacion,  	tf.tfun_descri AS descripcion_tipo_funcionario,  	pf.dependencia_id,  	d.dep_descripcion || ' - ' || d.dep_descripcion_corta AS descripcion_dependencia,  	pf.fecha_desde,  	pf.hora_desde,  	pf.fecha_hasta,  	pf.hora_hasta,  	pf.motivo_id,  	pf.vac_dias_pedidos,  	to2.tip_descripcion AS motivo_id_descripcion,  	pf.observacion,  	pf.estado,  	pf.fecha_actualizacion,  	pf.archivo_adjunto,  	pf.solicitado_por,  	pf.fecha_solicitud,  	pf.fecha_solicitud AS fecha_solicitud2,  	pf.fecha_decision,  	pf.fecha_decision AS fecha_decision2,  	pf.decidido_por,  	p2.per_nombre || ' ' || p2.per_apellido AS decidido_por_nombre_completo,  	pf.resultado_decision,  	pf.resultado_decision AS resultado_decision2,  	pf.acompensar,  	pf.rrhh_decidido_por,  	pf.rrhh_fecha_decision,  	pf.rrhh_resultado_decision,  	pf.rrhh_motivo_rechazo,  	'' AS antiguedad_laboral,  	'' AS car_descri,  	'' AS sed_descripcion,  	'' AS cantidad_permisos_mes";
$tdatapermisos_funcionarios_vacacion[".sqlFrom"] = "FROM rrhh_permisos.permisos_funcionarios AS pf  	LEFT JOIN \"public\".personales AS p ON pf.id_funcionario = p.per_cod  	LEFT JOIN dependencias d ON d.dep_cod = p.dependencias_dep_cod  	LEFT JOIN tipo_funcionario tf ON tf.tfun_cod = p.tipo_funcionario_tfun_cod  	LEFT JOIN tipos_ocurrencias to2 ON to2.tip_cod::varchar = pf.motivo_id  	LEFT JOIN \"public\".personales AS p2 ON p2.per_cod = pf.decidido_por";
$tdatapermisos_funcionarios_vacacion[".sqlWhereExpr"] = "pf.estado = 'APROBADO'  AND pf.motivo_id = '1'";
$tdatapermisos_funcionarios_vacacion[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapermisos_funcionarios_vacacion[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapermisos_funcionarios_vacacion[".arrGroupsPerPage"] = $arrGPP;

$tdatapermisos_funcionarios_vacacion[".highlightSearchResults"] = true;

$tableKeyspermisos_funcionarios_vacacion = array();
$tableKeyspermisos_funcionarios_vacacion[] = "id";
$tdatapermisos_funcionarios_vacacion[".Keys"] = $tableKeyspermisos_funcionarios_vacacion;


$tdatapermisos_funcionarios_vacacion[".hideMobileList"] = array();




//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","id");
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


	$tdatapermisos_funcionarios_vacacion["id"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "id";
//	id_funcionario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "id_funcionario";
	$fdata["GoodName"] = "id_funcionario";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","id_funcionario");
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


	$tdatapermisos_funcionarios_vacacion["id_funcionario"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "id_funcionario";
//	nombre_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "nombre_completo";
	$fdata["GoodName"] = "nombre_completo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","nombre_completo");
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


	$tdatapermisos_funcionarios_vacacion["nombre_completo"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "nombre_completo";
//	per_ci
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "per_ci";
	$fdata["GoodName"] = "per_ci";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","per_ci");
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


	$tdatapermisos_funcionarios_vacacion["per_ci"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "per_ci";
//	tipo_vinculacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "tipo_vinculacion";
	$fdata["GoodName"] = "tipo_vinculacion";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","tipo_vinculacion");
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


	$tdatapermisos_funcionarios_vacacion["tipo_vinculacion"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "tipo_vinculacion";
//	descripcion_tipo_funcionario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "descripcion_tipo_funcionario";
	$fdata["GoodName"] = "descripcion_tipo_funcionario";
	$fdata["ownerTable"] = "public.tipo_funcionario";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","descripcion_tipo_funcionario");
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


	$tdatapermisos_funcionarios_vacacion["descripcion_tipo_funcionario"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "descripcion_tipo_funcionario";
//	dependencia_id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "dependencia_id";
	$fdata["GoodName"] = "dependencia_id";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","dependencia_id");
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


	$tdatapermisos_funcionarios_vacacion["dependencia_id"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "dependencia_id";
//	descripcion_dependencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "descripcion_dependencia";
	$fdata["GoodName"] = "descripcion_dependencia";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","descripcion_dependencia");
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


	$tdatapermisos_funcionarios_vacacion["descripcion_dependencia"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "descripcion_dependencia";
//	fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "fecha_desde";
	$fdata["GoodName"] = "fecha_desde";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","fecha_desde");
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


	$tdatapermisos_funcionarios_vacacion["fecha_desde"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "fecha_desde";
//	hora_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "hora_desde";
	$fdata["GoodName"] = "hora_desde";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","hora_desde");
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


	$tdatapermisos_funcionarios_vacacion["hora_desde"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "hora_desde";
//	fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "fecha_hasta";
	$fdata["GoodName"] = "fecha_hasta";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","fecha_hasta");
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


	$tdatapermisos_funcionarios_vacacion["fecha_hasta"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "fecha_hasta";
//	hora_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "hora_hasta";
	$fdata["GoodName"] = "hora_hasta";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","hora_hasta");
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


	$tdatapermisos_funcionarios_vacacion["hora_hasta"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "hora_hasta";
//	motivo_id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "motivo_id";
	$fdata["GoodName"] = "motivo_id";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","motivo_id");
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


	$tdatapermisos_funcionarios_vacacion["motivo_id"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "motivo_id";
//	vac_dias_pedidos
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "vac_dias_pedidos";
	$fdata["GoodName"] = "vac_dias_pedidos";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","vac_dias_pedidos");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "vac_dias_pedidos";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pf.vac_dias_pedidos";

	
	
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


	$tdatapermisos_funcionarios_vacacion["vac_dias_pedidos"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "vac_dias_pedidos";
//	motivo_id_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "motivo_id_descripcion";
	$fdata["GoodName"] = "motivo_id_descripcion";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","motivo_id_descripcion");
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


	$tdatapermisos_funcionarios_vacacion["motivo_id_descripcion"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "motivo_id_descripcion";
//	observacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "observacion";
	$fdata["GoodName"] = "observacion";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","observacion");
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


	$tdatapermisos_funcionarios_vacacion["observacion"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "observacion";
//	estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "estado";
	$fdata["GoodName"] = "estado";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","estado");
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


	$tdatapermisos_funcionarios_vacacion["estado"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "estado";
//	fecha_actualizacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "fecha_actualizacion";
	$fdata["GoodName"] = "fecha_actualizacion";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","fecha_actualizacion");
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


	$tdatapermisos_funcionarios_vacacion["fecha_actualizacion"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "fecha_actualizacion";
//	archivo_adjunto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "archivo_adjunto";
	$fdata["GoodName"] = "archivo_adjunto";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","archivo_adjunto");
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


	$tdatapermisos_funcionarios_vacacion["archivo_adjunto"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "archivo_adjunto";
//	solicitado_por
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "solicitado_por";
	$fdata["GoodName"] = "solicitado_por";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","solicitado_por");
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


	$tdatapermisos_funcionarios_vacacion["solicitado_por"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "solicitado_por";
//	fecha_solicitud
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "fecha_solicitud";
	$fdata["GoodName"] = "fecha_solicitud";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","fecha_solicitud");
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


	$tdatapermisos_funcionarios_vacacion["fecha_solicitud"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "fecha_solicitud";
//	fecha_solicitud2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "fecha_solicitud2";
	$fdata["GoodName"] = "fecha_solicitud2";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","fecha_solicitud2");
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


	$tdatapermisos_funcionarios_vacacion["fecha_solicitud2"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "fecha_solicitud2";
//	fecha_decision
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "fecha_decision";
	$fdata["GoodName"] = "fecha_decision";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","fecha_decision");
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


	$tdatapermisos_funcionarios_vacacion["fecha_decision"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "fecha_decision";
//	fecha_decision2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "fecha_decision2";
	$fdata["GoodName"] = "fecha_decision2";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","fecha_decision2");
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


	$tdatapermisos_funcionarios_vacacion["fecha_decision2"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "fecha_decision2";
//	decidido_por
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "decidido_por";
	$fdata["GoodName"] = "decidido_por";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","decidido_por");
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


	$tdatapermisos_funcionarios_vacacion["decidido_por"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "decidido_por";
//	decidido_por_nombre_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "decidido_por_nombre_completo";
	$fdata["GoodName"] = "decidido_por_nombre_completo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","decidido_por_nombre_completo");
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


	$tdatapermisos_funcionarios_vacacion["decidido_por_nombre_completo"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "decidido_por_nombre_completo";
//	resultado_decision
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "resultado_decision";
	$fdata["GoodName"] = "resultado_decision";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","resultado_decision");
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


	$tdatapermisos_funcionarios_vacacion["resultado_decision"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "resultado_decision";
//	resultado_decision2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "resultado_decision2";
	$fdata["GoodName"] = "resultado_decision2";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","resultado_decision2");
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


	$tdatapermisos_funcionarios_vacacion["resultado_decision2"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "resultado_decision2";
//	acompensar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "acompensar";
	$fdata["GoodName"] = "acompensar";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","acompensar");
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


	$tdatapermisos_funcionarios_vacacion["acompensar"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "acompensar";
//	rrhh_decidido_por
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 30;
	$fdata["strName"] = "rrhh_decidido_por";
	$fdata["GoodName"] = "rrhh_decidido_por";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","rrhh_decidido_por");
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


	$tdatapermisos_funcionarios_vacacion["rrhh_decidido_por"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "rrhh_decidido_por";
//	rrhh_fecha_decision
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 31;
	$fdata["strName"] = "rrhh_fecha_decision";
	$fdata["GoodName"] = "rrhh_fecha_decision";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","rrhh_fecha_decision");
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


	$tdatapermisos_funcionarios_vacacion["rrhh_fecha_decision"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "rrhh_fecha_decision";
//	rrhh_resultado_decision
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 32;
	$fdata["strName"] = "rrhh_resultado_decision";
	$fdata["GoodName"] = "rrhh_resultado_decision";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","rrhh_resultado_decision");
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


	$tdatapermisos_funcionarios_vacacion["rrhh_resultado_decision"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "rrhh_resultado_decision";
//	rrhh_motivo_rechazo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 33;
	$fdata["strName"] = "rrhh_motivo_rechazo";
	$fdata["GoodName"] = "rrhh_motivo_rechazo";
	$fdata["ownerTable"] = "rrhh_permisos.permisos_funcionarios";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","rrhh_motivo_rechazo");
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


	$tdatapermisos_funcionarios_vacacion["rrhh_motivo_rechazo"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "rrhh_motivo_rechazo";
//	antiguedad_laboral
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 34;
	$fdata["strName"] = "antiguedad_laboral";
	$fdata["GoodName"] = "antiguedad_laboral";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","antiguedad_laboral");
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


	$tdatapermisos_funcionarios_vacacion["antiguedad_laboral"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "antiguedad_laboral";
//	car_descri
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 35;
	$fdata["strName"] = "car_descri";
	$fdata["GoodName"] = "car_descri";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","car_descri");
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


	$tdatapermisos_funcionarios_vacacion["car_descri"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "car_descri";
//	sed_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 36;
	$fdata["strName"] = "sed_descripcion";
	$fdata["GoodName"] = "sed_descripcion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","sed_descripcion");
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


	$tdatapermisos_funcionarios_vacacion["sed_descripcion"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "sed_descripcion";
//	cantidad_permisos_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 37;
	$fdata["strName"] = "cantidad_permisos_mes";
	$fdata["GoodName"] = "cantidad_permisos_mes";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_permisos_funcionarios_vacacion","cantidad_permisos_mes");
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


	$tdatapermisos_funcionarios_vacacion["cantidad_permisos_mes"] = $fdata;
		$tdatapermisos_funcionarios_vacacion[".searchableFields"][] = "cantidad_permisos_mes";


$tables_data["rrhh_permisos.permisos_funcionarios_vacacion"]=&$tdatapermisos_funcionarios_vacacion;
$field_labels["rrhh_permisos_permisos_funcionarios_vacacion"] = &$fieldLabelspermisos_funcionarios_vacacion;
$fieldToolTips["rrhh_permisos_permisos_funcionarios_vacacion"] = &$fieldToolTipspermisos_funcionarios_vacacion;
$placeHolders["rrhh_permisos_permisos_funcionarios_vacacion"] = &$placeHolderspermisos_funcionarios_vacacion;
$page_titles["rrhh_permisos_permisos_funcionarios_vacacion"] = &$pageTitlespermisos_funcionarios_vacacion;


changeTextControlsToDate( "rrhh_permisos.permisos_funcionarios_vacacion" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["rrhh_permisos.permisos_funcionarios_vacacion"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["rrhh_permisos.permisos_funcionarios_vacacion"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_permisos_funcionarios_vacacion()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "pf.id,  	pf.id_funcionario,  	p.per_nombre || ' ' || p.per_apellido AS nombre_completo,  	p.per_ci,  	pf.tipo_vinculacion,  	tf.tfun_descri AS descripcion_tipo_funcionario,  	pf.dependencia_id,  	d.dep_descripcion || ' - ' || d.dep_descripcion_corta AS descripcion_dependencia,  	pf.fecha_desde,  	pf.hora_desde,  	pf.fecha_hasta,  	pf.hora_hasta,  	pf.motivo_id,  	pf.vac_dias_pedidos,  	to2.tip_descripcion AS motivo_id_descripcion,  	pf.observacion,  	pf.estado,  	pf.fecha_actualizacion,  	pf.archivo_adjunto,  	pf.solicitado_por,  	pf.fecha_solicitud,  	pf.fecha_solicitud AS fecha_solicitud2,  	pf.fecha_decision,  	pf.fecha_decision AS fecha_decision2,  	pf.decidido_por,  	p2.per_nombre || ' ' || p2.per_apellido AS decidido_por_nombre_completo,  	pf.resultado_decision,  	pf.resultado_decision AS resultado_decision2,  	pf.acompensar,  	pf.rrhh_decidido_por,  	pf.rrhh_fecha_decision,  	pf.rrhh_resultado_decision,  	pf.rrhh_motivo_rechazo,  	'' AS antiguedad_laboral,  	'' AS car_descri,  	'' AS sed_descripcion,  	'' AS cantidad_permisos_mes";
$proto0["m_strFrom"] = "FROM rrhh_permisos.permisos_funcionarios AS pf  	LEFT JOIN \"public\".personales AS p ON pf.id_funcionario = p.per_cod  	LEFT JOIN dependencias d ON d.dep_cod = p.dependencias_dep_cod  	LEFT JOIN tipo_funcionario tf ON tf.tfun_cod = p.tipo_funcionario_tfun_cod  	LEFT JOIN tipos_ocurrencias to2 ON to2.tip_cod::varchar = pf.motivo_id  	LEFT JOIN \"public\".personales AS p2 ON p2.per_cod = pf.decidido_por";
$proto0["m_strWhere"] = "pf.estado = 'APROBADO'  AND pf.motivo_id = '1'";
$proto0["m_strOrderBy"] = "ORDER BY pf.id DESC";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "pf.estado = 'APROBADO'  AND pf.motivo_id = '1'";
$proto2["m_uniontype"] = "SQLL_AND";
	$obj = new SQLNonParsed(array(
	"m_sql" => "pf.estado = 'APROBADO'  AND pf.motivo_id = '1'"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
						$proto4=array();
$proto4["m_sql"] = "pf.estado = 'APROBADO'";
$proto4["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "estado",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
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
$proto6["m_sql"] = "pf.motivo_id = '1'";
$proto6["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "motivo_id",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto6["m_column"]=$obj;
$proto6["m_contained"] = array();
$proto6["m_strCase"] = "= '1'";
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
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto10["m_sql"] = "pf.id";
$proto10["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "id_funcionario",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto12["m_sql"] = "pf.id_funcionario";
$proto12["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "p.per_nombre || ' ' || p.per_apellido"
));

$proto14["m_sql"] = "p.per_nombre || ' ' || p.per_apellido";
$proto14["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "nombre_completo";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ci",
	"m_strTable" => "p",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto16["m_sql"] = "p.per_ci";
$proto16["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "tipo_vinculacion",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto18["m_sql"] = "pf.tipo_vinculacion";
$proto18["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "tfun_descri",
	"m_strTable" => "tf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto20["m_sql"] = "tf.tfun_descri";
$proto20["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "descripcion_tipo_funcionario";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "dependencia_id",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto22["m_sql"] = "pf.dependencia_id";
$proto22["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "d.dep_descripcion || ' - ' || d.dep_descripcion_corta"
));

$proto24["m_sql"] = "d.dep_descripcion || ' - ' || d.dep_descripcion_corta";
$proto24["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "descripcion_dependencia";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_desde",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto26["m_sql"] = "pf.fecha_desde";
$proto26["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "hora_desde",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto28["m_sql"] = "pf.hora_desde";
$proto28["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_hasta",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto30["m_sql"] = "pf.fecha_hasta";
$proto30["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "hora_hasta",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto32["m_sql"] = "pf.hora_hasta";
$proto32["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "motivo_id",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto34["m_sql"] = "pf.motivo_id";
$proto34["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "vac_dias_pedidos",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto36["m_sql"] = "pf.vac_dias_pedidos";
$proto36["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_descripcion",
	"m_strTable" => "to2",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto38["m_sql"] = "to2.tip_descripcion";
$proto38["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "motivo_id_descripcion";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "observacion",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto40["m_sql"] = "pf.observacion";
$proto40["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "estado",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto42["m_sql"] = "pf.estado";
$proto42["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_actualizacion",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto44["m_sql"] = "pf.fecha_actualizacion";
$proto44["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "archivo_adjunto",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto46["m_sql"] = "pf.archivo_adjunto";
$proto46["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLField(array(
	"m_strName" => "solicitado_por",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto48["m_sql"] = "pf.solicitado_por";
$proto48["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_solicitud",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto50["m_sql"] = "pf.fecha_solicitud";
$proto50["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_solicitud",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto52["m_sql"] = "pf.fecha_solicitud";
$proto52["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "fecha_solicitud2";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto54["m_sql"] = "pf.fecha_decision";
$proto54["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "fecha_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto56["m_sql"] = "pf.fecha_decision";
$proto56["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "fecha_decision2";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
						$proto58=array();
			$obj = new SQLField(array(
	"m_strName" => "decidido_por",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto58["m_sql"] = "pf.decidido_por";
$proto58["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto58["m_expr"]=$obj;
$proto58["m_alias"] = "";
$obj = new SQLFieldListItem($proto58);

$proto0["m_fieldlist"][]=$obj;
						$proto60=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "p2.per_nombre || ' ' || p2.per_apellido"
));

$proto60["m_sql"] = "p2.per_nombre || ' ' || p2.per_apellido";
$proto60["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto60["m_expr"]=$obj;
$proto60["m_alias"] = "decidido_por_nombre_completo";
$obj = new SQLFieldListItem($proto60);

$proto0["m_fieldlist"][]=$obj;
						$proto62=array();
			$obj = new SQLField(array(
	"m_strName" => "resultado_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto62["m_sql"] = "pf.resultado_decision";
$proto62["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto62["m_expr"]=$obj;
$proto62["m_alias"] = "";
$obj = new SQLFieldListItem($proto62);

$proto0["m_fieldlist"][]=$obj;
						$proto64=array();
			$obj = new SQLField(array(
	"m_strName" => "resultado_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto64["m_sql"] = "pf.resultado_decision";
$proto64["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto64["m_expr"]=$obj;
$proto64["m_alias"] = "resultado_decision2";
$obj = new SQLFieldListItem($proto64);

$proto0["m_fieldlist"][]=$obj;
						$proto66=array();
			$obj = new SQLField(array(
	"m_strName" => "acompensar",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto66["m_sql"] = "pf.acompensar";
$proto66["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto66["m_expr"]=$obj;
$proto66["m_alias"] = "";
$obj = new SQLFieldListItem($proto66);

$proto0["m_fieldlist"][]=$obj;
						$proto68=array();
			$obj = new SQLField(array(
	"m_strName" => "rrhh_decidido_por",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto68["m_sql"] = "pf.rrhh_decidido_por";
$proto68["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto68["m_expr"]=$obj;
$proto68["m_alias"] = "";
$obj = new SQLFieldListItem($proto68);

$proto0["m_fieldlist"][]=$obj;
						$proto70=array();
			$obj = new SQLField(array(
	"m_strName" => "rrhh_fecha_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto70["m_sql"] = "pf.rrhh_fecha_decision";
$proto70["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto70["m_expr"]=$obj;
$proto70["m_alias"] = "";
$obj = new SQLFieldListItem($proto70);

$proto0["m_fieldlist"][]=$obj;
						$proto72=array();
			$obj = new SQLField(array(
	"m_strName" => "rrhh_resultado_decision",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto72["m_sql"] = "pf.rrhh_resultado_decision";
$proto72["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto72["m_expr"]=$obj;
$proto72["m_alias"] = "";
$obj = new SQLFieldListItem($proto72);

$proto0["m_fieldlist"][]=$obj;
						$proto74=array();
			$obj = new SQLField(array(
	"m_strName" => "rrhh_motivo_rechazo",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto74["m_sql"] = "pf.rrhh_motivo_rechazo";
$proto74["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto74["m_expr"]=$obj;
$proto74["m_alias"] = "";
$obj = new SQLFieldListItem($proto74);

$proto0["m_fieldlist"][]=$obj;
						$proto76=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto76["m_sql"] = "''";
$proto76["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto76["m_expr"]=$obj;
$proto76["m_alias"] = "antiguedad_laboral";
$obj = new SQLFieldListItem($proto76);

$proto0["m_fieldlist"][]=$obj;
						$proto78=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto78["m_sql"] = "''";
$proto78["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto78["m_expr"]=$obj;
$proto78["m_alias"] = "car_descri";
$obj = new SQLFieldListItem($proto78);

$proto0["m_fieldlist"][]=$obj;
						$proto80=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto80["m_sql"] = "''";
$proto80["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto80["m_expr"]=$obj;
$proto80["m_alias"] = "sed_descripcion";
$obj = new SQLFieldListItem($proto80);

$proto0["m_fieldlist"][]=$obj;
						$proto82=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto82["m_sql"] = "''";
$proto82["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto82["m_expr"]=$obj;
$proto82["m_alias"] = "cantidad_permisos_mes";
$obj = new SQLFieldListItem($proto82);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto84=array();
$proto84["m_link"] = "SQLL_MAIN";
			$proto85=array();
$proto85["m_strName"] = "rrhh_permisos.permisos_funcionarios";
$proto85["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto85["m_columns"] = array();
$proto85["m_columns"][] = "id";
$proto85["m_columns"][] = "id_funcionario";
$proto85["m_columns"][] = "tipo_vinculacion";
$proto85["m_columns"][] = "dependencia_id";
$proto85["m_columns"][] = "fecha_desde";
$proto85["m_columns"][] = "hora_desde";
$proto85["m_columns"][] = "fecha_hasta";
$proto85["m_columns"][] = "hora_hasta";
$proto85["m_columns"][] = "motivo_id";
$proto85["m_columns"][] = "comision_servicios";
$proto85["m_columns"][] = "comision_servicios_descripcion";
$proto85["m_columns"][] = "observacion";
$proto85["m_columns"][] = "estado";
$proto85["m_columns"][] = "fecha_actualizacion";
$proto85["m_columns"][] = "archivo_adjunto";
$proto85["m_columns"][] = "solicitado_por";
$proto85["m_columns"][] = "fecha_solicitud";
$proto85["m_columns"][] = "fecha_decision";
$proto85["m_columns"][] = "decidido_por";
$proto85["m_columns"][] = "resultado_decision";
$proto85["m_columns"][] = "horas_compensar";
$proto85["m_columns"][] = "acompensar";
$proto85["m_columns"][] = "rrhh_decidido_por";
$proto85["m_columns"][] = "rrhh_fecha_decision";
$proto85["m_columns"][] = "rrhh_resultado_decision";
$proto85["m_columns"][] = "rrhh_motivo_rechazo";
$proto85["m_columns"][] = "ocu_cod";
$proto85["m_columns"][] = "intentos_correccion";
$proto85["m_columns"][] = "vac_dias_pedidos";
$obj = new SQLTable($proto85);

$proto84["m_table"] = $obj;
$proto84["m_sql"] = "rrhh_permisos.permisos_funcionarios AS pf";
$proto84["m_alias"] = "pf";
$proto84["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto86=array();
$proto86["m_sql"] = "";
$proto86["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto86["m_column"]=$obj;
$proto86["m_contained"] = array();
$proto86["m_strCase"] = "";
$proto86["m_havingmode"] = false;
$proto86["m_inBrackets"] = false;
$proto86["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto86);

$proto84["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto84);

$proto0["m_fromlist"][]=$obj;
												$proto88=array();
$proto88["m_link"] = "SQLL_LEFTJOIN";
			$proto89=array();
$proto89["m_strName"] = "public.personales";
$proto89["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto89["m_columns"] = array();
$proto89["m_columns"][] = "per_cod";
$proto89["m_columns"][] = "categoria_cat_codigo";
$proto89["m_columns"][] = "departamentos_dep_cod";
$proto89["m_columns"][] = "dependencias_dep_cod";
$proto89["m_columns"][] = "paises_pai_cod";
$proto89["m_columns"][] = "ciudades_ciu_cod";
$proto89["m_columns"][] = "profesiones_pro_cod";
$proto89["m_columns"][] = "per_profesional";
$proto89["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto89["m_columns"][] = "per_institucion_origen";
$proto89["m_columns"][] = "cargos_car_cod";
$proto89["m_columns"][] = "per_nombre";
$proto89["m_columns"][] = "per_apellido";
$proto89["m_columns"][] = "per_ci";
$proto89["m_columns"][] = "per_sexo";
$proto89["m_columns"][] = "per_nacimiento";
$proto89["m_columns"][] = "per_est_civil";
$proto89["m_columns"][] = "per_gruposangre";
$proto89["m_columns"][] = "per_pcd";
$proto89["m_columns"][] = "per_domicilio";
$proto89["m_columns"][] = "per_barrio";
$proto89["m_columns"][] = "per_teleparticular";
$proto89["m_columns"][] = "per_telecelular";
$proto89["m_columns"][] = "per_email_part";
$proto89["m_columns"][] = "per_email_instit";
$proto89["m_columns"][] = "per_ruc";
$proto89["m_columns"][] = "per_contacto_eme";
$proto89["m_columns"][] = "per_tele_emer";
$proto89["m_columns"][] = "per_ingreso";
$proto89["m_columns"][] = "per_nombramiento";
$proto89["m_columns"][] = "per_estado";
$proto89["m_columns"][] = "per_usuario";
$proto89["m_columns"][] = "per_sede";
$obj = new SQLTable($proto89);

$proto88["m_table"] = $obj;
$proto88["m_sql"] = "LEFT JOIN \"public\".personales AS p ON pf.id_funcionario = p.per_cod";
$proto88["m_alias"] = "p";
$proto88["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto90=array();
$proto90["m_sql"] = "p.per_cod = pf.id_funcionario";
$proto90["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "p",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto90["m_column"]=$obj;
$proto90["m_contained"] = array();
$proto90["m_strCase"] = "= pf.id_funcionario";
$proto90["m_havingmode"] = false;
$proto90["m_inBrackets"] = false;
$proto90["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto90);

$proto88["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto88);

$proto0["m_fromlist"][]=$obj;
												$proto92=array();
$proto92["m_link"] = "SQLL_LEFTJOIN";
			$proto93=array();
$proto93["m_strName"] = "public.dependencias";
$proto93["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto93["m_columns"] = array();
$proto93["m_columns"][] = "dep_cod";
$proto93["m_columns"][] = "dep_descripcion_corta";
$proto93["m_columns"][] = "dep_descripcion";
$proto93["m_columns"][] = "dep_padre";
$proto93["m_columns"][] = "dep_estado";
$obj = new SQLTable($proto93);

$proto92["m_table"] = $obj;
$proto92["m_sql"] = "LEFT JOIN dependencias d ON d.dep_cod = p.dependencias_dep_cod";
$proto92["m_alias"] = "d";
$proto92["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto94=array();
$proto94["m_sql"] = "d.dep_cod = p.dependencias_dep_cod";
$proto94["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "dep_cod",
	"m_strTable" => "d",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto94["m_column"]=$obj;
$proto94["m_contained"] = array();
$proto94["m_strCase"] = "= p.dependencias_dep_cod";
$proto94["m_havingmode"] = false;
$proto94["m_inBrackets"] = false;
$proto94["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto94);

$proto92["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto92);

$proto0["m_fromlist"][]=$obj;
												$proto96=array();
$proto96["m_link"] = "SQLL_LEFTJOIN";
			$proto97=array();
$proto97["m_strName"] = "public.tipo_funcionario";
$proto97["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto97["m_columns"] = array();
$proto97["m_columns"][] = "tfun_cod";
$proto97["m_columns"][] = "tfun_descri";
$obj = new SQLTable($proto97);

$proto96["m_table"] = $obj;
$proto96["m_sql"] = "LEFT JOIN tipo_funcionario tf ON tf.tfun_cod = p.tipo_funcionario_tfun_cod";
$proto96["m_alias"] = "tf";
$proto96["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto98=array();
$proto98["m_sql"] = "tf.tfun_cod = p.tipo_funcionario_tfun_cod";
$proto98["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "tfun_cod",
	"m_strTable" => "tf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto98["m_column"]=$obj;
$proto98["m_contained"] = array();
$proto98["m_strCase"] = "= p.tipo_funcionario_tfun_cod";
$proto98["m_havingmode"] = false;
$proto98["m_inBrackets"] = false;
$proto98["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto98);

$proto96["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto96);

$proto0["m_fromlist"][]=$obj;
												$proto100=array();
$proto100["m_link"] = "SQLL_LEFTJOIN";
			$proto101=array();
$proto101["m_strName"] = "public.tipos_ocurrencias";
$proto101["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto101["m_columns"] = array();
$proto101["m_columns"][] = "tip_cod";
$proto101["m_columns"][] = "tip_descripcion";
$proto101["m_columns"][] = "tip_cantidad_maxima_mes";
$proto101["m_columns"][] = "tip_cantidad_maxima_anho";
$proto101["m_columns"][] = "tip_dias";
$proto101["m_columns"][] = "tip_codigo";
$proto101["m_columns"][] = "tip_horas_extras";
$proto101["m_columns"][] = "tip_sin_horas";
$proto101["m_columns"][] = "tip_asistencia";
$proto101["m_columns"][] = "tip_llegada_tardia";
$proto101["m_columns"][] = "tip_salida_temprana";
$proto101["m_columns"][] = "tip_asueto";
$proto101["m_columns"][] = "tip_compensacion";
$proto101["m_columns"][] = "tip_estado";
$proto101["m_columns"][] = "tip_cod_tipo_sumatoria";
$proto101["m_columns"][] = "tip_horario_compensatorio";
$proto101["m_columns"][] = "tip_presentacion_cantidad";
$proto101["m_columns"][] = "tip_presentacion_referencia";
$proto101["m_columns"][] = "tip_genero_permitido";
$obj = new SQLTable($proto101);

$proto100["m_table"] = $obj;
$proto100["m_sql"] = "LEFT JOIN tipos_ocurrencias to2 ON to2.tip_cod::varchar = pf.motivo_id";
$proto100["m_alias"] = "to2";
$proto100["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto102=array();
$proto102["m_sql"] = "to2.tip_cod::varchar = pf.motivo_id";
$proto102["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLNonParsed(array(
	"m_sql" => "to2.tip_cod::varchar"
));

$proto102["m_column"]=$obj;
$proto102["m_contained"] = array();
$proto102["m_strCase"] = "= pf.motivo_id";
$proto102["m_havingmode"] = false;
$proto102["m_inBrackets"] = false;
$proto102["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto102);

$proto100["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto100);

$proto0["m_fromlist"][]=$obj;
												$proto104=array();
$proto104["m_link"] = "SQLL_LEFTJOIN";
			$proto105=array();
$proto105["m_strName"] = "public.personales";
$proto105["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto105["m_columns"] = array();
$proto105["m_columns"][] = "per_cod";
$proto105["m_columns"][] = "categoria_cat_codigo";
$proto105["m_columns"][] = "departamentos_dep_cod";
$proto105["m_columns"][] = "dependencias_dep_cod";
$proto105["m_columns"][] = "paises_pai_cod";
$proto105["m_columns"][] = "ciudades_ciu_cod";
$proto105["m_columns"][] = "profesiones_pro_cod";
$proto105["m_columns"][] = "per_profesional";
$proto105["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto105["m_columns"][] = "per_institucion_origen";
$proto105["m_columns"][] = "cargos_car_cod";
$proto105["m_columns"][] = "per_nombre";
$proto105["m_columns"][] = "per_apellido";
$proto105["m_columns"][] = "per_ci";
$proto105["m_columns"][] = "per_sexo";
$proto105["m_columns"][] = "per_nacimiento";
$proto105["m_columns"][] = "per_est_civil";
$proto105["m_columns"][] = "per_gruposangre";
$proto105["m_columns"][] = "per_pcd";
$proto105["m_columns"][] = "per_domicilio";
$proto105["m_columns"][] = "per_barrio";
$proto105["m_columns"][] = "per_teleparticular";
$proto105["m_columns"][] = "per_telecelular";
$proto105["m_columns"][] = "per_email_part";
$proto105["m_columns"][] = "per_email_instit";
$proto105["m_columns"][] = "per_ruc";
$proto105["m_columns"][] = "per_contacto_eme";
$proto105["m_columns"][] = "per_tele_emer";
$proto105["m_columns"][] = "per_ingreso";
$proto105["m_columns"][] = "per_nombramiento";
$proto105["m_columns"][] = "per_estado";
$proto105["m_columns"][] = "per_usuario";
$proto105["m_columns"][] = "per_sede";
$obj = new SQLTable($proto105);

$proto104["m_table"] = $obj;
$proto104["m_sql"] = "LEFT JOIN \"public\".personales AS p2 ON p2.per_cod = pf.decidido_por";
$proto104["m_alias"] = "p2";
$proto104["m_srcTableName"] = "rrhh_permisos.permisos_funcionarios_vacacion";
$proto106=array();
$proto106["m_sql"] = "p2.per_cod = pf.decidido_por";
$proto106["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "p2",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto106["m_column"]=$obj;
$proto106["m_contained"] = array();
$proto106["m_strCase"] = "= pf.decidido_por";
$proto106["m_havingmode"] = false;
$proto106["m_inBrackets"] = false;
$proto106["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto106);

$proto104["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto104);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto108=array();
						$obj = new SQLField(array(
	"m_strName" => "id",
	"m_strTable" => "pf",
	"m_srcTableName" => "rrhh_permisos.permisos_funcionarios_vacacion"
));

$proto108["m_column"]=$obj;
$proto108["m_bAsc"] = 0;
$proto108["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto108);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="rrhh_permisos.permisos_funcionarios_vacacion";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_permisos_funcionarios_vacacion = createSqlQuery_permisos_funcionarios_vacacion();


	
		;

																																					

$tdatapermisos_funcionarios_vacacion[".sqlquery"] = $queryData_permisos_funcionarios_vacacion;



include_once(getabspath("include/permisos_funcionarios_vacacion_events.php"));
$tdatapermisos_funcionarios_vacacion[".hasEvents"] = true;

?>