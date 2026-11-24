<?php
$dalTableestados = array();
$dalTableestados["es_cod"] = array("type"=>3,"varname"=>"es_cod", "name" => "es_cod", "autoInc" => "1");
$dalTableestados["es_valor"] = array("type"=>200,"varname"=>"es_valor", "name" => "es_valor", "autoInc" => "0");
$dalTableestados["es_descripcion"] = array("type"=>200,"varname"=>"es_descripcion", "name" => "es_descripcion", "autoInc" => "0");
$dalTableestados["es_grupo"] = array("type"=>3,"varname"=>"es_grupo", "name" => "es_grupo", "autoInc" => "0");
$dalTableestados["es_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_estados"] = &$dalTableestados;
?>