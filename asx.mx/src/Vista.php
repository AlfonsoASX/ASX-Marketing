<?php
/**
 * Motor de plantillas mínimo del portal: PHP puro, sin dependencias.
 *
 * El CSS crítico se inserta en línea y el resto se difiere, para sostener el
 * presupuesto de RNF-002 (CSS crítico ≤ 14 KB) y el LCP ≤ 2.0 s de OBJ-08.
 */

declare(strict_types=1);

namespace Asx;

final class Vista
{
    /** @var array<string,mixed> */
    private array $datos = [];

    private Seo $seo;

    public function __construct(private string $plantilla)
    {
        $this->seo = new Seo();
    }

    /** @param array<string,mixed> $datos */
    public function con(array $datos): self
    {
        $this->datos = array_merge($this->datos, $datos);
        return $this;
    }

    public function seo(): Seo
    {
        return $this->seo;
    }

    /** Renderiza la vista dentro del layout del portal. */
    public function render(string $layout = 'layout'): string
    {
        $contenido = $this->capturar(ASX_RAIZ . '/vistas/' . $this->plantilla . '.php', ['seo' => $this->seo]);

        return $this->capturar(ASX_RAIZ . '/vistas/' . $layout . '.php', [
            'contenido' => $contenido,
            'seo'       => $this->seo,
        ]);
    }

    /** Renderiza sin layout (endpoints, sitemaps, fragmentos). */
    public function crudo(): string
    {
        return $this->capturar(ASX_RAIZ . '/vistas/' . $this->plantilla . '.php', ['seo' => $this->seo]);
    }

    /** @param array<string,mixed> $extra */
    private function capturar(string $archivo, array $extra = []): string
    {
        if (!is_file($archivo)) {
            throw new \RuntimeException("Vista no encontrada: {$archivo}");
        }

        $vista = $this;
        extract($this->datos, EXTR_SKIP);
        extract($extra, EXTR_OVERWRITE);

        ob_start();
        require $archivo;
        return (string) ob_get_clean();
    }

    /** Incrusta una parte reutilizable. @param array<string,mixed> $datos */
    public function parte(string $nombre, array $datos = []): void
    {
        $archivo = ASX_RAIZ . '/vistas/partes/' . $nombre . '.php';
        if (!is_file($archivo)) {
            return;
        }
        $vista = $this;
        $seo   = $this->seo;
        extract($this->datos, EXTR_SKIP);
        extract($datos, EXTR_OVERWRITE);
        require $archivo;
    }
}

// --- Ayudantes globales de plantilla ----------------------------------------

/** Escapa para contexto HTML. Todo eco de dato variable pasa por aquí. */
function e(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Escapa para atributos de URL, descartando esquemas peligrosos. */
function url(?string $valor): string
{
    $valor = trim($valor ?? '');
    if ($valor === '') {
        return '#';
    }
    if (preg_match('#^(javascript|data|vbscript):#i', $valor)) {
        return '#';
    }
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Ruta de un asset con versión, para caché inmutable sin renombrar. */
function activo(string $ruta): string
{
    return '/' . ltrim($ruta, '/') . '?v=' . ASX_VERSION_ASSETS;
}

/** Formatea un entero con separador de miles en español. */
function numero(int|float $valor): string
{
    return number_format((float) $valor, 0, '.', ',');
}

/** Formatea una cantidad en pesos mexicanos. */
function pesos(float $valor): string
{
    return '$' . number_format($valor, 0, '.', ',') . ' MXN';
}

/**
 * Mes y año en español. `date('F Y')` devuelve el mes en inglés sin importar
 * la configuración regional del servidor, así que la traducción es explícita.
 */
function mesYAno(string $fechaIso): string
{
    $marca = strtotime($fechaIso);
    if ($marca === false) {
        return '';
    }
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    return $meses[(int) date('n', $marca) - 1] . ' de ' . date('Y', $marca);
}

/** Corta un texto a un número de caracteres sin partir palabras. */
function recorte(string $texto, int $largo = 120): string
{
    $texto = trim(preg_replace('/\s+/u', ' ', strip_tags($texto)) ?? '');
    if (mb_strlen($texto) <= $largo) {
        return $texto;
    }
    $corte = mb_substr($texto, 0, $largo);
    $ultimo = mb_strrpos($corte, ' ');
    return rtrim($ultimo === false ? $corte : mb_substr($corte, 0, $ultimo), ' ,.;:') . '…';
}

/**
 * Lee el CSS crítico y lo devuelve minificado para insertarlo en línea.
 * En producción el resultado se cachea en memoria del proceso.
 */
function cssCritico(string $archivo): string
{
    static $memoria = [];
    if (isset($memoria[$archivo])) {
        return $memoria[$archivo];
    }
    $ruta = ASX_RAIZ . '/assets/css/' . $archivo;
    if (!is_readable($ruta)) {
        return $memoria[$archivo] = '';
    }
    $css = (string) file_get_contents($ruta);
    $css = preg_replace('#/\*(?!!)[^*]*\*+([^/][^*]*\*+)*/#', '', $css) ?? $css;
    $css = preg_replace('/\s*([{};:,>~])\s*/', '$1', $css) ?? $css;
    $css = preg_replace('/\s+/', ' ', $css) ?? $css;
    return $memoria[$archivo] = trim(str_replace(';}', '}', $css));
}
