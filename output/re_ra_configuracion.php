<?php

/**
 * Módulo de Configuración de RE y RA (Versiones, Parámetros, Respuestas RRHH, Publicación y Vigencias).
 *
 * @package SIAP
 * @filesource re_ra_configuracion.php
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

/** 
 * Verificar si el usuario tiene permiso para acceder a la tabla y permiso.
*/
function reRaPuede($tabla, $permiso)
{
	$permisos = Security::getPermissions('siap_calculo.' . $tabla);
	return !empty($permisos[$permiso]);
}

/**
 * Exigir que el usuario tenga permiso para acceder a la tabla y permiso.
*/
function reRaExigir($tabla, $permiso)
{
	if (!reRaPuede($tabla, $permiso)) {
		throw new InvalidArgumentException('Su usuario no tiene permiso para esta operación.');
	}
}

/**
 * Ejecutar una consulta.
*/
function reRaQuery($plantilla, $argumentos = array())
{
	$sql = call_user_func_array(array('DB', 'PrepareSQL'), array_merge(array($plantilla), $argumentos));
	$rs = DB::Query($sql);
	
	if ($rs === false || $rs === null) {
		$detalleBd = (string)DB::LastError();
		error_log('SIAP RE/RA configuración: ' . $detalleBd);

		if (stripos($detalleBd, 'vigencia_daterange_excl') !== false) {
			throw new InvalidArgumentException('El rango de fechas elegido se superpone con otra vigencia ya registrada.');
		}

		if (stripos($detalleBd, 'Faltan parámetros obligatorios') !== false) {
			throw new InvalidArgumentException('Faltan parámetros obligatorios antes de publicar la versión.');
		}

		if (stripos($detalleBd, 'Faltan decisiones validadas') !== false) {
			throw new InvalidArgumentException('Faltan respuestas confirmadas por RRHH antes de publicar la versión.');
		}

		if (stripos($detalleBd, 'La vigencia requiere una versión publicada') !== false) {
			throw new InvalidArgumentException('Solo se puede asignar vigencia a una versión PUBLICADA.');
		}

		throw new RuntimeException('No se pudo completar la operación. Revise la instalación y los permisos de la conexión.');
	}

	return $rs;
}

/**
 * Ejecutar una transacción.
*/
function reRaExec($sql)
{
	if (!DB::Exec($sql)) {
		error_log('SIAP RE/RA configuración: ' . DB::LastError());
		throw new RuntimeException('No se pudo completar la transacción.');
	}
}

/**
 * Obtener filas de un resultado de consulta.
*/
function reRaFilas($rs)
{
	$filas = array();
	while ($fila = $rs->fetchAssoc()) {
		$filas[] = $fila;
	}
	return $filas;
}

/**
 * Escapar un valor.
*/
function reRaEsc($valor)
{
	return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Convertir un valor a booleano.
*/
function reRaBool($valor)
{
	return $valor === true || $valor === 1 || $valor === '1' || $valor === 't' || $valor === 'true';
}

/**
 * Convertir un valor a fecha.
*/
function reRaFecha($valor, $nombre, $obligatoria = true)
{
	$texto = reRaTexto($valor, $nombre, 10, $obligatoria);

	if ($texto === '') {
		return '';
	}

	if (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $texto, $m) || !checkdate((int)$m[2], (int)$m[3], (int)$m[1])) {
		throw new InvalidArgumentException($nombre . ': ingrese una fecha válida (AAAA-MM-DD).');
	}

	return $texto;
}

/**
 * Conservar el valor de un campo.
*/
function reRaConservar($accion, $codigo, $campo, $anterior)
{
	if ($_SERVER['REQUEST_METHOD'] === 'POST'
		&& isset($_POST['accion'], $_POST['codigo'])
		&& $_POST['accion'] === $accion
		&& $_POST['codigo'] === $codigo
		&& isset($_POST[$campo])
		&& is_scalar($_POST[$campo])
	) {
		return (string)$_POST[$campo];
	}
	return $anterior;
}

/**
 * Las versiones en estado BORRADOR son las que se pueden modificar.
 * Verificar si una versión está en borrador.
*/
function reRaBorrador($id)
{
	reRaExigir('version_reglas', 'E');

	$fila = reRaQuery(
		"SELECT id,estado 
			FROM siap_calculo.version_reglas 
			WHERE id = ':1'::bigint 
			FOR UPDATE",
		array($id)
	)->fetchAssoc();
	
	if (!$fila || $fila['estado'] !== 'BORRADOR') {
		throw new InvalidArgumentException('Solo pueden modificarse versiones en borrador.');
	}
}

/**
 * Mostrar el valor de un parámetro.
*/
function reRaValorVisible($fila)
{
	switch ($fila['tipo']) {
		case 'DURACION':
			return reRaMostrarDuracion($fila['duracion_seg']);
		case 'HORA':
			return $fila['hora'] === null ? '' : $fila['hora'];
		case 'NUMERO':
			return $fila['numero'] === null ? '' : $fila['numero'];
		case 'BOOLEANO':
			return $fila['bandera'] === null ? '' : (reRaBool($fila['bandera']) ? 'SI' : 'NO');
		default:
			return $fila['texto'] === null ? '' : $fila['texto'];
	}
}


/*
 * Verificar que el usuario tenga permiso para acceder a la tabla y permiso.
*/
foreach (array('version_reglas', 'valor_parametro', 'decision_regla', 'parametro_definicion', 'regla_definicion') as $tabla) {
	if (!reRaPuede($tabla, 'S')) {
		http_response_code(403);
		exit('Acceso no habilitado. Solicite los permisos del módulo Configuración RE/RA.');
	}
}

// Establecer conexión a la base de datos.
DB::SetConnection(DB::ConnectionByTable('siap_calculo.version_reglas'));

// Token CSRF para seguridad.
if (empty($_SESSION['re_ra_csrf'])) {
	$_SESSION['re_ra_csrf'] = bin2hex(random_bytes(32));
}

$csrf = $_SESSION['re_ra_csrf'];

$mensaje = isset($_SESSION['re_ra_flash']) ? $_SESSION['re_ra_flash'] : '';
unset($_SESSION['re_ra_flash']);

$error = '';
$id = null;


/**
 * Determinar qué panel mostrar según la acción y el código.
 */
function reRaPanel($accion, $codigo)
{
	if ($accion === 'publicar' || $accion === 'vigencia') {
		return 'publicacion-vigencia';
	}

	if (!is_string($codigo) || !preg_match('/^[A-Za-z0-9_]{1,100}$/D', $codigo)) {
		return '';
	}

	if ($accion === 'parametro') {
		return 'param-' . $codigo;
	}

	if ($accion === 'decision') {
		return 'regla-' . $codigo;
	}

	return '';
}



