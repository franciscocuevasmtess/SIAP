<?php
@ini_set("display_errors", "1");
@ini_set("display_startup_errors", "1");
@ini_set('max_execution_time', 0);

require_once("include/dbcommon.php");
add_nocache_headers();

$mes  = (int)($_POST['mes'] ?? 0);
$anho = (int)($_POST['anho'] ?? 0);

$conn = db_connect();

$strSQL = "SELECT * FROM siap_calculo.consultar_resumen_general_siap($anho, $mes)";
$rs = db_query($strSQL, $conn);

$filas = array();
$totalReSeg = 0;
$totalRa80Seg = 0;
$totalRa100Seg = 0;
$origenCalculo = 'SIN_CIERRE_OFICIAL';
$publicacionNumero = null;
$publicacionAccion = null;

while ($row = db_fetch_array($rs)) {
    $filas[] = $row;
    if (!empty($row['origen_calculo'])) {
        $origenCalculo = $row['origen_calculo'];
        $publicacionNumero = $row['publicacion_numero'] ?? null;
        $publicacionAccion = $row['publicacion_accion'] ?? null;
    }
    $totalReSeg    += parseIntervalToSec($row['re_mensual_suma'] ?? '');
    $totalRa80Seg  += parseIntervalToSec($row['ra_80_mensual'] ?? '');
    $totalRa100Seg += parseIntervalToSec($row['ra_100_mensual'] ?? '');
}

$totalReStr    = formatSecToHms($totalReSeg);
$totalRa80Str  = formatSecToHms($totalRa80Seg);
$totalRa100Str = formatSecToHms($totalRa100Seg);

echo "<style>
    #selected-hours, #selected-ra80, #selected-ra100 {
        animation: none;
        text-align: center;
        padding: 10px;
    }
    #selected-hours.pulse, #selected-ra80.pulse, #selected-ra100.pulse {
        animation: pulse 0.5s ease-in-out;
    }
    .table {
        width: 100%;
        table-layout: fixed;
    }
    .table th, .table td {
        text-align: center;
        vertical-align: middle;
        padding: 10px;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
    #modal_marcaciones .modal-dialog {
        width: 95%;
    }
</style>";

if ($origenCalculo === 'OFICIAL_PUBLICADO') {
    echo "<div class='alert alert-success' style='margin-bottom:15px;'>";
    echo "<strong>Resumen General Oficial Publicado (siap_calculo):</strong> ";
    echo htmlspecialchars((string)$publicacionAccion, ENT_QUOTES, 'UTF-8') . " N.&ordm; " . htmlspecialchars((string)$publicacionNumero, ENT_QUOTES, 'UTF-8');
    echo " &middot; Totales congelados del cierre vigente (" . count($filas) . " funcionario(s) incluidos en el cierre).";
    echo "</div>";
} else {
    echo "<div class='alert alert-warning' style='margin-bottom:15px;'>";
    echo "<strong>Per&iacute;odo sin cierre oficial en siap_calculo:</strong> mostrando vista preliminar de referencia.";
    echo "</div>";
}

echo "<div class='row'>";
echo "<div class='col-md-6'>";
echo "<div class='panel panel-default'>";
echo "<div class='panel-heading'>Total de Horas RE - RA</div>";
echo "<div class='panel-body'>";
echo "<table class='table table-bordered table-hover'>";
echo "<thead><tr><th>Total R.E.</th><th>Total R.A. 80%</th><th>Total R.A. 100%</th></tr></thead>";
echo "<tbody><tr>";
echo "<td>" . htmlspecialchars($totalReStr, ENT_QUOTES, 'UTF-8') . "</td>";
echo "<td>" . htmlspecialchars($totalRa80Str, ENT_QUOTES, 'UTF-8') . "</td>";
echo "<td>" . htmlspecialchars($totalRa100Str, ENT_QUOTES, 'UTF-8') . "</td>";
echo "</tr></tbody>";
echo "</table>";
echo "</div></div></div>";

echo "<div class='col-md-6'>";
echo "<div class='panel panel-default'>";
echo "<div class='panel-heading'>Horas Seleccionadas</div>";
echo "<div class='panel-body'>";
echo "<table class='table table-bordered table-hover'>";
echo "<thead><tr><th>RE</th><th>RA 80%</th><th>RA 100%</th></tr></thead>";
echo "<tbody><tr>";
echo "<td id='selected-hours'>00:00:00</td>";
echo "<td id='selected-ra80'>00:00:00</td>";
echo "<td id='selected-ra100'>00:00:00</td>";
echo "</tr></tbody>";
echo "</table>";
echo "</div></div></div>";
echo "</div>";

echo "<table id='grilla_horas' class='table table-striped table-bordered' style='width:100%'>";
echo "<thead><tr>";
echo "<th>C&oacute;digo</th>";
echo "<th>C&eacute;dula</th>";
echo "<th>Nombre</th>";
echo "<th>Apellido</th>";
echo "<th>Total Horas R.E.</th>";
echo "<th>Total Horas R.A. 80%</th>";
echo "<th>Total Horas R.A. 100%</th>";
echo "<th>Ver Marcaci&oacute;n</th>";
echo "</tr></thead>";
echo "<tbody>";

