<?php
$dalTableidiomas = array();
$dalTableidiomas["idi_codigo"] = array("type"=>3,"varname"=>"idi_codigo", "name" => "idi_codigo", "autoInc" => "1");
$dalTableidiomas["personales_per_cod"] = array("type"=>3,"varname"=>"personales_per_cod", "name" => "personales_per_cod", "autoInc" => "0");
$dalTableidiomas["idi_idioma"] = array("type"=>200,"varname"=>"idi_idioma", "name" => "idi_idioma", "autoInc" => "0");
$dalTableidiomas["idi_habla"] = array("type"=>200,"varname"=>"idi_habla", "name" => "idi_habla", "autoInc" => "0");
$dalTableidiomas["idi_lee"] = array("type"=>200,"varname"=>"idi_lee", "name" => "idi_lee", "autoInc" => "0");
$dalTableidiomas["idi_escribe"] = array("type"=>200,"varname"=>"idi_escribe", "name" => "idi_escribe", "autoInc" => "0");
$dalTableidiomas["idi_codigo"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_idiomas"] = &$dalTableidiomas;
?>