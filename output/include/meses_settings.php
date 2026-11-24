<?php
$tdatameses = array();
$tdatameses[".searchableFields"] = array();
$tdatameses[".ShortName"] = "meses";
$tdatameses[".OwnerID"] = "";
$tdatameses[".OriginalTable"] = "public.meses";


$tdatameses[".pagesByType"] = my_json_decode( "{\"search\":[\"search\"]}" );
$tdatameses[".originalPagesByType"] = $tdatameses[".pagesByType"];
$tdatameses[".pages"] = types2pages( my_json_decode( "{\"search\":[\"search\"]}" ) );
$tdatameses[".originalPages"] = $tdatameses[".pages"];
$tdatameses[".defaultPages"] = my_json_decode( "{\"search\":\"search\"}" );
$tdatameses[".originalDefaultPages"] = $tdatameses[".defaultPages"];

//	field labels
$fieldLabelsmeses = array();
$fieldToolTipsmeses = array();
$pageTitlesmeses = array();
$placeHoldersmeses = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsmeses["Spanish"] = array();
	$fieldToolTipsmeses["Spanish"] = array();
	$placeHoldersmeses["Spanish"] = array();
	$pageTitlesmeses["Spanish"] = array();
	$fieldLabelsmeses["Spanish"]["mes_cod"] = "Mes Cod";
	$fieldToolTipsmeses["Spanish"]["mes_cod"] = "";
	$placeHoldersmeses["Spanish"]["mes_cod"] = "";
	$fieldLabelsmeses["Spanish"]["mes_letras"] = "Mes Letras";
	$fieldToolTipsmeses["Spanish"]["mes_letras"] = "";
	$placeHoldersmeses["Spanish"]["mes_letras"] = "";
	if (count($fieldToolTipsmeses["Spanish"]))
		$tdatameses[".isUseToolTips"] = true;
}


	$tdatameses[".NCSearch"] = true;



$tdatameses[".shortTableName"] = "meses";
$tdatameses[".nSecOptions"] = 0;

$tdatameses[".mainTableOwnerID"] = "";
$tdatameses[".entityType"] = 0;
$tdatameses[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatameses[".strOriginalTableName"] = "public.meses";

	



$tdatameses[".showAddInPopup"] = false;

$tdatameses[".showEditInPopup"] = false;

$tdatameses[".showViewInPopup"] = false;

$tdatameses[".listAjax"] = false;
//	temporary
//$tdatameses[".listAjax"] = false;

	$tdatameses[".audit"] = true;

	$tdatameses[".locking"] = false;


$pages = $tdatameses[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatameses[".edit"] = true;
	$tdatameses[".afterEditAction"] = 1;
	$tdatameses[".closePopupAfterEdit"] = 1;
	$tdatameses[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatameses[".add"] = true;
$tdatameses[".afterAddAction"] = 1;
$tdatameses[".closePopupAfterAdd"] = 1;
$tdatameses[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatameses[".list"] = true;
}



$tdatameses[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatameses[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatameses[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatameses[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatameses[".printFriendly"] = true;
}



$tdatameses[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatameses[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatameses[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatameses[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatameses[".ajaxCodeSnippetAdded"] = false;

$tdatameses[".buttonsAdded"] = false;

$tdatameses[".addPageEvents"] = false;

// use timepicker for search panel
$tdatameses[".isUseTimeForSearch"] = false;


$tdatameses[".badgeColor"] = "EDCA00";


$tdatameses[".allSearchFields"] = array();
$tdatameses[".filterFields"] = array();
$tdatameses[".requiredSearchFields"] = array();

$tdatameses[".googleLikeFields"] = array();
$tdatameses[".googleLikeFields"][] = "mes_cod";
$tdatameses[".googleLikeFields"][] = "mes_letras";



$tdatameses[".tableType"] = "list";

$tdatameses[".printerPageOrientation"] = 0;
$tdatameses[".nPrinterPageScale"] = 100;

$tdatameses[".nPrinterSplitRecords"] = 40;

$tdatameses[".geocodingEnabled"] = false;










$tdatameses[".pageSize"] = 20;

$tdatameses[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatameses[".strOrderBy"] = $tstrOrderBy;

$tdatameses[".orderindexes"] = array();


$tdatameses[".sqlHead"] = "SELECT mes_cod,  	mes_letras";
$tdatameses[".sqlFrom"] = "FROM \"public\".meses";
$tdatameses[".sqlWhereExpr"] = "";
$tdatameses[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatameses[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatameses[".arrGroupsPerPage"] = $arrGPP;

$tdatameses[".highlightSearchResults"] = true;

$tableKeysmeses = array();
$tableKeysmeses[] = "mes_cod";
$tdatameses[".Keys"] = $tableKeysmeses;


$tdatameses[".hideMobileList"] = array();




//	mes_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "mes_cod";
	$fdata["GoodName"] = "mes_cod";
	$fdata["ownerTable"] = "public.meses";
	$fdata["Label"] = GetFieldLabel("public_meses","mes_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "mes_cod";

		$fdata["sourceSingle"] = "mes_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "mes_cod";

	
	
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


	$tdatameses["mes_cod"] = $fdata;
		$tdatameses[".searchableFields"][] = "mes_cod";
//	mes_letras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "mes_letras";
	$fdata["GoodName"] = "mes_letras";
	$fdata["ownerTable"] = "public.meses";
	$fdata["Label"] = GetFieldLabel("public_meses","mes_letras");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "mes_letras";

		$fdata["sourceSingle"] = "mes_letras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "mes_letras";

	
	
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


	$tdatameses["mes_letras"] = $fdata;
		$tdatameses[".searchableFields"][] = "mes_letras";


$tables_data["public.meses"]=&$tdatameses;
$field_labels["public_meses"] = &$fieldLabelsmeses;
$fieldToolTips["public_meses"] = &$fieldToolTipsmeses;
$placeHolders["public_meses"] = &$placeHoldersmeses;
$page_titles["public_meses"] = &$pageTitlesmeses;


changeTextControlsToDate( "public.meses" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.meses"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.meses"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_meses()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "mes_cod,  	mes_letras";
$proto0["m_strFrom"] = "FROM \"public\".meses";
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
	"m_strName" => "mes_cod",
	"m_strTable" => "public.meses",
	"m_srcTableName" => "public.meses"
));

$proto6["m_sql"] = "mes_cod";
$proto6["m_srcTableName"] = "public.meses";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "mes_letras",
	"m_strTable" => "public.meses",
	"m_srcTableName" => "public.meses"
));

$proto8["m_sql"] = "mes_letras";
$proto8["m_srcTableName"] = "public.meses";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.meses";
$proto11["m_srcTableName"] = "public.meses";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "mes_cod";
$proto11["m_columns"][] = "mes_letras";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".meses";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "public.meses";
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
$proto0["m_srcTableName"]="public.meses";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_meses = createSqlQuery_meses();


	
		;

		

$tdatameses[".sqlquery"] = $queryData_meses;



$tdatameses[".hasEvents"] = false;

?>