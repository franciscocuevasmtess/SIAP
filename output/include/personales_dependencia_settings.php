<?php
$tdatapersonales_dependencia = array();
$tdatapersonales_dependencia[".searchableFields"] = array();
$tdatapersonales_dependencia[".ShortName"] = "personales_dependencia";
$tdatapersonales_dependencia[".OwnerID"] = "";
$tdatapersonales_dependencia[".OriginalTable"] = "public.personales";


$tdatapersonales_dependencia[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatapersonales_dependencia[".originalPagesByType"] = $tdatapersonales_dependencia[".pagesByType"];
$tdatapersonales_dependencia[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatapersonales_dependencia[".originalPages"] = $tdatapersonales_dependencia[".pages"];
$tdatapersonales_dependencia[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatapersonales_dependencia[".originalDefaultPages"] = $tdatapersonales_dependencia[".defaultPages"];

//	field labels
$fieldLabelspersonales_dependencia = array();
$fieldToolTipspersonales_dependencia = array();
$pageTitlespersonales_dependencia = array();
$placeHolderspersonales_dependencia = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelspersonales_dependencia["Spanish"] = array();
	$fieldToolTipspersonales_dependencia["Spanish"] = array();
	$placeHolderspersonales_dependencia["Spanish"] = array();
	$pageTitlespersonales_dependencia["Spanish"] = array();
	$fieldLabelspersonales_dependencia["Spanish"]["per_cod"] = "Per Cod";
	$fieldToolTipspersonales_dependencia["Spanish"]["per_cod"] = "";
	$placeHolderspersonales_dependencia["Spanish"]["per_cod"] = "";
	$fieldLabelspersonales_dependencia["Spanish"]["per_nombre"] = "Per Nombre";
	$fieldToolTipspersonales_dependencia["Spanish"]["per_nombre"] = "";
	$placeHolderspersonales_dependencia["Spanish"]["per_nombre"] = "";
	$fieldLabelspersonales_dependencia["Spanish"]["per_apellido"] = "Per Apellido";
	$fieldToolTipspersonales_dependencia["Spanish"]["per_apellido"] = "";
	$placeHolderspersonales_dependencia["Spanish"]["per_apellido"] = "";
	if (count($fieldToolTipspersonales_dependencia["Spanish"]))
		$tdatapersonales_dependencia[".isUseToolTips"] = true;
}


	$tdatapersonales_dependencia[".NCSearch"] = true;



$tdatapersonales_dependencia[".shortTableName"] = "personales_dependencia";
$tdatapersonales_dependencia[".nSecOptions"] = 0;

$tdatapersonales_dependencia[".mainTableOwnerID"] = "";
$tdatapersonales_dependencia[".entityType"] = 1;
$tdatapersonales_dependencia[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatapersonales_dependencia[".strOriginalTableName"] = "public.personales";

	



$tdatapersonales_dependencia[".showAddInPopup"] = false;

$tdatapersonales_dependencia[".showEditInPopup"] = false;

$tdatapersonales_dependencia[".showViewInPopup"] = false;

$tdatapersonales_dependencia[".listAjax"] = false;
//	temporary
//$tdatapersonales_dependencia[".listAjax"] = false;

	$tdatapersonales_dependencia[".audit"] = true;

	$tdatapersonales_dependencia[".locking"] = false;


$pages = $tdatapersonales_dependencia[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatapersonales_dependencia[".edit"] = true;
	$tdatapersonales_dependencia[".afterEditAction"] = 0;
	$tdatapersonales_dependencia[".closePopupAfterEdit"] = 1;
	$tdatapersonales_dependencia[".afterEditActionDetTable"] = "public.codigos_reloj";
}

if( $pages[PAGE_ADD] ) {
$tdatapersonales_dependencia[".add"] = true;
$tdatapersonales_dependencia[".afterAddAction"] = 0;
$tdatapersonales_dependencia[".closePopupAfterAdd"] = 1;
$tdatapersonales_dependencia[".afterAddActionDetTable"] = "public.codigos_reloj";
}

if( $pages[PAGE_LIST] ) {
	$tdatapersonales_dependencia[".list"] = true;
}



$tdatapersonales_dependencia[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatapersonales_dependencia[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatapersonales_dependencia[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatapersonales_dependencia[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatapersonales_dependencia[".printFriendly"] = true;
}



$tdatapersonales_dependencia[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatapersonales_dependencia[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatapersonales_dependencia[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatapersonales_dependencia[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdatapersonales_dependencia[".ajaxCodeSnippetAdded"] = false;

$tdatapersonales_dependencia[".buttonsAdded"] = false;

$tdatapersonales_dependencia[".addPageEvents"] = false;

// use timepicker for search panel
$tdatapersonales_dependencia[".isUseTimeForSearch"] = false;


$tdatapersonales_dependencia[".badgeColor"] = "CD5C5C";


$tdatapersonales_dependencia[".allSearchFields"] = array();
$tdatapersonales_dependencia[".filterFields"] = array();
$tdatapersonales_dependencia[".requiredSearchFields"] = array();

$tdatapersonales_dependencia[".googleLikeFields"] = array();
$tdatapersonales_dependencia[".googleLikeFields"][] = "per_cod";
$tdatapersonales_dependencia[".googleLikeFields"][] = "per_nombre";
$tdatapersonales_dependencia[".googleLikeFields"][] = "per_apellido";



$tdatapersonales_dependencia[".tableType"] = "list";

$tdatapersonales_dependencia[".printerPageOrientation"] = 0;
$tdatapersonales_dependencia[".nPrinterPageScale"] = 100;

$tdatapersonales_dependencia[".nPrinterSplitRecords"] = 40;

$tdatapersonales_dependencia[".geocodingEnabled"] = false;










$tdatapersonales_dependencia[".pageSize"] = 20;

$tdatapersonales_dependencia[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatapersonales_dependencia[".strOrderBy"] = $tstrOrderBy;

$tdatapersonales_dependencia[".orderindexes"] = array();


$tdatapersonales_dependencia[".sqlHead"] = "SELECT personales_dependencia.per_cod,  personales_dependencia.per_nombre,  personales_dependencia.per_apellido";
$tdatapersonales_dependencia[".sqlFrom"] = "FROM (  		SELECT  *  FROM dependencias  WHERE dependencias.dep_padre = 10   ) AS dependencias  INNER JOIN personales AS personales_dependencia ON personales_dependencia.dependencias_dep_cod = dependencias.dep_cod AND personales_dependencia.per_estado =1";
$tdatapersonales_dependencia[".sqlWhereExpr"] = "";
$tdatapersonales_dependencia[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapersonales_dependencia[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapersonales_dependencia[".arrGroupsPerPage"] = $arrGPP;

$tdatapersonales_dependencia[".highlightSearchResults"] = true;

$tableKeyspersonales_dependencia = array();
$tableKeyspersonales_dependencia[] = "per_cod";
$tdatapersonales_dependencia[".Keys"] = $tableKeyspersonales_dependencia;


$tdatapersonales_dependencia[".hideMobileList"] = array();




//	per_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "per_cod";
	$fdata["GoodName"] = "per_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_dependencia","per_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "per_cod";

		$fdata["sourceSingle"] = "per_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales_dependencia.per_cod";

	
	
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


	$tdatapersonales_dependencia["per_cod"] = $fdata;
		$tdatapersonales_dependencia[".searchableFields"][] = "per_cod";
//	per_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "per_nombre";
	$fdata["GoodName"] = "per_nombre";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_dependencia","per_nombre");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_nombre";

		$fdata["sourceSingle"] = "per_nombre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales_dependencia.per_nombre";

	
	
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
			$edata["EditParams"].= " maxlength=60";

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


	$tdatapersonales_dependencia["per_nombre"] = $fdata;
		$tdatapersonales_dependencia[".searchableFields"][] = "per_nombre";
//	per_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "per_apellido";
	$fdata["GoodName"] = "per_apellido";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_dependencia","per_apellido");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_apellido";

		$fdata["sourceSingle"] = "per_apellido";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "personales_dependencia.per_apellido";

	
	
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
			$edata["EditParams"].= " maxlength=60";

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


	$tdatapersonales_dependencia["per_apellido"] = $fdata;
		$tdatapersonales_dependencia[".searchableFields"][] = "per_apellido";


$tables_data["personales_dependencia"]=&$tdatapersonales_dependencia;
$field_labels["personales_dependencia"] = &$fieldLabelspersonales_dependencia;
$fieldToolTips["personales_dependencia"] = &$fieldToolTipspersonales_dependencia;
$placeHolders["personales_dependencia"] = &$placeHolderspersonales_dependencia;
$page_titles["personales_dependencia"] = &$pageTitlespersonales_dependencia;


changeTextControlsToDate( "personales_dependencia" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["personales_dependencia"] = array();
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


		
	$detailsTablesData["personales_dependencia"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_dependencia"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_dependencia"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_dependencia"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_dependencia"][$dIndex]["detailKeys"][]="rel_cod_persona";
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


		
	$detailsTablesData["personales_dependencia"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_dependencia"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_dependencia"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_dependencia"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_dependencia"][$dIndex]["detailKeys"][]="con_cod_personal";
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


		
	$detailsTablesData["personales_dependencia"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_dependencia"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_dependencia"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_dependencia"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_dependencia"][$dIndex]["detailKeys"][]="leg_cod_personal";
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


		
	$detailsTablesData["personales_dependencia"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_dependencia"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_dependencia"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_dependencia"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_dependencia"][$dIndex]["detailKeys"][]="tur_cod_personal";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["personales_dependencia"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_personales_dependencia()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "personales_dependencia.per_cod,  personales_dependencia.per_nombre,  personales_dependencia.per_apellido";
$proto0["m_strFrom"] = "FROM (  		SELECT  *  FROM dependencias  WHERE dependencias.dep_padre = 10   ) AS dependencias  INNER JOIN personales AS personales_dependencia ON personales_dependencia.dependencias_dep_cod = dependencias.dep_cod AND personales_dependencia.per_estado =1";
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
	"m_strName" => "per_cod",
	"m_strTable" => "personales_dependencia",
	"m_srcTableName" => "personales_dependencia"
));

$proto6["m_sql"] = "personales_dependencia.per_cod";
$proto6["m_srcTableName"] = "personales_dependencia";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nombre",
	"m_strTable" => "personales_dependencia",
	"m_srcTableName" => "personales_dependencia"
));

$proto8["m_sql"] = "personales_dependencia.per_nombre";
$proto8["m_srcTableName"] = "personales_dependencia";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "personales_dependencia",
	"m_srcTableName" => "personales_dependencia"
));

$proto10["m_sql"] = "personales_dependencia.per_apellido";
$proto10["m_srcTableName"] = "personales_dependencia";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strHead"] = "  		SELECT";
$proto13["m_strFieldList"] = "*";
$proto13["m_strFrom"] = "FROM dependencias";
$proto13["m_strWhere"] = "dependencias.dep_padre = 10";
$proto13["m_strOrderBy"] = "";
	
		;
			$proto13["cipherer"] = null;
$proto15=array();
$proto15["m_sql"] = "dependencias.dep_padre = 10";
$proto15["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "dep_padre",
	"m_strTable" => "public.dependencias",
	"m_srcTableName" => "personales_dependencia"
));

$proto15["m_column"]=$obj;
$proto15["m_contained"] = array();
$proto15["m_strCase"] = "= 10";
$proto15["m_havingmode"] = false;
$proto15["m_inBrackets"] = false;
$proto15["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto15);

$proto13["m_where"] = $obj;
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

$proto13["m_having"] = $obj;
$proto13["m_fieldlist"] = array();
						$proto19=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "*"
));

$proto19["m_sql"] = "*";
$proto19["m_srcTableName"] = "personales_dependencia";
$proto19["m_expr"]=$obj;
$proto19["m_alias"] = "";
$obj = new SQLFieldListItem($proto19);

$proto13["m_fieldlist"][]=$obj;
$proto13["m_fromlist"] = array();
												$proto21=array();
$proto21["m_link"] = "SQLL_MAIN";
			$proto22=array();
$proto22["m_strName"] = "public.dependencias";
$proto22["m_srcTableName"] = "personales_dependencia";
$proto22["m_columns"] = array();
$proto22["m_columns"][] = "dep_cod";
$proto22["m_columns"][] = "dep_descripcion_corta";
$proto22["m_columns"][] = "dep_descripcion";
$proto22["m_columns"][] = "dep_padre";
$proto22["m_columns"][] = "dep_estado";
$obj = new SQLTable($proto22);

$proto21["m_table"] = $obj;
$proto21["m_sql"] = "dependencias";
$proto21["m_alias"] = "";
$proto21["m_srcTableName"] = "personales_dependencia";
$proto23=array();
$proto23["m_sql"] = "";
$proto23["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto23["m_column"]=$obj;
$proto23["m_contained"] = array();
$proto23["m_strCase"] = "";
$proto23["m_havingmode"] = false;
$proto23["m_inBrackets"] = false;
$proto23["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto23);

$proto21["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto21);

$proto13["m_fromlist"][]=$obj;
$proto13["m_groupby"] = array();
$proto13["m_orderby"] = array();
$proto13["m_srcTableName"]="personales_dependencia";		
$obj = new SQLQuery($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "(  		SELECT  *  FROM dependencias  WHERE dependencias.dep_padre = 10   ) AS dependencias";
$proto12["m_alias"] = "dependencias";
$proto12["m_srcTableName"] = "personales_dependencia";
$proto25=array();
$proto25["m_sql"] = "";
$proto25["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto25["m_column"]=$obj;
$proto25["m_contained"] = array();
$proto25["m_strCase"] = "";
$proto25["m_havingmode"] = false;
$proto25["m_inBrackets"] = false;
$proto25["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto25);

$proto12["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto12);

$proto0["m_fromlist"][]=$obj;
												$proto27=array();
$proto27["m_link"] = "SQLL_INNERJOIN";
			$proto28=array();
$proto28["m_strName"] = "public.personales";
$proto28["m_srcTableName"] = "personales_dependencia";
$proto28["m_columns"] = array();
$proto28["m_columns"][] = "per_cod";
$proto28["m_columns"][] = "categoria_cat_codigo";
$proto28["m_columns"][] = "departamentos_dep_cod";
$proto28["m_columns"][] = "dependencias_dep_cod";
$proto28["m_columns"][] = "paises_pai_cod";
$proto28["m_columns"][] = "ciudades_ciu_cod";
$proto28["m_columns"][] = "profesiones_pro_cod";
$proto28["m_columns"][] = "per_profesional";
$proto28["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto28["m_columns"][] = "per_institucion_origen";
$proto28["m_columns"][] = "cargos_car_cod";
$proto28["m_columns"][] = "per_nombre";
$proto28["m_columns"][] = "per_apellido";
$proto28["m_columns"][] = "per_ci";
$proto28["m_columns"][] = "per_sexo";
$proto28["m_columns"][] = "per_nacimiento";
$proto28["m_columns"][] = "per_est_civil";
$proto28["m_columns"][] = "per_gruposangre";
$proto28["m_columns"][] = "per_pcd";
$proto28["m_columns"][] = "per_domicilio";
$proto28["m_columns"][] = "per_barrio";
$proto28["m_columns"][] = "per_teleparticular";
$proto28["m_columns"][] = "per_telecelular";
$proto28["m_columns"][] = "per_email_part";
$proto28["m_columns"][] = "per_email_instit";
$proto28["m_columns"][] = "per_ruc";
$proto28["m_columns"][] = "per_contacto_eme";
$proto28["m_columns"][] = "per_tele_emer";
$proto28["m_columns"][] = "per_ingreso";
$proto28["m_columns"][] = "per_nombramiento";
$proto28["m_columns"][] = "per_estado";
$proto28["m_columns"][] = "per_usuario";
$proto28["m_columns"][] = "per_sede";
$obj = new SQLTable($proto28);

$proto27["m_table"] = $obj;
$proto27["m_sql"] = "INNER JOIN personales AS personales_dependencia ON personales_dependencia.dependencias_dep_cod = dependencias.dep_cod AND personales_dependencia.per_estado =1";
$proto27["m_alias"] = "personales_dependencia";
$proto27["m_srcTableName"] = "personales_dependencia";
$proto29=array();
$proto29["m_sql"] = "personales_dependencia.dependencias_dep_cod = dependencias.dep_cod AND personales_dependencia.per_estado =1";
$proto29["m_uniontype"] = "SQLL_AND";
	$obj = new SQLNonParsed(array(
	"m_sql" => "personales_dependencia.dependencias_dep_cod = dependencias.dep_cod AND personales_dependencia.per_estado =1"
));

$proto29["m_column"]=$obj;
$proto29["m_contained"] = array();
						$proto31=array();
$proto31["m_sql"] = "personales_dependencia.dependencias_dep_cod = dependencias.dep_cod";
$proto31["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "dependencias_dep_cod",
	"m_strTable" => "personales_dependencia",
	"m_srcTableName" => "personales_dependencia"
));

$proto31["m_column"]=$obj;
$proto31["m_contained"] = array();
$proto31["m_strCase"] = "= dependencias.dep_cod";
$proto31["m_havingmode"] = false;
$proto31["m_inBrackets"] = false;
$proto31["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto31);

			$proto29["m_contained"][]=$obj;
						$proto33=array();
$proto33["m_sql"] = "personales_dependencia.per_estado =1";
$proto33["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "personales_dependencia",
	"m_srcTableName" => "personales_dependencia"
));

$proto33["m_column"]=$obj;
$proto33["m_contained"] = array();
$proto33["m_strCase"] = "=1";
$proto33["m_havingmode"] = false;
$proto33["m_inBrackets"] = false;
$proto33["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto33);

			$proto29["m_contained"][]=$obj;
$proto29["m_strCase"] = "";
$proto29["m_havingmode"] = false;
$proto29["m_inBrackets"] = false;
$proto29["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto29);

$proto27["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto27);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="personales_dependencia";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_personales_dependencia = createSqlQuery_personales_dependencia();


	
		;

			

$tdatapersonales_dependencia[".sqlquery"] = $queryData_personales_dependencia;



$tdatapersonales_dependencia[".hasEvents"] = false;

?>