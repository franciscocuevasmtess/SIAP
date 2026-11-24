<?php
$dalTabledecision_regla = array();
$dalTabledecision_regla["version_id"] = array("type"=>20,"varname"=>"version_id", "name" => "version_id", "autoInc" => "0");
$dalTabledecision_regla["codigo"] = array("type"=>201,"varname"=>"codigo", "name" => "codigo", "autoInc" => "0");
$dalTabledecision_regla["estado"] = array("type"=>201,"varname"=>"estado", "name" => "estado", "autoInc" => "0");
$dalTabledecision_regla["opcion"] = array("type"=>201,"varname"=>"opcion", "name" => "opcion", "autoInc" => "0");
$dalTabledecision_regla["detalle"] = array("type"=>13,"varname"=>"detalle", "name" => "detalle", "autoInc" => "0");
$dalTabledecision_regla["referencia_respuesta"] = array("type"=>201,"varname"=>"referencia_respuesta", "name" => "referencia_respuesta", "autoInc" => "0");
$dalTabledecision_regla["version_id"]["key"]=true;
$dalTabledecision_regla["codigo"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_siap_calculo_decision_regla"] = &$dalTabledecision_regla;
?>