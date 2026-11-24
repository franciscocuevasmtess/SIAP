<?php
$tdataregistro_entrada_salida_usuarios = array();
$tdataregistro_entrada_salida_usuarios[".searchableFields"] = array();
$tdataregistro_entrada_salida_usuarios[".ShortName"] = "registro_entrada_salida_usuarios";
$tdataregistro_entrada_salida_usuarios[".OwnerID"] = "";
$tdataregistro_entrada_salida_usuarios[".OriginalTable"] = "public.registro_entrada_salida_usuarios";


$tdataregistro_entrada_salida_usuarios[".pagesByType"] = my_json_decode( "{\"import\":[\"import\"],\"list\":[\"list\"],\"search\":[\"search\"]}" );
$tdataregistro_entrada_salida_usuarios[".originalPagesByType"] = $tdataregistro_entrada_salida_usuarios[".pagesByType"];
$tdataregistro_entrada_salida_usuarios[".pages"] = types2pages( my_json_decode( "{\"import\":[\"import\"],\"list\":[\"list\"],\"search\":[\"search\"]}" ) );
$tdataregistro_entrada_salida_usuarios[".originalPages"] = $tdataregistro_entrada_salida_usuarios[".pages"];
$tdataregistro_entrada_salida_usuarios[".defaultPages"] = my_json_decode( "{\"import\":\"import\",\"list\":\"list\",\"search\":\"search\"}" );
$tdataregistro_entrada_salida_usuarios[".originalDefaultPages"] = $tdataregistro_entrada_salida_usuarios[".defaultPages"];

//	field labels
$fieldLabelsregistro_entrada_salida_usuarios = array();
$fieldToolTipsregistro_entrada_salida_usuarios = array();
$pageTitlesregistro_entrada_salida_usuarios = array();
$placeHoldersregistro_entrada_salida_usuarios = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsregistro_entrada_salida_usuarios["Spanish"] = array();
	$fieldToolTipsregistro_entrada_salida_usuarios["Spanish"] = array();
	$placeHoldersregistro_entrada_salida_usuarios["Spanish"] = array();
	$pageTitlesregistro_entrada_salida_usuarios["Spanish"] = array();
	$fieldLabelsregistro_entrada_salida_usuarios["Spanish"]["reg_fecha"] = "Fecha";
	$fieldToolTipsregistro_entrada_salida_usuarios["Spanish"]["reg_fecha"] = "";
	$placeHoldersregistro_entrada_salida_usuarios["Spanish"]["reg_fecha"] = "";
	$fieldLabelsregistro_entrada_salida_usuarios["Spanish"]["entradas"] = "Entradas";
	$fieldToolTipsregistro_entrada_salida_usuarios["Spanish"]["entradas"] = "";
	$placeHoldersregistro_entrada_salida_usuarios["Spanish"]["entradas"] = "";
	$fieldLabelsregistro_entrada_salida_usuarios["Spanish"]["salidas"] = "Salidas";
	$fieldToolTipsregistro_entrada_salida_usuarios["Spanish"]["salidas"] = "";
	$placeHoldersregistro_entrada_salida_usuarios["Spanish"]["salidas"] = "";
	$fieldLabelsregistro_entrada_salida_usuarios["Spanish"]["reg_funcionario_buscar"] = "Reg Funcionario Buscar";
	$fieldToolTipsregistro_entrada_salida_usuarios["Spanish"]["reg_funcionario_buscar"] = "";
	$placeHoldersregistro_entrada_salida_usuarios["Spanish"]["reg_funcionario_buscar"] = "";
	$fieldLabelsregistro_entrada_salida_usuarios["Spanish"]["reg_anho_buscar"] = "Reg Anho Buscar";
	$fieldToolTipsregistro_entrada_salida_usuarios["Spanish"]["reg_anho_buscar"] = "";
	$placeHoldersregistro_entrada_salida_usuarios["Spanish"]["reg_anho_buscar"] = "";
	$fieldLabelsregistro_entrada_salida_usuarios["Spanish"]["reg_mes_buscar"] = "Reg Mes Buscar";
	$fieldToolTipsregistro_entrada_salida_usuarios["Spanish"]["reg_mes_buscar"] = "";
	$placeHoldersregistro_entrada_salida_usuarios["Spanish"]["reg_mes_buscar"] = "";
	if (count($fieldToolTipsregistro_entrada_salida_usuarios["Spanish"]))
		$tdataregistro_entrada_salida_usuarios[".isUseToolTips"] = true;
}


	$tdataregistro_entrada_salida_usuarios[".NCSearch"] = true;



