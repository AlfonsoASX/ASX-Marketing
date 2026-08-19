<?php
/**
 * Crear cuenta. Al registrarse se crea automáticamente una organización y el
 * usuario queda como Propietario (RF-002).
 */

declare(strict_types=1);

use function Ctrl\e;

$plan   = (string) ($consulta['plan'] ?? '');
$origen = (string) ($consulta['origen'] ?? 'directo');
?>

<h1>Crea tu cuenta gratis</h1>
<p>Sin tarjeta. En unos minutos tienes tu página publicada.</p>

<?php if ($plan !== ''): ?>
    <div class="alert alert-primary" role="alert">
        Vas a empezar con el plan <strong><?= e(ucfirst($plan)) ?></strong>.
        Puedes cambiarlo cuando quieras.
    </div>
<?php endif; ?>

<form method="post" action="/registro" novalidate>
    <?php /* Atribución del ciclo de crecimiento: sello, portal, referido… (E-7). */ ?>
    <input type="hidden" name="origen_adquisicion" value="<?= e($origen) ?>">
    <input type="hidden" name="plan" value="<?= e($plan) ?>">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="nombre">Tu nombre</label>
            <input class="form-control" type="text" id="nombre" name="nombre" autocomplete="given-name" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="apellidos">Tus apellidos</label>
            <input class="form-control" type="text" id="apellidos" name="apellidos" autocomplete="family-name" required>
        </div>
        <div class="col-12">
            <label class="form-label" for="negocio">Nombre de tu negocio</label>
            <input class="form-control" type="text" id="negocio" name="negocio" required
                   placeholder="Como lo conocen tus clientes">
            <p class="form-text">Puedes cambiarlo después. Así se va a llamar tu organización.</p>
        </div>
        <div class="col-12">
            <label class="form-label" for="correo">Correo</label>
            <input class="form-control" type="email" id="correo" name="correo" autocomplete="email" required>
        </div>
        <div class="col-12">
            <label class="form-label" for="contrasena">Contraseña</label>
            <input class="form-control" type="password" id="contrasena" name="contrasena"
                   autocomplete="new-password" minlength="8" required aria-describedby="ayuda-contrasena">
            <p class="form-text" id="ayuda-contrasena">Mínimo 8 caracteres. Mezcla letras y números.</p>
        </div>
    </div>

    <div class="form-check my-4">
        <input class="form-check-input" type="checkbox" id="terminos" name="terminos" value="1" required>
        <label class="form-check-label" for="terminos">
            Acepto los <a href="<?= e(CTRL_PORTAL) ?>/terminos" target="_blank" rel="noopener">términos</a>
            y el <a href="<?= e(CTRL_PORTAL) ?>/privacidad" target="_blank" rel="noopener">aviso de privacidad</a>.
        </label>
    </div>

    <button class="btn btn-primary w-100 mb-3" type="submit">Crear mi cuenta</button>
</form>

<div class="d-flex align-items-center gap-3 my-4">
    <hr class="flex-grow-1 m-0"><span class="text-muted small">o</span><hr class="flex-grow-1 m-0">
</div>

<button class="btn btn-outline-secondary w-100 mb-4" type="button">Registrarme con Google</button>

<p class="text-center mb-0">¿Ya tienes cuenta? <a href="/entrar">Entra aquí</a></p>
