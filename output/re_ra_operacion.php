<?php

/**
 * Módulo de Operación Mensual RE/RA:
 *  - Generación de ediciones mensuales (captura congelada + cálculo por vigencia)
 *  - Revisión de borradores de ejecución (totales por funcionario, resumen semanal y grilla diaria con Entrada/Salida/Observación)
 *  - Cierre de período y Rectificaciones numeradas
 *  - Consulta del Histórico Oficial (vistas siap_calculo.reporte_mensual y reporte_diario)
 *
 * @package SIAP
 * @filesource re_ra_operacion.php
 */

require_once __DIR__ . '/include/dbcommon.php';
require_once __DIR__ . '/include/re_ra_config_core.php';


/* 
 * Seguridad: Verificar sesión y usuario logueado.
 * Debe estar logueado para acceder al módulo.
*/
if (!Security::hasLogin() || !Security::isLoggedIn()) {
	header('Location: login.php');
	exit;
}

/*
 * Verifica si el usuario tiene permisos para realizar una acción específica.
 * @param string $permiso Permiso a verificar (ej.: 'E', 'R', 'P').
 * @return bool True si el usuario tiene permiso, false en caso contrario.
 */
function reRaOpPuede($permiso)
{
	$permisos = Security::getPermissions('siap_calculo.version_reglas');
	return !empty($permisos[$permiso]);
}

/*
 * Exigir que el usuario tenga permiso para acceder a la tabla.
 * */
function reRaOpExigir($permiso)
{
	if (!reRaOpPuede($permiso)) {
		throw new InvalidArgumentException('Su usuario no tiene permiso para ejecutar esta operación.');
	}
}

/*
 * Ejecuta una consulta SQL y devuelve el resultado.
 * @param string $plantilla Plantilla SQL a ejecutar.
 * @param array $argumentos Argumentos de la plantilla.
 * @return resource Resultado de la consulta.
 * */
function reRaOpQuery($plantilla, $argumentos = array())
{
	$sql = call_user_func_array(array('DB', 'PrepareSQL'), array_merge(array($plantilla), $argumentos));
	$rs = DB::Query($sql);

	if ($rs === false || $rs === null) {
		$detalleBd = (string)DB::LastError();
		
		error_log('SIAP RE/RA operación: ' . $detalleBd);
		
		if (stripos($detalleBd, 'Falta asignar una versión PUBLICADA') !== false) {
			throw new InvalidArgumentException('No hay una versión PUBLICADA con vigencia cubriendo todos los días de ese mes. Asigná una vigencia en Configuración RE/RA.');
		}

		if (stripos($detalleBd, 'no existen en el padrón') !== false) {
			throw new InvalidArgumentException('Uno o más códigos de funcionario no existen en el padrón (public.personales).');
		}

		if (stripos($detalleBd, 'La clave de solicitud ya corresponde') !== false) {
			throw new InvalidArgumentException('Esa clave de solicitud ya se utilizó para otra ejecución con datos o motivo distinto.');
		}

		if (stripos($detalleBd, 'Hay bloqueos de publicación') !== false) {
			throw new InvalidArgumentException('No se puede publicar: la edición contiene días en estado BLOQUEADO u observaciones bloqueantes.');
		}

		if (stripos($detalleBd, 'Cobertura mensual incompleta') !== false) {
			throw new InvalidArgumentException('No se puede publicar: la cobertura mensual de fuentes o resultados está incompleta.');
		}

		throw new RuntimeException('No se pudo completar la operación en la base de datos.');
	}
	return $rs;
}

/*
 * Ejecutar una transacción. 
 */
function reRaOpExec($sql)
{
	if (!DB::Exec($sql)) {
		error_log('SIAP RE/RA operación: ' . DB::LastError());
		throw new RuntimeException('No se pudo completar la transacción.');
	}
}

/*
 * Convierte el resultado de una consulta en un array de filas.
 * @param resource $rs Resultado de la consulta.
 * @return array Array de filas.
 */
function reRaOpFilas($rs)
{
	$filas = array();
	while ($fila = $rs->fetchAssoc()) {
		$filas[] = $fila;
	}
	return $filas;
}

/*
 * Escapa un valor para su uso en HTML.
 * @param string $valor Valor a escapar.
 * @return string Valor escapado.
 */
