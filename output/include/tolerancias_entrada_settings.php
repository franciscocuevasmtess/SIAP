<?php
$tdatatolerancias_entrada = array();
$tdatatolerancias_entrada[".searchableFields"] = array();
$tdatatolerancias_entrada[".ShortName"] = "tolerancias_entrada";
$tdatatolerancias_entrada[".OwnerID"] = "";
$tdatatolerancias_entrada[".OriginalTable"] = "public.tolerancias_entrada";


$tdatatolerancias_entrada[".pagesByType"] = my_json_decode( "{\"search\":[\"search\"]}" );
$tdatatolerancias_entrada[".originalPagesByType"] = $tdatatolerancias_entrada[".pagesByType"];
$tdatatolerancias_entrada[".pages"] = types2pages( my_json_decode( "{\"search\":[\"search\"]}" ) );
$tdatatolerancias_entrada[".originalPages"] = $tdatatolerancias_entrada[".pages"];
$tdatatolerancias_entrada[".defaultPages"] = my_json_decode( "{\"search\":\"search\"}" );
$tdatatolerancias_entrada[".originalDefaultPages"] = $tdatatolerancias_entrada[".defaultPages"];

//	field labels
$fieldLabelstolerancias_entrada = array();
$fieldToolTipstolerancias_entrada = array();
$pageTitlestolerancias_entrada = array();
$placeHolderstolerancias_entrada = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelstolerancias_entrada["Spanish"] = array();
	$fieldToolTipstolerancias_entrada["Spanish"] = array();
	$placeHolderstolerancias_entrada["Spanish"] = array();
	$pageTitlestolerancias_entrada["Spanish"] = array();
	$fieldLabelstolerancias_entrada["Spanish"]["tol_cod"] = "Tol Cod";
	$fieldToolTipstolerancias_entrada["Spanish"]["tol_cod"] = "";
	$placeHolderstolerancias_entrada["Spanish"]["tol_cod"] = "";
	$fieldLabelstolerancias_entrada["Spanish"]["tol_valor"] = "Tol Valor";
	$fieldToolTipstolerancias_entrada["Spanish"]["tol_valor"] = "";
	$placeHolderstolerancias_entrada["Spanish"]["tol_valor"] = "";
	if (count($fieldToolTipstolerancias_entrada["Spanish"]))
		$tdatatolerancias_entrada[".isUseToolTips"] = true;
}


	$tdatatolerancias_entrada[".NCSearch"] = true;



$tdatatolerancias_entrada[".shortTableName"] = "tolerancias_entrada";
$tdatatolerancias_entrada[".nSecOptions"] = 0;

