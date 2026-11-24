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
			header('Location: re_ra_configuracion.php?version=' . rawurlencode($id));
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
			$error = $e instanceof InvalidArgumentException ? $e->getMessage()
				: 'No se guardó el cambio. Revise la instalación, los permisos de la conexión y el registro de errores de PHP.';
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
				"SELECT d.codigo,d.descripcion,d.tipo,d.editable_rrhh,v.duracion_seg,v.numero,v.hora,v.bandera,v.texto,v.referencia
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
				"SELECT d.codigo,d.descripcion,to_json(d.opciones)::text AS opciones,COALESCE(r.estado,'PENDIENTE') AS estado,r.opcion,COALESCE(r.detalle,'{}'::jsonb)::text AS detalle,r.referencia_respuesta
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
	$error = $e instanceof InvalidArgumentException ? $e->getMessage()
		: 'No se pudo abrir la configuración. Revise la instalación, los permisos de la conexión y el registro de errores de PHP.';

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

/**
 * Verifica si la versión es editable.
 * @var bool Editable.
 */
$editable = $version && $version['estado'] === 'BORRADOR' && reRaPuede('version_reglas', 'E');

/**
 * Etiquetas.
 * @var array Etiquetas.
 */
$etiquetas = array(
	'UMBRAL_INCLUYE_PRIMERA_HORA' => 'Evaluar el tiempo completo al cumplir el umbral',
	'EXCLUYE_PRIMERA_HORA' => 'Evaluar solo el tiempo posterior al umbral',
	'RE_PARTIAL_RESTO_EVALUAR_RA' => 'Completar RE hasta el tope y evaluar el resto para RA',
	'OTRA_DEFINICION_VALIDADA' => 'Otro criterio, explicado en la respuesta',
	'ORDEN_VALIDADO' => 'Orden de compensación explicado en la respuesta',
	'SEGMENTOS_VALIDADOS' => 'Tratamiento de comisiones explicado en la respuesta',
	'POR_DIA' => 'Las horas manuales corresponden a cada día',
	'TOTAL_RANGO' => 'Las horas manuales corresponden al total del rango',
	'CONTROL_VALIDADO' => 'Autorizaciones explicadas en la respuesta',
	'ISO_COMPLETA' => 'Semana completa de lunes a domingo, aunque cruce un mes',
	'RECORTADA_AL_MES' => 'Semana limitada a los días del mes'
);
?>

<!doctype html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Configuración de RE y RA | SIAP</title>
	<style>
		body {
			font: 16px/1.5 system-ui, sans-serif;
			margin: 0;
			color: #223247;
			background: #f3f6fa
		}

		main {
			max-width: 1120px;
			margin: auto;
			padding: 24px
		}

		a {
			color: #145e96
		}

		h1 {
			font-size: 1.8rem
		}

		h2 {
			font-size: 1.35rem
		}

		h3 {
			font-size: 1.1rem;
			margin-top: 0
		}

		.nota,
		.mensaje,
		.error {
			padding: 14px 18px;
			border-radius: 8px;
			margin: 16px 0
		}

		.nota {
			background: #e7eff8
		}

		.mensaje {
			background: #dcf3e5
		}

		.error {
			background: #ffe3e1
		}

		.grilla {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 16px
		}

		.tarjeta {
			background: #fff;
			padding: 20px;
			border: 1px solid #d5dfeb;
			border-radius: 9px
		}

		label {
			display: block;
			font-weight: 600;
			margin: 12px 0 5px
		}

		input,
		select,
		textarea {
			width: 100%;
			box-sizing: border-box;
			border: 1px solid #a4b3c4;
			border-radius: 5px;
			padding: 9px;
			font: inherit
		}

		input:focus,
		select:focus,
		textarea:focus {
			outline: 2px solid #2374ad;
			outline-offset: 1px
		}

		textarea {
			min-height: 110px
		}

		button {
			border: 0;
			border-radius: 6px;
			background: #155f96;
			color: white;
			padding: 10px 16px;
			font: inherit;
			margin-top: 14px;
			cursor: pointer
		}

		small {
			display: block;
			color: #53657a
		}

		.scroll {
			overflow: auto
		}

		table {
			border-collapse: collapse;
			width: 100%;
			background: #fff
		}

		th,
		td {
			padding: 10px;
			text-align: left;
			border-bottom: 1px solid #d6deea
		}

		th {
			background: #e7eef6
		}

		.estado {
			display: inline-block;
			padding: 3px 9px;
			border-radius: 12px;
			background: #edf1f7
		}

		pre {
			white-space: pre-wrap;
			font: inherit
		}

		.inactivo {
			color: #53657a
		}
	</style>
</head>

