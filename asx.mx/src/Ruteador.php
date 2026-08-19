<?php
/**
 * Router canónico de asx.mx.
 *
 * Implementa el contrato de URLs de la sección 12 de la especificación: cinco
 * formas canónicas, rutas estáticas reservadas y 404 para todo lo demás.
 * Orden de resolución (12.2): estáticas → @negocio → categoría → landing → 404.
 */

declare(strict_types=1);

namespace Asx;

final class Ruteador
{
    /** Forma obligatoria de todo slug del portal (RF-163). */
    public const FORMA_SLUG = '/^[a-z0-9]+(-[a-z0-9]+)*$/';

    /** Longitud máxima de un slug (RF-163). */
    public const LARGO_MAXIMO = 90;

    /**
     * Rutas estáticas reservadas explícitas (12.1). El valor es la vista y si
     * la página entra o no al índice de buscadores.
     *
     * @var array<string, array{vista: string, indexable: bool}>
     */
    private const ESTATICAS = [
        'categorias'  => ['vista' => 'categorias',  'indexable' => true],
        'buscar'      => ['vista' => 'buscar',      'indexable' => false],
        'privacidad'  => ['vista' => 'privacidad',  'indexable' => true],
        'terminos'    => ['vista' => 'terminos',    'indexable' => true],
        'contacto'    => ['vista' => 'contacto',    'indexable' => true],
        'precios'     => ['vista' => 'precios',     'indexable' => true],
        'nosotros'    => ['vista' => 'nosotros',    'indexable' => true],
        'crear'       => ['vista' => 'crear',       'indexable' => true],
    ];

    /** Endpoints internos que no son páginas (13.1). */
    private const ENDPOINTS = ['e', 'f', 'r'];

    private string $ruta;
    private string $metodo;

    /** @var array<string,string> */
    private array $parametros;

    public function __construct(string $uri, string $metodo = 'GET')
    {
        $partes           = explode('?', $uri, 2);
        $this->ruta       = rawurldecode($partes[0]);
        $this->metodo     = strtoupper($metodo);
        $this->parametros = [];
        parse_str($partes[1] ?? '', $this->parametros);
    }

