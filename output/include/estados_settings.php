<?php
$tdataestados = array();
$tdataestados[".searchableFields"] = array();
$tdataestados[".ShortName"] = "estados";
$tdataestados[".OwnerID"] = "";
$tdataestados[".OriginalTable"] = "public.estados";


$tdataestados[".pagesByType"] = my_json_decode( "{\"search\":[\"search\"]}" );
$tdataestados[".originalPagesByType"] = $tdataestados[".pagesByType"];
$tdataestados[".pages"] = types2pages( my_json_decode( "{\"search\":[\"search\"]}" ) );
$tdataestados[".originalPages"] = $tdataestados[".pages"];
$tdataestados[".defaultPages"] = my_json_decode( "{\"search\":\"search\"}" );
$tdataestados[".originalDefaultPages"] = $tdataestados[".defaultPages"];

//	field labels
$fieldLabelsestados = array();
$fieldToolTipsestados = array();
$pageTitlesestados = array();
$placeHoldersestados = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsestados["Spanish"] = array();
	$fieldToolTipsestados["Spanish"] = array();
	$placeHoldersestados["Spanish"] = array();
	$pageTitlesestados["Spanish"] = array();
	$fieldLabelsestados["Spanish"]["es_cod"] = "Es Cod";
	$fieldToolTipsestados["Spanish"]["es_cod"] = "";
	$placeHoldersestados["Spanish"]["es_cod"] = "";
	$fieldLabelsestados["Spanish"]["es_valor"] = "Es Valor";
	$fieldToolTipsestados["Spanish"]["es_valor"] = "";
	$placeHoldersestados["Spanish"]["es_valor"] = "";
	$fieldLabelsestados["Spanish"]["es_descripcion"] = "Es Descripcion";
	$fieldToolTipsestados["Spanish"]["es_descripcion"] = "";
	$placeHoldersestados["Spanish"]["es_descripcion"] = "";
	$fieldLabelsestados["Spanish"]["es_grupo"] = "Es Grupo";
	$fieldToolTipsestados["Spanish"]["es_grupo"] = "";
	$placeHoldersestados["Spanish"]["es_grupo"] = "";
	if (count($fieldToolTipsestados["Spanish"]))
		$tdataestados[".isUseToolTips"] = true;
}


	$tdataestados[".NCSearch"] = true;



$tdataestados[".shortTableName"] = "estados";
$tdataestados[".nSecOptions"] = 0;

