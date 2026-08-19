<?php
/**
 * Organizaciones de la plataforma: plan, consumo, última actividad y
 * suspensión con confirmación (RF-231).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;
use function Ctrl\numero;
use function Ctrl\pesos;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Organizaciones',
    'apoyo'        => 'Todas las cuentas de la plataforma con su plan, su consumo y su actividad.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '/admin'], ['texto' => 'Organizaciones', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-outline-secondary" type="button">Exportar CSV</button>',
]); ?>

<div class="asx-panel">
    <div class="row g-2 align-items-end mb-3">
        <div class="col-lg-4">
            <label class="form-label" for="orgBuscar">Buscar</label>
            <input class="form-control" type="search" id="orgBuscar" data-filtro-tabla="orgs" placeholder="Nombre de la organización">
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="orgPlan">Plan</label>
            <select class="form-select" id="orgPlan">
                <option>Todos</option><option>Gratis</option><option>Emprende</option><option>Crece</option><option>Agencia</option>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="orgEstado">Estado</label>
            <select class="form-select" id="orgEstado">
                <option>Todos</option><option>Activa</option><option>En revisión</option><option>Suspendida</option>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="orgOrigen">Cómo llegó</label>
            <select class="form-select" id="orgOrigen">
                <option>Todos</option><option>Sello</option><option>Portal</option>
                <option>Referido</option><option>Directo</option><option>Pauta</option>
            </select>
        </div>
    </div>

    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0" data-tabla="orgs">
            <caption class="visually-hidden">Organizaciones de la plataforma con su consumo</caption>
            <thead>
                <tr><th scope="col">Organización</th><th scope="col">Plan</th>
                    <th scope="col" class="text-end">Páginas</th><th scope="col" class="text-end">Contactos</th>
                    <th scope="col" class="text-end">Leads 30 d</th><th scope="col" class="text-end">Créditos</th>
                    <th scope="col" class="text-end">Ingreso</th><th scope="col">Cómo llegó</th>
                    <th scope="col">Actividad</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach (Datos::orgsAdmin() as $org): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <strong style="font-size:.92rem"><?= e($org['nombre']) ?></strong>
                            <?php if ($org['estado'] === 'suspendida'): ?>
                                <span class="asx-etiqueta asx-etiqueta--roja d-block mt-1">Suspendida</span>
                            <?php elseif ($org['estado'] === 'revision'): ?>
                                <span class="asx-etiqueta asx-etiqueta--ambar d-block mt-1">En revisión</span>
                            <?php endif; ?>
                        </th>
                        <td><span class="asx-etiqueta asx-etiqueta--gris"><?= e($org['plan']) ?></span></td>
                        <td class="text-end"><?= (int) $org['landings'] ?></td>
                        <td class="text-end"><?= e(numero($org['contactos'])) ?></td>
                        <td class="text-end fw-bold"><?= (int) $org['leads30'] ?></td>
                        <td class="text-end"><?= (int) $org['creditos'] ?></td>
                        <td class="text-end"><?= $org['mrr'] > 0 ? e(pesos($org['mrr'])) : '—' ?></td>
                        <td class="text-muted small"><?= e(ucfirst($org['origen'])) ?></td>
                        <td class="text-muted small"><?= e(haceQue($org['ultima'])) ?></td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false" aria-label="Acciones para <?= e($org['nombre']) ?>">⋯</button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item" type="button">Ver detalle</button></li>
                                    <li><a class="dropdown-item" href="/admin/suplantacion">Entrar como soporte</a></li>
                                    <li><button class="dropdown-item" type="button">Cambiar plan</button></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <?php if ($org['estado'] !== 'suspendida'): ?>
                                        <li>
                                            <button class="dropdown-item text-danger" type="button"
                                                    data-confirmar="Al suspender «<?= e($org['nombre']) ?>» sus páginas responderán como retiradas, saldrán del sitemap y su contenido se conservará 90 días. ¿Continuar?">
                                                Suspender
                                            </button>
                                        </li>
                                    <?php else: ?>
                                        <li><button class="dropdown-item text-success" type="button">Reactivar</button></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div hidden data-filtro-vacio="orgs" class="mt-3">
        <p class="text-center text-muted py-4 mb-0">Ninguna organización coincide.</p>
    </div>
</div>
