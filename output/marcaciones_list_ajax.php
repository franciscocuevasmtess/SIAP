<?php
@ini_set("display_errors", "1");
@ini_set("display_startup_errors", "1");
@ini_set('max_execution_time', 300); // Set execution time to 5 minutes
@ini_set('memory_limit', '512M'); // Increase memory limit to 512MB

require_once("include/dbcommon.php");
add_nocache_headers();


//Recibimos los parametros enviados por POST
$personales = $_POST['personales'];
$mes        = $_POST['mes'];
$anho       = $_POST['anho'];


//verificar si va a ser responsive o no la tabla  por que el valor puede estar o no 
isset($_POST['responsive']) ? $responsive = $_POST['responsive'] : $responsive = false;


//datos del turno del funcionario dentro de un form bootstrap 3 responsivo con los datos obtenidos de la funcion obtener_datos_turno_funcionario
$conn = db_connect();

$turnosSQL = "SELECT 
    t.tur_descripcion,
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
FROM 
    turnos t
INNER JOIN 
    tipos_turnos tt ON tt.tip_cod = t.tur_tipo
INNER JOIN 
    personales pe on pe.per_cod = t.tur_cod_personal
INNER JOIN 
    parametros p ON p.par_cod = t.tur_tolerancia
WHERE 
    t.tur_cod_personal = $personales
    AND t.tur_fecha_desde <= (date_trunc('month', make_date($anho, $mes, 1)) + INTERVAL '1 month') - INTERVAL '1 day'
    AND (t.tur_fecha_hasta IS NULL OR t.tur_fecha_hasta >= make_date($anho, $mes, 1))";

$rsTurnos = db_query($turnosSQL, $conn);
$rowTurnos = db_fetch_array($rsTurnos);



$fecha_desde = date('d/m/Y', strtotime($rowTurnos['tur_fecha_desde']));
$fecha_hasta = date('d/m/Y', strtotime($rowTurnos['tur_fecha_hasta']));
$rowTurnos['tur_fecha_desde'] = "del " . $fecha_desde . " al " . $fecha_hasta;

//Cod tipo de turno
$cod_tipo_turno = $rowTurnos['tur_tipo'];

//Mostrar los datos en un panel bootstrap 3 
echo "<div class='panel panel-default'>";
echo "<div class='panel-heading'>Datos del Turno</div>";
echo "<div class='panel-body'>";
echo "<form class='form-horizontal'>";
echo "<div class='form-group'>";
echo "<label class='control-label col-sm-2' for='tur_descripcion'>Descripci&oacute;n:</label>";
echo "<div class='col-sm-10'>";
echo "<input type='text' class='form-control' id='tur_descripcion' value='" . $rowTurnos['tur_descripcion'] . " " . $rowTurnos['tur_fecha_desde'] . "'  readonly>";
echo "</div>";
echo "</div>";
echo "<div class='form-group'>";
echo "<label class='control-label col-sm-2' for='tur_entrada'>Entrada:</label>";
echo "<div class='col-sm-10 col-md-4'>";
echo "<input type='text' class='form-control' id='tur_entrada' value='" . $rowTurnos['tur_entrada'] . "' readonly>";
echo "</div>";
echo "<label class='control-label col-sm-2' for='tur_salida'>Salida:</label>";
echo "<div class='col-sm-10 col-md-4'>";
echo "<input type='text' class='form-control' id='tur_salida' value='" . $rowTurnos['tur_salida'] . "' readonly>";
echo "</div>";
echo "</div>";
echo "<div class='form-group'>";
echo "<label class='control-label col-sm-2' for='tur_horas_trabajo'>Horas Trabajo:</label>";
echo "<div class='col-sm-10 col-md-4'>";
echo "<input type='text' class='form-control' id='tur_horas_trabajo' value='" . $rowTurnos['tur_horas_trabajo'] . "' readonly>";
echo "</div>";
echo "<label class='control-label col-sm-2' for='tolerancia'>Tolerancia:</label>";
echo "<div class='col-sm-10 col-md-4'>";
echo "<input type='text' class='form-control' id='tolerancia' value='" . $rowTurnos['tolerancia'] . "' readonly>";
echo "</div>";
echo "</div>";
echo "<div class='form-group'>";
echo "<label class='control-label col-sm-2' for='tip_descripcion'>Tipo:</label>";
echo "<div class='col-sm-10'>";
echo "<input type='text' class='form-control' id='tip_descripcion' value='" . $rowTurnos['tip_descripcion'] . "' readonly>";
echo "</div>";
echo "</div>";

