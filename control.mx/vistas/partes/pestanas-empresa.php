<?php
/**
 * Pestañas de la ficha de empresa.
 *
 * @var string $activa
 */

declare(strict_types=1);

use function Ctrl\e;

$pestanas = [
    'identidad'    => ['texto' => 'Identidad',    'ruta' => '/empresa'],
    'contacto'     => ['texto' => 'Contacto',     'ruta' => '/empresa/contacto'],
    'portal'       => ['texto' => 'Portal ASX',   'ruta' => '/empresa/portal'],
    'scripts'      => ['texto' => 'Píxeles',      'ruta' => '/empresa/scripts'],
    'vista-previa' => ['texto' => 'Vista previa', 'ruta' => '/empresa/vista-previa'],
];
?>
<ul class="nav nav-tabs mb-4" aria-label="Secciones de la ficha de empresa">
    <?php foreach ($pestanas as $clave => $pestana): ?>
        <li class="nav-item">
            <a class="nav-link<?= $clave === $activa ? ' active' : '' ?>" href="<?= e($pestana['ruta']) ?>"
               <?= $clave === $activa ? 'aria-current="page"' : '' ?>><?= e($pestana['texto']) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
