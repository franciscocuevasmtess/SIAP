<?php
$tdataconfiguracion = array();
$tdataconfiguracion[".searchableFields"] = array();
$tdataconfiguracion[".ShortName"] = "configuracion";
$tdataconfiguracion[".OwnerID"] = "";
$tdataconfiguracion[".OriginalTable"] = "public.configuracion";


$tdataconfiguracion[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataconfiguracion[".originalPagesByType"] = $tdataconfiguracion[".pagesByType"];
$tdataconfiguracion[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataconfiguracion[".originalPages"] = $tdataconfiguracion[".pages"];
$tdataconfiguracion[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataconfiguracion[".originalDefaultPages"] = $tdataconfiguracion[".defaultPages"];

//	field labels
$fieldLabelsconfiguracion = array();
$fieldToolTipsconfiguracion = array();
$pageTitlesconfiguracion = array();
$placeHoldersconfiguracion = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsconfiguracion["Spanish"] = array();
	$fieldToolTipsconfiguracion["Spanish"] = array();
	$placeHoldersconfiguracion["Spanish"] = array();
	$pageTitlesconfiguracion["Spanish"] = array();
	$fieldLabelsconfiguracion["Spanish"]["con_cod"] = "Con Cod";
	$fieldToolTipsconfiguracion["Spanish"]["con_cod"] = "";
	$placeHoldersconfiguracion["Spanish"]["con_cod"] = "";
	$fieldLabelsconfiguracion["Spanish"]["con_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsconfiguracion["Spanish"]["con_fecha_desde"] = "";
	$placeHoldersconfiguracion["Spanish"]["con_fecha_desde"] = "";
	$fieldLabelsconfiguracion["Spanish"]["con_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsconfiguracion["Spanish"]["con_fecha_hasta"] = "";
	$placeHoldersconfiguracion["Spanish"]["con_fecha_hasta"] = "";
	$fieldLabelsconfiguracion["Spanish"]["con_valor"] = "Sin Compensar";
	$fieldToolTipsconfiguracion["Spanish"]["con_valor"] = "";
	$placeHoldersconfiguracion["Spanish"]["con_valor"] = "";
	$fieldLabelsconfiguracion["Spanish"]["con_horas"] = "Horas Extras";
	$fieldToolTipsconfiguracion["Spanish"]["con_horas"] = "";
	$placeHoldersconfiguracion["Spanish"]["con_horas"] = "";
	$fieldLabelsconfiguracion["Spanish"]["con_grupo"] = "Grupo";
	$fieldToolTipsconfiguracion["Spanish"]["con_grupo"] = "";
	$placeHoldersconfiguracion["Spanish"]["con_grupo"] = "";
	if (count($fieldToolTipsconfiguracion["Spanish"]))
		$tdataconfiguracion[".isUseToolTips"] = true;
}


	$tdataconfiguracion[".NCSearch"] = true;



$tdataconfiguracion[".shortTableName"] = "configuracion";
$tdataconfiguracion[".nSecOptions"] = 0;

$tdataconfiguracion[".mainTableOwnerID"] = "";
$tdataconfiguracion[".entityType"] = 0;
$tdataconfiguracion[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataconfiguracion[".strOriginalTableName"] = "public.configuracion";

	



$tdataconfiguracion[".showAddInPopup"] = false;

$tdataconfiguracion[".showEditInPopup"] = false;

$tdataconfiguracion[".showViewInPopup"] = false;

$tdataconfiguracion[".listAjax"] = false;
//	temporary
//$tdataconfiguracion[".listAjax"] = false;

	$tdataconfiguracion[".audit"] = true;

	$tdataconfiguracion[".locking"] = false;


$pages = $tdataconfiguracion[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataconfiguracion[".edit"] = true;
	$tdataconfiguracion[".afterEditAction"] = 0;
	$tdataconfiguracion[".closePopupAfterEdit"] = 1;
	$tdataconfiguracion[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdataconfiguracion[".add"] = true;
$tdataconfiguracion[".afterAddAction"] = 0;
$tdataconfiguracion[".closePopupAfterAdd"] = 1;
$tdataconfiguracion[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdataconfiguracion[".list"] = true;
}



$tdataconfiguracion[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataconfiguracion[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataconfiguracion[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataconfiguracion[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataconfiguracion[".printFriendly"] = true;
}



$tdataconfiguracion[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataconfiguracion[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataconfiguracion[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataconfiguracion[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataconfiguracion[".ajaxCodeSnippetAdded"] = false;

$tdataconfiguracion[".buttonsAdded"] = false;

$tdataconfiguracion[".addPageEvents"] = false;

// use timepicker for search panel
$tdataconfiguracion[".isUseTimeForSearch"] = false;


$tdataconfiguracion[".badgeColor"] = "6B8E23";


$tdataconfiguracion[".allSearchFields"] = array();
$tdataconfiguracion[".filterFields"] = array();
$tdataconfiguracion[".requiredSearchFields"] = array();

$tdataconfiguracion[".googleLikeFields"] = array();
$tdataconfiguracion[".googleLikeFields"][] = "con_cod";
$tdataconfiguracion[".googleLikeFields"][] = "con_fecha_desde";
$tdataconfiguracion[".googleLikeFields"][] = "con_fecha_hasta";
$tdataconfiguracion[".googleLikeFields"][] = "con_valor";
$tdataconfiguracion[".googleLikeFields"][] = "con_horas";
$tdataconfiguracion[".googleLikeFields"][] = "con_grupo";



$tdataconfiguracion[".tableType"] = "list";

$tdataconfiguracion[".printerPageOrientation"] = 0;
$tdataconfiguracion[".nPrinterPageScale"] = 100;

$tdataconfiguracion[".nPrinterSplitRecords"] = 40;

$tdataconfiguracion[".geocodingEnabled"] = false;










$tdataconfiguracion[".pageSize"] = 20;

$tdataconfiguracion[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataconfiguracion[".strOrderBy"] = $tstrOrderBy;

$tdataconfiguracion[".orderindexes"] = array();


$tdataconfiguracion[".sqlHead"] = "SELECT con_cod,  	con_fecha_desde,  	con_fecha_hasta,  	con_valor,  	con_horas,  	con_grupo";
$tdataconfiguracion[".sqlFrom"] = "FROM \"public\".configuracion";
$tdataconfiguracion[".sqlWhereExpr"] = "";
$tdataconfiguracion[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataconfiguracion[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataconfiguracion[".arrGroupsPerPage"] = $arrGPP;

$tdataconfiguracion[".highlightSearchResults"] = true;

$tableKeysconfiguracion = array();
$tableKeysconfiguracion[] = "con_cod";
$tdataconfiguracion[".Keys"] = $tableKeysconfiguracion;


$tdataconfiguracion[".hideMobileList"] = array();




//	con_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "con_cod";
	$fdata["GoodName"] = "con_cod";
	$fdata["ownerTable"] = "public.configuracion";
	$fdata["Label"] = GetFieldLabel("public_configuracion","con_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "con_cod";

		$fdata["sourceSingle"] = "con_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_cod";

	
	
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


	$tdataconfiguracion["con_cod"] = $fdata;
		$tdataconfiguracion[".searchableFields"][] = "con_cod";
//	con_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "con_fecha_desde";
	$fdata["GoodName"] = "con_fecha_desde";
	$fdata["ownerTable"] = "public.configuracion";
	$fdata["Label"] = GetFieldLabel("public_configuracion","con_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "con_fecha_desde";

		$fdata["sourceSingle"] = "con_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_fecha_desde";

	
	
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

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 5;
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


	$tdataconfiguracion["con_fecha_desde"] = $fdata;
		$tdataconfiguracion[".searchableFields"][] = "con_fecha_desde";
//	con_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "con_fecha_hasta";
	$fdata["GoodName"] = "con_fecha_hasta";
	$fdata["ownerTable"] = "public.configuracion";
	$fdata["Label"] = GetFieldLabel("public_configuracion","con_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "con_fecha_hasta";

		$fdata["sourceSingle"] = "con_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_fecha_hasta";

	
	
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

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 5;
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


	$tdataconfiguracion["con_fecha_hasta"] = $fdata;
		$tdataconfiguracion[".searchableFields"][] = "con_fecha_hasta";
//	con_valor
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "con_valor";
	$fdata["GoodName"] = "con_valor";
	$fdata["ownerTable"] = "public.configuracion";
	$fdata["Label"] = GetFieldLabel("public_configuracion","con_valor");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "con_valor";

		$fdata["sourceSingle"] = "con_valor";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_valor";

	
	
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


	$tdataconfiguracion["con_valor"] = $fdata;
		$tdataconfiguracion[".searchableFields"][] = "con_valor";
//	con_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "con_horas";
	$fdata["GoodName"] = "con_horas";
	$fdata["ownerTable"] = "public.configuracion";
	$fdata["Label"] = GetFieldLabel("public_configuracion","con_horas");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "con_horas";

		$fdata["sourceSingle"] = "con_horas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_horas";

	
	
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


	$tdataconfiguracion["con_horas"] = $fdata;
		$tdataconfiguracion[".searchableFields"][] = "con_horas";
//	con_grupo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "con_grupo";
	$fdata["GoodName"] = "con_grupo";
	$fdata["ownerTable"] = "public.configuracion";
	$fdata["Label"] = GetFieldLabel("public_configuracion","con_grupo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "con_grupo";

		$fdata["sourceSingle"] = "con_grupo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_grupo";

	
	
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


	$tdataconfiguracion["con_grupo"] = $fdata;
		$tdataconfiguracion[".searchableFields"][] = "con_grupo";


$tables_data["public.configuracion"]=&$tdataconfiguracion;
$field_labels["public_configuracion"] = &$fieldLabelsconfiguracion;
$fieldToolTips["public_configuracion"] = &$fieldToolTipsconfiguracion;
$placeHolders["public_configuracion"] = &$placeHoldersconfiguracion;
$page_titles["public_configuracion"] = &$pageTitlesconfiguracion;


changeTextControlsToDate( "public.configuracion" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.configuracion"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.configuracion"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_configuracion()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "con_cod,  	con_fecha_desde,  	con_fecha_hasta,  	con_valor,  	con_horas,  	con_grupo";
$proto0["m_strFrom"] = "FROM \"public\".configuracion";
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
	"m_strName" => "con_cod",
	"m_strTable" => "public.configuracion",
	"m_srcTableName" => "public.configuracion"
));

$proto6["m_sql"] = "con_cod";
$proto6["m_srcTableName"] = "public.configuracion";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "con_fecha_desde",
	"m_strTable" => "public.configuracion",
	"m_srcTableName" => "public.configuracion"
));

$proto8["m_sql"] = "con_fecha_desde";
$proto8["m_srcTableName"] = "public.configuracion";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "con_fecha_hasta",
	"m_strTable" => "public.configuracion",
	"m_srcTableName" => "public.configuracion"
));

$proto10["m_sql"] = "con_fecha_hasta";
$proto10["m_srcTableName"] = "public.configuracion";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "con_valor",
	"m_strTable" => "public.configuracion",
	"m_srcTableName" => "public.configuracion"
));

$proto12["m_sql"] = "con_valor";
$proto12["m_srcTableName"] = "public.configuracion";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "con_horas",
	"m_strTable" => "public.configuracion",
	"m_srcTableName" => "public.configuracion"
));

$proto14["m_sql"] = "con_horas";
$proto14["m_srcTableName"] = "public.configuracion";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "con_grupo",
	"m_strTable" => "public.configuracion",
	"m_srcTableName" => "public.configuracion"
));

$proto16["m_sql"] = "con_grupo";
$proto16["m_srcTableName"] = "public.configuracion";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto18=array();
$proto18["m_link"] = "SQLL_MAIN";
			$proto19=array();
$proto19["m_strName"] = "public.configuracion";
$proto19["m_srcTableName"] = "public.configuracion";
$proto19["m_columns"] = array();
$proto19["m_columns"][] = "con_cod";
$proto19["m_columns"][] = "con_fecha_desde";
$proto19["m_columns"][] = "con_fecha_hasta";
$proto19["m_columns"][] = "con_valor";
$proto19["m_columns"][] = "con_horas";
$proto19["m_columns"][] = "con_grupo";
$obj = new SQLTable($proto19);

$proto18["m_table"] = $obj;
$proto18["m_sql"] = "\"public\".configuracion";
$proto18["m_alias"] = "";
$proto18["m_srcTableName"] = "public.configuracion";
$proto20=array();
$proto20["m_sql"] = "";
$proto20["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto20["m_column"]=$obj;
$proto20["m_contained"] = array();
$proto20["m_strCase"] = "";
$proto20["m_havingmode"] = false;
$proto20["m_inBrackets"] = false;
$proto20["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto20);

$proto18["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto18);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.configuracion";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_configuracion = createSqlQuery_configuracion();


	
		;

						

$tdataconfiguracion[".sqlquery"] = $queryData_configuracion;



$tdataconfiguracion[".hasEvents"] = false;

?>