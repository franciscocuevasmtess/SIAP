<?php
$tdatadecision_regla = array();
$tdatadecision_regla[".searchableFields"] = array();
$tdatadecision_regla[".ShortName"] = "decision_regla";
$tdatadecision_regla[".OwnerID"] = "";
$tdatadecision_regla[".OriginalTable"] = "siap_calculo.decision_regla";


$tdatadecision_regla[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatadecision_regla[".originalPagesByType"] = $tdatadecision_regla[".pagesByType"];
$tdatadecision_regla[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatadecision_regla[".originalPages"] = $tdatadecision_regla[".pages"];
$tdatadecision_regla[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatadecision_regla[".originalDefaultPages"] = $tdatadecision_regla[".defaultPages"];

//	field labels
$fieldLabelsdecision_regla = array();
$fieldToolTipsdecision_regla = array();
$pageTitlesdecision_regla = array();
$placeHoldersdecision_regla = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsdecision_regla["Spanish"] = array();
	$fieldToolTipsdecision_regla["Spanish"] = array();
	$placeHoldersdecision_regla["Spanish"] = array();
	$pageTitlesdecision_regla["Spanish"] = array();
	$fieldLabelsdecision_regla["Spanish"]["version_id"] = "Version Id";
	$fieldToolTipsdecision_regla["Spanish"]["version_id"] = "";
	$placeHoldersdecision_regla["Spanish"]["version_id"] = "";
	$fieldLabelsdecision_regla["Spanish"]["codigo"] = "Codigo";
	$fieldToolTipsdecision_regla["Spanish"]["codigo"] = "";
	$placeHoldersdecision_regla["Spanish"]["codigo"] = "";
	$fieldLabelsdecision_regla["Spanish"]["estado"] = "Estado";
	$fieldToolTipsdecision_regla["Spanish"]["estado"] = "";
	$placeHoldersdecision_regla["Spanish"]["estado"] = "";
	$fieldLabelsdecision_regla["Spanish"]["opcion"] = "Opcion";
	$fieldToolTipsdecision_regla["Spanish"]["opcion"] = "";
	$placeHoldersdecision_regla["Spanish"]["opcion"] = "";
	$fieldLabelsdecision_regla["Spanish"]["detalle"] = "Detalle";
	$fieldToolTipsdecision_regla["Spanish"]["detalle"] = "";
	$placeHoldersdecision_regla["Spanish"]["detalle"] = "";
	$fieldLabelsdecision_regla["Spanish"]["referencia_respuesta"] = "Referencia Respuesta";
	$fieldToolTipsdecision_regla["Spanish"]["referencia_respuesta"] = "";
	$placeHoldersdecision_regla["Spanish"]["referencia_respuesta"] = "";
	if (count($fieldToolTipsdecision_regla["Spanish"]))
		$tdatadecision_regla[".isUseToolTips"] = true;
}


	$tdatadecision_regla[".NCSearch"] = true;



$tdatadecision_regla[".shortTableName"] = "decision_regla";
$tdatadecision_regla[".nSecOptions"] = 0;

$tdatadecision_regla[".mainTableOwnerID"] = "";
$tdatadecision_regla[".entityType"] = 0;
$tdatadecision_regla[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatadecision_regla[".strOriginalTableName"] = "siap_calculo.decision_regla";

	



$tdatadecision_regla[".showAddInPopup"] = false;

$tdatadecision_regla[".showEditInPopup"] = false;

$tdatadecision_regla[".showViewInPopup"] = false;

$tdatadecision_regla[".listAjax"] = false;
//	temporary
//$tdatadecision_regla[".listAjax"] = false;

	$tdatadecision_regla[".audit"] = false;

	$tdatadecision_regla[".locking"] = false;


$pages = $tdatadecision_regla[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatadecision_regla[".edit"] = true;
	$tdatadecision_regla[".afterEditAction"] = 1;
	$tdatadecision_regla[".closePopupAfterEdit"] = 1;
	$tdatadecision_regla[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatadecision_regla[".add"] = true;
$tdatadecision_regla[".afterAddAction"] = 1;
$tdatadecision_regla[".closePopupAfterAdd"] = 1;
$tdatadecision_regla[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatadecision_regla[".list"] = true;
}



$tdatadecision_regla[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatadecision_regla[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatadecision_regla[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatadecision_regla[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatadecision_regla[".printFriendly"] = true;
}



$tdatadecision_regla[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatadecision_regla[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatadecision_regla[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatadecision_regla[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdatadecision_regla[".ajaxCodeSnippetAdded"] = false;

$tdatadecision_regla[".buttonsAdded"] = false;

$tdatadecision_regla[".addPageEvents"] = false;

// use timepicker for search panel
$tdatadecision_regla[".isUseTimeForSearch"] = false;


$tdatadecision_regla[".badgeColor"] = "8FBC8B";


$tdatadecision_regla[".allSearchFields"] = array();
$tdatadecision_regla[".filterFields"] = array();
$tdatadecision_regla[".requiredSearchFields"] = array();

$tdatadecision_regla[".googleLikeFields"] = array();
$tdatadecision_regla[".googleLikeFields"][] = "version_id";
$tdatadecision_regla[".googleLikeFields"][] = "codigo";
$tdatadecision_regla[".googleLikeFields"][] = "estado";
$tdatadecision_regla[".googleLikeFields"][] = "opcion";
$tdatadecision_regla[".googleLikeFields"][] = "detalle";
$tdatadecision_regla[".googleLikeFields"][] = "referencia_respuesta";



$tdatadecision_regla[".tableType"] = "list";

$tdatadecision_regla[".printerPageOrientation"] = 0;
$tdatadecision_regla[".nPrinterPageScale"] = 100;

$tdatadecision_regla[".nPrinterSplitRecords"] = 40;

$tdatadecision_regla[".geocodingEnabled"] = false;










$tdatadecision_regla[".pageSize"] = 20;

$tdatadecision_regla[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatadecision_regla[".strOrderBy"] = $tstrOrderBy;

$tdatadecision_regla[".orderindexes"] = array();


$tdatadecision_regla[".sqlHead"] = "SELECT version_id,  	codigo,  	estado,  	opcion,  	detalle,  	referencia_respuesta";
$tdatadecision_regla[".sqlFrom"] = "FROM siap_calculo.decision_regla";
$tdatadecision_regla[".sqlWhereExpr"] = "";
$tdatadecision_regla[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatadecision_regla[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatadecision_regla[".arrGroupsPerPage"] = $arrGPP;

$tdatadecision_regla[".highlightSearchResults"] = true;

$tableKeysdecision_regla = array();
$tableKeysdecision_regla[] = "version_id";
$tableKeysdecision_regla[] = "codigo";
$tdatadecision_regla[".Keys"] = $tableKeysdecision_regla;


$tdatadecision_regla[".hideMobileList"] = array();




//	version_id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "version_id";
	$fdata["GoodName"] = "version_id";
	$fdata["ownerTable"] = "siap_calculo.decision_regla";
	$fdata["Label"] = GetFieldLabel("siap_calculo_decision_regla","version_id");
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


	$tdatadecision_regla["version_id"] = $fdata;
		$tdatadecision_regla[".searchableFields"][] = "version_id";
//	codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "codigo";
	$fdata["GoodName"] = "codigo";
	$fdata["ownerTable"] = "siap_calculo.decision_regla";
	$fdata["Label"] = GetFieldLabel("siap_calculo_decision_regla","codigo");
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
	$edata["LookupTable"] = "siap_calculo.regla_definicion";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "codigo";
	$edata["LinkFieldType"] = 201;
	$edata["DisplayField"] = "codigo";

	

	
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


	$tdatadecision_regla["codigo"] = $fdata;
		$tdatadecision_regla[".searchableFields"][] = "codigo";
//	estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "estado";
	$fdata["GoodName"] = "estado";
	$fdata["ownerTable"] = "siap_calculo.decision_regla";
	$fdata["Label"] = GetFieldLabel("siap_calculo_decision_regla","estado");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "estado";

		$fdata["sourceSingle"] = "estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "estado";

	
	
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


	$tdatadecision_regla["estado"] = $fdata;
		$tdatadecision_regla[".searchableFields"][] = "estado";
//	opcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "opcion";
	$fdata["GoodName"] = "opcion";
	$fdata["ownerTable"] = "siap_calculo.decision_regla";
	$fdata["Label"] = GetFieldLabel("siap_calculo_decision_regla","opcion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "opcion";

		$fdata["sourceSingle"] = "opcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "opcion";

	
	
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


	$tdatadecision_regla["opcion"] = $fdata;
		$tdatadecision_regla[".searchableFields"][] = "opcion";
//	detalle
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "detalle";
	$fdata["GoodName"] = "detalle";
	$fdata["ownerTable"] = "siap_calculo.decision_regla";
	$fdata["Label"] = GetFieldLabel("siap_calculo_decision_regla","detalle");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "detalle";

		$fdata["sourceSingle"] = "detalle";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "detalle";

	
	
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


	$tdatadecision_regla["detalle"] = $fdata;
		$tdatadecision_regla[".searchableFields"][] = "detalle";
//	referencia_respuesta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "referencia_respuesta";
	$fdata["GoodName"] = "referencia_respuesta";
	$fdata["ownerTable"] = "siap_calculo.decision_regla";
	$fdata["Label"] = GetFieldLabel("siap_calculo_decision_regla","referencia_respuesta");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "referencia_respuesta";

		$fdata["sourceSingle"] = "referencia_respuesta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "referencia_respuesta";

	
	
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


	$tdatadecision_regla["referencia_respuesta"] = $fdata;
		$tdatadecision_regla[".searchableFields"][] = "referencia_respuesta";


$tables_data["siap_calculo.decision_regla"]=&$tdatadecision_regla;
$field_labels["siap_calculo_decision_regla"] = &$fieldLabelsdecision_regla;
$fieldToolTips["siap_calculo_decision_regla"] = &$fieldToolTipsdecision_regla;
$placeHolders["siap_calculo_decision_regla"] = &$placeHoldersdecision_regla;
$page_titles["siap_calculo_decision_regla"] = &$pageTitlesdecision_regla;


changeTextControlsToDate( "siap_calculo.decision_regla" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["siap_calculo.decision_regla"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["siap_calculo.decision_regla"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="siap_calculo.version_reglas";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="siap_calculo.version_reglas";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "version_reglas";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["siap_calculo.decision_regla"][0] = $masterParams;
				$masterTablesData["siap_calculo.decision_regla"][0]["masterKeys"] = array();
	$masterTablesData["siap_calculo.decision_regla"][0]["masterKeys"][]="id";
				$masterTablesData["siap_calculo.decision_regla"][0]["detailKeys"] = array();
	$masterTablesData["siap_calculo.decision_regla"][0]["detailKeys"][]="version_id";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="siap_calculo.regla_definicion";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="siap_calculo.regla_definicion";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "regla_definicion";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["siap_calculo.decision_regla"][1] = $masterParams;
				$masterTablesData["siap_calculo.decision_regla"][1]["masterKeys"] = array();
	$masterTablesData["siap_calculo.decision_regla"][1]["masterKeys"][]="codigo";
				$masterTablesData["siap_calculo.decision_regla"][1]["detailKeys"] = array();
	$masterTablesData["siap_calculo.decision_regla"][1]["detailKeys"][]="codigo";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_decision_regla()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "version_id,  	codigo,  	estado,  	opcion,  	detalle,  	referencia_respuesta";
$proto0["m_strFrom"] = "FROM siap_calculo.decision_regla";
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
	"m_strTable" => "siap_calculo.decision_regla",
	"m_srcTableName" => "siap_calculo.decision_regla"
));

$proto6["m_sql"] = "version_id";
$proto6["m_srcTableName"] = "siap_calculo.decision_regla";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "codigo",
	"m_strTable" => "siap_calculo.decision_regla",
	"m_srcTableName" => "siap_calculo.decision_regla"
));

$proto8["m_sql"] = "codigo";
$proto8["m_srcTableName"] = "siap_calculo.decision_regla";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "estado",
	"m_strTable" => "siap_calculo.decision_regla",
	"m_srcTableName" => "siap_calculo.decision_regla"
));

$proto10["m_sql"] = "estado";
$proto10["m_srcTableName"] = "siap_calculo.decision_regla";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "opcion",
	"m_strTable" => "siap_calculo.decision_regla",
	"m_srcTableName" => "siap_calculo.decision_regla"
));

$proto12["m_sql"] = "opcion";
$proto12["m_srcTableName"] = "siap_calculo.decision_regla";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "detalle",
	"m_strTable" => "siap_calculo.decision_regla",
	"m_srcTableName" => "siap_calculo.decision_regla"
));

$proto14["m_sql"] = "detalle";
$proto14["m_srcTableName"] = "siap_calculo.decision_regla";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "referencia_respuesta",
	"m_strTable" => "siap_calculo.decision_regla",
	"m_srcTableName" => "siap_calculo.decision_regla"
));

$proto16["m_sql"] = "referencia_respuesta";
$proto16["m_srcTableName"] = "siap_calculo.decision_regla";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto18=array();
$proto18["m_link"] = "SQLL_MAIN";
			$proto19=array();
$proto19["m_strName"] = "siap_calculo.decision_regla";
$proto19["m_srcTableName"] = "siap_calculo.decision_regla";
$proto19["m_columns"] = array();
$proto19["m_columns"][] = "version_id";
$proto19["m_columns"][] = "codigo";
$proto19["m_columns"][] = "estado";
$proto19["m_columns"][] = "opcion";
$proto19["m_columns"][] = "detalle";
$proto19["m_columns"][] = "referencia_respuesta";
$obj = new SQLTable($proto19);

$proto18["m_table"] = $obj;
$proto18["m_sql"] = "siap_calculo.decision_regla";
$proto18["m_alias"] = "";
$proto18["m_srcTableName"] = "siap_calculo.decision_regla";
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
$proto0["m_srcTableName"]="siap_calculo.decision_regla";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_decision_regla = createSqlQuery_decision_regla();


	
		;

						

$tdatadecision_regla[".sqlquery"] = $queryData_decision_regla;



include_once(getabspath("include/decision_regla_events.php"));
$tdatadecision_regla[".hasEvents"] = true;

?>