echo "</form>";
echo "</div>";
echo "</div>";



//Query usando el dbcommon a la funcion obtener_datos_funcionario
//$strSQL = "SELECT * FROM marcaciones_por_mes_horas($anho,$mes,$personales)";
$strSQL = "SELECT * FROM marcaciones_por_mes_horas5($anho,$mes,$personales)";
$rs = db_query($strSQL, $conn);

$semanas    = array(); // Definimos el array fuera del bucle para acumular los valores
$semanas_ra = array(); // Definimos el array fuera del bucle para acumular los valores de horas adicionales

while ($datos = db_fetch_array($rs)) {
    // Obtenemos el valor actual de 're_semanal_suma' 're_mensual_suma' y 'reg_fecha' 
    $valor_semanal  = $datos['re_semanal_suma'];
    // obtenemos valor para las horas adicionales
    $valor_semanal_ra  = $datos['ra_semanal_suma'];
    $valor_semanal_ra80   = $datos['ra_80_semanal'];
    $valor_semanal_ra100  = $datos['ra_100_semanal'];

    $fechamarcacion = $datos['reg_fecha'];

    // Obtenemos la semana de la fecha
    $semana         = date('W', strtotime($fechamarcacion));

    // Filtramos los valores que son mayores a '01:00:00' y no contabilizamos '00:00:00'
    if ($valor_semanal != '00:00:00' && $valor_semanal > '01:00:00') {
        // Almacenamos los valores por semana
        if (!isset($semanas[$semana])) {
            $semanas[$semana] = array();
        }
        $semanas[$semana][] = $valor_semanal;
        $valor_mensual = $datos['re_mensual_suma'];
    }

    //calcular horas adicionales 80
    if ($valor_semanal_ra80 != '00:00:00' && $valor_semanal_ra80 >= '00:00:00') {
        // Almacenamos los valores por semana
        if (!isset($semanas_ra[$semana])) {
            $semanas_ra80[$semana] = array();
        }
        $semanas_ra80[$semana][]  = $valor_semanal_ra80;
        $valor_mensual_ra80  = $datos['ra_80_mensual'];
        $valor_mensual_ra    = $datos['ra_mensual_suma'];
    }


    //calcular horas adicionales 100
    if ($valor_semanal_ra100 != '00:00:00' && $valor_semanal_ra100 >= '00:00:00') {
        // Almacenamos los valores por semana
        if (!isset($semanas_ra[$semana])) {
            $semanas_ra100[$semana] = array();
        }

        $semanas_ra100[$semana][] = $valor_semanal_ra100;
        $valor_mensual_ra100 = $datos['ra_100_mensual'];
        $valor_mensual_ra    = $datos['ra_mensual_suma'];
    }
}


// Datos de la tabla de resumen en un panel pequeño bootstrap 3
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
// recorrer $semanas[$semana][] = $valor_semanal; en un lado la seman y en otro los valores sin sumar

foreach ($semanas as $semana => $valores) {
    $de_a = getStartAndEndDate($semana, $anho);
    $de   = $de_a[0];
    $a    = $de_a[1];

    echo "<tr>";
    echo "<td> Semana del " . $de . " a " . $a . "</td>";
    echo "<td>" . $valores[0] . "</td>";
    echo "<td>" . $semanas_ra80[$semana][0] . "</td>";
    echo "<td>" . $semanas_ra100[$semana][0] . "</td>";
    echo "</tr>";
}