<body>
	<main>
		<a href="menu.php">Volver al SIAP</a>
		<h1>Configuración de RE y RA</h1>
		<p>Prepare las definiciones y registre el criterio de RRHH por versión.</p>
		<div class="nota">
			En esta etapa se guardan borradores. La publicación de reglas, la asignación
			de vigencias y el cálculo se habilitarán después de completar las validaciones.
		</div>
		<?php
		if ($mensaje !== '') {
		?>
			<div role="status" class="mensaje"><?= reRaEsc($mensaje) ?></div>
		<?php
		}

		if ($error !== '') {
		?>
			<div role="alert" class="error">
				<?= reRaEsc($error) ?><br>
				<small>Revise el mensaje y vuelva a guardar. Los cambios fallidos se revierten.</small>
			</div>
		<?php
		}
		?>
		<h2>Versiones</h2>
		<div class="scroll">
			<table>
				<thead>
					<tr>
						<th>Versión</th>
						<th>Estado</th>
						<th>Creada por</th>
						<th>Fecha</th>
					</tr>
				</thead>
				<tbody>
					<?php
					foreach ($versiones as $v) {
					?>
						<tr>
							<td>
								<a href="?version=<?= reRaEsc($v['id']) ?>">
									<?= reRaEsc($v['nombre']) ?> (<?= reRaEsc($v['id']) ?>)
								</a>
							</td>
							<td><span class="estado"><?= reRaEsc($v['estado']) ?></span></td>
							<td><?= reRaEsc($v['creada_por']) ?></td>
							<td><?= reRaEsc($v['creada_en']) ?></td>
						</tr>
					<?php
					}

					if (!$versiones) {
					?>
						<tr>
							<td colspan="4">Todavía no hay versiones. Cree un borrador para comenzar.</td>
						</tr>
					<?php
					}
					?>
				</tbody>
			</table>
		</div>
		<?php
		if (reRaPuede('version_reglas', 'A') && reRaPuede('decision_regla', 'A')) {
		?>
			<form method="post" class="tarjeta" style="margin-top:16px">
				<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
				<input type="hidden" name="accion" value="crear">
				<label for="nombre_version">Nombre del nuevo borrador</label>
				<input id="nombre_version" name="nombre" maxlength="200" required placeholder="Configuración pendiente de confirmación de RRHH">
				<button type="submit">Crear borrador</button>
			</form>
		<?php
		}

		if ($version) {
		?>
			<h2><?= reRaEsc($version['nombre']) ?> — <?= reRaEsc($version['estado']) ?></h2>
			<h2>Parámetros</h2>
			<p>
				Las duraciones se ingresan como horas:minutos:segundos. Cada valor necesita una referencia.
				Deje sin cargar lo que todavía no esté definido.
			</p>
			<div class="grilla">
				<?php
				foreach ($parametros as $p) {
					$puede = $editable && reRaBool($p['editable_rrhh']) && reRaPuede('valor_parametro', $p['referencia'] === null ? 'A' : 'E');
					$valorFormulario = reRaConservar('parametro', $p['codigo'], 'valor', reRaValorVisible($p));
					$referenciaFormulario = reRaConservar('parametro', $p['codigo'], 'referencia', $p['referencia']);
				?>
					<section class="tarjeta">
						<h3><?= reRaEsc($p['descripcion']) ?></h3>
						<?php
						if ($puede) {
						?>
							<form method="post">
								<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
								<input type="hidden" name="accion" value="parametro">
								<input type="hidden" name="version_id" value="<?= reRaEsc($id) ?>">
								<input type="hidden" name="codigo" value="<?= reRaEsc($p['codigo']) ?>">
								<label for="p_<?= reRaEsc($p['codigo']) ?>">
									<?= $p['tipo'] === 'DURACION' ? 'Duración (HH:MM:SS)' : ($p['codigo'] === 'COMP_PLAZO_HABILES' ? 'Cantidad de días hábiles' : 'Valor') ?>
								</label>
								<?php
								if ($p['tipo'] === 'BOOLEANO') {
								?>
									<select id="p_<?= reRaEsc($p['codigo']) ?>" name="valor" required>
										<option value="">Seleccione</option>
										<option value="SI" <?= $valorFormulario === 'SI' ? 'selected' : '' ?>>Sí</option>
										<option value="NO" <?= $valorFormulario === 'NO' ? 'selected' : '' ?>>No</option>
									</select>
								<?php
								} else {
								?>
									<input id="p_<?= reRaEsc($p['codigo']) ?>" name="valor" required value="<?= reRaEsc($valorFormulario) ?>" <?= $p['tipo'] === 'HORA' ? 'type="time" step="1"' : ($p['tipo'] === 'DURACION' ? 'placeholder="HH:MM:SS" pattern="[0-9]{1,6}:[0-5][0-9]:[0-5][0-9]"' : 'type="text"') ?>>
								<?php
								}
								?>
								<label for="ref_<?= reRaEsc($p['codigo']) ?>">
									Documento o criterio de respaldo
								</label>
								<textarea id="ref_<?= reRaEsc($p['codigo']) ?>" name="referencia" required maxlength="2000">
									<?= reRaEsc($referenciaFormulario) ?>
								</textarea>
								<button type="submit">Guardar parámetro</button>
							</form>
						<?php
						} else {
						?>
							<p><?= reRaEsc(reRaValorVisible($p) === '' ? 'Pendiente de definición' : reRaValorVisible($p)) ?></p>
							<pre><?= reRaEsc($p['referencia']) ?></pre>
						<?php
						}
						?>
					</section>
				<?php
				}
				?>
			</div>
			<h2>Decisiones de RRHH</h2>
			<p>
				Registre la respuesta y su referencia.
				Marque “Confirmada por RRHH” solo cuando exista una definición expresa.
				Esto no activa la versión.
			</p>
			<div class="grilla">
				<?php
				foreach ($reglas as $r) {
					$detalle = json_decode($r['detalle']);
					$respuesta = is_object($detalle) && isset($detalle->respuesta_rrhh) ? $detalle->respuesta_rrhh : '';
					$respuestaFormulario = reRaConservar('decision', $r['codigo'], 'respuesta', $respuesta);
					$estadoFormulario = reRaConservar('decision', $r['codigo'], 'estado', $r['estado']);
					$opcionFormulario = reRaConservar('decision', $r['codigo'], 'opcion', $r['opcion']);
					$referenciaFormulario = reRaConservar('decision', $r['codigo'], 'referencia', $r['referencia_respuesta']);
					$opciones = json_decode($r['opciones'], true);
					$puede = $editable && reRaPuede('decision_regla', 'E');
				?>
					<section class="tarjeta">
						<h3><?= reRaEsc($r['descripcion']) ?></h3>
						<?php
						if ($puede) {
						?>
							<form method="post">
								<input type="hidden" name="csrf" value="<?= reRaEsc($csrf) ?>">
								<input type="hidden" name="accion" value="decision">
								<input type="hidden" name="version_id" value="<?= reRaEsc($id) ?>">
								<input type="hidden" name="codigo" value="<?= reRaEsc($r['codigo']) ?>">
								<label for="estado_<?= reRaEsc($r['codigo']) ?>">
									Estado de la respuesta
								</label>
								<select id="estado_<?= reRaEsc($r['codigo']) ?>" name="estado">
									<option value="PENDIENTE" <?= $estadoFormulario === 'PENDIENTE' ? 'selected' : '' ?>>Pendiente</option>
									<option value="VALIDADA" <?= $estadoFormulario === 'VALIDADA' ? 'selected' : '' ?>>Confirmada por RRHH</option>
								</select>
								<label for="op_<?= reRaEsc($r['codigo']) ?>">Criterio</label>
								<select id="op_<?= reRaEsc($r['codigo']) ?>" name="opcion">
									<option value="">Sin definición</option>
									<?php
									foreach ($opciones as $o) {
									?><option value="<?= reRaEsc($o) ?>" <?= $opcionFormulario === $o ? 'selected' : '' ?>><?= reRaEsc(isset($etiquetas[$o]) ? $etiquetas[$o] : $o) ?></option><?php
																																															}
																																																?>
								</select>
								<label for="res_<?= reRaEsc($r['codigo']) ?>">
									Respuesta y ejemplos de aplicación
								</label>
								<textarea id="res_<?= reRaEsc($r['codigo']) ?>" name="respuesta" maxlength="12000">
									<?= reRaEsc($respuestaFormulario) ?>
								</textarea>
								<label for="rr_<?= reRaEsc($r['codigo']) ?>">
									Referencia de la respuesta
								</label>
								<input id="rr_<?= reRaEsc($r['codigo']) ?>" name="referencia" maxlength="2000" value="<?= reRaEsc($referenciaFormulario) ?>">
								<button type="submit">Guardar respuesta</button>
							</form>
						<?php
						} else {
						?>
							<p><?= reRaEsc($r['estado'] === 'VALIDADA' ? 'Confirmada por RRHH' : 'Pendiente') ?></p>
							<pre><?= reRaEsc($respuesta) ?></pre>
							<small><?= reRaEsc($r['referencia_respuesta']) ?></small>
						<?php
						}
						?>
					</section>
				<?php
				}
				?>
			</div>
		<?php
		}
		?>
	</main>
</body>

</html>