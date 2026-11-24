<?php 

require('fpdf/fpdf.php'); 
require_once("include/dbcommon.php");



global $conn;

//Get de año mes y codigo personal
$mes = $_GET['mes'];
$anio = $_GET['anio'];
$cod_persona = $_GET['cod_persona'];
   

class PDF extends FPDF
{
    function Header()
    {
            if ($this->PageNo() === 1) {
                GLOBAL  $usuario, $cod_tipo_turno,$rsTurnos,$rowTurnos,$mes,$anio,$cod_persona,$conn,$cantidadregistros,$rs,$mes_nombre,$consulta_horario;

                $usuario = utf8_decode($_SESSION['UserID']); 
                
                $fecha = date('d/m/y H:i:s');
                $fechaimp = utf8_decode("Fecha: ").$fecha.".-";
                
                $this->Image('images/logo_mtess.png',40,0,140); 
                
                $this->Ln(8);
                $this->SetFont('Helvetica','B',18); 
                $this->Cell(0,10,"MTESS",0,1,'C');
			    $this->SetFont('Helvetica','B',12);
                $this->Ln(1);
                $this->SetFont('Helvetica','B',6);
                $this->Cell(35,4,"Usuario: ".$usuario,0,0,'L'); 
			    $this->SetFont('Arial','B',12);
                $this->Cell(120,4,utf8_decode("DIRECCION GENERAL DE TALENTOS HUMANOS"),0,0,'C');
			    $this->SetFont('Helvetica','B',6);
                $this->Cell(0,4,$fechaimp,0,1,'R');
                $this->Ln(2);
                $this->SetFont('Arial','B',12);
                $this->Cell(0,4,utf8_decode("REGISTRO DE ASISTENCIA"),0,1,'C');
                
			    $this->Ln(2);
                $this->SetFont('Arial','B',10);
                //MES Y AÑO Año 2024 Mes Mayo EJEMPLO
                $mes_nombre = getMonthName((int)$mes);
                               
                $this->Cell(0,4,utf8_decode("Año ").$anio." ".utf8_decode("Mes ").$mes_nombre,0,1,'C');
                                
                
			    $this->SetFillColor(153, 153, 153);   
                $this->SetTextColor(0);
                $this->SetFont('Arial','B',6.2);
                
                $consulta_horario = "SELECT 
                t.tur_descripcion,
                t.tur_entrada,
                pe.per_ci,
                pe.per_nombre,
                pe.per_apellido,
                c.car_descri,                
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
                    personales pe ON pe.per_cod = t.tur_cod_personal
                LEFT JOIN 
                    cargos c ON c.car_cod = pe.cargos_car_cod                        
                LEFT JOIN 
                    parametros p ON p.par_cod = t.tur_tolerancia
                WHERE 
                    t.tur_cod_personal = $cod_persona
                    AND t.tur_fecha_desde <= (make_date(EXTRACT(YEAR FROM CURRENT_DATE)::INT, 12, 1) + INTERVAL '1 month') - INTERVAL '1 day' 
                AND (t.tur_fecha_hasta IS NULL OR t.tur_fecha_hasta >= make_date($anio, $mes, 1))
     		AND t.tur_estado = '1' 
		ORDER BY tur_codigo DESC"; 
                
                
                $rsTurnos = db_query($consulta_horario, $conn);
                $rowTurnos = db_fetch_array($rsTurnos);

                //Cod tipo de turno
                $cod_tipo_turno = $rowTurnos['tur_tipo'];

                $this->SetFont('Arial','B',7);
                $this->Cell(30,6,utf8_decode('HORARIO'),1,0,'C',true);
                $this->Cell(30,6,utf8_decode('LABORAL'),1,0,'C',true);
                $this->Cell(40,6,utf8_decode('CEDULA N°'),1,0,'C',true);
                //cedula con fromato numero separado por puntos
                $cedula = number_format($rowTurnos['per_ci'], 0, ',', '.');
                $this->Cell(0,6,$cedula,1,1,'C',true);  
                $this->SetFont('Arial','B',7);
                $this->Cell(30,6,utf8_decode('Entrada'),1,0,'C');
                //emtrada
                $this->Cell(30,6,$rowTurnos['tur_entrada'],1,0,'C');
                $this->Cell(40,6,utf8_decode('NOMBRES Y APELLIDOS'),1,0,'C');
                $this->Cell(0,6,utf8_decode($rowTurnos['per_nombre'])." ".utf8_decode($rowTurnos['per_apellido']),1,1,'C');
                $this->Cell(30,6,utf8_decode('Salida'),1,0,'C');
                //salida
                $this->Cell(30,6,$rowTurnos['tur_salida'],1,0,'C');
                $this->Cell(40,6,utf8_decode('CARGO'),1,0,'C');
                $this->Cell(0,6,utf8_decode($rowTurnos['car_descri']),1,1,'C');
                $this->Cell(30,6,utf8_decode('Horas por Día'),1,0,'C');
                //horas trabajo
                $this->Cell(30,6,$rowTurnos['tur_horas_trabajo'],1,0,'C');
                $this->Cell(40,6,utf8_decode('SUELDO PRESUPUESTADO'),1,0,'C');
                $this->Cell(0,6,utf8_decode('----'),1,1,'C');

                $this->Cell(30,6,utf8_decode('Descripción'),1,0,'C');   
                $this->SetFont('Arial','',5);
                $this->Cell(30,6,utf8_decode($rowTurnos['tip_descripcion']),1,0,'C');

                $this->SetFont('Arial','B',7);
               // $this->Cell(60,6,utf8_decode(''),0,0,'C');
                $this->Cell(40,6,utf8_decode('ID FUNCIONARIO '),1,0,'C');
                $this->Cell(0,6,$cod_persona,1,1,'C');

    
                
         $this->Ln(2);

			    
        }
			
    }
	function LoadData($consulta)
    { 
        GLOBAL  $usuario,$tipos_ocurrencias,$cod_tipo_turno,$mes,$anio,$cod_persona,$conn,$cantidadregistros,$rs,$mes_nombre;
        //Marcaciones  
        $strSQL = "WITH resultado_funcion AS (SELECT * FROM marcaciones_por_mes_horas($anio,$mes,$cod_persona))
        SELECT *
        FROM resultado_funcion
            WHERE 
        NOT (EXTRACT(ISODOW FROM reg_fecha) IN (6, 7) AND (reg_hora_entrada IS NULL AND reg_hora_salida IS NULL));";
        
        $rs = db_query($strSQL, $conn);

        //cabecera de la tabla en color de fondo gris
        $this->SetFillColor(153, 153, 153);   
        $this->SetTextColor(0);
        $this->SetFont('Arial','B',5);
        $this->Cell(15,7,utf8_decode('Día'),1,0,'C',true);
        $this->Cell(15,7,utf8_decode('Fecha'),1,0,'C',true);
        $this->Cell(15,7,utf8_decode('Entrada'),1,0,'C',true);
        $this->Cell(15,7,utf8_decode('Salida'),1,0,'C',true);
        $this->Cell(15,7,utf8_decode('Trabajadas'),1,0,'C',true);
        $this->Cell(15,7,utf8_decode('Horas Extras'),1,0,'C',true);
        $this->Cell(12,7,utf8_decode('R.E.'),1,0,'C',true);
        $this->Cell(12,7,utf8_decode('R.A.80%'),1,0,'C',true);
        $this->Cell(12,7,utf8_decode('R.A.100%'),1,0,'C',true);
        $this->Cell(12,7,utf8_decode('Compensado'),1,0,'C',true);
        $this->Cell(12,7,utf8_decode('Restante'),1,0,'C',true);
        $this->Cell(0,7,utf8_decode('Observación'),1,1,'C',true);
        $this->SetFont('Arial','',6);
        
        $sumahorastrabajadas = '00:00:00';
        $sumahorasextras = '00:00:00';
        $semanas = array();
        $tipos_ocurrencias = array();
        while ($datos = db_fetch_array($rs)) {
            
            //capturas $datos[tip_codigo] si es destinto de null o vacio metemos en un array
            if ($datos['tip_codigo'] != '' && $datos['tip_codigo'] != null) {
                if (!in_array($datos['tip_codigo'], $tipos_ocurrencias)) {
                    $tipos_ocurrencias[] = $datos['tip_codigo'];
                }
            }
            
            
            //no mostrar re si es 00:00:00 ra
            $datos['ra']     = ($datos['ra'] == '00:00:00') ? '' : $datos['ra'];
            $datos['ra_80']  = ($datos['ra_80'] <= '00:00:00') ? '' : $datos['ra_80'];
            $datos['ra_100'] = ($datos['ra_100'] == '00:00:00') ? '' : $datos['ra_100'];
            $datos['re']     = ($datos['re'] == '00:00:00') ? '' : $datos['re'];

            $datos['reg_horas_extras'] = ($datos['reg_horas_extras'] < '00:00:00') ? '' : $datos['reg_horas_extras'];
            
            $observaciones ='';
            //Si dia sabado o domingo no se muestra
            if($datos['dia_semana'] == 'SÁBADO' || $datos['dia_semana'] == 'DOMINGO'){
                if ($datos['reg_hora_entrada'] != '') {
                    $datos['reg_hora_entrada'] = $datos['reg_hora_entrada'];
                } else {
                    $datos['reg_hora_entrada'] = '----';
                }

                if ($datos['reg_hora_salida'] != '') {
                    $datos['reg_hora_salida'] = $datos['reg_hora_salida'];
                } else {
                    $datos['reg_hora_salida'] = '----';
                }

                if ($datos['reg_horas_trabajadas'] != '') {
                    $datos['reg_horas_trabajadas'] = $datos['reg_horas_trabajadas'];
                } else {
                    $datos['reg_horas_trabajadas'] = '----';
                }

                if ($datos['reg_horas_extras'] != '') {
                    $datos['reg_horas_extras'] = $datos['reg_horas_extras'];
                } else {
                    $datos['reg_horas_extras'] = '----';
                }

                if ($datos['re'] != '' && $datos['re'] != '00:00:00') {
                    $datos['re'] = $datos['re'];
                } else {
                    $datos['re'] = '----';
                }

                if ($datos['re'] != '' && $datos['re'] != '00:00:00') {
                    $datos['re'] = $datos['re'];
                } else {
                    $datos['re'] = '----';
                }

                if ($datos['re_semanal_suma'] != '') {
                    $datos['re_semanal_suma'] = $datos['re_semanal_suma'];
                } else {
                    $datos['re_semanal_suma'] = '----';
                }

                if ($datos['ra_80'] != '' && $datos['ra_80']!= '00:00:00') {
                    $datos['ra_80'] = $datos['ra_80'];
                } else {
                    $$datos['ra_80'] = '----';
                }

                if ($datos['ra_100'] != '' && $datos['ra_100']!= '00:00:00') {
                    $datos['ra_100'] = $datos['ra_100'];
                } else {
                    $$datos['ra_100'] = '----';
                }

                if ($observaciones != '') {
                    $observaciones = $observaciones;
                } else {
                    $observaciones = '----';
                }


            }  
            
            $reg_fecha = date('d/m/Y', strtotime($datos['reg_fecha']));
            $observaciones = trim($datos['feriado_descripcion'])." ".trim($datos['tip_codigo'])." ".trim($datos['tolerancia_especial']);
            
             //Convertir reg_fecha y hoy al formato Y-m-d para comparaciones
            $reg_fecha_comparable = date('Y-m-d', strtotime($datos['reg_fecha']));
            $hoy_comparable = date('Y-m-d');
                
            
            //si fecha mayor a hoy no mostrar 
            if ($reg_fecha_comparable < $hoy_comparable) {
                if ($datos['reg_hora_entrada'] == '' && $datos['reg_hora_salida'] == '' && $datos['feriado_descripcion'] == '' && $datos['ocurrencia_tipo'] == '' && $datos['dia_semana'] != 'SÁBADO' && $datos['dia_semana'] != 'DOMINGO') {
                    $observaciones .= "(Ausencia)";
                } else {
                    if ($datos['reg_hora_entrada'] == '' && $datos['feriado_descripcion'] == '' && $datos['ocurrencia_tipo'] == '' && $datos['dia_semana'] != 'SÁBADO' && $datos['dia_semana'] != 'DOMINGO') {
                        $observaciones .= "(Omisión de Marcación de Entrada)";
                    }
                    if ($datos['reg_hora_salida'] == '' && $datos['feriado_descripcion'] == '' && $datos['ocurrencia_tipo'] == '' && $datos['dia_semana'] != 'SÁBADO' && $datos['dia_semana'] != 'DOMINGO') {
                        $observaciones .= "(Omisión de Marcación de Salida)";
                    }
                }
            }    
 
            //Si es codigo 4 y horas trabajadas es menor a 8 horas mostrar observacion
            if($cod_tipo_turno == 4 && $datos['reg_horas_trabajadas'] < '08:00:00'  && $datos['reg_horas_trabajadas'] != ''  && $datos['dia_semana'] != 'SÁBADO' && $datos['dia_semana'] != 'DOMINGO' && $datos['ocurrencia_tipo'] == ''){
                $observaciones .= ("(No cumplió 8 horas)");
            }

            
            //Inicio de detalles    
            $this->SetFont('Arial','B',6);
            $this->Cell(15,5,utf8_decode($datos['dia_semana']),'BTLR',0,'C');
            $this->SetFont('Arial','',6);
            $this->Cell(15,5,utf8_decode($reg_fecha),'BTLR',0,'C');
            $this->Cell(15,5,utf8_decode($datos['reg_hora_entrada']),'BTLR',0,'C');
            $this->Cell(15,5,utf8_decode($datos['reg_hora_salida']),'BTLR',0,'C');
            $this->Cell(15,5,utf8_decode($datos['reg_horas_trabajadas']),'BTLR',0,'C');
            $this->Cell(15,5,utf8_decode($datos['reg_horas_extras']),'BTLR',0,'C');
            $this->Cell(12,5,utf8_decode($datos['re']),'BTLR',0,'C');
            $this->Cell(12,5,utf8_decode($datos['ra_80']),'BTLR',0,'C');
            $this->Cell(12,5,utf8_decode($datos['ra_100']),'BTLR',0,'C');
            $this->Cell(12,5,utf8_decode($datos['horas_compensadas']),'BTLR',0,'C');
            $this->Cell(12,5,utf8_decode($datos['horas_restantes']),'BTLR',0,'C');

            
            //si observaciones es mas largo a 30 caracteres usar multicell
            //if(strlen($observaciones) > 30){
            //    $this->SetFont('Arial','',6);
            //    $this->MultiCell(0,3.5,utf8_decode(trim($observaciones)),'BTLR','L', false);            
            //}else{
                $this->SetFont('Arial','',5.5);
                $this->Cell(0,5,utf8_decode(trim($observaciones)),'BTLR',1,'J');
            //}
            
            //sumar horas trabajadas formato '00:00:00'
            $sumahorastrabajadas = sumarhoras($sumahorastrabajadas,$datos['reg_horas_trabajadas']);
            $sumahorasextras = sumarhoras($sumahorasextras,$datos['reg_horas_extras']);
        }
        

        //Calculo de semanas y mes
        $strSQL2 = "SELECT * FROM marcaciones_por_mes_horas($anio,$mes,$cod_persona)";
        $rs2 = db_query($strSQL2, $conn);
      
        $semanas = array(); // Definimos el array fuera del bucle para acumular los valores
        $semanas_ra = array(); // Definimos el array fuera del bucle para acumular los valores de horas adicionales

        while ($datos = db_fetch_array($rs2)) {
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
        
        

        $this->SetFont('Arial','B',7);
        $this->Cell(60,5,utf8_decode("TOTALES"),'BTLR',0,'C',true);   
        //mostrar totales de horas trabajadas y horas extras
        $this->Cell(15,5,$sumahorastrabajadas,'BLRT',0,'C',true);
        $this->Cell(15,5,$sumahorasextras,'BLRT',0,'C',true);
        //Valor mensual
        $this->Cell(12,5,$valor_mensual,'BLRT',0,'C',true);
        $this->Cell(12,5,$valor_mensual_ra80,'BLRT',0,'C',true);
        $this->Cell(12,5,$valor_mensual_ra100,'BLRT',0,'C',true);
        $this->Cell(0,5,'','BLRT',1,'C',true);


        $this->Ln(5);
        $this->Cell(45,5,'','',0,'C');
        $this->Cell(40,5,'Resumen Semanal','BTLR',0,'C',true);
        $this->Cell(20,5,'R.E.','BLRT',0,'C',true);
        $this->Cell(20,5,'R.A. 80%','BLRT',0,'C',true);
        $this->Cell(20,5,'R.A. 100%','BLRT',0,'C',true);
        $this->Cell(55,5,'','',1,'C');
        
        //Total mensual
        //ciclo para recorrer las semanas
        foreach ($semanas as $semana => $valores) {
            $de_a = getStartAndEndDate($semana,$anio);
            $de = $de_a[0];
            $a = $de_a[1];
            $this->SetFont('Arial','',6);
            $this->Cell(45,5,'','',0,'C');
            $this->Cell(40,5,'Semana del '.$de.' al '.$a,'BLRT',0,'C');
            $this->Cell(20,5,$valores[0],'BLRT',0,'C');
            $this->Cell(20,5,$semanas_ra80[$semana][0],'BLRT',0,'C');
            $this->Cell(20,5,$semanas_ra100[$semana][0],'BLRT',0,'C');
            $this->Cell(55,5,'','',1,'C');
        }

        $this->SetFont('Arial','B',9);
        $this->Cell(45,5,'','',0,'C');
        $this->Cell(40,5,'Total Mensual','BLRT',0,'C',true);
        $this->Cell(20,5,$valor_mensual,'BLRT',0,'C');
        $this->Cell(20,5,$valor_mensual_ra80,'BLRT',0,'C');
        $this->Cell(20,5,$valor_mensual_ra100,'BLRT',0,'C');
        $this->Cell(55,5,'','',1,'C');
        $this->Cell(105,5,'','',0,'C');
        $this->Cell(40,5,$valor_mensual_ra,'BLRT',0,'C');

        $this->Ln(10);
        // Ocurrencias
        if (count($tipos_ocurrencias) > 0) 
        {
            $tipos_ocurrencias = array_map(function($val) {
                return "'" . $val . "'";
            }, $tipos_ocurrencias);

            $strSQL = "SELECT 
            ocu_cod_persona,ocu_fecha_desde,ocu_descripcion,tip_descripcion,tip_codigo
            from ocurrencias o
            inner join tipos_ocurrencias to2 on to2.tip_cod = o.ocu_tipo
            where o.ocu_cod_persona = $cod_persona 
            AND EXTRACT(MONTH FROM ocu_fecha_desde) = $mes
            AND EXTRACT(YEAR FROM ocu_fecha_desde) = $anio 
            ORDER BY o.ocu_fecha_desde";
            $rs = db_query($strSQL, $conn);

            $this->SetFont('Arial','',5);
            $this->Cell(15,3,utf8_decode('Observaciones'),'',1,'L');
            $this->SetFont('Arial','B',6);
            
            
            
            $this->SetFont('Arial','',4);
            while ($datos = db_fetch_array($rs)) {
                $this->Cell(8,2,date('d/m/Y', strtotime($datos['ocu_fecha_desde'])),'',0,'L');
                $this->Cell(0,2,utf8_decode($datos['tip_codigo']. " - ".$datos['tip_descripcion']." ".$datos['ocu_descripcion'] ),'',1,'L');
            }
                        
                     
            
            
        }    


            
    }
            	
    //Pie de página
    function Footer()
    { 
        GLOBAL  $usuario, $tipos_ocurrencias, $cod_tipo_turno, $mes, $anio, $cod_persona, $conn, $cantidadregistros, $rs, $mes_nombre;
        
        
        // Volvemos a posicionar Y para el número de página
        $this->SetY(-15); 
        $this->SetFont('Arial','',6);
        // Número de página centrado
        $this->Cell(0,10,utf8_decode('Página ').$this->PageNo().'/{nb}',0,0,'C');
    }
}
    $pdf = new PDF('P','mm','A4');

