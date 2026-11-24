<?php
$tdatadepartamentos = array();
$tdatadepartamentos[".searchableFields"] = array();
$tdatadepartamentos[".ShortName"] = "departamentos";
$tdatadepartamentos[".OwnerID"] = "";
$tdatadepartamentos[".OriginalTable"] = "public.departamentos";


$tdatadepartamentos[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatadepartamentos[".originalPagesByType"] = $tdatadepartamentos[".pagesByType"];
$tdatadepartamentos[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatadepartamentos[".originalPages"] = $tdatadepartamentos[".pages"];
$tdatadepartamentos[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatadepartamentos[".originalDefaultPages"] = $tdatadepartamentos[".defaultPages"];

//	field labels
$fieldLabelsdepartamentos = array();
$fieldToolTipsdepartamentos = array();
$pageTitlesdepartamentos = array();
$placeHoldersdepartamentos = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsdepartamentos["Spanish"] = array();
	$fieldToolTipsdepartamentos["Spanish"] = array();
	$placeHoldersdepartamentos["Spanish"] = array();
	$pageTitlesdepartamentos["Spanish"] = array();
	$fieldLabelsdepartamentos["Spanish"]["dep_cod"] = "Dep Cod";
	$fieldToolTipsdepartamentos["Spanish"]["dep_cod"] = "";
	$placeHoldersdepartamentos["Spanish"]["dep_cod"] = "";
	$fieldLabelsdepartamentos["Spanish"]["departamento"] = "Departamento";
	$fieldToolTipsdepartamentos["Spanish"]["departamento"] = "";
	$placeHoldersdepartamentos["Spanish"]["departamento"] = "";
	$fieldLabelsdepartamentos["Spanish"]["dep_cod_pais"] = "Pais";
	$fieldToolTipsdepartamentos["Spanish"]["dep_cod_pais"] = "";
	$placeHoldersdepartamentos["Spanish"]["dep_cod_pais"] = "";
	if (count($fieldToolTipsdepartamentos["Spanish"]))
		$tdatadepartamentos[".isUseToolTips"] = true;
}


	$tdatadepartamentos[".NCSearch"] = true;



$tdatadepartamentos[".shortTableName"] = "departamentos";
$tdatadepartamentos[".nSecOptions"] = 0;

$tdatadepartamentos[".mainTableOwnerID"] = "";
$tdatadepartamentos[".entityType"] = 0;
$tdatadepartamentos[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatadepartamentos[".strOriginalTableName"] = "public.departamentos";

	



$tdatadepartamentos[".showAddInPopup"] = false;

$tdatadepartamentos[".showEditInPopup"] = false;

$tdatadepartamentos[".showViewInPopup"] = false;

$tdatadepartamentos[".listAjax"] = false;
//	temporary
//$tdatadepartamentos[".listAjax"] = false;

	$tdatadepartamentos[".audit"] = true;

	$tdatadepartamentos[".locking"] = false;


$pages = $tdatadepartamentos[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatadepartamentos[".edit"] = true;
	$tdatadepartamentos[".afterEditAction"] = 0;
	$tdatadepartamentos[".closePopupAfterEdit"] = 1;
	$tdatadepartamentos[".afterEditActionDetTable"] = "public.ciudades";
}

if( $pages[PAGE_ADD] ) {
$tdatadepartamentos[".add"] = true;
$tdatadepartamentos[".afterAddAction"] = 0;
$tdatadepartamentos[".closePopupAfterAdd"] = 1;
$tdatadepartamentos[".afterAddActionDetTable"] = "public.ciudades";
}

if( $pages[PAGE_LIST] ) {
	$tdatadepartamentos[".list"] = true;
}



$tdatadepartamentos[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatadepartamentos[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatadepartamentos[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatadepartamentos[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatadepartamentos[".printFriendly"] = true;
}



$tdatadepartamentos[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatadepartamentos[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatadepartamentos[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatadepartamentos[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatadepartamentos[".ajaxCodeSnippetAdded"] = false;

$tdatadepartamentos[".buttonsAdded"] = false;

$tdatadepartamentos[".addPageEvents"] = false;

// use timepicker for search panel
$tdatadepartamentos[".isUseTimeForSearch"] = false;


$tdatadepartamentos[".badgeColor"] = "4169E1";


$tdatadepartamentos[".allSearchFields"] = array();
$tdatadepartamentos[".filterFields"] = array();
$tdatadepartamentos[".requiredSearchFields"] = array();

$tdatadepartamentos[".googleLikeFields"] = array();
$tdatadepartamentos[".googleLikeFields"][] = "dep_cod";
$tdatadepartamentos[".googleLikeFields"][] = "departamento";
$tdatadepartamentos[".googleLikeFields"][] = "dep_cod_pais";



$tdatadepartamentos[".tableType"] = "list";

$tdatadepartamentos[".printerPageOrientation"] = 0;
$tdatadepartamentos[".nPrinterPageScale"] = 100;

$tdatadepartamentos[".nPrinterSplitRecords"] = 40;

$tdatadepartamentos[".geocodingEnabled"] = false;










$tdatadepartamentos[".pageSize"] = 20;

$tdatadepartamentos[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatadepartamentos[".strOrderBy"] = $tstrOrderBy;

$tdatadepartamentos[".orderindexes"] = array();


$tdatadepartamentos[".sqlHead"] = "SELECT dep_cod,  	departamento,  	dep_cod_pais";
$tdatadepartamentos[".sqlFrom"] = "FROM \"public\".departamentos";
$tdatadepartamentos[".sqlWhereExpr"] = "";
$tdatadepartamentos[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatadepartamentos[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatadepartamentos[".arrGroupsPerPage"] = $arrGPP;

$tdatadepartamentos[".highlightSearchResults"] = true;

$tableKeysdepartamentos = array();
$tableKeysdepartamentos[] = "dep_cod";
$tdatadepartamentos[".Keys"] = $tableKeysdepartamentos;


$tdatadepartamentos[".hideMobileList"] = array();




//	dep_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "dep_cod";
	$fdata["GoodName"] = "dep_cod";
	$fdata["ownerTable"] = "public.departamentos";
	$fdata["Label"] = GetFieldLabel("public_departamentos","dep_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "dep_cod";

		$fdata["sourceSingle"] = "dep_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "dep_cod";

	
	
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


	$tdatadepartamentos["dep_cod"] = $fdata;
		$tdatadepartamentos[".searchableFields"][] = "dep_cod";
//	departamento
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "departamento";
	$fdata["GoodName"] = "departamento";
	$fdata["ownerTable"] = "public.departamentos";
	$fdata["Label"] = GetFieldLabel("public_departamentos","departamento");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "departamento";

		$fdata["sourceSingle"] = "departamento";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "departamento";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdatadepartamentos["departamento"] = $fdata;
		$tdatadepartamentos[".searchableFields"][] = "departamento";
//	dep_cod_pais
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "dep_cod_pais";
	$fdata["GoodName"] = "dep_cod_pais";
	$fdata["ownerTable"] = "public.departamentos";
	$fdata["Label"] = GetFieldLabel("public_departamentos","dep_cod_pais");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "dep_cod_pais";

		$fdata["sourceSingle"] = "dep_cod_pais";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "dep_cod_pais";

	
	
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
	$edata["LookupTable"] = "public.paises";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "pai_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "pai_descri";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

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


	$tdatadepartamentos["dep_cod_pais"] = $fdata;
		$tdatadepartamentos[".searchableFields"][] = "dep_cod_pais";


$tables_data["public.departamentos"]=&$tdatadepartamentos;
$field_labels["public_departamentos"] = &$fieldLabelsdepartamentos;
$fieldToolTips["public_departamentos"] = &$fieldToolTipsdepartamentos;
$placeHolders["public_departamentos"] = &$placeHoldersdepartamentos;
$page_titles["public_departamentos"] = &$pageTitlesdepartamentos;


changeTextControlsToDate( "public.departamentos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.departamentos"] = array();
//	public.ciudades
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.ciudades";
		$detailsParam["dOriginalTable"] = "public.ciudades";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "ciudades";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_ciudades");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.departamentos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.departamentos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.departamentos"][$dIndex]["masterKeys"][]="dep_cod";

				$detailsTablesData["public.departamentos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.departamentos"][$dIndex]["detailKeys"][]="ciu_cod_departamento";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.departamentos"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.paises";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.paises";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "paises";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.departamentos"][0] = $masterParams;
				$masterTablesData["public.departamentos"][0]["masterKeys"] = array();
	$masterTablesData["public.departamentos"][0]["masterKeys"][]="pai_cod";
				$masterTablesData["public.departamentos"][0]["detailKeys"] = array();
	$masterTablesData["public.departamentos"][0]["detailKeys"][]="dep_cod_pais";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_departamentos()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "dep_cod,  	departamento,  	dep_cod_pais";
$proto0["m_strFrom"] = "FROM \"public\".departamentos";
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
	"m_strName" => "dep_cod",
	"m_strTable" => "public.departamentos",
	"m_srcTableName" => "public.departamentos"
));

$proto6["m_sql"] = "dep_cod";
$proto6["m_srcTableName"] = "public.departamentos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "departamento",
	"m_strTable" => "public.departamentos",
	"m_srcTableName" => "public.departamentos"
));

$proto8["m_sql"] = "departamento";
$proto8["m_srcTableName"] = "public.departamentos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "dep_cod_pais",
	"m_strTable" => "public.departamentos",
	"m_srcTableName" => "public.departamentos"
));

$proto10["m_sql"] = "dep_cod_pais";
$proto10["m_srcTableName"] = "public.departamentos";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strName"] = "public.departamentos";
$proto13["m_srcTableName"] = "public.departamentos";
$proto13["m_columns"] = array();
$proto13["m_columns"][] = "dep_cod";
$proto13["m_columns"][] = "departamento";
$proto13["m_columns"][] = "dep_cod_pais";
$obj = new SQLTable($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "\"public\".departamentos";
$proto12["m_alias"] = "";
$proto12["m_srcTableName"] = "public.departamentos";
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
$proto0["m_srcTableName"]="public.departamentos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_departamentos = createSqlQuery_departamentos();


	
		;

			

$tdatadepartamentos[".sqlquery"] = $queryData_departamentos;



$tdatadepartamentos[".hasEvents"] = false;

?>