<?php
$tdatatipos_legajos = array();
$tdatatipos_legajos[".searchableFields"] = array();
$tdatatipos_legajos[".ShortName"] = "tipos_legajos";
$tdatatipos_legajos[".OwnerID"] = "";
$tdatatipos_legajos[".OriginalTable"] = "public.tipos_legajos";


$tdatatipos_legajos[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatatipos_legajos[".originalPagesByType"] = $tdatatipos_legajos[".pagesByType"];
$tdatatipos_legajos[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatatipos_legajos[".originalPages"] = $tdatatipos_legajos[".pages"];
$tdatatipos_legajos[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatatipos_legajos[".originalDefaultPages"] = $tdatatipos_legajos[".defaultPages"];

//	field labels
$fieldLabelstipos_legajos = array();
$fieldToolTipstipos_legajos = array();
$pageTitlestipos_legajos = array();
$placeHolderstipos_legajos = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelstipos_legajos["Spanish"] = array();
	$fieldToolTipstipos_legajos["Spanish"] = array();
	$placeHolderstipos_legajos["Spanish"] = array();
	$pageTitlestipos_legajos["Spanish"] = array();
	$fieldLabelstipos_legajos["Spanish"]["tip_cod"] = "Tip Cod";
	$fieldToolTipstipos_legajos["Spanish"]["tip_cod"] = "";
	$placeHolderstipos_legajos["Spanish"]["tip_cod"] = "";
	$fieldLabelstipos_legajos["Spanish"]["tip_descripcion"] = "Descripción";
	$fieldToolTipstipos_legajos["Spanish"]["tip_descripcion"] = "";
	$placeHolderstipos_legajos["Spanish"]["tip_descripcion"] = "";
	$fieldLabelstipos_legajos["Spanish"]["tip_eliminable"] = "Eliminable";
	$fieldToolTipstipos_legajos["Spanish"]["tip_eliminable"] = "";
	$placeHolderstipos_legajos["Spanish"]["tip_eliminable"] = "";
	$fieldLabelstipos_legajos["Spanish"]["tip_tiempo_eliminable"] = "Tiempo para eliminar (Años)";
	$fieldToolTipstipos_legajos["Spanish"]["tip_tiempo_eliminable"] = "";
	$placeHolderstipos_legajos["Spanish"]["tip_tiempo_eliminable"] = "";
	if (count($fieldToolTipstipos_legajos["Spanish"]))
		$tdatatipos_legajos[".isUseToolTips"] = true;
}


	$tdatatipos_legajos[".NCSearch"] = true;



$tdatatipos_legajos[".shortTableName"] = "tipos_legajos";
$tdatatipos_legajos[".nSecOptions"] = 0;

$tdatatipos_legajos[".mainTableOwnerID"] = "";
$tdatatipos_legajos[".entityType"] = 0;
$tdatatipos_legajos[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatatipos_legajos[".strOriginalTableName"] = "public.tipos_legajos";

	



$tdatatipos_legajos[".showAddInPopup"] = false;

$tdatatipos_legajos[".showEditInPopup"] = false;

$tdatatipos_legajos[".showViewInPopup"] = false;

$tdatatipos_legajos[".listAjax"] = false;
//	temporary
//$tdatatipos_legajos[".listAjax"] = false;

	$tdatatipos_legajos[".audit"] = true;

	$tdatatipos_legajos[".locking"] = false;


$pages = $tdatatipos_legajos[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatatipos_legajos[".edit"] = true;
	$tdatatipos_legajos[".afterEditAction"] = 0;
	$tdatatipos_legajos[".closePopupAfterEdit"] = 1;
	$tdatatipos_legajos[".afterEditActionDetTable"] = "public.legajos";
}

if( $pages[PAGE_ADD] ) {
$tdatatipos_legajos[".add"] = true;
$tdatatipos_legajos[".afterAddAction"] = 0;
$tdatatipos_legajos[".closePopupAfterAdd"] = 1;
$tdatatipos_legajos[".afterAddActionDetTable"] = "public.legajos";
}

if( $pages[PAGE_LIST] ) {
	$tdatatipos_legajos[".list"] = true;
}



$tdatatipos_legajos[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatatipos_legajos[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatatipos_legajos[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatatipos_legajos[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatatipos_legajos[".printFriendly"] = true;
}



$tdatatipos_legajos[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatatipos_legajos[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatatipos_legajos[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatatipos_legajos[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatatipos_legajos[".ajaxCodeSnippetAdded"] = false;

$tdatatipos_legajos[".buttonsAdded"] = false;

$tdatatipos_legajos[".addPageEvents"] = true;

// use timepicker for search panel
$tdatatipos_legajos[".isUseTimeForSearch"] = false;


$tdatatipos_legajos[".badgeColor"] = "008B8B";


$tdatatipos_legajos[".allSearchFields"] = array();
$tdatatipos_legajos[".filterFields"] = array();
$tdatatipos_legajos[".requiredSearchFields"] = array();

$tdatatipos_legajos[".googleLikeFields"] = array();
$tdatatipos_legajos[".googleLikeFields"][] = "tip_cod";
$tdatatipos_legajos[".googleLikeFields"][] = "tip_descripcion";
$tdatatipos_legajos[".googleLikeFields"][] = "tip_eliminable";
$tdatatipos_legajos[".googleLikeFields"][] = "tip_tiempo_eliminable";



$tdatatipos_legajos[".tableType"] = "list";

$tdatatipos_legajos[".printerPageOrientation"] = 0;
$tdatatipos_legajos[".nPrinterPageScale"] = 100;

$tdatatipos_legajos[".nPrinterSplitRecords"] = 40;

$tdatatipos_legajos[".geocodingEnabled"] = false;










$tdatatipos_legajos[".pageSize"] = 20;

$tdatatipos_legajos[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatatipos_legajos[".strOrderBy"] = $tstrOrderBy;

$tdatatipos_legajos[".orderindexes"] = array();


$tdatatipos_legajos[".sqlHead"] = "SELECT tip_cod,  	tip_descripcion,  	tip_eliminable,  	tip_tiempo_eliminable";
$tdatatipos_legajos[".sqlFrom"] = "FROM \"public\".tipos_legajos";
$tdatatipos_legajos[".sqlWhereExpr"] = "";
$tdatatipos_legajos[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatipos_legajos[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatipos_legajos[".arrGroupsPerPage"] = $arrGPP;

$tdatatipos_legajos[".highlightSearchResults"] = true;

$tableKeystipos_legajos = array();
$tableKeystipos_legajos[] = "tip_cod";
$tdatatipos_legajos[".Keys"] = $tableKeystipos_legajos;


$tdatatipos_legajos[".hideMobileList"] = array();




//	tip_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "tip_cod";
	$fdata["GoodName"] = "tip_cod";
	$fdata["ownerTable"] = "public.tipos_legajos";
	$fdata["Label"] = GetFieldLabel("public_tipos_legajos","tip_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "tip_cod";

		$fdata["sourceSingle"] = "tip_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_cod";

	
	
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


	$tdatatipos_legajos["tip_cod"] = $fdata;
		$tdatatipos_legajos[".searchableFields"][] = "tip_cod";
//	tip_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tip_descripcion";
	$fdata["GoodName"] = "tip_descripcion";
	$fdata["ownerTable"] = "public.tipos_legajos";
	$fdata["Label"] = GetFieldLabel("public_tipos_legajos","tip_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_descripcion";

		$fdata["sourceSingle"] = "tip_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_descripcion";

	
	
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


	$tdatatipos_legajos["tip_descripcion"] = $fdata;
		$tdatatipos_legajos[".searchableFields"][] = "tip_descripcion";
//	tip_eliminable
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "tip_eliminable";
	$fdata["GoodName"] = "tip_eliminable";
	$fdata["ownerTable"] = "public.tipos_legajos";
	$fdata["Label"] = GetFieldLabel("public_tipos_legajos","tip_eliminable");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "tip_eliminable";

		$fdata["sourceSingle"] = "tip_eliminable";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_eliminable";

	
	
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
	$edata["LookupTable"] = "public.estados";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 4;

		$edata["HorizontalLookup"] = true;

		
	$edata["LinkField"] = "es_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "es_descripcion";

	

	
	$edata["LookupOrderBy"] = "es_cod";

	
	
	
	

	
	
	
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
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdatatipos_legajos["tip_eliminable"] = $fdata;
		$tdatatipos_legajos[".searchableFields"][] = "tip_eliminable";
//	tip_tiempo_eliminable
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "tip_tiempo_eliminable";
	$fdata["GoodName"] = "tip_tiempo_eliminable";
	$fdata["ownerTable"] = "public.tipos_legajos";
	$fdata["Label"] = GetFieldLabel("public_tipos_legajos","tip_tiempo_eliminable");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tip_tiempo_eliminable";

		$fdata["sourceSingle"] = "tip_tiempo_eliminable";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tip_tiempo_eliminable";

	
	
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

	
	
	
	
			$edata["HTML5InuptType"] = "number";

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


	$tdatatipos_legajos["tip_tiempo_eliminable"] = $fdata;
		$tdatatipos_legajos[".searchableFields"][] = "tip_tiempo_eliminable";


$tables_data["public.tipos_legajos"]=&$tdatatipos_legajos;
$field_labels["public_tipos_legajos"] = &$fieldLabelstipos_legajos;
$fieldToolTips["public_tipos_legajos"] = &$fieldToolTipstipos_legajos;
$placeHolders["public_tipos_legajos"] = &$placeHolderstipos_legajos;
$page_titles["public_tipos_legajos"] = &$pageTitlestipos_legajos;


changeTextControlsToDate( "public.tipos_legajos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.tipos_legajos"] = array();
//	public.legajos
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.legajos";
		$detailsParam["dOriginalTable"] = "public.legajos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "legajos";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_legajos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.tipos_legajos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.tipos_legajos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.tipos_legajos"][$dIndex]["masterKeys"][]="tip_cod";

				$detailsTablesData["public.tipos_legajos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.tipos_legajos"][$dIndex]["detailKeys"][]="leg_cod_tipo";
//	public.legajos_funcionarios
	
	

		$dIndex = 1;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.legajos_funcionarios";
		$detailsParam["dOriginalTable"] = "public.legajos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "legajos_funcionarios";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_legajos_funcionarios");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.tipos_legajos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.tipos_legajos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.tipos_legajos"][$dIndex]["masterKeys"][]="tip_cod";

				$detailsTablesData["public.tipos_legajos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.tipos_legajos"][$dIndex]["detailKeys"][]="leg_cod_tipo";
//	public.legajos_admin
	
	

		$dIndex = 2;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.legajos_admin";
		$detailsParam["dOriginalTable"] = "public.legajos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "legajos_admin";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_legajos_admin");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.tipos_legajos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.tipos_legajos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.tipos_legajos"][$dIndex]["masterKeys"][]="tip_cod";

				$detailsTablesData["public.tipos_legajos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.tipos_legajos"][$dIndex]["detailKeys"][]="leg_cod_tipo";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.tipos_legajos"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_tipos_legajos()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "tip_cod,  	tip_descripcion,  	tip_eliminable,  	tip_tiempo_eliminable";
$proto0["m_strFrom"] = "FROM \"public\".tipos_legajos";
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
	"m_strName" => "tip_cod",
	"m_strTable" => "public.tipos_legajos",
	"m_srcTableName" => "public.tipos_legajos"
));

$proto6["m_sql"] = "tip_cod";
$proto6["m_srcTableName"] = "public.tipos_legajos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_descripcion",
	"m_strTable" => "public.tipos_legajos",
	"m_srcTableName" => "public.tipos_legajos"
));

$proto8["m_sql"] = "tip_descripcion";
$proto8["m_srcTableName"] = "public.tipos_legajos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_eliminable",
	"m_strTable" => "public.tipos_legajos",
	"m_srcTableName" => "public.tipos_legajos"
));

$proto10["m_sql"] = "tip_eliminable";
$proto10["m_srcTableName"] = "public.tipos_legajos";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_tiempo_eliminable",
	"m_strTable" => "public.tipos_legajos",
	"m_srcTableName" => "public.tipos_legajos"
));

$proto12["m_sql"] = "tip_tiempo_eliminable";
$proto12["m_srcTableName"] = "public.tipos_legajos";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto14=array();
$proto14["m_link"] = "SQLL_MAIN";
			$proto15=array();
$proto15["m_strName"] = "public.tipos_legajos";
$proto15["m_srcTableName"] = "public.tipos_legajos";
$proto15["m_columns"] = array();
$proto15["m_columns"][] = "tip_cod";
$proto15["m_columns"][] = "tip_descripcion";
$proto15["m_columns"][] = "tip_eliminable";
$proto15["m_columns"][] = "tip_tiempo_eliminable";
$obj = new SQLTable($proto15);

$proto14["m_table"] = $obj;
$proto14["m_sql"] = "\"public\".tipos_legajos";
$proto14["m_alias"] = "";
$proto14["m_srcTableName"] = "public.tipos_legajos";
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
$proto0["m_srcTableName"]="public.tipos_legajos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tipos_legajos = createSqlQuery_tipos_legajos();


	
		;

				

$tdatatipos_legajos[".sqlquery"] = $queryData_tipos_legajos;



include_once(getabspath("include/tipos_legajos_events.php"));
$tdatatipos_legajos[".hasEvents"] = true;

?>