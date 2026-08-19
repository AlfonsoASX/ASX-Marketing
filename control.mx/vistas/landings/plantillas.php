<?php
/**
 * Galería de plantillas filtrable por giro y objetivo, con vista previa real
 * móvil y escritorio (RF-050). Mínimo 24 al lanzamiento.
 *
 * La plantilla primero, el lienzo nunca (principio 1).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;

$plantillas = Datos::plantillas();
$objetivos  = ['citas' => 'Citas', 'cotizaciones' => 'Cotizaciones', 'whatsapp' => 'WhatsApp', 'inscripciones' => 'Inscripciones', 'reservas' => 'Reservas'];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Plantillas',
    'apoyo'        => 'Todas traen formulario y botón de WhatsApp conectados. Nunca empiezas de una hoja en blanco.',
    'miga'         => [['texto' => 'Mis páginas', 'ruta' => '/landings'], ['texto' => 'Plantillas', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-primary" href="/landings/crear">Que la IA la arme por mí</a>',
]); ?>

<div class="asx-panel">
    <div class="row g-3 align-items-end">
        <div class="col-lg-4">
            <label class="form-label" for="buscarPlantilla">Buscar</label>
            <input class="form-control" type="search" id="buscarPlantilla" placeholder="Dental, taller, gimnasio…">
        </div>
        <div class="col-md-6 col-lg-4">
            <label class="form-label" for="giroPlantilla">Giro</label>
            <select class="form-select" id="giroPlantilla">
                <option value="">Todos los giros</option>
                <?php foreach (Datos::categorias() as $categoria): ?>
                    <option value="<?= e($categoria['slug']) ?>"><?= e($categoria['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 col-lg-4">
            <label class="form-label" for="objetivoPlantilla">Qué quieres lograr</label>
            <select class="form-select" id="objetivoPlantilla">
                <option value="">Cualquier objetivo</option>
                <?php foreach ($objetivos as $clave => $texto): ?>
                    <option value="<?= e($clave) ?>"><?= e($texto) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

<p class="text-muted small mb-3"><?= count($plantillas) ?> plantillas disponibles</p>

<div class="asx-plantillas">
    <?php foreach ($plantillas as $plantilla): ?>
        <article class="asx-plantilla">
            <div class="asx-plantilla__lienzo" style="background:<?= e($plantilla['color']) ?>">
                <div class="asx-plantilla__barra asx-plantilla__barra--titulo"></div>
                <div class="asx-plantilla__barra"></div>
                <div class="asx-plantilla__barra asx-plantilla__barra--corta"></div>
                <div class="asx-plantilla__barra asx-plantilla__barra--boton"></div>
            </div>
            <div class="asx-plantilla__cuerpo">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                    <strong style="font-size:.94rem"><?= e($plantilla['nombre']) ?></strong>
                    <?php if ($plantilla['nueva']): ?>
                        <span class="asx-etiqueta asx-etiqueta--verde">Nueva</span>
                    <?php endif; ?>
                </div>
                <p class="text-muted small mb-2">
                    <?= e($objetivos[$plantilla['objetivo']] ?? '') ?> ·
                    <?= (int) $plantilla['bloques'] ?> bloques ·
                    <?= (int) $plantilla['usos'] ?> negocios la usan
                </p>
                <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-primary flex-grow-1" href="/landings/editor?plantilla=<?= e($plantilla['id']) ?>">Usar</a>
                    <button class="btn btn-sm btn-outline-secondary" type="button">Ver</button>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
