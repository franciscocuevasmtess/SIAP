<?php
$tdatatolerancias_especiales = array();
$tdatatolerancias_especiales[".searchableFields"] = array();
$tdatatolerancias_especiales[".ShortName"] = "tolerancias_especiales";
$tdatatolerancias_especiales[".OwnerID"] = "";
$tdatatolerancias_especiales[".OriginalTable"] = "public.tolerancias_especiales";


$tdatatolerancias_especiales[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatatolerancias_especiales[".originalPagesByType"] = $tdatatolerancias_especiales[".pagesByType"];
$tdatatolerancias_especiales[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatatolerancias_especiales[".originalPages"] = $tdatatolerancias_especiales[".pages"];
$tdatatolerancias_especiales[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatatolerancias_especiales[".originalDefaultPages"] = $tdatatolerancias_especiales[".defaultPages"];

//	field labels
$fieldLabelstolerancias_especiales = array();
$fieldToolTipstolerancias_especiales = array();
$pageTitlestolerancias_especiales = array();
$placeHolderstolerancias_especiales = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelstolerancias_especiales["Spanish"] = array();
	$fieldToolTipstolerancias_especiales["Spanish"] = array();
	$placeHolderstolerancias_especiales["Spanish"] = array();
	$pageTitlestolerancias_especiales["Spanish"] = array();
	$fieldLabelstolerancias_especiales["Spanish"]["tol_cod"] = "Tol Cod";
	$fieldToolTipstolerancias_especiales["Spanish"]["tol_cod"] = "";
	$placeHolderstolerancias_especiales["Spanish"]["tol_cod"] = "";
	$fieldLabelstolerancias_especiales["Spanish"]["tol_descripcion"] = "Descripción";
	$fieldToolTipstolerancias_especiales["Spanish"]["tol_descripcion"] = "";
	$placeHolderstolerancias_especiales["Spanish"]["tol_descripcion"] = "";
	$fieldLabelstolerancias_especiales["Spanish"]["tol_tiempo"] = "Tolerancia Extra";
	$fieldToolTipstolerancias_especiales["Spanish"]["tol_tiempo"] = "";
	$placeHolderstolerancias_especiales["Spanish"]["tol_tiempo"] = "";
	$fieldLabelstolerancias_especiales["Spanish"]["tol_cod_personal"] = "Funcionario";
	$fieldToolTipstolerancias_especiales["Spanish"]["tol_cod_personal"] = "";
	$placeHolderstolerancias_especiales["Spanish"]["tol_cod_personal"] = "";
	$fieldLabelstolerancias_especiales["Spanish"]["tol_fecha_desde"] = "Fecha Desde";
	$fieldToolTipstolerancias_especiales["Spanish"]["tol_fecha_desde"] = "";
	$placeHolderstolerancias_especiales["Spanish"]["tol_fecha_desde"] = "";
	$fieldLabelstolerancias_especiales["Spanish"]["tol_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipstolerancias_especiales["Spanish"]["tol_fecha_hasta"] = "";
	$placeHolderstolerancias_especiales["Spanish"]["tol_fecha_hasta"] = "";
	$fieldLabelstolerancias_especiales["Spanish"]["tol_tipo"] = "Tipo";
	$fieldToolTipstolerancias_especiales["Spanish"]["tol_tipo"] = "";
	$placeHolderstolerancias_especiales["Spanish"]["tol_tipo"] = "";
	$fieldLabelstolerancias_especiales["Spanish"]["tol_sed_cod"] = "Sede";
	$fieldToolTipstolerancias_especiales["Spanish"]["tol_sed_cod"] = "";
	$placeHolderstolerancias_especiales["Spanish"]["tol_sed_cod"] = "";
	if (count($fieldToolTipstolerancias_especiales["Spanish"]))
		$tdatatolerancias_especiales[".isUseToolTips"] = true;
}


	$tdatatolerancias_especiales[".NCSearch"] = true;



$tdatatolerancias_especiales[".shortTableName"] = "tolerancias_especiales";
$tdatatolerancias_especiales[".nSecOptions"] = 0;

$tdatatolerancias_especiales[".mainTableOwnerID"] = "";
$tdatatolerancias_especiales[".entityType"] = 0;
$tdatatolerancias_especiales[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatatolerancias_especiales[".strOriginalTableName"] = "public.tolerancias_especiales";

	



$tdatatolerancias_especiales[".showAddInPopup"] = false;

$tdatatolerancias_especiales[".showEditInPopup"] = false;

$tdatatolerancias_especiales[".showViewInPopup"] = false;

$tdatatolerancias_especiales[".listAjax"] = false;
//	temporary
//$tdatatolerancias_especiales[".listAjax"] = false;

	$tdatatolerancias_especiales[".audit"] = true;

	$tdatatolerancias_especiales[".locking"] = false;


$pages = $tdatatolerancias_especiales[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatatolerancias_especiales[".edit"] = true;
	$tdatatolerancias_especiales[".afterEditAction"] = 0;
	$tdatatolerancias_especiales[".closePopupAfterEdit"] = 1;
	$tdatatolerancias_especiales[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatatolerancias_especiales[".add"] = true;
$tdatatolerancias_especiales[".afterAddAction"] = 0;
$tdatatolerancias_especiales[".closePopupAfterAdd"] = 1;
$tdatatolerancias_especiales[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatatolerancias_especiales[".list"] = true;
}



$tdatatolerancias_especiales[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatatolerancias_especiales[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatatolerancias_especiales[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatatolerancias_especiales[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatatolerancias_especiales[".printFriendly"] = true;
}



$tdatatolerancias_especiales[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatatolerancias_especiales[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatatolerancias_especiales[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatatolerancias_especiales[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatatolerancias_especiales[".ajaxCodeSnippetAdded"] = false;

$tdatatolerancias_especiales[".buttonsAdded"] = false;

$tdatatolerancias_especiales[".addPageEvents"] = true;

// use timepicker for search panel
$tdatatolerancias_especiales[".isUseTimeForSearch"] = true;


$tdatatolerancias_especiales[".badgeColor"] = "9ACD32";


$tdatatolerancias_especiales[".allSearchFields"] = array();
$tdatatolerancias_especiales[".filterFields"] = array();
$tdatatolerancias_especiales[".requiredSearchFields"] = array();

$tdatatolerancias_especiales[".googleLikeFields"] = array();
$tdatatolerancias_especiales[".googleLikeFields"][] = "tol_cod";
$tdatatolerancias_especiales[".googleLikeFields"][] = "tol_descripcion";
$tdatatolerancias_especiales[".googleLikeFields"][] = "tol_tiempo";
$tdatatolerancias_especiales[".googleLikeFields"][] = "tol_cod_personal";
$tdatatolerancias_especiales[".googleLikeFields"][] = "tol_fecha_desde";
$tdatatolerancias_especiales[".googleLikeFields"][] = "tol_fecha_hasta";
$tdatatolerancias_especiales[".googleLikeFields"][] = "tol_tipo";
$tdatatolerancias_especiales[".googleLikeFields"][] = "tol_sed_cod";



$tdatatolerancias_especiales[".tableType"] = "list";

$tdatatolerancias_especiales[".printerPageOrientation"] = 0;
$tdatatolerancias_especiales[".nPrinterPageScale"] = 100;

$tdatatolerancias_especiales[".nPrinterSplitRecords"] = 40;

$tdatatolerancias_especiales[".geocodingEnabled"] = false;










$tdatatolerancias_especiales[".pageSize"] = 20;

$tdatatolerancias_especiales[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatatolerancias_especiales[".strOrderBy"] = $tstrOrderBy;

$tdatatolerancias_especiales[".orderindexes"] = array();


$tdatatolerancias_especiales[".sqlHead"] = "SELECT tol_cod,  	tol_descripcion,  	tol_tiempo,  	tol_cod_personal,  	tol_fecha_desde,  	tol_fecha_hasta,  	tol_tipo,  	tol_sed_cod";
$tdatatolerancias_especiales[".sqlFrom"] = "FROM \"public\".tolerancias_especiales";
$tdatatolerancias_especiales[".sqlWhereExpr"] = "";
$tdatatolerancias_especiales[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatolerancias_especiales[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatolerancias_especiales[".arrGroupsPerPage"] = $arrGPP;

$tdatatolerancias_especiales[".highlightSearchResults"] = true;

$tableKeystolerancias_especiales = array();
$tableKeystolerancias_especiales[] = "tol_cod";
$tdatatolerancias_especiales[".Keys"] = $tableKeystolerancias_especiales;


$tdatatolerancias_especiales[".hideMobileList"] = array();




//	tol_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tol_cod";
	$fdata["GoodName"] = "tol_cod";
	$fdata["ownerTable"] = "public.tolerancias_especiales";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_especiales","tol_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "tol_cod";

		$fdata["sourceSingle"] = "tol_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_cod";

	
	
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


	$tdatatolerancias_especiales["tol_cod"] = $fdata;
		$tdatatolerancias_especiales[".searchableFields"][] = "tol_cod";
//	tol_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tol_descripcion";
	$fdata["GoodName"] = "tol_descripcion";
	$fdata["ownerTable"] = "public.tolerancias_especiales";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_especiales","tol_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tol_descripcion";

		$fdata["sourceSingle"] = "tol_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=255";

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


	$tdatatolerancias_especiales["tol_descripcion"] = $fdata;
		$tdatatolerancias_especiales[".searchableFields"][] = "tol_descripcion";
//	tol_tiempo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tol_tiempo";
	$fdata["GoodName"] = "tol_tiempo";
	$fdata["ownerTable"] = "public.tolerancias_especiales";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_especiales","tol_tiempo");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "tol_tiempo";

		$fdata["sourceSingle"] = "tol_tiempo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_tiempo";

	
	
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


	$tdatatolerancias_especiales["tol_tiempo"] = $fdata;
		$tdatatolerancias_especiales[".searchableFields"][] = "tol_tiempo";
//	tol_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "tol_cod_personal";
	$fdata["GoodName"] = "tol_cod_personal";
	$fdata["ownerTable"] = "public.tolerancias_especiales";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_especiales","tol_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tol_cod_personal";

		$fdata["sourceSingle"] = "tol_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_cod_personal";

	
	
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
	$edata["LinkFieldType"] = 3;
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


	$tdatatolerancias_especiales["tol_cod_personal"] = $fdata;
		$tdatatolerancias_especiales[".searchableFields"][] = "tol_cod_personal";
//	tol_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "tol_fecha_desde";
	$fdata["GoodName"] = "tol_fecha_desde";
	$fdata["ownerTable"] = "public.tolerancias_especiales";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_especiales","tol_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "tol_fecha_desde";

		$fdata["sourceSingle"] = "tol_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_fecha_desde";

	
	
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


	$tdatatolerancias_especiales["tol_fecha_desde"] = $fdata;
		$tdatatolerancias_especiales[".searchableFields"][] = "tol_fecha_desde";
//	tol_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "tol_fecha_hasta";
	$fdata["GoodName"] = "tol_fecha_hasta";
	$fdata["ownerTable"] = "public.tolerancias_especiales";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_especiales","tol_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "tol_fecha_hasta";

		$fdata["sourceSingle"] = "tol_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_fecha_hasta";

	
	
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


	$tdatatolerancias_especiales["tol_fecha_hasta"] = $fdata;
		$tdatatolerancias_especiales[".searchableFields"][] = "tol_fecha_hasta";
//	tol_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "tol_tipo";
	$fdata["GoodName"] = "tol_tipo";
	$fdata["ownerTable"] = "public.tolerancias_especiales";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_especiales","tol_tipo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tol_tipo";

		$fdata["sourceSingle"] = "tol_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_tipo";

	
	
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
	$edata["LookupTable"] = "public.referenciales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 4;

		$edata["HorizontalLookup"] = true;

		
	$edata["LinkField"] = "ref_valor";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "ref_descripcion";

				$edata["LookupWhereCode"] = true;


	
	$edata["LookupOrderBy"] = "ref_descripcion";

	
	
	
	

	
	
	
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


	$tdatatolerancias_especiales["tol_tipo"] = $fdata;
		$tdatatolerancias_especiales[".searchableFields"][] = "tol_tipo";
//	tol_sed_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "tol_sed_cod";
	$fdata["GoodName"] = "tol_sed_cod";
	$fdata["ownerTable"] = "public.tolerancias_especiales";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_especiales","tol_sed_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tol_sed_cod";

		$fdata["sourceSingle"] = "tol_sed_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_sed_cod";

	
	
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
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.sedes";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "sed_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "sed_descripcion";

	

	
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


	$tdatatolerancias_especiales["tol_sed_cod"] = $fdata;
		$tdatatolerancias_especiales[".searchableFields"][] = "tol_sed_cod";


$tables_data["public.tolerancias_especiales"]=&$tdatatolerancias_especiales;
$field_labels["public_tolerancias_especiales"] = &$fieldLabelstolerancias_especiales;
$fieldToolTips["public_tolerancias_especiales"] = &$fieldToolTipstolerancias_especiales;
$placeHolders["public_tolerancias_especiales"] = &$placeHolderstolerancias_especiales;
$page_titles["public_tolerancias_especiales"] = &$pageTitlestolerancias_especiales;


changeTextControlsToDate( "public.tolerancias_especiales" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.tolerancias_especiales"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.tolerancias_especiales"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.tolerancias_especiales"][0] = $masterParams;
				$masterTablesData["public.tolerancias_especiales"][0]["masterKeys"] = array();
	$masterTablesData["public.tolerancias_especiales"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.tolerancias_especiales"][0]["detailKeys"] = array();
	$masterTablesData["public.tolerancias_especiales"][0]["detailKeys"][]="tol_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_tolerancias_especiales()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tol_cod,  	tol_descripcion,  	tol_tiempo,  	tol_cod_personal,  	tol_fecha_desde,  	tol_fecha_hasta,  	tol_tipo,  	tol_sed_cod";
$proto0["m_strFrom"] = "FROM \"public\".tolerancias_especiales";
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
	"m_strName" => "tol_cod",
	"m_strTable" => "public.tolerancias_especiales",
	"m_srcTableName" => "public.tolerancias_especiales"
));

$proto6["m_sql"] = "tol_cod";
$proto6["m_srcTableName"] = "public.tolerancias_especiales";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_descripcion",
	"m_strTable" => "public.tolerancias_especiales",
	"m_srcTableName" => "public.tolerancias_especiales"
));

$proto8["m_sql"] = "tol_descripcion";
$proto8["m_srcTableName"] = "public.tolerancias_especiales";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_tiempo",
	"m_strTable" => "public.tolerancias_especiales",
	"m_srcTableName" => "public.tolerancias_especiales"
));

$proto10["m_sql"] = "tol_tiempo";
$proto10["m_srcTableName"] = "public.tolerancias_especiales";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_cod_personal",
	"m_strTable" => "public.tolerancias_especiales",
	"m_srcTableName" => "public.tolerancias_especiales"
));

$proto12["m_sql"] = "tol_cod_personal";
$proto12["m_srcTableName"] = "public.tolerancias_especiales";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_fecha_desde",
	"m_strTable" => "public.tolerancias_especiales",
	"m_srcTableName" => "public.tolerancias_especiales"
));

$proto14["m_sql"] = "tol_fecha_desde";
$proto14["m_srcTableName"] = "public.tolerancias_especiales";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_fecha_hasta",
	"m_strTable" => "public.tolerancias_especiales",
	"m_srcTableName" => "public.tolerancias_especiales"
));

$proto16["m_sql"] = "tol_fecha_hasta";
$proto16["m_srcTableName"] = "public.tolerancias_especiales";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_tipo",
	"m_strTable" => "public.tolerancias_especiales",
	"m_srcTableName" => "public.tolerancias_especiales"
));

$proto18["m_sql"] = "tol_tipo";
$proto18["m_srcTableName"] = "public.tolerancias_especiales";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_sed_cod",
	"m_strTable" => "public.tolerancias_especiales",
	"m_srcTableName" => "public.tolerancias_especiales"
));

$proto20["m_sql"] = "tol_sed_cod";
$proto20["m_srcTableName"] = "public.tolerancias_especiales";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto22=array();
$proto22["m_link"] = "SQLL_MAIN";
			$proto23=array();
$proto23["m_strName"] = "public.tolerancias_especiales";
$proto23["m_srcTableName"] = "public.tolerancias_especiales";
$proto23["m_columns"] = array();
$proto23["m_columns"][] = "tol_cod";
$proto23["m_columns"][] = "tol_descripcion";
$proto23["m_columns"][] = "tol_tiempo";
$proto23["m_columns"][] = "tol_cod_personal";
$proto23["m_columns"][] = "tol_fecha_desde";
$proto23["m_columns"][] = "tol_fecha_hasta";
$proto23["m_columns"][] = "tol_tipo";
$proto23["m_columns"][] = "tol_sed_cod";
$obj = new SQLTable($proto23);

$proto22["m_table"] = $obj;
$proto22["m_sql"] = "\"public\".tolerancias_especiales";
$proto22["m_alias"] = "";
$proto22["m_srcTableName"] = "public.tolerancias_especiales";
$proto24=array();
$proto24["m_sql"] = "";
$proto24["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto24["m_column"]=$obj;
$proto24["m_contained"] = array();
$proto24["m_strCase"] = "";
$proto24["m_havingmode"] = false;
$proto24["m_inBrackets"] = false;
$proto24["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto24);

$proto22["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto22);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.tolerancias_especiales";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tolerancias_especiales = createSqlQuery_tolerancias_especiales();


	
		;

								

$tdatatolerancias_especiales[".sqlquery"] = $queryData_tolerancias_especiales;



include_once(getabspath("include/tolerancias_especiales_events.php"));
$tdatatolerancias_especiales[".hasEvents"] = true;

?>