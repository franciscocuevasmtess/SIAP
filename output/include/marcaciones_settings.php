<?php
$tdatamarcaciones = array();
$tdatamarcaciones[".searchableFields"] = array();
$tdatamarcaciones[".ShortName"] = "marcaciones";
$tdatamarcaciones[".OwnerID"] = "";
$tdatamarcaciones[".OriginalTable"] = "public.marcaciones_observaciones";


$tdatamarcaciones[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" );
$tdatamarcaciones[".originalPagesByType"] = $tdatamarcaciones[".pagesByType"];
$tdatamarcaciones[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" ) );
$tdatamarcaciones[".originalPages"] = $tdatamarcaciones[".pages"];
$tdatamarcaciones[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\"}" );
$tdatamarcaciones[".originalDefaultPages"] = $tdatamarcaciones[".defaultPages"];

//	field labels
$fieldLabelsmarcaciones = array();
$fieldToolTipsmarcaciones = array();
$pageTitlesmarcaciones = array();
$placeHoldersmarcaciones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsmarcaciones["Spanish"] = array();
	$fieldToolTipsmarcaciones["Spanish"] = array();
	$placeHoldersmarcaciones["Spanish"] = array();
	$pageTitlesmarcaciones["Spanish"] = array();
	$fieldLabelsmarcaciones["Spanish"]["reg_cod_persona"] = "Funcionario";
	$fieldToolTipsmarcaciones["Spanish"]["reg_cod_persona"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_cod_persona"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_cod_reloj"] = "Codigo  Reloj";
	$fieldToolTipsmarcaciones["Spanish"]["reg_cod_reloj"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_cod_reloj"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_fecha"] = "Fecha";
	$fieldToolTipsmarcaciones["Spanish"]["reg_fecha"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_fecha"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_hora_entrada"] = "Hora Entrada";
	$fieldToolTipsmarcaciones["Spanish"]["reg_hora_entrada"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_hora_entrada"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_hora_salida"] = "Hora Salida";
	$fieldToolTipsmarcaciones["Spanish"]["reg_hora_salida"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_hora_salida"] = "";
	$fieldLabelsmarcaciones["Spanish"]["tur_entrada"] = "Hora Entrada Turno";
	$fieldToolTipsmarcaciones["Spanish"]["tur_entrada"] = "";
	$placeHoldersmarcaciones["Spanish"]["tur_entrada"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_retraso"] = "Retraso";
	$fieldToolTipsmarcaciones["Spanish"]["reg_retraso"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_retraso"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_horas_total"] = "Horas Trabajadas";
	$fieldToolTipsmarcaciones["Spanish"]["reg_horas_total"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_horas_total"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_horas_extras"] = "Horas Extras";
	$fieldToolTipsmarcaciones["Spanish"]["reg_horas_extras"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_horas_extras"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_habil"] = "Reg Habil";
	$fieldToolTipsmarcaciones["Spanish"]["reg_habil"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_habil"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_reloj_entrada"] = "Reloj Entrada";
	$fieldToolTipsmarcaciones["Spanish"]["reg_reloj_entrada"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_reloj_entrada"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_reloj_salida"] = "Reloj Salida";
	$fieldToolTipsmarcaciones["Spanish"]["reg_reloj_salida"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_reloj_salida"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_hora_salida_almuerzo"] = "Salida  Almuerzo";
	$fieldToolTipsmarcaciones["Spanish"]["reg_hora_salida_almuerzo"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_hora_salida_almuerzo"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_hora_entrada_almuerzo"] = "Entrada Almuerzo";
	$fieldToolTipsmarcaciones["Spanish"]["reg_hora_entrada_almuerzo"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_hora_entrada_almuerzo"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_horas_extraordianaria"] = "Horas Extraordianaria";
	$fieldToolTipsmarcaciones["Spanish"]["reg_horas_extraordianaria"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_horas_extraordianaria"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_horas_adicional"] = "Adicional";
	$fieldToolTipsmarcaciones["Spanish"]["reg_horas_adicional"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_horas_adicional"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_horas_extras_100"] = "Adicional 100%";
	$fieldToolTipsmarcaciones["Spanish"]["reg_horas_extras_100"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_horas_extras_100"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_observacion_enlace"] = "Observación";
	$fieldToolTipsmarcaciones["Spanish"]["reg_observacion_enlace"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_observacion_enlace"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_observacion"] = "Observación";
	$fieldToolTipsmarcaciones["Spanish"]["reg_observacion"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_observacion"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_observacion_desde"] = "Desde";
	$fieldToolTipsmarcaciones["Spanish"]["reg_observacion_desde"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_observacion_desde"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_observacion_hasta"] = "Hasta";
	$fieldToolTipsmarcaciones["Spanish"]["reg_observacion_hasta"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_observacion_hasta"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_observacion_tipo"] = "Tipo";
	$fieldToolTipsmarcaciones["Spanish"]["reg_observacion_tipo"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_observacion_tipo"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_buscar_persona"] = "Funcionario";
	$fieldToolTipsmarcaciones["Spanish"]["reg_buscar_persona"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_buscar_persona"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_buscar_anho"] = "Año";
	$fieldToolTipsmarcaciones["Spanish"]["reg_buscar_anho"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_buscar_anho"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_buscar_mes"] = "Mes";
	$fieldToolTipsmarcaciones["Spanish"]["reg_buscar_mes"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_buscar_mes"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_dia_letras"] = "Día";
	$fieldToolTipsmarcaciones["Spanish"]["reg_dia_letras"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_dia_letras"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_fecha_calendario"] = "Fecha";
	$fieldToolTipsmarcaciones["Spanish"]["reg_fecha_calendario"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_fecha_calendario"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_sumatoria_compensacion"] = "Horas Compensadas";
	$fieldToolTipsmarcaciones["Spanish"]["reg_sumatoria_compensacion"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_sumatoria_compensacion"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_sin_compensar"] = "Reg Sin Compensar";
	$fieldToolTipsmarcaciones["Spanish"]["reg_sin_compensar"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_sin_compensar"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_horas_trabajadas"] = "Horas Trabajadas";
	$fieldToolTipsmarcaciones["Spanish"]["reg_horas_trabajadas"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_horas_trabajadas"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_compensacion"] = "Compensa";
	$fieldToolTipsmarcaciones["Spanish"]["reg_compensacion"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_compensacion"] = "";
	$fieldLabelsmarcaciones["Spanish"]["reg_compensacion_por_cumplir"] = "A Compensar";
	$fieldToolTipsmarcaciones["Spanish"]["reg_compensacion_por_cumplir"] = "";
	$placeHoldersmarcaciones["Spanish"]["reg_compensacion_por_cumplir"] = "";
	if (count($fieldToolTipsmarcaciones["Spanish"]))
		$tdatamarcaciones[".isUseToolTips"] = true;
}


	$tdatamarcaciones[".NCSearch"] = true;



$tdatamarcaciones[".shortTableName"] = "marcaciones";
$tdatamarcaciones[".nSecOptions"] = 0;

$tdatamarcaciones[".mainTableOwnerID"] = "";
$tdatamarcaciones[".entityType"] = 1;
$tdatamarcaciones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatamarcaciones[".strOriginalTableName"] = "public.marcaciones_observaciones";

	



$tdatamarcaciones[".showAddInPopup"] = false;

$tdatamarcaciones[".showEditInPopup"] = false;

$tdatamarcaciones[".showViewInPopup"] = false;

$tdatamarcaciones[".listAjax"] = false;
//	temporary
//$tdatamarcaciones[".listAjax"] = false;

	$tdatamarcaciones[".audit"] = true;

	$tdatamarcaciones[".locking"] = false;


$pages = $tdatamarcaciones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatamarcaciones[".edit"] = true;
	$tdatamarcaciones[".afterEditAction"] = 1;
	$tdatamarcaciones[".closePopupAfterEdit"] = 1;
	$tdatamarcaciones[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatamarcaciones[".add"] = true;
$tdatamarcaciones[".afterAddAction"] = 1;
$tdatamarcaciones[".closePopupAfterAdd"] = 1;
$tdatamarcaciones[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatamarcaciones[".list"] = true;
}



$tdatamarcaciones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatamarcaciones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatamarcaciones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatamarcaciones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatamarcaciones[".printFriendly"] = true;
}



$tdatamarcaciones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatamarcaciones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatamarcaciones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatamarcaciones[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatamarcaciones[".ajaxCodeSnippetAdded"] = false;

$tdatamarcaciones[".buttonsAdded"] = false;

$tdatamarcaciones[".addPageEvents"] = false;

// use timepicker for search panel
$tdatamarcaciones[".isUseTimeForSearch"] = false;


$tdatamarcaciones[".badgeColor"] = "E07878";


$tdatamarcaciones[".allSearchFields"] = array();
$tdatamarcaciones[".filterFields"] = array();
$tdatamarcaciones[".requiredSearchFields"] = array();

$tdatamarcaciones[".googleLikeFields"] = array();
$tdatamarcaciones[".googleLikeFields"][] = "reg_habil";
$tdatamarcaciones[".googleLikeFields"][] = "reg_cod_persona";
$tdatamarcaciones[".googleLikeFields"][] = "reg_cod_reloj";
$tdatamarcaciones[".googleLikeFields"][] = "reg_fecha";
$tdatamarcaciones[".googleLikeFields"][] = "reg_hora_entrada";
$tdatamarcaciones[".googleLikeFields"][] = "reg_reloj_entrada";
$tdatamarcaciones[".googleLikeFields"][] = "reg_hora_salida";
$tdatamarcaciones[".googleLikeFields"][] = "reg_reloj_salida";
$tdatamarcaciones[".googleLikeFields"][] = "reg_hora_salida_almuerzo";
$tdatamarcaciones[".googleLikeFields"][] = "reg_hora_entrada_almuerzo";
$tdatamarcaciones[".googleLikeFields"][] = "tur_entrada";
$tdatamarcaciones[".googleLikeFields"][] = "reg_retraso";
$tdatamarcaciones[".googleLikeFields"][] = "reg_horas_total";
$tdatamarcaciones[".googleLikeFields"][] = "reg_horas_extras";
$tdatamarcaciones[".googleLikeFields"][] = "reg_horas_extraordianaria";
$tdatamarcaciones[".googleLikeFields"][] = "reg_horas_adicional";
$tdatamarcaciones[".googleLikeFields"][] = "reg_horas_extras_100";
$tdatamarcaciones[".googleLikeFields"][] = "reg_observacion_enlace";
$tdatamarcaciones[".googleLikeFields"][] = "reg_observacion";
$tdatamarcaciones[".googleLikeFields"][] = "reg_observacion_desde";
$tdatamarcaciones[".googleLikeFields"][] = "reg_observacion_hasta";
$tdatamarcaciones[".googleLikeFields"][] = "reg_observacion_tipo";
$tdatamarcaciones[".googleLikeFields"][] = "reg_buscar_persona";
$tdatamarcaciones[".googleLikeFields"][] = "reg_buscar_anho";
$tdatamarcaciones[".googleLikeFields"][] = "reg_buscar_mes";
$tdatamarcaciones[".googleLikeFields"][] = "reg_dia_letras";
$tdatamarcaciones[".googleLikeFields"][] = "reg_fecha_calendario";
$tdatamarcaciones[".googleLikeFields"][] = "reg_sumatoria_compensacion";
$tdatamarcaciones[".googleLikeFields"][] = "reg_sin_compensar";
$tdatamarcaciones[".googleLikeFields"][] = "reg_horas_trabajadas";
$tdatamarcaciones[".googleLikeFields"][] = "reg_compensacion";
$tdatamarcaciones[".googleLikeFields"][] = "reg_compensacion_por_cumplir";



$tdatamarcaciones[".tableType"] = "list";

$tdatamarcaciones[".printerPageOrientation"] = 0;
$tdatamarcaciones[".nPrinterPageScale"] = 100;

$tdatamarcaciones[".nPrinterSplitRecords"] = 40;

$tdatamarcaciones[".geocodingEnabled"] = false;










$tdatamarcaciones[".pageSize"] = 20;

$tdatamarcaciones[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatamarcaciones[".strOrderBy"] = $tstrOrderBy;

$tdatamarcaciones[".orderindexes"] = array();


$tdatamarcaciones[".sqlHead"] = "select '' AS reg_habil,  '' AS reg_cod_persona,  '' AS reg_cod_reloj,  '' AS reg_fecha,  '' AS reg_hora_entrada,  '' AS reg_reloj_entrada,  '' AS reg_hora_salida,  '' AS reg_reloj_salida,  '' AS reg_hora_salida_almuerzo,  '' AS reg_hora_entrada_almuerzo,  '' AS tur_entrada,  '' AS reg_retraso,  '' AS reg_horas_total,  '' AS reg_horas_extras,  '' AS reg_horas_extraordianaria,  '' AS reg_horas_adicional,  '' AS reg_horas_extras_100,  '' AS reg_observacion_enlace,  '' AS reg_observacion,  '' AS reg_observacion_desde,  '' AS reg_observacion_hasta,  '' AS reg_observacion_tipo,  '' AS reg_buscar_persona,  '' AS reg_buscar_anho,  '' AS reg_buscar_mes,  '' AS reg_dia_letras,  '' AS reg_fecha_calendario,  '' AS reg_sumatoria_compensacion,  '' AS reg_sin_compensar,  '' AS reg_horas_trabajadas,  '' AS reg_compensacion,  '' AS reg_compensacion_por_cumplir";
$tdatamarcaciones[".sqlFrom"] = "";
$tdatamarcaciones[".sqlWhereExpr"] = "";
$tdatamarcaciones[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatamarcaciones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatamarcaciones[".arrGroupsPerPage"] = $arrGPP;

$tdatamarcaciones[".highlightSearchResults"] = true;

$tableKeysmarcaciones = array();
$tdatamarcaciones[".Keys"] = $tableKeysmarcaciones;


$tdatamarcaciones[".hideMobileList"] = array();




//	reg_habil
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "reg_habil";
	$fdata["GoodName"] = "reg_habil";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_habil");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_habil";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_habil"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_habil";
//	reg_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "reg_cod_persona";
	$fdata["GoodName"] = "reg_cod_persona";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_cod_persona");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_cod_persona";

		$fdata["sourceSingle"] = "reg_cod_persona";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_cod_persona"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_cod_persona";
//	reg_cod_reloj
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "reg_cod_reloj";
	$fdata["GoodName"] = "reg_cod_reloj";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_cod_reloj");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_cod_reloj";

		$fdata["sourceSingle"] = "reg_cod_reloj";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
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


	$tdatamarcaciones["reg_cod_reloj"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_cod_reloj";
//	reg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "reg_fecha";
	$fdata["GoodName"] = "reg_fecha";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_fecha");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_fecha";

		$fdata["sourceSingle"] = "reg_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdatamarcaciones["reg_fecha"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_fecha";
//	reg_hora_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "reg_hora_entrada";
	$fdata["GoodName"] = "reg_hora_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_hora_entrada");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_hora_entrada";

		$fdata["sourceSingle"] = "reg_hora_entrada";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdatamarcaciones["reg_hora_entrada"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_hora_entrada";
//	reg_reloj_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "reg_reloj_entrada";
	$fdata["GoodName"] = "reg_reloj_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_reloj_entrada");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_reloj_entrada";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_reloj_entrada"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_reloj_entrada";
//	reg_hora_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "reg_hora_salida";
	$fdata["GoodName"] = "reg_hora_salida";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_hora_salida");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_hora_salida";

		$fdata["sourceSingle"] = "reg_hora_salida";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdatamarcaciones["reg_hora_salida"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_hora_salida";
//	reg_reloj_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "reg_reloj_salida";
	$fdata["GoodName"] = "reg_reloj_salida";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_reloj_salida");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_reloj_salida";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_reloj_salida"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_reloj_salida";
//	reg_hora_salida_almuerzo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "reg_hora_salida_almuerzo";
	$fdata["GoodName"] = "reg_hora_salida_almuerzo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_hora_salida_almuerzo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_hora_salida_almuerzo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_hora_salida_almuerzo"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_hora_salida_almuerzo";
//	reg_hora_entrada_almuerzo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "reg_hora_entrada_almuerzo";
	$fdata["GoodName"] = "reg_hora_entrada_almuerzo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_hora_entrada_almuerzo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_hora_entrada_almuerzo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_hora_entrada_almuerzo"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_hora_entrada_almuerzo";
//	tur_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "tur_entrada";
	$fdata["GoodName"] = "tur_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","tur_entrada");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "tur_entrada";

		$fdata["sourceSingle"] = "tur_entrada";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdatamarcaciones["tur_entrada"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "tur_entrada";
//	reg_retraso
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "reg_retraso";
	$fdata["GoodName"] = "reg_retraso";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_retraso");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_retraso";

		$fdata["sourceSingle"] = "reg_retraso";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdatamarcaciones["reg_retraso"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_retraso";
//	reg_horas_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "reg_horas_total";
	$fdata["GoodName"] = "reg_horas_total";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_horas_total");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_horas_total";

		$fdata["sourceSingle"] = "reg_horas_total";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdatamarcaciones["reg_horas_total"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_horas_total";
//	reg_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "reg_horas_extras";
	$fdata["GoodName"] = "reg_horas_extras";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_horas_extras");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_horas_extras";

		$fdata["sourceSingle"] = "reg_horas_extras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdatamarcaciones["reg_horas_extras"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_horas_extras";
//	reg_horas_extraordianaria
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "reg_horas_extraordianaria";
	$fdata["GoodName"] = "reg_horas_extraordianaria";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_horas_extraordianaria");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_horas_extraordianaria";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_horas_extraordianaria"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_horas_extraordianaria";
//	reg_horas_adicional
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "reg_horas_adicional";
	$fdata["GoodName"] = "reg_horas_adicional";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_horas_adicional");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_horas_adicional";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_horas_adicional"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_horas_adicional";
//	reg_horas_extras_100
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "reg_horas_extras_100";
	$fdata["GoodName"] = "reg_horas_extras_100";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_horas_extras_100");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_horas_extras_100";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_horas_extras_100"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_horas_extras_100";
//	reg_observacion_enlace
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "reg_observacion_enlace";
	$fdata["GoodName"] = "reg_observacion_enlace";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_observacion_enlace");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_observacion_enlace";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_observacion_enlace"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_observacion_enlace";
//	reg_observacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "reg_observacion";
	$fdata["GoodName"] = "reg_observacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_observacion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_observacion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_observacion"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_observacion";
//	reg_observacion_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "reg_observacion_desde";
	$fdata["GoodName"] = "reg_observacion_desde";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_observacion_desde");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_observacion_desde";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_observacion_desde"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_observacion_desde";
//	reg_observacion_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "reg_observacion_hasta";
	$fdata["GoodName"] = "reg_observacion_hasta";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_observacion_hasta");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_observacion_hasta";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_observacion_hasta"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_observacion_hasta";
//	reg_observacion_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "reg_observacion_tipo";
	$fdata["GoodName"] = "reg_observacion_tipo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_observacion_tipo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_observacion_tipo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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
	$edata["LookupTable"] = "public.tipos_ocurrencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tip_codigo";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tip_descripcion";

	

	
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


	$tdatamarcaciones["reg_observacion_tipo"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_observacion_tipo";
//	reg_buscar_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "reg_buscar_persona";
	$fdata["GoodName"] = "reg_buscar_persona";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_buscar_persona");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_buscar_persona";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_buscar_persona"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_buscar_persona";
//	reg_buscar_anho
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "reg_buscar_anho";
	$fdata["GoodName"] = "reg_buscar_anho";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_buscar_anho");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_buscar_anho";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_buscar_anho"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_buscar_anho";
//	reg_buscar_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "reg_buscar_mes";
	$fdata["GoodName"] = "reg_buscar_mes";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_buscar_mes");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_buscar_mes";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_buscar_mes"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_buscar_mes";
//	reg_dia_letras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "reg_dia_letras";
	$fdata["GoodName"] = "reg_dia_letras";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_dia_letras");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_dia_letras";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_dia_letras"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_dia_letras";
//	reg_fecha_calendario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "reg_fecha_calendario";
	$fdata["GoodName"] = "reg_fecha_calendario";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_fecha_calendario");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_fecha_calendario";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_fecha_calendario"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_fecha_calendario";
//	reg_sumatoria_compensacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "reg_sumatoria_compensacion";
	$fdata["GoodName"] = "reg_sumatoria_compensacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_sumatoria_compensacion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_sumatoria_compensacion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_sumatoria_compensacion"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_sumatoria_compensacion";
//	reg_sin_compensar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "reg_sin_compensar";
	$fdata["GoodName"] = "reg_sin_compensar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_sin_compensar");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_sin_compensar";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_sin_compensar"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_sin_compensar";
//	reg_horas_trabajadas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 30;
	$fdata["strName"] = "reg_horas_trabajadas";
	$fdata["GoodName"] = "reg_horas_trabajadas";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_horas_trabajadas");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_horas_trabajadas";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_horas_trabajadas"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_horas_trabajadas";
//	reg_compensacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 31;
	$fdata["strName"] = "reg_compensacion";
	$fdata["GoodName"] = "reg_compensacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_compensacion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_compensacion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_compensacion"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_compensacion";
//	reg_compensacion_por_cumplir
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 32;
	$fdata["strName"] = "reg_compensacion_por_cumplir";
	$fdata["GoodName"] = "reg_compensacion_por_cumplir";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones","reg_compensacion_por_cumplir");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_compensacion_por_cumplir";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "''";

	
	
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


	$tdatamarcaciones["reg_compensacion_por_cumplir"] = $fdata;
		$tdatamarcaciones[".searchableFields"][] = "reg_compensacion_por_cumplir";


$tables_data["marcaciones"]=&$tdatamarcaciones;
$field_labels["marcaciones"] = &$fieldLabelsmarcaciones;
$fieldToolTips["marcaciones"] = &$fieldToolTipsmarcaciones;
$placeHolders["marcaciones"] = &$placeHoldersmarcaciones;
$page_titles["marcaciones"] = &$pageTitlesmarcaciones;


changeTextControlsToDate( "marcaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["marcaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["marcaciones"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["marcaciones"][0] = $masterParams;
				$masterTablesData["marcaciones"][0]["masterKeys"] = array();
	$masterTablesData["marcaciones"][0]["masterKeys"][]="per_cod";
				$masterTablesData["marcaciones"][0]["detailKeys"] = array();
	$masterTablesData["marcaciones"][0]["detailKeys"][]="reg_cod_persona";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_marcaciones()
{
$proto0=array();
$proto0["m_strHead"] = "select";
$proto0["m_strFieldList"] = "'' AS reg_habil,  '' AS reg_cod_persona,  '' AS reg_cod_reloj,  '' AS reg_fecha,  '' AS reg_hora_entrada,  '' AS reg_reloj_entrada,  '' AS reg_hora_salida,  '' AS reg_reloj_salida,  '' AS reg_hora_salida_almuerzo,  '' AS reg_hora_entrada_almuerzo,  '' AS tur_entrada,  '' AS reg_retraso,  '' AS reg_horas_total,  '' AS reg_horas_extras,  '' AS reg_horas_extraordianaria,  '' AS reg_horas_adicional,  '' AS reg_horas_extras_100,  '' AS reg_observacion_enlace,  '' AS reg_observacion,  '' AS reg_observacion_desde,  '' AS reg_observacion_hasta,  '' AS reg_observacion_tipo,  '' AS reg_buscar_persona,  '' AS reg_buscar_anho,  '' AS reg_buscar_mes,  '' AS reg_dia_letras,  '' AS reg_fecha_calendario,  '' AS reg_sumatoria_compensacion,  '' AS reg_sin_compensar,  '' AS reg_horas_trabajadas,  '' AS reg_compensacion,  '' AS reg_compensacion_por_cumplir";
$proto0["m_strFrom"] = "";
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
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto6["m_sql"] = "''";
$proto6["m_srcTableName"] = "marcaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "reg_habil";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto8["m_sql"] = "''";
$proto8["m_srcTableName"] = "marcaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "reg_cod_persona";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto10["m_sql"] = "''";
$proto10["m_srcTableName"] = "marcaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "reg_cod_reloj";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto12["m_sql"] = "''";
$proto12["m_srcTableName"] = "marcaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "reg_fecha";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto14["m_sql"] = "''";
$proto14["m_srcTableName"] = "marcaciones";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "reg_hora_entrada";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto16["m_sql"] = "''";
$proto16["m_srcTableName"] = "marcaciones";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "reg_reloj_entrada";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto18["m_sql"] = "''";
$proto18["m_srcTableName"] = "marcaciones";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "reg_hora_salida";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto20["m_sql"] = "''";
$proto20["m_srcTableName"] = "marcaciones";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "reg_reloj_salida";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto22["m_sql"] = "''";
$proto22["m_srcTableName"] = "marcaciones";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "reg_hora_salida_almuerzo";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto24["m_sql"] = "''";
$proto24["m_srcTableName"] = "marcaciones";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "reg_hora_entrada_almuerzo";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto26["m_sql"] = "''";
$proto26["m_srcTableName"] = "marcaciones";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "tur_entrada";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto28["m_sql"] = "''";
$proto28["m_srcTableName"] = "marcaciones";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "reg_retraso";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto30["m_sql"] = "''";
$proto30["m_srcTableName"] = "marcaciones";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "reg_horas_total";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto32["m_sql"] = "''";
$proto32["m_srcTableName"] = "marcaciones";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "reg_horas_extras";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto34["m_sql"] = "''";
$proto34["m_srcTableName"] = "marcaciones";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "reg_horas_extraordianaria";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto36["m_sql"] = "''";
$proto36["m_srcTableName"] = "marcaciones";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "reg_horas_adicional";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto38["m_sql"] = "''";
$proto38["m_srcTableName"] = "marcaciones";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "reg_horas_extras_100";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto40["m_sql"] = "''";
$proto40["m_srcTableName"] = "marcaciones";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "reg_observacion_enlace";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto42["m_sql"] = "''";
$proto42["m_srcTableName"] = "marcaciones";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "reg_observacion";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto44["m_sql"] = "''";
$proto44["m_srcTableName"] = "marcaciones";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "reg_observacion_desde";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto46["m_sql"] = "''";
$proto46["m_srcTableName"] = "marcaciones";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "reg_observacion_hasta";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto48["m_sql"] = "''";
$proto48["m_srcTableName"] = "marcaciones";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "reg_observacion_tipo";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto50["m_sql"] = "''";
$proto50["m_srcTableName"] = "marcaciones";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "reg_buscar_persona";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto52["m_sql"] = "''";
$proto52["m_srcTableName"] = "marcaciones";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "reg_buscar_anho";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto54["m_sql"] = "''";
$proto54["m_srcTableName"] = "marcaciones";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "reg_buscar_mes";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto56["m_sql"] = "''";
$proto56["m_srcTableName"] = "marcaciones";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "reg_dia_letras";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
						$proto58=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto58["m_sql"] = "''";
$proto58["m_srcTableName"] = "marcaciones";
$proto58["m_expr"]=$obj;
$proto58["m_alias"] = "reg_fecha_calendario";
$obj = new SQLFieldListItem($proto58);

$proto0["m_fieldlist"][]=$obj;
						$proto60=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto60["m_sql"] = "''";
$proto60["m_srcTableName"] = "marcaciones";
$proto60["m_expr"]=$obj;
$proto60["m_alias"] = "reg_sumatoria_compensacion";
$obj = new SQLFieldListItem($proto60);

$proto0["m_fieldlist"][]=$obj;
						$proto62=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto62["m_sql"] = "''";
$proto62["m_srcTableName"] = "marcaciones";
$proto62["m_expr"]=$obj;
$proto62["m_alias"] = "reg_sin_compensar";
$obj = new SQLFieldListItem($proto62);

$proto0["m_fieldlist"][]=$obj;
						$proto64=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto64["m_sql"] = "''";
$proto64["m_srcTableName"] = "marcaciones";
$proto64["m_expr"]=$obj;
$proto64["m_alias"] = "reg_horas_trabajadas";
$obj = new SQLFieldListItem($proto64);

$proto0["m_fieldlist"][]=$obj;
						$proto66=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto66["m_sql"] = "''";
$proto66["m_srcTableName"] = "marcaciones";
$proto66["m_expr"]=$obj;
$proto66["m_alias"] = "reg_compensacion";
$obj = new SQLFieldListItem($proto66);

$proto0["m_fieldlist"][]=$obj;
						$proto68=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto68["m_sql"] = "''";
$proto68["m_srcTableName"] = "marcaciones";
$proto68["m_expr"]=$obj;
$proto68["m_alias"] = "reg_compensacion_por_cumplir";
$obj = new SQLFieldListItem($proto68);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="marcaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_marcaciones = createSqlQuery_marcaciones();


	
		;

																																

$tdatamarcaciones[".sqlquery"] = $queryData_marcaciones;



$tdatamarcaciones[".hasEvents"] = false;

?>