try {
	
	// Si version es distinto de NULL es porque se seleccionó una versión de la grilla.
	if (isset($_GET['version']) && $_GET['version'] !== '') {
		$id = reRaId($_GET['version']);
	}

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$iniciada = false;
		$idAnterior = $id;
		$accion = '';

		try {

			// Verificar token CSRF.
			if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals($csrf, $_POST['csrf'])) {
				throw new InvalidArgumentException('La sesión del formulario venció. Recargue la página.');
			}

			// Obtener acción y actor.
			$accion = reRaTexto(isset($_POST['accion']) ? $_POST['accion'] : '', 'Acción', 30);
			$actor = reRaTexto(Security::getUserName(), 'Usuario de sesión', 200);

			// Iniciar transacción.
			reRaExec('BEGIN'); // PHP abre una transacción
			$iniciada = true; // Se define una variable para controlar si se inició una transacción
			reRaQuery("SELECT set_config('siap.actor',':1',true)", array($actor)); // Registra el usuario logueado en PostgreSQL con set_config.

			if ($accion === 'crear') {
				// Si la accion es crear, se debe exigir que el usuario 
				// tenga permiso para alta en version_reglas y decision_regla.
				
				reRaExigir('version_reglas', 'A'); // version_reglas: Alta
				reRaExigir('decision_regla', 'A'); // decision_regla: Alta
				$nombre = reRaTexto(isset($_POST['nombre']) ? $_POST['nombre'] : '', 'Nombre de versión', 200);
				
				// Insertar versión de reglas.
				$fila = reRaQuery(
					"INSERT INTO siap_calculo.version_reglas(nombre,creada_por) 
					VALUES(':1',':2') RETURNING id",
					array($nombre, $actor)
				)->fetchAssoc();
				$id = reRaId($fila['id']);

				// Insertar decisiones de reglas.
				reRaQuery(
					"INSERT INTO siap_calculo.decision_regla(version_id,codigo)
					SELECT ':1'::bigint,codigo 
					FROM siap_calculo.regla_definicion 
					RETURNING codigo",
					array($id)
				);
				$mensaje = 'Borrador creado. Los parámetros quedan sin valor y las decisiones quedan pendientes.';
			} elseif ($accion === 'duplicar') {
				/*
				 * Duplicar version actual crea una nueva version en estado BORRADOR, pero 
				 * copia los 8 parametros y las 7 respuestas de la vesion que se tiene 
				 * abierta.
				 * 
				 * Si la accion es duplicar, se debe exigir que el usuario tenga permiso 
				 * para alta en version_reglas, valor_parametro y decision_regla.
				*/
				reRaExigir('version_reglas', 'A');
				reRaExigir('valor_parametro', 'A');
				reRaExigir('decision_regla', 'A');
				$idOrigen = reRaId(isset($_POST['version_origen_id']) ? $_POST['version_origen_id'] : '');
				$nombre = reRaTexto(isset($_POST['nombre']) ? $_POST['nombre'] : '', 'Nombre del nuevo borrador', 200);

				// Duplicar versión de reglas.
				$fila = reRaQuery(
					"SELECT siap_calculo.duplicar_version_reglas_dev(':1'::bigint, ':2') AS id",
					array($idOrigen, $nombre)
				)->fetchAssoc();
				$id = reRaId($fila['id']);
				$mensaje = 'Nuevo borrador N.º ' . $id . ' creado a partir de la versión N.º ' . $idOrigen . '.';
			} elseif ($accion === 'parametro') {
				/*
				 * Guarda o actualiza el valor de un parámetro en la versión actual:
				 * 1. Valida CSRF, permisos y que la versión esté en estado BORRADOR.
				 * 2. Obtiene el tipo de dato desde `parametro_definicion` (ej. DURACION, 
				 * HORA, NUMERO).
				 * 3. Normaliza el valor (ej. convierte duraciones a segundos 
				 * vía `reRaDuracion()`) para evitar errores de redondeo.
				 * 4. Inserta o actualiza el registro en `valor_parametro` (UPSERT).
				 * 5. El trigger `auditar_parametro` registra el cambio automáticamente 
				 * en `auditoria` con el usuario y fecha/hora.
				*/
				$id = reRaId(isset($_POST['version_id']) ? $_POST['version_id'] : '');
				reRaBorrador($id);
				$codigo = reRaTexto(isset($_POST['codigo']) ? $_POST['codigo'] : '', 'Parámetro', 100);

				// Si la accion es parametro, se debe exigir que el usuario tenga 
				//permiso para actualizar en valor_parametro.
				$def = reRaQuery(
					"SELECT codigo,tipo,editable_rrhh 
						FROM siap_calculo.parametro_definicion 
						WHERE codigo = ':1'",
					array($codigo)
				)->fetchAssoc();
				
				if (!$def || !reRaBool($def['editable_rrhh'])) {
					throw new InvalidArgumentException('Este parámetro no admite edición desde el formulario.');
				}

				// Verificar si el parámetro existe en la versión actual.
				$previo = reRaQuery(
					"SELECT codigo 
					FROM siap_calculo.valor_parametro
					WHERE version_id = ':1'::bigint 
					AND codigo = ':2'",
					array($id, $codigo)
				)->fetchAssoc();
				reRaExigir('valor_parametro', $previo ? 'E' : 'A');

				$valor = isset($_POST['valor']) ? $_POST['valor'] : '';
				$referencia = reRaTexto(isset($_POST['referencia']) ? $_POST['referencia'] : '', 'Documento o criterio de respaldo', 2000);

				// Asignar valor al parámetro según su tipo.
				$columnas = array('duracion_seg' => 'NULL', 'numero' => 'NULL', 'hora' => 'NULL', 'bandera' => 'NULL', 'texto' => 'NULL');
				$dato = '';
				switch ($def['tipo']) {
					case 'DURACION':
						$dato = (string)reRaDuracion($valor);
						$columnas['duracion_seg'] = "':5'::bigint";
						break;
					case 'HORA':
						$dato = reRaHora($valor);
						$columnas['hora'] = "':5'::time";
						break;
					case 'NUMERO':
						if ($codigo !== 'COMP_PLAZO_HABILES') {
							throw new InvalidArgumentException('Este parámetro numérico requiere su editor específico.');
						}
						$dato = reRaDias($valor);
						$columnas['numero'] = "':5'::numeric";
						break;
					case 'BOOLEANO':
						if ($valor !== 'SI' && $valor !== 'NO') {
							throw new InvalidArgumentException('Seleccione Sí o No.');
						}
						$dato = $valor === 'SI' ? 'true' : 'false';
						$columnas['bandera'] = "':5'::boolean";
						break;
					case 'TEXTO':
						$dato = reRaTexto($valor, 'Valor', 2000);
						$columnas['texto'] = "':5'";
						break;
					default:
						throw new InvalidArgumentException('Tipo de parámetro no implementado.');
				}

				$sql = "INSERT INTO siap_calculo.valor_parametro(version_id,codigo,tipo,referencia,duracion_seg,numero,hora,bandera,texto)
						VALUES (':1'::bigint,':2',':3',':4'," . implode(',', $columnas) . ")
						ON CONFLICT(version_id,codigo) DO UPDATE SET
						referencia=EXCLUDED.referencia,duracion_seg=EXCLUDED.duracion_seg,numero=EXCLUDED.numero,
						hora=EXCLUDED.hora,bandera=EXCLUDED.bandera,texto=EXCLUDED.texto 
					RETURNING codigo";
				reRaQuery($sql, array($id, $codigo, $def['tipo'], $referencia, $dato));
				$mensaje = 'Parámetro guardado en el borrador.';
			} elseif ($accion === 'decision') {
				/*
				* Define la respuesta de una regla para la versión actual.
				* 1. Valida CSRF, permisos y que la versión esté en estado BORRADOR.
				* 2. Obtiene las opciones permitidas desde `regla_definicion`.
				* 3. Valida que la opción seleccionada sea una de las permitidas.
				* 4. Inserta o actualiza el registro en `decision_regla`.
				* 5. El trigger `auditar_decision` registra el cambio automáticamente en `auditoria`.
				*/
				$id = reRaId(isset($_POST['version_id']) ? $_POST['version_id'] : '');
				reRaBorrador($id);
				$codigo = reRaTexto(isset($_POST['codigo']) ? $_POST['codigo'] : '', 'Regla', 100);

				$def = reRaQuery(
					"SELECT codigo,to_json(opciones)::text AS opciones 
						FROM siap_calculo.regla_definicion
						WHERE codigo = ':1'",
					array($codigo)
				)->fetchAssoc();
				if (!$def) {
					throw new InvalidArgumentException('Regla inexistente.');
				}

				$permitidas = json_decode($def['opciones'], true);
				$opcion = reRaTexto(isset($_POST['opcion']) ? $_POST['opcion'] : '', 'Opción', 100, false);
				if ($opcion !== '' && !in_array($opcion, $permitidas, true)) {
					throw new InvalidArgumentException('Opción no permitida.');
				}

				$estado = reRaTexto(isset($_POST['estado']) ? $_POST['estado'] : '', 'Estado', 20);
				if ($estado !== 'PENDIENTE' && $estado !== 'VALIDADA') {
					throw new InvalidArgumentException('Estado no permitido.');
				}

				$respuesta = reRaTexto(isset($_POST['respuesta']) ? $_POST['respuesta'] : '', 'Respuesta o criterio', 12000, false);
				$referencia = reRaTexto(isset($_POST['referencia']) ? $_POST['referencia'] : '', 'Referencia de respuesta', 2000, false);
				if ($estado === 'VALIDADA' && ($opcion === '' || $respuesta === '' || $referencia === '')) {
					throw new InvalidArgumentException('Para confirmar una regla, complete opción, respuesta y referencia.');
				}

				$previo = reRaQuery(
					"SELECT detalle::text AS detalle 
						FROM siap_calculo.decision_regla
						WHERE version_id = ':1'::bigint 
						AND codigo = ':2'",
					array($id, $codigo)
				)->fetchAssoc();
				reRaExigir('decision_regla', $previo ? 'E' : 'A');
				$detalle = $previo ? json_decode($previo['detalle']) : new stdClass();
				if (!is_object($detalle)) {
					throw new RuntimeException('El detalle de la regla requiere revisión.');
				}

				$detalle->respuesta_rrhh = $respuesta;
				$json = json_encode($detalle, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
				if ($json === false) {
					throw new InvalidArgumentException('La respuesta contiene caracteres inválidos.');
				}

				reRaQuery(
					"INSERT INTO siap_calculo.decision_regla(version_id,codigo,estado,opcion,detalle,referencia_respuesta)
					VALUES(':1'::bigint,':2',':3',NULLIF(':4',''),':5'::jsonb,NULLIF(':6',''))
						ON CONFLICT(version_id,codigo) 
					DO UPDATE SET estado=EXCLUDED.estado,opcion=EXCLUDED.opcion,
					detalle=EXCLUDED.detalle,referencia_respuesta=EXCLUDED.referencia_respuesta 
					RETURNING codigo",
					array($id, $codigo, $estado, $opcion, $json, $referencia)
				);
				$mensaje = 'Respuesta guardada en el borrador.';
			} elseif ($accion === 'publicar') {
				/*
				 * Finaliza la edición del borrador y lo convierte en una versión **PUBLISHED**.
				 * 1. Valida CSRF, permisos y que la versión esté en estado BORRADOR.
				 * 2. Verifica que todas las reglas estén confirmadas (estado = VALIDADA).
				 * 3. Inserta el registro en la tabla `version_reglas_pub`.
				 * 4. Actualiza el estado de la versión en `version_reglas` a PUBLISHED.
				 * 5. El trigger `auditar_publicar_version` registra el cambio en `auditoria`.
				*/
				$id = reRaId(isset($_POST['version_id']) ? $_POST['version_id'] : '');
				reRaBorrador($id);
				$refPub = reRaTexto(isset($_POST['referencia_aprobacion']) ? $_POST['referencia_aprobacion'] : '', 'Referencia de aprobación', 2000);
				//$motor = reRaTexto(isset($_POST['motor_codigo']) ? $_POST['motor_codigo'] : 'MOTOR_RE_RA_V1', 'Código de motor', 100);
				$motor = 'MOTOR_RE_RA_V1';
				
				reRaQuery(
					"SELECT * FROM siap_calculo.publicar_version_reglas_dev(':1'::bigint, ':2', ':3')",
					array($id, $refPub, $motor)
				);
				$mensaje = 'Versión N.º ' . $id . ' publicada e inmutable. Ahora puede asignarle un período de vigencia.';
			} elseif ($accion === 'vigencia') {
				/*
				* Establece el período de vigencia para una versión publicada.
				* 1. Valida CSRF, permisos y que la versión esté en estado PUBLISHED.
				* 2. Valida que la fecha `desde` sea válida y que `hasta` (si existe) sea mayor que `desde`.
				* 3. Inserta el registro en `vigencia_reglas` con los datos proporcionados.
				* 4. Si se proporciona fecha `hasta`, cierra la vigencia anterior (si existía) actualizando su `fecha_hasta`.
				* 5. El trigger `auditar_vigencia` registra el cambio en `auditoria`.
				*/
				reRaExigir('version_reglas', 'E');
				$id = reRaId(isset($_POST['version_id']) ? $_POST['version_id'] : '');
				$desde = reRaFecha(isset($_POST['desde']) ? $_POST['desde'] : '', 'Fecha desde', true);
				$hasta = reRaFecha(isset($_POST['hasta']) ? $_POST['hasta'] : '', 'Fecha hasta', false);
				if ($hasta !== '' && $hasta <= $desde) {
					throw new InvalidArgumentException('La fecha hasta (exclusiva) debe ser posterior a la fecha desde.');
				}
				
				$motivoVig = reRaTexto(isset($_POST['motivo']) ? $_POST['motivo'] : '', 'Motivo de vigencia', 2000);

				$vigCreada = reRaQuery(
					"SELECT * FROM siap_calculo.asignar_vigencia_version_dev(':1'::bigint, ':2'::date, NULLIF(':3','')::date, ':4')",
					array($id, $desde, $hasta, $motivoVig)
				)->fetchAssoc();

				$extraCerrada = !empty($vigCreada['vigencia_anterior_cerrada_id']) ? ' Se cerró automáticamente la vigencia abierta anterior en ' . $desde . '.' : '';
				$mensaje = 'Vigencia registrada desde ' . $desde . ($hasta !== '' ? ' hasta ' . $hasta . ' (exclusivo).' : ' (abierta).') . $extraCerrada;
			} else {
				throw new InvalidArgumentException('Acción no permitida.');
			}

			reRaExec('COMMIT');
			$iniciada = false;
			$_SESSION['re_ra_flash'] = $mensaje;

			$destino = reRaPanel($accion, isset($codigo) ? $codigo : '');
			$ubicacion = 're_ra_configuracion.php?version=' . rawurlencode($id);
			$ubicacion .= $destino !== '' ? '&panel=' . rawurlencode($destino) . '#' . rawurlencode($destino) : '';
			header('Location: ' . $ubicacion);
			exit;
		} catch (Throwable $e) {
			if ($iniciada) {
				DB::Exec('ROLLBACK');
			}

			if ($accion === 'crear' || $accion === 'duplicar') {
				$id = $idAnterior;
			}

			$error = $e instanceof InvalidArgumentException ? $e->getMessage() : 'No se guardó el cambio. Revise la instalación, los permisos de la conexión y el registro de errores de PHP.';
		}
	}

	$versiones = reRaFilas(
		reRaQuery(
			"SELECT id,nombre,estado,creada_por,creada_en 
			FROM siap_calculo.version_reglas 
			ORDER BY id DESC"
		)
	);

	if ($id === null && count($versiones) > 0) {
		$id = reRaId($versiones[0]['id']);
	}

	$version = null;
	$parametros = array();
	$reglas = array();
	$vigencias = reRaFilas(
		//reRaQuery(
		//	"SELECT g.id, g.version_id, v.nombre AS version_nombre, g.desde, g.hasta, g.motivo, g.registrada_por, g.registrada_en
		//	FROM siap_calculo.vigencia AS g
		//	JOIN siap_calculo.version_reglas AS v ON v.id = g.version_id
		//	ORDER BY g.desde DESC, g.id DESC"
		//)
		reRaQuery(
			"SELECT g.id, g.version_id, v.nombre AS version_nombre, g.desde, g.hasta, g.motivo, g.registrada_por, g.registrada_en,
					COALESCE(
    					(SELECT NULLIF(btrim(COALESCE(per.per_nombre, '') || ' ' || COALESCE(per.per_apellido, '')), '')
     						FROM public.personales AS per
     						WHERE btrim(COALESCE(per.per_ci::text, '')) <> ''
       						AND (
           							btrim(per.per_ci::text) = btrim(COALESCE(g.registrada_por, ''))
           							OR (
               							btrim(COALESCE(g.registrada_por, '')) ~ '^[0-9]+$'
               							AND regexp_replace(per.per_ci::text, '[^0-9]', '', 'g') = btrim(g.registrada_por)
           							)
       						)
     					ORDER BY CASE WHEN btrim(COALESCE(per.per_estado::text, '')) = '1' THEN 0 ELSE 1 END, per.per_cod DESC
     					LIMIT 1),
    					''
					) AS registrada_por_nombre
			FROM siap_calculo.vigencia AS g
				JOIN siap_calculo.version_reglas AS v ON v.id = g.version_id
			ORDER BY g.desde DESC, g.id DESC"
		)
	);

	if ($id !== null) {
		$version = reRaQuery(
			"SELECT id,nombre,estado,motor_codigo,motor_sha256,contenido_sha256,referencia_aprobacion,publicada_en 
			FROM siap_calculo.version_reglas 
			WHERE id = ':1'::bigint",
			array($id)
		)->fetchAssoc();

		if (!$version) {
			throw new InvalidArgumentException('La versión seleccionada no existe.');
		}

		$parametros = reRaFilas(
			reRaQuery(
				"SELECT d.codigo,d.descripcion,d.tipo,d.editable_rrhh,d.obligatorio,v.duracion_seg,v.numero,v.hora,v.bandera,v.texto,v.referencia
				FROM siap_calculo.parametro_definicion d 
					LEFT JOIN siap_calculo.valor_parametro v ON v.codigo = d.codigo AND v.version_id = ':1'::bigint 
				ORDER BY d.codigo",
				array($id)
			)
		);

		$reglas = reRaFilas(
			reRaQuery(
				"SELECT d.codigo,d.descripcion,d.obligatoria,to_json(d.opciones)::text AS opciones,COALESCE(r.estado,'PENDIENTE') AS estado,r.opcion,COALESCE(r.detalle,'{}'::jsonb)::text AS detalle,r.referencia_respuesta
				FROM siap_calculo.regla_definicion d 
					LEFT JOIN siap_calculo.decision_regla r ON r.codigo = d.codigo AND r.version_id = ':1'::bigint 
				ORDER BY d.codigo",
				array($id)
			)
		);
	}
} catch (Throwable $e) {
	http_response_code(400);
	$error = $e instanceof InvalidArgumentException ? $e->getMessage() : 'No se pudo abrir la configuración. Revise la instalación, los permisos de la conexión y el registro de errores de PHP.';
	$versiones = isset($versiones) ? $versiones : array();
	$vigencias = isset($vigencias) ? $vigencias : array();
	$version = null;
	$parametros = array();
	$reglas = array();
}

