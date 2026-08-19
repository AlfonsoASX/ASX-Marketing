<?php
/**
 * Grabaciones de sesión (RF-140, F2).
 *
 * El enmascarado de campos ocurre EN EL NAVEGADOR DEL VISITANTE, antes de
 * enviar nada, y no se puede desactivar. No es una configuración.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;

$consumo = Datos::consumo()['grabaciones'];

$grabaciones = [
    ['dur' => 214, 'pagina' => 'Obra nueva y remodelación', 'dispositivo' => 'iPhone 15',      'ciudad' => 'Ciudad de México', 'convirtio' => true,  'clics' => 7,  'scroll' => 100, 'cuando' => date('c', strtotime('-42 minutes'))],
    ['dur' => 38,  'pagina' => 'Reparación de celulares',   'dispositivo' => 'Android',        'ciudad' => 'Guadalajara',      'convirtio' => false, 'clics' => 1,  'scroll' => 22,  'cuando' => date('c', strtotime('-2 hours'))],
    ['dur' => 176, 'pagina' => 'Jardín de bodas',           'dispositivo' => 'Windows Chrome', 'ciudad' => 'León',             'convirtio' => true,  'clics' => 12, 'scroll' => 96,  'cuando' => date('c', strtotime('-4 hours'))],
    ['dur' => 91,  'pagina' => 'Obra nueva y remodelación', 'dispositivo' => 'Mac Safari',     'ciudad' => 'Querétaro',        'convirtio' => false, 'clics' => 4,  'scroll' => 58,  'cuando' => date('c', strtotime('-6 hours'))],
    ['dur' => 312, 'pagina' => 'Seguro de auto comparado',  'dispositivo' => 'Android',        'ciudad' => 'Hermosillo',       'convirtio' => true,  'clics' => 9,  'scroll' => 100, 'cuando' => date('c', strtotime('-9 hours'))],
    ['dur' => 22,  'pagina' => 'Cursos de inglés',          'dispositivo' => 'iPhone 13',      'ciudad' => 'Guadalajara',      'convirtio' => false, 'clics' => 0,  'scroll' => 14,  'cuando' => date('c', strtotime('-1 day'))],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Grabaciones de sesión',
    'apoyo'        => 'Ve la visita como si estuvieras a un lado de la persona: por dónde se movió, dónde dudó y en qué momento se fue.',
    'miga'         => [['texto' => 'Estadísticas', 'ruta' => '/estadisticas'], ['texto' => 'Grabaciones', 'ruta' => '']],
]); ?>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="flex-grow-1" style="max-width:420px">
            <p class="text-muted small mb-1">
                <?= (int) $consumo['usado'] ?> de <?= (int) $consumo['limite'] ?> grabaciones este mes
            </p>
            <div class="progress" style="height:8px">
                <div class="progress-bar bg-primary" role="progressbar"
                     style="width:<?= (int) round($consumo['usado'] / $consumo['limite'] * 100) ?>%"
                     aria-valuenow="<?= (int) $consumo['usado'] ?>" aria-valuemin="0"
                     aria-valuemax="<?= (int) $consumo['limite'] ?>" aria-label="Grabaciones usadas"></div>
            </div>
        </div>
        <p class="text-muted small mb-0">Se guardan 30 días y después se borran solas.</p>
    </div>
</div>

<div class="asx-panel">
    <div class="d-flex gap-2 flex-wrap mb-3">
        <button class="btn btn-sm btn-primary" type="button">Todas</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">Sí dejaron datos</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">Se fueron rápido</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">Sesiones largas</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">Con liga rastreada</button>
    </div>

    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Grabaciones de sesión disponibles</caption>
            <thead>
                <tr><th scope="col">Cuándo</th><th scope="col">Página</th><th scope="col">Dispositivo</th>
                    <th scope="col">Ciudad</th><th scope="col" class="text-end">Duración</th>
                    <th scope="col" class="text-end">Clics</th><th scope="col" class="text-end">Bajó</th>
                    <th scope="col">Resultado</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach ($grabaciones as $g): ?>
                    <tr>
                        <th scope="row" class="fw-normal text-muted small"><?= e(haceQue($g['cuando'])) ?></th>
                        <td class="small"><?= e($g['pagina']) ?></td>
                        <td class="text-muted small"><?= e($g['dispositivo']) ?></td>
                        <td class="text-muted small"><?= e($g['ciudad']) ?></td>
                        <td class="text-end"><?= (int) floor($g['dur'] / 60) ?>:<?= str_pad((string) ($g['dur'] % 60), 2, '0', STR_PAD_LEFT) ?></td>
                        <td class="text-end"><?= (int) $g['clics'] ?></td>
                        <td class="text-end"><?= (int) $g['scroll'] ?>%</td>
                        <td>
                            <?php if ($g['convirtio']): ?>
                                <span class="asx-etiqueta asx-etiqueta--verde">Dejó datos</span>
                            <?php elseif ($g['scroll'] < 30): ?>
                                <span class="asx-etiqueta asx-etiqueta--roja">Se fue rápido</span>
                            <?php else: ?>
                                <span class="asx-etiqueta asx-etiqueta--gris">Sin conversión</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary" type="button">Reproducir</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Reproductor</h2>
    <div class="asx-reproductor">
        <div class="asx-reproductor__pantalla" aria-hidden="true">
            Aquí se reproduce la sesión, con los campos enmascarados
        </div>
        <div class="asx-reproductor__controles">
            <button class="btn btn-sm btn-primary" type="button" aria-label="Reproducir">▶</button>
            <div class="progress flex-grow-1" style="height:6px">
                <div class="progress-bar" role="progressbar" style="width:34%" aria-valuenow="34"
                     aria-valuemin="0" aria-valuemax="100" aria-label="Avance de la reproducción"></div>
            </div>
            <span class="text-muted small">1:12 / 3:34</span>
            <select class="form-select form-select-sm" style="width:auto" aria-label="Velocidad">
                <option>1×</option><option>2×</option><option>4×</option>
            </select>
        </div>
        <div class="asx-reproductor__eventos">
            <?php foreach ([['0:04', 'Entró desde WhatsApp'], ['0:22', 'Bajó al bloque de precios'], ['0:51', 'Abrió la pregunta «¿Cuánto tarda?»'], ['1:12', 'Empezó a llenar el formulario'], ['1:48', 'Dudó 22 s en «Presupuesto»'], ['2:31', 'Envió el formulario']] as $evento): ?>
                <button class="asx-reproductor__evento" type="button">
                    <strong><?= e($evento[0]) ?></strong> <?= e($evento[1]) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="asx-nota-privacidad">
    <span aria-hidden="true">🔒</span>
    <div>
        <strong>Los campos van enmascarados desde el navegador del visitante.</strong>
        Lo que escriben se sustituye por asteriscos antes de que nada salga de su dispositivo, así que ni
        nosotros ni tú podemos verlo. No hay forma de desactivarlo: no es una casilla que se pueda marcar.
    </div>
</div>

<style>
.asx-reproductor { border: 1px solid var(--asx-linea); border-radius: 12px; overflow: hidden; }
.asx-reproductor__pantalla {
    aspect-ratio: 16/10; background: #16233f; color: #8a93a6;
    display: grid; place-items: center; font-size: .88rem; text-align: center; padding: 20px;
}
.asx-reproductor__controles {
    display: flex; align-items: center; gap: 12px;
    padding: 12px; border-bottom: 1px solid var(--asx-linea); background: #fff;
}
.asx-reproductor__eventos { display: flex; gap: 8px; padding: 12px; overflow-x: auto; background: var(--asx-fondo); }
.asx-reproductor__evento {
    flex-shrink: 0; border: 1px solid var(--asx-linea); border-radius: 999px;
    background: #fff; padding: 6px 14px; font-size: .8rem; white-space: nowrap;
}
.asx-reproductor__evento:hover { border-color: var(--asx-acento); color: var(--asx-marca); }
</style>
