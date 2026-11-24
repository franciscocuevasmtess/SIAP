<?php
$tdataferiados = array();
$tdataferiados[".searchableFields"] = array();
$tdataferiados[".ShortName"] = "feriados";
$tdataferiados[".OwnerID"] = "";
$tdataferiados[".OriginalTable"] = "public.feriados";


$tdataferiados[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataferiados[".originalPagesByType"] = $tdataferiados[".pagesByType"];
$tdataferiados[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataferiados[".originalPages"] = $tdataferiados[".pages"];
$tdataferiados[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataferiados[".originalDefaultPages"] = $tdataferiados[".defaultPages"];

//	field labels
$fieldLabelsferiados = array();
$fieldToolTipsferiados = array();
$pageTitlesferiados = array();
$placeHoldersferiados = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsferiados["Spanish"] = array();
	$fieldToolTipsferiados["Spanish"] = array();
	$placeHoldersferiados["Spanish"] = array();
	$pageTitlesferiados["Spanish"] = array();
	$fieldLabelsferiados["Spanish"]["fer_cod"] = "Fer Cod";
	$fieldToolTipsferiados["Spanish"]["fer_cod"] = "";
	$placeHoldersferiados["Spanish"]["fer_cod"] = "";
	$fieldLabelsferiados["Spanish"]["fer_cod_tipo"] = "Tipo";
	$fieldToolTipsferiados["Spanish"]["fer_cod_tipo"] = "";
	$placeHoldersferiados["Spanish"]["fer_cod_tipo"] = "";
	$fieldLabelsferiados["Spanish"]["fer_descripcion"] = "Descripción";
	$fieldToolTipsferiados["Spanish"]["fer_descripcion"] = "";
	$placeHoldersferiados["Spanish"]["fer_descripcion"] = "";
	$fieldLabelsferiados["Spanish"]["fer_fecha"] = "Fecha";
	$fieldToolTipsferiados["Spanish"]["fer_fecha"] = "";
	$placeHoldersferiados["Spanish"]["fer_fecha"] = "";
	if (count($fieldToolTipsferiados["Spanish"]))
		$tdataferiados[".isUseToolTips"] = true;
}


	$tdataferiados[".NCSearch"] = true;



$tdataferiados[".shortTableName"] = "feriados";
$tdataferiados[".nSecOptions"] = 0;

$tdataferiados[".mainTableOwnerID"] = "";
$tdataferiados[".entityType"] = 0;
$tdataferiados[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataferiados[".strOriginalTableName"] = "public.feriados";

	



$tdataferiados[".showAddInPopup"] = false;

$tdataferiados[".showEditInPopup"] = false;

$tdataferiados[".showViewInPopup"] = false;

$tdataferiados[".listAjax"] = false;
//	temporary
//$tdataferiados[".listAjax"] = false;

	$tdataferiados[".audit"] = true;

	$tdataferiados[".locking"] = false;


$pages = $tdataferiados[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataferiados[".edit"] = true;
	$tdataferiados[".afterEditAction"] = 0;
	$tdataferiados[".closePopupAfterEdit"] = 1;
	$tdataferiados[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdataferiados[".add"] = true;
$tdataferiados[".afterAddAction"] = 0;
$tdataferiados[".closePopupAfterAdd"] = 1;
$tdataferiados[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdataferiados[".list"] = true;
}



$tdataferiados[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataferiados[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataferiados[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataferiados[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataferiados[".printFriendly"] = true;
}



$tdataferiados[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataferiados[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataferiados[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataferiados[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdataferiados[".ajaxCodeSnippetAdded"] = false;

$tdataferiados[".buttonsAdded"] = false;

$tdataferiados[".addPageEvents"] = false;

// use timepicker for search panel
$tdataferiados[".isUseTimeForSearch"] = false;


$tdataferiados[".badgeColor"] = "E07878";


$tdataferiados[".allSearchFields"] = array();
$tdataferiados[".filterFields"] = array();
$tdataferiados[".requiredSearchFields"] = array();

$tdataferiados[".googleLikeFields"] = array();
$tdataferiados[".googleLikeFields"][] = "fer_cod";
$tdataferiados[".googleLikeFields"][] = "fer_cod_tipo";
$tdataferiados[".googleLikeFields"][] = "fer_descripcion";
$tdataferiados[".googleLikeFields"][] = "fer_fecha";



$tdataferiados[".tableType"] = "list";

$tdataferiados[".printerPageOrientation"] = 0;
$tdataferiados[".nPrinterPageScale"] = 100;

$tdataferiados[".nPrinterSplitRecords"] = 40;

$tdataferiados[".geocodingEnabled"] = false;










$tdataferiados[".pageSize"] = 20;

$tdataferiados[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataferiados[".strOrderBy"] = $tstrOrderBy;

$tdataferiados[".orderindexes"] = array();


$tdataferiados[".sqlHead"] = "SELECT fer_cod,  	fer_cod_tipo,  	fer_descripcion,  	fer_fecha";
$tdataferiados[".sqlFrom"] = "FROM \"public\".feriados";
$tdataferiados[".sqlWhereExpr"] = "";
$tdataferiados[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataferiados[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataferiados[".arrGroupsPerPage"] = $arrGPP;

$tdataferiados[".highlightSearchResults"] = true;

$tableKeysferiados = array();
$tableKeysferiados[] = "fer_cod";
$tableKeysferiados[] = "fer_cod_tipo";
$tdataferiados[".Keys"] = $tableKeysferiados;


$tdataferiados[".hideMobileList"] = array();




//	fer_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "fer_cod";
	$fdata["GoodName"] = "fer_cod";
	$fdata["ownerTable"] = "public.feriados";
	$fdata["Label"] = GetFieldLabel("public_feriados","fer_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "fer_cod";

		$fdata["sourceSingle"] = "fer_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "fer_cod";

	
	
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


	$tdataferiados["fer_cod"] = $fdata;
		$tdataferiados[".searchableFields"][] = "fer_cod";
//	fer_cod_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "fer_cod_tipo";
	$fdata["GoodName"] = "fer_cod_tipo";
	$fdata["ownerTable"] = "public.feriados";
	$fdata["Label"] = GetFieldLabel("public_feriados","fer_cod_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "fer_cod_tipo";

		$fdata["sourceSingle"] = "fer_cod_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "fer_cod_tipo";

	
	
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
	$edata["LookupTable"] = "public.tipo_feriados";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tif_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tif_descripcion";

	

	
	$edata["LookupOrderBy"] = "tif_cod";

	
	
	
	

	
	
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


	$tdataferiados["fer_cod_tipo"] = $fdata;
		$tdataferiados[".searchableFields"][] = "fer_cod_tipo";
//	fer_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "fer_descripcion";
	$fdata["GoodName"] = "fer_descripcion";
	$fdata["ownerTable"] = "public.feriados";
	$fdata["Label"] = GetFieldLabel("public_feriados","fer_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "fer_descripcion";

		$fdata["sourceSingle"] = "fer_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "fer_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=100";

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


	$tdataferiados["fer_descripcion"] = $fdata;
		$tdataferiados[".searchableFields"][] = "fer_descripcion";
//	fer_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "fer_fecha";
	$fdata["GoodName"] = "fer_fecha";
	$fdata["ownerTable"] = "public.feriados";
	$fdata["Label"] = GetFieldLabel("public_feriados","fer_fecha");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "fer_fecha";

		$fdata["sourceSingle"] = "fer_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "fer_fecha";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Date");

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 5;
	$edata["InitialYearFactor"] = 100;
	$edata["LastYearFactor"] = 10;

	
	
	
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
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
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


	$tdataferiados["fer_fecha"] = $fdata;
		$tdataferiados[".searchableFields"][] = "fer_fecha";


$tables_data["public.feriados"]=&$tdataferiados;
$field_labels["public_feriados"] = &$fieldLabelsferiados;
$fieldToolTips["public_feriados"] = &$fieldToolTipsferiados;
$placeHolders["public_feriados"] = &$placeHoldersferiados;
$page_titles["public_feriados"] = &$pageTitlesferiados;


changeTextControlsToDate( "public.feriados" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.feriados"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.feriados"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.tipo_feriados";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.tipo_feriados";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "tipo_feriados";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.feriados"][0] = $masterParams;
				$masterTablesData["public.feriados"][0]["masterKeys"] = array();
	$masterTablesData["public.feriados"][0]["masterKeys"][]="tif_cod";
				$masterTablesData["public.feriados"][0]["detailKeys"] = array();
	$masterTablesData["public.feriados"][0]["detailKeys"][]="fer_cod_tipo";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_feriados()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "fer_cod,  	fer_cod_tipo,  	fer_descripcion,  	fer_fecha";
$proto0["m_strFrom"] = "FROM \"public\".feriados";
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
	"m_strName" => "fer_cod",
	"m_strTable" => "public.feriados",
	"m_srcTableName" => "public.feriados"
));

$proto6["m_sql"] = "fer_cod";
$proto6["m_srcTableName"] = "public.feriados";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "fer_cod_tipo",
	"m_strTable" => "public.feriados",
	"m_srcTableName" => "public.feriados"
));

$proto8["m_sql"] = "fer_cod_tipo";
$proto8["m_srcTableName"] = "public.feriados";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "fer_descripcion",
	"m_strTable" => "public.feriados",
	"m_srcTableName" => "public.feriados"
));

$proto10["m_sql"] = "fer_descripcion";
$proto10["m_srcTableName"] = "public.feriados";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "fer_fecha",
	"m_strTable" => "public.feriados",
	"m_srcTableName" => "public.feriados"
));

$proto12["m_sql"] = "fer_fecha";
$proto12["m_srcTableName"] = "public.feriados";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto14=array();
$proto14["m_link"] = "SQLL_MAIN";
			$proto15=array();
$proto15["m_strName"] = "public.feriados";
$proto15["m_srcTableName"] = "public.feriados";
$proto15["m_columns"] = array();
$proto15["m_columns"][] = "fer_cod";
$proto15["m_columns"][] = "fer_cod_tipo";
$proto15["m_columns"][] = "fer_descripcion";
$proto15["m_columns"][] = "fer_fecha";
$obj = new SQLTable($proto15);

$proto14["m_table"] = $obj;
$proto14["m_sql"] = "\"public\".feriados";
$proto14["m_alias"] = "";
$proto14["m_srcTableName"] = "public.feriados";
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
$proto0["m_srcTableName"]="public.feriados";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_feriados = createSqlQuery_feriados();


	
		;

				

$tdataferiados[".sqlquery"] = $queryData_feriados;



include_once(getabspath("include/feriados_events.php"));
$tdataferiados[".hasEvents"] = true;

?>