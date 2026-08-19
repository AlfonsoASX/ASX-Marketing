<?php
/**
 * Registro por organización: tarea, tokens, costo y resultado (RF-198).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;
use function Ctrl\numero;
use function Ctrl\pesos;

$trabajos = Datos::trabajosIa();
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Historial de IA',
    'apoyo'        => 'Cada operación con su costo. Sirve para saber en qué se van tus créditos y quién los está usando.',
    'miga'         => [['texto' => 'Créditos de IA', 'ruta' => '/ia'], ['texto' => 'Historial', 'ruta' => '']],
]); ?>

<div class="asx-panel">
    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Operaciones de inteligencia artificial con su costo</caption>
            <thead>
                <tr><th scope="col">Cuándo</th><th scope="col">Operación</th><th scope="col">Detalle</th>
                    <th scope="col">Quién</th><th scope="col" class="text-end">Créditos</th>
                    <th scope="col" class="text-end">Costo real</th><th scope="col">Resultado</th></tr>
            </thead>
            <tbody>
                <?php foreach ($trabajos as $trabajo): ?>
                    <tr>
                        <th scope="row" class="fw-normal text-muted small"><?= e(haceQue($trabajo['cuando'])) ?></th>
                        <td style="font-size:.9rem"><?= e($trabajo['tarea']) ?></td>
                        <td class="text-muted small"><?= e($trabajo['detalle']) ?></td>
                        <td class="text-muted small"><?= e($trabajo['usuario']) ?></td>
                        <td class="text-end fw-bold"><?= (int) $trabajo['creditos'] ?></td>
                        <td class="text-end text-muted small"><?= e(pesos($trabajo['costo'])) ?></td>
                        <td>
                            <?php if ($trabajo['estado'] === 'ok'): ?>
                                <span class="asx-etiqueta asx-etiqueta--verde">Listo</span>
                            <?php elseif ($trabajo['estado'] === 'cache'): ?>
                                <span class="asx-etiqueta asx-etiqueta--gris" title="Misma entrada en el periodo">Sin costo</span>
                            <?php else: ?>
                                <span class="asx-etiqueta asx-etiqueta--ambar" title="El proveedor no respondió">Falló, no se cobró</span>
                            <?php endif; ?>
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
        <strong>Tus datos no entrenan modelos.</strong>
        Nuestro proveedor de IA opera bajo acuerdo empresarial de no retención: lo que mandamos se procesa
        y se descarta. Antes de enviar cualquier cosa quitamos identificadores y secretos, y solo mandamos
        los campos estrictamente necesarios para la tarea.
    </div>
</div>
