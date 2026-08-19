<?php
/**
 * Editor de automatización: disparador → condición → acción (M13).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Editor de automatización',
    'apoyo'        => 'Tres pasos: qué la dispara, en qué casos aplica y qué debe hacer.',
    'miga'         => [['texto' => 'Automatizaciones', 'ruta' => '/automatizaciones'], ['texto' => 'Editor', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-outline-secondary" href="/automatizaciones">Cancelar</a>'
                    . '<button class="btn btn-primary" type="button">Guardar y activar</button>',
]); ?>

<div class="asx-rejilla-app">
    <form method="post" action="/automatizaciones/editor" novalidate>
        <div class="asx-panel">
            <label class="form-label" for="autoNombre">Nombre de la automatización</label>
            <input class="form-control" type="text" id="autoNombre" value="Bienvenida al lead nuevo" style="max-width:520px">
            <p class="form-text mb-0">Ponle un nombre que explique qué hace, para que tu equipo lo entienda de un vistazo.</p>
        </div>

        <div class="asx-panel">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="asx-paso__marca" style="background:var(--asx-marca);border-color:var(--asx-marca);color:#fff">1</span>
                <h2 class="asx-panel__titulo mb-0">Cuándo se dispara</h2>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="disparador">Qué tiene que pasar</label>
                    <select class="form-select" id="disparador">
                        <option>Se envía un formulario</option>
                        <option>Se abre una liga rastreada</option>
                        <option>La tarjeta cambia de etapa</option>
                        <option>Se modifica una propiedad del contacto</option>
                        <option>Pasan N días sin actividad</option>
                        <option>Llega una fecha</option>
                        <option>Se toca el botón de WhatsApp</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="disparadorDetalle">En cuál</label>
                    <select class="form-select" id="disparadorDetalle">
                        <option>Cualquier formulario</option>
                        <option>Solicitar presupuesto</option>
                        <option>Cotizar reparación</option>
                        <option>Consultar disponibilidad</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="asx-panel">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="asx-paso__marca" style="background:var(--asx-marca);border-color:var(--asx-marca);color:#fff">2</span>
                <h2 class="asx-panel__titulo mb-0">Solo si se cumple</h2>
            </div>
            <p class="asx-panel__apoyo">Opcional. Sin condiciones, se ejecuta siempre que ocurra el disparador.</p>

            <div class="row g-2 align-items-end mb-2">
                <div class="col-md-4">
                    <label class="form-label" for="cond1">Propiedad</label>
                    <select class="form-select" id="cond1">
                        <option>Origen</option><option>Etapa del embudo</option><option>Ciudad</option>
                        <option>Valor de la oportunidad</option><option>Puntaje</option><option>Responsable</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="cond2">Comparación</label>
                    <select class="form-select" id="cond2">
                        <option>es igual a</option><option>no es</option><option>contiene</option>
                        <option>es mayor que</option><option>es menor que</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="cond3">Valor</label>
                    <input class="form-control" type="text" id="cond3" value="Página de obra">
                </div>
                <div class="col-md-1">
                    <button class="btn btn-outline-secondary w-100" type="button" aria-label="Quitar condición">✕</button>
                </div>
            </div>

            <button class="btn btn-sm btn-outline-secondary" type="button">+ Agregar condición</button>
        </div>

        <div class="asx-panel">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="asx-paso__marca" style="background:var(--asx-marca);border-color:var(--asx-marca);color:#fff">3</span>
                <h2 class="asx-panel__titulo mb-0">Qué hacer</h2>
            </div>

            <div class="asx-accion mb-2">
                <select class="form-select" style="max-width:280px" aria-label="Primera acción">
                    <option>Mandar un correo</option><option>Mover la tarjeta de etapa</option>
                    <option>Crear una tarea</option><option>Asignar responsable</option>
                    <option>Agregar etiqueta</option><option>Cambiar una propiedad</option>
                    <option>Avisar al responsable</option><option>Agregar a una lista</option>
                </select>
                <input class="form-control" type="text" value="Plantilla: Bienvenida" aria-label="Detalle de la primera acción">
                <button class="btn btn-outline-secondary" type="button" aria-label="Quitar acción">✕</button>
            </div>

            <div class="asx-accion mb-3">
                <select class="form-select" style="max-width:280px" aria-label="Segunda acción">
                    <option>Crear una tarea</option><option>Mandar un correo</option>
                </select>
                <input class="form-control" type="text" value="Llamar al lead · vence en 1 día" aria-label="Detalle de la segunda acción">
                <button class="btn btn-outline-secondary" type="button" aria-label="Quitar acción">✕</button>
            </div>

            <button class="btn btn-sm btn-outline-secondary" type="button">+ Agregar acción</button>
        </div>
    </form>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Resumen en español</h2>
            <p class="asx-panel__apoyo mb-0" style="font-size:.94rem">
                Cuando alguien <strong>envíe cualquier formulario</strong>, y su <strong>origen sea la
                página de obra</strong>, ASX le <strong>mandará el correo de bienvenida</strong> y
                <strong>creará una tarea de llamada</strong> con vencimiento en un día.
            </p>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Antes de activarla</h2>
            <ul class="list-unstyled mb-0 small">
                <li class="d-flex gap-2 py-2 border-bottom">
                    <span class="text-success" aria-hidden="true">✓</span>
                    <span>Solo se manda correo a contactos con consentimiento vigente.</span>
                </li>
                <li class="d-flex gap-2 py-2 border-bottom">
                    <span class="text-success" aria-hidden="true">✓</span>
                    <span>Cada contacto la dispara una sola vez por evento.</span>
                </li>
                <li class="d-flex gap-2 py-2">
                    <span class="text-success" aria-hidden="true">✓</span>
                    <span>Puedes pausarla en cualquier momento sin perder el historial.</span>
                </li>
            </ul>
        </div>

        <div class="asx-panel">
            <button class="btn btn-outline-secondary w-100" type="button">Probar con un contacto</button>
        </div>
    </aside>
</div>

<style>
.asx-accion { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
.asx-accion .form-control { flex: 1 1 240px; }
</style>
