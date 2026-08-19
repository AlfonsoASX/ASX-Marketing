<?php
declare(strict_types=1);

const BASE_URL = 'https://asx.mx';

$categories = [
    'salud' => ['Salud y bienestar', '✚', 'Clínicas, especialistas y servicios para sentirte mejor.'],
    'hogar' => ['Hogar y construcción', '⌂', 'Expertos para construir, reparar y mejorar tus espacios.'],
    'servicios-profesionales' => ['Servicios profesionales', '▦', 'Despachos, consultores y especialistas para tu negocio.'],
    'belleza' => ['Belleza y cuidado', '✦', 'Estudios, salones y profesionales de cuidado personal.'],
    'alimentos' => ['Alimentos y bebidas', '♨', 'Sabores locales, catering y experiencias para compartir.'],
    'educacion' => ['Educación', '◇', 'Cursos, escuelas y acompañamiento para seguir creciendo.'],
    'automotriz' => ['Automotriz', '◉', 'Talleres y servicios confiables para tu vehículo.'],
    'eventos' => ['Eventos', '☆', 'Proveedores que convierten una fecha en un gran recuerdo.'],
    'tecnologia' => ['Tecnología', '⌘', 'Soluciones digitales, soporte y especialistas en tecnología.'],
    'mascotas' => ['Mascotas', '♧', 'Salud, cuidado y servicios para tus compañeros de vida.'],
    'deportes' => ['Deportes y fitness', '◒', 'Entrenamiento, espacios y actividades para mantenerte en movimiento.'],
    'turismo' => ['Turismo y hospedaje', '⌖', 'Estancias, experiencias y rutas para descubrir México.'],
    'bienes-raices' => ['Bienes raíces', '▥', 'Profesionales y espacios para comprar, vender o rentar.'],
    'moda' => ['Moda y accesorios', '◈', 'Marcas, talleres y piezas para expresar tu estilo.'],
    'arte-y-cultura' => ['Arte y cultura', '◐', 'Creadores, espacios y experiencias culturales cerca de ti.'],
    'finanzas' => ['Finanzas y seguros', '▤', 'Orientación, protección y soluciones para decidir con claridad.'],
    'legal' => ['Servicios legales', '⚖', 'Abogadas, abogados y despachos para proteger lo importante.'],
    'logistica' => ['Logística y transporte', '↗', 'Movilidad, entregas y operación para personas y negocios.'],
];

$businesses = [
    ['slug' => 'clinica-nova', 'name' => 'Clínica Nova', 'category' => 'salud', 'city' => 'merida-yucatan', 'place' => 'Mérida, Yucatán', 'desc' => 'Odontología integral con atención cercana y tecnología moderna.', 'initials' => 'CN', 'rating' => '4.9', 'phone' => '529991234567'],
    ['slug' => 'norte-arquitectura', 'name' => 'Norte Arquitectura', 'category' => 'hogar', 'city' => 'monterrey-nuevo-leon', 'place' => 'Monterrey, Nuevo León', 'desc' => 'Diseño y construcción de espacios que se sienten tuyos.', 'initials' => 'NA', 'rating' => '4.8', 'phone' => '528112345678'],
    ['slug' => 'conta-clara', 'name' => 'Conta Clara', 'category' => 'servicios-profesionales', 'city' => 'guadalajara-jalisco', 'place' => 'Guadalajara, Jalisco', 'desc' => 'Contabilidad simple y acompañamiento fiscal para PyMEs.', 'initials' => 'CC', 'rating' => '5.0', 'phone' => '523312345678'],
    ['slug' => 'alma-estudio', 'name' => 'Alma Estudio', 'category' => 'belleza', 'city' => 'ciudad-de-mexico-ciudad-de-mexico', 'place' => 'Ciudad de México', 'desc' => 'Cuidado personal consciente en un espacio para pausar.', 'initials' => 'AE', 'rating' => '4.7', 'phone' => '525512345678'],
    ['slug' => 'taller-37', 'name' => 'Taller 37', 'category' => 'automotriz', 'city' => 'queretaro-queretaro', 'place' => 'Querétaro, Querétaro', 'desc' => 'Diagnóstico claro, mantenimiento honesto y entrega puntual.', 'initials' => 'T37', 'rating' => '4.9', 'phone' => '524421234567'],
    ['slug' => 'lumen-eventos', 'name' => 'Lumen Eventos', 'category' => 'eventos', 'city' => 'puebla-puebla', 'place' => 'Puebla, Puebla', 'desc' => 'Planeación, ambientación y coordinación para celebrar sin estrés.', 'initials' => 'LE', 'rating' => '4.8', 'phone' => '522221234567'],
];

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$rawPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';
$query = $_GET;

