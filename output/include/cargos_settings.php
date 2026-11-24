<?php
$tdatacargos = array();
$tdatacargos[".searchableFields"] = array();
$tdatacargos[".ShortName"] = "cargos";
$tdatacargos[".OwnerID"] = "";
$tdatacargos[".OriginalTable"] = "public.cargos";


$tdatacargos[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatacargos[".originalPagesByType"] = $tdatacargos[".pagesByType"];
$tdatacargos[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatacargos[".originalPages"] = $tdatacargos[".pages"];
$tdatacargos[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatacargos[".originalDefaultPages"] = $tdatacargos[".defaultPages"];

//	field labels
$fieldLabelscargos = array();
$fieldToolTipscargos = array();
$pageTitlescargos = array();
$placeHolderscargos = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelscargos["Spanish"] = array();
	$fieldToolTipscargos["Spanish"] = array();
	$placeHolderscargos["Spanish"] = array();
	$pageTitlescargos["Spanish"] = array();
	$fieldLabelscargos["Spanish"]["car_cod"] = "Car Cod";
	$fieldToolTipscargos["Spanish"]["car_cod"] = "";
	$placeHolderscargos["Spanish"]["car_cod"] = "";
	$fieldLabelscargos["Spanish"]["car_descri"] = "Descripción";
	$fieldToolTipscargos["Spanish"]["car_descri"] = "";
	$placeHolderscargos["Spanish"]["car_descri"] = "";
	$fieldLabelscargos["Spanish"]["car_cod_tipo_cargo"] = "Tipo de cargo";
	$fieldToolTipscargos["Spanish"]["car_cod_tipo_cargo"] = "";
	$placeHolderscargos["Spanish"]["car_cod_tipo_cargo"] = "";
	if (count($fieldToolTipscargos["Spanish"]))
		$tdatacargos[".isUseToolTips"] = true;
}


	$tdatacargos[".NCSearch"] = true;



$tdatacargos[".shortTableName"] = "cargos";
$tdatacargos[".nSecOptions"] = 0;

$tdatacargos[".mainTableOwnerID"] = "";
$tdatacargos[".entityType"] = 0;
$tdatacargos[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatacargos[".strOriginalTableName"] = "public.cargos";

	



$tdatacargos[".showAddInPopup"] = false;

$tdatacargos[".showEditInPopup"] = false;

$tdatacargos[".showViewInPopup"] = false;

$tdatacargos[".listAjax"] = false;
//	temporary
//$tdatacargos[".listAjax"] = false;

	$tdatacargos[".audit"] = true;

	$tdatacargos[".locking"] = false;


$pages = $tdatacargos[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatacargos[".edit"] = true;
	$tdatacargos[".afterEditAction"] = 0;
	$tdatacargos[".closePopupAfterEdit"] = 1;
	$tdatacargos[".afterEditActionDetTable"] = "public.tolerancias";
}

if( $pages[PAGE_ADD] ) {
$tdatacargos[".add"] = true;
$tdatacargos[".afterAddAction"] = 0;
$tdatacargos[".closePopupAfterAdd"] = 1;
$tdatacargos[".afterAddActionDetTable"] = "public.tolerancias";
}

if( $pages[PAGE_LIST] ) {
	$tdatacargos[".list"] = true;
}



$tdatacargos[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatacargos[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatacargos[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatacargos[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatacargos[".printFriendly"] = true;
}



$tdatacargos[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatacargos[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatacargos[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatacargos[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatacargos[".ajaxCodeSnippetAdded"] = false;

$tdatacargos[".buttonsAdded"] = false;

$tdatacargos[".addPageEvents"] = false;

// use timepicker for search panel
$tdatacargos[".isUseTimeForSearch"] = false;


$tdatacargos[".badgeColor"] = "5F9EA0";


$tdatacargos[".allSearchFields"] = array();
$tdatacargos[".filterFields"] = array();
$tdatacargos[".requiredSearchFields"] = array();

$tdatacargos[".googleLikeFields"] = array();
$tdatacargos[".googleLikeFields"][] = "car_cod";
$tdatacargos[".googleLikeFields"][] = "car_descri";
$tdatacargos[".googleLikeFields"][] = "car_cod_tipo_cargo";



$tdatacargos[".tableType"] = "list";

$tdatacargos[".printerPageOrientation"] = 0;
$tdatacargos[".nPrinterPageScale"] = 100;

$tdatacargos[".nPrinterSplitRecords"] = 40;

$tdatacargos[".geocodingEnabled"] = false;










$tdatacargos[".pageSize"] = 20;

$tdatacargos[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatacargos[".strOrderBy"] = $tstrOrderBy;

$tdatacargos[".orderindexes"] = array();


$tdatacargos[".sqlHead"] = "SELECT car_cod,  	car_descri,  	car_cod_tipo_cargo";
$tdatacargos[".sqlFrom"] = "FROM \"public\".cargos";
$tdatacargos[".sqlWhereExpr"] = "";
$tdatacargos[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatacargos[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatacargos[".arrGroupsPerPage"] = $arrGPP;

$tdatacargos[".highlightSearchResults"] = true;

$tableKeyscargos = array();
$tableKeyscargos[] = "car_cod";
$tdatacargos[".Keys"] = $tableKeyscargos;


$tdatacargos[".hideMobileList"] = array();




//	car_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "car_cod";
	$fdata["GoodName"] = "car_cod";
	$fdata["ownerTable"] = "public.cargos";
	$fdata["Label"] = GetFieldLabel("public_cargos","car_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "car_cod";

		$fdata["sourceSingle"] = "car_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "car_cod";

	
	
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


	$tdatacargos["car_cod"] = $fdata;
		$tdatacargos[".searchableFields"][] = "car_cod";
//	car_descri
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "car_descri";
	$fdata["GoodName"] = "car_descri";
	$fdata["ownerTable"] = "public.cargos";
	$fdata["Label"] = GetFieldLabel("public_cargos","car_descri");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "car_descri";

		$fdata["sourceSingle"] = "car_descri";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "car_descri";

	
	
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


	$tdatacargos["car_descri"] = $fdata;
		$tdatacargos[".searchableFields"][] = "car_descri";
//	car_cod_tipo_cargo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "car_cod_tipo_cargo";
	$fdata["GoodName"] = "car_cod_tipo_cargo";
	$fdata["ownerTable"] = "public.cargos";
	$fdata["Label"] = GetFieldLabel("public_cargos","car_cod_tipo_cargo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "car_cod_tipo_cargo";

		$fdata["sourceSingle"] = "car_cod_tipo_cargo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "car_cod_tipo_cargo";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.tipo_cargos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tic_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tic_descripcion";

	

	
	$edata["LookupOrderBy"] = "tic_cod";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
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


	$tdatacargos["car_cod_tipo_cargo"] = $fdata;
		$tdatacargos[".searchableFields"][] = "car_cod_tipo_cargo";


$tables_data["public.cargos"]=&$tdatacargos;
$field_labels["public_cargos"] = &$fieldLabelscargos;
$fieldToolTips["public_cargos"] = &$fieldToolTipscargos;
$placeHolders["public_cargos"] = &$placeHolderscargos;
$page_titles["public_cargos"] = &$pageTitlescargos;


changeTextControlsToDate( "public.cargos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.cargos"] = array();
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


		
	$detailsTablesData["public.cargos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.cargos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.cargos"][$dIndex]["masterKeys"][]="car_cod";

				$detailsTablesData["public.cargos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.cargos"][$dIndex]["detailKeys"][]="tol_cod_cargo";
//	designaciones
	
	

		$dIndex = 1;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="designaciones";
		$detailsParam["dOriginalTable"] = "public.designaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "designaciones1";
	$detailsParam["dCaptionTable"] = GetTableCaption("designaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.cargos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.cargos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.cargos"][$dIndex]["masterKeys"][]="car_cod";

				$detailsTablesData["public.cargos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.cargos"][$dIndex]["detailKeys"][]="des_cod_cargo";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.cargos"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_cargos()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "car_cod,  	car_descri,  	car_cod_tipo_cargo";
$proto0["m_strFrom"] = "FROM \"public\".cargos";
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
	"m_strName" => "car_cod",
	"m_strTable" => "public.cargos",
	"m_srcTableName" => "public.cargos"
));

$proto6["m_sql"] = "car_cod";
$proto6["m_srcTableName"] = "public.cargos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "car_descri",
	"m_strTable" => "public.cargos",
	"m_srcTableName" => "public.cargos"
));

$proto8["m_sql"] = "car_descri";
$proto8["m_srcTableName"] = "public.cargos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "car_cod_tipo_cargo",
	"m_strTable" => "public.cargos",
	"m_srcTableName" => "public.cargos"
));

$proto10["m_sql"] = "car_cod_tipo_cargo";
$proto10["m_srcTableName"] = "public.cargos";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strName"] = "public.cargos";
$proto13["m_srcTableName"] = "public.cargos";
$proto13["m_columns"] = array();
$proto13["m_columns"][] = "car_cod";
$proto13["m_columns"][] = "car_descri";
$proto13["m_columns"][] = "car_cod_tipo_cargo";
$obj = new SQLTable($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "\"public\".cargos";
$proto12["m_alias"] = "";
$proto12["m_srcTableName"] = "public.cargos";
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
$proto0["m_srcTableName"]="public.cargos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_cargos = createSqlQuery_cargos();


	
		;

			

$tdatacargos[".sqlquery"] = $queryData_cargos;



$tdatacargos[".hasEvents"] = false;

?>