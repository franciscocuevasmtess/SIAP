<?php
$tdataregla_definicion = array();
$tdataregla_definicion[".searchableFields"] = array();
$tdataregla_definicion[".ShortName"] = "regla_definicion";
$tdataregla_definicion[".OwnerID"] = "";
$tdataregla_definicion[".OriginalTable"] = "siap_calculo.regla_definicion";


$tdataregla_definicion[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataregla_definicion[".originalPagesByType"] = $tdataregla_definicion[".pagesByType"];
$tdataregla_definicion[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataregla_definicion[".originalPages"] = $tdataregla_definicion[".pages"];
$tdataregla_definicion[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataregla_definicion[".originalDefaultPages"] = $tdataregla_definicion[".defaultPages"];

//	field labels
$fieldLabelsregla_definicion = array();
$fieldToolTipsregla_definicion = array();
$pageTitlesregla_definicion = array();
$placeHoldersregla_definicion = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsregla_definicion["Spanish"] = array();
	$fieldToolTipsregla_definicion["Spanish"] = array();
	$placeHoldersregla_definicion["Spanish"] = array();
	$pageTitlesregla_definicion["Spanish"] = array();
	$fieldLabelsregla_definicion["Spanish"]["codigo"] = "Codigo";
	$fieldToolTipsregla_definicion["Spanish"]["codigo"] = "";
	$placeHoldersregla_definicion["Spanish"]["codigo"] = "";
	$fieldLabelsregla_definicion["Spanish"]["descripcion"] = "Descripcion";
	$fieldToolTipsregla_definicion["Spanish"]["descripcion"] = "";
	$placeHoldersregla_definicion["Spanish"]["descripcion"] = "";
	$fieldLabelsregla_definicion["Spanish"]["opciones"] = "Opciones";
	$fieldToolTipsregla_definicion["Spanish"]["opciones"] = "";
	$placeHoldersregla_definicion["Spanish"]["opciones"] = "";
	$fieldLabelsregla_definicion["Spanish"]["obligatoria"] = "Obligatoria";
	$fieldToolTipsregla_definicion["Spanish"]["obligatoria"] = "";
	$placeHoldersregla_definicion["Spanish"]["obligatoria"] = "";
	if (count($fieldToolTipsregla_definicion["Spanish"]))
		$tdataregla_definicion[".isUseToolTips"] = true;
}


	$tdataregla_definicion[".NCSearch"] = true;



$tdataregla_definicion[".shortTableName"] = "regla_definicion";
$tdataregla_definicion[".nSecOptions"] = 0;

$tdataregla_definicion[".mainTableOwnerID"] = "";
$tdataregla_definicion[".entityType"] = 0;
$tdataregla_definicion[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataregla_definicion[".strOriginalTableName"] = "siap_calculo.regla_definicion";

	



$tdataregla_definicion[".showAddInPopup"] = false;

$tdataregla_definicion[".showEditInPopup"] = false;

$tdataregla_definicion[".showViewInPopup"] = false;

$tdataregla_definicion[".listAjax"] = false;
//	temporary
//$tdataregla_definicion[".listAjax"] = false;

	$tdataregla_definicion[".audit"] = false;

	$tdataregla_definicion[".locking"] = false;


$pages = $tdataregla_definicion[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataregla_definicion[".edit"] = true;
	$tdataregla_definicion[".afterEditAction"] = 1;
	$tdataregla_definicion[".closePopupAfterEdit"] = 1;
	$tdataregla_definicion[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdataregla_definicion[".add"] = true;
$tdataregla_definicion[".afterAddAction"] = 1;
$tdataregla_definicion[".closePopupAfterAdd"] = 1;
$tdataregla_definicion[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdataregla_definicion[".list"] = true;
}



$tdataregla_definicion[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataregla_definicion[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataregla_definicion[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataregla_definicion[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataregla_definicion[".printFriendly"] = true;
}



$tdataregla_definicion[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataregla_definicion[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataregla_definicion[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataregla_definicion[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataregla_definicion[".ajaxCodeSnippetAdded"] = false;

$tdataregla_definicion[".buttonsAdded"] = false;

$tdataregla_definicion[".addPageEvents"] = false;

// use timepicker for search panel
$tdataregla_definicion[".isUseTimeForSearch"] = false;


$tdataregla_definicion[".badgeColor"] = "4682B4";


$tdataregla_definicion[".allSearchFields"] = array();
$tdataregla_definicion[".filterFields"] = array();
$tdataregla_definicion[".requiredSearchFields"] = array();

$tdataregla_definicion[".googleLikeFields"] = array();
$tdataregla_definicion[".googleLikeFields"][] = "codigo";
$tdataregla_definicion[".googleLikeFields"][] = "descripcion";
$tdataregla_definicion[".googleLikeFields"][] = "opciones";
$tdataregla_definicion[".googleLikeFields"][] = "obligatoria";



$tdataregla_definicion[".tableType"] = "list";

$tdataregla_definicion[".printerPageOrientation"] = 0;
$tdataregla_definicion[".nPrinterPageScale"] = 100;

$tdataregla_definicion[".nPrinterSplitRecords"] = 40;

$tdataregla_definicion[".geocodingEnabled"] = false;










$tdataregla_definicion[".pageSize"] = 20;

$tdataregla_definicion[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdataregla_definicion[".strOrderBy"] = $tstrOrderBy;

$tdataregla_definicion[".orderindexes"] = array();


$tdataregla_definicion[".sqlHead"] = "SELECT codigo,  	descripcion,  	opciones,  	obligatoria";
$tdataregla_definicion[".sqlFrom"] = "FROM siap_calculo.regla_definicion";
$tdataregla_definicion[".sqlWhereExpr"] = "";
$tdataregla_definicion[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataregla_definicion[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataregla_definicion[".arrGroupsPerPage"] = $arrGPP;

$tdataregla_definicion[".highlightSearchResults"] = true;

$tableKeysregla_definicion = array();
$tableKeysregla_definicion[] = "codigo";
$tdataregla_definicion[".Keys"] = $tableKeysregla_definicion;


$tdataregla_definicion[".hideMobileList"] = array();




//	codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "codigo";
	$fdata["GoodName"] = "codigo";
	$fdata["ownerTable"] = "siap_calculo.regla_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_regla_definicion","codigo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "codigo";

		$fdata["sourceSingle"] = "codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "codigo";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdataregla_definicion["codigo"] = $fdata;
		$tdataregla_definicion[".searchableFields"][] = "codigo";
//	descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "descripcion";
	$fdata["GoodName"] = "descripcion";
	$fdata["ownerTable"] = "siap_calculo.regla_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_regla_definicion","descripcion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "descripcion";

		$fdata["sourceSingle"] = "descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "descripcion";

	
	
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

		$edata["maxNumberOfFiles"] = 0;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

		$edata["CreateThumbnail"] = true;
	$edata["StrThumbnail"] = "th";
			$edata["ThumbnailSize"] = 600;

			
	
	
	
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


	$tdataregla_definicion["descripcion"] = $fdata;
		$tdataregla_definicion[".searchableFields"][] = "descripcion";
//	opciones
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "opciones";
	$fdata["GoodName"] = "opciones";
	$fdata["ownerTable"] = "siap_calculo.regla_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_regla_definicion","opciones");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "opciones";

		$fdata["sourceSingle"] = "opciones";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "opciones";

	
	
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


	$tdataregla_definicion["opciones"] = $fdata;
		$tdataregla_definicion[".searchableFields"][] = "opciones";
//	obligatoria
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "obligatoria";
	$fdata["GoodName"] = "obligatoria";
	$fdata["ownerTable"] = "siap_calculo.regla_definicion";
	$fdata["Label"] = GetFieldLabel("siap_calculo_regla_definicion","obligatoria");
	$fdata["FieldType"] = 11;


	
	
			

		$fdata["strField"] = "obligatoria";

		$fdata["sourceSingle"] = "obligatoria";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "obligatoria";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Checkbox");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Checkbox");

	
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


	$tdataregla_definicion["obligatoria"] = $fdata;
		$tdataregla_definicion[".searchableFields"][] = "obligatoria";


$tables_data["siap_calculo.regla_definicion"]=&$tdataregla_definicion;
$field_labels["siap_calculo_regla_definicion"] = &$fieldLabelsregla_definicion;
$fieldToolTips["siap_calculo_regla_definicion"] = &$fieldToolTipsregla_definicion;
$placeHolders["siap_calculo_regla_definicion"] = &$placeHoldersregla_definicion;
$page_titles["siap_calculo_regla_definicion"] = &$pageTitlesregla_definicion;


changeTextControlsToDate( "siap_calculo.regla_definicion" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["siap_calculo.regla_definicion"] = array();
//	siap_calculo.decision_regla
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="siap_calculo.decision_regla";
		$detailsParam["dOriginalTable"] = "siap_calculo.decision_regla";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "decision_regla";
	$detailsParam["dCaptionTable"] = GetTableCaption("siap_calculo_decision_regla");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["siap_calculo.regla_definicion"][$dIndex] = $detailsParam;

	
		$detailsTablesData["siap_calculo.regla_definicion"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["siap_calculo.regla_definicion"][$dIndex]["masterKeys"][]="codigo";

				$detailsTablesData["siap_calculo.regla_definicion"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["siap_calculo.regla_definicion"][$dIndex]["detailKeys"][]="codigo";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["siap_calculo.regla_definicion"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_regla_definicion()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "codigo,  	descripcion,  	opciones,  	obligatoria";
$proto0["m_strFrom"] = "FROM siap_calculo.regla_definicion";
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
	"m_strName" => "codigo",
	"m_strTable" => "siap_calculo.regla_definicion",
	"m_srcTableName" => "siap_calculo.regla_definicion"
));

$proto6["m_sql"] = "codigo";
$proto6["m_srcTableName"] = "siap_calculo.regla_definicion";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "descripcion",
	"m_strTable" => "siap_calculo.regla_definicion",
	"m_srcTableName" => "siap_calculo.regla_definicion"
));

$proto8["m_sql"] = "descripcion";
$proto8["m_srcTableName"] = "siap_calculo.regla_definicion";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "opciones",
	"m_strTable" => "siap_calculo.regla_definicion",
	"m_srcTableName" => "siap_calculo.regla_definicion"
));

$proto10["m_sql"] = "opciones";
$proto10["m_srcTableName"] = "siap_calculo.regla_definicion";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "obligatoria",
	"m_strTable" => "siap_calculo.regla_definicion",
	"m_srcTableName" => "siap_calculo.regla_definicion"
));

$proto12["m_sql"] = "obligatoria";
$proto12["m_srcTableName"] = "siap_calculo.regla_definicion";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto14=array();
$proto14["m_link"] = "SQLL_MAIN";
			$proto15=array();
$proto15["m_strName"] = "siap_calculo.regla_definicion";
$proto15["m_srcTableName"] = "siap_calculo.regla_definicion";
$proto15["m_columns"] = array();
$proto15["m_columns"][] = "codigo";
$proto15["m_columns"][] = "descripcion";
$proto15["m_columns"][] = "opciones";
$proto15["m_columns"][] = "obligatoria";
$obj = new SQLTable($proto15);

$proto14["m_table"] = $obj;
$proto14["m_sql"] = "siap_calculo.regla_definicion";
$proto14["m_alias"] = "";
$proto14["m_srcTableName"] = "siap_calculo.regla_definicion";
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
$proto0["m_srcTableName"]="siap_calculo.regla_definicion";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_regla_definicion = createSqlQuery_regla_definicion();


	
		;

				

$tdataregla_definicion[".sqlquery"] = $queryData_regla_definicion;



$tdataregla_definicion[".hasEvents"] = false;

?>