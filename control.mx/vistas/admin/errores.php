<?php
/**
 * Registro de errores agrupados por huella, con frecuencia y alertas
 * (RF-237).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\haceQue;

$errores = [
    ['huella' => 'a3f9c2', 'mensaje' => 'Tiempo de espera agotado al llamar al proveedor de IA',      'donde' => 'ai/generar-landing',   'veces' => 42, 'orgs' => 12, 'ultima' => date('c', strtotime('-18 minutes')), 'nivel' => 'aviso'],
    ['huella' => 'b7d1e8', 'mensaje' => 'Dirección ya ocupada al publicar (conflicto de slug)',        'donde' => 'land/publicar',        'veces' => 18, 'orgs' => 15, 'ultima' => date('c', strtotime('-2 hours')),    'nivel' => 'aviso'],
    ['huella' => 'c2a4f1', 'mensaje' => 'Imagen rechazada: el archivo no es del tipo que dice ser',    'donde' => 'land/subir-imagen',    'veces' => 9,  'orgs' => 7,  'ultima' => date('c', strtotime('-5 hours')),    'nivel' => 'aviso'],
    ['huella' => 'd8e3b6', 'mensaje' => 'Rebote de correo transaccional (buzón inexistente)',          'donde' => 'correo/aviso-lead',    'veces' => 6,  'orgs' => 4,  'ultima' => date('c', strtotime('-9 hours')),    'nivel' => 'aviso'],
    ['huella' => 'e1c7a9', 'mensaje' => 'Consulta de heatmap lenta: 1.8 s con 3 meses de datos',       'donde' => 'track/heatmap',        'veces' => 3,  'orgs' => 2,  'ultima' => date('c', strtotime('-1 day')),      'nivel' => 'critico'],
    ['huella' => 'f4b2d5', 'mensaje' => 'Evento descartado por esquema inválido',                      'donde' => 'track/ingesta',        'veces' => 214,'orgs' => 38, 'ultima' => date('c', strtotime('-4 minutes')),  'nivel' => 'info'],
];
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Registro de errores',
    'apoyo'        => 'Agrupados por huella, no uno por uno. Lo que importa es cuántas veces se repite y a cuántas organizaciones afecta.',
    'miga'         => [['texto' => 'Panel ASX', 'ruta' => '/admin'], ['texto' => 'Errores', 'ruta' => '']],
]); ?>

<div class="asx-panel">
    <div class="d-flex gap-2 flex-wrap mb-3">
        <button class="btn btn-sm btn-primary" type="button">Últimas 24 horas</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">7 días</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">Solo críticos</button>
        <button class="btn btn-sm btn-outline-secondary" type="button">Sin resolver</button>
    </div>

    <div class="asx-tabla-marco asx-tabla-marco--ancha">
        <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Errores agrupados por huella con su frecuencia</caption>
            <thead>
                <tr><th scope="col">Huella</th><th scope="col">Qué pasó</th><th scope="col">Dónde</th>
                    <th scope="col" class="text-end">Veces</th><th scope="col" class="text-end">Organizaciones</th>
                    <th scope="col">Última vez</th><th scope="col">Nivel</th></tr>
            </thead>
            <tbody>
                <?php foreach ($errores as $error): ?>
                    <tr>
                        <th scope="row" class="fw-normal"><code style="font-size:.78rem"><?= e($error['huella']) ?></code></th>
                        <td style="font-size:.88rem"><?= e($error['mensaje']) ?></td>
                        <td class="text-muted small"><code style="font-size:.76rem"><?= e($error['donde']) ?></code></td>
                        <td class="text-end fw-bold"><?= (int) $error['veces'] ?></td>
                        <td class="text-end"><?= (int) $error['orgs'] ?></td>
                        <td class="text-muted small"><?= e(haceQue($error['ultima'])) ?></td>
                        <td>
                            <span class="asx-etiqueta asx-etiqueta--<?= $error['nivel'] === 'critico' ? 'roja' : ($error['nivel'] === 'aviso' ? 'ambar' : 'gris') ?>">
                                <?= e(ucfirst($error['nivel'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="asx-rejilla-2">
    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Alertas configuradas</h2>
        <p class="asx-panel__apoyo">Cada alerta tiene su procedimiento escrito y su responsable.</p>
        <ul class="list-unstyled mb-0 small">
            <?php foreach ([['Portal caído', 'Inmediata'], ['Cola de eventos con más de 5 minutos de retraso', 'Inmediata'], ['Publicación fallida', 'Inmediata'], ['Gasto de IA sobre el presupuesto diario', 'Diaria'], ['Error de aislamiento entre organizaciones', 'Inmediata y crítica']] as $alerta): ?>
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span><?= e($alerta[0]) ?></span><span class="text-muted"><?= e($alerta[1]) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="asx-panel">
        <h2 class="asx-panel__titulo">Vigilancia continua</h2>
        <p class="asx-panel__apoyo">Revisiones automáticas desde fuera, para detectar caídas antes que los clientes.</p>
        <ul class="list-unstyled mb-0 small">
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Portada, categoría, perfil, página y formulario</span><span class="text-muted">Cada 5 min</span>
            </li>
            <li class="d-flex justify-content-between py-2 border-bottom">
                <span>Publicar y despublicar en cuenta interna</span><span class="text-muted">Cada hora</span>
            </li>
            <li class="d-flex justify-content-between py-2">
                <span>Contrato de rutas completo</span><span class="text-muted">Cada actualización</span>
            </li>
        </ul>
    </div>
</div>

<div class="asx-nota-privacidad">
    <span aria-hidden="true">🔒</span>
    <div>
        <strong>Ningún dato personal en los registros.</strong>
        Los errores guardan identificador de petición, organización, ruta y duración. Nunca el contenido
        de un formulario, ni credenciales, ni datos de contacto.
    </div>
</div>
