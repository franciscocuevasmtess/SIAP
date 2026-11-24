<?php
$tdatasiap_auditoria_audit = array();
$tdatasiap_auditoria_audit[".searchableFields"] = array();
$tdatasiap_auditoria_audit[".ShortName"] = "siap_auditoria_audit";
$tdatasiap_auditoria_audit[".OwnerID"] = "";
$tdatasiap_auditoria_audit[".OriginalTable"] = "public.siap_auditoria_audit";


$tdatasiap_auditoria_audit[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatasiap_auditoria_audit[".originalPagesByType"] = $tdatasiap_auditoria_audit[".pagesByType"];
$tdatasiap_auditoria_audit[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatasiap_auditoria_audit[".originalPages"] = $tdatasiap_auditoria_audit[".pages"];
$tdatasiap_auditoria_audit[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"import\":\"import\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatasiap_auditoria_audit[".originalDefaultPages"] = $tdatasiap_auditoria_audit[".defaultPages"];

//	field labels
$fieldLabelssiap_auditoria_audit = array();
$fieldToolTipssiap_auditoria_audit = array();
$pageTitlessiap_auditoria_audit = array();
$placeHolderssiap_auditoria_audit = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelssiap_auditoria_audit["Spanish"] = array();
	$fieldToolTipssiap_auditoria_audit["Spanish"] = array();
	$placeHolderssiap_auditoria_audit["Spanish"] = array();
	$pageTitlessiap_auditoria_audit["Spanish"] = array();
	$fieldLabelssiap_auditoria_audit["Spanish"]["id"] = "Id";
	$fieldToolTipssiap_auditoria_audit["Spanish"]["id"] = "";
	$placeHolderssiap_auditoria_audit["Spanish"]["id"] = "";
	$fieldLabelssiap_auditoria_audit["Spanish"]["datetime"] = "Datetime";
	$fieldToolTipssiap_auditoria_audit["Spanish"]["datetime"] = "";
	$placeHolderssiap_auditoria_audit["Spanish"]["datetime"] = "";
	$fieldLabelssiap_auditoria_audit["Spanish"]["ip"] = "Ip";
	$fieldToolTipssiap_auditoria_audit["Spanish"]["ip"] = "";
	$placeHolderssiap_auditoria_audit["Spanish"]["ip"] = "";
	$fieldLabelssiap_auditoria_audit["Spanish"]["user"] = "User";
	$fieldToolTipssiap_auditoria_audit["Spanish"]["user"] = "";
	$placeHolderssiap_auditoria_audit["Spanish"]["user"] = "";
	$fieldLabelssiap_auditoria_audit["Spanish"]["table"] = "Table";
	$fieldToolTipssiap_auditoria_audit["Spanish"]["table"] = "";
	$placeHolderssiap_auditoria_audit["Spanish"]["table"] = "";
	$fieldLabelssiap_auditoria_audit["Spanish"]["action"] = "Action";
	$fieldToolTipssiap_auditoria_audit["Spanish"]["action"] = "";
	$placeHolderssiap_auditoria_audit["Spanish"]["action"] = "";
	$fieldLabelssiap_auditoria_audit["Spanish"]["description"] = "Description";
	$fieldToolTipssiap_auditoria_audit["Spanish"]["description"] = "";
	$placeHolderssiap_auditoria_audit["Spanish"]["description"] = "";
	if (count($fieldToolTipssiap_auditoria_audit["Spanish"]))
		$tdatasiap_auditoria_audit[".isUseToolTips"] = true;
}


	$tdatasiap_auditoria_audit[".NCSearch"] = true;



$tdatasiap_auditoria_audit[".shortTableName"] = "siap_auditoria_audit";
$tdatasiap_auditoria_audit[".nSecOptions"] = 0;

$tdatasiap_auditoria_audit[".mainTableOwnerID"] = "";
$tdatasiap_auditoria_audit[".entityType"] = 0;
$tdatasiap_auditoria_audit[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatasiap_auditoria_audit[".strOriginalTableName"] = "public.siap_auditoria_audit";

	



$tdatasiap_auditoria_audit[".showAddInPopup"] = false;

$tdatasiap_auditoria_audit[".showEditInPopup"] = false;

$tdatasiap_auditoria_audit[".showViewInPopup"] = false;

$tdatasiap_auditoria_audit[".listAjax"] = false;
//	temporary
//$tdatasiap_auditoria_audit[".listAjax"] = false;

	$tdatasiap_auditoria_audit[".audit"] = false;

	$tdatasiap_auditoria_audit[".locking"] = false;


$pages = $tdatasiap_auditoria_audit[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatasiap_auditoria_audit[".edit"] = true;
	$tdatasiap_auditoria_audit[".afterEditAction"] = 1;
	$tdatasiap_auditoria_audit[".closePopupAfterEdit"] = 1;
	$tdatasiap_auditoria_audit[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatasiap_auditoria_audit[".add"] = true;
$tdatasiap_auditoria_audit[".afterAddAction"] = 1;
$tdatasiap_auditoria_audit[".closePopupAfterAdd"] = 1;
$tdatasiap_auditoria_audit[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatasiap_auditoria_audit[".list"] = true;
}



$tdatasiap_auditoria_audit[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatasiap_auditoria_audit[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatasiap_auditoria_audit[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatasiap_auditoria_audit[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatasiap_auditoria_audit[".printFriendly"] = true;
}



$tdatasiap_auditoria_audit[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatasiap_auditoria_audit[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatasiap_auditoria_audit[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatasiap_auditoria_audit[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatasiap_auditoria_audit[".ajaxCodeSnippetAdded"] = false;

$tdatasiap_auditoria_audit[".buttonsAdded"] = false;

$tdatasiap_auditoria_audit[".addPageEvents"] = false;

// use timepicker for search panel
$tdatasiap_auditoria_audit[".isUseTimeForSearch"] = false;


$tdatasiap_auditoria_audit[".badgeColor"] = "BC8F8F";


$tdatasiap_auditoria_audit[".allSearchFields"] = array();
$tdatasiap_auditoria_audit[".filterFields"] = array();
$tdatasiap_auditoria_audit[".requiredSearchFields"] = array();

$tdatasiap_auditoria_audit[".googleLikeFields"] = array();
$tdatasiap_auditoria_audit[".googleLikeFields"][] = "id";
$tdatasiap_auditoria_audit[".googleLikeFields"][] = "datetime";
$tdatasiap_auditoria_audit[".googleLikeFields"][] = "ip";
$tdatasiap_auditoria_audit[".googleLikeFields"][] = "user";
$tdatasiap_auditoria_audit[".googleLikeFields"][] = "table";
$tdatasiap_auditoria_audit[".googleLikeFields"][] = "action";
$tdatasiap_auditoria_audit[".googleLikeFields"][] = "description";



$tdatasiap_auditoria_audit[".tableType"] = "list";

$tdatasiap_auditoria_audit[".printerPageOrientation"] = 0;
$tdatasiap_auditoria_audit[".nPrinterPageScale"] = 100;

$tdatasiap_auditoria_audit[".nPrinterSplitRecords"] = 40;

$tdatasiap_auditoria_audit[".geocodingEnabled"] = false;










$tdatasiap_auditoria_audit[".pageSize"] = 20;

$tdatasiap_auditoria_audit[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatasiap_auditoria_audit[".strOrderBy"] = $tstrOrderBy;

$tdatasiap_auditoria_audit[".orderindexes"] = array();


$tdatasiap_auditoria_audit[".sqlHead"] = "SELECT id,  	\"datetime\",  	ip,  	\"user\",  	\"table\",  	\"action\",  	description";
$tdatasiap_auditoria_audit[".sqlFrom"] = "FROM \"public\".siap_auditoria_audit";
$tdatasiap_auditoria_audit[".sqlWhereExpr"] = "";
$tdatasiap_auditoria_audit[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatasiap_auditoria_audit[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatasiap_auditoria_audit[".arrGroupsPerPage"] = $arrGPP;

$tdatasiap_auditoria_audit[".highlightSearchResults"] = true;

$tableKeyssiap_auditoria_audit = array();
$tableKeyssiap_auditoria_audit[] = "id";
$tdatasiap_auditoria_audit[".Keys"] = $tableKeyssiap_auditoria_audit;


$tdatasiap_auditoria_audit[".hideMobileList"] = array();




//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "public.siap_auditoria_audit";
	$fdata["Label"] = GetFieldLabel("public_siap_auditoria_audit","id");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "id";

		$fdata["sourceSingle"] = "id";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "id";

	
	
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


	$tdatasiap_auditoria_audit["id"] = $fdata;
		$tdatasiap_auditoria_audit[".searchableFields"][] = "id";
//	datetime
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "datetime";
	$fdata["GoodName"] = "datetime";
	$fdata["ownerTable"] = "public.siap_auditoria_audit";
	$fdata["Label"] = GetFieldLabel("public_siap_auditoria_audit","datetime");
	$fdata["FieldType"] = 135;


	
	
			

		$fdata["strField"] = "datetime";

		$fdata["sourceSingle"] = "datetime";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"datetime\"";

	
	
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


	$tdatasiap_auditoria_audit["datetime"] = $fdata;
		$tdatasiap_auditoria_audit[".searchableFields"][] = "datetime";
//	ip
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ip";
	$fdata["GoodName"] = "ip";
	$fdata["ownerTable"] = "public.siap_auditoria_audit";
	$fdata["Label"] = GetFieldLabel("public_siap_auditoria_audit","ip");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ip";

		$fdata["sourceSingle"] = "ip";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ip";

	
	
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


	$tdatasiap_auditoria_audit["ip"] = $fdata;
		$tdatasiap_auditoria_audit[".searchableFields"][] = "ip";
//	user
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "user";
	$fdata["GoodName"] = "user";
	$fdata["ownerTable"] = "public.siap_auditoria_audit";
	$fdata["Label"] = GetFieldLabel("public_siap_auditoria_audit","user");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "user";

		$fdata["sourceSingle"] = "user";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"user\"";

	
	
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


	$tdatasiap_auditoria_audit["user"] = $fdata;
		$tdatasiap_auditoria_audit[".searchableFields"][] = "user";
//	table
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "table";
	$fdata["GoodName"] = "table";
	$fdata["ownerTable"] = "public.siap_auditoria_audit";
	$fdata["Label"] = GetFieldLabel("public_siap_auditoria_audit","table");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "table";

		$fdata["sourceSingle"] = "table";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"table\"";

	
	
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


	$tdatasiap_auditoria_audit["table"] = $fdata;
		$tdatasiap_auditoria_audit[".searchableFields"][] = "table";
//	action
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "action";
	$fdata["GoodName"] = "action";
	$fdata["ownerTable"] = "public.siap_auditoria_audit";
	$fdata["Label"] = GetFieldLabel("public_siap_auditoria_audit","action");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "action";

		$fdata["sourceSingle"] = "action";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"action\"";

	
	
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


	$tdatasiap_auditoria_audit["action"] = $fdata;
		$tdatasiap_auditoria_audit[".searchableFields"][] = "action";
//	description
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "description";
	$fdata["GoodName"] = "description";
	$fdata["ownerTable"] = "public.siap_auditoria_audit";
	$fdata["Label"] = GetFieldLabel("public_siap_auditoria_audit","description");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "description";

		$fdata["sourceSingle"] = "description";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "description";

	
	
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


	$tdatasiap_auditoria_audit["description"] = $fdata;
		$tdatasiap_auditoria_audit[".searchableFields"][] = "description";


$tables_data["public.siap_auditoria_audit"]=&$tdatasiap_auditoria_audit;
$field_labels["public_siap_auditoria_audit"] = &$fieldLabelssiap_auditoria_audit;
$fieldToolTips["public_siap_auditoria_audit"] = &$fieldToolTipssiap_auditoria_audit;
$placeHolders["public_siap_auditoria_audit"] = &$placeHolderssiap_auditoria_audit;
$page_titles["public_siap_auditoria_audit"] = &$pageTitlessiap_auditoria_audit;


changeTextControlsToDate( "public.siap_auditoria_audit" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.siap_auditoria_audit"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.siap_auditoria_audit"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_siap_auditoria_audit()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "id,  	\"datetime\",  	ip,  	\"user\",  	\"table\",  	\"action\",  	description";
$proto0["m_strFrom"] = "FROM \"public\".siap_auditoria_audit";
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
	"m_strName" => "id",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.siap_auditoria_audit"
));

$proto6["m_sql"] = "id";
$proto6["m_srcTableName"] = "public.siap_auditoria_audit";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "datetime",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.siap_auditoria_audit"
));

$proto8["m_sql"] = "\"datetime\"";
$proto8["m_srcTableName"] = "public.siap_auditoria_audit";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "ip",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.siap_auditoria_audit"
));

$proto10["m_sql"] = "ip";
$proto10["m_srcTableName"] = "public.siap_auditoria_audit";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "user",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.siap_auditoria_audit"
));

$proto12["m_sql"] = "\"user\"";
$proto12["m_srcTableName"] = "public.siap_auditoria_audit";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "table",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.siap_auditoria_audit"
));

$proto14["m_sql"] = "\"table\"";
$proto14["m_srcTableName"] = "public.siap_auditoria_audit";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "action",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.siap_auditoria_audit"
));

$proto16["m_sql"] = "\"action\"";
$proto16["m_srcTableName"] = "public.siap_auditoria_audit";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "description",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.siap_auditoria_audit"
));

$proto18["m_sql"] = "description";
$proto18["m_srcTableName"] = "public.siap_auditoria_audit";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto20=array();
$proto20["m_link"] = "SQLL_MAIN";
			$proto21=array();
$proto21["m_strName"] = "public.siap_auditoria_audit";
$proto21["m_srcTableName"] = "public.siap_auditoria_audit";
$proto21["m_columns"] = array();
$proto21["m_columns"][] = "id";
$proto21["m_columns"][] = "datetime";
$proto21["m_columns"][] = "ip";
$proto21["m_columns"][] = "user";
$proto21["m_columns"][] = "table";
$proto21["m_columns"][] = "action";
$proto21["m_columns"][] = "description";
$obj = new SQLTable($proto21);

$proto20["m_table"] = $obj;
$proto20["m_sql"] = "\"public\".siap_auditoria_audit";
$proto20["m_alias"] = "";
$proto20["m_srcTableName"] = "public.siap_auditoria_audit";
$proto22=array();
$proto22["m_sql"] = "";
$proto22["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto22["m_column"]=$obj;
$proto22["m_contained"] = array();
$proto22["m_strCase"] = "";
$proto22["m_havingmode"] = false;
$proto22["m_inBrackets"] = false;
$proto22["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto22);

$proto20["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto20);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.siap_auditoria_audit";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_siap_auditoria_audit = createSqlQuery_siap_auditoria_audit();


	
		;

							

$tdatasiap_auditoria_audit[".sqlquery"] = $queryData_siap_auditoria_audit;



$tdatasiap_auditoria_audit[".hasEvents"] = false;

?>