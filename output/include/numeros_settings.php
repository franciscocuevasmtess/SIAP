<?php
$tdatanumeros = array();
$tdatanumeros[".searchableFields"] = array();
$tdatanumeros[".ShortName"] = "numeros";
$tdatanumeros[".OwnerID"] = "";
$tdatanumeros[".OriginalTable"] = "public.numeros";


$tdatanumeros[".pagesByType"] = my_json_decode( "{\"search\":[\"search\"]}" );
$tdatanumeros[".originalPagesByType"] = $tdatanumeros[".pagesByType"];
$tdatanumeros[".pages"] = types2pages( my_json_decode( "{\"search\":[\"search\"]}" ) );
$tdatanumeros[".originalPages"] = $tdatanumeros[".pages"];
$tdatanumeros[".defaultPages"] = my_json_decode( "{\"search\":\"search\"}" );
$tdatanumeros[".originalDefaultPages"] = $tdatanumeros[".defaultPages"];

//	field labels
$fieldLabelsnumeros = array();
$fieldToolTipsnumeros = array();
$pageTitlesnumeros = array();
$placeHoldersnumeros = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsnumeros["Spanish"] = array();
	$fieldToolTipsnumeros["Spanish"] = array();
	$placeHoldersnumeros["Spanish"] = array();
	$pageTitlesnumeros["Spanish"] = array();
	$fieldLabelsnumeros["Spanish"]["num_cod"] = "Num Cod";
	$fieldToolTipsnumeros["Spanish"]["num_cod"] = "";
	$placeHoldersnumeros["Spanish"]["num_cod"] = "";
	$fieldLabelsnumeros["Spanish"]["num_numero"] = "Num Numero";
	$fieldToolTipsnumeros["Spanish"]["num_numero"] = "";
	$placeHoldersnumeros["Spanish"]["num_numero"] = "";
	$fieldLabelsnumeros["Spanish"]["num_sumar"] = "Num Sumar";
	$fieldToolTipsnumeros["Spanish"]["num_sumar"] = "";
	$placeHoldersnumeros["Spanish"]["num_sumar"] = "";
	$fieldLabelsnumeros["Spanish"]["num_letras"] = "Num Letras";
	$fieldToolTipsnumeros["Spanish"]["num_letras"] = "";
	$placeHoldersnumeros["Spanish"]["num_letras"] = "";
	if (count($fieldToolTipsnumeros["Spanish"]))
		$tdatanumeros[".isUseToolTips"] = true;
}


	$tdatanumeros[".NCSearch"] = true;



$tdatanumeros[".shortTableName"] = "numeros";
$tdatanumeros[".nSecOptions"] = 0;

