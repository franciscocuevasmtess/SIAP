<?php
$tdatalegajos1 = array();
$tdatalegajos1[".searchableFields"] = array();
$tdatalegajos1[".ShortName"] = "legajos1";
$tdatalegajos1[".OwnerID"] = "";
$tdatalegajos1[".OriginalTable"] = "public.legajos";


$tdatalegajos1[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatalegajos1[".originalPagesByType"] = $tdatalegajos1[".pagesByType"];
$tdatalegajos1[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatalegajos1[".originalPages"] = $tdatalegajos1[".pages"];
$tdatalegajos1[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatalegajos1[".originalDefaultPages"] = $tdatalegajos1[".defaultPages"];

//	field labels
$fieldLabelslegajos1 = array();
$fieldToolTipslegajos1 = array();
$pageTitleslegajos1 = array();
$placeHolderslegajos1 = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelslegajos1["Spanish"] = array();
	$fieldToolTipslegajos1["Spanish"] = array();
	$placeHolderslegajos1["Spanish"] = array();
	$pageTitleslegajos1["Spanish"] = array();
	$fieldLabelslegajos1["Spanish"]["leg_cod"] = "Leg Cod";
	$fieldToolTipslegajos1["Spanish"]["leg_cod"] = "";
	$placeHolderslegajos1["Spanish"]["leg_cod"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_cod_personal"] = "Funcionario";
	$fieldToolTipslegajos1["Spanish"]["leg_cod_personal"] = "";
	$placeHolderslegajos1["Spanish"]["leg_cod_personal"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_fecha"] = "Fecha";
	$fieldToolTipslegajos1["Spanish"]["leg_fecha"] = "";
	$placeHolderslegajos1["Spanish"]["leg_fecha"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_descripcion"] = "Descripción";
	$fieldToolTipslegajos1["Spanish"]["leg_descripcion"] = "";
	$placeHolderslegajos1["Spanish"]["leg_descripcion"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_cod_tipo"] = "Tipo";
	$fieldToolTipslegajos1["Spanish"]["leg_cod_tipo"] = "";
	$placeHolderslegajos1["Spanish"]["leg_cod_tipo"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_usuario"] = "Usuario";
	$fieldToolTipslegajos1["Spanish"]["leg_usuario"] = "";
	$placeHolderslegajos1["Spanish"]["leg_usuario"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_fecha_creacion"] = "Fecha de Creación";
	$fieldToolTipslegajos1["Spanish"]["leg_fecha_creacion"] = "";
	$placeHolderslegajos1["Spanish"]["leg_fecha_creacion"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_usuario_modificacion"] = "Usuario Modificación";
	$fieldToolTipslegajos1["Spanish"]["leg_usuario_modificacion"] = "";
	$placeHolderslegajos1["Spanish"]["leg_usuario_modificacion"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_fecha_modificacion"] = "Fecha de Modificación";
	$fieldToolTipslegajos1["Spanish"]["leg_fecha_modificacion"] = "";
	$placeHolderslegajos1["Spanish"]["leg_fecha_modificacion"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_archivo"] = "Archivo";
	$fieldToolTipslegajos1["Spanish"]["leg_archivo"] = "";
	$placeHolderslegajos1["Spanish"]["leg_archivo"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_estado"] = "Leg Estado";
	$fieldToolTipslegajos1["Spanish"]["leg_estado"] = "";
	$placeHolderslegajos1["Spanish"]["leg_estado"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_observacion_admin"] = "Leg Observacion Admin";
	$fieldToolTipslegajos1["Spanish"]["leg_observacion_admin"] = "";
	$placeHolderslegajos1["Spanish"]["leg_observacion_admin"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_hora_creacion"] = "Leg Hora Creacion";
	$fieldToolTipslegajos1["Spanish"]["leg_hora_creacion"] = "";
	$placeHolderslegajos1["Spanish"]["leg_hora_creacion"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_anho_legajo"] = "Leg Anho Legajo";
	$fieldToolTipslegajos1["Spanish"]["leg_anho_legajo"] = "";
	$placeHolderslegajos1["Spanish"]["leg_anho_legajo"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_cantidad_horas_legajo"] = "Leg Cantidad Horas Legajo";
	$fieldToolTipslegajos1["Spanish"]["leg_cantidad_horas_legajo"] = "";
	$placeHolderslegajos1["Spanish"]["leg_cantidad_horas_legajo"] = "";
	$fieldLabelslegajos1["Spanish"]["leg_hora_modificacion"] = "Leg Hora Modificacion";
	$fieldToolTipslegajos1["Spanish"]["leg_hora_modificacion"] = "";
	$placeHolderslegajos1["Spanish"]["leg_hora_modificacion"] = "";
	if (count($fieldToolTipslegajos1["Spanish"]))
		$tdatalegajos1[".isUseToolTips"] = true;
}


	$tdatalegajos1[".NCSearch"] = true;



$tdatalegajos1[".shortTableName"] = "legajos1";
$tdatalegajos1[".nSecOptions"] = 0;

$tdatalegajos1[".mainTableOwnerID"] = "";
$tdatalegajos1[".entityType"] = 1;
$tdatalegajos1[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatalegajos1[".strOriginalTableName"] = "public.legajos";

	



$tdatalegajos1[".showAddInPopup"] = false;

$tdatalegajos1[".showEditInPopup"] = false;

$tdatalegajos1[".showViewInPopup"] = false;

$tdatalegajos1[".listAjax"] = false;
//	temporary
//$tdatalegajos1[".listAjax"] = false;

	$tdatalegajos1[".audit"] = true;

	$tdatalegajos1[".locking"] = false;


$pages = $tdatalegajos1[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatalegajos1[".edit"] = true;
	$tdatalegajos1[".afterEditAction"] = 0;
	$tdatalegajos1[".closePopupAfterEdit"] = 1;
	$tdatalegajos1[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatalegajos1[".add"] = true;
$tdatalegajos1[".afterAddAction"] = 0;
$tdatalegajos1[".closePopupAfterAdd"] = 1;
$tdatalegajos1[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatalegajos1[".list"] = true;
}



$tdatalegajos1[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatalegajos1[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatalegajos1[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatalegajos1[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatalegajos1[".printFriendly"] = true;
}



$tdatalegajos1[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatalegajos1[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatalegajos1[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatalegajos1[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																

$tdatalegajos1[".ajaxCodeSnippetAdded"] = false;

$tdatalegajos1[".buttonsAdded"] = false;

$tdatalegajos1[".addPageEvents"] = true;

// use timepicker for search panel
$tdatalegajos1[".isUseTimeForSearch"] = false;


$tdatalegajos1[".badgeColor"] = "4682B4";


$tdatalegajos1[".allSearchFields"] = array();
$tdatalegajos1[".filterFields"] = array();
$tdatalegajos1[".requiredSearchFields"] = array();

$tdatalegajos1[".googleLikeFields"] = array();
$tdatalegajos1[".googleLikeFields"][] = "leg_cod";
$tdatalegajos1[".googleLikeFields"][] = "leg_cod_personal";
$tdatalegajos1[".googleLikeFields"][] = "leg_fecha";
$tdatalegajos1[".googleLikeFields"][] = "leg_descripcion";
$tdatalegajos1[".googleLikeFields"][] = "leg_cod_tipo";
$tdatalegajos1[".googleLikeFields"][] = "leg_usuario";
$tdatalegajos1[".googleLikeFields"][] = "leg_fecha_creacion";
$tdatalegajos1[".googleLikeFields"][] = "leg_usuario_modificacion";
$tdatalegajos1[".googleLikeFields"][] = "leg_fecha_modificacion";
$tdatalegajos1[".googleLikeFields"][] = "leg_archivo";
$tdatalegajos1[".googleLikeFields"][] = "leg_estado";
$tdatalegajos1[".googleLikeFields"][] = "leg_observacion_admin";
$tdatalegajos1[".googleLikeFields"][] = "leg_anho_legajo";
$tdatalegajos1[".googleLikeFields"][] = "leg_cantidad_horas_legajo";
$tdatalegajos1[".googleLikeFields"][] = "leg_hora_creacion";
$tdatalegajos1[".googleLikeFields"][] = "leg_hora_modificacion";



$tdatalegajos1[".tableType"] = "list";

$tdatalegajos1[".printerPageOrientation"] = 0;
$tdatalegajos1[".nPrinterPageScale"] = 100;

$tdatalegajos1[".nPrinterSplitRecords"] = 40;

$tdatalegajos1[".geocodingEnabled"] = false;










$tdatalegajos1[".pageSize"] = 20;

$tdatalegajos1[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatalegajos1[".strOrderBy"] = $tstrOrderBy;

$tdatalegajos1[".orderindexes"] = array();


$tdatalegajos1[".sqlHead"] = "SELECT leg_cod,  	leg_cod_personal,  	leg_fecha,  	leg_descripcion,  	leg_cod_tipo,  	leg_usuario,  	leg_fecha_creacion,  	leg_usuario_modificacion,  	leg_fecha_modificacion,  	leg_archivo,  	leg_estado,  	leg_observacion_admin,  	leg_anho_legajo,  	leg_cantidad_horas_legajo,  	leg_hora_creacion,  	leg_hora_modificacion";
$tdatalegajos1[".sqlFrom"] = "FROM \"public\".legajos";
$tdatalegajos1[".sqlWhereExpr"] = "";
$tdatalegajos1[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatalegajos1[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatalegajos1[".arrGroupsPerPage"] = $arrGPP;

$tdatalegajos1[".highlightSearchResults"] = true;

$tableKeyslegajos1 = array();
$tableKeyslegajos1[] = "leg_cod";
$tdatalegajos1[".Keys"] = $tableKeyslegajos1;


$tdatalegajos1[".hideMobileList"] = array();




//	leg_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "leg_cod";
	$fdata["GoodName"] = "leg_cod";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "leg_cod";

		$fdata["sourceSingle"] = "leg_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_cod";

	
	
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


	$tdatalegajos1["leg_cod"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_cod";
//	leg_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "leg_cod_personal";
	$fdata["GoodName"] = "leg_cod_personal";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "leg_cod_personal";

		$fdata["sourceSingle"] = "leg_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_cod_personal";

	
	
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
			$edata["autoCompleteFieldsOnEdit"] = 1;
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


	$tdatalegajos1["leg_cod_personal"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_cod_personal";
//	leg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "leg_fecha";
	$fdata["GoodName"] = "leg_fecha";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_fecha");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "leg_fecha";

		$fdata["sourceSingle"] = "leg_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_fecha";

	
	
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

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 5;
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


	$tdatalegajos1["leg_fecha"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_fecha";
//	leg_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "leg_descripcion";
	$fdata["GoodName"] = "leg_descripcion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_descripcion";

		$fdata["sourceSingle"] = "leg_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_descripcion";

	
	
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


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdatalegajos1["leg_descripcion"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_descripcion";
//	leg_cod_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "leg_cod_tipo";
	$fdata["GoodName"] = "leg_cod_tipo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_cod_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "leg_cod_tipo";

		$fdata["sourceSingle"] = "leg_cod_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_cod_tipo";

	
	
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
	$edata["LookupTable"] = "public.tipos_legajos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tip_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tip_descripcion";

	

	
	$edata["LookupOrderBy"] = "tip_descripcion";

	
	
	
	

	
	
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


	$tdatalegajos1["leg_cod_tipo"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_cod_tipo";
//	leg_usuario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "leg_usuario";
	$fdata["GoodName"] = "leg_usuario";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_usuario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_usuario";

		$fdata["sourceSingle"] = "leg_usuario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_usuario";

	
	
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


	$tdatalegajos1["leg_usuario"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_usuario";
//	leg_fecha_creacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "leg_fecha_creacion";
	$fdata["GoodName"] = "leg_fecha_creacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_fecha_creacion");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "leg_fecha_creacion";

		$fdata["sourceSingle"] = "leg_fecha_creacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_fecha_creacion";

	
	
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


	$tdatalegajos1["leg_fecha_creacion"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_fecha_creacion";
//	leg_usuario_modificacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "leg_usuario_modificacion";
	$fdata["GoodName"] = "leg_usuario_modificacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_usuario_modificacion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_usuario_modificacion";

		$fdata["sourceSingle"] = "leg_usuario_modificacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_usuario_modificacion";

	
	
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


	$tdatalegajos1["leg_usuario_modificacion"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_usuario_modificacion";
//	leg_fecha_modificacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "leg_fecha_modificacion";
	$fdata["GoodName"] = "leg_fecha_modificacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_fecha_modificacion");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "leg_fecha_modificacion";

		$fdata["sourceSingle"] = "leg_fecha_modificacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_fecha_modificacion";

	
	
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


	$tdatalegajos1["leg_fecha_modificacion"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_fecha_modificacion";
//	leg_archivo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "leg_archivo";
	$fdata["GoodName"] = "leg_archivo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_archivo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_archivo";

		$fdata["sourceSingle"] = "leg_archivo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_archivo";

		$fdata["DeleteAssociatedFile"] = true;

	
				$fdata["UploadFolder"] = "files";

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


	$tdatalegajos1["leg_archivo"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_archivo";
//	leg_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "leg_estado";
	$fdata["GoodName"] = "leg_estado";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_estado");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_estado";

		$fdata["sourceSingle"] = "leg_estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_estado";

	
	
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


	$tdatalegajos1["leg_estado"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_estado";
//	leg_observacion_admin
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "leg_observacion_admin";
	$fdata["GoodName"] = "leg_observacion_admin";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_observacion_admin");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_observacion_admin";

		$fdata["sourceSingle"] = "leg_observacion_admin";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_observacion_admin";

	
	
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


	$tdatalegajos1["leg_observacion_admin"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_observacion_admin";
//	leg_anho_legajo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "leg_anho_legajo";
	$fdata["GoodName"] = "leg_anho_legajo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_anho_legajo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_anho_legajo";

		$fdata["sourceSingle"] = "leg_anho_legajo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_anho_legajo";

	
	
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


	$tdatalegajos1["leg_anho_legajo"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_anho_legajo";
//	leg_cantidad_horas_legajo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "leg_cantidad_horas_legajo";
	$fdata["GoodName"] = "leg_cantidad_horas_legajo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_cantidad_horas_legajo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_cantidad_horas_legajo";

		$fdata["sourceSingle"] = "leg_cantidad_horas_legajo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_cantidad_horas_legajo";

	
	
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


	$tdatalegajos1["leg_cantidad_horas_legajo"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_cantidad_horas_legajo";
//	leg_hora_creacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "leg_hora_creacion";
	$fdata["GoodName"] = "leg_hora_creacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_hora_creacion");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "leg_hora_creacion";

		$fdata["sourceSingle"] = "leg_hora_creacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_hora_creacion";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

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


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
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


	$tdatalegajos1["leg_hora_creacion"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_hora_creacion";
//	leg_hora_modificacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "leg_hora_modificacion";
	$fdata["GoodName"] = "leg_hora_modificacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("legajos","leg_hora_modificacion");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "leg_hora_modificacion";

		$fdata["sourceSingle"] = "leg_hora_modificacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "leg_hora_modificacion";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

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


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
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


	$tdatalegajos1["leg_hora_modificacion"] = $fdata;
		$tdatalegajos1[".searchableFields"][] = "leg_hora_modificacion";


$tables_data["legajos"]=&$tdatalegajos1;
$field_labels["legajos"] = &$fieldLabelslegajos1;
$fieldToolTips["legajos"] = &$fieldToolTipslegajos1;
$placeHolders["legajos"] = &$placeHolderslegajos1;
$page_titles["legajos"] = &$pageTitleslegajos1;


changeTextControlsToDate( "legajos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["legajos"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["legajos"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["legajos"][0] = $masterParams;
				$masterTablesData["legajos"][0]["masterKeys"] = array();
	$masterTablesData["legajos"][0]["masterKeys"][]="per_cod";
				$masterTablesData["legajos"][0]["detailKeys"] = array();
	$masterTablesData["legajos"][0]["detailKeys"][]="leg_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.tipos_legajos";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.tipos_legajos";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "tipos_legajos";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["legajos"][1] = $masterParams;
				$masterTablesData["legajos"][1]["masterKeys"] = array();
	$masterTablesData["legajos"][1]["masterKeys"][]="tip_cod";
				$masterTablesData["legajos"][1]["detailKeys"] = array();
	$masterTablesData["legajos"][1]["detailKeys"][]="leg_cod_tipo";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_legajos1()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "leg_cod,  	leg_cod_personal,  	leg_fecha,  	leg_descripcion,  	leg_cod_tipo,  	leg_usuario,  	leg_fecha_creacion,  	leg_usuario_modificacion,  	leg_fecha_modificacion,  	leg_archivo,  	leg_estado,  	leg_observacion_admin,  	leg_anho_legajo,  	leg_cantidad_horas_legajo,  	leg_hora_creacion,  	leg_hora_modificacion";
$proto0["m_strFrom"] = "FROM \"public\".legajos";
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
	"m_strName" => "leg_cod",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto6["m_sql"] = "leg_cod";
$proto6["m_srcTableName"] = "legajos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cod_personal",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto8["m_sql"] = "leg_cod_personal";
$proto8["m_srcTableName"] = "legajos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_fecha",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto10["m_sql"] = "leg_fecha";
$proto10["m_srcTableName"] = "legajos";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_descripcion",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto12["m_sql"] = "leg_descripcion";
$proto12["m_srcTableName"] = "legajos";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cod_tipo",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto14["m_sql"] = "leg_cod_tipo";
$proto14["m_srcTableName"] = "legajos";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_usuario",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto16["m_sql"] = "leg_usuario";
$proto16["m_srcTableName"] = "legajos";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_fecha_creacion",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto18["m_sql"] = "leg_fecha_creacion";
$proto18["m_srcTableName"] = "legajos";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_usuario_modificacion",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto20["m_sql"] = "leg_usuario_modificacion";
$proto20["m_srcTableName"] = "legajos";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_fecha_modificacion",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto22["m_sql"] = "leg_fecha_modificacion";
$proto22["m_srcTableName"] = "legajos";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_archivo",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto24["m_sql"] = "leg_archivo";
$proto24["m_srcTableName"] = "legajos";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_estado",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto26["m_sql"] = "leg_estado";
$proto26["m_srcTableName"] = "legajos";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_observacion_admin",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto28["m_sql"] = "leg_observacion_admin";
$proto28["m_srcTableName"] = "legajos";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_anho_legajo",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto30["m_sql"] = "leg_anho_legajo";
$proto30["m_srcTableName"] = "legajos";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cantidad_horas_legajo",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto32["m_sql"] = "leg_cantidad_horas_legajo";
$proto32["m_srcTableName"] = "legajos";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_hora_creacion",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto34["m_sql"] = "leg_hora_creacion";
$proto34["m_srcTableName"] = "legajos";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_hora_modificacion",
	"m_strTable" => "public.legajos",
	"m_srcTableName" => "legajos"
));

$proto36["m_sql"] = "leg_hora_modificacion";
$proto36["m_srcTableName"] = "legajos";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto38=array();
$proto38["m_link"] = "SQLL_MAIN";
			$proto39=array();
$proto39["m_strName"] = "public.legajos";
$proto39["m_srcTableName"] = "legajos";
$proto39["m_columns"] = array();
$proto39["m_columns"][] = "leg_cod";
$proto39["m_columns"][] = "leg_cod_personal";
$proto39["m_columns"][] = "leg_fecha";
$proto39["m_columns"][] = "leg_descripcion";
$proto39["m_columns"][] = "leg_cod_tipo";
$proto39["m_columns"][] = "leg_usuario";
$proto39["m_columns"][] = "leg_fecha_creacion";
$proto39["m_columns"][] = "leg_usuario_modificacion";
$proto39["m_columns"][] = "leg_fecha_modificacion";
$proto39["m_columns"][] = "leg_archivo";
$proto39["m_columns"][] = "leg_estado";
$proto39["m_columns"][] = "leg_observacion_admin";
$proto39["m_columns"][] = "leg_anho_legajo";
$proto39["m_columns"][] = "leg_cantidad_horas_legajo";
$proto39["m_columns"][] = "leg_hora_creacion";
$proto39["m_columns"][] = "leg_hora_modificacion";
$obj = new SQLTable($proto39);

$proto38["m_table"] = $obj;
$proto38["m_sql"] = "\"public\".legajos";
$proto38["m_alias"] = "";
$proto38["m_srcTableName"] = "legajos";
$proto40=array();
$proto40["m_sql"] = "";
$proto40["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto40["m_column"]=$obj;
$proto40["m_contained"] = array();
$proto40["m_strCase"] = "";
$proto40["m_havingmode"] = false;
$proto40["m_inBrackets"] = false;
$proto40["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto40);

$proto38["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto38);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="legajos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_legajos1 = createSqlQuery_legajos1();


	
		;

																

$tdatalegajos1[".sqlquery"] = $queryData_legajos1;



include_once(getabspath("include/legajos1_events.php"));
$tdatalegajos1[".hasEvents"] = true;

?>