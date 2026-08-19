<?php
/**
 * Layout del portal público.
 *
 * @var string        $contenido HTML ya renderizado de la vista.
 * @var \Asx\Seo      $seo
 * @var \Asx\Vista    $vista
 */

declare(strict_types=1);

use function Asx\activo;
use function Asx\cssCritico;
use function Asx\e;

$rutaActual = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#14357E">

    <?= $seo->etiquetas() ?>

    <?php /* La fuente se precarga y se aplica sin bloquear la pintura. */ ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700;800;900&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700;800;900&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700;800;900&display=swap"></noscript>

    <?php /* CSS crítico en línea: nada bloquea el primer pintado (RNF-002). */ ?>
    <style><?= cssCritico('critico.css') ?></style>

    <link rel="stylesheet" href="<?= e(activo('assets/css/portal.css')) ?>" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="<?= e(activo('assets/css/portal.css')) ?>"></noscript>

    <link rel="icon" type="image/png" href="/img/favicon.png">
    <link rel="apple-touch-icon" href="/img/circulogo.png">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="alternate" type="application/xml" href="/sitemap.xml">

    <?= $seo->datosEstructurados() ?>
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    <header class="cabecera">
        <div class="contenedor cabecera__fila">
            <a class="marca" href="/" aria-label="ASX, ir al inicio">
                <img src="/img/logoasx.png" alt="ASX" width="96" height="30" fetchpriority="high">
            </a>

            <nav class="nav" aria-label="Navegación principal">
                <a href="/categorias"<?= $rutaActual === '/categorias' ? ' aria-current="page"' : '' ?>>Categorías</a>
                <a href="/buscar"<?= $rutaActual === '/buscar' ? ' aria-current="page"' : '' ?>>Buscar</a>
                <a href="/precios"<?= $rutaActual === '/precios' ? ' aria-current="page"' : '' ?>>Precios</a>
                <a href="/nosotros"<?= $rutaActual === '/nosotros' ? ' aria-current="page"' : '' ?>>Qué es ASX</a>
                <?php /* Todo CTA de alta apunta a control.mx: el portal nunca autentica (RF-174). */ ?>
                <a class="boton" href="<?= e(ASX_CONTROL) ?>/registro?origen=portal">Publicar mi negocio</a>
            </nav>

            <button class="menu-movil" type="button" data-menu-abrir aria-expanded="false" aria-controls="menu-movil" aria-label="Abrir menú">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M3 6h18M3 12h18M3 18h18"/>
                </svg>
            </button>
        </div>
    </header>

    <div class="panel-movil" id="menu-movil" data-menu-panel>
        <div class="panel-movil__caja">
            <button class="panel-movil__cerrar" type="button" data-menu-cerrar aria-label="Cerrar menú">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
            <a href="/">Inicio</a>
            <a href="/categorias">Categorías</a>
            <a href="/buscar">Buscar negocios</a>
            <a href="/precios">Precios</a>
            <a href="/nosotros">Qué es ASX</a>
            <a href="/contacto">Contacto</a>
            <a class="boton boton--bloque" href="<?= e(ASX_CONTROL) ?>/registro?origen=portal-movil" style="margin-top:10px">Publicar mi negocio</a>
        </div>
    </div>

    <main id="contenido">
        <?= $contenido ?>
    </main>

    <?php $vista->parte('pie'); ?>

    <script type="module" src="<?= e(activo('assets/js/portal.js')) ?>"></script>
</body>
</html>
