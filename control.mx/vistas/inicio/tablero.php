<?php
/**
 * Inicio · Tablero de la organización.
 *
 * Cada panel termina en una recomendación concreta (principio 7) y el checklist
 * de arranque vive aquí mientras no esté completo (RF-211).
 *
 * @var \Ctrl\Vista $vista
 * @var array<string,mixed> $usuario
 * @var array<string,mixed> $org
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;
use function Ctrl\numero;
use function Ctrl\pesosCortos;
use function Ctrl\porcentaje;

$vista->activos(
    ['/assets/plugins/src/apex/apexcharts.css'],
    ['/assets/plugins/src/apex/apexcharts.min.js']
);

$metricas  = Datos::metricas();
$serie     = Datos::serieDiaria();
$checklist = Datos::checklist();
$pendientes = array_filter($checklist, static fn(array $p): bool => !$p['hecho']);
$avisos    = Datos::avisos();
$landings  = Datos::landings();
$tarjetas  = Datos::tarjetas();

$abiertas = array_filter($tarjetas, static fn(array $t): bool => !in_array($t['etapa'], ['Ganado', 'Perdido'], true));
$valorAbierto = array_sum(array_column($abiertas, 'valor'));

$publicadas = array_filter($landings, static fn(array $l): bool => $l['estado'] === 'publicada');

// Métrica norte: páginas publicadas con al menos un lead en 30 días (OBJ-03).
$conLead = array_filter($publicadas, static fn(array $l): bool => $l['leads'] > 0);
$norte   = count($publicadas) > 0 ? count($conLead) / count($publicadas) * 100 : 0.0;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Hola, ' . explode(' ', $usuario['nombre'])[0],
    'apoyo'        => 'Esto es lo que pasó en ' . $org['nombre'] . ' en los últimos 30 días.',
    'tutorial'     => 'inicio',
    'acciones'     => '<a class="btn btn-outline-secondary" href="/estadisticas">Ver estadísticas</a>'
                    . '<a class="btn btn-primary" href="/landings/crear">Crear página</a>',
]); ?>

<?php if ($pendientes !== []): ?>
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Termina de configurar tu cuenta</h2>
        <p class="asx-panel__apoyo">
            Te faltan <?= count($pendientes) ?> de <?= count($checklist) ?> pasos.
            Con todos completos empiezas a recibir contactos de verdad.
        </p>

        <div class="progress mb-3" style="height:8px">
            <div class="progress-bar bg-success" role="progressbar"
                 style="width:<?= (int) round((count($checklist) - count($pendientes)) / count($checklist) * 100) ?>%"
                 aria-valuenow="<?= count($checklist) - count($pendientes) ?>" aria-valuemin="0"
                 aria-valuemax="<?= count($checklist) ?>" aria-label="Progreso del arranque"></div>
        </div>

        <div class="asx-checklist">
            <?php foreach ($checklist as $i => $paso): ?>
                <a class="asx-paso<?= $paso['hecho'] ? ' asx-paso--hecho' : '' ?>" href="<?= e($paso['ruta']) ?>">
                    <span class="asx-paso__marca" aria-hidden="true"><?= $paso['hecho'] ? '✓' : $i + 1 ?></span>
                    <span>
                        <span class="asx-paso__titulo"><?= e($paso['titulo']) ?></span>
                        <p class="asx-paso__texto"><?= e($paso['descripcion']) ?></p>
                    </span>
                    <span class="ms-auto align-self-center text-muted" aria-hidden="true">›</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<div class="asx-indicadores">
    <?php
    $tarjetasIndicador = [
        ['Visitas',            numero($metricas['visitas']['valor']),      $metricas['visitas']['cambio'],    'Personas que entraron a tus páginas'],
        ['Contactos nuevos',   numero($metricas['leads']['valor']),        $metricas['leads']['cambio'],      'Llenaron un formulario o te escribieron'],
        ['Conversión',         porcentaje($metricas['conversion']['valor']),$metricas['conversion']['cambio'], 'De cada 100 visitas, cuántas dejan datos'],
        ['Aperturas de liga',  numero($metricas['aperturas']['valor']),    $metricas['aperturas']['cambio'],  'Sin contar previsualizadores ni bots'],
        ['Clics en WhatsApp',  numero($metricas['wa_clicks']['valor']),    $metricas['wa_clicks']['cambio'],  'Tocaron tu botón de WhatsApp'],
        ['Valor en el embudo', pesosCortos($valorAbierto),                 null,                              count($abiertas) . ' oportunidades abiertas'],
    ];
    ?>
    <?php foreach ($tarjetasIndicador as $t): ?>
        <div class="asx-indicador">
            <p class="asx-indicador__etiqueta"><?= e($t[0]) ?></p>
            <p class="asx-indicador__valor"><?= e($t[1]) ?></p>
            <?php if ($t[2] !== null): ?>
                <span class="asx-indicador__cambio asx-indicador__cambio--<?= $t[2] >= 0 ? 'sube' : 'baja' ?>">
                    <?= $t[2] >= 0 ? '▲' : '▼' ?> <?= e(number_format(abs($t[2]), 1)) ?>%
                </span>
            <?php endif; ?>
            <p class="asx-indicador__nota"><?= e($t[3]) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="asx-panel__titulo">Visitas y contactos</h2>
                    <p class="asx-panel__apoyo mb-0">Últimos 30 días</p>
                </div>
                <a class="btn btn-sm btn-outline-secondary" href="/estadisticas">Ver a detalle</a>
            </div>
            <div id="graficaResumen" style="min-height:300px"></div>
        </div>

        <div class="asx-panel">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="asx-panel__titulo">Tus páginas</h2>
                    <p class="asx-panel__apoyo mb-0">
                        <?= count($publicadas) ?> publicadas ·
                        <?= e(porcentaje($norte, 0)) ?> recibió al menos un contacto
                    </p>
                </div>
                <a class="btn btn-sm btn-outline-secondary" href="/landings">Ver todas</a>
            </div>

            <div class="asx-tabla-marco">
                <table class="table table-hover align-middle mb-0">
                    <caption class="visually-hidden">Páginas publicadas con sus visitas, contactos y conversión</caption>
                    <thead>
                        <tr>
                            <th scope="col">Página</th>
                            <th scope="col" class="text-end">Visitas</th>
                            <th scope="col" class="text-end">Contactos</th>
                            <th scope="col" class="text-end">Conversión</th>
                            <th scope="col" class="text-end">Velocidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($publicadas, 0, 6) as $landing): ?>
                            <tr>
                                <th scope="row" class="fw-normal">
                                    <a href="/estadisticas?id=<?= e($landing['id']) ?>" class="fw-bold text-decoration-none">
                                        <?= e($landing['titulo']) ?>
                                    </a>
                                    <br><small class="text-muted">/<?= e($landing['slug']) ?></small>
                                </th>
                                <td class="text-end"><?= e(numero($landing['visitas'])) ?></td>
                                <td class="text-end fw-bold"><?= e(numero($landing['leads'])) ?></td>
                                <td class="text-end"><?= e(porcentaje($landing['conversion'])) ?></td>
                                <td class="text-end">
                                    <?php /* Umbral de bloqueo de release: 2.5 s (D-04). */ ?>
                                    <span class="asx-etiqueta<?= $landing['lcp'] <= 2.0 ? ' asx-etiqueta--verde' : ' asx-etiqueta--ambar' ?>">
                                        <?= e(number_format((float) $landing['lcp'], 1)) ?> s
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Lo que acaba de pasar</h2>
            <p class="asx-panel__apoyo">En vivo, conforme ocurre.</p>

            <div class="asx-tiempo">
                <?php foreach (array_slice($avisos, 0, 5) as $aviso): ?>
                    <div class="asx-tiempo__item">
                        <span class="asx-tiempo__punto" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="12" cy="12" r="6"/></svg>
                        </span>
                        <a href="<?= e($aviso['ruta']) ?>" class="text-decoration-none">
                            <p class="asx-tiempo__titulo mb-0"><?= e($aviso['titulo']) ?></p>
                            <p class="asx-tiempo__detalle"><?= e($aviso['detalle']) ?></p>
                            <p class="asx-tiempo__cuando mb-0"><?= e(haceQue($aviso['cuando'])) ?></p>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Tu embudo</h2>
            <p class="asx-panel__apoyo">Oportunidades abiertas por etapa.</p>

            <?php foreach (Datos::etapas() as $etapa): ?>
                <?php
                $deEtapa = Datos::tarjetasDeEtapa($etapa['nombre']);
                if ($etapa['tipo'] !== 'abierta') { continue; }
                ?>
                <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                    <span style="width:8px;height:8px;border-radius:50%;background:<?= e($etapa['color']) ?>" aria-hidden="true"></span>
                    <span class="flex-grow-1"><?= e($etapa['nombre']) ?></span>
                    <span class="text-muted small"><?= count($deEtapa) ?></span>
                    <strong class="small"><?= e(pesosCortos(array_sum(array_column($deEtapa, 'valor')))) ?></strong>
                </div>
            <?php endforeach; ?>

            <a class="btn btn-outline-secondary btn-sm w-100 mt-3" href="/embudo">Abrir el tablero</a>
        </div>
    </aside>
