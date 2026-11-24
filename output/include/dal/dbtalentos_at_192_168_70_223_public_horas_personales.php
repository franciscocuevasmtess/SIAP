<?php
$dalTablehoras_personales = array();
$dalTablehoras_personales["hor_cod"] = array("type"=>3,"varname"=>"hor_cod", "name" => "hor_cod", "autoInc" => "1");
$dalTablehoras_personales["hor_cod_personal"] = array("type"=>3,"varname"=>"hor_cod_personal", "name" => "hor_cod_personal", "autoInc" => "0");
$dalTablehoras_personales["hor_mes"] = array("type"=>3,"varname"=>"hor_mes", "name" => "hor_mes", "autoInc" => "0");
$dalTablehoras_personales["hor_anho"] = array("type"=>200,"varname"=>"hor_anho", "name" => "hor_anho", "autoInc" => "0");
$dalTablehoras_personales["hor_extras"] = array("type"=>134,"varname"=>"hor_extras", "name" => "hor_extras", "autoInc" => "0");
$dalTablehoras_personales["hor_adicional"] = array("type"=>134,"varname"=>"hor_adicional", "name" => "hor_adicional", "autoInc" => "0");
$dalTablehoras_personales["hor_adicional_100"] = array("type"=>134,"varname"=>"hor_adicional_100", "name" => "hor_adicional_100", "autoInc" => "0");
$dalTablehoras_personales["hor_fecha"] = array("type"=>7,"varname"=>"hor_fecha", "name" => "hor_fecha", "autoInc" => "0");
$dalTablehoras_personales["hor_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_horas_personales"] = &$dalTablehoras_personales;
?>