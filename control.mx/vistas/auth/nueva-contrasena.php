<?php
/** Elegir contraseña nueva desde el enlace del correo (RF-005). */

declare(strict_types=1);
?>

<h1>Elige tu contraseña nueva</h1>
<p>Después de guardarla cerramos todas las sesiones abiertas en otros dispositivos.</p>

<form method="post" action="/nueva-contrasena" novalidate>
    <div class="mb-3">
        <label class="form-label" for="contrasena">Contraseña nueva</label>
        <input class="form-control" type="password" id="contrasena" name="contrasena"
               autocomplete="new-password" minlength="8" required aria-describedby="ayuda">
        <p class="form-text" id="ayuda">Mínimo 8 caracteres.</p>
    </div>

    <div class="mb-4">
        <label class="form-label" for="confirmar">Repítela</label>
        <input class="form-control" type="password" id="confirmar" name="confirmar"
               autocomplete="new-password" required>
    </div>

    <button class="btn btn-primary w-100" type="submit">Guardar contraseña</button>
</form>
