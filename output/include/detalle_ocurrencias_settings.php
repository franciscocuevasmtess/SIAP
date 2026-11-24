<?php
$tdatadetalle_ocurrencias = array();
$tdatadetalle_ocurrencias[".searchableFields"] = array();
$tdatadetalle_ocurrencias[".ShortName"] = "detalle_ocurrencias";
$tdatadetalle_ocurrencias[".OwnerID"] = "";
$tdatadetalle_ocurrencias[".OriginalTable"] = "public.detalle_ocurrencias";


$tdatadetalle_ocurrencias[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatadetalle_ocurrencias[".originalPagesByType"] = $tdatadetalle_ocurrencias[".pagesByType"];
$tdatadetalle_ocurrencias[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatadetalle_ocurrencias[".originalPages"] = $tdatadetalle_ocurrencias[".pages"];
$tdatadetalle_ocurrencias[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatadetalle_ocurrencias[".originalDefaultPages"] = $tdatadetalle_ocurrencias[".defaultPages"];

//	field labels
$fieldLabelsdetalle_ocurrencias = array();
$fieldToolTipsdetalle_ocurrencias = array();
$pageTitlesdetalle_ocurrencias = array();
$placeHoldersdetalle_ocurrencias = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsdetalle_ocurrencias["Spanish"] = array();
	$fieldToolTipsdetalle_ocurrencias["Spanish"] = array();
	$placeHoldersdetalle_ocurrencias["Spanish"] = array();
	$pageTitlesdetalle_ocurrencias["Spanish"] = array();
	$fieldLabelsdetalle_ocurrencias["Spanish"]["det_cod"] = "Det Cod";
	$fieldToolTipsdetalle_ocurrencias["Spanish"]["det_cod"] = "";
	$placeHoldersdetalle_ocurrencias["Spanish"]["det_cod"] = "";
	$fieldLabelsdetalle_ocurrencias["Spanish"]["det_cod_ocurrencia"] = "Det Cod Ocurrencia";
	$fieldToolTipsdetalle_ocurrencias["Spanish"]["det_cod_ocurrencia"] = "";
	$placeHoldersdetalle_ocurrencias["Spanish"]["det_cod_ocurrencia"] = "";
	$fieldLabelsdetalle_ocurrencias["Spanish"]["det_mes_gasto"] = "Mes";
	$fieldToolTipsdetalle_ocurrencias["Spanish"]["det_mes_gasto"] = "";
	$placeHoldersdetalle_ocurrencias["Spanish"]["det_mes_gasto"] = "";
	$fieldLabelsdetalle_ocurrencias["Spanish"]["det_anho_gasto"] = "Año";
	$fieldToolTipsdetalle_ocurrencias["Spanish"]["det_anho_gasto"] = "";
	$placeHoldersdetalle_ocurrencias["Spanish"]["det_anho_gasto"] = "";
	$fieldLabelsdetalle_ocurrencias["Spanish"]["det_cod_persona"] = "Det Cod Persona";
	$fieldToolTipsdetalle_ocurrencias["Spanish"]["det_cod_persona"] = "";
	$placeHoldersdetalle_ocurrencias["Spanish"]["det_cod_persona"] = "";
	$fieldLabelsdetalle_ocurrencias["Spanish"]["det_dias_gastados"] = "Días";
	$fieldToolTipsdetalle_ocurrencias["Spanish"]["det_dias_gastados"] = "";
	$placeHoldersdetalle_ocurrencias["Spanish"]["det_dias_gastados"] = "";
	if (count($fieldToolTipsdetalle_ocurrencias["Spanish"]))
		$tdatadetalle_ocurrencias[".isUseToolTips"] = true;
}


	$tdatadetalle_ocurrencias[".NCSearch"] = true;



$tdatadetalle_ocurrencias[".shortTableName"] = "detalle_ocurrencias";
$tdatadetalle_ocurrencias[".nSecOptions"] = 0;

$tdatadetalle_ocurrencias[".mainTableOwnerID"] = "";
$tdatadetalle_ocurrencias[".entityType"] = 0;
$tdatadetalle_ocurrencias[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatadetalle_ocurrencias[".strOriginalTableName"] = "public.detalle_ocurrencias";

	



$tdatadetalle_ocurrencias[".showAddInPopup"] = false;

$tdatadetalle_ocurrencias[".showEditInPopup"] = false;

$tdatadetalle_ocurrencias[".showViewInPopup"] = false;

$tdatadetalle_ocurrencias[".listAjax"] = false;
//	temporary
//$tdatadetalle_ocurrencias[".listAjax"] = false;

	$tdatadetalle_ocurrencias[".audit"] = true;

	$tdatadetalle_ocurrencias[".locking"] = false;


$pages = $tdatadetalle_ocurrencias[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatadetalle_ocurrencias[".edit"] = true;
	$tdatadetalle_ocurrencias[".afterEditAction"] = 1;
	$tdatadetalle_ocurrencias[".closePopupAfterEdit"] = 1;
	$tdatadetalle_ocurrencias[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatadetalle_ocurrencias[".add"] = true;
$tdatadetalle_ocurrencias[".afterAddAction"] = 1;
$tdatadetalle_ocurrencias[".closePopupAfterAdd"] = 1;
$tdatadetalle_ocurrencias[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatadetalle_ocurrencias[".list"] = true;
}



$tdatadetalle_ocurrencias[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatadetalle_ocurrencias[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatadetalle_ocurrencias[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatadetalle_ocurrencias[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatadetalle_ocurrencias[".printFriendly"] = true;
}



$tdatadetalle_ocurrencias[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatadetalle_ocurrencias[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatadetalle_ocurrencias[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatadetalle_ocurrencias[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																																																																																																																																												

$tdatadetalle_ocurrencias[".ajaxCodeSnippetAdded"] = false;

$tdatadetalle_ocurrencias[".buttonsAdded"] = false;

$tdatadetalle_ocurrencias[".addPageEvents"] = false;

// use timepicker for search panel
$tdatadetalle_ocurrencias[".isUseTimeForSearch"] = false;


$tdatadetalle_ocurrencias[".badgeColor"] = "5f9ea0";


$tdatadetalle_ocurrencias[".allSearchFields"] = array();
$tdatadetalle_ocurrencias[".filterFields"] = array();
$tdatadetalle_ocurrencias[".requiredSearchFields"] = array();

$tdatadetalle_ocurrencias[".googleLikeFields"] = array();
$tdatadetalle_ocurrencias[".googleLikeFields"][] = "det_cod";
$tdatadetalle_ocurrencias[".googleLikeFields"][] = "det_cod_ocurrencia";
$tdatadetalle_ocurrencias[".googleLikeFields"][] = "det_mes_gasto";
$tdatadetalle_ocurrencias[".googleLikeFields"][] = "det_anho_gasto";
$tdatadetalle_ocurrencias[".googleLikeFields"][] = "det_cod_persona";
$tdatadetalle_ocurrencias[".googleLikeFields"][] = "det_dias_gastados";



$tdatadetalle_ocurrencias[".tableType"] = "list";

$tdatadetalle_ocurrencias[".printerPageOrientation"] = 0;
$tdatadetalle_ocurrencias[".nPrinterPageScale"] = 100;

$tdatadetalle_ocurrencias[".nPrinterSplitRecords"] = 40;

$tdatadetalle_ocurrencias[".geocodingEnabled"] = false;










$tdatadetalle_ocurrencias[".pageSize"] = 20;

$tdatadetalle_ocurrencias[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatadetalle_ocurrencias[".strOrderBy"] = $tstrOrderBy;

$tdatadetalle_ocurrencias[".orderindexes"] = array();


$tdatadetalle_ocurrencias[".sqlHead"] = "SELECT det_cod,  	det_cod_ocurrencia,  	det_mes_gasto,  	det_anho_gasto,  	det_cod_persona,  	det_dias_gastados";
$tdatadetalle_ocurrencias[".sqlFrom"] = "FROM \"public\".detalle_ocurrencias";
$tdatadetalle_ocurrencias[".sqlWhereExpr"] = "";
$tdatadetalle_ocurrencias[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatadetalle_ocurrencias[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatadetalle_ocurrencias[".arrGroupsPerPage"] = $arrGPP;

$tdatadetalle_ocurrencias[".highlightSearchResults"] = true;

$tableKeysdetalle_ocurrencias = array();
$tableKeysdetalle_ocurrencias[] = "det_cod";
$tdatadetalle_ocurrencias[".Keys"] = $tableKeysdetalle_ocurrencias;


$tdatadetalle_ocurrencias[".hideMobileList"] = array();




//	det_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "det_cod";
	$fdata["GoodName"] = "det_cod";
	$fdata["ownerTable"] = "public.detalle_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_detalle_ocurrencias","det_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "det_cod";

		$fdata["sourceSingle"] = "det_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "det_cod";

	
	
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


	$tdatadetalle_ocurrencias["det_cod"] = $fdata;
		$tdatadetalle_ocurrencias[".searchableFields"][] = "det_cod";
//	det_cod_ocurrencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "det_cod_ocurrencia";
	$fdata["GoodName"] = "det_cod_ocurrencia";
	$fdata["ownerTable"] = "public.detalle_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_detalle_ocurrencias","det_cod_ocurrencia");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "det_cod_ocurrencia";

		$fdata["sourceSingle"] = "det_cod_ocurrencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "det_cod_ocurrencia";

	
	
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
	$edata["DisplayField"] = "ocu_cod";

	

	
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


	$tdatadetalle_ocurrencias["det_cod_ocurrencia"] = $fdata;
		$tdatadetalle_ocurrencias[".searchableFields"][] = "det_cod_ocurrencia";
//	det_mes_gasto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "det_mes_gasto";
	$fdata["GoodName"] = "det_mes_gasto";
	$fdata["ownerTable"] = "public.detalle_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_detalle_ocurrencias","det_mes_gasto");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "det_mes_gasto";

		$fdata["sourceSingle"] = "det_mes_gasto";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "det_mes_gasto";

	
	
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


	$tdatadetalle_ocurrencias["det_mes_gasto"] = $fdata;
		$tdatadetalle_ocurrencias[".searchableFields"][] = "det_mes_gasto";
//	det_anho_gasto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "det_anho_gasto";
	$fdata["GoodName"] = "det_anho_gasto";
	$fdata["ownerTable"] = "public.detalle_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_detalle_ocurrencias","det_anho_gasto");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "det_anho_gasto";

		$fdata["sourceSingle"] = "det_anho_gasto";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "det_anho_gasto";

	
	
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


	$tdatadetalle_ocurrencias["det_anho_gasto"] = $fdata;
		$tdatadetalle_ocurrencias[".searchableFields"][] = "det_anho_gasto";
//	det_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "det_cod_persona";
	$fdata["GoodName"] = "det_cod_persona";
	$fdata["ownerTable"] = "public.detalle_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_detalle_ocurrencias","det_cod_persona");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "det_cod_persona";

		$fdata["sourceSingle"] = "det_cod_persona";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "det_cod_persona";

	
	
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


	$tdatadetalle_ocurrencias["det_cod_persona"] = $fdata;
		$tdatadetalle_ocurrencias[".searchableFields"][] = "det_cod_persona";
//	det_dias_gastados
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "det_dias_gastados";
	$fdata["GoodName"] = "det_dias_gastados";
	$fdata["ownerTable"] = "public.detalle_ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_detalle_ocurrencias","det_dias_gastados");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "det_dias_gastados";

		$fdata["sourceSingle"] = "det_dias_gastados";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "det_dias_gastados";

	
	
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


	$tdatadetalle_ocurrencias["det_dias_gastados"] = $fdata;
		$tdatadetalle_ocurrencias[".searchableFields"][] = "det_dias_gastados";


$tables_data["public.detalle_ocurrencias"]=&$tdatadetalle_ocurrencias;
$field_labels["public_detalle_ocurrencias"] = &$fieldLabelsdetalle_ocurrencias;
$fieldToolTips["public_detalle_ocurrencias"] = &$fieldToolTipsdetalle_ocurrencias;
$placeHolders["public_detalle_ocurrencias"] = &$placeHoldersdetalle_ocurrencias;
$page_titles["public_detalle_ocurrencias"] = &$pageTitlesdetalle_ocurrencias;


changeTextControlsToDate( "public.detalle_ocurrencias" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.detalle_ocurrencias"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.detalle_ocurrencias"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.detalle_ocurrencias"][0] = $masterParams;
				$masterTablesData["public.detalle_ocurrencias"][0]["masterKeys"] = array();
	$masterTablesData["public.detalle_ocurrencias"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.detalle_ocurrencias"][0]["detailKeys"] = array();
	$masterTablesData["public.detalle_ocurrencias"][0]["detailKeys"][]="det_cod_persona";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.ocurrencias";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.ocurrencias";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "ocurrencias";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.detalle_ocurrencias"][1] = $masterParams;
				$masterTablesData["public.detalle_ocurrencias"][1]["masterKeys"] = array();
	$masterTablesData["public.detalle_ocurrencias"][1]["masterKeys"][]="ocu_cod";
				$masterTablesData["public.detalle_ocurrencias"][1]["detailKeys"] = array();
	$masterTablesData["public.detalle_ocurrencias"][1]["detailKeys"][]="det_cod_ocurrencia";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.ocurrencias";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="ocurrencias_reporte";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "ocurrencias_reporte";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.detalle_ocurrencias"][2] = $masterParams;
				$masterTablesData["public.detalle_ocurrencias"][2]["masterKeys"] = array();
	$masterTablesData["public.detalle_ocurrencias"][2]["masterKeys"][]="ocu_cod";
				$masterTablesData["public.detalle_ocurrencias"][2]["detailKeys"] = array();
	$masterTablesData["public.detalle_ocurrencias"][2]["detailKeys"][]="det_cod_ocurrencia";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_detalle_ocurrencias()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "det_cod,  	det_cod_ocurrencia,  	det_mes_gasto,  	det_anho_gasto,  	det_cod_persona,  	det_dias_gastados";
$proto0["m_strFrom"] = "FROM \"public\".detalle_ocurrencias";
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
	"m_strName" => "det_cod",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "public.detalle_ocurrencias"
));

$proto6["m_sql"] = "det_cod";
$proto6["m_srcTableName"] = "public.detalle_ocurrencias";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "det_cod_ocurrencia",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "public.detalle_ocurrencias"
));

$proto8["m_sql"] = "det_cod_ocurrencia";
$proto8["m_srcTableName"] = "public.detalle_ocurrencias";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "det_mes_gasto",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "public.detalle_ocurrencias"
));

$proto10["m_sql"] = "det_mes_gasto";
$proto10["m_srcTableName"] = "public.detalle_ocurrencias";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "det_anho_gasto",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "public.detalle_ocurrencias"
));

$proto12["m_sql"] = "det_anho_gasto";
$proto12["m_srcTableName"] = "public.detalle_ocurrencias";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "det_cod_persona",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "public.detalle_ocurrencias"
));

$proto14["m_sql"] = "det_cod_persona";
$proto14["m_srcTableName"] = "public.detalle_ocurrencias";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "det_dias_gastados",
	"m_strTable" => "public.detalle_ocurrencias",
	"m_srcTableName" => "public.detalle_ocurrencias"
));

