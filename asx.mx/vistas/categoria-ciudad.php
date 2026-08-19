<?php
/**
 * `/{categoria}/{ciudad}-{estado}` · Listado filtrado por ciudad.
 *
 * Sin al menos una landing que cubra el par, la página responde 200 con estado
 * vacío útil, va `noindex, follow` y queda fuera del sitemap (RF-171). Esa
 * regla la aplica el router; aquí solo se refleja en la interfaz.
 *
 * @var array<string,mixed>       $categoria
 * @var array<string,mixed>       $ciudad
 * @var list<array<string,mixed>> $landings
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use Asx\Datos;
use function Asx\e;

$negocios     = Datos::negociosDeCategoria($categoria['slug'], $ciudad['slug']);
$otrasCiudades = array_filter(
    Datos::ciudadesDeCategoria($categoria['slug']),
    static fn(array $c): bool => $c['slug'] !== $ciudad['slug']
);
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>

        <h1><?= e($categoria['nombre']) ?> en <?= e($ciudad['nombre']) ?></h1>
        <p style="color:var(--muted);margin-top:6px">
            <?= e($ciudad['estado']) ?> ·
            <?= count($negocios) ?> <?= count($negocios) === 1 ? 'negocio publicado' : 'negocios publicados' ?>
        </p>

        <div class="filtros" style="margin-top:14px">
            <a class="filtro" href="/<?= e($categoria['slug']) ?>">← Toda la categoría</a>
            <span class="filtro" aria-current="true"><?= e($ciudad['nombre']) ?></span>
        </div>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">
        <?php if ($negocios === []): ?>
            <?php /* Estado vacío útil, nunca una página en blanco (CT-05). */ ?>
            <div class="vacio">
                <h2>Aún no hay <?= e(mb_strtolower($categoria['nombre'])) ?> en <?= e($ciudad['nombre']) ?></h2>
                <p>
                    Nadie de este giro ha publicado todavía en <?= e($ciudad['etiqueta']) ?>. Si tienes un
                    negocio así, publicarlo hoy te deja como el primero y único de la lista.
                </p>
                <p>
                    <a class="boton" href="<?= e(ASX_CONTROL) ?>/registro?origen=ciudad-vacia">Publicar mi negocio gratis</a>
                    <a class="boton boton--linea" href="/<?= e($categoria['slug']) ?>">Ver otras ciudades</a>
                </p>
            </div>
        <?php else: ?>
            <div class="rejilla-negocios">
                <?php foreach ($negocios as $negocio): ?>
                    <?php $vista->parte('tarjeta-negocio', ['negocio' => $negocio]); ?>
                <?php endforeach; ?>
            </div>

            <?php if ($landings !== []): ?>
                <h2 class="seccion__titulo" style="margin-top:44px">Páginas publicadas en <?= e($ciudad['nombre']) ?></h2>
                <p class="seccion__intro">Ofertas y servicios concretos con precios y contacto directo.</p>
                <ul class="rejilla-negocios">
                    <?php foreach ($landings as $landing): ?>
                        <li class="negocio">
                            <h3 class="negocio__nombre">
                                <a href="/<?= e($landing['slug']) ?>"><?= e($landing['titulo_seo']) ?></a>
                            </h3>
                            <p class="negocio__lugar"><?= e($landing['negocio_datos']['nombre'] ?? '') ?></p>
                            <p class="negocio__texto"><?= e($landing['descripcion_seo']) ?></p>
                            <div class="negocio__pie">
                                <a class="boton boton--linea" href="/<?= e($landing['slug']) ?>">Ver página</a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($otrasCiudades !== []): ?>
            <h2 class="seccion__titulo" style="margin-top:44px">
                <?= e($categoria['nombre']) ?> en otras ciudades
            </h2>
            <ul class="chips" style="margin-top:14px">
                <?php foreach ($otrasCiudades as $otra): ?>
                    <li>
                        <a class="chip" href="/<?= e($categoria['slug']) ?>/<?= e($otra['slug']) ?>">
                            <?= e($otra['etiqueta']) ?> (<?= $otra['conteo'] ?>)
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>
