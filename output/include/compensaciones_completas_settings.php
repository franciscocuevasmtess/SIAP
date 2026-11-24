<?php
$tdatacompensaciones_completas = array();
$tdatacompensaciones_completas[".searchableFields"] = array();
$tdatacompensaciones_completas[".ShortName"] = "compensaciones_completas";
$tdatacompensaciones_completas[".OwnerID"] = "";
$tdatacompensaciones_completas[".OriginalTable"] = "public.compensaciones_completas";


$tdatacompensaciones_completas[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatacompensaciones_completas[".originalPagesByType"] = $tdatacompensaciones_completas[".pagesByType"];
$tdatacompensaciones_completas[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatacompensaciones_completas[".originalPages"] = $tdatacompensaciones_completas[".pages"];
$tdatacompensaciones_completas[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"import\":\"import\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatacompensaciones_completas[".originalDefaultPages"] = $tdatacompensaciones_completas[".defaultPages"];

//	field labels
$fieldLabelscompensaciones_completas = array();
$fieldToolTipscompensaciones_completas = array();
$pageTitlescompensaciones_completas = array();
$placeHolderscompensaciones_completas = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelscompensaciones_completas["Spanish"] = array();
	$fieldToolTipscompensaciones_completas["Spanish"] = array();
	$placeHolderscompensaciones_completas["Spanish"] = array();
	$pageTitlescompensaciones_completas["Spanish"] = array();
	$fieldLabelscompensaciones_completas["Spanish"]["com_cod"] = "Codigo";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_cod"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_cod"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_cod_personal"] = "Funcionario";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_cod_personal"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_cod_personal"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_fecha_generacion"] = "Fecha Generacion";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_fecha_generacion"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_fecha_generacion"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_mes"] = "Mes";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_mes"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_mes"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_anio"] = "Año";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_anio"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_anio"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_horas_a_compensar"] = "A Compensar";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_horas_a_compensar"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_horas_a_compensar"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_horas_compensadas"] = "Horas Compensadas";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_horas_compensadas"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_horas_compensadas"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_estado"] = "Com Estado";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_estado"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_estado"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_cod_ocurrencia"] = "Com Cod Ocurrencia";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_cod_ocurrencia"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_cod_ocurrencia"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_ultimo_dia_compensado"] = "Com Ultimo Dia Compensado";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_ultimo_dia_compensado"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_ultimo_dia_compensado"] = "";
	$fieldLabelscompensaciones_completas["Spanish"]["com_minutos_pendientes"] = "Pendientes";
	$fieldToolTipscompensaciones_completas["Spanish"]["com_minutos_pendientes"] = "";
	$placeHolderscompensaciones_completas["Spanish"]["com_minutos_pendientes"] = "";
	if (count($fieldToolTipscompensaciones_completas["Spanish"]))
		$tdatacompensaciones_completas[".isUseToolTips"] = true;
}


	$tdatacompensaciones_completas[".NCSearch"] = true;



$tdatacompensaciones_completas[".shortTableName"] = "compensaciones_completas";
$tdatacompensaciones_completas[".nSecOptions"] = 0;

