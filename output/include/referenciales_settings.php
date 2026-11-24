<?php
$tdatareferenciales = array();
$tdatareferenciales[".searchableFields"] = array();
$tdatareferenciales[".ShortName"] = "referenciales";
$tdatareferenciales[".OwnerID"] = "";
$tdatareferenciales[".OriginalTable"] = "public.referenciales";


$tdatareferenciales[".pagesByType"] = my_json_decode( "{\"search\":[\"search\"]}" );
$tdatareferenciales[".originalPagesByType"] = $tdatareferenciales[".pagesByType"];
$tdatareferenciales[".pages"] = types2pages( my_json_decode( "{\"search\":[\"search\"]}" ) );
$tdatareferenciales[".originalPages"] = $tdatareferenciales[".pages"];
$tdatareferenciales[".defaultPages"] = my_json_decode( "{\"search\":\"search\"}" );
$tdatareferenciales[".originalDefaultPages"] = $tdatareferenciales[".defaultPages"];

//	field labels
$fieldLabelsreferenciales = array();
$fieldToolTipsreferenciales = array();
$pageTitlesreferenciales = array();
$placeHoldersreferenciales = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsreferenciales["Spanish"] = array();
	$fieldToolTipsreferenciales["Spanish"] = array();
	$placeHoldersreferenciales["Spanish"] = array();
	$pageTitlesreferenciales["Spanish"] = array();
	$fieldLabelsreferenciales["Spanish"]["ref_cod"] = "Ref Cod";
	$fieldToolTipsreferenciales["Spanish"]["ref_cod"] = "";
	$placeHoldersreferenciales["Spanish"]["ref_cod"] = "";
	$fieldLabelsreferenciales["Spanish"]["ref_descripcion"] = "Ref Descripcion";
	$fieldToolTipsreferenciales["Spanish"]["ref_descripcion"] = "";
	$placeHoldersreferenciales["Spanish"]["ref_descripcion"] = "";
	$fieldLabelsreferenciales["Spanish"]["ref_valor"] = "Ref Valor";
	$fieldToolTipsreferenciales["Spanish"]["ref_valor"] = "";
	$placeHoldersreferenciales["Spanish"]["ref_valor"] = "";
	$fieldLabelsreferenciales["Spanish"]["ref_referencia"] = "Ref Referencia";
	$fieldToolTipsreferenciales["Spanish"]["ref_referencia"] = "";
	$placeHoldersreferenciales["Spanish"]["ref_referencia"] = "";
	if (count($fieldToolTipsreferenciales["Spanish"]))
		$tdatareferenciales[".isUseToolTips"] = true;
}


	$tdatareferenciales[".NCSearch"] = true;



$tdatareferenciales[".shortTableName"] = "referenciales";
$tdatareferenciales[".nSecOptions"] = 0;

