<?php
$dalTabletipo_cargos = array();
$dalTabletipo_cargos["tic_cod"] = array("type"=>3,"varname"=>"tic_cod", "name" => "tic_cod", "autoInc" => "1");
$dalTabletipo_cargos["tic_descripcion"] = array("type"=>200,"varname"=>"tic_descripcion", "name" => "tic_descripcion", "autoInc" => "0");
$dalTabletipo_cargos["tic_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_tipo_cargos"] = &$dalTabletipo_cargos;
?>