$tdatatolerancias_entrada[".mainTableOwnerID"] = "";
$tdatatolerancias_entrada[".entityType"] = 0;
$tdatatolerancias_entrada[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatatolerancias_entrada[".strOriginalTableName"] = "public.tolerancias_entrada";

	



$tdatatolerancias_entrada[".showAddInPopup"] = false;

$tdatatolerancias_entrada[".showEditInPopup"] = false;

$tdatatolerancias_entrada[".showViewInPopup"] = false;

$tdatatolerancias_entrada[".listAjax"] = false;
//	temporary
//$tdatatolerancias_entrada[".listAjax"] = false;

	$tdatatolerancias_entrada[".audit"] = true;

	$tdatatolerancias_entrada[".locking"] = false;


$pages = $tdatatolerancias_entrada[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatatolerancias_entrada[".edit"] = true;
	$tdatatolerancias_entrada[".afterEditAction"] = 1;
	$tdatatolerancias_entrada[".closePopupAfterEdit"] = 1;
	$tdatatolerancias_entrada[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatatolerancias_entrada[".add"] = true;
$tdatatolerancias_entrada[".afterAddAction"] = 1;
$tdatatolerancias_entrada[".closePopupAfterAdd"] = 1;
$tdatatolerancias_entrada[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatatolerancias_entrada[".list"] = true;
}



$tdatatolerancias_entrada[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatatolerancias_entrada[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatatolerancias_entrada[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatatolerancias_entrada[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatatolerancias_entrada[".printFriendly"] = true;
}



$tdatatolerancias_entrada[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatatolerancias_entrada[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatatolerancias_entrada[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatatolerancias_entrada[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatatolerancias_entrada[".ajaxCodeSnippetAdded"] = false;

$tdatatolerancias_entrada[".buttonsAdded"] = false;

$tdatatolerancias_entrada[".addPageEvents"] = false;

// use timepicker for search panel
$tdatatolerancias_entrada[".isUseTimeForSearch"] = false;


$tdatatolerancias_entrada[".badgeColor"] = "EDCA00";


$tdatatolerancias_entrada[".allSearchFields"] = array();
$tdatatolerancias_entrada[".filterFields"] = array();
$tdatatolerancias_entrada[".requiredSearchFields"] = array();

$tdatatolerancias_entrada[".googleLikeFields"] = array();
$tdatatolerancias_entrada[".googleLikeFields"][] = "tol_cod";
$tdatatolerancias_entrada[".googleLikeFields"][] = "tol_valor";



$tdatatolerancias_entrada[".tableType"] = "list";

$tdatatolerancias_entrada[".printerPageOrientation"] = 0;
$tdatatolerancias_entrada[".nPrinterPageScale"] = 100;

$tdatatolerancias_entrada[".nPrinterSplitRecords"] = 40;

$tdatatolerancias_entrada[".geocodingEnabled"] = false;










$tdatatolerancias_entrada[".pageSize"] = 20;

$tdatatolerancias_entrada[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatatolerancias_entrada[".strOrderBy"] = $tstrOrderBy;

$tdatatolerancias_entrada[".orderindexes"] = array();


$tdatatolerancias_entrada[".sqlHead"] = "SELECT tol_cod,  	tol_valor";
$tdatatolerancias_entrada[".sqlFrom"] = "FROM \"public\".tolerancias_entrada";
$tdatatolerancias_entrada[".sqlWhereExpr"] = "";
$tdatatolerancias_entrada[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatolerancias_entrada[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatolerancias_entrada[".arrGroupsPerPage"] = $arrGPP;

$tdatatolerancias_entrada[".highlightSearchResults"] = true;

$tableKeystolerancias_entrada = array();
$tableKeystolerancias_entrada[] = "tol_cod";
$tdatatolerancias_entrada[".Keys"] = $tableKeystolerancias_entrada;


$tdatatolerancias_entrada[".hideMobileList"] = array();




//	tol_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tol_cod";
	$fdata["GoodName"] = "tol_cod";
	$fdata["ownerTable"] = "public.tolerancias_entrada";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_entrada","tol_cod");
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


	$tdatatolerancias_entrada["tol_cod"] = $fdata;
		$tdatatolerancias_entrada[".searchableFields"][] = "tol_cod";
//	tol_valor
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tol_valor";
	$fdata["GoodName"] = "tol_valor";
	$fdata["ownerTable"] = "public.tolerancias_entrada";
	$fdata["Label"] = GetFieldLabel("public_tolerancias_entrada","tol_valor");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "tol_valor";

		$fdata["sourceSingle"] = "tol_valor";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_valor";

	
	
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


	$tdatatolerancias_entrada["tol_valor"] = $fdata;
		$tdatatolerancias_entrada[".searchableFields"][] = "tol_valor";


$tables_data["public.tolerancias_entrada"]=&$tdatatolerancias_entrada;
$field_labels["public_tolerancias_entrada"] = &$fieldLabelstolerancias_entrada;
$fieldToolTips["public_tolerancias_entrada"] = &$fieldToolTipstolerancias_entrada;
$placeHolders["public_tolerancias_entrada"] = &$placeHolderstolerancias_entrada;
$page_titles["public_tolerancias_entrada"] = &$pageTitlestolerancias_entrada;


changeTextControlsToDate( "public.tolerancias_entrada" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.tolerancias_entrada"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.tolerancias_entrada"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_tolerancias_entrada()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tol_cod,  	tol_valor";
$proto0["m_strFrom"] = "FROM \"public\".tolerancias_entrada";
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
	"m_strTable" => "public.tolerancias_entrada",
	"m_srcTableName" => "public.tolerancias_entrada"
));

$proto6["m_sql"] = "tol_cod";
$proto6["m_srcTableName"] = "public.tolerancias_entrada";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_valor",
	"m_strTable" => "public.tolerancias_entrada",
	"m_srcTableName" => "public.tolerancias_entrada"
));

$proto8["m_sql"] = "tol_valor";
$proto8["m_srcTableName"] = "public.tolerancias_entrada";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.tolerancias_entrada";
$proto11["m_srcTableName"] = "public.tolerancias_entrada";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "tol_cod";
$proto11["m_columns"][] = "tol_valor";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".tolerancias_entrada";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "public.tolerancias_entrada";
$proto12=array();
$proto12["m_sql"] = "";
$proto12["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto12["m_column"]=$obj;
$proto12["m_contained"] = array();
$proto12["m_strCase"] = "";
$proto12["m_havingmode"] = false;
$proto12["m_inBrackets"] = false;
$proto12["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto12);

$proto10["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto10);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.tolerancias_entrada";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tolerancias_entrada = createSqlQuery_tolerancias_entrada();


	
		;

		

$tdatatolerancias_entrada[".sqlquery"] = $queryData_tolerancias_entrada;



$tdatatolerancias_entrada[".hasEvents"] = false;

?>