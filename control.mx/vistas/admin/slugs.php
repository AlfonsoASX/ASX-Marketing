<?php
/**
 * Direcciones reservadas del portal (RF-233, 12.3). Agregar una reservada
 * valida que no esté en uso.
 *
 * El espacio raíz lo gobierna la tabla-registro `portal.root_slug` con clave
 * primaria: dos publicaciones simultáneas del mismo slug no pueden ganar las
 * dos, por diseño y no por suerte (D-07).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;

$redirecciones = [
    ['anterior' => 'dental-sonrisa',       'destino' => 'clinica-dental-sonrisa', 'creada' => '2026-06-14'],
    ['anterior' => 'reparacion-celulares', 'destino' => 'metricool',              'creada' => '2026-07-02'],
    ['anterior' => 'taquizas-monterrey',   'destino' => 'taquiza-el-fogon',       'creada' => '2026-08-09'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Direcciones del portal',
    'apoyo'        => 'Qué palabras están reservadas, cuáles están ocupadas y qué redirecciones existen.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '/admin'], ['texto' => 'Direcciones', 'ruta' => '']],
]); ?>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Palabras reservadas</h2>
        <p class="asx-panel__apoyo">
            Ninguna organización puede ocupar estas direcciones. Al agregar una nueva verificamos que no
            esté ya en uso por alguien.
        </p>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <?php foreach (Datos::slugsReservados() as $slug): ?>
                <span class="asx-etiqueta asx-etiqueta--gris"><?= e($slug) ?></span>
            <?php endforeach; ?>
        </div>

        <div class="input-group" style="max-width:420px">
            <label class="visually-hidden" for="nuevoReservado">Nueva palabra reservada</label>
            <input class="form-control" type="text" id="nuevoReservado" placeholder="nueva-palabra">
            <button class="btn btn-outline-secondary" type="button">Reservar</button>
        </div>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Cómo se reparte el espacio raíz</h2>
        <p class="asx-panel__apoyo">
            Categorías y páginas comparten el mismo espacio, y una tabla con clave única decide quién se
            queda con cada dirección.
        </p>

        <ul class="list-unstyled mb-0 small">
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Reservadas</span><strong><?= count(Datos::slugsReservados()) ?></strong>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Categorías</span><strong>22</strong>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Páginas publicadas</span><strong>342</strong>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Redirecciones</span><strong><?= count($redirecciones) ?></strong>
            </li>
            <li class="d-flex justify-content-between py-2">
                <span>Perfiles (espacio @, independiente)</span><strong>118</strong>
            </li>
        </ul>
    </div>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Redirecciones activas</h2>
    <p class="asx-panel__apoyo">
        Cuando alguien cambia la dirección de una página publicada, la anterior redirige permanentemente a
        la nueva. La cadena nunca pasa de un salto: si A llevaba a B y B cambia a C, actualizamos A para
        que apunte directo a C.
    </p>

    <div class="asx-tabla-marco">
        <table class="table align-middle mb-0">
            <caption class="visually-hidden">Redirecciones permanentes entre direcciones</caption>
            <thead><tr><th scope="col">Dirección anterior</th><th scope="col">Lleva a</th><th scope="col">Desde</th><th scope="col" class="text-end"></th></tr></thead>
            <tbody>
                <?php foreach ($redirecciones as $redireccion): ?>
                    <tr>
                        <th scope="row" class="fw-normal"><code>/<?= e($redireccion['anterior']) ?></code></th>
                        <td><code>/<?= e($redireccion['destino']) ?></code></td>
                        <td class="text-muted small"><?= e($redireccion['creada']) ?></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-danger" type="button"
                                    data-confirmar="Al eliminar la redirección, /<?= e($redireccion['anterior']) ?> responderá como no encontrada y se perderá el posicionamiento acumulado. ¿Continuar?">
                                Eliminar
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Direcciones liberadas</h2>
    <p class="asx-panel__apoyo mb-0">
        Cuando una organización se da de baja, su dirección queda apartada 180 días para que pueda
        recuperarla si regresa. Después vuelve a estar disponible para cualquiera.
    </p>
</div>
