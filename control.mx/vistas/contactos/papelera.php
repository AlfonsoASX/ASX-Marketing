<?php
/**
 * Papelera. El borrado de contactos es lógico y restaurable 30 días (RF-020).
 * Pasado ese plazo, los eventos identificables se eliminan (RNF-033).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\fechaCorta;

$borrados = [
    ['nombre' => 'Javier Sandoval Ruiz',  'empresa' => 'Gimnasio Fuerza',   'quien' => 'Mónica Estrada',  'cuando' => date('c', strtotime('-4 days')),  'restan' => 26],
    ['nombre' => 'Iván Cervantes Rojas',  'empresa' => 'Bar La Terraza',    'quien' => 'Diego Fuentes',   'cuando' => date('c', strtotime('-9 days')),  'restan' => 21],
    ['nombre' => 'Contacto duplicado',    'empresa' => '—',                 'quien' => 'Mónica Estrada',  'cuando' => date('c', strtotime('-18 days')), 'restan' => 12],
    ['nombre' => 'Prueba interna',        'empresa' => '—',                 'quien' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-27 days')), 'restan' => 3],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Papelera',
    'apoyo'        => 'Los contactos borrados se guardan 30 días por si te arrepientes. Después se eliminan de verdad, junto con sus eventos identificables.',
    'miga'         => [['texto' => 'Contactos', 'ruta' => '/contactos'], ['texto' => 'Papelera', 'ruta' => '']],
]); ?>

<div class="asx-panel">
    <div class="asx-tabla-marco">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Contactos borrados con los días que faltan para su eliminación definitiva</caption>
            <thead>
                <tr><th scope="col">Contacto</th><th scope="col">Empresa</th><th scope="col">Quién lo borró</th>
                    <th scope="col">Cuándo</th><th scope="col">Se elimina en</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach ($borrados as $b): ?>
                    <tr>
                        <th scope="row" class="fw-normal"><?= e($b['nombre']) ?></th>
                        <td class="text-muted"><?= e($b['empresa']) ?></td>
                        <td class="text-muted small"><?= e($b['quien']) ?></td>
                        <td class="text-muted small"><?= e(fechaCorta($b['cuando'])) ?></td>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--<?= $b['restan'] <= 7 ? 'roja' : 'ambar' ?>">
                                <?= (int) $b['restan'] ?> días
                            </span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary" type="button">Restaurar</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-nota-privacidad">
    <span aria-hidden="true">🔒</span>
    <div>
        <strong>Qué pasa a los 30 días.</strong>
        El contacto y sus eventos identificables se eliminan. Las métricas agregadas y anónimas de tus
        páginas no cambian: nunca dependieron de saber quién era.
    </div>
</div>