$editable = $version && $version['estado'] === 'BORRADOR' && reRaPuede('version_reglas', 'E');
$puedeCrear = reRaPuede('version_reglas', 'A') && reRaPuede('decision_regla', 'A');
$puedeGestionarVigencia = reRaPuede('version_reglas', 'E');

$ayudaParametros = array(
	'RE_TOPE_DIARIO' => 'Máximo de tiempo que puede reconocerse como RE en un solo día.',
	'RE_TOPE_SEMANAL' => 'Máximo acumulado de RE en una semana. En los criterios se define cómo se trata una semana que cruza de mes.',
	'RE_TOPE_MENSUAL' => 'Máximo acumulado de RE en todo el mes.',
	'RA_TOPE_ORDINARIO' => 'Máximo mensual normal de RA, antes de considerar una autorización de ampliación.',
	'RA_AMPLIACION_MAXIMA' => 'Límite extra de RA permitido cuando existe una autorización especial.',
	'MINIMO_EXTRA' => 'Tiempo mínimo adicional exigido después de la jornada para empezar a contar RE o RA (ej.: 01:00:00 = 1 hora).',
	'CORTE_NOCTURNO' => 'Hora del reloj a partir de la cual las horas adicionales pasan de RA 80 % a RA 100 % (ej.: 20:00:00).',
	'COMP_PLAZO_HABILES' => 'Cantidad de días hábiles de plazo para compensar una deuda horaria.'
);
$ayudaReglas = array(
	'MINIMO_EXTRA' => array(
		'¿Qué tiempo se reconoce cuando el funcionario cumple el mínimo exigido?',
		'Define si, al alcanzar el tiempo mínimo adicional (ej. 1 hora), se cuenta todo el tiempo trabajado fuera de hora o solo los minutos que superan ese mínimo.',
		'Ejemplo práctico: si el mínimo exigido es 1 hora y el funcionario trabajó 1 hora y 15 minutos adicionales, ¿se reconocen la 01:15:00 completa o solo los 00:15:00 que pasan de la hora?'
	),
	'FRACCION_TOPES' => array(
		'¿Qué pasa si queda poco margen en el tope de RE?',
		'Describe cómo se reparte el tiempo cuando solo una parte cabe dentro del tope de RE, y si el resto pasa a evaluarse como RA.',
		'Ejemplo práctico: quedan 15 minutos disponibles en el tope de RE y hay 40 minutos adicionales. ¿Qué se hace con los 25 minutos restantes?'
	),
	'COMPENSACION' => array(
		'¿En qué orden se aplican las compensaciones?',
		'Registra qué deuda horaria se descuenta primero, qué plazo se considera y cómo se trata el excedente.',
		'Ejemplo práctico: una persona tiene una deuda de llegada tardía y trabaja tiempo extra. ¿Se cubre primero la deuda antes de contar RE/RA?'
	),
	'COMISION' => array(
		'¿Cómo se integran las comisiones de servicio?',
		'Explica qué tramos de una comisión autorizada se consideran y cómo se evita duplicar tiempo que también aparece en una marcación.',
		'Ejemplo práctico: una comisión y una marcación cubren parte del mismo horario. Define cómo se cuenta una sola vez.'
	),
	'HORAS_MANUALES' => array(
		'¿Las horas cargadas manualmente son por día o por todo el período?',
		'Indica cómo leer la cantidad ingresada manualmente cuando una ocurrencia abarca varias fechas.',
		'Ejemplo práctico: una carga de 2 horas abarca dos fechas. ¿Son 2 horas en cada día o 2 horas en total?'
	),
	'AUTORIZACION' => array(
		'¿Qué autorización respalda el reconocimiento?',
		'Detalla el documento o aprobación exigida para reconocer RE o RA y su alcance.',
		'Ejemplo práctico: existe una resolución o memorándum que autoriza horas adicionales para una fecha o dependencia.'
	),
	'SEMANA' => array(
		'¿Cómo se cuenta una semana que cruza de mes?',
		'Indica si el tope semanal de RE se evalúa sobre la semana completa de lunes a domingo o solo sobre los días que caen dentro del mes.',
		'Ejemplo práctico: el lunes cae en un mes y el viernes en el siguiente. Define qué días se suman para el tope semanal.'
	)
);
$etiquetas = array(
	'UMBRAL_INCLUYE_PRIMERA_HORA' => 'Contar todo el tiempo adicional completo al cumplir el mínimo (ej.: 01:15:00)',
	'EXCLUYE_PRIMERA_HORA' => 'Contar solo el tiempo que supera el mínimo exigido (ej.: solo 00:15:00)',
	'RE_PARTIAL_RESTO_EVALUAR_RA' => 'Completar RE hasta el tope y pasar el resto a RA',
	'OTRA_DEFINICION_VALIDADA' => 'Otro criterio confirmado, explicado en la respuesta',
	'ORDEN_VALIDADO' => 'Registrar el orden de compensación confirmado',
	'SEGMENTOS_VALIDADOS' => 'Registrar el tratamiento de comisiones confirmado',
	'POR_DIA' => 'La cantidad corresponde a cada día',
	'TOTAL_RANGO' => 'La cantidad corresponde al total del período',
	'CONTROL_VALIDADO' => 'Registrar los requisitos de autorización confirmados',
	'ISO_COMPLETA' => 'Semana completa de lunes a domingo',
	'RECORTADA_AL_MES' => 'Solo los días de la semana que pertenecen al mes'
);

