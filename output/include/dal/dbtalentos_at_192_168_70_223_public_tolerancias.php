<?php
$dalTabletolerancias = array();
$dalTabletolerancias["tol_cod"] = array("type"=>3,"varname"=>"tol_cod", "name" => "tol_cod", "autoInc" => "1");
$dalTabletolerancias["tol_cod_cargo"] = array("type"=>3,"varname"=>"tol_cod_cargo", "name" => "tol_cod_cargo", "autoInc" => "0");
$dalTabletolerancias["tol_minutos"] = array("type"=>3,"varname"=>"tol_minutos", "name" => "tol_minutos", "autoInc" => "0");
$dalTabletolerancias["tol_cod_turno"] = array("type"=>3,"varname"=>"tol_cod_turno", "name" => "tol_cod_turno", "autoInc" => "0");
$dalTabletolerancias["tol_descripcion"] = array("type"=>200,"varname"=>"tol_descripcion", "name" => "tol_descripcion", "autoInc" => "0");
$dalTabletolerancias["tol_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_tolerancias"] = &$dalTabletolerancias;
?>