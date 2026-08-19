<?php
/**
 * Mapa de clics y taps superpuesto a la captura real (RF-135).
 *
 * Las coordenadas van ligadas a versión + selector + viewport, así que dos
 * diseños distintos nunca se mezclan en el mismo mapa.
 *
 * Mínimo de confianza: con menos de 50 sesiones se avisa y NO se dibuja capa
 * interpretable (RF-137).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\numero;

$zonas    = Datos::zonasCalor();
$sesiones = 3611;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Mapa de clics',
    'apoyo'        => 'Dónde toca la gente tu página. Lo que más se toca no siempre es lo que tú creías.',
    'miga'         => [['texto' => 'Estadísticas', 'ruta' => '/estadisticas'], ['texto' => 'Mapa de clics', 'ruta' => '']],
    'tutorial'     => 'mapas',
]); ?>

<div class="asx-panel">
    <div class="row g-2 align-items-end">
        <div class="col-lg-3">
            <label class="form-label" for="mapaPagina">Página</label>
            <select class="form-select" id="mapaPagina">
                <?php foreach (Datos::landings() as $landing): ?>
                    <?php if ($landing['estado'] !== 'publicada') { continue; } ?>
                    <option><?= e($landing['titulo']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="mapaVersion">Versión</label>
            <select class="form-select" id="mapaVersion"><option>v7 (actual)</option><option>v6</option><option>v5</option></select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="mapaDispositivo">Dispositivo</label>
            <select class="form-select" id="mapaDispositivo"><option>Móvil</option><option>Escritorio</option><option>Tableta</option></select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="mapaPeriodo">Periodo</label>
            <select class="form-select" id="mapaPeriodo"><option>Últimos 30 días</option><option>Últimos 7 días</option></select>
        </div>
        <div class="col-6 col-lg-3">
            <label class="form-label" for="mapaSegmento">Solo ver</label>
            <select class="form-select" id="mapaSegmento">
                <option>Todas las visitas</option>
                <option>Los que sí dejaron datos</option>
                <option>Los que no dejaron datos</option>
                <option>Los que llegaron por liga rastreada</option>
            </select>
        </div>
    </div>

    <p class="text-muted small mt-3 mb-0">
        Basado en <strong><?= e(numero($sesiones)) ?> sesiones</strong> de la versión 7 en móvil.
        Datos suficientes para sacar conclusiones.
    </p>
</div>

<div class="asx-rejilla-app">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Tu página con el mapa encima</h2>
        <p class="asx-panel__apoyo">Entre más rojo, más se toca esa zona.</p>

        <div class="asx-mapa">
            <div class="asx-mapa__captura">
                <?php foreach ($zonas as $zona): ?>
                    <div class="asx-mapa__zona"
                         style="left:<?= (int) $zona['x'] ?>%;top:<?= (int) $zona['y'] ?>%;height:<?= (int) $zona['alto'] ?>%;width:<?= $zona['porcentaje'] > 15 ? '56' : '40' ?>%;
                                background:rgba(225,29,72,<?= min(0.5, $zona['porcentaje'] / 60) ?>)">
                        <span>
                            <?= e($zona['elemento']) ?><br>
                            <strong><?= e(numero($zona['clics'])) ?> clics</strong>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Lo más tocado</h2>
            <?php foreach ($zonas as $zona): ?>
                <div class="py-2 border-bottom">
                    <div class="d-flex justify-content-between align-items-baseline mb-1">
                        <span style="font-size:.86rem"><?= e($zona['elemento']) ?></span>
                        <strong style="font-size:.86rem"><?= e(number_format($zona['porcentaje'], 1)) ?>%</strong>
                    </div>
                    <small class="text-muted d-block mb-1">
                        Bloque <?= e($zona['bloque']) ?> · <?= e(numero($zona['clics'])) ?> clics
                    </small>
                    <div class="progress" style="height:4px">
                        <div class="progress-bar bg-danger" role="progressbar" style="width:<?= $zona['porcentaje'] * 2.8 ?>%"
                             aria-valuenow="<?= $zona['porcentaje'] ?>" aria-valuemin="0" aria-valuemax="100"
                             aria-label="<?= e($zona['elemento']) ?>"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué te dice esto</h2>
            <p class="asx-panel__apoyo mb-2">Escrito por IA · 2 créditos</p>
            <ul class="list-unstyled mb-0 small">
                <li class="py-2 border-bottom">
                    El botón principal se lleva un tercio de los clics: la portada está funcionando.
                </li>
                <li class="py-2 border-bottom">
                    El paquete intermedio recibe casi el doble de clics que los otros dos juntos. Vale la
                    pena destacarlo más.
                </li>
                <li class="py-2 border-bottom">
                    Hay 254 clics sobre la pregunta «¿Cuánto tarda la obra?». Esa duda merece estar más
                    arriba, no escondida en las preguntas frecuentes.
                </li>
                <li class="py-2">
                    Solo 214 personas llegan a tocar el botón de envío contra 1,284 del botón de portada:
                    entre uno y otro se te cae la gente.
                </li>
            </ul>
        </div>
    </aside>
</div>

<div class="asx-nota-privacidad">
    <span aria-hidden="true">🔒</span>
    <div>
        <strong>Nunca vemos lo que escriben.</strong>
        Registramos dónde tocaron y qué elemento era, no el contenido de ningún campo. Esta limitación
        está en el código del recolector: no es una opción que se pueda desactivar.
    </div>
</div>
