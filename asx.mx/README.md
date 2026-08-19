# asx.mx

Portal público autocontenido de ASX.

## Decisiones de rendimiento y SEO

- PHP genera HTML útil desde la primera respuesta; no depende de JavaScript para contenido ni navegación.
- CSS local sin fuentes externas, librerías ni framework.
- JavaScript ES nativo menor a 2 KB sin comprimir y cargado como módulo.
- Canonical absoluto y limpio por ruta.
- `?c=` produce `noindex` y `Cache-Control: no-store`, sin cambiar el canonical.
- 404, 410, redirección de barra final y redirección heredada `/landing/{slug}`.
- JSON-LD para `WebSite`, `SearchAction`, `ItemList`, `BreadcrumbList`, `LocalBusiness` y `FAQPage` según la página.
- Open Graph, Twitter Card, sitemap y robots.
- Imagen Open Graph propia de 1200×630 y 108 KB para vistas previas de WhatsApp y redes.
- Página categoría-ciudad sin resultados: `200`, `noindex, follow` y estado vacío útil.
- PWA, recursos locales y respeto a `prefers-reduced-motion`.

Los negocios y categorías son datos demostrativos definidos en `index.php`; no hay conexión a base de datos.
