<?php
/**
 * Embudo Kanban. La tarjeta ES la oportunidad y siempre va ligada a un
 * contacto (D-14).
 *
 * Arrastrar y soltar SIEMPRE tiene alternativa por menú y por teclado (RF-092).
 * En móvil las columnas se deslizan y la etapa se cambia por menú.
 * El conteo y la suma por etapa son exactos respecto al filtro (RF-096).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;
use function Ctrl\pesosCortos;

$etapas   = Datos::etapas();
$tarjetas = Datos::tarjetas();
$abiertas = array_filter($tarjetas, static fn(array $t): bool => !in_array($t['etapa'], ['Ganado', 'Perdido'], true));
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Embudo de ventas',
    'apoyo'        => 'Cada tarjeta es una oportunidad con su contacto. Arrastra para cambiar de etapa, o enfoca una tarjeta y usa Ctrl + flechas.',
    'miga'         => [['texto' => 'Embudo', 'ruta' => '']],
    'tutorial'     => 'embudo',
    'acciones'     => '<a class="btn btn-outline-secondary" href="/embudo/resumen">Ver resumen</a>'
                    . '<a class="btn btn-outline-secondary" href="/embudo/reglas">Reglas</a>'
                    . '<button class="btn btn-primary" type="button">Nueva oportunidad</button>',
]); ?>

<div class="asx-panel">
    <div class="row g-2 align-items-end">
        <div class="col-lg-3">
            <label class="form-label" for="embudoActivo">Embudo</label>
            <select class="form-select" id="embudoActivo">
                <option>Ventas (predeterminado)</option><option>Eventos</option><option>Postventa</option>
            </select>
        </div>
        <div class="col-md-6 col-lg-3">
            <label class="form-label" for="filtroTexto">Buscar</label>
            <input class="form-control" type="search" id="filtroTexto" placeholder="Contacto o empresa">
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="filtroResponsable">Responsable</label>
            <select class="form-select" id="filtroResponsable">
                <option>Todos</option><option>Karla Domínguez</option><option>Mónica Estrada</option><option>Diego Fuentes</option>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="filtroEtiqueta">Etiqueta</label>
            <select class="form-select" id="filtroEtiqueta">
                <option>Todas</option><option>Prioridad alta</option><option>Recompra</option><option>Campaña agosto</option>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="filtroAntiguedad">Antigüedad</label>
            <select class="form-select" id="filtroAntiguedad">
                <option>Cualquiera</option><option>Estancadas +14 días</option><option>Nuevas esta semana</option>
            </select>
        </div>
    </div>

    <p class="text-muted small mt-3 mb-0">
        <strong><?= count($abiertas) ?></strong> oportunidades abiertas ·
        <strong><?= e(pesosCortos(array_sum(array_column($abiertas, 'valor')))) ?></strong> en juego ·
        actualizado en vivo para todo el equipo
    </p>
</div>

<div class="asx-tablero" data-tablero>
    <?php foreach ($etapas as $etapa): ?>
        <?php
        $deEtapa = Datos::tarjetasDeEtapa($etapa['nombre']);
        $suma    = array_sum(array_column($deEtapa, 'valor'));
        ?>
        <section class="asx-columna" data-columna data-etapa="<?= e($etapa['nombre']) ?>"
                 aria-label="Etapa <?= e($etapa['nombre']) ?>">
            <header class="asx-columna__cabeza">
                <span class="asx-columna__punto" style="background:<?= e($etapa['color']) ?>" aria-hidden="true"></span>
                <h2 class="asx-columna__nombre"><?= e($etapa['nombre']) ?></h2>
                <span class="asx-columna__conteo">
                    <span data-columna-conteo><?= count($deEtapa) ?></span> ·
                    <strong data-columna-suma><?= e(pesosCortos($suma)) ?></strong>
                </span>
            </header>

            <div class="asx-columna__lista" data-columna-lista>
                <?php foreach ($deEtapa as $tarjeta): ?>
                    <article class="asx-tarjeta" data-tarjeta tabindex="0" draggable="true"
                             data-titulo="<?= e($tarjeta['titulo']) ?>" data-valor="<?= (int) $tarjeta['valor'] ?>">
                        <p class="asx-tarjeta__titulo"><?= e($tarjeta['titulo']) ?></p>
                        <p class="asx-tarjeta__contacto"><?= e($tarjeta['contacto']) ?></p>
                        <p class="asx-tarjeta__valor"><?= e(pesosCortos($tarjeta['valor'])) ?></p>

                        <?php if ($tarjeta['etiquetas'] !== []): ?>
                            <div class="d-flex gap-1 flex-wrap mt-2">
                                <?php foreach (array_slice($tarjeta['etiquetas'], 0, 2) as $etiqueta): ?>
                                    <span class="asx-etiqueta asx-etiqueta--gris" style="font-size:.68rem"><?= e($etiqueta) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <div class="asx-tarjeta__pie">
                            <span><?= e(explode(' ', $tarjeta['responsable'])[0]) ?></span>
                            <?php if ($tarjeta['dias_en_etapa'] >= 14 && $etapa['tipo'] === 'abierta'): ?>
                                <span class="asx-tarjeta__estancada" title="Lleva demasiado tiempo sin moverse">
                                    ⚠ <?= (int) $tarjeta['dias_en_etapa'] ?> días aquí
                                </span>
                            <?php else: ?>
                                <span><?= (int) $tarjeta['dias_en_etapa'] ?> días aquí</span>
                            <?php endif; ?>
                            <?php if ($tarjeta['tareas'] > 0): ?>
                                <span class="ms-auto" title="Tareas pendientes">✓ <?= (int) $tarjeta['tareas'] ?></span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>

                <?php if ($deEtapa === []): ?>
                    <p class="text-muted small text-center py-4 mb-0">
                        Nada en esta etapa.<br>Arrastra una tarjeta aquí.
                    </p>
                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<?php /* Los cambios de etapa se anuncian a lectores de pantalla (RF-052). */ ?>
<div class="visually-hidden" role="status" aria-live="polite" data-anuncio></div>

<div class="asx-panel mt-4">
    <h2 class="asx-panel__titulo">Cómo mover una tarjeta sin el ratón</h2>
    <p class="asx-panel__apoyo mb-0">
        Enfoca la tarjeta con <kbd>Tab</kbd> y usa <kbd>Ctrl</kbd> + <kbd>←</kbd> o <kbd>→</kbd> para
        cambiarla de etapa. El resultado es idéntico a arrastrarla, y se anuncia en voz alta. En el
        celular, cada tarjeta tiene un menú con la lista de etapas.
    </p>
</div>
