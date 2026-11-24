<?php
$tdatainstituciones_origen = array();
$tdatainstituciones_origen[".searchableFields"] = array();
$tdatainstituciones_origen[".ShortName"] = "instituciones_origen";
$tdatainstituciones_origen[".OwnerID"] = "";
$tdatainstituciones_origen[".OriginalTable"] = "public.instituciones_origen";


$tdatainstituciones_origen[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatainstituciones_origen[".originalPagesByType"] = $tdatainstituciones_origen[".pagesByType"];
$tdatainstituciones_origen[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatainstituciones_origen[".originalPages"] = $tdatainstituciones_origen[".pages"];
$tdatainstituciones_origen[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatainstituciones_origen[".originalDefaultPages"] = $tdatainstituciones_origen[".defaultPages"];

//	field labels
$fieldLabelsinstituciones_origen = array();
$fieldToolTipsinstituciones_origen = array();
$pageTitlesinstituciones_origen = array();
$placeHoldersinstituciones_origen = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsinstituciones_origen["Spanish"] = array();
	$fieldToolTipsinstituciones_origen["Spanish"] = array();
	$placeHoldersinstituciones_origen["Spanish"] = array();
	$pageTitlesinstituciones_origen["Spanish"] = array();
	$fieldLabelsinstituciones_origen["Spanish"]["ins_cod"] = "Ins Cod";
	$fieldToolTipsinstituciones_origen["Spanish"]["ins_cod"] = "";
	$placeHoldersinstituciones_origen["Spanish"]["ins_cod"] = "";
	$fieldLabelsinstituciones_origen["Spanish"]["ins_nombre"] = "Nombre";
	$fieldToolTipsinstituciones_origen["Spanish"]["ins_nombre"] = "";
	$placeHoldersinstituciones_origen["Spanish"]["ins_nombre"] = "";
	if (count($fieldToolTipsinstituciones_origen["Spanish"]))
		$tdatainstituciones_origen[".isUseToolTips"] = true;
}


	$tdatainstituciones_origen[".NCSearch"] = true;



$tdatainstituciones_origen[".shortTableName"] = "instituciones_origen";
$tdatainstituciones_origen[".nSecOptions"] = 0;

$tdatainstituciones_origen[".mainTableOwnerID"] = "";
$tdatainstituciones_origen[".entityType"] = 0;
$tdatainstituciones_origen[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatainstituciones_origen[".strOriginalTableName"] = "public.instituciones_origen";

	



$tdatainstituciones_origen[".showAddInPopup"] = false;

$tdatainstituciones_origen[".showEditInPopup"] = false;

$tdatainstituciones_origen[".showViewInPopup"] = false;

$tdatainstituciones_origen[".listAjax"] = false;
//	temporary
//$tdatainstituciones_origen[".listAjax"] = false;

	$tdatainstituciones_origen[".audit"] = true;

	$tdatainstituciones_origen[".locking"] = false;


$pages = $tdatainstituciones_origen[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatainstituciones_origen[".edit"] = true;
	$tdatainstituciones_origen[".afterEditAction"] = 0;
	$tdatainstituciones_origen[".closePopupAfterEdit"] = 1;
	$tdatainstituciones_origen[".afterEditActionDetTable"] = "public.personales";
}

if( $pages[PAGE_ADD] ) {
$tdatainstituciones_origen[".add"] = true;
$tdatainstituciones_origen[".afterAddAction"] = 0;
$tdatainstituciones_origen[".closePopupAfterAdd"] = 1;
$tdatainstituciones_origen[".afterAddActionDetTable"] = "public.personales";
}

if( $pages[PAGE_LIST] ) {
	$tdatainstituciones_origen[".list"] = true;
}



$tdatainstituciones_origen[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatainstituciones_origen[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatainstituciones_origen[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatainstituciones_origen[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatainstituciones_origen[".printFriendly"] = true;
}



$tdatainstituciones_origen[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatainstituciones_origen[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatainstituciones_origen[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatainstituciones_origen[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatainstituciones_origen[".ajaxCodeSnippetAdded"] = false;

$tdatainstituciones_origen[".buttonsAdded"] = false;

$tdatainstituciones_origen[".addPageEvents"] = false;

// use timepicker for search panel
$tdatainstituciones_origen[".isUseTimeForSearch"] = false;


$tdatainstituciones_origen[".badgeColor"] = "E8926F";


$tdatainstituciones_origen[".allSearchFields"] = array();
$tdatainstituciones_origen[".filterFields"] = array();
$tdatainstituciones_origen[".requiredSearchFields"] = array();

$tdatainstituciones_origen[".googleLikeFields"] = array();
$tdatainstituciones_origen[".googleLikeFields"][] = "ins_cod";
$tdatainstituciones_origen[".googleLikeFields"][] = "ins_nombre";



$tdatainstituciones_origen[".tableType"] = "list";

$tdatainstituciones_origen[".printerPageOrientation"] = 0;
$tdatainstituciones_origen[".nPrinterPageScale"] = 100;

$tdatainstituciones_origen[".nPrinterSplitRecords"] = 40;

$tdatainstituciones_origen[".geocodingEnabled"] = false;










$tdatainstituciones_origen[".pageSize"] = 20;

$tdatainstituciones_origen[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatainstituciones_origen[".strOrderBy"] = $tstrOrderBy;

$tdatainstituciones_origen[".orderindexes"] = array();


$tdatainstituciones_origen[".sqlHead"] = "SELECT ins_cod,  	ins_nombre";
$tdatainstituciones_origen[".sqlFrom"] = "FROM \"public\".instituciones_origen";
$tdatainstituciones_origen[".sqlWhereExpr"] = "";
$tdatainstituciones_origen[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatainstituciones_origen[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatainstituciones_origen[".arrGroupsPerPage"] = $arrGPP;

$tdatainstituciones_origen[".highlightSearchResults"] = true;

$tableKeysinstituciones_origen = array();
$tableKeysinstituciones_origen[] = "ins_cod";
$tdatainstituciones_origen[".Keys"] = $tableKeysinstituciones_origen;


$tdatainstituciones_origen[".hideMobileList"] = array();




//	ins_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ins_cod";
	$fdata["GoodName"] = "ins_cod";
	$fdata["ownerTable"] = "public.instituciones_origen";
	$fdata["Label"] = GetFieldLabel("public_instituciones_origen","ins_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "ins_cod";

		$fdata["sourceSingle"] = "ins_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ins_cod";

	
	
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


	$tdatainstituciones_origen["ins_cod"] = $fdata;
		$tdatainstituciones_origen[".searchableFields"][] = "ins_cod";
//	ins_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ins_nombre";
	$fdata["GoodName"] = "ins_nombre";
	$fdata["ownerTable"] = "public.instituciones_origen";
	$fdata["Label"] = GetFieldLabel("public_instituciones_origen","ins_nombre");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ins_nombre";

		$fdata["sourceSingle"] = "ins_nombre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ins_nombre";

	
	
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
			$edata["EditParams"].= " maxlength=255";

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


	$tdatainstituciones_origen["ins_nombre"] = $fdata;
		$tdatainstituciones_origen[".searchableFields"][] = "ins_nombre";


$tables_data["public.instituciones_origen"]=&$tdatainstituciones_origen;
$field_labels["public_instituciones_origen"] = &$fieldLabelsinstituciones_origen;
$fieldToolTips["public_instituciones_origen"] = &$fieldToolTipsinstituciones_origen;
$placeHolders["public_instituciones_origen"] = &$placeHoldersinstituciones_origen;
$page_titles["public_instituciones_origen"] = &$pageTitlesinstituciones_origen;


changeTextControlsToDate( "public.instituciones_origen" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.instituciones_origen"] = array();
//	public.personales
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.personales";
		$detailsParam["dOriginalTable"] = "public.personales";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "personales";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_personales");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.instituciones_origen"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.instituciones_origen"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.instituciones_origen"][$dIndex]["masterKeys"][]="ins_cod";

				$detailsTablesData["public.instituciones_origen"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.instituciones_origen"][$dIndex]["detailKeys"][]="per_institucion_origen";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.instituciones_origen"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_instituciones_origen()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "ins_cod,  	ins_nombre";
$proto0["m_strFrom"] = "FROM \"public\".instituciones_origen";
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
	"m_strName" => "ins_cod",
	"m_strTable" => "public.instituciones_origen",
	"m_srcTableName" => "public.instituciones_origen"
));

$proto6["m_sql"] = "ins_cod";
$proto6["m_srcTableName"] = "public.instituciones_origen";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "ins_nombre",
	"m_strTable" => "public.instituciones_origen",
	"m_srcTableName" => "public.instituciones_origen"
));

$proto8["m_sql"] = "ins_nombre";
$proto8["m_srcTableName"] = "public.instituciones_origen";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.instituciones_origen";
$proto11["m_srcTableName"] = "public.instituciones_origen";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "ins_cod";
$proto11["m_columns"][] = "ins_nombre";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".instituciones_origen";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "public.instituciones_origen";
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
$proto0["m_srcTableName"]="public.instituciones_origen";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_instituciones_origen = createSqlQuery_instituciones_origen();


	
		;

		

$tdatainstituciones_origen[".sqlquery"] = $queryData_instituciones_origen;



$tdatainstituciones_origen[".hasEvents"] = false;

?>