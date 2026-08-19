<?php
/**
 * Importación CSV/XLSX con mapeo propuesto por IA, vista previa de 10 filas,
 * reporte de errores descargable y reversión lógica del lote (RF-025).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$vista->activos(
    ['/assets/plugins/src/filepond/filepond.min.css'],
    []
);

/** Mapeo que propone la IA a partir de los encabezados del archivo (RF-193). */
$mapeo = [
    ['columna' => 'NOMBRE COMPLETO',     'ejemplo' => 'Luis Hernández Pérez',        'propiedad' => 'nombre_completo', 'confianza' => 'alta'],
    ['columna' => 'CORREO ELECTRONICO',  'ejemplo' => 'luis@constructoraeje.mx',     'propiedad' => 'correo',          'confianza' => 'alta'],
    ['columna' => 'CEL',                 'ejemplo' => '55 1234 0001',                'propiedad' => 'telefono',        'confianza' => 'alta'],
    ['columna' => 'EMPRESA / RAZON SOC', 'ejemplo' => 'Constructora Eje SA de CV',   'propiedad' => 'empresa',         'confianza' => 'alta'],
    ['columna' => 'CARGO',               'ejemplo' => 'Director de obra',            'propiedad' => 'puesto',          'confianza' => 'media'],
    ['columna' => 'CIUDAD',              'ejemplo' => 'CDMX',                        'propiedad' => 'ciudad',          'confianza' => 'alta'],
    ['columna' => 'MONTO $',             'ejemplo' => '48,000.00',                   'propiedad' => 'p_presupuesto',   'confianza' => 'media'],
    ['columna' => 'NOTAS',               'ejemplo' => 'Contactado en expo julio',    'propiedad' => 'nota',            'confianza' => 'media'],
    ['columna' => 'ID INTERNO',          'ejemplo' => 'CL-00421',                    'propiedad' => '',                'confianza' => 'baja'],
];

$vistaPrevia = [
    ['Luis Hernández Pérez',   'luis@constructoraeje.mx',   '55 1234 0001', 'Constructora Eje',  'nuevo'],
    ['Mónica Salazar Ruiz',    'monica@hotelbrisa.mx',      '998 123 0002', 'Hotel Brisa',       'duplicado'],
    ['Roberto Aguilar M.',     'raguilar@tallerruiz.mx',    '222 456 0003', 'Taller Ruiz',       'nuevo'],
    ['Gabriela Torres',        'correo-invalido@',          '999 406 0004', 'Clínica Sonrisa',   'error'],
    ['Fernando Ríos Camacho',  '',                          '999 123 0005', 'Inmobiliaria Raíz', 'nuevo'],
    ['Alejandra Vega',         'ale@academialingua.mx',     '',             'Academia Lingua',   'nuevo'],
    ['Sergio Peña Ortiz',      '',                          '',             'Grupo Lozzania',    'error'],
    ['Daniela Cruz Herrera',   'dcruz@esteticaluna.mx',     '333 641 0008', 'Estética Luna',     'nuevo'],
    ['Ricardo Márquez',        'rmarquez@vigia.mx',         '844 416 0009', 'Seguridad Vigía',   'nuevo'],
    ['Paulina Ibarra',         'paulina@salonencanto.mx',   '477 719 0010', 'Salón Encanto',     'duplicado'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Importar contactos',
    'apoyo'        => 'Sube tu Excel o CSV. Nosotros adivinamos qué es cada columna, te enseñamos 10 filas y hasta que confirmes se guarda algo.',
    'miga'         => [
        ['texto' => 'Contactos', 'ruta' => '/contactos'],
        ['texto' => 'Importar', 'ruta' => ''],
    ],
    'tutorial'     => 'importar',
]); ?>

<div class="asx-panel">
    <ol class="asx-pasos" aria-label="Pasos de la importación">
        <li class="asx-pasos__paso asx-pasos__paso--hecho"><span aria-hidden="true">1</span> Subir archivo</li>
        <li class="asx-pasos__paso asx-pasos__paso--activo"><span aria-hidden="true">2</span> Revisar columnas</li>
        <li class="asx-pasos__paso"><span aria-hidden="true">3</span> Ver 10 filas</li>
        <li class="asx-pasos__paso"><span aria-hidden="true">4</span> Confirmar</li>
    </ol>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">1 · Tu archivo</h2>
    <p class="asx-panel__apoyo">CSV, XLSX o XLS. Hasta 10 MB.</p>

    <div class="asx-subida">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <span class="asx-etiqueta asx-etiqueta--verde">Cargado</span>
            <div class="flex-grow-1">
                <strong>prospectos-agosto.xlsx</strong>
                <small class="d-block text-muted">512 filas · 9 columnas · 84 KB</small>
            </div>
            <button class="btn btn-outline-secondary btn-sm" type="button">Cambiar archivo</button>
        </div>
    </div>
