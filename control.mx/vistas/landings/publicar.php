<?php
/**
 * Publicación: validación previa con bloqueantes y recomendaciones (RF-061).
 *
 * La publicación es atómica con reversión (13.2 §4): se compila a ruta
 * versionada, se prueba, y el puntero activo se cambia al final. Si algo falla,
 * la versión anterior sigue publicada.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$bloqueantes = [
    ['texto' => 'La dirección «constructora-cimiento-obra» está libre',           'ok' => true],
    ['texto' => 'El formulario está conectado a tu embudo «Ventas», etapa Nuevo', 'ok' => true],
    ['texto' => 'Las 6 imágenes tienen descripción para lectores de pantalla',    'ok' => true],
    ['texto' => 'Título y descripción para buscadores completos',                  'ok' => true],
    ['texto' => 'La página pesa 46 KB, dentro del presupuesto de 60 KB',           'ok' => true],
    ['texto' => 'Ningún enlace roto',                                              'ok' => true],
    ['texto' => 'Tu WhatsApp está verificado',                                     'ok' => true],
];

$recomendaciones = [
    'Sube una imagen para compartir, o generamos una con tu marca',
    'Tu bloque de testimonios tiene textos de ejemplo: cámbialos por reseñas reales',
    'El titular repite «Querétaro» tres veces; con una vez basta',
    'Agrega un precio de referencia: las páginas con precio convierten 40% más',
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Publicar tu página',
    'apoyo'        => 'Revisamos todo antes de que salga a internet. Lo que bloquea hay que corregirlo; lo que recomendamos puedes dejarlo para después.',
    'miga'         => [['texto' => 'Mis páginas', 'ruta' => '/landings'], ['texto' => 'Publicar', 'ruta' => '']],
]); ?>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="asx-etiqueta asx-etiqueta--verde">Todo listo</span>
                <h2 class="asx-panel__titulo mb-0">Revisión obligatoria</h2>
            </div>
            <p class="asx-panel__apoyo">Sin estos puntos la página no puede publicarse.</p>

            <ul class="list-unstyled mb-0">
                <?php foreach ($bloqueantes as $punto): ?>
                    <li class="d-flex gap-2 align-items-start py-2 border-bottom">
                        <span class="text-success" aria-hidden="true">✓</span>
                        <span style="font-size:.9rem"><?= e($punto['texto']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Recomendaciones</h2>
            <p class="asx-panel__apoyo">No bloquean, pero cada una mejora tus resultados.</p>

            <ul class="list-unstyled mb-0">
                <?php foreach ($recomendaciones as $r): ?>
                    <li class="d-flex gap-2 align-items-start py-2 border-bottom">
                        <span class="text-warning" aria-hidden="true">!</span>
                        <span style="font-size:.9rem"><?= e($r) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Dónde va a aparecer</h2>
            <ul class="list-unstyled mb-0 small">
                <li class="py-2 border-bottom">
                    <code class="d-block">asx.mx/constructora-cimiento-obra</code>
                    <span class="text-muted">Tu página</span>
                </li>
                <li class="py-2 border-bottom">
                    <code class="d-block">asx.mx/construccion-y-remodelacion/queretaro-queretaro</code>
                    <span class="text-muted">Tu categoría en tu ciudad</span>
                </li>
                <li class="py-2">
                    <code class="d-block">asx.mx/@agencia-enfoque</code>
                    <span class="text-muted">Tu perfil, en la lista de páginas publicadas</span>
                </li>
            </ul>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Publicar</h2>
            <p class="asx-panel__apoyo">Tarda menos de 30 segundos.</p>

            <button class="btn btn-primary w-100 btn-lg mb-2" type="button"
                    data-confirmar="Se publica «Obra nueva y remodelación» en asx.mx/constructora-cimiento-obra, visible para cualquiera. ¿Continuar?">
                Publicar ahora
            </button>
            <button class="btn btn-outline-secondary w-100" type="button">Programar publicación</button>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué pasa al publicar</h2>
            <ol class="small text-muted ps-3 mb-0">
                <li class="mb-2">Congelamos esta versión, para que puedas volver a ella cuando quieras.</li>
                <li class="mb-2">Compilamos la página a un archivo estático con tus colores y tu logo.</li>
                <li class="mb-2">La probamos antes de activarla.</li>
                <li class="mb-2">Cambiamos el puntero a la versión nueva. Si algo falla en cualquier paso, la anterior sigue publicada y nadie se entera.</li>
                <li>Avisamos a Google del cambio.</li>
            </ol>
        </div>

        <div class="asx-panel">
            <div class="alert alert-primary mb-0 py-2 px-3" role="note">
                <strong>Ya publicaste antes.</strong>
                Tu primera página pasó revisión el 14 de febrero, así que a partir de entonces publicas
                directo. Seguimos revisando por muestreo para mantener limpio el directorio.
            </div>
        </div>
    </aside>
</div>
