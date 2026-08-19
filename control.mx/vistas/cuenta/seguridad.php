<?php
/**
 * Seguridad de la cuenta: contraseña, verificación en dos pasos y sesiones
 * abiertas (RF-007).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\haceQue;

$sesiones = [
    ['dispositivo' => 'Mac · Chrome',        'ciudad' => 'Monterrey, Nuevo León', 'ip' => '187.190.xxx.xxx', 'cuando' => date('c'), 'actual' => true],
    ['dispositivo' => 'iPhone 15 · Safari',  'ciudad' => 'Monterrey, Nuevo León', 'ip' => '189.203.xxx.xxx', 'cuando' => date('c', strtotime('-4 hours')), 'actual' => false],
    ['dispositivo' => 'Windows · Edge',      'ciudad' => 'Saltillo, Coahuila',    'ip' => '201.141.xxx.xxx', 'cuando' => date('c', strtotime('-9 days')),  'actual' => false],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Seguridad',
    'apoyo'        => 'Tu contraseña, la verificación en dos pasos y desde dónde está abierta tu sesión.',
    'miga'         => [['texto' => 'Mi perfil', 'ruta' => '/cuenta'], ['texto' => 'Seguridad', 'ruta' => '']],
]); ?>

<?php $vista->parte('pestanas-cuenta', ['activa' => 'seguridad']); ?>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Cambiar contraseña</h2>
        <p class="asx-panel__apoyo">Al cambiarla cerramos tu sesión en los demás dispositivos.</p>

        <form method="post" action="/cuenta/seguridad" novalidate>
            <div class="mb-3">
                <label class="form-label" for="segActual">Contraseña actual</label>
                <input class="form-control" type="password" id="segActual" autocomplete="current-password">
            </div>
            <div class="mb-3">
                <label class="form-label" for="segNueva">Contraseña nueva</label>
                <input class="form-control" type="password" id="segNueva" autocomplete="new-password" minlength="8">
            </div>
            <div class="mb-3">
                <label class="form-label" for="segRepetir">Repítela</label>
                <input class="form-control" type="password" id="segRepetir" autocomplete="new-password">
            </div>
            <button class="btn btn-primary" type="submit">Cambiar contraseña</button>
        </form>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Verificación en dos pasos</h2>
        <p class="asx-panel__apoyo">
            Además de tu contraseña, pedimos un código de tu celular. Es la mejor protección contra que
            alguien entre con una contraseña robada.
        </p>

        <div class="alert alert-warning" role="status">
            <strong>No la tienes activada.</strong>
            Como eres Propietario de la cuenta, vale mucho la pena activarla.
        </div>

        <button class="btn btn-primary" type="button">Activar verificación en dos pasos</button>

        <p class="text-muted small mt-3 mb-0">
            Funciona con Google Authenticator, Authy, 1Password o cualquier aplicación compatible. Te damos
            códigos de respaldo por si pierdes el teléfono.
        </p>
    </div>
</div>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="asx-panel__titulo">Dónde tienes la sesión abierta</h2>
            <p class="asx-panel__apoyo mb-0">Si ves algo que no reconoces, ciérralo y cambia tu contraseña.</p>
        </div>
        <button class="btn btn-sm btn-outline-danger" type="button"
                data-confirmar="Se cierran todas las sesiones excepto la de este dispositivo. ¿Continuar?">
            Cerrar las demás sesiones
        </button>
    </div>

    <div class="asx-tabla-marco">
        <table class="table align-middle mb-0">
            <caption class="visually-hidden">Sesiones abiertas del usuario</caption>
            <thead>
                <tr><th scope="col">Dispositivo</th><th scope="col">Dónde</th><th scope="col">Conexión</th>
                    <th scope="col">Última actividad</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach ($sesiones as $sesion): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <?= e($sesion['dispositivo']) ?>
                            <?php if ($sesion['actual']): ?>
                                <span class="asx-etiqueta asx-etiqueta--verde ms-2">Este dispositivo</span>
                            <?php endif; ?>
                        </th>
                        <td class="text-muted small"><?= e($sesion['ciudad']) ?></td>
                        <td class="text-muted small"><?= e($sesion['ip']) ?></td>
                        <td class="text-muted small"><?= e(haceQue($sesion['cuando'])) ?></td>
                        <td class="text-end">
                            <?php if (!$sesion['actual']): ?>
                                <button class="btn btn-sm btn-outline-danger" type="button">Cerrar</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
