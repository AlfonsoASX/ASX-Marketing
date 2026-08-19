<?php
/**
 * Datos de contacto de la empresa (RF-041). El WhatsApp se valida y lleva
 * mensaje predefinido con variables.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Datos de contacto',
    'apoyo'        => 'Cómo te encuentra y te escribe la gente. Cambiar un dato aquí lo cambia en todas tus páginas de una vez.',
    'miga'         => [['texto' => 'Mi empresa', 'ruta' => '/empresa'], ['texto' => 'Contacto', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="submit" form="formaContactoEmpresa">Guardar</button>',
]); ?>

<?php $vista->parte('pestanas-empresa', ['activa' => 'contacto']); ?>

<form id="formaContactoEmpresa" method="post" action="/empresa/contacto" novalidate>
    <div class="asx-rejilla-2">
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Teléfonos y correo</h2>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="telEmpresa">Teléfono</label>
                    <input class="form-control" type="tel" id="telEmpresa" name="telefono" inputmode="tel" value="81 2345 6789">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="waEmpresa">WhatsApp</label>
                    <input class="form-control" type="tel" id="waEmpresa" name="whatsapp" inputmode="tel"
                           value="81 2345 6789" aria-describedby="waEstado">
                    <p class="mt-1 mb-0 small text-success" id="waEstado">Número verificado el 14 de agosto</p>
                </div>
                <div class="col-12">
                    <label class="form-label" for="mensajeWa">Mensaje con el que te escriben</label>
                    <input class="form-control" type="text" id="mensajeWa" name="mensaje_whatsapp"
                           value="Hola, los encontré en ASX y quiero información sobre {pagina}.">
                    <p class="form-text">
                        Puedes usar <code>{pagina}</code> y <code>{negocio}</code>: se sustituyen solos
                        según de dónde venga la persona.
                    </p>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="correoEmpresa">Correo</label>
                    <input class="form-control" type="email" id="correoEmpresa" name="correo" value="hola@agenciaenfoque.mx">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="sitioEmpresa">Sitio web</label>
                    <input class="form-control" type="url" id="sitioEmpresa" name="sitio" value="https://agenciaenfoque.mx">
                </div>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Dónde estás</h2>
            <p class="asx-panel__apoyo">Si atiendes solo a domicilio, deja la dirección vacía y marca la casilla.</p>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="direccion">Dirección</label>
                    <input class="form-control" type="text" id="direccion" name="direccion"
                           value="Av. Lázaro Cárdenas 2400, Del Valle">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="cp">Código postal</label>
                    <input class="form-control" type="text" id="cp" name="cp" inputmode="numeric" maxlength="5" value="66220">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="ciudadEmpresa">Ciudad</label>
                    <input class="form-control" type="text" id="ciudadEmpresa" name="ciudad" value="Monterrey, Nuevo León">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="soloDomicilio" name="solo_domicilio" value="1">
                        <label class="form-check-label" for="soloDomicilio">Atiendo solo a domicilio, sin local</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="asx-mapa-caja">Mapa · arrastra el marcador para ajustar la ubicación exacta</div>
                </div>
            </div>
        </div>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Horarios</h2>
        <p class="asx-panel__apoyo">Se muestran en tu perfil y le dicen a Google cuándo estás abierto.</p>

        <div class="asx-tabla-marco">
            <table class="table align-middle mb-0">
                <caption class="visually-hidden">Horario de atención por día de la semana</caption>
                <thead><tr><th scope="col">Día</th><th scope="col">Abre</th><th scope="col">Cierra</th><th scope="col">Cerrado</th></tr></thead>
                <tbody>
                    <?php foreach ($dias as $i => $dia): ?>
                        <?php $cerrado = $i === 6; ?>
                        <tr>
                            <th scope="row" class="fw-normal"><?= e($dia) ?></th>
                            <td>
                                <label class="visually-hidden" for="abre<?= $i ?>">Hora de apertura del <?= e($dia) ?></label>
                                <input class="form-control form-control-sm" type="time" id="abre<?= $i ?>"
                                       value="09:00" style="max-width:130px" <?= $cerrado ? 'disabled' : '' ?>>
                            </td>
                            <td>
                                <label class="visually-hidden" for="cierra<?= $i ?>">Hora de cierre del <?= e($dia) ?></label>
                                <input class="form-control form-control-sm" type="time" id="cierra<?= $i ?>"
                                       value="<?= $i === 5 ? '14:00' : '19:00' ?>" style="max-width:130px" <?= $cerrado ? 'disabled' : '' ?>>
                            </td>
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="cerrado<?= $i ?>" <?= $cerrado ? 'checked' : '' ?>>
                                    <label class="form-check-label visually-hidden" for="cerrado<?= $i ?>">Cerrado el <?= e($dia) ?></label>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Redes sociales</h2>
        <p class="asx-panel__apoyo">Solo las que uses de verdad. Un perfil abandonado resta credibilidad.</p>

        <div class="row g-3">
            <?php foreach (['Facebook' => 'https://facebook.com/agenciaenfoque', 'Instagram' => 'https://instagram.com/agenciaenfoque', 'TikTok' => '', 'LinkedIn' => '', 'YouTube' => '', 'X' => ''] as $red => $valor): ?>
                <div class="col-md-4">
                    <label class="form-label" for="red<?= e($red) ?>"><?= e($red) ?></label>
                    <input class="form-control" type="url" id="red<?= e($red) ?>" name="red_<?= e(strtolower($red)) ?>"
                           value="<?= e($valor) ?>" placeholder="https://">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</form>

<style>
.asx-mapa-caja {
    aspect-ratio: 21 / 9; border-radius: 12px; border: 1px solid var(--asx-linea);
    background: var(--asx-marca-suave); display: grid; place-items: center;
    color: var(--asx-suave); font-size: .88rem; text-align: center; padding: 16px;
}
</style>
