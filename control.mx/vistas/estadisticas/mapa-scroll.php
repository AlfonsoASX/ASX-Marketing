<?php
/**
 * Mapa de scroll con porcentaje por altura, pliegue promedio y línea del
 * formulario (RF-136).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\numero;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Mapa de scroll',
    'apoyo'        => 'Hasta dónde baja la gente en tu página. Todo lo que está debajo de donde se detienen, no existe.',
    'miga'         => [['texto' => 'Estadísticas', 'ruta' => '/estadisticas'], ['texto' => 'Mapa de scroll', 'ruta' => '']],
]); ?>

<div class="asx-panel">
    <div class="row g-2 align-items-end">
        <div class="col-lg-4">
            <label class="form-label" for="scrollPagina">Página</label>
            <select class="form-select" id="scrollPagina">
                <?php foreach (Datos::landings() as $landing): ?>
                    <?php if ($landing['estado'] !== 'publicada') { continue; } ?>
                    <option><?= e($landing['titulo']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="scrollDispositivo">Dispositivo</label>
            <select class="form-select" id="scrollDispositivo"><option>Móvil</option><option>Escritorio</option></select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="scrollPeriodo">Periodo</label>
            <select class="form-select" id="scrollPeriodo"><option>Últimos 30 días</option><option>Últimos 7 días</option></select>
        </div>
    </div>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Cuánta gente llega a cada punto</h2>
        <p class="asx-panel__apoyo">Basado en <?= e(numero(3611)) ?> sesiones en móvil.</p>

        <div class="asx-scroll-barra">
            <?php foreach (Datos::scrollPorUmbral() as $umbral): ?>
                <div class="asx-scroll-fila py-2">
                    <span class="text-muted"><?= (int) $umbral['umbral'] ?>%</span>
                    <span class="asx-scroll-pista">
                        <span class="asx-scroll-relleno" style="width:<?= $umbral['porcentaje'] ?>%"></span>
                    </span>
                    <strong class="text-end"><?= e(number_format($umbral['porcentaje'], 1)) ?>%</strong>
                </div>
                <?php if ($umbral['nota'] !== ''): ?>
                    <p class="text-muted small ms-5 mb-2"><?= e($umbral['nota']) ?></p>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Tu página con las líneas marcadas</h2>

        <div class="asx-scroll-pagina">
            <?php
            $bloques = [
                ['Portada', 100, '#1fa457'], ['Logotipos', 94, '#1fa457'], ['Texto', 86, '#7cb342'],
                ['Galería', 71, '#d7a52d'], ['Precios', 52, '#e2a03f'], ['Testimonios', 41, '#e2703f'],
                ['Preguntas', 34, '#e05252'], ['Formulario', 31, '#e11d48'], ['Mapa', 22, '#c11039'],
            ];
            ?>
            <?php foreach ($bloques as $bloque): ?>
                <div class="asx-scroll-bloque" style="background:<?= e($bloque[2]) ?>">
                    <span><?= e($bloque[0]) ?></span>
                    <strong><?= (int) $bloque[1] ?>%</strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php $vista->parte('siguiente-accion', [
    'titulo' => 'Solo 31% de la gente llega a ver tu formulario',
    'texto'  => 'Está en el penúltimo bloque, después de la galería y los testimonios. Si subes el formulario justo debajo del bloque de precios (donde todavía llega 52% de la gente), lo verían casi el doble de personas.',
    'accion' => 'Reordenar los bloques',
    'ruta'   => '/landings/editor',
    'tono'   => 'warning',
]); ?>

<style>
.asx-scroll-pagina { display: grid; gap: 2px; }
.asx-scroll-bloque {
    display: flex; justify-content: space-between; align-items: center;
    padding: 14px 16px; color: #fff; font-size: .88rem; font-weight: 600;
}
.asx-scroll-bloque:first-child { border-radius: 10px 10px 0 0; }
.asx-scroll-bloque:last-child { border-radius: 0 0 10px 10px; }
</style>
