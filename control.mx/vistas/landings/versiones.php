<?php
/**
 * Historial de versiones con restauración (RF-058). Ningún cambio creativo
 * importante depende de la memoria del usuario (principio 9).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\fechaHora;
use function Ctrl\haceQue;

$versiones = [
    ['n' => 7, 'estado' => 'publicada', 'quien' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-2 days')),  'cambio' => 'Se agregó el bloque de preguntas frecuentes y se ajustó el titular'],
    ['n' => 6, 'estado' => 'anterior',  'quien' => 'Diego Fuentes',   'cuando' => date('c', strtotime('-6 days')),  'cambio' => 'Se cambiaron los precios de los tres paquetes'],
    ['n' => 5, 'estado' => 'anterior',  'quien' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-12 days')), 'cambio' => 'Se subieron 4 fotos nuevas a la galería'],
    ['n' => 4, 'estado' => 'anterior',  'quien' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-20 days')), 'cambio' => 'Se reescribió la portada con IA (más directo)'],
    ['n' => 3, 'estado' => 'anterior',  'quien' => 'Diego Fuentes',   'cuando' => date('c', strtotime('-28 days')), 'cambio' => 'Se agregó el campo de presupuesto al formulario'],
    ['n' => 2, 'estado' => 'anterior',  'quien' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-34 days')), 'cambio' => 'Se ocultó el bloque de logotipos en móvil'],
    ['n' => 1, 'estado' => 'anterior',  'quien' => 'Karla Domínguez', 'cuando' => date('c', strtotime('-40 days')), 'cambio' => 'Versión inicial generada con IA'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Historial de versiones',
    'apoyo'        => 'Cada publicación queda guardada. Puedes volver a cualquiera sin perder lo que hiciste después.',
    'miga'         => [['texto' => 'Mis páginas', 'ruta' => '/landings'], ['texto' => 'Versiones', 'ruta' => '']],
]); ?>

<div class="asx-panel">
    <div class="asx-tabla-marco">
        <table class="table align-middle mb-0">
            <caption class="visually-hidden">Versiones publicadas de la página con opción de restaurar</caption>
            <thead>
                <tr><th scope="col">Versión</th><th scope="col">Qué cambió</th><th scope="col">Quién</th>
                    <th scope="col">Cuándo</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach ($versiones as $v): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <strong>v<?= (int) $v['n'] ?></strong>
                            <?php if ($v['estado'] === 'publicada'): ?>
                                <span class="asx-etiqueta asx-etiqueta--verde ms-2">Publicada</span>
                            <?php endif; ?>
                        </th>
                        <td style="font-size:.9rem"><?= e($v['cambio']) ?></td>
                        <td class="text-muted small"><?= e($v['quien']) ?></td>
                        <td class="text-muted small" title="<?= e(fechaHora($v['cuando'])) ?>"><?= e(haceQue($v['cuando'])) ?></td>
                        <td class="text-end">
                            <?php if ($v['estado'] === 'publicada'): ?>
                                <a class="btn btn-sm btn-outline-secondary" href="<?= e(CTRL_PORTAL) ?>/constructora-cimiento-obra" target="_blank" rel="noopener">Ver</a>
                            <?php else: ?>
                                <button class="btn btn-sm btn-outline-secondary" type="button">Comparar</button>
                                <button class="btn btn-sm btn-outline-primary" type="button"
                                        data-confirmar="Se restaura la versión <?= (int) $v['n'] ?> como borrador. Tu versión publicada no cambia hasta que vuelvas a publicar. ¿Continuar?">
                                    Restaurar
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-panel">
    <div class="alert alert-primary mb-0" role="note">
        <strong>Restaurar no publica.</strong>
        Al restaurar, esa versión vuelve como borrador para que la revises. Tu página en internet sigue
        igual hasta que decidas publicar de nuevo.
    </div>
</div>
