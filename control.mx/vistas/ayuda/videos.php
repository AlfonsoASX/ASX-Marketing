<?php
/**
 * Videos de menos de 60 segundos por pantalla principal, en panel lateral y
 * sin salir del flujo (RF-212). 18 al lanzamiento.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Videos',
    'apoyo'        => 'Menos de un minuto cada uno. Se abren en un panel al lado sin sacarte de lo que estabas haciendo.',
    'miga'         => [['texto' => 'Ayuda', 'ruta' => '/ayuda'], ['texto' => 'Videos', 'ruta' => '']],
]); ?>

<div class="asx-videos">
    <?php foreach (Datos::tutoriales() as $video): ?>
        <article class="asx-video">
            <div class="asx-video__lienzo">
                <span class="asx-video__play" aria-hidden="true">▶</span>
                <span class="asx-video__duracion"><?= (int) $video['duracion'] ?> s</span>
            </div>
            <div class="asx-video__cuerpo">
                <span class="asx-etiqueta asx-etiqueta--gris mb-2"><?= e($video['modulo']) ?></span>
                <strong class="d-block" style="font-size:.92rem"><?= e($video['titulo']) ?></strong>
                <?php if ($video['completado']): ?>
                    <small class="text-success">Ya lo viste</small>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<style>
.asx-videos { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
.asx-video { background: #fff; border: 1px solid var(--asx-linea); border-radius: 12px; overflow: hidden; }
.asx-video:hover { border-color: var(--asx-acento); }
.asx-video__lienzo {
    aspect-ratio: 16/9; background: linear-gradient(135deg, var(--asx-marca), var(--asx-acento));
    display: grid; place-items: center; position: relative;
}
.asx-video__play {
    width: 44px; height: 44px; border-radius: 50%;
    background: rgba(255,255,255,.92); color: var(--asx-marca);
    display: grid; place-items: center; font-size: .9rem;
}
.asx-video__duracion {
    position: absolute; right: 8px; bottom: 8px;
    background: rgba(0,0,0,.6); color: #fff;
    border-radius: 4px; padding: 2px 6px; font-size: .72rem;
}
.asx-video__cuerpo { padding: 14px; }
</style>
