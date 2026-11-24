<?php
$tdatapersonales_lista_nombres = array();
$tdatapersonales_lista_nombres[".searchableFields"] = array();
$tdatapersonales_lista_nombres[".ShortName"] = "personales_lista_nombres";
$tdatapersonales_lista_nombres[".OwnerID"] = "";
$tdatapersonales_lista_nombres[".OriginalTable"] = "public.personales";


$tdatapersonales_lista_nombres[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatapersonales_lista_nombres[".originalPagesByType"] = $tdatapersonales_lista_nombres[".pagesByType"];
$tdatapersonales_lista_nombres[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatapersonales_lista_nombres[".originalPages"] = $tdatapersonales_lista_nombres[".pages"];
$tdatapersonales_lista_nombres[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatapersonales_lista_nombres[".originalDefaultPages"] = $tdatapersonales_lista_nombres[".defaultPages"];

//	field labels
$fieldLabelspersonales_lista_nombres = array();
$fieldToolTipspersonales_lista_nombres = array();
$pageTitlespersonales_lista_nombres = array();
$placeHolderspersonales_lista_nombres = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelspersonales_lista_nombres["Spanish"] = array();
	$fieldToolTipspersonales_lista_nombres["Spanish"] = array();
	$placeHolderspersonales_lista_nombres["Spanish"] = array();
	$pageTitlespersonales_lista_nombres["Spanish"] = array();
	$fieldLabelspersonales_lista_nombres["Spanish"]["per_cod"] = "Per Cod";
	$fieldToolTipspersonales_lista_nombres["Spanish"]["per_cod"] = "";
	$placeHolderspersonales_lista_nombres["Spanish"]["per_cod"] = "";
	$fieldLabelspersonales_lista_nombres["Spanish"]["per_apellido"] = "Per Apellido";
	$fieldToolTipspersonales_lista_nombres["Spanish"]["per_apellido"] = "";
	$placeHolderspersonales_lista_nombres["Spanish"]["per_apellido"] = "";
	$fieldLabelspersonales_lista_nombres["Spanish"]["nombre_completo"] = "Nombre Completo";
	$fieldToolTipspersonales_lista_nombres["Spanish"]["nombre_completo"] = "";
	$placeHolderspersonales_lista_nombres["Spanish"]["nombre_completo"] = "";
	if (count($fieldToolTipspersonales_lista_nombres["Spanish"]))
		$tdatapersonales_lista_nombres[".isUseToolTips"] = true;
}


	$tdatapersonales_lista_nombres[".NCSearch"] = true;



$tdatapersonales_lista_nombres[".shortTableName"] = "personales_lista_nombres";
$tdatapersonales_lista_nombres[".nSecOptions"] = 0;

$tdatapersonales_lista_nombres[".mainTableOwnerID"] = "";
$tdatapersonales_lista_nombres[".entityType"] = 1;
$tdatapersonales_lista_nombres[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatapersonales_lista_nombres[".strOriginalTableName"] = "public.personales";

	



$tdatapersonales_lista_nombres[".showAddInPopup"] = false;

$tdatapersonales_lista_nombres[".showEditInPopup"] = false;

$tdatapersonales_lista_nombres[".showViewInPopup"] = false;

$tdatapersonales_lista_nombres[".listAjax"] = false;
//	temporary
//$tdatapersonales_lista_nombres[".listAjax"] = false;

	$tdatapersonales_lista_nombres[".audit"] = true;

	$tdatapersonales_lista_nombres[".locking"] = false;


$pages = $tdatapersonales_lista_nombres[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatapersonales_lista_nombres[".edit"] = true;
	$tdatapersonales_lista_nombres[".afterEditAction"] = 0;
	$tdatapersonales_lista_nombres[".closePopupAfterEdit"] = 1;
	$tdatapersonales_lista_nombres[".afterEditActionDetTable"] = "public.codigos_reloj";
}

if( $pages[PAGE_ADD] ) {
$tdatapersonales_lista_nombres[".add"] = true;
$tdatapersonales_lista_nombres[".afterAddAction"] = 0;
$tdatapersonales_lista_nombres[".closePopupAfterAdd"] = 1;
$tdatapersonales_lista_nombres[".afterAddActionDetTable"] = "public.codigos_reloj";
}

if( $pages[PAGE_LIST] ) {
	$tdatapersonales_lista_nombres[".list"] = true;
}



$tdatapersonales_lista_nombres[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatapersonales_lista_nombres[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatapersonales_lista_nombres[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatapersonales_lista_nombres[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatapersonales_lista_nombres[".printFriendly"] = true;
}



$tdatapersonales_lista_nombres[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatapersonales_lista_nombres[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatapersonales_lista_nombres[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatapersonales_lista_nombres[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatapersonales_lista_nombres[".ajaxCodeSnippetAdded"] = false;

$tdatapersonales_lista_nombres[".buttonsAdded"] = false;

$tdatapersonales_lista_nombres[".addPageEvents"] = false;

// use timepicker for search panel
$tdatapersonales_lista_nombres[".isUseTimeForSearch"] = false;


$tdatapersonales_lista_nombres[".badgeColor"] = "778899";


$tdatapersonales_lista_nombres[".allSearchFields"] = array();
$tdatapersonales_lista_nombres[".filterFields"] = array();
$tdatapersonales_lista_nombres[".requiredSearchFields"] = array();

$tdatapersonales_lista_nombres[".googleLikeFields"] = array();
$tdatapersonales_lista_nombres[".googleLikeFields"][] = "per_cod";
$tdatapersonales_lista_nombres[".googleLikeFields"][] = "nombre_completo";
$tdatapersonales_lista_nombres[".googleLikeFields"][] = "per_apellido";



$tdatapersonales_lista_nombres[".tableType"] = "list";

$tdatapersonales_lista_nombres[".printerPageOrientation"] = 0;
$tdatapersonales_lista_nombres[".nPrinterPageScale"] = 100;

$tdatapersonales_lista_nombres[".nPrinterSplitRecords"] = 40;

$tdatapersonales_lista_nombres[".geocodingEnabled"] = false;










$tdatapersonales_lista_nombres[".pageSize"] = 20;

$tdatapersonales_lista_nombres[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY per_apellido DESC";
$tdatapersonales_lista_nombres[".strOrderBy"] = $tstrOrderBy;

$tdatapersonales_lista_nombres[".orderindexes"] = array();
			$tdatapersonales_lista_nombres[".orderindexes"][] = array(3, (0 ? "ASC" : "DESC"), "per_apellido");


$tdatapersonales_lista_nombres[".sqlHead"] = "SELECT per_cod,    per_nombre || ' ' || per_apellido AS nombre_completo, -- Concatenación en PostgreSQL    per_apellido";
$tdatapersonales_lista_nombres[".sqlFrom"] = "FROM personales";
$tdatapersonales_lista_nombres[".sqlWhereExpr"] = "";
$tdatapersonales_lista_nombres[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapersonales_lista_nombres[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapersonales_lista_nombres[".arrGroupsPerPage"] = $arrGPP;

$tdatapersonales_lista_nombres[".highlightSearchResults"] = true;

$tableKeyspersonales_lista_nombres = array();
$tableKeyspersonales_lista_nombres[] = "per_cod";
$tdatapersonales_lista_nombres[".Keys"] = $tableKeyspersonales_lista_nombres;


$tdatapersonales_lista_nombres[".hideMobileList"] = array();




//	per_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "per_cod";
	$fdata["GoodName"] = "per_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_lista_nombres","per_cod");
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


	$tdatapersonales_lista_nombres["per_cod"] = $fdata;
		$tdatapersonales_lista_nombres[".searchableFields"][] = "per_cod";
//	nombre_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "nombre_completo";
	$fdata["GoodName"] = "nombre_completo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("personales_lista_nombres","nombre_completo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "nombre_completo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_nombre || ' ' || per_apellido";

	
	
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


	$tdatapersonales_lista_nombres["nombre_completo"] = $fdata;
		$tdatapersonales_lista_nombres[".searchableFields"][] = "nombre_completo";
//	per_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "per_apellido";
	$fdata["GoodName"] = "per_apellido";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_lista_nombres","per_apellido");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_apellido";

		$fdata["sourceSingle"] = "per_apellido";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_apellido";

	
	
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
			$edata["EditParams"].= " maxlength=60";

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


	$tdatapersonales_lista_nombres["per_apellido"] = $fdata;
		$tdatapersonales_lista_nombres[".searchableFields"][] = "per_apellido";


$tables_data["personales_lista_nombres"]=&$tdatapersonales_lista_nombres;
$field_labels["personales_lista_nombres"] = &$fieldLabelspersonales_lista_nombres;
$fieldToolTips["personales_lista_nombres"] = &$fieldToolTipspersonales_lista_nombres;
$placeHolders["personales_lista_nombres"] = &$placeHolderspersonales_lista_nombres;
$page_titles["personales_lista_nombres"] = &$pageTitlespersonales_lista_nombres;


changeTextControlsToDate( "personales_lista_nombres" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["personales_lista_nombres"] = array();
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


		
	$detailsTablesData["personales_lista_nombres"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_lista_nombres"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_lista_nombres"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_lista_nombres"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_lista_nombres"][$dIndex]["detailKeys"][]="rel_cod_persona";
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


		
	$detailsTablesData["personales_lista_nombres"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_lista_nombres"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_lista_nombres"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_lista_nombres"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_lista_nombres"][$dIndex]["detailKeys"][]="con_cod_personal";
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


		
	$detailsTablesData["personales_lista_nombres"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_lista_nombres"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_lista_nombres"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_lista_nombres"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_lista_nombres"][$dIndex]["detailKeys"][]="leg_cod_personal";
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


		
	$detailsTablesData["personales_lista_nombres"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_lista_nombres"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_lista_nombres"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_lista_nombres"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_lista_nombres"][$dIndex]["detailKeys"][]="tur_cod_personal";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["personales_lista_nombres"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_personales_lista_nombres()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "per_cod,    per_nombre || ' ' || per_apellido AS nombre_completo, -- Concatenación en PostgreSQL    per_apellido";
$proto0["m_strFrom"] = "FROM personales";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "ORDER BY per_apellido DESC";
	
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
	"m_strName" => "per_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_lista_nombres"
));

$proto6["m_sql"] = "per_cod";
$proto6["m_srcTableName"] = "personales_lista_nombres";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "per_nombre || ' ' || per_apellido"
));

$proto8["m_sql"] = "per_nombre || ' ' || per_apellido";
$proto8["m_srcTableName"] = "personales_lista_nombres";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "nombre_completo";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_lista_nombres"
));

$proto10["m_sql"] = "per_apellido";
$proto10["m_srcTableName"] = "personales_lista_nombres";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strName"] = "public.personales";
$proto13["m_srcTableName"] = "personales_lista_nombres";
$proto13["m_columns"] = array();
$proto13["m_columns"][] = "per_cod";
$proto13["m_columns"][] = "categoria_cat_codigo";
$proto13["m_columns"][] = "departamentos_dep_cod";
$proto13["m_columns"][] = "dependencias_dep_cod";
$proto13["m_columns"][] = "paises_pai_cod";
$proto13["m_columns"][] = "ciudades_ciu_cod";
$proto13["m_columns"][] = "profesiones_pro_cod";
$proto13["m_columns"][] = "per_profesional";
$proto13["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto13["m_columns"][] = "per_institucion_origen";
$proto13["m_columns"][] = "cargos_car_cod";
$proto13["m_columns"][] = "per_nombre";
$proto13["m_columns"][] = "per_apellido";
$proto13["m_columns"][] = "per_ci";
$proto13["m_columns"][] = "per_sexo";
$proto13["m_columns"][] = "per_nacimiento";
$proto13["m_columns"][] = "per_est_civil";
$proto13["m_columns"][] = "per_gruposangre";
$proto13["m_columns"][] = "per_pcd";
$proto13["m_columns"][] = "per_domicilio";
$proto13["m_columns"][] = "per_barrio";
$proto13["m_columns"][] = "per_teleparticular";
$proto13["m_columns"][] = "per_telecelular";
$proto13["m_columns"][] = "per_email_part";
$proto13["m_columns"][] = "per_email_instit";
$proto13["m_columns"][] = "per_ruc";
$proto13["m_columns"][] = "per_contacto_eme";
$proto13["m_columns"][] = "per_tele_emer";
$proto13["m_columns"][] = "per_ingreso";
$proto13["m_columns"][] = "per_nombramiento";
$proto13["m_columns"][] = "per_estado";
$proto13["m_columns"][] = "per_usuario";
$proto13["m_columns"][] = "per_sede";
$obj = new SQLTable($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "personales";
$proto12["m_alias"] = "";
$proto12["m_srcTableName"] = "personales_lista_nombres";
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
												$proto16=array();
						$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_lista_nombres"
));

$proto16["m_column"]=$obj;
$proto16["m_bAsc"] = 0;
$proto16["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto16);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="personales_lista_nombres";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_personales_lista_nombres = createSqlQuery_personales_lista_nombres();


	
		;

			

$tdatapersonales_lista_nombres[".sqlquery"] = $queryData_personales_lista_nombres;



$tdatapersonales_lista_nombres[".hasEvents"] = false;

?>