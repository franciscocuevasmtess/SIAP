<?php
$dalTablecompensaciones_detalles = array();
$dalTablecompensaciones_detalles["com_det_cod"] = array("type"=>3,"varname"=>"com_det_cod", "name" => "com_det_cod", "autoInc" => "1");
$dalTablecompensaciones_detalles["com_cod"] = array("type"=>3,"varname"=>"com_cod", "name" => "com_cod", "autoInc" => "0");
$dalTablecompensaciones_detalles["com_cod_personal"] = array("type"=>3,"varname"=>"com_cod_personal", "name" => "com_cod_personal", "autoInc" => "0");
$dalTablecompensaciones_detalles["com_det_fecha"] = array("type"=>7,"varname"=>"com_det_fecha", "name" => "com_det_fecha", "autoInc" => "0");
$dalTablecompensaciones_detalles["com_det_horas_a_compensar"] = array("type"=>13,"varname"=>"com_det_horas_a_compensar", "name" => "com_det_horas_a_compensar", "autoInc" => "0");
$dalTablecompensaciones_detalles["com_det_horas_compensadas"] = array("type"=>13,"varname"=>"com_det_horas_compensadas", "name" => "com_det_horas_compensadas", "autoInc" => "0");
$dalTablecompensaciones_detalles["com_det_horas_restantes"] = array("type"=>13,"varname"=>"com_det_horas_restantes", "name" => "com_det_horas_restantes", "autoInc" => "0");
$dalTablecompensaciones_detalles["com_cod_ocurrencia"] = array("type"=>3,"varname"=>"com_cod_ocurrencia", "name" => "com_cod_ocurrencia", "autoInc" => "0");
$dalTablecompensaciones_detalles["com_det_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_compensaciones_detalles"] = &$dalTablecompensaciones_detalles;
?>