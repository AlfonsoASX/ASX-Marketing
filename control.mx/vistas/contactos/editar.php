<?php
/**
 * Alta y edición de contacto (RF-020, RF-021, RF-022).
 *
 * Se exige al menos correo o teléfono: en México el teléfono es más confiable
 * que el correo, y con uno de los dos basta para deduplicar (D-15, RF-024).
 *
 * @var \Ctrl\Vista $vista
 * @var array<string,mixed> $consulta
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;

$edicion  = isset($consulta['id']);
$contacto = $edicion ? Datos::contacto((string) $consulta['id']) : null;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => $edicion ? 'Editar contacto' : 'Nuevo contacto',
    'apoyo'        => 'Con el teléfono o el correo basta: nosotros detectamos si esta persona ya existe y evitamos el duplicado.',
    'miga'         => [
        ['texto' => 'Contactos', 'ruta' => '/contactos'],
        ['texto' => $edicion ? 'Editar' : 'Nuevo', 'ruta' => ''],
    ],
    'acciones'     => '<a class="btn btn-outline-secondary" href="/contactos">Cancelar</a>'
                    . '<button class="btn btn-primary" type="submit" form="formaContacto">Guardar contacto</button>',
]); ?>

<form id="formaContacto" method="post" action="/contactos" novalidate>
    <div class="asx-rejilla-app">
        <div>
            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Quién es</h2>
                <p class="asx-panel__apoyo">Los datos que aparecen en su ficha y en tus mensajes.</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="nombre">Nombre <span class="text-danger" aria-hidden="true">*</span></label>
                        <input class="form-control" type="text" id="nombre" name="nombre" required
                               value="<?= e($contacto['nombre'] ?? '') ?>" autocomplete="given-name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="apellidos">Apellidos</label>
                        <input class="form-control" type="text" id="apellidos" name="apellidos"
                               value="<?= e($contacto['apellidos'] ?? '') ?>" autocomplete="family-name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="correo">Correo</label>
                        <input class="form-control" type="email" id="correo" name="correo"
                               value="<?= e($contacto['correo'] ?? '') ?>" autocomplete="email"
                               aria-describedby="ayudaContacto">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="telefono">Teléfono o WhatsApp</label>
                        <input class="form-control" type="tel" id="telefono" name="telefono" inputmode="tel"
                               value="<?= e($contacto['telefono_visible'] ?? '') ?>" placeholder="55 1234 5678"
                               aria-describedby="ayudaContacto">
                    </div>
                    <div class="col-12">
                        <p class="form-text mb-0" id="ayudaContacto">
                            Necesitamos al menos uno de los dos. El teléfono se guarda en formato internacional
                            (+52) automáticamente: escríbelo como quieras.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="empresa">Empresa</label>
                        <input class="form-control" type="text" id="empresa" name="empresa"
                               value="<?= e($contacto['empresa'] ?? '') ?>" list="listaEmpresas">
                        <datalist id="listaEmpresas">
                            <?php foreach (Datos::empresas() as $empresa): ?>
                                <option value="<?= e($empresa['nombre']) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="puesto">Puesto</label>
                        <input class="form-control" type="text" id="puesto" name="puesto"
                               value="<?= e($contacto['puesto'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="ciudad">Ciudad</label>
                        <input class="form-control" type="text" id="ciudad" name="ciudad"
                               value="<?= e($contacto['ciudad'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="rolEmpresa">Su papel en la empresa</label>
                        <select class="form-select" id="rolEmpresa" name="rol_empresa">
                            <option value="">Sin especificar</option>
                            <option>Decisor</option>
                            <option>Operativo</option>
                            <option>Facturación</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Propiedades propias</h2>
                <p class="asx-panel__apoyo">
                    Los campos que tú creaste para tu negocio.
                    <a href="/contactos/propiedades">Administrarlos</a>
                </p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="p1">Presupuesto aproximado</label>
                        <input class="form-control" type="text" id="p1" name="p_presupuesto" inputmode="decimal" placeholder="$ 0.00">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="p2">Tipo de proyecto</label>
                        <select class="form-select" id="p2" name="p_tipo">
                            <option value="">Elige una opción</option>
                            <option>Obra nueva</option>
                            <option>Remodelación</option>
                            <option>Ampliación</option>
                            <option>Mantenimiento</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="p3">Fecha estimada de inicio</label>
                        <input class="form-control" type="date" id="p3" name="p_inicio">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="p4">Cómo nos conoció</label>
                        <input class="form-control" type="text" id="p4" name="p_conocio">
                    </div>
                </div>
            </div>
        </div>

        <aside>
            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Seguimiento</h2>

                <div class="mb-3">
                    <label class="form-label" for="responsable">Responsable</label>
                    <select class="form-select" id="responsable" name="responsable">
                        <option>Karla Domínguez</option>
                        <option>Mónica Estrada</option>
                        <option>Diego Fuentes</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="etapaVida">Etapa del ciclo de vida</label>
                    <select class="form-select" id="etapaVida" name="etapa_vida">
                        <option value="lead">Lead</option>
                        <option value="oportunidad">Oportunidad</option>
                        <option value="cliente">Cliente</option>
                        <option value="perdido">Perdido</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="origenContacto">Origen</label>
                    <select class="form-select" id="origenContacto" name="origen">
                        <option value="manual">Captura manual</option>
                        <option value="formulario">Formulario</option>
                        <option value="referido">Referido</option>
                        <option value="portal">Portal ASX</option>
                        <option value="importacion">Importación</option>
                    </select>
                </div>

                <div class="mb-0">
                    <label class="form-label" for="etiquetasContacto">Etiquetas</label>
                    <input class="form-control" type="text" id="etiquetasContacto" name="etiquetas"
                           placeholder="Separadas por coma" aria-describedby="ayudaEtiquetas">
                    <p class="form-text mb-0" id="ayudaEtiquetas">Ejemplo: prioridad alta, campaña agosto</p>
                </div>
            </div>

            <div class="asx-panel">
                <h2 class="asx-panel__titulo">Consentimiento</h2>
                <p class="asx-panel__apoyo">
                    Sin evidencia de consentimiento no se le mandan avisos ni respuestas automáticas.
                </p>

                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="consentimiento" name="consentimiento" value="1">
                    <label class="form-check-label" for="consentimiento">
                        Me autorizó a contactarlo comercialmente
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="origenConsentimiento">¿Dónde lo autorizó?</label>
                    <select class="form-select" id="origenConsentimiento" name="origen_consentimiento">
                        <option value="manual">Me lo dijo directamente</option>
                        <option value="formulario">Llenó un formulario</option>
                        <option value="importacion">Estaba en la lista que importé</option>
                    </select>
                </div>

                <div class="asx-nota-privacidad">
                    <span aria-hidden="true">🔒</span>
                    <div>Queda registrado como evento inmutable, con fecha, texto, versión del aviso y origen.</div>
                </div>
            </div>

            <?php if ($edicion): ?>
                <div class="asx-panel">
                    <h2 class="asx-panel__titulo">Zona delicada</h2>
                    <p class="asx-panel__apoyo">
                        El borrado es lógico: el contacto se puede restaurar durante 30 días desde la papelera.
                    </p>
                    <button class="btn btn-outline-danger w-100" type="button"
                            data-confirmar="Se borra este contacto y sale de tus listas y tu embudo. Puedes restaurarlo durante 30 días. ¿Continuar?">
                        Borrar contacto
                    </button>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</form>
