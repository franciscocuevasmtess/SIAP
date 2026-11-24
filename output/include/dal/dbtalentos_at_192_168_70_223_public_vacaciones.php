<?php
$dalTablevacaciones = array();
$dalTablevacaciones["vac_cod"] = array("type"=>3,"varname"=>"vac_cod", "name" => "vac_cod", "autoInc" => "1");
$dalTablevacaciones["vac_cod_personal"] = array("type"=>3,"varname"=>"vac_cod_personal", "name" => "vac_cod_personal", "autoInc" => "0");
$dalTablevacaciones["vac_fecha_desde"] = array("type"=>7,"varname"=>"vac_fecha_desde", "name" => "vac_fecha_desde", "autoInc" => "0");
$dalTablevacaciones["vac_fecha_hasta"] = array("type"=>7,"varname"=>"vac_fecha_hasta", "name" => "vac_fecha_hasta", "autoInc" => "0");
$dalTablevacaciones["vac_dias_pedidos"] = array("type"=>3,"varname"=>"vac_dias_pedidos", "name" => "vac_dias_pedidos", "autoInc" => "0");
$dalTablevacaciones["vac_dias_usados"] = array("type"=>3,"varname"=>"vac_dias_usados", "name" => "vac_dias_usados", "autoInc" => "0");
$dalTablevacaciones["vac_descripcion"] = array("type"=>200,"varname"=>"vac_descripcion", "name" => "vac_descripcion", "autoInc" => "0");
$dalTablevacaciones["vac_periodo"] = array("type"=>3,"varname"=>"vac_periodo", "name" => "vac_periodo", "autoInc" => "0");
$dalTablevacaciones["vac_dias"] = array("type"=>200,"varname"=>"vac_dias", "name" => "vac_dias", "autoInc" => "0");
$dalTablevacaciones["vac_archivo"] = array("type"=>201,"varname"=>"vac_archivo", "name" => "vac_archivo", "autoInc" => "0");
$dalTablevacaciones["vac_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_vacaciones"] = &$dalTablevacaciones;
?>