$proto16["m_sql"] = "det_dias_gastados";
$proto16["m_srcTableName"] = "public.detalle_ocurrencias";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto18=array();
$proto18["m_link"] = "SQLL_MAIN";
			$proto19=array();
$proto19["m_strName"] = "public.detalle_ocurrencias";
$proto19["m_srcTableName"] = "public.detalle_ocurrencias";
$proto19["m_columns"] = array();
$proto19["m_columns"][] = "det_cod";
$proto19["m_columns"][] = "det_cod_ocurrencia";
$proto19["m_columns"][] = "det_mes_gasto";
$proto19["m_columns"][] = "det_anho_gasto";
$proto19["m_columns"][] = "det_cod_persona";
$proto19["m_columns"][] = "det_dias_gastados";
$obj = new SQLTable($proto19);

$proto18["m_table"] = $obj;
$proto18["m_sql"] = "\"public\".detalle_ocurrencias";
$proto18["m_alias"] = "";
$proto18["m_srcTableName"] = "public.detalle_ocurrencias";
$proto20=array();
$proto20["m_sql"] = "";
$proto20["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto20["m_column"]=$obj;
$proto20["m_contained"] = array();
$proto20["m_strCase"] = "";
$proto20["m_havingmode"] = false;
$proto20["m_inBrackets"] = false;
$proto20["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto20);

$proto18["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto18);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.detalle_ocurrencias";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_detalle_ocurrencias = createSqlQuery_detalle_ocurrencias();


	
		;

						

$tdatadetalle_ocurrencias[".sqlquery"] = $queryData_detalle_ocurrencias;



$tdatadetalle_ocurrencias[".hasEvents"] = false;

?>