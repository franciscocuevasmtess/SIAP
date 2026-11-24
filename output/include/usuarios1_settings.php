<?php
$tdatausuarios1 = array();
$tdatausuarios1[".searchableFields"] = array();
$tdatausuarios1[".ShortName"] = "usuarios1";
$tdatausuarios1[".OwnerID"] = "usu_cod";
$tdatausuarios1[".OriginalTable"] = "public.usuarios";


$tdatausuarios1[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatausuarios1[".originalPagesByType"] = $tdatausuarios1[".pagesByType"];
$tdatausuarios1[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatausuarios1[".originalPages"] = $tdatausuarios1[".pages"];
$tdatausuarios1[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"import\":\"import\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatausuarios1[".originalDefaultPages"] = $tdatausuarios1[".defaultPages"];

//	field labels
$fieldLabelsusuarios1 = array();
$fieldToolTipsusuarios1 = array();
$pageTitlesusuarios1 = array();
$placeHoldersusuarios1 = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsusuarios1["Spanish"] = array();
	$fieldToolTipsusuarios1["Spanish"] = array();
	$placeHoldersusuarios1["Spanish"] = array();
	$pageTitlesusuarios1["Spanish"] = array();
	$fieldLabelsusuarios1["Spanish"]["usu_cod"] = "Código";
	$fieldToolTipsusuarios1["Spanish"]["usu_cod"] = "";
	$placeHoldersusuarios1["Spanish"]["usu_cod"] = "";
	$fieldLabelsusuarios1["Spanish"]["usu_usuario"] = "Usuario";
	$fieldToolTipsusuarios1["Spanish"]["usu_usuario"] = "";
	$placeHoldersusuarios1["Spanish"]["usu_usuario"] = "";
	$fieldLabelsusuarios1["Spanish"]["usu_contrasenha"] = "Contraseña";
	$fieldToolTipsusuarios1["Spanish"]["usu_contrasenha"] = "";
	$placeHoldersusuarios1["Spanish"]["usu_contrasenha"] = "";
	$fieldLabelsusuarios1["Spanish"]["usu_nombre"] = "Nombre";
	$fieldToolTipsusuarios1["Spanish"]["usu_nombre"] = "";
	$placeHoldersusuarios1["Spanish"]["usu_nombre"] = "";
	$fieldLabelsusuarios1["Spanish"]["usu_dependencia"] = "Dependencia";
	$fieldToolTipsusuarios1["Spanish"]["usu_dependencia"] = "";
	$placeHoldersusuarios1["Spanish"]["usu_dependencia"] = "";
	$fieldLabelsusuarios1["Spanish"]["usu_personal"] = "Funcionario";
	$fieldToolTipsusuarios1["Spanish"]["usu_personal"] = "";
	$placeHoldersusuarios1["Spanish"]["usu_personal"] = "";
	$fieldLabelsusuarios1["Spanish"]["usu_correo"] = "Email Institucional";
	$fieldToolTipsusuarios1["Spanish"]["usu_correo"] = "";
	$placeHoldersusuarios1["Spanish"]["usu_correo"] = "";
	$fieldLabelsusuarios1["Spanish"]["rol"] = "Rol";
	$fieldToolTipsusuarios1["Spanish"]["rol"] = "";
	$placeHoldersusuarios1["Spanish"]["rol"] = "";
	$fieldLabelsusuarios1["Spanish"]["active"] = "Active";
	$fieldToolTipsusuarios1["Spanish"]["active"] = "";
	$placeHoldersusuarios1["Spanish"]["active"] = "";
	if (count($fieldToolTipsusuarios1["Spanish"]))
		$tdatausuarios1[".isUseToolTips"] = true;
}


	$tdatausuarios1[".NCSearch"] = true;



$tdatausuarios1[".shortTableName"] = "usuarios1";
$tdatausuarios1[".nSecOptions"] = 0;

$tdatausuarios1[".mainTableOwnerID"] = "usu_cod";
$tdatausuarios1[".entityType"] = 1;
$tdatausuarios1[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatausuarios1[".strOriginalTableName"] = "public.usuarios";

	



$tdatausuarios1[".showAddInPopup"] = false;

$tdatausuarios1[".showEditInPopup"] = false;

$tdatausuarios1[".showViewInPopup"] = false;

$tdatausuarios1[".listAjax"] = false;
//	temporary
//$tdatausuarios1[".listAjax"] = false;

	$tdatausuarios1[".audit"] = true;

	$tdatausuarios1[".locking"] = false;


$pages = $tdatausuarios1[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatausuarios1[".edit"] = true;
	$tdatausuarios1[".afterEditAction"] = 1;
	$tdatausuarios1[".closePopupAfterEdit"] = 0;
	$tdatausuarios1[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatausuarios1[".add"] = true;
$tdatausuarios1[".afterAddAction"] = 1;
$tdatausuarios1[".closePopupAfterAdd"] = 1;
$tdatausuarios1[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatausuarios1[".list"] = true;
}



$tdatausuarios1[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatausuarios1[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatausuarios1[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatausuarios1[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatausuarios1[".printFriendly"] = true;
}



$tdatausuarios1[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatausuarios1[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatausuarios1[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatausuarios1[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatausuarios1[".ajaxCodeSnippetAdded"] = false;

$tdatausuarios1[".buttonsAdded"] = false;

$tdatausuarios1[".addPageEvents"] = true;

// use timepicker for search panel
$tdatausuarios1[".isUseTimeForSearch"] = false;


$tdatausuarios1[".badgeColor"] = "5F9EA0";


$tdatausuarios1[".allSearchFields"] = array();
$tdatausuarios1[".filterFields"] = array();
$tdatausuarios1[".requiredSearchFields"] = array();

$tdatausuarios1[".googleLikeFields"] = array();
$tdatausuarios1[".googleLikeFields"][] = "usu_cod";
$tdatausuarios1[".googleLikeFields"][] = "usu_usuario";
$tdatausuarios1[".googleLikeFields"][] = "usu_contrasenha";
$tdatausuarios1[".googleLikeFields"][] = "usu_nombre";
$tdatausuarios1[".googleLikeFields"][] = "usu_dependencia";
$tdatausuarios1[".googleLikeFields"][] = "usu_personal";
$tdatausuarios1[".googleLikeFields"][] = "usu_correo";
$tdatausuarios1[".googleLikeFields"][] = "rol";
$tdatausuarios1[".googleLikeFields"][] = "active";



$tdatausuarios1[".tableType"] = "list";

$tdatausuarios1[".printerPageOrientation"] = 0;
$tdatausuarios1[".nPrinterPageScale"] = 100;

$tdatausuarios1[".nPrinterSplitRecords"] = 40;

$tdatausuarios1[".geocodingEnabled"] = false;










$tdatausuarios1[".pageSize"] = 20;

$tdatausuarios1[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatausuarios1[".strOrderBy"] = $tstrOrderBy;

$tdatausuarios1[".orderindexes"] = array();


$tdatausuarios1[".sqlHead"] = "SELECT usu_cod,  usu_usuario,  usu_contrasenha,  usu_nombre,  usu_dependencia,  usu_personal,  usu_correo,  rol,  active";
$tdatausuarios1[".sqlFrom"] = "FROM \"public\".usuarios";
$tdatausuarios1[".sqlWhereExpr"] = "";
$tdatausuarios1[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatausuarios1[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatausuarios1[".arrGroupsPerPage"] = $arrGPP;

$tdatausuarios1[".highlightSearchResults"] = true;

$tableKeysusuarios1 = array();
$tableKeysusuarios1[] = "usu_cod";
$tdatausuarios1[".Keys"] = $tableKeysusuarios1;


$tdatausuarios1[".hideMobileList"] = array();




//	usu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "usu_cod";
	$fdata["GoodName"] = "usu_cod";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios","usu_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "usu_cod";

		$fdata["sourceSingle"] = "usu_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usu_cod";

	
	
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


	$tdatausuarios1["usu_cod"] = $fdata;
		$tdatausuarios1[".searchableFields"][] = "usu_cod";
//	usu_usuario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "usu_usuario";
	$fdata["GoodName"] = "usu_usuario";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios","usu_usuario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "usu_usuario";

		$fdata["sourceSingle"] = "usu_usuario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usu_usuario";

	
	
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


	$tdatausuarios1["usu_usuario"] = $fdata;
		$tdatausuarios1[".searchableFields"][] = "usu_usuario";
//	usu_contrasenha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "usu_contrasenha";
	$fdata["GoodName"] = "usu_contrasenha";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios","usu_contrasenha");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "usu_contrasenha";

		$fdata["sourceSingle"] = "usu_contrasenha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usu_contrasenha";

	
	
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


	$tdatausuarios1["usu_contrasenha"] = $fdata;
		$tdatausuarios1[".searchableFields"][] = "usu_contrasenha";
//	usu_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "usu_nombre";
	$fdata["GoodName"] = "usu_nombre";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios","usu_nombre");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "usu_nombre";

		$fdata["sourceSingle"] = "usu_nombre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usu_nombre";

	
	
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


	$tdatausuarios1["usu_nombre"] = $fdata;
		$tdatausuarios1[".searchableFields"][] = "usu_nombre";
//	usu_dependencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "usu_dependencia";
	$fdata["GoodName"] = "usu_dependencia";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios","usu_dependencia");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "usu_dependencia";

		$fdata["sourceSingle"] = "usu_dependencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usu_dependencia";

	
	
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
	$edata["LookupTable"] = "public.dependencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "dep_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "dep_descripcion";

	

	
	$edata["LookupOrderBy"] = "dep_descripcion";

	
	
	
	

	
	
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


	$tdatausuarios1["usu_dependencia"] = $fdata;
		$tdatausuarios1[".searchableFields"][] = "usu_dependencia";
//	usu_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "usu_personal";
	$fdata["GoodName"] = "usu_personal";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios","usu_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "usu_personal";

		$fdata["sourceSingle"] = "usu_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usu_personal";

	
	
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
	$edata["LinkFieldType"] = 3;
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


	$tdatausuarios1["usu_personal"] = $fdata;
		$tdatausuarios1[".searchableFields"][] = "usu_personal";
//	usu_correo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "usu_correo";
	$fdata["GoodName"] = "usu_correo";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios","usu_correo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "usu_correo";

		$fdata["sourceSingle"] = "usu_correo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usu_correo";

	
	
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
			$edata["EditParams"].= " maxlength=100";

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


	$tdatausuarios1["usu_correo"] = $fdata;
		$tdatausuarios1[".searchableFields"][] = "usu_correo";
//	rol
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "rol";
	$fdata["GoodName"] = "rol";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios","rol");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "rol";

		$fdata["sourceSingle"] = "rol";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rol";

	
	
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


	$tdatausuarios1["rol"] = $fdata;
		$tdatausuarios1[".searchableFields"][] = "rol";
//	active
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "active";
	$fdata["GoodName"] = "active";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios","active");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "active";

		$fdata["sourceSingle"] = "active";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "active";

	
	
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


	$tdatausuarios1["active"] = $fdata;
		$tdatausuarios1[".searchableFields"][] = "active";


$tables_data["usuarios"]=&$tdatausuarios1;
$field_labels["usuarios"] = &$fieldLabelsusuarios1;
$fieldToolTips["usuarios"] = &$fieldToolTipsusuarios1;
$placeHolders["usuarios"] = &$placeHoldersusuarios1;
$page_titles["usuarios"] = &$pageTitlesusuarios1;


changeTextControlsToDate( "usuarios" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["usuarios"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["usuarios"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_usuarios1()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "usu_cod,  usu_usuario,  usu_contrasenha,  usu_nombre,  usu_dependencia,  usu_personal,  usu_correo,  rol,  active";
$proto0["m_strFrom"] = "FROM \"public\".usuarios";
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
	"m_strName" => "usu_cod",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios"
));

$proto6["m_sql"] = "usu_cod";
$proto6["m_srcTableName"] = "usuarios";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_usuario",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios"
));

$proto8["m_sql"] = "usu_usuario";
$proto8["m_srcTableName"] = "usuarios";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_contrasenha",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios"
));

$proto10["m_sql"] = "usu_contrasenha";
$proto10["m_srcTableName"] = "usuarios";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_nombre",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios"
));

$proto12["m_sql"] = "usu_nombre";
$proto12["m_srcTableName"] = "usuarios";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_dependencia",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios"
));

$proto14["m_sql"] = "usu_dependencia";
$proto14["m_srcTableName"] = "usuarios";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_personal",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios"
));

$proto16["m_sql"] = "usu_personal";
$proto16["m_srcTableName"] = "usuarios";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_correo",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios"
));

$proto18["m_sql"] = "usu_correo";
$proto18["m_srcTableName"] = "usuarios";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "rol",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios"
));

$proto20["m_sql"] = "rol";
$proto20["m_srcTableName"] = "usuarios";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "active",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios"
));

