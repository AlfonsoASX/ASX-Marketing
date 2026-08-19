<?php
/**
 * Listas estáticas y listas activas: la activa es un filtro guardado que se
 * recalcula solo (RF-030).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\haceQue;
use function Ctrl\numero;

$listas = [
    ['nombre' => 'Prospectos agosto',            'tipo' => 'estatica', 'miembros' => 512,  'criterio' => 'Importados el 14 de agosto',                        'actualizada' => date('c', strtotime('-5 days'))],
    ['nombre' => 'Interesados esta semana',      'tipo' => 'activa',   'miembros' => 84,   'criterio' => 'Etapa = Interesado · última actividad ≤ 7 días',     'actualizada' => date('c', strtotime('-8 minutes'))],
    ['nombre' => 'Abrieron y no contestaron',    'tipo' => 'activa',   'miembros' => 47,   'criterio' => 'Abrió liga ≥ 2 veces · sin llamada registrada',      'actualizada' => date('c', strtotime('-12 minutes'))],
    ['nombre' => 'Sin actividad 30 días',        'tipo' => 'activa',   'miembros' => 318,  'criterio' => 'Última actividad > 30 días · etapa abierta',         'actualizada' => date('c', strtotime('-22 minutes'))],
    ['nombre' => 'Clientes ganados 2026',        'tipo' => 'activa',   'miembros' => 126,  'criterio' => 'Etapa = Ganado · cierre ≥ 01/01/2026',               'actualizada' => date('c', strtotime('-30 minutes'))],
    ['nombre' => 'Sin consentimiento',           'tipo' => 'activa',   'miembros' => 64,   'criterio' => 'Consentimiento = ninguno o revocado',                'actualizada' => date('c', strtotime('-4 minutes'))],
    ['nombre' => 'Expo julio (papel)',           'tipo' => 'estatica', 'miembros' => 92,   'criterio' => 'Capturados a mano tras la expo',                      'actualizada' => date('c', strtotime('-38 days'))],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Listas',
    'apoyo'        => 'Una lista estática se queda fija con lo que le pongas. Una lista activa es un filtro guardado: entra y sale gente sola conforme cambian sus datos.',
    'miga'         => [['texto' => 'Contactos', 'ruta' => '/contactos'], ['texto' => 'Listas', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nueva lista</button>',
]); ?>

<div class="asx-panel">
    <div class="asx-tabla-marco">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Listas de contactos con su tipo, criterio y número de miembros</caption>
            <thead>
                <tr>
                    <th scope="col">Lista</th><th scope="col">Tipo</th><th scope="col">Criterio</th>
                    <th scope="col" class="text-end">Miembros</th><th scope="col">Actualizada</th><th scope="col" class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listas as $lista): ?>
                    <tr>
                        <th scope="row" class="fw-normal">
                            <a href="/contactos?lista=<?= e(rawurlencode($lista['nombre'])) ?>" class="fw-bold text-decoration-none">
                                <?= e($lista['nombre']) ?>
                            </a>
                        </th>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--<?= $lista['tipo'] === 'activa' ? 'verde' : 'gris' ?>">
                                <?= $lista['tipo'] === 'activa' ? 'Activa' : 'Estática' ?>
                            </span>
                        </td>
                        <td class="text-muted small"><?= e($lista['criterio']) ?></td>
                        <td class="text-end fw-bold"><?= e(numero($lista['miembros'])) ?></td>
                        <td class="text-muted small"><?= e(haceQue($lista['actualizada'])) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="/ligas/lote?lista=<?= e(rawurlencode($lista['nombre'])) ?>">
                                Generar ligas
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
