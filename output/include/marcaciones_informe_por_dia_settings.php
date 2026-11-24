<?php
$tdatamarcaciones_informe_por_dia = array();
$tdatamarcaciones_informe_por_dia[".searchableFields"] = array();
$tdatamarcaciones_informe_por_dia[".ShortName"] = "marcaciones_informe_por_dia";
$tdatamarcaciones_informe_por_dia[".OwnerID"] = "";
$tdatamarcaciones_informe_por_dia[".OriginalTable"] = "public.marcaciones_observaciones";


$tdatamarcaciones_informe_por_dia[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" );
$tdatamarcaciones_informe_por_dia[".originalPagesByType"] = $tdatamarcaciones_informe_por_dia[".pagesByType"];
$tdatamarcaciones_informe_por_dia[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" ) );
$tdatamarcaciones_informe_por_dia[".originalPages"] = $tdatamarcaciones_informe_por_dia[".pages"];
$tdatamarcaciones_informe_por_dia[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print1\",\"search\":\"search\"}" );
$tdatamarcaciones_informe_por_dia[".originalDefaultPages"] = $tdatamarcaciones_informe_por_dia[".defaultPages"];

//	field labels
$fieldLabelsmarcaciones_informe_por_dia = array();
$fieldToolTipsmarcaciones_informe_por_dia = array();
$pageTitlesmarcaciones_informe_por_dia = array();
$placeHoldersmarcaciones_informe_por_dia = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsmarcaciones_informe_por_dia["Spanish"] = array();
	$fieldToolTipsmarcaciones_informe_por_dia["Spanish"] = array();
	$placeHoldersmarcaciones_informe_por_dia["Spanish"] = array();
	$pageTitlesmarcaciones_informe_por_dia["Spanish"] = array();
	$fieldLabelsmarcaciones_informe_por_dia["Spanish"]["reg_fecha"] = "Fecha";
	$fieldToolTipsmarcaciones_informe_por_dia["Spanish"]["reg_fecha"] = "";
	$placeHoldersmarcaciones_informe_por_dia["Spanish"]["reg_fecha"] = "";
	$fieldLabelsmarcaciones_informe_por_dia["Spanish"]["reg_hora_entrada"] = "Hora Entrada";
	$fieldToolTipsmarcaciones_informe_por_dia["Spanish"]["reg_hora_entrada"] = "";
	$placeHoldersmarcaciones_informe_por_dia["Spanish"]["reg_hora_entrada"] = "";
	$fieldLabelsmarcaciones_informe_por_dia["Spanish"]["reg_hora_salida"] = "Hora Salida";
	$fieldToolTipsmarcaciones_informe_por_dia["Spanish"]["reg_hora_salida"] = "";
	$placeHoldersmarcaciones_informe_por_dia["Spanish"]["reg_hora_salida"] = "";
	$fieldLabelsmarcaciones_informe_por_dia["Spanish"]["reg_retraso"] = "Retraso";
	$fieldToolTipsmarcaciones_informe_por_dia["Spanish"]["reg_retraso"] = "";
	$placeHoldersmarcaciones_informe_por_dia["Spanish"]["reg_retraso"] = "";
	$fieldLabelsmarcaciones_informe_por_dia["Spanish"]["reg_funcionario"] = "Funcionario";
	$fieldToolTipsmarcaciones_informe_por_dia["Spanish"]["reg_funcionario"] = "";
	$placeHoldersmarcaciones_informe_por_dia["Spanish"]["reg_funcionario"] = "";
	$fieldLabelsmarcaciones_informe_por_dia["Spanish"]["reg_fecha_buscar"] = "Fecha Buscar";
	$fieldToolTipsmarcaciones_informe_por_dia["Spanish"]["reg_fecha_buscar"] = "";
	$placeHoldersmarcaciones_informe_por_dia["Spanish"]["reg_fecha_buscar"] = "";
	if (count($fieldToolTipsmarcaciones_informe_por_dia["Spanish"]))
		$tdatamarcaciones_informe_por_dia[".isUseToolTips"] = true;
}


	$tdatamarcaciones_informe_por_dia[".NCSearch"] = true;



$tdatamarcaciones_informe_por_dia[".shortTableName"] = "marcaciones_informe_por_dia";
$tdatamarcaciones_informe_por_dia[".nSecOptions"] = 0;

$tdatamarcaciones_informe_por_dia[".mainTableOwnerID"] = "";
$tdatamarcaciones_informe_por_dia[".entityType"] = 1;
$tdatamarcaciones_informe_por_dia[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatamarcaciones_informe_por_dia[".strOriginalTableName"] = "public.marcaciones_observaciones";

	



$tdatamarcaciones_informe_por_dia[".showAddInPopup"] = false;

$tdatamarcaciones_informe_por_dia[".showEditInPopup"] = false;

$tdatamarcaciones_informe_por_dia[".showViewInPopup"] = false;

$tdatamarcaciones_informe_por_dia[".listAjax"] = false;
//	temporary
//$tdatamarcaciones_informe_por_dia[".listAjax"] = false;

	$tdatamarcaciones_informe_por_dia[".audit"] = true;

	$tdatamarcaciones_informe_por_dia[".locking"] = false;


$pages = $tdatamarcaciones_informe_por_dia[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatamarcaciones_informe_por_dia[".edit"] = true;
	$tdatamarcaciones_informe_por_dia[".afterEditAction"] = 1;
	$tdatamarcaciones_informe_por_dia[".closePopupAfterEdit"] = 1;
	$tdatamarcaciones_informe_por_dia[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatamarcaciones_informe_por_dia[".add"] = true;
$tdatamarcaciones_informe_por_dia[".afterAddAction"] = 1;
$tdatamarcaciones_informe_por_dia[".closePopupAfterAdd"] = 1;
$tdatamarcaciones_informe_por_dia[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatamarcaciones_informe_por_dia[".list"] = true;
}



$tdatamarcaciones_informe_por_dia[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatamarcaciones_informe_por_dia[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatamarcaciones_informe_por_dia[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatamarcaciones_informe_por_dia[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatamarcaciones_informe_por_dia[".printFriendly"] = true;
}



$tdatamarcaciones_informe_por_dia[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatamarcaciones_informe_por_dia[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatamarcaciones_informe_por_dia[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatamarcaciones_informe_por_dia[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatamarcaciones_informe_por_dia[".ajaxCodeSnippetAdded"] = false;

$tdatamarcaciones_informe_por_dia[".buttonsAdded"] = false;

$tdatamarcaciones_informe_por_dia[".addPageEvents"] = false;

// use timepicker for search panel
$tdatamarcaciones_informe_por_dia[".isUseTimeForSearch"] = false;


$tdatamarcaciones_informe_por_dia[".badgeColor"] = "6493EA";


$tdatamarcaciones_informe_por_dia[".allSearchFields"] = array();
$tdatamarcaciones_informe_por_dia[".filterFields"] = array();
$tdatamarcaciones_informe_por_dia[".requiredSearchFields"] = array();

$tdatamarcaciones_informe_por_dia[".googleLikeFields"] = array();
$tdatamarcaciones_informe_por_dia[".googleLikeFields"][] = "reg_funcionario";
$tdatamarcaciones_informe_por_dia[".googleLikeFields"][] = "reg_fecha";
$tdatamarcaciones_informe_por_dia[".googleLikeFields"][] = "reg_fecha_buscar";
$tdatamarcaciones_informe_por_dia[".googleLikeFields"][] = "reg_hora_entrada";
$tdatamarcaciones_informe_por_dia[".googleLikeFields"][] = "reg_hora_salida";
$tdatamarcaciones_informe_por_dia[".googleLikeFields"][] = "reg_retraso";



$tdatamarcaciones_informe_por_dia[".tableType"] = "list";

$tdatamarcaciones_informe_por_dia[".printerPageOrientation"] = 0;
$tdatamarcaciones_informe_por_dia[".nPrinterPageScale"] = 100;

$tdatamarcaciones_informe_por_dia[".nPrinterSplitRecords"] = 40;

$tdatamarcaciones_informe_por_dia[".geocodingEnabled"] = false;










$tdatamarcaciones_informe_por_dia[".pageSize"] = 20;

$tdatamarcaciones_informe_por_dia[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatamarcaciones_informe_por_dia[".strOrderBy"] = $tstrOrderBy;

$tdatamarcaciones_informe_por_dia[".orderindexes"] = array();


$tdatamarcaciones_informe_por_dia[".sqlHead"] = "select '' AS reg_funcionario,  '' AS reg_fecha,  '' AS reg_fecha_buscar,  '' AS reg_hora_entrada,  '' AS reg_hora_salida,  '' AS reg_retraso";
$tdatamarcaciones_informe_por_dia[".sqlFrom"] = "";
$tdatamarcaciones_informe_por_dia[".sqlWhereExpr"] = "";
$tdatamarcaciones_informe_por_dia[".sqlTail"] = "";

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
$tdatamarcaciones_informe_por_dia[".arrGridTabs"] = $arrGridTabs;









//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatamarcaciones_informe_por_dia[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatamarcaciones_informe_por_dia[".arrGroupsPerPage"] = $arrGPP;

$tdatamarcaciones_informe_por_dia[".highlightSearchResults"] = true;

$tableKeysmarcaciones_informe_por_dia = array();
$tdatamarcaciones_informe_por_dia[".Keys"] = $tableKeysmarcaciones_informe_por_dia;


$tdatamarcaciones_informe_por_dia[".hideMobileList"] = array();




//	reg_funcionario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "reg_funcionario";
	$fdata["GoodName"] = "reg_funcionario";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_por_dia","reg_funcionario");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_funcionario";

	
	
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


	$tdatamarcaciones_informe_por_dia["reg_funcionario"] = $fdata;
		$tdatamarcaciones_informe_por_dia[".searchableFields"][] = "reg_funcionario";
//	reg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "reg_fecha";
	$fdata["GoodName"] = "reg_fecha";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_por_dia","reg_fecha");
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

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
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


	$tdatamarcaciones_informe_por_dia["reg_fecha"] = $fdata;
		$tdatamarcaciones_informe_por_dia[".searchableFields"][] = "reg_fecha";
//	reg_fecha_buscar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "reg_fecha_buscar";
	$fdata["GoodName"] = "reg_fecha_buscar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_por_dia","reg_fecha_buscar");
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


	$tdatamarcaciones_informe_por_dia["reg_fecha_buscar"] = $fdata;
		$tdatamarcaciones_informe_por_dia[".searchableFields"][] = "reg_fecha_buscar";
//	reg_hora_entrada
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "reg_hora_entrada";
	$fdata["GoodName"] = "reg_hora_entrada";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_por_dia","reg_hora_entrada");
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

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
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


	$tdatamarcaciones_informe_por_dia["reg_hora_entrada"] = $fdata;
		$tdatamarcaciones_informe_por_dia[".searchableFields"][] = "reg_hora_entrada";
//	reg_hora_salida
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "reg_hora_salida";
	$fdata["GoodName"] = "reg_hora_salida";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_por_dia","reg_hora_salida");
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

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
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


	$tdatamarcaciones_informe_por_dia["reg_hora_salida"] = $fdata;
		$tdatamarcaciones_informe_por_dia[".searchableFields"][] = "reg_hora_salida";
//	reg_retraso
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "reg_retraso";
	$fdata["GoodName"] = "reg_retraso";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_informe_por_dia","reg_retraso");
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

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
		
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


	$tdatamarcaciones_informe_por_dia["reg_retraso"] = $fdata;
		$tdatamarcaciones_informe_por_dia[".searchableFields"][] = "reg_retraso";


$tables_data["marcaciones_informe_por_dia"]=&$tdatamarcaciones_informe_por_dia;
$field_labels["marcaciones_informe_por_dia"] = &$fieldLabelsmarcaciones_informe_por_dia;
$fieldToolTips["marcaciones_informe_por_dia"] = &$fieldToolTipsmarcaciones_informe_por_dia;
$placeHolders["marcaciones_informe_por_dia"] = &$placeHoldersmarcaciones_informe_por_dia;
$page_titles["marcaciones_informe_por_dia"] = &$pageTitlesmarcaciones_informe_por_dia;


changeTextControlsToDate( "marcaciones_informe_por_dia" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["marcaciones_informe_por_dia"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["marcaciones_informe_por_dia"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_marcaciones_informe_por_dia()
{
$proto0=array();
$proto0["m_strHead"] = "select";
$proto0["m_strFieldList"] = "'' AS reg_funcionario,  '' AS reg_fecha,  '' AS reg_fecha_buscar,  '' AS reg_hora_entrada,  '' AS reg_hora_salida,  '' AS reg_retraso";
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
$proto6["m_srcTableName"] = "marcaciones_informe_por_dia";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "reg_funcionario";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto8["m_sql"] = "''";
$proto8["m_srcTableName"] = "marcaciones_informe_por_dia";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "reg_fecha";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto10["m_sql"] = "''";
$proto10["m_srcTableName"] = "marcaciones_informe_por_dia";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "reg_fecha_buscar";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto12["m_sql"] = "''";
$proto12["m_srcTableName"] = "marcaciones_informe_por_dia";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "reg_hora_entrada";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto14["m_sql"] = "''";
$proto14["m_srcTableName"] = "marcaciones_informe_por_dia";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "reg_hora_salida";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto16["m_sql"] = "''";
$proto16["m_srcTableName"] = "marcaciones_informe_por_dia";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "reg_retraso";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="marcaciones_informe_por_dia";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_marcaciones_informe_por_dia = createSqlQuery_marcaciones_informe_por_dia();


	
		;

						

$tdatamarcaciones_informe_por_dia[".sqlquery"] = $queryData_marcaciones_informe_por_dia;



$tdatamarcaciones_informe_por_dia[".hasEvents"] = false;

?>