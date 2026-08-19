<?php
/**
 * Layout de autenticación: dos columnas, formulario a la izquierda y panel de
 * marca a la derecha (patrón `auth-cover` de la plantilla).
 *
 * @var string      $contenido
 * @var string      $titulo
 * @var \Ctrl\Vista $vista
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
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/base/css/light/authentication/auth-cover.css" rel="stylesheet">
    <link href="<?= e(activo('assets/css/asx.css')) ?>" rel="stylesheet">
</head>
<body class="form">

<div class="auth-asx">
    <main class="auth-asx__panel">
        <div class="auth-asx__caja">
            <a href="<?= e(CTRL_PORTAL) ?>" class="auth-asx__marca">
                <img src="/img/logocontrol.png" alt="ASX" height="34">
            </a>

            <?= $contenido ?>
        </div>

        <footer class="auth-asx__pie">
            <a href="<?= e(CTRL_PORTAL) ?>/terminos">Términos</a>
            <a href="<?= e(CTRL_PORTAL) ?>/privacidad">Privacidad</a>
            <a href="<?= e(CTRL_PORTAL) ?>/contacto">Ayuda</a>
        </footer>
    </main>

    <aside class="auth-asx__lado" aria-hidden="true">
        <div class="auth-asx__lado-contenido">
            <p class="auth-asx__frase">
                «En diez minutos tenía mi página publicada y el mismo día me llegó el primer paciente
                por WhatsApp. No sé nada de computadoras.»
            </p>
            <p class="auth-asx__autor">
                <strong>Dr. Ramírez</strong><br>
                Consultorio dental · Mérida, Yucatán
            </p>

            <ul class="auth-asx__lista">
                <li>Tu página publicada en menos de 12 minutos</li>
                <li>Cada contacto con su historia completa</li>
                <li>Sabes quién abrió tu propuesta y cuándo</li>
                <li>En pesos, sin contrato forzoso</li>
            </ul>
        </div>
    </aside>
</div>

</body>
</html>
