<?php
$tdataocurrencias_vacaciones = array();
$tdataocurrencias_vacaciones[".searchableFields"] = array();
$tdataocurrencias_vacaciones[".ShortName"] = "ocurrencias_vacaciones";
$tdataocurrencias_vacaciones[".OwnerID"] = "";
$tdataocurrencias_vacaciones[".OriginalTable"] = "public.ocurrencias";


$tdataocurrencias_vacaciones[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" );
$tdataocurrencias_vacaciones[".originalPagesByType"] = $tdataocurrencias_vacaciones[".pagesByType"];
$tdataocurrencias_vacaciones[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" ) );
$tdataocurrencias_vacaciones[".originalPages"] = $tdataocurrencias_vacaciones[".pages"];
$tdataocurrencias_vacaciones[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\"}" );
$tdataocurrencias_vacaciones[".originalDefaultPages"] = $tdataocurrencias_vacaciones[".defaultPages"];

//	field labels
$fieldLabelsocurrencias_vacaciones = array();
$fieldToolTipsocurrencias_vacaciones = array();
$pageTitlesocurrencias_vacaciones = array();
$placeHoldersocurrencias_vacaciones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsocurrencias_vacaciones["Spanish"] = array();
	$fieldToolTipsocurrencias_vacaciones["Spanish"] = array();
	$placeHoldersocurrencias_vacaciones["Spanish"] = array();
	$pageTitlesocurrencias_vacaciones["Spanish"] = array();
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_cod_persona"] = "Funcionario";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_cod_persona"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_cod_persona"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_tipo"] = "Tipo de Ocurrencia";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_tipo"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_tipo"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_cod"] = "Codigo";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_cod"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_cod"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_fecha_desde"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_fecha_desde"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_fecha_hasta"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_fecha_hasta"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_hora_desde"] = "Hora Desde";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_hora_desde"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_hora_desde"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_hora_hasta"] = "Hora Hasta";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_hora_hasta"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_hora_hasta"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_descripcion"] = "Descripcion";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_descripcion"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_descripcion"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_cod_referencia"] = "Referencia";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_cod_referencia"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_cod_referencia"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_cantidad_periodo"] = "Ocu Cantidad Periodo";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_cantidad_periodo"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_cantidad_periodo"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_periodo"] = "Ocu Periodo";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_periodo"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_periodo"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_tipo_grupo"] = "Grupo";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_tipo_grupo"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_tipo_grupo"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_dias_gastados"] = "Días Gastados";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_dias_gastados"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_dias_gastados"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_sin_horas_extras"] = "Sin Horas Extras";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_sin_horas_extras"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_sin_horas_extras"] = "";
	$fieldLabelsocurrencias_vacaciones["Spanish"]["ocu_asueto"] = "Asueto";
	$fieldToolTipsocurrencias_vacaciones["Spanish"]["ocu_asueto"] = "";
	$placeHoldersocurrencias_vacaciones["Spanish"]["ocu_asueto"] = "";
	if (count($fieldToolTipsocurrencias_vacaciones["Spanish"]))
		$tdataocurrencias_vacaciones[".isUseToolTips"] = true;
}


	$tdataocurrencias_vacaciones[".NCSearch"] = true;



$tdataocurrencias_vacaciones[".shortTableName"] = "ocurrencias_vacaciones";
$tdataocurrencias_vacaciones[".nSecOptions"] = 0;

$tdataocurrencias_vacaciones[".mainTableOwnerID"] = "";
$tdataocurrencias_vacaciones[".entityType"] = 1;
$tdataocurrencias_vacaciones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataocurrencias_vacaciones[".strOriginalTableName"] = "public.ocurrencias";

	



$tdataocurrencias_vacaciones[".showAddInPopup"] = false;

$tdataocurrencias_vacaciones[".showEditInPopup"] = false;

$tdataocurrencias_vacaciones[".showViewInPopup"] = false;

$tdataocurrencias_vacaciones[".listAjax"] = false;
//	temporary
//$tdataocurrencias_vacaciones[".listAjax"] = false;

	$tdataocurrencias_vacaciones[".audit"] = true;

	$tdataocurrencias_vacaciones[".locking"] = false;


