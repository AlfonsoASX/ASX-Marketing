<?php
/**
 * Referidos (ciclo de crecimiento 5, F2): un mes gratis para ambas partes
 * cuando el referido paga su primer mes.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\fechaLarga;

$enlace = CTRL_PORTAL . '/crear?ref=agencia-enfoque';

$referidos = [
    ['nombre' => 'Clínica Dental Sonrisa', 'estado' => 'pagando',   'fecha' => '2026-06-02', 'premio' => 'Un mes gratis aplicado'],
    ['nombre' => 'Taquería El Fogón',      'estado' => 'pagando',   'fecha' => '2026-07-11', 'premio' => 'Un mes gratis aplicado'],
    ['nombre' => 'Lavandería Burbuja',     'estado' => 'gratis',    'fecha' => '2026-08-01', 'premio' => 'Cuando pase a un plan de pago'],
    ['nombre' => 'Estudio Pixel',          'estado' => 'registrado','fecha' => '2026-08-15', 'premio' => 'Todavía no publica su primera página'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Referidos',
    'apoyo'        => 'Comparte tu enlace. Cuando alguien que llegó por ti pague su primer mes, los dos reciben un mes gratis.',
    'miga'         => [['texto' => 'Plan', 'ruta' => '/plan'], ['texto' => 'Referidos', 'ruta' => '']],
]); ?>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Tu enlace</h2>
            <p class="asx-panel__apoyo">Compártelo con otros dueños de negocio que conozcas.</p>

            <div class="input-group mb-3">
                <label class="visually-hidden" for="enlaceRef">Tu enlace de referido</label>
                <input class="form-control font-monospace" type="text" id="enlaceRef"
                       value="<?= e($enlace) ?>" readonly style="font-size:.86rem">
                <button class="btn btn-primary" type="button" data-copiar="<?= e($enlace) ?>">Copiar</button>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-success" href="https://wa.me/?text=<?= rawurlencode('Te recomiendo ASX para la página de tu negocio. Con este enlace los dos nos ganamos un mes gratis: ' . $enlace) ?>"
                   target="_blank" rel="noopener">Compartir por WhatsApp</a>
                <a class="btn btn-outline-secondary" href="mailto:?subject=<?= rawurlencode('Te recomiendo ASX') ?>&body=<?= rawurlencode($enlace) ?>">Por correo</a>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Quiénes han llegado por ti</h2>

            <div class="asx-tabla-marco">
                <table class="table align-middle mb-0">
                    <caption class="visually-hidden">Negocios referidos y estado de la recompensa</caption>
                    <thead>
                        <tr><th scope="col">Negocio</th><th scope="col">Se registró</th>
                            <th scope="col">Estado</th><th scope="col">Tu recompensa</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($referidos as $ref): ?>
                            <tr>
                                <th scope="row" class="fw-normal"><?= e($ref['nombre']) ?></th>
                                <td class="text-muted small"><?= e(fechaLarga($ref['fecha'])) ?></td>
                                <td>
                                    <span class="asx-etiqueta asx-etiqueta--<?= $ref['estado'] === 'pagando' ? 'verde' : 'gris' ?>">
                                        <?= $ref['estado'] === 'pagando' ? 'Plan de pago' : ($ref['estado'] === 'gratis' ? 'Plan gratis' : 'Solo registrado') ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= e($ref['premio']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <aside>
        <div class="asx-panel text-center">
            <p class="text-muted small mb-1">Meses gratis acumulados</p>
            <p style="font-size:2.6rem;font-weight:900;color:var(--asx-verde);line-height:1;margin-bottom:6px">2</p>
            <p class="text-muted small mb-0">Equivalen a <strong>$3,198 MXN</strong> que no pagas</p>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Cómo funciona</h2>
            <ol class="small text-muted ps-3 mb-0">
                <li class="mb-2">Compartes tu enlace.</li>
                <li class="mb-2">Alguien se registra desde ahí.</li>
                <li class="mb-2">Cuando paga su primer mes, los dos reciben un mes gratis.</li>
                <li>Tu mes gratis se aplica solo en tu siguiente cobro.</li>
            </ol>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Sin trucos</h2>
            <p class="asx-panel__apoyo mb-0">
                No hay tope de referidos ni letra chica. Lo único que no cuenta es referirte a ti mismo con
                otro correo: revisamos esos casos.
            </p>
        </div>
    </aside>
</div>
