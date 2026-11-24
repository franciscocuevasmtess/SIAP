<?php
$tdatamarcaciones_informe_diario = array();
$tdatamarcaciones_informe_diario[".searchableFields"] = array();
$tdatamarcaciones_informe_diario[".ShortName"] = "marcaciones_informe_diario";
$tdatamarcaciones_informe_diario[".OwnerID"] = "";
$tdatamarcaciones_informe_diario[".OriginalTable"] = "public.marcaciones_observaciones";


$tdatamarcaciones_informe_diario[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" );
$tdatamarcaciones_informe_diario[".originalPagesByType"] = $tdatamarcaciones_informe_diario[".pagesByType"];
$tdatamarcaciones_informe_diario[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" ) );
$tdatamarcaciones_informe_diario[".originalPages"] = $tdatamarcaciones_informe_diario[".pages"];
$tdatamarcaciones_informe_diario[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print1\",\"search\":\"search\"}" );
$tdatamarcaciones_informe_diario[".originalDefaultPages"] = $tdatamarcaciones_informe_diario[".defaultPages"];

//	field labels
$fieldLabelsmarcaciones_informe_diario = array();
$fieldToolTipsmarcaciones_informe_diario = array();
$pageTitlesmarcaciones_informe_diario = array();
$placeHoldersmarcaciones_informe_diario = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsmarcaciones_informe_diario["Spanish"] = array();
	$fieldToolTipsmarcaciones_informe_diario["Spanish"] = array();
	$placeHoldersmarcaciones_informe_diario["Spanish"] = array();
	$pageTitlesmarcaciones_informe_diario["Spanish"] = array();
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_fecha"] = "Fecha";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_fecha"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_fecha"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_hora_entrada"] = "Hora Entrada";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_hora_entrada"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_hora_entrada"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_hora_salida"] = "Hora Salida";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_hora_salida"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_hora_salida"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["tur_entrada"] = "Entrada";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["tur_entrada"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["tur_entrada"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_retraso"] = "Retraso";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_retraso"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_retraso"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_horas_total"] = "Total Horas Trabajadas";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_horas_total"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_horas_total"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_horas_extras"] = "Horas Extras";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_horas_extras"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_horas_extras"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_reloj_entrada"] = "Reloj Entrada";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_reloj_entrada"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_reloj_entrada"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_reloj_salida"] = "Reloj Salida";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_reloj_salida"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_reloj_salida"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_observacion"] = "Observacion";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_observacion"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_observacion"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_observacion_desde"] = "Desde";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_observacion_desde"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_observacion_desde"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_observacion_hasta"] = "Hasta";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_observacion_hasta"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_observacion_hasta"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_fecha_buscar"] = "Fecha";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_fecha_buscar"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_fecha_buscar"] = "";
	$fieldLabelsmarcaciones_informe_diario["Spanish"]["reg_cod_personal"] = "Reg Cod Personal";
	$fieldToolTipsmarcaciones_informe_diario["Spanish"]["reg_cod_personal"] = "";
	$placeHoldersmarcaciones_informe_diario["Spanish"]["reg_cod_personal"] = "";
	if (count($fieldToolTipsmarcaciones_informe_diario["Spanish"]))
		$tdatamarcaciones_informe_diario[".isUseToolTips"] = true;
}


	$tdatamarcaciones_informe_diario[".NCSearch"] = true;



$tdatamarcaciones_informe_diario[".shortTableName"] = "marcaciones_informe_diario";
$tdatamarcaciones_informe_diario[".nSecOptions"] = 0;

