<?php
/**
 * «Una siguiente acción visible»: cada panel termina en una recomendación
 * concreta (principio 7).
 *
 * @var string $titulo
 * @var string $texto
 * @var string $accion
 * @var string $ruta
 * @var string $tono   primary | warning | success
 */

declare(strict_types=1);

use function Ctrl\e;

$tono = $tono ?? 'primary';
?>
<div class="asx-siguiente asx-siguiente--<?= e($tono) ?>">
    <div class="asx-siguiente__texto">
        <h3><?= e($titulo) ?></h3>
        <p><?= e($texto) ?></p>
    </div>
    <a class="btn btn-<?= $tono === 'primary' ? 'primary' : 'outline-' . $tono ?>" href="<?= e($ruta) ?>"><?= e($accion) ?></a>
</div>
