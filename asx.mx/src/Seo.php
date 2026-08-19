<?php
/**
 * Construcción de metadatos, canonical y datos estructurados del portal.
 *
 * Reglas duras: el canonical es absoluto y limpio — `orden`, `pagina`, `c`,
 * tokens y UTM jamás forman parte de él (RF-166); y toda URL con `?c=` lleva
 * `noindex` (RF-118).
 */

declare(strict_types=1);

namespace Asx;

final class Seo
{
    private string $titulo = '';
    private string $descripcion = '';
    private string $canonical = '';
    private bool $indexable = true;
    private ?string $imagen = null;
    private string $tipoOg = 'website';

    /** @var list<array<string,mixed>> */
    private array $estructurados = [];

    /** @var list<array{nombre:string, url:?string}> */
    private array $miga = [];

    public function titulo(string $titulo, bool $conSufijo = true): self
    {
        $limite = 60;
        $sufijo = ' | ' . ASX_NOMBRE;
        if ($conSufijo && !str_contains($titulo, ASX_NOMBRE)) {
            $titulo = mb_strlen($titulo . $sufijo) <= $limite + 12 ? $titulo . $sufijo : $titulo;
        }
        $this->titulo = $titulo;
        return $this;
    }

    public function descripcion(string $texto): self
    {
        $texto = trim(preg_replace('/\s+/u', ' ', strip_tags($texto)) ?? '');
        if (mb_strlen($texto) > 158) {
            $texto = mb_substr($texto, 0, 155) . '…';
        }
        $this->descripcion = $texto;
        return $this;
    }

    /** Recibe siempre la forma canónica, nunca la URL de la petición. */
    public function canonical(string $rutaCanonica): self
    {
        $this->canonical = ASX_ORIGEN . '/' . ltrim(strtok($rutaCanonica, '?') ?: '', '/');
        $this->canonical = rtrim($this->canonical, '/');
        if ($this->canonical === ASX_ORIGEN) {
            $this->canonical .= '/';
        }
        return $this;
    }

    public function indexable(bool $valor): self
    {
        $this->indexable = $valor;
        return $this;
    }

    public function imagen(?string $url): self
    {
        if ($url !== null && $url !== '' && !str_starts_with($url, 'http')) {
            $url = ASX_ORIGEN . '/' . ltrim($url, '/');
        }
        $this->imagen = $url;
        return $this;
    }

    public function tipoOg(string $tipo): self
    {
        $this->tipoOg = $tipo;
        return $this;
    }

    /** @param array<string,mixed> $bloque */
    public function estructurado(array $bloque): self
    {
        $this->estructurados[] = $bloque;
        return $this;
    }

    public function miga(string $nombre, ?string $ruta = null): self
    {
        $this->miga[] = ['nombre' => $nombre, 'url' => $ruta === null ? null : ASX_ORIGEN . '/' . ltrim($ruta, '/')];
        return $this;
    }

    /** @return list<array{nombre:string, url:?string}> */
    public function migas(): array
    {
        return $this->miga;
    }

    public function verTitulo(): string
    {
        return $this->titulo;
    }

    /** Etiquetas del <head>, ya escapadas. */
    public function etiquetas(): string
    {
        $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $salida = [];

        $salida[] = '<title>' . $e($this->titulo) . '</title>';
        if ($this->descripcion !== '') {
            $salida[] = '<meta name="description" content="' . $e($this->descripcion) . '">';
        }
        if ($this->canonical !== '') {
            $salida[] = '<link rel="canonical" href="' . $e($this->canonical) . '">';
        }

        $salida[] = $this->indexable
            ? '<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">'
            : '<meta name="robots" content="noindex, follow">';

        // Open Graph y Twitter Card, con imagen generada si falta (RF-168).
        $imagen = $this->imagen ?? ASX_ORIGEN . '/img/og-default.png';
        $salida[] = '<meta property="og:site_name" content="' . $e(ASX_NOMBRE) . '">';
        $salida[] = '<meta property="og:locale" content="es_MX">';
        $salida[] = '<meta property="og:type" content="' . $e($this->tipoOg) . '">';
        $salida[] = '<meta property="og:title" content="' . $e($this->titulo) . '">';
        $salida[] = '<meta property="og:description" content="' . $e($this->descripcion) . '">';
        $salida[] = '<meta property="og:url" content="' . $e($this->canonical) . '">';
        $salida[] = '<meta property="og:image" content="' . $e($imagen) . '">';
        $salida[] = '<meta property="og:image:width" content="1200">';
        $salida[] = '<meta property="og:image:height" content="630">';
        $salida[] = '<meta name="twitter:card" content="summary_large_image">';
        $salida[] = '<meta name="twitter:title" content="' . $e($this->titulo) . '">';
        $salida[] = '<meta name="twitter:description" content="' . $e($this->descripcion) . '">';
        $salida[] = '<meta name="twitter:image" content="' . $e($imagen) . '">';

        return implode("\n    ", $salida);
    }

