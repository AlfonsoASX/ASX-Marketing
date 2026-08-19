<?php
/**
 * Mapa de movimiento del puntero, solo escritorio (RF-138, F2).
 *
 * El movimiento se muestrea: no se registra cada píxel, sino puntos cada cierto
 * intervalo, para no saturar la ingesta.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\numero;

$sesionesEscritorio = 686;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Mapa de movimiento',
    'apoyo'        => 'Por dónde pasea el cursor en computadora. Sirve para ver qué está leyendo la gente, no solo qué toca.',
    'miga'         => [['texto' => 'Estadísticas', 'ruta' => '/estadisticas'], ['texto' => 'Movimiento', 'ruta' => '']],
]); ?>

<div class="alert alert-primary d-flex align-items-start gap-2" role="note">
    <span aria-hidden="true">💡</span>
    <div>
        <strong>Solo aplica a computadora.</strong>
        En celular no hay cursor que seguir. Como tres de cada cuatro de tus visitas son móviles, este
        mapa se calcula sobre <?= e(numero($sesionesEscritorio)) ?> sesiones de escritorio.
    </div>
</div>

<div class="asx-panel">
    <div class="row g-2 align-items-end">
        <div class="col-lg-4">
            <label class="form-label" for="movPagina">Página</label>
            <select class="form-select" id="movPagina">
                <?php foreach (Datos::landings() as $landing): ?>
                    <?php if ($landing['estado'] !== 'publicada') { continue; } ?>
                    <option><?= e($landing['titulo']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="movVersion">Versión</label>
            <select class="form-select" id="movVersion"><option>v7 (actual)</option><option>v6</option></select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="movPeriodo">Periodo</label>
            <select class="form-select" id="movPeriodo"><option>Últimos 30 días</option><option>Últimos 7 días</option></select>
        </div>
    </div>
</div>

<div class="asx-rejilla-app">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Por dónde pasa el cursor</h2>
        <p class="asx-panel__apoyo">Las zonas más claras son donde el cursor se detiene más tiempo.</p>

        <div class="asx-mapa">
            <div class="asx-mapa__captura" style="background:#16233f">
                <?php
                // Nube determinista de puntos, para que el mapa se lea igual en
                // cada carga y se puedan comparar dos versiones.
                $puntos = [];
                for ($i = 0; $i < 140; $i++) {
                    $puntos[] = [
                        'x' => 20 + (int) (60 * (0.5 + 0.5 * sin($i * 1.7))),
                        'y' => 5 + (int) (88 * ($i / 140)),
                        'r' => 22 + ($i * 7) % 46,
                        'o' => 0.06 + (($i * 13) % 22) / 100,
                    ];
                }
                ?>
                <?php foreach ($puntos as $punto): ?>
                    <span class="asx-mapa__punto"
                          style="left:<?= $punto['x'] ?>%;top:<?= $punto['y'] ?>%;width:<?= $punto['r'] ?>px;height:<?= $punto['r'] ?>px;
                                 background:radial-gradient(circle,rgba(255,214,0,<?= $punto['o'] ?>),transparent 70%);mix-blend-mode:screen"></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Dónde se detiene más</h2>
            <?php
            $zonas = [
                ['Tabla de precios', '18.4 s', 'El cursor se queda ahí comparando paquetes'],
                ['Galería de obra', '11.2 s', 'Pasan por encima de cada foto'],
                ['Preguntas frecuentes', '9.7 s', 'Leen antes de abrir cada pregunta'],
                ['Titular de portada', '6.1 s', 'Primer punto de atención'],
                ['Formulario', '5.4 s', 'Poco: llega poca gente'],
            ];
            ?>
            <?php foreach ($zonas as $zona): ?>
                <div class="py-2 border-bottom">
                    <div class="d-flex justify-content-between align-items-baseline">
                        <strong style="font-size:.88rem"><?= e($zona[0]) ?></strong>
                        <span class="text-muted small"><?= e($zona[1]) ?></span>
                    </div>
                    <small class="text-muted"><?= e($zona[2]) ?></small>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Cómo leerlo</h2>
            <p class="asx-panel__apoyo mb-0">
                El cursor sigue a la mirada solo a veces, así que esto es una pista, no una certeza. Úsalo
                junto con el mapa de clics y el de scroll: cuando los tres apuntan al mismo lugar, ahí sí
                hay algo.
            </p>
        </div>
    </aside>
</div>
