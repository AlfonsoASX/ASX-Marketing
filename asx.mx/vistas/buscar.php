<?php
/**
 * `/buscar` · Buscador interno del portal (RF-173). Ruta reservada `noindex`.
 *
 * @var array<string,mixed> $consulta
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use Asx\Datos;
use function Asx\e;

$termino      = trim((string) ($consulta['q'] ?? ''));
$catFiltro    = (string) ($consulta['categoria'] ?? '');
$ciudadFiltro = (string) ($consulta['ciudad'] ?? '');
$buscando     = $termino !== '' || $catFiltro !== '' || $ciudadFiltro !== '';
$resultados   = $buscando ? Datos::buscar($termino, $catFiltro, $ciudadFiltro) : [];
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>
        <h1>Buscar negocios</h1>
        <p style="color:var(--muted);margin-top:6px">
            Por nombre, servicio, categoría o ciudad.
        </p>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">
        <form action="/buscar" method="get" role="search"
              style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:10px;align-items:end;margin-bottom:26px">
            <div class="campo-grupo">
                <label for="q">Qué buscas</label>
                <input class="campo" type="search" id="q" name="q" value="<?= e($termino) ?>"
                       placeholder="Dentista, plomero, taquiza…" enterkeyhint="search">
            </div>

            <div class="campo-grupo">
                <label for="categoria">Categoría</label>
                <select class="selector" id="categoria" name="categoria">
                    <option value="">Todas</option>
                    <?php foreach (Datos::categorias() as $categoria): ?>
                        <option value="<?= e($categoria['slug']) ?>"<?= $catFiltro === $categoria['slug'] ? ' selected' : '' ?>>
                            <?= e($categoria['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo-grupo">
                <label for="ciudad">Ciudad</label>
                <select class="selector" id="ciudad" name="ciudad">
                    <option value="">Todas</option>
                    <?php foreach (Datos::ciudades() as $ciudad): ?>
                        <option value="<?= e($ciudad['slug']) ?>"<?= $ciudadFiltro === $ciudad['slug'] ? ' selected' : '' ?>>
                            <?= e($ciudad['etiqueta']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button class="boton" type="submit" style="min-height:46px">Buscar</button>
        </form>

        <?php if (!$buscando): ?>
            <div class="vacio">
                <h2>Escribe qué necesitas</h2>
                <p>
                    Busca por lo que hace el negocio («cambio de pantalla», «taquiza», «ortodoncia») o
                    por su nombre. También puedes explorar el directorio por categoría.
                </p>
                <a class="boton" href="/categorias">Ver las <?= count(Datos::categorias()) ?> categorías</a>
            </div>

        <?php elseif ($resultados === []): ?>
            <div class="vacio">
                <h2>Sin resultados para «<?= e($termino) ?>»</h2>
                <p>
                    No encontramos negocios con esos criterios. Prueba con una palabra más general,
                    quita el filtro de ciudad, o explora la categoría completa.
                </p>
                <a class="boton" href="/categorias">Explorar categorías</a>
                <a class="boton boton--linea" href="/buscar">Limpiar búsqueda</a>
            </div>

        <?php else: ?>
            <p style="color:var(--muted);margin-bottom:20px">
                <strong><?= count($resultados) ?></strong>
                <?= count($resultados) === 1 ? 'resultado' : 'resultados' ?>
                <?= $termino !== '' ? 'para «' . e($termino) . '»' : '' ?>
            </p>

            <div class="rejilla-negocios">
                <?php foreach ($resultados as $negocio): ?>
                    <?php $vista->parte('tarjeta-negocio', ['negocio' => $negocio]); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
