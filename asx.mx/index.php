<?php
/**
 * asx.mx · Front controller del portal público.
 *
 * Responsabilidades: resolver la ruta contra el contrato de la sección 12,
 * fijar cabeceras de caché y seguridad, y despachar a la vista. El portal
 * NUNCA autentica (RF-174).
 */

declare(strict_types=1);

require __DIR__ . '/config/app.php';

use Asx\Datos;
use Asx\Ruteador;
use Asx\Seo;
use Asx\Vista;

$uri      = $_SERVER['REQUEST_URI'] ?? '/';
$metodo   = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$ruteador = new Ruteador($uri, $metodo);
$destino  = $ruteador->resolver();
$consulta = $ruteador->parametros();

// --- Cabeceras comunes ------------------------------------------------------

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header_remove('X-Powered-By');

/**
 * CSP del portal. Las landings publicadas pueden ejecutar los píxeles que el
 * cliente aprobó, pero jamás scripts arbitrarios: los `script-src` externos
 * salen de la lista de dominios permitidos, nunca de la landing (RNF-023).
 */
header(
    "Content-Security-Policy: default-src 'self'; "
    . "script-src 'self' 'unsafe-inline' https://www.googletagmanager.com https://connect.facebook.net; "
    . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
    . "font-src 'self' https://fonts.gstatic.com data:; "
    . "img-src 'self' data: https:; "
    . "connect-src 'self'; "
    . "frame-src https://www.youtube-nocookie.com https://player.vimeo.com https://www.google.com https://calendly.com; "
    . "form-action 'self'; base-uri 'self'; frame-ancestors 'self'; object-src 'none'"
);

// --- Redirecciones 301 ------------------------------------------------------

if ($destino['tipo'] === 'redireccion') {
    header('Location: ' . ASX_ORIGEN . $destino['destino'], true, 301);
    header('Cache-Control: public, max-age=86400');
    exit;
}

// --- Endpoints internos -----------------------------------------------------

if ($destino['tipo'] === 'endpoint') {
    require ASX_RAIZ . '/src/endpoints.php';
    Asx\atenderEndpoint($destino['vista'], $destino['datos'], $consulta);
    exit;
}

// --- robots.txt y sitemaps --------------------------------------------------

if ($destino['tipo'] === 'infra') {
    require ASX_RAIZ . '/src/infraestructura.php';
    Asx\atenderInfraestructura($destino['vista'], $destino['datos']);
    exit;
}

// --- Páginas ----------------------------------------------------------------

http_response_code($destino['codigo']);

// Una URL con token de liga jamás se guarda en caché ni se indexa (12.5).
if (isset($consulta['c'])) {
    header('Cache-Control: no-store');
} elseif ($destino['codigo'] === 200) {
    header('Cache-Control: public, max-age=300, s-maxage=3600, stale-while-revalidate=86400');
} else {
    header('Cache-Control: no-cache');
}

$vista = new Vista($destino['vista']);
$vista->con($destino['datos'] ?? []);
$vista->con(['consulta' => $consulta, 'codigoHttp' => $destino['codigo']]);

$seo = $vista->seo();
$seo->indexable($destino['indexable'] ?? false);

// Cada vista declara su propio SEO; aquí van los valores base de la plataforma.
$seo->estructurado(Seo::organizacion());

require ASX_RAIZ . '/src/seo-por-vista.php';
Asx\prepararSeo($destino['vista'], $destino['datos'] ?? [], $consulta, $seo);

$layout = $destino['vista'] === 'landing' ? 'layout-landing' : 'layout';

echo $vista->render($layout);
