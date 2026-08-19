<?php
/**
 * Capa de datos de demostración de control.mx.
 *
 * Ninguna pantalla de esta entrega consulta Supabase. La FORMA de cada registro
 * sí es la definitiva (esquemas core, crm, pipe, land, track, portal, ai), para
 * que conectar la base sea sustituir el cuerpo de estos métodos sin tocar las
 * vistas.
 *
 * La semilla es determinista: la misma pantalla se ve igual en cada carga, que
 * es lo que permite comparar diseños y detectar regresiones visuales.
 */

declare(strict_types=1);

namespace Ctrl;

final class Datos
{
    /** @var array<string,mixed> */
    private static array $memoria = [];

    // === Sesión y organización ==============================================

    /** Roles válidos, de menor a mayor alcance, más el de plataforma. */
    public const ROLES = ['lectura', 'comercial', 'editor', 'admin', 'propietario', 'plataforma'];

    /**
     * Usuario en sesión.
     *
     * Mientras la fuente sean fixtures, `?rol=` permite recorrer la aplicación
     * con cada permiso y comprobar que el menú y las pantallas responden como
     * deben. Al conectar Supabase Auth el rol saldrá de la membresía y este
     * atajo desaparece con el resto del cuerpo del método.
     *
     * @return array<string,mixed>
     */
    public static function usuario(): array
    {
        $rol = $_GET['rol'] ?? 'propietario';
        if (!in_array($rol, self::ROLES, true)) {
            $rol = 'propietario';
        }

        $perfiles = [
            'plataforma' => ['nombre' => 'Tomás Rivera',    'correo' => 'tomas@asx.mx',              'puesto' => 'Administrador ASX', 'mfa' => true],
            'propietario'=> ['nombre' => 'Karla Domínguez', 'correo' => 'karla@agenciaenfoque.mx',   'puesto' => 'Directora',         'mfa' => false],
            'admin'      => ['nombre' => 'Paola Rincón',    'correo' => 'paola@agenciaenfoque.mx',   'puesto' => 'Administradora',    'mfa' => false],
            'editor'     => ['nombre' => 'Diego Fuentes',   'correo' => 'diego@agenciaenfoque.mx',   'puesto' => 'Diseñador',         'mfa' => true],
            'comercial'  => ['nombre' => 'Mónica Estrada',  'correo' => 'monica@agenciaenfoque.mx',  'puesto' => 'Ejecutiva de venta','mfa' => false],
            'lectura'    => ['nombre' => 'Tomás Ledesma',   'correo' => 'tomas.l@agenciaenfoque.mx', 'puesto' => 'Consultor',         'mfa' => false],
        ];

        return $perfiles[$rol] + [
            'id'         => 'usr_' . $rol,
            'rol'        => $rol,
            'avatar'     => null,
            'suplantado' => false,
        ];
    }

    /** @return array<string,mixed> */
    public static function organizacion(): array
    {
        return [
            'id'          => 'org_01',
            'nombre'      => 'Agencia Enfoque',
            'slug'        => 'agencia-enfoque',
            'plan'        => 'agencia',
            'plan_nombre' => 'Agencia',
            'ciclo'       => 'mensual',
            'renueva'     => '2026-09-14',
            'creada'      => '2026-02-14',
            'origen'      => 'referido',
        ];
    }

    /** Un usuario puede pertenecer a varias organizaciones (RF-003). @return list<array<string,mixed>> */
    public static function organizaciones(): array
    {
        return [
            ['id' => 'org_01', 'nombre' => 'Agencia Enfoque',       'rol' => 'Propietario',   'plan' => 'Agencia',  'activa' => true,  'landings' => 12, 'contactos' => 4218],
            ['id' => 'org_02', 'nombre' => 'Clínica Dental Sonrisa','rol' => 'Administrador', 'plan' => 'Crece',    'activa' => false, 'landings' => 3,  'contactos' => 1842],
            ['id' => 'org_03', 'nombre' => 'Taquería El Fogón',     'rol' => 'Editor',        'plan' => 'Emprende', 'activa' => false, 'landings' => 2,  'contactos' => 613],
            ['id' => 'org_04', 'nombre' => 'Hotel Brisa',           'rol' => 'Administrador', 'plan' => 'Crece',    'activa' => false, 'landings' => 4,  'contactos' => 2905],
            ['id' => 'org_05', 'nombre' => 'Inmobiliaria Raíz',     'rol' => 'Comercial',     'plan' => 'Agencia',  'activa' => false, 'landings' => 5,  'contactos' => 1170],
        ];
    }

    /**
     * Límites y consumo del plan. Se verifican en SERVIDOR en cada operación
     * que consuma cuota, con aviso al 80% (RF-008, RF-300).
     *
     * @return array<string, array{usado:int, limite:int, etiqueta:string}>
     */
    public static function consumo(): array
    {
        return [
            'landings'  => ['usado' => 12,   'limite' => 20,    'etiqueta' => 'Páginas publicadas'],
            'contactos' => ['usado' => 4218, 'limite' => 10000, 'etiqueta' => 'Contactos'],
            'usuarios'  => ['usado' => 6,    'limite' => 10,    'etiqueta' => 'Usuarios'],
            'creditos'  => ['usado' => 612,  'limite' => 750,   'etiqueta' => 'Créditos de IA este mes'],
            'orgs'      => ['usado' => 5,    'limite' => 5,     'etiqueta' => 'Organizaciones'],
            'grabaciones'=> ['usado' => 318, 'limite' => 500,   'etiqueta' => 'Grabaciones este mes'],
        ];
    }

    // === Contactos (crm.contact) ============================================

