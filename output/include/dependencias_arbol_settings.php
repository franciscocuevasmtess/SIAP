<?php
$tdatadependencias_arbol = array();
$tdatadependencias_arbol[".searchableFields"] = array();
$tdatadependencias_arbol[".ShortName"] = "dependencias_arbol";
$tdatadependencias_arbol[".OwnerID"] = "";
$tdatadependencias_arbol[".OriginalTable"] = "public.dependencias";


$tdatadependencias_arbol[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"]}" );
$tdatadependencias_arbol[".originalPagesByType"] = $tdatadependencias_arbol[".pagesByType"];
$tdatadependencias_arbol[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"]}" ) );
$tdatadependencias_arbol[".originalPages"] = $tdatadependencias_arbol[".pages"];
$tdatadependencias_arbol[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\"}" );
$tdatadependencias_arbol[".originalDefaultPages"] = $tdatadependencias_arbol[".defaultPages"];

//	field labels
$fieldLabelsdependencias_arbol = array();
$fieldToolTipsdependencias_arbol = array();
$pageTitlesdependencias_arbol = array();
$placeHoldersdependencias_arbol = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsdependencias_arbol["Spanish"] = array();
	$fieldToolTipsdependencias_arbol["Spanish"] = array();
	$placeHoldersdependencias_arbol["Spanish"] = array();
	$pageTitlesdependencias_arbol["Spanish"] = array();
	$fieldLabelsdependencias_arbol["Spanish"]["codigo_padre"] = "Codigo Padre";
	$fieldToolTipsdependencias_arbol["Spanish"]["codigo_padre"] = "";
	$placeHoldersdependencias_arbol["Spanish"]["codigo_padre"] = "";
	$fieldLabelsdependencias_arbol["Spanish"]["codigo_hijo"] = "Codigo Hijo";
	$fieldToolTipsdependencias_arbol["Spanish"]["codigo_hijo"] = "";
	$placeHoldersdependencias_arbol["Spanish"]["codigo_hijo"] = "";
	if (count($fieldToolTipsdependencias_arbol["Spanish"]))
		$tdatadependencias_arbol[".isUseToolTips"] = true;
}


	$tdatadependencias_arbol[".NCSearch"] = true;



$tdatadependencias_arbol[".shortTableName"] = "dependencias_arbol";
$tdatadependencias_arbol[".nSecOptions"] = 0;

