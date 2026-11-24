<?php
/**
 * Generador de Reporte: Denuncia + Acta de Conciliación
 * Compatible con PHPRunner 10.91
 * 
 * INSTRUCCIONES:
 * 1. Subir este archivo a la carpeta raíz de PHPRunner
 * 2. Subir fpdf.php a la misma carpeta (descargar de http://www.fpdf.org/)
 * 3. Llamar desde un botón custom: generar_reporte_denuncia_acta.php?id_denuncia=X&id_acta_conciliacion=Y
 * 4. Para usar datos reales: descomentar sección "DATOS DESDE BASE DE DATOS"
 */

// ============================================================================
// CONFIGURACIÓN PHPRUNNER
// ============================================================================
// Descomentar estas líneas cuando integres con PHPRunner:
// @ini_set("display_errors","1");
// @ini_set("display_startup_errors","1");
// include("include/dbcommon.php");
// include("include/audit.php");

// ============================================================================
// INCLUIR FPDF
// ============================================================================
require('fpdf/fpdf.php'); 
require_once("include/dbcommon.php");
global $conn;

// ============================================================================
// OBTENER PARÁMETROS
// ============================================================================
$id_denuncia = isset($_GET['id_denuncia']) ? intval($_GET['id_denuncia']) : 1;
$id_acta_conciliacion = isset($_GET['id_acta_conciliacion']) ? intval($_GET['id_acta_conciliacion']) : 1;

// ============================================================================
// DATOS MOCK - DENUNCIA (Primera Query)
// ============================================================================
// REEMPLAZAR ESTE ARRAY CON TU QUERY REAL
$datos_denuncia = array(
    'codificacion_denuncia' => 'DEN-2026-00123',
    'codigo_encriptado_aes' => 'A8F3D2E1B4C7',
    'id_denuncia' => $id_denuncia,
    'numero_de_denuncia' => '123',
    'fecha_denuncia' => '2026-02-10',
    'referencia_de_domicilio' => 'Frente a la plaza principal',
    'direccion' => 'Av. Mariscal López 1234',
    'barrio' => 'Centro',
    'ciudad' => 'Asunción',
    'departamento' => 'Capital',
    'inscripto_rat' => 'SÍ',
    'representante' => 'Juan Pérez González',
    'numero_telefono' => '0981-123456',
    'grado_academico' => 'Universitario',
    'forma_ac' => 'Presencial',
    'canthijos' => '2',
    'nacionalidad' => 'Paraguaya',
    'discapacidad' => 'NO',
    'estado_civil' => 'Casado/a',
    'sexo' => 'M',
    'fechanac' => '1985-05-15',
    'apellidos' => 'González Rodríguez',
    'nombre' => 'María Carmen',
    'tipo_documento' => 'C.I.',
    'dependencia' => 'Ministerio de Trabajo',
    'numero_documento' => '1.234.567'
);

// ============================================================================
// DATOS MOCK - ACTA DE CONCILIACIÓN (Segunda Query)
// ============================================================================
// REEMPLAZAR ESTE ARRAY CON TU QUERY REAL
$datos_acta = array(
    'numero_de_denuncia' => '123',
    'codificacion_denuncia' => 'DEN-2026-00123',
    'periodo' => 'Febrero 2026',
    'fecha_denuncia' => '10/02/2026',
    'consiliador' => 'Dr. Roberto Martínez',
    'descriocion' => 'Acta de conciliación laboral entre las partes por diferencias salariales y condiciones laborales.',
    'ciudad' => 'Asunción',
    'fecha_acta' => '10/02/2026',
    'hora_acta' => '09:00',
    'hora_final_de_acta' => '11:30',
    'departamento' => 'Capital',
    'nombre_trabajador1' => 'María Carmen González Rodríguez',
    'nombre_abogado_empleador' => 'Ab. Carlos Benítez',
    'nombre_abogado_trabajador' => 'Ab. Ana López',
    'empleador' => 'Empresa XYZ S.A.',
    'nombre_trabajador' => 'María Carmen González Rodríguez',
    'direccion_dependencia' => 'Av. España 567',
    'domicilio' => 'Av. Mariscal López 1234',
    'jefatura' => 'Dirección de Conciliación Laboral',
    'dependencia_recepcionante' => 'Mesa de Entrada',
    'telefono' => '021-123456',
    'email' => 'info@trabajo.gov.py',
    'codigo_encriptado' => 'A8F3D2E1B4C7',
    'motivo_denuncia' => 'Diferencias salariales y condiciones de trabajo',
    'id_denuncia' => $id_denuncia
);

