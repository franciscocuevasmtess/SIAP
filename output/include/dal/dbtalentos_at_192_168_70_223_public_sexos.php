<?php
$dalTablesexos = array();
$dalTablesexos["sex_cod"] = array("type"=>3,"varname"=>"sex_cod", "name" => "sex_cod", "autoInc" => "1");
$dalTablesexos["sex_valor"] = array("type"=>200,"varname"=>"sex_valor", "name" => "sex_valor", "autoInc" => "0");
$dalTablesexos["sex_descripcion"] = array("type"=>200,"varname"=>"sex_descripcion", "name" => "sex_descripcion", "autoInc" => "0");
$dalTablesexos["sex_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_sexos"] = &$dalTablesexos;
?>