<?php
$tdataturnos_actuales = array();
$tdataturnos_actuales[".searchableFields"] = array();
$tdataturnos_actuales[".ShortName"] = "turnos_actuales";
$tdataturnos_actuales[".OwnerID"] = "";
$tdataturnos_actuales[".OriginalTable"] = "public.turnos";


$tdataturnos_actuales[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataturnos_actuales[".originalPagesByType"] = $tdataturnos_actuales[".pagesByType"];
$tdataturnos_actuales[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataturnos_actuales[".originalPages"] = $tdataturnos_actuales[".pages"];
$tdataturnos_actuales[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataturnos_actuales[".originalDefaultPages"] = $tdataturnos_actuales[".defaultPages"];

//	field labels
$fieldLabelsturnos_actuales = array();
$fieldToolTipsturnos_actuales = array();
$pageTitlesturnos_actuales = array();
$placeHoldersturnos_actuales = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsturnos_actuales["Spanish"] = array();
	$fieldToolTipsturnos_actuales["Spanish"] = array();
	$placeHoldersturnos_actuales["Spanish"] = array();
	$pageTitlesturnos_actuales["Spanish"] = array();
	$fieldLabelsturnos_actuales["Spanish"]["tur_codigo"] = "Codigo";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_codigo"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_codigo"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_cod_personal"] = "Funcionario";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_cod_personal"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_cod_personal"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_descripcion"] = "Descripción";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_descripcion"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_descripcion"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_entrada"] = "Entrada";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_entrada"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_entrada"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_salida"] = "Salida";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_salida"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_salida"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_estado"] = "Estado";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_estado"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_estado"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_fecha_desde"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_fecha_desde"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_fecha_hasta"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_fecha_hasta"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_tolerancia"] = "Tolerancia";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_tolerancia"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_tolerancia"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_entrada_horas"] = "Entrada Horas";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_entrada_horas"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_entrada_horas"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_salida_horas"] = "Tur Salida Horas";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_salida_horas"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_salida_horas"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_horas"] = "Tur Horas";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_horas"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_horas"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_especiales"] = "Tur Especiales";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_especiales"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_especiales"] = "";
	$fieldLabelsturnos_actuales["Spanish"]["tur_sin_horas_dias_habiles"] = "Sin horas extras/adicionales en días hábiles";
	$fieldToolTipsturnos_actuales["Spanish"]["tur_sin_horas_dias_habiles"] = "";
	$placeHoldersturnos_actuales["Spanish"]["tur_sin_horas_dias_habiles"] = "";
	$pageTitlesturnos_actuales["Spanish"]["list"] = "Turno Actual";
	if (count($fieldToolTipsturnos_actuales["Spanish"]))
		$tdataturnos_actuales[".isUseToolTips"] = true;
}


	$tdataturnos_actuales[".NCSearch"] = true;



$tdataturnos_actuales[".shortTableName"] = "turnos_actuales";
$tdataturnos_actuales[".nSecOptions"] = 0;

