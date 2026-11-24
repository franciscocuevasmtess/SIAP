<?php

require_once("include/dbcommon.php");
require_once(getabspath("include/view-vacacion-funciones.php"));

header("Content-Type: text/html; charset=UTF-8");

echo "<pre>";

for ($idFuncionario = 1; $idFuncionario <= 2000; $idFuncionario++) {

    try {
        $saldos = obtenerSaldosVacacionesPorPeriodo($idFuncionario);

        if (empty($saldos)) {
            continue;
        }

        $periodosConSaldo = array();

        foreach ($saldos as $saldo) {

            if (
                !empty($saldo["vigente"]) &&
                isset($saldo["saldo_dias"]) &&
                (int)$saldo["saldo_dias"] > 0
            ) {
                $periodosConSaldo[] = $saldo;
            }
        }

        if (count($periodosConSaldo) >= 2) {

            echo "FUNCIONARIO: " . $idFuncionario . "\n";

            foreach ($periodosConSaldo as $p) {
                echo
                    "  Periodo: " . $p["periodo"] .
                    " | Permitidos: " . $p["dias_permitidos"] .
                    " | Comprometidos: " . $p["dias_comprometidos"] .
                    " | Saldo: " . $p["saldo_dias"] .
                    "\n";
            }

            echo "-----------------------------\n";
        }

    } catch (Exception $e) {
        // Ignorar funcionarios sin datos válidos.
    }
}

echo "</pre>";