// ============================================================================
// FUNCIÓN: DATOS DESDE BASE DE DATOS (DESCOMENTAR PARA USAR)
// ============================================================================
/*
function obtenerDatosDenuncia($id_denuncia, $conn) {
    $sql = "SELECT
        codificacion_denuncia, 
        codigo_encriptado_aes, 
        id_denuncia, 
        referencia_de_domicilio, 
        direccion, 
        barrio, 
        ciudad, 
        departamento, 
        inscripto_rat, 
        representante, 
        numero_telefono, 
        grado_academico, 
        forma_ac, 
        canthijos, 
        nacionalidad, 
        discapacidad, 
        estado_civil, 
        sexo, 
        fechanac, 
        apellidos, 
        nombre, 
        tipo_documento, 
        dependencia, 
        fecha_denuncia, 
        numero_de_denuncia
    FROM denuncias.vista_impresion_denuncias
    WHERE id_denuncia = " . $id_denuncia . " LIMIT 1";
    
    $result = db_query($sql, $conn);
    return db_fetch_array($result);
}

function obtenerDatosActa($id_denuncia, $id_acta_conciliacion, $conn) {
    $sql = "SELECT
        numero_de_denuncia, 
        codificacion_denuncia,
        periodo, 
        fecha_denuncia, 
        consiliador, 
        descriocion, 
        ciudad, 
        fecha_acta, 
        hora_acta, 
        hora_final_de_acta, 
        departamento, 
        nombre_trabajador1, 
        nombre_abogado_empleador, 
        nombre_abogado_trabajador, 
        empleador, 
        nombre_trabajador, 
        direccion_dependencia, 
        domicilio, 
        jefatura, 
        dependencia_recepcionante, 
        telefono, 
        email, 
        codigo_encriptado, 
        motivo_denuncia,
        id_denuncia
    FROM denuncias.vista_report_acta_acuerdo
    WHERE id_acta_conciliacion = " . $id_acta_conciliacion . " 
      AND id_denuncia = " . $id_denuncia;
    
    $result = db_query($sql, $conn);
    return db_fetch_array($result);
}

// USAR DATOS REALES:
// $datos_denuncia = obtenerDatosDenuncia($id_denuncia, $conn);
// $datos_acta = obtenerDatosActa($id_denuncia, $id_acta_conciliacion, $conn);
*/

// ============================================================================
// CLASE PDF EXTENDIDA - DISEÑO OFICIAL MTESS
// ============================================================================
class PDF extends FPDF {
    
    public $tipo_documento = 'DENUNCIA'; // o 'ACTA'
    public $codigo_qr = '';
    public $url_validacion = '';
    
