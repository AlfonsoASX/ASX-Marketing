<?php
/**
 * Presencia en el portal: categoría y ciudades de cobertura desde el catálogo
 * normalizado (RF-042).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Tu presencia en el directorio',
    'apoyo'        => 'Define en qué listados de asx.mx apareces. Ahí es donde te encuentra la gente que todavía no te conoce.',
    'miga'         => [['texto' => 'Mi empresa', 'ruta' => '/empresa'], ['texto' => 'Portal ASX', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="submit" form="formaPortal">Guardar</button>',
]); ?>

<?php $vista->parte('pestanas-empresa', ['activa' => 'portal']); ?>

<form id="formaPortal" method="post" action="/empresa/portal" novalidate>
    <div class="asx-rejilla-app">
        <div>
            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Tu dirección en el directorio</h2>
                <p class="asx-panel__apoyo">Así te van a encontrar. Puedes cambiarla, pero la anterior seguirá redirigiendo aquí.</p>

                <div class="input-group" style="max-width:520px">
                    <span class="input-group-text">asx.mx/@</span>
                    <label class="visually-hidden" for="slugNegocio">Tu dirección en el directorio</label>
                    <input class="form-control" type="text" id="slugNegocio" name="slug" value="agencia-enfoque"
                           pattern="[a-z0-9]+(-[a-z0-9]+)*" aria-describedby="ayudaSlug">
                    <button class="btn btn-outline-secondary" type="button">Comprobar</button>
                </div>
                <p class="form-text" id="ayudaSlug">
                    Solo minúsculas, números y guiones. Sin acentos ni espacios: los convertimos solos.
                </p>
                <p class="text-success small mb-0">Esta dirección está libre y es tuya.</p>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Tu categoría</h2>
                <p class="asx-panel__apoyo">Elige la que mejor describe lo que haces. Solo puedes estar en una.</p>

                <div class="asx-opciones-cat">
                    <?php foreach (Datos::categorias() as $i => $categoria): ?>
                        <label class="asx-opcion-cat">
                            <input type="radio" name="categoria" value="<?= e($categoria['slug']) ?>"
                                   <?= $categoria['slug'] === 'servicios-profesionales' ? 'checked' : '' ?> class="visually-hidden">
                            <img src="/img/categorias/<?= e($categoria['icono']) ?>.webp" alt="" aria-hidden="true"
                                 width="30" height="30" loading="lazy" decoding="async">
                            <span>
                                <span class="d-block fw-bold" style="font-size:.85rem"><?= e($categoria['nombre']) ?></span>
                                <small class="text-muted"><?= (int) $categoria['negocios'] ?> negocios</small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Ciudades donde atiendes</h2>
                <p class="asx-panel__apoyo">
                    Apareces en el listado de tu categoría en cada ciudad que marques. Marca solo donde
                    de verdad das servicio: la gente lo nota.
                </p>

                <div class="row g-2">
                    <?php foreach (Datos::ciudades() as $i => $ciudad): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="ciudad<?= $i ?>"
                                       name="ciudades[]" value="<?= e($ciudad['slug']) ?>" <?= $i < 3 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="ciudad<?= $i ?>">
                                    <?= e($ciudad['nombre']) ?>
                                    <small class="text-muted d-block"><?= e($ciudad['estado']) ?></small>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button class="btn btn-outline-secondary btn-sm mt-3" type="button">Buscar otra ciudad</button>
            </div>
        </div>

        <aside>
            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Dónde vas a aparecer</h2>
                <ul class="list-unstyled mb-0 small">
                    <li class="py-2 border-bottom">
                        <code class="d-block">asx.mx/@agencia-enfoque</code>
                        <span class="text-muted">Tu perfil completo</span>
                    </li>
                    <li class="py-2 border-bottom">
                        <code class="d-block">asx.mx/servicios-profesionales</code>
                        <span class="text-muted">Listado de tu categoría</span>
                    </li>
                    <li class="py-2 border-bottom">
                        <code class="d-block">asx.mx/servicios-profesionales/monterrey-nuevo-leon</code>
                        <span class="text-muted">Tu categoría en tu ciudad</span>
                    </li>
                    <li class="py-2">
                        <code class="d-block">asx.mx/servicios-profesionales/guadalajara-jalisco</code>
                        <span class="text-muted">Y en cada ciudad que marques</span>
                    </li>
                </ul>
            </div>

            <div class="asx-panel">
                <div class="alert alert-primary mb-0 py-2 px-3" role="note">
                    <strong>Una página por ciudad, no diez.</strong>
                    Una ciudad solo aparece en buscadores si tienes al menos una página publicada que la
                    cubra. Así el directorio se mantiene útil y no se llena de listados vacíos.
                </div>
            </div>
        </aside>
    </div>
</form>

<style>
.asx-opciones-cat { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 8px; }
.asx-opcion-cat {
    display: flex; align-items: center; gap: 10px;
    border: 2px solid var(--asx-linea); border-radius: 10px;
    padding: 10px; cursor: pointer; background: #fff; min-height: 58px;
}
.asx-opcion-cat:hover { border-color: var(--asx-acento); }
.asx-opcion-cat:has(input:checked) { border-color: var(--asx-marca); background: var(--asx-marca-suave); }
.asx-opcion-cat:has(input:focus-visible) { outline: 3px solid var(--asx-acento); outline-offset: 2px; }
</style>
