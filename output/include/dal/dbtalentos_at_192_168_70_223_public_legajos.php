<?php
$dalTablelegajos = array();
$dalTablelegajos["leg_cod"] = array("type"=>3,"varname"=>"leg_cod", "name" => "leg_cod", "autoInc" => "1");
$dalTablelegajos["leg_cod_personal"] = array("type"=>3,"varname"=>"leg_cod_personal", "name" => "leg_cod_personal", "autoInc" => "0");
$dalTablelegajos["leg_fecha"] = array("type"=>7,"varname"=>"leg_fecha", "name" => "leg_fecha", "autoInc" => "0");
$dalTablelegajos["leg_descripcion"] = array("type"=>200,"varname"=>"leg_descripcion", "name" => "leg_descripcion", "autoInc" => "0");
$dalTablelegajos["leg_cod_tipo"] = array("type"=>3,"varname"=>"leg_cod_tipo", "name" => "leg_cod_tipo", "autoInc" => "0");
$dalTablelegajos["leg_usuario"] = array("type"=>200,"varname"=>"leg_usuario", "name" => "leg_usuario", "autoInc" => "0");
$dalTablelegajos["leg_fecha_creacion"] = array("type"=>7,"varname"=>"leg_fecha_creacion", "name" => "leg_fecha_creacion", "autoInc" => "0");
$dalTablelegajos["leg_usuario_modificacion"] = array("type"=>200,"varname"=>"leg_usuario_modificacion", "name" => "leg_usuario_modificacion", "autoInc" => "0");
$dalTablelegajos["leg_fecha_modificacion"] = array("type"=>7,"varname"=>"leg_fecha_modificacion", "name" => "leg_fecha_modificacion", "autoInc" => "0");
$dalTablelegajos["leg_archivo"] = array("type"=>200,"varname"=>"leg_archivo", "name" => "leg_archivo", "autoInc" => "0");
$dalTablelegajos["leg_estado"] = array("type"=>200,"varname"=>"leg_estado", "name" => "leg_estado", "autoInc" => "0");
$dalTablelegajos["leg_observacion_admin"] = array("type"=>200,"varname"=>"leg_observacion_admin", "name" => "leg_observacion_admin", "autoInc" => "0");
$dalTablelegajos["leg_anho_legajo"] = array("type"=>200,"varname"=>"leg_anho_legajo", "name" => "leg_anho_legajo", "autoInc" => "0");
$dalTablelegajos["leg_cantidad_horas_legajo"] = array("type"=>200,"varname"=>"leg_cantidad_horas_legajo", "name" => "leg_cantidad_horas_legajo", "autoInc" => "0");
$dalTablelegajos["leg_hora_creacion"] = array("type"=>134,"varname"=>"leg_hora_creacion", "name" => "leg_hora_creacion", "autoInc" => "0");
$dalTablelegajos["leg_hora_modificacion"] = array("type"=>134,"varname"=>"leg_hora_modificacion", "name" => "leg_hora_modificacion", "autoInc" => "0");
$dalTablelegajos["origen"] = array("type"=>200,"varname"=>"origen", "name" => "origen", "autoInc" => "0");
$dalTablelegajos["leg_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_legajos"] = &$dalTablelegajos;
?>