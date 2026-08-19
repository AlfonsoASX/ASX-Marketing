<?php
/**
 * Panel de buscadores: título, descripción, dirección e imagen social, con
 * contadores y revisión automática (RF-060).
 *
 * Cero vocabulario técnico: aquí no dice «meta description» ni «slug».
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Cómo te ve Google',
    'apoyo'        => 'El título y la descripción que aparecen en los resultados de búsqueda, y la imagen que se ve cuando comparten tu liga.',
    'miga'         => [['texto' => 'Mis páginas', 'ruta' => '/landings'], ['texto' => 'Buscadores', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-outline-secondary" href="/landings/editor">Volver al editor</a>'
                    . '<button class="btn btn-primary" type="submit" form="formaSeo">Guardar</button>',
]); ?>

<form id="formaSeo" method="post" action="/landings/seo" novalidate>
    <div class="asx-rejilla-app">
        <div>
            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Resultado en Google</h2>
                <p class="asx-panel__apoyo">Esto es lo que decide si alguien hace clic o pasa de largo.</p>

                <div class="mb-3">
                    <label class="form-label" for="tituloSeo">Título</label>
                    <input class="form-control" type="text" id="tituloSeo" name="titulo_seo"
                           data-contador="titulo" data-minimo="40" data-maximo="60"
                           value="Constructora en Querétaro con precio cerrado">
                    <p class="mt-1 mb-0" data-contador-salida="titulo"></p>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="descripcionSeo">Descripción</label>
                    <textarea class="form-control" id="descripcionSeo" name="descripcion_seo" rows="3"
                              data-contador="descripcion" data-minimo="120" data-maximo="158">Obra nueva y remodelación residencial en Querétaro. Contrato a precio cerrado y reporte fotográfico del avance cada semana. Pide tu presupuesto sin costo.</textarea>
                    <p class="mt-1 mb-0" data-contador-salida="descripcion"></p>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="slugPagina">Dirección de la página</label>
                    <div class="input-group">
                        <span class="input-group-text">asx.mx/</span>
                        <input class="form-control" type="text" id="slugPagina" name="slug"
                               value="constructora-cimiento-obra" pattern="[a-z0-9]+(-[a-z0-9]+)*">
                        <button class="btn btn-outline-secondary" type="button">Comprobar</button>
                    </div>
                    <p class="form-text">
                        Si la cambias después de publicar, la anterior seguirá llevando aquí de forma
                        permanente: no pierdes lo que Google ya tenía indexado.
                    </p>
                </div>

                <button class="btn btn-sm btn-outline-primary" type="button">
                    Que la IA escriba el título y la descripción (1 crédito)
                </button>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Cómo se ve al compartir</h2>
                <p class="asx-panel__apoyo">La imagen que aparece cuando mandan tu liga por WhatsApp.</p>

                <div class="asx-og">
                    <div class="asx-og__imagen" aria-hidden="true">1200 × 630 px</div>
                    <div class="asx-og__texto">
                        <strong>Constructora en Querétaro con precio cerrado</strong>
                        <p>Obra nueva y remodelación residencial con reporte fotográfico semanal.</p>
                        <span>asx.mx</span>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <button class="btn btn-sm btn-outline-secondary" type="button">Subir imagen</button>
                    <button class="btn btn-sm btn-outline-secondary" type="button">Generarla con tu marca</button>
                </div>
                <p class="form-text mb-0">Si no subes ninguna, generamos una con tu logo y tu color.</p>
            </div>
        </div>

        <aside>
            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Vista previa</h2>
                <div class="asx-serp">
                    <p class="asx-serp__url">asx.mx › constructora-cimiento-obra</p>
                    <p class="asx-serp__titulo">Constructora en Querétaro con precio cerrado</p>
                    <p class="asx-serp__texto">
                        Obra nueva y remodelación residencial en Querétaro. Contrato a precio cerrado y
                        reporte fotográfico del avance cada semana. Pide tu presupuesto sin costo.
                    </p>
                </div>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Revisión automática</h2>
                <?php
                $revision = [
                    ['ok', 'El título tiene buena longitud'],
                    ['ok', 'La descripción tiene buena longitud'],
                    ['ok', 'La dirección es corta y se entiende'],
                    ['ok', 'Todas tus imágenes tienen descripción'],
                    ['ok', 'La página pesa 46 KB (el presupuesto es 60 KB)'],
                    ['aviso', 'Falta imagen para compartir: vamos a generar una'],
                    ['aviso', 'El titular repite la palabra «Querétaro» tres veces'],
                ];
                ?>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($revision as $punto): ?>
                        <li class="d-flex gap-2 align-items-start py-2 border-bottom">
                            <span class="<?= $punto[0] === 'ok' ? 'text-success' : 'text-warning' ?>" aria-hidden="true">
                                <?= $punto[0] === 'ok' ? '✓' : '!' ?>
                            </span>
                            <span style="font-size:.87rem"><?= e($punto[1]) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Datos para buscadores</h2>
                <p class="asx-panel__apoyo mb-0">
                    Generamos solos los datos estructurados de tu negocio, tu ubicación, tus horarios y tus
                    preguntas frecuentes. No tienes que hacer nada: es lo que permite que Google muestre
                    tu horario y tus preguntas directo en el resultado.
                </p>
            </div>
        </aside>
    </div>
</form>

<style>
.asx-serp { font-family: Arial, sans-serif; }
.asx-serp__url { color: #202124; font-size: .8rem; margin: 0 0 3px; }
.asx-serp__titulo { color: #1a0dab; font-size: 1.1rem; margin: 0 0 3px; line-height: 1.3; }
.asx-serp__texto { color: #4d5156; font-size: .82rem; line-height: 1.5; margin: 0; }
.asx-og { border: 1px solid var(--asx-linea); border-radius: 10px; overflow: hidden; }
.asx-og__imagen { aspect-ratio: 1200/630; background: var(--asx-marca-suave); display: grid; place-items: center; color: var(--asx-suave); font-size: .82rem; }
.asx-og__texto { padding: 12px; font-size: .85rem; }
.asx-og__texto p { color: var(--asx-suave); margin: 4px 0; }
.asx-og__texto span { color: #8a93a6; font-size: .76rem; text-transform: uppercase; }
</style>