    function Header() {
        // Logo placeholder (izquierda)
        // Descomentar cuando tengas el logo: $this->Image('logo_mtess.png', 10, 8, 35);
        $this->SetDrawColor(200, 200, 200);
        $this->Rect(10, 8, 35, 20);
        $this->SetFont('Arial', 'I', 7);
        $this->SetXY(10, 15);
        $this->Cell(35, 5, 'LOGO MTESS', 0, 0, 'C');
        
        // Títulos institucionales (centro)
        $this->SetFont('Arial', 'B', 9);
        $this->SetXY(50, 8);
        $this->Cell(100, 4, utf8_decode('MINISTERIO DE'), 0, 1, 'L');
        $this->SetX(50);
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(100, 5, utf8_decode('TRABAJO, EMPLEO'), 0, 1, 'L');
        $this->SetX(50);
        $this->Cell(100, 5, utf8_decode('Y SEGURIDAD SOCIAL'), 0, 1, 'L');
        $this->SetX(50);
        $this->SetFont('Arial', '', 8);
        $this->Cell(100, 4, 'PARAGUAY', 0, 1, 'L');
        
        // Texto guaraní (derecha del título)
        $this->SetFont('Arial', 'B', 9);
        $this->SetXY(110, 8);
        $this->Cell(50, 4, 'PARAGUAI', 0, 1, 'L');
        $this->SetX(110);
        $this->SetFont('Arial', 'B', 10);
        $this->MultiCell(50, 4, utf8_decode("MBA'ÃPO, JEPOROMOMBA'APO\nHA TETÃYGUA JEIKOPORÃ"), 0, 'L');
        $this->SetXY(110, 24);
        $this->SetFont('Arial', '', 7);
        $this->Cell(50, 3, utf8_decode('MOTENONDEHA'), 0, 1, 'L');
        
        // QR Code placeholder (derecha)
        if ($this->codigo_qr != '') {
            // Descomentar cuando tengas QR: $this->Image($this->codigo_qr, 170, 8, 25);
            $this->SetDrawColor(0, 0, 0);
            $this->Rect(170, 8, 25, 25);
            $this->SetFont('Arial', 'I', 6);
            $this->SetXY(170, 18);
            $this->Cell(25, 5, 'QR CODE', 0, 0, 'C');
        }
        
        $this->Ln(25);
    }
    
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 7);
        
        if ($this->tipo_documento == 'DENUNCIA') {
            $this->Cell(0, 4, utf8_decode('Ministerio de Trabajo, Empleo y'), 0, 1, 'L');
            $this->Cell(150, 4, utf8_decode('Comprobar validez de documento en: ' . $this->url_validacion), 0, 0, 'L');
        } else {
            $this->Cell(150, 4, utf8_decode('Comprobar validez de documento en: ' . $this->url_validacion), 0, 0, 'L');
        }
        
        $this->Cell(0, 4, 'Page ' . $this->PageNo() . ' of 2', 0, 0, 'R');
    }
    
    // Función para calcular número de líneas que ocupará un texto en un MultiCell
    function NbLines($w, $txt) {
        $cw = &$this->CurrentFont['cw'];
        if($w == 0)
            $w = $this->w - $this->rMargin - $this->x;
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if($nb > 0 && $s[$nb-1] == "\n")
            $nb--;
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while($i < $nb) {
            $c = $s[$i];
            if($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if($c == ' ')
                $sep = $i;
            $l += $cw[$c];
            if($l > $wmax) {
                if($sep == -1) {
                    if($i == $j)
                        $i++;
                } else
                    $i = $sep + 1;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else
                $i++;
        }
        return $nl;
    }
    
    // Función para campo de tabla con 2 columnas
    function CampoTabla($campo, $valor, $campo2, $valor2) {
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(50, 5, utf8_decode($campo . ':'), 'LTB', 0, 'L', true);
        $this->SetFont('Arial', '', 8);
        $this->Cell(45, 5, utf8_decode($valor), 'RTB', 0, 'L');
        
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(45, 5, utf8_decode($campo2 . ':'), 'LTB', 0, 'L', true);
        $this->SetFont('Arial', '', 8);
        $this->Cell(50, 5, utf8_decode($valor2), 'RTB', 1, 'L');
    }
    
    // Función para campo de tabla ancho completo
    function CampoTablaFull($campo, $valor, $fill = false) {
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(50, 5, utf8_decode($campo . ':'), 'LTB', 0, 'L', $fill);
        $this->SetFont('Arial', '', 8);
        $this->Cell(140, 5, utf8_decode($valor), 'RTB', 1, 'L', $fill);
    }
    
    // Sección con fondo gris
    function SeccionHeader($titulo) {
        $this->SetFillColor(200, 200, 200);
        $this->SetFont('Arial', 'B', 9);
        $this->Cell(0, 6, utf8_decode($titulo), 1, 1, 'C', true);
        $this->SetFillColor(245, 245, 245);
    }
}

// ============================================================================
// CREAR PDF
// ============================================================================
$pdf = new PDF();
$pdf->SetAutoPageBreak(true, 20);
$pdf->AliasNbPages();
$pdf->codigo_qr = 'qr_code_placeholder.png';
$pdf->url_validacion = 'https://desarrollo.mtess.gov.py/fg/validar_denuncia/consultar_denuncia.php?Codigo: ' . $datos_denuncia['codigo_encriptado_aes'];

// ============================================================================
// PÁGINA 1-2: DENUNCIA LABORAL
// ============================================================================
$pdf->tipo_documento = 'DENUNCIA';
$pdf->AddPage();

// Título principal
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, utf8_decode('DENUNCIA LABORAL'), 0, 1, 'L');
$pdf->Ln(3);

