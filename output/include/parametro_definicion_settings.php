<?php
$tdataparametro_definicion = array();
$tdataparametro_definicion[".searchableFields"] = array();
$tdataparametro_definicion[".ShortName"] = "parametro_definicion";
$tdataparametro_definicion[".OwnerID"] = "";
$tdataparametro_definicion[".OriginalTable"] = "siap_calculo.parametro_definicion";


$tdataparametro_definicion[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataparametro_definicion[".originalPagesByType"] = $tdataparametro_definicion[".pagesByType"];
$tdataparametro_definicion[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataparametro_definicion[".originalPages"] = $tdataparametro_definicion[".pages"];
$tdataparametro_definicion[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataparametro_definicion[".originalDefaultPages"] = $tdataparametro_definicion[".defaultPages"];

//	field labels
$fieldLabelsparametro_definicion = array();
$fieldToolTipsparametro_definicion = array();
$pageTitlesparametro_definicion = array();
$placeHoldersparametro_definicion = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsparametro_definicion["Spanish"] = array();
	$fieldToolTipsparametro_definicion["Spanish"] = array();
	$placeHoldersparametro_definicion["Spanish"] = array();
	$pageTitlesparametro_definicion["Spanish"] = array();
	$fieldLabelsparametro_definicion["Spanish"]["codigo"] = "Codigo";
	$fieldToolTipsparametro_definicion["Spanish"]["codigo"] = "";
	$placeHoldersparametro_definicion["Spanish"]["codigo"] = "";
	$fieldLabelsparametro_definicion["Spanish"]["descripcion"] = "Descripcion";
	$fieldToolTipsparametro_definicion["Spanish"]["descripcion"] = "";
	$placeHoldersparametro_definicion["Spanish"]["descripcion"] = "";
	$fieldLabelsparametro_definicion["Spanish"]["tipo"] = "Tipo";
	$fieldToolTipsparametro_definicion["Spanish"]["tipo"] = "";
	$placeHoldersparametro_definicion["Spanish"]["tipo"] = "";
	$fieldLabelsparametro_definicion["Spanish"]["unidad"] = "Unidad";
	$fieldToolTipsparametro_definicion["Spanish"]["unidad"] = "";
	$placeHoldersparametro_definicion["Spanish"]["unidad"] = "";
	$fieldLabelsparametro_definicion["Spanish"]["obligatorio"] = "Obligatorio";
	$fieldToolTipsparametro_definicion["Spanish"]["obligatorio"] = "";
	$placeHoldersparametro_definicion["Spanish"]["obligatorio"] = "";
	$fieldLabelsparametro_definicion["Spanish"]["editable_rrhh"] = "Editable Rrhh";
	$fieldToolTipsparametro_definicion["Spanish"]["editable_rrhh"] = "";
	$placeHoldersparametro_definicion["Spanish"]["editable_rrhh"] = "";
	if (count($fieldToolTipsparametro_definicion["Spanish"]))
		$tdataparametro_definicion[".isUseToolTips"] = true;
}


	$tdataparametro_definicion[".NCSearch"] = true;



$tdataparametro_definicion[".shortTableName"] = "parametro_definicion";
$tdataparametro_definicion[".nSecOptions"] = 0;

$tdataparametro_definicion[".mainTableOwnerID"] = "";
$tdataparametro_definicion[".entityType"] = 0;
$tdataparametro_definicion[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataparametro_definicion[".strOriginalTableName"] = "siap_calculo.parametro_definicion";

	



$tdataparametro_definicion[".showAddInPopup"] = false;

$tdataparametro_definicion[".showEditInPopup"] = false;

$tdataparametro_definicion[".showViewInPopup"] = false;

$tdataparametro_definicion[".listAjax"] = false;
//	temporary
//$tdataparametro_definicion[".listAjax"] = false;

	$tdataparametro_definicion[".audit"] = false;

	$tdataparametro_definicion[".locking"] = false;


$pages = $tdataparametro_definicion[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataparametro_definicion[".edit"] = true;
	$tdataparametro_definicion[".afterEditAction"] = 1;
	$tdataparametro_definicion[".closePopupAfterEdit"] = 1;
	$tdataparametro_definicion[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataparametro_definicion[".add"] = true;
$tdataparametro_definicion[".afterAddAction"] = 1;
$tdataparametro_definicion[".closePopupAfterAdd"] = 1;
$tdataparametro_definicion[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataparametro_definicion[".list"] = true;
}



$tdataparametro_definicion[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataparametro_definicion[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataparametro_definicion[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataparametro_definicion[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataparametro_definicion[".printFriendly"] = true;
}



$tdataparametro_definicion[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataparametro_definicion[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataparametro_definicion[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataparametro_definicion[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataparametro_definicion[".ajaxCodeSnippetAdded"] = false;

$tdataparametro_definicion[".buttonsAdded"] = false;

$tdataparametro_definicion[".addPageEvents"] = false;

// use timepicker for search panel
$tdataparametro_definicion[".isUseTimeForSearch"] = false;


$tdataparametro_definicion[".badgeColor"] = "CD5C5C";


$tdataparametro_definicion[".allSearchFields"] = array();
$tdataparametro_definicion[".filterFields"] = array();
$tdataparametro_definicion[".requiredSearchFields"] = array();

$tdataparametro_definicion[".googleLikeFields"] = array();
$tdataparametro_definicion[".googleLikeFields"][] = "codigo";
$tdataparametro_definicion[".googleLikeFields"][] = "descripcion";
$tdataparametro_definicion[".googleLikeFields"][] = "tipo";
$tdataparametro_definicion[".googleLikeFields"][] = "unidad";
$tdataparametro_definicion[".googleLikeFields"][] = "obligatorio";
$tdataparametro_definicion[".googleLikeFields"][] = "editable_rrhh";



$tdataparametro_definicion[".tableType"] = "list";

$tdataparametro_definicion[".printerPageOrientation"] = 0;
$tdataparametro_definicion[".nPrinterPageScale"] = 100;

$tdataparametro_definicion[".nPrinterSplitRecords"] = 40;

$tdataparametro_definicion[".geocodingEnabled"] = false;










$tdataparametro_definicion[".pageSize"] = 20;

$tdataparametro_definicion[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataparametro_definicion[".strOrderBy"] = $tstrOrderBy;

$tdataparametro_definicion[".orderindexes"] = array();


$tdataparametro_definicion[".sqlHead"] = "SELECT codigo,  	descripcion,  	tipo,  	unidad,  	obligatorio,  	editable_rrhh";
$tdataparametro_definicion[".sqlFrom"] = "FROM siap_calculo.parametro_definicion";
$tdataparametro_definicion[".sqlWhereExpr"] = "";
$tdataparametro_definicion[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataparametro_definicion[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataparametro_definicion[".arrGroupsPerPage"] = $arrGPP;

$tdataparametro_definicion[".highlightSearchResults"] = true;

$tableKeysparametro_definicion = array();
$tableKeysparametro_definicion[] = "codigo";
$tdataparametro_definicion[".Keys"] = $tableKeysparametro_definicion;


$tdataparametro_definicion[".hideMobileList"] = array();




//	codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "codigo";
	$fdata["GoodName"] = "codigo";
	$fdata["ownerTable"] = "siap_calculo.parametro_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_parametro_definicion","codigo");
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


	$tdataparametro_definicion["codigo"] = $fdata;
		$tdataparametro_definicion[".searchableFields"][] = "codigo";
//	descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "descripcion";
	$fdata["GoodName"] = "descripcion";
	$fdata["ownerTable"] = "siap_calculo.parametro_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_parametro_definicion","descripcion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "descripcion";

		$fdata["sourceSingle"] = "descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "descripcion";

	
	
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


	$tdataparametro_definicion["descripcion"] = $fdata;
		$tdataparametro_definicion[".searchableFields"][] = "descripcion";
//	tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tipo";
	$fdata["GoodName"] = "tipo";
	$fdata["ownerTable"] = "siap_calculo.parametro_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_parametro_definicion","tipo");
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


	$tdataparametro_definicion["tipo"] = $fdata;
		$tdataparametro_definicion[".searchableFields"][] = "tipo";
//	unidad
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "unidad";
	$fdata["GoodName"] = "unidad";
	$fdata["ownerTable"] = "siap_calculo.parametro_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_parametro_definicion","unidad");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "unidad";

		$fdata["sourceSingle"] = "unidad";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "unidad";

	
	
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


	$tdataparametro_definicion["unidad"] = $fdata;
		$tdataparametro_definicion[".searchableFields"][] = "unidad";
//	obligatorio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "obligatorio";
	$fdata["GoodName"] = "obligatorio";
	$fdata["ownerTable"] = "siap_calculo.parametro_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_parametro_definicion","obligatorio");
	$fdata["FieldType"] = 11;


	
	
			

		$fdata["strField"] = "obligatorio";

		$fdata["sourceSingle"] = "obligatorio";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obligatorio";

	
	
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


	$tdataparametro_definicion["obligatorio"] = $fdata;
		$tdataparametro_definicion[".searchableFields"][] = "obligatorio";
//	editable_rrhh
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "editable_rrhh";
	$fdata["GoodName"] = "editable_rrhh";
	$fdata["ownerTable"] = "siap_calculo.parametro_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_parametro_definicion","editable_rrhh");
	$fdata["FieldType"] = 11;


	
	
			

		$fdata["strField"] = "editable_rrhh";

		$fdata["sourceSingle"] = "editable_rrhh";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "editable_rrhh";

	
	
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


	$tdataparametro_definicion["editable_rrhh"] = $fdata;
		$tdataparametro_definicion[".searchableFields"][] = "editable_rrhh";


$tables_data["siap_calculo.parametro_definicion"]=&$tdataparametro_definicion;
$field_labels["siap_calculo_parametro_definicion"] = &$fieldLabelsparametro_definicion;
$fieldToolTips["siap_calculo_parametro_definicion"] = &$fieldToolTipsparametro_definicion;
$placeHolders["siap_calculo_parametro_definicion"] = &$placeHoldersparametro_definicion;
$page_titles["siap_calculo_parametro_definicion"] = &$pageTitlesparametro_definicion;


changeTextControlsToDate( "siap_calculo.parametro_definicion" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["siap_calculo.parametro_definicion"] = array();
//	siap_calculo.valor_parametro
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="siap_calculo.valor_parametro";
		$detailsParam["dOriginalTable"] = "siap_calculo.valor_parametro";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "valor_parametro";
	$detailsParam["dCaptionTable"] = GetTableCaption("siap_calculo_valor_parametro");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex] = $detailsParam;

	
		$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["masterKeys"][]="codigo";

	$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["masterKeys"][]="tipo";

	$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["masterKeys"][]="codigo";

	$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["masterKeys"][]="tipo";

				$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["detailKeys"][]="codigo";

		
	$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["detailKeys"][]="codigo";

		
	$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["detailKeys"][]="tipo";

		
	$detailsTablesData["siap_calculo.parametro_definicion"][$dIndex]["detailKeys"][]="tipo";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["siap_calculo.parametro_definicion"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_parametro_definicion()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "codigo,  	descripcion,  	tipo,  	unidad,  	obligatorio,  	editable_rrhh";
$proto0["m_strFrom"] = "FROM siap_calculo.parametro_definicion";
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
	"m_strName" => "codigo",
	"m_strTable" => "siap_calculo.parametro_definicion",
	"m_srcTableName" => "siap_calculo.parametro_definicion"
));

$proto6["m_sql"] = "codigo";
$proto6["m_srcTableName"] = "siap_calculo.parametro_definicion";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "descripcion",
	"m_strTable" => "siap_calculo.parametro_definicion",
	"m_srcTableName" => "siap_calculo.parametro_definicion"
));

$proto8["m_sql"] = "descripcion";
$proto8["m_srcTableName"] = "siap_calculo.parametro_definicion";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tipo",
	"m_strTable" => "siap_calculo.parametro_definicion",
	"m_srcTableName" => "siap_calculo.parametro_definicion"
));

$proto10["m_sql"] = "tipo";
$proto10["m_srcTableName"] = "siap_calculo.parametro_definicion";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "unidad",
	"m_strTable" => "siap_calculo.parametro_definicion",
	"m_srcTableName" => "siap_calculo.parametro_definicion"
));

$proto12["m_sql"] = "unidad";
$proto12["m_srcTableName"] = "siap_calculo.parametro_definicion";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "obligatorio",
	"m_strTable" => "siap_calculo.parametro_definicion",
	"m_srcTableName" => "siap_calculo.parametro_definicion"
));

$proto14["m_sql"] = "obligatorio";
$proto14["m_srcTableName"] = "siap_calculo.parametro_definicion";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "editable_rrhh",
	"m_strTable" => "siap_calculo.parametro_definicion",
	"m_srcTableName" => "siap_calculo.parametro_definicion"
));