    $pdf->SetFont('Times','',6);
    $pdf->AliasNbPages(); 
    $pdf->AddPage();
	$data = $pdf->LoadData($consulta);
  
  $pdf->Output('REGISTRO_ASISTENCIA_'. $cod_persona.'.pdf','I'); 

  
 //FUNCIONES DE APOYO
 //Dias de la semana 
 function getStartAndEndDate($week, $year) {
    $dto = new DateTime();
    $dto->setISODate($year, $week);
    $startDate = $dto->format('d/m/Y');
    $dto->modify('+4 days');
    $endDate = $dto->format('d/m/Y');
    return array($startDate, $endDate);
}

//Funcion de meses 
function getMonthName($month){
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
 //Sumar horas
    /*
        function sumarhoras($hora1,$hora2){
            $xhora1 = explode(":",$hora1);
            $xhora2 = explode(":",$hora2);
            $horas = $hora1[0] + $hora2[0];
            $minutos = $hora1[1] + $hora2[1];
            $segundos = $hora1[2] + $hora2[2];
            if($segundos >= 60){
                $segundos -= 60;
                $minutos++;
            }
            if($minutos >= 60){
                $minutos -= 60;
                $horas++;
            }
            return sprintf("%02d:%02d:%02d",$horas,$minutos,$segundos);

        }   
    */

    function sumarhoras($hora1, $hora2)
    {
        $xhora1 = explode(":", (string) $hora1);
        $xhora2 = explode(":", (string) $hora2);

        $horas = (int) ($xhora1[0] ?? 0) + (int) ($xhora2[0] ?? 0);
        $minutos = (int) ($xhora1[1] ?? 0) + (int) ($xhora2[1] ?? 0);
        $segundos = (int) ($xhora1[2] ?? 0) + (int) ($xhora2[2] ?? 0);

        $minutos += intdiv($segundos, 60);
        $segundos %= 60;

        $horas += intdiv($minutos, 60);
        $minutos %= 60;

        return sprintf("%02d:%02d:%02d", $horas, $minutos, $segundos);
    }





?>