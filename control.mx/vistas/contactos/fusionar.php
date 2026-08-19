<?php
/**
 * Fusión de duplicados. La fusión conserva la línea de tiempo COMPLETA de
 * ambos registros: ningún evento se pierde al unir (RF-024).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$parejas = [
    ['a' => 'Mónica Salazar Ruiz', 'b' => 'Monica Salazar',       'coincide' => 'Mismo teléfono +52 998 123 0002', 'eventos' => [14, 3],  'confianza' => 'alta'],
    ['a' => 'Roberto Aguilar M.',  'b' => 'Roberto Aguilar Mendoza','coincide' => 'Mismo correo raguilar@tallerruiz.mx', 'eventos' => [22, 1], 'confianza' => 'alta'],
    ['a' => 'Paulina Ibarra',      'b' => 'Paulina Ibarra Fuentes','coincide' => 'Mismo teléfono +52 477 719 0010', 'eventos' => [9, 6],   'confianza' => 'alta'],
    ['a' => 'Luis Hernández P.',   'b' => 'Luis Hernandez',        'coincide' => 'Nombre muy parecido y misma empresa', 'eventos' => [31, 2], 'confianza' => 'media'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Contactos duplicados',
    'apoyo'        => 'Al fusionar, los dos registros se vuelven uno solo y se conserva la línea de tiempo completa de ambos. No se pierde ningún evento.',
    'miga'         => [['texto' => 'Contactos', 'ruta' => '/contactos'], ['texto' => 'Duplicados', 'ruta' => '']],
]); ?>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="asx-panel__titulo">4 posibles duplicados</h2>
            <p class="asx-panel__apoyo mb-0">Detectados por correo o teléfono normalizado.</p>
        </div>
        <button class="btn btn-outline-secondary btn-sm" type="button"
                data-confirmar="Se fusionan los 3 duplicados de confianza alta. Cada par conserva la línea de tiempo completa. ¿Continuar?">
            Fusionar los 3 de confianza alta
        </button>
    </div>

    <?php foreach ($parejas as $pareja): ?>
        <div class="asx-duplicado">
            <div class="asx-duplicado__lado">
                <p class="text-muted small mb-1">Se conserva</p>
                <strong><?= e($pareja['a']) ?></strong>
                <small class="d-block text-muted"><?= (int) $pareja['eventos'][0] ?> eventos en su línea de tiempo</small>
            </div>

            <div class="asx-duplicado__centro">
                <span aria-hidden="true">+</span>
                <small class="d-block text-muted mt-1"><?= e($pareja['coincide']) ?></small>
                <span class="asx-etiqueta asx-etiqueta--<?= $pareja['confianza'] === 'alta' ? 'verde' : 'ambar' ?> mt-2">
                    Confianza <?= e($pareja['confianza']) ?>
                </span>
            </div>

            <div class="asx-duplicado__lado">
                <p class="text-muted small mb-1">Se absorbe</p>
                <strong><?= e($pareja['b']) ?></strong>
                <small class="d-block text-muted"><?= (int) $pareja['eventos'][1] ?> eventos que se suman</small>
            </div>

            <div class="asx-duplicado__acciones">
                <button class="btn btn-primary btn-sm" type="button"
                        data-confirmar="Se fusionan «<?= e($pareja['a']) ?>» y «<?= e($pareja['b']) ?>» en un solo contacto con <?= (int) ($pareja['eventos'][0] + $pareja['eventos'][1]) ?> eventos. ¿Continuar?">
                    Fusionar
                </button>
                <button class="btn btn-outline-secondary btn-sm" type="button">No son la misma persona</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<style>
.asx-duplicado {
    display: grid;
    grid-template-columns: 1fr auto 1fr auto;
    gap: 18px; align-items: center;
    padding: 16px; margin-bottom: 12px;
    border: 1px solid var(--asx-linea); border-radius: 12px;
}
.asx-duplicado__centro { text-align: center; min-width: 180px; color: var(--asx-suave); }
.asx-duplicado__acciones { display: flex; flex-direction: column; gap: 6px; }
@media (max-width: 900px) {
    .asx-duplicado { grid-template-columns: 1fr; }
    .asx-duplicado__acciones { flex-direction: row; }
}
</style>
