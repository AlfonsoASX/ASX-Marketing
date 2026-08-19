<?php
/**
 * Pie del portal. Los enlaces a categorías son enlaces internos reales: son
 * parte del SEO compuesto del dominio (ciclo de crecimiento 2).
 */

declare(strict_types=1);

use Asx\Datos;
use function Asx\e;

$categoriasPie = array_slice(Datos::categoriasConNegocios(), 0, 8);
?>
<footer class="pie">
    <div class="contenedor">
        <div class="pie__rejilla">
            <div class="pie__marca">
                <img src="/img/logoasx.png" alt="ASX" width="96" height="30" loading="lazy">
                <p>El directorio donde cada negocio mexicano administra su propia página: sus servicios, sus precios y su WhatsApp, sin intermediarios ni comisiones.</p>
            </div>

            <div>
                <h3>Explorar</h3>
                <ul>
                    <?php foreach ($categoriasPie as $categoria): ?>
                        <li><a href="/<?= e($categoria['slug']) ?>"><?= e($categoria['nombre']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="/categorias"><strong>Ver las <?= count(Datos::categorias()) ?> categorías</strong></a></li>
                </ul>
            </div>

            <div>
                <h3>Para negocios</h3>
                <ul>
                    <li><a href="/crear">Crear mi página gratis</a></li>
                    <li><a href="/precios">Precios y planes</a></li>
                    <li><a href="/nosotros">Qué es ASX</a></li>
                    <li><a href="<?= e(ASX_CONTROL) ?>/entrar">Entrar a mi cuenta</a></li>
                </ul>
            </div>

            <div>
                <h3>Legal</h3>
                <ul>
                    <li><a href="/privacidad">Aviso de privacidad</a></li>
                    <li><a href="/privacidad#arco">Derechos ARCO</a></li>
                    <li><a href="/terminos">Términos y condiciones</a></li>
                    <li><a href="/contacto">Reportar contenido</a></li>
                </ul>
            </div>
        </div>

        <div class="pie__base">
            <span>&copy; <?= date('Y') ?> ASX. Hecho en México.</span>
            <span>Precios en pesos mexicanos, IVA incluido.</span>
        </div>
    </div>
</footer>
