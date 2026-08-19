<?php
/**
 * Barra superior: selector de organización, buscador, avisos en tiempo real y
 * menú de usuario.
 *
 * El selector de organización es explícito a propósito: en el modelo de agencia
 * el usuario debe saber siempre en qué cuenta está trabajando (sección 9).
 *
 * @var array<string,mixed> $usuario
 * @var array<string,mixed> $org
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\colorAvatar;
use function Ctrl\e;
use function Ctrl\haceQue;
use function Ctrl\iniciales;

$avisos      = Datos::avisos();
$sinLeer     = count(array_filter($avisos, static fn(array $a): bool => !$a['leido']));
$consumoIa   = Datos::consumo()['creditos'];
$porcentajeIa = (int) round($consumoIa['usado'] / max(1, $consumoIa['limite']) * 100);
?>
<div class="header-container container-xxl">
    <header class="header navbar navbar-expand-sm expand-header">

        <a href="javascript:void(0);" class="sidebarCollapse" data-placement="bottom" aria-label="Abrir menú">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </a>

        <ul class="navbar-item flex-row ms-3 d-none d-md-flex">
            <li class="nav-item dropdown">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                   id="menuOrganizacion" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar avatar-sm">
                        <span class="avatar-title rounded" style="background:<?= e(colorAvatar($org['nombre'])) ?>">
                            <?= e(iniciales($org['nombre'])) ?>
                        </span>
                    </span>
                    <span class="d-flex flex-column lh-1 text-start">
                        <strong class="fs-6"><?= e($org['nombre']) ?></strong>
                        <small class="text-muted">Plan <?= e($org['plan_nombre']) ?></small>
                    </span>
                </a>
                <div class="dropdown-menu position-absolute" aria-labelledby="menuOrganizacion" style="min-width:280px">
                    <h6 class="dropdown-header">Cambiar de organización</h6>
                    <?php foreach (Datos::organizaciones() as $organizacion): ?>
                        <a class="dropdown-item d-flex align-items-center gap-2<?= $organizacion['activa'] ? ' active' : '' ?>" href="/organizaciones">
                            <span class="avatar avatar-sm">
                                <span class="avatar-title rounded" style="background:<?= e(colorAvatar($organizacion['nombre'])) ?>">
                                    <?= e(iniciales($organizacion['nombre'])) ?>
                                </span>
                            </span>
                            <span class="flex-grow-1">
                                <span class="d-block"><?= e($organizacion['nombre']) ?></span>
                                <small class="text-muted"><?= e($organizacion['rol']) ?> · <?= e($organizacion['plan']) ?></small>
                            </span>
                        </a>
                    <?php endforeach; ?>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="/organizaciones">Administrar organizaciones</a>
                </div>
            </li>
        </ul>

        <div class="search-animated toggle-search">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <form class="form-inline search-full form-inline search" role="search" action="/contactos" method="get">
                <div class="search-bar">
                    <label class="visually-hidden" for="busqueda">Buscar contacto, empresa o página</label>
                    <input type="search" id="busqueda" name="q" class="form-control search-form-control ml-lg-auto"
                           placeholder="Busca un contacto, una empresa o una página…">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="search-close" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </div>
            </form>
            <span class="badge badge-secondary">Ctrl + /</span>
        </div>

        <ul class="navbar-item flex-row ms-lg-auto ms-0 action-area">

            <li class="nav-item d-none d-lg-flex align-items-center me-3">
                <a href="/ia" class="text-decoration-none" title="Créditos de IA usados este mes">
                    <div class="d-flex flex-column" style="min-width:130px">
                        <small class="text-muted lh-1 mb-1">Créditos de IA</small>
                        <div class="progress" style="height:6px">
                            <div class="progress-bar <?= $porcentajeIa >= 80 ? 'bg-warning' : 'bg-primary' ?>"
                                 role="progressbar" style="width:<?= $porcentajeIa ?>%"
                                 aria-valuenow="<?= $porcentajeIa ?>" aria-valuemin="0" aria-valuemax="100"
                                 aria-label="Consumo de créditos de IA"></div>
                        </div>
                        <small class="text-muted lh-1 mt-1"><?= (int) $consumoIa['usado'] ?> / <?= (int) $consumoIa['limite'] ?></small>
                    </div>
                </a>
            </li>

            <li class="nav-item dropdown notification-dropdown">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" id="menuAvisos"
                   data-bs-toggle="dropdown" aria-expanded="false" aria-label="Avisos (<?= $sinLeer ?> sin leer)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <?php if ($sinLeer > 0): ?><span class="badge badge-success"></span><?php endif; ?>
                </a>
                <div class="dropdown-menu position-absolute" aria-labelledby="menuAvisos" style="min-width:340px">
                    <div class="drodpown-title">
                        <h6 class="d-flex justify-content-between">
                            <span class="align-self-center">Avisos</span>
                            <span class="badge badge-secondary"><?= $sinLeer ?> sin leer</span>
                        </h6>
                    </div>
                    <?php foreach ($avisos as $aviso): ?>
                        <div class="dropdown-item">
                            <a href="<?= e($aviso['ruta']) ?>" class="d-block text-decoration-none">
                                <div class="media">
                                    <div class="media-body">
                                        <div class="data-info">
                                            <h6 class="<?= $aviso['leido'] ? 'text-muted' : '' ?>"><?= e($aviso['titulo']) ?></h6>
                                            <p class="mb-0 small"><?= e($aviso['detalle']) ?></p>
                                            <p class="text-muted small mb-0"><?= e(haceQue($aviso['cuando'])) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-center" href="/cuenta/notificaciones">Configurar avisos</a>
                </div>
            </li>

            <li class="nav-item theme-toggle-item">
                <a href="javascript:void(0);" class="nav-link theme-toggle" aria-label="Cambiar tema claro u oscuro">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather-moon dark-mode" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather-sun light-mode" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </a>
            </li>

            <li class="nav-item dropdown user-profile-dropdown order-lg-0 order-1">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle user" id="menuUsuario"
                   data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menú de usuario">
                    <div class="avatar-container">
                        <div class="avatar avatar-sm avatar-indicators avatar-online">
                            <span class="avatar-title rounded-circle" style="background:<?= e(colorAvatar($usuario['nombre'])) ?>">
                                <?= e(iniciales($usuario['nombre'])) ?>
                            </span>
                        </div>
                    </div>
                </a>

                <div class="dropdown-menu position-absolute" aria-labelledby="menuUsuario">
                    <div class="user-profile-section">
                        <div class="media mx-auto">
                            <div class="media-body">
                                <h5><?= e($usuario['nombre']) ?></h5>
                                <p><?= e($usuario['puesto']) ?> · <?= e(ucfirst($usuario['rol'])) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-item"><a href="/cuenta">Mi perfil</a></div>
                    <div class="dropdown-item"><a href="/cuenta/seguridad">Seguridad</a></div>
                    <div class="dropdown-item"><a href="/plan">Plan y facturación</a></div>
                    <div class="dropdown-item"><a href="/ayuda">Ayuda</a></div>
                    <div class="dropdown-item"><a href="/bloqueo">Bloquear pantalla</a></div>
                    <div class="dropdown-item"><a href="/salir">Cerrar sesión</a></div>
                </div>
            </li>
        </ul>
    </header>
</div>
