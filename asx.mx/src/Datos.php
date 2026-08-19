<?php
/**
 * Capa de lectura del portal.
 *
 * Hoy resuelve contra fixtures en `datos/`. Cuando entre la base, solo cambia
 * el cuerpo de estos métodos: las vistas no conocen el origen. El portal nunca
 * usa `service_role` y nunca consulta la base para servir una landing (RF-175).
 */

declare(strict_types=1);

namespace Asx;

final class Datos
{
    /** @var array<string, array<int|string, mixed>> */
    private static array $memoria = [];

    /** @return list<array<string,mixed>> */
    private static function cargar(string $archivo): array
    {
        if (!isset(self::$memoria[$archivo])) {
            /** @var list<array<string,mixed>> $contenido */
            $contenido = require ASX_RAIZ . '/datos/' . $archivo . '.php';
            self::$memoria[$archivo] = $contenido;
        }
        /** @var list<array<string,mixed>> */
        return self::$memoria[$archivo];
    }

    // --- Categorías ---------------------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function categorias(): array
    {
        return self::cargar('categorias');
    }

    /** @return array<string,mixed>|null */
    public static function categoriaPorSlug(string $slug): ?array
    {
        foreach (self::categorias() as $categoria) {
            if ($categoria['slug'] === $slug) {
                return $categoria;
            }
        }
        return null;
    }

    /** Categorías con al menos un negocio activo, para la portada. @return list<array<string,mixed>> */
    public static function categoriasConNegocios(): array
    {
        $vivas = [];
        foreach (self::categorias() as $categoria) {
            $conteo = count(self::negociosDeCategoria($categoria['slug']));
            if ($conteo > 0) {
                $categoria['conteo'] = $conteo;
                $vivas[] = $categoria;
            }
        }
        usort($vivas, static fn(array $a, array $b): int => $b['conteo'] <=> $a['conteo']);
        return $vivas;
    }

    // --- Ciudades -----------------------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function ciudades(): array
    {
        return self::cargar('ciudades');
    }

    /** @return array<string,mixed>|null */
    public static function ciudadPorSlug(string $slug): ?array
    {
        foreach (self::ciudades() as $ciudad) {
            if ($ciudad['slug'] === $slug) {
                return $ciudad;
            }
        }
        return null;
    }

    /**
     * Ciudades donde una categoría tiene al menos un negocio, para el filtro
     * de la página de categoría (RF-169).
     *
     * @return list<array<string,mixed>>
     */
    public static function ciudadesDeCategoria(string $categoria): array
    {
        $conteos = [];
        foreach (self::negociosDeCategoria($categoria) as $negocio) {
            foreach ($negocio['ciudades_cobertura'] as $slugCiudad) {
                $conteos[$slugCiudad] = ($conteos[$slugCiudad] ?? 0) + 1;
            }
        }

        $salida = [];
        foreach (self::ciudades() as $ciudad) {
            if (isset($conteos[$ciudad['slug']])) {
                $ciudad['conteo'] = $conteos[$ciudad['slug']];
                $salida[] = $ciudad;
            }
        }
        usort($salida, static fn(array $a, array $b): int => $b['conteo'] <=> $a['conteo'] ?: strcmp($a['nombre'], $b['nombre']));
        return $salida;
    }

    // --- Negocios -----------------------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function negocios(): array
    {
        $negocios = self::cargar('negocios');

        // Enriquece con los nombres legibles de categoría y ciudad, que las
        // vistas y el JSON-LD necesitan sin volver a resolver el catálogo.
        foreach ($negocios as $i => $negocio) {
            $categoria = self::categoriaPorSlug($negocio['categoria']);
            $ciudad    = self::ciudadPorSlug($negocio['ciudad']);
            $negocios[$i]['categoria_nombre'] = $categoria['nombre'] ?? '';
            $negocios[$i]['icono']            = $categoria['icono'] ?? 'otros-servicios';
            $negocios[$i]['tipo_schema']      = $categoria['tipo_schema'] ?? 'LocalBusiness';
            $negocios[$i]['ciudad_nombre']    = $ciudad['nombre'] ?? '';
            $negocios[$i]['estado_nombre']    = $ciudad['estado'] ?? '';
            $negocios[$i]['ciudad_etiqueta']  = $ciudad['etiqueta'] ?? '';
        }

        return $negocios;
    }

