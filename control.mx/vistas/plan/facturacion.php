<?php
/**
 * Facturación (RF-304). Stripe con tarjeta, OXXO y SPEI. CFDI manual en v1.
 *
 * Esta pantalla NUNCA maneja el número de tarjeta: los datos de pago se
 * capturan en el formulario del procesador, no aquí.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\fechaLarga;
use function Ctrl\pesos;

$cobros = [
    ['fecha' => '2026-08-14', 'concepto' => 'Plan Agencia · agosto',       'monto' => 1599.00, 'estado' => 'pagado',    'cfdi' => true],
    ['fecha' => '2026-07-14', 'concepto' => 'Plan Agencia · julio',        'monto' => 1599.00, 'estado' => 'pagado',    'cfdi' => true],
    ['fecha' => '2026-06-14', 'concepto' => 'Plan Crece · junio',          'monto' => 799.00,  'estado' => 'pagado',    'cfdi' => true],
    ['fecha' => '2026-05-14', 'concepto' => 'Plan Crece · mayo',           'monto' => 799.00,  'estado' => 'pagado',    'cfdi' => true],
    ['fecha' => '2026-04-14', 'concepto' => 'Plan Crece · abril',          'monto' => 799.00,  'estado' => 'pagado',    'cfdi' => false],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Facturación',
    'apoyo'        => 'Tu método de pago, tus datos fiscales y todos tus comprobantes.',
    'miga'         => [['texto' => 'Plan', 'ruta' => '/plan'], ['texto' => 'Facturación', 'ruta' => '']],
]); ?>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Método de pago</h2>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <span class="asx-tarjeta-icono" aria-hidden="true">VISA</span>
                    <div>
                        <strong style="font-size:.94rem">Visa terminada en 4242</strong>
                        <small class="d-block text-muted">Vence 09/2029</small>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <span class="asx-etiqueta asx-etiqueta--verde">Principal</span>
                    <button class="btn btn-sm btn-outline-secondary" type="button">Cambiar</button>
                </div>
            </div>

            <p class="text-muted small mt-3 mb-2">También puedes pagar con:</p>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-sm btn-outline-secondary" type="button">Agregar otra tarjeta</button>
                <button class="btn btn-sm btn-outline-secondary" type="button">Pagar en OXXO</button>
                <button class="btn btn-sm btn-outline-secondary" type="button">Transferencia SPEI</button>
            </div>

            <div class="asx-nota-privacidad mt-3">
                <span aria-hidden="true">🔒</span>
                <div>
                    Los datos de tu tarjeta se capturan directamente en el formulario del procesador de
                    pagos. ASX nunca ve ni almacena el número completo.
                </div>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Historial de cobros</h2>

            <div class="asx-tabla-marco">
                <table class="table align-middle mb-0">
                    <caption class="visually-hidden">Cobros realizados con su comprobante fiscal</caption>
                    <thead>
                        <tr><th scope="col">Fecha</th><th scope="col">Concepto</th>
                            <th scope="col" class="text-end">Monto</th><th scope="col">Estado</th>
                            <th scope="col" class="text-end">Comprobantes</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cobros as $cobro): ?>
                            <tr>
                                <th scope="row" class="fw-normal text-muted small"><?= e(fechaLarga($cobro['fecha'])) ?></th>
                                <td style="font-size:.9rem"><?= e($cobro['concepto']) ?></td>
                                <td class="text-end fw-bold"><?= e(pesos($cobro['monto'])) ?></td>
                                <td><span class="asx-etiqueta asx-etiqueta--verde">Pagado</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-secondary" type="button">Recibo</button>
                                    <?php if ($cobro['cfdi']): ?>
                                        <button class="btn btn-sm btn-outline-secondary" type="button">CFDI</button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-primary" type="button">Pedir CFDI</button>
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
            <h2 class="asx-panel__titulo">Datos fiscales</h2>
            <p class="asx-panel__apoyo">Con estos emitimos tu CFDI.</p>

            <form class="row g-3" method="post" action="/plan/facturacion" novalidate>
                <div class="col-12">
                    <label class="form-label" for="facRazon">Razón social</label>
                    <input class="form-control" type="text" id="facRazon" value="Enfoque Digital SA de CV">
                </div>
                <div class="col-12">
                    <label class="form-label" for="facRfc">RFC</label>
                    <input class="form-control" type="text" id="facRfc" value="EDI210415AB1" maxlength="13" style="text-transform:uppercase">
                </div>
                <div class="col-12">
                    <label class="form-label" for="facCp">Código postal fiscal</label>
                    <input class="form-control" type="text" id="facCp" value="66220" inputmode="numeric" maxlength="5">
                </div>
                <div class="col-12">
                    <label class="form-label" for="facRegimen">Régimen fiscal</label>
                    <select class="form-select" id="facRegimen">
                        <option>601 · General de Ley Personas Morales</option>
                        <option>612 · Personas Físicas con Actividades Empresariales</option>
                        <option>626 · RESICO</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="facUso">Uso del CFDI</label>
                    <select class="form-select" id="facUso">
                        <option>G03 · Gastos en general</option>
                        <option>G01 · Adquisición de mercancías</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="facCorreo">Correo para facturas</label>
                    <input class="form-control" type="email" id="facCorreo" value="facturas@agenciaenfoque.mx">
                </div>
                <div class="col-12">
                    <button class="btn btn-primary w-100" type="submit">Guardar datos fiscales</button>
                </div>
            </form>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Cancelar la suscripción</h2>
            <p class="asx-panel__apoyo mb-3">
                Sin penalización. Sigues teniendo acceso hasta el final del periodo que ya pagaste, y tus
                datos quedan exportables.
            </p>
            <button class="btn btn-outline-danger w-100" type="button"
                    data-confirmar="Tu plan sigue activo hasta el 14 de septiembre. Después pasas al plan Gratis y lo que exceda sus límites queda en solo lectura. No se borra nada. ¿Continuar?">
                Cancelar suscripción
            </button>
        </div>
    </aside>
</div>

<style>
.asx-tarjeta-icono {
    width: 52px; height: 34px; border-radius: 6px;
    background: var(--asx-marca); color: #fff;
    display: grid; place-items: center;
    font-size: .68rem; font-weight: 900; letter-spacing: .04em;
}
</style>
