<?php
$tdatadesignaciones = array();
$tdatadesignaciones[".searchableFields"] = array();
$tdatadesignaciones[".ShortName"] = "designaciones";
$tdatadesignaciones[".OwnerID"] = "";
$tdatadesignaciones[".OriginalTable"] = "public.designaciones";


$tdatadesignaciones[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatadesignaciones[".originalPagesByType"] = $tdatadesignaciones[".pagesByType"];
$tdatadesignaciones[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatadesignaciones[".originalPages"] = $tdatadesignaciones[".pages"];
$tdatadesignaciones[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatadesignaciones[".originalDefaultPages"] = $tdatadesignaciones[".defaultPages"];

//	field labels
$fieldLabelsdesignaciones = array();
$fieldToolTipsdesignaciones = array();
$pageTitlesdesignaciones = array();
$placeHoldersdesignaciones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsdesignaciones["Spanish"] = array();
	$fieldToolTipsdesignaciones["Spanish"] = array();
	$placeHoldersdesignaciones["Spanish"] = array();
	$pageTitlesdesignaciones["Spanish"] = array();
	$fieldLabelsdesignaciones["Spanish"]["des_cod"] = "Des Cod";
	$fieldToolTipsdesignaciones["Spanish"]["des_cod"] = "";
	$placeHoldersdesignaciones["Spanish"]["des_cod"] = "";
	$fieldLabelsdesignaciones["Spanish"]["des_cod_personal"] = "Funcionario";
	$fieldToolTipsdesignaciones["Spanish"]["des_cod_personal"] = "";
	$placeHoldersdesignaciones["Spanish"]["des_cod_personal"] = "";
	$fieldLabelsdesignaciones["Spanish"]["des_descripcion"] = "Descripción";
	$fieldToolTipsdesignaciones["Spanish"]["des_descripcion"] = "";
	$placeHoldersdesignaciones["Spanish"]["des_descripcion"] = "";
	$fieldLabelsdesignaciones["Spanish"]["des_archivo"] = "Documento";
	$fieldToolTipsdesignaciones["Spanish"]["des_archivo"] = "";
	$placeHoldersdesignaciones["Spanish"]["des_archivo"] = "";
	$fieldLabelsdesignaciones["Spanish"]["des_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsdesignaciones["Spanish"]["des_fecha_desde"] = "";
	$placeHoldersdesignaciones["Spanish"]["des_fecha_desde"] = "";
	$fieldLabelsdesignaciones["Spanish"]["des_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsdesignaciones["Spanish"]["des_fecha_hasta"] = "";
	$placeHoldersdesignaciones["Spanish"]["des_fecha_hasta"] = "";
	$fieldLabelsdesignaciones["Spanish"]["des_estado"] = "Estado";
	$fieldToolTipsdesignaciones["Spanish"]["des_estado"] = "";
	$placeHoldersdesignaciones["Spanish"]["des_estado"] = "";
	$fieldLabelsdesignaciones["Spanish"]["des_cod_cargo"] = "Cargo";
	$fieldToolTipsdesignaciones["Spanish"]["des_cod_cargo"] = "";
	$placeHoldersdesignaciones["Spanish"]["des_cod_cargo"] = "";
	if (count($fieldToolTipsdesignaciones["Spanish"]))
		$tdatadesignaciones[".isUseToolTips"] = true;
}


	$tdatadesignaciones[".NCSearch"] = true;



$tdatadesignaciones[".shortTableName"] = "designaciones";
$tdatadesignaciones[".nSecOptions"] = 0;

$tdatadesignaciones[".mainTableOwnerID"] = "";
$tdatadesignaciones[".entityType"] = 0;
$tdatadesignaciones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatadesignaciones[".strOriginalTableName"] = "public.designaciones";

	



$tdatadesignaciones[".showAddInPopup"] = false;

$tdatadesignaciones[".showEditInPopup"] = false;

$tdatadesignaciones[".showViewInPopup"] = false;

$tdatadesignaciones[".listAjax"] = false;
//	temporary
//$tdatadesignaciones[".listAjax"] = false;

	$tdatadesignaciones[".audit"] = true;

	$tdatadesignaciones[".locking"] = false;


$pages = $tdatadesignaciones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatadesignaciones[".edit"] = true;
	$tdatadesignaciones[".afterEditAction"] = 1;
	$tdatadesignaciones[".closePopupAfterEdit"] = 1;
	$tdatadesignaciones[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatadesignaciones[".add"] = true;
$tdatadesignaciones[".afterAddAction"] = 1;
$tdatadesignaciones[".closePopupAfterAdd"] = 1;
$tdatadesignaciones[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatadesignaciones[".list"] = true;
}



$tdatadesignaciones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatadesignaciones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatadesignaciones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatadesignaciones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatadesignaciones[".printFriendly"] = true;
}



$tdatadesignaciones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatadesignaciones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatadesignaciones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatadesignaciones[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatadesignaciones[".ajaxCodeSnippetAdded"] = false;

$tdatadesignaciones[".buttonsAdded"] = false;

$tdatadesignaciones[".addPageEvents"] = true;

// use timepicker for search panel
$tdatadesignaciones[".isUseTimeForSearch"] = false;


$tdatadesignaciones[".badgeColor"] = "6B8E23";


$tdatadesignaciones[".allSearchFields"] = array();
$tdatadesignaciones[".filterFields"] = array();
$tdatadesignaciones[".requiredSearchFields"] = array();

$tdatadesignaciones[".googleLikeFields"] = array();
$tdatadesignaciones[".googleLikeFields"][] = "des_cod";
$tdatadesignaciones[".googleLikeFields"][] = "des_cod_personal";
$tdatadesignaciones[".googleLikeFields"][] = "des_cod_cargo";
$tdatadesignaciones[".googleLikeFields"][] = "des_descripcion";
$tdatadesignaciones[".googleLikeFields"][] = "des_archivo";
$tdatadesignaciones[".googleLikeFields"][] = "des_fecha_desde";
$tdatadesignaciones[".googleLikeFields"][] = "des_fecha_hasta";
$tdatadesignaciones[".googleLikeFields"][] = "des_estado";



$tdatadesignaciones[".tableType"] = "list";

$tdatadesignaciones[".printerPageOrientation"] = 0;
$tdatadesignaciones[".nPrinterPageScale"] = 100;

$tdatadesignaciones[".nPrinterSplitRecords"] = 40;

$tdatadesignaciones[".geocodingEnabled"] = false;










$tdatadesignaciones[".pageSize"] = 20;

$tdatadesignaciones[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatadesignaciones[".strOrderBy"] = $tstrOrderBy;

$tdatadesignaciones[".orderindexes"] = array();


$tdatadesignaciones[".sqlHead"] = "SELECT des_cod,  	des_cod_personal,  	des_cod_cargo,  	des_descripcion,  	des_archivo,  	des_fecha_desde,  	des_fecha_hasta,  	des_estado";
$tdatadesignaciones[".sqlFrom"] = "FROM \"public\".designaciones";
$tdatadesignaciones[".sqlWhereExpr"] = "";
$tdatadesignaciones[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatadesignaciones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatadesignaciones[".arrGroupsPerPage"] = $arrGPP;

$tdatadesignaciones[".highlightSearchResults"] = true;

$tableKeysdesignaciones = array();
$tableKeysdesignaciones[] = "des_cod";
$tdatadesignaciones[".Keys"] = $tableKeysdesignaciones;


$tdatadesignaciones[".hideMobileList"] = array();




//	des_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "des_cod";
	$fdata["GoodName"] = "des_cod";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("public_designaciones","des_cod");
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


	$tdatadesignaciones["des_cod"] = $fdata;
		$tdatadesignaciones[".searchableFields"][] = "des_cod";
//	des_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "des_cod_personal";
	$fdata["GoodName"] = "des_cod_personal";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("public_designaciones","des_cod_personal");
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


	$tdatadesignaciones["des_cod_personal"] = $fdata;
		$tdatadesignaciones[".searchableFields"][] = "des_cod_personal";
//	des_cod_cargo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "des_cod_cargo";
	$fdata["GoodName"] = "des_cod_cargo";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("public_designaciones","des_cod_cargo");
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


	$tdatadesignaciones["des_cod_cargo"] = $fdata;
		$tdatadesignaciones[".searchableFields"][] = "des_cod_cargo";
//	des_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "des_descripcion";
	$fdata["GoodName"] = "des_descripcion";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("public_designaciones","des_descripcion");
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


	$tdatadesignaciones["des_descripcion"] = $fdata;
		$tdatadesignaciones[".searchableFields"][] = "des_descripcion";
//	des_archivo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "des_archivo";
	$fdata["GoodName"] = "des_archivo";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("public_designaciones","des_archivo");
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


	$tdatadesignaciones["des_archivo"] = $fdata;
		$tdatadesignaciones[".searchableFields"][] = "des_archivo";
//	des_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "des_fecha_desde";
	$fdata["GoodName"] = "des_fecha_desde";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("public_designaciones","des_fecha_desde");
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


	$tdatadesignaciones["des_fecha_desde"] = $fdata;
		$tdatadesignaciones[".searchableFields"][] = "des_fecha_desde";
//	des_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "des_fecha_hasta";
	$fdata["GoodName"] = "des_fecha_hasta";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("public_designaciones","des_fecha_hasta");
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


	$tdatadesignaciones["des_fecha_hasta"] = $fdata;
		$tdatadesignaciones[".searchableFields"][] = "des_fecha_hasta";
//	des_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "des_estado";
	$fdata["GoodName"] = "des_estado";
	$fdata["ownerTable"] = "public.designaciones";
	$fdata["Label"] = GetFieldLabel("public_designaciones","des_estado");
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


	$tdatadesignaciones["des_estado"] = $fdata;
		$tdatadesignaciones[".searchableFields"][] = "des_estado";


$tables_data["public.designaciones"]=&$tdatadesignaciones;
$field_labels["public_designaciones"] = &$fieldLabelsdesignaciones;
$fieldToolTips["public_designaciones"] = &$fieldToolTipsdesignaciones;
$placeHolders["public_designaciones"] = &$placeHoldersdesignaciones;
$page_titles["public_designaciones"] = &$pageTitlesdesignaciones;


changeTextControlsToDate( "public.designaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.designaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.designaciones"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.designaciones"][0] = $masterParams;
				$masterTablesData["public.designaciones"][0]["masterKeys"] = array();
	$masterTablesData["public.designaciones"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.designaciones"][0]["detailKeys"] = array();
	$masterTablesData["public.designaciones"][0]["detailKeys"][]="des_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_designaciones()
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
	"m_srcTableName" => "public.designaciones"
));

$proto6["m_sql"] = "des_cod";
$proto6["m_srcTableName"] = "public.designaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "des_cod_personal",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "public.designaciones"
));

$proto8["m_sql"] = "des_cod_personal";
$proto8["m_srcTableName"] = "public.designaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "des_cod_cargo",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "public.designaciones"
));

$proto10["m_sql"] = "des_cod_cargo";
$proto10["m_srcTableName"] = "public.designaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "des_descripcion",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "public.designaciones"
));

$proto12["m_sql"] = "des_descripcion";
$proto12["m_srcTableName"] = "public.designaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "des_archivo",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "public.designaciones"
));

$proto14["m_sql"] = "des_archivo";
$proto14["m_srcTableName"] = "public.designaciones";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "des_fecha_desde",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "public.designaciones"
));

$proto16["m_sql"] = "des_fecha_desde";
$proto16["m_srcTableName"] = "public.designaciones";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "des_fecha_hasta",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "public.designaciones"
));

$proto18["m_sql"] = "des_fecha_hasta";
$proto18["m_srcTableName"] = "public.designaciones";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "des_estado",
	"m_strTable" => "public.designaciones",
	"m_srcTableName" => "public.designaciones"
));

$proto20["m_sql"] = "des_estado";
$proto20["m_srcTableName"] = "public.designaciones";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto22=array();
$proto22["m_link"] = "SQLL_MAIN";
			$proto23=array();
$proto23["m_strName"] = "public.designaciones";
$proto23["m_srcTableName"] = "public.designaciones";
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
$proto22["m_srcTableName"] = "public.designaciones";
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
$proto0["m_srcTableName"]="public.designaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_designaciones = createSqlQuery_designaciones();


	
		;

								

$tdatadesignaciones[".sqlquery"] = $queryData_designaciones;



include_once(getabspath("include/designaciones_events.php"));
$tdatadesignaciones[".hasEvents"] = true;

?>