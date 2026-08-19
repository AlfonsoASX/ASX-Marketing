<?php
/**
 * Planes (sección 3.1). Los precios y límites viven en `core.plan`: cambiarlos
 * es un UPDATE, no un despliegue.
 *
 * Alcanzar un límite NUNCA rompe lo publicado ni pierde leads (RF-301), y bajar
 * de plan conserva los datos en solo lectura (RF-303).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$planes = [
    ['clave' => 'gratis',   'nombre' => 'Gratis',    'precio' => '$0',     'periodo' => 'para siempre',  'actual' => false,
     'incluye' => ['1 página con sello ASX', '250 contactos', '1 usuario', '25 créditos de IA', '10 ligas activas', 'Mapa de clics y scroll (7 días)']],
    ['clave' => 'emprende', 'nombre' => 'Emprende',  'precio' => '$349',   'periodo' => 'MXN al mes',    'actual' => false,
     'incluye' => ['5 páginas', '2,500 contactos', '3 usuarios', '250 créditos de IA', 'Ligas ilimitadas', 'Analítica 12 meses', 'Chat en horario hábil']],
    ['clave' => 'crece',    'nombre' => 'Crece',     'precio' => '$799',   'periodo' => 'MXN al mes',    'actual' => false,
     'incluye' => ['20 páginas', '10,000 contactos', '10 usuarios', '750 créditos de IA', 'Todos los mapas de calor', '500 grabaciones al mes', 'Analítica 24 meses', 'Agentes y MCP']],
    ['clave' => 'agencia',  'nombre' => 'Agencia',   'precio' => '$1,599', 'periodo' => 'MXN al mes',    'actual' => true,
     'incluye' => ['5 organizaciones incluidas', '20 páginas por organización', '10,000 contactos por organización', '750 créditos por organización', 'Reportes en marca blanca', 'Agentes y MCP', 'Chat prioritario']],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Tu plan',
    'apoyo'        => 'Cambia cuando quieras. Al subir de plan pagas solo la diferencia proporcional del mes en curso.',
    'miga'         => [['texto' => 'Plan', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-outline-secondary" href="/plan/facturacion">Facturación</a>'
                    . '<a class="btn btn-outline-secondary" href="/plan/uso">Ver consumo</a>',
]); ?>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="asx-panel__titulo">Estás en el plan Agencia</h2>
            <p class="asx-panel__apoyo mb-0">$1,599 MXN al mes · se renueva el 14 de septiembre de 2026</p>
        </div>
        <div class="btn-group" role="group" aria-label="Ciclo de cobro">
            <button class="btn btn-outline-secondary active" type="button" aria-pressed="true">Mensual</button>
            <button class="btn btn-outline-secondary" type="button" aria-pressed="false">Anual (2 meses gratis)</button>
        </div>
    </div>
</div>

<div class="asx-rejilla-3">
    <?php foreach ($planes as $plan): ?>
        <div class="asx-panel h-100 d-flex flex-column <?= $plan['actual'] ? 'border-primary border-2' : '' ?>">
            <?php if ($plan['actual']): ?>
                <span class="asx-etiqueta mb-2 align-self-start">Tu plan</span>
            <?php endif; ?>

            <h2 class="asx-panel__titulo"><?= e($plan['nombre']) ?></h2>
            <p style="font-size:1.8rem;font-weight:900;color:var(--asx-marca);line-height:1.1;margin-bottom:2px">
                <?= e($plan['precio']) ?>
            </p>
            <p class="text-muted small mb-3"><?= e($plan['periodo']) ?></p>

            <ul class="list-unstyled mb-4 small flex-grow-1">
                <?php foreach ($plan['incluye'] as $item): ?>
                    <li class="d-flex gap-2 py-1">
                        <span class="text-success" aria-hidden="true">✓</span><span><?= e($item) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if ($plan['actual']): ?>
                <span class="btn btn-primary disabled">Plan actual</span>
            <?php elseif ($plan['clave'] === 'gratis'): ?>
                <button class="btn btn-outline-secondary" type="button"
                        data-confirmar="Al bajar al plan Gratis, lo que exceda los nuevos límites queda en solo lectura. No se borra nada. ¿Continuar?">
                    Bajar a Gratis
                </button>
            <?php else: ?>
                <button class="btn btn-outline-primary" type="button">Cambiar a <?= e($plan['nombre']) ?></button>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Si llegas a un límite</h2>
        <ul class="list-unstyled mb-0 small">
            <li class="d-flex gap-2 py-2 border-bottom">
                <span class="text-success" aria-hidden="true">✓</span>
                <span><strong>Tus páginas publicadas siguen funcionando</strong> y recibiendo contactos.</span>
            </li>
            <li class="d-flex gap-2 py-2 border-bottom">
                <span class="text-success" aria-hidden="true">✓</span>
                <span><strong>No se pierde ningún lead.</strong> Los formularios siguen capturando.</span>
            </li>
            <li class="d-flex gap-2 py-2 border-bottom">
                <span class="text-warning" aria-hidden="true">!</span>
                <span>Lo único que se bloquea es <strong>crear más</strong> de lo que ya llegaste al tope.</span>
            </li>
            <li class="d-flex gap-2 py-2">
                <span class="text-success" aria-hidden="true">✓</span>
                <span>Te avisamos al 80% para que no te agarre de sorpresa.</span>
            </li>
        </ul>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Si bajas de plan</h2>
        <p class="asx-panel__apoyo mb-0">
            Nunca borramos nada de forma automática. Lo que exceda el plan nuevo queda en solo lectura:
            puedes verlo y exportarlo, pero no editarlo hasta que vuelvas a subir o liberes espacio. Tus
            contactos, tus estadísticas y tu historial se conservan completos.
        </p>
    </div>
</div>
