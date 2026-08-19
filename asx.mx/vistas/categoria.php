<?php
/**
 * `/{categoria}` · Listado paginado de una categoría (RF-169).
 *
 * 24 elementos por página, canonical propio por página y filtro por ciudad.
 * El texto introductorio es único por categoría: es lo que separa esta página
 * del contenido delgado que degradaría el SEO del portal.
 *
 * @var array<string,mixed> $categoria
 * @var array<string,mixed> $consulta
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use Asx\Datos;
use function Asx\e;

const POR_PAGINA = 24;

$negocios = Datos::negociosDeCategoria($categoria['slug']);
$ciudades = Datos::ciudadesDeCategoria($categoria['slug']);

$total   = count($negocios);
$paginas = max(1, (int) ceil($total / POR_PAGINA));
$pagina  = min($paginas, max(1, (int) ($consulta['pagina'] ?? 1)));
$visibles = array_slice($negocios, ($pagina - 1) * POR_PAGINA, POR_PAGINA);
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>

        <div style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap">
            <img src="/img/categorias/<?= e($categoria['icono']) ?>.webp"
                 alt="" aria-hidden="true" width="64" height="64" fetchpriority="high" decoding="async"
                 style="width:64px;height:64px;border-radius:14px;background:var(--surface);padding:10px">
            <div style="flex:1;min-width:260px">
                <h1><?= e($categoria['nombre']) ?></h1>
                <p style="color:var(--muted);margin-top:6px">
                    <?= $total ?> <?= $total === 1 ? 'negocio publicado' : 'negocios publicados' ?>
                    en <?= count($ciudades) ?> <?= count($ciudades) === 1 ? 'ciudad' : 'ciudades' ?>
                </p>
            </div>
        </div>

        <p class="seccion__intro" style="margin:16px 0 0"><?= e($categoria['intro']) ?></p>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">

        <?php if ($ciudades !== []): ?>
            <h2 style="font-size:1rem;margin-bottom:10px">Filtrar por ciudad</h2>
            <div class="filtros" style="margin-bottom:18px">
                <span class="filtro" aria-current="true">Todas <span class="filtro__conteo"><?= $total ?></span></span>
                <?php foreach (array_slice($ciudades, 0, 14) as $ciudad): ?>
                    <a class="filtro" href="/<?= e($categoria['slug']) ?>/<?= e($ciudad['slug']) ?>">
                        <?= e($ciudad['nombre']) ?> <span class="filtro__conteo"><?= $ciudad['conteo'] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($visibles === []): ?>
            <div class="vacio">
                <h2>Todavía no hay negocios en <?= e($categoria['nombre']) ?></h2>
                <p>
                    Esta categoría está abierta y esperando al primero. Si tu negocio es de este giro,
                    publícalo gratis y serás el primero que la gente encuentre aquí.
                </p>
                <a class="boton" href="<?= e(ASX_CONTROL) ?>/registro?origen=categoria-vacia">Publicar mi negocio gratis</a>
            </div>
        <?php else: ?>
            <div class="rejilla-negocios">
                <?php foreach ($visibles as $negocio): ?>
                    <?php $vista->parte('tarjeta-negocio', ['negocio' => $negocio]); ?>
                <?php endforeach; ?>
            </div>

            <?php if ($paginas > 1): ?>
                <nav class="paginacion" aria-label="Paginación de resultados">
                    <?php if ($pagina > 1): ?>
                        <a href="/<?= e($categoria['slug']) ?><?= $pagina - 1 > 1 ? '?pagina=' . ($pagina - 1) : '' ?>" rel="prev">Anterior</a>
                    <?php else: ?>
                        <span class="inactivo">Anterior</span>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $paginas; $p++): ?>
                        <?php if ($p === $pagina): ?>
                            <span aria-current="page"><?= $p ?></span>
                        <?php else: ?>
                            <a href="/<?= e($categoria['slug']) ?><?= $p > 1 ? '?pagina=' . $p : '' ?>"><?= $p ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($pagina < $paginas): ?>
                        <a href="/<?= e($categoria['slug']) ?>?pagina=<?= $pagina + 1 ?>" rel="next">Siguiente</a>
                    <?php else: ?>
                        <span class="inactivo">Siguiente</span>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<section class="seccion seccion--suave">
    <div class="contenedor">
        <h2 class="seccion__titulo">Qué encuentras en <?= e($categoria['nombre']) ?></h2>
        <ul class="chips" style="margin-top:16px">
            <?php foreach ($categoria['ejemplos'] as $ejemplo): ?>
                <li class="chip"><?= e($ejemplo) ?></li>
            <?php endforeach; ?>
        </ul>

        <?php if ($ciudades !== []): ?>
            <h2 class="seccion__titulo" style="margin-top:34px">Ciudades con <?= e(mb_strtolower($categoria['nombre'])) ?></h2>
            <ul class="chips" style="margin-top:16px">
                <?php foreach ($ciudades as $ciudad): ?>
                    <li><a class="chip" href="/<?= e($categoria['slug']) ?>/<?= e($ciudad['slug']) ?>"><?= e($ciudad['etiqueta']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>
