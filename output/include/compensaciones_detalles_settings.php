<?php
$tdatacompensaciones_detalles = array();
$tdatacompensaciones_detalles[".searchableFields"] = array();
$tdatacompensaciones_detalles[".ShortName"] = "compensaciones_detalles";
$tdatacompensaciones_detalles[".OwnerID"] = "";
$tdatacompensaciones_detalles[".OriginalTable"] = "public.compensaciones_detalles";


$tdatacompensaciones_detalles[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatacompensaciones_detalles[".originalPagesByType"] = $tdatacompensaciones_detalles[".pagesByType"];
$tdatacompensaciones_detalles[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatacompensaciones_detalles[".originalPages"] = $tdatacompensaciones_detalles[".pages"];
$tdatacompensaciones_detalles[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"import\":\"import\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatacompensaciones_detalles[".originalDefaultPages"] = $tdatacompensaciones_detalles[".defaultPages"];

//	field labels
$fieldLabelscompensaciones_detalles = array();
$fieldToolTipscompensaciones_detalles = array();
$pageTitlescompensaciones_detalles = array();
$placeHolderscompensaciones_detalles = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelscompensaciones_detalles["Spanish"] = array();
	$fieldToolTipscompensaciones_detalles["Spanish"] = array();
	$placeHolderscompensaciones_detalles["Spanish"] = array();
	$pageTitlescompensaciones_detalles["Spanish"] = array();
	$fieldLabelscompensaciones_detalles["Spanish"]["com_det_cod"] = "Com Det Cod";
	$fieldToolTipscompensaciones_detalles["Spanish"]["com_det_cod"] = "";
	$placeHolderscompensaciones_detalles["Spanish"]["com_det_cod"] = "";
	$fieldLabelscompensaciones_detalles["Spanish"]["com_cod"] = "Com Cod";
	$fieldToolTipscompensaciones_detalles["Spanish"]["com_cod"] = "";
	$placeHolderscompensaciones_detalles["Spanish"]["com_cod"] = "";
	$fieldLabelscompensaciones_detalles["Spanish"]["com_det_fecha"] = "Com Det Fecha";
	$fieldToolTipscompensaciones_detalles["Spanish"]["com_det_fecha"] = "";
	$placeHolderscompensaciones_detalles["Spanish"]["com_det_fecha"] = "";
	$fieldLabelscompensaciones_detalles["Spanish"]["com_det_horas_a_compensar"] = "Horas A Compensar";
	$fieldToolTipscompensaciones_detalles["Spanish"]["com_det_horas_a_compensar"] = "";
	$placeHolderscompensaciones_detalles["Spanish"]["com_det_horas_a_compensar"] = "";
	$fieldLabelscompensaciones_detalles["Spanish"]["com_det_horas_compensadas"] = "Horas Compensadas";
	$fieldToolTipscompensaciones_detalles["Spanish"]["com_det_horas_compensadas"] = "";
	$placeHolderscompensaciones_detalles["Spanish"]["com_det_horas_compensadas"] = "";
	$fieldLabelscompensaciones_detalles["Spanish"]["com_det_horas_restantes"] = "Horas Restantes";
	$fieldToolTipscompensaciones_detalles["Spanish"]["com_det_horas_restantes"] = "";
	$placeHolderscompensaciones_detalles["Spanish"]["com_det_horas_restantes"] = "";
	$fieldLabelscompensaciones_detalles["Spanish"]["com_cod_personal"] = "Com Cod Personal";
	$fieldToolTipscompensaciones_detalles["Spanish"]["com_cod_personal"] = "";
	$placeHolderscompensaciones_detalles["Spanish"]["com_cod_personal"] = "";
	$fieldLabelscompensaciones_detalles["Spanish"]["com_cod_ocurrencia"] = "Com Cod Ocurrencia";
	$fieldToolTipscompensaciones_detalles["Spanish"]["com_cod_ocurrencia"] = "";
	$placeHolderscompensaciones_detalles["Spanish"]["com_cod_ocurrencia"] = "";
	if (count($fieldToolTipscompensaciones_detalles["Spanish"]))
		$tdatacompensaciones_detalles[".isUseToolTips"] = true;
}


	$tdatacompensaciones_detalles[".NCSearch"] = true;



$tdatacompensaciones_detalles[".shortTableName"] = "compensaciones_detalles";
$tdatacompensaciones_detalles[".nSecOptions"] = 0;

$tdatacompensaciones_detalles[".mainTableOwnerID"] = "";
$tdatacompensaciones_detalles[".entityType"] = 0;
$tdatacompensaciones_detalles[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatacompensaciones_detalles[".strOriginalTableName"] = "public.compensaciones_detalles";

	



$tdatacompensaciones_detalles[".showAddInPopup"] = false;

$tdatacompensaciones_detalles[".showEditInPopup"] = false;

$tdatacompensaciones_detalles[".showViewInPopup"] = false;

$tdatacompensaciones_detalles[".listAjax"] = false;
//	temporary
//$tdatacompensaciones_detalles[".listAjax"] = false;

	$tdatacompensaciones_detalles[".audit"] = false;

	$tdatacompensaciones_detalles[".locking"] = false;


$pages = $tdatacompensaciones_detalles[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatacompensaciones_detalles[".edit"] = true;
	$tdatacompensaciones_detalles[".afterEditAction"] = 1;
	$tdatacompensaciones_detalles[".closePopupAfterEdit"] = 1;
	$tdatacompensaciones_detalles[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatacompensaciones_detalles[".add"] = true;
$tdatacompensaciones_detalles[".afterAddAction"] = 1;
$tdatacompensaciones_detalles[".closePopupAfterAdd"] = 1;
$tdatacompensaciones_detalles[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatacompensaciones_detalles[".list"] = true;
}



$tdatacompensaciones_detalles[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatacompensaciones_detalles[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatacompensaciones_detalles[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatacompensaciones_detalles[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatacompensaciones_detalles[".printFriendly"] = true;
}



$tdatacompensaciones_detalles[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatacompensaciones_detalles[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatacompensaciones_detalles[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatacompensaciones_detalles[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatacompensaciones_detalles[".ajaxCodeSnippetAdded"] = false;

$tdatacompensaciones_detalles[".buttonsAdded"] = false;

$tdatacompensaciones_detalles[".addPageEvents"] = false;

// use timepicker for search panel
$tdatacompensaciones_detalles[".isUseTimeForSearch"] = false;


$tdatacompensaciones_detalles[".badgeColor"] = "6DA5C8";


$tdatacompensaciones_detalles[".allSearchFields"] = array();
$tdatacompensaciones_detalles[".filterFields"] = array();
$tdatacompensaciones_detalles[".requiredSearchFields"] = array();

$tdatacompensaciones_detalles[".googleLikeFields"] = array();
$tdatacompensaciones_detalles[".googleLikeFields"][] = "com_det_cod";
$tdatacompensaciones_detalles[".googleLikeFields"][] = "com_cod";
$tdatacompensaciones_detalles[".googleLikeFields"][] = "com_cod_personal";
$tdatacompensaciones_detalles[".googleLikeFields"][] = "com_det_fecha";
$tdatacompensaciones_detalles[".googleLikeFields"][] = "com_det_horas_a_compensar";
$tdatacompensaciones_detalles[".googleLikeFields"][] = "com_det_horas_compensadas";
$tdatacompensaciones_detalles[".googleLikeFields"][] = "com_det_horas_restantes";
$tdatacompensaciones_detalles[".googleLikeFields"][] = "com_cod_ocurrencia";



$tdatacompensaciones_detalles[".tableType"] = "list";

$tdatacompensaciones_detalles[".printerPageOrientation"] = 0;
$tdatacompensaciones_detalles[".nPrinterPageScale"] = 100;

$tdatacompensaciones_detalles[".nPrinterSplitRecords"] = 40;

$tdatacompensaciones_detalles[".geocodingEnabled"] = false;










$tdatacompensaciones_detalles[".pageSize"] = 20;

$tdatacompensaciones_detalles[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatacompensaciones_detalles[".strOrderBy"] = $tstrOrderBy;

$tdatacompensaciones_detalles[".orderindexes"] = array();


$tdatacompensaciones_detalles[".sqlHead"] = "SELECT com_det_cod,  	com_cod,  	com_cod_personal,  	com_det_fecha,  	com_det_horas_a_compensar,  	com_det_horas_compensadas,  	com_det_horas_restantes,  	com_cod_ocurrencia";
$tdatacompensaciones_detalles[".sqlFrom"] = "FROM \"public\".compensaciones_detalles";
$tdatacompensaciones_detalles[".sqlWhereExpr"] = "";
$tdatacompensaciones_detalles[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatacompensaciones_detalles[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatacompensaciones_detalles[".arrGroupsPerPage"] = $arrGPP;

$tdatacompensaciones_detalles[".highlightSearchResults"] = true;

$tableKeyscompensaciones_detalles = array();
$tableKeyscompensaciones_detalles[] = "com_det_cod";
$tdatacompensaciones_detalles[".Keys"] = $tableKeyscompensaciones_detalles;


$tdatacompensaciones_detalles[".hideMobileList"] = array();




//	com_det_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "com_det_cod";
	$fdata["GoodName"] = "com_det_cod";
	$fdata["ownerTable"] = "public.compensaciones_detalles";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_detalles","com_det_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "com_det_cod";

		$fdata["sourceSingle"] = "com_det_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_det_cod";

	
	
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


	$tdatacompensaciones_detalles["com_det_cod"] = $fdata;
		$tdatacompensaciones_detalles[".searchableFields"][] = "com_det_cod";
//	com_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "com_cod";
	$fdata["GoodName"] = "com_cod";
	$fdata["ownerTable"] = "public.compensaciones_detalles";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_detalles","com_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "com_cod";

		$fdata["sourceSingle"] = "com_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_cod";

	
	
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
	$edata["LookupTable"] = "public.compensaciones_completas";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "com_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "com_estado";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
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


	$tdatacompensaciones_detalles["com_cod"] = $fdata;
		$tdatacompensaciones_detalles[".searchableFields"][] = "com_cod";
//	com_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "com_cod_personal";
	$fdata["GoodName"] = "com_cod_personal";
	$fdata["ownerTable"] = "public.compensaciones_detalles";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_detalles","com_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "com_cod_personal";

		$fdata["sourceSingle"] = "com_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_cod_personal";

	
	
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


	$tdatacompensaciones_detalles["com_cod_personal"] = $fdata;
		$tdatacompensaciones_detalles[".searchableFields"][] = "com_cod_personal";
//	com_det_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "com_det_fecha";
	$fdata["GoodName"] = "com_det_fecha";
	$fdata["ownerTable"] = "public.compensaciones_detalles";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_detalles","com_det_fecha");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "com_det_fecha";

		$fdata["sourceSingle"] = "com_det_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_det_fecha";

	
	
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


	$tdatacompensaciones_detalles["com_det_fecha"] = $fdata;
		$tdatacompensaciones_detalles[".searchableFields"][] = "com_det_fecha";
//	com_det_horas_a_compensar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "com_det_horas_a_compensar";
	$fdata["GoodName"] = "com_det_horas_a_compensar";
	$fdata["ownerTable"] = "public.compensaciones_detalles";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_detalles","com_det_horas_a_compensar");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "com_det_horas_a_compensar";

		$fdata["sourceSingle"] = "com_det_horas_a_compensar";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_det_horas_a_compensar";

	
	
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


	$tdatacompensaciones_detalles["com_det_horas_a_compensar"] = $fdata;
		$tdatacompensaciones_detalles[".searchableFields"][] = "com_det_horas_a_compensar";
//	com_det_horas_compensadas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "com_det_horas_compensadas";
	$fdata["GoodName"] = "com_det_horas_compensadas";
	$fdata["ownerTable"] = "public.compensaciones_detalles";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_detalles","com_det_horas_compensadas");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "com_det_horas_compensadas";

		$fdata["sourceSingle"] = "com_det_horas_compensadas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_det_horas_compensadas";

	
	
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


	$tdatacompensaciones_detalles["com_det_horas_compensadas"] = $fdata;
		$tdatacompensaciones_detalles[".searchableFields"][] = "com_det_horas_compensadas";
//	com_det_horas_restantes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "com_det_horas_restantes";
	$fdata["GoodName"] = "com_det_horas_restantes";
	$fdata["ownerTable"] = "public.compensaciones_detalles";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_detalles","com_det_horas_restantes");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "com_det_horas_restantes";

		$fdata["sourceSingle"] = "com_det_horas_restantes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_det_horas_restantes";

	
	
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


	$tdatacompensaciones_detalles["com_det_horas_restantes"] = $fdata;
		$tdatacompensaciones_detalles[".searchableFields"][] = "com_det_horas_restantes";
//	com_cod_ocurrencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "com_cod_ocurrencia";
	$fdata["GoodName"] = "com_cod_ocurrencia";
	$fdata["ownerTable"] = "public.compensaciones_detalles";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_detalles","com_cod_ocurrencia");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "com_cod_ocurrencia";

		$fdata["sourceSingle"] = "com_cod_ocurrencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_cod_ocurrencia";

	
	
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


	$tdatacompensaciones_detalles["com_cod_ocurrencia"] = $fdata;
		$tdatacompensaciones_detalles[".searchableFields"][] = "com_cod_ocurrencia";


$tables_data["public.compensaciones_detalles"]=&$tdatacompensaciones_detalles;
$field_labels["public_compensaciones_detalles"] = &$fieldLabelscompensaciones_detalles;
$fieldToolTips["public_compensaciones_detalles"] = &$fieldToolTipscompensaciones_detalles;
$placeHolders["public_compensaciones_detalles"] = &$placeHolderscompensaciones_detalles;
$page_titles["public_compensaciones_detalles"] = &$pageTitlescompensaciones_detalles;


changeTextControlsToDate( "public.compensaciones_detalles" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.compensaciones_detalles"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.compensaciones_detalles"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.compensaciones_completas";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.compensaciones_completas";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "compensaciones_completas";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.compensaciones_detalles"][0] = $masterParams;
				$masterTablesData["public.compensaciones_detalles"][0]["masterKeys"] = array();
	$masterTablesData["public.compensaciones_detalles"][0]["masterKeys"][]="com_cod";
				$masterTablesData["public.compensaciones_detalles"][0]["detailKeys"] = array();
	$masterTablesData["public.compensaciones_detalles"][0]["detailKeys"][]="com_cod";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_compensaciones_detalles()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "com_det_cod,  	com_cod,  	com_cod_personal,  	com_det_fecha,  	com_det_horas_a_compensar,  	com_det_horas_compensadas,  	com_det_horas_restantes,  	com_cod_ocurrencia";
$proto0["m_strFrom"] = "FROM \"public\".compensaciones_detalles";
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
	"m_strName" => "com_det_cod",
	"m_strTable" => "public.compensaciones_detalles",
	"m_srcTableName" => "public.compensaciones_detalles"
));

$proto6["m_sql"] = "com_det_cod";
$proto6["m_srcTableName"] = "public.compensaciones_detalles";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "com_cod",
	"m_strTable" => "public.compensaciones_detalles",
	"m_srcTableName" => "public.compensaciones_detalles"
));

$proto8["m_sql"] = "com_cod";
$proto8["m_srcTableName"] = "public.compensaciones_detalles";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "com_cod_personal",
	"m_strTable" => "public.compensaciones_detalles",
	"m_srcTableName" => "public.compensaciones_detalles"
));

$proto10["m_sql"] = "com_cod_personal";
$proto10["m_srcTableName"] = "public.compensaciones_detalles";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "com_det_fecha",
	"m_strTable" => "public.compensaciones_detalles",
	"m_srcTableName" => "public.compensaciones_detalles"
));

$proto12["m_sql"] = "com_det_fecha";
$proto12["m_srcTableName"] = "public.compensaciones_detalles";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "com_det_horas_a_compensar",
	"m_strTable" => "public.compensaciones_detalles",
	"m_srcTableName" => "public.compensaciones_detalles"
));

$proto14["m_sql"] = "com_det_horas_a_compensar";
$proto14["m_srcTableName"] = "public.compensaciones_detalles";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "com_det_horas_compensadas",
	"m_strTable" => "public.compensaciones_detalles",
	"m_srcTableName" => "public.compensaciones_detalles"
));

$proto16["m_sql"] = "com_det_horas_compensadas";
$proto16["m_srcTableName"] = "public.compensaciones_detalles";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "com_det_horas_restantes",
	"m_strTable" => "public.compensaciones_detalles",
	"m_srcTableName" => "public.compensaciones_detalles"
));

$proto18["m_sql"] = "com_det_horas_restantes";
$proto18["m_srcTableName"] = "public.compensaciones_detalles";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "com_cod_ocurrencia",
	"m_strTable" => "public.compensaciones_detalles",
	"m_srcTableName" => "public.compensaciones_detalles"
));

