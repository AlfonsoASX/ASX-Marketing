<?php
/**
 * `/crear` · Landing de conversión a la que apunta el sello del plan gratis
 * (ciclo de crecimiento 1) y la lista de espera del Sprint 0 comercial.
 *
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use Asx\Datos;
use function Asx\e;
?>

<section class="heroe">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>
        <h1 class="heroe__titulo">Tu página publicada en menos de 12 minutos</h1>
        <p class="heroe__texto">
            Sin diseñador, sin programador y sin tarjeta. Contestas tres preguntas, corriges lo que no te
            guste y publicas. La mediana de nuestros usuarios es de doce minutos desde el registro.
        </p>
        <p>
            <a class="boton boton--grande" href="<?= e(ASX_CONTROL) ?>/registro?origen=crear">Empezar ahora, gratis</a>
        </p>
        <p style="margin-top:14px;font-size:.88rem;color:var(--muted)">
            Plan gratuito permanente · Sin tarjeta · Cancelas cuando quieras
        </p>
    </div>
</section>

<section class="seccion">
    <div class="contenedor">
        <h2 class="seccion__titulo">Los tres pasos</h2>

        <div class="rejilla-3">
            <article class="ficha">
                <span class="ficha__numero">1</span>
                <h3>Cuéntanos de tu negocio</h3>
                <p>Tu giro, tu ciudad y qué quieres lograr: citas, cotizaciones, inscripciones o mensajes por WhatsApp. Son tres preguntas, no un formulario de treinta campos.</p>
            </article>
            <article class="ficha">
                <span class="ficha__numero">2</span>
                <h3>Recibes la página armada</h3>
                <p>Con los textos ya escritos para tu giro, el formulario conectado, tu botón de WhatsApp y tu embudo de ventas listo. No empiezas de una hoja en blanco.</p>
            </article>
            <article class="ficha">
                <span class="ficha__numero">3</span>
                <h3>Corriges y publicas</h3>
                <p>Cambias lo que quieras desde la computadora o el celular. Al publicar, tu página aparece en asx.mx dentro de tu categoría y tu ciudad.</p>
            </article>
        </div>
    </div>
</section>

<section class="seccion seccion--suave">
    <div class="contenedor">
        <h2 class="seccion__titulo">Qué incluye tu página gratuita</h2>
        <p class="seccion__intro">El plan gratis no es una prueba: es un plan real que puedes usar para siempre.</p>

        <div class="rejilla-2">
            <article class="ficha">
                <h3>Formulario que no pierde leads</h3>
                <p>Cada envío crea el contacto, lo deduplica, abre una tarjeta en tu embudo y te avisa. Aunque la conexión se caiga a la mitad, no se duplica ni se pierde.</p>
            </article>
            <article class="ficha">
                <h3>Botón de WhatsApp con mensaje listo</h3>
                <p>El visitante toca y ya tiene escrito «Hola, los encontré en ASX y quiero información». Cada clic queda registrado en la ficha del contacto.</p>
            </article>
            <article class="ficha">
                <h3>Presencia en el directorio</h3>
                <p>Tu perfil en <code>/@tu-negocio</code> y tu presencia en tu categoría y tu ciudad, con la autoridad del dominio de tu lado desde el primer día.</p>
            </article>
            <article class="ficha">
                <h3>Estadísticas y mapa de calor</h3>
                <p>Cuántos entraron, de dónde, hasta dónde bajaron y en qué hicieron clic. No gráficas bonitas: dónde estorba tu página y qué cambiar.</p>
            </article>
        </div>

        <div class="aviso" style="margin-top:26px">
            <div>
                <strong>La primera publicación pasa por revisión.</strong>
                Revisamos a mano la primera página de cada negocio, en menos de 24 horas hábiles. Es lo
                que mantiene limpio el directorio para todos. Después publicas directo.
            </div>
        </div>
    </div>
</section>

<section class="seccion">
    <div class="contenedor">
        <h2 class="seccion__titulo">¿En qué categoría entra tu negocio?</h2>
        <p class="seccion__intro">Elige la tuya para ver quién está publicado ya y con quién compartirías listado.</p>

        <ul class="chips" style="margin-top:16px">
            <?php foreach (Datos::categorias() as $categoria): ?>
                <li><a class="chip" href="/<?= e($categoria['slug']) ?>"><?= e($categoria['nombre']) ?></a></li>
            <?php endforeach; ?>
        </ul>

        <p style="margin-top:30px">
            <a class="boton boton--grande" href="<?= e(ASX_CONTROL) ?>/registro?origen=crear-final">Crear mi página gratis</a>
        </p>
    </div>
</section>
