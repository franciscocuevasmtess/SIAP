<?php
$dalTablenumeros = array();
$dalTablenumeros["num_cod"] = array("type"=>3,"varname"=>"num_cod", "name" => "num_cod", "autoInc" => "1");
$dalTablenumeros["num_numero"] = array("type"=>3,"varname"=>"num_numero", "name" => "num_numero", "autoInc" => "0");
$dalTablenumeros["num_sumar"] = array("type"=>3,"varname"=>"num_sumar", "name" => "num_sumar", "autoInc" => "0");
$dalTablenumeros["num_letras"] = array("type"=>200,"varname"=>"num_letras", "name" => "num_letras", "autoInc" => "0");
$dalTablenumeros["num_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_numeros"] = &$dalTablenumeros;
?>