<?php
$tdatadesignaciones1 = array();
$tdatadesignaciones1[".searchableFields"] = array();
$tdatadesignaciones1[".ShortName"] = "designaciones1";
$tdatadesignaciones1[".OwnerID"] = "";
$tdatadesignaciones1[".OriginalTable"] = "public.designaciones";


$tdatadesignaciones1[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatadesignaciones1[".originalPagesByType"] = $tdatadesignaciones1[".pagesByType"];
$tdatadesignaciones1[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatadesignaciones1[".originalPages"] = $tdatadesignaciones1[".pages"];
$tdatadesignaciones1[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatadesignaciones1[".originalDefaultPages"] = $tdatadesignaciones1[".defaultPages"];

//	field labels
$fieldLabelsdesignaciones1 = array();
$fieldToolTipsdesignaciones1 = array();
$pageTitlesdesignaciones1 = array();
$placeHoldersdesignaciones1 = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsdesignaciones1["Spanish"] = array();
	$fieldToolTipsdesignaciones1["Spanish"] = array();
	$placeHoldersdesignaciones1["Spanish"] = array();
	$pageTitlesdesignaciones1["Spanish"] = array();
	$fieldLabelsdesignaciones1["Spanish"]["des_cod"] = "Des Cod";
	$fieldToolTipsdesignaciones1["Spanish"]["des_cod"] = "";
	$placeHoldersdesignaciones1["Spanish"]["des_cod"] = "";
	$fieldLabelsdesignaciones1["Spanish"]["des_cod_personal"] = "Funcionario";
	$fieldToolTipsdesignaciones1["Spanish"]["des_cod_personal"] = "";
	$placeHoldersdesignaciones1["Spanish"]["des_cod_personal"] = "";
	$fieldLabelsdesignaciones1["Spanish"]["des_descripcion"] = "Descripción";
	$fieldToolTipsdesignaciones1["Spanish"]["des_descripcion"] = "";
	$placeHoldersdesignaciones1["Spanish"]["des_descripcion"] = "";
	$fieldLabelsdesignaciones1["Spanish"]["des_archivo"] = "Documento";
	$fieldToolTipsdesignaciones1["Spanish"]["des_archivo"] = "";
	$placeHoldersdesignaciones1["Spanish"]["des_archivo"] = "";
	$fieldLabelsdesignaciones1["Spanish"]["des_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsdesignaciones1["Spanish"]["des_fecha_desde"] = "";
	$placeHoldersdesignaciones1["Spanish"]["des_fecha_desde"] = "";
	$fieldLabelsdesignaciones1["Spanish"]["des_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsdesignaciones1["Spanish"]["des_fecha_hasta"] = "";
	$placeHoldersdesignaciones1["Spanish"]["des_fecha_hasta"] = "";
	$fieldLabelsdesignaciones1["Spanish"]["des_estado"] = "Estado";
	$fieldToolTipsdesignaciones1["Spanish"]["des_estado"] = "";
	$placeHoldersdesignaciones1["Spanish"]["des_estado"] = "";
	$fieldLabelsdesignaciones1["Spanish"]["des_cod_cargo"] = "Cargo";
	$fieldToolTipsdesignaciones1["Spanish"]["des_cod_cargo"] = "";
	$placeHoldersdesignaciones1["Spanish"]["des_cod_cargo"] = "";
	if (count($fieldToolTipsdesignaciones1["Spanish"]))
		$tdatadesignaciones1[".isUseToolTips"] = true;
}


	$tdatadesignaciones1[".NCSearch"] = true;



$tdatadesignaciones1[".shortTableName"] = "designaciones1";
$tdatadesignaciones1[".nSecOptions"] = 0;

$tdatadesignaciones1[".mainTableOwnerID"] = "";
$tdatadesignaciones1[".entityType"] = 1;
$tdatadesignaciones1[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatadesignaciones1[".strOriginalTableName"] = "public.designaciones";

	



$tdatadesignaciones1[".showAddInPopup"] = false;

$tdatadesignaciones1[".showEditInPopup"] = false;

$tdatadesignaciones1[".showViewInPopup"] = false;

$tdatadesignaciones1[".listAjax"] = false;
//	temporary
//$tdatadesignaciones1[".listAjax"] = false;

	$tdatadesignaciones1[".audit"] = true;

	$tdatadesignaciones1[".locking"] = false;


$pages = $tdatadesignaciones1[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatadesignaciones1[".edit"] = true;
	$tdatadesignaciones1[".afterEditAction"] = 1;
	$tdatadesignaciones1[".closePopupAfterEdit"] = 1;
	$tdatadesignaciones1[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatadesignaciones1[".add"] = true;
$tdatadesignaciones1[".afterAddAction"] = 1;
$tdatadesignaciones1[".closePopupAfterAdd"] = 1;
$tdatadesignaciones1[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatadesignaciones1[".list"] = true;
}



$tdatadesignaciones1[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatadesignaciones1[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatadesignaciones1[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatadesignaciones1[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatadesignaciones1[".printFriendly"] = true;
}



$tdatadesignaciones1[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatadesignaciones1[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatadesignaciones1[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatadesignaciones1[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdatadesignaciones1[".ajaxCodeSnippetAdded"] = false;

$tdatadesignaciones1[".buttonsAdded"] = false;

$tdatadesignaciones1[".addPageEvents"] = true;

// use timepicker for search panel
$tdatadesignaciones1[".isUseTimeForSearch"] = false;


$tdatadesignaciones1[".badgeColor"] = "DB7093";


$tdatadesignaciones1[".allSearchFields"] = array();
$tdatadesignaciones1[".filterFields"] = array();
$tdatadesignaciones1[".requiredSearchFields"] = array();

$tdatadesignaciones1[".googleLikeFields"] = array();
$tdatadesignaciones1[".googleLikeFields"][] = "des_cod";
$tdatadesignaciones1[".googleLikeFields"][] = "des_cod_personal";
$tdatadesignaciones1[".googleLikeFields"][] = "des_cod_cargo";
$tdatadesignaciones1[".googleLikeFields"][] = "des_descripcion";
$tdatadesignaciones1[".googleLikeFields"][] = "des_archivo";
$tdatadesignaciones1[".googleLikeFields"][] = "des_fecha_desde";
$tdatadesignaciones1[".googleLikeFields"][] = "des_fecha_hasta";
$tdatadesignaciones1[".googleLikeFields"][] = "des_estado";



$tdatadesignaciones1[".tableType"] = "list";

$tdatadesignaciones1[".printerPageOrientation"] = 0;
$tdatadesignaciones1[".nPrinterPageScale"] = 100;

$tdatadesignaciones1[".nPrinterSplitRecords"] = 40;

$tdatadesignaciones1[".geocodingEnabled"] = false;










$tdatadesignaciones1[".pageSize"] = 20;

$tdatadesignaciones1[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatadesignaciones1[".strOrderBy"] = $tstrOrderBy;

$tdatadesignaciones1[".orderindexes"] = array();


$tdatadesignaciones1[".sqlHead"] = "SELECT des_cod,  	des_cod_personal,  	des_cod_cargo,  	des_descripcion,  	des_archivo,  	des_fecha_desde,  	des_fecha_hasta,  	des_estado";
$tdatadesignaciones1[".sqlFrom"] = "FROM \"public\".designaciones";
$tdatadesignaciones1[".sqlWhereExpr"] = "";
$tdatadesignaciones1[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatadesignaciones1[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatadesignaciones1[".arrGroupsPerPage"] = $arrGPP;

$tdatadesignaciones1[".highlightSearchResults"] = true;

$tableKeysdesignaciones1 = array();
$tableKeysdesignaciones1[] = "des_cod";
$tdatadesignaciones1[".Keys"] = $tableKeysdesignaciones1;


$tdatadesignaciones1[".hideMobileList"] = array();




//	des_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "des_cod";
	$fdata["GoodName"] = "des_cod";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("designaciones","des_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "des_cod";

		$fdata["sourceSingle"] = "des_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "des_cod";

	
	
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


	$tdatadesignaciones1["des_cod"] = $fdata;
		$tdatadesignaciones1[".searchableFields"][] = "des_cod";
//	des_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "des_cod_personal";
	$fdata["GoodName"] = "des_cod_personal";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("designaciones","des_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "des_cod_personal";

		$fdata["sourceSingle"] = "des_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "des_cod_personal";

	
	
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

	

	
	$edata["LookupOrderBy"] = "full_details";

	
	
	
	

	
	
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


	$tdatadesignaciones1["des_cod_personal"] = $fdata;
		$tdatadesignaciones1[".searchableFields"][] = "des_cod_personal";
//	des_cod_cargo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "des_cod_cargo";
	$fdata["GoodName"] = "des_cod_cargo";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("designaciones","des_cod_cargo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "des_cod_cargo";

		$fdata["sourceSingle"] = "des_cod_cargo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "des_cod_cargo";

	
	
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
	$edata["LookupTable"] = "public.cargos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "car_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "car_descri";

				$edata["LookupWhere"] = "car_cod_tipo_cargo in (1,2)";


	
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


	$tdatadesignaciones1["des_cod_cargo"] = $fdata;
		$tdatadesignaciones1[".searchableFields"][] = "des_cod_cargo";
//	des_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "des_descripcion";
	$fdata["GoodName"] = "des_descripcion";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("designaciones","des_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "des_descripcion";

		$fdata["sourceSingle"] = "des_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "des_descripcion";

	
	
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


	$tdatadesignaciones1["des_descripcion"] = $fdata;
		$tdatadesignaciones1[".searchableFields"][] = "des_descripcion";
//	des_archivo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "des_archivo";
	$fdata["GoodName"] = "des_archivo";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("designaciones","des_archivo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "des_archivo";

		$fdata["sourceSingle"] = "des_archivo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "des_archivo";

		$fdata["DeleteAssociatedFile"] = true;

	
		$fdata["UploadCodeExpression"] = true;

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Document Download");

	
	
	
								$vdata["ShowIcon"] = true;
				
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Document upload");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

	
	
	
	
	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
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


	$tdatadesignaciones1["des_archivo"] = $fdata;
		$tdatadesignaciones1[".searchableFields"][] = "des_archivo";
//	des_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "des_fecha_desde";
	$fdata["GoodName"] = "des_fecha_desde";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("designaciones","des_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "des_fecha_desde";

		$fdata["sourceSingle"] = "des_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "des_fecha_desde";

	
	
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


	$tdatadesignaciones1["des_fecha_desde"] = $fdata;
		$tdatadesignaciones1[".searchableFields"][] = "des_fecha_desde";
//	des_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "des_fecha_hasta";
	$fdata["GoodName"] = "des_fecha_hasta";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("designaciones","des_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "des_fecha_hasta";

		$fdata["sourceSingle"] = "des_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "des_fecha_hasta";

	
	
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


	$tdatadesignaciones1["des_fecha_hasta"] = $fdata;
		$tdatadesignaciones1[".searchableFields"][] = "des_fecha_hasta";
//	des_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "des_estado";
	$fdata["GoodName"] = "des_estado";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("designaciones","des_estado");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "des_estado";

		$fdata["sourceSingle"] = "des_estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "des_estado";

	
	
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
	$edata["LookupTable"] = "public.referenciales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "ref_valor";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "ref_descripcion";

				$edata["LookupWhereCode"] = true;


	
	$edata["LookupOrderBy"] = "ref_descripcion";

	
	
	
	

	
	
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


	$tdatadesignaciones1["des_estado"] = $fdata;
		$tdatadesignaciones1[".searchableFields"][] = "des_estado";


$tables_data["designaciones"]=&$tdatadesignaciones1;
$field_labels["designaciones"] = &$fieldLabelsdesignaciones1;
$fieldToolTips["designaciones"] = &$fieldToolTipsdesignaciones1;
$placeHolders["designaciones"] = &$placeHoldersdesignaciones1;
$page_titles["designaciones"] = &$pageTitlesdesignaciones1;


changeTextControlsToDate( "designaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["designaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["designaciones"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["designaciones"][0] = $masterParams;
				$masterTablesData["designaciones"][0]["masterKeys"] = array();
	$masterTablesData["designaciones"][0]["masterKeys"][]="per_cod";
				$masterTablesData["designaciones"][0]["detailKeys"] = array();
	$masterTablesData["designaciones"][0]["detailKeys"][]="des_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.cargos";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.cargos";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "cargos";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["designaciones"][1] = $masterParams;
				$masterTablesData["designaciones"][1]["masterKeys"] = array();
	$masterTablesData["designaciones"][1]["masterKeys"][]="car_cod";
				$masterTablesData["designaciones"][1]["detailKeys"] = array();
	$masterTablesData["designaciones"][1]["detailKeys"][]="des_cod_cargo";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_designaciones1()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "des_cod,  	des_cod_personal,  	des_cod_cargo,  	des_descripcion,  	des_archivo,  	des_fecha_desde,  	des_fecha_hasta,  	des_estado";
$proto0["m_strFrom"] = "FROM \"public\".designaciones";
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
	"m_strName" => "des_cod",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "designaciones"
));

$proto6["m_sql"] = "des_cod";
$proto6["m_srcTableName"] = "designaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "des_cod_personal",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "designaciones"
));

$proto8["m_sql"] = "des_cod_personal";
$proto8["m_srcTableName"] = "designaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "des_cod_cargo",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "designaciones"
));

$proto10["m_sql"] = "des_cod_cargo";
$proto10["m_srcTableName"] = "designaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "des_descripcion",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "designaciones"
));

$proto12["m_sql"] = "des_descripcion";
$proto12["m_srcTableName"] = "designaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "des_archivo",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "designaciones"
));

$proto14["m_sql"] = "des_archivo";
$proto14["m_srcTableName"] = "designaciones";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "des_fecha_desde",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "designaciones"
));

$proto16["m_sql"] = "des_fecha_desde";
$proto16["m_srcTableName"] = "designaciones";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "des_fecha_hasta",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "designaciones"
));

$proto18["m_sql"] = "des_fecha_hasta";
$proto18["m_srcTableName"] = "designaciones";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "des_estado",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "designaciones"
));

$proto20["m_sql"] = "des_estado";
$proto20["m_srcTableName"] = "designaciones";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto22=array();
$proto22["m_link"] = "SQLL_MAIN";
			$proto23=array();
$proto23["m_strName"] = "public.designaciones";
$proto23["m_srcTableName"] = "designaciones";
$proto23["m_columns"] = array();
$proto23["m_columns"][] = "des_cod";
$proto23["m_columns"][] = "des_cod_personal";
$proto23["m_columns"][] = "des_cod_cargo";
$proto23["m_columns"][] = "des_descripcion";
$proto23["m_columns"][] = "des_archivo";
$proto23["m_columns"][] = "des_fecha_desde";
$proto23["m_columns"][] = "des_fecha_hasta";
$proto23["m_columns"][] = "des_estado";
$obj = new SQLTable($proto23);

$proto22["m_table"] = $obj;
$proto22["m_sql"] = "\"public\".designaciones";
$proto22["m_alias"] = "";
$proto22["m_srcTableName"] = "designaciones";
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
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="designaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_designaciones1 = createSqlQuery_designaciones1();


	
		;

								

$tdatadesignaciones1[".sqlquery"] = $queryData_designaciones1;



include_once(getabspath("include/designaciones1_events.php"));
$tdatadesignaciones1[".hasEvents"] = true;

?>