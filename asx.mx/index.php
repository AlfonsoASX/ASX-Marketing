<?php
declare(strict_types=1);

const BASE_URL = 'https://asx.mx';

$categories = [
    'comida-y-bebidas' => ['Comida y Bebidas', 'Restaurantes, Taquerías, Birrierías y Pozolerías, Antojitos Mexicanos, Comida Mexicana, Mariscos y Pescados'],
    'salud-y-bienestar' => ['Salud y Bienestar', 'Médicos Generales, Pediatras, Ginecólogos, Dermatólogos, Cardiólogos, Traumatólogos y Ortopedistas'],
    'belleza-y-cuidado-personal' => ['Belleza y Cuidado Personal', 'Estéticas y Salones de Belleza, Barberías, Spas y Masajes, Uñas, Maquillaje y Peinado, Cejas y Pestañas'],
    'hogar-y-mantenimiento' => ['Hogar y Mantenimiento', 'Plomeros, Electricistas, Carpinteros, Herreros, Cerrajeros, Pintores'],
    'construccion-y-remodelacion' => ['Construcción y Remodelación', 'Constructoras y Contratistas, Albañiles, Remodelaciones, Arquitectos, Ingenieros Civiles, Diseño de Interiores'],
    'automotriz' => ['Automotriz', 'Talleres Mecánicos, Hojalatería y Pintura, Llanteras, Alineación y Balanceo, Autolavados y Refaccionarias'],
    'compras-y-tiendas' => ['Compras y Tiendas', 'Ropa y Boutiques, Ropa Infantil, Calzado, Uniformes Escolares, Abarrotes y Minisúpers, Papelerías'],
    'servicios-profesionales' => ['Servicios Profesionales', 'Contadores, Abogados, Notarías, Consultoría de Negocios, Marketing y Publicidad, Diseño Gráfico y Branding'],
    'finanzas-creditos-y-seguros' => ['Finanzas, Créditos y Seguros', 'Asesores Financieros, Créditos y Préstamos, Hipotecas, Casas de Empeño, SOFOMES y Cambio de Divisas'],
    'educacion-y-cursos' => ['Educación y Cursos', 'Escuelas y Colegios, Universidades, Guarderías, Idiomas, Regularización, Tutorías y Capacitación Empresarial'],
    'deportes-y-fitness' => ['Deportes y Fitness', 'Gimnasios y CrossFit, Yoga y Pilates, Artes Marciales y Box, Baile, Canchas y Escuelas Deportivas'],
    'mascotas' => ['Mascotas', 'Veterinarias, Estética Canina y Felina, Tiendas para Mascotas, Pensiones, Adiestramiento y Paseadores'],
    'eventos-y-fiestas' => ['Eventos y Fiestas', 'Salones y Jardines, Fiestas Infantiles, Wedding Planners, Fotografía y Video, Cabinas y DJs'],
    'entretenimiento-y-vida-nocturna' => ['Entretenimiento y Vida Nocturna', 'Centros de Entretenimiento, Boliches, Billares, Videojuegos, Escape Rooms, Karaokes, Antros y Casinos'],
    'turismo-y-hospedaje' => ['Turismo y Hospedaje', 'Hoteles, Hostales, Cabañas, Agencias de Viajes, Tours, Guías, Experiencias y Transporte Turístico'],
    'tecnologia' => ['Tecnología', 'Reparación y venta de equipos, Desarrollo Web y de Software, IA y Automatización para Negocios'],
    'transporte-y-logistica' => ['Transporte y Logística', 'Fletes, Mudanzas, Mensajería, Transporte de Carga, Transporte de Personal, Taxis y Almacenaje'],
    'bienes-raices-e-inmobiliarias' => ['Bienes Raíces e Inmobiliarias', 'Inmobiliarias, Desarrolladoras, Administración, Avalúos, Renta de Espacios y Remates Inmobiliarios'],
    'proveedores-e-industria' => ['Proveedores e Industria', 'Imprentas, Rotulación, Empaques, Uniformes, Bordados, Maquila, Manufactura y Materias Primas'],
    'seguridad' => ['Seguridad', 'Seguridad Privada, Cámaras y Alarmas, Cercas Eléctricas, Rastreo GPS, Extintores y Protección Civil'],
    'servicios-personales' => ['Servicios Personales', 'Lavanderías, Tintorerías, Sastres, Reparación de Calzado, Funerarias, Apoyo Doméstico y Copiado'],
    'otros-servicios' => ['Otros Servicios', 'Encuentra servicios locales especializados que no pertenecen a otra categoría.'],
];

