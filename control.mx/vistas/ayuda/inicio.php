<?php
/**
 * Ayuda con buscador y respuesta de IA sobre la documentación, con enlace a la
 * pantalla correcta (RF-214).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$temas = [
    ['titulo' => 'Empezar',            'articulos' => ['Cómo publicar tu primera página', 'Los tres pasos del arranque', 'Qué es el plan gratis', 'Cómo funciona el directorio']],
    ['titulo' => 'Páginas',            'articulos' => ['Crear una página con IA', 'Mover y ocultar bloques', 'Qué revisar antes de publicar', 'Cambiar la dirección sin perder Google', 'Volver a una versión anterior']],
    ['titulo' => 'Contactos',          'articulos' => ['Importar desde Excel', 'Fusionar duplicados', 'Leer la línea de tiempo', 'Qué es el puntaje', 'Consentimiento y datos personales']],
    ['titulo' => 'Embudo',             'articulos' => ['Mover tarjetas', 'Configurar tus etapas', 'Reglas que mueven solas', 'Motivos de pérdida']],
    ['titulo' => 'Ligas rastreadas',   'articulos' => ['Tu primera liga', 'Generar por lote', 'Por qué WhatsApp no cuenta como apertura', 'Revocar una liga']],
    ['titulo' => 'Estadísticas',       'articulos' => ['Leer tu panel', 'Qué te dice un mapa de calor', 'Atención de formularios', 'El resumen semanal']],
    ['titulo' => 'Plan y pagos',       'articulos' => ['Límites de cada plan', 'Créditos de IA', 'Facturación y CFDI', 'Cancelar la suscripción']],
    ['titulo' => 'Equipo',             'articulos' => ['Invitar personas', 'Qué puede hacer cada rol', 'Varias organizaciones', 'La bitácora']],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Ayuda',
    'apoyo'        => 'Pregunta lo que necesites en tus palabras. Si no encuentras la respuesta, escríbenos.',
    'miga'         => [['texto' => 'Ayuda', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-outline-secondary" href="/ayuda/tutoriales">Tutoriales</a>'
                    . '<a class="btn btn-primary" href="' . e(CTRL_PORTAL) . '/contacto">Escribirnos</a>',
]); ?>

<div class="asx-panel">
    <form class="d-flex gap-2 flex-wrap" role="search" action="/ayuda" method="get">
        <div class="flex-grow-1" style="min-width:260px">
            <label class="visually-hidden" for="ayudaBuscar">Qué necesitas saber</label>
            <input class="form-control form-control-lg" type="search" id="ayudaBuscar" name="q"
                   placeholder="¿Cómo cambio la dirección de mi página sin perder Google?">
        </div>
        <button class="btn btn-primary btn-lg" type="submit">Preguntar</button>
    </form>
    <p class="form-text mt-2 mb-0">
        Te respondemos con base en la documentación y te llevamos a la pantalla correcta.
    </p>
</div>

<div class="asx-rejilla-3">
    <?php foreach ($temas as $tema): ?>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo"><?= e($tema['titulo']) ?></h2>
            <ul class="list-unstyled mb-0">
                <?php foreach ($tema['articulos'] as $articulo): ?>
                    <li class="py-2 border-bottom">
                        <a href="#" style="font-size:.9rem"><?= e($articulo) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</div>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="asx-panel__titulo">¿No encontraste lo que buscabas?</h2>
            <p class="asx-panel__apoyo mb-0">
                Tu plan incluye chat prioritario. Respondemos en menos de 2 horas en horario hábil.
            </p>
        </div>
        <button class="btn btn-primary" type="button">Abrir el chat</button>
    </div>
</div>
