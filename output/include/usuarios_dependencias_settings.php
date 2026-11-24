<?php
$tdatausuarios_dependencias = array();
$tdatausuarios_dependencias[".searchableFields"] = array();
$tdatausuarios_dependencias[".ShortName"] = "usuarios_dependencias";
$tdatausuarios_dependencias[".OwnerID"] = "";
$tdatausuarios_dependencias[".OriginalTable"] = "public.usuarios";


$tdatausuarios_dependencias[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" );
$tdatausuarios_dependencias[".originalPagesByType"] = $tdatausuarios_dependencias[".pagesByType"];
$tdatausuarios_dependencias[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"]}" ) );
$tdatausuarios_dependencias[".originalPages"] = $tdatausuarios_dependencias[".pages"];
$tdatausuarios_dependencias[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"list\":\"list\",\"print\":\"print1\",\"search\":\"search\"}" );
$tdatausuarios_dependencias[".originalDefaultPages"] = $tdatausuarios_dependencias[".defaultPages"];

//	field labels
$fieldLabelsusuarios_dependencias = array();
$fieldToolTipsusuarios_dependencias = array();
$pageTitlesusuarios_dependencias = array();
$placeHoldersusuarios_dependencias = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsusuarios_dependencias["Spanish"] = array();
	$fieldToolTipsusuarios_dependencias["Spanish"] = array();
	$placeHoldersusuarios_dependencias["Spanish"] = array();
	$pageTitlesusuarios_dependencias["Spanish"] = array();
	$fieldLabelsusuarios_dependencias["Spanish"]["usu_cod"] = "Usu Cod";
	$fieldToolTipsusuarios_dependencias["Spanish"]["usu_cod"] = "";
	$placeHoldersusuarios_dependencias["Spanish"]["usu_cod"] = "";
	$fieldLabelsusuarios_dependencias["Spanish"]["usu_usuario"] = "Usuario";
	$fieldToolTipsusuarios_dependencias["Spanish"]["usu_usuario"] = "";
	$placeHoldersusuarios_dependencias["Spanish"]["usu_usuario"] = "";
	$fieldLabelsusuarios_dependencias["Spanish"]["usu_contrasenha"] = "Contraseña";
	$fieldToolTipsusuarios_dependencias["Spanish"]["usu_contrasenha"] = "";
	$placeHoldersusuarios_dependencias["Spanish"]["usu_contrasenha"] = "";
	$fieldLabelsusuarios_dependencias["Spanish"]["usu_nombre"] = "Nombre";
	$fieldToolTipsusuarios_dependencias["Spanish"]["usu_nombre"] = "";
	$placeHoldersusuarios_dependencias["Spanish"]["usu_nombre"] = "";
	$fieldLabelsusuarios_dependencias["Spanish"]["usu_dependencia"] = "Dependencia";
	$fieldToolTipsusuarios_dependencias["Spanish"]["usu_dependencia"] = "";
	$placeHoldersusuarios_dependencias["Spanish"]["usu_dependencia"] = "";
	$fieldLabelsusuarios_dependencias["Spanish"]["usu_personal"] = "Funcionario";
	$fieldToolTipsusuarios_dependencias["Spanish"]["usu_personal"] = "";
	$placeHoldersusuarios_dependencias["Spanish"]["usu_personal"] = "";
	if (count($fieldToolTipsusuarios_dependencias["Spanish"]))
		$tdatausuarios_dependencias[".isUseToolTips"] = true;
}


	$tdatausuarios_dependencias[".NCSearch"] = true;



$tdatausuarios_dependencias[".shortTableName"] = "usuarios_dependencias";
$tdatausuarios_dependencias[".nSecOptions"] = 0;

