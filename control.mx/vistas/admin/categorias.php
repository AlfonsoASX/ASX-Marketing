<?php
/**
 * Categorías del portal (RF-233). El catálogo es plano, con `padre_id`
 * reservado para la jerarquía futura.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Categorías del portal',
    'apoyo'        => 'Las categorías del directorio, su ícono y su texto introductorio. Ese texto es lo que separa una página útil de una página vacía a ojos de Google.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '/admin'], ['texto' => 'Categorías', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nueva categoría</button>',
]); ?>

<div class="asx-panel">
    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Categorías del portal con su ícono y número de negocios</caption>
            <thead>
                <tr><th scope="col">Orden</th><th scope="col">Ícono</th><th scope="col">Nombre</th>
                    <th scope="col">Dirección</th><th scope="col" class="text-end">Negocios</th>
                    <th scope="col">Texto introductorio</th><th scope="col">Estado</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach (Datos::categorias() as $i => $categoria): ?>
                    <tr>
                        <td class="text-muted" aria-hidden="true">⠿ <?= $i + 1 ?></td>
                        <td>
                            <img src="/img/categorias/<?= e($categoria['icono']) ?>.webp" alt=""
                                 aria-hidden="true" width="32" height="32" loading="lazy" decoding="async"
                                 style="border-radius:8px;background:var(--asx-marca-suave);padding:4px">
                        </td>
                        <th scope="row" class="fw-normal"><?= e($categoria['nombre']) ?></th>
                        <td><code style="font-size:.78rem">/<?= e($categoria['slug']) ?></code></td>
                        <td class="text-end fw-bold"><?= (int) $categoria['negocios'] ?></td>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--verde">Único</span>
                        </td>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--verde">Activa</span>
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

<div class="asx-panel">
    <div class="alert alert-primary mb-0" role="note">
        <strong>Por qué cada categoría necesita su propio texto.</strong>
        Una página de categoría sin texto único es contenido delgado: Google la ignora y arrastra la
        autoridad del dominio hacia abajo. Por eso ninguna categoría se publica sin su introducción escrita
        a mano, y una página de categoría + ciudad solo se indexa cuando hay al menos una página real que
        la cubra.
    </div>
</div>
