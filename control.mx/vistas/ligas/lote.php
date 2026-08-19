<?php
/**
 * Generación por lote para una lista, con exportación CSV en menos de 20
 * segundos para 250 contactos (RF-112).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Generar ligas por lote',
    'apoyo'        => 'Una liga distinta para cada persona de una lista, en un solo paso. Descargas el CSV y mandas los mensajes desde donde quieras.',
    'miga'         => [['texto' => 'Ligas rastreadas', 'ruta' => '/ligas'], ['texto' => 'Por lote', 'ruta' => '']],
]); ?>

<div class="asx-rejilla-app">
    <form method="post" action="/ligas/lote" novalidate>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">A quiénes</h2>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="loteLista">Lista</label>
                    <select class="form-select" id="loteLista" name="lista">
                        <option>Interesados esta semana (84 contactos)</option>
                        <option>Prospectos agosto (512 contactos)</option>
                        <option>Abrieron y no contestaron (47 contactos)</option>
                        <option>Sin actividad 30 días (318 contactos)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="lotePagina">Página</label>
                    <select class="form-select" id="lotePagina" name="landing">
                        <option>Obra nueva y remodelación</option>
                        <option>Reparación de celulares</option>
                        <option>Jardín de bodas</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="loteCampana">Campaña</label>
                    <input class="form-control" type="text" id="loteCampana" name="campana" value="agosto-remodelacion">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="loteCaduca">Vencen en</label>
                    <select class="form-select" id="loteCaduca" name="caducidad">
                        <option value="30">30 días</option>
                        <option value="90" selected>90 días</option>
                        <option value="180">180 días</option>
                    </select>
                </div>
            </div>

            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" id="reutilizar" checked>
                <label class="form-check-label" for="reutilizar">
                    Reutilizar la liga si ya existe para ese contacto y esa página
                </label>
                <p class="form-text mb-0">
                    Recomendado: así el historial de aperturas se mantiene junto en vez de partirse en dos.
                </p>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Qué vas a recibir</h2>
            <p class="asx-panel__apoyo">
                Un CSV con nombre, teléfono y la liga de cada persona. Es la única vez que el texto
                completo de cada liga sale del sistema.
            </p>

            <div class="asx-tabla-marco">
                <table class="table table-sm align-middle mb-0">
                    <caption class="visually-hidden">Ejemplo del archivo que se descarga</caption>
                    <thead><tr><th scope="col">nombre</th><th scope="col">telefono</th><th scope="col">liga</th></tr></thead>
                    <tbody class="font-monospace" style="font-size:.78rem">
                        <tr><td>Luis Hernández Pérez</td><td>+525512340001</td><td>asx.mx/…?c=K3fN9pQ2rS7tV4wX1yZ6bC</td></tr>
                        <tr><td>Mónica Salazar Ruiz</td><td>+529981230002</td><td>asx.mx/…?c=A8bC2dE5fG9hJ3kL6mN1pQ</td></tr>
                        <tr><td>Roberto Aguilar M.</td><td>+522224560003</td><td>asx.mx/…?c=X4yZ7aB1cD8eF2gH5jK9lM</td></tr>
                        <tr class="text-muted"><td colspan="3">… 81 filas más</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end flex-wrap">
            <a class="btn btn-outline-secondary" href="/ligas">Cancelar</a>
            <button class="btn btn-primary" type="submit">Generar 84 ligas y descargar CSV</button>
        </div>
    </form>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Guarda bien ese archivo</h2>
            <p class="asx-panel__apoyo mb-0">
                Cada liga del CSV identifica a una persona concreta. Trátalo como tratarías tu lista de
                clientes: no lo subas a servicios públicos ni lo mandes a quien no deba tenerlo.
            </p>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Lotes anteriores</h2>
            <?php foreach ([['Prospectos agosto', 512, '14/08/2026'], ['Interesados julio', 84, '02/08/2026'], ['Expo julio', 92, '18/07/2026']] as $lote): ?>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span>
                        <strong style="font-size:.9rem"><?= e($lote[0]) ?></strong>
                        <small class="d-block text-muted"><?= (int) $lote[1] ?> ligas · <?= e($lote[2]) ?></small>
                    </span>
                    <button class="btn btn-sm btn-link p-0" type="button">Ver</button>
                </div>
            <?php endforeach; ?>
        </div>
    </aside>
</div>