    /** @return list<array<string,mixed>> */
    public static function contactos(): array
    {
        if (isset(self::$memoria['contactos'])) {
            return self::$memoria['contactos'];
        }

        $base = [
            ['Luis',     'Hernández Pérez',   'luis.hernandez@constructoraeje.mx',  '5215512340001', 'Constructora Eje',       'Director de obra',    'Ciudad de México', 'landing',    'oportunidad', 92, 'Propuesta',  48000.00],
            ['Mónica',   'Salazar Ruiz',      'monica.salazar@hotelbrisa.mx',       '5219981230002', 'Hotel Brisa',            'Gerente comercial',   'Cancún',           'liga',       'cliente',     88, 'Ganado',     125000.00],
            ['Roberto',  'Aguilar Mendoza',   'raguilar@tallerruiz.mx',             '5212224560003', 'Taller Ruiz',            'Dueño',               'Puebla',           'formulario', 'oportunidad', 74, 'Interesado', 18500.00],
            ['Gabriela', 'Torres Núñez',      'gtorres@clinicasonrisa.mx',          '5219994060004', 'Clínica Sonrisa',        'Administradora',      'Mérida',           'portal',     'cliente',     81, 'Ganado',     92000.00],
            ['Fernando', 'Ríos Camacho',      'fernando@inmobiliariaraiz.mx',       '5219991230005', 'Inmobiliaria Raíz',      'Socio',               'Mérida',           'referido',   'oportunidad', 69, 'Contactado', 240000.00],
            ['Alejandra','Vega Morales',      'ale.vega@academialingua.mx',         '5213336150006', 'Academia Lingua',        'Directora',           'Guadalajara',      'formulario', 'oportunidad', 63, 'Nuevo',      36000.00],
            ['Sergio',   'Peña Ortiz',        null,                                 '5218123450007', 'Grupo Lozzania',         'Contador',            'Monterrey',        'liga',       'lead',        57, 'Contactado', 15000.00],
            ['Daniela',  'Cruz Herrera',      'dcruz@esteticaluna.mx',              '5213364120008', 'Estética Luna',          'Dueña',               'Guadalajara',      'landing',    'lead',        52, 'Nuevo',      8900.00],
            ['Ricardo',  'Márquez Solís',     'rmarquez@seguridadvigia.mx',         '5218444160009', 'Seguridad Vigía',        'Gerente',             'Saltillo',         'formulario', 'oportunidad', 71, 'Interesado', 64000.00],
            ['Paulina',  'Ibarra Fuentes',    'paulina@salonencanto.mx',            '5214777190010', 'Salón Jardín Encanto',   'Coordinadora',        'León',             'liga',       'oportunidad', 78, 'Propuesta',  85000.00],
            ['Andrés',   'Guzmán Lara',       'aguzman@mudanzasnorte.mx',           '5216144150011', 'Mudanzas del Norte',     'Operaciones',         'Chihuahua',        'portal',     'lead',        44, 'Nuevo',      12000.00],
            ['Verónica', 'Núñez Castillo',    'vnunez@tintaviva.mx',                '5215574020012', 'Imprenta Tinta Viva',    'Ventas',              'Ciudad de México', 'formulario', 'cliente',     85, 'Ganado',     58000.00],
            ['Javier',   'Sandoval Ruiz',     null,                                 '5216646340013', 'Gimnasio Fuerza',        'Dueño',               'Tijuana',          'landing',    'lead',        38, 'Perdido',    22000.00],
            ['Claudia',  'Espinosa Vidal',    'claudia@boutiquealma.mx',            '5214448110014', 'Boutique Alma',          'Dueña',               'San Luis Potosí',  'portal',     'lead',        41, 'Nuevo',      9500.00],
            ['Emilio',   'Cabrera Duarte',    'ecabrera@segurohorizonte.mx',        '5216622170015', 'Seguros Horizonte',      'Agente',              'Hermosillo',       'referido',   'oportunidad', 66, 'Interesado', 43000.00],
            ['Natalia',  'Rangel Ochoa',      'nrangel@constructoracimiento.mx',    '5214422900016', 'Constructora Cimiento',  'Arquitecta',          'Querétaro',        'liga',       'oportunidad', 73, 'Propuesta',  310000.00],
            ['Óscar',    'Delgado Mena',      'odelgado@estudiopixel.mx',           '5215563920017', 'Estudio Pixel',          'Fotógrafo',           'Ciudad de México', 'formulario', 'lead',        49, 'Contactado', 27000.00],
            ['Lucía',    'Barrera Fonseca',   'lbarrera@veterinariapatitas.mx',     '5214422140018', 'Veterinaria Patitas',    'Administradora',      'Querétaro',        'landing',    'cliente',     79, 'Ganado',     46000.00],
            ['Héctor',   'Zamora Ríos',       'hzamora@metricool.mx',               '5215551280019', 'Metricool',              'Técnico',             'Ciudad de México', 'liga',       'lead',        55, 'Nuevo',      6800.00],
            ['Adriana',  'Fuentes Palma',     'afuentes@marisqueriaelancla.mx',     '5212299320020', 'Marisquería El Ancla',   'Gerente',             'Veracruz',         'portal',     'lead',        47, 'Contactado', 19000.00],
            ['Manuel',   'Ochoa Salinas',     'mochoa@lavanderiaburbuja.mx',        '5217222130021', 'Lavandería Burbuja',     'Dueño',               'Toluca',           'formulario', 'lead',        35, 'Nuevo',      5400.00],
            ['Rebeca',   'Pineda Cortés',     'rpineda@vegaasociados.mx',           '5215528670022', 'Bufete Vega',            'Socia',               'Ciudad de México', 'referido',   'oportunidad', 83, 'Propuesta',  180000.00],
            ['Iván',     'Cervantes Rojas',   null,                                 '5216698510023', 'Bar La Terraza',         'Encargado',           'Mazatlán',         'landing',    'lead',        31, 'Perdido',    14000.00],
            ['Sofía',    'Miranda Aguirre',   'smiranda@taqueriaelfogon.mx',        '5218181230024', 'Taquería El Fogón',      'Encargada',           'Monterrey',        'liga',       'cliente',     76, 'Ganado',     67000.00],
        ];

        $contactos = [];
        foreach ($base as $i => $c) {
            $dias = ($i * 3) % 90;
            $contactos[] = [
                'id'              => sprintf('con_%03d', $i + 1),
                'nombre'          => $c[0],
                'apellidos'       => $c[1],
                'nombre_completo' => $c[0] . ' ' . $c[1],
                'correo'          => $c[2],
                'telefono'        => $c[3],
                'telefono_visible'=> $c[3] !== null ? '+' . substr($c[3], 0, 2) . ' ' . substr($c[3], 3, 2) . ' ' . substr($c[3], 5, 4) . ' ' . substr($c[3], 9) : null,
                'whatsapp'        => $c[3],
                'empresa'         => $c[4],
                'puesto'          => $c[5],
                'ciudad'          => $c[6],
                'origen'          => $c[7],
                'etapa_vida'      => $c[8],
                'puntaje'         => $c[9],
                'etapa_embudo'    => $c[10],
                'valor'           => $c[11],
                'moneda'          => 'MXN',
                'responsable'     => ['Karla Domínguez', 'Mónica Estrada', 'Diego Fuentes'][$i % 3],
                'consentimiento'  => $i % 11 !== 0,
                'creado'          => date('c', strtotime("-{$dias} days")),
                'ultima_actividad'=> date('c', strtotime('-' . (($i * 7) % 40) . ' hours')),
                'etiquetas'       => array_slice(['Prioridad alta', 'Recompra', 'Campaña agosto', 'Referido', 'Frío'], $i % 4, ($i % 2) + 1),
            ];
        }

        return self::$memoria['contactos'] = $contactos;
    }

    /** @return array<string,mixed>|null */
    public static function contacto(string $id): ?array
    {
        foreach (self::contactos() as $contacto) {
            if ($contacto['id'] === $id) {
                return $contacto;
            }
        }
        return self::contactos()[0] ?? null;
    }

    /**
     * Línea de tiempo del contacto: todo evento medible aterriza aquí, ordenado
     * y filtrable por tipo (RF-028). Es el pilar del producto.
     *
     * @return list<array<string,mixed>>
     */
    public static function lineaDeTiempo(string $contactoId): array
    {
        return [
            ['tipo' => 'liga_abierta',   'titulo' => 'Abrió la propuesta',              'detalle' => 'Página «Constructoras y remodelación» · iPhone · Ciudad de México · 3.ª apertura', 'cuando' => date('c', strtotime('-6 minutes')),  'icono' => 'link',      'color' => 'success'],
            ['tipo' => 'etapa',          'titulo' => 'Pasó a Propuesta',                'detalle' => 'Regla automática «Abrió la liga 2 veces» · antes: Interesado',                     'cuando' => date('c', strtotime('-5 minutes')),  'icono' => 'columns',   'color' => 'info'],
            ['tipo' => 'nota',           'titulo' => 'Nota de Karla Domínguez',         'detalle' => 'Pidió desglosar el costo de acabados aparte. Le urge cerrar antes de fin de mes.',  'cuando' => date('c', strtotime('-2 hours')),    'icono' => 'edit',      'color' => 'secondary'],
            ['tipo' => 'scroll',         'titulo' => 'Leyó el 90% de la página',        'detalle' => 'Se detuvo 2 min 14 s en el bloque de precios',                                     'cuando' => date('c', strtotime('-1 day')),      'icono' => 'bar-chart', 'color' => 'primary'],
            ['tipo' => 'wa_click',       'titulo' => 'Tocó el botón de WhatsApp',       'detalle' => 'Desde la página «Obra nueva y remodelación»',                                      'cuando' => date('c', strtotime('-1 day -3 hours')), 'icono' => 'message', 'color' => 'success'],
            ['tipo' => 'tarea',          'titulo' => 'Tarea completada',                'detalle' => 'Llamar para confirmar visita a obra · Karla Domínguez',                            'cuando' => date('c', strtotime('-2 days')),     'icono' => 'check',     'color' => 'success'],
            ['tipo' => 'llamada',        'titulo' => 'Llamada registrada',              'detalle' => '12 minutos · Resultado: interesado, pide propuesta formal',                        'cuando' => date('c', strtotime('-3 days')),     'icono' => 'phone',     'color' => 'secondary'],
            ['tipo' => 'formulario',     'titulo' => 'Envió el formulario',             'detalle' => 'Página «Obra nueva y remodelación» · Campaña: agosto-remodelacion',                'cuando' => date('c', strtotime('-6 days')),     'icono' => 'clipboard', 'color' => 'primary'],
            ['tipo' => 'consentimiento', 'titulo' => 'Otorgó su consentimiento',        'detalle' => 'Aviso de privacidad v1.0 · finalidad: contacto comercial · origen: formulario',     'cuando' => date('c', strtotime('-6 days')),     'icono' => 'shield',    'color' => 'info'],
            ['tipo' => 'contacto',       'titulo' => 'Contacto creado',                 'detalle' => 'Origen: formulario de landing · deduplicado por teléfono',                          'cuando' => date('c', strtotime('-6 days')),     'icono' => 'user',      'color' => 'secondary'],
        ];
    }

    // === Empresas (crm.company) =============================================

    /** @return list<array<string,mixed>> */
    public static function empresas(): array
    {
        return [
            ['id' => 'emp_01', 'nombre' => 'Constructora Eje',      'sector' => 'Construcción',    'ciudad' => 'Ciudad de México', 'contactos' => 4, 'valor' => 480000.00, 'sitio' => 'constructoraeje.mx',  'rfc' => 'CEJ180422AB1'],
            ['id' => 'emp_02', 'nombre' => 'Hotel Brisa',           'sector' => 'Hospedaje',       'ciudad' => 'Cancún',           'contactos' => 3, 'valor' => 325000.00, 'sitio' => 'hotelbrisa.mx',       'rfc' => 'HBR150310CD2'],
            ['id' => 'emp_03', 'nombre' => 'Clínica Sonrisa',       'sector' => 'Salud',           'ciudad' => 'Mérida',           'contactos' => 2, 'valor' => 192000.00, 'sitio' => 'clinicasonrisa.mx',   'rfc' => 'CSO120814EF3'],
            ['id' => 'emp_04', 'nombre' => 'Inmobiliaria Raíz',     'sector' => 'Bienes raíces',   'ciudad' => 'Mérida',           'contactos' => 5, 'valor' => 640000.00, 'sitio' => 'inmobiliariaraiz.mx', 'rfc' => 'IRA190205GH4'],
            ['id' => 'emp_05', 'nombre' => 'Grupo Lozzania',        'sector' => 'Contabilidad',    'ciudad' => 'Monterrey',        'contactos' => 3, 'valor' => 215000.00, 'sitio' => 'lozzania.mx',         'rfc' => 'GLO160918IJ5'],
            ['id' => 'emp_06', 'nombre' => 'Constructora Cimiento', 'sector' => 'Construcción',    'ciudad' => 'Querétaro',        'contactos' => 2, 'valor' => 310000.00, 'sitio' => null,                  'rfc' => 'CCI210607KL6'],
            ['id' => 'emp_07', 'nombre' => 'Bufete Vega',           'sector' => 'Legal',           'ciudad' => 'Ciudad de México', 'contactos' => 4, 'valor' => 268000.00, 'sitio' => 'vegaasociados.mx',    'rfc' => 'BVE140129MN7'],
            ['id' => 'emp_08', 'nombre' => 'Seguridad Vigía',       'sector' => 'Seguridad',       'ciudad' => 'Saltillo',         'contactos' => 2, 'valor' => 128000.00, 'sitio' => null,                  'rfc' => 'SVI200311OP8'],
        ];
    }