$businesses = [
    ['slug' => 'clinica-nova', 'name' => 'Clínica Nova', 'category' => 'salud-y-bienestar', 'city' => 'merida-yucatan', 'place' => 'Mérida, Yucatán', 'desc' => 'Odontología integral con atención cercana y tecnología moderna.', 'initials' => 'CN', 'rating' => '4.9', 'phone' => '529991234567'],
    ['slug' => 'norte-arquitectura', 'name' => 'Norte Arquitectura', 'category' => 'construccion-y-remodelacion', 'city' => 'monterrey-nuevo-leon', 'place' => 'Monterrey, Nuevo León', 'desc' => 'Diseño y construcción de espacios que se sienten tuyos.', 'initials' => 'NA', 'rating' => '4.8', 'phone' => '528112345678'],
    ['slug' => 'conta-clara', 'name' => 'Conta Clara', 'category' => 'servicios-profesionales', 'city' => 'guadalajara-jalisco', 'place' => 'Guadalajara, Jalisco', 'desc' => 'Contabilidad simple y acompañamiento fiscal para PyMEs.', 'initials' => 'CC', 'rating' => '5.0', 'phone' => '523312345678'],
    ['slug' => 'alma-estudio', 'name' => 'Alma Estudio', 'category' => 'belleza-y-cuidado-personal', 'city' => 'ciudad-de-mexico-ciudad-de-mexico', 'place' => 'Ciudad de México', 'desc' => 'Cuidado personal consciente en un espacio para pausar.', 'initials' => 'AE', 'rating' => '4.7', 'phone' => '525512345678'],
    ['slug' => 'taller-37', 'name' => 'Taller 37', 'category' => 'automotriz', 'city' => 'queretaro-queretaro', 'place' => 'Querétaro, Querétaro', 'desc' => 'Diagnóstico claro, mantenimiento honesto y entrega puntual.', 'initials' => 'T37', 'rating' => '4.9', 'phone' => '524421234567'],
    ['slug' => 'lumen-eventos', 'name' => 'Lumen Eventos', 'category' => 'eventos-y-fiestas', 'city' => 'puebla-puebla', 'place' => 'Puebla, Puebla', 'desc' => 'Planeación, ambientación y coordinación para celebrar sin estrés.', 'initials' => 'LE', 'rating' => '4.8', 'phone' => '522221234567'],
];

$landings = [
    ['slug' => 'transformacion-digital', 'title' => 'Transformación digital integral para empresas que quieren operar mejor, decidir con datos y crecer con más control.', 'headline' => 'Transforma tu empresa con una dirección clara.', 'business' => 'ASX Transformación', 'category' => 'tecnologia', 'categoryLabel' => 'Consultoría empresarial', 'desc' => 'Diagnosticamos tu situación actual y coordinamos estrategia, procesos, personas, experiencia del cliente, automatización y tecnología en una hoja de ruta clara.', 'preview' => 'transformacion-digital.webp', 'theme' => 'midnight', 'cta' => 'Evaluar mi empresa', 'promise' => 'Un plan de transformación. Varios frentes. Una misma dirección.'],
    ['slug' => 'consultoriohomeopaticovizcaino', 'title' => 'Consultorio homeopático Vizcaíno', 'headline' => 'Consulta personalizada para cuidar de tu salud.', 'business' => 'Consultorio Vizcaíno', 'category' => 'salud-y-bienestar', 'categoryLabel' => 'Salud y Bienestar', 'desc' => 'Una valoración individual para entender qué necesita tu caso y acompañar tu bienestar con un enfoque cercano.', 'preview' => 'consultoriohomeopaticovizcaino.webp', 'theme' => 'sage', 'cta' => 'Agendar valoración', 'promise' => 'Tu historia clínica es única. Tu acompañamiento también debe serlo.'],
    ['slug' => 'ruta-charra', 'title' => 'Ruta charra', 'headline' => 'Vive México desde sus caminos y tradiciones.', 'business' => 'Ruta Charra', 'category' => 'turismo-y-hospedaje', 'categoryLabel' => 'Tours, Guías y Experiencias', 'desc' => 'Una experiencia para descubrir paisajes, cultura, gastronomía y momentos que se recuerdan mucho después del viaje.', 'preview' => 'ruta-charra.webp', 'theme' => 'terracotta', 'cta' => 'Conocer la ruta', 'promise' => 'No es solamente un recorrido. Es una historia que vas a vivir.'],
    ['slug' => 'mejor-hosting-mexico', 'title' => 'Hosting de México para proyectos que quieren crecer', 'headline' => 'Tu página necesita un lugar preparado para crecer.', 'business' => 'Nube Norte', 'category' => 'tecnologia', 'categoryLabel' => 'Desarrollo Web y de Software', 'desc' => 'Hosting, dominios y correo profesional para emprendedores, profesionales y empresas que quieren construir una presencia sólida.', 'preview' => 'mejor-hosting-mexico.webp', 'theme' => 'electric', 'cta' => 'Conocer soluciones', 'promise' => 'Velocidad, seguridad y soporte para publicar con confianza.'],
    ['slug' => 'metricool', 'title' => 'La mejor herramienta para administrar redes sociales', 'headline' => 'Todo tu marketing digital, en un solo lugar.', 'business' => 'Métrica Uno', 'category' => 'servicios-profesionales', 'categoryLabel' => 'Marketing y Publicidad', 'desc' => 'Gestiona redes sociales, analiza el tráfico de tu web y optimiza campañas desde un panel claro que reúne todo lo importante.', 'preview' => 'metricool.webp', 'theme' => 'violet', 'cta' => 'Organizar mi marketing', 'promise' => 'Menos pestañas abiertas. Más tiempo para crear y decidir.'],
    ['slug' => 'lozzania', 'title' => 'Lozzania', 'headline' => 'La música que convierte una celebración en recuerdo.', 'business' => 'Grupo Lozzania', 'category' => 'eventos-y-fiestas', 'categoryLabel' => 'Grupos Musicales y Bandas', 'desc' => 'Una banda orquestal con energía, repertorio y presencia para crear el ambiente perfecto en cada celebración.', 'preview' => 'lozzania.webp', 'theme' => 'plum', 'cta' => 'Consultar disponibilidad', 'promise' => 'Tu evento tiene un momento inolvidable. Nosotros le ponemos música.'],
];

