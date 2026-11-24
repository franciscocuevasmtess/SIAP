<?php
$tdatatipo_cargos = array();
$tdatatipo_cargos[".searchableFields"] = array();
$tdatatipo_cargos[".ShortName"] = "tipo_cargos";
$tdatatipo_cargos[".OwnerID"] = "";
$tdatatipo_cargos[".OriginalTable"] = "public.tipo_cargos";


$tdatatipo_cargos[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatatipo_cargos[".originalPagesByType"] = $tdatatipo_cargos[".pagesByType"];
$tdatatipo_cargos[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatatipo_cargos[".originalPages"] = $tdatatipo_cargos[".pages"];
$tdatatipo_cargos[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatatipo_cargos[".originalDefaultPages"] = $tdatatipo_cargos[".defaultPages"];

//	field labels
$fieldLabelstipo_cargos = array();
$fieldToolTipstipo_cargos = array();
$pageTitlestipo_cargos = array();
$placeHolderstipo_cargos = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelstipo_cargos["Spanish"] = array();
	$fieldToolTipstipo_cargos["Spanish"] = array();
	$placeHolderstipo_cargos["Spanish"] = array();
	$pageTitlestipo_cargos["Spanish"] = array();
	$fieldLabelstipo_cargos["Spanish"]["tic_cod"] = "Código";
	$fieldToolTipstipo_cargos["Spanish"]["tic_cod"] = "";
	$placeHolderstipo_cargos["Spanish"]["tic_cod"] = "";
	$fieldLabelstipo_cargos["Spanish"]["tic_descripcion"] = "Descripción";
	$fieldToolTipstipo_cargos["Spanish"]["tic_descripcion"] = "";
	$placeHolderstipo_cargos["Spanish"]["tic_descripcion"] = "";
	if (count($fieldToolTipstipo_cargos["Spanish"]))
		$tdatatipo_cargos[".isUseToolTips"] = true;
}


	$tdatatipo_cargos[".NCSearch"] = true;



$tdatatipo_cargos[".shortTableName"] = "tipo_cargos";
$tdatatipo_cargos[".nSecOptions"] = 0;

$tdatatipo_cargos[".mainTableOwnerID"] = "";
$tdatatipo_cargos[".entityType"] = 0;
$tdatatipo_cargos[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatatipo_cargos[".strOriginalTableName"] = "public.tipo_cargos";

	



$tdatatipo_cargos[".showAddInPopup"] = false;

$tdatatipo_cargos[".showEditInPopup"] = false;

$tdatatipo_cargos[".showViewInPopup"] = false;

$tdatatipo_cargos[".listAjax"] = false;
//	temporary
//$tdatatipo_cargos[".listAjax"] = false;

	$tdatatipo_cargos[".audit"] = true;

	$tdatatipo_cargos[".locking"] = false;


$pages = $tdatatipo_cargos[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatatipo_cargos[".edit"] = true;
	$tdatatipo_cargos[".afterEditAction"] = 0;
	$tdatatipo_cargos[".closePopupAfterEdit"] = 1;
	$tdatatipo_cargos[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatatipo_cargos[".add"] = true;
$tdatatipo_cargos[".afterAddAction"] = 0;
$tdatatipo_cargos[".closePopupAfterAdd"] = 1;
$tdatatipo_cargos[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatatipo_cargos[".list"] = true;
}



$tdatatipo_cargos[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatatipo_cargos[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatatipo_cargos[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatatipo_cargos[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatatipo_cargos[".printFriendly"] = true;
}



$tdatatipo_cargos[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatatipo_cargos[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatatipo_cargos[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatatipo_cargos[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatatipo_cargos[".ajaxCodeSnippetAdded"] = false;

$tdatatipo_cargos[".buttonsAdded"] = false;

$tdatatipo_cargos[".addPageEvents"] = false;

// use timepicker for search panel
$tdatatipo_cargos[".isUseTimeForSearch"] = false;


$tdatatipo_cargos[".badgeColor"] = "D2691E";


$tdatatipo_cargos[".allSearchFields"] = array();
$tdatatipo_cargos[".filterFields"] = array();
$tdatatipo_cargos[".requiredSearchFields"] = array();

$tdatatipo_cargos[".googleLikeFields"] = array();
$tdatatipo_cargos[".googleLikeFields"][] = "tic_cod";
$tdatatipo_cargos[".googleLikeFields"][] = "tic_descripcion";



$tdatatipo_cargos[".tableType"] = "list";

$tdatatipo_cargos[".printerPageOrientation"] = 0;
$tdatatipo_cargos[".nPrinterPageScale"] = 100;

$tdatatipo_cargos[".nPrinterSplitRecords"] = 40;

$tdatatipo_cargos[".geocodingEnabled"] = false;










$tdatatipo_cargos[".pageSize"] = 20;

$tdatatipo_cargos[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatatipo_cargos[".strOrderBy"] = $tstrOrderBy;

$tdatatipo_cargos[".orderindexes"] = array();


$tdatatipo_cargos[".sqlHead"] = "SELECT tic_cod,  	tic_descripcion";
$tdatatipo_cargos[".sqlFrom"] = "FROM \"public\".tipo_cargos";
$tdatatipo_cargos[".sqlWhereExpr"] = "";
$tdatatipo_cargos[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatipo_cargos[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatipo_cargos[".arrGroupsPerPage"] = $arrGPP;

$tdatatipo_cargos[".highlightSearchResults"] = true;

$tableKeystipo_cargos = array();
$tableKeystipo_cargos[] = "tic_cod";
$tdatatipo_cargos[".Keys"] = $tableKeystipo_cargos;


$tdatatipo_cargos[".hideMobileList"] = array();




//	tic_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tic_cod";
	$fdata["GoodName"] = "tic_cod";
	$fdata["ownerTable"] = "public.tipo_cargos";
	$fdata["Label"] = GetFieldLabel("public_tipo_cargos","tic_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "tic_cod";

		$fdata["sourceSingle"] = "tic_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tic_cod";

	
	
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


	$tdatatipo_cargos["tic_cod"] = $fdata;
		$tdatatipo_cargos[".searchableFields"][] = "tic_cod";
//	tic_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tic_descripcion";
	$fdata["GoodName"] = "tic_descripcion";
	$fdata["ownerTable"] = "public.tipo_cargos";
	$fdata["Label"] = GetFieldLabel("public_tipo_cargos","tic_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tic_descripcion";

		$fdata["sourceSingle"] = "tic_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tic_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=100";

		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
			$edata["validateAs"]["basicValidate"][] = "DenyDuplicated";
	$edata["validateAs"]["customMessages"]["DenyDuplicated"] = array("message" => "Value %value% already exists", "messageType" => "Text");

	
//	End validation

	
			
	
		$edata["denyDuplicates"] = true;

	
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


	$tdatatipo_cargos["tic_descripcion"] = $fdata;
		$tdatatipo_cargos[".searchableFields"][] = "tic_descripcion";


$tables_data["public.tipo_cargos"]=&$tdatatipo_cargos;
$field_labels["public_tipo_cargos"] = &$fieldLabelstipo_cargos;
$fieldToolTips["public_tipo_cargos"] = &$fieldToolTipstipo_cargos;
$placeHolders["public_tipo_cargos"] = &$placeHolderstipo_cargos;
$page_titles["public_tipo_cargos"] = &$pageTitlestipo_cargos;


changeTextControlsToDate( "public.tipo_cargos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.tipo_cargos"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.tipo_cargos"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_tipo_cargos()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tic_cod,  	tic_descripcion";
$proto0["m_strFrom"] = "FROM \"public\".tipo_cargos";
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
	"m_strName" => "tic_cod",
	"m_strTable" => "public.tipo_cargos",
	"m_srcTableName" => "public.tipo_cargos"
));

$proto6["m_sql"] = "tic_cod";
$proto6["m_srcTableName"] = "public.tipo_cargos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tic_descripcion",
	"m_strTable" => "public.tipo_cargos",
	"m_srcTableName" => "public.tipo_cargos"
));

$proto8["m_sql"] = "tic_descripcion";
$proto8["m_srcTableName"] = "public.tipo_cargos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.tipo_cargos";
$proto11["m_srcTableName"] = "public.tipo_cargos";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "tic_cod";
$proto11["m_columns"][] = "tic_descripcion";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".tipo_cargos";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "public.tipo_cargos";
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
$proto0["m_srcTableName"]="public.tipo_cargos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tipo_cargos = createSqlQuery_tipo_cargos();


	
		;

		

$tdatatipo_cargos[".sqlquery"] = $queryData_tipo_cargos;



$tdatatipo_cargos[".hasEvents"] = false;

?>