<?php
/** Confirmación de cierre de sesión. */

declare(strict_types=1);

use function Ctrl\e;
?>

<h1>Sesión cerrada</h1>
<p>Cerramos tu sesión en este dispositivo. Tus datos siguen intactos.</p>

<div class="d-grid gap-2 mb-4">
    <a class="btn btn-primary" href="/entrar">Volver a entrar</a>
    <a class="btn btn-outline-secondary" href="<?= e(CTRL_PORTAL) ?>">Ir al directorio ASX</a>
</div>

<div class="alert alert-light border mb-0" role="note">
    ¿Usaste una computadora compartida? Cierra también la pestaña del navegador.
</div>