</div>

<?php $vista->parte('siguiente-accion', [
    'titulo' => 'Genera tu primera liga rastreada',
    'texto'  => 'Es el único paso de arranque que te falta. Manda una propuesta con liga y sabrás en el momento exacto en que la abren, quién fue y cuánto tiempo la leyó.',
    'accion' => 'Generar una liga',
    'ruta'   => '/ligas/nueva',
    'tono'   => 'primary',
]); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var contenedor = document.querySelector('#graficaResumen');
    if (!contenedor || typeof ApexCharts === 'undefined') return;

    new ApexCharts(contenedor, {
        chart: { type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'Figtree, sans-serif' },
        series: [
            { name: 'Visitas',   data: <?= json_encode($serie['visitas']) ?> },
            { name: 'Contactos', data: <?= json_encode($serie['leads']) ?> }
        ],
        xaxis: { categories: <?= json_encode($serie['fechas']) ?>, tickAmount: 8 },
        yaxis: [{ seriesName: 'Visitas' }, { opposite: true, seriesName: 'Contactos' }],
        colors: ['#2f5fd0', '#1fa457'],
        stroke: { curve: 'smooth', width: 2.5 },
        dataLabels: { enabled: false },
        fill: { type: 'gradient', gradient: { opacityFrom: 0.28, opacityTo: 0.02 } },
        grid: { borderColor: '#e4e7ec', strokeDashArray: 4 },
        legend: { position: 'top', horizontalAlign: 'right' },
        tooltip: { theme: 'light' }
    }).render();
});
</script>
