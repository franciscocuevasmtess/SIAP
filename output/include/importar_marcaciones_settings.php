<?php
$tdataimportar_marcaciones = array();
$tdataimportar_marcaciones[".searchableFields"] = array();
$tdataimportar_marcaciones[".ShortName"] = "importar_marcaciones";
$tdataimportar_marcaciones[".OwnerID"] = "";
$tdataimportar_marcaciones[".OriginalTable"] = "public.registros_entrada_salida";


$tdataimportar_marcaciones[".pagesByType"] = my_json_decode( "{\"import\":[\"import\"],\"list\":[\"list\"],\"search\":[\"search\"]}" );
$tdataimportar_marcaciones[".originalPagesByType"] = $tdataimportar_marcaciones[".pagesByType"];
$tdataimportar_marcaciones[".pages"] = types2pages( my_json_decode( "{\"import\":[\"import\"],\"list\":[\"list\"],\"search\":[\"search\"]}" ) );
$tdataimportar_marcaciones[".originalPages"] = $tdataimportar_marcaciones[".pages"];
$tdataimportar_marcaciones[".defaultPages"] = my_json_decode( "{\"import\":\"import\",\"list\":\"list\",\"search\":\"search\"}" );
$tdataimportar_marcaciones[".originalDefaultPages"] = $tdataimportar_marcaciones[".defaultPages"];

//	field labels
$fieldLabelsimportar_marcaciones = array();
$fieldToolTipsimportar_marcaciones = array();
$pageTitlesimportar_marcaciones = array();
$placeHoldersimportar_marcaciones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsimportar_marcaciones["Spanish"] = array();
	$fieldToolTipsimportar_marcaciones["Spanish"] = array();
	$placeHoldersimportar_marcaciones["Spanish"] = array();
	$pageTitlesimportar_marcaciones["Spanish"] = array();
	$fieldLabelsimportar_marcaciones["Spanish"]["reg_codigo"] = "Reg Codigo";
	$fieldToolTipsimportar_marcaciones["Spanish"]["reg_codigo"] = "";
	$placeHoldersimportar_marcaciones["Spanish"]["reg_codigo"] = "";
	$fieldLabelsimportar_marcaciones["Spanish"]["reg_cod_personal"] = "Código de funcionario";
	$fieldToolTipsimportar_marcaciones["Spanish"]["reg_cod_personal"] = "";
	$placeHoldersimportar_marcaciones["Spanish"]["reg_cod_personal"] = "";
	$fieldLabelsimportar_marcaciones["Spanish"]["reg_fecha"] = "Fecha";
	$fieldToolTipsimportar_marcaciones["Spanish"]["reg_fecha"] = "";
	$placeHoldersimportar_marcaciones["Spanish"]["reg_fecha"] = "";
	$fieldLabelsimportar_marcaciones["Spanish"]["reg_hora"] = "Hora";
	$fieldToolTipsimportar_marcaciones["Spanish"]["reg_hora"] = "";
	$placeHoldersimportar_marcaciones["Spanish"]["reg_hora"] = "";
	$fieldLabelsimportar_marcaciones["Spanish"]["reg_tipo"] = "Tipo";
	$fieldToolTipsimportar_marcaciones["Spanish"]["reg_tipo"] = "";
	$placeHoldersimportar_marcaciones["Spanish"]["reg_tipo"] = "";
	$fieldLabelsimportar_marcaciones["Spanish"]["reg_reloj"] = "Reloj";
	$fieldToolTipsimportar_marcaciones["Spanish"]["reg_reloj"] = "";
	$placeHoldersimportar_marcaciones["Spanish"]["reg_reloj"] = "";
	$fieldLabelsimportar_marcaciones["Spanish"]["reg_anho"] = "Año";
	$fieldToolTipsimportar_marcaciones["Spanish"]["reg_anho"] = "";
	$placeHoldersimportar_marcaciones["Spanish"]["reg_anho"] = "";
	$fieldLabelsimportar_marcaciones["Spanish"]["reg_mes"] = "Mes";
	$fieldToolTipsimportar_marcaciones["Spanish"]["reg_mes"] = "";
	$placeHoldersimportar_marcaciones["Spanish"]["reg_mes"] = "";
	$fieldLabelsimportar_marcaciones["Spanish"]["reg_fecha_sincronizacion"] = "Reg Fecha Sincronizacion";
	$fieldToolTipsimportar_marcaciones["Spanish"]["reg_fecha_sincronizacion"] = "";
	$placeHoldersimportar_marcaciones["Spanish"]["reg_fecha_sincronizacion"] = "";
	$pageTitlesimportar_marcaciones["Spanish"]["search"] = "Importar Marcaciones, Seleccione un Reloj";
	if (count($fieldToolTipsimportar_marcaciones["Spanish"]))
		$tdataimportar_marcaciones[".isUseToolTips"] = true;
}


	$tdataimportar_marcaciones[".NCSearch"] = true;