$tdatareferenciales[".mainTableOwnerID"] = "";
$tdatareferenciales[".entityType"] = 0;
$tdatareferenciales[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatareferenciales[".strOriginalTableName"] = "public.referenciales";

	



$tdatareferenciales[".showAddInPopup"] = false;

$tdatareferenciales[".showEditInPopup"] = false;

$tdatareferenciales[".showViewInPopup"] = false;

$tdatareferenciales[".listAjax"] = false;
//	temporary
//$tdatareferenciales[".listAjax"] = false;

	$tdatareferenciales[".audit"] = true;

	$tdatareferenciales[".locking"] = false;


$pages = $tdatareferenciales[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatareferenciales[".edit"] = true;
	$tdatareferenciales[".afterEditAction"] = 1;
	$tdatareferenciales[".closePopupAfterEdit"] = 1;
	$tdatareferenciales[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatareferenciales[".add"] = true;
$tdatareferenciales[".afterAddAction"] = 1;
$tdatareferenciales[".closePopupAfterAdd"] = 1;
$tdatareferenciales[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatareferenciales[".list"] = true;
}



$tdatareferenciales[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatareferenciales[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatareferenciales[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatareferenciales[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatareferenciales[".printFriendly"] = true;
}



$tdatareferenciales[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatareferenciales[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatareferenciales[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatareferenciales[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatareferenciales[".ajaxCodeSnippetAdded"] = false;

$tdatareferenciales[".buttonsAdded"] = false;

$tdatareferenciales[".addPageEvents"] = false;

// use timepicker for search panel
$tdatareferenciales[".isUseTimeForSearch"] = false;


$tdatareferenciales[".badgeColor"] = "1E90FF";


$tdatareferenciales[".allSearchFields"] = array();
$tdatareferenciales[".filterFields"] = array();
$tdatareferenciales[".requiredSearchFields"] = array();

$tdatareferenciales[".googleLikeFields"] = array();
$tdatareferenciales[".googleLikeFields"][] = "ref_cod";
$tdatareferenciales[".googleLikeFields"][] = "ref_descripcion";
$tdatareferenciales[".googleLikeFields"][] = "ref_valor";
$tdatareferenciales[".googleLikeFields"][] = "ref_referencia";



$tdatareferenciales[".tableType"] = "list";

$tdatareferenciales[".printerPageOrientation"] = 0;
$tdatareferenciales[".nPrinterPageScale"] = 100;

$tdatareferenciales[".nPrinterSplitRecords"] = 40;

$tdatareferenciales[".geocodingEnabled"] = false;










$tdatareferenciales[".pageSize"] = 20;

$tdatareferenciales[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatareferenciales[".strOrderBy"] = $tstrOrderBy;

$tdatareferenciales[".orderindexes"] = array();


$tdatareferenciales[".sqlHead"] = "SELECT ref_cod,  	ref_descripcion,  	ref_valor,  	ref_referencia";
$tdatareferenciales[".sqlFrom"] = "FROM \"public\".referenciales";
$tdatareferenciales[".sqlWhereExpr"] = "";
$tdatareferenciales[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatareferenciales[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatareferenciales[".arrGroupsPerPage"] = $arrGPP;

$tdatareferenciales[".highlightSearchResults"] = true;

$tableKeysreferenciales = array();
$tableKeysreferenciales[] = "ref_cod";
$tdatareferenciales[".Keys"] = $tableKeysreferenciales;


$tdatareferenciales[".hideMobileList"] = array();




//	ref_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ref_cod";
	$fdata["GoodName"] = "ref_cod";
	$fdata["ownerTable"] = "public.referenciales";
	$fdata["Label"] = GetFieldLabel("public_referenciales","ref_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "ref_cod";

		$fdata["sourceSingle"] = "ref_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ref_cod";

	
	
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


	$tdatareferenciales["ref_cod"] = $fdata;
		$tdatareferenciales[".searchableFields"][] = "ref_cod";
//	ref_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ref_descripcion";
	$fdata["GoodName"] = "ref_descripcion";
	$fdata["ownerTable"] = "public.referenciales";
	$fdata["Label"] = GetFieldLabel("public_referenciales","ref_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ref_descripcion";

		$fdata["sourceSingle"] = "ref_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ref_descripcion";

	
	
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


	$tdatareferenciales["ref_descripcion"] = $fdata;
		$tdatareferenciales[".searchableFields"][] = "ref_descripcion";
//	ref_valor
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ref_valor";
	$fdata["GoodName"] = "ref_valor";
	$fdata["ownerTable"] = "public.referenciales";
	$fdata["Label"] = GetFieldLabel("public_referenciales","ref_valor");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ref_valor";

		$fdata["sourceSingle"] = "ref_valor";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ref_valor";

	
	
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
			$edata["EditParams"].= " maxlength=3";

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


	$tdatareferenciales["ref_valor"] = $fdata;
		$tdatareferenciales[".searchableFields"][] = "ref_valor";
//	ref_referencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "ref_referencia";
	$fdata["GoodName"] = "ref_referencia";
	$fdata["ownerTable"] = "public.referenciales";
	$fdata["Label"] = GetFieldLabel("public_referenciales","ref_referencia");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ref_referencia";

		$fdata["sourceSingle"] = "ref_referencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ref_referencia";

	
	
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
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Number");
							
	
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


	$tdatareferenciales["ref_referencia"] = $fdata;
		$tdatareferenciales[".searchableFields"][] = "ref_referencia";


$tables_data["public.referenciales"]=&$tdatareferenciales;
$field_labels["public_referenciales"] = &$fieldLabelsreferenciales;
$fieldToolTips["public_referenciales"] = &$fieldToolTipsreferenciales;
$placeHolders["public_referenciales"] = &$placeHoldersreferenciales;
$page_titles["public_referenciales"] = &$pageTitlesreferenciales;


changeTextControlsToDate( "public.referenciales" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.referenciales"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.referenciales"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_referenciales()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "ref_cod,  	ref_descripcion,  	ref_valor,  	ref_referencia";
$proto0["m_strFrom"] = "FROM \"public\".referenciales";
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
	"m_strName" => "ref_cod",
	"m_strTable" => "public.referenciales",
	"m_srcTableName" => "public.referenciales"
));

$proto6["m_sql"] = "ref_cod";
$proto6["m_srcTableName"] = "public.referenciales";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "ref_descripcion",
	"m_strTable" => "public.referenciales",
	"m_srcTableName" => "public.referenciales"
));

$proto8["m_sql"] = "ref_descripcion";
$proto8["m_srcTableName"] = "public.referenciales";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "ref_valor",
	"m_strTable" => "public.referenciales",
	"m_srcTableName" => "public.referenciales"
));

$proto10["m_sql"] = "ref_valor";
$proto10["m_srcTableName"] = "public.referenciales";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "ref_referencia",
	"m_strTable" => "public.referenciales",
	"m_srcTableName" => "public.referenciales"
));

$proto12["m_sql"] = "ref_referencia";
$proto12["m_srcTableName"] = "public.referenciales";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto14=array();
$proto14["m_link"] = "SQLL_MAIN";
			$proto15=array();
$proto15["m_strName"] = "public.referenciales";
$proto15["m_srcTableName"] = "public.referenciales";
$proto15["m_columns"] = array();
$proto15["m_columns"][] = "ref_cod";
$proto15["m_columns"][] = "ref_descripcion";
$proto15["m_columns"][] = "ref_valor";
$proto15["m_columns"][] = "ref_referencia";
$obj = new SQLTable($proto15);

$proto14["m_table"] = $obj;
$proto14["m_sql"] = "\"public\".referenciales";
$proto14["m_alias"] = "";
$proto14["m_srcTableName"] = "public.referenciales";
$proto16=array();
$proto16["m_sql"] = "";
$proto16["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto16["m_column"]=$obj;
$proto16["m_contained"] = array();
$proto16["m_strCase"] = "";
$proto16["m_havingmode"] = false;
$proto16["m_inBrackets"] = false;
$proto16["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto16);

$proto14["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto14);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.referenciales";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_referenciales = createSqlQuery_referenciales();


	
		;

				

$tdatareferenciales[".sqlquery"] = $queryData_referenciales;



$tdatareferenciales[".hasEvents"] = false;

?>