<?php
$tdatamarcaciones_funcionarios_horas = array();
$tdatamarcaciones_funcionarios_horas[".searchableFields"] = array();
$tdatamarcaciones_funcionarios_horas[".ShortName"] = "marcaciones_funcionarios_horas";
$tdatamarcaciones_funcionarios_horas[".OwnerID"] = "";
$tdatamarcaciones_funcionarios_horas[".OriginalTable"] = "public.marcaciones_observaciones";


$tdatamarcaciones_funcionarios_horas[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" );
$tdatamarcaciones_funcionarios_horas[".originalPagesByType"] = $tdatamarcaciones_funcionarios_horas[".pagesByType"];
$tdatamarcaciones_funcionarios_horas[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" ) );
$tdatamarcaciones_funcionarios_horas[".originalPages"] = $tdatamarcaciones_funcionarios_horas[".pages"];
$tdatamarcaciones_funcionarios_horas[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print1\",\"search\":\"search\"}" );
$tdatamarcaciones_funcionarios_horas[".originalDefaultPages"] = $tdatamarcaciones_funcionarios_horas[".defaultPages"];

//	field labels
$fieldLabelsmarcaciones_funcionarios_horas = array();
$fieldToolTipsmarcaciones_funcionarios_horas = array();
$pageTitlesmarcaciones_funcionarios_horas = array();
$placeHoldersmarcaciones_funcionarios_horas = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"] = array();
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"] = array();
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"] = array();
	$pageTitlesmarcaciones_funcionarios_horas["Spanish"] = array();
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_cod_persona"] = "Funcionario";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_cod_persona"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_cod_persona"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_cod_reloj"] = "Codigo Reloj";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_cod_reloj"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_cod_reloj"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_fecha"] = "Fecha";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_fecha"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_fecha"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_hora_entrada"] = "Hora Entrada";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_hora_entrada"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_hora_entrada"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_hora_salida"] = "Hora Salida";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_hora_salida"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_hora_salida"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["tur_entrada"] = "Entrada";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["tur_entrada"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["tur_entrada"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_retraso"] = "Retraso";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_retraso"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_retraso"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_horas_total"] = "Horas Total";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_horas_total"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_horas_total"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_horas_extraordianaria"] = "Horas Extraordianaria";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_horas_extraordianaria"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_horas_extraordianaria"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_horas_adicional"] = "Horas Adicional";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_horas_adicional"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_horas_adicional"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_horas_extras_100"] = "Horas Extras 100";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_horas_extras_100"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_horas_extras_100"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_observacion"] = "Observacion";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_observacion"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_observacion"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_observacion_desde"] = "Observacion Desde";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_observacion_desde"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_observacion_desde"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_observacion_hasta"] = "Observacion Hasta";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_observacion_hasta"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_observacion_hasta"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_observacion_tipo"] = "Observacion Tipo";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_observacion_tipo"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_observacion_tipo"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_buscar_persona"] = "Buscar Persona";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_buscar_persona"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_buscar_persona"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_buscar_anho"] = "Buscar Años";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_buscar_anho"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_buscar_anho"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_buscar_mes"] = "Buscar Mes";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_buscar_mes"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_buscar_mes"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_dia_letras"] = "Dia ";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_dia_letras"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_dia_letras"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_fecha_calendario"] = "Fecha Calendario";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_fecha_calendario"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_fecha_calendario"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_sumatoria_compensacion"] = "Horas Compensadas";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_sumatoria_compensacion"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_sumatoria_compensacion"] = "";
	$fieldLabelsmarcaciones_funcionarios_horas["Spanish"]["reg_compensacion_por_cumplir"] = "Horas por Compensar";
	$fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]["reg_compensacion_por_cumplir"] = "";
	$placeHoldersmarcaciones_funcionarios_horas["Spanish"]["reg_compensacion_por_cumplir"] = "";
	if (count($fieldToolTipsmarcaciones_funcionarios_horas["Spanish"]))
		$tdatamarcaciones_funcionarios_horas[".isUseToolTips"] = true;
}


	$tdatamarcaciones_funcionarios_horas[".NCSearch"] = true;



