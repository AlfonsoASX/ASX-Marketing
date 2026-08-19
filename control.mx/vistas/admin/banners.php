<?php
/**
 * Banners del portal (RF-172, RF-234): imagen por dispositivo, alt, destino,
 * vigencia, orden, e impresiones y clics contados por separado.
 *
 * Cuando no hay banner NO se reserva hueco: la portada no salta (CLS 0).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\numero;
use function Ctrl\porcentaje;

$banners = [
    ['titulo' => 'Tu negocio en Google desde el primer día', 'ubicacion' => 'Portada',   'desde' => '2026-08-01', 'hasta' => '2026-09-30', 'impresiones' => 184200, 'clics' => 3684, 'estado' => 'activo'],
    ['titulo' => 'Distribuidora Regia · mayoreo',            'ubicacion' => 'Proveedores','desde' => '2026-08-14', 'hasta' => '2026-09-14', 'impresiones' => 12400,  'clics' => 298,  'estado' => 'activo'],
    ['titulo' => 'Promoción de temporada',                   'ubicacion' => 'Portada',   'desde' => '2026-06-01', 'hasta' => '2026-07-31', 'impresiones' => 142800, 'clics' => 2140, 'estado' => 'terminado'],
    ['titulo' => 'Campaña de septiembre',                    'ubicacion' => 'Portada',   'desde' => '2026-09-01', 'hasta' => '2026-09-30', 'impresiones' => 0,      'clics' => 0,    'estado' => 'programado'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Banners del portal',
    'apoyo'        => 'Espacios publicitarios en la portada y en las páginas de categoría del directorio.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '/admin'], ['texto' => 'Banners', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nuevo banner</button>',
]); ?>

<div class="asx-panel">
    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Banners con su vigencia y resultados</caption>
            <thead>
                <tr><th scope="col">Banner</th><th scope="col">Dónde</th><th scope="col">Vigencia</th>
                    <th scope="col" class="text-end">Se mostró</th><th scope="col" class="text-end">Clics</th>
                    <th scope="col" class="text-end">Efectividad</th><th scope="col">Estado</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach ($banners as $banner): ?>
                    <tr>
                        <th scope="row" class="fw-normal"><?= e($banner['titulo']) ?></th>
                        <td class="text-muted small"><?= e($banner['ubicacion']) ?></td>
                        <td class="text-muted small"><?= e($banner['desde']) ?> → <?= e($banner['hasta']) ?></td>
                        <td class="text-end"><?= e(numero($banner['impresiones'])) ?></td>
                        <td class="text-end fw-bold"><?= e(numero($banner['clics'])) ?></td>
                        <td class="text-end">
                            <?= $banner['impresiones'] > 0 ? e(porcentaje($banner['clics'] / $banner['impresiones'] * 100, 2)) : '—' ?>
                        </td>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--<?= $banner['estado'] === 'activo' ? 'verde' : ($banner['estado'] === 'programado' ? 'ambar' : 'gris') ?>">
                                <?= e(ucfirst($banner['estado'])) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary" type="button">Editar</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Nuevo banner</h2>

        <form class="row g-3" method="post" action="/admin/banners" novalidate>
            <div class="col-12">
                <label class="form-label" for="banTitulo">Título</label>
                <input class="form-control" type="text" id="banTitulo">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="banUbicacion">Dónde aparece</label>
                <select class="form-select" id="banUbicacion">
                    <option>Portada</option>
                    <option>Todas las categorías</option>
                    <option>Una categoría específica</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="banOrden">Orden</label>
                <input class="form-control" type="number" id="banOrden" value="1" min="1">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="banDesde">Desde</label>
                <input class="form-control" type="date" id="banDesde">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="banHasta">Hasta</label>
                <input class="form-control" type="date" id="banHasta">
            </div>
            <div class="col-12">
                <label class="form-label" for="banDestino">A dónde lleva</label>
                <input class="form-control" type="url" id="banDestino" placeholder="https://">
            </div>
            <div class="col-12">
                <label class="form-label" for="banAlt">Descripción de la imagen</label>
                <input class="form-control" type="text" id="banAlt" aria-describedby="ayudaAlt">
                <p class="form-text mb-0" id="ayudaAlt">
                    Obligatoria: es lo que leen las personas con discapacidad visual.
                </p>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="banEscritorio">Imagen para computadora</label>
                <input class="form-control" type="file" id="banEscritorio" accept="image/*">
                <p class="form-text mb-0">1200 × 300 px</p>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="banMovil">Imagen para celular</label>
                <input class="form-control" type="file" id="banMovil" accept="image/*">
                <p class="form-text mb-0">720 × 400 px</p>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Crear banner</button>
            </div>
        </form>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Reglas de los banners</h2>
        <ul class="list-unstyled mb-0 small">
            <li class="d-flex gap-2 py-2 border-bottom">
                <span class="text-success" aria-hidden="true">✓</span>
                <span><strong>Sin banner no se reserva hueco.</strong> La portada nunca «salta» al cargar.</span>
            </li>
            <li class="d-flex gap-2 py-2 border-bottom">
                <span class="text-success" aria-hidden="true">✓</span>
                <span>El destino se valida: solo dominios seguros y sin redirecciones encadenadas.</span>
            </li>
            <li class="d-flex gap-2 py-2 border-bottom">
                <span class="text-success" aria-hidden="true">✓</span>
                <span>Impresiones y clics se cuentan por separado, sin inflar con recargas.</span>
            </li>
            <li class="d-flex gap-2 py-2 border-bottom">
                <span class="text-success" aria-hidden="true">✓</span>
                <span>Las imágenes se comprimen y se sirven en el formato que soporte cada navegador.</span>
            </li>
            <li class="d-flex gap-2 py-2">
                <span class="text-success" aria-hidden="true">✓</span>
                <span>Máximo un banner visible por página: el portal no es una valla publicitaria.</span>
            </li>
        </ul>
    </div>
</div>
