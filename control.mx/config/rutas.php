<?php
/**
 * Mapa de rutas de control.mx.
 *
 * Es el índice ejecutable de la aplicación: cada entrada declara su vista, su
 * título, el layout que usa, el módulo del que forma parte (M1–M13), la fase
 * en que entra y el rol mínimo que la puede ver (sección 9).
 *
 * Roles, de menor a mayor: lectura · comercial · editor · admin · propietario.
 * `plataforma` es el Administrador ASX, con MFA obligatorio.
 */

declare(strict_types=1);

return [
    // === Autenticación (M1, F0–F1) =========================================
    '/entrar'                 => ['vista' => 'auth/entrar',            'titulo' => 'Entrar',                       'layout' => 'auth',   'modulo' => 'M1',  'rol' => 'publico'],
    '/registro'               => ['vista' => 'auth/registro',          'titulo' => 'Crear cuenta',                 'layout' => 'auth',   'modulo' => 'M1',  'rol' => 'publico'],
    '/recuperar'              => ['vista' => 'auth/recuperar',         'titulo' => 'Recuperar contraseña',         'layout' => 'auth',   'modulo' => 'M1',  'rol' => 'publico'],
    '/nueva-contrasena'       => ['vista' => 'auth/nueva-contrasena',  'titulo' => 'Elegir contraseña nueva',      'layout' => 'auth',   'modulo' => 'M1',  'rol' => 'publico'],
    '/verificacion'           => ['vista' => 'auth/verificacion',      'titulo' => 'Verificación en dos pasos',    'layout' => 'auth',   'modulo' => 'M1',  'rol' => 'publico'],
    '/invitacion'             => ['vista' => 'auth/invitacion',        'titulo' => 'Aceptar invitación',           'layout' => 'auth',   'modulo' => 'M1',  'rol' => 'publico'],
    '/bloqueo'                => ['vista' => 'auth/bloqueo',           'titulo' => 'Sesión bloqueada',             'layout' => 'auth',   'modulo' => 'M1',  'rol' => 'publico'],
    '/salir'                  => ['vista' => 'auth/salir',             'titulo' => 'Cerrar sesión',                'layout' => 'auth',   'modulo' => 'M1',  'rol' => 'publico'],

    // === Arranque (M1 · RF-009) ============================================
    '/bienvenida'             => ['vista' => 'inicio/bienvenida',      'titulo' => 'Configura tu cuenta',          'layout' => 'limpio', 'modulo' => 'M1',  'rol' => 'editor'],

    // === Inicio ============================================================
    '/'                       => ['vista' => 'inicio/tablero',         'titulo' => 'Inicio',                       'modulo' => 'M1',  'rol' => 'lectura'],

    // === Contactos y empresas (M2, F1) — el pilar ==========================
    '/contactos'              => ['vista' => 'contactos/lista',        'titulo' => 'Contactos',                    'modulo' => 'M2',  'rol' => 'lectura'],
    '/contactos/nuevo'        => ['vista' => 'contactos/editar',       'titulo' => 'Nuevo contacto',               'modulo' => 'M2',  'rol' => 'comercial'],
    '/contactos/ficha'        => ['vista' => 'contactos/ficha',        'titulo' => 'Ficha de contacto',            'modulo' => 'M2',  'rol' => 'lectura'],
    '/contactos/importar'     => ['vista' => 'contactos/importar',     'titulo' => 'Importar contactos',           'modulo' => 'M2',  'rol' => 'comercial'],
    '/contactos/fusionar'     => ['vista' => 'contactos/fusionar',     'titulo' => 'Fusionar duplicados',          'modulo' => 'M2',  'rol' => 'comercial'],
    '/contactos/listas'       => ['vista' => 'contactos/listas',       'titulo' => 'Listas',                       'modulo' => 'M2',  'rol' => 'lectura'],
    '/contactos/propiedades'  => ['vista' => 'contactos/propiedades',  'titulo' => 'Propiedades del contacto',     'modulo' => 'M2',  'rol' => 'admin'],
    '/contactos/papelera'     => ['vista' => 'contactos/papelera',     'titulo' => 'Papelera de contactos',        'modulo' => 'M2',  'rol' => 'admin'],
    '/empresas'               => ['vista' => 'contactos/empresas',     'titulo' => 'Empresas',                     'modulo' => 'M2',  'rol' => 'lectura'],
    '/empresas/ficha'         => ['vista' => 'contactos/empresa-ficha','titulo' => 'Ficha de empresa',             'modulo' => 'M2',  'rol' => 'lectura'],
    '/tareas'                 => ['vista' => 'contactos/tareas',       'titulo' => 'Tareas',                       'modulo' => 'M2',  'rol' => 'comercial'],

    // === Ficha de empresa · identidad de marca (M3, F1) ====================
    '/empresa'                => ['vista' => 'empresa/identidad',      'titulo' => 'Identidad de marca',           'modulo' => 'M3',  'rol' => 'editor'],
    '/empresa/contacto'       => ['vista' => 'empresa/contacto',       'titulo' => 'Datos de contacto',            'modulo' => 'M3',  'rol' => 'editor'],
    '/empresa/portal'         => ['vista' => 'empresa/portal',         'titulo' => 'Presencia en el portal',       'modulo' => 'M3',  'rol' => 'editor'],
    '/empresa/scripts'        => ['vista' => 'empresa/scripts',        'titulo' => 'Píxeles y mediciones',         'modulo' => 'M3',  'rol' => 'editor'],
    '/empresa/vista-previa'   => ['vista' => 'empresa/vista-previa',   'titulo' => 'Vista previa del perfil',      'modulo' => 'M3',  'rol' => 'editor'],

    // === Editor de landings (M4, F1) =======================================
    '/landings'               => ['vista' => 'landings/lista',         'titulo' => 'Mis páginas',                  'modulo' => 'M4',  'rol' => 'lectura'],
    '/landings/plantillas'    => ['vista' => 'landings/plantillas',    'titulo' => 'Galería de plantillas',        'modulo' => 'M4',  'rol' => 'editor'],
    '/landings/crear'         => ['vista' => 'landings/crear',         'titulo' => 'Crear página con IA',          'modulo' => 'M4',  'rol' => 'editor'],
    '/landings/editor'        => ['vista' => 'landings/editor',        'titulo' => 'Editor de página',             'layout' => 'limpio', 'modulo' => 'M4', 'rol' => 'editor'],
    '/landings/seo'           => ['vista' => 'landings/seo',           'titulo' => 'Buscadores y compartir',       'modulo' => 'M4',  'rol' => 'editor'],
    '/landings/publicar'      => ['vista' => 'landings/publicar',      'titulo' => 'Publicar página',              'modulo' => 'M4',  'rol' => 'editor'],
    '/landings/versiones'     => ['vista' => 'landings/versiones',     'titulo' => 'Historial de versiones',       'modulo' => 'M4',  'rol' => 'editor'],
    '/landings/imagenes'      => ['vista' => 'landings/imagenes',      'titulo' => 'Banco de imágenes',            'modulo' => 'M4',  'rol' => 'editor'],

    // === Formularios y captación (M5, F1) ==================================
    '/formularios'            => ['vista' => 'formularios/lista',      'titulo' => 'Formularios',                  'modulo' => 'M5',  'rol' => 'lectura'],
    '/formularios/constructor'=> ['vista' => 'formularios/constructor','titulo' => 'Constructor de formulario',    'modulo' => 'M5',  'rol' => 'editor'],
    '/formularios/envios'     => ['vista' => 'formularios/envios',     'titulo' => 'Envíos recibidos',             'modulo' => 'M5',  'rol' => 'comercial'],
    '/formularios/avisos'     => ['vista' => 'formularios/avisos',     'titulo' => 'Avisos de nuevo lead',         'modulo' => 'M5',  'rol' => 'editor'],

    // === Embudo Kanban (M6, F1) ============================================
    '/embudo'                 => ['vista' => 'embudo/tablero',         'titulo' => 'Embudo',                       'modulo' => 'M6',  'rol' => 'lectura'],
    '/embudo/configuracion'   => ['vista' => 'embudo/configuracion',   'titulo' => 'Embudos y etapas',             'modulo' => 'M6',  'rol' => 'admin'],
    '/embudo/reglas'          => ['vista' => 'embudo/reglas',          'titulo' => 'Reglas automáticas',           'modulo' => 'M6',  'rol' => 'admin'],
    '/embudo/resumen'         => ['vista' => 'embudo/resumen',         'titulo' => 'Resumen del embudo',           'modulo' => 'M6',  'rol' => 'lectura'],

    // === Ligas rastreadas (M7, F1) — el diferenciador ======================
    '/ligas'                  => ['vista' => 'ligas/lista',            'titulo' => 'Ligas rastreadas',             'modulo' => 'M7',  'rol' => 'comercial'],
    '/ligas/nueva'            => ['vista' => 'ligas/nueva',            'titulo' => 'Generar liga',                 'modulo' => 'M7',  'rol' => 'comercial'],
    '/ligas/lote'             => ['vista' => 'ligas/lote',             'titulo' => 'Generar ligas por lote',       'modulo' => 'M7',  'rol' => 'comercial'],
    '/ligas/detalle'          => ['vista' => 'ligas/detalle',          'titulo' => 'Detalle de la liga',           'modulo' => 'M7',  'rol' => 'comercial'],

    // === Estadísticas y mapas de calor (M8, F1–F2) =========================
    '/estadisticas'           => ['vista' => 'estadisticas/panel',     'titulo' => 'Estadísticas',                 'modulo' => 'M8',  'rol' => 'lectura'],
    '/estadisticas/mapa-clics'=> ['vista' => 'estadisticas/mapa-clics','titulo' => 'Mapa de clics',                'modulo' => 'M8',  'rol' => 'lectura'],
    '/estadisticas/mapa-scroll'=> ['vista' => 'estadisticas/mapa-scroll','titulo' => 'Mapa de scroll',             'modulo' => 'M8',  'rol' => 'lectura'],
    '/estadisticas/mapa-movimiento' => ['vista' => 'estadisticas/mapa-movimiento', 'titulo' => 'Mapa de movimiento', 'modulo' => 'M8', 'rol' => 'lectura', 'fase' => 'F2'],
    '/estadisticas/formularios'=> ['vista' => 'estadisticas/formularios','titulo' => 'Atención de formularios',    'modulo' => 'M8',  'rol' => 'lectura', 'fase' => 'F2'],
    '/estadisticas/grabaciones'=> ['vista' => 'estadisticas/grabaciones','titulo' => 'Grabaciones de sesión',      'modulo' => 'M8',  'rol' => 'lectura', 'fase' => 'F2'],
    '/estadisticas/resumen'   => ['vista' => 'estadisticas/resumen',   'titulo' => 'Resumen semanal',              'modulo' => 'M8',  'rol' => 'lectura', 'fase' => 'F2'],

    // === Inteligencia artificial (M10, F1–F2) ==============================
    '/ia'                     => ['vista' => 'ia/creditos',            'titulo' => 'Créditos de IA',               'modulo' => 'M10', 'rol' => 'admin'],
    '/ia/historial'           => ['vista' => 'ia/historial',           'titulo' => 'Historial de IA',              'modulo' => 'M10', 'rol' => 'admin'],

    // === Automatizaciones y escala (M13, F3) ===============================
    '/automatizaciones'       => ['vista' => 'automatizaciones/lista', 'titulo' => 'Automatizaciones',             'modulo' => 'M13', 'rol' => 'admin',   'fase' => 'F3'],
    '/automatizaciones/editor'=> ['vista' => 'automatizaciones/editor','titulo' => 'Editor de automatización',     'modulo' => 'M13', 'rol' => 'admin',   'fase' => 'F3'],
    '/experimentos'           => ['vista' => 'experimentos/lista',     'titulo' => 'Pruebas A/B',                  'modulo' => 'M13', 'rol' => 'editor',  'fase' => 'F3'],
    '/secuencias'             => ['vista' => 'secuencias/lista',       'titulo' => 'Secuencias de correo',         'modulo' => 'M13', 'rol' => 'editor',  'fase' => 'F3'],
    '/mcp'                    => ['vista' => 'mcp/llaves',             'titulo' => 'Agentes y MCP',                'modulo' => 'M10', 'rol' => 'admin',   'fase' => 'F2'],

    // === Tutoriales y adopción (M11, F1) ===================================
    '/ayuda'                  => ['vista' => 'ayuda/inicio',           'titulo' => 'Ayuda',                        'modulo' => 'M11', 'rol' => 'lectura'],
    '/ayuda/tutoriales'       => ['vista' => 'ayuda/tutoriales',       'titulo' => 'Tutoriales',                   'modulo' => 'M11', 'rol' => 'lectura'],
    '/ayuda/videos'           => ['vista' => 'ayuda/videos',           'titulo' => 'Videos',                       'modulo' => 'M11', 'rol' => 'lectura'],

    // === Equipo, cuenta y plan (M1) ========================================
    '/equipo'                 => ['vista' => 'equipo/usuarios',        'titulo' => 'Equipo',                       'modulo' => 'M1',  'rol' => 'admin'],
    '/equipo/invitaciones'    => ['vista' => 'equipo/invitaciones',    'titulo' => 'Invitaciones',                 'modulo' => 'M1',  'rol' => 'admin'],
    '/equipo/bitacora'        => ['vista' => 'equipo/bitacora',        'titulo' => 'Bitácora',                     'modulo' => 'M1',  'rol' => 'admin'],
    '/organizaciones'         => ['vista' => 'equipo/organizaciones',  'titulo' => 'Mis organizaciones',           'modulo' => 'M1',  'rol' => 'lectura'],
    '/cuenta'                 => ['vista' => 'cuenta/perfil',          'titulo' => 'Mi perfil',                    'modulo' => 'M1',  'rol' => 'lectura'],
    '/cuenta/seguridad'       => ['vista' => 'cuenta/seguridad',       'titulo' => 'Seguridad',                    'modulo' => 'M1',  'rol' => 'lectura'],
    '/cuenta/notificaciones'  => ['vista' => 'cuenta/notificaciones',  'titulo' => 'Notificaciones',               'modulo' => 'M1',  'rol' => 'lectura'],
    '/plan'                   => ['vista' => 'plan/planes',            'titulo' => 'Plan y precios',               'modulo' => 'M1',  'rol' => 'propietario'],
    '/plan/facturacion'       => ['vista' => 'plan/facturacion',       'titulo' => 'Facturación',                  'modulo' => 'M1',  'rol' => 'propietario'],
    '/plan/uso'               => ['vista' => 'plan/uso',               'titulo' => 'Consumo del plan',             'modulo' => 'M1',  'rol' => 'admin'],
    '/plan/referidos'         => ['vista' => 'plan/referidos',         'titulo' => 'Referidos',                    'modulo' => 'M1',  'rol' => 'admin',   'fase' => 'F2'],

    // === Panel de administración ASX (M12, F1–F2) ==========================
    '/admin'                  => ['vista' => 'admin/tablero',          'titulo' => 'Panel ASX',                    'modulo' => 'M12', 'rol' => 'plataforma'],
    '/admin/organizaciones'   => ['vista' => 'admin/organizaciones',   'titulo' => 'Organizaciones',               'modulo' => 'M12', 'rol' => 'plataforma'],
    '/admin/moderacion'       => ['vista' => 'admin/moderacion',       'titulo' => 'Cola de moderación',           'modulo' => 'M12', 'rol' => 'plataforma'],
    '/admin/categorias'       => ['vista' => 'admin/categorias',       'titulo' => 'Categorías del portal',        'modulo' => 'M12', 'rol' => 'plataforma'],
    '/admin/ciudades'         => ['vista' => 'admin/ciudades',         'titulo' => 'Ciudades',                     'modulo' => 'M12', 'rol' => 'plataforma'],
    '/admin/slugs'            => ['vista' => 'admin/slugs',            'titulo' => 'Direcciones reservadas',       'modulo' => 'M12', 'rol' => 'plataforma'],
    '/admin/banners'          => ['vista' => 'admin/banners',          'titulo' => 'Banners del portal',           'modulo' => 'M12', 'rol' => 'plataforma', 'fase' => 'F2'],
    '/admin/indexacion'       => ['vista' => 'admin/indexacion',       'titulo' => 'Salud de indexación',          'modulo' => 'M12', 'rol' => 'plataforma', 'fase' => 'F2'],
    '/admin/errores'          => ['vista' => 'admin/errores',          'titulo' => 'Registro de errores',          'modulo' => 'M12', 'rol' => 'plataforma', 'fase' => 'F2'],
    '/admin/suplantacion'     => ['vista' => 'admin/suplantacion',     'titulo' => 'Suplantación para soporte',    'modulo' => 'M12', 'rol' => 'plataforma'],
];