foreach ($filas as $row) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars((string)$row['reg_cod_personal'], ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars((string)$row['per_ci'], ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars((string)$row['per_nombre'], ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars((string)$row['per_apellido'], ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars((string)($row['re_mensual_suma'] ?? '00:00:00'), ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars((string)($row['ra_80_mensual'] ?? '00:00:00'), ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td>" . htmlspecialchars((string)($row['ra_100_mensual'] ?? '00:00:00'), ENT_QUOTES, 'UTF-8') . "</td>";
    echo "<td style='text-align:center;'><a href='javascript:void(0);'><span class='glyphicon glyphicon-time' title='Ver Marcaciones' data-toggle='modal' data-target='#modal_marcaciones'></span></a></td>";
    echo "</tr>";
}
echo "</tbody></table>";

echo "<div class='modal fade' id='modal_marcaciones' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>";
echo "<div class='modal-dialog modal-lg'>";
echo "<div class='modal-content'>";
echo "<div class='modal-header'>";
echo "<button type='button' class='close' data-dismiss='modal' aria-hidden='true'>&times;</button>";
echo "<h4 class='modal-title' id='myModalLabel'>Marcaciones <span id='nomape'></span></h4>";
echo "</div>";
echo "<div class='modal-body'><div id='marcaciones_funcionario'></div></div>";
echo "<div class='modal-footer'><button type='button' class='btn btn-default' data-dismiss='modal'>Cerrar</button></div>";
echo "</div></div></div>";

echo "<script>
$(document).ready(function() {
    var mes = " . $mes . ";
    var anho = " . $anho . ";
    var titulo = 'Resumen de Horas Extras del mes de ' + getMonthName(mes) + ' de ' + anho;

    $('#modal_marcaciones').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var personales = button.closest('tr').find('td:first').text();
        var nombre = button.closest('tr').find('td:eq(2)').text();
        var apellido = button.closest('tr').find('td:eq(3)').text();

        $.ajax({
            type: 'POST',
            url: 'marcaciones_list_ajax.php',
            data: { personales: personales, mes: mes, anho: anho },
            success: function(data) {
                $('#nomape').text(nombre + ' ' + apellido);
                $('#marcaciones_funcionario').html(data);
            }
        });
    });

    var table = $('#grilla_horas').DataTable({
        pageLength: 500,
        layout: {
            topStart: {
                buttons: [
                    'copy', 'csv',
                    {
                        extend: 'excelHtml5',
                        text: 'Excel',
                        title: titulo
                    },
                    {
                        text: 'PDF',
                        action: function (e, dt, node, config) {
                            var selectedRows = table.rows({ selected: true }).data();
                            var selectedCodes = [];
                            selectedRows.each(function(value, index) {
                                selectedCodes.push(value[0]);
                            });
                            if (selectedCodes.length > 0) {
                                var url = 'marcaciones_resumen_general_pdf.php?cod_persona=' + selectedCodes.join(',') + '&mes=' + mes + '&anio=' + anho;
                                window.open(url, '_blank');
                            } else {
                                var url = 'marcaciones_resumen_general_pdf.php?cod_persona=&mes=' + mes + '&anio=' + anho + '&general=1';
                                window.open(url, '_blank');
                            }
                        }
                    }
                ]
            },
            topEnd: {
                search: { placeholder: 'Código, CI, nombre o apellido' }
            },
            bottomEnd: {
                paging: { numbers: 3 }
            }
        },
        select: true,
        order: [[0, 'asc']],
        language: { url: 'plugins/datatables/Spanish.json' }
    });

    function updateSelectedHours() {
        var selectedTimes = table.rows({ selected: true }).data().pluck(4).toArray();
        var selectedTimesRA80 = table.rows({ selected: true }).data().pluck(5).toArray();
        var selectedTimesRA100 = table.rows({ selected: true }).data().pluck(6).toArray();

        $('#selected-hours').text(sumTimes(selectedTimes)).addClass('pulse');
        $('#selected-ra80').text(sumTimes(selectedTimesRA80)).addClass('pulse');
        $('#selected-ra100').text(sumTimes(selectedTimesRA100)).addClass('pulse');

        setTimeout(function() {
            $('#selected-hours, #selected-ra80, #selected-ra100').removeClass('pulse');
        }, 500);
    }

    table.on('select deselect', function() { updateSelectedHours(); });

    function sumTimes(times) {
        var totalSeconds = 0;
        times.forEach(function(time) {
            if (typeof time === 'string' && time.indexOf(':') !== -1) {
                var parts = time.split(':');
                totalSeconds += (+parts[0]) * 3600 + (+parts[1]) * 60 + (+parts[2]);
            }
        });
        var hours = Math.floor(totalSeconds / 3600);
        var minutes = Math.floor((totalSeconds % 3600) / 60);
        var seconds = totalSeconds % 60;
        return String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
    }

    function getMonthName(month) {
        var monthNames = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        return monthNames[month - 1] || '';
    }
});
</script>";

db_close($conn);

function parseIntervalToSec($val)
{
    $s = trim((string)$val);
    if ($s === '') return 0;
    $sign = 1;
    if ($s[0] === '-') {
        $sign = -1;
        $s = ltrim(substr($s, 1));
    }
    $days = 0;
    if (preg_match('/^(\d+)\s+days?\s*(.*)$/i', $s, $m)) {
        $days = (int)$m[1];
        $s = trim($m[2]);
    }
    $h = $min = $sec = 0;
    if ($s !== '' && strpos($s, ':') !== false) {
        $parts = explode(':', $s);
        $h = (int)($parts[0] ?? 0);
        $min = (int)($parts[1] ?? 0);
        $sec = (int)floor((float)($parts[2] ?? 0));
    }
    return $sign * ($days * 86400 + $h * 3600 + $min * 60 + $sec);
}

function formatSecToHms($total)
{
    $sign = $total < 0 ? '-' : '';
    $abs = abs((int)$total);
    $h = intdiv($abs, 3600);
    $m = intdiv($abs % 3600, 60);
    $s = $abs % 60;
    return sprintf('%s%02d:%02d:%02d', $sign, $h, $m, $s);
}

die();