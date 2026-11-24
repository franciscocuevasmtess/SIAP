<?php
$dalTabletipos_turnos = array();
$dalTabletipos_turnos["tip_cod"] = array("type"=>3,"varname"=>"tip_cod", "name" => "tip_cod", "autoInc" => "1");
$dalTabletipos_turnos["tip_descripcion"] = array("type"=>200,"varname"=>"tip_descripcion", "name" => "tip_descripcion", "autoInc" => "0");
$dalTabletipos_turnos["tip_especial"] = array("type"=>13,"varname"=>"tip_especial", "name" => "tip_especial", "autoInc" => "0");
$dalTabletipos_turnos["tip_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_tipos_turnos"] = &$dalTabletipos_turnos;
?>