<?php
$tdatatipo_feriados = array();
$tdatatipo_feriados[".searchableFields"] = array();
$tdatatipo_feriados[".ShortName"] = "tipo_feriados";
$tdatatipo_feriados[".OwnerID"] = "";
$tdatatipo_feriados[".OriginalTable"] = "public.tipo_feriados";


$tdatatipo_feriados[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatatipo_feriados[".originalPagesByType"] = $tdatatipo_feriados[".pagesByType"];
$tdatatipo_feriados[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatatipo_feriados[".originalPages"] = $tdatatipo_feriados[".pages"];
$tdatatipo_feriados[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatatipo_feriados[".originalDefaultPages"] = $tdatatipo_feriados[".defaultPages"];

//	field labels
$fieldLabelstipo_feriados = array();
$fieldToolTipstipo_feriados = array();
$pageTitlestipo_feriados = array();
$placeHolderstipo_feriados = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelstipo_feriados["Spanish"] = array();
	$fieldToolTipstipo_feriados["Spanish"] = array();
	$placeHolderstipo_feriados["Spanish"] = array();
	$pageTitlestipo_feriados["Spanish"] = array();
	$fieldLabelstipo_feriados["Spanish"]["tif_cod"] = "Tif Cod";
	$fieldToolTipstipo_feriados["Spanish"]["tif_cod"] = "";
	$placeHolderstipo_feriados["Spanish"]["tif_cod"] = "";
	$fieldLabelstipo_feriados["Spanish"]["tif_descripcion"] = "Descripción";
	$fieldToolTipstipo_feriados["Spanish"]["tif_descripcion"] = "";
	$placeHolderstipo_feriados["Spanish"]["tif_descripcion"] = "";
	if (count($fieldToolTipstipo_feriados["Spanish"]))
		$tdatatipo_feriados[".isUseToolTips"] = true;
}


	$tdatatipo_feriados[".NCSearch"] = true;



$tdatatipo_feriados[".shortTableName"] = "tipo_feriados";
$tdatatipo_feriados[".nSecOptions"] = 0;

$tdatatipo_feriados[".mainTableOwnerID"] = "";
$tdatatipo_feriados[".entityType"] = 0;
$tdatatipo_feriados[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatatipo_feriados[".strOriginalTableName"] = "public.tipo_feriados";

	



$tdatatipo_feriados[".showAddInPopup"] = false;

$tdatatipo_feriados[".showEditInPopup"] = false;

$tdatatipo_feriados[".showViewInPopup"] = false;

$tdatatipo_feriados[".listAjax"] = false;
//	temporary
//$tdatatipo_feriados[".listAjax"] = false;

	$tdatatipo_feriados[".audit"] = true;

	$tdatatipo_feriados[".locking"] = false;


$pages = $tdatatipo_feriados[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatatipo_feriados[".edit"] = true;
	$tdatatipo_feriados[".afterEditAction"] = 0;
	$tdatatipo_feriados[".closePopupAfterEdit"] = 1;
	$tdatatipo_feriados[".afterEditActionDetTable"] = "public.feriados";
}

if( $pages[PAGE_ADD] ) {
$tdatatipo_feriados[".add"] = true;
$tdatatipo_feriados[".afterAddAction"] = 0;
$tdatatipo_feriados[".closePopupAfterAdd"] = 1;
$tdatatipo_feriados[".afterAddActionDetTable"] = "public.feriados";
}

if( $pages[PAGE_LIST] ) {
	$tdatatipo_feriados[".list"] = true;
}



$tdatatipo_feriados[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatatipo_feriados[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatatipo_feriados[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatatipo_feriados[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatatipo_feriados[".printFriendly"] = true;
}



$tdatatipo_feriados[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatatipo_feriados[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatatipo_feriados[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatatipo_feriados[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatatipo_feriados[".ajaxCodeSnippetAdded"] = false;

$tdatatipo_feriados[".buttonsAdded"] = false;

$tdatatipo_feriados[".addPageEvents"] = false;

// use timepicker for search panel
$tdatatipo_feriados[".isUseTimeForSearch"] = false;


$tdatatipo_feriados[".badgeColor"] = "DB7093";


$tdatatipo_feriados[".allSearchFields"] = array();
$tdatatipo_feriados[".filterFields"] = array();
$tdatatipo_feriados[".requiredSearchFields"] = array();

$tdatatipo_feriados[".googleLikeFields"] = array();
$tdatatipo_feriados[".googleLikeFields"][] = "tif_cod";
$tdatatipo_feriados[".googleLikeFields"][] = "tif_descripcion";



$tdatatipo_feriados[".tableType"] = "list";

$tdatatipo_feriados[".printerPageOrientation"] = 0;
$tdatatipo_feriados[".nPrinterPageScale"] = 100;

$tdatatipo_feriados[".nPrinterSplitRecords"] = 40;

$tdatatipo_feriados[".geocodingEnabled"] = false;










$tdatatipo_feriados[".pageSize"] = 20;

$tdatatipo_feriados[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatatipo_feriados[".strOrderBy"] = $tstrOrderBy;

$tdatatipo_feriados[".orderindexes"] = array();


$tdatatipo_feriados[".sqlHead"] = "SELECT tif_cod,  	tif_descripcion";
$tdatatipo_feriados[".sqlFrom"] = "FROM \"public\".tipo_feriados";
$tdatatipo_feriados[".sqlWhereExpr"] = "";
$tdatatipo_feriados[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatipo_feriados[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatipo_feriados[".arrGroupsPerPage"] = $arrGPP;

$tdatatipo_feriados[".highlightSearchResults"] = true;

$tableKeystipo_feriados = array();
$tableKeystipo_feriados[] = "tif_cod";
$tdatatipo_feriados[".Keys"] = $tableKeystipo_feriados;


$tdatatipo_feriados[".hideMobileList"] = array();




//	tif_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tif_cod";
	$fdata["GoodName"] = "tif_cod";
	$fdata["ownerTable"] = "public.tipo_feriados";
	$fdata["Label"] = GetFieldLabel("public_tipo_feriados","tif_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "tif_cod";

		$fdata["sourceSingle"] = "tif_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tif_cod";

	
	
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


	$tdatatipo_feriados["tif_cod"] = $fdata;
		$tdatatipo_feriados[".searchableFields"][] = "tif_cod";
//	tif_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tif_descripcion";
	$fdata["GoodName"] = "tif_descripcion";
	$fdata["ownerTable"] = "public.tipo_feriados";
	$fdata["Label"] = GetFieldLabel("public_tipo_feriados","tif_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tif_descripcion";

		$fdata["sourceSingle"] = "tif_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tif_descripcion";

	
	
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


	$tdatatipo_feriados["tif_descripcion"] = $fdata;
		$tdatatipo_feriados[".searchableFields"][] = "tif_descripcion";


$tables_data["public.tipo_feriados"]=&$tdatatipo_feriados;
$field_labels["public_tipo_feriados"] = &$fieldLabelstipo_feriados;
$fieldToolTips["public_tipo_feriados"] = &$fieldToolTipstipo_feriados;
$placeHolders["public_tipo_feriados"] = &$placeHolderstipo_feriados;
$page_titles["public_tipo_feriados"] = &$pageTitlestipo_feriados;


changeTextControlsToDate( "public.tipo_feriados" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.tipo_feriados"] = array();
//	public.feriados
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.feriados";
		$detailsParam["dOriginalTable"] = "public.feriados";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "feriados";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_feriados");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.tipo_feriados"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.tipo_feriados"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.tipo_feriados"][$dIndex]["masterKeys"][]="tif_cod";

				$detailsTablesData["public.tipo_feriados"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.tipo_feriados"][$dIndex]["detailKeys"][]="fer_cod_tipo";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.tipo_feriados"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_tipo_feriados()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tif_cod,  	tif_descripcion";
$proto0["m_strFrom"] = "FROM \"public\".tipo_feriados";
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
	"m_strName" => "tif_cod",
	"m_strTable" => "public.tipo_feriados",
	"m_srcTableName" => "public.tipo_feriados"
));

$proto6["m_sql"] = "tif_cod";
$proto6["m_srcTableName"] = "public.tipo_feriados";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tif_descripcion",
	"m_strTable" => "public.tipo_feriados",
	"m_srcTableName" => "public.tipo_feriados"
));

$proto8["m_sql"] = "tif_descripcion";
$proto8["m_srcTableName"] = "public.tipo_feriados";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.tipo_feriados";
$proto11["m_srcTableName"] = "public.tipo_feriados";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "tif_cod";
$proto11["m_columns"][] = "tif_descripcion";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".tipo_feriados";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "public.tipo_feriados";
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
$proto0["m_srcTableName"]="public.tipo_feriados";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tipo_feriados = createSqlQuery_tipo_feriados();


	
		;

		

$tdatatipo_feriados[".sqlquery"] = $queryData_tipo_feriados;



$tdatatipo_feriados[".hasEvents"] = false;

?>