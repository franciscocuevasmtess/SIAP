<?php
$tdatatipos_ocurrencias_vacaciones = array();
$tdatatipos_ocurrencias_vacaciones[".searchableFields"] = array();
$tdatatipos_ocurrencias_vacaciones[".ShortName"] = "tipos_ocurrencias_vacaciones";
$tdatatipos_ocurrencias_vacaciones[".OwnerID"] = "";
$tdatatipos_ocurrencias_vacaciones[".OriginalTable"] = "public.tipos_ocurrencias";


$tdatatipos_ocurrencias_vacaciones[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatatipos_ocurrencias_vacaciones[".originalPagesByType"] = $tdatatipos_ocurrencias_vacaciones[".pagesByType"];
$tdatatipos_ocurrencias_vacaciones[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatatipos_ocurrencias_vacaciones[".originalPages"] = $tdatatipos_ocurrencias_vacaciones[".pages"];
$tdatatipos_ocurrencias_vacaciones[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatatipos_ocurrencias_vacaciones[".originalDefaultPages"] = $tdatatipos_ocurrencias_vacaciones[".defaultPages"];

//	field labels
$fieldLabelstipos_ocurrencias_vacaciones = array();
$fieldToolTipstipos_ocurrencias_vacaciones = array();
$pageTitlestipos_ocurrencias_vacaciones = array();
$placeHolderstipos_ocurrencias_vacaciones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"] = array();
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"] = array();
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"] = array();
	$pageTitlestipos_ocurrencias_vacaciones["Spanish"] = array();
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_cod"] = "Tip Cod";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_cod"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_cod"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_descripcion"] = "Descripción";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_descripcion"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_descripcion"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_cantidad_maxima_mes"] = "Cantidad Máxima Mes";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_cantidad_maxima_mes"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_cantidad_maxima_mes"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_cantidad_maxima_anho"] = "Cantidad Máxima Año";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_cantidad_maxima_anho"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_cantidad_maxima_anho"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_dias"] = "Tipo";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_dias"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_dias"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_codigo"] = "Codigo";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_codigo"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_codigo"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_horas_extras"] = "Horas Extras";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_horas_extras"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_horas_extras"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_sin_horas"] = "Sin Horas Extras";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_sin_horas"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_sin_horas"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_asistencia"] = "Justifica Asistencia";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_asistencia"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_asistencia"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_llegada_tardia"] = "Justifica Llegada Tardia";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_llegada_tardia"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_llegada_tardia"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_salida_temprana"] = "Justifica Salida Temprana";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_salida_temprana"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_salida_temprana"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_compensacion"] = "Compensación";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_compensacion"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_compensacion"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_estado"] = "Estado";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_estado"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_estado"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_presentacion_cantidad"] = "Tiempo permitido(Hrs)";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_presentacion_cantidad"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_presentacion_cantidad"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_presentacion_referencia"] = "Evento de Referencia";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_presentacion_referencia"] = "";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_presentacion_referencia"] = "";
	$fieldLabelstipos_ocurrencias_vacaciones["Spanish"]["tip_genero_permitido"] = "Género permitido";
	$fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]["tip_genero_permitido"] = "Género al cual se aplicara el permiso";
	$placeHolderstipos_ocurrencias_vacaciones["Spanish"]["tip_genero_permitido"] = "Género al cual se aplicara el permiso";
	if (count($fieldToolTipstipos_ocurrencias_vacaciones["Spanish"]))
		$tdatatipos_ocurrencias_vacaciones[".isUseToolTips"] = true;
}


	$tdatatipos_ocurrencias_vacaciones[".NCSearch"] = true;



$tdatatipos_ocurrencias_vacaciones[".shortTableName"] = "tipos_ocurrencias_vacaciones";
$tdatatipos_ocurrencias_vacaciones[".nSecOptions"] = 0;

$tdatatipos_ocurrencias_vacaciones[".mainTableOwnerID"] = "";
$tdatatipos_ocurrencias_vacaciones[".entityType"] = 1;
$tdatatipos_ocurrencias_vacaciones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatatipos_ocurrencias_vacaciones[".strOriginalTableName"] = "public.tipos_ocurrencias";

	



$tdatatipos_ocurrencias_vacaciones[".showAddInPopup"] = false;

$tdatatipos_ocurrencias_vacaciones[".showEditInPopup"] = false;

$tdatatipos_ocurrencias_vacaciones[".showViewInPopup"] = false;

