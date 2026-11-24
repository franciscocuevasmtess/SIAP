<?php
$tdatamarcaciones_mensuales = array();
$tdatamarcaciones_mensuales[".searchableFields"] = array();
$tdatamarcaciones_mensuales[".ShortName"] = "marcaciones_mensuales";
$tdatamarcaciones_mensuales[".OwnerID"] = "";
$tdatamarcaciones_mensuales[".OriginalTable"] = "public.marcaciones_observaciones";


$tdatamarcaciones_mensuales[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" );
$tdatamarcaciones_mensuales[".originalPagesByType"] = $tdatamarcaciones_mensuales[".pagesByType"];
$tdatamarcaciones_mensuales[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" ) );
$tdatamarcaciones_mensuales[".originalPages"] = $tdatamarcaciones_mensuales[".pages"];
$tdatamarcaciones_mensuales[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\"}" );
$tdatamarcaciones_mensuales[".originalDefaultPages"] = $tdatamarcaciones_mensuales[".defaultPages"];

//	field labels
$fieldLabelsmarcaciones_mensuales = array();
$fieldToolTipsmarcaciones_mensuales = array();
$pageTitlesmarcaciones_mensuales = array();
$placeHoldersmarcaciones_mensuales = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsmarcaciones_mensuales["Spanish"] = array();
	$fieldToolTipsmarcaciones_mensuales["Spanish"] = array();
	$placeHoldersmarcaciones_mensuales["Spanish"] = array();
	$pageTitlesmarcaciones_mensuales["Spanish"] = array();
	$fieldLabelsmarcaciones_mensuales["Spanish"]["reg_fecha"] = "Fecha";
	$fieldToolTipsmarcaciones_mensuales["Spanish"]["reg_fecha"] = "";
	$placeHoldersmarcaciones_mensuales["Spanish"]["reg_fecha"] = "";
	$fieldLabelsmarcaciones_mensuales["Spanish"]["reg_funcionario_buscar"] = "Funcionario";
	$fieldToolTipsmarcaciones_mensuales["Spanish"]["reg_funcionario_buscar"] = "";
	$placeHoldersmarcaciones_mensuales["Spanish"]["reg_funcionario_buscar"] = "";
	$fieldLabelsmarcaciones_mensuales["Spanish"]["reg_anho_buscar"] = "Año";
	$fieldToolTipsmarcaciones_mensuales["Spanish"]["reg_anho_buscar"] = "";
	$placeHoldersmarcaciones_mensuales["Spanish"]["reg_anho_buscar"] = "";
	$fieldLabelsmarcaciones_mensuales["Spanish"]["reg_mes_buscar"] = "Mes";
	$fieldToolTipsmarcaciones_mensuales["Spanish"]["reg_mes_buscar"] = "";
	$placeHoldersmarcaciones_mensuales["Spanish"]["reg_mes_buscar"] = "";
	$fieldLabelsmarcaciones_mensuales["Spanish"]["entradas"] = "Entradas";
	$fieldToolTipsmarcaciones_mensuales["Spanish"]["entradas"] = "";
	$placeHoldersmarcaciones_mensuales["Spanish"]["entradas"] = "";
	$fieldLabelsmarcaciones_mensuales["Spanish"]["salidas"] = "Salidas";
	$fieldToolTipsmarcaciones_mensuales["Spanish"]["salidas"] = "";
	$placeHoldersmarcaciones_mensuales["Spanish"]["salidas"] = "";
	if (count($fieldToolTipsmarcaciones_mensuales["Spanish"]))
		$tdatamarcaciones_mensuales[".isUseToolTips"] = true;
}


	$tdatamarcaciones_mensuales[".NCSearch"] = true;



$tdatamarcaciones_mensuales[".shortTableName"] = "marcaciones_mensuales";
$tdatamarcaciones_mensuales[".nSecOptions"] = 0;

$tdatamarcaciones_mensuales[".mainTableOwnerID"] = "";
$tdatamarcaciones_mensuales[".entityType"] = 1;
$tdatamarcaciones_mensuales[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatamarcaciones_mensuales[".strOriginalTableName"] = "public.marcaciones_observaciones";

	



$tdatamarcaciones_mensuales[".showAddInPopup"] = false;

$tdatamarcaciones_mensuales[".showEditInPopup"] = false;

$tdatamarcaciones_mensuales[".showViewInPopup"] = false;

$tdatamarcaciones_mensuales[".listAjax"] = false;
//	temporary
//$tdatamarcaciones_mensuales[".listAjax"] = false;

	$tdatamarcaciones_mensuales[".audit"] = true;

	$tdatamarcaciones_mensuales[".locking"] = false;


$pages = $tdatamarcaciones_mensuales[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatamarcaciones_mensuales[".edit"] = true;
	$tdatamarcaciones_mensuales[".afterEditAction"] = 1;
	$tdatamarcaciones_mensuales[".closePopupAfterEdit"] = 1;
	$tdatamarcaciones_mensuales[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatamarcaciones_mensuales[".add"] = true;
$tdatamarcaciones_mensuales[".afterAddAction"] = 1;
$tdatamarcaciones_mensuales[".closePopupAfterAdd"] = 1;
$tdatamarcaciones_mensuales[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatamarcaciones_mensuales[".list"] = true;
}



$tdatamarcaciones_mensuales[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatamarcaciones_mensuales[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatamarcaciones_mensuales[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatamarcaciones_mensuales[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatamarcaciones_mensuales[".printFriendly"] = true;
}



$tdatamarcaciones_mensuales[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatamarcaciones_mensuales[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatamarcaciones_mensuales[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatamarcaciones_mensuales[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatamarcaciones_mensuales[".ajaxCodeSnippetAdded"] = false;

$tdatamarcaciones_mensuales[".buttonsAdded"] = false;

$tdatamarcaciones_mensuales[".addPageEvents"] = false;

// use timepicker for search panel
$tdatamarcaciones_mensuales[".isUseTimeForSearch"] = false;


$tdatamarcaciones_mensuales[".badgeColor"] = "1E90FF";


$tdatamarcaciones_mensuales[".allSearchFields"] = array();
$tdatamarcaciones_mensuales[".filterFields"] = array();
$tdatamarcaciones_mensuales[".requiredSearchFields"] = array();

$tdatamarcaciones_mensuales[".googleLikeFields"] = array();
$tdatamarcaciones_mensuales[".googleLikeFields"][] = "reg_fecha";
$tdatamarcaciones_mensuales[".googleLikeFields"][] = "entradas";
$tdatamarcaciones_mensuales[".googleLikeFields"][] = "salidas";
$tdatamarcaciones_mensuales[".googleLikeFields"][] = "reg_funcionario_buscar";
$tdatamarcaciones_mensuales[".googleLikeFields"][] = "reg_anho_buscar";
$tdatamarcaciones_mensuales[".googleLikeFields"][] = "reg_mes_buscar";



$tdatamarcaciones_mensuales[".tableType"] = "list";

$tdatamarcaciones_mensuales[".printerPageOrientation"] = 0;
$tdatamarcaciones_mensuales[".nPrinterPageScale"] = 100;

$tdatamarcaciones_mensuales[".nPrinterSplitRecords"] = 40;

$tdatamarcaciones_mensuales[".geocodingEnabled"] = false;






$tdatamarcaciones_mensuales[".searchIsRequiredForFilters"] = true;

$tdatamarcaciones_mensuales[".noRecordsFirstPage"] = true;



$tdatamarcaciones_mensuales[".pageSize"] = 20;

$tdatamarcaciones_mensuales[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY reg_fecha desc";
$tdatamarcaciones_mensuales[".strOrderBy"] = $tstrOrderBy;

$tdatamarcaciones_mensuales[".orderindexes"] = array();
			$tdatamarcaciones_mensuales[".orderindexes"][] = array(1, (0 ? "ASC" : "DESC"), "reg_fecha");


$tdatamarcaciones_mensuales[".sqlHead"] = "		SELECT reg_fecha,      STRING_AGG(CASE           WHEN reg_hora < '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora) AS entradas,      STRING_AGG(CASE           WHEN reg_hora >= '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora) AS salidas,      '' AS reg_funcionario_buscar,      '' AS reg_anho_buscar,      '' AS reg_mes_buscar";
$tdatamarcaciones_mensuales[".sqlFrom"] = "FROM registros_entrada_salida";
$tdatamarcaciones_mensuales[".sqlWhereExpr"] = "";
$tdatamarcaciones_mensuales[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatamarcaciones_mensuales[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatamarcaciones_mensuales[".arrGroupsPerPage"] = $arrGPP;

$tdatamarcaciones_mensuales[".highlightSearchResults"] = true;

$tableKeysmarcaciones_mensuales = array();
$tdatamarcaciones_mensuales[".Keys"] = $tableKeysmarcaciones_mensuales;


$tdatamarcaciones_mensuales[".hideMobileList"] = array();




//	reg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "reg_fecha";
	$fdata["GoodName"] = "reg_fecha";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("marcaciones_mensuales","reg_fecha");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "reg_fecha";

		$fdata["sourceSingle"] = "reg_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "reg_fecha";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
		$edata["DateEditType"] = 13;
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


	$tdatamarcaciones_mensuales["reg_fecha"] = $fdata;
		$tdatamarcaciones_mensuales[".searchableFields"][] = "reg_fecha";
//	entradas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "entradas";
	$fdata["GoodName"] = "entradas";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_mensuales","entradas");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "entradas";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "STRING_AGG(CASE           WHEN reg_hora < '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora)";

	
	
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


	$tdatamarcaciones_mensuales["entradas"] = $fdata;
		$tdatamarcaciones_mensuales[".searchableFields"][] = "entradas";
//	salidas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "salidas";
	$fdata["GoodName"] = "salidas";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_mensuales","salidas");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "salidas";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "STRING_AGG(CASE           WHEN reg_hora >= '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora)";

	
	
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


	$tdatamarcaciones_mensuales["salidas"] = $fdata;
		$tdatamarcaciones_mensuales[".searchableFields"][] = "salidas";
//	reg_funcionario_buscar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "reg_funcionario_buscar";
	$fdata["GoodName"] = "reg_funcionario_buscar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_mensuales","reg_funcionario_buscar");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_funcionario_buscar";

	
	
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
	$edata["LookupTable"] = "personales_lista";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "full_details";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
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


	$tdatamarcaciones_mensuales["reg_funcionario_buscar"] = $fdata;
		$tdatamarcaciones_mensuales[".searchableFields"][] = "reg_funcionario_buscar";
//	reg_anho_buscar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "reg_anho_buscar";
	$fdata["GoodName"] = "reg_anho_buscar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_mensuales","reg_anho_buscar");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_anho_buscar";

	
	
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


	$tdatamarcaciones_mensuales["reg_anho_buscar"] = $fdata;
		$tdatamarcaciones_mensuales[".searchableFields"][] = "reg_anho_buscar";
//	reg_mes_buscar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "reg_mes_buscar";
	$fdata["GoodName"] = "reg_mes_buscar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("marcaciones_mensuales","reg_mes_buscar");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "reg_mes_buscar";

	
	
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
	$edata["LookupTable"] = "public.meses";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "mes_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "mes_letras";

	

	
	$edata["LookupOrderBy"] = "mes_cod";

	
	
	
	

	
	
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


	$tdatamarcaciones_mensuales["reg_mes_buscar"] = $fdata;
		$tdatamarcaciones_mensuales[".searchableFields"][] = "reg_mes_buscar";


$tables_data["marcaciones_mensuales"]=&$tdatamarcaciones_mensuales;
$field_labels["marcaciones_mensuales"] = &$fieldLabelsmarcaciones_mensuales;
$fieldToolTips["marcaciones_mensuales"] = &$fieldToolTipsmarcaciones_mensuales;
$placeHolders["marcaciones_mensuales"] = &$placeHoldersmarcaciones_mensuales;
$page_titles["marcaciones_mensuales"] = &$pageTitlesmarcaciones_mensuales;


changeTextControlsToDate( "marcaciones_mensuales" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["marcaciones_mensuales"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["marcaciones_mensuales"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_marcaciones_mensuales()
{
$proto0=array();
$proto0["m_strHead"] = "		SELECT";
$proto0["m_strFieldList"] = "reg_fecha,      STRING_AGG(CASE           WHEN reg_hora < '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora) AS entradas,      STRING_AGG(CASE           WHEN reg_hora >= '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora) AS salidas,      '' AS reg_funcionario_buscar,      '' AS reg_anho_buscar,      '' AS reg_mes_buscar";
$proto0["m_strFrom"] = "FROM registros_entrada_salida";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "ORDER BY reg_fecha desc";
	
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
	"m_strName" => "reg_fecha",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "marcaciones_mensuales"
));

$proto6["m_sql"] = "reg_fecha";
$proto6["m_srcTableName"] = "marcaciones_mensuales";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$proto9=array();
$proto9["m_functiontype"] = "SQLF_CUSTOM";
$proto9["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "CASE           WHEN reg_hora < '12:00:00' THEN reg_hora::text           ELSE NULL       END"
));

$proto9["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "', ' ORDER BY reg_hora"
));

$proto9["m_arguments"][]=$obj;
$proto9["m_strFunctionName"] = "STRING_AGG";
$obj = new SQLFunctionCall($proto9);

$proto8["m_sql"] = "STRING_AGG(CASE           WHEN reg_hora < '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora)";
$proto8["m_srcTableName"] = "marcaciones_mensuales";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "entradas";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$proto13=array();
$proto13["m_functiontype"] = "SQLF_CUSTOM";
$proto13["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "CASE           WHEN reg_hora >= '12:00:00' THEN reg_hora::text           ELSE NULL       END"
));

$proto13["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "', ' ORDER BY reg_hora"
));

$proto13["m_arguments"][]=$obj;
$proto13["m_strFunctionName"] = "STRING_AGG";
$obj = new SQLFunctionCall($proto13);

$proto12["m_sql"] = "STRING_AGG(CASE           WHEN reg_hora >= '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora)";
$proto12["m_srcTableName"] = "marcaciones_mensuales";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "salidas";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto16["m_sql"] = "''";
$proto16["m_srcTableName"] = "marcaciones_mensuales";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "reg_funcionario_buscar";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto18["m_sql"] = "''";
$proto18["m_srcTableName"] = "marcaciones_mensuales";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "reg_anho_buscar";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto20["m_sql"] = "''";
$proto20["m_srcTableName"] = "marcaciones_mensuales";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "reg_mes_buscar";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto22=array();
$proto22["m_link"] = "SQLL_MAIN";
			$proto23=array();
$proto23["m_strName"] = "public.registros_entrada_salida";
$proto23["m_srcTableName"] = "marcaciones_mensuales";
$proto23["m_columns"] = array();
$proto23["m_columns"][] = "reg_codigo";
$proto23["m_columns"][] = "reg_cod_personal";
$proto23["m_columns"][] = "reg_fecha";
$proto23["m_columns"][] = "reg_hora";
$proto23["m_columns"][] = "reg_tipo";
$proto23["m_columns"][] = "reg_reloj";
$proto23["m_columns"][] = "reg_anho";
$proto23["m_columns"][] = "reg_mes";
$proto23["m_columns"][] = "reg_fecha_sincronizacion";
$proto23["m_columns"][] = "timestamp";
$obj = new SQLTable($proto23);

$proto22["m_table"] = $obj;
$proto22["m_sql"] = "registros_entrada_salida";
$proto22["m_alias"] = "";
$proto22["m_srcTableName"] = "marcaciones_mensuales";
$proto24=array();
$proto24["m_sql"] = "";
$proto24["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto24["m_column"]=$obj;
$proto24["m_contained"] = array();
$proto24["m_strCase"] = "";
$proto24["m_havingmode"] = false;
$proto24["m_inBrackets"] = false;
$proto24["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto24);

$proto22["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto22);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
												$proto26=array();
						$obj = new SQLField(array(
	"m_strName" => "reg_fecha",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "marcaciones_mensuales"
));

$proto26["m_column"]=$obj;
$obj = new SQLGroupByItem($proto26);

$proto0["m_groupby"][]=$obj;
$proto0["m_orderby"] = array();
												$proto28=array();
						$obj = new SQLField(array(
	"m_strName" => "reg_fecha",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "marcaciones_mensuales"
));

$proto28["m_column"]=$obj;
$proto28["m_bAsc"] = 0;
$proto28["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto28);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="marcaciones_mensuales";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_marcaciones_mensuales = createSqlQuery_marcaciones_mensuales();


	
		;

						

$tdatamarcaciones_mensuales[".sqlquery"] = $queryData_marcaciones_mensuales;



include_once(getabspath("include/marcaciones_mensuales_events.php"));
$tdatamarcaciones_mensuales[".hasEvents"] = true;

?>