$landingAliases = [
    'consulta-homeopatica' => 'consultoriohomeopaticovizcaino',
    'hosting-mexico' => 'mejor-hosting-mexico',
    'marketing-en-un-solo-lugar' => 'metricool',
    'coworking-leon' => 'transformacion-digital',
];

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$rawPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';
$query = $_GET;

if ($rawPath !== '/' && str_ends_with($rawPath, '/')) {
    redirect(rtrim($rawPath, '/'));
}
if (preg_match('~^/landing/([a-z0-9]+(?:-[a-z0-9]+)*)$~', $rawPath, $legacy)) {
    redirect('/' . ($landingAliases[$legacy[1]] ?? $legacy[1]));
}
if (str_contains($rawPath, '..') || preg_match('/[A-Z\x{00C0}-\x{017F}]/u', rawurldecode($rawPath)) || rawurldecode($rawPath) !== $rawPath) {
    renderNotFound($categories);
}

$path = trim($rawPath, '/');
$segments = $path === '' ? [] : explode('/', $path);
if (count($segments) > 2) renderNotFound($categories);
if (isset($landingAliases[$path])) redirect('/' . $landingAliases[$path]);

if ($rawPath === '/robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nAllow: /\nDisallow: /buscar\nSitemap: " . BASE_URL . "/sitemap.xml\n";
    exit;
}
if ($rawPath === '/sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    $cityUrls = array_values(array_unique(array_map(fn($b) => $b['category'] . '/' . $b['city'], $businesses)));
    $urls = ['', 'categorias', ...array_keys($categories), ...$cityUrls, ...array_map(fn($b) => '@' . $b['slug'], $businesses), ...array_column($landings, 'slug'), 'impulsa-tu-negocio'];
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    $lastModified = date('Y-m-d', (int)filemtime(__FILE__));
    foreach ($urls as $url) echo '  <url><loc>' . e(BASE_URL . '/' . $url) . '</loc><lastmod>' . $lastModified . '</lastmod></url>' . "\n";
    echo '</urlset>';
    exit;
}

match (true) {
    $path === '' => renderHome($categories, $landings, $businesses),
    $path === 'categorias' => renderCategories($categories),
    $path === 'buscar' => renderSearch($categories, $businesses, (string)($query['q'] ?? '')),
    $path === 'ingresar' => renderSignIn(),
    $path === 'cuenta' => renderAccount(),
    $path === 'privacidad' => renderLegal('Aviso de privacidad', privacyCopy()),
    $path === 'terminos' => renderLegal('Términos de uso', termsCopy()),
    $path === 'contacto' => renderContact(),
    str_starts_with($path, '@') && count($segments) === 1 => renderProfile(substr($path, 1), $businesses, $categories),
    count($segments) === 2 && isset($categories[$segments[0]]) => renderCategoryCity($segments[0], $segments[1], $categories, $businesses),
    count($segments) === 1 && isset($categories[$path]) => renderCategory($path, $categories, $businesses),
    count($segments) === 1 && current(array_filter($landings, fn($landing) => $landing['slug'] === $path)) => renderPublishedLanding($path, $landings, $categories),
    $path === 'impulsa-tu-negocio' => renderLanding(isset($query['c'])),
    $path === 'pagina-retirada' => renderGone(),
    default => renderNotFound($categories),
};

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . $path, true, 301); exit; }
function seoDescription(string $copy): string {
    if (mb_strlen($copy) <= 158) return $copy;
    $short = mb_substr($copy, 0, 157);
    $lastSpace = mb_strrpos($short, ' ');
    return rtrim(mb_substr($short, 0, $lastSpace ?: 157), ',.;: ') . '…';
}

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
    if (str_contains($robots, 'noindex')) header('X-Robots-Tag: ' . $robots);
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
      <a class="button button--ghost" href="/ingresar" data-account-link>Iniciar sesión</a>
    </div>
  </nav>
