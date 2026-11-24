<?php
$tdatasedes = array();
$tdatasedes[".searchableFields"] = array();
$tdatasedes[".ShortName"] = "sedes";
$tdatasedes[".OwnerID"] = "";
$tdatasedes[".OriginalTable"] = "public.sedes";


$tdatasedes[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" );
$tdatasedes[".originalPagesByType"] = $tdatasedes[".pagesByType"];
$tdatasedes[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" ) );
$tdatasedes[".originalPages"] = $tdatasedes[".pages"];
$tdatasedes[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"search\":\"search\"}" );
$tdatasedes[".originalDefaultPages"] = $tdatasedes[".defaultPages"];

//	field labels
$fieldLabelssedes = array();
$fieldToolTipssedes = array();
$pageTitlessedes = array();
$placeHolderssedes = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelssedes["Spanish"] = array();
	$fieldToolTipssedes["Spanish"] = array();
	$placeHolderssedes["Spanish"] = array();
	$pageTitlessedes["Spanish"] = array();
	$fieldLabelssedes["Spanish"]["sed_cod"] = "Codigo";
	$fieldToolTipssedes["Spanish"]["sed_cod"] = "";
	$placeHolderssedes["Spanish"]["sed_cod"] = "";
	$fieldLabelssedes["Spanish"]["sed_descripcion"] = "Descripcion";
	$fieldToolTipssedes["Spanish"]["sed_descripcion"] = "";
	$placeHolderssedes["Spanish"]["sed_descripcion"] = "";
	$fieldLabelssedes["Spanish"]["sed_numero"] = "Numero";
	$fieldToolTipssedes["Spanish"]["sed_numero"] = "";
	$placeHolderssedes["Spanish"]["sed_numero"] = "";
	$fieldLabelssedes["Spanish"]["sed_personales"] = "Sed Personales";
	$fieldToolTipssedes["Spanish"]["sed_personales"] = "";
	$placeHolderssedes["Spanish"]["sed_personales"] = "";
	if (count($fieldToolTipssedes["Spanish"]))
		$tdatasedes[".isUseToolTips"] = true;
}


	$tdatasedes[".NCSearch"] = true;



$tdatasedes[".shortTableName"] = "sedes";
$tdatasedes[".nSecOptions"] = 0;

$tdatasedes[".mainTableOwnerID"] = "";
$tdatasedes[".entityType"] = 0;
$tdatasedes[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatasedes[".strOriginalTableName"] = "public.sedes";

	



$tdatasedes[".showAddInPopup"] = false;

$tdatasedes[".showEditInPopup"] = false;

$tdatasedes[".showViewInPopup"] = false;

$tdatasedes[".listAjax"] = false;
//	temporary
//$tdatasedes[".listAjax"] = false;

	$tdatasedes[".audit"] = true;

	$tdatasedes[".locking"] = false;


$pages = $tdatasedes[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatasedes[".edit"] = true;
	$tdatasedes[".afterEditAction"] = 1;
	$tdatasedes[".closePopupAfterEdit"] = 1;
	$tdatasedes[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatasedes[".add"] = true;
$tdatasedes[".afterAddAction"] = 0;
$tdatasedes[".closePopupAfterAdd"] = 1;
$tdatasedes[".afterAddActionDetTable"] = "public.personales";
}

if( $pages[PAGE_LIST] ) {
	$tdatasedes[".list"] = true;
}



$tdatasedes[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatasedes[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatasedes[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatasedes[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatasedes[".printFriendly"] = true;
}



$tdatasedes[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatasedes[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatasedes[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatasedes[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatasedes[".ajaxCodeSnippetAdded"] = false;

$tdatasedes[".buttonsAdded"] = false;

$tdatasedes[".addPageEvents"] = false;

// use timepicker for search panel
$tdatasedes[".isUseTimeForSearch"] = false;


$tdatasedes[".badgeColor"] = "008B8B";


$tdatasedes[".allSearchFields"] = array();
$tdatasedes[".filterFields"] = array();
$tdatasedes[".requiredSearchFields"] = array();

$tdatasedes[".googleLikeFields"] = array();
$tdatasedes[".googleLikeFields"][] = "sed_cod";
$tdatasedes[".googleLikeFields"][] = "sed_descripcion";
$tdatasedes[".googleLikeFields"][] = "sed_numero";
$tdatasedes[".googleLikeFields"][] = "sed_personales";



$tdatasedes[".tableType"] = "list";

$tdatasedes[".printerPageOrientation"] = 0;
$tdatasedes[".nPrinterPageScale"] = 100;

$tdatasedes[".nPrinterSplitRecords"] = 40;

$tdatasedes[".geocodingEnabled"] = false;










$tdatasedes[".pageSize"] = 20;

$tdatasedes[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatasedes[".strOrderBy"] = $tstrOrderBy;

$tdatasedes[".orderindexes"] = array();


$tdatasedes[".sqlHead"] = "SELECT sed_cod,    sed_descripcion,    sed_numero,    (SELECT STRING_AGG(personales.per_cod::text, ',')      FROM personales      WHERE CASE WHEN sed_cod = 100 THEN TRUE ELSE per_sede = sed_cod END) AS sed_personales";
$tdatasedes[".sqlFrom"] = "FROM     sedes";
$tdatasedes[".sqlWhereExpr"] = "";
$tdatasedes[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatasedes[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatasedes[".arrGroupsPerPage"] = $arrGPP;

$tdatasedes[".highlightSearchResults"] = true;

$tableKeyssedes = array();
$tableKeyssedes[] = "sed_cod";
$tdatasedes[".Keys"] = $tableKeyssedes;


$tdatasedes[".hideMobileList"] = array();




//	sed_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "sed_cod";
	$fdata["GoodName"] = "sed_cod";
	$fdata["ownerTable"] = "public.sedes";
	$fdata["Label"] = GetFieldLabel("public_sedes","sed_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "sed_cod";

		$fdata["sourceSingle"] = "sed_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "sed_cod";

	
	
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


	$tdatasedes["sed_cod"] = $fdata;
		$tdatasedes[".searchableFields"][] = "sed_cod";
//	sed_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "sed_descripcion";
	$fdata["GoodName"] = "sed_descripcion";
	$fdata["ownerTable"] = "public.sedes";
	$fdata["Label"] = GetFieldLabel("public_sedes","sed_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "sed_descripcion";

		$fdata["sourceSingle"] = "sed_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "sed_descripcion";

	
	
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


	$tdatasedes["sed_descripcion"] = $fdata;
		$tdatasedes[".searchableFields"][] = "sed_descripcion";
//	sed_numero
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "sed_numero";
	$fdata["GoodName"] = "sed_numero";
	$fdata["ownerTable"] = "public.sedes";
	$fdata["Label"] = GetFieldLabel("public_sedes","sed_numero");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "sed_numero";

		$fdata["sourceSingle"] = "sed_numero";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "sed_numero";

	
	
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


	$tdatasedes["sed_numero"] = $fdata;
		$tdatasedes[".searchableFields"][] = "sed_numero";
//	sed_personales
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "sed_personales";
	$fdata["GoodName"] = "sed_personales";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_sedes","sed_personales");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "sed_personales";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "(SELECT STRING_AGG(personales.per_cod::text, ',')      FROM personales      WHERE CASE WHEN sed_cod = 100 THEN TRUE ELSE per_sede = sed_cod END)";

	
	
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


	$tdatasedes["sed_personales"] = $fdata;
		$tdatasedes[".searchableFields"][] = "sed_personales";


$tables_data["public.sedes"]=&$tdatasedes;
$field_labels["public_sedes"] = &$fieldLabelssedes;
$fieldToolTips["public_sedes"] = &$fieldToolTipssedes;
$placeHolders["public_sedes"] = &$placeHolderssedes;
$page_titles["public_sedes"] = &$pageTitlessedes;


changeTextControlsToDate( "public.sedes" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.sedes"] = array();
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


		
	$detailsTablesData["public.sedes"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.sedes"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.sedes"][$dIndex]["masterKeys"][]="sed_cod";

				$detailsTablesData["public.sedes"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.sedes"][$dIndex]["detailKeys"][]="per_sede";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.sedes"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_sedes()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "sed_cod,    sed_descripcion,    sed_numero,    (SELECT STRING_AGG(personales.per_cod::text, ',')      FROM personales      WHERE CASE WHEN sed_cod = 100 THEN TRUE ELSE per_sede = sed_cod END) AS sed_personales";
$proto0["m_strFrom"] = "FROM     sedes";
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
	"m_strName" => "sed_cod",
	"m_strTable" => "public.sedes",
	"m_srcTableName" => "public.sedes"
));

$proto6["m_sql"] = "sed_cod";
$proto6["m_srcTableName"] = "public.sedes";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "sed_descripcion",
	"m_strTable" => "public.sedes",
	"m_srcTableName" => "public.sedes"
));

$proto8["m_sql"] = "sed_descripcion";
$proto8["m_srcTableName"] = "public.sedes";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "sed_numero",
	"m_strTable" => "public.sedes",
	"m_srcTableName" => "public.sedes"
));

$proto10["m_sql"] = "sed_numero";
$proto10["m_srcTableName"] = "public.sedes";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$proto13=array();
$proto13["m_strHead"] = "SELECT";
$proto13["m_strFieldList"] = "STRING_AGG(personales.per_cod::text, ',')";
$proto13["m_strFrom"] = "FROM personales";
$proto13["m_strWhere"] = "CASE WHEN sed_cod = 100 THEN TRUE ELSE per_sede = sed_cod END";
$proto13["m_strOrderBy"] = "";
	
		;
			$proto13["cipherer"] = null;
$proto15=array();
$proto15["m_sql"] = "CASE WHEN sed_cod = 100 THEN TRUE ELSE per_sede = sed_cod END";
$proto15["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLNonParsed(array(
	"m_sql" => "CASE WHEN sed_cod"
));

$proto15["m_column"]=$obj;
$proto15["m_contained"] = array();
$proto15["m_strCase"] = "= 100 THEN TRUE ELSE per_sede = sed_cod END";
$proto15["m_havingmode"] = false;
$proto15["m_inBrackets"] = false;
$proto15["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto15);

$proto13["m_where"] = $obj;
$proto17=array();
$proto17["m_sql"] = "";
$proto17["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto17["m_column"]=$obj;
$proto17["m_contained"] = array();
$proto17["m_strCase"] = "";
$proto17["m_havingmode"] = false;
$proto17["m_inBrackets"] = false;
$proto17["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto17);

$proto13["m_having"] = $obj;
$proto13["m_fieldlist"] = array();
						$proto19=array();
			$proto20=array();
$proto20["m_functiontype"] = "SQLF_CUSTOM";
$proto20["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "personales.per_cod::text"
));

$proto20["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "','"
));

$proto20["m_arguments"][]=$obj;
$proto20["m_strFunctionName"] = "STRING_AGG";
$obj = new SQLFunctionCall($proto20);

$proto19["m_sql"] = "STRING_AGG(personales.per_cod::text, ',')";
$proto19["m_srcTableName"] = "public.sedes";
$proto19["m_expr"]=$obj;
$proto19["m_alias"] = "";
$obj = new SQLFieldListItem($proto19);

$proto13["m_fieldlist"][]=$obj;
$proto13["m_fromlist"] = array();
												$proto23=array();
$proto23["m_link"] = "SQLL_MAIN";
			$proto24=array();
$proto24["m_strName"] = "public.personales";
$proto24["m_srcTableName"] = "public.sedes";
$proto24["m_columns"] = array();
$proto24["m_columns"][] = "per_cod";
$proto24["m_columns"][] = "categoria_cat_codigo";
$proto24["m_columns"][] = "departamentos_dep_cod";
$proto24["m_columns"][] = "dependencias_dep_cod";
$proto24["m_columns"][] = "paises_pai_cod";
$proto24["m_columns"][] = "ciudades_ciu_cod";
$proto24["m_columns"][] = "profesiones_pro_cod";
$proto24["m_columns"][] = "per_profesional";
$proto24["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto24["m_columns"][] = "per_institucion_origen";
$proto24["m_columns"][] = "cargos_car_cod";
$proto24["m_columns"][] = "per_nombre";
$proto24["m_columns"][] = "per_apellido";
$proto24["m_columns"][] = "per_ci";
$proto24["m_columns"][] = "per_sexo";
$proto24["m_columns"][] = "per_nacimiento";
$proto24["m_columns"][] = "per_est_civil";
$proto24["m_columns"][] = "per_gruposangre";
$proto24["m_columns"][] = "per_pcd";
$proto24["m_columns"][] = "per_domicilio";
$proto24["m_columns"][] = "per_barrio";
$proto24["m_columns"][] = "per_teleparticular";
$proto24["m_columns"][] = "per_telecelular";
$proto24["m_columns"][] = "per_email_part";
$proto24["m_columns"][] = "per_email_instit";
$proto24["m_columns"][] = "per_ruc";
$proto24["m_columns"][] = "per_contacto_eme";
$proto24["m_columns"][] = "per_tele_emer";
$proto24["m_columns"][] = "per_ingreso";
$proto24["m_columns"][] = "per_nombramiento";
$proto24["m_columns"][] = "per_estado";
$proto24["m_columns"][] = "per_usuario";
$proto24["m_columns"][] = "per_sede";
$obj = new SQLTable($proto24);

$proto23["m_table"] = $obj;
$proto23["m_sql"] = "personales";
$proto23["m_alias"] = "";
$proto23["m_srcTableName"] = "public.sedes";
$proto25=array();
$proto25["m_sql"] = "";
$proto25["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto25["m_column"]=$obj;
$proto25["m_contained"] = array();
$proto25["m_strCase"] = "";
$proto25["m_havingmode"] = false;
$proto25["m_inBrackets"] = false;
$proto25["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto25);

$proto23["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto23);

$proto13["m_fromlist"][]=$obj;
$proto13["m_groupby"] = array();
$proto13["m_orderby"] = array();
$proto13["m_srcTableName"]="public.sedes";		
$obj = new SQLQuery($proto13);

$proto12["m_sql"] = "(SELECT STRING_AGG(personales.per_cod::text, ',')      FROM personales      WHERE CASE WHEN sed_cod = 100 THEN TRUE ELSE per_sede = sed_cod END)";
$proto12["m_srcTableName"] = "public.sedes";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "sed_personales";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto27=array();
$proto27["m_link"] = "SQLL_MAIN";
			$proto28=array();
$proto28["m_strName"] = "public.sedes";
$proto28["m_srcTableName"] = "public.sedes";
$proto28["m_columns"] = array();
$proto28["m_columns"][] = "sed_cod";
$proto28["m_columns"][] = "sed_descripcion";
$proto28["m_columns"][] = "sed_numero";
$obj = new SQLTable($proto28);

$proto27["m_table"] = $obj;
$proto27["m_sql"] = "sedes";
$proto27["m_alias"] = "";
$proto27["m_srcTableName"] = "public.sedes";
$proto29=array();
$proto29["m_sql"] = "";
$proto29["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto29["m_column"]=$obj;
$proto29["m_contained"] = array();
$proto29["m_strCase"] = "";
$proto29["m_havingmode"] = false;
$proto29["m_inBrackets"] = false;
$proto29["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto29);

$proto27["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto27);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.sedes";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_sedes = createSqlQuery_sedes();


	
		;

				

$tdatasedes[".sqlquery"] = $queryData_sedes;



$tdatasedes[".hasEvents"] = false;

?>