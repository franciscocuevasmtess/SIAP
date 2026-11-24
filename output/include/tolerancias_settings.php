<?php
$tdatatolerancias = array();
$tdatatolerancias[".searchableFields"] = array();
$tdatatolerancias[".ShortName"] = "tolerancias";
$tdatatolerancias[".OwnerID"] = "";
$tdatatolerancias[".OriginalTable"] = "public.tolerancias";


$tdatatolerancias[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatatolerancias[".originalPagesByType"] = $tdatatolerancias[".pagesByType"];
$tdatatolerancias[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatatolerancias[".originalPages"] = $tdatatolerancias[".pages"];
$tdatatolerancias[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatatolerancias[".originalDefaultPages"] = $tdatatolerancias[".defaultPages"];

//	field labels
$fieldLabelstolerancias = array();
$fieldToolTipstolerancias = array();
$pageTitlestolerancias = array();
$placeHolderstolerancias = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelstolerancias["Spanish"] = array();
	$fieldToolTipstolerancias["Spanish"] = array();
	$placeHolderstolerancias["Spanish"] = array();
	$pageTitlestolerancias["Spanish"] = array();
	$fieldLabelstolerancias["Spanish"]["tol_cod"] = "Tol Cod";
	$fieldToolTipstolerancias["Spanish"]["tol_cod"] = "";
	$placeHolderstolerancias["Spanish"]["tol_cod"] = "";
	$fieldLabelstolerancias["Spanish"]["tol_cod_cargo"] = "Tipo de Cargo";
	$fieldToolTipstolerancias["Spanish"]["tol_cod_cargo"] = "";
	$placeHolderstolerancias["Spanish"]["tol_cod_cargo"] = "";
	$fieldLabelstolerancias["Spanish"]["tol_minutos"] = "Minutos";
	$fieldToolTipstolerancias["Spanish"]["tol_minutos"] = "";
	$placeHolderstolerancias["Spanish"]["tol_minutos"] = "";
	$fieldLabelstolerancias["Spanish"]["tol_cod_turno"] = "Turno";
	$fieldToolTipstolerancias["Spanish"]["tol_cod_turno"] = "";
	$placeHolderstolerancias["Spanish"]["tol_cod_turno"] = "";
	$fieldLabelstolerancias["Spanish"]["tol_descripcion"] = "Descripción";
	$fieldToolTipstolerancias["Spanish"]["tol_descripcion"] = "";
	$placeHolderstolerancias["Spanish"]["tol_descripcion"] = "";
	if (count($fieldToolTipstolerancias["Spanish"]))
		$tdatatolerancias[".isUseToolTips"] = true;
}


	$tdatatolerancias[".NCSearch"] = true;



$tdatatolerancias[".shortTableName"] = "tolerancias";
$tdatatolerancias[".nSecOptions"] = 0;

$tdatatolerancias[".mainTableOwnerID"] = "";
$tdatatolerancias[".entityType"] = 0;
$tdatatolerancias[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatatolerancias[".strOriginalTableName"] = "public.tolerancias";

	



$tdatatolerancias[".showAddInPopup"] = false;

$tdatatolerancias[".showEditInPopup"] = false;

$tdatatolerancias[".showViewInPopup"] = false;

$tdatatolerancias[".listAjax"] = false;
//	temporary
//$tdatatolerancias[".listAjax"] = false;

	$tdatatolerancias[".audit"] = true;

	$tdatatolerancias[".locking"] = false;


$pages = $tdatatolerancias[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatatolerancias[".edit"] = true;
	$tdatatolerancias[".afterEditAction"] = 0;
	$tdatatolerancias[".closePopupAfterEdit"] = 1;
	$tdatatolerancias[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatatolerancias[".add"] = true;
$tdatatolerancias[".afterAddAction"] = 0;
$tdatatolerancias[".closePopupAfterAdd"] = 1;
$tdatatolerancias[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatatolerancias[".list"] = true;
}



$tdatatolerancias[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatatolerancias[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatatolerancias[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatatolerancias[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatatolerancias[".printFriendly"] = true;
}



$tdatatolerancias[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatatolerancias[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatatolerancias[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatatolerancias[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdatatolerancias[".ajaxCodeSnippetAdded"] = false;

$tdatatolerancias[".buttonsAdded"] = false;

$tdatatolerancias[".addPageEvents"] = false;

// use timepicker for search panel
$tdatatolerancias[".isUseTimeForSearch"] = false;


$tdatatolerancias[".badgeColor"] = "3cb371";


$tdatatolerancias[".allSearchFields"] = array();
$tdatatolerancias[".filterFields"] = array();
$tdatatolerancias[".requiredSearchFields"] = array();

$tdatatolerancias[".googleLikeFields"] = array();
$tdatatolerancias[".googleLikeFields"][] = "tol_cod";
$tdatatolerancias[".googleLikeFields"][] = "tol_cod_cargo";
$tdatatolerancias[".googleLikeFields"][] = "tol_minutos";
$tdatatolerancias[".googleLikeFields"][] = "tol_cod_turno";
$tdatatolerancias[".googleLikeFields"][] = "tol_descripcion";



$tdatatolerancias[".tableType"] = "list";

$tdatatolerancias[".printerPageOrientation"] = 0;
$tdatatolerancias[".nPrinterPageScale"] = 100;

$tdatatolerancias[".nPrinterSplitRecords"] = 40;

$tdatatolerancias[".geocodingEnabled"] = false;










$tdatatolerancias[".pageSize"] = 20;

$tdatatolerancias[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatatolerancias[".strOrderBy"] = $tstrOrderBy;

$tdatatolerancias[".orderindexes"] = array();


$tdatatolerancias[".sqlHead"] = "SELECT tol_cod,  	tol_cod_cargo,  	tol_minutos,  	tol_cod_turno,  	tol_descripcion";
$tdatatolerancias[".sqlFrom"] = "FROM \"public\".tolerancias";
$tdatatolerancias[".sqlWhereExpr"] = "";
$tdatatolerancias[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatolerancias[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatolerancias[".arrGroupsPerPage"] = $arrGPP;

$tdatatolerancias[".highlightSearchResults"] = true;

$tableKeystolerancias = array();
$tableKeystolerancias[] = "tol_cod";
$tdatatolerancias[".Keys"] = $tableKeystolerancias;


$tdatatolerancias[".hideMobileList"] = array();




//	tol_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tol_cod";
	$fdata["GoodName"] = "tol_cod";
	$fdata["ownerTable"] = "public.tolerancias";
	$fdata["Label"] = GetFieldLabel("public_tolerancias","tol_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "tol_cod";

		$fdata["sourceSingle"] = "tol_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_cod";

	
	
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


	$tdatatolerancias["tol_cod"] = $fdata;
		$tdatatolerancias[".searchableFields"][] = "tol_cod";
//	tol_cod_cargo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tol_cod_cargo";
	$fdata["GoodName"] = "tol_cod_cargo";
	$fdata["ownerTable"] = "public.tolerancias";
	$fdata["Label"] = GetFieldLabel("public_tolerancias","tol_cod_cargo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tol_cod_cargo";

		$fdata["sourceSingle"] = "tol_cod_cargo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_cod_cargo";

	
	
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
	$edata["LinkFieldType"] = 3;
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


	$tdatatolerancias["tol_cod_cargo"] = $fdata;
		$tdatatolerancias[".searchableFields"][] = "tol_cod_cargo";
//	tol_minutos
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tol_minutos";
	$fdata["GoodName"] = "tol_minutos";
	$fdata["ownerTable"] = "public.tolerancias";
	$fdata["Label"] = GetFieldLabel("public_tolerancias","tol_minutos");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tol_minutos";

		$fdata["sourceSingle"] = "tol_minutos";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_minutos";

	
	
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


	$tdatatolerancias["tol_minutos"] = $fdata;
		$tdatatolerancias[".searchableFields"][] = "tol_minutos";
//	tol_cod_turno
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "tol_cod_turno";
	$fdata["GoodName"] = "tol_cod_turno";
	$fdata["ownerTable"] = "public.tolerancias";
	$fdata["Label"] = GetFieldLabel("public_tolerancias","tol_cod_turno");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tol_cod_turno";

		$fdata["sourceSingle"] = "tol_cod_turno";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_cod_turno";

	
	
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
	$edata["LookupTable"] = "public.tipos_turnos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tip_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "tip_descripcion";

	

	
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


	$tdatatolerancias["tol_cod_turno"] = $fdata;
		$tdatatolerancias[".searchableFields"][] = "tol_cod_turno";
//	tol_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "tol_descripcion";
	$fdata["GoodName"] = "tol_descripcion";
	$fdata["ownerTable"] = "public.tolerancias";
	$fdata["Label"] = GetFieldLabel("public_tolerancias","tol_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tol_descripcion";

		$fdata["sourceSingle"] = "tol_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tol_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdatatolerancias["tol_descripcion"] = $fdata;
		$tdatatolerancias[".searchableFields"][] = "tol_descripcion";


$tables_data["public.tolerancias"]=&$tdatatolerancias;
$field_labels["public_tolerancias"] = &$fieldLabelstolerancias;
$fieldToolTips["public_tolerancias"] = &$fieldToolTipstolerancias;
$placeHolders["public_tolerancias"] = &$placeHolderstolerancias;
$page_titles["public_tolerancias"] = &$pageTitlestolerancias;


changeTextControlsToDate( "public.tolerancias" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.tolerancias"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.tolerancias"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.cargos";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.cargos";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "cargos";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.tolerancias"][0] = $masterParams;
				$masterTablesData["public.tolerancias"][0]["masterKeys"] = array();
	$masterTablesData["public.tolerancias"][0]["masterKeys"][]="car_cod";
				$masterTablesData["public.tolerancias"][0]["detailKeys"] = array();
	$masterTablesData["public.tolerancias"][0]["detailKeys"][]="tol_cod_cargo";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.tipos_turnos";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.tipos_turnos";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "tipos_turnos";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.tolerancias"][1] = $masterParams;
				$masterTablesData["public.tolerancias"][1]["masterKeys"] = array();
	$masterTablesData["public.tolerancias"][1]["masterKeys"][]="tip_cod";
				$masterTablesData["public.tolerancias"][1]["detailKeys"] = array();
	$masterTablesData["public.tolerancias"][1]["detailKeys"][]="tol_cod_turno";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_tolerancias()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tol_cod,  	tol_cod_cargo,  	tol_minutos,  	tol_cod_turno,  	tol_descripcion";
$proto0["m_strFrom"] = "FROM \"public\".tolerancias";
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
	"m_strName" => "tol_cod",
	"m_strTable" => "public.tolerancias",
	"m_srcTableName" => "public.tolerancias"
));

$proto6["m_sql"] = "tol_cod";
$proto6["m_srcTableName"] = "public.tolerancias";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_cod_cargo",
	"m_strTable" => "public.tolerancias",
	"m_srcTableName" => "public.tolerancias"
));

$proto8["m_sql"] = "tol_cod_cargo";
$proto8["m_srcTableName"] = "public.tolerancias";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_minutos",
	"m_strTable" => "public.tolerancias",
	"m_srcTableName" => "public.tolerancias"
));

$proto10["m_sql"] = "tol_minutos";
$proto10["m_srcTableName"] = "public.tolerancias";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_cod_turno",
	"m_strTable" => "public.tolerancias",
	"m_srcTableName" => "public.tolerancias"
));

$proto12["m_sql"] = "tol_cod_turno";
$proto12["m_srcTableName"] = "public.tolerancias";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "tol_descripcion",
	"m_strTable" => "public.tolerancias",
	"m_srcTableName" => "public.tolerancias"
));

$proto14["m_sql"] = "tol_descripcion";
$proto14["m_srcTableName"] = "public.tolerancias";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto16=array();
$proto16["m_link"] = "SQLL_MAIN";
			$proto17=array();
$proto17["m_strName"] = "public.tolerancias";
$proto17["m_srcTableName"] = "public.tolerancias";
$proto17["m_columns"] = array();
$proto17["m_columns"][] = "tol_cod";
$proto17["m_columns"][] = "tol_cod_cargo";
$proto17["m_columns"][] = "tol_minutos";
$proto17["m_columns"][] = "tol_cod_turno";
$proto17["m_columns"][] = "tol_descripcion";
$obj = new SQLTable($proto17);

$proto16["m_table"] = $obj;
$proto16["m_sql"] = "\"public\".tolerancias";
$proto16["m_alias"] = "";
$proto16["m_srcTableName"] = "public.tolerancias";
$proto18=array();
$proto18["m_sql"] = "";
$proto18["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto18["m_column"]=$obj;
$proto18["m_contained"] = array();
$proto18["m_strCase"] = "";
$proto18["m_havingmode"] = false;
$proto18["m_inBrackets"] = false;
$proto18["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto18);

$proto16["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto16);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="public.tolerancias";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tolerancias = createSqlQuery_tolerancias();


	
		;

					

$tdatatolerancias[".sqlquery"] = $queryData_tolerancias;



$tdatatolerancias[".hasEvents"] = false;

?>