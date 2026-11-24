<?php
$strTableName="public.horas_personales";
$_SESSION["OwnerID"] = $_SESSION["_".$strTableName."_OwnerID"];

$strOriginalTableName="public.horas_personales";

$gstrOrderBy="ORDER BY hor_anho DESC, hor_mes DESC, hor_nombre_apellido";
if(strlen($gstrOrderBy) && strtolower(substr($gstrOrderBy,0,8))!="order by")
	$gstrOrderBy="order by ".$gstrOrderBy;

$reportCaseSensitiveGroupFields = false;

?>