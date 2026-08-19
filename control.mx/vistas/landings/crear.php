<?php
/**
 * Creación asistida: giro + objetivo + descripción → página completa con los
 * textos ya escritos, en menos de 45 segundos (RF-051, RF-190).
 *
 * Si la IA falla, la plantilla se crea igual con textos de ejemplo y NO se
 * cobra el crédito (RF-051, RF-201).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;

$consumo = Datos::consumo()['creditos'];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Crea tu página',
    'apoyo'        => 'Cuéntanos de tu negocio en tus palabras. Nosotros armamos la página completa, con los textos escritos y el formulario conectado.',
    'miga'         => [['texto' => 'Mis páginas', 'ruta' => '/landings'], ['texto' => 'Crear', 'ruta' => '']],
]); ?>

<div class="asx-rejilla-app">
    <form method="post" action="/landings/crear" novalidate>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">¿De qué es esta página?</h2>
            <p class="asx-panel__apoyo">Una página, un objetivo. Si vendes varias cosas, haz una página por cada una.</p>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="giro">Giro</label>
                    <select class="form-select" id="giro" name="giro">
                        <?php foreach (Datos::categorias() as $categoria): ?>
                            <option value="<?= e($categoria['slug']) ?>"><?= e($categoria['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="objetivo">¿Qué quieres que hagan?</label>
                    <select class="form-select" id="objetivo" name="objetivo">
                        <option value="citas">Que agenden una cita</option>
                        <option value="cotizaciones">Que pidan cotización</option>
                        <option value="whatsapp">Que me escriban por WhatsApp</option>
                        <option value="inscripciones">Que se inscriban</option>
                        <option value="reservas">Que reserven lugar</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="descripcion">Cuéntanos de tu negocio</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="5"
                              placeholder="Ejemplo: constructora en Querétaro, hacemos obra nueva y remodelación residencial, contrato a precio cerrado y reporte fotográfico semanal. Queremos que nos pidan presupuesto."></textarea>
                    <p class="form-text">
                        Escribe como se lo explicarías a un cliente. Entre más concreto seas —lo que haces,
                        para quién y qué te distingue— mejor queda el resultado.
                    </p>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="tono">Tono</label>
                    <select class="form-select" id="tono" name="tono">
                        <option>Cercano y directo</option>
                        <option>Formal y profesional</option>
                        <option>Entusiasta</option>
                        <option>Técnico y preciso</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="ciudadPagina">Ciudad principal</label>
                    <select class="form-select" id="ciudadPagina" name="ciudad">
                        <?php foreach (Datos::ciudades() as $ciudad): ?>
                            <option value="<?= e($ciudad['slug']) ?>"><?= e($ciudad['nombre']) ?>, <?= e($ciudad['estado']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué vas a recibir</h2>
            <p class="asx-panel__apoyo">Todo listo para editar bloque por bloque. Nada se publica sin que tú lo apruebes.</p>

            <div class="row g-2">
                <?php
                $entregables = [
                    'Portada con titular y botón',
                    'Sección de servicios o paquetes',
                    'Preguntas frecuentes de tu giro',
                    'Testimonios (para que los llenes)',
                    'Formulario conectado a tu embudo',
                    'Botón flotante de WhatsApp',
                    'Título y descripción para Google',
                    'Datos estructurados para buscadores',
                ];
                ?>
                <?php foreach ($entregables as $item): ?>
                    <div class="col-md-6">
                        <div class="d-flex gap-2 align-items-start py-1">
                            <span class="text-success" aria-hidden="true">✓</span>
                            <span style="font-size:.9rem"><?= e($item) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end flex-wrap">
            <a class="btn btn-outline-secondary" href="/landings/plantillas">Prefiero elegir plantilla</a>
            <button class="btn btn-primary btn-lg" type="submit">Crear mi página (5 créditos)</button>
        </div>
    </form>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Tus créditos</h2>
            <p class="asx-panel__apoyo">Se reinician el 14 de cada mes.</p>

            <div class="progress mb-2" style="height:10px">
                <div class="progress-bar bg-warning" role="progressbar"
                     style="width:<?= (int) round($consumo['usado'] / $consumo['limite'] * 100) ?>%"
                     aria-valuenow="<?= (int) $consumo['usado'] ?>" aria-valuemin="0"
                     aria-valuemax="<?= (int) $consumo['limite'] ?>" aria-label="Créditos usados"></div>
            </div>
            <p class="small mb-3">
                <strong><?= (int) ($consumo['limite'] - $consumo['usado']) ?> disponibles</strong>
                de <?= (int) $consumo['limite'] ?>
            </p>

            <ul class="list-unstyled small text-muted mb-0">
                <li class="d-flex justify-content-between py-1 border-bottom"><span>Página completa</span><strong>5</strong></li>
                <li class="d-flex justify-content-between py-1 border-bottom"><span>Reescribir un bloque</span><strong>1</strong></li>
                <li class="d-flex justify-content-between py-1 border-bottom"><span>Textos para Google</span><strong>1</strong></li>
                <li class="d-flex justify-content-between py-1"><span>Análisis semanal</span><strong>2</strong></li>
            </ul>
        </div>

        <div class="asx-panel">
            <div class="alert alert-primary mb-0 py-2 px-3" role="note">
                <strong>Si algo falla, no pagas.</strong>
                Cuando el generador no responde, creamos la página con la plantilla de tu giro y textos de
                ejemplo, y no te cobramos el crédito.
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Todo se puede corregir</h2>
            <p class="asx-panel__apoyo mb-0">
                Los textos llegan escritos, no como sugerencias que tú tengas que aceptar una por una.
                Cambia lo que quieras antes de publicar: nada sale a internet sin tu confirmación.
            </p>
        </div>
    </aside>
</div>