if ($rawPath !== '/' && str_ends_with($rawPath, '/')) {
    redirect(rtrim($rawPath, '/'));
}
if (preg_match('~^/landing/([a-z0-9]+(?:-[a-z0-9]+)*)$~', $rawPath, $legacy)) {
    redirect('/' . $legacy[1]);
}
if (str_contains($rawPath, '..') || preg_match('/[A-Z\x{00C0}-\x{017F}]/u', rawurldecode($rawPath)) || rawurldecode($rawPath) !== $rawPath) {
    renderNotFound($categories);
}

$path = trim($rawPath, '/');
$segments = $path === '' ? [] : explode('/', $path);
if (count($segments) > 2) renderNotFound($categories);

if ($rawPath === '/robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nAllow: /\nDisallow: /buscar\nSitemap: " . BASE_URL . "/sitemap.xml\n";
    exit;
}
if ($rawPath === '/sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    $cityUrls = array_values(array_unique(array_map(fn($b) => $b['category'] . '/' . $b['city'], $businesses)));
    $urls = ['', 'categorias', ...array_keys($categories), ...$cityUrls, ...array_map(fn($b) => '@' . $b['slug'], $businesses), 'impulsa-tu-negocio'];
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach ($urls as $url) echo '  <url><loc>' . e(BASE_URL . '/' . $url) . '</loc></url>' . "\n";
    echo '</urlset>';
    exit;
}

match (true) {
    $path === '' => renderHome($categories, $businesses),
    $path === 'categorias' => renderCategories($categories),
    $path === 'buscar' => renderSearch($categories, $businesses, (string)($query['q'] ?? '')),
    $path === 'privacidad' => renderLegal('Aviso de privacidad', privacyCopy()),
    $path === 'terminos' => renderLegal('Términos de uso', termsCopy()),
    $path === 'contacto' => renderContact(),
    str_starts_with($path, '@') && count($segments) === 1 => renderProfile(substr($path, 1), $businesses, $categories),
    count($segments) === 2 && isset($categories[$segments[0]]) => renderCategoryCity($segments[0], $segments[1], $categories, $businesses),
    count($segments) === 1 && isset($categories[$path]) => renderCategory($path, $categories, $businesses),
    $path === 'impulsa-tu-negocio' => renderLanding(isset($query['c'])),
    $path === 'pagina-retirada' => renderGone(),
    default => renderNotFound($categories),
};

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . $path, true, 301); exit; }

