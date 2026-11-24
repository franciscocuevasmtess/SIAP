<?php
$strTableName="ocurrencias_reporte";
$_SESSION["OwnerID"] = $_SESSION["_".$strTableName."_OwnerID"];

$strOriginalTableName="public.ocurrencias";

$gstrOrderBy="ORDER BY detalle_ocurrencias.det_anho_gasto DESC, detalle_ocurrencias.det_mes_gasto DESC";
if(strlen($gstrOrderBy) && strtolower(substr($gstrOrderBy,0,8))!="order by")
	$gstrOrderBy="order by ".$gstrOrderBy;

$reportCaseSensitiveGroupFields = false;

?>