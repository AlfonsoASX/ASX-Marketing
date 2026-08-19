<?php
/**
 * Tarjeta de negocio para listados de categoría, ciudad y búsqueda.
 *
 * @var array<string,mixed> $negocio
 */

declare(strict_types=1);

use function Asx\e;
use function Asx\recorte;
?>
<article class="negocio">
    <div class="negocio__cabeza">
        <img class="negocio__icono"
             src="/img/categorias/<?= e($negocio['icono']) ?>.webp"
             alt=""
             aria-hidden="true"
             loading="lazy"
             decoding="async"
             width="46" height="46">
        <div>
            <h3 class="negocio__nombre">
                <a href="/@<?= e($negocio['slug']) ?>"><?= e($negocio['nombre']) ?></a>
            </h3>
            <p class="negocio__lugar">
                <?= e($negocio['ciudad_etiqueta']) ?>
                <?php if ($negocio['verificado']): ?>
                    · <span class="sello-verificado" title="Publicación revisada por ASX">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg>
                        Verificado
                    </span>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <p class="negocio__texto"><?= e(recorte($negocio['descripcion_corta'], 130)) ?></p>

    <?php if ($negocio['servicios'] !== []): ?>
        <ul class="chips" style="margin-bottom:12px">
            <?php foreach (array_slice($negocio['servicios'], 0, 3) as $servicio): ?>
                <li class="chip"><?= e($servicio) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <div class="negocio__pie">
        <a class="boton boton--linea" href="/@<?= e($negocio['slug']) ?>">Ver perfil</a>
        <?php if ($negocio['whatsapp'] !== null): ?>
            <a class="boton boton--verde"
               href="https://wa.me/<?= e($negocio['whatsapp']) ?>?text=<?= rawurlencode($negocio['mensaje_whatsapp']) ?>"
               rel="nofollow noopener"
               target="_blank">WhatsApp</a>
        <?php endif; ?>
    </div>
</article>
