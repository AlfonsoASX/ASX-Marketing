<?php
/**
 * `/terminos` · Términos y condiciones. Ruta estática reservada.
 *
 * Incluye el contrato de encargo de datos que exige RNF-031. El texto
 * definitivo requiere revisión legal antes de producción (P-5).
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
        <h1>Términos y condiciones</h1>
        <p style="color:var(--muted);margin-top:6px">Versión 1.0 · Vigente desde el <?= e(date('d/m/Y')) ?></p>
    </div>
</div>

<div class="contenedor" style="padding:32px 20px 48px">
    <div class="prosa">
        <h2>1. Qué es este servicio</h2>
        <p>
            ASX es una plataforma que permite a un negocio crear, publicar y medir páginas de contenido
            comercial, administrar sus contactos y dar seguimiento a sus oportunidades de venta. Las
            páginas publicadas se sirven bajo el dominio <code>asx.mx</code>.
        </p>

        <h2>2. Quién puede usarlo</h2>
        <p>
            Cualquier persona mayor de edad con capacidad legal, actuando por sí misma o en representación
            de una persona moral. Al crear una cuenta declaras tener facultades para obligar al negocio
            que registras.
        </p>

        <h2>3. Tu cuenta</h2>
        <ul>
            <li>Eres responsable de la confidencialidad de tus credenciales y de la actividad de tu cuenta.</li>
            <li>Un usuario puede pertenecer a varias organizaciones; los datos de cada una permanecen aislados.</li>
            <li>Los roles determinan qué puede hacer cada persona del equipo. La facturación es exclusiva del Propietario.</li>
        </ul>

        <h2>4. Contenido que publicas</h2>
        <p>
            El contenido de tus páginas es tuyo y sigue siendo tuyo. Nos otorgas la licencia estrictamente
            necesaria para almacenarlo, compilarlo, servirlo en <code>asx.mx</code> y mostrarlo en los
            listados del directorio.
        </p>
        <p><strong>No se permite publicar:</strong></p>
        <ul>
            <li>Contenido ilegal, o que infrinja derechos de terceros.</li>
            <li>Contenido engañoso sobre el precio, el alcance o la naturaleza de lo que ofreces.</li>
            <li>Contenido adulto o dirigido a menores de forma inapropiada.</li>
            <li>Promesas de resultados de salud o curación.</li>
            <li>Páginas sin un medio de contacto verificable.</li>
            <li>Páginas duplicadas creadas para ocupar más espacio en los listados.</li>
        </ul>

        <h2>5. Moderación</h2>
        <p>
            La primera página que publica cada organización pasa por revisión humana, con un objetivo de
            respuesta menor a 24 horas hábiles. Mientras tanto la página funciona pero no es indexable por
            buscadores. Después publicas de forma directa, con revisión posterior por muestreo.
        </p>
        <p>
            Podemos retirar contenido que incumpla estas reglas, informándote el motivo. Contra ese retiro
            puedes responder por el canal de contacto.
        </p>

        <h2>6. Direcciones y slugs</h2>
        <ul>
            <li>Las direcciones se asignan por orden de llegada y no se reservan sin publicar.</li>
            <li>Existe una lista de palabras reservadas que ninguna cuenta puede ocupar.</li>
            <li>Si cambias la dirección de una página publicada, la anterior redirige de forma permanente a la nueva.</li>
            <li>Si cancelas, tu dirección queda reservada para ti durante 180 días.</li>
        </ul>

        <h2>7. Planes, pagos y facturación</h2>
        <ul>
            <li>Los precios están en pesos mexicanos con IVA incluido. El cobro anual equivale a dos meses gratis.</li>
            <li>Los límites de cada plan se verifican en servidor. Al llegar a un límite se bloquea crear más, pero nada de lo publicado deja de funcionar ni se pierde ningún contacto.</li>
            <li>Bajar de plan conserva tus datos: lo excedente queda en solo lectura y jamás se borra automáticamente.</li>
            <li>Puedes cancelar en cualquier momento desde tu panel, sin penalización.</li>
            <li>Emitimos CFDI a solicitud, con los datos fiscales que registres.</li>
        </ul>

        <h2>8. Créditos de inteligencia artificial</h2>
        <p>
            Cada plan incluye una cuota mensual de créditos. Una operación simple consume un crédito;
            generar una página completa consume cinco. Los créditos no se acumulan de un mes a otro. Si se
            agotan, las funciones de IA se desactivan con aviso y el resto del producto sigue funcionando
            con normalidad.
        </p>
        <p>
            Toda salida de IA es editable y queda marcada como generada hasta que la confirmas. Nada se
            publica, envía, borra ni exporta sin tu confirmación explícita o una regla que tú autorizaste
            antes.
        </p>

        <h2>9. Datos personales: contrato de encargo</h2>
        <p>
            Respecto de los datos personales que recabas de tus propios prospectos y clientes,
            <strong>tú eres el responsable y ASX es el encargado</strong> en términos de la Ley Federal de
            Protección de Datos Personales en Posesión de los Particulares. En consecuencia, ASX:
        </p>
        <ul>
            <li>Trata esos datos únicamente conforme a tus instrucciones.</li>
            <li>No los usa para fines propios ni los transfiere a terceros sin tu instrucción.</li>
            <li>No los usa para entrenar modelos de inteligencia artificial.</li>
            <li>Aplica medidas de seguridad y aislamiento por organización.</li>
            <li>Te asiste en la atención de solicitudes ARCO de los titulares.</li>
            <li>Suprime o devuelve los datos al terminar la relación, según lo que solicites.</li>
        </ul>
        <p>Es tu obligación publicar un aviso de privacidad propio y recabar el consentimiento de los titulares.</p>

        <h2>10. Disponibilidad</h2>
        <p>
            Nuestro objetivo es 99.9% de disponibilidad mensual para el portal público y 99.5% para la
            aplicación, excluyendo el mantenimiento anunciado con anticipación. Las páginas publicadas se
            sirven como archivos estáticos, por lo que siguen disponibles aunque la base de datos no lo
            esté.
        </p>

        <h2>11. Suspensión y terminación</h2>
        <p>
            Podemos suspender una cuenta por incumplimiento grave o reiterado de estos términos, por falta
            de pago o por uso que ponga en riesgo la plataforma. Al suspenderse, las páginas publicadas
            responden como retiradas de forma permanente, salen del sitemap y el contenido se conserva 90
            días para que puedas exportarlo.
        </p>

        <h2>12. Límite de responsabilidad</h2>
        <p>
            El servicio se ofrece tal cual. No garantizamos resultados comerciales concretos, posiciones en
            buscadores ni volumen de contactos. Nuestra responsabilidad máxima se limita al monto que hayas
            pagado en los tres meses anteriores al hecho que la origine.
        </p>

        <h2>13. Cambios</h2>
        <p>
            Podemos modificar estos términos. Los cambios sustanciales se avisan en el portal y por correo
            con al menos 15 días de anticipación. Seguir usando el servicio implica aceptarlos.
        </p>

        <h2>14. Ley aplicable</h2>
        <p>
            Estos términos se rigen por las leyes de los Estados Unidos Mexicanos. Para cualquier
            controversia, las partes se someten a los tribunales competentes de la Ciudad de México,
            renunciando a cualquier otro fuero.
        </p>

        <h2>15. Contacto</h2>
        <p>Dudas sobre estos términos: <a href="mailto:legal@asx.mx">legal@asx.mx</a>.</p>
    </div>
</div>