$tdataimportar_marcaciones[".shortTableName"] = "importar_marcaciones";
$tdataimportar_marcaciones[".nSecOptions"] = 0;

$tdataimportar_marcaciones[".mainTableOwnerID"] = "";
$tdataimportar_marcaciones[".entityType"] = 1;
$tdataimportar_marcaciones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataimportar_marcaciones[".strOriginalTableName"] = "public.registros_entrada_salida";

	



$tdataimportar_marcaciones[".showAddInPopup"] = false;

$tdataimportar_marcaciones[".showEditInPopup"] = false;

$tdataimportar_marcaciones[".showViewInPopup"] = false;

$tdataimportar_marcaciones[".listAjax"] = false;
//	temporary
//$tdataimportar_marcaciones[".listAjax"] = false;

	$tdataimportar_marcaciones[".audit"] = true;

	$tdataimportar_marcaciones[".locking"] = false;


$pages = $tdataimportar_marcaciones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataimportar_marcaciones[".edit"] = true;
	$tdataimportar_marcaciones[".afterEditAction"] = 1;
	$tdataimportar_marcaciones[".closePopupAfterEdit"] = 1;
	$tdataimportar_marcaciones[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataimportar_marcaciones[".add"] = true;
$tdataimportar_marcaciones[".afterAddAction"] = 1;
$tdataimportar_marcaciones[".closePopupAfterAdd"] = 1;
$tdataimportar_marcaciones[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataimportar_marcaciones[".list"] = true;
}



$tdataimportar_marcaciones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataimportar_marcaciones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataimportar_marcaciones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataimportar_marcaciones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataimportar_marcaciones[".printFriendly"] = true;
}



