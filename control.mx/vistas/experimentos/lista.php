<?php
/**
 * Pruebas A/B (M13, F3). Es la herramienta para responder «¿esto causó
 * aquello?», la pregunta que el resumen semanal deliberadamente no contesta.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\numero;
use function Ctrl\porcentaje;

$pruebas = [
    ['nombre' => 'Formulario arriba vs. abajo',   'pagina' => 'Obra nueva y remodelación', 'estado' => 'corriendo',  'a' => ['Actual', 3.6, 1820], 'b' => ['Formulario tras precios', 5.1, 1804], 'confianza' => 87],
    ['nombre' => 'Con precio vs. sin precio',     'pagina' => 'Reparación de celulares',   'estado' => 'concluida',  'a' => ['Sin precio', 5.2, 4210], 'b' => ['Con precio desde', 8.8, 4188],   'confianza' => 99],
    ['nombre' => '4 campos vs. 6 campos',         'pagina' => 'Jardín de bodas',           'estado' => 'corriendo',  'a' => ['6 campos', 3.6, 640],  'b' => ['4 campos', 4.2, 638],              'confianza' => 42],
    ['nombre' => 'Botón verde vs. azul',          'pagina' => 'Cursos de inglés',          'estado' => 'borrador',   'a' => ['Azul', 0, 0],          'b' => ['Verde', 0, 0],                     'confianza' => 0],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Pruebas A/B',
    'apoyo'        => 'Publica dos versiones de la misma página y deja que los resultados decidan cuál funciona mejor. Es la única forma de saber si un cambio causó una mejora.',
    'miga'         => [['texto' => 'Pruebas A/B', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nueva prueba</button>',
]); ?>

<div class="asx-panel">
    <?php foreach ($pruebas as $prueba): ?>
        <div class="asx-prueba">
            <div class="asx-prueba__cabeza">
                <div>
                    <strong style="font-size:.98rem"><?= e($prueba['nombre']) ?></strong>
                    <small class="d-block text-muted"><?= e($prueba['pagina']) ?></small>
                </div>
                <span class="asx-etiqueta asx-etiqueta--<?= $prueba['estado'] === 'corriendo' ? 'verde' : ($prueba['estado'] === 'concluida' ? '' : 'gris') ?>">
                    <?= e(ucfirst($prueba['estado'])) ?>
                </span>
            </div>

            <?php if ($prueba['estado'] !== 'borrador'): ?>
                <div class="asx-prueba__variantes">
                    <?php foreach ([['A', $prueba['a']], ['B', $prueba['b']]] as $variante): ?>
                        <?php $gana = $variante[1][1] === max($prueba['a'][1], $prueba['b'][1]); ?>
                        <div class="asx-prueba__variante <?= $gana ? 'asx-prueba__variante--gana' : '' ?>">
                            <div class="d-flex justify-content-between align-items-baseline mb-1">
                                <strong style="font-size:.88rem">Versión <?= e($variante[0]) ?> · <?= e($variante[1][0]) ?></strong>
                                <?php if ($gana && $prueba['confianza'] >= 95): ?>
                                    <span class="asx-etiqueta asx-etiqueta--verde">Gana</span>
                                <?php endif; ?>
                            </div>
                            <p class="mb-1" style="font-size:1.4rem;font-weight:800;color:var(--asx-marca)">
                                <?= e(porcentaje($variante[1][1])) ?>
                            </p>
                            <small class="text-muted"><?= e(numero($variante[1][2])) ?> visitas</small>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-1" style="font-size:.84rem">
                        <span class="text-muted">Qué tan seguros estamos del resultado</span>
                        <strong><?= (int) $prueba['confianza'] ?>%</strong>
                    </div>
                    <div class="progress" style="height:6px">
                        <div class="progress-bar <?= $prueba['confianza'] >= 95 ? 'bg-success' : 'bg-warning' ?>"
                             role="progressbar" style="width:<?= (int) $prueba['confianza'] ?>%"
                             aria-valuenow="<?= (int) $prueba['confianza'] ?>" aria-valuemin="0" aria-valuemax="100"
                             aria-label="Confianza estadística"></div>
                    </div>
                    <p class="text-muted small mt-2 mb-0">
                        <?php if ($prueba['confianza'] >= 95): ?>
                            Ya puedes quedarte con la versión ganadora.
                        <?php elseif ($prueba['confianza'] >= 80): ?>
                            Va bien encaminada, pero todavía podría cambiar. Déjala correr unos días más.
                        <?php else: ?>
                            Todavía no significa nada. Con estos números la diferencia puede ser pura casualidad.
                        <?php endif; ?>
                    </p>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0">Sin publicar. Configura las dos versiones y actívala cuando quieras.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<style>
.asx-prueba { padding: 18px 0; border-bottom: 1px solid var(--asx-linea); }
.asx-prueba:last-child { border-bottom: 0; }
.asx-prueba__cabeza { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 14px; }
.asx-prueba__variantes { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; }
.asx-prueba__variante { border: 1px solid var(--asx-linea); border-radius: 10px; padding: 14px; }
.asx-prueba__variante--gana { border-color: var(--asx-verde); background: #f0fdf4; }
</style>
