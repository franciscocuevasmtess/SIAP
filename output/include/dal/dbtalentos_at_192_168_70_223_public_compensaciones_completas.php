<?php
$dalTablecompensaciones_completas = array();
$dalTablecompensaciones_completas["com_cod"] = array("type"=>3,"varname"=>"com_cod", "name" => "com_cod", "autoInc" => "1");
$dalTablecompensaciones_completas["com_cod_personal"] = array("type"=>3,"varname"=>"com_cod_personal", "name" => "com_cod_personal", "autoInc" => "0");
$dalTablecompensaciones_completas["com_fecha_generacion"] = array("type"=>7,"varname"=>"com_fecha_generacion", "name" => "com_fecha_generacion", "autoInc" => "0");
$dalTablecompensaciones_completas["com_mes"] = array("type"=>3,"varname"=>"com_mes", "name" => "com_mes", "autoInc" => "0");
$dalTablecompensaciones_completas["com_anio"] = array("type"=>3,"varname"=>"com_anio", "name" => "com_anio", "autoInc" => "0");
$dalTablecompensaciones_completas["com_horas_a_compensar"] = array("type"=>13,"varname"=>"com_horas_a_compensar", "name" => "com_horas_a_compensar", "autoInc" => "0");
$dalTablecompensaciones_completas["com_horas_compensadas"] = array("type"=>13,"varname"=>"com_horas_compensadas", "name" => "com_horas_compensadas", "autoInc" => "0");
$dalTablecompensaciones_completas["com_estado"] = array("type"=>200,"varname"=>"com_estado", "name" => "com_estado", "autoInc" => "0");
$dalTablecompensaciones_completas["com_cod_ocurrencia"] = array("type"=>3,"varname"=>"com_cod_ocurrencia", "name" => "com_cod_ocurrencia", "autoInc" => "0");
$dalTablecompensaciones_completas["com_ultimo_dia_compensado"] = array("type"=>7,"varname"=>"com_ultimo_dia_compensado", "name" => "com_ultimo_dia_compensado", "autoInc" => "0");
$dalTablecompensaciones_completas["com_minutos_pendientes"] = array("type"=>13,"varname"=>"com_minutos_pendientes", "name" => "com_minutos_pendientes", "autoInc" => "0");
$dalTablecompensaciones_completas["com_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_compensaciones_completas"] = &$dalTablecompensaciones_completas;
?>