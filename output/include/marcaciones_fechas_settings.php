<?php
$tdatamarcaciones_fechas = array();
$tdatamarcaciones_fechas[".searchableFields"] = array();
$tdatamarcaciones_fechas[".ShortName"] = "marcaciones_fechas";
$tdatamarcaciones_fechas[".OwnerID"] = "";
$tdatamarcaciones_fechas[".OriginalTable"] = "public.marcaciones_observaciones";


$tdatamarcaciones_fechas[".pagesByType"] = my_json_decode( "{\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" );
$tdatamarcaciones_fechas[".originalPagesByType"] = $tdatamarcaciones_fechas[".pagesByType"];
$tdatamarcaciones_fechas[".pages"] = types2pages( my_json_decode( "{\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" ) );
$tdatamarcaciones_fechas[".originalPages"] = $tdatamarcaciones_fechas[".pages"];
$tdatamarcaciones_fechas[".defaultPages"] = my_json_decode( "{\"list\":\"list\",\"print\":\"print1\",\"search\":\"search\"}" );
$tdatamarcaciones_fechas[".originalDefaultPages"] = $tdatamarcaciones_fechas[".defaultPages"];

//	field labels
$fieldLabelsmarcaciones_fechas = array();
$fieldToolTipsmarcaciones_fechas = array();
$pageTitlesmarcaciones_fechas = array();
$placeHoldersmarcaciones_fechas = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsmarcaciones_fechas["Spanish"] = array();
	$fieldToolTipsmarcaciones_fechas["Spanish"] = array();
	$placeHoldersmarcaciones_fechas["Spanish"] = array();
	$pageTitlesmarcaciones_fechas["Spanish"] = array();
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_cod_persona"] = "Funcionario";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_cod_persona"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_cod_persona"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_cod_reloj"] = "Codigo  Reloj";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_cod_reloj"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_cod_reloj"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_fecha"] = "Reg Fecha";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_fecha"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_fecha"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_hora_entrada"] = "Reg Hora Entrada";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_hora_entrada"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_hora_entrada"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_hora_salida"] = "Reg Hora Salida";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_hora_salida"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_hora_salida"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["tur_entrada"] = "Tur Entrada";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["tur_entrada"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["tur_entrada"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_retraso"] = "Reg Retraso";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_retraso"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_retraso"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_horas_total"] = "Reg Horas Total";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_horas_total"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_horas_total"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_horas_extras"] = "Reg Horas Extras";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_horas_extras"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_horas_extras"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_habil"] = "Reg Habil";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_habil"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_habil"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_hora_salida_almuerzo"] = "Reg Hora Salida Almuerzo";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_hora_salida_almuerzo"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_hora_salida_almuerzo"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_hora_entrada_almuerzo"] = "Reg Hora Entrada Almuerzo";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_hora_entrada_almuerzo"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_hora_entrada_almuerzo"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_horas_extraordianaria"] = "Reg Horas Extraordianaria";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_horas_extraordianaria"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_horas_extraordianaria"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_horas_adicional"] = "Reg Horas Adicional";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_horas_adicional"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_horas_adicional"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_horas_extras_100"] = "Reg Horas Extras 100";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_horas_extras_100"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_horas_extras_100"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_observacion"] = "Reg Observacion";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_observacion"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_observacion"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_observacion_desde"] = "Reg Observacion Desde";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_observacion_desde"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_observacion_desde"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_observacion_hasta"] = "Reg Observacion Hasta";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_observacion_hasta"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_observacion_hasta"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_observacion_tipo"] = "Reg Observacion Tipo";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_observacion_tipo"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_observacion_tipo"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_buscar_persona"] = "Reg Buscar Persona";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_buscar_persona"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_buscar_persona"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_dia_letras"] = "Reg Dia Letras";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_dia_letras"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_dia_letras"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_fecha_calendario"] = "Reg Fecha Calendario";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_fecha_calendario"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_fecha_calendario"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_fecha_inicio"] = "Reg Fecha Inicio";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_fecha_inicio"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_fecha_inicio"] = "";
	$fieldLabelsmarcaciones_fechas["Spanish"]["reg_fecha_fin"] = "Reg Fecha Fin";
	$fieldToolTipsmarcaciones_fechas["Spanish"]["reg_fecha_fin"] = "";
	$placeHoldersmarcaciones_fechas["Spanish"]["reg_fecha_fin"] = "";
	if (count($fieldToolTipsmarcaciones_fechas["Spanish"]))
		$tdatamarcaciones_fechas[".isUseToolTips"] = true;
}


	$tdatamarcaciones_fechas[".NCSearch"] = true;



