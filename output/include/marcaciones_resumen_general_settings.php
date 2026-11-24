<?php
$tdatamarcaciones_resumen_general = array();
$tdatamarcaciones_resumen_general[".searchableFields"] = array();
$tdatamarcaciones_resumen_general[".ShortName"] = "marcaciones_resumen_general";
$tdatamarcaciones_resumen_general[".OwnerID"] = "";
$tdatamarcaciones_resumen_general[".OriginalTable"] = "public.marcaciones_observaciones";


$tdatamarcaciones_resumen_general[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" );
$tdatamarcaciones_resumen_general[".originalPagesByType"] = $tdatamarcaciones_resumen_general[".pagesByType"];
$tdatamarcaciones_resumen_general[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" ) );
$tdatamarcaciones_resumen_general[".originalPages"] = $tdatamarcaciones_resumen_general[".pages"];
$tdatamarcaciones_resumen_general[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\"}" );
$tdatamarcaciones_resumen_general[".originalDefaultPages"] = $tdatamarcaciones_resumen_general[".defaultPages"];

//	field labels
$fieldLabelsmarcaciones_resumen_general = array();
$fieldToolTipsmarcaciones_resumen_general = array();
$pageTitlesmarcaciones_resumen_general = array();
$placeHoldersmarcaciones_resumen_general = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsmarcaciones_resumen_general["Spanish"] = array();
	$fieldToolTipsmarcaciones_resumen_general["Spanish"] = array();
	$placeHoldersmarcaciones_resumen_general["Spanish"] = array();
	$pageTitlesmarcaciones_resumen_general["Spanish"] = array();
	$fieldLabelsmarcaciones_resumen_general["Spanish"]["reg_cod_personal"] = "Reg Cod Personal";
	$fieldToolTipsmarcaciones_resumen_general["Spanish"]["reg_cod_personal"] = "";
	$placeHoldersmarcaciones_resumen_general["Spanish"]["reg_cod_personal"] = "";
	$fieldLabelsmarcaciones_resumen_general["Spanish"]["per_nombre"] = "Per Nombre";
	$fieldToolTipsmarcaciones_resumen_general["Spanish"]["per_nombre"] = "";
	$placeHoldersmarcaciones_resumen_general["Spanish"]["per_nombre"] = "";
	$fieldLabelsmarcaciones_resumen_general["Spanish"]["per_apellido"] = "Per Apellido";
	$fieldToolTipsmarcaciones_resumen_general["Spanish"]["per_apellido"] = "";
	$placeHoldersmarcaciones_resumen_general["Spanish"]["per_apellido"] = "";
	$fieldLabelsmarcaciones_resumen_general["Spanish"]["per_ci"] = "Per Ci";
	$fieldToolTipsmarcaciones_resumen_general["Spanish"]["per_ci"] = "";
	$placeHoldersmarcaciones_resumen_general["Spanish"]["per_ci"] = "";
	$fieldLabelsmarcaciones_resumen_general["Spanish"]["re_mensual_suma"] = "Re Mensual Suma";
	$fieldToolTipsmarcaciones_resumen_general["Spanish"]["re_mensual_suma"] = "";
	$placeHoldersmarcaciones_resumen_general["Spanish"]["re_mensual_suma"] = "";
	if (count($fieldToolTipsmarcaciones_resumen_general["Spanish"]))
		$tdatamarcaciones_resumen_general[".isUseToolTips"] = true;
}


	$tdatamarcaciones_resumen_general[".NCSearch"] = true;



$tdatamarcaciones_resumen_general[".shortTableName"] = "marcaciones_resumen_general";
$tdatamarcaciones_resumen_general[".nSecOptions"] = 0;

$tdatamarcaciones_resumen_general[".mainTableOwnerID"] = "";
$tdatamarcaciones_resumen_general[".entityType"] = 1;
$tdatamarcaciones_resumen_general[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatamarcaciones_resumen_general[".strOriginalTableName"] = "public.marcaciones_observaciones";

	



$tdatamarcaciones_resumen_general[".showAddInPopup"] = false;

$tdatamarcaciones_resumen_general[".showEditInPopup"] = false;

$tdatamarcaciones_resumen_general[".showViewInPopup"] = false;

$tdatamarcaciones_resumen_general[".listAjax"] = false;
//	temporary
//$tdatamarcaciones_resumen_general[".listAjax"] = false;

	$tdatamarcaciones_resumen_general[".audit"] = true;

	$tdatamarcaciones_resumen_general[".locking"] = false;


$pages = $tdatamarcaciones_resumen_general[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatamarcaciones_resumen_general[".edit"] = true;
	$tdatamarcaciones_resumen_general[".afterEditAction"] = 1;
	$tdatamarcaciones_resumen_general[".closePopupAfterEdit"] = 1;
	$tdatamarcaciones_resumen_general[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatamarcaciones_resumen_general[".add"] = true;
$tdatamarcaciones_resumen_general[".afterAddAction"] = 1;
$tdatamarcaciones_resumen_general[".closePopupAfterAdd"] = 1;
$tdatamarcaciones_resumen_general[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatamarcaciones_resumen_general[".list"] = true;
}



$tdatamarcaciones_resumen_general[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatamarcaciones_resumen_general[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatamarcaciones_resumen_general[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatamarcaciones_resumen_general[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatamarcaciones_resumen_general[".printFriendly"] = true;
}



$tdatamarcaciones_resumen_general[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatamarcaciones_resumen_general[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatamarcaciones_resumen_general[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatamarcaciones_resumen_general[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatamarcaciones_resumen_general[".ajaxCodeSnippetAdded"] = false;

$tdatamarcaciones_resumen_general[".buttonsAdded"] = false;

$tdatamarcaciones_resumen_general[".addPageEvents"] = false;

// use timepicker for search panel
$tdatamarcaciones_resumen_general[".isUseTimeForSearch"] = false;


$tdatamarcaciones_resumen_general[".badgeColor"] = "5F9EA0";


$tdatamarcaciones_resumen_general[".allSearchFields"] = array();
$tdatamarcaciones_resumen_general[".filterFields"] = array();
$tdatamarcaciones_resumen_general[".requiredSearchFields"] = array();

$tdatamarcaciones_resumen_general[".googleLikeFields"] = array();
$tdatamarcaciones_resumen_general[".googleLikeFields"][] = "reg_cod_personal";
$tdatamarcaciones_resumen_general[".googleLikeFields"][] = "per_nombre";
$tdatamarcaciones_resumen_general[".googleLikeFields"][] = "per_apellido";
$tdatamarcaciones_resumen_general[".googleLikeFields"][] = "per_ci";
$tdatamarcaciones_resumen_general[".googleLikeFields"][] = "re_mensual_suma";



$tdatamarcaciones_resumen_general[".tableType"] = "list";

$tdatamarcaciones_resumen_general[".printerPageOrientation"] = 0;
$tdatamarcaciones_resumen_general[".nPrinterPageScale"] = 100;

$tdatamarcaciones_resumen_general[".nPrinterSplitRecords"] = 40;

$tdatamarcaciones_resumen_general[".geocodingEnabled"] = false;










$tdatamarcaciones_resumen_general[".pageSize"] = 20;

$tdatamarcaciones_resumen_general[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatamarcaciones_resumen_general[".strOrderBy"] = $tstrOrderBy;

$tdatamarcaciones_resumen_general[".orderindexes"] = array();


$tdatamarcaciones_resumen_general[".sqlHead"] = "select '' AS reg_cod_personal,  '' AS per_nombre,  '' AS per_apellido,  '' AS per_ci,  '' AS re_mensual_suma";
$tdatamarcaciones_resumen_general[".sqlFrom"] = "";
$tdatamarcaciones_resumen_general[".sqlWhereExpr"] = "";
$tdatamarcaciones_resumen_general[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatamarcaciones_resumen_general[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatamarcaciones_resumen_general[".arrGroupsPerPage"] = $arrGPP;

$tdatamarcaciones_resumen_general[".highlightSearchResults"] = true;

$tableKeysmarcaciones_resumen_general = array();
$tdatamarcaciones_resumen_general[".Keys"] = $tableKeysmarcaciones_resumen_general;


$tdatamarcaciones_resumen_general[".hideMobileList"] = array();




//	reg_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "reg_cod_personal";
	$fdata["GoodName"] = "reg_cod_personal";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_resumen_general","reg_cod_personal");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_cod_personal";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

	$edata = array("EditFormat" => "Text area");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdatamarcaciones_resumen_general["reg_cod_personal"] = $fdata;
		$tdatamarcaciones_resumen_general[".searchableFields"][] = "reg_cod_personal";
//	per_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "per_nombre";
	$fdata["GoodName"] = "per_nombre";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_resumen_general","per_nombre");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "per_nombre";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

	$edata = array("EditFormat" => "Text area");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdatamarcaciones_resumen_general["per_nombre"] = $fdata;
		$tdatamarcaciones_resumen_general[".searchableFields"][] = "per_nombre";
//	per_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "per_apellido";
	$fdata["GoodName"] = "per_apellido";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_resumen_general","per_apellido");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "per_apellido";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

	$edata = array("EditFormat" => "Text area");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdatamarcaciones_resumen_general["per_apellido"] = $fdata;
		$tdatamarcaciones_resumen_general[".searchableFields"][] = "per_apellido";
//	per_ci
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "per_ci";
	$fdata["GoodName"] = "per_ci";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_resumen_general","per_ci");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "per_ci";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

	$edata = array("EditFormat" => "Text area");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdatamarcaciones_resumen_general["per_ci"] = $fdata;
		$tdatamarcaciones_resumen_general[".searchableFields"][] = "per_ci";
//	re_mensual_suma
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "re_mensual_suma";
	$fdata["GoodName"] = "re_mensual_suma";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_resumen_general","re_mensual_suma");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "re_mensual_suma";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

	$edata = array("EditFormat" => "Text area");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdatamarcaciones_resumen_general["re_mensual_suma"] = $fdata;
		$tdatamarcaciones_resumen_general[".searchableFields"][] = "re_mensual_suma";


$tables_data["marcaciones_resumen_general"]=&$tdatamarcaciones_resumen_general;
$field_labels["marcaciones_resumen_general"] = &$fieldLabelsmarcaciones_resumen_general;
$fieldToolTips["marcaciones_resumen_general"] = &$fieldToolTipsmarcaciones_resumen_general;
$placeHolders["marcaciones_resumen_general"] = &$placeHoldersmarcaciones_resumen_general;
$page_titles["marcaciones_resumen_general"] = &$pageTitlesmarcaciones_resumen_general;


changeTextControlsToDate( "marcaciones_resumen_general" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["marcaciones_resumen_general"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["marcaciones_resumen_general"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_marcaciones_resumen_general()
{
$proto0=array();
$proto0["m_strHead"] = "select";
$proto0["m_strFieldList"] = "'' AS reg_cod_personal,  '' AS per_nombre,  '' AS per_apellido,  '' AS per_ci,  '' AS re_mensual_suma";
$proto0["m_strFrom"] = "";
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
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto6["m_sql"] = "''";
$proto6["m_srcTableName"] = "marcaciones_resumen_general";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "reg_cod_personal";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto8["m_sql"] = "''";
$proto8["m_srcTableName"] = "marcaciones_resumen_general";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "per_nombre";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto10["m_sql"] = "''";
$proto10["m_srcTableName"] = "marcaciones_resumen_general";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "per_apellido";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto12["m_sql"] = "''";
$proto12["m_srcTableName"] = "marcaciones_resumen_general";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "per_ci";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto14["m_sql"] = "''";
$proto14["m_srcTableName"] = "marcaciones_resumen_general";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "re_mensual_suma";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="marcaciones_resumen_general";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_marcaciones_resumen_general = createSqlQuery_marcaciones_resumen_general();


	
		;

					

$tdatamarcaciones_resumen_general[".sqlquery"] = $queryData_marcaciones_resumen_general;



$tdatamarcaciones_resumen_general[".hasEvents"] = false;

?>