$tdatanumeros[".mainTableOwnerID"] = "";
$tdatanumeros[".entityType"] = 0;
$tdatanumeros[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatanumeros[".strOriginalTableName"] = "public.numeros";

	



$tdatanumeros[".showAddInPopup"] = false;

$tdatanumeros[".showEditInPopup"] = false;

$tdatanumeros[".showViewInPopup"] = false;

$tdatanumeros[".listAjax"] = false;
//	temporary
//$tdatanumeros[".listAjax"] = false;

	$tdatanumeros[".audit"] = true;

	$tdatanumeros[".locking"] = false;


$pages = $tdatanumeros[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatanumeros[".edit"] = true;
	$tdatanumeros[".afterEditAction"] = 1;
	$tdatanumeros[".closePopupAfterEdit"] = 1;
	$tdatanumeros[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatanumeros[".add"] = true;
$tdatanumeros[".afterAddAction"] = 1;
$tdatanumeros[".closePopupAfterAdd"] = 1;
$tdatanumeros[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatanumeros[".list"] = true;
}



$tdatanumeros[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatanumeros[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatanumeros[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatanumeros[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatanumeros[".printFriendly"] = true;
}



$tdatanumeros[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatanumeros[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatanumeros[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatanumeros[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatanumeros[".ajaxCodeSnippetAdded"] = false;

$tdatanumeros[".buttonsAdded"] = false;

$tdatanumeros[".addPageEvents"] = false;

// use timepicker for search panel
$tdatanumeros[".isUseTimeForSearch"] = false;


$tdatanumeros[".badgeColor"] = "3CB371";


$tdatanumeros[".allSearchFields"] = array();
$tdatanumeros[".filterFields"] = array();
$tdatanumeros[".requiredSearchFields"] = array();

$tdatanumeros[".googleLikeFields"] = array();
$tdatanumeros[".googleLikeFields"][] = "num_cod";
$tdatanumeros[".googleLikeFields"][] = "num_numero";
$tdatanumeros[".googleLikeFields"][] = "num_sumar";
$tdatanumeros[".googleLikeFields"][] = "num_letras";



$tdatanumeros[".tableType"] = "list";

$tdatanumeros[".printerPageOrientation"] = 0;
$tdatanumeros[".nPrinterPageScale"] = 100;

$tdatanumeros[".nPrinterSplitRecords"] = 40;

$tdatanumeros[".geocodingEnabled"] = false;










$tdatanumeros[".pageSize"] = 20;

$tdatanumeros[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatanumeros[".strOrderBy"] = $tstrOrderBy;

$tdatanumeros[".orderindexes"] = array();


$tdatanumeros[".sqlHead"] = "SELECT num_cod,  	num_numero,  	num_sumar,  	num_letras";
$tdatanumeros[".sqlFrom"] = "FROM \"public\".numeros";
$tdatanumeros[".sqlWhereExpr"] = "";
$tdatanumeros[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatanumeros[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatanumeros[".arrGroupsPerPage"] = $arrGPP;

$tdatanumeros[".highlightSearchResults"] = true;

$tableKeysnumeros = array();
$tableKeysnumeros[] = "num_cod";
$tdatanumeros[".Keys"] = $tableKeysnumeros;


$tdatanumeros[".hideMobileList"] = array();




//	num_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "num_cod";
	$fdata["GoodName"] = "num_cod";
	$fdata["ownerTable"] = "public.numeros";
	$fdata["Label"] = GetFieldLabel("public_numeros","num_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "num_cod";

		$fdata["sourceSingle"] = "num_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "num_cod";

	
	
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


	$tdatanumeros["num_cod"] = $fdata;
		$tdatanumeros[".searchableFields"][] = "num_cod";
//	num_numero
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "num_numero";
	$fdata["GoodName"] = "num_numero";
	$fdata["ownerTable"] = "public.numeros";
	$fdata["Label"] = GetFieldLabel("public_numeros","num_numero");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "num_numero";

		$fdata["sourceSingle"] = "num_numero";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "num_numero";

	
	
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


	$tdatanumeros["num_numero"] = $fdata;
		$tdatanumeros[".searchableFields"][] = "num_numero";
//	num_sumar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "num_sumar";
	$fdata["GoodName"] = "num_sumar";
	$fdata["ownerTable"] = "public.numeros";
	$fdata["Label"] = GetFieldLabel("public_numeros","num_sumar");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "num_sumar";

		$fdata["sourceSingle"] = "num_sumar";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "num_sumar";

	
	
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


	$tdatanumeros["num_sumar"] = $fdata;
		$tdatanumeros[".searchableFields"][] = "num_sumar";
//	num_letras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "num_letras";
	$fdata["GoodName"] = "num_letras";
	$fdata["ownerTable"] = "public.numeros";
	$fdata["Label"] = GetFieldLabel("public_numeros","num_letras");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "num_letras";

		$fdata["sourceSingle"] = "num_letras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "num_letras";

	
	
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


	$tdatanumeros["num_letras"] = $fdata;
		$tdatanumeros[".searchableFields"][] = "num_letras";


$tables_data["public.numeros"]=&$tdatanumeros;
$field_labels["public_numeros"] = &$fieldLabelsnumeros;
$fieldToolTips["public_numeros"] = &$fieldToolTipsnumeros;
$placeHolders["public_numeros"] = &$placeHoldersnumeros;
$page_titles["public_numeros"] = &$pageTitlesnumeros;


changeTextControlsToDate( "public.numeros" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.numeros"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.numeros"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_numeros()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "num_cod,  	num_numero,  	num_sumar,  	num_letras";
$proto0["m_strFrom"] = "FROM \"public\".numeros";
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
	"m_strName" => "num_cod",
	"m_strTable" => "public.numeros",
	"m_srcTableName" => "public.numeros"
));

$proto6["m_sql"] = "num_cod";
$proto6["m_srcTableName"] = "public.numeros";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "num_numero",
	"m_strTable" => "public.numeros",
	"m_srcTableName" => "public.numeros"
));

$proto8["m_sql"] = "num_numero";
$proto8["m_srcTableName"] = "public.numeros";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "num_sumar",
	"m_strTable" => "public.numeros",
	"m_srcTableName" => "public.numeros"
));

$proto10["m_sql"] = "num_sumar";
$proto10["m_srcTableName"] = "public.numeros";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "num_letras",
	"m_strTable" => "public.numeros",
	"m_srcTableName" => "public.numeros"
));

$proto12["m_sql"] = "num_letras";
$proto12["m_srcTableName"] = "public.numeros";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto14=array();
$proto14["m_link"] = "SQLL_MAIN";
			$proto15=array();
$proto15["m_strName"] = "public.numeros";
$proto15["m_srcTableName"] = "public.numeros";
$proto15["m_columns"] = array();
$proto15["m_columns"][] = "num_cod";
$proto15["m_columns"][] = "num_numero";
$proto15["m_columns"][] = "num_sumar";
$proto15["m_columns"][] = "num_letras";
$obj = new SQLTable($proto15);

$proto14["m_table"] = $obj;
$proto14["m_sql"] = "\"public\".numeros";
$proto14["m_alias"] = "";
$proto14["m_srcTableName"] = "public.numeros";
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
$proto0["m_srcTableName"]="public.numeros";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_numeros = createSqlQuery_numeros();


	
		;

				

$tdatanumeros[".sqlquery"] = $queryData_numeros;



$tdatanumeros[".hasEvents"] = false;

?>