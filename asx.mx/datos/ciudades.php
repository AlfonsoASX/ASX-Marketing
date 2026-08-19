<?php
/**
 * Catálogo de ciudades del portal (RF-164).
 *
 * El slug es SIEMPRE `{ciudad}-{estado-completo}`, incluso cuando ambos
 * coinciden (`aguascalientes-aguascalientes`). En producción esta tabla tiene
 * las 2,478 ciudades del catálogo normalizado con índice único; aquí vive una
 * muestra representativa para las interfaces.
 */

declare(strict_types=1);

$ciudades = [
    // estado                    ciudades
    'Aguascalientes'          => ['Aguascalientes', 'Jesús María'],
    'Baja California'         => ['Tijuana', 'Mexicali', 'Ensenada', 'Rosarito'],
    'Baja California Sur'     => ['La Paz', 'Los Cabos'],
    'Campeche'                => ['Campeche', 'Ciudad del Carmen'],
    'Chiapas'                 => ['Tuxtla Gutiérrez', 'San Cristóbal de las Casas', 'Tapachula'],
    'Chihuahua'               => ['Chihuahua', 'Ciudad Juárez', 'Delicias'],
    'Ciudad de México'        => ['Ciudad de México'],
    'Coahuila'                => ['Saltillo', 'Torreón', 'Monclova', 'Piedras Negras'],
    'Colima'                  => ['Colima', 'Manzanillo'],
    'Durango'                 => ['Durango', 'Gómez Palacio'],
    'Estado de México'        => ['Toluca', 'Naucalpan', 'Ecatepec', 'Metepec', 'Tlalnepantla'],
    'Guanajuato'              => ['León', 'Guanajuato', 'Irapuato', 'Celaya', 'San Miguel de Allende'],
    'Guerrero'                => ['Acapulco', 'Chilpancingo', 'Zihuatanejo'],
    'Hidalgo'                 => ['Pachuca', 'Tulancingo'],
    'Jalisco'                 => ['Guadalajara', 'Zapopan', 'Tlaquepaque', 'Puerto Vallarta', 'Tonalá'],
    'Michoacán'               => ['Morelia', 'Uruapan', 'Zamora'],
    'Morelos'                 => ['Cuernavaca', 'Cuautla'],
    'Nayarit'                 => ['Tepic', 'Bahía de Banderas'],
    'Nuevo León'              => ['Monterrey', 'San Pedro Garza García', 'Guadalupe', 'Apodaca', 'San Nicolás de los Garza'],
    'Oaxaca'                  => ['Oaxaca', 'Salina Cruz', 'Huatulco'],
    'Puebla'                  => ['Puebla', 'Tehuacán', 'Cholula'],
    'Querétaro'               => ['Querétaro', 'San Juan del Río', 'El Marqués'],
    'Quintana Roo'            => ['Cancún', 'Playa del Carmen', 'Chetumal', 'Tulum'],
    'San Luis Potosí'         => ['San Luis Potosí', 'Ciudad Valles'],
    'Sinaloa'                 => ['Culiacán', 'Mazatlán', 'Los Mochis'],
    'Sonora'                  => ['Hermosillo', 'Ciudad Obregón', 'Nogales'],
    'Tabasco'                 => ['Villahermosa'],
    'Tamaulipas'              => ['Reynosa', 'Tampico', 'Ciudad Victoria', 'Matamoros'],
    'Tlaxcala'                => ['Tlaxcala', 'Apizaco'],
    'Veracruz'                => ['Veracruz', 'Xalapa', 'Coatzacoalcos', 'Córdoba'],
    'Yucatán'                 => ['Mérida', 'Valladolid', 'Progreso'],
    'Zacatecas'               => ['Zacatecas', 'Fresnillo'],
];

/** Transliteración al slug canónico: mérida → merida (RF-163). */
$aSlug = static function (string $texto): string {
    $texto = strtr($texto, [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n',
    ]);
    $texto = mb_strtolower($texto, 'UTF-8');
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto) ?? '';
    return trim($texto, '-');
};

$catalogo = [];
foreach ($ciudades as $estado => $lista) {
    foreach ($lista as $ciudad) {
        $slugEstado = $aSlug($estado);
        $slugCiudad = $aSlug($ciudad);
        $catalogo[] = [
            'slug'         => $slugCiudad . '-' . $slugEstado,
            'nombre'       => $ciudad,
            'estado'       => $estado,
            'slug_estado'  => $slugEstado,
            'etiqueta'     => $ciudad . ', ' . $estado,
        ];
    }
}

usort($catalogo, static fn(array $a, array $b): int => strcmp($a['etiqueta'], $b['etiqueta']));

return $catalogo;