$proto22["m_sql"] = "active";
$proto22["m_srcTableName"] = "usuarios";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto24=array();
$proto24["m_link"] = "SQLL_MAIN";
			$proto25=array();
$proto25["m_strName"] = "public.usuarios";
$proto25["m_srcTableName"] = "usuarios";
$proto25["m_columns"] = array();
$proto25["m_columns"][] = "usu_cod";
$proto25["m_columns"][] = "usu_usuario";
$proto25["m_columns"][] = "usu_contrasenha";
$proto25["m_columns"][] = "usu_nombre";
$proto25["m_columns"][] = "usu_dependencia";
$proto25["m_columns"][] = "usu_personal";
$proto25["m_columns"][] = "usu_correo";
$proto25["m_columns"][] = "active";
$proto25["m_columns"][] = "rol";
$proto25["m_columns"][] = "two_factor";
$proto25["m_columns"][] = "totp";
$obj = new SQLTable($proto25);

$proto24["m_table"] = $obj;
$proto24["m_sql"] = "\"public\".usuarios";
$proto24["m_alias"] = "";
$proto24["m_srcTableName"] = "usuarios";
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
$proto0["m_srcTableName"]="usuarios";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_usuarios1 = createSqlQuery_usuarios1();


	
		;

									

$tdatausuarios1[".sqlquery"] = $queryData_usuarios1;



include_once(getabspath("include/usuarios1_events.php"));
$tdatausuarios1[".hasEvents"] = true;

?>