    /** @return array<string,mixed>|null */
    public static function negocioPorSlug(string $slug): ?array
    {
        foreach (self::negocios() as $negocio) {
            if ($negocio['slug'] === $slug) {
                $negocio['landings'] = self::landingsDeNegocio($slug);
                return $negocio;
            }
        }
        return null;
    }

    /** @return list<array<string,mixed>> */
    public static function negociosDeCategoria(string $categoria, ?string $ciudad = null): array
    {
        $salida = [];
        foreach (self::negocios() as $negocio) {
            if ($negocio['categoria'] !== $categoria || $negocio['estado'] !== 'activo') {
                continue;
            }
            if ($ciudad !== null && !in_array($ciudad, $negocio['ciudades_cobertura'], true)) {
                continue;
            }
            $salida[] = $negocio;
        }
        return $salida;
    }

    /**
     * Búsqueda interna del portal por negocio, categoría y ciudad (RF-173).
     *
     * @return list<array<string,mixed>>
     */
    public static function buscar(string $consulta, ?string $categoria = null, ?string $ciudad = null): array
    {
        $consulta = trim(mb_strtolower($consulta, 'UTF-8'));
        $salida   = [];

        foreach (self::negocios() as $negocio) {
            if ($negocio['estado'] !== 'activo') {
                continue;
            }
            if ($categoria !== null && $categoria !== '' && $negocio['categoria'] !== $categoria) {
                continue;
            }
            if ($ciudad !== null && $ciudad !== '' && !in_array($ciudad, $negocio['ciudades_cobertura'], true)) {
                continue;
            }
            if ($consulta === '') {
                $salida[] = $negocio;
                continue;
            }

            $paja = mb_strtolower(implode(' ', [
                $negocio['nombre'],
                $negocio['descripcion_corta'],
                $negocio['categoria_nombre'],
                $negocio['ciudad_etiqueta'],
                implode(' ', $negocio['servicios']),
            ]), 'UTF-8');

            if (str_contains(self::sinAcentos($paja), self::sinAcentos($consulta))) {
                $salida[] = $negocio;
            }
        }

        return $salida;
    }

    // --- Landings -----------------------------------------------------------

    /** @return list<array<string,mixed>> */
    public static function landings(): array
    {
        return self::cargar('landings');
    }

    /** @return array<string,mixed>|null */
    public static function landingPorSlug(string $slug): ?array
    {
        foreach (self::landings() as $landing) {
            if ($landing['slug'] === $slug) {
                $landing['negocio_datos'] = self::negocioBase($landing['negocio']);
                return $landing;
            }
        }
        return null;
    }

    /** @return list<array<string,mixed>> */
    public static function landingsDeNegocio(string $slugNegocio): array
    {
        $salida = [];
        foreach (self::landings() as $landing) {
            if ($landing['negocio'] === $slugNegocio && $landing['estado'] === 'publicada') {
                $salida[] = $landing;
            }
        }
        return $salida;
    }

    /**
     * Landings que cubren una categoría en una ciudad. Es la condición de
     * indexabilidad de esa página: sin al menos una, va `noindex, follow` y
     * fuera del sitemap (RF-171).
     *
     * @return list<array<string,mixed>>
     */
    public static function landingsDeCategoriaCiudad(string $categoria, string $ciudad): array
    {
        $salida = [];
        foreach (self::landings() as $landing) {
            if ($landing['estado'] !== 'publicada' || $landing['moderacion'] !== 'aprobada') {
                continue;
            }
            foreach ($landing['cobertura'] as $cobertura) {
                if ($cobertura['categoria'] === $categoria && $cobertura['ciudad'] === $ciudad) {
                    $landing['negocio_datos'] = self::negocioBase($landing['negocio']);
                    $salida[] = $landing;
                    break;
                }
            }
        }
        return $salida;
    }

