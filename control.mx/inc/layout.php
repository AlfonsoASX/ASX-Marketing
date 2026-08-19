<?php
declare(strict_types=1);

function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function icon(string $name, int $size = 20): string {
    $paths = [
        'home'=>'<path d="M3 11.5 12 4l9 7.5"/><path d="M5.5 10.5V20h13v-9.5"/><path d="M9.5 20v-6h5v6"/>',
        'users'=>'<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'building'=>'<path d="M3 21h18M6 21V4h9v17M15 8h3v13M9 8h2M9 12h2M9 16h2"/>',
        'page'=>'<path d="M14 2H6a2 2 0 0 0-2 2v16h16V8z"/><path d="M14 2v6h6M8 13h8M8 17h6"/>',
        'form'=>'<path d="M4 3h16v18H4z"/><path d="M8 8h8M8 12h8M8 16h4"/>',
        'pipeline'=>'<path d="M4 5h4v14H4zM10 5h4v9h-4zM16 5h4v11h-4z"/>',
        'link'=>'<path d="M10 13a5 5 0 0 0 7.5.5l2-2a5 5 0 0 0-7-7l-1.2 1.2"/><path d="M14 11a5 5 0 0 0-7.5-.5l-2 2a5 5 0 0 0 7 7l1.2-1.2"/>',
        'chart'=>'<path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/>',
        'bolt'=>'<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
        'spark'=>'<path d="m12 3 1.5 4.5L18 9l-4.5 1.5L12 15l-1.5-4.5L6 9l4.5-1.5z"/><path d="m19 15 .7 2.3L22 18l-2.3.7L19 21l-.7-2.3L16 18l2.3-.7z"/>',
        'help'=>'<circle cx="12" cy="12" r="10"/><path d="M9.5 9a2.8 2.8 0 1 1 4.2 2.4c-1 .6-1.7 1.1-1.7 2.6M12 18h.01"/>',
        'settings'=>'<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-4V21a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3 14H2.8v-4H3a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-1.6v-.2h4V3a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2v4H21a1.7 1.7 0 0 0-1.6 1Z"/>',
        'admin'=>'<path d="M12 2 4 5v6c0 5 3.4 9 8 11 4.6-2 8-6 8-11V5z"/><path d="m9 12 2 2 4-5"/>',
        'bell'=>'<path d="M18 8a6 6 0 0 0-12 0c0 7-3 8-3 8h18s-3-1-3-8M10 21h4"/>',
        'search'=>'<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        'plus'=>'<path d="M12 5v14M5 12h14"/>',
        'more'=>'<circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/>',
        'check'=>'<path d="m5 12 4 4L19 6"/>',
        'arrow'=>'<path d="m9 18 6-6-6-6"/>',
        'menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>',
        'close'=>'<path d="m5 5 14 14M19 5 5 19"/>',
        'play'=>'<circle cx="12" cy="12" r="10"/><path d="m10 8 6 4-6 4z"/>',
        'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
        'filter'=>'<path d="M3 5h18l-7 8v6l-4 2v-8z"/>',
        'download'=>'<path d="M12 3v12m0 0 4-4m-4 4-4-4M4 21h16"/>',
        'eye'=>'<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/>',
        'edit'=>'<path d="m4 16-1 5 5-1L19 9l-4-4zM13.5 6.5l4 4"/>',
        'trash'=>'<path d="M4 7h16M9 7V4h6v3M7 7l1 14h8l1-14M10 11v6M14 11v6"/>',
    ];
    $path = $paths[$name] ?? $paths['more'];
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.$path.'</svg>';
}

function appStart(string $title, string $description, string $active, string $path, bool $wide = false): void { ?>
<!doctype html>
<html lang="es-MX">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow, noarchive">
  <title><?= h($title) ?> | Control.mx</title>
  <meta name="description" content="<?= h($description) ?>">
  <meta name="theme-color" content="#123f91">
  <link rel="icon" href="/img/icon-control.webp" type="image/webp">
  <link rel="apple-touch-icon" href="/img/icon-control.webp">
  <link rel="manifest" href="/manifest.webmanifest">
  <link rel="preload" href="/assets/app.css" as="style">
  <link rel="stylesheet" href="/assets/app.css">
  <script type="module" src="/assets/app.js"></script>
</head>
<body data-page="<?= h($path) ?>"<?= $wide ? ' data-wide-page' : '' ?>>
<a class="skip" href="#contenido">Saltar al contenido</a>
<div class="app-shell">
  <?php renderSidebar($active); ?>
  <div class="app-frame">
    <?php renderTopbar(); ?>
    <main class="app-main<?= $wide ? ' app-main--wide' : '' ?>" id="contenido">
      <header class="page-title"><div><div class="breadcrumbs"><span><?= h($active) ?></span><span>/</span><span><?= h($title) ?></span></div><h1><?= h($title) ?></h1><p><?= h($description) ?></p></div><div class="page-actions" data-page-actions></div></header>
<?php }

function appEnd(): never { ?>
    </main>
  </div>
</div>
<asx-toast aria-live="polite"></asx-toast>
<asx-command hidden></asx-command>
<asx-modal hidden></asx-modal>
</body>
</html>
<?php exit; }

