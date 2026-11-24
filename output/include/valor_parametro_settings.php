<?php
$tdatavalor_parametro = array();
$tdatavalor_parametro[".searchableFields"] = array();
$tdatavalor_parametro[".ShortName"] = "valor_parametro";
$tdatavalor_parametro[".OwnerID"] = "";
$tdatavalor_parametro[".OriginalTable"] = "siap_calculo.valor_parametro";


$tdatavalor_parametro[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatavalor_parametro[".originalPagesByType"] = $tdatavalor_parametro[".pagesByType"];
$tdatavalor_parametro[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatavalor_parametro[".originalPages"] = $tdatavalor_parametro[".pages"];
$tdatavalor_parametro[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatavalor_parametro[".originalDefaultPages"] = $tdatavalor_parametro[".defaultPages"];

//	field labels
$fieldLabelsvalor_parametro = array();
$fieldToolTipsvalor_parametro = array();
$pageTitlesvalor_parametro = array();
$placeHoldersvalor_parametro = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsvalor_parametro["Spanish"] = array();
	$fieldToolTipsvalor_parametro["Spanish"] = array();
	$placeHoldersvalor_parametro["Spanish"] = array();
	$pageTitlesvalor_parametro["Spanish"] = array();
	$fieldLabelsvalor_parametro["Spanish"]["version_id"] = "Version Id";
	$fieldToolTipsvalor_parametro["Spanish"]["version_id"] = "";
	$placeHoldersvalor_parametro["Spanish"]["version_id"] = "";
	$fieldLabelsvalor_parametro["Spanish"]["codigo"] = "Codigo";
	$fieldToolTipsvalor_parametro["Spanish"]["codigo"] = "";
	$placeHoldersvalor_parametro["Spanish"]["codigo"] = "";
	$fieldLabelsvalor_parametro["Spanish"]["tipo"] = "Tipo";
	$fieldToolTipsvalor_parametro["Spanish"]["tipo"] = "";
	$placeHoldersvalor_parametro["Spanish"]["tipo"] = "";
	$fieldLabelsvalor_parametro["Spanish"]["duracion_seg"] = "Duracion Seg";
	$fieldToolTipsvalor_parametro["Spanish"]["duracion_seg"] = "";
	$placeHoldersvalor_parametro["Spanish"]["duracion_seg"] = "";
	$fieldLabelsvalor_parametro["Spanish"]["numero"] = "Numero";
	$fieldToolTipsvalor_parametro["Spanish"]["numero"] = "";
	$placeHoldersvalor_parametro["Spanish"]["numero"] = "";
	$fieldLabelsvalor_parametro["Spanish"]["hora"] = "Hora";
	$fieldToolTipsvalor_parametro["Spanish"]["hora"] = "";
	$placeHoldersvalor_parametro["Spanish"]["hora"] = "";
	$fieldLabelsvalor_parametro["Spanish"]["bandera"] = "Bandera";
	$fieldToolTipsvalor_parametro["Spanish"]["bandera"] = "";
	$placeHoldersvalor_parametro["Spanish"]["bandera"] = "";
	$fieldLabelsvalor_parametro["Spanish"]["texto"] = "Texto";
	$fieldToolTipsvalor_parametro["Spanish"]["texto"] = "";
	$placeHoldersvalor_parametro["Spanish"]["texto"] = "";
	$fieldLabelsvalor_parametro["Spanish"]["referencia"] = "Referencia";
	$fieldToolTipsvalor_parametro["Spanish"]["referencia"] = "";
	$placeHoldersvalor_parametro["Spanish"]["referencia"] = "";
	if (count($fieldToolTipsvalor_parametro["Spanish"]))
		$tdatavalor_parametro[".isUseToolTips"] = true;
}


	$tdatavalor_parametro[".NCSearch"] = true;



$tdatavalor_parametro[".shortTableName"] = "valor_parametro";
$tdatavalor_parametro[".nSecOptions"] = 0;

$tdatavalor_parametro[".mainTableOwnerID"] = "";
$tdatavalor_parametro[".entityType"] = 0;
$tdatavalor_parametro[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatavalor_parametro[".strOriginalTableName"] = "siap_calculo.valor_parametro";

	



$tdatavalor_parametro[".showAddInPopup"] = false;

$tdatavalor_parametro[".showEditInPopup"] = false;

$tdatavalor_parametro[".showViewInPopup"] = false;

$tdatavalor_parametro[".listAjax"] = false;
//	temporary
//$tdatavalor_parametro[".listAjax"] = false;

	$tdatavalor_parametro[".audit"] = false;

	$tdatavalor_parametro[".locking"] = false;


$pages = $tdatavalor_parametro[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatavalor_parametro[".edit"] = true;
	$tdatavalor_parametro[".afterEditAction"] = 1;
	$tdatavalor_parametro[".closePopupAfterEdit"] = 1;
	$tdatavalor_parametro[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatavalor_parametro[".add"] = true;
$tdatavalor_parametro[".afterAddAction"] = 1;
$tdatavalor_parametro[".closePopupAfterAdd"] = 1;
$tdatavalor_parametro[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatavalor_parametro[".list"] = true;
}



$tdatavalor_parametro[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatavalor_parametro[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatavalor_parametro[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatavalor_parametro[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatavalor_parametro[".printFriendly"] = true;
}



$tdatavalor_parametro[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatavalor_parametro[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatavalor_parametro[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatavalor_parametro[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdatavalor_parametro[".ajaxCodeSnippetAdded"] = false;

$tdatavalor_parametro[".buttonsAdded"] = false;

$tdatavalor_parametro[".addPageEvents"] = false;

// use timepicker for search panel
$tdatavalor_parametro[".isUseTimeForSearch"] = false;


$tdatavalor_parametro[".badgeColor"] = "6B8E23";


$tdatavalor_parametro[".allSearchFields"] = array();
$tdatavalor_parametro[".filterFields"] = array();
$tdatavalor_parametro[".requiredSearchFields"] = array();

$tdatavalor_parametro[".googleLikeFields"] = array();
$tdatavalor_parametro[".googleLikeFields"][] = "version_id";
$tdatavalor_parametro[".googleLikeFields"][] = "codigo";
$tdatavalor_parametro[".googleLikeFields"][] = "tipo";
$tdatavalor_parametro[".googleLikeFields"][] = "duracion_seg";
$tdatavalor_parametro[".googleLikeFields"][] = "numero";
$tdatavalor_parametro[".googleLikeFields"][] = "hora";
$tdatavalor_parametro[".googleLikeFields"][] = "bandera";
$tdatavalor_parametro[".googleLikeFields"][] = "texto";
$tdatavalor_parametro[".googleLikeFields"][] = "referencia";



$tdatavalor_parametro[".tableType"] = "list";

$tdatavalor_parametro[".printerPageOrientation"] = 0;
$tdatavalor_parametro[".nPrinterPageScale"] = 100;

$tdatavalor_parametro[".nPrinterSplitRecords"] = 40;

$tdatavalor_parametro[".geocodingEnabled"] = false;










$tdatavalor_parametro[".pageSize"] = 20;

$tdatavalor_parametro[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatavalor_parametro[".strOrderBy"] = $tstrOrderBy;

$tdatavalor_parametro[".orderindexes"] = array();


$tdatavalor_parametro[".sqlHead"] = "SELECT version_id,  	codigo,  	tipo,  	duracion_seg,  	numero,  	hora,  	bandera,  	texto,  	referencia";
$tdatavalor_parametro[".sqlFrom"] = "FROM siap_calculo.valor_parametro";
$tdatavalor_parametro[".sqlWhereExpr"] = "";
$tdatavalor_parametro[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatavalor_parametro[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatavalor_parametro[".arrGroupsPerPage"] = $arrGPP;

$tdatavalor_parametro[".highlightSearchResults"] = true;

$tableKeysvalor_parametro = array();
$tableKeysvalor_parametro[] = "version_id";
$tableKeysvalor_parametro[] = "codigo";
$tdatavalor_parametro[".Keys"] = $tableKeysvalor_parametro;


$tdatavalor_parametro[".hideMobileList"] = array();




//	version_id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "version_id";
	$fdata["GoodName"] = "version_id";
	$fdata["ownerTable"] = "siap_calculo.valor_parametro";
	$fdata["Label"] = GetFieldLabel("siap_calculo_valor_parametro","version_id");
	$fdata["FieldType"] = 20;


	
	
			

		$fdata["strField"] = "version_id";

		$fdata["sourceSingle"] = "version_id";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "version_id";

	
	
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
	$edata["LookupTable"] = "siap_calculo.version_reglas";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "id";
	$edata["LinkFieldType"] = 20;
	$edata["DisplayField"] = "nombre";

	

	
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


	$tdatavalor_parametro["version_id"] = $fdata;
		$tdatavalor_parametro[".searchableFields"][] = "version_id";
//	codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "codigo";
	$fdata["GoodName"] = "codigo";
	$fdata["ownerTable"] = "siap_calculo.valor_parametro";
	$fdata["Label"] = GetFieldLabel("siap_calculo_valor_parametro","codigo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "codigo";

		$fdata["sourceSingle"] = "codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "codigo";

	
	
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
	$edata["LookupTable"] = "siap_calculo.parametro_definicion";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tipo";
	$edata["LinkFieldType"] = 201;
	$edata["DisplayField"] = "tipo";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
	
	
	
	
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


	$tdatavalor_parametro["codigo"] = $fdata;
		$tdatavalor_parametro[".searchableFields"][] = "codigo";
//	tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tipo";
	$fdata["GoodName"] = "tipo";
	$fdata["ownerTable"] = "siap_calculo.valor_parametro";
	$fdata["Label"] = GetFieldLabel("siap_calculo_valor_parametro","tipo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "tipo";

		$fdata["sourceSingle"] = "tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tipo";

	
	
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
	$edata["LookupTable"] = "siap_calculo.parametro_definicion";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tipo";
	$edata["LinkFieldType"] = 201;
	$edata["DisplayField"] = "tipo";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
	
	
	
	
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


	$tdatavalor_parametro["tipo"] = $fdata;
		$tdatavalor_parametro[".searchableFields"][] = "tipo";
//	duracion_seg
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "duracion_seg";
	$fdata["GoodName"] = "duracion_seg";
	$fdata["ownerTable"] = "siap_calculo.valor_parametro";
	$fdata["Label"] = GetFieldLabel("siap_calculo_valor_parametro","duracion_seg");
	$fdata["FieldType"] = 20;


	
	
			

		$fdata["strField"] = "duracion_seg";

		$fdata["sourceSingle"] = "duracion_seg";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "duracion_seg";

	
	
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


	$tdatavalor_parametro["duracion_seg"] = $fdata;
		$tdatavalor_parametro[".searchableFields"][] = "duracion_seg";
//	numero
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "numero";
	$fdata["GoodName"] = "numero";
	$fdata["ownerTable"] = "siap_calculo.valor_parametro";
	$fdata["Label"] = GetFieldLabel("siap_calculo_valor_parametro","numero");
	$fdata["FieldType"] = 14;


	
	
			

		$fdata["strField"] = "numero";

		$fdata["sourceSingle"] = "numero";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "numero";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Number");

	
	
	
	
	
	
	
		$vdata["DecimalDigits"] = 0;

	
	
	
	
	
	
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


	$tdatavalor_parametro["numero"] = $fdata;
		$tdatavalor_parametro[".searchableFields"][] = "numero";
//	hora
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "hora";
	$fdata["GoodName"] = "hora";
	$fdata["ownerTable"] = "siap_calculo.valor_parametro";
	$fdata["Label"] = GetFieldLabel("siap_calculo_valor_parametro","hora");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "hora";

		$fdata["sourceSingle"] = "hora";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "hora";

	
	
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


	$tdatavalor_parametro["hora"] = $fdata;
		$tdatavalor_parametro[".searchableFields"][] = "hora";
//	bandera
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "bandera";
	$fdata["GoodName"] = "bandera";
	$fdata["ownerTable"] = "siap_calculo.valor_parametro";
	$fdata["Label"] = GetFieldLabel("siap_calculo_valor_parametro","bandera");
	$fdata["FieldType"] = 11;


	
	
			

		$fdata["strField"] = "bandera";

		$fdata["sourceSingle"] = "bandera";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "bandera";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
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
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdatavalor_parametro["bandera"] = $fdata;
		$tdatavalor_parametro[".searchableFields"][] = "bandera";
//	texto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "texto";
	$fdata["GoodName"] = "texto";
	$fdata["ownerTable"] = "siap_calculo.valor_parametro";
	$fdata["Label"] = GetFieldLabel("siap_calculo_valor_parametro","texto");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "texto";

		$fdata["sourceSingle"] = "texto";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "texto";

	
	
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


	$tdatavalor_parametro["texto"] = $fdata;
		$tdatavalor_parametro[".searchableFields"][] = "texto";
//	referencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "referencia";
	$fdata["GoodName"] = "referencia";
	$fdata["ownerTable"] = "siap_calculo.valor_parametro";
	$fdata["Label"] = GetFieldLabel("siap_calculo_valor_parametro","referencia");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "referencia";

		$fdata["sourceSingle"] = "referencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "referencia";

	
	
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


	$tdatavalor_parametro["referencia"] = $fdata;
		$tdatavalor_parametro[".searchableFields"][] = "referencia";


$tables_data["siap_calculo.valor_parametro"]=&$tdatavalor_parametro;
$field_labels["siap_calculo_valor_parametro"] = &$fieldLabelsvalor_parametro;
$fieldToolTips["siap_calculo_valor_parametro"] = &$fieldToolTipsvalor_parametro;
$placeHolders["siap_calculo_valor_parametro"] = &$placeHoldersvalor_parametro;
$page_titles["siap_calculo_valor_parametro"] = &$pageTitlesvalor_parametro;


changeTextControlsToDate( "siap_calculo.valor_parametro" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["siap_calculo.valor_parametro"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["siap_calculo.valor_parametro"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="siap_calculo.version_reglas";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="siap_calculo.version_reglas";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "version_reglas";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["siap_calculo.valor_parametro"][0] = $masterParams;
				$masterTablesData["siap_calculo.valor_parametro"][0]["masterKeys"] = array();
	$masterTablesData["siap_calculo.valor_parametro"][0]["masterKeys"][]="id";
				$masterTablesData["siap_calculo.valor_parametro"][0]["detailKeys"] = array();
	$masterTablesData["siap_calculo.valor_parametro"][0]["detailKeys"][]="version_id";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="siap_calculo.parametro_definicion";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="siap_calculo.parametro_definicion";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "parametro_definicion";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["siap_calculo.valor_parametro"][1] = $masterParams;
				$masterTablesData["siap_calculo.valor_parametro"][1]["masterKeys"] = array();
	$masterTablesData["siap_calculo.valor_parametro"][1]["masterKeys"][]="codigo";
				$masterTablesData["siap_calculo.valor_parametro"][1]["masterKeys"][]="tipo";
				$masterTablesData["siap_calculo.valor_parametro"][1]["masterKeys"][]="codigo";
				$masterTablesData["siap_calculo.valor_parametro"][1]["masterKeys"][]="tipo";
				$masterTablesData["siap_calculo.valor_parametro"][1]["detailKeys"] = array();
	$masterTablesData["siap_calculo.valor_parametro"][1]["detailKeys"][]="codigo";
				$masterTablesData["siap_calculo.valor_parametro"][1]["detailKeys"][]="codigo";
				$masterTablesData["siap_calculo.valor_parametro"][1]["detailKeys"][]="tipo";
				$masterTablesData["siap_calculo.valor_parametro"][1]["detailKeys"][]="tipo";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_valor_parametro()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "version_id,  	codigo,  	tipo,  	duracion_seg,  	numero,  	hora,  	bandera,  	texto,  	referencia";
$proto0["m_strFrom"] = "FROM siap_calculo.valor_parametro";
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
	"m_strName" => "version_id",
	"m_strTable" => "siap_calculo.valor_parametro",
	"m_srcTableName" => "siap_calculo.valor_parametro"
));

$proto6["m_sql"] = "version_id";
$proto6["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "codigo",
	"m_strTable" => "siap_calculo.valor_parametro",
	"m_srcTableName" => "siap_calculo.valor_parametro"
));

$proto8["m_sql"] = "codigo";
$proto8["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tipo",
	"m_strTable" => "siap_calculo.valor_parametro",
	"m_srcTableName" => "siap_calculo.valor_parametro"
));

$proto10["m_sql"] = "tipo";
$proto10["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "duracion_seg",
	"m_strTable" => "siap_calculo.valor_parametro",
	"m_srcTableName" => "siap_calculo.valor_parametro"
));

$proto12["m_sql"] = "duracion_seg";
$proto12["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "numero",
	"m_strTable" => "siap_calculo.valor_parametro",
	"m_srcTableName" => "siap_calculo.valor_parametro"
));

$proto14["m_sql"] = "numero";
$proto14["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "hora",
	"m_strTable" => "siap_calculo.valor_parametro",
	"m_srcTableName" => "siap_calculo.valor_parametro"
));

$proto16["m_sql"] = "hora";
$proto16["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "bandera",
	"m_strTable" => "siap_calculo.valor_parametro",
	"m_srcTableName" => "siap_calculo.valor_parametro"
));

$proto18["m_sql"] = "bandera";
$proto18["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "texto",
	"m_strTable" => "siap_calculo.valor_parametro",
	"m_srcTableName" => "siap_calculo.valor_parametro"
));

$proto20["m_sql"] = "texto";
$proto20["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "referencia",
	"m_strTable" => "siap_calculo.valor_parametro",
	"m_srcTableName" => "siap_calculo.valor_parametro"
));

$proto22["m_sql"] = "referencia";
$proto22["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto24=array();
$proto24["m_link"] = "SQLL_MAIN";
			$proto25=array();
$proto25["m_strName"] = "siap_calculo.valor_parametro";
$proto25["m_srcTableName"] = "siap_calculo.valor_parametro";
$proto25["m_columns"] = array();
$proto25["m_columns"][] = "version_id";
$proto25["m_columns"][] = "codigo";
$proto25["m_columns"][] = "tipo";
$proto25["m_columns"][] = "duracion_seg";
$proto25["m_columns"][] = "numero";
$proto25["m_columns"][] = "hora";
$proto25["m_columns"][] = "bandera";
$proto25["m_columns"][] = "texto";
$proto25["m_columns"][] = "referencia";
$obj = new SQLTable($proto25);

$proto24["m_table"] = $obj;
$proto24["m_sql"] = "siap_calculo.valor_parametro";
$proto24["m_alias"] = "";
$proto24["m_srcTableName"] = "siap_calculo.valor_parametro";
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
$proto0["m_srcTableName"]="siap_calculo.valor_parametro";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_valor_parametro = createSqlQuery_valor_parametro();


	
		;

									

$tdatavalor_parametro[".sqlquery"] = $queryData_valor_parametro;



include_once(getabspath("include/valor_parametro_events.php"));
$tdatavalor_parametro[".hasEvents"] = true;

?>