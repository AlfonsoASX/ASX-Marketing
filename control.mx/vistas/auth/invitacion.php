<?php
/**
 * Aceptar invitación al equipo: rol asignado, caducidad de 7 días y un solo
 * uso (RF-004).
 */

declare(strict_types=1);

use function Ctrl\e;
?>

<h1>Te invitaron a Agencia Enfoque</h1>
<p>Karla Domínguez quiere que trabajes con ella en ASX.</p>

<div class="asx-panel mb-4">
    <div class="d-flex justify-content-between py-2 border-bottom">
        <span class="text-muted">Organización</span><strong>Agencia Enfoque</strong>
    </div>
    <div class="d-flex justify-content-between py-2 border-bottom">
        <span class="text-muted">Tu rol</span><strong>Comercial</strong>
    </div>
    <div class="d-flex justify-content-between py-2 border-bottom">
        <span class="text-muted">Podrás</span>
        <span class="text-end" style="max-width:220px">Contactos, embudo, ligas rastreadas, tareas y notas</span>
    </div>
    <div class="d-flex justify-content-between py-2">
        <span class="text-muted">La invitación vence</span><strong>en 6 días</strong>
    </div>
</div>

<form method="post" action="/invitacion" novalidate>
    <div class="mb-3">
        <label class="form-label" for="nombre">Tu nombre</label>
        <input class="form-control" type="text" id="nombre" name="nombre" autocomplete="name" required>
    </div>
    <div class="mb-4">
        <label class="form-label" for="contrasena">Elige tu contraseña</label>
        <input class="form-control" type="password" id="contrasena" name="contrasena"
               autocomplete="new-password" minlength="8" required>
    </div>

    <button class="btn btn-primary w-100 mb-2" type="submit">Aceptar y entrar</button>
    <button class="btn btn-link w-100 text-muted" type="button">Rechazar la invitación</button>
</form>

<p class="text-center text-muted small mb-0">
    Al aceptar aceptas los <a href="<?= e(CTRL_PORTAL) ?>/terminos">términos del servicio</a>.
</p>
