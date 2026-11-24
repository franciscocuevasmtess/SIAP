<?php

/** 
 * Este archivo es el punto de entrada principal del módulo de configuración de RE/RA.
 * Maneja las acciones GET y POST del módulo.
 * Incluye las funciones de ayuda para el módulo de configuración de RE/RA.
 * Se encarga de la seguridad, las consultas a la base de datos y el manejo de errores.
 * Incluye la lógica de negocio del módulo de configuración de RE/RA.
 * Incluye la definición de parámetros, reglas, criterios y resultados.
 * Control de versiones y estados.
 * Manejo de sesiones y errores.
 * Validaciones de formularios.
 * Consulta a la base de datos.
 * 
 * @package SIAP
 * @filesource re_ra_configuracion.php
 */

// require_once de dbcommon.php y re_ra_config_core.php
require_once __DIR__ . '/include/dbcommon.php';
require_once __DIR__ . '/include/re_ra_config_core.php';

/**
 * Si no está logueado, redirige a login.php
 */
if (!Security::hasLogin() || !Security::isLoggedIn()) {
	header('Location: login.php');
	exit;
}

/**
 * Verifica si el usuario tiene permiso para realizar una operación en una tabla.
 * @param string $tabla Nombre de la tabla.
 * @param string $permiso Permiso a verificar (S, E, M, A).
 * @return bool true si tiene permiso, false en caso contrario.
 */
function reRaPuede($tabla, $permiso)
{
	$permisos = Security::getPermissions('siap_calculo.' . $tabla);
	return !empty($permisos[$permiso]);
}

/**
 * Lanza una excepción si el usuario no tiene permiso para la operación.
 * @param string $tabla Nombre de la tabla.
 * @param string $permiso Permiso a verificar (S, E, M, A).
 * @throws InvalidArgumentException si no tiene permiso.
 */
function reRaExigir($tabla, $permiso)
{
	if (!reRaPuede($tabla, $permiso)) {
		throw new InvalidArgumentException('Su usuario no tiene permiso para esta operación.');
	}
}

/**
 * Ejecuta una consulta preparada y devuelve el resultado.
 * @param string $plantilla Plantilla de consulta preparada.
 * @param array $argumentos Argumentos para la plantilla.
 * @return array Resultado de la consulta.
 */
function reRaQuery($plantilla, $argumentos = array())
{
	$sql = call_user_func_array(array('DB', 'PrepareSQL'), array_merge(array($plantilla), $argumentos));
	$rs = DB::Query($sql);
	if ($rs === false || $rs === null) {
		error_log('SIAP RE/RA configuración: ' . DB::LastError());
		throw new RuntimeException('No se pudo completar la operación. Revise la instalación y los permisos de la conexión.');
	}
	return $rs;
}

/**
 * Ejecuta una sentencia SQL y lanza una excepción si falla.
 * @param string $sql Sentencia SQL a ejecutar.
 * @throws RuntimeException si la ejecución falla.
 */
function reRaExec($sql)
{
	if (!DB::Exec($sql)) {
		error_log('SIAP RE/RA configuración: ' . DB::LastError());
		throw new RuntimeException('No se pudo completar la transacción.');
	}
}


/**
 * Convierte un resultado de consulta en un array de filas.
 * @param object $rs Resultado de consulta.
 * @return array Array de filas.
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
 * Escapa un valor para su uso en HTML.
 * @param string $valor Valor a escapar.
 * @return string Valor escapado.
 */
