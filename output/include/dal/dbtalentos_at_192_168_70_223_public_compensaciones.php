<?php
$dalTablecompensaciones = array();
$dalTablecompensaciones["com_cod"] = array("type"=>3,"varname"=>"com_cod", "name" => "com_cod", "autoInc" => "1");
$dalTablecompensaciones["com_cod_ocurrencia"] = array("type"=>3,"varname"=>"com_cod_ocurrencia", "name" => "com_cod_ocurrencia", "autoInc" => "0");
$dalTablecompensaciones["com_cod_personal"] = array("type"=>3,"varname"=>"com_cod_personal", "name" => "com_cod_personal", "autoInc" => "0");
$dalTablecompensaciones["com_fecha"] = array("type"=>7,"varname"=>"com_fecha", "name" => "com_fecha", "autoInc" => "0");
$dalTablecompensaciones["com_cantidad_horas"] = array("type"=>134,"varname"=>"com_cantidad_horas", "name" => "com_cantidad_horas", "autoInc" => "0");
$dalTablecompensaciones["com_fecha_inicio"] = array("type"=>7,"varname"=>"com_fecha_inicio", "name" => "com_fecha_inicio", "autoInc" => "0");
$dalTablecompensaciones["com_fecha_fin"] = array("type"=>7,"varname"=>"com_fecha_fin", "name" => "com_fecha_fin", "autoInc" => "0");
$dalTablecompensaciones["com_orden"] = array("type"=>3,"varname"=>"com_orden", "name" => "com_orden", "autoInc" => "0");
$dalTablecompensaciones["com_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_compensaciones"] = &$dalTablecompensaciones;
?>