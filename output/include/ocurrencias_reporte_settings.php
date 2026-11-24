<?php
$tdataocurrencias_reporte = array();
$tdataocurrencias_reporte[".searchableFields"] = array();
$tdataocurrencias_reporte[".ShortName"] = "ocurrencias_reporte";
$tdataocurrencias_reporte[".OwnerID"] = "";
$tdataocurrencias_reporte[".OriginalTable"] = "public.ocurrencias";


$tdataocurrencias_reporte[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataocurrencias_reporte[".originalPagesByType"] = $tdataocurrencias_reporte[".pagesByType"];
$tdataocurrencias_reporte[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataocurrencias_reporte[".originalPages"] = $tdataocurrencias_reporte[".pages"];
$tdataocurrencias_reporte[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataocurrencias_reporte[".originalDefaultPages"] = $tdataocurrencias_reporte[".defaultPages"];

//	field labels
$fieldLabelsocurrencias_reporte = array();
$fieldToolTipsocurrencias_reporte = array();
$pageTitlesocurrencias_reporte = array();
$placeHoldersocurrencias_reporte = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsocurrencias_reporte["Spanish"] = array();
	$fieldToolTipsocurrencias_reporte["Spanish"] = array();
	$placeHoldersocurrencias_reporte["Spanish"] = array();
	$pageTitlesocurrencias_reporte["Spanish"] = array();
	$fieldLabelsocurrencias_reporte["Spanish"]["ocu_cod_persona"] = "Funcionario";
	$fieldToolTipsocurrencias_reporte["Spanish"]["ocu_cod_persona"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["ocu_cod_persona"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["ocu_tipo"] = "Tipo de Ocurrencia";
	$fieldToolTipsocurrencias_reporte["Spanish"]["ocu_tipo"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["ocu_tipo"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["det_anho_gasto"] = "Año";
	$fieldToolTipsocurrencias_reporte["Spanish"]["det_anho_gasto"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["det_anho_gasto"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["ocu_cod"] = "Ocu Cod";
	$fieldToolTipsocurrencias_reporte["Spanish"]["ocu_cod"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["ocu_cod"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["ocu_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsocurrencias_reporte["Spanish"]["ocu_fecha_desde"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["ocu_fecha_desde"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["ocu_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsocurrencias_reporte["Spanish"]["ocu_fecha_hasta"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["ocu_fecha_hasta"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["ocu_hora_desde"] = "Hora Desde";
	$fieldToolTipsocurrencias_reporte["Spanish"]["ocu_hora_desde"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["ocu_hora_desde"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["ocu_hora_hasta"] = "Hora Hasta";
	$fieldToolTipsocurrencias_reporte["Spanish"]["ocu_hora_hasta"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["ocu_hora_hasta"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["ocu_descripcion"] = "Descripcion";
	$fieldToolTipsocurrencias_reporte["Spanish"]["ocu_descripcion"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["ocu_descripcion"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["det_mes_gasto"] = "Mes";
	$fieldToolTipsocurrencias_reporte["Spanish"]["det_mes_gasto"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["det_mes_gasto"] = "";
	$fieldLabelsocurrencias_reporte["Spanish"]["det_dias_gastados"] = "Dias Gastados";
	$fieldToolTipsocurrencias_reporte["Spanish"]["det_dias_gastados"] = "";
	$placeHoldersocurrencias_reporte["Spanish"]["det_dias_gastados"] = "";
	if (count($fieldToolTipsocurrencias_reporte["Spanish"]))
		$tdataocurrencias_reporte[".isUseToolTips"] = true;
}


	$tdataocurrencias_reporte[".NCSearch"] = true;



$tdataocurrencias_reporte[".shortTableName"] = "ocurrencias_reporte";
$tdataocurrencias_reporte[".nSecOptions"] = 0;

$tdataocurrencias_reporte[".mainTableOwnerID"] = "";
$tdataocurrencias_reporte[".entityType"] = 1;
$tdataocurrencias_reporte[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataocurrencias_reporte[".strOriginalTableName"] = "public.ocurrencias";

	



$tdataocurrencias_reporte[".showAddInPopup"] = false;

$tdataocurrencias_reporte[".showEditInPopup"] = false;

$tdataocurrencias_reporte[".showViewInPopup"] = false;

$tdataocurrencias_reporte[".listAjax"] = false;
//	temporary
//$tdataocurrencias_reporte[".listAjax"] = false;

	$tdataocurrencias_reporte[".audit"] = true;

	$tdataocurrencias_reporte[".locking"] = false;


$pages = $tdataocurrencias_reporte[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataocurrencias_reporte[".edit"] = true;
	$tdataocurrencias_reporte[".afterEditAction"] = 1;
	$tdataocurrencias_reporte[".closePopupAfterEdit"] = 1;
	$tdataocurrencias_reporte[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataocurrencias_reporte[".add"] = true;
$tdataocurrencias_reporte[".afterAddAction"] = 1;
$tdataocurrencias_reporte[".closePopupAfterAdd"] = 1;
$tdataocurrencias_reporte[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataocurrencias_reporte[".list"] = true;
}



$tdataocurrencias_reporte[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataocurrencias_reporte[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataocurrencias_reporte[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataocurrencias_reporte[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataocurrencias_reporte[".printFriendly"] = true;
}



$tdataocurrencias_reporte[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataocurrencias_reporte[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataocurrencias_reporte[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataocurrencias_reporte[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataocurrencias_reporte[".ajaxCodeSnippetAdded"] = false;

$tdataocurrencias_reporte[".buttonsAdded"] = false;

$tdataocurrencias_reporte[".addPageEvents"] = false;

// use timepicker for search panel
$tdataocurrencias_reporte[".isUseTimeForSearch"] = false;


$tdataocurrencias_reporte[".badgeColor"] = "2F4F4F";


$tdataocurrencias_reporte[".allSearchFields"] = array();
$tdataocurrencias_reporte[".filterFields"] = array();
$tdataocurrencias_reporte[".requiredSearchFields"] = array();

$tdataocurrencias_reporte[".googleLikeFields"] = array();
$tdataocurrencias_reporte[".googleLikeFields"][] = "ocu_cod";
$tdataocurrencias_reporte[".googleLikeFields"][] = "ocu_cod_persona";
$tdataocurrencias_reporte[".googleLikeFields"][] = "ocu_fecha_desde";
$tdataocurrencias_reporte[".googleLikeFields"][] = "ocu_fecha_hasta";
$tdataocurrencias_reporte[".googleLikeFields"][] = "ocu_hora_desde";
$tdataocurrencias_reporte[".googleLikeFields"][] = "ocu_hora_hasta";
$tdataocurrencias_reporte[".googleLikeFields"][] = "ocu_descripcion";
$tdataocurrencias_reporte[".googleLikeFields"][] = "det_mes_gasto";
$tdataocurrencias_reporte[".googleLikeFields"][] = "det_anho_gasto";
$tdataocurrencias_reporte[".googleLikeFields"][] = "det_dias_gastados";
$tdataocurrencias_reporte[".googleLikeFields"][] = "ocu_tipo";



$tdataocurrencias_reporte[".tableType"] = "list";

$tdataocurrencias_reporte[".printerPageOrientation"] = 0;
$tdataocurrencias_reporte[".nPrinterPageScale"] = 100;

$tdataocurrencias_reporte[".nPrinterSplitRecords"] = 40;

$tdataocurrencias_reporte[".geocodingEnabled"] = false;










$tdataocurrencias_reporte[".pageSize"] = 20;

$tdataocurrencias_reporte[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY detalle_ocurrencias.det_anho_gasto DESC, detalle_ocurrencias.det_mes_gasto DESC";
$tdataocurrencias_reporte[".strOrderBy"] = $tstrOrderBy;

$tdataocurrencias_reporte[".orderindexes"] = array();
			$tdataocurrencias_reporte[".orderindexes"][] = array(9, (0 ? "ASC" : "DESC"), "\"public\".detalle_ocurrencias.det_anho_gasto");
			$tdataocurrencias_reporte[".orderindexes"][] = array(8, (0 ? "ASC" : "DESC"), "\"public\".detalle_ocurrencias.det_mes_gasto");


$tdataocurrencias_reporte[".sqlHead"] = "SELECT ocurrencias.ocu_cod,  ocurrencias.ocu_cod_persona,  ocurrencias.ocu_fecha_desde,  ocurrencias.ocu_fecha_hasta,  ocurrencias.ocu_hora_desde,  ocurrencias.ocu_hora_hasta,  ocurrencias.ocu_descripcion,  detalle_ocurrencias.det_mes_gasto,  detalle_ocurrencias.det_anho_gasto,  detalle_ocurrencias.det_dias_gastados,  ocurrencias.ocu_tipo";
$tdataocurrencias_reporte[".sqlFrom"] = "FROM ocurrencias  INNER JOIN detalle_ocurrencias ON ocurrencias.ocu_cod = detalle_ocurrencias.det_cod_ocurrencia";
$tdataocurrencias_reporte[".sqlWhereExpr"] = "";
$tdataocurrencias_reporte[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataocurrencias_reporte[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataocurrencias_reporte[".arrGroupsPerPage"] = $arrGPP;

$tdataocurrencias_reporte[".highlightSearchResults"] = true;

$tableKeysocurrencias_reporte = array();
$tableKeysocurrencias_reporte[] = "ocu_cod";
$tdataocurrencias_reporte[".Keys"] = $tableKeysocurrencias_reporte;


$tdataocurrencias_reporte[".hideMobileList"] = array();




//	ocu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ocu_cod";
	$fdata["GoodName"] = "ocu_cod";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","ocu_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "ocu_cod";

		$fdata["sourceSingle"] = "ocu_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocurrencias.ocu_cod";

	
	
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


	$tdataocurrencias_reporte["ocu_cod"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "ocu_cod";
//	ocu_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ocu_cod_persona";
	$fdata["GoodName"] = "ocu_cod_persona";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","ocu_cod_persona");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_cod_persona";

		$fdata["sourceSingle"] = "ocu_cod_persona";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocurrencias.ocu_cod_persona";

	
	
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


	$tdataocurrencias_reporte["ocu_cod_persona"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "ocu_cod_persona";
//	ocu_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ocu_fecha_desde";
	$fdata["GoodName"] = "ocu_fecha_desde";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","ocu_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "ocu_fecha_desde";

		$fdata["sourceSingle"] = "ocu_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocurrencias.ocu_fecha_desde";

	
	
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


	$tdataocurrencias_reporte["ocu_fecha_desde"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "ocu_fecha_desde";
//	ocu_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "ocu_fecha_hasta";
	$fdata["GoodName"] = "ocu_fecha_hasta";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","ocu_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "ocu_fecha_hasta";

		$fdata["sourceSingle"] = "ocu_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocurrencias.ocu_fecha_hasta";

	
	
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


	$tdataocurrencias_reporte["ocu_fecha_hasta"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "ocu_fecha_hasta";
//	ocu_hora_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "ocu_hora_desde";
	$fdata["GoodName"] = "ocu_hora_desde";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","ocu_hora_desde");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_hora_desde";

		$fdata["sourceSingle"] = "ocu_hora_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocurrencias.ocu_hora_desde";

	
	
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


	$tdataocurrencias_reporte["ocu_hora_desde"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "ocu_hora_desde";
//	ocu_hora_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "ocu_hora_hasta";
	$fdata["GoodName"] = "ocu_hora_hasta";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","ocu_hora_hasta");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_hora_hasta";

		$fdata["sourceSingle"] = "ocu_hora_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocurrencias.ocu_hora_hasta";

	
	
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


	$tdataocurrencias_reporte["ocu_hora_hasta"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "ocu_hora_hasta";
//	ocu_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "ocu_descripcion";
	$fdata["GoodName"] = "ocu_descripcion";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","ocu_descripcion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_descripcion";

		$fdata["sourceSingle"] = "ocu_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocurrencias.ocu_descripcion";

	
	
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


	$tdataocurrencias_reporte["ocu_descripcion"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "ocu_descripcion";
//	det_mes_gasto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "det_mes_gasto";
	$fdata["GoodName"] = "det_mes_gasto";
	$fdata["ownerTable"] = "public.detalle_ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","det_mes_gasto");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "det_mes_gasto";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "detalle_ocurrencias.det_mes_gasto";

	
	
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
	$edata["LookupTable"] = "public.meses";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "mes_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "mes_letras";

	

	
	$edata["LookupOrderBy"] = "mes_cod";

	
	
	
	

	
	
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


	$tdataocurrencias_reporte["det_mes_gasto"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "det_mes_gasto";
//	det_anho_gasto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "det_anho_gasto";
	$fdata["GoodName"] = "det_anho_gasto";
	$fdata["ownerTable"] = "public.detalle_ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","det_anho_gasto");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "det_anho_gasto";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "detalle_ocurrencias.det_anho_gasto";

	
	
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
	$edata["LookupTable"] = "public.anhos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "numero";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "numero";

	

	
	$edata["LookupOrderBy"] = "cod";

	
	
	
	

	
	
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


	$tdataocurrencias_reporte["det_anho_gasto"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "det_anho_gasto";
//	det_dias_gastados
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "det_dias_gastados";
	$fdata["GoodName"] = "det_dias_gastados";
	$fdata["ownerTable"] = "public.detalle_ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","det_dias_gastados");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "det_dias_gastados";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "detalle_ocurrencias.det_dias_gastados";

	
	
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


	$tdataocurrencias_reporte["det_dias_gastados"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "det_dias_gastados";
//	ocu_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "ocu_tipo";
	$fdata["GoodName"] = "ocu_tipo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_reporte","ocu_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_tipo";

		$fdata["sourceSingle"] = "ocu_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocurrencias.ocu_tipo";

	
	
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

	

	
	$edata["LookupOrderBy"] = "tip_cod";

	
	
	
	

	
	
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


	$tdataocurrencias_reporte["ocu_tipo"] = $fdata;
		$tdataocurrencias_reporte[".searchableFields"][] = "ocu_tipo";


$tables_data["ocurrencias_reporte"]=&$tdataocurrencias_reporte;
$field_labels["ocurrencias_reporte"] = &$fieldLabelsocurrencias_reporte;
$fieldToolTips["ocurrencias_reporte"] = &$fieldToolTipsocurrencias_reporte;
$placeHolders["ocurrencias_reporte"] = &$placeHoldersocurrencias_reporte;
$page_titles["ocurrencias_reporte"] = &$pageTitlesocurrencias_reporte;


changeTextControlsToDate( "ocurrencias_reporte" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["ocurrencias_reporte"] = array();
//	public.detalle_ocurrencias
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.detalle_ocurrencias";
		$detailsParam["dOriginalTable"] = "public.detalle_ocurrencias";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "detalle_ocurrencias";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_detalle_ocurrencias");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["ocurrencias_reporte"][$dIndex] = $detailsParam;

	
		$detailsTablesData["ocurrencias_reporte"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["ocurrencias_reporte"][$dIndex]["masterKeys"][]="ocu_cod";

				$detailsTablesData["ocurrencias_reporte"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["ocurrencias_reporte"][$dIndex]["detailKeys"][]="det_cod_ocurrencia";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["ocurrencias_reporte"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_ocurrencias_reporte()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "ocurrencias.ocu_cod,  ocurrencias.ocu_cod_persona,  ocurrencias.ocu_fecha_desde,  ocurrencias.ocu_fecha_hasta,  ocurrencias.ocu_hora_desde,  ocurrencias.ocu_hora_hasta,  ocurrencias.ocu_descripcion,  detalle_ocurrencias.det_mes_gasto,  detalle_ocurrencias.det_anho_gasto,  detalle_ocurrencias.det_dias_gastados,  ocurrencias.ocu_tipo";
$proto0["m_strFrom"] = "FROM ocurrencias  INNER JOIN detalle_ocurrencias ON ocurrencias.ocu_cod = detalle_ocurrencias.det_cod_ocurrencia";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "ORDER BY detalle_ocurrencias.det_anho_gasto DESC, detalle_ocurrencias.det_mes_gasto DESC";
	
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
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto6["m_sql"] = "ocurrencias.ocu_cod";
$proto6["m_srcTableName"] = "ocurrencias_reporte";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cod_persona",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto8["m_sql"] = "ocurrencias.ocu_cod_persona";
$proto8["m_srcTableName"] = "ocurrencias_reporte";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto10["m_sql"] = "ocurrencias.ocu_fecha_desde";
$proto10["m_srcTableName"] = "ocurrencias_reporte";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto12["m_sql"] = "ocurrencias.ocu_fecha_hasta";
$proto12["m_srcTableName"] = "ocurrencias_reporte";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto14["m_sql"] = "ocurrencias.ocu_hora_desde";
$proto14["m_srcTableName"] = "ocurrencias_reporte";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto16["m_sql"] = "ocurrencias.ocu_hora_hasta";
$proto16["m_srcTableName"] = "ocurrencias_reporte";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_descripcion",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto18["m_sql"] = "ocurrencias.ocu_descripcion";
$proto18["m_srcTableName"] = "ocurrencias_reporte";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "det_mes_gasto",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto20["m_sql"] = "detalle_ocurrencias.det_mes_gasto";
$proto20["m_srcTableName"] = "ocurrencias_reporte";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "det_anho_gasto",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto22["m_sql"] = "detalle_ocurrencias.det_anho_gasto";
$proto22["m_srcTableName"] = "ocurrencias_reporte";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "det_dias_gastados",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto24["m_sql"] = "detalle_ocurrencias.det_dias_gastados";
$proto24["m_srcTableName"] = "ocurrencias_reporte";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto26["m_sql"] = "ocurrencias.ocu_tipo";
$proto26["m_srcTableName"] = "ocurrencias_reporte";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto28=array();
$proto28["m_link"] = "SQLL_MAIN";
			$proto29=array();
$proto29["m_strName"] = "public.ocurrencias";
$proto29["m_srcTableName"] = "ocurrencias_reporte";
$proto29["m_columns"] = array();
$proto29["m_columns"][] = "ocu_cod";
$proto29["m_columns"][] = "ocu_cod_persona";
$proto29["m_columns"][] = "ocu_fecha_desde";
$proto29["m_columns"][] = "ocu_fecha_hasta";
$proto29["m_columns"][] = "ocu_hora_desde";
$proto29["m_columns"][] = "ocu_hora_hasta";
$proto29["m_columns"][] = "ocu_dias";
$proto29["m_columns"][] = "ocu_descripcion";
$proto29["m_columns"][] = "ocu_tipo";
$proto29["m_columns"][] = "ocu_cantidad_periodo";
$proto29["m_columns"][] = "ocu_periodo";
$proto29["m_columns"][] = "ocu_tipo_grupo";
$proto29["m_columns"][] = "ocu_tipo_grupo_sede";
$proto29["m_columns"][] = "ocu_funcionarios_afectados";
$proto29["m_columns"][] = "ocu_tipo_grupo_digito";
$proto29["m_columns"][] = "ocu_cod_referencia";
$proto29["m_columns"][] = "ocu_sin_horas_extras";
$proto29["m_columns"][] = "ocu_asueto";
$proto29["m_columns"][] = "ocu_asueto_sin_horas";
$proto29["m_columns"][] = "ocu_asueto_dia_completo";
$proto29["m_columns"][] = "ocu_dias_gastados";
$proto29["m_columns"][] = "ocu_compensar";
$proto29["m_columns"][] = "ocu_horas_compensacion";
$proto29["m_columns"][] = "ocu_compensa";
$proto29["m_columns"][] = "ocu_horas_estaticas";
$proto29["m_columns"][] = "ocu_horas_extras";
$proto29["m_columns"][] = "ocu_horas_adicionales";
$proto29["m_columns"][] = "ocu_horas_adicionales_100";
$proto29["m_columns"][] = "ocu_dia_completo";
$proto29["m_columns"][] = "ocu_usuario";
$proto29["m_columns"][] = "ocu_archivo";
$obj = new SQLTable($proto29);

$proto28["m_table"] = $obj;
$proto28["m_sql"] = "ocurrencias";
$proto28["m_alias"] = "";
$proto28["m_srcTableName"] = "ocurrencias_reporte";
$proto30=array();
$proto30["m_sql"] = "";
$proto30["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto30["m_column"]=$obj;
$proto30["m_contained"] = array();
$proto30["m_strCase"] = "";
$proto30["m_havingmode"] = false;
$proto30["m_inBrackets"] = false;
$proto30["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto30);

$proto28["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto28);

$proto0["m_fromlist"][]=$obj;
												$proto32=array();
$proto32["m_link"] = "SQLL_INNERJOIN";
			$proto33=array();
$proto33["m_strName"] = "public.detalle_ocurrencias";
$proto33["m_srcTableName"] = "ocurrencias_reporte";
$proto33["m_columns"] = array();
$proto33["m_columns"][] = "det_cod";
$proto33["m_columns"][] = "det_cod_ocurrencia";
$proto33["m_columns"][] = "det_mes_gasto";
$proto33["m_columns"][] = "det_anho_gasto";
$proto33["m_columns"][] = "det_cod_persona";
$proto33["m_columns"][] = "det_dias_gastados";
$obj = new SQLTable($proto33);

$proto32["m_table"] = $obj;
$proto32["m_sql"] = "INNER JOIN detalle_ocurrencias ON ocurrencias.ocu_cod = detalle_ocurrencias.det_cod_ocurrencia";
$proto32["m_alias"] = "";
$proto32["m_srcTableName"] = "ocurrencias_reporte";
$proto34=array();
$proto34["m_sql"] = "\"public\".detalle_ocurrencias.det_cod_ocurrencia = \"public\".ocurrencias.ocu_cod";
$proto34["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "det_cod_ocurrencia",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto34["m_column"]=$obj;
$proto34["m_contained"] = array();
$proto34["m_strCase"] = "= \"public\".ocurrencias.ocu_cod";
$proto34["m_havingmode"] = false;
$proto34["m_inBrackets"] = false;
$proto34["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto34);

$proto32["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto32);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto36=array();
						$obj = new SQLField(array(
	"m_strName" => "det_anho_gasto",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto36["m_column"]=$obj;
$proto36["m_bAsc"] = 0;
$proto36["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto36);

$proto0["m_orderby"][]=$obj;					
												$proto38=array();
						$obj = new SQLField(array(
	"m_strName" => "det_mes_gasto",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "ocurrencias_reporte"
));

$proto38["m_column"]=$obj;
$proto38["m_bAsc"] = 0;
$proto38["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto38);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="ocurrencias_reporte";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_ocurrencias_reporte = createSqlQuery_ocurrencias_reporte();


	
		;

											

$tdataocurrencias_reporte[".sqlquery"] = $queryData_ocurrencias_reporte;



$tdataocurrencias_reporte[".hasEvents"] = false;

?>