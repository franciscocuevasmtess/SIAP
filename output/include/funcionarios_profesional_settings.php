<?php
$tdatafuncionarios_profesional = array();
$tdatafuncionarios_profesional[".searchableFields"] = array();
$tdatafuncionarios_profesional[".ShortName"] = "funcionarios_profesional";
$tdatafuncionarios_profesional[".OwnerID"] = "";
$tdatafuncionarios_profesional[".OriginalTable"] = "public.personales";


$tdatafuncionarios_profesional[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"]}" );
$tdatafuncionarios_profesional[".originalPagesByType"] = $tdatafuncionarios_profesional[".pagesByType"];
$tdatafuncionarios_profesional[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"]}" ) );
$tdatafuncionarios_profesional[".originalPages"] = $tdatafuncionarios_profesional[".pages"];
$tdatafuncionarios_profesional[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\"}" );
$tdatafuncionarios_profesional[".originalDefaultPages"] = $tdatafuncionarios_profesional[".defaultPages"];

//	field labels
$fieldLabelsfuncionarios_profesional = array();
$fieldToolTipsfuncionarios_profesional = array();
$pageTitlesfuncionarios_profesional = array();
$placeHoldersfuncionarios_profesional = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsfuncionarios_profesional["Spanish"] = array();
	$fieldToolTipsfuncionarios_profesional["Spanish"] = array();
	$placeHoldersfuncionarios_profesional["Spanish"] = array();
	$pageTitlesfuncionarios_profesional["Spanish"] = array();
	$fieldLabelsfuncionarios_profesional["Spanish"]["cantidad"] = "Cantidad";
	$fieldToolTipsfuncionarios_profesional["Spanish"]["cantidad"] = "";
	$placeHoldersfuncionarios_profesional["Spanish"]["cantidad"] = "";
	$fieldLabelsfuncionarios_profesional["Spanish"]["profesional"] = "Profesional";
	$fieldToolTipsfuncionarios_profesional["Spanish"]["profesional"] = "";
	$placeHoldersfuncionarios_profesional["Spanish"]["profesional"] = "";
	$fieldLabelsfuncionarios_profesional["Spanish"]["sexo"] = "Sexo";
	$fieldToolTipsfuncionarios_profesional["Spanish"]["sexo"] = "";
	$placeHoldersfuncionarios_profesional["Spanish"]["sexo"] = "";
	if (count($fieldToolTipsfuncionarios_profesional["Spanish"]))
		$tdatafuncionarios_profesional[".isUseToolTips"] = true;
}


	$tdatafuncionarios_profesional[".NCSearch"] = true;



$tdatafuncionarios_profesional[".shortTableName"] = "funcionarios_profesional";
$tdatafuncionarios_profesional[".nSecOptions"] = 0;