$tdatadependencias_arbol[".mainTableOwnerID"] = "";
$tdatadependencias_arbol[".entityType"] = 1;
$tdatadependencias_arbol[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatadependencias_arbol[".strOriginalTableName"] = "public.dependencias";

	



$tdatadependencias_arbol[".showAddInPopup"] = false;

$tdatadependencias_arbol[".showEditInPopup"] = false;

$tdatadependencias_arbol[".showViewInPopup"] = false;

$tdatadependencias_arbol[".listAjax"] = false;
//	temporary
//$tdatadependencias_arbol[".listAjax"] = false;

	$tdatadependencias_arbol[".audit"] = true;

	$tdatadependencias_arbol[".locking"] = false;


$pages = $tdatadependencias_arbol[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatadependencias_arbol[".edit"] = true;
	$tdatadependencias_arbol[".afterEditAction"] = 1;
	$tdatadependencias_arbol[".closePopupAfterEdit"] = 1;
	$tdatadependencias_arbol[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatadependencias_arbol[".add"] = true;
$tdatadependencias_arbol[".afterAddAction"] = 1;
$tdatadependencias_arbol[".closePopupAfterAdd"] = 1;
$tdatadependencias_arbol[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatadependencias_arbol[".list"] = true;
}



$tdatadependencias_arbol[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatadependencias_arbol[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatadependencias_arbol[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatadependencias_arbol[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatadependencias_arbol[".printFriendly"] = true;
}



$tdatadependencias_arbol[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatadependencias_arbol[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatadependencias_arbol[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatadependencias_arbol[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatadependencias_arbol[".ajaxCodeSnippetAdded"] = false;

$tdatadependencias_arbol[".buttonsAdded"] = false;

$tdatadependencias_arbol[".addPageEvents"] = false;

// use timepicker for search panel
$tdatadependencias_arbol[".isUseTimeForSearch"] = false;


$tdatadependencias_arbol[".badgeColor"] = "778899";


$tdatadependencias_arbol[".allSearchFields"] = array();
$tdatadependencias_arbol[".filterFields"] = array();
$tdatadependencias_arbol[".requiredSearchFields"] = array();

$tdatadependencias_arbol[".googleLikeFields"] = array();
$tdatadependencias_arbol[".googleLikeFields"][] = "codigo_padre";
$tdatadependencias_arbol[".googleLikeFields"][] = "codigo_hijo";



$tdatadependencias_arbol[".tableType"] = "list";

$tdatadependencias_arbol[".printerPageOrientation"] = 0;
$tdatadependencias_arbol[".nPrinterPageScale"] = 100;

$tdatadependencias_arbol[".nPrinterSplitRecords"] = 40;

$tdatadependencias_arbol[".geocodingEnabled"] = false;










$tdatadependencias_arbol[".pageSize"] = 20;

$tdatadependencias_arbol[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY
    codigo_padre";
$tdatadependencias_arbol[".strOrderBy"] = $tstrOrderBy;

$tdatadependencias_arbol[".orderindexes"] = array();


$tdatadependencias_arbol[".sqlHead"] = "SELECT *";
$tdatadependencias_arbol[".sqlFrom"] = "FROM (      SELECT          padre.dep_cod AS codigo_padre,          hijo.dep_cod AS codigo_hijo      FROM          dependencias AS padre      LEFT OUTER JOIN          dependencias AS hijo ON padre.dep_cod = hijo.dep_padre      UNION      SELECT          padre.dep_cod,          hijo.dep_cod      FROM          dependencias AS padre      RIGHT JOIN          dependencias AS hijo ON padre.dep_cod = hijo.dep_padre  ) AS dependencias";
$tdatadependencias_arbol[".sqlWhereExpr"] = "";
$tdatadependencias_arbol[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatadependencias_arbol[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatadependencias_arbol[".arrGroupsPerPage"] = $arrGPP;

$tdatadependencias_arbol[".highlightSearchResults"] = true;

$tableKeysdependencias_arbol = array();
$tdatadependencias_arbol[".Keys"] = $tableKeysdependencias_arbol;


$tdatadependencias_arbol[".hideMobileList"] = array();




//	codigo_padre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "codigo_padre";
	$fdata["GoodName"] = "codigo_padre";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("dependencias_arbol","codigo_padre");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "codigo_padre";

	
	
		$fdata["FullName"] = "codigo_padre";

	
	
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


	$tdatadependencias_arbol["codigo_padre"] = $fdata;
		$tdatadependencias_arbol[".searchableFields"][] = "codigo_padre";
//	codigo_hijo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "codigo_hijo";
	$fdata["GoodName"] = "codigo_hijo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("dependencias_arbol","codigo_hijo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "codigo_hijo";

	
	
		$fdata["FullName"] = "codigo_hijo";

	
	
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


	$tdatadependencias_arbol["codigo_hijo"] = $fdata;
		$tdatadependencias_arbol[".searchableFields"][] = "codigo_hijo";


$tables_data["dependencias_arbol"]=&$tdatadependencias_arbol;
$field_labels["dependencias_arbol"] = &$fieldLabelsdependencias_arbol;
$fieldToolTips["dependencias_arbol"] = &$fieldToolTipsdependencias_arbol;
$placeHolders["dependencias_arbol"] = &$placeHoldersdependencias_arbol;
$page_titles["dependencias_arbol"] = &$pageTitlesdependencias_arbol;


changeTextControlsToDate( "dependencias_arbol" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["dependencias_arbol"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["dependencias_arbol"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_dependencias_arbol()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "*";
$proto0["m_strFrom"] = "FROM (      SELECT          padre.dep_cod AS codigo_padre,          hijo.dep_cod AS codigo_hijo      FROM          dependencias AS padre      LEFT OUTER JOIN          dependencias AS hijo ON padre.dep_cod = hijo.dep_padre      UNION      SELECT          padre.dep_cod,          hijo.dep_cod      FROM          dependencias AS padre      RIGHT JOIN          dependencias AS hijo ON padre.dep_cod = hijo.dep_padre  ) AS dependencias";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "ORDER BY      codigo_padre";
	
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
			$obj = new SQLNonParsed(array(
	"m_sql" => "*"
));

$proto6["m_sql"] = "*";
$proto6["m_srcTableName"] = "dependencias_arbol";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto8=array();
$proto8["m_link"] = "SQLL_MAIN";
			$proto9=array();
$proto9["m_strHead"] = "      SELECT";
$proto9["m_strFieldList"] = "padre.dep_cod AS codigo_padre,          hijo.dep_cod AS codigo_hijo";
$proto9["m_strFrom"] = "FROM          dependencias AS padre      LEFT OUTER JOIN          dependencias AS hijo ON padre.dep_cod = hijo.dep_padre";
$proto9["m_strWhere"] = "";
$proto9["m_strOrderBy"] = "";
	
		;
			$proto9["cipherer"] = null;
$proto11=array();
$proto11["m_sql"] = "";
$proto11["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto11["m_column"]=$obj;
$proto11["m_contained"] = array();
$proto11["m_strCase"] = "";
$proto11["m_havingmode"] = false;
$proto11["m_inBrackets"] = false;
$proto11["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto11);

$proto9["m_where"] = $obj;
$proto13=array();
$proto13["m_sql"] = "";
$proto13["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto13["m_column"]=$obj;
$proto13["m_contained"] = array();
$proto13["m_strCase"] = "";
$proto13["m_havingmode"] = false;
$proto13["m_inBrackets"] = false;
$proto13["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto13);

$proto9["m_having"] = $obj;
$proto9["m_fieldlist"] = array();
						$proto15=array();
			$obj = new SQLField(array(
	"m_strName" => "dep_cod",
	"m_strTable" => "padre",
	"m_srcTableName" => "dependencias_arbol"
));

$proto15["m_sql"] = "padre.dep_cod";
$proto15["m_srcTableName"] = "dependencias_arbol";
$proto15["m_expr"]=$obj;
$proto15["m_alias"] = "codigo_padre";
$obj = new SQLFieldListItem($proto15);

$proto9["m_fieldlist"][]=$obj;
						$proto17=array();
			$obj = new SQLField(array(
	"m_strName" => "dep_cod",
	"m_strTable" => "hijo",
	"m_srcTableName" => "dependencias_arbol"
));

$proto17["m_sql"] = "hijo.dep_cod";
$proto17["m_srcTableName"] = "dependencias_arbol";
$proto17["m_expr"]=$obj;
$proto17["m_alias"] = "codigo_hijo";
$obj = new SQLFieldListItem($proto17);

$proto9["m_fieldlist"][]=$obj;
$proto9["m_fromlist"] = array();
												$proto19=array();
$proto19["m_link"] = "SQLL_MAIN";
			$proto20=array();
$proto20["m_strName"] = "public.dependencias";
$proto20["m_srcTableName"] = "dependencias_arbol";
$proto20["m_columns"] = array();
$proto20["m_columns"][] = "dep_cod";
$proto20["m_columns"][] = "dep_descripcion_corta";
$proto20["m_columns"][] = "dep_descripcion";
$proto20["m_columns"][] = "dep_padre";
$proto20["m_columns"][] = "dep_estado";
$obj = new SQLTable($proto20);

$proto19["m_table"] = $obj;
$proto19["m_sql"] = "dependencias AS padre";
$proto19["m_alias"] = "padre";
$proto19["m_srcTableName"] = "dependencias_arbol";
$proto21=array();
$proto21["m_sql"] = "";
$proto21["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto21["m_column"]=$obj;
$proto21["m_contained"] = array();
$proto21["m_strCase"] = "";
$proto21["m_havingmode"] = false;
$proto21["m_inBrackets"] = false;
$proto21["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto21);

$proto19["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto19);

$proto9["m_fromlist"][]=$obj;
												$proto23=array();
$proto23["m_link"] = "SQLL_LEFTJOIN";
			$proto24=array();
$proto24["m_strName"] = "public.dependencias";
$proto24["m_srcTableName"] = "dependencias_arbol";
$proto24["m_columns"] = array();
$proto24["m_columns"][] = "dep_cod";
$proto24["m_columns"][] = "dep_descripcion_corta";
$proto24["m_columns"][] = "dep_descripcion";
$proto24["m_columns"][] = "dep_padre";
$proto24["m_columns"][] = "dep_estado";
$obj = new SQLTable($proto24);

$proto23["m_table"] = $obj;
$proto23["m_sql"] = "LEFT OUTER JOIN          dependencias AS hijo ON padre.dep_cod = hijo.dep_padre";
$proto23["m_alias"] = "hijo";
$proto23["m_srcTableName"] = "dependencias_arbol";
$proto25=array();
$proto25["m_sql"] = "padre.dep_cod = hijo.dep_padre";
$proto25["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "dep_cod",
	"m_strTable" => "padre",
	"m_srcTableName" => "dependencias_arbol"
));

$proto25["m_column"]=$obj;
$proto25["m_contained"] = array();
$proto25["m_strCase"] = "= hijo.dep_padre";
$proto25["m_havingmode"] = false;
$proto25["m_inBrackets"] = false;
$proto25["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto25);

$proto23["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto23);

$proto9["m_fromlist"][]=$obj;
$proto9["m_groupby"] = array();
$proto9["m_orderby"] = array();
$proto9["m_srcTableName"]="dependencias_arbol";		
$obj = new SQLQuery($proto9);

$proto8["m_table"] = $obj;
$proto8["m_sql"] = "(      SELECT          padre.dep_cod AS codigo_padre,          hijo.dep_cod AS codigo_hijo      FROM          dependencias AS padre      LEFT OUTER JOIN          dependencias AS hijo ON padre.dep_cod = hijo.dep_padre      UNION      SELECT          padre.dep_cod,          hijo.dep_cod      FROM          dependencias AS padre      RIGHT JOIN          dependencias AS hijo ON padre.dep_cod = hijo.dep_padre  ) AS dependencias";
$proto8["m_alias"] = "dependencias";
$proto8["m_srcTableName"] = "dependencias_arbol";
$proto27=array();
$proto27["m_sql"] = "";
$proto27["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto27["m_column"]=$obj;
$proto27["m_contained"] = array();
$proto27["m_strCase"] = "";
$proto27["m_havingmode"] = false;
$proto27["m_inBrackets"] = false;
$proto27["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto27);

$proto8["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto8);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto29=array();
						$obj = new SQLField(array(
	"m_strName" => "codigo_padre",
	"m_strTable" => "dependencias",
	"m_srcTableName" => "dependencias_arbol"
));

$proto29["m_column"]=$obj;
$proto29["m_bAsc"] = 1;
$proto29["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto29);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="dependencias_arbol";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_dependencias_arbol = createSqlQuery_dependencias_arbol();


	
		;

		

$tdatadependencias_arbol[".sqlquery"] = $queryData_dependencias_arbol;



$tdatadependencias_arbol[".hasEvents"] = false;

?>