</header>
<?php }

function renderFooter(): void { ?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div><img src="/img/logoasx-dark.png" width="120" height="40" alt="ASX"><p class="top-gap">Encuentra negocios locales, guarda tus favoritos y vuelve a tus búsquedas cuando quieras.</p><a class="button footer-cta" href="https://control.mx/registro">Crea tu página gratis</a></div>
    <div><h3>Descubre</h3><ul><li><a href="/categorias">Categorías</a></li><li><a href="/buscar">Buscar negocios</a></li><li><a href="/salud-y-bienestar">Salud y Bienestar</a></li><li><a href="/servicios-profesionales">Servicios Profesionales</a></li></ul></div>
    <div><h3>Tu cuenta</h3><ul><li><a href="/ingresar">Iniciar sesión</a></li><li><a href="/cuenta#favoritos">Favoritos</a></li><li><a href="/cuenta#historial">Historial de búsqueda</a></li><li><a href="https://control.mx/ingresar">Administrar en Control.mx</a></li></ul></div>
    <div><h3>Legal</h3><ul><li><a href="/privacidad">Privacidad y ARCO</a></li><li><a href="/terminos">Términos</a></li><li><a href="/contacto">Contacto</a></li></ul></div>
  </div>
  <div class="container footer-bottom"><span>© <?= date('Y') ?> ASX. Hecho en México.</span><span>Sin cookies publicitarias propias.</span></div>
</footer>
<?php }

function renderHome(array $categories, array $landings, array $businesses): never {
    $homeSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            ['@type' => 'WebSite', '@id' => BASE_URL . '/#website', 'name' => 'ASX', 'url' => BASE_URL . '/', 'inLanguage' => 'es-MX', 'potentialAction' => ['@type' => 'SearchAction', 'target' => BASE_URL . '/buscar?q={search_term_string}', 'query-input' => 'required name=search_term_string']],
            ['@type' => 'Organization', '@id' => BASE_URL . '/#organization', 'name' => 'ASX', 'url' => BASE_URL . '/', 'logo' => ['@type' => 'ImageObject', 'url' => BASE_URL . '/img/circulogo.png', 'width' => 200, 'height' => 200]],
            ['@type' => 'ItemList', 'name' => 'Categorías de negocios en ASX', 'numberOfItems' => count($categories), 'itemListElement' => array_map(fn($slug, $category, $position) => ['@type' => 'ListItem', 'position' => $position + 1, 'name' => $category[0], 'url' => BASE_URL . '/' . $slug], array_keys($categories), array_values($categories), array_keys(array_values($categories)))],
        ],
    ];
    pageStart(['title' => 'ASX — Negocios y servicios locales en México', 'description' => 'Encuentra negocios locales por categoría, descubre sus páginas y guarda tus favoritos en ASX.', 'path' => '/', 'schema' => $homeSchema]); ?>
<section class="home-categories section">
  <div class="container">
    <div class="home-intro"><div><span class="eyebrow">Explora por categoría</span><h1>Encuentra lo que necesitas, cerca de ti.</h1><p>Descubre negocios y servicios locales con información clara y contacto directo.</p></div><form class="search-box" action="/buscar" role="search" data-search-form><label class="sr-only" for="home-search">¿Qué estás buscando?</label><input id="home-search" name="q" required placeholder="Ej. dentista, arquitecto, contador…"><button class="button" type="submit">Buscar negocios</button></form></div>
    <div class="grid category-grid"><?php $position = 0; foreach ($categories as $slug => $category) { categoryCard($slug, $category, $position++); } ?></div>
  </div>
</section>
<section class="section section--wash" aria-labelledby="latest-landings">
  <div class="container"><div class="section-head"><span class="eyebrow">Páginas recientes</span><h2 id="latest-landings">Nuevas páginas para descubrir</h2><p>Conoce servicios, promociones y propuestas publicadas recientemente.</p></div><div class="grid grid--3"><?php foreach ($landings as $landing) landingCard($landing, $categories); ?></div></div>
