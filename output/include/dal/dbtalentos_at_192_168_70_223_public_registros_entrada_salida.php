<?php
$dalTableregistros_entrada_salida = array();
$dalTableregistros_entrada_salida["reg_codigo"] = array("type"=>3,"varname"=>"reg_codigo", "name" => "reg_codigo", "autoInc" => "1");
$dalTableregistros_entrada_salida["reg_cod_personal"] = array("type"=>3,"varname"=>"reg_cod_personal", "name" => "reg_cod_personal", "autoInc" => "0");
$dalTableregistros_entrada_salida["reg_fecha"] = array("type"=>7,"varname"=>"reg_fecha", "name" => "reg_fecha", "autoInc" => "0");
$dalTableregistros_entrada_salida["reg_hora"] = array("type"=>134,"varname"=>"reg_hora", "name" => "reg_hora", "autoInc" => "0");
$dalTableregistros_entrada_salida["reg_tipo"] = array("type"=>200,"varname"=>"reg_tipo", "name" => "reg_tipo", "autoInc" => "0");
$dalTableregistros_entrada_salida["reg_reloj"] = array("type"=>3,"varname"=>"reg_reloj", "name" => "reg_reloj", "autoInc" => "0");
$dalTableregistros_entrada_salida["reg_anho"] = array("type"=>3,"varname"=>"reg_anho", "name" => "reg_anho", "autoInc" => "0");
$dalTableregistros_entrada_salida["reg_mes"] = array("type"=>3,"varname"=>"reg_mes", "name" => "reg_mes", "autoInc" => "0");
$dalTableregistros_entrada_salida["reg_fecha_sincronizacion"] = array("type"=>7,"varname"=>"reg_fecha_sincronizacion", "name" => "reg_fecha_sincronizacion", "autoInc" => "0");
$dalTableregistros_entrada_salida["timestamp"] = array("type"=>135,"varname"=>"timestamp", "name" => "timestamp", "autoInc" => "0");
$dalTableregistros_entrada_salida["reg_codigo"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_registros_entrada_salida"] = &$dalTableregistros_entrada_salida;
?>