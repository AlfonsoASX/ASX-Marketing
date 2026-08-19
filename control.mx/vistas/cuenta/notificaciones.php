<?php
/**
 * Preferencias de notificación por usuario.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$grupos = [
    'Lo urgente' => [
        ['Alguien llenó un formulario',            true,  true,  'Es tu lead nuevo: entre más rápido respondas, más cierras.'],
        ['Alguien abrió tu propuesta',            true,  false, 'El momento exacto en que están leyendo lo que mandaste.'],
        ['Alguien tocó tu botón de WhatsApp',     true,  false, 'Señal fuerte de interés.'],
    ],
    'Tu trabajo diario' => [
        ['Te asignaron un contacto',              true,  true,  ''],
        ['Tienes una tarea que vence hoy',        true,  true,  ''],
        ['Una tarjeta lleva mucho sin moverse',   true,  false, ''],
        ['Alguien te mencionó en una nota',       true,  true,  ''],
    ],
    'Tu cuenta' => [
        ['Tu página fue aprobada o rechazada',    true,  true,  ''],
        ['Vas llegando al límite de tu plan',     true,  true,  'Te avisamos al 80% para que no te agarre de sorpresa.'],
        ['Se acabaron tus créditos de IA',        true,  true,  ''],
        ['Alguien entró desde un dispositivo nuevo', true, true, ''],
        ['Cambios de plan y facturación',         false, true,  ''],
    ],
    'De ASX' => [
        ['Resumen semanal de tus resultados',     false, true,  'Cada lunes, con lo que pasó y qué cambiar.'],
        ['Funciones nuevas del producto',         false, true,  ''],
        ['Consejos para vender más',              false, false, ''],
    ],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Notificaciones',
    'apoyo'        => 'Qué te avisamos y por dónde. Estas preferencias son solo tuyas: cada persona del equipo tiene las suyas.',
    'miga'         => [['texto' => 'Mi perfil', 'ruta' => '/cuenta'], ['texto' => 'Notificaciones', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Guardar</button>',
]); ?>

<?php $vista->parte('pestanas-cuenta', ['activa' => 'notificaciones']); ?>

<?php foreach ($grupos as $titulo => $avisos): ?>
    <div class="asx-panel">
        <h2 class="asx-panel__titulo"><?= e($titulo) ?></h2>

        <div class="asx-tabla-marco">
            <table class="table align-middle mb-0">
                <caption class="visually-hidden">Preferencias de <?= e($titulo) ?></caption>
                <thead>
                    <tr>
                        <th scope="col">Aviso</th>
                        <th scope="col" class="text-center" style="width:120px">En la app</th>
                        <th scope="col" class="text-center" style="width:120px">Por correo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($avisos as $i => $aviso): ?>
                        <?php $id = md5($titulo . $i); ?>
                        <tr>
                            <th scope="row" class="fw-normal">
                                <span style="font-size:.92rem"><?= e($aviso[0]) ?></span>
                                <?php if ($aviso[3] !== ''): ?>
                                    <small class="d-block text-muted"><?= e($aviso[3]) ?></small>
                                <?php endif; ?>
                            </th>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block">
                                    <input class="form-check-input" type="checkbox" id="app<?= e($id) ?>" <?= $aviso[1] ? 'checked' : '' ?>>
                                    <label class="form-check-label visually-hidden" for="app<?= e($id) ?>">
                                        <?= e($aviso[0]) ?> en la aplicación
                                    </label>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block">
                                    <input class="form-check-input" type="checkbox" id="correo<?= e($id) ?>" <?= $aviso[2] ? 'checked' : '' ?>>
                                    <label class="form-check-label visually-hidden" for="correo<?= e($id) ?>">
                                        <?= e($aviso[0]) ?> por correo
                                    </label>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endforeach; ?>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Horario de silencio</h2>
    <p class="asx-panel__apoyo">Fuera de este horario no mandamos correos. Los avisos urgentes se acumulan y te llegan al día siguiente.</p>

    <div class="row g-3 align-items-end" style="max-width:520px">
        <div class="col-6">
            <label class="form-label" for="silencioInicio">Desde</label>
            <input class="form-control" type="time" id="silencioInicio" value="21:00">
        </div>
        <div class="col-6">
            <label class="form-label" for="silencioFin">Hasta</label>
            <input class="form-control" type="time" id="silencioFin" value="08:00">
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="silencioFinde" checked>
                <label class="form-check-label" for="silencioFinde">Tampoco los domingos</label>
            </div>
        </div>
    </div>
</div>
