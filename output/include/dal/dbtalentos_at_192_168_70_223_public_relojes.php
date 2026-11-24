<?php
$dalTablerelojes = array();
$dalTablerelojes["rel_cod"] = array("type"=>3,"varname"=>"rel_cod", "name" => "rel_cod", "autoInc" => "1");
$dalTablerelojes["rel_descripcion"] = array("type"=>200,"varname"=>"rel_descripcion", "name" => "rel_descripcion", "autoInc" => "0");
$dalTablerelojes["rel_ip"] = array("type"=>200,"varname"=>"rel_ip", "name" => "rel_ip", "autoInc" => "0");
$dalTablerelojes["rel_regional"] = array("type"=>200,"varname"=>"rel_regional", "name" => "rel_regional", "autoInc" => "0");
$dalTablerelojes["rel_fecha"] = array("type"=>7,"varname"=>"rel_fecha", "name" => "rel_fecha", "autoInc" => "0");
$dalTablerelojes["rel_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_relojes"] = &$dalTablerelojes;
?>