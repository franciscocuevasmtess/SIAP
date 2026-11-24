<?php
$dalTableobservaciones_asistencia = array();
$dalTableobservaciones_asistencia["obs_cod"] = array("type"=>3,"varname"=>"obs_cod", "name" => "obs_cod", "autoInc" => "1");
$dalTableobservaciones_asistencia["obs_cod_personal"] = array("type"=>3,"varname"=>"obs_cod_personal", "name" => "obs_cod_personal", "autoInc" => "0");
$dalTableobservaciones_asistencia["obs_fecha_desde"] = array("type"=>7,"varname"=>"obs_fecha_desde", "name" => "obs_fecha_desde", "autoInc" => "0");
$dalTableobservaciones_asistencia["obs_fecha_hasta"] = array("type"=>7,"varname"=>"obs_fecha_hasta", "name" => "obs_fecha_hasta", "autoInc" => "0");
$dalTableobservaciones_asistencia["obs_descripcion"] = array("type"=>200,"varname"=>"obs_descripcion", "name" => "obs_descripcion", "autoInc" => "0");
$dalTableobservaciones_asistencia["obs_inicio"] = array("type"=>200,"varname"=>"obs_inicio", "name" => "obs_inicio", "autoInc" => "0");
$dalTableobservaciones_asistencia["obs_fin"] = array("type"=>200,"varname"=>"obs_fin", "name" => "obs_fin", "autoInc" => "0");
$dalTableobservaciones_asistencia["obs_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_observaciones_asistencia"] = &$dalTableobservaciones_asistencia;
?>