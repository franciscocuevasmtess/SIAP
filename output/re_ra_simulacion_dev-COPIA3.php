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
        // Solo estos ejemplos llegan al simulador. No se leen tablas de personal ni de marcaciones.
        $casos = [
            '25sep' => [
                'fecha' => '2026-09-25',
                'dia_iso' => 5,
                'horas' => ['05:59:03', '05:59:07', '18:37:17', '18:37:20'],
                'feriados' => [],
                'referencia' => '11:37:20',
                'titulo' => 'Viernes 25 de septiembre',
                'detalle' => 'Dos marcas al comienzo y dos al final, separadas por pocos segundos.',
            ],
            '29sep' => [
                'fecha' => '2026-09-29',
                'dia_iso' => 2,
                'horas' => ['06:09:06', '06:09:09', '17:02:44', '17:02:46'],
                'feriados' => [],
                'referencia' => '10:02:46',
                'titulo' => 'Martes 29 de septiembre',
                'detalle' => 'Cuatro marcas observadas y un turno candidato de 07:00 a 15:00.',
            ],
            '28sep' => [
                'fecha' => '2026-09-28',
                'dia_iso' => 1,
                'horas' => [],
                'feriados' => [['tif_descripcion' => 'Nacional']],
                'referencia' => null,
                'titulo' => 'Lunes 28 de septiembre',
                'detalle' => 'Feriado registrado sin marcaciones. El simulador no lo clasifica como ausencia.',
            ],
            'dos' => [
                'fecha' => '2026-09-25',
                'dia_iso' => 5,
                'horas' => ['07:00:00', '16:15:00'],
                'feriados' => [],
                'referencia' => null,
                'titulo' => 'Ejemplo de dos marcaciones',
                'detalle' => 'Caso sintético para probar el tramo observado cuando hay dos marcas.',
            ],
            'tarde' => [
                'fecha' => '2026-09-25',
                'dia_iso' => 5,
                'horas' => ['07:12:00', '16:15:00'],
                'feriados' => [],
                'referencia' => null,
                'titulo' => 'Primera marca posterior al inicio del turno',
                'detalle' => 'Caso sintético: el tramo empieza a las 07:12, cuando se registró la primera marca.',
            ],
        ];
        $clave = $_GET['caso'];
        if (!is_string($clave) || !isset($casos[$clave])) {
            rrSimJson(['mensaje' => 'Elegí uno de los casos de la lista.'], 400);
        }
        $caso = $casos[$clave];
        $marcas = [];
        foreach ($caso['horas'] as $i => $hora) {
            $marcas[] = ['reg_codigo' => $i + 1, 'reg_fecha' => $caso['fecha'], 'reg_hora' => $hora];
        }
        $entrada = [
            'persona_id' => 1,
            'fecha' => $caso['fecha'],
            'marcaciones' => $marcas,
            'turnos_candidatos' => [[
                'tur_codigo' => 1,
                'tur_estado' => '1',
                'tur_entrada' => '07:00:00',
                'tur_salida' => '15:00:00'
            ]],
            'ocurrencias_candidatas' => [],
            'diagnosticos' => $marcas ? [] : ['SIN_MARCACIONES'],
            'calendario' => ['dia_iso' => $caso['dia_iso'], 'feriados_registrados' => $caso['feriados']],
        ];

        $fila = rrSimFila(DB::PrepareSQL(
            "WITH datos AS (SELECT CAST(':1' AS jsonb) AS entrada)
             SELECT siap_calculo.simular_tramo_jornada_dev(entrada, 'SOLO_DOS_MARCAS')::text AS estricto,
                    siap_calculo.simular_jornada_provisional_dev(entrada)::text AS contraste
             FROM datos WHERE current_database() = 'dbtalentos2'",
            json_encode($entrada, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        ));
        rrSimJson([
            'titulo' => $caso['titulo'],
            'detalle' => $caso['detalle'],
            'turno' => '07:00 – 15:00',
            'feriado' => !empty($caso['feriados']),
            'horas' => $caso['horas'],
            'referencia' => $caso['referencia'],
            'estricto' => json_decode($fila['estricto'], true, 512, JSON_THROW_ON_ERROR),
            'contraste' => json_decode($fila['contraste'], true, 512, JSON_THROW_ON_ERROR),
        ]);
    }
} catch (Throwable $e) {
    error_log('SIAP RE/RA simulación: ' . $e->getMessage());
    rrSimError('No se pudo abrir la simulación. Revisá la instalación y el acceso de la conexión de desarrollo.', 503, $esConsulta);
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulación de marcaciones · SIAP</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #12263d;
            --muted: #486074;
            --line: #d7e2ea;
            --teal: #006d65;
            --wash: #edf8f6;
            --paper: #fff;
            --blue: #0c2a48
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: #f2f6f9;
            color: var(--ink);
            font: 16px/1.5 system-ui, -apple-system, "Segoe UI", sans-serif
        }

        [hidden] {
            display: none !important
        }

        h1,
        h2,
        h3,
        p,
        dl,
        dd {
            margin: 0
        }

        .shell {
            width: min(1040px, 100% - 40px);
            margin-inline: auto
        }

        .hero {
            background: var(--blue);
            color: #fff;
            padding: 24px 0 30px;
            border-bottom: 5px solid #008078
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .82rem;
            font-weight: 700;
            letter-spacing: .09em;
            text-transform: uppercase
        }

        .tag {
            border: 1px solid #7597a9;
            border-radius: 20px;
            padding: 3px 9px;
            letter-spacing: .02em;
            font-size: .75rem;
            text-transform: none
        }

        h1 {
            font-size: clamp(1.9rem, 5vw, 2.8rem);
            line-height: 1.12;
            margin: 12px 0 8px
        }

        .hero p {
            color: #dbebf5;
            max-width: 62ch
        }

        main {
            padding-block: 24px 36px
        }

        .panel,
        .card {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 20px
        }

        .panel+.panel,
        section+section {
            margin-top: 16px
        }

        h2 {
            font-size: 1.16rem;
            line-height: 1.3
        }

        h3 {
            font-size: 1rem
        }

        form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: end
        }

        .field {
            flex: 1 1 16rem;
            min-width: 0
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 5px
        }

        select,
        button {
            font: inherit;
            min-height: 44px;
            border-radius: 8px
        }

        select {
            width: 100%;
            background: #fff;
            color: var(--ink);
            border: 1px solid #8197a7;
            padding: 7px 10px
        }

        button {
            border: 0;
            background: var(--teal);
            color: white;
            padding: 8px 15px;
            font-weight: 700;
            cursor: pointer
        }

        button:disabled {
            opacity: .68;
            cursor: wait
        }

        :focus-visible {
            outline: 3px solid #1374a9;
            outline-offset: 3px
        }

        .muted {
            color: var(--muted)
        }

        .note {
            margin-top: 8px
        }

        .status {
            padding: 10px 13px;
            background: #e4edf4;
            border-radius: 8px;
            margin-top: 12px
        }

        .status[data-error="true"] {
            background: #fceced;
            color: #8a1722
        }

        .summary {
            display: flex;
            align-items: start;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap
        }

        .chips {
            display: flex;
            gap: 7px;
            flex-wrap: wrap
        }

        .chip {
            background: #e5edf5;
            border-radius: 25px;
            padding: 4px 10px;
            font-size: .86rem;
            font-weight: 700
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 12px
        }

        .card {
            padding: 16px
        }

        .card.emphasis {
            background: var(--wash);
            border-color: #b6d7d2
        }

        .result-label {
            font-weight: 650;
            margin: 8px 0 12px;
            color: var(--muted)
        }

        .result-label[data-review="true"] {
            color: #86500b
        }

        .metric {
            font-size: clamp(1.5rem, 3vw, 2.1rem);
            font-weight: 750;
            line-height: 1.2;
            color: var(--blue);
            font-variant-numeric: tabular-nums
        }

        dt {
            font-size: .88rem;
            color: var(--muted)
        }

        dd+dt {
            margin-top: 10px
        }

        .reference {
            padding: 11px 13px;
            margin-top: 12px;
            border-left: 3px solid var(--teal);
            background: #f2f6f9;
            border-radius: 4px;
            font-size: .93rem
        }

        .pending {
            display: inline-block;
            background: #fff1cd;
            color: #6d4503;
            border-radius: 20px;
            padding: 3px 9px;
            margin-top: 6px;
            font-size: .8rem;
            font-weight: 700
        }

        .selection {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 7px;
            margin: 10px 0 14px;
            padding: 9px 0;
            border-block: 1px solid #b6d7d2
        }

        .selection dd {
            font-variant-numeric: tabular-nums;
            font-weight: 700
        }

        .exclusion {
            font-size: .88rem;
            margin-top: 9px
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            text-align: left
        }

        th,
        td {
            padding: 7px 9px;
            border-bottom: 1px solid var(--line)
        }

        th {
            font-size: .84rem;
            color: var(--muted)
        }

        td:last-child {
            font-variant-numeric: tabular-nums
        }

        tbody tr:last-child td {
            border-bottom: 0
        }

        @media(max-width:600px) {
            .shell {
                width: calc(100% - 24px)
            }

            .panel,
            .card {
                padding: 14px
            }

            .cards {
                grid-template-columns: 1fr
            }

            button {
                width: 100%
            }

            .hero {
                padding: 18px 0 22px
            }
        }
    </style>