$tdatamarcaciones_informe_diario[".mainTableOwnerID"] = "";
$tdatamarcaciones_informe_diario[".entityType"] = 1;
$tdatamarcaciones_informe_diario[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatamarcaciones_informe_diario[".strOriginalTableName"] = "public.marcaciones_observaciones";

	



$tdatamarcaciones_informe_diario[".showAddInPopup"] = false;

$tdatamarcaciones_informe_diario[".showEditInPopup"] = false;

$tdatamarcaciones_informe_diario[".showViewInPopup"] = false;

$tdatamarcaciones_informe_diario[".listAjax"] = false;
//	temporary
//$tdatamarcaciones_informe_diario[".listAjax"] = false;

	$tdatamarcaciones_informe_diario[".audit"] = true;

	$tdatamarcaciones_informe_diario[".locking"] = false;


$pages = $tdatamarcaciones_informe_diario[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatamarcaciones_informe_diario[".edit"] = true;
	$tdatamarcaciones_informe_diario[".afterEditAction"] = 1;
	$tdatamarcaciones_informe_diario[".closePopupAfterEdit"] = 1;
	$tdatamarcaciones_informe_diario[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatamarcaciones_informe_diario[".add"] = true;
$tdatamarcaciones_informe_diario[".afterAddAction"] = 1;
$tdatamarcaciones_informe_diario[".closePopupAfterAdd"] = 1;
$tdatamarcaciones_informe_diario[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatamarcaciones_informe_diario[".list"] = true;
}



$tdatamarcaciones_informe_diario[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatamarcaciones_informe_diario[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatamarcaciones_informe_diario[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatamarcaciones_informe_diario[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatamarcaciones_informe_diario[".printFriendly"] = true;
}



$tdatamarcaciones_informe_diario[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatamarcaciones_informe_diario[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatamarcaciones_informe_diario[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatamarcaciones_informe_diario[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatamarcaciones_informe_diario[".ajaxCodeSnippetAdded"] = false;

$tdatamarcaciones_informe_diario[".buttonsAdded"] = false;

$tdatamarcaciones_informe_diario[".addPageEvents"] = false;

// use timepicker for search panel
$tdatamarcaciones_informe_diario[".isUseTimeForSearch"] = false;


$tdatamarcaciones_informe_diario[".badgeColor"] = "DB7093";


$tdatamarcaciones_informe_diario[".allSearchFields"] = array();
$tdatamarcaciones_informe_diario[".filterFields"] = array();
$tdatamarcaciones_informe_diario[".requiredSearchFields"] = array();

$tdatamarcaciones_informe_diario[".googleLikeFields"] = array();
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_cod_personal";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_fecha";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_hora_entrada";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_reloj_entrada";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_hora_salida";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_reloj_salida";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "tur_entrada";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_retraso";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_horas_total";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_horas_extras";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_observacion";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_observacion_desde";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_observacion_hasta";
$tdatamarcaciones_informe_diario[".googleLikeFields"][] = "reg_fecha_buscar";



$tdatamarcaciones_informe_diario[".tableType"] = "list";

$tdatamarcaciones_informe_diario[".printerPageOrientation"] = 0;
$tdatamarcaciones_informe_diario[".nPrinterPageScale"] = 100;

$tdatamarcaciones_informe_diario[".nPrinterSplitRecords"] = 40;

$tdatamarcaciones_informe_diario[".geocodingEnabled"] = false;










$tdatamarcaciones_informe_diario[".pageSize"] = 20;

$tdatamarcaciones_informe_diario[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatamarcaciones_informe_diario[".strOrderBy"] = $tstrOrderBy;

$tdatamarcaciones_informe_diario[".orderindexes"] = array();


$tdatamarcaciones_informe_diario[".sqlHead"] = "select 0 AS reg_cod_personal,  '' AS reg_fecha,  '' AS reg_hora_entrada,  '' AS reg_reloj_entrada,  '' AS reg_hora_salida,  '' AS reg_reloj_salida,  '' AS tur_entrada,  '' AS reg_retraso,  '' AS reg_horas_total,  '' AS reg_horas_extras,  '' AS reg_observacion,  '' AS reg_observacion_desde,  '' AS reg_observacion_hasta,  '' AS reg_fecha_buscar";
$tdatamarcaciones_informe_diario[".sqlFrom"] = "";
$tdatamarcaciones_informe_diario[".sqlWhereExpr"] = "";
$tdatamarcaciones_informe_diario[".sqlTail"] = "";

//fill array of tabs for list page
$arrGridTabs = array();
$arrGridTabs[] = array(
	'tabId' => "",
	'name' => "All data",
	'nameType' => 'Text',
	'where' => "",
	'showRowCount' => 0,
	'hideEmpty' => 0,
);
$tdatamarcaciones_informe_diario[".arrGridTabs"] = $arrGridTabs;









//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatamarcaciones_informe_diario[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatamarcaciones_informe_diario[".arrGroupsPerPage"] = $arrGPP;

$tdatamarcaciones_informe_diario[".highlightSearchResults"] = true;

$tableKeysmarcaciones_informe_diario = array();
$tdatamarcaciones_informe_diario[".Keys"] = $tableKeysmarcaciones_informe_diario;


$tdatamarcaciones_informe_diario[".hideMobileList"] = array();




//	reg_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "reg_cod_personal";
	$fdata["GoodName"] = "reg_cod_personal";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "reg_cod_personal";

	
	
		$fdata["FullName"] = "reg_cod_personal";

	
	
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


	$tdatamarcaciones_informe_diario["reg_cod_personal"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_cod_personal";
//	reg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "reg_fecha";
	$fdata["GoodName"] = "reg_fecha";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_fecha");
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

	$edata = array("EditFormat" => "Date");

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
		$edata["DateEditType"] = 5;
	$edata["InitialYearFactor"] = 100;
	$edata["LastYearFactor"] = 10;

	
	
	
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


	$tdatamarcaciones_informe_diario["reg_fecha"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_fecha";
//	reg_hora_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "reg_hora_entrada";
	$fdata["GoodName"] = "reg_hora_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_hora_entrada");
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


	$tdatamarcaciones_informe_diario["reg_hora_entrada"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_hora_entrada";
//	reg_reloj_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "reg_reloj_entrada";
	$fdata["GoodName"] = "reg_reloj_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_reloj_entrada");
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


	$tdatamarcaciones_informe_diario["reg_reloj_entrada"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_reloj_entrada";
//	reg_hora_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "reg_hora_salida";
	$fdata["GoodName"] = "reg_hora_salida";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_hora_salida");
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


	$tdatamarcaciones_informe_diario["reg_hora_salida"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_hora_salida";
//	reg_reloj_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "reg_reloj_salida";
	$fdata["GoodName"] = "reg_reloj_salida";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_reloj_salida");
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


	$tdatamarcaciones_informe_diario["reg_reloj_salida"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_reloj_salida";
//	tur_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "tur_entrada";
	$fdata["GoodName"] = "tur_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","tur_entrada");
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


	$tdatamarcaciones_informe_diario["tur_entrada"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "tur_entrada";
//	reg_retraso
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "reg_retraso";
	$fdata["GoodName"] = "reg_retraso";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_retraso");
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


	$tdatamarcaciones_informe_diario["reg_retraso"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_retraso";
//	reg_horas_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "reg_horas_total";
	$fdata["GoodName"] = "reg_horas_total";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_horas_total");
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


	$tdatamarcaciones_informe_diario["reg_horas_total"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_horas_total";
//	reg_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "reg_horas_extras";
	$fdata["GoodName"] = "reg_horas_extras";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_horas_extras");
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


	$tdatamarcaciones_informe_diario["reg_horas_extras"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_horas_extras";
//	reg_observacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "reg_observacion";
	$fdata["GoodName"] = "reg_observacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_observacion");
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


	$tdatamarcaciones_informe_diario["reg_observacion"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_observacion";
//	reg_observacion_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "reg_observacion_desde";
	$fdata["GoodName"] = "reg_observacion_desde";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_observacion_desde");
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


	$tdatamarcaciones_informe_diario["reg_observacion_desde"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_observacion_desde";
//	reg_observacion_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "reg_observacion_hasta";
	$fdata["GoodName"] = "reg_observacion_hasta";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_observacion_hasta");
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


	$tdatamarcaciones_informe_diario["reg_observacion_hasta"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_observacion_hasta";
//	reg_fecha_buscar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "reg_fecha_buscar";
	$fdata["GoodName"] = "reg_fecha_buscar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_diario","reg_fecha_buscar");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_fecha_buscar";

	
	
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


	$tdatamarcaciones_informe_diario["reg_fecha_buscar"] = $fdata;
		$tdatamarcaciones_informe_diario[".searchableFields"][] = "reg_fecha_buscar";


$tables_data["marcaciones_informe_diario"]=&$tdatamarcaciones_informe_diario;
$field_labels["marcaciones_informe_diario"] = &$fieldLabelsmarcaciones_informe_diario;
$fieldToolTips["marcaciones_informe_diario"] = &$fieldToolTipsmarcaciones_informe_diario;
$placeHolders["marcaciones_informe_diario"] = &$placeHoldersmarcaciones_informe_diario;
$page_titles["marcaciones_informe_diario"] = &$pageTitlesmarcaciones_informe_diario;


changeTextControlsToDate( "marcaciones_informe_diario" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["marcaciones_informe_diario"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["marcaciones_informe_diario"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_marcaciones_informe_diario()
{
$proto0=array();
$proto0["m_strHead"] = "select";
$proto0["m_strFieldList"] = "0 AS reg_cod_personal,  '' AS reg_fecha,  '' AS reg_hora_entrada,  '' AS reg_reloj_entrada,  '' AS reg_hora_salida,  '' AS reg_reloj_salida,  '' AS tur_entrada,  '' AS reg_retraso,  '' AS reg_horas_total,  '' AS reg_horas_extras,  '' AS reg_observacion,  '' AS reg_observacion_desde,  '' AS reg_observacion_hasta,  '' AS reg_fecha_buscar";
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
	"m_sql" => "0"
));

$proto6["m_sql"] = "0";
$proto6["m_srcTableName"] = "marcaciones_informe_diario";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "reg_cod_personal";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto8["m_sql"] = "''";
$proto8["m_srcTableName"] = "marcaciones_informe_diario";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "reg_fecha";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto10["m_sql"] = "''";
$proto10["m_srcTableName"] = "marcaciones_informe_diario";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "reg_hora_entrada";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto12["m_sql"] = "''";
$proto12["m_srcTableName"] = "marcaciones_informe_diario";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "reg_reloj_entrada";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto14["m_sql"] = "''";
$proto14["m_srcTableName"] = "marcaciones_informe_diario";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "reg_hora_salida";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto16["m_sql"] = "''";
$proto16["m_srcTableName"] = "marcaciones_informe_diario";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "reg_reloj_salida";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto18["m_sql"] = "''";
$proto18["m_srcTableName"] = "marcaciones_informe_diario";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "tur_entrada";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto20["m_sql"] = "''";
$proto20["m_srcTableName"] = "marcaciones_informe_diario";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "reg_retraso";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto22["m_sql"] = "''";
$proto22["m_srcTableName"] = "marcaciones_informe_diario";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "reg_horas_total";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto24["m_sql"] = "''";
$proto24["m_srcTableName"] = "marcaciones_informe_diario";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "reg_horas_extras";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto26["m_sql"] = "''";
$proto26["m_srcTableName"] = "marcaciones_informe_diario";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "reg_observacion";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto28["m_sql"] = "''";
$proto28["m_srcTableName"] = "marcaciones_informe_diario";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "reg_observacion_desde";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto30["m_sql"] = "''";
$proto30["m_srcTableName"] = "marcaciones_informe_diario";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "reg_observacion_hasta";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto32["m_sql"] = "''";
$proto32["m_srcTableName"] = "marcaciones_informe_diario";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "reg_fecha_buscar";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="marcaciones_informe_diario";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_marcaciones_informe_diario = createSqlQuery_marcaciones_informe_diario();


	
		;

														

$tdatamarcaciones_informe_diario[".sqlquery"] = $queryData_marcaciones_informe_diario;



$tdatamarcaciones_informe_diario[".hasEvents"] = false;

?>