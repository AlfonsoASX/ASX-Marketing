<?php
/**
 * Catálogo de ciudades (RF-233). El slug es siempre
 * `{ciudad}-{estado-completo}`, incluso cuando ambos coinciden (RF-164).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Ciudades',
    'apoyo'        => 'El catálogo normalizado del directorio. Una ciudad solo existe como segundo segmento de una categoría, nunca sola.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '/admin'], ['texto' => 'Ciudades', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Agregar ciudad</button>',
]); ?>

<div class="asx-panel">
    <div class="row g-2 align-items-end mb-3">
        <div class="col-lg-4">
            <label class="form-label" for="ciudadBuscar">Buscar</label>
            <input class="form-control" type="search" id="ciudadBuscar" data-filtro-tabla="ciudades" placeholder="Ciudad o estado">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="ciudadEstado">Estado</label>
            <select class="form-select" id="ciudadEstado">
                <option>Todos los estados</option>
                <?php foreach (['Ciudad de México', 'Jalisco', 'Nuevo León', 'Querétaro', 'Yucatán', 'Puebla', 'Quintana Roo', 'Baja California', 'Guanajuato', 'Coahuila'] as $estado): ?>
                    <option><?= e($estado) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <p class="text-muted small mb-3">
        El catálogo completo tiene 2,478 ciudades. Aquí se muestran las que ya tienen negocios publicados.
    </p>

    <div class="asx-tabla-marco">
        <table class="table table-hover align-middle mb-0" data-tabla="ciudades">
            <caption class="visually-hidden">Ciudades del catálogo con negocios publicados</caption>
            <thead>
                <tr><th scope="col">Ciudad</th><th scope="col">Estado</th><th scope="col">Dirección</th>
                    <th scope="col" class="text-end">Negocios</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach (Datos::ciudades() as $ciudad): ?>
                    <tr>
                        <th scope="row" class="fw-normal"><?= e($ciudad['nombre']) ?></th>
                        <td class="text-muted"><?= e($ciudad['estado']) ?></td>
                        <td><code style="font-size:.78rem"><?= e($ciudad['slug']) ?></code></td>
                        <td class="text-end fw-bold"><?= (int) $ciudad['negocios'] ?></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary" type="button">Editar</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div hidden data-filtro-vacio="ciudades" class="mt-3">
        <p class="text-center text-muted py-4 mb-0">Ninguna ciudad coincide.</p>
    </div>
</div>

<div class="asx-panel">
    <div class="alert alert-primary mb-0" role="note">
        <strong>Siempre ciudad y estado juntos.</strong>
        La dirección incluye el estado completo aunque parezca redundante
        (<code>aguascalientes-aguascalientes</code>). Es lo que evita que dos ciudades homónimas de estados
        distintos peleen por la misma dirección.
    </div>
</div>