$tdatamarcaciones_fechas[".shortTableName"] = "marcaciones_fechas";
$tdatamarcaciones_fechas[".nSecOptions"] = 0;

$tdatamarcaciones_fechas[".mainTableOwnerID"] = "";
$tdatamarcaciones_fechas[".entityType"] = 1;
$tdatamarcaciones_fechas[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatamarcaciones_fechas[".strOriginalTableName"] = "public.marcaciones_observaciones";

	



$tdatamarcaciones_fechas[".showAddInPopup"] = false;

$tdatamarcaciones_fechas[".showEditInPopup"] = false;

$tdatamarcaciones_fechas[".showViewInPopup"] = false;

$tdatamarcaciones_fechas[".listAjax"] = false;
//	temporary
//$tdatamarcaciones_fechas[".listAjax"] = false;

	$tdatamarcaciones_fechas[".audit"] = true;

	$tdatamarcaciones_fechas[".locking"] = false;


$pages = $tdatamarcaciones_fechas[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatamarcaciones_fechas[".edit"] = true;
	$tdatamarcaciones_fechas[".afterEditAction"] = 1;
	$tdatamarcaciones_fechas[".closePopupAfterEdit"] = 1;
	$tdatamarcaciones_fechas[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatamarcaciones_fechas[".add"] = true;
$tdatamarcaciones_fechas[".afterAddAction"] = 1;
$tdatamarcaciones_fechas[".closePopupAfterAdd"] = 1;
$tdatamarcaciones_fechas[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatamarcaciones_fechas[".list"] = true;
}



$tdatamarcaciones_fechas[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatamarcaciones_fechas[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatamarcaciones_fechas[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatamarcaciones_fechas[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatamarcaciones_fechas[".printFriendly"] = true;
}



$tdatamarcaciones_fechas[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatamarcaciones_fechas[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatamarcaciones_fechas[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatamarcaciones_fechas[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatamarcaciones_fechas[".ajaxCodeSnippetAdded"] = false;

$tdatamarcaciones_fechas[".buttonsAdded"] = false;

$tdatamarcaciones_fechas[".addPageEvents"] = false;

// use timepicker for search panel
$tdatamarcaciones_fechas[".isUseTimeForSearch"] = false;


$tdatamarcaciones_fechas[".badgeColor"] = "BC8F8F";


$tdatamarcaciones_fechas[".allSearchFields"] = array();
$tdatamarcaciones_fechas[".filterFields"] = array();
$tdatamarcaciones_fechas[".requiredSearchFields"] = array();

$tdatamarcaciones_fechas[".googleLikeFields"] = array();
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_habil";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_cod_persona";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_cod_reloj";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_fecha";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_hora_entrada";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_hora_salida";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_hora_salida_almuerzo";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_hora_entrada_almuerzo";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "tur_entrada";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_retraso";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_horas_total";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_horas_extras";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_horas_extraordianaria";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_horas_adicional";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_horas_extras_100";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_observacion";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_observacion_desde";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_observacion_hasta";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_observacion_tipo";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_buscar_persona";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_fecha_inicio";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_fecha_fin";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_dia_letras";
$tdatamarcaciones_fechas[".googleLikeFields"][] = "reg_fecha_calendario";



$tdatamarcaciones_fechas[".tableType"] = "list";

$tdatamarcaciones_fechas[".printerPageOrientation"] = 0;
$tdatamarcaciones_fechas[".nPrinterPageScale"] = 100;

$tdatamarcaciones_fechas[".nPrinterSplitRecords"] = 40;

$tdatamarcaciones_fechas[".geocodingEnabled"] = false;










$tdatamarcaciones_fechas[".pageSize"] = 20;

$tdatamarcaciones_fechas[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatamarcaciones_fechas[".strOrderBy"] = $tstrOrderBy;

$tdatamarcaciones_fechas[".orderindexes"] = array();


$tdatamarcaciones_fechas[".sqlHead"] = "select '' AS reg_habil,  '' AS reg_cod_persona,  '' AS reg_cod_reloj,  '' AS reg_fecha,  '' AS reg_hora_entrada,  '' AS reg_hora_salida,  '' AS reg_hora_salida_almuerzo,  '' AS reg_hora_entrada_almuerzo,  '' AS tur_entrada,  '' AS reg_retraso,  '' AS reg_horas_total,  '' AS reg_horas_extras,  '' AS reg_horas_extraordianaria,  '' AS reg_horas_adicional,  '' AS reg_horas_extras_100,  '' AS reg_observacion,  '' AS reg_observacion_desde,  '' AS reg_observacion_hasta,  '' AS reg_observacion_tipo,  '' AS reg_buscar_persona,  '' AS reg_fecha_inicio,  '' AS reg_fecha_fin,  '' AS reg_dia_letras,  '' AS reg_fecha_calendario";
$tdatamarcaciones_fechas[".sqlFrom"] = "";
$tdatamarcaciones_fechas[".sqlWhereExpr"] = "";
$tdatamarcaciones_fechas[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatamarcaciones_fechas[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatamarcaciones_fechas[".arrGroupsPerPage"] = $arrGPP;

$tdatamarcaciones_fechas[".highlightSearchResults"] = true;

$tableKeysmarcaciones_fechas = array();
$tdatamarcaciones_fechas[".Keys"] = $tableKeysmarcaciones_fechas;


$tdatamarcaciones_fechas[".hideMobileList"] = array();




//	reg_habil
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "reg_habil";
	$fdata["GoodName"] = "reg_habil";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_habil");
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


	$tdatamarcaciones_fechas["reg_habil"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_habil";
//	reg_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "reg_cod_persona";
	$fdata["GoodName"] = "reg_cod_persona";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_cod_persona");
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


	$tdatamarcaciones_fechas["reg_cod_persona"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_cod_persona";
//	reg_cod_reloj
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "reg_cod_reloj";
	$fdata["GoodName"] = "reg_cod_reloj";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_cod_reloj");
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


	$tdatamarcaciones_fechas["reg_cod_reloj"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_cod_reloj";
//	reg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "reg_fecha";
	$fdata["GoodName"] = "reg_fecha";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_fecha");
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


	$tdatamarcaciones_fechas["reg_fecha"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_fecha";
//	reg_hora_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "reg_hora_entrada";
	$fdata["GoodName"] = "reg_hora_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_hora_entrada");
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


	$tdatamarcaciones_fechas["reg_hora_entrada"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_hora_entrada";
//	reg_hora_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "reg_hora_salida";
	$fdata["GoodName"] = "reg_hora_salida";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_hora_salida");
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


	$tdatamarcaciones_fechas["reg_hora_salida"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_hora_salida";
//	reg_hora_salida_almuerzo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "reg_hora_salida_almuerzo";
	$fdata["GoodName"] = "reg_hora_salida_almuerzo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_hora_salida_almuerzo");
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


	$tdatamarcaciones_fechas["reg_hora_salida_almuerzo"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_hora_salida_almuerzo";
//	reg_hora_entrada_almuerzo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "reg_hora_entrada_almuerzo";
	$fdata["GoodName"] = "reg_hora_entrada_almuerzo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_hora_entrada_almuerzo");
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


	$tdatamarcaciones_fechas["reg_hora_entrada_almuerzo"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_hora_entrada_almuerzo";
//	tur_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "tur_entrada";
	$fdata["GoodName"] = "tur_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","tur_entrada");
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


	$tdatamarcaciones_fechas["tur_entrada"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "tur_entrada";
//	reg_retraso
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "reg_retraso";
	$fdata["GoodName"] = "reg_retraso";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_retraso");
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


	$tdatamarcaciones_fechas["reg_retraso"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_retraso";
//	reg_horas_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "reg_horas_total";
	$fdata["GoodName"] = "reg_horas_total";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_horas_total");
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


	$tdatamarcaciones_fechas["reg_horas_total"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_horas_total";
//	reg_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "reg_horas_extras";
	$fdata["GoodName"] = "reg_horas_extras";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_horas_extras");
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


	$tdatamarcaciones_fechas["reg_horas_extras"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_horas_extras";
//	reg_horas_extraordianaria
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "reg_horas_extraordianaria";
	$fdata["GoodName"] = "reg_horas_extraordianaria";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_horas_extraordianaria");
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


	$tdatamarcaciones_fechas["reg_horas_extraordianaria"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_horas_extraordianaria";
//	reg_horas_adicional
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "reg_horas_adicional";
	$fdata["GoodName"] = "reg_horas_adicional";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_horas_adicional");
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


	$tdatamarcaciones_fechas["reg_horas_adicional"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_horas_adicional";
//	reg_horas_extras_100
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "reg_horas_extras_100";
	$fdata["GoodName"] = "reg_horas_extras_100";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_horas_extras_100");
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


	$tdatamarcaciones_fechas["reg_horas_extras_100"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_horas_extras_100";
//	reg_observacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "reg_observacion";
	$fdata["GoodName"] = "reg_observacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_observacion");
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


	$tdatamarcaciones_fechas["reg_observacion"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_observacion";
//	reg_observacion_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "reg_observacion_desde";
	$fdata["GoodName"] = "reg_observacion_desde";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_observacion_desde");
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


	$tdatamarcaciones_fechas["reg_observacion_desde"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_observacion_desde";
//	reg_observacion_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "reg_observacion_hasta";
	$fdata["GoodName"] = "reg_observacion_hasta";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_observacion_hasta");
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


	$tdatamarcaciones_fechas["reg_observacion_hasta"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_observacion_hasta";
//	reg_observacion_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "reg_observacion_tipo";
	$fdata["GoodName"] = "reg_observacion_tipo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_observacion_tipo");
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


	$tdatamarcaciones_fechas["reg_observacion_tipo"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_observacion_tipo";
//	reg_buscar_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "reg_buscar_persona";
	$fdata["GoodName"] = "reg_buscar_persona";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_buscar_persona");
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


	$tdatamarcaciones_fechas["reg_buscar_persona"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_buscar_persona";
//	reg_fecha_inicio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "reg_fecha_inicio";
	$fdata["GoodName"] = "reg_fecha_inicio";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_fecha_inicio");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_fecha_inicio";

	
	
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


	$tdatamarcaciones_fechas["reg_fecha_inicio"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_fecha_inicio";
//	reg_fecha_fin
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "reg_fecha_fin";
	$fdata["GoodName"] = "reg_fecha_fin";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_fecha_fin");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_fecha_fin";

	
	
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


	$tdatamarcaciones_fechas["reg_fecha_fin"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_fecha_fin";
//	reg_dia_letras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "reg_dia_letras";
	$fdata["GoodName"] = "reg_dia_letras";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_dia_letras");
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


	$tdatamarcaciones_fechas["reg_dia_letras"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_dia_letras";
//	reg_fecha_calendario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "reg_fecha_calendario";
	$fdata["GoodName"] = "reg_fecha_calendario";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_fechas","reg_fecha_calendario");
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


	$tdatamarcaciones_fechas["reg_fecha_calendario"] = $fdata;
		$tdatamarcaciones_fechas[".searchableFields"][] = "reg_fecha_calendario";


$tables_data["marcaciones_fechas"]=&$tdatamarcaciones_fechas;
$field_labels["marcaciones_fechas"] = &$fieldLabelsmarcaciones_fechas;
$fieldToolTips["marcaciones_fechas"] = &$fieldToolTipsmarcaciones_fechas;
$placeHolders["marcaciones_fechas"] = &$placeHoldersmarcaciones_fechas;
$page_titles["marcaciones_fechas"] = &$pageTitlesmarcaciones_fechas;


changeTextControlsToDate( "marcaciones_fechas" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["marcaciones_fechas"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["marcaciones_fechas"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["marcaciones_fechas"][0] = $masterParams;
				$masterTablesData["marcaciones_fechas"][0]["masterKeys"] = array();
	$masterTablesData["marcaciones_fechas"][0]["masterKeys"][]="per_cod";
				$masterTablesData["marcaciones_fechas"][0]["detailKeys"] = array();
	$masterTablesData["marcaciones_fechas"][0]["detailKeys"][]="reg_cod_persona";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_marcaciones_fechas()
{
$proto0=array();
$proto0["m_strHead"] = "select";
$proto0["m_strFieldList"] = "'' AS reg_habil,  '' AS reg_cod_persona,  '' AS reg_cod_reloj,  '' AS reg_fecha,  '' AS reg_hora_entrada,  '' AS reg_hora_salida,  '' AS reg_hora_salida_almuerzo,  '' AS reg_hora_entrada_almuerzo,  '' AS tur_entrada,  '' AS reg_retraso,  '' AS reg_horas_total,  '' AS reg_horas_extras,  '' AS reg_horas_extraordianaria,  '' AS reg_horas_adicional,  '' AS reg_horas_extras_100,  '' AS reg_observacion,  '' AS reg_observacion_desde,  '' AS reg_observacion_hasta,  '' AS reg_observacion_tipo,  '' AS reg_buscar_persona,  '' AS reg_fecha_inicio,  '' AS reg_fecha_fin,  '' AS reg_dia_letras,  '' AS reg_fecha_calendario";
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
$proto6["m_srcTableName"] = "marcaciones_fechas";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "reg_habil";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto8["m_sql"] = "''";
$proto8["m_srcTableName"] = "marcaciones_fechas";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "reg_cod_persona";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto10["m_sql"] = "''";
$proto10["m_srcTableName"] = "marcaciones_fechas";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "reg_cod_reloj";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto12["m_sql"] = "''";
$proto12["m_srcTableName"] = "marcaciones_fechas";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "reg_fecha";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto14["m_sql"] = "''";
$proto14["m_srcTableName"] = "marcaciones_fechas";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "reg_hora_entrada";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto16["m_sql"] = "''";
$proto16["m_srcTableName"] = "marcaciones_fechas";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "reg_hora_salida";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto18["m_sql"] = "''";
$proto18["m_srcTableName"] = "marcaciones_fechas";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "reg_hora_salida_almuerzo";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto20["m_sql"] = "''";
$proto20["m_srcTableName"] = "marcaciones_fechas";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "reg_hora_entrada_almuerzo";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto22["m_sql"] = "''";
$proto22["m_srcTableName"] = "marcaciones_fechas";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "tur_entrada";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto24["m_sql"] = "''";
$proto24["m_srcTableName"] = "marcaciones_fechas";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "reg_retraso";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto26["m_sql"] = "''";
$proto26["m_srcTableName"] = "marcaciones_fechas";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "reg_horas_total";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto28["m_sql"] = "''";
$proto28["m_srcTableName"] = "marcaciones_fechas";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "reg_horas_extras";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto30["m_sql"] = "''";
$proto30["m_srcTableName"] = "marcaciones_fechas";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "reg_horas_extraordianaria";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto32["m_sql"] = "''";
$proto32["m_srcTableName"] = "marcaciones_fechas";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "reg_horas_adicional";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto34["m_sql"] = "''";
$proto34["m_srcTableName"] = "marcaciones_fechas";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "reg_horas_extras_100";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto36["m_sql"] = "''";
$proto36["m_srcTableName"] = "marcaciones_fechas";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "reg_observacion";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto38["m_sql"] = "''";
$proto38["m_srcTableName"] = "marcaciones_fechas";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "reg_observacion_desde";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto40["m_sql"] = "''";
$proto40["m_srcTableName"] = "marcaciones_fechas";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "reg_observacion_hasta";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto42["m_sql"] = "''";
$proto42["m_srcTableName"] = "marcaciones_fechas";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "reg_observacion_tipo";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto44["m_sql"] = "''";
$proto44["m_srcTableName"] = "marcaciones_fechas";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "reg_buscar_persona";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto46["m_sql"] = "''";
$proto46["m_srcTableName"] = "marcaciones_fechas";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "reg_fecha_inicio";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto48["m_sql"] = "''";
$proto48["m_srcTableName"] = "marcaciones_fechas";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "reg_fecha_fin";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto50["m_sql"] = "''";
$proto50["m_srcTableName"] = "marcaciones_fechas";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "reg_dia_letras";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto52["m_sql"] = "''";
$proto52["m_srcTableName"] = "marcaciones_fechas";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "reg_fecha_calendario";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="marcaciones_fechas";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_marcaciones_fechas = createSqlQuery_marcaciones_fechas();


	
		;

																								

$tdatamarcaciones_fechas[".sqlquery"] = $queryData_marcaciones_fechas;



$tdatamarcaciones_fechas[".hasEvents"] = false;

?>