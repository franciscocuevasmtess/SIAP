<?php
$dalTableferiados = array();
$dalTableferiados["fer_cod"] = array("type"=>3,"varname"=>"fer_cod", "name" => "fer_cod", "autoInc" => "1");
$dalTableferiados["fer_cod_tipo"] = array("type"=>3,"varname"=>"fer_cod_tipo", "name" => "fer_cod_tipo", "autoInc" => "0");
$dalTableferiados["fer_descripcion"] = array("type"=>200,"varname"=>"fer_descripcion", "name" => "fer_descripcion", "autoInc" => "0");
$dalTableferiados["fer_fecha"] = array("type"=>7,"varname"=>"fer_fecha", "name" => "fer_fecha", "autoInc" => "0");
$dalTableferiados["fer_cod"]["key"]=true;
$dalTableferiados["fer_cod_tipo"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_feriados"] = &$dalTableferiados;
?>