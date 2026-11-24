<?php
$tdataestado_civil = array();
$tdataestado_civil[".searchableFields"] = array();
$tdataestado_civil[".ShortName"] = "estado_civil";
$tdataestado_civil[".OwnerID"] = "ref_cod";
$tdataestado_civil[".OriginalTable"] = "public.referenciales";


$tdataestado_civil[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"search\":[\"search\"]}" );
$tdataestado_civil[".originalPagesByType"] = $tdataestado_civil[".pagesByType"];
$tdataestado_civil[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"search\":[\"search\"]}" ) );
$tdataestado_civil[".originalPages"] = $tdataestado_civil[".pages"];
$tdataestado_civil[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"list\":\"list\",\"search\":\"search\"}" );
$tdataestado_civil[".originalDefaultPages"] = $tdataestado_civil[".defaultPages"];

//	field labels
$fieldLabelsestado_civil = array();
$fieldToolTipsestado_civil = array();
$pageTitlesestado_civil = array();
$placeHoldersestado_civil = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsestado_civil["Spanish"] = array();
	$fieldToolTipsestado_civil["Spanish"] = array();
	$placeHoldersestado_civil["Spanish"] = array();
	$pageTitlesestado_civil["Spanish"] = array();
	$fieldLabelsestado_civil["Spanish"]["ref_cod"] = "Codigo";
	$fieldToolTipsestado_civil["Spanish"]["ref_cod"] = "";
	$placeHoldersestado_civil["Spanish"]["ref_cod"] = "";
	$fieldLabelsestado_civil["Spanish"]["ref_descripcion"] = "Descripcion";
	$fieldToolTipsestado_civil["Spanish"]["ref_descripcion"] = "";
	$placeHoldersestado_civil["Spanish"]["ref_descripcion"] = "";
	$fieldLabelsestado_civil["Spanish"]["ref_valor"] = "Valor";
	$fieldToolTipsestado_civil["Spanish"]["ref_valor"] = "";
	$placeHoldersestado_civil["Spanish"]["ref_valor"] = "";
	$fieldLabelsestado_civil["Spanish"]["ref_referencia"] = "Referencia";
	$fieldToolTipsestado_civil["Spanish"]["ref_referencia"] = "";
	$placeHoldersestado_civil["Spanish"]["ref_referencia"] = "";
	if (count($fieldToolTipsestado_civil["Spanish"]))
		$tdataestado_civil[".isUseToolTips"] = true;
}


	$tdataestado_civil[".NCSearch"] = true;



$tdataestado_civil[".shortTableName"] = "estado_civil";
$tdataestado_civil[".nSecOptions"] = 0;