    // === Embudo (pipe.pipeline, pipe.stage, pipe.card) ======================

    /**
     * Etapas del embudo por defecto (RF-090). El tipo distingue abierta de
     * ganada y perdida: de ahí salen conversión y tiempo de ciclo.
     *
     * @return list<array<string,mixed>>
     */
    public static function etapas(): array
    {
        return [
            ['id' => 'eta_1', 'nombre' => 'Nuevo',      'color' => '#4361ee', 'probabilidad' => 10,  'tipo' => 'abierta'],
            ['id' => 'eta_2', 'nombre' => 'Contactado', 'color' => '#2196f3', 'probabilidad' => 25,  'tipo' => 'abierta'],
            ['id' => 'eta_3', 'nombre' => 'Interesado', 'color' => '#e2a03f', 'probabilidad' => 45,  'tipo' => 'abierta'],
            ['id' => 'eta_4', 'nombre' => 'Propuesta',  'color' => '#805dca', 'probabilidad' => 70,  'tipo' => 'abierta'],
            ['id' => 'eta_5', 'nombre' => 'Ganado',     'color' => '#00ab55', 'probabilidad' => 100, 'tipo' => 'ganada'],
            ['id' => 'eta_6', 'nombre' => 'Perdido',    'color' => '#e7515a', 'probabilidad' => 0,   'tipo' => 'perdida'],
        ];
    }

    /**
     * Tarjetas del tablero. La tarjeta ES la oportunidad y siempre va asociada
     * al menos a un contacto (D-14).
     *
     * @return list<array<string,mixed>>
     */
    public static function tarjetas(): array
    {
        $tarjetas = [];
        foreach (self::contactos() as $i => $contacto) {
            $tarjetas[] = [
                'id'            => sprintf('tar_%03d', $i + 1),
                'titulo'        => $contacto['empresa'],
                'contacto'      => $contacto['nombre_completo'],
                'contacto_id'   => $contacto['id'],
                'empresa'       => $contacto['empresa'],
                'valor'         => $contacto['valor'],
                'moneda'        => 'MXN',
                'etapa'         => $contacto['etapa_embudo'],
                'responsable'   => $contacto['responsable'],
                'cierre'        => date('Y-m-d', strtotime('+' . (($i * 5) % 45 + 3) . ' days')),
                'dias_en_etapa' => ($i * 4) % 26,
                'etiquetas'     => $contacto['etiquetas'],
                'tareas'        => $i % 3,
                'puntaje'       => $contacto['puntaje'],
                'ultima'        => $contacto['ultima_actividad'],
            ];
        }
        return $tarjetas;
    }

    /** @return list<array<string,mixed>> */
    public static function tarjetasDeEtapa(string $etapa): array
    {
        return array_values(array_filter(self::tarjetas(), static fn(array $t): bool => $t['etapa'] === $etapa));
    }

    // === Landings (land.landing) ============================================

    /** @return list<array<string,mixed>> */
    public static function landings(): array
    {
        return [
            ['id' => 'lan_01', 'titulo' => 'Obra nueva y remodelación',    'slug' => 'constructora-cimiento-obra',  'estado' => 'publicada',    'moderacion' => 'aprobada',  'visitas' => 4820, 'leads' => 214, 'conversion' => 4.4, 'version' => 7, 'actualizada' => date('c', strtotime('-2 days')),  'lcp' => 1.7, 'peso' => 46],
            ['id' => 'lan_02', 'titulo' => 'Reparación de celulares',      'slug' => 'metricool',                   'estado' => 'publicada',    'moderacion' => 'aprobada',  'visitas' => 9140, 'leads' => 641, 'conversion' => 7.0, 'version' => 4, 'actualizada' => date('c', strtotime('-6 days')),  'lcp' => 1.4, 'peso' => 38],
            ['id' => 'lan_03', 'titulo' => 'Taquizas a domicilio',         'slug' => 'taquiza-el-fogon',            'estado' => 'publicada',    'moderacion' => 'aprobada',  'visitas' => 2140, 'leads' => 96,  'conversion' => 4.5, 'version' => 2, 'actualizada' => date('c', strtotime('-9 days')),  'lcp' => 1.6, 'peso' => 41],
            ['id' => 'lan_04', 'titulo' => 'Jardín de bodas',              'slug' => 'jardin-encanto-bodas',        'estado' => 'publicada',    'moderacion' => 'aprobada',  'visitas' => 3260, 'leads' => 118, 'conversion' => 3.6, 'version' => 3, 'actualizada' => date('c', strtotime('-12 days')), 'lcp' => 1.9, 'peso' => 52],
            ['id' => 'lan_05', 'titulo' => 'Seguro de auto comparado',     'slug' => 'seguros-horizonte-auto',      'estado' => 'publicada',    'moderacion' => 'aprobada',  'visitas' => 1580, 'leads' => 132, 'conversion' => 8.4, 'version' => 2, 'actualizada' => date('c', strtotime('-15 days')), 'lcp' => 1.3, 'peso' => 33],
            ['id' => 'lan_06', 'titulo' => 'Cursos de inglés',             'slug' => 'academia-lingua-ingles',      'estado' => 'publicada',    'moderacion' => 'aprobada',  'visitas' => 640,  'leads' => 44,  'conversion' => 6.9, 'version' => 1, 'actualizada' => date('c', strtotime('-4 days')),  'lcp' => 1.5, 'peso' => 36],
            ['id' => 'lan_07', 'titulo' => 'Lavandería a domicilio',       'slug' => 'lavanderia-burbuja',          'estado' => 'publicada',    'moderacion' => 'aprobada',  'visitas' => 860,  'leads' => 61,  'conversion' => 7.1, 'version' => 1, 'actualizada' => date('c', strtotime('-1 day')),   'lcp' => 1.2, 'peso' => 29],
            ['id' => 'lan_08', 'titulo' => 'Campaña septiembre — borrador','slug' => 'campana-septiembre',          'estado' => 'borrador',     'moderacion' => 'sin_enviar','visitas' => 0,    'leads' => 0,   'conversion' => 0.0, 'version' => 3, 'actualizada' => date('c', strtotime('-3 hours')), 'lcp' => null, 'peso' => 44],
            ['id' => 'lan_09', 'titulo' => 'Mudanzas foráneas',            'slug' => 'mudanzas-del-norte-foraneas', 'estado' => 'en_revision',  'moderacion' => 'pendiente', 'visitas' => 0,    'leads' => 0,   'conversion' => 0.0, 'version' => 1, 'actualizada' => date('c', strtotime('-8 hours')), 'lcp' => null, 'peso' => 39],
            ['id' => 'lan_10', 'titulo' => 'Promoción de verano',          'slug' => 'promo-verano-fuerza',         'estado' => 'despublicada', 'moderacion' => 'aprobada',  'visitas' => 1920, 'leads' => 88,  'conversion' => 4.6, 'version' => 2, 'actualizada' => date('c', strtotime('-46 days')), 'lcp' => 1.8, 'peso' => 47],
            ['id' => 'lan_11', 'titulo' => 'Cámaras para empresa',         'slug' => 'seguridad-vigia-empresas',    'estado' => 'publicada',    'moderacion' => 'aprobada',  'visitas' => 1120, 'leads' => 57,  'conversion' => 5.1, 'version' => 2, 'actualizada' => date('c', strtotime('-20 days')), 'lcp' => 1.6, 'peso' => 40],
            ['id' => 'lan_12', 'titulo' => 'Fotografía de bodas',          'slug' => 'estudio-pixel-bodas',         'estado' => 'publicada',    'moderacion' => 'aprobada',  'visitas' => 2380, 'leads' => 103, 'conversion' => 4.3, 'version' => 5, 'actualizada' => date('c', strtotime('-7 days')),  'lcp' => 2.1, 'peso' => 58],
        ];
    }

