<?php
$dalTableturnos = array();
$dalTableturnos["tur_codigo"] = array("type"=>3,"varname"=>"tur_codigo", "name" => "tur_codigo", "autoInc" => "1");
$dalTableturnos["tur_tipo"] = array("type"=>3,"varname"=>"tur_tipo", "name" => "tur_tipo", "autoInc" => "0");
$dalTableturnos["tur_cod_personal"] = array("type"=>3,"varname"=>"tur_cod_personal", "name" => "tur_cod_personal", "autoInc" => "0");
$dalTableturnos["tur_descripcion"] = array("type"=>200,"varname"=>"tur_descripcion", "name" => "tur_descripcion", "autoInc" => "0");
$dalTableturnos["tur_entrada"] = array("type"=>134,"varname"=>"tur_entrada", "name" => "tur_entrada", "autoInc" => "0");
$dalTableturnos["tur_salida"] = array("type"=>134,"varname"=>"tur_salida", "name" => "tur_salida", "autoInc" => "0");
$dalTableturnos["tur_horas_trabajo"] = array("type"=>134,"varname"=>"tur_horas_trabajo", "name" => "tur_horas_trabajo", "autoInc" => "0");
$dalTableturnos["tur_estado"] = array("type"=>200,"varname"=>"tur_estado", "name" => "tur_estado", "autoInc" => "0");
$dalTableturnos["tur_fecha_desde"] = array("type"=>7,"varname"=>"tur_fecha_desde", "name" => "tur_fecha_desde", "autoInc" => "0");
$dalTableturnos["tur_fecha_hasta"] = array("type"=>7,"varname"=>"tur_fecha_hasta", "name" => "tur_fecha_hasta", "autoInc" => "0");
$dalTableturnos["tur_dias"] = array("type"=>200,"varname"=>"tur_dias", "name" => "tur_dias", "autoInc" => "0");
$dalTableturnos["tur_tolerancia"] = array("type"=>3,"varname"=>"tur_tolerancia", "name" => "tur_tolerancia", "autoInc" => "0");
$dalTableturnos["tur_entrada_horas"] = array("type"=>134,"varname"=>"tur_entrada_horas", "name" => "tur_entrada_horas", "autoInc" => "0");
$dalTableturnos["tur_salida_horas"] = array("type"=>134,"varname"=>"tur_salida_horas", "name" => "tur_salida_horas", "autoInc" => "0");
$dalTableturnos["tur_horas"] = array("type"=>2,"varname"=>"tur_horas", "name" => "tur_horas", "autoInc" => "0");
$dalTableturnos["tur_especiales"] = array("type"=>2,"varname"=>"tur_especiales", "name" => "tur_especiales", "autoInc" => "0");
$dalTableturnos["tur_horas_diferentes"] = array("type"=>2,"varname"=>"tur_horas_diferentes", "name" => "tur_horas_diferentes", "autoInc" => "0");
$dalTableturnos["tur_sin_horas_dias_habiles"] = array("type"=>2,"varname"=>"tur_sin_horas_dias_habiles", "name" => "tur_sin_horas_dias_habiles", "autoInc" => "0");
$dalTableturnos["tur_sin_limite_100"] = array("type"=>2,"varname"=>"tur_sin_limite_100", "name" => "tur_sin_limite_100", "autoInc" => "0");
$dalTableturnos["tur_archivo"] = array("type"=>201,"varname"=>"tur_archivo", "name" => "tur_archivo", "autoInc" => "0");
$dalTableturnos["tur_codigo"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_turnos"] = &$dalTableturnos;
?>