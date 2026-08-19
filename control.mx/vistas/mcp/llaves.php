<?php
/**
 * Servidor MCP (RF-197, sección 15.2). Planes Crece y Agencia.
 *
 * Las herramientas heredan el rol del usuario, ninguna borra datos, y publicar
 * o notificar a terceros exige confirmación humana en control.mx.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\haceQue;

$herramientas = [
    ['nombre' => 'listar_contactos',      'rol' => 'Solo lectura', 'que' => 'Buscar contactos con filtros',                'confirma' => false],
    ['nombre' => 'obtener_contacto',      'rol' => 'Solo lectura', 'que' => 'Ficha y línea de tiempo de una persona',       'confirma' => false],
    ['nombre' => 'crear_contacto',        'rol' => 'Comercial',    'que' => 'Alta con deduplicación automática',            'confirma' => false],
    ['nombre' => 'actualizar_contacto',   'rol' => 'Comercial',    'que' => 'Editar propiedades',                           'confirma' => false],
    ['nombre' => 'listar_tarjetas',       'rol' => 'Solo lectura', 'que' => 'Ver el tablero del embudo',                    'confirma' => false],
    ['nombre' => 'mover_tarjeta',         'rol' => 'Comercial',    'que' => 'Cambiar de etapa, con registro',               'confirma' => false],
    ['nombre' => 'crear_tarea',           'rol' => 'Comercial',    'que' => 'Tarea con vencimiento y responsable',          'confirma' => false],
    ['nombre' => 'generar_liga',          'rol' => 'Comercial',    'que' => 'Liga rastreada para un contacto',              'confirma' => false],
    ['nombre' => 'listar_landings',       'rol' => 'Solo lectura', 'que' => 'Ver tus páginas y su estado',                  'confirma' => false],
    ['nombre' => 'crear_landing',         'rol' => 'Editor',       'que' => 'Crear página, siempre como borrador',          'confirma' => false],
    ['nombre' => 'editar_bloques',        'rol' => 'Editor',       'que' => 'Modificar el contenido de una página',         'confirma' => false],
    ['nombre' => 'publicar_landing',      'rol' => 'Editor',       'que' => 'Publicar una página',                          'confirma' => true],
    ['nombre' => 'estadisticas_landing',  'rol' => 'Solo lectura', 'que' => 'Métricas de una página',                       'confirma' => false],
    ['nombre' => 'analizar_heatmap',      'rol' => 'Solo lectura', 'que' => 'Hallazgos del mapa de calor',                  'confirma' => false],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Agentes y automatización avanzada',
    'apoyo'        => 'Conecta un asistente de IA externo a tu cuenta para que consulte y actualice tus datos por ti, con los mismos permisos que tú tienes.',
    'miga'         => [['texto' => 'Agentes', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Crear llave de acceso</button>',
]); ?>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Tus llaves de acceso</h2>
            <p class="asx-panel__apoyo">Cada llave está ligada a un usuario y a esta organización. Revocarla surte efecto de inmediato.</p>

            <div class="asx-tabla-marco">
                <table class="table align-middle mb-0">
                    <caption class="visually-hidden">Llaves de acceso para agentes</caption>
                    <thead><tr><th scope="col">Nombre</th><th scope="col">Llave</th><th scope="col">Actúa como</th><th scope="col">Último uso</th><th scope="col" class="text-end"></th></tr></thead>
                    <tbody>
                        <tr>
                            <th scope="row" class="fw-normal">Asistente de Karla</th>
                            <td><span class="asx-token">mcp_k3f…9a2</span></td>
                            <td class="text-muted small">Karla Domínguez (Propietario)</td>
                            <td class="text-muted small"><?= e(haceQue(date('c', strtotime('-3 days')))) ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-danger" type="button"
                                        data-confirmar="Al revocar esta llave, el agente pierde el acceso de inmediato. ¿Continuar?">
                                    Revocar
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row" class="fw-normal">Reportes automáticos</th>
                            <td><span class="asx-token">mcp_p8x…4c1</span></td>
                            <td class="text-muted small">Diego Fuentes (Editor)</td>
                            <td class="text-muted small"><?= e(haceQue(date('c', strtotime('-11 hours')))) ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-danger" type="button"
                                        data-confirmar="Al revocar esta llave, el agente pierde el acceso de inmediato. ¿Continuar?">
                                    Revocar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué puede hacer un agente</h2>
            <p class="asx-panel__apoyo">
                Ninguna herramienta borra datos. Las que afectan a terceros piden tu confirmación aquí,
                dentro de la aplicación.
            </p>

            <div class="asx-tabla-marco">
                <table class="table table-sm align-middle mb-0">
                    <caption class="visually-hidden">Herramientas disponibles para agentes con su rol mínimo</caption>
                    <thead><tr><th scope="col">Herramienta</th><th scope="col">Rol mínimo</th><th scope="col">Qué hace</th><th scope="col">Confirmación</th></tr></thead>
                    <tbody>
                        <?php foreach ($herramientas as $h): ?>
                            <tr>
                                <th scope="row" class="fw-normal"><code style="font-size:.8rem"><?= e($h['nombre']) ?></code></th>
                                <td class="text-muted small"><?= e($h['rol']) ?></td>
                                <td class="text-muted small"><?= e($h['que']) ?></td>
                                <td>
                                    <?php if ($h['confirma']): ?>
                                        <span class="asx-etiqueta asx-etiqueta--ambar">La pides tú</span>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Dirección de conexión</h2>
            <div class="input-group input-group-sm mb-2">
                <label class="visually-hidden" for="mcpUrl">Dirección del servidor</label>
                <input class="form-control font-monospace" type="text" id="mcpUrl"
                       value="<?= e(CTRL_ORIGEN) ?>/mcp" readonly style="font-size:.8rem">
                <button class="btn btn-outline-secondary" type="button" data-copiar="<?= e(CTRL_ORIGEN) ?>/mcp">Copiar</button>
            </div>
            <p class="text-muted small mb-0">Pégala en la configuración de tu asistente junto con la llave.</p>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Todo queda registrado</h2>
            <p class="asx-panel__apoyo mb-0">
                Cada llamada de un agente aparece en tu bitácora identificada como tal, con la llave que la
                hizo y en nombre de quién actuó. Un agente jamás puede ver datos de otra organización,
                aunque lo intente.
            </p>
        </div>

        <div class="asx-panel">
            <a class="btn btn-outline-secondary w-100" href="/equipo/bitacora">Ver la bitácora</a>
        </div>
    </aside>
</div>
