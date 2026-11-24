<?php
$tdataadmin_usuarios = array();
$tdataadmin_usuarios[".searchableFields"] = array();
$tdataadmin_usuarios[".ShortName"] = "admin_usuarios";
$tdataadmin_usuarios[".OwnerID"] = "";
$tdataadmin_usuarios[".OriginalTable"] = "public.usuarios";


$tdataadmin_usuarios[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataadmin_usuarios[".originalPagesByType"] = $tdataadmin_usuarios[".pagesByType"];
$tdataadmin_usuarios[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"import\":[\"import\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataadmin_usuarios[".originalPages"] = $tdataadmin_usuarios[".pages"];
$tdataadmin_usuarios[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"import\":\"import\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataadmin_usuarios[".originalDefaultPages"] = $tdataadmin_usuarios[".defaultPages"];

//	field labels
$fieldLabelsadmin_usuarios = array();
$fieldToolTipsadmin_usuarios = array();
$pageTitlesadmin_usuarios = array();
$placeHoldersadmin_usuarios = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsadmin_usuarios["Spanish"] = array();
	$fieldToolTipsadmin_usuarios["Spanish"] = array();
	$placeHoldersadmin_usuarios["Spanish"] = array();
	$pageTitlesadmin_usuarios["Spanish"] = array();
	$fieldLabelsadmin_usuarios["Spanish"]["usu_cod"] = "Código";
	$fieldToolTipsadmin_usuarios["Spanish"]["usu_cod"] = "";
	$placeHoldersadmin_usuarios["Spanish"]["usu_cod"] = "";
	$fieldLabelsadmin_usuarios["Spanish"]["usu_usuario"] = "Usuario";
	$fieldToolTipsadmin_usuarios["Spanish"]["usu_usuario"] = "";
	$placeHoldersadmin_usuarios["Spanish"]["usu_usuario"] = "";
	$fieldLabelsadmin_usuarios["Spanish"]["usu_contrasenha"] = "Contraseña";
	$fieldToolTipsadmin_usuarios["Spanish"]["usu_contrasenha"] = "";
	$placeHoldersadmin_usuarios["Spanish"]["usu_contrasenha"] = "";
	$fieldLabelsadmin_usuarios["Spanish"]["usu_nombre"] = "Nombre";
	$fieldToolTipsadmin_usuarios["Spanish"]["usu_nombre"] = "";
	$placeHoldersadmin_usuarios["Spanish"]["usu_nombre"] = "";
	$fieldLabelsadmin_usuarios["Spanish"]["usu_dependencia"] = "Dependencia";
	$fieldToolTipsadmin_usuarios["Spanish"]["usu_dependencia"] = "";
	$placeHoldersadmin_usuarios["Spanish"]["usu_dependencia"] = "";
	$fieldLabelsadmin_usuarios["Spanish"]["usu_personal"] = "Funcionario";
	$fieldToolTipsadmin_usuarios["Spanish"]["usu_personal"] = "";
	$placeHoldersadmin_usuarios["Spanish"]["usu_personal"] = "";
	$fieldLabelsadmin_usuarios["Spanish"]["per_email_instit"] = "Per Email Instit";
	$fieldToolTipsadmin_usuarios["Spanish"]["per_email_instit"] = "";
	$placeHoldersadmin_usuarios["Spanish"]["per_email_instit"] = "";
	if (count($fieldToolTipsadmin_usuarios["Spanish"]))
		$tdataadmin_usuarios[".isUseToolTips"] = true;
}


	$tdataadmin_usuarios[".NCSearch"] = true;



$tdataadmin_usuarios[".shortTableName"] = "admin_usuarios";
$tdataadmin_usuarios[".nSecOptions"] = 0;

$tdataadmin_usuarios[".mainTableOwnerID"] = "";
$tdataadmin_usuarios[".entityType"] = 1;
$tdataadmin_usuarios[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataadmin_usuarios[".strOriginalTableName"] = "public.usuarios";

	



$tdataadmin_usuarios[".showAddInPopup"] = false;

$tdataadmin_usuarios[".showEditInPopup"] = false;

$tdataadmin_usuarios[".showViewInPopup"] = false;

$tdataadmin_usuarios[".listAjax"] = false;
//	temporary
//$tdataadmin_usuarios[".listAjax"] = false;

	$tdataadmin_usuarios[".audit"] = true;

	$tdataadmin_usuarios[".locking"] = false;


$pages = $tdataadmin_usuarios[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataadmin_usuarios[".edit"] = true;
	$tdataadmin_usuarios[".afterEditAction"] = 1;
	$tdataadmin_usuarios[".closePopupAfterEdit"] = 1;
	$tdataadmin_usuarios[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataadmin_usuarios[".add"] = true;
$tdataadmin_usuarios[".afterAddAction"] = 1;
$tdataadmin_usuarios[".closePopupAfterAdd"] = 1;
$tdataadmin_usuarios[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataadmin_usuarios[".list"] = true;
}



$tdataadmin_usuarios[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataadmin_usuarios[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataadmin_usuarios[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataadmin_usuarios[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataadmin_usuarios[".printFriendly"] = true;
}



$tdataadmin_usuarios[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataadmin_usuarios[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataadmin_usuarios[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataadmin_usuarios[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdataadmin_usuarios[".ajaxCodeSnippetAdded"] = false;

$tdataadmin_usuarios[".buttonsAdded"] = false;

$tdataadmin_usuarios[".addPageEvents"] = false;

// use timepicker for search panel
$tdataadmin_usuarios[".isUseTimeForSearch"] = false;


$tdataadmin_usuarios[".badgeColor"] = "1E90FF";


$tdataadmin_usuarios[".allSearchFields"] = array();
$tdataadmin_usuarios[".filterFields"] = array();
$tdataadmin_usuarios[".requiredSearchFields"] = array();

$tdataadmin_usuarios[".googleLikeFields"] = array();
$tdataadmin_usuarios[".googleLikeFields"][] = "usu_cod";
$tdataadmin_usuarios[".googleLikeFields"][] = "usu_usuario";
$tdataadmin_usuarios[".googleLikeFields"][] = "usu_contrasenha";
$tdataadmin_usuarios[".googleLikeFields"][] = "usu_nombre";
$tdataadmin_usuarios[".googleLikeFields"][] = "usu_dependencia";
$tdataadmin_usuarios[".googleLikeFields"][] = "usu_personal";
$tdataadmin_usuarios[".googleLikeFields"][] = "per_email_instit";



$tdataadmin_usuarios[".tableType"] = "list";

$tdataadmin_usuarios[".printerPageOrientation"] = 0;
$tdataadmin_usuarios[".nPrinterPageScale"] = 100;

$tdataadmin_usuarios[".nPrinterSplitRecords"] = 40;

$tdataadmin_usuarios[".geocodingEnabled"] = false;










$tdataadmin_usuarios[".pageSize"] = 20;

$tdataadmin_usuarios[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataadmin_usuarios[".strOrderBy"] = $tstrOrderBy;

$tdataadmin_usuarios[".orderindexes"] = array();


$tdataadmin_usuarios[".sqlHead"] = "SELECT usuarios.usu_cod,    usuarios.usu_usuario,    usuarios.usu_contrasenha,    usuarios.usu_nombre,    usuarios.usu_dependencia,    usuarios.usu_personal,    personales.per_email_instit";
$tdataadmin_usuarios[".sqlFrom"] = "FROM     \"public\".usuarios  JOIN     \"public\".personales ON usuarios.usu_personal = personales.per_cod";
$tdataadmin_usuarios[".sqlWhereExpr"] = "";
$tdataadmin_usuarios[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataadmin_usuarios[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataadmin_usuarios[".arrGroupsPerPage"] = $arrGPP;

$tdataadmin_usuarios[".highlightSearchResults"] = true;

$tableKeysadmin_usuarios = array();
$tableKeysadmin_usuarios[] = "usu_cod";
$tdataadmin_usuarios[".Keys"] = $tableKeysadmin_usuarios;


$tdataadmin_usuarios[".hideMobileList"] = array();




//	usu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "usu_cod";
	$fdata["GoodName"] = "usu_cod";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("admin_usuarios","usu_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "usu_cod";

		$fdata["sourceSingle"] = "usu_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usuarios.usu_cod";

	
	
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


	$tdataadmin_usuarios["usu_cod"] = $fdata;
		$tdataadmin_usuarios[".searchableFields"][] = "usu_cod";
//	usu_usuario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "usu_usuario";
	$fdata["GoodName"] = "usu_usuario";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("admin_usuarios","usu_usuario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "usu_usuario";

		$fdata["sourceSingle"] = "usu_usuario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usuarios.usu_usuario";

	
	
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


	$tdataadmin_usuarios["usu_usuario"] = $fdata;
		$tdataadmin_usuarios[".searchableFields"][] = "usu_usuario";
//	usu_contrasenha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "usu_contrasenha";
	$fdata["GoodName"] = "usu_contrasenha";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("admin_usuarios","usu_contrasenha");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "usu_contrasenha";

		$fdata["sourceSingle"] = "usu_contrasenha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usuarios.usu_contrasenha";

	
	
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

	$edata = array("EditFormat" => "Password");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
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


	$tdataadmin_usuarios["usu_contrasenha"] = $fdata;
		$tdataadmin_usuarios[".searchableFields"][] = "usu_contrasenha";
//	usu_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "usu_nombre";
	$fdata["GoodName"] = "usu_nombre";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("admin_usuarios","usu_nombre");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "usu_nombre";

		$fdata["sourceSingle"] = "usu_nombre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usuarios.usu_nombre";

	
	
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


	$tdataadmin_usuarios["usu_nombre"] = $fdata;
		$tdataadmin_usuarios[".searchableFields"][] = "usu_nombre";
//	usu_dependencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "usu_dependencia";
	$fdata["GoodName"] = "usu_dependencia";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("admin_usuarios","usu_dependencia");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "usu_dependencia";

		$fdata["sourceSingle"] = "usu_dependencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usuarios.usu_dependencia";

	
	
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
	$edata["DisplayField"] = "dep_descripcion_corta";

	

	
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


	$tdataadmin_usuarios["usu_dependencia"] = $fdata;
		$tdataadmin_usuarios[".searchableFields"][] = "usu_dependencia";
//	usu_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "usu_personal";
	$fdata["GoodName"] = "usu_personal";
	$fdata["ownerTable"] = "public.usuarios";
	$fdata["Label"] = GetFieldLabel("admin_usuarios","usu_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "usu_personal";

		$fdata["sourceSingle"] = "usu_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "usuarios.usu_personal";

	
	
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


	$tdataadmin_usuarios["usu_personal"] = $fdata;
		$tdataadmin_usuarios[".searchableFields"][] = "usu_personal";
//	per_email_instit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "per_email_instit";
	$fdata["GoodName"] = "per_email_instit";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("admin_usuarios","per_email_instit");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_email_instit";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales.per_email_instit";

	
	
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


	$tdataadmin_usuarios["per_email_instit"] = $fdata;
		$tdataadmin_usuarios[".searchableFields"][] = "per_email_instit";


$tables_data["admin_usuarios"]=&$tdataadmin_usuarios;
$field_labels["admin_usuarios"] = &$fieldLabelsadmin_usuarios;
$fieldToolTips["admin_usuarios"] = &$fieldToolTipsadmin_usuarios;
$placeHolders["admin_usuarios"] = &$placeHoldersadmin_usuarios;
$page_titles["admin_usuarios"] = &$pageTitlesadmin_usuarios;


changeTextControlsToDate( "admin_usuarios" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["admin_usuarios"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["admin_usuarios"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.dependencias";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.dependencias";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "dependencias";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["admin_usuarios"][0] = $masterParams;
				$masterTablesData["admin_usuarios"][0]["masterKeys"] = array();
	$masterTablesData["admin_usuarios"][0]["masterKeys"][]="dep_cod";
				$masterTablesData["admin_usuarios"][0]["detailKeys"] = array();
	$masterTablesData["admin_usuarios"][0]["detailKeys"][]="usu_dependencia";
		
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
					$masterTablesData["admin_usuarios"][1] = $masterParams;
				$masterTablesData["admin_usuarios"][1]["masterKeys"] = array();
	$masterTablesData["admin_usuarios"][1]["masterKeys"][]="per_cod";
				$masterTablesData["admin_usuarios"][1]["detailKeys"] = array();
	$masterTablesData["admin_usuarios"][1]["detailKeys"][]="usu_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_admin_usuarios()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "usuarios.usu_cod,    usuarios.usu_usuario,    usuarios.usu_contrasenha,    usuarios.usu_nombre,    usuarios.usu_dependencia,    usuarios.usu_personal,    personales.per_email_instit";
$proto0["m_strFrom"] = "FROM     \"public\".usuarios  JOIN     \"public\".personales ON usuarios.usu_personal = personales.per_cod";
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
	"m_srcTableName" => "admin_usuarios"
));

$proto6["m_sql"] = "usuarios.usu_cod";
$proto6["m_srcTableName"] = "admin_usuarios";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_usuario",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "admin_usuarios"
));

$proto8["m_sql"] = "usuarios.usu_usuario";
$proto8["m_srcTableName"] = "admin_usuarios";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_contrasenha",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "admin_usuarios"
));

$proto10["m_sql"] = "usuarios.usu_contrasenha";
$proto10["m_srcTableName"] = "admin_usuarios";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_nombre",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "admin_usuarios"
));

$proto12["m_sql"] = "usuarios.usu_nombre";
$proto12["m_srcTableName"] = "admin_usuarios";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_dependencia",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "admin_usuarios"
));

$proto14["m_sql"] = "usuarios.usu_dependencia";
$proto14["m_srcTableName"] = "admin_usuarios";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "usu_personal",
	"m_strTable" => "public.usuarios",
	"m_srcTableName" => "admin_usuarios"
));

$proto16["m_sql"] = "usuarios.usu_personal";
$proto16["m_srcTableName"] = "admin_usuarios";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "per_email_instit",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "admin_usuarios"
));

$proto18["m_sql"] = "personales.per_email_instit";
$proto18["m_srcTableName"] = "admin_usuarios";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto20=array();
$proto20["m_link"] = "SQLL_MAIN";
			$proto21=array();
$proto21["m_strName"] = "public.usuarios";
$proto21["m_srcTableName"] = "admin_usuarios";
$proto21["m_columns"] = array();
$proto21["m_columns"][] = "usu_cod";
$proto21["m_columns"][] = "usu_usuario";
$proto21["m_columns"][] = "usu_contrasenha";
$proto21["m_columns"][] = "usu_nombre";
$proto21["m_columns"][] = "usu_dependencia";
$proto21["m_columns"][] = "usu_personal";
$proto21["m_columns"][] = "usu_correo";
$proto21["m_columns"][] = "active";
$proto21["m_columns"][] = "rol";
$proto21["m_columns"][] = "two_factor";
$proto21["m_columns"][] = "totp";
$obj = new SQLTable($proto21);

$proto20["m_table"] = $obj;
$proto20["m_sql"] = "\"public\".usuarios";
$proto20["m_alias"] = "";
$proto20["m_srcTableName"] = "admin_usuarios";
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
$proto25["m_strName"] = "public.personales";
$proto25["m_srcTableName"] = "admin_usuarios";
$proto25["m_columns"] = array();
$proto25["m_columns"][] = "per_cod";
$proto25["m_columns"][] = "categoria_cat_codigo";
$proto25["m_columns"][] = "departamentos_dep_cod";
$proto25["m_columns"][] = "dependencias_dep_cod";
$proto25["m_columns"][] = "paises_pai_cod";
$proto25["m_columns"][] = "ciudades_ciu_cod";
$proto25["m_columns"][] = "profesiones_pro_cod";
$proto25["m_columns"][] = "per_profesional";
$proto25["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto25["m_columns"][] = "per_institucion_origen";
$proto25["m_columns"][] = "cargos_car_cod";
$proto25["m_columns"][] = "per_nombre";
$proto25["m_columns"][] = "per_apellido";
$proto25["m_columns"][] = "per_ci";
$proto25["m_columns"][] = "per_sexo";
$proto25["m_columns"][] = "per_nacimiento";
$proto25["m_columns"][] = "per_est_civil";
$proto25["m_columns"][] = "per_gruposangre";
$proto25["m_columns"][] = "per_pcd";
$proto25["m_columns"][] = "per_domicilio";
$proto25["m_columns"][] = "per_barrio";
$proto25["m_columns"][] = "per_teleparticular";
$proto25["m_columns"][] = "per_telecelular";
$proto25["m_columns"][] = "per_email_part";
$proto25["m_columns"][] = "per_email_instit";
$proto25["m_columns"][] = "per_ruc";
$proto25["m_columns"][] = "per_contacto_eme";
$proto25["m_columns"][] = "per_tele_emer";
$proto25["m_columns"][] = "per_ingreso";
$proto25["m_columns"][] = "per_nombramiento";
$proto25["m_columns"][] = "per_estado";
$proto25["m_columns"][] = "per_usuario";
$proto25["m_columns"][] = "per_sede";
$obj = new SQLTable($proto25);

$proto24["m_table"] = $obj;
$proto24["m_sql"] = "JOIN     \"public\".personales ON usuarios.usu_personal = personales.per_cod";
$proto24["m_alias"] = "";
$proto24["m_srcTableName"] = "admin_usuarios";
$proto26=array();
$proto26["m_sql"] = "\"public\".personales.per_cod = \"public\".usuarios.usu_personal";
$proto26["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "admin_usuarios"
));

$proto26["m_column"]=$obj;
$proto26["m_contained"] = array();
$proto26["m_strCase"] = "= \"public\".usuarios.usu_personal";
$proto26["m_havingmode"] = false;
$proto26["m_inBrackets"] = false;
$proto26["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto26);

$proto24["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto24);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="admin_usuarios";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_admin_usuarios = createSqlQuery_admin_usuarios();


	
		;

							

$tdataadmin_usuarios[".sqlquery"] = $queryData_admin_usuarios;



$tdataadmin_usuarios[".hasEvents"] = false;

?>