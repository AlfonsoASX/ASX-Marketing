<?php
/**
 * Envíos recibidos, incluidos los rechazados por antispam: se registran todos
 * para auditoría (RF-078).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;

$envios    = Datos::envios();
$aceptados = array_filter($envios, static fn(array $e): bool => $e['estado'] === 'aceptado');
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Envíos recibidos',
    'apoyo'        => 'Todo lo que llegó por tus formularios. También guardamos lo que rechazamos por spam, por si necesitas revisarlo.',
    'miga'         => [['texto' => 'Formularios', 'ruta' => '/formularios'], ['texto' => 'Envíos', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-outline-secondary" type="button" data-confirmar="La exportación de datos de contacto queda registrada en la bitácora. ¿Continuar?">Exportar CSV</button>',
]); ?>

<div class="asx-indicadores">
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Envíos aceptados</p>
        <p class="asx-indicador__valor"><?= count($aceptados) ?></p>
        <p class="asx-indicador__nota">Todos crearon contacto y tarjeta</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Rechazados por spam</p>
        <p class="asx-indicador__valor"><?= count($envios) - count($aceptados) ?></p>
        <p class="asx-indicador__nota">Guardados para auditoría</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Con liga rastreada</p>
        <p class="asx-indicador__valor"><?= count(array_filter($envios, static fn(array $e): bool => $e['con_liga'])) ?></p>
        <p class="asx-indicador__nota">Se atribuyeron sin duplicar el contacto</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Llegaron al CRM</p>
        <p class="asx-indicador__valor">100%</p>
        <p class="asx-indicador__nota">Objetivo del producto: ≥ 99.5%</p>
    </div>
</div>

<div class="asx-panel">
    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Envíos de formulario con su origen y resultado</caption>
            <thead>
                <tr><th scope="col">Quién</th><th scope="col">Formulario</th><th scope="col">Página</th>
                    <th scope="col">Campaña</th><th scope="col">Resultado</th><th scope="col">Cuándo</th></tr>
            </thead>
            <tbody>
                <?php foreach ($envios as $envio): ?>
                    <tr class="<?= $envio['estado'] === 'rechazado' ? 'opacity-50' : '' ?>">
                        <th scope="row" class="fw-normal">
                            <?php if ($envio['estado'] === 'aceptado'): ?>
                                <a href="/contactos/ficha?id=<?= e($envio['contacto_id']) ?>" class="fw-bold text-decoration-none">
                                    <?= e($envio['contacto']) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">(descartado)</span>
                            <?php endif; ?>
                            <small class="d-block text-muted"><?= e($envio['correo'] ?? $envio['telefono'] ?? '') ?></small>
                        </th>
                        <td class="small"><?= e($envio['formulario']) ?></td>
                        <td class="text-muted small"><?= e($envio['landing']) ?></td>
                        <td class="text-muted small"><?= e($envio['campana'] !== '' ? $envio['campana'] : '—') ?></td>
                        <td>
                            <?php if ($envio['estado'] === 'aceptado'): ?>
                                <span class="asx-etiqueta asx-etiqueta--verde">Contacto creado</span>
                                <?php if ($envio['con_liga']): ?>
                                    <span class="asx-etiqueta ms-1">Con liga</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="asx-etiqueta asx-etiqueta--roja" title="<?= e($envio['motivo'] ?? '') ?>">
                                    Spam: <?= e($envio['motivo'] ?? '') ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= e(haceQue($envio['recibido'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