$proto16["m_sql"] = "editable_rrhh";
$proto16["m_srcTableName"] = "siap_calculo.parametro_definicion";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto18=array();
$proto18["m_link"] = "SQLL_MAIN";
			$proto19=array();
$proto19["m_strName"] = "siap_calculo.parametro_definicion";
$proto19["m_srcTableName"] = "siap_calculo.parametro_definicion";
$proto19["m_columns"] = array();
$proto19["m_columns"][] = "codigo";
$proto19["m_columns"][] = "descripcion";
$proto19["m_columns"][] = "tipo";
$proto19["m_columns"][] = "unidad";
$proto19["m_columns"][] = "obligatorio";
$proto19["m_columns"][] = "editable_rrhh";
$obj = new SQLTable($proto19);

$proto18["m_table"] = $obj;
$proto18["m_sql"] = "siap_calculo.parametro_definicion";
$proto18["m_alias"] = "";
$proto18["m_srcTableName"] = "siap_calculo.parametro_definicion";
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
$proto0["m_srcTableName"]="siap_calculo.parametro_definicion";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_parametro_definicion = createSqlQuery_parametro_definicion();


	
		;

						

$tdataparametro_definicion[".sqlquery"] = $queryData_parametro_definicion;



$tdataparametro_definicion[".hasEvents"] = false;

?>