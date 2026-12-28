<?php 

require('fpdf/fpdf.php'); 
require_once("include/dbcommon.php");
global $conn;

//Get de año mes 
$mes         = $_GET['mes'];
$anio        = $_GET['anio'];
$cod_persona = $_GET['cod_persona'];
$general     = $_GET['general'];



class PDF extends FPDF
{
    function Header()
    {
            if ($this->PageNo() === 1) {
                GLOBAL $general,$usuario, $cod_tipo_turno,$rsTurnos,$rowTurnos,$mes,$anio,$cod_persona,$conn,$cantidadregistros,$rs,$mes_nombre,$consulta_horario;

                $usuario = utf8_decode($_SESSION['UserID']); 
                
                $fecha = date('d/m/y H:i:s');
                $fechaimp = utf8_decode("Fecha: ").$fecha;
                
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
                $this->Cell(0,4,utf8_decode("RESUMEN MENSUAL DE HORAS EXTRAS"),0,1,'C');
                
			    $this->Ln(2);
                $this->SetFont('Arial','B',10);
                //MES Y AÑO Año 2024 Mes Mayo EJEMPLO
                $mes_nombre = getMonthName((int)$mes);
                $this->Cell(0,4,utf8_decode("Año ").$anio." ".utf8_decode("Mes ").$mes_nombre,0,1,'C');
                       
                $this->Ln(2);

			    
        }
			
    }
	function LoadData($consulta)
    { 
        GLOBAL  $general,$usuario,$cod_tipo_turno,$mes,$anio,$cod_persona,$conn,$cantidadregistros,$rs,$mes_nombre;
        
        // Convertimos el parámetro 'cod_persona' en un array
        $cod_persona_array = explode(',', $cod_persona);

        // Validamos y preparamos los valores para la consulta SQL
        $cod_persona_array = array_map('intval', $cod_persona_array); 
        $cod_persona_list = implode(',', $cod_persona_array); 
   

        //Si esta seteado "general" se lista todos los registros
        if($general == '1'){
            $strSQL = "SELECT * FROM horas_extras_mensuales($anio, $mes)";
            $rs = db_query($strSQL, $conn);
        }
        else{
            // Usamos la lista en la consulta SQL
            $strSQL = "SELECT * FROM horas_extras_mensuales($anio, $mes) WHERE reg_cod_personal IN ($cod_persona_list)";
            $rs = db_query($strSQL, $conn);
        }
        
       

        //cabecera de la tabla en color de fondo gris
        $this->SetFillColor(153, 153, 153);   
        $this->SetTextColor(0);
        $this->SetFont('Arial','B',6.2);
        $this->Cell(10,7,utf8_decode('Codigo'),1,0,'C',true);
        $this->Cell(15,7,utf8_decode('Cedula'),1,0,'C',true);
        $this->Cell(55,7,utf8_decode('Nombre'),1,0,'C',true);
        $this->Cell(55,7,utf8_decode('Apellido'),1,0,'C',true);
        $this->Cell(19,7,utf8_decode('R.E.'),1,0,'C',true);
        $this->Cell(19,7,utf8_decode('R.A. 80%'),1,0,'C',true);
        $this->Cell(0,7,utf8_decode('R.A. 100%'),1,1,'C',true);
        $this->SetFont('Arial','',6);
        
        
        $sumahorasextras = '00:00:00';
        $sumahoraRA80 = '00:00:00';
        $sumahoraRA100 = '00:00:00';
        
        while ($datos = db_fetch_array($rs)) 
        {   //Inicio de detalles    
            $this->SetFont('Arial','B',6);
            $this->Cell(10,5,utf8_decode($datos['reg_cod_personal']),'BTLR',0,'C');
            $this->Cell(15,5,number_format($datos['per_ci'], 0, '.', '.'),'BTLR',0,'C');
            $this->Cell(55,5,utf8_decode($datos['per_nombre']),'BTLR',0,'C');
            $this->Cell(55,5,utf8_decode($datos['per_apellido']),'BTLR',0,'C');
            $this->Cell(19,5,utf8_decode($datos['re_mensual_suma']),'BTLR',0,'C');
            $this->Cell(19,5,utf8_decode($datos['ra_80_mensual']),'BTLR',0,'C');
            $this->Cell(0,5,utf8_decode($datos['ra_100_mensual']),'BTLR',1,'C');
            

            $sumahorasextras = sumarhoras($sumahorasextras,$datos['re_mensual_suma']);
            $sumahoraRA80 = sumarhoras($sumahoraRA80,$datos['ra_80_mensual']);
            $sumahoraRA100 = sumarhoras($sumahoraRA100,$datos['ra_100_mensual']);
                        
        }
        //Suma de horas extras
        $this->SetFont('Arial','B',7);
        $this->Cell(135,5,utf8_decode('Total Horas'),'BTLR',0,'R');
        $this->Cell(19,5,utf8_decode($sumahorasextras),'BTLR',0,'C');
        $this->Cell(19,5,utf8_decode($sumahoraRA80),'BTLR',0,'C');
        $this->Cell(0,5,utf8_decode($sumahoraRA100),'BTLR',1,'C');
          
    }
            	
    //Pie de página
    function Footer()
    {
      
        $this->SetY(-15);
        //Times italic 8
        $this->SetFont('Arial','',6);
        //Número de página
        $this->Cell(0,10,utf8_decode('Página ').$this->PageNo().'/{nb}',0,0,'C');
    }
}
    $pdf = new PDF('P','mm','A4');

    $pdf->SetFont('Times','',6);
    $pdf->AliasNbPages(); 
    $pdf->AddPage();
	$data = $pdf->LoadData($consulta);
  
  $pdf->Output('RESUMEN_MENSUAL_'. $mes.'_'.$anio.'.pdf','I');

  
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
    function sumarhoras($hora1,$hora2){
        $hora1 = explode(":",$hora1);
        $hora2 = explode(":",$hora2);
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

    //para pasar a prod:
    //cp marcaciones_resumen_general_pdf.php /var/www/html/v2/marcaciones_resumen_general_pdf.php

?>