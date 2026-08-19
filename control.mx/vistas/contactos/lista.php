<?php
/**
 * Contactos · Vista de tabla configurable con filtros compuestos (RF-032).
 *
 * @var \Ctrl\Vista $vista
 * @var array<string,mixed> $consulta
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\colorAvatar;
use function Ctrl\e;
use function Ctrl\haceQue;
use function Ctrl\iniciales;
use function Ctrl\numero;
use function Ctrl\pesosCortos;

$contactos = Datos::contactos();
$consumo   = Datos::consumo()['contactos'];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Contactos',
    'apoyo'        => 'Cada visita, formulario, apertura de liga y clic en WhatsApp aterriza aquí, en la línea de tiempo de la persona.',
    'miga'         => [['texto' => 'Contactos', 'ruta' => '']],
    'tutorial'     => 'contactos',
    'acciones'     => '<a class="btn btn-outline-secondary" href="/contactos/importar">Importar</a>'
                    . '<a class="btn btn-primary" href="/contactos/nuevo">Nuevo contacto</a>',
]); ?>

<div class="asx-panel">
    <div class="row g-3 align-items-end mb-3">
        <div class="col-lg-4">
            <label class="form-label" for="buscar">Buscar</label>
            <input class="form-control" type="search" id="buscar" data-filtro-tabla="contactos"
                   placeholder="Nombre, correo, teléfono o empresa" value="<?= e((string) ($consulta['q'] ?? '')) ?>">
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="etapa">Etapa del embudo</label>
            <select class="form-select" id="etapa">
                <option value="">Todas</option>
                <?php foreach (Datos::etapas() as $etapa): ?>
                    <option><?= e($etapa['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="origen">Origen</label>
            <select class="form-select" id="origen">
                <option value="">Todos</option>
                <option>Formulario</option>
                <option>Liga rastreada</option>
                <option>Portal ASX</option>
                <option>Referido</option>
                <option>Importación</option>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="responsable">Responsable</label>
            <select class="form-select" id="responsable">
                <option value="">Todos</option>
                <option>Karla Domínguez</option>
                <option>Mónica Estrada</option>
                <option>Diego Fuentes</option>
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label class="form-label" for="vista">Vista guardada</label>
            <select class="form-select" id="vista">
                <option>Todos los contactos</option>
                <option>Interesados esta semana</option>
                <option>Sin actividad 30 días</option>
                <option>Puntaje alto sin tarea</option>
            </select>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <p class="text-muted small mb-0">
            <?= e(numero(count($contactos))) ?> de <?= e(numero($consumo['usado'])) ?> contactos ·
            límite del plan: <?= e(numero($consumo['limite'])) ?>
        </p>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary" type="button">Columnas</button>
            <button class="btn btn-sm btn-outline-secondary" type="button">Guardar esta vista</button>
            <?php /* Exportar solo Propietario/Administrador y queda en bitácora (RF-026). */ ?>
            <button class="btn btn-sm btn-outline-secondary" type="button"
                    data-confirmar="Vas a exportar los contactos de la vista filtrada. La exportación queda registrada en la bitácora. ¿Continuar?">
                Exportar CSV
            </button>
        </div>
    </div>

    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0" data-tabla="contactos">
            <caption class="visually-hidden">Contactos de la organización con su etapa, puntaje y última actividad</caption>
            <thead>
                <tr>
                    <th scope="col" style="width:34px">
                        <input class="form-check-input" type="checkbox" aria-label="Seleccionar todos los contactos">
                    </th>
                    <th scope="col">Contacto</th>
                    <th scope="col">Empresa</th>
                    <th scope="col">Etapa</th>
                    <th scope="col">Origen</th>
                    <th scope="col" class="text-end">Valor</th>
                    <th scope="col">Puntaje</th>
                    <th scope="col">Última actividad</th>
                    <th scope="col" class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contactos as $contacto): ?>
                    <tr>
                        <td>
                            <input class="form-check-input" type="checkbox"
                                   aria-label="Seleccionar a <?= e($contacto['nombre_completo']) ?>">
                        </td>
                        <th scope="row" class="fw-normal">
                            <div class="d-flex align-items-center gap-2">
                                <span class="asx-avatar" style="background:<?= e(colorAvatar($contacto['nombre_completo'])) ?>" aria-hidden="true">
                                    <?= e(iniciales($contacto['nombre_completo'])) ?>
                                </span>
                                <span>
                                    <a href="/contactos/ficha?id=<?= e($contacto['id']) ?>" class="fw-bold text-decoration-none">
                                        <?= e($contacto['nombre_completo']) ?>
                                    </a>
                                    <small class="d-block text-muted">
                                        <?= e($contacto['correo'] ?? $contacto['telefono_visible'] ?? '') ?>
                                    </small>
                                </span>
                            </div>
                        </th>
                        <td>
                            <?= e($contacto['empresa']) ?>
                            <small class="d-block text-muted"><?= e($contacto['puesto']) ?></small>
                        </td>
                        <td><span class="asx-etiqueta asx-etiqueta--gris"><?= e($contacto['etapa_embudo']) ?></span></td>
                        <td class="text-muted small"><?= e(ucfirst($contacto['origen'])) ?></td>
                        <td class="text-end"><?= e(pesosCortos($contacto['valor'])) ?></td>
                        <td>
                            <span class="asx-puntaje">
                                <?= (int) $contacto['puntaje'] ?>
                                <span class="asx-puntaje__barra" aria-hidden="true">
                                    <span class="asx-puntaje__relleno" style="width:<?= (int) $contacto['puntaje'] ?>%"></span>
                                </span>
                            </span>
                        </td>
                        <td class="text-muted small"><?= e(haceQue($contacto['ultima_actividad'])) ?></td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false" aria-label="Acciones para <?= e($contacto['nombre_completo']) ?>">⋯</button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="/contactos/ficha?id=<?= e($contacto['id']) ?>">Ver ficha</a></li>
                                    <li><a class="dropdown-item" href="/ligas/nueva?contacto=<?= e($contacto['id']) ?>">Generar liga</a></li>
                                    <li><a class="dropdown-item" href="/tareas?contacto=<?= e($contacto['id']) ?>">Crear tarea</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button class="dropdown-item text-danger" type="button"
                                                data-confirmar="Se borra a <?= e($contacto['nombre_completo']) ?>. El borrado es lógico: puedes restaurarlo durante 30 días desde la papelera. ¿Continuar?">
                                            Borrar
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div hidden data-filtro-vacio="contactos" class="mt-3">
        <?php $vista->parte('vacio', [
            'titulo' => 'Ningún contacto coincide',
            'texto'  => 'Prueba con menos palabras, quita algún filtro, o crea el contacto si todavía no existe.',
            'accion' => 'Crear contacto',
            'ruta'   => '/contactos/nuevo',
        ]); ?>
    </div>
</div>

<div class="asx-nota-privacidad">
    <span aria-hidden="true">🔒</span>
    <div>
        <strong>Consentimiento registrado por contacto.</strong>
        Los contactos sin consentimiento vigente no reciben avisos ni respuestas automáticas.
        Cada otorgamiento y revocación queda como evento inmutable con su texto y versión.
    </div>
</div>