$tdataestados[".mainTableOwnerID"] = "";
$tdataestados[".entityType"] = 0;
$tdataestados[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataestados[".strOriginalTableName"] = "public.estados";

	



$tdataestados[".showAddInPopup"] = false;

$tdataestados[".showEditInPopup"] = false;

$tdataestados[".showViewInPopup"] = false;

$tdataestados[".listAjax"] = false;
//	temporary
//$tdataestados[".listAjax"] = false;

	$tdataestados[".audit"] = true;

	$tdataestados[".locking"] = false;


$pages = $tdataestados[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataestados[".edit"] = true;
	$tdataestados[".afterEditAction"] = 1;
	$tdataestados[".closePopupAfterEdit"] = 1;
	$tdataestados[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataestados[".add"] = true;
$tdataestados[".afterAddAction"] = 1;
$tdataestados[".closePopupAfterAdd"] = 1;
$tdataestados[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataestados[".list"] = true;
}



$tdataestados[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataestados[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataestados[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataestados[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataestados[".printFriendly"] = true;
}



$tdataestados[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataestados[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataestados[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataestados[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataestados[".ajaxCodeSnippetAdded"] = false;

$tdataestados[".buttonsAdded"] = false;

$tdataestados[".addPageEvents"] = false;

// use timepicker for search panel
$tdataestados[".isUseTimeForSearch"] = false;


$tdataestados[".badgeColor"] = "DAA520";


$tdataestados[".allSearchFields"] = array();
$tdataestados[".filterFields"] = array();
$tdataestados[".requiredSearchFields"] = array();

$tdataestados[".googleLikeFields"] = array();
$tdataestados[".googleLikeFields"][] = "es_cod";
$tdataestados[".googleLikeFields"][] = "es_valor";
$tdataestados[".googleLikeFields"][] = "es_descripcion";
$tdataestados[".googleLikeFields"][] = "es_grupo";



$tdataestados[".tableType"] = "list";

$tdataestados[".printerPageOrientation"] = 0;
$tdataestados[".nPrinterPageScale"] = 100;

$tdataestados[".nPrinterSplitRecords"] = 40;

$tdataestados[".geocodingEnabled"] = false;










$tdataestados[".pageSize"] = 20;

$tdataestados[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataestados[".strOrderBy"] = $tstrOrderBy;

$tdataestados[".orderindexes"] = array();


$tdataestados[".sqlHead"] = "SELECT es_cod,  	es_valor,  	es_descripcion,  	es_grupo";
$tdataestados[".sqlFrom"] = "FROM \"public\".estados";
$tdataestados[".sqlWhereExpr"] = "";
$tdataestados[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataestados[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataestados[".arrGroupsPerPage"] = $arrGPP;

$tdataestados[".highlightSearchResults"] = true;

$tableKeysestados = array();
$tableKeysestados[] = "es_cod";
$tdataestados[".Keys"] = $tableKeysestados;


$tdataestados[".hideMobileList"] = array();




//	es_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "es_cod";
	$fdata["GoodName"] = "es_cod";
	$fdata["ownerTable"] = "public.estados";
	$fdata["Label"] = GetFieldLabel("public_estados","es_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "es_cod";

		$fdata["sourceSingle"] = "es_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "es_cod";

	
	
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


	$tdataestados["es_cod"] = $fdata;
		$tdataestados[".searchableFields"][] = "es_cod";
//	es_valor
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "es_valor";
	$fdata["GoodName"] = "es_valor";
	$fdata["ownerTable"] = "public.estados";
	$fdata["Label"] = GetFieldLabel("public_estados","es_valor");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "es_valor";

		$fdata["sourceSingle"] = "es_valor";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "es_valor";

	
	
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


	$tdataestados["es_valor"] = $fdata;
		$tdataestados[".searchableFields"][] = "es_valor";
//	es_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "es_descripcion";
	$fdata["GoodName"] = "es_descripcion";
	$fdata["ownerTable"] = "public.estados";
	$fdata["Label"] = GetFieldLabel("public_estados","es_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "es_descripcion";

		$fdata["sourceSingle"] = "es_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "es_descripcion";

	
	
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


	$tdataestados["es_descripcion"] = $fdata;
		$tdataestados[".searchableFields"][] = "es_descripcion";
//	es_grupo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "es_grupo";
	$fdata["GoodName"] = "es_grupo";
	$fdata["ownerTable"] = "public.estados";
	$fdata["Label"] = GetFieldLabel("public_estados","es_grupo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "es_grupo";

		$fdata["sourceSingle"] = "es_grupo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "es_grupo";

	
	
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


	$tdataestados["es_grupo"] = $fdata;
		$tdataestados[".searchableFields"][] = "es_grupo";


$tables_data["public.estados"]=&$tdataestados;
$field_labels["public_estados"] = &$fieldLabelsestados;
$fieldToolTips["public_estados"] = &$fieldToolTipsestados;
$placeHolders["public_estados"] = &$placeHoldersestados;
$page_titles["public_estados"] = &$pageTitlesestados;


changeTextControlsToDate( "public.estados" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.estados"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.estados"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_estados()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "es_cod,  	es_valor,  	es_descripcion,  	es_grupo";
$proto0["m_strFrom"] = "FROM \"public\".estados";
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
	"m_strName" => "es_cod",
	"m_strTable" => "public.estados",
	"m_srcTableName" => "public.estados"
));

$proto6["m_sql"] = "es_cod";
$proto6["m_srcTableName"] = "public.estados";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "es_valor",
	"m_strTable" => "public.estados",
	"m_srcTableName" => "public.estados"
));

$proto8["m_sql"] = "es_valor";
$proto8["m_srcTableName"] = "public.estados";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "es_descripcion",
	"m_strTable" => "public.estados",
	"m_srcTableName" => "public.estados"
));

$proto10["m_sql"] = "es_descripcion";
$proto10["m_srcTableName"] = "public.estados";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "es_grupo",
	"m_strTable" => "public.estados",
	"m_srcTableName" => "public.estados"
));

$proto12["m_sql"] = "es_grupo";
$proto12["m_srcTableName"] = "public.estados";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto14=array();
$proto14["m_link"] = "SQLL_MAIN";
			$proto15=array();
$proto15["m_strName"] = "public.estados";
$proto15["m_srcTableName"] = "public.estados";
$proto15["m_columns"] = array();
$proto15["m_columns"][] = "es_cod";
$proto15["m_columns"][] = "es_valor";
$proto15["m_columns"][] = "es_descripcion";
$proto15["m_columns"][] = "es_grupo";
$obj = new SQLTable($proto15);

$proto14["m_table"] = $obj;
$proto14["m_sql"] = "\"public\".estados";
$proto14["m_alias"] = "";
$proto14["m_srcTableName"] = "public.estados";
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
$proto0["m_srcTableName"]="public.estados";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_estados = createSqlQuery_estados();


	
		;

				

$tdataestados[".sqlquery"] = $queryData_estados;



$tdataestados[".hasEvents"] = false;

?>