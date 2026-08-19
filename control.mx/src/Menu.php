<?php
/**
 * Menú lateral de control.mx.
 *
 * El orden refleja el flujo de valor de F1 (19.5): ficha de empresa → páginas →
 * captación → contactos → embudo → ligas → estadísticas. Cada entrada declara
 * su rol mínimo; el menú solo dibuja lo que el rol alcanza, y el servidor lo
 * verifica otra vez en cada operación.
 */

declare(strict_types=1);

namespace Ctrl;

final class Menu
{
    /**
     * @return list<array{titulo?:string, icono?:string, ruta?:string, rol:string, hijos?:list<array{titulo:string, ruta:string, rol:string, insignia?:string}>, encabezado?:string}>
     */
    public static function estructura(): array
    {
        return [
            ['ruta' => '/', 'titulo' => 'Inicio', 'icono' => 'home', 'rol' => 'lectura'],

            ['encabezado' => 'Atraer', 'rol' => 'lectura'],
            [
                'titulo' => 'Mis páginas', 'icono' => 'layout', 'rol' => 'lectura',
                'hijos'  => [
                    ['titulo' => 'Todas mis páginas', 'ruta' => '/landings',            'rol' => 'lectura'],
                    ['titulo' => 'Crear con IA',      'ruta' => '/landings/crear',      'rol' => 'editor'],
                    ['titulo' => 'Plantillas',        'ruta' => '/landings/plantillas', 'rol' => 'editor'],
                    ['titulo' => 'Editor',            'ruta' => '/landings/editor',     'rol' => 'editor'],
                    ['titulo' => 'Buscadores',        'ruta' => '/landings/seo',        'rol' => 'editor'],
                    ['titulo' => 'Publicar',          'ruta' => '/landings/publicar',   'rol' => 'editor'],
                    ['titulo' => 'Versiones',         'ruta' => '/landings/versiones',  'rol' => 'editor'],
                    ['titulo' => 'Imágenes',          'ruta' => '/landings/imagenes',   'rol' => 'editor'],
                ],
            ],
            [
                'titulo' => 'Formularios', 'icono' => 'clipboard', 'rol' => 'lectura',
                'hijos'  => [
                    ['titulo' => 'Mis formularios', 'ruta' => '/formularios',             'rol' => 'lectura'],
                    ['titulo' => 'Constructor',     'ruta' => '/formularios/constructor', 'rol' => 'editor'],
                    ['titulo' => 'Envíos',          'ruta' => '/formularios/envios',      'rol' => 'comercial'],
                    ['titulo' => 'Avisos',          'ruta' => '/formularios/avisos',      'rol' => 'editor'],
                ],
            ],
            [
                'titulo' => 'Mi empresa', 'icono' => 'briefcase', 'rol' => 'editor',
                'hijos'  => [
                    ['titulo' => 'Identidad',       'ruta' => '/empresa',                'rol' => 'editor'],
                    ['titulo' => 'Contacto',        'ruta' => '/empresa/contacto',       'rol' => 'editor'],
                    ['titulo' => 'Portal ASX',      'ruta' => '/empresa/portal',         'rol' => 'editor'],
                    ['titulo' => 'Píxeles',         'ruta' => '/empresa/scripts',        'rol' => 'editor'],
                    ['titulo' => 'Vista previa',    'ruta' => '/empresa/vista-previa',   'rol' => 'editor'],
                ],
            ],

            ['encabezado' => 'Vender', 'rol' => 'lectura'],
            [
                'titulo' => 'Contactos', 'icono' => 'users', 'rol' => 'lectura',
                'hijos'  => [
                    ['titulo' => 'Todos',        'ruta' => '/contactos',             'rol' => 'lectura'],
                    ['titulo' => 'Nuevo',        'ruta' => '/contactos/nuevo',       'rol' => 'comercial'],
                    ['titulo' => 'Importar',     'ruta' => '/contactos/importar',    'rol' => 'comercial'],
                    ['titulo' => 'Duplicados',   'ruta' => '/contactos/fusionar',    'rol' => 'comercial'],
                    ['titulo' => 'Listas',       'ruta' => '/contactos/listas',      'rol' => 'lectura'],
                    ['titulo' => 'Empresas',     'ruta' => '/empresas',              'rol' => 'lectura'],
                    ['titulo' => 'Propiedades',  'ruta' => '/contactos/propiedades', 'rol' => 'admin'],
                    ['titulo' => 'Papelera',     'ruta' => '/contactos/papelera',    'rol' => 'admin'],
                ],
            ],
            [
                'titulo' => 'Embudo', 'icono' => 'columns', 'rol' => 'lectura',
                'hijos'  => [
                    ['titulo' => 'Tablero',      'ruta' => '/embudo',               'rol' => 'lectura'],
                    ['titulo' => 'Resumen',      'ruta' => '/embudo/resumen',       'rol' => 'lectura'],
                    ['titulo' => 'Etapas',       'ruta' => '/embudo/configuracion', 'rol' => 'admin'],
                    ['titulo' => 'Reglas',       'ruta' => '/embudo/reglas',        'rol' => 'admin'],
                ],
            ],
            ['ruta' => '/tareas', 'titulo' => 'Tareas', 'icono' => 'check-square', 'rol' => 'comercial'],
            [
                'titulo' => 'Ligas rastreadas', 'icono' => 'link', 'rol' => 'comercial',
                'hijos'  => [
                    ['titulo' => 'Mis ligas',    'ruta' => '/ligas',       'rol' => 'comercial'],
                    ['titulo' => 'Generar una',  'ruta' => '/ligas/nueva', 'rol' => 'comercial'],
                    ['titulo' => 'Por lote',     'ruta' => '/ligas/lote',  'rol' => 'comercial'],
                ],
            ],

            ['encabezado' => 'Medir', 'rol' => 'lectura'],
            [
                'titulo' => 'Estadísticas', 'icono' => 'bar-chart', 'rol' => 'lectura',
                'hijos'  => [
                    ['titulo' => 'Panel',                 'ruta' => '/estadisticas',                     'rol' => 'lectura'],
                    ['titulo' => 'Mapa de clics',         'ruta' => '/estadisticas/mapa-clics',          'rol' => 'lectura'],
                    ['titulo' => 'Mapa de scroll',        'ruta' => '/estadisticas/mapa-scroll',         'rol' => 'lectura'],
                    ['titulo' => 'Mapa de movimiento',    'ruta' => '/estadisticas/mapa-movimiento',     'rol' => 'lectura'],
                    ['titulo' => 'Formularios',           'ruta' => '/estadisticas/formularios',         'rol' => 'lectura'],
                    ['titulo' => 'Grabaciones',           'ruta' => '/estadisticas/grabaciones',         'rol' => 'lectura'],
                    ['titulo' => 'Resumen semanal',       'ruta' => '/estadisticas/resumen',             'rol' => 'lectura'],
                ],
            ],

            ['encabezado' => 'Automatizar', 'rol' => 'editor'],
            [
                'titulo' => 'Automatizaciones', 'icono' => 'zap', 'rol' => 'admin',
                'hijos'  => [
                    ['titulo' => 'Mis automatizaciones', 'ruta' => '/automatizaciones', 'rol' => 'admin'],
                    ['titulo' => 'Secuencias',           'ruta' => '/secuencias',       'rol' => 'editor'],
                    ['titulo' => 'Pruebas A/B',          'ruta' => '/experimentos',     'rol' => 'editor'],
                ],
            ],
            [
                'titulo' => 'Inteligencia artificial', 'icono' => 'cpu', 'rol' => 'admin',
                'hijos'  => [
                    ['titulo' => 'Créditos',   'ruta' => '/ia',           'rol' => 'admin'],
                    ['titulo' => 'Historial',  'ruta' => '/ia/historial', 'rol' => 'admin'],
                    ['titulo' => 'Agentes',    'ruta' => '/mcp',          'rol' => 'admin'],
                ],
            ],

            ['encabezado' => 'Cuenta', 'rol' => 'lectura'],
            [
                'titulo' => 'Equipo', 'icono' => 'user-plus', 'rol' => 'admin',
                'hijos'  => [
                    ['titulo' => 'Usuarios',      'ruta' => '/equipo',              'rol' => 'admin'],
                    ['titulo' => 'Invitaciones',  'ruta' => '/equipo/invitaciones', 'rol' => 'admin'],
                    ['titulo' => 'Bitácora',      'ruta' => '/equipo/bitacora',     'rol' => 'admin'],
                ],
            ],
            [
                'titulo' => 'Plan y pago', 'icono' => 'credit-card', 'rol' => 'admin',
                'hijos'  => [
                    ['titulo' => 'Mi plan',      'ruta' => '/plan',             'rol' => 'propietario'],
                    ['titulo' => 'Consumo',      'ruta' => '/plan/uso',         'rol' => 'admin'],
                    ['titulo' => 'Facturación',  'ruta' => '/plan/facturacion', 'rol' => 'propietario'],
                    ['titulo' => 'Referidos',    'ruta' => '/plan/referidos',   'rol' => 'admin'],
                ],
            ],
            ['ruta' => '/ayuda', 'titulo' => 'Ayuda y tutoriales', 'icono' => 'help-circle', 'rol' => 'lectura'],

            ['encabezado' => 'Administración ASX', 'rol' => 'plataforma'],
            [
                'titulo' => 'Panel ASX', 'icono' => 'shield', 'rol' => 'plataforma',
                'hijos'  => [
                    ['titulo' => 'Tablero global',   'ruta' => '/admin',                'rol' => 'plataforma'],
                    ['titulo' => 'Organizaciones',   'ruta' => '/admin/organizaciones', 'rol' => 'plataforma'],
                    ['titulo' => 'Moderación',       'ruta' => '/admin/moderacion',     'rol' => 'plataforma', 'insignia' => '3'],
                    ['titulo' => 'Categorías',       'ruta' => '/admin/categorias',     'rol' => 'plataforma'],
                    ['titulo' => 'Ciudades',         'ruta' => '/admin/ciudades',       'rol' => 'plataforma'],
                    ['titulo' => 'Direcciones',      'ruta' => '/admin/slugs',          'rol' => 'plataforma'],
                    ['titulo' => 'Banners',          'ruta' => '/admin/banners',        'rol' => 'plataforma'],
                    ['titulo' => 'Indexación',       'ruta' => '/admin/indexacion',     'rol' => 'plataforma'],
                    ['titulo' => 'Errores',          'ruta' => '/admin/errores',        'rol' => 'plataforma'],
                    ['titulo' => 'Suplantación',     'ruta' => '/admin/suplantacion',   'rol' => 'plataforma'],
                ],
            ],
        ];
    }

    /** Iconos Feather en línea: sin fuente de iconos ni petición extra. */
    public static function icono(string $nombre): string
    {
        $trazos = [
            'home'         => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
            'layout'       => '<rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/>',
            'clipboard'    => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>',
            'briefcase'    => '<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
            'users'        => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            'columns'      => '<path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7m0-18H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7m0-18v18"/>',
            'check-square' => '<polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
            'link'         => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
            'bar-chart'    => '<line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/>',
            'zap'          => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
            'cpu'          => '<rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/>',
            'user-plus'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>',
            'credit-card'  => '<rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/>',
            'help-circle'  => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
            'shield'       => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        ];

        return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . ($trazos[$nombre] ?? $trazos['layout']) . '</svg>';
    }
}