$tdataestado_civil[".mainTableOwnerID"] = "ref_cod";
$tdataestado_civil[".entityType"] = 1;
$tdataestado_civil[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataestado_civil[".strOriginalTableName"] = "public.referenciales";

	



$tdataestado_civil[".showAddInPopup"] = false;

$tdataestado_civil[".showEditInPopup"] = false;

$tdataestado_civil[".showViewInPopup"] = false;

$tdataestado_civil[".listAjax"] = false;
//	temporary
//$tdataestado_civil[".listAjax"] = false;

	$tdataestado_civil[".audit"] = true;

	$tdataestado_civil[".locking"] = false;


$pages = $tdataestado_civil[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataestado_civil[".edit"] = true;
	$tdataestado_civil[".afterEditAction"] = 0;
	$tdataestado_civil[".closePopupAfterEdit"] = 1;
	$tdataestado_civil[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdataestado_civil[".add"] = true;
$tdataestado_civil[".afterAddAction"] = 0;
$tdataestado_civil[".closePopupAfterAdd"] = 1;
$tdataestado_civil[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdataestado_civil[".list"] = true;
}



$tdataestado_civil[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataestado_civil[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataestado_civil[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataestado_civil[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataestado_civil[".printFriendly"] = true;
}



$tdataestado_civil[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataestado_civil[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataestado_civil[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataestado_civil[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataestado_civil[".ajaxCodeSnippetAdded"] = false;

$tdataestado_civil[".buttonsAdded"] = false;

$tdataestado_civil[".addPageEvents"] = false;

// use timepicker for search panel
$tdataestado_civil[".isUseTimeForSearch"] = false;


$tdataestado_civil[".badgeColor"] = "6B8E23";


$tdataestado_civil[".allSearchFields"] = array();
$tdataestado_civil[".filterFields"] = array();
$tdataestado_civil[".requiredSearchFields"] = array();

$tdataestado_civil[".googleLikeFields"] = array();
$tdataestado_civil[".googleLikeFields"][] = "ref_cod";
$tdataestado_civil[".googleLikeFields"][] = "ref_descripcion";
$tdataestado_civil[".googleLikeFields"][] = "ref_valor";
$tdataestado_civil[".googleLikeFields"][] = "ref_referencia";



$tdataestado_civil[".tableType"] = "list";

$tdataestado_civil[".printerPageOrientation"] = 0;
$tdataestado_civil[".nPrinterPageScale"] = 100;

$tdataestado_civil[".nPrinterSplitRecords"] = 40;

$tdataestado_civil[".geocodingEnabled"] = false;










$tdataestado_civil[".pageSize"] = 20;

$tdataestado_civil[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataestado_civil[".strOrderBy"] = $tstrOrderBy;

$tdataestado_civil[".orderindexes"] = array();


$tdataestado_civil[".sqlHead"] = "SELECT ref_cod,  ref_descripcion,  ref_valor,  ref_referencia";
$tdataestado_civil[".sqlFrom"] = "FROM referenciales";
$tdataestado_civil[".sqlWhereExpr"] = "(ref_referencia =1)";
$tdataestado_civil[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataestado_civil[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataestado_civil[".arrGroupsPerPage"] = $arrGPP;

$tdataestado_civil[".highlightSearchResults"] = true;

$tableKeysestado_civil = array();
$tableKeysestado_civil[] = "ref_cod";
$tdataestado_civil[".Keys"] = $tableKeysestado_civil;


$tdataestado_civil[".hideMobileList"] = array();




//	ref_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ref_cod";
	$fdata["GoodName"] = "ref_cod";
	$fdata["ownerTable"] = "public.referenciales";
	$fdata["Label"] = GetFieldLabel("estado_civil","ref_cod");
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


	$tdataestado_civil["ref_cod"] = $fdata;
		$tdataestado_civil[".searchableFields"][] = "ref_cod";
//	ref_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ref_descripcion";
	$fdata["GoodName"] = "ref_descripcion";
	$fdata["ownerTable"] = "public.referenciales";
	$fdata["Label"] = GetFieldLabel("estado_civil","ref_descripcion");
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


	$tdataestado_civil["ref_descripcion"] = $fdata;
		$tdataestado_civil[".searchableFields"][] = "ref_descripcion";
//	ref_valor
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ref_valor";
	$fdata["GoodName"] = "ref_valor";
	$fdata["ownerTable"] = "public.referenciales";
	$fdata["Label"] = GetFieldLabel("estado_civil","ref_valor");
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


	$tdataestado_civil["ref_valor"] = $fdata;
		$tdataestado_civil[".searchableFields"][] = "ref_valor";
//	ref_referencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "ref_referencia";
	$fdata["GoodName"] = "ref_referencia";
	$fdata["ownerTable"] = "public.referenciales";
	$fdata["Label"] = GetFieldLabel("estado_civil","ref_referencia");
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdataestado_civil["ref_referencia"] = $fdata;
		$tdataestado_civil[".searchableFields"][] = "ref_referencia";


$tables_data["estado_civil"]=&$tdataestado_civil;
$field_labels["estado_civil"] = &$fieldLabelsestado_civil;
$fieldToolTips["estado_civil"] = &$fieldToolTipsestado_civil;
$placeHolders["estado_civil"] = &$placeHoldersestado_civil;
$page_titles["estado_civil"] = &$pageTitlesestado_civil;


changeTextControlsToDate( "estado_civil" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["estado_civil"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["estado_civil"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_estado_civil()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "ref_cod,  ref_descripcion,  ref_valor,  ref_referencia";
$proto0["m_strFrom"] = "FROM referenciales";
$proto0["m_strWhere"] = "(ref_referencia =1)";
$proto0["m_strOrderBy"] = "";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "ref_referencia =1";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ref_referencia",
	"m_strTable" => "public.referenciales",
	"m_srcTableName" => "estado_civil"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "=1";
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
	"m_srcTableName" => "estado_civil"
));

$proto6["m_sql"] = "ref_cod";
$proto6["m_srcTableName"] = "estado_civil";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "ref_descripcion",
	"m_strTable" => "public.referenciales",
	"m_srcTableName" => "estado_civil"
));

$proto8["m_sql"] = "ref_descripcion";
$proto8["m_srcTableName"] = "estado_civil";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "ref_valor",
	"m_strTable" => "public.referenciales",
	"m_srcTableName" => "estado_civil"
));

$proto10["m_sql"] = "ref_valor";
$proto10["m_srcTableName"] = "estado_civil";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "ref_referencia",
	"m_strTable" => "public.referenciales",
	"m_srcTableName" => "estado_civil"
));

$proto12["m_sql"] = "ref_referencia";
$proto12["m_srcTableName"] = "estado_civil";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto14=array();
$proto14["m_link"] = "SQLL_MAIN";
			$proto15=array();
$proto15["m_strName"] = "public.referenciales";
$proto15["m_srcTableName"] = "estado_civil";
$proto15["m_columns"] = array();
$proto15["m_columns"][] = "ref_cod";
$proto15["m_columns"][] = "ref_descripcion";
$proto15["m_columns"][] = "ref_valor";
$proto15["m_columns"][] = "ref_referencia";
$obj = new SQLTable($proto15);

$proto14["m_table"] = $obj;
$proto14["m_sql"] = "referenciales";
$proto14["m_alias"] = "";
$proto14["m_srcTableName"] = "estado_civil";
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
$proto0["m_srcTableName"]="estado_civil";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_estado_civil = createSqlQuery_estado_civil();


	
		;

				

$tdataestado_civil[".sqlquery"] = $queryData_estado_civil;



include_once(getabspath("include/estado_civil_events.php"));
$tdataestado_civil[".hasEvents"] = true;

?>