$proto20["m_sql"] = "com_cod_ocurrencia";
$proto20["m_srcTableName"] = "public.compensaciones_detalles";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto22=array();
$proto22["m_link"] = "SQLL_MAIN";
			$proto23=array();
$proto23["m_strName"] = "public.compensaciones_detalles";
$proto23["m_srcTableName"] = "public.compensaciones_detalles";
$proto23["m_columns"] = array();
$proto23["m_columns"][] = "com_det_cod";
$proto23["m_columns"][] = "com_cod";
$proto23["m_columns"][] = "com_cod_personal";
$proto23["m_columns"][] = "com_det_fecha";
$proto23["m_columns"][] = "com_det_horas_a_compensar";
$proto23["m_columns"][] = "com_det_horas_compensadas";
$proto23["m_columns"][] = "com_det_horas_restantes";
$proto23["m_columns"][] = "com_cod_ocurrencia";
$obj = new SQLTable($proto23);

$proto22["m_table"] = $obj;
$proto22["m_sql"] = "\"public\".compensaciones_detalles";
$proto22["m_alias"] = "";
$proto22["m_srcTableName"] = "public.compensaciones_detalles";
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
$proto0["m_srcTableName"]="public.compensaciones_detalles";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_compensaciones_detalles = createSqlQuery_compensaciones_detalles();


	
		;

								

$tdatacompensaciones_detalles[".sqlquery"] = $queryData_compensaciones_detalles;



$tdatacompensaciones_detalles[".hasEvents"] = false;

?>