<?php
/**
 * Constructor de formulario. Cada campo se mapea a una propiedad del contacto
 * (RF-070) y la casilla de consentimiento es obligatoria cuando se recolectan
 * datos personales (RF-077).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$campos = [
    ['etiqueta' => 'Nombre',            'tipo' => 'Texto',      'propiedad' => 'Nombre',                'requerido' => true,  'ancho' => 'Medio'],
    ['etiqueta' => 'WhatsApp',          'tipo' => 'Teléfono',   'propiedad' => 'Teléfono / WhatsApp',   'requerido' => true,  'ancho' => 'Medio'],
    ['etiqueta' => 'Correo',            'tipo' => 'Correo',     'propiedad' => 'Correo',                'requerido' => false, 'ancho' => 'Completo'],
    ['etiqueta' => 'Tipo de proyecto',  'tipo' => 'Selección',  'propiedad' => 'Tipo de proyecto',      'requerido' => true,  'ancho' => 'Completo'],
    ['etiqueta' => 'Presupuesto',       'tipo' => 'Selección',  'propiedad' => 'Presupuesto aproximado','requerido' => false, 'ancho' => 'Completo'],
    ['etiqueta' => 'Cuéntanos',         'tipo' => 'Área',       'propiedad' => 'Nota inicial',          'requerido' => false, 'ancho' => 'Completo'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Constructor de formulario',
    'apoyo'        => 'Cada campo se guarda en una propiedad del contacto. Entre menos campos pidas, más gente lo llena.',
    'miga'         => [['texto' => 'Formularios', 'ruta' => '/formularios'], ['texto' => 'Constructor', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-outline-secondary" href="/formularios">Cancelar</a>'
                    . '<button class="btn btn-primary" type="button">Guardar formulario</button>',
]); ?>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Campos</h2>
            <p class="asx-panel__apoyo">Arrastra para reordenar, o usa el menú de cada campo.</p>

            <div class="asx-tabla-marco">
                <table class="table align-middle mb-0">
                    <caption class="visually-hidden">Campos del formulario y la propiedad donde se guarda cada uno</caption>
                    <thead>
                        <tr><th scope="col">Etiqueta</th><th scope="col">Tipo</th><th scope="col">Se guarda en</th>
                            <th scope="col">Obligatorio</th><th scope="col">Ancho</th><th scope="col" class="text-end"></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($campos as $i => $campo): ?>
                            <tr>
                                <th scope="row" class="fw-normal">
                                    <span class="text-muted me-2" aria-hidden="true">⠿</span><?= e($campo['etiqueta']) ?>
                                </th>
                                <td><span class="asx-etiqueta asx-etiqueta--gris"><?= e($campo['tipo']) ?></span></td>
                                <td class="text-muted small"><?= e($campo['propiedad']) ?></td>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="req<?= $i ?>" <?= $campo['requerido'] ? 'checked' : '' ?>>
                                        <label class="form-check-label visually-hidden" for="req<?= $i ?>">
                                            <?= e($campo['etiqueta']) ?> es obligatorio
                                        </label>
                                    </div>
                                </td>
                                <td class="text-muted small"><?= e($campo['ancho']) ?></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-link text-muted p-1" type="button" aria-label="Opciones de <?= e($campo['etiqueta']) ?>">⋯</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2 flex-wrap mt-3">
                <?php foreach (['Texto', 'Correo', 'Teléfono', 'Número', 'Selección', 'Fecha', 'Área', 'Casilla'] as $tipo): ?>
                    <button class="btn btn-sm btn-outline-secondary" type="button">+ <?= e($tipo) ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Consentimiento</h2>
            <p class="asx-panel__apoyo">
                Obligatorio siempre que pidas datos personales. El texto exacto que acepta cada persona
                queda registrado con su versión y su fecha.
            </p>

            <label class="form-label" for="textoConsentimiento">Texto de la casilla</label>
            <textarea class="form-control mb-2" id="textoConsentimiento" rows="3">Autorizo a Agencia Enfoque a contactarme por teléfono, WhatsApp o correo para atender mi solicitud.</textarea>
            <p class="form-text">
                Agregamos automáticamente el enlace a tu aviso de privacidad en
                <code>asx.mx/privacidad/agencia-enfoque</code>.
            </p>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué pasa al enviar</h2>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="embudoDestino">Embudo</label>
                    <select class="form-select" id="embudoDestino">
                        <option>Ventas</option><option>Eventos</option><option>Postventa</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="etapaDestino">Etapa inicial</label>
                    <select class="form-select" id="etapaDestino">
                        <option>Nuevo</option><option>Contactado</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="responsableDestino">Se asigna a</label>
                    <select class="form-select" id="responsableDestino">
                        <option>Repartir entre el equipo por turnos</option>
                        <option>Karla Domínguez</option><option>Mónica Estrada</option><option>Diego Fuentes</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="mensajeGracias">Mensaje de gracias</label>
                    <input class="form-control" type="text" id="mensajeGracias"
                           value="¡Gracias! Te contactamos hoy mismo.">
                </div>
            </div>

            <p class="form-text mb-0">
                El mensaje de gracias aparece en la misma página, sin recargar ni mandar a otra dirección.
            </p>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Así se ve</h2>

            <div class="border rounded-3 p-3">
                <div class="row g-2">
                    <div class="col-6"><label class="form-label small">Nombre *</label><input class="form-control form-control-sm" disabled></div>
                    <div class="col-6"><label class="form-label small">WhatsApp *</label><input class="form-control form-control-sm" disabled></div>
                    <div class="col-12"><label class="form-label small">Correo</label><input class="form-control form-control-sm" disabled></div>
                    <div class="col-12"><label class="form-label small">Tipo de proyecto *</label><select class="form-select form-select-sm" disabled><option>Elige una opción</option></select></div>
                    <div class="col-12"><label class="form-label small">Presupuesto</label><select class="form-select form-select-sm" disabled><option>Elige una opción</option></select></div>
                    <div class="col-12"><label class="form-label small">Cuéntanos</label><textarea class="form-control form-control-sm" rows="2" disabled></textarea></div>
                    <div class="col-12">
                        <div class="bg-light rounded p-2 d-flex gap-2 align-items-start" style="font-size:.72rem">
                            <input class="form-check-input mt-1" type="checkbox" disabled aria-label="Casilla de consentimiento de ejemplo">
                            <span class="text-muted">Autorizo a Agencia Enfoque a contactarme… <u>aviso de privacidad</u></span>
                        </div>
                    </div>
                    <div class="col-12"><span class="btn btn-primary btn-sm w-100 mt-1">Pedir presupuesto</span></div>
                </div>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Entre menos campos, mejor</h2>
            <p class="asx-panel__apoyo mb-0">
                Tienes <strong>6 campos</strong>, 3 de ellos obligatorios. En nuestras mediciones, cada campo
                obligatorio de más reduce alrededor de 7% los envíos completados. Si dudas de alguno,
                déjalo opcional.
            </p>
        </div>
    </aside>
</div>
