<?php
/**
 * Invitaciones: por correo, con rol asignado, caducidad de 7 días y un solo
 * uso (RF-004).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\haceQue;

$invitaciones = [
    ['correo' => 'bea@agenciaenfoque.mx',    'rol' => 'Comercial',     'quien' => 'Karla Domínguez', 'enviada' => date('c', strtotime('-1 day')),  'vence' => date('c', strtotime('+6 days')),  'estado' => 'pendiente'],
    ['correo' => 'luis@agenciaenfoque.mx',   'rol' => 'Editor',        'quien' => 'Karla Domínguez', 'enviada' => date('c', strtotime('-9 days')), 'vence' => date('c', strtotime('-2 days')),  'estado' => 'caducada'],
    ['correo' => 'paola@agenciaenfoque.mx',  'rol' => 'Administrador', 'quien' => 'Karla Domínguez', 'enviada' => date('c', strtotime('-24 days')),'vence' => date('c', strtotime('-17 days')), 'estado' => 'aceptada'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Invitaciones',
    'apoyo'        => 'Cada invitación sirve una sola vez y vence a los 7 días. Si caduca, puedes reenviarla.',
    'miga'         => [['texto' => 'Equipo', 'ruta' => '/equipo'], ['texto' => 'Invitaciones', 'ruta' => '']],
]); ?>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Invitar a alguien</h2>

            <form method="post" action="/equipo/invitaciones" class="row g-3 align-items-end" novalidate>
                <div class="col-md-6">
                    <label class="form-label" for="invCorreo">Correo</label>
                    <input class="form-control" type="email" id="invCorreo" name="correo" required
                           placeholder="persona@tuempresa.mx">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="invRol">Rol</label>
                    <select class="form-select" id="invRol" name="rol">
                        <option>Comercial</option><option>Editor</option>
                        <option>Administrador</option><option>Solo lectura</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" type="submit">Invitar</button>
                </div>
                <div class="col-12">
                    <p class="form-text mb-0">
                        Le llega un correo con un enlace que sirve una sola vez. No necesita tener cuenta:
                        la crea al aceptar.
                    </p>
                </div>
            </form>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Invitaciones enviadas</h2>

            <div class="asx-tabla-marco">
                <table class="table align-middle mb-0">
                    <caption class="visually-hidden">Invitaciones con su estado y vencimiento</caption>
                    <thead>
                        <tr><th scope="col">Correo</th><th scope="col">Rol</th><th scope="col">Quién invitó</th>
                            <th scope="col">Estado</th><th scope="col" class="text-end"></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($invitaciones as $inv): ?>
                            <tr>
                                <th scope="row" class="fw-normal"><?= e($inv['correo']) ?></th>
                                <td class="text-muted small"><?= e($inv['rol']) ?></td>
                                <td class="text-muted small"><?= e($inv['quien']) ?></td>
                                <td>
                                    <?php if ($inv['estado'] === 'pendiente'): ?>
                                        <span class="asx-etiqueta asx-etiqueta--ambar">
                                            Vence <?= e(haceQue($inv['vence'])) ?>
                                        </span>
                                    <?php elseif ($inv['estado'] === 'aceptada'): ?>
                                        <span class="asx-etiqueta asx-etiqueta--verde">Aceptada</span>
                                    <?php else: ?>
                                        <span class="asx-etiqueta asx-etiqueta--gris">Caducada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ($inv['estado'] === 'pendiente'): ?>
                                        <button class="btn btn-sm btn-outline-secondary" type="button">Reenviar</button>
                                        <button class="btn btn-sm btn-outline-danger" type="button">Cancelar</button>
                                    <?php elseif ($inv['estado'] === 'caducada'): ?>
                                        <button class="btn btn-sm btn-outline-primary" type="button">Volver a invitar</button>
                                    <?php endif; ?>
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
            <h2 class="asx-panel__titulo">Si trabajas para varios clientes</h2>
            <p class="asx-panel__apoyo mb-0">
                No mezcles clientes distintos en la misma organización. Crea una organización por cada
                marca: así los datos y los permisos quedan separados de verdad, no solo en pantalla.
            </p>
        </div>

        <div class="asx-panel">
            <a class="btn btn-outline-secondary w-100" href="/organizaciones">Administrar organizaciones</a>
        </div>
    </aside>
</div>
