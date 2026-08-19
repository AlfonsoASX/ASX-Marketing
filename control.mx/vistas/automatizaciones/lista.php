<?php
/**
 * Automatizaciones (M13, F3): disparador → condición → acción.
 *
 * Toda ejecución es idempotente, auditable y con límite de profundidad: una
 * automatización no dispara otra en cadena infinita.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\haceQue;

$automatizaciones = [
    ['nombre' => 'Bienvenida al lead nuevo',       'disparador' => 'Se envía un formulario',              'condicion' => 'Origen = página de obra',        'accion' => 'Manda correo de bienvenida y crea tarea de llamada',  'activa' => true,  'ejecuciones' => 214, 'ultima' => date('c', strtotime('-42 minutes'))],
    ['nombre' => 'Recordatorio a los 3 días',      'disparador' => 'Pasan 3 días sin actividad',          'condicion' => 'Etapa = Contactado',             'accion' => 'Crea tarea de seguimiento al responsable',            'activa' => true,  'ejecuciones' => 86,  'ultima' => date('c', strtotime('-5 hours'))],
    ['nombre' => 'Aviso de propuesta abierta',     'disparador' => 'Abre su liga rastreada',              'condicion' => 'Es la 2.ª apertura o más',       'accion' => 'Avisa al responsable al momento',                     'activa' => true,  'ejecuciones' => 34,  'ultima' => date('c', strtotime('-6 minutes'))],
    ['nombre' => 'Marcar como frío',               'disparador' => 'Pasan 21 días sin actividad',         'condicion' => 'Etapa abierta',                  'accion' => 'Agrega etiqueta «Frío» y quita de la lista activa',    'activa' => true,  'ejecuciones' => 92,  'ultima' => date('c', strtotime('-1 day'))],
    ['nombre' => 'Encuesta post venta',            'disparador' => 'La tarjeta pasa a Ganado',            'condicion' => 'Valor mayor a $50,000',          'accion' => 'Manda encuesta 7 días después del cierre',            'activa' => false, 'ejecuciones' => 0,   'ultima' => null],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Automatizaciones',
    'apoyo'        => 'Cuando pasa algo, ASX reacciona por ti. Cada automatización se ejecuta una sola vez por evento y todo queda registrado.',
    'miga'         => [['texto' => 'Automatizaciones', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-primary" href="/automatizaciones/editor">Nueva automatización</a>',
]); ?>

<div class="asx-panel">
    <?php foreach ($automatizaciones as $auto): ?>
        <div class="asx-auto">
            <div class="form-check form-switch flex-shrink-0">
                <input class="form-check-input" type="checkbox" id="auto<?= e(md5($auto['nombre'])) ?>" <?= $auto['activa'] ? 'checked' : '' ?>>
                <label class="form-check-label visually-hidden" for="auto<?= e(md5($auto['nombre'])) ?>">
                    Activar <?= e($auto['nombre']) ?>
                </label>
            </div>

            <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <strong style="font-size:.96rem"><?= e($auto['nombre']) ?></strong>
                    <?php if (!$auto['activa']): ?>
                        <span class="asx-etiqueta asx-etiqueta--gris">Pausada</span>
                    <?php endif; ?>
                </div>

                <div class="asx-auto__flujo">
                    <span class="asx-auto__parte"><small class="text-muted d-block">Cuando</small><?= e($auto['disparador']) ?></span>
                    <span class="asx-auto__flecha" aria-hidden="true">→</span>
                    <span class="asx-auto__parte"><small class="text-muted d-block">Y si</small><?= e($auto['condicion']) ?></span>
                    <span class="asx-auto__flecha" aria-hidden="true">→</span>
                    <span class="asx-auto__parte"><small class="text-muted d-block">Entonces</small><?= e($auto['accion']) ?></span>
                </div>
            </div>

            <div class="text-end flex-shrink-0">
                <strong class="d-block"><?= (int) $auto['ejecuciones'] ?></strong>
                <small class="text-muted d-block">ejecuciones</small>
                <?php if ($auto['ultima'] !== null): ?>
                    <small class="text-muted"><?= e(haceQue($auto['ultima'])) ?></small>
                <?php endif; ?>
            </div>

            <a class="btn btn-sm btn-outline-secondary flex-shrink-0" href="/automatizaciones/editor">Editar</a>
        </div>
    <?php endforeach; ?>
</div>

<div class="asx-panel">
    <div class="alert alert-primary mb-0" role="note">
        <strong>Nunca en cascada infinita.</strong>
        Una automatización puede disparar otra, pero solo hasta tres niveles de profundidad. Si un cambio
        provocara un ciclo, lo detenemos y te avisamos en lugar de dejar que se repita solo.
    </div>
</div>

<style>
.asx-auto { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; padding: 16px 0; border-bottom: 1px solid var(--asx-linea); }
.asx-auto:last-child { border-bottom: 0; }
.asx-auto__flujo { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-top: 6px; }
.asx-auto__parte { background: var(--asx-fondo); border: 1px solid var(--asx-linea); border-radius: 8px; padding: 6px 12px; font-size: .83rem; }
.asx-auto__flecha { color: var(--asx-suave); font-weight: 800; }
</style>
