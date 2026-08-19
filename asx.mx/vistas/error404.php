<?php
/**
 * 404 útil: buscador y categorías, nunca un callejón sin salida (RF-173).
 */

declare(strict_types=1);

use Asx\Datos;
use function Asx\e;
?>

<section class="seccion">
    <div class="contenedor">
        <div class="vacio" style="border-style:solid">
            <p style="font-size:3.4rem;font-weight:900;color:var(--brand);line-height:1;margin-bottom:8px">404</p>
            <h1 style="margin-bottom:10px">Esta dirección no existe en ASX</h1>
            <p>
                Puede que el enlace esté mal escrito o que el negocio haya cambiado su dirección.
                Busca por nombre o servicio y lo encuentras en un momento.
            </p>

            <form class="buscador" action="/buscar" method="get" role="search" style="margin:0 auto 22px">
                <label class="oculto-visual" for="q404">Buscar negocio o servicio</label>
                <input class="buscador__campo" type="search" id="q404" name="q"
                       placeholder="Dentista, plomero, taquiza…" enterkeyhint="search">
                <button class="boton" type="submit">Buscar</button>
            </form>

            <a class="boton boton--linea" href="/">Ir al inicio</a>
        </div>

        <h2 class="seccion__titulo" style="margin-top:44px">Explora por categoría</h2>
        <ul class="rejilla-cat" style="margin-top:18px">
            <?php foreach (array_slice(Datos::categoriasConNegocios(), 0, 12) as $categoria): ?>
                <li>
                    <a class="cat" href="/<?= e($categoria['slug']) ?>">
                        <img class="cat__icono" src="/img/categorias/<?= e($categoria['icono']) ?>.webp"
                             alt="" aria-hidden="true" width="44" height="44" loading="lazy" decoding="async">
                        <span>
                            <span class="cat__nombre"><?= e($categoria['nombre']) ?></span><br>
                            <span class="cat__meta"><?= $categoria['conteo'] ?> negocios</span>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
