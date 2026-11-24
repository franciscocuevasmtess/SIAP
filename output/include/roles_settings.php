<?php
$tdataroles = array();
$tdataroles[".searchableFields"] = array();
$tdataroles[".ShortName"] = "roles";
$tdataroles[".OwnerID"] = "";
$tdataroles[".OriginalTable"] = "public.roles";


$tdataroles[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataroles[".originalPagesByType"] = $tdataroles[".pagesByType"];
$tdataroles[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataroles[".originalPages"] = $tdataroles[".pages"];
$tdataroles[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"import\":\"import\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataroles[".originalDefaultPages"] = $tdataroles[".defaultPages"];

//	field labels
$fieldLabelsroles = array();
$fieldToolTipsroles = array();
$pageTitlesroles = array();
$placeHoldersroles = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsroles["Spanish"] = array();
	$fieldToolTipsroles["Spanish"] = array();
	$placeHoldersroles["Spanish"] = array();
	$pageTitlesroles["Spanish"] = array();
	$fieldLabelsroles["Spanish"]["rol_id"] = "Rol Id";
	$fieldToolTipsroles["Spanish"]["rol_id"] = "";
	$placeHoldersroles["Spanish"]["rol_id"] = "";
	$fieldLabelsroles["Spanish"]["rol_nombre"] = "Rol Nombre";
	$fieldToolTipsroles["Spanish"]["rol_nombre"] = "";
	$placeHoldersroles["Spanish"]["rol_nombre"] = "";
	if (count($fieldToolTipsroles["Spanish"]))
		$tdataroles[".isUseToolTips"] = true;
}


	$tdataroles[".NCSearch"] = true;



$tdataroles[".shortTableName"] = "roles";
$tdataroles[".nSecOptions"] = 0;

$tdataroles[".mainTableOwnerID"] = "";
$tdataroles[".entityType"] = 0;
$tdataroles[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataroles[".strOriginalTableName"] = "public.roles";

	



$tdataroles[".showAddInPopup"] = false;

$tdataroles[".showEditInPopup"] = false;

$tdataroles[".showViewInPopup"] = false;

$tdataroles[".listAjax"] = false;
//	temporary
//$tdataroles[".listAjax"] = false;

	$tdataroles[".audit"] = false;

	$tdataroles[".locking"] = false;


$pages = $tdataroles[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataroles[".edit"] = true;
	$tdataroles[".afterEditAction"] = 1;
	$tdataroles[".closePopupAfterEdit"] = 1;
	$tdataroles[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataroles[".add"] = true;
$tdataroles[".afterAddAction"] = 1;
$tdataroles[".closePopupAfterAdd"] = 1;
$tdataroles[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataroles[".list"] = true;
}



$tdataroles[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataroles[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataroles[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataroles[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataroles[".printFriendly"] = true;
}



$tdataroles[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataroles[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataroles[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataroles[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdataroles[".ajaxCodeSnippetAdded"] = false;

$tdataroles[".buttonsAdded"] = false;

$tdataroles[".addPageEvents"] = false;

// use timepicker for search panel
$tdataroles[".isUseTimeForSearch"] = false;


$tdataroles[".badgeColor"] = "daa520";


$tdataroles[".allSearchFields"] = array();
$tdataroles[".filterFields"] = array();
$tdataroles[".requiredSearchFields"] = array();

$tdataroles[".googleLikeFields"] = array();
$tdataroles[".googleLikeFields"][] = "rol_id";
$tdataroles[".googleLikeFields"][] = "rol_nombre";



$tdataroles[".tableType"] = "list";

$tdataroles[".printerPageOrientation"] = 0;
$tdataroles[".nPrinterPageScale"] = 100;

$tdataroles[".nPrinterSplitRecords"] = 40;

$tdataroles[".geocodingEnabled"] = false;










$tdataroles[".pageSize"] = 20;

$tdataroles[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataroles[".strOrderBy"] = $tstrOrderBy;

$tdataroles[".orderindexes"] = array();


$tdataroles[".sqlHead"] = "SELECT rol_id,  	rol_nombre";
$tdataroles[".sqlFrom"] = "FROM \"public\".roles";
$tdataroles[".sqlWhereExpr"] = "";
$tdataroles[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataroles[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataroles[".arrGroupsPerPage"] = $arrGPP;

$tdataroles[".highlightSearchResults"] = true;

$tableKeysroles = array();
$tableKeysroles[] = "rol_id";
$tdataroles[".Keys"] = $tableKeysroles;


$tdataroles[".hideMobileList"] = array();




//	rol_id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "rol_id";
	$fdata["GoodName"] = "rol_id";
	$fdata["ownerTable"] = "public.roles";
	$fdata["Label"] = GetFieldLabel("public_roles","rol_id");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "rol_id";

		$fdata["sourceSingle"] = "rol_id";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rol_id";

	
	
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


	$tdataroles["rol_id"] = $fdata;
		$tdataroles[".searchableFields"][] = "rol_id";
//	rol_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "rol_nombre";
	$fdata["GoodName"] = "rol_nombre";
	$fdata["ownerTable"] = "public.roles";
	$fdata["Label"] = GetFieldLabel("public_roles","rol_nombre");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "rol_nombre";

		$fdata["sourceSingle"] = "rol_nombre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rol_nombre";

	
	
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
			$edata["EditParams"].= " maxlength=100";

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


	$tdataroles["rol_nombre"] = $fdata;
		$tdataroles[".searchableFields"][] = "rol_nombre";


$tables_data["public.roles"]=&$tdataroles;
$field_labels["public_roles"] = &$fieldLabelsroles;
$fieldToolTips["public_roles"] = &$fieldToolTipsroles;
$placeHolders["public_roles"] = &$placeHoldersroles;
$page_titles["public_roles"] = &$pageTitlesroles;


changeTextControlsToDate( "public.roles" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.roles"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.roles"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.usuarios";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.usuarios";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "usuarios";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.roles"][0] = $masterParams;
				$masterTablesData["public.roles"][0]["masterKeys"] = array();
	$masterTablesData["public.roles"][0]["masterKeys"][]="rol";
				$masterTablesData["public.roles"][0]["detailKeys"] = array();
	$masterTablesData["public.roles"][0]["detailKeys"][]="rol_id";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_roles()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "rol_id,  	rol_nombre";
$proto0["m_strFrom"] = "FROM \"public\".roles";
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
	"m_strName" => "rol_id",
	"m_strTable" => "public.roles",
	"m_srcTableName" => "public.roles"
));

$proto6["m_sql"] = "rol_id";
$proto6["m_srcTableName"] = "public.roles";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "rol_nombre",
	"m_strTable" => "public.roles",
	"m_srcTableName" => "public.roles"
));

$proto8["m_sql"] = "rol_nombre";
$proto8["m_srcTableName"] = "public.roles";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.roles";
$proto11["m_srcTableName"] = "public.roles";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "rol_id";
$proto11["m_columns"][] = "rol_nombre";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".roles";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "public.roles";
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
$proto0["m_srcTableName"]="public.roles";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_roles = createSqlQuery_roles();


	
		;

		

$tdataroles[".sqlquery"] = $queryData_roles;



$tdataroles[".hasEvents"] = false;

?>