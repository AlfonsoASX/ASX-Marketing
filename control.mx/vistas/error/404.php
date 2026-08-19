<?php
/**
 * 404 uniforme. No filtra si el recurso existe en otra organización: un
 * identificador ajeno responde igual que uno inexistente (15.1).
 */

declare(strict_types=1);

use function Ctrl\e;
?>

<div class="asx-vacio" style="border-style:solid">
    <p style="font-size:3rem;font-weight:900;color:var(--asx-marca);line-height:1;margin-bottom:6px">404</p>
    <h1 style="font-size:1.3rem;font-weight:800;margin-bottom:8px">Aquí no hay nada</h1>
    <p>
        La dirección que abriste no existe, o el elemento que buscabas se movió o se eliminó.
        Desde el inicio llegas a todo en un par de clics.
    </p>
    <div class="asx-vacio__acciones">
        <a class="btn btn-primary" href="/">Ir al inicio</a>
        <a class="btn btn-outline-secondary" href="/ayuda">Buscar en la ayuda</a>
    </div>
</div>