function reRaOrdenarPresentacion($filas, $orden)
{
	$porCodigo = array_column($filas, null, 'codigo');
	$ordenadas = array();
	foreach ($orden as $codigo) {
		if (isset($porCodigo[$codigo])) {
			$ordenadas[] = $porCodigo[$codigo];
			unset($porCodigo[$codigo]);
		}
	}
	return array_merge($ordenadas, array_values($porCodigo));
}

$parametros = reRaOrdenarPresentacion($parametros, array_keys($ayudaParametros));
$reglas = reRaOrdenarPresentacion($reglas, array_keys($ayudaReglas));
$paramCargados = 0;
$reglasConfirmadas = 0;
$paneles = array('publicacion-vigencia' => true);
$valoresPendientes = array();
$respuestasPendientes = array();

foreach ($parametros as $p) {
	$tieneValor = reRaValorVisible($p) !== '';
	if ($tieneValor) {
		$paramCargados++;
	}
	$ficha = 'param-' . $p['codigo'];
	$paneles[$ficha] = true;
	if (reRaBool($p['obligatorio'])) {
		$faltantes = array();
		if (!$tieneValor) {
			$faltantes[] = 'Falta cargar el valor.';
		}
		if (trim((string)$p['referencia']) === '') {
			$faltantes[] = 'Falta indicar su fuente.';
		}
		if ($faltantes) {
			$valoresPendientes[] = array('titulo' => $p['descripcion'], 'ficha' => $ficha, 'faltantes' => $faltantes);
		}
	}
}

