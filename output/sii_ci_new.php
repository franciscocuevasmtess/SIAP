<?php

// ======================================================
// IMPORTACIÓN DE LIBRERÍAS DE PHPRUNNER
// ======================================================
include("include/dbcommon.php");

// ======================================================
// OBTENCIÓN DEL PARÁMETRO id DESDE LA PETICIÓN GET
// ======================================================
$id_permiso_funcionario = isset($_GET["id_permiso_funcionario"]) ? $_GET["id_permiso_funcionario"] : null;


// ======================================================
// VALIDACIÓN BÁSICA DEL PARÁMETRO
// ======================================================
if ($id_permiso_funcionario) {

	/**
	 * CONEXIÓN A BASE DE DATOS PRINCIPAL
	 * ---------------------------------
	 * Base: dbtalentos
	 * Uso: Consulta de permisos funcionarios
	 *
	 * NOTA:
	 * - Actualmente configurada para entorno de DESARROLLO.
	 */
	// DESARROLLO
	$link = pg_connect(
		"dbname=dbtalentos host=192.168.123.51 user=postgres password=mLxnvGxLX0ND4i2I"
	);
	// PRODUCCIÓN
	// $link = pg_connect(
	// 	"dbname=dbtalentos host=192.168. user=postgres password="
	// );


	// ======================================================
	// CONSULTA DE DATOS DEL PERMISO
	// ======================================================
	$sql = "SELECT pf.horas_compensar 
			FROM rrhh_permisos.permisos_funcionarios pf
			WHERE pf.id = " . intval($id_permiso_funcionario);
	$rs = DB::Query($sql);

	// ======================================================
	// RESPUESTA AL CLIENTE (JavaScript)
	// ======================================================
	if ($data = $rs->fetchAssoc()) {
		//echo utf8_encode(trim($data["horas_compensar"]))
		//	. "-BASE";
		echo trim($data["horas_compensar"]);
	}
} else {
	echo "NO SE ENVIO EL PARAMETRO id_permiso_funcionario";
}
