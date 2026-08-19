<?php
/**
 * Cola de moderación (RF-232). La PRIMERA publicación de cada organización
 * requiere aprobación humana, con objetivo de 24 horas hábiles; mientras tanto
 * la página funciona pero es `noindex` (D-03, RF-176).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;

$cola = Datos::colaModeracion();

$criterios = [
    'Contenido ilegal o que infringe derechos de terceros',
    'Engañoso sobre precio, alcance o naturaleza del servicio',
    'Contenido adulto',
    'Promesas de resultados de salud o curación',
    'Sin medio de contacto verificable',
    'Página duplicada para ocupar más lugares en los listados',
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Cola de moderación',
    'apoyo'        => 'La primera página de cada organización se revisa a mano. Es lo que mantiene limpio el directorio y protege el posicionamiento de todos.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '/admin'], ['texto' => 'Moderación', 'ruta' => '']],
]); ?>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="asx-panel__titulo"><?= count($cola) ?> páginas pendientes</h2>
            <p class="asx-panel__apoyo mb-0">Objetivo de respuesta: 24 horas hábiles desde el envío.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary" type="button">Primeras publicaciones</button>
            <button class="btn btn-sm btn-outline-secondary" type="button">Revisión por muestreo</button>
            <button class="btn btn-sm btn-outline-secondary" type="button">Reportadas</button>
        </div>
    </div>
</div>

<?php foreach ($cola as $item): ?>
    <div class="asx-panel">
        <div class="asx-rejilla-app">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                    <h3 class="asx-panel__titulo mb-0"><?= e($item['landing']) ?></h3>
                    <?php if ($item['primera']): ?>
                        <span class="asx-etiqueta">Primera publicación</span>
                    <?php else: ?>
                        <span class="asx-etiqueta asx-etiqueta--gris">Muestreo</span>
                    <?php endif; ?>
                    <span class="asx-etiqueta asx-etiqueta--<?= $item['sla'] <= 4 ? 'roja' : 'ambar' ?>">
                        <?= (int) $item['sla'] ?> h para responder
                    </span>
                </div>

                <p class="text-muted small">
                    <?= e($item['org']) ?> · plan <?= e($item['plan']) ?> ·
                    enviada <?= e(haceQue($item['enviada'])) ?> ·
                    <code>asx.mx/<?= e($item['slug']) ?></code>
                </p>

                <div class="asx-moderacion-previa">
                    <div class="asx-moderacion-previa__barra" aria-hidden="true">
                        asx.mx/<?= e($item['slug']) ?>
                    </div>
                    <div class="asx-moderacion-previa__cuerpo" aria-hidden="true">
                        Vista previa de la página completa, tal como la vería un visitante
                    </div>
                </div>
            </div>

            <aside>
                <div class="asx-panel">
                    <h3 class="asx-panel__titulo" style="font-size:.95rem">Revisión automática</h3>
                    <ul class="list-unstyled mb-0 small">
                        <li class="d-flex gap-2 py-2 border-bottom"><span class="text-success">✓</span><span>Tiene teléfono y WhatsApp verificables</span></li>
                        <li class="d-flex gap-2 py-2 border-bottom"><span class="text-success">✓</span><span>Sin contenido duplicado de otras páginas</span></li>
                        <li class="d-flex gap-2 py-2 border-bottom"><span class="text-success">✓</span><span>Sin promesas de salud detectadas</span></li>
                        <li class="d-flex gap-2 py-2 border-bottom"><span class="text-success">✓</span><span>Imágenes con descripción</span></li>
                        <?php if ($item['slug'] === 'creditos-sin-buro'): ?>
                            <li class="d-flex gap-2 py-2"><span class="text-danger">✗</span><span><strong>Posible oferta financiera engañosa</strong>: revisar a detalle</span></li>
                        <?php else: ?>
                            <li class="d-flex gap-2 py-2"><span class="text-success">✓</span><span>Sin señales de riesgo</span></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="asx-panel">
                    <div class="d-grid gap-2">
                        <button class="btn btn-success" type="button"
                                data-confirmar="Se aprueba «<?= e($item['landing']) ?>». La página pasa a ser indexable y entra al sitemap. ¿Continuar?">
                            Aprobar
                        </button>
                        <button class="btn btn-outline-danger" type="button">Rechazar con motivo</button>
                        <button class="btn btn-outline-secondary" type="button">Pedir cambios</button>
                    </div>

                    <label class="form-label mt-3" for="motivo<?= e($item['id']) ?>">Motivo del rechazo</label>
                    <select class="form-select form-select-sm" id="motivo<?= e($item['id']) ?>">
                        <option value="">Elige un motivo</option>
                        <?php foreach ($criterios as $criterio): ?>
                            <option><?= e($criterio) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="form-text mb-0">El motivo se le explica al cliente por correo.</p>
                </div>
            </aside>
        </div>
    </div>
<?php endforeach; ?>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Criterios de rechazo</h2>
    <p class="asx-panel__apoyo">Escritos y públicos: un rechazo siempre cita uno de estos.</p>
    <ul class="list-unstyled mb-0 small">
        <?php foreach ($criterios as $criterio): ?>
            <li class="d-flex gap-2 py-2 border-bottom">
                <span class="text-danger" aria-hidden="true">✗</span><span><?= e($criterio) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<style>
.asx-moderacion-previa { border: 1px solid var(--asx-linea); border-radius: 10px; overflow: hidden; }
.asx-moderacion-previa__barra {
    background: var(--asx-fondo); border-bottom: 1px solid var(--asx-linea);
    padding: 8px 12px; font-size: .78rem; color: var(--asx-suave);
}
.asx-moderacion-previa__cuerpo {
    min-height: 260px; background: var(--asx-marca-suave);
    display: grid; place-items: center; color: var(--asx-suave);
    font-size: .86rem; text-align: center; padding: 20px;
}
</style>
