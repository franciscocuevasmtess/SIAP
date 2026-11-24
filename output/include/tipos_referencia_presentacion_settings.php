<?php
$tdatatipos_referencia_presentacion = array();
$tdatatipos_referencia_presentacion[".searchableFields"] = array();
$tdatatipos_referencia_presentacion[".ShortName"] = "tipos_referencia_presentacion";
$tdatatipos_referencia_presentacion[".OwnerID"] = "";
$tdatatipos_referencia_presentacion[".OriginalTable"] = "rrhh_permisos.tipos_referencia_presentacion";


$tdatatipos_referencia_presentacion[".pagesByType"] = my_json_decode( "{}" );
$tdatatipos_referencia_presentacion[".originalPagesByType"] = $tdatatipos_referencia_presentacion[".pagesByType"];
$tdatatipos_referencia_presentacion[".pages"] = types2pages( my_json_decode( "{}" ) );
$tdatatipos_referencia_presentacion[".originalPages"] = $tdatatipos_referencia_presentacion[".pages"];
$tdatatipos_referencia_presentacion[".defaultPages"] = my_json_decode( "{}" );
$tdatatipos_referencia_presentacion[".originalDefaultPages"] = $tdatatipos_referencia_presentacion[".defaultPages"];

//	field labels
$fieldLabelstipos_referencia_presentacion = array();
$fieldToolTipstipos_referencia_presentacion = array();
$pageTitlestipos_referencia_presentacion = array();
$placeHolderstipos_referencia_presentacion = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelstipos_referencia_presentacion["Spanish"] = array();
	$fieldToolTipstipos_referencia_presentacion["Spanish"] = array();
	$placeHolderstipos_referencia_presentacion["Spanish"] = array();
	$pageTitlestipos_referencia_presentacion["Spanish"] = array();
	$fieldLabelstipos_referencia_presentacion["Spanish"]["id"] = "Id";
	$fieldToolTipstipos_referencia_presentacion["Spanish"]["id"] = "";
	$placeHolderstipos_referencia_presentacion["Spanish"]["id"] = "";
	$fieldLabelstipos_referencia_presentacion["Spanish"]["codigo_tipo_referencia"] = "Codigo Tipo Referencia";
	$fieldToolTipstipos_referencia_presentacion["Spanish"]["codigo_tipo_referencia"] = "";
	$placeHolderstipos_referencia_presentacion["Spanish"]["codigo_tipo_referencia"] = "";
	$fieldLabelstipos_referencia_presentacion["Spanish"]["descripcion"] = "Descripcion";
	$fieldToolTipstipos_referencia_presentacion["Spanish"]["descripcion"] = "";
	$placeHolderstipos_referencia_presentacion["Spanish"]["descripcion"] = "";
	if (count($fieldToolTipstipos_referencia_presentacion["Spanish"]))
		$tdatatipos_referencia_presentacion[".isUseToolTips"] = true;
}


	$tdatatipos_referencia_presentacion[".NCSearch"] = true;



$tdatatipos_referencia_presentacion[".shortTableName"] = "tipos_referencia_presentacion";
$tdatatipos_referencia_presentacion[".nSecOptions"] = 0;

