<?php
$tdataocurrencias_acumulado = array();
$tdataocurrencias_acumulado[".searchableFields"] = array();
$tdataocurrencias_acumulado[".ShortName"] = "ocurrencias_acumulado";
$tdataocurrencias_acumulado[".OwnerID"] = "";
$tdataocurrencias_acumulado[".OriginalTable"] = "public.ocurrencias";


$tdataocurrencias_acumulado[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"]}" );
$tdataocurrencias_acumulado[".originalPagesByType"] = $tdataocurrencias_acumulado[".pagesByType"];
$tdataocurrencias_acumulado[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"]}" ) );
$tdataocurrencias_acumulado[".originalPages"] = $tdataocurrencias_acumulado[".pages"];
$tdataocurrencias_acumulado[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\"}" );
$tdataocurrencias_acumulado[".originalDefaultPages"] = $tdataocurrencias_acumulado[".defaultPages"];

//	field labels
$fieldLabelsocurrencias_acumulado = array();
$fieldToolTipsocurrencias_acumulado = array();
$pageTitlesocurrencias_acumulado = array();
$placeHoldersocurrencias_acumulado = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsocurrencias_acumulado["Spanish"] = array();
	$fieldToolTipsocurrencias_acumulado["Spanish"] = array();
	$placeHoldersocurrencias_acumulado["Spanish"] = array();
	$pageTitlesocurrencias_acumulado["Spanish"] = array();
	$fieldLabelsocurrencias_acumulado["Spanish"]["ocu_cod_persona"] = "Funcionario";
	$fieldToolTipsocurrencias_acumulado["Spanish"]["ocu_cod_persona"] = "";
	$placeHoldersocurrencias_acumulado["Spanish"]["ocu_cod_persona"] = "";
	$fieldLabelsocurrencias_acumulado["Spanish"]["ocu_tipo"] = "Tipo";
	$fieldToolTipsocurrencias_acumulado["Spanish"]["ocu_tipo"] = "";
	$placeHoldersocurrencias_acumulado["Spanish"]["ocu_tipo"] = "";
	$fieldLabelsocurrencias_acumulado["Spanish"]["ocu_cantidad"] = "Ocu Cantidad";
	$fieldToolTipsocurrencias_acumulado["Spanish"]["ocu_cantidad"] = "";
	$placeHoldersocurrencias_acumulado["Spanish"]["ocu_cantidad"] = "";
	$fieldLabelsocurrencias_acumulado["Spanish"]["det_anho_gasto"] = "Det Anho Gasto";
	$fieldToolTipsocurrencias_acumulado["Spanish"]["det_anho_gasto"] = "";
	$placeHoldersocurrencias_acumulado["Spanish"]["det_anho_gasto"] = "";
	if (count($fieldToolTipsocurrencias_acumulado["Spanish"]))
		$tdataocurrencias_acumulado[".isUseToolTips"] = true;
}


	$tdataocurrencias_acumulado[".NCSearch"] = true;



$tdataocurrencias_acumulado[".shortTableName"] = "ocurrencias_acumulado";
$tdataocurrencias_acumulado[".nSecOptions"] = 0;

