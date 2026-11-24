<?php
$tdatameses_anho = array();
$tdatameses_anho[".searchableFields"] = array();
$tdatameses_anho[".ShortName"] = "meses_anho";
$tdatameses_anho[".OwnerID"] = "";
$tdatameses_anho[".OriginalTable"] = "public.meses_anho";


$tdatameses_anho[".pagesByType"] = my_json_decode( "{\"search\":[\"search\"]}" );
$tdatameses_anho[".originalPagesByType"] = $tdatameses_anho[".pagesByType"];
$tdatameses_anho[".pages"] = types2pages( my_json_decode( "{\"search\":[\"search\"]}" ) );
$tdatameses_anho[".originalPages"] = $tdatameses_anho[".pages"];
$tdatameses_anho[".defaultPages"] = my_json_decode( "{\"search\":\"search\"}" );
$tdatameses_anho[".originalDefaultPages"] = $tdatameses_anho[".defaultPages"];

//	field labels
$fieldLabelsmeses_anho = array();
$fieldToolTipsmeses_anho = array();
$pageTitlesmeses_anho = array();
$placeHoldersmeses_anho = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsmeses_anho["Spanish"] = array();
	$fieldToolTipsmeses_anho["Spanish"] = array();
	$placeHoldersmeses_anho["Spanish"] = array();
	$pageTitlesmeses_anho["Spanish"] = array();
	$fieldLabelsmeses_anho["Spanish"]["mes_cod"] = "Mes Cod";
	$fieldToolTipsmeses_anho["Spanish"]["mes_cod"] = "";
	$placeHoldersmeses_anho["Spanish"]["mes_cod"] = "";
	$fieldLabelsmeses_anho["Spanish"]["mes_letras"] = "Mes Letras";
	$fieldToolTipsmeses_anho["Spanish"]["mes_letras"] = "";
	$placeHoldersmeses_anho["Spanish"]["mes_letras"] = "";
	$fieldLabelsmeses_anho["Spanish"]["cod"] = "Cod";
	$fieldToolTipsmeses_anho["Spanish"]["cod"] = "";
	$placeHoldersmeses_anho["Spanish"]["cod"] = "";
	$fieldLabelsmeses_anho["Spanish"]["numero"] = "Numero";
	$fieldToolTipsmeses_anho["Spanish"]["numero"] = "";
	$placeHoldersmeses_anho["Spanish"]["numero"] = "";
	$fieldLabelsmeses_anho["Spanish"]["numero_meses"] = "Numero Meses";
	$fieldToolTipsmeses_anho["Spanish"]["numero_meses"] = "";
	$placeHoldersmeses_anho["Spanish"]["numero_meses"] = "";
	if (count($fieldToolTipsmeses_anho["Spanish"]))
		$tdatameses_anho[".isUseToolTips"] = true;
}


	$tdatameses_anho[".NCSearch"] = true;



$tdatameses_anho[".shortTableName"] = "meses_anho";
$tdatameses_anho[".nSecOptions"] = 0;

