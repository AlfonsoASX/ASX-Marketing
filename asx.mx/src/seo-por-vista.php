<?php
/**
 * Metadatos, canonical y datos estructurados de cada vista del portal.
 *
 * Vive separado de las vistas para que el contrato SEO se lea completo en un
 * solo archivo: cualquier cambio de canonical o de JSON-LD empieza aquí.
 */

declare(strict_types=1);

namespace Asx;

/**
 * @param array<string,mixed> $datos
 * @param array<string,mixed> $consulta
 */
function prepararSeo(string $vistaNombre, array $datos, array $consulta, Seo $seo): void
{
    switch ($vistaNombre) {
        case 'portada':
            $seo->titulo('Encuentra negocios mexicanos cerca de ti', false)
                ->descripcion('Directorio de negocios locales en México: salud, comida, hogar, automotriz y más. Cada negocio administra su propia página, con horarios, precios y WhatsApp directo.')
                ->canonical('/')
                ->estructurado(Seo::sitioWeb())
                ->estructurado(Seo::preguntas(Datos::preguntasPortal()))
                ->miga('Inicio', '/');
            break;

        case 'categorias':
            $seo->titulo('Todas las categorías de negocios')
                ->descripcion('Las ' . count(Datos::categorias()) . ' categorías del directorio ASX: desde restaurantes y clínicas hasta plomeros, talleres e inmobiliarias. Encuentra el negocio que necesitas por giro y ciudad.')
                ->canonical('/categorias')
                ->miga('Inicio', '/')
                ->miga('Categorías', '/categorias');

            $seo->estructurado(Seo::listado('Categorías de ASX', array_map(
                static fn(array $c): array => ['nombre' => $c['nombre'], 'url' => $c['slug']],
                Datos::categorias()
            )));
            break;

        case 'categoria':
            /** @var array<string,mixed> $categoria */
            $categoria = $datos['categoria'];
            $negocios  = Datos::negociosDeCategoria($categoria['slug']);
            $pagina    = max(1, (int) ($consulta['pagina'] ?? 1));

            // Cada página del listado lleva canonical propio, nunca al padre
            // (RF-169). Los parámetros `orden` jamás entran al canonical.
            $rutaCanonica = '/' . $categoria['slug'] . ($pagina > 1 ? '?pagina=' . $pagina : '');
            $seo->titulo($categoria['titulo_seo'])
                ->descripcion($categoria['intro'])
                ->canonical('/' . $categoria['slug'])
                ->miga('Inicio', '/')
                ->miga('Categorías', '/categorias')
                ->miga($categoria['nombre'], '/' . $categoria['slug']);

            if ($pagina > 1) {
                $seo->titulo($categoria['titulo_seo'] . ' — página ' . $pagina);
                $seo->canonical($rutaCanonica);
            }

            $seo->estructurado(Seo::listado($categoria['nombre'], array_map(
                static fn(array $n): array => ['nombre' => $n['nombre'], 'url' => '@' . $n['slug']],
                $negocios
            )));
            break;

        case 'categoria-ciudad':
            /** @var array<string,mixed> $categoria */
            $categoria = $datos['categoria'];
            /** @var array<string,mixed> $ciudad */
            $ciudad   = $datos['ciudad'];
            $negocios = Datos::negociosDeCategoria($categoria['slug'], $ciudad['slug']);

            $seo->titulo($categoria['nombre'] . ' en ' . $ciudad['nombre'])
                ->descripcion(
                    $negocios === []
                        ? 'Todavía no hay negocios de ' . mb_strtolower($categoria['nombre']) . ' publicados en ' . $ciudad['etiqueta'] . '. Si tienes uno, publícalo gratis y aparece aquí.'
                        : count($negocios) . ' negocios de ' . mb_strtolower($categoria['nombre']) . ' en ' . $ciudad['etiqueta'] . ', con horarios, servicios y contacto directo por WhatsApp.'
                )
                ->canonical('/' . $categoria['slug'] . '/' . $ciudad['slug'])
                ->miga('Inicio', '/')
                ->miga('Categorías', '/categorias')
                ->miga($categoria['nombre'], '/' . $categoria['slug'])
                ->miga($ciudad['nombre'], '/' . $categoria['slug'] . '/' . $ciudad['slug']);

            if ($negocios !== []) {
                $seo->estructurado(Seo::listado(
                    $categoria['nombre'] . ' en ' . $ciudad['etiqueta'],
                    array_map(static fn(array $n): array => ['nombre' => $n['nombre'], 'url' => '@' . $n['slug']], $negocios)
                ));
            }
            break;

        case 'perfil':
            /** @var array<string,mixed> $negocio */
            $negocio = $datos['negocio'];
            $seo->titulo($negocio['nombre'] . ' — ' . $negocio['ciudad_nombre'])
                ->descripcion($negocio['descripcion_corta'])
                ->canonical('/@' . $negocio['slug'])
                ->tipoOg('profile')
                ->estructurado(Seo::negocioLocal($negocio))
                ->miga('Inicio', '/')
                ->miga($negocio['categoria_nombre'], '/' . $negocio['categoria'])
                ->miga($negocio['nombre'], '/@' . $negocio['slug']);
            break;

        case 'landing':
            /** @var array<string,mixed> $landing */
            $landing = $datos['landing'];
            $negocio = $landing['negocio_datos'];

            $seo->titulo($landing['titulo_seo'], false)
                ->descripcion($landing['descripcion_seo'])
                // El canonical de una landing es SIEMPRE la forma limpia: el
                // token `?c=` nunca forma parte de él (RF-118, RF-166).
                ->canonical('/' . $landing['slug'])
                ->tipoOg('website')
                ->imagen($landing['imagen_social']);

            if ($negocio !== null) {
                $seo->estructurado(Seo::negocioLocal($negocio));
            }

            foreach ($landing['bloques'] as $bloque) {
                if ($bloque['tipo'] === 'faq' && $bloque['datos']['preguntas'] !== []) {
                    $seo->estructurado(Seo::preguntas($bloque['datos']['preguntas']));
                    break;
                }
            }
            break;

        case 'buscar':
            $termino = trim((string) ($consulta['q'] ?? ''));
            $seo->titulo($termino === '' ? 'Buscar negocios' : 'Resultados para «' . $termino . '»')
                ->descripcion('Busca negocios mexicanos por nombre, servicio, categoría o ciudad en el directorio ASX.')
                ->canonical('/buscar')
                ->indexable(false)
                ->miga('Inicio', '/')
                ->miga('Buscar', '/buscar');
            break;

        case 'privacidad':
            $seo->titulo('Aviso de privacidad y derechos ARCO')
                ->descripcion('Aviso de privacidad de ASX, tratamiento de datos personales conforme a la LFPDPPP y formulario para ejercer derechos ARCO.')
                ->canonical('/privacidad')
                ->miga('Inicio', '/')
                ->miga('Privacidad', '/privacidad');
            break;

        case 'privacidad-negocio':
            /** @var array<string,mixed> $negocio */
            $negocio = $datos['negocio'];
            $seo->titulo('Aviso de privacidad de ' . $negocio['nombre'])
                ->descripcion('Aviso de privacidad y ejercicio de derechos ARCO ante ' . $negocio['nombre'] . ', responsable del tratamiento de tus datos personales.')
                ->canonical('/privacidad/' . $negocio['slug'])
                ->miga('Inicio', '/')
                ->miga('Privacidad', '/privacidad')
                ->miga($negocio['nombre'], '/privacidad/' . $negocio['slug']);
            break;

        case 'terminos':
            $seo->titulo('Términos y condiciones del servicio')
                ->descripcion('Términos de uso de la plataforma ASX para negocios publicados y visitantes del portal.')
                ->canonical('/terminos')
                ->miga('Inicio', '/')
                ->miga('Términos', '/terminos');
            break;

        case 'contacto':
            $seo->titulo('Contacto')
                ->descripcion('Escríbenos: soporte para negocios publicados, reportes de contenido y ventas de espacios publicitarios en ASX.')
                ->canonical('/contacto')
                ->miga('Inicio', '/')
                ->miga('Contacto', '/contacto');
            break;

        case 'precios':
            $seo->titulo('Precios y planes')
                ->descripcion('Publica gratis para siempre o pasa a un plan de pago desde $349 MXN al mes. Sin dólares, sin contrato anual y sin costo por lead.')
                ->canonical('/precios')
                ->miga('Inicio', '/')
                ->miga('Precios', '/precios');
            break;

        case 'nosotros':
            $seo->titulo('Qué es ASX')
                ->descripcion('ASX es el equipo de marketing de las empresas mexicanas de 1 a 10 personas: página, contactos y seguimiento en un solo lugar, sin código y en pesos.')
                ->canonical('/nosotros')
                ->miga('Inicio', '/')
                ->miga('Nosotros', '/nosotros');
            break;

        case 'crear':
            $seo->titulo('Crea la página de tu negocio gratis')
                ->descripcion('Contesta tres preguntas y ten publicada la página de tu negocio en menos de 12 minutos. Gratis, para siempre, con formulario y WhatsApp incluidos.')
                ->canonical('/crear')
                ->miga('Inicio', '/')
                ->miga('Crear mi página', '/crear');
            break;

        case 'error404':
            $seo->titulo('Página no encontrada')
                ->descripcion('La dirección que buscas no existe en ASX. Busca el negocio por nombre o explora las categorías.')
                ->canonical('/')
                ->indexable(false);
            break;

        case 'error410':
            $seo->titulo('Esta página ya no está disponible')
                ->descripcion('El negocio retiró esta página. Puedes buscar otros negocios de la misma categoría en el directorio.')
                ->canonical('/')
                ->indexable(false);
            break;
    }
}
