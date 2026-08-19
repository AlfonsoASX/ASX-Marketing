<?php
/**
 * Bitácora por organización: quién, qué, cuándo e IP (RF-006).
 *
 * Es append-only: nadie puede editarla ni borrarla, ni siquiera el Propietario.
 * Cuando hay suplantación de soporte, el actor real se muestra por separado
 * del actor efectivo (E-8).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\fechaHora;
use function Ctrl\haceQue;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Bitácora',
    'apoyo'        => 'Todo lo que se hace en esta cuenta queda aquí. Nadie puede editarla ni borrarla, ni siquiera tú. Se conserva 12 meses.',
    'miga'         => [['texto' => 'Equipo', 'ruta' => '/equipo'], ['texto' => 'Bitácora', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-outline-secondary" type="button">Exportar CSV</button>',
]); ?>

<div class="asx-panel">
    <div class="row g-2 align-items-end mb-3">
        <div class="col-lg-4">
            <label class="form-label" for="bitBuscar">Buscar</label>
            <input class="form-control" type="search" id="bitBuscar" data-filtro-tabla="bitacora"
                   placeholder="Usuario, acción u objeto">
        </div>
        <div class="col-md-6 col-lg-3">
            <label class="form-label" for="bitUsuario">Usuario</label>
            <select class="form-select" id="bitUsuario">
                <option>Todos</option><option>Karla Domínguez</option><option>Mónica Estrada</option>
                <option>Diego Fuentes</option><option>Paola Rincón</option><option>Agentes MCP</option>
            </select>
        </div>
        <div class="col-md-6 col-lg-3">
            <label class="form-label" for="bitAccion">Tipo de acción</label>
            <select class="form-select" id="bitAccion">
                <option>Todas</option><option>Páginas</option><option>Contactos</option>
                <option>Embudo</option><option>Ligas</option><option>Usuarios y roles</option><option>Plan</option>
            </select>
        </div>
        <div class="col-lg-2">
            <label class="form-label" for="bitPeriodo">Periodo</label>
            <select class="form-select" id="bitPeriodo"><option>Últimos 30 días</option><option>Últimos 12 meses</option></select>
        </div>
    </div>

    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0" data-tabla="bitacora">
            <caption class="visually-hidden">Registro de acciones realizadas en la organización</caption>
            <thead>
                <tr><th scope="col">Cuándo</th><th scope="col">Quién</th><th scope="col">Qué hizo</th>
                    <th scope="col">Sobre qué</th><th scope="col">Detalle</th><th scope="col">Desde</th></tr>
            </thead>
            <tbody>
                <?php foreach (Datos::bitacora() as $registro): ?>
                    <tr>
                        <th scope="row" class="fw-normal text-muted small" title="<?= e(fechaHora($registro['cuando'])) ?>">
                            <?= e(haceQue($registro['cuando'])) ?>
                        </th>
                        <td>
                            <?= e($registro['usuario']) ?>
                            <?php if ($registro['actor_real'] !== null): ?>
                                <span class="asx-etiqueta asx-etiqueta--ambar d-block mt-1"
                                      title="Un tercero actuó en nombre de este usuario">
                                    vía <?= e($registro['actor_real']) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td><code style="font-size:.8rem"><?= e($registro['accion']) ?></code></td>
                        <td style="font-size:.88rem"><?= e($registro['objeto']) ?></td>
                        <td class="text-muted small"><?= e($registro['detalle']) ?></td>
                        <td class="text-muted small"><?= e($registro['ip']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div hidden data-filtro-vacio="bitacora" class="mt-3">
        <p class="text-center text-muted py-4 mb-0">Ningún registro coincide.</p>
    </div>
</div>

<div class="asx-nota-privacidad">
    <span aria-hidden="true">🔒</span>
    <div>
        <strong>Las direcciones IP se guardan truncadas.</strong>
        Sirven para detectar accesos raros, no para ubicar a nadie. Y cuando alguien de soporte de ASX
        entra a tu cuenta con tu autorización, aparece siempre marcado como tal.
    </div>
</div>
