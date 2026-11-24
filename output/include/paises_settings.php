<?php
$tdatapaises = array();
$tdatapaises[".searchableFields"] = array();
$tdatapaises[".ShortName"] = "paises";
$tdatapaises[".OwnerID"] = "";
$tdatapaises[".OriginalTable"] = "public.paises";


$tdatapaises[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatapaises[".originalPagesByType"] = $tdatapaises[".pagesByType"];
$tdatapaises[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatapaises[".originalPages"] = $tdatapaises[".pages"];
$tdatapaises[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatapaises[".originalDefaultPages"] = $tdatapaises[".defaultPages"];

//	field labels
$fieldLabelspaises = array();
$fieldToolTipspaises = array();
$pageTitlespaises = array();
$placeHolderspaises = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelspaises["Spanish"] = array();
	$fieldToolTipspaises["Spanish"] = array();
	$placeHolderspaises["Spanish"] = array();
	$pageTitlespaises["Spanish"] = array();
	$fieldLabelspaises["Spanish"]["pai_cod"] = "Codigo";
	$fieldToolTipspaises["Spanish"]["pai_cod"] = "";
	$placeHolderspaises["Spanish"]["pai_cod"] = "";
	$fieldLabelspaises["Spanish"]["pai_descri"] = "Descripción";
	$fieldToolTipspaises["Spanish"]["pai_descri"] = "";
	$placeHolderspaises["Spanish"]["pai_descri"] = "";
	if (count($fieldToolTipspaises["Spanish"]))
		$tdatapaises[".isUseToolTips"] = true;
}


	$tdatapaises[".NCSearch"] = true;



$tdatapaises[".shortTableName"] = "paises";
$tdatapaises[".nSecOptions"] = 0;

$tdatapaises[".mainTableOwnerID"] = "";
$tdatapaises[".entityType"] = 0;
$tdatapaises[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatapaises[".strOriginalTableName"] = "public.paises";

	



$tdatapaises[".showAddInPopup"] = false;

$tdatapaises[".showEditInPopup"] = false;

$tdatapaises[".showViewInPopup"] = false;

$tdatapaises[".listAjax"] = false;
//	temporary
//$tdatapaises[".listAjax"] = false;

	$tdatapaises[".audit"] = true;

	$tdatapaises[".locking"] = false;


$pages = $tdatapaises[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatapaises[".edit"] = true;
	$tdatapaises[".afterEditAction"] = 0;
	$tdatapaises[".closePopupAfterEdit"] = 1;
	$tdatapaises[".afterEditActionDetTable"] = "funcionarios";
}

if( $pages[PAGE_ADD] ) {
$tdatapaises[".add"] = true;
$tdatapaises[".afterAddAction"] = 0;
$tdatapaises[".closePopupAfterAdd"] = 1;
$tdatapaises[".afterAddActionDetTable"] = "funcionarios";
}

if( $pages[PAGE_LIST] ) {
	$tdatapaises[".list"] = true;
}



$tdatapaises[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatapaises[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatapaises[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatapaises[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatapaises[".printFriendly"] = true;
}



$tdatapaises[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatapaises[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatapaises[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatapaises[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatapaises[".ajaxCodeSnippetAdded"] = false;

$tdatapaises[".buttonsAdded"] = false;

$tdatapaises[".addPageEvents"] = false;

// use timepicker for search panel
$tdatapaises[".isUseTimeForSearch"] = false;


$tdatapaises[".badgeColor"] = "DB7093";


$tdatapaises[".allSearchFields"] = array();
$tdatapaises[".filterFields"] = array();
$tdatapaises[".requiredSearchFields"] = array();

$tdatapaises[".googleLikeFields"] = array();
$tdatapaises[".googleLikeFields"][] = "pai_cod";
$tdatapaises[".googleLikeFields"][] = "pai_descri";



$tdatapaises[".tableType"] = "list";

$tdatapaises[".printerPageOrientation"] = 0;
$tdatapaises[".nPrinterPageScale"] = 100;

$tdatapaises[".nPrinterSplitRecords"] = 40;

$tdatapaises[".geocodingEnabled"] = false;










$tdatapaises[".pageSize"] = 20;

$tdatapaises[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatapaises[".strOrderBy"] = $tstrOrderBy;

$tdatapaises[".orderindexes"] = array();


$tdatapaises[".sqlHead"] = "SELECT pai_cod,  	pai_descri";
$tdatapaises[".sqlFrom"] = "FROM \"public\".paises";
$tdatapaises[".sqlWhereExpr"] = "";
$tdatapaises[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapaises[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapaises[".arrGroupsPerPage"] = $arrGPP;

$tdatapaises[".highlightSearchResults"] = true;

$tableKeyspaises = array();
$tableKeyspaises[] = "pai_cod";
$tdatapaises[".Keys"] = $tableKeyspaises;


$tdatapaises[".hideMobileList"] = array();




//	pai_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "pai_cod";
	$fdata["GoodName"] = "pai_cod";
	$fdata["ownerTable"] = "public.paises";
	$fdata["Label"] = GetFieldLabel("public_paises","pai_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "pai_cod";

		$fdata["sourceSingle"] = "pai_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pai_cod";

	
	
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


	$tdatapaises["pai_cod"] = $fdata;
		$tdatapaises[".searchableFields"][] = "pai_cod";
//	pai_descri
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "pai_descri";
	$fdata["GoodName"] = "pai_descri";
	$fdata["ownerTable"] = "public.paises";
	$fdata["Label"] = GetFieldLabel("public_paises","pai_descri");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "pai_descri";

		$fdata["sourceSingle"] = "pai_descri";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pai_descri";

	
	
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
			$edata["EditParams"].= " maxlength=40";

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


	$tdatapaises["pai_descri"] = $fdata;
		$tdatapaises[".searchableFields"][] = "pai_descri";


$tables_data["public.paises"]=&$tdatapaises;
$field_labels["public_paises"] = &$fieldLabelspaises;
$fieldToolTips["public_paises"] = &$fieldToolTipspaises;
$placeHolders["public_paises"] = &$placeHolderspaises;
$page_titles["public_paises"] = &$pageTitlespaises;


changeTextControlsToDate( "public.paises" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.paises"] = array();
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


		
	$detailsTablesData["public.paises"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.paises"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.paises"][$dIndex]["masterKeys"][]="pai_cod";

				$detailsTablesData["public.paises"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.paises"][$dIndex]["detailKeys"][]="paises_pai_cod";
//	funcionarios
	
	

		$dIndex = 1;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="funcionarios";
		$detailsParam["dOriginalTable"] = "public.personales";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "funcionarios";
	$detailsParam["dCaptionTable"] = GetTableCaption("funcionarios");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.paises"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.paises"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.paises"][$dIndex]["masterKeys"][]="pai_cod";

				$detailsTablesData["public.paises"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.paises"][$dIndex]["detailKeys"][]="paises_pai_cod";
//	personales_inactivos
	
	

		$dIndex = 2;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="personales_inactivos";
		$detailsParam["dOriginalTable"] = "public.personales";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "personales_inactivos";
	$detailsParam["dCaptionTable"] = GetTableCaption("personales_inactivos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.paises"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.paises"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.paises"][$dIndex]["masterKeys"][]="pai_cod";

				$detailsTablesData["public.paises"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.paises"][$dIndex]["detailKeys"][]="paises_pai_cod";
//	public.departamentos
	
	

		$dIndex = 3;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.departamentos";
		$detailsParam["dOriginalTable"] = "public.departamentos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "departamentos";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_departamentos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.paises"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.paises"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.paises"][$dIndex]["masterKeys"][]="pai_cod";

				$detailsTablesData["public.paises"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.paises"][$dIndex]["detailKeys"][]="dep_cod_pais";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.paises"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_paises()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "pai_cod,  	pai_descri";
$proto0["m_strFrom"] = "FROM \"public\".paises";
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
	"m_strName" => "pai_cod",
	"m_strTable" => "public.paises",
	"m_srcTableName" => "public.paises"
));

$proto6["m_sql"] = "pai_cod";
$proto6["m_srcTableName"] = "public.paises";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "pai_descri",
	"m_strTable" => "public.paises",
	"m_srcTableName" => "public.paises"
));

$proto8["m_sql"] = "pai_descri";
$proto8["m_srcTableName"] = "public.paises";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.paises";
$proto11["m_srcTableName"] = "public.paises";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "pai_cod";
$proto11["m_columns"][] = "pai_descri";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".paises";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "public.paises";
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
$proto0["m_srcTableName"]="public.paises";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_paises = createSqlQuery_paises();


	
		;

		

$tdatapaises[".sqlquery"] = $queryData_paises;



$tdatapaises[".hasEvents"] = false;

?>