$tdataimportar_marcaciones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataimportar_marcaciones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataimportar_marcaciones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataimportar_marcaciones[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdataimportar_marcaciones[".ajaxCodeSnippetAdded"] = false;

$tdataimportar_marcaciones[".buttonsAdded"] = false;

$tdataimportar_marcaciones[".addPageEvents"] = true;

// use timepicker for search panel
$tdataimportar_marcaciones[".isUseTimeForSearch"] = false;


$tdataimportar_marcaciones[".badgeColor"] = "E07878";


$tdataimportar_marcaciones[".allSearchFields"] = array();
$tdataimportar_marcaciones[".filterFields"] = array();
$tdataimportar_marcaciones[".requiredSearchFields"] = array();

$tdataimportar_marcaciones[".googleLikeFields"] = array();
$tdataimportar_marcaciones[".googleLikeFields"][] = "reg_codigo";
$tdataimportar_marcaciones[".googleLikeFields"][] = "reg_cod_personal";
$tdataimportar_marcaciones[".googleLikeFields"][] = "reg_fecha";
$tdataimportar_marcaciones[".googleLikeFields"][] = "reg_hora";
$tdataimportar_marcaciones[".googleLikeFields"][] = "reg_tipo";
$tdataimportar_marcaciones[".googleLikeFields"][] = "reg_reloj";
$tdataimportar_marcaciones[".googleLikeFields"][] = "reg_anho";
$tdataimportar_marcaciones[".googleLikeFields"][] = "reg_mes";
$tdataimportar_marcaciones[".googleLikeFields"][] = "reg_fecha_sincronizacion";



$tdataimportar_marcaciones[".tableType"] = "list";

$tdataimportar_marcaciones[".printerPageOrientation"] = 0;
$tdataimportar_marcaciones[".nPrinterPageScale"] = 100;

$tdataimportar_marcaciones[".nPrinterSplitRecords"] = 40;

$tdataimportar_marcaciones[".geocodingEnabled"] = false;










$tdataimportar_marcaciones[".pageSize"] = 20;

$tdataimportar_marcaciones[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataimportar_marcaciones[".strOrderBy"] = $tstrOrderBy;

$tdataimportar_marcaciones[".orderindexes"] = array();


$tdataimportar_marcaciones[".sqlHead"] = "SELECT reg_codigo,  	reg_cod_personal,  	reg_fecha,  	reg_hora,  	reg_tipo,  	reg_reloj,  	reg_anho,  	reg_mes,  	reg_fecha_sincronizacion";
$tdataimportar_marcaciones[".sqlFrom"] = "FROM registros_entrada_salida";
$tdataimportar_marcaciones[".sqlWhereExpr"] = "";
$tdataimportar_marcaciones[".sqlTail"] = "";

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
$tdataimportar_marcaciones[".arrGridTabs"] = $arrGridTabs;









//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataimportar_marcaciones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataimportar_marcaciones[".arrGroupsPerPage"] = $arrGPP;

$tdataimportar_marcaciones[".highlightSearchResults"] = true;

$tableKeysimportar_marcaciones = array();
$tableKeysimportar_marcaciones[] = "reg_codigo";
$tdataimportar_marcaciones[".Keys"] = $tableKeysimportar_marcaciones;


$tdataimportar_marcaciones[".hideMobileList"] = array();




//	reg_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "reg_codigo";
	$fdata["GoodName"] = "reg_codigo";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("importar_marcaciones","reg_codigo");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "reg_codigo";

		$fdata["sourceSingle"] = "reg_codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "reg_codigo";

	
	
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


	$tdataimportar_marcaciones["reg_codigo"] = $fdata;
		$tdataimportar_marcaciones[".searchableFields"][] = "reg_codigo";
//	reg_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "reg_cod_personal";
	$fdata["GoodName"] = "reg_cod_personal";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("importar_marcaciones","reg_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "reg_cod_personal";

		$fdata["sourceSingle"] = "reg_cod_personal";

	
		$fdata["isSQLExpression"] = true;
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


	$tdataimportar_marcaciones["reg_cod_personal"] = $fdata;
		$tdataimportar_marcaciones[".searchableFields"][] = "reg_cod_personal";
//	reg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "reg_fecha";
	$fdata["GoodName"] = "reg_fecha";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("importar_marcaciones","reg_fecha");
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


	$tdataimportar_marcaciones["reg_fecha"] = $fdata;
		$tdataimportar_marcaciones[".searchableFields"][] = "reg_fecha";
//	reg_hora
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "reg_hora";
	$fdata["GoodName"] = "reg_hora";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("importar_marcaciones","reg_hora");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "reg_hora";

		$fdata["sourceSingle"] = "reg_hora";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "reg_hora";

	
	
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


	$tdataimportar_marcaciones["reg_hora"] = $fdata;
		$tdataimportar_marcaciones[".searchableFields"][] = "reg_hora";
//	reg_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "reg_tipo";
	$fdata["GoodName"] = "reg_tipo";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("importar_marcaciones","reg_tipo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "reg_tipo";

		$fdata["sourceSingle"] = "reg_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "reg_tipo";

	
	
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
			$edata["EditParams"].= " maxlength=1";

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


	$tdataimportar_marcaciones["reg_tipo"] = $fdata;
		$tdataimportar_marcaciones[".searchableFields"][] = "reg_tipo";
//	reg_reloj
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "reg_reloj";
	$fdata["GoodName"] = "reg_reloj";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("importar_marcaciones","reg_reloj");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "reg_reloj";

		$fdata["sourceSingle"] = "reg_reloj";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "reg_reloj";

	
	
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
	$edata["LookupTable"] = "public.relojes";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "rel_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "rel_descripcion";

	

	
	$edata["LookupOrderBy"] = "rel_cod";

	
	
	
	

	
	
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


	$tdataimportar_marcaciones["reg_reloj"] = $fdata;
		$tdataimportar_marcaciones[".searchableFields"][] = "reg_reloj";
//	reg_anho
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "reg_anho";
	$fdata["GoodName"] = "reg_anho";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("importar_marcaciones","reg_anho");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "reg_anho";

		$fdata["sourceSingle"] = "reg_anho";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "reg_anho";

	
	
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


	$tdataimportar_marcaciones["reg_anho"] = $fdata;
		$tdataimportar_marcaciones[".searchableFields"][] = "reg_anho";
//	reg_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "reg_mes";
	$fdata["GoodName"] = "reg_mes";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("importar_marcaciones","reg_mes");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "reg_mes";

		$fdata["sourceSingle"] = "reg_mes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "reg_mes";

	
	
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


	$tdataimportar_marcaciones["reg_mes"] = $fdata;
		$tdataimportar_marcaciones[".searchableFields"][] = "reg_mes";
//	reg_fecha_sincronizacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "reg_fecha_sincronizacion";
	$fdata["GoodName"] = "reg_fecha_sincronizacion";
	$fdata["ownerTable"] = "public.registros_entrada_salida";
	$fdata["Label"] = GetFieldLabel("importar_marcaciones","reg_fecha_sincronizacion");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "reg_fecha_sincronizacion";

		$fdata["sourceSingle"] = "reg_fecha_sincronizacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "reg_fecha_sincronizacion";

	
	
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


	$tdataimportar_marcaciones["reg_fecha_sincronizacion"] = $fdata;
		$tdataimportar_marcaciones[".searchableFields"][] = "reg_fecha_sincronizacion";


$tables_data["importar_marcaciones"]=&$tdataimportar_marcaciones;
$field_labels["importar_marcaciones"] = &$fieldLabelsimportar_marcaciones;
$fieldToolTips["importar_marcaciones"] = &$fieldToolTipsimportar_marcaciones;
$placeHolders["importar_marcaciones"] = &$placeHoldersimportar_marcaciones;
$page_titles["importar_marcaciones"] = &$pageTitlesimportar_marcaciones;


changeTextControlsToDate( "importar_marcaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["importar_marcaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["importar_marcaciones"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["importar_marcaciones"][0] = $masterParams;
				$masterTablesData["importar_marcaciones"][0]["masterKeys"] = array();
	$masterTablesData["importar_marcaciones"][0]["masterKeys"][]="per_cod";
				$masterTablesData["importar_marcaciones"][0]["detailKeys"] = array();
	$masterTablesData["importar_marcaciones"][0]["detailKeys"][]="reg_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_importar_marcaciones()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "reg_codigo,  	reg_cod_personal,  	reg_fecha,  	reg_hora,  	reg_tipo,  	reg_reloj,  	reg_anho,  	reg_mes,  	reg_fecha_sincronizacion";
$proto0["m_strFrom"] = "FROM registros_entrada_salida";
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
	"m_strName" => "reg_codigo",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "importar_marcaciones"
));

$proto6["m_sql"] = "reg_codigo";
$proto6["m_srcTableName"] = "importar_marcaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "reg_cod_personal",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "importar_marcaciones"
));

$proto8["m_sql"] = "reg_cod_personal";
$proto8["m_srcTableName"] = "importar_marcaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "reg_fecha",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "importar_marcaciones"
));

