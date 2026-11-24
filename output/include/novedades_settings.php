<?php
$tdatanovedades = array();
$tdatanovedades[".searchableFields"] = array();
$tdatanovedades[".ShortName"] = "novedades";
$tdatanovedades[".OwnerID"] = "";
$tdatanovedades[".OriginalTable"] = "public.novedades";


$tdatanovedades[".pagesByType"] = my_json_decode( "{\"search\":[\"search\"]}" );
$tdatanovedades[".originalPagesByType"] = $tdatanovedades[".pagesByType"];
$tdatanovedades[".pages"] = types2pages( my_json_decode( "{\"search\":[\"search\"]}" ) );
$tdatanovedades[".originalPages"] = $tdatanovedades[".pages"];
$tdatanovedades[".defaultPages"] = my_json_decode( "{\"search\":\"search\"}" );
$tdatanovedades[".originalDefaultPages"] = $tdatanovedades[".defaultPages"];

//	field labels
$fieldLabelsnovedades = array();
$fieldToolTipsnovedades = array();
$pageTitlesnovedades = array();
$placeHoldersnovedades = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsnovedades["Spanish"] = array();
	$fieldToolTipsnovedades["Spanish"] = array();
	$placeHoldersnovedades["Spanish"] = array();
	$pageTitlesnovedades["Spanish"] = array();
	$fieldLabelsnovedades["Spanish"]["ocu_cod"] = "Ocu Cod";
	$fieldToolTipsnovedades["Spanish"]["ocu_cod"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_cod"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_cod_persona"] = "Ocu Cod Persona";
	$fieldToolTipsnovedades["Spanish"]["ocu_cod_persona"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_cod_persona"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_fecha_desde"] = "Ocu Fecha Desde";
	$fieldToolTipsnovedades["Spanish"]["ocu_fecha_desde"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_fecha_desde"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_fecha_hasta"] = "Ocu Fecha Hasta";
	$fieldToolTipsnovedades["Spanish"]["ocu_fecha_hasta"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_fecha_hasta"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_hora_desde"] = "Ocu Hora Desde";
	$fieldToolTipsnovedades["Spanish"]["ocu_hora_desde"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_hora_desde"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_hora_hasta"] = "Ocu Hora Hasta";
	$fieldToolTipsnovedades["Spanish"]["ocu_hora_hasta"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_hora_hasta"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_descripcion"] = "Ocu Descripcion";
	$fieldToolTipsnovedades["Spanish"]["ocu_descripcion"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_descripcion"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_tipo"] = "Ocu Tipo";
	$fieldToolTipsnovedades["Spanish"]["ocu_tipo"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_tipo"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_cantidad_periodo"] = "Ocu Cantidad Periodo";
	$fieldToolTipsnovedades["Spanish"]["ocu_cantidad_periodo"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_cantidad_periodo"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_periodo"] = "Ocu Periodo";
	$fieldToolTipsnovedades["Spanish"]["ocu_periodo"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_periodo"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_tipo_grupo"] = "Ocu Tipo Grupo";
	$fieldToolTipsnovedades["Spanish"]["ocu_tipo_grupo"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_tipo_grupo"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_cod_referencia"] = "Ocu Cod Referencia";
	$fieldToolTipsnovedades["Spanish"]["ocu_cod_referencia"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_cod_referencia"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_sin_horas_extras"] = "Ocu Sin Horas Extras";
	$fieldToolTipsnovedades["Spanish"]["ocu_sin_horas_extras"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_sin_horas_extras"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_asueto"] = "Ocu Asueto";
	$fieldToolTipsnovedades["Spanish"]["ocu_asueto"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_asueto"] = "";
	$fieldLabelsnovedades["Spanish"]["ocu_dias_gastados"] = "Ocu Dias Gastados";
	$fieldToolTipsnovedades["Spanish"]["ocu_dias_gastados"] = "";
	$placeHoldersnovedades["Spanish"]["ocu_dias_gastados"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_cod"] = "Tip Cod";
	$fieldToolTipsnovedades["Spanish"]["tip_cod"] = "";
	$placeHoldersnovedades["Spanish"]["tip_cod"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_descripcion"] = "Tip Descripcion";
	$fieldToolTipsnovedades["Spanish"]["tip_descripcion"] = "";
	$placeHoldersnovedades["Spanish"]["tip_descripcion"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_cantidad_maxima_mes"] = "Tip Cantidad Maxima Mes";
	$fieldToolTipsnovedades["Spanish"]["tip_cantidad_maxima_mes"] = "";
	$placeHoldersnovedades["Spanish"]["tip_cantidad_maxima_mes"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_cantidad_maxima_anho"] = "Tip Cantidad Maxima Anho";
	$fieldToolTipsnovedades["Spanish"]["tip_cantidad_maxima_anho"] = "";
	$placeHoldersnovedades["Spanish"]["tip_cantidad_maxima_anho"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_dias"] = "Tip Dias";
	$fieldToolTipsnovedades["Spanish"]["tip_dias"] = "";
	$placeHoldersnovedades["Spanish"]["tip_dias"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_codigo"] = "Tip Codigo";
	$fieldToolTipsnovedades["Spanish"]["tip_codigo"] = "";
	$placeHoldersnovedades["Spanish"]["tip_codigo"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_horas_extras"] = "Tip Horas Extras";
	$fieldToolTipsnovedades["Spanish"]["tip_horas_extras"] = "";
	$placeHoldersnovedades["Spanish"]["tip_horas_extras"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_sin_horas"] = "Tip Sin Horas";
	$fieldToolTipsnovedades["Spanish"]["tip_sin_horas"] = "";
	$placeHoldersnovedades["Spanish"]["tip_sin_horas"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_asistencia"] = "Tip Asistencia";
	$fieldToolTipsnovedades["Spanish"]["tip_asistencia"] = "";
	$placeHoldersnovedades["Spanish"]["tip_asistencia"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_llegada_tardia"] = "Tip Llegada Tardia";
	$fieldToolTipsnovedades["Spanish"]["tip_llegada_tardia"] = "";
	$placeHoldersnovedades["Spanish"]["tip_llegada_tardia"] = "";
	$fieldLabelsnovedades["Spanish"]["tip_asueto"] = "Tip Asueto";
	$fieldToolTipsnovedades["Spanish"]["tip_asueto"] = "";
	$placeHoldersnovedades["Spanish"]["tip_asueto"] = "";
	if (count($fieldToolTipsnovedades["Spanish"]))
		$tdatanovedades[".isUseToolTips"] = true;
}


	$tdatanovedades[".NCSearch"] = true;



$tdatanovedades[".shortTableName"] = "novedades";
$tdatanovedades[".nSecOptions"] = 0;

$tdatanovedades[".mainTableOwnerID"] = "";
$tdatanovedades[".entityType"] = 0;
$tdatanovedades[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatanovedades[".strOriginalTableName"] = "public.novedades";

	



$tdatanovedades[".showAddInPopup"] = false;

$tdatanovedades[".showEditInPopup"] = false;

$tdatanovedades[".showViewInPopup"] = false;

$tdatanovedades[".listAjax"] = false;
//	temporary
//$tdatanovedades[".listAjax"] = false;

	$tdatanovedades[".audit"] = true;

	$tdatanovedades[".locking"] = false;


$pages = $tdatanovedades[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatanovedades[".edit"] = true;
	$tdatanovedades[".afterEditAction"] = 1;
	$tdatanovedades[".closePopupAfterEdit"] = 1;
	$tdatanovedades[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatanovedades[".add"] = true;
$tdatanovedades[".afterAddAction"] = 1;
$tdatanovedades[".closePopupAfterAdd"] = 1;
$tdatanovedades[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatanovedades[".list"] = true;
}



$tdatanovedades[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatanovedades[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatanovedades[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatanovedades[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatanovedades[".printFriendly"] = true;
}



$tdatanovedades[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatanovedades[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatanovedades[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatanovedades[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatanovedades[".ajaxCodeSnippetAdded"] = false;

$tdatanovedades[".buttonsAdded"] = false;

$tdatanovedades[".addPageEvents"] = false;

// use timepicker for search panel
$tdatanovedades[".isUseTimeForSearch"] = false;


$tdatanovedades[".badgeColor"] = "BC8F8F";


$tdatanovedades[".allSearchFields"] = array();
$tdatanovedades[".filterFields"] = array();
$tdatanovedades[".requiredSearchFields"] = array();

$tdatanovedades[".googleLikeFields"] = array();
$tdatanovedades[".googleLikeFields"][] = "ocu_cod";
$tdatanovedades[".googleLikeFields"][] = "ocu_cod_persona";
$tdatanovedades[".googleLikeFields"][] = "ocu_fecha_desde";
$tdatanovedades[".googleLikeFields"][] = "ocu_fecha_hasta";
$tdatanovedades[".googleLikeFields"][] = "ocu_hora_desde";
$tdatanovedades[".googleLikeFields"][] = "ocu_hora_hasta";
$tdatanovedades[".googleLikeFields"][] = "ocu_descripcion";
$tdatanovedades[".googleLikeFields"][] = "ocu_tipo";
$tdatanovedades[".googleLikeFields"][] = "ocu_cantidad_periodo";
$tdatanovedades[".googleLikeFields"][] = "ocu_periodo";
$tdatanovedades[".googleLikeFields"][] = "ocu_tipo_grupo";
$tdatanovedades[".googleLikeFields"][] = "ocu_cod_referencia";
$tdatanovedades[".googleLikeFields"][] = "ocu_sin_horas_extras";
$tdatanovedades[".googleLikeFields"][] = "ocu_asueto";
$tdatanovedades[".googleLikeFields"][] = "ocu_dias_gastados";
$tdatanovedades[".googleLikeFields"][] = "tip_cod";
$tdatanovedades[".googleLikeFields"][] = "tip_descripcion";
$tdatanovedades[".googleLikeFields"][] = "tip_cantidad_maxima_mes";
$tdatanovedades[".googleLikeFields"][] = "tip_cantidad_maxima_anho";
$tdatanovedades[".googleLikeFields"][] = "tip_dias";
$tdatanovedades[".googleLikeFields"][] = "tip_codigo";
$tdatanovedades[".googleLikeFields"][] = "tip_horas_extras";
$tdatanovedades[".googleLikeFields"][] = "tip_sin_horas";
$tdatanovedades[".googleLikeFields"][] = "tip_asistencia";
$tdatanovedades[".googleLikeFields"][] = "tip_llegada_tardia";
$tdatanovedades[".googleLikeFields"][] = "tip_asueto";



$tdatanovedades[".tableType"] = "list";

$tdatanovedades[".printerPageOrientation"] = 0;
$tdatanovedades[".nPrinterPageScale"] = 100;

$tdatanovedades[".nPrinterSplitRecords"] = 40;

$tdatanovedades[".geocodingEnabled"] = false;










$tdatanovedades[".pageSize"] = 20;

$tdatanovedades[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatanovedades[".strOrderBy"] = $tstrOrderBy;

$tdatanovedades[".orderindexes"] = array();


$tdatanovedades[".sqlHead"] = "SELECT ocu_cod,  	ocu_cod_persona,  	ocu_fecha_desde,  	ocu_fecha_hasta,  	ocu_hora_desde,  	ocu_hora_hasta,  	ocu_descripcion,  	ocu_tipo,  	ocu_cantidad_periodo,  	ocu_periodo,  	ocu_tipo_grupo,  	ocu_cod_referencia,  	ocu_sin_horas_extras,  	ocu_asueto,  	ocu_dias_gastados,  	tip_cod,  	tip_descripcion,  	tip_cantidad_maxima_mes,  	tip_cantidad_maxima_anho,  	tip_dias,  	tip_codigo,  	tip_horas_extras,  	tip_sin_horas,  	tip_asistencia,  	tip_llegada_tardia,  	tip_asueto";
$tdatanovedades[".sqlFrom"] = "FROM \"public\".novedades";
$tdatanovedades[".sqlWhereExpr"] = "";
$tdatanovedades[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatanovedades[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatanovedades[".arrGroupsPerPage"] = $arrGPP;

$tdatanovedades[".highlightSearchResults"] = true;

$tableKeysnovedades = array();
$tdatanovedades[".Keys"] = $tableKeysnovedades;


$tdatanovedades[".hideMobileList"] = array();




//	ocu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ocu_cod";
	$fdata["GoodName"] = "ocu_cod";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_cod";

		$fdata["sourceSingle"] = "ocu_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_cod";

	
	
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


	$tdatanovedades["ocu_cod"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_cod";
//	ocu_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ocu_cod_persona";
	$fdata["GoodName"] = "ocu_cod_persona";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_cod_persona");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_cod_persona";

		$fdata["sourceSingle"] = "ocu_cod_persona";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_cod_persona";

	
	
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


	$tdatanovedades["ocu_cod_persona"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_cod_persona";
//	ocu_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ocu_fecha_desde";
	$fdata["GoodName"] = "ocu_fecha_desde";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "ocu_fecha_desde";

		$fdata["sourceSingle"] = "ocu_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_fecha_desde";

	
	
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


	$tdatanovedades["ocu_fecha_desde"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_fecha_desde";
//	ocu_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "ocu_fecha_hasta";
	$fdata["GoodName"] = "ocu_fecha_hasta";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "ocu_fecha_hasta";

		$fdata["sourceSingle"] = "ocu_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_fecha_hasta";

	
	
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


	$tdatanovedades["ocu_fecha_hasta"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_fecha_hasta";
//	ocu_hora_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "ocu_hora_desde";
	$fdata["GoodName"] = "ocu_hora_desde";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_hora_desde");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_hora_desde";

		$fdata["sourceSingle"] = "ocu_hora_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_hora_desde";

	
	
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


	$tdatanovedades["ocu_hora_desde"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_hora_desde";
//	ocu_hora_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "ocu_hora_hasta";
	$fdata["GoodName"] = "ocu_hora_hasta";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_hora_hasta");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_hora_hasta";

		$fdata["sourceSingle"] = "ocu_hora_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_hora_hasta";

	
	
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


	$tdatanovedades["ocu_hora_hasta"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_hora_hasta";
//	ocu_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "ocu_descripcion";
	$fdata["GoodName"] = "ocu_descripcion";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_descripcion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_descripcion";

		$fdata["sourceSingle"] = "ocu_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=100";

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


	$tdatanovedades["ocu_descripcion"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_descripcion";
//	ocu_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "ocu_tipo";
	$fdata["GoodName"] = "ocu_tipo";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_tipo";

		$fdata["sourceSingle"] = "ocu_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_tipo";

	
	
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


	$tdatanovedades["ocu_tipo"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_tipo";
//	ocu_cantidad_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "ocu_cantidad_periodo";
	$fdata["GoodName"] = "ocu_cantidad_periodo";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_cantidad_periodo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_cantidad_periodo";

		$fdata["sourceSingle"] = "ocu_cantidad_periodo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_cantidad_periodo";

	
	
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


	$tdatanovedades["ocu_cantidad_periodo"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_cantidad_periodo";
//	ocu_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "ocu_periodo";
	$fdata["GoodName"] = "ocu_periodo";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_periodo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_periodo";

		$fdata["sourceSingle"] = "ocu_periodo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_periodo";

	
	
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
			$edata["EditParams"].= " maxlength=5";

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


	$tdatanovedades["ocu_periodo"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_periodo";
//	ocu_tipo_grupo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "ocu_tipo_grupo";
	$fdata["GoodName"] = "ocu_tipo_grupo";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_tipo_grupo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_tipo_grupo";

		$fdata["sourceSingle"] = "ocu_tipo_grupo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_tipo_grupo";

	
	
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
			$edata["EditParams"].= " maxlength=2";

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


	$tdatanovedades["ocu_tipo_grupo"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_tipo_grupo";
//	ocu_cod_referencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "ocu_cod_referencia";
	$fdata["GoodName"] = "ocu_cod_referencia";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_cod_referencia");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_cod_referencia";

		$fdata["sourceSingle"] = "ocu_cod_referencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_cod_referencia";

	
	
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


	$tdatanovedades["ocu_cod_referencia"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_cod_referencia";
//	ocu_sin_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "ocu_sin_horas_extras";
	$fdata["GoodName"] = "ocu_sin_horas_extras";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_sin_horas_extras");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_sin_horas_extras";

		$fdata["sourceSingle"] = "ocu_sin_horas_extras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_sin_horas_extras";

	
	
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


	$tdatanovedades["ocu_sin_horas_extras"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_sin_horas_extras";
//	ocu_asueto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "ocu_asueto";
	$fdata["GoodName"] = "ocu_asueto";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_asueto");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_asueto";

		$fdata["sourceSingle"] = "ocu_asueto";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_asueto";

	
	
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


	$tdatanovedades["ocu_asueto"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_asueto";
//	ocu_dias_gastados
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "ocu_dias_gastados";
	$fdata["GoodName"] = "ocu_dias_gastados";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","ocu_dias_gastados");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_dias_gastados";

		$fdata["sourceSingle"] = "ocu_dias_gastados";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_dias_gastados";

	
	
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


	$tdatanovedades["ocu_dias_gastados"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "ocu_dias_gastados";
//	tip_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "tip_cod";
	$fdata["GoodName"] = "tip_cod";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_cod";

		$fdata["sourceSingle"] = "tip_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_cod";

	
	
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


	$tdatanovedades["tip_cod"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_cod";
//	tip_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "tip_descripcion";
	$fdata["GoodName"] = "tip_descripcion";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_descripcion";

		$fdata["sourceSingle"] = "tip_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=100";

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


	$tdatanovedades["tip_descripcion"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_descripcion";
//	tip_cantidad_maxima_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "tip_cantidad_maxima_mes";
	$fdata["GoodName"] = "tip_cantidad_maxima_mes";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_cantidad_maxima_mes");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_cantidad_maxima_mes";

		$fdata["sourceSingle"] = "tip_cantidad_maxima_mes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_cantidad_maxima_mes";

	
	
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


	$tdatanovedades["tip_cantidad_maxima_mes"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_cantidad_maxima_mes";
//	tip_cantidad_maxima_anho
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "tip_cantidad_maxima_anho";
	$fdata["GoodName"] = "tip_cantidad_maxima_anho";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_cantidad_maxima_anho");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_cantidad_maxima_anho";

		$fdata["sourceSingle"] = "tip_cantidad_maxima_anho";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_cantidad_maxima_anho";

	
	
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


	$tdatanovedades["tip_cantidad_maxima_anho"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_cantidad_maxima_anho";
//	tip_dias
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "tip_dias";
	$fdata["GoodName"] = "tip_dias";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_dias");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_dias";

		$fdata["sourceSingle"] = "tip_dias";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_dias";

	
	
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


	$tdatanovedades["tip_dias"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_dias";
//	tip_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "tip_codigo";
	$fdata["GoodName"] = "tip_codigo";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_codigo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_codigo";

		$fdata["sourceSingle"] = "tip_codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_codigo";

	
	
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
			$edata["EditParams"].= " maxlength=255";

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


	$tdatanovedades["tip_codigo"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_codigo";
//	tip_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "tip_horas_extras";
	$fdata["GoodName"] = "tip_horas_extras";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_horas_extras");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_horas_extras";

		$fdata["sourceSingle"] = "tip_horas_extras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_horas_extras";

	
	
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


	$tdatanovedades["tip_horas_extras"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_horas_extras";
//	tip_sin_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "tip_sin_horas";
	$fdata["GoodName"] = "tip_sin_horas";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_sin_horas");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_sin_horas";

		$fdata["sourceSingle"] = "tip_sin_horas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_sin_horas";

	
	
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


	$tdatanovedades["tip_sin_horas"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_sin_horas";
//	tip_asistencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "tip_asistencia";
	$fdata["GoodName"] = "tip_asistencia";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_asistencia");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_asistencia";

		$fdata["sourceSingle"] = "tip_asistencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_asistencia";

	
	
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


	$tdatanovedades["tip_asistencia"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_asistencia";
//	tip_llegada_tardia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "tip_llegada_tardia";
	$fdata["GoodName"] = "tip_llegada_tardia";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_llegada_tardia");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_llegada_tardia";

		$fdata["sourceSingle"] = "tip_llegada_tardia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_llegada_tardia";

	
	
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


	$tdatanovedades["tip_llegada_tardia"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_llegada_tardia";
//	tip_asueto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "tip_asueto";
	$fdata["GoodName"] = "tip_asueto";
	$fdata["ownerTable"] = "public.novedades";
	$fdata["Label"] = GetFieldLabel("public_novedades","tip_asueto");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_asueto";

		$fdata["sourceSingle"] = "tip_asueto";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_asueto";

	
	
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


	$tdatanovedades["tip_asueto"] = $fdata;
		$tdatanovedades[".searchableFields"][] = "tip_asueto";


$tables_data["public.novedades"]=&$tdatanovedades;
$field_labels["public_novedades"] = &$fieldLabelsnovedades;
$fieldToolTips["public_novedades"] = &$fieldToolTipsnovedades;
$placeHolders["public_novedades"] = &$placeHoldersnovedades;
$page_titles["public_novedades"] = &$pageTitlesnovedades;


changeTextControlsToDate( "public.novedades" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.novedades"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.novedades"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_novedades()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "ocu_cod,  	ocu_cod_persona,  	ocu_fecha_desde,  	ocu_fecha_hasta,  	ocu_hora_desde,  	ocu_hora_hasta,  	ocu_descripcion,  	ocu_tipo,  	ocu_cantidad_periodo,  	ocu_periodo,  	ocu_tipo_grupo,  	ocu_cod_referencia,  	ocu_sin_horas_extras,  	ocu_asueto,  	ocu_dias_gastados,  	tip_cod,  	tip_descripcion,  	tip_cantidad_maxima_mes,  	tip_cantidad_maxima_anho,  	tip_dias,  	tip_codigo,  	tip_horas_extras,  	tip_sin_horas,  	tip_asistencia,  	tip_llegada_tardia,  	tip_asueto";
$proto0["m_strFrom"] = "FROM \"public\".novedades";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "";
	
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
	"m_strName" => "ocu_cod",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto6["m_sql"] = "ocu_cod";
$proto6["m_srcTableName"] = "public.novedades";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cod_persona",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto8["m_sql"] = "ocu_cod_persona";
$proto8["m_srcTableName"] = "public.novedades";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_desde",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto10["m_sql"] = "ocu_fecha_desde";
$proto10["m_srcTableName"] = "public.novedades";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_hasta",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto12["m_sql"] = "ocu_fecha_hasta";
$proto12["m_srcTableName"] = "public.novedades";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_desde",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto14["m_sql"] = "ocu_hora_desde";
$proto14["m_srcTableName"] = "public.novedades";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_hasta",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto16["m_sql"] = "ocu_hora_hasta";
$proto16["m_srcTableName"] = "public.novedades";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_descripcion",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto18["m_sql"] = "ocu_descripcion";
$proto18["m_srcTableName"] = "public.novedades";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto20["m_sql"] = "ocu_tipo";
$proto20["m_srcTableName"] = "public.novedades";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cantidad_periodo",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto22["m_sql"] = "ocu_cantidad_periodo";
$proto22["m_srcTableName"] = "public.novedades";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_periodo",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto24["m_sql"] = "ocu_periodo";
$proto24["m_srcTableName"] = "public.novedades";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo_grupo",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto26["m_sql"] = "ocu_tipo_grupo";
$proto26["m_srcTableName"] = "public.novedades";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cod_referencia",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto28["m_sql"] = "ocu_cod_referencia";
$proto28["m_srcTableName"] = "public.novedades";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_sin_horas_extras",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto30["m_sql"] = "ocu_sin_horas_extras";
$proto30["m_srcTableName"] = "public.novedades";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_asueto",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto32["m_sql"] = "ocu_asueto";
$proto32["m_srcTableName"] = "public.novedades";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_dias_gastados",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto34["m_sql"] = "ocu_dias_gastados";
$proto34["m_srcTableName"] = "public.novedades";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_cod",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto36["m_sql"] = "tip_cod";
$proto36["m_srcTableName"] = "public.novedades";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_descripcion",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto38["m_sql"] = "tip_descripcion";
$proto38["m_srcTableName"] = "public.novedades";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_cantidad_maxima_mes",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto40["m_sql"] = "tip_cantidad_maxima_mes";
$proto40["m_srcTableName"] = "public.novedades";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_cantidad_maxima_anho",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto42["m_sql"] = "tip_cantidad_maxima_anho";
$proto42["m_srcTableName"] = "public.novedades";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_dias",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto44["m_sql"] = "tip_dias";
$proto44["m_srcTableName"] = "public.novedades";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_codigo",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto46["m_sql"] = "tip_codigo";
$proto46["m_srcTableName"] = "public.novedades";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_horas_extras",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto48["m_sql"] = "tip_horas_extras";
$proto48["m_srcTableName"] = "public.novedades";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_sin_horas",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto50["m_sql"] = "tip_sin_horas";
$proto50["m_srcTableName"] = "public.novedades";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_asistencia",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto52["m_sql"] = "tip_asistencia";
$proto52["m_srcTableName"] = "public.novedades";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_llegada_tardia",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto54["m_sql"] = "tip_llegada_tardia";
$proto54["m_srcTableName"] = "public.novedades";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_asueto",
	"m_strTable" => "public.novedades",
	"m_srcTableName" => "public.novedades"
));

$proto56["m_sql"] = "tip_asueto";
$proto56["m_srcTableName"] = "public.novedades";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto58=array();
$proto58["m_link"] = "SQLL_MAIN";
			$proto59=array();
$proto59["m_strName"] = "public.novedades";
$proto59["m_srcTableName"] = "public.novedades";
$proto59["m_columns"] = array();
$proto59["m_columns"][] = "ocu_cod";
$proto59["m_columns"][] = "ocu_cod_persona";
$proto59["m_columns"][] = "ocu_fecha_desde";
$proto59["m_columns"][] = "ocu_fecha_hasta";
$proto59["m_columns"][] = "ocu_hora_desde";
$proto59["m_columns"][] = "ocu_hora_hasta";
$proto59["m_columns"][] = "ocu_descripcion";
$proto59["m_columns"][] = "ocu_tipo";
$proto59["m_columns"][] = "ocu_cantidad_periodo";
$proto59["m_columns"][] = "ocu_periodo";
$proto59["m_columns"][] = "ocu_tipo_grupo";
$proto59["m_columns"][] = "ocu_cod_referencia";
$proto59["m_columns"][] = "ocu_sin_horas_extras";
$proto59["m_columns"][] = "ocu_asueto";
$proto59["m_columns"][] = "ocu_dias_gastados";
$proto59["m_columns"][] = "tip_cod";
$proto59["m_columns"][] = "tip_descripcion";
$proto59["m_columns"][] = "tip_cantidad_maxima_mes";
$proto59["m_columns"][] = "tip_cantidad_maxima_anho";
$proto59["m_columns"][] = "tip_dias";
$proto59["m_columns"][] = "tip_codigo";
$proto59["m_columns"][] = "tip_horas_extras";
$proto59["m_columns"][] = "tip_sin_horas";
$proto59["m_columns"][] = "tip_asistencia";
$proto59["m_columns"][] = "tip_llegada_tardia";
$proto59["m_columns"][] = "tip_asueto";
$obj = new SQLTable($proto59);

$proto58["m_table"] = $obj;
$proto58["m_sql"] = "\"public\".novedades";
$proto58["m_alias"] = "";
$proto58["m_srcTableName"] = "public.novedades";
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
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.novedades";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_novedades = createSqlQuery_novedades();


	
		;

																										

$tdatanovedades[".sqlquery"] = $queryData_novedades;



$tdatanovedades[".hasEvents"] = false;

?>