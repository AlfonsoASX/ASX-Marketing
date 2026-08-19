<?php
/**
 * Estado vacío. Toda lista tiene uno, y siempre explica qué es la pantalla y
 * ofrece la acción principal (CT-05, RF-213).
 *
 * @var string      $titulo
 * @var string      $texto
 * @var string      $accion       Etiqueta del botón principal.
 * @var string      $ruta
 * @var string|null $accionSecundaria
 * @var string|null $rutaSecundaria
 */

declare(strict_types=1);

use function Ctrl\e;

$accionSecundaria = $accionSecundaria ?? null;
$rutaSecundaria   = $rutaSecundaria ?? null;
?>
<div class="asx-vacio">
    <div class="asx-vacio__icono" aria-hidden="true">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
        </svg>
    </div>
    <h2><?= e($titulo) ?></h2>
    <p><?= e($texto) ?></p>
    <div class="asx-vacio__acciones">
        <a class="btn btn-primary" href="<?= e($ruta) ?>"><?= e($accion) ?></a>
        <?php if ($accionSecundaria !== null && $rutaSecundaria !== null): ?>
            <a class="btn btn-outline-secondary" href="<?= e($rutaSecundaria) ?>"><?= e($accionSecundaria) ?></a>
        <?php endif; ?>
    </div>
</div>
