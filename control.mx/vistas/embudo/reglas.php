<?php
/**
 * Reglas de movimiento automático por evento verificado (RF-098).
 *
 * Son visibles, auditables e IDEMPOTENTES: una regla se dispara máximo una vez
 * por liga. Y nunca se disparan con aperturas clasificadas como bot.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$reglas = [
    ['nombre' => 'Abrió la propuesta dos veces',    'cuando' => 'Abre su liga rastreada por 2.ª vez',            'entonces' => 'Mueve la tarjeta a «Propuesta» y avisa al responsable', 'activa' => true,  'disparos' => 34],
    ['nombre' => 'Llenó el formulario',             'cuando' => 'Envía cualquier formulario',                    'entonces' => 'Crea la tarjeta en «Nuevo» y asigna por turnos',        'activa' => true,  'disparos' => 641],
    ['nombre' => 'Tocó WhatsApp desde la página',   'cuando' => 'Hace clic en el botón de WhatsApp',             'entonces' => 'Mueve a «Contactado» y crea tarea de seguimiento',      'activa' => true,  'disparos' => 128],
    ['nombre' => 'Se enfrió',                       'cuando' => 'Pasan 21 días sin actividad en etapa abierta',  'entonces' => 'Etiqueta como «Frío» y avisa al responsable',            'activa' => true,  'disparos' => 92],
    ['nombre' => 'Leyó toda la propuesta',          'cuando' => 'Llega al 90% de la página con liga',            'entonces' => 'Sube el puntaje y avisa al responsable',                 'activa' => false, 'disparos' => 0],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Reglas automáticas',
    'apoyo'        => 'Las tarjetas se mueven solas cuando pasa algo verificable. Cada regla se dispara una sola vez por liga, así que no se acumulan movimientos falsos.',
    'miga'         => [['texto' => 'Embudo', 'ruta' => '/embudo'], ['texto' => 'Reglas', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nueva regla</button>',
]); ?>

<div class="asx-panel">
    <?php foreach ($reglas as $regla): ?>
        <div class="asx-regla">
            <div class="form-check form-switch flex-shrink-0">
                <input class="form-check-input" type="checkbox" id="regla<?= e(md5($regla['nombre'])) ?>" <?= $regla['activa'] ? 'checked' : '' ?>>
                <label class="form-check-label visually-hidden" for="regla<?= e(md5($regla['nombre'])) ?>">
                    Activar la regla <?= e($regla['nombre']) ?>
                </label>
            </div>

            <div class="flex-grow-1">
                <strong style="font-size:.95rem"><?= e($regla['nombre']) ?></strong>
                <div class="asx-regla__flujo">
                    <span class="asx-regla__parte"><small class="text-muted d-block">Cuando</small><?= e($regla['cuando']) ?></span>
                    <span class="asx-regla__flecha" aria-hidden="true">→</span>
                    <span class="asx-regla__parte"><small class="text-muted d-block">Entonces</small><?= e($regla['entonces']) ?></span>
                </div>
            </div>

            <div class="text-end flex-shrink-0">
                <strong class="d-block"><?= (int) $regla['disparos'] ?></strong>
                <small class="text-muted">disparos</small>
            </div>

            <button class="btn btn-sm btn-outline-secondary flex-shrink-0" type="button">Editar</button>
        </div>
    <?php endforeach; ?>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Qué puede disparar una regla</h2>
        <ul class="list-unstyled mb-0 small">
            <?php foreach (['Se envía un formulario', 'Se abre una liga rastreada', 'Se toca el botón de WhatsApp', 'Se llega a cierto punto de la página', 'La tarjeta cambia de etapa', 'Pasan N días sin actividad', 'Se modifica una propiedad'] as $d): ?>
                <li class="py-2 border-bottom"><?= e($d) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Qué puede hacer una regla</h2>
        <ul class="list-unstyled mb-0 small">
            <?php foreach (['Mover la tarjeta de etapa', 'Asignar responsable', 'Crear una tarea', 'Agregar o quitar etiqueta', 'Cambiar una propiedad', 'Avisar al responsable', 'Agregar a una lista'] as $a): ?>
                <li class="py-2 border-bottom"><?= e($a) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<div class="asx-panel">
    <div class="alert alert-primary mb-0" role="note">
        <strong>Los previsualizadores no cuentan.</strong>
        Cuando mandas una liga por WhatsApp, WhatsApp la abre solo para generar la vista previa. Eso
        <em>no</em> dispara ninguna regla ni cuenta como apertura: si contara, el producto te estaría
        mintiendo sobre quién leyó tu propuesta.
    </div>
</div>

<style>
.asx-regla {
    display: flex; gap: 16px; align-items: center; flex-wrap: wrap;
    padding: 16px 0; border-bottom: 1px solid var(--asx-linea);
}
.asx-regla:last-child { border-bottom: 0; }
.asx-regla__flujo { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; margin-top: 6px; }
.asx-regla__parte {
    background: var(--asx-fondo); border: 1px solid var(--asx-linea);
    border-radius: 8px; padding: 6px 12px; font-size: .84rem;
}
.asx-regla__flecha { color: var(--asx-suave); font-weight: 800; }
</style>
