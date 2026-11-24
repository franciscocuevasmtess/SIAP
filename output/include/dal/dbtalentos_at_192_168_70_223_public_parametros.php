<?php
$dalTableparametros = array();
$dalTableparametros["par_cod"] = array("type"=>3,"varname"=>"par_cod", "name" => "par_cod", "autoInc" => "1");
$dalTableparametros["par_descripcion"] = array("type"=>200,"varname"=>"par_descripcion", "name" => "par_descripcion", "autoInc" => "0");
$dalTableparametros["par_valor"] = array("type"=>200,"varname"=>"par_valor", "name" => "par_valor", "autoInc" => "0");
$dalTableparametros["par_valor_time"] = array("type"=>13,"varname"=>"par_valor_time", "name" => "par_valor_time", "autoInc" => "0");
$dalTableparametros["par_estado"] = array("type"=>3,"varname"=>"par_estado", "name" => "par_estado", "autoInc" => "0");
$dalTableparametros["par_anho"] = array("type"=>3,"varname"=>"par_anho", "name" => "par_anho", "autoInc" => "0");
$dalTableparametros["par_usuario"] = array("type"=>200,"varname"=>"par_usuario", "name" => "par_usuario", "autoInc" => "0");
$dalTableparametros["par_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_parametros"] = &$dalTableparametros;
?>