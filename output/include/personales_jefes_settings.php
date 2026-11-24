<?php
$tdatapersonales_jefes = array();
$tdatapersonales_jefes[".searchableFields"] = array();
$tdatapersonales_jefes[".ShortName"] = "personales_jefes";
$tdatapersonales_jefes[".OwnerID"] = "";
$tdatapersonales_jefes[".OriginalTable"] = "public.personales";


$tdatapersonales_jefes[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatapersonales_jefes[".originalPagesByType"] = $tdatapersonales_jefes[".pagesByType"];
$tdatapersonales_jefes[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatapersonales_jefes[".originalPages"] = $tdatapersonales_jefes[".pages"];
$tdatapersonales_jefes[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatapersonales_jefes[".originalDefaultPages"] = $tdatapersonales_jefes[".defaultPages"];

//	field labels
$fieldLabelspersonales_jefes = array();
$fieldToolTipspersonales_jefes = array();
$pageTitlespersonales_jefes = array();
$placeHolderspersonales_jefes = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelspersonales_jefes["Spanish"] = array();
	$fieldToolTipspersonales_jefes["Spanish"] = array();
	$placeHolderspersonales_jefes["Spanish"] = array();
	$pageTitlespersonales_jefes["Spanish"] = array();
	$fieldLabelspersonales_jefes["Spanish"]["per_cod"] = "Código";
	$fieldToolTipspersonales_jefes["Spanish"]["per_cod"] = "";
	$placeHolderspersonales_jefes["Spanish"]["per_cod"] = "";
	$fieldLabelspersonales_jefes["Spanish"]["per_nombre"] = "Nombre";
	$fieldToolTipspersonales_jefes["Spanish"]["per_nombre"] = "";
	$placeHolderspersonales_jefes["Spanish"]["per_nombre"] = "";
	$fieldLabelspersonales_jefes["Spanish"]["per_apellido"] = "Apellido";
	$fieldToolTipspersonales_jefes["Spanish"]["per_apellido"] = "";
	$placeHolderspersonales_jefes["Spanish"]["per_apellido"] = "";
	$fieldLabelspersonales_jefes["Spanish"]["per_ci"] = "C.I.";
	$fieldToolTipspersonales_jefes["Spanish"]["per_ci"] = "";
	$placeHolderspersonales_jefes["Spanish"]["per_ci"] = "";
	$fieldLabelspersonales_jefes["Spanish"]["car_descri"] = "Cargo";
	$fieldToolTipspersonales_jefes["Spanish"]["car_descri"] = "";
	$placeHolderspersonales_jefes["Spanish"]["car_descri"] = "";
	$fieldLabelspersonales_jefes["Spanish"]["tic_descripcion"] = "Descripción";
	$fieldToolTipspersonales_jefes["Spanish"]["tic_descripcion"] = "";
	$placeHolderspersonales_jefes["Spanish"]["tic_descripcion"] = "";
	$fieldLabelspersonales_jefes["Spanish"]["per_email_instit"] = "Email Institucional";
	$fieldToolTipspersonales_jefes["Spanish"]["per_email_instit"] = "";
	$placeHolderspersonales_jefes["Spanish"]["per_email_instit"] = "";
	if (count($fieldToolTipspersonales_jefes["Spanish"]))
		$tdatapersonales_jefes[".isUseToolTips"] = true;
}


	$tdatapersonales_jefes[".NCSearch"] = true;



$tdatapersonales_jefes[".shortTableName"] = "personales_jefes";
$tdatapersonales_jefes[".nSecOptions"] = 0;

$tdatapersonales_jefes[".mainTableOwnerID"] = "";
$tdatapersonales_jefes[".entityType"] = 1;
$tdatapersonales_jefes[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatapersonales_jefes[".strOriginalTableName"] = "public.personales";

	



$tdatapersonales_jefes[".showAddInPopup"] = false;

$tdatapersonales_jefes[".showEditInPopup"] = false;

$tdatapersonales_jefes[".showViewInPopup"] = false;

$tdatapersonales_jefes[".listAjax"] = false;
//	temporary
//$tdatapersonales_jefes[".listAjax"] = false;

	$tdatapersonales_jefes[".audit"] = true;

	$tdatapersonales_jefes[".locking"] = false;


$pages = $tdatapersonales_jefes[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatapersonales_jefes[".edit"] = true;
	$tdatapersonales_jefes[".afterEditAction"] = 0;
	$tdatapersonales_jefes[".closePopupAfterEdit"] = 1;
	$tdatapersonales_jefes[".afterEditActionDetTable"] = "public.codigos_reloj";
}

if( $pages[PAGE_ADD] ) {
$tdatapersonales_jefes[".add"] = true;
$tdatapersonales_jefes[".afterAddAction"] = 0;
$tdatapersonales_jefes[".closePopupAfterAdd"] = 1;
$tdatapersonales_jefes[".afterAddActionDetTable"] = "public.codigos_reloj";
}

if( $pages[PAGE_LIST] ) {
	$tdatapersonales_jefes[".list"] = true;
}



$tdatapersonales_jefes[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatapersonales_jefes[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatapersonales_jefes[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatapersonales_jefes[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatapersonales_jefes[".printFriendly"] = true;
}



$tdatapersonales_jefes[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatapersonales_jefes[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatapersonales_jefes[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatapersonales_jefes[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatapersonales_jefes[".ajaxCodeSnippetAdded"] = false;

$tdatapersonales_jefes[".buttonsAdded"] = false;

$tdatapersonales_jefes[".addPageEvents"] = false;

// use timepicker for search panel
$tdatapersonales_jefes[".isUseTimeForSearch"] = false;


$tdatapersonales_jefes[".badgeColor"] = "4169E1";


$tdatapersonales_jefes[".allSearchFields"] = array();
$tdatapersonales_jefes[".filterFields"] = array();
$tdatapersonales_jefes[".requiredSearchFields"] = array();

$tdatapersonales_jefes[".googleLikeFields"] = array();
$tdatapersonales_jefes[".googleLikeFields"][] = "per_cod";
$tdatapersonales_jefes[".googleLikeFields"][] = "per_nombre";
$tdatapersonales_jefes[".googleLikeFields"][] = "per_apellido";
$tdatapersonales_jefes[".googleLikeFields"][] = "per_ci";
$tdatapersonales_jefes[".googleLikeFields"][] = "car_descri";
$tdatapersonales_jefes[".googleLikeFields"][] = "tic_descripcion";
$tdatapersonales_jefes[".googleLikeFields"][] = "per_email_instit";



$tdatapersonales_jefes[".tableType"] = "list";

$tdatapersonales_jefes[".printerPageOrientation"] = 0;
$tdatapersonales_jefes[".nPrinterPageScale"] = 100;

$tdatapersonales_jefes[".nPrinterSplitRecords"] = 40;

$tdatapersonales_jefes[".geocodingEnabled"] = false;










$tdatapersonales_jefes[".pageSize"] = 20;

$tdatapersonales_jefes[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY p.per_apellido";
$tdatapersonales_jefes[".strOrderBy"] = $tstrOrderBy;

$tdatapersonales_jefes[".orderindexes"] = array();
			$tdatapersonales_jefes[".orderindexes"][] = array(3, (1 ? "ASC" : "DESC"), "p.per_apellido");


$tdatapersonales_jefes[".sqlHead"] = "SELECT p.per_cod,  p.per_nombre,  p.per_apellido,  p.per_ci,  c.car_descri,  tc.tic_descripcion,  p.per_email_instit";
$tdatapersonales_jefes[".sqlFrom"] = "FROM \"public\".personales AS p  INNER JOIN \"public\".cargos AS c ON p.cargos_car_cod = c.car_cod  INNER JOIN \"public\".tipo_cargos AS tc ON c.car_cod_tipo_cargo = tc.tic_cod";
$tdatapersonales_jefes[".sqlWhereExpr"] = "(tc.tic_cod IN (1, 2))";
$tdatapersonales_jefes[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapersonales_jefes[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapersonales_jefes[".arrGroupsPerPage"] = $arrGPP;

$tdatapersonales_jefes[".highlightSearchResults"] = true;

$tableKeyspersonales_jefes = array();
$tableKeyspersonales_jefes[] = "per_cod";
$tdatapersonales_jefes[".Keys"] = $tableKeyspersonales_jefes;


$tdatapersonales_jefes[".hideMobileList"] = array();




//	per_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "per_cod";
	$fdata["GoodName"] = "per_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_jefes","per_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "per_cod";

		$fdata["sourceSingle"] = "per_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p.per_cod";

	
	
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


	$tdatapersonales_jefes["per_cod"] = $fdata;
		$tdatapersonales_jefes[".searchableFields"][] = "per_cod";
//	per_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "per_nombre";
	$fdata["GoodName"] = "per_nombre";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_jefes","per_nombre");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_nombre";

		$fdata["sourceSingle"] = "per_nombre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p.per_nombre";

	
	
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
			$edata["EditParams"].= " maxlength=60";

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


	$tdatapersonales_jefes["per_nombre"] = $fdata;
		$tdatapersonales_jefes[".searchableFields"][] = "per_nombre";
//	per_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "per_apellido";
	$fdata["GoodName"] = "per_apellido";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_jefes","per_apellido");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_apellido";

		$fdata["sourceSingle"] = "per_apellido";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p.per_apellido";

	
	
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
			$edata["EditParams"].= " maxlength=60";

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


	$tdatapersonales_jefes["per_apellido"] = $fdata;
		$tdatapersonales_jefes[".searchableFields"][] = "per_apellido";
//	per_ci
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "per_ci";
	$fdata["GoodName"] = "per_ci";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_jefes","per_ci");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_ci";

		$fdata["sourceSingle"] = "per_ci";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p.per_ci";

	
	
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
			$edata["EditParams"].= " maxlength=20";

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


	$tdatapersonales_jefes["per_ci"] = $fdata;
		$tdatapersonales_jefes[".searchableFields"][] = "per_ci";
//	car_descri
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "car_descri";
	$fdata["GoodName"] = "car_descri";
	$fdata["ownerTable"] = "public.cargos";
	$fdata["Label"] = GetFieldLabel("personales_jefes","car_descri");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "car_descri";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "c.car_descri";

	
	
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


	$tdatapersonales_jefes["car_descri"] = $fdata;
		$tdatapersonales_jefes[".searchableFields"][] = "car_descri";
//	tic_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "tic_descripcion";
	$fdata["GoodName"] = "tic_descripcion";
	$fdata["ownerTable"] = "public.tipo_cargos";
	$fdata["Label"] = GetFieldLabel("personales_jefes","tic_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tic_descripcion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tc.tic_descripcion";

	
	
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


	$tdatapersonales_jefes["tic_descripcion"] = $fdata;
		$tdatapersonales_jefes[".searchableFields"][] = "tic_descripcion";
//	per_email_instit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "per_email_instit";
	$fdata["GoodName"] = "per_email_instit";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_jefes","per_email_instit");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_email_instit";

		$fdata["sourceSingle"] = "per_email_instit";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p.per_email_instit";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdatapersonales_jefes["per_email_instit"] = $fdata;
		$tdatapersonales_jefes[".searchableFields"][] = "per_email_instit";


$tables_data["personales_jefes"]=&$tdatapersonales_jefes;
$field_labels["personales_jefes"] = &$fieldLabelspersonales_jefes;
$fieldToolTips["personales_jefes"] = &$fieldToolTipspersonales_jefes;
$placeHolders["personales_jefes"] = &$placeHolderspersonales_jefes;
$page_titles["personales_jefes"] = &$pageTitlespersonales_jefes;


changeTextControlsToDate( "personales_jefes" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["personales_jefes"] = array();
//	public.codigos_reloj
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.codigos_reloj";
		$detailsParam["dOriginalTable"] = "public.codigos_reloj";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "codigos_reloj";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_codigos_reloj");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["personales_jefes"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_jefes"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_jefes"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_jefes"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_jefes"][$dIndex]["detailKeys"][]="rel_cod_persona";
//	public.contratos
	
	

		$dIndex = 1;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.contratos";
		$detailsParam["dOriginalTable"] = "public.contratos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "contratos";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_contratos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["personales_jefes"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_jefes"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_jefes"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_jefes"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_jefes"][$dIndex]["detailKeys"][]="con_cod_personal";
//	public.legajos
	
	

		$dIndex = 2;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.legajos";
		$detailsParam["dOriginalTable"] = "public.legajos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "legajos";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_legajos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["personales_jefes"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_jefes"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_jefes"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_jefes"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_jefes"][$dIndex]["detailKeys"][]="leg_cod_personal";
//	public.turnos
	
	

		$dIndex = 3;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.turnos";
		$detailsParam["dOriginalTable"] = "public.turnos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "turnos";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_turnos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["personales_jefes"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_jefes"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_jefes"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_jefes"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_jefes"][$dIndex]["detailKeys"][]="tur_cod_personal";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["personales_jefes"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_personales_jefes()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "p.per_cod,  p.per_nombre,  p.per_apellido,  p.per_ci,  c.car_descri,  tc.tic_descripcion,  p.per_email_instit";
$proto0["m_strFrom"] = "FROM \"public\".personales AS p  INNER JOIN \"public\".cargos AS c ON p.cargos_car_cod = c.car_cod  INNER JOIN \"public\".tipo_cargos AS tc ON c.car_cod_tipo_cargo = tc.tic_cod";
$proto0["m_strWhere"] = "(tc.tic_cod IN (1, 2))";
$proto0["m_strOrderBy"] = "ORDER BY p.per_apellido";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "tc.tic_cod IN (1, 2)";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "tic_cod",
	"m_strTable" => "tc",
	"m_srcTableName" => "personales_jefes"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "IN (1, 2)";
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
	"m_strName" => "per_cod",
	"m_strTable" => "p",
	"m_srcTableName" => "personales_jefes"
));

$proto6["m_sql"] = "p.per_cod";
$proto6["m_srcTableName"] = "personales_jefes";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nombre",
	"m_strTable" => "p",
	"m_srcTableName" => "personales_jefes"
));

$proto8["m_sql"] = "p.per_nombre";
$proto8["m_srcTableName"] = "personales_jefes";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "p",
	"m_srcTableName" => "personales_jefes"
));

$proto10["m_sql"] = "p.per_apellido";
$proto10["m_srcTableName"] = "personales_jefes";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ci",
	"m_strTable" => "p",
	"m_srcTableName" => "personales_jefes"
));

$proto12["m_sql"] = "p.per_ci";
$proto12["m_srcTableName"] = "personales_jefes";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "car_descri",
	"m_strTable" => "c",
	"m_srcTableName" => "personales_jefes"
));

$proto14["m_sql"] = "c.car_descri";
$proto14["m_srcTableName"] = "personales_jefes";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "tic_descripcion",
	"m_strTable" => "tc",
	"m_srcTableName" => "personales_jefes"
));

$proto16["m_sql"] = "tc.tic_descripcion";
$proto16["m_srcTableName"] = "personales_jefes";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "per_email_instit",
	"m_strTable" => "p",
	"m_srcTableName" => "personales_jefes"
));

$proto18["m_sql"] = "p.per_email_instit";
$proto18["m_srcTableName"] = "personales_jefes";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto20=array();
$proto20["m_link"] = "SQLL_MAIN";
			$proto21=array();
$proto21["m_strName"] = "public.personales";
$proto21["m_srcTableName"] = "personales_jefes";
$proto21["m_columns"] = array();
$proto21["m_columns"][] = "per_cod";
$proto21["m_columns"][] = "categoria_cat_codigo";
$proto21["m_columns"][] = "departamentos_dep_cod";
$proto21["m_columns"][] = "dependencias_dep_cod";
$proto21["m_columns"][] = "paises_pai_cod";
$proto21["m_columns"][] = "ciudades_ciu_cod";
$proto21["m_columns"][] = "profesiones_pro_cod";
$proto21["m_columns"][] = "per_profesional";
$proto21["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto21["m_columns"][] = "per_institucion_origen";
$proto21["m_columns"][] = "cargos_car_cod";
$proto21["m_columns"][] = "per_nombre";
$proto21["m_columns"][] = "per_apellido";
$proto21["m_columns"][] = "per_ci";
$proto21["m_columns"][] = "per_sexo";
$proto21["m_columns"][] = "per_nacimiento";
$proto21["m_columns"][] = "per_est_civil";
$proto21["m_columns"][] = "per_gruposangre";
$proto21["m_columns"][] = "per_pcd";
$proto21["m_columns"][] = "per_domicilio";
$proto21["m_columns"][] = "per_barrio";
$proto21["m_columns"][] = "per_teleparticular";
$proto21["m_columns"][] = "per_telecelular";
$proto21["m_columns"][] = "per_email_part";
$proto21["m_columns"][] = "per_email_instit";
$proto21["m_columns"][] = "per_ruc";
$proto21["m_columns"][] = "per_contacto_eme";
$proto21["m_columns"][] = "per_tele_emer";
$proto21["m_columns"][] = "per_ingreso";
$proto21["m_columns"][] = "per_nombramiento";
$proto21["m_columns"][] = "per_estado";
$proto21["m_columns"][] = "per_usuario";
$proto21["m_columns"][] = "per_sede";
$obj = new SQLTable($proto21);

$proto20["m_table"] = $obj;
$proto20["m_sql"] = "\"public\".personales AS p";
$proto20["m_alias"] = "p";
$proto20["m_srcTableName"] = "personales_jefes";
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
												$proto24=array();
$proto24["m_link"] = "SQLL_INNERJOIN";
			$proto25=array();
$proto25["m_strName"] = "public.cargos";
$proto25["m_srcTableName"] = "personales_jefes";
$proto25["m_columns"] = array();
$proto25["m_columns"][] = "car_cod";
$proto25["m_columns"][] = "car_descri";
$proto25["m_columns"][] = "car_cod_tipo_cargo";
$obj = new SQLTable($proto25);

$proto24["m_table"] = $obj;
$proto24["m_sql"] = "INNER JOIN \"public\".cargos AS c ON p.cargos_car_cod = c.car_cod";
$proto24["m_alias"] = "c";
$proto24["m_srcTableName"] = "personales_jefes";
$proto26=array();
$proto26["m_sql"] = "c.car_cod = p.cargos_car_cod";
$proto26["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "car_cod",
	"m_strTable" => "c",
	"m_srcTableName" => "personales_jefes"
));

$proto26["m_column"]=$obj;
$proto26["m_contained"] = array();
$proto26["m_strCase"] = "= p.cargos_car_cod";
$proto26["m_havingmode"] = false;
$proto26["m_inBrackets"] = false;
$proto26["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto26);

$proto24["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto24);

$proto0["m_fromlist"][]=$obj;
												$proto28=array();
$proto28["m_link"] = "SQLL_INNERJOIN";
			$proto29=array();
$proto29["m_strName"] = "public.tipo_cargos";
$proto29["m_srcTableName"] = "personales_jefes";
$proto29["m_columns"] = array();
$proto29["m_columns"][] = "tic_cod";
$proto29["m_columns"][] = "tic_descripcion";
$obj = new SQLTable($proto29);

$proto28["m_table"] = $obj;
$proto28["m_sql"] = "INNER JOIN \"public\".tipo_cargos AS tc ON c.car_cod_tipo_cargo = tc.tic_cod";
$proto28["m_alias"] = "tc";
$proto28["m_srcTableName"] = "personales_jefes";
$proto30=array();
$proto30["m_sql"] = "tc.tic_cod = c.car_cod_tipo_cargo";
$proto30["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "tic_cod",
	"m_strTable" => "tc",
	"m_srcTableName" => "personales_jefes"
));

$proto30["m_column"]=$obj;
$proto30["m_contained"] = array();
$proto30["m_strCase"] = "= c.car_cod_tipo_cargo";
$proto30["m_havingmode"] = false;
$proto30["m_inBrackets"] = false;
$proto30["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto30);

$proto28["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto28);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto32=array();
						$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "p",
	"m_srcTableName" => "personales_jefes"
));

$proto32["m_column"]=$obj;
$proto32["m_bAsc"] = 1;
$proto32["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto32);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="personales_jefes";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_personales_jefes = createSqlQuery_personales_jefes();


	
		;

							

$tdatapersonales_jefes[".sqlquery"] = $queryData_personales_jefes;



include_once(getabspath("include/personales_jefes_events.php"));
$tdatapersonales_jefes[".hasEvents"] = true;

?>