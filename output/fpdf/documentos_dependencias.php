<?php 
ini_set('max_execution_time', 120);
ini_set('memory_limit', '512M');

require('fpdf.php'); 
require_once("../include/dbcommon.php");

global $conn;
   

class PDF extends FPDF
{
    function Header()
    {
            if ($this->PageNo() === 1) {
                GLOBAL  $usuario,$fechainicios,$fechafins,$fechaf,$fechaif,$conn,$cantidadregistros, $rs ;

                $usuario = utf8_decode($_SESSION['nombrecompleto']." - ".$_SESSION['depenciasigla']); 
                
                $fecha = date('d/m/y H:i:s');
                $fechaimp = utf8_decode("Fecha Impresión: ").$fecha.".-";
                
                $this->Image('../images/logoestirado_small.png',110,5,140); 
                
                $this->Ln(12);
                $this->SetFont('Helvetica','B',22); 
                $this->Cell(0,10,"MTESS",0,1,'C');
			    $this->SetFont('Helvetica','B',15);
                $this->Ln(1);
                $this->SetFont('Helvetica','',7);
                $this->Cell(105,3,"Usuario: ".$usuario,0,0,'L'); 
			    $this->SetFont('Arial','B',16);
                $this->Cell(130,3,utf8_decode("MONITOREO DE EXPEDIENTES ".$_SESSION['depenciasigla']),0,0,'C');
			    $this->SetFont('Helvetica','',7);
                $this->Cell(0,3,$fechaimp,0,1,'R');
                
			    $this->Ln(2);
                $this->SetFont('Arial','B',10);
                $this->Cell(0,1,'','',1,'R'); 
                $this->Cell(50,7,utf8_decode(" ".$fechainicios),'',0,'R'); 
			    $this->SetFont('Arial','',9);
                
                

			    $this->Ln();
            }
			
    }
	function LoadData($consulta)
    { 
           GLOBAL $links,$row_dependencia,$sigla,$docs,$conn,$movimientos,$row,$ComCod,$row_mov, $y, $mss_usuario, $mss_pase, $url, $mss_bd, $sentencia;
           $sigla = $_SESSION['depenciasigla']; 
            
           //depenedencias que pertenecen a la sigla 
           $dependencias = "SELECT iddependencia, descripcion from dependencia
           where TRIM(split_part(descripcion, '–', 1)) = '$sigla' or
           TRIM(split_part(descripcion, '-', 1))  = '$sigla' ";

           $result_dependencias_links = pg_query($conn, $dependencias);


           
            //crear enlace de cada dependencia usando la funcion link 
            $links = array(); 
            $dp = array();
            
            while ($row_dependencias_links = pg_fetch_assoc($result_dependencias_links)) {
              $links[] = $this->AddLink(); // Añadir un enlace para cada dependencia
              $dp[] =  str_replace('?', '-', utf8_decode($row_dependencias_links['descripcion']));
            }
            
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 5,utf8_decode('Dependencias') , 0, 1, 'C');
            for($i = 0; $i < count($links); $i++){
                $this->SetFont('Arial', '', 10);
                $this->Cell(120, 5, '', 0, 0, 'L');
                $this->Cell(0, 5,$dp[$i], 0, 1, 'L', false, $links[$i]);
             
            }
           $this->Ln();

           //depenedencias que pertenecen a la sigla 
           $dependencias = "SELECT iddependencia, descripcion from dependencia
           where TRIM(split_part(descripcion, '–', 1)) = '$sigla' or
           TRIM(split_part(descripcion, '-', 1))  = '$sigla' ";

