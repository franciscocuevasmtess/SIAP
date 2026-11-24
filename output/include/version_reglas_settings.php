<?php
$tdataversion_reglas = array();
$tdataversion_reglas[".searchableFields"] = array();
$tdataversion_reglas[".ShortName"] = "version_reglas";
$tdataversion_reglas[".OwnerID"] = "";
$tdataversion_reglas[".OriginalTable"] = "siap_calculo.version_reglas";


$tdataversion_reglas[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataversion_reglas[".originalPagesByType"] = $tdataversion_reglas[".pagesByType"];
$tdataversion_reglas[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataversion_reglas[".originalPages"] = $tdataversion_reglas[".pages"];
$tdataversion_reglas[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataversion_reglas[".originalDefaultPages"] = $tdataversion_reglas[".defaultPages"];

//	field labels
$fieldLabelsversion_reglas = array();
$fieldToolTipsversion_reglas = array();
$pageTitlesversion_reglas = array();
$placeHoldersversion_reglas = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsversion_reglas["Spanish"] = array();
	$fieldToolTipsversion_reglas["Spanish"] = array();
	$placeHoldersversion_reglas["Spanish"] = array();
	$pageTitlesversion_reglas["Spanish"] = array();
	$fieldLabelsversion_reglas["Spanish"]["id"] = "Id";
	$fieldToolTipsversion_reglas["Spanish"]["id"] = "";
	$placeHoldersversion_reglas["Spanish"]["id"] = "";
	$fieldLabelsversion_reglas["Spanish"]["nombre"] = "Nombre";
	$fieldToolTipsversion_reglas["Spanish"]["nombre"] = "";
	$placeHoldersversion_reglas["Spanish"]["nombre"] = "";
	$fieldLabelsversion_reglas["Spanish"]["estado"] = "Estado";
	$fieldToolTipsversion_reglas["Spanish"]["estado"] = "";
	$placeHoldersversion_reglas["Spanish"]["estado"] = "";
	$fieldLabelsversion_reglas["Spanish"]["motor_codigo"] = "Motor Codigo";
	$fieldToolTipsversion_reglas["Spanish"]["motor_codigo"] = "";
	$placeHoldersversion_reglas["Spanish"]["motor_codigo"] = "";
	$fieldLabelsversion_reglas["Spanish"]["motor_sha256"] = "Motor Sha256";
	$fieldToolTipsversion_reglas["Spanish"]["motor_sha256"] = "";
	$placeHoldersversion_reglas["Spanish"]["motor_sha256"] = "";
	$fieldLabelsversion_reglas["Spanish"]["contenido_sha256"] = "Contenido Sha256";
	$fieldToolTipsversion_reglas["Spanish"]["contenido_sha256"] = "";
	$placeHoldersversion_reglas["Spanish"]["contenido_sha256"] = "";
	$fieldLabelsversion_reglas["Spanish"]["referencia_aprobacion"] = "Referencia Aprobacion";
	$fieldToolTipsversion_reglas["Spanish"]["referencia_aprobacion"] = "";
	$placeHoldersversion_reglas["Spanish"]["referencia_aprobacion"] = "";
	$fieldLabelsversion_reglas["Spanish"]["creada_por"] = "Creada Por";
	$fieldToolTipsversion_reglas["Spanish"]["creada_por"] = "";
	$placeHoldersversion_reglas["Spanish"]["creada_por"] = "";
	$fieldLabelsversion_reglas["Spanish"]["creada_en"] = "Creada En";
	$fieldToolTipsversion_reglas["Spanish"]["creada_en"] = "";
	$placeHoldersversion_reglas["Spanish"]["creada_en"] = "";
	$fieldLabelsversion_reglas["Spanish"]["publicada_en"] = "Publicada En";
	$fieldToolTipsversion_reglas["Spanish"]["publicada_en"] = "";
	$placeHoldersversion_reglas["Spanish"]["publicada_en"] = "";
	if (count($fieldToolTipsversion_reglas["Spanish"]))
		$tdataversion_reglas[".isUseToolTips"] = true;
}


	$tdataversion_reglas[".NCSearch"] = true;



$tdataversion_reglas[".shortTableName"] = "version_reglas";
$tdataversion_reglas[".nSecOptions"] = 0;

$tdataversion_reglas[".mainTableOwnerID"] = "";
$tdataversion_reglas[".entityType"] = 0;
$tdataversion_reglas[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataversion_reglas[".strOriginalTableName"] = "siap_calculo.version_reglas";

	



$tdataversion_reglas[".showAddInPopup"] = false;

$tdataversion_reglas[".showEditInPopup"] = false;

$tdataversion_reglas[".showViewInPopup"] = false;

$tdataversion_reglas[".listAjax"] = false;
//	temporary
//$tdataversion_reglas[".listAjax"] = false;

	$tdataversion_reglas[".audit"] = false;

	$tdataversion_reglas[".locking"] = false;


$pages = $tdataversion_reglas[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataversion_reglas[".edit"] = true;
	$tdataversion_reglas[".afterEditAction"] = 1;
	$tdataversion_reglas[".closePopupAfterEdit"] = 1;
	$tdataversion_reglas[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataversion_reglas[".add"] = true;
$tdataversion_reglas[".afterAddAction"] = 1;
$tdataversion_reglas[".closePopupAfterAdd"] = 1;
$tdataversion_reglas[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataversion_reglas[".list"] = true;
}



$tdataversion_reglas[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataversion_reglas[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataversion_reglas[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataversion_reglas[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataversion_reglas[".printFriendly"] = true;
}



$tdataversion_reglas[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataversion_reglas[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataversion_reglas[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataversion_reglas[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataversion_reglas[".ajaxCodeSnippetAdded"] = false;

$tdataversion_reglas[".buttonsAdded"] = false;

$tdataversion_reglas[".addPageEvents"] = false;

// use timepicker for search panel
$tdataversion_reglas[".isUseTimeForSearch"] = false;


$tdataversion_reglas[".badgeColor"] = "DB7093";


$tdataversion_reglas[".allSearchFields"] = array();
$tdataversion_reglas[".filterFields"] = array();
$tdataversion_reglas[".requiredSearchFields"] = array();

$tdataversion_reglas[".googleLikeFields"] = array();
$tdataversion_reglas[".googleLikeFields"][] = "id";
$tdataversion_reglas[".googleLikeFields"][] = "nombre";
$tdataversion_reglas[".googleLikeFields"][] = "estado";
$tdataversion_reglas[".googleLikeFields"][] = "motor_codigo";
$tdataversion_reglas[".googleLikeFields"][] = "motor_sha256";
$tdataversion_reglas[".googleLikeFields"][] = "contenido_sha256";
$tdataversion_reglas[".googleLikeFields"][] = "referencia_aprobacion";
$tdataversion_reglas[".googleLikeFields"][] = "creada_por";
$tdataversion_reglas[".googleLikeFields"][] = "creada_en";
$tdataversion_reglas[".googleLikeFields"][] = "publicada_en";



$tdataversion_reglas[".tableType"] = "list";

$tdataversion_reglas[".printerPageOrientation"] = 0;
$tdataversion_reglas[".nPrinterPageScale"] = 100;

$tdataversion_reglas[".nPrinterSplitRecords"] = 40;

$tdataversion_reglas[".geocodingEnabled"] = false;










$tdataversion_reglas[".pageSize"] = 20;

$tdataversion_reglas[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataversion_reglas[".strOrderBy"] = $tstrOrderBy;

$tdataversion_reglas[".orderindexes"] = array();


$tdataversion_reglas[".sqlHead"] = "SELECT id,  	nombre,  	estado,  	motor_codigo,  	motor_sha256,  	contenido_sha256,  	referencia_aprobacion,  	creada_por,  	creada_en,  	publicada_en";
$tdataversion_reglas[".sqlFrom"] = "FROM siap_calculo.version_reglas";
$tdataversion_reglas[".sqlWhereExpr"] = "";
$tdataversion_reglas[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataversion_reglas[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataversion_reglas[".arrGroupsPerPage"] = $arrGPP;

$tdataversion_reglas[".highlightSearchResults"] = true;

$tableKeysversion_reglas = array();
$tableKeysversion_reglas[] = "id";
$tdataversion_reglas[".Keys"] = $tableKeysversion_reglas;


$tdataversion_reglas[".hideMobileList"] = array();




//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","id");
	$fdata["FieldType"] = 20;


	
	
			

		$fdata["strField"] = "id";

		$fdata["sourceSingle"] = "id";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "id";

	
	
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


	$tdataversion_reglas["id"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "id";
//	nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "nombre";
	$fdata["GoodName"] = "nombre";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","nombre");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "nombre";

		$fdata["sourceSingle"] = "nombre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "nombre";

	
	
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


	$tdataversion_reglas["nombre"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "nombre";
//	estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "estado";
	$fdata["GoodName"] = "estado";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","estado");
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


	$tdataversion_reglas["estado"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "estado";
//	motor_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "motor_codigo";
	$fdata["GoodName"] = "motor_codigo";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","motor_codigo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "motor_codigo";

		$fdata["sourceSingle"] = "motor_codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "motor_codigo";

	
	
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


	$tdataversion_reglas["motor_codigo"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "motor_codigo";
//	motor_sha256
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "motor_sha256";
	$fdata["GoodName"] = "motor_sha256";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","motor_sha256");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "motor_sha256";

		$fdata["sourceSingle"] = "motor_sha256";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "motor_sha256";

	
	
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


	$tdataversion_reglas["motor_sha256"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "motor_sha256";
//	contenido_sha256
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "contenido_sha256";
	$fdata["GoodName"] = "contenido_sha256";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","contenido_sha256");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "contenido_sha256";

		$fdata["sourceSingle"] = "contenido_sha256";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "contenido_sha256";

	
	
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


	$tdataversion_reglas["contenido_sha256"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "contenido_sha256";
//	referencia_aprobacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "referencia_aprobacion";
	$fdata["GoodName"] = "referencia_aprobacion";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","referencia_aprobacion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "referencia_aprobacion";

		$fdata["sourceSingle"] = "referencia_aprobacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "referencia_aprobacion";

	
	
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


	$tdataversion_reglas["referencia_aprobacion"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "referencia_aprobacion";
//	creada_por
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "creada_por";
	$fdata["GoodName"] = "creada_por";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","creada_por");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "creada_por";

		$fdata["sourceSingle"] = "creada_por";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "creada_por";

	
	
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


	$tdataversion_reglas["creada_por"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "creada_por";
//	creada_en
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "creada_en";
	$fdata["GoodName"] = "creada_en";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","creada_en");
	$fdata["FieldType"] = 135;


	
	
			

		$fdata["strField"] = "creada_en";

		$fdata["sourceSingle"] = "creada_en";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "creada_en";

	
	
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


	$tdataversion_reglas["creada_en"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "creada_en";
//	publicada_en
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "publicada_en";
	$fdata["GoodName"] = "publicada_en";
	$fdata["ownerTable"] = "siap_calculo.version_reglas";
	$fdata["Label"] = GetFieldLabel("siap_calculo_version_reglas","publicada_en");
	$fdata["FieldType"] = 135;


	
	
			

		$fdata["strField"] = "publicada_en";

		$fdata["sourceSingle"] = "publicada_en";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "publicada_en";

	
	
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


	$tdataversion_reglas["publicada_en"] = $fdata;
		$tdataversion_reglas[".searchableFields"][] = "publicada_en";


$tables_data["siap_calculo.version_reglas"]=&$tdataversion_reglas;
$field_labels["siap_calculo_version_reglas"] = &$fieldLabelsversion_reglas;
$fieldToolTips["siap_calculo_version_reglas"] = &$fieldToolTipsversion_reglas;
$placeHolders["siap_calculo_version_reglas"] = &$placeHoldersversion_reglas;
$page_titles["siap_calculo_version_reglas"] = &$pageTitlesversion_reglas;


changeTextControlsToDate( "siap_calculo.version_reglas" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["siap_calculo.version_reglas"] = array();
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


		
	$detailsTablesData["siap_calculo.version_reglas"][$dIndex] = $detailsParam;

	
		$detailsTablesData["siap_calculo.version_reglas"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["siap_calculo.version_reglas"][$dIndex]["masterKeys"][]="id";

				$detailsTablesData["siap_calculo.version_reglas"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["siap_calculo.version_reglas"][$dIndex]["detailKeys"][]="version_id";
//	siap_calculo.decision_regla
	
	

		$dIndex = 1;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="siap_calculo.decision_regla";
		$detailsParam["dOriginalTable"] = "siap_calculo.decision_regla";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "decision_regla";
	$detailsParam["dCaptionTable"] = GetTableCaption("siap_calculo_decision_regla");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["siap_calculo.version_reglas"][$dIndex] = $detailsParam;

	
		$detailsTablesData["siap_calculo.version_reglas"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["siap_calculo.version_reglas"][$dIndex]["masterKeys"][]="id";

				$detailsTablesData["siap_calculo.version_reglas"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["siap_calculo.version_reglas"][$dIndex]["detailKeys"][]="version_id";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["siap_calculo.version_reglas"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_version_reglas()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "id,  	nombre,  	estado,  	motor_codigo,  	motor_sha256,  	contenido_sha256,  	referencia_aprobacion,  	creada_por,  	creada_en,  	publicada_en";
$proto0["m_strFrom"] = "FROM siap_calculo.version_reglas";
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
	"m_strName" => "id",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto6["m_sql"] = "id";
$proto6["m_srcTableName"] = "siap_calculo.version_reglas";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "nombre",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto8["m_sql"] = "nombre";
$proto8["m_srcTableName"] = "siap_calculo.version_reglas";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "estado",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto10["m_sql"] = "estado";
$proto10["m_srcTableName"] = "siap_calculo.version_reglas";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "motor_codigo",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto12["m_sql"] = "motor_codigo";
$proto12["m_srcTableName"] = "siap_calculo.version_reglas";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "motor_sha256",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto14["m_sql"] = "motor_sha256";
$proto14["m_srcTableName"] = "siap_calculo.version_reglas";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "contenido_sha256",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto16["m_sql"] = "contenido_sha256";
$proto16["m_srcTableName"] = "siap_calculo.version_reglas";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "referencia_aprobacion",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto18["m_sql"] = "referencia_aprobacion";
$proto18["m_srcTableName"] = "siap_calculo.version_reglas";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "creada_por",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto20["m_sql"] = "creada_por";
$proto20["m_srcTableName"] = "siap_calculo.version_reglas";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "creada_en",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto22["m_sql"] = "creada_en";
$proto22["m_srcTableName"] = "siap_calculo.version_reglas";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "publicada_en",
	"m_strTable" => "siap_calculo.version_reglas",
	"m_srcTableName" => "siap_calculo.version_reglas"
));

$proto24["m_sql"] = "publicada_en";
$proto24["m_srcTableName"] = "siap_calculo.version_reglas";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto26=array();
$proto26["m_link"] = "SQLL_MAIN";
			$proto27=array();
$proto27["m_strName"] = "siap_calculo.version_reglas";
$proto27["m_srcTableName"] = "siap_calculo.version_reglas";
$proto27["m_columns"] = array();
$proto27["m_columns"][] = "id";
$proto27["m_columns"][] = "nombre";
$proto27["m_columns"][] = "estado";
$proto27["m_columns"][] = "motor_codigo";
$proto27["m_columns"][] = "motor_sha256";
$proto27["m_columns"][] = "contenido_sha256";
$proto27["m_columns"][] = "referencia_aprobacion";
$proto27["m_columns"][] = "creada_por";
$proto27["m_columns"][] = "creada_en";
$proto27["m_columns"][] = "publicada_en";
$obj = new SQLTable($proto27);

$proto26["m_table"] = $obj;
$proto26["m_sql"] = "siap_calculo.version_reglas";
$proto26["m_alias"] = "";
$proto26["m_srcTableName"] = "siap_calculo.version_reglas";
$proto28=array();
$proto28["m_sql"] = "";
$proto28["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto28["m_column"]=$obj;
$proto28["m_contained"] = array();
$proto28["m_strCase"] = "";
$proto28["m_havingmode"] = false;
$proto28["m_inBrackets"] = false;
$proto28["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto28);

$proto26["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto26);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="siap_calculo.version_reglas";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_version_reglas = createSqlQuery_version_reglas();


	
		;

										

$tdataversion_reglas[".sqlquery"] = $queryData_version_reglas;



include_once(getabspath("include/version_reglas_events.php"));
$tdataversion_reglas[".hasEvents"] = true;

?>