<?php
/**
 * Verificación en dos pasos con TOTP. Opcional para todos, OBLIGATORIA para el
 * Administrador ASX (RF-007).
 */

declare(strict_types=1);
?>

<h1>Verificación en dos pasos</h1>
<p>Escribe el código de 6 dígitos que muestra tu aplicación de autenticación.</p>

<form method="post" action="/verificacion" novalidate>
    <fieldset class="mb-4">
        <legend class="form-label">Código de verificación</legend>
        <div class="d-flex gap-2" role="group" aria-label="Seis dígitos del código">
            <?php for ($i = 1; $i <= 6; $i++): ?>
                <input class="form-control text-center fs-4 fw-bold" style="padding:12px 0"
                       type="text" inputmode="numeric" pattern="[0-9]" maxlength="1"
                       name="d<?= $i ?>" aria-label="Dígito <?= $i ?>" autocomplete="one-time-code">
            <?php endfor; ?>
        </div>
    </fieldset>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="confiar" name="confiar" value="1">
        <label class="form-check-label" for="confiar">Confiar en este dispositivo por 30 días</label>
    </div>

    <button class="btn btn-primary w-100 mb-3" type="submit">Verificar</button>
</form>

<p class="text-center mb-0">
    <a href="#">Usar un código de respaldo</a> · <a href="/entrar">Cancelar</a>
</p>
