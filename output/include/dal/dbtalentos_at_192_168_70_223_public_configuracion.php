<?php
$dalTableconfiguracion = array();
$dalTableconfiguracion["con_cod"] = array("type"=>3,"varname"=>"con_cod", "name" => "con_cod", "autoInc" => "1");
$dalTableconfiguracion["con_fecha_desde"] = array("type"=>7,"varname"=>"con_fecha_desde", "name" => "con_fecha_desde", "autoInc" => "0");
$dalTableconfiguracion["con_fecha_hasta"] = array("type"=>7,"varname"=>"con_fecha_hasta", "name" => "con_fecha_hasta", "autoInc" => "0");
$dalTableconfiguracion["con_valor"] = array("type"=>200,"varname"=>"con_valor", "name" => "con_valor", "autoInc" => "0");
$dalTableconfiguracion["con_horas"] = array("type"=>2,"varname"=>"con_horas", "name" => "con_horas", "autoInc" => "0");
$dalTableconfiguracion["con_grupo"] = array("type"=>3,"varname"=>"con_grupo", "name" => "con_grupo", "autoInc" => "0");
$dalTableconfiguracion["con_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_configuracion"] = &$dalTableconfiguracion;
?>