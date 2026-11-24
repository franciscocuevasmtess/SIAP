<?php
$dalTablemeses = array();
$dalTablemeses["mes_cod"] = array("type"=>3,"varname"=>"mes_cod", "name" => "mes_cod", "autoInc" => "1");
$dalTablemeses["mes_letras"] = array("type"=>200,"varname"=>"mes_letras", "name" => "mes_letras", "autoInc" => "0");
$dalTablemeses["mes_cod"]["key"]=true;

$dal_info["dbtalentos_at_192_168_70_223_public_meses"] = &$dalTablemeses;
?>