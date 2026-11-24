<?php
$tdatacompensaciones = array();
$tdatacompensaciones[".searchableFields"] = array();
$tdatacompensaciones[".ShortName"] = "compensaciones";
$tdatacompensaciones[".OwnerID"] = "";
$tdatacompensaciones[".OriginalTable"] = "public.compensaciones";


$tdatacompensaciones[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatacompensaciones[".originalPagesByType"] = $tdatacompensaciones[".pagesByType"];
$tdatacompensaciones[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatacompensaciones[".originalPages"] = $tdatacompensaciones[".pages"];
$tdatacompensaciones[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"list\":\"list\",\"print\":\"print1\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatacompensaciones[".originalDefaultPages"] = $tdatacompensaciones[".defaultPages"];

//	field labels
$fieldLabelscompensaciones = array();
$fieldToolTipscompensaciones = array();
$pageTitlescompensaciones = array();
$placeHolderscompensaciones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelscompensaciones["Spanish"] = array();
	$fieldToolTipscompensaciones["Spanish"] = array();
	$placeHolderscompensaciones["Spanish"] = array();
	$pageTitlescompensaciones["Spanish"] = array();
	$fieldLabelscompensaciones["Spanish"]["com_cod"] = "Com Cod";
	$fieldToolTipscompensaciones["Spanish"]["com_cod"] = "";
	$placeHolderscompensaciones["Spanish"]["com_cod"] = "";
	$fieldLabelscompensaciones["Spanish"]["com_cod_ocurrencia"] = "Com Cod Ocurrencia";
	$fieldToolTipscompensaciones["Spanish"]["com_cod_ocurrencia"] = "";
	$placeHolderscompensaciones["Spanish"]["com_cod_ocurrencia"] = "";
	$fieldLabelscompensaciones["Spanish"]["com_cod_personal"] = "Com Cod Personal";
	$fieldToolTipscompensaciones["Spanish"]["com_cod_personal"] = "";
	$placeHolderscompensaciones["Spanish"]["com_cod_personal"] = "";
	$fieldLabelscompensaciones["Spanish"]["com_fecha"] = "Fecha";
	$fieldToolTipscompensaciones["Spanish"]["com_fecha"] = "";
	$placeHolderscompensaciones["Spanish"]["com_fecha"] = "";
	$fieldLabelscompensaciones["Spanish"]["com_cantidad_horas"] = "Cantidad de Horas por Compensar";
	$fieldToolTipscompensaciones["Spanish"]["com_cantidad_horas"] = "";
	$placeHolderscompensaciones["Spanish"]["com_cantidad_horas"] = "";
	$fieldLabelscompensaciones["Spanish"]["com_fecha_inicio"] = "Fecha Inicio";
	$fieldToolTipscompensaciones["Spanish"]["com_fecha_inicio"] = "";
	$placeHolderscompensaciones["Spanish"]["com_fecha_inicio"] = "";
	$fieldLabelscompensaciones["Spanish"]["com_fecha_fin"] = "Fecha Fin";
	$fieldToolTipscompensaciones["Spanish"]["com_fecha_fin"] = "";
	$placeHolderscompensaciones["Spanish"]["com_fecha_fin"] = "";
	$fieldLabelscompensaciones["Spanish"]["com_orden"] = "Com Orden";
	$fieldToolTipscompensaciones["Spanish"]["com_orden"] = "";
	$placeHolderscompensaciones["Spanish"]["com_orden"] = "";
	if (count($fieldToolTipscompensaciones["Spanish"]))
		$tdatacompensaciones[".isUseToolTips"] = true;
}


	$tdatacompensaciones[".NCSearch"] = true;



$tdatacompensaciones[".shortTableName"] = "compensaciones";
$tdatacompensaciones[".nSecOptions"] = 0;

$tdatacompensaciones[".mainTableOwnerID"] = "";
$tdatacompensaciones[".entityType"] = 0;
$tdatacompensaciones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatacompensaciones[".strOriginalTableName"] = "public.compensaciones";

	



$tdatacompensaciones[".showAddInPopup"] = false;

$tdatacompensaciones[".showEditInPopup"] = false;

$tdatacompensaciones[".showViewInPopup"] = false;

$tdatacompensaciones[".listAjax"] = false;
//	temporary
//$tdatacompensaciones[".listAjax"] = false;

	$tdatacompensaciones[".audit"] = true;

	$tdatacompensaciones[".locking"] = false;


$pages = $tdatacompensaciones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatacompensaciones[".edit"] = true;
	$tdatacompensaciones[".afterEditAction"] = 0;
	$tdatacompensaciones[".closePopupAfterEdit"] = 1;
	$tdatacompensaciones[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatacompensaciones[".add"] = true;
$tdatacompensaciones[".afterAddAction"] = 0;
$tdatacompensaciones[".closePopupAfterAdd"] = 1;
$tdatacompensaciones[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatacompensaciones[".list"] = true;
}



$tdatacompensaciones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatacompensaciones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatacompensaciones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatacompensaciones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatacompensaciones[".printFriendly"] = true;
}



$tdatacompensaciones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatacompensaciones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatacompensaciones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatacompensaciones[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdatacompensaciones[".ajaxCodeSnippetAdded"] = false;

$tdatacompensaciones[".buttonsAdded"] = false;

$tdatacompensaciones[".addPageEvents"] = false;

// use timepicker for search panel
$tdatacompensaciones[".isUseTimeForSearch"] = false;


$tdatacompensaciones[".badgeColor"] = "CFAE83";


$tdatacompensaciones[".allSearchFields"] = array();
$tdatacompensaciones[".filterFields"] = array();
$tdatacompensaciones[".requiredSearchFields"] = array();

$tdatacompensaciones[".googleLikeFields"] = array();
$tdatacompensaciones[".googleLikeFields"][] = "com_cod";
$tdatacompensaciones[".googleLikeFields"][] = "com_cod_ocurrencia";
$tdatacompensaciones[".googleLikeFields"][] = "com_cod_personal";
$tdatacompensaciones[".googleLikeFields"][] = "com_fecha";
$tdatacompensaciones[".googleLikeFields"][] = "com_cantidad_horas";
$tdatacompensaciones[".googleLikeFields"][] = "com_fecha_inicio";
$tdatacompensaciones[".googleLikeFields"][] = "com_fecha_fin";
$tdatacompensaciones[".googleLikeFields"][] = "com_orden";



$tdatacompensaciones[".tableType"] = "list";

$tdatacompensaciones[".printerPageOrientation"] = 0;
$tdatacompensaciones[".nPrinterPageScale"] = 100;

$tdatacompensaciones[".nPrinterSplitRecords"] = 40;

$tdatacompensaciones[".geocodingEnabled"] = false;










$tdatacompensaciones[".pageSize"] = 20;

$tdatacompensaciones[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatacompensaciones[".strOrderBy"] = $tstrOrderBy;

$tdatacompensaciones[".orderindexes"] = array();


$tdatacompensaciones[".sqlHead"] = "SELECT com_cod,  	com_cod_ocurrencia,  	com_cod_personal,  	com_fecha,  	com_cantidad_horas,  	com_fecha_inicio,  	com_fecha_fin,  	com_orden";
$tdatacompensaciones[".sqlFrom"] = "FROM \"public\".compensaciones";
$tdatacompensaciones[".sqlWhereExpr"] = "";
$tdatacompensaciones[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatacompensaciones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatacompensaciones[".arrGroupsPerPage"] = $arrGPP;

$tdatacompensaciones[".highlightSearchResults"] = true;

$tableKeyscompensaciones = array();
$tableKeyscompensaciones[] = "com_cod";
$tdatacompensaciones[".Keys"] = $tableKeyscompensaciones;


$tdatacompensaciones[".hideMobileList"] = array();




//	com_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "com_cod";
	$fdata["GoodName"] = "com_cod";
	$fdata["ownerTable"] = "public.compensaciones";
	$fdata["Label"] = GetFieldLabel("public_compensaciones","com_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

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


	$tdatacompensaciones["com_cod"] = $fdata;
		$tdatacompensaciones[".searchableFields"][] = "com_cod";
//	com_cod_ocurrencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "com_cod_ocurrencia";
	$fdata["GoodName"] = "com_cod_ocurrencia";
	$fdata["ownerTable"] = "public.compensaciones";
	$fdata["Label"] = GetFieldLabel("public_compensaciones","com_cod_ocurrencia");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.ocurrencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "ocu_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "ocu_cod";

	

	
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


	$tdatacompensaciones["com_cod_ocurrencia"] = $fdata;
		$tdatacompensaciones[".searchableFields"][] = "com_cod_ocurrencia";
//	com_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "com_cod_personal";
	$fdata["GoodName"] = "com_cod_personal";
	$fdata["ownerTable"] = "public.compensaciones";
	$fdata["Label"] = GetFieldLabel("public_compensaciones","com_cod_personal");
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
	$edata["LinkFieldType"] = 3;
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


	$tdatacompensaciones["com_cod_personal"] = $fdata;
		$tdatacompensaciones[".searchableFields"][] = "com_cod_personal";
//	com_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "com_fecha";
	$fdata["GoodName"] = "com_fecha";
	$fdata["ownerTable"] = "public.compensaciones";
	$fdata["Label"] = GetFieldLabel("public_compensaciones","com_fecha");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "com_fecha";

		$fdata["sourceSingle"] = "com_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_fecha";

	
	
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


	$tdatacompensaciones["com_fecha"] = $fdata;
		$tdatacompensaciones[".searchableFields"][] = "com_fecha";
//	com_cantidad_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "com_cantidad_horas";
	$fdata["GoodName"] = "com_cantidad_horas";
	$fdata["ownerTable"] = "public.compensaciones";
	$fdata["Label"] = GetFieldLabel("public_compensaciones","com_cantidad_horas");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "com_cantidad_horas";

		$fdata["sourceSingle"] = "com_cantidad_horas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_cantidad_horas";

	
	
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


	$tdatacompensaciones["com_cantidad_horas"] = $fdata;
		$tdatacompensaciones[".searchableFields"][] = "com_cantidad_horas";
//	com_fecha_inicio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "com_fecha_inicio";
	$fdata["GoodName"] = "com_fecha_inicio";
	$fdata["ownerTable"] = "public.compensaciones";
	$fdata["Label"] = GetFieldLabel("public_compensaciones","com_fecha_inicio");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "com_fecha_inicio";

		$fdata["sourceSingle"] = "com_fecha_inicio";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_fecha_inicio";

	
	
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


	$tdatacompensaciones["com_fecha_inicio"] = $fdata;
		$tdatacompensaciones[".searchableFields"][] = "com_fecha_inicio";
//	com_fecha_fin
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "com_fecha_fin";
	$fdata["GoodName"] = "com_fecha_fin";
	$fdata["ownerTable"] = "public.compensaciones";
	$fdata["Label"] = GetFieldLabel("public_compensaciones","com_fecha_fin");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "com_fecha_fin";

		$fdata["sourceSingle"] = "com_fecha_fin";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_fecha_fin";

	
	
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


	$tdatacompensaciones["com_fecha_fin"] = $fdata;
		$tdatacompensaciones[".searchableFields"][] = "com_fecha_fin";
//	com_orden
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "com_orden";
	$fdata["GoodName"] = "com_orden";
	$fdata["ownerTable"] = "public.compensaciones";
	$fdata["Label"] = GetFieldLabel("public_compensaciones","com_orden");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "com_orden";

		$fdata["sourceSingle"] = "com_orden";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "com_orden";

	
	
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


	$tdatacompensaciones["com_orden"] = $fdata;
		$tdatacompensaciones[".searchableFields"][] = "com_orden";


$tables_data["public.compensaciones"]=&$tdatacompensaciones;
$field_labels["public_compensaciones"] = &$fieldLabelscompensaciones;
$fieldToolTips["public_compensaciones"] = &$fieldToolTipscompensaciones;
$placeHolders["public_compensaciones"] = &$placeHolderscompensaciones;
$page_titles["public_compensaciones"] = &$pageTitlescompensaciones;


changeTextControlsToDate( "public.compensaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.compensaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.compensaciones"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.compensaciones"][0] = $masterParams;
				$masterTablesData["public.compensaciones"][0]["masterKeys"] = array();
	$masterTablesData["public.compensaciones"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.compensaciones"][0]["detailKeys"] = array();
	$masterTablesData["public.compensaciones"][0]["detailKeys"][]="com_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.ocurrencias";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.ocurrencias";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "ocurrencias";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.compensaciones"][1] = $masterParams;
				$masterTablesData["public.compensaciones"][1]["masterKeys"] = array();
	$masterTablesData["public.compensaciones"][1]["masterKeys"][]="ocu_cod";
				$masterTablesData["public.compensaciones"][1]["detailKeys"] = array();
	$masterTablesData["public.compensaciones"][1]["detailKeys"][]="com_cod_ocurrencia";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_compensaciones()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "com_cod,  	com_cod_ocurrencia,  	com_cod_personal,  	com_fecha,  	com_cantidad_horas,  	com_fecha_inicio,  	com_fecha_fin,  	com_orden";
$proto0["m_strFrom"] = "FROM \"public\".compensaciones";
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
	"m_strName" => "com_cod",
	"m_strTable" => "public.compensaciones",
	"m_srcTableName" => "public.compensaciones"
));

$proto6["m_sql"] = "com_cod";
$proto6["m_srcTableName"] = "public.compensaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "com_cod_ocurrencia",
	"m_strTable" => "public.compensaciones",
	"m_srcTableName" => "public.compensaciones"
));

$proto8["m_sql"] = "com_cod_ocurrencia";
$proto8["m_srcTableName"] = "public.compensaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "com_cod_personal",
	"m_strTable" => "public.compensaciones",
	"m_srcTableName" => "public.compensaciones"
));

$proto10["m_sql"] = "com_cod_personal";
$proto10["m_srcTableName"] = "public.compensaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "com_fecha",
	"m_strTable" => "public.compensaciones",
	"m_srcTableName" => "public.compensaciones"
));

