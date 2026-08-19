<?php
/**
 * Layout principal de la aplicación: barra superior + menú lateral + contenido.
 *
 * Basado en la plantilla CORK (vertical-light-menu). Los plugins se cargan por
 * pantalla mediante `$vista->activos()`, no en todas las páginas.
 *
 * @var string       $contenido
 * @var list<string> $estilos
 * @var list<string> $scripts
 * @var \Ctrl\Vista  $vista
 * @var string       $titulo
 * @var array<string,mixed> $usuario
 * @var array<string,mixed> $org
 */

declare(strict_types=1);

use function Ctrl\activo;
use function Ctrl\e;
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#14357E">
    <title><?= e($titulo) ?> · <?= e(CTRL_NOMBRE) ?></title>

    <link rel="icon" type="image/png" href="/img/favicon.png">
    <link rel="manifest" href="/manifest.webmanifest">

    <link href="/assets/layout/css/light/loader.css" rel="stylesheet">
    <link href="/assets/layout/css/dark/loader.css" rel="stylesheet">
    <script src="/assets/layout/loader.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/layout/css/light/plugins.css" rel="stylesheet">
    <link href="/assets/layout/css/dark/plugins.css" rel="stylesheet">

    <?php foreach ($estilos as $hoja): ?>
        <link href="<?= e($hoja) ?>" rel="stylesheet">
    <?php endforeach; ?>

    <link href="<?= e(activo('assets/css/asx.css')) ?>" rel="stylesheet">
</head>
<body class="layout-boxed">

<div id="load_screen"><div class="loader"><div class="loader-content">
    <div class="spinner-grow align-self-center"></div>
</div></div></div>

<?php $vista->parte('barra-superior'); ?>

<div class="main-container" id="container">
    <div class="overlay"></div>
    <div class="search-overlay"></div>

    <?php $vista->parte('menu-lateral'); ?>

    <div id="content" class="main-content">
        <div class="layout-px-spacing">
            <?php if ($usuario['suplantado']): ?>
                <?php /* Banner persistente durante toda la suplantación (RF-236). */ ?>
                <div class="alert alert-warning mb-4 d-flex align-items-center gap-2" role="alert">
                    <strong>Sesión de soporte.</strong>
                    Estás viendo la cuenta de <?= e($org['nombre']) ?> como Soporte ASX. Todo queda en bitácora.
                    <a href="/admin/suplantacion" class="ms-auto btn btn-sm btn-outline-warning">Terminar</a>
                </div>
            <?php endif; ?>

            <?= $contenido ?>
        </div>

        <div class="footer-wrapper">
            <div class="footer-section f-section-1">
                <p>© <?= date('Y') ?> ASX Marketing OS · <?= e($org['nombre']) ?></p>
            </div>
            <div class="footer-section f-section-2">
                <p>
                    <a href="<?= e(CTRL_PORTAL) ?>" target="_blank" rel="noopener">Ver el portal</a> ·
                    <a href="/ayuda">Ayuda</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/assets/plugins/src/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="/assets/plugins/src/mousetrap/mousetrap.min.js"></script>
<script src="/assets/plugins/src/waves/waves.min.js"></script>
<script src="/assets/layout/app.js"></script>

<?php foreach ($scripts as $script): ?>
    <script src="<?= e($script) ?>"></script>
<?php endforeach; ?>

<script type="module" src="<?= e(activo('assets/js/asx-app.js')) ?>"></script>
</body>
</html>
