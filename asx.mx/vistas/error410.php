<?php
/**
 * 410 Gone · La landing estuvo publicada y el negocio la retiró.
 *
 * Se distingue del 404 a propósito: le dice al buscador que la desindexe de
 * inmediato en vez de reintentar durante semanas (12.4).
 */

declare(strict_types=1);

use Asx\Datos;
use function Asx\e;

$negocio = isset($landing) ? Datos::negocioPorSlug($landing['negocio']) : null;
?>

<section class="seccion">
    <div class="contenedor">
        <div class="vacio" style="border-style:solid">
            <p style="font-size:3.4rem;font-weight:900;color:var(--muted-2);line-height:1;margin-bottom:8px">410</p>
            <h1 style="margin-bottom:10px">Esta página ya no está disponible</h1>
            <p>
                <?php if ($negocio !== null): ?>
                    <?= e($negocio['nombre']) ?> retiró esta página. Su perfil sigue activo y ahí encuentras
                    sus datos de contacto y las páginas que sí están publicadas.
                <?php else: ?>
                    El negocio retiró esta página de forma permanente. Puedes buscar otros negocios de la
                    misma categoría en el directorio.
                <?php endif; ?>
            </p>

            <?php if ($negocio !== null): ?>
                <a class="boton" href="/@<?= e($negocio['slug']) ?>">Ver perfil de <?= e($negocio['nombre']) ?></a>
                <a class="boton boton--linea" href="/<?= e($negocio['categoria']) ?>">Ver <?= e($negocio['categoria_nombre']) ?></a>
            <?php else: ?>
                <a class="boton" href="/categorias">Explorar categorías</a>
            <?php endif; ?>
        </div>
    </div>
</section>
