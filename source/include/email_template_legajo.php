<?php

/**
 * Plantilla de Email para el legajo
 * Genera el HTML del correo electrónico del legajo
 */

function generarPlantillaLegajo($datosLegajo)
{
    // ========================================================================
    // PARTE 1: EXTRAER Y SANITIZAR DATOS
    // ========================================================================
    // htmlspecialchars() previene ataques XSS convirtiendo caracteres especiales
    $nombreFuncionario = isset($datosLegajo['nombre_funcionario']) ? htmlspecialchars($datosLegajo['nombre_funcionario']) : '';
    $motivo = isset($datosLegajo['motivo']) ? htmlspecialchars($datosLegajo['motivo']) : '';
    $leg_descripcion = isset($datosLegajo['leg_descripcion']) ? htmlspecialchars($datosLegajo['leg_descripcion']) : '';
    $dependencia = isset($datosLegajo['dependencia']) ? htmlspecialchars($datosLegajo['dependencia']) : '';
    $tipoSolicitud = $datosLegajo['tipo_solicitud'];
    $archivo = $datosLegajo['archivo'];
    $per_cod = isset($datosLegajo['per_cod']) ? htmlspecialchars($datosLegajo['per_cod']) : '';

    if ($tipoSolicitud === 'legajo') {
        $titulo = 'Archivos de Legajo';
        $encabezado = 'Notificación de archivos de legajo';
    }


    // ========================================================================
    // PARTE 3: GENERAR HTML DEL CORREO
    // ========================================================================
    $html = '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . $titulo . '</title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        
        /* Contenedor principal */
        .container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        /* Encabezado verde */
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        
        /* Contenido del correo */
        .content {
            padding: 30px;
        }
        .content p {
            color: #333333;
            line-height: 1.6;
        }
        
        /* Filas de información */
        .info-row {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eeeeee;
        }
        .info-row:last-of-type {
            border-bottom: none;
        }
        .info-label {
            font-weight: bold;
            color: #333333;
            font-size: 14px;
        }
        .info-value {
            color: #666666;
            margin-top: 5px;
            font-size: 14px;
        }
        
        /* Contenedor de botones */
        .buttons {
            text-align: center;
            margin-top: 30px;
            padding: 20px 0;
        }
        
        /* Estilos de botones */
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 0 10px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s;
        }
        .btn-aprobar {
            background-color: #4CAF50;
            color: white;
        }
        .btn-aprobar:hover {
            background-color: #45a049;
        }
        .btn-rechazar {
            background-color: #f44336;
            color: white;
        }
        .btn-rechazar:hover {
            background-color: #da190b;
        }
        
        /* Footer */
        .footer {
            background-color: #f9f9f9;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #999999;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- ENCABEZADO -->
        <div class="header">
            <h1>' . $encabezado . '</h1>
        </div>
        
        <!-- CONTENIDO -->
        <div class="content">
            <p>Se ha recibido una nueva solicitud de legajo que requiere su aprobación:</p>
            
            <!-- Información del funcionario -->
            <div class="info-row">
                <div class="info-label">Código Funcionario:</div>
                <div class="info-value">' . $per_cod . '</div>
            </div>
            <div class="info-row">
                <div class="info-label">Funcionario:</div>
                <div class="info-value">' . $nombreFuncionario . '</div>
            </div>
            
            <!-- Dependencia -->
            <div class="info-row">
                <div class="info-label">Dependencia:</div>
                <div class="info-value">' . $dependencia . '</div>
            </div>
            
            <!-- Motivo -->
            <div class="info-row">
                <div class="info-label">Motivo:</div>
                <div class="info-value">' . $motivo . '</div>
            </div>

            <!-- Observación -->
            <div class="info-row">
                <div class="info-label">Observación:</div>
                <div class="info-value">' . $leg_descripcion . '</div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <p>Este es un correo automático, por favor no responder.</p>
            <p>Sistema Informatico de Administracion del Personal (SIAP) - MTESS</p>
        </div>
    </div>
</body>
</html>';

    // ========================================================================
    // PARTE 4: RETORNAR EL HTML COMPLETO
    // ========================================================================
    return $html;
}