function pageStart(array $meta): void {
    $title = $meta['title'] ?? 'ASX — Negocios que sí encuentras';
    $description = $meta['description'] ?? 'Descubre negocios mexicanos confiables y conecta con ellos en minutos.';
    $path = $meta['path'] ?? '/';
    $canonical = BASE_URL . ($path === '/' ? '/' : '/' . ltrim($path, '/'));
    $robots = $meta['robots'] ?? 'index, follow, max-image-preview:large';
    $type = $meta['type'] ?? 'website';
    $schema = $meta['schema'] ?? [
        '@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'ASX', 'url' => BASE_URL,
        'potentialAction' => ['@type' => 'SearchAction', 'target' => BASE_URL . '/buscar?q={search_term_string}', 'query-input' => 'required name=search_term_string'],
    ];
    $nonce = base64_encode(random_bytes(16));
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self' 'nonce-{$nonce}'; connect-src 'self'; font-src 'self'; frame-ancestors 'self'; base-uri 'self'; form-action 'self' https://control.mx; upgrade-insecure-requests");
    if (!empty($meta['noStore'])) header('Cache-Control: no-store');
    else header('Cache-Control: public, max-age=300, stale-while-revalidate=86400');
    ?>
<!doctype html>
<html lang="es-MX">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <meta name="robots" content="<?= e($robots) ?>">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:locale" content="es_MX">
  <meta property="og:type" content="<?= e($type) ?>">
  <meta property="og:site_name" content="ASX">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= BASE_URL ?>/img/og-default.jpg">
  <meta property="og:image:secure_url" content="<?= BASE_URL ?>/img/og-default.jpg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:alt" content="ASX — Negocios mexicanos, más cerca">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="theme-color" content="#0b2e66">
  <link rel="icon" href="/img/favicon.png" type="image/png">
  <link rel="apple-touch-icon" href="/img/circulogo.png">
  <link rel="manifest" href="/manifest.webmanifest">
  <link rel="preload" href="/assets/site.css" as="style">
  <link rel="stylesheet" href="/assets/site.css">
  <script type="application/ld+json" nonce="<?= e($nonce) ?>"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
  <script type="module" src="/assets/site.js"></script>
</head>
<body>
<a class="skip" href="#contenido">Saltar al contenido</a>
<?php if (empty($meta['landing'])) renderHeader(); ?>
<main id="contenido">
<?php
}

function pageEnd(bool $landing = false): never {
    echo '</main>';
    if (!$landing) renderFooter();
    echo '</body></html>';
    exit;
}

function renderHeader(): void { ?>
<header class="site-header">
  <nav class="nav container" aria-label="Navegación principal">
    <a class="brand" href="/" aria-label="ASX, inicio"><img src="/img/logoasx.png" width="104" height="42" alt="ASX"></a>
    <button class="menu-button" data-menu-button aria-expanded="false" aria-controls="menu-principal" aria-label="Abrir menú">☰</button>
    <div class="nav-links" id="menu-principal" data-menu>
      <a href="/categorias">Categorías</a>
      <a href="/buscar">Buscar negocios</a>
      <a href="/contacto">Contacto</a>
      <a class="button button--ghost" href="https://control.mx/ingresar">Iniciar sesión</a>
      <a class="button" href="https://control.mx/registro">Crea tu página gratis</a>
    </div>
  </nav>
</header>
<?php }

function renderFooter(): void { ?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div><img src="/img/logoasx-dark.png" width="120" height="40" alt="ASX"><p class="top-gap">Negocios mexicanos que crecen con una presencia digital clara, rápida y útil.</p></div>
    <div><h3>Descubre</h3><ul><li><a href="/categorias">Categorías</a></li><li><a href="/buscar">Buscar</a></li><li><a href="/salud">Salud</a></li><li><a href="/servicios-profesionales">Servicios</a></li></ul></div>
    <div><h3>Para negocios</h3><ul><li><a href="https://control.mx/registro">Crear cuenta</a></li><li><a href="https://control.mx/ingresar">Control.mx</a></li><li><a href="/contacto">Hablar con ASX</a></li></ul></div>
    <div><h3>Legal</h3><ul><li><a href="/privacidad">Privacidad y ARCO</a></li><li><a href="/terminos">Términos</a></li><li><a href="/contacto">Contacto</a></li></ul></div>
  </div>
  <div class="container footer-bottom"><span>© <?= date('Y') ?> ASX. Hecho en México.</span><span>Sin cookies publicitarias propias.</span></div>
</footer>
<?php }

