<?php
/**
 * Editor de páginas · Tres paneles: bloques, lienzo y propiedades.
 *
 * Reglas duras del editor:
 * - Guarda un DOCUMENTO ESTRUCTURADO JSON versionado, nunca HTML (RF-055).
 * - Cada bloque tiene salida HTML fija; no hay posicionamiento libre.
 * - Máximo 6 controles visibles por bloque; el resto en «Más opciones» (RF-054).
 * - Arrastrar SIEMPRE tiene alternativa por menú y por teclado (RF-052).
 * - Autoguardado ≤ 5 s con indicador visible (RF-057).
 *
 * @var \Ctrl\Vista $vista
 * @var array<string,mixed> $consulta
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;

$bloques   = Datos::bloques();
$catalogo  = Datos::catalogoBloques();
$landing   = Datos::landings()[0];
?>

<div class="asx-editor" data-editor>

    <?php /* --- Panel izquierdo: bloques de la página --------------------- */ ?>
    <div class="asx-editor__panel">
        <div class="asx-editor__cabeza">
            <a href="/landings" class="btn btn-sm btn-outline-secondary" aria-label="Volver a mis páginas">←</a>
            <div class="flex-grow-1 min-width-0">
                <strong class="d-block text-truncate" style="font-size:.9rem"><?= e($landing['titulo']) ?></strong>
                <small class="text-muted" data-guardado>Guardado a las <?= date('H:i') ?></small>
            </div>
        </div>

        <ul class="nav nav-tabs px-2 pt-2" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#panelBloques" type="button" role="tab" aria-selected="true">Bloques</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#panelAgregar" type="button" role="tab" aria-selected="false">Agregar</button>
            </li>
        </ul>

        <div class="tab-content flex-grow-1">
            <div class="tab-pane fade show active" id="panelBloques" role="tabpanel">
                <p class="text-muted small px-3 pt-3 mb-0">
                    Arrastra para reordenar, o enfoca un bloque y usa <kbd>Alt</kbd> + <kbd>↑</kbd> / <kbd>↓</kbd>.
                </p>

                <div class="asx-bloque-lista" data-bloque-lista>
                    <?php foreach ($bloques as $i => $bloque): ?>
                        <div class="asx-bloque" data-bloque tabindex="0" draggable="true"
                             role="option" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                             data-bloque-nombre="<?= e($bloque['nombre']) ?>">
                            <span class="asx-bloque__asa" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><circle cx="9" cy="6" r="1.6"/><circle cx="15" cy="6" r="1.6"/><circle cx="9" cy="12" r="1.6"/><circle cx="15" cy="12" r="1.6"/><circle cx="9" cy="18" r="1.6"/><circle cx="15" cy="18" r="1.6"/></svg>
                            </span>
                            <span class="flex-grow-1 min-width-0">
                                <span class="asx-bloque__nombre d-block"><?= e($bloque['nombre']) ?></span>
                                <span class="asx-bloque__resumen d-block text-truncate"><?= e($bloque['resumen']) ?></span>
                            </span>
                            <span class="asx-bloque__acciones">
                                <?php if ($bloque['oculto_movil']): ?>
                                    <span class="asx-etiqueta asx-etiqueta--gris" title="Oculto en móvil">Móvil ✗</span>
                                <?php endif; ?>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-link text-muted p-1" type="button" data-bs-toggle="dropdown"
                                            aria-expanded="false" aria-label="Opciones del bloque <?= e($bloque['nombre']) ?>">⋯</button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><button class="dropdown-item" type="button">Subir</button></li>
                                        <li><button class="dropdown-item" type="button">Bajar</button></li>
                                        <li><button class="dropdown-item" type="button">Duplicar</button></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><button class="dropdown-item" type="button">Ocultar en móvil</button></li>
                                        <li><button class="dropdown-item" type="button">Ocultar en escritorio</button></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button class="dropdown-item text-danger" type="button"
                                                    data-confirmar="Se elimina el bloque «<?= e($bloque['nombre']) ?>». Puedes deshacerlo con Ctrl+Z. ¿Continuar?">
                                                Eliminar
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="tab-pane fade" id="panelAgregar" role="tabpanel">
                <div class="asx-bloque-lista">
                    <?php foreach ($catalogo as $tipo): ?>
                        <button class="asx-bloque text-start w-100" type="button">
                            <span class="flex-grow-1">
                                <span class="asx-bloque__nombre d-block"><?= e($tipo['nombre']) ?></span>
                                <span class="asx-bloque__resumen d-block"><?= e($tipo['descripcion']) ?></span>
                            </span>
                            <span class="text-muted" aria-hidden="true">+</span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <?php /* --- Centro: lienzo con vista previa real ---------------------- */ ?>
    <div class="asx-editor__lienzo">
        <div class="d-flex justify-content-between align-items-center w-100 mb-3 flex-wrap gap-2" style="max-width:960px">
            <div class="btn-group btn-group-sm" role="group" aria-label="Ver la página como">
                <button class="btn btn-outline-secondary" type="button" data-dispositivo-btn="movil" aria-pressed="false">Móvil</button>
                <button class="btn btn-outline-secondary" type="button" data-dispositivo-btn="tableta" aria-pressed="false">Tableta</button>
                <button class="btn btn-outline-secondary active" type="button" data-dispositivo-btn="escritorio" aria-pressed="true">Escritorio</button>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-outline-secondary" type="button" aria-label="Deshacer">↶ Deshacer</button>
                <button class="btn btn-sm btn-outline-secondary" type="button" aria-label="Rehacer">↷ Rehacer</button>
                <a class="btn btn-sm btn-outline-secondary" href="/landings/versiones">Versiones</a>
                <a class="btn btn-sm btn-outline-secondary" href="/landings/seo">Buscadores</a>
                <a class="btn btn-sm btn-primary" href="/landings/publicar">Publicar</a>
            </div>
        </div>

        <div class="asx-editor__marco" data-marco data-dispositivo="escritorio">
            <?php /* Vista previa REAL del artefacto que se va a compilar. */ ?>
            <div class="asx-editor__vista-bloque" style="background:linear-gradient(180deg,#e8eefb,#fff);padding:48px 32px">
                <h1 style="font-size:2rem;font-weight:800;max-width:16ch;margin:0 0 12px">Tu obra terminada a tiempo y a precio cerrado</h1>
                <p style="color:#5b6473;max-width:52ch;margin:0 0 20px">Constructora residencial en Querétaro. Contrato con precio cerrado y reporte fotográfico del avance cada semana.</p>
                <span class="btn btn-primary">Pedir presupuesto</span>
                <span class="btn btn-outline-primary ms-2">Ver trabajos</span>
            </div>

            <div class="asx-editor__vista-bloque text-center" style="background:#f6f7f9">
                <p class="text-muted small text-uppercase mb-3" style="letter-spacing:.1em">Trabajamos con</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <?php foreach (['CEMEX', 'Comex', 'Interceramic', 'Helvex', 'Rotoplas', 'Truper'] as $marca): ?>
                        <span class="border rounded-pill px-3 py-1 text-muted small bg-white"><?= e($marca) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="asx-editor__vista-bloque">
                <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:10px">Doce años construyendo en Querétaro</h2>
                <p style="color:#5b6473;max-width:64ch;margin:0">Obra nueva, ampliaciones y remodelación integral. Firmamos precio cerrado antes de empezar y te mandamos fotos del avance cada viernes, sin que las tengas que pedir.</p>
            </div>

            <div class="asx-editor__vista-bloque" style="background:#f6f7f9">
                <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:18px">Nuestro trabajo</h2>
                <div class="row g-2">
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                        <div class="col-4">
                            <div style="aspect-ratio:4/3;background:#e8eefb;border-radius:10px;display:grid;place-items:center;color:#8a93a6;font-size:.78rem">
                                Foto <?= $i ?>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="asx-editor__vista-bloque">
                <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:18px">Paquetes</h2>
                <div class="row g-3">
                    <?php foreach ([['Remodelación', '$6,800 / m²', false], ['Obra nueva', '$9,400 / m²', true], ['Llave en mano', '$12,900 / m²', false]] as $plan): ?>
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3 h-100 <?= $plan[2] ? 'border-primary border-2' : '' ?>">
                                <strong class="d-block"><?= e($plan[0]) ?></strong>
                                <p class="fw-bold text-primary fs-5 mb-2"><?= e($plan[1]) ?></p>
                                <span class="btn btn-sm <?= $plan[2] ? 'btn-primary' : 'btn-outline-primary' ?> w-100">Lo quiero</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="asx-editor__vista-bloque" style="background:#f6f7f9">
                <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:18px">Pide tu presupuesto</h2>
                <div class="bg-white border rounded-3 p-4" style="max-width:520px">
                    <div class="row g-2">
                        <div class="col-md-6"><label class="form-label small">Nombre</label><input class="form-control form-control-sm" disabled></div>
                        <div class="col-md-6"><label class="form-label small">WhatsApp</label><input class="form-control form-control-sm" disabled></div>
                        <div class="col-12"><label class="form-label small">Tipo de proyecto</label><select class="form-select form-select-sm" disabled><option>Elige una opción</option></select></div>
                        <div class="col-12"><span class="btn btn-primary btn-sm w-100 mt-2">Pedir presupuesto</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php /* --- Panel derecho: propiedades del bloque seleccionado -------- */ ?>
    <div class="asx-editor__panel asx-editor__panel--derecha">
        <div class="asx-editor__cabeza">
            <strong style="font-size:.9rem">Bloque: <span data-bloque-activo>Portada</span></strong>
        </div>

        <div class="p-3">
            <?php /* Máximo 6 controles visibles; lo demás en «Más opciones» (RF-054). */ ?>
            <div class="mb-3">
                <label class="form-label" for="ctrlTitular">Titular</label>
                <textarea class="form-control" id="ctrlTitular" rows="2">Tu obra terminada a tiempo y a precio cerrado</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label" for="ctrlApoyo">Texto de apoyo</label>
                <textarea class="form-control" id="ctrlApoyo" rows="3">Constructora residencial en Querétaro. Contrato con precio cerrado y reporte fotográfico del avance cada semana.</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label" for="ctrlBoton">Texto del botón</label>
                <input class="form-control" type="text" id="ctrlBoton" value="Pedir presupuesto">
            </div>

            <div class="mb-3">
                <label class="form-label" for="ctrlDestino">A dónde lleva el botón</label>
                <select class="form-select" id="ctrlDestino">
                    <option>Al formulario de esta página</option>
                    <option>A WhatsApp</option>
                    <option>A otra sección</option>
                    <option>A un enlace externo</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="ctrlFondo">Fondo</label>
                <select class="form-select" id="ctrlFondo">
                    <option>Degradado con tu color de marca</option>
                    <option>Color plano</option>
                    <option>Imagen</option>
                    <option>Blanco</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="ctrlNota">Nota bajo el botón</label>
                <input class="form-control" type="text" id="ctrlNota" value="Presupuesto sin costo y sin compromiso">
            </div>

            <details class="mb-3">
                <summary class="fw-bold" style="cursor:pointer;font-size:.9rem">Más opciones</summary>
                <div class="pt-3">
                    <div class="mb-3">
                        <label class="form-label" for="ctrlSegundo">Botón secundario</label>
                        <input class="form-control" type="text" id="ctrlSegundo" value="Ver trabajos">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="ctrlAlto">Altura del bloque</label>
                        <select class="form-select" id="ctrlAlto">
                            <option>Automática</option><option>Compacta</option><option>Pantalla completa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="ctrlAlineacion">Alineación</label>
                        <select class="form-select" id="ctrlAlineacion">
                            <option>Izquierda</option><option>Centro</option>
                        </select>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="ctrlMovil">
                        <label class="form-check-label" for="ctrlMovil">Ocultar en móvil</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="ctrlEscritorio">
                        <label class="form-check-label" for="ctrlEscritorio">Ocultar en escritorio</label>
                    </div>
                </div>
            </details>

            <div class="border-top pt-3">
                <p class="text-muted small mb-2">La IA lo reescribe por ti. Sin escribir instrucciones.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <?php foreach (['Más corto', 'Más directo', 'Más formal', 'Para WhatsApp'] as $intencion): ?>
                        <button class="btn btn-sm btn-outline-primary" type="button"><?= e($intencion) ?></button>
                    <?php endforeach; ?>
                </div>
                <p class="text-muted small mt-2 mb-0">1 crédito por reescritura · te quedan 138 este mes</p>
            </div>
        </div>
    </div>
</div>

<?php /* Región viva para anunciar los cambios de orden a lectores de pantalla. */ ?>
<div class="visually-hidden" role="status" aria-live="polite" data-anuncio></div>