    /** Slug anterior → slug vigente, con cadena de un solo salto (D-09). */
    public static function redireccionDeSlug(string $slug): ?string
    {
        /** @var array<string,string> $redirecciones */
        $redirecciones = [
            'dental-sonrisa'      => 'clinica-dental-sonrisa',
            'reparacion-celulares' => 'metricool',
            'taquizas-monterrey'  => 'taquiza-el-fogon',
        ];
        return $redirecciones[$slug] ?? null;
    }

    // --- Banners del portal (RF-172) ----------------------------------------

    /** @return list<array<string,mixed>> */
    public static function banners(string $ubicacion): array
    {
        $banners = [
            'portada' => [
                [
                    'id'      => 'ban-01',
                    'titulo'  => 'Tu negocio en Google desde el primer día',
                    'texto'   => 'Publica gratis tu página en ASX y aparece en la categoría y la ciudad donde te buscan.',
                    'boton'   => 'Crear mi página gratis',
                    'destino' => ASX_CONTROL . '/registro?origen=banner-portada',
                    'alt'     => 'Crea tu página gratis en ASX',
                    'color'   => '#14357E',
                ],
            ],
            'categoria' => [],
        ];
        return $banners[$ubicacion] ?? [];
    }

    // --- Ayudantes ----------------------------------------------------------

    /** @return array<string,mixed>|null */
    private static function negocioBase(string $slug): ?array
    {
        foreach (self::negocios() as $negocio) {
            if ($negocio['slug'] === $slug) {
                return $negocio;
            }
        }
        return null;
    }

    public static function sinAcentos(string $texto): string
    {
        return strtr($texto, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        ]);
    }

    /** Convierte un texto libre al slug canónico del portal (RF-163). */
    public static function aSlug(string $texto): string
    {
        $texto = self::sinAcentos(mb_strtolower(trim($texto), 'UTF-8'));
        $texto = preg_replace('/[^a-z0-9]+/', '-', $texto) ?? '';
        return trim($texto, '-');
    }

    /**
     * Preguntas frecuentes del portal, usadas en la portada y en FAQPage.
     *
     * @return list<array{pregunta:string, respuesta:string}>
     */
    public static function preguntasPortal(): array
    {
        return [
            ['pregunta' => '¿Qué es ASX?', 'respuesta' => 'Un directorio de negocios mexicanos donde cada negocio administra su propia página: sus servicios, sus precios, su horario y su WhatsApp. Lo que lees viene directo de quien atiende, no de un tercero.'],
            ['pregunta' => '¿Cuesta algo aparecer en ASX?', 'respuesta' => 'No. Cualquier negocio puede publicar una página gratis y permanente, con formulario de contacto y botón de WhatsApp incluidos. Los planes de pago agregan más páginas, más contactos y estadísticas avanzadas.'],
            ['pregunta' => '¿Cómo contacto a un negocio?', 'respuesta' => 'Desde su página, por WhatsApp con un toque o llenando su formulario. El mensaje llega directo al negocio: ASX no cobra comisión ni se mete en medio de la conversación.'],
            ['pregunta' => '¿Los negocios están verificados?', 'respuesta' => 'La primera página que publica cada negocio pasa por revisión humana antes de aparecer en buscadores. Después publican directo, con revisión posterior por muestreo y retiro de lo que incumpla las reglas.'],
            ['pregunta' => '¿Cómo publico mi negocio?', 'respuesta' => 'Te registras en control.mx, contestas tres preguntas sobre tu giro, tu ciudad y tu objetivo, y en unos minutos tienes una página lista para publicar. No necesitas saber de diseño ni de programación.'],
        ];
    }
}
