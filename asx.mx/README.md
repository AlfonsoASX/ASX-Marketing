# asx.mx

Portal público autocontenido de ASX.

## Decisiones de rendimiento y SEO

- PHP genera HTML útil desde la primera respuesta; no depende de JavaScript para contenido ni navegación.
- CSS local sin fuentes externas, librerías ni framework.
- JavaScript ES nativo sin dependencias y cargado como módulo.
- Las 22 categorías y sus imágenes se tomaron de la referencia oficial; los WebP de 160×160 suman menos de 140 KB y se sirven localmente.
- Portada orientada a descubrimiento: categorías, landings recientes y negocios recientes, en ese orden.
- Cada ficha de landing presenta una miniatura horizontal 600×315, título, descripción y responsable antes de abrir la página.
- Las landings publicadas usan un documento y CSS independientes (`landing.css`): no cargan la cabecera, el pie, `site.css` ni `site.js` del portal. Se incluyen seis identidades visuales autónomas.
- `/ingresar` y `/cuenta` representan la cuenta de visitante, con favoritos e historial local; ASX no muestra controles para crear o administrar páginas.
- Canonical absoluto y limpio por ruta.
- `?c=` produce `noindex` y `Cache-Control: no-store`, sin cambiar el canonical.
- 404, 410, redirección de barra final y redirección heredada `/landing/{slug}`.
- JSON-LD para `WebSite`, `SearchAction`, `ItemList`, `BreadcrumbList`, `LocalBusiness` y `FAQPage` según la página.
- Open Graph, Twitter Card, sitemap y robots.
- Imagen Open Graph propia de 1200×630 y 108 KB para vistas previas de WhatsApp y redes.
- Página categoría-ciudad sin resultados: `200`, `noindex, follow` y estado vacío útil.
- PWA, recursos locales y respeto a `prefers-reduced-motion`.

Los negocios, landings y la sesión son demostrativos; todavía no hay conexión a base de datos. La contraseña escrita en la interfaz no se almacena. La persistencia de favoritos e historial usa `localStorage` hasta conectar la cuenta compartida con Supabase. Las miniaturas de landing se sirven localmente y las seis juntas pesan aproximadamente 132 KB.
