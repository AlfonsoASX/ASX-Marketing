<?php
/**
 * Atención de formularios (RF-139, F2): tasa de inicio, orden real de llenado,
 * tiempo por campo y campo de abandono, con recomendación escrita.
 *
 * Se mide QUE el usuario interactuó y en qué orden, nunca QUÉ escribió.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\numero;
use function Ctrl\porcentaje;

$campos = Datos::atencionCampos();
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Atención de formularios',
    'apoyo'        => 'En qué campo se atora la gente y en cuál se rinde. Casi siempre hay un culpable claro.',
    'miga'         => [['texto' => 'Estadísticas', 'ruta' => '/estadisticas'], ['texto' => 'Formularios', 'ruta' => '']],
]); ?>

<div class="asx-indicadores">
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Vieron el formulario</p>
        <p class="asx-indicador__valor"><?= e(numero(1120)) ?></p>
        <p class="asx-indicador__nota">31% de quienes entraron a la página</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Empezaron a llenarlo</p>
        <p class="asx-indicador__valor"><?= e(numero(486)) ?></p>
        <p class="asx-indicador__nota">43.4% de los que lo vieron</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Lo terminaron</p>
        <p class="asx-indicador__valor"><?= e(numero(214)) ?></p>
        <p class="asx-indicador__nota">44% de los que empezaron</p>
    </div>
    <div class="asx-indicador">
        <p class="asx-indicador__etiqueta">Tiempo de llenado</p>
        <p class="asx-indicador__valor">88 s</p>
        <p class="asx-indicador__nota">Promedio de quienes lo terminaron</p>
    </div>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Campo por campo</h2>
    <p class="asx-panel__apoyo">
        El orden es el real de llenado, no el orden en que están en la página.
    </p>

    <div class="asx-tabla-marco">
        <table class="table align-middle mb-0">
            <caption class="visually-hidden">Comportamiento de cada campo del formulario</caption>
            <thead>
                <tr><th scope="col">Orden</th><th scope="col">Campo</th>
                    <th scope="col" class="text-end">Llegaron</th><th scope="col" class="text-end">Lo llenaron</th>
                    <th scope="col" class="text-end">Tiempo</th><th scope="col">Se rindieron aquí</th></tr>
            </thead>
            <tbody>
                <?php foreach ($campos as $campo): ?>
                    <tr class="<?= $campo['abandono'] > 20 ? 'table-warning' : '' ?>">
                        <td class="text-muted"><?= (int) $campo['orden'] ?></td>
                        <th scope="row" class="fw-normal"><?= e($campo['campo']) ?></th>
                        <td class="text-end"><?= e(porcentaje($campo['inicio'])) ?></td>
                        <td class="text-end fw-bold"><?= e(porcentaje($campo['completado'])) ?></td>
                        <td class="text-end"><?= (int) $campo['tiempo'] ?> s</td>
                        <td style="min-width:180px">
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px">
                                    <div class="progress-bar <?= $campo['abandono'] > 20 ? 'bg-danger' : 'bg-warning' ?>"
                                         role="progressbar" style="width:<?= $campo['abandono'] * 3 ?>%"
                                         aria-valuenow="<?= $campo['abandono'] ?>" aria-valuemin="0" aria-valuemax="100"
                                         aria-label="Abandono en <?= e($campo['campo']) ?>"></div>
                                </div>
                                <strong style="font-size:.84rem;min-width:44px" class="text-end">
                                    <?= e(porcentaje($campo['abandono'])) ?>
                                </strong>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $vista->parte('siguiente-accion', [
    'titulo' => 'El campo «Presupuesto» te está costando uno de cada cuatro leads',
    'texto'  => 'La gente tarda 27 segundos ahí, el triple que en cualquier otro campo, y 27% abandona justo en ese punto. Es información que puedes preguntar por teléfono. Quítalo del formulario o déjalo opcional.',
    'accion' => 'Editar el formulario',
    'ruta'   => '/formularios/constructor',
    'tono'   => 'warning',
]); ?>

<div class="asx-nota-privacidad">
    <span aria-hidden="true">🔒</span>
    <div>
        <strong>Medimos el comportamiento, no el contenido.</strong>
        Sabemos que alguien entró al campo «Presupuesto», cuánto tardó y si lo dejó lleno o vacío. Lo que
        escribió ahí nunca sale de su navegador hasta que envía el formulario.
    </div>
</div>
