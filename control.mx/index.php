<?php
declare(strict_types=1);

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self'; connect-src 'self'; font-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'; upgrade-insecure-requests");

require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/pages.php';

$path = '/' . trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
if ($path === '//') $path = '/';
if ($path === '/') { header('Location: /inicio', true, 302); exit; }
if ($path !== '/' && str_ends_with($path, '/')) { header('Location: ' . rtrim($path, '/'), true, 301); exit; }

$authRoutes = [
    '/ingresar' => ['Ingresar', 'signin'], '/registro' => ['Crear cuenta', 'signup'],
    '/recuperar' => ['Recuperar contraseña', 'recover'], '/verificar' => ['Verifica tu correo', 'verify'],
    '/dos-pasos' => ['Verificación en dos pasos', 'mfa'],
];

if (isset($authRoutes[$path])) renderAuth($authRoutes[$path][0], $authRoutes[$path][1]);
if ($path === '/onboarding') renderOnboarding();

$routes = [
    '/inicio' => ['Inicio', 'Tu siguiente mejor acción, en un vistazo.', 'dashboard', 'Inicio'],
    '/contactos' => ['Contactos', 'Todas tus relaciones comerciales, ordenadas.', 'contacts', 'Contactos'],
    '/contactos/nuevo' => ['Nuevo contacto', 'Guarda una persona y empieza su historia.', 'contact-form', 'Contactos'],
    '/contactos/importar' => ['Importar contactos', 'Sube tu archivo, revisa el mapeo y confirma.', 'import', 'Contactos'],
    '/contactos/empresas' => ['Empresas', 'Organizaciones asociadas a tus contactos.', 'companies', 'Contactos'],
    '/contactos/listas' => ['Listas', 'Segmentos estáticos y activos que se mantienen al día.', 'lists', 'Contactos'],
    '/contactos/tareas' => ['Tareas', 'Lo pendiente, con responsable y fecha.', 'tasks', 'Contactos'],
    '/contactos/propiedades' => ['Propiedades de contacto', 'Campos propios, tipados y reutilizables.', 'properties', 'Contactos'],
    '/empresa' => ['Ficha de empresa', 'La identidad que se comparte en todas tus páginas.', 'brand', 'Empresa'],
    '/paginas' => ['Páginas', 'Crea, publica y mejora páginas que convierten.', 'landings', 'Páginas'],
    '/paginas/plantillas' => ['Plantillas', 'Empieza siempre con una estructura completa.', 'templates', 'Páginas'],
    '/paginas/nueva' => ['Crear página', 'Cuéntanos el objetivo; ASX arma el primer borrador.', 'landing-create', 'Páginas'],
    '/paginas/recursos' => ['Biblioteca de recursos', 'Imágenes ligeras, seguras y listas para tus páginas.', 'assets', 'Páginas'],
    '/formularios' => ['Formularios', 'Convierte visitas en contactos sin perder contexto.', 'forms', 'Formularios'],
    '/formularios/nuevo' => ['Nuevo formulario', 'Elige campos y conéctalo a tu proceso.', 'form-builder', 'Formularios'],
    '/embudo' => ['Embudo comercial', 'Mueve cada oportunidad hacia el siguiente paso.', 'pipeline', 'Embudo'],
    '/embudo/configuracion' => ['Configurar embudo', 'Etapas, reglas y motivos para tu proceso real.', 'pipeline-settings', 'Embudo'],
    '/ligas' => ['Ligas rastreadas', 'Sabe cuándo abren una propuesta y actúa a tiempo.', 'links', 'Ligas'],
    '/ligas/nueva' => ['Nueva liga rastreada', 'Conecta una persona con una página y una campaña.', 'link-create', 'Ligas'],
    '/ligas/lote' => ['Ligas por lote', 'Prepara hasta 250 ligas y expórtalas para WhatsApp.', 'link-batch', 'Ligas'],
    '/estadisticas' => ['Estadísticas', 'Entiende qué funciona y qué cambiar ahora.', 'analytics', 'Estadísticas'],
    '/estadisticas/reportes' => ['Reportes', 'Comparte resultados claros con tu equipo o cliente.', 'reports', 'Estadísticas'],
    '/estadisticas/grabaciones' => ['Grabaciones de sesión', 'Reproduce recorridos con campos siempre enmascarados.', 'recordings', 'Estadísticas'],
    '/campanas' => ['Campañas', 'Agrupa páginas, ligas y resultados por iniciativa.', 'campaigns', 'Estadísticas'],
    '/automatizaciones' => ['Automatizaciones', 'Disparador, condición y acción; sin procesos interminables.', 'automations', 'Automatizaciones'],
    '/secuencias' => ['Secuencias', 'Seguimientos autorizados, pausables y medibles.', 'sequences', 'Automatizaciones'],
    '/experimentos' => ['Pruebas A/B', 'Compara una sola hipótesis con una meta clara.', 'experiments', 'Automatizaciones'],
    '/mensajes' => ['Canales y mensajes', 'Correo transaccional y WhatsApp bajo consentimiento.', 'messages', 'Automatizaciones'],
    '/referidos' => ['Programa de referidos', 'Un mes gratis para ambas partes cuando el referido paga.', 'referrals', 'Ajustes'],
    '/asistente' => ['Asistente ASX', 'Trabajo terminado, editable y siempre bajo tu control.', 'assistant', 'Asistente'],
    '/ayuda' => ['Centro de ayuda', 'Respuestas breves, videos y recorridos dentro del flujo.', 'help', 'Ayuda'],
    '/notificaciones' => ['Notificaciones', 'Actividad importante que merece tu atención.', 'notifications', 'Notificaciones'],
    '/ajustes' => ['Ajustes de organización', 'Datos generales, preferencias y seguridad.', 'settings', 'Ajustes'],
    '/ajustes/equipo' => ['Equipo y permisos', 'Invita personas y define lo que pueden hacer.', 'team', 'Ajustes'],
    '/ajustes/plan' => ['Plan y facturación', 'Uso, límites y comprobantes en pesos mexicanos.', 'billing', 'Ajustes'],
    '/ajustes/integraciones' => ['Conexiones', 'Activa servicios sin lidiar con términos técnicos.', 'integrations', 'Ajustes'],
    '/ajustes/auditoria' => ['Bitácora', 'Quién hizo qué y cuándo, sin huecos.', 'audit', 'Ajustes'],
    '/ajustes/privacidad' => ['Privacidad y datos', 'Consentimientos, derechos ARCO y conservación.', 'privacy', 'Ajustes'],
    '/ajustes/agentes' => ['Acceso para agentes', 'Llaves revocables con el mismo rol y organización.', 'agents', 'Ajustes'],
    '/ajustes/ia' => ['Uso de inteligencia artificial', 'Créditos, tareas, costo y caché por huella.', 'ai-usage', 'Ajustes'],
    '/ajustes/fiscal' => ['Datos fiscales y CFDI', 'Razón social, régimen y comprobantes.', 'tax', 'Ajustes'],
    '/admin' => ['Resumen de plataforma', 'Salud comercial y operativa de ASX.', 'admin-dashboard', 'Administración'],
    '/admin/organizaciones' => ['Organizaciones', 'Plan, consumo, actividad y estado de cada cuenta.', 'admin-orgs', 'Administración'],
    '/admin/moderacion' => ['Moderación', 'Revisa la primera publicación con criterios consistentes.', 'moderation', 'Administración'],
    '/admin/catalogos' => ['Categorías y ciudades', 'Catálogos del portal y textos SEO.', 'catalogs', 'Administración'],
    '/admin/banners' => ['Banners', 'Campañas del portal sin saltos visuales.', 'banners', 'Administración'],
    '/admin/indexacion' => ['Salud de indexación', 'URLs enviadas, indexadas y con incidencias.', 'indexing', 'Administración'],
    '/admin/errores' => ['Errores', 'Problemas agrupados por causa y frecuencia.', 'errors', 'Administración'],
    '/admin/soporte' => ['Soporte y suplantación', 'Acceso temporal, consentido y completamente auditado.', 'support', 'Administración'],
    '/admin/ia' => ['Operación de IA', 'Consumo, costo, calidad y degradación por proveedor.', 'admin-ai', 'Administración'],
];

