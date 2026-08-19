<?php
/**
 * Recorridos guiados por módulo, máximo 4 pasos, repetibles y con progreso por
 * usuario (RF-210, RF-215).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;

$tutoriales = Datos::tutoriales();
$completados = count(array_filter($tutoriales, static fn(array $t): bool => $t['completado']));

$porModulo = [];
foreach ($tutoriales as $tutorial) {
    $porModulo[$tutorial['modulo']][] = $tutorial;
}
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Tutoriales',
    'apoyo'        => 'Recorridos cortos dentro de cada pantalla. Ninguno pasa de cuatro pasos y puedes repetirlos cuando quieras.',
    'miga'         => [['texto' => 'Ayuda', 'ruta' => '/ayuda'], ['texto' => 'Tutoriales', 'ruta' => '']],
]); ?>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h2 class="asx-panel__titulo">Tu progreso</h2>
            <p class="asx-panel__apoyo mb-0"><?= $completados ?> de <?= count($tutoriales) ?> tutoriales completados</p>
        </div>
        <button class="btn btn-sm btn-outline-secondary" type="button">Reiniciar mi progreso</button>
    </div>

    <div class="progress" style="height:10px">
        <div class="progress-bar bg-success" role="progressbar"
             style="width:<?= (int) round($completados / count($tutoriales) * 100) ?>%"
             aria-valuenow="<?= $completados ?>" aria-valuemin="0" aria-valuemax="<?= count($tutoriales) ?>"
             aria-label="Tutoriales completados"></div>
    </div>
</div>

<?php foreach ($porModulo as $modulo => $lista): ?>
    <div class="asx-panel">
        <h2 class="asx-panel__titulo"><?= e($modulo) ?></h2>

        <?php foreach ($lista as $tutorial): ?>
            <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                <span class="asx-paso__marca <?= $tutorial['completado'] ? '' : '' ?>"
                      style="<?= $tutorial['completado'] ? 'background:var(--asx-verde);border-color:var(--asx-verde);color:#fff' : '' ?>"
                      aria-hidden="true"><?= $tutorial['completado'] ? '✓' : '▸' ?></span>

                <div class="flex-grow-1">
                    <strong style="font-size:.93rem"><?= e($tutorial['titulo']) ?></strong>
                    <small class="d-block text-muted">
                        <?= (int) $tutorial['pasos'] ?> pasos · video de <?= (int) $tutorial['duracion'] ?> segundos
                    </small>
                </div>

                <button class="btn btn-sm btn-outline-<?= $tutorial['completado'] ? 'secondary' : 'primary' ?>" type="button">
                    <?= $tutorial['completado'] ? 'Repetir' : 'Empezar' ?>
                </button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>

<div class="asx-panel">
    <div class="alert alert-primary mb-0" role="note">
        <strong>Los tutoriales no te persiguen.</strong>
        Cada uno aparece una sola vez, en el momento en que llegas a esa pantalla. Si lo cierras, no vuelve
        a salir solo: lo encuentras aquí cuando lo necesites.
    </div>
</div>
