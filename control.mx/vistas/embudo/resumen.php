<?php
/**
 * Resumen del embudo: valor por etapa, conversión entre etapas y tiempo de
 * ciclo (RF-099).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\pesos;
use function Ctrl\pesosCortos;
use function Ctrl\porcentaje;

$vista->activos(['/assets/plugins/src/apex/apexcharts.css'], ['/assets/plugins/src/apex/apexcharts.min.js']);

$etapas   = Datos::etapas();
$tarjetas = Datos::tarjetas();
$abiertas = array_filter($tarjetas, static fn(array $t): bool => !in_array($t['etapa'], ['Ganado', 'Perdido'], true));
$ganadas  = array_filter($tarjetas, static fn(array $t): bool => $t['etapa'] === 'Ganado');
$perdidas = array_filter($tarjetas, static fn(array $t): bool => $t['etapa'] === 'Perdido');

$valorPonderado = 0.0;
foreach ($abiertas as $tarjeta) {
    foreach ($etapas as $etapa) {
        if ($etapa['nombre'] === $tarjeta['etapa']) {
            $valorPonderado += $tarjeta['valor'] * $etapa['probabilidad'] / 100;
        }
    }
}

$embudoSerie = [];
$embudoNombres = [];
foreach ($etapas as $etapa) {
    if ($etapa['tipo'] !== 'abierta') { continue; }
    $embudoNombres[] = $etapa['nombre'];
    $embudoSerie[] = count(Datos::tarjetasDeEtapa($etapa['nombre']));
}
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Resumen del embudo',
    'apoyo'        => 'Cuánto vale lo que tienes abierto, dónde se atoran las oportunidades y cuánto tarda una venta.',
    'miga'         => [['texto' => 'Embudo', 'ruta' => '/embudo'], ['texto' => 'Resumen', 'ruta' => '']],
]); ?>

<div class="asx-indicadores">
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Valor abierto</p>
        <p class="asx-indicador__valor"><?= e(pesosCortos(array_sum(array_column($abiertas, 'valor')))) ?></p>
        <p class="asx-indicador__nota"><?= count($abiertas) ?> oportunidades</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Valor ponderado</p>
        <p class="asx-indicador__valor"><?= e(pesosCortos($valorPonderado)) ?></p>
        <p class="asx-indicador__nota">Ajustado por probabilidad de cada etapa</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Ganado este trimestre</p>
        <p class="asx-indicador__valor"><?= e(pesosCortos(array_sum(array_column($ganadas, 'valor')))) ?></p>
        <span class="asx-indicador__cambio asx-indicador__cambio--sube">▲ 18.4%</span>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Tasa de cierre</p>
        <p class="asx-indicador__valor"><?= e(porcentaje(count($ganadas) / max(1, count($ganadas) + count($perdidas)) * 100)) ?></p>
        <p class="asx-indicador__nota"><?= count($ganadas) ?> ganadas · <?= count($perdidas) ?> perdidas</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Tiempo de ciclo</p>
        <p class="asx-indicador__valor">24 días</p>
        <p class="asx-indicador__nota">Del primer contacto al cierre</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Ticket promedio</p>
        <p class="asx-indicador__valor"><?= e(pesosCortos(array_sum(array_column($ganadas, 'valor')) / max(1, count($ganadas)))) ?></p>
        <p class="asx-indicador__nota">De las oportunidades ganadas</p>
    </div>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Cuántas quedan en cada etapa</h2>
        <p class="asx-panel__apoyo">Donde se angosta de golpe es donde se te caen las ventas.</p>
        <div id="graficaEmbudo" style="min-height:300px"></div>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Valor por etapa</h2>
        <p class="asx-panel__apoyo">Cuánto dinero tienes esperando en cada punto del proceso.</p>

        <?php foreach ($etapas as $etapa): ?>
            <?php
            $deEtapa = Datos::tarjetasDeEtapa($etapa['nombre']);
            $suma = array_sum(array_column($deEtapa, 'valor'));
            $maximo = 400000;
            ?>
            <div class="py-2">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="d-flex align-items-center gap-2" style="font-size:.9rem">
                        <span style="width:8px;height:8px;border-radius:50%;background:<?= e($etapa['color']) ?>" aria-hidden="true"></span>
                        <?= e($etapa['nombre']) ?>
                        <small class="text-muted">(<?= count($deEtapa) ?>)</small>
                    </span>
                    <strong style="font-size:.9rem"><?= e(pesos($suma)) ?></strong>
                </div>
                <div class="progress" style="height:6px">
                    <div class="progress-bar" role="progressbar"
                         style="width:<?= min(100, (int) round($suma / $maximo * 100)) ?>%;background:<?= e($etapa['color']) ?>"
                         aria-valuenow="<?= (int) $suma ?>" aria-valuemin="0" aria-valuemax="<?= $maximo ?>"
                         aria-label="Valor en <?= e($etapa['nombre']) ?>"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php $vista->parte('siguiente-accion', [
    'titulo' => '4 oportunidades llevan más de dos semanas sin moverse',
    'texto'  => 'Suman ' . pesos(486000) . ' que están frenados. Casi siempre basta con una llamada corta para saber si siguen vivas o hay que darlas por perdidas.',
    'accion' => 'Ver esas tarjetas',
    'ruta'   => '/embudo?antiguedad=estancadas',
    'tono'   => 'warning',
]); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var contenedor = document.querySelector('#graficaEmbudo');
    if (!contenedor || typeof ApexCharts === 'undefined') return;

    new ApexCharts(contenedor, {
        chart: { type: 'bar', height: 300, toolbar: { show: false }, fontFamily: 'Figtree, sans-serif' },
        series: [{ name: 'Oportunidades', data: <?= json_encode($embudoSerie) ?> }],
        xaxis: { categories: <?= json_encode($embudoNombres) ?> },
        plotOptions: { bar: { horizontal: true, borderRadius: 6, distributed: true, barHeight: '62%' } },
        colors: ['#4361ee', '#2196f3', '#e2a03f', '#805dca'],
        dataLabels: { enabled: true },
        legend: { show: false },
        grid: { borderColor: '#e4e7ec', strokeDashArray: 4 }
    }).render();
});
</script>
