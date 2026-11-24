<?php
$tdatapersonales_lista = array();
$tdatapersonales_lista[".searchableFields"] = array();
$tdatapersonales_lista[".ShortName"] = "personales_lista";
$tdatapersonales_lista[".OwnerID"] = "";
$tdatapersonales_lista[".OriginalTable"] = "public.personales";


$tdatapersonales_lista[".pagesByType"] = my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatapersonales_lista[".originalPagesByType"] = $tdatapersonales_lista[".pagesByType"];
$tdatapersonales_lista[".pages"] = types2pages( my_json_decode( "{\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatapersonales_lista[".originalPages"] = $tdatapersonales_lista[".pages"];
$tdatapersonales_lista[".defaultPages"] = my_json_decode( "{\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatapersonales_lista[".originalDefaultPages"] = $tdatapersonales_lista[".defaultPages"];

//	field labels
$fieldLabelspersonales_lista = array();
$fieldToolTipspersonales_lista = array();
$pageTitlespersonales_lista = array();
$placeHolderspersonales_lista = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelspersonales_lista["Spanish"] = array();
	$fieldToolTipspersonales_lista["Spanish"] = array();
	$placeHolderspersonales_lista["Spanish"] = array();
	$pageTitlespersonales_lista["Spanish"] = array();
	$fieldLabelspersonales_lista["Spanish"]["per_cod"] = "Per Cod";
	$fieldToolTipspersonales_lista["Spanish"]["per_cod"] = "";
	$placeHolderspersonales_lista["Spanish"]["per_cod"] = "";
	$fieldLabelspersonales_lista["Spanish"]["full_details"] = "Full Details";
	$fieldToolTipspersonales_lista["Spanish"]["full_details"] = "";
	$placeHolderspersonales_lista["Spanish"]["full_details"] = "";
	if (count($fieldToolTipspersonales_lista["Spanish"]))
		$tdatapersonales_lista[".isUseToolTips"] = true;
}


	$tdatapersonales_lista[".NCSearch"] = true;



$tdatapersonales_lista[".shortTableName"] = "personales_lista";
$tdatapersonales_lista[".nSecOptions"] = 0;

$tdatapersonales_lista[".mainTableOwnerID"] = "";
$tdatapersonales_lista[".entityType"] = 1;
$tdatapersonales_lista[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatapersonales_lista[".strOriginalTableName"] = "public.personales";

	



$tdatapersonales_lista[".showAddInPopup"] = false;

$tdatapersonales_lista[".showEditInPopup"] = false;

$tdatapersonales_lista[".showViewInPopup"] = false;

$tdatapersonales_lista[".listAjax"] = false;
//	temporary
//$tdatapersonales_lista[".listAjax"] = false;

	$tdatapersonales_lista[".audit"] = true;

	$tdatapersonales_lista[".locking"] = false;


$pages = $tdatapersonales_lista[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatapersonales_lista[".edit"] = true;
	$tdatapersonales_lista[".afterEditAction"] = 1;
	$tdatapersonales_lista[".closePopupAfterEdit"] = 1;
	$tdatapersonales_lista[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatapersonales_lista[".add"] = true;
$tdatapersonales_lista[".afterAddAction"] = 1;
$tdatapersonales_lista[".closePopupAfterAdd"] = 1;
$tdatapersonales_lista[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatapersonales_lista[".list"] = true;
}



$tdatapersonales_lista[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatapersonales_lista[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatapersonales_lista[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatapersonales_lista[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatapersonales_lista[".printFriendly"] = true;
}



$tdatapersonales_lista[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatapersonales_lista[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatapersonales_lista[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatapersonales_lista[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatapersonales_lista[".ajaxCodeSnippetAdded"] = false;

$tdatapersonales_lista[".buttonsAdded"] = false;

$tdatapersonales_lista[".addPageEvents"] = false;

// use timepicker for search panel
$tdatapersonales_lista[".isUseTimeForSearch"] = false;


$tdatapersonales_lista[".badgeColor"] = "DB7093";


$tdatapersonales_lista[".allSearchFields"] = array();
$tdatapersonales_lista[".filterFields"] = array();
$tdatapersonales_lista[".requiredSearchFields"] = array();

$tdatapersonales_lista[".googleLikeFields"] = array();
$tdatapersonales_lista[".googleLikeFields"][] = "per_cod";
$tdatapersonales_lista[".googleLikeFields"][] = "full_details";



$tdatapersonales_lista[".tableType"] = "list";

$tdatapersonales_lista[".printerPageOrientation"] = 0;
$tdatapersonales_lista[".nPrinterPageScale"] = 100;

$tdatapersonales_lista[".nPrinterSplitRecords"] = 40;

$tdatapersonales_lista[".geocodingEnabled"] = false;










$tdatapersonales_lista[".pageSize"] = 20;

$tdatapersonales_lista[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY per_cod";
$tdatapersonales_lista[".strOrderBy"] = $tstrOrderBy;

$tdatapersonales_lista[".orderindexes"] = array();
			$tdatapersonales_lista[".orderindexes"][] = array(1, (1 ? "ASC" : "DESC"), "per_cod");


$tdatapersonales_lista[".sqlHead"] = "SELECT per_cod,  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details";
$tdatapersonales_lista[".sqlFrom"] = "FROM \"public\".personales";
$tdatapersonales_lista[".sqlWhereExpr"] = "(per_estado = 1)";
$tdatapersonales_lista[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapersonales_lista[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapersonales_lista[".arrGroupsPerPage"] = $arrGPP;

$tdatapersonales_lista[".highlightSearchResults"] = true;

$tableKeyspersonales_lista = array();
$tableKeyspersonales_lista[] = "per_cod";
$tdatapersonales_lista[".Keys"] = $tableKeyspersonales_lista;


$tdatapersonales_lista[".hideMobileList"] = array();




//	per_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "per_cod";
	$fdata["GoodName"] = "per_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_lista","per_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "per_cod";

		$fdata["sourceSingle"] = "per_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_cod";

	
	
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


	$tdatapersonales_lista["per_cod"] = $fdata;
		$tdatapersonales_lista[".searchableFields"][] = "per_cod";
//	full_details
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "full_details";
	$fdata["GoodName"] = "full_details";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("personales_lista","full_details");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "full_details";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')'";

	
	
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


	$tdatapersonales_lista["full_details"] = $fdata;
		$tdatapersonales_lista[".searchableFields"][] = "full_details";


$tables_data["personales_lista"]=&$tdatapersonales_lista;
$field_labels["personales_lista"] = &$fieldLabelspersonales_lista;
$fieldToolTips["personales_lista"] = &$fieldToolTipspersonales_lista;
$placeHolders["personales_lista"] = &$placeHolderspersonales_lista;
$page_titles["personales_lista"] = &$pageTitlespersonales_lista;


changeTextControlsToDate( "personales_lista" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["personales_lista"] = array();
//	public.codigos_reloj
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.codigos_reloj";
		$detailsParam["dOriginalTable"] = "public.codigos_reloj";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "codigos_reloj";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_codigos_reloj");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["personales_lista"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_lista"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_lista"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_lista"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_lista"][$dIndex]["detailKeys"][]="rel_cod_persona";
//	public.contratos
	
	

		$dIndex = 1;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.contratos";
		$detailsParam["dOriginalTable"] = "public.contratos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "contratos";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_contratos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["personales_lista"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_lista"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_lista"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_lista"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_lista"][$dIndex]["detailKeys"][]="con_cod_personal";
//	public.legajos
	
	

		$dIndex = 2;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.legajos";
		$detailsParam["dOriginalTable"] = "public.legajos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "legajos";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_legajos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["personales_lista"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_lista"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_lista"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_lista"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_lista"][$dIndex]["detailKeys"][]="leg_cod_personal";
//	public.turnos
	
	

		$dIndex = 3;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.turnos";
		$detailsParam["dOriginalTable"] = "public.turnos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "turnos";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_turnos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["personales_lista"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_lista"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_lista"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_lista"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_lista"][$dIndex]["detailKeys"][]="tur_cod_personal";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["personales_lista"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_personales_lista()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "per_cod,  per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')' AS full_details";
$proto0["m_strFrom"] = "FROM \"public\".personales";
$proto0["m_strWhere"] = "(per_estado = 1)";
$proto0["m_strOrderBy"] = "ORDER BY per_cod";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "per_estado = 1";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_lista"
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
			$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_lista"
));

$proto6["m_sql"] = "per_cod";
$proto6["m_srcTableName"] = "personales_lista";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')'"
));

$proto8["m_sql"] = "per_nombre || ' ' || per_apellido || ' (' || per_cod || ') ' || '(' || per_ci || ')'";
$proto8["m_srcTableName"] = "personales_lista";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "full_details";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "public.personales";
$proto11["m_srcTableName"] = "personales_lista";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "per_cod";
$proto11["m_columns"][] = "categoria_cat_codigo";
$proto11["m_columns"][] = "departamentos_dep_cod";
$proto11["m_columns"][] = "dependencias_dep_cod";
$proto11["m_columns"][] = "paises_pai_cod";
$proto11["m_columns"][] = "ciudades_ciu_cod";
$proto11["m_columns"][] = "profesiones_pro_cod";
$proto11["m_columns"][] = "per_profesional";
$proto11["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto11["m_columns"][] = "per_institucion_origen";
$proto11["m_columns"][] = "cargos_car_cod";
$proto11["m_columns"][] = "per_nombre";
$proto11["m_columns"][] = "per_apellido";
$proto11["m_columns"][] = "per_ci";
$proto11["m_columns"][] = "per_sexo";
$proto11["m_columns"][] = "per_nacimiento";
$proto11["m_columns"][] = "per_est_civil";
$proto11["m_columns"][] = "per_gruposangre";
$proto11["m_columns"][] = "per_pcd";
$proto11["m_columns"][] = "per_domicilio";
$proto11["m_columns"][] = "per_barrio";
$proto11["m_columns"][] = "per_teleparticular";
$proto11["m_columns"][] = "per_telecelular";
$proto11["m_columns"][] = "per_email_part";
$proto11["m_columns"][] = "per_email_instit";
$proto11["m_columns"][] = "per_ruc";
$proto11["m_columns"][] = "per_contacto_eme";
$proto11["m_columns"][] = "per_tele_emer";
$proto11["m_columns"][] = "per_ingreso";
$proto11["m_columns"][] = "per_nombramiento";
$proto11["m_columns"][] = "per_estado";
$proto11["m_columns"][] = "per_usuario";
$proto11["m_columns"][] = "per_sede";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "\"public\".personales";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "personales_lista";
$proto12=array();
$proto12["m_sql"] = "";
$proto12["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto12["m_column"]=$obj;
$proto12["m_contained"] = array();
$proto12["m_strCase"] = "";
$proto12["m_havingmode"] = false;
$proto12["m_inBrackets"] = false;
$proto12["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto12);

$proto10["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto10);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto14=array();
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_lista"
));

$proto14["m_column"]=$obj;
$proto14["m_bAsc"] = 1;
$proto14["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto14);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="personales_lista";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_personales_lista = createSqlQuery_personales_lista();


	
		;

		

$tdatapersonales_lista[".sqlquery"] = $queryData_personales_lista;



$tdatapersonales_lista[".hasEvents"] = false;

?>