    /**
     * Bloques del documento estructurado que edita el editor (RF-053).
     *
     * @return list<array<string,mixed>>
     */
    public static function bloques(): array
    {
        return [
            ['id' => 'blq_1', 'tipo' => 'portada',     'nombre' => 'Portada',            'resumen' => 'Tu obra terminada a tiempo y a precio cerrado',       'oculto_movil' => false, 'oculto_escritorio' => false],
            ['id' => 'blq_2', 'tipo' => 'logotipos',   'nombre' => 'Logotipos',          'resumen' => '6 marcas de confianza',                               'oculto_movil' => true,  'oculto_escritorio' => false],
            ['id' => 'blq_3', 'tipo' => 'texto',       'nombre' => 'Texto',              'resumen' => 'Doce años construyendo en Querétaro',                 'oculto_movil' => false, 'oculto_escritorio' => false],
            ['id' => 'blq_4', 'tipo' => 'galeria',     'nombre' => 'Galería',            'resumen' => '6 imágenes de obra terminada',                        'oculto_movil' => false, 'oculto_escritorio' => false],
            ['id' => 'blq_5', 'tipo' => 'precios',     'nombre' => 'Precios',            'resumen' => '3 paquetes',                                          'oculto_movil' => false, 'oculto_escritorio' => false],
            ['id' => 'blq_6', 'tipo' => 'testimonios', 'nombre' => 'Testimonios',        'resumen' => '3 clientes',                                          'oculto_movil' => false, 'oculto_escritorio' => false],
            ['id' => 'blq_7', 'tipo' => 'faq',         'nombre' => 'Preguntas',          'resumen' => '4 preguntas frecuentes',                              'oculto_movil' => false, 'oculto_escritorio' => false],
            ['id' => 'blq_8', 'tipo' => 'formulario',  'nombre' => 'Formulario',         'resumen' => 'Solicitar presupuesto · 5 campos',                    'oculto_movil' => false, 'oculto_escritorio' => false],
            ['id' => 'blq_9', 'tipo' => 'mapa',        'nombre' => 'Mapa',               'resumen' => 'Querétaro, Querétaro',                                'oculto_movil' => false, 'oculto_escritorio' => false],
        ];
    }

    /** Catálogo de bloques que se pueden insertar (RF-053). @return list<array{tipo:string,nombre:string,descripcion:string}> */
    public static function catalogoBloques(): array
    {
        return [
            ['tipo' => 'encabezado',       'nombre' => 'Encabezado',       'descripcion' => 'Barra superior con tu nombre y botones'],
            ['tipo' => 'portada',          'nombre' => 'Portada',          'descripcion' => 'Titular grande, apoyo y botón principal'],
            ['tipo' => 'texto',            'nombre' => 'Texto',            'descripcion' => 'Un título y un párrafo'],
            ['tipo' => 'imagen',           'nombre' => 'Imagen',           'descripcion' => 'Una imagen con texto alternativo'],
            ['tipo' => 'galeria',          'nombre' => 'Galería',          'descripcion' => 'Varias imágenes en rejilla'],
            ['tipo' => 'video',            'nombre' => 'Video',            'descripcion' => 'YouTube o Vimeo, sin cookies'],
            ['tipo' => 'formulario',       'nombre' => 'Formulario',       'descripcion' => 'Captura de datos conectada a tus contactos'],
            ['tipo' => 'botones',          'nombre' => 'Botones',          'descripcion' => 'Uno o varios botones de acción'],
            ['tipo' => 'testimonios',      'nombre' => 'Testimonios',      'descripcion' => 'Lo que dicen tus clientes'],
            ['tipo' => 'faq',              'nombre' => 'Preguntas',        'descripcion' => 'Preguntas frecuentes plegables'],
            ['tipo' => 'precios',          'nombre' => 'Precios',          'descripcion' => 'Paquetes con lo que incluye cada uno'],
            ['tipo' => 'mapa',             'nombre' => 'Mapa',             'descripcion' => 'Tu ubicación'],
            ['tipo' => 'cuenta-regresiva', 'nombre' => 'Cuenta regresiva', 'descripcion' => 'Reloj hasta una fecha límite'],
            ['tipo' => 'logotipos',        'nombre' => 'Logotipos',        'descripcion' => 'Marcas con las que trabajas'],
            ['tipo' => 'separador',        'nombre' => 'Separador',        'descripcion' => 'Espacio o línea entre bloques'],
            ['tipo' => 'pie',              'nombre' => 'Pie',              'descripcion' => 'Datos legales y enlaces'],
        ];
    }

    /** Plantillas del catálogo (RF-050: mínimo 24 al lanzamiento). @return list<array<string,mixed>> */
    public static function plantillas(): array
    {
        $definicion = [
            ['Cita médica',            'salud-y-bienestar',            'citas',         '#0E7C86'],
            ['Consultorio dental',     'salud-y-bienestar',            'citas',         '#0891B2'],
            ['Terapia y bienestar',    'salud-y-bienestar',            'citas',         '#0F766E'],
            ['Restaurante',            'comida-y-bebidas',             'reservas',      '#B4341C'],
            ['Taquiza a domicilio',    'comida-y-bebidas',             'cotizaciones',  '#C2410C'],
            ['Cafetería',              'comida-y-bebidas',             'whatsapp',      '#92400E'],
            ['Salón de belleza',       'belleza-y-cuidado-personal',   'citas',         '#8B2C6F'],
            ['Barbería',               'belleza-y-cuidado-personal',   'citas',         '#7C2D12'],
            ['Servicio a domicilio',   'hogar-y-mantenimiento',        'whatsapp',      '#1B5E9E'],
            ['Plomería de urgencia',   'hogar-y-mantenimiento',        'whatsapp',      '#1D4ED8'],
            ['Constructora',           'construccion-y-remodelacion',  'cotizaciones',  '#78350F'],
            ['Remodelación',           'construccion-y-remodelacion',  'cotizaciones',  '#A16207'],
            ['Taller mecánico',        'automotriz',                   'cotizaciones',  '#2B3A55'],
            ['Tienda local',           'compras-y-tiendas',            'whatsapp',      '#9D174D'],
            ['Despacho profesional',   'servicios-profesionales',      'cotizaciones',  '#14357E'],
            ['Agencia de marketing',   'servicios-profesionales',      'cotizaciones',  '#2F5FD0'],
            ['Seguros y créditos',     'finanzas-creditos-y-seguros',  'cotizaciones',  '#0F766E'],
            ['Escuela y cursos',       'educacion-y-cursos',           'inscripciones', '#7C3AED'],
            ['Gimnasio',               'deportes-y-fitness',           'inscripciones', '#C2410C'],
            ['Veterinaria',            'mascotas',                     'citas',         '#1B7A4B'],
            ['Salón de eventos',       'eventos-y-fiestas',            'cotizaciones',  '#7C6114'],
            ['Hotel y hospedaje',      'turismo-y-hospedaje',          'reservas',      '#0E7490'],
            ['Servicio técnico',       'tecnologia',                   'cotizaciones',  '#2F5FD0'],
            ['Inmobiliaria',           'bienes-raices-e-inmobiliarias','cotizaciones',  '#166534'],
            ['Mudanzas y fletes',      'transporte-y-logistica',       'cotizaciones',  '#B45309'],
            ['Seguridad y cámaras',    'seguridad',                    'cotizaciones',  '#1F2937'],
        ];

        $plantillas = [];
        foreach ($definicion as $i => $d) {
            $plantillas[] = [
                'id'        => sprintf('pla_%02d', $i + 1),
                'nombre'    => $d[0],
                'categoria' => $d[1],
                'objetivo'  => $d[2],
                'color'     => $d[3],
                'bloques'   => 7 + ($i % 4),
                'usos'      => 40 + (($i * 37) % 900),
                'nueva'     => $i >= 22,
            ];
        }
        return $plantillas;
    }

    // === Formularios (land.form, land.submission) ===========================

    /** @return list<array<string,mixed>> */
    public static function formularios(): array
    {
        return [
            ['id' => 'for_01', 'nombre' => 'Solicitar presupuesto', 'landing' => 'Obra nueva y remodelación', 'campos' => 5, 'envios' => 214, 'tasa' => 4.4, 'embudo' => 'Ventas', 'etapa' => 'Nuevo', 'estado' => 'activo'],
            ['id' => 'for_02', 'nombre' => 'Cotizar reparación',    'landing' => 'Reparación de celulares',   'campos' => 4, 'envios' => 641, 'tasa' => 7.0, 'embudo' => 'Ventas', 'etapa' => 'Nuevo', 'estado' => 'activo'],
            ['id' => 'for_03', 'nombre' => 'Apartar fecha',         'landing' => 'Taquizas a domicilio',      'campos' => 4, 'envios' => 96,  'tasa' => 4.5, 'embudo' => 'Ventas', 'etapa' => 'Nuevo', 'estado' => 'activo'],
            ['id' => 'for_04', 'nombre' => 'Consultar disponibilidad','landing' => 'Jardín de bodas',         'campos' => 5, 'envios' => 118, 'tasa' => 3.6, 'embudo' => 'Eventos','etapa' => 'Nuevo', 'estado' => 'activo'],
            ['id' => 'for_05', 'nombre' => 'Comparar seguros',      'landing' => 'Seguro de auto comparado',  'campos' => 4, 'envios' => 132, 'tasa' => 8.4, 'embudo' => 'Ventas', 'etapa' => 'Nuevo', 'estado' => 'activo'],
            ['id' => 'for_06', 'nombre' => 'Examen de ubicación',   'landing' => 'Cursos de inglés',          'campos' => 3, 'envios' => 44,  'tasa' => 6.9, 'embudo' => 'Ventas', 'etapa' => 'Nuevo', 'estado' => 'activo'],
            ['id' => 'for_07', 'nombre' => 'Pedir recolección',     'landing' => 'Lavandería a domicilio',    'campos' => 3, 'envios' => 61,  'tasa' => 7.1, 'embudo' => 'Ventas', 'etapa' => 'Nuevo', 'estado' => 'activo'],
            ['id' => 'for_08', 'nombre' => 'Campaña septiembre',    'landing' => 'Campaña septiembre',        'campos' => 4, 'envios' => 0,   'tasa' => 0.0, 'embudo' => 'Ventas', 'etapa' => 'Nuevo', 'estado' => 'borrador'],
        ];
    }

