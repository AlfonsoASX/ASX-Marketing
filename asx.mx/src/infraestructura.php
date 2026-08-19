<?php
/**
 * robots.txt y sitemaps del portal.
 *
 * El sitemap contiene EXACTAMENTE lo definido en RF-167: portada, /categorias,
 * categorías activas, categoría+ciudad con al menos una landing que la cubra,
 * perfiles activos y landings publicadas. Ninguna URL con 301, 404 o noindex.
 */

declare(strict_types=1);

namespace Asx;

/** Máximo de URLs por archivo de sitemap (RF-167). */
const SITEMAP_LIMITE = 45000;

/** @param array<string,mixed> $datos */
function atenderInfraestructura(string $recurso, array $datos): void
{
    match ($recurso) {
        'robots-txt'       => robots(),
        'sitemap-xml'      => indiceSitemap(),
        'sitemap-segmento' => segmentoSitemap((string) $datos['grupo'], (int) $datos['pagina']),
        default            => http_response_code(404),
    };
}

function robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: public, max-age=86400');

    // En pruebas el portal se cierra por completo: `qa.asx.mx` es noindex.
    if (ASX_ENTORNO !== 'production') {
        echo "User-agent: *\nDisallow: /\n";
        return;
    }

    echo <<<ROBOTS
    User-agent: *
    Allow: /

    # Rutas sin valor de indexación
    Disallow: /buscar
    Disallow: /e
    Disallow: /f
    Disallow: /r/

    # El token de liga rastreada nunca se rastrea ni se indexa
    Disallow: /*?c=
    Disallow: /*&c=

    # Parámetros de listado: la forma canónica es la ruta limpia
    Disallow: /*?orden=
    Disallow: /*&orden=

    Sitemap: {ASX_ORIGEN}/sitemap.xml

    ROBOTS;
}

function indiceSitemap(): void
{
    header('Content-Type: application/xml; charset=utf-8');
    header('Cache-Control: public, max-age=21600');

    $ahora     = date('c');
    $segmentos = [];

    foreach (['portal', 'categorias', 'ciudades', 'perfiles', 'landings'] as $grupo) {
        $total = count(urlsDelGrupo($grupo));
        $paginas = max(1, (int) ceil($total / SITEMAP_LIMITE));
        for ($i = 1; $i <= $paginas; $i++) {
            $segmentos[] = ASX_ORIGEN . "/sitemap-{$grupo}-{$i}.xml";
        }
    }

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($segmentos as $url) {
        echo "  <sitemap><loc>" . htmlspecialchars($url, ENT_XML1) . "</loc><lastmod>{$ahora}</lastmod></sitemap>\n";
    }
    echo '</sitemapindex>';
}

function segmentoSitemap(string $grupo, int $pagina): void
{
    $urls = urlsDelGrupo($grupo);
    if ($urls === []) {
        http_response_code(404);
        return;
    }

    $trozo = array_slice($urls, ($pagina - 1) * SITEMAP_LIMITE, SITEMAP_LIMITE);
    if ($trozo === []) {
        http_response_code(404);
        return;
    }

    header('Content-Type: application/xml; charset=utf-8');
    header('Cache-Control: public, max-age=21600');

    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($trozo as $url) {
        echo '  <url>';
        echo '<loc>' . htmlspecialchars(ASX_ORIGEN . $url['ruta'], ENT_XML1) . '</loc>';
        echo '<lastmod>' . $url['fecha'] . '</lastmod>';
        echo '<changefreq>' . $url['frecuencia'] . '</changefreq>';
        echo '<priority>' . $url['prioridad'] . '</priority>';
        echo "</url>\n";
    }
    echo '</urlset>';
}

/**
 * URLs de cada grupo. La condición de entrada es siempre la misma: la página
 * responde 200, es indexable y su canonical apunta a sí misma.
 *
 * @return list<array{ruta:string, fecha:string, frecuencia:string, prioridad:string}>
 */
function urlsDelGrupo(string $grupo): array
{
    $hoy  = date('Y-m-d');
    $urls = [];

    switch ($grupo) {
        case 'portal':
            $urls[] = ['ruta' => '/',            'fecha' => $hoy, 'frecuencia' => 'daily',   'prioridad' => '1.0'];
            $urls[] = ['ruta' => '/categorias',  'fecha' => $hoy, 'frecuencia' => 'weekly',  'prioridad' => '0.9'];
            $urls[] = ['ruta' => '/precios',     'fecha' => $hoy, 'frecuencia' => 'monthly', 'prioridad' => '0.8'];
            $urls[] = ['ruta' => '/nosotros',    'fecha' => $hoy, 'frecuencia' => 'monthly', 'prioridad' => '0.6'];
            $urls[] = ['ruta' => '/crear',       'fecha' => $hoy, 'frecuencia' => 'monthly', 'prioridad' => '0.8'];
            $urls[] = ['ruta' => '/contacto',    'fecha' => $hoy, 'frecuencia' => 'yearly',  'prioridad' => '0.4'];
            $urls[] = ['ruta' => '/privacidad',  'fecha' => $hoy, 'frecuencia' => 'yearly',  'prioridad' => '0.3'];
            $urls[] = ['ruta' => '/terminos',    'fecha' => $hoy, 'frecuencia' => 'yearly',  'prioridad' => '0.3'];
            break;

        case 'categorias':
            // Solo categorías activas: una categoría sin negocios no entra.
            foreach (Datos::categoriasConNegocios() as $categoria) {
                $urls[] = ['ruta' => '/' . $categoria['slug'], 'fecha' => $hoy, 'frecuencia' => 'daily', 'prioridad' => '0.9'];
            }
            break;

        case 'ciudades':
            // Categoría + ciudad SOLO con al menos una landing que la cubra.
            // Sin esa condición la página va noindex y fuera del sitemap: es la
            // gobernanza anti-contenido-delgado del ciclo 2 (RF-167, RF-171).
            foreach (Datos::categorias() as $categoria) {
                foreach (Datos::ciudadesDeCategoria($categoria['slug']) as $ciudad) {
                    if (Datos::landingsDeCategoriaCiudad($categoria['slug'], $ciudad['slug']) === []) {
                        continue;
                    }
                    $urls[] = ['ruta' => '/' . $categoria['slug'] . '/' . $ciudad['slug'], 'fecha' => $hoy, 'frecuencia' => 'weekly', 'prioridad' => '0.7'];
                }
            }
            break;

        case 'perfiles':
            foreach (Datos::negocios() as $negocio) {
                if ($negocio['estado'] !== 'activo') {
                    continue;
                }
                $urls[] = ['ruta' => '/@' . $negocio['slug'], 'fecha' => $hoy, 'frecuencia' => 'weekly', 'prioridad' => '0.8'];
            }
            break;

        case 'landings':
            foreach (Datos::landings() as $landing) {
                // Publicada y aprobada: mientras la moderación no aprueba, la
                // landing es `noindex` y no puede entrar al sitemap (RF-176).
                if ($landing['estado'] !== 'publicada' || $landing['moderacion'] !== 'aprobada') {
                    continue;
                }
                $urls[] = [
                    'ruta'       => '/' . $landing['slug'],
                    'fecha'      => substr($landing['publicada_en'], 0, 10),
                    'frecuencia' => 'weekly',
                    'prioridad'  => '0.9',
                ];
            }
            break;
    }

    return $urls;
}
