<?php
$dalTableobservaciones = array();
$dalTableobservaciones["obs_cod"] = array("type"=>3,"varname"=>"obs_cod", "name" => "obs_cod", "autoInc" => "1");
$dalTableobservaciones["obs_cod_personal"] = array("type"=>3,"varname"=>"obs_cod_personal", "name" => "obs_cod_personal", "autoInc" => "0");
$dalTableobservaciones["obs_anho"] = array("type"=>3,"varname"=>"obs_anho", "name" => "obs_anho", "autoInc" => "0");
$dalTableobservaciones["obs_mes"] = array("type"=>3,"varname"=>"obs_mes", "name" => "obs_mes", "autoInc" => "0");
$dalTableobservaciones["obs_texto"] = array("type"=>200,"varname"=>"obs_texto", "name" => "obs_texto", "autoInc" => "0");
$dalTableobservaciones["obs_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_observaciones"] = &$dalTableobservaciones;
?>