</section>
<section class="section" aria-labelledby="latest-businesses">
  <div class="container"><div class="section-head"><span class="eyebrow">Negocios recientes</span><h2 id="latest-businesses">Los últimos en sumarse a ASX</h2><p>Explora negocios recién publicados y guarda los que quieras volver a visitar.</p></div><div class="grid grid--3"><?php foreach (array_slice($businesses, 0, 6) as $business) businessCard($business); ?></div></div>
</section>
<?php pageEnd();
}

function categoryCard(string $slug, array $category, int $position = 5): void { ?>
<article class="category-card">
  <img src="/img/categories/<?= e($slug) ?>.webp" width="160" height="160" alt="" aria-hidden="true" <?= $position > 3 ? 'loading="lazy" decoding="async"' : 'fetchpriority="high"' ?>>
  <div><h3><a class="card-link" href="/<?= e($slug) ?>"><?= e($category[0]) ?></a></h3><p><?= e($category[1]) ?></p></div><span class="category-arrow" aria-hidden="true">→</span>
</article>
<?php }

function landingCard(array $landing, array $categories): void { ?>
<article class="landing-card">
  <a class="landing-card__link" href="/<?= e($landing['slug']) ?>">
    <span class="landing-card__preview"><img src="/img/landings/<?= e($landing['preview']) ?>" width="600" height="315" alt="Vista previa de <?= e($landing['title']) ?>" loading="lazy" decoding="async"></span>
    <span class="landing-card__copy"><span class="card-kicker"><?= e($landing['categoryLabel']) ?></span><strong><?= e($landing['title']) ?></strong><span class="landing-card__description"><?= e($landing['desc']) ?></span><small><?= e($landing['business']) ?> · Ver landing →</small></span>
  </a>
</article>
<?php }

function businessCard(array $business): void { ?>
<article class="card business-card" data-search-item data-business-slug="<?= e($business['slug']) ?>" data-business-name="<?= e($business['name']) ?>" data-business-place="<?= e($business['place']) ?>">
  <div class="business-logo" aria-hidden="true"><?= e($business['initials']) ?></div>
  <div class="stack"><div><h3><a class="card-link" href="/@<?= e($business['slug']) ?>"><?= e($business['name']) ?></a></h3><p><?= e($business['place']) ?></p></div><p><?= e($business['desc']) ?></p><div class="pill-row"><span class="pill"><span class="stars">★</span>&nbsp;<?= e($business['rating']) ?></span><span class="pill">Respuesta rápida</span></div></div>
  <button class="favorite" data-favorite aria-label="Guardar <?= e($business['name']) ?>" aria-pressed="false">♡</button>
</article>
<?php }

