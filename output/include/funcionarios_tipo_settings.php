<?php
$tdatafuncionarios_tipo = array();
$tdatafuncionarios_tipo[".searchableFields"] = array();
$tdatafuncionarios_tipo[".ShortName"] = "funcionarios_tipo";
$tdatafuncionarios_tipo[".OwnerID"] = "";
$tdatafuncionarios_tipo[".OriginalTable"] = "public.personales";


$tdatafuncionarios_tipo[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" );
$tdatafuncionarios_tipo[".originalPagesByType"] = $tdatafuncionarios_tipo[".pagesByType"];
$tdatafuncionarios_tipo[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"]}" ) );
$tdatafuncionarios_tipo[".originalPages"] = $tdatafuncionarios_tipo[".pages"];
$tdatafuncionarios_tipo[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"search\":\"search\"}" );
$tdatafuncionarios_tipo[".originalDefaultPages"] = $tdatafuncionarios_tipo[".defaultPages"];

//	field labels
$fieldLabelsfuncionarios_tipo = array();
$fieldToolTipsfuncionarios_tipo = array();
$pageTitlesfuncionarios_tipo = array();
$placeHoldersfuncionarios_tipo = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsfuncionarios_tipo["Spanish"] = array();
	$fieldToolTipsfuncionarios_tipo["Spanish"] = array();
	$placeHoldersfuncionarios_tipo["Spanish"] = array();
	$pageTitlesfuncionarios_tipo["Spanish"] = array();
	$fieldLabelsfuncionarios_tipo["Spanish"]["cantidad"] = "Cantidad";
	$fieldToolTipsfuncionarios_tipo["Spanish"]["cantidad"] = "";
	$placeHoldersfuncionarios_tipo["Spanish"]["cantidad"] = "";
	$fieldLabelsfuncionarios_tipo["Spanish"]["tipo_funcionario"] = "Tipo Funcionario";
	$fieldToolTipsfuncionarios_tipo["Spanish"]["tipo_funcionario"] = "";
	$placeHoldersfuncionarios_tipo["Spanish"]["tipo_funcionario"] = "";
	$fieldLabelsfuncionarios_tipo["Spanish"]["sexo_descripcion"] = "Sexo Descripcion";
	$fieldToolTipsfuncionarios_tipo["Spanish"]["sexo_descripcion"] = "";
	$placeHoldersfuncionarios_tipo["Spanish"]["sexo_descripcion"] = "";
	if (count($fieldToolTipsfuncionarios_tipo["Spanish"]))
		$tdatafuncionarios_tipo[".isUseToolTips"] = true;
}


	$tdatafuncionarios_tipo[".NCSearch"] = true;



$tdatafuncionarios_tipo[".shortTableName"] = "funcionarios_tipo";
$tdatafuncionarios_tipo[".nSecOptions"] = 0;

