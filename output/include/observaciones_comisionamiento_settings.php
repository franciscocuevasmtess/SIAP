<?php
$tdataobservaciones_comisionamiento = array();
$tdataobservaciones_comisionamiento[".searchableFields"] = array();
$tdataobservaciones_comisionamiento[".ShortName"] = "observaciones_comisionamiento";
$tdataobservaciones_comisionamiento[".OwnerID"] = "";
$tdataobservaciones_comisionamiento[".OriginalTable"] = "public.observaciones_comisionamiento";


$tdataobservaciones_comisionamiento[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataobservaciones_comisionamiento[".originalPagesByType"] = $tdataobservaciones_comisionamiento[".pagesByType"];
$tdataobservaciones_comisionamiento[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataobservaciones_comisionamiento[".originalPages"] = $tdataobservaciones_comisionamiento[".pages"];
$tdataobservaciones_comisionamiento[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataobservaciones_comisionamiento[".originalDefaultPages"] = $tdataobservaciones_comisionamiento[".defaultPages"];

//	field labels
$fieldLabelsobservaciones_comisionamiento = array();
$fieldToolTipsobservaciones_comisionamiento = array();
$pageTitlesobservaciones_comisionamiento = array();
$placeHoldersobservaciones_comisionamiento = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsobservaciones_comisionamiento["Spanish"] = array();
	$fieldToolTipsobservaciones_comisionamiento["Spanish"] = array();
	$placeHoldersobservaciones_comisionamiento["Spanish"] = array();
	$pageTitlesobservaciones_comisionamiento["Spanish"] = array();
	$fieldLabelsobservaciones_comisionamiento["Spanish"]["obs_cod"] = "Obs Cod";
	$fieldToolTipsobservaciones_comisionamiento["Spanish"]["obs_cod"] = "";
	$placeHoldersobservaciones_comisionamiento["Spanish"]["obs_cod"] = "";
	$fieldLabelsobservaciones_comisionamiento["Spanish"]["obs_descripcion"] = "Descripcion";
	$fieldToolTipsobservaciones_comisionamiento["Spanish"]["obs_descripcion"] = "";
	$placeHoldersobservaciones_comisionamiento["Spanish"]["obs_descripcion"] = "";
	$fieldLabelsobservaciones_comisionamiento["Spanish"]["obs_funcionario"] = "Funcionario";
	$fieldToolTipsobservaciones_comisionamiento["Spanish"]["obs_funcionario"] = "";
	$placeHoldersobservaciones_comisionamiento["Spanish"]["obs_funcionario"] = "";
	$fieldLabelsobservaciones_comisionamiento["Spanish"]["obs_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsobservaciones_comisionamiento["Spanish"]["obs_fecha_desde"] = "";
	$placeHoldersobservaciones_comisionamiento["Spanish"]["obs_fecha_desde"] = "";
	$fieldLabelsobservaciones_comisionamiento["Spanish"]["obs_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsobservaciones_comisionamiento["Spanish"]["obs_fecha_hasta"] = "";
	$placeHoldersobservaciones_comisionamiento["Spanish"]["obs_fecha_hasta"] = "";
	if (count($fieldToolTipsobservaciones_comisionamiento["Spanish"]))
		$tdataobservaciones_comisionamiento[".isUseToolTips"] = true;
}


	$tdataobservaciones_comisionamiento[".NCSearch"] = true;



$tdataobservaciones_comisionamiento[".shortTableName"] = "observaciones_comisionamiento";
$tdataobservaciones_comisionamiento[".nSecOptions"] = 0;

$tdataobservaciones_comisionamiento[".mainTableOwnerID"] = "";
$tdataobservaciones_comisionamiento[".entityType"] = 0;
$tdataobservaciones_comisionamiento[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataobservaciones_comisionamiento[".strOriginalTableName"] = "public.observaciones_comisionamiento";

	



$tdataobservaciones_comisionamiento[".showAddInPopup"] = false;

$tdataobservaciones_comisionamiento[".showEditInPopup"] = false;

$tdataobservaciones_comisionamiento[".showViewInPopup"] = false;

$tdataobservaciones_comisionamiento[".listAjax"] = false;
//	temporary
//$tdataobservaciones_comisionamiento[".listAjax"] = false;

	$tdataobservaciones_comisionamiento[".audit"] = true;

	$tdataobservaciones_comisionamiento[".locking"] = false;


$pages = $tdataobservaciones_comisionamiento[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataobservaciones_comisionamiento[".edit"] = true;
	$tdataobservaciones_comisionamiento[".afterEditAction"] = 0;
	$tdataobservaciones_comisionamiento[".closePopupAfterEdit"] = 1;
	$tdataobservaciones_comisionamiento[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdataobservaciones_comisionamiento[".add"] = true;
$tdataobservaciones_comisionamiento[".afterAddAction"] = 0;
$tdataobservaciones_comisionamiento[".closePopupAfterAdd"] = 1;
$tdataobservaciones_comisionamiento[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdataobservaciones_comisionamiento[".list"] = true;
}



$tdataobservaciones_comisionamiento[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataobservaciones_comisionamiento[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataobservaciones_comisionamiento[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataobservaciones_comisionamiento[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataobservaciones_comisionamiento[".printFriendly"] = true;
}



$tdataobservaciones_comisionamiento[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataobservaciones_comisionamiento[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataobservaciones_comisionamiento[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataobservaciones_comisionamiento[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataobservaciones_comisionamiento[".ajaxCodeSnippetAdded"] = false;

$tdataobservaciones_comisionamiento[".buttonsAdded"] = false;

$tdataobservaciones_comisionamiento[".addPageEvents"] = true;

// use timepicker for search panel
$tdataobservaciones_comisionamiento[".isUseTimeForSearch"] = false;


$tdataobservaciones_comisionamiento[".badgeColor"] = "9ACD32";


$tdataobservaciones_comisionamiento[".allSearchFields"] = array();
$tdataobservaciones_comisionamiento[".filterFields"] = array();
$tdataobservaciones_comisionamiento[".requiredSearchFields"] = array();

$tdataobservaciones_comisionamiento[".googleLikeFields"] = array();
$tdataobservaciones_comisionamiento[".googleLikeFields"][] = "obs_cod";
$tdataobservaciones_comisionamiento[".googleLikeFields"][] = "obs_descripcion";
$tdataobservaciones_comisionamiento[".googleLikeFields"][] = "obs_funcionario";
$tdataobservaciones_comisionamiento[".googleLikeFields"][] = "obs_fecha_desde";
$tdataobservaciones_comisionamiento[".googleLikeFields"][] = "obs_fecha_hasta";



$tdataobservaciones_comisionamiento[".tableType"] = "list";

$tdataobservaciones_comisionamiento[".printerPageOrientation"] = 0;
$tdataobservaciones_comisionamiento[".nPrinterPageScale"] = 100;

$tdataobservaciones_comisionamiento[".nPrinterSplitRecords"] = 40;

$tdataobservaciones_comisionamiento[".geocodingEnabled"] = false;










$tdataobservaciones_comisionamiento[".pageSize"] = 20;

$tdataobservaciones_comisionamiento[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataobservaciones_comisionamiento[".strOrderBy"] = $tstrOrderBy;

$tdataobservaciones_comisionamiento[".orderindexes"] = array();


$tdataobservaciones_comisionamiento[".sqlHead"] = "SELECT obs_cod,  	obs_descripcion,  	obs_funcionario,  	obs_fecha_desde,  	obs_fecha_hasta";
$tdataobservaciones_comisionamiento[".sqlFrom"] = "FROM \"public\".observaciones_comisionamiento";
$tdataobservaciones_comisionamiento[".sqlWhereExpr"] = "";
$tdataobservaciones_comisionamiento[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataobservaciones_comisionamiento[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataobservaciones_comisionamiento[".arrGroupsPerPage"] = $arrGPP;

$tdataobservaciones_comisionamiento[".highlightSearchResults"] = true;

$tableKeysobservaciones_comisionamiento = array();
$tableKeysobservaciones_comisionamiento[] = "obs_cod";
$tdataobservaciones_comisionamiento[".Keys"] = $tableKeysobservaciones_comisionamiento;


$tdataobservaciones_comisionamiento[".hideMobileList"] = array();




//	obs_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "obs_cod";
	$fdata["GoodName"] = "obs_cod";
	$fdata["ownerTable"] = "public.observaciones_comisionamiento";
	$fdata["Label"] = GetFieldLabel("public_observaciones_comisionamiento","obs_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "obs_cod";

		$fdata["sourceSingle"] = "obs_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_cod";

	
	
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


	$tdataobservaciones_comisionamiento["obs_cod"] = $fdata;
		$tdataobservaciones_comisionamiento[".searchableFields"][] = "obs_cod";
//	obs_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "obs_descripcion";
	$fdata["GoodName"] = "obs_descripcion";
	$fdata["ownerTable"] = "public.observaciones_comisionamiento";
	$fdata["Label"] = GetFieldLabel("public_observaciones_comisionamiento","obs_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "obs_descripcion";

		$fdata["sourceSingle"] = "obs_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_descripcion";

	
	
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


	$tdataobservaciones_comisionamiento["obs_descripcion"] = $fdata;
		$tdataobservaciones_comisionamiento[".searchableFields"][] = "obs_descripcion";
//	obs_funcionario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "obs_funcionario";
	$fdata["GoodName"] = "obs_funcionario";
	$fdata["ownerTable"] = "public.observaciones_comisionamiento";
	$fdata["Label"] = GetFieldLabel("public_observaciones_comisionamiento","obs_funcionario");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "obs_funcionario";

		$fdata["sourceSingle"] = "obs_funcionario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_funcionario";

	
	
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
	$edata["LookupTable"] = "personales_lista";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "full_details";

	

	
	$edata["LookupOrderBy"] = "per_cod";

	
	
	
	

	
	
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


	$tdataobservaciones_comisionamiento["obs_funcionario"] = $fdata;
		$tdataobservaciones_comisionamiento[".searchableFields"][] = "obs_funcionario";
//	obs_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "obs_fecha_desde";
	$fdata["GoodName"] = "obs_fecha_desde";
	$fdata["ownerTable"] = "public.observaciones_comisionamiento";
	$fdata["Label"] = GetFieldLabel("public_observaciones_comisionamiento","obs_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "obs_fecha_desde";

		$fdata["sourceSingle"] = "obs_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_fecha_desde";

	
	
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


	$tdataobservaciones_comisionamiento["obs_fecha_desde"] = $fdata;
		$tdataobservaciones_comisionamiento[".searchableFields"][] = "obs_fecha_desde";
//	obs_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "obs_fecha_hasta";
	$fdata["GoodName"] = "obs_fecha_hasta";
	$fdata["ownerTable"] = "public.observaciones_comisionamiento";
	$fdata["Label"] = GetFieldLabel("public_observaciones_comisionamiento","obs_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "obs_fecha_hasta";

		$fdata["sourceSingle"] = "obs_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_fecha_hasta";

	
	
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


	$tdataobservaciones_comisionamiento["obs_fecha_hasta"] = $fdata;
		$tdataobservaciones_comisionamiento[".searchableFields"][] = "obs_fecha_hasta";


$tables_data["public.observaciones_comisionamiento"]=&$tdataobservaciones_comisionamiento;
$field_labels["public_observaciones_comisionamiento"] = &$fieldLabelsobservaciones_comisionamiento;
$fieldToolTips["public_observaciones_comisionamiento"] = &$fieldToolTipsobservaciones_comisionamiento;
$placeHolders["public_observaciones_comisionamiento"] = &$placeHoldersobservaciones_comisionamiento;
$page_titles["public_observaciones_comisionamiento"] = &$pageTitlesobservaciones_comisionamiento;


changeTextControlsToDate( "public.observaciones_comisionamiento" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.observaciones_comisionamiento"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.observaciones_comisionamiento"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_observaciones_comisionamiento()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "obs_cod,  	obs_descripcion,  	obs_funcionario,  	obs_fecha_desde,  	obs_fecha_hasta";
$proto0["m_strFrom"] = "FROM \"public\".observaciones_comisionamiento";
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
	"m_strName" => "obs_cod",
	"m_strTable" => "public.observaciones_comisionamiento",
	"m_srcTableName" => "public.observaciones_comisionamiento"
));

$proto6["m_sql"] = "obs_cod";
$proto6["m_srcTableName"] = "public.observaciones_comisionamiento";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_descripcion",
	"m_strTable" => "public.observaciones_comisionamiento",
	"m_srcTableName" => "public.observaciones_comisionamiento"
));

$proto8["m_sql"] = "obs_descripcion";
$proto8["m_srcTableName"] = "public.observaciones_comisionamiento";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_funcionario",
	"m_strTable" => "public.observaciones_comisionamiento",
	"m_srcTableName" => "public.observaciones_comisionamiento"
));

$proto10["m_sql"] = "obs_funcionario";
$proto10["m_srcTableName"] = "public.observaciones_comisionamiento";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_fecha_desde",
	"m_strTable" => "public.observaciones_comisionamiento",
	"m_srcTableName" => "public.observaciones_comisionamiento"
));

$proto12["m_sql"] = "obs_fecha_desde";
$proto12["m_srcTableName"] = "public.observaciones_comisionamiento";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_fecha_hasta",
	"m_strTable" => "public.observaciones_comisionamiento",
	"m_srcTableName" => "public.observaciones_comisionamiento"
));

$proto14["m_sql"] = "obs_fecha_hasta";
$proto14["m_srcTableName"] = "public.observaciones_comisionamiento";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto16=array();
$proto16["m_link"] = "SQLL_MAIN";
			$proto17=array();
$proto17["m_strName"] = "public.observaciones_comisionamiento";
$proto17["m_srcTableName"] = "public.observaciones_comisionamiento";
$proto17["m_columns"] = array();
$proto17["m_columns"][] = "obs_cod";
$proto17["m_columns"][] = "obs_descripcion";
$proto17["m_columns"][] = "obs_funcionario";
$proto17["m_columns"][] = "obs_fecha_desde";
$proto17["m_columns"][] = "obs_fecha_hasta";
$obj = new SQLTable($proto17);

$proto16["m_table"] = $obj;
$proto16["m_sql"] = "\"public\".observaciones_comisionamiento";
$proto16["m_alias"] = "";
$proto16["m_srcTableName"] = "public.observaciones_comisionamiento";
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
$proto0["m_srcTableName"]="public.observaciones_comisionamiento";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_observaciones_comisionamiento = createSqlQuery_observaciones_comisionamiento();


	
		;

					

$tdataobservaciones_comisionamiento[".sqlquery"] = $queryData_observaciones_comisionamiento;



include_once(getabspath("include/observaciones_comisionamiento_events.php"));
$tdataobservaciones_comisionamiento[".hasEvents"] = true;

?>