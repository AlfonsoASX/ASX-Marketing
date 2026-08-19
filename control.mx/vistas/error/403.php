<?php
/**
 * 403 · El rol del usuario no alcanza esta pantalla.
 *
 * Se explica QUÉ pasó y CÓMO resolverlo, en español (CT-06). La decisión real
 * la toman RLS y el servidor; esto solo la comunica.
 */

declare(strict_types=1);

use Ctrl\Datos;
use function Ctrl\e;

$usuario = Datos::usuario();
?>

<div class="asx-vacio" style="border-style:solid">
    <div class="asx-vacio__icono" aria-hidden="true">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
            <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
    </div>
    <h1 style="font-size:1.3rem;font-weight:800;margin-bottom:8px">Tu rol no incluye esta pantalla</h1>
    <p>
        Entraste como <strong><?= e(ucfirst($usuario['rol'])) ?></strong> y esta sección está reservada
        para roles con más permisos. Si necesitas entrar, pídele a un Administrador o al Propietario
        de <?= e(Datos::organizacion()['nombre']) ?> que te cambie el rol.
    </p>
    <div class="asx-vacio__acciones">
        <a class="btn btn-primary" href="/">Volver al inicio</a>
        <a class="btn btn-outline-secondary" href="/equipo">Ver quién administra la cuenta</a>
    </div>
</div>
