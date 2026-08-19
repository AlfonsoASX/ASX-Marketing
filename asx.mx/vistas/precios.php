<?php
/**
 * `/precios` · Planes públicos (sección 3.1).
 *
 * Los precios y límites viven en `core.plan` y se validan en servidor;
 * cambiarlos es un UPDATE, no un despliegue. Esta vista los presenta.
 *
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use function Asx\e;

$planes = [
    [
        'nombre'    => 'Gratis',
        'precio'    => '$0',
        'periodo'   => 'para siempre',
        'gancho'    => 'Un plan real, no una prueba disfrazada.',
        'destacado' => false,
        'boton'     => 'Empezar gratis',
        'incluye'   => ['1 página publicada (con sello «Hecho con ASX»)', '250 contactos', '1 usuario', '25 créditos de IA al mes', '10 ligas rastreadas activas', 'Mapa de clics y scroll (7 días)', 'Ayuda con IA'],
    ],
    [
        'nombre'    => 'Emprende',
        'precio'    => '$349',
        'periodo'   => 'MXN al mes',
        'gancho'    => 'Para el negocio que ya vive de su marketing.',
        'destacado' => true,
        'boton'     => 'Elegir Emprende',
        'incluye'   => ['5 páginas publicadas', '2,500 contactos', '3 usuarios', '250 créditos de IA al mes', 'Ligas rastreadas ilimitadas', 'Mapa de clics y scroll', 'Analítica 12 meses', 'Reportes PDF con marca ASX', 'Chat en horario hábil'],
    ],
    [
        'nombre'    => 'Crece',
        'precio'    => '$799',
        'periodo'   => 'MXN al mes',
        'gancho'    => 'Cuando el equipo comercial ya son varias personas.',
        'destacado' => false,
        'boton'     => 'Elegir Crece',
        'incluye'   => ['20 páginas publicadas', '10,000 contactos', '10 usuarios', '750 créditos de IA al mes', 'Todos los mapas de calor', 'Atención de formularios', '500 grabaciones de sesión al mes', 'Analítica 24 meses', 'Reportes con marca propia', 'Servidor MCP para agentes', 'Chat prioritario'],
    ],
    [
        'nombre'    => 'Agencia',
        'precio'    => '$1,599',
        'periodo'   => 'MXN al mes',
        'gancho'    => 'Varias marcas, datos y permisos que nunca se mezclan.',
        'destacado' => false,
        'boton'     => 'Elegir Agencia',
        'incluye'   => ['5 organizaciones incluidas (+$249 cada adicional)', '20 páginas por organización', '10,000 contactos por organización', '10 usuarios por organización', '750 créditos de IA por organización', 'Todos los mapas y grabaciones', 'Reportes en marca blanca', 'Servidor MCP para agentes', 'Chat prioritario y acompañamiento inicial'],
    ],
];

$preguntas = [
    ['pregunta' => '¿El plan gratis caduca?', 'respuesta' => 'No. Es permanentemente útil: una página real, CRM real y embudo real. No pedimos tarjeta para empezar y no lo apagamos a los 14 días.'],
    ['pregunta' => '¿Qué pasa si llego al límite de mi plan?', 'respuesta' => 'Nada se rompe y ningún lead se pierde. Se bloquea crear más de lo que ya llegaste al tope, pero todo lo publicado sigue funcionando y recibiendo contactos. Te avisamos al 80% del consumo.'],
    ['pregunta' => '¿Y si bajo de plan?', 'respuesta' => 'Conservas tus datos. Lo que exceda el nuevo plan queda en solo lectura; jamás borramos nada de forma automática.'],
    ['pregunta' => '¿Qué es un crédito de IA?', 'respuesta' => 'Una operación: reescribir un bloque, generar metadatos, mapear un CSV o redactar una respuesta. Generar una página completa cuesta 5 créditos y el análisis semanal de métricas cuesta 2. Si se agotan, la IA se desactiva con aviso y el resto del producto sigue igual.'],
    ['pregunta' => '¿Cómo puedo pagar?', 'respuesta' => 'Tarjeta, OXXO y SPEI, en pesos mexicanos. El pago anual equivale a dos meses gratis. Emitimos CFDI.'],
    ['pregunta' => '¿Hay contrato forzoso?', 'respuesta' => 'No. Cancelas cuando quieras desde tu panel y no cobramos penalización. Si cancelas, tus datos siguen exportables.'],
];
?>

<div class="encabezado-pagina">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>
        <h1>Precios en pesos, sin sorpresas</h1>
        <p class="seccion__intro" style="margin:10px 0 0">
            El stack equivalente afuera pasa de 150 dólares al mes, en dólares y con contrato anual.
            Aquí es una sola suscripción, en pesos, y puedes cancelar cuando quieras.
        </p>
    </div>
</div>

<section class="seccion">
    <div class="contenedor">
        <div class="planes">
            <?php foreach ($planes as $plan): ?>
                <article class="plan<?= $plan['destacado'] ? ' plan--destacado' : '' ?>">
                    <?php if ($plan['destacado']): ?>
                        <span class="etiqueta">Más elegido</span>
                    <?php endif; ?>
                    <h2 class="plan__nombre"><?= e($plan['nombre']) ?></h2>
                    <p class="plan__precio"><?= e($plan['precio']) ?></p>
                    <p class="plan__periodo"><?= e($plan['periodo']) ?></p>
                    <p style="color:var(--muted);font-size:.92rem"><?= e($plan['gancho']) ?></p>
                    <ul class="plan__lista">
                        <?php foreach ($plan['incluye'] as $item): ?>
                            <li><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="boton<?= $plan['destacado'] ? '' : ' boton--linea' ?> boton--bloque" style="margin-top:auto"
                       href="<?= e(ASX_CONTROL) ?>/registro?plan=<?= e(mb_strtolower($plan['nombre'])) ?>&origen=precios">
                        <?= e($plan['boton']) ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="aviso" style="margin-top:26px">
            <div>
                <strong>Pago anual = 2 meses gratis.</strong>
                Todos los precios llevan IVA incluido y se facturan en pesos mexicanos con CFDI.
            </div>
        </div>
    </div>
</section>

<section class="seccion seccion--suave">
    <div class="contenedor">
        <h2 class="seccion__titulo">Todo plan incluye</h2>
        <p class="seccion__intro">No hay funciones esenciales detrás de un muro de pago.</p>

        <div class="rejilla-3">
            <article class="ficha">
                <h3>Tu página en asx.mx</h3>
                <p>Publicada en el dominio del portal, con su autoridad de tu lado desde el primer día, y presente en tu categoría y tu ciudad.</p>
            </article>
            <article class="ficha">
                <h3>Contactos organizados</h3>
                <p>Cada visita, formulario y clic en WhatsApp aterriza en la línea de tiempo del contacto. Sin hojas de cálculo ni cuadernos.</p>
            </article>
            <article class="ficha">
                <h3>Embudo de ventas</h3>
                <p>Tablero con etapas, tarjetas y responsables. Ves en qué va cada prospecto sin preguntarle a nadie.</p>
            </article>
            <article class="ficha">
                <h3>Formulario y WhatsApp</h3>
                <p>Conectados desde el minuto uno. El lead llega, se deduplica y te avisa: no hay forma de perderlo.</p>
            </article>
            <article class="ficha">
                <h3>IA que hace, no sugiere</h3>
                <p>Los textos llegan escritos. Tú corriges lo que quieras. No escribes prompts ni configuras nada.</p>
            </article>
            <article class="ficha">
                <h3>Velocidad de verdad</h3>
                <p>Páginas compiladas a HTML estático que cargan en menos de dos segundos en 4G. Google lo nota y tus clientes también.</p>
            </article>
        </div>
    </div>
</section>

<section class="seccion">
    <div class="contenedor">
        <h2 class="seccion__titulo">Preguntas sobre los planes</h2>
        <div style="max-width:74ch;margin-top:20px">
            <?php foreach ($preguntas as $i => $pregunta): ?>
                <details class="pregunta"<?= $i === 0 ? ' open' : '' ?>>
                    <summary><?= e($pregunta['pregunta']) ?></summary>
                    <div class="pregunta__cuerpo"><?= e($pregunta['respuesta']) ?></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
