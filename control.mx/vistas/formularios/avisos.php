<?php
/**
 * Avisos de lead nuevo (RF-074). El fallo de un aviso JAMÁS revierte la
 * captación: el contacto ya está guardado antes de intentar avisar.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Avisos de lead nuevo',
    'apoyo'        => 'Cómo te enteras cuando alguien llena tu formulario. Responder en los primeros 5 minutos multiplica por varias veces la probabilidad de cerrar.',
    'miga'         => [['texto' => 'Formularios', 'ruta' => '/formularios'], ['texto' => 'Avisos', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Guardar</button>',
]); ?>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Por dónde te avisamos</h2>

        <?php
        $canales = [
            ['clave' => 'web',    'nombre' => 'Aviso en la aplicación',  'ayuda' => 'Aparece al instante mientras tengas ASX abierto.',             'activo' => true,  'disponible' => true],
            ['clave' => 'correo', 'nombre' => 'Correo',                  'ayuda' => 'Al responsable asignado, con los datos del lead.',              'activo' => true,  'disponible' => true],
            ['clave' => 'resumen','nombre' => 'Resumen diario',          'ayuda' => 'Un correo cada mañana con los leads del día anterior.',         'activo' => false, 'disponible' => true],
            ['clave' => 'wa',     'nombre' => 'WhatsApp',                'ayuda' => 'Mensaje por plantilla oficial al responsable.',                 'activo' => false, 'disponible' => false],
        ];
        ?>

        <?php foreach ($canales as $canal): ?>
            <div class="d-flex justify-content-between align-items-start gap-3 py-3 border-bottom">
                <div>
                    <strong style="font-size:.94rem"><?= e($canal['nombre']) ?></strong>
                    <?php if (!$canal['disponible']): ?>
                        <span class="asx-etiqueta asx-etiqueta--gris ms-2">Pronto</span>
                    <?php endif; ?>
                    <p class="text-muted small mb-0"><?= e($canal['ayuda']) ?></p>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="canal<?= e($canal['clave']) ?>"
                           <?= $canal['activo'] ? 'checked' : '' ?> <?= $canal['disponible'] ? '' : 'disabled' ?>>
                    <label class="form-check-label visually-hidden" for="canal<?= e($canal['clave']) ?>">
                        Activar <?= e($canal['nombre']) ?>
                    </label>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Respuesta automática al lead</h2>
        <p class="asx-panel__apoyo">
            La IA prepara el borrador. <strong>No se manda nada</strong> hasta que tú lo actives.
        </p>

        <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="respuestaAuto">
            <label class="form-check-label" for="respuestaAuto">Mandar respuesta automática</label>
        </div>

        <label class="form-label" for="textoRespuesta">Borrador</label>
        <textarea class="form-control mb-2" id="textoRespuesta" rows="6">Hola {nombre}, gracias por escribirnos.

Recibimos tu solicitud sobre {tipo_proyecto} y ya la estamos revisando. Te contactamos hoy mismo por WhatsApp con una propuesta concreta.

Si es urgente, escríbenos directo al 81 2345 6789.

— Agencia Enfoque</textarea>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="asx-etiqueta">Escrito por IA · edítalo si quieres</span>
            <button class="btn btn-sm btn-outline-primary" type="button">Reescribir (1 crédito)</button>
        </div>
    </div>
</div>

<div class="asx-panel">
    <div class="alert alert-primary mb-0" role="note">
        <strong>Un aviso que falla nunca pierde el lead.</strong>
        El contacto se guarda primero y los avisos se mandan después. Si el correo rebota o la
        notificación no llega, el lead ya está en tu CRM y en tu embudo.
    </div>
</div>