function renderHome(array $categories, array $businesses): never {
    pageStart(['title' => 'ASX — Encuentra negocios mexicanos que sí responden', 'path' => '/']); ?>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">Todo México, más cerca</span>
      <h1>Encuentra el negocio <span>ideal.</span> Sin perder tiempo.</h1>
      <p>Descubre especialistas, servicios y comercios locales con información clara y contacto directo.</p>
      <form class="search-box" action="/buscar" role="search"><label class="sr-only" for="home-search">¿Qué estás buscando?</label><input id="home-search" name="q" placeholder="Ej. dentista, arquitecto, contador…"><button class="button" type="submit">Buscar negocios</button></form>
      <div class="pill-row"><span class="pill">✓ Contacto directo</span><span class="pill">✓ Negocios verificados</span><span class="pill">✓ Sin intermediarios</span></div>
    </div>
    <div class="hero-visual" aria-label="Más de 1,200 negocios están creciendo con ASX">
      <div class="hero-card hero-card--top"><strong>Clínica Nova</strong><p>Odontología · Mérida</p><span class="stars">★★★★★</span></div>
      <div class="metric"><b>1,200+</b><span>negocios creciendo</span></div>
      <div class="hero-card hero-card--bottom"><strong>Respuesta rápida</strong><p>Contacto por WhatsApp en dos toques.</p></div>
    </div>
  </div>
</section>
<section class="section">
  <div class="container"><div class="section-head"><span class="eyebrow">Explora por categoría</span><h2>Lo que necesitas, cerca de ti</h2><p>Categorías útiles, negocios reales y maneras directas de ponerte en contacto.</p></div><div class="grid grid--4">
  <?php foreach ($categories as $slug => $category): ?><article class="card"><span class="category-icon" aria-hidden="true"><?= $category[1] ?></span><h3><a class="card-link" href="/<?= e($slug) ?>"><?= e($category[0]) ?></a></h3><p><?= e($category[2]) ?></p></article><?php endforeach; ?>
  </div></div>
</section>
<section class="section section--wash">
  <div class="container"><div class="section-head"><span class="eyebrow">Recomendados</span><h2>Negocios que vale la pena conocer</h2></div><div class="grid grid--3"><?php foreach (array_slice($businesses, 0, 6) as $business) businessCard($business); ?></div></div>
</section>
<section class="section"><div class="container cta"><div><h2>¿Tu negocio aún no aparece?</h2><p>Crea una página rápida, recibe contactos y gana presencia en Google desde un solo lugar.</p></div><a class="button" href="https://control.mx/registro">Empieza gratis</a></div></section>
<?php pageEnd();
}

function businessCard(array $business): void { ?>
<article class="card business-card" data-search-item>
  <div class="business-logo" aria-hidden="true"><?= e($business['initials']) ?></div>
  <div class="stack"><div><h3><a class="card-link" href="/@<?= e($business['slug']) ?>"><?= e($business['name']) ?></a></h3><p><?= e($business['place']) ?></p></div><p><?= e($business['desc']) ?></p><div class="pill-row"><span class="pill"><span class="stars">★</span>&nbsp;<?= e($business['rating']) ?></span><span class="pill">Respuesta rápida</span></div></div>
  <button class="favorite" data-favorite aria-label="Guardar <?= e($business['name']) ?>" aria-pressed="false">♡</button>
</article>
<?php }