$tdataturnos_actuales[".mainTableOwnerID"] = "";
$tdataturnos_actuales[".entityType"] = 1;
$tdataturnos_actuales[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataturnos_actuales[".strOriginalTableName"] = "public.turnos";

	



$tdataturnos_actuales[".showAddInPopup"] = false;

$tdataturnos_actuales[".showEditInPopup"] = false;

$tdataturnos_actuales[".showViewInPopup"] = false;

$tdataturnos_actuales[".listAjax"] = false;
//	temporary
//$tdataturnos_actuales[".listAjax"] = false;

	$tdataturnos_actuales[".audit"] = true;

	$tdataturnos_actuales[".locking"] = false;


$pages = $tdataturnos_actuales[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataturnos_actuales[".edit"] = true;
	$tdataturnos_actuales[".afterEditAction"] = 1;
	$tdataturnos_actuales[".closePopupAfterEdit"] = 1;
	$tdataturnos_actuales[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataturnos_actuales[".add"] = true;
$tdataturnos_actuales[".afterAddAction"] = 1;
$tdataturnos_actuales[".closePopupAfterAdd"] = 1;
$tdataturnos_actuales[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataturnos_actuales[".list"] = true;
}



$tdataturnos_actuales[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataturnos_actuales[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataturnos_actuales[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataturnos_actuales[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataturnos_actuales[".printFriendly"] = true;
}



$tdataturnos_actuales[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataturnos_actuales[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataturnos_actuales[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataturnos_actuales[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdataturnos_actuales[".ajaxCodeSnippetAdded"] = false;

$tdataturnos_actuales[".buttonsAdded"] = false;

$tdataturnos_actuales[".addPageEvents"] = false;

// use timepicker for search panel
$tdataturnos_actuales[".isUseTimeForSearch"] = true;


$tdataturnos_actuales[".badgeColor"] = "cd5c5c";


$tdataturnos_actuales[".allSearchFields"] = array();
$tdataturnos_actuales[".filterFields"] = array();
$tdataturnos_actuales[".requiredSearchFields"] = array();

$tdataturnos_actuales[".googleLikeFields"] = array();
$tdataturnos_actuales[".googleLikeFields"][] = "tur_codigo";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_cod_personal";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_descripcion";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_entrada";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_salida";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_estado";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_fecha_desde";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_fecha_hasta";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_tolerancia";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_entrada_horas";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_salida_horas";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_horas";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_especiales";
$tdataturnos_actuales[".googleLikeFields"][] = "tur_sin_horas_dias_habiles";



$tdataturnos_actuales[".tableType"] = "list";

$tdataturnos_actuales[".printerPageOrientation"] = 0;
$tdataturnos_actuales[".nPrinterPageScale"] = 100;

$tdataturnos_actuales[".nPrinterSplitRecords"] = 40;

$tdataturnos_actuales[".geocodingEnabled"] = false;










$tdataturnos_actuales[".pageSize"] = 20;

$tdataturnos_actuales[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataturnos_actuales[".strOrderBy"] = $tstrOrderBy;

$tdataturnos_actuales[".orderindexes"] = array();


$tdataturnos_actuales[".sqlHead"] = "SELECT tur_codigo,  tur_cod_personal,  tur_descripcion,  tur_entrada,  tur_salida,  tur_estado,  tur_fecha_desde,  tur_fecha_hasta,  tur_tolerancia,  tur_entrada_horas,  tur_salida_horas,  tur_horas,  tur_especiales,  tur_sin_horas_dias_habiles";
$tdataturnos_actuales[".sqlFrom"] = "FROM \"public\".turnos";
$tdataturnos_actuales[".sqlWhereExpr"] = "(tur_estado = '1')";
$tdataturnos_actuales[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataturnos_actuales[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataturnos_actuales[".arrGroupsPerPage"] = $arrGPP;

$tdataturnos_actuales[".highlightSearchResults"] = true;

$tableKeysturnos_actuales = array();
$tableKeysturnos_actuales[] = "tur_codigo";
$tdataturnos_actuales[".Keys"] = $tableKeysturnos_actuales;


$tdataturnos_actuales[".hideMobileList"] = array();




//	tur_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tur_codigo";
	$fdata["GoodName"] = "tur_codigo";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_codigo");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "tur_codigo";

		$fdata["sourceSingle"] = "tur_codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_codigo";

	
	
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


	$tdataturnos_actuales["tur_codigo"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_codigo";
//	tur_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tur_cod_personal";
	$fdata["GoodName"] = "tur_cod_personal";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tur_cod_personal";

		$fdata["sourceSingle"] = "tur_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_cod_personal";

	
	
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


	$tdataturnos_actuales["tur_cod_personal"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_cod_personal";
//	tur_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tur_descripcion";
	$fdata["GoodName"] = "tur_descripcion";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tur_descripcion";

		$fdata["sourceSingle"] = "tur_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdataturnos_actuales["tur_descripcion"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_descripcion";
//	tur_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "tur_entrada";
	$fdata["GoodName"] = "tur_entrada";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_entrada");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "tur_entrada";

		$fdata["sourceSingle"] = "tur_entrada";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_entrada";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 1,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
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


	$tdataturnos_actuales["tur_entrada"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_entrada";
//	tur_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "tur_salida";
	$fdata["GoodName"] = "tur_salida";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_salida");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "tur_salida";

		$fdata["sourceSingle"] = "tur_salida";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_salida";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 1,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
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


	$tdataturnos_actuales["tur_salida"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_salida";
//	tur_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "tur_estado";
	$fdata["GoodName"] = "tur_estado";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_estado");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tur_estado";

		$fdata["sourceSingle"] = "tur_estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_estado";

	
	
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
	$edata["LookupTable"] = "public.referenciales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "ref_valor";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "ref_descripcion";

				$edata["LookupWhereCode"] = true;


	
	$edata["LookupOrderBy"] = "ref_descripcion";

	
	
	
	

	
	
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


	$tdataturnos_actuales["tur_estado"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_estado";
//	tur_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "tur_fecha_desde";
	$fdata["GoodName"] = "tur_fecha_desde";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "tur_fecha_desde";

		$fdata["sourceSingle"] = "tur_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_fecha_desde";

	
	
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


	$tdataturnos_actuales["tur_fecha_desde"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_fecha_desde";
//	tur_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "tur_fecha_hasta";
	$fdata["GoodName"] = "tur_fecha_hasta";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "tur_fecha_hasta";

		$fdata["sourceSingle"] = "tur_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_fecha_hasta";

	
	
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


	$tdataturnos_actuales["tur_fecha_hasta"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_fecha_hasta";
//	tur_tolerancia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "tur_tolerancia";
	$fdata["GoodName"] = "tur_tolerancia";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_tolerancia");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tur_tolerancia";

		$fdata["sourceSingle"] = "tur_tolerancia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_tolerancia";

	
	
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
	$edata["LookupTable"] = "public.parametros";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "par_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "par_valor";

	

	
	$edata["LookupOrderBy"] = "par_valor";

	
	
	
	

	
	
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


	$tdataturnos_actuales["tur_tolerancia"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_tolerancia";
//	tur_entrada_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "tur_entrada_horas";
	$fdata["GoodName"] = "tur_entrada_horas";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_entrada_horas");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "tur_entrada_horas";

		$fdata["sourceSingle"] = "tur_entrada_horas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_entrada_horas";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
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


	$tdataturnos_actuales["tur_entrada_horas"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_entrada_horas";
//	tur_salida_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "tur_salida_horas";
	$fdata["GoodName"] = "tur_salida_horas";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_salida_horas");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "tur_salida_horas";

		$fdata["sourceSingle"] = "tur_salida_horas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_salida_horas";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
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


	$tdataturnos_actuales["tur_salida_horas"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_salida_horas";
//	tur_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "tur_horas";
	$fdata["GoodName"] = "tur_horas";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_horas");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tur_horas";

		$fdata["sourceSingle"] = "tur_horas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_horas";

	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdataturnos_actuales["tur_horas"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_horas";
//	tur_especiales
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "tur_especiales";
	$fdata["GoodName"] = "tur_especiales";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_especiales");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tur_especiales";

		$fdata["sourceSingle"] = "tur_especiales";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_especiales";

	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdataturnos_actuales["tur_especiales"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_especiales";
//	tur_sin_horas_dias_habiles
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "tur_sin_horas_dias_habiles";
	$fdata["GoodName"] = "tur_sin_horas_dias_habiles";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_actuales","tur_sin_horas_dias_habiles");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tur_sin_horas_dias_habiles";

		$fdata["sourceSingle"] = "tur_sin_horas_dias_habiles";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_sin_horas_dias_habiles";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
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
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdataturnos_actuales["tur_sin_horas_dias_habiles"] = $fdata;
		$tdataturnos_actuales[".searchableFields"][] = "tur_sin_horas_dias_habiles";


$tables_data["turnos_actuales"]=&$tdataturnos_actuales;
$field_labels["turnos_actuales"] = &$fieldLabelsturnos_actuales;
$fieldToolTips["turnos_actuales"] = &$fieldToolTipsturnos_actuales;
$placeHolders["turnos_actuales"] = &$placeHoldersturnos_actuales;
$page_titles["turnos_actuales"] = &$pageTitlesturnos_actuales;


changeTextControlsToDate( "turnos_actuales" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["turnos_actuales"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["turnos_actuales"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["turnos_actuales"][0] = $masterParams;
				$masterTablesData["turnos_actuales"][0]["masterKeys"] = array();
	$masterTablesData["turnos_actuales"][0]["masterKeys"][]="per_cod";
				$masterTablesData["turnos_actuales"][0]["detailKeys"] = array();
	$masterTablesData["turnos_actuales"][0]["detailKeys"][]="tur_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_turnos_actuales()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tur_codigo,  tur_cod_personal,  tur_descripcion,  tur_entrada,  tur_salida,  tur_estado,  tur_fecha_desde,  tur_fecha_hasta,  tur_tolerancia,  tur_entrada_horas,  tur_salida_horas,  tur_horas,  tur_especiales,  tur_sin_horas_dias_habiles";
$proto0["m_strFrom"] = "FROM \"public\".turnos";
$proto0["m_strWhere"] = "(tur_estado = '1')";
$proto0["m_strOrderBy"] = "";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "tur_estado = '1'";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "tur_estado",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "= '1'";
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
	"m_strName" => "tur_codigo",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto6["m_sql"] = "tur_codigo";
$proto6["m_srcTableName"] = "turnos_actuales";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_cod_personal",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto8["m_sql"] = "tur_cod_personal";
$proto8["m_srcTableName"] = "turnos_actuales";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_descripcion",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto10["m_sql"] = "tur_descripcion";
$proto10["m_srcTableName"] = "turnos_actuales";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_entrada",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto12["m_sql"] = "tur_entrada";
$proto12["m_srcTableName"] = "turnos_actuales";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_salida",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto14["m_sql"] = "tur_salida";
$proto14["m_srcTableName"] = "turnos_actuales";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_estado",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto16["m_sql"] = "tur_estado";
$proto16["m_srcTableName"] = "turnos_actuales";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_fecha_desde",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto18["m_sql"] = "tur_fecha_desde";
$proto18["m_srcTableName"] = "turnos_actuales";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_fecha_hasta",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto20["m_sql"] = "tur_fecha_hasta";
$proto20["m_srcTableName"] = "turnos_actuales";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_tolerancia",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto22["m_sql"] = "tur_tolerancia";
$proto22["m_srcTableName"] = "turnos_actuales";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_entrada_horas",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto24["m_sql"] = "tur_entrada_horas";
$proto24["m_srcTableName"] = "turnos_actuales";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_salida_horas",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto26["m_sql"] = "tur_salida_horas";
$proto26["m_srcTableName"] = "turnos_actuales";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_horas",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto28["m_sql"] = "tur_horas";
$proto28["m_srcTableName"] = "turnos_actuales";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_especiales",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto30["m_sql"] = "tur_especiales";
$proto30["m_srcTableName"] = "turnos_actuales";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_sin_horas_dias_habiles",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_actuales"
));

$proto32["m_sql"] = "tur_sin_horas_dias_habiles";
$proto32["m_srcTableName"] = "turnos_actuales";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto34=array();
$proto34["m_link"] = "SQLL_MAIN";
			$proto35=array();
$proto35["m_strName"] = "public.turnos";
$proto35["m_srcTableName"] = "turnos_actuales";
$proto35["m_columns"] = array();
$proto35["m_columns"][] = "tur_codigo";
$proto35["m_columns"][] = "tur_tipo";
$proto35["m_columns"][] = "tur_cod_personal";
$proto35["m_columns"][] = "tur_descripcion";
$proto35["m_columns"][] = "tur_entrada";
$proto35["m_columns"][] = "tur_salida";
$proto35["m_columns"][] = "tur_horas_trabajo";
$proto35["m_columns"][] = "tur_estado";
$proto35["m_columns"][] = "tur_fecha_desde";
$proto35["m_columns"][] = "tur_fecha_hasta";
$proto35["m_columns"][] = "tur_dias";
$proto35["m_columns"][] = "tur_tolerancia";
$proto35["m_columns"][] = "tur_entrada_horas";
$proto35["m_columns"][] = "tur_salida_horas";
$proto35["m_columns"][] = "tur_horas";
$proto35["m_columns"][] = "tur_especiales";
$proto35["m_columns"][] = "tur_horas_diferentes";
$proto35["m_columns"][] = "tur_sin_horas_dias_habiles";
$proto35["m_columns"][] = "tur_sin_limite_100";
$proto35["m_columns"][] = "tur_archivo";
$obj = new SQLTable($proto35);

$proto34["m_table"] = $obj;
$proto34["m_sql"] = "\"public\".turnos";
$proto34["m_alias"] = "";
$proto34["m_srcTableName"] = "turnos_actuales";
$proto36=array();
$proto36["m_sql"] = "";
$proto36["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto36["m_column"]=$obj;
$proto36["m_contained"] = array();
$proto36["m_strCase"] = "";
$proto36["m_havingmode"] = false;
$proto36["m_inBrackets"] = false;
$proto36["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto36);

$proto34["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto34);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="turnos_actuales";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_turnos_actuales = createSqlQuery_turnos_actuales();


	
		;

														

$tdataturnos_actuales[".sqlquery"] = $queryData_turnos_actuales;



$tdataturnos_actuales[".hasEvents"] = false;

?>