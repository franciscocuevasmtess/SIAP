<?php
$tdataobservaciones = array();
$tdataobservaciones[".searchableFields"] = array();
$tdataobservaciones[".ShortName"] = "observaciones";
$tdataobservaciones[".OwnerID"] = "";
$tdataobservaciones[".OriginalTable"] = "public.observaciones";


$tdataobservaciones[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataobservaciones[".originalPagesByType"] = $tdataobservaciones[".pagesByType"];
$tdataobservaciones[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataobservaciones[".originalPages"] = $tdataobservaciones[".pages"];
$tdataobservaciones[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataobservaciones[".originalDefaultPages"] = $tdataobservaciones[".defaultPages"];

//	field labels
$fieldLabelsobservaciones = array();
$fieldToolTipsobservaciones = array();
$pageTitlesobservaciones = array();
$placeHoldersobservaciones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsobservaciones["Spanish"] = array();
	$fieldToolTipsobservaciones["Spanish"] = array();
	$placeHoldersobservaciones["Spanish"] = array();
	$pageTitlesobservaciones["Spanish"] = array();
	$fieldLabelsobservaciones["Spanish"]["obs_cod"] = "Obs Cod";
	$fieldToolTipsobservaciones["Spanish"]["obs_cod"] = "";
	$placeHoldersobservaciones["Spanish"]["obs_cod"] = "";
	$fieldLabelsobservaciones["Spanish"]["obs_cod_personal"] = "Funcionarios";
	$fieldToolTipsobservaciones["Spanish"]["obs_cod_personal"] = "";
	$placeHoldersobservaciones["Spanish"]["obs_cod_personal"] = "";
	$fieldLabelsobservaciones["Spanish"]["obs_anho"] = "Año";
	$fieldToolTipsobservaciones["Spanish"]["obs_anho"] = "";
	$placeHoldersobservaciones["Spanish"]["obs_anho"] = "";
	$fieldLabelsobservaciones["Spanish"]["obs_mes"] = "Mes";
	$fieldToolTipsobservaciones["Spanish"]["obs_mes"] = "";
	$placeHoldersobservaciones["Spanish"]["obs_mes"] = "";
	$fieldLabelsobservaciones["Spanish"]["obs_texto"] = "Texto";
	$fieldToolTipsobservaciones["Spanish"]["obs_texto"] = "";
	$placeHoldersobservaciones["Spanish"]["obs_texto"] = "";
	if (count($fieldToolTipsobservaciones["Spanish"]))
		$tdataobservaciones[".isUseToolTips"] = true;
}


	$tdataobservaciones[".NCSearch"] = true;



$tdataobservaciones[".shortTableName"] = "observaciones";
$tdataobservaciones[".nSecOptions"] = 0;

$tdataobservaciones[".mainTableOwnerID"] = "";
$tdataobservaciones[".entityType"] = 0;
$tdataobservaciones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataobservaciones[".strOriginalTableName"] = "public.observaciones";

	



$tdataobservaciones[".showAddInPopup"] = false;

$tdataobservaciones[".showEditInPopup"] = false;

$tdataobservaciones[".showViewInPopup"] = false;

$tdataobservaciones[".listAjax"] = false;
//	temporary
//$tdataobservaciones[".listAjax"] = false;

	$tdataobservaciones[".audit"] = true;

	$tdataobservaciones[".locking"] = false;


$pages = $tdataobservaciones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataobservaciones[".edit"] = true;
	$tdataobservaciones[".afterEditAction"] = 0;
	$tdataobservaciones[".closePopupAfterEdit"] = 1;
	$tdataobservaciones[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdataobservaciones[".add"] = true;
$tdataobservaciones[".afterAddAction"] = 0;
$tdataobservaciones[".closePopupAfterAdd"] = 1;
$tdataobservaciones[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdataobservaciones[".list"] = true;
}



$tdataobservaciones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataobservaciones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataobservaciones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataobservaciones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataobservaciones[".printFriendly"] = true;
}



$tdataobservaciones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataobservaciones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataobservaciones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataobservaciones[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataobservaciones[".ajaxCodeSnippetAdded"] = false;

$tdataobservaciones[".buttonsAdded"] = false;

$tdataobservaciones[".addPageEvents"] = true;

// use timepicker for search panel
$tdataobservaciones[".isUseTimeForSearch"] = false;


$tdataobservaciones[".badgeColor"] = "DC143C";


$tdataobservaciones[".allSearchFields"] = array();
$tdataobservaciones[".filterFields"] = array();
$tdataobservaciones[".requiredSearchFields"] = array();

$tdataobservaciones[".googleLikeFields"] = array();
$tdataobservaciones[".googleLikeFields"][] = "obs_cod";
$tdataobservaciones[".googleLikeFields"][] = "obs_cod_personal";
$tdataobservaciones[".googleLikeFields"][] = "obs_anho";
$tdataobservaciones[".googleLikeFields"][] = "obs_mes";
$tdataobservaciones[".googleLikeFields"][] = "obs_texto";



$tdataobservaciones[".tableType"] = "list";

$tdataobservaciones[".printerPageOrientation"] = 0;
$tdataobservaciones[".nPrinterPageScale"] = 100;

$tdataobservaciones[".nPrinterSplitRecords"] = 40;

$tdataobservaciones[".geocodingEnabled"] = false;










$tdataobservaciones[".pageSize"] = 20;

$tdataobservaciones[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataobservaciones[".strOrderBy"] = $tstrOrderBy;

$tdataobservaciones[".orderindexes"] = array();


$tdataobservaciones[".sqlHead"] = "SELECT obs_cod,  	obs_cod_personal,  	obs_anho,  	obs_mes,  	obs_texto";
$tdataobservaciones[".sqlFrom"] = "FROM \"public\".observaciones";
$tdataobservaciones[".sqlWhereExpr"] = "";
$tdataobservaciones[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataobservaciones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataobservaciones[".arrGroupsPerPage"] = $arrGPP;

$tdataobservaciones[".highlightSearchResults"] = true;

$tableKeysobservaciones = array();
$tableKeysobservaciones[] = "obs_cod";
$tdataobservaciones[".Keys"] = $tableKeysobservaciones;


$tdataobservaciones[".hideMobileList"] = array();




//	obs_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "obs_cod";
	$fdata["GoodName"] = "obs_cod";
	$fdata["ownerTable"] = "public.observaciones";
	$fdata["Label"] = GetFieldLabel("public_observaciones","obs_cod");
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


	$tdataobservaciones["obs_cod"] = $fdata;
		$tdataobservaciones[".searchableFields"][] = "obs_cod";
//	obs_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "obs_cod_personal";
	$fdata["GoodName"] = "obs_cod_personal";
	$fdata["ownerTable"] = "public.observaciones";
	$fdata["Label"] = GetFieldLabel("public_observaciones","obs_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "obs_cod_personal";

		$fdata["sourceSingle"] = "obs_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_cod_personal";

	
	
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


	$tdataobservaciones["obs_cod_personal"] = $fdata;
		$tdataobservaciones[".searchableFields"][] = "obs_cod_personal";
//	obs_anho
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "obs_anho";
	$fdata["GoodName"] = "obs_anho";
	$fdata["ownerTable"] = "public.observaciones";
	$fdata["Label"] = GetFieldLabel("public_observaciones","obs_anho");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "obs_anho";

		$fdata["sourceSingle"] = "obs_anho";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_anho";

	
	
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
	$edata["LookupTable"] = "public.anhos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "numero";

	

	
	$edata["LookupOrderBy"] = "numero";

	
	
	
	

	
	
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


	$tdataobservaciones["obs_anho"] = $fdata;
		$tdataobservaciones[".searchableFields"][] = "obs_anho";
//	obs_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "obs_mes";
	$fdata["GoodName"] = "obs_mes";
	$fdata["ownerTable"] = "public.observaciones";
	$fdata["Label"] = GetFieldLabel("public_observaciones","obs_mes");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "obs_mes";

		$fdata["sourceSingle"] = "obs_mes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_mes";

	
	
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
	$edata["LookupTable"] = "public.meses";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "mes_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "mes_letras";

	

	
	$edata["LookupOrderBy"] = "mes_cod";

	
	
	
	

	
	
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


	$tdataobservaciones["obs_mes"] = $fdata;
		$tdataobservaciones[".searchableFields"][] = "obs_mes";
//	obs_texto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "obs_texto";
	$fdata["GoodName"] = "obs_texto";
	$fdata["ownerTable"] = "public.observaciones";
	$fdata["Label"] = GetFieldLabel("public_observaciones","obs_texto");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "obs_texto";

		$fdata["sourceSingle"] = "obs_texto";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_texto";

	
	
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


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdataobservaciones["obs_texto"] = $fdata;
		$tdataobservaciones[".searchableFields"][] = "obs_texto";


$tables_data["public.observaciones"]=&$tdataobservaciones;
$field_labels["public_observaciones"] = &$fieldLabelsobservaciones;
$fieldToolTips["public_observaciones"] = &$fieldToolTipsobservaciones;
$placeHolders["public_observaciones"] = &$placeHoldersobservaciones;
$page_titles["public_observaciones"] = &$pageTitlesobservaciones;


changeTextControlsToDate( "public.observaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.observaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.observaciones"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_observaciones()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "obs_cod,  	obs_cod_personal,  	obs_anho,  	obs_mes,  	obs_texto";
$proto0["m_strFrom"] = "FROM \"public\".observaciones";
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
	"m_strTable" => "public.observaciones",
	"m_srcTableName" => "public.observaciones"
));

$proto6["m_sql"] = "obs_cod";
$proto6["m_srcTableName"] = "public.observaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_cod_personal",
	"m_strTable" => "public.observaciones",
	"m_srcTableName" => "public.observaciones"
));

$proto8["m_sql"] = "obs_cod_personal";
$proto8["m_srcTableName"] = "public.observaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_anho",
	"m_strTable" => "public.observaciones",
	"m_srcTableName" => "public.observaciones"
));

$proto10["m_sql"] = "obs_anho";
$proto10["m_srcTableName"] = "public.observaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_mes",
	"m_strTable" => "public.observaciones",
	"m_srcTableName" => "public.observaciones"
));