// CODIFICACIÓN DE LA DENUNCIA
$pdf->SeccionHeader('CODIFICACIÓN DE LA DENUNCIA');
$pdf->CampoTabla('NÚMERO DE DENUNCIA', $datos_denuncia['numero_de_denuncia'], 
                 'FECHA DE DENUNCIA', $datos_denuncia['fecha_denuncia']);
$pdf->CampoTablaFull('DEPENDENCIA RECEPCIONANTE', $datos_denuncia['dependencia']);
$pdf->Ln(3);

// DATOS DEL TRABAJADOR
$pdf->SeccionHeader('DATOS DEL TRABAJADOR');
$pdf->CampoTabla('Tipo de documento', $datos_denuncia['tipo_documento'], 
                 'Fecha de nacimiento', $datos_denuncia['fechanac']);
$pdf->CampoTabla('Nº Documento', isset($datos_denuncia['numero_documento']) ? $datos_denuncia['numero_documento'] : 'N/A', 
                 'Sexo', $datos_denuncia['sexo']);
$pdf->CampoTabla('Nombres', $datos_denuncia['nombre'], 
                 'Estado Civil', $datos_denuncia['estado_civil']);
$pdf->CampoTabla('Apellidos', $datos_denuncia['apellidos'], 
                 'Grado de instrucción', $datos_denuncia['grado_academico']);
$pdf->CampoTabla('Nacionalidad', $datos_denuncia['nacionalidad'], 
                 'Número de teléfono', $datos_denuncia['numero_telefono']);
$pdf->CampoTabla('Discapacidad', $datos_denuncia['discapacidad'], 
                 'Departamento', $datos_denuncia['departamento']);
$pdf->CampoTabla('Cantidad de hijos', $datos_denuncia['canthijos'], 
                 'Dirección', $datos_denuncia['direccion']);
$pdf->CampoTabla('Ciudad', $datos_denuncia['ciudad'], 
                 'Referencia', $datos_denuncia['referencia_de_domicilio']);
$pdf->CampoTablaFull('Barrio', $datos_denuncia['barrio']);
$pdf->Ln(3);

// CONDICIONES LABORALES
$pdf->SeccionHeader('CONDICIONES LABORALES');
$pdf->CampoTabla('Cargo', 'CARGO EJEMPLO', 
                 'Modalidad de remuneración', 'A SUELDO');
$pdf->CampoTabla('Fecha de Ingreso', '10/03/2021', 
                 'Salario', '3,600,000 GS.');
$pdf->CampoTabla('Fecha de Fin', '03/10/2025', 
                 'IPS', 'NO');
$pdf->CampoTabla('Antigüedad', '4 años, 6 meses, 23 días', 
                 'Contrato de trabajo', 'VERBAL');
$pdf->CampoTabla('Cantidad de Días de Trabajo', '5', 
                 'Tipo de jornada', 'DIURNA');
$pdf->CampoTabla('Horas diarias de trabajo', '10', 
                 'Sindicalización', 'NO');
$pdf->Ln(3);

// DATOS DEL EMPLEADOR
$pdf->SetFillColor(200, 200, 200);
$pdf->SeccionHeader('DATOS DEL EMPLEADOR');
$pdf->CampoTablaFull('RUC', '80141982-4', true);
$pdf->CampoTablaFull('Razón Social', 'JM INSTALACIONES E.A.S. UNIPERSONAL', true);
$pdf->CampoTabla('Teléfono', '984327688', 'Correo', 'su_simiranda@hotmail.com');
$pdf->CampoTabla('Departamento', 'CENTRAL', 'Ciudad', 'SAN LORENZO');
$pdf->CampoTabla('Barrio', 'CAPILLA DEL MONTE', 'Domicilio', 'PADRES UNIDOS C/ GUABIRA POTY');
$pdf->CampoTablaFull('Referencia del', 'A 2 CUADRAS DE LA BOGA VIKINGO', true);
$pdf->CampoTablaFull('Actividad económica', 'Fontanería e instalaciones sanitarias', true);
$pdf->Ln(3);