function renderCategories(array $categories): never {
    $items = array_map(fn($slug, $value) => ['@type' => 'ListItem', 'position' => array_search($slug, array_keys($categories), true) + 1, 'name' => $value[0], 'url' => BASE_URL . '/' . $slug], array_keys($categories), $categories);
    pageStart(['title' => 'Categorías de negocios en México | ASX', 'description' => 'Explora negocios mexicanos por categoría y encuentra especialistas cerca de ti.', 'path' => '/categorias', 'schema' => ['@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $items]]); ?>
<section class="page-hero"><div class="container"><nav class="breadcrumbs"><a href="/">Inicio</a><span>›</span><span>Categorías</span></nav><span class="eyebrow">Directorio ASX</span><h1>Explora por categoría</h1><p>Una manera simple de encontrar el negocio adecuado para lo que necesitas.</p></div></section>
<section class="section"><div class="container"><div class="grid category-grid"><?php $position = 0; foreach ($categories as $slug => $category) { categoryCard($slug, $category, $position++); } ?></div></div></section>
<?php pageEnd();
}

function renderCategory(string $slug, array $categories, array $businesses): never {
    $category = $categories[$slug];
    $matches = array_values(array_filter($businesses, fn($business) => $business['category'] === $slug));
    pageStart(['title' => $category[0] . ' en México | ASX', 'description' => seoDescription($category[1] . '. Compara opciones y contacta directamente.'), 'path' => '/' . $slug, 'schema' => ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type'=>'ListItem','position'=>1,'name'=>'Inicio','item'=>BASE_URL],['@type'=>'ListItem','position'=>2,'name'=>$category[0],'item'=>BASE_URL.'/'.$slug]]]]); ?>
<section class="page-hero"><div class="container"><nav class="breadcrumbs"><a href="/">Inicio</a><span>›</span><a href="/categorias">Categorías</a><span>›</span><span><?= e($category[0]) ?></span></nav><img class="category-hero-icon" src="/img/categories/<?= e($slug) ?>.webp" width="160" height="160" alt="" aria-hidden="true"><h1><?= e($category[0]) ?></h1><p><?= e($category[1]) ?></p></div></section>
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

function renderSignIn(): never {
    pageStart(['title'=>'Iniciar sesión en ASX','description'=>'Accede a ASX para conservar tus negocios favoritos y tu historial de búsqueda.','path'=>'/ingresar','robots'=>'noindex, follow','noStore'=>true]); ?>
<section class="account-shell section"><div class="container auth-layout"><div class="auth-promise"><span class="eyebrow">Tu ASX, siempre contigo</span><h1>Guarda lo que te interesa.</h1><p>Inicia sesión para conservar tus negocios favoritos y volver a tus búsquedas desde cualquier dispositivo cuando conectemos tu cuenta.</p><ul class="benefit-list"><li><span>♥</span><div><strong>Negocios favoritos</strong><p>Marca con un corazón los lugares que quieres recordar.</p></div></li><li><span>⌕</span><div><strong>Historial de búsqueda</strong><p>Retoma rápidamente los servicios y ciudades que consultaste.</p></div></li><li><span>✓</span><div><strong>Una sola cuenta</strong><p>La misma identidad podrá utilizarse en ASX y Control.mx, con permisos separados.</p></div></li></ul></div><div class="card auth-card"><h2>Iniciar sesión</h2><p>Esta interfaz conserva la sesión únicamente en este dispositivo.</p><form class="stack" data-signin-form><label>Correo electrónico<input name="email" type="email" required autocomplete="email" placeholder="tu@correo.mx"></label><label>Contraseña<input name="password" type="password" required minlength="6" autocomplete="current-password" placeholder="••••••••"></label><button class="button" type="submit">Entrar a ASX</button><p class="form-status" data-auth-status role="status" aria-live="polite"></p></form><a class="text-link" href="https://control.mx/recuperar">¿Olvidaste tu contraseña?</a></div></div></section>
<?php pageEnd();
}

function renderAccount(): never {
    pageStart(['title'=>'Mi cuenta | ASX','description'=>'Consulta tus favoritos y tu historial de búsqueda en ASX.','path'=>'/cuenta','robots'=>'noindex, nofollow, noarchive','noStore'=>true]); ?>
<section class="account-head"><div class="container"><span class="eyebrow">Mi cuenta ASX</span><h1>Hola, <span data-account-name>visitante</span>.</h1><p>Aquí están tus descubrimientos guardados. Desde ASX no se crean ni administran páginas de negocio.</p></div></section>
<section class="section"><div class="container">
  <div class="empty" data-account-logged-out hidden><span class="empty-icon">♡</span><h2>Inicia sesión para ver tu cuenta</h2><p>Tus favoritos y búsquedas aparecerán aquí.</p><a class="button" href="/ingresar">Iniciar sesión</a></div>
  <div class="account-grid" data-account-content hidden>
    <section class="card account-panel" id="favoritos"><div class="panel-heading"><div><span class="card-kicker">Tu selección</span><h2>Negocios favoritos</h2></div><span class="count-badge" data-favorite-count>0</span></div><div class="saved-list" data-favorite-list></div><div class="empty compact-empty" data-favorite-empty><span class="empty-icon">♡</span><h3>Aún no tienes favoritos</h3><p>Usa el corazón de cualquier negocio para guardarlo aquí.</p><a href="/buscar">Buscar negocios →</a></div></section>
    <section class="card account-panel" id="historial"><div class="panel-heading"><div><span class="card-kicker">Consultas recientes</span><h2>Historial de búsqueda</h2></div><button class="text-button" type="button" data-clear-history>Limpiar</button></div><div class="history-list" data-history-list></div><div class="empty compact-empty" data-history-empty><span class="empty-icon">⌕</span><h3>Tu historial está vacío</h3><p>Las búsquedas que hagas después de iniciar sesión aparecerán aquí.</p></div></section>
    <aside class="card account-profile"><span class="avatar" data-account-initial>A</span><h2 data-account-email>Cuenta ASX</h2><p>Tu cuenta de visitante solo conserva favoritos e historial dentro del portal.</p><button class="button button--ghost" type="button" data-signout>Cerrar sesión</button></aside>
  </div>
</div></section>
<?php pageEnd();
}

function renderPublishedLanding(string $slug, array $landings, array $categories): never {
    $landing = current(array_filter($landings, fn($item) => $item['slug'] === $slug));
    if (!$landing) renderNotFound($categories);
    $content = [
        'midnight' => ['intro'=>'La tecnología solo crea valor cuando estrategia, operación y personas avanzan juntas. Empezamos por entender el punto de partida y convertimos las prioridades en un plan ejecutable.','features'=>[['Diagnóstico integral','Identificamos fricciones, oportunidades y capacidades reales.'],['Hoja de ruta','Ordenamos iniciativas por impacto, esfuerzo y dependencia.'],['Ejecución coordinada','Conectamos procesos, datos, automatización y adopción.']], 'steps'=>['Entender el punto de partida','Definir prioridades medibles','Implementar y demostrar resultados']],
        'sage' => ['intro'=>'La consulta comienza escuchando. Revisamos antecedentes, síntomas y hábitos para proponer un acompañamiento responsable y adaptado a cada persona.','features'=>[['Valoración individual','Tiempo para conocer tu historia y el motivo de consulta.'],['Enfoque integral','Una mirada que considera hábitos, contexto y bienestar.'],['Seguimiento cercano','Indicaciones claras y revisión de tu evolución.']], 'steps'=>['Agenda tu valoración','Comparte tu historia clínica','Recibe orientación y seguimiento']],
        'terracotta' => ['intro'=>'Diseñamos recorridos que conectan a las personas con los paisajes, sabores y tradiciones de México de una forma cercana, tranquila y auténtica.','features'=>[['Rutas con identidad','Lugares elegidos por su historia, comunidad y belleza.'],['Grupos pequeños','Más tiempo para descubrir y menos prisa por avanzar.'],['Experiencias locales','Sabores, relatos y encuentros que no caben en una guía.']], 'steps'=>['Elige tu experiencia','Confirma fecha y participantes','Prepárate para vivir la ruta']],
        'electric' => ['intro'=>'Tu proyecto merece una infraestructura simple de administrar y preparada para responder cuando aumenten las visitas, los contenidos o las necesidades del equipo.','features'=>[['Rendimiento constante','Recursos optimizados para servir tu sitio con rapidez.'],['Seguridad esencial','Protección, respaldos y buenas prácticas desde el inicio.'],['Soporte humano','Ayuda clara para publicar, migrar y resolver dudas.']], 'steps'=>['Define el tipo de proyecto','Elige capacidad y servicios','Publica con acompañamiento']],
        'violet' => ['intro'=>'Centraliza el trabajo diario y convierte tus datos en decisiones. Planifica contenidos, revisa campañas y entiende resultados sin saltar entre múltiples herramientas.','features'=>[['Planificación visual','Organiza contenido, fechas y canales en un calendario.'],['Analítica clara','Compara crecimiento, alcance y rendimiento.'],['Campañas conectadas','Reúne redes, web y publicidad en una sola lectura.']], 'steps'=>['Conecta tus canales','Organiza el calendario','Mide, aprende y optimiza']],
        'plum' => ['intro'=>'Cada celebración tiene una energía propia. Construimos el repertorio, los momentos y la presencia escénica para que la música acompañe de verdad a tus invitados.','features'=>[['Repertorio versátil','Música para recibir, emocionar, cantar y bailar.'],['Producción cuidada','Sonido, montaje y coordinación para cada espacio.'],['Energía en vivo','Una interpretación que conecta con todos los invitados.']], 'steps'=>['Cuéntanos sobre tu evento','Diseñamos el repertorio','Vive una noche inolvidable']],
    ][$landing['theme']];
    $canonical = BASE_URL . '/' . $landing['slug'];
    $preview = BASE_URL . '/img/landings/' . $landing['preview'];
    $themeColors = ['midnight'=>'#07182f','sage'=>'#e9eee5','terracotta'=>'#b95736','electric'=>'#075cff','violet'=>'#7654d6','plum'=>'#54153c'];
    $words = preg_split('/\s+/u', $landing['business']);
    $brandMark = mb_strtoupper(mb_substr($words[0] ?? 'A', 0, 1) . mb_substr($words[1] ?? '', 0, 1));
    $schema = ['@context'=>'https://schema.org','@graph'=>[['@type'=>'WebPage','name'=>$landing['title'],'description'=>$landing['desc'],'url'=>$canonical,'inLanguage'=>'es-MX','primaryImageOfPage'=>['@type'=>'ImageObject','url'=>$preview,'width'=>600,'height'=>315]],['@type'=>'Service','name'=>$landing['headline'],'description'=>$landing['desc'],'provider'=>['@type'=>'Organization','name'=>$landing['business']],'areaServed'=>['@type'=>'Country','name'=>'México']]]];
    $nonce = base64_encode(random_bytes(16));
    header("Content-Security-Policy: default-src 'self'; img-src 'self'; style-src 'self'; script-src 'nonce-{$nonce}'; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; upgrade-insecure-requests");
    header('Cache-Control: public, max-age=300, stale-while-revalidate=86400');
    ?>
<!doctype html>
<html lang="es-MX">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <title><?= e($landing['title']) ?> | <?= e($landing['business']) ?></title>
  <meta name="description" content="<?= e(seoDescription($landing['desc'])) ?>">
  <meta name="robots" content="index, follow, max-image-preview:large">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:locale" content="es_MX"><meta property="og:type" content="website"><meta property="og:title" content="<?= e($landing['title']) ?>"><meta property="og:description" content="<?= e(seoDescription($landing['desc'])) ?>"><meta property="og:url" content="<?= e($canonical) ?>"><meta property="og:image" content="<?= e($preview) ?>"><meta property="og:image:width" content="600"><meta property="og:image:height" content="315"><meta name="twitter:card" content="summary_large_image">
  <meta name="theme-color" content="<?= e($themeColors[$landing['theme']]) ?>">
  <link rel="icon" href="/img/favicon.png" type="image/png">
  <link rel="preload" href="/assets/landing.css" as="style"><link rel="stylesheet" href="/assets/landing.css">
  <link rel="preload" href="/img/landings/<?= e($landing['preview']) ?>" as="image" type="image/webp" fetchpriority="high">
  <script type="application/ld+json" nonce="<?= e($nonce) ?>"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body class="lp lp--<?= e($landing['theme']) ?>">
<a class="lp-skip" href="#contenido">Saltar al contenido</a>
<header class="lp-header"><div class="lp-wrap lp-header__inner"><a class="lp-brand" href="#inicio" aria-label="<?= e($landing['business']) ?>, inicio"><span aria-hidden="true"><?= e($brandMark) ?></span><strong><?= e($landing['business']) ?></strong></a><a class="lp-header__cta" href="#contacto"><?= e($landing['cta']) ?></a></div></header>
<main id="contenido">
  <section class="lp-hero" id="inicio"><div class="lp-wrap lp-hero__grid"><div class="lp-hero__copy"><span class="lp-kicker"><?= e($landing['categoryLabel']) ?></span><h1><?= e($landing['headline']) ?></h1><p><?= e($landing['desc']) ?></p><div class="lp-actions"><a class="lp-button" href="#contacto"><?= e($landing['cta']) ?></a><a class="lp-text-link" href="#propuesta">Conoce la propuesta <span aria-hidden="true">↓</span></a></div></div><figure class="lp-hero__media"><img src="/img/landings/<?= e($landing['preview']) ?>" width="600" height="315" alt="<?= e($landing['headline']) ?>" fetchpriority="high"><figcaption><?= e($landing['business']) ?></figcaption></figure></div></section>
  <section class="lp-statement" id="propuesta"><div class="lp-wrap lp-narrow"><span class="lp-kicker">Nuestra manera de trabajar</span><h2><?= e($landing['promise']) ?></h2><p><?= e($content['intro']) ?></p></div></section>
  <section class="lp-benefits"><div class="lp-wrap"><div class="lp-section-heading"><span class="lp-kicker">Lo que puedes esperar</span><h2>Una experiencia pensada alrededor de tu objetivo.</h2></div><div class="lp-benefit-grid"><?php foreach ($content['features'] as $position => $feature): ?><article><span>0<?= $position + 1 ?></span><h3><?= e($feature[0]) ?></h3><p><?= e($feature[1]) ?></p></article><?php endforeach; ?></div></div></section>
  <section class="lp-process"><div class="lp-wrap lp-process__grid"><div><span class="lp-kicker">Así comenzamos</span><h2>De la primera conversación al siguiente paso.</h2></div><ol><?php foreach ($content['steps'] as $step): ?><li><span><?= e($step) ?></span></li><?php endforeach; ?></ol></div></section>
  <section class="lp-contact" id="contacto"><div class="lp-wrap lp-contact__card"><div><span class="lp-kicker">Hablemos</span><h2><?= e($landing['cta']) ?></h2><p>Cuéntanos qué necesitas. Te responderemos con información clara para que puedas decidir el siguiente paso.</p></div><a class="lp-button lp-button--light" href="mailto:hola@asx.mx?subject=<?= rawurlencode($landing['business'] . ' — ' . $landing['cta']) ?>">Escribir ahora</a></div></section>
</main>
<footer class="lp-footer"><div class="lp-wrap"><span>© <?= date('Y') ?> <?= e($landing['business']) ?></span><a href="/">Publicado con ASX</a><a href="/privacidad">Privacidad</a></div></footer>
</body>
</html>
<?php exit;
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
