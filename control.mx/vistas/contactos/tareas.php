<?php
/**
 * Tareas con vencimiento y responsable (RF-029).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\haceQue;

$tareas = [
    ['titulo' => 'Llamar a Fernando Ríos para confirmar la visita', 'contacto' => 'Fernando Ríos Camacho', 'quien' => 'Karla Domínguez', 'vence' => date('c', strtotime('-1 day')),   'hecha' => false],
    ['titulo' => 'Mandar propuesta de acabados desglosada',         'contacto' => 'Luis Hernández Pérez',  'quien' => 'Karla Domínguez', 'vence' => date('c', strtotime('+4 hours')), 'hecha' => false],
    ['titulo' => 'Confirmar fecha del salón con Paulina',           'contacto' => 'Paulina Ibarra Fuentes','quien' => 'Mónica Estrada',  'vence' => date('c', strtotime('+1 day')),   'hecha' => false],
    ['titulo' => 'Cotizar cámaras adicionales para bodega',         'contacto' => 'Ricardo Márquez Solís', 'quien' => 'Diego Fuentes',   'vence' => date('c', strtotime('+2 days')),  'hecha' => false],
    ['titulo' => 'Enviar contrato firmado a Mónica Salazar',        'contacto' => 'Mónica Salazar Ruiz',   'quien' => 'Karla Domínguez', 'vence' => date('c', strtotime('+3 days')),  'hecha' => false],
    ['titulo' => 'Agendar visita a obra en Querétaro',              'contacto' => 'Natalia Rangel Ochoa',  'quien' => 'Mónica Estrada',  'vence' => date('c', strtotime('+5 days')),  'hecha' => false],
    ['titulo' => 'Llamar para confirmar visita a obra',             'contacto' => 'Luis Hernández Pérez',  'quien' => 'Karla Domínguez', 'vence' => date('c', strtotime('-2 days')),  'hecha' => true],
    ['titulo' => 'Mandar comparativo de aseguradoras',              'contacto' => 'Emilio Cabrera Duarte', 'quien' => 'Diego Fuentes',   'vence' => date('c', strtotime('-4 days')),  'hecha' => true],
];

$vencidas = array_filter($tareas, static fn(array $t): bool => !$t['hecha'] && strtotime($t['vence']) < time());
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Tareas',
    'apoyo'        => 'Lo que tú y tu equipo tienen que hacer, ligado al contacto correspondiente.',
    'miga'         => [['texto' => 'Tareas', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nueva tarea</button>',
]); ?>

<?php if ($vencidas !== []): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
        <strong>Tienes <?= count($vencidas) ?> <?= count($vencidas) === 1 ? 'tarea vencida' : 'tareas vencidas' ?>.</strong>
        Cada día que pasa baja la probabilidad de cerrar.
    </div>
<?php endif; ?>

<div class="asx-panel">
    <div class="d-flex gap-2 flex-wrap mb-3">
        <button class="btn btn-sm btn-primary" type="button">Pendientes</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">Vencidas</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">Completadas</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">Todas</button>
    </div>

    <?php foreach ($tareas as $i => $tarea): ?>
        <?php $vencida = !$tarea['hecha'] && strtotime($tarea['vence']) < time(); ?>
        <div class="d-flex align-items-start gap-3 py-3 border-bottom">
            <input class="form-check-input mt-1" type="checkbox" id="tarea<?= $i ?>"
                   <?= $tarea['hecha'] ? 'checked' : '' ?>>
            <div class="flex-grow-1">
                <label class="d-block fw-bold <?= $tarea['hecha'] ? 'text-decoration-line-through text-muted' : '' ?>" for="tarea<?= $i ?>">
                    <?= e($tarea['titulo']) ?>
                </label>
                <small class="text-muted">
                    <?= e($tarea['contacto']) ?> · <?= e($tarea['quien']) ?>
                </small>
            </div>
            <span class="asx-etiqueta asx-etiqueta--<?= $vencida ? 'roja' : ($tarea['hecha'] ? 'gris' : 'ambar') ?>">
                <?= $tarea['hecha'] ? 'Completada' : ($vencida ? 'Vencida ' . haceQue($tarea['vence']) : 'Vence ' . haceQue($tarea['vence'])) ?>
            </span>
        </div>
    <?php endforeach; ?>
</div>
