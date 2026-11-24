<?php
$tdatafuncionarios = array();
$tdatafuncionarios[".searchableFields"] = array();
$tdatafuncionarios[".ShortName"] = "funcionarios";
$tdatafuncionarios[".OwnerID"] = "";
$tdatafuncionarios[".OriginalTable"] = "public.personales";


$tdatafuncionarios[".pagesByType"] = my_json_decode( "{\"add\":[\"add\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"],\"view\":[\"view\"]}" );
$tdatafuncionarios[".originalPagesByType"] = $tdatafuncionarios[".pagesByType"];
$tdatafuncionarios[".pages"] = types2pages( my_json_decode( "{\"add\":[\"add\"],\"list\":[\"list\"],\"masterlist\":[\"masterlist\"],\"masterprint\":[\"masterprint\"],\"search\":[\"search\"],\"view\":[\"view\"]}" ) );
$tdatafuncionarios[".originalPages"] = $tdatafuncionarios[".pages"];
$tdatafuncionarios[".defaultPages"] = my_json_decode( "{\"add\":\"add\",\"list\":\"list\",\"masterlist\":\"masterlist\",\"masterprint\":\"masterprint\",\"search\":\"search\",\"view\":\"view\"}" );
$tdatafuncionarios[".originalDefaultPages"] = $tdatafuncionarios[".defaultPages"];

//	field labels
$fieldLabelsfuncionarios = array();
$fieldToolTipsfuncionarios = array();
$pageTitlesfuncionarios = array();
$placeHoldersfuncionarios = array();

