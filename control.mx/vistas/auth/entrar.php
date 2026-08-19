<?php
/**
 * Entrar · Correo y contraseña, enlace mágico y Google, sobre Supabase Auth
 * (RF-001).
 */

declare(strict_types=1);

use function Ctrl\e;
?>

<h1>Entra a tu cuenta</h1>
<p>Tus páginas, tus contactos y tu embudo te están esperando.</p>

<form method="post" action="/entrar" novalidate>
    <div class="mb-3">
        <label class="form-label" for="correo">Correo</label>
        <input class="form-control" type="email" id="correo" name="correo"
               autocomplete="email" required placeholder="tu@correo.com" aria-describedby="e-correo">
        <p class="text-danger small mt-1 mb-0" id="e-correo" role="alert"></p>
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-baseline">
            <label class="form-label mb-0" for="contrasena">Contraseña</label>
            <a href="/recuperar" class="small">¿La olvidaste?</a>
        </div>
        <input class="form-control mt-2" type="password" id="contrasena" name="contrasena"
               autocomplete="current-password" required aria-describedby="e-contrasena">
        <p class="text-danger small mt-1 mb-0" id="e-contrasena" role="alert"></p>
    </div>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="recordar" name="recordar" value="1" checked>
        <label class="form-check-label" for="recordar">Mantener mi sesión abierta</label>
    </div>

    <button class="btn btn-primary w-100 mb-3" type="submit">Entrar</button>
</form>

<div class="d-flex align-items-center gap-3 my-4">
    <hr class="flex-grow-1 m-0">
    <span class="text-muted small">o</span>
    <hr class="flex-grow-1 m-0">
</div>

<div class="d-grid gap-2 mb-4">
    <button class="btn btn-outline-secondary" type="button">
        Entrar con Google
    </button>
    <button class="btn btn-outline-secondary" type="button">
        Mandarme un enlace para entrar sin contraseña
    </button>
</div>

<p class="text-center mb-0">
    ¿Todavía no tienes cuenta? <a href="/registro">Créala gratis</a>
</p>

<p class="text-center text-muted small mt-3 mb-0">
    ¿Buscabas el directorio de negocios? Está en
    <a href="<?= e(CTRL_PORTAL) ?>">asx.mx</a>
</p>