function reRaOpEsc($valor)
{
	return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/*
 * Formatea la duración en segundos a un formato legible.
 * @param int $segundos Duración en segundos.
 * @return string Duración en formato legible.
 */
function reRaOpDur($segundos)
{
	if ($segundos === null || $segundos === '') {
		return '—';
	}

	return reRaMostrarDuracion($segundos); // Se llama a la función que esta en re_ra_operacion.php
}

/*
 * Parsea un valor de fecha en formato AAAA-MM-DD.
 * @param string $valor Valor a parsear.
 * @return string Fecha en formato AAAA-MM-DD.
 */
function reRaOpParseMes($valor)
{
	$texto = reRaTexto($valor, 'Período (Mes)', 10);
	
	if (preg_match('/^([0-9]{4})-(0[1-9]|1[0-2])$/D', $texto, $m)) {
		return $m[1] . '-' . $m[2] . '-01';
	}

	if (preg_match('/^([0-9]{4})-(0[1-9]|1[0-2])-01$/D', $texto)) {
		return $texto;
	}

	throw new InvalidArgumentException('Seleccione un mes válido (AAAA-MM).');
}

/*
 * Parsea un valor de personas en formato AAAA-MM-DD.
 * @param string $valor Valor a parsear.
 * @return string Fecha en formato AAAA-MM-DD.
 */
function reRaOpParsePersonas($valor)
{
	$texto = reRaTexto($valor, 'Códigos de funcionarios', 2000);
	$partes = preg_split('/[\s,;]+/', $texto, -1, PREG_SPLIT_NO_EMPTY);
	$unicos = array();
	
	foreach ($partes as $p) {
		if (!preg_match('/^[1-9][0-9]{0,9}$/D', $p)) {
			throw new InvalidArgumentException('Código de funcionario inválido: ' . $p . '. Ingrese números separados por coma (ej.: 12, 17, 373).');
		}
		$unicos[(int)$p] = (int)$p;
	}
	
	if (count($unicos) === 0) {
		throw new InvalidArgumentException('Ingrese al menos un código de funcionario.');
	}
	
	ksort($unicos);
	
	return '{' . implode(',', array_values($unicos)) . '}';
}

/*
 * Verifica si el usuario tiene permisos para realizar una acción específica.
 * @param string $permiso Permiso a verificar (ej.: 'E', 'R', 'P').
 * @return bool True si el usuario tiene permiso, false en caso contrario.
 */
if (!reRaOpPuede('S')) {
	http_response_code(403);
	exit('Acceso no habilitado. Solicite permisos del módulo RE/RA.');
}

// Establecer conexión a la base de datos.
DB::SetConnection(DB::ConnectionByTable('siap_calculo.version_reglas'));

// Token CSRF para seguridad.
if (empty($_SESSION['re_ra_op_csrf'])) {
	$_SESSION['re_ra_op_csrf'] = bin2hex(random_bytes(32));
}

$csrf = $_SESSION['re_ra_op_csrf'];

$mensaje = isset($_SESSION['re_ra_op_flash']) ? $_SESSION['re_ra_op_flash'] : '';
unset($_SESSION['re_ra_op_flash']);
$error = '';

$ejecucionId = null;
$personaFiltro = null;

try {
	// Verifica que la operación esté habilitada en el entorno correcto.
	$entorno = reRaOpQuery('SELECT current_database() AS base')->fetchAssoc();

	// Si no está en el entorno correcto, muestra un mensaje de error.
	if (!$entorno || ($entorno['base'] ?? '') !== 'dbtalentos2') {
		http_response_code(403);
		exit('La operación de prueba está habilitada únicamente en dbtalentos2.');
	}

	// Si se está filtrando por ejecución, obtiene el ID de la ejecución.
	if (isset($_GET['ejecucion']) && $_GET['ejecucion'] !== '') {
		$ejecucionId = reRaId($_GET['ejecucion']);
	}

	// Si se está filtrando por persona, obtiene el ID de la persona.
	if (isset($_GET['persona']) && $_GET['persona'] !== '') {
		$personaFiltro = reRaId($_GET['persona']);
	}

	// Maneja las solicitudes POST.
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$iniciada = false;
		try {
			// Valida el token CSRF.
			if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals($csrf, $_POST['csrf'])) {
				throw new InvalidArgumentException('La sesión del formulario venció. Recargue la página.');
			}

			$accion = reRaTexto(isset($_POST['accion']) ? $_POST['accion'] : '', 'Acción', 30);
			$actor = reRaTexto(Security::getUserName(), 'Usuario de sesión', 200);

			if ($accion === 'generar') {
				/*
				 * Valida que el usuario tenga permisos de Editor.
				 * Parsea el mes, las personas y el motivo.
				 * Genera una clave única para la ejecución.
				 * Inicia una transacción.
				 * Establece el actor.
				 * 
				 */
				reRaOpExigir('E');
				$mesFecha = reRaOpParseMes(isset($_POST['mes']) ? $_POST['mes'] : '');
				$personasPg = reRaOpParsePersonas(isset($_POST['personas']) ? $_POST['personas'] : '');
				$motivo = reRaTexto(isset($_POST['motivo']) ? $_POST['motivo'] : '', 'Motivo de la ejecución', 1000);
				$clave = 'OP_' . str_replace('-', '', substr($mesFecha, 0, 7)) . '_' . date('Ymd_His') . '_' . substr(bin2hex(random_bytes(3)), 0, 6);

				reRaOpExec('BEGIN ISOLATION LEVEL REPEATABLE READ');
				$iniciada = true;
				reRaOpQuery("SELECT set_config('siap.actor', ':1', true)", array($actor));

				$resGen = reRaOpQuery(
					"SELECT * FROM siap_calculo.generar_edicion_mensual_dev(':1'::date, ':2'::integer[], ':3', ':4')",
					array($mesFecha, $personasPg, $clave, $motivo)
				)->fetchAssoc();

				reRaOpExec('COMMIT');
				$iniciada = false;

				$nuevoId = reRaId($resGen['ejecucion_id']);
				$etiquetaCap = ($resGen['resultado_captura'] === 'EJECUCION_REUTILIZADA')
					? 'Se reutilizó la ejecución existente N.º ' . $nuevoId . '.'
					: 'Edición N.º ' . $resGen['edicion'] . ' generada y calculada (Ejecución #' . $nuevoId . ': ' . $resGen['dias_calculados'] . ' días calculados, ' . $resGen['dias_bloqueados'] . ' bloqueados, ' . $resGen['dias_sin_datos'] . ' sin datos).';

				$_SESSION['re_ra_op_flash'] = $etiquetaCap;
				header('Location: re_ra_operacion.php?ejecucion=' . rawurlencode($nuevoId) . '#revision');
				exit;
			} elseif ($accion === 'publicar') {
				reRaOpExigir('E');
				$idPub = reRaId(isset($_POST['ejecucion_id']) ? $_POST['ejecucion_id'] : '');
				$motivoPub = reRaTexto(isset($_POST['motivo']) ? $_POST['motivo'] : '', 'Motivo de cierre/rectificación', 2000);
				$refPub = reRaTexto(isset($_POST['referencia_aprobacion']) ? $_POST['referencia_aprobacion'] : '', 'Referencia de aprobación', 2000);

				reRaOpExec('BEGIN');
				$iniciada = true;
				reRaOpQuery("SELECT set_config('siap.actor', ':1', true)", array($actor));

				$resPub = reRaOpQuery(
					"SELECT * FROM siap_calculo.publicar_ejecucion_mes_dev(':1'::bigint, ':2', ':3')",
					array($idPub, $motivoPub, $refPub)
				)->fetchAssoc();

				reRaOpExec('COMMIT');
				$iniciada = false;

				$_SESSION['re_ra_op_flash'] = 'Publicación N.º ' . $resPub['numero'] . ' (' . $resPub['accion'] . ') registrada correctamente. Los reportes oficiales ahora leen esta edición.';
				header('Location: re_ra_operacion.php?ejecucion=' . rawurlencode($idPub) . '#historico');
				exit;
			} else {
				throw new InvalidArgumentException('Acción no permitida.');
			}
		} catch (Throwable $e) {
			if ($iniciada) {
				DB::Exec('ROLLBACK');
			}
			$error = $e instanceof InvalidArgumentException ? $e->getMessage()
				: 'No se pudo completar la operación. Revise el registro de errores de PHP.';
		}
	}

	$vigenciasActivas = reRaOpFilas(
		reRaOpQuery(
			"SELECT g.id, g.version_id, v.nombre AS version_nombre, g.desde, g.hasta
			FROM siap_calculo.vigencia AS g
			JOIN siap_calculo.version_reglas AS v ON v.id = g.version_id
			ORDER BY g.desde DESC, g.id DESC"
		)
	);

	$ejecuciones = reRaOpFilas(
		reRaOpQuery(
			"SELECT e.id, to_char(p.mes, 'YYYY-MM') AS mes_label, p.mes, p.estado AS estado_periodo,
			        e.edicion, e.estado AS estado_ejecucion, e.personas_esperadas,
			        array_to_string(e.personas_objetivo, ', ') AS personas_lista,
			        e.solicitada_por, e.motivo, e.iniciada_en, e.finalizada_en,
			        pub.id AS publicacion_id, pub.numero AS publicacion_numero, pub.accion AS publicacion_accion,
			        (SELECT count(*) FROM siap_calculo.resultado_dia r WHERE r.ejecucion_id = e.id AND r.estado = 'BLOQUEADO') AS dias_bloqueados,
			        (SELECT count(*) FROM siap_calculo.resultado_dia r WHERE r.ejecucion_id = e.id AND r.estado = 'CALCULADO') AS dias_calculados
			FROM siap_calculo.ejecucion AS e
			JOIN siap_calculo.periodo AS p ON p.id = e.periodo_id
			LEFT JOIN siap_calculo.publicacion AS pub ON pub.ejecucion_id = e.id
			ORDER BY e.id DESC
			LIMIT 40"
		)
	);

	if ($ejecucionId === null && count($ejecuciones) > 0) {
		$ejecucionId = reRaId($ejecuciones[0]['id']);
	}

	$ejActual = null;
	$resumenPersonas = array();
	$resumenSemanal = array();
	$personaSemanalId = null;
	$detalleDiario = array();

	if ($ejecucionId !== null) {
		$ejActual = reRaOpQuery(
			"SELECT e.id, to_char(p.mes, 'YYYY-MM') AS mes_label, p.mes, p.estado AS estado_periodo,
			        e.edicion, e.clave_solicitud, e.estado AS estado_ejecucion, e.personas_esperadas,
			        e.solicitada_por, e.motivo, e.corte_fuentes, e.finalizada_en, e.validacion_sha256,
			        pub.id AS publicacion_id, pub.numero AS publicacion_numero, pub.accion AS publicacion_accion,
			        pub.referencia_aprobacion, pub.publicada_por, pub.publicada_en,
			        (SELECT count(*) FROM siap_calculo.resultado_dia r WHERE r.ejecucion_id = e.id AND r.estado = 'BLOQUEADO') AS dias_bloqueados
			FROM siap_calculo.ejecucion AS e
			JOIN siap_calculo.periodo AS p ON p.id = e.periodo_id
			LEFT JOIN siap_calculo.publicacion AS pub ON pub.ejecucion_id = e.id
			WHERE e.id = ':1'::bigint",
			array($ejecucionId)
		)->fetchAssoc();

		if ($ejActual) {
			$resumenPersonas = reRaOpFilas(
				reRaOpQuery(
					"SELECT r.persona_id,
					        COALESCE(btrim(COALESCE(per.per_nombre, '') || ' ' || COALESCE(per.per_apellido, '')), 'Persona ' || r.persona_id) AS nombre_completo,
					        count(*) FILTER (WHERE r.estado = 'CALCULADO') AS dias_calc,
					        count(*) FILTER (WHERE r.estado = 'BLOQUEADO') AS dias_bloq,
					        count(*) FILTER (WHERE r.estado = 'SIN_DATOS') AS dias_sin,
					        COALESCE(sum(r.trabajadas_seg), 0) AS trabajadas_seg,
					        COALESCE(sum(r.retraso_seg), 0) AS retraso_seg,
					        COALESCE(sum(r.compensada_seg), 0) AS compensada_seg,
					        COALESCE(sum(r.re_seg), 0) AS re_seg,
					        COALESCE(sum(r.ra_seg), 0) AS ra_seg,
					        COALESCE(sum(r.ra80_seg), 0) AS ra80_seg,
					        COALESCE(sum(r.ra100_seg), 0) AS ra100_seg
					FROM siap_calculo.resultado_dia AS r
					LEFT JOIN public.personales AS per ON per.per_cod = r.persona_id
					WHERE r.ejecucion_id = ':1'::bigint
					GROUP BY r.persona_id, per.per_nombre, per.per_apellido
					ORDER BY r.persona_id",
					array($ejecucionId)
				)
			);

			if ($personaFiltro !== null) {
				$personaSemanalId = $personaFiltro;
			} elseif (count($resumenPersonas) === 1) {
				$personaSemanalId = reRaId($resumenPersonas[0]['persona_id']);
			}

			if ($personaSemanalId !== null) {
				$resumenSemanal = reRaOpFilas(
					reRaOpQuery(
						"SELECT to_char(date_trunc('week', r.fecha)::date, 'DD/MM/YYYY') || ' al ' || to_char((date_trunc('week', r.fecha)::date + 6), 'DD/MM/YYYY') AS semana_rango,
						        COALESCE(sum(r.re_seg), 0) AS re_seg,
						        COALESCE(sum(r.ra80_seg), 0) AS ra80_seg,
						        COALESCE(sum(r.ra100_seg), 0) AS ra100_seg,
						        COALESCE(sum(r.ra_seg), 0) AS ra_seg
						FROM siap_calculo.resultado_dia AS r
						WHERE r.ejecucion_id = ':1'::bigint AND r.persona_id = ':2'::integer
						GROUP BY date_trunc('week', r.fecha)::date
						ORDER BY date_trunc('week', r.fecha)::date",
						array($ejecucionId, $personaSemanalId)
					)
				);
			}

			$sqlDiarioBase = "SELECT r.persona_id,
			        					r.fecha,
										CASE extract(isodow FROM r.fecha)::integer
											WHEN 1 THEN 'LUNES'
											WHEN 2 THEN 'MARTES'
											WHEN 3 THEN 'MIÉRCOLES'
											WHEN 4 THEN 'JUEVES'
											WHEN 5 THEN 'VIERNES'
											WHEN 6 THEN 'SÁBADO'
											WHEN 7 THEN 'DOMINGO'
										END AS dia_semana,
			        					(SELECT min(m->>'reg_hora')
			         						FROM jsonb_array_elements(COALESCE(f.entrada_json->'marcaciones', '[]'::jsonb)) AS m
			         						WHERE m->>'reg_hora' IS NOT NULL) AS hora_entrada,
			        					(SELECT CASE WHEN count(*) >= 2 THEN max(m->>'reg_hora') END
			         						FROM jsonb_array_elements(COALESCE(f.entrada_json->'marcaciones', '[]'::jsonb)) AS m
			         						WHERE m->>'reg_hora' IS NOT NULL) AS hora_salida,
										NULLIF(concat_ws(' · ',
											(SELECT string_agg(COALESCE(fer.fer_descripcion, jf->>'tif_descripcion', 'Feriado'), ', ')
											FROM jsonb_array_elements(COALESCE(f.entrada_json#>'{calendario,feriados_registrados}', '[]'::jsonb)) AS jf
											LEFT JOIN public.feriados AS fer ON fer.fer_cod = (jf->>'fer_cod')::integer),
											(SELECT string_agg(COALESCE(jo->>'tip_descripcion', jo->>'tip_codigo', 'Ocurrencia'), ', ')
											FROM jsonb_array_elements(COALESCE(f.entrada_json->'ocurrencias_candidatas', '[]'::jsonb)) AS jo)
										), '') AS observacion,
			        					r.estado, 
										r.trabajadas_seg, 
										r.retraso_seg,
			        					r.compensada_seg, 
										r.re_seg, 
										r.ra_seg, 
										r.ra80_seg, 
										r.ra100_seg,
			        					r.traza_json->>'motivo' AS motivo_traza
								FROM siap_calculo.resultado_dia AS r
									LEFT JOIN siap_calculo.fuente_dia AS f 
										ON f.ejecucion_id = r.ejecucion_id
								AND f.persona_id = r.persona_id
								AND f.fecha = r.fecha";

			if ($personaFiltro !== null) {
				$detalleDiario = reRaOpFilas(
					reRaOpQuery(
						$sqlDiarioBase . " WHERE r.ejecucion_id = ':1'::bigint AND r.persona_id = ':2'::integer ORDER BY r.fecha",
						array($ejecucionId, $personaFiltro)
					)
				);
			} else {
				$detalleDiario = reRaOpFilas(
					reRaOpQuery(
						$sqlDiarioBase . " WHERE r.ejecucion_id = ':1'::bigint ORDER BY r.persona_id, r.fecha",
						array($ejecucionId)
					)
				);
			}
		}
	}

	$historicoOficial = reRaOpFilas(
		reRaOpQuery(
			"SELECT to_char(rm.mes, 'YYYY-MM') AS mes_label, rm.publicacion_id, rm.ejecucion_id,
			        pub.numero, pub.accion, pub.referencia_aprobacion, pub.publicada_por, pub.publicada_en,
			        rm.persona_id,
			        COALESCE(btrim(COALESCE(per.per_nombre, '') || ' ' || COALESCE(per.per_apellido, '')), 'Persona ' || rm.persona_id) AS nombre_completo,
			        rm.trabajadas_seg, rm.re_seg, rm.ra_seg, rm.ra80_seg, rm.ra100_seg
			FROM siap_calculo.reporte_mensual AS rm
			JOIN siap_calculo.publicacion AS pub ON pub.id = rm.publicacion_id
			LEFT JOIN public.personales AS per ON per.per_cod = rm.persona_id
			ORDER BY rm.mes DESC, rm.persona_id ASC
			LIMIT 100"
		)
	);
} catch (Throwable $e) {
	http_response_code(400);
	$error = $e instanceof InvalidArgumentException ? $e->getMessage() : 'No se pudo cargar la operación mensual.';
	$vigenciasActivas = isset($vigenciasActivas) ? $vigenciasActivas : array();
	$ejecuciones = isset($ejecuciones) ? $ejecuciones : array();
	$ejActual = null;
	$resumenPersonas = array();
	$resumenSemanal = array();
	$personaSemanalId = null;
	$detalleDiario = array();
	$historicoOficial = array();
}

$puedeOperar = reRaOpPuede('E');
$mesPost = isset($_POST['mes']) && is_string($_POST['mes']) ? $_POST['mes'] : '2026-03';
$personasPost = isset($_POST['personas']) && is_string($_POST['personas']) ? $_POST['personas'] : '12';
$motivoPost = isset($_POST['motivo']) && is_string($_POST['motivo']) ? $_POST['motivo'] : '';
?>
<!doctype html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Operación Mensual RE/RA · SIAP</title>
	<style>
		:root{color-scheme:light;--ink:#14283c;--muted:#465d73;--line:#cbd8e4;--paper:#fff;--accent:#10568a;--accent-dark:#0a416b;--teal:#006d65;--blue:#eaf3fb;--green:#e3f5eb;--amber:#fff3d8;--red:#ffe9e7}
		*{box-sizing:border-box}body{margin:0;background:#f3f6fa;color:var(--ink);font:15px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif}
		main{max-width:1280px;margin:0 auto;padding:24px clamp(14px,3vw,32px) 64px}
		h1,h2,h3,p{margin:0}h1{font-size:clamp(1.75rem,3.5vw,2.35rem);line-height:1.15}h2{font-size:1.28rem;margin-bottom:8px}h3{font-size:1.05rem}
		a{color:var(--accent-dark);font-weight:600}
		.topbar{display:flex;flex-wrap:wrap;gap:14px;justify-content:space-between;align-items:center;margin-bottom:14px}
		.intro{margin-top:8px;color:var(--muted);max-width:78ch}
		.aviso,.mensaje,.error{padding:12px 15px;border-radius:9px;margin-top:14px}
		.aviso{background:var(--blue);border-left:4px solid #2d6a96}
		.mensaje{background:var(--green);color:#124331}.error{background:var(--red);color:#7a2222}
		.seccion{margin-top:26px}.panel{background:var(--paper);border:1px solid var(--line);border-radius:12px;padding:18px;margin-top:12px}
		.form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(14rem,1fr));gap:12px;align-items:end}
		label{display:block;font-weight:650;margin-bottom:4px;font-size:.9rem}
		input,select{width:100%;font:inherit;color:var(--ink);background:#fff;border:1px solid #8ca2b6;border-radius:6px;padding:8px 10px;min-height:40px}
		button{min-height:40px;padding:8px 16px;border-radius:7px;border:0;background:var(--accent);color:#fff;font:inherit;font-weight:650;cursor:pointer}
		button:hover{background:var(--accent-dark)}.btn-cierre{background:var(--teal)}.btn-cierre:hover{background:#00524c}
		.badge{display:inline-block;padding:2px 9px;border-radius:999px;font-size:.8rem;font-weight:700}
		.b-ok{background:var(--green);color:#154935}.b-pend{background:var(--amber);color:#5c4009}.b-err{background:var(--red);color:#7a2222}.b-info{background:#e4eef7;color:#1b4466}
		.tabla-wrap{overflow-x:auto;margin-top:10px}
		table{width:100%;border-collapse:collapse;font-size:.88rem}
		th,td{padding:7px 8px;border-bottom:1px solid var(--line);text-align:left;white-space:nowrap}
		th{background:#f7fafc;color:var(--muted);font-size:.8rem}
		td.num,th.num{text-align:right;font-variant-numeric:tabular-nums}
		td.wrap{white-space:normal;min-width:12rem}
		.muted{color:var(--muted);font-size:.88rem}
		.cierre-box{margin-top:16px;padding:16px;border-radius:10px;background:#eef8f6;border:1px solid #b6d7d2}
		.banner-estado{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px;padding-bottom:12px;border-bottom:1px solid var(--line);margin-bottom:12px}
	</style>
</head>
<body>
<main>
	<div class="topbar">
		<div>
			<a href="personales_list.php">← Volver al SIAP</a> 
			· <a href="re_ra_configuracion.php">Configuración RE/RA</a> 
			· <a href="re_ra_simulacion_dev.php">Simulación</a>
		</div>
		<span class="badge b-info">Entorno: dbtalentos2</span>
	</div>
	<h1>Operación Mensual RE y RA</h1>
	<p class="intro">
		Generá ediciones mensuales congeladas con la versión vigente, revisá 
		Entrada/Salida, totales semanales y mensuales, y publicá cierres o 
		rectificaciones inmutables.
	</p>

	<?php 
	if ($mensaje !== '') { 
		?>
		<div role="status" class="mensaje"><?= reRaOpEsc($mensaje) ?></div>
		<?php 
	}
	 
	if ($error !== '') { 
		?>
		<div role="alert" class="error"><?= reRaOpEsc($error) ?></div>
		<?php 
	} 
	?>

	<section class="seccion" id="generar">
		<h2>1. Generar nueva edición mensual (Captura + Cálculo)</h2>
		<div class="panel">
			<?php 
			if (!$vigenciasActivas) { 
				?>
				<div class="aviso">
					Todavía no hay ninguna versión publicada con vigencia asignada. Primero 
					completá un borrador, publicalo y asignale vigencia en 
					<a href="re_ra_configuracion.php">Configuración RE/RA</a>.
				</div>
				<?php 
			} else { 
				?>
				<p class="muted">Vigencias cargadas:
					<?php 
					foreach ($vigenciasActivas as $idx => $g) { 
						?>
						<?= $idx > 0 ? ' · ' : '' ?><strong>V.<?= reRaOpEsc($g['version_id']) ?></strong> (<?= reRaOpEsc($g['desde']) ?> → <?= $g['hasta'] ? reRaOpEsc($g['hasta']) : 'Abierta' ?>)
						<?php 
					} 
					?>
				</p>
				<?php 
			} 
			 
			if ($puedeOperar) { 
				?>
				<form method="post" action="re_ra_operacion.php" class="form-grid" style="margin-top:12px">
					<input type="hidden" name="csrf" value="<?= reRaOpEsc($csrf) ?>">
					<input type="hidden" name="accion" value="generar">
					<div>
						<label for="mes">Período (Mes)</label>
						<input type="month" id="mes" name="mes" required value="<?= reRaOpEsc($mesPost) ?>">
					</div>
					<div>
						<label for="personas">Códigos de funcionarios (per_cod)</label>
						<input type="text" id="personas" name="personas" required value="<?= reRaOpEsc($personasPost) ?>" placeholder="Ej.: 12">
					</div>
					<div>
						<label for="motivo">Motivo de la ejecución</label>
						<input type="text" id="motivo" name="motivo" required value="<?= reRaOpEsc($motivoPost) ?>" placeholder="Ej.: Revisión mensual marzo 2026">
					</div>
					<div>
						<button type="submit">Capturar y calcular mes</button>
					</div>
				</form>
				<?php 
			} else { 
				?><p class="muted" style="margin-top:10px">Tu usuario tiene acceso de solo consulta.</p><?php 
			} 
			?>
		</div>
	</section>

	<section class="seccion" id="ejecuciones">
		<h2>2. Ejecuciones generadas</h2>
		<div class="panel">
			<?php 
			if ($ejecuciones) { 
				?>
				<div class="tabla-wrap">
					<table>
						<thead>
							<tr>
								<th>ID</th>
								<th>Período</th>
								<th>Edición</th>
								<th>Estado</th>
								<th>Publicación</th>
								<th>Personas</th>
								<th>Calculados / Bloq.</th>
								<th>Motivo</th>
								<th>Acción</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							foreach ($ejecuciones as $e) { 
								?>
								<tr>
									<td>#<?= reRaOpEsc($e['id']) ?></td>
									<td><strong><?= reRaOpEsc($e['mes_label']) ?></strong> <span class="muted">(<?= reRaOpEsc($e['estado_periodo']) ?>)</span></td>
									<td>Ed. <?= reRaOpEsc($e['edicion']) ?></td>
									<td>
										<span class="badge <?= $e['estado_ejecucion'] === 'CALCULADA' ? 'b-ok' : 'b-pend' ?>"><?= reRaOpEsc($e['estado_ejecucion']) ?></span>
									</td>
									<td>
										<?php 
										if ($e['publicacion_id']) { 
											?>
											<span class="badge b-ok"><?= reRaOpEsc($e['publicacion_accion']) ?> N.º <?= reRaOpEsc($e['publicacion_numero']) ?></span>
											<?php 
										} else { 
											?>
											<span class="badge b-pend">Borrador en revisión</span>
											<?php 
										} 
										?>
									</td>
									<td><?= reRaOpEsc($e['personas_lista']) ?></td>
									<td><?= reRaOpEsc($e['dias_calculados']) ?> / <?= (int)$e['dias_bloqueados'] > 0 ? '<strong style="color:#8a1722">' . reRaOpEsc($e['dias_bloqueados']) . '</strong>' : '0' ?></td>
									<td class="wrap"><?= reRaOpEsc($e['motivo']) ?></td>
									<td>
										<a href="re_ra_operacion.php?ejecucion=<?= reRaOpEsc(rawurlencode($e['id'])) ?>#revision">Revisar</a>
									</td>
								</tr>
								<?php 
							} 
							?>
						</tbody>
					</table>
				</div>
				<?php 
			} else { 
				?>
				<p class="muted">
					Todavía no hay ejecuciones generadas en esta base. Usá el 
					formulario del paso 1 para generar la primera.
				</p>
				<?php 
			} 
			?>
		</div>
	</section>

	<?php 
	if ($ejActual) { 
		?>
		<section class="seccion" id="revision">
			<h2>3. Revisión de la ejecución #<?= reRaOpEsc($ejActual['id']) ?> (Período <?= reRaOpEsc($ejActual['mes_label']) ?> · Edición <?= reRaOpEsc($ejActual['edicion']) ?>)</h2>
			<div class="panel">
				<div class="banner-estado">
					<div>
						<?php 
						if ($ejActual['publicacion_id']) { 
							?>
							<span class="badge b-ok">
								OFICIAL · <?= reRaOpEsc($ejActual['publicacion_accion']) ?> N.º <?= reRaOpEsc($ejActual['publicacion_numero']) ?>
							</span>
							<p class="muted" style="margin-top:4px">
								Aprobación: <?= reRaOpEsc($ejActual['referencia_aprobacion']) ?> · Publicada por <?= reRaOpEsc($ejActual['publicada_por']) ?>
							</p>
							<?php 
						} else { 
							?>
							<span class="badge b-pend">
								BORRADOR EN REVISIÓN (NO PUBLICADA)
							</span>
							<p class="muted" style="margin-top:4px">
								Corte de fuentes: <?= reRaOpEsc($ejActual['corte_fuentes']) ?>
							</p>
							<?php 
						} 
						?>
					</div>
					<?php 
					if ($personaFiltro !== null) { 
						?>
						<a href="re_ra_operacion.php?ejecucion=<?= reRaOpEsc(rawurlencode($ejActual['id'])) ?>#revision">Ver todas las personas</a>
						<?php 
					} 
					?>
				</div>

				<h3>Resumen mensual por funcionario</h3>
				<div class="tabla-wrap">
					<table>
						<thead>
							<tr>
								<th>Funcionario</th>
								<th>Calc / Bloq / Sin datos</th>
								<th class="num">Trabajadas</th>
								<th class="num">Retraso</th>
								<th class="num">Compensadas</th>
								<th class="num">R.E.</th>
								<th class="num">R.A. 80 %</th>
								<th class="num">R.A. 100 %</th>
								<th class="num">R.A. Total</th>
								<th>Detalle</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							foreach ($resumenPersonas as $rp) { 
								?>
								<tr>
									<td><strong><?= reRaOpEsc($rp['persona_id']) ?></strong> · <?= reRaOpEsc($rp['nombre_completo']) ?></td>
									<td><?= reRaOpEsc($rp['dias_calc']) ?> / <?= reRaOpEsc($rp['dias_bloq']) ?> / <?= reRaOpEsc($rp['dias_sin']) ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($rp['trabajadas_seg'])) ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($rp['retraso_seg'])) ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($rp['compensada_seg'])) ?></td>
									<td class="num"><strong><?= reRaOpEsc(reRaOpDur($rp['re_seg'])) ?></strong></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($rp['ra80_seg'])) ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($rp['ra100_seg'])) ?></td>
									<td class="num"><strong><?= reRaOpEsc(reRaOpDur($rp['ra_seg'])) ?></strong></td>
									<td><a href="re_ra_operacion.php?ejecucion=<?= reRaOpEsc(rawurlencode($ejActual['id'])) ?>&amp;persona=<?= reRaOpEsc(rawurlencode($rp['persona_id'])) ?>#grilla-diaria">Filtrar días</a></td>
								</tr>
								<?php 
							} 
							?>
						</tbody>
					</table>
				</div>

				<?php 
				if ($resumenSemanal) { 
					?>
					<h3 style="margin-top:18px">Resumen semanal (Funcionario <?= reRaOpEsc($personaSemanalId) ?>)</h3>
					<div class="tabla-wrap">
						<table>
							<thead>
								<tr>
									<th>Semana</th>
									<th class="num">R.E.</th>
									<th class="num">R.A. 80 %</th>
									<th class="num">R.A. 100 %</th>
									<th class="num">R.A. Total</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								foreach ($resumenSemanal as $rs) { 
									?>
									<tr>
										<td>Semana del <?= reRaOpEsc($rs['semana_rango']) ?></td>
										<td class="num"><strong><?= reRaOpEsc(reRaOpDur($rs['re_seg'])) ?></strong></td>
										<td class="num"><?= reRaOpEsc(reRaOpDur($rs['ra80_seg'])) ?></td>
										<td class="num"><?= reRaOpEsc(reRaOpDur($rs['ra100_seg'])) ?></td>
										<td class="num"><strong><?= reRaOpEsc(reRaOpDur($rs['ra_seg'])) ?></strong></td>
									</tr>
									<?php 
								} 
								?>
							</tbody>
						</table>
					</div>
					<?php 
				} 
				 
				if (!$ejActual['publicacion_id'] && $puedeOperar && $ejActual['estado_ejecucion'] === 'CALCULADA') { 
					?>
					<div class="cierre-box">
						<?php 
						if ((int)$ejActual['dias_bloqueados'] > 0) { 
							?>
							<p class="error" style="margin-top:0">
								Esta edición tiene <strong><?= reRaOpEsc($ejActual['dias_bloqueados']) ?> día(s) en 
								estado BLOQUEADO</strong> (ej. marca única o turno inconsistente). Revisá las 
								filas en rojo abajo, corregí el origen y generá una nueva edición antes de cerrar.
							</p>
							<?php 
						} else {
							$accionEsperada = ($ejActual['estado_periodo'] === 'ABIERTO') ? 'Cerrar período (Publicación de CIERRE)' : 'Publicar RECTIFICACIÓN del período';
							?>
							<h3><?= reRaOpEsc($accionEsperada) ?></h3>
							<p class="muted">No hay días bloqueados. Al confirmar, esta edición quedará inmutable como lectura oficial en <code>siap_calculo.reporte_diario</code> y <code>siap_calculo.reporte_mensual</code>.</p>
							<form method="post" action="re_ra_operacion.php?ejecucion=<?= reRaOpEsc(rawurlencode($ejActual['id'])) ?>" class="form-grid" style="margin-top:10px">
								<input type="hidden" name="csrf" value="<?= reRaOpEsc($csrf) ?>">
								<input type="hidden" name="accion" value="publicar">
								<input type="hidden" name="ejecucion_id" value="<?= reRaOpEsc($ejActual['id']) ?>">
								<div>
									<label for="pub_motivo">Motivo de publicación</label>
									<input type="text" id="pub_motivo" name="motivo" required placeholder="Ej.: Cierre mensual aprobado por DGTH">
								</div>
								<div>
									<label for="pub_ref">Referencia de aprobación</label>
									<input type="text" id="pub_ref" name="referencia_aprobacion" required placeholder="Ej.: Memorándum DGTH N.º … / Resolución …">
								</div>
								<div>
									<button type="submit" class="btn-cierre"><?= $ejActual['estado_periodo'] === 'ABIERTO' ? 'Publicar cierre oficial' : 'Publicar rectificación' ?></button>
								</div>
							</form>
							<?php 
						} 
						?>
					</div>
					<?php 
				} 
				?>

				<h3 id="grilla-diaria" style="margin-top:20px">Detalle diario<?= $personaFiltro ? ' (Persona ' . reRaOpEsc($personaFiltro) . ')' : '' ?></h3>
				<div class="tabla-wrap">
					<table>
						<thead>
							<tr>
								<th>Pers.</th>
								<th>Día</th>
								<th>Fecha</th>
								<th>Entrada</th>
								<th>Salida</th>
								<th class="num">Horas Trab.</th>
								<th class="num">R.E.</th>
								<th class="num">R.A. 80 %</th>
								<th class="num">R.A. 100 %</th>
								<th class="num">Retraso</th>
								<th class="num">Compensada</th>
								<th>Estado</th>
								<th>Observación / Traza</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							foreach ($detalleDiario as $d) { 
								?>
								<tr>
									<td><?= reRaOpEsc($d['persona_id']) ?></td>
									<td><?= reRaOpEsc($d['dia_semana']) ?></td>
									<td><?= reRaOpEsc($d['fecha']) ?></td>
									<td><?= $d['hora_entrada'] !== null ? reRaOpEsc($d['hora_entrada']) : '—' ?></td>
									<td><?= $d['hora_salida'] !== null ? reRaOpEsc($d['hora_salida']) : '—' ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($d['trabajadas_seg'])) ?></td>
									<td class="num"><strong><?= reRaOpEsc(reRaOpDur($d['re_seg'])) ?></strong></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($d['ra80_seg'])) ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($d['ra100_seg'])) ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($d['retraso_seg'])) ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($d['compensada_seg'])) ?></td>
									<td>
										<span class="badge <?= $d['estado'] === 'CALCULADO' ? 'b-ok' : ($d['estado'] === 'BLOQUEADO' ? 'b-err' : 'b-info') ?>"><?= reRaOpEsc($d['estado']) ?></span>
									</td>
									<td class="wrap muted">
										<?= $d['observacion'] !== null ? '<strong>' . reRaOpEsc($d['observacion']) . '</strong> · ' : '' ?><?= reRaOpEsc($d['motivo_traza']) ?>
									</td>
								</tr>
								<?php 
							} 
							?>
						</tbody>
					</table>
				</div>
			</div>
		</section>
		<?php 
	} 
	?>

	<section class="seccion" id="historico">
		<h2>4. Histórico oficial publicado (<code>siap_calculo.reporte_mensual</code>)</h2>
		<div class="panel">
			<?php 
			if ($historicoOficial) { 
				?>
				<div class="tabla-wrap">
					<table>
						<thead>
							<tr>
								<th>Período</th>
								<th>Publicación vigente</th>
								<th>Funcionario</th>
								<th class="num">Trabajadas</th>
								<th class="num">R.E.</th>
								<th class="num">R.A. 80 %</th>
								<th class="num">R.A. 100 %</th>
								<th class="num">R.A. Total</th>
								<th>Aprobación</th>
								<th>Ver días</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							foreach ($historicoOficial as $h) { 
								?>
								<tr>
									<td><strong><?= reRaOpEsc($h['mes_label']) ?></strong></td>
									<td><span class="badge b-ok"><?= reRaOpEsc($h['accion']) ?> N.º <?= reRaOpEsc($h['numero']) ?></span></td>
									<td><?= reRaOpEsc($h['persona_id']) ?> · <?= reRaOpEsc($h['nombre_completo']) ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($h['trabajadas_seg'])) ?></td>
									<td class="num"><strong><?= reRaOpEsc(reRaOpDur($h['re_seg'])) ?></strong></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($h['ra80_seg'])) ?></td>
									<td class="num"><?= reRaOpEsc(reRaOpDur($h['ra100_seg'])) ?></td>
									<td class="num"><strong><?= reRaOpEsc(reRaOpDur($h['ra_seg'])) ?></strong></td>
									<td class="wrap"><?= reRaOpEsc($h['referencia_aprobacion']) ?></td>
									<td><a href="re_ra_operacion.php?ejecucion=<?= reRaOpEsc(rawurlencode($h['ejecucion_id'])) ?>&amp;persona=<?= reRaOpEsc(rawurlencode($h['persona_id'])) ?>#grilla-diaria">Ver detalle</a></td>
								</tr>
								<?php 
							} 
							?>
						</tbody>
					</table>
				</div>
				<?php 
			} else { 
				?>
				<p class="muted">
					Todavía no hay períodos cerrados en el histórico oficial. Al publicar 
					una edición desde el paso 3 aparecerá automáticamente aquí.
				</p>
				<?php 
			} 
			?>
		</div>
	</section>
</main>
</body>
</html>