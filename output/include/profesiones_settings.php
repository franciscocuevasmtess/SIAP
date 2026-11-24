<?php
$tdataprofesiones = array();
$tdataprofesiones[".searchableFields"] = array();
$tdataprofesiones[".ShortName"] = "profesiones";
$tdataprofesiones[".OwnerID"] = "";
$tdataprofesiones[".OriginalTable"] = "public.profesiones";


$tdataprofesiones[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataprofesiones[".originalPagesByType"] = $tdataprofesiones[".pagesByType"];
$tdataprofesiones[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataprofesiones[".originalPages"] = $tdataprofesiones[".pages"];
$tdataprofesiones[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataprofesiones[".originalDefaultPages"] = $tdataprofesiones[".defaultPages"];

//	field labels
$fieldLabelsprofesiones = array();
$fieldToolTipsprofesiones = array();
$pageTitlesprofesiones = array();
$placeHoldersprofesiones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsprofesiones["Spanish"] = array();
	$fieldToolTipsprofesiones["Spanish"] = array();
	$placeHoldersprofesiones["Spanish"] = array();
	$pageTitlesprofesiones["Spanish"] = array();
	$fieldLabelsprofesiones["Spanish"]["pro_cod"] = "Pro Cod";
	$fieldToolTipsprofesiones["Spanish"]["pro_cod"] = "";
	$placeHoldersprofesiones["Spanish"]["pro_cod"] = "";
	$fieldLabelsprofesiones["Spanish"]["pro_descri"] = "Descripción";
	$fieldToolTipsprofesiones["Spanish"]["pro_descri"] = "";
	$placeHoldersprofesiones["Spanish"]["pro_descri"] = "";
	if (count($fieldToolTipsprofesiones["Spanish"]))
		$tdataprofesiones[".isUseToolTips"] = true;
}


	$tdataprofesiones[".NCSearch"] = true;



$tdataprofesiones[".shortTableName"] = "profesiones";
$tdataprofesiones[".nSecOptions"] = 0;

$tdataprofesiones[".mainTableOwnerID"] = "";
$tdataprofesiones[".entityType"] = 0;
$tdataprofesiones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataprofesiones[".strOriginalTableName"] = "public.profesiones";

	



$tdataprofesiones[".showAddInPopup"] = false;

$tdataprofesiones[".showEditInPopup"] = false;

$tdataprofesiones[".showViewInPopup"] = false;

$tdataprofesiones[".listAjax"] = false;
//	temporary
//$tdataprofesiones[".listAjax"] = false;

	$tdataprofesiones[".audit"] = true;

	$tdataprofesiones[".locking"] = false;


$pages = $tdataprofesiones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataprofesiones[".edit"] = true;
	$tdataprofesiones[".afterEditAction"] = 0;
	$tdataprofesiones[".closePopupAfterEdit"] = 1;
	$tdataprofesiones[".afterEditActionDetTable"] = "funcionarios";
}

if( $pages[PAGE_ADD] ) {
$tdataprofesiones[".add"] = true;
$tdataprofesiones[".afterAddAction"] = 0;
$tdataprofesiones[".closePopupAfterAdd"] = 1;
$tdataprofesiones[".afterAddActionDetTable"] = "funcionarios";
}

if( $pages[PAGE_LIST] ) {
	$tdataprofesiones[".list"] = true;
}



$tdataprofesiones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataprofesiones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataprofesiones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataprofesiones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataprofesiones[".printFriendly"] = true;
}