$pages = $tdataocurrencias_vacaciones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataocurrencias_vacaciones[".edit"] = true;
	$tdataocurrencias_vacaciones[".afterEditAction"] = 1;
	$tdataocurrencias_vacaciones[".closePopupAfterEdit"] = 1;
	$tdataocurrencias_vacaciones[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataocurrencias_vacaciones[".add"] = true;
$tdataocurrencias_vacaciones[".afterAddAction"] = 1;
$tdataocurrencias_vacaciones[".closePopupAfterAdd"] = 1;
$tdataocurrencias_vacaciones[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataocurrencias_vacaciones[".list"] = true;
}



$tdataocurrencias_vacaciones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataocurrencias_vacaciones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataocurrencias_vacaciones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataocurrencias_vacaciones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataocurrencias_vacaciones[".printFriendly"] = true;
}



$tdataocurrencias_vacaciones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataocurrencias_vacaciones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataocurrencias_vacaciones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataocurrencias_vacaciones[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataocurrencias_vacaciones[".ajaxCodeSnippetAdded"] = false;

$tdataocurrencias_vacaciones[".buttonsAdded"] = false;

$tdataocurrencias_vacaciones[".addPageEvents"] = false;

// use timepicker for search panel
$tdataocurrencias_vacaciones[".isUseTimeForSearch"] = false;


$tdataocurrencias_vacaciones[".badgeColor"] = "DAA520";


$tdataocurrencias_vacaciones[".allSearchFields"] = array();
$tdataocurrencias_vacaciones[".filterFields"] = array();
$tdataocurrencias_vacaciones[".requiredSearchFields"] = array();

$tdataocurrencias_vacaciones[".googleLikeFields"] = array();
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_cod";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_cod_persona";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_fecha_desde";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_fecha_hasta";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_hora_desde";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_hora_hasta";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_descripcion";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_cod_referencia";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_tipo";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_cantidad_periodo";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_periodo";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_tipo_grupo";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_dias_gastados";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_sin_horas_extras";
$tdataocurrencias_vacaciones[".googleLikeFields"][] = "ocu_asueto";



$tdataocurrencias_vacaciones[".tableType"] = "list";

$tdataocurrencias_vacaciones[".printerPageOrientation"] = 0;
$tdataocurrencias_vacaciones[".nPrinterPageScale"] = 100;

$tdataocurrencias_vacaciones[".nPrinterSplitRecords"] = 40;

$tdataocurrencias_vacaciones[".geocodingEnabled"] = false;










$tdataocurrencias_vacaciones[".pageSize"] = 20;

$tdataocurrencias_vacaciones[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY ocu_cod DESC";
$tdataocurrencias_vacaciones[".strOrderBy"] = $tstrOrderBy;

$tdataocurrencias_vacaciones[".orderindexes"] = array();
			$tdataocurrencias_vacaciones[".orderindexes"][] = array(1, (0 ? "ASC" : "DESC"), "ocu_cod");


$tdataocurrencias_vacaciones[".sqlHead"] = "SELECT ocu_cod,  ocu_cod_persona,  ocu_fecha_desde,  ocu_fecha_hasta,  ocu_hora_desde,  ocu_hora_hasta,  ocu_descripcion,  ocu_cod_referencia,  ocu_tipo,  ocu_cantidad_periodo,  ocu_periodo,  ocu_tipo_grupo,  (select  SUM(det_dias_gastados)  FROM detalle_ocurrencias  WHERE det_cod_ocurrencia =ocu_cod  ) AS ocu_dias_gastados,  ocu_sin_horas_extras,  ocu_asueto";
$tdataocurrencias_vacaciones[".sqlFrom"] = "FROM ocurrencias";
$tdataocurrencias_vacaciones[".sqlWhereExpr"] = "ocu_tipo =1";
$tdataocurrencias_vacaciones[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataocurrencias_vacaciones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataocurrencias_vacaciones[".arrGroupsPerPage"] = $arrGPP;

$tdataocurrencias_vacaciones[".highlightSearchResults"] = true;

$tableKeysocurrencias_vacaciones = array();
$tableKeysocurrencias_vacaciones[] = "ocu_cod";
$tdataocurrencias_vacaciones[".Keys"] = $tableKeysocurrencias_vacaciones;


$tdataocurrencias_vacaciones[".hideMobileList"] = array();




//	ocu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ocu_cod";
	$fdata["GoodName"] = "ocu_cod";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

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


	$tdataocurrencias_vacaciones["ocu_cod"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_cod";
//	ocu_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ocu_cod_persona";
	$fdata["GoodName"] = "ocu_cod_persona";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_cod_persona");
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


	$tdataocurrencias_vacaciones["ocu_cod_persona"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_cod_persona";
//	ocu_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ocu_fecha_desde";
	$fdata["GoodName"] = "ocu_fecha_desde";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_fecha_desde");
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


	$tdataocurrencias_vacaciones["ocu_fecha_desde"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_fecha_desde";
//	ocu_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "ocu_fecha_hasta";
	$fdata["GoodName"] = "ocu_fecha_hasta";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_fecha_hasta");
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


	$tdataocurrencias_vacaciones["ocu_fecha_hasta"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_fecha_hasta";
//	ocu_hora_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "ocu_hora_desde";
	$fdata["GoodName"] = "ocu_hora_desde";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_hora_desde");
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


	$tdataocurrencias_vacaciones["ocu_hora_desde"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_hora_desde";
//	ocu_hora_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "ocu_hora_hasta";
	$fdata["GoodName"] = "ocu_hora_hasta";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_hora_hasta");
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


	$tdataocurrencias_vacaciones["ocu_hora_hasta"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_hora_hasta";
//	ocu_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "ocu_descripcion";
	$fdata["GoodName"] = "ocu_descripcion";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_descripcion");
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


	$tdataocurrencias_vacaciones["ocu_descripcion"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_descripcion";
//	ocu_cod_referencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "ocu_cod_referencia";
	$fdata["GoodName"] = "ocu_cod_referencia";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_cod_referencia");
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


	$tdataocurrencias_vacaciones["ocu_cod_referencia"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_cod_referencia";
//	ocu_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "ocu_tipo";
	$fdata["GoodName"] = "ocu_tipo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_tipo");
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


	$tdataocurrencias_vacaciones["ocu_tipo"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_tipo";
//	ocu_cantidad_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "ocu_cantidad_periodo";
	$fdata["GoodName"] = "ocu_cantidad_periodo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_cantidad_periodo");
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


	$tdataocurrencias_vacaciones["ocu_cantidad_periodo"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_cantidad_periodo";
//	ocu_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "ocu_periodo";
	$fdata["GoodName"] = "ocu_periodo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_periodo");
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


	$tdataocurrencias_vacaciones["ocu_periodo"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_periodo";
//	ocu_tipo_grupo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "ocu_tipo_grupo";
	$fdata["GoodName"] = "ocu_tipo_grupo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_tipo_grupo");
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


	$tdataocurrencias_vacaciones["ocu_tipo_grupo"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_tipo_grupo";
//	ocu_dias_gastados
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "ocu_dias_gastados";
	$fdata["GoodName"] = "ocu_dias_gastados";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_dias_gastados");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_dias_gastados";

		$fdata["sourceSingle"] = "ocu_dias_gastados";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "(select  SUM(det_dias_gastados)  FROM detalle_ocurrencias  WHERE det_cod_ocurrencia =ocu_cod  )";

	
	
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


	$tdataocurrencias_vacaciones["ocu_dias_gastados"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_dias_gastados";
//	ocu_sin_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "ocu_sin_horas_extras";
	$fdata["GoodName"] = "ocu_sin_horas_extras";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_sin_horas_extras");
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


	$tdataocurrencias_vacaciones["ocu_sin_horas_extras"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_sin_horas_extras";
//	ocu_asueto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "ocu_asueto";
	$fdata["GoodName"] = "ocu_asueto";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_vacaciones","ocu_asueto");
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


	$tdataocurrencias_vacaciones["ocu_asueto"] = $fdata;
		$tdataocurrencias_vacaciones[".searchableFields"][] = "ocu_asueto";


$tables_data["ocurrencias_vacaciones"]=&$tdataocurrencias_vacaciones;
$field_labels["ocurrencias_vacaciones"] = &$fieldLabelsocurrencias_vacaciones;
$fieldToolTips["ocurrencias_vacaciones"] = &$fieldToolTipsocurrencias_vacaciones;
$placeHolders["ocurrencias_vacaciones"] = &$placeHoldersocurrencias_vacaciones;
$page_titles["ocurrencias_vacaciones"] = &$pageTitlesocurrencias_vacaciones;


changeTextControlsToDate( "ocurrencias_vacaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["ocurrencias_vacaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["ocurrencias_vacaciones"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_ocurrencias_vacaciones()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "ocu_cod,  ocu_cod_persona,  ocu_fecha_desde,  ocu_fecha_hasta,  ocu_hora_desde,  ocu_hora_hasta,  ocu_descripcion,  ocu_cod_referencia,  ocu_tipo,  ocu_cantidad_periodo,  ocu_periodo,  ocu_tipo_grupo,  (select  SUM(det_dias_gastados)  FROM detalle_ocurrencias  WHERE det_cod_ocurrencia =ocu_cod  ) AS ocu_dias_gastados,  ocu_sin_horas_extras,  ocu_asueto";
$proto0["m_strFrom"] = "FROM ocurrencias";
$proto0["m_strWhere"] = "ocu_tipo =1";
$proto0["m_strOrderBy"] = "ORDER BY ocu_cod DESC";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "ocu_tipo =1";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "=1";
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
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto6["m_sql"] = "ocu_cod";
$proto6["m_srcTableName"] = "ocurrencias_vacaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cod_persona",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto8["m_sql"] = "ocu_cod_persona";
$proto8["m_srcTableName"] = "ocurrencias_vacaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto10["m_sql"] = "ocu_fecha_desde";
$proto10["m_srcTableName"] = "ocurrencias_vacaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto12["m_sql"] = "ocu_fecha_hasta";
$proto12["m_srcTableName"] = "ocurrencias_vacaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto14["m_sql"] = "ocu_hora_desde";
$proto14["m_srcTableName"] = "ocurrencias_vacaciones";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto16["m_sql"] = "ocu_hora_hasta";
$proto16["m_srcTableName"] = "ocurrencias_vacaciones";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_descripcion",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto18["m_sql"] = "ocu_descripcion";
$proto18["m_srcTableName"] = "ocurrencias_vacaciones";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cod_referencia",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto20["m_sql"] = "ocu_cod_referencia";
$proto20["m_srcTableName"] = "ocurrencias_vacaciones";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto22["m_sql"] = "ocu_tipo";
$proto22["m_srcTableName"] = "ocurrencias_vacaciones";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cantidad_periodo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto24["m_sql"] = "ocu_cantidad_periodo";
$proto24["m_srcTableName"] = "ocurrencias_vacaciones";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_periodo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto26["m_sql"] = "ocu_periodo";
$proto26["m_srcTableName"] = "ocurrencias_vacaciones";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo_grupo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto28["m_sql"] = "ocu_tipo_grupo";
$proto28["m_srcTableName"] = "ocurrencias_vacaciones";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$proto31=array();
$proto31["m_strHead"] = "select";
$proto31["m_strFieldList"] = "SUM(det_dias_gastados)";
$proto31["m_strFrom"] = "FROM detalle_ocurrencias";
$proto31["m_strWhere"] = "det_cod_ocurrencia =ocu_cod";
$proto31["m_strOrderBy"] = "";
	
		;
			$proto31["cipherer"] = null;
$proto33=array();
$proto33["m_sql"] = "det_cod_ocurrencia =ocu_cod";
$proto33["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "det_cod_ocurrencia",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto33["m_column"]=$obj;
$proto33["m_contained"] = array();
$proto33["m_strCase"] = "=ocu_cod";
$proto33["m_havingmode"] = false;
$proto33["m_inBrackets"] = false;
$proto33["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto33);

$proto31["m_where"] = $obj;
$proto35=array();
$proto35["m_sql"] = "";
$proto35["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto35["m_column"]=$obj;
$proto35["m_contained"] = array();
$proto35["m_strCase"] = "";
$proto35["m_havingmode"] = false;
$proto35["m_inBrackets"] = false;
$proto35["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto35);

$proto31["m_having"] = $obj;
$proto31["m_fieldlist"] = array();
						$proto37=array();
			$proto38=array();
$proto38["m_functiontype"] = "SQLF_SUM";
$proto38["m_arguments"] = array();
						$obj = new SQLField(array(
	"m_strName" => "det_dias_gastados",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto38["m_arguments"][]=$obj;
$proto38["m_strFunctionName"] = "SUM";
$obj = new SQLFunctionCall($proto38);

$proto37["m_sql"] = "SUM(det_dias_gastados)";
$proto37["m_srcTableName"] = "ocurrencias_vacaciones";
$proto37["m_expr"]=$obj;
$proto37["m_alias"] = "";
$obj = new SQLFieldListItem($proto37);

$proto31["m_fieldlist"][]=$obj;
$proto31["m_fromlist"] = array();
												$proto40=array();
$proto40["m_link"] = "SQLL_MAIN";
			$proto41=array();
$proto41["m_strName"] = "public.detalle_ocurrencias";
$proto41["m_srcTableName"] = "ocurrencias_vacaciones";
$proto41["m_columns"] = array();
$proto41["m_columns"][] = "det_cod";
$proto41["m_columns"][] = "det_cod_ocurrencia";
$proto41["m_columns"][] = "det_mes_gasto";
$proto41["m_columns"][] = "det_anho_gasto";
$proto41["m_columns"][] = "det_cod_persona";
$proto41["m_columns"][] = "det_dias_gastados";
$obj = new SQLTable($proto41);

$proto40["m_table"] = $obj;
$proto40["m_sql"] = "detalle_ocurrencias";
$proto40["m_alias"] = "";
$proto40["m_srcTableName"] = "ocurrencias_vacaciones";
$proto42=array();
$proto42["m_sql"] = "";
$proto42["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto42["m_column"]=$obj;
$proto42["m_contained"] = array();
$proto42["m_strCase"] = "";
$proto42["m_havingmode"] = false;
$proto42["m_inBrackets"] = false;
$proto42["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto42);

$proto40["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto40);

$proto31["m_fromlist"][]=$obj;
$proto31["m_groupby"] = array();
$proto31["m_orderby"] = array();
$proto31["m_srcTableName"]="ocurrencias_vacaciones";		
$obj = new SQLQuery($proto31);

$proto30["m_sql"] = "(select  SUM(det_dias_gastados)  FROM detalle_ocurrencias  WHERE det_cod_ocurrencia =ocu_cod  )";
$proto30["m_srcTableName"] = "ocurrencias_vacaciones";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "ocu_dias_gastados";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_sin_horas_extras",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto44["m_sql"] = "ocu_sin_horas_extras";
$proto44["m_srcTableName"] = "ocurrencias_vacaciones";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_asueto",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto46["m_sql"] = "ocu_asueto";
$proto46["m_srcTableName"] = "ocurrencias_vacaciones";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto48=array();
$proto48["m_link"] = "SQLL_MAIN";
			$proto49=array();
$proto49["m_strName"] = "public.ocurrencias";
$proto49["m_srcTableName"] = "ocurrencias_vacaciones";
$proto49["m_columns"] = array();
$proto49["m_columns"][] = "ocu_cod";
$proto49["m_columns"][] = "ocu_cod_persona";
$proto49["m_columns"][] = "ocu_fecha_desde";
$proto49["m_columns"][] = "ocu_fecha_hasta";
$proto49["m_columns"][] = "ocu_hora_desde";
$proto49["m_columns"][] = "ocu_hora_hasta";
$proto49["m_columns"][] = "ocu_dias";
$proto49["m_columns"][] = "ocu_descripcion";
$proto49["m_columns"][] = "ocu_tipo";
$proto49["m_columns"][] = "ocu_cantidad_periodo";
$proto49["m_columns"][] = "ocu_periodo";
$proto49["m_columns"][] = "ocu_tipo_grupo";
$proto49["m_columns"][] = "ocu_tipo_grupo_sede";
$proto49["m_columns"][] = "ocu_funcionarios_afectados";
$proto49["m_columns"][] = "ocu_tipo_grupo_digito";
$proto49["m_columns"][] = "ocu_cod_referencia";
$proto49["m_columns"][] = "ocu_sin_horas_extras";
$proto49["m_columns"][] = "ocu_asueto";
$proto49["m_columns"][] = "ocu_asueto_sin_horas";
$proto49["m_columns"][] = "ocu_asueto_dia_completo";
$proto49["m_columns"][] = "ocu_dias_gastados";
$proto49["m_columns"][] = "ocu_compensar";
$proto49["m_columns"][] = "ocu_horas_compensacion";
$proto49["m_columns"][] = "ocu_compensa";
$proto49["m_columns"][] = "ocu_horas_estaticas";
$proto49["m_columns"][] = "ocu_horas_extras";
$proto49["m_columns"][] = "ocu_horas_adicionales";
$proto49["m_columns"][] = "ocu_horas_adicionales_100";
$proto49["m_columns"][] = "ocu_dia_completo";
$proto49["m_columns"][] = "ocu_usuario";
$proto49["m_columns"][] = "ocu_archivo";
$obj = new SQLTable($proto49);

$proto48["m_table"] = $obj;
$proto48["m_sql"] = "ocurrencias";
$proto48["m_alias"] = "";
$proto48["m_srcTableName"] = "ocurrencias_vacaciones";
$proto50=array();
$proto50["m_sql"] = "";
$proto50["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto50["m_column"]=$obj;
$proto50["m_contained"] = array();
$proto50["m_strCase"] = "";
$proto50["m_havingmode"] = false;
$proto50["m_inBrackets"] = false;
$proto50["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto50);

$proto48["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto48);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto52=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_cod",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_vacaciones"
));

$proto52["m_column"]=$obj;
$proto52["m_bAsc"] = 0;
$proto52["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto52);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="ocurrencias_vacaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_ocurrencias_vacaciones = createSqlQuery_ocurrencias_vacaciones();


	
		;

															

$tdataocurrencias_vacaciones[".sqlquery"] = $queryData_ocurrencias_vacaciones;



$tdataocurrencias_vacaciones[".hasEvents"] = false;

?>