foreach ($reglas as $r) {
	if ($r['estado'] === 'VALIDADA') {
		$reglasConfirmadas++;
	}

	$ficha = 'regla-' . $r['codigo'];
	$paneles[$ficha] = true;
	if (!reRaBool($r['obligatoria'])) {
		continue;
	}

	$faltantes = array();
	if ($r['estado'] !== 'VALIDADA') {
		$faltantes[] = 'Falta registrar la confirmación de RRHH.';
	} else {
		$opcionesRevision = json_decode($r['opciones'], true);
		$detalleRevision = json_decode($r['detalle']);
		if (!is_array($opcionesRevision) || !is_string($r['opcion']) || !in_array($r['opcion'], $opcionesRevision, true)) {
			$faltantes[] = 'Falta seleccionar un criterio disponible.';
		}

		if (!is_object($detalleRevision) || !isset($detalleRevision->respuesta_rrhh) || !is_string($detalleRevision->respuesta_rrhh) || trim($detalleRevision->respuesta_rrhh) === '') {
			$faltantes[] = 'Falta escribir la respuesta.';
		}

		if (trim((string)$r['referencia_respuesta']) === '') {
			$faltantes[] = 'Falta indicar su fuente.';
		}
	}

	if ($faltantes) {
		$titulo = isset($ayudaReglas[$r['codigo']]) ? $ayudaReglas[$r['codigo']][0] : $r['descripcion'];
		$respuestasPendientes[] = array('titulo' => $titulo, 'ficha' => $ficha, 'faltantes' => $faltantes);
	}
}

$listaParaPublicar = $editable && count($valoresPendientes) === 0 && count($respuestasPendientes) === 0 && count($parametros) > 0 && count($reglas) > 0;
$panel = isset($_GET['panel']) && is_string($_GET['panel']) ? $_GET['panel'] : '';
$creacionFallida = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$accionVista = isset($_POST['accion']) ? $_POST['accion'] : '';
	$codigoVista = isset($_POST['codigo']) && is_string($_POST['codigo']) ? $_POST['codigo'] : '';
	$panel = reRaPanel($accionVista, $codigoVista);
	$creacionFallida = $error !== '' && ($accionVista === 'crear' || $accionVista === 'duplicar');
}
$alertaEnPanel = isset($paneles[$panel]);
$nombreNuevo = $creacionFallida && isset($_POST['nombre']) && is_string($_POST['nombre']) ? $_POST['nombre'] : '';
?>