$proto10["m_sql"] = "reg_fecha";
$proto10["m_srcTableName"] = "importar_marcaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "reg_hora",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "importar_marcaciones"
));

$proto12["m_sql"] = "reg_hora";
$proto12["m_srcTableName"] = "importar_marcaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "reg_tipo",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "importar_marcaciones"
));

$proto14["m_sql"] = "reg_tipo";
$proto14["m_srcTableName"] = "importar_marcaciones";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "reg_reloj",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "importar_marcaciones"
));

$proto16["m_sql"] = "reg_reloj";
$proto16["m_srcTableName"] = "importar_marcaciones";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "reg_anho",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "importar_marcaciones"
));

$proto18["m_sql"] = "reg_anho";
$proto18["m_srcTableName"] = "importar_marcaciones";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "reg_mes",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "importar_marcaciones"
));

$proto20["m_sql"] = "reg_mes";
$proto20["m_srcTableName"] = "importar_marcaciones";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "reg_fecha_sincronizacion",
	"m_strTable" => "public.registros_entrada_salida",
	"m_srcTableName" => "importar_marcaciones"
));

$proto22["m_sql"] = "reg_fecha_sincronizacion";
$proto22["m_srcTableName"] = "importar_marcaciones";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto24=array();
$proto24["m_link"] = "SQLL_MAIN";
			$proto25=array();
$proto25["m_strName"] = "public.registros_entrada_salida";
$proto25["m_srcTableName"] = "importar_marcaciones";
$proto25["m_columns"] = array();
$proto25["m_columns"][] = "reg_codigo";
$proto25["m_columns"][] = "reg_cod_personal";
$proto25["m_columns"][] = "reg_fecha";
$proto25["m_columns"][] = "reg_hora";
$proto25["m_columns"][] = "reg_tipo";
$proto25["m_columns"][] = "reg_reloj";
$proto25["m_columns"][] = "reg_anho";
$proto25["m_columns"][] = "reg_mes";
$proto25["m_columns"][] = "reg_fecha_sincronizacion";
$proto25["m_columns"][] = "timestamp";
$obj = new SQLTable($proto25);

$proto24["m_table"] = $obj;
$proto24["m_sql"] = "registros_entrada_salida";
$proto24["m_alias"] = "";
$proto24["m_srcTableName"] = "importar_marcaciones";
$proto26=array();
$proto26["m_sql"] = "";
$proto26["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto26["m_column"]=$obj;
$proto26["m_contained"] = array();
$proto26["m_strCase"] = "";
$proto26["m_havingmode"] = false;
$proto26["m_inBrackets"] = false;
$proto26["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto26);

$proto24["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto24);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="importar_marcaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_importar_marcaciones = createSqlQuery_importar_marcaciones();


	
		;

									

$tdataimportar_marcaciones[".sqlquery"] = $queryData_importar_marcaciones;



include_once(getabspath("include/importar_marcaciones_events.php"));
$tdataimportar_marcaciones[".hasEvents"] = true;

?>