    /**
     * Resuelve la petición a un descriptor de página.
     *
     * @return array{tipo:string, codigo:int, vista?:string, destino?:string, datos?:array<string,mixed>, indexable?:bool}
     */
    public function resolver(): array
    {
        $ruta = $this->ruta;

        // Cualquier intento de salir del árbol o de codificar separadores es 404
        // directo, sin tocar disco (contrato CP-040–068).
        if (str_contains($ruta, '..') || str_contains($ruta, "\0") || str_contains($ruta, '\\')) {
            return $this->noEncontrado();
        }

        // Portada.
        if ($ruta === '' || $ruta === '/') {
            return ['tipo' => 'pagina', 'codigo' => 200, 'vista' => 'portada', 'indexable' => true, 'datos' => []];
        }

        // Barra final → 301 a la forma sin barra (12.4).
        if (strlen($ruta) > 1 && str_ends_with($ruta, '/')) {
            return $this->redirigir(rtrim($ruta, '/'));
        }

        if ($ruta[0] !== '/') {
            return $this->noEncontrado();
        }

        $segmentos = explode('/', substr($ruta, 1));
        $total     = count($segmentos);

        // No existen rutas públicas de tres o más segmentos (12.1).
        if ($total > 2) {
            return $this->noEncontrado();
        }

        // Archivos de infraestructura servidos por PHP.
        if ($total === 1 && in_array($segmentos[0], ['robots.txt', 'sitemap.xml'], true)) {
            return ['tipo' => 'infra', 'codigo' => 200, 'vista' => str_replace('.', '-', $segmentos[0]), 'datos' => []];
        }
        if ($total === 1 && preg_match('/^sitemap-([a-z]+)-(\d+)\.xml$/', $segmentos[0], $m)) {
            return ['tipo' => 'infra', 'codigo' => 200, 'vista' => 'sitemap-segmento', 'datos' => ['grupo' => $m[1], 'pagina' => (int) $m[2]]];
        }

        // Endpoints internos: /e ingesta, /f formularios, /r resolución de token.
        if (in_array($segmentos[0], self::ENDPOINTS, true)) {
            return [
                'tipo'   => 'endpoint',
                'codigo' => 200,
                'vista'  => 'endpoint-' . $segmentos[0],
                'datos'  => ['token' => $segmentos[1] ?? null, 'metodo' => $this->metodo],
            ];
        }

        // Legado /landing/{slug} → /{slug} con 301 (12.4).
        if ($total === 2 && $segmentos[0] === 'landing') {
            return $this->redirigir('/' . $segmentos[1]);
        }

        // 1 · Rutas estáticas reservadas.
        if ($total === 1 && isset(self::ESTATICAS[$segmentos[0]])) {
            $estatica = self::ESTATICAS[$segmentos[0]];
            return [
                'tipo'      => 'pagina',
                'codigo'    => 200,
                'vista'     => $estatica['vista'],
                'indexable' => $estatica['indexable'],
                'datos'     => ['consulta' => $this->parametros],
            ];
        }

        // El aviso de privacidad por negocio vive en ruta reservada (D-10).
        if ($total === 2 && $segmentos[0] === 'privacidad') {
            if (!$this->slugValido($segmentos[1])) {
                return $this->noEncontrado();
            }
            $negocio = Datos::negocioPorSlug($segmentos[1]);
            if ($negocio === null) {
                return $this->noEncontrado();
            }
            return ['tipo' => 'pagina', 'codigo' => 200, 'vista' => 'privacidad-negocio', 'indexable' => true, 'datos' => ['negocio' => $negocio]];
        }

        // 2 · Espacio @: perfiles de negocio, independiente de la raíz (RF-162).
        if ($segmentos[0] !== '' && $segmentos[0][0] === '@') {
            if ($total !== 1) {
                return $this->noEncontrado();
            }
            $slug = substr($segmentos[0], 1);
            if (!$this->slugValido($slug)) {
                return $this->noEncontrado();
            }
            $negocio = Datos::negocioPorSlug($slug);
            if ($negocio === null) {
                return $this->noEncontrado();
            }
            if ($negocio['estado'] === 'suspendido') {
                return ['tipo' => 'pagina', 'codigo' => 410, 'vista' => 'error410', 'indexable' => false, 'datos' => []];
            }
            return ['tipo' => 'pagina', 'codigo' => 200, 'vista' => 'perfil', 'indexable' => true, 'datos' => ['negocio' => $negocio]];
        }

        // A partir de aquí el primer segmento debe ser un slug bien formado:
        // mayúsculas y acentos en la URL son 404, no redirección (12.4).
        if (!$this->slugValido($segmentos[0])) {
            return $this->noEncontrado();
        }

        // 3 · Categoría, con o sin ciudad.
        $categoria = Datos::categoriaPorSlug($segmentos[0]);
        if ($categoria !== null) {
            if ($total === 1) {
                return [
                    'tipo'      => 'pagina',
                    'codigo'    => 200,
                    'vista'     => 'categoria',
                    'indexable' => true,
                    'datos'     => ['categoria' => $categoria, 'consulta' => $this->parametros],
                ];
            }

            // Segundo segmento: siempre {ciudad}-{estado-completo} (RF-164).
            if (!$this->slugValido($segmentos[1])) {
                return $this->noEncontrado();
            }
            $ciudad = Datos::ciudadPorSlug($segmentos[1]);
            if ($ciudad === null) {
                return $this->noEncontrado();
            }
            $landings = Datos::landingsDeCategoriaCiudad($categoria['slug'], $ciudad['slug']);

            // Sin cobertura: 200 con estado vacío útil, noindex y fuera del
            // sitemap. Nunca se genera contenido delgado indexable (RF-171).
            return [
                'tipo'      => 'pagina',
                'codigo'    => 200,
                'vista'     => 'categoria-ciudad',
                'indexable' => $landings !== [],
                'datos'     => ['categoria' => $categoria, 'ciudad' => $ciudad, 'landings' => $landings, 'consulta' => $this->parametros],
            ];
        }

        // Una ciudad nunca vive en la raíz: solo como segundo segmento (12.2).
        if ($total === 2) {
            return $this->noEncontrado();
        }

        // 4 · Landing publicada en el espacio raíz.
        $redireccion = Datos::redireccionDeSlug($segmentos[0]);
        if ($redireccion !== null) {
            return $this->redirigir('/' . $redireccion);
        }

        $landing = Datos::landingPorSlug($segmentos[0]);
        if ($landing !== null) {
            if ($landing['estado'] === 'despublicada') {
                // Estuvo publicada: 410, no 404 (12.4).
                return ['tipo' => 'pagina', 'codigo' => 410, 'vista' => 'error410', 'indexable' => false, 'datos' => ['landing' => $landing]];
            }
            if ($landing['estado'] !== 'publicada') {
                return $this->noEncontrado();
            }
            return [
                'tipo'      => 'landing',
                'codigo'    => 200,
                'vista'     => 'landing',
                // Una URL con token de liga jamás se indexa (RF-118).
                'indexable' => !isset($this->parametros['c']) && $landing['moderacion'] === 'aprobada',
                'datos'     => ['landing' => $landing, 'token' => $this->parametros['c'] ?? null],
            ];
        }

        return $this->noEncontrado();
    }

    /** Un slug reservado nunca resuelve a contenido de cliente (12.3). */
    public function slugValido(string $slug): bool
    {
        return $slug !== ''
            && strlen($slug) <= self::LARGO_MAXIMO
            && preg_match(self::FORMA_SLUG, $slug) === 1;
    }

    /** @return array{tipo:string, codigo:int, destino:string} */
    private function redirigir(string $destino): array
    {
        return ['tipo' => 'redireccion', 'codigo' => 301, 'destino' => $destino === '' ? '/' : $destino];
    }

    /** @return array{tipo:string, codigo:int, vista:string, indexable:bool, datos:array<string,mixed>} */
    private function noEncontrado(): array
    {
        return ['tipo' => 'pagina', 'codigo' => 404, 'vista' => 'error404', 'indexable' => false, 'datos' => []];
    }

    public function ruta(): string
    {
        return $this->ruta;
    }

    /** @return array<string,string> */
    public function parametros(): array
    {
        return $this->parametros;
    }
}
