<?php
@ini_set("display_errors", "1");
@ini_set("display_startup_errors", "1");
@ini_set('max_execution_time', 300);
@ini_set('memory_limit', '512M');

require_once("include/dbcommon.php");
add_nocache_headers();

$personales = (int)($_POST['personales'] ?? 0);
$mes        = (int)($_POST['mes'] ?? 0);
$anho       = (int)($_POST['anho'] ?? 0);

$responsive = isset($_POST['responsive']) ? $_POST['responsive'] : false;

$conn = db_connect();

$turnosSQL = "SELECT t.tur_descripcion,
                        t.tur_entrada,
                        t.tur_salida,
                        t.tur_tipo,
                        pe.per_nombre,  
                        pe.per_apellido,
                        pe.per_ci,
                        t.tur_horas_trabajo,
                        tt.tip_descripcion,
                        tur_fecha_desde,
                        tur_fecha_hasta,
                        p.par_valor_time as tolerancia
                FROM turnos t
                    INNER JOIN tipos_turnos tt ON tt.tip_cod = t.tur_tipo
                    INNER JOIN personales pe on pe.per_cod = t.tur_cod_personal
                    INNER JOIN parametros p ON p.par_cod = t.tur_tolerancia
                WHERE t.tur_cod_personal = $personales
                AND t.tur_fecha_desde <= (date_trunc('month', make_date($anho, $mes, 1)) + INTERVAL '1 month') - INTERVAL '1 day'
                AND (t.tur_fecha_hasta IS NULL OR t.tur_fecha_hasta >= make_date($anho, $mes, 1))
                AND t.tur_estado = '1'
                ORDER BY t.tur_codigo DESC
                LIMIT 1";
$rsTurnos = db_query($turnosSQL, $conn);
$rowTurnos = db_fetch_array($rsTurnos);

$fecha_desde = !empty($rowTurnos['tur_fecha_desde']) ? date('d/m/Y', strtotime($rowTurnos['tur_fecha_desde'])) : '';
$fecha_hasta = !empty($rowTurnos['tur_fecha_hasta']) ? date('d/m/Y', strtotime($rowTurnos['tur_fecha_hasta'])) : '';
$rowTurnos['tur_fecha_desde'] = ($fecha_desde !== '') ? ("del " . $fecha_desde . " al " . $fecha_hasta) : '';

$cod_tipo_turno = $rowTurnos['tur_tipo'] ?? null;

// Consulta unificada al adaptador de siap_calculo (prioriza cierre oficial publicado)
$strSQL = "SELECT * FROM siap_calculo.consultar_reporte_mensual_siap($anho, $mes, $personales)";
$rs = db_query($strSQL, $conn);

$filasReporte = array();
$semanas_resumen = array();
$valor_mensual = '00:00:00';
$valor_mensual_ra80 = '00:00:00';
$valor_mensual_ra100 = '00:00:00';
$valor_mensual_ra = '00:00:00';
$origen_calculo = 'SIN_CIERRE_OFICIAL';
$publicacion_numero = null;
$publicacion_accion = null;

