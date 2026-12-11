<?php
@ini_set("display_errors", "1");
@ini_set("display_startup_errors", "1");
//max execution time
@ini_set('max_execution_time', 0);


require_once("include/dbcommon.php");
add_nocache_headers();

//Recibimos los parametros enviados por POST

$mes        = $_POST['mes'];
$anho       = $_POST['anho'];


//datos del turno del funcionario dentro de un form bootstrap 3 responsivo con los datos obtenidos de la funcion obtener_datos_turno_funcionario
$conn = db_connect();

//Mostar el total para ese mes en un panel bootstrap 3 responsivo
$total = "SELECT 
    SUM(re_mensual_suma) AS total_re_mensual_suma,
    SUM(ra_80_mensual) AS total_ra_80_mensual,
    SUM(ra_100_mensual) AS total_ra_100_mensual
FROM  horas_extras_mensuales($anho,$mes)";
$rs = db_query($total, $conn);
$row = db_fetch_array($rs);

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

echo "<div class='row'>";
echo "<div class='col-md-6'>";
echo "<div class='panel panel-default'>";
echo "<div class='panel-heading'>Total de Horas RE - RA</div>";
echo "<div class='panel-body'>";
echo "<table class='table table-bordered table-hover'>";
echo "<thead>";
echo "<tr>";
echo "<th>Total R.E.</th>";        
echo "<th>Total R.A. 80%</th>";
echo "<th>Total R.A. 100%</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";
echo "<tr>";
echo "<td>" . $row['total_re_mensual_suma'] . "</td>";
echo "<td>" . $row['total_ra_80_mensual'] . "</td>";
echo "<td>" . $row['total_ra_100_mensual'] . "</td>";
echo "</tr>";
echo "</tbody>";
echo "</table>";
echo "</div>";
echo "</div>";
echo "</div>";

echo "<div class='col-md-6'>";
echo "<div class='panel panel-default'>";
echo "<div class='panel-heading'>Horas Seleccionadas</div>";
echo "<div class='panel-body'>";
echo "<table class='table table-bordered table-hover'>";
echo "<thead>";
echo "<tr>";
echo "<th>RE</th>";
echo "<th>RA 80%</th>";
echo "<th>RA 100%</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";
echo "<tr>";  // Faltaba agregar el <tr> para las filas
echo "<td id='selected-hours'>00:00:00</td>";
echo "<td id='selected-ra80'>00:00:00</td>";
echo "<td id='selected-ra100'>00:00:00</td>";
echo "</tr>";
echo "</tbody>";
echo "</table>";
echo "</div>";
echo "</div>";
echo "</div>";
echo "</div>";



//Retornamos la tabla bootstrap 3 con los datos obtenidos con estos <th> "Dia","fechamarcacion","hora_entrada_programada","hora_salida_programada","entrada","salida","horas_trabajadas","re","re_semanal_suma","re_mensual_suma","observacion_entrada","horas_extras"
echo "<table id='grilla_horas' class='table table-striped table-bordered' style='width:100%' >";
echo "<thead>";
echo "<tr>";
echo "<th>Código</th>";
echo "<th>Cédula</th>";
echo "<th>Nombre</th>";
echo "<th>Apellido</th>";
echo "<th>Total Horas R.E.</th>";
echo "<th>Total Horas R.A. 80%</th>";
echo "<th>Total Horas R.A. 100%</th>";
echo "<th>Ver Marcación</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";


$strSQL = "SELECT * FROM horas_extras_mensuales($anho,$mes)
ORDER BY re_mensual_suma,ra_80_mensual,ra_100_mensual asc";



$rs = db_query($strSQL, $conn);


while ($row = db_fetch_array($rs)) {



    echo "<tr>";
    echo "<td>" . $row['reg_cod_personal'] . "</td>";
    echo "<td>" . $row['per_ci'] . "</td>";
    echo "<td>" . $row['per_nombre'] . "</td>";
    echo "<td>" . $row['per_apellido'] . "</td>";
    echo "<td>" . $row['re_mensual_suma'] .  "</td>";
    echo "<td>" . $row['ra_80_mensual'] .  "</td>";
    echo "<td>" . $row['ra_100_mensual'] .  "</td>";
    echo "<td style='text-align : center;'><a><span class='glyphicon glyphicon-time' alt='ver Marcaciones' data-toggle='modal' data-target='#modal_marcaciones'></span> </a></td>";
    
    echo "</tr>";
    ;
}
echo "</tbody>";
echo "</table>";

//modal para llamar a las marcaciones del funcionario
echo "<div class='modal fade' id='modal_marcaciones' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>";
echo "<div class='modal-dialog modal-lg'>";
echo "<div class='modal-content'>";
echo "<div class='modal-header'>";
echo "<button type='button' class='close' data-dismiss='modal' aria-hidden='true'>&times;</button>";
echo "<h4 class='modal-title' id='myModalLabel'>Marcaciones <span id='nomape'></span></h4>";
echo "</div>";
echo "<div class='modal-body'>";
echo "<div id='marcaciones_funcionario'></div>";
echo "</div>";
echo "<div class='modal-footer'>";
echo "<button type='button' class='btn btn-default' data-dismiss='modal'>Cerrar</button>";
echo "</div>";



