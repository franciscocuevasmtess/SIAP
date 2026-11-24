<?php
$tdatafaltas = array();
$tdatafaltas[".searchableFields"] = array();
$tdatafaltas[".ShortName"] = "faltas";
$tdatafaltas[".OwnerID"] = "";
$tdatafaltas[".OriginalTable"] = "public.faltas";


$tdatafaltas[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatafaltas[".originalPagesByType"] = $tdatafaltas[".pagesByType"];
$tdatafaltas[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatafaltas[".originalPages"] = $tdatafaltas[".pages"];
$tdatafaltas[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatafaltas[".originalDefaultPages"] = $tdatafaltas[".defaultPages"];

//	field labels
$fieldLabelsfaltas = array();
$fieldToolTipsfaltas = array();
$pageTitlesfaltas = array();
$placeHoldersfaltas = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsfaltas["Spanish"] = array();
	$fieldToolTipsfaltas["Spanish"] = array();
	$placeHoldersfaltas["Spanish"] = array();
	$pageTitlesfaltas["Spanish"] = array();
	$fieldLabelsfaltas["Spanish"]["fal_cod"] = "Fal Cod";
	$fieldToolTipsfaltas["Spanish"]["fal_cod"] = "";
	$placeHoldersfaltas["Spanish"]["fal_cod"] = "";
	$fieldLabelsfaltas["Spanish"]["fal_cod_personal"] = "Funcionario";
	$fieldToolTipsfaltas["Spanish"]["fal_cod_personal"] = "";
	$placeHoldersfaltas["Spanish"]["fal_cod_personal"] = "";
	$fieldLabelsfaltas["Spanish"]["fal_cod_tipo"] = "Tipo de Falta";
	$fieldToolTipsfaltas["Spanish"]["fal_cod_tipo"] = "";
	$placeHoldersfaltas["Spanish"]["fal_cod_tipo"] = "";
	$fieldLabelsfaltas["Spanish"]["fal_cantidad"] = "Cantidad";
	$fieldToolTipsfaltas["Spanish"]["fal_cantidad"] = "";
	$placeHoldersfaltas["Spanish"]["fal_cantidad"] = "";
	$fieldLabelsfaltas["Spanish"]["fal_mes"] = "Mes";
	$fieldToolTipsfaltas["Spanish"]["fal_mes"] = "";
	$placeHoldersfaltas["Spanish"]["fal_mes"] = "";
	$fieldLabelsfaltas["Spanish"]["fal_anho"] = "Año";
	$fieldToolTipsfaltas["Spanish"]["fal_anho"] = "";
	$placeHoldersfaltas["Spanish"]["fal_anho"] = "";
	$fieldLabelsfaltas["Spanish"]["fal_nombre_apellido"] = "Fal Nombre Apellido";
	$fieldToolTipsfaltas["Spanish"]["fal_nombre_apellido"] = "";
	$placeHoldersfaltas["Spanish"]["fal_nombre_apellido"] = "";
	$fieldLabelsfaltas["Spanish"]["fal_cedula"] = "Cédula";
	$fieldToolTipsfaltas["Spanish"]["fal_cedula"] = "";
	$placeHoldersfaltas["Spanish"]["fal_cedula"] = "";
	if (count($fieldToolTipsfaltas["Spanish"]))
		$tdatafaltas[".isUseToolTips"] = true;
}


	$tdatafaltas[".NCSearch"] = true;



$tdatafaltas[".shortTableName"] = "faltas";
$tdatafaltas[".nSecOptions"] = 0;

$tdatafaltas[".mainTableOwnerID"] = "";
$tdatafaltas[".entityType"] = 0;
$tdatafaltas[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatafaltas[".strOriginalTableName"] = "public.faltas";

	



$tdatafaltas[".showAddInPopup"] = false;

$tdatafaltas[".showEditInPopup"] = false;

$tdatafaltas[".showViewInPopup"] = false;

$tdatafaltas[".listAjax"] = false;
//	temporary
//$tdatafaltas[".listAjax"] = false;

	$tdatafaltas[".audit"] = true;

	$tdatafaltas[".locking"] = false;


$pages = $tdatafaltas[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatafaltas[".edit"] = true;
	$tdatafaltas[".afterEditAction"] = 1;
	$tdatafaltas[".closePopupAfterEdit"] = 1;
	$tdatafaltas[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatafaltas[".add"] = true;
$tdatafaltas[".afterAddAction"] = 1;
$tdatafaltas[".closePopupAfterAdd"] = 1;
$tdatafaltas[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatafaltas[".list"] = true;
}



$tdatafaltas[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatafaltas[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatafaltas[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatafaltas[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatafaltas[".printFriendly"] = true;
}



$tdatafaltas[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatafaltas[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatafaltas[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatafaltas[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdatafaltas[".ajaxCodeSnippetAdded"] = false;

$tdatafaltas[".buttonsAdded"] = false;

$tdatafaltas[".addPageEvents"] = false;

// use timepicker for search panel
$tdatafaltas[".isUseTimeForSearch"] = false;


$tdatafaltas[".badgeColor"] = "5F9EA0";


$tdatafaltas[".allSearchFields"] = array();
$tdatafaltas[".filterFields"] = array();
$tdatafaltas[".requiredSearchFields"] = array();

$tdatafaltas[".googleLikeFields"] = array();
$tdatafaltas[".googleLikeFields"][] = "fal_cod";
$tdatafaltas[".googleLikeFields"][] = "fal_cod_personal";
$tdatafaltas[".googleLikeFields"][] = "fal_nombre_apellido";
$tdatafaltas[".googleLikeFields"][] = "fal_cedula";
$tdatafaltas[".googleLikeFields"][] = "fal_cod_tipo";
$tdatafaltas[".googleLikeFields"][] = "fal_cantidad";
$tdatafaltas[".googleLikeFields"][] = "fal_mes";
$tdatafaltas[".googleLikeFields"][] = "fal_anho";



$tdatafaltas[".tableType"] = "list";

$tdatafaltas[".printerPageOrientation"] = 0;
$tdatafaltas[".nPrinterPageScale"] = 100;

$tdatafaltas[".nPrinterSplitRecords"] = 40;

$tdatafaltas[".geocodingEnabled"] = false;










$tdatafaltas[".pageSize"] = 20;

$tdatafaltas[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY \"public\".faltas.fal_anho DESC, \"public\".faltas.fal_mes DESC, personales.per_nombre || ' ' || personales.per_apellido";
$tdatafaltas[".strOrderBy"] = $tstrOrderBy;

$tdatafaltas[".orderindexes"] = array();
			$tdatafaltas[".orderindexes"][] = array(8, (0 ? "ASC" : "DESC"), "\"public\".faltas.fal_anho");
			$tdatafaltas[".orderindexes"][] = array(7, (0 ? "ASC" : "DESC"), "\"public\".faltas.fal_mes");
			$tdatafaltas[".orderindexes"][] = array(3, (1 ? "ASC" : "DESC"), "personales.per_nombre || ' ' || personales.per_apellido");


$tdatafaltas[".sqlHead"] = "SELECT \"public\".faltas.fal_cod,  \"public\".faltas.fal_cod_personal,  personales.per_nombre || ' ' || personales.per_apellido AS fal_nombre_apellido,  \"public\".faltas.fal_cod_personal AS fal_cedula,  \"public\".faltas.fal_cod_tipo,  \"public\".faltas.fal_cantidad,  \"public\".faltas.fal_mes,  \"public\".faltas.fal_anho";
$tdatafaltas[".sqlFrom"] = "FROM \"public\".faltas  INNER JOIN \"public\".personales ON \"public\".faltas.fal_cod_personal = \"public\".personales.per_cod";
$tdatafaltas[".sqlWhereExpr"] = "(\"public\".faltas.fal_cantidad > 0)";
$tdatafaltas[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatafaltas[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatafaltas[".arrGroupsPerPage"] = $arrGPP;

$tdatafaltas[".highlightSearchResults"] = true;

$tableKeysfaltas = array();
$tableKeysfaltas[] = "fal_cod";
$tdatafaltas[".Keys"] = $tableKeysfaltas;


$tdatafaltas[".hideMobileList"] = array();




//	fal_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "fal_cod";
	$fdata["GoodName"] = "fal_cod";
	$fdata["ownerTable"] = "public.faltas";
	$fdata["Label"] = GetFieldLabel("public_faltas","fal_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "fal_cod";

		$fdata["sourceSingle"] = "fal_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".faltas.fal_cod";

	
	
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


	$tdatafaltas["fal_cod"] = $fdata;
		$tdatafaltas[".searchableFields"][] = "fal_cod";
//	fal_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "fal_cod_personal";
	$fdata["GoodName"] = "fal_cod_personal";
	$fdata["ownerTable"] = "public.faltas";
	$fdata["Label"] = GetFieldLabel("public_faltas","fal_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "fal_cod_personal";

		$fdata["sourceSingle"] = "fal_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".faltas.fal_cod_personal";

	
	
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


	$tdatafaltas["fal_cod_personal"] = $fdata;
		$tdatafaltas[".searchableFields"][] = "fal_cod_personal";
//	fal_nombre_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "fal_nombre_apellido";
	$fdata["GoodName"] = "fal_nombre_apellido";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_faltas","fal_nombre_apellido");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "fal_nombre_apellido";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales.per_nombre || ' ' || personales.per_apellido";

	
	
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


	$tdatafaltas["fal_nombre_apellido"] = $fdata;
		$tdatafaltas[".searchableFields"][] = "fal_nombre_apellido";
//	fal_cedula
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "fal_cedula";
	$fdata["GoodName"] = "fal_cedula";
	$fdata["ownerTable"] = "public.faltas";
	$fdata["Label"] = GetFieldLabel("public_faltas","fal_cedula");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "fal_cod_personal";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".faltas.fal_cod_personal";

	
	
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
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "per_ci";

	

	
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


	$tdatafaltas["fal_cedula"] = $fdata;
		$tdatafaltas[".searchableFields"][] = "fal_cedula";
//	fal_cod_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "fal_cod_tipo";
	$fdata["GoodName"] = "fal_cod_tipo";
	$fdata["ownerTable"] = "public.faltas";
	$fdata["Label"] = GetFieldLabel("public_faltas","fal_cod_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "fal_cod_tipo";

		$fdata["sourceSingle"] = "fal_cod_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".faltas.fal_cod_tipo";

	
	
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

	
		
	$edata["LinkField"] = "ref_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "ref_descripcion";

				$edata["LookupWhereCode"] = true;


	
	$edata["LookupOrderBy"] = "ref_cod";

	
	
	
	

	
	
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


	$tdatafaltas["fal_cod_tipo"] = $fdata;
		$tdatafaltas[".searchableFields"][] = "fal_cod_tipo";
//	fal_cantidad
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "fal_cantidad";
	$fdata["GoodName"] = "fal_cantidad";
	$fdata["ownerTable"] = "public.faltas";
	$fdata["Label"] = GetFieldLabel("public_faltas","fal_cantidad");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "fal_cantidad";

		$fdata["sourceSingle"] = "fal_cantidad";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".faltas.fal_cantidad";

	
	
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


	$tdatafaltas["fal_cantidad"] = $fdata;
		$tdatafaltas[".searchableFields"][] = "fal_cantidad";
//	fal_mes
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "fal_mes";
	$fdata["GoodName"] = "fal_mes";
	$fdata["ownerTable"] = "public.faltas";
	$fdata["Label"] = GetFieldLabel("public_faltas","fal_mes");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "fal_mes";

		$fdata["sourceSingle"] = "fal_mes";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".faltas.fal_mes";

	
	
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
	$edata["LookupTable"] = "public.meses";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "mes_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "mes_letras";

	

	
	$edata["LookupOrderBy"] = "mes_cod";

	
	
	
	

	
	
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


	$tdatafaltas["fal_mes"] = $fdata;
		$tdatafaltas[".searchableFields"][] = "fal_mes";
//	fal_anho
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "fal_anho";
	$fdata["GoodName"] = "fal_anho";
	$fdata["ownerTable"] = "public.faltas";
	$fdata["Label"] = GetFieldLabel("public_faltas","fal_anho");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "fal_anho";

		$fdata["sourceSingle"] = "fal_anho";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".faltas.fal_anho";

	
	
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


	$tdatafaltas["fal_anho"] = $fdata;
		$tdatafaltas[".searchableFields"][] = "fal_anho";


$tables_data["public.faltas"]=&$tdatafaltas;
$field_labels["public_faltas"] = &$fieldLabelsfaltas;
$fieldToolTips["public_faltas"] = &$fieldToolTipsfaltas;
$placeHolders["public_faltas"] = &$placeHoldersfaltas;
$page_titles["public_faltas"] = &$pageTitlesfaltas;


changeTextControlsToDate( "public.faltas" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.faltas"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.faltas"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.faltas"][0] = $masterParams;
				$masterTablesData["public.faltas"][0]["masterKeys"] = array();
	$masterTablesData["public.faltas"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.faltas"][0]["detailKeys"] = array();
	$masterTablesData["public.faltas"][0]["detailKeys"][]="fal_cod_personal";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_faltas()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "\"public\".faltas.fal_cod,  \"public\".faltas.fal_cod_personal,  personales.per_nombre || ' ' || personales.per_apellido AS fal_nombre_apellido,  \"public\".faltas.fal_cod_personal AS fal_cedula,  \"public\".faltas.fal_cod_tipo,  \"public\".faltas.fal_cantidad,  \"public\".faltas.fal_mes,  \"public\".faltas.fal_anho";
$proto0["m_strFrom"] = "FROM \"public\".faltas  INNER JOIN \"public\".personales ON \"public\".faltas.fal_cod_personal = \"public\".personales.per_cod";
$proto0["m_strWhere"] = "(\"public\".faltas.fal_cantidad > 0)";
$proto0["m_strOrderBy"] = "ORDER BY \"public\".faltas.fal_anho DESC, \"public\".faltas.fal_mes DESC, personales.per_nombre || ' ' || personales.per_apellido";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "\"public\".faltas.fal_cantidad > 0";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "fal_cantidad",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "> 0";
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
	"m_strName" => "fal_cod",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto6["m_sql"] = "\"public\".faltas.fal_cod";
$proto6["m_srcTableName"] = "public.faltas";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "fal_cod_personal",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto8["m_sql"] = "\"public\".faltas.fal_cod_personal";
$proto8["m_srcTableName"] = "public.faltas";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "personales.per_nombre || ' ' || personales.per_apellido"
));

$proto10["m_sql"] = "personales.per_nombre || ' ' || personales.per_apellido";
$proto10["m_srcTableName"] = "public.faltas";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "fal_nombre_apellido";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "fal_cod_personal",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto12["m_sql"] = "\"public\".faltas.fal_cod_personal";
$proto12["m_srcTableName"] = "public.faltas";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "fal_cedula";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "fal_cod_tipo",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto14["m_sql"] = "\"public\".faltas.fal_cod_tipo";
$proto14["m_srcTableName"] = "public.faltas";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "fal_cantidad",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto16["m_sql"] = "\"public\".faltas.fal_cantidad";
$proto16["m_srcTableName"] = "public.faltas";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "fal_mes",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto18["m_sql"] = "\"public\".faltas.fal_mes";
$proto18["m_srcTableName"] = "public.faltas";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "fal_anho",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto20["m_sql"] = "\"public\".faltas.fal_anho";
$proto20["m_srcTableName"] = "public.faltas";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto22=array();
$proto22["m_link"] = "SQLL_MAIN";
			$proto23=array();
$proto23["m_strName"] = "public.faltas";
$proto23["m_srcTableName"] = "public.faltas";
$proto23["m_columns"] = array();
$proto23["m_columns"][] = "fal_cod";
$proto23["m_columns"][] = "fal_cod_personal";
$proto23["m_columns"][] = "fal_cod_tipo";
$proto23["m_columns"][] = "fal_cantidad";
$proto23["m_columns"][] = "fal_mes";
$proto23["m_columns"][] = "fal_anho";
$proto23["m_columns"][] = "fal_fecha_actualizacion";
$obj = new SQLTable($proto23);

$proto22["m_table"] = $obj;
$proto22["m_sql"] = "\"public\".faltas";
$proto22["m_alias"] = "";
$proto22["m_srcTableName"] = "public.faltas";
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
												$proto26=array();
$proto26["m_link"] = "SQLL_INNERJOIN";
			$proto27=array();
$proto27["m_strName"] = "public.personales";
$proto27["m_srcTableName"] = "public.faltas";
$proto27["m_columns"] = array();
$proto27["m_columns"][] = "per_cod";
$proto27["m_columns"][] = "categoria_cat_codigo";
$proto27["m_columns"][] = "departamentos_dep_cod";
$proto27["m_columns"][] = "dependencias_dep_cod";
$proto27["m_columns"][] = "paises_pai_cod";
$proto27["m_columns"][] = "ciudades_ciu_cod";
$proto27["m_columns"][] = "profesiones_pro_cod";
$proto27["m_columns"][] = "per_profesional";
$proto27["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto27["m_columns"][] = "per_institucion_origen";
$proto27["m_columns"][] = "cargos_car_cod";
$proto27["m_columns"][] = "per_nombre";
$proto27["m_columns"][] = "per_apellido";
$proto27["m_columns"][] = "per_ci";
$proto27["m_columns"][] = "per_sexo";
$proto27["m_columns"][] = "per_nacimiento";
$proto27["m_columns"][] = "per_est_civil";
$proto27["m_columns"][] = "per_gruposangre";
$proto27["m_columns"][] = "per_pcd";
$proto27["m_columns"][] = "per_domicilio";
$proto27["m_columns"][] = "per_barrio";
$proto27["m_columns"][] = "per_teleparticular";
$proto27["m_columns"][] = "per_telecelular";
$proto27["m_columns"][] = "per_email_part";
$proto27["m_columns"][] = "per_email_instit";
$proto27["m_columns"][] = "per_ruc";
$proto27["m_columns"][] = "per_contacto_eme";
$proto27["m_columns"][] = "per_tele_emer";
$proto27["m_columns"][] = "per_ingreso";
$proto27["m_columns"][] = "per_nombramiento";
$proto27["m_columns"][] = "per_estado";
$proto27["m_columns"][] = "per_usuario";
$proto27["m_columns"][] = "per_sede";
$obj = new SQLTable($proto27);

$proto26["m_table"] = $obj;
$proto26["m_sql"] = "INNER JOIN \"public\".personales ON \"public\".faltas.fal_cod_personal = \"public\".personales.per_cod";
$proto26["m_alias"] = "";
$proto26["m_srcTableName"] = "public.faltas";
$proto28=array();
$proto28["m_sql"] = "\"public\".personales.per_cod = \"public\".faltas.fal_cod_personal";
$proto28["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.faltas"
));

$proto28["m_column"]=$obj;
$proto28["m_contained"] = array();
$proto28["m_strCase"] = "= \"public\".faltas.fal_cod_personal";
$proto28["m_havingmode"] = false;
$proto28["m_inBrackets"] = false;
$proto28["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto28);

$proto26["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto26);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto30=array();
						$obj = new SQLField(array(
	"m_strName" => "fal_anho",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto30["m_column"]=$obj;
$proto30["m_bAsc"] = 0;
$proto30["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto30);

$proto0["m_orderby"][]=$obj;					
												$proto32=array();
						$obj = new SQLField(array(
	"m_strName" => "fal_mes",
	"m_strTable" => "public.faltas",
	"m_srcTableName" => "public.faltas"
));

$proto32["m_column"]=$obj;
$proto32["m_bAsc"] = 0;
$proto32["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto32);

$proto0["m_orderby"][]=$obj;					
												$proto34=array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "personales.per_nombre || ' ' || personales.per_apellido"
));

$proto34["m_column"]=$obj;
$proto34["m_bAsc"] = 1;
$proto34["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto34);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="public.faltas";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_faltas = createSqlQuery_faltas();


	
		;

								

$tdatafaltas[".sqlquery"] = $queryData_faltas;



$tdatafaltas[".hasEvents"] = false;

?>