    /**
     * Envíos recibidos, incluidos los rechazados por antispam: se registran
     * todos para auditoría (RF-078).
     *
     * @return list<array<string,mixed>>
     */
    public static function envios(): array
    {
        $envios = [];
        $contactos = self::contactos();
        $formularios = self::formularios();

        foreach (array_slice($contactos, 0, 18) as $i => $contacto) {
            $spam = $i === 5 || $i === 13;
            $envios[] = [
                'id'          => sprintf('env_%03d', $i + 1),
                'contacto'    => $contacto['nombre_completo'],
                'contacto_id' => $contacto['id'],
                'correo'      => $contacto['correo'],
                'telefono'    => $contacto['telefono_visible'],
                'formulario'  => $formularios[$i % count($formularios)]['nombre'],
                'landing'     => $formularios[$i % count($formularios)]['landing'],
                'campana'     => ['agosto-remodelacion', 'whatsapp-directo', '', 'referidos-verano'][$i % 4],
                'estado'      => $spam ? 'rechazado' : 'aceptado',
                'motivo'      => $spam ? ($i === 5 ? 'Honeypot llenado' : 'Envío en menos de 3 segundos') : null,
                'con_liga'    => $i % 4 === 0,
                'recibido'    => date('c', strtotime('-' . ($i * 5 + 2) . ' hours')),
            ];
        }
        return $envios;
    }

    // === Ligas rastreadas (track.link) ======================================

    /**
     * Ligas generadas. En base solo vive `token_hash` (SHA-256); el texto
     * completo únicamente se muestra al crear y en la exportación (D-06, E-4).
     * `token_pista` son los últimos 4 caracteres, para reconocer la liga.
     *
     * @return list<array<string,mixed>>
     */
    public static function ligas(): array
    {
        $ligas = [];
        foreach (array_slice(self::contactos(), 0, 14) as $i => $contacto) {
            $aperturas = [0, 3, 1, 7, 0, 2, 5, 1, 0, 4, 2, 9, 1, 0][$i];
            $ligas[] = [
                'id'           => sprintf('lig_%03d', $i + 1),
                'contacto'     => $contacto['nombre_completo'],
                'contacto_id'  => $contacto['id'],
                'landing'      => self::landings()[$i % 7]['titulo'],
                'landing_slug' => self::landings()[$i % 7]['slug'],
                'token_pista'  => substr(strtoupper(md5((string) $i)), 0, 4),
                'campana'      => ['agosto-remodelacion', '', 'propuestas-q3', 'referidos-verano'][$i % 4],
                'aperturas'    => $aperturas,
                'primera'      => $aperturas > 0 ? date('c', strtotime('-' . ($i * 6 + 1) . ' hours')) : null,
                'ultima'       => $aperturas > 0 ? date('c', strtotime('-' . ($i * 2 + 1) . ' hours')) : null,
                'tiempo'       => $aperturas > 0 ? 40 + ($i * 37) % 300 : 0,
                'convirtio'    => $aperturas > 2 && $i % 3 === 0,
                'estado'       => $i === 11 ? 'revocada' : ($i === 9 ? 'caducada' : 'activa'),
                'caduca'       => date('Y-m-d', strtotime('+' . (90 - $i * 4) . ' days')),
                'creada'       => date('c', strtotime('-' . ($i * 2 + 1) . ' days')),
            ];
        }
        return $ligas;
    }

    /**
     * Aperturas de una liga. La clasificación de agente es obligatoria: si el
     * previsualizador de WhatsApp contara, el producto mentiría (RF-117, E-5).
     *
     * @return list<array<string,mixed>>
     */
    public static function aperturas(): array
    {
        return [
            ['cuando' => date('c', strtotime('-6 minutes')),  'clasificacion' => 'humano',          'es_bot' => false, 'dispositivo' => 'iPhone 15 · Safari',      'ciudad' => 'Ciudad de México', 'origen' => 'WhatsApp', 'tiempo' => 214, 'scroll' => 90],
            ['cuando' => date('c', strtotime('-3 hours')),    'clasificacion' => 'humano',          'es_bot' => false, 'dispositivo' => 'Windows · Chrome',        'ciudad' => 'Ciudad de México', 'origen' => 'Directo',  'tiempo' => 96,  'scroll' => 75],
            ['cuando' => date('c', strtotime('-1 day')),      'clasificacion' => 'previsualizador', 'es_bot' => true,  'dispositivo' => 'WhatsApp/2.24 (preview)', 'ciudad' => '—',                'origen' => 'WhatsApp', 'tiempo' => 0,   'scroll' => 0],
            ['cuando' => date('c', strtotime('-1 day')),      'clasificacion' => 'humano',          'es_bot' => false, 'dispositivo' => 'Android · Chrome',        'ciudad' => 'Naucalpan',        'origen' => 'WhatsApp', 'tiempo' => 152, 'scroll' => 100],
            ['cuando' => date('c', strtotime('-2 days')),     'clasificacion' => 'rastreador',      'es_bot' => true,  'dispositivo' => 'Googlebot',               'ciudad' => '—',                'origen' => 'Bot',      'tiempo' => 0,   'scroll' => 0],
        ];
    }

    // === Estadísticas (track.*) =============================================

    /** @return array<string,mixed> */
    public static function metricas(): array
    {
        return [
            'visitas'      => ['valor' => 27340, 'cambio' => 12.4],
            'unicos'       => ['valor' => 21086, 'cambio' => 9.8],
            'leads'        => ['valor' => 1466,  'cambio' => 18.2],
            'conversion'   => ['valor' => 5.4,   'cambio' => 0.7],
            'tiempo'       => ['valor' => 142,   'cambio' => -4.1],
            'rebote'       => ['valor' => 38.2,  'cambio' => -2.6],
            'aperturas'    => ['valor' => 318,   'cambio' => 22.5],
            'wa_clicks'    => ['valor' => 894,   'cambio' => 15.1],
        ];
    }

    /** Serie diaria de los últimos 30 días. @return array{fechas:list<string>, visitas:list<int>, leads:list<int>} */
    public static function serieDiaria(): array
    {
        $fechas = [];
        $visitas = [];
        $leads = [];

        for ($i = 29; $i >= 0; $i--) {
            $marca = strtotime("-{$i} days");
            $fechas[] = date('d/m', $marca);

            // Patrón determinista con caída de fin de semana, para que la
            // gráfica se lea como tráfico real y no como ruido.
            $finDeSemana = in_array((int) date('N', $marca), [6, 7], true);
            $base = 720 + (int) (220 * sin($i / 3.4)) + (($i * 53) % 180);
            $v = (int) ($finDeSemana ? $base * 0.62 : $base);
            $visitas[] = $v;
            $leads[] = (int) round($v * (0.038 + (($i % 7) * 0.004)));
        }

        return ['fechas' => $fechas, 'visitas' => $visitas, 'leads' => $leads];
    }

    /** @return list<array{nombre:string, valor:int, porcentaje:float}> */
    public static function origenes(): array
    {
        return [
            ['nombre' => 'Búsqueda orgánica', 'valor' => 11420, 'porcentaje' => 41.8],
            ['nombre' => 'WhatsApp',          'valor' => 6890,  'porcentaje' => 25.2],
            ['nombre' => 'Directo',           'valor' => 4210,  'porcentaje' => 15.4],
            ['nombre' => 'Portal ASX',        'valor' => 2740,  'porcentaje' => 10.0],
            ['nombre' => 'Facebook',          'valor' => 1420,  'porcentaje' => 5.2],
            ['nombre' => 'Otros',             'valor' => 660,   'porcentaje' => 2.4],
        ];
    }

    /** @return list<array{nombre:string, valor:int, porcentaje:float}> */
    public static function dispositivos(): array
    {
        return [
            ['nombre' => 'Móvil',      'valor' => 20780, 'porcentaje' => 76.0],
            ['nombre' => 'Escritorio', 'valor' => 5194,  'porcentaje' => 19.0],
            ['nombre' => 'Tableta',    'valor' => 1366,  'porcentaje' => 5.0],
        ];
    }

    /** @return list<array{nombre:string, valor:int}> */
    public static function ciudadesVisitantes(): array
    {
        return [
            ['nombre' => 'Ciudad de México', 'valor' => 7420],
            ['nombre' => 'Guadalajara',      'valor' => 3810],
            ['nombre' => 'Monterrey',        'valor' => 3240],
            ['nombre' => 'Querétaro',        'valor' => 2180],
            ['nombre' => 'Mérida',           'valor' => 1960],
            ['nombre' => 'Puebla',           'valor' => 1640],
            ['nombre' => 'Cancún',           'valor' => 1290],
            ['nombre' => 'Tijuana',          'valor' => 1120],
        ];
    }

