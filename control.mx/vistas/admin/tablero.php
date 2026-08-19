<?php
/**
 * Panel ASX · Tablero global (RF-230). Solo Administrador ASX, con MFA
 * obligatorio.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\numero;
use function Ctrl\pesos;
use function Ctrl\porcentaje;

$vista->activos(['/assets/plugins/src/apex/apexcharts.css'], ['/assets/plugins/src/apex/apexcharts.min.js']);

$metricas = Datos::metricasPlataforma();
$serie    = Datos::serieDiaria();
$cola     = Datos::colaModeracion();
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Panel ASX',
    'apoyo'        => 'Salud de la plataforma completa: organizaciones, publicación, ingresos y costo de IA.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-primary" href="/admin/moderacion">Moderar (' . count($cola) . ')</a>',
]); ?>

<?php if ($cola !== []): ?>
    <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2" role="status">
        <span>
            <strong><?= count($cola) ?> páginas esperan revisión.</strong>
            La más antigua lleva 22 horas: el objetivo son 24 horas hábiles.
        </span>
        <a class="btn btn-sm btn-warning" href="/admin/moderacion">Ir a la cola</a>
    </div>
<?php endif; ?>

<div class="asx-indicadores">
    <?php
    $tarjetas = [
        ['Organizaciones activas', numero($metricas['orgs_activas']['valor']),   $metricas['orgs_activas']['cambio'],   'Con actividad en 30 días'],
        ['Páginas publicadas',     numero($metricas['landings']['valor']),       $metricas['landings']['cambio'],       'En todo el directorio'],
        ['Leads del mes',          numero($metricas['leads_mes']['valor']),      $metricas['leads_mes']['cambio'],      'Capturados por todos los clientes'],
        ['Visitas al portal',      numero($metricas['visitas_portal']['valor']), $metricas['visitas_portal']['cambio'], 'Tráfico de asx.mx'],
        ['Ingreso mensual',        pesos($metricas['mrr']['valor']),             $metricas['mrr']['cambio'],            'MRR de planes de pago'],
        ['Costo de IA',            pesos($metricas['costo_ia']['valor']),        $metricas['costo_ia']['cambio'],       'Objetivo: menos del 5% del ingreso'],
        ['Cancelaciones',          porcentaje($metricas['churn']['valor']),      $metricas['churn']['cambio'],          'Objetivo: 4% o menos'],
        ['Gratis a pago',          porcentaje($metricas['gratis_a_pago']['valor']), $metricas['gratis_a_pago']['cambio'], 'A 60 días · objetivo 8%'],
    ];
    ?>
    <?php foreach ($tarjetas as $t): ?>
        <div class="asx-indicador">
            <p class="asx-indicador__etiqueta"><?= e($t[0]) ?></p>
            <p class="asx-indicador__valor" style="font-size:1.5rem"><?= e($t[1]) ?></p>
            <span class="asx-indicador__cambio asx-indicador__cambio--<?= $t[2] >= 0 ? 'sube' : 'baja' ?>">
                <?= $t[2] >= 0 ? '▲' : '▼' ?> <?= e(number_format(abs($t[2]), 1)) ?>%
            </span>
            <p class="asx-indicador__nota"><?= e($t[3]) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<div class="asx-rejilla-app">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Tráfico del portal</h2>
        <p class="asx-panel__apoyo">Visitas y leads capturados en todo asx.mx.</p>
        <div id="graficaAdmin" style="min-height:320px"></div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">De dónde llegan los clientes nuevos</h2>
            <?php
            $adquisicion = [
                ['Sello del plan gratis', 38, '#1fa457'],
                ['Portal orgánico',       27, '#2f5fd0'],
                ['Referidos',             18, '#805dca'],
                ['Directo',               11, '#8a93a6'],
                ['Pauta',                  6, '#e2a03f'],
            ];
            ?>
            <?php foreach ($adquisicion as $fuente): ?>
                <div class="py-2">
                    <div class="d-flex justify-content-between mb-1" style="font-size:.88rem">
                        <span><?= e($fuente[0]) ?></span><strong><?= (int) $fuente[1] ?>%</strong>
                    </div>
                    <div class="progress" style="height:5px">
                        <div class="progress-bar" role="progressbar"
                             style="width:<?= (int) $fuente[1] ?>%;background:<?= e($fuente[2]) ?>"
                             aria-valuenow="<?= (int) $fuente[1] ?>" aria-valuemin="0" aria-valuemax="100"
                             aria-label="<?= e($fuente[0]) ?>"></div>
                    </div>
                </div>
            <?php endforeach; ?>
            <p class="text-muted small mt-3 mb-0">
                El sello del plan gratis es la mayor fuente de clientes nuevos: cada página gratuita
                publicada trae más.
            </p>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Salud del sistema</h2>
            <ul class="list-unstyled mb-0 small">
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Portal público</span><span class="asx-etiqueta asx-etiqueta--verde">99.98%</span>
                </li>
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Aplicación</span><span class="asx-etiqueta asx-etiqueta--verde">99.94%</span>
                </li>
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Cola de eventos</span><span class="asx-etiqueta asx-etiqueta--verde">42 s de retraso</span>
                </li>
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Publicaciones fallidas hoy</span><span class="asx-etiqueta asx-etiqueta--verde">0</span>
                </li>
                <li class="d-flex justify-content-between py-2">
                    <span>Gasto de IA vs. presupuesto</span><span class="asx-etiqueta asx-etiqueta--ambar">78%</span>
                </li>
            </ul>
        </div>
    </aside>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var contenedor = document.querySelector('#graficaAdmin');
    if (!contenedor || typeof ApexCharts === 'undefined') return;

    new ApexCharts(contenedor, {
        chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'Figtree, sans-serif' },
        series: [
            { name: 'Visitas al portal', data: <?= json_encode(array_map(static fn(int $v): int => $v * 11, $serie['visitas'])) ?> },
            { name: 'Leads capturados',  data: <?= json_encode(array_map(static fn(int $v): int => $v * 13, $serie['leads'])) ?> }
        ],
        xaxis: { categories: <?= json_encode($serie['fechas']) ?>, tickAmount: 10 },
        yaxis: [{ seriesName: 'Visitas al portal' }, { opposite: true, seriesName: 'Leads capturados' }],
        colors: ['#2f5fd0', '#1fa457'],
        stroke: { curve: 'smooth', width: 2.5 },
        dataLabels: { enabled: false },
        fill: { type: 'gradient', gradient: { opacityFrom: 0.26, opacityTo: 0.02 } },
        grid: { borderColor: '#e4e7ec', strokeDashArray: 4 },
        legend: { position: 'top', horizontalAlign: 'right' }
    }).render();
});
</script>
