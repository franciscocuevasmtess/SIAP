<?php

require('fpdf/fpdf.php');
require_once("include/dbcommon.php");

global $conn;

$mes         = (int)($_GET['mes'] ?? 0);
$anio        = (int)($_GET['anio'] ?? 0);
$cod_persona = (int)($_GET['cod_persona'] ?? 0);

class PDF extends FPDF
{
    function Header()
    {
        if ($this->PageNo() === 1) {
            GLOBAL $usuario, $cod_tipo_turno, $rsTurnos, $rowTurnos, $mes, $anio, $cod_persona, $conn, $cantidadregistros, $rs, $mes_nombre, $consulta_horario;

            $usuario = utf8_decode($_SESSION['UserID']);
            $fecha = date('d/m/y H:i:s');
            $fechaimp = utf8_decode("Fecha: ") . $fecha . ".-";

            $this->Image('images/logo_mtess.png', 40, 0, 140);

            $this->Ln(8);
            $this->SetFont('Helvetica', 'B', 18);
            $this->Cell(0, 10, "MTESS", 0, 1, 'C');
            $this->SetFont('Helvetica', 'B', 12);
            $this->Ln(1);
            $this->SetFont('Helvetica', 'B', 6);
            $this->Cell(35, 4, "Usuario: " . $usuario, 0, 0, 'L');
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(120, 4, utf8_decode("DIRECCION GENERAL DE TALENTOS HUMANOS"), 0, 0, 'C');
            $this->SetFont('Helvetica', 'B', 6);
            $this->Cell(0, 4, $fechaimp, 0, 1, 'R');
            $this->Ln(2);
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 4, utf8_decode("REGISTRO DE ASISTENCIA"), 0, 1, 'C');

            $this->Ln(2);
            $this->SetFont('Arial', 'B', 10);
            $mes_nombre = getMonthName((int)$mes);
            $this->Cell(0, 4, utf8_decode("Año ") . $anio . " " . utf8_decode("Mes ") . $mes_nombre, 0, 1, 'C');

            $this->SetFillColor(153, 153, 153);
            $this->SetTextColor(0);
            $this->SetFont('Arial', 'B', 6.2);

            $consulta_horario = "
                SELECT t.tur_descripcion,
                       t.tur_entrada,
                       pe.per_ci,
                       pe.per_nombre,
                       pe.per_apellido,
                       c.car_descri,
                       t.tur_salida,
                       t.tur_tipo,
                       t.tur_horas_trabajo,
                       tt.tip_descripcion,
                       tur_fecha_desde,
                       tur_fecha_hasta,
                       p.par_valor_time as tolerancia
                FROM turnos t
                    INNER JOIN tipos_turnos tt ON tt.tip_cod = t.tur_tipo
                    INNER JOIN personales pe ON pe.per_cod = t.tur_cod_personal
                    LEFT JOIN cargos c ON c.car_cod = pe.cargos_car_cod
                    LEFT JOIN parametros p ON p.par_cod = t.tur_tolerancia
                WHERE t.tur_cod_personal = $cod_persona
                AND t.tur_fecha_desde <= (date_trunc('month', make_date($anio, $mes, 1)) + INTERVAL '1 month') - INTERVAL '1 day'
                AND (t.tur_fecha_hasta IS NULL OR t.tur_fecha_hasta >= make_date($anio, $mes, 1))
                AND t.tur_estado = '1'
                ORDER BY tur_codigo DESC
                LIMIT 1
            ";
            $rsTurnos = db_query($consulta_horario, $conn);
            $rowTurnos = db_fetch_array($rsTurnos);

            $cod_tipo_turno = $rowTurnos['tur_tipo'] ?? null;

            $this->SetFont('Arial', 'B', 7);
            $this->Cell(30, 6, utf8_decode('HORARIO'), 1, 0, 'C', true);
            $this->Cell(30, 6, utf8_decode('LABORAL'), 1, 0, 'C', true);
            $this->Cell(40, 6, utf8_decode('CEDULA N°'), 1, 0, 'C', true);
            $cedula = !empty($rowTurnos['per_ci']) ? number_format((float)$rowTurnos['per_ci'], 0, ',', '.') : '';
            $this->Cell(0, 6, $cedula, 1, 1, 'C', true);

            $this->SetFont('Arial', 'B', 7);
            $this->Cell(30, 6, utf8_decode('Entrada'), 1, 0, 'C');
            $this->Cell(30, 6, (string)($rowTurnos['tur_entrada'] ?? ''), 1, 0, 'C');
            $this->Cell(40, 6, utf8_decode('NOMBRES Y APELLIDOS'), 1, 0, 'C');
            $this->Cell(0, 6, utf8_decode((string)($rowTurnos['per_nombre'] ?? '')) . " " . utf8_decode((string)($rowTurnos['per_apellido'] ?? '')), 1, 1, 'C');

            $this->Cell(30, 6, utf8_decode('Salida'), 1, 0, 'C');
            $this->Cell(30, 6, (string)($rowTurnos['tur_salida'] ?? ''), 1, 0, 'C');
            $this->Cell(40, 6, utf8_decode('CARGO'), 1, 0, 'C');
            $this->Cell(0, 6, utf8_decode((string)($rowTurnos['car_descri'] ?? '')), 1, 1, 'C');

            $this->Cell(30, 6, utf8_decode('Horas por Día'), 1, 0, 'C');
            $this->Cell(30, 6, (string)($rowTurnos['tur_horas_trabajo'] ?? ''), 1, 0, 'C');
            $this->Cell(40, 6, utf8_decode('SUELDO PRESUPUESTADO'), 1, 0, 'C');
            $this->Cell(0, 6, utf8_decode('----'), 1, 1, 'C');

            $this->Cell(30, 6, utf8_decode('Descripción'), 1, 0, 'C');
            $this->SetFont('Arial', '', 5);
            $this->Cell(30, 6, utf8_decode((string)($rowTurnos['tip_descripcion'] ?? '')), 1, 0, 'C');

            $this->SetFont('Arial', 'B', 7);
            $this->Cell(40, 6, utf8_decode('ID FUNCIONARIO '), 1, 0, 'C');
            $this->Cell(0, 6, $cod_persona, 1, 1, 'C');
            $this->Ln(2);
        }
    }

    function LoadData($consulta)
    {
        GLOBAL $usuario, $tipos_ocurrencias, $cod_tipo_turno, $mes, $anio, $cod_persona, $conn, $cantidadregistros, $rs, $mes_nombre;

        $strSQL = "WITH resultado_funcion AS (SELECT * FROM siap_calculo.consultar_reporte_mensual_siap($anio, $mes, $cod_persona))
            SELECT *
            FROM resultado_funcion
            WHERE NOT (EXTRACT(ISODOW FROM reg_fecha) IN (6, 7)
              AND (reg_hora_entrada IS NULL AND reg_hora_salida IS NULL))
            ORDER BY reg_fecha";
        $rs = db_query($strSQL, $conn);

        $this->SetFillColor(153, 153, 153);
        $this->SetTextColor(0);
        $this->SetFont('Arial', 'B', 5);
        $this->Cell(15, 7, utf8_decode('Día'), 1, 0, 'C', true);
        $this->Cell(15, 7, utf8_decode('Fecha'), 1, 0, 'C', true);
        $this->Cell(15, 7, utf8_decode('Entrada'), 1, 0, 'C', true);
        $this->Cell(15, 7, utf8_decode('Salida'), 1, 0, 'C', true);
        $this->Cell(15, 7, utf8_decode('Trabajadas'), 1, 0, 'C', true);
        $this->Cell(15, 7, utf8_decode('Horas Extras'), 1, 0, 'C', true);
        $this->Cell(12, 7, utf8_decode('R.E.'), 1, 0, 'C', true);
        $this->Cell(12, 7, utf8_decode('R.A.80%'), 1, 0, 'C', true);
        $this->Cell(12, 7, utf8_decode('R.A.100%'), 1, 0, 'C', true);
        $this->Cell(12, 7, utf8_decode('Compensado'), 1, 0, 'C', true);
        $this->Cell(12, 7, utf8_decode('Restante'), 1, 0, 'C', true);
        $this->Cell(0, 7, utf8_decode('Observación'), 1, 1, 'C', true);
        $this->SetFont('Arial', '', 6);

        $sumahorastrabajadas = '00:00:00';
        $sumahorasextras = '00:00:00';
        $tipos_ocurrencias = array();
        $hoy_comparable = date('Y-m-d');

        while ($datos = db_fetch_array($rs)) {
            if (!empty($datos['tip_codigo']) && !in_array($datos['tip_codigo'], $tipos_ocurrencias)) {
                $tipos_ocurrencias[] = $datos['tip_codigo'];
            }

            $datos['ra']     = (($datos['ra'] ?? '') == '00:00:00') ? '' : ($datos['ra'] ?? '');
            $datos['ra_80']  = (($datos['ra_80'] ?? '') <= '00:00:00') ? '' : ($datos['ra_80'] ?? '');
            $datos['ra_100'] = (($datos['ra_100'] ?? '') == '00:00:00') ? '' : ($datos['ra_100'] ?? '');
            $datos['re']     = (($datos['re'] ?? '') == '00:00:00') ? '' : ($datos['re'] ?? '');
            $datos['reg_horas_extras'] = (($datos['reg_horas_extras'] ?? '') <= '00:00:00') ? '' : ($datos['reg_horas_extras'] ?? '');

            $esFinde = ($datos['dia_semana'] == 'SÁBADO' || $datos['dia_semana'] == 'DOMINGO');
            if ($esFinde) {
                $datos['reg_hora_entrada']     = ($datos['reg_hora_entrada'] != '') ? $datos['reg_hora_entrada'] : '----';
                $datos['reg_hora_salida']      = ($datos['reg_hora_salida'] != '') ? $datos['reg_hora_salida'] : '----';
                $datos['reg_horas_trabajadas'] = ($datos['reg_horas_trabajadas'] != '') ? $datos['reg_horas_trabajadas'] : '----';
                $datos['reg_horas_extras']     = ($datos['reg_horas_extras'] != '') ? $datos['reg_horas_extras'] : '----';
                $datos['re']                   = ($datos['re'] != '' && $datos['re'] != '00:00:00') ? $datos['re'] : '----';
                $datos['ra_80']                = ($datos['ra_80'] != '' && $datos['ra_80'] != '00:00:00') ? $datos['ra_80'] : '----';
                $datos['ra_100']               = ($datos['ra_100'] != '' && $datos['ra_100'] != '00:00:00') ? $datos['ra_100'] : '----';
            }

            $reg_fecha = date('d/m/Y', strtotime($datos['reg_fecha']));
            $observaciones = trim((string)($datos['feriado_descripcion'] ?? '') . " " . (string)($datos['tip_codigo'] ?? '') . " " . (string)($datos['tolerancia_especial'] ?? ''));

            $reg_fecha_comparable = date('Y-m-d', strtotime($datos['reg_fecha']));
            if ($reg_fecha_comparable < $hoy_comparable && !$esFinde) {
                if (($datos['reg_hora_entrada'] ?? '') == '' && ($datos['reg_hora_salida'] ?? '') == '' && ($datos['feriado_descripcion'] ?? '') == '' && ($datos['ocurrencia_tipo'] ?? '') == '') {
                    $observaciones = trim($observaciones . " (Ausencia)");
                } else {
                    if (($datos['reg_hora_entrada'] ?? '') == '' && ($datos['feriado_descripcion'] ?? '') == '' && ($datos['ocurrencia_tipo'] ?? '') == '') {
                        $observaciones = trim($observaciones . " (Omisión de Marcación de Entrada)");
                    }
                    if (($datos['reg_hora_salida'] ?? '') == '' && ($datos['feriado_descripcion'] ?? '') == '' && ($datos['ocurrencia_tipo'] ?? '') == '') {
                        $observaciones = trim($observaciones . " (Omisión de Marcación de Salida)");
                    }
                }
            }

            if ($cod_tipo_turno == 4 && ($datos['reg_horas_trabajadas'] ?? '') < '08:00:00' && ($datos['reg_horas_trabajadas'] ?? '') != '' && !$esFinde && ($datos['ocurrencia_tipo'] ?? '') == '') {
                $observaciones = trim($observaciones . " (No cumplió 8 horas)");
            }

            $this->SetFont('Arial', 'B', 6);
            $this->Cell(15, 5, utf8_decode((string)$datos['dia_semana']), 'BTLR', 0, 'C');
            $this->SetFont('Arial', '', 6);
            $this->Cell(15, 5, utf8_decode($reg_fecha), 'BTLR', 0, 'C');
            $this->Cell(15, 5, utf8_decode((string)($datos['reg_hora_entrada'] ?? '')), 'BTLR', 0, 'C');
            $this->Cell(15, 5, utf8_decode((string)($datos['reg_hora_salida'] ?? '')), 'BTLR', 0, 'C');
            $this->Cell(15, 5, utf8_decode((string)($datos['reg_horas_trabajadas'] ?? '')), 'BTLR', 0, 'C');
            $this->Cell(15, 5, utf8_decode((string)($datos['reg_horas_extras'] ?? '')), 'BTLR', 0, 'C');
            $this->Cell(12, 5, utf8_decode((string)($datos['re'] ?? '')), 'BTLR', 0, 'C');
            $this->Cell(12, 5, utf8_decode((string)($datos['ra_80'] ?? '')), 'BTLR', 0, 'C');
            $this->Cell(12, 5, utf8_decode((string)($datos['ra_100'] ?? '')), 'BTLR', 0, 'C');
            $this->Cell(12, 5, utf8_decode((string)($datos['horas_compensadas'] ?? '')), 'BTLR', 0, 'C');
            $this->Cell(12, 5, utf8_decode((string)($datos['horas_restantes'] ?? '')), 'BTLR', 0, 'C');
            $this->SetFont('Arial', '', 5.5);
            $this->Cell(0, 5, utf8_decode(trim($observaciones)), 'BTLR', 1, 'J');

            $sumahorastrabajadas = sumarhoras($sumahorastrabajadas, $datos['reg_horas_trabajadas'] ?? '');
            $sumahorasextras = sumarhoras($sumahorasextras, $datos['reg_horas_extras'] ?? '');
        }

        // Cálculo unificado de Resumen Semanal y Mensual (incluye semanas con solo RA)
        $strSQL2 = "SELECT * FROM siap_calculo.consultar_reporte_mensual_siap($anio, $mes, $cod_persona)";
        $rs2 = db_query($strSQL2, $conn);

        $semanas_resumen = array();
        $valor_mensual = '00:00:00';
        $valor_mensual_ra80 = '00:00:00';
        $valor_mensual_ra100 = '00:00:00';
        $valor_mensual_ra = '00:00:00';

        while ($datos = db_fetch_array($rs2)) {
            $valor_semanal       = $datos['re_semanal_suma'] ?? '00:00:00';
            $valor_semanal_ra80  = $datos['ra_80_semanal'] ?? '00:00:00';
            $valor_semanal_ra100 = $datos['ra_100_semanal'] ?? '00:00:00';

            $fechamarcacion = $datos['reg_fecha'];
            $claveSemana = date('o-W', strtotime($fechamarcacion));

            $tieneAlgoSemana = ($valor_semanal !== '' && $valor_semanal !== '00:00:00')
                || ($valor_semanal_ra80 !== '' && $valor_semanal_ra80 !== '00:00:00')
                || ($valor_semanal_ra100 !== '' && $valor_semanal_ra100 !== '00:00:00');

            if ($tieneAlgoSemana && !isset($semanas_resumen[$claveSemana])) {
                $semanas_resumen[$claveSemana] = array(
                    'iso_year' => (int)date('o', strtotime($fechamarcacion)),
                    'iso_week' => (int)date('W', strtotime($fechamarcacion)),
                    're'       => ($valor_semanal !== '' && $valor_semanal !== '00:00:00') ? $valor_semanal : '00:00:00',
                    'ra80'     => ($valor_semanal_ra80 !== '' && $valor_semanal_ra80 !== '00:00:00') ? $valor_semanal_ra80 : '',
                    'ra100'    => ($valor_semanal_ra100 !== '' && $valor_semanal_ra100 !== '00:00:00') ? $valor_semanal_ra100 : ''
                );
            }

            if (!empty($datos['re_mensual_suma'])) {
                $valor_mensual = $datos['re_mensual_suma'];
            }
            if (!empty($datos['ra_80_mensual'])) {
                $valor_mensual_ra80 = $datos['ra_80_mensual'];
            }
            if (!empty($datos['ra_100_mensual'])) {
                $valor_mensual_ra100 = $datos['ra_100_mensual'];
            }
            if (!empty($datos['ra_mensual_suma'])) {
                $valor_mensual_ra = $datos['ra_mensual_suma'];
            }
        }

        $this->SetFont('Arial', 'B', 7);
        $this->Cell(60, 5, utf8_decode("TOTALES"), 'BTLR', 0, 'C', true);
        $this->Cell(15, 5, $sumahorastrabajadas, 'BLRT', 0, 'C', true);
        $this->Cell(15, 5, $sumahorasextras, 'BLRT', 0, 'C', true);
        $this->Cell(12, 5, $valor_mensual, 'BLRT', 0, 'C', true);
        $this->Cell(12, 5, $valor_mensual_ra80, 'BLRT', 0, 'C', true);
        $this->Cell(12, 5, $valor_mensual_ra100, 'BLRT', 0, 'C', true);
        $this->Cell(0, 5, '', 'BLRT', 1, 'C', true);

        $this->Ln(5);
        $this->Cell(45, 5, '', '', 0, 'C');
        $this->Cell(40, 5, 'Resumen Semanal', 'BTLR', 0, 'C', true);
        $this->Cell(20, 5, 'R.E.', 'BLRT', 0, 'C', true);
        $this->Cell(20, 5, 'R.A. 80%', 'BLRT', 0, 'C', true);
        $this->Cell(20, 5, 'R.A. 100%', 'BLRT', 0, 'C', true);
        $this->Cell(55, 5, '', '', 1, 'C');

        foreach ($semanas_resumen as $sem) {
            $de_a = getStartAndEndDate($sem['iso_week'], $sem['iso_year']);
            $this->SetFont('Arial', '', 6);
            $this->Cell(45, 5, '', '', 0, 'C');
            $this->Cell(40, 5, 'Semana del ' . $de_a[0] . ' al ' . $de_a[1], 'BLRT', 0, 'C');
            $this->Cell(20, 5, $sem['re'], 'BLRT', 0, 'C');
            $this->Cell(20, 5, $sem['ra80'], 'BLRT', 0, 'C');
            $this->Cell(20, 5, $sem['ra100'], 'BLRT', 0, 'C');
            $this->Cell(55, 5, '', '', 1, 'C');
        }

        $this->SetFont('Arial', 'B', 9);
        $this->Cell(45, 5, '', '', 0, 'C');
        $this->Cell(40, 5, 'Total Mensual', 'BLRT', 0, 'C', true);
        $this->Cell(20, 5, $valor_mensual, 'BLRT', 0, 'C');
        $this->Cell(20, 5, $valor_mensual_ra80, 'BLRT', 0, 'C');
        $this->Cell(20, 5, $valor_mensual_ra100, 'BLRT', 0, 'C');
        $this->Cell(55, 5, '', '', 1, 'C');
        $this->Cell(105, 5, '', '', 0, 'C');
        $this->Cell(40, 5, $valor_mensual_ra, 'BLRT', 0, 'C');

        $this->Ln(10);
        if (count($tipos_ocurrencias) > 0) {
            $strSQL = "
                SELECT ocu_cod_persona, ocu_fecha_desde, ocu_descripcion, tip_descripcion, tip_codigo
                FROM ocurrencias o
                     INNER JOIN tipos_ocurrencias to2 ON to2.tip_cod = o.ocu_tipo
                WHERE o.ocu_cod_persona = $cod_persona
                  AND EXTRACT(MONTH FROM ocu_fecha_desde) = $mes
                  AND EXTRACT(YEAR FROM ocu_fecha_desde) = $anio
                ORDER BY o.ocu_fecha_desde
            ";
            $rs = db_query($strSQL, $conn);

            $this->SetFont('Arial', '', 5);
            $this->Cell(15, 3, utf8_decode('Observaciones'), '', 1, 'L');
            $this->SetFont('Arial', '', 4);

            while ($datos = db_fetch_array($rs)) {
                $this->Cell(8, 2, date('d/m/Y', strtotime($datos['ocu_fecha_desde'])), '', 0, 'L');
                $this->Cell(0, 2, utf8_decode($datos['tip_codigo'] . " - " . $datos['tip_descripcion'] . " " . $datos['ocu_descripcion']), '', 1, 'L');
            }
        }
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 6);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->SetFont('Times', '', 6);
$pdf->AliasNbPages();
$pdf->AddPage();
$data = $pdf->LoadData(null);
$pdf->Output('REGISTRO_ASISTENCIA_' . $cod_persona . '.pdf', 'I');

function getStartAndEndDate($week, $year)
{
    $dto = new DateTime();
    $dto->setISODate($year, $week);
    $startDate = $dto->format('d/m/Y');
    $dto->modify('+4 days');
    $endDate = $dto->format('d/m/Y');
    return array($startDate, $endDate);
}

function getMonthName($month)
{
    $meses = array(
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
    );
    return $meses[$month] ?? '';
}

function sumarhoras($hora1, $hora2)
{
    $xhora1 = explode(":", (string)$hora1);
    $xhora2 = explode(":", (string)$hora2);

    $horas = (int)($xhora1[0] ?? 0) + (int)($xhora2[0] ?? 0);
    $minutos = (int)($xhora1[1] ?? 0) + (int)($xhora2[1] ?? 0);
    $segundos = (int)($xhora1[2] ?? 0) + (int)($xhora2[2] ?? 0);

    $minutos += intdiv($segundos, 60);
    $segundos %= 60;

    $horas += intdiv($minutos, 60);
    $minutos %= 60;

    return sprintf("%02d:%02d:%02d", $horas, $minutos, $segundos);
}

?>