$tdataocurrencias_acumulado[".mainTableOwnerID"] = "";
$tdataocurrencias_acumulado[".entityType"] = 1;
$tdataocurrencias_acumulado[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataocurrencias_acumulado[".strOriginalTableName"] = "public.ocurrencias";

	



$tdataocurrencias_acumulado[".showAddInPopup"] = false;

$tdataocurrencias_acumulado[".showEditInPopup"] = false;

$tdataocurrencias_acumulado[".showViewInPopup"] = false;

$tdataocurrencias_acumulado[".listAjax"] = false;
//	temporary
//$tdataocurrencias_acumulado[".listAjax"] = false;

	$tdataocurrencias_acumulado[".audit"] = true;

	$tdataocurrencias_acumulado[".locking"] = false;


$pages = $tdataocurrencias_acumulado[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataocurrencias_acumulado[".edit"] = true;
	$tdataocurrencias_acumulado[".afterEditAction"] = 0;
	$tdataocurrencias_acumulado[".closePopupAfterEdit"] = 1;
	$tdataocurrencias_acumulado[".afterEditActionDetTable"] = "public.compensaciones";
}

if( $pages[PAGE_ADD] ) {
$tdataocurrencias_acumulado[".add"] = true;
$tdataocurrencias_acumulado[".afterAddAction"] = 0;
$tdataocurrencias_acumulado[".closePopupAfterAdd"] = 1;
$tdataocurrencias_acumulado[".afterAddActionDetTable"] = "public.compensaciones";
}

if( $pages[PAGE_LIST] ) {
	$tdataocurrencias_acumulado[".list"] = true;
}



$tdataocurrencias_acumulado[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataocurrencias_acumulado[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataocurrencias_acumulado[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataocurrencias_acumulado[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataocurrencias_acumulado[".printFriendly"] = true;
}



$tdataocurrencias_acumulado[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataocurrencias_acumulado[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataocurrencias_acumulado[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataocurrencias_acumulado[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataocurrencias_acumulado[".ajaxCodeSnippetAdded"] = false;

$tdataocurrencias_acumulado[".buttonsAdded"] = false;

$tdataocurrencias_acumulado[".addPageEvents"] = false;

// use timepicker for search panel
$tdataocurrencias_acumulado[".isUseTimeForSearch"] = false;


$tdataocurrencias_acumulado[".badgeColor"] = "778899";


$tdataocurrencias_acumulado[".allSearchFields"] = array();
$tdataocurrencias_acumulado[".filterFields"] = array();
$tdataocurrencias_acumulado[".requiredSearchFields"] = array();

$tdataocurrencias_acumulado[".googleLikeFields"] = array();
$tdataocurrencias_acumulado[".googleLikeFields"][] = "ocu_cod_persona";
$tdataocurrencias_acumulado[".googleLikeFields"][] = "ocu_tipo";
$tdataocurrencias_acumulado[".googleLikeFields"][] = "ocu_cantidad";
$tdataocurrencias_acumulado[".googleLikeFields"][] = "det_anho_gasto";



$tdataocurrencias_acumulado[".tableType"] = "list";

$tdataocurrencias_acumulado[".printerPageOrientation"] = 0;
$tdataocurrencias_acumulado[".nPrinterPageScale"] = 100;

$tdataocurrencias_acumulado[".nPrinterSplitRecords"] = 40;

$tdataocurrencias_acumulado[".geocodingEnabled"] = false;










$tdataocurrencias_acumulado[".pageSize"] = 20;

$tdataocurrencias_acumulado[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataocurrencias_acumulado[".strOrderBy"] = $tstrOrderBy;

$tdataocurrencias_acumulado[".orderindexes"] = array();


$tdataocurrencias_acumulado[".sqlHead"] = "SELECT ocu_cod_persona,  	ocu_tipo,  	ocu_cantidad,  	det_anho_gasto";
$tdataocurrencias_acumulado[".sqlFrom"] = "FROM ocurrencias_acumulado";
$tdataocurrencias_acumulado[".sqlWhereExpr"] = "";
$tdataocurrencias_acumulado[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataocurrencias_acumulado[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataocurrencias_acumulado[".arrGroupsPerPage"] = $arrGPP;

$tdataocurrencias_acumulado[".highlightSearchResults"] = true;

$tableKeysocurrencias_acumulado = array();
$tdataocurrencias_acumulado[".Keys"] = $tableKeysocurrencias_acumulado;


$tdataocurrencias_acumulado[".hideMobileList"] = array();




//	ocu_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ocu_cod_persona";
	$fdata["GoodName"] = "ocu_cod_persona";
	$fdata["ownerTable"] = "public.ocurrencias_acumulado";
	$fdata["Label"] = GetFieldLabel("ocurrencias_acumulado","ocu_cod_persona");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_cod_persona";

		$fdata["sourceSingle"] = "ocu_cod_persona";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_cod_persona";

	
	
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


	$tdataocurrencias_acumulado["ocu_cod_persona"] = $fdata;
		$tdataocurrencias_acumulado[".searchableFields"][] = "ocu_cod_persona";
//	ocu_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ocu_tipo";
	$fdata["GoodName"] = "ocu_tipo";
	$fdata["ownerTable"] = "public.ocurrencias_acumulado";
	$fdata["Label"] = GetFieldLabel("ocurrencias_acumulado","ocu_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_tipo";

		$fdata["sourceSingle"] = "ocu_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_tipo";

	
	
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
	$edata["LookupTable"] = "public.tipos_ocurrencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tip_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tip_descripcion";

				$edata["LookupWhereCode"] = true;


	
	$edata["LookupOrderBy"] = "tip_cod";

	
	
	
	

	
	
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


	$tdataocurrencias_acumulado["ocu_tipo"] = $fdata;
		$tdataocurrencias_acumulado[".searchableFields"][] = "ocu_tipo";
//	ocu_cantidad
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ocu_cantidad";
	$fdata["GoodName"] = "ocu_cantidad";
	$fdata["ownerTable"] = "public.ocurrencias_acumulado";
	$fdata["Label"] = GetFieldLabel("ocurrencias_acumulado","ocu_cantidad");
	$fdata["FieldType"] = 20;


	
	
			

		$fdata["strField"] = "ocu_cantidad";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_cantidad";

	
	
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


	$tdataocurrencias_acumulado["ocu_cantidad"] = $fdata;
		$tdataocurrencias_acumulado[".searchableFields"][] = "ocu_cantidad";
//	det_anho_gasto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "det_anho_gasto";
	$fdata["GoodName"] = "det_anho_gasto";
	$fdata["ownerTable"] = "public.ocurrencias_acumulado";
	$fdata["Label"] = GetFieldLabel("ocurrencias_acumulado","det_anho_gasto");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "det_anho_gasto";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "det_anho_gasto";

	
	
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


	$tdataocurrencias_acumulado["det_anho_gasto"] = $fdata;
		$tdataocurrencias_acumulado[".searchableFields"][] = "det_anho_gasto";


$tables_data["ocurrencias_acumulado"]=&$tdataocurrencias_acumulado;
$field_labels["ocurrencias_acumulado"] = &$fieldLabelsocurrencias_acumulado;
$fieldToolTips["ocurrencias_acumulado"] = &$fieldToolTipsocurrencias_acumulado;
$placeHolders["ocurrencias_acumulado"] = &$placeHoldersocurrencias_acumulado;
$page_titles["ocurrencias_acumulado"] = &$pageTitlesocurrencias_acumulado;


changeTextControlsToDate( "ocurrencias_acumulado" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["ocurrencias_acumulado"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["ocurrencias_acumulado"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_ocurrencias_acumulado()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "ocu_cod_persona,  	ocu_tipo,  	ocu_cantidad,  	det_anho_gasto";
$proto0["m_strFrom"] = "FROM ocurrencias_acumulado";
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
	"m_strName" => "ocu_cod_persona",
	"m_strTable" => "public.ocurrencias_acumulado",
	"m_srcTableName" => "ocurrencias_acumulado"
));

$proto6["m_sql"] = "ocu_cod_persona";
$proto6["m_srcTableName"] = "ocurrencias_acumulado";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias_acumulado",
	"m_srcTableName" => "ocurrencias_acumulado"
));

$proto8["m_sql"] = "ocu_tipo";
$proto8["m_srcTableName"] = "ocurrencias_acumulado";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cantidad",
	"m_strTable" => "public.ocurrencias_acumulado",
	"m_srcTableName" => "ocurrencias_acumulado"
));

$proto10["m_sql"] = "ocu_cantidad";
$proto10["m_srcTableName"] = "ocurrencias_acumulado";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "det_anho_gasto",
	"m_strTable" => "public.ocurrencias_acumulado",
	"m_srcTableName" => "ocurrencias_acumulado"
));

$proto12["m_sql"] = "det_anho_gasto";
$proto12["m_srcTableName"] = "ocurrencias_acumulado";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto14=array();
$proto14["m_link"] = "SQLL_MAIN";
			$proto15=array();
$proto15["m_strName"] = "public.ocurrencias_acumulado";
$proto15["m_srcTableName"] = "ocurrencias_acumulado";
$proto15["m_columns"] = array();
$proto15["m_columns"][] = "ocu_cod_persona";
$proto15["m_columns"][] = "ocu_tipo";
$proto15["m_columns"][] = "ocu_cantidad";
$proto15["m_columns"][] = "det_anho_gasto";
$obj = new SQLTable($proto15);

$proto14["m_table"] = $obj;
$proto14["m_sql"] = "ocurrencias_acumulado";
$proto14["m_alias"] = "";
$proto14["m_srcTableName"] = "ocurrencias_acumulado";
$proto16=array();
$proto16["m_sql"] = "";
$proto16["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto16["m_column"]=$obj;
$proto16["m_contained"] = array();
$proto16["m_strCase"] = "";
$proto16["m_havingmode"] = false;
$proto16["m_inBrackets"] = false;
$proto16["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto16);

$proto14["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto14);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="ocurrencias_acumulado";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_ocurrencias_acumulado = createSqlQuery_ocurrencias_acumulado();


	
		;

				

$tdataocurrencias_acumulado[".sqlquery"] = $queryData_ocurrencias_acumulado;



$tdataocurrencias_acumulado[".hasEvents"] = false;

?>