// TIPIFICACIÓN DE LA DENUNCIA
$pdf->SeccionHeader('TIPIFICACIÓN DE LA DENUNCIA');

// Motivos denunciados (campo con multilinea y bordes completos)
$pdf->SetFillColor(245, 245, 245);
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(50, 5, utf8_decode('Motivos denunciados:'), 'LTB', 0, 'L', true);

// Obtener posición inicial
$x_inicial_motivos = $pdf->GetX();
$y_inicial_motivos = $pdf->GetY();

// Crear el texto completo de motivos
$motivos_texto = 'FALTA DE LIQUIDACION POR TERMINACION DE LA RELACION LABORAL - DESPIDO INJUSTIFICADO - AGUINALDO PROPORCIONAL, INDEMNIZACION POR DESPIDO INJUSTIFICADO, PREAVISO PREVENIDO, SALARIO DEVENGADO, VACACIONES CAUSADAS, VACACIONES PROPORCIONALES, FALTA DE INSCRIPCION A LA SEGURIDAD SOCIAL';

// Calcular altura necesaria para el texto
$pdf->SetFont('Arial', '', 8);
$nb_lines_motivos = $pdf->NbLines(140, utf8_decode($motivos_texto));
$altura_celda_motivos = 5 * $nb_lines_motivos;

// Si la celda se va a cortar por el final de la página, agregar nueva página
if (($y_inicial_motivos + $altura_celda_motivos) > 270) {
    $pdf->AddPage();
    $y_inicial_motivos = $pdf->GetY();
    $x_inicial_motivos = 60;
    
    // Redibujar el label en la nueva página
    $pdf->SetFillColor(245, 245, 245);
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Cell(50, $altura_celda_motivos, utf8_decode('Motivos denunciados:'), 'LTRB', 0, 'L', true);
    $pdf->SetXY($x_inicial_motivos, $y_inicial_motivos);
} else {
    // Dibujar borde izquierdo y bottom de la celda label
    $pdf->SetXY(10, $y_inicial_motivos);
    $pdf->Cell(50, $altura_celda_motivos, '', 'LRB', 0);
    $pdf->SetXY($x_inicial_motivos, $y_inicial_motivos);
}

// Dibujar el MultiCell con bordes completos
$pdf->SetFont('Arial', '', 8);
$pdf->MultiCell(140, 5, utf8_decode($motivos_texto), 'LTRB', 'J');
$pdf->Ln(2);

// Relato de los Hechos (campo con multilinea y bordes completos)
$pdf->SetFillColor(245, 245, 245);
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(50, 5, utf8_decode('Relato de los Hechos:'), 'LTB', 0, 'L', true);

// Obtener posición inicial
$x_inicial = $pdf->GetX();
$y_inicial = $pdf->GetY();

// Crear el texto completo del relato
$relato_completo = 'EL TRABAJADOR MANIFIESTA QUE FUE DESPEDIDO INJUSTIFICADAMENTE DE LA EMPRESA EN FECHA 03/10/2025, NO TIENE IPS, EL MISMO ACLARA QUE FUE DESPEDIDO DE FORMA PREPOTENTE POR NO QUERER FIRMAR UN CONTRATO DE TRABAJO, A LO QUE LE DIJERON QUE SI NO QUERIA FIRMAR EL DOCUMENTO, SI PODIA RETIRARSE DE LA EMPRESA. POR LO QUE SOLICITA UNA MEDIACION ADMINISTRATIVA PARA EL COBRO DE SU LIQUIDACION Y EVITAR ACCIONES LEGALES';

// Calcular altura necesaria para el texto
$pdf->SetFont('Arial', '', 8);
$nb_lines = $pdf->NbLines(140, utf8_decode($relato_completo));
$altura_celda = 5 * $nb_lines;

