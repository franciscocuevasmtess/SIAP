<?php
$tdatasexos = array();
$tdatasexos[".searchableFields"] = array();
$tdatasexos[".ShortName"] = "sexos";
$tdatasexos[".OwnerID"] = "";
$tdatasexos[".OriginalTable"] = "public.sexos";


$tdatasexos[".pagesByType"] = my_json_decode( "{}" );
$tdatasexos[".originalPagesByType"] = $tdatasexos[".pagesByType"];
$tdatasexos[".pages"] = types2pages( my_json_decode( "{}" ) );
$tdatasexos[".originalPages"] = $tdatasexos[".pages"];
$tdatasexos[".defaultPages"] = my_json_decode( "{}" );
$tdatasexos[".originalDefaultPages"] = $tdatasexos[".defaultPages"];

//	field labels
$fieldLabelssexos = array();
$fieldToolTipssexos = array();
$pageTitlessexos = array();
$placeHolderssexos = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelssexos["Spanish"] = array();
	$fieldToolTipssexos["Spanish"] = array();
	$placeHolderssexos["Spanish"] = array();
	$pageTitlessexos["Spanish"] = array();
	$fieldLabelssexos["Spanish"]["sex_cod"] = "Sex Cod";
	$fieldToolTipssexos["Spanish"]["sex_cod"] = "";
	$placeHolderssexos["Spanish"]["sex_cod"] = "";
	$fieldLabelssexos["Spanish"]["sex_valor"] = "Sex Valor";
	$fieldToolTipssexos["Spanish"]["sex_valor"] = "";
	$placeHolderssexos["Spanish"]["sex_valor"] = "";
	$fieldLabelssexos["Spanish"]["sex_descripcion"] = "Sex Descripcion";
	$fieldToolTipssexos["Spanish"]["sex_descripcion"] = "";
	$placeHolderssexos["Spanish"]["sex_descripcion"] = "";
	if (count($fieldToolTipssexos["Spanish"]))
		$tdatasexos[".isUseToolTips"] = true;
}


	$tdatasexos[".NCSearch"] = true;



$tdatasexos[".shortTableName"] = "sexos";
$tdatasexos[".nSecOptions"] = 0;

