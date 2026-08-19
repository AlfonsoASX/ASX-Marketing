<?php
/** Pantalla de bloqueo: la sesión sigue viva, solo pide la contraseña. */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\colorAvatar;
use function Ctrl\e;
use function Ctrl\iniciales;

$usuario = Datos::usuario();
?>

<div class="text-center mb-4">
    <div class="asx-avatar asx-avatar--lg mx-auto mb-3" style="background:<?= e(colorAvatar($usuario['nombre'])) ?>">
        <?= e(iniciales($usuario['nombre'])) ?>
    </div>
    <h1><?= e($usuario['nombre']) ?></h1>
    <p>Tu sesión está bloqueada. Escribe tu contraseña para continuar.</p>
</div>

<form method="post" action="/bloqueo" novalidate>
    <div class="mb-4">
        <label class="form-label" for="contrasena">Contraseña</label>
        <input class="form-control" type="password" id="contrasena" name="contrasena"
               autocomplete="current-password" required autofocus>
    </div>
    <button class="btn btn-primary w-100 mb-3" type="submit">Desbloquear</button>
</form>

<p class="text-center mb-0"><a href="/salir">Entrar con otra cuenta</a></p>