// Si la celda se va a cortar por el final de la página, agregar nueva página
if (($y_inicial + $altura_celda) > 270) {
    $pdf->AddPage();
    $y_inicial = $pdf->GetY();
    $x_inicial = 60; // Resetear X después del encabezado
    
    // Redibujar el label en la nueva página
    $pdf->SetFillColor(245, 245, 245);
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Cell(50, $altura_celda, utf8_decode('Relato de los Hechos:'), 'LTRB', 0, 'L', true);
    $pdf->SetXY($x_inicial, $y_inicial);
} else {
    // Dibujar borde izquierdo y bottom de la celda label
    $pdf->SetXY(10, $y_inicial);
    $pdf->Cell(50, $altura_celda, '', 'LRB', 0);
    $pdf->SetXY($x_inicial, $y_inicial);
}

// Dibujar el MultiCell con bordes completos
$pdf->MultiCell(140, 5, utf8_decode($relato_completo), 'LTRB', 'J');
$pdf->Ln(3);

// Verificar espacio para firmas
if ($pdf->GetY() > 250) {
    $pdf->AddPage();
}
$pdf->Ln(5);

// Firmas
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, utf8_decode('TARAR/AJADOR/A DENUNCIANTE_________________________________________'), 0, 1, 'L');
$pdf->Ln(5);
$pdf->Cell(0, 6, utf8_decode('TOMADOR DE LA DENUNCIA______________________________________________'), 0, 1, 'L');

// ============================================================================
// PÁGINA 3-4: ACTA DE AUDIENCIA DE CONCILIACIÓN
// ============================================================================
$pdf->tipo_documento = 'ACTA';
$pdf->AddPage();

// Título principal
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, utf8_decode('ACTA DE AUDIENCIA DE CONCILIACIÓN'), 0, 1, 'L');
$pdf->Ln(5);

// Texto narrativo del acta (formato oficial)
$pdf->SetFont('Arial', '', 10);

$texto_acta = "En la ciudad de " . $datos_acta['ciudad'] . ", " . $datos_acta['departamento'] . " de la República del Paraguay, a los " . date('d') . " día del mes de octubre del año " . date('Y') . " siendo las " . $datos_acta['hora_acta'] . " horas, comparecen ante la DIRECCIÓN DE TRABAJO del Ministerio de Trabajo, Empleo y Seguridad Social, el el Sr/a " . $datos_acta['nombre_trabajador'] . " con C.I.Nº: " . (isset($datos_denuncia['numero_documento']) ? $datos_denuncia['numero_documento'] : 'XXXXXXX') . ", de nacionalidad PARAGUAYA, en adelante el TRABAJADOR/A; representado/a por: " . $datos_acta['nombre_abogado_trabajador'] . " con Matrícula Nº: XXXX y del EMPLEADOR/A: " . $datos_acta['empleador'] . " domiciliado en " . $datos_acta['direccion_dependencia'] . ", en adelante el/la EMPLEADOR/A Y/O RESPONSABLE ; a la AUDIENCIA DE CONCILIACIÓN LABORAL, fijada para el día de la denuncia Nº de ID 11-1-20251015, a través de la cual se reclama: " . $datos_acta['motivo_denuncia'] . ". La audiencia se desarrolla con la asistencia del Conciliador " . $datos_acta['consiliador'] . " quien ejerce el rol de tercero imparcial, facilitando de la comunicación entre las partes, quien podrá formular propuestas de solución, con el objeto de delimitar y solucionar el conflicto.";

$pdf->MultiCell(0, 5, utf8_decode($texto_acta), 0, 'J');
$pdf->Ln(5);

$texto_2 = "El CONCILIADOR/A da la bienvenida a las partes e informa las reglas a las que se ajustará el proceso conciliatorio, seguidamente explica los términos de la denuncia recepcionada por el Ministerio de Trabajo, Empleo y Seguridad Social.";

$pdf->MultiCell(0, 5, utf8_decode($texto_2), 0, 'J');
$pdf->Ln(5);

$texto_3 = "En primer lugar, cede el uso de la palabra al EMPLEADOR/A Y/O RESPONSABLE, quien manifiesta cuanto sigue:";

$pdf->MultiCell(0, 5, utf8_decode($texto_3), 0, 'J');
$pdf->Ln(3);

$pdf->SetFont('Arial', 'B', 10);
$texto_empleador = "FALTA DE LIQUIDACION POR TERMINACION DE LA RELACION LABORAL - DESPIDO INJUSTIFICADO - INDEMNIZACION POR DESPIDO INJUSTIFICADO:";
$pdf->MultiCell(0, 5, utf8_decode($texto_empleador), 0, 'J');