$tdatafuncionarios_tipo[".mainTableOwnerID"] = "";
$tdatafuncionarios_tipo[".entityType"] = 1;
$tdatafuncionarios_tipo[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatafuncionarios_tipo[".strOriginalTableName"] = "public.personales";

	



$tdatafuncionarios_tipo[".showAddInPopup"] = false;

$tdatafuncionarios_tipo[".showEditInPopup"] = false;

$tdatafuncionarios_tipo[".showViewInPopup"] = false;

$tdatafuncionarios_tipo[".listAjax"] = false;
//	temporary
//$tdatafuncionarios_tipo[".listAjax"] = false;

	$tdatafuncionarios_tipo[".audit"] = true;

	$tdatafuncionarios_tipo[".locking"] = false;


$pages = $tdatafuncionarios_tipo[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatafuncionarios_tipo[".edit"] = true;
	$tdatafuncionarios_tipo[".afterEditAction"] = 1;
	$tdatafuncionarios_tipo[".closePopupAfterEdit"] = 1;
	$tdatafuncionarios_tipo[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatafuncionarios_tipo[".add"] = true;
$tdatafuncionarios_tipo[".afterAddAction"] = 1;
$tdatafuncionarios_tipo[".closePopupAfterAdd"] = 1;
$tdatafuncionarios_tipo[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatafuncionarios_tipo[".list"] = true;
}



$tdatafuncionarios_tipo[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatafuncionarios_tipo[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatafuncionarios_tipo[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatafuncionarios_tipo[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatafuncionarios_tipo[".printFriendly"] = true;
}



$tdatafuncionarios_tipo[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatafuncionarios_tipo[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatafuncionarios_tipo[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatafuncionarios_tipo[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatafuncionarios_tipo[".ajaxCodeSnippetAdded"] = false;

$tdatafuncionarios_tipo[".buttonsAdded"] = false;

$tdatafuncionarios_tipo[".addPageEvents"] = false;

// use timepicker for search panel
$tdatafuncionarios_tipo[".isUseTimeForSearch"] = false;


$tdatafuncionarios_tipo[".badgeColor"] = "DC143C";


$tdatafuncionarios_tipo[".allSearchFields"] = array();
$tdatafuncionarios_tipo[".filterFields"] = array();
$tdatafuncionarios_tipo[".requiredSearchFields"] = array();

$tdatafuncionarios_tipo[".googleLikeFields"] = array();
$tdatafuncionarios_tipo[".googleLikeFields"][] = "cantidad";
$tdatafuncionarios_tipo[".googleLikeFields"][] = "tipo_funcionario";
$tdatafuncionarios_tipo[".googleLikeFields"][] = "sexo_descripcion";



$tdatafuncionarios_tipo[".tableType"] = "list";

$tdatafuncionarios_tipo[".printerPageOrientation"] = 0;
$tdatafuncionarios_tipo[".nPrinterPageScale"] = 100;

$tdatafuncionarios_tipo[".nPrinterSplitRecords"] = 40;

$tdatafuncionarios_tipo[".geocodingEnabled"] = false;










$tdatafuncionarios_tipo[".pageSize"] = 20;

$tdatafuncionarios_tipo[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatafuncionarios_tipo[".strOrderBy"] = $tstrOrderBy;

$tdatafuncionarios_tipo[".orderindexes"] = array();


$tdatafuncionarios_tipo[".sqlHead"] = "SELECT COUNT(*) AS cantidad,      COALESCE(tipo_funcionario.tfun_descri, 'INDEFINIDO') AS tipo_funcionario,      COALESCE(sexos.sex_descripcion, 'INDEFINIDO') AS sexo_descripcion";
$tdatafuncionarios_tipo[".sqlFrom"] = "FROM      \"public\".personales  LEFT JOIN      \"public\".tipo_funcionario ON personales.tipo_funcionario_tfun_cod = tipo_funcionario.tfun_cod  LEFT JOIN      \"public\".sexos ON personales.per_sexo = CAST(sexos.sex_cod AS VARCHAR)";
$tdatafuncionarios_tipo[".sqlWhereExpr"] = "per_estado = 1";
$tdatafuncionarios_tipo[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatafuncionarios_tipo[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatafuncionarios_tipo[".arrGroupsPerPage"] = $arrGPP;

$tdatafuncionarios_tipo[".highlightSearchResults"] = true;

$tableKeysfuncionarios_tipo = array();
$tdatafuncionarios_tipo[".Keys"] = $tableKeysfuncionarios_tipo;


$tdatafuncionarios_tipo[".hideMobileList"] = array();




//	cantidad
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "cantidad";
	$fdata["GoodName"] = "cantidad";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_tipo","cantidad");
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


	$tdatafuncionarios_tipo["cantidad"] = $fdata;
		$tdatafuncionarios_tipo[".searchableFields"][] = "cantidad";
//	tipo_funcionario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "tipo_funcionario";
	$fdata["GoodName"] = "tipo_funcionario";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_tipo","tipo_funcionario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tipo_funcionario";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "COALESCE(tipo_funcionario.tfun_descri, 'INDEFINIDO')";

	
	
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


	$tdatafuncionarios_tipo["tipo_funcionario"] = $fdata;
		$tdatafuncionarios_tipo[".searchableFields"][] = "tipo_funcionario";
//	sexo_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "sexo_descripcion";
	$fdata["GoodName"] = "sexo_descripcion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios_tipo","sexo_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "sexo_descripcion";

	
	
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


	$tdatafuncionarios_tipo["sexo_descripcion"] = $fdata;
		$tdatafuncionarios_tipo[".searchableFields"][] = "sexo_descripcion";


$tables_data["funcionarios_tipo"]=&$tdatafuncionarios_tipo;
$field_labels["funcionarios_tipo"] = &$fieldLabelsfuncionarios_tipo;
$fieldToolTips["funcionarios_tipo"] = &$fieldToolTipsfuncionarios_tipo;
$placeHolders["funcionarios_tipo"] = &$placeHoldersfuncionarios_tipo;
$page_titles["funcionarios_tipo"] = &$pageTitlesfuncionarios_tipo;


changeTextControlsToDate( "funcionarios_tipo" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["funcionarios_tipo"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["funcionarios_tipo"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_funcionarios_tipo()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "COUNT(*) AS cantidad,      COALESCE(tipo_funcionario.tfun_descri, 'INDEFINIDO') AS tipo_funcionario,      COALESCE(sexos.sex_descripcion, 'INDEFINIDO') AS sexo_descripcion";
$proto0["m_strFrom"] = "FROM      \"public\".personales  LEFT JOIN      \"public\".tipo_funcionario ON personales.tipo_funcionario_tfun_cod = tipo_funcionario.tfun_cod  LEFT JOIN      \"public\".sexos ON personales.per_sexo = CAST(sexos.sex_cod AS VARCHAR)";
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
	"m_srcTableName" => "funcionarios_tipo"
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
$proto6["m_srcTableName"] = "funcionarios_tipo";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "cantidad";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto9=array();
			$proto10=array();
$proto10["m_functiontype"] = "SQLF_CUSTOM";
$proto10["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "tipo_funcionario.tfun_descri"
));

$proto10["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "'INDEFINIDO'"
));

$proto10["m_arguments"][]=$obj;
$proto10["m_strFunctionName"] = "COALESCE";
$obj = new SQLFunctionCall($proto10);

$proto9["m_sql"] = "COALESCE(tipo_funcionario.tfun_descri, 'INDEFINIDO')";
$proto9["m_srcTableName"] = "funcionarios_tipo";
$proto9["m_expr"]=$obj;
$proto9["m_alias"] = "tipo_funcionario";
$obj = new SQLFieldListItem($proto9);

$proto0["m_fieldlist"][]=$obj;
						$proto13=array();
			$proto14=array();
$proto14["m_functiontype"] = "SQLF_CUSTOM";
$proto14["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "sexos.sex_descripcion"
));

$proto14["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "'INDEFINIDO'"
));

$proto14["m_arguments"][]=$obj;
$proto14["m_strFunctionName"] = "COALESCE";
$obj = new SQLFunctionCall($proto14);

$proto13["m_sql"] = "COALESCE(sexos.sex_descripcion, 'INDEFINIDO')";
$proto13["m_srcTableName"] = "funcionarios_tipo";
$proto13["m_expr"]=$obj;
$proto13["m_alias"] = "sexo_descripcion";
$obj = new SQLFieldListItem($proto13);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto17=array();
$proto17["m_link"] = "SQLL_MAIN";
			$proto18=array();
$proto18["m_strName"] = "public.personales";
$proto18["m_srcTableName"] = "funcionarios_tipo";
$proto18["m_columns"] = array();
$proto18["m_columns"][] = "per_cod";
$proto18["m_columns"][] = "categoria_cat_codigo";
$proto18["m_columns"][] = "departamentos_dep_cod";
$proto18["m_columns"][] = "dependencias_dep_cod";
$proto18["m_columns"][] = "paises_pai_cod";
$proto18["m_columns"][] = "ciudades_ciu_cod";
$proto18["m_columns"][] = "profesiones_pro_cod";
$proto18["m_columns"][] = "per_profesional";
$proto18["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto18["m_columns"][] = "per_institucion_origen";
$proto18["m_columns"][] = "cargos_car_cod";
$proto18["m_columns"][] = "per_nombre";
$proto18["m_columns"][] = "per_apellido";
$proto18["m_columns"][] = "per_ci";
$proto18["m_columns"][] = "per_sexo";
$proto18["m_columns"][] = "per_nacimiento";
$proto18["m_columns"][] = "per_est_civil";
$proto18["m_columns"][] = "per_gruposangre";
$proto18["m_columns"][] = "per_pcd";
$proto18["m_columns"][] = "per_domicilio";
$proto18["m_columns"][] = "per_barrio";
$proto18["m_columns"][] = "per_teleparticular";
$proto18["m_columns"][] = "per_telecelular";
$proto18["m_columns"][] = "per_email_part";
$proto18["m_columns"][] = "per_email_instit";
$proto18["m_columns"][] = "per_ruc";
$proto18["m_columns"][] = "per_contacto_eme";
$proto18["m_columns"][] = "per_tele_emer";
$proto18["m_columns"][] = "per_ingreso";
$proto18["m_columns"][] = "per_nombramiento";
$proto18["m_columns"][] = "per_estado";
$proto18["m_columns"][] = "per_usuario";
$proto18["m_columns"][] = "per_sede";
$obj = new SQLTable($proto18);

$proto17["m_table"] = $obj;
$proto17["m_sql"] = "\"public\".personales";
$proto17["m_alias"] = "";
$proto17["m_srcTableName"] = "funcionarios_tipo";
$proto19=array();
$proto19["m_sql"] = "";
$proto19["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto19["m_column"]=$obj;
$proto19["m_contained"] = array();
$proto19["m_strCase"] = "";
$proto19["m_havingmode"] = false;
$proto19["m_inBrackets"] = false;
$proto19["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto19);

$proto17["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto17);

$proto0["m_fromlist"][]=$obj;
												$proto21=array();
$proto21["m_link"] = "SQLL_LEFTJOIN";
			$proto22=array();
$proto22["m_strName"] = "public.tipo_funcionario";
$proto22["m_srcTableName"] = "funcionarios_tipo";
$proto22["m_columns"] = array();
$proto22["m_columns"][] = "tfun_cod";
$proto22["m_columns"][] = "tfun_descri";
$obj = new SQLTable($proto22);

$proto21["m_table"] = $obj;
$proto21["m_sql"] = "LEFT JOIN      \"public\".tipo_funcionario ON personales.tipo_funcionario_tfun_cod = tipo_funcionario.tfun_cod";
$proto21["m_alias"] = "";
$proto21["m_srcTableName"] = "funcionarios_tipo";
$proto23=array();
$proto23["m_sql"] = "\"public\".tipo_funcionario.tfun_cod = \"public\".personales.tipo_funcionario_tfun_cod";
$proto23["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "tfun_cod",
	"m_strTable" => "public.tipo_funcionario",
	"m_srcTableName" => "funcionarios_tipo"
));

$proto23["m_column"]=$obj;
$proto23["m_contained"] = array();
$proto23["m_strCase"] = "= \"public\".personales.tipo_funcionario_tfun_cod";
$proto23["m_havingmode"] = false;
$proto23["m_inBrackets"] = false;
$proto23["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto23);

$proto21["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto21);

$proto0["m_fromlist"][]=$obj;
												$proto25=array();
$proto25["m_link"] = "SQLL_LEFTJOIN";
			$proto26=array();
$proto26["m_strName"] = "public.sexos";
$proto26["m_srcTableName"] = "funcionarios_tipo";
$proto26["m_columns"] = array();
$proto26["m_columns"][] = "sex_cod";
$proto26["m_columns"][] = "sex_valor";
$proto26["m_columns"][] = "sex_descripcion";
$obj = new SQLTable($proto26);

$proto25["m_table"] = $obj;
$proto25["m_sql"] = "LEFT JOIN      \"public\".sexos ON personales.per_sexo = CAST(sexos.sex_cod AS VARCHAR)";
$proto25["m_alias"] = "";
$proto25["m_srcTableName"] = "funcionarios_tipo";
$proto27=array();
$proto27["m_sql"] = "personales.per_sexo = CAST(sexos.sex_cod AS VARCHAR)";
$proto27["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_sexo",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios_tipo"
));

$proto27["m_column"]=$obj;
$proto27["m_contained"] = array();
$proto27["m_strCase"] = "= CAST(sexos.sex_cod AS VARCHAR)";
$proto27["m_havingmode"] = false;
$proto27["m_inBrackets"] = false;
$proto27["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto27);

$proto25["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto25);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
												$proto29=array();
						$proto30=array();
$proto30["m_functiontype"] = "SQLF_CUSTOM";
$proto30["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "tipo_funcionario.tfun_descri"
));

$proto30["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "'INDEFINIDO'"
));

$proto30["m_arguments"][]=$obj;
$proto30["m_strFunctionName"] = "COALESCE";
$obj = new SQLFunctionCall($proto30);

$proto29["m_column"]=$obj;
$obj = new SQLGroupByItem($proto29);

$proto0["m_groupby"][]=$obj;
												$proto33=array();
						$proto34=array();
$proto34["m_functiontype"] = "SQLF_CUSTOM";
$proto34["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "sexos.sex_descripcion"
));

$proto34["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "'INDEFINIDO'"
));

$proto34["m_arguments"][]=$obj;
$proto34["m_strFunctionName"] = "COALESCE";
$obj = new SQLFunctionCall($proto34);

$proto33["m_column"]=$obj;
$obj = new SQLGroupByItem($proto33);

$proto0["m_groupby"][]=$obj;
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="funcionarios_tipo";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_funcionarios_tipo = createSqlQuery_funcionarios_tipo();


	
		;

			

$tdatafuncionarios_tipo[".sqlquery"] = $queryData_funcionarios_tipo;



$tdatafuncionarios_tipo[".hasEvents"] = false;

?>