</head>

<body>
    <header class="hero">
        <div class="shell">
            <div class="brand">SIAP · RE/RA <span class="tag">Desarrollo</span></div>
            <h1>Simulación de marcaciones</h1>
            <p>Probá el criterio provisional de entrada, salida e inicio del cómputo para un mismo día.</p>
        </div>
    </header>
    <main class="shell">
        <section class="panel" aria-label="Seleccionar caso">
            <form id="form-caso">
                <div class="field">
                    <label for="caso">Caso de prueba</label>
                    <select id="caso" name="caso">
                        <option value="25sep">25/09/2026 · Cuatro marcaciones</option>
                        <option value="29sep">29/09/2026 · Cuatro marcaciones</option>
                        <option value="28sep">28/09/2026 · Feriado sin marcaciones</option>
                        <option value="dos">Ejemplo sintético · Dos marcaciones</option>
                        <option value="tarde">Ejemplo sintético · Primera marca a las 07:12</option>
                    </select>
                </div>
                <button id="consultar" type="submit">Ver simulación</button>
            </form>
            <p class="muted note">
                Ejemplos sin identificación personal. El tiempo mostrado es de prueba y no se reconoce como RE/RA.
            </p>
            <p id="estado" class="status" role="status" aria-live="polite" hidden></p>
        </section>
        <section id="resultado" class="panel" aria-labelledby="caso-titulo" hidden>
            <div class="summary">
                <div>
                    <h2 id="caso-titulo"></h2>
                    <p id="caso-detalle" class="muted note"></p>
                </div>
                <div class="chips">
                    <span class="chip" id="cantidad"></span>
                    <span class="chip" id="turno"></span>
                    <span id="feriado" class="chip" hidden>Feriado</span>
                </div>
            </div>
            <div class="cards">
                <article class="card">
                    <h3>Modo estricto</h3>
                    <p id="estado-estricto" class="result-label"></p>
                    <dl>
                        <dt>Tiempo entre las dos marcas</dt>
                        <dd id="tramo-estricto" class="metric"></dd>
                    </dl>
                </article>
                <article class="card emphasis">
                    <h3>Criterio provisional</h3>
                    <span class="pending">Pendiente de validación por RRHH</span>
                    <p id="estado-contraste" class="result-label"></p>
                    <dl id="seleccion" class="selection" hidden>
                        <div>
                            <dt>Entrada observada</dt>
                            <dd id="marca-entrada"></dd>
                        </div>
                        <div>
                            <dt>Salida observada</dt>
                            <dd id="marca-salida"></dd>
                        </div>
                        <div>
                            <dt>Inicio del cómputo</dt>
                            <dd id="inicio-computo"></dd>
                        </div>
                    </dl>
                    <dl>
                        <dt>Tiempo entre extremos</dt>
                        <dd id="tramo-extremos" class="metric"></dd>
                        <dt>Duración provisional</dt>
                        <dd id="tramo-turno" class="metric"></dd>
                    </dl>
                    <p id="tiempo-excluido" class="muted exclusion" hidden></p>
                </article>
            </div>
            <p id="referencia" class="reference" hidden></p>
        </section>
        <section id="marcaciones" class="panel" aria-labelledby="marcas-titulo" hidden>
            <h2 id="marcas-titulo">Marcaciones del caso</h2>
            <p id="sin-marcas" class="muted note" hidden>No hay marcaciones en este ejemplo.</p>
            <table id="tabla-marcas" hidden>
                <thead>
                    <tr>
                        <th scope="col">Orden</th>
                        <th scope="col">Hora observada</th>
                        <th scope="col">Uso en el criterio provisional</th>
                    </tr>
                </thead>
                <tbody id="filas-marcas"></tbody>
            </table>
        </section>
        <noscript>
            <p class="panel">Activá JavaScript para usar el selector de casos.</p>
        </noscript>
    </main>
    <script>
        (() => {
            'use strict';
            const porId = id => document.getElementById(id);
            const texto = (id, valor) => {
                porId(id).textContent = valor;
            };
            const etiquetas = {
                SIN_MARCACIONES: 'Sin marcaciones',
                MARCA_UNICA: 'Una sola marca',
                REVISAR_MULTIPLES_MARCAS: 'Revisar: hay más de dos marcas',
                TRAMO_ENTRE_DOS_MARCAS: 'Dos marcas utilizables para el contraste',
                TRAMO_ENTRE_EXTREMOS: 'Contraste disponible',
                REVISAR_HORAS: 'Revisar horas faltantes o inválidas',
                REVISAR_IDENTIFICADORES: 'Revisar la identificación de las marcas',
                REVISAR_FECHA_DE_MARCA: 'Revisar la fecha de las marcas',
                REVISAR_CRUCE_MEDIANOCHE: 'Revisar cruce de medianoche',
                REVISAR_MARCAS_COINCIDENTES: 'Revisar marcas con la misma hora'
            };
            const motivosRevision = {
                FERIADO: 'Revisar: hay marcas en un feriado',
                FIN_DE_SEMANA: 'Revisar: fin de semana',
                OCURRENCIA_REGISTRADA: 'Revisar: hay una ocurrencia registrada',
                TURNO_NO_APTO: 'Revisar: falta un único turno válido para este día',
                SIN_TRAMO_DESDE_INICIO_PROGRAMADO: 'Revisar: no hay tramo posterior al inicio programado'
            };
            const estado = porId('estado');
            const boton = porId('consultar');

            function duracion(segundos) {
                if (!Number.isFinite(segundos) || segundos < 0) return '—';
                const total = Math.round(segundos * 1000000);
                const enteros = Math.floor(total / 1000000);
                const resto = total % 1000000;
                const base = [Math.floor(enteros / 3600), Math.floor(enteros / 60) % 60, enteros % 60]
                    .map(n => String(n).padStart(2, '0')).join(':');
                return resto ? base + '.' + String(resto).padStart(6, '0').replace(/0+$/, '') : base;
            }

            function resultado(datos) {
                const {
                    estricto,
                    contraste,
                    horas
                } = datos;
                const provisional = contraste.provisional;
                const calculado = provisional.resultado === 'TRAMO_PROVISIONAL';
                texto('caso-titulo', datos.titulo);
                texto('caso-detalle', datos.detalle);
                texto('cantidad', horas.length + (horas.length === 1 ? ' marca' : ' marcas'));
                texto('turno', 'Turno candidato: ' + datos.turno);
                porId('feriado').hidden = !datos.feriado;
                texto('estado-estricto', etiquetas[estricto.estado] ?? 'Revisar este día');
                porId('estado-estricto').dataset.review = String(estricto.estado.startsWith('REVISAR_'));
                const etiqueta = calculado ? (provisional.motivo === 'INICIO_PROGRAMADO' ?
                        'Se toma el inicio programado porque la entrada fue anterior.' :
                        'Se toma la primera marca como inicio.') :
                    motivosRevision[provisional.motivo] ?? etiquetas[provisional.motivo] ?? 'Revisar este día';
                texto('estado-contraste', etiqueta);
                porId('estado-contraste').dataset.review = String(provisional.resultado === 'REVISAR');
                porId('seleccion').hidden = !calculado;
                texto('marca-entrada', calculado ? contraste.primera_marca_hora : '');
                texto('marca-salida', calculado ? contraste.ultima_marca_hora : '');
                texto('inicio-computo', calculado ? provisional.inicio_computo_hora : '');
                texto('tramo-estricto', duracion(estricto.tramo_observado_seg));
                texto('tramo-extremos', duracion(contraste.tramo_observado_seg));
                const desdeTurno = duracion(provisional.duracion_seg);
                texto('tramo-turno', desdeTurno);
                const exclusiones = [];
                if (provisional.tiempo_previo_excluido_seg > 0) {
                    exclusiones.push(duracion(provisional.tiempo_previo_excluido_seg) + ' antes del turno, fuera del cómputo.');
                }
                if (provisional.marcas_intermedias_no_usadas > 0) {
                    exclusiones.push('Las marcas intermedias se conservan para revisión.');
                }
                porId('tiempo-excluido').hidden = exclusiones.length === 0;
                texto('tiempo-excluido', exclusiones.join(' '));
                const ref = porId('referencia');
                ref.hidden = datos.referencia === null;
                ref.textContent = datos.referencia === null ? '' : 'Informe original: ' + datos.referencia +
                    (desdeTurno === datos.referencia ? ' · Coincide con la duración provisional de este caso.' : '');

                const filas = horas.map((hora, i) => {
                    const fila = document.createElement('tr');
                    fila.insertCell().textContent = String(i + 1);
                    fila.insertCell().textContent = hora;
                    fila.insertCell().textContent = !calculado ? 'Sin selección' :
                        i + 1 === contraste.primera_marca_id ? 'Entrada observada' :
                        i + 1 === contraste.ultima_marca_id ? 'Salida observada' : 'Intermedia, conservada';
                    return fila;
                });
                porId('filas-marcas').replaceChildren(...filas);
                porId('tabla-marcas').hidden = horas.length === 0;
                porId('sin-marcas').hidden = horas.length !== 0;
                porId('resultado').hidden = porId('marcaciones').hidden = false;
            }

            async function consultar() {
                if (boton.disabled) return;
                boton.disabled = true;
                porId('resultado').hidden = porId('marcaciones').hidden = true;
                estado.hidden = false;
                estado.dataset.error = 'false';
                estado.textContent = 'Consultando el caso…';
                try {
                    const url = new URL(window.location.pathname, window.location.origin);
                    url.searchParams.set('caso', porId('caso').value);
                    const res = await fetch(url, {
                        cache: 'no-store',
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    const datos = await res.json();
                    if (!res.ok) throw new Error(datos.mensaje || 'No se pudo consultar el caso.');
                    resultado(datos);
                    estado.hidden = true;
                } catch (e) {
                    estado.dataset.error = 'true';
                    estado.textContent = e instanceof Error && !(e instanceof SyntaxError) ? e.message : 'La consulta no devolvió un resultado válido.';
                } finally {
                    boton.disabled = false;
                }
            }

            porId('form-caso').addEventListener('submit', e => {
                e.preventDefault();
                consultar();
            });
            consultar();
        })();
    </script>
</body>

</html>