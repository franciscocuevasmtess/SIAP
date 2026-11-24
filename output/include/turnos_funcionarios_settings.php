<?php
$tdataturnos_funcionarios = array();
$tdataturnos_funcionarios[".searchableFields"] = array();
$tdataturnos_funcionarios[".ShortName"] = "turnos_funcionarios";
$tdataturnos_funcionarios[".OwnerID"] = "";
$tdataturnos_funcionarios[".OriginalTable"] = "public.turnos";


$tdataturnos_funcionarios[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataturnos_funcionarios[".originalPagesByType"] = $tdataturnos_funcionarios[".pagesByType"];
$tdataturnos_funcionarios[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataturnos_funcionarios[".originalPages"] = $tdataturnos_funcionarios[".pages"];
$tdataturnos_funcionarios[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataturnos_funcionarios[".originalDefaultPages"] = $tdataturnos_funcionarios[".defaultPages"];

//	field labels
$fieldLabelsturnos_funcionarios = array();
$fieldToolTipsturnos_funcionarios = array();
$pageTitlesturnos_funcionarios = array();
$placeHoldersturnos_funcionarios = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsturnos_funcionarios["Spanish"] = array();
	$fieldToolTipsturnos_funcionarios["Spanish"] = array();
	$placeHoldersturnos_funcionarios["Spanish"] = array();
	$pageTitlesturnos_funcionarios["Spanish"] = array();
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_codigo"] = "Tur Codigo";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_codigo"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_codigo"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_tipo"] = "Tipo";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_tipo"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_tipo"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_cod_personal"] = "Funcionario";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_cod_personal"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_cod_personal"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_descripcion"] = "Descripcion";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_descripcion"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_descripcion"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_entrada"] = "Entrada";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_entrada"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_entrada"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_salida"] = "Salida";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_salida"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_salida"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_horas_trabajo"] = "Horas trabajadas";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_horas_trabajo"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_horas_trabajo"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_estado"] = "Estado";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_estado"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_estado"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_fecha_desde"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_fecha_desde"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_fecha_hasta"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_fecha_hasta"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_dias"] = "Dias";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_dias"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_dias"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_tolerancia"] = "Tolerancia";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_tolerancia"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_tolerancia"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_entrada_horas"] = "Tur Entrada Horas";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_entrada_horas"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_entrada_horas"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_salida_horas"] = "Tur Salida Horas";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_salida_horas"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_salida_horas"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_horas"] = "Tur Horas";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_horas"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_horas"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_especiales"] = "Tur Especiales";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_especiales"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_especiales"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_horas_diferentes"] = "Tur Horas Diferentes";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_horas_diferentes"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_horas_diferentes"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_sin_horas_dias_habiles"] = "Sin horas extras/adicionales en días hábiles";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_sin_horas_dias_habiles"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_sin_horas_dias_habiles"] = "";
	$fieldLabelsturnos_funcionarios["Spanish"]["tur_sin_limite_100"] = "Sin limite 100%";
	$fieldToolTipsturnos_funcionarios["Spanish"]["tur_sin_limite_100"] = "";
	$placeHoldersturnos_funcionarios["Spanish"]["tur_sin_limite_100"] = "";
	if (count($fieldToolTipsturnos_funcionarios["Spanish"]))
		$tdataturnos_funcionarios[".isUseToolTips"] = true;
}


	$tdataturnos_funcionarios[".NCSearch"] = true;



$tdataturnos_funcionarios[".shortTableName"] = "turnos_funcionarios";
$tdataturnos_funcionarios[".nSecOptions"] = 0;