if(mlang_getcurrentlang()=="Spanish")
{
	$fieldLabelsfuncionarios["Spanish"] = array();
	$fieldToolTipsfuncionarios["Spanish"] = array();
	$placeHoldersfuncionarios["Spanish"] = array();
	$pageTitlesfuncionarios["Spanish"] = array();
	$fieldLabelsfuncionarios["Spanish"]["per_cod"] = "Per Cod";
	$fieldToolTipsfuncionarios["Spanish"]["per_cod"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_cod"] = "";
	$fieldLabelsfuncionarios["Spanish"]["categoria_cat_codigo"] = "Categoria Cat Codigo";
	$fieldToolTipsfuncionarios["Spanish"]["categoria_cat_codigo"] = "";
	$placeHoldersfuncionarios["Spanish"]["categoria_cat_codigo"] = "";
	$fieldLabelsfuncionarios["Spanish"]["departamentos_dep_cod"] = "Departamentos Dep Cod";
	$fieldToolTipsfuncionarios["Spanish"]["departamentos_dep_cod"] = "";
	$placeHoldersfuncionarios["Spanish"]["departamentos_dep_cod"] = "";
	$fieldLabelsfuncionarios["Spanish"]["dependencias_dep_cod"] = "Dependencias Dep Cod";
	$fieldToolTipsfuncionarios["Spanish"]["dependencias_dep_cod"] = "";
	$placeHoldersfuncionarios["Spanish"]["dependencias_dep_cod"] = "";
	$fieldLabelsfuncionarios["Spanish"]["paises_pai_cod"] = "Paises Pai Cod";
	$fieldToolTipsfuncionarios["Spanish"]["paises_pai_cod"] = "";
	$placeHoldersfuncionarios["Spanish"]["paises_pai_cod"] = "";
	$fieldLabelsfuncionarios["Spanish"]["ciudades_ciu_cod"] = "Ciudades Ciu Cod";
	$fieldToolTipsfuncionarios["Spanish"]["ciudades_ciu_cod"] = "";
	$placeHoldersfuncionarios["Spanish"]["ciudades_ciu_cod"] = "";
	$fieldLabelsfuncionarios["Spanish"]["profesiones_pro_cod"] = "Profesiones Pro Cod";
	$fieldToolTipsfuncionarios["Spanish"]["profesiones_pro_cod"] = "";
	$placeHoldersfuncionarios["Spanish"]["profesiones_pro_cod"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_profesional"] = "Per Profesional";
	$fieldToolTipsfuncionarios["Spanish"]["per_profesional"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_profesional"] = "";
	$fieldLabelsfuncionarios["Spanish"]["tipo_funcionario_tfun_cod"] = "Tipo Funcionario Tfun Cod";
	$fieldToolTipsfuncionarios["Spanish"]["tipo_funcionario_tfun_cod"] = "";
	$placeHoldersfuncionarios["Spanish"]["tipo_funcionario_tfun_cod"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_institucion_origen"] = "Per Institucion Origen";
	$fieldToolTipsfuncionarios["Spanish"]["per_institucion_origen"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_institucion_origen"] = "";
	$fieldLabelsfuncionarios["Spanish"]["cargos_car_cod"] = "Cargos Car Cod";
	$fieldToolTipsfuncionarios["Spanish"]["cargos_car_cod"] = "";
	$placeHoldersfuncionarios["Spanish"]["cargos_car_cod"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_nombre"] = "Per Nombre";
	$fieldToolTipsfuncionarios["Spanish"]["per_nombre"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_nombre"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_apellido"] = "Per Apellido";
	$fieldToolTipsfuncionarios["Spanish"]["per_apellido"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_apellido"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_ci"] = "Per Ci";
	$fieldToolTipsfuncionarios["Spanish"]["per_ci"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_ci"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_sexo"] = "Per Sexo";
	$fieldToolTipsfuncionarios["Spanish"]["per_sexo"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_sexo"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_nacimiento"] = "Per Nacimiento";
	$fieldToolTipsfuncionarios["Spanish"]["per_nacimiento"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_nacimiento"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_est_civil"] = "Per Est Civil";
	$fieldToolTipsfuncionarios["Spanish"]["per_est_civil"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_est_civil"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_gruposangre"] = "Per Gruposangre";
	$fieldToolTipsfuncionarios["Spanish"]["per_gruposangre"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_gruposangre"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_pcd"] = "Per Pcd";
	$fieldToolTipsfuncionarios["Spanish"]["per_pcd"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_pcd"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_domicilio"] = "Per Domicilio";
	$fieldToolTipsfuncionarios["Spanish"]["per_domicilio"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_domicilio"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_barrio"] = "Per Barrio";
	$fieldToolTipsfuncionarios["Spanish"]["per_barrio"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_barrio"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_teleparticular"] = "Per Teleparticular";
	$fieldToolTipsfuncionarios["Spanish"]["per_teleparticular"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_teleparticular"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_telecelular"] = "Per Telecelular";
	$fieldToolTipsfuncionarios["Spanish"]["per_telecelular"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_telecelular"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_email_part"] = "Per Email Part";
	$fieldToolTipsfuncionarios["Spanish"]["per_email_part"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_email_part"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_email_instit"] = "Per Email Instit";
	$fieldToolTipsfuncionarios["Spanish"]["per_email_instit"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_email_instit"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_ruc"] = "Per Ruc";
	$fieldToolTipsfuncionarios["Spanish"]["per_ruc"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_ruc"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_contacto_eme"] = "Per Contacto Eme";
	$fieldToolTipsfuncionarios["Spanish"]["per_contacto_eme"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_contacto_eme"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_tele_emer"] = "Per Tele Emer";
	$fieldToolTipsfuncionarios["Spanish"]["per_tele_emer"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_tele_emer"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_ingreso"] = "Per Ingreso";
	$fieldToolTipsfuncionarios["Spanish"]["per_ingreso"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_ingreso"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_nombramiento"] = "Per Nombramiento";
	$fieldToolTipsfuncionarios["Spanish"]["per_nombramiento"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_nombramiento"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_estado"] = "Per Estado";
	$fieldToolTipsfuncionarios["Spanish"]["per_estado"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_estado"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_usuario"] = "Per Usuario";
	$fieldToolTipsfuncionarios["Spanish"]["per_usuario"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_usuario"] = "";
	$fieldLabelsfuncionarios["Spanish"]["per_sede"] = "Per Sede";
	$fieldToolTipsfuncionarios["Spanish"]["per_sede"] = "";
	$placeHoldersfuncionarios["Spanish"]["per_sede"] = "";
	$fieldLabelsfuncionarios["Spanish"]["concat"] = "Concat";
	$fieldToolTipsfuncionarios["Spanish"]["concat"] = "";
	$placeHoldersfuncionarios["Spanish"]["concat"] = "";
	if (count($fieldToolTipsfuncionarios["Spanish"]))
		$tdatafuncionarios[".isUseToolTips"] = true;
}


	$tdatafuncionarios[".NCSearch"] = true;



$tdatafuncionarios[".shortTableName"] = "funcionarios";
$tdatafuncionarios[".nSecOptions"] = 0;

$tdatafuncionarios[".mainTableOwnerID"] = "";
$tdatafuncionarios[".entityType"] = 1;
$tdatafuncionarios[".connId"] = "dbtalentos_at_192_168_70_223";


$tdatafuncionarios[".strOriginalTableName"] = "public.personales";

	



$tdatafuncionarios[".showAddInPopup"] = false;

$tdatafuncionarios[".showEditInPopup"] = false;

$tdatafuncionarios[".showViewInPopup"] = false;

$tdatafuncionarios[".listAjax"] = false;
//	temporary
//$tdatafuncionarios[".listAjax"] = false;

	$tdatafuncionarios[".audit"] = true;

	$tdatafuncionarios[".locking"] = false;


$pages = $tdatafuncionarios[".defaultPages"];

if( $pages[PAGE_EDIT] ) {
	$tdatafuncionarios[".edit"] = true;
	$tdatafuncionarios[".afterEditAction"] = 1;
	$tdatafuncionarios[".closePopupAfterEdit"] = 1;
	$tdatafuncionarios[".afterEditActionDetTable"] = "";
}

if( $pages[PAGE_ADD] ) {
$tdatafuncionarios[".add"] = true;
$tdatafuncionarios[".afterAddAction"] = 1;
$tdatafuncionarios[".closePopupAfterAdd"] = 1;
$tdatafuncionarios[".afterAddActionDetTable"] = "";
}

if( $pages[PAGE_LIST] ) {
	$tdatafuncionarios[".list"] = true;
}



$tdatafuncionarios[".strSortControlSettingsJSON"] = "";




if( $pages[PAGE_VIEW] ) {
$tdatafuncionarios[".view"] = true;
}

if( $pages[PAGE_IMPORT] ) {
$tdatafuncionarios[".import"] = true;
}

if( $pages[PAGE_EXPORT] ) {
$tdatafuncionarios[".exportTo"] = true;
}

if( $pages[PAGE_PRINT] ) {
$tdatafuncionarios[".printFriendly"] = true;
}



$tdatafuncionarios[".showSimpleSearchOptions"] = true; // temp fix #13449

// Allow Show/Hide Fields in GRID
$tdatafuncionarios[".allowShowHideFields"] = true; // temp fix #13449
//

// Allow Fields Reordering in GRID
$tdatafuncionarios[".allowFieldsReordering"] = true; // temp fix #13449
//

$tdatafuncionarios[".isUseAjaxSuggest"] = true;



																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																											

$tdatafuncionarios[".ajaxCodeSnippetAdded"] = false;

$tdatafuncionarios[".buttonsAdded"] = false;

$tdatafuncionarios[".addPageEvents"] = false;

// use timepicker for search panel
$tdatafuncionarios[".isUseTimeForSearch"] = false;


$tdatafuncionarios[".badgeColor"] = "DB7093";


$tdatafuncionarios[".allSearchFields"] = array();
$tdatafuncionarios[".filterFields"] = array();
$tdatafuncionarios[".requiredSearchFields"] = array();

$tdatafuncionarios[".googleLikeFields"] = array();
$tdatafuncionarios[".googleLikeFields"][] = "per_cod";
$tdatafuncionarios[".googleLikeFields"][] = "categoria_cat_codigo";
$tdatafuncionarios[".googleLikeFields"][] = "departamentos_dep_cod";
$tdatafuncionarios[".googleLikeFields"][] = "dependencias_dep_cod";
$tdatafuncionarios[".googleLikeFields"][] = "paises_pai_cod";
$tdatafuncionarios[".googleLikeFields"][] = "ciudades_ciu_cod";
$tdatafuncionarios[".googleLikeFields"][] = "profesiones_pro_cod";
$tdatafuncionarios[".googleLikeFields"][] = "per_profesional";
$tdatafuncionarios[".googleLikeFields"][] = "tipo_funcionario_tfun_cod";
$tdatafuncionarios[".googleLikeFields"][] = "per_institucion_origen";
$tdatafuncionarios[".googleLikeFields"][] = "cargos_car_cod";
$tdatafuncionarios[".googleLikeFields"][] = "per_nombre";
$tdatafuncionarios[".googleLikeFields"][] = "per_apellido";
$tdatafuncionarios[".googleLikeFields"][] = "concat";
$tdatafuncionarios[".googleLikeFields"][] = "per_ci";
$tdatafuncionarios[".googleLikeFields"][] = "per_sexo";
$tdatafuncionarios[".googleLikeFields"][] = "per_nacimiento";
$tdatafuncionarios[".googleLikeFields"][] = "per_est_civil";
$tdatafuncionarios[".googleLikeFields"][] = "per_gruposangre";
$tdatafuncionarios[".googleLikeFields"][] = "per_pcd";
$tdatafuncionarios[".googleLikeFields"][] = "per_domicilio";
$tdatafuncionarios[".googleLikeFields"][] = "per_barrio";
$tdatafuncionarios[".googleLikeFields"][] = "per_teleparticular";
$tdatafuncionarios[".googleLikeFields"][] = "per_telecelular";
$tdatafuncionarios[".googleLikeFields"][] = "per_email_part";
$tdatafuncionarios[".googleLikeFields"][] = "per_email_instit";
$tdatafuncionarios[".googleLikeFields"][] = "per_ruc";
$tdatafuncionarios[".googleLikeFields"][] = "per_contacto_eme";
$tdatafuncionarios[".googleLikeFields"][] = "per_tele_emer";
$tdatafuncionarios[".googleLikeFields"][] = "per_ingreso";
$tdatafuncionarios[".googleLikeFields"][] = "per_nombramiento";
$tdatafuncionarios[".googleLikeFields"][] = "per_estado";
$tdatafuncionarios[".googleLikeFields"][] = "per_usuario";
$tdatafuncionarios[".googleLikeFields"][] = "per_sede";



$tdatafuncionarios[".tableType"] = "list";

$tdatafuncionarios[".printerPageOrientation"] = 0;
$tdatafuncionarios[".nPrinterPageScale"] = 100;

$tdatafuncionarios[".nPrinterSplitRecords"] = 40;

$tdatafuncionarios[".geocodingEnabled"] = false;










$tdatafuncionarios[".pageSize"] = 20;

$tdatafuncionarios[".warnLeavingPages"] = true;



$tstrOrderBy = "";
$tdatafuncionarios[".strOrderBy"] = $tstrOrderBy;

$tdatafuncionarios[".orderindexes"] = array();


$tdatafuncionarios[".sqlHead"] = "SELECT per_cod,  	categoria_cat_codigo,  	departamentos_dep_cod,  	dependencias_dep_cod,  	paises_pai_cod,  	ciudades_ciu_cod,  	profesiones_pro_cod,  	per_profesional,  	tipo_funcionario_tfun_cod,  	per_institucion_origen,  	cargos_car_cod,  	per_nombre,  	per_apellido,  concat(per_nombre, ' ', per_apellido),  	per_ci,  	per_sexo,  	per_nacimiento,  	per_est_civil,  	per_gruposangre,  	per_pcd,  	per_domicilio,  	per_barrio,  	per_teleparticular,  	per_telecelular,  	per_email_part,  	per_email_instit,  	per_ruc,  	per_contacto_eme,  	per_tele_emer,  	per_ingreso,  	per_nombramiento,  	per_estado,  	per_usuario,  	per_sede";
$tdatafuncionarios[".sqlFrom"] = "FROM personales";
$tdatafuncionarios[".sqlWhereExpr"] = "";
$tdatafuncionarios[".sqlTail"] = "";










//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatafuncionarios[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatafuncionarios[".arrGroupsPerPage"] = $arrGPP;

$tdatafuncionarios[".highlightSearchResults"] = true;

$tableKeysfuncionarios = array();
$tableKeysfuncionarios[] = "per_cod";
$tdatafuncionarios[".Keys"] = $tableKeysfuncionarios;


$tdatafuncionarios[".hideMobileList"] = array();




//	per_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "per_cod";
	$fdata["GoodName"] = "per_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_cod");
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


	$tdatafuncionarios["per_cod"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_cod";
//	categoria_cat_codigo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "categoria_cat_codigo";
	$fdata["GoodName"] = "categoria_cat_codigo";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","categoria_cat_codigo");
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


	$tdatafuncionarios["categoria_cat_codigo"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "categoria_cat_codigo";
//	departamentos_dep_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "departamentos_dep_cod";
	$fdata["GoodName"] = "departamentos_dep_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","departamentos_dep_cod");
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


	$tdatafuncionarios["departamentos_dep_cod"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "departamentos_dep_cod";
//	dependencias_dep_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "dependencias_dep_cod";
	$fdata["GoodName"] = "dependencias_dep_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","dependencias_dep_cod");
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


	$tdatafuncionarios["dependencias_dep_cod"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "dependencias_dep_cod";
//	paises_pai_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "paises_pai_cod";
	$fdata["GoodName"] = "paises_pai_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","paises_pai_cod");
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


	$tdatafuncionarios["paises_pai_cod"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "paises_pai_cod";
//	ciudades_ciu_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "ciudades_ciu_cod";
	$fdata["GoodName"] = "ciudades_ciu_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","ciudades_ciu_cod");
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


	$tdatafuncionarios["ciudades_ciu_cod"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "ciudades_ciu_cod";
//	profesiones_pro_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "profesiones_pro_cod";
	$fdata["GoodName"] = "profesiones_pro_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","profesiones_pro_cod");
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


	$tdatafuncionarios["profesiones_pro_cod"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "profesiones_pro_cod";
//	per_profesional
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "per_profesional";
	$fdata["GoodName"] = "per_profesional";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_profesional");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "per_profesional";

		$fdata["sourceSingle"] = "per_profesional";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_profesional";

	
	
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


	$tdatafuncionarios["per_profesional"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_profesional";
//	tipo_funcionario_tfun_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "tipo_funcionario_tfun_cod";
	$fdata["GoodName"] = "tipo_funcionario_tfun_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","tipo_funcionario_tfun_cod");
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


	$tdatafuncionarios["tipo_funcionario_tfun_cod"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "tipo_funcionario_tfun_cod";
//	per_institucion_origen
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "per_institucion_origen";
	$fdata["GoodName"] = "per_institucion_origen";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_institucion_origen");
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


	$tdatafuncionarios["per_institucion_origen"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_institucion_origen";
//	cargos_car_cod
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "cargos_car_cod";
	$fdata["GoodName"] = "cargos_car_cod";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","cargos_car_cod");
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


	$tdatafuncionarios["cargos_car_cod"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "cargos_car_cod";
//	per_nombre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "per_nombre";
	$fdata["GoodName"] = "per_nombre";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_nombre");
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


	$tdatafuncionarios["per_nombre"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_nombre";
//	per_apellido
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "per_apellido";
	$fdata["GoodName"] = "per_apellido";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_apellido");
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


	$tdatafuncionarios["per_apellido"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_apellido";
//	concat
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "concat";
	$fdata["GoodName"] = "concat";
	$fdata["ownerTable"] = "";
	$fdata["Label"] = GetFieldLabel("funcionarios","concat");
	$fdata["FieldType"] = 201;


	
	
			

		$fdata["strField"] = "concat";

	
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "concat(per_nombre, ' ', per_apellido)";

	
	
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


	$tdatafuncionarios["concat"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "concat";
//	per_ci
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "per_ci";
	$fdata["GoodName"] = "per_ci";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_ci");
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


	$tdatafuncionarios["per_ci"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_ci";
//	per_sexo
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "per_sexo";
	$fdata["GoodName"] = "per_sexo";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_sexo");
	$fdata["FieldType"] = 13;


	
	
			

		$fdata["strField"] = "per_sexo";

		$fdata["sourceSingle"] = "per_sexo";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_sexo";

	
	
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


	$tdatafuncionarios["per_sexo"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_sexo";
//	per_nacimiento
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "per_nacimiento";
	$fdata["GoodName"] = "per_nacimiento";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_nacimiento");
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


	$tdatafuncionarios["per_nacimiento"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_nacimiento";
//	per_est_civil
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "per_est_civil";
	$fdata["GoodName"] = "per_est_civil";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_est_civil");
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


	$tdatafuncionarios["per_est_civil"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_est_civil";
//	per_gruposangre
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "per_gruposangre";
	$fdata["GoodName"] = "per_gruposangre";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_gruposangre");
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


	$tdatafuncionarios["per_gruposangre"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_gruposangre";
//	per_pcd
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "per_pcd";
	$fdata["GoodName"] = "per_pcd";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_pcd");
	$fdata["FieldType"] = 2;


	
	
			

		$fdata["strField"] = "per_pcd";

		$fdata["sourceSingle"] = "per_pcd";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_pcd";

	
	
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


	$tdatafuncionarios["per_pcd"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_pcd";
//	per_domicilio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "per_domicilio";
	$fdata["GoodName"] = "per_domicilio";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_domicilio");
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


	$tdatafuncionarios["per_domicilio"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_domicilio";
//	per_barrio
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "per_barrio";
	$fdata["GoodName"] = "per_barrio";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_barrio");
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


	$tdatafuncionarios["per_barrio"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_barrio";
//	per_teleparticular
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "per_teleparticular";
	$fdata["GoodName"] = "per_teleparticular";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_teleparticular");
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


	$tdatafuncionarios["per_teleparticular"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_teleparticular";
//	per_telecelular
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "per_telecelular";
	$fdata["GoodName"] = "per_telecelular";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_telecelular");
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


	$tdatafuncionarios["per_telecelular"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_telecelular";
//	per_email_part
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "per_email_part";
	$fdata["GoodName"] = "per_email_part";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_email_part");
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


	$tdatafuncionarios["per_email_part"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_email_part";
//	per_email_instit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "per_email_instit";
	$fdata["GoodName"] = "per_email_instit";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_email_instit");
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


	$tdatafuncionarios["per_email_instit"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_email_instit";
//	per_ruc
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "per_ruc";
	$fdata["GoodName"] = "per_ruc";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_ruc");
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


	$tdatafuncionarios["per_ruc"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_ruc";
//	per_contacto_eme
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "per_contacto_eme";
	$fdata["GoodName"] = "per_contacto_eme";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_contacto_eme");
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


	$tdatafuncionarios["per_contacto_eme"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_contacto_eme";
//	per_tele_emer
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "per_tele_emer";
	$fdata["GoodName"] = "per_tele_emer";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_tele_emer");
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


	$tdatafuncionarios["per_tele_emer"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_tele_emer";
//	per_ingreso
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 30;
	$fdata["strName"] = "per_ingreso";
	$fdata["GoodName"] = "per_ingreso";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_ingreso");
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


	$tdatafuncionarios["per_ingreso"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_ingreso";
//	per_nombramiento
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 31;
	$fdata["strName"] = "per_nombramiento";
	$fdata["GoodName"] = "per_nombramiento";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_nombramiento");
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


	$tdatafuncionarios["per_nombramiento"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_nombramiento";
//	per_estado
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 32;
	$fdata["strName"] = "per_estado";
	$fdata["GoodName"] = "per_estado";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_estado");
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
				$fdata["filterFormat"] = "Options list";
		$fdata["showCollapsed"] = false;

	
	
	
		$fdata["filterCheckedMessageType"] = "Text";
	$fdata["filterCheckedMessageText"] = "Checked";
	$fdata["filterUncheckedMessageType"] = "Text";
	$fdata["filterUncheckedMessageText"] = "Unchecked";

//end of Filters settings


	$tdatafuncionarios["per_estado"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_estado";
//	per_usuario
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 33;
	$fdata["strName"] = "per_usuario";
	$fdata["GoodName"] = "per_usuario";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_usuario");
	$fdata["FieldType"] = 200;


	
	
			

		$fdata["strField"] = "per_usuario";

		$fdata["sourceSingle"] = "per_usuario";

	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "per_usuario";

	
	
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


	$tdatafuncionarios["per_usuario"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_usuario";
//	per_sede
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 34;
	$fdata["strName"] = "per_sede";
	$fdata["GoodName"] = "per_sede";
	$fdata["ownerTable"] = "public.personales";
	$fdata["Label"] = GetFieldLabel("funcionarios","per_sede");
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


	$tdatafuncionarios["per_sede"] = $fdata;
		$tdatafuncionarios[".searchableFields"][] = "per_sede";


$tables_data["funcionarios"]=&$tdatafuncionarios;
$field_labels["funcionarios"] = &$fieldLabelsfuncionarios;
$fieldToolTips["funcionarios"] = &$fieldToolTipsfuncionarios;
$placeHolders["funcionarios"] = &$placeHoldersfuncionarios;
$page_titles["funcionarios"] = &$pageTitlesfuncionarios;


changeTextControlsToDate( "funcionarios" );

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)

//if !@TABLE.bReportCrossTab

$detailsTablesData["funcionarios"] = array();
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


		
	$detailsTablesData["funcionarios"][$dIndex] = $detailsParam;

	
		$detailsTablesData["funcionarios"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["funcionarios"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["funcionarios"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["funcionarios"][$dIndex]["detailKeys"][]="rel_cod_persona";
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


		
	$detailsTablesData["funcionarios"][$dIndex] = $detailsParam;

	
		$detailsTablesData["funcionarios"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["funcionarios"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["funcionarios"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["funcionarios"][$dIndex]["detailKeys"][]="con_cod_personal";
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


		
	$detailsTablesData["funcionarios"][$dIndex] = $detailsParam;

	
		$detailsTablesData["funcionarios"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["funcionarios"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["funcionarios"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["funcionarios"][$dIndex]["detailKeys"][]="leg_cod_personal";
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


		
	$detailsTablesData["funcionarios"][$dIndex] = $detailsParam;

	
		$detailsTablesData["funcionarios"][$dIndex]["masterKeys"] = array();

	$detailsTablesData["funcionarios"][$dIndex]["masterKeys"][]="per_cod";

				$detailsTablesData["funcionarios"][$dIndex]["detailKeys"] = array();

	$detailsTablesData["funcionarios"][$dIndex]["detailKeys"][]="tur_cod_personal";
//endif

// tables which are master tables for current table (detail)
$masterTablesData["funcionarios"] = array();



	
	//if !@t.bReportCrossTab
			$strOriginalDetailsTable="public.ciudades";
	$masterParams = array();
	$masterParams["mDataSourceTable"]="public.ciudades";
	$masterParams["mOriginalTable"]= $strOriginalDetailsTable;
	$masterParams["mShortTable"]= "ciudades";
	$masterParams["masterKeys"]= array();
	$masterParams["detailKeys"]= array();

	$masterParams["type"] = PAGE_LIST;
					$masterTablesData["funcionarios"][0] = $masterParams;
				$masterTablesData["funcionarios"][0]["masterKeys"] = array();
	$masterTablesData["funcionarios"][0]["masterKeys"][]="ciu_cod";
				$masterTablesData["funcionarios"][0]["detailKeys"] = array();
	$masterTablesData["funcionarios"][0]["detailKeys"][]="ciudades_ciu_cod";
		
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
					$masterTablesData["funcionarios"][1] = $masterParams;
				$masterTablesData["funcionarios"][1]["masterKeys"] = array();
	$masterTablesData["funcionarios"][1]["masterKeys"][]="pro_cod";
				$masterTablesData["funcionarios"][1]["detailKeys"] = array();
	$masterTablesData["funcionarios"][1]["detailKeys"][]="profesiones_pro_cod";
		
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
					$masterTablesData["funcionarios"][2] = $masterParams;
				$masterTablesData["funcionarios"][2]["masterKeys"] = array();
	$masterTablesData["funcionarios"][2]["masterKeys"][]="pai_cod";
				$masterTablesData["funcionarios"][2]["detailKeys"] = array();
	$masterTablesData["funcionarios"][2]["detailKeys"][]="paises_pai_cod";
		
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
					$masterTablesData["funcionarios"][3] = $masterParams;
				$masterTablesData["funcionarios"][3]["masterKeys"] = array();
	$masterTablesData["funcionarios"][3]["masterKeys"][]="dep_cod";
				$masterTablesData["funcionarios"][3]["detailKeys"] = array();
	$masterTablesData["funcionarios"][3]["detailKeys"][]="dependencias_dep_cod";
		
	//endif
// -----------------end  prepare master-details data arrays ------------------------------//



require_once(getabspath("classes/sql.php"));











function createSqlQuery_funcionarios()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "per_cod,  	categoria_cat_codigo,  	departamentos_dep_cod,  	dependencias_dep_cod,  	paises_pai_cod,  	ciudades_ciu_cod,  	profesiones_pro_cod,  	per_profesional,  	tipo_funcionario_tfun_cod,  	per_institucion_origen,  	cargos_car_cod,  	per_nombre,  	per_apellido,  concat(per_nombre, ' ', per_apellido),  	per_ci,  	per_sexo,  	per_nacimiento,  	per_est_civil,  	per_gruposangre,  	per_pcd,  	per_domicilio,  	per_barrio,  	per_teleparticular,  	per_telecelular,  	per_email_part,  	per_email_instit,  	per_ruc,  	per_contacto_eme,  	per_tele_emer,  	per_ingreso,  	per_nombramiento,  	per_estado,  	per_usuario,  	per_sede";
$proto0["m_strFrom"] = "FROM personales";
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
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto6["m_sql"] = "per_cod";
$proto6["m_srcTableName"] = "funcionarios";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "categoria_cat_codigo",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto8["m_sql"] = "categoria_cat_codigo";
$proto8["m_srcTableName"] = "funcionarios";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "departamentos_dep_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto10["m_sql"] = "departamentos_dep_cod";
$proto10["m_srcTableName"] = "funcionarios";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "dependencias_dep_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto12["m_sql"] = "dependencias_dep_cod";
$proto12["m_srcTableName"] = "funcionarios";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "paises_pai_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto14["m_sql"] = "paises_pai_cod";
$proto14["m_srcTableName"] = "funcionarios";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "ciudades_ciu_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto16["m_sql"] = "ciudades_ciu_cod";
$proto16["m_srcTableName"] = "funcionarios";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "profesiones_pro_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto18["m_sql"] = "profesiones_pro_cod";
$proto18["m_srcTableName"] = "funcionarios";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "per_profesional",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto20["m_sql"] = "per_profesional";
$proto20["m_srcTableName"] = "funcionarios";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "tipo_funcionario_tfun_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto22["m_sql"] = "tipo_funcionario_tfun_cod";
$proto22["m_srcTableName"] = "funcionarios";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "per_institucion_origen",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto24["m_sql"] = "per_institucion_origen";
$proto24["m_srcTableName"] = "funcionarios";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "cargos_car_cod",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto26["m_sql"] = "cargos_car_cod";
$proto26["m_srcTableName"] = "funcionarios";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nombre",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto28["m_sql"] = "per_nombre";
$proto28["m_srcTableName"] = "funcionarios";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "per_apellido",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto30["m_sql"] = "per_apellido";
$proto30["m_srcTableName"] = "funcionarios";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$proto33=array();
$proto33["m_functiontype"] = "SQLF_CUSTOM";
$proto33["m_arguments"] = array();
						$obj = new SQLNonParsed(array(
	"m_sql" => "per_nombre"
));

$proto33["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "' '"
));

$proto33["m_arguments"][]=$obj;
						$obj = new SQLNonParsed(array(
	"m_sql" => "per_apellido"
));

$proto33["m_arguments"][]=$obj;
$proto33["m_strFunctionName"] = "concat";
$obj = new SQLFunctionCall($proto33);

$proto32["m_sql"] = "concat(per_nombre, ' ', per_apellido)";
$proto32["m_srcTableName"] = "funcionarios";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto37=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ci",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto37["m_sql"] = "per_ci";
$proto37["m_srcTableName"] = "funcionarios";
$proto37["m_expr"]=$obj;
$proto37["m_alias"] = "";
$obj = new SQLFieldListItem($proto37);

$proto0["m_fieldlist"][]=$obj;
						$proto39=array();
			$obj = new SQLField(array(
	"m_strName" => "per_sexo",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto39["m_sql"] = "per_sexo";
$proto39["m_srcTableName"] = "funcionarios";
$proto39["m_expr"]=$obj;
$proto39["m_alias"] = "";
$obj = new SQLFieldListItem($proto39);

$proto0["m_fieldlist"][]=$obj;
						$proto41=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nacimiento",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto41["m_sql"] = "per_nacimiento";
$proto41["m_srcTableName"] = "funcionarios";
$proto41["m_expr"]=$obj;
$proto41["m_alias"] = "";
$obj = new SQLFieldListItem($proto41);

$proto0["m_fieldlist"][]=$obj;
						$proto43=array();
			$obj = new SQLField(array(
	"m_strName" => "per_est_civil",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto43["m_sql"] = "per_est_civil";
$proto43["m_srcTableName"] = "funcionarios";
$proto43["m_expr"]=$obj;
$proto43["m_alias"] = "";
$obj = new SQLFieldListItem($proto43);

$proto0["m_fieldlist"][]=$obj;
						$proto45=array();
			$obj = new SQLField(array(
	"m_strName" => "per_gruposangre",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto45["m_sql"] = "per_gruposangre";
$proto45["m_srcTableName"] = "funcionarios";
$proto45["m_expr"]=$obj;
$proto45["m_alias"] = "";
$obj = new SQLFieldListItem($proto45);

$proto0["m_fieldlist"][]=$obj;
						$proto47=array();
			$obj = new SQLField(array(
	"m_strName" => "per_pcd",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto47["m_sql"] = "per_pcd";
$proto47["m_srcTableName"] = "funcionarios";
$proto47["m_expr"]=$obj;
$proto47["m_alias"] = "";
$obj = new SQLFieldListItem($proto47);

$proto0["m_fieldlist"][]=$obj;
						$proto49=array();
			$obj = new SQLField(array(
	"m_strName" => "per_domicilio",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto49["m_sql"] = "per_domicilio";
$proto49["m_srcTableName"] = "funcionarios";
$proto49["m_expr"]=$obj;
$proto49["m_alias"] = "";
$obj = new SQLFieldListItem($proto49);

$proto0["m_fieldlist"][]=$obj;
						$proto51=array();
			$obj = new SQLField(array(
	"m_strName" => "per_barrio",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto51["m_sql"] = "per_barrio";
$proto51["m_srcTableName"] = "funcionarios";
$proto51["m_expr"]=$obj;
$proto51["m_alias"] = "";
$obj = new SQLFieldListItem($proto51);

$proto0["m_fieldlist"][]=$obj;
						$proto53=array();
			$obj = new SQLField(array(
	"m_strName" => "per_teleparticular",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto53["m_sql"] = "per_teleparticular";
$proto53["m_srcTableName"] = "funcionarios";
$proto53["m_expr"]=$obj;
$proto53["m_alias"] = "";
$obj = new SQLFieldListItem($proto53);

$proto0["m_fieldlist"][]=$obj;
						$proto55=array();
			$obj = new SQLField(array(
	"m_strName" => "per_telecelular",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto55["m_sql"] = "per_telecelular";
$proto55["m_srcTableName"] = "funcionarios";
$proto55["m_expr"]=$obj;
$proto55["m_alias"] = "";
$obj = new SQLFieldListItem($proto55);

$proto0["m_fieldlist"][]=$obj;
						$proto57=array();
			$obj = new SQLField(array(
	"m_strName" => "per_email_part",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto57["m_sql"] = "per_email_part";
$proto57["m_srcTableName"] = "funcionarios";
$proto57["m_expr"]=$obj;
$proto57["m_alias"] = "";
$obj = new SQLFieldListItem($proto57);

$proto0["m_fieldlist"][]=$obj;
						$proto59=array();
			$obj = new SQLField(array(
	"m_strName" => "per_email_instit",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto59["m_sql"] = "per_email_instit";
$proto59["m_srcTableName"] = "funcionarios";
$proto59["m_expr"]=$obj;
$proto59["m_alias"] = "";
$obj = new SQLFieldListItem($proto59);

$proto0["m_fieldlist"][]=$obj;
						$proto61=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ruc",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto61["m_sql"] = "per_ruc";
$proto61["m_srcTableName"] = "funcionarios";
$proto61["m_expr"]=$obj;
$proto61["m_alias"] = "";
$obj = new SQLFieldListItem($proto61);

$proto0["m_fieldlist"][]=$obj;
						$proto63=array();
			$obj = new SQLField(array(
	"m_strName" => "per_contacto_eme",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto63["m_sql"] = "per_contacto_eme";
$proto63["m_srcTableName"] = "funcionarios";
$proto63["m_expr"]=$obj;
$proto63["m_alias"] = "";
$obj = new SQLFieldListItem($proto63);

$proto0["m_fieldlist"][]=$obj;
						$proto65=array();
			$obj = new SQLField(array(
	"m_strName" => "per_tele_emer",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto65["m_sql"] = "per_tele_emer";
$proto65["m_srcTableName"] = "funcionarios";
$proto65["m_expr"]=$obj;
$proto65["m_alias"] = "";
$obj = new SQLFieldListItem($proto65);

$proto0["m_fieldlist"][]=$obj;
						$proto67=array();
			$obj = new SQLField(array(
	"m_strName" => "per_ingreso",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto67["m_sql"] = "per_ingreso";
$proto67["m_srcTableName"] = "funcionarios";
$proto67["m_expr"]=$obj;
$proto67["m_alias"] = "";
$obj = new SQLFieldListItem($proto67);

$proto0["m_fieldlist"][]=$obj;
						$proto69=array();
			$obj = new SQLField(array(
	"m_strName" => "per_nombramiento",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto69["m_sql"] = "per_nombramiento";
$proto69["m_srcTableName"] = "funcionarios";
$proto69["m_expr"]=$obj;
$proto69["m_alias"] = "";
$obj = new SQLFieldListItem($proto69);

$proto0["m_fieldlist"][]=$obj;
						$proto71=array();
			$obj = new SQLField(array(
	"m_strName" => "per_estado",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto71["m_sql"] = "per_estado";
$proto71["m_srcTableName"] = "funcionarios";
$proto71["m_expr"]=$obj;
$proto71["m_alias"] = "";
$obj = new SQLFieldListItem($proto71);

$proto0["m_fieldlist"][]=$obj;
						$proto73=array();
			$obj = new SQLField(array(
	"m_strName" => "per_usuario",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto73["m_sql"] = "per_usuario";
$proto73["m_srcTableName"] = "funcionarios";
$proto73["m_expr"]=$obj;
$proto73["m_alias"] = "";
$obj = new SQLFieldListItem($proto73);

$proto0["m_fieldlist"][]=$obj;
						$proto75=array();
			$obj = new SQLField(array(
	"m_strName" => "per_sede",
	"m_strTable" => "public.personales",
	"m_srcTableName" => "funcionarios"
));

$proto75["m_sql"] = "per_sede";
$proto75["m_srcTableName"] = "funcionarios";
$proto75["m_expr"]=$obj;
$proto75["m_alias"] = "";
$obj = new SQLFieldListItem($proto75);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto77=array();
$proto77["m_link"] = "SQLL_MAIN";
			$proto78=array();
$proto78["m_strName"] = "public.personales";
$proto78["m_srcTableName"] = "funcionarios";
$proto78["m_columns"] = array();
$proto78["m_columns"][] = "per_cod";
$proto78["m_columns"][] = "categoria_cat_codigo";
$proto78["m_columns"][] = "departamentos_dep_cod";
$proto78["m_columns"][] = "dependencias_dep_cod";
$proto78["m_columns"][] = "paises_pai_cod";
$proto78["m_columns"][] = "ciudades_ciu_cod";
$proto78["m_columns"][] = "profesiones_pro_cod";
$proto78["m_columns"][] = "per_profesional";
$proto78["m_columns"][] = "tipo_funcionario_tfun_cod";
$proto78["m_columns"][] = "per_institucion_origen";
$proto78["m_columns"][] = "cargos_car_cod";
$proto78["m_columns"][] = "per_nombre";
$proto78["m_columns"][] = "per_apellido";
$proto78["m_columns"][] = "per_ci";
$proto78["m_columns"][] = "per_sexo";
$proto78["m_columns"][] = "per_nacimiento";
$proto78["m_columns"][] = "per_est_civil";
$proto78["m_columns"][] = "per_gruposangre";
$proto78["m_columns"][] = "per_pcd";
$proto78["m_columns"][] = "per_domicilio";
$proto78["m_columns"][] = "per_barrio";
$proto78["m_columns"][] = "per_teleparticular";
$proto78["m_columns"][] = "per_telecelular";
$proto78["m_columns"][] = "per_email_part";
$proto78["m_columns"][] = "per_email_instit";
$proto78["m_columns"][] = "per_ruc";
$proto78["m_columns"][] = "per_contacto_eme";
$proto78["m_columns"][] = "per_tele_emer";
$proto78["m_columns"][] = "per_ingreso";
$proto78["m_columns"][] = "per_nombramiento";
$proto78["m_columns"][] = "per_estado";
$proto78["m_columns"][] = "per_usuario";
$proto78["m_columns"][] = "per_sede";
$obj = new SQLTable($proto78);

$proto77["m_table"] = $obj;
$proto77["m_sql"] = "personales";
$proto77["m_alias"] = "";
$proto77["m_srcTableName"] = "funcionarios";
$proto79=array();
$proto79["m_sql"] = "";
$proto79["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto79["m_column"]=$obj;
$proto79["m_contained"] = array();
$proto79["m_strCase"] = "";
$proto79["m_havingmode"] = false;
$proto79["m_inBrackets"] = false;
$proto79["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto79);

$proto77["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto77);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="funcionarios";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_funcionarios = createSqlQuery_funcionarios();


	
		;

																																		

$tdatafuncionarios[".sqlquery"] = $queryData_funcionarios;



$tdatafuncionarios[".hasEvents"] = false;

?>