function renderCategories(array $categories): never {
    $items = array_map(fn($slug, $value) => ['@type' => 'ListItem', 'position' => array_search($slug, array_keys($categories), true) + 1, 'name' => $value[0], 'url' => BASE_URL . '/' . $slug], array_keys($categories), $categories);
    pageStart(['title' => 'Categorías de negocios en México | ASX', 'description' => 'Explora negocios mexicanos por categoría y encuentra especialistas cerca de ti.', 'path' => '/categorias', 'schema' => ['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $items]]); ?>
<section class="page-hero"><div class="container"><nav class="breadcrumbs"><a href="/">Inicio</a><span>›</span><span>Categorías</span></nav><span class="eyebrow">Directorio ASX</span><h1>Explora por categoría</h1><p>Una manera simple de encontrar el negocio adecuado para lo que necesitas.</p></div></section>
<section class="section"><div class="container"><div class="grid grid--3"><?php foreach ($categories as $slug => $category): ?><article class="card"><span class="category-icon"><?= $category[1] ?></span><h2 style="font-size:1.4rem"><a class="card-link" href="/<?= e($slug) ?>"><?= e($category[0]) ?></a></h2><p><?= e($category[2]) ?></p><span class="muted">Ver negocios →</span></article><?php endforeach; ?></div></div></section>
<?php pageEnd();
}

function renderCategory(string $slug, array $categories, array $businesses): never {
    $category = $categories[$slug];
    $matches = array_values(array_filter($businesses, fn($business) => $business['category'] === $slug));
    pageStart(['title' => $category[0] . ' en México | ASX', 'description' => $category[2] . ' Compara opciones y contacta directamente.', 'path' => '/' . $slug, 'schema' => ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type'=>'ListItem','position'=>1,'name'=>'Inicio','item'=>BASE_URL],['@type'=>'ListItem','position'=>2,'name'=>$category[0],'item'=>BASE_URL.'/'.$slug]]]]); ?>
<section class="page-hero"><div class="container"><nav class="breadcrumbs"><a href="/">Inicio</a><span>›</span><a href="/categorias">Categorías</a><span>›</span><span><?= e($category[0]) ?></span></nav><span class="category-icon"><?= $category[1] ?></span><h1><?= e($category[0]) ?></h1><p><?= e($category[2]) ?></p></div></section>
<section class="section"><div class="container"><div class="toolbar"><input type="search" data-live-search aria-label="Filtrar negocios" placeholder="Filtrar por nombre o ciudad"><select aria-label="Ordenar"><option>Mejor calificados</option><option>Más recientes</option><option>Nombre A–Z</option></select></div><?php if ($matches): ?><div class="grid grid--3"><?php foreach ($matches as $business) businessCard($business); ?></div><?php else: ?><div class="empty"><span class="empty-icon">⌕</span><h2>Pronto habrá opciones aquí</h2><p>Estamos sumando negocios que cumplan nuestros criterios.</p><a class="button" href="/categorias">Ver otras categorías</a></div><?php endif; ?></div></section>
<?php pageEnd();
}

function renderCategoryCity(string $categorySlug, string $city, array $categories, array $businesses): never {
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)+$/', $city)) renderNotFound($categories);
    $category = $categories[$categorySlug];
    $matches = array_values(array_filter($businesses, fn($business) => $business['category'] === $categorySlug && $business['city'] === $city));
    $cityName = $matches[0]['place'] ?? ucwords(str_replace('-', ' ', $city));
    $indexable = count($matches) > 0;
    pageStart(['title' => $category[0] . ' en ' . $cityName . ' | ASX', 'description' => 'Encuentra ' . mb_strtolower($category[0]) . ' en ' . $cityName . ' y contacta directamente.', 'path' => '/' . $categorySlug . '/' . $city, 'robots' => $indexable ? 'index, follow, max-image-preview:large' : 'noindex, follow']); ?>
<section class="page-hero"><div class="container"><nav class="breadcrumbs"><a href="/">Inicio</a><span>›</span><a href="/<?= e($categorySlug) ?>"><?= e($category[0]) ?></a><span>›</span><span><?= e($cityName) ?></span></nav><h1><?= e($category[0]) ?> en <?= e($cityName) ?></h1><p>Opciones locales con información clara para elegir con confianza.</p></div></section>
<section class="section"><div class="container"><?php if ($matches): ?><div class="grid grid--3"><?php foreach ($matches as $business) businessCard($business); ?></div><?php else: ?><div class="empty"><span class="empty-icon">⌖</span><h2>Aún no hay negocios publicados en esta zona</h2><p>Explora la categoría completa o vuelve pronto.</p><a class="button" href="/<?= e($categorySlug) ?>">Ver toda la categoría</a></div><?php endif; ?></div></section>
<?php pageEnd();
}

function renderProfile(string $slug, array $businesses, array $categories): never {
    $business = current(array_filter($businesses, fn($item) => $item['slug'] === $slug));
    if (!$business) renderNotFound($categories);
    $categoryName = $categories[$business['category']][0];
    pageStart(['title' => $business['name'] . ' en ' . $business['place'] . ' | ASX', 'description' => $business['desc'], 'path' => '/@' . $slug, 'type' => 'business.business', 'schema' => ['@context'=>'https://schema.org','@type'=>'LocalBusiness','name'=>$business['name'],'description'=>$business['desc'],'telephone'=>'+' . $business['phone'],'address'=>['@type'=>'PostalAddress','addressLocality'=>$business['place'],'addressCountry'=>'MX'],'url'=>BASE_URL . '/@' . $slug]]); ?>
<section class="page-hero"><div class="container"><nav class="breadcrumbs"><a href="/">Inicio</a><span>›</span><a href="/<?= e($business['category']) ?>"><?= e($categoryName) ?></a><span>›</span><span><?= e($business['name']) ?></span></nav><div class="profile-hero"><div class="profile-logo"><?= e($business['initials']) ?></div><div><span class="eyebrow">Negocio verificado</span><h1><?= e($business['name']) ?></h1><p><?= e($categoryName) ?> · <?= e($business['place']) ?> · <span class="stars">★★★★★</span> <?= e($business['rating']) ?></p></div><a class="button" href="https://wa.me/<?= e($business['phone']) ?>?text=Hola%2C%20los%20encontr%C3%A9%20en%20ASX" rel="nofollow">Contactar por WhatsApp</a></div></div></section>
<section class="section"><div class="container profile-layout"><div class="stack"><article class="card"><h2>Acerca de <?= e($business['name']) ?></h2><p><?= e($business['desc']) ?> Nuestro equipo combina experiencia, atención humana y procesos claros para darte una gran experiencia desde el primer mensaje.</p></article><article class="card"><h2>Servicios</h2><div class="grid grid--3"><div><h3>Valoración inicial</h3><p>Una primera conversación para entender exactamente lo que necesitas.</p></div><div><h3>Solución a tu medida</h3><p>Opciones claras, sin paquetes que no necesitas.</p></div><div><h3>Acompañamiento</h3><p>Seguimiento puntual antes, durante y después.</p></div></div></article><article class="card"><h2>Páginas y promociones</h2><a class="button button--ghost" href="/impulsa-tu-negocio">Conoce nuestra promoción activa →</a></article></div><aside class="card"><h2>Información</h2><ul class="info-list"><li><span>⌖</span><div><strong>Ubicación</strong><p><?= e($business['place']) ?></p></div></li><li><span>◷</span><div><strong>Horario</strong><p>Lun–Vie 09:00–18:00<br>Sáb 09:00–14:00</p></div></li><li><span>☎</span><div><strong>Contacto</strong><p>Respuesta habitual en menos de 1 hora</p></div></li></ul><a class="button" href="https://wa.me/<?= e($business['phone']) ?>" rel="nofollow">Enviar mensaje</a></aside></div></section>
<?php pageEnd();
}

function renderSearch(array $categories, array $businesses, string $term): never {
    pageStart(['title' => 'Buscar negocios | ASX', 'description' => 'Busca negocios, categorías y ciudades en el directorio ASX.', 'path' => '/buscar', 'robots' => 'noindex, follow']); ?>
<section class="page-hero"><div class="container"><span class="eyebrow">Buscador</span><h1>¿Qué necesitas hoy?</h1><form class="search-box" action="/buscar"><label class="sr-only" for="search-page">Buscar</label><input id="search-page" name="q" value="<?= e($term) ?>" placeholder="Negocio, servicio o ciudad"><button class="button">Buscar</button></form></div></section>
<section class="section"><div class="container"><div class="section-head"><h2><?= $term ? 'Resultados para “' . e($term) . '”' : 'Negocios destacados' ?></h2><p>Explora los resultados y contacta sin intermediarios.</p></div><?php $filtered = array_filter($businesses, fn($b) => !$term || str_contains(mb_strtolower(implode(' ', $b)), mb_strtolower($term))); if ($filtered): ?><div class="grid grid--3"><?php foreach ($filtered as $business) businessCard($business); ?></div><?php else: ?><div class="empty"><span class="empty-icon">⌕</span><h2>No encontramos coincidencias</h2><p>Prueba con un servicio más general, una ciudad o una categoría.</p><a class="button" href="/categorias">Explorar categorías</a></div><?php endif; ?></div></section>
<?php pageEnd();
}

function renderLanding(bool $tracked): never {
    pageStart(['title'=>'Haz crecer tu negocio con una página que convierte | ASX','description'=>'Obtén una página profesional, contactos y seguimiento comercial desde un solo lugar.','path'=>'/impulsa-tu-negocio','robots'=>$tracked?'noindex, follow':'index, follow, max-image-preview:large','noStore'=>$tracked,'landing'=>true,'schema'=>['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>[['@type'=>'Question','name'=>'¿Necesito saber diseñar?','acceptedAnswer'=>['@type'=>'Answer','text'=>'No. Partes de una plantilla completa y editas solo lo que necesitas.']],['@type'=>'Question','name'=>'¿Puedo empezar gratis?','acceptedAnswer'=>['@type'=>'Answer','text'=>'Sí. El plan Gratis incluye una landing, CRM y embudo reales.']]]]]); ?>
<div class="landing-demo"><nav class="landing-nav container"><a href="/" aria-label="ASX"><img src="/img/logoasx.png" width="92" height="37" alt="ASX"></a><strong>Impulsa tu negocio</strong><a class="button button--ghost" href="https://control.mx/registro">Empezar gratis</a></nav></div>
<section class="landing-hero"><div class="container"><div class="hero-copy"><span class="eyebrow" style="color:#79d4e6">Tu equipo de marketing, listo</span><h1>Convierte visitas en clientes, <span>sin complicarte.</span></h1><p>Crea una página profesional, recibe cada contacto y dale seguimiento desde un solo lugar. ASX hace el trabajo técnico por ti.</p><div class="pill-row"><span class="pill">Página rápida</span><span class="pill">CRM incluido</span><span class="pill">WhatsApp conectado</span></div></div><form class="lead-form" data-demo-form><h2>Quiero conocer ASX</h2><p>Déjanos tus datos. Esta demostración no los envía ni almacena.</p><label>Nombre<input name="name" required autocomplete="name" placeholder="Tu nombre"></label><label>Correo<input name="email" required type="email" autocomplete="email" placeholder="tu@negocio.mx"></label><label>WhatsApp<input name="phone" required type="tel" autocomplete="tel" placeholder="10 dígitos"></label><label style="grid-template-columns:auto 1fr;align-items:start;font-weight:500"><input type="checkbox" required style="width:20px;min-height:20px;margin-top:3px">Acepto el <a href="/privacidad" style="color:#1565d8;text-decoration:underline">aviso de privacidad</a>.</label><button class="button button--dark" type="submit">Quiero empezar</button><p class="form-status" data-form-status role="status" aria-live="polite"></p></form></div></section>
<section class="section"><div class="container"><div class="section-head section-head--center"><span class="eyebrow">Todo conectado</span><h2>Menos herramientas. Más resultados.</h2><p>Una landing, tus contactos, el embudo y las estadísticas trabajando como un solo equipo.</p></div><div class="grid grid--3"><article class="card"><span class="category-icon">▧</span><h3>Página lista en minutos</h3><p>Parte de una plantilla completa y deja que la IA escriba el primer borrador.</p></article><article class="card"><span class="category-icon">◎</span><h3>Cada contacto, ordenado</h3><p>Sabes quién llegó, qué vio y cuál es la siguiente acción.</p></article><article class="card"><span class="category-icon">↗</span><h3>Velocidad que convierte</h3><p>HTML optimizado, imágenes ligeras y cero dependencias innecesarias.</p></article></div></div></section>
<footer class="site-footer"><div class="container footer-bottom" style="margin-top:0;border:0"><span>Hecho con ASX — crea tu página gratis</span><a href="/privacidad">Privacidad</a></div></footer>
<?php pageEnd(true);
}

function renderLegal(string $title, array $sections): never {
    $path = str_contains($title, 'privacidad') ? '/privacidad' : '/terminos';
    pageStart(['title'=>$title . ' | ASX','description'=>'Información legal y condiciones de ASX.','path'=>$path]); ?>
<section class="page-hero"><div class="container"><span class="eyebrow">Legal</span><h1><?= e($title) ?></h1><p>Última actualización: 18 de agosto de 2026</p></div></section><section class="section"><article class="container legal"><?php foreach ($sections as $heading => $copy): ?><h2><?= e($heading) ?></h2><p><?= e($copy) ?></p><?php endforeach; ?></article></section>
<?php pageEnd();
}

function privacyCopy(): array { return ['Quién trata tus datos'=>'ASX opera la plataforma como encargado; cada negocio publicado es responsable de los datos que recibe mediante sus formularios.','Datos y finalidades'=>'Usamos únicamente los datos necesarios para responder solicitudes, operar el directorio, prevenir abuso y mejorar el servicio. No vendemos datos personales.','Medición respetuosa'=>'La medición propia no usa cookies y respeta No Rastrear. Nunca capturamos el contenido escrito dentro de formularios.','Derechos ARCO'=>'Puedes solicitar acceso, rectificación, cancelación u oposición escribiendo desde la página de contacto e indicando el negocio involucrado.','Conservación y seguridad'=>'Aplicamos periodos de conservación definidos, cifrado en tránsito, controles por organización y registros de auditoría.']; }
function termsCopy(): array { return ['Uso del portal'=>'Puedes navegar y contactar negocios sin crear una cuenta. La información de cada negocio es responsabilidad de quien la publica.','Contenido permitido'=>'No se permite contenido ilegal, engañoso, para adultos, duplicado ni promesas de salud garantizadas.','Disponibilidad'=>'Trabajamos para mantener el portal disponible y rápido, aunque pueden existir ventanas de mantenimiento anunciadas.','Propiedad intelectual'=>'Cada negocio conserva los derechos de su marca y contenido. ASX conserva los de la plataforma y su identidad.']; }

function renderContact(): never {
    pageStart(['title'=>'Contacto | ASX','description'=>'Habla con el equipo ASX o envía una solicitud relacionada con privacidad.','path'=>'/contacto']); ?>
<section class="page-hero"><div class="container"><span class="eyebrow">Estamos cerca</span><h1>Hablemos</h1><p>Cuéntanos qué necesitas y te orientamos al equipo correcto.</p></div></section><section class="section"><div class="container profile-layout"><div class="card"><form class="lead-form" data-demo-form style="box-shadow:none;padding:0"><label>Nombre<input required></label><label>Correo<input type="email" required></label><label>Motivo<select><option>Quiero conocer ASX</option><option>Soporte</option><option>Privacidad / derechos ARCO</option><option>Reportar contenido</option></select></label><label>Mensaje<textarea rows="5" required></textarea></label><button class="button" type="submit">Enviar mensaje</button><p class="form-status" data-form-status role="status"></p></form></div><aside class="card"><h2>Atención</h2><p>Lunes a viernes, 9:00–18:00, hora del centro de México.</p><p>Respondemos habitualmente en un día hábil.</p><a class="button button--ghost" href="mailto:hola@asx.mx">hola@asx.mx</a></aside></div></section>
<?php pageEnd();
}

function renderNotFound(array $categories): never {
    http_response_code(404);
    pageStart(['title'=>'Página no encontrada | ASX','description'=>'La página que buscas no existe.','path'=>'/404','robots'=>'noindex, follow']); ?>
<section class="section"><div class="container empty"><span class="empty-icon">404</span><h1 style="font-size:clamp(2.2rem,5vw,4rem)">Esta página no está aquí</h1><p>Prueba buscar un negocio o explora nuestras categorías.</p><form class="search-box" action="/buscar"><input name="q" aria-label="Buscar negocios" placeholder="¿Qué estás buscando?"><button class="button">Buscar</button></form><a href="/">Volver al inicio</a></div></section>
<?php pageEnd();
}

function renderGone(): never {
    http_response_code(410);
    pageStart(['title'=>'Esta página fue retirada | ASX','description'=>'El contenido ya no está disponible.','path'=>'/pagina-retirada','robots'=>'noindex, follow']); ?>
<section class="section"><div class="container empty"><span class="empty-icon">⌁</span><h1 style="font-size:clamp(2.2rem,5vw,4rem)">Esta página fue retirada</h1><p>El negocio dejó de publicar este contenido. Puedes encontrar otras opciones en ASX.</p><a class="button" href="/categorias">Explorar categorías</a></div></section>
<?php pageEnd();
}
