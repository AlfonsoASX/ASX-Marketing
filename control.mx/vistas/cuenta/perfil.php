<?php
/**
 * Perfil del usuario. El cambio de correo se verifica en AMBOS buzones
 * (RF-005).
 *
 * @var \Ctrl\Vista $vista
 * @var array<string,mixed> $usuario
 */

declare(strict_types=1);

use function Ctrl\colorAvatar;
use function Ctrl\e;
use function Ctrl\iniciales;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Mi perfil',
    'apoyo'        => 'Tus datos personales. Son distintos de los de tu empresa, que viven en la ficha de empresa.',
    'miga'         => [['texto' => 'Mi perfil', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="submit" form="formaPerfil">Guardar</button>',
]); ?>

<?php $vista->parte('pestanas-cuenta', ['activa' => 'perfil']); ?>

<form id="formaPerfil" method="post" action="/cuenta" novalidate>
    <div class="asx-rejilla-app">
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Tus datos</h2>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="perfilNombre">Nombre</label>
                    <input class="form-control" type="text" id="perfilNombre" value="Karla" autocomplete="given-name">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="perfilApellidos">Apellidos</label>
                    <input class="form-control" type="text" id="perfilApellidos" value="Domínguez" autocomplete="family-name">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="perfilPuesto">Puesto</label>
                    <input class="form-control" type="text" id="perfilPuesto" value="Directora">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="perfilTelefono">Teléfono</label>
                    <input class="form-control" type="tel" id="perfilTelefono" value="81 2345 6789" autocomplete="tel">
                </div>
                <div class="col-12">
                    <label class="form-label" for="perfilCorreo">Correo</label>
                    <div class="input-group">
                        <input class="form-control" type="email" id="perfilCorreo" value="<?= e($usuario['correo']) ?>"
                               autocomplete="email" aria-describedby="ayudaCorreo">
                        <button class="btn btn-outline-secondary" type="button">Cambiar</button>
                    </div>
                    <p class="form-text" id="ayudaCorreo">
                        Al cambiarlo mandamos un enlace de confirmación al correo actual y al nuevo. Hasta
                        que confirmes en los dos, sigue funcionando el actual.
                    </p>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="perfilIdioma">Idioma</label>
                    <select class="form-select" id="perfilIdioma">
                        <option>Español de México</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="perfilZona">Zona horaria</label>
                    <select class="form-select" id="perfilZona">
                        <option>Centro (Ciudad de México)</option>
                        <option>Pacífico (Tijuana)</option>
                        <option>Montaña (Chihuahua)</option>
                        <option>Sureste (Cancún)</option>
                    </select>
                </div>
            </div>
        </div>

        <aside>
            <div class="asx-panel text-center">
                <span class="asx-avatar asx-avatar--lg mx-auto mb-3" style="background:<?= e(colorAvatar($usuario['nombre'])) ?>" aria-hidden="true">
                    <?= e(iniciales($usuario['nombre'])) ?>
                </span>
                <p class="text-muted small mb-3">Tu foto aparece en la bitácora y junto a tus notas.</p>
                <button class="btn btn-outline-secondary btn-sm w-100" type="button">Subir foto</button>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Tu acceso</h2>
                <dl class="mb-0 small">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <dt class="fw-normal text-muted">Rol</dt><dd class="mb-0"><?= e(ucfirst($usuario['rol'])) ?></dd>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <dt class="fw-normal text-muted">Organizaciones</dt><dd class="mb-0">5</dd>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <dt class="fw-normal text-muted">Cuenta creada</dt><dd class="mb-0">14 feb 2026</dd>
                    </div>
                </dl>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Tus datos son tuyos</h2>
                <p class="asx-panel__apoyo mb-3">
                    Puedes descargar todo lo que hay en esta organización en cualquier momento, sin pedirlo
                    por correo ni esperar.
                </p>
                <button class="btn btn-outline-secondary btn-sm w-100" type="button">Descargar todos mis datos</button>
            </div>
        </aside>
    </div>
</form>