$tdatatipos_ocurrencias_vacaciones[".listAjax"] = false;
//	temporary
//$tdatatipos_ocurrencias_vacaciones[".listAjax"] = false;

	$tdatatipos_ocurrencias_vacaciones[".audit"] = true;

	$tdatatipos_ocurrencias_vacaciones[".locking"] = false;


$pages = $tdatatipos_ocurrencias_vacaciones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatatipos_ocurrencias_vacaciones[".edit"] = true;
	$tdatatipos_ocurrencias_vacaciones[".afterEditAction"] = 0;
	$tdatatipos_ocurrencias_vacaciones[".closePopupAfterEdit"] = 1;
	$tdatatipos_ocurrencias_vacaciones[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatatipos_ocurrencias_vacaciones[".add"] = true;
$tdatatipos_ocurrencias_vacaciones[".afterAddAction"] = 0;
$tdatatipos_ocurrencias_vacaciones[".closePopupAfterAdd"] = 1;
$tdatatipos_ocurrencias_vacaciones[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatatipos_ocurrencias_vacaciones[".list"] = true;
}



$tdatatipos_ocurrencias_vacaciones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatatipos_ocurrencias_vacaciones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatatipos_ocurrencias_vacaciones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatatipos_ocurrencias_vacaciones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatatipos_ocurrencias_vacaciones[".printFriendly"] = true;
}