$tdatafuncionarios_profesional[".mainTableOwnerID"] = "";
$tdatafuncionarios_profesional[".entityType"] = 1;
$tdatafuncionarios_profesional[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatafuncionarios_profesional[".strOriginalTableName"] = "public.personales";

	



$tdatafuncionarios_profesional[".showAddInPopup"] = false;

$tdatafuncionarios_profesional[".showEditInPopup"] = false;

$tdatafuncionarios_profesional[".showViewInPopup"] = false;

$tdatafuncionarios_profesional[".listAjax"] = false;
//	temporary
//$tdatafuncionarios_profesional[".listAjax"] = false;

	$tdatafuncionarios_profesional[".audit"] = true;

	$tdatafuncionarios_profesional[".locking"] = false;


$pages = $tdatafuncionarios_profesional[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatafuncionarios_profesional[".edit"] = true;
	$tdatafuncionarios_profesional[".afterEditAction"] = 1;
	$tdatafuncionarios_profesional[".closePopupAfterEdit"] = 1;
	$tdatafuncionarios_profesional[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatafuncionarios_profesional[".add"] = true;
$tdatafuncionarios_profesional[".afterAddAction"] = 1;
$tdatafuncionarios_profesional[".closePopupAfterAdd"] = 1;
$tdatafuncionarios_profesional[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatafuncionarios_profesional[".list"] = true;
}



$tdatafuncionarios_profesional[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatafuncionarios_profesional[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatafuncionarios_profesional[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatafuncionarios_profesional[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatafuncionarios_profesional[".printFriendly"] = true;
}



$tdatafuncionarios_profesional[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatafuncionarios_profesional[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatafuncionarios_profesional[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatafuncionarios_profesional[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatafuncionarios_profesional[".ajaxCodeSnippetAdded"] = false;

$tdatafuncionarios_profesional[".buttonsAdded"] = false;

$tdatafuncionarios_profesional[".addPageEvents"] = false;

// use timepicker for search panel
$tdatafuncionarios_profesional[".isUseTimeForSearch"] = false;


$tdatafuncionarios_profesional[".badgeColor"] = "1E90FF";


$tdatafuncionarios_profesional[".allSearchFields"] = array();
$tdatafuncionarios_profesional[".filterFields"] = array();
$tdatafuncionarios_profesional[".requiredSearchFields"] = array();

$tdatafuncionarios_profesional[".googleLikeFields"] = array();
$tdatafuncionarios_profesional[".googleLikeFields"][] = "cantidad";
$tdatafuncionarios_profesional[".googleLikeFields"][] = "profesional";
$tdatafuncionarios_profesional[".googleLikeFields"][] = "sexo";



$tdatafuncionarios_profesional[".tableType"] = "list";

$tdatafuncionarios_profesional[".printerPageOrientation"] = 0;
$tdatafuncionarios_profesional[".nPrinterPageScale"] = 100;

$tdatafuncionarios_profesional[".nPrinterSplitRecords"] = 40;

$tdatafuncionarios_profesional[".geocodingEnabled"] = false;










$tdatafuncionarios_profesional[".pageSize"] = 20;

$tdatafuncionarios_profesional[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatafuncionarios_profesional[".strOrderBy"] = $tstrOrderBy;

$tdatafuncionarios_profesional[".orderindexes"] = array();


$tdatafuncionarios_profesional[".sqlHead"] = "SELECT COUNT(*) AS cantidad,      CASE          WHEN personales.per_profesional = 0 THEN 'NO'          WHEN personales.per_profesional = 1 THEN 'SI'          ELSE 'INDEFINIDO'      END AS profesional,      COALESCE(sexos.sex_descripcion, 'INDEFINIDO') AS sexo";
$tdatafuncionarios_profesional[".sqlFrom"] = "FROM      \"public\".personales  LEFT JOIN      \"public\".sexos ON CAST(personales.per_sexo AS INTEGER) = sexos.sex_cod";
$tdatafuncionarios_profesional[".sqlWhereExpr"] = "per_estado = 1";
$tdatafuncionarios_profesional[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatafuncionarios_profesional[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatafuncionarios_profesional[".arrGroupsPerPage"] = $arrGPP;

$tdatafuncionarios_profesional[".highlightSearchResults"] = true;

$tableKeysfuncionarios_profesional = array();
$tdatafuncionarios_profesional[".Keys"] = $tableKeysfuncionarios_profesional;


$tdatafuncionarios_profesional[".hideMobileList"] = array();




//	cantidad
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "cantidad";
	$fdata["GoodName"] = "cantidad";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_profesional","cantidad");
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


	$tdatafuncionarios_profesional["cantidad"] = $fdata;
		$tdatafuncionarios_profesional[".searchableFields"][] = "cantidad";
//	profesional
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "profesional";
	$fdata["GoodName"] = "profesional";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_profesional","profesional");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "profesional";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "CASE          WHEN personales.per_profesional = 0 THEN 'NO'          WHEN personales.per_profesional = 1 THEN 'SI'          ELSE 'INDEFINIDO'      END";

	
	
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


	$tdatafuncionarios_profesional["profesional"] = $fdata;
		$tdatafuncionarios_profesional[".searchableFields"][] = "profesional";
//	sexo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "sexo";
	$fdata["GoodName"] = "sexo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_profesional","sexo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "sexo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "COALESCE(sexos.sex_descripcion, 'INDEFINIDO')";

	
	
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


	$tdatafuncionarios_profesional["sexo"] = $fdata;
		$tdatafuncionarios_profesional[".searchableFields"][] = "sexo";


$tables_data["funcionarios_profesional"]=&$tdatafuncionarios_profesional;
$field_labels["funcionarios_profesional"] = &$fieldLabelsfuncionarios_profesional;
$fieldToolTips["funcionarios_profesional"] = &$fieldToolTipsfuncionarios_profesional;
$placeHolders["funcionarios_profesional"] = &$placeHoldersfuncionarios_profesional;
$page_titles["funcionarios_profesional"] = &$pageTitlesfuncionarios_profesional;


changeTextControlsToDate( "funcionarios_profesional" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["funcionarios_profesional"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["funcionarios_profesional"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_funcionarios_profesional()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "COUNT(*) AS cantidad,      CASE          WHEN personales.per_profesional = 0 THEN 'NO'          WHEN personales.per_profesional = 1 THEN 'SI'          ELSE 'INDEFINIDO'      END AS profesional,      COALESCE(sexos.sex_descripcion, 'INDEFINIDO') AS sexo";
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
	"m_srcTableName" => "funcionarios_profesional"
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
$proto6["m_srcTableName"] = "funcionarios_profesional";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "cantidad";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto9=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "CASE          WHEN personales.per_profesional = 0 THEN 'NO'          WHEN personales.per_profesional = 1 THEN 'SI'          ELSE 'INDEFINIDO'      END"
));

$proto9["m_sql"] = "CASE          WHEN personales.per_profesional = 0 THEN 'NO'          WHEN personales.per_profesional = 1 THEN 'SI'          ELSE 'INDEFINIDO'      END";
$proto9["m_srcTableName"] = "funcionarios_profesional";
$proto9["m_expr"]=$obj;
$proto9["m_alias"] = "profesional";
$obj = new SQLFieldListItem($proto9);

$proto0["m_fieldlist"][]=$obj;
						$proto11=array();
			$proto12=array();
$proto12["m_functiontype"] = "SQLF_CUSTOM";
$proto12["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "sexos.sex_descripcion"
));

$proto12["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "'INDEFINIDO'"
));

$proto12["m_arguments"][]=$obj;
$proto12["m_strFunctionName"] = "COALESCE";
$obj = new SQLFunctionCall($proto12);

$proto11["m_sql"] = "COALESCE(sexos.sex_descripcion, 'INDEFINIDO')";
$proto11["m_srcTableName"] = "funcionarios_profesional";
$proto11["m_expr"]=$obj;
$proto11["m_alias"] = "sexo";
$obj = new SQLFieldListItem($proto11);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto15=array();
$proto15["m_link"] = "SQLL_MAIN";
			$proto16=array();
$proto16["m_strName"] = "public.personales";
$proto16["m_srcTableName"] = "funcionarios_profesional";
$proto16["m_columns"] = array();
$proto16["m_columns"][] = "per_cod";
$proto16["m_columns"][] = "categoria_cat_codigo";
$proto16["m_columns"][] = "departamentos_dep_cod";
$proto16["m_columns"][] = "dependencias_dep_cod";
$proto16["m_columns"][] = "paises_pai_cod";
$proto16["m_columns"][] = "ciudades_ciu_cod";
$proto16["m_columns"][] = "profesiones_pro_cod";
$proto16["m_columns"][] = "per_profesional";
$proto16["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto16["m_columns"][] = "per_institucion_origen";
$proto16["m_columns"][] = "cargos_car_cod";
$proto16["m_columns"][] = "per_nombre";
$proto16["m_columns"][] = "per_apellido";
$proto16["m_columns"][] = "per_ci";
$proto16["m_columns"][] = "per_sexo";
$proto16["m_columns"][] = "per_nacimiento";
$proto16["m_columns"][] = "per_est_civil";
$proto16["m_columns"][] = "per_gruposangre";
$proto16["m_columns"][] = "per_pcd";
$proto16["m_columns"][] = "per_domicilio";
$proto16["m_columns"][] = "per_barrio";
$proto16["m_columns"][] = "per_teleparticular";
$proto16["m_columns"][] = "per_telecelular";
$proto16["m_columns"][] = "per_email_part";
$proto16["m_columns"][] = "per_email_instit";
$proto16["m_columns"][] = "per_ruc";
$proto16["m_columns"][] = "per_contacto_eme";
$proto16["m_columns"][] = "per_tele_emer";
$proto16["m_columns"][] = "per_ingreso";
$proto16["m_columns"][] = "per_nombramiento";
$proto16["m_columns"][] = "per_estado";
$proto16["m_columns"][] = "per_usuario";
$proto16["m_columns"][] = "per_sede";
$obj = new SQLTable($proto16);

$proto15["m_table"] = $obj;
$proto15["m_sql"] = "\"public\".personales";
$proto15["m_alias"] = "";
$proto15["m_srcTableName"] = "funcionarios_profesional";
$proto17=array();
$proto17["m_sql"] = "";
$proto17["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto17["m_column"]=$obj;
$proto17["m_contained"] = array();
$proto17["m_strCase"] = "";
$proto17["m_havingmode"] = false;
$proto17["m_inBrackets"] = false;
$proto17["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto17);

$proto15["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto15);

$proto0["m_fromlist"][]=$obj;
												$proto19=array();
$proto19["m_link"] = "SQLL_LEFTJOIN";
			$proto20=array();
$proto20["m_strName"] = "public.sexos";
$proto20["m_srcTableName"] = "funcionarios_profesional";
$proto20["m_columns"] = array();
$proto20["m_columns"][] = "sex_cod";
$proto20["m_columns"][] = "sex_valor";
$proto20["m_columns"][] = "sex_descripcion";
$obj = new SQLTable($proto20);

$proto19["m_table"] = $obj;
$proto19["m_sql"] = "LEFT JOIN      \"public\".sexos ON CAST(personales.per_sexo AS INTEGER) = sexos.sex_cod";
$proto19["m_alias"] = "";
$proto19["m_srcTableName"] = "funcionarios_profesional";
$proto21=array();
$proto21["m_sql"] = "CAST(personales.per_sexo AS INTEGER) = sexos.sex_cod";
$proto21["m_uniontype"] = "SQLL_UNKNOWN";
						$proto22=array();
$proto22["m_functiontype"] = "SQLF_CUSTOM";
$proto22["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "personales.per_sexo AS INTEGER"
));

$proto22["m_arguments"][]=$obj;
$proto22["m_strFunctionName"] = "CAST";
$obj = new SQLFunctionCall($proto22);

$proto21["m_column"]=$obj;
$proto21["m_contained"] = array();
$proto21["m_strCase"] = "= sexos.sex_cod";
$proto21["m_havingmode"] = false;
$proto21["m_inBrackets"] = false;
$proto21["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto21);

$proto19["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto19);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
												$proto24=array();
						$proto25=array();
$proto25["m_functiontype"] = "SQLF_CUSTOM";
$proto25["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "sexos.sex_descripcion"
));

$proto25["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "'INDEFINIDO'"
));

$proto25["m_arguments"][]=$obj;
$proto25["m_strFunctionName"] = "COALESCE";
$obj = new SQLFunctionCall($proto25);

$proto24["m_column"]=$obj;
$obj = new SQLGroupByItem($proto24);

$proto0["m_groupby"][]=$obj;
												$proto28=array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "CASE          WHEN personales.per_profesional = 0 THEN 'NO'          WHEN personales.per_profesional = 1 THEN 'SI'          ELSE 'INDEFINIDO'      END"
));

$proto28["m_column"]=$obj;
$obj = new SQLGroupByItem($proto28);

$proto0["m_groupby"][]=$obj;
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="funcionarios_profesional";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_funcionarios_profesional = createSqlQuery_funcionarios_profesional();


	
		;

			

$tdatafuncionarios_profesional[".sqlquery"] = $queryData_funcionarios_profesional;



$tdatafuncionarios_profesional[".hasEvents"] = false;

?>