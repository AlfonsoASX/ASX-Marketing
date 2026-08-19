<?php
/**
 * Créditos de IA (RF-198). Al agotarse, la IA se desactiva con explicación y el
 * resto del producto sigue funcionando (RF-201, CA-131).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\pesos;

$consumo = Datos::consumo()['creditos'];
$porcentaje = (int) round($consumo['usado'] / $consumo['limite'] * 100);
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Créditos de inteligencia artificial',
    'apoyo'        => 'Cada operación de IA cuesta créditos. Se reinician el 14 de cada mes y no se acumulan.',
    'miga'         => [['texto' => 'Créditos de IA', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-outline-secondary" href="/ia/historial">Ver historial</a>',
]); ?>

<?php if ($porcentaje >= 80): ?>
    <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2" role="status">
        <span>
            <strong>Vas en el <?= $porcentaje ?>% de tus créditos.</strong>
            Te quedan <?= (int) ($consumo['limite'] - $consumo['usado']) ?> para lo que resta del mes.
        </span>
        <a class="btn btn-sm btn-warning" href="/plan">Ver planes con más créditos</a>
    </div>
<?php endif; ?>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Consumo de este mes</h2>
            <p class="asx-panel__apoyo">Del 14 de agosto al 13 de septiembre.</p>

            <div class="progress mb-2" style="height:14px">
                <div class="progress-bar <?= $porcentaje >= 80 ? 'bg-warning' : 'bg-primary' ?>" role="progressbar"
                     style="width:<?= $porcentaje ?>%" aria-valuenow="<?= (int) $consumo['usado'] ?>"
                     aria-valuemin="0" aria-valuemax="<?= (int) $consumo['limite'] ?>" aria-label="Créditos usados">
                    <?= $porcentaje ?>%
                </div>
            </div>
            <p class="mb-4">
                <strong><?= (int) $consumo['usado'] ?></strong> usados ·
                <strong><?= (int) ($consumo['limite'] - $consumo['usado']) ?></strong> disponibles
                de <?= (int) $consumo['limite'] ?>
            </p>

            <h3 class="asx-panel__titulo" style="font-size:.95rem">En qué se fueron</h3>
            <?php
            $desglose = [
                ['Páginas generadas completas', 42, 210],
                ['Reescrituras de bloque',     168, 168],
                ['Textos para buscadores',      84,  84],
                ['Análisis de métricas',        32,  64],
                ['Mapeos al importar',          46,  46],
                ['Borradores de respuesta',     40,  40],
            ];
            ?>
            <?php foreach ($desglose as $linea): ?>
                <div class="py-2 border-bottom">
                    <div class="d-flex justify-content-between mb-1" style="font-size:.9rem">
                        <span><?= e($linea[0]) ?> <small class="text-muted">(<?= (int) $linea[1] ?> veces)</small></span>
                        <strong><?= (int) $linea[2] ?> créditos</strong>
                    </div>
                    <div class="progress" style="height:4px">
                        <div class="progress-bar bg-primary" role="progressbar"
                             style="width:<?= (int) round($linea[2] / 210 * 100) ?>%"
                             aria-valuenow="<?= (int) $linea[2] ?>" aria-valuemin="0" aria-valuemax="210"
                             aria-label="<?= e($linea[0]) ?>"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Cuánto cuesta cada cosa</h2>
            <div class="asx-tabla-marco">
                <table class="table table-sm align-middle mb-0">
                    <caption class="visually-hidden">Costo en créditos de cada operación de IA</caption>
                    <thead><tr><th scope="col">Operación</th><th scope="col" class="text-end">Créditos</th><th scope="col">Qué hace</th></tr></thead>
                    <tbody>
                        <?php
                        $tarifa = [
                            ['Generar una página completa', 5, 'Todos los bloques con textos escritos para tu giro'],
                            ['Análisis de métricas',        2, 'Lee tus datos y te dice qué cambiar'],
                            ['Leer un mapa de calor',       2, 'Interpreta el mapa y sugiere ajustes'],
                            ['Reescribir un bloque',        1, 'Más corto, más directo, más formal o para WhatsApp'],
                            ['Textos para buscadores',      1, 'Título y descripción para Google'],
                            ['Mapear columnas al importar', 1, 'Adivina qué es cada columna de tu Excel'],
                            ['Borrador de respuesta',       1, 'Redacta la respuesta a un lead nuevo'],
                        ];
                        ?>
                        <?php foreach ($tarifa as $t): ?>
                            <tr>
                                <th scope="row" class="fw-normal"><?= e($t[0]) ?></th>
                                <td class="text-end fw-bold"><?= (int) $t[1] ?></td>
                                <td class="text-muted small"><?= e($t[2]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Cuándo no cobramos</h2>
            <ul class="list-unstyled mb-0 small">
                <li class="d-flex gap-2 py-2 border-bottom">
                    <span class="text-success" aria-hidden="true">✓</span>
                    <span>Si el generador falla, no se cobra el crédito y creamos la página con la plantilla de tu giro.</span>
                </li>
                <li class="d-flex gap-2 py-2 border-bottom">
                    <span class="text-success" aria-hidden="true">✓</span>
                    <span>Si pides exactamente lo mismo dos veces en el mismo periodo, la segunda no cuesta.</span>
                </li>
                <li class="d-flex gap-2 py-2">
                    <span class="text-success" aria-hidden="true">✓</span>
                    <span>Deshacer una operación no devuelve el crédito, pero tampoco cobra otro al rehacerla.</span>
                </li>
            </ul>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Si se te acaban</h2>
            <p class="asx-panel__apoyo mb-0">
                Las funciones de IA se desactivan con un aviso claro, pero <strong>todo lo demás sigue
                funcionando igual</strong>: tus páginas, tus formularios, tu embudo y tus estadísticas no
                dependen de la IA.
            </p>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Costo real</h2>
            <dl class="mb-0 small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <dt class="fw-normal text-muted">Costo del proveedor este mes</dt>
                    <dd class="mb-0"><?= e(pesos(28.40)) ?></dd>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <dt class="fw-normal text-muted">Tu plan</dt>
                    <dd class="mb-0"><?= e(pesos(1599.00)) ?></dd>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <dt class="fw-normal text-muted">Ahorrado por caché</dt>
                    <dd class="mb-0 text-success">18 créditos</dd>
                </div>
            </dl>
        </div>
    </aside>
</div>