</div>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
            <h2 class="asx-panel__titulo">2 · Qué es cada columna</h2>
            <p class="asx-panel__apoyo mb-0">
                La IA ya las emparejó. Revisa las que marcamos con confianza media o baja y corrígelas si hace falta.
            </p>
        </div>
        <span class="asx-etiqueta">1 crédito de IA usado</span>
    </div>

    <div class="asx-tabla-marco">
        <table class="table align-middle mb-0">
            <caption class="visually-hidden">Emparejamiento entre columnas del archivo y propiedades del contacto</caption>
            <thead>
                <tr>
                    <th scope="col">Columna de tu archivo</th>
                    <th scope="col">Ejemplo</th>
                    <th scope="col">Se guarda como</th>
                    <th scope="col">Confianza</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mapeo as $i => $fila): ?>
                    <tr>
                        <th scope="row" class="fw-normal"><code><?= e($fila['columna']) ?></code></th>
                        <td class="text-muted small"><?= e($fila['ejemplo']) ?></td>
                        <td>
                            <label class="visually-hidden" for="map<?= $i ?>">Propiedad para <?= e($fila['columna']) ?></label>
                            <select class="form-select form-select-sm" id="map<?= $i ?>">
                                <option value=""<?= $fila['propiedad'] === '' ? ' selected' : '' ?>>No importar esta columna</option>
                                <option value="nombre_completo"<?= $fila['propiedad'] === 'nombre_completo' ? ' selected' : '' ?>>Nombre completo</option>
                                <option value="correo"<?= $fila['propiedad'] === 'correo' ? ' selected' : '' ?>>Correo</option>
                                <option value="telefono"<?= $fila['propiedad'] === 'telefono' ? ' selected' : '' ?>>Teléfono / WhatsApp</option>
                                <option value="empresa"<?= $fila['propiedad'] === 'empresa' ? ' selected' : '' ?>>Empresa</option>
                                <option value="puesto"<?= $fila['propiedad'] === 'puesto' ? ' selected' : '' ?>>Puesto</option>
                                <option value="ciudad"<?= $fila['propiedad'] === 'ciudad' ? ' selected' : '' ?>>Ciudad</option>
                                <option value="p_presupuesto"<?= $fila['propiedad'] === 'p_presupuesto' ? ' selected' : '' ?>>Presupuesto (propiedad propia)</option>
                                <option value="nota"<?= $fila['propiedad'] === 'nota' ? ' selected' : '' ?>>Nota inicial</option>
                            </select>
                        </td>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--<?= $fila['confianza'] === 'alta' ? 'verde' : ($fila['confianza'] === 'media' ? 'ambar' : 'gris') ?>">
                                <?= e(ucfirst($fila['confianza'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">3 · Así van a quedar las primeras 10 filas</h2>
    <p class="asx-panel__apoyo">
        Todavía no se guardó nada. Los duplicados se detectan por correo o teléfono y se fusionan
        conservando la línea de tiempo completa.
    </p>

    <div class="d-flex gap-2 flex-wrap mb-3">
        <span class="asx-etiqueta asx-etiqueta--verde">468 nuevos</span>
        <span class="asx-etiqueta asx-etiqueta--ambar">36 duplicados que se fusionan</span>
        <span class="asx-etiqueta asx-etiqueta--roja">8 con error</span>
    </div>

    <div class="asx-tabla-marco">
        <table class="table table-sm align-middle mb-0">
            <caption class="visually-hidden">Vista previa de las primeras diez filas del archivo</caption>
            <thead>
                <tr>
                    <th scope="col">Nombre</th><th scope="col">Correo</th><th scope="col">Teléfono</th>
                    <th scope="col">Empresa</th><th scope="col">Resultado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vistaPrevia as $fila): ?>
                    <tr>
                        <th scope="row" class="fw-normal"><?= e($fila[0]) ?></th>
                        <td class="<?= $fila[4] === 'error' && $fila[1] !== '' ? 'text-danger' : 'text-muted' ?>">
                            <?= e($fila[1] !== '' ? $fila[1] : '—') ?>
                        </td>
                        <td class="text-muted"><?= e($fila[2] !== '' ? $fila[2] : '—') ?></td>
                        <td><?= e($fila[3]) ?></td>
                        <td>
                            <?php if ($fila[4] === 'nuevo'): ?>
                                <span class="asx-etiqueta asx-etiqueta--verde">Se crea</span>
                            <?php elseif ($fila[4] === 'duplicado'): ?>
                                <span class="asx-etiqueta asx-etiqueta--ambar">Ya existe: se fusiona</span>
                            <?php else: ?>
                                <span class="asx-etiqueta asx-etiqueta--roja">
                                    <?= $fila[1] === '' && $fila[2] === '' ? 'Sin correo ni teléfono' : 'Correo mal escrito' ?>
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <button class="btn btn-outline-secondary btn-sm mt-3" type="button">Descargar el reporte de los 8 errores</button>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">4 · Consentimiento del lote</h2>
    <p class="asx-panel__apoyo">
        Antes de contactar comercialmente a esta lista necesitas poder demostrar que te autorizaron.
    </p>

    <div class="form-check mb-2">
        <input class="form-check-input" type="checkbox" id="consentimientoLote" value="1">
        <label class="form-check-label" for="consentimientoLote">
            Estas personas me autorizaron a contactarlas comercialmente y puedo demostrarlo
        </label>
    </div>

    <div class="mb-3">
        <label class="form-label" for="dondeAutorizaron">¿Dónde lo autorizaron?</label>
        <input class="form-control" type="text" id="dondeAutorizaron"
               placeholder="Ejemplo: formulario de la expo de julio 2026" style="max-width:520px">
    </div>

    <div class="asx-nota-privacidad">
        <span aria-hidden="true">🔒</span>
        <div>
            Si no marcas la casilla, los contactos entran igual pero <strong>sin consentimiento vigente</strong>:
            no reciben avisos ni respuestas automáticas hasta que lo registres uno por uno.
        </div>
    </div>
</div>

<div class="d-flex gap-2 flex-wrap justify-content-end">
    <a class="btn btn-outline-secondary" href="/contactos">Cancelar</a>
    <button class="btn btn-primary" type="button"
            data-confirmar="Se van a crear 468 contactos y fusionar 36 duplicados. Si algo sale mal puedes revertir el lote completo desde el historial de importaciones. ¿Continuar?">
        Importar 504 contactos
    </button>
</div>

<div class="asx-panel mt-4">
    <h2 class="asx-panel__titulo">Importaciones anteriores</h2>
    <p class="asx-panel__apoyo">Cada lote se puede revertir por completo, sin tocar lo que ya existía.</p>

    <div class="asx-tabla-marco">
        <table class="table table-sm align-middle mb-0">
            <caption class="visually-hidden">Historial de importaciones con opción de revertir</caption>
            <thead>
                <tr><th scope="col">Archivo</th><th scope="col">Cuándo</th><th scope="col">Creados</th><th scope="col">Fusionados</th><th scope="col">Quién</th><th scope="col"></th></tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row" class="fw-normal">clientes-2025.csv</th>
                    <td class="text-muted">14 de julio de 2026</td><td>1,204</td><td>82</td><td>Karla Domínguez</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-danger" type="button"
                                data-confirmar="Se revierte el lote completo: se borran los 1,204 contactos creados y se restaura el estado anterior de los 82 fusionados. ¿Continuar?">
                            Revertir
                        </button>
                    </td>
                </tr>
                <tr>
                    <th scope="row" class="fw-normal">expo-julio.xlsx</th>
                    <td class="text-muted">2 de julio de 2026</td><td>318</td><td>14</td><td>Mónica Estrada</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-danger" type="button"
                                data-confirmar="Se revierte el lote completo: se borran los 318 contactos creados. ¿Continuar?">
                            Revertir
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<style>
.asx-pasos { display: flex; flex-wrap: wrap; gap: 8px; list-style: none; padding: 0; margin: 0; }
.asx-pasos__paso {
    display: flex; align-items: center; gap: 8px;
    padding: 8px 14px; border-radius: 999px;
    border: 1px solid var(--asx-linea); background: #fff;
    font-size: .86rem; color: var(--asx-suave);
}
.asx-pasos__paso span {
    width: 22px; height: 22px; border-radius: 50%;
    display: grid; place-items: center;
    background: var(--asx-linea); color: var(--asx-suave);
    font-size: .74rem; font-weight: 800;
}
.asx-pasos__paso--hecho { border-color: var(--asx-verde); color: var(--asx-verde); }
.asx-pasos__paso--hecho span { background: var(--asx-verde); color: #fff; }
.asx-pasos__paso--activo { border-color: var(--asx-marca); background: var(--asx-marca-suave); color: var(--asx-marca); font-weight: 700; }
.asx-pasos__paso--activo span { background: var(--asx-marca); color: #fff; }

.asx-subida {
    border: 2px dashed var(--asx-linea);
    border-radius: 12px;
    padding: 20px;
    background: var(--asx-fondo);
}
</style>
