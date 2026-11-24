<?php
$tdatapersonales_inactivos = array();
$tdatapersonales_inactivos[".searchableFields"] = array();
$tdatapersonales_inactivos[".ShortName"] = "personales_inactivos";
$tdatapersonales_inactivos[".OwnerID"] = "";
$tdatapersonales_inactivos[".OriginalTable"] = "public.personales";


$tdatapersonales_inactivos[".pagesByType"] = my_json_decode( "{\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatapersonales_inactivos[".originalPagesByType"] = $tdatapersonales_inactivos[".pagesByType"];
$tdatapersonales_inactivos[".pages"] = types2pages( my_json_decode( "{\"edit\":[\"edit\"],\"export\":[\"export\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"print\":[\"print\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatapersonales_inactivos[".originalPages"] = $tdatapersonales_inactivos[".pages"];
$tdatapersonales_inactivos[".defaultPages"] = my_json_decode( "{\"edit\":\"edit\",\"export\":\"export\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"print\":\"print\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatapersonales_inactivos[".originalDefaultPages"] = $tdatapersonales_inactivos[".defaultPages"];

//	field labels
$fieldLabelspersonales_inactivos = array();
$fieldToolTipspersonales_inactivos = array();
$pageTitlespersonales_inactivos = array();
$placeHolderspersonales_inactivos = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelspersonales_inactivos["Spanish"] = array();
	$fieldToolTipspersonales_inactivos["Spanish"] = array();
	$placeHolderspersonales_inactivos["Spanish"] = array();
	$pageTitlespersonales_inactivos["Spanish"] = array();
	$fieldLabelspersonales_inactivos["Spanish"]["per_cod"] = "Per Cod";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_cod"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_cod"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["categoria_cat_codigo"] = "Categoria";
	$fieldToolTipspersonales_inactivos["Spanish"]["categoria_cat_codigo"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["categoria_cat_codigo"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["departamentos_dep_cod"] = "Departamento";
	$fieldToolTipspersonales_inactivos["Spanish"]["departamentos_dep_cod"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["departamentos_dep_cod"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["dependencias_dep_cod"] = "Dependencia";
	$fieldToolTipspersonales_inactivos["Spanish"]["dependencias_dep_cod"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["dependencias_dep_cod"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["paises_pai_cod"] = "Paises";
	$fieldToolTipspersonales_inactivos["Spanish"]["paises_pai_cod"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["paises_pai_cod"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["ciudades_ciu_cod"] = "Ciudad";
	$fieldToolTipspersonales_inactivos["Spanish"]["ciudades_ciu_cod"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["ciudades_ciu_cod"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["profesiones_pro_cod"] = "Profesion";
	$fieldToolTipspersonales_inactivos["Spanish"]["profesiones_pro_cod"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["profesiones_pro_cod"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["tipo_funcionario_tfun_cod"] = "Tipo de Funcionario";
	$fieldToolTipspersonales_inactivos["Spanish"]["tipo_funcionario_tfun_cod"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["tipo_funcionario_tfun_cod"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["cargos_car_cod"] = "Cargo";
	$fieldToolTipspersonales_inactivos["Spanish"]["cargos_car_cod"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["cargos_car_cod"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_nombre"] = "Nombre";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_nombre"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_nombre"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_apellido"] = "Apellido";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_apellido"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_apellido"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_ci"] = "Cédula";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_ci"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_ci"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_sexo"] = "Sexo";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_sexo"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_sexo"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_nacimiento"] = "Fecha de Nacimiento";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_nacimiento"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_nacimiento"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_est_civil"] = "Estado Civel";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_est_civil"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_est_civil"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_gruposangre"] = "Grupo Sanguineo";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_gruposangre"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_gruposangre"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_domicilio"] = "Domicilio";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_domicilio"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_domicilio"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_barrio"] = "Barrio";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_barrio"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_barrio"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_teleparticular"] = "Telefono";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_teleparticular"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_teleparticular"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_telecelular"] = "Celular";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_telecelular"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_telecelular"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_email_part"] = "Email Particular";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_email_part"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_email_part"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_email_instit"] = "Email Institucional";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_email_instit"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_email_instit"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_ruc"] = "RUC";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_ruc"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_ruc"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_contacto_eme"] = "Contacto de Emergencia";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_contacto_eme"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_contacto_eme"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_tele_emer"] = "Telefono Contacto";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_tele_emer"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_tele_emer"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_ingreso"] = "Fecha de Ingreso";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_ingreso"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_ingreso"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_nombramiento"] = "Fecha de Nombramiento";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_nombramiento"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_nombramiento"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_estado"] = "Estado";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_estado"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_estado"] = "";
	$fieldLabelspersonales_inactivos["Spanish"]["per_sede"] = "Sede";
	$fieldToolTipspersonales_inactivos["Spanish"]["per_sede"] = "";
	$placeHolderspersonales_inactivos["Spanish"]["per_sede"] = "";
	if (count($fieldToolTipspersonales_inactivos["Spanish"]))
		$tdatapersonales_inactivos[".isUseToolTips"] = true;
}


	$tdatapersonales_inactivos[".NCSearch"] = true;



$tdatapersonales_inactivos[".shortTableName"] = "personales_inactivos";
$tdatapersonales_inactivos[".nSecOptions"] = 0;

$tdatapersonales_inactivos[".mainTableOwnerID"] = "";
$tdatapersonales_inactivos[".entityType"] = 1;
$tdatapersonales_inactivos[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatapersonales_inactivos[".strOriginalTableName"] = "public.personales";

	



$tdatapersonales_inactivos[".showAddInPopup"] = false;

$tdatapersonales_inactivos[".showEditInPopup"] = false;

$tdatapersonales_inactivos[".showViewInPopup"] = false;

$tdatapersonales_inactivos[".listAjax"] = false;
//	temporary
//$tdatapersonales_inactivos[".listAjax"] = false;

	$tdatapersonales_inactivos[".audit"] = true;

	$tdatapersonales_inactivos[".locking"] = false;


$pages = $tdatapersonales_inactivos[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatapersonales_inactivos[".edit"] = true;
	$tdatapersonales_inactivos[".afterEditAction"] = 0;
	$tdatapersonales_inactivos[".closePopupAfterEdit"] = 1;
	$tdatapersonales_inactivos[".afterEditActionDetTable"] = "public.codigos_reloj";
}

if( $pages[PAGE_ADD] ) {
$tdatapersonales_inactivos[".add"] = true;
$tdatapersonales_inactivos[".afterAddAction"] = 1;
$tdatapersonales_inactivos[".closePopupAfterAdd"] = 1;
$tdatapersonales_inactivos[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatapersonales_inactivos[".list"] = true;
}



$tdatapersonales_inactivos[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatapersonales_inactivos[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatapersonales_inactivos[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatapersonales_inactivos[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatapersonales_inactivos[".printFriendly"] = true;
}



$tdatapersonales_inactivos[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatapersonales_inactivos[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatapersonales_inactivos[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatapersonales_inactivos[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																											

$tdatapersonales_inactivos[".ajaxCodeSnippetAdded"] = false;

$tdatapersonales_inactivos[".buttonsAdded"] = false;

$tdatapersonales_inactivos[".addPageEvents"] = false;

// use timepicker for search panel
$tdatapersonales_inactivos[".isUseTimeForSearch"] = false;


$tdatapersonales_inactivos[".badgeColor"] = "DB7093";


$tdatapersonales_inactivos[".allSearchFields"] = array();
$tdatapersonales_inactivos[".filterFields"] = array();
$tdatapersonales_inactivos[".requiredSearchFields"] = array();

$tdatapersonales_inactivos[".googleLikeFields"] = array();
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_cod";
$tdatapersonales_inactivos[".googleLikeFields"][] = "categoria_cat_codigo";
$tdatapersonales_inactivos[".googleLikeFields"][] = "departamentos_dep_cod";
$tdatapersonales_inactivos[".googleLikeFields"][] = "dependencias_dep_cod";
$tdatapersonales_inactivos[".googleLikeFields"][] = "paises_pai_cod";
$tdatapersonales_inactivos[".googleLikeFields"][] = "ciudades_ciu_cod";
$tdatapersonales_inactivos[".googleLikeFields"][] = "profesiones_pro_cod";
$tdatapersonales_inactivos[".googleLikeFields"][] = "tipo_funcionario_tfun_cod";
$tdatapersonales_inactivos[".googleLikeFields"][] = "cargos_car_cod";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_nombre";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_apellido";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_ci";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_sexo";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_nacimiento";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_est_civil";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_gruposangre";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_domicilio";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_barrio";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_teleparticular";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_telecelular";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_email_part";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_email_instit";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_ruc";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_contacto_eme";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_tele_emer";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_ingreso";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_nombramiento";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_estado";
$tdatapersonales_inactivos[".googleLikeFields"][] = "per_sede";



$tdatapersonales_inactivos[".tableType"] = "list";

$tdatapersonales_inactivos[".printerPageOrientation"] = 0;
$tdatapersonales_inactivos[".nPrinterPageScale"] = 100;

$tdatapersonales_inactivos[".nPrinterSplitRecords"] = 40;

$tdatapersonales_inactivos[".geocodingEnabled"] = false;










$tdatapersonales_inactivos[".pageSize"] = 20;

$tdatapersonales_inactivos[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatapersonales_inactivos[".strOrderBy"] = $tstrOrderBy;

$tdatapersonales_inactivos[".orderindexes"] = array();


$tdatapersonales_inactivos[".sqlHead"] = "SELECT per_cod,  categoria_cat_codigo,  departamentos_dep_cod,  dependencias_dep_cod,  paises_pai_cod,  ciudades_ciu_cod,  profesiones_pro_cod,  tipo_funcionario_tfun_cod,  cargos_car_cod,  per_nombre,  per_apellido,  per_ci,  per_sexo,  per_nacimiento,  per_est_civil,  per_gruposangre,  per_domicilio,  per_barrio,  per_teleparticular,  per_telecelular,  per_email_part,  per_email_instit,  per_ruc,  per_contacto_eme,  per_tele_emer,  per_ingreso,  per_nombramiento,  per_estado,  per_sede";
$tdatapersonales_inactivos[".sqlFrom"] = "FROM personales";
$tdatapersonales_inactivos[".sqlWhereExpr"] = "(per_estado =0)";
$tdatapersonales_inactivos[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapersonales_inactivos[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapersonales_inactivos[".arrGroupsPerPage"] = $arrGPP;

$tdatapersonales_inactivos[".highlightSearchResults"] = true;

$tableKeyspersonales_inactivos = array();
$tableKeyspersonales_inactivos[] = "per_cod";
$tdatapersonales_inactivos[".Keys"] = $tableKeyspersonales_inactivos;


$tdatapersonales_inactivos[".hideMobileList"] = array();




//	per_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "per_cod";
	$fdata["GoodName"] = "per_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_cod");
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


	$tdatapersonales_inactivos["per_cod"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_cod";
//	categoria_cat_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "categoria_cat_codigo";
	$fdata["GoodName"] = "categoria_cat_codigo";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","categoria_cat_codigo");
	$fdata["FieldType"] = 3;


	
	
			

		$fdata["strField"] = "categoria_cat_codigo";

		$fdata["sourceSingle"] = "categoria_cat_codigo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "categoria_cat_codigo";

	
	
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


	$tdatapersonales_inactivos["categoria_cat_codigo"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "categoria_cat_codigo";
//	departamentos_dep_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "departamentos_dep_cod";
	$fdata["GoodName"] = "departamentos_dep_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","departamentos_dep_cod");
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


	$tdatapersonales_inactivos["departamentos_dep_cod"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "departamentos_dep_cod";
//	dependencias_dep_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "dependencias_dep_cod";
	$fdata["GoodName"] = "dependencias_dep_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","dependencias_dep_cod");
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
	$edata["DisplayField"] = "dep_descripcion_corta";

	

	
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


	$tdatapersonales_inactivos["dependencias_dep_cod"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "dependencias_dep_cod";
//	paises_pai_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "paises_pai_cod";
	$fdata["GoodName"] = "paises_pai_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","paises_pai_cod");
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


	$tdatapersonales_inactivos["paises_pai_cod"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "paises_pai_cod";
//	ciudades_ciu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "ciudades_ciu_cod";
	$fdata["GoodName"] = "ciudades_ciu_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","ciudades_ciu_cod");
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


	$tdatapersonales_inactivos["ciudades_ciu_cod"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "ciudades_ciu_cod";
//	profesiones_pro_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "profesiones_pro_cod";
	$fdata["GoodName"] = "profesiones_pro_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","profesiones_pro_cod");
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


	$tdatapersonales_inactivos["profesiones_pro_cod"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "profesiones_pro_cod";
//	tipo_funcionario_tfun_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "tipo_funcionario_tfun_cod";
	$fdata["GoodName"] = "tipo_funcionario_tfun_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","tipo_funcionario_tfun_cod");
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


	$tdatapersonales_inactivos["tipo_funcionario_tfun_cod"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "tipo_funcionario_tfun_cod";
//	cargos_car_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "cargos_car_cod";
	$fdata["GoodName"] = "cargos_car_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","cargos_car_cod");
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


	$tdatapersonales_inactivos["cargos_car_cod"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "cargos_car_cod";
//	per_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "per_nombre";
	$fdata["GoodName"] = "per_nombre";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_nombre");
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


	$tdatapersonales_inactivos["per_nombre"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_nombre";
//	per_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "per_apellido";
	$fdata["GoodName"] = "per_apellido";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_apellido");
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


	$tdatapersonales_inactivos["per_apellido"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_apellido";
//	per_ci
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "per_ci";
	$fdata["GoodName"] = "per_ci";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_ci");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "public.personales";
			$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "per_ci";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "per_ci";

	

	
	$edata["LookupOrderBy"] = "per_ci";

	
	
	
	

	
	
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


	$tdatapersonales_inactivos["per_ci"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_ci";
//	per_sexo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "per_sexo";
	$fdata["GoodName"] = "per_sexo";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_sexo");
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
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "sex_descripcion";

	

	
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


	$tdatapersonales_inactivos["per_sexo"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_sexo";
//	per_nacimiento
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "per_nacimiento";
	$fdata["GoodName"] = "per_nacimiento";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_nacimiento");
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


	$tdatapersonales_inactivos["per_nacimiento"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_nacimiento";
//	per_est_civil
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "per_est_civil";
	$fdata["GoodName"] = "per_est_civil";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_est_civil");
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

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=10";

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


	$tdatapersonales_inactivos["per_est_civil"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_est_civil";
//	per_gruposangre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "per_gruposangre";
	$fdata["GoodName"] = "per_gruposangre";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_gruposangre");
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

	$edata = array("EditFormat" => "Text field");

	
		$edata["weekdayMessage"] = array("message" => "", "messageType" => "Text");
	$edata["weekdays"] = "[]";


	
	



	
	
	
	
			$edata["acceptFileTypesHtml"] = "";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
			$edata["HTML5InuptType"] = "text";

		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=10";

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


	$tdatapersonales_inactivos["per_gruposangre"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_gruposangre";
//	per_domicilio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "per_domicilio";
	$fdata["GoodName"] = "per_domicilio";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_domicilio");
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


	$tdatapersonales_inactivos["per_domicilio"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_domicilio";
//	per_barrio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "per_barrio";
	$fdata["GoodName"] = "per_barrio";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_barrio");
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


	$tdatapersonales_inactivos["per_barrio"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_barrio";
//	per_teleparticular
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "per_teleparticular";
	$fdata["GoodName"] = "per_teleparticular";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_teleparticular");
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


	$tdatapersonales_inactivos["per_teleparticular"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_teleparticular";
//	per_telecelular
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "per_telecelular";
	$fdata["GoodName"] = "per_telecelular";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_telecelular");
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


	$tdatapersonales_inactivos["per_telecelular"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_telecelular";
//	per_email_part
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "per_email_part";
	$fdata["GoodName"] = "per_email_part";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_email_part");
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


	$tdatapersonales_inactivos["per_email_part"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_email_part";
//	per_email_instit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "per_email_instit";
	$fdata["GoodName"] = "per_email_instit";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_email_instit");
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


	$tdatapersonales_inactivos["per_email_instit"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_email_instit";
//	per_ruc
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "per_ruc";
	$fdata["GoodName"] = "per_ruc";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_ruc");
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


	$tdatapersonales_inactivos["per_ruc"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_ruc";
//	per_contacto_eme
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "per_contacto_eme";
	$fdata["GoodName"] = "per_contacto_eme";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_contacto_eme");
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


	$tdatapersonales_inactivos["per_contacto_eme"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_contacto_eme";
//	per_tele_emer
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "per_tele_emer";
	$fdata["GoodName"] = "per_tele_emer";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_tele_emer");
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


	$tdatapersonales_inactivos["per_tele_emer"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_tele_emer";
//	per_ingreso
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "per_ingreso";
	$fdata["GoodName"] = "per_ingreso";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_ingreso");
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


	$tdatapersonales_inactivos["per_ingreso"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_ingreso";
//	per_nombramiento
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "per_nombramiento";
	$fdata["GoodName"] = "per_nombramiento";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_nombramiento");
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


	$tdatapersonales_inactivos["per_nombramiento"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_nombramiento";
//	per_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "per_estado";
	$fdata["GoodName"] = "per_estado";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_estado");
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


	$tdatapersonales_inactivos["per_estado"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_estado";
//	per_sede
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "per_sede";
	$fdata["GoodName"] = "per_sede";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("personales_inactivos","per_sede");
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


	$tdatapersonales_inactivos["per_sede"] = $fdata;
		$tdatapersonales_inactivos[".searchableFields"][] = "per_sede";


$tables_data["personales_inactivos"]=&$tdatapersonales_inactivos;
$field_labels["personales_inactivos"] = &$fieldLabelspersonales_inactivos;
$fieldToolTips["personales_inactivos"] = &$fieldToolTipspersonales_inactivos;
$placeHolders["personales_inactivos"] = &$placeHolderspersonales_inactivos;
$page_titles["personales_inactivos"] = &$pageTitlespersonales_inactivos;


changeTextControlsToDate( "personales_inactivos" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["personales_inactivos"] = array();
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


		
	$detailsTablesData["personales_inactivos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_inactivos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_inactivos"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_inactivos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_inactivos"][$dIndex]["detailKeys"][]="rel_cod_persona";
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


		
	$detailsTablesData["personales_inactivos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_inactivos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_inactivos"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_inactivos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_inactivos"][$dIndex]["detailKeys"][]="con_cod_personal";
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


		
	$detailsTablesData["personales_inactivos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_inactivos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_inactivos"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_inactivos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_inactivos"][$dIndex]["detailKeys"][]="leg_cod_personal";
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


		
	$detailsTablesData["personales_inactivos"][$dIndex] = $detailsParam;

	
		$detailsTablesData["personales_inactivos"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["personales_inactivos"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["personales_inactivos"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["personales_inactivos"][$dIndex]["detailKeys"][]="tur_cod_personal";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["personales_inactivos"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.dependencias";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.dependencias";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "dependencias";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["personales_inactivos"][0] = $masterParams;
				$masterTablesData["personales_inactivos"][0]["masterKeys"] = array();
	$masterTablesData["personales_inactivos"][0]["masterKeys"][]="dep_cod";
				$masterTablesData["personales_inactivos"][0]["detailKeys"] = array();
	$masterTablesData["personales_inactivos"][0]["detailKeys"][]="dependencias_dep_cod";
		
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
					$masterTablesData["personales_inactivos"][1] = $masterParams;
				$masterTablesData["personales_inactivos"][1]["masterKeys"] = array();
	$masterTablesData["personales_inactivos"][1]["masterKeys"][]="pai_cod";
				$masterTablesData["personales_inactivos"][1]["detailKeys"] = array();
	$masterTablesData["personales_inactivos"][1]["detailKeys"][]="paises_pai_cod";
		
	//endif
	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.ciudades";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.ciudades";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "ciudades";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["personales_inactivos"][2] = $masterParams;
				$masterTablesData["personales_inactivos"][2]["masterKeys"] = array();
	$masterTablesData["personales_inactivos"][2]["masterKeys"][]="ciu_cod";
				$masterTablesData["personales_inactivos"][2]["detailKeys"] = array();
	$masterTablesData["personales_inactivos"][2]["detailKeys"][]="ciudades_ciu_cod";
		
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
					$masterTablesData["personales_inactivos"][3] = $masterParams;
				$masterTablesData["personales_inactivos"][3]["masterKeys"] = array();
	$masterTablesData["personales_inactivos"][3]["masterKeys"][]="pro_cod";
				$masterTablesData["personales_inactivos"][3]["detailKeys"] = array();
	$masterTablesData["personales_inactivos"][3]["detailKeys"][]="profesiones_pro_cod";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_personales_inactivos()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "per_cod,  categoria_cat_codigo,  departamentos_dep_cod,  dependencias_dep_cod,  paises_pai_cod,  ciudades_ciu_cod,  profesiones_pro_cod,  tipo_funcionario_tfun_cod,  cargos_car_cod,  per_nombre,  per_apellido,  per_ci,  per_sexo,  per_nacimiento,  per_est_civil,  per_gruposangre,  per_domicilio,  per_barrio,  per_teleparticular,  per_telecelular,  per_email_part,  per_email_instit,  per_ruc,  per_contacto_eme,  per_tele_emer,  per_ingreso,  per_nombramiento,  per_estado,  per_sede";
$proto0["m_strFrom"] = "FROM personales";
$proto0["m_strWhere"] = "(per_estado =0)";
$proto0["m_strOrderBy"] = "";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "per_estado =0";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
						$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "=0";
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
	"m_srcTableName" => "personales_inactivos"
));

$proto6["m_sql"] = "per_cod";
$proto6["m_srcTableName"] = "personales_inactivos";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "categoria_cat_codigo",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto8["m_sql"] = "categoria_cat_codigo";
$proto8["m_srcTableName"] = "personales_inactivos";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "departamentos_dep_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto10["m_sql"] = "departamentos_dep_cod";
$proto10["m_srcTableName"] = "personales_inactivos";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "dependencias_dep_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto12["m_sql"] = "dependencias_dep_cod";
$proto12["m_srcTableName"] = "personales_inactivos";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "paises_pai_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto14["m_sql"] = "paises_pai_cod";
$proto14["m_srcTableName"] = "personales_inactivos";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "ciudades_ciu_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto16["m_sql"] = "ciudades_ciu_cod";
$proto16["m_srcTableName"] = "personales_inactivos";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "profesiones_pro_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto18["m_sql"] = "profesiones_pro_cod";
$proto18["m_srcTableName"] = "personales_inactivos";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "tipo_funcionario_tfun_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto20["m_sql"] = "tipo_funcionario_tfun_cod";
$proto20["m_srcTableName"] = "personales_inactivos";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "cargos_car_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto22["m_sql"] = "cargos_car_cod";
$proto22["m_srcTableName"] = "personales_inactivos";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nombre",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto24["m_sql"] = "per_nombre";
$proto24["m_srcTableName"] = "personales_inactivos";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto26["m_sql"] = "per_apellido";
$proto26["m_srcTableName"] = "personales_inactivos";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ci",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto28["m_sql"] = "per_ci";
$proto28["m_srcTableName"] = "personales_inactivos";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "per_sexo",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto30["m_sql"] = "per_sexo";
$proto30["m_srcTableName"] = "personales_inactivos";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nacimiento",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto32["m_sql"] = "per_nacimiento";
$proto32["m_srcTableName"] = "personales_inactivos";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "per_est_civil",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto34["m_sql"] = "per_est_civil";
$proto34["m_srcTableName"] = "personales_inactivos";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "per_gruposangre",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto36["m_sql"] = "per_gruposangre";
$proto36["m_srcTableName"] = "personales_inactivos";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "per_domicilio",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto38["m_sql"] = "per_domicilio";
$proto38["m_srcTableName"] = "personales_inactivos";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "per_barrio",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto40["m_sql"] = "per_barrio";
$proto40["m_srcTableName"] = "personales_inactivos";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "per_teleparticular",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto42["m_sql"] = "per_teleparticular";
$proto42["m_srcTableName"] = "personales_inactivos";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "per_telecelular",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto44["m_sql"] = "per_telecelular";
$proto44["m_srcTableName"] = "personales_inactivos";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "per_email_part",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto46["m_sql"] = "per_email_part";
$proto46["m_srcTableName"] = "personales_inactivos";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLField(array(
	"m_strName" => "per_email_instit",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto48["m_sql"] = "per_email_instit";
$proto48["m_srcTableName"] = "personales_inactivos";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ruc",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto50["m_sql"] = "per_ruc";
$proto50["m_srcTableName"] = "personales_inactivos";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "per_contacto_eme",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto52["m_sql"] = "per_contacto_eme";
$proto52["m_srcTableName"] = "personales_inactivos";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "per_tele_emer",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto54["m_sql"] = "per_tele_emer";
$proto54["m_srcTableName"] = "personales_inactivos";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ingreso",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto56["m_sql"] = "per_ingreso";
$proto56["m_srcTableName"] = "personales_inactivos";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
						$proto58=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nombramiento",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto58["m_sql"] = "per_nombramiento";
$proto58["m_srcTableName"] = "personales_inactivos";
$proto58["m_expr"]=$obj;
$proto58["m_alias"] = "";
$obj = new SQLFieldListItem($proto58);

$proto0["m_fieldlist"][]=$obj;
						$proto60=array();
			$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto60["m_sql"] = "per_estado";
$proto60["m_srcTableName"] = "personales_inactivos";
$proto60["m_expr"]=$obj;
$proto60["m_alias"] = "";
$obj = new SQLFieldListItem($proto60);

$proto0["m_fieldlist"][]=$obj;
						$proto62=array();
			$obj = new SQLField(array(
	"m_strName" => "per_sede",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "personales_inactivos"
));

$proto62["m_sql"] = "per_sede";
$proto62["m_srcTableName"] = "personales_inactivos";
$proto62["m_expr"]=$obj;
$proto62["m_alias"] = "";
$obj = new SQLFieldListItem($proto62);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto64=array();
$proto64["m_link"] = "SQLL_MAIN";
			$proto65=array();
$proto65["m_strName"] = "public.personales";
$proto65["m_srcTableName"] = "personales_inactivos";
$proto65["m_columns"] = array();
$proto65["m_columns"][] = "per_cod";
$proto65["m_columns"][] = "categoria_cat_codigo";
$proto65["m_columns"][] = "departamentos_dep_cod";
$proto65["m_columns"][] = "dependencias_dep_cod";
$proto65["m_columns"][] = "paises_pai_cod";
$proto65["m_columns"][] = "ciudades_ciu_cod";
$proto65["m_columns"][] = "profesiones_pro_cod";
$proto65["m_columns"][] = "per_profesional";
$proto65["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto65["m_columns"][] = "per_institucion_origen";
$proto65["m_columns"][] = "cargos_car_cod";
$proto65["m_columns"][] = "per_nombre";
$proto65["m_columns"][] = "per_apellido";
$proto65["m_columns"][] = "per_ci";
$proto65["m_columns"][] = "per_sexo";
$proto65["m_columns"][] = "per_nacimiento";
$proto65["m_columns"][] = "per_est_civil";
$proto65["m_columns"][] = "per_gruposangre";
$proto65["m_columns"][] = "per_pcd";
$proto65["m_columns"][] = "per_domicilio";
$proto65["m_columns"][] = "per_barrio";
$proto65["m_columns"][] = "per_teleparticular";
$proto65["m_columns"][] = "per_telecelular";
$proto65["m_columns"][] = "per_email_part";
$proto65["m_columns"][] = "per_email_instit";
$proto65["m_columns"][] = "per_ruc";
$proto65["m_columns"][] = "per_contacto_eme";
$proto65["m_columns"][] = "per_tele_emer";
$proto65["m_columns"][] = "per_ingreso";
$proto65["m_columns"][] = "per_nombramiento";
$proto65["m_columns"][] = "per_estado";
$proto65["m_columns"][] = "per_usuario";
$proto65["m_columns"][] = "per_sede";
$obj = new SQLTable($proto65);

$proto64["m_table"] = $obj;
$proto64["m_sql"] = "personales";
$proto64["m_alias"] = "";
$proto64["m_srcTableName"] = "personales_inactivos";
$proto66=array();
$proto66["m_sql"] = "";
$proto66["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto66["m_column"]=$obj;
$proto66["m_contained"] = array();
$proto66["m_strCase"] = "";
$proto66["m_havingmode"] = false;
$proto66["m_inBrackets"] = false;
$proto66["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto66);

$proto64["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto64);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="personales_inactivos";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_personales_inactivos = createSqlQuery_personales_inactivos();


	
		;

																													

$tdatapersonales_inactivos[".sqlquery"] = $queryData_personales_inactivos;



$tdatapersonales_inactivos[".hasEvents"] = false;

?>