function renderSidebar(string $active): void {
    $items = [
        ['Inicio','/inicio','home'], ['Contactos','/contactos','users'], ['Empresa','/empresa','building'],
        ['Páginas','/paginas','page'], ['Formularios','/formularios','form'], ['Embudo','/embudo','pipeline'],
        ['Ligas','/ligas','link'], ['Estadísticas','/estadisticas','chart'], ['Automatizaciones','/automatizaciones','bolt'],
        ['Asistente','/asistente','spark'], ['Ayuda','/ayuda','help'],
    ]; ?>
<aside class="sidebar" data-sidebar>
  <div class="sidebar-brand"><a href="/inicio"><img src="/img/logocontrol.webp" width="184" height="33" alt="Control.mx"></a><button class="icon-button sidebar-close" data-sidebar-close aria-label="Cerrar menú"><?= icon('close') ?></button></div>
  <button class="org-switch" type="button" data-popover="org-menu"><span class="avatar avatar--org">EL</span><span><strong>Estudio Lumbre</strong><small>Plan Crece · 68% usado</small></span><?= icon('arrow',16) ?></button>
  <nav class="side-nav" aria-label="Navegación principal">
    <?php foreach ($items as [$label,$href,$ico]): ?><a href="<?= $href ?>"<?= $active === $label ? ' aria-current="page"' : '' ?>><?= icon($ico) ?><span><?= $label ?></span><?php if ($label === 'Asistente'): ?><b class="new-badge">IA</b><?php endif; ?></a><?php endforeach; ?>
  </nav>
  <div class="sidebar-bottom"><a href="/ajustes"<?= $active === 'Ajustes' ? ' aria-current="page"' : '' ?>><?= icon('settings') ?><span>Ajustes</span></a><a href="/admin"<?= $active === 'Administración' ? ' aria-current="page"' : '' ?>><?= icon('admin') ?><span>Administración ASX</span></a><div class="usage"><div><span>Créditos IA</span><strong>486 / 750</strong></div><progress value="486" max="750">65%</progress><a href="/ajustes/plan">Ver uso y plan</a></div></div>
</aside>
<div class="scrim" data-scrim></div>
<?php }

function renderTopbar(): void { ?>
<header class="topbar">
  <button class="icon-button mobile-menu" data-sidebar-open aria-label="Abrir menú"><?= icon('menu') ?></button>
  <button class="command-trigger" data-command-open><span><?= icon('search') ?> Buscar en Control.mx</span><kbd>⌘ K</kbd></button>
  <div class="top-actions">
    <button class="icon-button" data-theme aria-label="Cambiar tema">◐</button>
    <a class="icon-button has-dot" href="/notificaciones" aria-label="Notificaciones nuevas"><?= icon('bell') ?></a>
    <button class="profile-button" data-popover="profile-menu"><span class="avatar">AM</span><span><strong>Ana Martínez</strong><small>Propietaria</small></span><?= icon('arrow',16) ?></button>
  </div>
</header>
<?php }

function renderAuthShell(string $title, string $subtitle, callable $content): never { ?>
<!doctype html><html lang="es-MX"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?= h($title) ?> | Control.mx</title><meta name="theme-color" content="#123f91"><link rel="icon" href="/img/icon-control.webp" type="image/webp"><link rel="stylesheet" href="/assets/app.css"><script type="module" src="/assets/app.js"></script></head><body class="auth-page"><main class="auth-shell"><section class="auth-panel"><a class="auth-brand" href="/ingresar"><img src="/img/logocontrol.webp" width="205" height="36" alt="Control.mx"></a><div class="auth-copy"><span class="eyebrow">ASX Marketing OS</span><h1>Tu marketing, tus contactos y tus ventas. <em>Todo conectado.</em></h1><p>De una idea a una página publicada en minutos. Cada persona que llega se convierte en una siguiente acción clara.</p><div class="auth-proof"><div class="avatar-stack"><span>KM</span><span>DR</span><span>ML</span></div><p><strong>1,200+ negocios</strong><br>ya trabajan con ASX</p></div></div><p class="auth-legal">Privacidad por defecto · Datos separados por organización</p></section><section class="auth-card"><div class="auth-form"><h2><?= h($title) ?></h2><p><?= h($subtitle) ?></p><?php $content(); ?></div></section></main><asx-toast aria-live="polite"></asx-toast></body></html>
<?php exit; }

function cardStart(string $title = '', string $subtitle = '', string $class = ''): void { ?><section class="panel <?= h($class) ?>"><?php if ($title || $subtitle): ?><header class="panel-head"><div><?php if ($title): ?><h2><?= h($title) ?></h2><?php endif; ?><?php if ($subtitle): ?><p><?= h($subtitle) ?></p><?php endif; ?></div></header><?php endif; ?><?php }
function cardEnd(): void { echo '</section>'; }

function statusBadge(string $text, string $tone = 'neutral'): string { return '<span class="status status--'.h($tone).'">'.h($text).'</span>'; }
