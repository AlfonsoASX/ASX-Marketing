<?php
/**
 * Ficha del contacto: el pilar del producto.
 *
 * La línea de tiempo reúne TODOS los eventos ordenados y filtrables por tipo
 * (RF-028). El espejo del consentimiento se lee aquí sin joins (D-08).
 *
 * @var \Ctrl\Vista $vista
 * @var array<string,mixed> $consulta
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\colorAvatar;
use function Ctrl\e;
use function Ctrl\fechaLarga;
use function Ctrl\haceQue;
use function Ctrl\iniciales;
use function Ctrl\pesos;

$contacto = Datos::contacto((string) ($consulta['id'] ?? 'con_001'));
$eventos  = Datos::lineaDeTiempo($contacto['id']);

$iconos = [
    'link'      => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
    'columns'   => '<path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7m0-18H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7m0-18v18"/>',
    'edit'      => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4z"/>',
    'bar-chart' => '<line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/>',
    'message'   => '<path d="M21 11.5a8.38 8.38 0 0 1-9 8.4 8.5 8.5 0 0 1-3.8-.9L3 21l1.9-5.7a8.5 8.5 0 0 1-.9-3.8 8.38 8.38 0 0 1 8.4-9 8.5 8.5 0 0 1 8.6 9z"/>',
    'check'     => '<polyline points="20 6 9 17 4 12"/>',
    'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13 1 .36 1.94.7 2.85a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.23-1.27a2 2 0 0 1 2.11-.45c.91.34 1.86.57 2.85.7A2 2 0 0 1 22 16.92z"/>',
    'clipboard' => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/>',
    'shield'    => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    'user'      => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => $contacto['nombre_completo'],
    'apoyo'        => $contacto['puesto'] . ' en ' . $contacto['empresa'] . ' · ' . $contacto['ciudad'],
    'miga'         => [
        ['texto' => 'Contactos', 'ruta' => '/contactos'],
        ['texto' => $contacto['nombre_completo'], 'ruta' => ''],
    ],
    'acciones'     => '<a class="btn btn-outline-secondary" href="/ligas/nueva?contacto=' . e($contacto['id']) . '">Generar liga</a>'
                    . '<a class="btn btn-outline-secondary" href="/tareas?contacto=' . e($contacto['id']) . '">Crear tarea</a>'
                    . '<a class="btn btn-success" href="https://wa.me/' . e($contacto['whatsapp'] ?? '') . '" target="_blank" rel="noopener">WhatsApp</a>',
]); ?>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="asx-panel__titulo">Línea de tiempo</h2>
                    <p class="asx-panel__apoyo mb-0">Todo lo que ha hecho esta persona, en orden.</p>
                </div>
                <select class="form-select form-select-sm" style="width:auto" aria-label="Filtrar por tipo de evento">
                    <option>Todos los tipos</option>
                    <option>Ligas y aperturas</option>
                    <option>Formularios</option>
                    <option>Cambios de etapa</option>
                    <option>Notas y llamadas</option>
                    <option>Navegación</option>
                </select>
            </div>

            <div class="asx-tiempo">
                <?php foreach ($eventos as $evento): ?>
                    <div class="asx-tiempo__item">
                        <span class="asx-tiempo__punto" style="border-color:var(--asx-<?= $evento['color'] === 'success' ? 'verde' : ($evento['color'] === 'info' ? 'acento' : 'linea') ?>)" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <?= $iconos[$evento['icono']] ?? $iconos['user'] ?>
                            </svg>
                        </span>
                        <p class="asx-tiempo__titulo mb-0"><?= e($evento['titulo']) ?></p>
                        <p class="asx-tiempo__detalle"><?= e($evento['detalle']) ?></p>
                        <p class="asx-tiempo__cuando mb-0"><?= e(haceQue($evento['cuando'])) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="btn btn-outline-secondary btn-sm w-100 mt-2" type="button">Cargar eventos anteriores</button>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Agregar a la línea de tiempo</h2>
            <p class="asx-panel__apoyo">Nota, tarea o registro de una llamada o reunión.</p>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabNota" type="button" role="tab" aria-selected="true">Nota</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabTarea" type="button" role="tab" aria-selected="false">Tarea</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLlamada" type="button" role="tab" aria-selected="false">Llamada</button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tabNota" role="tabpanel">
                    <label class="visually-hidden" for="nota">Escribe la nota</label>
                    <textarea class="form-control mb-2" id="nota" rows="3" placeholder="¿Qué pasó en esta conversación?"></textarea>
                    <button class="btn btn-primary btn-sm" type="button">Guardar nota</button>
                </div>
                <div class="tab-pane fade" id="tabTarea" role="tabpanel">
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label" for="tareaTitulo">Qué hay que hacer</label>
                            <input class="form-control" type="text" id="tareaTitulo" placeholder="Llamar para confirmar la visita">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="tareaVence">Vence</label>
                            <input class="form-control" type="date" id="tareaVence">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="tareaQuien">Responsable</label>
                            <select class="form-select" id="tareaQuien">
                                <option>Karla Domínguez</option>
                                <option>Mónica Estrada</option>
                                <option>Diego Fuentes</option>
                            </select>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-sm" type="button">Crear tarea</button>
                </div>
                <div class="tab-pane fade" id="tabLlamada" role="tabpanel">
                    <div class="row g-2 mb-2">
                        <div class="col-md-3">
                            <label class="form-label" for="llamadaMin">Duración (minutos)</label>
                            <input class="form-control" type="number" id="llamadaMin" min="0" value="10">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label" for="llamadaRes">Resultado</label>
                            <input class="form-control" type="text" id="llamadaRes" placeholder="Interesado, pide propuesta formal">
                        </div>
                    </div>
                    <button class="btn btn-primary btn-sm" type="button">Registrar llamada</button>
                </div>
            </div>
        </div>
    </div>

    <aside>
        <div class="asx-panel text-center">
            <span class="asx-avatar asx-avatar--lg mx-auto mb-3" style="background:<?= e(colorAvatar($contacto['nombre_completo'])) ?>" aria-hidden="true">
                <?= e(iniciales($contacto['nombre_completo'])) ?>
            </span>
            <h2 class="asx-panel__titulo mb-1"><?= e($contacto['nombre_completo']) ?></h2>
            <p class="text-muted small mb-3"><?= e($contacto['puesto']) ?> · <?= e($contacto['empresa']) ?></p>

            <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                <span class="asx-etiqueta"><?= e($contacto['etapa_embudo']) ?></span>
                <span class="asx-puntaje">
                    <?= (int) $contacto['puntaje'] ?>
                    <span class="asx-puntaje__barra" aria-hidden="true">
                        <span class="asx-puntaje__relleno" style="width:<?= (int) $contacto['puntaje'] ?>%"></span>
                    </span>
                </span>
            </div>

            <a class="btn btn-success w-100 mb-2" href="https://wa.me/<?= e($contacto['whatsapp'] ?? '') ?>" target="_blank" rel="noopener">
                Escribir por WhatsApp
            </a>
            <a class="btn btn-outline-secondary w-100" href="/contactos/nuevo?id=<?= e($contacto['id']) ?>">Editar datos</a>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Datos</h2>
            <dl class="mb-0">
                <?php
                $campos = [
                    ['Correo',       $contacto['correo'] ?? '—'],
                    ['Teléfono',     $contacto['telefono_visible'] ?? '—'],
                    ['Empresa',      $contacto['empresa']],
                    ['Puesto',       $contacto['puesto']],
                    ['Ciudad',       $contacto['ciudad']],
                    ['Origen',       ucfirst($contacto['origen'])],
                    ['Ciclo de vida',ucfirst($contacto['etapa_vida'])],
                    ['Responsable',  $contacto['responsable']],
                    ['Valor',        pesos($contacto['valor'])],
                    ['Registrado',   fechaLarga($contacto['creado'])],
                ];
                ?>
                <?php foreach ($campos as $campo): ?>
                    <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                        <dt class="text-muted fw-normal small"><?= e($campo[0]) ?></dt>
                        <dd class="mb-0 text-end small"><?= e((string) $campo[1]) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Consentimiento</h2>
            <?php if ($contacto['consentimiento']): ?>
                <div class="alert alert-success py-2 px-3 mb-3" role="status">
                    <strong>Otorgado</strong><br>
                    <small>Contacto comercial · aviso v1.0 · <?= e(fechaLarga($contacto['creado'])) ?></small>
                </div>
                <p class="text-muted small">
                    Origen: formulario de landing. El texto exacto que aceptó quedó registrado como evento
                    inmutable, con IP truncada y con hash.
                </p>
                <button class="btn btn-outline-danger btn-sm w-100" type="button"
                        data-confirmar="Vas a marcar «no contactar» para <?= e($contacto['nombre_completo']) ?>. Deja de recibir avisos y respuestas automáticas en menos de 5 segundos. ¿Continuar?">
                    Marcar «no contactar»
                </button>
            <?php else: ?>
                <div class="alert alert-warning py-2 px-3 mb-3" role="status">
                    <strong>Sin consentimiento vigente</strong><br>
                    <small>No recibe avisos ni respuestas automáticas.</small>
                </div>
                <p class="text-muted small">
                    Este contacto entró por importación sin evidencia de consentimiento. Regístralo antes de
                    contactarlo comercialmente.
                </p>
                <button class="btn btn-outline-primary btn-sm w-100" type="button">Registrar consentimiento</button>
            <?php endif; ?>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Etiquetas</h2>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php foreach ($contacto['etiquetas'] as $etiqueta): ?>
                    <span class="asx-etiqueta asx-etiqueta--gris"><?= e($etiqueta) ?></span>
                <?php endforeach; ?>
            </div>
            <button class="btn btn-outline-secondary btn-sm w-100" type="button">Agregar etiqueta</button>
        </div>
    </aside>
</div>