    /**
     * Zonas del mapa de clics. Las coordenadas son relativas al elemento y van
     * atadas a versión + selector + viewport para no mezclar diseños (RF-135).
     *
     * @return list<array<string,mixed>>
     */
    public static function zonasCalor(): array
    {
        return [
            ['bloque' => 'Portada',     'elemento' => 'Botón «Pedir presupuesto»', 'clics' => 1284, 'porcentaje' => 34.2, 'x' => 50, 'y' => 78,  'alto' => 12],
            ['bloque' => 'Portada',     'elemento' => 'Botón «Ver trabajos»',      'clics' => 412,  'porcentaje' => 11.0, 'x' => 50, 'y' => 78,  'alto' => 12],
            ['bloque' => 'Precios',     'elemento' => 'Paquete intermedio',        'clics' => 738,  'porcentaje' => 19.7, 'x' => 50, 'y' => 45,  'alto' => 22],
            ['bloque' => 'Galería',     'elemento' => 'Imagen 3',                  'clics' => 296,  'porcentaje' => 7.9,  'x' => 72, 'y' => 30,  'alto' => 18],
            ['bloque' => 'Preguntas',   'elemento' => '«¿Cuánto tarda la obra?»',  'clics' => 254,  'porcentaje' => 6.8,  'x' => 30, 'y' => 22,  'alto' => 10],
            ['bloque' => 'Formulario',  'elemento' => 'Botón de envío',            'clics' => 214,  'porcentaje' => 5.7,  'x' => 50, 'y' => 88,  'alto' => 10],
            ['bloque' => 'Encabezado',  'elemento' => 'Botón WhatsApp',            'clics' => 189,  'porcentaje' => 5.0,  'x' => 86, 'y' => 50,  'alto' => 8],
            ['bloque' => 'Testimonios', 'elemento' => 'Tarjeta 1',                 'clics' => 96,   'porcentaje' => 2.6,  'x' => 22, 'y' => 40,  'alto' => 16],
        ];
    }

    /** @return list<array{umbral:int, porcentaje:float, nota:string}> */
    public static function scrollPorUmbral(): array
    {
        return [
            ['umbral' => 25,  'porcentaje' => 92.4, 'nota' => ''],
            ['umbral' => 50,  'porcentaje' => 71.8, 'nota' => 'Pliegue promedio en móvil'],
            ['umbral' => 75,  'porcentaje' => 48.2, 'nota' => 'Aquí empieza el bloque de precios'],
            ['umbral' => 90,  'porcentaje' => 31.6, 'nota' => 'Línea del formulario'],
            ['umbral' => 100, 'porcentaje' => 22.1, 'nota' => ''],
        ];
    }

    /**
     * Atención de formularios (F2). Se mide QUE el usuario interactuó y en qué
     * orden, nunca QUÉ escribió (RF-139, RF-141).
     *
     * @return list<array<string,mixed>>
     */
    public static function atencionCampos(): array
    {
        return [
            ['campo' => 'Nombre',            'orden' => 1, 'inicio' => 100.0, 'completado' => 96.4, 'tiempo' => 6,  'abandono' => 3.6],
            ['campo' => 'WhatsApp',          'orden' => 2, 'inicio' => 96.4,  'completado' => 88.1, 'tiempo' => 11, 'abandono' => 8.3],
            ['campo' => 'Correo',            'orden' => 3, 'inicio' => 88.1,  'completado' => 74.9, 'tiempo' => 14, 'abandono' => 13.2],
            ['campo' => 'Tipo de proyecto',  'orden' => 4, 'inicio' => 74.9,  'completado' => 68.3, 'tiempo' => 8,  'abandono' => 6.6],
            ['campo' => 'Presupuesto',       'orden' => 5, 'inicio' => 68.3,  'completado' => 41.2, 'tiempo' => 27, 'abandono' => 27.1],
            ['campo' => 'Cuéntanos',         'orden' => 6, 'inicio' => 41.2,  'completado' => 38.7, 'tiempo' => 22, 'abandono' => 2.5],
        ];
    }

    // === Inteligencia artificial (ai.job) ===================================

