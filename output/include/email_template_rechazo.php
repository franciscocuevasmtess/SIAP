<?php

/**
 * Plantilla de Email para el rechazo
 * Genera el HTML del correo electrónico del rechazo
 */

function generarPlantillaRechazo($datosRechazo)
{
    // ========================================================================
    // PARTE 1: EXTRAER Y SANITIZAR DATOS
    // ========================================================================
    // htmlspecialchars() previene ataques XSS convirtiendo caracteres especiales
    $nombreFuncionario = isset($datosRechazo['nombre_funcionario']) ? htmlspecialchars($datosRechazo['nombre_funcionario']) : '';
    $motivo = isset($datosRechazo['motivo']) ? htmlspecialchars($datosRechazo['motivo']) : '';
    $rrhh_motivo_rechazo = isset($datosRechazo['rrhh_motivo_rechazo']) ? htmlspecialchars($datosRechazo['rrhh_motivo_rechazo']) : '';
    $dependencia = isset($datosRechazo['dependencia']) ? htmlspecialchars($datosRechazo['dependencia']) : '';
    $tipoSolicitud = $datosRechazo['tipo_solicitud'];
    $per_cod = isset($datosRechazo['per_cod']) ? htmlspecialchars($datosRechazo['per_cod']) : '';

    /**/
    // =============================================================
    // INFORMACIÓN PARA EL CASO DE FUNCIONARIO SIN CORREO
    // =============================================================
    // Indica si el funcionario no posee un correo institucional válido
    $sinCorreoFuncionario = isset($datosRechazo['sin_correo_funcionario'])
        ? (bool)$datosRechazo['sin_correo_funcionario']
        : false;

    // Correo que estaba registrado originalmente.
    // Puede venir vacío.
    $correoFuncionarioOriginal = isset($datosRechazo['correo_funcionario_original'])
        ? htmlspecialchars(trim((string)$datosRechazo['correo_funcionario_original']))
        : '';

    // Texto que mostraremos si no existe ningún correo registrado
    $correoFuncionarioMostrar = $correoFuncionarioOriginal !== ''
        ? $correoFuncionarioOriginal
        : 'No registrado';
    /**/








    if ($tipoSolicitud === 'rechazo_rrhh') {
        $titulo = 'Rechazo de Solicitud de Permiso';
        $encabezado = 'Notificación de rechazo de solicitud de permiso';
    }




    /**/
    // ========================================================================
    // AVISO ESPECIAL PARA GESTIÓN DE PERSONAS
    // ========================================================================
    $avisoSinCorreo = '';

    if ($sinCorreoFuncionario) {

        $avisoSinCorreo = '
            <div style="
                margin-bottom: 25px;
                padding: 18px;
                border: 1px solid #d39e00;
                background-color: #fff3cd;
                color: #856404;
                border-radius: 6px;
                line-height: 1.6;
            ">
                <div style="
                    font-size: 16px;
                    font-weight: bold;
                    margin-bottom: 10px;
                ">
                    Atención - Correo institucional no registrado
                </div>

                <div>
                    Esta notificación fue remitida a
                    <strong>Gestión de Personas</strong>
                    debido a que el funcionario
                    <strong>' . $nombreFuncionario . '</strong>
                    no posee un correo electrónico institucional válido
                    registrado en el SIAP.
                </div>

                <div style="margin-top: 12px;">
                    <strong>ID Funcionario:</strong>
                    ' . $per_cod . '
                </div>

                <div style="margin-top: 5px;">
                    <strong>Correo registrado actualmente:</strong>
                    ' . $correoFuncionarioMostrar . '
                </div>

                <div style="margin-top: 12px;">
                    Se solicita verificar y actualizar el correo electrónico
                    institucional del funcionario para que pueda recibir
                    correctamente las futuras notificaciones emitidas por el SIAP.
                </div>
            </div>';
    }

    /**/



    // ========================================================================
    // PARTE 2: GENERAR HTML DEL CORREO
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
            ' . $avisoSinCorreo . '
            <p>
                La solicitud de permiso ha sido rechazada.
                A continuación se detallan los datos correspondientes:
            </p>
            
            <!-- Información del funcionario -->
            <div class="info-row">
                <div class="info-label">ID Funcionario:</div>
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
                <div class="info-label">Motivo de Rechazo:</div>
                <div class="info-value">' . $rrhh_motivo_rechazo . '</div>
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
