<?php
/**
 * `/privacidad` · Aviso de privacidad de la plataforma y formulario público de
 * derechos ARCO que notifica al cliente responsable (RNF-030).
 *
 * Relación de datos: el cliente es responsable, ASX es encargado (RNF-031).
 * El texto definitivo requiere revisión legal antes de producción (P-5).
 *
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use function Asx\e;
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>
        <h1>Aviso de privacidad</h1>
        <p style="color:var(--muted);margin-top:6px">
            Versión 1.0 · Vigente desde el <?= e(date('d/m/Y')) ?>
        </p>
    </div>
</div>

<div class="contenedor disposicion-perfil">
    <div class="prosa">
        <div class="aviso" style="margin-bottom:24px">
            <div>
                <strong>Lo esencial en tres líneas.</strong>
                No usamos cookies propias de seguimiento. No capturamos lo que escribes en los formularios
                de otros negocios. Y cuando llenas el formulario de un negocio publicado en ASX, el
                responsable de tus datos es ese negocio, no nosotros.
            </div>
        </div>

        <h2>1. Quién trata tus datos</h2>
        <p>
            <strong>ASX</strong>, con domicilio en México, es responsable del tratamiento de los datos que
            recabamos directamente en este portal: los del formulario de contacto y los de las cuentas de
            los negocios que usan la plataforma.
        </p>
        <p>
            Cuando llenas el formulario de la página de un negocio publicado en ASX, ese negocio es el
            <strong>responsable</strong> de tus datos y ASX actúa únicamente como <strong>encargado</strong>:
            los almacenamos y procesamos por instrucción suya, y no los usamos para fines propios. Cada
            negocio publica su propio aviso en <code>/privacidad/{su-negocio}</code>.
        </p>

        <h2>2. Qué datos recabamos</h2>
        <ul>
            <li><strong>Datos de identificación y contacto:</strong> nombre, correo, teléfono y los campos que tú decidas escribir en un formulario.</li>
            <li><strong>Datos de navegación:</strong> páginas vistas, profundidad de desplazamiento, clics sobre botones y enlaces, dispositivo, navegador y ciudad aproximada.</li>
            <li><strong>Datos de cuenta</strong> (solo para negocios registrados): datos fiscales, de facturación y del equipo de trabajo.</li>
        </ul>

        <h2>3. Qué NO recabamos nunca</h2>
        <p>Estas exclusiones son parte del diseño del producto, no una política revisable:</p>
        <ul>
            <li>El <strong>contenido</strong> de lo que escribes en los campos de un formulario mientras lo llenas. Medimos que interactuaste, no qué escribiste.</li>
            <li>Pulsaciones de teclado, portapapeles ni contenido de elementos marcados como privados.</li>
            <li>Contraseñas, datos completos de tarjeta ni datos personales sensibles en formularios genéricos.</li>
            <li>En las grabaciones de sesión, los campos van <strong>enmascarados en tu navegador antes de enviarse</strong>, y esa opción no se puede desactivar.</li>
        </ul>

        <h2>4. Cookies y medición</h2>
        <p>
            <strong>ASX no instala cookies propias de seguimiento.</strong> Para distinguir una visita de
            otra usamos un identificador de sesión de primera parte que vive 30 minutos en el
            almacenamiento de sesión de tu navegador y desaparece al cerrar la pestaña.
        </p>
        <p>
            Solo verás un banner de consentimiento en las páginas donde el negocio activó píxeles de
            terceros (por ejemplo, Meta o Google Analytics). Si no hay píxeles, no hay banner.
        </p>
        <p>Respetamos la señal <strong>Do Not Track</strong>: si tu navegador la envía, solo contamos la visita de forma agregada y anónima.</p>

        <h2>5. Para qué usamos tus datos</h2>
        <ul>
            <li>Responder tu solicitud y darte seguimiento comercial cuando lo autorizaste.</li>
            <li>Operar, mantener y mejorar la plataforma.</li>
            <li>Cumplir obligaciones fiscales y legales.</li>
            <li>Detectar y prevenir abuso, spam y fraude.</li>
        </ul>
        <p><strong>Tus datos no se usan para entrenar modelos de inteligencia artificial</strong>, y nuestro proveedor de IA opera bajo acuerdo empresarial de no retención.</p>

        <h2>6. Cuánto tiempo los conservamos</h2>
        <ul>
            <li><strong>Eventos de navegación en crudo:</strong> 30 días. Después solo quedan agregados anónimos.</li>
            <li><strong>Métricas agregadas:</strong> hasta 24 meses según el plan del negocio.</li>
            <li><strong>Grabaciones de sesión:</strong> 30 días o el límite del plan, lo que ocurra primero.</li>
            <li><strong>Datos de contacto:</strong> mientras exista la relación con el negocio responsable.</li>
            <li><strong>Bitácora de accesos:</strong> 12 meses.</li>
        </ul>

        <h2>7. Con quién los compartimos</h2>
        <p>
            No vendemos datos personales. Los compartimos únicamente con proveedores necesarios para
            operar: infraestructura de base de datos y almacenamiento, correo transaccional, pasarela de
            pago y el proveedor de IA, todos bajo contrato de tratamiento. También cuando una autoridad
            competente lo requiera conforme a la ley.
        </p>

        <h2 id="arco">8. Tus derechos ARCO</h2>
        <p>
            Puedes solicitar el <strong>Acceso</strong> a tus datos, su <strong>Rectificación</strong>, su
            <strong>Cancelación</strong> y <strong>Oponerte</strong> a su tratamiento, además de revocar
            tu consentimiento en cualquier momento.
        </p>
        <p>
            Si tus datos los recabó un negocio publicado en ASX, dirige tu solicitud a ese negocio desde
            su aviso. Si prefieres, usa el formulario de aquí abajo y nosotros la turnamos al responsable
            y le damos seguimiento.
        </p>
        <p>La solicitud de baja («no contactar») se hace efectiva en menos de cinco segundos.</p>

        <h2>9. Seguridad</h2>
        <p>
            Todo el tráfico va cifrado con HTTPS. Los datos de cada organización están aislados a nivel de
            base de datos con seguridad por fila, y ese aislamiento se prueba de forma automática en cada
            integración. Las direcciones IP se truncan y se convierten a hash una vez obtenida la ciudad
            aproximada.
        </p>

        <h2>10. Cambios a este aviso</h2>
        <p>
            Cada versión de este aviso queda registrada con su fecha. Cuando cambie de forma sustancial lo
            informamos en el portal y, si tienes cuenta, por correo.
        </p>

        <h2>11. Contacto</h2>
        <p>
            Dudas sobre este aviso o sobre el tratamiento de tus datos:
            <a href="mailto:privacidad@asx.mx">privacidad@asx.mx</a>.
        </p>
    </div>

    <aside class="aparte">
        <div class="tarjeta" data-caja-formulario>
            <h2 style="font-size:1.05rem">Solicitud de derechos ARCO</h2>
            <p style="color:var(--muted);font-size:.9rem;margin-bottom:18px">
                La turnamos al negocio responsable y te confirmamos por correo.
            </p>

            <form action="/f" method="post" data-formulario-asx novalidate style="display:grid;gap:14px">
                <input type="hidden" name="formulario" value="arco">
                <input type="hidden" name="t0" value="">
                <input type="hidden" name="idempotencia" value="">

                <div class="trampa" aria-hidden="true">
                    <label for="sitio_web_arco">No llenar</label>
                    <input type="text" id="sitio_web_arco" name="sitio_web" tabindex="-1" autocomplete="off">
                </div>

                <div class="campo-grupo">
                    <label for="arco-nombre">Nombre completo <span class="requerido" aria-hidden="true">*</span></label>
                    <input class="campo" type="text" id="arco-nombre" name="nombre" autocomplete="name" required aria-describedby="e-arco-nombre">
                    <p class="campo-error" id="e-arco-nombre" data-error="nombre" role="alert"></p>
                </div>

                <div class="campo-grupo">
                    <label for="arco-correo">Correo <span class="requerido" aria-hidden="true">*</span></label>
                    <input class="campo" type="email" id="arco-correo" name="correo" autocomplete="email" required aria-describedby="e-arco-correo">
                    <p class="campo-error" id="e-arco-correo" data-error="correo" role="alert"></p>
                </div>

                <div class="campo-grupo">
                    <label for="arco-derecho">Qué quieres ejercer <span class="requerido" aria-hidden="true">*</span></label>
                    <select class="selector" id="arco-derecho" name="derecho" required>
                        <option value="">Elige una opción</option>
                        <option value="acceso">Acceso: saber qué datos míos tienen</option>
                        <option value="rectificacion">Rectificación: corregir un dato</option>
                        <option value="cancelacion">Cancelación: eliminar mis datos</option>
                        <option value="oposicion">Oposición: dejar de tratarlos</option>
                        <option value="revocacion">Revocar mi consentimiento</option>
                        <option value="baja">No contactar nunca más</option>
                    </select>
                </div>

                <div class="campo-grupo">
                    <label for="arco-negocio">Negocio involucrado</label>
                    <input class="campo" type="text" id="arco-negocio" name="negocio" placeholder="Nombre o dirección de la página">
                    <p class="campo-ayuda">Si no lo recuerdas, déjalo vacío y lo buscamos.</p>
                </div>

                <div class="consentimiento">
                    <input type="checkbox" id="arco-consentimiento" name="consentimiento" value="1" required>
                    <label for="arco-consentimiento">Autorizo el uso de estos datos para atender mi solicitud.</label>
                </div>
                <p class="campo-error" data-error="consentimiento" role="alert"></p>
                <p class="campo-error" data-error="general" role="alert"></p>

                <button class="boton boton--bloque" type="submit">Enviar solicitud</button>
            </form>

            <div class="l-gracias" data-gracias tabindex="-1" role="status" style="display:none;text-align:center;padding:16px 0">
                <h3>Solicitud recibida</h3>
                <p style="color:var(--muted);margin-top:8px" data-gracias-texto>Te confirmamos por correo en menos de un día hábil.</p>
            </div>
        </div>
    </aside>
</div>
