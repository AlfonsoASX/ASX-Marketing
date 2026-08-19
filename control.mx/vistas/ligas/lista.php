<?php
/**
 * Ligas rastreadas · el diferenciador operativo del producto (M7).
 *
 * En base solo vive el HASH SHA-256 del token; el texto completo se muestra
 * únicamente al crear la liga y en la exportación (D-06, E-4). Aquí se ve la
 * pista de 4 caracteres para reconocerla.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;

$ligas   = Datos::ligas();
$activas = array_filter($ligas, static fn(array $l): bool => $l['estado'] === 'activa');
$abiertas = array_filter($ligas, static fn(array $l): bool => $l['aperturas'] > 0);
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Ligas rastreadas',
    'apoyo'        => 'Manda una liga distinta a cada persona y sabrás quién la abrió, cuándo, cuántas veces y hasta dónde leyó. Sin pedirle nada a cambio.',
    'miga'         => [['texto' => 'Ligas rastreadas', 'ruta' => '']],
    'tutorial'     => 'ligas',
    'acciones'     => '<a class="btn btn-outline-secondary" href="/ligas/lote">Generar por lote</a>'
                    . '<a class="btn btn-primary" href="/ligas/nueva">Generar una liga</a>',
]); ?>

<div class="asx-indicadores">
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Ligas activas</p>
        <p class="asx-indicador__valor"><?= count($activas) ?></p>
        <p class="asx-indicador__nota">De <?= count($ligas) ?> generadas</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Abiertas</p>
        <p class="asx-indicador__valor"><?= count($abiertas) ?></p>
        <p class="asx-indicador__nota">Solo personas: los bots no cuentan</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Tasa de apertura</p>
        <p class="asx-indicador__valor"><?= (int) round(count($abiertas) / max(1, count($ligas)) * 100) ?>%</p>
        <span class="asx-indicador__cambio asx-indicador__cambio--sube">▲ 8.2%</span>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Convirtieron</p>
        <p class="asx-indicador__valor"><?= count(array_filter($ligas, static fn(array $l): bool => $l['convirtio'])) ?></p>
        <p class="asx-indicador__nota">Abrieron y luego llenaron el formulario</p>
    </div>
</div>

<div class="asx-panel">
    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Ligas rastreadas con sus aperturas y estado</caption>
            <thead>
                <tr><th scope="col">Para quién</th><th scope="col">Página</th><th scope="col">Liga</th>
                    <th scope="col">Campaña</th><th scope="col" class="text-end">Aperturas</th>
                    <th scope="col">Primera vez</th><th scope="col">Estado</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach ($ligas as $liga): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <a href="/contactos/ficha?id=<?= e($liga['contacto_id']) ?>" class="fw-bold text-decoration-none">
                                <?= e($liga['contacto']) ?>
                            </a>
                        </th>
                        <td class="text-muted small"><?= e($liga['landing']) ?></td>
                        <td><span class="asx-token">…<?= e($liga['token_pista']) ?></span></td>
                        <td class="text-muted small"><?= e($liga['campana'] !== '' ? $liga['campana'] : '—') ?></td>
                        <td class="text-end">
                            <?php if ($liga['aperturas'] === 0): ?>
                                <span class="text-muted">Sin abrir</span>
                            <?php else: ?>
                                <strong><?= (int) $liga['aperturas'] ?></strong>
                                <?php if ($liga['convirtio']): ?>
                                    <span class="asx-etiqueta asx-etiqueta--verde ms-1">Convirtió</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= $liga['primera'] !== null ? e(haceQue($liga['primera'])) : '—' ?></td>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--<?= $liga['estado'] === 'activa' ? 'verde' : ($liga['estado'] === 'revocada' ? 'roja' : 'gris') ?>">
                                <?= e(ucfirst($liga['estado'])) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="/ligas/detalle?id=<?= e($liga['id']) ?>">Ver</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-nota-privacidad">
    <span aria-hidden="true">🔒</span>
    <div>
        <strong>La liga no lleva datos de nadie.</strong>
        Es un código aleatorio de 22 caracteres, y en nuestra base solo guardamos su huella cifrada. Si
        alguien reenvía la liga a otra persona, esa apertura se atribuye al contacto original: es un
        límite conocido de este método, no un error.
    </div>
</div>
