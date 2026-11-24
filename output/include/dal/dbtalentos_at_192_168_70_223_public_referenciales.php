<?php
$dalTablereferenciales = array();
$dalTablereferenciales["ref_cod"] = array("type"=>3,"varname"=>"ref_cod", "name" => "ref_cod", "autoInc" => "1");
$dalTablereferenciales["ref_descripcion"] = array("type"=>200,"varname"=>"ref_descripcion", "name" => "ref_descripcion", "autoInc" => "0");
$dalTablereferenciales["ref_valor"] = array("type"=>200,"varname"=>"ref_valor", "name" => "ref_valor", "autoInc" => "0");
$dalTablereferenciales["ref_referencia"] = array("type"=>2,"varname"=>"ref_referencia", "name" => "ref_referencia", "autoInc" => "0");
$dalTablereferenciales["ref_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_referenciales"] = &$dalTablereferenciales;
?>