<?php
/**
 * Organizaciones del usuario. Un usuario puede pertenecer a varias y cambiar
 * entre ellas sin volver a autenticarse (RF-003).
 *
 * El selector es explícito a propósito: en el modelo de agencia, saber en qué
 * cuenta estás trabajando es la diferencia entre un cliente contento y un
 * incidente grave.
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\colorAvatar;
use function Ctrl\e;
use function Ctrl\iniciales;
use function Ctrl\numero;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Mis organizaciones',
    'apoyo'        => 'Cada organización tiene sus propios contactos, páginas y equipo. Los datos nunca se mezclan entre una y otra.',
    'miga'         => [['texto' => 'Organizaciones', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-primary" type="button">Nueva organización</button>',
]); ?>

<div class="asx-rejilla-3">
    <?php foreach (Datos::organizaciones() as $org): ?>
        <div class="asx-panel <?= $org['activa'] ? 'border-primary border-2' : '' ?>">
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="asx-avatar asx-avatar--lg" style="background:<?= e(colorAvatar($org['nombre'])) ?>" aria-hidden="true">
                    <?= e(iniciales($org['nombre'])) ?>
                </span>
                <div>
                    <strong style="font-size:.98rem"><?= e($org['nombre']) ?></strong>
                    <small class="d-block text-muted"><?= e($org['rol']) ?> · Plan <?= e($org['plan']) ?></small>
                </div>
            </div>

            <dl class="mb-3 small">
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <dt class="fw-normal text-muted">Páginas</dt><dd class="mb-0"><?= (int) $org['landings'] ?></dd>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <dt class="fw-normal text-muted">Contactos</dt><dd class="mb-0"><?= e(numero($org['contactos'])) ?></dd>
                </div>
            </dl>

            <?php if ($org['activa']): ?>
                <span class="btn btn-primary w-100 disabled">Aquí estás</span>
            <?php else: ?>
                <button class="btn btn-outline-primary w-100" type="button">Cambiarme a esta</button>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<div class="asx-panel">
    <h2 class="asx-panel__titulo">Tu plan incluye 5 organizaciones</h2>
    <p class="asx-panel__apoyo mb-3">
        Ya las estás usando todas. Cada organización adicional cuesta $249 al mes.
    </p>
    <a class="btn btn-outline-secondary" href="/plan">Ver mi plan</a>
</div>

<div class="asx-nota-privacidad">
    <span aria-hidden="true">🔒</span>
    <div>
        <strong>Los datos nunca se cruzan.</strong>
        El aislamiento entre organizaciones se aplica a nivel de base de datos, y esa separación se prueba
        de forma automática antes de cada actualización del producto. Ni siquiera con tu propia sesión
        podrías ver datos de una organización a la que no perteneces.
    </div>
</div>
