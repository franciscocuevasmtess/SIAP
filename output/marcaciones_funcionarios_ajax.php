<?php

@ini_set("display_errors","1");
@ini_set("display_startup_errors","1");

require_once("include/dbcommon.php");
add_nocache_headers();

// Recibimos los parametros enviados por POST
$personales = $_POST['personales'];
$mes        = $_POST['mes'];
$anho       = $_POST['anho'];

// datos del turno del funcionario dentro de un form bootstrap 3 responsivo con los datos obtenidos de la funcion obtener_datos_turno_funcionario
$conn = db_connect();

// Retornamos la tabla bootstrap 3 con los datos obtenidos con estos <th> "Dia","fechamarcacion","hora_entrada_programada","hora_salida_programada","entrada","salida","horas_trabajadas","re","re_semanal_suma","re_mensual_suma","observacion_entrada","horas_extras"
echo "<table id='grilla_marcaciones' class='table table-striped table-bordered table-hover' style='width:100%'>";
echo "<thead>";
echo "<tr>";
echo "<th>Dia</th>";
echo "<th>Fecha</th>";
echo "<th>Entrada</th>";
echo "<th>Salida</th>";
echo "<th>Retraso</th>";
echo "<th>A compensar</th>";
echo "<th>Compensadas</th>";
echo "<th>Restantes</th>";
echo "<th>Observación</th>";
echo "</tr>";
echo "</thead>";

echo "<tbody>";

//$strSQL = "SELECT * FROM obtener_datos_funcionario($anho,$mes,$personales)";
$strSQL = "SELECT * FROM marcaciones_por_mes_horas($anho, $mes, $personales)";
$rs = db_query($strSQL, $conn);
while ($row = db_fetch_array($rs)) {
    // dia semana en formato dd/mm/yyyy     
    $reg_fecha = date('d/m/Y', strtotime($row['reg_fecha']));

    // observaciones , si hay mostrar si no , no mostrar nada , añadir tambien el feriado
    $observaciones = $row['feriado_descripcion']." ".$row['ocurrencia_tipo']." ".$row['ocurrencia_descripcion']." ".$row['tolerancia_especial'];
        
    // convertir reg_fecha y hoy al formato Y-m-d para comparaciones
    $reg_fecha_comparable = date('Y-m-d', strtotime($row['reg_fecha']));
    $hoy_comparable = date('Y-m-d');
    
    // si fecha mayor a hoy no mostrar 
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
    
    // Si es codigo 4 (director) y horas trabajadas es menor a 8 horas mostrar observacion
    if ($cod_tipo_turno == 4 && $row['reg_horas_trabajadas'] < '08:00:00'  && $row['reg_horas_trabajadas'] != '') {
        $observaciones .= ("(No cumplió 8 horas)");
    }
    
    echo "<tr>";
    echo "<td>".$row['dia_semana']."</td>";
    echo "<td>".$reg_fecha."</td>";
    
    // Si hora de entrada es vacio mostrar en S/M en color de fondo info de bootstrap 3 y si es dia de semana  
    if ($row['reg_hora_entrada'] == '' && $row['feriado_descripcion'] == '' && $row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO') {
        echo "<td class='danger'>S/M</td>";
    } else {
        echo "<td>".$row['reg_hora_entrada']."</td>";
    }
    // Si hora de salida es vacio mostrar en S/M en color de fondo info de bootstrap 3
    if ($row['reg_hora_salida'] == '' && $row['feriado_descripcion'] == '' && $row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO') {
        echo "<td class='danger'>S/M</td>";
    } else {
        echo "<td>".$row['reg_hora_salida']."</td>";
    }

    // si $row['reg_retraso'] es mayor a '00:00:00' mostrar en color de fondo danger de bootstrap 3
    if($row['reg_retraso'] > '00:00:00'){
        echo "<td class='danger'>".$row['reg_retraso']."</td>";
    } else {
        echo "<td></td>";
    }
    
    echo "<td>".$row['horas_a_compensar']."</td>";
    echo "<td>".$row['horas_compensadas']."</td>";
    echo "<td>".$row['horas_restantes']."</td>";
    echo "<td>".$observaciones."</td>";
    echo "</tr>";
}
echo "</tbody>";
echo "</table>";

echo "<script>
    $(document).ready(function() {
        // Variables PHP a JavaScript
        var nombre = '".$rowTurnos['per_nombre']." ".$rowTurnos['per_apellido']."';
        var ci = '".$rowTurnos['per_ci']."';
        var entrada = '".$rowTurnos['tur_entrada']."';
        var salida = '".$rowTurnos['tur_salida']."';
        var horas_trabajo = '".$rowTurnos['tur_horas_trabajo']."';
        var tipo = '".$rowTurnos['tip_descripcion']."';
        var personales = '".$personales."';
        var mes = '".$mes."';
        var anho = '".$anho."';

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
                'print'/*,
                {
                    text: 'Resumen Mensual PDF',
                    action: function (e, dt, node, config) {
                        // Construir la URL con los parámetros
                        var url = 'marcaciones_funcionarios_list_pdf.php?cod_persona=' + personales + '&mes=' + mes + '&anio=' + anho;
                        // Abrir la nueva página
                        window.open(url, '_blank');
                    }
                }*/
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

// Dias de la semana 
function getStartAndEndDate($week, $year) {
    $dto = new DateTime();
    $dto->setISODate($year, $week);
    $startDate = $dto->format('d/m/Y');
    $dto->modify('+4 days');
    $endDate = $dto->format('d/m/Y');
    return array($startDate, $endDate);
}

// Funcion de meses 
function getMonthName($month) {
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

?>