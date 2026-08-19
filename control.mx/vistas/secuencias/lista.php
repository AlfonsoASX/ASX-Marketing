<?php
/**
 * Secuencias de correo (M13, F3). Correo transaccional a leads con proveedor
 * externo y SPF/DKIM/DMARC configurados.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\porcentaje;

$secuencias = [
    ['nombre' => 'Bienvenida al lead',        'correos' => 3, 'dias' => '0, 2, 5',    'inscritos' => 214, 'apertura' => 62.4, 'clic' => 18.2, 'activa' => true],
    ['nombre' => 'Recuperar cotización fría', 'correos' => 4, 'dias' => '7, 14, 21, 30','inscritos' => 86, 'apertura' => 41.8, 'clic' => 9.6,  'activa' => true],
    ['nombre' => 'Post venta y reseña',       'correos' => 2, 'dias' => '7, 30',      'inscritos' => 42,  'apertura' => 71.2, 'clic' => 24.1, 'activa' => true],
    ['nombre' => 'Reactivación anual',        'correos' => 3, 'dias' => '365, 372, 380','inscritos' => 0,  'apertura' => 0,   'clic' => 0,    'activa' => false],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Secuencias de correo',
    'apoyo'        => 'Una serie de correos que salen solos con los días de espera que definas. Solo se mandan a contactos con consentimiento vigente.',
    'miga'         => [['texto' => 'Secuencias', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nueva secuencia</button>',
]); ?>

<div class="asx-panel">
    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Secuencias de correo con su desempeño</caption>
            <thead>
                <tr><th scope="col">Secuencia</th><th scope="col">Correos</th><th scope="col">Días de espera</th>
                    <th scope="col" class="text-end">Inscritos</th><th scope="col" class="text-end">Los abren</th>
                    <th scope="col" class="text-end">Hacen clic</th><th scope="col">Estado</th><th scope="col" class="text-end"></th></tr>
            </thead>
            <tbody>
                <?php foreach ($secuencias as $s): ?>
                    <tr>
                        <th scope="row" class="fw-normal"><?= e($s['nombre']) ?></th>
                        <td><?= (int) $s['correos'] ?></td>
                        <td class="text-muted small"><?= e($s['dias']) ?></td>
                        <td class="text-end"><?= (int) $s['inscritos'] ?></td>
                        <td class="text-end"><?= $s['apertura'] > 0 ? e(porcentaje($s['apertura'])) : '—' ?></td>
                        <td class="text-end"><?= $s['clic'] > 0 ? e(porcentaje($s['clic'])) : '—' ?></td>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--<?= $s['activa'] ? 'verde' : 'gris' ?>">
                                <?= $s['activa'] ? 'Activa' : 'Pausada' ?>
                            </span>
                        </td>
                        <td class="text-end"><button class="btn btn-sm btn-outline-secondary" type="button">Editar</button></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Salud de tu correo</h2>
        <p class="asx-panel__apoyo">Si estas tres cosas no están bien, tus correos van directo a spam.</p>
        <ul class="list-unstyled mb-0 small">
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Autorización de envío (SPF)</span><span class="asx-etiqueta asx-etiqueta--verde">Configurado</span>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Firma digital (DKIM)</span><span class="asx-etiqueta asx-etiqueta--verde">Configurado</span>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Política de dominio (DMARC)</span><span class="asx-etiqueta asx-etiqueta--ambar">Falta</span>
            </li>
            <li class="d-flex justify-content-between py-2">
                <span>Rebotes en los últimos 30 días</span><span class="text-success fw-bold">0.8%</span>
            </li>
        </ul>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Cuándo se sale alguien de la secuencia</h2>
        <ul class="list-unstyled mb-0 small">
            <?php foreach (['Responde el correo', 'Llena otro formulario', 'La tarjeta pasa a Ganado o Perdido', 'Revoca su consentimiento', 'Pide no recibir más correos', 'Su correo rebota dos veces'] as $salida): ?>
                <li class="d-flex gap-2 py-2 border-bottom">
                    <span class="text-muted" aria-hidden="true">→</span><span><?= e($salida) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