    /** Bloques JSON-LD de la página, incluida la miga de pan (RF-168). */
    public function datosEstructurados(): string
    {
        $bloques = $this->estructurados;

        if (count($this->miga) > 1) {
            $items = [];
            foreach ($this->miga as $i => $paso) {
                $item = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $paso['nombre']];
                if ($paso['url'] !== null) {
                    $item['item'] = $paso['url'];
                }
                $items[] = $item;
            }
            $bloques[] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
        }

        if ($bloques === []) {
            return '';
        }

        $salida = '';
        foreach ($bloques as $bloque) {
            $json = json_encode($bloque, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($json !== false) {
                // `</` escapado para que ningún dato pueda cerrar la etiqueta.
                $salida .= '<script type="application/ld+json">' . str_replace('</', '<\/', $json) . "</script>\n";
            }
        }
        return $salida;
    }

    // --- Bloques reutilizables ----------------------------------------------

    /** @return array<string,mixed> */
    public static function sitioWeb(): array
    {
        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'WebSite',
            'name'            => ASX_NOMBRE,
            'url'             => ASX_ORIGEN . '/',
            'inLanguage'      => 'es-MX',
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => ['@type' => 'EntryPoint', 'urlTemplate' => ASX_ORIGEN . '/buscar?q={search_term_string}'],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /** @return array<string,mixed> */
    public static function organizacion(): array
    {
        return [
            '@context'    => 'https://schema.org',
            '@type'       => 'Organization',
            'name'        => ASX_NOMBRE_LARGO,
            'url'         => ASX_ORIGEN . '/',
            'logo'        => ASX_ORIGEN . '/img/logoasx.png',
            'description' => ASX_DESCRIPCION,
            'areaServed'  => ['@type' => 'Country', 'name' => 'México'],
        ];
    }

    /**
     * LocalBusiness de un negocio del directorio.
     *
     * @param array<string,mixed> $n
     * @return array<string,mixed>
     */
    public static function negocioLocal(array $n): array
    {
        $bloque = [
            '@context'    => 'https://schema.org',
            '@type'       => $n['tipo_schema'] ?? 'LocalBusiness',
            'name'        => $n['nombre'],
            'description' => $n['descripcion_corta'],
            'url'         => ASX_ORIGEN . '/@' . $n['slug'],
            'image'       => ASX_ORIGEN . '/' . ltrim($n['logo'] ?? 'img/og-default.png', '/'),
            'telephone'   => $n['telefono'] ?? null,
            'email'       => $n['correo'] ?? null,
            'priceRange'  => $n['rango_precio'] ?? '$$',
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $n['direccion'] ?? null,
                'addressLocality' => $n['ciudad_nombre'] ?? null,
                'addressRegion'   => $n['estado_nombre'] ?? null,
                'postalCode'      => $n['cp'] ?? null,
                'addressCountry'  => 'MX',
            ],
        ];

        if (!empty($n['lat']) && !empty($n['lng'])) {
            $bloque['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => $n['lat'], 'longitude' => $n['lng']];
        }
        if (!empty($n['horarios'])) {
            $bloque['openingHoursSpecification'] = array_map(
                static fn(array $h): array => [
                    '@type'     => 'OpeningHoursSpecification',
                    'dayOfWeek' => $h['dia_schema'],
                    'opens'     => $h['abre'],
                    'closes'    => $h['cierra'],
                ],
                array_filter($n['horarios'], static fn(array $h): bool => !$h['cerrado'])
            );
        }
        if (!empty($n['calificacion'])) {
            $bloque['aggregateRating'] = [
                '@type'       => 'AggregateRating',
                'ratingValue' => $n['calificacion'],
                'reviewCount' => $n['resenas'] ?? 1,
            ];
        }

        return array_filter($bloque, static fn($v): bool => $v !== null && $v !== []);
    }

    /**
     * ItemList de un listado de categoría o categoría+ciudad.
     *
     * @param list<array<string,mixed>> $elementos
     * @return array<string,mixed>
     */
    public static function listado(string $nombre, array $elementos): array
    {
        $items = [];
        foreach ($elementos as $i => $el) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'url'      => ASX_ORIGEN . '/' . ltrim($el['url'], '/'),
                'name'     => $el['nombre'],
            ];
        }
        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'ItemList',
            'name'            => $nombre,
            'numberOfItems'   => count($items),
            'itemListElement' => $items,
        ];
    }

    /**
     * FAQPage. Solo se emite cuando hay preguntas reales en la página.
     *
     * @param list<array{pregunta:string, respuesta:string}> $preguntas
     * @return array<string,mixed>
     */
    public static function preguntas(array $preguntas): array
    {
        return [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(
                static fn(array $p): array => [
                    '@type'          => 'Question',
                    'name'           => $p['pregunta'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $p['respuesta']],
                ],
                $preguntas
            ),
        ];
    }
}
