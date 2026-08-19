<?php
/**
 * Empresas como objeto propio, con asociación muchos-a-muchos a contactos
 * y etiqueta de rol (RF-027).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\colorAvatar;
use function Ctrl\e;
use function Ctrl\iniciales;
use function Ctrl\pesosCortos;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Empresas',
    'apoyo'        => 'Una empresa puede tener varios contactos con papeles distintos: quien decide, quien opera y quien paga.',
    'miga'         => [['texto' => 'Contactos', 'ruta' => '/contactos'], ['texto' => 'Empresas', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nueva empresa</button>',
]); ?>

<div class="asx-panel">
    <div class="mb-3" style="max-width:380px">
        <label class="visually-hidden" for="buscarEmpresa">Buscar empresa</label>
        <input class="form-control" type="search" id="buscarEmpresa" data-filtro-tabla="empresas"
               placeholder="Nombre, sector o ciudad">
    </div>

    <div class="asx-tabla-marco">
        <table class="table table-hover align-middle mb-0" data-tabla="empresas">
            <caption class="visually-hidden">Empresas con sus contactos asociados y valor en el embudo</caption>
            <thead>
                <tr><th scope="col">Empresa</th><th scope="col">Sector</th><th scope="col">Ciudad</th>
                    <th scope="col" class="text-end">Contactos</th><th scope="col" class="text-end">Valor en embudo</th><th scope="col">RFC</th></tr>
            </thead>
            <tbody>
                <?php foreach (Datos::empresas() as $empresa): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <div class="d-flex align-items-center gap-2">
                                <span class="asx-avatar" style="background:<?= e(colorAvatar($empresa['nombre'])) ?>" aria-hidden="true">
                                    <?= e(iniciales($empresa['nombre'])) ?>
                                </span>
                                <span>
                                    <a href="/empresas/ficha?id=<?= e($empresa['id']) ?>" class="fw-bold text-decoration-none">
                                        <?= e($empresa['nombre']) ?>
                                    </a>
                                    <?php if ($empresa['sitio'] !== null): ?>
                                        <small class="d-block text-muted"><?= e($empresa['sitio']) ?></small>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </th>
                        <td class="text-muted"><?= e($empresa['sector']) ?></td>
                        <td class="text-muted"><?= e($empresa['ciudad']) ?></td>
                        <td class="text-end"><?= (int) $empresa['contactos'] ?></td>
                        <td class="text-end fw-bold"><?= e(pesosCortos($empresa['valor'])) ?></td>
                        <td class="text-muted small"><code><?= e($empresa['rfc']) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div hidden data-filtro-vacio="empresas" class="mt-3">
        <p class="text-center text-muted py-4 mb-0">Ninguna empresa coincide con lo que escribiste.</p>
    </div>
</div>
