<?php
/**
 * Resumen semanal en lenguaje natural con hallazgos y cambios concretos
 * (RF-144, 2 créditos de IA).
 *
 * Los reportes advierten muestras pequeñas y zonas de baja confianza, y la IA
 * no presenta correlación como causalidad (RF-146).
 *
 * @var \Ctrl\Vista $vista
 */

declare(strict_types=1);

use function Ctrl\e;
use function Ctrl\fechaLarga;
?>

<?php $vista->parte('encabezado', [
    'tituloPagina' => 'Resumen semanal',
    'apoyo'        => 'Qué pasó esta semana y qué conviene cambiar. Escrito en español, no en gráficas.',
    'miga'         => [['texto' => 'Estadísticas', 'ruta' => '/estadisticas'], ['texto' => 'Resumen semanal', 'ruta' => '']],
    'acciones'     => '<button class="btn btn-outline-secondary" type="button">Exportar PDF</button>'
                    . '<button class="btn btn-primary" type="button">Regenerar (2 créditos)</button>',
]); ?>

<div class="asx-rejilla-app">
    <div>
        <div class="asx-panel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="asx-panel__titulo">Semana del 12 al 18 de agosto</h2>
                    <p class="asx-panel__apoyo mb-0">Generado el <?= e(fechaLarga(date('c'))) ?></p>
                </div>
                <span class="asx-etiqueta">Escrito por IA</span>
            </div>

            <div class="asx-resumen">
                <h3>Lo bueno</h3>
                <p>
                    Recibiste <strong>386 contactos nuevos</strong>, 18% más que la semana pasada. La mayor
                    parte vino de «Reparación de celulares», que sigue siendo tu página con más tráfico.
                    «Seguro de auto comparado» convirtió 8.4%, tu mejor tasa: es una página corta, con
                    precios visibles y solo cuatro campos en el formulario.
                </p>

                <h3>Lo que hay que atender</h3>
                <p>
                    En «Obra nueva y remodelación» solo 31% de los visitantes llega a ver el formulario.
                    Está después de la galería y los testimonios, y para entonces ya se fue la mayoría. Las
                    sesiones que sí lo alcanzan convierten bien, así que el problema no es el formulario
                    sino dónde está.
                </p>
                <p>
                    El campo «Presupuesto» concentra 27% del abandono del formulario y es donde la gente
                    tarda más: 27 segundos contra 6 a 14 en los demás campos. Es un dato que puedes
                    preguntar por teléfono.
                </p>

                <h3>Algo que cambió</h3>
                <p>
                    El tiempo promedio en página bajó 4.1%. Coincide con que publicaste la versión 7 de tu
                    página principal el martes, aunque también fue una semana con más tráfico de WhatsApp,
                    que siempre tiene sesiones más cortas. <strong>No podemos afirmar cuál de las dos cosas
                    lo causó</strong>: si quieres saberlo, vale la pena una prueba A/B.
                </p>

                <h3>Los tres cambios que sugerimos</h3>
                <ol>
                    <li>Mueve el formulario de «Obra nueva y remodelación» justo debajo del bloque de precios.</li>
                    <li>Quita el campo «Presupuesto» o déjalo opcional.</li>
                    <li>Sube la pregunta «¿Cuánto tarda la obra?» al cuerpo de la página: recibe 254 clics escondida entre las preguntas frecuentes.</li>
                </ol>
            </div>
        </div>

        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Dónde tenemos poca información</h2>
            <p class="asx-panel__apoyo">
                Cuando hay pocas sesiones, cualquier conclusión es ruido. Estas páginas todavía no dan
                para sacar conclusiones.
            </p>
            <ul class="list-unstyled mb-0 small">
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Cursos de inglés</span><span class="text-muted">31 sesiones · faltan 19 para el mínimo</span>
                </li>
                <li class="d-flex justify-content-between py-2 border-bottom">
                    <span>Lavandería a domicilio</span><span class="text-muted">42 sesiones · faltan 8</span>
                </li>
                <li class="d-flex justify-content-between py-2">
                    <span>Cámaras para empresa</span><span class="text-muted">28 sesiones · faltan 22</span>
                </li>
            </ul>
        </div>
    </div>

    <aside>
        <div class="asx-panel">
            <h2 class="asx-panel__titulo">Que llegue solo</h2>
            <p class="asx-panel__apoyo">Te lo mandamos por correo cada lunes.</p>

            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" id="resumenAuto" checked>
                <label class="form-check-label" for="resumenAuto">Mandarme el resumen cada lunes</label>
            </div>

            <label class="form-label" for="resumenPara">A quiénes</label>
            <select class="form-select" id="resumenPara" multiple size="4">
                <option selected>Karla Domínguez</option>
                <option selected>Paola Rincón</option>
                <option>Mónica Estrada</option>
                <option>Diego Fuentes</option>
            </select>
            <p class="form-text mb-0">Consume 2 créditos de IA por resumen.</p>
        </div>

        <div class="asx-panel">
            <div class="alert alert-primary mb-0 py-2 px-3" role="note">
                <strong>Correlación no es causa.</strong>
                Cuando dos cosas cambian a la vez te lo decimos, pero no afirmamos que una causó la otra.
                Para eso está la prueba A/B.
            </div>
        </div>
    </aside>
</div>

<style>
.asx-resumen h3 { font-size: 1rem; font-weight: 800; margin: 22px 0 8px; }
.asx-resumen h3:first-child { margin-top: 0; }
.asx-resumen p, .asx-resumen li { color: var(--asx-suave); font-size: .94rem; margin-bottom: 10px; }
.asx-resumen strong { color: var(--asx-texto); }
.asx-resumen ol { padding-left: 20px; }
</style>
