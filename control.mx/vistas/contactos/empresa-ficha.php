<?php
/**
 * Ficha de una empresa con sus contactos asociados y su papel (RF-027).
 *
 * @var \Ctrl\Vista $vista
 * @var array<string,mixed> $consulta
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\colorAvatar;
use function Ctrl\e;
use function Ctrl\iniciales;
use function Ctrl\pesos;

$empresas = Datos::empresas();
$id = (string) ($consulta['id'] ?? 'emp_01');
$empresa = $empresas[0];
foreach ($empresas as $candidata) {
    if ($candidata['id'] === $id) { $empresa = $candidata; break; }
}

$asociados = array_slice(array_filter(
    Datos::contactos(),
    static fn(array $c): bool => $c['empresa'] === $empresa['nombre']
), 0, 6);

if ($asociados === []) {
    $asociados = array_slice(Datos::contactos(), 0, 3);
}

$papeles = ['Decisor', 'Operativo', 'Facturación'];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => $empresa['nombre'],
    'apoyo'        => $empresa['sector'] . ' · ' . $empresa['ciudad'],
    'miga'         => [
        ['texto' => 'Contactos', 'ruta' => '/contactos'],
        ['texto' => 'Empresas', 'ruta' => '/empresas'],
        ['texto' => $empresa['nombre'], 'ruta' => ''],
    ],
    'acciones'     => '<button class="btn btn-outline-secondary" type="button">Editar</button>'
                    . '<button class="btn btn-primary" type="button">Asociar contacto</button>',
]); ?>

<div class="asx-rejilla-app">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Personas de esta empresa</h2>
        <p class="asx-panel__apoyo">Quién decide, quién opera y quién paga.</p>

        <div class="asx-tabla-marco">
            <table class="table align-middle mb-0">
                <caption class="visually-hidden">Contactos asociados a la empresa con su papel</caption>
                <thead><tr><th scope="col">Contacto</th><th scope="col">Puesto</th><th scope="col">Papel</th><th scope="col" class="text-end"></th></tr></thead>
                <tbody>
                    <?php foreach ($asociados as $i => $contacto): ?>
                        <tr>
                            <th scope="row" class="fw-normal">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="asx-avatar" style="background:<?= e(colorAvatar($contacto['nombre_completo'])) ?>" aria-hidden="true">
                                        <?= e(iniciales($contacto['nombre_completo'])) ?>
                                    </span>
                                    <a href="/contactos/ficha?id=<?= e($contacto['id']) ?>" class="fw-bold text-decoration-none">
                                        <?= e($contacto['nombre_completo']) ?>
                                    </a>
                                </div>
                            </th>
                            <td class="text-muted"><?= e($contacto['puesto']) ?></td>
                            <td><span class="asx-etiqueta"><?= e($papeles[$i % 3]) ?></span></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="/contactos/ficha?id=<?= e($contacto['id']) ?>">Ver ficha</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <aside class="asx-panel">
        <h2 class="asx-panel__titulo">Datos de la empresa</h2>
        <dl class="mb-0">
            <?php
            $campos = [
                ['Sector', $empresa['sector']], ['Ciudad', $empresa['ciudad']],
                ['RFC', $empresa['rfc']], ['Sitio', $empresa['sitio'] ?? '—'],
                ['Contactos', (string) $empresa['contactos']],
                ['Valor en embudo', pesos($empresa['valor'])],
            ];
            ?>
            <?php foreach ($campos as $campo): ?>
                <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                    <dt class="text-muted fw-normal small"><?= e($campo[0]) ?></dt>
                    <dd class="mb-0 text-end small"><?= e((string) $campo[1]) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </aside>
</div>
