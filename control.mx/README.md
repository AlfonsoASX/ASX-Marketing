# control.mx

Aplicación Control.mx autocontenida. Todas las interfaces usan datos demostrativos y acciones locales; no hay conexión a Supabase ni otro servicio.

## Arquitectura de interfaz

- PHP 8.2+ con front controller.
- CSS con capas, tokens, responsive desde 390 px y modo oscuro.
- JavaScript ES nativo con Custom Elements (`asx-toast`, `asx-modal`, `asx-command`).
- Sin framework, transpilación, CDN, fuentes externas o dependencias de ejecución.
- `noindex, nofollow` en HTML y encabezado HTTP.
- Navegación móvil, buscador rápido, modales, toasts, filtros, editor por bloques, constructor de formularios y Kanban interactivo.
- PWA con shell local.

La estructura visual usa como punto de partida los patrones de la carpeta `plantilla/` —sidebar, topbar, paneles, tablas, estados y tableros—, reimplementados con recursos ligeros y accesibles.