$pdf->SetFont('Arial', '', 10);
$texto_empleador_desc = " Que, rechazo la denuncia por no ajustarse a la verdad de los hechos, al trabajador no fue despedido, y que tampoco fui notificado para la presente audiencia, habiendo llegado a un acuerdo particular, el insiste a judiciales.-";
$pdf->MultiCell(0, 5, utf8_decode($texto_empleador_desc), 0, 'J');
$pdf->Ln(5);

$texto_4 = "Seguidamente, cede el uso de la palabra al TRABAJADOR/A, quien manifiesta cuanto sigue:";
$pdf->MultiCell(0, 5, utf8_decode($texto_4), 0, 'J');
$pdf->Ln(3);

// Continúa en página 2 del acta
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 10);
$texto_trabajador = "FALTA DE LIQUIDACION POR TERMINACION DE LA RELACION LABORAL - DESPIDO INJUSTIFICADO - INDEMNIZACION POR DESPIDO INJUSTIFICADO:";
$pdf->MultiCell(0, 5, utf8_decode($texto_trabajador), 0, 'J');

$pdf->SetFont('Arial', '', 10);
$texto_trabajador_desc = " Que, en fecha 03/10/2025 fui despedido por Naxarano Escobar y el Señor Juan Andrés Mongelos, me ratificó plenamente en todos los términos de la presente denuncia realizada ante esta autoridad administrativa del trabajo y me reservo el derecho de recurrir a la instancia judicial correspondiente. Solicito en este acto la comisión de inspectores del Departamento de Inspección y Vigilancia como también del Departamento de Higiene y Seguridad Ocupacional, en el local de la Empresa.-";
$pdf->MultiCell(0, 5, utf8_decode($texto_trabajador_desc), 0, 'J');
$pdf->Ln(10);

// Texto de cierre
$pdf->SetFont('Arial', '', 10);
$texto_cierre = "Siendo las " . $datos_acta['hora_final_de_acta'] . " hs, se da por terminada la presente audiencia de conciliación, habiendo resuelto las partes el conflicto laboral, comprometiéndose al fiel cumplimiento de los términos del acuerdo, previa lectura y ratificación del contenido del acta, firman al pie en prueba de aceptación junto al funcionario Conciliador, en tres ejemplares de un mismo tenor y a un solo efecto.";
$pdf->MultiCell(0, 5, utf8_decode($texto_cierre), 0, 'J');
$pdf->Ln(15);

// Firmas
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(60, 6, utf8_decode('TRABAJADOR/A:'), 0, 0, 'L');
$pdf->Cell(10, 6, '', 0, 0);
$pdf->Cell(0, 6, utf8_decode('REPRESENTANTE'), 0, 1, 'L');

$pdf->Cell(60, 6, '', 0, 0, 'L');
$pdf->Cell(10, 6, '', 0, 0);
$pdf->Cell(0, 6, '________________________', 0, 1, 'L');
$pdf->Ln(5);

$pdf->Cell(60, 6, utf8_decode('EMPLEADOR/A Y/O'), 0, 0, 'L');
$pdf->Cell(10, 6, '', 0, 0);
$pdf->Cell(0, 6, utf8_decode('REPRESENTANTE'), 0, 1, 'L');

$pdf->Cell(60, 6, '', 0, 0, 'L');
$pdf->Cell(10, 6, '', 0, 0);
$pdf->Cell(0, 6, '________________________', 0, 1, 'L');
$pdf->Ln(5);

$pdf->Cell(60, 6, utf8_decode('CONCILIADOR/A:'), 0, 0, 'L');
$pdf->Cell(10, 6, '', 0, 0);
$pdf->Cell(0, 6, '________________________', 0, 1, 'L');

// ============================================================================
// SALIDA DEL PDF
// ============================================================================
$nombreArchivo = 'Denuncia_Acta_' . $datos_denuncia['numero_de_denuncia'] . '_' . date('Ymd') . '.pdf';
$pdf->Output('I', $nombreArchivo); // 'I' = mostrar en navegador, 'D' = descargar

?>