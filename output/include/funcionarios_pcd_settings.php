<?php
$tdatafuncionarios_pcd = array();
$tdatafuncionarios_pcd[".searchableFields"] = array();
$tdatafuncionarios_pcd[".ShortName"] = "funcionarios_pcd";
$tdatafuncionarios_pcd[".OwnerID"] = "";
$tdatafuncionarios_pcd[".OriginalTable"] = "public.personales";


$tdatafuncionarios_pcd[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" );
$tdatafuncionarios_pcd[".originalPagesByType"] = $tdatafuncionarios_pcd[".pagesByType"];
$tdatafuncionarios_pcd[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" ) );
$tdatafuncionarios_pcd[".originalPages"] = $tdatafuncionarios_pcd[".pages"];
$tdatafuncionarios_pcd[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"search\":\"search\"}" );
$tdatafuncionarios_pcd[".originalDefaultPages"] = $tdatafuncionarios_pcd[".defaultPages"];

//	field labels
$fieldLabelsfuncionarios_pcd = array();
$fieldToolTipsfuncionarios_pcd = array();
$pageTitlesfuncionarios_pcd = array();
$placeHoldersfuncionarios_pcd = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsfuncionarios_pcd["Spanish"] = array();
	$fieldToolTipsfuncionarios_pcd["Spanish"] = array();
	$placeHoldersfuncionarios_pcd["Spanish"] = array();
	$pageTitlesfuncionarios_pcd["Spanish"] = array();
	$fieldLabelsfuncionarios_pcd["Spanish"]["per_pcd"] = "Per Pcd";
	$fieldToolTipsfuncionarios_pcd["Spanish"]["per_pcd"] = "";
	$placeHoldersfuncionarios_pcd["Spanish"]["per_pcd"] = "";
	$fieldLabelsfuncionarios_pcd["Spanish"]["cantidad"] = "Cantidad";
	$fieldToolTipsfuncionarios_pcd["Spanish"]["cantidad"] = "";
	$placeHoldersfuncionarios_pcd["Spanish"]["cantidad"] = "";
	$fieldLabelsfuncionarios_pcd["Spanish"]["pcd"] = "Pcd";
	$fieldToolTipsfuncionarios_pcd["Spanish"]["pcd"] = "";
	$placeHoldersfuncionarios_pcd["Spanish"]["pcd"] = "";
	if (count($fieldToolTipsfuncionarios_pcd["Spanish"]))
		$tdatafuncionarios_pcd[".isUseToolTips"] = true;
}


	$tdatafuncionarios_pcd[".NCSearch"] = true;



$tdatafuncionarios_pcd[".shortTableName"] = "funcionarios_pcd";
$tdatafuncionarios_pcd[".nSecOptions"] = 0;

$tdatafuncionarios_pcd[".mainTableOwnerID"] = "";
$tdatafuncionarios_pcd[".entityType"] = 1;
$tdatafuncionarios_pcd[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatafuncionarios_pcd[".strOriginalTableName"] = "public.personales";

	



$tdatafuncionarios_pcd[".showAddInPopup"] = false;

$tdatafuncionarios_pcd[".showEditInPopup"] = false;

$tdatafuncionarios_pcd[".showViewInPopup"] = false;

$tdatafuncionarios_pcd[".listAjax"] = false;
//	temporary
//$tdatafuncionarios_pcd[".listAjax"] = false;

	$tdatafuncionarios_pcd[".audit"] = true;

	$tdatafuncionarios_pcd[".locking"] = false;


$pages = $tdatafuncionarios_pcd[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatafuncionarios_pcd[".edit"] = true;
	$tdatafuncionarios_pcd[".afterEditAction"] = 1;
	$tdatafuncionarios_pcd[".closePopupAfterEdit"] = 1;
	$tdatafuncionarios_pcd[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatafuncionarios_pcd[".add"] = true;
$tdatafuncionarios_pcd[".afterAddAction"] = 1;
$tdatafuncionarios_pcd[".closePopupAfterAdd"] = 1;
$tdatafuncionarios_pcd[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatafuncionarios_pcd[".list"] = true;
}



$tdatafuncionarios_pcd[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatafuncionarios_pcd[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatafuncionarios_pcd[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatafuncionarios_pcd[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatafuncionarios_pcd[".printFriendly"] = true;
}



$tdatafuncionarios_pcd[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatafuncionarios_pcd[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatafuncionarios_pcd[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatafuncionarios_pcd[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatafuncionarios_pcd[".ajaxCodeSnippetAdded"] = false;

$tdatafuncionarios_pcd[".buttonsAdded"] = false;

$tdatafuncionarios_pcd[".addPageEvents"] = false;

// use timepicker for search panel
$tdatafuncionarios_pcd[".isUseTimeForSearch"] = false;


$tdatafuncionarios_pcd[".badgeColor"] = "D2AF80";


$tdatafuncionarios_pcd[".allSearchFields"] = array();
$tdatafuncionarios_pcd[".filterFields"] = array();
$tdatafuncionarios_pcd[".requiredSearchFields"] = array();

$tdatafuncionarios_pcd[".googleLikeFields"] = array();
$tdatafuncionarios_pcd[".googleLikeFields"][] = "cantidad";
$tdatafuncionarios_pcd[".googleLikeFields"][] = "pcd";
$tdatafuncionarios_pcd[".googleLikeFields"][] = "per_pcd";



$tdatafuncionarios_pcd[".tableType"] = "list";

$tdatafuncionarios_pcd[".printerPageOrientation"] = 0;
$tdatafuncionarios_pcd[".nPrinterPageScale"] = 100;

$tdatafuncionarios_pcd[".nPrinterSplitRecords"] = 40;

$tdatafuncionarios_pcd[".geocodingEnabled"] = false;










$tdatafuncionarios_pcd[".pageSize"] = 20;

$tdatafuncionarios_pcd[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatafuncionarios_pcd[".strOrderBy"] = $tstrOrderBy;

$tdatafuncionarios_pcd[".orderindexes"] = array();


$tdatafuncionarios_pcd[".sqlHead"] = "SELECT COUNT(*) AS cantidad,      CASE          WHEN per_pcd IS NULL THEN 'INDEFINIDO'          WHEN per_pcd = 0 THEN 'NO'          ELSE 'SI'      END AS pcd,      per_pcd";
$tdatafuncionarios_pcd[".sqlFrom"] = "FROM \"public\".personales";
$tdatafuncionarios_pcd[".sqlWhereExpr"] = "per_estado = 1";
$tdatafuncionarios_pcd[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatafuncionarios_pcd[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatafuncionarios_pcd[".arrGroupsPerPage"] = $arrGPP;

$tdatafuncionarios_pcd[".highlightSearchResults"] = true;

$tableKeysfuncionarios_pcd = array();
$tdatafuncionarios_pcd[".Keys"] = $tableKeysfuncionarios_pcd;


$tdatafuncionarios_pcd[".hideMobileList"] = array();




//	cantidad
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "cantidad";
	$fdata["GoodName"] = "cantidad";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_pcd","cantidad");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "cantidad";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "COUNT(*)";

	
	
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


	$tdatafuncionarios_pcd["cantidad"] = $fdata;
		$tdatafuncionarios_pcd[".searchableFields"][] = "cantidad";
//	pcd
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "pcd";
	$fdata["GoodName"] = "pcd";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_pcd","pcd");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "pcd";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "CASE          WHEN per_pcd IS NULL THEN 'INDEFINIDO'          WHEN per_pcd = 0 THEN 'NO'          ELSE 'SI'      END";

	
	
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


	$tdatafuncionarios_pcd["pcd"] = $fdata;
		$tdatafuncionarios_pcd[".searchableFields"][] = "pcd";
//	per_pcd
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "per_pcd";
	$fdata["GoodName"] = "per_pcd";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios_pcd","per_pcd");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "per_pcd";

		$fdata["sourceSingle"] = "per_pcd";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_pcd";

	
	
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


	$tdatafuncionarios_pcd["per_pcd"] = $fdata;
		$tdatafuncionarios_pcd[".searchableFields"][] = "per_pcd";


$tables_data["funcionarios_pcd"]=&$tdatafuncionarios_pcd;
$field_labels["funcionarios_pcd"] = &$fieldLabelsfuncionarios_pcd;
$fieldToolTips["funcionarios_pcd"] = &$fieldToolTipsfuncionarios_pcd;
$placeHolders["funcionarios_pcd"] = &$placeHoldersfuncionarios_pcd;
$page_titles["funcionarios_pcd"] = &$pageTitlesfuncionarios_pcd;


changeTextControlsToDate( "funcionarios_pcd" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["funcionarios_pcd"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["funcionarios_pcd"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_funcionarios_pcd()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "COUNT(*) AS cantidad,      CASE          WHEN per_pcd IS NULL THEN 'INDEFINIDO'          WHEN per_pcd = 0 THEN 'NO'          ELSE 'SI'      END AS pcd,      per_pcd";
$proto0["m_strFrom"] = "FROM \"public\".personales";
$proto0["m_strWhere"] = "per_estado = 1";
$proto0["m_strOrderBy"] = "";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "per_estado = 1";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios_pcd"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "= 1";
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
			$proto7=array();
$proto7["m_functiontype"] = "SQLF_COUNT";
$proto7["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "*"
));

$proto7["m_arguments"][]=$obj;
$proto7["m_strFunctionName"] = "COUNT";
$obj = new SQLFunctionCall($proto7);

$proto6["m_sql"] = "COUNT(*)";
$proto6["m_srcTableName"] = "funcionarios_pcd";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "cantidad";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto9=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "CASE          WHEN per_pcd IS NULL THEN 'INDEFINIDO'          WHEN per_pcd = 0 THEN 'NO'          ELSE 'SI'      END"
));

$proto9["m_sql"] = "CASE          WHEN per_pcd IS NULL THEN 'INDEFINIDO'          WHEN per_pcd = 0 THEN 'NO'          ELSE 'SI'      END";
$proto9["m_srcTableName"] = "funcionarios_pcd";
$proto9["m_expr"]=$obj;
$proto9["m_alias"] = "pcd";
$obj = new SQLFieldListItem($proto9);

$proto0["m_fieldlist"][]=$obj;
						$proto11=array();
			$obj = new SQLField(array(
	"m_strName" => "per_pcd",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios_pcd"
));

$proto11["m_sql"] = "per_pcd";
$proto11["m_srcTableName"] = "funcionarios_pcd";
$proto11["m_expr"]=$obj;
$proto11["m_alias"] = "";
$obj = new SQLFieldListItem($proto11);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto13=array();
$proto13["m_link"] = "SQLL_MAIN";
			$proto14=array();
$proto14["m_strName"] = "public.personales";
$proto14["m_srcTableName"] = "funcionarios_pcd";
$proto14["m_columns"] = array();
$proto14["m_columns"][] = "per_cod";
$proto14["m_columns"][] = "categoria_cat_codigo";
$proto14["m_columns"][] = "departamentos_dep_cod";
$proto14["m_columns"][] = "dependencias_dep_cod";
$proto14["m_columns"][] = "paises_pai_cod";
$proto14["m_columns"][] = "ciudades_ciu_cod";
$proto14["m_columns"][] = "profesiones_pro_cod";
$proto14["m_columns"][] = "per_profesional";
$proto14["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto14["m_columns"][] = "per_institucion_origen";
$proto14["m_columns"][] = "cargos_car_cod";
$proto14["m_columns"][] = "per_nombre";
$proto14["m_columns"][] = "per_apellido";
$proto14["m_columns"][] = "per_ci";
$proto14["m_columns"][] = "per_sexo";
$proto14["m_columns"][] = "per_nacimiento";
$proto14["m_columns"][] = "per_est_civil";
$proto14["m_columns"][] = "per_gruposangre";
$proto14["m_columns"][] = "per_pcd";
$proto14["m_columns"][] = "per_domicilio";
$proto14["m_columns"][] = "per_barrio";
$proto14["m_columns"][] = "per_teleparticular";
$proto14["m_columns"][] = "per_telecelular";
$proto14["m_columns"][] = "per_email_part";
$proto14["m_columns"][] = "per_email_instit";
$proto14["m_columns"][] = "per_ruc";
$proto14["m_columns"][] = "per_contacto_eme";
$proto14["m_columns"][] = "per_tele_emer";
$proto14["m_columns"][] = "per_ingreso";
$proto14["m_columns"][] = "per_nombramiento";
$proto14["m_columns"][] = "per_estado";
$proto14["m_columns"][] = "per_usuario";
$proto14["m_columns"][] = "per_sede";
$obj = new SQLTable($proto14);

$proto13["m_table"] = $obj;
$proto13["m_sql"] = "\"public\".personales";
$proto13["m_alias"] = "";
$proto13["m_srcTableName"] = "funcionarios_pcd";
$proto15=array();
$proto15["m_sql"] = "";
$proto15["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto15["m_column"]=$obj;
$proto15["m_contained"] = array();
$proto15["m_strCase"] = "";
$proto15["m_havingmode"] = false;
$proto15["m_inBrackets"] = false;
$proto15["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto15);

$proto13["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto13);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
												$proto17=array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "CASE          WHEN per_pcd IS NULL THEN 'INDEFINIDO'          WHEN per_pcd = 0 THEN 'NO'          ELSE 'SI'      END"
));

$proto17["m_column"]=$obj;
$obj = new SQLGroupByItem($proto17);

$proto0["m_groupby"][]=$obj;
												$proto19=array();
						$obj = new SQLField(array(
	"m_strName" => "per_pcd",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios_pcd"
));

$proto19["m_column"]=$obj;
$obj = new SQLGroupByItem($proto19);

$proto0["m_groupby"][]=$obj;
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="funcionarios_pcd";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_funcionarios_pcd = createSqlQuery_funcionarios_pcd();


	
		;

			

$tdatafuncionarios_pcd[".sqlquery"] = $queryData_funcionarios_pcd;



$tdatafuncionarios_pcd[".hasEvents"] = false;

?>