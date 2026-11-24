<?php

include_once("include/dbcommon.php");
include_once("include/view-vacacion-funciones.php");

header("Content-Type: text/html; charset=utf-8");

$casos = array(

	/*
     * Semana con feriado martes 29/09/2026.
     * Lunes a viernes = 5
     * Días hábiles esperados = 4
     */
	array(
		"desde" => "2026-09-28",
		"hasta" => "2026-10-02",
		"esperado" => 4
	),

	/*
     * Semana con feriados jueves 14 y viernes 15 de mayo.
     * Lunes a viernes = 5
     * Días hábiles esperados = 3
     */
	array(
		"desde" => "2026-05-11",
		"hasta" => "2026-05-15",
		"esperado" => 3
	),

	/*
     * Semana de Semana Santa:
     * 01, 02 y 03 de abril son feriados según tu tabla.
     *
     * Lunes a viernes = 5
     * Días hábiles esperados = 2
     */
	array(
		"desde" => "2026-03-30",
		"hasta" => "2026-04-03",
		"esperado" => 2
	),

	/*
     * Caso real solicitud 274.
     */
	array(
		"desde" => "2026-08-03",
		"hasta" => "2026-08-14",
		"esperado" => 10
	),

	/*
     * Caso real solicitud 281.
     */
	array(
		"desde" => "2026-09-14",
		"hasta" => "2026-09-25",
		"esperado" => 10
	)
);

echo "<h2>Prueba calcularDiasHabilesVacaciones()</h2>";

foreach ($casos as $caso) {

	try {

		$obtenido = calcularDiasHabilesVacaciones(
			$caso["desde"],
			$caso["hasta"]
		);

		$estado = ($obtenido === $caso["esperado"])
			? "OK"
			: "ERROR";

		echo "<p>";

		echo "Desde: " . htmlspecialchars($caso["desde"]) . "<br>";
		echo "Hasta: " . htmlspecialchars($caso["hasta"]) . "<br>";
		echo "Esperado: " . $caso["esperado"] . "<br>";
		echo "Obtenido: " . $obtenido . "<br>";
		echo "<strong>Resultado: " . $estado . "</strong>";

		echo "</p><hr>";
	} catch (Exception $e) {

		echo "<p>";
		echo "ERROR: " . htmlspecialchars($e->getMessage());
		echo "</p><hr>";
	}
}


echo "<hr>";
echo "<h3>Solicitud 274</h3>";

$dias274 = calcularDiasHabilesVacaciones(
	"2026-08-03",
	"2026-08-14"
);

echo "Guardado: 10<br>";
echo "Calculado: " . $dias274 . "<br>";
echo ($dias274 === 10)
	? "<strong>CONSISTENTE</strong>"
	: "<strong>INCONSISTENTE</strong>";
