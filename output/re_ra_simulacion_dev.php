<?php
require_once __DIR__ . '/include/dbcommon.php';

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
$esConsulta = array_key_exists('caso', $_GET);

function rrSimJson(array $respuesta, int $estado = 200): void
{
    http_response_code($estado);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($respuesta, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function rrSimError(string $mensaje, int $estado, bool $esConsulta): void
{
    if ($esConsulta) {
        rrSimJson(['mensaje' => $mensaje], $estado);
    }
    http_response_code($estado);
    header('Content-Type: text/plain; charset=UTF-8');
    echo $mensaje;
    exit;
}

function rrSimFila(string $sql): array
{
    $rs = DB::Query($sql);
    if (!is_object($rs)) {
        error_log('SIAP RE/RA simulación: ' . DB::LastError());
        throw new RuntimeException('La consulta de simulación no se pudo completar.');
    }
    $fila = $rs->fetchAssoc();
    if (!is_array($fila)) {
        throw new RuntimeException('La consulta de simulación no devolvió una fila.');
    }
    return $fila;
}

function rrParseHms(string $texto, int $minSeg, int $maxSeg, string $etiqueta): int
{
    if (!preg_match('/^([0-9]{1,3}):([0-5][0-9]):([0-5][0-9])$/D', trim($texto), $p)) {
        throw new InvalidArgumentException($etiqueta . ': ingresá el formato HH:MM:SS.');
    }
    $seg = (int)$p[1] * 3600 + (int)$p[2] * 60 + (int)$p[3];
    if ($seg < $minSeg || $seg > $maxSeg) {
        throw new InvalidArgumentException($etiqueta . ': valor fuera del rango permitido.');
    }
    return $seg;
}

if (!Security::hasLogin() || !Security::isLoggedIn()) {
    if ($esConsulta) {
        rrSimJson(['mensaje' => 'Volvé a iniciar sesión en SIAP.'], 401);
    }
    header('Location: login.php');
    exit;
}

$permisos = Security::getPermissions('siap_calculo.version_reglas');
if (empty($permisos['S'])) {
    rrSimError('Tu usuario no tiene permiso para consultar el módulo RE/RA.', 403, $esConsulta);
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    rrSimError('Esta pantalla admite consultas de solo lectura.', 405, $esConsulta);
}

try {
    $entorno = rrSimFila('SELECT current_database() AS base');
    if (($entorno['base'] ?? '') !== 'dbtalentos2') {
        rrSimError('La simulación está disponible únicamente en el SIAP de desarrollo.', 403, $esConsulta);
    }

    if ($esConsulta) {
        $casos = [
            '25sep' => [
                'fecha' => '2026-09-25', 'dia_iso' => 5,
                'tur_entrada' => '07:00:00', 'tur_salida' => '15:00:00',
                'horas' => ['05:59:03', '05:59:07', '18:37:17', '18:37:20'],
                'ocurrencias' => [], 'deuda_pendiente_seg' => 0,
                'margen_sem_def' => '00:41:42', 'margen_mes_def' => '01:23:24',
                'feriados' => [], 'referencia' => '11:37:20 (Sistema anterior duplicaba 00:41:42 en RE y RA)',
                'titulo' => 'Caso R2 · Viernes 25 de septiembre (Cruce de tope semanal)',
                'detalle' => 'Quedan 00:41:42 de margen semanal RE: se asignan a RE y solo el remanente (02:55:38) pasa a RA80.',
            ],
            '29sep' => [
                'fecha' => '2026-09-29', 'dia_iso' => 2,
                'tur_entrada' => '07:00:00', 'tur_salida' => '15:00:00',
                'horas' => ['06:09:06', '06:09:09', '17:02:44', '17:02:46'],
                'ocurrencias' => [], 'deuda_pendiente_seg' => 0,
                'margen_sem_def' => '08:00:00', 'margen_mes_def' => '00:41:42',
                'feriados' => [], 'referencia' => '10:02:46 (Sistema anterior superaba el tope mensual de 32:00:00)',
                'titulo' => 'Caso R2 · Martes 29 de septiembre (Cruce de tope mensual)',
                'detalle' => 'Con 31:18:18 acumuladas en el mes, solo 00:41:42 caben en RE y 01:21:04 pasan a RA80.',
            ],
            'r1_25sep' => [
                'fecha' => '2026-09-25', 'dia_iso' => 5,
                'tur_entrada' => '07:00:00', 'tur_salida' => '15:00:00',
                'horas' => ['06:58:51', '17:07:17'],
                'ocurrencias' => [], 'deuda_pendiente_seg' => 0,
                'margen_sem_def' => '00:00:00', 'margen_mes_def' => '06:00:00',
                'feriados' => [], 'referencia' => '10:07:17 (Sistema anterior devolvía RE 02:00:00 + RA 02:07:17)',
                'titulo' => 'Caso R1 · Viernes 25 de septiembre (Tope semanal 08:00:00 agotado)',
                'detalle' => 'Con 8 h semanales de RE ya cumplidas de lunes a jueves, el viernes RE queda en 00:00:00 y 02:07:17 van a RA80.',
            ],
            'r3_25sep' => [
                'fecha' => '2026-09-25', 'dia_iso' => 5,
                'tur_entrada' => '07:00:00', 'tur_salida' => '15:00:00',
                'horas' => ['07:20:26', '16:21:35'],
                'ocurrencias' => [[
                    'ocu_cod' => 22417, 'ocu_tipo' => 29,
                    'ocu_hora_desde' => '07:00:00', 'ocu_hora_hasta' => '07:20:00',
                    'ocu_compensar' => 1, 'ocu_horas_compensacion' => '00:20:00',
                ]],
                'deuda_pendiente_seg' => 0,
                'margen_sem_def' => '02:00:00', 'margen_mes_def' => '15:00:00',
                'feriados' => [], 'referencia' => '09:01:09 (Permiso tipo 29 de 07:00 a 07:20 con 20 min a compensar)',
                'titulo' => 'Caso R3 · Llegada tardía justificada a compensar en el día (Res. N.º 61)',
                'detalle' => 'Compensa 00:20:00 después de las 15:00 sin descontarlos dos veces; quedan 01:01:09 elegibles para RE.',
            ],
            'r4_22sep' => [
                'fecha' => '2026-09-22', 'dia_iso' => 2,
                'tur_entrada' => '08:00:00', 'tur_salida' => '16:00:00',
                'horas' => ['08:43:17', '20:10:25'],
                'ocurrencias' => [[
                    'ocu_cod' => 22429, 'ocu_tipo' => 10,
                    'ocu_hora_desde' => '08:00:00', 'ocu_hora_hasta' => '08:43:00',
                    'ocu_compensar' => 0, 'ocu_horas_compensacion' => '00:00:00',
                ]],
                'deuda_pendiente_seg' => 2732,
                'margen_sem_def' => '08:00:00', 'margen_mes_def' => '32:00:00',
                'feriados' => [], 'referencia' => '12:10:25 (Sistema anterior daba RE 0, RA 0 y RA80 negativo -00:10:26)',
                'titulo' => 'Caso R4 · Comisión matutina + saldo de deuda anterior (00:45:32)',
                'detalle' => 'La comisión cubre 08:00–08:43; de las 04:10:25 extra se saldan 00:45:32 de deuda y quedan 02:00:00 RE + 01:24:53 RA.',
            ],
            'r5_16sep' => [
                'fecha' => '2026-09-16', 'dia_iso' => 3,
                'tur_entrada' => '07:00:00', 'tur_salida' => '15:00:00',
                'horas' => ['06:54:50', '20:54:23'],
                'ocurrencias' => [], 'deuda_pendiente_seg' => 0,
                'margen_sem_def' => '04:00:00', 'margen_mes_def' => '16:00:00',
                'feriados' => [], 'referencia' => '13:54:23 (Sistema anterior cortaba a las 19:59:59 dando RA80 02:59:59)',
                'titulo' => 'Caso R5 · Frontera nocturna a las 20:00:00',
                'detalle' => 'De 15:00 a 20:54:23 (05:54:23 extra): 02:00:00 van a RE, 03:00:00 a RA80 (17:00–20:00) y 00:54:23 a RA100.',
            ],
            '28sep' => [
                'fecha' => '2026-09-28', 'dia_iso' => 1,
                'tur_entrada' => '07:00:00', 'tur_salida' => '15:00:00',
                'horas' => [], 'ocurrencias' => [], 'deuda_pendiente_seg' => 0,
                'margen_sem_def' => '08:00:00', 'margen_mes_def' => '32:00:00',
                'feriados' => [['tif_descripcion' => 'Nacional']], 'referencia' => null,
                'titulo' => 'Lunes 28 de septiembre · Feriado sin marcaciones',
                'detalle' => 'Feriado registrado sin marcaciones. El simulador no lo clasifica como ausencia.',
            ],
            'exacto' => [
                'fecha' => '2026-09-25', 'dia_iso' => 5,
                'tur_entrada' => '07:00:00', 'tur_salida' => '15:00:00',
                'horas' => ['07:00:00', '16:00:00'],
                'ocurrencias' => [], 'deuda_pendiente_seg' => 0,
                'margen_sem_def' => '08:00:00', 'margen_mes_def' => '32:00:00',
                'feriados' => [], 'referencia' => null,
                'titulo' => 'Una hora exacta después del turno',
                'detalle' => 'Caso sintético para comparar qué sucede al igualar el mínimo de prueba.',
            ],
        ];

        $clave = $_GET['caso'];
        if (!is_string($clave) || !isset($casos[$clave])) {
            rrSimJson(['mensaje' => 'Elegí uno de los casos de la lista.'], 400);
        }
        $caso = $casos[$clave];

        try {
            $minimoSeg = rrParseHms((string)($_GET['minimo'] ?? '01:00:00'), 1, 86400, 'Mínimo de prueba');
            $margenDiarioSeg = rrParseHms((string)($_GET['margen_diario'] ?? '02:00:00'), 0, 86400, 'Margen diario RE');
            $margenSemanalSeg = rrParseHms((string)($_GET['margen_semanal'] ?? $caso['margen_sem_def']), 0, 360000, 'Margen semanal RE');
            $margenMensualSeg = rrParseHms((string)($_GET['margen_mensual'] ?? $caso['margen_mes_def']), 0, 720000, 'Margen mensual RE');
        } catch (InvalidArgumentException $e) {
            rrSimJson(['mensaje' => $e->getMessage()], 400);
        }

        $igualdad = $_GET['igualdad'] ?? 'incluye';
        if (!in_array($igualdad, ['incluye', 'supera'], true)) {
            rrSimJson(['mensaje' => 'Elegí cómo tratar la igualdad del mínimo.'], 400);
        }

        $corte = (string)($_GET['corte'] ?? '20:00:00');
        if (preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/D', $corte)) {
            $corte .= ':00';
        }
        if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/D', $corte)) {
            rrSimJson(['mensaje' => 'Ingresá una hora de corte nocturno válida (ej. 20:00:00).'], 400);
        }

        $marcas = [];
        foreach ($caso['horas'] as $i => $hora) {
            $marcas[] = ['reg_codigo' => $i + 1, 'reg_fecha' => $caso['fecha'], 'reg_hora' => $hora];
        }
        $entrada = [
            'persona_id' => 1,
            'fecha' => $caso['fecha'],
            'deuda_pendiente_seg' => $caso['deuda_pendiente_seg'],
            'marcaciones' => $marcas,
            'turnos_candidatos' => [[
                'tur_codigo' => 1, 'tur_tipo' => 1, 'tur_estado' => '1',
                'tur_entrada' => $caso['tur_entrada'], 'tur_salida' => $caso['tur_salida'],
                'tur_tolerancia' => 1,
            ]],
            'ocurrencias_candidatas' => $caso['ocurrencias'],
            'diagnosticos' => $marcas ? [] : ['SIN_MARCACIONES'],
            'calendario' => ['dia_iso' => $caso['dia_iso'], 'feriados_registrados' => $caso['feriados']],
        ];

        $fila = rrSimFila(DB::PrepareSQL(
            "WITH datos AS (SELECT CAST(':1' AS jsonb) AS entrada)
             SELECT siap_calculo.simular_tramo_jornada_dev(entrada, 'SOLO_DOS_MARCAS')::text AS estricto,
                    siap_calculo.simular_caso_completo_dev(
                        entrada,
                        CAST(':2' AS integer),
                        CAST(':3' AS boolean),
                        CAST(':4' AS integer),
                        CAST(':5' AS integer),
                        CAST(':6' AS integer),
                        CAST(':7' AS time)
                    )::text AS contraste
             FROM datos WHERE current_database() = 'dbtalentos2'",
            json_encode($entrada, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            $minimoSeg,
            $igualdad === 'incluye' ? 'true' : 'false',
            $margenDiarioSeg,
            $margenSemanalSeg,
            $margenMensualSeg,
            $corte
        ));

        rrSimJson([
            'titulo' => $caso['titulo'],
            'detalle' => $caso['detalle'],
            'turno' => substr($caso['tur_entrada'], 0, 5) . ' – ' . substr($caso['tur_salida'], 0, 5),
            'feriado' => !empty($caso['feriados']),
            'horas' => $caso['horas'],
            'referencia' => $caso['referencia'],
            'margen_sem_def' => $caso['margen_sem_def'],
            'margen_mes_def' => $caso['margen_mes_def'],
            'estricto' => json_decode($fila['estricto'], true, 512, JSON_THROW_ON_ERROR),
            'contraste' => json_decode($fila['contraste'], true, 512, JSON_THROW_ON_ERROR),
        ]);
    }
} catch (Throwable $e) {
    error_log('SIAP RE/RA simulación: ' . $e->getMessage());
    rrSimError('No se pudo abrir la simulación. Revisá la instalación del Script 27 en dbtalentos2.', 503, $esConsulta);
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Simulación RE/RA · SIAP</title>
        <style>
        :root{color-scheme:light;--ink:#12263d;--muted:#486074;--line:#d7e2ea;--teal:#006d65;--wash:#edf8f6;--paper:#fff;--blue:#0c2a48}
        *{box-sizing:border-box}body{margin:0;background:#f2f6f9;color:var(--ink);font:16px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif}[hidden]{display:none!important}
        h1,h2,h3,p,dl,dd{margin:0}.shell{width:min(1080px,100% - 40px);margin-inline:auto}.hero{background:var(--blue);color:#fff;padding:24px 0 30px;border-bottom:5px solid #008078}
        .brand{display:flex;align-items:center;gap:10px;font-size:.82rem;font-weight:700;letter-spacing:.09em;text-transform:uppercase}.tag{border:1px solid #7597a9;border-radius:20px;padding:3px 9px;letter-spacing:.02em;font-size:.75rem;text-transform:none}
        h1{font-size:clamp(1.85rem,4.5vw,2.6rem);line-height:1.12;margin:12px 0 8px}.hero p{color:#dbebf5;max-width:68ch}
        main{padding-block:24px 36px}.panel,.card{background:var(--paper);border:1px solid var(--line);border-radius:14px;padding:20px}.panel+.panel,section+section{margin-top:16px}h2{font-size:1.16rem;line-height:1.3}h3{font-size:1rem}
        form{display:grid;grid-template-columns:repeat(auto-fit,minmax(13.5rem,1fr));gap:10px;align-items:end}.field-wide{grid-column:1 / -1}label{display:block;font-weight:700;margin-bottom:5px;font-size:.92rem}input,select,button{font:inherit;min-height:42px;border-radius:8px}input,select{width:100%;background:#fff;color:var(--ink);border:1px solid #8197a7;padding:7px 10px}button{border:0;background:var(--teal);color:white;padding:8px 16px;font-weight:700;cursor:pointer}button:disabled{opacity:.68;cursor:wait}:focus-visible{outline:3px solid #1374a9;outline-offset:3px}
        .muted{color:var(--muted)}.note{margin-top:8px}.status{padding:10px 13px;background:#e4edf4;border-radius:8px;margin-top:12px}.status[data-error="true"]{background:#fceced;color:#8a1722}
        .summary{display:flex;align-items:start;justify-content:space-between;gap:14px;flex-wrap:wrap}.chips{display:flex;gap:7px;flex-wrap:wrap}.chip{background:#e5edf5;border-radius:25px;padding:4px 10px;font-size:.86rem;font-weight:700}
        .cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:12px}.cards-4{display:grid;grid-template-columns:repeat(auto-fit,minmax(12rem,1fr));gap:12px;margin-top:12px}.card{padding:16px}.card.emphasis{background:var(--wash);border-color:#b6d7d2}.result-label{font-weight:650;margin:8px 0 12px;color:var(--muted)}.result-label[data-review="true"]{color:#86500b}
        .metric{font-size:clamp(1.45rem,2.6vw,1.95rem);font-weight:750;line-height:1.2;color:var(--blue);font-variant-numeric:tabular-nums}dt{font-size:.88rem;color:var(--muted)}dd+dt{margin-top:10px}.reference{padding:11px 13px;margin-top:12px;border-left:3px solid var(--teal);background:#f2f6f9;border-radius:4px;font-size:.93rem}
        .pending{display:inline-block;background:#fff1cd;color:#6d4503;border-radius:20px;padding:3px 9px;margin-top:6px;font-size:.8rem;font-weight:700}.selection{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;margin:10px 0 14px;padding:9px 0;border-block:1px solid #b6d7d2}.selection.split{grid-template-columns:repeat(2,minmax(0,1fr))}.selection dd{font-variant-numeric:tabular-nums;font-weight:700}.exclusion{font-size:.88rem;margin-top:9px}
        table{width:100%;border-collapse:collapse;margin-top:8px;text-align:left}th,td{padding:7px 9px;border-bottom:1px solid var(--line)}th{font-size:.84rem;color:var(--muted)}td:last-child{font-variant-numeric:tabular-nums}tbody tr:last-child td{border-bottom:0}
        @media(max-width:650px){.shell{width:calc(100% - 24px)}.panel,.card{padding:14px}.cards{grid-template-columns:1fr}}
        </style>
    </head>
<body>
    <header class="hero">
        <div class="shell">
            <div class="brand">SIAP · RE/RA <span class="tag">Desarrollo</span></div>
            <h1>Simulación integral de marcaciones, RE y RA</h1>
            <p>Probá el desglose de jornada, compensaciones de deuda, umbral mínimo, topes de RE y frontera nocturna RA80/RA100.</p>
        </div>
    </header>
    <main class="shell">
        <section class="panel" aria-label="Seleccionar caso">
            <form id="form-caso">
                <div class="field-wide"><label for="caso">Caso de prueba (Casos reales R1–R5 y ejemplos)</label><select id="caso" name="caso">
                    <option value="25sep" data-sem="00:41:42" data-mes="01:23:24">Caso R2 · 25/09/2026 · Cruce de tope semanal (Margen 00:41:42)</option>
                    <option value="29sep" data-sem="08:00:00" data-mes="00:41:42">Caso R2 · 29/09/2026 · Cruce de tope mensual (Margen 00:41:42)</option>
                    <option value="r1_25sep" data-sem="00:00:00" data-mes="06:00:00">Caso R1 · 25/09/2026 · Tope semanal 08:00:00 agotado</option>
                    <option value="r3_25sep" data-sem="02:00:00" data-mes="15:00:00">Caso R3 · 25/09/2026 · Permiso tipo 29 (20 min compensados en el día)</option>
                    <option value="r4_22sep" data-sem="08:00:00" data-mes="32:00:00">Caso R4 · 22/09/2026 · Comisión matutina + deuda previa (00:45:32)</option>
                    <option value="r5_16sep" data-sem="04:00:00" data-mes="16:00:00">Caso R5 · 16/09/2026 · Corte nocturno 20:00:00 (RA80 y RA100)</option>
                    <option value="28sep" data-sem="08:00:00" data-mes="32:00:00">28/09/2026 · Feriado sin marcaciones</option>
                    <option value="exacto" data-sem="08:00:00" data-mes="32:00:00">Ejemplo sintético · Una hora exacta después del turno</option>
                </select></div>
                <div><label for="minimo">Mínimo extra (HH:MM:SS)</label>
                    <input id="minimo" name="minimo" value="01:00:00" maxlength="8" required></div>
                <div><label for="igualdad">Igualdad del mínimo</label>
                    <select id="igualdad" name="igualdad"><option value="incluye">Al alcanzarlo</option>
                        <option value="supera">Solo al superarlo</option></select></div>
                <div><label for="margen_diario">Margen diario RE</label>
                    <input id="margen_diario" name="margen_diario" value="02:00:00" maxlength="8" required></div>
                <div><label for="margen_semanal">Margen semanal RE</label>
                    <input id="margen_semanal" name="margen_semanal" value="00:41:42" maxlength="8" required></div>
                <div><label for="margen_mensual">Margen mensual RE</label>
                    <input id="margen_mensual" name="margen_mensual" value="01:23:24" maxlength="8" required></div>
                <div><label for="corte">Corte nocturno RA100</label>
                    <input id="corte" name="corte" value="20:00:00" maxlength="8" required></div>
                <div><button id="consultar" type="submit">Simular caso</button></div>
            </form>
            <p class="muted note">Simulación de solo lectura en <code>dbtalentos2</code>. No modifica marcaciones ni publica cierres.</p>
            <p id="estado" class="status" role="status" aria-live="polite" hidden></p>
        </section>

        <section id="resultado" class="panel" aria-labelledby="caso-titulo" hidden>
            <div class="summary">
                <div><h2 id="caso-titulo"></h2><p id="caso-detalle" class="muted note"></p></div>
                <div class="chips"><span class="chip" id="cantidad"></span><span class="chip" id="turno"></span><span id="feriado" class="chip" hidden>Feriado</span></div>
            </div>
            <div class="cards">
                <article class="card"><h3>Modo estricto (2 marcas)</h3><p id="estado-estricto" class="result-label"></p>
                    <dl><dt>Tiempo entre las dos marcas</dt><dd id="tramo-estricto" class="metric"></dd></dl>
                </article>
                <article class="card emphasis"><h3>Jornada y desglose de horario</h3>
                    <p id="estado-contraste" class="result-label"></p>
                    <dl id="seleccion" class="selection" hidden>
                        <div><dt>Entrada observada</dt><dd id="marca-entrada"></dd></div>
                        <div><dt>Salida observada</dt><dd id="marca-salida"></dd></div>
                        <div><dt>Inicio efectivo</dt><dd id="inicio-computo"></dd></div>
                    </dl>
                    <dl><dt>Horas trabajadas efectivas</dt><dd id="tramo-turno" class="metric"></dd></dl>
                    <dl id="desglose-turno" class="selection split" hidden>
                        <div><dt>Dentro del horario</dt><dd id="tramo-dentro"></dd></div>
                        <div><dt>Posterior a la salida</dt><dd id="tramo-posterior"></dd></div>
                    </dl>
                    <p id="tiempo-excluido" class="muted exclusion" hidden></p>
                </article>
            </div>
            <p id="referencia" class="reference" hidden></p>
        </section>

        <section id="distribucion" class="panel" aria-labelledby="titulo-dist" hidden>
            <h2 id="titulo-dist">Distribución simulada: Compensación, RE, RA 80 % y RA 100 %</h2>
            <p id="motivo-dist" class="muted note"></p>
            <div class="cards-4">
                <article class="card"><h3>Retraso / Deuda</h3>
                    <dl><dt>Retraso no cubierto</dt><dd id="sim-retraso" class="metric"></dd>
                        <dt>Compensado hoy</dt><dd id="sim-compensada" class="metric"></dd></dl>
                </article>
                <article class="card emphasis"><h3>RE asignada</h3>
                    <dl><dt>Remuneración Extraordinaria</dt><dd id="sim-re" class="metric"></dd>
                        <dt>Margen RE efectivo</dt><dd id="sim-margen-re" class="muted"></dd></dl>
                </article>
                <article class="card emphasis"><h3>RA total</h3>
                    <dl><dt>Remuneración Adicional</dt><dd id="sim-ra" class="metric"></dd>
                        <dt>Corte nocturno</dt><dd id="sim-corte" class="muted"></dd></dl>
                </article>
                <article class="card"><h3>Desglose RA80 / RA100</h3>
                    <dl><dt>RA 80 % (Diurno)</dt><dd id="sim-ra80" class="metric"></dd>
                        <dt>RA 100 % (Nocturno)</dt><dd id="sim-ra100" class="metric"></dd></dl>
                </article>
            </div>
        </section>

        <section id="comparacion" class="panel" aria-labelledby="titulo-comparacion" hidden>
            <h2 id="titulo-comparacion">Comparación del mínimo de tiempo adicional (post-deuda)</h2>
            <p id="estado-minimo" class="muted note"></p>
            <div class="cards">
                <article class="card"><h3>Evaluando desde el primer minuto (incluye 1.ª hora)</h3>
                    <p id="minimo-todo" class="metric note"></p></article>
                <article class="card"><h3>Evaluando solo lo que excede el mínimo</h3>
                    <p id="minimo-excedente" class="metric note"></p></article>
            </div>
        </section>

        <section id="marcaciones" class="panel" aria-labelledby="marcas-titulo" hidden>
            <h2 id="marcas-titulo">Marcaciones del caso</h2>
            <p id="sin-marcas" class="muted note" hidden>No hay marcaciones en este ejemplo.</p>
            <table id="tabla-marcas" hidden><thead><tr><th scope="col">Orden</th><th scope="col">Hora observada</th><th scope="col">Rol en la simulación</th></tr></thead><tbody id="filas-marcas"></tbody></table>
        </section>
    </main>
    <script>
        (() => {
            'use strict';
            const porId = id => document.getElementById(id);
            const texto = (id, valor) => { porId(id).textContent = valor; };
            const estado = porId('estado');
            const boton = porId('consultar');
            const selectCaso = porId('caso');

            selectCaso.addEventListener('change', () => {
                const opt = selectCaso.options[selectCaso.selectedIndex];
                if (opt.dataset.sem) porId('margen_semanal').value = opt.dataset.sem;
                if (opt.dataset.mes) porId('margen_mensual').value = opt.dataset.mes;
            });

            function duracion(segundos) {
                if (!Number.isFinite(segundos) || segundos < 0) return '—';
                const enteros = Math.round(segundos);
                return [Math.floor(enteros / 3600), Math.floor(enteros / 60) % 60, enteros % 60]
                    .map(n => String(n).padStart(2, '0')).join(':');
            }

            function resultado(datos) {
                const {estricto, contraste, horas} = datos;
                const provisional = contraste.provisional;
                const desglose = contraste.desglose;
                const minimo = contraste.comparacion_minimo_extra;
                const sim = contraste.simulacion_re_ra;
                const disponible = sim && sim.estado === 'DISPONIBLE';

                texto('caso-titulo', datos.titulo);
                texto('caso-detalle', datos.detalle);
                texto('cantidad', horas.length + (horas.length === 1 ? ' marca' : ' marcas'));
                texto('turno', 'Turno: ' + datos.turno);
                porId('feriado').hidden = !datos.feriado;

                texto('estado-estricto', estricto.estado);
                texto('tramo-estricto', duracion(estricto.tramo_observado_seg));

                texto('estado-contraste', disponible ? 'Jornada hábil evaluada (' + sim.motivo + ')' : provisional.motivo);
                porId('seleccion').hidden = !disponible;
                texto('marca-entrada', disponible ? contraste.primera_marca_hora : '—');
                texto('marca-salida', disponible ? contraste.ultima_marca_hora : '—');
                texto('inicio-computo', disponible ? duracion(sim.inicio_efectivo_seg) : '—');
                texto('tramo-turno', disponible ? duracion(sim.trabajadas_efectivas_seg) : duracion(provisional.duracion_seg));

                porId('desglose-turno').hidden = desglose.estado !== 'DISPONIBLE';
                texto('tramo-dentro', duracion(desglose.dentro_turno_seg));
                texto('tramo-posterior', duracion(desglose.posterior_turno_seg));

                const ref = porId('referencia');
                ref.hidden = datos.referencia === null;
                ref.textContent = datos.referencia === null ? '' : 'Referencia producción: ' + datos.referencia;

                texto('motivo-dist', disponible
                    ? 'Deuda del día/previa: ' + duracion(sim.deuda_total_seg) + ' · Remanente tras deuda: ' + duracion(sim.remanente_post_deuda_seg)
                    : 'No hay tramo hábil calculable para RE/RA en este caso.');
                texto('sim-retraso', disponible ? duracion(sim.retraso_seg) : '—');
                texto('sim-compensada', disponible ? duracion(sim.compensada_seg) : '—');
                texto('sim-re', disponible ? duracion(sim.re_seg) : '—');
                const limitadores = disponible && sim.topes_que_limitaron && sim.topes_que_limitaron.length
                    ? ' (Limitó: ' + sim.topes_que_limitaron.join(', ') + ')' : '';
                texto('sim-margen-re', disponible ? duracion(sim.margen_efectivo_re_seg) + limitadores : '—');
                texto('sim-ra', disponible ? duracion(sim.ra_seg) : '—');
                texto('sim-corte', disponible ? 'Corte ' + sim.corte_nocturno : '—');
                texto('sim-ra80', disponible ? duracion(sim.ra80_seg) : '—');
                texto('sim-ra100', disponible ? duracion(sim.ra100_seg) : '—');

                texto('estado-minimo', 'Mínimo configurado: ' + duracion(minimo.minimo_seg));
                texto('minimo-todo', disponible ? duracion(sim.elegible_incluyendo_primera_hora_seg) : duracion(minimo.evaluar_todo_seg));
                texto('minimo-excedente', disponible ? duracion(sim.elegible_excluyendo_primera_hora_seg) : duracion(minimo.evaluar_excedente_seg));

                const filas = horas.map((hora, i) => {
                    const fila = document.createElement('tr');
                    fila.insertCell().textContent = String(i + 1);
                    fila.insertCell().textContent = hora;
                    fila.insertCell().textContent = i === 0 ? 'Entrada observada'
                        : i === horas.length - 1 ? 'Salida observada' : 'Intermedia, conservada';
                    return fila;
                });
                porId('filas-marcas').replaceChildren(...filas);
                porId('tabla-marcas').hidden = horas.length === 0;
                porId('sin-marcas').hidden = horas.length !== 0;
                porId('resultado').hidden = porId('distribucion').hidden = porId('comparacion').hidden = porId('marcaciones').hidden = false;
            }

            async function consultar() {
                if (boton.disabled) return;
                boton.disabled = true;
                porId('resultado').hidden = porId('distribucion').hidden = porId('comparacion').hidden = porId('marcaciones').hidden = true;
                estado.hidden = false;
                estado.dataset.error = 'false';
                estado.textContent = 'Simulando el caso…';
                try {
                    const url = new URL(window.location.pathname, window.location.origin);
                    ['caso', 'minimo', 'igualdad', 'margen_diario', 'margen_semanal', 'margen_mensual', 'corte'].forEach(k => {
                        url.searchParams.set(k, porId(k).value);
                    });
                    const res = await fetch(url, {cache: 'no-store', headers: {'Accept': 'application/json'}});
                    const datos = await res.json();
                    if (!res.ok) throw new Error(datos.mensaje || 'No se pudo consultar el caso.');
                    resultado(datos);
                    estado.hidden = true;
                } catch (e) {
                    estado.dataset.error = 'true';
                    estado.textContent = e instanceof Error ? e.message : 'La consulta no devolvió un resultado válido.';
                } finally {
                    boton.disabled = false;
                }
            }

            porId('form-caso').addEventListener('submit', e => { e.preventDefault(); consultar(); });
            consultar();
        })();
    </script>
</body>
</html>