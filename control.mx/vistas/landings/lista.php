<?php
/**
 * Mis páginas. Estados: borrador · en revisión · publicada · despublicada.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;
use function Ctrl\numero;
use function Ctrl\porcentaje;

$landings = Datos::landings();
$consumo  = Datos::consumo()['landings'];
$estados  = [
    'publicada'    => ['texto' => 'Publicada',    'clase' => 'verde'],
    'borrador'     => ['texto' => 'Borrador',     'clase' => 'gris'],
    'en_revision'  => ['texto' => 'En revisión',  'clase' => 'ambar'],
    'despublicada' => ['texto' => 'Despublicada', 'clase' => 'roja'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Mis páginas',
    'apoyo'        => 'Cada página vive en asx.mx y hereda la autoridad del dominio. Se sirven como archivos estáticos, por eso cargan en menos de dos segundos.',
    'miga'         => [['texto' => 'Mis páginas', 'ruta' => '']],
    'tutorial'     => 'landings',
    'acciones'     => '<a class="btn btn-outline-secondary" href="/landings/plantillas">Ver plantillas</a>'
                    . '<a class="btn btn-primary" href="/landings/crear">Crear con IA</a>',
]); ?>

<?php if ($consumo['usado'] / $consumo['limite'] >= 0.8): ?>
    <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2" role="status">
        <span>
            <strong>Vas en <?= (int) $consumo['usado'] ?> de <?= (int) $consumo['limite'] ?> páginas publicadas.</strong>
            Al llegar al límite no puedes publicar más, pero nada de lo publicado deja de funcionar ni pierdes contactos.
        </span>
        <a class="btn btn-sm btn-warning" href="/plan">Ver planes</a>
    </div>
<?php endif; ?>

<div class="asx-panel">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">
        <div style="max-width:360px;flex-grow:1">
            <label class="visually-hidden" for="buscarPagina">Buscar página</label>
            <input class="form-control" type="search" id="buscarPagina" data-filtro-tabla="landings"
                   placeholder="Buscar por nombre o dirección">
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-sm btn-primary" type="button">Todas</button>
            <button class="btn btn-sm btn-outline-secondary" type="button">Publicadas</button>
            <button class="btn btn-sm btn-outline-secondary" type="button">Borradores</button>
            <button class="btn btn-sm btn-outline-secondary" type="button">En revisión</button>
        </div>
    </div>

    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0" data-tabla="landings">
            <caption class="visually-hidden">Páginas de la organización con su estado y resultados</caption>
            <thead>
                <tr>
                    <th scope="col">Página</th><th scope="col">Estado</th>
                    <th scope="col" class="text-end">Visitas</th><th scope="col" class="text-end">Contactos</th>
                    <th scope="col" class="text-end">Conversión</th><th scope="col" class="text-end">Velocidad</th>
                    <th scope="col">Actualizada</th><th scope="col" class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($landings as $landing): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <a href="/landings/editor?id=<?= e($landing['id']) ?>" class="fw-bold text-decoration-none">
                                <?= e($landing['titulo']) ?>
                            </a>
                            <small class="d-block text-muted">
                                asx.mx/<?= e($landing['slug']) ?> · versión <?= (int) $landing['version'] ?>
                            </small>
                        </th>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--<?= e($estados[$landing['estado']]['clase']) ?>">
                                <?= e($estados[$landing['estado']]['texto']) ?>
                            </span>
                        </td>
                        <td class="text-end"><?= e(numero($landing['visitas'])) ?></td>
                        <td class="text-end fw-bold"><?= e(numero($landing['leads'])) ?></td>
                        <td class="text-end"><?= $landing['conversion'] > 0 ? e(porcentaje($landing['conversion'])) : '—' ?></td>
                        <td class="text-end">
                            <?php if ($landing['lcp'] === null): ?>
                                <span class="text-muted">—</span>
                            <?php else: ?>
                                <span class="asx-etiqueta asx-etiqueta--<?= $landing['lcp'] <= 2.0 ? 'verde' : 'ambar' ?>">
                                    <?= e(number_format((float) $landing['lcp'], 1)) ?> s
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= e(haceQue($landing['actualizada'])) ?></td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false" aria-label="Acciones para <?= e($landing['titulo']) ?>">⋯</button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="/landings/editor?id=<?= e($landing['id']) ?>">Editar</a></li>
                                    <li><a class="dropdown-item" href="/estadisticas?id=<?= e($landing['id']) ?>">Ver estadísticas</a></li>
                                    <li><a class="dropdown-item" href="/estadisticas/mapa-clics?id=<?= e($landing['id']) ?>">Mapa de calor</a></li>
                                    <li><a class="dropdown-item" href="/landings/versiones?id=<?= e($landing['id']) ?>">Versiones</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><button class="dropdown-item" type="button">Duplicar</button></li>
                                    <li><button class="dropdown-item" type="button">Guardar como plantilla</button></li>
                                    <?php if ($landing['estado'] === 'publicada'): ?>
                                        <li><a class="dropdown-item" href="<?= e(CTRL_PORTAL) ?>/<?= e($landing['slug']) ?>" target="_blank" rel="noopener">Abrir en el portal</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button class="dropdown-item text-danger" type="button"
                                                    data-confirmar="Se despublica «<?= e($landing['titulo']) ?>». La dirección responderá como retirada y saldrá del sitemap. Tus estadísticas se conservan. ¿Continuar?">
                                                Despublicar
                                            </button>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div hidden data-filtro-vacio="landings" class="mt-3">
        <p class="text-center text-muted py-4 mb-0">Ninguna página coincide con lo que escribiste.</p>
    </div>
</div>