$tdatacompensaciones_completas[".mainTableOwnerID"] = "";
$tdatacompensaciones_completas[".entityType"] = 0;
$tdatacompensaciones_completas[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatacompensaciones_completas[".strOriginalTableName"] = "public.compensaciones_completas";

	



$tdatacompensaciones_completas[".showAddInPopup"] = false;

$tdatacompensaciones_completas[".showEditInPopup"] = false;

$tdatacompensaciones_completas[".showViewInPopup"] = false;

$tdatacompensaciones_completas[".listAjax"] = false;
//	temporary
//$tdatacompensaciones_completas[".listAjax"] = false;

	$tdatacompensaciones_completas[".audit"] = false;

	$tdatacompensaciones_completas[".locking"] = false;


$pages = $tdatacompensaciones_completas[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatacompensaciones_completas[".edit"] = true;
	$tdatacompensaciones_completas[".afterEditAction"] = 1;
	$tdatacompensaciones_completas[".closePopupAfterEdit"] = 1;
	$tdatacompensaciones_completas[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatacompensaciones_completas[".add"] = true;
$tdatacompensaciones_completas[".afterAddAction"] = 1;
$tdatacompensaciones_completas[".closePopupAfterAdd"] = 1;
$tdatacompensaciones_completas[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatacompensaciones_completas[".list"] = true;
}



$tdatacompensaciones_completas[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatacompensaciones_completas[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatacompensaciones_completas[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatacompensaciones_completas[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatacompensaciones_completas[".printFriendly"] = true;
}



$tdatacompensaciones_completas[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatacompensaciones_completas[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatacompensaciones_completas[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatacompensaciones_completas[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatacompensaciones_completas[".ajaxCodeSnippetAdded"] = false;

$tdatacompensaciones_completas[".buttonsAdded"] = false;

$tdatacompensaciones_completas[".addPageEvents"] = false;

// use timepicker for search panel
$tdatacompensaciones_completas[".isUseTimeForSearch"] = false;


$tdatacompensaciones_completas[".badgeColor"] = "778899";


$tdatacompensaciones_completas[".allSearchFields"] = array();
$tdatacompensaciones_completas[".filterFields"] = array();
$tdatacompensaciones_completas[".requiredSearchFields"] = array();

$tdatacompensaciones_completas[".googleLikeFields"] = array();
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_cod";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_cod_personal";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_fecha_generacion";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_mes";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_anio";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_horas_a_compensar";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_horas_compensadas";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_estado";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_cod_ocurrencia";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_ultimo_dia_compensado";
$tdatacompensaciones_completas[".googleLikeFields"][] = "com_minutos_pendientes";



$tdatacompensaciones_completas[".tableType"] = "list";

$tdatacompensaciones_completas[".printerPageOrientation"] = 0;
$tdatacompensaciones_completas[".nPrinterPageScale"] = 100;

$tdatacompensaciones_completas[".nPrinterSplitRecords"] = 40;

$tdatacompensaciones_completas[".geocodingEnabled"] = false;










$tdatacompensaciones_completas[".pageSize"] = 20;

$tdatacompensaciones_completas[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatacompensaciones_completas[".strOrderBy"] = $tstrOrderBy;

$tdatacompensaciones_completas[".orderindexes"] = array();


$tdatacompensaciones_completas[".sqlHead"] = "SELECT \"public\".compensaciones_completas.com_cod,  \"public\".compensaciones_completas.com_cod_personal,  \"public\".compensaciones_completas.com_fecha_generacion,  \"public\".compensaciones_completas.com_mes,  \"public\".compensaciones_completas.com_anio,  \"public\".compensaciones_completas.com_horas_a_compensar,  \"public\".compensaciones_completas.com_horas_compensadas,  \"public\".compensaciones_completas.com_estado,  \"public\".compensaciones_completas.com_cod_ocurrencia,  \"public\".compensaciones_completas.com_ultimo_dia_compensado,  \"public\".compensaciones_completas.com_minutos_pendientes";
$tdatacompensaciones_completas[".sqlFrom"] = "FROM \"public\".compensaciones_completas";
$tdatacompensaciones_completas[".sqlWhereExpr"] = "";
$tdatacompensaciones_completas[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatacompensaciones_completas[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatacompensaciones_completas[".arrGroupsPerPage"] = $arrGPP;

$tdatacompensaciones_completas[".highlightSearchResults"] = true;

$tableKeyscompensaciones_completas = array();
$tableKeyscompensaciones_completas[] = "com_cod";
$tdatacompensaciones_completas[".Keys"] = $tableKeyscompensaciones_completas;


$tdatacompensaciones_completas[".hideMobileList"] = array();




//	com_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "com_cod";
	$fdata["GoodName"] = "com_cod";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "com_cod";

		$fdata["sourceSingle"] = "com_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_cod";

	
	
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


	$tdatacompensaciones_completas["com_cod"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_cod";
//	com_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "com_cod_personal";
	$fdata["GoodName"] = "com_cod_personal";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "com_cod_personal";

		$fdata["sourceSingle"] = "com_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_cod_personal";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Phone Number");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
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
	$edata["LinkFieldType"] = 3;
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


	$tdatacompensaciones_completas["com_cod_personal"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_cod_personal";
//	com_fecha_generacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "com_fecha_generacion";
	$fdata["GoodName"] = "com_fecha_generacion";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_fecha_generacion");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "com_fecha_generacion";

		$fdata["sourceSingle"] = "com_fecha_generacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_fecha_generacion";

	
	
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


	
	



		$edata["IsRequired"] = true;

	
	
	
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
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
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


	$tdatacompensaciones_completas["com_fecha_generacion"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_fecha_generacion";
//	com_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "com_mes";
	$fdata["GoodName"] = "com_mes";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_mes");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "com_mes";

		$fdata["sourceSingle"] = "com_mes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_mes";

	
	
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


	$tdatacompensaciones_completas["com_mes"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_mes";
//	com_anio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "com_anio";
	$fdata["GoodName"] = "com_anio";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_anio");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "com_anio";

		$fdata["sourceSingle"] = "com_anio";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_anio";

	
	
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


	$tdatacompensaciones_completas["com_anio"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_anio";
//	com_horas_a_compensar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "com_horas_a_compensar";
	$fdata["GoodName"] = "com_horas_a_compensar";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_horas_a_compensar");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "com_horas_a_compensar";

		$fdata["sourceSingle"] = "com_horas_a_compensar";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_horas_a_compensar";

	
	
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


	$tdatacompensaciones_completas["com_horas_a_compensar"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_horas_a_compensar";
//	com_horas_compensadas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "com_horas_compensadas";
	$fdata["GoodName"] = "com_horas_compensadas";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_horas_compensadas");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "com_horas_compensadas";

		$fdata["sourceSingle"] = "com_horas_compensadas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_horas_compensadas";

	
	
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


	$tdatacompensaciones_completas["com_horas_compensadas"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_horas_compensadas";
//	com_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "com_estado";
	$fdata["GoodName"] = "com_estado";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_estado");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "com_estado";

		$fdata["sourceSingle"] = "com_estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_estado";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdatacompensaciones_completas["com_estado"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_estado";
//	com_cod_ocurrencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "com_cod_ocurrencia";
	$fdata["GoodName"] = "com_cod_ocurrencia";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_cod_ocurrencia");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "com_cod_ocurrencia";

		$fdata["sourceSingle"] = "com_cod_ocurrencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_cod_ocurrencia";

	
	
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
	$edata["LookupTable"] = "public.ocurrencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "ocu_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "ocu_dias";

	

	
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


	$tdatacompensaciones_completas["com_cod_ocurrencia"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_cod_ocurrencia";
//	com_ultimo_dia_compensado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "com_ultimo_dia_compensado";
	$fdata["GoodName"] = "com_ultimo_dia_compensado";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_ultimo_dia_compensado");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "com_ultimo_dia_compensado";

		$fdata["sourceSingle"] = "com_ultimo_dia_compensado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_ultimo_dia_compensado";

	
	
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


	$tdatacompensaciones_completas["com_ultimo_dia_compensado"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_ultimo_dia_compensado";
//	com_minutos_pendientes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "com_minutos_pendientes";
	$fdata["GoodName"] = "com_minutos_pendientes";
	$fdata["ownerTable"] = "public.compensaciones_completas";
	$fdata["Label"] = GetFieldLabel("public_compensaciones_completas","com_minutos_pendientes");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "com_minutos_pendientes";

		$fdata["sourceSingle"] = "com_minutos_pendientes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".compensaciones_completas.com_minutos_pendientes";

	
	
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


	$tdatacompensaciones_completas["com_minutos_pendientes"] = $fdata;
		$tdatacompensaciones_completas[".searchableFields"][] = "com_minutos_pendientes";


$tables_data["public.compensaciones_completas"]=&$tdatacompensaciones_completas;
$field_labels["public_compensaciones_completas"] = &$fieldLabelscompensaciones_completas;
$fieldToolTips["public_compensaciones_completas"] = &$fieldToolTipscompensaciones_completas;
$placeHolders["public_compensaciones_completas"] = &$placeHolderscompensaciones_completas;
$page_titles["public_compensaciones_completas"] = &$pageTitlescompensaciones_completas;


changeTextControlsToDate( "public.compensaciones_completas" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.compensaciones_completas"] = array();
//	public.compensaciones_detalles
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.compensaciones_detalles";
		$detailsParam["dOriginalTable"] = "public.compensaciones_detalles";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "compensaciones_detalles";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_compensaciones_detalles");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.compensaciones_completas"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.compensaciones_completas"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.compensaciones_completas"][$dIndex]["masterKeys"][]="com_cod";

				$detailsTablesData["public.compensaciones_completas"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.compensaciones_completas"][$dIndex]["detailKeys"][]="com_cod";
//	public.ocurrencias
	
	

		$dIndex = 1;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.ocurrencias";
		$detailsParam["dOriginalTable"] = "public.ocurrencias";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "ocurrencias";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_ocurrencias");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.compensaciones_completas"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.compensaciones_completas"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.compensaciones_completas"][$dIndex]["masterKeys"][]="com_cod_ocurrencia";

				$detailsTablesData["public.compensaciones_completas"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.compensaciones_completas"][$dIndex]["detailKeys"][]="ocu_cod";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.compensaciones_completas"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.compensaciones_completas"][0] = $masterParams;
				$masterTablesData["public.compensaciones_completas"][0]["masterKeys"] = array();
	$masterTablesData["public.compensaciones_completas"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.compensaciones_completas"][0]["detailKeys"] = array();
	$masterTablesData["public.compensaciones_completas"][0]["detailKeys"][]="com_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_compensaciones_completas()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "\"public\".compensaciones_completas.com_cod,  \"public\".compensaciones_completas.com_cod_personal,  \"public\".compensaciones_completas.com_fecha_generacion,  \"public\".compensaciones_completas.com_mes,  \"public\".compensaciones_completas.com_anio,  \"public\".compensaciones_completas.com_horas_a_compensar,  \"public\".compensaciones_completas.com_horas_compensadas,  \"public\".compensaciones_completas.com_estado,  \"public\".compensaciones_completas.com_cod_ocurrencia,  \"public\".compensaciones_completas.com_ultimo_dia_compensado,  \"public\".compensaciones_completas.com_minutos_pendientes";
$proto0["m_strFrom"] = "FROM \"public\".compensaciones_completas";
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
	"m_strName" => "com_cod",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto6["m_sql"] = "\"public\".compensaciones_completas.com_cod";
$proto6["m_srcTableName"] = "public.compensaciones_completas";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "com_cod_personal",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto8["m_sql"] = "\"public\".compensaciones_completas.com_cod_personal";
$proto8["m_srcTableName"] = "public.compensaciones_completas";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "com_fecha_generacion",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto10["m_sql"] = "\"public\".compensaciones_completas.com_fecha_generacion";
$proto10["m_srcTableName"] = "public.compensaciones_completas";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "com_mes",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto12["m_sql"] = "\"public\".compensaciones_completas.com_mes";
$proto12["m_srcTableName"] = "public.compensaciones_completas";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "com_anio",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto14["m_sql"] = "\"public\".compensaciones_completas.com_anio";
$proto14["m_srcTableName"] = "public.compensaciones_completas";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "com_horas_a_compensar",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto16["m_sql"] = "\"public\".compensaciones_completas.com_horas_a_compensar";
$proto16["m_srcTableName"] = "public.compensaciones_completas";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "com_horas_compensadas",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto18["m_sql"] = "\"public\".compensaciones_completas.com_horas_compensadas";
$proto18["m_srcTableName"] = "public.compensaciones_completas";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "com_estado",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto20["m_sql"] = "\"public\".compensaciones_completas.com_estado";
$proto20["m_srcTableName"] = "public.compensaciones_completas";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "com_cod_ocurrencia",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto22["m_sql"] = "\"public\".compensaciones_completas.com_cod_ocurrencia";
$proto22["m_srcTableName"] = "public.compensaciones_completas";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "com_ultimo_dia_compensado",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto24["m_sql"] = "\"public\".compensaciones_completas.com_ultimo_dia_compensado";
$proto24["m_srcTableName"] = "public.compensaciones_completas";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "com_minutos_pendientes",
	"m_strTable" => "public.compensaciones_completas",
	"m_srcTableName" => "public.compensaciones_completas"
));

$proto26["m_sql"] = "\"public\".compensaciones_completas.com_minutos_pendientes";
$proto26["m_srcTableName"] = "public.compensaciones_completas";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto28=array();
$proto28["m_link"] = "SQLL_MAIN";
			$proto29=array();
$proto29["m_strName"] = "public.compensaciones_completas";
$proto29["m_srcTableName"] = "public.compensaciones_completas";
$proto29["m_columns"] = array();
$proto29["m_columns"][] = "com_cod";
$proto29["m_columns"][] = "com_cod_personal";
$proto29["m_columns"][] = "com_fecha_generacion";
$proto29["m_columns"][] = "com_mes";
$proto29["m_columns"][] = "com_anio";
$proto29["m_columns"][] = "com_horas_a_compensar";
$proto29["m_columns"][] = "com_horas_compensadas";
$proto29["m_columns"][] = "com_estado";
$proto29["m_columns"][] = "com_cod_ocurrencia";
$proto29["m_columns"][] = "com_ultimo_dia_compensado";
$proto29["m_columns"][] = "com_minutos_pendientes";
$obj = new SQLTable($proto29);

$proto28["m_table"] = $obj;
$proto28["m_sql"] = "\"public\".compensaciones_completas";
$proto28["m_alias"] = "";
$proto28["m_srcTableName"] = "public.compensaciones_completas";
$proto30=array();
$proto30["m_sql"] = "";
$proto30["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto30["m_column"]=$obj;
$proto30["m_contained"] = array();
$proto30["m_strCase"] = "";
$proto30["m_havingmode"] = false;
$proto30["m_inBrackets"] = false;
$proto30["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto30);

$proto28["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto28);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.compensaciones_completas";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_compensaciones_completas = createSqlQuery_compensaciones_completas();


	
		;

											

$tdatacompensaciones_completas[".sqlquery"] = $queryData_compensaciones_completas;



include_once(getabspath("include/compensaciones_completas_events.php"));
$tdatacompensaciones_completas[".hasEvents"] = true;

?>