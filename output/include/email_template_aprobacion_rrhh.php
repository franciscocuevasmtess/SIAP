<?php

function generarPlantillaAprobacionRRHH($datos)
{
    $nombreFuncionario = isset($datos["nombre_funcionario"])
        ? htmlspecialchars($datos["nombre_funcionario"])
        : "";

    $perCod = isset($datos["per_cod"])
        ? htmlspecialchars($datos["per_cod"])
        : "";

    $dependencia = isset($datos["dependencia"])
        ? htmlspecialchars($datos["dependencia"])
        : "";

    $fechaDesde = isset($datos["fecha_desde"])
        ? htmlspecialchars($datos["fecha_desde"])
        : "";

    $horaDesde = isset($datos["hora_desde"])
        ? htmlspecialchars($datos["hora_desde"])
        : "";

    $fechaHasta = isset($datos["fecha_hasta"])
        ? htmlspecialchars($datos["fecha_hasta"])
        : "";

    $horaHasta = isset($datos["hora_hasta"])
        ? htmlspecialchars($datos["hora_hasta"])
        : "";

    $motivo = isset($datos["motivo"])
        ? htmlspecialchars($datos["motivo"])
        : "";


    return '<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Solicitud de Permiso Aprobada</title>
</head>
<body style="
    margin:0;
    padding:0;
    background:#f4f4f4;
    font-family:Arial,sans-serif;
">
<div style="
    max-width:600px;
    margin:30px auto;
    background:#ffffff;
    border-radius:8px;
    overflow:hidden;
">
    <div style="
        background:#198754;
        color:#ffffff;
        padding:22px;
        text-align:center;
    ">
        <h2 style="margin:0;">
            Solicitud de Permiso Aprobada
        </h2>
    </div>
    <div style="
        padding:30px;
        color:#333333;
        line-height:1.6;
    ">
        <p>
            Estimado/a
            <strong>' . $nombreFuncionario . '</strong>:
        </p>
        <div style="
            background:#d1e7dd;
            border:1px solid #badbcc;
            color:#0f5132;
            padding:16px;
            border-radius:6px;
            margin:20px 0;
        ">
            Su solicitud de permiso ha sido
            <strong>APROBADA definitivamente por Recursos Humanos</strong>.
        </div>
        <p>
            La solicitud fue procesada satisfactoriamente
            en el Sistema Informático de Administración
            del Personal (SIAP).
        </p>
        <hr style="
            border:0;
            border-top:1px solid #eeeeee;
            margin:25px 0;
        ">
        <p>
            <strong>ID Funcionario:</strong><br>
            ' . $perCod . '
        </p>
        <p>
            <strong>Funcionario:</strong><br>
            ' . $nombreFuncionario . '
        </p>
        <p>
            <strong>Dependencia:</strong><br>
            ' . $dependencia . '
        </p>
        <p>
            <strong>Desde:</strong><br>
            ' . $fechaDesde . ' ' . $horaDesde . '
        </p>
        <p>
            <strong>Hasta:</strong><br>
            ' . $fechaHasta . ' ' . $horaHasta . '
        </p>
        <p>
            <strong>Motivo:</strong><br>
            ' . $motivo . '
        </p>
    </div>
    <div style="
        background:#f9f9f9;
        padding:15px;
        text-align:center;
        color:#999999;
        font-size:12px;
    ">
        <p>
            Este es un correo automático,
            por favor no responder.
        </p>
        <p>
            Sistema Informático de Administración
            del Personal (SIAP) - MTESS
        </p>
    </div>
</div>
</body>
</html>';
}
