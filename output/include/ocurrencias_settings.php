<?php
$tdataocurrencias = array();
$tdataocurrencias[".searchableFields"] = array();
$tdataocurrencias[".ShortName"] = "ocurrencias";
$tdataocurrencias[".OwnerID"] = "";
$tdataocurrencias[".OriginalTable"] = "public.ocurrencias";


$tdataocurrencias[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdataocurrencias[".originalPagesByType"] = $tdataocurrencias[".pagesByType"];
$tdataocurrencias[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdataocurrencias[".originalPages"] = $tdataocurrencias[".pages"];
$tdataocurrencias[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdataocurrencias[".originalDefaultPages"] = $tdataocurrencias[".defaultPages"];

//	field labels
$fieldLabelsocurrencias = array();
$fieldToolTipsocurrencias = array();
$pageTitlesocurrencias = array();
$placeHoldersocurrencias = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsocurrencias["Spanish"] = array();
	$fieldToolTipsocurrencias["Spanish"] = array();
	$placeHoldersocurrencias["Spanish"] = array();
	$pageTitlesocurrencias["Spanish"] = array();
	$fieldLabelsocurrencias["Spanish"]["ocu_cod"] = "Ocu Cod";
	$fieldToolTipsocurrencias["Spanish"]["ocu_cod"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_cod"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_cod_persona"] = "Funcionario";
	$fieldToolTipsocurrencias["Spanish"]["ocu_cod_persona"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_cod_persona"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_fecha_desde"] = "Fecha Desde";
	$fieldToolTipsocurrencias["Spanish"]["ocu_fecha_desde"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_fecha_desde"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_fecha_hasta"] = "Fecha Hasta";
	$fieldToolTipsocurrencias["Spanish"]["ocu_fecha_hasta"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_fecha_hasta"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_hora_desde"] = "Hora Desde";
	$fieldToolTipsocurrencias["Spanish"]["ocu_hora_desde"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_hora_desde"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_descripcion"] = "Descripcion";
	$fieldToolTipsocurrencias["Spanish"]["ocu_descripcion"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_descripcion"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_tipo"] = "Tipo";
	$fieldToolTipsocurrencias["Spanish"]["ocu_tipo"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_tipo"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_cantidad_periodo"] = "Cantidad de Días Gastados";
	$fieldToolTipsocurrencias["Spanish"]["ocu_cantidad_periodo"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_cantidad_periodo"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_periodo"] = "Periodo";
	$fieldToolTipsocurrencias["Spanish"]["ocu_periodo"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_periodo"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_tipo_grupo"] = "Grupo";
	$fieldToolTipsocurrencias["Spanish"]["ocu_tipo_grupo"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_tipo_grupo"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_tipo_grupo_sede"] = "Sede";
	$fieldToolTipsocurrencias["Spanish"]["ocu_tipo_grupo_sede"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_tipo_grupo_sede"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_funcionarios_afectados"] = "Funcionarios Afectados";
	$fieldToolTipsocurrencias["Spanish"]["ocu_funcionarios_afectados"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_funcionarios_afectados"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_sin_horas_extras"] = "Sin Horas Extras";
	$fieldToolTipsocurrencias["Spanish"]["ocu_sin_horas_extras"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_sin_horas_extras"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_asueto"] = "Asueto";
	$fieldToolTipsocurrencias["Spanish"]["ocu_asueto"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_asueto"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_asueto_dia_completo"] = "Asueto Dia Completo";
	$fieldToolTipsocurrencias["Spanish"]["ocu_asueto_dia_completo"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_asueto_dia_completo"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_dias_gastados"] = "Dias Gastados";
	$fieldToolTipsocurrencias["Spanish"]["ocu_dias_gastados"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_dias_gastados"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_compensar"] = "Compensar";
	$fieldToolTipsocurrencias["Spanish"]["ocu_compensar"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_compensar"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_horas_compensacion"] = "Horas a Compensar";
	$fieldToolTipsocurrencias["Spanish"]["ocu_horas_compensacion"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_horas_compensacion"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_compensa"] = "Suma para Compensación";
	$fieldToolTipsocurrencias["Spanish"]["ocu_compensa"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_compensa"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_horas_estaticas"] = "Horas Estaticas";
	$fieldToolTipsocurrencias["Spanish"]["ocu_horas_estaticas"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_horas_estaticas"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_horas_extras"] = "Horas Extras";
	$fieldToolTipsocurrencias["Spanish"]["ocu_horas_extras"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_horas_extras"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_horas_adicionales"] = "Horas Adicionales";
	$fieldToolTipsocurrencias["Spanish"]["ocu_horas_adicionales"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_horas_adicionales"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_horas_adicionales_100"] = "Horas Adicionales 100%";
	$fieldToolTipsocurrencias["Spanish"]["ocu_horas_adicionales_100"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_horas_adicionales_100"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_dia_completo"] = "Dia Completo";
	$fieldToolTipsocurrencias["Spanish"]["ocu_dia_completo"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_dia_completo"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_usuario"] = "Usuario";
	$fieldToolTipsocurrencias["Spanish"]["ocu_usuario"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_usuario"] = "";
	$fieldLabelsocurrencias["Spanish"]["mes_desde"] = "Mes Desde";
	$fieldToolTipsocurrencias["Spanish"]["mes_desde"] = "";
	$placeHoldersocurrencias["Spanish"]["mes_desde"] = "";
	$fieldLabelsocurrencias["Spanish"]["mes_hasta"] = "Mes Hasta";
	$fieldToolTipsocurrencias["Spanish"]["mes_hasta"] = "";
	$placeHoldersocurrencias["Spanish"]["mes_hasta"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_archivo"] = "Documento";
	$fieldToolTipsocurrencias["Spanish"]["ocu_archivo"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_archivo"] = "";
	$fieldLabelsocurrencias["Spanish"]["fecha_alta"] = "Fecha Alta";
	$fieldToolTipsocurrencias["Spanish"]["fecha_alta"] = "";
	$placeHoldersocurrencias["Spanish"]["fecha_alta"] = "";
	$fieldLabelsocurrencias["Spanish"]["fecha_modificacion"] = "Fecha Modificacion";
	$fieldToolTipsocurrencias["Spanish"]["fecha_modificacion"] = "";
	$placeHoldersocurrencias["Spanish"]["fecha_modificacion"] = "";
	$fieldLabelsocurrencias["Spanish"]["usuario_alta"] = "Usuario Alta";
	$fieldToolTipsocurrencias["Spanish"]["usuario_alta"] = "";
	$placeHoldersocurrencias["Spanish"]["usuario_alta"] = "";
	$fieldLabelsocurrencias["Spanish"]["usuario_modificacion"] = "Usuario Modificacion";
	$fieldToolTipsocurrencias["Spanish"]["usuario_modificacion"] = "";
	$placeHoldersocurrencias["Spanish"]["usuario_modificacion"] = "";
	$fieldLabelsocurrencias["Spanish"]["ocu_hora_hasta"] = "Hora Hasta";
	$fieldToolTipsocurrencias["Spanish"]["ocu_hora_hasta"] = "";
	$placeHoldersocurrencias["Spanish"]["ocu_hora_hasta"] = "";
	if (count($fieldToolTipsocurrencias["Spanish"]))
		$tdataocurrencias[".isUseToolTips"] = true;
}


	$tdataocurrencias[".NCSearch"] = true;



$tdataocurrencias[".shortTableName"] = "ocurrencias";
$tdataocurrencias[".nSecOptions"] = 0;

$tdataocurrencias[".mainTableOwnerID"] = "";
$tdataocurrencias[".entityType"] = 0;
$tdataocurrencias[".connId"] = "dbtalentos_at_192_168_70_223";


$tdataocurrencias[".strOriginalTableName"] = "public.ocurrencias";

	



$tdataocurrencias[".showAddInPopup"] = false;

$tdataocurrencias[".showEditInPopup"] = false;

$tdataocurrencias[".showViewInPopup"] = false;

$tdataocurrencias[".listAjax"] = false;
//	temporary
//$tdataocurrencias[".listAjax"] = false;

	$tdataocurrencias[".audit"] = true;

	$tdataocurrencias[".locking"] = false;


$pages = $tdataocurrencias[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdataocurrencias[".edit"] = true;
	$tdataocurrencias[".afterEditAction"] = 0;
	$tdataocurrencias[".closePopupAfterEdit"] = 1;
	$tdataocurrencias[".afterEditActionDetTable"] = "public.compensaciones";
}

if( $pages[PAGE_ADD] ) {
$tdataocurrencias[".add"] = true;
$tdataocurrencias[".afterAddAction"] = 0;
$tdataocurrencias[".closePopupAfterAdd"] = 1;
$tdataocurrencias[".afterAddActionDetTable"] = "public.compensaciones";
}

if( $pages[PAGE_LIST] ) {
	$tdataocurrencias[".list"] = true;
}



$tdataocurrencias[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdataocurrencias[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdataocurrencias[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdataocurrencias[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdataocurrencias[".printFriendly"] = true;
}



$tdataocurrencias[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdataocurrencias[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdataocurrencias[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdataocurrencias[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																														

$tdataocurrencias[".ajaxCodeSnippetAdded"] = false;

$tdataocurrencias[".buttonsAdded"] = false;

$tdataocurrencias[".addPageEvents"] = true;

// use timepicker for search panel
$tdataocurrencias[".isUseTimeForSearch"] = true;


$tdataocurrencias[".badgeColor"] = "778899";


$tdataocurrencias[".allSearchFields"] = array();
$tdataocurrencias[".filterFields"] = array();
$tdataocurrencias[".requiredSearchFields"] = array();

$tdataocurrencias[".googleLikeFields"] = array();
$tdataocurrencias[".googleLikeFields"][] = "ocu_cod";
$tdataocurrencias[".googleLikeFields"][] = "ocu_cod_persona";
$tdataocurrencias[".googleLikeFields"][] = "ocu_fecha_desde";
$tdataocurrencias[".googleLikeFields"][] = "ocu_fecha_hasta";
$tdataocurrencias[".googleLikeFields"][] = "ocu_hora_desde";
$tdataocurrencias[".googleLikeFields"][] = "ocu_hora_hasta";
$tdataocurrencias[".googleLikeFields"][] = "mes_desde";
$tdataocurrencias[".googleLikeFields"][] = "mes_hasta";
$tdataocurrencias[".googleLikeFields"][] = "ocu_descripcion";
$tdataocurrencias[".googleLikeFields"][] = "ocu_tipo";
$tdataocurrencias[".googleLikeFields"][] = "ocu_cantidad_periodo";
$tdataocurrencias[".googleLikeFields"][] = "ocu_periodo";
$tdataocurrencias[".googleLikeFields"][] = "ocu_tipo_grupo";
$tdataocurrencias[".googleLikeFields"][] = "ocu_dias_gastados";
$tdataocurrencias[".googleLikeFields"][] = "ocu_sin_horas_extras";
$tdataocurrencias[".googleLikeFields"][] = "ocu_asueto";
$tdataocurrencias[".googleLikeFields"][] = "ocu_asueto_dia_completo";
$tdataocurrencias[".googleLikeFields"][] = "ocu_horas_compensacion";
$tdataocurrencias[".googleLikeFields"][] = "ocu_compensar";
$tdataocurrencias[".googleLikeFields"][] = "ocu_compensa";
$tdataocurrencias[".googleLikeFields"][] = "ocu_funcionarios_afectados";
$tdataocurrencias[".googleLikeFields"][] = "ocu_tipo_grupo_sede";
$tdataocurrencias[".googleLikeFields"][] = "ocu_horas_estaticas";
$tdataocurrencias[".googleLikeFields"][] = "ocu_horas_extras";
$tdataocurrencias[".googleLikeFields"][] = "ocu_horas_adicionales";
$tdataocurrencias[".googleLikeFields"][] = "ocu_horas_adicionales_100";
$tdataocurrencias[".googleLikeFields"][] = "ocu_dia_completo";
$tdataocurrencias[".googleLikeFields"][] = "ocu_usuario";
$tdataocurrencias[".googleLikeFields"][] = "ocu_archivo";
$tdataocurrencias[".googleLikeFields"][] = "fecha_alta";
$tdataocurrencias[".googleLikeFields"][] = "fecha_modificacion";
$tdataocurrencias[".googleLikeFields"][] = "usuario_alta";
$tdataocurrencias[".googleLikeFields"][] = "usuario_modificacion";



$tdataocurrencias[".tableType"] = "list";

$tdataocurrencias[".printerPageOrientation"] = 0;
$tdataocurrencias[".nPrinterPageScale"] = 100;

$tdataocurrencias[".nPrinterSplitRecords"] = 40;

$tdataocurrencias[".geocodingEnabled"] = false;










$tdataocurrencias[".pageSize"] = 20;

$tdataocurrencias[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY 
    \"public\".\"ocurrencias\".ocu_cod DESC";
$tdataocurrencias[".strOrderBy"] = $tstrOrderBy;

$tdataocurrencias[".orderindexes"] = array();
			$tdataocurrencias[".orderindexes"][] = array(1, (0 ? "ASC" : "DESC"), "\"public\".ocurrencias.ocu_cod");


$tdataocurrencias[".sqlHead"] = "SELECT \"public\".\"ocurrencias\".ocu_cod,      \"public\".\"ocurrencias\".ocu_cod_persona,      \"public\".\"ocurrencias\".ocu_fecha_desde,      \"public\".\"ocurrencias\".ocu_fecha_hasta,      \"public\".\"ocurrencias\".ocu_hora_desde,      \"public\".\"ocurrencias\".ocu_hora_hasta,      (EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text, 2, '0')::text)::int - 1 AS mes_desde,      (EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text, 2, '0')::text)::int + 1 AS mes_hasta,      \"public\".\"ocurrencias\".ocu_descripcion,      \"public\".\"ocurrencias\".ocu_tipo,      \"public\".\"ocurrencias\".ocu_cantidad_periodo,      \"public\".\"ocurrencias\".ocu_periodo,      \"public\".\"ocurrencias\".ocu_tipo_grupo,      \"public\".\"ocurrencias\".ocu_dias_gastados,      \"public\".\"ocurrencias\".ocu_sin_horas_extras,      \"public\".\"ocurrencias\".ocu_asueto,      \"public\".\"ocurrencias\".ocu_asueto_dia_completo,      \"public\".\"ocurrencias\".ocu_horas_compensacion,      \"public\".\"ocurrencias\".ocu_compensar,      \"public\".\"ocurrencias\".ocu_compensa,      \"public\".\"ocurrencias\".ocu_funcionarios_afectados,      \"public\".\"ocurrencias\".ocu_tipo_grupo_sede,      \"public\".\"ocurrencias\".ocu_horas_estaticas,      \"public\".\"ocurrencias\".ocu_horas_extras,      \"public\".\"ocurrencias\".ocu_horas_adicionales,      \"public\".\"ocurrencias\".ocu_horas_adicionales_100,      \"public\".\"ocurrencias\".ocu_dia_completo,      \"public\".\"ocurrencias\".ocu_usuario,      \"public\".\"ocurrencias\".ocu_archivo,      MAX(to_char(a_add.datetime, 'DD/MM/YYYY HH24:MI:SS')) AS fecha_alta,      MAX(to_char(a_edit.datetime, 'DD/MM/YYYY HH24:MI:SS')) AS fecha_modificacion,      MAX(CONCAT(u_add.usu_usuario, ' - ', u_add.usu_nombre)) AS usuario_alta,      MAX(CONCAT(u_edit.usu_usuario, ' - ', u_edit.usu_nombre)) AS usuario_modificacion";
$tdataocurrencias[".sqlFrom"] = "FROM       \"public\".\"ocurrencias\"  LEFT JOIN (      SELECT           datetime,          ip,          \"user\",          CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int) AS ocu_cod_add      FROM           siap_auditoria_audit      WHERE           \"action\" = 'add'  ) a_add ON \"public\".\"ocurrencias\".ocu_cod = a_add.ocu_cod_add  LEFT JOIN (      SELECT           datetime,          ip,          \"user\",          CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int) AS ocu_cod_edit      FROM           siap_auditoria_audit      WHERE           \"action\" = 'edit'  ) a_edit ON \"public\".\"ocurrencias\".ocu_cod = a_edit.ocu_cod_edit  LEFT JOIN usuarios u_add ON a_add.\"user\" = u_add.usu_usuario  LEFT JOIN usuarios u_edit ON a_edit.\"user\" = u_edit.usu_usuario";
$tdataocurrencias[".sqlWhereExpr"] = "(\"public\".\"ocurrencias\".ocu_tipo <> 1)       AND (\"public\".\"ocurrencias\".ocu_tipo <> 2)";
$tdataocurrencias[".sqlTail"] = "";

//fill array of tabs for list page
$arrGridTabs = array();
$arrGridTabs[] = array(
	'tabId' => "",
	'name' => "All data",
	'nameType' => 'Text',
	'where' => "",
	'showRowCount' => 0,
	'hideEmpty' => 0,
);
$tdataocurrencias[".arrGridTabs"] = $arrGridTabs;









//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataocurrencias[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataocurrencias[".arrGroupsPerPage"] = $arrGPP;

$tdataocurrencias[".highlightSearchResults"] = true;

$tableKeysocurrencias = array();
$tableKeysocurrencias[] = "ocu_cod";
$tdataocurrencias[".Keys"] = $tableKeysocurrencias;


$tdataocurrencias[".hideMobileList"] = array();




//	ocu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "ocu_cod";
	$fdata["GoodName"] = "ocu_cod";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "ocu_cod";

		$fdata["sourceSingle"] = "ocu_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_cod";

	
	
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


	$tdataocurrencias["ocu_cod"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_cod";
//	ocu_cod_persona
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "ocu_cod_persona";
	$fdata["GoodName"] = "ocu_cod_persona";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_cod_persona");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_cod_persona";

		$fdata["sourceSingle"] = "ocu_cod_persona";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_cod_persona";

	
	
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


		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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


	$tdataocurrencias["ocu_cod_persona"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_cod_persona";
//	ocu_fecha_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "ocu_fecha_desde";
	$fdata["GoodName"] = "ocu_fecha_desde";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_fecha_desde");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "ocu_fecha_desde";

		$fdata["sourceSingle"] = "ocu_fecha_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_fecha_desde";

	
	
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

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 5;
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


	$tdataocurrencias["ocu_fecha_desde"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_fecha_desde";
//	ocu_fecha_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "ocu_fecha_hasta";
	$fdata["GoodName"] = "ocu_fecha_hasta";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_fecha_hasta");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "ocu_fecha_hasta";

		$fdata["sourceSingle"] = "ocu_fecha_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_fecha_hasta";

	
	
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

	
		$edata["weekdayMessage"] = array("message" => "Invalid week day", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
		$edata["DateEditType"] = 5;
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


	$tdataocurrencias["ocu_fecha_hasta"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_fecha_hasta";
//	ocu_hora_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "ocu_hora_desde";
	$fdata["GoodName"] = "ocu_hora_desde";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_hora_desde");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_hora_desde";

		$fdata["sourceSingle"] = "ocu_hora_desde";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_hora_desde";

	
	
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


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 1,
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


	$tdataocurrencias["ocu_hora_desde"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_hora_desde";
//	ocu_hora_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "ocu_hora_hasta";
	$fdata["GoodName"] = "ocu_hora_hasta";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_hora_hasta");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_hora_hasta";

		$fdata["sourceSingle"] = "ocu_hora_hasta";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_hora_hasta";

	
	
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


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
		$edata["EditParams"] = "";
		
		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
//	End validation

	
			
				$hours = 24;
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 1,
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


	$tdataocurrencias["ocu_hora_hasta"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_hora_hasta";
//	mes_desde
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "mes_desde";
	$fdata["GoodName"] = "mes_desde";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","mes_desde");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "mes_desde";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "(EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text, 2, '0')::text)::int - 1";

	
	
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


	$tdataocurrencias["mes_desde"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "mes_desde";
//	mes_hasta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "mes_hasta";
	$fdata["GoodName"] = "mes_hasta";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","mes_hasta");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "mes_hasta";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "(EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text, 2, '0')::text)::int + 1";

	
	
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


	$tdataocurrencias["mes_hasta"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "mes_hasta";
//	ocu_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "ocu_descripcion";
	$fdata["GoodName"] = "ocu_descripcion";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_descripcion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_descripcion";

		$fdata["sourceSingle"] = "ocu_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_descripcion";

	
	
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


	$tdataocurrencias["ocu_descripcion"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_descripcion";
//	ocu_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "ocu_tipo";
	$fdata["GoodName"] = "ocu_tipo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_tipo";

		$fdata["sourceSingle"] = "ocu_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_tipo";

	
	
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
	$edata["LookupTable"] = "public.tipos_ocurrencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tip_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tip_descripcion";

				$edata["LookupWhereCode"] = true;


	
	$edata["LookupOrderBy"] = "tip_cod";

	
	
	
	

	
	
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


	$tdataocurrencias["ocu_tipo"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_tipo";
//	ocu_cantidad_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "ocu_cantidad_periodo";
	$fdata["GoodName"] = "ocu_cantidad_periodo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_cantidad_periodo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_cantidad_periodo";

		$fdata["sourceSingle"] = "ocu_cantidad_periodo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_cantidad_periodo";

	
	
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


	$tdataocurrencias["ocu_cantidad_periodo"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_cantidad_periodo";
//	ocu_periodo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "ocu_periodo";
	$fdata["GoodName"] = "ocu_periodo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_periodo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_periodo";

		$fdata["sourceSingle"] = "ocu_periodo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_periodo";

	
	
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


	$tdataocurrencias["ocu_periodo"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_periodo";
//	ocu_tipo_grupo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "ocu_tipo_grupo";
	$fdata["GoodName"] = "ocu_tipo_grupo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_tipo_grupo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_tipo_grupo";

		$fdata["sourceSingle"] = "ocu_tipo_grupo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_tipo_grupo";

	
	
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
	$edata["LookupTable"] = "public.referenciales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 4;

		$edata["HorizontalLookup"] = true;

		
	$edata["LinkField"] = "ref_valor";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "ref_descripcion";

				$edata["LookupWhereCode"] = true;


	
	$edata["LookupOrderBy"] = "ref_descripcion";

	
	
	
	

	
	
	
// End Lookup Settings


		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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


	$tdataocurrencias["ocu_tipo_grupo"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_tipo_grupo";
//	ocu_dias_gastados
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "ocu_dias_gastados";
	$fdata["GoodName"] = "ocu_dias_gastados";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_dias_gastados");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ocu_dias_gastados";

		$fdata["sourceSingle"] = "ocu_dias_gastados";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_dias_gastados";

	
	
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


	$tdataocurrencias["ocu_dias_gastados"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_dias_gastados";
//	ocu_sin_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "ocu_sin_horas_extras";
	$fdata["GoodName"] = "ocu_sin_horas_extras";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_sin_horas_extras");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_sin_horas_extras";

		$fdata["sourceSingle"] = "ocu_sin_horas_extras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_sin_horas_extras";

	
	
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


	$tdataocurrencias["ocu_sin_horas_extras"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_sin_horas_extras";
//	ocu_asueto
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "ocu_asueto";
	$fdata["GoodName"] = "ocu_asueto";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_asueto");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_asueto";

		$fdata["sourceSingle"] = "ocu_asueto";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_asueto";

	
	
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


	$tdataocurrencias["ocu_asueto"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_asueto";
//	ocu_asueto_dia_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "ocu_asueto_dia_completo";
	$fdata["GoodName"] = "ocu_asueto_dia_completo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_asueto_dia_completo");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_asueto_dia_completo";

		$fdata["sourceSingle"] = "ocu_asueto_dia_completo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_asueto_dia_completo";

	
	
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


	$tdataocurrencias["ocu_asueto_dia_completo"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_asueto_dia_completo";
//	ocu_horas_compensacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "ocu_horas_compensacion";
	$fdata["GoodName"] = "ocu_horas_compensacion";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_horas_compensacion");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_compensacion";

		$fdata["sourceSingle"] = "ocu_horas_compensacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_horas_compensacion";

	
	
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
	$edata["FormatTimeAttrs"] = array("useTimePicker" => 1,
									  "hours" => $hours,
									  "minutes" => 1,
									  "showSeconds" => 1);

	
	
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


	$tdataocurrencias["ocu_horas_compensacion"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_horas_compensacion";
//	ocu_compensar
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "ocu_compensar";
	$fdata["GoodName"] = "ocu_compensar";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_compensar");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_compensar";

		$fdata["sourceSingle"] = "ocu_compensar";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_compensar";

	
	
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


	$tdataocurrencias["ocu_compensar"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_compensar";
//	ocu_compensa
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "ocu_compensa";
	$fdata["GoodName"] = "ocu_compensa";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_compensa");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_compensa";

		$fdata["sourceSingle"] = "ocu_compensa";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_compensa";

	
	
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


	$tdataocurrencias["ocu_compensa"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_compensa";
//	ocu_funcionarios_afectados
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "ocu_funcionarios_afectados";
	$fdata["GoodName"] = "ocu_funcionarios_afectados";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_funcionarios_afectados");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_funcionarios_afectados";

		$fdata["sourceSingle"] = "ocu_funcionarios_afectados";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_funcionarios_afectados";

	
	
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
	$edata["LookupTable"] = "funcionarios";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "concat";

	

	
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


	$tdataocurrencias["ocu_funcionarios_afectados"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_funcionarios_afectados";
//	ocu_tipo_grupo_sede
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "ocu_tipo_grupo_sede";
	$fdata["GoodName"] = "ocu_tipo_grupo_sede";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_tipo_grupo_sede");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_tipo_grupo_sede";

		$fdata["sourceSingle"] = "ocu_tipo_grupo_sede";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_tipo_grupo_sede";

	
	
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

	

	
	$edata["LookupOrderBy"] = "sed_cod";

	
	
	
	

	
	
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


	$tdataocurrencias["ocu_tipo_grupo_sede"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_tipo_grupo_sede";
//	ocu_horas_estaticas
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "ocu_horas_estaticas";
	$fdata["GoodName"] = "ocu_horas_estaticas";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_horas_estaticas");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_horas_estaticas";

		$fdata["sourceSingle"] = "ocu_horas_estaticas";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_horas_estaticas";

	
	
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


	$tdataocurrencias["ocu_horas_estaticas"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_horas_estaticas";
//	ocu_horas_extras
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "ocu_horas_extras";
	$fdata["GoodName"] = "ocu_horas_extras";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_horas_extras");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_extras";

		$fdata["sourceSingle"] = "ocu_horas_extras";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_horas_extras";

	
	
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


	$tdataocurrencias["ocu_horas_extras"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_horas_extras";
//	ocu_horas_adicionales
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "ocu_horas_adicionales";
	$fdata["GoodName"] = "ocu_horas_adicionales";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_horas_adicionales");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_adicionales";

		$fdata["sourceSingle"] = "ocu_horas_adicionales";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_horas_adicionales";

	
	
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


	$tdataocurrencias["ocu_horas_adicionales"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_horas_adicionales";
//	ocu_horas_adicionales_100
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "ocu_horas_adicionales_100";
	$fdata["GoodName"] = "ocu_horas_adicionales_100";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_horas_adicionales_100");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "ocu_horas_adicionales_100";

		$fdata["sourceSingle"] = "ocu_horas_adicionales_100";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_horas_adicionales_100";

	
	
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


	$tdataocurrencias["ocu_horas_adicionales_100"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_horas_adicionales_100";
//	ocu_dia_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "ocu_dia_completo";
	$fdata["GoodName"] = "ocu_dia_completo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_dia_completo");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "ocu_dia_completo";

		$fdata["sourceSingle"] = "ocu_dia_completo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_dia_completo";

	
	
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


	$tdataocurrencias["ocu_dia_completo"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_dia_completo";
//	ocu_usuario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "ocu_usuario";
	$fdata["GoodName"] = "ocu_usuario";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_usuario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "ocu_usuario";

		$fdata["sourceSingle"] = "ocu_usuario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_usuario";

	
	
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


	$tdataocurrencias["ocu_usuario"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_usuario";
//	ocu_archivo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "ocu_archivo";
	$fdata["GoodName"] = "ocu_archivo";
	$fdata["ownerTable"] = "public.ocurrencias";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","ocu_archivo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "ocu_archivo";

		$fdata["sourceSingle"] = "ocu_archivo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "\"public\".\"ocurrencias\".ocu_archivo";

		$fdata["DeleteAssociatedFile"] = true;

	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Document Download");

	
	
	
								$vdata["ShowIcon"] = true;
				
	
	
	
	
	
	
	
	
	
	
	
	
		$vdata["truncateText"] = true;
	$vdata["NumberOfChars"] = 80;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Document upload");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 0;

		$edata["maxFileSize"] = 10000;

		$edata["maxTotalFilesSize"] = 10000;

	
	
	
	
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
		$fdata["filterTotalFields"] = "ocu_cod";
		$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

		$fdata["filterBy"] = 0;

	

	
	
//end of Filters settings


	$tdataocurrencias["ocu_archivo"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "ocu_archivo";
//	fecha_alta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 30;
	$fdata["strName"] = "fecha_alta";
	$fdata["GoodName"] = "fecha_alta";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","fecha_alta");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "fecha_alta";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "MAX(to_char(a_add.datetime, 'DD/MM/YYYY HH24:MI:SS'))";

	
	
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


	$tdataocurrencias["fecha_alta"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "fecha_alta";
//	fecha_modificacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 31;
	$fdata["strName"] = "fecha_modificacion";
	$fdata["GoodName"] = "fecha_modificacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","fecha_modificacion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "fecha_modificacion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "MAX(to_char(a_edit.datetime, 'DD/MM/YYYY HH24:MI:SS'))";

	
	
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


	$tdataocurrencias["fecha_modificacion"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "fecha_modificacion";
//	usuario_alta
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 32;
	$fdata["strName"] = "usuario_alta";
	$fdata["GoodName"] = "usuario_alta";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","usuario_alta");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "usuario_alta";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "MAX(CONCAT(u_add.usu_usuario, ' - ', u_add.usu_nombre))";

	
	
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


	$tdataocurrencias["usuario_alta"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "usuario_alta";
//	usuario_modificacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 33;
	$fdata["strName"] = "usuario_modificacion";
	$fdata["GoodName"] = "usuario_modificacion";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_ocurrencias","usuario_modificacion");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "usuario_modificacion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "MAX(CONCAT(u_edit.usu_usuario, ' - ', u_edit.usu_nombre))";

	
	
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


	$tdataocurrencias["usuario_modificacion"] = $fdata;
		$tdataocurrencias[".searchableFields"][] = "usuario_modificacion";


$tables_data["public.ocurrencias"]=&$tdataocurrencias;
$field_labels["public_ocurrencias"] = &$fieldLabelsocurrencias;
$fieldToolTips["public_ocurrencias"] = &$fieldToolTipsocurrencias;
$placeHolders["public_ocurrencias"] = &$placeHoldersocurrencias;
$page_titles["public_ocurrencias"] = &$pageTitlesocurrencias;


changeTextControlsToDate( "public.ocurrencias" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.ocurrencias"] = array();
//	public.compensaciones
	
	

		$dIndex = 0;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.compensaciones";
		$detailsParam["dOriginalTable"] = "public.compensaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "compensaciones";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_compensaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.ocurrencias"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.ocurrencias"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.ocurrencias"][$dIndex]["masterKeys"][]="ocu_cod";

				$detailsTablesData["public.ocurrencias"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.ocurrencias"][$dIndex]["detailKeys"][]="com_cod_ocurrencia";
//	public.detalle_ocurrencias
	
	

		$dIndex = 1;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.detalle_ocurrencias";
		$detailsParam["dOriginalTable"] = "public.detalle_ocurrencias";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "detalle_ocurrencias";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_detalle_ocurrencias");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.ocurrencias"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.ocurrencias"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.ocurrencias"][$dIndex]["masterKeys"][]="ocu_cod";

				$detailsTablesData["public.ocurrencias"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.ocurrencias"][$dIndex]["detailKeys"][]="det_cod_ocurrencia";
//	public.generar_compensaciones
	
	

		$dIndex = 2;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.generar_compensaciones";
		$detailsParam["dOriginalTable"] = "public.generar_compensaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "generar_compensaciones";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_generar_compensaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.ocurrencias"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.ocurrencias"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.ocurrencias"][$dIndex]["masterKeys"][]="ocu_cod";

				$detailsTablesData["public.ocurrencias"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.ocurrencias"][$dIndex]["detailKeys"][]="gen_cod_ocurrencia";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.ocurrencias"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.compensaciones_completas";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.compensaciones_completas";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "compensaciones_completas";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.ocurrencias"][0] = $masterParams;
				$masterTablesData["public.ocurrencias"][0]["masterKeys"] = array();
	$masterTablesData["public.ocurrencias"][0]["masterKeys"][]="com_cod_ocurrencia";
				$masterTablesData["public.ocurrencias"][0]["detailKeys"] = array();
	$masterTablesData["public.ocurrencias"][0]["detailKeys"][]="ocu_cod";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_ocurrencias()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "\"public\".\"ocurrencias\".ocu_cod,      \"public\".\"ocurrencias\".ocu_cod_persona,      \"public\".\"ocurrencias\".ocu_fecha_desde,      \"public\".\"ocurrencias\".ocu_fecha_hasta,      \"public\".\"ocurrencias\".ocu_hora_desde,      \"public\".\"ocurrencias\".ocu_hora_hasta,      (EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text, 2, '0')::text)::int - 1 AS mes_desde,      (EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text, 2, '0')::text)::int + 1 AS mes_hasta,      \"public\".\"ocurrencias\".ocu_descripcion,      \"public\".\"ocurrencias\".ocu_tipo,      \"public\".\"ocurrencias\".ocu_cantidad_periodo,      \"public\".\"ocurrencias\".ocu_periodo,      \"public\".\"ocurrencias\".ocu_tipo_grupo,      \"public\".\"ocurrencias\".ocu_dias_gastados,      \"public\".\"ocurrencias\".ocu_sin_horas_extras,      \"public\".\"ocurrencias\".ocu_asueto,      \"public\".\"ocurrencias\".ocu_asueto_dia_completo,      \"public\".\"ocurrencias\".ocu_horas_compensacion,      \"public\".\"ocurrencias\".ocu_compensar,      \"public\".\"ocurrencias\".ocu_compensa,      \"public\".\"ocurrencias\".ocu_funcionarios_afectados,      \"public\".\"ocurrencias\".ocu_tipo_grupo_sede,      \"public\".\"ocurrencias\".ocu_horas_estaticas,      \"public\".\"ocurrencias\".ocu_horas_extras,      \"public\".\"ocurrencias\".ocu_horas_adicionales,      \"public\".\"ocurrencias\".ocu_horas_adicionales_100,      \"public\".\"ocurrencias\".ocu_dia_completo,      \"public\".\"ocurrencias\".ocu_usuario,      \"public\".\"ocurrencias\".ocu_archivo,      MAX(to_char(a_add.datetime, 'DD/MM/YYYY HH24:MI:SS')) AS fecha_alta,      MAX(to_char(a_edit.datetime, 'DD/MM/YYYY HH24:MI:SS')) AS fecha_modificacion,      MAX(CONCAT(u_add.usu_usuario, ' - ', u_add.usu_nombre)) AS usuario_alta,      MAX(CONCAT(u_edit.usu_usuario, ' - ', u_edit.usu_nombre)) AS usuario_modificacion";
$proto0["m_strFrom"] = "FROM       \"public\".\"ocurrencias\"  LEFT JOIN (      SELECT           datetime,          ip,          \"user\",          CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int) AS ocu_cod_add      FROM           siap_auditoria_audit      WHERE           \"action\" = 'add'  ) a_add ON \"public\".\"ocurrencias\".ocu_cod = a_add.ocu_cod_add  LEFT JOIN (      SELECT           datetime,          ip,          \"user\",          CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int) AS ocu_cod_edit      FROM           siap_auditoria_audit      WHERE           \"action\" = 'edit'  ) a_edit ON \"public\".\"ocurrencias\".ocu_cod = a_edit.ocu_cod_edit  LEFT JOIN usuarios u_add ON a_add.\"user\" = u_add.usu_usuario  LEFT JOIN usuarios u_edit ON a_edit.\"user\" = u_edit.usu_usuario";
$proto0["m_strWhere"] = "(\"public\".\"ocurrencias\".ocu_tipo <> 1)       AND (\"public\".\"ocurrencias\".ocu_tipo <> 2)";
$proto0["m_strOrderBy"] = "ORDER BY       \"public\".\"ocurrencias\".ocu_cod DESC";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "(\"public\".\"ocurrencias\".ocu_tipo <> 1)       AND (\"public\".\"ocurrencias\".ocu_tipo <> 2)";
$proto2["m_uniontype"] = "SQLL_AND";
	$obj = new SQLNonParsed(array(
	"m_sql" => "(\"public\".\"ocurrencias\".ocu_tipo <> 1)       AND (\"public\".\"ocurrencias\".ocu_tipo <> 2)"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
						$proto4=array();
$proto4["m_sql"] = "\"public\".\"ocurrencias\".ocu_tipo <> 1";
$proto4["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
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
$proto6["m_sql"] = "\"public\".\"ocurrencias\".ocu_tipo <> 2";
$proto6["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto6["m_column"]=$obj;
$proto6["m_contained"] = array();
$proto6["m_strCase"] = "<> 2";
$proto6["m_havingmode"] = false;
$proto6["m_inBrackets"] = true;
$proto6["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto6);

			$proto2["m_contained"][]=$obj;
$proto2["m_strCase"] = "";
$proto2["m_havingmode"] = false;
$proto2["m_inBrackets"] = false;
$proto2["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto2);

$proto0["m_where"] = $obj;
$proto8=array();
$proto8["m_sql"] = "";
$proto8["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto8["m_column"]=$obj;
$proto8["m_contained"] = array();
$proto8["m_strCase"] = "";
$proto8["m_havingmode"] = false;
$proto8["m_inBrackets"] = false;
$proto8["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto8);

$proto0["m_having"] = $obj;
$proto0["m_fieldlist"] = array();
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cod",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto10["m_sql"] = "\"public\".\"ocurrencias\".ocu_cod";
$proto10["m_srcTableName"] = "public.ocurrencias";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cod_persona",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto12["m_sql"] = "\"public\".\"ocurrencias\".ocu_cod_persona";
$proto12["m_srcTableName"] = "public.ocurrencias";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto14["m_sql"] = "\"public\".\"ocurrencias\".ocu_fecha_desde";
$proto14["m_srcTableName"] = "public.ocurrencias";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto16["m_sql"] = "\"public\".\"ocurrencias\".ocu_fecha_hasta";
$proto16["m_srcTableName"] = "public.ocurrencias";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto18["m_sql"] = "\"public\".\"ocurrencias\".ocu_hora_desde";
$proto18["m_srcTableName"] = "public.ocurrencias";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_hora_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto20["m_sql"] = "\"public\".\"ocurrencias\".ocu_hora_hasta";
$proto20["m_srcTableName"] = "public.ocurrencias";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "(EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text, 2, '0')::text)::int - 1"
));

$proto22["m_sql"] = "(EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_hasta, \"public\".\"ocurrencias\".ocu_fecha_desde))::text, 2, '0')::text)::int - 1";
$proto22["m_srcTableName"] = "public.ocurrencias";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "mes_desde";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "(EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text, 2, '0')::text)::int + 1"
));

$proto24["m_sql"] = "(EXTRACT(YEAR FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text || LPAD(EXTRACT(MONTH FROM COALESCE(\"public\".\"ocurrencias\".ocu_fecha_desde, \"public\".\"ocurrencias\".ocu_fecha_hasta))::text, 2, '0')::text)::int + 1";
$proto24["m_srcTableName"] = "public.ocurrencias";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "mes_hasta";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_descripcion",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto26["m_sql"] = "\"public\".\"ocurrencias\".ocu_descripcion";
$proto26["m_srcTableName"] = "public.ocurrencias";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto28["m_sql"] = "\"public\".\"ocurrencias\".ocu_tipo";
$proto28["m_srcTableName"] = "public.ocurrencias";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_cantidad_periodo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto30["m_sql"] = "\"public\".\"ocurrencias\".ocu_cantidad_periodo";
$proto30["m_srcTableName"] = "public.ocurrencias";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_periodo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto32["m_sql"] = "\"public\".\"ocurrencias\".ocu_periodo";
$proto32["m_srcTableName"] = "public.ocurrencias";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo_grupo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto34["m_sql"] = "\"public\".\"ocurrencias\".ocu_tipo_grupo";
$proto34["m_srcTableName"] = "public.ocurrencias";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_dias_gastados",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto36["m_sql"] = "\"public\".\"ocurrencias\".ocu_dias_gastados";
$proto36["m_srcTableName"] = "public.ocurrencias";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_sin_horas_extras",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto38["m_sql"] = "\"public\".\"ocurrencias\".ocu_sin_horas_extras";
$proto38["m_srcTableName"] = "public.ocurrencias";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_asueto",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto40["m_sql"] = "\"public\".\"ocurrencias\".ocu_asueto";
$proto40["m_srcTableName"] = "public.ocurrencias";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_asueto_dia_completo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto42["m_sql"] = "\"public\".\"ocurrencias\".ocu_asueto_dia_completo";
$proto42["m_srcTableName"] = "public.ocurrencias";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_compensacion",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto44["m_sql"] = "\"public\".\"ocurrencias\".ocu_horas_compensacion";
$proto44["m_srcTableName"] = "public.ocurrencias";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_compensar",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto46["m_sql"] = "\"public\".\"ocurrencias\".ocu_compensar";
$proto46["m_srcTableName"] = "public.ocurrencias";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_compensa",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto48["m_sql"] = "\"public\".\"ocurrencias\".ocu_compensa";
$proto48["m_srcTableName"] = "public.ocurrencias";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_funcionarios_afectados",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto50["m_sql"] = "\"public\".\"ocurrencias\".ocu_funcionarios_afectados";
$proto50["m_srcTableName"] = "public.ocurrencias";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_tipo_grupo_sede",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto52["m_sql"] = "\"public\".\"ocurrencias\".ocu_tipo_grupo_sede";
$proto52["m_srcTableName"] = "public.ocurrencias";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_estaticas",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto54["m_sql"] = "\"public\".\"ocurrencias\".ocu_horas_estaticas";
$proto54["m_srcTableName"] = "public.ocurrencias";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_extras",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto56["m_sql"] = "\"public\".\"ocurrencias\".ocu_horas_extras";
$proto56["m_srcTableName"] = "public.ocurrencias";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
						$proto58=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_adicionales",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto58["m_sql"] = "\"public\".\"ocurrencias\".ocu_horas_adicionales";
$proto58["m_srcTableName"] = "public.ocurrencias";
$proto58["m_expr"]=$obj;
$proto58["m_alias"] = "";
$obj = new SQLFieldListItem($proto58);

$proto0["m_fieldlist"][]=$obj;
						$proto60=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_horas_adicionales_100",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto60["m_sql"] = "\"public\".\"ocurrencias\".ocu_horas_adicionales_100";
$proto60["m_srcTableName"] = "public.ocurrencias";
$proto60["m_expr"]=$obj;
$proto60["m_alias"] = "";
$obj = new SQLFieldListItem($proto60);

$proto0["m_fieldlist"][]=$obj;
						$proto62=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_dia_completo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto62["m_sql"] = "\"public\".\"ocurrencias\".ocu_dia_completo";
$proto62["m_srcTableName"] = "public.ocurrencias";
$proto62["m_expr"]=$obj;
$proto62["m_alias"] = "";
$obj = new SQLFieldListItem($proto62);

$proto0["m_fieldlist"][]=$obj;
						$proto64=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_usuario",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto64["m_sql"] = "\"public\".\"ocurrencias\".ocu_usuario";
$proto64["m_srcTableName"] = "public.ocurrencias";
$proto64["m_expr"]=$obj;
$proto64["m_alias"] = "";
$obj = new SQLFieldListItem($proto64);

$proto0["m_fieldlist"][]=$obj;
						$proto66=array();
			$obj = new SQLField(array(
	"m_strName" => "ocu_archivo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto66["m_sql"] = "\"public\".\"ocurrencias\".ocu_archivo";
$proto66["m_srcTableName"] = "public.ocurrencias";
$proto66["m_expr"]=$obj;
$proto66["m_alias"] = "";
$obj = new SQLFieldListItem($proto66);

$proto0["m_fieldlist"][]=$obj;
						$proto68=array();
			$proto69=array();
$proto69["m_functiontype"] = "SQLF_MAX";
$proto69["m_arguments"] = array();
						$proto70=array();
$proto70["m_functiontype"] = "SQLF_CUSTOM";
$proto70["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "a_add.datetime"
));

$proto70["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "'DD/MM/YYYY HH24:MI:SS'"
));

$proto70["m_arguments"][]=$obj;
$proto70["m_strFunctionName"] = "to_char";
$obj = new SQLFunctionCall($proto70);

$proto69["m_arguments"][]=$obj;
$proto69["m_strFunctionName"] = "MAX";
$obj = new SQLFunctionCall($proto69);

$proto68["m_sql"] = "MAX(to_char(a_add.datetime, 'DD/MM/YYYY HH24:MI:SS'))";
$proto68["m_srcTableName"] = "public.ocurrencias";
$proto68["m_expr"]=$obj;
$proto68["m_alias"] = "fecha_alta";
$obj = new SQLFieldListItem($proto68);

$proto0["m_fieldlist"][]=$obj;
						$proto73=array();
			$proto74=array();
$proto74["m_functiontype"] = "SQLF_MAX";
$proto74["m_arguments"] = array();
						$proto75=array();
$proto75["m_functiontype"] = "SQLF_CUSTOM";
$proto75["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "a_edit.datetime"
));

$proto75["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "'DD/MM/YYYY HH24:MI:SS'"
));

$proto75["m_arguments"][]=$obj;
$proto75["m_strFunctionName"] = "to_char";
$obj = new SQLFunctionCall($proto75);

$proto74["m_arguments"][]=$obj;
$proto74["m_strFunctionName"] = "MAX";
$obj = new SQLFunctionCall($proto74);

$proto73["m_sql"] = "MAX(to_char(a_edit.datetime, 'DD/MM/YYYY HH24:MI:SS'))";
$proto73["m_srcTableName"] = "public.ocurrencias";
$proto73["m_expr"]=$obj;
$proto73["m_alias"] = "fecha_modificacion";
$obj = new SQLFieldListItem($proto73);

$proto0["m_fieldlist"][]=$obj;
						$proto78=array();
			$proto79=array();
$proto79["m_functiontype"] = "SQLF_MAX";
$proto79["m_arguments"] = array();
						$proto80=array();
$proto80["m_functiontype"] = "SQLF_CUSTOM";
$proto80["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "u_add.usu_usuario"
));

$proto80["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "' - '"
));

$proto80["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "u_add.usu_nombre"
));

$proto80["m_arguments"][]=$obj;
$proto80["m_strFunctionName"] = "CONCAT";
$obj = new SQLFunctionCall($proto80);

$proto79["m_arguments"][]=$obj;
$proto79["m_strFunctionName"] = "MAX";
$obj = new SQLFunctionCall($proto79);

$proto78["m_sql"] = "MAX(CONCAT(u_add.usu_usuario, ' - ', u_add.usu_nombre))";
$proto78["m_srcTableName"] = "public.ocurrencias";
$proto78["m_expr"]=$obj;
$proto78["m_alias"] = "usuario_alta";
$obj = new SQLFieldListItem($proto78);

$proto0["m_fieldlist"][]=$obj;
						$proto84=array();
			$proto85=array();
$proto85["m_functiontype"] = "SQLF_MAX";
$proto85["m_arguments"] = array();
						$proto86=array();
$proto86["m_functiontype"] = "SQLF_CUSTOM";
$proto86["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "u_edit.usu_usuario"
));

$proto86["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "' - '"
));

$proto86["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "u_edit.usu_nombre"
));

$proto86["m_arguments"][]=$obj;
$proto86["m_strFunctionName"] = "CONCAT";
$obj = new SQLFunctionCall($proto86);

$proto85["m_arguments"][]=$obj;
$proto85["m_strFunctionName"] = "MAX";
$obj = new SQLFunctionCall($proto85);

$proto84["m_sql"] = "MAX(CONCAT(u_edit.usu_usuario, ' - ', u_edit.usu_nombre))";
$proto84["m_srcTableName"] = "public.ocurrencias";
$proto84["m_expr"]=$obj;
$proto84["m_alias"] = "usuario_modificacion";
$obj = new SQLFieldListItem($proto84);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto90=array();
$proto90["m_link"] = "SQLL_MAIN";
			$proto91=array();
$proto91["m_strName"] = "public.ocurrencias";
$proto91["m_srcTableName"] = "public.ocurrencias";
$proto91["m_columns"] = array();
$proto91["m_columns"][] = "ocu_cod";
$proto91["m_columns"][] = "ocu_cod_persona";
$proto91["m_columns"][] = "ocu_fecha_desde";
$proto91["m_columns"][] = "ocu_fecha_hasta";
$proto91["m_columns"][] = "ocu_hora_desde";
$proto91["m_columns"][] = "ocu_hora_hasta";
$proto91["m_columns"][] = "ocu_dias";
$proto91["m_columns"][] = "ocu_descripcion";
$proto91["m_columns"][] = "ocu_tipo";
$proto91["m_columns"][] = "ocu_cantidad_periodo";
$proto91["m_columns"][] = "ocu_periodo";
$proto91["m_columns"][] = "ocu_tipo_grupo";
$proto91["m_columns"][] = "ocu_tipo_grupo_sede";
$proto91["m_columns"][] = "ocu_funcionarios_afectados";
$proto91["m_columns"][] = "ocu_tipo_grupo_digito";
$proto91["m_columns"][] = "ocu_cod_referencia";
$proto91["m_columns"][] = "ocu_sin_horas_extras";
$proto91["m_columns"][] = "ocu_asueto";
$proto91["m_columns"][] = "ocu_asueto_sin_horas";
$proto91["m_columns"][] = "ocu_asueto_dia_completo";
$proto91["m_columns"][] = "ocu_dias_gastados";
$proto91["m_columns"][] = "ocu_compensar";
$proto91["m_columns"][] = "ocu_horas_compensacion";
$proto91["m_columns"][] = "ocu_compensa";
$proto91["m_columns"][] = "ocu_horas_estaticas";
$proto91["m_columns"][] = "ocu_horas_extras";
$proto91["m_columns"][] = "ocu_horas_adicionales";
$proto91["m_columns"][] = "ocu_horas_adicionales_100";
$proto91["m_columns"][] = "ocu_dia_completo";
$proto91["m_columns"][] = "ocu_usuario";
$proto91["m_columns"][] = "ocu_archivo";
$obj = new SQLTable($proto91);

$proto90["m_table"] = $obj;
$proto90["m_sql"] = "\"public\".\"ocurrencias\"";
$proto90["m_alias"] = "";
$proto90["m_srcTableName"] = "public.ocurrencias";
$proto92=array();
$proto92["m_sql"] = "";
$proto92["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto92["m_column"]=$obj;
$proto92["m_contained"] = array();
$proto92["m_strCase"] = "";
$proto92["m_havingmode"] = false;
$proto92["m_inBrackets"] = false;
$proto92["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto92);

$proto90["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto90);

$proto0["m_fromlist"][]=$obj;
												$proto94=array();
$proto94["m_link"] = "SQLL_LEFTJOIN";
			$proto95=array();
$proto95["m_strHead"] = "      SELECT";
$proto95["m_strFieldList"] = "datetime,          ip,          \"user\",          CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int) AS ocu_cod_add";
$proto95["m_strFrom"] = "FROM           siap_auditoria_audit";
$proto95["m_strWhere"] = "\"action\" = 'add'";
$proto95["m_strOrderBy"] = "";
	
		;
			$proto95["cipherer"] = null;
$proto97=array();
$proto97["m_sql"] = "\"action\" = 'add'";
$proto97["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "action",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto97["m_column"]=$obj;
$proto97["m_contained"] = array();
$proto97["m_strCase"] = "= 'add'";
$proto97["m_havingmode"] = false;
$proto97["m_inBrackets"] = false;
$proto97["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto97);

$proto95["m_where"] = $obj;
$proto99=array();
$proto99["m_sql"] = "";
$proto99["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto99["m_column"]=$obj;
$proto99["m_contained"] = array();
$proto99["m_strCase"] = "";
$proto99["m_havingmode"] = false;
$proto99["m_inBrackets"] = false;
$proto99["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto99);

$proto95["m_having"] = $obj;
$proto95["m_fieldlist"] = array();
						$proto101=array();
			$obj = new SQLField(array(
	"m_strName" => "datetime",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto101["m_sql"] = "datetime";
$proto101["m_srcTableName"] = "public.ocurrencias";
$proto101["m_expr"]=$obj;
$proto101["m_alias"] = "";
$obj = new SQLFieldListItem($proto101);

$proto95["m_fieldlist"][]=$obj;
						$proto103=array();
			$obj = new SQLField(array(
	"m_strName" => "ip",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto103["m_sql"] = "ip";
$proto103["m_srcTableName"] = "public.ocurrencias";
$proto103["m_expr"]=$obj;
$proto103["m_alias"] = "";
$obj = new SQLFieldListItem($proto103);

$proto95["m_fieldlist"][]=$obj;
						$proto105=array();
			$obj = new SQLField(array(
	"m_strName" => "user",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto105["m_sql"] = "\"user\"";
$proto105["m_srcTableName"] = "public.ocurrencias";
$proto105["m_expr"]=$obj;
$proto105["m_alias"] = "";
$obj = new SQLFieldListItem($proto105);

$proto95["m_fieldlist"][]=$obj;
						$proto107=array();
			$proto108=array();
$proto108["m_functiontype"] = "SQLF_CUSTOM";
$proto108["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "(regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int"
));

$proto108["m_arguments"][]=$obj;
$proto108["m_strFunctionName"] = "CAST";
$obj = new SQLFunctionCall($proto108);

$proto107["m_sql"] = "CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int)";
$proto107["m_srcTableName"] = "public.ocurrencias";
$proto107["m_expr"]=$obj;
$proto107["m_alias"] = "ocu_cod_add";
$obj = new SQLFieldListItem($proto107);

$proto95["m_fieldlist"][]=$obj;
$proto95["m_fromlist"] = array();
												$proto110=array();
$proto110["m_link"] = "SQLL_MAIN";
			$proto111=array();
$proto111["m_strName"] = "public.siap_auditoria_audit";
$proto111["m_srcTableName"] = "public.ocurrencias";
$proto111["m_columns"] = array();
$proto111["m_columns"][] = "id";
$proto111["m_columns"][] = "datetime";
$proto111["m_columns"][] = "ip";
$proto111["m_columns"][] = "user";
$proto111["m_columns"][] = "table";
$proto111["m_columns"][] = "action";
$proto111["m_columns"][] = "description";
$obj = new SQLTable($proto111);

$proto110["m_table"] = $obj;
$proto110["m_sql"] = "siap_auditoria_audit";
$proto110["m_alias"] = "";
$proto110["m_srcTableName"] = "public.ocurrencias";
$proto112=array();
$proto112["m_sql"] = "";
$proto112["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto112["m_column"]=$obj;
$proto112["m_contained"] = array();
$proto112["m_strCase"] = "";
$proto112["m_havingmode"] = false;
$proto112["m_inBrackets"] = false;
$proto112["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto112);

$proto110["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto110);

$proto95["m_fromlist"][]=$obj;
$proto95["m_groupby"] = array();
$proto95["m_orderby"] = array();
$proto95["m_srcTableName"]="public.ocurrencias";		
$obj = new SQLQuery($proto95);

$proto94["m_table"] = $obj;
$proto94["m_sql"] = "LEFT JOIN (      SELECT           datetime,          ip,          \"user\",          CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int) AS ocu_cod_add      FROM           siap_auditoria_audit      WHERE           \"action\" = 'add'  ) a_add ON \"public\".\"ocurrencias\".ocu_cod = a_add.ocu_cod_add";
$proto94["m_alias"] = "a_add";
$proto94["m_srcTableName"] = "public.ocurrencias";
$proto114=array();
$proto114["m_sql"] = "a_add.ocu_cod_add = \"public\".ocurrencias.ocu_cod";
$proto114["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ocu_cod_add",
	"m_strTable" => "a_add",
	"m_srcTableName" => "public.ocurrencias"
));

$proto114["m_column"]=$obj;
$proto114["m_contained"] = array();
$proto114["m_strCase"] = "= \"public\".ocurrencias.ocu_cod";
$proto114["m_havingmode"] = false;
$proto114["m_inBrackets"] = false;
$proto114["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto114);

$proto94["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto94);

$proto0["m_fromlist"][]=$obj;
												$proto116=array();
$proto116["m_link"] = "SQLL_LEFTJOIN";
			$proto117=array();
$proto117["m_strHead"] = "      SELECT";
$proto117["m_strFieldList"] = "datetime,          ip,          \"user\",          CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int) AS ocu_cod_edit";
$proto117["m_strFrom"] = "FROM           siap_auditoria_audit";
$proto117["m_strWhere"] = "\"action\" = 'edit'";
$proto117["m_strOrderBy"] = "";
	
		;
			$proto117["cipherer"] = null;
$proto119=array();
$proto119["m_sql"] = "\"action\" = 'edit'";
$proto119["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "action",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto119["m_column"]=$obj;
$proto119["m_contained"] = array();
$proto119["m_strCase"] = "= 'edit'";
$proto119["m_havingmode"] = false;
$proto119["m_inBrackets"] = false;
$proto119["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto119);

$proto117["m_where"] = $obj;
$proto121=array();
$proto121["m_sql"] = "";
$proto121["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto121["m_column"]=$obj;
$proto121["m_contained"] = array();
$proto121["m_strCase"] = "";
$proto121["m_havingmode"] = false;
$proto121["m_inBrackets"] = false;
$proto121["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto121);

$proto117["m_having"] = $obj;
$proto117["m_fieldlist"] = array();
						$proto123=array();
			$obj = new SQLField(array(
	"m_strName" => "datetime",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto123["m_sql"] = "datetime";
$proto123["m_srcTableName"] = "public.ocurrencias";
$proto123["m_expr"]=$obj;
$proto123["m_alias"] = "";
$obj = new SQLFieldListItem($proto123);

$proto117["m_fieldlist"][]=$obj;
						$proto125=array();
			$obj = new SQLField(array(
	"m_strName" => "ip",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto125["m_sql"] = "ip";
$proto125["m_srcTableName"] = "public.ocurrencias";
$proto125["m_expr"]=$obj;
$proto125["m_alias"] = "";
$obj = new SQLFieldListItem($proto125);

$proto117["m_fieldlist"][]=$obj;
						$proto127=array();
			$obj = new SQLField(array(
	"m_strName" => "user",
	"m_strTable" => "public.siap_auditoria_audit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto127["m_sql"] = "\"user\"";
$proto127["m_srcTableName"] = "public.ocurrencias";
$proto127["m_expr"]=$obj;
$proto127["m_alias"] = "";
$obj = new SQLFieldListItem($proto127);

$proto117["m_fieldlist"][]=$obj;
						$proto129=array();
			$proto130=array();
$proto130["m_functiontype"] = "SQLF_CUSTOM";
$proto130["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "(regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int"
));

$proto130["m_arguments"][]=$obj;
$proto130["m_strFunctionName"] = "CAST";
$obj = new SQLFunctionCall($proto130);

$proto129["m_sql"] = "CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int)";
$proto129["m_srcTableName"] = "public.ocurrencias";
$proto129["m_expr"]=$obj;
$proto129["m_alias"] = "ocu_cod_edit";
$obj = new SQLFieldListItem($proto129);

$proto117["m_fieldlist"][]=$obj;
$proto117["m_fromlist"] = array();
												$proto132=array();
$proto132["m_link"] = "SQLL_MAIN";
			$proto133=array();
$proto133["m_strName"] = "public.siap_auditoria_audit";
$proto133["m_srcTableName"] = "public.ocurrencias";
$proto133["m_columns"] = array();
$proto133["m_columns"][] = "id";
$proto133["m_columns"][] = "datetime";
$proto133["m_columns"][] = "ip";
$proto133["m_columns"][] = "user";
$proto133["m_columns"][] = "table";
$proto133["m_columns"][] = "action";
$proto133["m_columns"][] = "description";
$obj = new SQLTable($proto133);

$proto132["m_table"] = $obj;
$proto132["m_sql"] = "siap_auditoria_audit";
$proto132["m_alias"] = "";
$proto132["m_srcTableName"] = "public.ocurrencias";
$proto134=array();
$proto134["m_sql"] = "";
$proto134["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto134["m_column"]=$obj;
$proto134["m_contained"] = array();
$proto134["m_strCase"] = "";
$proto134["m_havingmode"] = false;
$proto134["m_inBrackets"] = false;
$proto134["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto134);

$proto132["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto132);

$proto117["m_fromlist"][]=$obj;
$proto117["m_groupby"] = array();
$proto117["m_orderby"] = array();
$proto117["m_srcTableName"]="public.ocurrencias";		
$obj = new SQLQuery($proto117);

$proto116["m_table"] = $obj;
$proto116["m_sql"] = "LEFT JOIN (      SELECT           datetime,          ip,          \"user\",          CAST((regexp_matches(description, 'ocu_cod : (\\d+)', 'g'))[1] AS int) AS ocu_cod_edit      FROM           siap_auditoria_audit      WHERE           \"action\" = 'edit'  ) a_edit ON \"public\".\"ocurrencias\".ocu_cod = a_edit.ocu_cod_edit";
$proto116["m_alias"] = "a_edit";
$proto116["m_srcTableName"] = "public.ocurrencias";
$proto136=array();
$proto136["m_sql"] = "a_edit.ocu_cod_edit = \"public\".ocurrencias.ocu_cod";
$proto136["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "ocu_cod_edit",
	"m_strTable" => "a_edit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto136["m_column"]=$obj;
$proto136["m_contained"] = array();
$proto136["m_strCase"] = "= \"public\".ocurrencias.ocu_cod";
$proto136["m_havingmode"] = false;
$proto136["m_inBrackets"] = false;
$proto136["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto136);

$proto116["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto116);

$proto0["m_fromlist"][]=$obj;
												$proto138=array();
$proto138["m_link"] = "SQLL_LEFTJOIN";
			$proto139=array();
$proto139["m_strName"] = "public.usuarios";
$proto139["m_srcTableName"] = "public.ocurrencias";
$proto139["m_columns"] = array();
$proto139["m_columns"][] = "usu_cod";
$proto139["m_columns"][] = "usu_usuario";
$proto139["m_columns"][] = "usu_contrasenha";
$proto139["m_columns"][] = "usu_nombre";
$proto139["m_columns"][] = "usu_dependencia";
$proto139["m_columns"][] = "usu_personal";
$proto139["m_columns"][] = "usu_correo";
$proto139["m_columns"][] = "active";
$proto139["m_columns"][] = "rol";
$proto139["m_columns"][] = "two_factor";
$proto139["m_columns"][] = "totp";
$obj = new SQLTable($proto139);

$proto138["m_table"] = $obj;
$proto138["m_sql"] = "LEFT JOIN usuarios u_add ON a_add.\"user\" = u_add.usu_usuario";
$proto138["m_alias"] = "u_add";
$proto138["m_srcTableName"] = "public.ocurrencias";
$proto140=array();
$proto140["m_sql"] = "u_add.usu_usuario = a_add.\"user\"";
$proto140["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "usu_usuario",
	"m_strTable" => "u_add",
	"m_srcTableName" => "public.ocurrencias"
));

$proto140["m_column"]=$obj;
$proto140["m_contained"] = array();
$proto140["m_strCase"] = "= a_add.\"user\"";
$proto140["m_havingmode"] = false;
$proto140["m_inBrackets"] = false;
$proto140["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto140);

$proto138["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto138);

$proto0["m_fromlist"][]=$obj;
												$proto142=array();
$proto142["m_link"] = "SQLL_LEFTJOIN";
			$proto143=array();
$proto143["m_strName"] = "public.usuarios";
$proto143["m_srcTableName"] = "public.ocurrencias";
$proto143["m_columns"] = array();
$proto143["m_columns"][] = "usu_cod";
$proto143["m_columns"][] = "usu_usuario";
$proto143["m_columns"][] = "usu_contrasenha";
$proto143["m_columns"][] = "usu_nombre";
$proto143["m_columns"][] = "usu_dependencia";
$proto143["m_columns"][] = "usu_personal";
$proto143["m_columns"][] = "usu_correo";
$proto143["m_columns"][] = "active";
$proto143["m_columns"][] = "rol";
$proto143["m_columns"][] = "two_factor";
$proto143["m_columns"][] = "totp";
$obj = new SQLTable($proto143);

$proto142["m_table"] = $obj;
$proto142["m_sql"] = "LEFT JOIN usuarios u_edit ON a_edit.\"user\" = u_edit.usu_usuario";
$proto142["m_alias"] = "u_edit";
$proto142["m_srcTableName"] = "public.ocurrencias";
$proto144=array();
$proto144["m_sql"] = "u_edit.usu_usuario = a_edit.\"user\"";
$proto144["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "usu_usuario",
	"m_strTable" => "u_edit",
	"m_srcTableName" => "public.ocurrencias"
));

$proto144["m_column"]=$obj;
$proto144["m_contained"] = array();
$proto144["m_strCase"] = "= a_edit.\"user\"";
$proto144["m_havingmode"] = false;
$proto144["m_inBrackets"] = false;
$proto144["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto144);

$proto142["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto142);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
												$proto146=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_cod",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto146["m_column"]=$obj;
$obj = new SQLGroupByItem($proto146);

$proto0["m_groupby"][]=$obj;
												$proto148=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_cod_persona",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto148["m_column"]=$obj;
$obj = new SQLGroupByItem($proto148);

$proto0["m_groupby"][]=$obj;
												$proto150=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto150["m_column"]=$obj;
$obj = new SQLGroupByItem($proto150);

$proto0["m_groupby"][]=$obj;
												$proto152=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_fecha_hasta",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto152["m_column"]=$obj;
$obj = new SQLGroupByItem($proto152);

$proto0["m_groupby"][]=$obj;
												$proto154=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_hora_desde",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto154["m_column"]=$obj;
$obj = new SQLGroupByItem($proto154);

$proto0["m_groupby"][]=$obj;
												$proto156=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_descripcion",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto156["m_column"]=$obj;
$obj = new SQLGroupByItem($proto156);

$proto0["m_groupby"][]=$obj;
												$proto158=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_tipo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto158["m_column"]=$obj;
$obj = new SQLGroupByItem($proto158);

$proto0["m_groupby"][]=$obj;
												$proto160=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_cantidad_periodo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto160["m_column"]=$obj;
$obj = new SQLGroupByItem($proto160);

$proto0["m_groupby"][]=$obj;
												$proto162=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_periodo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto162["m_column"]=$obj;
$obj = new SQLGroupByItem($proto162);

$proto0["m_groupby"][]=$obj;
												$proto164=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_tipo_grupo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto164["m_column"]=$obj;
$obj = new SQLGroupByItem($proto164);

$proto0["m_groupby"][]=$obj;
												$proto166=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_dias_gastados",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto166["m_column"]=$obj;
$obj = new SQLGroupByItem($proto166);

$proto0["m_groupby"][]=$obj;
												$proto168=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_sin_horas_extras",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto168["m_column"]=$obj;
$obj = new SQLGroupByItem($proto168);

$proto0["m_groupby"][]=$obj;
												$proto170=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_asueto",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto170["m_column"]=$obj;
$obj = new SQLGroupByItem($proto170);

$proto0["m_groupby"][]=$obj;
												$proto172=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_asueto_dia_completo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto172["m_column"]=$obj;
$obj = new SQLGroupByItem($proto172);

$proto0["m_groupby"][]=$obj;
												$proto174=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_horas_compensacion",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto174["m_column"]=$obj;
$obj = new SQLGroupByItem($proto174);

$proto0["m_groupby"][]=$obj;
												$proto176=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_compensar",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto176["m_column"]=$obj;
$obj = new SQLGroupByItem($proto176);

$proto0["m_groupby"][]=$obj;
												$proto178=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_compensa",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto178["m_column"]=$obj;
$obj = new SQLGroupByItem($proto178);

$proto0["m_groupby"][]=$obj;
												$proto180=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_funcionarios_afectados",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto180["m_column"]=$obj;
$obj = new SQLGroupByItem($proto180);

$proto0["m_groupby"][]=$obj;
												$proto182=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_tipo_grupo_sede",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto182["m_column"]=$obj;
$obj = new SQLGroupByItem($proto182);

$proto0["m_groupby"][]=$obj;
												$proto184=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_horas_estaticas",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto184["m_column"]=$obj;
$obj = new SQLGroupByItem($proto184);

$proto0["m_groupby"][]=$obj;
												$proto186=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_horas_extras",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto186["m_column"]=$obj;
$obj = new SQLGroupByItem($proto186);

$proto0["m_groupby"][]=$obj;
												$proto188=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_horas_adicionales",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto188["m_column"]=$obj;
$obj = new SQLGroupByItem($proto188);

$proto0["m_groupby"][]=$obj;
												$proto190=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_horas_adicionales_100",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto190["m_column"]=$obj;
$obj = new SQLGroupByItem($proto190);

$proto0["m_groupby"][]=$obj;
												$proto192=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_dia_completo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto192["m_column"]=$obj;
$obj = new SQLGroupByItem($proto192);

$proto0["m_groupby"][]=$obj;
												$proto194=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_usuario",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto194["m_column"]=$obj;
$obj = new SQLGroupByItem($proto194);

$proto0["m_groupby"][]=$obj;
												$proto196=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_archivo",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto196["m_column"]=$obj;
$obj = new SQLGroupByItem($proto196);

$proto0["m_groupby"][]=$obj;
$proto0["m_orderby"] = array();
												$proto198=array();
						$obj = new SQLField(array(
	"m_strName" => "ocu_cod",
	"m_strTable" => "public.ocurrencias",
	"m_srcTableName" => "public.ocurrencias"
));

$proto198["m_column"]=$obj;
$proto198["m_bAsc"] = 0;
$proto198["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto198);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="public.ocurrencias";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_ocurrencias = createSqlQuery_ocurrencias();


	
		;

																																	

$tdataocurrencias[".sqlquery"] = $queryData_ocurrencias;



include_once(getabspath("include/ocurrencias_events.php"));
$tdataocurrencias[".hasEvents"] = true;

?>