if (preg_match('~^/contactos/([a-z0-9-]+)$~', $path, $match) && !isset($routes[$path])) renderAppPage(['Contacto', 'Una historia completa, desde el primer mensaje.', 'contact-detail', 'Contactos'], $path);
if (preg_match('~^/paginas/([a-z0-9-]+)/editor$~', $path)) renderAppPage(['Editor de página', 'El borrador se guarda automáticamente.', 'landing-editor', 'Páginas'], $path, true);
if (preg_match('~^/paginas/([a-z0-9-]+)/versiones$~', $path)) renderAppPage(['Versiones de página', 'Recupera cualquier cambio importante.', 'versions', 'Páginas'], $path);
if (preg_match('~^/paginas/([a-z0-9-]+)/seo$~', $path)) renderAppPage(['SEO y publicación', 'Metadatos, URL, vista social y revisión previa.', 'landing-seo', 'Páginas'], $path);
if (preg_match('~^/formularios/([a-z0-9-]+)/editar$~', $path)) renderAppPage(['Editar formulario', 'Campos, destino y mensaje de gracias.', 'form-builder', 'Formularios'], $path);
if (preg_match('~^/formularios/([a-z0-9-]+)/envios$~', $path)) renderAppPage(['Envíos del formulario', 'Cada respuesta conectada con su contacto.', 'submissions', 'Formularios'], $path);
if (preg_match('~^/ligas/([a-z0-9-]+)$~', $path)) renderAppPage(['Detalle de liga', 'Aperturas, tiempo y conversión de esta persona.', 'link-detail', 'Ligas'], $path);
if (preg_match('~^/estadisticas/([a-z0-9-]+)$~', $path)) renderAppPage(['Rendimiento de página', 'Visitas, conversiones y contexto para decidir.', 'landing-analytics', 'Estadísticas'], $path);
if (preg_match('~^/estadisticas/([a-z0-9-]+)/heatmap$~', $path)) renderAppPage(['Mapa de calor', 'Clics y profundidad sobre la versión correcta.', 'heatmap', 'Estadísticas'], $path);
if (preg_match('~^/estadisticas/([a-z0-9-]+)/formulario$~', $path)) renderAppPage(['Análisis de formulario', 'Dónde empiezan, dudan y abandonan.', 'form-analytics', 'Estadísticas'], $path);

if (isset($routes[$path])) renderAppPage($routes[$path], $path, $routes[$path][2] === 'pipeline');
renderControlNotFound();
