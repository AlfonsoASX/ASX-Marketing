<?php
/**
 * Equipo y roles (sección 9). La matriz de permisos vive aquí en español, sin
 * jerga: es lo que el Propietario necesita para decidir a quién dar qué.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\colorAvatar;
use function Ctrl\e;
use function Ctrl\haceQue;
use function Ctrl\iniciales;

$consumo = Datos::consumo()['usuarios'];

$matriz = [
    ['Ver contactos',                  ['si','si','si','si','si']],
    ['Crear y editar contactos',       ['si','si','si','si','no']],
    ['Borrar contactos',               ['si','si','no','no','no']],
    ['Exportar contactos',             ['si','si','no','no','no']],
    ['Crear y publicar páginas',       ['si','si','si','no','no']],
    ['Mover tarjetas del embudo',      ['si','si','si','si','no']],
    ['Configurar embudos y etapas',    ['si','si','no','no','no']],
    ['Generar ligas rastreadas',       ['si','si','si','si','no']],
    ['Ver estadísticas y mapas',       ['si','si','si','si','si']],
    ['Editar la ficha de empresa',     ['si','si','si','no','no']],
    ['Invitar gente y cambiar roles',  ['si','si','no','no','no']],
    ['Facturación y plan',             ['si','no','no','no','no']],
];
$roles = ['Propietario', 'Administrador', 'Editor', 'Comercial', 'Solo lectura'];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Tu equipo',
    'apoyo'        => 'Cada persona ve y hace únicamente lo que su rol permite. Los permisos se verifican en el servidor, no solo en pantalla.',
    'miga'         => [['texto' => 'Equipo', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-primary" href="/equipo/invitaciones">Invitar a alguien</a>',
]); ?>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="asx-panel__titulo">Personas con acceso</h2>
            <p class="asx-panel__apoyo mb-0">
                <?= (int) $consumo['usado'] ?> de <?= (int) $consumo['limite'] ?> usuarios de tu plan
            </p>
        </div>
    </div>

    <div class="asx-tabla-marco">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Miembros del equipo con su rol y último acceso</caption>
            <thead>
                <tr><th scope="col">Persona</th><th scope="col">Rol</th><th scope="col">Verificación en dos pasos</th>
                    <th scope="col">Último acceso</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach (Datos::equipo() as $miembro): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <div class="d-flex align-items-center gap-2">
                                <span class="asx-avatar" style="background:<?= e(colorAvatar($miembro['nombre'])) ?>" aria-hidden="true">
                                    <?= e(iniciales($miembro['nombre'])) ?>
                                </span>
                                <span>
                                    <strong style="font-size:.92rem"><?= e($miembro['nombre']) ?></strong>
                                    <small class="d-block text-muted"><?= e($miembro['correo']) ?></small>
                                </span>
                            </div>
                        </th>
                        <td>
                            <label class="visually-hidden" for="rol<?= e($miembro['id']) ?>">Rol de <?= e($miembro['nombre']) ?></label>
                            <select class="form-select form-select-sm" id="rol<?= e($miembro['id']) ?>" style="max-width:160px"
                                    <?= $miembro['rol'] === 'Propietario' ? 'disabled' : '' ?>>
                                <?php foreach ($roles as $rol): ?>
                                    <option<?= $rol === $miembro['rol'] ? ' selected' : '' ?>><?= e($rol) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <?php if ($miembro['mfa']): ?>
                                <span class="asx-etiqueta asx-etiqueta--verde">Activada</span>
                            <?php else: ?>
                                <span class="asx-etiqueta asx-etiqueta--gris">Sin activar</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small">
                            <?= $miembro['ultima'] !== null ? e(haceQue($miembro['ultima'])) : 'Invitación pendiente' ?>
                        </td>
                        <td class="text-end">
                            <?php if ($miembro['rol'] !== 'Propietario'): ?>
                                <button class="btn btn-sm btn-outline-danger" type="button"
                                        data-confirmar="Se quita el acceso de <?= e($miembro['nombre']) ?> a esta organización. Sus contactos y tarjetas se conservan y se reasignan. ¿Continuar?">
                                    Quitar acceso
                                </button>
                            <?php else: ?>
                                <span class="text-muted small">Dueño de la cuenta</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Qué puede hacer cada rol</h2>
    <p class="asx-panel__apoyo">Si dudas, empieza con el rol más bajo: siempre puedes subirlo después.</p>

    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-sm align-middle mb-0">
            <caption class="visually-hidden">Matriz de permisos por rol</caption>
            <thead>
                <tr>
                    <th scope="col">Acción</th>
                    <?php foreach ($roles as $rol): ?>
                        <th scope="col" class="text-center" style="font-size:.78rem"><?= e($rol) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($matriz as $fila): ?>
                    <tr>
                        <th scope="row" class="fw-normal" style="font-size:.88rem"><?= e($fila[0]) ?></th>
                        <?php foreach ($fila[1] as $i => $permiso): ?>
                            <td class="text-center">
                                <span class="<?= $permiso === 'si' ? 'text-success' : 'text-muted' ?>"
                                      aria-label="<?= $permiso === 'si' ? 'Sí' : 'No' ?>">
                                    <?= $permiso === 'si' ? '✓' : '—' ?>
                                </span>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
