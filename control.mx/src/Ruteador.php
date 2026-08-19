<?php
/**
 * Router de control.mx.
 *
 * A diferencia del portal, aquí las rutas son una tabla fija: no hay espacio de
 * slugs de cliente. El identificador de la entidad viaja siempre por parámetro
 * (`?id=`), no por segmento, para que la tabla siga siendo el índice completo
 * de la aplicación.
 */

declare(strict_types=1);

namespace Ctrl;

final class Ruteador
{
    /** Jerarquía de roles: un rol incluye todo lo que puede el anterior. */
    private const JERARQUIA = ['publico' => 0, 'lectura' => 1, 'comercial' => 2, 'editor' => 3, 'admin' => 4, 'propietario' => 5];

    /** @var array<string, array<string,mixed>> */
    private array $rutas;

    private string $ruta;

    /** @var array<string,string> */
    private array $parametros;

    public function __construct(string $uri)
    {
        $this->rutas = require CTRL_RAIZ . '/config/rutas.php';

        $partes     = explode('?', $uri, 2);
        $this->ruta = rtrim(rawurldecode($partes[0]), '/');
        if ($this->ruta === '') {
            $this->ruta = '/';
        }
        $this->parametros = [];
        parse_str($partes[1] ?? '', $this->parametros);
    }

    /**
     * @return array{tipo:string, codigo:int, vista:string, titulo:string, layout:string, modulo:string, rol:string, fase:string, ruta:string, destino?:string}
     */
    public function resolver(): array
    {
        if (str_contains($this->ruta, '..') || str_contains($this->ruta, "\0")) {
            return $this->noEncontrado();
        }

        // Barra final: una sola forma canónica también aquí.
        $original = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
        if (strlen($original) > 1 && str_ends_with($original, '/')) {
            return [
                'tipo' => 'redireccion', 'codigo' => 301, 'destino' => $this->ruta,
                'vista' => '', 'titulo' => '', 'layout' => 'app', 'modulo' => '', 'rol' => 'publico', 'fase' => 'F1', 'ruta' => $this->ruta,
            ];
        }

        $definicion = $this->rutas[$this->ruta] ?? null;
        if ($definicion === null) {
            return $this->noEncontrado();
        }

        return [
            'tipo'   => 'pagina',
            'codigo' => 200,
            'vista'  => (string) $definicion['vista'],
            'titulo' => (string) $definicion['titulo'],
            'layout' => (string) ($definicion['layout'] ?? 'app'),
            'modulo' => (string) $definicion['modulo'],
            'rol'    => (string) $definicion['rol'],
            'fase'   => (string) ($definicion['fase'] ?? 'F1'),
            'ruta'   => $this->ruta,
        ];
    }

    /**
     * ¿El rol del usuario alcanza el rol mínimo de la ruta?
     *
     * La pertenencia jamás se infiere de parámetros del navegador: esta función
     * decide qué se DIBUJA. La autorización real vive en RLS y en el servidor
     * (sección 9), y se verifica otra vez en cada operación.
     */
    public static function permite(string $rolUsuario, string $rolMinimo): bool
    {
        if ($rolMinimo === 'plataforma') {
            return $rolUsuario === 'plataforma';
        }
        if ($rolUsuario === 'plataforma') {
            return true;
        }
        return (self::JERARQUIA[$rolUsuario] ?? 0) >= (self::JERARQUIA[$rolMinimo] ?? 99);
    }

    /** @return array<string, array<string,mixed>> */
    public function rutas(): array
    {
        return $this->rutas;
    }

    /** @return array<string,string> */
    public function parametros(): array
    {
        return $this->parametros;
    }

    /** @return array{tipo:string, codigo:int, vista:string, titulo:string, layout:string, modulo:string, rol:string, fase:string, ruta:string} */
    private function noEncontrado(): array
    {
        return [
            'tipo' => 'pagina', 'codigo' => 404, 'vista' => 'error/404', 'titulo' => 'Página no encontrada',
            'layout' => 'app', 'modulo' => '', 'rol' => 'lectura', 'fase' => 'F1', 'ruta' => $this->ruta,
        ];
    }
}
