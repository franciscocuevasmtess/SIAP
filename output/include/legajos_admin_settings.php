<?php
$tdatalegajos_admin = array();
$tdatalegajos_admin[".searchableFields"] = array();
$tdatalegajos_admin[".ShortName"] = "legajos_admin";
$tdatalegajos_admin[".OwnerID"] = "";
$tdatalegajos_admin[".OriginalTable"] = "public.legajos";


$tdatalegajos_admin[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatalegajos_admin[".originalPagesByType"] = $tdatalegajos_admin[".pagesByType"];
$tdatalegajos_admin[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatalegajos_admin[".originalPages"] = $tdatalegajos_admin[".pages"];
$tdatalegajos_admin[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatalegajos_admin[".originalDefaultPages"] = $tdatalegajos_admin[".defaultPages"];

//	field labels
$fieldLabelslegajos_admin = array();
$fieldToolTipslegajos_admin = array();
$pageTitleslegajos_admin = array();
$placeHolderslegajos_admin = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelslegajos_admin["Spanish"] = array();
	$fieldToolTipslegajos_admin["Spanish"] = array();
	$placeHolderslegajos_admin["Spanish"] = array();
	$pageTitleslegajos_admin["Spanish"] = array();
	$fieldLabelslegajos_admin["Spanish"]["leg_cod"] = "Id. Solicitud";
	$fieldToolTipslegajos_admin["Spanish"]["leg_cod"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_cod"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_cod_personal"] = "👤 Funcionario";
	$fieldToolTipslegajos_admin["Spanish"]["leg_cod_personal"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_cod_personal"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_fecha"] = "📅 Fecha de solicitud";
	$fieldToolTipslegajos_admin["Spanish"]["leg_fecha"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_fecha"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_descripcion"] = "💬 Descripción";
	$fieldToolTipslegajos_admin["Spanish"]["leg_descripcion"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_descripcion"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_cod_tipo"] = "📌 Tipo de legajo";
	$fieldToolTipslegajos_admin["Spanish"]["leg_cod_tipo"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_cod_tipo"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_usuario"] = "Usuario";
	$fieldToolTipslegajos_admin["Spanish"]["leg_usuario"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_usuario"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_fecha_creacion"] = "Fecha de Creación";
	$fieldToolTipslegajos_admin["Spanish"]["leg_fecha_creacion"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_fecha_creacion"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_usuario_modificacion"] = "👤 Responsable de aprobación RRHH";
	$fieldToolTipslegajos_admin["Spanish"]["leg_usuario_modificacion"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_usuario_modificacion"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_fecha_modificacion"] = "📅 Fecha de Aprobación RRHH";
	$fieldToolTipslegajos_admin["Spanish"]["leg_fecha_modificacion"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_fecha_modificacion"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_archivo"] = "📎 Archivo adjunto";
	$fieldToolTipslegajos_admin["Spanish"]["leg_archivo"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_archivo"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_estado"] = "🏢 Aprobación de Recursos Humanos";
	$fieldToolTipslegajos_admin["Spanish"]["leg_estado"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_estado"] = "";
	$fieldLabelslegajos_admin["Spanish"]["antiguedad_laboral"] = "⏳ Antiguedad Laboral";
	$fieldToolTipslegajos_admin["Spanish"]["antiguedad_laboral"] = "";
	$placeHolderslegajos_admin["Spanish"]["antiguedad_laboral"] = "";
	$fieldLabelslegajos_admin["Spanish"]["car_descri"] = "💼 Cargo Actual";
	$fieldToolTipslegajos_admin["Spanish"]["car_descri"] = "";
	$placeHolderslegajos_admin["Spanish"]["car_descri"] = "";
	$fieldLabelslegajos_admin["Spanish"]["sed_descripcion"] = "📍 Sede Laboral";
	$fieldToolTipslegajos_admin["Spanish"]["sed_descripcion"] = "";
	$placeHolderslegajos_admin["Spanish"]["sed_descripcion"] = "";
	$fieldLabelslegajos_admin["Spanish"]["nombre_completo"] = "👤 Funcionario";
	$fieldToolTipslegajos_admin["Spanish"]["nombre_completo"] = "";
	$placeHolderslegajos_admin["Spanish"]["nombre_completo"] = "";
	$fieldLabelslegajos_admin["Spanish"]["descripcion_dependencia"] = "🏢 Dependencia";
	$fieldToolTipslegajos_admin["Spanish"]["descripcion_dependencia"] = "";
	$placeHolderslegajos_admin["Spanish"]["descripcion_dependencia"] = "";
	$fieldLabelslegajos_admin["Spanish"]["persona_ci"] = "🆔 Nro. Documento";
	$fieldToolTipslegajos_admin["Spanish"]["persona_ci"] = "";
	$placeHolderslegajos_admin["Spanish"]["persona_ci"] = "";
	$fieldLabelslegajos_admin["Spanish"]["descripcion_tipo_funcionario"] = "🔗 Tipo de Vinculación";
	$fieldToolTipslegajos_admin["Spanish"]["descripcion_tipo_funcionario"] = "";
	$placeHolderslegajos_admin["Spanish"]["descripcion_tipo_funcionario"] = "";
	$fieldLabelslegajos_admin["Spanish"]["tip_descripcion"] = "📌 Tipo";
	$fieldToolTipslegajos_admin["Spanish"]["tip_descripcion"] = "";
	$placeHolderslegajos_admin["Spanish"]["tip_descripcion"] = "";
	$fieldLabelslegajos_admin["Spanish"]["rrhh_resultado_decision"] = "🏢 Aprobación de Recursos Humanos";
	$fieldToolTipslegajos_admin["Spanish"]["rrhh_resultado_decision"] = "";
	$placeHolderslegajos_admin["Spanish"]["rrhh_resultado_decision"] = "";
	$fieldLabelslegajos_admin["Spanish"]["rrhh_motivo_rechazo"] = "📝 Motivo del rechazo RRHH";
	$fieldToolTipslegajos_admin["Spanish"]["rrhh_motivo_rechazo"] = "";
	$placeHolderslegajos_admin["Spanish"]["rrhh_motivo_rechazo"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_observacion_admin"] = "📝 Motivo del rechazo RRHH";
	$fieldToolTipslegajos_admin["Spanish"]["leg_observacion_admin"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_observacion_admin"] = "";
	$fieldLabelslegajos_admin["Spanish"]["decidido_por_nombre_completo"] = "👤 Responsable de aprobación RRHH";
	$fieldToolTipslegajos_admin["Spanish"]["decidido_por_nombre_completo"] = "";
	$placeHolderslegajos_admin["Spanish"]["decidido_por_nombre_completo"] = "";
	$fieldLabelslegajos_admin["Spanish"]["tipo_legajo_descripcion"] = "📌 Tipo";
	$fieldToolTipslegajos_admin["Spanish"]["tipo_legajo_descripcion"] = "";
	$placeHolderslegajos_admin["Spanish"]["tipo_legajo_descripcion"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_anho_legajo"] = "📅 Año";
	$fieldToolTipslegajos_admin["Spanish"]["leg_anho_legajo"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_anho_legajo"] = "";
	$fieldLabelslegajos_admin["Spanish"]["leg_cantidad_horas_legajo"] = "🕛 Periodo de tiempo";
	$fieldToolTipslegajos_admin["Spanish"]["leg_cantidad_horas_legajo"] = "";
	$placeHolderslegajos_admin["Spanish"]["leg_cantidad_horas_legajo"] = "";
	$pageTitleslegajos_admin["Spanish"]["edit"] = "🧾 Información de la solicitud de legajo Nº: {%leg_cod}
";
	$pageTitleslegajos_admin["Spanish"]["view"] = "<h3>📄 FICHA INSTITUCIONAL DE LEGAJO,  Nº {%leg_cod}</h3><br><hr>";
	if (count($fieldToolTipslegajos_admin["Spanish"]))
		$tdatalegajos_admin[".isUseToolTips"] = true;
}


	$tdatalegajos_admin[".NCSearch"] = true;



$tdatalegajos_admin[".shortTableName"] = "legajos_admin";
$tdatalegajos_admin[".nSecOptions"] = 0;

$tdatalegajos_admin[".mainTableOwnerID"] = "";
$tdatalegajos_admin[".entityType"] = 1;
$tdatalegajos_admin[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatalegajos_admin[".strOriginalTableName"] = "public.legajos";

	



$tdatalegajos_admin[".showAddInPopup"] = false;

$tdatalegajos_admin[".showEditInPopup"] = false;

$tdatalegajos_admin[".showViewInPopup"] = false;

$tdatalegajos_admin[".listAjax"] = false;
//	temporary
//$tdatalegajos_admin[".listAjax"] = false;

	$tdatalegajos_admin[".audit"] = true;

	$tdatalegajos_admin[".locking"] = false;


$pages = $tdatalegajos_admin[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatalegajos_admin[".edit"] = true;
	$tdatalegajos_admin[".afterEditAction"] = 0;
	$tdatalegajos_admin[".closePopupAfterEdit"] = 1;
	$tdatalegajos_admin[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatalegajos_admin[".add"] = true;
$tdatalegajos_admin[".afterAddAction"] = 0;
$tdatalegajos_admin[".closePopupAfterAdd"] = 1;
$tdatalegajos_admin[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatalegajos_admin[".list"] = true;
}



$tdatalegajos_admin[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatalegajos_admin[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatalegajos_admin[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatalegajos_admin[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatalegajos_admin[".printFriendly"] = true;
}



$tdatalegajos_admin[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatalegajos_admin[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatalegajos_admin[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatalegajos_admin[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdatalegajos_admin[".ajaxCodeSnippetAdded"] = false;

$tdatalegajos_admin[".buttonsAdded"] = false;

$tdatalegajos_admin[".addPageEvents"] = true;

// use timepicker for search panel
$tdatalegajos_admin[".isUseTimeForSearch"] = false;


$tdatalegajos_admin[".badgeColor"] = "DAA520";


$tdatalegajos_admin[".allSearchFields"] = array();
$tdatalegajos_admin[".filterFields"] = array();
$tdatalegajos_admin[".requiredSearchFields"] = array();

$tdatalegajos_admin[".googleLikeFields"] = array();
$tdatalegajos_admin[".googleLikeFields"][] = "leg_cod";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_cod_personal";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_fecha";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_descripcion";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_cod_tipo";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_usuario";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_fecha_creacion";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_usuario_modificacion";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_fecha_modificacion";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_archivo";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_estado";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_observacion_admin";
$tdatalegajos_admin[".googleLikeFields"][] = "antiguedad_laboral";
$tdatalegajos_admin[".googleLikeFields"][] = "car_descri";
$tdatalegajos_admin[".googleLikeFields"][] = "sed_descripcion";
$tdatalegajos_admin[".googleLikeFields"][] = "nombre_completo";
$tdatalegajos_admin[".googleLikeFields"][] = "descripcion_dependencia";
$tdatalegajos_admin[".googleLikeFields"][] = "persona_ci";
$tdatalegajos_admin[".googleLikeFields"][] = "descripcion_tipo_funcionario";
$tdatalegajos_admin[".googleLikeFields"][] = "tip_descripcion";
$tdatalegajos_admin[".googleLikeFields"][] = "rrhh_resultado_decision";
$tdatalegajos_admin[".googleLikeFields"][] = "rrhh_motivo_rechazo";
$tdatalegajos_admin[".googleLikeFields"][] = "decidido_por_nombre_completo";
$tdatalegajos_admin[".googleLikeFields"][] = "tipo_legajo_descripcion";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_anho_legajo";
$tdatalegajos_admin[".googleLikeFields"][] = "leg_cantidad_horas_legajo";



$tdatalegajos_admin[".tableType"] = "list";

$tdatalegajos_admin[".printerPageOrientation"] = 0;
$tdatalegajos_admin[".nPrinterPageScale"] = 100;

$tdatalegajos_admin[".nPrinterSplitRecords"] = 40;

$tdatalegajos_admin[".geocodingEnabled"] = false;










$tdatalegajos_admin[".pageSize"] = 20;

$tdatalegajos_admin[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY l.leg_cod DESC";
$tdatalegajos_admin[".strOrderBy"] = $tstrOrderBy;

$tdatalegajos_admin[".orderindexes"] = array();
			$tdatalegajos_admin[".orderindexes"][] = array(1, (0 ? "ASC" : "DESC"), "l.leg_cod");


$tdatalegajos_admin[".sqlHead"] = "SELECT l.leg_cod,  	l.leg_cod_personal,  	l.leg_fecha,  	l.leg_descripcion,  	l.leg_cod_tipo,  	l.leg_usuario,  	l.leg_fecha_creacion,  	l.leg_usuario_modificacion,  	l.leg_fecha_modificacion,  	l.leg_archivo,  	l.leg_estado,  	l.leg_observacion_admin,  	'' AS antiguedad_laboral,  	'' AS car_descri,  	'' AS sed_descripcion,  	'' AS nombre_completo,  	'' AS descripcion_dependencia,  	'' AS persona_ci,  	'' AS descripcion_tipo_funcionario,  	'' AS tip_descripcion,  	'' AS rrhh_resultado_decision,  	'' AS rrhh_motivo_rechazo,  	p2.per_nombre || ' ' || p2.per_apellido AS decidido_por_nombre_completo,  	tl.tip_descripcion AS tipo_legajo_descripcion,  	l.leg_anho_legajo,  	l.leg_cantidad_horas_legajo";
$tdatalegajos_admin[".sqlFrom"] = "FROM \"public\".legajos l  	LEFT JOIN \"public\".personales p2 ON l.leg_usuario_modificacion = p2.per_ci and p2.per_estado = 1  	LEFT JOIN \"public\".tipos_legajos tl ON L.leg_cod_tipo = tl.tip_cod";
$tdatalegajos_admin[".sqlWhereExpr"] = "";
$tdatalegajos_admin[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatalegajos_admin[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatalegajos_admin[".arrGroupsPerPage"] = $arrGPP;

$tdatalegajos_admin[".highlightSearchResults"] = true;

$tableKeyslegajos_admin = array();
$tableKeyslegajos_admin[] = "leg_cod";
$tdatalegajos_admin[".Keys"] = $tableKeyslegajos_admin;


$tdatalegajos_admin[".hideMobileList"] = array();




//	leg_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "leg_cod";
	$fdata["GoodName"] = "leg_cod";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "leg_cod";

		$fdata["sourceSingle"] = "leg_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_cod";

	
	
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


	$tdatalegajos_admin["leg_cod"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_cod";
//	leg_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "leg_cod_personal";
	$fdata["GoodName"] = "leg_cod_personal";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "leg_cod_personal";

		$fdata["sourceSingle"] = "leg_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_cod_personal";

	
	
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
	$edata["LookupTable"] = "personales_lista";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "full_details";

	

	
	$edata["LookupOrderBy"] = "per_cod";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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


	$tdatalegajos_admin["leg_cod_personal"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_cod_personal";
//	leg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "leg_fecha";
	$fdata["GoodName"] = "leg_fecha";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_fecha");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "leg_fecha";

		$fdata["sourceSingle"] = "leg_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_fecha";

	
	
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


	$tdatalegajos_admin["leg_fecha"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_fecha";
//	leg_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "leg_descripcion";
	$fdata["GoodName"] = "leg_descripcion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_descripcion";

		$fdata["sourceSingle"] = "leg_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_descripcion";

	
	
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


	$tdatalegajos_admin["leg_descripcion"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_descripcion";
//	leg_cod_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "leg_cod_tipo";
	$fdata["GoodName"] = "leg_cod_tipo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_cod_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "leg_cod_tipo";

		$fdata["sourceSingle"] = "leg_cod_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_cod_tipo";

	
	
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


	$tdatalegajos_admin["leg_cod_tipo"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_cod_tipo";
//	leg_usuario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "leg_usuario";
	$fdata["GoodName"] = "leg_usuario";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_usuario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_usuario";

		$fdata["sourceSingle"] = "leg_usuario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_usuario";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdatalegajos_admin["leg_usuario"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_usuario";
//	leg_fecha_creacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "leg_fecha_creacion";
	$fdata["GoodName"] = "leg_fecha_creacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_fecha_creacion");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "leg_fecha_creacion";

		$fdata["sourceSingle"] = "leg_fecha_creacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_fecha_creacion";

	
	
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


	$tdatalegajos_admin["leg_fecha_creacion"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_fecha_creacion";
//	leg_usuario_modificacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "leg_usuario_modificacion";
	$fdata["GoodName"] = "leg_usuario_modificacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_usuario_modificacion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_usuario_modificacion";

		$fdata["sourceSingle"] = "leg_usuario_modificacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_usuario_modificacion";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdatalegajos_admin["leg_usuario_modificacion"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_usuario_modificacion";
//	leg_fecha_modificacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "leg_fecha_modificacion";
	$fdata["GoodName"] = "leg_fecha_modificacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_fecha_modificacion");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "leg_fecha_modificacion";

		$fdata["sourceSingle"] = "leg_fecha_modificacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_fecha_modificacion";

	
	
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


	$tdatalegajos_admin["leg_fecha_modificacion"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_fecha_modificacion";
//	leg_archivo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "leg_archivo";
	$fdata["GoodName"] = "leg_archivo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_archivo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_archivo";

		$fdata["sourceSingle"] = "leg_archivo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_archivo";

	
	
		$fdata["UploadCodeExpression"] = true;

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Document Download");

	
	
	
								$vdata["ShowIcon"] = true;
				
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Document upload");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypes"] = array();
			$edata["acceptFileTypes"][] = strtoupper("doc");
						$edata["acceptFileTypesHtml"] = ".doc";
			$edata["acceptFileTypes"][] = strtoupper("docx");
						$edata["acceptFileTypesHtml"] .= ",.docx";
			$edata["acceptFileTypes"][] = strtoupper("gif");
						$edata["acceptFileTypesHtml"] .= ",.gif";
			$edata["acceptFileTypes"][] = strtoupper("jpeg");
						$edata["acceptFileTypesHtml"] .= ",.jpeg";
			$edata["acceptFileTypes"][] = strtoupper("jpg");
						$edata["acceptFileTypesHtml"] .= ",.jpg";
			$edata["acceptFileTypes"][] = strtoupper("pdf");
						$edata["acceptFileTypesHtml"] .= ",.pdf";
			$edata["acceptFileTypes"][] = strtoupper("png");
						$edata["acceptFileTypesHtml"] .= ",.png";
			$edata["acceptFileTypes"][] = strtoupper("rtf");
						$edata["acceptFileTypesHtml"] .= ",.rtf";
			$edata["acceptFileTypes"][] = strtoupper("txt");
						$edata["acceptFileTypesHtml"] .= ",.txt";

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


	$tdatalegajos_admin["leg_archivo"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_archivo";
//	leg_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "leg_estado";
	$fdata["GoodName"] = "leg_estado";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_estado");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_estado";

		$fdata["sourceSingle"] = "leg_estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_estado";

	
	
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


	$tdatalegajos_admin["leg_estado"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_estado";
//	leg_observacion_admin
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "leg_observacion_admin";
	$fdata["GoodName"] = "leg_observacion_admin";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_observacion_admin");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_observacion_admin";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_observacion_admin";

	
	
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


	$tdatalegajos_admin["leg_observacion_admin"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_observacion_admin";
//	antiguedad_laboral
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "antiguedad_laboral";
	$fdata["GoodName"] = "antiguedad_laboral";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","antiguedad_laboral");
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


	$tdatalegajos_admin["antiguedad_laboral"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "antiguedad_laboral";
//	car_descri
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "car_descri";
	$fdata["GoodName"] = "car_descri";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","car_descri");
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


	$tdatalegajos_admin["car_descri"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "car_descri";
//	sed_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "sed_descripcion";
	$fdata["GoodName"] = "sed_descripcion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","sed_descripcion");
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


	$tdatalegajos_admin["sed_descripcion"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "sed_descripcion";
//	nombre_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "nombre_completo";
	$fdata["GoodName"] = "nombre_completo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","nombre_completo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "nombre_completo";

	
	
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


	$tdatalegajos_admin["nombre_completo"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "nombre_completo";
//	descripcion_dependencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "descripcion_dependencia";
	$fdata["GoodName"] = "descripcion_dependencia";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","descripcion_dependencia");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "descripcion_dependencia";

	
	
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


	$tdatalegajos_admin["descripcion_dependencia"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "descripcion_dependencia";
//	persona_ci
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "persona_ci";
	$fdata["GoodName"] = "persona_ci";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","persona_ci");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "persona_ci";

	
	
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


	$tdatalegajos_admin["persona_ci"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "persona_ci";
//	descripcion_tipo_funcionario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "descripcion_tipo_funcionario";
	$fdata["GoodName"] = "descripcion_tipo_funcionario";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","descripcion_tipo_funcionario");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "descripcion_tipo_funcionario";

	
	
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


	$tdatalegajos_admin["descripcion_tipo_funcionario"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "descripcion_tipo_funcionario";
//	tip_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "tip_descripcion";
	$fdata["GoodName"] = "tip_descripcion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","tip_descripcion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "tip_descripcion";

	
	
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


	$tdatalegajos_admin["tip_descripcion"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "tip_descripcion";
//	rrhh_resultado_decision
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "rrhh_resultado_decision";
	$fdata["GoodName"] = "rrhh_resultado_decision";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","rrhh_resultado_decision");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "rrhh_resultado_decision";

	
	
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


	$tdatalegajos_admin["rrhh_resultado_decision"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "rrhh_resultado_decision";
//	rrhh_motivo_rechazo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "rrhh_motivo_rechazo";
	$fdata["GoodName"] = "rrhh_motivo_rechazo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","rrhh_motivo_rechazo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "rrhh_motivo_rechazo";

	
	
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

	$edata = array("EditFormat" => "Text area");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdatalegajos_admin["rrhh_motivo_rechazo"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "rrhh_motivo_rechazo";
//	decidido_por_nombre_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "decidido_por_nombre_completo";
	$fdata["GoodName"] = "decidido_por_nombre_completo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","decidido_por_nombre_completo");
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

	$edata = array("EditFormat" => "Text area");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdatalegajos_admin["decidido_por_nombre_completo"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "decidido_por_nombre_completo";
//	tipo_legajo_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "tipo_legajo_descripcion";
	$fdata["GoodName"] = "tipo_legajo_descripcion";
	$fdata["ownerTable"] = "public.tipos_legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","tipo_legajo_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_descripcion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tl.tip_descripcion";

	
	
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


	$tdatalegajos_admin["tipo_legajo_descripcion"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "tipo_legajo_descripcion";
//	leg_anho_legajo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "leg_anho_legajo";
	$fdata["GoodName"] = "leg_anho_legajo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_anho_legajo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_anho_legajo";

		$fdata["sourceSingle"] = "leg_anho_legajo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_anho_legajo";

	
	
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


	$tdatalegajos_admin["leg_anho_legajo"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_anho_legajo";
//	leg_cantidad_horas_legajo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "leg_cantidad_horas_legajo";
	$fdata["GoodName"] = "leg_cantidad_horas_legajo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_admin","leg_cantidad_horas_legajo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_cantidad_horas_legajo";

		$fdata["sourceSingle"] = "leg_cantidad_horas_legajo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_cantidad_horas_legajo";

	
	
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


	$tdatalegajos_admin["leg_cantidad_horas_legajo"] = $fdata;
		$tdatalegajos_admin[".searchableFields"][] = "leg_cantidad_horas_legajo";


$tables_data["public.legajos_admin"]=&$tdatalegajos_admin;
$field_labels["public_legajos_admin"] = &$fieldLabelslegajos_admin;
$fieldToolTips["public_legajos_admin"] = &$fieldToolTipslegajos_admin;
$placeHolders["public_legajos_admin"] = &$placeHolderslegajos_admin;
$page_titles["public_legajos_admin"] = &$pageTitleslegajos_admin;


changeTextControlsToDate( "public.legajos_admin" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.legajos_admin"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.legajos_admin"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.legajos_admin"][0] = $masterParams;
				$masterTablesData["public.legajos_admin"][0]["masterKeys"] = array();
	$masterTablesData["public.legajos_admin"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.legajos_admin"][0]["detailKeys"] = array();
	$masterTablesData["public.legajos_admin"][0]["detailKeys"][]="leg_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.tipos_legajos";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.tipos_legajos";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "tipos_legajos";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.legajos_admin"][1] = $masterParams;
				$masterTablesData["public.legajos_admin"][1]["masterKeys"] = array();
	$masterTablesData["public.legajos_admin"][1]["masterKeys"][]="tip_cod";
				$masterTablesData["public.legajos_admin"][1]["detailKeys"] = array();
	$masterTablesData["public.legajos_admin"][1]["detailKeys"][]="leg_cod_tipo";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_legajos_admin()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "l.leg_cod,  	l.leg_cod_personal,  	l.leg_fecha,  	l.leg_descripcion,  	l.leg_cod_tipo,  	l.leg_usuario,  	l.leg_fecha_creacion,  	l.leg_usuario_modificacion,  	l.leg_fecha_modificacion,  	l.leg_archivo,  	l.leg_estado,  	l.leg_observacion_admin,  	'' AS antiguedad_laboral,  	'' AS car_descri,  	'' AS sed_descripcion,  	'' AS nombre_completo,  	'' AS descripcion_dependencia,  	'' AS persona_ci,  	'' AS descripcion_tipo_funcionario,  	'' AS tip_descripcion,  	'' AS rrhh_resultado_decision,  	'' AS rrhh_motivo_rechazo,  	p2.per_nombre || ' ' || p2.per_apellido AS decidido_por_nombre_completo,  	tl.tip_descripcion AS tipo_legajo_descripcion,  	l.leg_anho_legajo,  	l.leg_cantidad_horas_legajo";
$proto0["m_strFrom"] = "FROM \"public\".legajos l  	LEFT JOIN \"public\".personales p2 ON l.leg_usuario_modificacion = p2.per_ci and p2.per_estado = 1  	LEFT JOIN \"public\".tipos_legajos tl ON L.leg_cod_tipo = tl.tip_cod";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "ORDER BY l.leg_cod DESC";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "";
$proto2["m_havingmode"] = false;
$proto2["m_inBrackets"] = false;
$proto2["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto2);

$proto0["m_where"] = $obj;
$proto4=array();
$proto4["m_sql"] = "";
$proto4["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto4["m_column"]=$obj;
$proto4["m_contained"] = array();
$proto4["m_strCase"] = "";
$proto4["m_havingmode"] = false;
$proto4["m_inBrackets"] = false;
$proto4["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto4);

$proto0["m_having"] = $obj;
$proto0["m_fieldlist"] = array();
						$proto6=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cod",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto6["m_sql"] = "l.leg_cod";
$proto6["m_srcTableName"] = "public.legajos_admin";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cod_personal",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto8["m_sql"] = "l.leg_cod_personal";
$proto8["m_srcTableName"] = "public.legajos_admin";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_fecha",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto10["m_sql"] = "l.leg_fecha";
$proto10["m_srcTableName"] = "public.legajos_admin";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_descripcion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto12["m_sql"] = "l.leg_descripcion";
$proto12["m_srcTableName"] = "public.legajos_admin";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cod_tipo",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto14["m_sql"] = "l.leg_cod_tipo";
$proto14["m_srcTableName"] = "public.legajos_admin";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_usuario",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto16["m_sql"] = "l.leg_usuario";
$proto16["m_srcTableName"] = "public.legajos_admin";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_fecha_creacion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto18["m_sql"] = "l.leg_fecha_creacion";
$proto18["m_srcTableName"] = "public.legajos_admin";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_usuario_modificacion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto20["m_sql"] = "l.leg_usuario_modificacion";
$proto20["m_srcTableName"] = "public.legajos_admin";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_fecha_modificacion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto22["m_sql"] = "l.leg_fecha_modificacion";
$proto22["m_srcTableName"] = "public.legajos_admin";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_archivo",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto24["m_sql"] = "l.leg_archivo";
$proto24["m_srcTableName"] = "public.legajos_admin";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_estado",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto26["m_sql"] = "l.leg_estado";
$proto26["m_srcTableName"] = "public.legajos_admin";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_observacion_admin",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto28["m_sql"] = "l.leg_observacion_admin";
$proto28["m_srcTableName"] = "public.legajos_admin";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto30["m_sql"] = "''";
$proto30["m_srcTableName"] = "public.legajos_admin";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "antiguedad_laboral";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto32["m_sql"] = "''";
$proto32["m_srcTableName"] = "public.legajos_admin";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "car_descri";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto34["m_sql"] = "''";
$proto34["m_srcTableName"] = "public.legajos_admin";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "sed_descripcion";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto36["m_sql"] = "''";
$proto36["m_srcTableName"] = "public.legajos_admin";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "nombre_completo";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto38["m_sql"] = "''";
$proto38["m_srcTableName"] = "public.legajos_admin";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "descripcion_dependencia";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto40["m_sql"] = "''";
$proto40["m_srcTableName"] = "public.legajos_admin";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "persona_ci";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto42["m_sql"] = "''";
$proto42["m_srcTableName"] = "public.legajos_admin";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "descripcion_tipo_funcionario";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto44["m_sql"] = "''";
$proto44["m_srcTableName"] = "public.legajos_admin";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "tip_descripcion";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto46["m_sql"] = "''";
$proto46["m_srcTableName"] = "public.legajos_admin";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "rrhh_resultado_decision";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto48["m_sql"] = "''";
$proto48["m_srcTableName"] = "public.legajos_admin";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "rrhh_motivo_rechazo";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "p2.per_nombre || ' ' || p2.per_apellido"
));

$proto50["m_sql"] = "p2.per_nombre || ' ' || p2.per_apellido";
$proto50["m_srcTableName"] = "public.legajos_admin";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "decidido_por_nombre_completo";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_descripcion",
	"m_strTable" => "tl",
	"m_srcTableName" => "public.legajos_admin"
));

$proto52["m_sql"] = "tl.tip_descripcion";
$proto52["m_srcTableName"] = "public.legajos_admin";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "tipo_legajo_descripcion";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_anho_legajo",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto54["m_sql"] = "l.leg_anho_legajo";
$proto54["m_srcTableName"] = "public.legajos_admin";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cantidad_horas_legajo",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto56["m_sql"] = "l.leg_cantidad_horas_legajo";
$proto56["m_srcTableName"] = "public.legajos_admin";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto58=array();
$proto58["m_link"] = "SQLL_MAIN";
			$proto59=array();
$proto59["m_strName"] = "public.legajos";
$proto59["m_srcTableName"] = "public.legajos_admin";
$proto59["m_columns"] = array();
$proto59["m_columns"][] = "leg_cod";
$proto59["m_columns"][] = "leg_cod_personal";
$proto59["m_columns"][] = "leg_fecha";
$proto59["m_columns"][] = "leg_descripcion";
$proto59["m_columns"][] = "leg_cod_tipo";
$proto59["m_columns"][] = "leg_usuario";
$proto59["m_columns"][] = "leg_fecha_creacion";
$proto59["m_columns"][] = "leg_usuario_modificacion";
$proto59["m_columns"][] = "leg_fecha_modificacion";
$proto59["m_columns"][] = "leg_archivo";
$proto59["m_columns"][] = "leg_estado";
$proto59["m_columns"][] = "leg_observacion_admin";
$proto59["m_columns"][] = "leg_anho_legajo";
$proto59["m_columns"][] = "leg_cantidad_horas_legajo";
$proto59["m_columns"][] = "leg_hora_creacion";
$proto59["m_columns"][] = "leg_hora_modificacion";
$proto59["m_columns"][] = "origen";
$obj = new SQLTable($proto59);

$proto58["m_table"] = $obj;
$proto58["m_sql"] = "\"public\".legajos l";
$proto58["m_alias"] = "l";
$proto58["m_srcTableName"] = "public.legajos_admin";
$proto60=array();
$proto60["m_sql"] = "";
$proto60["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto60["m_column"]=$obj;
$proto60["m_contained"] = array();
$proto60["m_strCase"] = "";
$proto60["m_havingmode"] = false;
$proto60["m_inBrackets"] = false;
$proto60["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto60);

$proto58["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto58);

$proto0["m_fromlist"][]=$obj;
												$proto62=array();
$proto62["m_link"] = "SQLL_LEFTJOIN";
			$proto63=array();
$proto63["m_strName"] = "public.personales";
$proto63["m_srcTableName"] = "public.legajos_admin";
$proto63["m_columns"] = array();
$proto63["m_columns"][] = "per_cod";
$proto63["m_columns"][] = "categoria_cat_codigo";
$proto63["m_columns"][] = "departamentos_dep_cod";
$proto63["m_columns"][] = "dependencias_dep_cod";
$proto63["m_columns"][] = "paises_pai_cod";
$proto63["m_columns"][] = "ciudades_ciu_cod";
$proto63["m_columns"][] = "profesiones_pro_cod";
$proto63["m_columns"][] = "per_profesional";
$proto63["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto63["m_columns"][] = "per_institucion_origen";
$proto63["m_columns"][] = "cargos_car_cod";
$proto63["m_columns"][] = "per_nombre";
$proto63["m_columns"][] = "per_apellido";
$proto63["m_columns"][] = "per_ci";
$proto63["m_columns"][] = "per_sexo";
$proto63["m_columns"][] = "per_nacimiento";
$proto63["m_columns"][] = "per_est_civil";
$proto63["m_columns"][] = "per_gruposangre";
$proto63["m_columns"][] = "per_pcd";
$proto63["m_columns"][] = "per_domicilio";
$proto63["m_columns"][] = "per_barrio";
$proto63["m_columns"][] = "per_teleparticular";
$proto63["m_columns"][] = "per_telecelular";
$proto63["m_columns"][] = "per_email_part";
$proto63["m_columns"][] = "per_email_instit";
$proto63["m_columns"][] = "per_ruc";
$proto63["m_columns"][] = "per_contacto_eme";
$proto63["m_columns"][] = "per_tele_emer";
$proto63["m_columns"][] = "per_ingreso";
$proto63["m_columns"][] = "per_nombramiento";
$proto63["m_columns"][] = "per_estado";
$proto63["m_columns"][] = "per_usuario";
$proto63["m_columns"][] = "per_sede";
$obj = new SQLTable($proto63);

$proto62["m_table"] = $obj;
$proto62["m_sql"] = "LEFT JOIN \"public\".personales p2 ON l.leg_usuario_modificacion = p2.per_ci and p2.per_estado = 1";
$proto62["m_alias"] = "p2";
$proto62["m_srcTableName"] = "public.legajos_admin";
$proto64=array();
$proto64["m_sql"] = "l.leg_usuario_modificacion = p2.per_ci and p2.per_estado = 1";
$proto64["m_uniontype"] = "SQLL_AND";
	$obj = new SQLNonParsed(array(
	"m_sql" => "l.leg_usuario_modificacion = p2.per_ci and p2.per_estado = 1"
));

$proto64["m_column"]=$obj;
$proto64["m_contained"] = array();
						$proto66=array();
$proto66["m_sql"] = "l.leg_usuario_modificacion = p2.per_ci";
$proto66["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "leg_usuario_modificacion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto66["m_column"]=$obj;
$proto66["m_contained"] = array();
$proto66["m_strCase"] = "= p2.per_ci";
$proto66["m_havingmode"] = false;
$proto66["m_inBrackets"] = false;
$proto66["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto66);

			$proto64["m_contained"][]=$obj;
						$proto68=array();
$proto68["m_sql"] = "p2.per_estado = 1";
$proto68["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "p2",
	"m_srcTableName" => "public.legajos_admin"
));

$proto68["m_column"]=$obj;
$proto68["m_contained"] = array();
$proto68["m_strCase"] = "= 1";
$proto68["m_havingmode"] = false;
$proto68["m_inBrackets"] = false;
$proto68["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto68);

			$proto64["m_contained"][]=$obj;
$proto64["m_strCase"] = "";
$proto64["m_havingmode"] = false;
$proto64["m_inBrackets"] = false;
$proto64["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto64);

$proto62["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto62);

$proto0["m_fromlist"][]=$obj;
												$proto70=array();
$proto70["m_link"] = "SQLL_LEFTJOIN";
			$proto71=array();
$proto71["m_strName"] = "public.tipos_legajos";
$proto71["m_srcTableName"] = "public.legajos_admin";
$proto71["m_columns"] = array();
$proto71["m_columns"][] = "tip_cod";
$proto71["m_columns"][] = "tip_descripcion";
$proto71["m_columns"][] = "tip_eliminable";
$proto71["m_columns"][] = "tip_tiempo_eliminable";
$obj = new SQLTable($proto71);

$proto70["m_table"] = $obj;
$proto70["m_sql"] = "LEFT JOIN \"public\".tipos_legajos tl ON L.leg_cod_tipo = tl.tip_cod";
$proto70["m_alias"] = "tl";
$proto70["m_srcTableName"] = "public.legajos_admin";
$proto72=array();
$proto72["m_sql"] = "tl.tip_cod = l.leg_cod_tipo";
$proto72["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "tip_cod",
	"m_strTable" => "tl",
	"m_srcTableName" => "public.legajos_admin"
));

$proto72["m_column"]=$obj;
$proto72["m_contained"] = array();
$proto72["m_strCase"] = "= l.leg_cod_tipo";
$proto72["m_havingmode"] = false;
$proto72["m_inBrackets"] = false;
$proto72["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto72);

$proto70["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto70);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto74=array();
						$obj = new SQLField(array(
	"m_strName" => "leg_cod",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_admin"
));

$proto74["m_column"]=$obj;
$proto74["m_bAsc"] = 0;
$proto74["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto74);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="public.legajos_admin";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_legajos_admin = createSqlQuery_legajos_admin();


	
		;

																										

$tdatalegajos_admin[".sqlquery"] = $queryData_legajos_admin;



include_once(getabspath("include/legajos_admin_events.php"));
$tdatalegajos_admin[".hasEvents"] = true;

?>