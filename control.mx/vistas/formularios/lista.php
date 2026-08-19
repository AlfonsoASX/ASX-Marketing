<?php
/**
 * Formularios de captación. Cada envío es atómico e idempotente: crea el
 * contacto deduplicado, lo registra, abre la tarjeta en el embudo y avisa al
 * responsable, todo en una sola transacción (RF-073).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\numero;
use function Ctrl\porcentaje;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Formularios',
    'apoyo'        => 'Cada envío crea el contacto, evita duplicados, abre una tarjeta en tu embudo y te avisa. Aunque la conexión se caiga a la mitad, no se pierde ni se duplica.',
    'miga'         => [['texto' => 'Formularios', 'ruta' => '']],
    'tutorial'     => 'formularios',
    'acciones'     => '<a class="btn btn-primary" href="/formularios/constructor">Nuevo formulario</a>',
]); ?>

<div class="asx-panel">
    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Formularios con su página, envíos y destino en el embudo</caption>
            <thead>
                <tr><th scope="col">Formulario</th><th scope="col">Página</th><th scope="col">Campos</th>
                    <th scope="col" class="text-end">Envíos</th><th scope="col" class="text-end">Conversión</th>
                    <th scope="col">A dónde llega</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach (Datos::formularios() as $formulario): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <a href="/formularios/constructor?id=<?= e($formulario['id']) ?>" class="fw-bold text-decoration-none">
                                <?= e($formulario['nombre']) ?>
                            </a>
                            <?php if ($formulario['estado'] === 'borrador'): ?>
                                <span class="asx-etiqueta asx-etiqueta--gris ms-2">Borrador</span>
                            <?php endif; ?>
                        </th>
                        <td class="text-muted small"><?= e($formulario['landing']) ?></td>
                        <td><?= (int) $formulario['campos'] ?></td>
                        <td class="text-end fw-bold"><?= e(numero($formulario['envios'])) ?></td>
                        <td class="text-end"><?= $formulario['tasa'] > 0 ? e(porcentaje($formulario['tasa'])) : '—' ?></td>
                        <td class="small">
                            Embudo <?= e($formulario['embudo']) ?><br>
                            <span class="text-muted">etapa <?= e($formulario['etapa']) ?></span>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="/formularios/envios?id=<?= e($formulario['id']) ?>">Ver envíos</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Protección contra spam</h2>
        <p class="asx-panel__apoyo">Activa en todos tus formularios, sin que el visitante note nada.</p>
        <ul class="list-unstyled mb-0 small">
            <li class="d-flex gap-2 py-2 border-bottom"><span class="text-success">✓</span><span>Campo trampa invisible para personas</span></li>
            <li class="d-flex gap-2 py-2 border-bottom"><span class="text-success">✓</span><span>Se descarta lo que se envía en menos de 3 segundos</span></li>
            <li class="d-flex gap-2 py-2 border-bottom"><span class="text-success">✓</span><span>Máximo 5 envíos por minuto desde la misma conexión</span></li>
            <li class="d-flex gap-2 py-2"><span class="text-success">✓</span><span>Reto invisible cuando el tráfico se dispara</span></li>
        </ul>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Lo que nunca pedimos</h2>
        <p class="asx-panel__apoyo">Estos campos no existen en el constructor, por diseño.</p>
        <ul class="list-unstyled mb-0 small">
            <li class="d-flex gap-2 py-2 border-bottom"><span class="text-danger">✗</span><span>Contraseñas</span></li>
            <li class="d-flex gap-2 py-2 border-bottom"><span class="text-danger">✗</span><span>Números completos de tarjeta</span></li>
            <li class="d-flex gap-2 py-2 border-bottom"><span class="text-danger">✗</span><span>CURP, RFC de persona física o datos de salud</span></li>
            <li class="d-flex gap-2 py-2"><span class="text-danger">✗</span><span>Cualquier dato personal sensible</span></li>
        </ul>
    </div>
</div>
