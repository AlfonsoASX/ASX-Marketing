<?php
/**
 * Propiedades del contacto: catálogo tipado, no JSON ilimitado (14.3).
 *
 * Las de sistema no se pueden borrar; las propias las define la organización
 * con un tipo que se valida en servidor (RF-021, RF-022).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$sistema = [
    ['nombre' => 'Nombre',                'tipo' => 'Texto',             'uso' => '4,218'],
    ['nombre' => 'Apellidos',             'tipo' => 'Texto',             'uso' => '4,102'],
    ['nombre' => 'Correo',                'tipo' => 'Correo',            'uso' => '3,884'],
    ['nombre' => 'Teléfono',              'tipo' => 'Teléfono (E.164)',  'uso' => '4,190'],
    ['nombre' => 'WhatsApp',              'tipo' => 'Teléfono (E.164)',  'uso' => '4,190'],
    ['nombre' => 'Empresa',               'tipo' => 'Texto',             'uso' => '3,412'],
    ['nombre' => 'Puesto',                'tipo' => 'Texto',             'uso' => '2,908'],
    ['nombre' => 'Ciudad',                'tipo' => 'Texto',             'uso' => '3,996'],
    ['nombre' => 'Origen',                'tipo' => 'Selección',         'uso' => '4,218'],
    ['nombre' => 'Etapa del ciclo',       'tipo' => 'Selección',         'uso' => '4,218'],
    ['nombre' => 'Responsable',           'tipo' => 'Usuario',           'uso' => '4,218'],
    ['nombre' => 'Puntaje',               'tipo' => 'Número (calculado)','uso' => '4,218'],
    ['nombre' => 'Consentimiento',        'tipo' => 'Evento',            'uso' => '4,154'],
    ['nombre' => 'Última actividad',      'tipo' => 'Fecha (calculado)', 'uso' => '4,218'],
];

$propias = [
    ['nombre' => 'Presupuesto aproximado',  'tipo' => 'Moneda',    'uso' => '1,842', 'obligatorio' => false],
    ['nombre' => 'Tipo de proyecto',        'tipo' => 'Selección', 'uso' => '1,610', 'obligatorio' => false],
    ['nombre' => 'Fecha estimada de inicio','tipo' => 'Fecha',     'uso' => '1,204', 'obligatorio' => false],
    ['nombre' => 'Cómo nos conoció',        'tipo' => 'Texto',     'uso' => '2,318', 'obligatorio' => false],
    ['nombre' => 'Metros cuadrados',        'tipo' => 'Número',    'uso' => '842',   'obligatorio' => false],
    ['nombre' => 'Requiere financiamiento', 'tipo' => 'Sí / No',   'uso' => '1,096', 'obligatorio' => false],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Propiedades del contacto',
    'apoyo'        => 'Los campos que guardas de cada persona. Las de sistema vienen incluidas; las tuyas las defines según lo que tu negocio necesita saber.',
    'miga'         => [['texto' => 'Contactos', 'ruta' => '/contactos'], ['texto' => 'Propiedades', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nueva propiedad</button>',
]); ?>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Tus propiedades</h2>
        <p class="asx-panel__apoyo">Puedes editarlas y borrarlas. Cada una tiene un tipo que se valida al guardar.</p>

        <div class="asx-tabla-marco">
            <table class="table table-sm align-middle mb-0">
                <caption class="visually-hidden">Propiedades creadas por la organización</caption>
                <thead><tr><th scope="col">Propiedad</th><th scope="col">Tipo</th><th scope="col" class="text-end">Contactos con dato</th><th scope="col"></th></tr></thead>
                <tbody>
                    <?php foreach ($propias as $p): ?>
                        <tr>
                            <th scope="row" class="fw-normal"><?= e($p['nombre']) ?></th>
                            <td><span class="asx-etiqueta asx-etiqueta--gris"><?= e($p['tipo']) ?></span></td>
                            <td class="text-end text-muted"><?= e($p['uso']) ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary" type="button">Editar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Propiedades de sistema</h2>
        <p class="asx-panel__apoyo">Vienen con ASX y no se pueden borrar. Algunas se calculan solas.</p>

        <div class="asx-tabla-marco">
            <table class="table table-sm align-middle mb-0">
                <caption class="visually-hidden">Propiedades incluidas en la plataforma</caption>
                <thead><tr><th scope="col">Propiedad</th><th scope="col">Tipo</th><th scope="col" class="text-end">Contactos con dato</th></tr></thead>
                <tbody>
                    <?php foreach ($sistema as $p): ?>
                        <tr>
                            <th scope="row" class="fw-normal"><?= e($p['nombre']) ?></th>
                            <td class="text-muted small"><?= e($p['tipo']) ?></td>
                            <td class="text-end text-muted"><?= e($p['uso']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Cómo se calcula el puntaje</h2>
    <p class="asx-panel__apoyo">
        El puntaje sube y baja solo, según lo que hace la persona. Sirve para saber a quién llamar primero.
    </p>

    <div class="asx-rejilla-3">
        <?php
        $reglas = [
            ['Envió un formulario', '+20'], ['Abrió tu liga por primera vez', '+15'],
            ['Volvió a abrir la liga', '+5'], ['Leyó el 90% de la página', '+5'],
            ['Tocó tu botón de WhatsApp', '+25'], ['30 días sin actividad', '−10'],
        ];
        ?>
        <?php foreach ($reglas as $regla): ?>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <span class="small"><?= e($regla[0]) ?></span>
                <strong class="<?= str_starts_with($regla[1], '−') ? 'text-danger' : 'text-success' ?>"><?= e($regla[1]) ?></strong>
            </div>
        <?php endforeach; ?>
    </div>
</div>
