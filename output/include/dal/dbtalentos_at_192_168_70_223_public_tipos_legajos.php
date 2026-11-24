<?php
$dalTabletipos_legajos = array();
$dalTabletipos_legajos["tip_cod"] = array("type"=>3,"varname"=>"tip_cod", "name" => "tip_cod", "autoInc" => "1");
$dalTabletipos_legajos["tip_descripcion"] = array("type"=>200,"varname"=>"tip_descripcion", "name" => "tip_descripcion", "autoInc" => "0");
$dalTabletipos_legajos["tip_eliminable"] = array("type"=>2,"varname"=>"tip_eliminable", "name" => "tip_eliminable", "autoInc" => "0");
$dalTabletipos_legajos["tip_tiempo_eliminable"] = array("type"=>3,"varname"=>"tip_tiempo_eliminable", "name" => "tip_tiempo_eliminable", "autoInc" => "0");
$dalTabletipos_legajos["tip_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_tipos_legajos"] = &$dalTabletipos_legajos;
?>