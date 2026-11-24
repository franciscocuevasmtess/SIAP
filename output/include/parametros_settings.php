<?php
$tdataparametros = array();
$tdataparametros[".searchableFields"] = array();
$tdataparametros[".ShortName"] = "parametros";
$tdataparametros[".OwnerID"] = "";
$tdataparametros[".OriginalTable"] = "public.parametros";


$tdataparametros[".pagesByType"] = my_json_decode( "{\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataparametros[".originalPagesByType"] = $tdataparametros[".pagesByType"];
$tdataparametros[".pages"] = types2pages( my_json_decode( "{\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataparametros[".originalPages"] = $tdataparametros[".pages"];
$tdataparametros[".defaultPages"] = my_json_decode( "{\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataparametros[".originalDefaultPages"] = $tdataparametros[".defaultPages"];

//	field labels
$fieldLabelsparametros = array();
$fieldToolTipsparametros = array();
$pageTitlesparametros = array();
$placeHoldersparametros = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsparametros["Spanish"] = array();
	$fieldToolTipsparametros["Spanish"] = array();
	$placeHoldersparametros["Spanish"] = array();
	$pageTitlesparametros["Spanish"] = array();
	$fieldLabelsparametros["Spanish"]["par_cod"] = "Par Cod";
	$fieldToolTipsparametros["Spanish"]["par_cod"] = "";
	$placeHoldersparametros["Spanish"]["par_cod"] = "";
	$fieldLabelsparametros["Spanish"]["par_descripcion"] = "Descripcion";
	$fieldToolTipsparametros["Spanish"]["par_descripcion"] = "";
	$placeHoldersparametros["Spanish"]["par_descripcion"] = "";
	$fieldLabelsparametros["Spanish"]["par_valor"] = "Valor";
	$fieldToolTipsparametros["Spanish"]["par_valor"] = "";
	$placeHoldersparametros["Spanish"]["par_valor"] = "";
	$fieldLabelsparametros["Spanish"]["par_valor_time"] = "Valor en tiempo";
	$fieldToolTipsparametros["Spanish"]["par_valor_time"] = "";
	$placeHoldersparametros["Spanish"]["par_valor_time"] = "";
	$fieldLabelsparametros["Spanish"]["par_estado"] = "Estado";
	$fieldToolTipsparametros["Spanish"]["par_estado"] = "";
	$placeHoldersparametros["Spanish"]["par_estado"] = "";
	$fieldLabelsparametros["Spanish"]["par_anho"] = "Año";
	$fieldToolTipsparametros["Spanish"]["par_anho"] = "";
	$placeHoldersparametros["Spanish"]["par_anho"] = "";
	$fieldLabelsparametros["Spanish"]["par_usuario"] = "Usuario Modificación";
	$fieldToolTipsparametros["Spanish"]["par_usuario"] = "";
	$placeHoldersparametros["Spanish"]["par_usuario"] = "";
	if (count($fieldToolTipsparametros["Spanish"]))
		$tdataparametros[".isUseToolTips"] = true;
}


	$tdataparametros[".NCSearch"] = true;



$tdataparametros[".shortTableName"] = "parametros";
$tdataparametros[".nSecOptions"] = 0;

$tdataparametros[".mainTableOwnerID"] = "";
$tdataparametros[".entityType"] = 0;
$tdataparametros[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataparametros[".strOriginalTableName"] = "public.parametros";

	



$tdataparametros[".showAddInPopup"] = false;

$tdataparametros[".showEditInPopup"] = false;

$tdataparametros[".showViewInPopup"] = false;

$tdataparametros[".listAjax"] = false;
//	temporary
//$tdataparametros[".listAjax"] = false;

	$tdataparametros[".audit"] = true;

	$tdataparametros[".locking"] = false;


$pages = $tdataparametros[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataparametros[".edit"] = true;
	$tdataparametros[".afterEditAction"] = 0;
	$tdataparametros[".closePopupAfterEdit"] = 1;
	$tdataparametros[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdataparametros[".add"] = true;
$tdataparametros[".afterAddAction"] = 0;
$tdataparametros[".closePopupAfterAdd"] = 1;
$tdataparametros[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdataparametros[".list"] = true;
}



$tdataparametros[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataparametros[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataparametros[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataparametros[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataparametros[".printFriendly"] = true;
}



$tdataparametros[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataparametros[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataparametros[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataparametros[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataparametros[".ajaxCodeSnippetAdded"] = false;

$tdataparametros[".buttonsAdded"] = false;

$tdataparametros[".addPageEvents"] = false;

// use timepicker for search panel
$tdataparametros[".isUseTimeForSearch"] = false;


$tdataparametros[".badgeColor"] = "CD5C5C";


$tdataparametros[".allSearchFields"] = array();
$tdataparametros[".filterFields"] = array();
$tdataparametros[".requiredSearchFields"] = array();

$tdataparametros[".googleLikeFields"] = array();
$tdataparametros[".googleLikeFields"][] = "par_cod";
$tdataparametros[".googleLikeFields"][] = "par_descripcion";
$tdataparametros[".googleLikeFields"][] = "par_valor";
$tdataparametros[".googleLikeFields"][] = "par_valor_time";
$tdataparametros[".googleLikeFields"][] = "par_estado";
$tdataparametros[".googleLikeFields"][] = "par_anho";
$tdataparametros[".googleLikeFields"][] = "par_usuario";



$tdataparametros[".tableType"] = "list";

$tdataparametros[".printerPageOrientation"] = 0;
$tdataparametros[".nPrinterPageScale"] = 100;

$tdataparametros[".nPrinterSplitRecords"] = 40;

$tdataparametros[".geocodingEnabled"] = false;










$tdataparametros[".pageSize"] = 20;

$tdataparametros[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataparametros[".strOrderBy"] = $tstrOrderBy;

$tdataparametros[".orderindexes"] = array();


$tdataparametros[".sqlHead"] = "SELECT par_cod,  	par_descripcion,  	par_valor,  	par_valor_time,  	par_estado,  	par_anho,  	par_usuario";
$tdataparametros[".sqlFrom"] = "FROM \"public\".parametros";
$tdataparametros[".sqlWhereExpr"] = "";
$tdataparametros[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataparametros[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataparametros[".arrGroupsPerPage"] = $arrGPP;

$tdataparametros[".highlightSearchResults"] = true;

$tableKeysparametros = array();
$tableKeysparametros[] = "par_cod";
$tdataparametros[".Keys"] = $tableKeysparametros;


$tdataparametros[".hideMobileList"] = array();




//	par_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "par_cod";
	$fdata["GoodName"] = "par_cod";
	$fdata["ownerTable"] = "public.parametros";
	$fdata["Label"] = GetFieldLabel("public_parametros","par_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "par_cod";

		$fdata["sourceSingle"] = "par_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "par_cod";

	
	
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


	$tdataparametros["par_cod"] = $fdata;
		$tdataparametros[".searchableFields"][] = "par_cod";
//	par_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "par_descripcion";
	$fdata["GoodName"] = "par_descripcion";
	$fdata["ownerTable"] = "public.parametros";
	$fdata["Label"] = GetFieldLabel("public_parametros","par_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "par_descripcion";

		$fdata["sourceSingle"] = "par_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "par_descripcion";

	
	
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

	$edata = array("EditFormat" => "Readonly");

	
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


	$tdataparametros["par_descripcion"] = $fdata;
		$tdataparametros[".searchableFields"][] = "par_descripcion";
//	par_valor
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "par_valor";
	$fdata["GoodName"] = "par_valor";
	$fdata["ownerTable"] = "public.parametros";
	$fdata["Label"] = GetFieldLabel("public_parametros","par_valor");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "par_valor";

		$fdata["sourceSingle"] = "par_valor";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "par_valor";

	
	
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
			$edata["EditParams"].= " maxlength=255";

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


	$tdataparametros["par_valor"] = $fdata;
		$tdataparametros[".searchableFields"][] = "par_valor";
//	par_valor_time
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "par_valor_time";
	$fdata["GoodName"] = "par_valor_time";
	$fdata["ownerTable"] = "public.parametros";
	$fdata["Label"] = GetFieldLabel("public_parametros","par_valor_time");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "par_valor_time";

		$fdata["sourceSingle"] = "par_valor_time";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "par_valor_time";

	
	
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

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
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


	$tdataparametros["par_valor_time"] = $fdata;
		$tdataparametros[".searchableFields"][] = "par_valor_time";
//	par_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "par_estado";
	$fdata["GoodName"] = "par_estado";
	$fdata["ownerTable"] = "public.parametros";
	$fdata["Label"] = GetFieldLabel("public_parametros","par_estado");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "par_estado";

		$fdata["sourceSingle"] = "par_estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "par_estado";

	
	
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


	$tdataparametros["par_estado"] = $fdata;
		$tdataparametros[".searchableFields"][] = "par_estado";
//	par_anho
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "par_anho";
	$fdata["GoodName"] = "par_anho";
	$fdata["ownerTable"] = "public.parametros";
	$fdata["Label"] = GetFieldLabel("public_parametros","par_anho");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "par_anho";

		$fdata["sourceSingle"] = "par_anho";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "par_anho";

	
	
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
	$edata["LookupTable"] = "public.anhos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "numero";

	

	
	$edata["LookupOrderBy"] = "numero";

	
	
	
	

	
	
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


	$tdataparametros["par_anho"] = $fdata;
		$tdataparametros[".searchableFields"][] = "par_anho";
//	par_usuario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "par_usuario";
	$fdata["GoodName"] = "par_usuario";
	$fdata["ownerTable"] = "public.parametros";
	$fdata["Label"] = GetFieldLabel("public_parametros","par_usuario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "par_usuario";

		$fdata["sourceSingle"] = "par_usuario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "par_usuario";

	
	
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
	$edata["LookupTable"] = "public.usuarios";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "usu_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "usu_nombre";

	

	
	$edata["LookupOrderBy"] = "usu_cod";

	
	
	
	

	
	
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


	$tdataparametros["par_usuario"] = $fdata;
		$tdataparametros[".searchableFields"][] = "par_usuario";


$tables_data["public.parametros"]=&$tdataparametros;
$field_labels["public_parametros"] = &$fieldLabelsparametros;
$fieldToolTips["public_parametros"] = &$fieldToolTipsparametros;
$placeHolders["public_parametros"] = &$placeHoldersparametros;
$page_titles["public_parametros"] = &$pageTitlesparametros;


changeTextControlsToDate( "public.parametros" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.parametros"] = array();
//	public.usuarios
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.usuarios";
		$detailsParam["dOriginalTable"] = "public.usuarios";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "usuarios";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_usuarios");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.parametros"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.parametros"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.parametros"][$dIndex]["masterKeys"][]="par_usuario";

				$detailsTablesData["public.parametros"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.parametros"][$dIndex]["detailKeys"][]="usu_usuario";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.parametros"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_parametros()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "par_cod,  	par_descripcion,  	par_valor,  	par_valor_time,  	par_estado,  	par_anho,  	par_usuario";
$proto0["m_strFrom"] = "FROM \"public\".parametros";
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
	"m_strName" => "par_cod",
	"m_strTable" => "public.parametros",
	"m_srcTableName" => "public.parametros"
));

$proto6["m_sql"] = "par_cod";
$proto6["m_srcTableName"] = "public.parametros";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "par_descripcion",
	"m_strTable" => "public.parametros",
	"m_srcTableName" => "public.parametros"
));

$proto8["m_sql"] = "par_descripcion";
$proto8["m_srcTableName"] = "public.parametros";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "par_valor",
	"m_strTable" => "public.parametros",
	"m_srcTableName" => "public.parametros"
));

$proto10["m_sql"] = "par_valor";
$proto10["m_srcTableName"] = "public.parametros";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "par_valor_time",
	"m_strTable" => "public.parametros",
	"m_srcTableName" => "public.parametros"
));

$proto12["m_sql"] = "par_valor_time";
$proto12["m_srcTableName"] = "public.parametros";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "par_estado",
	"m_strTable" => "public.parametros",
	"m_srcTableName" => "public.parametros"
));

$proto14["m_sql"] = "par_estado";
$proto14["m_srcTableName"] = "public.parametros";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "par_anho",
	"m_strTable" => "public.parametros",
	"m_srcTableName" => "public.parametros"
));

$proto16["m_sql"] = "par_anho";
$proto16["m_srcTableName"] = "public.parametros";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "par_usuario",
	"m_strTable" => "public.parametros",
	"m_srcTableName" => "public.parametros"
));

$proto18["m_sql"] = "par_usuario";
$proto18["m_srcTableName"] = "public.parametros";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto20=array();
$proto20["m_link"] = "SQLL_MAIN";
			$proto21=array();
$proto21["m_strName"] = "public.parametros";
$proto21["m_srcTableName"] = "public.parametros";
$proto21["m_columns"] = array();
$proto21["m_columns"][] = "par_cod";
$proto21["m_columns"][] = "par_descripcion";
$proto21["m_columns"][] = "par_valor";
$proto21["m_columns"][] = "par_valor_time";
$proto21["m_columns"][] = "par_estado";
$proto21["m_columns"][] = "par_anho";
$proto21["m_columns"][] = "par_usuario";
$obj = new SQLTable($proto21);

$proto20["m_table"] = $obj;
$proto20["m_sql"] = "\"public\".parametros";
$proto20["m_alias"] = "";
$proto20["m_srcTableName"] = "public.parametros";
$proto22=array();
$proto22["m_sql"] = "";
$proto22["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto22["m_column"]=$obj;
$proto22["m_contained"] = array();
$proto22["m_strCase"] = "";
$proto22["m_havingmode"] = false;
$proto22["m_inBrackets"] = false;
$proto22["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto22);

$proto20["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto20);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.parametros";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_parametros = createSqlQuery_parametros();


	
		;

							

$tdataparametros[".sqlquery"] = $queryData_parametros;



$tdataparametros[".hasEvents"] = false;

?>