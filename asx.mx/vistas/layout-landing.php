<?php
/**
 * Layout de una landing publicada.
 *
 * Este archivo representa el ARTEFACTO COMPILADO (13.2 §3): en producción el
 * compilador de control.mx produce este HTML una sola vez, lo escribe en
 * `/p/{landing_id}/{version}.html` y el portal lo sirve desde disco sin tocar
 * Supabase (RF-175, RNF-011). Aquí se genera en vivo para poder verlo.
 *
 * Presupuesto por página: HTML ≤ 60 KB, CSS crítico en línea ≤ 14 KB, JS propio
 * ≤ 12 KB comprimido (RNF-002).
 *
 * @var string     $contenido
 * @var \Asx\Seo   $seo
 * @var \Asx\Vista $vista
 * @var array<string,mixed> $landing
 * @var string|null $token
 */

declare(strict_types=1);

use function Asx\activo;
use function Asx\cssCritico;
use function Asx\e;
use function Asx\url;

$negocio = $landing['negocio_datos'] ?? null;
$color   = $negocio['color'] ?? '#14357E';
$conToken = $token !== null;

$waEnlace = ($negocio['whatsapp'] ?? null) !== null
    ? 'https://wa.me/' . $negocio['whatsapp'] . '?text=' . rawurlencode($negocio['mensaje_whatsapp'])
    : null;
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="<?= e($color) ?>">

    <?= $seo->etiquetas() ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700;800;900&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600;700;800;900&display=swap"></noscript>

    <?php /* Todo el CSS de la landing va en línea: cero peticiones bloqueantes. */ ?>
    <style>
        <?= cssCritico('landing.css') ?>
        <?php /* La identidad de marca del cliente entra como tokens, nunca como CSS libre. */ ?>
        :root{--marca:<?= e($color) ?>;--marca-oscura:color-mix(in srgb,<?= e($color) ?> 78%,#000);--marca-suave:color-mix(in srgb,<?= e($color) ?> 10%,#fff)}
    </style>

    <link rel="icon" type="image/png" href="/img/favicon.png">

    <?= $seo->datosEstructurados() ?>
</head>
<body>

<?php if ($conToken): ?>
    <?php /*
      Solo visible en esta vista de demostración: en el artefacto publicado la
      apertura de liga es invisible para el visitante. La atribución ocurre en
      segundo plano y jamás retrasa la pintura (RF-113).
    */ ?>
    <div class="l-cinta-liga">
        Vista con liga rastreada · La apertura se registra de forma asíncrona y esta URL responde
        <strong>noindex</strong> con <strong>Cache-Control: no-store</strong>
    </div>
<?php endif; ?>

<header class="l-cabecera">
    <div class="l-contenedor l-cabecera__fila">
        <a class="l-cabecera__marca" href="/@<?= e($negocio['slug'] ?? '') ?>"><?= e($negocio['nombre'] ?? 'Negocio') ?></a>
        <div class="l-cabecera__acciones">
            <?php if (($negocio['telefono'] ?? null) !== null): ?>
                <a class="l-boton l-boton--linea" href="tel:<?= e(preg_replace('/\s+/', '', $negocio['telefono']) ?? '') ?>">Llamar</a>
            <?php endif; ?>
            <?php if ($waEnlace !== null): ?>
                <a class="l-boton" href="<?= url($waEnlace) ?>" rel="nofollow noopener" target="_blank" data-asx-wa>WhatsApp</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main>
    <?= $contenido ?>
</main>

<footer class="l-pie">
    <div class="l-contenedor l-pie__fila">
        <span>&copy; <?= date('Y') ?> <?= e($negocio['nombre'] ?? '') ?></span>
        <span>
            <a href="/@<?= e($negocio['slug'] ?? '') ?>">Perfil</a> ·
            <a href="/privacidad/<?= e($negocio['slug'] ?? '') ?>">Aviso de privacidad</a>
        </span>
    </div>
</footer>

<?php if ($landing['sello']): ?>
    <?php /*
      Ciclo de crecimiento 1: sello discreto solo en el plan gratis, con
      `rel="nofollow"` para no manipular el SEO propio (RF-310).
    */ ?>
    <div class="l-sello">
        Hecho con <a href="<?= e(ASX_ORIGEN) ?>/crear?origen=sello" rel="nofollow">ASX — crea tu página gratis</a>
    </div>
<?php endif; ?>

<?php if ($waEnlace !== null): ?>
    <a class="l-wa" href="<?= url($waEnlace) ?>" rel="nofollow noopener" target="_blank" data-asx-wa
       aria-label="Escribir por WhatsApp a <?= e($negocio['nombre'] ?? '') ?>">
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.7-.9-2-1s-.5-.2-.7.1-.8 1-.9 1.2-.3.2-.6.1a8 8 0 0 1-2.4-1.5 9 9 0 0 1-1.6-2c-.2-.4 0-.5.1-.7l.5-.6.3-.5v-.5l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4a3.2 3.2 0 0 0-1 2.4 5.6 5.6 0 0 0 1.2 3 12.7 12.7 0 0 0 4.9 4.3c2.3.9 2.3.6 2.7.6a2.9 2.9 0 0 0 2-1.4 2.4 2.4 0 0 0 .2-1.4zM12 2a10 10 0 0 0-8.6 15l-1.3 4.7L7 20.4A10 10 0 1 0 12 2z"/></svg>
        <span>WhatsApp</span>
    </a>
<?php endif; ?>

<?php /*
  Recolector propio: `defer`, sin dependencias. Si lo bloquean, la landing y el
  formulario siguen funcionando (RF-130).
*/ ?>
<script defer
        src="<?= e(activo('assets/js/asx.js')) ?>"
        data-endpoint="/e"
        data-landing="<?= e($landing['slug']) ?>"
        data-version="<?= e((string) $landing['version']) ?>"></script>
<script type="module" src="<?= e(activo('assets/js/portal.js')) ?>"></script>
</body>
</html>
