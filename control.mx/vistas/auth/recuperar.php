<?php
/** Recuperación de contraseña (RF-005). */

declare(strict_types=1);
?>

<h1>Recupera tu contraseña</h1>
<p>Escribe tu correo y te mandamos un enlace para elegir una nueva.</p>

<form method="post" action="/recuperar" novalidate>
    <div class="mb-4">
        <label class="form-label" for="correo">Correo de tu cuenta</label>
        <input class="form-control" type="email" id="correo" name="correo" autocomplete="email" required>
    </div>
    <button class="btn btn-primary w-100 mb-3" type="submit">Mandarme el enlace</button>
</form>

<div class="alert alert-light border" role="note">
    <strong>Por seguridad</strong>, siempre decimos que el correo se envió, exista o no la cuenta.
    Revisa también tu carpeta de correo no deseado.
</div>

<p class="text-center mb-0"><a href="/entrar">Volver a entrar</a></p>
