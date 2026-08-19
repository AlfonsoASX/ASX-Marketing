<?php
/**
 * Banco de imágenes. Subida con recorte y compresión automática a AVIF/WebP con
 * `srcset` y carga diferida (RF-056). Un SVG con script se rechaza (RNF-025).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$imagenes = [
    ['nombre' => 'obra-terminada-01.jpg', 'original' => '4.2 MB', 'optimizada' => '82 KB',  'medidas' => '2400×1600', 'alt' => 'Fachada de casa terminada en Juriquilla', 'usos' => 3],
    ['nombre' => 'cocina-integral.jpg',   'original' => '3.8 MB', 'optimizada' => '74 KB',  'medidas' => '2000×1500', 'alt' => 'Cocina integral con isla central',        'usos' => 2],
    ['nombre' => 'equipo-obra.jpg',       'original' => '5.1 MB', 'optimizada' => '96 KB',  'medidas' => '2400×1350', 'alt' => 'Equipo de obra revisando planos',         'usos' => 1],
    ['nombre' => 'bano-remodelado.jpg',   'original' => '2.9 MB', 'optimizada' => '68 KB',  'medidas' => '1800×2400', 'alt' => 'Baño remodelado con acabados en mármol', 'usos' => 2],
    ['nombre' => 'logo-cliente-01.png',   'original' => '180 KB', 'optimizada' => '12 KB',  'medidas' => '600×200',   'alt' => 'Logotipo de CEMEX',                       'usos' => 5],
    ['nombre' => 'antes-despues.jpg',     'original' => '6.4 MB', 'optimizada' => '118 KB', 'medidas' => '2560×1440', 'alt' => 'Comparativa antes y después de la sala',  'usos' => 1],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Tus imágenes',
    'apoyo'        => 'Sube la foto como salió del celular. Nosotros la recortamos, la comprimimos y generamos las versiones para cada tamaño de pantalla.',
    'miga'         => [['texto' => 'Mis páginas', 'ruta' => '/landings'], ['texto' => 'Imágenes', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Subir imágenes</button>',
]); ?>

<div class="asx-panel">
    <div class="asx-subida-caja">
        <p class="mb-1"><strong>Arrastra tus fotos aquí</strong></p>
        <p class="text-muted small mb-3">JPG, PNG, WebP o AVIF · hasta 10 MB cada una</p>
        <button class="btn btn-outline-secondary btn-sm" type="button">Elegir del dispositivo</button>
    </div>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">En tu banco</h2>
    <p class="asx-panel__apoyo">
        Toda imagen necesita una descripción antes de publicar: es lo que leen las personas con
        discapacidad visual y lo que entiende Google.
    </p>

    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table align-middle mb-0">
            <caption class="visually-hidden">Imágenes con su peso original, optimizado y descripción</caption>
            <thead>
                <tr><th scope="col">Imagen</th><th scope="col">Descripción</th><th scope="col">Medidas</th>
                    <th scope="col" class="text-end">Original</th><th scope="col" class="text-end">Optimizada</th>
                    <th scope="col" class="text-end">Usos</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach ($imagenes as $i => $imagen): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <div class="d-flex align-items-center gap-2">
                                <span style="width:44px;height:44px;border-radius:8px;background:var(--asx-marca-suave);display:grid;place-items:center;flex-shrink:0;color:var(--asx-suave);font-size:.7rem" aria-hidden="true">IMG</span>
                                <code style="font-size:.8rem"><?= e($imagen['nombre']) ?></code>
                            </div>
                        </th>
                        <td>
                            <label class="visually-hidden" for="alt<?= $i ?>">Descripción de <?= e($imagen['nombre']) ?></label>
                            <input class="form-control form-control-sm" type="text" id="alt<?= $i ?>" value="<?= e($imagen['alt']) ?>">
                        </td>
                        <td class="text-muted small"><?= e($imagen['medidas']) ?></td>
                        <td class="text-end text-muted small"><?= e($imagen['original']) ?></td>
                        <td class="text-end">
                            <span class="asx-etiqueta asx-etiqueta--verde"><?= e($imagen['optimizada']) ?></span>
                        </td>
                        <td class="text-end"><?= (int) $imagen['usos'] ?></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-secondary" type="button">Recortar</button>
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
        <strong>Qué hacemos con cada imagen.</strong>
        La reescribimos por completo, así que se le quitan los datos ocultos del archivo (incluida la
        ubicación GPS que guardan los celulares). Los archivos con contenido ejecutable se rechazan.
    </div>
</div>

<style>
.asx-subida-caja {
    border: 2px dashed var(--asx-linea); border-radius: 14px;
    padding: 40px 20px; text-align: center; background: var(--asx-fondo);
}
</style>