//si valor mensual es mayor a '32:00:00' hacer tope hasta 32:00:00
if ($valor_mensual > '32:00:00') {
    $valor_mensual = '32:00:00';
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


//Retornamos la tabla bootstrap 3 con los datos obtenidos con estos <th> "Dia","fechamarcacion","hora_entrada_programada","hora_salida_programada","entrada","salida","horas_trabajadas","re","re_semanal_suma","re_mensual_suma","observacion_entrada","horas_extras"

echo "<table id='grilla_marcaciones' class='table table-striped table-bordered table-hover' style='width:100%'>";
echo "<thead>";
echo "<tr>";
echo "<th>Dia</th>";
echo "<th>Fecha</th>";
echo "<th>Entrada</th>";
echo "<th>Salida</th>";
echo "<th>Horas Trabajadas</th>";
echo "<th>R.E.</th>";
//echo "<th>R.A.</th>";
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


//$strSQL = "SELECT * FROM marcaciones_por_mes_horas($anho,$mes,$personales)";
$strSQL = "SELECT * FROM marcaciones_por_mes_horas5($anho,$mes,$personales)";



$rs = db_query($strSQL, $conn);
while ($row = db_fetch_array($rs)) {


    //dia semana en formato dd/mm/yyyy     
    $reg_fecha = date('d/m/Y', strtotime($row['reg_fecha']));

    //observaciones , si hay mostrar si no , no mostrar nada , añadir tambien el feriado
    $observaciones = $row['feriado_descripcion'] . " " . $row['ocurrencia_tipo'] . " " . $row['ocurrencia_descripcion'] . " " . $row['tolerancia_especial'];

    //convertir reg_fecha y hoy al formato Y-m-d para comparaciones
    $reg_fecha_comparable = date('Y-m-d', strtotime($row['reg_fecha']));
    $hoy_comparable = date('Y-m-d');


    //si fecha mayor a hoy no mostrar 
    if ($reg_fecha_comparable < $hoy_comparable) {
        if ($row['reg_hora_entrada'] == '' && $row['reg_hora_salida'] == '' && $row['feriado_descripcion'] == '' && $row['ocurrencia_tipo'] == '' && $row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO') {
            $observaciones .= "(Ausencia)";
        } else {
            if ($row['reg_hora_entrada'] == '' && $row['feriado_descripcion'] == '' && $row['ocurrencia_tipo'] == '' && $row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO') {
                $observaciones .= "(Omisión de Marcación de Entrada)";
            }
            if ($row['reg_hora_salida'] == '' && $row['feriado_descripcion'] == '' && $row['ocurrencia_tipo'] == '' && $row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO') {
                $observaciones .= "(Omisión de Marcación de Salida)";
            }
        }
    }



    //Si es codigo 4 (director) y horas trabajadas es menor a 8 horas mostrar observacion
    if ($cod_tipo_turno == 4 && $row['reg_horas_trabajadas'] < '08:00:00'  && $row['reg_horas_trabajadas'] != ''  && $row['ocurrencia_tipo'] == '') {
        $observaciones .= ("(No cumplió 8 horas)");
    }

    echo "<tr>";
    echo "<td>" . $row['dia_semana'] . "</td>";
    echo "<td>" . $reg_fecha . "</td>";

    // Si hora de entrada es vacio mostrar en S/M en color de fondo info de bootstrap 3 y si es dia de semana  
    if ($row['reg_hora_entrada'] == '' && $row['feriado_descripcion'] == '' && $row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO') {
        echo "<td class='danger'>S/M</td>";
    } else {
        echo "<td>" . $row['reg_hora_entrada'] . "</td>";
    }
    // Si hora de salida es vacio mostrar en S/M en color de fondo info de bootstrap 3
    if ($row['reg_hora_salida'] == '' && $row['feriado_descripcion'] == '' && $row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO') {
        echo "<td class='danger'>S/M</td>";
    } else {
        echo "<td>" . $row['reg_hora_salida'] . "</td>";
    }

    echo "<td>" . $row['reg_horas_trabajadas'] . "</td>";
    //si es menos a 00:00 no mostrar 
    echo "<td>" . ($row['re'] > '00:00:00' ? $row['re'] : '') . "</td>";
    // echo "<td>".($row['ra'] > '00:00:00' ? $row['ra'] : '')."</td>";


    echo "<td>" . ($row['ra_80'] > '00:00:00' ? $row['ra_80'] : '') . "</td>";
    echo "<td>" . ($row['ra_100'] > '00:00:00' ? $row['ra_100'] : '') . "</td>";

    // si $row['reg_retraso'] es mayor a '00:00:00' mostrar en color de fondo danger de bootstrap 3
    if ($row['reg_retraso'] > '00:00:00') {
        echo "<td class='danger'>" . $row['reg_retraso'] . "</td>";
    } else {
        echo "<td></td>";
    }

    echo "<td>" . $row['horas_a_compensar'] . "</td>";
    echo "<td>" . $row['horas_compensadas'] . "</td>";
    echo "<td>" . $row['horas_restantes'] . "</td>";

    echo "<td>" . $observaciones . "</td>";

    echo "</tr>";
}
echo "</tbody>";
echo "</table>";

echo "<script>
        
           $(document).ready(function() {
            // Variables PHP a JavaScript
            var nombre = '" . $rowTurnos['per_nombre'] . " " . $rowTurnos['per_apellido'] . "';
            var ci = '" . $rowTurnos['per_ci'] . "';
            var entrada = '" . $rowTurnos['tur_entrada'] . "';
            var salida = '" . $rowTurnos['tur_salida'] . "';
            var horas_trabajo = '" . $rowTurnos['tur_horas_trabajo'] . "';
            var tipo = '" . $rowTurnos['tip_descripcion'] . "';
            var personales = '" . $personales . "';
            var mes = '" . $mes . "';
            var anho = '" . $anho . "';
            

                
            // Texto para título
            var titulo = 'Resumen Mensual de Marcaciones Funcionario: ' + nombre + ' CI: ' + ci + ' Código: ' + personales;
            // Texto para mensaje
            var mensaje =' Mes: ' + getMonthName(mes) + ' Año: ' + anho + '  Hora de Entrada: ' + entrada + ' Hora de Salida: ' + salida + ' Horas de Trabajo: ' + horas_trabajo + ' Tipo de Turno: ' + tipo;

       var table =  $('#grilla_marcaciones').DataTable({
              
                //responsive: true,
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
                            // Construir la URL con los parámetros
                            var url = 'marcaciones_list_pdf.php?cod_persona=' + personales + '&mes=' + mes + '&anio=' + anho;
                            // Abrir la nueva página
                            window.open(url, '_blank');
                        }
                    }
                ],
                order: [[1, 'asc']],
                fixedHeader: {
                        header: true
                        
                    },
                language: {
                    url: 'plugins/datatables/Spanish.json'
                }
            });

            // Función para obtener el nombre del mes
            function getMonthName(month) {
                var monthNames = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                return monthNames[month - 1];
            }
        });

       
        </script>";
db_close($conn);


//Dias de la semana 
function getStartAndEndDate($week, $year)
{
    $dto = new DateTime();
    $dto->setISODate($year, $week);
    $startDate = $dto->format('d/m/Y');
    $dto->modify('+4 days');
    $endDate = $dto->format('d/m/Y');
    return array($startDate, $endDate);
}

//Funcion de meses 
function getMonthName($month)
{
    $meses = array(
        1 => 'Enero',
        2 => 'Febrero',
        3 => 'Marzo',
        4 => 'Abril',
        5 => 'Mayo',
        6 => 'Junio',
        7 => 'Julio',
        8 => 'Agosto',
        9 => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre'
    );
    return $meses[$month];
}




die();
