<?php
/**
 * `/privacidad/{negocio}` · Aviso de privacidad de un negocio publicado.
 *
 * Vive en ruta estática reservada, no como tercer segmento: así el contrato de
 * URLs de dos segmentos queda intacto (D-10).
 *
 * @var array<string,mixed> $negocio
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use function Asx\e;
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>
        <h1>Aviso de privacidad de <?= e($negocio['nombre']) ?></h1>
        <p style="color:var(--muted);margin-top:6px">
            <a href="/@<?= e($negocio['slug']) ?>">Ver perfil</a> · <?= e($negocio['ciudad_etiqueta']) ?>
        </p>
    </div>
</div>

<div class="contenedor disposicion-perfil">
    <div class="prosa">
        <div class="aviso" style="margin-bottom:24px">
            <div>
                <strong><?= e($negocio['nombre']) ?> es el responsable de tus datos.</strong>
                ASX solo provee la plataforma donde este negocio publica su página: actuamos como
                encargado y tratamos los datos por instrucción suya.
            </div>
        </div>

        <h2>Responsable</h2>
        <p>
            <strong><?= e($negocio['nombre']) ?></strong>, con domicilio
            <?= $negocio['direccion'] !== null ? 'en ' . e($negocio['direccion']) . ', ' : 'en ' ?><?= e($negocio['ciudad_etiqueta']) ?>,
            es responsable del tratamiento de los datos personales que recaba a través de su página
            publicada en ASX.
        </p>

        <h2>Qué datos recaba</h2>
        <p>
            Los que tú escribes en su formulario de contacto: típicamente nombre, teléfono o WhatsApp,
            correo y el detalle de tu solicitud. Ningún dato se obtiene de otra fuente.
        </p>

        <h2>Para qué los usa</h2>
        <ul>
            <li>Responder tu solicitud y darte seguimiento comercial.</li>
            <li>Agendar, cotizar o prestar el servicio que pediste.</li>
            <li>Cumplir obligaciones fiscales cuando haya una operación de por medio.</li>
        </ul>
        <p>
            Tus datos <strong>no se venden ni se transfieren</strong> a terceros con fines de mercadotecnia
            ajenos a este negocio.
        </p>

        <h2>Consentimiento</h2>
        <p>
            Al marcar la casilla del formulario autorizas expresamente a <?= e($negocio['nombre']) ?> a
            contactarte por los medios que proporcionaste. Ese consentimiento queda registrado con su
            texto exacto, su versión y la fecha, y puedes revocarlo cuando quieras.
        </p>

        <h2>Tus derechos ARCO</h2>
        <p>
            Puedes solicitar acceso, rectificación, cancelación u oposición al tratamiento de tus datos, y
            revocar tu consentimiento, escribiendo directamente a
            <?php if ($negocio['correo'] !== null): ?>
                <a href="mailto:<?= e($negocio['correo']) ?>"><?= e($negocio['correo']) ?></a>
            <?php else: ?>
                <?= e($negocio['nombre']) ?> por los medios de contacto de su perfil
            <?php endif; ?>.
        </p>
        <p>
            Si prefieres, puedes usar el <a href="/privacidad#arco">formulario general de ASX</a>: lo
            turnamos al negocio responsable y damos seguimiento hasta que se atienda.
        </p>

        <h2>Qué hace ASX con estos datos</h2>
        <p>
            Los almacena de forma aislada de los demás negocios de la plataforma, con seguridad por fila a
            nivel de base de datos. No los usa para fines propios, no los comparte con otros negocios y no
            los usa para entrenar modelos de inteligencia artificial. Los detalles técnicos están en el
            <a href="/privacidad">aviso de privacidad de la plataforma</a>.
        </p>
    </div>

    <aside class="aparte">
        <div class="tarjeta">
            <h2 style="font-size:1rem">Contacto del responsable</h2>
            <dl class="lista-datos">
                <div><dt>Negocio</dt><dd><?= e($negocio['nombre']) ?></dd></div>
                <?php if ($negocio['correo'] !== null): ?>
                    <div><dt>Correo</dt><dd><a href="mailto:<?= e($negocio['correo']) ?>"><?= e($negocio['correo']) ?></a></dd></div>
                <?php endif; ?>
                <?php if ($negocio['telefono'] !== null): ?>
                    <div><dt>Teléfono</dt><dd><a href="tel:<?= e(preg_replace('/\s+/', '', $negocio['telefono']) ?? '') ?>"><?= e($negocio['telefono']) ?></a></dd></div>
                <?php endif; ?>
                <div><dt>Ciudad</dt><dd><?= e($negocio['ciudad_etiqueta']) ?></dd></div>
            </dl>
        </div>

        <div class="tarjeta">
            <h2 style="font-size:1rem">¿Algo no está bien?</h2>
            <p style="color:var(--muted);font-size:.9rem;margin-bottom:14px">
                Si este negocio no atiende tu solicitud, repórtalo y nosotros intervenimos.
            </p>
            <a class="boton boton--linea boton--bloque" href="/contacto?reporte=<?= e($negocio['slug']) ?>">Reportar</a>
        </div>
    </aside>
</div>
