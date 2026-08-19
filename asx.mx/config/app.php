<?php
/**
 * asx.mx · Configuración base del portal público.
 *
 * El portal NUNCA autentica (RF-174) y NUNCA consulta Supabase para servir una
 * landing publicada (RF-175). Esta capa solo resuelve rutas, entorno y URLs.
 */

declare(strict_types=1);

define('ASX_RAIZ', dirname(__DIR__));
define('ASX_INICIO', microtime(true));

/**
 * Lector mínimo de .env. No sobrescribe variables ya definidas en el servidor,
 * que es donde viven los secretos en producción (RNF-021).
 */
function asx_cargar_entorno(string $ruta): void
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

asx_cargar_entorno(ASX_RAIZ . '/.env');

// --- Constantes del portal --------------------------------------------------

/** Origen canónico absoluto. Todo canonical, sitemap y JSON-LD lo usa (RF-166). */
define('ASX_ORIGEN', rtrim(env('APP_URL', 'https://www.asx.mx'), '/'));

/** Host de la aplicación autenticada: todo CTA de alta apunta ahí (RF-174). */
define('ASX_CONTROL', 'https://' . env('APP_DASHBOARD_HOST', 'control.mx'));

define('ASX_ENTORNO', env('APP_ENV', 'production'));
define('ASX_DEPURAR', env('APP_DEBUG', 'false') === 'true');

/** Versión de assets: invalida caché inmutable sin renombrar archivos. */
define('ASX_VERSION_ASSETS', '1.0.0');

/** Nombre comercial y datos de la plataforma para JSON-LD Organization. */
define('ASX_NOMBRE', 'ASX');
define('ASX_NOMBRE_LARGO', 'ASX Marketing OS');
define('ASX_DESCRIPCION', 'El equipo de marketing de las empresas mexicanas: páginas que venden, contactos organizados y seguimiento real, sin código y en pesos.');

// --- Errores ----------------------------------------------------------------

if (ASX_DEPURAR) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
}

ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');
date_default_timezone_set(env('PROEMPLEO_TIMEZONE', 'America/Mexico_City'));

// --- Autocarga de clases del portal -----------------------------------------

spl_autoload_register(static function (string $clase): void {
    if (!str_starts_with($clase, 'Asx\\')) {
        return;
    }
    $relativa = str_replace('\\', '/', substr($clase, 4));
    $archivo  = ASX_RAIZ . '/src/' . $relativa . '.php';
    if (is_file($archivo)) {
        require_once $archivo;
    }
});
