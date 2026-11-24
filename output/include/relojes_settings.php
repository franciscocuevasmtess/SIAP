<?php
$tdatarelojes = array();
$tdatarelojes[".searchableFields"] = array();
$tdatarelojes[".ShortName"] = "relojes";
$tdatarelojes[".OwnerID"] = "";
$tdatarelojes[".OriginalTable"] = "public.relojes";


$tdatarelojes[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatarelojes[".originalPagesByType"] = $tdatarelojes[".pagesByType"];
$tdatarelojes[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatarelojes[".originalPages"] = $tdatarelojes[".pages"];
$tdatarelojes[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatarelojes[".originalDefaultPages"] = $tdatarelojes[".defaultPages"];

//	field labels
$fieldLabelsrelojes = array();
$fieldToolTipsrelojes = array();
$pageTitlesrelojes = array();
$placeHoldersrelojes = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsrelojes["Spanish"] = array();
	$fieldToolTipsrelojes["Spanish"] = array();
	$placeHoldersrelojes["Spanish"] = array();
	$pageTitlesrelojes["Spanish"] = array();
	$fieldLabelsrelojes["Spanish"]["rel_cod"] = "Rel Cod";
	$fieldToolTipsrelojes["Spanish"]["rel_cod"] = "";
	$placeHoldersrelojes["Spanish"]["rel_cod"] = "";
	$fieldLabelsrelojes["Spanish"]["rel_descripcion"] = "Descripción";
	$fieldToolTipsrelojes["Spanish"]["rel_descripcion"] = "";
	$placeHoldersrelojes["Spanish"]["rel_descripcion"] = "";
	$fieldLabelsrelojes["Spanish"]["rel_ip"] = "IP";
	$fieldToolTipsrelojes["Spanish"]["rel_ip"] = "";
	$placeHoldersrelojes["Spanish"]["rel_ip"] = "";
	$fieldLabelsrelojes["Spanish"]["rel_regional"] = "Regional";
	$fieldToolTipsrelojes["Spanish"]["rel_regional"] = "";
	$placeHoldersrelojes["Spanish"]["rel_regional"] = "";
	$fieldLabelsrelojes["Spanish"]["rel_fecha"] = "Fecha";
	$fieldToolTipsrelojes["Spanish"]["rel_fecha"] = "";
	$placeHoldersrelojes["Spanish"]["rel_fecha"] = "";
	if (count($fieldToolTipsrelojes["Spanish"]))
		$tdatarelojes[".isUseToolTips"] = true;
}


	$tdatarelojes[".NCSearch"] = true;



$tdatarelojes[".shortTableName"] = "relojes";
$tdatarelojes[".nSecOptions"] = 0;

$tdatarelojes[".mainTableOwnerID"] = "";
$tdatarelojes[".entityType"] = 0;
$tdatarelojes[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatarelojes[".strOriginalTableName"] = "public.relojes";

	



$tdatarelojes[".showAddInPopup"] = false;

$tdatarelojes[".showEditInPopup"] = false;

$tdatarelojes[".showViewInPopup"] = false;

$tdatarelojes[".listAjax"] = false;
//	temporary
//$tdatarelojes[".listAjax"] = false;

	$tdatarelojes[".audit"] = true;

	$tdatarelojes[".locking"] = false;


$pages = $tdatarelojes[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatarelojes[".edit"] = true;
	$tdatarelojes[".afterEditAction"] = 0;
	$tdatarelojes[".closePopupAfterEdit"] = 1;
	$tdatarelojes[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatarelojes[".add"] = true;
$tdatarelojes[".afterAddAction"] = 0;
$tdatarelojes[".closePopupAfterAdd"] = 1;
$tdatarelojes[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatarelojes[".list"] = true;
}



$tdatarelojes[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatarelojes[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatarelojes[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatarelojes[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatarelojes[".printFriendly"] = true;
}



$tdatarelojes[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatarelojes[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatarelojes[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatarelojes[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatarelojes[".ajaxCodeSnippetAdded"] = false;

$tdatarelojes[".buttonsAdded"] = false;

$tdatarelojes[".addPageEvents"] = false;

// use timepicker for search panel
$tdatarelojes[".isUseTimeForSearch"] = false;


$tdatarelojes[".badgeColor"] = "EDCA00";


$tdatarelojes[".allSearchFields"] = array();
$tdatarelojes[".filterFields"] = array();
$tdatarelojes[".requiredSearchFields"] = array();

$tdatarelojes[".googleLikeFields"] = array();
$tdatarelojes[".googleLikeFields"][] = "rel_cod";
$tdatarelojes[".googleLikeFields"][] = "rel_descripcion";
$tdatarelojes[".googleLikeFields"][] = "rel_ip";
$tdatarelojes[".googleLikeFields"][] = "rel_regional";
$tdatarelojes[".googleLikeFields"][] = "rel_fecha";



$tdatarelojes[".tableType"] = "list";

$tdatarelojes[".printerPageOrientation"] = 0;
$tdatarelojes[".nPrinterPageScale"] = 100;

$tdatarelojes[".nPrinterSplitRecords"] = 40;

$tdatarelojes[".geocodingEnabled"] = false;










$tdatarelojes[".pageSize"] = 20;

$tdatarelojes[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatarelojes[".strOrderBy"] = $tstrOrderBy;

$tdatarelojes[".orderindexes"] = array();


$tdatarelojes[".sqlHead"] = "SELECT rel_cod,  	rel_descripcion,  	rel_ip,  	rel_regional,  	rel_fecha";
$tdatarelojes[".sqlFrom"] = "FROM \"public\".relojes";
$tdatarelojes[".sqlWhereExpr"] = "";
$tdatarelojes[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatarelojes[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatarelojes[".arrGroupsPerPage"] = $arrGPP;

$tdatarelojes[".highlightSearchResults"] = true;

$tableKeysrelojes = array();
$tableKeysrelojes[] = "rel_cod";
$tdatarelojes[".Keys"] = $tableKeysrelojes;


$tdatarelojes[".hideMobileList"] = array();




//	rel_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "rel_cod";
	$fdata["GoodName"] = "rel_cod";
	$fdata["ownerTable"] = "public.relojes";
	$fdata["Label"] = GetFieldLabel("public_relojes","rel_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "rel_cod";

		$fdata["sourceSingle"] = "rel_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_cod";

	
	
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


	$tdatarelojes["rel_cod"] = $fdata;
		$tdatarelojes[".searchableFields"][] = "rel_cod";
//	rel_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "rel_descripcion";
	$fdata["GoodName"] = "rel_descripcion";
	$fdata["ownerTable"] = "public.relojes";
	$fdata["Label"] = GetFieldLabel("public_relojes","rel_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "rel_descripcion";

		$fdata["sourceSingle"] = "rel_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdatarelojes["rel_descripcion"] = $fdata;
		$tdatarelojes[".searchableFields"][] = "rel_descripcion";
//	rel_ip
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "rel_ip";
	$fdata["GoodName"] = "rel_ip";
	$fdata["ownerTable"] = "public.relojes";
	$fdata["Label"] = GetFieldLabel("public_relojes","rel_ip");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "rel_ip";

		$fdata["sourceSingle"] = "rel_ip";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_ip";

	
	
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


	$tdatarelojes["rel_ip"] = $fdata;
		$tdatarelojes[".searchableFields"][] = "rel_ip";
//	rel_regional
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "rel_regional";
	$fdata["GoodName"] = "rel_regional";
	$fdata["ownerTable"] = "public.relojes";
	$fdata["Label"] = GetFieldLabel("public_relojes","rel_regional");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "rel_regional";

		$fdata["sourceSingle"] = "rel_regional";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_regional";

	
	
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
			$edata["EditParams"].= " maxlength=11";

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


	$tdatarelojes["rel_regional"] = $fdata;
		$tdatarelojes[".searchableFields"][] = "rel_regional";
//	rel_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "rel_fecha";
	$fdata["GoodName"] = "rel_fecha";
	$fdata["ownerTable"] = "public.relojes";
	$fdata["Label"] = GetFieldLabel("public_relojes","rel_fecha");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "rel_fecha";

		$fdata["sourceSingle"] = "rel_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_fecha";

	
	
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


	$tdatarelojes["rel_fecha"] = $fdata;
		$tdatarelojes[".searchableFields"][] = "rel_fecha";


$tables_data["public.relojes"]=&$tdatarelojes;
$field_labels["public_relojes"] = &$fieldLabelsrelojes;
$fieldToolTips["public_relojes"] = &$fieldToolTipsrelojes;
$placeHolders["public_relojes"] = &$placeHoldersrelojes;
$page_titles["public_relojes"] = &$pageTitlesrelojes;


changeTextControlsToDate( "public.relojes" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.relojes"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.relojes"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_relojes()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "rel_cod,  	rel_descripcion,  	rel_ip,  	rel_regional,  	rel_fecha";
$proto0["m_strFrom"] = "FROM \"public\".relojes";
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
	"m_strName" => "rel_cod",
	"m_strTable" => "public.relojes",
	"m_srcTableName" => "public.relojes"
));

$proto6["m_sql"] = "rel_cod";
$proto6["m_srcTableName"] = "public.relojes";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_descripcion",
	"m_strTable" => "public.relojes",
	"m_srcTableName" => "public.relojes"
));

$proto8["m_sql"] = "rel_descripcion";
$proto8["m_srcTableName"] = "public.relojes";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_ip",
	"m_strTable" => "public.relojes",
	"m_srcTableName" => "public.relojes"
));

$proto10["m_sql"] = "rel_ip";
$proto10["m_srcTableName"] = "public.relojes";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_regional",
	"m_strTable" => "public.relojes",
	"m_srcTableName" => "public.relojes"
));

$proto12["m_sql"] = "rel_regional";
$proto12["m_srcTableName"] = "public.relojes";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_fecha",
	"m_strTable" => "public.relojes",
	"m_srcTableName" => "public.relojes"
));

$proto14["m_sql"] = "rel_fecha";
$proto14["m_srcTableName"] = "public.relojes";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto16=array();
$proto16["m_link"] = "SQLL_MAIN";
			$proto17=array();
$proto17["m_strName"] = "public.relojes";
$proto17["m_srcTableName"] = "public.relojes";
$proto17["m_columns"] = array();
$proto17["m_columns"][] = "rel_cod";
$proto17["m_columns"][] = "rel_descripcion";
$proto17["m_columns"][] = "rel_ip";
$proto17["m_columns"][] = "rel_regional";
$proto17["m_columns"][] = "rel_fecha";
$obj = new SQLTable($proto17);

$proto16["m_table"] = $obj;
$proto16["m_sql"] = "\"public\".relojes";
$proto16["m_alias"] = "";
$proto16["m_srcTableName"] = "public.relojes";
$proto18=array();
$proto18["m_sql"] = "";
$proto18["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto18["m_column"]=$obj;
$proto18["m_contained"] = array();
$proto18["m_strCase"] = "";
$proto18["m_havingmode"] = false;
$proto18["m_inBrackets"] = false;
$proto18["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto18);

$proto16["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto16);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.relojes";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_relojes = createSqlQuery_relojes();


	
		;

					

$tdatarelojes[".sqlquery"] = $queryData_relojes;



$tdatarelojes[".hasEvents"] = false;

?>