<?php

require('fpdf/fpdf.php');
require_once("include/dbcommon.php");
global $conn;

$mes         = (int)($_GET['mes'] ?? 0);
$anio        = (int)($_GET['anio'] ?? 0);
$cod_persona = (string)($_GET['cod_persona'] ?? '');
$general     = (string)($_GET['general'] ?? '');

class PDF extends FPDF
{
    function Header()
    {
        if ($this->PageNo() === 1) {
            GLOBAL $mes, $anio;

            $usuario = utf8_decode((string)($_SESSION['UserID'] ?? ''));
            $fecha = date('d/m/y H:i:s');
            $fechaimp = utf8_decode("Fecha: ") . $fecha;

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
            $this->Cell(0, 4, utf8_decode("RESUMEN MENSUAL DE HORAS EXTRAS"), 0, 1, 'C');

            $this->Ln(2);
            $this->SetFont('Arial', 'B', 10);
            $mes_nombre = getMonthName($mes);
            $this->Cell(0, 4, utf8_decode("Año ") . $anio . " " . utf8_decode("Mes ") . $mes_nombre, 0, 1, 'C');
            $this->Ln(2);
        }
    }

    function LoadData()
    {
        GLOBAL $general, $mes, $anio, $cod_persona, $conn;

        $codigos = array_values(array_filter(array_map('intval', explode(',', $cod_persona)), function ($v) {
            return $v > 0;
        }));

        if ($general === '1' || count($codigos) === 0) {
            $strSQL = "SELECT * FROM siap_calculo.consultar_resumen_general_siap($anio, $mes)";
        } else {
            $cod_persona_list = implode(',', $codigos);
            $strSQL = "SELECT * FROM siap_calculo.consultar_resumen_general_siap($anio, $mes) WHERE reg_cod_personal IN ($cod_persona_list)";
        }
        $rs = db_query($strSQL, $conn);

        $this->SetFillColor(153, 153, 153);
        $this->SetTextColor(0);
        $this->SetFont('Arial', 'B', 6.2);
        $this->Cell(10, 7, utf8_decode('Codigo'), 1, 0, 'C', true);
        $this->Cell(15, 7, utf8_decode('Cedula'), 1, 0, 'C', true);
        $this->Cell(55, 7, utf8_decode('Nombre'), 1, 0, 'C', true);
        $this->Cell(55, 7, utf8_decode('Apellido'), 1, 0, 'C', true);
        $this->Cell(19, 7, utf8_decode('R.E.'), 1, 0, 'C', true);
        $this->Cell(19, 7, utf8_decode('R.A. 80%'), 1, 0, 'C', true);
        $this->Cell(0, 7, utf8_decode('R.A. 100%'), 1, 1, 'C', true);
        $this->SetFont('Arial', '', 6);

        $sumahorasextras = '00:00:00';
        $sumahoraRA80    = '00:00:00';
        $sumahoraRA100   = '00:00:00';

        while ($datos = db_fetch_array($rs)) {
            $ciSoloDigitos = preg_replace('/\D+/', '', (string)($datos['per_ci'] ?? ''));
            $ciFormato = $ciSoloDigitos !== '' ? number_format((float)$ciSoloDigitos, 0, '.', '.') : '';

            $this->SetFont('Arial', 'B', 6);
            $this->Cell(10, 5, utf8_decode((string)$datos['reg_cod_personal']), 'BTLR', 0, 'C');
            $this->Cell(15, 5, $ciFormato, 'BTLR', 0, 'C');
            $this->Cell(55, 5, utf8_decode((string)$datos['per_nombre']), 'BTLR', 0, 'C');
            $this->Cell(55, 5, utf8_decode((string)$datos['per_apellido']), 'BTLR', 0, 'C');
            $this->Cell(19, 5, utf8_decode((string)($datos['re_mensual_suma'] ?? '00:00:00')), 'BTLR', 0, 'C');
            $this->Cell(19, 5, utf8_decode((string)($datos['ra_80_mensual'] ?? '00:00:00')), 'BTLR', 0, 'C');
            $this->Cell(0, 5, utf8_decode((string)($datos['ra_100_mensual'] ?? '00:00:00')), 'BTLR', 1, 'C');

            $sumahorasextras = sumarhoras($sumahorasextras, $datos['re_mensual_suma'] ?? '00:00:00');
            $sumahoraRA80    = sumarhoras($sumahoraRA80, $datos['ra_80_mensual'] ?? '00:00:00');
            $sumahoraRA100   = sumarhoras($sumahoraRA100, $datos['ra_100_mensual'] ?? '00:00:00');
        }

        $this->SetFont('Arial', 'B', 7);
        $this->Cell(135, 5, utf8_decode('Total Horas'), 'BTLR', 0, 'R');
        $this->Cell(19, 5, utf8_decode($sumahorasextras), 'BTLR', 0, 'C');
        $this->Cell(19, 5, utf8_decode($sumahoraRA80), 'BTLR', 0, 'C');
        $this->Cell(0, 5, utf8_decode($sumahoraRA100), 'BTLR', 1, 'C');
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
$pdf->LoadData();
$pdf->Output('RESUMEN_MENSUAL_' . $mes . '_' . $anio . '.pdf', 'I');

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

    $horas    = (int)($xhora1[0] ?? 0) + (int)($xhora2[0] ?? 0);
    $minutos  = (int)($xhora1[1] ?? 0) + (int)($xhora2[1] ?? 0);
    $segundos = (int)($xhora1[2] ?? 0) + (int)($xhora2[2] ?? 0);

    $minutos  += intdiv($segundos, 60);
    $segundos %= 60;
    $horas    += intdiv($minutos, 60);
    $minutos  %= 60;

    return sprintf("%02d:%02d:%02d", $horas, $minutos, $segundos);
}

?>