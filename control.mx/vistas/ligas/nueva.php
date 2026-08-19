<?php
/**
 * Generar una liga rastreada (RF-110). El texto completo del token solo se
 * muestra aquí, al crearla: después únicamente vive su hash.
 *
 * @var \Ctrl\Vista $vista
 * @var array<string,mixed> $consulta
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;

$token = 'K3fN9pQ2rS7tV4wX1yZ6bC';
$ligaCompleta = CTRL_PORTAL . '/constructora-cimiento-obra?c=' . $token;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Generar una liga',
    'apoyo'        => 'Una liga distinta por persona y por página. Cuando la abran, te enteras al momento.',
    'miga'         => [['texto' => 'Ligas rastreadas', 'ruta' => '/ligas'], ['texto' => 'Generar', 'ruta' => '']],
]); ?>

<div class="asx-rejilla-app">
    <form method="post" action="/ligas/nueva" novalidate>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Para quién y de qué página</h2>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="ligaContacto">Contacto</label>
                    <select class="form-select" id="ligaContacto" name="contacto">
                        <?php foreach (Datos::contactos() as $contacto): ?>
                            <option value="<?= e($contacto['id']) ?>"
                                    <?= ($consulta['contacto'] ?? '') === $contacto['id'] ? 'selected' : '' ?>>
                                <?= e($contacto['nombre_completo']) ?> · <?= e($contacto['empresa']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="ligaPagina">Página</label>
                    <select class="form-select" id="ligaPagina" name="landing">
                        <?php foreach (Datos::landings() as $landing): ?>
                            <?php if ($landing['estado'] !== 'publicada') { continue; } ?>
                            <option value="<?= e($landing['id']) ?>"><?= e($landing['titulo']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="ligaCampana">Campaña</label>
                    <input class="form-control" type="text" id="ligaCampana" name="campana"
                           placeholder="agosto-remodelacion" list="campanasPrevias">
                    <datalist id="campanasPrevias">
                        <option value="agosto-remodelacion"></option>
                        <option value="propuestas-q3"></option>
                        <option value="referidos-verano"></option>
                    </datalist>
                    <p class="form-text">Para agrupar tus ligas después. Puedes dejarlo vacío.</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="ligaCaduca">Vence en</label>
                    <select class="form-select" id="ligaCaduca" name="caducidad">
                        <option value="30">30 días</option>
                        <option value="90" selected>90 días (recomendado)</option>
                        <option value="180">180 días</option>
                        <option value="0">Nunca</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Tu liga</h2>
            <p class="asx-panel__apoyo">
                Cópiala ahora: por seguridad no volvemos a mostrarla completa. Después solo verás los
                últimos 4 caracteres para reconocerla.
            </p>

            <div class="input-group mb-3">
                <label class="visually-hidden" for="ligaTexto">Liga generada</label>
                <input class="form-control font-monospace" type="text" id="ligaTexto"
                       value="<?= e($ligaCompleta) ?>" readonly style="font-size:.86rem">
                <button class="btn btn-primary" type="button" data-copiar="<?= e($ligaCompleta) ?>">Copiar</button>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-success" href="https://wa.me/?text=<?= rawurlencode('Hola, te comparto la propuesta: ' . $ligaCompleta) ?>"
                   target="_blank" rel="noopener">Mandar por WhatsApp</a>
                <a class="btn btn-outline-secondary" href="mailto:?body=<?= rawurlencode($ligaCompleta) ?>">Mandar por correo</a>
                <button class="btn btn-outline-secondary" type="button">Descargar código QR</button>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Así se ve al compartirla</h2>
            <div class="asx-wa-previa">
                <p class="mb-2" style="font-size:.9rem">Hola, te comparto la propuesta:</p>
                <div class="asx-wa-tarjeta">
                    <div class="asx-wa-tarjeta__imagen" aria-hidden="true">Vista previa</div>
                    <div class="asx-wa-tarjeta__texto">
                        <strong>Constructora en Querétaro con precio cerrado</strong>
                        <p>Obra nueva y remodelación con reporte fotográfico semanal.</p>
                        <span>asx.mx</span>
                    </div>
                </div>
            </div>
            <p class="form-text mt-2 mb-0">
                WhatsApp abre la liga para generar esta vista previa. Esa apertura <strong>no cuenta</strong>
                como que la persona la vio.
            </p>
        </div>
    </form>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué vas a poder ver</h2>
            <ul class="list-unstyled mb-0 small">
                <?php foreach (['Si la abrió y a qué hora exacta', 'Cuántas veces la ha abierto', 'Desde qué dispositivo y ciudad aproximada', 'Cuánto tiempo estuvo leyendo', 'Hasta qué punto de la página bajó', 'Si tocó tu botón de WhatsApp', 'Si llenó el formulario'] as $item): ?>
                    <li class="d-flex gap-2 py-2 border-bottom">
                        <span class="text-success" aria-hidden="true">✓</span><span><?= e($item) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Puedes revocarla</h2>
            <p class="asx-panel__apoyo mb-0">
                Si revocas una liga, la página sigue cargando normal para quien la tenga: simplemente deja
                de atribuirse y de disparar reglas. La persona no ve ningún error ni se entera.
            </p>
        </div>
    </aside>
</div>

<style>
.asx-wa-previa { background: #dcf8c6; border-radius: 12px; padding: 12px; max-width: 380px; }
.asx-wa-tarjeta { background: #fff; border-radius: 8px; overflow: hidden; }
.asx-wa-tarjeta__imagen {
    aspect-ratio: 1200/630; background: var(--asx-marca-suave);
    display: grid; place-items: center; color: var(--asx-suave); font-size: .78rem;
}
.asx-wa-tarjeta__texto { padding: 10px; font-size: .8rem; }
.asx-wa-tarjeta__texto p { color: var(--asx-suave); margin: 3px 0; }
.asx-wa-tarjeta__texto span { color: #8a93a6; font-size: .72rem; }
</style>
