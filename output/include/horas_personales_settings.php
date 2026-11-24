<?php
$tdatahoras_personales = array();
$tdatahoras_personales[".searchableFields"] = array();
$tdatahoras_personales[".ShortName"] = "horas_personales";
$tdatahoras_personales[".OwnerID"] = "";
$tdatahoras_personales[".OriginalTable"] = "public.horas_personales";


$tdatahoras_personales[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" );
$tdatahoras_personales[".originalPagesByType"] = $tdatahoras_personales[".pagesByType"];
$tdatahoras_personales[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"]}" ) );
$tdatahoras_personales[".originalPages"] = $tdatahoras_personales[".pages"];
$tdatahoras_personales[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\"}" );
$tdatahoras_personales[".originalDefaultPages"] = $tdatahoras_personales[".defaultPages"];

//	field labels
$fieldLabelshoras_personales = array();
$fieldToolTipshoras_personales = array();
$pageTitleshoras_personales = array();
$placeHoldershoras_personales = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelshoras_personales["Spanish"] = array();
	$fieldToolTipshoras_personales["Spanish"] = array();
	$placeHoldershoras_personales["Spanish"] = array();
	$pageTitleshoras_personales["Spanish"] = array();
	$fieldLabelshoras_personales["Spanish"]["hor_cod"] = "Hor Cod";
	$fieldToolTipshoras_personales["Spanish"]["hor_cod"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_cod"] = "";
	$fieldLabelshoras_personales["Spanish"]["hor_cod_personal"] = "Hor Cod Personal";
	$fieldToolTipshoras_personales["Spanish"]["hor_cod_personal"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_cod_personal"] = "";
	$fieldLabelshoras_personales["Spanish"]["hor_mes"] = "Mes";
	$fieldToolTipshoras_personales["Spanish"]["hor_mes"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_mes"] = "";
	$fieldLabelshoras_personales["Spanish"]["hor_anho"] = "Año";
	$fieldToolTipshoras_personales["Spanish"]["hor_anho"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_anho"] = "";
	$fieldLabelshoras_personales["Spanish"]["hor_extras"] = "Horas Extras";
	$fieldToolTipshoras_personales["Spanish"]["hor_extras"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_extras"] = "";
	$fieldLabelshoras_personales["Spanish"]["hor_adicional"] = "Horas Adicionales";
	$fieldToolTipshoras_personales["Spanish"]["hor_adicional"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_adicional"] = "";
	$fieldLabelshoras_personales["Spanish"]["hor_adicional_100"] = "Horas Adicionales 100%";
	$fieldToolTipshoras_personales["Spanish"]["hor_adicional_100"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_adicional_100"] = "";
	$fieldLabelshoras_personales["Spanish"]["hor_fecha"] = "Fecha de Actualización";
	$fieldToolTipshoras_personales["Spanish"]["hor_fecha"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_fecha"] = "";
	$fieldLabelshoras_personales["Spanish"]["hor_nombre_apellido"] = "Hor Nombre Apellido";
	$fieldToolTipshoras_personales["Spanish"]["hor_nombre_apellido"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_nombre_apellido"] = "";
	$fieldLabelshoras_personales["Spanish"]["hor_cedula"] = "Cedula";
	$fieldToolTipshoras_personales["Spanish"]["hor_cedula"] = "";
	$placeHoldershoras_personales["Spanish"]["hor_cedula"] = "";
	if (count($fieldToolTipshoras_personales["Spanish"]))
		$tdatahoras_personales[".isUseToolTips"] = true;
}


	$tdatahoras_personales[".NCSearch"] = true;



$tdatahoras_personales[".shortTableName"] = "horas_personales";
$tdatahoras_personales[".nSecOptions"] = 0;

$tdatahoras_personales[".mainTableOwnerID"] = "";
$tdatahoras_personales[".entityType"] = 0;
$tdatahoras_personales[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatahoras_personales[".strOriginalTableName"] = "public.horas_personales";

	



$tdatahoras_personales[".showAddInPopup"] = false;

$tdatahoras_personales[".showEditInPopup"] = false;

$tdatahoras_personales[".showViewInPopup"] = false;

$tdatahoras_personales[".listAjax"] = false;
//	temporary
//$tdatahoras_personales[".listAjax"] = false;

	$tdatahoras_personales[".audit"] = true;

	$tdatahoras_personales[".locking"] = false;


$pages = $tdatahoras_personales[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatahoras_personales[".edit"] = true;
	$tdatahoras_personales[".afterEditAction"] = 1;
	$tdatahoras_personales[".closePopupAfterEdit"] = 1;
	$tdatahoras_personales[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatahoras_personales[".add"] = true;
$tdatahoras_personales[".afterAddAction"] = 1;
$tdatahoras_personales[".closePopupAfterAdd"] = 1;
$tdatahoras_personales[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatahoras_personales[".list"] = true;
}



$tdatahoras_personales[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatahoras_personales[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatahoras_personales[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatahoras_personales[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatahoras_personales[".printFriendly"] = true;
}



$tdatahoras_personales[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatahoras_personales[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatahoras_personales[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatahoras_personales[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatahoras_personales[".ajaxCodeSnippetAdded"] = false;

$tdatahoras_personales[".buttonsAdded"] = false;

$tdatahoras_personales[".addPageEvents"] = false;

// use timepicker for search panel
$tdatahoras_personales[".isUseTimeForSearch"] = false;


$tdatahoras_personales[".badgeColor"] = "E07878";


$tdatahoras_personales[".allSearchFields"] = array();
$tdatahoras_personales[".filterFields"] = array();
$tdatahoras_personales[".requiredSearchFields"] = array();

$tdatahoras_personales[".googleLikeFields"] = array();
$tdatahoras_personales[".googleLikeFields"][] = "hor_cod";
$tdatahoras_personales[".googleLikeFields"][] = "hor_cod_personal";
$tdatahoras_personales[".googleLikeFields"][] = "hor_nombre_apellido";
$tdatahoras_personales[".googleLikeFields"][] = "hor_cedula";
$tdatahoras_personales[".googleLikeFields"][] = "hor_mes";
$tdatahoras_personales[".googleLikeFields"][] = "hor_anho";
$tdatahoras_personales[".googleLikeFields"][] = "hor_extras";
$tdatahoras_personales[".googleLikeFields"][] = "hor_adicional";
$tdatahoras_personales[".googleLikeFields"][] = "hor_adicional_100";
$tdatahoras_personales[".googleLikeFields"][] = "hor_fecha";



$tdatahoras_personales[".tableType"] = "list";

$tdatahoras_personales[".printerPageOrientation"] = 0;
$tdatahoras_personales[".nPrinterPageScale"] = 100;

$tdatahoras_personales[".nPrinterSplitRecords"] = 40;

$tdatahoras_personales[".geocodingEnabled"] = false;










$tdatahoras_personales[".pageSize"] = 20;

$tdatahoras_personales[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY hor_anho DESC, hor_mes DESC, hor_nombre_apellido";
$tdatahoras_personales[".strOrderBy"] = $tstrOrderBy;

$tdatahoras_personales[".orderindexes"] = array();
			$tdatahoras_personales[".orderindexes"][] = array(6, (0 ? "ASC" : "DESC"), "hor_anho");
			$tdatahoras_personales[".orderindexes"][] = array(5, (0 ? "ASC" : "DESC"), "hor_mes");
			$tdatahoras_personales[".orderindexes"][] = array(3, (1 ? "ASC" : "DESC"), "hor_nombre_apellido");


$tdatahoras_personales[".sqlHead"] = "SELECT hor_cod,  hor_cod_personal,  hor_nombre_apellido,  (select per_ci from personales where per_cod=hor_cod_personal) hor_cedula,  hor_mes,  hor_anho,  hor_extras,  hor_adicional,  hor_adicional_100,  hor_fecha";
$tdatahoras_personales[".sqlFrom"] = "FROM horas_funcionarios";
$tdatahoras_personales[".sqlWhereExpr"] = "";
$tdatahoras_personales[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatahoras_personales[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatahoras_personales[".arrGroupsPerPage"] = $arrGPP;

$tdatahoras_personales[".highlightSearchResults"] = true;

$tableKeyshoras_personales = array();
$tableKeyshoras_personales[] = "hor_cod";
$tdatahoras_personales[".Keys"] = $tableKeyshoras_personales;


$tdatahoras_personales[".hideMobileList"] = array();




//	hor_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "hor_cod";
	$fdata["GoodName"] = "hor_cod";
	$fdata["ownerTable"] = "public.horas_funcionarios";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "hor_cod";

		$fdata["sourceSingle"] = "hor_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hor_cod";

	
	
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


	$tdatahoras_personales["hor_cod"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_cod";
//	hor_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "hor_cod_personal";
	$fdata["GoodName"] = "hor_cod_personal";
	$fdata["ownerTable"] = "public.horas_funcionarios";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "hor_cod_personal";

		$fdata["sourceSingle"] = "hor_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hor_cod_personal";

	
	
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
	$edata["LookupTable"] = "public.personales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "per_nombre";

	

	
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


	$tdatahoras_personales["hor_cod_personal"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_cod_personal";
//	hor_nombre_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "hor_nombre_apellido";
	$fdata["GoodName"] = "hor_nombre_apellido";
	$fdata["ownerTable"] = "public.horas_funcionarios";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_nombre_apellido");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "hor_nombre_apellido";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hor_nombre_apellido";

	
	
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


	$tdatahoras_personales["hor_nombre_apellido"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_nombre_apellido";
//	hor_cedula
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "hor_cedula";
	$fdata["GoodName"] = "hor_cedula";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_cedula");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "hor_cedula";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "(select per_ci from personales where per_cod=hor_cod_personal)";

	
	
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
	$edata["LookupTable"] = "public.personales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "per_ci";

	

	
	$edata["LookupOrderBy"] = "per_ci";

	
	
	
	

	
	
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


	$tdatahoras_personales["hor_cedula"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_cedula";
//	hor_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "hor_mes";
	$fdata["GoodName"] = "hor_mes";
	$fdata["ownerTable"] = "public.horas_funcionarios";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_mes");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "hor_mes";

		$fdata["sourceSingle"] = "hor_mes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hor_mes";

	
	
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


	$tdatahoras_personales["hor_mes"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_mes";
//	hor_anho
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "hor_anho";
	$fdata["GoodName"] = "hor_anho";
	$fdata["ownerTable"] = "public.horas_funcionarios";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_anho");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "hor_anho";

		$fdata["sourceSingle"] = "hor_anho";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hor_anho";

	
	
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


	$tdatahoras_personales["hor_anho"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_anho";
//	hor_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "hor_extras";
	$fdata["GoodName"] = "hor_extras";
	$fdata["ownerTable"] = "public.horas_funcionarios";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_extras");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "hor_extras";

		$fdata["sourceSingle"] = "hor_extras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hor_extras";

	
	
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


	$tdatahoras_personales["hor_extras"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_extras";
//	hor_adicional
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "hor_adicional";
	$fdata["GoodName"] = "hor_adicional";
	$fdata["ownerTable"] = "public.horas_funcionarios";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_adicional");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "hor_adicional";

		$fdata["sourceSingle"] = "hor_adicional";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hor_adicional";

	
	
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


	$tdatahoras_personales["hor_adicional"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_adicional";
//	hor_adicional_100
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "hor_adicional_100";
	$fdata["GoodName"] = "hor_adicional_100";
	$fdata["ownerTable"] = "public.horas_funcionarios";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_adicional_100");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "hor_adicional_100";

		$fdata["sourceSingle"] = "hor_adicional_100";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hor_adicional_100";

	
	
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


	$tdatahoras_personales["hor_adicional_100"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_adicional_100";
//	hor_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "hor_fecha";
	$fdata["GoodName"] = "hor_fecha";
	$fdata["ownerTable"] = "public.horas_funcionarios";
	$fdata["Label"] = GetFieldLabel("public_horas_personales","hor_fecha");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "hor_fecha";

		$fdata["sourceSingle"] = "hor_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hor_fecha";

	
	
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


	$tdatahoras_personales["hor_fecha"] = $fdata;
		$tdatahoras_personales[".searchableFields"][] = "hor_fecha";


$tables_data["public.horas_personales"]=&$tdatahoras_personales;
$field_labels["public_horas_personales"] = &$fieldLabelshoras_personales;
$fieldToolTips["public_horas_personales"] = &$fieldToolTipshoras_personales;
$placeHolders["public_horas_personales"] = &$placeHoldershoras_personales;
$page_titles["public_horas_personales"] = &$pageTitleshoras_personales;


changeTextControlsToDate( "public.horas_personales" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.horas_personales"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.horas_personales"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.horas_personales"][0] = $masterParams;
				$masterTablesData["public.horas_personales"][0]["masterKeys"] = array();
	$masterTablesData["public.horas_personales"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.horas_personales"][0]["detailKeys"] = array();
	$masterTablesData["public.horas_personales"][0]["detailKeys"][]="hor_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_horas_personales()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "hor_cod,  hor_cod_personal,  hor_nombre_apellido,  (select per_ci from personales where per_cod=hor_cod_personal) hor_cedula,  hor_mes,  hor_anho,  hor_extras,  hor_adicional,  hor_adicional_100,  hor_fecha";
$proto0["m_strFrom"] = "FROM horas_funcionarios";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "ORDER BY hor_anho DESC, hor_mes DESC, hor_nombre_apellido";
	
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
	"m_strName" => "hor_cod",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto6["m_sql"] = "hor_cod";
$proto6["m_srcTableName"] = "public.horas_personales";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "hor_cod_personal",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto8["m_sql"] = "hor_cod_personal";
$proto8["m_srcTableName"] = "public.horas_personales";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "hor_nombre_apellido",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto10["m_sql"] = "hor_nombre_apellido";
$proto10["m_srcTableName"] = "public.horas_personales";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$proto13=array();
$proto13["m_strHead"] = "select";
$proto13["m_strFieldList"] = "per_ci";
$proto13["m_strFrom"] = "from personales";
$proto13["m_strWhere"] = "per_cod=hor_cod_personal";
$proto13["m_strOrderBy"] = "";
	
		;
			$proto13["cipherer"] = null;
$proto15=array();
$proto15["m_sql"] = "per_cod=hor_cod_personal";
$proto15["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.horas_personales"
));

$proto15["m_column"]=$obj;
$proto15["m_contained"] = array();
$proto15["m_strCase"] = "=hor_cod_personal";
$proto15["m_havingmode"] = false;
$proto15["m_inBrackets"] = false;
$proto15["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto15);

$proto13["m_where"] = $obj;
$proto17=array();
$proto17["m_sql"] = "";
$proto17["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto17["m_column"]=$obj;
$proto17["m_contained"] = array();
$proto17["m_strCase"] = "";
$proto17["m_havingmode"] = false;
$proto17["m_inBrackets"] = false;
$proto17["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto17);

$proto13["m_having"] = $obj;
$proto13["m_fieldlist"] = array();
						$proto19=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ci",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.horas_personales"
));

$proto19["m_sql"] = "per_ci";
$proto19["m_srcTableName"] = "public.horas_personales";
$proto19["m_expr"]=$obj;
$proto19["m_alias"] = "";
$obj = new SQLFieldListItem($proto19);

$proto13["m_fieldlist"][]=$obj;
$proto13["m_fromlist"] = array();
												$proto21=array();
$proto21["m_link"] = "SQLL_MAIN";
			$proto22=array();
$proto22["m_strName"] = "public.personales";
$proto22["m_srcTableName"] = "public.horas_personales";
$proto22["m_columns"] = array();
$proto22["m_columns"][] = "per_cod";
$proto22["m_columns"][] = "categoria_cat_codigo";
$proto22["m_columns"][] = "departamentos_dep_cod";
$proto22["m_columns"][] = "dependencias_dep_cod";
$proto22["m_columns"][] = "paises_pai_cod";
$proto22["m_columns"][] = "ciudades_ciu_cod";
$proto22["m_columns"][] = "profesiones_pro_cod";
$proto22["m_columns"][] = "per_profesional";
$proto22["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto22["m_columns"][] = "per_institucion_origen";
$proto22["m_columns"][] = "cargos_car_cod";
$proto22["m_columns"][] = "per_nombre";
$proto22["m_columns"][] = "per_apellido";
$proto22["m_columns"][] = "per_ci";
$proto22["m_columns"][] = "per_sexo";
$proto22["m_columns"][] = "per_nacimiento";
$proto22["m_columns"][] = "per_est_civil";
$proto22["m_columns"][] = "per_gruposangre";
$proto22["m_columns"][] = "per_pcd";
$proto22["m_columns"][] = "per_domicilio";
$proto22["m_columns"][] = "per_barrio";
$proto22["m_columns"][] = "per_teleparticular";
$proto22["m_columns"][] = "per_telecelular";
$proto22["m_columns"][] = "per_email_part";
$proto22["m_columns"][] = "per_email_instit";
$proto22["m_columns"][] = "per_ruc";
$proto22["m_columns"][] = "per_contacto_eme";
$proto22["m_columns"][] = "per_tele_emer";
$proto22["m_columns"][] = "per_ingreso";
$proto22["m_columns"][] = "per_nombramiento";
$proto22["m_columns"][] = "per_estado";
$proto22["m_columns"][] = "per_usuario";
$proto22["m_columns"][] = "per_sede";
$obj = new SQLTable($proto22);

$proto21["m_table"] = $obj;
$proto21["m_sql"] = "personales";
$proto21["m_alias"] = "";
$proto21["m_srcTableName"] = "public.horas_personales";
$proto23=array();
$proto23["m_sql"] = "";
$proto23["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto23["m_column"]=$obj;
$proto23["m_contained"] = array();
$proto23["m_strCase"] = "";
$proto23["m_havingmode"] = false;
$proto23["m_inBrackets"] = false;
$proto23["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto23);

$proto21["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto21);

$proto13["m_fromlist"][]=$obj;
$proto13["m_groupby"] = array();
$proto13["m_orderby"] = array();
$proto13["m_srcTableName"]="public.horas_personales";		
$obj = new SQLQuery($proto13);

$proto12["m_sql"] = "(select per_ci from personales where per_cod=hor_cod_personal)";
$proto12["m_srcTableName"] = "public.horas_personales";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "hor_cedula";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto25=array();
			$obj = new SQLField(array(
	"m_strName" => "hor_mes",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto25["m_sql"] = "hor_mes";
$proto25["m_srcTableName"] = "public.horas_personales";
$proto25["m_expr"]=$obj;
$proto25["m_alias"] = "";
$obj = new SQLFieldListItem($proto25);

$proto0["m_fieldlist"][]=$obj;
						$proto27=array();
			$obj = new SQLField(array(
	"m_strName" => "hor_anho",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto27["m_sql"] = "hor_anho";
$proto27["m_srcTableName"] = "public.horas_personales";
$proto27["m_expr"]=$obj;
$proto27["m_alias"] = "";
$obj = new SQLFieldListItem($proto27);

$proto0["m_fieldlist"][]=$obj;
						$proto29=array();
			$obj = new SQLField(array(
	"m_strName" => "hor_extras",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto29["m_sql"] = "hor_extras";
$proto29["m_srcTableName"] = "public.horas_personales";
$proto29["m_expr"]=$obj;
$proto29["m_alias"] = "";
$obj = new SQLFieldListItem($proto29);

$proto0["m_fieldlist"][]=$obj;
						$proto31=array();
			$obj = new SQLField(array(
	"m_strName" => "hor_adicional",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto31["m_sql"] = "hor_adicional";
$proto31["m_srcTableName"] = "public.horas_personales";
$proto31["m_expr"]=$obj;
$proto31["m_alias"] = "";
$obj = new SQLFieldListItem($proto31);

$proto0["m_fieldlist"][]=$obj;
						$proto33=array();
			$obj = new SQLField(array(
	"m_strName" => "hor_adicional_100",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto33["m_sql"] = "hor_adicional_100";
$proto33["m_srcTableName"] = "public.horas_personales";
$proto33["m_expr"]=$obj;
$proto33["m_alias"] = "";
$obj = new SQLFieldListItem($proto33);

$proto0["m_fieldlist"][]=$obj;
						$proto35=array();
			$obj = new SQLField(array(
	"m_strName" => "hor_fecha",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto35["m_sql"] = "hor_fecha";
$proto35["m_srcTableName"] = "public.horas_personales";
$proto35["m_expr"]=$obj;
$proto35["m_alias"] = "";
$obj = new SQLFieldListItem($proto35);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto37=array();
$proto37["m_link"] = "SQLL_MAIN";
			$proto38=array();
$proto38["m_strName"] = "public.horas_funcionarios";
$proto38["m_srcTableName"] = "public.horas_personales";
$proto38["m_columns"] = array();
$proto38["m_columns"][] = "hor_cod";
$proto38["m_columns"][] = "hor_cod_personal";
$proto38["m_columns"][] = "hor_nombre_apellido";
$proto38["m_columns"][] = "hor_cedula";
$proto38["m_columns"][] = "hor_mes";
$proto38["m_columns"][] = "hor_anho";
$proto38["m_columns"][] = "hor_extras";
$proto38["m_columns"][] = "hor_adicional";
$proto38["m_columns"][] = "hor_adicional_100";
$proto38["m_columns"][] = "hor_fecha";
$obj = new SQLTable($proto38);

$proto37["m_table"] = $obj;
$proto37["m_sql"] = "horas_funcionarios";
$proto37["m_alias"] = "";
$proto37["m_srcTableName"] = "public.horas_personales";
$proto39=array();
$proto39["m_sql"] = "";
$proto39["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto39["m_column"]=$obj;
$proto39["m_contained"] = array();
$proto39["m_strCase"] = "";
$proto39["m_havingmode"] = false;
$proto39["m_inBrackets"] = false;
$proto39["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto39);

$proto37["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto37);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto41=array();
						$obj = new SQLField(array(
	"m_strName" => "hor_anho",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto41["m_column"]=$obj;
$proto41["m_bAsc"] = 0;
$proto41["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto41);

$proto0["m_orderby"][]=$obj;					
												$proto43=array();
						$obj = new SQLField(array(
	"m_strName" => "hor_mes",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto43["m_column"]=$obj;
$proto43["m_bAsc"] = 0;
$proto43["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto43);

$proto0["m_orderby"][]=$obj;					
												$proto45=array();
						$obj = new SQLField(array(
	"m_strName" => "hor_nombre_apellido",
	"m_strTable" => "public.horas_funcionarios",
	"m_srcTableName" => "public.horas_personales"
));

$proto45["m_column"]=$obj;
$proto45["m_bAsc"] = 1;
$proto45["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto45);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="public.horas_personales";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_horas_personales = createSqlQuery_horas_personales();


	
		;

										

$tdatahoras_personales[".sqlquery"] = $queryData_horas_personales;



$tdatahoras_personales[".hasEvents"] = false;

?>