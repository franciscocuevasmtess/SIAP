<?php
$tdatapersonales = array();
$tdatapersonales[".searchableFields"] = array();
$tdatapersonales[".ShortName"] = "personales";
$tdatapersonales[".OwnerID"] = "";
$tdatapersonales[".OriginalTable"] = "public.personales";


$tdatapersonales[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatapersonales[".originalPagesByType"] = $tdatapersonales[".pagesByType"];
$tdatapersonales[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatapersonales[".originalPages"] = $tdatapersonales[".pages"];
$tdatapersonales[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatapersonales[".originalDefaultPages"] = $tdatapersonales[".defaultPages"];

//	field labels
$fieldLabelspersonales = array();
$fieldToolTipspersonales = array();
$pageTitlespersonales = array();
$placeHolderspersonales = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelspersonales["Spanish"] = array();
	$fieldToolTipspersonales["Spanish"] = array();
	$placeHolderspersonales["Spanish"] = array();
	$pageTitlespersonales["Spanish"] = array();
	$fieldLabelspersonales["Spanish"]["per_cod"] = "Código";
	$fieldToolTipspersonales["Spanish"]["per_cod"] = "";
	$placeHolderspersonales["Spanish"]["per_cod"] = "";
	$fieldLabelspersonales["Spanish"]["dependencias_dep_cod"] = "Dependencia";
	$fieldToolTipspersonales["Spanish"]["dependencias_dep_cod"] = "";
	$placeHolderspersonales["Spanish"]["dependencias_dep_cod"] = "";
	$fieldLabelspersonales["Spanish"]["paises_pai_cod"] = "Pais";
	$fieldToolTipspersonales["Spanish"]["paises_pai_cod"] = "";
	$placeHolderspersonales["Spanish"]["paises_pai_cod"] = "";
	$fieldLabelspersonales["Spanish"]["ciudades_ciu_cod"] = "Ciudad";
	$fieldToolTipspersonales["Spanish"]["ciudades_ciu_cod"] = "";
	$placeHolderspersonales["Spanish"]["ciudades_ciu_cod"] = "";
	$fieldLabelspersonales["Spanish"]["profesiones_pro_cod"] = "Profesion";
	$fieldToolTipspersonales["Spanish"]["profesiones_pro_cod"] = "";
	$placeHolderspersonales["Spanish"]["profesiones_pro_cod"] = "";
	$fieldLabelspersonales["Spanish"]["per_profesional"] = "Profesional";
	$fieldToolTipspersonales["Spanish"]["per_profesional"] = "";
	$placeHolderspersonales["Spanish"]["per_profesional"] = "";
	$fieldLabelspersonales["Spanish"]["tipo_funcionario_tfun_cod"] = "Tipo de Funcionario";
	$fieldToolTipspersonales["Spanish"]["tipo_funcionario_tfun_cod"] = "";
	$placeHolderspersonales["Spanish"]["tipo_funcionario_tfun_cod"] = "";
	$fieldLabelspersonales["Spanish"]["per_institucion_origen"] = "Institución de origen";
	$fieldToolTipspersonales["Spanish"]["per_institucion_origen"] = "";
	$placeHolderspersonales["Spanish"]["per_institucion_origen"] = "";
	$fieldLabelspersonales["Spanish"]["cargos_car_cod"] = "Cargo y Categoría";
	$fieldToolTipspersonales["Spanish"]["cargos_car_cod"] = "";
	$placeHolderspersonales["Spanish"]["cargos_car_cod"] = "";
	$fieldLabelspersonales["Spanish"]["per_nombre"] = "Nombre";
	$fieldToolTipspersonales["Spanish"]["per_nombre"] = "";
	$placeHolderspersonales["Spanish"]["per_nombre"] = "";
	$fieldLabelspersonales["Spanish"]["per_apellido"] = "Apellido";
	$fieldToolTipspersonales["Spanish"]["per_apellido"] = "";
	$placeHolderspersonales["Spanish"]["per_apellido"] = "";
	$fieldLabelspersonales["Spanish"]["per_ci"] = "Cédula";
	$fieldToolTipspersonales["Spanish"]["per_ci"] = "";
	$placeHolderspersonales["Spanish"]["per_ci"] = "";
	$fieldLabelspersonales["Spanish"]["per_sexo"] = "Sexo";
	$fieldToolTipspersonales["Spanish"]["per_sexo"] = "";
	$placeHolderspersonales["Spanish"]["per_sexo"] = "";
	$fieldLabelspersonales["Spanish"]["per_nacimiento"] = "Fecha Nacimiento";
	$fieldToolTipspersonales["Spanish"]["per_nacimiento"] = "";
	$placeHolderspersonales["Spanish"]["per_nacimiento"] = "";
	$fieldLabelspersonales["Spanish"]["per_est_civil"] = "Estado Civil";
	$fieldToolTipspersonales["Spanish"]["per_est_civil"] = "";
	$placeHolderspersonales["Spanish"]["per_est_civil"] = "";
	$fieldLabelspersonales["Spanish"]["per_gruposangre"] = "Grupo Sanguineo";
	$fieldToolTipspersonales["Spanish"]["per_gruposangre"] = "";
	$placeHolderspersonales["Spanish"]["per_gruposangre"] = "";
	$fieldLabelspersonales["Spanish"]["per_pcd"] = "PCD";
	$fieldToolTipspersonales["Spanish"]["per_pcd"] = "";
	$placeHolderspersonales["Spanish"]["per_pcd"] = "";
	$fieldLabelspersonales["Spanish"]["per_domicilio"] = "Domicilio";
	$fieldToolTipspersonales["Spanish"]["per_domicilio"] = "";
	$placeHolderspersonales["Spanish"]["per_domicilio"] = "";
	$fieldLabelspersonales["Spanish"]["per_barrio"] = "Barrio";
	$fieldToolTipspersonales["Spanish"]["per_barrio"] = "";
	$placeHolderspersonales["Spanish"]["per_barrio"] = "";
	$fieldLabelspersonales["Spanish"]["per_teleparticular"] = "Telefono";
	$fieldToolTipspersonales["Spanish"]["per_teleparticular"] = "";
	$placeHolderspersonales["Spanish"]["per_teleparticular"] = "";
	$fieldLabelspersonales["Spanish"]["per_telecelular"] = "Celular";
	$fieldToolTipspersonales["Spanish"]["per_telecelular"] = "";
	$placeHolderspersonales["Spanish"]["per_telecelular"] = "";
	$fieldLabelspersonales["Spanish"]["per_email_part"] = "Email";
	$fieldToolTipspersonales["Spanish"]["per_email_part"] = "";
	$placeHolderspersonales["Spanish"]["per_email_part"] = "";
	$fieldLabelspersonales["Spanish"]["per_email_instit"] = "Email Institucional";
	$fieldToolTipspersonales["Spanish"]["per_email_instit"] = "";
	$placeHolderspersonales["Spanish"]["per_email_instit"] = "";
	$fieldLabelspersonales["Spanish"]["per_ruc"] = "RUC";
	$fieldToolTipspersonales["Spanish"]["per_ruc"] = "";
	$placeHolderspersonales["Spanish"]["per_ruc"] = "";
	$fieldLabelspersonales["Spanish"]["per_contacto_eme"] = "Contacto de Emergencia";
	$fieldToolTipspersonales["Spanish"]["per_contacto_eme"] = "";
	$placeHolderspersonales["Spanish"]["per_contacto_eme"] = "";
	$fieldLabelspersonales["Spanish"]["per_tele_emer"] = "Telefono Contacto";
	$fieldToolTipspersonales["Spanish"]["per_tele_emer"] = "";
	$placeHolderspersonales["Spanish"]["per_tele_emer"] = "";
	$fieldLabelspersonales["Spanish"]["per_ingreso"] = "Fecha de Ingreso";
	$fieldToolTipspersonales["Spanish"]["per_ingreso"] = "";
	$placeHolderspersonales["Spanish"]["per_ingreso"] = "";
	$fieldLabelspersonales["Spanish"]["per_nombramiento"] = "Fecha de Nombramiento";
	$fieldToolTipspersonales["Spanish"]["per_nombramiento"] = "";
	$placeHolderspersonales["Spanish"]["per_nombramiento"] = "";
	$fieldLabelspersonales["Spanish"]["per_estado"] = "Estado";
	$fieldToolTipspersonales["Spanish"]["per_estado"] = "";
	$placeHolderspersonales["Spanish"]["per_estado"] = "";
	$fieldLabelspersonales["Spanish"]["per_sede"] = "Sede";
	$fieldToolTipspersonales["Spanish"]["per_sede"] = "";
	$placeHolderspersonales["Spanish"]["per_sede"] = "";
	$fieldLabelspersonales["Spanish"]["edad"] = "Edad";
	$fieldToolTipspersonales["Spanish"]["edad"] = "";
	$placeHolderspersonales["Spanish"]["edad"] = "";
	$fieldLabelspersonales["Spanish"]["departamentos_dep_cod"] = "Departamento";
	$fieldToolTipspersonales["Spanish"]["departamentos_dep_cod"] = "";
	$placeHolderspersonales["Spanish"]["departamentos_dep_cod"] = "";
	$pageTitlespersonales["Spanish"]["add"] = "Funcionario, Añadir nuevo";
	$pageTitlespersonales["Spanish"]["edit"] = "Funcionario, Editar [{%per_cod}]";
	$pageTitlespersonales["Spanish"]["list"] = "Funcionarios";
	if (count($fieldToolTipspersonales["Spanish"]))
		$tdatapersonales[".isUseToolTips"] = true;
}


	$tdatapersonales[".NCSearch"] = true;



$tdatapersonales[".shortTableName"] = "personales";
$tdatapersonales[".nSecOptions"] = 0;

$tdatapersonales[".mainTableOwnerID"] = "";
$tdatapersonales[".entityType"] = 0;
$tdatapersonales[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatapersonales[".strOriginalTableName"] = "public.personales";

	



$tdatapersonales[".showAddInPopup"] = false;

$tdatapersonales[".showEditInPopup"] = false;

$tdatapersonales[".showViewInPopup"] = false;

$tdatapersonales[".listAjax"] = false;
//	temporary
//$tdatapersonales[".listAjax"] = false;

	$tdatapersonales[".audit"] = true;

	$tdatapersonales[".locking"] = false;


$pages = $tdatapersonales[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatapersonales[".edit"] = true;
	$tdatapersonales[".afterEditAction"] = 0;
	$tdatapersonales[".closePopupAfterEdit"] = 1;
	$tdatapersonales[".afterEditActionDetTable"] = "funcionarios_codigo_reloj";
}

if( $pages[PAGE_ADD] ) {
$tdatapersonales[".add"] = true;
$tdatapersonales[".afterAddAction"] = 0;
$tdatapersonales[".closePopupAfterAdd"] = 1;
$tdatapersonales[".afterAddActionDetTable"] = "funcionarios_codigo_reloj";
}

if( $pages[PAGE_LIST] ) {
	$tdatapersonales[".list"] = true;
}



$tdatapersonales[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatapersonales[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatapersonales[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatapersonales[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatapersonales[".printFriendly"] = true;
}



$tdatapersonales[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatapersonales[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatapersonales[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatapersonales[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																								

$tdatapersonales[".ajaxCodeSnippetAdded"] = false;

$tdatapersonales[".buttonsAdded"] = false;

$tdatapersonales[".addPageEvents"] = false;

// use timepicker for search panel
$tdatapersonales[".isUseTimeForSearch"] = false;


$tdatapersonales[".badgeColor"] = "778899";


$tdatapersonales[".allSearchFields"] = array();
$tdatapersonales[".filterFields"] = array();
$tdatapersonales[".requiredSearchFields"] = array();

$tdatapersonales[".googleLikeFields"] = array();
$tdatapersonales[".googleLikeFields"][] = "per_cod";
$tdatapersonales[".googleLikeFields"][] = "departamentos_dep_cod";
$tdatapersonales[".googleLikeFields"][] = "dependencias_dep_cod";
$tdatapersonales[".googleLikeFields"][] = "paises_pai_cod";
$tdatapersonales[".googleLikeFields"][] = "ciudades_ciu_cod";
$tdatapersonales[".googleLikeFields"][] = "profesiones_pro_cod";
$tdatapersonales[".googleLikeFields"][] = "tipo_funcionario_tfun_cod";
$tdatapersonales[".googleLikeFields"][] = "per_institucion_origen";
$tdatapersonales[".googleLikeFields"][] = "cargos_car_cod";
$tdatapersonales[".googleLikeFields"][] = "per_nombre";
$tdatapersonales[".googleLikeFields"][] = "per_apellido";
$tdatapersonales[".googleLikeFields"][] = "per_ci";
$tdatapersonales[".googleLikeFields"][] = "per_sexo";
$tdatapersonales[".googleLikeFields"][] = "per_nacimiento";
$tdatapersonales[".googleLikeFields"][] = "edad";
$tdatapersonales[".googleLikeFields"][] = "per_est_civil";
$tdatapersonales[".googleLikeFields"][] = "per_gruposangre";
$tdatapersonales[".googleLikeFields"][] = "per_domicilio";
$tdatapersonales[".googleLikeFields"][] = "per_barrio";
$tdatapersonales[".googleLikeFields"][] = "per_teleparticular";
$tdatapersonales[".googleLikeFields"][] = "per_telecelular";
$tdatapersonales[".googleLikeFields"][] = "per_email_part";
$tdatapersonales[".googleLikeFields"][] = "per_email_instit";
$tdatapersonales[".googleLikeFields"][] = "per_ruc";
$tdatapersonales[".googleLikeFields"][] = "per_contacto_eme";
$tdatapersonales[".googleLikeFields"][] = "per_tele_emer";
$tdatapersonales[".googleLikeFields"][] = "per_ingreso";
$tdatapersonales[".googleLikeFields"][] = "per_nombramiento";
$tdatapersonales[".googleLikeFields"][] = "per_estado";
$tdatapersonales[".googleLikeFields"][] = "per_profesional";
$tdatapersonales[".googleLikeFields"][] = "per_pcd";
$tdatapersonales[".googleLikeFields"][] = "per_sede";



$tdatapersonales[".tableType"] = "list";

$tdatapersonales[".printerPageOrientation"] = 0;
$tdatapersonales[".nPrinterPageScale"] = 100;

$tdatapersonales[".nPrinterSplitRecords"] = 40;

$tdatapersonales[".geocodingEnabled"] = false;










$tdatapersonales[".pageSize"] = 20;

$tdatapersonales[".warnLeavingPages"] = true;



$tstrOrderBy = "ORDER BY per_apellido";
$tdatapersonales[".strOrderBy"] = $tstrOrderBy;

$tdatapersonales[".orderindexes"] = array();
			$tdatapersonales[".orderindexes"][] = array(11, (1 ? "ASC" : "DESC"), "per_apellido");


$tdatapersonales[".sqlHead"] = "SELECT per_cod,  departamentos_dep_cod,  dependencias_dep_cod,  paises_pai_cod,  ciudades_ciu_cod,  profesiones_pro_cod,  tipo_funcionario_tfun_cod,  per_institucion_origen,  cargos_car_cod,  per_nombre,  per_apellido,  per_ci,  per_sexo,  per_nacimiento,  edad_calculada(per_nacimiento) AS edad,  per_est_civil,  per_gruposangre,  per_domicilio,  per_barrio,  per_teleparticular,  per_telecelular,  per_email_part,  per_email_instit,  per_ruc,  per_contacto_eme,  per_tele_emer,  per_ingreso,  per_nombramiento,  per_estado,  per_profesional,  per_pcd,  per_sede";
$tdatapersonales[".sqlFrom"] = "FROM \"public\".personales";
$tdatapersonales[".sqlWhereExpr"] = "(per_estado =1)";
$tdatapersonales[".sqlTail"] = "";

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
$tdatapersonales[".arrGridTabs"] = $arrGridTabs;









//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapersonales[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapersonales[".arrGroupsPerPage"] = $arrGPP;

$tdatapersonales[".highlightSearchResults"] = true;

$tableKeyspersonales = array();
$tableKeyspersonales[] = "per_cod";
$tdatapersonales[".Keys"] = $tableKeyspersonales;


$tdatapersonales[".hideMobileList"] = array();




//	per_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "per_cod";
	$fdata["GoodName"] = "per_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_cod");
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


	$tdatapersonales["per_cod"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_cod";
//	departamentos_dep_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "departamentos_dep_cod";
	$fdata["GoodName"] = "departamentos_dep_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","departamentos_dep_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "departamentos_dep_cod";

		$fdata["sourceSingle"] = "departamentos_dep_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "departamentos_dep_cod";

	
	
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
	$edata["LookupTable"] = "public.departamentos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "dep_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "departamento";

	

	
	$edata["LookupOrderBy"] = "dep_cod";

	
		$edata["UseCategory"] = true;
	$edata["categoryFields"] = array();
	$edata["categoryFields"][] = array( "main" => "paises_pai_cod", "lookup" => "dep_cod_pais" );

	
	
				//dependent dropdowns @deprecated data ?
	$edata["DependentLookups"] = array();
	$edata["DependentLookups"][] = "ciudades_ciu_cod";

	
	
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


	$tdatapersonales["departamentos_dep_cod"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "departamentos_dep_cod";
//	dependencias_dep_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "dependencias_dep_cod";
	$fdata["GoodName"] = "dependencias_dep_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","dependencias_dep_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "dependencias_dep_cod";

		$fdata["sourceSingle"] = "dependencias_dep_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "dependencias_dep_cod";

	
	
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
	$edata["LookupTable"] = "public.dependencias";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "dep_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "dep_descripcion";

	

	
	$edata["LookupOrderBy"] = "dep_cod";

	
	
	
	

	
	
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


	$tdatapersonales["dependencias_dep_cod"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "dependencias_dep_cod";
//	paises_pai_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "paises_pai_cod";
	$fdata["GoodName"] = "paises_pai_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","paises_pai_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "paises_pai_cod";

		$fdata["sourceSingle"] = "paises_pai_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "paises_pai_cod";

	
	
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
	$edata["LookupTable"] = "public.paises";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "pai_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "pai_descri";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	
				//dependent dropdowns @deprecated data ?
	$edata["DependentLookups"] = array();
	$edata["DependentLookups"][] = "departamentos_dep_cod";

	
	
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


	$tdatapersonales["paises_pai_cod"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "paises_pai_cod";
//	ciudades_ciu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "ciudades_ciu_cod";
	$fdata["GoodName"] = "ciudades_ciu_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","ciudades_ciu_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "ciudades_ciu_cod";

		$fdata["sourceSingle"] = "ciudades_ciu_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "ciudades_ciu_cod";

	
	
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
	$edata["LookupTable"] = "public.ciudades";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "ciu_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "ciu_descri";

	

	
	$edata["LookupOrderBy"] = "ciu_descri";

	
		$edata["UseCategory"] = true;
	$edata["categoryFields"] = array();
	$edata["categoryFields"][] = array( "main" => "departamentos_dep_cod", "lookup" => "ciu_cod_departamento" );

	
	

	
	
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


	$tdatapersonales["ciudades_ciu_cod"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "ciudades_ciu_cod";
//	profesiones_pro_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "profesiones_pro_cod";
	$fdata["GoodName"] = "profesiones_pro_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","profesiones_pro_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "profesiones_pro_cod";

		$fdata["sourceSingle"] = "profesiones_pro_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "profesiones_pro_cod";

	
	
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
	$edata["LookupTable"] = "public.profesiones";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "pro_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "pro_descri";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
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


	$tdatapersonales["profesiones_pro_cod"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "profesiones_pro_cod";
//	tipo_funcionario_tfun_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "tipo_funcionario_tfun_cod";
	$fdata["GoodName"] = "tipo_funcionario_tfun_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","tipo_funcionario_tfun_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "tipo_funcionario_tfun_cod";

		$fdata["sourceSingle"] = "tipo_funcionario_tfun_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tipo_funcionario_tfun_cod";

	
	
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
	$edata["LookupTable"] = "public.tipo_funcionario";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "tfun_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "tfun_descri";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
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


	$tdatapersonales["tipo_funcionario_tfun_cod"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "tipo_funcionario_tfun_cod";
//	per_institucion_origen
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "per_institucion_origen";
	$fdata["GoodName"] = "per_institucion_origen";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_institucion_origen");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "per_institucion_origen";

		$fdata["sourceSingle"] = "per_institucion_origen";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_institucion_origen";

	
	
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
	$edata["LookupTable"] = "public.instituciones_origen";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "ins_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "ins_nombre";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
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


	$tdatapersonales["per_institucion_origen"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_institucion_origen";
//	cargos_car_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "cargos_car_cod";
	$fdata["GoodName"] = "cargos_car_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","cargos_car_cod");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "cargos_car_cod";

		$fdata["sourceSingle"] = "cargos_car_cod";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "cargos_car_cod";

	
	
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
	$edata["LookupTable"] = "public.cargos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "car_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "car_descri";

	

	
	$edata["LookupOrderBy"] = "car_cod";

	
	
	
	

	
	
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


	$tdatapersonales["cargos_car_cod"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "cargos_car_cod";
//	per_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "per_nombre";
	$fdata["GoodName"] = "per_nombre";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_nombre");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_nombre";

		$fdata["sourceSingle"] = "per_nombre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_nombre";

	
	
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


	$tdatapersonales["per_nombre"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_nombre";
//	per_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "per_apellido";
	$fdata["GoodName"] = "per_apellido";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_apellido");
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


	$tdatapersonales["per_apellido"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_apellido";
//	per_ci
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "per_ci";
	$fdata["GoodName"] = "per_ci";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_ci");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_ci";

		$fdata["sourceSingle"] = "per_ci";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_ci";

	
	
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
			$edata["EditParams"].= " maxlength=20";

		$edata["controlWidth"] = 200;

//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
			$edata["validateAs"]["basicValidate"][] = "DenyDuplicated";
	$edata["validateAs"]["customMessages"]["DenyDuplicated"] = array("message" => "Value %value% already exists", "messageType" => "Text");

	
//	End validation

	
			
	
		$edata["denyDuplicates"] = true;

	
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


	$tdatapersonales["per_ci"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_ci";
//	per_sexo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "per_sexo";
	$fdata["GoodName"] = "per_sexo";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_sexo");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "per_sexo";

		$fdata["sourceSingle"] = "per_sexo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_sexo";

	
	
			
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
	$edata["LookupTable"] = "public.sexos";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "sex_cod";
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "sex_descripcion";

	

	
	$edata["LookupOrderBy"] = "sex_descripcion";

	
	
	
	

	
	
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


	$tdatapersonales["per_sexo"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_sexo";
//	per_nacimiento
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "per_nacimiento";
	$fdata["GoodName"] = "per_nacimiento";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_nacimiento");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "per_nacimiento";

		$fdata["sourceSingle"] = "per_nacimiento";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_nacimiento";

	
	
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


	$tdatapersonales["per_nacimiento"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_nacimiento";
//	edad
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "edad";
	$fdata["GoodName"] = "edad";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("public_personales","edad");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "edad";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "edad_calculada(per_nacimiento)";

	
	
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


	$tdatapersonales["edad"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "edad";
//	per_est_civil
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "per_est_civil";
	$fdata["GoodName"] = "per_est_civil";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_est_civil");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_est_civil";

		$fdata["sourceSingle"] = "per_est_civil";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_est_civil";

	
	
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
	$edata["LookupTable"] = "estado_civil";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "ref_cod";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "ref_descripcion";

	

	
	$edata["LookupOrderBy"] = "ref_cod";

	
	
	
	

	
	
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


	$tdatapersonales["per_est_civil"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_est_civil";
//	per_gruposangre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "per_gruposangre";
	$fdata["GoodName"] = "per_gruposangre";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_gruposangre");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_gruposangre";

		$fdata["sourceSingle"] = "per_gruposangre";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_gruposangre";

	
	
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
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "ref_valor";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "ref_descripcion";

				$edata["LookupWhereCode"] = true;


	
	$edata["LookupOrderBy"] = "ref_descripcion";

	
	
	
	

	
	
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


	$tdatapersonales["per_gruposangre"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_gruposangre";
//	per_domicilio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "per_domicilio";
	$fdata["GoodName"] = "per_domicilio";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_domicilio");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_domicilio";

		$fdata["sourceSingle"] = "per_domicilio";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_domicilio";

	
	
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


	$tdatapersonales["per_domicilio"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_domicilio";
//	per_barrio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "per_barrio";
	$fdata["GoodName"] = "per_barrio";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_barrio");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_barrio";

		$fdata["sourceSingle"] = "per_barrio";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_barrio";

	
	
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
			$edata["EditParams"].= " maxlength=30";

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


	$tdatapersonales["per_barrio"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_barrio";
//	per_teleparticular
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "per_teleparticular";
	$fdata["GoodName"] = "per_teleparticular";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_teleparticular");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_teleparticular";

		$fdata["sourceSingle"] = "per_teleparticular";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_teleparticular";

	
	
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
			$edata["EditParams"].= " maxlength=30";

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


	$tdatapersonales["per_teleparticular"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_teleparticular";
//	per_telecelular
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "per_telecelular";
	$fdata["GoodName"] = "per_telecelular";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_telecelular");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_telecelular";

		$fdata["sourceSingle"] = "per_telecelular";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_telecelular";

	
	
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
			$edata["EditParams"].= " maxlength=30";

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


	$tdatapersonales["per_telecelular"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_telecelular";
//	per_email_part
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "per_email_part";
	$fdata["GoodName"] = "per_email_part";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_email_part");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_email_part";

		$fdata["sourceSingle"] = "per_email_part";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_email_part";

	
	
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


	$tdatapersonales["per_email_part"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_email_part";
//	per_email_instit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "per_email_instit";
	$fdata["GoodName"] = "per_email_instit";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_email_instit");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_email_instit";

		$fdata["sourceSingle"] = "per_email_instit";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_email_instit";

	
	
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


	$tdatapersonales["per_email_instit"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_email_instit";
//	per_ruc
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "per_ruc";
	$fdata["GoodName"] = "per_ruc";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_ruc");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_ruc";

		$fdata["sourceSingle"] = "per_ruc";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_ruc";

	
	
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
			$edata["EditParams"].= " maxlength=40";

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


	$tdatapersonales["per_ruc"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_ruc";
//	per_contacto_eme
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "per_contacto_eme";
	$fdata["GoodName"] = "per_contacto_eme";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_contacto_eme");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_contacto_eme";

		$fdata["sourceSingle"] = "per_contacto_eme";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_contacto_eme";

	
	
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


	$tdatapersonales["per_contacto_eme"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_contacto_eme";
//	per_tele_emer
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "per_tele_emer";
	$fdata["GoodName"] = "per_tele_emer";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_tele_emer");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_tele_emer";

		$fdata["sourceSingle"] = "per_tele_emer";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_tele_emer";

	
	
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
			$edata["EditParams"].= " maxlength=20";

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


	$tdatapersonales["per_tele_emer"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_tele_emer";
//	per_ingreso
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "per_ingreso";
	$fdata["GoodName"] = "per_ingreso";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_ingreso");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "per_ingreso";

		$fdata["sourceSingle"] = "per_ingreso";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_ingreso";

	
	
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


	$tdatapersonales["per_ingreso"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_ingreso";
//	per_nombramiento
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "per_nombramiento";
	$fdata["GoodName"] = "per_nombramiento";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_nombramiento");
	$fdata["FieldType"] = 7;


	
	
			

		$fdata["strField"] = "per_nombramiento";

		$fdata["sourceSingle"] = "per_nombramiento";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_nombramiento";

	
	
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


	$tdatapersonales["per_nombramiento"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_nombramiento";
//	per_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "per_estado";
	$fdata["GoodName"] = "per_estado";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_estado");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "per_estado";

		$fdata["sourceSingle"] = "per_estado";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_estado";

	
	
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
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdatapersonales["per_estado"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_estado";
//	per_profesional
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 30;
	$fdata["strName"] = "per_profesional";
	$fdata["GoodName"] = "per_profesional";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_profesional");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "per_profesional";

		$fdata["sourceSingle"] = "per_profesional";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_profesional";

	
	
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
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdatapersonales["per_profesional"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_profesional";
//	per_pcd
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 31;
	$fdata["strName"] = "per_pcd";
	$fdata["GoodName"] = "per_pcd";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_pcd");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "per_pcd";

		$fdata["sourceSingle"] = "per_pcd";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_pcd";

	
	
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
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdatapersonales["per_pcd"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_pcd";
//	per_sede
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 32;
	$fdata["strName"] = "per_sede";
	$fdata["GoodName"] = "per_sede";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("public_personales","per_sede");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "per_sede";

		$fdata["sourceSingle"] = "per_sede";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_sede";

	
	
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
	$edata["LinkFieldType"] = 3;
	$edata["DisplayField"] = "sed_descripcion";

	

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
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


	$tdatapersonales["per_sede"] = $fdata;
		$tdatapersonales[".searchableFields"][] = "per_sede";


$tables_data["public.personales"]=&$tdatapersonales;
$field_labels["public_personales"] = &$fieldLabelspersonales;
$fieldToolTips["public_personales"] = &$fieldToolTipspersonales;
$placeHolders["public_personales"] = &$placeHolderspersonales;
$page_titles["public_personales"] = &$pageTitlespersonales;


changeTextControlsToDate( "public.personales" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["public.personales"] = array();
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


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="rel_cod_persona";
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


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="con_cod_personal";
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


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="leg_cod_personal";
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


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="tur_cod_personal";
//	funcionarios_codigo_reloj
	
	

		$dIndex = 4;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="funcionarios_codigo_reloj";
		$detailsParam["dOriginalTable"] = "public.codigos_reloj";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "funcionarios_codigo_reloj";
	$detailsParam["dCaptionTable"] = GetTableCaption("funcionarios_codigo_reloj");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="rel_cod_persona";
//	importar_marcaciones
	
	

		$dIndex = 5;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="importar_marcaciones";
		$detailsParam["dOriginalTable"] = "public.registros_entrada_salida";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "importar_marcaciones";
	$detailsParam["dCaptionTable"] = GetTableCaption("importar_marcaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="reg_cod_personal";
//	marcaciones
	
	

		$dIndex = 6;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="marcaciones";
		$detailsParam["dOriginalTable"] = "public.marcaciones_observaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "marcaciones";
	$detailsParam["dCaptionTable"] = GetTableCaption("marcaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="reg_cod_persona";
//	marcaciones_funcionarios
	
	

		$dIndex = 7;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="marcaciones_funcionarios";
		$detailsParam["dOriginalTable"] = "public.marcaciones_observaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "marcaciones_funcionarios";
	$detailsParam["dCaptionTable"] = GetTableCaption("marcaciones_funcionarios");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="reg_cod_persona";
//	marcaciones_fechas
	
	

		$dIndex = 8;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="marcaciones_fechas";
		$detailsParam["dOriginalTable"] = "public.marcaciones_observaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "marcaciones_fechas";
	$detailsParam["dCaptionTable"] = GetTableCaption("marcaciones_fechas");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="reg_cod_persona";
//	marcaciones_funcionarios_horas
	
	

		$dIndex = 9;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="marcaciones_funcionarios_horas";
		$detailsParam["dOriginalTable"] = "public.marcaciones_observaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "marcaciones_funcionarios_horas";
	$detailsParam["dCaptionTable"] = GetTableCaption("marcaciones_funcionarios_horas");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="reg_cod_persona";
//	turnos_funcionarios
	
	

		$dIndex = 10;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="turnos_funcionarios";
		$detailsParam["dOriginalTable"] = "public.turnos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "turnos_funcionarios";
	$detailsParam["dCaptionTable"] = GetTableCaption("turnos_funcionarios");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="tur_cod_personal";
//	usuarios_dependencias
	
	

		$dIndex = 11;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="usuarios_dependencias";
		$detailsParam["dOriginalTable"] = "public.usuarios";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "usuarios_dependencias";
	$detailsParam["dCaptionTable"] = GetTableCaption("usuarios_dependencias");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="usu_personal";
//	public.compensaciones
	
	

		$dIndex = 12;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.compensaciones";
		$detailsParam["dOriginalTable"] = "public.compensaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "compensaciones";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_compensaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="com_cod_personal";
//	public.detalle_ocurrencias
	
	

		$dIndex = 13;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.detalle_ocurrencias";
		$detailsParam["dOriginalTable"] = "public.detalle_ocurrencias";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "detalle_ocurrencias";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_detalle_ocurrencias");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="det_cod_persona";
//	public.faltas
	
	

		$dIndex = 14;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.faltas";
		$detailsParam["dOriginalTable"] = "public.faltas";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "faltas";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_faltas");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="fal_cod_personal";
//	public.generar_compensaciones
	
	

		$dIndex = 15;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.generar_compensaciones";
		$detailsParam["dOriginalTable"] = "public.generar_compensaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "generar_compensaciones";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_generar_compensaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="gen_cod_personal";
//	public.horas_personales
	
	

		$dIndex = 16;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.horas_personales";
		$detailsParam["dOriginalTable"] = "public.horas_personales";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "horas_personales";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_horas_personales");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="hor_cod_personal";
//	public.observaciones_asistencia
	
	

		$dIndex = 17;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.observaciones_asistencia";
		$detailsParam["dOriginalTable"] = "public.observaciones_asistencia";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "observaciones_asistencia";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_observaciones_asistencia");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="obs_cod_personal";
//	public.usuarios
	
	

		$dIndex = 18;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.usuarios";
		$detailsParam["dOriginalTable"] = "public.usuarios";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "usuarios";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_usuarios");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="usu_personal";
//	public.tolerancias_especiales
	
	

		$dIndex = 19;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.tolerancias_especiales";
		$detailsParam["dOriginalTable"] = "public.tolerancias_especiales";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "tolerancias_especiales";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_tolerancias_especiales");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="tol_cod_personal";
//	public.vacaciones
	
	

		$dIndex = 20;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.vacaciones";
		$detailsParam["dOriginalTable"] = "public.vacaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "vacaciones";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_vacaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="vac_cod_personal";
//	public.idiomas
	
	

		$dIndex = 21;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.idiomas";
		$detailsParam["dOriginalTable"] = "public.idiomas";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "idiomas";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_idiomas");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="personales_per_cod";
//	admin_usuarios
	
	

		$dIndex = 22;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="admin_usuarios";
		$detailsParam["dOriginalTable"] = "public.usuarios";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "admin_usuarios";
	$detailsParam["dCaptionTable"] = GetTableCaption("admin_usuarios");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="usu_personal";
//	turnos_actuales
	
	

		$dIndex = 23;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="turnos_actuales";
		$detailsParam["dOriginalTable"] = "public.turnos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "turnos_actuales";
	$detailsParam["dCaptionTable"] = GetTableCaption("turnos_actuales");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="tur_cod_personal";
//	public.designaciones
	
	

		$dIndex = 24;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.designaciones";
		$detailsParam["dOriginalTable"] = "public.designaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "designaciones";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_designaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="des_cod_personal";
//	turnos
	
	

		$dIndex = 25;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="turnos";
		$detailsParam["dOriginalTable"] = "public.turnos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "turnos1";
	$detailsParam["dCaptionTable"] = GetTableCaption("turnos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="tur_cod_personal";
//	contratos
	
	

		$dIndex = 26;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="contratos";
		$detailsParam["dOriginalTable"] = "public.contratos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "contratos1";
	$detailsParam["dCaptionTable"] = GetTableCaption("contratos");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="con_cod_personal";
//	designaciones
	
	

		$dIndex = 27;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="designaciones";
		$detailsParam["dOriginalTable"] = "public.designaciones";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "designaciones1";
	$detailsParam["dCaptionTable"] = GetTableCaption("designaciones");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="des_cod_personal";
//	public.compensaciones_completas
	
	

		$dIndex = 28;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.compensaciones_completas";
		$detailsParam["dOriginalTable"] = "public.compensaciones_completas";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "compensaciones_completas";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_compensaciones_completas");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="com_cod_personal";
//	public.legajos_funcionarios
	
	

		$dIndex = 29;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.legajos_funcionarios";
		$detailsParam["dOriginalTable"] = "public.legajos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "legajos_funcionarios";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_legajos_funcionarios");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="leg_cod_personal";
//	public.legajos_admin
	
	

		$dIndex = 30;
	$detailsParam = array();
	$detailsParam["dDataSourceTable"]="public.legajos_admin";
		$detailsParam["dOriginalTable"] = "public.legajos";



		
		$detailsParam["dType"]=PAGE_LIST;
	$detailsParam["dShortTable"] = "legajos_admin";
	$detailsParam["dCaptionTable"] = GetTableCaption("public_legajos_admin");
	$detailsParam["masterKeys"] =array();
	$detailsParam["detailKeys"] =array();


		
	$detailsTablesData["public.personales"][$dIndex] = $detailsParam;

	
		$detailsTablesData["public.personales"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["public.personales"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["public.personales"][$dIndex]["detailKeys"][]="leg_cod_personal";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["public.personales"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.ciudades";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.ciudades";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "ciudades";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.personales"][0] = $masterParams;
				$masterTablesData["public.personales"][0]["masterKeys"] = array();
	$masterTablesData["public.personales"][0]["masterKeys"][]="ciu_cod";
				$masterTablesData["public.personales"][0]["detailKeys"] = array();
	$masterTablesData["public.personales"][0]["detailKeys"][]="ciudades_ciu_cod";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.dependencias";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.dependencias";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "dependencias";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.personales"][1] = $masterParams;
				$masterTablesData["public.personales"][1]["masterKeys"] = array();
	$masterTablesData["public.personales"][1]["masterKeys"][]="dep_cod";
				$masterTablesData["public.personales"][1]["detailKeys"] = array();
	$masterTablesData["public.personales"][1]["detailKeys"][]="dependencias_dep_cod";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.paises";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.paises";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "paises";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.personales"][2] = $masterParams;
				$masterTablesData["public.personales"][2]["masterKeys"] = array();
	$masterTablesData["public.personales"][2]["masterKeys"][]="pai_cod";
				$masterTablesData["public.personales"][2]["detailKeys"] = array();
	$masterTablesData["public.personales"][2]["detailKeys"][]="paises_pai_cod";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.profesiones";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.profesiones";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "profesiones";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.personales"][3] = $masterParams;
				$masterTablesData["public.personales"][3]["masterKeys"] = array();
	$masterTablesData["public.personales"][3]["masterKeys"][]="pro_cod";
				$masterTablesData["public.personales"][3]["detailKeys"] = array();
	$masterTablesData["public.personales"][3]["detailKeys"][]="profesiones_pro_cod";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.instituciones_origen";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.instituciones_origen";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "instituciones_origen";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.personales"][4] = $masterParams;
				$masterTablesData["public.personales"][4]["masterKeys"] = array();
	$masterTablesData["public.personales"][4]["masterKeys"][]="ins_cod";
				$masterTablesData["public.personales"][4]["detailKeys"] = array();
	$masterTablesData["public.personales"][4]["detailKeys"][]="per_institucion_origen";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.sedes";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.sedes";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "sedes";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.personales"][5] = $masterParams;
				$masterTablesData["public.personales"][5]["masterKeys"] = array();
	$masterTablesData["public.personales"][5]["masterKeys"][]="sed_cod";
				$masterTablesData["public.personales"][5]["detailKeys"] = array();
	$masterTablesData["public.personales"][5]["detailKeys"][]="per_sede";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.tipo_funcionario";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.tipo_funcionario";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "tipo_funcionario";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["public.personales"][6] = $masterParams;
				$masterTablesData["public.personales"][6]["masterKeys"] = array();
	$masterTablesData["public.personales"][6]["masterKeys"][]="tfun_cod";
				$masterTablesData["public.personales"][6]["detailKeys"] = array();
	$masterTablesData["public.personales"][6]["detailKeys"][]="tipo_funcionario_tfun_cod";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_personales()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "per_cod,  departamentos_dep_cod,  dependencias_dep_cod,  paises_pai_cod,  ciudades_ciu_cod,  profesiones_pro_cod,  tipo_funcionario_tfun_cod,  per_institucion_origen,  cargos_car_cod,  per_nombre,  per_apellido,  per_ci,  per_sexo,  per_nacimiento,  edad_calculada(per_nacimiento) AS edad,  per_est_civil,  per_gruposangre,  per_domicilio,  per_barrio,  per_teleparticular,  per_telecelular,  per_email_part,  per_email_instit,  per_ruc,  per_contacto_eme,  per_tele_emer,  per_ingreso,  per_nombramiento,  per_estado,  per_profesional,  per_pcd,  per_sede";
$proto0["m_strFrom"] = "FROM \"public\".personales";
$proto0["m_strWhere"] = "(per_estado =1)";
$proto0["m_strOrderBy"] = "ORDER BY per_apellido";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "per_estado =1";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "=1";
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
	"m_srcTableName" => "public.personales"
));

$proto6["m_sql"] = "per_cod";
$proto6["m_srcTableName"] = "public.personales";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "departamentos_dep_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto8["m_sql"] = "departamentos_dep_cod";
$proto8["m_srcTableName"] = "public.personales";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "dependencias_dep_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto10["m_sql"] = "dependencias_dep_cod";
$proto10["m_srcTableName"] = "public.personales";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "paises_pai_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto12["m_sql"] = "paises_pai_cod";
$proto12["m_srcTableName"] = "public.personales";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "ciudades_ciu_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto14["m_sql"] = "ciudades_ciu_cod";
$proto14["m_srcTableName"] = "public.personales";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "profesiones_pro_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto16["m_sql"] = "profesiones_pro_cod";
$proto16["m_srcTableName"] = "public.personales";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "tipo_funcionario_tfun_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto18["m_sql"] = "tipo_funcionario_tfun_cod";
$proto18["m_srcTableName"] = "public.personales";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "per_institucion_origen",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto20["m_sql"] = "per_institucion_origen";
$proto20["m_srcTableName"] = "public.personales";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "cargos_car_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto22["m_sql"] = "cargos_car_cod";
$proto22["m_srcTableName"] = "public.personales";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nombre",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto24["m_sql"] = "per_nombre";
$proto24["m_srcTableName"] = "public.personales";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto26["m_sql"] = "per_apellido";
$proto26["m_srcTableName"] = "public.personales";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ci",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto28["m_sql"] = "per_ci";
$proto28["m_srcTableName"] = "public.personales";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "per_sexo",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto30["m_sql"] = "per_sexo";
$proto30["m_srcTableName"] = "public.personales";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nacimiento",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto32["m_sql"] = "per_nacimiento";
$proto32["m_srcTableName"] = "public.personales";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$proto35=array();
$proto35["m_functiontype"] = "SQLF_CUSTOM";
$proto35["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "per_nacimiento"
));

$proto35["m_arguments"][]=$obj;
$proto35["m_strFunctionName"] = "edad_calculada";
$obj = new SQLFunctionCall($proto35);

$proto34["m_sql"] = "edad_calculada(per_nacimiento)";
$proto34["m_srcTableName"] = "public.personales";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "edad";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto37=array();
			$obj = new SQLField(array(
	"m_strName" => "per_est_civil",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto37["m_sql"] = "per_est_civil";
$proto37["m_srcTableName"] = "public.personales";
$proto37["m_expr"]=$obj;
$proto37["m_alias"] = "";
$obj = new SQLFieldListItem($proto37);

$proto0["m_fieldlist"][]=$obj;
						$proto39=array();
			$obj = new SQLField(array(
	"m_strName" => "per_gruposangre",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto39["m_sql"] = "per_gruposangre";
$proto39["m_srcTableName"] = "public.personales";
$proto39["m_expr"]=$obj;
$proto39["m_alias"] = "";
$obj = new SQLFieldListItem($proto39);

$proto0["m_fieldlist"][]=$obj;
						$proto41=array();
			$obj = new SQLField(array(
	"m_strName" => "per_domicilio",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto41["m_sql"] = "per_domicilio";
$proto41["m_srcTableName"] = "public.personales";
$proto41["m_expr"]=$obj;
$proto41["m_alias"] = "";
$obj = new SQLFieldListItem($proto41);

$proto0["m_fieldlist"][]=$obj;
						$proto43=array();
			$obj = new SQLField(array(
	"m_strName" => "per_barrio",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto43["m_sql"] = "per_barrio";
$proto43["m_srcTableName"] = "public.personales";
$proto43["m_expr"]=$obj;
$proto43["m_alias"] = "";
$obj = new SQLFieldListItem($proto43);

$proto0["m_fieldlist"][]=$obj;
						$proto45=array();
			$obj = new SQLField(array(
	"m_strName" => "per_teleparticular",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto45["m_sql"] = "per_teleparticular";
$proto45["m_srcTableName"] = "public.personales";
$proto45["m_expr"]=$obj;
$proto45["m_alias"] = "";
$obj = new SQLFieldListItem($proto45);

$proto0["m_fieldlist"][]=$obj;
						$proto47=array();
			$obj = new SQLField(array(
	"m_strName" => "per_telecelular",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto47["m_sql"] = "per_telecelular";
$proto47["m_srcTableName"] = "public.personales";
$proto47["m_expr"]=$obj;
$proto47["m_alias"] = "";
$obj = new SQLFieldListItem($proto47);

$proto0["m_fieldlist"][]=$obj;
						$proto49=array();
			$obj = new SQLField(array(
	"m_strName" => "per_email_part",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto49["m_sql"] = "per_email_part";
$proto49["m_srcTableName"] = "public.personales";
$proto49["m_expr"]=$obj;
$proto49["m_alias"] = "";
$obj = new SQLFieldListItem($proto49);

$proto0["m_fieldlist"][]=$obj;
						$proto51=array();
			$obj = new SQLField(array(
	"m_strName" => "per_email_instit",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto51["m_sql"] = "per_email_instit";
$proto51["m_srcTableName"] = "public.personales";
$proto51["m_expr"]=$obj;
$proto51["m_alias"] = "";
$obj = new SQLFieldListItem($proto51);

$proto0["m_fieldlist"][]=$obj;
						$proto53=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ruc",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto53["m_sql"] = "per_ruc";
$proto53["m_srcTableName"] = "public.personales";
$proto53["m_expr"]=$obj;
$proto53["m_alias"] = "";
$obj = new SQLFieldListItem($proto53);

$proto0["m_fieldlist"][]=$obj;
						$proto55=array();
			$obj = new SQLField(array(
	"m_strName" => "per_contacto_eme",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto55["m_sql"] = "per_contacto_eme";
$proto55["m_srcTableName"] = "public.personales";
$proto55["m_expr"]=$obj;
$proto55["m_alias"] = "";
$obj = new SQLFieldListItem($proto55);

$proto0["m_fieldlist"][]=$obj;
						$proto57=array();
			$obj = new SQLField(array(
	"m_strName" => "per_tele_emer",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto57["m_sql"] = "per_tele_emer";
$proto57["m_srcTableName"] = "public.personales";
$proto57["m_expr"]=$obj;
$proto57["m_alias"] = "";
$obj = new SQLFieldListItem($proto57);

$proto0["m_fieldlist"][]=$obj;
						$proto59=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ingreso",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto59["m_sql"] = "per_ingreso";
$proto59["m_srcTableName"] = "public.personales";
$proto59["m_expr"]=$obj;
$proto59["m_alias"] = "";
$obj = new SQLFieldListItem($proto59);

$proto0["m_fieldlist"][]=$obj;
						$proto61=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nombramiento",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto61["m_sql"] = "per_nombramiento";
$proto61["m_srcTableName"] = "public.personales";
$proto61["m_expr"]=$obj;
$proto61["m_alias"] = "";
$obj = new SQLFieldListItem($proto61);

$proto0["m_fieldlist"][]=$obj;
						$proto63=array();
			$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto63["m_sql"] = "per_estado";
$proto63["m_srcTableName"] = "public.personales";
$proto63["m_expr"]=$obj;
$proto63["m_alias"] = "";
$obj = new SQLFieldListItem($proto63);

$proto0["m_fieldlist"][]=$obj;
						$proto65=array();
			$obj = new SQLField(array(
	"m_strName" => "per_profesional",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto65["m_sql"] = "per_profesional";
$proto65["m_srcTableName"] = "public.personales";
$proto65["m_expr"]=$obj;
$proto65["m_alias"] = "";
$obj = new SQLFieldListItem($proto65);

$proto0["m_fieldlist"][]=$obj;
						$proto67=array();
			$obj = new SQLField(array(
	"m_strName" => "per_pcd",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto67["m_sql"] = "per_pcd";
$proto67["m_srcTableName"] = "public.personales";
$proto67["m_expr"]=$obj;
$proto67["m_alias"] = "";
$obj = new SQLFieldListItem($proto67);

$proto0["m_fieldlist"][]=$obj;
						$proto69=array();
			$obj = new SQLField(array(
	"m_strName" => "per_sede",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto69["m_sql"] = "per_sede";
$proto69["m_srcTableName"] = "public.personales";
$proto69["m_expr"]=$obj;
$proto69["m_alias"] = "";
$obj = new SQLFieldListItem($proto69);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto71=array();
$proto71["m_link"] = "SQLL_MAIN";
			$proto72=array();
$proto72["m_strName"] = "public.personales";
$proto72["m_srcTableName"] = "public.personales";
$proto72["m_columns"] = array();
$proto72["m_columns"][] = "per_cod";
$proto72["m_columns"][] = "categoria_cat_codigo";
$proto72["m_columns"][] = "departamentos_dep_cod";
$proto72["m_columns"][] = "dependencias_dep_cod";
$proto72["m_columns"][] = "paises_pai_cod";
$proto72["m_columns"][] = "ciudades_ciu_cod";
$proto72["m_columns"][] = "profesiones_pro_cod";
$proto72["m_columns"][] = "per_profesional";
$proto72["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto72["m_columns"][] = "per_institucion_origen";
$proto72["m_columns"][] = "cargos_car_cod";
$proto72["m_columns"][] = "per_nombre";
$proto72["m_columns"][] = "per_apellido";
$proto72["m_columns"][] = "per_ci";
$proto72["m_columns"][] = "per_sexo";
$proto72["m_columns"][] = "per_nacimiento";
$proto72["m_columns"][] = "per_est_civil";
$proto72["m_columns"][] = "per_gruposangre";
$proto72["m_columns"][] = "per_pcd";
$proto72["m_columns"][] = "per_domicilio";
$proto72["m_columns"][] = "per_barrio";
$proto72["m_columns"][] = "per_teleparticular";
$proto72["m_columns"][] = "per_telecelular";
$proto72["m_columns"][] = "per_email_part";
$proto72["m_columns"][] = "per_email_instit";
$proto72["m_columns"][] = "per_ruc";
$proto72["m_columns"][] = "per_contacto_eme";
$proto72["m_columns"][] = "per_tele_emer";
$proto72["m_columns"][] = "per_ingreso";
$proto72["m_columns"][] = "per_nombramiento";
$proto72["m_columns"][] = "per_estado";
$proto72["m_columns"][] = "per_usuario";
$proto72["m_columns"][] = "per_sede";
$obj = new SQLTable($proto72);

$proto71["m_table"] = $obj;
$proto71["m_sql"] = "\"public\".personales";
$proto71["m_alias"] = "";
$proto71["m_srcTableName"] = "public.personales";
$proto73=array();
$proto73["m_sql"] = "";
$proto73["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto73["m_column"]=$obj;
$proto73["m_contained"] = array();
$proto73["m_strCase"] = "";
$proto73["m_havingmode"] = false;
$proto73["m_inBrackets"] = false;
$proto73["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto73);

$proto71["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto71);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
												$proto75=array();
						$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "public.personales"
));

$proto75["m_column"]=$obj;
$proto75["m_bAsc"] = 1;
$proto75["m_nColumn"] = 0;
$obj = new SQLOrderByItem($proto75);

$proto0["m_orderby"][]=$obj;					
$proto0["m_srcTableName"]="public.personales";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_personales = createSqlQuery_personales();


	
		;

																																

$tdatapersonales[".sqlquery"] = $queryData_personales;



$tdatapersonales[".hasEvents"] = false;

?>