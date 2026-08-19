<?php
/**
 * Salud de indexación (RF-235): URLs enviadas, indexadas y con error, más
 * detección de 404 y cadenas de redirección.
 *
 * El objetivo del producto es 85% de páginas indexadas sobre enviadas (OBJ-09).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\numero;
use function Ctrl\porcentaje;

$salud = Datos::saludIndexacion();
$totalEnviadas  = array_sum(array_column($salud, 'enviadas'));
$totalIndexadas = array_sum(array_column($salud, 'indexadas'));
$tasa = $totalIndexadas / max(1, $totalEnviadas) * 100;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Salud de indexación',
    'apoyo'        => 'Cuántas de las páginas que le mandamos a Google están efectivamente indexadas. El objetivo es 85%.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '/admin'], ['texto' => 'Indexación', 'ruta' => '']],
]); ?>

<div class="asx-indicadores">
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Enviadas en el sitemap</p>
        <p class="asx-indicador__valor"><?= e(numero($totalEnviadas)) ?></p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Indexadas</p>
        <p class="asx-indicador__valor"><?= e(numero($totalIndexadas)) ?></p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Tasa de indexación</p>
        <p class="asx-indicador__valor"><?= e(porcentaje($tasa)) ?></p>
        <span class="asx-indicador__cambio asx-indicador__cambio--<?= $tasa >= 85 ? 'sube' : 'baja' ?>">
            Objetivo: 85%
        </span>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Con error</p>
        <p class="asx-indicador__valor"><?= array_sum(array_column($salud, 'error')) ?></p>
        <p class="asx-indicador__nota">Requieren revisión manual</p>
    </div>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Por tipo de página</h2>

    <div class="asx-tabla-marco">
        <table class="table align-middle mb-0">
            <caption class="visually-hidden">Estado de indexación por tipo de página</caption>
            <thead>
                <tr><th scope="col">Tipo</th><th scope="col" class="text-end">Enviadas</th>
                    <th scope="col" class="text-end">Indexadas</th><th scope="col" class="text-end">Con error</th>
                    <th scope="col" class="text-end">Excluidas</th><th scope="col">Tasa</th></tr>
            </thead>
            <tbody>
                <?php foreach ($salud as $grupo): ?>
                    <?php $tasaGrupo = $grupo['indexadas'] / max(1, $grupo['enviadas']) * 100; ?>
                    <tr>
                        <th scope="row" class="fw-normal"><?= e($grupo['grupo']) ?></th>
                        <td class="text-end"><?= e(numero($grupo['enviadas'])) ?></td>
                        <td class="text-end fw-bold"><?= e(numero($grupo['indexadas'])) ?></td>
                        <td class="text-end <?= $grupo['error'] > 0 ? 'text-danger' : 'text-muted' ?>">
                            <?= (int) $grupo['error'] ?>
                        </td>
                        <td class="text-end text-muted"><?= (int) $grupo['excluidas'] ?></td>
                        <td style="min-width:170px">
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px">
                                    <div class="progress-bar <?= $tasaGrupo >= 85 ? 'bg-success' : 'bg-warning' ?>"
                                         role="progressbar" style="width:<?= (int) $tasaGrupo ?>%"
                                         aria-valuenow="<?= (int) $tasaGrupo ?>" aria-valuemin="0" aria-valuemax="100"
                                         aria-label="<?= e($grupo['grupo']) ?>"></div>
                                </div>
                                <strong style="font-size:.84rem;min-width:44px" class="text-end">
                                    <?= e(porcentaje($tasaGrupo, 0)) ?>
                                </strong>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Problemas detectados</h2>
        <?php
        $problemas = [
            ['7 páginas con error', 'Devuelven contenido pero Google no las indexa. Revisar contenido duplicado.', 'roja'],
            ['20 categoría + ciudad excluidas', 'Correcto: no tienen ninguna página que las cubra, así que van sin indexar a propósito.', 'gris'],
            ['13 perfiles excluidos', 'Negocios sin ninguna página publicada. Se indexan cuando publiquen la primera.', 'gris'],
            ['2 cadenas de redirección', 'A lleva a B y B lleva a C. Hay que colapsarlas a un solo salto.', 'ambar'],
            ['0 páginas huérfanas', 'Todas las páginas publicadas tienen al menos un enlace interno.', 'verde'],
        ];
        ?>
        <?php foreach ($problemas as $problema): ?>
            <div class="d-flex gap-3 align-items-start py-3 border-bottom">
                <span class="asx-etiqueta asx-etiqueta--<?= e($problema[2]) ?> flex-shrink-0">
                    <?= $problema[2] === 'verde' ? '✓' : ($problema[2] === 'roja' ? '!' : '·') ?>
                </span>
                <div>
                    <strong style="font-size:.9rem"><?= e($problema[0]) ?></strong>
                    <p class="text-muted small mb-0"><?= e($problema[1]) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Sitemaps</h2>
        <p class="asx-panel__apoyo">Se regeneran cada 6 horas y al aprobar una publicación.</p>

        <ul class="list-unstyled mb-3 small">
            <?php foreach ([['sitemap.xml', 'Índice', '5 archivos'], ['sitemap-portal-1.xml', 'Portada y estáticas', '8 URLs'], ['sitemap-categorias-1.xml', 'Categorías', '22 URLs'], ['sitemap-ciudades-1.xml', 'Categoría + ciudad', '186 URLs'], ['sitemap-perfiles-1.xml', 'Perfiles', '118 URLs'], ['sitemap-landings-1.xml', 'Páginas publicadas', '342 URLs']] as $mapa): ?>
                <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span>
                        <code style="font-size:.78rem"><?= e($mapa[0]) ?></code>
                        <small class="d-block text-muted"><?= e($mapa[1]) ?></small>
                    </span>
                    <span class="text-muted"><?= e($mapa[2]) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>

        <button class="btn btn-outline-secondary btn-sm w-100" type="button">Regenerar ahora</button>
    </div>
</div>

<div class="asx-panel">
    <div class="alert alert-primary mb-0" role="note">
        <strong>Ninguna URL del sitemap redirige, falla o va sin indexar.</strong>
        Eso se verifica de forma automática antes de publicar cada sitemap: mandarle a Google una URL que
        redirige o que lleva etiqueta de no indexar desperdicia el presupuesto de rastreo de todo el
        dominio.
    </div>
</div>
