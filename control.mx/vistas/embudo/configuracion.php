<?php
/**
 * Embudos y etapas: orden, color, probabilidad y tipo (RF-090).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Embudos y etapas',
    'apoyo'        => 'Un embudo representa tu proceso de venta real. Si vendes cosas muy distintas, crea un embudo para cada una.',
    'miga'         => [['texto' => 'Embudo', 'ruta' => '/embudo'], ['texto' => 'Etapas', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nuevo embudo</button>',
]); ?>

<div class="asx-rejilla-app">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Etapas de «Ventas»</h2>
        <p class="asx-panel__apoyo">
            La probabilidad se usa para calcular cuánto vale tu embudo. El tipo define cuál es el final feliz
            y cuál el triste.
        </p>

        <div class="asx-tabla-marco">
            <table class="table align-middle mb-0">
                <caption class="visually-hidden">Etapas del embudo con su color, probabilidad y tipo</caption>
                <thead>
                    <tr><th scope="col">Orden</th><th scope="col">Etapa</th><th scope="col">Color</th>
                        <th scope="col">Probabilidad</th><th scope="col">Tipo</th><th scope="col" class="text-end"></th></tr>
                </thead>
                <tbody>
                    <?php foreach (Datos::etapas() as $i => $etapa): ?>
                        <tr>
                            <td class="text-muted" aria-hidden="true">⠿ <?= $i + 1 ?></td>
                            <th scope="row" class="fw-normal">
                                <label class="visually-hidden" for="etapa<?= $i ?>">Nombre de la etapa <?= $i + 1 ?></label>
                                <input class="form-control form-control-sm" type="text" id="etapa<?= $i ?>" value="<?= e($etapa['nombre']) ?>">
                            </th>
                            <td>
                                <label class="visually-hidden" for="color<?= $i ?>">Color de <?= e($etapa['nombre']) ?></label>
                                <input class="form-control form-control-color form-control-sm" type="color" id="color<?= $i ?>" value="<?= e($etapa['color']) ?>">
                            </td>
                            <td>
                                <label class="visually-hidden" for="prob<?= $i ?>">Probabilidad de <?= e($etapa['nombre']) ?></label>
                                <div class="input-group input-group-sm" style="max-width:100px">
                                    <input class="form-control" type="number" id="prob<?= $i ?>" value="<?= (int) $etapa['probabilidad'] ?>" min="0" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                            </td>
                            <td>
                                <label class="visually-hidden" for="tipo<?= $i ?>">Tipo de <?= e($etapa['nombre']) ?></label>
                                <select class="form-select form-select-sm" id="tipo<?= $i ?>" style="max-width:130px">
                                    <option value="abierta"<?= $etapa['tipo'] === 'abierta' ? ' selected' : '' ?>>Abierta</option>
                                    <option value="ganada"<?= $etapa['tipo'] === 'ganada' ? ' selected' : '' ?>>Ganada</option>
                                    <option value="perdida"<?= $etapa['tipo'] === 'perdida' ? ' selected' : '' ?>>Perdida</option>
                                </select>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-link text-danger p-1" type="button"
                                        data-confirmar="Se elimina la etapa «<?= e($etapa['nombre']) ?>». Sus tarjetas se moverán a la etapa anterior. ¿Continuar?"
                                        aria-label="Eliminar etapa <?= e($etapa['nombre']) ?>">✕</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-sm btn-outline-secondary" type="button">+ Agregar etapa</button>
            <button class="btn btn-sm btn-primary" type="button">Guardar cambios</button>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Tus embudos</h2>
            <?php foreach ([['Ventas', 6, true], ['Eventos', 5, false], ['Postventa', 4, false]] as $embudo): ?>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span>
                        <strong style="font-size:.92rem"><?= e($embudo[0]) ?></strong>
                        <small class="d-block text-muted"><?= (int) $embudo[1] ?> etapas</small>
                    </span>
                    <?php if ($embudo[2]): ?>
                        <span class="asx-etiqueta asx-etiqueta--verde">Predeterminado</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Motivos de pérdida</h2>
            <p class="asx-panel__apoyo">
                Al mover una tarjeta a «Perdido» pedimos el motivo. Sin esto, no puedes saber por qué pierdes.
            </p>
            <?php foreach (['Precio', 'Se fue con la competencia', 'No era el momento', 'No contestó', 'Fuera de nuestra zona', 'Presupuesto cancelado'] as $motivo): ?>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span style="font-size:.9rem"><?= e($motivo) ?></span>
                    <button class="btn btn-sm btn-link text-muted p-0" type="button" aria-label="Quitar <?= e($motivo) ?>">✕</button>
                </div>
            <?php endforeach; ?>
            <button class="btn btn-sm btn-outline-secondary w-100 mt-3" type="button">+ Agregar motivo</button>
        </div>
    </aside>
</div>
