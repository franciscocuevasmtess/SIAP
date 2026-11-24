<?php
$tdatacumplea_os = array();
$tdatacumplea_os[".searchableFields"] = array();
$tdatacumplea_os[".ShortName"] = "cumplea_os";
$tdatacumplea_os[".OwnerID"] = "";
$tdatacumplea_os[".OriginalTable"] = "public.personales";


$tdatacumplea_os[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatacumplea_os[".originalPagesByType"] = $tdatacumplea_os[".pagesByType"];
$tdatacumplea_os[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatacumplea_os[".originalPages"] = $tdatacumplea_os[".pages"];
$tdatacumplea_os[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatacumplea_os[".originalDefaultPages"] = $tdatacumplea_os[".defaultPages"];

//	field labels
$fieldLabelscumplea_os = array();
$fieldToolTipscumplea_os = array();
$pageTitlescumplea_os = array();
$placeHolderscumplea_os = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelscumplea_os["Spanish"] = array();
	$fieldToolTipscumplea_os["Spanish"] = array();
	$placeHolderscumplea_os["Spanish"] = array();
	$pageTitlescumplea_os["Spanish"] = array();
	$fieldLabelscumplea_os["Spanish"]["per_cod"] = "Cod";
	$fieldToolTipscumplea_os["Spanish"]["per_cod"] = "";
	$placeHolderscumplea_os["Spanish"]["per_cod"] = "";
	$fieldLabelscumplea_os["Spanish"]["per_nombre"] = "Nombre";
	$fieldToolTipscumplea_os["Spanish"]["per_nombre"] = "";
	$placeHolderscumplea_os["Spanish"]["per_nombre"] = "";
	$fieldLabelscumplea_os["Spanish"]["per_apellido"] = "Apellido";
	$fieldToolTipscumplea_os["Spanish"]["per_apellido"] = "";
	$placeHolderscumplea_os["Spanish"]["per_apellido"] = "";
	$fieldLabelscumplea_os["Spanish"]["per_nacimiento"] = "Nacimiento";
	$fieldToolTipscumplea_os["Spanish"]["per_nacimiento"] = "";
	$placeHolderscumplea_os["Spanish"]["per_nacimiento"] = "";
	$fieldLabelscumplea_os["Spanish"]["mes_letras"] = "Letras";
	$fieldToolTipscumplea_os["Spanish"]["mes_letras"] = "";
	$placeHolderscumplea_os["Spanish"]["mes_letras"] = "";
	$fieldLabelscumplea_os["Spanish"]["dependencias_dep_cod"] = "Dependencias";
	$fieldToolTipscumplea_os["Spanish"]["dependencias_dep_cod"] = "";
	$placeHolderscumplea_os["Spanish"]["dependencias_dep_cod"] = "";
	$fieldLabelscumplea_os["Spanish"]["dia"] = "Dia";
	$fieldToolTipscumplea_os["Spanish"]["dia"] = "";
	$placeHolderscumplea_os["Spanish"]["dia"] = "";
	$fieldLabelscumplea_os["Spanish"]["mes"] = "Mes";
	$fieldToolTipscumplea_os["Spanish"]["mes"] = "";
	$placeHolderscumplea_os["Spanish"]["mes"] = "";
	if (count($fieldToolTipscumplea_os["Spanish"]))
		$tdatacumplea_os[".isUseToolTips"] = true;
}


	$tdatacumplea_os[".NCSearch"] = true;



$tdatacumplea_os[".shortTableName"] = "cumplea_os";
$tdatacumplea_os[".nSecOptions"] = 0;

$tdatacumplea_os[".mainTableOwnerID"] = "";
$tdatacumplea_os[".entityType"] = 1;
$tdatacumplea_os[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatacumplea_os[".strOriginalTableName"] = "public.personales";

	



$tdatacumplea_os[".showAddInPopup"] = false;

$tdatacumplea_os[".showEditInPopup"] = false;

$tdatacumplea_os[".showViewInPopup"] = false;

$tdatacumplea_os[".listAjax"] = false;
//	temporary
//$tdatacumplea_os[".listAjax"] = false;

	$tdatacumplea_os[".audit"] = true;

	$tdatacumplea_os[".locking"] = false;


$pages = $tdatacumplea_os[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatacumplea_os[".edit"] = true;
	$tdatacumplea_os[".afterEditAction"] = 1;
	$tdatacumplea_os[".closePopupAfterEdit"] = 1;
	$tdatacumplea_os[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatacumplea_os[".add"] = true;
$tdatacumplea_os[".afterAddAction"] = 1;
$tdatacumplea_os[".closePopupAfterAdd"] = 1;
$tdatacumplea_os[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatacumplea_os[".list"] = true;
}



$tdatacumplea_os[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatacumplea_os[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatacumplea_os[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatacumplea_os[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatacumplea_os[".printFriendly"] = true;
}



$tdatacumplea_os[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatacumplea_os[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatacumplea_os[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatacumplea_os[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatacumplea_os[".ajaxCodeSnippetAdded"] = false;

$tdatacumplea_os[".buttonsAdded"] = false;

$tdatacumplea_os[".addPageEvents"] = false;

// use timepicker for search panel
$tdatacumplea_os[".isUseTimeForSearch"] = false;


$tdatacumplea_os[".badgeColor"] = "008B8B";


$tdatacumplea_os[".allSearchFields"] = array();
$tdatacumplea_os[".filterFields"] = array();
$tdatacumplea_os[".requiredSearchFields"] = array();

$tdatacumplea_os[".googleLikeFields"] = array();
$tdatacumplea_os[".googleLikeFields"][] = "per_cod";
$tdatacumplea_os[".googleLikeFields"][] = "per_nombre";
$tdatacumplea_os[".googleLikeFields"][] = "per_apellido";
$tdatacumplea_os[".googleLikeFields"][] = "per_nacimiento";
$tdatacumplea_os[".googleLikeFields"][] = "mes_letras";
$tdatacumplea_os[".googleLikeFields"][] = "dependencias_dep_cod";
$tdatacumplea_os[".googleLikeFields"][] = "dia";
$tdatacumplea_os[".googleLikeFields"][] = "mes";



$tdatacumplea_os[".tableType"] = "list";

$tdatacumplea_os[".printerPageOrientation"] = 0;
$tdatacumplea_os[".nPrinterPageScale"] = 100;

$tdatacumplea_os[".nPrinterSplitRecords"] = 40;

$tdatacumplea_os[".geocodingEnabled"] = false;










$tdatacumplea_os[".pageSize"] = 20;

$tdatacumplea_os[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatacumplea_os[".strOrderBy"] = $tstrOrderBy;

$tdatacumplea_os[".orderindexes"] = array();


$tdatacumplea_os[".sqlHead"] = "SELECT personales.per_cod,    personales.per_nombre,    personales.per_apellido,    personales.per_nacimiento,    meses.mes_letras,    personales.dependencias_dep_cod,    EXTRACT(DAY FROM personales.per_nacimiento) AS dia,    EXTRACT(MONTH FROM personales.per_nacimiento) AS mes";
$tdatacumplea_os[".sqlFrom"] = "FROM     personales  INNER JOIN     meses ON EXTRACT(MONTH FROM personales.per_nacimiento) = meses.mes_cod";
$tdatacumplea_os[".sqlWhereExpr"] = "personales.per_estado = 1";
$tdatacumplea_os[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatacumplea_os[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatacumplea_os[".arrGroupsPerPage"] = $arrGPP;

$tdatacumplea_os[".highlightSearchResults"] = true;

$tableKeyscumplea_os = array();
$tableKeyscumplea_os[] = "per_cod";
$tdatacumplea_os[".Keys"] = $tableKeyscumplea_os;


$tdatacumplea_os[".hideMobileList"] = array();




//	per_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "per_cod";
	$fdata["GoodName"] = "per_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("cumplea_os","per_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "per_cod";

		$fdata["sourceSingle"] = "per_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales.per_cod";

	
	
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


	$tdatacumplea_os["per_cod"] = $fdata;
		$tdatacumplea_os[".searchableFields"][] = "per_cod";
//	per_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "per_nombre";
	$fdata["GoodName"] = "per_nombre";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("cumplea_os","per_nombre");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_nombre";

		$fdata["sourceSingle"] = "per_nombre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales.per_nombre";

	
	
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
			$edata["EditParams"].= " maxlength=60";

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


	$tdatacumplea_os["per_nombre"] = $fdata;
		$tdatacumplea_os[".searchableFields"][] = "per_nombre";
//	per_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "per_apellido";
	$fdata["GoodName"] = "per_apellido";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("cumplea_os","per_apellido");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_apellido";

		$fdata["sourceSingle"] = "per_apellido";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales.per_apellido";

	
	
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
			$edata["EditParams"].= " maxlength=60";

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


	$tdatacumplea_os["per_apellido"] = $fdata;
		$tdatacumplea_os[".searchableFields"][] = "per_apellido";
//	per_nacimiento
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "per_nacimiento";
	$fdata["GoodName"] = "per_nacimiento";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("cumplea_os","per_nacimiento");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "per_nacimiento";

		$fdata["sourceSingle"] = "per_nacimiento";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales.per_nacimiento";

	
	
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

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 13;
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


	$tdatacumplea_os["per_nacimiento"] = $fdata;
		$tdatacumplea_os[".searchableFields"][] = "per_nacimiento";
//	mes_letras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "mes_letras";
	$fdata["GoodName"] = "mes_letras";
	$fdata["ownerTable"] = "public.meses";
	$fdata["Label"] = GetFieldLabel("cumplea_os","mes_letras");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "mes_letras";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "meses.mes_letras";

	
	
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


	$tdatacumplea_os["mes_letras"] = $fdata;
		$tdatacumplea_os[".searchableFields"][] = "mes_letras";
//	dependencias_dep_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "dependencias_dep_cod";
	$fdata["GoodName"] = "dependencias_dep_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("cumplea_os","dependencias_dep_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "dependencias_dep_cod";

		$fdata["sourceSingle"] = "dependencias_dep_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales.dependencias_dep_cod";

	
	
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
	$edata["LookupTable"] = "public.dependencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "dep_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "dep_descripcion_corta";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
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


	$tdatacumplea_os["dependencias_dep_cod"] = $fdata;
		$tdatacumplea_os[".searchableFields"][] = "dependencias_dep_cod";
//	dia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "dia";
	$fdata["GoodName"] = "dia";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("cumplea_os","dia");
	$fdata["FieldType"] = 14;


	
	
			

		$fdata["strField"] = "dia";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "EXTRACT(DAY FROM personales.per_nacimiento)";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Number");

	
	
	
	
	
	
	
		$vdata["DecimalDigits"] = 0;

	
	
	
	
	
	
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


	$tdatacumplea_os["dia"] = $fdata;
		$tdatacumplea_os[".searchableFields"][] = "dia";
//	mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "mes";
	$fdata["GoodName"] = "mes";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("cumplea_os","mes");
	$fdata["FieldType"] = 14;


	
	
			

		$fdata["strField"] = "mes";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "EXTRACT(MONTH FROM personales.per_nacimiento)";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Number");

	
	
	
	
	
	
	
		$vdata["DecimalDigits"] = 0;

	
	
	
	
	
	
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


	$tdatacumplea_os["mes"] = $fdata;
		$tdatacumplea_os[".searchableFields"][] = "mes";


$tables_data["cumpleaños"]=&$tdatacumplea_os;
$field_labels["cumplea_os"] = &$fieldLabelscumplea_os;
$fieldToolTips["cumplea_os"] = &$fieldToolTipscumplea_os;
$placeHolders["cumplea_os"] = &$placeHolderscumplea_os;
$page_titles["cumplea_os"] = &$pageTitlescumplea_os;


changeTextControlsToDate( "cumpleaños" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["cumpleaños"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["cumpleaños"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_cumplea_os()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "personales.per_cod,    personales.per_nombre,    personales.per_apellido,    personales.per_nacimiento,    meses.mes_letras,    personales.dependencias_dep_cod,    EXTRACT(DAY FROM personales.per_nacimiento) AS dia,    EXTRACT(MONTH FROM personales.per_nacimiento) AS mes";
$proto0["m_strFrom"] = "FROM     personales  INNER JOIN     meses ON EXTRACT(MONTH FROM personales.per_nacimiento) = meses.mes_cod";
$proto0["m_strWhere"] = "personales.per_estado = 1";
$proto0["m_strOrderBy"] = "";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "personales.per_estado = 1";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "cumpleaños"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "= 1";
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
	"m_strName" => "per_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "cumpleaños"
));

$proto6["m_sql"] = "personales.per_cod";
$proto6["m_srcTableName"] = "cumpleaños";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nombre",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "cumpleaños"
));

$proto8["m_sql"] = "personales.per_nombre";
$proto8["m_srcTableName"] = "cumpleaños";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "cumpleaños"
));

$proto10["m_sql"] = "personales.per_apellido";
$proto10["m_srcTableName"] = "cumpleaños";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nacimiento",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "cumpleaños"
));

$proto12["m_sql"] = "personales.per_nacimiento";
$proto12["m_srcTableName"] = "cumpleaños";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "mes_letras",
	"m_strTable" => "public.meses",
	"m_srcTableName" => "cumpleaños"
));

$proto14["m_sql"] = "meses.mes_letras";
$proto14["m_srcTableName"] = "cumpleaños";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "dependencias_dep_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "cumpleaños"
));

$proto16["m_sql"] = "personales.dependencias_dep_cod";
$proto16["m_srcTableName"] = "cumpleaños";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$proto19=array();
$proto19["m_functiontype"] = "SQLF_CUSTOM";
$proto19["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "DAY FROM personales.per_nacimiento"
));

$proto19["m_arguments"][]=$obj;
$proto19["m_strFunctionName"] = "EXTRACT";
$obj = new SQLFunctionCall($proto19);

$proto18["m_sql"] = "EXTRACT(DAY FROM personales.per_nacimiento)";
$proto18["m_srcTableName"] = "cumpleaños";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "dia";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto21=array();
			$proto22=array();
$proto22["m_functiontype"] = "SQLF_CUSTOM";
$proto22["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "MONTH FROM personales.per_nacimiento"
));

$proto22["m_arguments"][]=$obj;
$proto22["m_strFunctionName"] = "EXTRACT";
$obj = new SQLFunctionCall($proto22);

$proto21["m_sql"] = "EXTRACT(MONTH FROM personales.per_nacimiento)";
$proto21["m_srcTableName"] = "cumpleaños";
$proto21["m_expr"]=$obj;
$proto21["m_alias"] = "mes";
$obj = new SQLFieldListItem($proto21);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto24=array();
$proto24["m_link"] = "SQLL_MAIN";
			$proto25=array();
$proto25["m_strName"] = "public.personales";
$proto25["m_srcTableName"] = "cumpleaños";
$proto25["m_columns"] = array();
$proto25["m_columns"][] = "per_cod";
$proto25["m_columns"][] = "categoria_cat_codigo";
$proto25["m_columns"][] = "departamentos_dep_cod";
$proto25["m_columns"][] = "dependencias_dep_cod";
$proto25["m_columns"][] = "paises_pai_cod";
$proto25["m_columns"][] = "ciudades_ciu_cod";
$proto25["m_columns"][] = "profesiones_pro_cod";
$proto25["m_columns"][] = "per_profesional";
$proto25["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto25["m_columns"][] = "per_institucion_origen";
$proto25["m_columns"][] = "cargos_car_cod";
$proto25["m_columns"][] = "per_nombre";
$proto25["m_columns"][] = "per_apellido";
$proto25["m_columns"][] = "per_ci";
$proto25["m_columns"][] = "per_sexo";
$proto25["m_columns"][] = "per_nacimiento";
$proto25["m_columns"][] = "per_est_civil";
$proto25["m_columns"][] = "per_gruposangre";
$proto25["m_columns"][] = "per_pcd";
$proto25["m_columns"][] = "per_domicilio";
$proto25["m_columns"][] = "per_barrio";
$proto25["m_columns"][] = "per_teleparticular";
$proto25["m_columns"][] = "per_telecelular";
$proto25["m_columns"][] = "per_email_part";
$proto25["m_columns"][] = "per_email_instit";
$proto25["m_columns"][] = "per_ruc";
$proto25["m_columns"][] = "per_contacto_eme";
$proto25["m_columns"][] = "per_tele_emer";
$proto25["m_columns"][] = "per_ingreso";
$proto25["m_columns"][] = "per_nombramiento";
$proto25["m_columns"][] = "per_estado";
$proto25["m_columns"][] = "per_usuario";
$proto25["m_columns"][] = "per_sede";
$obj = new SQLTable($proto25);

$proto24["m_table"] = $obj;
$proto24["m_sql"] = "personales";
$proto24["m_alias"] = "";
$proto24["m_srcTableName"] = "cumpleaños";
$proto26=array();
$proto26["m_sql"] = "";
$proto26["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto26["m_column"]=$obj;
$proto26["m_contained"] = array();
$proto26["m_strCase"] = "";
$proto26["m_havingmode"] = false;
$proto26["m_inBrackets"] = false;
$proto26["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto26);

$proto24["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto24);

$proto0["m_fromlist"][]=$obj;
												$proto28=array();
$proto28["m_link"] = "SQLL_INNERJOIN";
			$proto29=array();
$proto29["m_strName"] = "public.meses";
$proto29["m_srcTableName"] = "cumpleaños";
$proto29["m_columns"] = array();
$proto29["m_columns"][] = "mes_cod";
$proto29["m_columns"][] = "mes_letras";
$obj = new SQLTable($proto29);

$proto28["m_table"] = $obj;
$proto28["m_sql"] = "INNER JOIN     meses ON EXTRACT(MONTH FROM personales.per_nacimiento) = meses.mes_cod";
$proto28["m_alias"] = "";
$proto28["m_srcTableName"] = "cumpleaños";
$proto30=array();
$proto30["m_sql"] = "EXTRACT(MONTH FROM personales.per_nacimiento) = meses.mes_cod";
$proto30["m_uniontype"] = "SQLL_UNKNOWN";
						$proto31=array();
$proto31["m_functiontype"] = "SQLF_CUSTOM";
$proto31["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "MONTH FROM personales.per_nacimiento"
));

$proto31["m_arguments"][]=$obj;
$proto31["m_strFunctionName"] = "EXTRACT";
$obj = new SQLFunctionCall($proto31);

$proto30["m_column"]=$obj;
$proto30["m_contained"] = array();
$proto30["m_strCase"] = "= meses.mes_cod";
$proto30["m_havingmode"] = false;
$proto30["m_inBrackets"] = false;
$proto30["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto30);

$proto28["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto28);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="cumpleaños";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_cumplea_os = createSqlQuery_cumplea_os();


	
		;

								

$tdatacumplea_os[".sqlquery"] = $queryData_cumplea_os;



include_once(getabspath("include/cumplea_os_events.php"));
$tdatacumplea_os[".hasEvents"] = true;

?>