    /** @return list<array<string,mixed>> */
    public static function trabajosIa(): array
    {
        return [
            ['id' => 'ia_01', 'tarea' => 'Generación de página completa', 'creditos' => 5, 'tokens' => 8420, 'costo' => 1.84, 'estado' => 'ok',       'usuario' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-2 hours')),  'detalle' => 'Constructora · obra nueva · Querétaro'],
            ['id' => 'ia_02', 'tarea' => 'Reescritura de bloque',         'creditos' => 1, 'tokens' => 640,  'costo' => 0.12, 'estado' => 'ok',       'usuario' => 'Diego Fuentes',   'cuando' => date('c', strtotime('-3 hours')),  'detalle' => 'Intención: más directo'],
            ['id' => 'ia_03', 'tarea' => 'Metadatos para buscadores',     'creditos' => 1, 'tokens' => 380,  'costo' => 0.08, 'estado' => 'ok',       'usuario' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-5 hours')),  'detalle' => 'Título, descripción y datos estructurados'],
            ['id' => 'ia_04', 'tarea' => 'Mapeo de columnas al importar', 'creditos' => 1, 'tokens' => 1120, 'costo' => 0.14, 'estado' => 'ok',       'usuario' => 'Mónica Estrada',  'cuando' => date('c', strtotime('-1 day')),    'detalle' => '512 filas · 9 columnas reconocidas'],
            ['id' => 'ia_05', 'tarea' => 'Análisis semanal de métricas',  'creditos' => 2, 'tokens' => 3200, 'costo' => 0.62, 'estado' => 'ok',       'usuario' => 'Sistema',         'cuando' => date('c', strtotime('-2 days')),   'detalle' => '7 páginas analizadas'],
            ['id' => 'ia_06', 'tarea' => 'Generación de página completa', 'creditos' => 0, 'tokens' => 0,    'costo' => 0.00, 'estado' => 'degradado','usuario' => 'Diego Fuentes',   'cuando' => date('c', strtotime('-2 days')),   'detalle' => 'Proveedor no disponible · plantilla creada con textos de ejemplo, sin cobrar crédito'],
            ['id' => 'ia_07', 'tarea' => 'Reescritura de bloque',         'creditos' => 0, 'tokens' => 0,    'costo' => 0.00, 'estado' => 'cache',    'usuario' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-3 days')),   'detalle' => 'Misma entrada en el periodo: no se cobró de nuevo'],
            ['id' => 'ia_08', 'tarea' => 'Borrador de respuesta al lead', 'creditos' => 1, 'tokens' => 520,  'costo' => 0.09, 'estado' => 'ok',       'usuario' => 'Mónica Estrada',  'cuando' => date('c', strtotime('-3 days')),   'detalle' => 'Para WhatsApp · Luis Hernández'],
            ['id' => 'ia_09', 'tarea' => 'Lectura de mapa de calor',      'creditos' => 2, 'tokens' => 2840, 'costo' => 0.55, 'estado' => 'ok',       'usuario' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-4 days')),   'detalle' => '3 hallazgos accionables'],
            ['id' => 'ia_10', 'tarea' => 'Generación de página completa', 'creditos' => 5, 'tokens' => 9100, 'costo' => 1.92, 'estado' => 'ok',       'usuario' => 'Diego Fuentes',   'cuando' => date('c', strtotime('-5 days')),   'detalle' => 'Seguros · comparativo · Hermosillo'],
        ];
    }

    // === Equipo y bitácora (core.membership, core.audit_log) ================

    /** @return list<array<string,mixed>> */
    public static function equipo(): array
    {
        return [
            ['id' => 'usr_01', 'nombre' => 'Karla Domínguez', 'correo' => 'karla@agenciaenfoque.mx',  'rol' => 'Propietario',   'estado' => 'activo',    'mfa' => true,  'ultima' => date('c', strtotime('-5 minutes'))],
            ['id' => 'usr_02', 'nombre' => 'Mónica Estrada',  'correo' => 'monica@agenciaenfoque.mx', 'rol' => 'Comercial',     'estado' => 'activo',    'mfa' => false, 'ultima' => date('c', strtotime('-2 hours'))],
            ['id' => 'usr_03', 'nombre' => 'Diego Fuentes',   'correo' => 'diego@agenciaenfoque.mx',  'rol' => 'Editor',        'estado' => 'activo',    'mfa' => true,  'ultima' => date('c', strtotime('-1 day'))],
            ['id' => 'usr_04', 'nombre' => 'Paola Rincón',    'correo' => 'paola@agenciaenfoque.mx',  'rol' => 'Administrador', 'estado' => 'activo',    'mfa' => false, 'ultima' => date('c', strtotime('-4 hours'))],
            ['id' => 'usr_05', 'nombre' => 'Tomás Ledesma',   'correo' => 'tomas@agenciaenfoque.mx',  'rol' => 'Solo lectura',  'estado' => 'activo',    'mfa' => false, 'ultima' => date('c', strtotime('-9 days'))],
            ['id' => 'usr_06', 'nombre' => 'Beatriz Salas',   'correo' => 'bea@agenciaenfoque.mx',    'rol' => 'Comercial',     'estado' => 'invitado',  'mfa' => false, 'ultima' => null],
        ];
    }

    /** Bitácora append-only con actor real separado del efectivo (E-8). @return list<array<string,mixed>> */
    public static function bitacora(): array
    {
        return [
            ['cuando' => date('c', strtotime('-12 minutes')), 'usuario' => 'Karla Domínguez', 'actor_real' => null,             'accion' => 'landing.publicar',   'objeto' => 'Obra nueva y remodelación', 'ip' => '187.190.xxx.xxx', 'detalle' => 'Versión 7 activa'],
            ['cuando' => date('c', strtotime('-2 hours')),    'usuario' => 'Mónica Estrada',  'actor_real' => null,             'accion' => 'tarjeta.mover',      'objeto' => 'Constructora Eje',          'ip' => '201.141.xxx.xxx', 'detalle' => 'Interesado → Propuesta'],
            ['cuando' => date('c', strtotime('-3 hours')),    'usuario' => 'Diego Fuentes',   'actor_real' => null,             'accion' => 'liga.generar',       'objeto' => 'Lote de 48 ligas',          'ip' => '189.203.xxx.xxx', 'detalle' => 'Lista «Prospectos agosto»'],
            ['cuando' => date('c', strtotime('-6 hours')),    'usuario' => 'Karla Domínguez', 'actor_real' => 'Soporte ASX',    'accion' => 'estadisticas.ver',   'objeto' => 'Panel de la organización',  'ip' => '104.28.xxx.xxx',  'detalle' => 'Suplantación autorizada · motivo: ticket #4821'],
            ['cuando' => date('c', strtotime('-1 day')),      'usuario' => 'Paola Rincón',    'actor_real' => null,             'accion' => 'contacto.exportar',  'objeto' => '412 contactos',             'ip' => '187.190.xxx.xxx', 'detalle' => 'Vista filtrada: Interesados'],
            ['cuando' => date('c', strtotime('-1 day')),      'usuario' => 'Karla Domínguez', 'actor_real' => null,             'accion' => 'usuario.invitar',    'objeto' => 'bea@agenciaenfoque.mx',     'ip' => '187.190.xxx.xxx', 'detalle' => 'Rol: Comercial · caduca en 7 días'],
            ['cuando' => date('c', strtotime('-2 days')),     'usuario' => 'Diego Fuentes',   'actor_real' => null,             'accion' => 'landing.despublicar','objeto' => 'Promoción de verano',       'ip' => '189.203.xxx.xxx', 'detalle' => 'Campaña terminada'],
            ['cuando' => date('c', strtotime('-2 days')),     'usuario' => 'Agente MCP',      'actor_real' => 'Karla Domínguez','accion' => 'contacto.crear',     'objeto' => 'Rebeca Pineda Cortés',      'ip' => '—',               'detalle' => 'actor=agente · llave mcp_k3f…9a2'],
            ['cuando' => date('c', strtotime('-3 days')),     'usuario' => 'Karla Domínguez', 'actor_real' => null,             'accion' => 'plan.cambiar',       'objeto' => 'Crece → Agencia',           'ip' => '187.190.xxx.xxx', 'detalle' => 'Ciclo mensual'],
            ['cuando' => date('c', strtotime('-4 days')),     'usuario' => 'Mónica Estrada',  'actor_real' => null,             'accion' => 'contacto.borrar',    'objeto' => 'Contacto duplicado',        'ip' => '201.141.xxx.xxx', 'detalle' => 'Borrado lógico · restaurable 30 días'],
        ];
    }

    // === Panel de administración ASX (M12) ==================================

    /** @return list<array<string,mixed>> */
    public static function colaModeracion(): array
    {
        return [
            ['id' => 'mod_01', 'landing' => 'Mudanzas foráneas',        'org' => 'Mudanzas del Norte',   'plan' => 'Emprende', 'primera' => true,  'enviada' => date('c', strtotime('-8 hours')),  'sla' => 16, 'slug' => 'mudanzas-del-norte-foraneas'],
            ['id' => 'mod_02', 'landing' => 'Créditos sin buró',        'org' => 'Financiera Del Valle', 'plan' => 'Gratis',   'primera' => true,  'enviada' => date('c', strtotime('-14 hours')), 'sla' => 10, 'slug' => 'creditos-sin-buro'],
            ['id' => 'mod_03', 'landing' => 'Tratamiento capilar',      'org' => 'Estética Luna',        'plan' => 'Crece',    'primera' => false, 'enviada' => date('c', strtotime('-22 hours')), 'sla' => 2,  'slug' => 'estetica-luna-capilar'],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function orgsAdmin(): array
    {
        return [
            ['id' => 'org_01', 'nombre' => 'Agencia Enfoque',        'plan' => 'Agencia',  'landings' => 12, 'contactos' => 4218, 'leads30' => 386, 'creditos' => 612, 'mrr' => 1599.00, 'estado' => 'activa',    'ultima' => date('c', strtotime('-5 minutes')), 'origen' => 'referido'],
            ['id' => 'org_02', 'nombre' => 'Clínica Dental Sonrisa', 'plan' => 'Crece',    'landings' => 3,  'contactos' => 1842, 'leads30' => 214, 'creditos' => 288, 'mrr' => 799.00,  'estado' => 'activa',    'ultima' => date('c', strtotime('-1 hour')),   'origen' => 'portal'],
            ['id' => 'org_03', 'nombre' => 'Taquería El Fogón',      'plan' => 'Emprende', 'landings' => 2,  'contactos' => 613,  'leads30' => 96,  'creditos' => 84,  'mrr' => 349.00,  'estado' => 'activa',    'ultima' => date('c', strtotime('-3 hours')),  'origen' => 'sello'],
            ['id' => 'org_04', 'nombre' => 'Hotel Brisa',            'plan' => 'Crece',    'landings' => 4,  'contactos' => 2905, 'leads30' => 318, 'creditos' => 402, 'mrr' => 799.00,  'estado' => 'activa',    'ultima' => date('c', strtotime('-40 minutes')),'origen' => 'directo'],
            ['id' => 'org_05', 'nombre' => 'Inmobiliaria Raíz',      'plan' => 'Agencia',  'landings' => 5,  'contactos' => 1170, 'leads30' => 142, 'creditos' => 356, 'mrr' => 1599.00, 'estado' => 'activa',    'ultima' => date('c', strtotime('-6 hours')),  'origen' => 'pauta'],
            ['id' => 'org_06', 'nombre' => 'Lavandería Burbuja',     'plan' => 'Gratis',   'landings' => 1,  'contactos' => 118,  'leads30' => 61,  'creditos' => 18,  'mrr' => 0.00,    'estado' => 'activa',    'ultima' => date('c', strtotime('-1 day')),    'origen' => 'sello'],
            ['id' => 'org_07', 'nombre' => 'Financiera Del Valle',   'plan' => 'Gratis',   'landings' => 1,  'contactos' => 34,   'leads30' => 12,  'creditos' => 22,  'mrr' => 0.00,    'estado' => 'revision',  'ultima' => date('c', strtotime('-14 hours')), 'origen' => 'directo'],
            ['id' => 'org_08', 'nombre' => 'Promotora Rápida',       'plan' => 'Gratis',   'landings' => 1,  'contactos' => 9,    'leads30' => 0,   'creditos' => 25,  'mrr' => 0.00,    'estado' => 'suspendida','ultima' => date('c', strtotime('-31 days')),  'origen' => 'directo'],
        ];
    }

    /** @return array<string,mixed> */
    public static function metricasPlataforma(): array
    {
        return [
            'orgs_activas'   => ['valor' => 118,     'cambio' => 14.6],
            'landings'       => ['valor' => 342,     'cambio' => 11.2],
            'leads_mes'      => ['valor' => 18420,   'cambio' => 21.8],
            'visitas_portal' => ['valor' => 284600,  'cambio' => 18.4],
            'costo_ia'       => ['valor' => 3218.40, 'cambio' => 8.1],
            'mrr'            => ['valor' => 64850.00,'cambio' => 16.9],
            'churn'          => ['valor' => 3.2,     'cambio' => -0.6],
            'gratis_a_pago'  => ['valor' => 8.7,     'cambio' => 1.1],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function saludIndexacion(): array
    {
        return [
            ['grupo' => 'Portada y estáticas', 'enviadas' => 8,   'indexadas' => 8,   'error' => 0,  'excluidas' => 0],
            ['grupo' => 'Categorías',          'enviadas' => 22,  'indexadas' => 21,  'error' => 0,  'excluidas' => 1],
            ['grupo' => 'Categoría + ciudad',  'enviadas' => 186, 'indexadas' => 164, 'error' => 2,  'excluidas' => 20],
            ['grupo' => 'Perfiles de negocio', 'enviadas' => 118, 'indexadas' => 104, 'error' => 1,  'excluidas' => 13],
            ['grupo' => 'Páginas publicadas',  'enviadas' => 342, 'indexadas' => 301, 'error' => 4,  'excluidas' => 37],
        ];
    }

    // === Catálogos compartidos con el portal ================================

    /** @return list<array{slug:string, nombre:string, icono:string, negocios:int, activa:bool}> */
    public static function categorias(): array
    {
        $definicion = [
            ['comida-y-bebidas', 'Comida y Bebidas', 34], ['salud-y-bienestar', 'Salud y Bienestar', 41],
            ['belleza-y-cuidado-personal', 'Belleza y Cuidado Personal', 28], ['hogar-y-mantenimiento', 'Hogar y Mantenimiento', 22],
            ['construccion-y-remodelacion', 'Construcción y Remodelación', 19], ['automotriz', 'Automotriz', 17],
            ['compras-y-tiendas', 'Compras y Tiendas', 24], ['servicios-profesionales', 'Servicios Profesionales', 31],
            ['finanzas-creditos-y-seguros', 'Finanzas, Créditos y Seguros', 12], ['educacion-y-cursos', 'Educación y Cursos', 16],
            ['deportes-y-fitness', 'Deportes y Fitness', 14], ['mascotas', 'Mascotas', 15],
            ['eventos-y-fiestas', 'Eventos y Fiestas', 23], ['entretenimiento-y-vida-nocturna', 'Entretenimiento y Vida Nocturna', 9],
            ['turismo-y-hospedaje', 'Turismo y Hospedaje', 18], ['tecnologia', 'Tecnología', 21],
            ['transporte-y-logistica', 'Transporte y Logística', 11], ['bienes-raices-e-inmobiliarias', 'Bienes Raíces e Inmobiliarias', 20],
            ['proveedores-e-industria', 'Proveedores e Industria', 13], ['seguridad', 'Seguridad', 8],
            ['servicios-personales', 'Servicios Personales', 10], ['otros-servicios', 'Otros Servicios', 6],
        ];

        $categorias = [];
        foreach ($definicion as $d) {
            $categorias[] = ['slug' => $d[0], 'nombre' => $d[1], 'icono' => $d[0], 'negocios' => $d[2], 'activa' => true];
        }
        return $categorias;
    }

    /** @return list<array{slug:string, nombre:string, estado:string, negocios:int}> */
    public static function ciudades(): array
    {
        return [
            ['slug' => 'ciudad-de-mexico-ciudad-de-mexico', 'nombre' => 'Ciudad de México', 'estado' => 'Ciudad de México', 'negocios' => 42],
            ['slug' => 'guadalajara-jalisco',               'nombre' => 'Guadalajara',      'estado' => 'Jalisco',          'negocios' => 26],
            ['slug' => 'monterrey-nuevo-leon',              'nombre' => 'Monterrey',        'estado' => 'Nuevo León',       'negocios' => 24],
            ['slug' => 'queretaro-queretaro',               'nombre' => 'Querétaro',        'estado' => 'Querétaro',        'negocios' => 18],
            ['slug' => 'merida-yucatan',                    'nombre' => 'Mérida',           'estado' => 'Yucatán',          'negocios' => 16],
            ['slug' => 'puebla-puebla',                     'nombre' => 'Puebla',           'estado' => 'Puebla',           'negocios' => 14],
            ['slug' => 'cancun-quintana-roo',               'nombre' => 'Cancún',           'estado' => 'Quintana Roo',     'negocios' => 12],
            ['slug' => 'tijuana-baja-california',           'nombre' => 'Tijuana',          'estado' => 'Baja California',  'negocios' => 11],
            ['slug' => 'leon-guanajuato',                   'nombre' => 'León',             'estado' => 'Guanajuato',       'negocios' => 10],
            ['slug' => 'saltillo-coahuila',                 'nombre' => 'Saltillo',         'estado' => 'Coahuila',         'negocios' => 8],
        ];
    }

    /** Slugs reservados del portal (12.3). @return list<string> */
    public static function slugsReservados(): array
    {
        return ['admin', 'api', 'app', 'assets', 'b', 'blog', 'buscar', 'c', 'categoria', 'categorias', 'ciudad', 'ciudades', 'contacto', 'core', 'cuenta', 'crear', 'docs', 'empresa', 'empresas', 'img', 'index', 'landing', 'legal', 'login', 'negocio', 'negocios', 'nosotros', 'precios', 'privacidad', 'robots', 'scripts', 'sitemap', 'soporte', 'terminos', 'favicon', 'manifest'];
    }

    // === Tutoriales y checklist (M11) =======================================

    /** Checklist de arranque de 5 pasos (RF-211). @return list<array<string,mixed>> */
    public static function checklist(): array
    {
        return [
            ['titulo' => 'Completa los datos de tu empresa', 'descripcion' => 'Nombre, logo, WhatsApp y colores. Se capturan una vez y aparecen en todo.', 'ruta' => '/empresa',            'hecho' => true],
            ['titulo' => 'Crea tu primera página',           'descripcion' => 'Elige plantilla o deja que la IA la arme completa desde tu giro.',          'ruta' => '/landings/crear',     'hecho' => true],
            ['titulo' => 'Conecta tu formulario',            'descripcion' => 'Que cada envío cree el contacto y abra una tarjeta en tu embudo.',          'ruta' => '/formularios',        'hecho' => true],
            ['titulo' => 'Registra tu primer contacto',      'descripcion' => 'A mano o importando tu lista desde Excel.',                                 'ruta' => '/contactos/importar', 'hecho' => true],
            ['titulo' => 'Genera tu primera liga rastreada', 'descripcion' => 'Manda una propuesta y entérate en el momento en que la abren.',             'ruta' => '/ligas/nueva',        'hecho' => false],
        ];
    }

    /** Videos de tutorial, uno por pantalla principal (RF-212). @return list<array<string,mixed>> */
    public static function tutoriales(): array
    {
        return [
            ['modulo' => 'Inicio',        'titulo' => 'Tu primer día en ASX',                'duracion' => 52, 'completado' => true,  'pasos' => 4],
            ['modulo' => 'Mi empresa',    'titulo' => 'La ficha que alimenta todo',          'duracion' => 48, 'completado' => true,  'pasos' => 3],
            ['modulo' => 'Páginas',       'titulo' => 'De la plantilla a publicado',         'duracion' => 58, 'completado' => true,  'pasos' => 4],
            ['modulo' => 'Páginas',       'titulo' => 'Crear tu página con IA',              'duracion' => 44, 'completado' => true,  'pasos' => 3],
            ['modulo' => 'Páginas',       'titulo' => 'Mover, duplicar y ocultar bloques',   'duracion' => 39, 'completado' => false, 'pasos' => 4],
            ['modulo' => 'Páginas',       'titulo' => 'Qué revisar antes de publicar',       'duracion' => 51, 'completado' => false, 'pasos' => 3],
            ['modulo' => 'Formularios',   'titulo' => 'Conectar un formulario a tu embudo',  'duracion' => 46, 'completado' => true,  'pasos' => 3],
            ['modulo' => 'Formularios',   'titulo' => 'Avisos cuando llega un lead',         'duracion' => 33, 'completado' => false, 'pasos' => 2],
            ['modulo' => 'Contactos',     'titulo' => 'Importar tu lista desde Excel',       'duracion' => 55, 'completado' => true,  'pasos' => 4],
            ['modulo' => 'Contactos',     'titulo' => 'Fusionar duplicados sin perder nada', 'duracion' => 42, 'completado' => false, 'pasos' => 3],
            ['modulo' => 'Contactos',     'titulo' => 'Leer la línea de tiempo',             'duracion' => 37, 'completado' => false, 'pasos' => 3],
            ['modulo' => 'Embudo',        'titulo' => 'Mover tarjetas y cerrar ventas',      'duracion' => 49, 'completado' => true,  'pasos' => 4],
            ['modulo' => 'Embudo',        'titulo' => 'Reglas que mueven solas',             'duracion' => 53, 'completado' => false, 'pasos' => 4],
            ['modulo' => 'Ligas',         'titulo' => 'Tu primera liga rastreada',           'duracion' => 41, 'completado' => false, 'pasos' => 3],
            ['modulo' => 'Ligas',         'titulo' => 'Generar ligas por lote',              'duracion' => 36, 'completado' => false, 'pasos' => 3],
            ['modulo' => 'Estadísticas',  'titulo' => 'Leer tu panel sin ser analista',      'duracion' => 57, 'completado' => false, 'pasos' => 4],
            ['modulo' => 'Estadísticas',  'titulo' => 'Qué te dice un mapa de calor',        'duracion' => 59, 'completado' => false, 'pasos' => 4],
            ['modulo' => 'Plan',          'titulo' => 'Límites, créditos y facturación',     'duracion' => 44, 'completado' => false, 'pasos' => 3],
        ];
    }

    /** Avisos en tiempo real que aparecen en la campana (RF-116, D-22). @return list<array<string,mixed>> */
    public static function avisos(): array
    {
        return [
            ['tipo' => 'apertura',   'titulo' => 'Luis Hernández abrió tu propuesta', 'detalle' => 'Hace 6 minutos · 3.ª vez · Ciudad de México', 'ruta' => '/contactos/ficha?id=con_001', 'cuando' => date('c', strtotime('-6 minutes')),  'leido' => false],
            ['tipo' => 'lead',       'titulo' => 'Nuevo lead en «Reparación de celulares»', 'detalle' => 'Héctor Zamora · WhatsApp +52 55 5128 0019', 'ruta' => '/formularios/envios', 'cuando' => date('c', strtotime('-42 minutes')), 'leido' => false],
            ['tipo' => 'moderacion', 'titulo' => 'Tu página fue aprobada',            'detalle' => '«Lavandería a domicilio» ya es visible para buscadores', 'ruta' => '/landings',         'cuando' => date('c', strtotime('-5 hours')),    'leido' => true],
            ['tipo' => 'limite',     'titulo' => 'Vas en el 82% de tus créditos de IA','detalle' => '612 de 750 este mes · se reinician el 14 de septiembre', 'ruta' => '/ia',              'cuando' => date('c', strtotime('-1 day')),      'leido' => true],
            ['tipo' => 'tarea',      'titulo' => 'Tarea vencida',                     'detalle' => 'Llamar a Fernando Ríos · vencía ayer',                  'ruta' => '/tareas',           'cuando' => date('c', strtotime('-1 day')),      'leido' => true],
        ];
    }
}
