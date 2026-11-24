<?php
$tdatalegajos_funcionarios = array();
$tdatalegajos_funcionarios[".searchableFields"] = array();
$tdatalegajos_funcionarios[".ShortName"] = "legajos_funcionarios";
$tdatalegajos_funcionarios[".OwnerID"] = "";
$tdatalegajos_funcionarios[".OriginalTable"] = "public.legajos";


$tdatalegajos_funcionarios[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatalegajos_funcionarios[".originalPagesByType"] = $tdatalegajos_funcionarios[".pagesByType"];
$tdatalegajos_funcionarios[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatalegajos_funcionarios[".originalPages"] = $tdatalegajos_funcionarios[".pages"];
$tdatalegajos_funcionarios[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatalegajos_funcionarios[".originalDefaultPages"] = $tdatalegajos_funcionarios[".defaultPages"];

//	field labels
$fieldLabelslegajos_funcionarios = array();
$fieldToolTipslegajos_funcionarios = array();
$pageTitleslegajos_funcionarios = array();
$placeHolderslegajos_funcionarios = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelslegajos_funcionarios["Spanish"] = array();
	$fieldToolTipslegajos_funcionarios["Spanish"] = array();
	$placeHolderslegajos_funcionarios["Spanish"] = array();
	$pageTitleslegajos_funcionarios["Spanish"] = array();
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_cod"] = "ID";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_cod"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_cod"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_cod_personal"] = "👤 Funcionario";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_cod_personal"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_cod_personal"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_fecha"] = "Fecha";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_fecha"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_fecha"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_descripcion"] = "📝 Descripción";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_descripcion"] = "Describa brevemente el contenido del documento.";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_descripcion"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_cod_tipo"] = "🏷️ Tipo";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_cod_tipo"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_cod_tipo"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_usuario"] = "Usuario";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_usuario"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_usuario"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_fecha_creacion"] = "📅 Fecha de Creación";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_fecha_creacion"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_fecha_creacion"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_usuario_modificacion"] = "Usuario Modificación";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_usuario_modificacion"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_usuario_modificacion"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_fecha_modificacion"] = "📅 Fecha de Aprobación (RRHH)";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_fecha_modificacion"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_fecha_modificacion"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_archivo"] = "📎 Archivo adjunto";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_archivo"] = "Puede adjuntar archivos pdf, Word o imágenes.";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_archivo"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["nombre_completo"] = "👤 Funcionario";
	$fieldToolTipslegajos_funcionarios["Spanish"]["nombre_completo"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["nombre_completo"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["tipo_legajo_descripcion"] = "Tipo Legajo Descripcion";
	$fieldToolTipslegajos_funcionarios["Spanish"]["tipo_legajo_descripcion"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["tipo_legajo_descripcion"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["dependencias_dep_cod"] = "Dependencias Dep Cod";
	$fieldToolTipslegajos_funcionarios["Spanish"]["dependencias_dep_cod"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["dependencias_dep_cod"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["dependencias_descripcion"] = "🏛️ Dependencia";
	$fieldToolTipslegajos_funcionarios["Spanish"]["dependencias_descripcion"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["dependencias_descripcion"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_hora_creacion"] = "Leg Hora Creacion";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_hora_creacion"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_hora_creacion"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["legajo_estado"] = "🏢 Aprobación de Recursos Humanos";
	$fieldToolTipslegajos_funcionarios["Spanish"]["legajo_estado"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["legajo_estado"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_observacion_admin"] = "📝 Motivo de Rechazo (RRHH)";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_observacion_admin"] = "";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_observacion_admin"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_anho_legajo"] = "📅 Año";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_anho_legajo"] = "Indique el año del documento";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_anho_legajo"] = "";
	$fieldLabelslegajos_funcionarios["Spanish"]["leg_cantidad_horas_legajo"] = "🕛 Periodo de tiempo";
	$fieldToolTipslegajos_funcionarios["Spanish"]["leg_cantidad_horas_legajo"] = "Corresponde a la carga horaria especifica de las formaciones academicas de cursos, o periodo laboral.";
	$placeHolderslegajos_funcionarios["Spanish"]["leg_cantidad_horas_legajo"] = "";
	$pageTitleslegajos_funcionarios["Spanish"]["add"] = "📂 Agregar documento al legajo";
	$pageTitleslegajos_funcionarios["Spanish"]["edit"] = "📂 Modificar legajo Número: {%leg_cod}";
	$pageTitleslegajos_funcionarios["Spanish"]["view"] = "📂 SOLICIUTD DE LEGAJO NUMERO: {%leg_cod}";
	if (count($fieldToolTipslegajos_funcionarios["Spanish"]))
		$tdatalegajos_funcionarios[".isUseToolTips"] = true;
}


	$tdatalegajos_funcionarios[".NCSearch"] = true;



$tdatalegajos_funcionarios[".shortTableName"] = "legajos_funcionarios";
$tdatalegajos_funcionarios[".nSecOptions"] = 0;

$tdatalegajos_funcionarios[".mainTableOwnerID"] = "";
$tdatalegajos_funcionarios[".entityType"] = 1;
$tdatalegajos_funcionarios[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatalegajos_funcionarios[".strOriginalTableName"] = "public.legajos";

	



$tdatalegajos_funcionarios[".showAddInPopup"] = false;

$tdatalegajos_funcionarios[".showEditInPopup"] = false;

$tdatalegajos_funcionarios[".showViewInPopup"] = false;

$tdatalegajos_funcionarios[".listAjax"] = false;
//	temporary
//$tdatalegajos_funcionarios[".listAjax"] = false;

	$tdatalegajos_funcionarios[".audit"] = true;

	$tdatalegajos_funcionarios[".locking"] = false;


$pages = $tdatalegajos_funcionarios[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatalegajos_funcionarios[".edit"] = true;
	$tdatalegajos_funcionarios[".afterEditAction"] = 0;
	$tdatalegajos_funcionarios[".closePopupAfterEdit"] = 1;
	$tdatalegajos_funcionarios[".afterEditActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_ADD] ) {
$tdatalegajos_funcionarios[".add"] = true;
$tdatalegajos_funcionarios[".afterAddAction"] = 0;
$tdatalegajos_funcionarios[".closePopupAfterAdd"] = 1;
$tdatalegajos_funcionarios[".afterAddActionDetTable"] = "Detail tables not found!";
}

if( $pages[PAGE_LIST] ) {
	$tdatalegajos_funcionarios[".list"] = true;
}



$tdatalegajos_funcionarios[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatalegajos_funcionarios[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatalegajos_funcionarios[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatalegajos_funcionarios[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatalegajos_funcionarios[".printFriendly"] = true;
}



$tdatalegajos_funcionarios[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatalegajos_funcionarios[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatalegajos_funcionarios[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatalegajos_funcionarios[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																													

$tdatalegajos_funcionarios[".ajaxCodeSnippetAdded"] = false;

$tdatalegajos_funcionarios[".buttonsAdded"] = false;

$tdatalegajos_funcionarios[".addPageEvents"] = true;

// use timepicker for search panel
$tdatalegajos_funcionarios[".isUseTimeForSearch"] = false;


$tdatalegajos_funcionarios[".badgeColor"] = "8FBC8B";


$tdatalegajos_funcionarios[".allSearchFields"] = array();
$tdatalegajos_funcionarios[".filterFields"] = array();
$tdatalegajos_funcionarios[".requiredSearchFields"] = array();

$tdatalegajos_funcionarios[".googleLikeFields"] = array();
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_cod";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_cod_personal";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "nombre_completo";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_fecha";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_descripcion";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_cod_tipo";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "tipo_legajo_descripcion";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_usuario";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_fecha_creacion";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_usuario_modificacion";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_fecha_modificacion";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_archivo";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "dependencias_dep_cod";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "dependencias_descripcion";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "legajo_estado";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_hora_creacion";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_observacion_admin";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_anho_legajo";
$tdatalegajos_funcionarios[".googleLikeFields"][] = "leg_cantidad_horas_legajo";



$tdatalegajos_funcionarios[".tableType"] = "list";

$tdatalegajos_funcionarios[".printerPageOrientation"] = 0;
$tdatalegajos_funcionarios[".nPrinterPageScale"] = 100;

$tdatalegajos_funcionarios[".nPrinterSplitRecords"] = 40;

$tdatalegajos_funcionarios[".geocodingEnabled"] = false;










$tdatalegajos_funcionarios[".pageSize"] = 20;

$tdatalegajos_funcionarios[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY l.leg_cod DESC";
$tdatalegajos_funcionarios[".strOrderBy"] = $tstrOrderBy;

$tdatalegajos_funcionarios[".orderindexes"] = array();
			$tdatalegajos_funcionarios[".orderindexes"][] = array(1, (0 ? "ASC" : "DESC"), "l.leg_cod");


$tdatalegajos_funcionarios[".sqlHead"] = "SELECT l.leg_cod,  l.leg_cod_personal,  p.per_nombre || ' ' || p.per_apellido AS nombre_completo,  l.leg_fecha,  l.leg_descripcion,  l.leg_cod_tipo,  tl.tip_descripcion AS tipo_legajo_descripcion,  l.leg_usuario,  l.leg_fecha_creacion,  l.leg_usuario_modificacion,  l.leg_fecha_modificacion,  l.leg_archivo,  p.dependencias_dep_cod,  d.dep_descripcion AS dependencias_descripcion,  l.leg_estado AS legajo_estado,  l.leg_hora_creacion,  l.leg_observacion_admin,  l.leg_anho_legajo,  l.leg_cantidad_horas_legajo";
$tdatalegajos_funcionarios[".sqlFrom"] = "FROM \"public\".legajos AS l  LEFT OUTER JOIN \"public\".personales AS p ON l.leg_cod_personal = p.per_cod  LEFT OUTER JOIN \"public\".tipos_legajos AS tl ON l.leg_cod_tipo = tl.tip_cod  INNER JOIN \"public\".dependencias AS d ON p.dependencias_dep_cod = d.dep_cod";
$tdatalegajos_funcionarios[".sqlWhereExpr"] = "";
$tdatalegajos_funcionarios[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatalegajos_funcionarios[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatalegajos_funcionarios[".arrGroupsPerPage"] = $arrGPP;

$tdatalegajos_funcionarios[".highlightSearchResults"] = true;

$tableKeyslegajos_funcionarios = array();
$tableKeyslegajos_funcionarios[] = "leg_cod";
$tdatalegajos_funcionarios[".Keys"] = $tableKeyslegajos_funcionarios;


$tdatalegajos_funcionarios[".hideMobileList"] = array();




//	leg_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "leg_cod";
	$fdata["GoodName"] = "leg_cod";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_cod");
	$fdata["FieldType"] = 3;


		$fdata["AutoInc"] = true;

	
			

		$fdata["strField"] = "leg_cod";

		$fdata["sourceSingle"] = "leg_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_cod";

	
	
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


	$tdatalegajos_funcionarios["leg_cod"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_cod";
//	leg_cod_personal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "leg_cod_personal";
	$fdata["GoodName"] = "leg_cod_personal";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_cod_personal");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "leg_cod_personal";

		$fdata["sourceSingle"] = "leg_cod_personal";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_cod_personal";

	
	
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


	$tdatalegajos_funcionarios["leg_cod_personal"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_cod_personal";
//	nombre_completo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "nombre_completo";
	$fdata["GoodName"] = "nombre_completo";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","nombre_completo");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "nombre_completo";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p.per_nombre || ' ' || p.per_apellido";

	
	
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


	$tdatalegajos_funcionarios["nombre_completo"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "nombre_completo";
//	leg_fecha
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "leg_fecha";
	$fdata["GoodName"] = "leg_fecha";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_fecha");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "leg_fecha";

		$fdata["sourceSingle"] = "leg_fecha";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_fecha";

	
	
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


	
	



		$edata["IsRequired"] = true;

	
	
	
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
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
		
	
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


	$tdatalegajos_funcionarios["leg_fecha"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_fecha";
//	leg_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "leg_descripcion";
	$fdata["GoodName"] = "leg_descripcion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_descripcion";

		$fdata["sourceSingle"] = "leg_descripcion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_descripcion";

	
	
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


	
	



		$edata["IsRequired"] = true;

	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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


	$tdatalegajos_funcionarios["leg_descripcion"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_descripcion";
//	leg_cod_tipo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "leg_cod_tipo";
	$fdata["GoodName"] = "leg_cod_tipo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_cod_tipo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "leg_cod_tipo";

		$fdata["sourceSingle"] = "leg_cod_tipo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_cod_tipo";

	
	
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
	$edata["LookupTable"] = "public.tipos_legajos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tip_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "tip_descripcion";

	

	
	$edata["LookupOrderBy"] = "tip_descripcion";

	
	
	
	

	
	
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


	$tdatalegajos_funcionarios["leg_cod_tipo"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_cod_tipo";
//	tipo_legajo_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "tipo_legajo_descripcion";
	$fdata["GoodName"] = "tipo_legajo_descripcion";
	$fdata["ownerTable"] = "public.tipos_legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","tipo_legajo_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "tip_descripcion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tl.tip_descripcion";

	
	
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


	$tdatalegajos_funcionarios["tipo_legajo_descripcion"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "tipo_legajo_descripcion";
//	leg_usuario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "leg_usuario";
	$fdata["GoodName"] = "leg_usuario";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_usuario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_usuario";

		$fdata["sourceSingle"] = "leg_usuario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_usuario";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdatalegajos_funcionarios["leg_usuario"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_usuario";
//	leg_fecha_creacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "leg_fecha_creacion";
	$fdata["GoodName"] = "leg_fecha_creacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_fecha_creacion");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "leg_fecha_creacion";

		$fdata["sourceSingle"] = "leg_fecha_creacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_fecha_creacion";

	
	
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


	$tdatalegajos_funcionarios["leg_fecha_creacion"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_fecha_creacion";
//	leg_usuario_modificacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "leg_usuario_modificacion";
	$fdata["GoodName"] = "leg_usuario_modificacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_usuario_modificacion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_usuario_modificacion";

		$fdata["sourceSingle"] = "leg_usuario_modificacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_usuario_modificacion";

	
	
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
			$edata["EditParams"].= " maxlength=50";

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


	$tdatalegajos_funcionarios["leg_usuario_modificacion"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_usuario_modificacion";
//	leg_fecha_modificacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "leg_fecha_modificacion";
	$fdata["GoodName"] = "leg_fecha_modificacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_fecha_modificacion");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "leg_fecha_modificacion";

		$fdata["sourceSingle"] = "leg_fecha_modificacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_fecha_modificacion";

	
	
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


	$tdatalegajos_funcionarios["leg_fecha_modificacion"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_fecha_modificacion";
//	leg_archivo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "leg_archivo";
	$fdata["GoodName"] = "leg_archivo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_archivo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_archivo";

		$fdata["sourceSingle"] = "leg_archivo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_archivo";

		$fdata["DeleteAssociatedFile"] = true;

	
		$fdata["UploadCodeExpression"] = true;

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


	
	



	
	
	
	
			$edata["acceptFileTypes"] = array();
			$edata["acceptFileTypes"][] = strtoupper("doc");
						$edata["acceptFileTypesHtml"] = ".doc";
			$edata["acceptFileTypes"][] = strtoupper("docx");
						$edata["acceptFileTypesHtml"] .= ",.docx";
			$edata["acceptFileTypes"][] = strtoupper("gif");
						$edata["acceptFileTypesHtml"] .= ",.gif";
			$edata["acceptFileTypes"][] = strtoupper("jpeg");
						$edata["acceptFileTypesHtml"] .= ",.jpeg";
			$edata["acceptFileTypes"][] = strtoupper("jpg");
						$edata["acceptFileTypesHtml"] .= ",.jpg";
			$edata["acceptFileTypes"][] = strtoupper("pdf");
						$edata["acceptFileTypesHtml"] .= ",.pdf";
			$edata["acceptFileTypes"][] = strtoupper("png");
						$edata["acceptFileTypesHtml"] .= ",.png";
			$edata["acceptFileTypes"][] = strtoupper("rtf");
						$edata["acceptFileTypesHtml"] .= ",.rtf";
			$edata["acceptFileTypes"][] = strtoupper("txt");
						$edata["acceptFileTypesHtml"] .= ",.txt";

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


	$tdatalegajos_funcionarios["leg_archivo"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_archivo";
//	dependencias_dep_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "dependencias_dep_cod";
	$fdata["GoodName"] = "dependencias_dep_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","dependencias_dep_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "dependencias_dep_cod";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "p.dependencias_dep_cod";

	
	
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


	$tdatalegajos_funcionarios["dependencias_dep_cod"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "dependencias_dep_cod";
//	dependencias_descripcion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "dependencias_descripcion";
	$fdata["GoodName"] = "dependencias_descripcion";
	$fdata["ownerTable"] = "public.dependencias";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","dependencias_descripcion");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "dep_descripcion";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "d.dep_descripcion";

	
	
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


	$tdatalegajos_funcionarios["dependencias_descripcion"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "dependencias_descripcion";
//	legajo_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "legajo_estado";
	$fdata["GoodName"] = "legajo_estado";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","legajo_estado");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_estado";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_estado";

	
	
				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "Custom");

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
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


	$tdatalegajos_funcionarios["legajo_estado"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "legajo_estado";
//	leg_hora_creacion
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "leg_hora_creacion";
	$fdata["GoodName"] = "leg_hora_creacion";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_hora_creacion");
	$fdata["FieldType"] = 134;


	
	
			

		$fdata["strField"] = "leg_hora_creacion";

		$fdata["sourceSingle"] = "leg_hora_creacion";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_hora_creacion";

	
	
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


	$tdatalegajos_funcionarios["leg_hora_creacion"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_hora_creacion";
//	leg_observacion_admin
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "leg_observacion_admin";
	$fdata["GoodName"] = "leg_observacion_admin";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_observacion_admin");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_observacion_admin";

		$fdata["sourceSingle"] = "leg_observacion_admin";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_observacion_admin";

	
	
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


	$tdatalegajos_funcionarios["leg_observacion_admin"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_observacion_admin";
//	leg_anho_legajo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "leg_anho_legajo";
	$fdata["GoodName"] = "leg_anho_legajo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_anho_legajo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_anho_legajo";

		$fdata["sourceSingle"] = "leg_anho_legajo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_anho_legajo";

	
	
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
		$edata["LookupType"] = 0;
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "1960";
	$edata["LookupValues"][] = "1961";
	$edata["LookupValues"][] = "1962";
	$edata["LookupValues"][] = "1963";
	$edata["LookupValues"][] = "1964";
	$edata["LookupValues"][] = "1965";
	$edata["LookupValues"][] = "1966";
	$edata["LookupValues"][] = "1967";
	$edata["LookupValues"][] = "1968";
	$edata["LookupValues"][] = "1969";
	$edata["LookupValues"][] = "1970";
	$edata["LookupValues"][] = "1971";
	$edata["LookupValues"][] = "1972";
	$edata["LookupValues"][] = "1973";
	$edata["LookupValues"][] = "1974";
	$edata["LookupValues"][] = "1975";
	$edata["LookupValues"][] = "1976";
	$edata["LookupValues"][] = "1977";
	$edata["LookupValues"][] = "1978";
	$edata["LookupValues"][] = "1979";
	$edata["LookupValues"][] = "1980";
	$edata["LookupValues"][] = "1981";
	$edata["LookupValues"][] = "1982";
	$edata["LookupValues"][] = "1983";
	$edata["LookupValues"][] = "1984";
	$edata["LookupValues"][] = "1985";
	$edata["LookupValues"][] = "1986";
	$edata["LookupValues"][] = "1987";
	$edata["LookupValues"][] = "1988";
	$edata["LookupValues"][] = "1989";
	$edata["LookupValues"][] = "1990";
	$edata["LookupValues"][] = "1991";
	$edata["LookupValues"][] = "1992";
	$edata["LookupValues"][] = "1993";
	$edata["LookupValues"][] = "1994";
	$edata["LookupValues"][] = "1995";
	$edata["LookupValues"][] = "1996";
	$edata["LookupValues"][] = "1997";
	$edata["LookupValues"][] = "1998";
	$edata["LookupValues"][] = "1999";
	$edata["LookupValues"][] = "2000";
	$edata["LookupValues"][] = "2001";
	$edata["LookupValues"][] = "2002";
	$edata["LookupValues"][] = "2003";
	$edata["LookupValues"][] = "2004";
	$edata["LookupValues"][] = "2005";
	$edata["LookupValues"][] = "2006";
	$edata["LookupValues"][] = "2007";
	$edata["LookupValues"][] = "2008";
	$edata["LookupValues"][] = "2009";
	$edata["LookupValues"][] = "2010";
	$edata["LookupValues"][] = "2011";
	$edata["LookupValues"][] = "2012";
	$edata["LookupValues"][] = "2013";
	$edata["LookupValues"][] = "2014";
	$edata["LookupValues"][] = "2015";
	$edata["LookupValues"][] = "2016";
	$edata["LookupValues"][] = "2017";
	$edata["LookupValues"][] = "2018";
	$edata["LookupValues"][] = "2019";
	$edata["LookupValues"][] = "2020";
	$edata["LookupValues"][] = "2021";
	$edata["LookupValues"][] = "2022";
	$edata["LookupValues"][] = "2023";
	$edata["LookupValues"][] = "2024";
	$edata["LookupValues"][] = "2025";
	$edata["LookupValues"][] = "2026";

	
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


	$tdatalegajos_funcionarios["leg_anho_legajo"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_anho_legajo";
//	leg_cantidad_horas_legajo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "leg_cantidad_horas_legajo";
	$fdata["GoodName"] = "leg_cantidad_horas_legajo";
	$fdata["ownerTable"] = "public.legajos";
	$fdata["Label"] = GetFieldLabel("public_legajos_funcionarios","leg_cantidad_horas_legajo");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "leg_cantidad_horas_legajo";

		$fdata["sourceSingle"] = "leg_cantidad_horas_legajo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "l.leg_cantidad_horas_legajo";

	
	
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


	$tdatalegajos_funcionarios["leg_cantidad_horas_legajo"] = $fdata;
		$tdatalegajos_funcionarios[".searchableFields"][] = "leg_cantidad_horas_legajo";


$tables_data["public.legajos_funcionarios"]=&$tdatalegajos_funcionarios;
$field_labels["public_legajos_funcionarios"] = &$fieldLabelslegajos_funcionarios;
$fieldToolTips["public_legajos_funcionarios"] = &$fieldToolTipslegajos_funcionarios;
$placeHolders["public_legajos_funcionarios"] = &$placeHolderslegajos_funcionarios;
$page_titles["public_legajos_funcionarios"] = &$pageTitleslegajos_funcionarios;


changeTextControlsToDate( "public.legajos_funcionarios" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.legajos_funcionarios"] = array();
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.legajos_funcionarios"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.personales";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.personales";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "personales";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.legajos_funcionarios"][0] = $masterParams;
				$masterTablesData["public.legajos_funcionarios"][0]["masterKeys"] = array();
	$masterTablesData["public.legajos_funcionarios"][0]["masterKeys"][]="per_cod";
				$masterTablesData["public.legajos_funcionarios"][0]["detailKeys"] = array();
	$masterTablesData["public.legajos_funcionarios"][0]["detailKeys"][]="leg_cod_personal";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.tipos_legajos";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.tipos_legajos";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "tipos_legajos";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.legajos_funcionarios"][1] = $masterParams;
				$masterTablesData["public.legajos_funcionarios"][1]["masterKeys"] = array();
	$masterTablesData["public.legajos_funcionarios"][1]["masterKeys"][]="tip_cod";
				$masterTablesData["public.legajos_funcionarios"][1]["detailKeys"] = array();
	$masterTablesData["public.legajos_funcionarios"][1]["detailKeys"][]="leg_cod_tipo";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_legajos_funcionarios()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "l.leg_cod,  l.leg_cod_personal,  p.per_nombre || ' ' || p.per_apellido AS nombre_completo,  l.leg_fecha,  l.leg_descripcion,  l.leg_cod_tipo,  tl.tip_descripcion AS tipo_legajo_descripcion,  l.leg_usuario,  l.leg_fecha_creacion,  l.leg_usuario_modificacion,  l.leg_fecha_modificacion,  l.leg_archivo,  p.dependencias_dep_cod,  d.dep_descripcion AS dependencias_descripcion,  l.leg_estado AS legajo_estado,  l.leg_hora_creacion,  l.leg_observacion_admin,  l.leg_anho_legajo,  l.leg_cantidad_horas_legajo";
$proto0["m_strFrom"] = "FROM \"public\".legajos AS l  LEFT OUTER JOIN \"public\".personales AS p ON l.leg_cod_personal = p.per_cod  LEFT OUTER JOIN \"public\".tipos_legajos AS tl ON l.leg_cod_tipo = tl.tip_cod  INNER JOIN \"public\".dependencias AS d ON p.dependencias_dep_cod = d.dep_cod";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "ORDER BY l.leg_cod DESC";
	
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
	"m_strName" => "leg_cod",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto6["m_sql"] = "l.leg_cod";
$proto6["m_srcTableName"] = "public.legajos_funcionarios";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cod_personal",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto8["m_sql"] = "l.leg_cod_personal";
$proto8["m_srcTableName"] = "public.legajos_funcionarios";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLNonParsed(array(
	"m_sql" => "p.per_nombre || ' ' || p.per_apellido"
));

$proto10["m_sql"] = "p.per_nombre || ' ' || p.per_apellido";
$proto10["m_srcTableName"] = "public.legajos_funcionarios";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "nombre_completo";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_fecha",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto12["m_sql"] = "l.leg_fecha";
$proto12["m_srcTableName"] = "public.legajos_funcionarios";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_descripcion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto14["m_sql"] = "l.leg_descripcion";
$proto14["m_srcTableName"] = "public.legajos_funcionarios";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cod_tipo",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto16["m_sql"] = "l.leg_cod_tipo";
$proto16["m_srcTableName"] = "public.legajos_funcionarios";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "tip_descripcion",
	"m_strTable" => "tl",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto18["m_sql"] = "tl.tip_descripcion";
$proto18["m_srcTableName"] = "public.legajos_funcionarios";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "tipo_legajo_descripcion";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_usuario",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto20["m_sql"] = "l.leg_usuario";
$proto20["m_srcTableName"] = "public.legajos_funcionarios";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_fecha_creacion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto22["m_sql"] = "l.leg_fecha_creacion";
$proto22["m_srcTableName"] = "public.legajos_funcionarios";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_usuario_modificacion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto24["m_sql"] = "l.leg_usuario_modificacion";
$proto24["m_srcTableName"] = "public.legajos_funcionarios";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_fecha_modificacion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto26["m_sql"] = "l.leg_fecha_modificacion";
$proto26["m_srcTableName"] = "public.legajos_funcionarios";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_archivo",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto28["m_sql"] = "l.leg_archivo";
$proto28["m_srcTableName"] = "public.legajos_funcionarios";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "dependencias_dep_cod",
	"m_strTable" => "p",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto30["m_sql"] = "p.dependencias_dep_cod";
$proto30["m_srcTableName"] = "public.legajos_funcionarios";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "dep_descripcion",
	"m_strTable" => "d",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto32["m_sql"] = "d.dep_descripcion";
$proto32["m_srcTableName"] = "public.legajos_funcionarios";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "dependencias_descripcion";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_estado",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto34["m_sql"] = "l.leg_estado";
$proto34["m_srcTableName"] = "public.legajos_funcionarios";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "legajo_estado";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_hora_creacion",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto36["m_sql"] = "l.leg_hora_creacion";
$proto36["m_srcTableName"] = "public.legajos_funcionarios";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_observacion_admin",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto38["m_sql"] = "l.leg_observacion_admin";
$proto38["m_srcTableName"] = "public.legajos_funcionarios";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_anho_legajo",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto40["m_sql"] = "l.leg_anho_legajo";
$proto40["m_srcTableName"] = "public.legajos_funcionarios";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "leg_cantidad_horas_legajo",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto42["m_sql"] = "l.leg_cantidad_horas_legajo";
$proto42["m_srcTableName"] = "public.legajos_funcionarios";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto44=array();
$proto44["m_link"] = "SQLL_MAIN";
			$proto45=array();
$proto45["m_strName"] = "public.legajos";
$proto45["m_srcTableName"] = "public.legajos_funcionarios";
$proto45["m_columns"] = array();
$proto45["m_columns"][] = "leg_cod";
$proto45["m_columns"][] = "leg_cod_personal";
$proto45["m_columns"][] = "leg_fecha";
$proto45["m_columns"][] = "leg_descripcion";
$proto45["m_columns"][] = "leg_cod_tipo";
$proto45["m_columns"][] = "leg_usuario";
$proto45["m_columns"][] = "leg_fecha_creacion";
$proto45["m_columns"][] = "leg_usuario_modificacion";
$proto45["m_columns"][] = "leg_fecha_modificacion";
$proto45["m_columns"][] = "leg_archivo";
$proto45["m_columns"][] = "leg_estado";
$proto45["m_columns"][] = "leg_observacion_admin";
$proto45["m_columns"][] = "leg_anho_legajo";
$proto45["m_columns"][] = "leg_cantidad_horas_legajo";
$proto45["m_columns"][] = "leg_hora_creacion";
$proto45["m_columns"][] = "leg_hora_modificacion";
$proto45["m_columns"][] = "origen";
$obj = new SQLTable($proto45);

$proto44["m_table"] = $obj;
$proto44["m_sql"] = "\"public\".legajos AS l";
$proto44["m_alias"] = "l";
$proto44["m_srcTableName"] = "public.legajos_funcionarios";
$proto46=array();
$proto46["m_sql"] = "";
$proto46["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto46["m_column"]=$obj;
$proto46["m_contained"] = array();
$proto46["m_strCase"] = "";
$proto46["m_havingmode"] = false;
$proto46["m_inBrackets"] = false;
$proto46["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto46);

$proto44["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto44);

$proto0["m_fromlist"][]=$obj;
												$proto48=array();
$proto48["m_link"] = "SQLL_LEFTJOIN";
			$proto49=array();
$proto49["m_strName"] = "public.personales";
$proto49["m_srcTableName"] = "public.legajos_funcionarios";
$proto49["m_columns"] = array();
$proto49["m_columns"][] = "per_cod";
$proto49["m_columns"][] = "categoria_cat_codigo";
$proto49["m_columns"][] = "departamentos_dep_cod";
$proto49["m_columns"][] = "dependencias_dep_cod";
$proto49["m_columns"][] = "paises_pai_cod";
$proto49["m_columns"][] = "ciudades_ciu_cod";
$proto49["m_columns"][] = "profesiones_pro_cod";
$proto49["m_columns"][] = "per_profesional";
$proto49["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto49["m_columns"][] = "per_institucion_origen";
$proto49["m_columns"][] = "cargos_car_cod";
$proto49["m_columns"][] = "per_nombre";
$proto49["m_columns"][] = "per_apellido";
$proto49["m_columns"][] = "per_ci";
$proto49["m_columns"][] = "per_sexo";
$proto49["m_columns"][] = "per_nacimiento";
$proto49["m_columns"][] = "per_est_civil";
$proto49["m_columns"][] = "per_gruposangre";
$proto49["m_columns"][] = "per_pcd";
$proto49["m_columns"][] = "per_domicilio";
$proto49["m_columns"][] = "per_barrio";
$proto49["m_columns"][] = "per_teleparticular";
$proto49["m_columns"][] = "per_telecelular";
$proto49["m_columns"][] = "per_email_part";
$proto49["m_columns"][] = "per_email_instit";
$proto49["m_columns"][] = "per_ruc";
$proto49["m_columns"][] = "per_contacto_eme";
$proto49["m_columns"][] = "per_tele_emer";
$proto49["m_columns"][] = "per_ingreso";
$proto49["m_columns"][] = "per_nombramiento";
$proto49["m_columns"][] = "per_estado";
$proto49["m_columns"][] = "per_usuario";
$proto49["m_columns"][] = "per_sede";
$obj = new SQLTable($proto49);

$proto48["m_table"] = $obj;
$proto48["m_sql"] = "LEFT OUTER JOIN \"public\".personales AS p ON l.leg_cod_personal = p.per_cod";
$proto48["m_alias"] = "p";
$proto48["m_srcTableName"] = "public.legajos_funcionarios";
$proto50=array();
$proto50["m_sql"] = "p.per_cod = l.leg_cod_personal";
$proto50["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_cod",
	"m_strTable" => "p",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto50["m_column"]=$obj;
$proto50["m_contained"] = array();
$proto50["m_strCase"] = "= l.leg_cod_personal";
$proto50["m_havingmode"] = false;
$proto50["m_inBrackets"] = false;
$proto50["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto50);

$proto48["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto48);

$proto0["m_fromlist"][]=$obj;
												$proto52=array();
$proto52["m_link"] = "SQLL_LEFTJOIN";
			$proto53=array();
$proto53["m_strName"] = "public.tipos_legajos";
$proto53["m_srcTableName"] = "public.legajos_funcionarios";
$proto53["m_columns"] = array();
$proto53["m_columns"][] = "tip_cod";
$proto53["m_columns"][] = "tip_descripcion";
$proto53["m_columns"][] = "tip_eliminable";
$proto53["m_columns"][] = "tip_tiempo_eliminable";
$obj = new SQLTable($proto53);

$proto52["m_table"] = $obj;
$proto52["m_sql"] = "LEFT OUTER JOIN \"public\".tipos_legajos AS tl ON l.leg_cod_tipo = tl.tip_cod";
$proto52["m_alias"] = "tl";
$proto52["m_srcTableName"] = "public.legajos_funcionarios";
$proto54=array();
$proto54["m_sql"] = "tl.tip_cod = l.leg_cod_tipo";
$proto54["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "tip_cod",
	"m_strTable" => "tl",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto54["m_column"]=$obj;
$proto54["m_contained"] = array();
$proto54["m_strCase"] = "= l.leg_cod_tipo";
$proto54["m_havingmode"] = false;
$proto54["m_inBrackets"] = false;
$proto54["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto54);

$proto52["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto52);

$proto0["m_fromlist"][]=$obj;
												$proto56=array();
$proto56["m_link"] = "SQLL_INNERJOIN";
			$proto57=array();
$proto57["m_strName"] = "public.dependencias";
$proto57["m_srcTableName"] = "public.legajos_funcionarios";
$proto57["m_columns"] = array();
$proto57["m_columns"][] = "dep_cod";
$proto57["m_columns"][] = "dep_descripcion_corta";
$proto57["m_columns"][] = "dep_descripcion";
$proto57["m_columns"][] = "dep_padre";
$proto57["m_columns"][] = "dep_estado";
$obj = new SQLTable($proto57);

$proto56["m_table"] = $obj;
$proto56["m_sql"] = "INNER JOIN \"public\".dependencias AS d ON p.dependencias_dep_cod = d.dep_cod";
$proto56["m_alias"] = "d";
$proto56["m_srcTableName"] = "public.legajos_funcionarios";
$proto58=array();
$proto58["m_sql"] = "d.dep_cod = p.dependencias_dep_cod";
$proto58["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "dep_cod",
	"m_strTable" => "d",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto58["m_column"]=$obj;
$proto58["m_contained"] = array();
$proto58["m_strCase"] = "= p.dependencias_dep_cod";
$proto58["m_havingmode"] = false;
$proto58["m_inBrackets"] = false;
$proto58["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto58);

$proto56["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto56);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto60=array();
						$obj = new SQLField(array(
	"m_strName" => "leg_cod",
	"m_strTable" => "l",
	"m_srcTableName" => "public.legajos_funcionarios"
));

$proto60["m_column"]=$obj;
$proto60["m_bAsc"] = 0;
$proto60["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto60);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="public.legajos_funcionarios";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_legajos_funcionarios = createSqlQuery_legajos_funcionarios();


	
		;

																			

$tdatalegajos_funcionarios[".sqlquery"] = $queryData_legajos_funcionarios;



include_once(getabspath("include/legajos_funcionarios_events.php"));
$tdatalegajos_funcionarios[".hasEvents"] = true;

?>