function reRaEsc($valor)
{
	return htmlspecialchars((string)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Convierte un valor en booleano.
 * @param mixed $valor Valor a convertir.
 * @return bool true si es booleano, false en caso contrario.
 */
function reRaBool($valor)
{
	return $valor === true || $valor === 1 || $valor === '1' || $valor === 't' || $valor === 'true';
}

/**
 * Conserva un valor si es POST.
 * @param string $accion Acción a conservar.
 * @param string $codigo Código a conservar.
 * @param string $campo Campo a conservar.
 * @param string $anterior Valor anterior.
 * @return string Valor conservado.
 */
function reRaConservar($accion, $codigo, $campo, $anterior)
{
	if (
		$_SERVER['REQUEST_METHOD'] === 'POST'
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
 * Verifica que una versión esté en estado BORRADOR y bloquea la fila para edición.
 * @param int $id ID de la versión.
 * @throws InvalidArgumentException si no está en estado BORRADOR.
 */
function reRaBorrador($id)
{
	reRaExigir('version_reglas', 'E');
	$fila = reRaQuery(
		"SELECT id,estado 
		FROM siap_calculo.version_reglas 
		WHERE id = ':1'::bigint FOR UPDATE",
		array($id)
	)->fetchAssoc();
	if (!$fila || $fila['estado'] !== 'BORRADOR') {
		throw new InvalidArgumentException('Solo pueden modificarse versiones en borrador.');
	}
}

/**
 * Muestra el valor de una fila según el tipo.
 * @param array $fila Fila con el valor.
 * @return string Valor visible.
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

/**
 * Verifica que el usuario tenga permiso para realizar una operación en una tabla.
 * @param string $tabla Nombre de la tabla.
 * @param string $permiso Permiso a verificar (S, E, M, A).
 * @return bool true si tiene permiso, false en caso contrario.
 */
// Se exige lectura de cada conjunto mostrado y permiso por operación en POST.
foreach (array('version_reglas', 'valor_parametro', 'decision_regla', 'parametro_definicion', 'regla_definicion') as $tabla) {
	if (!reRaPuede($tabla, 'S')) {
		http_response_code(403);
		exit('Acceso no habilitado. Solicite los permisos del módulo Configuración RE/RA.');
	}
}

/**
 * Establece la conexión a la base de datos para la tabla especificada.
 * @param string $tabla Nombre de la tabla.
 */
DB::SetConnection(DB::ConnectionByTable('siap_calculo.version_reglas'));

/**
 * Genera un token CSRF y lo almacena en la sesión.
 * @return string Token CSRF.
 */
if (empty($_SESSION['re_ra_csrf'])) {
	$_SESSION['re_ra_csrf'] = bin2hex(random_bytes(32));
}

/**
 * Obtiene el token CSRF de la sesión.
 * @return string Token CSRF.
 */
$csrf = $_SESSION['re_ra_csrf'];

/**
 * Obtiene el mensaje de flash de la sesión.
 * @return string Mensaje de flash.
 */
$mensaje = isset($_SESSION['re_ra_flash']) ? $_SESSION['re_ra_flash'] : '';
unset($_SESSION['re_ra_flash']);

/**
 * Obtiene el error de la sesión.
 * @return string Error.
 */
$error = '';
$id = null;

// Identificador de la ficha visible al guardar. No interviene en las consultas.
function reRaPanel($accion, $codigo)
{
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
	if (isset($_GET['version']) && $_GET['version'] !== '') {
		$id = reRaId($_GET['version']);
	}

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$iniciada = false;
		$idAnterior = $id;
		$accion = '';

		try {
			/*
			 * Verifica que el token CSRF sea válido
			*/
			if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals($csrf, $_POST['csrf'])) {
				throw new InvalidArgumentException('La sesión del formulario venció. Recargue la página.');
			}

			/**
			 * Obtiene la acción del formulario.
			 * @return string Acción.
			 */
			$accion = reRaTexto(isset($_POST['accion']) ? $_POST['accion'] : '', 'Acción', 20);

			/**
			 * Obtiene el actor del formulario.
			 * @return string Actor.
			 */
			$actor = reRaTexto(Security::getUserName(), 'Usuario de sesión', 200);

			/**
			 * Inicia la transacción.
			 */
			reRaExec('BEGIN');
			$iniciada = true;

			/**
			 * Establece el actor en la sesión.
			 * @param string $actor Actor.
			 */
			reRaQuery("SELECT set_config('siap.actor',':1',true)", array($actor));

			/**
			 * Si la acción es "crear".
			 */
			if ($accion === 'crear') {
				reRaExigir('version_reglas', 'A');
				reRaExigir('decision_regla', 'A');

				/**
				 * Obtiene el nombre de la versión.
				 * @return string Nombre de la versión.
				 */
				$nombre = reRaTexto(isset($_POST['nombre']) ? $_POST['nombre'] : '', 'Nombre de versión', 200);

				/**
				 * Inserta la versión en la base de datos.
				 * @param string $nombre Nombre de la versión.
				 * @param string $actor Actor.
				 * @return int ID de la versión.
				 */
				$fila = reRaQuery(
					"INSERT INTO siap_calculo.version_reglas(nombre,creada_por) 
					VALUES(':1',':2') RETURNING id",
					array($nombre, $actor)
				)->fetchAssoc();
				$id = reRaId($fila['id']);

				/**
				 * Inserta las decisiones en la base de datos.
				 * @param int $id ID de la versión.
				 */
				reRaQuery(
					"INSERT INTO siap_calculo.decision_regla(version_id,codigo)
					SELECT ':1'::bigint,codigo 
					FROM siap_calculo.regla_definicion 
					RETURNING codigo",
					array($id)
				);

				/**
				 * Establece el mensaje de flash.
				 * @param string $mensaje Mensaje.
				 */
				$mensaje = 'Borrador creado. Los parámetros quedan sin valor y las decisiones quedan pendientes.';
			} elseif ($accion === 'parametro') {
				/**
				 * Obtiene el ID de la versión.
				 * @return int ID de la versión.
				 */
				$id = reRaId(isset($_POST['version_id']) ? $_POST['version_id'] : '');

				/**
				 * Verifica que la versión esté en estado BORRADOR.
				 * @param int $id ID de la versión.
				 */
				reRaBorrador($id);

				/**
				 * Obtiene el código del parámetro.
				 * @return string Código del parámetro.
				 */
				$codigo = reRaTexto(isset($_POST['codigo']) ? $_POST['codigo'] : '', 'Parámetro', 100);

				/**
				 * Obtiene la definición del parámetro.
				 * @param string $codigo Código del parámetro.
				 * @return array Definición del parámetro.
				 */
				$def = reRaQuery(
					"SELECT codigo,tipo,editable_rrhh 
					FROM siap_calculo.parametro_definicion 
					WHERE codigo = ':1'",
					array($codigo)
				)->fetchAssoc();

				/**
				 * Verifica que el parámetro sea editable.
				 * @param array $def Definición del parámetro.
				 * @throws InvalidArgumentException Si el parámetro no es editable.
				 */
				if (!$def || !reRaBool($def['editable_rrhh'])) {
					throw new InvalidArgumentException('Este parámetro no admite edición desde el formulario.');
				}

				/**
				 * Obtiene el valor previo del parámetro.
				 * @param int $id ID de la versión.
				 * @param string $codigo Código del parámetro.
				 * @return array Valor previo del parámetro.
				 */
				$previo = reRaQuery(
					"SELECT codigo 
					FROM siap_calculo.valor_parametro
					WHERE version_id = ':1'::bigint 
					AND codigo = ':2'",
					array($id, $codigo)
				)->fetchAssoc();

				/**
				 * Verifica que el valor del parámetro sea válido.
				 * @param array $previo Valor previo del parámetro.
				 * @throws InvalidArgumentException Si el valor del parámetro no es válido.
				 */
				reRaExigir('valor_parametro', $previo ? 'E' : 'A');

				/**
				 * Obtiene el valor del parámetro.
				 * @return string Valor del parámetro.
				 */
				$valor = isset($_POST['valor']) ? $_POST['valor'] : '';

				/**
				 * Obtiene la referencia del parámetro.
				 * @return string Referencia del parámetro.
				 */
				$referencia = reRaTexto(isset($_POST['referencia']) ? $_POST['referencia'] : '', 'Documento o criterio de respaldo', 2000);

				$columnas = array('duracion_seg' => 'NULL', 'numero' => 'NULL', 'hora' => 'NULL', 'bandera' => 'NULL', 'texto' => 'NULL');
				$dato = '';
				switch ($def['tipo']) {
					case 'DURACION': // duracion en segundos
						$dato = (string)reRaDuracion($valor);
						$columnas['duracion_seg'] = "':5'::bigint";
						break;
					case 'HORA': // formato hh:mm
						$dato = reRaHora($valor);
						$columnas['hora'] = "':5'::time";
						break;
					case 'NUMERO': // cantidad de dias
						if ($codigo !== 'COMP_PLAZO_HABILES') {
							throw new InvalidArgumentException('Este parámetro numérico requiere su editor específico.');
						}
						$dato = reRaDias($valor);
						$columnas['numero'] = "':5'::numeric";
						break;
					case 'BOOLEANO': // Si o No
						if ($valor !== 'SI' && $valor !== 'NO') {
							throw new InvalidArgumentException('Seleccione Sí o No.');
						}
						$dato = $valor === 'SI' ? 'true' : 'false';
						$columnas['bandera'] = "':5'::boolean";
						break;
					case 'TEXTO': // texto
						$dato = reRaTexto($valor, 'Valor', 2000);
						$columnas['texto'] = "':5'";
						break;
					default:
						throw new InvalidArgumentException('Tipo de parámetro no implementado.');
				}

				// Solo se concatenan expresiones constantes del servidor, nunca campos del navegador.
				$sql = "INSERT INTO siap_calculo.valor_parametro(version_id,codigo,tipo,referencia,duracion_seg,numero,hora,bandera,texto)
					VALUES (':1'::bigint,':2',':3',':4'," . implode(',', $columnas) . ")
						ON CONFLICT(version_id,codigo) DO UPDATE SET
						referencia=EXCLUDED.referencia,duracion_seg=EXCLUDED.duracion_seg,numero=EXCLUDED.numero,
						hora=EXCLUDED.hora,bandera=EXCLUDED.bandera,texto=EXCLUDED.texto 
					RETURNING codigo";
				reRaQuery($sql, array($id, $codigo, $def['tipo'], $referencia, $dato));

				/**
				 * Obtiene el mensaje de flash.
				 * @return string Mensaje de flash.
				 */
				$mensaje = 'Parámetro guardado en el borrador. La versión todavía no está activa.';
			} elseif ($accion === 'decision') {
				/**
				 * Obtiene el ID de la versión.
				 * @return int ID de la versión.
				 */
				$id = reRaId(isset($_POST['version_id']) ? $_POST['version_id'] : '');

				/**
				 * Verifica que la versión esté en estado BORRADOR.
				 * @param int $id ID de la versión.
				 */
				reRaBorrador($id);

				/**
				 * Obtiene el código de la regla.
				 * @return string Código de la regla.
				 */
				$codigo = reRaTexto(isset($_POST['codigo']) ? $_POST['codigo'] : '', 'Regla', 100);

				/**
				 * Obtiene la definición de la regla.
				 * @param string $codigo Código de la regla.
				 * @return array Definición de la regla.
				 */
				$def = reRaQuery(
					"SELECT codigo,to_json(opciones)::text AS opciones 
					FROM siap_calculo.regla_definicion
					WHERE codigo = ':1'",
					array($codigo)
				)->fetchAssoc();

				/**
				 * Verifica que la definición de la regla sea válida.
				 * @param array $def Definición de la regla.
				 * @throws InvalidArgumentException Si la definición de la regla no es válida.
				 */
				if (!$def) {
					throw new InvalidArgumentException('Regla inexistente.');
				}

				/**
				 * Obtiene las opciones permitidas de la regla.
				 * @param array $def Definición de la regla.
				 * @return array Opciones permitidas de la regla.
				 */
				$permitidas = json_decode($def['opciones'], true);

				/**
				 * Obtiene la opción seleccionada.
				 * @return string Opción seleccionada.
				 */
				$opcion = reRaTexto(isset($_POST['opcion']) ? $_POST['opcion'] : '', 'Opción', 100, false);

				/**
				 * Verifica que la opción seleccionada sea válida.
				 * @param string $opcion Opción seleccionada.
				 * @throws InvalidArgumentException Si la opción seleccionada no es válida.
				 */
				if ($opcion !== '' && !in_array($opcion, $permitidas, true)) {
					throw new InvalidArgumentException('Opción no permitida.');
				}

				/**
				 * Obtiene el estado de la regla.
				 * @return string Estado de la regla.
				 */
				$estado = reRaTexto(isset($_POST['estado']) ? $_POST['estado'] : '', 'Estado', 20);

				/**
				 * Verifica que el estado de la regla sea válido.
				 * @param string $estado Estado de la regla.
				 * @throws InvalidArgumentException Si el estado de la regla no es válido.
				 */
				if ($estado !== 'PENDIENTE' && $estado !== 'VALIDADA') {
					throw new InvalidArgumentException('Estado no permitido.');
				}

				/**
				 * Obtiene la respuesta de la regla.
				 * @return string Respuesta de la regla.
				 */
				$respuesta = reRaTexto(isset($_POST['respuesta']) ? $_POST['respuesta'] : '', 'Respuesta o criterio', 12000, false);

				/**
				 * Obtiene la referencia de la regla.
				 * @return string Referencia de la regla.
				 */
				$referencia = reRaTexto(isset($_POST['referencia']) ? $_POST['referencia'] : '', 'Referencia de respuesta', 2000, false);

				/**
				 * Verifica que la respuesta y referencia sean válidas.
				 * @param string $estado Estado de la regla.
				 * @param string $opcion Opción de la regla.
				 * @param string $respuesta Respuesta de la regla.
				 * @param string $referencia Referencia de la regla.
				 * @throws InvalidArgumentException Si la respuesta o referencia no son válidas.
				 */
				if ($estado === 'VALIDADA' && ($opcion === '' || $respuesta === '' || $referencia === '')) {
					throw new InvalidArgumentException('Para confirmar una regla, complete opción, respuesta y referencia.');
				}

				/**
				 * Obtiene el detalle previo de la regla.
				 * @return array Detalle previo de la regla.
				 */
				$previo = reRaQuery(
					"SELECT detalle::text AS detalle 
					FROM siap_calculo.decision_regla
					WHERE version_id = ':1'::bigint 
					AND codigo = ':2'",
					array($id, $codigo)
				)->fetchAssoc();

				/**
				 * Verifica que el detalle previo sea válido.
				 * @param array $previo Detalle previo de la regla.
				 * @throws InvalidArgumentException Si el detalle previo no es válido.
				 */
				reRaExigir('decision_regla', $previo ? 'E' : 'A');
				$detalle = $previo ? json_decode($previo['detalle']) : new stdClass();
				if (!is_object($detalle)) {
					throw new RuntimeException('El detalle de la regla requiere revisión.');
				}

				/**
				 * Asigna la respuesta al detalle.
				 * @param array $detalle Detalle de la regla.
				 * @param string $respuesta Respuesta de la regla.
				 */
				$detalle->respuesta_rrhh = $respuesta;
				$json = json_encode($detalle, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
				if ($json === false) {
					throw new InvalidArgumentException('La respuesta contiene caracteres inválidos.');
				}

				/**
				 * Inserta o actualiza la regla.
				 * @param int $id ID de la versión.
				 * @param string $codigo Código de la regla.
				 * @param string $estado Estado de la regla.
				 * @param string $opcion Opción de la regla.
				 * @param string $json JSON de la regla.
				 * @param string $referencia Referencia de la regla.
				 */
				reRaQuery(
					"INSERT INTO siap_calculo.decision_regla(version_id,codigo,estado,opcion,detalle,referencia_respuesta)
					VALUES(':1'::bigint,':2',':3',NULLIF(':4',''),':5'::jsonb,NULLIF(':6',''))
						ON CONFLICT(version_id,codigo) 
					DO UPDATE SET estado=EXCLUDED.estado,opcion=EXCLUDED.opcion,
					detalle=EXCLUDED.detalle,referencia_respuesta=EXCLUDED.referencia_respuesta 
					RETURNING codigo",
					array($id, $codigo, $estado, $opcion, $json, $referencia)
				);

				/**
				 * Mensaje de flash.
				 * @var string Mensaje de flash.
				 */
				$mensaje = 'Respuesta guardada. Confirmar el criterio de RRHH no publica ni activa la versión.';
			} else {
				/**
				 * Lanza una excepción si la acción no es permitida.
				 * @throws InvalidArgumentException Si la acción no es permitida.
				 */
				throw new InvalidArgumentException('Acción no permitida.');
			}

			/**
			 * Ejecuta el commit.
			 */
			reRaExec('COMMIT');
			$iniciada = false;

			/**
			 * Asigna el mensaje de flash.
			 * @var string Mensaje de flash.
			 */
			$_SESSION['re_ra_flash'] = $mensaje;

			/**
			 * Redirige a la página de configuración.
			 * @param int $id ID de la versión.
			 */
			$destino = reRaPanel($accion, isset($codigo) ? $codigo : '');
			$ubicacion = 're_ra_configuracion.php?version=' . rawurlencode($id);
			$ubicacion .= $destino !== ''
				? '&panel=' . rawurlencode($destino) . '#' . rawurlencode($destino)
				: '';
			header('Location: ' . $ubicacion);
			exit;
		} catch (Throwable $e) {
			/**
			 * Si se inició la transacción, se revierte.
			 */
			if ($iniciada) {
				DB::Exec('ROLLBACK');
			}

			/**
			 * Si se creó una versión, se elimina.
			 * @param string $accion Acción de la transacción.
			 * @param int $id ID de la versión.
			 */
			if ($accion === 'crear') {
				$id = $idAnterior;
			}

			/**
			 * Error en la transacción.
			 * @var string Error en la transacción.
			 */
			$error = $e instanceof InvalidArgumentException ? $e->getMessage() : 'No se guardó el cambio. Revise la instalación, los permisos de la conexión y el registro de errores de PHP.';
		}
	}

	/**
	 * Obtiene las versiones.
	 * @return array Versiones.
	 */
	$versiones = reRaFilas(
		reRaQuery(
			"SELECT id,nombre,estado,creada_por,creada_en 
			FROM siap_calculo.version_reglas 
			ORDER BY id DESC"
		)
	);

	/**
	 * Si no se seleccionó una versión, se selecciona la primera.
	 * @param int $id ID de la versión.
	 * @param array $versiones Versiones.
	 */
	if ($id === null && count($versiones) > 0) {
		$id = reRaId($versiones[0]['id']);
	}

	$version = null;
	$parametros = array();
	$reglas = array();
	if ($id !== null) {
		/**
		 * Obtiene la versión.
		 * @param int $id ID de la versión.
		 * @return array Versión.
		 */
		$version = reRaQuery(
			"SELECT id,nombre,estado 
			FROM siap_calculo.version_reglas 
			WHERE id = ':1'::bigint",
			array($id)
		)->fetchAssoc();
		if (!$version) {
			throw new InvalidArgumentException('La versión seleccionada no existe.');
		}

		/**
		 * Obtiene los parámetros.
		 * @param int $id ID de la versión.
		 * @return array Parámetros.
		 */
		$parametros = reRaFilas(
			reRaQuery(
				"SELECT d.codigo,d.descripcion,d.tipo,d.editable_rrhh,d.obligatorio,v.duracion_seg,v.numero,v.hora,v.bandera,v.texto,v.referencia
            	FROM siap_calculo.parametro_definicion d 
					LEFT JOIN siap_calculo.valor_parametro v ON v.codigo = d.codigo AND v.version_id = ':1'::bigint 
				ORDER BY d.codigo",
				array($id)
			)
		);

		/**
		 * Obtiene las reglas.
		 * @param int $id ID de la versión.
		 * @return array Reglas.
		 */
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
	/**
	 * Error en la transacción.
	 * @var string Error en la transacción.
	 */
	http_response_code(400);

	/**
	 * Error en la transacción.
	 * @var string Error en la transacción.
	 */
	$error = $e instanceof InvalidArgumentException ? $e->getMessage() : 'No se pudo abrir la configuración. Revise la instalación, los permisos de la conexión y el registro de errores de PHP.';

	/**
	 * Versiones.
	 * @var array Versiones.
	 */
	$versiones = isset($versiones) ? $versiones : array();
	/**
	 * Versión.
	 * @var array Versión.
	 */
	$version = null;

	/**
	 * Parámetros.
	 * @var array Parámetros.
	 */
	$parametros = array();
	/**
	 * Reglas.
	 * @var array Reglas.
	 */
	$reglas = array();
}

$editable = $version && $version['estado'] === 'BORRADOR' && reRaPuede('version_reglas', 'E');
$puedeCrear = reRaPuede('version_reglas', 'A') && reRaPuede('decision_regla', 'A');

$ayudaParametros = array(
	'RE_TOPE_DIARIO' => 'Máximo de tiempo que puede reconocerse como RE en un día.',
	'RE_TOPE_SEMANAL' => 'Máximo acumulado de RE en una semana. En los criterios se define cómo se trata una semana que cruza un mes.',
	'RE_TOPE_MENSUAL' => 'Máximo acumulado de RE en un mes.',
	'RA_TOPE_ORDINARIO' => 'Máximo mensual ordinario de RA, antes de considerar una autorización de ampliación.',
	'RA_AMPLIACION_MAXIMA' => 'Límite que corresponde a una ampliación de RA autorizada. Usa el valor y el alcance indicados en el respaldo.',
	'MINIMO_EXTRA' => 'Duración del umbral para reconocer tiempo adicional. La pregunta “¿Qué tiempo se reconoce al alcanzar el mínimo?” define cómo interpretarlo.',
	'CORTE_NOCTURNO' => 'Hora local del reloj a partir de la cual comienza el tramo nocturno.',
	'COMP_PLAZO_HABILES' => 'Cantidad de días hábiles del plazo de compensación.'
);
$ayudaReglas = array(
	'MINIMO_EXTRA' => array(
		'¿Qué tiempo se reconoce al alcanzar el mínimo?',
		'Indica qué ocurre al igualar el umbral y si se evalúa todo el tiempo adicional o solo la parte que lo supera.',
		'Caso para explicar la respuesta: si el mínimo fuera 1 hora y hubiera 1 hora y 15 minutos de tiempo adicional, ¿se evalúa todo ese tiempo o solo 15 minutos? ¿Qué pasa con exactamente 1 hora?'
	),
	'FRACCION_TOPES' => array(
		'¿Qué pasa si queda poco margen en el tope de RE?',
		'Describe cómo se reparte el tiempo cuando solo una parte cabe dentro del tope de RE, y si el resto se evalúa como RA.',
		'Caso: quedan 15 minutos disponibles en el tope de RE y hay 40 minutos de tiempo adicional. ¿Qué se hace con los 25 minutos restantes?'
	),
	'COMPENSACION' => array(
		'¿En qué orden se aplican las compensaciones?',
		'Registra qué deuda se compensa primero, qué plazo se considera y cómo se trata el excedente.',
		'Caso: una persona tiene dos deudas de tiempo y un excedente que no alcanza para ambas. ¿Cuál se atiende primero y qué pasa con lo que queda pendiente?'
	),
	'COMISION' => array(
		'¿Cómo se integran las comisiones?',
		'Explica qué tramos de una comisión autorizada se consideran y cómo se evita duplicar tiempo que también aparece en una marcación.',
		'Caso: una comisión y una marcación cubren parte del mismo horario. Identifica qué tramo se considera y cómo se cuenta una sola vez.'
	),
	'HORAS_MANUALES' => array(
		'¿Las horas manuales son por día o por todo el período?',
		'Indica cómo leer la cantidad ingresada manualmente cuando una carga abarca varias fechas.',
		'Caso: una carga de 2 horas abarca dos fechas. ¿Son 2 horas en cada día o 2 horas en total?'
	),
	'AUTORIZACION' => array(
		'¿Qué autorización respalda el reconocimiento?',
		'Detalla la evidencia exigida para RE o RA y el alcance de la aprobación: a qué persona, fechas, concepto y cantidad se aplica, según corresponda.',
		'Caso: existe una autorización para una fecha concreta. Indica qué tiempo y qué concepto cubre.'
	),
	'SEMANA' => array(
		'¿Cómo se cuenta una semana que cruza de mes?',
		'Indica si el tope semanal se evalúa sobre la semana completa de lunes a domingo o solo sobre los días del mes que se está revisando.',
		'Caso: el lunes cae en un mes y el domingo en el siguiente. Describe qué días se acumulan para el tope.'
	)
);
$etiquetas = array(
	'UMBRAL_INCLUYE_PRIMERA_HORA' => 'Evaluar todo el tiempo adicional al cumplir el umbral',
	'EXCLUYE_PRIMERA_HORA' => 'Evaluar solo el tiempo posterior al umbral',
	'RE_PARTIAL_RESTO_EVALUAR_RA' => 'Completar RE hasta el tope y evaluar el resto para RA',
	'OTRA_DEFINICION_VALIDADA' => 'Otro criterio confirmado, explicado en la respuesta',
	'ORDEN_VALIDADO' => 'Registrar el orden de compensación confirmado',
	'SEGMENTOS_VALIDADOS' => 'Registrar el tratamiento de comisiones confirmado',
	'POR_DIA' => 'La cantidad corresponde a cada día',
	'TOTAL_RANGO' => 'La cantidad corresponde al total del período',
	'CONTROL_VALIDADO' => 'Registrar los requisitos de autorización confirmados',
	'ISO_COMPLETA' => 'Semana completa de lunes a domingo',
	'RECORTADA_AL_MES' => 'Solo los días de la semana que pertenecen al mes'
);

// Orden de lectura; el catálogo sigue definiendo qué campos y opciones existen.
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
$paneles = array();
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

$panel = isset($_GET['panel']) && is_string($_GET['panel']) ? $_GET['panel'] : '';
$creacionFallida = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$accionVista = isset($_POST['accion']) ? $_POST['accion'] : '';
	$codigoVista = isset($_POST['codigo']) && is_string($_POST['codigo']) ? $_POST['codigo'] : '';
	$panel = reRaPanel($accionVista, $codigoVista);
	$creacionFallida = $error !== '' && $accionVista === 'crear';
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
		:root {
			color-scheme: light;
			--text: #172a3b;
			--muted: #41566a;
			--line: #cbd8e4;
			--paper: #fff;
			--accent: #10568a;
			--accent-dark: #0a416b;
			--blue: #eaf3fb;
			--green: #e3f5eb;
			--amber: #fff3d8;
			--red: #ffe9e7
		}

		* {
			box-sizing: border-box
		}

		body {
			margin: 0;
			background: #f3f6fa;
			color: var(--text);
			font: 16px/1.55 system-ui, -apple-system, "Segoe UI", sans-serif
		}

		main {
			max-width: 980px;
			margin: 0 auto;
			padding: 26px clamp(14px, 4vw, 36px) 64px
		}

		h1,
		h2,
		h3,
		p {
			margin: 0
		}

		h1 {
			font-size: clamp(1.85rem, 4vw, 2.55rem);
			line-height: 1.13
		}

		h2 {
			font-size: 1.35rem;
			line-height: 1.3
		}

		h3 {
			font-size: 1.05rem
		}

		p+p {
			margin-top: 8px
		}

		a {
			color: var(--accent-dark)
		}

		a:hover {
			text-decoration-thickness: 2px
		}

		:focus-visible {
			outline: 3px solid #1469ab;
			outline-offset: 3px
		}

		.back {
			display: inline-block;
			margin-bottom: 16px;
			font-weight: 650
		}

		.intro {
			margin-top: 12px;
			max-width: 70ch;
			color: var(--muted)
		}

		.aviso,
		.mensaje,
		.error {
			padding: 12px 15px;
			border-radius: 9px;
			margin-top: 16px
		}

		.aviso {
			background: var(--blue);
			border-left: 4px solid #2d6a96
		}

		.mensaje {
			background: var(--green);
			color: #124331
		}

		.error {
			background: var(--red);
			color: #7a2222
		}

		.seccion {
			margin-top: 28px
		}

		.seccion>p {
			margin-top: 7px;
			color: var(--muted)
		}

		.panel {
			background: var(--paper);
			border: 1px solid var(--line);
			border-radius: 12px;
			padding: 18px
		}

		.version-nav {
			display: flex;
			flex-wrap: wrap;
			align-items: end;
			gap: 10px;
			margin-top: 14px
		}

		.version-nav>div {
			flex: 1 1 16rem;
			min-width: 0
		}

		.version-nav button {
			margin: 0
		}

		.seleccion {
			margin-top: 15px;
			background: var(--blue);
			overflow-wrap: anywhere
		}

		.seleccion h3 {
			margin-top: 7px;
			font-size: 1.18rem
		}

		.seleccion p {
			margin-top: 6px;
			color: var(--muted)
		}

		.progreso {
			display: flex;
			flex-wrap: wrap;
			gap: 7px 18px;
			margin: 12px 0 0;
			padding: 0;
			list-style: none;
			font-size: .95rem
		}

		.nav {
			display: flex;
			flex-wrap: wrap;
			gap: 8px 16px;
			margin-top: 12px
		}

		.nav a {
			font-weight: 650
		}

		.crear {
			margin-top: 12px
		}

		.crear>summary {
			cursor: pointer;
			font-weight: 650;
			color: var(--accent-dark)
		}

		.crear form {
			margin-top: 10px
		}

		.lista {
			display: grid;
			gap: 8px;
			margin-top: 13px
		}

		.item {
			background: var(--paper);
			border: 1px solid var(--line);
			border-radius: 9px;
			scroll-margin-top: 14px
		}

		.item:target {
			border-color: #2d6a96;
			box-shadow: 0 0 0 1px #2d6a96
		}

		.item>summary {
			cursor: pointer;
			padding: 12px 14px;
			font-weight: 650;
			list-style: none
		}

		.item>summary::-webkit-details-marker {
			display: none
		}

		.fila {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap
		}

		.fila::before {
			content: "+";
			width: 1rem;
			text-align: center;
			color: var(--accent-dark);
			font-size: 1.2rem;
			line-height: 1
		}

		.item[open]>.fila::before {
			content: "−"
		}

		.item[open]>summary {
			border-bottom: 1px solid var(--line)
		}

		.titulo {
			flex: 1 1 16rem;
			min-width: 0;
			overflow-wrap: anywhere
		}

		.pildora {
			display: inline-block;
			border-radius: 999px;
			padding: 3px 9px;
			font-size: .84rem;
			font-weight: 650;
			line-height: 1.4;
			max-width: 100%;
			overflow-wrap: anywhere
		}

		.pildora-pendiente {
			background: var(--amber);
			color: #5c4009
		}

		.pildora-ok {
			background: var(--green);
			color: #154935
		}

		.pildora-neutra {
			background: #edf2f7;
			color: #334b60
		}

		.contenido {
			padding: 14px
		}

		.ayuda {
			display: block;
			color: var(--muted);
			font-size: .91rem;
			margin-top: 4px
		}

		.ejemplo {
			margin-top: 10px;
			padding: 9px 11px;
			background: #f0f5fa;
			border-radius: 7px;
			color: #314960;
			font-size: .94rem
		}

		label {
			display: block;
			font-weight: 650;
			margin: 11px 0 4px
		}

		.version-nav label {
			margin: 0 0 4px
		}

		input,
		select,
		textarea {
			width: 100%;
			font: inherit;
			color: var(--text);
			background: #fff;
			border: 1px solid #8ca2b6;
			border-radius: 6px;
			padding: 8px 10px
		}

		input::placeholder,
		textarea::placeholder {
			color: #566c81;
			opacity: 1
		}

		textarea {
			resize: vertical;
			min-height: 4.5rem
		}

		textarea.respuesta {
			min-height: 7rem
		}

		.valor {
			max-width: 20rem
		}

		button {
			margin-top: 12px;
			min-height: 42px;
			padding: 8px 14px;
			border-radius: 7px;
			border: 1px solid var(--accent);
			background: var(--accent);
			color: #fff;
			font: inherit;
			font-weight: 650;
			cursor: pointer
		}

		button:hover {
			background: var(--accent-dark)
		}

		.dato {
			margin-top: 11px;
			white-space: pre-wrap;
			overflow-wrap: anywhere
		}

		.sin-datos {
			margin-top: 12px;
			color: var(--muted)
		}

		.revision-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 12px;
			margin-top: 14px
		}

		.revision-lista {
			margin: 10px 0 0;
			padding-left: 1.2rem
		}

		.revision-lista li+li {
			margin-top: 9px
		}

		.revision-lista a {
			font-weight: 650;
			overflow-wrap: anywhere
		}

		@media(max-width:650px) {
			.revision-grid {
				grid-template-columns: minmax(0, 1fr)
			}
		}

		@media(max-width:480px) {
			.version-nav button {
				width: 100%
			}

			.panel {
				padding: 14px
			}

			.titulo {
				flex-basis: calc(100% - 2rem)
			}

			.fila>.pildora {
				margin-left: 24px
			}
		}
	</style>
</head>

<body>
	<main>
		<a href="menu.php" class="back">← Volver al SIAP</a>
		<h1>Configuración de RE y RA</h1>
		<p class="intro">Prepara una versión de trabajo con los valores de los parámetros y las respuestas de RRHH que explican cómo usarlos.</p>
		<div class="aviso"><strong>Esta pantalla guarda la preparación.</strong> Guardar un valor o confirmar una respuesta no publica la versión, no calcula horas y no cambia marcaciones.</div>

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
			<h2 id="paso-version">1. Elegir la versión de trabajo</h2>
			<p>Un borrador reúne los datos de una misma configuración. Para continuar, abre el que ya creaste.</p>
			<?php
			if ($versiones) {
			?>
				<form method="get" action="re_ra_configuracion.php" class="version-nav">
					<div>
						<label for="version">Versión</label>
						<select id="version" name="version">
							<?php if (!$version) { ?><option value="" selected disabled>Selecciona una versión</option><?php } ?>
							<?php foreach ($versiones as $v) { ?>
								<option value="<?= reRaEsc($v['id']) ?>" <?= $version && (string)$v['id'] === (string)$version['id'] ? 'selected' : '' ?>><?= reRaEsc($v['nombre']) ?> · N.º <?= reRaEsc($v['id']) ?> · <?= reRaEsc($v['estado'] === 'BORRADOR' ? 'Borrador' : $v['estado']) ?></option>
							<?php } ?>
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
					<summary><?= $versiones ? 'Crear otro borrador' : 'Crear un borrador' ?></summary>
					<form method="post" action="re_ra_configuracion.php<?= $version ? '?version=' . reRaEsc(rawurlencode($version['id'])) : '' ?>">
						<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
						<input type="hidden" name="accion" value="crear">
						<label for="nombre_version">Nombre del borrador</label>
						<input id="nombre_version" name="nombre" maxlength="200" required value="<?= reRaEsc($nombreNuevo) ?>" placeholder="Ej.: Configuración pendiente de RRHH">
						<small class="ayuda">Cada borrador comienza con sus valores sin cargar y sus respuestas pendientes.</small>
						<button type="submit">Crear borrador</button>
					</form>
				</details>
			<?php
			}

			if ($version) {
			?>
				<div class="panel seleccion" id="version-elegida">
					<span class="pildora pildora-neutra">Versión N.º <?= reRaEsc($version['id']) ?> · <?= reRaEsc($version['estado'] === 'BORRADOR' ? 'Borrador' : $version['estado']) ?></span>
					<h3><?= reRaEsc($version['nombre']) ?></h3>
					<p><?= $editable ? 'Los cambios se guardarán en esta versión.' : 'Estás consultando esta versión.' ?></p>
					<ul class="progreso">
						<li><strong><?= $paramCargados ?>/<?= count($parametros) ?></strong> parámetros cargados</li>
						<li><strong><?= $reglasConfirmadas ?>/<?= count($reglas) ?></strong> respuestas confirmadas</li>
					</ul>
					<nav class="nav" aria-label="Ir a un paso de la configuración">
						<a href="#valores">2. Cargar valores</a>
						<a href="#criterios">3. Registrar respuestas</a>
						<a href="#revision">4. Revisar pendientes</a>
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
				<p>Abre el parámetro que quieres completar. Escribe el valor y la fuente que lo respalda. Si todavía falta definirlo, déjalo sin cargar. Cada botón guarda solo el valor de su ficha.</p>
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
							$formato = 'Escribe horas, minutos y segundos. Ejemplo de formato: 02:30:00 = 2 horas y 30 minutos.';
						} elseif ($p['tipo'] === 'HORA') {
							$etiquetaValor = 'Hora local de inicio';
							$formato = 'Indica una hora del reloj.';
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
								?>
									<p><?= reRaEsc($ayudaParametros[$codigo]) ?></p>
								<?php
								}

								if ($panel === $destino && $mensaje !== '') {
								?>
									<div role="status" class="mensaje"><?= reRaEsc($mensaje) ?></div>
								<?php
								}

								if ($panel === $destino && $error !== '') {
								?>
									<div role="alert" class="error"><?= reRaEsc($error) ?></div>
								<?php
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
												?>
												type="time" step="1"
												<?php
												} elseif ($p['tipo'] === 'DURACION') {
												?>
												type="text" maxlength="12" placeholder="Ej.: 02:30:00" pattern="[0-9]{1,6}:[0-5][0-9]:[0-5][0-9]"
												<?php
												} elseif ($codigo === 'COMP_PLAZO_HABILES') {
												?>
												type="text" inputmode="numeric" maxlength="9" pattern="(0|[1-9][0-9]{0,8})"
												<?php
												} else {
												?>
												type="text" maxlength="2000"
												<?php
												} ?>>
										<?php
										}

										if ($formato !== '') {
										?>
											<small class="ayuda" id="formato_<?= reRaEsc($codigo) ?>"><?= reRaEsc($formato) ?></small>
										<?php
										}
										?>
										<label for="ref_<?= reRaEsc($codigo) ?>">Fuente del valor</label>
										<textarea id="ref_<?= reRaEsc($codigo) ?>" name="referencia" required maxlength="2000" placeholder="Ej.: nota o resolución N.º …, apartado …"><?= reRaEsc($refFormulario) ?></textarea>
										<small class="ayuda">Identifica el documento o la respuesta donde se indicó el valor.</small>
										<button type="submit">Guardar este valor</button>
									</form>
								<?php
								} else {
								?>
									<p class="dato"><?= $cargado ? 'Valor guardado: ' . reRaEsc($visible) : 'Aún no se cargó un valor.' ?></p>
									<?php
									if ($p['referencia'] !== null && $p['referencia'] !== '') {
									?>
										<p class="dato"><strong>Fuente:</strong> <?= reRaEsc($p['referencia']) ?></p>
									<?php
									}
									?>
									<small class="ayuda">Solo consulta para este parámetro.</small>
								<?php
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
				<p>Cada pregunta documenta una forma de aplicar los valores. <strong>Pendiente</strong> indica que falta una confirmación. Puedes guardar una nota y conservar ese estado.</p>
				<p>Para marcar <strong>Confirmada por RRHH</strong>, selecciona el criterio, escribe la respuesta y anota su respaldo. Los casos de ayuda son ilustrativos.</p>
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
								?>
									<p><?= reRaEsc($guia[1]) ?></p>
								<?php
								}

								if ($guia[2] !== '') {
								?>
									<p class="ejemplo"><?= reRaEsc($guia[2]) ?></p>
								<?php
								}

								if ($panel === $destino && $mensaje !== '') {
								?>
									<div role="status" class="mensaje"><?= reRaEsc($mensaje) ?></div>
								<?php
								}

								if ($panel === $destino && $error !== '') {
								?>
									<div role="alert" class="error"><?= reRaEsc($error) ?></div>
								<?php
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
										<?php
										if (count($opciones) === 1) {
										?>
											<small class="ayuda">La opción identifica el tema. Escribe el criterio concreto en la respuesta.</small>
										<?php
										}
										?>
										<label for="res_<?= reRaEsc($codigo) ?>">Respuesta de RRHH o nota pendiente</label>
										<textarea class="respuesta" id="res_<?= reRaEsc($codigo) ?>" name="respuesta" maxlength="12000" placeholder="Describe cómo debe resolverse el caso."><?= reRaEsc($respuestaFormulario) ?></textarea>
										<label for="rr_<?= reRaEsc($codigo) ?>">Fuente de la respuesta</label>
										<input id="rr_<?= reRaEsc($codigo) ?>" name="referencia" maxlength="2000" value="<?= reRaEsc($refFormulario) ?>" placeholder="Ej.: nota de RRHH N.º …, de fecha …">
										<label for="estado_<?= reRaEsc($codigo) ?>">Estado de la respuesta</label>
										<select id="estado_<?= reRaEsc($codigo) ?>" name="estado" aria-describedby="estado_ayuda_<?= reRaEsc($codigo) ?>">
											<option value="PENDIENTE" <?= $estadoFormulario === 'PENDIENTE' ? 'selected' : '' ?>>Pendiente</option>
											<option value="VALIDADA" <?= $estadoFormulario === 'VALIDADA' ? 'selected' : '' ?>>Confirmada por RRHH</option>
										</select>
										<small class="ayuda" id="estado_ayuda_<?= reRaEsc($codigo) ?>">Confirma solo si tienes el criterio, la respuesta y la fuente.</small>
										<button type="submit">Guardar esta respuesta</button>
									</form>
									<?php
								} else {
									if ($r['opcion'] !== null && $r['opcion'] !== '') {
									?>
										<p class="dato"><strong>Criterio:</strong> <?= reRaEsc(isset($etiquetas[$r['opcion']]) ? $etiquetas[$r['opcion']] : $r['opcion']) ?></p>
									<?php
									}
									?>
									<p class="dato"><?= $respuesta !== '' ? reRaEsc($respuesta) : 'Aún no se registró una respuesta.' ?></p>
									<?php
									if ($r['referencia_respuesta'] !== null && $r['referencia_respuesta'] !== '') {
									?>
										<p class="dato"><strong>Fuente:</strong> <?= reRaEsc($r['referencia_respuesta']) ?></p>
									<?php
									}
									?>
									<small class="ayuda">Solo consulta para esta respuesta.</small>
								<?php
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
				<p>Revisa los datos obligatorios de esta versión. Cada enlace abre la ficha correspondiente.</p>
				<?php
				if (!$parametros || !$reglas) {
				?>
					<p class="aviso">Faltan definiciones en uno de los catálogos. Revisa la configuración con el equipo técnico.</p>
				<?php
				}
				?>
				<div class="revision-grid">
					<?php
					foreach (
						array(
							'Valores obligatorios' => $valoresPendientes,
							'Respuestas obligatorias' => $respuestasPendientes
						) as $tituloRevision => $listaRevision
					) {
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
								<p class="dato">Sin pendientes entre las fichas de esta sección.</p>
							<?php
							}
							?>
						</div>
					<?php
					}
					?>
				</div>
				<p>Esta revisión comprueba que los datos estén registrados. La validación del cálculo con casos de RRHH se hará por separado.</p>
			</section>
		<?php
		}
		?>
	</main>
</body>

</html>