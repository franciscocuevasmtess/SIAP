<?php
$tdataturnos = array();
$tdataturnos[".searchableFields"] = array();
$tdataturnos[".ShortName"] = "turnos";
$tdataturnos[".OwnerID"] = "";
$tdataturnos[".OriginalTable"] = "public.turnos";


$tdataturnos[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataturnos[".originalPagesByType"] = $tdataturnos[".pagesByType"];
$tdataturnos[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataturnos[".originalPages"] = $tdataturnos[".pages"];
$tdataturnos[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataturnos[".originalDefaultPages"] = $tdataturnos[".defaultPages"];

//	field labels
$fieldLabelsturnos = array();
$fieldToolTipsturnos = array();
$pageTitlesturnos = array();
$placeHoldersturnos = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsturnos["Spanish"] = array();
	$fieldToolTipsturnos["Spanish"] = array();
	$placeHoldersturnos["Spanish"] = array();
	$pageTitlesturnos["Spanish"] = array();
	$fieldLabelsturnos["Spanish"]["tur_codigo"] = "Codigo";
	$fieldToolTipsturnos["Spanish"]["tur_codigo"] = "";
	$placeHoldersturnos["Spanish"]["tur_codigo"] = "";
	$fieldLabelsturnos["Spanish"]["tur_tipo"] = "Tipo de turno";
	$fieldToolTipsturnos["Spanish"]["tur_tipo"] = "";
	$placeHoldersturnos["Spanish"]["tur_tipo"] = "";
	$fieldLabelsturnos["Spanish"]["tur_cod_personal"] = "Funcionario";
	$fieldToolTipsturnos["Spanish"]["tur_cod_personal"] = "";
	$placeHoldersturnos["Spanish"]["tur_cod_personal"] = "";
	$fieldLabelsturnos["Spanish"]["tur_descripcion"] = "Descripción";
	$fieldToolTipsturnos["Spanish"]["tur_descripcion"] = "";
	$placeHoldersturnos["Spanish"]["tur_descripcion"] = "";
	$fieldLabelsturnos["Spanish"]["tur_entrada"] = "Entrada";
	$fieldToolTipsturnos["Spanish"]["tur_entrada"] = "";
	$placeHoldersturnos["Spanish"]["tur_entrada"] = "";
	$fieldLabelsturnos["Spanish"]["tur_salida"] = "Salida";
	$fieldToolTipsturnos["Spanish"]["tur_salida"] = "";
	$placeHoldersturnos["Spanish"]["tur_salida"] = "";
	$fieldLabelsturnos["Spanish"]["tur_horas_trabajo"] = "Horas de trabajo";
	$fieldToolTipsturnos["Spanish"]["tur_horas_trabajo"] = "";
	$placeHoldersturnos["Spanish"]["tur_horas_trabajo"] = "";
	$fieldLabelsturnos["Spanish"]["tur_estado"] = "Estado";
	$fieldToolTipsturnos["Spanish"]["tur_estado"] = "";
	$placeHoldersturnos["Spanish"]["tur_estado"] = "";
	$fieldLabelsturnos["Spanish"]["tur_fecha_desde"] = "Desde";
	$fieldToolTipsturnos["Spanish"]["tur_fecha_desde"] = "";
	$placeHoldersturnos["Spanish"]["tur_fecha_desde"] = "";
	$fieldLabelsturnos["Spanish"]["tur_fecha_hasta"] = "Hasta";
	$fieldToolTipsturnos["Spanish"]["tur_fecha_hasta"] = "";
	$placeHoldersturnos["Spanish"]["tur_fecha_hasta"] = "";
	$fieldLabelsturnos["Spanish"]["tur_dias"] = "Tur Dias";
	$fieldToolTipsturnos["Spanish"]["tur_dias"] = "";
	$placeHoldersturnos["Spanish"]["tur_dias"] = "";
	$fieldLabelsturnos["Spanish"]["tur_tolerancia"] = "Tolerancia";
	$fieldToolTipsturnos["Spanish"]["tur_tolerancia"] = "";
	$placeHoldersturnos["Spanish"]["tur_tolerancia"] = "";
	$fieldLabelsturnos["Spanish"]["tur_entrada_horas"] = "Tur Entrada Horas";
	$fieldToolTipsturnos["Spanish"]["tur_entrada_horas"] = "";
	$placeHoldersturnos["Spanish"]["tur_entrada_horas"] = "";
	$fieldLabelsturnos["Spanish"]["tur_salida_horas"] = "Tur Salida Horas";
	$fieldToolTipsturnos["Spanish"]["tur_salida_horas"] = "";
	$placeHoldersturnos["Spanish"]["tur_salida_horas"] = "";
	$fieldLabelsturnos["Spanish"]["tur_horas"] = "Tur Horas";
	$fieldToolTipsturnos["Spanish"]["tur_horas"] = "";
	$placeHoldersturnos["Spanish"]["tur_horas"] = "";
	$fieldLabelsturnos["Spanish"]["tur_especiales"] = "Tur Especiales";
	$fieldToolTipsturnos["Spanish"]["tur_especiales"] = "";
	$placeHoldersturnos["Spanish"]["tur_especiales"] = "";
	$fieldLabelsturnos["Spanish"]["tur_horas_diferentes"] = "Tur Horas Diferentes";
	$fieldToolTipsturnos["Spanish"]["tur_horas_diferentes"] = "";
	$placeHoldersturnos["Spanish"]["tur_horas_diferentes"] = "";
	$fieldLabelsturnos["Spanish"]["tur_sin_horas_dias_habiles"] = "Sin horas extras/adicionales en días hábiles";
	$fieldToolTipsturnos["Spanish"]["tur_sin_horas_dias_habiles"] = "";
	$placeHoldersturnos["Spanish"]["tur_sin_horas_dias_habiles"] = "";
	$fieldLabelsturnos["Spanish"]["tur_sin_limite_100"] = "Sin límite en horas adicionales 100%";
	$fieldToolTipsturnos["Spanish"]["tur_sin_limite_100"] = "";
	$placeHoldersturnos["Spanish"]["tur_sin_limite_100"] = "";
	$fieldLabelsturnos["Spanish"]["tur_archivo"] = "Documento";
	$fieldToolTipsturnos["Spanish"]["tur_archivo"] = "";
	$placeHoldersturnos["Spanish"]["tur_archivo"] = "";
	if (count($fieldToolTipsturnos["Spanish"]))
		$tdataturnos[".isUseToolTips"] = true;
}


	$tdataturnos[".NCSearch"] = true;



$tdataturnos[".shortTableName"] = "turnos";
$tdataturnos[".nSecOptions"] = 0;

$tdataturnos[".mainTableOwnerID"] = "";
$tdataturnos[".entityType"] = 0;
$tdataturnos[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataturnos[".strOriginalTableName"] = "public.turnos";

	



$tdataturnos[".showAddInPopup"] = false;

$tdataturnos[".showEditInPopup"] = false;

$tdataturnos[".showViewInPopup"] = false;

$tdataturnos[".listAjax"] = false;
//	temporary
//$tdataturnos[".listAjax"] = false;

	$tdataturnos[".audit"] = true;

	$tdataturnos[".locking"] = false;


$pages = $tdataturnos[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataturnos[".edit"] = true;
	$tdataturnos[".afterEditAction"] = 0;
	$tdataturnos[".closePopupAfterEdit"] = 1;
	$tdataturnos[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdataturnos[".add"] = true;
$tdataturnos[".afterAddAction"] = 0;
$tdataturnos[".closePopupAfterAdd"] = 1;
$tdataturnos[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdataturnos[".list"] = true;
}



$tdataturnos[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataturnos[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataturnos[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataturnos[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataturnos[".printFriendly"] = true;
}



$tdataturnos[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataturnos[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataturnos[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataturnos[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																								

$tdataturnos[".ajaxCodeSnippetAdded"] = false;

$tdataturnos[".buttonsAdded"] = false;

$tdataturnos[".addPageEvents"] = true;

// use timepicker for search panel
$tdataturnos[".isUseTimeForSearch"] = true;


$tdataturnos[".badgeColor"] = "5f9ea0";


$tdataturnos[".allSearchFields"] = array();
$tdataturnos[".filterFields"] = array();
$tdataturnos[".requiredSearchFields"] = array();

$tdataturnos[".googleLikeFields"] = array();
$tdataturnos[".googleLikeFields"][] = "tur_codigo";
$tdataturnos[".googleLikeFields"][] = "tur_tipo";
$tdataturnos[".googleLikeFields"][] = "tur_cod_personal";
$tdataturnos[".googleLikeFields"][] = "tur_descripcion";
$tdataturnos[".googleLikeFields"][] = "tur_entrada";
$tdataturnos[".googleLikeFields"][] = "tur_salida";
$tdataturnos[".googleLikeFields"][] = "tur_horas_trabajo";
$tdataturnos[".googleLikeFields"][] = "tur_estado";
$tdataturnos[".googleLikeFields"][] = "tur_fecha_desde";
$tdataturnos[".googleLikeFields"][] = "tur_fecha_hasta";
$tdataturnos[".googleLikeFields"][] = "tur_dias";
$tdataturnos[".googleLikeFields"][] = "tur_tolerancia";
$tdataturnos[".googleLikeFields"][] = "tur_entrada_horas";
$tdataturnos[".googleLikeFields"][] = "tur_salida_horas";
$tdataturnos[".googleLikeFields"][] = "tur_horas";
$tdataturnos[".googleLikeFields"][] = "tur_especiales";
$tdataturnos[".googleLikeFields"][] = "tur_horas_diferentes";
$tdataturnos[".googleLikeFields"][] = "tur_sin_horas_dias_habiles";
$tdataturnos[".googleLikeFields"][] = "tur_sin_limite_100";
$tdataturnos[".googleLikeFields"][] = "tur_archivo";



$tdataturnos[".tableType"] = "list";

$tdataturnos[".printerPageOrientation"] = 0;
$tdataturnos[".nPrinterPageScale"] = 100;

$tdataturnos[".nPrinterSplitRecords"] = 40;

$tdataturnos[".geocodingEnabled"] = false;










$tdataturnos[".pageSize"] = 20;

$tdataturnos[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataturnos[".strOrderBy"] = $tstrOrderBy;

$tdataturnos[".orderindexes"] = array();


$tdataturnos[".sqlHead"] = "SELECT tur_codigo,  	tur_tipo,  	tur_cod_personal,  	tur_descripcion,  	tur_entrada,  	tur_salida,  	tur_horas_trabajo,  	tur_estado,  	tur_fecha_desde,  	tur_fecha_hasta,  	tur_dias,  	tur_tolerancia,  	tur_entrada_horas,  	tur_salida_horas,  	tur_horas,  	tur_especiales,  	tur_horas_diferentes,  	tur_sin_horas_dias_habiles,  	tur_sin_limite_100,  	tur_archivo";
$tdataturnos[".sqlFrom"] = "FROM \"public\".turnos";
$tdataturnos[".sqlWhereExpr"] = "";
$tdataturnos[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataturnos[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataturnos[".arrGroupsPerPage"] = $arrGPP;

$tdataturnos[".highlightSearchResults"] = true;

$tableKeysturnos = array();
$tableKeysturnos[] = "tur_codigo";
$tdataturnos[".Keys"] = $tableKeysturnos;


$tdataturnos[".hideMobileList"] = array();




//	tur_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tur_codigo";
	$fdata["GoodName"] = "tur_codigo";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_codigo");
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


	$tdataturnos["tur_codigo"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_codigo";
//	tur_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tur_tipo";
	$fdata["GoodName"] = "tur_tipo";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_tipo");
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


	$tdataturnos["tur_tipo"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_tipo";
//	tur_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tur_cod_personal";
	$fdata["GoodName"] = "tur_cod_personal";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_cod_personal");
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


	$tdataturnos["tur_cod_personal"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_cod_personal";
//	tur_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "tur_descripcion";
	$fdata["GoodName"] = "tur_descripcion";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_descripcion");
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


	
	



		$edata["IsRequired"] = true;

	
	
	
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


	$tdataturnos["tur_descripcion"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_descripcion";
//	tur_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "tur_entrada";
	$fdata["GoodName"] = "tur_entrada";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_entrada");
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


	$tdataturnos["tur_entrada"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_entrada";
//	tur_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "tur_salida";
	$fdata["GoodName"] = "tur_salida";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_salida");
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


	$tdataturnos["tur_salida"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_salida";
//	tur_horas_trabajo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "tur_horas_trabajo";
	$fdata["GoodName"] = "tur_horas_trabajo";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_horas_trabajo");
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


	$tdataturnos["tur_horas_trabajo"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_horas_trabajo";
//	tur_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "tur_estado";
	$fdata["GoodName"] = "tur_estado";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_estado");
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


	$tdataturnos["tur_estado"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_estado";
//	tur_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "tur_fecha_desde";
	$fdata["GoodName"] = "tur_fecha_desde";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_fecha_desde");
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


	$tdataturnos["tur_fecha_desde"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_fecha_desde";
//	tur_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "tur_fecha_hasta";
	$fdata["GoodName"] = "tur_fecha_hasta";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_fecha_hasta");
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


	$tdataturnos["tur_fecha_hasta"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_fecha_hasta";
//	tur_dias
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "tur_dias";
	$fdata["GoodName"] = "tur_dias";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_dias");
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


	$tdataturnos["tur_dias"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_dias";
//	tur_tolerancia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "tur_tolerancia";
	$fdata["GoodName"] = "tur_tolerancia";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_tolerancia");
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
	$edata["LookupTable"] = "public.tolerancias_entrada";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tol_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tol_valor";

	

	
	$edata["LookupOrderBy"] = "tol_valor";

	
	
	
	

	
	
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


	$tdataturnos["tur_tolerancia"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_tolerancia";
//	tur_entrada_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "tur_entrada_horas";
	$fdata["GoodName"] = "tur_entrada_horas";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_entrada_horas");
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


	$tdataturnos["tur_entrada_horas"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_entrada_horas";
//	tur_salida_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "tur_salida_horas";
	$fdata["GoodName"] = "tur_salida_horas";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_salida_horas");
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


	$tdataturnos["tur_salida_horas"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_salida_horas";
//	tur_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "tur_horas";
	$fdata["GoodName"] = "tur_horas";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_horas");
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


	$tdataturnos["tur_horas"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_horas";
//	tur_especiales
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "tur_especiales";
	$fdata["GoodName"] = "tur_especiales";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_especiales");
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


	$tdataturnos["tur_especiales"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_especiales";
//	tur_horas_diferentes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "tur_horas_diferentes";
	$fdata["GoodName"] = "tur_horas_diferentes";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_horas_diferentes");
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


	$tdataturnos["tur_horas_diferentes"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_horas_diferentes";
//	tur_sin_horas_dias_habiles
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "tur_sin_horas_dias_habiles";
	$fdata["GoodName"] = "tur_sin_horas_dias_habiles";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_sin_horas_dias_habiles");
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


	$tdataturnos["tur_sin_horas_dias_habiles"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_sin_horas_dias_habiles";
//	tur_sin_limite_100
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "tur_sin_limite_100";
	$fdata["GoodName"] = "tur_sin_limite_100";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_sin_limite_100");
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


	$tdataturnos["tur_sin_limite_100"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_sin_limite_100";
//	tur_archivo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "tur_archivo";
	$fdata["GoodName"] = "tur_archivo";
	$fdata["ownerTable"] = "public.turnos";
	$fdata["Label"] = GetFieldLabel("public_turnos","tur_archivo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "tur_archivo";

		$fdata["sourceSingle"] = "tur_archivo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tur_archivo";

		$fdata["DeleteAssociatedFile"] = true;

	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Document Download");

	
	
	
								$vdata["ShowIcon"] = true;
			$vdata["DisplayPDF"] = true;
		
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Document upload");

	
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


	$tdataturnos["tur_archivo"] = $fdata;
		$tdataturnos[".searchableFields"][] = "tur_archivo";


$tables_data["public.turnos"]=&$tdataturnos;
$field_labels["public_turnos"] = &$fieldLabelsturnos;
$fieldToolTips["public_turnos"] = &$fieldToolTipsturnos;
$placeHolders["public_turnos"] = &$placeHoldersturnos;
$page_titles["public_turnos"] = &$pageTitlesturnos;


changeTextControlsToDate( "public.turnos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.turnos"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.turnos"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.turnos"][0] = $masterParams;
				$masterTablesData["public.turnos"][0]["masterKeys"] = array();
	$masterTablesData["public.turnos"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.turnos"][0]["detailKeys"] = array();
	$masterTablesData["public.turnos"][0]["detailKeys"][]="tur_cod_personal";
		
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
					$masterTablesData["public.turnos"][1] = $masterParams;
				$masterTablesData["public.turnos"][1]["masterKeys"] = array();
	$masterTablesData["public.turnos"][1]["masterKeys"][]="per_cod";
				$masterTablesData["public.turnos"][1]["detailKeys"] = array();
	$masterTablesData["public.turnos"][1]["detailKeys"][]="tur_cod_personal";
		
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
					$masterTablesData["public.turnos"][2] = $masterParams;
				$masterTablesData["public.turnos"][2]["masterKeys"] = array();
	$masterTablesData["public.turnos"][2]["masterKeys"][]="per_cod";
				$masterTablesData["public.turnos"][2]["detailKeys"] = array();
	$masterTablesData["public.turnos"][2]["detailKeys"][]="tur_cod_personal";
		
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
					$masterTablesData["public.turnos"][3] = $masterParams;
				$masterTablesData["public.turnos"][3]["masterKeys"] = array();
	$masterTablesData["public.turnos"][3]["masterKeys"][]="per_cod";
				$masterTablesData["public.turnos"][3]["detailKeys"] = array();
	$masterTablesData["public.turnos"][3]["detailKeys"][]="tur_cod_personal";
		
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
					$masterTablesData["public.turnos"][4] = $masterParams;
				$masterTablesData["public.turnos"][4]["masterKeys"] = array();
	$masterTablesData["public.turnos"][4]["masterKeys"][]="per_cod";
				$masterTablesData["public.turnos"][4]["detailKeys"] = array();
	$masterTablesData["public.turnos"][4]["detailKeys"][]="tur_cod_personal";
		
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
					$masterTablesData["public.turnos"][5] = $masterParams;
				$masterTablesData["public.turnos"][5]["masterKeys"] = array();
	$masterTablesData["public.turnos"][5]["masterKeys"][]="per_cod";
				$masterTablesData["public.turnos"][5]["detailKeys"] = array();
	$masterTablesData["public.turnos"][5]["detailKeys"][]="tur_cod_personal";
		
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
					$masterTablesData["public.turnos"][6] = $masterParams;
				$masterTablesData["public.turnos"][6]["masterKeys"] = array();
	$masterTablesData["public.turnos"][6]["masterKeys"][]="per_cod";
				$masterTablesData["public.turnos"][6]["detailKeys"] = array();
	$masterTablesData["public.turnos"][6]["detailKeys"][]="tur_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_turnos()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tur_codigo,  	tur_tipo,  	tur_cod_personal,  	tur_descripcion,  	tur_entrada,  	tur_salida,  	tur_horas_trabajo,  	tur_estado,  	tur_fecha_desde,  	tur_fecha_hasta,  	tur_dias,  	tur_tolerancia,  	tur_entrada_horas,  	tur_salida_horas,  	tur_horas,  	tur_especiales,  	tur_horas_diferentes,  	tur_sin_horas_dias_habiles,  	tur_sin_limite_100,  	tur_archivo";
$proto0["m_strFrom"] = "FROM \"public\".turnos";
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
	"m_srcTableName" => "public.turnos"
));

$proto6["m_sql"] = "tur_codigo";
$proto6["m_srcTableName"] = "public.turnos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_tipo",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto8["m_sql"] = "tur_tipo";
$proto8["m_srcTableName"] = "public.turnos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_cod_personal",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto10["m_sql"] = "tur_cod_personal";
$proto10["m_srcTableName"] = "public.turnos";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_descripcion",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto12["m_sql"] = "tur_descripcion";
$proto12["m_srcTableName"] = "public.turnos";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_entrada",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto14["m_sql"] = "tur_entrada";
$proto14["m_srcTableName"] = "public.turnos";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_salida",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto16["m_sql"] = "tur_salida";
$proto16["m_srcTableName"] = "public.turnos";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_horas_trabajo",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto18["m_sql"] = "tur_horas_trabajo";
$proto18["m_srcTableName"] = "public.turnos";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_estado",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto20["m_sql"] = "tur_estado";
$proto20["m_srcTableName"] = "public.turnos";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_fecha_desde",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto22["m_sql"] = "tur_fecha_desde";
$proto22["m_srcTableName"] = "public.turnos";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_fecha_hasta",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto24["m_sql"] = "tur_fecha_hasta";
$proto24["m_srcTableName"] = "public.turnos";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_dias",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto26["m_sql"] = "tur_dias";
$proto26["m_srcTableName"] = "public.turnos";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_tolerancia",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto28["m_sql"] = "tur_tolerancia";
$proto28["m_srcTableName"] = "public.turnos";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_entrada_horas",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto30["m_sql"] = "tur_entrada_horas";
$proto30["m_srcTableName"] = "public.turnos";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_salida_horas",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto32["m_sql"] = "tur_salida_horas";
$proto32["m_srcTableName"] = "public.turnos";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_horas",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto34["m_sql"] = "tur_horas";
$proto34["m_srcTableName"] = "public.turnos";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_especiales",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto36["m_sql"] = "tur_especiales";
$proto36["m_srcTableName"] = "public.turnos";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_horas_diferentes",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto38["m_sql"] = "tur_horas_diferentes";
$proto38["m_srcTableName"] = "public.turnos";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_sin_horas_dias_habiles",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto40["m_sql"] = "tur_sin_horas_dias_habiles";
$proto40["m_srcTableName"] = "public.turnos";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_sin_limite_100",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto42["m_sql"] = "tur_sin_limite_100";
$proto42["m_srcTableName"] = "public.turnos";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "tur_archivo",
	"m_strTable" => "public.turnos",
	"m_srcTableName" => "public.turnos"
));

$proto44["m_sql"] = "tur_archivo";
$proto44["m_srcTableName"] = "public.turnos";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto46=array();
$proto46["m_link"] = "SQLL_MAIN";
			$proto47=array();
$proto47["m_strName"] = "public.turnos";
$proto47["m_srcTableName"] = "public.turnos";
$proto47["m_columns"] = array();
$proto47["m_columns"][] = "tur_codigo";
$proto47["m_columns"][] = "tur_tipo";
$proto47["m_columns"][] = "tur_cod_personal";
$proto47["m_columns"][] = "tur_descripcion";
$proto47["m_columns"][] = "tur_entrada";
$proto47["m_columns"][] = "tur_salida";
$proto47["m_columns"][] = "tur_horas_trabajo";
$proto47["m_columns"][] = "tur_estado";
$proto47["m_columns"][] = "tur_fecha_desde";
$proto47["m_columns"][] = "tur_fecha_hasta";
$proto47["m_columns"][] = "tur_dias";
$proto47["m_columns"][] = "tur_tolerancia";
$proto47["m_columns"][] = "tur_entrada_horas";
$proto47["m_columns"][] = "tur_salida_horas";
$proto47["m_columns"][] = "tur_horas";
$proto47["m_columns"][] = "tur_especiales";
$proto47["m_columns"][] = "tur_horas_diferentes";
$proto47["m_columns"][] = "tur_sin_horas_dias_habiles";
$proto47["m_columns"][] = "tur_sin_limite_100";
$proto47["m_columns"][] = "tur_archivo";
$obj = new SQLTable($proto47);

$proto46["m_table"] = $obj;
$proto46["m_sql"] = "\"public\".turnos";
$proto46["m_alias"] = "";
$proto46["m_srcTableName"] = "public.turnos";
$proto48=array();
$proto48["m_sql"] = "";
$proto48["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto48["m_column"]=$obj;
$proto48["m_contained"] = array();
$proto48["m_strCase"] = "";
$proto48["m_havingmode"] = false;
$proto48["m_inBrackets"] = false;
$proto48["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto48);

$proto46["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto46);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.turnos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_turnos = createSqlQuery_turnos();


	
		;

																				

$tdataturnos[".sqlquery"] = $queryData_turnos;



include_once(getabspath("include/turnos_events.php"));
$tdataturnos[".hasEvents"] = true;

?>