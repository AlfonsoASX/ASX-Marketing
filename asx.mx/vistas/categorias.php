<?php
/**
 * `/categorias` · Índice completo del directorio. Ruta estática reservada.
 *
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use Asx\Datos;
use function Asx\e;

$categorias = Datos::categorias();
$conConteo  = [];
foreach ($categorias as $categoria) {
    $categoria['conteo'] = count(Datos::negociosDeCategoria($categoria['slug']));
    $conConteo[] = $categoria;
}
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>
        <h1>Las <?= count($categorias) ?> categorías de ASX</h1>
        <p class="seccion__intro" style="margin-bottom:0">
            Cada categoría agrupa negocios reales con página publicada. Entra a la que te interese y
            filtra por tu ciudad.
        </p>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">
        <div style="max-width:460px;margin-bottom:26px">
            <label class="oculto-visual" for="filtro-cat">Filtrar categorías por nombre</label>
            <input class="campo" type="search" id="filtro-cat" data-filtro-categorias
                   placeholder="Escribe para filtrar: salud, taller, mascotas…" autocomplete="off">
        </div>

        <ul class="rejilla-negocios">
            <?php foreach ($conConteo as $categoria): ?>
                <li data-categoria-nombre="<?= e($categoria['nombre'] . ' ' . $categoria['resumen'] . ' ' . implode(' ', $categoria['ejemplos'])) ?>">
                    <a class="negocio" href="/<?= e($categoria['slug']) ?>" style="height:100%">
                        <span class="negocio__cabeza">
                            <img class="negocio__icono"
                                 src="/img/categorias/<?= e($categoria['icono']) ?>.webp"
                                 alt="" aria-hidden="true" loading="lazy" decoding="async"
                                 width="46" height="46">
                            <span>
                                <span class="negocio__nombre" style="display:block"><?= e($categoria['nombre']) ?></span>
                                <span class="negocio__lugar">
                                    <?= $categoria['conteo'] ?> <?= $categoria['conteo'] === 1 ? 'negocio publicado' : 'negocios publicados' ?>
                                </span>
                            </span>
                        </span>
                        <span class="negocio__texto"><?= e($categoria['resumen']) ?></span>
                        <span class="chips">
                            <?php foreach (array_slice($categoria['ejemplos'], 0, 3) as $ejemplo): ?>
                                <span class="chip"><?= e($ejemplo) ?></span>
                            <?php endforeach; ?>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="vacio" hidden data-filtro-vacio style="margin-top:20px">
            <h2>Ninguna categoría coincide</h2>
            <p>Prueba con otra palabra, o busca directamente el negocio por nombre o servicio.</p>
            <a class="boton" href="/buscar">Ir al buscador</a>
        </div>
    </div>
</section>