while ($datos = db_fetch_array($rs)) {
    $filasReporte[] = $datos;

    if (!empty($datos['origen_calculo'])) {
        $origen_calculo = $datos['origen_calculo'];
        $publicacion_numero = $datos['publicacion_numero'] ?? null;
        $publicacion_accion = $datos['publicacion_accion'] ?? null;
    }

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

// Aviso claro del origen de los datos (Cierre Oficial vs Período Abierto)
if ($origen_calculo === 'OFICIAL_PUBLICADO') {
    echo "<div class='alert alert-success' style='margin-bottom:15px;'>";
    echo "<strong>Resultado Oficial Publicado (siap_calculo):</strong> ";
    echo htmlspecialchars((string)$publicacion_accion, ENT_QUOTES, 'UTF-8') . " N.&ordm; " . htmlspecialchars((string)$publicacion_numero, ENT_QUOTES, 'UTF-8');
    echo " &middot; Datos congelados e inmutables (pantalla y PDF leen exactamente el mismo cierre).";
    echo "</div>";
} else {
    echo "<div class='alert alert-warning' style='margin-bottom:15px;'>";
    echo "<strong>Per&iacute;odo sin cierre oficial en siap_calculo:</strong> mostrando vista preliminar de referencia.";
    echo "</div>";
}

// Panel Datos del Turno (mismo diseño original)
echo "<div class='panel panel-default'>";
echo "<div class='panel-heading'>Datos del Turno</div>";
echo "<div class='panel-body'>";
echo "<form class='form-horizontal'>";
echo "<div class='form-group'>";
echo "<label class='control-label col-sm-2' for='tur_descripcion'>Descripci&oacute;n:</label>";
echo "<div class='col-sm-10'>";
echo "<input type='text' class='form-control' id='tur_descripcion' value='" . htmlspecialchars(($rowTurnos['tur_descripcion'] ?? '') . " " . ($rowTurnos['tur_fecha_desde'] ?? ''), ENT_QUOTES, 'UTF-8') . "' readonly>";
echo "</div>";
echo "</div>";
echo "<div class='form-group'>";
echo "<label class='control-label col-sm-2' for='tur_entrada'>Entrada:</label>";
echo "<div class='col-sm-10 col-md-4'>";
echo "<input type='text' class='form-control' id='tur_entrada' value='" . htmlspecialchars((string)($rowTurnos['tur_entrada'] ?? ''), ENT_QUOTES, 'UTF-8') . "' readonly>";
echo "</div>";
echo "<label class='control-label col-sm-2' for='tur_salida'>Salida:</label>";
echo "<div class='col-sm-10 col-md-4'>";
echo "<input type='text' class='form-control' id='tur_salida' value='" . htmlspecialchars((string)($rowTurnos['tur_salida'] ?? ''), ENT_QUOTES, 'UTF-8') . "' readonly>";
echo "</div>";
echo "</div>";
echo "<div class='form-group'>";
echo "<label class='control-label col-sm-2' for='tur_horas_trabajo'>Horas Trabajo:</label>";
echo "<div class='col-sm-10 col-md-4'>";
echo "<input type='text' class='form-control' id='tur_horas_trabajo' value='" . htmlspecialchars((string)($rowTurnos['tur_horas_trabajo'] ?? ''), ENT_QUOTES, 'UTF-8') . "' readonly>";
echo "</div>";
echo "<label class='control-label col-sm-2' for='tolerancia'>Tolerancia:</label>";
echo "<div class='col-sm-10 col-md-4'>";
echo "<input type='text' class='form-control' id='tolerancia' value='" . htmlspecialchars((string)($rowTurnos['tolerancia'] ?? ''), ENT_QUOTES, 'UTF-8') . "' readonly>";
echo "</div>";
echo "</div>";
echo "<div class='form-group'>";
echo "<label class='control-label col-sm-2' for='tip_descripcion'>Tipo:</label>";
echo "<div class='col-sm-10'>";
echo "<input type='text' class='form-control' id='tip_descripcion' value='" . htmlspecialchars((string)($rowTurnos['tip_descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') . "' readonly>";
echo "</div>";
echo "</div>";
echo "</form>";
echo "</div>";
echo "</div>";

// Panel Resumen Horas Extras - Horas Adicionales (Semanal y Mensual)
echo "<div class='panel panel-default'>";
echo "<div class='panel-heading'>Resumen Horas Extras - Horas Adicionales</div>";
echo "<div class='panel-body'>";
echo "<div class='row'>";
echo "<div class='col-sm-6'>";
echo "<div class='panel panel-default'>";
echo "<div class='panel-heading'>Semanal</div>";
echo "<div class='panel-body'>";
echo "<table class='table table-striped table-bordered table-hover'>";
echo "<thead>";
echo "<tr>";
echo "<th>Semana</th>";
echo "<th>R.E.</th>";
echo "<th>R.A. 80%</th>";
echo "<th>R.A. 100%</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";

foreach ($semanas_resumen as $sem) {
    $de_a = getStartAndEndDate($sem['iso_week'], $sem['iso_year']);
    echo "<tr>";
    echo "<td> Semana del " . $de_a[0] . " a " . $de_a[1] . "</td>";
    echo "<td>" . $sem['re'] . "</td>";
    echo "<td>" . $sem['ra80'] . "</td>";
    echo "<td>" . $sem['ra100'] . "</td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";
echo "</div>";
echo "</div>";
echo "</div>";

echo "<div class='col-sm-6'>";
echo "<div class='panel panel-default'>";
echo "<div class='panel-heading'>Mensual</div>";
echo "<div class='panel-body'>";
echo "<table class='table table-striped table-bordered table-hover'>";
echo "<thead>";
echo "<tr>";
echo "<th>Mes</th>";
echo "<th>R.E.</th>";
echo "<th>R.A. 80%</th>";
echo "<th>R.A. 100%</th>";
echo "<th>R.A. Total</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";
echo "<tr>";
echo "<td>" . getMonthName($mes) . "</td>";
echo "<td>" . $valor_mensual . "</td>";
echo "<td>" . $valor_mensual_ra80 . "</td>";
echo "<td>" . $valor_mensual_ra100 . "</td>";
echo "<td>" . $valor_mensual_ra . "</td>";
echo "</tr>";
echo "</tbody>";
echo "</table>";
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";

// Grilla diaria (exactamente las mismas columnas originales)
echo "<table id='grilla_marcaciones' class='table table-striped table-bordered table-hover' style='width:100%'>";
echo "<thead>";
echo "<tr>";
echo "<th>Dia</th>";
echo "<th>Fecha</th>";
echo "<th>Entrada</th>";
echo "<th>Salida</th>";
echo "<th>Horas Trabajadas</th>";
echo "<th>R.E.</th>";
echo "<th>R.A. 80%</th>";
echo "<th>R.A. 100%</th>";
echo "<th>Retraso(Ll. Tardía)</th>";
echo "<th>A compensar</th>";
echo "<th>Compensadas</th>";
echo "<th>Restantes</th>";
echo "<th>Observación</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";

$hoy_comparable = date('Y-m-d');
foreach ($filasReporte as $row) {
    $reg_fecha = date('d/m/Y', strtotime($row['reg_fecha']));
    $observaciones = trim(($row['feriado_descripcion'] ?? '') . " " . ($row['ocurrencia_tipo'] ?? '') . " " . ($row['ocurrencia_descripcion'] ?? '') . " " . ($row['tolerancia_especial'] ?? ''));

    $reg_fecha_comparable = date('Y-m-d', strtotime($row['reg_fecha']));
    $esHabil = ($row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO');

    if ($reg_fecha_comparable < $hoy_comparable) {
        if (($row['reg_hora_entrada'] ?? '') == '' && ($row['reg_hora_salida'] ?? '') == '' && ($row['feriado_descripcion'] ?? '') == '' && ($row['ocurrencia_tipo'] ?? '') == '' && $esHabil) {
            $observaciones = trim($observaciones . " (Ausencia)");
        } else {
            if (($row['reg_hora_entrada'] ?? '') == '' && ($row['feriado_descripcion'] ?? '') == '' && ($row['ocurrencia_tipo'] ?? '') == '' && $esHabil) {
                $observaciones = trim($observaciones . " (Omisión de Marcación de Entrada)");
            }

            if (($row['reg_hora_salida'] ?? '') == '' && ($row['feriado_descripcion'] ?? '') == '' && ($row['ocurrencia_tipo'] ?? '') == '' && $esHabil) {
                $observaciones = trim($observaciones . " (Omisión de Marcación de Salida)");
            }
        }
    }

    if ($cod_tipo_turno == 4 && ($row['reg_horas_trabajadas'] ?? '') < '08:00:00' && ($row['reg_horas_trabajadas'] ?? '') != '' && ($row['ocurrencia_tipo'] ?? '') == '') {
        $observaciones = trim($observaciones . " (No cumplió 8 horas)");
    }

    echo "<tr>";
    echo "<td>" . $row['dia_semana'] . "</td>";
    echo "<td>" . $reg_fecha . "</td>";

    if (($row['reg_hora_entrada'] ?? '') == '' && ($row['feriado_descripcion'] ?? '') == '' && $esHabil) {
        echo "<td class='danger'>S/M</td>";
    } else {
        echo "<td>" . ($row['reg_hora_entrada'] ?? '') . "</td>";
    }

    if (($row['reg_hora_salida'] ?? '') == '' && ($row['feriado_descripcion'] ?? '') == '' && $esHabil) {
        echo "<td class='danger'>S/M</td>";
    } else {
        echo "<td>" . ($row['reg_hora_salida'] ?? '') . "</td>";
    }

    echo "<td>" . ($row['reg_horas_trabajadas'] ?? '') . "</td>";
    echo "<td>" . (($row['re'] ?? '00:00:00') > '00:00:00' ? $row['re'] : '') . "</td>";
    echo "<td>" . (($row['ra_80'] ?? '00:00:00') > '00:00:00' ? $row['ra_80'] : '') . "</td>";
    echo "<td>" . (($row['ra_100'] ?? '00:00:00') > '00:00:00' ? $row['ra_100'] : '') . "</td>";

    if (($row['reg_retraso'] ?? '00:00:00') > '00:00:00') {
        echo "<td class='danger'>" . $row['reg_retraso'] . "</td>";
    } else {
        echo "<td></td>";
    }

    echo "<td>" . ($row['horas_a_compensar'] ?? '') . "</td>";
    echo "<td>" . ($row['horas_compensadas'] ?? '') . "</td>";
    echo "<td>" . ($row['horas_restantes'] ?? '') . "</td>";
    echo "<td>" . $observaciones . "</td>";
    echo "</tr>";
}
echo "</tbody>";
echo "</table>";

echo "<script>
$(document).ready(function() {
    var nombre = " . json_encode(trim(($rowTurnos['per_nombre'] ?? '') . " " . ($rowTurnos['per_apellido'] ?? ''))) . ";
    var ci = " . json_encode((string)($rowTurnos['per_ci'] ?? '')) . ";
    var entrada = " . json_encode((string)($rowTurnos['tur_entrada'] ?? '')) . ";
    var salida = " . json_encode((string)($rowTurnos['tur_salida'] ?? '')) . ";
    var horas_trabajo = " . json_encode((string)($rowTurnos['tur_horas_trabajo'] ?? '')) . ";
    var tipo = " . json_encode((string)($rowTurnos['tip_descripcion'] ?? '')) . ";
    var personales = " . $personales . ";
    var mes = " . $mes . ";
    var anho = " . $anho . ";

    var titulo = 'Resumen Mensual de Marcaciones Funcionario: ' + nombre + ' CI: ' + ci + ' Código: ' + personales;
    var mensaje = ' Mes: ' + getMonthName(mes) + ' Año: ' + anho + '  Hora de Entrada: ' + entrada + ' Hora de Salida: ' + salida + ' Horas de Trabajo: ' + horas_trabajo + ' Tipo de Turno: ' + tipo;

    $('#grilla_marcaciones').DataTable({
        dom: 'Bfrtip',
        pageLength: 31,
        buttons: [
            'copy', 'csv',
            {
                extend: 'excelHtml5',
                text: 'Exportar a Excel',
                title: titulo,
                messageTop: mensaje,
                messageBottom: 'Generado por SIAP'
            },
            'print',
            {
                text: 'Resumen Mensual PDF',
                action: function (e, dt, node, config) {
                    var url = 'marcaciones_list_pdf.php?cod_persona=' + personales + '&mes=' + mes + '&anio=' + anho;
                    window.open(url, '_blank');
                }
            }
        ],
        order: [[1, 'asc']],
        fixedHeader: { header: true },
        language: { url: 'plugins/datatables/Spanish.json' }
    });

    function getMonthName(month) {
        var monthNames = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        return monthNames[month - 1];
    }
});
</script>";

db_close($conn);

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

die();