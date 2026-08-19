<?php
/**
 * Menú lateral. Solo dibuja lo que el rol del usuario alcanza; el servidor
 * vuelve a verificar el permiso en cada operación (sección 9).
 *
 * @var array<string,mixed> $usuario
 * @var string $rutaActual
 */

declare(strict_types=1);

use Ctrl\Menu;
use Ctrl\Ruteador;
use function Ctrl\e;

$rol = $usuario['rol'];

/** ¿Alguna entrada de este grupo es la ruta activa? Decide si abre desplegado. */
$grupoActivo = static function (array $entrada) use ($rutaActual): bool {
    foreach ($entrada['hijos'] ?? [] as $hijo) {
        if ($hijo['ruta'] === $rutaActual) {
            return true;
        }
    }
    return ($entrada['ruta'] ?? null) === $rutaActual;
};
?>
<div class="sidebar-wrapper sidebar-theme">
    <nav id="sidebar" aria-label="Menú principal">

        <div class="navbar-nav theme-brand flex-row text-center">
            <div class="nav-logo">
                <div class="nav-item theme-logo">
                    <a href="/"><img src="/img/logocontrol.png" class="navbar-logo" alt="ASX Control"></a>
                </div>
            </div>
            <div class="nav-item sidebar-toggle">
                <div class="btn-toggle sidebarCollapse" role="button" tabindex="0" aria-label="Contraer menú">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
                </div>
            </div>
        </div>

        <div class="shadow-bottom"></div>

        <ul class="list-unstyled menu-categories" id="menuPrincipal">
            <?php $indice = 0; ?>
            <?php foreach (Menu::estructura() as $entrada): ?>
                <?php if (!Ruteador::permite($rol, $entrada['rol'])) { continue; } ?>

                <?php if (isset($entrada['encabezado'])): ?>
                    <li class="menu menu-heading">
                        <div class="heading">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span><?= e(mb_strtoupper($entrada['encabezado'])) ?></span>
                        </div>
                    </li>

                <?php elseif (!isset($entrada['hijos'])): ?>
                    <li class="menu<?= $entrada['ruta'] === $rutaActual ? ' active' : '' ?>">
                        <a href="<?= e($entrada['ruta']) ?>" class="dropdown-toggle"<?= $entrada['ruta'] === $rutaActual ? ' aria-current="page"' : '' ?>>
                            <div><?= Menu::icono($entrada['icono']) ?><span><?= e($entrada['titulo']) ?></span></div>
                        </a>
                    </li>

                <?php else: ?>
                    <?php
                    $indice++;
                    $id      = 'grupo' . $indice;
                    $abierto = $grupoActivo($entrada);
                    $hijos   = array_filter($entrada['hijos'], static fn(array $h): bool => Ruteador::permite($rol, $h['rol']));
                    ?>
                    <?php if ($hijos === []) { continue; } ?>
                    <li class="menu<?= $abierto ? ' active' : '' ?>">
                        <a href="#<?= e($id) ?>" data-bs-toggle="collapse" aria-expanded="<?= $abierto ? 'true' : 'false' ?>" class="dropdown-toggle<?= $abierto ? '' : ' collapsed' ?>">
                            <div><?= Menu::icono($entrada['icono']) ?><span><?= e($entrada['titulo']) ?></span></div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </div>
                        </a>
                        <ul class="collapse submenu list-unstyled<?= $abierto ? ' show' : '' ?>" id="<?= e($id) ?>" data-bs-parent="#menuPrincipal">
                            <?php foreach ($hijos as $hijo): ?>
                                <li<?= $hijo['ruta'] === $rutaActual ? ' class="active"' : '' ?>>
                                    <a href="<?= e($hijo['ruta']) ?>"<?= $hijo['ruta'] === $rutaActual ? ' aria-current="page"' : '' ?>>
                                        <?= e($hijo['titulo']) ?>
                                        <?php if (isset($hijo['insignia'])): ?>
                                            <span class="badge badge-danger ms-2"><?= e($hijo['insignia']) ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </nav>
</div>