$tdatatipos_ocurrencias_vacaciones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatatipos_ocurrencias_vacaciones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatatipos_ocurrencias_vacaciones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatatipos_ocurrencias_vacaciones[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatatipos_ocurrencias_vacaciones[".ajaxCodeSnippetAdded"] = false;

$tdatatipos_ocurrencias_vacaciones[".buttonsAdded"] = false;

$tdatatipos_ocurrencias_vacaciones[".addPageEvents"] = false;

// use timepicker for search panel
$tdatatipos_ocurrencias_vacaciones[".isUseTimeForSearch"] = false;


$tdatatipos_ocurrencias_vacaciones[".badgeColor"] = "6DA5C8";


$tdatatipos_ocurrencias_vacaciones[".allSearchFields"] = array();
$tdatatipos_ocurrencias_vacaciones[".filterFields"] = array();
$tdatatipos_ocurrencias_vacaciones[".requiredSearchFields"] = array();

$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"] = array();
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_cod";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_descripcion";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_cantidad_maxima_mes";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_cantidad_maxima_anho";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_dias";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_codigo";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_horas_extras";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_sin_horas";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_compensacion";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_estado";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_llegada_tardia";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_asistencia";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_salida_temprana";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_presentacion_cantidad";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_presentacion_referencia";
$tdatatipos_ocurrencias_vacaciones[".googleLikeFields"][] = "tip_genero_permitido";



$tdatatipos_ocurrencias_vacaciones[".tableType"] = "list";

$tdatatipos_ocurrencias_vacaciones[".printerPageOrientation"] = 0;
$tdatatipos_ocurrencias_vacaciones[".nPrinterPageScale"] = 100;

$tdatatipos_ocurrencias_vacaciones[".nPrinterSplitRecords"] = 40;

$tdatatipos_ocurrencias_vacaciones[".geocodingEnabled"] = false;










$tdatatipos_ocurrencias_vacaciones[".pageSize"] = 20;

$tdatatipos_ocurrencias_vacaciones[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatatipos_ocurrencias_vacaciones[".strOrderBy"] = $tstrOrderBy;

$tdatatipos_ocurrencias_vacaciones[".orderindexes"] = array();


$tdatatipos_ocurrencias_vacaciones[".sqlHead"] = "SELECT tip_cod,    tip_descripcion,    tip_cantidad_maxima_mes,    tip_cantidad_maxima_anho,    tip_dias,    tip_codigo,    tip_horas_extras,    tip_sin_horas,    CASE WHEN tip_compensacion = 0 THEN NULL ELSE tip_compensacion END AS tip_compensacion,    tip_estado,    tip_llegada_tardia,    tip_asistencia,    tip_salida_temprana,  	tip_presentacion_cantidad,  	tip_presentacion_referencia,  	tip_genero_permitido";
$tdatatipos_ocurrencias_vacaciones[".sqlFrom"] = "FROM     tipos_ocurrencias";
$tdatatipos_ocurrencias_vacaciones[".sqlWhereExpr"] = "tip_cod = 1";
$tdatatipos_ocurrencias_vacaciones[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatipos_ocurrencias_vacaciones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatipos_ocurrencias_vacaciones[".arrGroupsPerPage"] = $arrGPP;

$tdatatipos_ocurrencias_vacaciones[".highlightSearchResults"] = true;

$tableKeystipos_ocurrencias_vacaciones = array();
$tableKeystipos_ocurrencias_vacaciones[] = "tip_cod";
$tdatatipos_ocurrencias_vacaciones[".Keys"] = $tableKeystipos_ocurrencias_vacaciones;


$tdatatipos_ocurrencias_vacaciones[".hideMobileList"] = array();




//	tip_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tip_cod";
	$fdata["GoodName"] = "tip_cod";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "tip_cod";

		$fdata["sourceSingle"] = "tip_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_cod";

	
	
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


	$tdatatipos_ocurrencias_vacaciones["tip_cod"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_cod";
//	tip_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tip_descripcion";
	$fdata["GoodName"] = "tip_descripcion";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_descripcion";

		$fdata["sourceSingle"] = "tip_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=100";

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


	$tdatatipos_ocurrencias_vacaciones["tip_descripcion"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_descripcion";
//	tip_cantidad_maxima_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tip_cantidad_maxima_mes";
	$fdata["GoodName"] = "tip_cantidad_maxima_mes";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_cantidad_maxima_mes");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_cantidad_maxima_mes";

		$fdata["sourceSingle"] = "tip_cantidad_maxima_mes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_cantidad_maxima_mes";

	
	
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

	
	
	
	
			$edata["HTML5InuptType"] = "number";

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


	$tdatatipos_ocurrencias_vacaciones["tip_cantidad_maxima_mes"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_cantidad_maxima_mes";
//	tip_cantidad_maxima_anho
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "tip_cantidad_maxima_anho";
	$fdata["GoodName"] = "tip_cantidad_maxima_anho";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_cantidad_maxima_anho");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_cantidad_maxima_anho";

		$fdata["sourceSingle"] = "tip_cantidad_maxima_anho";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_cantidad_maxima_anho";

	
	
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

	
	
	
	
			$edata["HTML5InuptType"] = "number";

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


	$tdatatipos_ocurrencias_vacaciones["tip_cantidad_maxima_anho"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_cantidad_maxima_anho";
//	tip_dias
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "tip_dias";
	$fdata["GoodName"] = "tip_dias";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_dias");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_dias";

		$fdata["sourceSingle"] = "tip_dias";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_dias";

	
	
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


	$tdatatipos_ocurrencias_vacaciones["tip_dias"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_dias";
//	tip_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "tip_codigo";
	$fdata["GoodName"] = "tip_codigo";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_codigo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_codigo";

		$fdata["sourceSingle"] = "tip_codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_codigo";

	
	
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
			$edata["EditParams"].= " maxlength=255";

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


	$tdatatipos_ocurrencias_vacaciones["tip_codigo"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_codigo";
//	tip_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "tip_horas_extras";
	$fdata["GoodName"] = "tip_horas_extras";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_horas_extras");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_horas_extras";

		$fdata["sourceSingle"] = "tip_horas_extras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_horas_extras";

	
	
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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatatipos_ocurrencias_vacaciones["tip_horas_extras"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_horas_extras";
//	tip_sin_horas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "tip_sin_horas";
	$fdata["GoodName"] = "tip_sin_horas";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_sin_horas");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_sin_horas";

		$fdata["sourceSingle"] = "tip_sin_horas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_sin_horas";

	
	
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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatatipos_ocurrencias_vacaciones["tip_sin_horas"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_sin_horas";
//	tip_compensacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "tip_compensacion";
	$fdata["GoodName"] = "tip_compensacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_compensacion");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_compensacion";

		$fdata["sourceSingle"] = "tip_compensacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "CASE WHEN tip_compensacion = 0 THEN NULL ELSE tip_compensacion END";

	
	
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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatatipos_ocurrencias_vacaciones["tip_compensacion"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_compensacion";
//	tip_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "tip_estado";
	$fdata["GoodName"] = "tip_estado";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_estado");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_estado";

		$fdata["sourceSingle"] = "tip_estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_estado";

	
	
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
		$edata["LookupType"] = 0;
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 4;

		$edata["HorizontalLookup"] = true;

	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "ACTIVO";
	$edata["LookupValues"][] = "INACTIVO";

	
	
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


	$tdatatipos_ocurrencias_vacaciones["tip_estado"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_estado";
//	tip_llegada_tardia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "tip_llegada_tardia";
	$fdata["GoodName"] = "tip_llegada_tardia";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_llegada_tardia");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_llegada_tardia";

		$fdata["sourceSingle"] = "tip_llegada_tardia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_llegada_tardia";

	
	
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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatatipos_ocurrencias_vacaciones["tip_llegada_tardia"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_llegada_tardia";
//	tip_asistencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "tip_asistencia";
	$fdata["GoodName"] = "tip_asistencia";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_asistencia");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_asistencia";

		$fdata["sourceSingle"] = "tip_asistencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_asistencia";

	
	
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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatatipos_ocurrencias_vacaciones["tip_asistencia"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_asistencia";
//	tip_salida_temprana
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "tip_salida_temprana";
	$fdata["GoodName"] = "tip_salida_temprana";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_salida_temprana");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_salida_temprana";

		$fdata["sourceSingle"] = "tip_salida_temprana";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_salida_temprana";

	
	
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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdatatipos_ocurrencias_vacaciones["tip_salida_temprana"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_salida_temprana";
//	tip_presentacion_cantidad
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "tip_presentacion_cantidad";
	$fdata["GoodName"] = "tip_presentacion_cantidad";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_presentacion_cantidad");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_presentacion_cantidad";

		$fdata["sourceSingle"] = "tip_presentacion_cantidad";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_presentacion_cantidad";

	
	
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

	
	
	
	
			$edata["HTML5InuptType"] = "number";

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


	$tdatatipos_ocurrencias_vacaciones["tip_presentacion_cantidad"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_presentacion_cantidad";
//	tip_presentacion_referencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "tip_presentacion_referencia";
	$fdata["GoodName"] = "tip_presentacion_referencia";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_presentacion_referencia");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_presentacion_referencia";

		$fdata["sourceSingle"] = "tip_presentacion_referencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_presentacion_referencia";

	
	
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
	$edata["LookupTable"] = "rrhh_permisos.tipos_referencia_presentacion";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "id";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "descripcion";

	

	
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


	$tdatatipos_ocurrencias_vacaciones["tip_presentacion_referencia"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_presentacion_referencia";
//	tip_genero_permitido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "tip_genero_permitido";
	$fdata["GoodName"] = "tip_genero_permitido";
	$fdata["ownerTable"] = "public.tipos_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_tipos_ocurrencias_vacaciones","tip_genero_permitido");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_genero_permitido";

		$fdata["sourceSingle"] = "tip_genero_permitido";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_genero_permitido";

	
	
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
		$edata["LookupType"] = 0;
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "MASCULINO";
	$edata["LookupValues"][] = "FEMENINO";
	$edata["LookupValues"][] = "AMBOS";

	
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


	$tdatatipos_ocurrencias_vacaciones["tip_genero_permitido"] = $fdata;
		$tdatatipos_ocurrencias_vacaciones[".searchableFields"][] = "tip_genero_permitido";


$tables_data["public.tipos_ocurrencias_vacaciones"]=&$tdatatipos_ocurrencias_vacaciones;
$field_labels["public_tipos_ocurrencias_vacaciones"] = &$fieldLabelstipos_ocurrencias_vacaciones;
$fieldToolTips["public_tipos_ocurrencias_vacaciones"] = &$fieldToolTipstipos_ocurrencias_vacaciones;
$placeHolders["public_tipos_ocurrencias_vacaciones"] = &$placeHolderstipos_ocurrencias_vacaciones;
$page_titles["public_tipos_ocurrencias_vacaciones"] = &$pageTitlestipos_ocurrencias_vacaciones;


changeTextControlsToDate( "public.tipos_ocurrencias_vacaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.tipos_ocurrencias_vacaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.tipos_ocurrencias_vacaciones"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_tipos_ocurrencias_vacaciones()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tip_cod,    tip_descripcion,    tip_cantidad_maxima_mes,    tip_cantidad_maxima_anho,    tip_dias,    tip_codigo,    tip_horas_extras,    tip_sin_horas,    CASE WHEN tip_compensacion = 0 THEN NULL ELSE tip_compensacion END AS tip_compensacion,    tip_estado,    tip_llegada_tardia,    tip_asistencia,    tip_salida_temprana,  	tip_presentacion_cantidad,  	tip_presentacion_referencia,  	tip_genero_permitido";
$proto0["m_strFrom"] = "FROM     tipos_ocurrencias";
$proto0["m_strWhere"] = "tip_cod = 1";
$proto0["m_strOrderBy"] = "";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "tip_cod = 1";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "tip_cod",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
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
	"m_strName" => "tip_cod",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto6["m_sql"] = "tip_cod";
$proto6["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_descripcion",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto8["m_sql"] = "tip_descripcion";
$proto8["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_cantidad_maxima_mes",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto10["m_sql"] = "tip_cantidad_maxima_mes";
$proto10["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_cantidad_maxima_anho",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto12["m_sql"] = "tip_cantidad_maxima_anho";
$proto12["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_dias",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto14["m_sql"] = "tip_dias";
$proto14["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_codigo",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto16["m_sql"] = "tip_codigo";
$proto16["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_horas_extras",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto18["m_sql"] = "tip_horas_extras";
$proto18["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_sin_horas",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto20["m_sql"] = "tip_sin_horas";
$proto20["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "CASE WHEN tip_compensacion = 0 THEN NULL ELSE tip_compensacion END"
));

$proto22["m_sql"] = "CASE WHEN tip_compensacion = 0 THEN NULL ELSE tip_compensacion END";
$proto22["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "tip_compensacion";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_estado",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto24["m_sql"] = "tip_estado";
$proto24["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_llegada_tardia",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto26["m_sql"] = "tip_llegada_tardia";
$proto26["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_asistencia",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto28["m_sql"] = "tip_asistencia";
$proto28["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_salida_temprana",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto30["m_sql"] = "tip_salida_temprana";
$proto30["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_presentacion_cantidad",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto32["m_sql"] = "tip_presentacion_cantidad";
$proto32["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_presentacion_referencia",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto34["m_sql"] = "tip_presentacion_referencia";
$proto34["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_genero_permitido",
	"m_strTable" => "public.tipos_ocurrencias",
	"m_srcTableName" => "public.tipos_ocurrencias_vacaciones"
));

$proto36["m_sql"] = "tip_genero_permitido";
$proto36["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto38=array();
$proto38["m_link"] = "SQLL_MAIN";
			$proto39=array();
$proto39["m_strName"] = "public.tipos_ocurrencias";
$proto39["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto39["m_columns"] = array();
$proto39["m_columns"][] = "tip_cod";
$proto39["m_columns"][] = "tip_descripcion";
$proto39["m_columns"][] = "tip_cantidad_maxima_mes";
$proto39["m_columns"][] = "tip_cantidad_maxima_anho";
$proto39["m_columns"][] = "tip_dias";
$proto39["m_columns"][] = "tip_codigo";
$proto39["m_columns"][] = "tip_horas_extras";
$proto39["m_columns"][] = "tip_sin_horas";
$proto39["m_columns"][] = "tip_asistencia";
$proto39["m_columns"][] = "tip_llegada_tardia";
$proto39["m_columns"][] = "tip_salida_temprana";
$proto39["m_columns"][] = "tip_asueto";
$proto39["m_columns"][] = "tip_compensacion";
$proto39["m_columns"][] = "tip_estado";
$proto39["m_columns"][] = "tip_cod_tipo_sumatoria";
$proto39["m_columns"][] = "tip_horario_compensatorio";
$proto39["m_columns"][] = "tip_presentacion_cantidad";
$proto39["m_columns"][] = "tip_presentacion_referencia";
$proto39["m_columns"][] = "tip_genero_permitido";
$obj = new SQLTable($proto39);

$proto38["m_table"] = $obj;
$proto38["m_sql"] = "tipos_ocurrencias";
$proto38["m_alias"] = "";
$proto38["m_srcTableName"] = "public.tipos_ocurrencias_vacaciones";
$proto40=array();
$proto40["m_sql"] = "";
$proto40["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto40["m_column"]=$obj;
$proto40["m_contained"] = array();
$proto40["m_strCase"] = "";
$proto40["m_havingmode"] = false;
$proto40["m_inBrackets"] = false;
$proto40["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto40);

$proto38["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto38);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.tipos_ocurrencias_vacaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tipos_ocurrencias_vacaciones = createSqlQuery_tipos_ocurrencias_vacaciones();


	
		;

																

$tdatatipos_ocurrencias_vacaciones[".sqlquery"] = $queryData_tipos_ocurrencias_vacaciones;



$tdatatipos_ocurrencias_vacaciones[".hasEvents"] = false;

?>