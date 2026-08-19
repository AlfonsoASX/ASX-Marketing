<?php
/**
 * Motor de plantillas de control.mx y ayudantes de presentación.
 */

declare(strict_types=1);

namespace Ctrl;

final class Vista
{
    /** @var array<string,mixed> */
    private array $datos = [];

    /** @var list<string> Hojas de estilo de plugin que esta pantalla necesita. */
    private array $estilos = [];

    /** @var list<string> Scripts de plugin que esta pantalla necesita. */
    private array $scripts = [];

    public function __construct(private string $plantilla)
    {
    }

    /** @param array<string,mixed> $datos */
    public function con(array $datos): self
    {
        $this->datos = array_merge($this->datos, $datos);
        return $this;
    }

    /**
     * Declara los plugins de la plantilla que la pantalla usa. Se cargan solo
     * donde hacen falta: nada de incluir los 9 MB en todas las páginas.
     *
     * @param list<string> $estilos
     * @param list<string> $scripts
     */
    public function activos(array $estilos = [], array $scripts = []): self
    {
        $this->estilos = array_merge($this->estilos, $estilos);
        $this->scripts = array_merge($this->scripts, $scripts);
        return $this;
    }

    public function render(string $layout = 'app'): string
    {
        $contenido = $this->capturar(CTRL_RAIZ . '/vistas/' . $this->plantilla . '.php');

        return $this->capturar(CTRL_RAIZ . '/vistas/layout-' . $layout . '.php', [
            'contenido' => $contenido,
            'estilos'   => $this->estilos,
            'scripts'   => $this->scripts,
        ]);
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

    /** @param array<string,mixed> $datos */
    public function parte(string $nombre, array $datos = []): void
    {
        $archivo = CTRL_RAIZ . '/vistas/partes/' . $nombre . '.php';
        if (!is_file($archivo)) {
            return;
        }
        $vista = $this;
        extract($this->datos, EXTR_SKIP);
        extract($datos, EXTR_OVERWRITE);
        require $archivo;
    }
}

// --- Ayudantes globales -----------------------------------------------------

function e(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(?string $valor): string
{
    $valor = trim($valor ?? '');
    if ($valor === '' || preg_match('#^(javascript|data|vbscript):#i', $valor)) {
        return '#';
    }
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function activo(string $ruta): string
{
    return '/' . ltrim($ruta, '/') . '?v=' . CTRL_VERSION_ASSETS;
}

function numero(int|float $valor, int $decimales = 0): string
{
    return number_format((float) $valor, $decimales, '.', ',');
}

/** Dinero: numeric(12,2) + moneda, jamás float en la capa de datos (D-17). */
function pesos(float $valor, string $moneda = 'MXN'): string
{
    return '$' . number_format($valor, 2, '.', ',') . ' ' . $moneda;
}

function pesosCortos(float $valor): string
{
    if ($valor >= 1000000) {
        return '$' . number_format($valor / 1000000, 1, '.', '') . 'M';
    }
    if ($valor >= 1000) {
        return '$' . number_format($valor / 1000, 1, '.', '') . 'k';
    }
    return '$' . number_format($valor, 0, '.', ',');
}

function porcentaje(float $valor, int $decimales = 1): string
{
    return number_format($valor, $decimales, '.', ',') . '%';
}

/** Fecha relativa en español, para líneas de tiempo y listados. */
function haceQue(string $fechaIso): string
{
    $marca = strtotime($fechaIso);
    if ($marca === false) {
        return '';
    }

    // Una sola escala para pasado y futuro: el signo solo cambia el prefijo.
    $segundos = time() - $marca;
    $futuro   = $segundos < 0;
    $segundos = abs($segundos);

    if ($segundos < 60) {
        return $futuro ? 'en un momento' : 'hace un momento';
    }

    $prefijo = $futuro ? 'en' : 'hace';

    if ($segundos < 3600) {
        $m = (int) floor($segundos / 60);
        return "{$prefijo} {$m} " . ($m === 1 ? 'minuto' : 'minutos');
    }
    if ($segundos < 86400) {
        $h = (int) floor($segundos / 3600);
        return "{$prefijo} {$h} " . ($h === 1 ? 'hora' : 'horas');
    }
    if ($segundos < 2592000) {
        $d = (int) floor($segundos / 86400);
        return "{$prefijo} {$d} " . ($d === 1 ? 'día' : 'días');
    }

    return 'el ' . fechaLarga($fechaIso);
}

function fechaLarga(string $fechaIso): string
{
    $marca = strtotime($fechaIso);
    if ($marca === false) {
        return '';
    }
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    return date('j', $marca) . ' de ' . $meses[(int) date('n', $marca) - 1] . ' de ' . date('Y', $marca);
}

function fechaCorta(string $fechaIso): string
{
    $marca = strtotime($fechaIso);
    return $marca === false ? '' : date('d/m/Y', $marca);
}

function fechaHora(string $fechaIso): string
{
    $marca = strtotime($fechaIso);
    return $marca === false ? '' : date('d/m/Y H:i', $marca);
}

/** Iniciales para el avatar de un contacto o usuario. */
function iniciales(string $nombre): string
{
    $partes = preg_split('/\s+/', trim($nombre)) ?: [];
    $salida = '';
    foreach (array_slice($partes, 0, 2) as $parte) {
        $salida .= mb_strtoupper(mb_substr($parte, 0, 1));
    }
    return $salida === '' ? '?' : $salida;
}

/**
 * Color determinista para un avatar sin foto: el mismo nombre siempre produce
 * el mismo color, así la lista no cambia de aspecto entre cargas.
 */
function colorAvatar(string $semilla): string
{
    $colores = ['#4361ee', '#e7515a', '#00ab55', '#e2a03f', '#805dca', '#2196f3', '#f8538d', '#0d9488'];
    return $colores[abs(crc32($semilla)) % count($colores)];
}

function recorte(string $texto, int $largo = 120): string
{
    $texto = trim(preg_replace('/\s+/u', ' ', strip_tags($texto)) ?? '');
    if (mb_strlen($texto) <= $largo) {
        return $texto;
    }
    $corte  = mb_substr($texto, 0, $largo);
    $ultimo = mb_strrpos($corte, ' ');
    return rtrim($ultimo === false ? $corte : mb_substr($corte, 0, $ultimo), ' ,.;:') . '…';
}
