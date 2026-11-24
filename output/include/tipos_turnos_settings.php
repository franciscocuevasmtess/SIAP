<?php
$tdatatipos_turnos = array();
$tdatatipos_turnos[".searchableFields"] = array();
$tdatatipos_turnos[".ShortName"] = "tipos_turnos";
$tdatatipos_turnos[".OwnerID"] = "";
$tdatatipos_turnos[".OriginalTable"] = "public.tipos_turnos";


$tdatatipos_turnos[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" );
$tdatatipos_turnos[".originalPagesByType"] = $tdatatipos_turnos[".pagesByType"];
$tdatatipos_turnos[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" ) );
$tdatatipos_turnos[".originalPages"] = $tdatatipos_turnos[".pages"];
$tdatatipos_turnos[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"search\":\"search\"}" );
$tdatatipos_turnos[".originalDefaultPages"] = $tdatatipos_turnos[".defaultPages"];

//	field labels
$fieldLabelstipos_turnos = array();
$fieldToolTipstipos_turnos = array();
$pageTitlestipos_turnos = array();
$placeHolderstipos_turnos = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelstipos_turnos["Spanish"] = array();
	$fieldToolTipstipos_turnos["Spanish"] = array();
	$placeHolderstipos_turnos["Spanish"] = array();
	$pageTitlestipos_turnos["Spanish"] = array();
	$fieldLabelstipos_turnos["Spanish"]["tip_cod"] = "Código";
	$fieldToolTipstipos_turnos["Spanish"]["tip_cod"] = "";
	$placeHolderstipos_turnos["Spanish"]["tip_cod"] = "";
	$fieldLabelstipos_turnos["Spanish"]["tip_descripcion"] = "Descripción";
	$fieldToolTipstipos_turnos["Spanish"]["tip_descripcion"] = "";
	$placeHolderstipos_turnos["Spanish"]["tip_descripcion"] = "";
	$fieldLabelstipos_turnos["Spanish"]["tip_especial"] = "Turno Especial";
	$fieldToolTipstipos_turnos["Spanish"]["tip_especial"] = "";
	$placeHolderstipos_turnos["Spanish"]["tip_especial"] = "";
	if (count($fieldToolTipstipos_turnos["Spanish"]))
		$tdatatipos_turnos[".isUseToolTips"] = true;
}


	$tdatatipos_turnos[".NCSearch"] = true;



$tdatatipos_turnos[".shortTableName"] = "tipos_turnos";
$tdatatipos_turnos[".nSecOptions"] = 0;

$tdatatipos_turnos[".mainTableOwnerID"] = "";
$tdatatipos_turnos[".entityType"] = 0;
$tdatatipos_turnos[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatatipos_turnos[".strOriginalTableName"] = "public.tipos_turnos";

	



$tdatatipos_turnos[".showAddInPopup"] = false;

$tdatatipos_turnos[".showEditInPopup"] = false;

$tdatatipos_turnos[".showViewInPopup"] = false;

$tdatatipos_turnos[".listAjax"] = false;
//	temporary
//$tdatatipos_turnos[".listAjax"] = false;

	$tdatatipos_turnos[".audit"] = true;

	$tdatatipos_turnos[".locking"] = false;


$pages = $tdatatipos_turnos[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatatipos_turnos[".edit"] = true;
	$tdatatipos_turnos[".afterEditAction"] = 1;
	$tdatatipos_turnos[".closePopupAfterEdit"] = 1;
	$tdatatipos_turnos[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatatipos_turnos[".add"] = true;
$tdatatipos_turnos[".afterAddAction"] = 1;
$tdatatipos_turnos[".closePopupAfterAdd"] = 1;
$tdatatipos_turnos[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatatipos_turnos[".list"] = true;
}



$tdatatipos_turnos[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatatipos_turnos[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatatipos_turnos[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatatipos_turnos[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatatipos_turnos[".printFriendly"] = true;
}



$tdatatipos_turnos[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatatipos_turnos[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatatipos_turnos[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatatipos_turnos[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatatipos_turnos[".ajaxCodeSnippetAdded"] = false;

$tdatatipos_turnos[".buttonsAdded"] = false;

$tdatatipos_turnos[".addPageEvents"] = false;

// use timepicker for search panel
$tdatatipos_turnos[".isUseTimeForSearch"] = false;


$tdatatipos_turnos[".badgeColor"] = "7B68EE";


$tdatatipos_turnos[".allSearchFields"] = array();
$tdatatipos_turnos[".filterFields"] = array();
$tdatatipos_turnos[".requiredSearchFields"] = array();

$tdatatipos_turnos[".googleLikeFields"] = array();
$tdatatipos_turnos[".googleLikeFields"][] = "tip_cod";
$tdatatipos_turnos[".googleLikeFields"][] = "tip_descripcion";
$tdatatipos_turnos[".googleLikeFields"][] = "tip_especial";



$tdatatipos_turnos[".tableType"] = "list";

$tdatatipos_turnos[".printerPageOrientation"] = 0;
$tdatatipos_turnos[".nPrinterPageScale"] = 100;

$tdatatipos_turnos[".nPrinterSplitRecords"] = 40;

$tdatatipos_turnos[".geocodingEnabled"] = false;










$tdatatipos_turnos[".pageSize"] = 20;

$tdatatipos_turnos[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatatipos_turnos[".strOrderBy"] = $tstrOrderBy;

$tdatatipos_turnos[".orderindexes"] = array();


$tdatatipos_turnos[".sqlHead"] = "SELECT tip_cod,  	tip_descripcion,  	tip_especial";
$tdatatipos_turnos[".sqlFrom"] = "FROM \"public\".tipos_turnos";
$tdatatipos_turnos[".sqlWhereExpr"] = "";
$tdatatipos_turnos[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatipos_turnos[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatipos_turnos[".arrGroupsPerPage"] = $arrGPP;

$tdatatipos_turnos[".highlightSearchResults"] = true;

$tableKeystipos_turnos = array();
$tableKeystipos_turnos[] = "tip_cod";
$tdatatipos_turnos[".Keys"] = $tableKeystipos_turnos;


$tdatatipos_turnos[".hideMobileList"] = array();




//	tip_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tip_cod";
	$fdata["GoodName"] = "tip_cod";
	$fdata["ownerTable"] = "public.tipos_turnos";
	$fdata["Label"] = GetFieldLabel("public_tipos_turnos","tip_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "tip_cod";

		$fdata["sourceSingle"] = "tip_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_cod";

	
	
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


	$tdatatipos_turnos["tip_cod"] = $fdata;
		$tdatatipos_turnos[".searchableFields"][] = "tip_cod";
//	tip_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tip_descripcion";
	$fdata["GoodName"] = "tip_descripcion";
	$fdata["ownerTable"] = "public.tipos_turnos";
	$fdata["Label"] = GetFieldLabel("public_tipos_turnos","tip_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_descripcion";

		$fdata["sourceSingle"] = "tip_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_descripcion";

	
	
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


	$tdatatipos_turnos["tip_descripcion"] = $fdata;
		$tdatatipos_turnos[".searchableFields"][] = "tip_descripcion";
//	tip_especial
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tip_especial";
	$fdata["GoodName"] = "tip_especial";
	$fdata["ownerTable"] = "public.tipos_turnos";
	$fdata["Label"] = GetFieldLabel("public_tipos_turnos","tip_especial");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "tip_especial";

		$fdata["sourceSingle"] = "tip_especial";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_especial";

	
	
			
//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Number");

	
	
	
	
	
	
	
		$vdata["DecimalDigits"] = 0;

	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
		$edata["LookupType"] = 0;
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 4;

	
	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "SI";
	$edata["LookupValues"][] = "NO";

	
	
// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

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


	$tdatatipos_turnos["tip_especial"] = $fdata;
		$tdatatipos_turnos[".searchableFields"][] = "tip_especial";


$tables_data["public.tipos_turnos"]=&$tdatatipos_turnos;
$field_labels["public_tipos_turnos"] = &$fieldLabelstipos_turnos;
$fieldToolTips["public_tipos_turnos"] = &$fieldToolTipstipos_turnos;
$placeHolders["public_tipos_turnos"] = &$placeHolderstipos_turnos;
$page_titles["public_tipos_turnos"] = &$pageTitlestipos_turnos;


changeTextControlsToDate( "public.tipos_turnos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.tipos_turnos"] = array();
//	public.tolerancias
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.tolerancias";
		$detailsParam["dOriginalTable"] = "public.tolerancias";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "tolerancias";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_tolerancias");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.tipos_turnos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.tipos_turnos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.tipos_turnos"][$dIndex]["masterKeys"][]="tip_cod";

				$detailsTablesData["public.tipos_turnos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.tipos_turnos"][$dIndex]["detailKeys"][]="tol_cod_turno";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.tipos_turnos"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_tipos_turnos()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tip_cod,  	tip_descripcion,  	tip_especial";
$proto0["m_strFrom"] = "FROM \"public\".tipos_turnos";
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
	"m_strName" => "tip_cod",
	"m_strTable" => "public.tipos_turnos",
	"m_srcTableName" => "public.tipos_turnos"
));

$proto6["m_sql"] = "tip_cod";
$proto6["m_srcTableName"] = "public.tipos_turnos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_descripcion",
	"m_strTable" => "public.tipos_turnos",
	"m_srcTableName" => "public.tipos_turnos"
));

$proto8["m_sql"] = "tip_descripcion";
$proto8["m_srcTableName"] = "public.tipos_turnos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_especial",
	"m_strTable" => "public.tipos_turnos",
	"m_srcTableName" => "public.tipos_turnos"
));

$proto10["m_sql"] = "tip_especial";
$proto10["m_srcTableName"] = "public.tipos_turnos";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strName"] = "public.tipos_turnos";
$proto13["m_srcTableName"] = "public.tipos_turnos";
$proto13["m_columns"] = array();
$proto13["m_columns"][] = "tip_cod";
$proto13["m_columns"][] = "tip_descripcion";
$proto13["m_columns"][] = "tip_especial";
$obj = new SQLTable($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "\"public\".tipos_turnos";
$proto12["m_alias"] = "";
$proto12["m_srcTableName"] = "public.tipos_turnos";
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
$proto0["m_srcTableName"]="public.tipos_turnos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tipos_turnos = createSqlQuery_tipos_turnos();


	
		;

			

$tdatatipos_turnos[".sqlquery"] = $queryData_tipos_turnos;



$tdatatipos_turnos[".hasEvents"] = false;

?>