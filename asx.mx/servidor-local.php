<?php
/**
 * Router para el servidor de desarrollo de PHP (`php -S`).
 *
 * En producción manda Apache con .htaccess: los estáticos se sirven directo y
 * todo lo demás pasa por index.php. El servidor integrado no lee .htaccess, así
 * que este archivo reproduce esa misma regla para poder probar en local.
 *
 *   php -S 127.0.0.1:8000 servidor-local.php
 */

declare(strict_types=1);

$ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Nunca servir archivos internos, igual que en producción.
if (preg_match('#^/(config|src|vistas|datos)/#', $ruta) || str_starts_with(basename($ruta), '.')) {
    http_response_code(403);
    return true;
}

$archivo = __DIR__ . $ruta;
if ($ruta !== '/' && is_file($archivo)) {
    return false; // El servidor integrado lo entrega tal cual.
}

require __DIR__ . '/index.php';
