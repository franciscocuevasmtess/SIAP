<?php
$tdataidiomas = array();
$tdataidiomas[".searchableFields"] = array();
$tdataidiomas[".ShortName"] = "idiomas";
$tdataidiomas[".OwnerID"] = "";
$tdataidiomas[".OriginalTable"] = "public.idiomas";


$tdataidiomas[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataidiomas[".originalPagesByType"] = $tdataidiomas[".pagesByType"];
$tdataidiomas[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataidiomas[".originalPages"] = $tdataidiomas[".pages"];
$tdataidiomas[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataidiomas[".originalDefaultPages"] = $tdataidiomas[".defaultPages"];

//	field labels
$fieldLabelsidiomas = array();
$fieldToolTipsidiomas = array();
$pageTitlesidiomas = array();
$placeHoldersidiomas = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsidiomas["Spanish"] = array();
	$fieldToolTipsidiomas["Spanish"] = array();
	$placeHoldersidiomas["Spanish"] = array();
	$pageTitlesidiomas["Spanish"] = array();
	$fieldLabelsidiomas["Spanish"]["idi_codigo"] = "Idi Codigo";
	$fieldToolTipsidiomas["Spanish"]["idi_codigo"] = "";
	$placeHoldersidiomas["Spanish"]["idi_codigo"] = "";
	$fieldLabelsidiomas["Spanish"]["personales_per_cod"] = "Funcionario";
	$fieldToolTipsidiomas["Spanish"]["personales_per_cod"] = "";
	$placeHoldersidiomas["Spanish"]["personales_per_cod"] = "";
	$fieldLabelsidiomas["Spanish"]["idi_idioma"] = "Idioma";
	$fieldToolTipsidiomas["Spanish"]["idi_idioma"] = "";
	$placeHoldersidiomas["Spanish"]["idi_idioma"] = "";
	$fieldLabelsidiomas["Spanish"]["idi_habla"] = "Habla";
	$fieldToolTipsidiomas["Spanish"]["idi_habla"] = "";
	$placeHoldersidiomas["Spanish"]["idi_habla"] = "";
	$fieldLabelsidiomas["Spanish"]["idi_lee"] = "Lee";
	$fieldToolTipsidiomas["Spanish"]["idi_lee"] = "";
	$placeHoldersidiomas["Spanish"]["idi_lee"] = "";
	$fieldLabelsidiomas["Spanish"]["idi_escribe"] = "Escribe";
	$fieldToolTipsidiomas["Spanish"]["idi_escribe"] = "";
	$placeHoldersidiomas["Spanish"]["idi_escribe"] = "";
	if (count($fieldToolTipsidiomas["Spanish"]))
		$tdataidiomas[".isUseToolTips"] = true;
}


	$tdataidiomas[".NCSearch"] = true;



$tdataidiomas[".shortTableName"] = "idiomas";
$tdataidiomas[".nSecOptions"] = 0;

$tdataidiomas[".mainTableOwnerID"] = "";
$tdataidiomas[".entityType"] = 0;
$tdataidiomas[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataidiomas[".strOriginalTableName"] = "public.idiomas";

	



$tdataidiomas[".showAddInPopup"] = false;

$tdataidiomas[".showEditInPopup"] = false;

$tdataidiomas[".showViewInPopup"] = false;

$tdataidiomas[".listAjax"] = false;
//	temporary
//$tdataidiomas[".listAjax"] = false;

	$tdataidiomas[".audit"] = true;

	$tdataidiomas[".locking"] = false;


$pages = $tdataidiomas[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataidiomas[".edit"] = true;
	$tdataidiomas[".afterEditAction"] = 0;
	$tdataidiomas[".closePopupAfterEdit"] = 1;
	$tdataidiomas[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdataidiomas[".add"] = true;
$tdataidiomas[".afterAddAction"] = 0;
$tdataidiomas[".closePopupAfterAdd"] = 1;
$tdataidiomas[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdataidiomas[".list"] = true;
}



$tdataidiomas[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataidiomas[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataidiomas[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataidiomas[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataidiomas[".printFriendly"] = true;
}



$tdataidiomas[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataidiomas[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataidiomas[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataidiomas[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdataidiomas[".ajaxCodeSnippetAdded"] = false;

$tdataidiomas[".buttonsAdded"] = false;

$tdataidiomas[".addPageEvents"] = true;

// use timepicker for search panel
$tdataidiomas[".isUseTimeForSearch"] = false;


$tdataidiomas[".badgeColor"] = "5F9EA0";


$tdataidiomas[".allSearchFields"] = array();
$tdataidiomas[".filterFields"] = array();
$tdataidiomas[".requiredSearchFields"] = array();

$tdataidiomas[".googleLikeFields"] = array();
$tdataidiomas[".googleLikeFields"][] = "idi_codigo";
$tdataidiomas[".googleLikeFields"][] = "personales_per_cod";
$tdataidiomas[".googleLikeFields"][] = "idi_idioma";
$tdataidiomas[".googleLikeFields"][] = "idi_habla";
$tdataidiomas[".googleLikeFields"][] = "idi_lee";
$tdataidiomas[".googleLikeFields"][] = "idi_escribe";



$tdataidiomas[".tableType"] = "list";

$tdataidiomas[".printerPageOrientation"] = 0;
$tdataidiomas[".nPrinterPageScale"] = 100;

$tdataidiomas[".nPrinterSplitRecords"] = 40;

$tdataidiomas[".geocodingEnabled"] = false;










$tdataidiomas[".pageSize"] = 20;

$tdataidiomas[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataidiomas[".strOrderBy"] = $tstrOrderBy;

$tdataidiomas[".orderindexes"] = array();


$tdataidiomas[".sqlHead"] = "SELECT idi_codigo,  	personales_per_cod,  	idi_idioma,  	idi_habla,  	idi_lee,  	idi_escribe";
$tdataidiomas[".sqlFrom"] = "FROM \"public\".idiomas";
$tdataidiomas[".sqlWhereExpr"] = "";
$tdataidiomas[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataidiomas[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataidiomas[".arrGroupsPerPage"] = $arrGPP;

$tdataidiomas[".highlightSearchResults"] = true;

$tableKeysidiomas = array();
$tableKeysidiomas[] = "idi_codigo";
$tdataidiomas[".Keys"] = $tableKeysidiomas;


$tdataidiomas[".hideMobileList"] = array();




//	idi_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "idi_codigo";
	$fdata["GoodName"] = "idi_codigo";
	$fdata["ownerTable"] = "public.idiomas";
	$fdata["Label"] = GetFieldLabel("public_idiomas","idi_codigo");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "idi_codigo";

		$fdata["sourceSingle"] = "idi_codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "idi_codigo";

	
	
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


	$tdataidiomas["idi_codigo"] = $fdata;
		$tdataidiomas[".searchableFields"][] = "idi_codigo";
//	personales_per_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "personales_per_cod";
	$fdata["GoodName"] = "personales_per_cod";
	$fdata["ownerTable"] = "public.idiomas";
	$fdata["Label"] = GetFieldLabel("public_idiomas","personales_per_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "personales_per_cod";

		$fdata["sourceSingle"] = "personales_per_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales_per_cod";

	
	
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

	

	
	$edata["LookupOrderBy"] = "per_cod";

	
	
	
	

	
	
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


	$tdataidiomas["personales_per_cod"] = $fdata;
		$tdataidiomas[".searchableFields"][] = "personales_per_cod";
//	idi_idioma
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "idi_idioma";
	$fdata["GoodName"] = "idi_idioma";
	$fdata["ownerTable"] = "public.idiomas";
	$fdata["Label"] = GetFieldLabel("public_idiomas","idi_idioma");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "idi_idioma";

		$fdata["sourceSingle"] = "idi_idioma";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "idi_idioma";

	
	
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
		$edata["LookupType"] = 0;
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "Guaraní";
	$edata["LookupValues"][] = "Portugués";
	$edata["LookupValues"][] = "Inglés";
	$edata["LookupValues"][] = "Francés";
	$edata["LookupValues"][] = "Chino";
	$edata["LookupValues"][] = "Coreano";
	$edata["LookupValues"][] = "Árabe";
	$edata["LookupValues"][] = "Italiano";

	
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


	$tdataidiomas["idi_idioma"] = $fdata;
		$tdataidiomas[".searchableFields"][] = "idi_idioma";
//	idi_habla
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "idi_habla";
	$fdata["GoodName"] = "idi_habla";
	$fdata["ownerTable"] = "public.idiomas";
	$fdata["Label"] = GetFieldLabel("public_idiomas","idi_habla");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "idi_habla";

		$fdata["sourceSingle"] = "idi_habla";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "idi_habla";

	
	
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
		$edata["LookupType"] = 0;
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "SI";
	$edata["LookupValues"][] = "NO";

	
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


	$tdataidiomas["idi_habla"] = $fdata;
		$tdataidiomas[".searchableFields"][] = "idi_habla";
//	idi_lee
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "idi_lee";
	$fdata["GoodName"] = "idi_lee";
	$fdata["ownerTable"] = "public.idiomas";
	$fdata["Label"] = GetFieldLabel("public_idiomas","idi_lee");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "idi_lee";

		$fdata["sourceSingle"] = "idi_lee";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "idi_lee";

	
	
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
		$edata["LookupType"] = 0;
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "SI";
	$edata["LookupValues"][] = "NO";

	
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


	$tdataidiomas["idi_lee"] = $fdata;
		$tdataidiomas[".searchableFields"][] = "idi_lee";
//	idi_escribe
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "idi_escribe";
	$fdata["GoodName"] = "idi_escribe";
	$fdata["ownerTable"] = "public.idiomas";
	$fdata["Label"] = GetFieldLabel("public_idiomas","idi_escribe");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "idi_escribe";

		$fdata["sourceSingle"] = "idi_escribe";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "idi_escribe";

	
	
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
		$edata["LookupType"] = 0;
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "SI";
	$edata["LookupValues"][] = "NO";

	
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


	$tdataidiomas["idi_escribe"] = $fdata;
		$tdataidiomas[".searchableFields"][] = "idi_escribe";


$tables_data["public.idiomas"]=&$tdataidiomas;
$field_labels["public_idiomas"] = &$fieldLabelsidiomas;
$fieldToolTips["public_idiomas"] = &$fieldToolTipsidiomas;
$placeHolders["public_idiomas"] = &$placeHoldersidiomas;
$page_titles["public_idiomas"] = &$pageTitlesidiomas;


changeTextControlsToDate( "public.idiomas" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.idiomas"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.idiomas"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.idiomas"][0] = $masterParams;
				$masterTablesData["public.idiomas"][0]["masterKeys"] = array();
	$masterTablesData["public.idiomas"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.idiomas"][0]["detailKeys"] = array();
	$masterTablesData["public.idiomas"][0]["detailKeys"][]="personales_per_cod";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_idiomas()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "idi_codigo,  	personales_per_cod,  	idi_idioma,  	idi_habla,  	idi_lee,  	idi_escribe";
$proto0["m_strFrom"] = "FROM \"public\".idiomas";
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
	"m_strName" => "idi_codigo",
	"m_strTable" => "public.idiomas",
	"m_srcTableName" => "public.idiomas"
));

$proto6["m_sql"] = "idi_codigo";
$proto6["m_srcTableName"] = "public.idiomas";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "personales_per_cod",
	"m_strTable" => "public.idiomas",
	"m_srcTableName" => "public.idiomas"
));

$proto8["m_sql"] = "personales_per_cod";
$proto8["m_srcTableName"] = "public.idiomas";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "idi_idioma",
	"m_strTable" => "public.idiomas",
	"m_srcTableName" => "public.idiomas"
));

$proto10["m_sql"] = "idi_idioma";
$proto10["m_srcTableName"] = "public.idiomas";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "idi_habla",
	"m_strTable" => "public.idiomas",
	"m_srcTableName" => "public.idiomas"
));

$proto12["m_sql"] = "idi_habla";
$proto12["m_srcTableName"] = "public.idiomas";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "idi_lee",
	"m_strTable" => "public.idiomas",
	"m_srcTableName" => "public.idiomas"
));

$proto14["m_sql"] = "idi_lee";
$proto14["m_srcTableName"] = "public.idiomas";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "idi_escribe",
	"m_strTable" => "public.idiomas",
	"m_srcTableName" => "public.idiomas"
));

$proto16["m_sql"] = "idi_escribe";
$proto16["m_srcTableName"] = "public.idiomas";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto18=array();
$proto18["m_link"] = "SQLL_MAIN";
			$proto19=array();
$proto19["m_strName"] = "public.idiomas";
$proto19["m_srcTableName"] = "public.idiomas";
$proto19["m_columns"] = array();
$proto19["m_columns"][] = "idi_codigo";
$proto19["m_columns"][] = "personales_per_cod";
$proto19["m_columns"][] = "idi_idioma";
$proto19["m_columns"][] = "idi_habla";
$proto19["m_columns"][] = "idi_lee";
$proto19["m_columns"][] = "idi_escribe";
$obj = new SQLTable($proto19);

$proto18["m_table"] = $obj;
$proto18["m_sql"] = "\"public\".idiomas";
$proto18["m_alias"] = "";
$proto18["m_srcTableName"] = "public.idiomas";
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
$proto0["m_srcTableName"]="public.idiomas";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_idiomas = createSqlQuery_idiomas();


	
		;

						

$tdataidiomas[".sqlquery"] = $queryData_idiomas;



include_once(getabspath("include/idiomas_events.php"));
$tdataidiomas[".hasEvents"] = true;

?>