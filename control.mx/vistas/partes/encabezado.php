<?php
/**
 * Encabezado de pantalla: miga de pan, título, texto de apoyo y acciones.
 *
 * @var string $titulo
 * @var string $tituloPagina  Título visible, si difiere del de la pestaña.
 * @var string $apoyo         Una línea que explica para qué sirve la pantalla.
 * @var list<array{texto:string, ruta:string}> $miga
 * @var string $acciones      HTML ya construido de los botones.
 * @var string|null $tutorial Identificador del recorrido guiado (RF-210).
 */

declare(strict_types=1);

use function Ctrl\e;

$miga        = $miga     ?? [];
$acciones    = $acciones ?? '';
$apoyo       = $apoyo    ?? '';
$tituloPagina = $tituloPagina ?? $titulo;
$tutorial    = $tutorial ?? null;
?>
<div class="asx-encabezado">
    <?php if ($miga !== []): ?>
        <nav aria-label="Ruta de navegación">
            <ol class="breadcrumb asx-miga">
                <li class="breadcrumb-item"><a href="/">Inicio</a></li>
                <?php foreach ($miga as $i => $paso): ?>
                    <?php $ultimo = $i === count($miga) - 1; ?>
                    <li class="breadcrumb-item<?= $ultimo ? ' active' : '' ?>"<?= $ultimo ? ' aria-current="page"' : '' ?>>
                        <?php if ($ultimo || $paso['ruta'] === ''): ?>
                            <?= e($paso['texto']) ?>
                        <?php else: ?>
                            <a href="<?= e($paso['ruta']) ?>"><?= e($paso['texto']) ?></a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>
    <?php endif; ?>

    <div class="asx-encabezado__fila">
        <div class="asx-encabezado__texto">
            <h1><?= e($tituloPagina) ?></h1>
            <?php if ($apoyo !== ''): ?>
                <p><?= e($apoyo) ?></p>
            <?php endif; ?>
        </div>

        <div class="asx-encabezado__acciones">
            <?php if ($tutorial !== null): ?>
                <?php /* Cada pantalla enseña: el recorrido vive en el flujo (RF-210). */ ?>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-tutorial="<?= e($tutorial) ?>">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Cómo funciona
                </button>
            <?php endif; ?>
            <?= $acciones ?>
        </div>
    </div>
</div>
