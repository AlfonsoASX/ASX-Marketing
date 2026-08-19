<?php
/**
 * Layout sin menú lateral: pantallas que necesitan todo el ancho y toda la
 * atención — el editor de landings y el arranque de 3 preguntas.
 *
 * @var string       $contenido
 * @var list<string> $estilos
 * @var list<string> $scripts
 * @var string       $titulo
 * @var array<string,mixed> $usuario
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
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/layout/css/light/plugins.css" rel="stylesheet">

    <?php foreach ($estilos as $hoja): ?>
        <link href="<?= e($hoja) ?>" rel="stylesheet">
    <?php endforeach; ?>

    <link href="<?= e(activo('assets/css/asx.css')) ?>" rel="stylesheet">
</head>
<body class="asx-limpio">

<?= $contenido ?>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
<?php foreach ($scripts as $script): ?>
    <script src="<?= e($script) ?>"></script>
<?php endforeach; ?>
<script type="module" src="<?= e(activo('assets/js/asx-app.js')) ?>"></script>
</body>
</html>