$tdatamarcaciones_funcionarios_horas[".shortTableName"] = "marcaciones_funcionarios_horas";
$tdatamarcaciones_funcionarios_horas[".nSecOptions"] = 0;

$tdatamarcaciones_funcionarios_horas[".mainTableOwnerID"] = "";
$tdatamarcaciones_funcionarios_horas[".entityType"] = 1;
$tdatamarcaciones_funcionarios_horas[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatamarcaciones_funcionarios_horas[".strOriginalTableName"] = "public.marcaciones_observaciones";

	



$tdatamarcaciones_funcionarios_horas[".showAddInPopup"] = false;

$tdatamarcaciones_funcionarios_horas[".showEditInPopup"] = false;

$tdatamarcaciones_funcionarios_horas[".showViewInPopup"] = false;

$tdatamarcaciones_funcionarios_horas[".listAjax"] = false;
//	temporary
//$tdatamarcaciones_funcionarios_horas[".listAjax"] = false;

	$tdatamarcaciones_funcionarios_horas[".audit"] = true;

	$tdatamarcaciones_funcionarios_horas[".locking"] = false;


$pages = $tdatamarcaciones_funcionarios_horas[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatamarcaciones_funcionarios_horas[".edit"] = true;
	$tdatamarcaciones_funcionarios_horas[".afterEditAction"] = 1;
	$tdatamarcaciones_funcionarios_horas[".closePopupAfterEdit"] = 1;
	$tdatamarcaciones_funcionarios_horas[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatamarcaciones_funcionarios_horas[".add"] = true;
$tdatamarcaciones_funcionarios_horas[".afterAddAction"] = 1;
$tdatamarcaciones_funcionarios_horas[".closePopupAfterAdd"] = 1;
$tdatamarcaciones_funcionarios_horas[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatamarcaciones_funcionarios_horas[".list"] = true;
}



$tdatamarcaciones_funcionarios_horas[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatamarcaciones_funcionarios_horas[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatamarcaciones_funcionarios_horas[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatamarcaciones_funcionarios_horas[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatamarcaciones_funcionarios_horas[".printFriendly"] = true;
}



$tdatamarcaciones_funcionarios_horas[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatamarcaciones_funcionarios_horas[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatamarcaciones_funcionarios_horas[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatamarcaciones_funcionarios_horas[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatamarcaciones_funcionarios_horas[".ajaxCodeSnippetAdded"] = false;

$tdatamarcaciones_funcionarios_horas[".buttonsAdded"] = false;

$tdatamarcaciones_funcionarios_horas[".addPageEvents"] = false;

// use timepicker for search panel
$tdatamarcaciones_funcionarios_horas[".isUseTimeForSearch"] = false;


$tdatamarcaciones_funcionarios_horas[".badgeColor"] = "00C2C5";


$tdatamarcaciones_funcionarios_horas[".allSearchFields"] = array();
$tdatamarcaciones_funcionarios_horas[".filterFields"] = array();
$tdatamarcaciones_funcionarios_horas[".requiredSearchFields"] = array();

$tdatamarcaciones_funcionarios_horas[".googleLikeFields"] = array();
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_cod_persona";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_cod_reloj";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_fecha";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_hora_entrada";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_hora_salida";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "tur_entrada";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_retraso";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_horas_total";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_horas_extraordianaria";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_horas_adicional";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_horas_extras_100";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_observacion";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_observacion_desde";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_observacion_hasta";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_observacion_tipo";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_buscar_persona";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_buscar_anho";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_buscar_mes";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_dia_letras";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_fecha_calendario";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_sumatoria_compensacion";
$tdatamarcaciones_funcionarios_horas[".googleLikeFields"][] = "reg_compensacion_por_cumplir";



$tdatamarcaciones_funcionarios_horas[".tableType"] = "list";

$tdatamarcaciones_funcionarios_horas[".printerPageOrientation"] = 0;
$tdatamarcaciones_funcionarios_horas[".nPrinterPageScale"] = 100;

$tdatamarcaciones_funcionarios_horas[".nPrinterSplitRecords"] = 40;

$tdatamarcaciones_funcionarios_horas[".geocodingEnabled"] = false;










$tdatamarcaciones_funcionarios_horas[".pageSize"] = 20;

$tdatamarcaciones_funcionarios_horas[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatamarcaciones_funcionarios_horas[".strOrderBy"] = $tstrOrderBy;

$tdatamarcaciones_funcionarios_horas[".orderindexes"] = array();


$tdatamarcaciones_funcionarios_horas[".sqlHead"] = "select '' AS reg_cod_persona,  '' AS reg_cod_reloj,  '' AS reg_fecha,  '' AS reg_hora_entrada,  '' AS reg_hora_salida,  '' AS tur_entrada,  '' AS reg_retraso,  '' AS reg_horas_total,  '' AS reg_horas_extraordianaria,  '' AS reg_horas_adicional,  '' AS reg_horas_extras_100,  '' AS reg_observacion,  '' AS reg_observacion_desde,  '' AS reg_observacion_hasta,  '' AS reg_observacion_tipo,  '' AS reg_buscar_persona,  '' AS reg_buscar_anho,  '' AS reg_buscar_mes,  '' AS reg_dia_letras,  '' AS reg_fecha_calendario,  '' AS reg_sumatoria_compensacion,  '' AS reg_compensacion_por_cumplir";
$tdatamarcaciones_funcionarios_horas[".sqlFrom"] = "";
$tdatamarcaciones_funcionarios_horas[".sqlWhereExpr"] = "";
$tdatamarcaciones_funcionarios_horas[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatamarcaciones_funcionarios_horas[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatamarcaciones_funcionarios_horas[".arrGroupsPerPage"] = $arrGPP;

$tdatamarcaciones_funcionarios_horas[".highlightSearchResults"] = true;

$tableKeysmarcaciones_funcionarios_horas = array();
$tdatamarcaciones_funcionarios_horas[".Keys"] = $tableKeysmarcaciones_funcionarios_horas;


$tdatamarcaciones_funcionarios_horas[".hideMobileList"] = array();




//	reg_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "reg_cod_persona";
	$fdata["GoodName"] = "reg_cod_persona";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_cod_persona");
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


	$tdatamarcaciones_funcionarios_horas["reg_cod_persona"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_cod_persona";
//	reg_cod_reloj
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "reg_cod_reloj";
	$fdata["GoodName"] = "reg_cod_reloj";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_cod_reloj");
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


	$tdatamarcaciones_funcionarios_horas["reg_cod_reloj"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_cod_reloj";
//	reg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "reg_fecha";
	$fdata["GoodName"] = "reg_fecha";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_fecha");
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


	$tdatamarcaciones_funcionarios_horas["reg_fecha"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_fecha";
//	reg_hora_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "reg_hora_entrada";
	$fdata["GoodName"] = "reg_hora_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_hora_entrada");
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


	$tdatamarcaciones_funcionarios_horas["reg_hora_entrada"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_hora_entrada";
//	reg_hora_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "reg_hora_salida";
	$fdata["GoodName"] = "reg_hora_salida";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_hora_salida");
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


	$tdatamarcaciones_funcionarios_horas["reg_hora_salida"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_hora_salida";
//	tur_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "tur_entrada";
	$fdata["GoodName"] = "tur_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","tur_entrada");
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


	$tdatamarcaciones_funcionarios_horas["tur_entrada"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "tur_entrada";
//	reg_retraso
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "reg_retraso";
	$fdata["GoodName"] = "reg_retraso";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_retraso");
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


	$tdatamarcaciones_funcionarios_horas["reg_retraso"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_retraso";
//	reg_horas_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "reg_horas_total";
	$fdata["GoodName"] = "reg_horas_total";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_horas_total");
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


	$tdatamarcaciones_funcionarios_horas["reg_horas_total"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_horas_total";
//	reg_horas_extraordianaria
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "reg_horas_extraordianaria";
	$fdata["GoodName"] = "reg_horas_extraordianaria";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_horas_extraordianaria");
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


	$tdatamarcaciones_funcionarios_horas["reg_horas_extraordianaria"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_horas_extraordianaria";
//	reg_horas_adicional
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "reg_horas_adicional";
	$fdata["GoodName"] = "reg_horas_adicional";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_horas_adicional");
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


	$tdatamarcaciones_funcionarios_horas["reg_horas_adicional"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_horas_adicional";
//	reg_horas_extras_100
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "reg_horas_extras_100";
	$fdata["GoodName"] = "reg_horas_extras_100";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_horas_extras_100");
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


	$tdatamarcaciones_funcionarios_horas["reg_horas_extras_100"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_horas_extras_100";
//	reg_observacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "reg_observacion";
	$fdata["GoodName"] = "reg_observacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_observacion");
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


	$tdatamarcaciones_funcionarios_horas["reg_observacion"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_observacion";
//	reg_observacion_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "reg_observacion_desde";
	$fdata["GoodName"] = "reg_observacion_desde";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_observacion_desde");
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


	$tdatamarcaciones_funcionarios_horas["reg_observacion_desde"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_observacion_desde";
//	reg_observacion_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "reg_observacion_hasta";
	$fdata["GoodName"] = "reg_observacion_hasta";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_observacion_hasta");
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


	$tdatamarcaciones_funcionarios_horas["reg_observacion_hasta"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_observacion_hasta";
//	reg_observacion_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "reg_observacion_tipo";
	$fdata["GoodName"] = "reg_observacion_tipo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_observacion_tipo");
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

	
		
	$edata["LinkField"] = "tip_cod";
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


	$tdatamarcaciones_funcionarios_horas["reg_observacion_tipo"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_observacion_tipo";
//	reg_buscar_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "reg_buscar_persona";
	$fdata["GoodName"] = "reg_buscar_persona";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_buscar_persona");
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


	$tdatamarcaciones_funcionarios_horas["reg_buscar_persona"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_buscar_persona";
//	reg_buscar_anho
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "reg_buscar_anho";
	$fdata["GoodName"] = "reg_buscar_anho";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_buscar_anho");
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


	$tdatamarcaciones_funcionarios_horas["reg_buscar_anho"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_buscar_anho";
//	reg_buscar_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "reg_buscar_mes";
	$fdata["GoodName"] = "reg_buscar_mes";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_buscar_mes");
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


	$tdatamarcaciones_funcionarios_horas["reg_buscar_mes"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_buscar_mes";
//	reg_dia_letras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "reg_dia_letras";
	$fdata["GoodName"] = "reg_dia_letras";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_dia_letras");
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


	$tdatamarcaciones_funcionarios_horas["reg_dia_letras"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_dia_letras";
//	reg_fecha_calendario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "reg_fecha_calendario";
	$fdata["GoodName"] = "reg_fecha_calendario";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_fecha_calendario");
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

	$edata = array("EditFormat" => "Date");

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 0;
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


	$tdatamarcaciones_funcionarios_horas["reg_fecha_calendario"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_fecha_calendario";
//	reg_sumatoria_compensacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "reg_sumatoria_compensacion";
	$fdata["GoodName"] = "reg_sumatoria_compensacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_sumatoria_compensacion");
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


	$tdatamarcaciones_funcionarios_horas["reg_sumatoria_compensacion"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_sumatoria_compensacion";
//	reg_compensacion_por_cumplir
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "reg_compensacion_por_cumplir";
	$fdata["GoodName"] = "reg_compensacion_por_cumplir";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_funcionarios_horas","reg_compensacion_por_cumplir");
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


	$tdatamarcaciones_funcionarios_horas["reg_compensacion_por_cumplir"] = $fdata;
		$tdatamarcaciones_funcionarios_horas[".searchableFields"][] = "reg_compensacion_por_cumplir";


$tables_data["marcaciones_funcionarios_horas"]=&$tdatamarcaciones_funcionarios_horas;
$field_labels["marcaciones_funcionarios_horas"] = &$fieldLabelsmarcaciones_funcionarios_horas;
$fieldToolTips["marcaciones_funcionarios_horas"] = &$fieldToolTipsmarcaciones_funcionarios_horas;
$placeHolders["marcaciones_funcionarios_horas"] = &$placeHoldersmarcaciones_funcionarios_horas;
$page_titles["marcaciones_funcionarios_horas"] = &$pageTitlesmarcaciones_funcionarios_horas;


changeTextControlsToDate( "marcaciones_funcionarios_horas" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["marcaciones_funcionarios_horas"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["marcaciones_funcionarios_horas"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["marcaciones_funcionarios_horas"][0] = $masterParams;
				$masterTablesData["marcaciones_funcionarios_horas"][0]["masterKeys"] = array();
	$masterTablesData["marcaciones_funcionarios_horas"][0]["masterKeys"][]="per_cod";
				$masterTablesData["marcaciones_funcionarios_horas"][0]["detailKeys"] = array();
	$masterTablesData["marcaciones_funcionarios_horas"][0]["detailKeys"][]="reg_cod_persona";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_marcaciones_funcionarios_horas()
{
$proto0=array();
$proto0["m_strHead"] = "select";
$proto0["m_strFieldList"] = "'' AS reg_cod_persona,  '' AS reg_cod_reloj,  '' AS reg_fecha,  '' AS reg_hora_entrada,  '' AS reg_hora_salida,  '' AS tur_entrada,  '' AS reg_retraso,  '' AS reg_horas_total,  '' AS reg_horas_extraordianaria,  '' AS reg_horas_adicional,  '' AS reg_horas_extras_100,  '' AS reg_observacion,  '' AS reg_observacion_desde,  '' AS reg_observacion_hasta,  '' AS reg_observacion_tipo,  '' AS reg_buscar_persona,  '' AS reg_buscar_anho,  '' AS reg_buscar_mes,  '' AS reg_dia_letras,  '' AS reg_fecha_calendario,  '' AS reg_sumatoria_compensacion,  '' AS reg_compensacion_por_cumplir";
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
$proto6["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "reg_cod_persona";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto8["m_sql"] = "''";
$proto8["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "reg_cod_reloj";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto10["m_sql"] = "''";
$proto10["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "reg_fecha";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto12["m_sql"] = "''";
$proto12["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "reg_hora_entrada";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto14["m_sql"] = "''";
$proto14["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "reg_hora_salida";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto16["m_sql"] = "''";
$proto16["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "tur_entrada";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto18["m_sql"] = "''";
$proto18["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "reg_retraso";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto20["m_sql"] = "''";
$proto20["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "reg_horas_total";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto22["m_sql"] = "''";
$proto22["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "reg_horas_extraordianaria";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto24["m_sql"] = "''";
$proto24["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "reg_horas_adicional";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto26["m_sql"] = "''";
$proto26["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "reg_horas_extras_100";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto28["m_sql"] = "''";
$proto28["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "reg_observacion";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto30["m_sql"] = "''";
$proto30["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "reg_observacion_desde";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto32["m_sql"] = "''";
$proto32["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "reg_observacion_hasta";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto34["m_sql"] = "''";
$proto34["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "reg_observacion_tipo";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto36["m_sql"] = "''";
$proto36["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "reg_buscar_persona";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto38["m_sql"] = "''";
$proto38["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "reg_buscar_anho";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto40["m_sql"] = "''";
$proto40["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "reg_buscar_mes";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto42["m_sql"] = "''";
$proto42["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "reg_dia_letras";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto44["m_sql"] = "''";
$proto44["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "reg_fecha_calendario";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto46["m_sql"] = "''";
$proto46["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "reg_sumatoria_compensacion";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto48["m_sql"] = "''";
$proto48["m_srcTableName"] = "marcaciones_funcionarios_horas";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "reg_compensacion_por_cumplir";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="marcaciones_funcionarios_horas";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_marcaciones_funcionarios_horas = createSqlQuery_marcaciones_funcionarios_horas();


	
		;

																						

$tdatamarcaciones_funcionarios_horas[".sqlquery"] = $queryData_marcaciones_funcionarios_horas;



$tdatamarcaciones_funcionarios_horas[".hasEvents"] = false;

?>