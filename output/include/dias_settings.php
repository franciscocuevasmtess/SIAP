<?php
$tdatadias = array();
$tdatadias[".searchableFields"] = array();
$tdatadias[".ShortName"] = "dias";
$tdatadias[".OwnerID"] = "";
$tdatadias[".OriginalTable"] = "public.dias";


$tdatadias[".pagesByType"] = my_json_decode( "{\"search\":[\"search\"]}" );
$tdatadias[".originalPagesByType"] = $tdatadias[".pagesByType"];
$tdatadias[".pages"] = types2pages( my_json_decode( "{\"search\":[\"search\"]}" ) );
$tdatadias[".originalPages"] = $tdatadias[".pages"];
$tdatadias[".defaultPages"] = my_json_decode( "{\"search\":\"search\"}" );
$tdatadias[".originalDefaultPages"] = $tdatadias[".defaultPages"];

//	field labels
$fieldLabelsdias = array();
$fieldToolTipsdias = array();
$pageTitlesdias = array();
$placeHoldersdias = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsdias["Spanish"] = array();
	$fieldToolTipsdias["Spanish"] = array();
	$placeHoldersdias["Spanish"] = array();
	$pageTitlesdias["Spanish"] = array();
	$fieldLabelsdias["Spanish"]["dia_cod"] = "Dia Cod";
	$fieldToolTipsdias["Spanish"]["dia_cod"] = "";
	$placeHoldersdias["Spanish"]["dia_cod"] = "";
	$fieldLabelsdias["Spanish"]["dia_sumar"] = "Dia Sumar";
	$fieldToolTipsdias["Spanish"]["dia_sumar"] = "";
	$placeHoldersdias["Spanish"]["dia_sumar"] = "";
	if (count($fieldToolTipsdias["Spanish"]))
		$tdatadias[".isUseToolTips"] = true;
}


	$tdatadias[".NCSearch"] = true;



$tdatadias[".shortTableName"] = "dias";
$tdatadias[".nSecOptions"] = 0;

$tdatadias[".mainTableOwnerID"] = "";
$tdatadias[".entityType"] = 0;
$tdatadias[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatadias[".strOriginalTableName"] = "public.dias";

	



$tdatadias[".showAddInPopup"] = false;

$tdatadias[".showEditInPopup"] = false;

$tdatadias[".showViewInPopup"] = false;

$tdatadias[".listAjax"] = false;
//	temporary
//$tdatadias[".listAjax"] = false;

	$tdatadias[".audit"] = true;

	$tdatadias[".locking"] = false;


$pages = $tdatadias[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatadias[".edit"] = true;
	$tdatadias[".afterEditAction"] = 1;
	$tdatadias[".closePopupAfterEdit"] = 1;
	$tdatadias[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatadias[".add"] = true;
$tdatadias[".afterAddAction"] = 1;
$tdatadias[".closePopupAfterAdd"] = 1;
$tdatadias[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatadias[".list"] = true;
}



$tdatadias[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatadias[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatadias[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatadias[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatadias[".printFriendly"] = true;
}



$tdatadias[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatadias[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatadias[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatadias[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatadias[".ajaxCodeSnippetAdded"] = false;

$tdatadias[".buttonsAdded"] = false;

$tdatadias[".addPageEvents"] = false;

// use timepicker for search panel
$tdatadias[".isUseTimeForSearch"] = false;


$tdatadias[".badgeColor"] = "3CB371";


$tdatadias[".allSearchFields"] = array();
$tdatadias[".filterFields"] = array();
$tdatadias[".requiredSearchFields"] = array();

$tdatadias[".googleLikeFields"] = array();
$tdatadias[".googleLikeFields"][] = "dia_cod";
$tdatadias[".googleLikeFields"][] = "dia_sumar";



$tdatadias[".tableType"] = "list";

$tdatadias[".printerPageOrientation"] = 0;
$tdatadias[".nPrinterPageScale"] = 100;

$tdatadias[".nPrinterSplitRecords"] = 40;

$tdatadias[".geocodingEnabled"] = false;










$tdatadias[".pageSize"] = 20;

$tdatadias[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatadias[".strOrderBy"] = $tstrOrderBy;

$tdatadias[".orderindexes"] = array();


$tdatadias[".sqlHead"] = "SELECT dia_cod,  	dia_sumar";
$tdatadias[".sqlFrom"] = "FROM \"public\".dias";
$tdatadias[".sqlWhereExpr"] = "";
$tdatadias[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatadias[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatadias[".arrGroupsPerPage"] = $arrGPP;

$tdatadias[".highlightSearchResults"] = true;

$tableKeysdias = array();
$tdatadias[".Keys"] = $tableKeysdias;


$tdatadias[".hideMobileList"] = array();




//	dia_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "dia_cod";
	$fdata["GoodName"] = "dia_cod";
	$fdata["ownerTable"] = "public.dias";
	$fdata["Label"] = GetFieldLabel("public_dias","dia_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "dia_cod";

		$fdata["sourceSingle"] = "dia_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "dia_cod";

	
	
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


	$tdatadias["dia_cod"] = $fdata;
		$tdatadias[".searchableFields"][] = "dia_cod";
//	dia_sumar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "dia_sumar";
	$fdata["GoodName"] = "dia_sumar";
	$fdata["ownerTable"] = "public.dias";
	$fdata["Label"] = GetFieldLabel("public_dias","dia_sumar");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "dia_sumar";

		$fdata["sourceSingle"] = "dia_sumar";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "dia_sumar";

	
	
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


	$tdatadias["dia_sumar"] = $fdata;
		$tdatadias[".searchableFields"][] = "dia_sumar";


$tables_data["public.dias"]=&$tdatadias;
$field_labels["public_dias"] = &$fieldLabelsdias;
$fieldToolTips["public_dias"] = &$fieldToolTipsdias;
$placeHolders["public_dias"] = &$placeHoldersdias;
$page_titles["public_dias"] = &$pageTitlesdias;


changeTextControlsToDate( "public.dias" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.dias"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.dias"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_dias()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "dia_cod,  	dia_sumar";
$proto0["m_strFrom"] = "FROM \"public\".dias";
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
	"m_strName" => "dia_cod",
	"m_strTable" => "public.dias",
	"m_srcTableName" => "public.dias"
));

$proto6["m_sql"] = "dia_cod";
$proto6["m_srcTableName"] = "public.dias";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "dia_sumar",
	"m_strTable" => "public.dias",
	"m_srcTableName" => "public.dias"
));

$proto8["m_sql"] = "dia_sumar";
$proto8["m_srcTableName"] = "public.dias";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.dias";
$proto11["m_srcTableName"] = "public.dias";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "dia_cod";
$proto11["m_columns"][] = "dia_sumar";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".dias";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "public.dias";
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
$proto0["m_srcTableName"]="public.dias";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_dias = createSqlQuery_dias();


	
		;

		

$tdatadias[".sqlquery"] = $queryData_dias;



$tdatadias[".hasEvents"] = false;

?>