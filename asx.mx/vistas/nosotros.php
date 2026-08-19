<?php
/**
 * `/nosotros` · Qué es ASX. Landing de conversión del portal.
 *
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use function Asx\e;
?>

<section class="heroe">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>
        <h1 class="heroe__titulo">Somos el equipo de marketing que tu negocio no puede contratar</h1>
        <p class="heroe__texto">
            Las empresas mexicanas de 1 a 10 personas necesitan hacer marketing digital todos los días y
            casi nunca tienen a alguien de sistemas. ASX existe para eso: haces lo que haría un equipo de
            marketing, sin serlo y sin contratarlo.
        </p>
        <p>
            <a class="boton boton--grande" href="<?= e(ASX_CONTROL) ?>/registro?origen=nosotros">Crear mi página gratis</a>
            <a class="boton boton--linea boton--grande" href="/precios">Ver precios</a>
        </p>
    </div>
</section>

<section class="seccion">
    <div class="contenedor">
        <h2 class="seccion__titulo">Los cinco problemas que resolvemos</h2>
        <p class="seccion__intro">Ninguno es nuevo. Lo nuevo es atacarlos todos con una sola herramienta.</p>

        <div class="rejilla-2">
            <article class="ficha">
                <h3>Cinco suscripciones que no se hablan</h3>
                <p>Una herramienta para páginas, otra para el CRM, otra para formularios, otra para estadísticas, otra para mapas de calor. Cinco cobros y cero integración real. Aquí es una sola cosa, y todo aterriza en el mismo lugar: el contacto.</p>
            </article>
            <article class="ficha">
                <h3>Herramientas que asumen que sabes de sistemas</h3>
                <p>DNS, píxeles, UTM, scoring, webhooks. La PyME abandona en el primer campo que no entiende. En ASX no existe una sola palabra técnica en pantalla: no hay «endpoint», hay «conectar»; no hay «UTM», hay «liga rastreada».</p>
            </article>
            <article class="ficha">
                <h3>Precios en dólares con contrato anual</h3>
                <p>El stack equivalente supera los 150 dólares mensuales. Nosotros cobramos en pesos, desde $349 al mes, sin contrato forzoso y con un plan gratuito que es permanentemente útil.</p>
            </article>
            <article class="ficha">
                <h3>No saber qué pasó después de mandar el link</h3>
                <p>¿Lo abrió? ¿Leyó? ¿Hasta dónde llegó? Con las ligas rastreadas sabes quién abrió tu propuesta y cuándo, y te avisamos en el momento. «Luis abrió tu propuesta hace un minuto» cambia la conversación.</p>
            </article>
            <article class="ficha">
                <h3>Publicar donde nadie te encuentra</h3>
                <p>Un dominio nuevo tarda años en tener autoridad. Tu página vive en asx.mx y hereda la del portal desde el primer día, en tu categoría y en tu ciudad.</p>
            </article>
            <article class="ficha">
                <h3>La IA como una pestaña más</h3>
                <p>Aquí la inteligencia artificial ya viene hecha por dentro. No aprendes a usarla, no escribes prompts, no configuras nada: escribes «clínica dental en Mérida, quiero citas» y recibes la página armada con los textos escritos.</p>
            </article>
        </div>
    </div>
</section>

<section class="seccion seccion--suave">
    <div class="contenedor">
        <h2 class="seccion__titulo">Cómo pensamos el producto</h2>
        <p class="seccion__intro">Estos principios resuelven las discusiones de diseño antes de que empiecen.</p>

        <div class="rejilla-3">
            <article class="ficha"><h3>La plantilla primero</h3><p>Ninguna pantalla de creación arranca en blanco. El lienzo vacío es donde muere el entusiasmo.</p></article>
            <article class="ficha"><h3>Cero vocabulario técnico</h3><p>Si una palabra necesita explicación, no va en pantalla. Va la acción que el usuario quiere hacer.</p></article>
            <article class="ficha"><h3>La IA hace, no sugiere</h3><p>El texto llega escrito y tú lo corriges. El límite: nada se publica, envía, borra ni exporta sin tu confirmación.</p></article>
            <article class="ficha"><h3>Móvil de verdad</h3><p>Diseñamos primero en 390 píxeles. Editar tu página desde el celular es un caso soportado, no una degradación.</p></article>
            <article class="ficha"><h3>Un dato se captura una vez</h3><p>Tu WhatsApp se escribe una sola vez y aparece en todas tus páginas, en tu perfil y en tus respuestas.</p></article>
            <article class="ficha"><h3>Privacidad por defecto</h3><p>Nunca capturamos el contenido de los campos, ni contraseñas, ni datos de pago. El enmascarado no se puede desactivar.</p></article>
        </div>
    </div>
</section>

<section class="seccion">
    <div class="contenedor">
        <h2 class="seccion__titulo">Para quién es</h2>
        <div class="rejilla-3">
            <article class="ficha">
                <h3>Agencias pequeñas</h3>
                <p>Varias marcas con datos y permisos que nunca se mezclan. Manda a cada cliente su página con liga rastreada y enseña el mapa de calor en la junta.</p>
            </article>
            <article class="ficha">
                <h3>Consultorios y despachos</h3>
                <p>No haces marketing, haces citas. En diez minutos tienes una página bonita con tu WhatsApp, apareciendo en tu categoría y tu ciudad.</p>
            </article>
            <article class="ficha">
                <h3>Equipos de venta</h3>
                <p>Vives del seguimiento. Cuarenta prospectos en la cabeza y un cuaderno se vuelven un tablero donde la tarjeta se mueve sola cuando algo pasa.</p>
            </article>
        </div>

        <p style="margin-top:30px">
            <a class="boton boton--grande" href="<?= e(ASX_CONTROL) ?>/registro?origen=nosotros-final">Empezar gratis</a>
        </p>
    </div>
</section>
