<?php
/**
 * Contenedores de scripts: píxeles por IDENTIFICADOR, nunca código libre
 * (RF-043). El script libre requiere revisión de un Administrador ASX y lista
 * de dominios permitidos.
 *
 * Cero vocabulario técnico en pantalla (principio 2): aquí no dice «píxel» ni
 * «tag manager» sin explicarlo en español.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;

$contenedores = [
    ['clave' => 'meta',   'nombre' => 'Meta (Facebook e Instagram)', 'ayuda' => 'Para medir tus anuncios de Facebook e Instagram.', 'formato' => '15 o 16 dígitos', 'valor' => '412876553214098'],
    ['clave' => 'ga4',    'nombre' => 'Google Analytics',            'ayuda' => 'Para ver tus visitas también en Google Analytics.', 'formato' => 'Empieza con G-',   'valor' => 'G-4XKD82PQRT'],
    ['clave' => 'gtm',    'nombre' => 'Google Tag Manager',          'ayuda' => 'Si tu agencia administra tus mediciones desde ahí.', 'formato' => 'Empieza con GTM-', 'valor' => ''],
    ['clave' => 'ads',    'nombre' => 'Google Ads',                  'ayuda' => 'Para medir conversiones de tus anuncios de Google.', 'formato' => 'Empieza con AW-',  'valor' => 'AW-1029384756'],
    ['clave' => 'tiktok', 'nombre' => 'TikTok',                      'ayuda' => 'Para medir tus anuncios de TikTok.',                'formato' => '20 caracteres',    'valor' => ''],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Mediciones de terceros',
    'apoyo'        => 'Si anuncias en Facebook o Google, pega aquí tu identificador y lo conectamos en todas tus páginas. No necesitas pegar código.',
    'miga'         => [['texto' => 'Mi empresa', 'ruta' => '/empresa'], ['texto' => 'Píxeles', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="submit" form="formaScripts">Guardar</button>',
]); ?>

<?php $vista->parte('pestanas-empresa', ['activa' => 'scripts']); ?>

<form id="formaScripts" method="post" action="/empresa/scripts" novalidate>
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Tus identificadores</h2>
        <p class="asx-panel__apoyo">
            Solo el identificador, no el código completo. Nosotros lo cargamos de forma diferida para que
            tus páginas no se hagan lentas.
        </p>

        <?php foreach ($contenedores as $c): ?>
            <div class="row g-3 align-items-start py-3 border-bottom">
                <div class="col-md-5">
                    <label class="form-label mb-1" for="c<?= e($c['clave']) ?>"><?= e($c['nombre']) ?></label>
                    <p class="text-muted small mb-0"><?= e($c['ayuda']) ?></p>
                </div>
                <div class="col-md-5">
                    <input class="form-control" type="text" id="c<?= e($c['clave']) ?>" name="<?= e($c['clave']) ?>"
                           value="<?= e($c['valor']) ?>" placeholder="<?= e($c['formato']) ?>"
                           aria-describedby="f<?= e($c['clave']) ?>">
                    <p class="form-text mb-0" id="f<?= e($c['clave']) ?>"><?= e($c['formato']) ?></p>
                </div>
                <div class="col-md-2 text-md-end">
                    <?php if ($c['valor'] !== ''): ?>
                        <span class="asx-etiqueta asx-etiqueta--verde">Conectado</span>
                    <?php else: ?>
                        <span class="asx-etiqueta asx-etiqueta--gris">Sin conectar</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Aviso de cookies</h2>
        <p class="asx-panel__apoyo">
            ASX no usa cookies propias de seguimiento, así que normalmente no necesitas banner. Pero al
            activar una medición de terceros, la ley sí lo exige.
        </p>

        <div class="alert alert-warning mb-0" role="status">
            <strong>Tienes 2 mediciones activas.</strong>
            Por eso mostramos automáticamente el aviso de cookies en tus páginas publicadas.
            Si desconectas las dos, el banner desaparece solo.
        </div>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Código a la medida</h2>
        <p class="asx-panel__apoyo">
            Para casos que no cubre la lista de arriba. Pasa por revisión de nuestro equipo antes de
            activarse, y solo puede llamar a dominios de la lista aprobada.
        </p>

        <label class="form-label" for="codigoLibre">Código</label>
        <textarea class="form-control font-monospace" id="codigoLibre" name="codigo_libre" rows="5"
                  placeholder="Pega aquí el código que te dieron" style="font-size:.85rem"></textarea>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
            <p class="text-muted small mb-0">Revisión en menos de 24 horas hábiles.</p>
            <button class="btn btn-outline-secondary" type="button">Enviar a revisión</button>
        </div>
    </div>

    <div class="asx-nota-privacidad">
        <span aria-hidden="true">🔒</span>
        <div>
            <strong>Estos códigos nunca corren dentro de control.mx.</strong>
            Se ejecutan solo en tus páginas publicadas del portal. Tus datos de clientes y los de otras
            organizaciones quedan fuera de su alcance por diseño.
        </div>
    </div>
</form>
