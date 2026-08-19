<?php
/**
 * Suplantación para soporte (RF-236): motivo, consentimiento, caducidad
 * automática, banner persistente, sin elevar privilegios y bitácora inmutable
 * que separa el actor real del efectivo (E-8).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;
use function Ctrl\haceQue;

$sesiones = [
    ['org' => 'Financiera Del Valle', 'quien' => 'Soporte ASX · Tomás R.', 'motivo' => 'Ticket #4821 · no puede publicar', 'inicio' => date('c', strtotime('-22 minutes')), 'caduca' => date('c', strtotime('+38 minutes')), 'activa' => true],
    ['org' => 'Agencia Enfoque',      'quien' => 'Soporte ASX · Ana M.',   'motivo' => 'Ticket #4790 · revisión de métricas', 'inicio' => date('c', strtotime('-6 hours')),   'caduca' => date('c', strtotime('-5 hours')),  'activa' => false],
    ['org' => 'Hotel Brisa',          'quien' => 'Soporte ASX · Tomás R.', 'motivo' => 'Ticket #4755 · importación fallida',  'inicio' => date('c', strtotime('-2 days')),    'caduca' => date('c', strtotime('-2 days')),   'activa' => false],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Suplantación para soporte',
    'apoyo'        => 'Entrar a la cuenta de un cliente para ayudarle. Requiere motivo, caduca sola, deja banner visible y queda registrada en su bitácora y en la nuestra.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '/admin'], ['texto' => 'Suplantación', 'ruta' => '']],
]); ?>

<div class="alert alert-warning" role="note">
    <strong>Esto no es una puerta trasera.</strong>
    El cliente ve un banner permanente mientras dura la sesión, la sesión caduca sola en 60 minutos, y
    <strong>no se elevan privilegios</strong>: entras con el rol que tenga el usuario, no con más.
    Facturación y secretos quedan fuera de alcance siempre.
</div>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Iniciar una sesión de soporte</h2>

            <form class="row g-3" method="post" action="/admin/suplantacion" novalidate>
                <div class="col-md-6">
                    <label class="form-label" for="supOrg">Organización</label>
                    <select class="form-select" id="supOrg">
                        <?php foreach (Datos::orgsAdmin() as $org): ?>
                            <option><?= e($org['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="supUsuario">Entrar como</label>
                    <select class="form-select" id="supUsuario">
                        <option>El propietario de la cuenta</option>
                        <option>Un administrador</option>
                        <option>Un usuario específico</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="supMotivo">Motivo</label>
                    <input class="form-control" type="text" id="supMotivo" required
                           placeholder="Ticket #0000 · descripción breve del problema">
                    <p class="form-text mb-0">Obligatorio. Aparece en la bitácora del cliente, que él puede leer.</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="supDuracion">Duración</label>
                    <select class="form-select" id="supDuracion">
                        <option>30 minutos</option><option selected>60 minutos</option><option>2 horas</option>
                    </select>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="supConsentimiento" required>
                        <label class="form-check-label" for="supConsentimiento">
                            El cliente autorizó este acceso y tengo constancia en el ticket
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit"
                            data-confirmar="Se registra un acceso de soporte a esta cuenta. El cliente verá un banner mientras dure la sesión y quedará en su bitácora. ¿Continuar?">
                        Iniciar sesión de soporte
                    </button>
                </div>
            </form>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Historial de accesos</h2>

            <div class="asx-tabla-marco">
                <table class="table align-middle mb-0">
                    <caption class="visually-hidden">Sesiones de soporte realizadas</caption>
                    <thead>
                        <tr><th scope="col">Organización</th><th scope="col">Quién entró</th><th scope="col">Motivo</th>
                            <th scope="col">Inició</th><th scope="col">Estado</th><th scope="col" class="text-end"></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sesiones as $sesion): ?>
                            <tr>
                                <th scope="row" class="fw-normal"><?= e($sesion['org']) ?></th>
                                <td class="text-muted small"><?= e($sesion['quien']) ?></td>
                                <td class="text-muted small"><?= e($sesion['motivo']) ?></td>
                                <td class="text-muted small"><?= e(haceQue($sesion['inicio'])) ?></td>
                                <td>
                                    <?php if ($sesion['activa']): ?>
                                        <span class="asx-etiqueta asx-etiqueta--ambar">
                                            Activa · caduca <?= e(haceQue($sesion['caduca'])) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="asx-etiqueta asx-etiqueta--gris">Terminada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ($sesion['activa']): ?>
                                        <button class="btn btn-sm btn-outline-danger" type="button">Terminar ahora</button>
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
            <h2 class="asx-panel__titulo">Qué NO puedes hacer</h2>
            <ul class="list-unstyled mb-0 small">
                <?php foreach (['Ver o cambiar datos de facturación', 'Ver ninguna clave, secreto ni llave de acceso', 'Exportar contactos', 'Borrar datos', 'Cambiar roles del equipo', 'Elevar tus propios permisos'] as $prohibido): ?>
                    <li class="d-flex gap-2 py-2 border-bottom">
                        <span class="text-danger" aria-hidden="true">✗</span><span><?= e($prohibido) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué ve el cliente</h2>
            <div class="alert alert-warning mb-0 py-2 px-3" style="font-size:.84rem">
                <strong>Sesión de soporte.</strong>
                Estás viendo tu cuenta mientras Soporte ASX la revisa contigo. Todo queda en bitácora.
                <span class="d-block mt-1 text-decoration-underline">Terminar</span>
            </div>
            <p class="text-muted small mt-3 mb-0">
                El banner es permanente y el cliente puede cortar la sesión cuando quiera, sin avisarnos.
            </p>
        </div>
    </aside>
</div>
