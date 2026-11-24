<?php
$tdatavacaciones = array();
$tdatavacaciones[".searchableFields"] = array();
$tdatavacaciones[".ShortName"] = "vacaciones";
$tdatavacaciones[".OwnerID"] = "";
$tdatavacaciones[".OriginalTable"] = "public.vacaciones";


$tdatavacaciones[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatavacaciones[".originalPagesByType"] = $tdatavacaciones[".pagesByType"];
$tdatavacaciones[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatavacaciones[".originalPages"] = $tdatavacaciones[".pages"];
$tdatavacaciones[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatavacaciones[".originalDefaultPages"] = $tdatavacaciones[".defaultPages"];

//	field labels
$fieldLabelsvacaciones = array();
$fieldToolTipsvacaciones = array();
$pageTitlesvacaciones = array();
$placeHoldersvacaciones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsvacaciones["Spanish"] = array();
	$fieldToolTipsvacaciones["Spanish"] = array();
	$placeHoldersvacaciones["Spanish"] = array();
	$pageTitlesvacaciones["Spanish"] = array();
	$fieldLabelsvacaciones["Spanish"]["vac_cod"] = "Vac Cod";
	$fieldToolTipsvacaciones["Spanish"]["vac_cod"] = "";
	$placeHoldersvacaciones["Spanish"]["vac_cod"] = "";
	$fieldLabelsvacaciones["Spanish"]["vac_cod_personal"] = "Funcionario";
	$fieldToolTipsvacaciones["Spanish"]["vac_cod_personal"] = "";
	$placeHoldersvacaciones["Spanish"]["vac_cod_personal"] = "";
	$fieldLabelsvacaciones["Spanish"]["vac_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsvacaciones["Spanish"]["vac_fecha_desde"] = "";
	$placeHoldersvacaciones["Spanish"]["vac_fecha_desde"] = "";
	$fieldLabelsvacaciones["Spanish"]["vac_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsvacaciones["Spanish"]["vac_fecha_hasta"] = "";
	$placeHoldersvacaciones["Spanish"]["vac_fecha_hasta"] = "";
	$fieldLabelsvacaciones["Spanish"]["vac_dias_pedidos"] = "Dias Pedidos(habiles)";
	$fieldToolTipsvacaciones["Spanish"]["vac_dias_pedidos"] = "";
	$placeHoldersvacaciones["Spanish"]["vac_dias_pedidos"] = "";
	$fieldLabelsvacaciones["Spanish"]["vac_dias_usados"] = "Dias Pedidos";
	$fieldToolTipsvacaciones["Spanish"]["vac_dias_usados"] = "";
	$placeHoldersvacaciones["Spanish"]["vac_dias_usados"] = "";
	$fieldLabelsvacaciones["Spanish"]["vac_descripcion"] = "Descripción";
	$fieldToolTipsvacaciones["Spanish"]["vac_descripcion"] = "";
	$placeHoldersvacaciones["Spanish"]["vac_descripcion"] = "";
	$fieldLabelsvacaciones["Spanish"]["vac_periodo"] = "Periodo";
	$fieldToolTipsvacaciones["Spanish"]["vac_periodo"] = "";
	$placeHoldersvacaciones["Spanish"]["vac_periodo"] = "";
	$fieldLabelsvacaciones["Spanish"]["per_ci"] = "Cedula";
	$fieldToolTipsvacaciones["Spanish"]["per_ci"] = "";
	$placeHoldersvacaciones["Spanish"]["per_ci"] = "";
	$fieldLabelsvacaciones["Spanish"]["vac_archivo"] = "Documento";
	$fieldToolTipsvacaciones["Spanish"]["vac_archivo"] = "";
	$placeHoldersvacaciones["Spanish"]["vac_archivo"] = "";
	if (count($fieldToolTipsvacaciones["Spanish"]))
		$tdatavacaciones[".isUseToolTips"] = true;
}


	$tdatavacaciones[".NCSearch"] = true;



$tdatavacaciones[".shortTableName"] = "vacaciones";
$tdatavacaciones[".nSecOptions"] = 0;

$tdatavacaciones[".mainTableOwnerID"] = "";
$tdatavacaciones[".entityType"] = 0;
$tdatavacaciones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatavacaciones[".strOriginalTableName"] = "public.vacaciones";

	



$tdatavacaciones[".showAddInPopup"] = false;

$tdatavacaciones[".showEditInPopup"] = false;

$tdatavacaciones[".showViewInPopup"] = false;

$tdatavacaciones[".listAjax"] = false;
//	temporary
//$tdatavacaciones[".listAjax"] = false;

	$tdatavacaciones[".audit"] = true;

	$tdatavacaciones[".locking"] = false;


$pages = $tdatavacaciones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatavacaciones[".edit"] = true;
	$tdatavacaciones[".afterEditAction"] = 0;
	$tdatavacaciones[".closePopupAfterEdit"] = 1;
	$tdatavacaciones[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatavacaciones[".add"] = true;
$tdatavacaciones[".afterAddAction"] = 0;
$tdatavacaciones[".closePopupAfterAdd"] = 1;
$tdatavacaciones[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatavacaciones[".list"] = true;
}



$tdatavacaciones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatavacaciones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatavacaciones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatavacaciones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatavacaciones[".printFriendly"] = true;
}



$tdatavacaciones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatavacaciones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatavacaciones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatavacaciones[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatavacaciones[".ajaxCodeSnippetAdded"] = false;

$tdatavacaciones[".buttonsAdded"] = false;

$tdatavacaciones[".addPageEvents"] = true;

// use timepicker for search panel
$tdatavacaciones[".isUseTimeForSearch"] = false;


$tdatavacaciones[".badgeColor"] = "6493EA";


$tdatavacaciones[".allSearchFields"] = array();
$tdatavacaciones[".filterFields"] = array();
$tdatavacaciones[".requiredSearchFields"] = array();

$tdatavacaciones[".googleLikeFields"] = array();
$tdatavacaciones[".googleLikeFields"][] = "vac_cod";
$tdatavacaciones[".googleLikeFields"][] = "vac_cod_personal";
$tdatavacaciones[".googleLikeFields"][] = "vac_fecha_desde";
$tdatavacaciones[".googleLikeFields"][] = "vac_fecha_hasta";
$tdatavacaciones[".googleLikeFields"][] = "vac_dias_pedidos";
$tdatavacaciones[".googleLikeFields"][] = "vac_dias_usados";
$tdatavacaciones[".googleLikeFields"][] = "vac_descripcion";
$tdatavacaciones[".googleLikeFields"][] = "vac_periodo";
$tdatavacaciones[".googleLikeFields"][] = "vac_archivo";
$tdatavacaciones[".googleLikeFields"][] = "per_ci";



$tdatavacaciones[".tableType"] = "list";

$tdatavacaciones[".printerPageOrientation"] = 0;
$tdatavacaciones[".nPrinterPageScale"] = 100;

$tdatavacaciones[".nPrinterSplitRecords"] = 40;

$tdatavacaciones[".geocodingEnabled"] = false;










$tdatavacaciones[".pageSize"] = 20;

$tdatavacaciones[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY \"public\".vacaciones.vac_cod DESC";
$tdatavacaciones[".strOrderBy"] = $tstrOrderBy;

$tdatavacaciones[".orderindexes"] = array();
			$tdatavacaciones[".orderindexes"][] = array(1, (0 ? "ASC" : "DESC"), "\"public\".vacaciones.vac_cod");


$tdatavacaciones[".sqlHead"] = "SELECT \"public\".vacaciones.vac_cod,  \"public\".vacaciones.vac_cod_personal,  \"public\".vacaciones.vac_fecha_desde,  \"public\".vacaciones.vac_fecha_hasta,  \"public\".vacaciones.vac_dias_pedidos,  \"public\".vacaciones.vac_dias_usados,  \"public\".vacaciones.vac_descripcion,  \"public\".vacaciones.vac_periodo,  \"public\".vacaciones.vac_archivo,  \"public\".personales.per_ci";
$tdatavacaciones[".sqlFrom"] = "FROM \"public\".vacaciones  INNER JOIN \"public\".personales ON \"public\".vacaciones.vac_cod_personal = \"public\".personales.per_cod";
$tdatavacaciones[".sqlWhereExpr"] = "";
$tdatavacaciones[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatavacaciones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatavacaciones[".arrGroupsPerPage"] = $arrGPP;

$tdatavacaciones[".highlightSearchResults"] = true;

$tableKeysvacaciones = array();
$tableKeysvacaciones[] = "vac_cod";
$tdatavacaciones[".Keys"] = $tableKeysvacaciones;


$tdatavacaciones[".hideMobileList"] = array();




//	vac_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "vac_cod";
	$fdata["GoodName"] = "vac_cod";
	$fdata["ownerTable"] = "public.vacaciones";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","vac_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "vac_cod";

		$fdata["sourceSingle"] = "vac_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".vacaciones.vac_cod";

	
	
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


	$tdatavacaciones["vac_cod"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "vac_cod";
//	vac_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "vac_cod_personal";
	$fdata["GoodName"] = "vac_cod_personal";
	$fdata["ownerTable"] = "public.vacaciones";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","vac_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "vac_cod_personal";

		$fdata["sourceSingle"] = "vac_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".vacaciones.vac_cod_personal";

	
	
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
	$edata["LinkFieldType"] = 3;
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


	$tdatavacaciones["vac_cod_personal"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "vac_cod_personal";
//	vac_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "vac_fecha_desde";
	$fdata["GoodName"] = "vac_fecha_desde";
	$fdata["ownerTable"] = "public.vacaciones";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","vac_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "vac_fecha_desde";

		$fdata["sourceSingle"] = "vac_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".vacaciones.vac_fecha_desde";

	
	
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


	$tdatavacaciones["vac_fecha_desde"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "vac_fecha_desde";
//	vac_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "vac_fecha_hasta";
	$fdata["GoodName"] = "vac_fecha_hasta";
	$fdata["ownerTable"] = "public.vacaciones";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","vac_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "vac_fecha_hasta";

		$fdata["sourceSingle"] = "vac_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".vacaciones.vac_fecha_hasta";

	
	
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


	$tdatavacaciones["vac_fecha_hasta"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "vac_fecha_hasta";
//	vac_dias_pedidos
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "vac_dias_pedidos";
	$fdata["GoodName"] = "vac_dias_pedidos";
	$fdata["ownerTable"] = "public.vacaciones";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","vac_dias_pedidos");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "vac_dias_pedidos";

		$fdata["sourceSingle"] = "vac_dias_pedidos";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".vacaciones.vac_dias_pedidos";

	
	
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


	$tdatavacaciones["vac_dias_pedidos"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "vac_dias_pedidos";
//	vac_dias_usados
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "vac_dias_usados";
	$fdata["GoodName"] = "vac_dias_usados";
	$fdata["ownerTable"] = "public.vacaciones";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","vac_dias_usados");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "vac_dias_usados";

		$fdata["sourceSingle"] = "vac_dias_usados";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".vacaciones.vac_dias_usados";

	
	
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


	$tdatavacaciones["vac_dias_usados"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "vac_dias_usados";
//	vac_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "vac_descripcion";
	$fdata["GoodName"] = "vac_descripcion";
	$fdata["ownerTable"] = "public.vacaciones";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","vac_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "vac_descripcion";

		$fdata["sourceSingle"] = "vac_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".vacaciones.vac_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=1000";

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


	$tdatavacaciones["vac_descripcion"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "vac_descripcion";
//	vac_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "vac_periodo";
	$fdata["GoodName"] = "vac_periodo";
	$fdata["ownerTable"] = "public.vacaciones";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","vac_periodo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "vac_periodo";

		$fdata["sourceSingle"] = "vac_periodo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".vacaciones.vac_periodo";

	
	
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

	
		
	$edata["LinkField"] = "numero";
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


	$tdatavacaciones["vac_periodo"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "vac_periodo";
//	vac_archivo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "vac_archivo";
	$fdata["GoodName"] = "vac_archivo";
	$fdata["ownerTable"] = "public.vacaciones";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","vac_archivo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "vac_archivo";

		$fdata["sourceSingle"] = "vac_archivo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".vacaciones.vac_archivo";

		$fdata["DeleteAssociatedFile"] = true;

	
		$fdata["UploadCodeExpression"] = true;

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Document Download");

	
	
	
								$vdata["ShowIcon"] = true;
				
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Document upload");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

		$edata["maxFileSize"] = 10000;

		$edata["maxTotalFilesSize"] = 10000;

	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdatavacaciones["vac_archivo"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "vac_archivo";
//	per_ci
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "per_ci";
	$fdata["GoodName"] = "per_ci";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_vacaciones","per_ci");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_ci";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".personales.per_ci";

	
	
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


	$tdatavacaciones["per_ci"] = $fdata;
		$tdatavacaciones[".searchableFields"][] = "per_ci";


$tables_data["public.vacaciones"]=&$tdatavacaciones;
$field_labels["public_vacaciones"] = &$fieldLabelsvacaciones;
$fieldToolTips["public_vacaciones"] = &$fieldToolTipsvacaciones;
$placeHolders["public_vacaciones"] = &$placeHoldersvacaciones;
$page_titles["public_vacaciones"] = &$pageTitlesvacaciones;


changeTextControlsToDate( "public.vacaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.vacaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.vacaciones"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.vacaciones"][0] = $masterParams;
				$masterTablesData["public.vacaciones"][0]["masterKeys"] = array();
	$masterTablesData["public.vacaciones"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.vacaciones"][0]["detailKeys"] = array();
	$masterTablesData["public.vacaciones"][0]["detailKeys"][]="vac_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_vacaciones()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "\"public\".vacaciones.vac_cod,  \"public\".vacaciones.vac_cod_personal,  \"public\".vacaciones.vac_fecha_desde,  \"public\".vacaciones.vac_fecha_hasta,  \"public\".vacaciones.vac_dias_pedidos,  \"public\".vacaciones.vac_dias_usados,  \"public\".vacaciones.vac_descripcion,  \"public\".vacaciones.vac_periodo,  \"public\".vacaciones.vac_archivo,  \"public\".personales.per_ci";
$proto0["m_strFrom"] = "FROM \"public\".vacaciones  INNER JOIN \"public\".personales ON \"public\".vacaciones.vac_cod_personal = \"public\".personales.per_cod";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "ORDER BY \"public\".vacaciones.vac_cod DESC";
	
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
	"m_strName" => "vac_cod",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto6["m_sql"] = "\"public\".vacaciones.vac_cod";
$proto6["m_srcTableName"] = "public.vacaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "vac_cod_personal",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto8["m_sql"] = "\"public\".vacaciones.vac_cod_personal";
$proto8["m_srcTableName"] = "public.vacaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "vac_fecha_desde",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto10["m_sql"] = "\"public\".vacaciones.vac_fecha_desde";
$proto10["m_srcTableName"] = "public.vacaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "vac_fecha_hasta",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto12["m_sql"] = "\"public\".vacaciones.vac_fecha_hasta";
$proto12["m_srcTableName"] = "public.vacaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "vac_dias_pedidos",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto14["m_sql"] = "\"public\".vacaciones.vac_dias_pedidos";
$proto14["m_srcTableName"] = "public.vacaciones";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "vac_dias_usados",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto16["m_sql"] = "\"public\".vacaciones.vac_dias_usados";
$proto16["m_srcTableName"] = "public.vacaciones";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "vac_descripcion",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto18["m_sql"] = "\"public\".vacaciones.vac_descripcion";
$proto18["m_srcTableName"] = "public.vacaciones";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "vac_periodo",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto20["m_sql"] = "\"public\".vacaciones.vac_periodo";
$proto20["m_srcTableName"] = "public.vacaciones";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "vac_archivo",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto22["m_sql"] = "\"public\".vacaciones.vac_archivo";
$proto22["m_srcTableName"] = "public.vacaciones";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ci",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.vacaciones"
));

$proto24["m_sql"] = "\"public\".personales.per_ci";
$proto24["m_srcTableName"] = "public.vacaciones";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto26=array();
$proto26["m_link"] = "SQLL_MAIN";
			$proto27=array();
$proto27["m_strName"] = "public.vacaciones";
$proto27["m_srcTableName"] = "public.vacaciones";
$proto27["m_columns"] = array();
$proto27["m_columns"][] = "vac_cod";
$proto27["m_columns"][] = "vac_cod_personal";
$proto27["m_columns"][] = "vac_fecha_desde";
$proto27["m_columns"][] = "vac_fecha_hasta";
$proto27["m_columns"][] = "vac_dias_pedidos";
$proto27["m_columns"][] = "vac_dias_usados";
$proto27["m_columns"][] = "vac_descripcion";
$proto27["m_columns"][] = "vac_periodo";
$proto27["m_columns"][] = "vac_dias";
$proto27["m_columns"][] = "vac_archivo";
$obj = new SQLTable($proto27);

$proto26["m_table"] = $obj;
$proto26["m_sql"] = "\"public\".vacaciones";
$proto26["m_alias"] = "";
$proto26["m_srcTableName"] = "public.vacaciones";
$proto28=array();
$proto28["m_sql"] = "";
$proto28["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto28["m_column"]=$obj;
$proto28["m_contained"] = array();
$proto28["m_strCase"] = "";
$proto28["m_havingmode"] = false;
$proto28["m_inBrackets"] = false;
$proto28["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto28);

$proto26["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto26);

$proto0["m_fromlist"][]=$obj;
												$proto30=array();
$proto30["m_link"] = "SQLL_INNERJOIN";
			$proto31=array();
$proto31["m_strName"] = "public.personales";
$proto31["m_srcTableName"] = "public.vacaciones";
$proto31["m_columns"] = array();
$proto31["m_columns"][] = "per_cod";
$proto31["m_columns"][] = "categoria_cat_codigo";
$proto31["m_columns"][] = "departamentos_dep_cod";
$proto31["m_columns"][] = "dependencias_dep_cod";
$proto31["m_columns"][] = "paises_pai_cod";
$proto31["m_columns"][] = "ciudades_ciu_cod";
$proto31["m_columns"][] = "profesiones_pro_cod";
$proto31["m_columns"][] = "per_profesional";
$proto31["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto31["m_columns"][] = "per_institucion_origen";
$proto31["m_columns"][] = "cargos_car_cod";
$proto31["m_columns"][] = "per_nombre";
$proto31["m_columns"][] = "per_apellido";
$proto31["m_columns"][] = "per_ci";
$proto31["m_columns"][] = "per_sexo";
$proto31["m_columns"][] = "per_nacimiento";
$proto31["m_columns"][] = "per_est_civil";
$proto31["m_columns"][] = "per_gruposangre";
$proto31["m_columns"][] = "per_pcd";
$proto31["m_columns"][] = "per_domicilio";
$proto31["m_columns"][] = "per_barrio";
$proto31["m_columns"][] = "per_teleparticular";
$proto31["m_columns"][] = "per_telecelular";
$proto31["m_columns"][] = "per_email_part";
$proto31["m_columns"][] = "per_email_instit";
$proto31["m_columns"][] = "per_ruc";
$proto31["m_columns"][] = "per_contacto_eme";
$proto31["m_columns"][] = "per_tele_emer";
$proto31["m_columns"][] = "per_ingreso";
$proto31["m_columns"][] = "per_nombramiento";
$proto31["m_columns"][] = "per_estado";
$proto31["m_columns"][] = "per_usuario";
$proto31["m_columns"][] = "per_sede";
$obj = new SQLTable($proto31);

$proto30["m_table"] = $obj;
$proto30["m_sql"] = "INNER JOIN \"public\".personales ON \"public\".vacaciones.vac_cod_personal = \"public\".personales.per_cod";
$proto30["m_alias"] = "";
$proto30["m_srcTableName"] = "public.vacaciones";
$proto32=array();
$proto32["m_sql"] = "\"public\".personales.per_cod = \"public\".vacaciones.vac_cod_personal";
$proto32["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.vacaciones"
));

$proto32["m_column"]=$obj;
$proto32["m_contained"] = array();
$proto32["m_strCase"] = "= \"public\".vacaciones.vac_cod_personal";
$proto32["m_havingmode"] = false;
$proto32["m_inBrackets"] = false;
$proto32["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto32);

$proto30["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto30);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto34=array();
						$obj = new SQLField(array(
	"m_strName" => "vac_cod",
	"m_strTable" => "public.vacaciones",
	"m_srcTableName" => "public.vacaciones"
));

$proto34["m_column"]=$obj;
$proto34["m_bAsc"] = 0;
$proto34["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto34);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="public.vacaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_vacaciones = createSqlQuery_vacaciones();


	
		;

										

$tdatavacaciones[".sqlquery"] = $queryData_vacaciones;



include_once(getabspath("include/vacaciones_events.php"));
$tdatavacaciones[".hasEvents"] = true;

?>