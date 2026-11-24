<?php
$strTableName="public.faltas";
$_SESSION["OwnerID"] = $_SESSION["_".$strTableName."_OwnerID"];

$strOriginalTableName="public.faltas";

$gstrOrderBy="ORDER BY \"public\".faltas.fal_anho DESC, \"public\".faltas.fal_mes DESC, personales.per_nombre || ' ' || personales.per_apellido";
if(strlen($gstrOrderBy) && strtolower(substr($gstrOrderBy,0,8))!="order by")
	$gstrOrderBy="order by ".$gstrOrderBy;

$reportCaseSensitiveGroupFields = false;

?>