<?php
$tdatagenerar_compensaciones = array();
$tdatagenerar_compensaciones[".searchableFields"] = array();
$tdatagenerar_compensaciones[".ShortName"] = "generar_compensaciones";
$tdatagenerar_compensaciones[".OwnerID"] = "";
$tdatagenerar_compensaciones[".OriginalTable"] = "public.generar_compensaciones";


$tdatagenerar_compensaciones[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatagenerar_compensaciones[".originalPagesByType"] = $tdatagenerar_compensaciones[".pagesByType"];
$tdatagenerar_compensaciones[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"list\":[\"list\"],\"print\":[\"print1\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatagenerar_compensaciones[".originalPages"] = $tdatagenerar_compensaciones[".pages"];
$tdatagenerar_compensaciones[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"list\":\"list\",\"print\":\"print1\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatagenerar_compensaciones[".originalDefaultPages"] = $tdatagenerar_compensaciones[".defaultPages"];

//	field labels
$fieldLabelsgenerar_compensaciones = array();
$fieldToolTipsgenerar_compensaciones = array();
$pageTitlesgenerar_compensaciones = array();
$placeHoldersgenerar_compensaciones = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsgenerar_compensaciones["Spanish"] = array();
	$fieldToolTipsgenerar_compensaciones["Spanish"] = array();
	$placeHoldersgenerar_compensaciones["Spanish"] = array();
	$pageTitlesgenerar_compensaciones["Spanish"] = array();
	$fieldLabelsgenerar_compensaciones["Spanish"]["gen_cod"] = "Gen Cod";
	$fieldToolTipsgenerar_compensaciones["Spanish"]["gen_cod"] = "";
	$placeHoldersgenerar_compensaciones["Spanish"]["gen_cod"] = "";
	$fieldLabelsgenerar_compensaciones["Spanish"]["gen_dias"] = "Días del Calendario";
	$fieldToolTipsgenerar_compensaciones["Spanish"]["gen_dias"] = "";
	$placeHoldersgenerar_compensaciones["Spanish"]["gen_dias"] = "";
	$fieldLabelsgenerar_compensaciones["Spanish"]["gen_cod_ocurrencia"] = "Novedad";
	$fieldToolTipsgenerar_compensaciones["Spanish"]["gen_cod_ocurrencia"] = "";
	$placeHoldersgenerar_compensaciones["Spanish"]["gen_cod_ocurrencia"] = "";
	$fieldLabelsgenerar_compensaciones["Spanish"]["gen_cod_personal"] = "Funcionario";
	$fieldToolTipsgenerar_compensaciones["Spanish"]["gen_cod_personal"] = "";
	$placeHoldersgenerar_compensaciones["Spanish"]["gen_cod_personal"] = "";
	if (count($fieldToolTipsgenerar_compensaciones["Spanish"]))
		$tdatagenerar_compensaciones[".isUseToolTips"] = true;
}


	$tdatagenerar_compensaciones[".NCSearch"] = true;



$tdatagenerar_compensaciones[".shortTableName"] = "generar_compensaciones";
$tdatagenerar_compensaciones[".nSecOptions"] = 0;

$tdatagenerar_compensaciones[".mainTableOwnerID"] = "";
$tdatagenerar_compensaciones[".entityType"] = 0;
$tdatagenerar_compensaciones[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatagenerar_compensaciones[".strOriginalTableName"] = "public.generar_compensaciones";

	



$tdatagenerar_compensaciones[".showAddInPopup"] = false;

$tdatagenerar_compensaciones[".showEditInPopup"] = false;

$tdatagenerar_compensaciones[".showViewInPopup"] = false;

$tdatagenerar_compensaciones[".listAjax"] = false;
//	temporary
//$tdatagenerar_compensaciones[".listAjax"] = false;

	$tdatagenerar_compensaciones[".audit"] = true;

	$tdatagenerar_compensaciones[".locking"] = false;


$pages = $tdatagenerar_compensaciones[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatagenerar_compensaciones[".edit"] = true;
	$tdatagenerar_compensaciones[".afterEditAction"] = 1;
	$tdatagenerar_compensaciones[".closePopupAfterEdit"] = 1;
	$tdatagenerar_compensaciones[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatagenerar_compensaciones[".add"] = true;
$tdatagenerar_compensaciones[".afterAddAction"] = 1;
$tdatagenerar_compensaciones[".closePopupAfterAdd"] = 1;
$tdatagenerar_compensaciones[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatagenerar_compensaciones[".list"] = true;
}



$tdatagenerar_compensaciones[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatagenerar_compensaciones[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatagenerar_compensaciones[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatagenerar_compensaciones[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatagenerar_compensaciones[".printFriendly"] = true;
}



$tdatagenerar_compensaciones[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatagenerar_compensaciones[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatagenerar_compensaciones[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatagenerar_compensaciones[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdatagenerar_compensaciones[".ajaxCodeSnippetAdded"] = false;

$tdatagenerar_compensaciones[".buttonsAdded"] = false;

$tdatagenerar_compensaciones[".addPageEvents"] = false;

// use timepicker for search panel
$tdatagenerar_compensaciones[".isUseTimeForSearch"] = false;


$tdatagenerar_compensaciones[".badgeColor"] = "B22222";


$tdatagenerar_compensaciones[".allSearchFields"] = array();
$tdatagenerar_compensaciones[".filterFields"] = array();
$tdatagenerar_compensaciones[".requiredSearchFields"] = array();

$tdatagenerar_compensaciones[".googleLikeFields"] = array();
$tdatagenerar_compensaciones[".googleLikeFields"][] = "gen_cod";
$tdatagenerar_compensaciones[".googleLikeFields"][] = "gen_dias";
$tdatagenerar_compensaciones[".googleLikeFields"][] = "gen_cod_ocurrencia";
$tdatagenerar_compensaciones[".googleLikeFields"][] = "gen_cod_personal";



$tdatagenerar_compensaciones[".tableType"] = "list";

$tdatagenerar_compensaciones[".printerPageOrientation"] = 0;
$tdatagenerar_compensaciones[".nPrinterPageScale"] = 100;

$tdatagenerar_compensaciones[".nPrinterSplitRecords"] = 40;

$tdatagenerar_compensaciones[".geocodingEnabled"] = false;










$tdatagenerar_compensaciones[".pageSize"] = 20;

$tdatagenerar_compensaciones[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatagenerar_compensaciones[".strOrderBy"] = $tstrOrderBy;

$tdatagenerar_compensaciones[".orderindexes"] = array();


$tdatagenerar_compensaciones[".sqlHead"] = "SELECT gen_cod,  	gen_dias,  	gen_cod_ocurrencia,  	gen_cod_personal";
$tdatagenerar_compensaciones[".sqlFrom"] = "FROM \"public\".generar_compensaciones";
$tdatagenerar_compensaciones[".sqlWhereExpr"] = "";
$tdatagenerar_compensaciones[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatagenerar_compensaciones[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatagenerar_compensaciones[".arrGroupsPerPage"] = $arrGPP;

$tdatagenerar_compensaciones[".highlightSearchResults"] = true;

$tableKeysgenerar_compensaciones = array();
$tableKeysgenerar_compensaciones[] = "gen_cod";
$tdatagenerar_compensaciones[".Keys"] = $tableKeysgenerar_compensaciones;


$tdatagenerar_compensaciones[".hideMobileList"] = array();




//	gen_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "gen_cod";
	$fdata["GoodName"] = "gen_cod";
	$fdata["ownerTable"] = "public.generar_compensaciones";
	$fdata["Label"] = GetFieldLabel("public_generar_compensaciones","gen_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "gen_cod";

		$fdata["sourceSingle"] = "gen_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "gen_cod";

	
	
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


	$tdatagenerar_compensaciones["gen_cod"] = $fdata;
		$tdatagenerar_compensaciones[".searchableFields"][] = "gen_cod";
//	gen_dias
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "gen_dias";
	$fdata["GoodName"] = "gen_dias";
	$fdata["ownerTable"] = "public.generar_compensaciones";
	$fdata["Label"] = GetFieldLabel("public_generar_compensaciones","gen_dias");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "gen_dias";

		$fdata["sourceSingle"] = "gen_dias";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "gen_dias";

	
	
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
	$edata["LookupTable"] = "public.numeros";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "num_numero";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "num_numero";

				$edata["LookupWhereCode"] = true;


	
	$edata["LookupOrderBy"] = "num_numero";

	
	
	
	

	
	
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


	$tdatagenerar_compensaciones["gen_dias"] = $fdata;
		$tdatagenerar_compensaciones[".searchableFields"][] = "gen_dias";
//	gen_cod_ocurrencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "gen_cod_ocurrencia";
	$fdata["GoodName"] = "gen_cod_ocurrencia";
	$fdata["ownerTable"] = "public.generar_compensaciones";
	$fdata["Label"] = GetFieldLabel("public_generar_compensaciones","gen_cod_ocurrencia");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "gen_cod_ocurrencia";

		$fdata["sourceSingle"] = "gen_cod_ocurrencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "gen_cod_ocurrencia";

	
	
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
	$edata["LookupTable"] = "public.ocurrencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "ocu_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "ocu_cod";

	

	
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


	$tdatagenerar_compensaciones["gen_cod_ocurrencia"] = $fdata;
		$tdatagenerar_compensaciones[".searchableFields"][] = "gen_cod_ocurrencia";
//	gen_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "gen_cod_personal";
	$fdata["GoodName"] = "gen_cod_personal";
	$fdata["ownerTable"] = "public.generar_compensaciones";
	$fdata["Label"] = GetFieldLabel("public_generar_compensaciones","gen_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "gen_cod_personal";

		$fdata["sourceSingle"] = "gen_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "gen_cod_personal";

	
	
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


	$tdatagenerar_compensaciones["gen_cod_personal"] = $fdata;
		$tdatagenerar_compensaciones[".searchableFields"][] = "gen_cod_personal";


$tables_data["public.generar_compensaciones"]=&$tdatagenerar_compensaciones;
$field_labels["public_generar_compensaciones"] = &$fieldLabelsgenerar_compensaciones;
$fieldToolTips["public_generar_compensaciones"] = &$fieldToolTipsgenerar_compensaciones;
$placeHolders["public_generar_compensaciones"] = &$placeHoldersgenerar_compensaciones;
$page_titles["public_generar_compensaciones"] = &$pageTitlesgenerar_compensaciones;


changeTextControlsToDate( "public.generar_compensaciones" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.generar_compensaciones"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.generar_compensaciones"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.generar_compensaciones"][0] = $masterParams;
				$masterTablesData["public.generar_compensaciones"][0]["masterKeys"] = array();
	$masterTablesData["public.generar_compensaciones"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.generar_compensaciones"][0]["detailKeys"] = array();
	$masterTablesData["public.generar_compensaciones"][0]["detailKeys"][]="gen_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.ocurrencias";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.ocurrencias";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "ocurrencias";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.generar_compensaciones"][1] = $masterParams;
				$masterTablesData["public.generar_compensaciones"][1]["masterKeys"] = array();
	$masterTablesData["public.generar_compensaciones"][1]["masterKeys"][]="ocu_cod";
				$masterTablesData["public.generar_compensaciones"][1]["detailKeys"] = array();
	$masterTablesData["public.generar_compensaciones"][1]["detailKeys"][]="gen_cod_ocurrencia";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_generar_compensaciones()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "gen_cod,  	gen_dias,  	gen_cod_ocurrencia,  	gen_cod_personal";
$proto0["m_strFrom"] = "FROM \"public\".generar_compensaciones";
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
	"m_strName" => "gen_cod",
	"m_strTable" => "public.generar_compensaciones",
	"m_srcTableName" => "public.generar_compensaciones"
));

$proto6["m_sql"] = "gen_cod";
$proto6["m_srcTableName"] = "public.generar_compensaciones";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "gen_dias",
	"m_strTable" => "public.generar_compensaciones",
	"m_srcTableName" => "public.generar_compensaciones"
));

$proto8["m_sql"] = "gen_dias";
$proto8["m_srcTableName"] = "public.generar_compensaciones";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "gen_cod_ocurrencia",
	"m_strTable" => "public.generar_compensaciones",
	"m_srcTableName" => "public.generar_compensaciones"
));

$proto10["m_sql"] = "gen_cod_ocurrencia";
$proto10["m_srcTableName"] = "public.generar_compensaciones";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "gen_cod_personal",
	"m_strTable" => "public.generar_compensaciones",
	"m_srcTableName" => "public.generar_compensaciones"
));

$proto12["m_sql"] = "gen_cod_personal";
$proto12["m_srcTableName"] = "public.generar_compensaciones";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto14=array();
$proto14["m_link"] = "SQLL_MAIN";
			$proto15=array();
$proto15["m_strName"] = "public.generar_compensaciones";
$proto15["m_srcTableName"] = "public.generar_compensaciones";
$proto15["m_columns"] = array();
$proto15["m_columns"][] = "gen_cod";
$proto15["m_columns"][] = "gen_dias";
$proto15["m_columns"][] = "gen_cod_ocurrencia";
$proto15["m_columns"][] = "gen_cod_personal";
$obj = new SQLTable($proto15);

$proto14["m_table"] = $obj;
$proto14["m_sql"] = "\"public\".generar_compensaciones";
$proto14["m_alias"] = "";
$proto14["m_srcTableName"] = "public.generar_compensaciones";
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
$proto0["m_srcTableName"]="public.generar_compensaciones";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_generar_compensaciones = createSqlQuery_generar_compensaciones();


	
		;

				

$tdatagenerar_compensaciones[".sqlquery"] = $queryData_generar_compensaciones;



$tdatagenerar_compensaciones[".hasEvents"] = false;

?>