$tdataturnos_funcionarios[".mainTableOwnerID"] = "";
$tdataturnos_funcionarios[".entityType"] = 1;
$tdataturnos_funcionarios[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataturnos_funcionarios[".strOriginalTableName"] = "public.turnos";

	



$tdataturnos_funcionarios[".showAddInPopup"] = false;

$tdataturnos_funcionarios[".showEditInPopup"] = false;

$tdataturnos_funcionarios[".showViewInPopup"] = false;

$tdataturnos_funcionarios[".listAjax"] = false;
//	temporary
//$tdataturnos_funcionarios[".listAjax"] = false;

	$tdataturnos_funcionarios[".audit"] = true;

	$tdataturnos_funcionarios[".locking"] = false;


$pages = $tdataturnos_funcionarios[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataturnos_funcionarios[".edit"] = true;
	$tdataturnos_funcionarios[".afterEditAction"] = 1;
	$tdataturnos_funcionarios[".closePopupAfterEdit"] = 1;
	$tdataturnos_funcionarios[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataturnos_funcionarios[".add"] = true;
$tdataturnos_funcionarios[".afterAddAction"] = 1;
$tdataturnos_funcionarios[".closePopupAfterAdd"] = 1;
$tdataturnos_funcionarios[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataturnos_funcionarios[".list"] = true;
}



$tdataturnos_funcionarios[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataturnos_funcionarios[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataturnos_funcionarios[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataturnos_funcionarios[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataturnos_funcionarios[".printFriendly"] = true;
}



$tdataturnos_funcionarios[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataturnos_funcionarios[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataturnos_funcionarios[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataturnos_funcionarios[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdataturnos_funcionarios[".ajaxCodeSnippetAdded"] = false;

$tdataturnos_funcionarios[".buttonsAdded"] = false;

$tdataturnos_funcionarios[".addPageEvents"] = false;

// use timepicker for search panel
$tdataturnos_funcionarios[".isUseTimeForSearch"] = false;


$tdataturnos_funcionarios[".badgeColor"] = "E8926F";


$tdataturnos_funcionarios[".allSearchFields"] = array();
$tdataturnos_funcionarios[".filterFields"] = array();
$tdataturnos_funcionarios[".requiredSearchFields"] = array();

$tdataturnos_funcionarios[".googleLikeFields"] = array();
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_codigo";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_tipo";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_cod_personal";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_descripcion";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_entrada";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_salida";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_horas_trabajo";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_estado";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_fecha_desde";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_fecha_hasta";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_dias";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_tolerancia";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_entrada_horas";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_salida_horas";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_horas";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_especiales";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_horas_diferentes";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_sin_horas_dias_habiles";
$tdataturnos_funcionarios[".googleLikeFields"][] = "tur_sin_limite_100";



$tdataturnos_funcionarios[".tableType"] = "list";

$tdataturnos_funcionarios[".printerPageOrientation"] = 0;
$tdataturnos_funcionarios[".nPrinterPageScale"] = 100;

$tdataturnos_funcionarios[".nPrinterSplitRecords"] = 40;

$tdataturnos_funcionarios[".geocodingEnabled"] = false;










$tdataturnos_funcionarios[".pageSize"] = 20;

$tdataturnos_funcionarios[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataturnos_funcionarios[".strOrderBy"] = $tstrOrderBy;

$tdataturnos_funcionarios[".orderindexes"] = array();


$tdataturnos_funcionarios[".sqlHead"] = "SELECT tur_codigo,  	tur_tipo,  	tur_cod_personal,  	tur_descripcion,  	tur_entrada,  	tur_salida,  	tur_horas_trabajo,  	tur_estado,  	tur_fecha_desde,  	tur_fecha_hasta,  	tur_dias,  	tur_tolerancia,  	tur_entrada_horas,  	tur_salida_horas,  	tur_horas,  	tur_especiales,  	tur_horas_diferentes,  	tur_sin_horas_dias_habiles,  	tur_sin_limite_100";
$tdataturnos_funcionarios[".sqlFrom"] = "FROM turnos";
$tdataturnos_funcionarios[".sqlWhereExpr"] = "";
$tdataturnos_funcionarios[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataturnos_funcionarios[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataturnos_funcionarios[".arrGroupsPerPage"] = $arrGPP;

$tdataturnos_funcionarios[".highlightSearchResults"] = true;

$tableKeysturnos_funcionarios = array();
$tableKeysturnos_funcionarios[] = "tur_codigo";
$tdataturnos_funcionarios[".Keys"] = $tableKeysturnos_funcionarios;


$tdataturnos_funcionarios[".hideMobileList"] = array();




//	tur_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tur_codigo";
	$fdata["GoodName"] = "tur_codigo";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_codigo");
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


	$tdataturnos_funcionarios["tur_codigo"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_codigo";
//	tur_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tur_tipo";
	$fdata["GoodName"] = "tur_tipo";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tur_tipo";

		$fdata["sourceSingle"] = "tur_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_tipo";

	
	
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
	$edata["LookupTable"] = "public.tipos_turnos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tip_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tip_descripcion";

	

	
	$edata["LookupOrderBy"] = "tip_descripcion";

	
	
	
	

	
	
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


	$tdataturnos_funcionarios["tur_tipo"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_tipo";
//	tur_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tur_cod_personal";
	$fdata["GoodName"] = "tur_cod_personal";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_cod_personal");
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


	$tdataturnos_funcionarios["tur_cod_personal"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_cod_personal";
//	tur_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "tur_descripcion";
	$fdata["GoodName"] = "tur_descripcion";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_descripcion");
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


	$tdataturnos_funcionarios["tur_descripcion"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_descripcion";
//	tur_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "tur_entrada";
	$fdata["GoodName"] = "tur_entrada";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_entrada");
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


	$tdataturnos_funcionarios["tur_entrada"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_entrada";
//	tur_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "tur_salida";
	$fdata["GoodName"] = "tur_salida";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_salida");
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


	$tdataturnos_funcionarios["tur_salida"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_salida";
//	tur_horas_trabajo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "tur_horas_trabajo";
	$fdata["GoodName"] = "tur_horas_trabajo";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_horas_trabajo");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "tur_horas_trabajo";

		$fdata["sourceSingle"] = "tur_horas_trabajo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_horas_trabajo";

	
	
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


	$tdataturnos_funcionarios["tur_horas_trabajo"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_horas_trabajo";
//	tur_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "tur_estado";
	$fdata["GoodName"] = "tur_estado";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_estado");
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


	$tdataturnos_funcionarios["tur_estado"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_estado";
//	tur_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "tur_fecha_desde";
	$fdata["GoodName"] = "tur_fecha_desde";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_fecha_desde");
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


	$tdataturnos_funcionarios["tur_fecha_desde"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_fecha_desde";
//	tur_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "tur_fecha_hasta";
	$fdata["GoodName"] = "tur_fecha_hasta";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_fecha_hasta");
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


	$tdataturnos_funcionarios["tur_fecha_hasta"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_fecha_hasta";
//	tur_dias
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "tur_dias";
	$fdata["GoodName"] = "tur_dias";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_dias");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tur_dias";

		$fdata["sourceSingle"] = "tur_dias";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_dias";

	
	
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


	$tdataturnos_funcionarios["tur_dias"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_dias";
//	tur_tolerancia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "tur_tolerancia";
	$fdata["GoodName"] = "tur_tolerancia";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_tolerancia");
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


	$tdataturnos_funcionarios["tur_tolerancia"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_tolerancia";
//	tur_entrada_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "tur_entrada_horas";
	$fdata["GoodName"] = "tur_entrada_horas";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_entrada_horas");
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


	$tdataturnos_funcionarios["tur_entrada_horas"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_entrada_horas";
//	tur_salida_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "tur_salida_horas";
	$fdata["GoodName"] = "tur_salida_horas";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_salida_horas");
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


	$tdataturnos_funcionarios["tur_salida_horas"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_salida_horas";
//	tur_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "tur_horas";
	$fdata["GoodName"] = "tur_horas";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_horas");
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


	$tdataturnos_funcionarios["tur_horas"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_horas";
//	tur_especiales
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "tur_especiales";
	$fdata["GoodName"] = "tur_especiales";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_especiales");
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


	$tdataturnos_funcionarios["tur_especiales"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_especiales";
//	tur_horas_diferentes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "tur_horas_diferentes";
	$fdata["GoodName"] = "tur_horas_diferentes";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_horas_diferentes");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tur_horas_diferentes";

		$fdata["sourceSingle"] = "tur_horas_diferentes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_horas_diferentes";

	
	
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


	$tdataturnos_funcionarios["tur_horas_diferentes"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_horas_diferentes";
//	tur_sin_horas_dias_habiles
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "tur_sin_horas_dias_habiles";
	$fdata["GoodName"] = "tur_sin_horas_dias_habiles";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_sin_horas_dias_habiles");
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


	$tdataturnos_funcionarios["tur_sin_horas_dias_habiles"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_sin_horas_dias_habiles";
//	tur_sin_limite_100
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "tur_sin_limite_100";
	$fdata["GoodName"] = "tur_sin_limite_100";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("turnos_funcionarios","tur_sin_limite_100");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tur_sin_limite_100";

		$fdata["sourceSingle"] = "tur_sin_limite_100";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_sin_limite_100";

	
	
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


	$tdataturnos_funcionarios["tur_sin_limite_100"] = $fdata;
		$tdataturnos_funcionarios[".searchableFields"][] = "tur_sin_limite_100";


$tables_data["turnos_funcionarios"]=&$tdataturnos_funcionarios;
$field_labels["turnos_funcionarios"] = &$fieldLabelsturnos_funcionarios;
$fieldToolTips["turnos_funcionarios"] = &$fieldToolTipsturnos_funcionarios;
$placeHolders["turnos_funcionarios"] = &$placeHoldersturnos_funcionarios;
$page_titles["turnos_funcionarios"] = &$pageTitlesturnos_funcionarios;


changeTextControlsToDate( "turnos_funcionarios" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["turnos_funcionarios"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["turnos_funcionarios"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["turnos_funcionarios"][0] = $masterParams;
				$masterTablesData["turnos_funcionarios"][0]["masterKeys"] = array();
	$masterTablesData["turnos_funcionarios"][0]["masterKeys"][]="per_cod";
				$masterTablesData["turnos_funcionarios"][0]["detailKeys"] = array();
	$masterTablesData["turnos_funcionarios"][0]["detailKeys"][]="tur_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_turnos_funcionarios()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tur_codigo,  	tur_tipo,  	tur_cod_personal,  	tur_descripcion,  	tur_entrada,  	tur_salida,  	tur_horas_trabajo,  	tur_estado,  	tur_fecha_desde,  	tur_fecha_hasta,  	tur_dias,  	tur_tolerancia,  	tur_entrada_horas,  	tur_salida_horas,  	tur_horas,  	tur_especiales,  	tur_horas_diferentes,  	tur_sin_horas_dias_habiles,  	tur_sin_limite_100";
$proto0["m_strFrom"] = "FROM turnos";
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
	"m_strName" => "tur_codigo",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto6["m_sql"] = "tur_codigo";
$proto6["m_srcTableName"] = "turnos_funcionarios";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_tipo",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto8["m_sql"] = "tur_tipo";
$proto8["m_srcTableName"] = "turnos_funcionarios";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_cod_personal",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto10["m_sql"] = "tur_cod_personal";
$proto10["m_srcTableName"] = "turnos_funcionarios";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_descripcion",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto12["m_sql"] = "tur_descripcion";
$proto12["m_srcTableName"] = "turnos_funcionarios";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_entrada",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto14["m_sql"] = "tur_entrada";
$proto14["m_srcTableName"] = "turnos_funcionarios";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_salida",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto16["m_sql"] = "tur_salida";
$proto16["m_srcTableName"] = "turnos_funcionarios";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_horas_trabajo",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto18["m_sql"] = "tur_horas_trabajo";
$proto18["m_srcTableName"] = "turnos_funcionarios";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_estado",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto20["m_sql"] = "tur_estado";
$proto20["m_srcTableName"] = "turnos_funcionarios";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_fecha_desde",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto22["m_sql"] = "tur_fecha_desde";
$proto22["m_srcTableName"] = "turnos_funcionarios";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_fecha_hasta",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto24["m_sql"] = "tur_fecha_hasta";
$proto24["m_srcTableName"] = "turnos_funcionarios";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_dias",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto26["m_sql"] = "tur_dias";
$proto26["m_srcTableName"] = "turnos_funcionarios";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_tolerancia",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto28["m_sql"] = "tur_tolerancia";
$proto28["m_srcTableName"] = "turnos_funcionarios";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_entrada_horas",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto30["m_sql"] = "tur_entrada_horas";
$proto30["m_srcTableName"] = "turnos_funcionarios";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_salida_horas",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto32["m_sql"] = "tur_salida_horas";
$proto32["m_srcTableName"] = "turnos_funcionarios";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_horas",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto34["m_sql"] = "tur_horas";
$proto34["m_srcTableName"] = "turnos_funcionarios";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_especiales",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto36["m_sql"] = "tur_especiales";
$proto36["m_srcTableName"] = "turnos_funcionarios";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_horas_diferentes",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto38["m_sql"] = "tur_horas_diferentes";
$proto38["m_srcTableName"] = "turnos_funcionarios";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_sin_horas_dias_habiles",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto40["m_sql"] = "tur_sin_horas_dias_habiles";
$proto40["m_srcTableName"] = "turnos_funcionarios";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_sin_limite_100",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "turnos_funcionarios"
));

$proto42["m_sql"] = "tur_sin_limite_100";
$proto42["m_srcTableName"] = "turnos_funcionarios";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto44=array();
$proto44["m_link"] = "SQLL_MAIN";
			$proto45=array();
$proto45["m_strName"] = "public.turnos";
$proto45["m_srcTableName"] = "turnos_funcionarios";
$proto45["m_columns"] = array();
$proto45["m_columns"][] = "tur_codigo";
$proto45["m_columns"][] = "tur_tipo";
$proto45["m_columns"][] = "tur_cod_personal";
$proto45["m_columns"][] = "tur_descripcion";
$proto45["m_columns"][] = "tur_entrada";
$proto45["m_columns"][] = "tur_salida";
$proto45["m_columns"][] = "tur_horas_trabajo";
$proto45["m_columns"][] = "tur_estado";
$proto45["m_columns"][] = "tur_fecha_desde";
$proto45["m_columns"][] = "tur_fecha_hasta";
$proto45["m_columns"][] = "tur_dias";
$proto45["m_columns"][] = "tur_tolerancia";
$proto45["m_columns"][] = "tur_entrada_horas";
$proto45["m_columns"][] = "tur_salida_horas";
$proto45["m_columns"][] = "tur_horas";
$proto45["m_columns"][] = "tur_especiales";
$proto45["m_columns"][] = "tur_horas_diferentes";
$proto45["m_columns"][] = "tur_sin_horas_dias_habiles";
$proto45["m_columns"][] = "tur_sin_limite_100";
$proto45["m_columns"][] = "tur_archivo";
$obj = new SQLTable($proto45);

$proto44["m_table"] = $obj;
$proto44["m_sql"] = "turnos";
$proto44["m_alias"] = "";
$proto44["m_srcTableName"] = "turnos_funcionarios";
$proto46=array();
$proto46["m_sql"] = "";
$proto46["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto46["m_column"]=$obj;
$proto46["m_contained"] = array();
$proto46["m_strCase"] = "";
$proto46["m_havingmode"] = false;
$proto46["m_inBrackets"] = false;
$proto46["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto46);

$proto44["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto44);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="turnos_funcionarios";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_turnos_funcionarios = createSqlQuery_turnos_funcionarios();


	
		;

																			

$tdataturnos_funcionarios[".sqlquery"] = $queryData_turnos_funcionarios;



$tdataturnos_funcionarios[".hasEvents"] = false;

?>