$tdataregistro_entrada_salida_usuarios[".shortTableName"] = "registro_entrada_salida_usuarios";
$tdataregistro_entrada_salida_usuarios[".nSecOptions"] = 0;

$tdataregistro_entrada_salida_usuarios[".mainTableOwnerID"] = "";
$tdataregistro_entrada_salida_usuarios[".entityType"] = 0;
$tdataregistro_entrada_salida_usuarios[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataregistro_entrada_salida_usuarios[".strOriginalTableName"] = "public.registro_entrada_salida_usuarios";

	



$tdataregistro_entrada_salida_usuarios[".showAddInPopup"] = false;

$tdataregistro_entrada_salida_usuarios[".showEditInPopup"] = false;

$tdataregistro_entrada_salida_usuarios[".showViewInPopup"] = false;

$tdataregistro_entrada_salida_usuarios[".listAjax"] = false;
//	temporary
//$tdataregistro_entrada_salida_usuarios[".listAjax"] = false;

	$tdataregistro_entrada_salida_usuarios[".audit"] = true;

	$tdataregistro_entrada_salida_usuarios[".locking"] = false;


$pages = $tdataregistro_entrada_salida_usuarios[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataregistro_entrada_salida_usuarios[".edit"] = true;
	$tdataregistro_entrada_salida_usuarios[".afterEditAction"] = 1;
	$tdataregistro_entrada_salida_usuarios[".closePopupAfterEdit"] = 1;
	$tdataregistro_entrada_salida_usuarios[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataregistro_entrada_salida_usuarios[".add"] = true;
$tdataregistro_entrada_salida_usuarios[".afterAddAction"] = 1;
$tdataregistro_entrada_salida_usuarios[".closePopupAfterAdd"] = 1;
$tdataregistro_entrada_salida_usuarios[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataregistro_entrada_salida_usuarios[".list"] = true;
}



$tdataregistro_entrada_salida_usuarios[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataregistro_entrada_salida_usuarios[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataregistro_entrada_salida_usuarios[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataregistro_entrada_salida_usuarios[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataregistro_entrada_salida_usuarios[".printFriendly"] = true;
}



$tdataregistro_entrada_salida_usuarios[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataregistro_entrada_salida_usuarios[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataregistro_entrada_salida_usuarios[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataregistro_entrada_salida_usuarios[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataregistro_entrada_salida_usuarios[".ajaxCodeSnippetAdded"] = false;

$tdataregistro_entrada_salida_usuarios[".buttonsAdded"] = false;

$tdataregistro_entrada_salida_usuarios[".addPageEvents"] = false;

// use timepicker for search panel
$tdataregistro_entrada_salida_usuarios[".isUseTimeForSearch"] = false;


$tdataregistro_entrada_salida_usuarios[".badgeColor"] = "00C2C5";


$tdataregistro_entrada_salida_usuarios[".allSearchFields"] = array();
$tdataregistro_entrada_salida_usuarios[".filterFields"] = array();
$tdataregistro_entrada_salida_usuarios[".requiredSearchFields"] = array();

$tdataregistro_entrada_salida_usuarios[".googleLikeFields"] = array();
$tdataregistro_entrada_salida_usuarios[".googleLikeFields"][] = "reg_fecha";
$tdataregistro_entrada_salida_usuarios[".googleLikeFields"][] = "entradas";
$tdataregistro_entrada_salida_usuarios[".googleLikeFields"][] = "salidas";
$tdataregistro_entrada_salida_usuarios[".googleLikeFields"][] = "reg_funcionario_buscar";
$tdataregistro_entrada_salida_usuarios[".googleLikeFields"][] = "reg_anho_buscar";
$tdataregistro_entrada_salida_usuarios[".googleLikeFields"][] = "reg_mes_buscar";



$tdataregistro_entrada_salida_usuarios[".tableType"] = "list";

$tdataregistro_entrada_salida_usuarios[".printerPageOrientation"] = 0;
$tdataregistro_entrada_salida_usuarios[".nPrinterPageScale"] = 100;

$tdataregistro_entrada_salida_usuarios[".nPrinterSplitRecords"] = 40;

$tdataregistro_entrada_salida_usuarios[".geocodingEnabled"] = false;










$tdataregistro_entrada_salida_usuarios[".pageSize"] = 20;

$tdataregistro_entrada_salida_usuarios[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY reg_fecha desc";
$tdataregistro_entrada_salida_usuarios[".strOrderBy"] = $tstrOrderBy;

$tdataregistro_entrada_salida_usuarios[".orderindexes"] = array();
			$tdataregistro_entrada_salida_usuarios[".orderindexes"][] = array(1, (0 ? "ASC" : "DESC"), "reg_fecha");


$tdataregistro_entrada_salida_usuarios[".sqlHead"] = "SELECT reg_fecha,      STRING_AGG(CASE           WHEN reg_hora < '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora) AS entradas,      STRING_AGG(CASE           WHEN reg_hora >= '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora) AS salidas,      '' AS reg_funcionario_buscar,      '' AS reg_anho_buscar,      '' AS reg_mes_buscar";
$tdataregistro_entrada_salida_usuarios[".sqlFrom"] = "FROM registro_entrada_salida_usuarios";
$tdataregistro_entrada_salida_usuarios[".sqlWhereExpr"] = "";
$tdataregistro_entrada_salida_usuarios[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataregistro_entrada_salida_usuarios[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataregistro_entrada_salida_usuarios[".arrGroupsPerPage"] = $arrGPP;

$tdataregistro_entrada_salida_usuarios[".highlightSearchResults"] = true;

$tableKeysregistro_entrada_salida_usuarios = array();
$tdataregistro_entrada_salida_usuarios[".Keys"] = $tableKeysregistro_entrada_salida_usuarios;


$tdataregistro_entrada_salida_usuarios[".hideMobileList"] = array();




//	reg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "reg_fecha";
	$fdata["GoodName"] = "reg_fecha";
	$fdata["ownerTable"] = "public.registro_entrada_salida_usuarios";
	$fdata["Label"] = GetFieldLabel("public_registro_entrada_salida_usuarios","reg_fecha");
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


	$tdataregistro_entrada_salida_usuarios["reg_fecha"] = $fdata;
		$tdataregistro_entrada_salida_usuarios[".searchableFields"][] = "reg_fecha";
//	entradas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "entradas";
	$fdata["GoodName"] = "entradas";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_registro_entrada_salida_usuarios","entradas");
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


	$tdataregistro_entrada_salida_usuarios["entradas"] = $fdata;
		$tdataregistro_entrada_salida_usuarios[".searchableFields"][] = "entradas";
//	salidas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "salidas";
	$fdata["GoodName"] = "salidas";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_registro_entrada_salida_usuarios","salidas");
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


	$tdataregistro_entrada_salida_usuarios["salidas"] = $fdata;
		$tdataregistro_entrada_salida_usuarios[".searchableFields"][] = "salidas";
//	reg_funcionario_buscar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "reg_funcionario_buscar";
	$fdata["GoodName"] = "reg_funcionario_buscar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_registro_entrada_salida_usuarios","reg_funcionario_buscar");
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


	$tdataregistro_entrada_salida_usuarios["reg_funcionario_buscar"] = $fdata;
		$tdataregistro_entrada_salida_usuarios[".searchableFields"][] = "reg_funcionario_buscar";
//	reg_anho_buscar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "reg_anho_buscar";
	$fdata["GoodName"] = "reg_anho_buscar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_registro_entrada_salida_usuarios","reg_anho_buscar");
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


	$tdataregistro_entrada_salida_usuarios["reg_anho_buscar"] = $fdata;
		$tdataregistro_entrada_salida_usuarios[".searchableFields"][] = "reg_anho_buscar";
//	reg_mes_buscar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "reg_mes_buscar";
	$fdata["GoodName"] = "reg_mes_buscar";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_registro_entrada_salida_usuarios","reg_mes_buscar");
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


	$tdataregistro_entrada_salida_usuarios["reg_mes_buscar"] = $fdata;
		$tdataregistro_entrada_salida_usuarios[".searchableFields"][] = "reg_mes_buscar";


$tables_data["public.registro_entrada_salida_usuarios"]=&$tdataregistro_entrada_salida_usuarios;
$field_labels["public_registro_entrada_salida_usuarios"] = &$fieldLabelsregistro_entrada_salida_usuarios;
$fieldToolTips["public_registro_entrada_salida_usuarios"] = &$fieldToolTipsregistro_entrada_salida_usuarios;
$placeHolders["public_registro_entrada_salida_usuarios"] = &$placeHoldersregistro_entrada_salida_usuarios;
$page_titles["public_registro_entrada_salida_usuarios"] = &$pageTitlesregistro_entrada_salida_usuarios;


changeTextControlsToDate( "public.registro_entrada_salida_usuarios" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.registro_entrada_salida_usuarios"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.registro_entrada_salida_usuarios"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_registro_entrada_salida_usuarios()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "reg_fecha,      STRING_AGG(CASE           WHEN reg_hora < '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora) AS entradas,      STRING_AGG(CASE           WHEN reg_hora >= '12:00:00' THEN reg_hora::text           ELSE NULL       END, ', ' ORDER BY reg_hora) AS salidas,      '' AS reg_funcionario_buscar,      '' AS reg_anho_buscar,      '' AS reg_mes_buscar";
$proto0["m_strFrom"] = "FROM registro_entrada_salida_usuarios";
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
	"m_strTable" => "public.registro_entrada_salida_usuarios",
	"m_srcTableName" => "public.registro_entrada_salida_usuarios"
));

$proto6["m_sql"] = "reg_fecha";
$proto6["m_srcTableName"] = "public.registro_entrada_salida_usuarios";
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
$proto8["m_srcTableName"] = "public.registro_entrada_salida_usuarios";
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
$proto12["m_srcTableName"] = "public.registro_entrada_salida_usuarios";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "salidas";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto16["m_sql"] = "''";
$proto16["m_srcTableName"] = "public.registro_entrada_salida_usuarios";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "reg_funcionario_buscar";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto18["m_sql"] = "''";
$proto18["m_srcTableName"] = "public.registro_entrada_salida_usuarios";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "reg_anho_buscar";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "''"
));

$proto20["m_sql"] = "''";
$proto20["m_srcTableName"] = "public.registro_entrada_salida_usuarios";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "reg_mes_buscar";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto22=array();
$proto22["m_link"] = "SQLL_MAIN";
			$proto23=array();
$proto23["m_strName"] = "public.registro_entrada_salida_usuarios";
$proto23["m_srcTableName"] = "public.registro_entrada_salida_usuarios";
$proto23["m_columns"] = array();
$proto23["m_columns"][] = "reg_codigo";
$proto23["m_columns"][] = "reg_cod_personal";
$proto23["m_columns"][] = "reg_fecha";
$proto23["m_columns"][] = "reg_hora";
$proto23["m_columns"][] = "reg_tipo";
$proto23["m_columns"][] = "reg_cod_persona";
$proto23["m_columns"][] = "reg_reloj";
$proto23["m_columns"][] = "reg_mes";
$proto23["m_columns"][] = "reg_anho";
$obj = new SQLTable($proto23);

$proto22["m_table"] = $obj;
$proto22["m_sql"] = "registro_entrada_salida_usuarios";
$proto22["m_alias"] = "";
$proto22["m_srcTableName"] = "public.registro_entrada_salida_usuarios";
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
	"m_strTable" => "public.registro_entrada_salida_usuarios",
	"m_srcTableName" => "public.registro_entrada_salida_usuarios"
));

$proto26["m_column"]=$obj;
$obj = new SQLGroupByItem($proto26);

$proto0["m_groupby"][]=$obj;
$proto0["m_orderby"] = array();
												$proto28=array();
						$obj = new SQLField(array(
	"m_strName" => "reg_fecha",
	"m_strTable" => "public.registro_entrada_salida_usuarios",
	"m_srcTableName" => "public.registro_entrada_salida_usuarios"
));

$proto28["m_column"]=$obj;
$proto28["m_bAsc"] = 0;
$proto28["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto28);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="public.registro_entrada_salida_usuarios";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_registro_entrada_salida_usuarios = createSqlQuery_registro_entrada_salida_usuarios();


	
		;

						

$tdataregistro_entrada_salida_usuarios[".sqlquery"] = $queryData_registro_entrada_salida_usuarios;



$tdataregistro_entrada_salida_usuarios[".hasEvents"] = false;

?>