           $result_dependencias = pg_query($conn, $dependencias);

                      
            $i = 0;
            while ($row_dependencias = pg_fetch_assoc($result_dependencias)) {
             

                $this->SetFont('Arial', 'B', 13);
                $row_dependencias['descripcion'] = str_replace('?', '-', utf8_decode($row_dependencias['descripcion']));
                $this->Cell(0, 5, $row_dependencias['descripcion'], '', 1, 'L');
                $this->SetLink($links[$i]);

                $this->Ln();
                
                
            
                    $docs = 'SELECT
                    "public".vista_detalle_documentos.periodo,
                    "public".vista_detalle_documentos.iddependencia,
                    "public".vista_detalle_documentos.tiempo_transcurrido_dias,
                    documento.nro_patronal,
                    documento.ci,
                    concat(personas.nombre, \' \', personas.apellido) AS persona,
                    empresa.nombre as empresa,
                    tipo.descripcion as tipo_desc,
                    documento.idtipo,
                    TO_CHAR(documento.fecha_registrada, \'DD-MM-YYYY\') AS fecha_entrada,
                    TO_CHAR(documento.fecha_registrada, \'HH24:MI:SS\') AS hora_entrada,
                    documento.contenido, 
                    documento.nroentrada,
                    documento.cantdocumentos,
                    documento.observacion,
                    estado.descripcion AS estado,
                    documento.periodo as periodo_doc,
                    documento.datos_recurrente,
                    documento.id_tipo_documento,
                    documento.tel,
                    documento.email,
                    "public".vista_detalle_documentos.fecha_remitida,
                    "public".dependencia_tiempo.cantidad_dias,
                    "public".vista_detalle_documentos.nrocopia
                    FROM "public".vista_detalle_documentos
                    INNER JOIN "public".dependencia_tiempo ON "public".vista_detalle_documentos.iddependencia = "public".dependencia_tiempo.iddependencia
                    INNER JOIN "public".documento ON "public".vista_detalle_documentos.periodo = "public".documento.periodo AND "public".vista_detalle_documentos.nroentrada = "public".documento.nroentrada
                    LEFT JOIN personas ON personas.ci::text = documento.ci::text
                    LEFT JOIN empresa ON empresa.nro_patronal::text = documento.nro_patronal::text
                    LEFT JOIN tipo ON tipo.idtipo = documento.idtipo
                    LEFT JOIN "public"."estado" ON "public".estado.idestado = "public".documento.idestado
                    where 
                        "public".vista_detalle_documentos.fecha_remitida is null 
                        and "public".vista_detalle_documentos.tiempo_transcurrido_dias > "public".dependencia_tiempo.cantidad_dias 
                        and
						(documento.periodo = EXTRACT(YEAR FROM NOW())::text OR 
					    (documento.periodo >= \'2023\' AND documento.fecha_registrada >= \'2023-08-15\'))
                        and "public".vista_detalle_documentos.iddependencia = '.$row_dependencias['iddependencia'].'
                    order by documento.periodo desc, documento.nroentrada desc '; 
                    
                    $result = pg_query($conn, $docs);

                
                    while ($row = pg_fetch_assoc($result)) {
                    
                        $y = $this->GetY();   	   
                        if($y > 170){
                            $this->AddPage();
                        }    

                        if( $row['nrocopia']== 0){
                            $row['nrocopia'] = 'Original';
                        }
        
                        $this->SetFont('Arial', 'B', 12);
                        $this->Cell(30, 5, 'Nro. Entrada:', 'LT', 0, 'L');
                        $this->Cell(25, 5, $row['nroentrada'], 'T', 0, 'L'); 
                        
                        $this->SetFont('Arial', 'B', 8);
                        
                        $this->Cell(20, 5, 'Nro. Copia:', 'T', 0, 'L');
                        $this->SetFont('Arial', '', 8);
                        $this->Cell(20, 5, $row['nrocopia'], 'T', 0, 'L');
                        
                        $this->SetFont('Arial', 'B', 8);
                        $this->Cell(15, 5, 'Estado:', 'T', 0, 'L');
                        $this->SetFont('Arial', '', 8);
                        $this->Cell(20, 5, $row['estado'], 'T', 0, 'L');

                        $this->SetFont('Arial', 'B', 8);
                        $this->Cell(15, 5, 'Tipo Doc:', 'T', 0, 'L');
                        $this->SetFont('Arial', '', 8);
                        $this->Cell(65, 5, utf8_decode($row['tipo_desc']), 'T', 0, 'L');
                        
                        $this->SetFont('Arial', 'B', 8);
                        $this->Cell(10, 5, 'Fojas:', 'T', 0, 'L');
                        $this->SetFont('Arial', '', 8);
                        $this->Cell(5, 5, $row['cantdocumentos'], 'T', 0, 'L');

                        $this->SetFont('Arial', 'B', 8);
                        $this->Cell(20, 5, 'Recibido por:', 'T', 0, 'L');
                        $this->SetFont('Arial', '', 8);
                        $this->Cell(45, 5, $row['persona'], 'T', 0, 'L');  
                
                        $this->SetFont('Arial', 'B', 8);
                        $this->Cell(16, 5, 'Fecha/Hora:', 'T', 0, 'L');
                        $this->SetFont('Arial', '', 8);
                        $this->Cell(0, 5, $row['fecha_entrada'].' '.$row['hora_entrada'], 'RT', 1, 'R');  

                        /****************************************segunda linea************************************************ */ 
                        $this->SetFont('Arial', 'B', 8);
                        $this->Cell(20, 5, 'Recurrente:', 'L', 0, 'L');
                        $this->SetFont('Arial', '', 8);
                        $this->Cell(105, 5, utf8_decode($row['datos_recurrente']), '', 0, 'L');

                        $this->SetFont('Arial', 'B', 8);
                        $this->Cell(20, 5, 'Nro Patronal:', '', 0, 'L');
                        $this->SetFont('Arial', '', 8);
                        $this->Cell(15, 5, utf8_decode($row['nro_patronal']), '', 0, 'L');    

                        $this->SetFont('Arial', 'B', 8);
                        $this->Cell(20, 5, 'Procedencia:', '', 0, 'L');
                        $this->SetFont('Arial', '', 8);
                        $this->Cell(0, 5, utf8_decode($row['empresa']), 'R', 1, 'L');      

                        $this->SetFont('Arial', 'B', 8);
                        $this->Cell(0, 5, utf8_decode('Nro Patronal:'), 'RL', 1, 'L');

                        $this->SetFont('Arial', '', 8);
                        $this->MultiCell(0, 5, utf8_decode($row['contenido']), 'RLB', 'L', false);





                        
                            /***************************movimientos******************************************* */
                            //$this->Ln();
                            $movimientos = 'SELECT movimiento.nroentrada,
                            TO_CHAR(movimiento.fecha_entrada, \'DD-MM-YYYY\') AS fecha_entrada,
                            concat(usuario.nombre, \' \', usuario.apellido) AS "Usuario Receptor",
                            TO_CHAR(movimiento.fecha_remitida, \'DD-MM-YYYY\') AS fecha_remitida,
                            movimiento.observacion,
                            tipo_movimiento.descripcion AS "Tipo_Movimiento",
                            depen1.descripcion AS "Desde_Dependencia",
                            concat(usuario_remitente.nombre, \' \', usuario_remitente.apellido) AS "Usuario_Remitente",
                            dependencia.descripcion AS "Remitido_A",
                            movimiento.iddependencia,
                                CASE
                                    WHEN movimiento.fecha_remitida IS NULL THEN date_part(\'day\'::text, now() - movimiento.fecha_entrada::timestamp with time zone) + 1::double precision
                                    ELSE date_part(\'day\'::text, movimiento.fecha_remitida - movimiento.fecha_entrada) + 1::double precision
                                END AS tiempo_transcurrido_dias,
                            movimiento.periodo,
                            movimiento.nrocopia,
                            movimiento.id_movimiento,
                            movimiento.tipo_confidencialidad,
                            movimiento.providencia_interna,
                            movimiento.idusuario,
                            movimiento.usuario_remitente
                        FROM movimiento
                            LEFT JOIN tipo_movimiento ON movimiento.idtipo_movimiento = tipo_movimiento.idtipo_movimiento
                            LEFT JOIN dependencia depen1 ON movimiento.iddependencia = depen1.iddependencia
                            LEFT JOIN usuario usuario_remitente ON movimiento.usuario_remitente = usuario_remitente.idusuario
                            LEFT JOIN dependencia ON movimiento.remitir_a = dependencia.iddependencia
                            JOIN usuario ON movimiento.idusuario = usuario.idusuario
                            WHERE movimiento.nroentrada = '.$row['nroentrada'].' AND movimiento.periodo = \''.$row['periodo'].'\' 
                            ORDER BY movimiento.fecha_entrada DESC';  

                            $result_mov = pg_query($conn, $movimientos);
                            $this->SetFont('Arial', 'B', 10);
                            $y2 = $this->GetY();   	   
                            if($y2 > 180){
                                $this->AddPage();
                            } 
                            $this->Cell(0, 5, 'Movimientos', 'RLBT', 1, 'L'); 
                            $this->SetFont('Arial', 'B', 8);
                            $this->SetFillColor(173, 216, 230); // Celeste claro

                            $this->Cell(18, 5, utf8_decode('Fec.Entrada'), 'TL', 0, 'C',true);
                            $this->Cell(60, 5, utf8_decode('Remitido A'), 'T', 0, 'C',true);
                            $this->Cell(40, 5, utf8_decode('Usuario Receptor'), 'T', 0, 'C',true); 
                            $this->Cell(18, 5, utf8_decode('Fec.Remitida'), 'T', 0, 'C',true);
                            $this->Cell(24, 5, utf8_decode('Tipo Movimiento'), 'T', 0, 'C',true);
                            $this->Cell(60, 5, utf8_decode('Desde Dependencia'), 'T', 0, 'C',true);
                            $this->Cell(40, 5, utf8_decode('Usuario Remitente'), 'T', 0, 'C',true);
                            $this->Cell(10, 5, utf8_decode('Dias'), 'T', 0, 'C',true);
                            $this->Cell(20, 5, utf8_decode('Obs.'), 'T', 0, 'C',true);
                            $this->Cell(24, 5, utf8_decode('Confidencialidad'), 'T', 0, 'C',true);
                            $this->Cell(0, 5, utf8_decode('Prov.Interna'), 'TR', 0, 'C',true);
                            
                            $this->Ln();
                        
                        
                            while ($row_mov = pg_fetch_assoc($result_mov)) {

                                // Color de fondo para filas pares: amarillo
                                $fill = $this->GetY() % 2 == 0 ? true : false;
                                $this->SetFillColor($fill ? 255 : 255, $fill ? 255 : 255, $fill ? 204 : 255); // Amarillo o blanco
                                
                                //ternario de $row_mov['tipo_confidencialidad']
                                $row_mov['tipo_confidencialidad'] = $row_mov['tipo_confidencialidad'] == '2' ? 'Abierto' : 'Confidencial'; 
                                
                                //sacar el ? del texto 
                                $row_mov['Remitido_A'] = str_replace('?', '-', utf8_decode($row_mov['Remitido_A']));
                                $row_mov['Desde_Dependencia'] = str_replace('?', '-', utf8_decode($row_mov['Desde_Dependencia']));
                                
                                $this->SetFont('Arial', '', 6);
                                $this->Cell(18, 5, $row_mov['fecha_entrada'], 'L', 0, 'C',$fill);
                                $this->Cell(60, 5, $row_mov['Remitido_A'], '', 0, 'C',$fill);
                                $this->Cell(40, 5, utf8_decode($row_mov['Usuario Receptor']), '', 0, 'C',$fill);
                                $this->Cell(18, 5, $row_mov['fecha_remitida'], '', 0, 'C',$fill);
                                $this->Cell(24, 5, $row_mov['Tipo_Movimiento'], '', 0, 'C',$fill);
                                $this->Cell(60, 5, $row_mov['Desde_Dependencia'], '', 0, 'C',$fill);
                                $this->Cell(40, 5, utf8_decode($row_mov['Usuario_Remitente']), '', 0, 'C',$fill);
                                $this->Cell(10, 5, $row_mov['tiempo_transcurrido_dias'] , '', 0, 'C',$fill);
                                $this->Cell(20, 5, utf8_decode($row_mov['observacion']), '', 0, 'C',$fill);
                                $this->Cell(24, 5, utf8_decode($row_mov['tipo_confidencialidad'] ), '', 0, 'C',$fill);
                                $this->Cell(0, 5, utf8_decode($row_mov['providencia_interna']), 'R', 1, 'C',$fill);
                                

                            }  
                            $this->Cell(0, 5, '', 'T', 0, 'C');
                            
                        
                        $this->Ln(); 
                             
                
                }

                $i++;
            }    
            pg_free_result($result);
        	
            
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
    $pdf = new PDF('L','mm','Legal');

    $pdf->SetFont('Times','',6);
    $pdf->AliasNbPages(); 
    $pdf->AddPage();
	$data = $pdf->LoadData($consulta);
  
  $pdf->Output('INFORME_GENERAL_'. $_SESSION['depenciasigla'].'.pdf','I'); 
	

 





?>