<!doctype html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Configuración de RE y RA · SIAP</title>
	<style>
		:root{color-scheme:light;--text:#172a3b;--muted:#41566a;--line:#cbd8e4;--paper:#fff;--accent:#10568a;--accent-dark:#0a416b;--blue:#eaf3fb;--green:#e3f5eb;--amber:#fff3d8;--red:#ffe9e7}
		*{box-sizing:border-box}body{margin:0;background:#f3f6fa;color:var(--text);font:16px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif}
		main{max-width:980px;margin:0 auto;padding:26px clamp(14px,4vw,36px) 64px}
		h1,h2,h3,p{margin:0}h1{font-size:clamp(1.85rem,4vw,2.55rem);line-height:1.13}h2{font-size:1.35rem;line-height:1.3}h3{font-size:1.05rem}p+p{margin-top:8px}
		a{color:var(--accent-dark)}a:hover{text-decoration-thickness:2px}
		:focus-visible{outline:3px solid #1469ab;outline-offset:3px}
		.back{display:inline-block;margin-bottom:16px;font-weight:650}.intro{margin-top:12px;max-width:70ch;color:var(--muted)}
		.aviso,.mensaje,.error{padding:12px 15px;border-radius:9px;margin-top:16px}
		.aviso{background:var(--blue);border-left:4px solid #2d6a96}
		.mensaje{background:var(--green);color:#124331}.error{background:var(--red);color:#7a2222}
		.seccion{margin-top:28px}.seccion>p{margin-top:7px;color:var(--muted)}
		.panel{background:var(--paper);border:1px solid var(--line);border-radius:12px;padding:18px}
		.panel+.panel{margin-top:14px}
		.version-nav{display:flex;flex-wrap:wrap;align-items:end;gap:10px;margin-top:14px}.version-nav>div{flex:1 1 16rem;min-width:0}
		.version-nav button{margin:0}.seleccion{margin-top:15px;background:var(--blue);overflow-wrap:anywhere}
		.seleccion h3{margin-top:7px;font-size:1.18rem}.seleccion p{margin-top:6px;color:var(--muted)}
		.progreso{display:flex;flex-wrap:wrap;gap:7px 18px;margin:12px 0 0;padding:0;list-style:none;font-size:.95rem}
		.nav{display:flex;flex-wrap:wrap;gap:8px 16px;margin-top:12px}
		.nav a{font-weight:650}.crear{margin-top:12px}.crear>summary{cursor:pointer;font-weight:650;color:var(--accent-dark)}
		.crear form{margin-top:10px}
		.lista{display:grid;gap:8px;margin-top:13px}.item{background:var(--paper);border:1px solid var(--line);border-radius:9px;scroll-margin-top:14px}
		.item:target{border-color:#2d6a96;box-shadow:0 0 0 1px #2d6a96}
		.item>summary{cursor:pointer;padding:12px 14px;font-weight:650;list-style:none}
		.item>summary::-webkit-details-marker{display:none}.fila{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
		.fila::before{content:"+";width:1rem;text-align:center;color:var(--accent-dark);font-size:1.2rem;line-height:1}
		.item[open]>.fila::before{content:"−"}.item[open]>summary{border-bottom:1px solid var(--line)}
		.titulo{flex:1 1 16rem;min-width:0;overflow-wrap:anywhere}
		.pildora{display:inline-block;border-radius:999px;padding:3px 9px;font-size:.84rem;font-weight:650;line-height:1.4;max-width:100%;overflow-wrap:anywhere}
		.pildora-pendiente{background:var(--amber);color:#5c4009}.pildora-ok{background:var(--green);color:#154935}.pildora-neutra{background:#edf2f7;color:#334b60}
		.contenido{padding:14px}.ayuda{display:block;color:var(--muted);font-size:.91rem;margin-top:4px}
		.ejemplo{margin-top:10px;padding:9px 11px;background:#f0f5fa;border-radius:7px;color:#314960;font-size:.94rem}
		label{display:block;font-weight:650;margin:11px 0 4px}.version-nav label{margin:0 0 4px}
		input,select,textarea{width:100%;font:inherit;color:var(--text);background:#fff;border:1px solid #8ca2b6;border-radius:6px;padding:8px 10px}
		input::placeholder,textarea::placeholder{color:#566c81;opacity:1}
		textarea{resize:vertical;min-height:4.5rem}textarea.respuesta{min-height:7rem}.valor{max-width:20rem}
		button{margin-top:12px;min-height:42px;padding:8px 14px;border-radius:7px;border:1px solid var(--accent);background:var(--accent);color:#fff;font:inherit;font-weight:650;cursor:pointer}
		button:hover{background:var(--accent-dark)}
		.dato{margin-top:11px;white-space:pre-wrap;overflow-wrap:anywhere}.sin-datos{margin-top:12px;color:var(--muted)}
		.revision-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:14px}
		.revision-lista{margin:10px 0 0;padding-left:1.2rem}.revision-lista li+li{margin-top:9px}
		.revision-lista a{font-weight:650;overflow-wrap:anywhere}
		.grid-fechas{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
		table{width:100%;border-collapse:collapse;margin-top:12px;font-size:.93rem}
		th,td{padding:8px 10px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
		th{background:#f7fafc;color:var(--muted);font-size:.85rem}
		@media(max-width:650px){.revision-grid,.grid-fechas{grid-template-columns:minmax(0,1fr)}}
		@media(max-width:480px){.version-nav button{width:100%}.panel{padding:14px}.titulo{flex-basis:calc(100% - 2rem)}.fila>.pildora{margin-left:24px}}
	</style>
</head>
<body>
	<main>
		<a href="personales_list.php" class="back">← Volver al SIAP</a>
		<h1>Configuración de RE y RA</h1>
		<p class="intro">
			Administra versiones de parámetros, criterios validados por RRHH, publicación 
			inmutable y rangos de vigencia.
		</p>

		<?php 
		if (!$alertaEnPanel && $mensaje !== '') { 
			?>
			<div role="status" class="mensaje"><?= reRaEsc($mensaje) ?></div>
			<?php 
		} 
		
		if (!$alertaEnPanel && $error !== '') { 
			?>
			<div role="alert" class="error"><?= reRaEsc($error) ?></div>
			<?php 
		} 
		?>
		
		<section class="seccion" aria-labelledby="paso-version">
			<h2 id="paso-version">1. Elegir o crear una versión de trabajo</h2>
			<p>
				Una versión publicada es inmutable. Para modificar parámetros aprobados, 
				duplica la versión hacia un nuevo borrador.
			</p>
			<?php 
			if ($versiones) { 
				?>
				<form method="get" action="re_ra_configuracion.php" class="version-nav">
					<div>
						<label for="version">Versión</label>
						<select id="version" name="version">
							<?php 
							if (!$version) { 
								?><option value="" selected disabled>Selecciona una versión</option><?php 
							} 
							 
							foreach ($versiones as $v) { 
								?>
								<option value="<?= reRaEsc($v['id']) ?>" <?= $version && (string)$v['id'] === (string)$version['id'] ? 'selected' : '' ?>><?= reRaEsc($v['nombre']) ?> · N.º <?= reRaEsc($v['id']) ?> · <?= reRaEsc($v['estado'] === 'BORRADOR' ? 'Borrador' : 'Publicada') ?></option>
								<?php 
							} 
							?>
						</select>
					</div>
					<button type="submit">Abrir versión</button>
				</form>
				<?php 
			} else { 
				?>
				<p class="sin-datos">Todavía no hay versiones disponibles.</p>
				<?php 
			} 
		
			if ($puedeCrear) { 
				?>
				<details class="panel crear" <?= !$versiones || $creacionFallida ? 'open' : '' ?>>
					<summary><?= $versiones ? 'Crear borrador nuevo o duplicar versión actual' : 'Crear un borrador' ?></summary>
					<form method="post" action="re_ra_configuracion.php<?= $version ? '?version=' . reRaEsc(rawurlencode($version['id'])) : '' ?>">
						<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
						<input type="hidden" name="accion" value="crear">
						<label for="nombre_version">Crear borrador vacío</label>
						<input id="nombre_version" name="nombre" maxlength="200" required value="<?= reRaEsc($nombreNuevo) ?>" placeholder="Ej.: Política RE/RA 2026">
						<button type="submit">Crear borrador vacío</button>
					</form>
					<?php 
					if ($version) { 
						?>
						<hr style="border:0;border-top:1px solid var(--line);margin:16px 0">
						<form method="post" action="re_ra_configuracion.php?version=<?= reRaEsc(rawurlencode($version['id'])) ?>">
							<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
							<input type="hidden" name="accion" value="duplicar">
							<input type="hidden" name="version_origen_id" value="<?= reRaEsc($version['id']) ?>">
							<label for="nombre_duplicado">Duplicar versión N.º <?= reRaEsc($version['id']) ?> (conserva sus valores y respuestas)</label>
							<input id="nombre_duplicado" name="nombre" maxlength="200" required placeholder="Ej.: <?= reRaEsc($version['nombre']) ?> (Copia)">
							<button type="submit">Duplicar hacia nuevo borrador</button>
						</form>
						<?php 
					} 
					?>
				</details>
				<?php 
			} 
		
			if ($version) { 
				?>
				<div class="panel seleccion" id="version-elegida">
					<span class="pildora <?= $version['estado'] === 'PUBLICADA' ? 'pildora-ok' : 'pildora-neutra' ?>">Versión N.º <?= reRaEsc($version['id']) ?> · <?= reRaEsc($version['estado'] === 'BORRADOR' ? 'Borrador' : 'Publicada (Inmutable)') ?></span>
					<h3><?= reRaEsc($version['nombre']) ?></h3>
					<p><?= $editable ? 'En edición: los cambios se guardarán en este borrador.' : 'Solo lectura: esta versión ya fue publicada o tu cuenta es de consulta.' ?></p>
					<ul class="progreso">
						<li><strong><?= $paramCargados ?>/<?= count($parametros) ?></strong> parámetros cargados</li>
						<li><strong><?= $reglasConfirmadas ?>/<?= count($reglas) ?></strong> respuestas confirmadas</li>
					</ul>
					<nav class="nav" aria-label="Ir a un paso de la configuración">
						<a href="#valores">2. Cargar valores</a>
						<a href="#criterios">3. Registrar respuestas</a>
						<a href="#revision">4. Revisar pendientes</a>
						<a href="#publicacion-vigencia">5. Publicación y vigencias</a>
					</nav>
				</div>
				<?php 
			} 
			?>
		</section>

		<?php 
		if ($version) {
			?>
			<section class="seccion" id="valores" aria-labelledby="paso-valores">
				<h2 id="paso-valores">2. Cargar los valores</h2>
				<p>
					Abre el parámetro que quieres completar. Escribe el valor y 
					la fuente que lo respalda.
				</p>
				<div class="lista">
					<?php 
					foreach ($parametros as $p) {
						$codigo = $p['codigo'];
						$destino = 'param-' . $codigo;
						$visible = reRaValorVisible($p);
						$cargado = $visible !== '';
						$puede = $editable && reRaBool($p['editable_rrhh']) && reRaPuede('valor_parametro', $p['referencia'] === null ? 'A' : 'E');
						$valorFormulario = reRaConservar('parametro', $codigo, 'valor', $visible);
						$refFormulario = reRaConservar('parametro', $codigo, 'referencia', $p['referencia']);
						$etiquetaValor = 'Valor';
						$formato = '';

						if ($p['tipo'] === 'DURACION') {
							$etiquetaValor = 'Duración (HH:MM:SS)';
							$formato = 'Escribe horas, minutos y segundos. Ejemplo: 02:00:00 = 2 horas.';
						} elseif ($p['tipo'] === 'HORA') {
							$etiquetaValor = 'Hora local de inicio';
							$formato = 'Indica una hora del reloj (ej. 20:00:00).';
						} elseif ($codigo === 'COMP_PLAZO_HABILES') {
							$etiquetaValor = 'Cantidad de días hábiles';
							$formato = 'Escribe un número entero de días hábiles.';
						}
						?>
						<details class="item" id="<?= reRaEsc($destino) ?>" <?= $panel === $destino ? 'open' : '' ?>>
							<summary class="fila">
								<span class="titulo"><?= reRaEsc($p['descripcion']) ?></span>
								<span class="pildora <?= $cargado ? 'pildora-ok' : 'pildora-pendiente' ?>"><?= reRaEsc($cargado ? 'Cargado: ' . $visible : 'Sin cargar') ?></span>
							</summary>
							<div class="contenido">
								<?php 
								if (isset($ayudaParametros[$codigo])) { 
									?><p><?= reRaEsc($ayudaParametros[$codigo]) ?></p><?php 
								} 
								
								if ($panel === $destino && $mensaje !== '') { 
									?><div role="status" class="mensaje"><?= reRaEsc($mensaje) ?></div><?php 
								} 
								
								if ($panel === $destino && $error !== '') { 
									?><div role="alert" class="error"><?= reRaEsc($error) ?></div><?php 
								} 
							
								if ($puede) { 
									?>
									<form method="post" action="re_ra_configuracion.php?version=<?= reRaEsc(rawurlencode($version['id'])) ?>#<?= reRaEsc($destino) ?>">
										<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
										<input type="hidden" name="accion" value="parametro">
										<input type="hidden" name="version_id" value="<?= reRaEsc($version['id']) ?>">
										<input type="hidden" name="codigo" value="<?= reRaEsc($codigo) ?>">
										<label for="p_<?= reRaEsc($codigo) ?>"><?= reRaEsc($etiquetaValor) ?></label>
										<?php 
										if ($p['tipo'] === 'BOOLEANO') { 
											?>
											<select class="valor" id="p_<?= reRaEsc($codigo) ?>" name="valor" required>
												<option value="">Selecciona</option>
												<option value="SI" <?= $valorFormulario === 'SI' ? 'selected' : '' ?>>Sí</option>
												<option value="NO" <?= $valorFormulario === 'NO' ? 'selected' : '' ?>>No</option>
											</select>
											<?php 
										} else { 
											?>
											<input class="valor" id="p_<?= reRaEsc($codigo) ?>" name="valor" required value="<?= reRaEsc($valorFormulario) ?>" <?= $formato !== '' ? 'aria-describedby="formato_' . reRaEsc($codigo) . '"' : '' ?>
											<?php 
											if ($p['tipo'] === 'HORA') { 
												?>type="time" step="1" <?php 
											} elseif ($p['tipo'] === 'DURACION') {
												?>type="text" maxlength="12" placeholder="Ej.: 02:00:00" pattern="[0-9]{1,6}:[0-5][0-9]:[0-5][0-9]" title="Formato requerido: HH:MM:SS (ejemplo: 02:00:00)" <?php 
											} elseif ($codigo === 'COMP_PLAZO_HABILES') { 
												?>type="text" inputmode="numeric" maxlength="9" pattern="(0|[1-9][0-9]{0,8})" <?php 
											} else { 
												?>type="text" maxlength="2000" <?php 
											} ?>>
											<?php 
										} 
									
										if ($formato !== '') { 
											?><small class="ayuda" id="formato_<?= reRaEsc($codigo) ?>"><?= reRaEsc($formato) ?></small><?php 
										} 
										?>
										<label for="ref_<?= reRaEsc($codigo) ?>">Fuente del valor</label>
										<textarea id="ref_<?= reRaEsc($codigo) ?>" name="referencia" required maxlength="2000" placeholder="Ej.: Resolución MTESS N.º 61/2026"><?= reRaEsc($refFormulario) ?></textarea>
										<button type="submit">Guardar este valor</button>
									</form>
									<?php 
								} else { 
									?>
									<p class="dato"><?= $cargado ? 'Valor guardado: ' . reRaEsc($visible) : 'Aún no se cargó un valor.' ?></p>
									<?php 
									if ($p['referencia'] !== null && $p['referencia'] !== '') { 
										?><p class="dato"><strong>Fuente:</strong> <?= reRaEsc($p['referencia']) ?></p><?php 
									} 
								} 
								?>
							</div>
						</details>
						<?php 
					} 
					?>
				</div>
			</section>

			<section class="seccion" id="criterios" aria-labelledby="paso-criterios">
				<h2 id="paso-criterios">3. Registrar las respuestas de RRHH</h2>
				<p>
					Para confirmar una respuesta, selecciona el criterio, escribe la explicación 
					y anota su respaldo.
				</p>
				<div class="lista">
					<?php 
					foreach ($reglas as $r) {
						$codigo = $r['codigo'];
						$destino = 'regla-' . $codigo;
						$guia = isset($ayudaReglas[$codigo]) ? $ayudaReglas[$codigo] : array($r['descripcion'], '', '');
						$detalle = json_decode($r['detalle']);
						$respuesta = is_object($detalle) && isset($detalle->respuesta_rrhh) && is_string($detalle->respuesta_rrhh) ? $detalle->respuesta_rrhh : '';
						$respuestaFormulario = reRaConservar('decision', $codigo, 'respuesta', $respuesta);
						$estadoFormulario = reRaConservar('decision', $codigo, 'estado', $r['estado']);
						$opcionFormulario = reRaConservar('decision', $codigo, 'opcion', $r['opcion']);
						$refFormulario = reRaConservar('decision', $codigo, 'referencia', $r['referencia_respuesta']);
						$opciones = json_decode($r['opciones'], true);
						$opciones = is_array($opciones) ? $opciones : array();
						$validada = $r['estado'] === 'VALIDADA';
						$puede = $editable && reRaPuede('decision_regla', 'E');
						?>
						<details class="item" id="<?= reRaEsc($destino) ?>" <?= $panel === $destino ? 'open' : '' ?>>
							<summary class="fila">
								<span class="titulo"><?= reRaEsc($guia[0]) ?></span>
								<span class="pildora <?= $validada ? 'pildora-ok' : 'pildora-pendiente' ?>"><?= $validada ? 'Confirmada por RRHH' : 'Pendiente' ?></span>
							</summary>
							<div class="contenido">
								<?php 
								if ($guia[1] !== '') { 
									?><p><?= reRaEsc($guia[1]) ?></p><?php 
								} 
								
								if ($guia[2] !== '') { 
									?><p class="ejemplo"><?= reRaEsc($guia[2]) ?></p><?php 
								} 
							
								if ($panel === $destino && $mensaje !== '') { 
									?><div role="status" class="mensaje"><?= reRaEsc($mensaje) ?></div><?php 
								} 
								
								if ($panel === $destino && $error !== '') { 
									?><div role="alert" class="error"><?= reRaEsc($error) ?></div><?php 
								} 
						
								if ($puede) { 
									?>
									<form method="post" action="re_ra_configuracion.php?version=<?= reRaEsc(rawurlencode($version['id'])) ?>#<?= reRaEsc($destino) ?>">
										<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
										<input type="hidden" name="accion" value="decision">
										<input type="hidden" name="version_id" value="<?= reRaEsc($version['id']) ?>">
										<input type="hidden" name="codigo" value="<?= reRaEsc($codigo) ?>">
										<label for="op_<?= reRaEsc($codigo) ?>">Criterio indicado por RRHH</label>
										<select id="op_<?= reRaEsc($codigo) ?>" name="opcion">
											<option value="">Sin definición todavía</option>
											<?php 
											foreach ($opciones as $o) { 
												?>
												<option value="<?= reRaEsc($o) ?>" <?= $opcionFormulario === $o ? 'selected' : '' ?>><?= reRaEsc(isset($etiquetas[$o]) ? $etiquetas[$o] : $o) ?></option>
												<?php 
											} 
											?>
										</select>
										<label for="res_<?= reRaEsc($codigo) ?>">Respuesta de RRHH o nota pendiente</label>
										<textarea class="respuesta" id="res_<?= reRaEsc($codigo) ?>" name="respuesta" maxlength="12000" placeholder="Describe cómo debe resolverse el caso."><?= reRaEsc($respuestaFormulario) ?></textarea>
										<label for="rr_<?= reRaEsc($codigo) ?>">Fuente de la respuesta</label>
										<input id="rr_<?= reRaEsc($codigo) ?>" name="referencia" maxlength="2000" value="<?= reRaEsc($refFormulario) ?>" placeholder="Ej.: Minuta DGTH 16/06/2026 / Res. 61">
										<label for="estado_<?= reRaEsc($codigo) ?>">Estado de la respuesta</label>
										<select id="estado_<?= reRaEsc($codigo) ?>" name="estado">
											<option value="PENDIENTE" <?= $estadoFormulario === 'PENDIENTE' ? 'selected' : '' ?>>Pendiente</option>
											<option value="VALIDADA" <?= $estadoFormulario === 'VALIDADA' ? 'selected' : '' ?>>Confirmada por RRHH</option>
										</select>
										<button type="submit">Guardar esta respuesta</button>
									</form>
									<?php 
								} else {
									if ($r['opcion'] !== null && $r['opcion'] !== '') { 
										?><p class="dato"><strong>Criterio:</strong> <?= reRaEsc(isset($etiquetas[$r['opcion']]) ? $etiquetas[$r['opcion']] : $r['opcion']) ?></p><?php 
									} 
									?>
									<p class="dato"><?= $respuesta !== '' ? reRaEsc($respuesta) : 'Aún no se registró una respuesta.' ?></p>
									<?php 
									if ($r['referencia_respuesta'] !== null && $r['referencia_respuesta'] !== '') { 
										?><p class="dato"><strong>Fuente:</strong> <?= reRaEsc($r['referencia_respuesta']) ?></p><?php 
									} 
								} 
								?>
							</div>
						</details>
						<?php 
					} 
					?>
				</div>
			</section>

			<section class="seccion" id="revision" aria-labelledby="paso-revision">
				<h2 id="paso-revision">4. Revisar pendientes</h2>
				<p>Revisa los datos obligatorios antes de publicar la versión.</p>
				<div class="revision-grid">
					<?php 
					foreach (array(
						'Valores obligatorios' => $valoresPendientes,
						'Respuestas obligatorias' => $respuestasPendientes
					) as $tituloRevision => $listaRevision) { 
						?>
						<div class="panel">
							<h3><?= reRaEsc($tituloRevision) ?></h3>
							<p class="ayuda">Pendientes: <strong><?= count($listaRevision) ?></strong></p>
							<?php 
							if ($listaRevision) { 
								?>
								<ul class="revision-lista">
									<?php 
									foreach ($listaRevision as $entradaRevision) { 
										?>
										<li>
											<a href="?version=<?= reRaEsc(rawurlencode($version['id'])) ?>&amp;panel=<?= reRaEsc(rawurlencode($entradaRevision['ficha'])) ?>#<?= reRaEsc(rawurlencode($entradaRevision['ficha'])) ?>"><?= reRaEsc($entradaRevision['titulo']) ?></a>
											<small class="ayuda"><?= reRaEsc(implode(' ', $entradaRevision['faltantes'])) ?></small>
										</li>
										<?php 
									} 
									?>
								</ul>
								<?php 
							} else { 
								?>
								<p class="dato">Sin pendientes en esta sección.</p>
								<?php 
							} 
							?>
						</div>
						<?php 
					} 
					?>
				</div>
			</section>

			<section class="seccion" id="publicacion-vigencia" aria-labelledby="paso-publicacion">
				<h2 id="paso-publicacion">5. Publicar versión y gestionar vigencias</h2>
				<?php 
				if ($panel === 'publicacion-vigencia' && $mensaje !== '') { 
					?>
					<div role="status" class="mensaje"><?= reRaEsc($mensaje) ?></div>
					<?php 
				} 
				
				if ($panel === 'publicacion-vigencia' && $error !== '') { 
					?>
					<div role="alert" class="error"><?= reRaEsc($error) ?></div>
					<?php 
				} 
		
				if ($version['estado'] === 'BORRADOR') { 
					?>
					<div class="panel">
						<h3>Publicar borrador N.º <?= reRaEsc($version['id']) ?></h3>
						<?php 
						if ($listaParaPublicar) { 
							?>
							<p class="ayuda">Todos los parámetros y respuestas obligatorias están completos. Al publicar, esta versión quedará inmutable y habilitada para asignarle vigencia.</p>
							<form method="post" action="re_ra_configuracion.php?version=<?= reRaEsc(rawurlencode($version['id'])) ?>#publicacion-vigencia">
								<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
								<input type="hidden" name="accion" value="publicar">
								<input type="hidden" name="version_id" value="<?= reRaEsc($version['id']) ?>">
								<!-- <label for="motor_codigo">Código de motor compatible</label>
								<input id="motor_codigo" name="motor_codigo" value="MOTOR_RE_RA_V1" maxlength="100" required class="valor"> -->
								<input type="hidden" name="motor_codigo" value="MOTOR_RE_RA_V1">
								<label for="ref_aprobacion">Documento o referencia de aprobación</label>
								<input id="ref_aprobacion" name="referencia_aprobacion" maxlength="2000" required placeholder="Ej.: Resolución MTESS N.º 61/2026 y validación DGTH">
								<button type="submit">Publicar versión (inmutable)</button>
							</form>
							<?php 
						} else { 
							?>
							<p class="aviso">
								Para habilitar la publicación, completá todos los parámetros y confirmá 
								todas las respuestas obligatorias en el paso 4 
								(Pendientes actuales: <?= count($valoresPendientes) ?> valores 
								y <?= count($respuestasPendientes) ?> respuestas).
							</p>
							<?php 
						} 
						?>
					</div>
					<?php 
				} else { 
					?>
					<div class="panel">
						<h3>Versión publicada</h3>
						<p class="ayuda">Publicada el: <?= reRaEsc($version['publicada_en']) ?></p>
						<?php 
						if ($puedeGestionarVigencia) { 
							?>
							<hr style="border:0;border-top:1px solid var(--line);margin:14px 0">
							<h3>Asignar rango de vigencia a esta versión</h3>
							<p class="ayuda">Rango semiabierto <code>[desde, hasta)</code>. Si dejás <strong>Hasta</strong> vacío, queda abierta y cierra automáticamente la vigencia abierta anterior.</p>
							<form method="post" action="re_ra_configuracion.php?version=<?= reRaEsc(rawurlencode($version['id'])) ?>#publicacion-vigencia">
								<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
								<input type="hidden" name="accion" value="vigencia">
								<input type="hidden" name="version_id" value="<?= reRaEsc($version['id']) ?>">
								<div class="grid-fechas">
									<div>
										<label for="vig_desde">Vigente desde (inclusive)</label>
										<input type="date" id="vig_desde" name="desde" required>
									</div>
									<div>
										<label for="vig_hasta">Hasta (exclusivo, opcional)</label>
										<input type="date" id="vig_hasta" name="hasta">
									</div>
								</div>
								<label for="vig_motivo">Motivo / respaldo de la vigencia</label>
								<input id="vig_motivo" name="motivo" maxlength="2000" required placeholder="Ej.: Vigencia inicial para cierre de septiembre 2026">
								<button type="submit">Asignar vigencia</button>
							</form>
							<?php 
						} 
						?>
					</div>
					<?php 
				} 
				?>

				<div class="panel">
					<h3>Historial de vigencias institucionales</h3>
					<?php 
					if ($vigencias) { 
						?>
						<table>
							<thead>
								<tr>
									<th>ID</th>
									<th>Versión</th>
									<th>Desde</th>
									<th>Hasta (excl.)</th>
									<th>Motivo</th>
									<th>Registrada por</th>
									<th>Cédula</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								foreach ($vigencias as $g) { 
									?>
									<tr>
										<td><?= reRaEsc($g['id']) ?></td>
										<td>N.º <?= reRaEsc($g['version_id']) ?> · <?= reRaEsc($g['version_nombre']) ?></td>
										<td><?= reRaEsc($g['desde']) ?></td>
										<td><?= $g['hasta'] !== null && $g['hasta'] !== '' ? reRaEsc($g['hasta']) : 'Abierta' ?></td>
										<td><?= reRaEsc($g['motivo']) ?></td>
										<!-- <td><?= reRaEsc($g['registrada_por']) ?></td> -->
										<td><?= ($g['registrada_por_nombre'] ?? '') !== '' ? reRaEsc($g['registrada_por_nombre']) : '—' ?></td>
										<td><?= reRaEsc($g['registrada_por']) ?></td>
									</tr>
									<?php 
								} 
								?>
							</tbody>
						</table>
						<?php 
					} else { 
						?>
						<p class="sin-datos">Todavía no hay vigencias asignadas. Publicá una versión y asignale su fecha de inicio.</p>
						<?php 
					} 
					?>
				</div>
			</section>
			<?php 
		} 
		?>
	</main>
</body>
</html>