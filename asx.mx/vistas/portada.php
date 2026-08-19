<?php
/**
 * Portada del portal. Es la página con más presión de LCP del sitio: la
 * rejilla de categorías es el elemento más grande sobre el pliegue y por eso
 * sus estilos viven en el CSS crítico.
 *
 * @var \Asx\Vista $vista
 */

declare(strict_types=1);

use Asx\Datos;
use function Asx\e;
use function Asx\numero;

$categorias  = Datos::categoriasConNegocios();
$destacados  = array_slice(Datos::negocios(), 0, 6);
$banners     = Datos::banners('portada');
$totalCiudades = count(Datos::ciudades());
?>

<section class="heroe">
    <div class="contenedor">
        <h1 class="heroe__titulo">El negocio que buscas, con quien de verdad lo atiende</h1>
        <p class="heroe__texto">
            Cada negocio de ASX administra su propia página: sus servicios, sus precios, su horario y su
            WhatsApp. Nada de intermediarios, nada de comisiones, nada de teléfonos que ya no existen.
        </p>

        <form class="buscador" action="/buscar" method="get" role="search">
            <label class="oculto-visual" for="q">Buscar negocio, servicio o ciudad</label>
            <input class="buscador__campo" type="search" id="q" name="q"
                   placeholder="Dentista, plomero, taquiza, Mérida…"
                   autocomplete="off" enterkeyhint="search">
            <button class="boton" type="submit">Buscar</button>
        </form>

        <div class="cifras">
            <div class="cifra">
                <div class="cifra__valor"><?= count(Datos::categorias()) ?></div>
                <p class="cifra__texto">Categorías de negocio</p>
            </div>
            <div class="cifra">
                <div class="cifra__valor"><?= numero($totalCiudades) ?></div>
                <p class="cifra__texto">Ciudades cubiertas</p>
            </div>
            <div class="cifra">
                <div class="cifra__valor">$0</div>
                <p class="cifra__texto">Costo de publicar tu negocio</p>
            </div>
            <div class="cifra">
                <div class="cifra__valor">12 min</div>
                <p class="cifra__texto">De registrarte a estar publicado</p>
            </div>
        </div>
    </div>
</section>

<section class="seccion">
    <div class="contenedor">
        <h2 class="seccion__titulo">Explora por categoría</h2>
        <p class="seccion__intro">
            Elige el giro y luego tu ciudad. Cada listado muestra solo negocios con página publicada y
            contacto verificable.
        </p>

        <ul class="rejilla-cat">
            <?php foreach ($categorias as $i => $categoria): ?>
                <li>
                    <a class="cat" href="/<?= e($categoria['slug']) ?>">
                        <?php /* Las primeras seis entran al LCP: sin lazy y con prioridad alta. */ ?>
                        <img class="cat__icono"
                             src="/img/categorias/<?= e($categoria['icono']) ?>.webp"
                             alt=""
                             aria-hidden="true"
                             width="44" height="44"
                             decoding="async"
                             <?= $i < 6 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
                        <span>
                            <span class="cat__nombre"><?= e($categoria['nombre']) ?></span><br>
                            <span class="cat__meta"><?= $categoria['conteo'] ?> <?= $categoria['conteo'] === 1 ? 'negocio' : 'negocios' ?></span>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php if ($banners !== []): ?>
    <?php /* Sin banner no se reserva hueco: CLS 0 (RF-172). */ ?>
    <section class="seccion" style="padding-top:0">
        <div class="contenedor">
            <?php foreach ($banners as $banner): ?>
                <a class="banner" href="<?= e($banner['destino']) ?>" rel="nofollow">
                    <h2><?= e($banner['titulo']) ?></h2>
                    <p><?= e($banner['texto']) ?></p>
                    <span class="boton"><?= e($banner['boton']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section class="seccion seccion--suave">
    <div class="contenedor">
        <h2 class="seccion__titulo">Negocios publicados recientemente</h2>
        <p class="seccion__intro">Los últimos en abrir su página en ASX.</p>

        <div class="rejilla-negocios">
            <?php foreach ($destacados as $negocio): ?>
                <?php $vista->parte('tarjeta-negocio', ['negocio' => $negocio]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="seccion">
    <div class="contenedor">
        <h2 class="seccion__titulo">¿Tienes un negocio?</h2>
        <p class="seccion__intro">
            Publica gratis y para siempre. No es una prueba de 14 días: es un plan gratuito real con
            página, formulario de contacto y WhatsApp incluidos.
        </p>

        <div class="rejilla-3">
            <article class="ficha">
                <span class="ficha__numero">1</span>
                <h3>Contestas tres preguntas</h3>
                <p>Tu giro, tu ciudad y qué quieres lograr. Con eso armamos tu página completa, con los textos ya escritos.</p>
            </article>
            <article class="ficha">
                <span class="ficha__numero">2</span>
                <h3>Corriges lo que quieras</h3>
                <p>Cambias textos, precios y fotos desde el celular. Sin código, sin plantillas en blanco y sin curva técnica.</p>
            </article>
            <article class="ficha">
                <span class="ficha__numero">3</span>
                <h3>Publicas y te encuentran</h3>
                <p>Tu página vive en asx.mx y aparece en tu categoría y tu ciudad, con la autoridad del dominio de tu lado.</p>
            </article>
        </div>

        <p style="margin-top:26px">
            <a class="boton boton--grande" href="<?= e(ASX_CONTROL) ?>/registro?origen=portada">Crear mi página gratis</a>
            <a class="boton boton--linea boton--grande" href="/precios">Ver precios</a>
        </p>
    </div>
</section>

<section class="seccion seccion--suave">
    <div class="contenedor">
        <h2 class="seccion__titulo">Preguntas frecuentes</h2>
        <div style="max-width:74ch;margin-top:20px">
            <?php foreach (Datos::preguntasPortal() as $i => $pregunta): ?>
                <details class="pregunta"<?= $i === 0 ? ' open' : '' ?>>
                    <summary><?= e($pregunta['pregunta']) ?></summary>
                    <div class="pregunta__cuerpo"><?= e($pregunta['respuesta']) ?></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