$tdataprofesiones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataprofesiones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataprofesiones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataprofesiones[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataprofesiones[".ajaxCodeSnippetAdded"] = false;

$tdataprofesiones[".buttonsAdded"] = false;

$tdataprofesiones[".addPageEvents"] = false;

// use timepicker for search panel
$tdataprofesiones[".isUseTimeForSearch"] = false;


$tdataprofesiones[".badgeColor"] = "2F4F4F";


$tdataprofesiones[".allSearchFields"] = array();
$tdataprofesiones[".filterFields"] = array();
$tdataprofesiones[".requiredSearchFields"] = array();

$tdataprofesiones[".googleLikeFields"] = array();
$tdataprofesiones[".googleLikeFields"][] = "pro_cod";
$tdataprofesiones[".googleLikeFields"][] = "pro_descri";



$tdataprofesiones[".tableType"] = "list";

$tdataprofesiones[".printerPageOrientation"] = 0;
$tdataprofesiones[".nPrinterPageScale"] = 100;

$tdataprofesiones[".nPrinterSplitRecords"] = 40;

$tdataprofesiones[".geocodingEnabled"] = false;










$tdataprofesiones[".pageSize"] = 20;

$tdataprofesiones[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataprofesiones[".strOrderBy"] = $tstrOrderBy;

$tdataprofesiones[".orderindexes"] = array();


$tdataprofesiones[".sqlHead"] = "SELECT pro_cod,  	pro_descri";
$tdataprofesiones[".sqlFrom"] = "FROM \"public\".profesiones";
$tdataprofesiones[".sqlWhereExpr"] = "";
$tdataprofesiones[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataprofesiones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataprofesiones[".arrGroupsPerPage"] = $arrGPP;

$tdataprofesiones[".highlightSearchResults"] = true;

$tableKeysprofesiones = array();
$tableKeysprofesiones[] = "pro_cod";
$tdataprofesiones[".Keys"] = $tableKeysprofesiones;


$tdataprofesiones[".hideMobileList"] = array();




//	pro_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "pro_cod";
	$fdata["GoodName"] = "pro_cod";
	$fdata["ownerTable"] = "public.profesiones";
	$fdata["Label"] = GetFieldLabel("public_profesiones","pro_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "pro_cod";

		$fdata["sourceSingle"] = "pro_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pro_cod";

	
	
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


	$tdataprofesiones["pro_cod"] = $fdata;
		$tdataprofesiones[".searchableFields"][] = "pro_cod";
//	pro_descri
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "pro_descri";
	$fdata["GoodName"] = "pro_descri";
	$fdata["ownerTable"] = "public.profesiones";
	$fdata["Label"] = GetFieldLabel("public_profesiones","pro_descri");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "pro_descri";

		$fdata["sourceSingle"] = "pro_descri";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "pro_descri";

	
	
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


	$tdataprofesiones["pro_descri"] = $fdata;
		$tdataprofesiones[".searchableFields"][] = "pro_descri";


$tables_data["public.profesiones"]=&$tdataprofesiones;
$field_labels["public_profesiones"] = &$fieldLabelsprofesiones;
$fieldToolTips["public_profesiones"] = &$fieldToolTipsprofesiones;
$placeHolders["public_profesiones"] = &$placeHoldersprofesiones;
$page_titles["public_profesiones"] = &$pageTitlesprofesiones;


changeTextControlsToDate( "public.profesiones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.profesiones"] = array();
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


		
	$detailsTablesData["public.profesiones"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.profesiones"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.profesiones"][$dIndex]["masterKeys"][]="pro_cod";

				$detailsTablesData["public.profesiones"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.profesiones"][$dIndex]["detailKeys"][]="profesiones_pro_cod";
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


		
	$detailsTablesData["public.profesiones"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.profesiones"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.profesiones"][$dIndex]["masterKeys"][]="pro_cod";

				$detailsTablesData["public.profesiones"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.profesiones"][$dIndex]["detailKeys"][]="profesiones_pro_cod";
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


		
	$detailsTablesData["public.profesiones"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.profesiones"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.profesiones"][$dIndex]["masterKeys"][]="pro_cod";

				$detailsTablesData["public.profesiones"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.profesiones"][$dIndex]["detailKeys"][]="profesiones_pro_cod";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.profesiones"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_profesiones()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "pro_cod,  	pro_descri";
$proto0["m_strFrom"] = "FROM \"public\".profesiones";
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
	"m_strName" => "pro_cod",
	"m_strTable" => "public.profesiones",
	"m_srcTableName" => "public.profesiones"
));

$proto6["m_sql"] = "pro_cod";
$proto6["m_srcTableName"] = "public.profesiones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "pro_descri",
	"m_strTable" => "public.profesiones",
	"m_srcTableName" => "public.profesiones"
));

$proto8["m_sql"] = "pro_descri";
$proto8["m_srcTableName"] = "public.profesiones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.profesiones";
$proto11["m_srcTableName"] = "public.profesiones";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "pro_cod";
$proto11["m_columns"][] = "pro_descri";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".profesiones";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "public.profesiones";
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
$proto0["m_srcTableName"]="public.profesiones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_profesiones = createSqlQuery_profesiones();


	
		;

		

$tdataprofesiones[".sqlquery"] = $queryData_profesiones;



$tdataprofesiones[".hasEvents"] = false;

?>