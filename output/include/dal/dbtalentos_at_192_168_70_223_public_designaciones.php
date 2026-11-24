<?php
$dalTabledesignaciones = array();
$dalTabledesignaciones["des_cod"] = array("type"=>3,"varname"=>"des_cod", "name" => "des_cod", "autoInc" => "1");
$dalTabledesignaciones["des_cod_personal"] = array("type"=>3,"varname"=>"des_cod_personal", "name" => "des_cod_personal", "autoInc" => "0");
$dalTabledesignaciones["des_cod_cargo"] = array("type"=>3,"varname"=>"des_cod_cargo", "name" => "des_cod_cargo", "autoInc" => "0");
$dalTabledesignaciones["des_descripcion"] = array("type"=>200,"varname"=>"des_descripcion", "name" => "des_descripcion", "autoInc" => "0");
$dalTabledesignaciones["des_archivo"] = array("type"=>201,"varname"=>"des_archivo", "name" => "des_archivo", "autoInc" => "0");
$dalTabledesignaciones["des_fecha_desde"] = array("type"=>7,"varname"=>"des_fecha_desde", "name" => "des_fecha_desde", "autoInc" => "0");
$dalTabledesignaciones["des_fecha_hasta"] = array("type"=>7,"varname"=>"des_fecha_hasta", "name" => "des_fecha_hasta", "autoInc" => "0");
$dalTabledesignaciones["des_estado"] = array("type"=>3,"varname"=>"des_estado", "name" => "des_estado", "autoInc" => "0");
$dalTabledesignaciones["des_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_designaciones"] = &$dalTabledesignaciones;
?>