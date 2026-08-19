<?php
/**
 * Compilador de bloques → HTML de la landing.
 *
 * El documento estructurado se recorre bloque por bloque y cada tipo tiene una
 * salida HTML FIJA (RF-055): el usuario nunca escribe marcado, no hay
 * posicionamiento libre y todo texto sale escapado. Esto es lo que permite
 * garantizar el presupuesto de peso y que ninguna landing pueda inyectar
 * script en el dominio.
 *
 * @var array<string,mixed> $landing
 */

declare(strict_types=1);

use function Asx\e;

$negocio = $landing['negocio_datos'] ?? null;

foreach ($landing['bloques'] as $indice => $bloque):
    $d  = $bloque['datos'];
    $id = 'b' . ($indice + 1);
    // El identificador de bloque es lo que ancla el mapa de calor entre
    // versiones: sobrevive a que el editor reordene (RF-135).
    $alterno = $indice % 2 === 1;
    ?>

    <?php if ($bloque['tipo'] === 'portada'): ?>
        <section class="l-portada" data-asx-bloque="<?= e($id) ?>">
            <div class="l-contenedor">
                <h1 class="l-portada__gancho"><?= e($d['gancho']) ?></h1>
                <p class="l-portada__apoyo"><?= e($d['apoyo']) ?></p>
                <div class="l-portada__acciones">
                    <a class="l-boton" href="#formulario"><?= e($d['boton']) ?></a>
                    <?php if (!empty($d['boton_secundario'])): ?>
                        <a class="l-boton l-boton--linea" href="#<?= e('b' . ($indice + 2)) ?>"><?= e($d['boton_secundario']) ?></a>
                    <?php endif; ?>
                </div>
                <?php if (!empty($d['nota'])): ?>
                    <p class="l-portada__nota"><?= e($d['nota']) ?></p>
                <?php endif; ?>
            </div>
        </section>

    <?php elseif ($bloque['tipo'] === 'texto'): ?>
        <section class="l-bloque<?= $alterno ? ' l-bloque--alterno' : '' ?>" id="<?= e($id) ?>" data-asx-bloque="<?= e($id) ?>">
            <div class="l-contenedor">
                <h2><?= e($d['titulo']) ?></h2>
                <p class="l-texto__cuerpo"><?= e($d['cuerpo']) ?></p>
            </div>
        </section>

    <?php elseif ($bloque['tipo'] === 'logotipos'): ?>
        <section class="l-bloque l-bloque--alterno" id="<?= e($id) ?>" data-asx-bloque="<?= e($id) ?>" style="padding-block:30px">
            <div class="l-contenedor">
                <p class="l-logos__titulo"><?= e($d['titulo']) ?></p>
                <ul class="l-logos">
                    <?php foreach ($d['marcas'] as $marca): ?>
                        <li class="l-logos__marca"><?= e($marca) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

    <?php elseif ($bloque['tipo'] === 'galeria'): ?>
        <section class="l-bloque<?= $alterno ? ' l-bloque--alterno' : '' ?>" id="<?= e($id) ?>" data-asx-bloque="<?= e($id) ?>">
            <div class="l-contenedor">
                <h2><?= e($d['titulo']) ?></h2>
                <div class="l-galeria">
                    <?php foreach ($d['imagenes'] as $imagen): ?>
                        <?php /* Toda imagen exige texto alternativo antes de publicar (RF-061). */ ?>
                        <figure>
                            <div class="l-galeria__hueco" role="img" aria-label="<?= e($imagen['alt']) ?>">
                                <?= e($imagen['alt']) ?>
                            </div>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php elseif ($bloque['tipo'] === 'precios'): ?>
        <section class="l-bloque<?= $alterno ? ' l-bloque--alterno' : '' ?>" id="<?= e($id) ?>" data-asx-bloque="<?= e($id) ?>">
            <div class="l-contenedor">
                <h2><?= e($d['titulo']) ?></h2>
                <div class="l-planes">
                    <?php foreach ($d['planes'] as $plan): ?>
                        <article class="l-plan<?= $plan['destacado'] ? ' l-plan--destacado' : '' ?>">
                            <h3 class="l-plan__nombre"><?= e($plan['nombre']) ?></h3>
                            <p class="l-plan__precio"><?= e($plan['precio']) ?></p>
                            <p class="l-plan__detalle"><?= e($plan['detalle']) ?></p>
                            <ul class="l-plan__lista">
                                <?php foreach ($plan['incluye'] as $item): ?>
                                    <li><?= e($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a class="l-boton<?= $plan['destacado'] ? '' : ' l-boton--linea' ?> l-boton--bloque" href="#formulario">
                                Lo quiero
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php if (!empty($d['nota'])): ?>
                    <p class="l-nota"><?= e($d['nota']) ?></p>
                <?php endif; ?>
            </div>
        </section>

    <?php elseif ($bloque['tipo'] === 'testimonios'): ?>
        <section class="l-bloque<?= $alterno ? ' l-bloque--alterno' : '' ?>" id="<?= e($id) ?>" data-asx-bloque="<?= e($id) ?>">
            <div class="l-contenedor">
                <h2><?= e($d['titulo']) ?></h2>
                <div class="l-testimonios">
                    <?php foreach ($d['items'] as $item): ?>
                        <figure class="l-testimonio">
                            <blockquote><?= e($item['texto']) ?></blockquote>
                            <figcaption>
                                <strong><?= e($item['autor']) ?></strong>
                                <?= e($item['detalle']) ?>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php elseif ($bloque['tipo'] === 'faq'): ?>
        <section class="l-bloque<?= $alterno ? ' l-bloque--alterno' : '' ?>" id="<?= e($id) ?>" data-asx-bloque="<?= e($id) ?>">
            <div class="l-contenedor">
                <h2><?= e($d['titulo']) ?></h2>
                <div class="l-faq">
                    <?php foreach ($d['preguntas'] as $i => $pregunta): ?>
                        <details class="l-pregunta"<?= $i === 0 ? ' open' : '' ?>>
                            <summary><?= e($pregunta['pregunta']) ?></summary>
                            <div class="l-pregunta__cuerpo"><?= e($pregunta['respuesta']) ?></div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php elseif ($bloque['tipo'] === 'formulario'): ?>
        <section class="l-bloque l-bloque--alterno" id="formulario" data-asx-bloque="<?= e($id) ?>">
            <div class="l-contenedor">
                <div class="l-formulario-caja" data-caja-formulario>
                    <div class="l-formulario-caja__intro">
                        <h2><?= e($d['titulo']) ?></h2>
                        <p style="color:var(--l-suave);margin-top:8px"><?= e($d['apoyo']) ?></p>
                    </div>

                    <form class="l-formulario" action="/f" method="post" data-formulario-asx novalidate>
                        <input type="hidden" name="landing" value="<?= e($landing['slug']) ?>">
                        <input type="hidden" name="t0" value="">
                        <input type="hidden" name="idempotencia" value="">

                        <?php /* Honeypot: si un bot lo llena, el envío se descarta en silencio. */ ?>
                        <div class="l-trampa" aria-hidden="true">
                            <label for="sitio_web">No llenar</label>
                            <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
                        </div>

                        <?php foreach ($d['campos'] as $campo): ?>
                            <div class="l-campo<?= $campo['ancho'] === 'completo' ? ' l-campo--completo' : '' ?>">
                                <label for="c-<?= e($campo['nombre']) ?>">
                                    <?= e($campo['etiqueta']) ?><?= $campo['requerido'] ? ' <span class="l-req" aria-hidden="true">*</span>' : '' ?>
                                </label>

                                <?php if ($campo['tipo'] === 'area'): ?>
                                    <textarea class="l-entrada" id="c-<?= e($campo['nombre']) ?>" name="<?= e($campo['nombre']) ?>"
                                              <?= $campo['requerido'] ? 'required' : '' ?>
                                              aria-describedby="e-<?= e($campo['nombre']) ?>"></textarea>

                                <?php elseif ($campo['tipo'] === 'seleccion'): ?>
                                    <select class="l-entrada" id="c-<?= e($campo['nombre']) ?>" name="<?= e($campo['nombre']) ?>"
                                            <?= $campo['requerido'] ? 'required' : '' ?>
                                            aria-describedby="e-<?= e($campo['nombre']) ?>">
                                        <option value="">Elige una opción</option>
                                        <?php foreach ($campo['opciones'] as $opcion): ?>
                                            <option value="<?= e($opcion) ?>"><?= e($opcion) ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                <?php else: ?>
                                    <?php
                                    $tipoHtml = match ($campo['tipo']) {
                                        'correo'   => 'email',
                                        'telefono' => 'tel',
                                        'numero'   => 'number',
                                        'fecha'    => 'date',
                                        default    => 'text',
                                    };
                                    $autocompletar = match ($campo['tipo']) {
                                        'correo'   => 'email',
                                        'telefono' => 'tel',
                                        default    => $campo['nombre'] === 'nombre' ? 'name' : 'on',
                                    };
                                    ?>
                                    <input class="l-entrada" type="<?= e($tipoHtml) ?>"
                                           id="c-<?= e($campo['nombre']) ?>" name="<?= e($campo['nombre']) ?>"
                                           autocomplete="<?= e($autocompletar) ?>"
                                           <?= $campo['tipo'] === 'telefono' ? 'inputmode="tel"' : '' ?>
                                           <?= $campo['requerido'] ? 'required' : '' ?>
                                           aria-describedby="e-<?= e($campo['nombre']) ?>">
                                <?php endif; ?>

                                <p class="l-error" id="e-<?= e($campo['nombre']) ?>" data-error="<?= e($campo['nombre']) ?>" role="alert"></p>
                            </div>
                        <?php endforeach; ?>

                        <?php /* Consentimiento obligatorio con enlace al aviso (RF-077). */ ?>
                        <div class="l-consentimiento">
                            <input type="checkbox" id="c-consentimiento" name="consentimiento" value="1" required>
                            <label for="c-consentimiento">
                                Autorizo a <?= e($negocio['nombre'] ?? 'este negocio') ?> a contactarme por teléfono,
                                WhatsApp o correo para atender mi solicitud. Consulta el
                                <a href="/privacidad/<?= e($negocio['slug'] ?? '') ?>" target="_blank" rel="noopener">aviso de privacidad</a>.
                            </label>
                        </div>
                        <p class="l-error l-campo--completo" data-error="consentimiento" role="alert"></p>
                        <p class="l-error l-campo--completo" data-error="general" role="alert"></p>

                        <div class="l-campo--completo">
                            <button class="l-boton l-boton--bloque" type="submit"><?= e($d['boton']) ?></button>
                        </div>
                    </form>

                    <?php /* Estado de gracias en la MISMA URL, sin ruta nueva (D-10). */ ?>
                    <div class="l-gracias" data-gracias tabindex="-1" role="status">
                        <div class="l-gracias__icono" aria-hidden="true">✓</div>
                        <h2>¡Listo!</h2>
                        <p style="color:var(--l-suave);margin-top:8px" data-gracias-texto><?= e($d['gracias']) ?></p>
                    </div>
                </div>
            </div>
        </section>

    <?php elseif ($bloque['tipo'] === 'mapa'): ?>
        <section class="l-bloque<?= $alterno ? ' l-bloque--alterno' : '' ?>" id="<?= e($id) ?>" data-asx-bloque="<?= e($id) ?>">
            <div class="l-contenedor">
                <h2><?= e($d['titulo']) ?></h2>
                <p style="color:var(--l-suave);margin-top:8px"><?= e($d['direccion']) ?></p>
                <div class="l-mapa">
                    <p>Mapa de ubicación<br><small>Se carga al interactuar, para no retrasar la página.</small></p>
                </div>
                <?php if (!empty($d['nota'])): ?>
                    <p class="l-nota"><?= e($d['nota']) ?></p>
                <?php endif; ?>
            </div>
        </section>

    <?php elseif ($bloque['tipo'] === 'cuenta-regresiva'): ?>
        <section class="l-bloque l-centro<?= $alterno ? ' l-bloque--alterno' : '' ?>" id="<?= e($id) ?>" data-asx-bloque="<?= e($id) ?>">
            <div class="l-contenedor">
                <h2><?= e($d['titulo']) ?></h2>
                <div class="l-regresiva" data-regresiva="<?= e($d['limite']) ?>">
                    <div class="l-regresiva__caja"><div class="l-regresiva__valor" data-dias>00</div><div class="l-regresiva__etiqueta">Días</div></div>
                    <div class="l-regresiva__caja"><div class="l-regresiva__valor" data-horas>00</div><div class="l-regresiva__etiqueta">Horas</div></div>
                    <div class="l-regresiva__caja"><div class="l-regresiva__valor" data-minutos>00</div><div class="l-regresiva__etiqueta">Min</div></div>
                    <div class="l-regresiva__caja"><div class="l-regresiva__valor" data-segundos>00</div><div class="l-regresiva__etiqueta">Seg</div></div>
                </div>
            </div>
        </section>

    <?php endif; ?>

<?php endforeach; ?>
