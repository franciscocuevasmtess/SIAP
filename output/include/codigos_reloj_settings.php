<?php
$tdatacodigos_reloj = array();
$tdatacodigos_reloj[".searchableFields"] = array();
$tdatacodigos_reloj[".ShortName"] = "codigos_reloj";
$tdatacodigos_reloj[".OwnerID"] = "";
$tdatacodigos_reloj[".OriginalTable"] = "public.codigos_reloj";


$tdatacodigos_reloj[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatacodigos_reloj[".originalPagesByType"] = $tdatacodigos_reloj[".pagesByType"];
$tdatacodigos_reloj[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatacodigos_reloj[".originalPages"] = $tdatacodigos_reloj[".pages"];
$tdatacodigos_reloj[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatacodigos_reloj[".originalDefaultPages"] = $tdatacodigos_reloj[".defaultPages"];

//	field labels
$fieldLabelscodigos_reloj = array();
$fieldToolTipscodigos_reloj = array();
$pageTitlescodigos_reloj = array();
$placeHolderscodigos_reloj = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelscodigos_reloj["Spanish"] = array();
	$fieldToolTipscodigos_reloj["Spanish"] = array();
	$placeHolderscodigos_reloj["Spanish"] = array();
	$pageTitlescodigos_reloj["Spanish"] = array();
	$fieldLabelscodigos_reloj["Spanish"]["rel_cod"] = "Rel Cod";
	$fieldToolTipscodigos_reloj["Spanish"]["rel_cod"] = "";
	$placeHolderscodigos_reloj["Spanish"]["rel_cod"] = "";
	$fieldLabelscodigos_reloj["Spanish"]["rel_codigo"] = "Codigo";
	$fieldToolTipscodigos_reloj["Spanish"]["rel_codigo"] = "";
	$placeHolderscodigos_reloj["Spanish"]["rel_codigo"] = "";
	$fieldLabelscodigos_reloj["Spanish"]["rel_cod_persona"] = "Rel Cod Persona";
	$fieldToolTipscodigos_reloj["Spanish"]["rel_cod_persona"] = "";
	$placeHolderscodigos_reloj["Spanish"]["rel_cod_persona"] = "";
	$fieldLabelscodigos_reloj["Spanish"]["rel_estado"] = "Estado";
	$fieldToolTipscodigos_reloj["Spanish"]["rel_estado"] = "";
	$placeHolderscodigos_reloj["Spanish"]["rel_estado"] = "";
	$fieldLabelscodigos_reloj["Spanish"]["rel_periodo"] = "Rel Periodo";
	$fieldToolTipscodigos_reloj["Spanish"]["rel_periodo"] = "";
	$placeHolderscodigos_reloj["Spanish"]["rel_periodo"] = "";
	$fieldLabelscodigos_reloj["Spanish"]["rel_reloj"] = "Reloj";
	$fieldToolTipscodigos_reloj["Spanish"]["rel_reloj"] = "";
	$placeHolderscodigos_reloj["Spanish"]["rel_reloj"] = "";
	$fieldLabelscodigos_reloj["Spanish"]["rel_fecha_desde"] = "Fecha Desde";
	$fieldToolTipscodigos_reloj["Spanish"]["rel_fecha_desde"] = "";
	$placeHolderscodigos_reloj["Spanish"]["rel_fecha_desde"] = "";
	$fieldLabelscodigos_reloj["Spanish"]["rel_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipscodigos_reloj["Spanish"]["rel_fecha_hasta"] = "";
	$placeHolderscodigos_reloj["Spanish"]["rel_fecha_hasta"] = "";
	$pageTitlescodigos_reloj["Spanish"]["list"] = "Codigo de Reloj por Funcionario";
	if (count($fieldToolTipscodigos_reloj["Spanish"]))
		$tdatacodigos_reloj[".isUseToolTips"] = true;
}


	$tdatacodigos_reloj[".NCSearch"] = true;



$tdatacodigos_reloj[".shortTableName"] = "codigos_reloj";
$tdatacodigos_reloj[".nSecOptions"] = 0;

$tdatacodigos_reloj[".mainTableOwnerID"] = "";
$tdatacodigos_reloj[".entityType"] = 0;
$tdatacodigos_reloj[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatacodigos_reloj[".strOriginalTableName"] = "public.codigos_reloj";

	



$tdatacodigos_reloj[".showAddInPopup"] = false;

$tdatacodigos_reloj[".showEditInPopup"] = false;

$tdatacodigos_reloj[".showViewInPopup"] = false;

$tdatacodigos_reloj[".listAjax"] = false;
//	temporary
//$tdatacodigos_reloj[".listAjax"] = false;

	$tdatacodigos_reloj[".audit"] = true;

	$tdatacodigos_reloj[".locking"] = false;


$pages = $tdatacodigos_reloj[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatacodigos_reloj[".edit"] = true;
	$tdatacodigos_reloj[".afterEditAction"] = 0;
	$tdatacodigos_reloj[".closePopupAfterEdit"] = 1;
	$tdatacodigos_reloj[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatacodigos_reloj[".add"] = true;
$tdatacodigos_reloj[".afterAddAction"] = 0;
$tdatacodigos_reloj[".closePopupAfterAdd"] = 1;
$tdatacodigos_reloj[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatacodigos_reloj[".list"] = true;
}



$tdatacodigos_reloj[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatacodigos_reloj[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatacodigos_reloj[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatacodigos_reloj[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatacodigos_reloj[".printFriendly"] = true;
}



$tdatacodigos_reloj[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatacodigos_reloj[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatacodigos_reloj[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatacodigos_reloj[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																								

$tdatacodigos_reloj[".ajaxCodeSnippetAdded"] = false;

$tdatacodigos_reloj[".buttonsAdded"] = false;

$tdatacodigos_reloj[".addPageEvents"] = false;

// use timepicker for search panel
$tdatacodigos_reloj[".isUseTimeForSearch"] = false;


$tdatacodigos_reloj[".badgeColor"] = "d2af80";


$tdatacodigos_reloj[".allSearchFields"] = array();
$tdatacodigos_reloj[".filterFields"] = array();
$tdatacodigos_reloj[".requiredSearchFields"] = array();

$tdatacodigos_reloj[".googleLikeFields"] = array();
$tdatacodigos_reloj[".googleLikeFields"][] = "rel_cod";
$tdatacodigos_reloj[".googleLikeFields"][] = "rel_codigo";
$tdatacodigos_reloj[".googleLikeFields"][] = "rel_cod_persona";
$tdatacodigos_reloj[".googleLikeFields"][] = "rel_estado";
$tdatacodigos_reloj[".googleLikeFields"][] = "rel_periodo";
$tdatacodigos_reloj[".googleLikeFields"][] = "rel_reloj";
$tdatacodigos_reloj[".googleLikeFields"][] = "rel_fecha_desde";
$tdatacodigos_reloj[".googleLikeFields"][] = "rel_fecha_hasta";



$tdatacodigos_reloj[".tableType"] = "list";

$tdatacodigos_reloj[".printerPageOrientation"] = 0;
$tdatacodigos_reloj[".nPrinterPageScale"] = 100;

$tdatacodigos_reloj[".nPrinterSplitRecords"] = 40;

$tdatacodigos_reloj[".geocodingEnabled"] = false;










$tdatacodigos_reloj[".pageSize"] = 20;

$tdatacodigos_reloj[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatacodigos_reloj[".strOrderBy"] = $tstrOrderBy;

$tdatacodigos_reloj[".orderindexes"] = array();


$tdatacodigos_reloj[".sqlHead"] = "SELECT rel_cod,  	rel_codigo,  	rel_cod_persona,  	rel_estado,  	rel_periodo,  	rel_reloj,  	rel_fecha_desde,  	rel_fecha_hasta";
$tdatacodigos_reloj[".sqlFrom"] = "FROM \"public\".codigos_reloj";
$tdatacodigos_reloj[".sqlWhereExpr"] = "";
$tdatacodigos_reloj[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatacodigos_reloj[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatacodigos_reloj[".arrGroupsPerPage"] = $arrGPP;

$tdatacodigos_reloj[".highlightSearchResults"] = true;

$tableKeyscodigos_reloj = array();
$tableKeyscodigos_reloj[] = "rel_cod";
$tdatacodigos_reloj[".Keys"] = $tableKeyscodigos_reloj;


$tdatacodigos_reloj[".hideMobileList"] = array();




//	rel_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "rel_cod";
	$fdata["GoodName"] = "rel_cod";
	$fdata["ownerTable"] = "public.codigos_reloj";
	$fdata["Label"] = GetFieldLabel("public_codigos_reloj","rel_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "rel_cod";

		$fdata["sourceSingle"] = "rel_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_cod";

	
	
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


	$tdatacodigos_reloj["rel_cod"] = $fdata;
		$tdatacodigos_reloj[".searchableFields"][] = "rel_cod";
//	rel_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "rel_codigo";
	$fdata["GoodName"] = "rel_codigo";
	$fdata["ownerTable"] = "public.codigos_reloj";
	$fdata["Label"] = GetFieldLabel("public_codigos_reloj","rel_codigo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "rel_codigo";

		$fdata["sourceSingle"] = "rel_codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_codigo";

	
	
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


	$tdatacodigos_reloj["rel_codigo"] = $fdata;
		$tdatacodigos_reloj[".searchableFields"][] = "rel_codigo";
//	rel_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "rel_cod_persona";
	$fdata["GoodName"] = "rel_cod_persona";
	$fdata["ownerTable"] = "public.codigos_reloj";
	$fdata["Label"] = GetFieldLabel("public_codigos_reloj","rel_cod_persona");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "rel_cod_persona";

		$fdata["sourceSingle"] = "rel_cod_persona";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_cod_persona";

	
	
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


	$tdatacodigos_reloj["rel_cod_persona"] = $fdata;
		$tdatacodigos_reloj[".searchableFields"][] = "rel_cod_persona";
//	rel_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "rel_estado";
	$fdata["GoodName"] = "rel_estado";
	$fdata["ownerTable"] = "public.codigos_reloj";
	$fdata["Label"] = GetFieldLabel("public_codigos_reloj","rel_estado");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "rel_estado";

		$fdata["sourceSingle"] = "rel_estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_estado";

	
	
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


	$tdatacodigos_reloj["rel_estado"] = $fdata;
		$tdatacodigos_reloj[".searchableFields"][] = "rel_estado";
//	rel_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "rel_periodo";
	$fdata["GoodName"] = "rel_periodo";
	$fdata["ownerTable"] = "public.codigos_reloj";
	$fdata["Label"] = GetFieldLabel("public_codigos_reloj","rel_periodo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "rel_periodo";

		$fdata["sourceSingle"] = "rel_periodo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_periodo";

	
	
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


	$tdatacodigos_reloj["rel_periodo"] = $fdata;
		$tdatacodigos_reloj[".searchableFields"][] = "rel_periodo";
//	rel_reloj
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "rel_reloj";
	$fdata["GoodName"] = "rel_reloj";
	$fdata["ownerTable"] = "public.codigos_reloj";
	$fdata["Label"] = GetFieldLabel("public_codigos_reloj","rel_reloj");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "rel_reloj";

		$fdata["sourceSingle"] = "rel_reloj";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_reloj";

	
	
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

	

	
	$edata["LookupOrderBy"] = "rel_descripcion";

	
	
	
	

	
	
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


	$tdatacodigos_reloj["rel_reloj"] = $fdata;
		$tdatacodigos_reloj[".searchableFields"][] = "rel_reloj";
//	rel_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "rel_fecha_desde";
	$fdata["GoodName"] = "rel_fecha_desde";
	$fdata["ownerTable"] = "public.codigos_reloj";
	$fdata["Label"] = GetFieldLabel("public_codigos_reloj","rel_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "rel_fecha_desde";

		$fdata["sourceSingle"] = "rel_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_fecha_desde";

	
	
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


	$tdatacodigos_reloj["rel_fecha_desde"] = $fdata;
		$tdatacodigos_reloj[".searchableFields"][] = "rel_fecha_desde";
//	rel_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "rel_fecha_hasta";
	$fdata["GoodName"] = "rel_fecha_hasta";
	$fdata["ownerTable"] = "public.codigos_reloj";
	$fdata["Label"] = GetFieldLabel("public_codigos_reloj","rel_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "rel_fecha_hasta";

		$fdata["sourceSingle"] = "rel_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rel_fecha_hasta";

	
	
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


	$tdatacodigos_reloj["rel_fecha_hasta"] = $fdata;
		$tdatacodigos_reloj[".searchableFields"][] = "rel_fecha_hasta";


$tables_data["public.codigos_reloj"]=&$tdatacodigos_reloj;
$field_labels["public_codigos_reloj"] = &$fieldLabelscodigos_reloj;
$fieldToolTips["public_codigos_reloj"] = &$fieldToolTipscodigos_reloj;
$placeHolders["public_codigos_reloj"] = &$placeHolderscodigos_reloj;
$page_titles["public_codigos_reloj"] = &$pageTitlescodigos_reloj;


changeTextControlsToDate( "public.codigos_reloj" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.codigos_reloj"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.codigos_reloj"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.codigos_reloj"][0] = $masterParams;
				$masterTablesData["public.codigos_reloj"][0]["masterKeys"] = array();
	$masterTablesData["public.codigos_reloj"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.codigos_reloj"][0]["detailKeys"] = array();
	$masterTablesData["public.codigos_reloj"][0]["detailKeys"][]="rel_cod_persona";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="funcionarios";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "funcionarios";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.codigos_reloj"][1] = $masterParams;
				$masterTablesData["public.codigos_reloj"][1]["masterKeys"] = array();
	$masterTablesData["public.codigos_reloj"][1]["masterKeys"][]="per_cod";
				$masterTablesData["public.codigos_reloj"][1]["detailKeys"] = array();
	$masterTablesData["public.codigos_reloj"][1]["detailKeys"][]="rel_cod_persona";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_dependencia";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_dependencia";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.codigos_reloj"][2] = $masterParams;
				$masterTablesData["public.codigos_reloj"][2]["masterKeys"] = array();
	$masterTablesData["public.codigos_reloj"][2]["masterKeys"][]="per_cod";
				$masterTablesData["public.codigos_reloj"][2]["detailKeys"] = array();
	$masterTablesData["public.codigos_reloj"][2]["detailKeys"][]="rel_cod_persona";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_inactivos";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_inactivos";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.codigos_reloj"][3] = $masterParams;
				$masterTablesData["public.codigos_reloj"][3]["masterKeys"] = array();
	$masterTablesData["public.codigos_reloj"][3]["masterKeys"][]="per_cod";
				$masterTablesData["public.codigos_reloj"][3]["detailKeys"] = array();
	$masterTablesData["public.codigos_reloj"][3]["detailKeys"][]="rel_cod_persona";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_jefes";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_jefes";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.codigos_reloj"][4] = $masterParams;
				$masterTablesData["public.codigos_reloj"][4]["masterKeys"] = array();
	$masterTablesData["public.codigos_reloj"][4]["masterKeys"][]="per_cod";
				$masterTablesData["public.codigos_reloj"][4]["detailKeys"] = array();
	$masterTablesData["public.codigos_reloj"][4]["detailKeys"][]="rel_cod_persona";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_lista_nombres";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_lista_nombres";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.codigos_reloj"][5] = $masterParams;
				$masterTablesData["public.codigos_reloj"][5]["masterKeys"] = array();
	$masterTablesData["public.codigos_reloj"][5]["masterKeys"][]="per_cod";
				$masterTablesData["public.codigos_reloj"][5]["detailKeys"] = array();
	$masterTablesData["public.codigos_reloj"][5]["detailKeys"][]="rel_cod_persona";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="personales_lista";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales_lista";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.codigos_reloj"][6] = $masterParams;
				$masterTablesData["public.codigos_reloj"][6]["masterKeys"] = array();
	$masterTablesData["public.codigos_reloj"][6]["masterKeys"][]="per_cod";
				$masterTablesData["public.codigos_reloj"][6]["detailKeys"] = array();
	$masterTablesData["public.codigos_reloj"][6]["detailKeys"][]="rel_cod_persona";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_codigos_reloj()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "rel_cod,  	rel_codigo,  	rel_cod_persona,  	rel_estado,  	rel_periodo,  	rel_reloj,  	rel_fecha_desde,  	rel_fecha_hasta";
$proto0["m_strFrom"] = "FROM \"public\".codigos_reloj";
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
	"m_strName" => "rel_cod",
	"m_strTable" => "public.codigos_reloj",
	"m_srcTableName" => "public.codigos_reloj"
));

$proto6["m_sql"] = "rel_cod";
$proto6["m_srcTableName"] = "public.codigos_reloj";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_codigo",
	"m_strTable" => "public.codigos_reloj",
	"m_srcTableName" => "public.codigos_reloj"
));

$proto8["m_sql"] = "rel_codigo";
$proto8["m_srcTableName"] = "public.codigos_reloj";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_cod_persona",
	"m_strTable" => "public.codigos_reloj",
	"m_srcTableName" => "public.codigos_reloj"
));

$proto10["m_sql"] = "rel_cod_persona";
$proto10["m_srcTableName"] = "public.codigos_reloj";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_estado",
	"m_strTable" => "public.codigos_reloj",
	"m_srcTableName" => "public.codigos_reloj"
));

$proto12["m_sql"] = "rel_estado";
$proto12["m_srcTableName"] = "public.codigos_reloj";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_periodo",
	"m_strTable" => "public.codigos_reloj",
	"m_srcTableName" => "public.codigos_reloj"
));

$proto14["m_sql"] = "rel_periodo";
$proto14["m_srcTableName"] = "public.codigos_reloj";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_reloj",
	"m_strTable" => "public.codigos_reloj",
	"m_srcTableName" => "public.codigos_reloj"
));

$proto16["m_sql"] = "rel_reloj";
$proto16["m_srcTableName"] = "public.codigos_reloj";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_fecha_desde",
	"m_strTable" => "public.codigos_reloj",
	"m_srcTableName" => "public.codigos_reloj"
));

$proto18["m_sql"] = "rel_fecha_desde";
$proto18["m_srcTableName"] = "public.codigos_reloj";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "rel_fecha_hasta",
	"m_strTable" => "public.codigos_reloj",
	"m_srcTableName" => "public.codigos_reloj"
));

$proto20["m_sql"] = "rel_fecha_hasta";
$proto20["m_srcTableName"] = "public.codigos_reloj";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto22=array();
$proto22["m_link"] = "SQLL_MAIN";
			$proto23=array();
$proto23["m_strName"] = "public.codigos_reloj";
$proto23["m_srcTableName"] = "public.codigos_reloj";
$proto23["m_columns"] = array();
$proto23["m_columns"][] = "rel_cod";
$proto23["m_columns"][] = "rel_codigo";
$proto23["m_columns"][] = "rel_cod_persona";
$proto23["m_columns"][] = "rel_estado";
$proto23["m_columns"][] = "rel_periodo";
$proto23["m_columns"][] = "rel_reloj";
$proto23["m_columns"][] = "rel_fecha_desde";
$proto23["m_columns"][] = "rel_fecha_hasta";
$obj = new SQLTable($proto23);

$proto22["m_table"] = $obj;
$proto22["m_sql"] = "\"public\".codigos_reloj";
$proto22["m_alias"] = "";
$proto22["m_srcTableName"] = "public.codigos_reloj";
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
$proto0["m_srcTableName"]="public.codigos_reloj";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_codigos_reloj = createSqlQuery_codigos_reloj();


	
		;

								

$tdatacodigos_reloj[".sqlquery"] = $queryData_codigos_reloj;



$tdatacodigos_reloj[".hasEvents"] = false;

?>