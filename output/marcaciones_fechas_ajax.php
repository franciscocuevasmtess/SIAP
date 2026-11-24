<?php 
    @ini_set("display_errors","1");
    @ini_set("display_startup_errors","1");

    require_once("include/dbcommon.php");
    add_nocache_headers();

    //Recibimos los parametros enviados por POST
    $personales        = $_POST['personales'];
    $fecha_inicio      = $_POST['fecha_inicio'];
    $fecha_fin         = $_POST['fecha_fin'];

    //Mostar solo el ultimo horario
    $fecha = $fecha_fin;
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
   echo "<th>R.E.</th>";
   //echo "<th>Horas Extras</th>";
   echo "<th>Observación</th>";
   
   echo "</tr>";
   echo "</thead>";
   echo "<tbody>";
    
    $strSQL = "SELECT * FROM marcaciones_entre_fechas($personales,'$fecha_inicio','$fecha_fin' )";
  
    $rs = db_query($strSQL, $conn);
    while ($row = db_fetch_array($rs)) {
       
               
        //dia semana en formato dd/mm/yyyy     
        $reg_fecha = date('d/m/Y', strtotime($row['reg_fecha']));

        //observaciones , si hay mostrar si no , no mostrar nada , añadir tambien el feriado
        $observaciones = $row['feriado_descripcion']." ".$row['ocurrencia_tipo']." ".$row['ocurrencia_descripcion']." ".$row['tolerancia_especial'];
        
        //Convertir reg_fecha y hoy al formato Y-m-d para comparaciones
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
        if($cod_tipo_turno == 4 && $row['reg_horas_trabajadas'] < '08:00:00'  && $row['reg_horas_trabajadas'] != '' ){
            $observaciones .= ("(No cumplió 8 horas)");
        }
         
        echo "<tr>";
        echo "<td>".$row['dia_semana']."</td>";
        echo "<td>".$reg_fecha."</td>";
        
        // Si hora de entrada es vacio mostrar en S/M en color de fondo info de bootstrap 3 y si es dia de semana  
        if($row['reg_hora_entrada'] == '' && $row['feriado_descripcion'] == '' && $row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO' ){
            echo "<td class='danger'>S/M</td>";
        }else{
            echo "<td>".$row['reg_hora_entrada']."</td>";
        }
        // Si hora de salida es vacio mostrar en S/M en color de fondo info de bootstrap 3
        if($row['reg_hora_salida'] == '' && $row['feriado_descripcion'] == '' && $row['dia_semana'] != 'SÁBADO' && $row['dia_semana'] != 'DOMINGO' ){
            echo "<td class='danger'>S/M</td>";
        }else{
            echo "<td>".$row['reg_hora_salida']."</td>";
        }

        echo "<td>".$row['reg_horas_trabajadas']."</td>";
        //si es menos a 00:00 no mostrar 
        if($row['re'] > '00:00:00'){
            echo "<td>".$row['re']."</td>";
        }else{
            echo "<td></td>"; 
        }
       // echo "<td>".$row['reg_horas_extras']."</td>";
        echo "<td>".$observaciones."</td>";
        
        echo "</tr>";
        //echo "<pre>";
        //print_r($row);
    }
    echo "</tbody>";
    echo "</table>";
    echo "<script>
         $.fn.dataTable.moment('DD/MM/YYYY'); 
        
            $('#grilla_marcaciones').DataTable({

                
                responsive: true,
                dom: 'Bfrtip',
                pageLength: 90,
                buttons: [
                    'copy', 'csv', 'excel', 
                    'print', 
                    {
                        text: 'Resumen Entre Fechas PDF',
                        action: function (e, dt, node, config) {
                            // Obtener los valores de los parámetros (estos valores deben ser definidos en tu lógica)
                            var fecha_fin = '".$fecha_fin."';
                            var fecha_inicio = '".$fecha_inicio."';
                            cod_persona = '".$personales."';

                            // Construir la URL con los parámetros
                            var url = 'marcaciones_fechas_pdf.php?cod_persona=' + cod_persona + '&fecha_inicio=' + fecha_inicio + '&fecha_fin=' + fecha_fin;

                            // Abrir la nueva página
                            window.open(url, '_blank');
                        }
                    }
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