$proto12["m_sql"] = "com_fecha";
$proto12["m_srcTableName"] = "public.compensaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "com_cantidad_horas",
	"m_strTable" => "public.compensaciones",
	"m_srcTableName" => "public.compensaciones"
));

$proto14["m_sql"] = "com_cantidad_horas";
$proto14["m_srcTableName"] = "public.compensaciones";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "com_fecha_inicio",
	"m_strTable" => "public.compensaciones",
	"m_srcTableName" => "public.compensaciones"
));

$proto16["m_sql"] = "com_fecha_inicio";
$proto16["m_srcTableName"] = "public.compensaciones";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "com_fecha_fin",
	"m_strTable" => "public.compensaciones",
	"m_srcTableName" => "public.compensaciones"
));

$proto18["m_sql"] = "com_fecha_fin";
$proto18["m_srcTableName"] = "public.compensaciones";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "com_orden",
	"m_strTable" => "public.compensaciones",
	"m_srcTableName" => "public.compensaciones"
));

$proto20["m_sql"] = "com_orden";
$proto20["m_srcTableName"] = "public.compensaciones";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto22=array();
$proto22["m_link"] = "SQLL_MAIN";
			$proto23=array();
$proto23["m_strName"] = "public.compensaciones";
$proto23["m_srcTableName"] = "public.compensaciones";
$proto23["m_columns"] = array();
$proto23["m_columns"][] = "com_cod";
$proto23["m_columns"][] = "com_cod_ocurrencia";
$proto23["m_columns"][] = "com_cod_personal";
$proto23["m_columns"][] = "com_fecha";
$proto23["m_columns"][] = "com_cantidad_horas";
$proto23["m_columns"][] = "com_fecha_inicio";
$proto23["m_columns"][] = "com_fecha_fin";
$proto23["m_columns"][] = "com_orden";
$obj = new SQLTable($proto23);

$proto22["m_table"] = $obj;
$proto22["m_sql"] = "\"public\".compensaciones";
$proto22["m_alias"] = "";
$proto22["m_srcTableName"] = "public.compensaciones";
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
$proto0["m_srcTableName"]="public.compensaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_compensaciones = createSqlQuery_compensaciones();


	
		;

								

$tdatacompensaciones[".sqlquery"] = $queryData_compensaciones;



$tdatacompensaciones[".hasEvents"] = false;

?>