echo "<script>
        
        $(document).ready(function()    
        {
            
            var mes = '".$mes."';
            var anho = '".$anho."';
            var titulo = 'Resumen de Horas Extras del mes de ' + getMonthName(mes) + ' de ' + anho;
            

            
            //funcion para cargar el modal con las marcaciones de ese funionario en mes y año
            $('#modal_marcaciones').on('show.bs.modal', function (event) {
                //caputar el cod_persona del funcionario seleccionado
                var button = $(event.relatedTarget);
                var personales = button.closest('tr').find('td:first').text();
                var nombre = button.closest('tr').find('td:eq(2)').text();
                var apellido = button.closest('tr').find('td:eq(3)').text();

                

                $.ajax({
                    type: 'POST',
                    url: 'marcaciones_list_ajax.php', 
                    data: {     personales: personales, 
                                mes: mes, 
                                anho: anho
                                
                        },
                    success: function(data) {
                        $('#nomape').html(nombre + ' ' + apellido);
                        $('#marcaciones_funcionario').html(data);
                    }
                });
               
            });        

            
            var table =   $('#grilla_horas').DataTable({               
                pageLength: 500,
                layout: {
                    topStart: {
                         buttons: [
                            'copy', 'csv',
                            {
                                extend: 'excelHtml5',
                                text: 'Excel',
                                title: titulo,
                                
                                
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
                                        var url = 'marcaciones_resumen_general_pdf.php?cod_persona=' + selectedCodes.join(',') + '&mes=' + mes + '&anio=' + anho + '&general=1';
                                        window.open(url, '_blank');
                                    }
                                }
                            }
                        ],
                    },
                    topEnd: {
                        search: {
                            placeholder: 'Código, CI, nombre o apellido'
                        }
                    },
                    bottomEnd: {
                        paging: {
                            numbers: 3
                        }
                    }
                },
                             
                select: true,
                order: [[0, 'asc']],
                language: {
                    url: 'plugins/datatables/Spanish.json'
                }/*,
                footerCallback: function(row, data, start, end, display) {
                        var api = this.api();

                        // Función para sumar tiempos en formato HH:MM:SS
                        function sumTimes(times) {
                            var totalSeconds = 0;
                            times.forEach(function(time) {
                                if (typeof time === 'string') {
                                    var parts = time.split(':');
                                    totalSeconds += (+parts[0]) * 3600 + (+parts[1]) * 60 + (+parts[2]);
                                }
                            });
                            var hours = Math.floor(totalSeconds / 3600);
                            var minutes = Math.floor((totalSeconds % 3600) / 60);
                            var seconds = totalSeconds % 60;
                            return hours.toString().padStart(2, '0') + ':' + minutes.toString().padStart(2, '0') + ':' + seconds.toString().padStart(2, '0');
                        }

                        // Total sobre todas las páginas
                        var total = sumTimes(api.column(4).data().toArray());

                        // Total sobre la página actual
                        var pageTotal = sumTimes(api.column(4, { page: 'current' }).data().toArray());

                        // Actualizar el footer
                        $(api.column(4).footer()).html(
                            pageTotal + ' (' + total + ' total)'
                        );
                    }*/
            });
            
            function updateSelectedHours() {
                var selectedTimes = table.rows({ selected: true }).data().pluck(4).toArray();
                var selectedTimesRA80 = table.rows({ selected: true }).data().pluck(5).toArray();
                var selectedTimesRA100 = table.rows({ selected: true }).data().pluck(6).toArray();

                var sum = sumTimes(selectedTimes);
                var sumRA80 = sumTimes(selectedTimesRA80);
                var sumRA100 = sumTimes(selectedTimesRA100);

                $('#selected-hours').text(sum).addClass('pulse');
                $('#selected-ra80').text(sumRA80).addClass('pulse');
                $('#selected-ra100').text(sumRA100).addClass('pulse');

                setTimeout(function() {
                    $('#selected-hours').removeClass('pulse');
                    $('#selected-ra80').removeClass('pulse');
                    $('#selected-ra100').removeClass('pulse');
                    
                }, 500);
            }

            table.on('select', function(e, dt, type, indexes) {
                updateSelectedHours();
            });

            table.on('deselect', function(e, dt, type, indexes) {
                updateSelectedHours();
            });

                function sumTimes(times) {
                    var totalSeconds = 0;
                    times.forEach(function(time) {
                        if (typeof time === 'string') {
                            var parts = time.split(':');
                            totalSeconds += (+parts[0]) * 3600 + (+parts[1]) * 60 + (+parts[2]);
                        }
                    });
                    var hours = Math.floor(totalSeconds / 3600);
                    var minutes = Math.floor((totalSeconds % 3600) / 60);
                    var seconds = totalSeconds % 60;
                    return hours.toString().padStart(2, '0') + ':' + minutes.toString().padStart(2, '0') + ':' + seconds.toString().padStart(2, '0');
                }
          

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
 //para pasar a prod:
    //cp marcaciones_resumen_general_list_ajax.php /var/www/html/v2/marcaciones_resumen_general_pdf.php

?>