$tdatatipos_referencia_presentacion[".mainTableOwnerID"] = "";
$tdatatipos_referencia_presentacion[".entityType"] = 0;
$tdatatipos_referencia_presentacion[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatatipos_referencia_presentacion[".strOriginalTableName"] = "rrhh_permisos.tipos_referencia_presentacion";

	



$tdatatipos_referencia_presentacion[".showAddInPopup"] = false;

$tdatatipos_referencia_presentacion[".showEditInPopup"] = false;

$tdatatipos_referencia_presentacion[".showViewInPopup"] = false;

$tdatatipos_referencia_presentacion[".listAjax"] = false;
//	temporary
//$tdatatipos_referencia_presentacion[".listAjax"] = false;

	$tdatatipos_referencia_presentacion[".audit"] = false;

	$tdatatipos_referencia_presentacion[".locking"] = false;


$pages = $tdatatipos_referencia_presentacion[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatatipos_referencia_presentacion[".edit"] = true;
	$tdatatipos_referencia_presentacion[".afterEditAction"] = 1;
	$tdatatipos_referencia_presentacion[".closePopupAfterEdit"] = 1;
	$tdatatipos_referencia_presentacion[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatatipos_referencia_presentacion[".add"] = true;
$tdatatipos_referencia_presentacion[".afterAddAction"] = 1;
$tdatatipos_referencia_presentacion[".closePopupAfterAdd"] = 1;
$tdatatipos_referencia_presentacion[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatatipos_referencia_presentacion[".list"] = true;
}



$tdatatipos_referencia_presentacion[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatatipos_referencia_presentacion[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatatipos_referencia_presentacion[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatatipos_referencia_presentacion[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatatipos_referencia_presentacion[".printFriendly"] = true;
}



$tdatatipos_referencia_presentacion[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatatipos_referencia_presentacion[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatatipos_referencia_presentacion[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatatipos_referencia_presentacion[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatatipos_referencia_presentacion[".ajaxCodeSnippetAdded"] = false;

$tdatatipos_referencia_presentacion[".buttonsAdded"] = false;

$tdatatipos_referencia_presentacion[".addPageEvents"] = false;

// use timepicker for search panel
$tdatatipos_referencia_presentacion[".isUseTimeForSearch"] = false;


$tdatatipos_referencia_presentacion[".badgeColor"] = "D2691E";


$tdatatipos_referencia_presentacion[".allSearchFields"] = array();
$tdatatipos_referencia_presentacion[".filterFields"] = array();
$tdatatipos_referencia_presentacion[".requiredSearchFields"] = array();

$tdatatipos_referencia_presentacion[".googleLikeFields"] = array();
$tdatatipos_referencia_presentacion[".googleLikeFields"][] = "id";
$tdatatipos_referencia_presentacion[".googleLikeFields"][] = "codigo_tipo_referencia";
$tdatatipos_referencia_presentacion[".googleLikeFields"][] = "descripcion";



$tdatatipos_referencia_presentacion[".tableType"] = "list";

$tdatatipos_referencia_presentacion[".printerPageOrientation"] = 0;
$tdatatipos_referencia_presentacion[".nPrinterPageScale"] = 100;

$tdatatipos_referencia_presentacion[".nPrinterSplitRecords"] = 40;

$tdatatipos_referencia_presentacion[".geocodingEnabled"] = false;










$tdatatipos_referencia_presentacion[".pageSize"] = 20;

$tdatatipos_referencia_presentacion[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatatipos_referencia_presentacion[".strOrderBy"] = $tstrOrderBy;

$tdatatipos_referencia_presentacion[".orderindexes"] = array();


$tdatatipos_referencia_presentacion[".sqlHead"] = "SELECT id,  	codigo_tipo_referencia,  	descripcion";
$tdatatipos_referencia_presentacion[".sqlFrom"] = "FROM rrhh_permisos.tipos_referencia_presentacion";
$tdatatipos_referencia_presentacion[".sqlWhereExpr"] = "";
$tdatatipos_referencia_presentacion[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatipos_referencia_presentacion[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatipos_referencia_presentacion[".arrGroupsPerPage"] = $arrGPP;

$tdatatipos_referencia_presentacion[".highlightSearchResults"] = true;

$tableKeystipos_referencia_presentacion = array();
$tableKeystipos_referencia_presentacion[] = "id";
$tdatatipos_referencia_presentacion[".Keys"] = $tableKeystipos_referencia_presentacion;


$tdatatipos_referencia_presentacion[".hideMobileList"] = array();




//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "rrhh_permisos.tipos_referencia_presentacion";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_tipos_referencia_presentacion","id");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "id";

		$fdata["sourceSingle"] = "id";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "id";

	
	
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


	$tdatatipos_referencia_presentacion["id"] = $fdata;
		$tdatatipos_referencia_presentacion[".searchableFields"][] = "id";
//	codigo_tipo_referencia
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "codigo_tipo_referencia";
	$fdata["GoodName"] = "codigo_tipo_referencia";
	$fdata["ownerTable"] = "rrhh_permisos.tipos_referencia_presentacion";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_tipos_referencia_presentacion","codigo_tipo_referencia");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "codigo_tipo_referencia";

		$fdata["sourceSingle"] = "codigo_tipo_referencia";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "codigo_tipo_referencia";

	
	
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


	$tdatatipos_referencia_presentacion["codigo_tipo_referencia"] = $fdata;
		$tdatatipos_referencia_presentacion[".searchableFields"][] = "codigo_tipo_referencia";
//	descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "descripcion";
	$fdata["GoodName"] = "descripcion";
	$fdata["ownerTable"] = "rrhh_permisos.tipos_referencia_presentacion";
	$fdata["Label"] = GetFieldLabel("rrhh_permisos_tipos_referencia_presentacion","descripcion");
	$fdata["FieldType"] = 200;


	
	
			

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


	$tdatatipos_referencia_presentacion["descripcion"] = $fdata;
		$tdatatipos_referencia_presentacion[".searchableFields"][] = "descripcion";


$tables_data["rrhh_permisos.tipos_referencia_presentacion"]=&$tdatatipos_referencia_presentacion;
$field_labels["rrhh_permisos_tipos_referencia_presentacion"] = &$fieldLabelstipos_referencia_presentacion;
$fieldToolTips["rrhh_permisos_tipos_referencia_presentacion"] = &$fieldToolTipstipos_referencia_presentacion;
$placeHolders["rrhh_permisos_tipos_referencia_presentacion"] = &$placeHolderstipos_referencia_presentacion;
$page_titles["rrhh_permisos_tipos_referencia_presentacion"] = &$pageTitlestipos_referencia_presentacion;


changeTextControlsToDate( "rrhh_permisos.tipos_referencia_presentacion" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["rrhh_permisos.tipos_referencia_presentacion"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["rrhh_permisos.tipos_referencia_presentacion"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_tipos_referencia_presentacion()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "id,  	codigo_tipo_referencia,  	descripcion";
$proto0["m_strFrom"] = "FROM rrhh_permisos.tipos_referencia_presentacion";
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
	"m_strName" => "id",
	"m_strTable" => "rrhh_permisos.tipos_referencia_presentacion",
	"m_srcTableName" => "rrhh_permisos.tipos_referencia_presentacion"
));

$proto6["m_sql"] = "id";
$proto6["m_srcTableName"] = "rrhh_permisos.tipos_referencia_presentacion";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "codigo_tipo_referencia",
	"m_strTable" => "rrhh_permisos.tipos_referencia_presentacion",
	"m_srcTableName" => "rrhh_permisos.tipos_referencia_presentacion"
));

$proto8["m_sql"] = "codigo_tipo_referencia";
$proto8["m_srcTableName"] = "rrhh_permisos.tipos_referencia_presentacion";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "descripcion",
	"m_strTable" => "rrhh_permisos.tipos_referencia_presentacion",
	"m_srcTableName" => "rrhh_permisos.tipos_referencia_presentacion"
));

$proto10["m_sql"] = "descripcion";
$proto10["m_srcTableName"] = "rrhh_permisos.tipos_referencia_presentacion";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strName"] = "rrhh_permisos.tipos_referencia_presentacion";
$proto13["m_srcTableName"] = "rrhh_permisos.tipos_referencia_presentacion";
$proto13["m_columns"] = array();
$proto13["m_columns"][] = "id";
$proto13["m_columns"][] = "codigo_tipo_referencia";
$proto13["m_columns"][] = "descripcion";
$obj = new SQLTable($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "rrhh_permisos.tipos_referencia_presentacion";
$proto12["m_alias"] = "";
$proto12["m_srcTableName"] = "rrhh_permisos.tipos_referencia_presentacion";
$proto14=array();
$proto14["m_sql"] = "";
$proto14["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto14["m_column"]=$obj;
$proto14["m_contained"] = array();
$proto14["m_strCase"] = "";
$proto14["m_havingmode"] = false;
$proto14["m_inBrackets"] = false;
$proto14["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto14);

$proto12["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto12);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="rrhh_permisos.tipos_referencia_presentacion";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tipos_referencia_presentacion = createSqlQuery_tipos_referencia_presentacion();


	
		;

			

$tdatatipos_referencia_presentacion[".sqlquery"] = $queryData_tipos_referencia_presentacion;



$tdatatipos_referencia_presentacion[".hasEvents"] = false;

?>