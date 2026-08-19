<?php
/**
 * Vista previa del perfil `asx.mx/@negocio` antes de publicar (RF-044).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Así te ve la gente',
    'apoyo'        => 'Tu perfil del directorio con los datos que llevas capturados. Lo que falte aquí es lo que le falta a tu presencia pública.',
    'miga'         => [['texto' => 'Mi empresa', 'ruta' => '/empresa'], ['texto' => 'Vista previa', 'ruta' => '']],
    'acciones'     => '<a class="btn btn-outline-secondary" href="' . e(CTRL_PORTAL) . '/@agencia-enfoque" target="_blank" rel="noopener">Abrir en el portal</a>',
]); ?>

<?php $vista->parte('pestanas-empresa', ['activa' => 'vista-previa']); ?>

<div class="asx-rejilla-app">
    <div class="asx-panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="asx-panel__titulo">Tu perfil público</h2>
                <p class="asx-panel__apoyo mb-0"><code><?= e(CTRL_PORTAL) ?>/@agencia-enfoque</code></p>
            </div>
            <div class="btn-group btn-group-sm" role="group" aria-label="Ver como">
                <button class="btn btn-outline-secondary active" type="button" aria-pressed="true">Escritorio</button>
                <button class="btn btn-outline-secondary" type="button" aria-pressed="false">Móvil</button>
            </div>
        </div>

        <div class="asx-previa">
            <div class="asx-previa__barra" aria-hidden="true">
                <span></span><span></span><span></span>
                <div class="asx-previa__url">asx.mx/@agencia-enfoque</div>
            </div>

            <div class="asx-previa__cuerpo">
                <div class="d-flex gap-3 align-items-start mb-3">
                    <img src="/img/categorias/servicios-profesionales.webp" alt="" aria-hidden="true"
                         width="64" height="64" style="border-radius:14px;background:#e8eefb;padding:10px">
                    <div>
                        <h3 style="font-size:1.4rem;font-weight:800;margin:0">Agencia Enfoque</h3>
                        <p class="text-muted small mb-1">Servicios Profesionales · Monterrey, Nuevo León · Verificado</p>
                        <p class="mb-0" style="font-size:.92rem">Marketing digital para PyMEs mexicanas: páginas que venden y seguimiento real.</p>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap mb-4">
                    <span class="btn btn-success btn-sm">Escribir por WhatsApp</span>
                    <span class="btn btn-outline-secondary btn-sm">81 2345 6789</span>
                    <span class="btn btn-outline-secondary btn-sm">Sitio web</span>
                </div>

                <h4 style="font-size:1rem;font-weight:800">Sobre Agencia Enfoque</h4>
                <p class="text-muted" style="font-size:.9rem">
                    Somos una agencia de cuatro personas en Monterrey. Trabajamos con negocios locales que
                    necesitan resultados medibles, no reportes bonitos.
                </p>

                <h4 style="font-size:1rem;font-weight:800;margin-top:20px">Páginas publicadas</h4>
                <div class="d-grid gap-2">
                    <div class="border rounded p-2" style="font-size:.88rem">
                        <strong class="d-block">Obra nueva y remodelación</strong>
                        <span class="text-muted">Constructora residencial en Querétaro con precio cerrado</span>
                    </div>
                    <div class="border rounded p-2" style="font-size:.88rem">
                        <strong class="d-block">Reparación de celulares</strong>
                        <span class="text-muted">Cambio de pantalla y batería el mismo día</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué te falta</h2>
            <p class="asx-panel__apoyo">Entre más completo, más confianza generas y mejor apareces.</p>

            <?php
            $revision = [
                ['Nombre y descripción', true,  'Listo'],
                ['Logotipo',             true,  'Listo'],
                ['WhatsApp verificado',  true,  'Listo'],
                ['Categoría y ciudades', true,  '3 ciudades'],
                ['Dirección con mapa',   true,  'Listo'],
                ['Horarios',             true,  'Los 7 días'],
                ['Ícono cuadrado',       false, 'Se usa al compartir tu liga'],
                ['Descripción larga',    false, 'Solo llevas 2 líneas de las 4 recomendadas'],
                ['Redes sociales',       false, 'Solo 2 de 6'],
            ];
            $completos = count(array_filter($revision, static fn(array $r): bool => $r[1]));
            ?>

            <div class="progress mb-3" style="height:8px">
                <div class="progress-bar bg-success" role="progressbar"
                     style="width:<?= (int) round($completos / count($revision) * 100) ?>%"
                     aria-valuenow="<?= $completos ?>" aria-valuemin="0" aria-valuemax="<?= count($revision) ?>"
                     aria-label="Perfil completo"></div>
            </div>
            <p class="text-muted small"><?= $completos ?> de <?= count($revision) ?> puntos completos.</p>

            <ul class="list-unstyled mb-0">
                <?php foreach ($revision as $punto): ?>
                    <li class="d-flex gap-2 align-items-start py-2 border-bottom">
                        <span class="<?= $punto[1] ? 'text-success' : 'text-warning' ?>" aria-hidden="true">
                            <?= $punto[1] ? '✓' : '!' ?>
                        </span>
                        <span class="flex-grow-1" style="font-size:.88rem">
                            <?= e($punto[0]) ?>
                            <small class="d-block text-muted"><?= e($punto[2]) ?></small>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Cómo se ve al compartir</h2>
            <p class="asx-panel__apoyo">Lo que aparece cuando mandan tu liga por WhatsApp.</p>

            <div class="asx-og">
                <div class="asx-og__imagen" aria-hidden="true">Vista previa 1200 × 630</div>
                <div class="asx-og__texto">
                    <strong>Agencia Enfoque — Monterrey</strong>
                    <p>Marketing digital para PyMEs mexicanas: páginas que venden y seguimiento real.</p>
                    <span>asx.mx</span>
                </div>
            </div>
        </div>
    </aside>
</div>

<style>
.asx-previa { border: 1px solid var(--asx-linea); border-radius: 12px; overflow: hidden; background: #fff; }
.asx-previa__barra {
    display: flex; align-items: center; gap: 6px;
    padding: 10px 12px; background: var(--asx-fondo); border-bottom: 1px solid var(--asx-linea);
}
.asx-previa__barra > span { width: 10px; height: 10px; border-radius: 50%; background: #cfd7e7; }
.asx-previa__url {
    flex-grow: 1; margin-left: 8px; background: #fff;
    border: 1px solid var(--asx-linea); border-radius: 6px;
    padding: 4px 10px; font-size: .78rem; color: var(--asx-suave);
}
.asx-previa__cuerpo { padding: 24px; }

.asx-og { border: 1px solid var(--asx-linea); border-radius: 10px; overflow: hidden; }
.asx-og__imagen {
    aspect-ratio: 1200 / 630; background: var(--asx-marca-suave);
    display: grid; place-items: center; color: var(--asx-suave); font-size: .8rem;
}
.asx-og__texto { padding: 12px; font-size: .84rem; }
.asx-og__texto p { color: var(--asx-suave); margin: 4px 0; }
.asx-og__texto span { color: #8a93a6; font-size: .78rem; text-transform: uppercase; }
</style>
