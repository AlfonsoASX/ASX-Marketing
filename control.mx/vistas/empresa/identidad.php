<?php
/**
 * Ficha de empresa · Identidad de marca (RF-040).
 *
 * Herencia: todo dato de esta ficha se inyecta en cada página nueva, con
 * sobrescritura por página sin alterar la base (RF-045). Un dato se captura una
 * vez (principio 6).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Identidad de tu marca',
    'apoyo'        => 'Esto se escribe una sola vez y aparece solo en todas tus páginas, en tu perfil del directorio y en tus respuestas automáticas.',
    'miga'         => [['texto' => 'Mi empresa', 'ruta' => '']],
    'tutorial'     => 'empresa',
    'acciones'     => '<a class="btn btn-outline-secondary" href="/empresa/vista-previa">Ver cómo se ve</a>'
                    . '<button class="btn btn-primary" type="submit" form="formaIdentidad">Guardar</button>',
]); ?>

<?php $vista->parte('pestanas-empresa', ['activa' => 'identidad']); ?>

<form id="formaIdentidad" method="post" action="/empresa" novalidate>
    <div class="asx-rejilla-app">
        <div>
            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Cómo se llama tu negocio</h2>
                <p class="asx-panel__apoyo">El nombre comercial es el que ve la gente; la razón social solo aparece en documentos.</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="comercial">Nombre comercial <span class="text-danger" aria-hidden="true">*</span></label>
                        <input class="form-control" type="text" id="comercial" name="comercial" required value="Agencia Enfoque">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="razon">Razón social</label>
                        <input class="form-control" type="text" id="razon" name="razon" value="Enfoque Digital SA de CV">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="rfc">RFC</label>
                        <input class="form-control" type="text" id="rfc" name="rfc" value="EDI210415AB1"
                               maxlength="13" style="text-transform:uppercase">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label" for="corta">Descripción corta</label>
                        <input class="form-control" type="text" id="corta" name="descripcion_corta"
                               data-contador="corta" data-minimo="60" data-maximo="160"
                               value="Marketing digital para PyMEs mexicanas: páginas que venden y seguimiento real.">
                        <p class="text-muted small mt-1 mb-0" data-contador-salida="corta"></p>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="larga">Descripción larga</label>
                        <textarea class="form-control" id="larga" name="descripcion" rows="4">Somos una agencia de cuatro personas en Monterrey. Trabajamos con negocios locales que necesitan resultados medibles, no reportes bonitos. Nos especializamos en páginas de captación, seguimiento comercial y campañas de WhatsApp.</textarea>
                        <p class="form-text">Aparece en tu perfil del directorio. Escribe como le hablarías a un cliente.</p>
                    </div>
                </div>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Colores y tipografía</h2>
                <p class="asx-panel__apoyo">
                    Se aplican a todas tus páginas al publicar. No escribes código: elegimos los tonos
                    derivados y verificamos que el contraste sea legible.
                </p>

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label" for="colorPrincipal">Color principal</label>
                        <input class="form-control form-control-color w-100" type="color" id="colorPrincipal" name="color" value="#14357E">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="colorBoton">Color de botones</label>
                        <input class="form-control form-control-color w-100" type="color" id="colorBoton" name="color_boton" value="#2F5FD0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="tipografia">Tipografía</label>
                        <select class="form-select" id="tipografia" name="tipografia">
                            <option>Figtree (recomendada)</option>
                            <option>Inter</option>
                            <option>Nunito</option>
                            <option>Source Sans</option>
                            <option>Playfair Display (para títulos elegantes)</option>
                        </select>
                    </div>
                </div>

                <div class="alert alert-success mt-3 mb-0 py-2 px-3" role="status">
                    <strong>Contraste verificado.</strong>
                    Tus colores cumplen 4.5:1 sobre fondo blanco, así que tus textos se leen bien también
                    a pleno sol en un celular.
                </div>
            </div>
        </div>

        <aside>
            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Logotipo</h2>
                <p class="asx-panel__apoyo">PNG o SVG con fondo transparente. Máximo 2 MB.</p>

                <div class="asx-subida-logo mb-3">
                    <img src="/img/logocontrol.png" alt="Logotipo actual de Agencia Enfoque" height="40">
                </div>
                <button class="btn btn-outline-secondary btn-sm w-100 mb-3" type="button">Cambiar logotipo</button>

                <h3 class="asx-panel__titulo" style="font-size:.92rem">Ícono cuadrado</h3>
                <p class="asx-panel__apoyo">Para el directorio y cuando comparten tu liga.</p>
                <button class="btn btn-outline-secondary btn-sm w-100" type="button">Subir ícono</button>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Dónde se usa esto</h2>
                <ul class="list-unstyled mb-0 small text-muted">
                    <li class="py-2 border-bottom">Tus 12 páginas publicadas</li>
                    <li class="py-2 border-bottom">Tu perfil en el directorio</li>
                    <li class="py-2 border-bottom">La vista previa al compartir por WhatsApp</li>
                    <li class="py-2 border-bottom">Tus reportes en PDF</li>
                    <li class="py-2">Los correos de aviso a tus leads</li>
                </ul>
            </div>

            <div class="asx-panel">
                <div class="alert alert-primary mb-0 py-2 px-3" role="note">
                    <strong>Al guardar, tus páginas no cambian solas.</strong>
                    Los colores nuevos entran cuando vuelvas a publicar cada página, para que nada se
                    modifique sin que tú lo veas primero.
                </div>
            </div>
        </aside>
    </div>
</form>

<style>
.asx-subida-logo {
    border: 2px dashed var(--asx-linea); border-radius: 12px;
    padding: 24px; display: grid; place-items: center;
    background: var(--asx-fondo); min-height: 96px;
}
</style>
