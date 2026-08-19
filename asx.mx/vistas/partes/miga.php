<?php
/**
 * Miga de pan visible. El BreadcrumbList de JSON-LD lo emite `Seo` a partir de
 * los mismos pasos, así que nunca se desincronizan (RF-168).
 *
 * @var \Asx\Seo $seo
 */

declare(strict_types=1);

use function Asx\e;

$pasos = $seo->migas();
if (count($pasos) < 2) {
    return;
}
?>
<nav class="miga" aria-label="Ruta de navegación">
    <ol>
        <?php foreach ($pasos as $i => $paso): ?>
            <?php $ultimo = $i === count($pasos) - 1; ?>
            <li>
                <?php if ($ultimo || $paso['url'] === null): ?>
                    <span<?= $ultimo ? ' aria-current="page"' : '' ?>><?= e($paso['nombre']) ?></span>
                <?php else: ?>
                    <a href="<?= e(str_replace(ASX_ORIGEN, '', $paso['url'])) ?>"><?= e($paso['nombre']) ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
