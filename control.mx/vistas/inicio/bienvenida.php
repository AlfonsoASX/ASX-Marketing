<?php
/**
 * Arranque de 3 preguntas (RF-009): giro, ciudad y objetivo.
 *
 * Con esas tres respuestas se eligen plantillas, se arma el embudo y se
 * prepara la generación de la primera página. Es el paso que sostiene la
 * mediana de 12 minutos hasta publicar (OBJ-01).
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
?>

<div class="asx-bienvenida">
    <header class="asx-bienvenida__cabeza">
        <img src="/img/logocontrol.png" alt="ASX" height="30">
        <a href="/" class="text-muted small">Saltar por ahora</a>
    </header>

    <main class="asx-bienvenida__cuerpo">
        <div class="progress mb-4" style="height:6px;max-width:640px;margin-inline:auto">
            <div class="progress-bar bg-primary" role="progressbar" style="width:33%"
                 aria-valuenow="1" aria-valuemin="0" aria-valuemax="3" aria-label="Paso 1 de 3"></div>
        </div>

        <p class="text-center text-muted small mb-2">Paso 1 de 3</p>
        <h1 class="text-center mb-2">¿A qué se dedica tu negocio?</h1>
        <p class="text-center text-muted mb-4" style="max-width:56ch;margin-inline:auto">
            Con esto elegimos tus plantillas, armamos tu embudo de ventas y preparamos los textos.
            Puedes cambiarlo después.
        </p>

        <form method="post" action="/bienvenida" class="asx-bienvenida__forma">
            <fieldset>
                <legend class="visually-hidden">Elige la categoría de tu negocio</legend>
                <div class="asx-opciones">
                    <?php foreach (Datos::categorias() as $i => $categoria): ?>
                        <label class="asx-opcion">
                            <input type="radio" name="categoria" value="<?= e($categoria['slug']) ?>"
                                   <?= $i === 0 ? 'checked' : '' ?> class="visually-hidden">
                            <img src="/img/categorias/<?= e($categoria['icono']) ?>.webp" alt=""
                                 aria-hidden="true" width="36" height="36" loading="lazy" decoding="async">
                            <span><?= e($categoria['nombre']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <div class="asx-bienvenida__acciones">
                <button class="btn btn-primary btn-lg" type="submit">Continuar</button>
            </div>
        </form>

        <details class="asx-bienvenida__vistazo">
            <summary>Ver los otros dos pasos</summary>

            <div class="row g-4 mt-1">
                <div class="col-md-6">
                    <div class="asx-panel h-100">
                        <p class="text-muted small mb-1">Paso 2 de 3</p>
                        <h2 class="asx-panel__titulo">¿En qué ciudad atiendes?</h2>
                        <p class="asx-panel__apoyo">Define en qué listado del directorio apareces.</p>

                        <label class="form-label" for="ciudad">Ciudad principal</label>
                        <select class="form-select" id="ciudad" name="ciudad">
                            <?php foreach (Datos::ciudades() as $ciudad): ?>
                                <option value="<?= e($ciudad['slug']) ?>"><?= e($ciudad['nombre']) ?>, <?= e($ciudad['estado']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="form-text">Después puedes agregar más ciudades de cobertura.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="asx-panel h-100">
                        <p class="text-muted small mb-1">Paso 3 de 3</p>
                        <h2 class="asx-panel__titulo">¿Qué quieres lograr?</h2>
                        <p class="asx-panel__apoyo">Decide qué botón y qué formulario lleva tu página.</p>

                        <div class="d-grid gap-2">
                            <?php
                            $objetivos = [
                                ['citas',         'Que agenden una cita',        'Formulario con fecha y hora preferida'],
                                ['cotizaciones',  'Que pidan cotización',        'Formulario con detalle de lo que necesitan'],
                                ['whatsapp',      'Que me escriban por WhatsApp','Botón grande de WhatsApp con mensaje listo'],
                                ['inscripciones', 'Que se inscriban',            'Formulario con programa y horario'],
                                ['reservas',      'Que reserven lugar',          'Formulario con fecha y número de personas'],
                            ];
                            ?>
                            <?php foreach ($objetivos as $i => $objetivo): ?>
                                <label class="asx-opcion asx-opcion--ancha">
                                    <input type="radio" name="objetivo" value="<?= e($objetivo[0]) ?>"
                                           <?= $i === 0 ? 'checked' : '' ?> class="visually-hidden">
                                    <span>
                                        <strong><?= e($objetivo[1]) ?></strong>
                                        <small class="d-block text-muted"><?= e($objetivo[2]) ?></small>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </details>
    </main>
</div>

<style>
.asx-bienvenida { min-height: 100vh; display: flex; flex-direction: column; background: #fff; }
.asx-bienvenida__cabeza {
    display: flex; justify-content: space-between; align-items: center;
    padding: 18px 24px; border-bottom: 1px solid var(--asx-linea);
}
.asx-bienvenida__cuerpo { flex: 1; padding: 40px 24px 60px; max-width: 900px; margin-inline: auto; width: 100%; }
.asx-bienvenida__forma { margin-top: 8px; }
.asx-bienvenida__acciones { display: flex; justify-content: center; margin-top: 30px; }
.asx-bienvenida__vistazo { margin-top: 40px; }
.asx-bienvenida__vistazo summary { cursor: pointer; color: var(--asx-suave); font-size: .9rem; text-align: center; }

.asx-opciones { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 10px; }
.asx-opcion {
    display: flex; align-items: center; gap: 10px;
    border: 2px solid var(--asx-linea); border-radius: 12px;
    padding: 12px; cursor: pointer; min-height: 66px;
    font-size: .88rem; font-weight: 600;
    background: #fff;
}
.asx-opcion:hover { border-color: var(--asx-acento); }
.asx-opcion:has(input:checked) { border-color: var(--asx-marca); background: var(--asx-marca-suave); }
.asx-opcion:has(input:focus-visible) { outline: 3px solid var(--asx-acento); outline-offset: 2px; }
.asx-opcion--ancha { min-height: 62px; font-weight: 400; }
</style>