$tdatasexos[".mainTableOwnerID"] = "";
$tdatasexos[".entityType"] = 0;
$tdatasexos[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatasexos[".strOriginalTableName"] = "public.sexos";

	



$tdatasexos[".showAddInPopup"] = false;

$tdatasexos[".showEditInPopup"] = false;

$tdatasexos[".showViewInPopup"] = false;

$tdatasexos[".listAjax"] = false;
//	temporary
//$tdatasexos[".listAjax"] = false;

	$tdatasexos[".audit"] = true;

	$tdatasexos[".locking"] = false;


$pages = $tdatasexos[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatasexos[".edit"] = true;
	$tdatasexos[".afterEditAction"] = 1;
	$tdatasexos[".closePopupAfterEdit"] = 1;
	$tdatasexos[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatasexos[".add"] = true;
$tdatasexos[".afterAddAction"] = 1;
$tdatasexos[".closePopupAfterAdd"] = 1;
$tdatasexos[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatasexos[".list"] = true;
}



$tdatasexos[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatasexos[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatasexos[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatasexos[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatasexos[".printFriendly"] = true;
}



$tdatasexos[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatasexos[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatasexos[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatasexos[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatasexos[".ajaxCodeSnippetAdded"] = false;

$tdatasexos[".buttonsAdded"] = false;

$tdatasexos[".addPageEvents"] = false;

// use timepicker for search panel
$tdatasexos[".isUseTimeForSearch"] = false;


$tdatasexos[".badgeColor"] = "008B8B";


$tdatasexos[".allSearchFields"] = array();
$tdatasexos[".filterFields"] = array();
$tdatasexos[".requiredSearchFields"] = array();

$tdatasexos[".googleLikeFields"] = array();
$tdatasexos[".googleLikeFields"][] = "sex_cod";
$tdatasexos[".googleLikeFields"][] = "sex_valor";
$tdatasexos[".googleLikeFields"][] = "sex_descripcion";



$tdatasexos[".tableType"] = "list";

$tdatasexos[".printerPageOrientation"] = 0;
$tdatasexos[".nPrinterPageScale"] = 100;

$tdatasexos[".nPrinterSplitRecords"] = 40;

$tdatasexos[".geocodingEnabled"] = false;










$tdatasexos[".pageSize"] = 20;

$tdatasexos[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatasexos[".strOrderBy"] = $tstrOrderBy;

$tdatasexos[".orderindexes"] = array();


$tdatasexos[".sqlHead"] = "SELECT sex_cod,  	sex_valor,  	sex_descripcion";
$tdatasexos[".sqlFrom"] = "FROM \"public\".sexos";
$tdatasexos[".sqlWhereExpr"] = "";
$tdatasexos[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatasexos[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatasexos[".arrGroupsPerPage"] = $arrGPP;

$tdatasexos[".highlightSearchResults"] = true;

$tableKeyssexos = array();
$tableKeyssexos[] = "sex_cod";
$tdatasexos[".Keys"] = $tableKeyssexos;


$tdatasexos[".hideMobileList"] = array();




//	sex_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "sex_cod";
	$fdata["GoodName"] = "sex_cod";
	$fdata["ownerTable"] = "public.sexos";
	$fdata["Label"] = GetFieldLabel("public_sexos","sex_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "sex_cod";

		$fdata["sourceSingle"] = "sex_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "sex_cod";

	
	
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


	$tdatasexos["sex_cod"] = $fdata;
		$tdatasexos[".searchableFields"][] = "sex_cod";
//	sex_valor
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "sex_valor";
	$fdata["GoodName"] = "sex_valor";
	$fdata["ownerTable"] = "public.sexos";
	$fdata["Label"] = GetFieldLabel("public_sexos","sex_valor");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "sex_valor";

		$fdata["sourceSingle"] = "sex_valor";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "sex_valor";

	
	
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


	$tdatasexos["sex_valor"] = $fdata;
		$tdatasexos[".searchableFields"][] = "sex_valor";
//	sex_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "sex_descripcion";
	$fdata["GoodName"] = "sex_descripcion";
	$fdata["ownerTable"] = "public.sexos";
	$fdata["Label"] = GetFieldLabel("public_sexos","sex_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "sex_descripcion";

		$fdata["sourceSingle"] = "sex_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "sex_descripcion";

	
	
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


	$tdatasexos["sex_descripcion"] = $fdata;
		$tdatasexos[".searchableFields"][] = "sex_descripcion";


$tables_data["public.sexos"]=&$tdatasexos;
$field_labels["public_sexos"] = &$fieldLabelssexos;
$fieldToolTips["public_sexos"] = &$fieldToolTipssexos;
$placeHolders["public_sexos"] = &$placeHolderssexos;
$page_titles["public_sexos"] = &$pageTitlessexos;


changeTextControlsToDate( "public.sexos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.sexos"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.sexos"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_sexos()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "sex_cod,  	sex_valor,  	sex_descripcion";
$proto0["m_strFrom"] = "FROM \"public\".sexos";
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
	"m_strName" => "sex_cod",
	"m_strTable" => "public.sexos",
	"m_srcTableName" => "public.sexos"
));

$proto6["m_sql"] = "sex_cod";
$proto6["m_srcTableName"] = "public.sexos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "sex_valor",
	"m_strTable" => "public.sexos",
	"m_srcTableName" => "public.sexos"
));

$proto8["m_sql"] = "sex_valor";
$proto8["m_srcTableName"] = "public.sexos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "sex_descripcion",
	"m_strTable" => "public.sexos",
	"m_srcTableName" => "public.sexos"
));

$proto10["m_sql"] = "sex_descripcion";
$proto10["m_srcTableName"] = "public.sexos";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strName"] = "public.sexos";
$proto13["m_srcTableName"] = "public.sexos";
$proto13["m_columns"] = array();
$proto13["m_columns"][] = "sex_cod";
$proto13["m_columns"][] = "sex_valor";
$proto13["m_columns"][] = "sex_descripcion";
$obj = new SQLTable($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "\"public\".sexos";
$proto12["m_alias"] = "";
$proto12["m_srcTableName"] = "public.sexos";
$proto14=array();
$proto14["m_sql"] = "";
$proto14["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto14["m_column"]=$obj;
$proto14["m_contained"] = array();
$proto14["m_strCase"] = "";
$proto14["m_havingmode"] = false;
$proto14["m_inBrackets"] = false;
$proto14["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto14);

$proto12["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto12);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.sexos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_sexos = createSqlQuery_sexos();


	
		;

			

$tdatasexos[".sqlquery"] = $queryData_sexos;



$tdatasexos[".hasEvents"] = false;

?>