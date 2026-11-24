<?php
$tdataobservaciones_asistencia = array();
$tdataobservaciones_asistencia[".searchableFields"] = array();
$tdataobservaciones_asistencia[".ShortName"] = "observaciones_asistencia";
$tdataobservaciones_asistencia[".OwnerID"] = "";
$tdataobservaciones_asistencia[".OriginalTable"] = "public.observaciones_asistencia";


$tdataobservaciones_asistencia[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataobservaciones_asistencia[".originalPagesByType"] = $tdataobservaciones_asistencia[".pagesByType"];
$tdataobservaciones_asistencia[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataobservaciones_asistencia[".originalPages"] = $tdataobservaciones_asistencia[".pages"];
$tdataobservaciones_asistencia[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataobservaciones_asistencia[".originalDefaultPages"] = $tdataobservaciones_asistencia[".defaultPages"];

//	field labels
$fieldLabelsobservaciones_asistencia = array();
$fieldToolTipsobservaciones_asistencia = array();
$pageTitlesobservaciones_asistencia = array();
$placeHoldersobservaciones_asistencia = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsobservaciones_asistencia["Spanish"] = array();
	$fieldToolTipsobservaciones_asistencia["Spanish"] = array();
	$placeHoldersobservaciones_asistencia["Spanish"] = array();
	$pageTitlesobservaciones_asistencia["Spanish"] = array();
	$fieldLabelsobservaciones_asistencia["Spanish"]["obs_cod"] = "Obs Cod";
	$fieldToolTipsobservaciones_asistencia["Spanish"]["obs_cod"] = "";
	$placeHoldersobservaciones_asistencia["Spanish"]["obs_cod"] = "";
	$fieldLabelsobservaciones_asistencia["Spanish"]["obs_cod_personal"] = "Funcionario";
	$fieldToolTipsobservaciones_asistencia["Spanish"]["obs_cod_personal"] = "";
	$placeHoldersobservaciones_asistencia["Spanish"]["obs_cod_personal"] = "";
	$fieldLabelsobservaciones_asistencia["Spanish"]["obs_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsobservaciones_asistencia["Spanish"]["obs_fecha_desde"] = "";
	$placeHoldersobservaciones_asistencia["Spanish"]["obs_fecha_desde"] = "";
	$fieldLabelsobservaciones_asistencia["Spanish"]["obs_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsobservaciones_asistencia["Spanish"]["obs_fecha_hasta"] = "";
	$placeHoldersobservaciones_asistencia["Spanish"]["obs_fecha_hasta"] = "";
	$fieldLabelsobservaciones_asistencia["Spanish"]["obs_descripcion"] = "Descripcion";
	$fieldToolTipsobservaciones_asistencia["Spanish"]["obs_descripcion"] = "";
	$placeHoldersobservaciones_asistencia["Spanish"]["obs_descripcion"] = "";
	$fieldLabelsobservaciones_asistencia["Spanish"]["obs_inicio"] = "Obs Inicio";
	$fieldToolTipsobservaciones_asistencia["Spanish"]["obs_inicio"] = "";
	$placeHoldersobservaciones_asistencia["Spanish"]["obs_inicio"] = "";
	$fieldLabelsobservaciones_asistencia["Spanish"]["obs_fin"] = "Obs Fin";
	$fieldToolTipsobservaciones_asistencia["Spanish"]["obs_fin"] = "";
	$placeHoldersobservaciones_asistencia["Spanish"]["obs_fin"] = "";
	if (count($fieldToolTipsobservaciones_asistencia["Spanish"]))
		$tdataobservaciones_asistencia[".isUseToolTips"] = true;
}


	$tdataobservaciones_asistencia[".NCSearch"] = true;



$tdataobservaciones_asistencia[".shortTableName"] = "observaciones_asistencia";
$tdataobservaciones_asistencia[".nSecOptions"] = 0;

$tdataobservaciones_asistencia[".mainTableOwnerID"] = "";
$tdataobservaciones_asistencia[".entityType"] = 0;
$tdataobservaciones_asistencia[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataobservaciones_asistencia[".strOriginalTableName"] = "public.observaciones_asistencia";

	



$tdataobservaciones_asistencia[".showAddInPopup"] = false;

$tdataobservaciones_asistencia[".showEditInPopup"] = false;

$tdataobservaciones_asistencia[".showViewInPopup"] = false;

$tdataobservaciones_asistencia[".listAjax"] = false;
//	temporary
//$tdataobservaciones_asistencia[".listAjax"] = false;

	$tdataobservaciones_asistencia[".audit"] = true;

	$tdataobservaciones_asistencia[".locking"] = false;


$pages = $tdataobservaciones_asistencia[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataobservaciones_asistencia[".edit"] = true;
	$tdataobservaciones_asistencia[".afterEditAction"] = 1;
	$tdataobservaciones_asistencia[".closePopupAfterEdit"] = 1;
	$tdataobservaciones_asistencia[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataobservaciones_asistencia[".add"] = true;
$tdataobservaciones_asistencia[".afterAddAction"] = 1;
$tdataobservaciones_asistencia[".closePopupAfterAdd"] = 1;
$tdataobservaciones_asistencia[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataobservaciones_asistencia[".list"] = true;
}



$tdataobservaciones_asistencia[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataobservaciones_asistencia[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataobservaciones_asistencia[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataobservaciones_asistencia[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataobservaciones_asistencia[".printFriendly"] = true;
}



$tdataobservaciones_asistencia[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataobservaciones_asistencia[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataobservaciones_asistencia[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataobservaciones_asistencia[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdataobservaciones_asistencia[".ajaxCodeSnippetAdded"] = false;

$tdataobservaciones_asistencia[".buttonsAdded"] = false;

$tdataobservaciones_asistencia[".addPageEvents"] = false;

// use timepicker for search panel
$tdataobservaciones_asistencia[".isUseTimeForSearch"] = false;


$tdataobservaciones_asistencia[".badgeColor"] = "6B8E23";


$tdataobservaciones_asistencia[".allSearchFields"] = array();
$tdataobservaciones_asistencia[".filterFields"] = array();
$tdataobservaciones_asistencia[".requiredSearchFields"] = array();

$tdataobservaciones_asistencia[".googleLikeFields"] = array();
$tdataobservaciones_asistencia[".googleLikeFields"][] = "obs_cod";
$tdataobservaciones_asistencia[".googleLikeFields"][] = "obs_cod_personal";
$tdataobservaciones_asistencia[".googleLikeFields"][] = "obs_fecha_desde";
$tdataobservaciones_asistencia[".googleLikeFields"][] = "obs_fecha_hasta";
$tdataobservaciones_asistencia[".googleLikeFields"][] = "obs_descripcion";
$tdataobservaciones_asistencia[".googleLikeFields"][] = "obs_inicio";
$tdataobservaciones_asistencia[".googleLikeFields"][] = "obs_fin";



$tdataobservaciones_asistencia[".tableType"] = "list";

$tdataobservaciones_asistencia[".printerPageOrientation"] = 0;
$tdataobservaciones_asistencia[".nPrinterPageScale"] = 100;

$tdataobservaciones_asistencia[".nPrinterSplitRecords"] = 40;

$tdataobservaciones_asistencia[".geocodingEnabled"] = false;










$tdataobservaciones_asistencia[".pageSize"] = 20;

$tdataobservaciones_asistencia[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataobservaciones_asistencia[".strOrderBy"] = $tstrOrderBy;

$tdataobservaciones_asistencia[".orderindexes"] = array();


$tdataobservaciones_asistencia[".sqlHead"] = "SELECT obs_cod,  	obs_cod_personal,  	obs_fecha_desde,  	obs_fecha_hasta,  	obs_descripcion,  	obs_inicio,  	obs_fin";
$tdataobservaciones_asistencia[".sqlFrom"] = "FROM \"public\".observaciones_asistencia";
$tdataobservaciones_asistencia[".sqlWhereExpr"] = "";
$tdataobservaciones_asistencia[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataobservaciones_asistencia[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataobservaciones_asistencia[".arrGroupsPerPage"] = $arrGPP;

$tdataobservaciones_asistencia[".highlightSearchResults"] = true;

$tableKeysobservaciones_asistencia = array();
$tableKeysobservaciones_asistencia[] = "obs_cod";
$tdataobservaciones_asistencia[".Keys"] = $tableKeysobservaciones_asistencia;


$tdataobservaciones_asistencia[".hideMobileList"] = array();




//	obs_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "obs_cod";
	$fdata["GoodName"] = "obs_cod";
	$fdata["ownerTable"] = "public.observaciones_asistencia";
	$fdata["Label"] = GetFieldLabel("public_observaciones_asistencia","obs_cod");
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


	$tdataobservaciones_asistencia["obs_cod"] = $fdata;
		$tdataobservaciones_asistencia[".searchableFields"][] = "obs_cod";
//	obs_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "obs_cod_personal";
	$fdata["GoodName"] = "obs_cod_personal";
	$fdata["ownerTable"] = "public.observaciones_asistencia";
	$fdata["Label"] = GetFieldLabel("public_observaciones_asistencia","obs_cod_personal");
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


	$tdataobservaciones_asistencia["obs_cod_personal"] = $fdata;
		$tdataobservaciones_asistencia[".searchableFields"][] = "obs_cod_personal";
//	obs_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "obs_fecha_desde";
	$fdata["GoodName"] = "obs_fecha_desde";
	$fdata["ownerTable"] = "public.observaciones_asistencia";
	$fdata["Label"] = GetFieldLabel("public_observaciones_asistencia","obs_fecha_desde");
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


	$tdataobservaciones_asistencia["obs_fecha_desde"] = $fdata;
		$tdataobservaciones_asistencia[".searchableFields"][] = "obs_fecha_desde";
//	obs_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "obs_fecha_hasta";
	$fdata["GoodName"] = "obs_fecha_hasta";
	$fdata["ownerTable"] = "public.observaciones_asistencia";
	$fdata["Label"] = GetFieldLabel("public_observaciones_asistencia","obs_fecha_hasta");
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


	$tdataobservaciones_asistencia["obs_fecha_hasta"] = $fdata;
		$tdataobservaciones_asistencia[".searchableFields"][] = "obs_fecha_hasta";
//	obs_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "obs_descripcion";
	$fdata["GoodName"] = "obs_descripcion";
	$fdata["ownerTable"] = "public.observaciones_asistencia";
	$fdata["Label"] = GetFieldLabel("public_observaciones_asistencia","obs_descripcion");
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


	$tdataobservaciones_asistencia["obs_descripcion"] = $fdata;
		$tdataobservaciones_asistencia[".searchableFields"][] = "obs_descripcion";
//	obs_inicio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "obs_inicio";
	$fdata["GoodName"] = "obs_inicio";
	$fdata["ownerTable"] = "public.observaciones_asistencia";
	$fdata["Label"] = GetFieldLabel("public_observaciones_asistencia","obs_inicio");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "obs_inicio";

		$fdata["sourceSingle"] = "obs_inicio";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_inicio";

	
	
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


	$tdataobservaciones_asistencia["obs_inicio"] = $fdata;
		$tdataobservaciones_asistencia[".searchableFields"][] = "obs_inicio";
//	obs_fin
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "obs_fin";
	$fdata["GoodName"] = "obs_fin";
	$fdata["ownerTable"] = "public.observaciones_asistencia";
	$fdata["Label"] = GetFieldLabel("public_observaciones_asistencia","obs_fin");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "obs_fin";

		$fdata["sourceSingle"] = "obs_fin";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obs_fin";

	
	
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


	$tdataobservaciones_asistencia["obs_fin"] = $fdata;
		$tdataobservaciones_asistencia[".searchableFields"][] = "obs_fin";


$tables_data["public.observaciones_asistencia"]=&$tdataobservaciones_asistencia;
$field_labels["public_observaciones_asistencia"] = &$fieldLabelsobservaciones_asistencia;
$fieldToolTips["public_observaciones_asistencia"] = &$fieldToolTipsobservaciones_asistencia;
$placeHolders["public_observaciones_asistencia"] = &$placeHoldersobservaciones_asistencia;
$page_titles["public_observaciones_asistencia"] = &$pageTitlesobservaciones_asistencia;


changeTextControlsToDate( "public.observaciones_asistencia" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.observaciones_asistencia"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.observaciones_asistencia"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.observaciones_asistencia"][0] = $masterParams;
				$masterTablesData["public.observaciones_asistencia"][0]["masterKeys"] = array();
	$masterTablesData["public.observaciones_asistencia"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.observaciones_asistencia"][0]["detailKeys"] = array();
	$masterTablesData["public.observaciones_asistencia"][0]["detailKeys"][]="obs_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_observaciones_asistencia()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "obs_cod,  	obs_cod_personal,  	obs_fecha_desde,  	obs_fecha_hasta,  	obs_descripcion,  	obs_inicio,  	obs_fin";
$proto0["m_strFrom"] = "FROM \"public\".observaciones_asistencia";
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
	"m_strTable" => "public.observaciones_asistencia",
	"m_srcTableName" => "public.observaciones_asistencia"
));

$proto6["m_sql"] = "obs_cod";
$proto6["m_srcTableName"] = "public.observaciones_asistencia";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_cod_personal",
	"m_strTable" => "public.observaciones_asistencia",
	"m_srcTableName" => "public.observaciones_asistencia"
));

$proto8["m_sql"] = "obs_cod_personal";
$proto8["m_srcTableName"] = "public.observaciones_asistencia";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_fecha_desde",
	"m_strTable" => "public.observaciones_asistencia",
	"m_srcTableName" => "public.observaciones_asistencia"
));

$proto10["m_sql"] = "obs_fecha_desde";
$proto10["m_srcTableName"] = "public.observaciones_asistencia";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_fecha_hasta",
	"m_strTable" => "public.observaciones_asistencia",
	"m_srcTableName" => "public.observaciones_asistencia"
));

$proto12["m_sql"] = "obs_fecha_hasta";
$proto12["m_srcTableName"] = "public.observaciones_asistencia";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_descripcion",
	"m_strTable" => "public.observaciones_asistencia",
	"m_srcTableName" => "public.observaciones_asistencia"
));

$proto14["m_sql"] = "obs_descripcion";
$proto14["m_srcTableName"] = "public.observaciones_asistencia";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_inicio",
	"m_strTable" => "public.observaciones_asistencia",
	"m_srcTableName" => "public.observaciones_asistencia"
));

$proto16["m_sql"] = "obs_inicio";
$proto16["m_srcTableName"] = "public.observaciones_asistencia";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "obs_fin",
	"m_strTable" => "public.observaciones_asistencia",
	"m_srcTableName" => "public.observaciones_asistencia"
));

$proto18["m_sql"] = "obs_fin";
$proto18["m_srcTableName"] = "public.observaciones_asistencia";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto20=array();
$proto20["m_link"] = "SQLL_MAIN";
			$proto21=array();
$proto21["m_strName"] = "public.observaciones_asistencia";
$proto21["m_srcTableName"] = "public.observaciones_asistencia";
$proto21["m_columns"] = array();
$proto21["m_columns"][] = "obs_cod";
$proto21["m_columns"][] = "obs_cod_personal";
$proto21["m_columns"][] = "obs_fecha_desde";
$proto21["m_columns"][] = "obs_fecha_hasta";
$proto21["m_columns"][] = "obs_descripcion";
$proto21["m_columns"][] = "obs_inicio";
$proto21["m_columns"][] = "obs_fin";
$obj = new SQLTable($proto21);

$proto20["m_table"] = $obj;
$proto20["m_sql"] = "\"public\".observaciones_asistencia";
$proto20["m_alias"] = "";
$proto20["m_srcTableName"] = "public.observaciones_asistencia";
$proto22=array();
$proto22["m_sql"] = "";
$proto22["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto22["m_column"]=$obj;
$proto22["m_contained"] = array();
$proto22["m_strCase"] = "";
$proto22["m_havingmode"] = false;
$proto22["m_inBrackets"] = false;
$proto22["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto22);

$proto20["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto20);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.observaciones_asistencia";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_observaciones_asistencia = createSqlQuery_observaciones_asistencia();


	
		;

							

$tdataobservaciones_asistencia[".sqlquery"] = $queryData_observaciones_asistencia;



$tdataobservaciones_asistencia[".hasEvents"] = false;

?>