$proto12["m_sql"] = "obs_mes";
$proto12["m_srcTableName"] = "public.observaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_texto",
	"m_strTable" => "public.observaciones",
	"m_srcTableName" => "public.observaciones"
));

$proto14["m_sql"] = "obs_texto";
$proto14["m_srcTableName"] = "public.observaciones";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto16=array();
$proto16["m_link"] = "SQLL_MAIN";
			$proto17=array();
$proto17["m_strName"] = "public.observaciones";
$proto17["m_srcTableName"] = "public.observaciones";
$proto17["m_columns"] = array();
$proto17["m_columns"][] = "obs_cod";
$proto17["m_columns"][] = "obs_cod_personal";
$proto17["m_columns"][] = "obs_anho";
$proto17["m_columns"][] = "obs_mes";
$proto17["m_columns"][] = "obs_texto";
$obj = new SQLTable($proto17);

$proto16["m_table"] = $obj;
$proto16["m_sql"] = "\"public\".observaciones";
$proto16["m_alias"] = "";
$proto16["m_srcTableName"] = "public.observaciones";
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
$proto0["m_srcTableName"]="public.observaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_observaciones = createSqlQuery_observaciones();


	
		;

					

$tdataobservaciones[".sqlquery"] = $queryData_observaciones;



include_once(getabspath("include/observaciones_events.php"));
$tdataobservaciones[".hasEvents"] = true;

?>