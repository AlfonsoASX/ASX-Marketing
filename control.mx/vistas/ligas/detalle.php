<?php
/**
 * Panel por liga: quién abrió, cuándo, cuántas veces, cuánto tiempo y si
 * convirtió (RF-120).
 *
 * La clasificación de agente es visible a propósito: el usuario tiene que poder
 * confirmar que los previsualizadores no le están inflando los números.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\fechaHora;
use function Ctrl\haceQue;

$aperturas = Datos::aperturas();
$humanas   = array_filter($aperturas, static fn(array $a): bool => !$a['es_bot']);
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Detalle de la liga',
    'apoyo'        => 'Luis Hernández Pérez · Obra nueva y remodelación · campaña agosto-remodelacion',
    'miga'         => [['texto' => 'Ligas rastreadas', 'ruta' => '/ligas'], ['texto' => 'Detalle', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-outline-secondary" href="/contactos/ficha?id=con_001">Ver contacto</a>'
                    . '<button class="btn btn-outline-danger" type="button" data-confirmar="Al revocar, la página sigue cargando normal para quien tenga la liga, pero deja de atribuirse y de disparar reglas. La persona no verá ningún error. ¿Continuar?">Revocar liga</button>',
]); ?>

<div class="asx-indicadores">
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Aperturas reales</p>
        <p class="asx-indicador__valor"><?= count($humanas) ?></p>
        <p class="asx-indicador__nota">Sin contar <?= count($aperturas) - count($humanas) ?> de bots</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Primera apertura</p>
        <p class="asx-indicador__valor" style="font-size:1.1rem"><?= e(haceQue($aperturas[count($aperturas) - 2]['cuando'])) ?></p>
        <p class="asx-indicador__nota">Desde que la mandaste</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Tiempo total leyendo</p>
        <p class="asx-indicador__valor">7 min 42 s</p>
        <p class="asx-indicador__nota">Sumando las 3 visitas</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Hasta dónde bajó</p>
        <p class="asx-indicador__valor">100%</p>
        <p class="asx-indicador__nota">Llegó al formulario</p>
    </div>
</div>

<div class="asx-rejilla-app">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Cada apertura</h2>
        <p class="asx-panel__apoyo">
            Mostramos también las de bots, marcadas, para que puedas confirmar que no cuentan.
        </p>

        <div class="asx-tabla-marco asx-tabla-marco--ancha">
            <table class="table align-middle mb-0">
                <caption class="visually-hidden">Aperturas de la liga con su clasificación de agente</caption>
                <thead>
                    <tr><th scope="col">Cuándo</th><th scope="col">Quién la abrió</th><th scope="col">Dispositivo</th>
                        <th scope="col">Ciudad</th><th scope="col">Vino de</th><th scope="col" class="text-end">Tiempo</th>
                        <th scope="col" class="text-end">Leyó</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($aperturas as $apertura): ?>
                        <tr class="<?= $apertura['es_bot'] ? 'opacity-50' : '' ?>">
                            <th scope="row" class="fw-normal" title="<?= e(fechaHora($apertura['cuando'])) ?>">
                                <?= e(haceQue($apertura['cuando'])) ?>
                            </th>
                            <td>
                                <?php if ($apertura['clasificacion'] === 'humano'): ?>
                                    <span class="asx-etiqueta asx-etiqueta--verde">Una persona</span>
                                <?php elseif ($apertura['clasificacion'] === 'previsualizador'): ?>
                                    <span class="asx-etiqueta asx-etiqueta--gris" title="WhatsApp abre la liga para armar la vista previa">
                                        Vista previa de WhatsApp
                                    </span>
                                <?php else: ?>
                                    <span class="asx-etiqueta asx-etiqueta--gris">Buscador</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small"><?= e($apertura['dispositivo']) ?></td>
                            <td class="text-muted small"><?= e($apertura['ciudad']) ?></td>
                            <td class="text-muted small"><?= e($apertura['origen']) ?></td>
                            <td class="text-end"><?= $apertura['tiempo'] > 0 ? (int) $apertura['tiempo'] . ' s' : '—' ?></td>
                            <td class="text-end"><?= $apertura['scroll'] > 0 ? (int) $apertura['scroll'] . '%' : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Datos de la liga</h2>
            <dl class="mb-0">
                <?php
                $datos = [
                    ['Contacto', 'Luis Hernández Pérez'],
                    ['Página', 'Obra nueva y remodelación'],
                    ['Campaña', 'agosto-remodelacion'],
                    ['Liga', '…7bC2'],
                    ['Creada', '10 de agosto de 2026'],
                    ['Vence', '8 de noviembre de 2026'],
                    ['Estado', 'Activa'],
                ];
                ?>
                <?php foreach ($datos as $dato): ?>
                    <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                        <dt class="text-muted fw-normal small"><?= e($dato[0]) ?></dt>
                        <dd class="mb-0 text-end small"><?= e($dato[1]) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué se disparó</h2>
            <ul class="list-unstyled mb-0 small">
                <li class="d-flex gap-2 py-2 border-bottom">
                    <span class="text-success" aria-hidden="true">✓</span>
                    <span>La tarjeta pasó a «Propuesta» por la regla de segunda apertura</span>
                </li>
                <li class="d-flex gap-2 py-2 border-bottom">
                    <span class="text-success" aria-hidden="true">✓</span>
                    <span>Se te avisó al momento de la primera apertura</span>
                </li>
                <li class="d-flex gap-2 py-2">
                    <span class="text-muted" aria-hidden="true">—</span>
                    <span class="text-muted">La regla de segunda apertura ya no se volverá a disparar para esta liga</span>
                </li>
            </ul>
        </div>
    </aside>
</div>

<?php $vista->parte('siguiente-accion', [
    'titulo' => 'Luis abrió tu propuesta 3 veces y leyó hasta el final',
    'texto'  => 'La última fue hace 6 minutos. Es el mejor momento para llamarle: sabes exactamente qué está viendo y qué le interesó.',
    'accion' => 'Escribirle por WhatsApp',
    'ruta'   => 'https://wa.me/5215512340001',
    'tono'   => 'success',
]); ?>
