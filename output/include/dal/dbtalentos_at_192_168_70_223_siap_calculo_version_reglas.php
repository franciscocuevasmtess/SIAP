<?php
$dalTableversion_reglas = array();
$dalTableversion_reglas["id"] = array("type"=>20,"varname"=>"id", "name" => "id", "autoInc" => "0");
$dalTableversion_reglas["nombre"] = array("type"=>201,"varname"=>"nombre", "name" => "nombre", "autoInc" => "0");
$dalTableversion_reglas["estado"] = array("type"=>201,"varname"=>"estado", "name" => "estado", "autoInc" => "0");
$dalTableversion_reglas["motor_codigo"] = array("type"=>201,"varname"=>"motor_codigo", "name" => "motor_codigo", "autoInc" => "0");
$dalTableversion_reglas["motor_sha256"] = array("type"=>201,"varname"=>"motor_sha256", "name" => "motor_sha256", "autoInc" => "0");
$dalTableversion_reglas["contenido_sha256"] = array("type"=>201,"varname"=>"contenido_sha256", "name" => "contenido_sha256", "autoInc" => "0");
$dalTableversion_reglas["referencia_aprobacion"] = array("type"=>201,"varname"=>"referencia_aprobacion", "name" => "referencia_aprobacion", "autoInc" => "0");
$dalTableversion_reglas["creada_por"] = array("type"=>201,"varname"=>"creada_por", "name" => "creada_por", "autoInc" => "0");
$dalTableversion_reglas["creada_en"] = array("type"=>135,"varname"=>"creada_en", "name" => "creada_en", "autoInc" => "0");
$dalTableversion_reglas["publicada_en"] = array("type"=>135,"varname"=>"publicada_en", "name" => "publicada_en", "autoInc" => "0");
$dalTableversion_reglas["id"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_siap_calculo_version_reglas"] = &$dalTableversion_reglas;
?>