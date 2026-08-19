<?php
/**
 * control.mx · Configuración base de la aplicación.
 *
 * Se monta en un servidor distinto al del portal y comparte únicamente la base
 * de datos, así que esta carpeta contiene todo lo necesario para funcionar.
 */

declare(strict_types=1);

define('CTRL_RAIZ', dirname(__DIR__));
define('CTRL_INICIO', microtime(true));

function ctrl_cargar_entorno(string $ruta): void
{
    if (!is_readable($ruta)) {
        return;
    }
    foreach (file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
        $linea = trim($linea);
        if ($linea === '' || $linea[0] === '#' || !str_contains($linea, '=')) {
            continue;
        }
        [$clave, $valor] = explode('=', $linea, 2);
        $clave = trim($clave);
        $valor = trim($valor, " \t\n\r\0\x0B\"'");
        if ($clave !== '' && getenv($clave) === false) {
            putenv("$clave=$valor");
            $_ENV[$clave] = $valor;
        }
    }
}

function env(string $clave, ?string $defecto = null): ?string
{
    $valor = getenv($clave);
    return $valor === false || $valor === '' ? $defecto : $valor;
}

ctrl_cargar_entorno(CTRL_RAIZ . '/.env');

define('CTRL_ORIGEN', 'https://' . env('APP_DASHBOARD_HOST', 'control.mx'));

/** Origen del portal público, para vistas previas y enlaces a landings. */
define('CTRL_PORTAL', rtrim(env('APP_URL', 'https://www.asx.mx'), '/'));

define('CTRL_ENTORNO', env('APP_ENV', 'production'));
define('CTRL_DEPURAR', env('APP_DEBUG', 'false') === 'true');
define('CTRL_VERSION_ASSETS', '1.0.0');
define('CTRL_NOMBRE', 'ASX');

if (CTRL_DEPURAR) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
}

ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');
date_default_timezone_set(env('PROEMPLEO_TIMEZONE', 'America/Mexico_City'));

spl_autoload_register(static function (string $clase): void {
    if (!str_starts_with($clase, 'Ctrl\\')) {
        return;
    }
    $archivo = CTRL_RAIZ . '/src/' . str_replace('\\', '/', substr($clase, 5)) . '.php';
    if (is_file($archivo)) {
        require_once $archivo;
    }
});
