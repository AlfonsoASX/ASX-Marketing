<?php
/**
 * Panel de estadísticas por página (RF-134). Retraso máximo de 5 minutos.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\numero;
use function Ctrl\porcentaje;

$vista->activos(['/assets/plugins/src/apex/apexcharts.css'], ['/assets/plugins/src/apex/apexcharts.min.js']);

$metricas = Datos::metricas();
$serie    = Datos::serieDiaria();
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Estadísticas',
    'apoyo'        => 'Qué pasa en tus páginas. Los datos tardan como máximo 5 minutos en aparecer.',
    'miga'         => [['texto' => 'Estadísticas', 'ruta' => '']],
    'tutorial'     => 'estadisticas',
    'acciones'     => '<button class="btn btn-outline-secondary" type="button">Exportar PDF</button>',
]); ?>

<div class="asx-panel">
    <div class="row g-2 align-items-end">
        <div class="col-lg-4">
            <label class="form-label" for="paginaStats">Página</label>
            <select class="form-select" id="paginaStats">
                <option>Todas mis páginas</option>
                <?php foreach (Datos::landings() as $landing): ?>
                    <?php if ($landing['estado'] !== 'publicada') { continue; } ?>
                    <option value="<?= e($landing['id']) ?>"><?= e($landing['titulo']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 col-lg-3">
            <label class="form-label" for="periodoStats">Periodo</label>
            <select class="form-select" id="periodoStats">
                <option>Últimos 30 días</option><option>Últimos 7 días</option>
                <option>Este mes</option><option>Mes anterior</option><option>Personalizado</option>
            </select>
        </div>
        <div class="col-md-6 col-lg-3">
            <label class="form-label" for="compararStats">Comparar con</label>
            <select class="form-select" id="compararStats">
                <option>Periodo anterior</option><option>Mismo periodo del año pasado</option><option>Sin comparar</option>
            </select>
        </div>
        <div class="col-lg-2">
            <label class="form-label" for="dispositivoStats">Dispositivo</label>
            <select class="form-select" id="dispositivoStats">
                <option>Todos</option><option>Móvil</option><option>Escritorio</option><option>Tableta</option>
            </select>
        </div>
    </div>
</div>

<div class="asx-indicadores">
    <?php
    $tarjetas = [
        ['Visitas',        numero($metricas['visitas']['valor']),        $metricas['visitas']['cambio'],     'Páginas vistas en total'],
        ['Personas',       numero($metricas['unicos']['valor']),         $metricas['unicos']['cambio'],      'Sin contar visitas repetidas'],
        ['Contactos',      numero($metricas['leads']['valor']),          $metricas['leads']['cambio'],       'Llenaron un formulario'],
        ['Conversión',     porcentaje($metricas['conversion']['valor']), $metricas['conversion']['cambio'],  'De cada 100 visitas'],
        ['Tiempo en página',$metricas['tiempo']['valor'] . ' s',         $metricas['tiempo']['cambio'],      'Promedio por visita'],
        ['Se van de inmediato', porcentaje($metricas['rebote']['valor']),$metricas['rebote']['cambio'],      'Entraron y salieron sin hacer nada'],
    ];
    ?>
    <?php foreach ($tarjetas as $t): ?>
        <div class="asx-indicador">
            <p class="asx-indicador__etiqueta"><?= e($t[0]) ?></p>
            <p class="asx-indicador__valor"><?= e($t[1]) ?></p>
            <span class="asx-indicador__cambio asx-indicador__cambio--<?= $t[2] >= 0 ? 'sube' : 'baja' ?>">
                <?= $t[2] >= 0 ? '▲' : '▼' ?> <?= e(number_format(abs($t[2]), 1)) ?>%
            </span>
            <p class="asx-indicador__nota"><?= e($t[3]) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Visitas y contactos día a día</h2>
    <div id="graficaStats" style="min-height:340px"></div>
</div>

<div class="asx-rejilla-3">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">De dónde llegan</h2>
        <?php foreach (Datos::origenes() as $origen): ?>
            <div class="py-2">
                <div class="d-flex justify-content-between mb-1" style="font-size:.88rem">
                    <span><?= e($origen['nombre']) ?></span>
                    <strong><?= e(numero($origen['valor'])) ?></strong>
                </div>
                <div class="progress" style="height:5px">
                    <div class="progress-bar bg-primary" role="progressbar" style="width:<?= $origen['porcentaje'] ?>%"
                         aria-valuenow="<?= $origen['porcentaje'] ?>" aria-valuemin="0" aria-valuemax="100"
                         aria-label="<?= e($origen['nombre']) ?>"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Con qué entran</h2>
        <?php foreach (Datos::dispositivos() as $dispositivo): ?>
            <div class="py-2">
                <div class="d-flex justify-content-between mb-1" style="font-size:.88rem">
                    <span><?= e($dispositivo['nombre']) ?></span>
                    <strong><?= e(porcentaje($dispositivo['porcentaje'], 0)) ?></strong>
                </div>
                <div class="progress" style="height:5px">
                    <div class="progress-bar bg-success" role="progressbar" style="width:<?= $dispositivo['porcentaje'] ?>%"
                         aria-valuenow="<?= $dispositivo['porcentaje'] ?>" aria-valuemin="0" aria-valuemax="100"
                         aria-label="<?= e($dispositivo['nombre']) ?>"></div>
                </div>
            </div>
        <?php endforeach; ?>
        <p class="text-muted small mt-3 mb-0">
            Tres de cada cuatro visitas son desde celular. Revisa siempre cómo se ve tu página ahí primero.
        </p>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">De qué ciudades</h2>
        <?php foreach (Datos::ciudadesVisitantes() as $ciudad): ?>
            <div class="d-flex justify-content-between py-2 border-bottom" style="font-size:.88rem">
                <span><?= e($ciudad['nombre']) ?></span>
                <strong><?= e(numero($ciudad['valor'])) ?></strong>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php $vista->parte('siguiente-accion', [
    'titulo' => 'Tu página más visitada no es la que más convierte',
    'texto'  => '«Reparación de celulares» recibe 9,140 visitas y convierte 7%. «Seguro de auto» recibe seis veces menos visitas pero convierte 8.4%. Revisa el mapa de clics de la primera: probablemente el formulario está demasiado abajo.',
    'accion' => 'Ver el mapa de clics',
    'ruta'   => '/estadisticas/mapa-clics',
    'tono'   => 'primary',
]); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var contenedor = document.querySelector('#graficaStats');
    if (!contenedor || typeof ApexCharts === 'undefined') return;

    new ApexCharts(contenedor, {
        chart: { type: 'area', height: 340, toolbar: { show: false }, fontFamily: 'Figtree, sans-serif' },
        series: [
            { name: 'Visitas',   data: <?= json_encode($serie['visitas']) ?> },
            { name: 'Contactos', data: <?= json_encode($serie['leads']) ?> }
        ],
        xaxis: { categories: <?= json_encode($serie['fechas']) ?>, tickAmount: 10 },
        yaxis: [{ seriesName: 'Visitas' }, { opposite: true, seriesName: 'Contactos' }],
        colors: ['#2f5fd0', '#1fa457'],
        stroke: { curve: 'smooth', width: 2.5 },
        dataLabels: { enabled: false },
        fill: { type: 'gradient', gradient: { opacityFrom: 0.28, opacityTo: 0.02 } },
        grid: { borderColor: '#e4e7ec', strokeDashArray: 4 },
        legend: { position: 'top', horizontalAlign: 'right' }
    }).render();
});
</script>
