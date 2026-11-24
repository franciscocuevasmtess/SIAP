<?php
$tdataocurrencias_compensacion = array();
$tdataocurrencias_compensacion[".searchableFields"] = array();
$tdataocurrencias_compensacion[".ShortName"] = "ocurrencias_compensacion";
$tdataocurrencias_compensacion[".OwnerID"] = "";
$tdataocurrencias_compensacion[".OriginalTable"] = "public.ocurrencias";


$tdataocurrencias_compensacion[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataocurrencias_compensacion[".originalPagesByType"] = $tdataocurrencias_compensacion[".pagesByType"];
$tdataocurrencias_compensacion[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataocurrencias_compensacion[".originalPages"] = $tdataocurrencias_compensacion[".pages"];
$tdataocurrencias_compensacion[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataocurrencias_compensacion[".originalDefaultPages"] = $tdataocurrencias_compensacion[".defaultPages"];

//	field labels
$fieldLabelsocurrencias_compensacion = array();
$fieldToolTipsocurrencias_compensacion = array();
$pageTitlesocurrencias_compensacion = array();
$placeHoldersocurrencias_compensacion = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsocurrencias_compensacion["Spanish"] = array();
	$fieldToolTipsocurrencias_compensacion["Spanish"] = array();
	$placeHoldersocurrencias_compensacion["Spanish"] = array();
	$pageTitlesocurrencias_compensacion["Spanish"] = array();
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_cod_persona"] = "Ocu Cod Persona";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_cod_persona"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_cod_persona"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_tipo"] = "Tipo";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_tipo"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_tipo"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_cod"] = "Ocu Cod";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_cod"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_cod"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_fecha_desde"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_fecha_desde"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_fecha_hasta"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_fecha_hasta"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_hora_desde"] = "Hora Desde";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_hora_desde"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_hora_desde"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_hora_hasta"] = "Hora Hasta";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_hora_hasta"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_hora_hasta"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_descripcion"] = "Descripción";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_descripcion"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_descripcion"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_descripcion_fecha"] = "Ocu Descripcion Fecha";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_descripcion_fecha"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_descripcion_fecha"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_cantidad_periodo"] = "Ocu Cantidad Periodo";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_cantidad_periodo"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_cantidad_periodo"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_periodo"] = "Ocu Periodo";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_periodo"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_periodo"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_tipo_grupo"] = "Ocu Tipo Grupo";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_tipo_grupo"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_tipo_grupo"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_dias_gastados"] = "Ocu Dias Gastados";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_dias_gastados"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_dias_gastados"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_sin_horas_extras"] = "Ocu Sin Horas Extras";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_sin_horas_extras"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_sin_horas_extras"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_asueto"] = "Ocu Asueto";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_asueto"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_asueto"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_horas_compensacion"] = "Horas a Compensar";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_horas_compensacion"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_horas_compensacion"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_compensar"] = "Ocu Compensar";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_compensar"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_compensar"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_compensa"] = "Ocu Compensa";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_compensa"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_compensa"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_funcionarios_afectados"] = "Ocu Funcionarios Afectados";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_funcionarios_afectados"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_funcionarios_afectados"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_tipo_grupo_sede"] = "Ocu Tipo Grupo Sede";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_tipo_grupo_sede"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_tipo_grupo_sede"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_horas_estaticas"] = "Ocu Horas Estaticas";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_horas_estaticas"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_horas_estaticas"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_horas_extras"] = "Ocu Horas Extras";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_horas_extras"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_horas_extras"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_horas_adicionales"] = "Ocu Horas Adicionales";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_horas_adicionales"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_horas_adicionales"] = "";
	$fieldLabelsocurrencias_compensacion["Spanish"]["ocu_horas_adicionales_100"] = "Ocu Horas Adicionales 100";
	$fieldToolTipsocurrencias_compensacion["Spanish"]["ocu_horas_adicionales_100"] = "";
	$placeHoldersocurrencias_compensacion["Spanish"]["ocu_horas_adicionales_100"] = "";
	if (count($fieldToolTipsocurrencias_compensacion["Spanish"]))
		$tdataocurrencias_compensacion[".isUseToolTips"] = true;
}


	$tdataocurrencias_compensacion[".NCSearch"] = true;



