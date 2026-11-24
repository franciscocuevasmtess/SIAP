<?php
// Validaciones del formulario. No abre conexión ni escribe datos.

/** 
 * Este archivo es el núcleo del módulo de configuración de RE/RA.
 * Contiene la lógica de negocio del módulo de configuración de RE/RA.
 * Incluye la definición de parámetros, reglas, criterios y resultados.
 * Control de versiones y estados.
 * Manejo de sesiones y errores.
 * Validaciones de formularios.
 * Consulta a la base de datos.
 * 
 * @package SIAP
 * @filesource re_ra_config_core.php
 */


/**
 * Verifica que un valor sea válido y obligatorio.
 * @param string $valor Valor a validar.
 * @param string $nombre Nombre del campo.
 * @param int $maximo Tamaño máximo del campo.
 * @param bool $obligatorio Indica si el campo es obligatorio.
 * @return string Valor validado.
 */
function reRaTexto($valor, $nombre, $maximo, $obligatorio = true)
{
	if (!is_scalar($valor) || is_bool($valor)) {
		throw new InvalidArgumentException($nombre . ': valor inválido.');
	}

	$texto = trim((string)$valor);
	if (strpos($texto, "\0") !== false || strlen($texto) > $maximo || ($obligatorio && $texto === '')) {
		throw new InvalidArgumentException($nombre . ': complete un texto válido.');
	}

	return $texto;
}

/**
 * Verifica que un valor sea un identificador válido.
 * @param string $valor Valor a validar.
 * @return string Identificador validado.
 */
function reRaId($valor)
{
	if (!is_scalar($valor) || !preg_match('/^[1-9][0-9]{0,17}$/D', (string)$valor)) {
		throw new InvalidArgumentException('Identificador de versión inválido.');
	}

	return (string)$valor;
}

/**
 * Convierte una duración en segundos a un formato legible.
 * @param int $segundos Segundos a convertir.
 * @return string Duración en formato HH:MM:SS.
 */
function reRaDuracion($valor)
{
	$texto = reRaTexto($valor, 'Duración', 12);
	if (!preg_match('/^([0-9]{1,6}):([0-5][0-9]):([0-5][0-9])$/D', $texto, $m)) {
		throw new InvalidArgumentException('Ingrese la duración como HH:MM:SS; por ejemplo, 02:30:00.');
	}

	return (int)$m[1] * 3600 + (int)$m[2] * 60 + (int)$m[3];
}

/**
 * Formatea una duración en segundos a un formato legible.
 * @param int|null $segundos Segundos a formatear.
 * @return string Duración en formato HH:MM:SS o cadena vacía si es null.
 */
function reRaMostrarDuracion($segundos)
{
	if ($segundos === null) {
		return '';
	}

	$s = (int)$segundos;
	return sprintf('%02d:%02d:%02d', (int)floor($s / 3600), (int)floor(($s % 3600) / 60), $s % 60);
}

/**
 * Convierte un valor en segundos a un formato legible.
 * @param string $valor Valor a validar.
 * @return string Duración en formato HH:MM:SS.
 */
function reRaHora($valor)
{
	$texto = reRaTexto($valor, 'Hora', 8);
	if (preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/D', $texto)) {
		return $texto . ':00';
	}

	if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/D', $texto)) {
		throw new InvalidArgumentException('Ingrese una hora entre 00:00:00 y 23:59:59.');
	}

	return $texto;
}

/**
 * Valida que un número sea un entero no negativo.
 * @param string $valor Valor a validar.
 * @return string Entero no negativo validado.
 */
function reRaDias($valor)
{
	$texto = reRaTexto($valor, 'Días hábiles', 10);
	if (!preg_match('/^(0|[1-9][0-9]{0,8})$/D', $texto)) {
		throw new InvalidArgumentException('Los días hábiles deben ser un número entero no negativo.');
	}

	return $texto;
}
