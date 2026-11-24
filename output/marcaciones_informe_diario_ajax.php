<?php 
    @ini_set("display_errors","1");
    @ini_set("display_startup_errors","1");

    require_once("include/dbcommon.php");
    add_nocache_headers();

   

    //Recibimos los parametros enviados por POST
    $personales = $_POST['personales'];
    $fecha      = $_POST['fecha'];
    //$mes 
    $mes = date('m', strtotime($fecha));
    //$anho
    $anho = date('Y', strtotime($fecha));

    //datos del turno del funcionario dentro de un form bootstrap 3 responsivo con los datos obtenidos de la funcion obtener_datos_turno_funcionario
    $conn = db_connect();
    
    $turnosSQL = "SELECT 
    t.tur_descripcion,
    t.tur_entrada,
    t.tur_salida,
    t.tur_tipo,
    t.tur_horas_trabajo,
    tt.tip_descripcion,
    tur_fecha_desde ,
    tur_fecha_hasta,
    p.par_valor_time as tolerancia
    FROM 
        turnos t
    INNER JOIN 
        tipos_turnos tt ON tt.tip_cod = t.tur_tipo
    INNER JOIN 
        parametros p ON p.par_cod = t.tur_tolerancia
    WHERE 
        t.tur_cod_personal = $personales
        AND t.tur_fecha_desde <= make_date($anho, $mes, 1)
        AND (t.tur_fecha_hasta IS NULL OR t.tur_fecha_hasta >= make_date($anho, $mes, 1))";
    
    $rsTurnos = db_query($turnosSQL, $conn);
    $rowTurnos = db_fetch_array($rsTurnos);

    $fecha_desde = date('d/m/Y', strtotime($rowTurnos['tur_fecha_desde']));
    $fecha_hasta = date('d/m/Y', strtotime($rowTurnos['tur_fecha_hasta']));
    $rowTurnos['tur_fecha_desde'] = "del ". $fecha_desde." al ".$fecha_hasta;    

    //Mostrar los datos en un panel bootstrap 3 
        
    
    echo "<div class='panel panel-default'>";
    echo "<div class='panel-heading'>Datos del Turno</div>";
    echo "<div class='panel-body'>";
    echo "<form class='form-horizontal'>";
    echo "<div class='form-group'>";
    echo "<label class='control-label col-sm-2' for='tur_descripcion'>Descripci&oacute;n:</label>";
    echo "<div class='col-sm-10'>";
    echo "<input type='text' class='form-control' id='tur_descripcion' value='".$rowTurnos['tur_descripcion']." ".$rowTurnos['tur_fecha_desde']."'  readonly>";
    echo "</div>";
    echo "</div>";
    echo "<div class='form-group'>";
    echo "<label class='control-label col-sm-2' for='tur_entrada'>Entrada:</label>";
    echo "<div class='col-sm-10 col-md-4'>";
    echo "<input type='text' class='form-control' id='tur_entrada' value='".$rowTurnos['tur_entrada']."' readonly>";
    echo "</div>";
    echo "<label class='control-label col-sm-2' for='tur_salida'>Salida:</label>";
    echo "<div class='col-sm-10 col-md-4'>";
    echo "<input type='text' class='form-control' id='tur_salida' value='".$rowTurnos['tur_salida']."' readonly>";
    echo "</div>";        
    echo "</div>";
    echo "<div class='form-group'>";
    echo "<label class='control-label col-sm-2' for='tur_horas_trabajo'>Horas Trabajo:</label>";
    echo "<div class='col-sm-10 col-md-4'>";
    echo "<input type='text' class='form-control' id='tur_horas_trabajo' value='".$rowTurnos['tur_horas_trabajo']."' readonly>";
    echo "</div>";
    echo "<label class='control-label col-sm-2' for='tolerancia'>Tolerancia:</label>";
    echo "<div class='col-sm-10 col-md-4'>";
    echo "<input type='text' class='form-control' id='tolerancia' value='".$rowTurnos['tolerancia']."' readonly>";
    echo "</div>";
    echo "</div>";
    echo "<div class='form-group'>";
    echo "<label class='control-label col-sm-2' for='tip_descripcion'>Tipo:</label>";
    echo "<div class='col-sm-10'>";
    echo "<input type='text' class='form-control' id='tip_descripcion' value='".$rowTurnos['tip_descripcion']."' readonly>";
    echo "</div>";
    echo "</div>";
    
    echo "</form>";
    echo "</div>";
    echo "</div>";
    
    
    //Retornamos la tabla bootstrap 3 con los datos obtenidos con estos <th> "Dia","fechamarcacion","hora_entrada_programada","hora_salida_programada","entrada","salida","horas_trabajadas","re","re_semanal_suma","re_mensual_suma","observacion_entrada","horas_extras"
    echo "<table id='grilla_marcaciones' class='table table-striped table-bordered table-hover'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>Dia</th>";
    echo "<th>Fecha</th>";
    echo "<th>Entrada</th>";
    echo "<th>Salida</th>";
    echo "<th>Horas Trabajadas</th>";
    echo "<th>Horas Extras</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    
    $strSQL = "SELECT * FROM vista_func_asistencia WHERE reg_cod_personal = $personales AND reg_fecha = '$fecha' ORDER BY reg_fecha ASC";
    
    $rs = db_query($strSQL, $conn);
    while ($row = db_fetch_array($rs)) {
        //dia semana en formato dd/mm/yyyy     
        $row['reg_fecha'] = date('d/m/Y', strtotime($row['reg_fecha']));

        echo "<tr>";
        echo "<td>".$row['dia_semana']."</td>";
        echo "<td>".$row['reg_fecha']."</td>";
        echo "<td>".$row['entrada']."</td>";
        echo "<td>".$row['salida']."</td>";
        echo "<td>".$row['horas_trabajadas']."</td>";
        echo "<td>00:00:00</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    echo "<script>
        
            $('#grilla_marcaciones').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                pageLength: 31,
                buttons: [
                    'copy', 'csv', 'excel', 
                    {
                        extend: 'pdfHtml5',
                        orientation: 'landscape', // Formato horizontal
                        pageSize: 'A4', // Tamaño de página A4
                        title: 'Reporte de Marcaciones',
                        text: 'PDF',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    'print'
                ], 
                order: [[1, 'asc']],
                language: {
                    url:'plugins/datatables/Spanish.json'
                }
            });
        
        </script>";
    db_close($conn);
    die();

    
        
    
    


?>