$tdataocurrencias_compensacion[".shortTableName"] = "ocurrencias_compensacion";
$tdataocurrencias_compensacion[".nSecOptions"] = 0;

$tdataocurrencias_compensacion[".mainTableOwnerID"] = "";
$tdataocurrencias_compensacion[".entityType"] = 1;
$tdataocurrencias_compensacion[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataocurrencias_compensacion[".strOriginalTableName"] = "public.ocurrencias";

	



$tdataocurrencias_compensacion[".showAddInPopup"] = false;

$tdataocurrencias_compensacion[".showEditInPopup"] = false;

$tdataocurrencias_compensacion[".showViewInPopup"] = false;

$tdataocurrencias_compensacion[".listAjax"] = false;
//	temporary
//$tdataocurrencias_compensacion[".listAjax"] = false;

	$tdataocurrencias_compensacion[".audit"] = true;

	$tdataocurrencias_compensacion[".locking"] = false;


$pages = $tdataocurrencias_compensacion[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataocurrencias_compensacion[".edit"] = true;
	$tdataocurrencias_compensacion[".afterEditAction"] = 0;
	$tdataocurrencias_compensacion[".closePopupAfterEdit"] = 1;
	$tdataocurrencias_compensacion[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdataocurrencias_compensacion[".add"] = true;
$tdataocurrencias_compensacion[".afterAddAction"] = 1;
$tdataocurrencias_compensacion[".closePopupAfterAdd"] = 1;
$tdataocurrencias_compensacion[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdataocurrencias_compensacion[".list"] = true;
}



$tdataocurrencias_compensacion[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataocurrencias_compensacion[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataocurrencias_compensacion[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataocurrencias_compensacion[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataocurrencias_compensacion[".printFriendly"] = true;
}



$tdataocurrencias_compensacion[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataocurrencias_compensacion[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataocurrencias_compensacion[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataocurrencias_compensacion[".isUseAjaxSuggest"] = true;



																																																																																																															

$tdataocurrencias_compensacion[".ajaxCodeSnippetAdded"] = false;

$tdataocurrencias_compensacion[".buttonsAdded"] = false;

$tdataocurrencias_compensacion[".addPageEvents"] = false;

// use timepicker for search panel
$tdataocurrencias_compensacion[".isUseTimeForSearch"] = false;


$tdataocurrencias_compensacion[".badgeColor"] = "CFAE83";


$tdataocurrencias_compensacion[".allSearchFields"] = array();
$tdataocurrencias_compensacion[".filterFields"] = array();
$tdataocurrencias_compensacion[".requiredSearchFields"] = array();

$tdataocurrencias_compensacion[".googleLikeFields"] = array();
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_cod";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_cod_persona";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_fecha_desde";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_fecha_hasta";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_hora_desde";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_hora_hasta";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_descripcion";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_descripcion_fecha";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_tipo";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_cantidad_periodo";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_periodo";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_tipo_grupo";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_dias_gastados";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_sin_horas_extras";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_asueto";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_horas_compensacion";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_compensar";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_compensa";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_funcionarios_afectados";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_tipo_grupo_sede";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_horas_estaticas";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_horas_extras";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_horas_adicionales";
$tdataocurrencias_compensacion[".googleLikeFields"][] = "ocu_horas_adicionales_100";



$tdataocurrencias_compensacion[".tableType"] = "list";

$tdataocurrencias_compensacion[".printerPageOrientation"] = 0;
$tdataocurrencias_compensacion[".nPrinterPageScale"] = 100;

$tdataocurrencias_compensacion[".nPrinterSplitRecords"] = 40;

$tdataocurrencias_compensacion[".geocodingEnabled"] = false;










$tdataocurrencias_compensacion[".pageSize"] = 20;

$tdataocurrencias_compensacion[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY ocu_fecha_hasta DESC";
$tdataocurrencias_compensacion[".strOrderBy"] = $tstrOrderBy;

$tdataocurrencias_compensacion[".orderindexes"] = array();
			$tdataocurrencias_compensacion[".orderindexes"][] = array(4, (0 ? "ASC" : "DESC"), "ocu_fecha_hasta");


$tdataocurrencias_compensacion[".sqlHead"] = "SELECT ocu_cod,    ocu_cod_persona,    ocu_fecha_desde,    ocu_fecha_hasta,    ocu_hora_desde,    ocu_hora_hasta,    ocu_descripcion,    ocu_descripcion || '-' || TO_CHAR(ocu_fecha_hasta, 'MM/DD/YYYY') AS ocu_descripcion_fecha,    ocu_tipo,    ocu_cantidad_periodo,    ocu_periodo,    ocu_tipo_grupo,    ocu_dias_gastados,    ocu_sin_horas_extras,    ocu_asueto,    ocu_horas_compensacion,    ocu_compensar,    ocu_compensa,    ocu_funcionarios_afectados,    ocu_tipo_grupo_sede,    ocu_horas_estaticas,    ocu_horas_extras,    ocu_horas_adicionales,    ocu_horas_adicionales_100";
$tdataocurrencias_compensacion[".sqlFrom"] = "FROM ocurrencias";
$tdataocurrencias_compensacion[".sqlWhereExpr"] = "(ocu_tipo <> 1) AND (ocu_compensar = 1) AND (ocu_tipo <> 2)";
$tdataocurrencias_compensacion[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataocurrencias_compensacion[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataocurrencias_compensacion[".arrGroupsPerPage"] = $arrGPP;

$tdataocurrencias_compensacion[".highlightSearchResults"] = true;

$tableKeysocurrencias_compensacion = array();
$tableKeysocurrencias_compensacion[] = "ocu_cod";
$tdataocurrencias_compensacion[".Keys"] = $tableKeysocurrencias_compensacion;


$tdataocurrencias_compensacion[".hideMobileList"] = array();




//	ocu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ocu_cod";
	$fdata["GoodName"] = "ocu_cod";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "ocu_cod";

		$fdata["sourceSingle"] = "ocu_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_cod";

	
	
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


	$tdataocurrencias_compensacion["ocu_cod"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_cod";
//	ocu_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ocu_cod_persona";
	$fdata["GoodName"] = "ocu_cod_persona";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_cod_persona");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_cod_persona";

		$fdata["sourceSingle"] = "ocu_cod_persona";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_cod_persona";

	
	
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
	$edata["LookupTable"] = "personales_lista";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "full_details";

	

	
	$edata["LookupOrderBy"] = "per_cod";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdataocurrencias_compensacion["ocu_cod_persona"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_cod_persona";
//	ocu_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ocu_fecha_desde";
	$fdata["GoodName"] = "ocu_fecha_desde";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "ocu_fecha_desde";

		$fdata["sourceSingle"] = "ocu_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_fecha_desde";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Date");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 13;
	$edata["InitialYearFactor"] = 100;
	$edata["LastYearFactor"] = 10;

	
	
	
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
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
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


	$tdataocurrencias_compensacion["ocu_fecha_desde"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_fecha_desde";
//	ocu_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "ocu_fecha_hasta";
	$fdata["GoodName"] = "ocu_fecha_hasta";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "ocu_fecha_hasta";

		$fdata["sourceSingle"] = "ocu_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_fecha_hasta";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Short Date");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Date");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 13;
	$edata["InitialYearFactor"] = 100;
	$edata["LastYearFactor"] = 10;

	
	
	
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
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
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


	$tdataocurrencias_compensacion["ocu_fecha_hasta"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_fecha_hasta";
//	ocu_hora_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "ocu_hora_desde";
	$fdata["GoodName"] = "ocu_hora_desde";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_hora_desde");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_hora_desde";

		$fdata["sourceSingle"] = "ocu_hora_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_hora_desde";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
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


	$tdataocurrencias_compensacion["ocu_hora_desde"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_hora_desde";
//	ocu_hora_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "ocu_hora_hasta";
	$fdata["GoodName"] = "ocu_hora_hasta";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_hora_hasta");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_hora_hasta";

		$fdata["sourceSingle"] = "ocu_hora_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_hora_hasta";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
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


	$tdataocurrencias_compensacion["ocu_hora_hasta"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_hora_hasta";
//	ocu_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "ocu_descripcion";
	$fdata["GoodName"] = "ocu_descripcion";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_descripcion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_descripcion";

		$fdata["sourceSingle"] = "ocu_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_descripcion";

	
	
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
			$edata["EditParams"].= " maxlength=100";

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


	$tdataocurrencias_compensacion["ocu_descripcion"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_descripcion";
//	ocu_descripcion_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "ocu_descripcion_fecha";
	$fdata["GoodName"] = "ocu_descripcion_fecha";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_descripcion_fecha");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_descripcion_fecha";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_descripcion || '-' || TO_CHAR(ocu_fecha_hasta, 'MM/DD/YYYY')";

	
	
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


	$tdataocurrencias_compensacion["ocu_descripcion_fecha"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_descripcion_fecha";
//	ocu_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "ocu_tipo";
	$fdata["GoodName"] = "ocu_tipo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_tipo";

		$fdata["sourceSingle"] = "ocu_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_tipo";

	
	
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


	$tdataocurrencias_compensacion["ocu_tipo"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_tipo";
//	ocu_cantidad_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "ocu_cantidad_periodo";
	$fdata["GoodName"] = "ocu_cantidad_periodo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_cantidad_periodo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_cantidad_periodo";

		$fdata["sourceSingle"] = "ocu_cantidad_periodo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_cantidad_periodo";

	
	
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


	$tdataocurrencias_compensacion["ocu_cantidad_periodo"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_cantidad_periodo";
//	ocu_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "ocu_periodo";
	$fdata["GoodName"] = "ocu_periodo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_periodo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_periodo";

		$fdata["sourceSingle"] = "ocu_periodo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_periodo";

	
	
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
			$edata["EditParams"].= " maxlength=5";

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


	$tdataocurrencias_compensacion["ocu_periodo"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_periodo";
//	ocu_tipo_grupo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "ocu_tipo_grupo";
	$fdata["GoodName"] = "ocu_tipo_grupo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_tipo_grupo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_tipo_grupo";

		$fdata["sourceSingle"] = "ocu_tipo_grupo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_tipo_grupo";

	
	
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

	$edata = array("EditFormat" => "Readonly");

	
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


	$tdataocurrencias_compensacion["ocu_tipo_grupo"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_tipo_grupo";
//	ocu_dias_gastados
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "ocu_dias_gastados";
	$fdata["GoodName"] = "ocu_dias_gastados";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_dias_gastados");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_dias_gastados";

		$fdata["sourceSingle"] = "ocu_dias_gastados";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_dias_gastados";

	
	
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


	$tdataocurrencias_compensacion["ocu_dias_gastados"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_dias_gastados";
//	ocu_sin_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "ocu_sin_horas_extras";
	$fdata["GoodName"] = "ocu_sin_horas_extras";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_sin_horas_extras");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_sin_horas_extras";

		$fdata["sourceSingle"] = "ocu_sin_horas_extras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_sin_horas_extras";

	
	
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


	$tdataocurrencias_compensacion["ocu_sin_horas_extras"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_sin_horas_extras";
//	ocu_asueto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "ocu_asueto";
	$fdata["GoodName"] = "ocu_asueto";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_asueto");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_asueto";

		$fdata["sourceSingle"] = "ocu_asueto";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_asueto";

	
	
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


	$tdataocurrencias_compensacion["ocu_asueto"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_asueto";
//	ocu_horas_compensacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "ocu_horas_compensacion";
	$fdata["GoodName"] = "ocu_horas_compensacion";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_horas_compensacion");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_compensacion";

		$fdata["sourceSingle"] = "ocu_horas_compensacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_horas_compensacion";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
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


	$tdataocurrencias_compensacion["ocu_horas_compensacion"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_horas_compensacion";
//	ocu_compensar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "ocu_compensar";
	$fdata["GoodName"] = "ocu_compensar";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_compensar");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_compensar";

		$fdata["sourceSingle"] = "ocu_compensar";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_compensar";

	
	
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


	$tdataocurrencias_compensacion["ocu_compensar"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_compensar";
//	ocu_compensa
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "ocu_compensa";
	$fdata["GoodName"] = "ocu_compensa";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_compensa");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_compensa";

		$fdata["sourceSingle"] = "ocu_compensa";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_compensa";

	
	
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


	$tdataocurrencias_compensacion["ocu_compensa"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_compensa";
//	ocu_funcionarios_afectados
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "ocu_funcionarios_afectados";
	$fdata["GoodName"] = "ocu_funcionarios_afectados";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_funcionarios_afectados");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_funcionarios_afectados";

		$fdata["sourceSingle"] = "ocu_funcionarios_afectados";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_funcionarios_afectados";

	
	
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
	$edata["LookupTable"] = "personales_lista";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "full_details";

	

	
	$edata["LookupOrderBy"] = "per_cod";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdataocurrencias_compensacion["ocu_funcionarios_afectados"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_funcionarios_afectados";
//	ocu_tipo_grupo_sede
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "ocu_tipo_grupo_sede";
	$fdata["GoodName"] = "ocu_tipo_grupo_sede";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_tipo_grupo_sede");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_tipo_grupo_sede";

		$fdata["sourceSingle"] = "ocu_tipo_grupo_sede";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_tipo_grupo_sede";

	
	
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
	$edata["LookupTable"] = "public.sedes";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "sed_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "sed_descripcion";

	

	
	$edata["LookupOrderBy"] = "sed_descripcion";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdataocurrencias_compensacion["ocu_tipo_grupo_sede"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_tipo_grupo_sede";
//	ocu_horas_estaticas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "ocu_horas_estaticas";
	$fdata["GoodName"] = "ocu_horas_estaticas";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_horas_estaticas");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_horas_estaticas";

		$fdata["sourceSingle"] = "ocu_horas_estaticas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_horas_estaticas";

	
	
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
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdataocurrencias_compensacion["ocu_horas_estaticas"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_horas_estaticas";
//	ocu_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "ocu_horas_extras";
	$fdata["GoodName"] = "ocu_horas_extras";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_horas_extras");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_extras";

		$fdata["sourceSingle"] = "ocu_horas_extras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_horas_extras";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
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


	$tdataocurrencias_compensacion["ocu_horas_extras"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_horas_extras";
//	ocu_horas_adicionales
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "ocu_horas_adicionales";
	$fdata["GoodName"] = "ocu_horas_adicionales";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_horas_adicionales");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_adicionales";

		$fdata["sourceSingle"] = "ocu_horas_adicionales";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_horas_adicionales";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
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


	$tdataocurrencias_compensacion["ocu_horas_adicionales"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_horas_adicionales";
//	ocu_horas_adicionales_100
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "ocu_horas_adicionales_100";
	$fdata["GoodName"] = "ocu_horas_adicionales_100";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("ocurrencias_compensacion","ocu_horas_adicionales_100");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_adicionales_100";

		$fdata["sourceSingle"] = "ocu_horas_adicionales_100";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ocu_horas_adicionales_100";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Time");

	
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["timeFormatData"] = array(
		"showSeconds" => false,
		"showDaysInTotals" => false,
		"timeFormat" => 0
	);
	$vdata["timeFormatData"]["showSeconds"] = true;
	$vdata["timeFormatData"]["showDaysInTotals"] = true;

		$vdata["NeedEncode"] = true;

	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Time");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
	
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 0,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 0);

	
	
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats


	$fdata["isSeparate"] = false;




// the field's search options settings
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between", EMPTY_SEARCH, NOT_EMPTY );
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


	$tdataocurrencias_compensacion["ocu_horas_adicionales_100"] = $fdata;
		$tdataocurrencias_compensacion[".searchableFields"][] = "ocu_horas_adicionales_100";


$tables_data["ocurrencias_compensacion"]=&$tdataocurrencias_compensacion;
$field_labels["ocurrencias_compensacion"] = &$fieldLabelsocurrencias_compensacion;
$fieldToolTips["ocurrencias_compensacion"] = &$fieldToolTipsocurrencias_compensacion;
$placeHolders["ocurrencias_compensacion"] = &$placeHoldersocurrencias_compensacion;
$page_titles["ocurrencias_compensacion"] = &$pageTitlesocurrencias_compensacion;


changeTextControlsToDate( "ocurrencias_compensacion" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["ocurrencias_compensacion"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["ocurrencias_compensacion"] = array();



// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_ocurrencias_compensacion()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "ocu_cod,    ocu_cod_persona,    ocu_fecha_desde,    ocu_fecha_hasta,    ocu_hora_desde,    ocu_hora_hasta,    ocu_descripcion,    ocu_descripcion || '-' || TO_CHAR(ocu_fecha_hasta, 'MM/DD/YYYY') AS ocu_descripcion_fecha,    ocu_tipo,    ocu_cantidad_periodo,    ocu_periodo,    ocu_tipo_grupo,    ocu_dias_gastados,    ocu_sin_horas_extras,    ocu_asueto,    ocu_horas_compensacion,    ocu_compensar,    ocu_compensa,    ocu_funcionarios_afectados,    ocu_tipo_grupo_sede,    ocu_horas_estaticas,    ocu_horas_extras,    ocu_horas_adicionales,    ocu_horas_adicionales_100";
$proto0["m_strFrom"] = "FROM ocurrencias";
$proto0["m_strWhere"] = "(ocu_tipo <> 1) AND (ocu_compensar = 1) AND (ocu_tipo <> 2)";
$proto0["m_strOrderBy"] = "ORDER BY ocu_fecha_hasta DESC";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "(ocu_tipo <> 1) AND (ocu_compensar = 1) AND (ocu_tipo <> 2)";
$proto2["m_uniontype"] = "SQLL_AND";
	$obj = new SQLNonParsed(array(
	"m_sql" => "(ocu_tipo <> 1) AND (ocu_compensar = 1) AND (ocu_tipo <> 2)"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
						$proto4=array();
$proto4["m_sql"] = "ocu_tipo <> 1";
$proto4["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto4["m_column"]=$obj;
$proto4["m_contained"] = array();
$proto4["m_strCase"] = "<> 1";
$proto4["m_havingmode"] = false;
$proto4["m_inBrackets"] = true;
$proto4["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto4);

			$proto2["m_contained"][]=$obj;
						$proto6=array();
$proto6["m_sql"] = "ocu_compensar = 1";
$proto6["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ocu_compensar",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto6["m_column"]=$obj;
$proto6["m_contained"] = array();
$proto6["m_strCase"] = "= 1";
$proto6["m_havingmode"] = false;
$proto6["m_inBrackets"] = true;
$proto6["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto6);

			$proto2["m_contained"][]=$obj;
						$proto8=array();
$proto8["m_sql"] = "ocu_tipo <> 2";
$proto8["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto8["m_column"]=$obj;
$proto8["m_contained"] = array();
$proto8["m_strCase"] = "<> 2";
$proto8["m_havingmode"] = false;
$proto8["m_inBrackets"] = true;
$proto8["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto8);

			$proto2["m_contained"][]=$obj;
$proto2["m_strCase"] = "";
$proto2["m_havingmode"] = false;
$proto2["m_inBrackets"] = false;
$proto2["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto2);

$proto0["m_where"] = $obj;
$proto10=array();
$proto10["m_sql"] = "";
$proto10["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto10["m_column"]=$obj;
$proto10["m_contained"] = array();
$proto10["m_strCase"] = "";
$proto10["m_havingmode"] = false;
$proto10["m_inBrackets"] = false;
$proto10["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto10);

$proto0["m_having"] = $obj;
$proto0["m_fieldlist"] = array();
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cod",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto12["m_sql"] = "ocu_cod";
$proto12["m_srcTableName"] = "ocurrencias_compensacion";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cod_persona",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto14["m_sql"] = "ocu_cod_persona";
$proto14["m_srcTableName"] = "ocurrencias_compensacion";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto16["m_sql"] = "ocu_fecha_desde";
$proto16["m_srcTableName"] = "ocurrencias_compensacion";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto18["m_sql"] = "ocu_fecha_hasta";
$proto18["m_srcTableName"] = "ocurrencias_compensacion";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto20["m_sql"] = "ocu_hora_desde";
$proto20["m_srcTableName"] = "ocurrencias_compensacion";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto22["m_sql"] = "ocu_hora_hasta";
$proto22["m_srcTableName"] = "ocurrencias_compensacion";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_descripcion",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto24["m_sql"] = "ocu_descripcion";
$proto24["m_srcTableName"] = "ocurrencias_compensacion";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "ocu_descripcion || '-' || TO_CHAR(ocu_fecha_hasta, 'MM/DD/YYYY')"
));

$proto26["m_sql"] = "ocu_descripcion || '-' || TO_CHAR(ocu_fecha_hasta, 'MM/DD/YYYY')";
$proto26["m_srcTableName"] = "ocurrencias_compensacion";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "ocu_descripcion_fecha";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto28["m_sql"] = "ocu_tipo";
$proto28["m_srcTableName"] = "ocurrencias_compensacion";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cantidad_periodo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto30["m_sql"] = "ocu_cantidad_periodo";
$proto30["m_srcTableName"] = "ocurrencias_compensacion";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_periodo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto32["m_sql"] = "ocu_periodo";
$proto32["m_srcTableName"] = "ocurrencias_compensacion";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo_grupo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto34["m_sql"] = "ocu_tipo_grupo";
$proto34["m_srcTableName"] = "ocurrencias_compensacion";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_dias_gastados",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto36["m_sql"] = "ocu_dias_gastados";
$proto36["m_srcTableName"] = "ocurrencias_compensacion";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_sin_horas_extras",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto38["m_sql"] = "ocu_sin_horas_extras";
$proto38["m_srcTableName"] = "ocurrencias_compensacion";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_asueto",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto40["m_sql"] = "ocu_asueto";
$proto40["m_srcTableName"] = "ocurrencias_compensacion";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_compensacion",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto42["m_sql"] = "ocu_horas_compensacion";
$proto42["m_srcTableName"] = "ocurrencias_compensacion";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_compensar",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto44["m_sql"] = "ocu_compensar";
$proto44["m_srcTableName"] = "ocurrencias_compensacion";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_compensa",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto46["m_sql"] = "ocu_compensa";
$proto46["m_srcTableName"] = "ocurrencias_compensacion";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_funcionarios_afectados",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto48["m_sql"] = "ocu_funcionarios_afectados";
$proto48["m_srcTableName"] = "ocurrencias_compensacion";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo_grupo_sede",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto50["m_sql"] = "ocu_tipo_grupo_sede";
$proto50["m_srcTableName"] = "ocurrencias_compensacion";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_estaticas",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto52["m_sql"] = "ocu_horas_estaticas";
$proto52["m_srcTableName"] = "ocurrencias_compensacion";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_extras",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto54["m_sql"] = "ocu_horas_extras";
$proto54["m_srcTableName"] = "ocurrencias_compensacion";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_adicionales",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto56["m_sql"] = "ocu_horas_adicionales";
$proto56["m_srcTableName"] = "ocurrencias_compensacion";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
						$proto58=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_adicionales_100",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto58["m_sql"] = "ocu_horas_adicionales_100";
$proto58["m_srcTableName"] = "ocurrencias_compensacion";
$proto58["m_expr"]=$obj;
$proto58["m_alias"] = "";
$obj = new SQLFieldListItem($proto58);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto60=array();
$proto60["m_link"] = "SQLL_MAIN";
			$proto61=array();
$proto61["m_strName"] = "public.ocurrencias";
$proto61["m_srcTableName"] = "ocurrencias_compensacion";
$proto61["m_columns"] = array();
$proto61["m_columns"][] = "ocu_cod";
$proto61["m_columns"][] = "ocu_cod_persona";
$proto61["m_columns"][] = "ocu_fecha_desde";
$proto61["m_columns"][] = "ocu_fecha_hasta";
$proto61["m_columns"][] = "ocu_hora_desde";
$proto61["m_columns"][] = "ocu_hora_hasta";
$proto61["m_columns"][] = "ocu_dias";
$proto61["m_columns"][] = "ocu_descripcion";
$proto61["m_columns"][] = "ocu_tipo";
$proto61["m_columns"][] = "ocu_cantidad_periodo";
$proto61["m_columns"][] = "ocu_periodo";
$proto61["m_columns"][] = "ocu_tipo_grupo";
$proto61["m_columns"][] = "ocu_tipo_grupo_sede";
$proto61["m_columns"][] = "ocu_funcionarios_afectados";
$proto61["m_columns"][] = "ocu_tipo_grupo_digito";
$proto61["m_columns"][] = "ocu_cod_referencia";
$proto61["m_columns"][] = "ocu_sin_horas_extras";
$proto61["m_columns"][] = "ocu_asueto";
$proto61["m_columns"][] = "ocu_asueto_sin_horas";
$proto61["m_columns"][] = "ocu_asueto_dia_completo";
$proto61["m_columns"][] = "ocu_dias_gastados";
$proto61["m_columns"][] = "ocu_compensar";
$proto61["m_columns"][] = "ocu_horas_compensacion";
$proto61["m_columns"][] = "ocu_compensa";
$proto61["m_columns"][] = "ocu_horas_estaticas";
$proto61["m_columns"][] = "ocu_horas_extras";
$proto61["m_columns"][] = "ocu_horas_adicionales";
$proto61["m_columns"][] = "ocu_horas_adicionales_100";
$proto61["m_columns"][] = "ocu_dia_completo";
$proto61["m_columns"][] = "ocu_usuario";
$proto61["m_columns"][] = "ocu_archivo";
$obj = new SQLTable($proto61);

$proto60["m_table"] = $obj;
$proto60["m_sql"] = "ocurrencias";
$proto60["m_alias"] = "";
$proto60["m_srcTableName"] = "ocurrencias_compensacion";
$proto62=array();
$proto62["m_sql"] = "";
$proto62["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto62["m_column"]=$obj;
$proto62["m_contained"] = array();
$proto62["m_strCase"] = "";
$proto62["m_havingmode"] = false;
$proto62["m_inBrackets"] = false;
$proto62["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto62);

$proto60["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto60);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto64=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "ocurrencias_compensacion"
));

$proto64["m_column"]=$obj;
$proto64["m_bAsc"] = 0;
$proto64["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto64);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="ocurrencias_compensacion";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_ocurrencias_compensacion = createSqlQuery_ocurrencias_compensacion();


	
		;

																								

$tdataocurrencias_compensacion[".sqlquery"] = $queryData_ocurrencias_compensacion;



$tdataocurrencias_compensacion[".hasEvents"] = false;

?>