<?php
$tdatacontratos = array();
$tdatacontratos[".searchableFields"] = array();
$tdatacontratos[".ShortName"] = "contratos";
$tdatacontratos[".OwnerID"] = "";
$tdatacontratos[".OriginalTable"] = "public.contratos";


$tdatacontratos[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatacontratos[".originalPagesByType"] = $tdatacontratos[".pagesByType"];
$tdatacontratos[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatacontratos[".originalPages"] = $tdatacontratos[".pages"];
$tdatacontratos[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatacontratos[".originalDefaultPages"] = $tdatacontratos[".defaultPages"];

//	field labels
$fieldLabelscontratos = array();
$fieldToolTipscontratos = array();
$pageTitlescontratos = array();
$placeHolderscontratos = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelscontratos["Spanish"] = array();
	$fieldToolTipscontratos["Spanish"] = array();
	$placeHolderscontratos["Spanish"] = array();
	$pageTitlescontratos["Spanish"] = array();
	$fieldLabelscontratos["Spanish"]["con_cod"] = "Con Cod";
	$fieldToolTipscontratos["Spanish"]["con_cod"] = "";
	$placeHolderscontratos["Spanish"]["con_cod"] = "";
	$fieldLabelscontratos["Spanish"]["con_cod_personal"] = "Funcionario";
	$fieldToolTipscontratos["Spanish"]["con_cod_personal"] = "";
	$placeHolderscontratos["Spanish"]["con_cod_personal"] = "";
	$fieldLabelscontratos["Spanish"]["con_fecha_desde"] = "Fecha Desde";
	$fieldToolTipscontratos["Spanish"]["con_fecha_desde"] = "";
	$placeHolderscontratos["Spanish"]["con_fecha_desde"] = "";
	$fieldLabelscontratos["Spanish"]["con_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipscontratos["Spanish"]["con_fecha_hasta"] = "";
	$placeHolderscontratos["Spanish"]["con_fecha_hasta"] = "";
	$fieldLabelscontratos["Spanish"]["con_resolucion"] = "Resolucion";
	$fieldToolTipscontratos["Spanish"]["con_resolucion"] = "";
	$placeHolderscontratos["Spanish"]["con_resolucion"] = "";
	$fieldLabelscontratos["Spanish"]["con_numero"] = "Número";
	$fieldToolTipscontratos["Spanish"]["con_numero"] = "";
	$placeHolderscontratos["Spanish"]["con_numero"] = "";
	$fieldLabelscontratos["Spanish"]["con_salario"] = "Salario";
	$fieldToolTipscontratos["Spanish"]["con_salario"] = "";
	$placeHolderscontratos["Spanish"]["con_salario"] = "";
	if (count($fieldToolTipscontratos["Spanish"]))
		$tdatacontratos[".isUseToolTips"] = true;
}


	$tdatacontratos[".NCSearch"] = true;



$tdatacontratos[".shortTableName"] = "contratos";
$tdatacontratos[".nSecOptions"] = 0;

$tdatacontratos[".mainTableOwnerID"] = "";
$tdatacontratos[".entityType"] = 0;
$tdatacontratos[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatacontratos[".strOriginalTableName"] = "public.contratos";

	



$tdatacontratos[".showAddInPopup"] = false;

$tdatacontratos[".showEditInPopup"] = false;

$tdatacontratos[".showViewInPopup"] = false;

$tdatacontratos[".listAjax"] = false;
//	temporary
//$tdatacontratos[".listAjax"] = false;

	$tdatacontratos[".audit"] = true;

	$tdatacontratos[".locking"] = false;


$pages = $tdatacontratos[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatacontratos[".edit"] = true;
	$tdatacontratos[".afterEditAction"] = 0;
	$tdatacontratos[".closePopupAfterEdit"] = 1;
	$tdatacontratos[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatacontratos[".add"] = true;
$tdatacontratos[".afterAddAction"] = 0;
$tdatacontratos[".closePopupAfterAdd"] = 1;
$tdatacontratos[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatacontratos[".list"] = true;
}



$tdatacontratos[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatacontratos[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatacontratos[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatacontratos[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatacontratos[".printFriendly"] = true;
}



$tdatacontratos[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatacontratos[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatacontratos[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatacontratos[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																								

$tdatacontratos[".ajaxCodeSnippetAdded"] = false;

$tdatacontratos[".buttonsAdded"] = false;

$tdatacontratos[".addPageEvents"] = true;

// use timepicker for search panel
$tdatacontratos[".isUseTimeForSearch"] = false;


$tdatacontratos[".badgeColor"] = "e07878";


$tdatacontratos[".allSearchFields"] = array();
$tdatacontratos[".filterFields"] = array();
$tdatacontratos[".requiredSearchFields"] = array();

$tdatacontratos[".googleLikeFields"] = array();
$tdatacontratos[".googleLikeFields"][] = "con_cod";
$tdatacontratos[".googleLikeFields"][] = "con_cod_personal";
$tdatacontratos[".googleLikeFields"][] = "con_fecha_desde";
$tdatacontratos[".googleLikeFields"][] = "con_fecha_hasta";
$tdatacontratos[".googleLikeFields"][] = "con_resolucion";
$tdatacontratos[".googleLikeFields"][] = "con_numero";
$tdatacontratos[".googleLikeFields"][] = "con_salario";



$tdatacontratos[".tableType"] = "list";

$tdatacontratos[".printerPageOrientation"] = 0;
$tdatacontratos[".nPrinterPageScale"] = 100;

$tdatacontratos[".nPrinterSplitRecords"] = 40;

$tdatacontratos[".geocodingEnabled"] = false;










$tdatacontratos[".pageSize"] = 20;

$tdatacontratos[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatacontratos[".strOrderBy"] = $tstrOrderBy;

$tdatacontratos[".orderindexes"] = array();


$tdatacontratos[".sqlHead"] = "SELECT con_cod,  	con_cod_personal,  	con_fecha_desde,  	con_fecha_hasta,  	con_resolucion,  	con_numero,  	con_salario";
$tdatacontratos[".sqlFrom"] = "FROM \"public\".contratos";
$tdatacontratos[".sqlWhereExpr"] = "";
$tdatacontratos[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatacontratos[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatacontratos[".arrGroupsPerPage"] = $arrGPP;

$tdatacontratos[".highlightSearchResults"] = true;

$tableKeyscontratos = array();
$tableKeyscontratos[] = "con_cod";
$tdatacontratos[".Keys"] = $tableKeyscontratos;


$tdatacontratos[".hideMobileList"] = array();




//	con_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "con_cod";
	$fdata["GoodName"] = "con_cod";
	$fdata["ownerTable"] = "public.contratos";
	$fdata["Label"] = GetFieldLabel("public_contratos","con_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "con_cod";

		$fdata["sourceSingle"] = "con_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_cod";

	
	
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


	$tdatacontratos["con_cod"] = $fdata;
		$tdatacontratos[".searchableFields"][] = "con_cod";
//	con_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "con_cod_personal";
	$fdata["GoodName"] = "con_cod_personal";
	$fdata["ownerTable"] = "public.contratos";
	$fdata["Label"] = GetFieldLabel("public_contratos","con_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "con_cod_personal";

		$fdata["sourceSingle"] = "con_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_cod_personal";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Custom");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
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
			$edata["autoCompleteFieldsOnEdit"] = 1;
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
		$fdata["filterTotalFields"] = "con_cod";
		$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatacontratos["con_cod_personal"] = $fdata;
		$tdatacontratos[".searchableFields"][] = "con_cod_personal";
//	con_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "con_fecha_desde";
	$fdata["GoodName"] = "con_fecha_desde";
	$fdata["ownerTable"] = "public.contratos";
	$fdata["Label"] = GetFieldLabel("public_contratos","con_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "con_fecha_desde";

		$fdata["sourceSingle"] = "con_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_fecha_desde";

	
	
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


	$tdatacontratos["con_fecha_desde"] = $fdata;
		$tdatacontratos[".searchableFields"][] = "con_fecha_desde";
//	con_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "con_fecha_hasta";
	$fdata["GoodName"] = "con_fecha_hasta";
	$fdata["ownerTable"] = "public.contratos";
	$fdata["Label"] = GetFieldLabel("public_contratos","con_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "con_fecha_hasta";

		$fdata["sourceSingle"] = "con_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_fecha_hasta";

	
	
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
	$edata["weekdays"] = "[1,2,3,4,5]";


	
	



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


	$tdatacontratos["con_fecha_hasta"] = $fdata;
		$tdatacontratos[".searchableFields"][] = "con_fecha_hasta";
//	con_resolucion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "con_resolucion";
	$fdata["GoodName"] = "con_resolucion";
	$fdata["ownerTable"] = "public.contratos";
	$fdata["Label"] = GetFieldLabel("public_contratos","con_resolucion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "con_resolucion";

		$fdata["sourceSingle"] = "con_resolucion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_resolucion";

	
	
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
			$edata["EditParams"].= " maxlength=500";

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


	$tdatacontratos["con_resolucion"] = $fdata;
		$tdatacontratos[".searchableFields"][] = "con_resolucion";
//	con_numero
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "con_numero";
	$fdata["GoodName"] = "con_numero";
	$fdata["ownerTable"] = "public.contratos";
	$fdata["Label"] = GetFieldLabel("public_contratos","con_numero");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "con_numero";

		$fdata["sourceSingle"] = "con_numero";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_numero";

	
	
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


	$tdatacontratos["con_numero"] = $fdata;
		$tdatacontratos[".searchableFields"][] = "con_numero";
//	con_salario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "con_salario";
	$fdata["GoodName"] = "con_salario";
	$fdata["ownerTable"] = "public.contratos";
	$fdata["Label"] = GetFieldLabel("public_contratos","con_salario");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "con_salario";

		$fdata["sourceSingle"] = "con_salario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "con_salario";

	
	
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


	$tdatacontratos["con_salario"] = $fdata;
		$tdatacontratos[".searchableFields"][] = "con_salario";


$tables_data["public.contratos"]=&$tdatacontratos;
$field_labels["public_contratos"] = &$fieldLabelscontratos;
$fieldToolTips["public_contratos"] = &$fieldToolTipscontratos;
$placeHolders["public_contratos"] = &$placeHolderscontratos;
$page_titles["public_contratos"] = &$pageTitlescontratos;


changeTextControlsToDate( "public.contratos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.contratos"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.contratos"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.contratos"][0] = $masterParams;
				$masterTablesData["public.contratos"][0]["masterKeys"] = array();
	$masterTablesData["public.contratos"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.contratos"][0]["detailKeys"] = array();
	$masterTablesData["public.contratos"][0]["detailKeys"][]="con_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="funcionarios";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "funcionarios";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.contratos"][1] = $masterParams;
				$masterTablesData["public.contratos"][1]["masterKeys"] = array();
	$masterTablesData["public.contratos"][1]["masterKeys"][]="per_cod";
				$masterTablesData["public.contratos"][1]["detailKeys"] = array();
	$masterTablesData["public.contratos"][1]["detailKeys"][]="con_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_dependencia";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_dependencia";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.contratos"][2] = $masterParams;
				$masterTablesData["public.contratos"][2]["masterKeys"] = array();
	$masterTablesData["public.contratos"][2]["masterKeys"][]="per_cod";
				$masterTablesData["public.contratos"][2]["detailKeys"] = array();
	$masterTablesData["public.contratos"][2]["detailKeys"][]="con_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_inactivos";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_inactivos";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.contratos"][3] = $masterParams;
				$masterTablesData["public.contratos"][3]["masterKeys"] = array();
	$masterTablesData["public.contratos"][3]["masterKeys"][]="per_cod";
				$masterTablesData["public.contratos"][3]["detailKeys"] = array();
	$masterTablesData["public.contratos"][3]["detailKeys"][]="con_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_jefes";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_jefes";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.contratos"][4] = $masterParams;
				$masterTablesData["public.contratos"][4]["masterKeys"] = array();
	$masterTablesData["public.contratos"][4]["masterKeys"][]="per_cod";
				$masterTablesData["public.contratos"][4]["detailKeys"] = array();
	$masterTablesData["public.contratos"][4]["detailKeys"][]="con_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_lista_nombres";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_lista_nombres";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.contratos"][5] = $masterParams;
				$masterTablesData["public.contratos"][5]["masterKeys"] = array();
	$masterTablesData["public.contratos"][5]["masterKeys"][]="per_cod";
				$masterTablesData["public.contratos"][5]["detailKeys"] = array();
	$masterTablesData["public.contratos"][5]["detailKeys"][]="con_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_lista";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_lista";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.contratos"][6] = $masterParams;
				$masterTablesData["public.contratos"][6]["masterKeys"] = array();
	$masterTablesData["public.contratos"][6]["masterKeys"][]="per_cod";
				$masterTablesData["public.contratos"][6]["detailKeys"] = array();
	$masterTablesData["public.contratos"][6]["detailKeys"][]="con_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_contratos()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "con_cod,  	con_cod_personal,  	con_fecha_desde,  	con_fecha_hasta,  	con_resolucion,  	con_numero,  	con_salario";
$proto0["m_strFrom"] = "FROM \"public\".contratos";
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
	"m_strName" => "con_cod",
	"m_strTable" => "public.contratos",
	"m_srcTableName" => "public.contratos"
));

$proto6["m_sql"] = "con_cod";
$proto6["m_srcTableName"] = "public.contratos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "con_cod_personal",
	"m_strTable" => "public.contratos",
	"m_srcTableName" => "public.contratos"
));

$proto8["m_sql"] = "con_cod_personal";
$proto8["m_srcTableName"] = "public.contratos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "con_fecha_desde",
	"m_strTable" => "public.contratos",
	"m_srcTableName" => "public.contratos"
));

$proto10["m_sql"] = "con_fecha_desde";
$proto10["m_srcTableName"] = "public.contratos";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "con_fecha_hasta",
	"m_strTable" => "public.contratos",
	"m_srcTableName" => "public.contratos"
));

$proto12["m_sql"] = "con_fecha_hasta";
$proto12["m_srcTableName"] = "public.contratos";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "con_resolucion",
	"m_strTable" => "public.contratos",
	"m_srcTableName" => "public.contratos"
));

$proto14["m_sql"] = "con_resolucion";
$proto14["m_srcTableName"] = "public.contratos";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "con_numero",
	"m_strTable" => "public.contratos",
	"m_srcTableName" => "public.contratos"
));

$proto16["m_sql"] = "con_numero";
$proto16["m_srcTableName"] = "public.contratos";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "con_salario",
	"m_strTable" => "public.contratos",
	"m_srcTableName" => "public.contratos"
));

$proto18["m_sql"] = "con_salario";
$proto18["m_srcTableName"] = "public.contratos";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto20=array();
$proto20["m_link"] = "SQLL_MAIN";
			$proto21=array();
$proto21["m_strName"] = "public.contratos";
$proto21["m_srcTableName"] = "public.contratos";
$proto21["m_columns"] = array();
$proto21["m_columns"][] = "con_cod";
$proto21["m_columns"][] = "con_cod_personal";
$proto21["m_columns"][] = "con_fecha_desde";
$proto21["m_columns"][] = "con_fecha_hasta";
$proto21["m_columns"][] = "con_resolucion";
$proto21["m_columns"][] = "con_numero";
$proto21["m_columns"][] = "con_salario";
$obj = new SQLTable($proto21);

$proto20["m_table"] = $obj;
$proto20["m_sql"] = "\"public\".contratos";
$proto20["m_alias"] = "";
$proto20["m_srcTableName"] = "public.contratos";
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
$proto0["m_srcTableName"]="public.contratos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_contratos = createSqlQuery_contratos();


	
		;

							

$tdatacontratos[".sqlquery"] = $queryData_contratos;



include_once(getabspath("include/contratos_events.php"));
$tdatacontratos[".hasEvents"] = true;

?>