$tdatausuarios_dependencias[".mainTableOwnerID"] = "";
$tdatausuarios_dependencias[".entityType"] = 1;
$tdatausuarios_dependencias[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatausuarios_dependencias[".strOriginalTableName"] = "public.usuarios";

	



$tdatausuarios_dependencias[".showAddInPopup"] = false;

$tdatausuarios_dependencias[".showEditInPopup"] = false;

$tdatausuarios_dependencias[".showViewInPopup"] = false;

$tdatausuarios_dependencias[".listAjax"] = false;
//	temporary
//$tdatausuarios_dependencias[".listAjax"] = false;

	$tdatausuarios_dependencias[".audit"] = true;

	$tdatausuarios_dependencias[".locking"] = false;


$pages = $tdatausuarios_dependencias[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatausuarios_dependencias[".edit"] = true;
	$tdatausuarios_dependencias[".afterEditAction"] = 1;
	$tdatausuarios_dependencias[".closePopupAfterEdit"] = 1;
	$tdatausuarios_dependencias[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatausuarios_dependencias[".add"] = true;
$tdatausuarios_dependencias[".afterAddAction"] = 1;
$tdatausuarios_dependencias[".closePopupAfterAdd"] = 1;
$tdatausuarios_dependencias[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatausuarios_dependencias[".list"] = true;
}



$tdatausuarios_dependencias[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatausuarios_dependencias[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatausuarios_dependencias[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatausuarios_dependencias[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatausuarios_dependencias[".printFriendly"] = true;
}



$tdatausuarios_dependencias[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatausuarios_dependencias[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatausuarios_dependencias[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatausuarios_dependencias[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdatausuarios_dependencias[".ajaxCodeSnippetAdded"] = false;

$tdatausuarios_dependencias[".buttonsAdded"] = false;

$tdatausuarios_dependencias[".addPageEvents"] = false;

// use timepicker for search panel
$tdatausuarios_dependencias[".isUseTimeForSearch"] = false;


$tdatausuarios_dependencias[".badgeColor"] = "D2691E";


$tdatausuarios_dependencias[".allSearchFields"] = array();
$tdatausuarios_dependencias[".filterFields"] = array();
$tdatausuarios_dependencias[".requiredSearchFields"] = array();

$tdatausuarios_dependencias[".googleLikeFields"] = array();
$tdatausuarios_dependencias[".googleLikeFields"][] = "usu_cod";
$tdatausuarios_dependencias[".googleLikeFields"][] = "usu_usuario";
$tdatausuarios_dependencias[".googleLikeFields"][] = "usu_contrasenha";
$tdatausuarios_dependencias[".googleLikeFields"][] = "usu_nombre";
$tdatausuarios_dependencias[".googleLikeFields"][] = "usu_dependencia";
$tdatausuarios_dependencias[".googleLikeFields"][] = "usu_personal";



$tdatausuarios_dependencias[".tableType"] = "list";

$tdatausuarios_dependencias[".printerPageOrientation"] = 0;
$tdatausuarios_dependencias[".nPrinterPageScale"] = 100;

$tdatausuarios_dependencias[".nPrinterSplitRecords"] = 40;

$tdatausuarios_dependencias[".geocodingEnabled"] = false;










$tdatausuarios_dependencias[".pageSize"] = 20;

$tdatausuarios_dependencias[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatausuarios_dependencias[".strOrderBy"] = $tstrOrderBy;

$tdatausuarios_dependencias[".orderindexes"] = array();


$tdatausuarios_dependencias[".sqlHead"] = "SELECT usu_cod,  	usu_usuario,  	usu_contrasenha,  	usu_nombre,  	usu_dependencia,  	usu_personal";
$tdatausuarios_dependencias[".sqlFrom"] = "FROM usuarios";
$tdatausuarios_dependencias[".sqlWhereExpr"] = "";
$tdatausuarios_dependencias[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatausuarios_dependencias[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatausuarios_dependencias[".arrGroupsPerPage"] = $arrGPP;

$tdatausuarios_dependencias[".highlightSearchResults"] = true;

$tableKeysusuarios_dependencias = array();
$tableKeysusuarios_dependencias[] = "usu_cod";
$tdatausuarios_dependencias[".Keys"] = $tableKeysusuarios_dependencias;


$tdatausuarios_dependencias[".hideMobileList"] = array();




//	usu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "usu_cod";
	$fdata["GoodName"] = "usu_cod";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios_dependencias","usu_cod");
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


	$tdatausuarios_dependencias["usu_cod"] = $fdata;
		$tdatausuarios_dependencias[".searchableFields"][] = "usu_cod";
//	usu_usuario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "usu_usuario";
	$fdata["GoodName"] = "usu_usuario";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios_dependencias","usu_usuario");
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


	$tdatausuarios_dependencias["usu_usuario"] = $fdata;
		$tdatausuarios_dependencias[".searchableFields"][] = "usu_usuario";
//	usu_contrasenha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "usu_contrasenha";
	$fdata["GoodName"] = "usu_contrasenha";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios_dependencias","usu_contrasenha");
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


	$tdatausuarios_dependencias["usu_contrasenha"] = $fdata;
		$tdatausuarios_dependencias[".searchableFields"][] = "usu_contrasenha";
//	usu_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "usu_nombre";
	$fdata["GoodName"] = "usu_nombre";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios_dependencias","usu_nombre");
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


	$tdatausuarios_dependencias["usu_nombre"] = $fdata;
		$tdatausuarios_dependencias[".searchableFields"][] = "usu_nombre";
//	usu_dependencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "usu_dependencia";
	$fdata["GoodName"] = "usu_dependencia";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios_dependencias","usu_dependencia");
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


	$tdatausuarios_dependencias["usu_dependencia"] = $fdata;
		$tdatausuarios_dependencias[".searchableFields"][] = "usu_dependencia";
//	usu_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "usu_personal";
	$fdata["GoodName"] = "usu_personal";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("usuarios_dependencias","usu_personal");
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


	$tdatausuarios_dependencias["usu_personal"] = $fdata;
		$tdatausuarios_dependencias[".searchableFields"][] = "usu_personal";


$tables_data["usuarios_dependencias"]=&$tdatausuarios_dependencias;
$field_labels["usuarios_dependencias"] = &$fieldLabelsusuarios_dependencias;
$fieldToolTips["usuarios_dependencias"] = &$fieldToolTipsusuarios_dependencias;
$placeHolders["usuarios_dependencias"] = &$placeHoldersusuarios_dependencias;
$page_titles["usuarios_dependencias"] = &$pageTitlesusuarios_dependencias;


changeTextControlsToDate( "usuarios_dependencias" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["usuarios_dependencias"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["usuarios_dependencias"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.dependencias";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.dependencias";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "dependencias";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["usuarios_dependencias"][0] = $masterParams;
				$masterTablesData["usuarios_dependencias"][0]["masterKeys"] = array();
	$masterTablesData["usuarios_dependencias"][0]["masterKeys"][]="dep_cod";
				$masterTablesData["usuarios_dependencias"][0]["detailKeys"] = array();
	$masterTablesData["usuarios_dependencias"][0]["detailKeys"][]="usu_dependencia";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["usuarios_dependencias"][1] = $masterParams;
				$masterTablesData["usuarios_dependencias"][1]["masterKeys"] = array();
	$masterTablesData["usuarios_dependencias"][1]["masterKeys"][]="per_cod";
				$masterTablesData["usuarios_dependencias"][1]["detailKeys"] = array();
	$masterTablesData["usuarios_dependencias"][1]["detailKeys"][]="usu_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_usuarios_dependencias()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "usu_cod,  	usu_usuario,  	usu_contrasenha,  	usu_nombre,  	usu_dependencia,  	usu_personal";
$proto0["m_strFrom"] = "FROM usuarios";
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
	"m_srcTableName" => "usuarios_dependencias"
));

$proto6["m_sql"] = "usu_cod";
$proto6["m_srcTableName"] = "usuarios_dependencias";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_usuario",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios_dependencias"
));

$proto8["m_sql"] = "usu_usuario";
$proto8["m_srcTableName"] = "usuarios_dependencias";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_contrasenha",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios_dependencias"
));

$proto10["m_sql"] = "usu_contrasenha";
$proto10["m_srcTableName"] = "usuarios_dependencias";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_nombre",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios_dependencias"
));

$proto12["m_sql"] = "usu_nombre";
$proto12["m_srcTableName"] = "usuarios_dependencias";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_dependencia",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios_dependencias"
));

$proto14["m_sql"] = "usu_dependencia";
$proto14["m_srcTableName"] = "usuarios_dependencias";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_personal",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "usuarios_dependencias"
));

$proto16["m_sql"] = "usu_personal";
$proto16["m_srcTableName"] = "usuarios_dependencias";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto18=array();
$proto18["m_link"] = "SQLL_MAIN";
			$proto19=array();
$proto19["m_strName"] = "public.usuarios";
$proto19["m_srcTableName"] = "usuarios_dependencias";
$proto19["m_columns"] = array();
$proto19["m_columns"][] = "usu_cod";
$proto19["m_columns"][] = "usu_usuario";
$proto19["m_columns"][] = "usu_contrasenha";
$proto19["m_columns"][] = "usu_nombre";
$proto19["m_columns"][] = "usu_dependencia";
$proto19["m_columns"][] = "usu_personal";
$proto19["m_columns"][] = "usu_correo";
$proto19["m_columns"][] = "active";
$proto19["m_columns"][] = "rol";
$proto19["m_columns"][] = "two_factor";
$proto19["m_columns"][] = "totp";
$obj = new SQLTable($proto19);

$proto18["m_table"] = $obj;
$proto18["m_sql"] = "usuarios";
$proto18["m_alias"] = "";
$proto18["m_srcTableName"] = "usuarios_dependencias";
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
$proto0["m_srcTableName"]="usuarios_dependencias";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_usuarios_dependencias = createSqlQuery_usuarios_dependencias();


	
		;

						

$tdatausuarios_dependencias[".sqlquery"] = $queryData_usuarios_dependencias;



$tdatausuarios_dependencias[".hasEvents"] = false;

?>