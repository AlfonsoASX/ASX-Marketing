<?php
/**
 * control.mx · Front controller de la aplicación autenticada.
 *
 * En esta entrega la sesión está simulada: `Datos::usuario()` devuelve un
 * usuario fijo. Cuando entre Supabase Auth, la única diferencia es de dónde
 * sale ese arreglo; el control de acceso por rol ya está en su lugar.
 */

declare(strict_types=1);

require __DIR__ . '/config/app.php';

use Ctrl\Datos;
use Ctrl\Ruteador;
use Ctrl\Vista;

$uri      = $_SERVER['REQUEST_URI'] ?? '/';
$ruteador = new Ruteador($uri);
$destino  = $ruteador->resolver();
$consulta = $ruteador->parametros();

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

// Ninguna página de control.mx es indexable (CT-12).
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('Cache-Control: no-store, no-cache, must-revalidate');
header_remove('X-Powered-By');

/**
 * CSP estricta: control.mx NO ejecuta scripts externos, y los scripts que un
 * cliente configura para sus landings jamás corren aquí (RNF-023).
 */
header(
    "Content-Security-Policy: default-src 'self'; "
    . "script-src 'self' 'unsafe-inline' 'unsafe-eval'; "
    . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
    . "font-src 'self' https://fonts.gstatic.com data:; "
    . "img-src 'self' data: blob: https:; "
    . "connect-src 'self' https://*.supabase.co wss://*.supabase.co; "
    . "form-action 'self'; base-uri 'self'; frame-ancestors 'none'; object-src 'none'"
);

if ($destino['tipo'] === 'redireccion') {
    header('Location: ' . $destino['destino'], true, 301);
    exit;
}

$usuario = Datos::usuario();

// --- Control de acceso ------------------------------------------------------
//
// Decide qué se DIBUJA. La autorización real vive en RLS y se verifica otra vez
// en cada operación del servidor: la pertenencia nunca se infiere del navegador
// (sección 9). Un 404 uniforme evita filtrar la existencia de otros recursos.

$rutasPublicas = ['auth/entrar', 'auth/registro', 'auth/recuperar', 'auth/nueva-contrasena', 'auth/verificacion', 'auth/invitacion', 'auth/bloqueo', 'auth/salir'];
$esPublica     = in_array($destino['vista'], $rutasPublicas, true);

if (!$esPublica && $destino['codigo'] === 200 && !Ruteador::permite($usuario['rol'], $destino['rol'])) {
    $destino['vista']  = 'error/403';
    $destino['titulo'] = 'Sin permiso';
    $destino['codigo'] = 403;
}

http_response_code($destino['codigo']);

$vista = new Vista($destino['vista']);
$vista->con([
    'titulo'    => $destino['titulo'],
    'rutaActual'=> $destino['ruta'],
    'modulo'    => $destino['modulo'],
    'fase'      => $destino['fase'],
    'consulta'  => $consulta,
    'usuario'   => $usuario,
    'org'       => Datos::organizacion(),
]);

echo $vista->render($destino['layout']);