$tdatameses_anho[".mainTableOwnerID"] = "";
$tdatameses_anho[".entityType"] = 0;
$tdatameses_anho[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatameses_anho[".strOriginalTableName"] = "public.meses_anho";

	



$tdatameses_anho[".showAddInPopup"] = false;

$tdatameses_anho[".showEditInPopup"] = false;

$tdatameses_anho[".showViewInPopup"] = false;

$tdatameses_anho[".listAjax"] = false;
//	temporary
//$tdatameses_anho[".listAjax"] = false;

	$tdatameses_anho[".audit"] = true;

	$tdatameses_anho[".locking"] = false;


$pages = $tdatameses_anho[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatameses_anho[".edit"] = true;
	$tdatameses_anho[".afterEditAction"] = 1;
	$tdatameses_anho[".closePopupAfterEdit"] = 1;
	$tdatameses_anho[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatameses_anho[".add"] = true;
$tdatameses_anho[".afterAddAction"] = 1;
$tdatameses_anho[".closePopupAfterAdd"] = 1;
$tdatameses_anho[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatameses_anho[".list"] = true;
}



$tdatameses_anho[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatameses_anho[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatameses_anho[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatameses_anho[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatameses_anho[".printFriendly"] = true;
}



$tdatameses_anho[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatameses_anho[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatameses_anho[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatameses_anho[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatameses_anho[".ajaxCodeSnippetAdded"] = false;

$tdatameses_anho[".buttonsAdded"] = false;

$tdatameses_anho[".addPageEvents"] = false;

// use timepicker for search panel
$tdatameses_anho[".isUseTimeForSearch"] = false;


$tdatameses_anho[".badgeColor"] = "D2AF80";


$tdatameses_anho[".allSearchFields"] = array();
$tdatameses_anho[".filterFields"] = array();
$tdatameses_anho[".requiredSearchFields"] = array();

$tdatameses_anho[".googleLikeFields"] = array();
$tdatameses_anho[".googleLikeFields"][] = "mes_cod";
$tdatameses_anho[".googleLikeFields"][] = "mes_letras";
$tdatameses_anho[".googleLikeFields"][] = "cod";
$tdatameses_anho[".googleLikeFields"][] = "numero";
$tdatameses_anho[".googleLikeFields"][] = "numero_meses";



$tdatameses_anho[".tableType"] = "list";

$tdatameses_anho[".printerPageOrientation"] = 0;
$tdatameses_anho[".nPrinterPageScale"] = 100;

$tdatameses_anho[".nPrinterSplitRecords"] = 40;

$tdatameses_anho[".geocodingEnabled"] = false;










$tdatameses_anho[".pageSize"] = 20;

$tdatameses_anho[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatameses_anho[".strOrderBy"] = $tstrOrderBy;

$tdatameses_anho[".orderindexes"] = array();


$tdatameses_anho[".sqlHead"] = "SELECT mes_cod,  	mes_letras,  	cod,  	numero,  	numero_meses";
$tdatameses_anho[".sqlFrom"] = "FROM \"public\".meses_anho";
$tdatameses_anho[".sqlWhereExpr"] = "";
$tdatameses_anho[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatameses_anho[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatameses_anho[".arrGroupsPerPage"] = $arrGPP;

$tdatameses_anho[".highlightSearchResults"] = true;

$tableKeysmeses_anho = array();
$tdatameses_anho[".Keys"] = $tableKeysmeses_anho;


$tdatameses_anho[".hideMobileList"] = array();




//	mes_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "mes_cod";
	$fdata["GoodName"] = "mes_cod";
	$fdata["ownerTable"] = "public.meses_anho";
	$fdata["Label"] = GetFieldLabel("public_meses_anho","mes_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "mes_cod";

		$fdata["sourceSingle"] = "mes_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "mes_cod";

	
	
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


	$tdatameses_anho["mes_cod"] = $fdata;
		$tdatameses_anho[".searchableFields"][] = "mes_cod";
//	mes_letras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "mes_letras";
	$fdata["GoodName"] = "mes_letras";
	$fdata["ownerTable"] = "public.meses_anho";
	$fdata["Label"] = GetFieldLabel("public_meses_anho","mes_letras");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "mes_letras";

		$fdata["sourceSingle"] = "mes_letras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "mes_letras";

	
	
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


	$tdatameses_anho["mes_letras"] = $fdata;
		$tdatameses_anho[".searchableFields"][] = "mes_letras";
//	cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "cod";
	$fdata["GoodName"] = "cod";
	$fdata["ownerTable"] = "public.meses_anho";
	$fdata["Label"] = GetFieldLabel("public_meses_anho","cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "cod";

		$fdata["sourceSingle"] = "cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "cod";

	
	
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


	$tdatameses_anho["cod"] = $fdata;
		$tdatameses_anho[".searchableFields"][] = "cod";
//	numero
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "numero";
	$fdata["GoodName"] = "numero";
	$fdata["ownerTable"] = "public.meses_anho";
	$fdata["Label"] = GetFieldLabel("public_meses_anho","numero");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "numero";

		$fdata["sourceSingle"] = "numero";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "numero";

	
	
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


	$tdatameses_anho["numero"] = $fdata;
		$tdatameses_anho[".searchableFields"][] = "numero";
//	numero_meses
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "numero_meses";
	$fdata["GoodName"] = "numero_meses";
	$fdata["ownerTable"] = "public.meses_anho";
	$fdata["Label"] = GetFieldLabel("public_meses_anho","numero_meses");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "numero_meses";

		$fdata["sourceSingle"] = "numero_meses";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "numero_meses";

	
	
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


	$tdatameses_anho["numero_meses"] = $fdata;
		$tdatameses_anho[".searchableFields"][] = "numero_meses";


$tables_data["public.meses_anho"]=&$tdatameses_anho;
$field_labels["public_meses_anho"] = &$fieldLabelsmeses_anho;
$fieldToolTips["public_meses_anho"] = &$fieldToolTipsmeses_anho;
$placeHolders["public_meses_anho"] = &$placeHoldersmeses_anho;
$page_titles["public_meses_anho"] = &$pageTitlesmeses_anho;


changeTextControlsToDate( "public.meses_anho" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.meses_anho"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.meses_anho"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_meses_anho()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "mes_cod,  	mes_letras,  	cod,  	numero,  	numero_meses";
$proto0["m_strFrom"] = "FROM \"public\".meses_anho";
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
	"m_strName" => "mes_cod",
	"m_strTable" => "public.meses_anho",
	"m_srcTableName" => "public.meses_anho"
));

$proto6["m_sql"] = "mes_cod";
$proto6["m_srcTableName"] = "public.meses_anho";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "mes_letras",
	"m_strTable" => "public.meses_anho",
	"m_srcTableName" => "public.meses_anho"
));

$proto8["m_sql"] = "mes_letras";
$proto8["m_srcTableName"] = "public.meses_anho";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "cod",
	"m_strTable" => "public.meses_anho",
	"m_srcTableName" => "public.meses_anho"
));

$proto10["m_sql"] = "cod";
$proto10["m_srcTableName"] = "public.meses_anho";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "numero",
	"m_strTable" => "public.meses_anho",
	"m_srcTableName" => "public.meses_anho"
));

$proto12["m_sql"] = "numero";
$proto12["m_srcTableName"] = "public.meses_anho";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "numero_meses",
	"m_strTable" => "public.meses_anho",
	"m_srcTableName" => "public.meses_anho"
));

$proto14["m_sql"] = "numero_meses";
$proto14["m_srcTableName"] = "public.meses_anho";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto16=array();
$proto16["m_link"] = "SQLL_MAIN";
			$proto17=array();
$proto17["m_strName"] = "public.meses_anho";
$proto17["m_srcTableName"] = "public.meses_anho";
$proto17["m_columns"] = array();
$proto17["m_columns"][] = "mes_cod";
$proto17["m_columns"][] = "mes_letras";
$proto17["m_columns"][] = "cod";
$proto17["m_columns"][] = "numero";
$proto17["m_columns"][] = "numero_meses";
$obj = new SQLTable($proto17);

$proto16["m_table"] = $obj;
$proto16["m_sql"] = "\"public\".meses_anho";
$proto16["m_alias"] = "";
$proto16["m_srcTableName"] = "public.meses_anho";
$proto18=array();
$proto18["m_sql"] = "";
$proto18["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto18["m_column"]=$obj;
$proto18["m_contained"] = array();
$proto18["m_strCase"] = "";
$proto18["m_havingmode"] = false;
$proto18["m_inBrackets"] = false;
$proto18["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto18);

$proto16["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto16);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.meses_anho";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_meses_anho = createSqlQuery_meses_anho();


	
		;

					

$tdatameses_anho[".sqlquery"] = $queryData_meses_anho;



$tdatameses_anho[".hasEvents"] = false;

?>