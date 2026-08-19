<?php
/**
 * Pestañas de la sección de cuenta.
 *
 * @var string $activa
 */

declare(strict_types=1);

use function Ctrl\e;

$pestanas = [
    'perfil'         => ['texto' => 'Mi perfil',      'ruta' => '/cuenta'],
    'seguridad'      => ['texto' => 'Seguridad',      'ruta' => '/cuenta/seguridad'],
    'notificaciones' => ['texto' => 'Notificaciones', 'ruta' => '/cuenta/notificaciones'],
];
?>
<ul class="nav nav-tabs mb-4" aria-label="Secciones de la cuenta">
    <?php foreach ($pestanas as $clave => $pestana): ?>
        <li class="nav-item">
            <a class="nav-link<?= $clave === $activa ? ' active' : '' ?>" href="<?= e($pestana['ruta']) ?>"
               <?= $clave === $activa ? 'aria-current="page"' : '' ?>><?= e($pestana['texto']) ?></a>
        </li>
    <?php endforeach; ?>
</ul>
