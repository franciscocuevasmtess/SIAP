<?php
$tdatafuncionarios_por_sexo = array();
$tdatafuncionarios_por_sexo[".searchableFields"] = array();
$tdatafuncionarios_por_sexo[".ShortName"] = "funcionarios_por_sexo";
$tdatafuncionarios_por_sexo[".OwnerID"] = "";
$tdatafuncionarios_por_sexo[".OriginalTable"] = "public.personales";


$tdatafuncionarios_por_sexo[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" );
$tdatafuncionarios_por_sexo[".originalPagesByType"] = $tdatafuncionarios_por_sexo[".pagesByType"];
$tdatafuncionarios_por_sexo[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" ) );
$tdatafuncionarios_por_sexo[".originalPages"] = $tdatafuncionarios_por_sexo[".pages"];
$tdatafuncionarios_por_sexo[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"search\":\"search\"}" );
$tdatafuncionarios_por_sexo[".originalDefaultPages"] = $tdatafuncionarios_por_sexo[".defaultPages"];

//	field labels
$fieldLabelsfuncionarios_por_sexo = array();
$fieldToolTipsfuncionarios_por_sexo = array();
$pageTitlesfuncionarios_por_sexo = array();
$placeHoldersfuncionarios_por_sexo = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsfuncionarios_por_sexo["Spanish"] = array();
	$fieldToolTipsfuncionarios_por_sexo["Spanish"] = array();
	$placeHoldersfuncionarios_por_sexo["Spanish"] = array();
	$pageTitlesfuncionarios_por_sexo["Spanish"] = array();
	$fieldLabelsfuncionarios_por_sexo["Spanish"]["cantidad"] = "Cantidad";
	$fieldToolTipsfuncionarios_por_sexo["Spanish"]["cantidad"] = "";
	$placeHoldersfuncionarios_por_sexo["Spanish"]["cantidad"] = "";
	$fieldLabelsfuncionarios_por_sexo["Spanish"]["sexo"] = "Sexo";
	$fieldToolTipsfuncionarios_por_sexo["Spanish"]["sexo"] = "";
	$placeHoldersfuncionarios_por_sexo["Spanish"]["sexo"] = "";
	if (count($fieldToolTipsfuncionarios_por_sexo["Spanish"]))
		$tdatafuncionarios_por_sexo[".isUseToolTips"] = true;
}


	$tdatafuncionarios_por_sexo[".NCSearch"] = true;



$tdatafuncionarios_por_sexo[".shortTableName"] = "funcionarios_por_sexo";
$tdatafuncionarios_por_sexo[".nSecOptions"] = 0;

$tdatafuncionarios_por_sexo[".mainTableOwnerID"] = "";
$tdatafuncionarios_por_sexo[".entityType"] = 1;
$tdatafuncionarios_por_sexo[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatafuncionarios_por_sexo[".strOriginalTableName"] = "public.personales";

	



$tdatafuncionarios_por_sexo[".showAddInPopup"] = false;

$tdatafuncionarios_por_sexo[".showEditInPopup"] = false;

$tdatafuncionarios_por_sexo[".showViewInPopup"] = false;

$tdatafuncionarios_por_sexo[".listAjax"] = false;
//	temporary
//$tdatafuncionarios_por_sexo[".listAjax"] = false;

	$tdatafuncionarios_por_sexo[".audit"] = true;

	$tdatafuncionarios_por_sexo[".locking"] = false;


$pages = $tdatafuncionarios_por_sexo[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatafuncionarios_por_sexo[".edit"] = true;
	$tdatafuncionarios_por_sexo[".afterEditAction"] = 1;
	$tdatafuncionarios_por_sexo[".closePopupAfterEdit"] = 1;
	$tdatafuncionarios_por_sexo[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatafuncionarios_por_sexo[".add"] = true;
$tdatafuncionarios_por_sexo[".afterAddAction"] = 1;
$tdatafuncionarios_por_sexo[".closePopupAfterAdd"] = 1;
$tdatafuncionarios_por_sexo[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatafuncionarios_por_sexo[".list"] = true;
}



$tdatafuncionarios_por_sexo[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatafuncionarios_por_sexo[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatafuncionarios_por_sexo[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatafuncionarios_por_sexo[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatafuncionarios_por_sexo[".printFriendly"] = true;
}



$tdatafuncionarios_por_sexo[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatafuncionarios_por_sexo[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatafuncionarios_por_sexo[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatafuncionarios_por_sexo[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatafuncionarios_por_sexo[".ajaxCodeSnippetAdded"] = false;

$tdatafuncionarios_por_sexo[".buttonsAdded"] = false;

$tdatafuncionarios_por_sexo[".addPageEvents"] = false;

// use timepicker for search panel
$tdatafuncionarios_por_sexo[".isUseTimeForSearch"] = false;


$tdatafuncionarios_por_sexo[".badgeColor"] = "008B8B";


$tdatafuncionarios_por_sexo[".allSearchFields"] = array();
$tdatafuncionarios_por_sexo[".filterFields"] = array();
$tdatafuncionarios_por_sexo[".requiredSearchFields"] = array();

$tdatafuncionarios_por_sexo[".googleLikeFields"] = array();
$tdatafuncionarios_por_sexo[".googleLikeFields"][] = "cantidad";
$tdatafuncionarios_por_sexo[".googleLikeFields"][] = "sexo";



$tdatafuncionarios_por_sexo[".tableType"] = "list";

$tdatafuncionarios_por_sexo[".printerPageOrientation"] = 0;
$tdatafuncionarios_por_sexo[".nPrinterPageScale"] = 100;

$tdatafuncionarios_por_sexo[".nPrinterSplitRecords"] = 40;

$tdatafuncionarios_por_sexo[".geocodingEnabled"] = false;










$tdatafuncionarios_por_sexo[".pageSize"] = 20;

$tdatafuncionarios_por_sexo[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatafuncionarios_por_sexo[".strOrderBy"] = $tstrOrderBy;

$tdatafuncionarios_por_sexo[".orderindexes"] = array();


$tdatafuncionarios_por_sexo[".sqlHead"] = "SELECT COUNT(*) AS cantidad,      COALESCE(sex_descripcion, 'INDEFINIDO') AS sexo";
$tdatafuncionarios_por_sexo[".sqlFrom"] = "FROM      \"public\".personales  LEFT JOIN      \"public\".sexos ON CAST(personales.per_sexo AS INTEGER) = sexos.sex_cod";
$tdatafuncionarios_por_sexo[".sqlWhereExpr"] = "per_estado = 1";
$tdatafuncionarios_por_sexo[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatafuncionarios_por_sexo[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatafuncionarios_por_sexo[".arrGroupsPerPage"] = $arrGPP;

$tdatafuncionarios_por_sexo[".highlightSearchResults"] = true;

$tableKeysfuncionarios_por_sexo = array();
$tdatafuncionarios_por_sexo[".Keys"] = $tableKeysfuncionarios_por_sexo;


$tdatafuncionarios_por_sexo[".hideMobileList"] = array();




//	cantidad
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "cantidad";
	$fdata["GoodName"] = "cantidad";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_por_sexo","cantidad");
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


	$tdatafuncionarios_por_sexo["cantidad"] = $fdata;
		$tdatafuncionarios_por_sexo[".searchableFields"][] = "cantidad";
//	sexo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "sexo";
	$fdata["GoodName"] = "sexo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_por_sexo","sexo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "sexo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "COALESCE(sex_descripcion, 'INDEFINIDO')";

	
	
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


	$tdatafuncionarios_por_sexo["sexo"] = $fdata;
		$tdatafuncionarios_por_sexo[".searchableFields"][] = "sexo";


$tables_data["funcionarios_por_sexo"]=&$tdatafuncionarios_por_sexo;
$field_labels["funcionarios_por_sexo"] = &$fieldLabelsfuncionarios_por_sexo;
$fieldToolTips["funcionarios_por_sexo"] = &$fieldToolTipsfuncionarios_por_sexo;
$placeHolders["funcionarios_por_sexo"] = &$placeHoldersfuncionarios_por_sexo;
$page_titles["funcionarios_por_sexo"] = &$pageTitlesfuncionarios_por_sexo;


changeTextControlsToDate( "funcionarios_por_sexo" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["funcionarios_por_sexo"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["funcionarios_por_sexo"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_funcionarios_por_sexo()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "COUNT(*) AS cantidad,      COALESCE(sex_descripcion, 'INDEFINIDO') AS sexo";
$proto0["m_strFrom"] = "FROM      \"public\".personales  LEFT JOIN      \"public\".sexos ON CAST(personales.per_sexo AS INTEGER) = sexos.sex_cod";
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
	"m_srcTableName" => "funcionarios_por_sexo"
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
$proto6["m_srcTableName"] = "funcionarios_por_sexo";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "cantidad";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto9=array();
			$proto10=array();
$proto10["m_functiontype"] = "SQLF_CUSTOM";
$proto10["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "sex_descripcion"
));

$proto10["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "'INDEFINIDO'"
));

$proto10["m_arguments"][]=$obj;
$proto10["m_strFunctionName"] = "COALESCE";
$obj = new SQLFunctionCall($proto10);

$proto9["m_sql"] = "COALESCE(sex_descripcion, 'INDEFINIDO')";
$proto9["m_srcTableName"] = "funcionarios_por_sexo";
$proto9["m_expr"]=$obj;
$proto9["m_alias"] = "sexo";
$obj = new SQLFieldListItem($proto9);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto13=array();
$proto13["m_link"] = "SQLL_MAIN";
			$proto14=array();
$proto14["m_strName"] = "public.personales";
$proto14["m_srcTableName"] = "funcionarios_por_sexo";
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
$proto13["m_srcTableName"] = "funcionarios_por_sexo";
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
												$proto17=array();
$proto17["m_link"] = "SQLL_LEFTJOIN";
			$proto18=array();
$proto18["m_strName"] = "public.sexos";
$proto18["m_srcTableName"] = "funcionarios_por_sexo";
$proto18["m_columns"] = array();
$proto18["m_columns"][] = "sex_cod";
$proto18["m_columns"][] = "sex_valor";
$proto18["m_columns"][] = "sex_descripcion";
$obj = new SQLTable($proto18);

$proto17["m_table"] = $obj;
$proto17["m_sql"] = "LEFT JOIN      \"public\".sexos ON CAST(personales.per_sexo AS INTEGER) = sexos.sex_cod";
$proto17["m_alias"] = "";
$proto17["m_srcTableName"] = "funcionarios_por_sexo";
$proto19=array();
$proto19["m_sql"] = "CAST(personales.per_sexo AS INTEGER) = sexos.sex_cod";
$proto19["m_uniontype"] = "SQLL_UNKNOWN";
						$proto20=array();
$proto20["m_functiontype"] = "SQLF_CUSTOM";
$proto20["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "personales.per_sexo AS INTEGER"
));

$proto20["m_arguments"][]=$obj;
$proto20["m_strFunctionName"] = "CAST";
$obj = new SQLFunctionCall($proto20);

$proto19["m_column"]=$obj;
$proto19["m_contained"] = array();
$proto19["m_strCase"] = "= sexos.sex_cod";
$proto19["m_havingmode"] = false;
$proto19["m_inBrackets"] = false;
$proto19["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto19);

$proto17["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto17);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
												$proto22=array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "sex_descripcion"
));

$proto22["m_column"]=$obj;
$obj = new SQLGroupByItem($proto22);

$proto0["m_groupby"][]=$obj;
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="funcionarios_por_sexo";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_funcionarios_por_sexo = createSqlQuery_funcionarios_por_sexo();


	
		;

		

$tdatafuncionarios_por_sexo[".sqlquery"] = $queryData_funcionarios_por_sexo;



$tdatafuncionarios_por_sexo[".hasEvents"] = false;

?>