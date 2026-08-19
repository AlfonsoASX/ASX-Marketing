<?php
/**
 * `/@{negocio}` · Perfil público de un negocio (RF-170).
 *
 * Todos los datos vienen de la ficha de empresa: se capturan una sola vez en
 * control.mx y aparecen aquí, en cada landing y en las respuestas (principio 6).
 *
 * @var array<string,mixed> $negocio
 * @var \Asx\Vista $vista
 * @var \Asx\Seo   $seo
 */

declare(strict_types=1);

use function Asx\e;
use function Asx\mesYAno;
use function Asx\url;

$landings = $negocio['landings'] ?? [];
$waEnlace = $negocio['whatsapp'] !== null
    ? 'https://wa.me/' . $negocio['whatsapp'] . '?text=' . rawurlencode($negocio['mensaje_whatsapp'])
    : null;
?>

<div class="perfil-cabeza">
    <div class="contenedor">
        <?php $vista->parte('miga', ['seo' => $seo]); ?>

        <div class="perfil-cabeza__fila">
            <img class="perfil-cabeza__icono"
                 src="/img/categorias/<?= e($negocio['icono']) ?>.webp"
                 alt="" aria-hidden="true" width="82" height="82" fetchpriority="high" decoding="async">

            <div style="flex:1;min-width:280px">
                <h1><?= e($negocio['nombre']) ?></h1>
                <p style="color:var(--muted);margin-top:6px">
                    <a href="/<?= e($negocio['categoria']) ?>"><?= e($negocio['categoria_nombre']) ?></a>
                    · <?= e($negocio['ciudad_etiqueta']) ?>
                    <?php if ($negocio['verificado']): ?>
                        · <span class="sello-verificado">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg>
                            Publicación revisada
                        </span>
                    <?php endif; ?>
                </p>

                <?php if ($negocio['calificacion'] !== null): ?>
                    <p style="margin-top:8px;font-size:.92rem;color:var(--muted)">
                        <strong style="color:var(--text)"><?= e((string) $negocio['calificacion']) ?></strong> de 5
                        · <?= e((string) $negocio['resenas']) ?> reseñas
                    </p>
                <?php endif; ?>

                <div class="perfil-cabeza__acciones">
                    <?php if ($waEnlace !== null): ?>
                        <a class="boton boton--verde" href="<?= url($waEnlace) ?>" rel="nofollow noopener" target="_blank" data-asx-wa>
                            Escribir por WhatsApp
                        </a>
                    <?php endif; ?>
                    <?php if ($negocio['telefono'] !== null): ?>
                        <a class="boton boton--linea" href="tel:<?= e(preg_replace('/\s+/', '', $negocio['telefono']) ?? '') ?>">
                            <?= e($negocio['telefono']) ?>
                        </a>
                    <?php endif; ?>
                    <?php if ($negocio['sitio'] !== null): ?>
                        <a class="boton boton--linea" href="<?= url($negocio['sitio']) ?>" rel="nofollow noopener" target="_blank">Sitio web</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="contenedor disposicion-perfil">
    <div>
        <article class="tarjeta">
            <h2>Sobre <?= e($negocio['nombre']) ?></h2>
            <p style="color:var(--muted)"><?= e($negocio['descripcion']) ?></p>
        </article>

        <?php if ($negocio['servicios'] !== []): ?>
            <article class="tarjeta" style="margin-top:16px">
                <h2>Servicios</h2>
                <ul class="chips">
                    <?php foreach ($negocio['servicios'] as $servicio): ?>
                        <li class="chip"><?= e($servicio) ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        <?php endif; ?>

        <?php if ($landings !== []): ?>
            <article class="tarjeta" style="margin-top:16px">
                <h2>Páginas publicadas</h2>
                <p style="color:var(--muted);font-size:.92rem;margin-bottom:16px">
                    Ofertas y servicios con precios y contacto directo.
                </p>
                <div style="display:grid;gap:12px">
                    <?php foreach ($landings as $landing): ?>
                        <a href="/<?= e($landing['slug']) ?>"
                           style="display:block;border:1px solid var(--line);border-radius:var(--radius-sm);padding:14px">
                            <strong style="display:block;color:var(--text)"><?= e($landing['titulo_seo']) ?></strong>
                            <span style="color:var(--muted);font-size:.9rem"><?= e($landing['descripcion_seo']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </article>
        <?php endif; ?>

        <?php if (count($negocio['ciudades_cobertura']) > 1): ?>
            <article class="tarjeta" style="margin-top:16px">
                <h2>Zonas donde atiende</h2>
                <ul class="chips">
                    <?php foreach ($negocio['ciudades_cobertura'] as $slugCiudad): ?>
                        <?php $c = Asx\Datos::ciudadPorSlug($slugCiudad); ?>
                        <?php if ($c !== null): ?>
                            <li>
                                <a class="chip" href="/<?= e($negocio['categoria']) ?>/<?= e($c['slug']) ?>">
                                    <?= e($c['etiqueta']) ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </article>
        <?php endif; ?>

        <?php if (!empty($negocio['lat'])): ?>
            <article class="tarjeta" style="margin-top:16px">
                <h2>Ubicación</h2>
                <?php if ($negocio['direccion'] !== null): ?>
                    <p style="color:var(--muted);margin-bottom:14px"><?= e($negocio['direccion']) ?>, <?= e($negocio['ciudad_etiqueta']) ?></p>
                <?php endif; ?>
                <div class="mapa-marco">
                    <p>Mapa de <?= e($negocio['nombre']) ?><br><small>Se carga al interactuar, para no retrasar la página.</small></p>
                </div>
            </article>
        <?php endif; ?>
    </div>

    <aside class="aparte">
        <div class="tarjeta">
            <h2>Contacto</h2>
            <dl class="lista-datos">
                <?php if ($negocio['telefono'] !== null): ?>
                    <div><dt>Teléfono</dt><dd><a href="tel:<?= e(preg_replace('/\s+/', '', $negocio['telefono']) ?? '') ?>"><?= e($negocio['telefono']) ?></a></dd></div>
                <?php endif; ?>
                <?php if ($waEnlace !== null): ?>
                    <div><dt>WhatsApp</dt><dd><a href="<?= url($waEnlace) ?>" rel="nofollow noopener" target="_blank" data-asx-wa>Enviar mensaje</a></dd></div>
                <?php endif; ?>
                <?php if ($negocio['correo'] !== null): ?>
                    <div><dt>Correo</dt><dd><a href="mailto:<?= e($negocio['correo']) ?>"><?= e($negocio['correo']) ?></a></dd></div>
                <?php endif; ?>
                <?php if ($negocio['direccion'] !== null): ?>
                    <div><dt>Dirección</dt><dd><?= e($negocio['direccion']) ?></dd></div>
                <?php endif; ?>
                <div><dt>Ciudad</dt><dd><?= e($negocio['ciudad_etiqueta']) ?></dd></div>
                <div><dt>En ASX desde</dt><dd><?= e(mesYAno($negocio['desde'])) ?></dd></div>
            </dl>

            <?php if ($waEnlace !== null): ?>
                <a class="boton boton--verde boton--bloque" style="margin-top:18px"
                   href="<?= url($waEnlace) ?>" rel="nofollow noopener" target="_blank" data-asx-wa>
                    Escribir por WhatsApp
                </a>
            <?php endif; ?>
        </div>

        <?php if (!empty($negocio['horarios'])): ?>
            <div class="tarjeta">
                <h2>Horarios</h2>
                <table class="horarios">
                    <caption class="oculto-visual">Horario de atención por día</caption>
                    <tbody>
                        <?php foreach ($negocio['horarios'] as $horario): ?>
                            <tr>
                                <td><?= e($horario['dia']) ?></td>
                                <td<?= $horario['cerrado'] ? ' class="cerrado"' : '' ?>>
                                    <?= $horario['cerrado'] ? 'Cerrado' : e($horario['abre'] . ' – ' . $horario['cierra']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if ($negocio['redes'] !== []): ?>
            <div class="tarjeta">
                <h2>Redes</h2>
                <ul class="chips">
                    <?php foreach ($negocio['redes'] as $red => $enlace): ?>
                        <li><a class="chip" href="<?= url($enlace) ?>" rel="nofollow noopener" target="_blank"><?= e(ucfirst($red)) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="tarjeta">
            <h2 style="font-size:1rem">¿Este negocio es tuyo?</h2>
            <p style="color:var(--muted);font-size:.9rem;margin-bottom:14px">
                Reclama tu perfil para editar tus datos, publicar páginas y ver quién te contacta.
            </p>
            <a class="boton boton--linea boton--bloque" href="<?= e(ASX_CONTROL) ?>/registro?origen=perfil&negocio=<?= e($negocio['slug']) ?>">
                Reclamar mi perfil
            </a>
            <p style="margin-top:12px;font-size:.82rem;text-align:center">
                <a href="/contacto?reporte=<?= e($negocio['slug']) ?>" style="color:var(--muted-2)">Reportar este perfil</a>
                ·
                <a href="/privacidad/<?= e($negocio['slug']) ?>" style="color:var(--muted-2)">Aviso de privacidad</a>
            </p>
        </div>
    </aside>
</div>
