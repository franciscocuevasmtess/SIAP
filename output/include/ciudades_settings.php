<?php
$tdataciudades = array();
$tdataciudades[".searchableFields"] = array();
$tdataciudades[".ShortName"] = "ciudades";
$tdataciudades[".OwnerID"] = "";
$tdataciudades[".OriginalTable"] = "public.ciudades";


$tdataciudades[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" );
$tdataciudades[".originalPagesByType"] = $tdataciudades[".pagesByType"];
$tdataciudades[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" ) );
$tdataciudades[".originalPages"] = $tdataciudades[".pages"];
$tdataciudades[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"search\":\"search\"}" );
$tdataciudades[".originalDefaultPages"] = $tdataciudades[".defaultPages"];

//	field labels
$fieldLabelsciudades = array();
$fieldToolTipsciudades = array();
$pageTitlesciudades = array();
$placeHoldersciudades = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsciudades["Spanish"] = array();
	$fieldToolTipsciudades["Spanish"] = array();
	$placeHoldersciudades["Spanish"] = array();
	$pageTitlesciudades["Spanish"] = array();
	$fieldLabelsciudades["Spanish"]["ciu_cod"] = "Ciu Cod";
	$fieldToolTipsciudades["Spanish"]["ciu_cod"] = "";
	$placeHoldersciudades["Spanish"]["ciu_cod"] = "";
	$fieldLabelsciudades["Spanish"]["ciu_descri"] = "Descripción";
	$fieldToolTipsciudades["Spanish"]["ciu_descri"] = "";
	$placeHoldersciudades["Spanish"]["ciu_descri"] = "";
	$fieldLabelsciudades["Spanish"]["ciu_cod_departamento"] = "Departamento";
	$fieldToolTipsciudades["Spanish"]["ciu_cod_departamento"] = "";
	$placeHoldersciudades["Spanish"]["ciu_cod_departamento"] = "";
	if (count($fieldToolTipsciudades["Spanish"]))
		$tdataciudades[".isUseToolTips"] = true;
}


	$tdataciudades[".NCSearch"] = true;



$tdataciudades[".shortTableName"] = "ciudades";
$tdataciudades[".nSecOptions"] = 0;

$tdataciudades[".mainTableOwnerID"] = "";
$tdataciudades[".entityType"] = 0;
$tdataciudades[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataciudades[".strOriginalTableName"] = "public.ciudades";

	



$tdataciudades[".showAddInPopup"] = false;

$tdataciudades[".showEditInPopup"] = false;

$tdataciudades[".showViewInPopup"] = false;

$tdataciudades[".listAjax"] = false;
//	temporary
//$tdataciudades[".listAjax"] = false;

	$tdataciudades[".audit"] = true;

	$tdataciudades[".locking"] = false;


$pages = $tdataciudades[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataciudades[".edit"] = true;
	$tdataciudades[".afterEditAction"] = 0;
	$tdataciudades[".closePopupAfterEdit"] = 1;
	$tdataciudades[".afterEditActionDetTable"] = "funcionarios";
}

if( $pages[PAGE_ADD] ) {
$tdataciudades[".add"] = true;
$tdataciudades[".afterAddAction"] = 0;
$tdataciudades[".closePopupAfterAdd"] = 1;
$tdataciudades[".afterAddActionDetTable"] = "funcionarios";
}

if( $pages[PAGE_LIST] ) {
	$tdataciudades[".list"] = true;
}



$tdataciudades[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataciudades[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataciudades[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataciudades[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataciudades[".printFriendly"] = true;
}



$tdataciudades[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataciudades[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataciudades[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataciudades[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdataciudades[".ajaxCodeSnippetAdded"] = false;

$tdataciudades[".buttonsAdded"] = false;

$tdataciudades[".addPageEvents"] = false;

// use timepicker for search panel
$tdataciudades[".isUseTimeForSearch"] = false;


$tdataciudades[".badgeColor"] = "2F4F4F";


$tdataciudades[".allSearchFields"] = array();
$tdataciudades[".filterFields"] = array();
$tdataciudades[".requiredSearchFields"] = array();

$tdataciudades[".googleLikeFields"] = array();
$tdataciudades[".googleLikeFields"][] = "ciu_cod";
$tdataciudades[".googleLikeFields"][] = "ciu_descri";
$tdataciudades[".googleLikeFields"][] = "ciu_cod_departamento";



$tdataciudades[".tableType"] = "list";

$tdataciudades[".printerPageOrientation"] = 0;
$tdataciudades[".nPrinterPageScale"] = 100;

$tdataciudades[".nPrinterSplitRecords"] = 40;

$tdataciudades[".geocodingEnabled"] = false;










$tdataciudades[".pageSize"] = 20;

$tdataciudades[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataciudades[".strOrderBy"] = $tstrOrderBy;

$tdataciudades[".orderindexes"] = array();


$tdataciudades[".sqlHead"] = "SELECT ciu_cod,  	ciu_descri,  	ciu_cod_departamento";
$tdataciudades[".sqlFrom"] = "FROM \"public\".ciudades";
$tdataciudades[".sqlWhereExpr"] = "";
$tdataciudades[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataciudades[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataciudades[".arrGroupsPerPage"] = $arrGPP;

$tdataciudades[".highlightSearchResults"] = true;

$tableKeysciudades = array();
$tableKeysciudades[] = "ciu_cod";
$tdataciudades[".Keys"] = $tableKeysciudades;


$tdataciudades[".hideMobileList"] = array();




//	ciu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ciu_cod";
	$fdata["GoodName"] = "ciu_cod";
	$fdata["ownerTable"] = "public.ciudades";
	$fdata["Label"] = GetFieldLabel("public_ciudades","ciu_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "ciu_cod";

		$fdata["sourceSingle"] = "ciu_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ciu_cod";

	
	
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


	$tdataciudades["ciu_cod"] = $fdata;
		$tdataciudades[".searchableFields"][] = "ciu_cod";
//	ciu_descri
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ciu_descri";
	$fdata["GoodName"] = "ciu_descri";
	$fdata["ownerTable"] = "public.ciudades";
	$fdata["Label"] = GetFieldLabel("public_ciudades","ciu_descri");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ciu_descri";

		$fdata["sourceSingle"] = "ciu_descri";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ciu_descri";

	
	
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


	$tdataciudades["ciu_descri"] = $fdata;
		$tdataciudades[".searchableFields"][] = "ciu_descri";
//	ciu_cod_departamento
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ciu_cod_departamento";
	$fdata["GoodName"] = "ciu_cod_departamento";
	$fdata["ownerTable"] = "public.ciudades";
	$fdata["Label"] = GetFieldLabel("public_ciudades","ciu_cod_departamento");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ciu_cod_departamento";

		$fdata["sourceSingle"] = "ciu_cod_departamento";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ciu_cod_departamento";

	
	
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
	$edata["LookupTable"] = "public.departamentos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "dep_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "departamento";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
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


	$tdataciudades["ciu_cod_departamento"] = $fdata;
		$tdataciudades[".searchableFields"][] = "ciu_cod_departamento";


$tables_data["public.ciudades"]=&$tdataciudades;
$field_labels["public_ciudades"] = &$fieldLabelsciudades;
$fieldToolTips["public_ciudades"] = &$fieldToolTipsciudades;
$placeHolders["public_ciudades"] = &$placeHoldersciudades;
$page_titles["public_ciudades"] = &$pageTitlesciudades;


changeTextControlsToDate( "public.ciudades" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.ciudades"] = array();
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


		
	$detailsTablesData["public.ciudades"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.ciudades"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.ciudades"][$dIndex]["masterKeys"][]="ciu_cod";

				$detailsTablesData["public.ciudades"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.ciudades"][$dIndex]["detailKeys"][]="ciudades_ciu_cod";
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


		
	$detailsTablesData["public.ciudades"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.ciudades"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.ciudades"][$dIndex]["masterKeys"][]="ciu_cod";

				$detailsTablesData["public.ciudades"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.ciudades"][$dIndex]["detailKeys"][]="ciudades_ciu_cod";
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


		
	$detailsTablesData["public.ciudades"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.ciudades"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.ciudades"][$dIndex]["masterKeys"][]="ciu_cod";

				$detailsTablesData["public.ciudades"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.ciudades"][$dIndex]["detailKeys"][]="ciudades_ciu_cod";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.ciudades"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.departamentos";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.departamentos";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "departamentos";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.ciudades"][0] = $masterParams;
				$masterTablesData["public.ciudades"][0]["masterKeys"] = array();
	$masterTablesData["public.ciudades"][0]["masterKeys"][]="dep_cod";
				$masterTablesData["public.ciudades"][0]["detailKeys"] = array();
	$masterTablesData["public.ciudades"][0]["detailKeys"][]="ciu_cod_departamento";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_ciudades()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "ciu_cod,  	ciu_descri,  	ciu_cod_departamento";
$proto0["m_strFrom"] = "FROM \"public\".ciudades";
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
	"m_strName" => "ciu_cod",
	"m_strTable" => "public.ciudades",
	"m_srcTableName" => "public.ciudades"
));

$proto6["m_sql"] = "ciu_cod";
$proto6["m_srcTableName"] = "public.ciudades";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "ciu_descri",
	"m_strTable" => "public.ciudades",
	"m_srcTableName" => "public.ciudades"
));

$proto8["m_sql"] = "ciu_descri";
$proto8["m_srcTableName"] = "public.ciudades";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "ciu_cod_departamento",
	"m_strTable" => "public.ciudades",
	"m_srcTableName" => "public.ciudades"
));

$proto10["m_sql"] = "ciu_cod_departamento";
$proto10["m_srcTableName"] = "public.ciudades";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strName"] = "public.ciudades";
$proto13["m_srcTableName"] = "public.ciudades";
$proto13["m_columns"] = array();
$proto13["m_columns"][] = "ciu_cod";
$proto13["m_columns"][] = "ciu_descri";
$proto13["m_columns"][] = "ciu_cod_departamento";
$obj = new SQLTable($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "\"public\".ciudades";
$proto12["m_alias"] = "";
$proto12["m_srcTableName"] = "public.ciudades";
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
$proto0["m_srcTableName"]="public.ciudades";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_ciudades = createSqlQuery_ciudades();


	
		;

			

$tdataciudades[".sqlquery"] = $queryData_ciudades;



$tdataciudades[".hasEvents"] = false;

?>