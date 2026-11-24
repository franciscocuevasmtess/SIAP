<?php
$dalTableobservaciones_comisionamiento = array();
$dalTableobservaciones_comisionamiento["obs_cod"] = array("type"=>3,"varname"=>"obs_cod", "name" => "obs_cod", "autoInc" => "1");
$dalTableobservaciones_comisionamiento["obs_descripcion"] = array("type"=>200,"varname"=>"obs_descripcion", "name" => "obs_descripcion", "autoInc" => "0");
$dalTableobservaciones_comisionamiento["obs_funcionario"] = array("type"=>3,"varname"=>"obs_funcionario", "name" => "obs_funcionario", "autoInc" => "0");
$dalTableobservaciones_comisionamiento["obs_fecha_desde"] = array("type"=>7,"varname"=>"obs_fecha_desde", "name" => "obs_fecha_desde", "autoInc" => "0");
$dalTableobservaciones_comisionamiento["obs_fecha_hasta"] = array("type"=>7,"varname"=>"obs_fecha_hasta", "name" => "obs_fecha_hasta", "autoInc" => "0");
$dalTableobservaciones_comisionamiento["obs_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_observaciones_comisionamiento"] = &$dalTableobservaciones_comisionamiento;
?>