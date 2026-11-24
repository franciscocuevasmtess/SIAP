<?php
$dalTabletalentos_permisos_ugmembers = array();
$dalTabletalentos_permisos_ugmembers["UserName"] = array("type"=>200,"varname"=>"UserName", "name" => "UserName", "autoInc" => "0");
$dalTabletalentos_permisos_ugmembers["GroupID"] = array("type"=>3,"varname"=>"GroupID", "name" => "GroupID", "autoInc" => "0");
$dalTabletalentos_permisos_ugmembers["Provider"] = array("type"=>200,"varname"=>"Provider", "name" => "Provider", "autoInc" => "0");
$dalTabletalentos_permisos_ugmembers["UserName"]["key"]=true;
$dalTabletalentos_permisos_ugmembers["GroupID"]["key"]=true;
$dalTabletalentos_permisos_ugmembers["Provider"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_talentos_permisos_ugmembers"] = &$dalTabletalentos_permisos_ugmembers;
?>