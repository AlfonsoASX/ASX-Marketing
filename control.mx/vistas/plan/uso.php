<?php
/**
 * Consumo del plan. Los límites se verifican en SERVIDOR en cada operación que
 * consuma cuota, con aviso al 80% (RF-008, RF-300).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\numero;

$consumo = Datos::consumo();
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Consumo de tu plan',
    'apoyo'        => 'Cuánto llevas usado de cada límite. Te avisamos al llegar al 80% para que decidas con tiempo.',
    'miga'         => [['texto' => 'Plan', 'ruta' => '/plan'], ['texto' => 'Consumo', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-primary" href="/plan">Ver planes</a>',
]); ?>

<div class="asx-panel">
    <?php foreach ($consumo as $clave => $dato): ?>
        <?php $porcentaje = (int) round($dato['usado'] / max(1, $dato['limite']) * 100); ?>
        <div class="py-3 border-bottom">
            <div class="d-flex justify-content-between align-items-baseline flex-wrap gap-2 mb-2">
                <div>
                    <strong style="font-size:.95rem"><?= e($dato['etiqueta']) ?></strong>
                    <?php if ($porcentaje >= 100): ?>
                        <span class="asx-etiqueta asx-etiqueta--roja ms-2">Límite alcanzado</span>
                    <?php elseif ($porcentaje >= 80): ?>
                        <span class="asx-etiqueta asx-etiqueta--ambar ms-2">Cerca del límite</span>
                    <?php endif; ?>
                </div>
                <span>
                    <strong><?= e(numero($dato['usado'])) ?></strong>
                    <span class="text-muted">de <?= e(numero($dato['limite'])) ?></span>
                </span>
            </div>

            <div class="progress" style="height:10px">
                <div class="progress-bar <?= $porcentaje >= 100 ? 'bg-danger' : ($porcentaje >= 80 ? 'bg-warning' : 'bg-primary') ?>"
                     role="progressbar" style="width:<?= min(100, $porcentaje) ?>%"
                     aria-valuenow="<?= (int) $dato['usado'] ?>" aria-valuemin="0" aria-valuemax="<?= (int) $dato['limite'] ?>"
                     aria-label="<?= e($dato['etiqueta']) ?>"></div>
            </div>

            <?php if ($porcentaje >= 100): ?>
                <p class="text-muted small mt-2 mb-0">
                    Ya no puedes crear más, pero todo lo que tienes sigue funcionando con normalidad.
                </p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Qué se reinicia y cuándo</h2>
        <ul class="list-unstyled mb-0 small">
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Créditos de IA</span><span class="text-muted">Cada 14 del mes · no se acumulan</span>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Grabaciones de sesión</span><span class="text-muted">Cada 14 del mes</span>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Páginas, contactos y usuarios</span><span class="text-muted">No se reinician: son acumulados</span>
            </li>
            <li class="d-flex justify-content-between py-2">
                <span>Ligas rastreadas</span><span class="text-muted">Ilimitadas en tu plan</span>
            </li>
        </ul>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Cuánto guardamos tus datos</h2>
        <ul class="list-unstyled mb-0 small">
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Eventos de navegación en crudo</span><span class="text-muted">30 días</span>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Métricas agregadas</span><span class="text-muted">24 meses (tu plan)</span>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Grabaciones</span><span class="text-muted">30 días</span>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Bitácora</span><span class="text-muted">12 meses</span>
            </li>
            <li class="d-flex justify-content-between py-2">
                <span>Contactos y su historial</span><span class="text-muted">Mientras tengas la cuenta</span>
            </li>
        </ul>
    </div>
</div>
