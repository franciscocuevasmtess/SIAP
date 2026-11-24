<?php
$dalTablecontratos = array();
$dalTablecontratos["con_cod"] = array("type"=>3,"varname"=>"con_cod", "name" => "con_cod", "autoInc" => "1");
$dalTablecontratos["con_cod_personal"] = array("type"=>3,"varname"=>"con_cod_personal", "name" => "con_cod_personal", "autoInc" => "0");
$dalTablecontratos["con_fecha_desde"] = array("type"=>7,"varname"=>"con_fecha_desde", "name" => "con_fecha_desde", "autoInc" => "0");
$dalTablecontratos["con_fecha_hasta"] = array("type"=>7,"varname"=>"con_fecha_hasta", "name" => "con_fecha_hasta", "autoInc" => "0");
$dalTablecontratos["con_resolucion"] = array("type"=>200,"varname"=>"con_resolucion", "name" => "con_resolucion", "autoInc" => "0");
$dalTablecontratos["con_numero"] = array("type"=>3,"varname"=>"con_numero", "name" => "con_numero", "autoInc" => "0");
$dalTablecontratos["con_salario"] = array("type"=>3,"varname"=>"con_salario", "name" => "con_salario", "autoInc" => "0");
$dalTablecontratos["con_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_contratos"] = &$dalTablecontratos;
?>