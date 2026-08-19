<?php
/**
 * `/contacto` · Ruta estática reservada. Incluye el canal de reporte de
 * contenido que exige la moderación del portal (RF-176).
 *
 * @var array<string,mixed> $consulta
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use function Asx\e;

$reporte = trim((string) ($consulta['reporte'] ?? ''));
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>
        <h1>Contacto</h1>
        <p style="color:var(--muted);margin-top:6px">Respondemos en menos de un día hábil.</p>
    </div>
</div>

<div class="contenedor disposicion-perfil">
    <div class="tarjeta" data-caja-formulario>
        <?php if ($reporte !== ''): ?>
            <div class="aviso aviso--ambar" style="margin-bottom:20px">
                <div>
                    Estás reportando el perfil <strong><?= e($reporte) ?></strong>.
                    Cuéntanos qué encontraste y lo revisamos.
                </div>
            </div>
        <?php endif; ?>

        <h2>Escríbenos</h2>
        <p style="color:var(--muted);font-size:.94rem;margin-bottom:20px">
            Si ya tienes cuenta, el chat de soporte dentro de tu panel es más rápido.
        </p>

        <form class="formulario" action="/f" method="post" data-formulario-asx novalidate>
            <input type="hidden" name="formulario" value="contacto-portal">
            <input type="hidden" name="t0" value="">
            <input type="hidden" name="idempotencia" value="">
            <?php if ($reporte !== ''): ?>
                <input type="hidden" name="perfil_reportado" value="<?= e($reporte) ?>">
            <?php endif; ?>

            <div class="trampa" aria-hidden="true">
                <label for="sitio_web">No llenar</label>
                <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
            </div>

            <div class="campo-grupo">
                <label for="nombre">Nombre <span class="requerido" aria-hidden="true">*</span></label>
                <input class="campo" type="text" id="nombre" name="nombre" autocomplete="name" required aria-describedby="e-nombre">
                <p class="campo-error" id="e-nombre" data-error="nombre" role="alert"></p>
            </div>

            <div class="campo-grupo">
                <label for="correo">Correo <span class="requerido" aria-hidden="true">*</span></label>
                <input class="campo" type="email" id="correo" name="correo" autocomplete="email" required aria-describedby="e-correo">
                <p class="campo-error" id="e-correo" data-error="correo" role="alert"></p>
            </div>

            <div class="campo-grupo campo-grupo--completo">
                <label for="asunto">Motivo <span class="requerido" aria-hidden="true">*</span></label>
                <select class="selector" id="asunto" name="asunto" required>
                    <option value="">Elige una opción</option>
                    <option value="soporte"<?= $reporte === '' ? ' selected' : '' ?>>Soporte para mi negocio publicado</option>
                    <option value="reporte"<?= $reporte !== '' ? ' selected' : '' ?>>Reportar contenido de un perfil o página</option>
                    <option value="publicidad">Comprar espacio publicitario</option>
                    <option value="prensa">Prensa</option>
                    <option value="privacidad">Datos personales y derechos ARCO</option>
                    <option value="otro">Otro</option>
                </select>
            </div>

            <div class="campo-grupo campo-grupo--completo">
                <label for="mensaje">Mensaje <span class="requerido" aria-hidden="true">*</span></label>
                <textarea class="campo" id="mensaje" name="mensaje" required aria-describedby="e-mensaje"></textarea>
                <p class="campo-error" id="e-mensaje" data-error="mensaje" role="alert"></p>
            </div>

            <div class="consentimiento">
                <input type="checkbox" id="consentimiento" name="consentimiento" value="1" required>
                <label for="consentimiento">
                    Autorizo a ASX a usar mis datos para responder esta solicitud, conforme al
                    <a href="/privacidad">aviso de privacidad</a>.
                </label>
            </div>
            <p class="campo-error campo-grupo--completo" data-error="consentimiento" role="alert"></p>
            <p class="campo-error campo-grupo--completo" data-error="general" role="alert"></p>

            <div class="campo-grupo--completo">
                <button class="boton boton--bloque" type="submit">Enviar mensaje</button>
            </div>
        </form>

        <div class="l-gracias" data-gracias tabindex="-1" role="status" style="display:none;text-align:center;padding:22px 0">
            <h2>Mensaje recibido</h2>
            <p style="color:var(--muted);margin-top:8px" data-gracias-texto>Te respondemos en menos de un día hábil.</p>
        </div>
    </div>

    <aside class="aparte">
        <div class="tarjeta">
            <h2 style="font-size:1rem">Canales directos</h2>
            <dl class="lista-datos">
                <div><dt>Soporte</dt><dd><a href="mailto:soporte@asx.mx">soporte@asx.mx</a></dd></div>
                <div><dt>Ventas</dt><dd><a href="mailto:hola@asx.mx">hola@asx.mx</a></dd></div>
                <div><dt>Privacidad</dt><dd><a href="mailto:privacidad@asx.mx">privacidad@asx.mx</a></dd></div>
                <div><dt>Abuso</dt><dd><a href="mailto:abuso@asx.mx">abuso@asx.mx</a></dd></div>
            </dl>
        </div>

        <div class="tarjeta">
            <h2 style="font-size:1rem">Ya tengo cuenta</h2>
            <p style="color:var(--muted);font-size:.9rem;margin-bottom:14px">
                El chat de soporte dentro de tu panel es el canal más rápido y ya sabe qué plan tienes.
            </p>
            <a class="boton boton--linea boton--bloque" href="<?= e(ASX_CONTROL) ?>/entrar">Entrar a mi cuenta</a>
        </div>

        <div class="tarjeta">
            <h2 style="font-size:1rem">Criterios de retiro</h2>
            <p style="color:var(--muted);font-size:.9rem">
                Retiramos páginas con contenido ilegal, engañoso, adulto, promesas de resultados de salud,
                sin contacto verificable o duplicadas. Los reportes se revisan a mano.
            </p>
        </div>
    </aside>
</div>
