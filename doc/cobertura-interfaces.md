# Cobertura de interfaces

Esta matriz audita la entrega contra la especificación v2.0 con el alcance acordado: **todas las interfaces, todavía sin conexión a base de datos**. Requisitos transaccionales, RLS, Supabase, correo, IA real, pagos, cron y persistencia quedan representados en UI, pero no ejecutados.

## ASX.mx — portal público

| Área | Rutas / interfaz | Cobertura visible |
|---|---|---|
| Portada | `/` | 22 categorías oficiales, landings recientes y negocios recientes, en ese orden |
| Categorías | `/categorias`, `/comida-y-bebidas`, etc. | Taxonomía e imágenes de referencia, galería, filtros y estado vacío |
| Categoría + ciudad | `/salud-y-bienestar/merida-yucatan` | Breadcrumb, listado, canonical; variante sin resultados `noindex` |
| Perfil de negocio | `/@clinica-nova` | Datos, horario, WhatsApp, servicios, landings, JSON-LD LocalBusiness |
| Landings publicadas | `/transformacion-digital`, `/consultoriohomeopaticovizcaino`, `/ruta-charra`, `/mejor-hosting-mexico`, `/metricool`, `/lozzania` | Ficha con preview 600×315, título y descripción; HTML/CSS SSR independiente del portal, seis temas, metadatos sociales y datos estructurados |
| Liga rastreada | `/impulsa-tu-negocio?c=…` | Página normal, canonical limpio, `noindex`, `no-store` |
| Buscar | `/buscar` | Consulta, resultados, estado útil, siempre `noindex` |
| Cuenta visitante | `/ingresar`, `/cuenta` | Sesión de interfaz, favoritos e historial persistentes en el dispositivo; sin controles de publicación |
| Legal | `/privacidad`, `/terminos`, `/contacto` | Aviso, ARCO, términos y formulario de contacto mock |
| Contrato de ruta | 301 barra final y `/landing/{slug}`; 404; `/pagina-retirada` 410 | Códigos y pantallas específicas |
| Descubrimiento | `/robots.txt`, `/sitemap.xml` | Directivas y URLs canónicas |

## Control.mx — cliente

| Módulo | Rutas principales | Interfaces cubiertas |
|---|---|---|
| Cuentas y onboarding (M1) | `/ingresar`, `/registro`, `/recuperar`, `/verificar`, `/dos-pasos`, `/onboarding` | Correo, Google-ready, MFA, recuperación, 3 preguntas y progreso |
| Inicio | `/inicio`, `/notificaciones` | Métricas, siguiente acción, checklist, actividad y avisos |
| Contactos (M2) | `/contactos`, `/contactos/nuevo`, `/contactos/{id}`, `/contactos/importar`, `/contactos/empresas`, `/contactos/listas`, `/contactos/tareas`, `/contactos/propiedades` | Tabla, filtros, propiedades propias, timeline, consentimiento, CSV/XLSX, empresas, listas, tareas |
| Ficha de empresa (M3) | `/empresa` | Identidad, contacto, cobertura, redes, medición y preview |
| Landings (M4) | `/paginas`, `/paginas/plantillas`, `/paginas/nueva`, `/paginas/recursos`, `/paginas/{id}/editor`, `/paginas/{id}/versiones`, `/paginas/{id}/seo` | Galería, recursos optimizados, creación IA-ready, bloques, responsive, SEO, autoguardado y versiones |
| Formularios (M5) | `/formularios`, `/formularios/nuevo`, `/formularios/{id}/editar`, `/formularios/{id}/envios` | Constructor, campos, mapeo, consentimiento, destino, gracias, envíos y spam |
| Embudo (M6) | `/embudo`, `/embudo/configuracion` | Kanban interactivo, filtros, estados, valores, motivos y reglas |
| Ligas (M7) | `/ligas`, `/ligas/nueva`, `/ligas/lote`, `/ligas/{id}` | Generación, lote de 250, pista de token, aperturas humanas/bot y atribución |
| Estadísticas (M8) | `/estadisticas`, `/estadisticas/{id}`, `/estadisticas/{id}/heatmap`, `/estadisticas/{id}/formulario`, `/estadisticas/grabaciones`, `/estadisticas/reportes`, `/campanas` | KPIs, campañas, fuentes, funnel, heatmap, confianza, atención de formulario, grabaciones enmascaradas y PDF-ready |
| IA (M10) | `/asistente`, integrado en creación/editor/inicio | Salidas editables, créditos, origen IA y confirmación humana |
| Tutoriales (M11) | `/ayuda`, checklist de `/inicio` | Búsqueda, categorías, videos cortos y estados vacíos |
| Automatizaciones y F3 (M13) | `/automatizaciones`, `/secuencias`, `/experimentos`, `/mensajes` | Disparador → condición → acción, secuencias, A/B, correo y WhatsApp autorizado |
| Referidos (ciclo 5) | `/referidos` | Liga, embudo de atribución y meses ganados |
| Ajustes | `/ajustes`, `/ajustes/equipo`, `/ajustes/plan`, `/ajustes/integraciones`, `/ajustes/agentes`, `/ajustes/ia`, `/ajustes/fiscal`, `/ajustes/auditoria`, `/ajustes/privacidad` | Organización, roles, cuotas, planes, MCP/agentes, costo IA, CFDI, conexiones, bitácora, ARCO y retención |

## Control.mx — administración ASX (M12)

| Área | Ruta | Cobertura |
|---|---|---|
| Resumen | `/admin` | Organizaciones, landings, leads, IA, MRR, operación y métrica norte |
| Organizaciones | `/admin/organizaciones` | Plan, consumo, actividad, estado y acciones |
| Moderación | `/admin/moderacion` | Cola, SLA, preview, criterios, aprobar/rechazar |
| Catálogos | `/admin/catalogos` | Categorías, ciudades, reservados y textos SEO |
| Banners | `/admin/banners` | Vigencia, espacio, impresiones, clics, CTR y estado |
| Indexación | `/admin/indexacion` | Cobertura, sitemaps, incidencias y contrato de rutas |
| Errores | `/admin/errores` | Huellas, frecuencia, afectados y estado |
| Soporte | `/admin/soporte` | Consentimiento, motivo, caducidad y sesión auditada |
| Operación de IA | `/admin/ia` | Consumo, costo, presupuesto, calidad, fallback e inyección |

## Requisitos transversales de interfaz

- Español de México y sin vocabulario técnico en acciones principales.
- Responsive real a 390 px, áreas táctiles de 42–48 px y sin scroll horizontal en páginas normales.
- Foco visible, navegación semántica, labels, estados de `aria` y alternativas al drag.
- `prefers-reduced-motion`, modo oscuro en Control y PWA en ambos dominios.
- Estados vacíos, explicaciones y siguiente acción.
- Ningún recurso de ejecución se importa desde `plantilla/` ni desde el otro dominio.
- Las imágenes de las 22 categorías viven optimizadas dentro de `asx.mx`; el portal no depende del almacenamiento externo para renderizarlas.
