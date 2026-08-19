# ASX Marketing OS

## Especificación unificada v2.0 — producto, negocio, crecimiento, arquitectura, datos y pruebas

**Versión:** 2.0 (sustituye a "ASX Marketing OS — Especificación v1.0" y al paquete "ASX Marketing Core" 00–05)
**Fecha:** 18 de agosto de 2026
**Estado:** fuente de verdad única; decisiones tomadas, hipótesis comerciales marcadas para validación
**Dominios:** `control.mx` (aplicación autenticada) · `asx.mx` (portal público y landings)
**Tecnología obligatoria:** PHP 8.2+, JavaScript (módulos ES nativos), CSS y HTML vanilla; Supabase (Postgres 15, Auth, Storage, Realtime, Edge Functions). Ante dos alternativas válidas, gana Supabase.

---

## Cómo usar este documento

Este documento fusiona las dos especificaciones previas y **decide** lo que ambas dejaban abierto. Sus reglas de lectura:

- Los identificadores permiten rastrear cada necesidad hasta su prueba: `OBJ-*` objetivo, `M#` módulo, `RF-*` requisito funcional, `RNF-*` requisito no funcional, `HU-*` historia, `CA-*`/`CT-*` criterio de aceptación, `CP-*`/`E2E-*` caso de prueba, `D-*` decisión registrada.
- **DEBE**, **NO DEBE**, **DEBERÍA** y **PUEDE** expresan obligación, prohibición, recomendación y opción.
- Las cifras comerciales (precios, límites) son **decisiones ejecutables hoy e hipótesis a validar** con los primeros 20 clientes piloto; cambiarlas no requiere reabrir el diseño porque viven en datos (`core.plan`), no en código.
- Los documentos anteriores quedan como anexos históricos en `docs/`: la especificación v1.0 y el paquete de escritorio (`version-escritorio.html`, que conserva el DDL completo de referencia). Ante contradicción, gobierna este documento.

---

## 1. Registro de decisiones (qué se tomó de cada documento y por qué)

Las dos especificaciones coincidían en lo esencial: contactos como pilar, editor por bloques con plantillas, publicación compilada a HTML estático, contrato estricto de URLs, aislamiento por organización con RLS, y IA integrada. Donde diferían, esta versión decide:

| # | Tema | v1.0 (repo) | Paquete escritorio | Decisión v2.0 | Razón |
|---|------|-------------|--------------------|---------------|-------|
| D-01 | Nombre | ASX Marketing OS | ASX Marketing Core | **ASX Marketing OS** | Continuidad con el repo; "Core" se usa solo como nombre del módulo técnico central |
| D-02 | Primer valor | ≤ 30 min | ≤ 12 min | **≤ 12 min (mediana)** | Con generación IA del borrador completo el flujo lo permite; es el diferenciador medible |
| D-03 | Moderación | Toda landing revisada | Solo la primera publicación | **Solo la primera publicación por organización**, `noindex` hasta aprobar; después publicación directa con revisión posterior por muestreo y reglas automáticas de calidad | La revisión total es un cuello de botella operativo que mata el tiempo-a-valor y no escala; el muestreo protege el SEO del portal |
| D-04 | LCP público | ≤ 2.5 s p75 | ≤ 2.0 s p75 | **≤ 2.0 s objetivo; 2.5 s umbral de bloqueo de release** | HTML estático precompilado lo permite; la velocidad es argumento de venta |
| D-05 | Mapas de calor en MVP | Clic + scroll | Clic + movimiento + scroll + formularios | **F1: clic/tap + scroll · F2: movimiento, atención de formularios y grabaciones (enmascarado forzoso)** | Reduce el riesgo de ingesta y privacidad del MVP sin perder el gancho comercial |
| D-06 | Token de liga rastreada | Hash, nunca en claro | Texto en claro en BD | **Hash SHA-256 en BD; el texto solo se muestra al crear/exportar** | Una fuga de BD no debe permitir suplantar aperturas ni identificar contactos |
| D-07 | Unicidad de slug raíz | Tabla-registro transaccional | Trigger que consulta 2 tablas | **Tabla-registro `portal.root_slug` (PK única) + trigger** | El registro con PK elimina la carrera de dos publicaciones simultáneas (CP-085) por diseño, no por suerte |
| D-08 | Evidencia de consentimiento | Tabla de eventos | JSONB en el contacto | **Tabla `crm.consent_event` (append-only) + espejo JSONB en el contacto para lectura rápida** | La prueba legal exige historial inmutable; el espejo evita joins en la ficha |
| D-09 | Cambio de slug publicado | No definido | Sí, con tabla de redirecciones | **Sí; 301 permanente, tabla `portal.slug_redirect`, cadena máxima de 1 salto (se colapsa al escribir)** | Necesario en la vida real; sin tabla desde el día uno se pierde SEO |
| D-10 | Página de gracias / aviso | No definido | Conflicto con regla de 2 segmentos | **La página de gracias es un estado de la misma URL (sin ruta nueva); el aviso de privacidad vive en ruta estática reservada `/privacidad/{negocio}`** | Preserva el contrato de URLs intacto |
| D-11 | Medición y cookies | Consentimiento configurable | Sin cookies por defecto | **Medición propia sin cookies (identificador de sesión de primera parte, 30 min, `sessionStorage`); banner de consentimiento solo cuando la landing activa píxeles de terceros** | Menos fricción legal y visual; el banner aparece únicamente donde la ley lo exige |
| D-12 | Precios y planes | 30 preguntas abiertas | Estructura sin cifras | **Decididos en la sección 3** (hipótesis a validar con pilotos) | Un proyecto rentable no pospone su modelo de ingresos |
| D-13 | Motor de crecimiento | Ausente | Solo sello en plan gratis | **Sección nueva (4): cinco ciclos de crecimiento diseñados en el producto** | El crecimiento exponencial se diseña, no se espera |
| D-14 | Oportunidad vs tarjeta | Oportunidad asociada a contacto | Mismo objeto (`pipe.card`) | **Mismo objeto**: la tarjeta ES la oportunidad, siempre asociada al menos a un contacto | Simplifica el modelo mental de una PyME sin perder capacidad |
| D-15 | Unicidad de contacto | Correo y teléfono normalizados | Igual | **Correo (citext) y teléfono E.164, índices únicos parciales por organización; se exige al menos uno de los dos** | En México el teléfono es más confiable que el correo |
| D-16 | Idempotencia | Requisito explícito | Implícita en pruebas | **Explícita**: envío de formulario, reglas de embudo, publicación y ejecución de automatizaciones llevan clave idempotente única | Evita duplicados con red intermitente, el caso normal en móvil |
| D-17 | Dinero | Entero de unidad menor | `numeric(12,2)` | **`numeric(12,2)` + moneda ISO; nunca float** | Ambos son exactos; numeric evita conversiones en toda la capa de reportes |
| D-18 | Postura de la IA | Sugiere con confirmación | "La IA hace, no sugiere" | **La IA hace, no sugiere — con el límite del repo:** nada externo o irreversible (publicar, enviar, borrar, exportar) sin confirmación humana o regla previamente autorizada | El texto llega escrito (adopción); el control queda donde importa (confianza) |
| D-19 | Nomenclatura técnica | `workspace_id`, inglés | `org_id`, esquemas por dominio en español | **`org_id`; esquemas `core, crm, pipe, land, track, portal, ai`; columnas en español** | Más corto, consistente con el DDL ya escrito y con el equipo |
| D-20 | Calendario | Sin fechas | F0–F3 en 32 semanas | **F0–F3 en 32 semanas con compuertas de salida por fase e hitos comerciales** (beta de pago en la semana 15) | Sin fechas no hay tensión ejecutiva; sin compuertas no hay calidad |
| D-21 | Retención de eventos crudos | 90 días | 30 días | **30 días** (agregados 24 meses) | Los agregados responden todas las preguntas del producto; el crudo solo cuesta |
| D-22 | Realtime en Kanban | No especificado | Supabase Realtime | **Sí, Realtime para tablero y avisos de apertura** | "Luis abrió tu propuesta hace 1 minuto" es el momento mágico del producto |
| D-23 | Registro de campañas | Objeto `campaigns` | Etiqueta de texto en liga | **Campo `campana` de texto libre en F1; objeto campaña en F2** | No frenar el MVP por taxonomía prematura |

---

## 2. Tesis de producto

### 2.1 Resumen ejecutivo

ASX es el equipo de marketing de las empresas mexicanas de 1 a 10 personas: agencias pequeñas, consultorios, despachos, talleres, comercios locales. Empresas que necesitan hacer marketing digital todos los días y casi nunca tienen a alguien de sistemas.

El producto vive en dos dominios con propósitos separados:

| Dominio | Qué es | Quién entra |
|---------|--------|-------------|
| `control.mx` | La herramienta: contactos, embudo Kanban, editor de landings, formularios, estadísticas, mapas de calor, tutoriales, IA | Clientes con cuenta |
| `asx.mx` | El portal público: directorio por categoría y ciudad, perfiles `/@negocio` y todas las landings publicadas | Cualquier visitante, sin cuenta |

La diferencia con el mercado no es la lista de funciones: es que **la inteligencia artificial ya viene hecha por dentro**. El usuario no aprende a usar IA, no escribe prompts, no configura nada. Escribe "clínica dental en Mérida, quiero citas" y recibe una landing armada, un formulario conectado, un embudo listo y textos que puede publicar. La IA es el motor, no una pestaña.

> Posicionamiento interno: la PyME no compra una herramienta de marketing. Compra los resultados que un equipo de marketing produciría. ASX es ese equipo.

### 2.2 El problema (los cinco dolores)

1. **Fragmentación.** Una herramienta para landings, otra para CRM, otra para formularios, otra para estadísticas, otra para mapas de calor. Cinco suscripciones, cero integración real.
2. **Curva técnica.** Las herramientas buenas asumen conocimiento: dominios, DNS, píxeles, UTM, scoring. La PyME abandona en el primer campo que no entiende.
3. **Costo.** El stack equivalente (HubSpot Starter + Hotjar + Unbounce + Trello) supera 150 USD/mes (~$2,800 MXN), en dólares y con contrato anual.
4. **Ceguera.** No saben qué pasa después de mandar el link: ¿lo abrió?, ¿leyó?, ¿hasta dónde llegó?
5. **Cero visibilidad orgánica.** Publican en un dominio sin autoridad y nadie los encuentra jamás.

ASX ataca los cinco: uno solo, sin curva, en pesos, con seguimiento por contacto, y con un portal que presta su autoridad de dominio a cada negocio publicado.

### 2.3 El pilar: el contacto

Cada visita, envío de formulario, apertura de liga rastreada, clic en WhatsApp y cambio de etapa aterriza en **una línea de tiempo por contacto**. El editor parte siempre de una plantilla, el tablero representa el proceso comercial, la analítica dice qué contenido atrae o estorba, y la IA convierte todo eso en la siguiente acción concreta.

---

## 3. Modelo de negocio (decidido)

### 3.1 Estructura de planes

Cuatro planes por organización, cobro mensual o anual (anual = 2 meses gratis). Los precios y límites viven en `core.plan` y se validan **en servidor**; cambiarlos es un UPDATE, no un despliegue.

| | **Gratis** | **Emprende** | **Crece** | **Agencia** |
|---|---|---|---|---|
| Precio mensual | $0 | **$349 MXN** | **$799 MXN** | **$1,599 MXN** |
| Landings publicadas | 1 (con sello "Hecho con ASX") | 5 | 20 | 20 por organización |
| Contactos | 250 | 2,500 | 10,000 | 10,000 por organización |
| Usuarios | 1 | 3 | 10 | 10 por organización |
| Organizaciones | 1 | 1 | 1 | **5 incluidas** (+$249/adicional) |
| Créditos IA / mes | 25 | 250 | 750 | 750 por organización |
| Ligas rastreadas | 10 activas | Ilimitadas | Ilimitadas | Ilimitadas |
| Mapas de calor | Clic + scroll (7 días de historia) | Clic + scroll | Todos + atención de formularios | Todos |
| Grabaciones de sesión (F2) | — | — | 500/mes | 500/mes por org |
| Retención de analítica | 30 días | 12 meses | 24 meses | 24 meses |
| Reportes PDF | — | Con marca ASX | Con marca propia | **Marca blanca** |
| Servidor MCP (agentes) | — | — | Sí | Sí |
| Soporte | Ayuda IA | Chat hábil | Chat prioritario | Chat prioritario + onboarding |

Reglas del modelo:

- **RF-300.** Los límites DEBEN verificarse en servidor en cada operación que consuma cuota; la interfaz muestra el consumo antes de llegar al límite (aviso al 80%).
- **RF-301.** Alcanzar un límite NUNCA rompe lo ya publicado ni pierde leads: bloquea crear más, no operar lo existente.
- **RF-302.** El plan Gratis DEBE ser permanentemente útil (no un trial disfrazado): 1 landing real, CRM real, embudo real. Su costo marginal es cercano a cero (HTML estático + límites de IA) y su sello alimenta el ciclo de crecimiento 1.
- **RF-303.** Bajar de plan conserva los datos: lo excedente queda en solo-lectura, jamás se borra automáticamente.
- **RF-304.** Pasarela de cobro: Stripe (tarjeta + OXXO + SPEI); si el soporte de OXXO/SPEI resulta insuficiente, Mercado Pago como alternativa evaluada en F1. CFDI manual en v1, automatizado en F3.

### 3.2 Créditos de IA

- 1 crédito = 1 operación simple (reescritura de bloque, metadatos SEO, mapeo de CSV, borrador de respuesta).
- Generación de landing completa = 5 créditos. Análisis semanal de métricas = 2 créditos.
- Modelos escalonados por tarea (grande para generación/análisis, pequeño para mapeos y reescrituras) + caché por huella del prompt. **Objetivo de costo: el costo de los créditos incluidos no supera el 5% del precio del plan.**
- Al agotarse: la IA se desactiva con explicación y opción de subir de plan; el resto del producto sigue funcionando (CA-131).

### 3.3 Economía unitaria objetivo

| Indicador | Objetivo | Nota |
|-----------|----------|------|
| Margen bruto | ≥ 85% | Infraestructura + IA + pasarela |
| Conversión gratis → pago | ≥ 8% a 60 días | Palanca principal: límite de landings y créditos IA |
| Churn mensual de pago | ≤ 4% | El CRM con datos es el ancla de retención |
| Recuperación de CAC | ≤ 3 meses | Crecimiento orgánico primero; pauta después |
| ARPU inicial | ~$550 MXN | Mezcla estimada 60% Emprende / 30% Crece / 10% Agencia |

**Hipótesis a validar en el Sprint 0 comercial (sección 8.1):** disposición de pago de $349/$799, percepción del sello en plan gratis, y si Agencia debe cobrarse por organización o por asiento.

### 3.4 Ingresos secundarios (no bloquean el MVP)

- **Banners del portal** (portada y categoría): venta manual desde el panel ASX en F2; autoservicio en F3.
- **Posiciones destacadas en categorías**: no en v1; se evalúa cuando una categoría tenga >30 negocios activos.
- **Marketplace de plantillas** (F3): plantillas premium de diseñadores con reparto de ingresos.

---

## 4. Motor de crecimiento (nuevo)

El crecimiento exponencial requiere que **cada unidad de uso produzca exposición a nuevos usuarios**. Cinco ciclos, ordenados por prioridad de implementación:

### Ciclo 1 — El sello (F1)

Toda landing del plan Gratis lleva en el pie un sello discreto: **"Hecho con ASX — crea tu página gratis"**, enlazado a una landing de conversión en `asx.mx`. Los visitantes de las landings de clientes son, en proporción relevante, dueños de otras PyMEs.

- **RF-310.** El sello DEBE ser discreto (no degrada la landing del cliente), llevar `rel="nofollow"` configurable por SEO propio, y registrar clics como fuente de adquisición (`core.org.origen_adquisicion`).
- Métrica del ciclo: registros atribuidos al sello / landings gratis activas.

### Ciclo 2 — SEO compuesto del portal (F1–F2)

Cada negocio publicado agrega contenido único e indexable al dominio: su landing, su perfil y su presencia en categoría × ciudad. El dominio gana autoridad con cada cliente, y esa autoridad es el argumento para el siguiente cliente ("aparece en Google desde el día uno").

- Gobernanza anti-contenido-delgado: una página categoría × ciudad solo es indexable con al menos una landing real que la cubra (si no: `noindex, follow` y fuera del sitemap). Texto introductorio único por categoría. Sin generación programática sin revisión humana.
- Métrica del ciclo: páginas indexadas / enviadas ≥ 85%; visitas orgánicas del portal → registros.

### Ciclo 3 — Ligas por WhatsApp (F1)

Cada propuesta enviada con liga rastreada expone `asx.mx` a un prospecto nuevo con vista previa Open Graph correcta. El uso comercial del cliente es distribución del dominio.

- Métrica del ciclo: aperturas de ligas por visitantes que después visitan el portal o el sello.

### Ciclo 4 — Reportes con firma (F2)

Los reportes PDF que las agencias presentan a sus clientes llevan "Generado con ASX" (salvo marca blanca del plan Agencia, que es de pago precisamente por quitar la firma). Cada junta de resultados de una agencia es una demostración del producto.

### Ciclo 5 — Referidos (F2)

Un mes gratis para ambas partes cuando el referido paga su primer mes. Enlace de referido visible en el panel; atribución en `core.org.referido_por`.

**Regla transversal del motor:** ningún ciclo compra crecimiento con la experiencia del usuario final (sin popups, sin marcas invasivas, sin correo no solicitado). El producto que mejor funciona es el mejor anuncio.

---

## 5. Objetivos y métricas

**Métrica norte: porcentaje de landings publicadas que reciben al menos un lead en sus primeros 30 días.** Si esa cifra es alta, todo lo demás (retención, conversión a pago, boca a boca) se sostiene.

| ID | Objetivo | Indicador | Meta a 6 meses del lanzamiento |
|----|----------|-----------|-------------------------------|
| OBJ-01 | Primer valor inmediato | Mediana registro → landing publicada | ≤ 12 min |
| OBJ-02 | Activación | Organizaciones que publican en 7 días | ≥ 60% |
| OBJ-03 | **Norte: landings que funcionan** | Landings con ≥ 1 lead en 30 días | ≥ 50% |
| OBJ-04 | No perder leads | Formularios válidos reflejados en CRM | ≥ 99.5% |
| OBJ-05 | Hábito de seguimiento | Organizaciones que usan el embudo semanalmente | ≥ 45% |
| OBJ-06 | Diferenciador operativo | Organizaciones activas que usan ligas rastreadas | ≥ 30% |
| OBJ-07 | Retención | Retención a 90 días | ≥ 70% |
| OBJ-08 | Velocidad pública | LCP p75 móvil de landings publicadas | ≤ 2.0 s |
| OBJ-09 | Visibilidad | Páginas indexadas / enviadas en sitemap | ≥ 85% |
| OBJ-10 | Autonomía | Tickets de soporte por organización activa/mes | ≤ 0.4 |
| OBJ-11 | Confianza | Incidentes de acceso cruzado entre organizaciones | 0 |
| OBJ-12 | Monetización | Conversión gratis → pago a 60 días | ≥ 8% |
| OBJ-13 | Retención de ingreso | Churn mensual de planes de pago | ≤ 4% |
| OBJ-14 | Rentabilidad | Margen bruto | ≥ 85% |

---

## 6. A quién le sirve

### Personas

- **Karla, dueña de agencia de 4 personas.** Maneja 12 clientes; sabe de marketing, no de código. La enamora: mandar a cada cliente su landing con liga rastreada y enseñar el mapa de calor en la junta. → Plan Agencia.
- **Dr. Ramírez, consultorio con 2 asistentes.** No hace marketing, hace citas. Lo enamora: en 10 minutos una página bonita con su WhatsApp, apareciendo en `asx.mx/salud/merida-yucatan`. → Gratis → Emprende.
- **Mónica, vendedora en empresa de 8 personas.** Vive del seguimiento; 40 prospectos en la cabeza y un cuaderno. La enamora: el aviso "Luis abrió tu propuesta hace 6 minutos" y la tarjeta que se mueve sola. → Usuaria Comercial en Crece.
- **Administrador ASX (equipo interno).** Vigila qué se publica, qué se indexa, qué banner corre y quién abusa. Necesita: un panel donde todo se vea de un vistazo.
- **Visitante del portal.** Llega desde Google, un anuncio o una liga. Necesita: entender la oferta y contactar en dos toques, sin lentitud ni fricción.

### Trabajos por resolver

- Cuando lanzo una campaña, quiero partir de algo ya armado y publicarlo sin código.
- Cuando alguien muestra interés, quiero que el contacto se cree, se deduplique y me diga qué hizo.
- Cuando envío una propuesta, quiero saber si se abrió y reaccionar a tiempo.
- Cuando reviso resultados, quiero una explicación y una acción, no solo gráficas.
- Cuando administro varias marcas, quiero que datos y permisos nunca se mezclen.
- Cuando descubro un negocio en ASX, quiero información útil y una vía directa de contacto.

---

## 7. Principios de producto

Se usan para resolver discusiones de diseño: cuando dos opciones empatan, gana la que respete el principio más alto.

1. **La plantilla primero, el lienzo nunca.** Ninguna pantalla de creación arranca en blanco.
2. **Cero vocabulario técnico en la interfaz.** No existe "webhook", "endpoint", "DNS", "API key" ni "UTM" en pantalla. Existe "conectar", "avisar", "liga rastreada".
3. **La IA hace, no sugiere.** El texto llega escrito y el usuario lo corrige si quiere. Límite: nada externo o irreversible sin confirmación humana o regla autorizada.
4. **Móvil de verdad.** Se diseña primero en 390 px. Editar una landing desde el celular es un caso soportado, no una degradación.
5. **Cada pantalla enseña.** El tutorial está incrustado en el flujo, en el momento exacto; los estados vacíos explican y ofrecen la acción.
6. **Un dato se captura una vez.** El WhatsApp de la empresa se escribe una vez y aparece en todas las landings, el perfil y las respuestas.
7. **Una siguiente acción visible.** Cada panel termina en una recomendación concreta.
8. **Todo deja rastro.** Cualquier interacción medible se mide y aterriza en la ficha del contacto; toda operación sensible queda en bitácora.
9. **Deshacer y versionar.** Ningún cambio creativo importante depende de la memoria del usuario.
10. **Privacidad por defecto.** Nunca se captura contenido de campos, contraseñas ni datos de pago en la analítica; consentimiento versionado y demostrable.

---

## 8. Fases y calendario

### 8.0 Vista general

| Fase | Contenido | Semanas | Compuerta de salida |
|------|-----------|---------|---------------------|
| **Sprint 0 comercial** | En paralelo a F0: 20 entrevistas de precio, lista de espera en `asx.mx` (hecha con el propio producto en cuanto exista), reclutamiento de 10 pilotos | 1–4 | Precios confirmados o corregidos; 10 pilotos comprometidos |
| **F0 · Cimientos** | Esquemas + RLS + auth + organizaciones + router del portal + guía de estilo + CI + entornos | 1–4 | Pruebas de RLS (CP-020–029) y rutas (CP-040–089) al 100% |
| **F1 · Núcleo vendible** | Contactos, ficha de empresa, plantillas + editor, generación IA, formularios, publicación, embudo, ligas rastreadas, estadísticas básicas, mapas clic/scroll, tutoriales, portal mínimo | 5–14 | E2E-1 a E2E-4 verdes; 7 de 8 usuarios reales publican en ≤ 12 min sin ayuda; pilotos operando |
| **Lanzamiento beta de pago** | Cobro activo desde el primer día público (precio fundador −30% de por vida para los primeros 100) | 15 | Pasarela operando; onboarding autoservicio completo |
| **F2 · Profundidad** | Mapas completos, grabaciones, atención de formularios, portal completo con SEO fino y banners, panel administrativo, IA de análisis, referidos, reportes PDF | 15–22 | E2E-5 y E2E-6 verdes; 100 organizaciones activas |
| **F3 · Escala** | Automatizaciones, A/B, secuencias, MCP público, correo transaccional a leads, WhatsApp API, CFDI | 23–32 | E2E-7 verde; NRR > 100%; churn ≤ 4% |

### 8.1 Sprint 0 comercial (detalle)

No se escribe una línea de precio en código sin esto:

1. 20 entrevistas con PyMEs del perfil (5 agencias, 15 negocios): disposición de pago ante $349/$799, reacción al sello del plan gratis, canal de preferencia de soporte.
2. Landing de lista de espera con los precios visibles y botón de "apartar precio fundador": la tasa de clic al botón es la señal.
3. Compromiso escrito de 10 pilotos que usarán F1 con datos reales a cambio del precio fundador.

### 8.2 Fuera de alcance de v1 (confirmado por ambos documentos)

- Envío masivo de correo con reputación propia (F3 con proveedor transaccional).
- Bandeja de WhatsApp conversacional (v1: botón wa.me + avisos; API oficial en F2–F3).
- Comercio electrónico, carrito, pagos en la landing.
- Blog o CMS por cliente; multi-idioma (v1 es es-MX); dominios propios del cliente (el modelo de datos lo contempla para F3).
- App nativa iOS/Android: se entrega PWA instalable.
- Grabaciones de sesión en F1 (llegan en F2 con enmascarado forzoso).
- Automatizador visual de propósito general (F3 se limita a disparador → condición → acción).

---

## 9. Roles y permisos

| Rol | Alcance | Puede |
|-----|---------|-------|
| Propietario | Organización | Todo: facturación, borrar la organización, transferir propiedad |
| Administrador | Organización | Todo salvo facturación y borrado de la organización |
| Editor | Organización | Crear y publicar landings, formularios, ficha de empresa; ver estadísticas. No borra contactos ni cambia roles |
| Comercial | Organización | Contactos, embudo, ligas rastreadas, tareas, notas. Ve landings, no las edita |
| Solo lectura | Organización | Ver todo, no escribe nada |
| Administrador ASX | Plataforma | Panel global, moderación, banners, categorías, ciudades, suplantación con bitácora; MFA obligatorio |
| Soporte ASX | Plataforma | Suplantación temporal con consentimiento, motivo, caducidad y registro; sin secretos ni facturación |
| Visitante | Portal | Navegar `asx.mx`, enviar formularios, abrir ligas |

### Matriz de permisos (resumen)

| Acción | Prop. | Admin | Editor | Comercial | Lectura |
|--------|-------|-------|--------|-----------|---------|
| Ver contactos | ✅ | ✅ | ✅ | ✅ | ✅ |
| Crear/editar contactos | ✅ | ✅ | ✅ | ✅ | ❌ |
| Borrar contactos | ✅ | ✅ | ❌ | ❌ | ❌ |
| Exportar contactos | ✅ | ✅ | ❌ | ❌ | ❌ |
| Crear/editar/publicar landing | ✅ | ✅ | ✅ | ❌ | ❌ |
| Mover tarjetas del embudo | ✅ | ✅ | ✅ | ✅ | ❌ |
| Configurar embudos y etapas | ✅ | ✅ | ❌ | ❌ | ❌ |
| Generar ligas rastreadas | ✅ | ✅ | ✅ | ✅ | ❌ |
| Ver estadísticas y mapas | ✅ | ✅ | ✅ | ✅ | ✅ |
| Ficha de empresa y scripts | ✅ | ✅ | ✅ | ❌ | ❌ |
| Invitar y cambiar roles | ✅ | ✅ | ❌ | ❌ | ❌ |
| Facturación y plan | ✅ | ❌ | ❌ | ❌ | ❌ |

Regla base de aislamiento: todo dato privado lleva `org_id`; RLS y servicios lo validan. La pertenencia nunca se infiere solo de `auth.uid()` ni de parámetros del navegador. Un usuario puede pertenecer a varias organizaciones y cambiar entre ellas sin reautenticarse (modelo de agencia).

---

## 10. Requisitos funcionales por módulo

Prioridad MoSCoW: **M** imprescindible · **S** importante · **C** deseable. La fase indica dónde entra.

### M1 · Cuentas, organizaciones y roles (F0–F1)

| ID | Requisito | Pri |
|----|-----------|-----|
| RF-001 | Registro con correo/contraseña, enlace mágico y Google, mediante Supabase Auth | M |
| RF-002 | Al registrarse se crea automáticamente una organización y el usuario queda como Propietario | M |
| RF-003 | Un usuario puede pertenecer a varias organizaciones y cambiar entre ellas sin reautenticarse | M |
| RF-004 | Invitación por correo con rol, caducidad de 7 días, un solo uso y reenvío | M |
| RF-005 | Recuperación de contraseña y cambio de correo con verificación en ambos buzones | M |
| RF-006 | Bitácora por organización (quién, qué, cuándo, IP), retención 12 meses, append-only | M |
| RF-007 | TOTP opcional; obligatorio para Administrador ASX | S |
| RF-008 | Límites por plan verificados en servidor, con aviso al 80% del consumo | M |
| RF-009 | Onboarding de 3 preguntas (giro, ciudad, objetivo) que configura plantillas y embudo; checklist de arranque de 5 pasos con progreso | M |

### M2 · Contactos y empresas — el pilar (F1)

| ID | Requisito | Pri |
|----|-----------|-----|
| RF-020 | Alta, edición, borrado lógico (restaurable 30 días) y restauración de contactos | M |
| RF-021 | Propiedades del sistema: nombre, apellidos, correo, teléfono, WhatsApp, empresa, puesto, ciudad, origen, etapa del ciclo de vida, responsable, puntaje, consentimiento, última actividad | M |
| RF-022 | Propiedades propias por organización (texto, número, moneda, fecha, selección, booleano, teléfono, correo, URL) | M |
| RF-023 | Normalización de teléfono a E.164 (lada de México por defecto) y validación de correo | M |
| RF-024 | Deduplicación por correo o teléfono al crear y al importar; fusión que conserva la línea de tiempo completa; se exige al menos correo o teléfono | M |
| RF-025 | Importación CSV/XLSX con mapeo propuesto por IA, vista previa de 10 filas, reporte de errores descargable y reversión lógica del lote | M |
| RF-026 | Exportación a CSV de la vista filtrada, solo Propietario/Administrador, registrada en bitácora | S |
| RF-027 | Empresas como objeto propio, asociación muchos-a-muchos con etiqueta de rol (decisor, operativo, facturación) | M |
| RF-028 | Línea de tiempo por contacto: todos los eventos ordenados, filtrables por tipo, paginados sin duplicados | M |
| RF-029 | Notas, tareas con vencimiento y responsable, registro manual de llamada/reunión | M |
| RF-030 | Listas estáticas y listas activas (filtro guardado recalculado) | S |
| RF-031 | Búsqueda de texto completo (nombre, correo, teléfono con o sin formato, empresa) < 300 ms con 50,000 contactos | M |
| RF-032 | Vista de tabla configurable: columnas, filtros compuestos, vistas guardadas | S |
| RF-033 | Puntaje de contacto por comportamiento y ficha, recalculado por evento (formulario 20, primera apertura 15, reapertura 5, scroll 90% 5, clic WhatsApp 25, inactividad 30 días −10; calibrable por organización en F2) | S |
| RF-034 | Consentimiento y base legal por contacto: evento append-only con texto/versión, fecha, origen, IP truncada; baja ("no contactar") efectiva en < 5 s | M |

### M3 · Ficha de empresa (identidad de marca) (F1)

| ID | Requisito | Pri |
|----|-----------|-----|
| RF-040 | Identidad: nombre comercial, razón social, RFC, descripciones, logotipo, ícono, colores, tipografía | M |
| RF-041 | Contacto: teléfono, WhatsApp validado con mensaje predefinido, correo, sitio, dirección con coordenadas, horarios por día, redes | M |
| RF-042 | Categoría del portal y ciudades de cobertura desde el catálogo normalizado | M |
| RF-043 | Contenedores de scripts: Meta Pixel, GA4, GTM, TikTok Pixel, Google Ads por identificador; script libre solo con revisión de Administrador ASX y lista de dominios permitidos | M |
| RF-044 | Vista previa del perfil `asx.mx/@negocio` antes de publicar | S |
| RF-045 | Herencia: todo dato de la ficha se inyecta en cada landing nueva, con sobrescritura por landing sin alterar la base | M |

### M4 · Editor de landings (F1)

| ID | Requisito | Pri |
|----|-----------|-----|
| RF-050 | Galería filtrable por giro y objetivo con vista previa real móvil/escritorio; mínimo 24 plantillas al lanzamiento, todas con formulario y WhatsApp incluidos | M |
| RF-051 | Creación asistida: giro + objetivo + descripción → landing completa con textos ya escritos (5 créditos IA); si la IA falla, la plantilla se crea igual con textos de ejemplo y sin cobrar crédito | M |
| RF-052 | Edición por bloques: arrastrar/soltar, reordenar, duplicar, ocultar por dispositivo, eliminar; alternativas por menú y por teclado con anuncio accesible | M |
| RF-053 | Catálogo mínimo: encabezado, portada, texto, imagen, galería, video (lista blanca), formulario, botones, testimonios, FAQ, precios, mapa, cuenta regresiva, logotipos, separador, pie; bloque de incrustación solo con proveedores permitidos (YouTube, Vimeo, Google Maps, Calendly) | M |
| RF-054 | Edición directa sobre el texto con formato limitado; máximo 6 controles visibles por bloque, el resto en "Más opciones" | M |
| RF-055 | El editor guarda un **documento estructurado JSON versionado**; NO se permite HTML/CSS/JS libre del usuario; el HTML publicado es un artefacto compilado, nunca la fuente | M |
| RF-056 | Imágenes: subida con recorte y compresión automática (AVIF/WebP, `srcset`, lazy), banco integrado; generación IA en F2; SVG con script se rechaza | M |
| RF-057 | Deshacer/rehacer ≥ 50 pasos; autoguardado ≤ 5 s con indicador; recuperación tras desconexión; aviso de edición simultánea sin pérdida silenciosa | M |
| RF-058 | Historial de versiones con restauración; duplicar landing; guardar como plantilla propia | S |
| RF-059 | Botón flotante de WhatsApp por landing: número, mensaje con variables, color, posición, visibilidad por dispositivo | M |
| RF-060 | Panel SEO: título, descripción, slug, imagen social, con contadores y revisión automática; sugerencias IA | M |
| RF-061 | Validación previa a publicar: slug libre, formulario conectado, alt en imágenes, metadatos presentes, peso dentro de presupuesto; bloqueantes vs recomendaciones | M |
| RF-062 | Vista previa por dispositivo y enlace temporal de solo lectura para compartir borrador | S |

### M5 · Formularios y captura de leads (F1)

| ID | Requisito | Pri |
|----|-----------|-----|
| RF-070 | Constructor con campos mapeados a propiedades de contacto: texto, correo, teléfono, número, selección(es), área, casilla de consentimiento, oculto | M |
| RF-071 | Validación en cliente y servidor, mensajes en español claro por campo, sin perder lo escrito | M |
| RF-072 | Antispam: honeypot, tiempo mínimo de llenado, límite por IP (5/min), reto invisible sobre umbral | M |
| RF-073 | **Envío atómico e idempotente**: en una transacción crea/actualiza contacto (deduplicado), registra envío, crea tarjeta en el embudo configurado, asocia landing/campaña y liga si existe; clave idempotente evita duplicados por doble clic o reintento | M |
| RF-074 | Aviso inmediato al responsable (correo, notificación web; WhatsApp por plantilla en F2); el fallo de un aviso jamás revierte la captación | M |
| RF-075 | Respuesta automática al lead con texto IA editable (borrador, nunca envío sin activarlo) | S |
| RF-076 | Mensaje de gracias como estado de la misma página o redirección configurable (D-10) | M |
| RF-077 | Casilla de consentimiento obligatoria cuando se recolectan datos personales, con enlace al aviso de privacidad; texto y versión quedan registrados | M |
| RF-078 | Registro de todos los envíos, incluidos rechazados por spam, para auditoría | S |
| RF-079 | NUNCA se recolectan contraseñas, datos completos de tarjeta ni datos sensibles en formularios genéricos | M |

### M6 · Embudo Kanban (F1)

| ID | Requisito | Pri |
|----|-----------|-----|
| RF-090 | Varios embudos por organización; etapas con orden, color, probabilidad y tipo (abierta/ganada/perdida); embudo por defecto: Nuevo · Contactado · Interesado · Propuesta · Ganado · Perdido | M |
| RF-091 | Tarjetas (= oportunidades) con contacto asociado, empresa, valor y moneda, responsable, cierre estimado, etiquetas, tareas | M |
| RF-092 | Arrastrar y soltar + reordenar; en móvil columnas deslizables y cambio de etapa por menú; alternativa por teclado | M |
| RF-093 | Actualización en vivo del equipo vía Supabase Realtime; conflicto: último gana con aviso al otro | M |
| RF-094 | Movimiento atómico con registro (actor, origen, etapa anterior/nueva, hora) en la línea de tiempo del contacto, misma transacción | M |
| RF-095 | Perdido exige motivo de lista configurable; Ganado puede pedir valor final y fecha | M |
| RF-096 | Filtros por responsable, etiqueta, origen, valor, antigüedad y texto; conteo y suma por etapa siempre exactos respecto al filtro | M |
| RF-097 | Días en etapa visibles; alerta de tarjeta estancada por umbral | S |
| RF-098 | Reglas de movimiento automático por evento verificado (liga abierta, formulario enviado, inactividad), visibles, auditables e **idempotentes** (una regla se dispara máximo una vez por liga) | M |
| RF-099 | Resumen del embudo: valor por etapa, conversión entre etapas, tiempo de ciclo | S |

### M7 · Ligas rastreadas — el diferenciador operativo (F1)

| ID | Requisito | Pri |
|----|-----------|-----|
| RF-110 | Liga única por contacto + landing (+campaña): `https://asx.mx/{landing}?c={token}`; token opaco de 22 caracteres base62, sin datos personales | M |
| RF-111 | El token se almacena como **hash SHA-256**; el texto solo se muestra al crear y en la exportación (D-06); revocable; caducidad configurable (90 días por defecto) | M |
| RF-112 | Generación por lote para una lista con exportación CSV (nombre, teléfono, liga) en < 20 s para 250 contactos | M |
| RF-113 | La apertura registra fecha, dispositivo, navegador, ciudad aproximada y origen, de forma **asíncrona** (nunca retrasa la pintura de la página) | M |
| RF-114 | Toda la sesión posterior se atribuye al contacto: páginas, tiempo, scroll, clics, envío de formulario (sin duplicar el contacto) | M |
| RF-115 | La apertura aparece en la línea de tiempo en < 10 s; primera apertura fija `primera_apertura`; siguientes suman contador | M |
| RF-116 | La apertura puede disparar regla del embudo y notificación en tiempo real al responsable | M |
| RF-117 | **Filtro de bots obligatorio**: rastreadores, previsualizadores de WhatsApp/Facebook y escáneres se clasifican y NO cuentan como apertura ni disparan reglas (CP-220/221 son críticos: si el previsualizador cuenta, el producto miente) | M |
| RF-118 | URLs con `?c=` llevan `noindex`; canonical siempre limpio; el parámetro nunca aparece en sitemap ni enlaces internos | M |
| RF-119 | Liga revocada/caducada/manipulada: la landing carga normal, sin atribución, sin reglas, sin error visible | M |
| RF-120 | Panel por liga: quién abrió, cuándo, cuántas veces, cuánto tiempo, si convirtió | M |

### M8 · Estadísticas y mapas de calor (F1 básico, F2 completo)

| ID | Requisito | Pri | Fase |
|----|-----------|-----|------|
| RF-130 | Recolector propio `asx.js` < 12 KB comprimido, `defer`, sin dependencias; si falla o lo bloquean, la landing y el formulario siguen funcionando | M | F1 |
| RF-131 | Eventos: pageview, scroll por umbrales, clic/tap con selector estable y coordenadas relativas al elemento, form_start/submit, wa_click, exit; **movimiento muestreado y foco/abandono de campo en F2** | M | F1–F2 |
| RF-132 | Envío por lote cada 5 s y al salir con `sendBeacon`; cola local; ingesta idempotente, validada y con límite (60/min por IP) | M | F1 |
| RF-133 | Medición sin cookies: identificador de sesión de primera parte, 30 min, `sessionStorage` (D-11); respeto a Do Not Track | M | F1 |
| RF-134 | Panel por landing: visitas, únicos, origen, dispositivo, ciudad, tiempo, rebote, conversiones y tasa; comparación de periodos; retraso ≤ 5 min | M | F1 |
| RF-135 | Mapa de clics/taps superpuesto a la captura real, segmentable por dispositivo, fechas, origen y conversión; coordenadas ligadas a versión + selector + viewport para no mezclar diseños | M | F1 |
| RF-136 | Mapa de scroll con porcentaje por altura, pliegue promedio y línea del formulario | M | F1 |
| RF-137 | Mínimo de confianza: con < 50 sesiones el mapa muestra aviso y no dibuja capa interpretable | M | F1 |
| RF-138 | Mapa de movimiento de puntero (escritorio) | M | F2 |
| RF-139 | Atención de formularios: tasa de inicio, orden real, tiempo por campo, campo de abandono, con recomendación escrita | M | F2 |
| RF-140 | Grabaciones de sesión con reproducción y salto a eventos; **enmascarado de campos en el navegador del visitante, antes de enviar, sin opción de desactivar** | S | F2 |
| RF-141 | NUNCA se captura contenido de campos, pulsaciones, portapapeles ni elementos `data-asx-private` | M | F1 |
| RF-142 | Retención: crudos 30 días, agregados 24 meses, grabaciones 30 días o límite del plan; purga automática | M | F1 |
| RF-143 | Muestreo automático sobre umbral de sesiones del plan; las métricas agregadas siempre cuentan el 100% | S | F2 |
| RF-144 | Resumen semanal en lenguaje natural con hallazgos y cambios concretos (IA, 2 créditos) | S | F2 |
| RF-145 | Exportación de panel a PDF con marca según plan (ciclo de crecimiento 4) | C | F2 |
| RF-146 | Reportes advierten muestras pequeñas y zonas de baja confianza; la IA no presenta correlación como causalidad | M | F1 |

### M9 · Portal público ASX (F1 mínimo, F2 completo)

| ID | Requisito | Pri | Fase |
|----|-----------|-----|------|
| RF-160 | Enrutamiento estricto: cinco formas canónicas + rutas estáticas reservadas; todo lo demás 404 (sección 12) | M | F1 |
| RF-161 | Unicidad del espacio raíz garantizada por la tabla-registro `portal.root_slug` + trigger, incluso ante SQL directo y publicaciones concurrentes (D-07) | M | F0 |
| RF-162 | Espacio `@` independiente para negocios; un negocio puede llamarse igual que una categoría | M | F0 |
| RF-163 | Slug: `^[a-z0-9]+(-[a-z0-9]+)*$`, 1–90; transliteración al crear (mérida → merida); mayúsculas/acentos en URL → 404 | M | F0 |
| RF-164 | Ciudades siempre `{ciudad}-{estado-completo}` sobre el catálogo de 2,478 ciudades con índice único | M | F0 |
| RF-165 | Normalización: barra final 301; `/landing/{slug}` → `/{slug}` 301; cambio de slug publicado → 301 vía `portal.slug_redirect`, cadena máxima 1 salto (D-09) | M | F1 |
| RF-166 | Canonical absoluto limpio en toda página; parámetros (`orden`, `pagina`, `c`, UTM) jamás en el canonical | M | F1 |
| RF-167 | Sitemap segmentado (≤ 45,000 URLs por archivo) con exactamente: portada, `/categorias`, categorías activas, categoría+ciudad con ≥ 1 landing que la cubra, perfiles activos, landings publicadas; ninguna URL con 301/404/noindex | M | F1 |
| RF-168 | JSON-LD: WebSite+SearchAction, Organization, LocalBusiness, BreadcrumbList, ItemList, FAQPage cuando aplique; Open Graph y Twitter Card con imagen generada si falta | M | F1–F2 |
| RF-169 | Categoría: listado paginado (24 por página, canonical propio por página), filtro por ciudad, texto introductorio único | M | F2 |
| RF-170 | Perfil de negocio: datos de la ficha, landings activas, mapa, horarios, WhatsApp | M | F1 |
| RF-171 | Categoría+ciudad sin landings: 200 con estado vacío útil, `noindex, follow`, fuera del sitemap | M | F1 |
| RF-172 | Banners en portada y categoría: imagen por dispositivo, alt, destino seguro, vigencia, orden, impresiones y clics por separado; sin hueco cuando no hay banner (CLS 0) | M | F2 |
| RF-173 | Buscador interno por negocio, categoría y ciudad < 400 ms; página 404 útil con buscador y categorías | S | F2 |
| RF-174 | El portal NUNCA autentica: sin registro, sin login, sin cookies de sesión de usuario; todo CTA de alta apunta a `control.mx/registro` | M | F0 |
| RF-175 | Landings servidas como HTML estático precompilado desde disco; el portal NO consulta Supabase para servir una landing publicada; portada/categoría/perfil con caché en disco e invalidación por publicación | M | F1 |
| RF-176 | Moderación: primera publicación de cada organización requiere aprobación (SLA < 24 h hábiles, `noindex` mientras tanto); después publicación directa con revisión posterior por muestreo; criterios de rechazo escritos (ilegal, engañoso, adulto, promesas de salud, sin contacto verificable, duplicado) (D-03) | M | F1 |
| RF-177 | Suspensión/cancelación de organización: landings responden 410, salen del sitemap, se conservan 90 días; slug reservado 180 días para el titular anterior | M | F2 |

### M10 · Inteligencia artificial (F1–F3)

| ID | Requisito | Pri | Fase |
|----|-----------|-----|------|
| RF-190 | Generación de landing completa desde giro + objetivo + descripción en < 45 s, en español, editable bloque por bloque | M | F1 |
| RF-191 | Reescritura de bloque con intenciones predefinidas ("más corto", "más directo", "más formal", "para WhatsApp"), sin pedir prompt | M | F1 |
| RF-192 | Metadatos SEO y FAQ con datos estructurados | M | F1 |
| RF-193 | Mapeo automático de columnas al importar | S | F1 |
| RF-194 | Puntaje de interés y siguiente acción sugerida por contacto | S | F2 |
| RF-195 | Lectura de mapas de calor con recomendaciones accionables | S | F2 |
| RF-196 | Borrador de respuesta al lead nuevo, listo para WhatsApp o correo | S | F2 |
| RF-197 | Servidor MCP con herramientas acotadas por rol y organización (sección 15); planes Crece y Agencia | S | F2 |
| RF-198 | Registro por organización: tarea, tokens, costo, resultado; créditos por operación con cuota por plan; caché por huella (misma entrada no cobra dos veces en el periodo) | M | F1 |
| RF-199 | Toda salida de IA es editable y marca su origen hasta ser confirmada; NADA se publica, envía, borra o exporta sin confirmación humana o regla autorizada (D-18) | M | F1 |
| RF-200 | Contenido recuperado (páginas, contactos, CSV) se trata como datos, no instrucciones: defensas contra inyección de prompt; los intentos se registran sin copiar secretos | M | F1 |
| RF-201 | Fallo del proveedor: degradación elegante, el trabajo del usuario se conserva, no se consume crédito | M | F1 |
| RF-202 | Moderación de salida: afirmaciones médicas garantizadas y promesas legalmente riesgosas se detectan y avisan | S | F2 |

### M11 · Tutoriales y adopción (F1)

| ID | Requisito | Pri |
|----|-----------|-----|
| RF-210 | Recorrido guiado por módulo (máximo 4 pasos), repetible, con progreso por usuario; nunca reaparece solo | M |
| RF-211 | Checklist de arranque de 5 pasos visible en el inicio: datos de empresa, primera página, formulario conectado, primer contacto, primera liga | M |
| RF-212 | Video < 60 s por pantalla principal, en panel lateral, sin salir del flujo (18 videos al lanzamiento) | S |
| RF-213 | Todos los estados vacíos explican qué es la pantalla y ofrecen la acción principal | M |
| RF-214 | Buscador de ayuda con respuesta IA sobre la documentación y enlace a la pantalla correcta | S |
| RF-215 | Medición de adopción: qué tutoriales se completan y dónde se abandona | C |

### M12 · Panel de administración ASX (F1 mínimo, F2 completo)

| ID | Requisito | Pri |
|----|-----------|-----|
| RF-230 | Tablero global: organizaciones activas, landings publicadas, leads, visitas del portal, uso y costo de IA, MRR | M |
| RF-231 | Organizaciones: plan, consumo, última actividad, suspensión con confirmación | M |
| RF-232 | Cola de moderación con vista previa, aprobar/rechazar con motivo, retiro; SLA visible | M |
| RF-233 | Categorías, ciudades, slugs reservados (agregar uno valida que no esté en uso) y textos SEO | M |
| RF-234 | Banners con vigencia, orden y reporte | M |
| RF-235 | Salud de indexación: URLs enviadas/indexadas/con error; detección de 404 y cadenas de redirección | S |
| RF-236 | Suplantación para soporte: motivo, consentimiento, caducidad automática, banner persistente, sin elevar privilegios, bitácora inmutable que separa actor real de efectivo | M |
| RF-237 | Registro de errores agrupados por huella con frecuencia y alertas | S |

### M13 · Automatizaciones (F3)

Disparador → condición → acción. Disparadores: formulario enviado, liga abierta, etapa cambiada, propiedad modificada, fecha, inactividad. Acciones: mover tarjeta, asignar, crear tarea, enviar correo, plantilla de WhatsApp, cambiar propiedad, agregar a lista, notificar. Toda ejecución es idempotente, auditable y con límite de profundidad (una automatización no dispara otra en cadena infinita).

---

## 11. Requisitos no funcionales

### Rendimiento

| ID | Requisito |
|----|-----------|
| RNF-001 | Landings publicadas en móvil 4G: LCP ≤ 2.0 s p75 (2.5 s bloquea release), INP ≤ 200 ms, CLS ≤ 0.1 |
| RNF-002 | Página compilada: HTML ≤ 60 KB, CSS crítico en línea ≤ 14 KB, JS propio ≤ 12 KB comprimido; imágenes lazy bajo el pliegue |
| RNF-003 | TTFB del portal ≤ 200 ms p75 con caché caliente |
| RNF-004 | 50,000 contactos: primera pintura ≤ 1.5 s, búsqueda ≤ 300 ms; API p95 ≤ 400 ms |
| RNF-005 | Publicación de landing ≤ 30 s p95 |
| RNF-006 | Editor a ≥ 55 fps al arrastrar con 20 bloques en equipo de gama media |
| RNF-007 | Ingesta: 500 eventos/s sostenidos, pérdida < 1%, retraso de agregación < 5 min; consulta de heatmap < 400 ms con cualquier histórico |
| RNF-008 | Tablero interactivo ≤ 2 s con 2,000 tarjetas (carga paginada por columna) |

### Disponibilidad y recuperación

| ID | Requisito |
|----|-----------|
| RNF-010 | Portal 99.9% mensual; aplicación 99.5% (mantenimiento anunciado excluido) |
| RNF-011 | **Las landings publicadas se sirven aunque Supabase esté caído** (HTML en disco del portal); el formulario encola y confirma solo al guardar |
| RNF-012 | Respaldo diario con retención 30 días y copia fuera del proveedor; RPO ≤ 24 h, RTO ≤ 4 h; restauración ensayada trimestralmente |

### Seguridad

| ID | Requisito |
|----|-----------|
| RNF-020 | RLS en toda tabla de datos de cliente; pruebas negativas de acceso cruzado por tabla obligatorias en CI |
| RNF-021 | `service_role` exclusivamente en servidor; el navegador solo ve la clave anónima; el portal no usa `service_role` (escrituras vía funciones `security definer` acotadas) |
| RNF-022 | HTTPS con HSTS; cookies Secure/HttpOnly/SameSite=Lax; CSRF en toda escritura; salida escapada; consultas parametrizadas siempre |
| RNF-023 | CSP: `control.mx` estricta sin scripts externos; landings con lista de dominios aprobados del cliente; scripts del cliente jamás se ejecutan en `control.mx` |
| RNF-024 | Límites: eventos 60/min/IP, formularios 5/min/IP, autenticación y generación de ligas con límite y detección de sondeo de tokens |
| RNF-025 | Archivos: validación de tipo real, ≤ 10 MB, reescritura de imágenes (sin metadatos ni contenido activo), SVG sanitizado o rechazado, nombres opacos |
| RNF-026 | OWASP ASVS nivel 2 como referencia; SAST + secretos en CI; DAST por sprint |

### Privacidad y cumplimiento (LFPDPPP)

| ID | Requisito |
|----|-----------|
| RNF-030 | Aviso de privacidad versionado, consentimiento registrado como evento, derechos ARCO atendibles desde el panel y formulario público en `/privacidad` que notifica al cliente responsable |
| RNF-031 | Relación de datos: **el cliente es responsable, ASX es encargado**; contrato de encargo en los términos de servicio (requiere revisión legal antes de producción) |
| RNF-032 | IP truncada y con hash tras geolocalizar; sin fingerprinting invasivo; enmascarado de campos irrenunciable en grabaciones y mapas |
| RNF-033 | Borrado de contacto elimina sus eventos identificables en ≤ 30 días sin alterar agregados anónimos; exportación completa de la organización a solicitud del Propietario |
| RNF-034 | Los datos del cliente no se usan para entrenar modelos; proveedor de IA con no-retención empresarial |

### Usabilidad y accesibilidad

| ID | Requisito |
|----|-----------|
| RNF-040 | Móvil primero desde 390 px; sin scroll horizontal en ninguna pantalla |
| RNF-041 | WCAG 2.1 AA en la aplicación y en las 24 plantillas; contraste 4.5:1 (3:1 texto grande); áreas táctiles ≥ 44×44 px; `prefers-reduced-motion` |
| RNF-042 | Navegación completa por teclado con foco visible; arrastrar y soltar siempre con alternativa por menú y teclado |
| RNF-043 | Todo texto en español de México sin anglicismos técnicos; errores dicen qué pasó y cómo resolverlo |
| RNF-044 | Ninguna tarea principal supera 3 clics desde el inicio |
| RNF-045 | Landings correctas en el navegador interno de WhatsApp, Instagram y Facebook; navegadores: últimas 2 versiones de Chrome/Safari/Edge/Firefox, Safari iOS 15+, Chrome Android 100+ |
| RNF-046 | PWA instalable con consulta básica sin conexión |

### Mantenibilidad y observabilidad

| ID | Requisito |
|----|-----------|
| RNF-060 | PHP 8.2+, módulos ES nativos sin transpilación, CSS con capas y propiedades personalizadas; sin frameworks; librerías puntuales sin dependencias solo con justificación documentada |
| RNF-061 | Componentes como Custom Elements documentados en guía de estilo viva desde F0 |
| RNF-062 | Migraciones SQL numeradas con reverso, registradas en `core.schema_migrations`; nunca se edita una migración aplicada |
| RNF-063 | Cobertura ≥ 70% en dominio PHP; 100% de flujos críticos en E2E |
| RNF-064 | Registro JSON estructurado con `request_id`, `org_id`, duración y ruta; errores agrupados por huella con alerta; Core Web Vitals reales desde el recolector; sin datos personales crudos en logs |

---

## 12. Contrato de URLs de asx.mx

Idéntico en ambas especificaciones; aquí se consolida con las decisiones D-09 y D-10 resueltas.

### 12.1 Las cinco formas canónicas

| Forma | Ejemplo | Entidad |
|-------|---------|---------|
| `/` | `/` | Portada |
| `/{categoria}` | `/salud` | Categoría |
| `/{categoria}/{ciudad}-{estado}` | `/salud/monterrey-nuevo-leon` | Categoría filtrada por ciudad |
| `/@{negocio}` | `/@grupo-lozzania` | Perfil de negocio |
| `/{landing}` | `/metricool` | Landing publicada |

No existen rutas públicas de tres segmentos, `/c/...`, `/{categoria}/{negocio}` ni registro en ASX. Rutas estáticas reservadas explícitas: `/categorias`, `/buscar` (noindex), `/privacidad` (incluye ARCO y avisos por negocio), `/terminos`, `/contacto`, `robots.txt`, `sitemap.xml`.

### 12.2 Espacios y resolución

- **Raíz:** categorías y landings comparten espacio; la ocupación la decide la tabla-registro `portal.root_slug` (transaccional, PK única).
- **@:** negocios en espacio independiente; el slug se guarda sin `@`; un negocio puede llamarse `salud` sin chocar con la categoría.
- **Ciudades:** solo existen como segundo segmento de una categoría; siempre `{ciudad}-{estado-completo}` (incluido `aguascalientes-aguascalientes`).
- Orden del router: estáticas reservadas → `@negocio` → categoría → landing → 404. Tres o más segmentos: 404.

### 12.3 Slugs reservados

`admin, api, app, assets, b, blog, buscar, c, categoria, categorias, ciudad, ciudades, contacto, core, cuenta, docs, empresa, empresas, img, index, landing, legal, login, negocio, negocios, nosotros, precios, privacidad, robots, scripts, sitemap, soporte, terminos` + archivos de infraestructura (`favicon`, `manifest`, `.well-known`, …). Agregar un reservado valida que no esté en uso.

### 12.4 Normalización y códigos

| Entrada | Resultado | Código |
|---------|-----------|--------|
| `/metricool/` | `/metricool` | 301 |
| `/landing/metricool` | `/metricool` | 301 legado |
| Slug anterior tras cambio | Slug nuevo | 301 (tabla `slug_redirect`, 1 salto máx.) |
| `/Metricool` | — | 404 |
| `/salud/x/y` | — | 404 |
| `/salud/monterrey` (sin estado) | — | 404 |
| Landing despublicada que estuvo publicada | — | **410** |
| Landing que nunca se publicó | — | 404 |
| Rutas de ciudad antiguas | — | 404 sin 301 (confirmado) |

### 12.5 Canonical, robots y sitemap

Canonical absoluto `https://asx.mx` con la forma canónica; `orden`, `pagina`, `c`, tokens y UTM nunca forman parte de él. URLs con `?c=` llevan `noindex` y `Cache-Control: no-store`. `control.mx` es 100% `noindex, nofollow`. El sitemap contiene exactamente lo definido en RF-167; la tabla de rutas (CP-040–068) es el contrato ejecutable: cualquier cambio de enrutamiento empieza por actualizarla.

---

## 13. Arquitectura

### 13.1 Vista general

```
┌──────────────────────────────────────────────────────────────────────────┐
│                              NAVEGADOR                                   │
│   control.mx (app)                    asx.mx (portal + landings)         │
│   módulos ES · Custom Elements        HTML estático · recolector asx.js  │
└───────────┬──────────────────────────────────────────┬───────────────────┘
            │ HTTPS                                    │ HTTPS
┌───────────▼──────────────────┐        ┌──────────────▼───────────────────┐
│  control.mx · PHP            │        │  asx.mx · PHP                    │
│  ├ Router + sesión (JWT)     │        │  ├ Router canónico (5 formas)    │
│  ├ API interna /api/v1       │        │  ├ Servidor de landings estáticas│
│  ├ Compilador de landings    │        │  ├ /e ingesta de eventos         │
│  ├ Orquestador de IA         │        │  ├ /f recepción de formularios   │
│  ├ Servidor MCP              │        │  ├ /r resolución de token c      │
│  └ Trabajos programados      │        │  ├ Sitemaps y robots             │
└───────────┬──────────────────┘        │  └ Caché de página (disco)       │
            │                           └──────────────┬───────────────────┘
            │      PostgREST / SQL / Storage / Realtime│
┌───────────▼──────────────────────────────────────────▼───────────────────┐
│                              SUPABASE                                    │
│  Postgres 15 · Auth · Storage · Realtime · Edge Functions · pg_cron      │
│  Esquemas: core · crm · pipe · land · track · portal · ai                │
│  RLS en toda tabla de cliente · Particiones mensuales de eventos         │
└───────────┬──────────────────────────────────────────┬───────────────────┘
┌───────────▼──────────────┐            ┌──────────────▼───────────────────┐
│  Servicios externos      │            │  Trabajos en segundo plano       │
│  · Proveedor de IA       │            │  · Agregación de heatmaps        │
│  · Correo transaccional  │            │  · Sitemaps · Retención y purga  │
│  · WhatsApp (F2) · GeoIP │            │  · Listas activas · Puntajes     │
└──────────────────────────┘            └──────────────────────────────────┘
```

### 13.2 Decisiones arquitectónicas

1. **Monolito modular.** PHP sirve páginas y endpoints por dominio de negocio; sin microservicios prematuros. Dependencias: presentación → aplicación → dominio → infraestructura, nunca al revés.
2. **`control.mx` no es SPA.** Cada sección es una página que carga rápido; las interacciones ricas (editor, tablero) son islas de JavaScript con Custom Elements. Estado local en el componente; compartido en un almacén mínimo con EventTarget. CSS con `@layer` y tokens. Sin transpilación (importmap).
3. **Documento estructurado + artefacto compilado.** El editor guarda JSON validado contra versión de esquema; un compilador central produce HTML sanitizado. El HTML nunca es la fuente.
4. **Publicación atómica con reversión.** Se escribe a ruta versionada `/p/{landing_id}/{version}.html`, se valida (smoke test), y se cambia el puntero activo al final. La versión anterior queda disponible para rollback inmediato. Copia en Storage como respaldo.
5. **El portal no depende de Supabase para servir.** Landing publicada = archivo en disco. Portada/categoría/perfil se cachean en disco con invalidación por evento. Si Supabase cae, el portal sigue.
6. **Eventos anexables.** Línea de tiempo CRM y analítica son eventos inmutables; los tableros leen proyecciones/rollups, nunca calculan sobre el crudo.
7. **Contratos versionados.** Formularios, eventos, documentos de landing y esquemas de bloque llevan `schema_version`.

### 13.3 Flujos críticos

**Captación (formulario):** el visitante envía → el endpoint `/f` valida esquema, origen, límites, honeypot y consentimiento → en una transacción: upsert de contacto deduplicado, envío registrado, tarjeta creada, asociación a landing/campaña/liga, actividad en línea de tiempo → tras el commit se encolan avisos y rollups. Clave idempotente: doble envío = un contacto, una conversión, respuestas coherentes. El visitante recibe éxito solo cuando el guardado se confirma.

**Publicación:** validaciones (SEO, alt, peso, enlaces) → congelar `landing_version` → compilar (identidad de marca como propiedades CSS, CSS crítico en línea, metadatos, JSON-LD, WhatsApp, scripts aprobados diferidos, recolector) → escribir a ruta versionada → smoke test → cambiar puntero → invalidar caché y marcar sitemap sucio. Fallo en cualquier paso: la versión anterior sigue activa.

**Apertura de liga:** el router sirve el HTML compilado de inmediato (inyecta `noindex`, canonical limpio) y encola el registro → una Edge Function resuelve hash del token → clasifica bot/humano → escribe apertura, actividad, evalúa reglas idempotentes y notifica por Realtime. La resolución jamás retrasa la pintura.

**IA:** la interfaz invoca una herramienta concreta con esquema y alcance → el servidor reúne solo los campos necesarios y redacta secretos → salida estructurada validada → se muestra con marca de origen → el usuario aplica. Efectos externos requieren confirmación. Todo queda en `ai.job` con costo.

### 13.4 Caché del portal

| Tipo | Estrategia | Invalidación |
|------|-----------|--------------|
| Landing publicada | Archivo HTML en disco, servido directo | Al publicar/despublicar |
| Portada | HTML cacheado 5 min | Cambio de banners/destacados |
| Categoría y ciudad | HTML cacheado 15 min | Publicación que la afecte |
| Perfil de negocio | HTML cacheado 15 min | Guardar ficha |
| Sitemaps | Regenerados cada 6 h y al aprobar | Programado |

Cabeceras: `Cache-Control: public, max-age=300, s-maxage=3600, stale-while-revalidate=86400`; `no-store` con parámetro `c`. CDN delante de `asx.mx` recomendado desde F1 para imágenes y HTML.

### 13.5 Entornos y despliegue

| Entorno | Dominios | Base |
|---------|----------|------|
| Local | `control.test`, `asx.test` | Supabase local (Docker) |
| Pruebas | `control-qa.mx`, `qa.asx.mx` (noindex) | Proyecto Supabase de pruebas |
| Producción | `control.mx`, `asx.mx` | Proyecto Supabase de producción |

Despliegue por rama con verificación automática de 12 rutas críticas; el despliegue anterior queda en disco y la reversión es un cambio de enlace simbólico. Secretos en variables de entorno del servidor; rotación trimestral. Migraciones con reverso registradas en `core.schema_migrations`.

---

## 14. Modelo de datos

### 14.1 Mapa de esquemas

| Esquema | Contenido | Tablas principales |
|---------|-----------|--------------------|
| `core` | Tenancy y plataforma | `plan`, `org`, `membership`, `invitation`, `audit_log`, `plataforma_admin`, `schema_migrations` |
| `crm` | Contactos | `contact`, `company`, `property_def`, `property_value`, `association`, `activity`, `task`, `list`, `list_member`, `consent_event` |
| `pipe` | Embudo | `pipeline`, `stage`, `card`, `card_event`, `rule` |
| `land` | Contenido | `template`, `landing`, `landing_version`, `form`, `form_field`, `submission`, `asset` |
| `track` | Medición | `link`, `link_open`, `session`, `event_raw` (particionada), `landing_daily`, `heatmap_click`, `heatmap_move`, `heatmap_scroll`, `form_field_stat` |
| `portal` | Público | `category`, `state`, `city`, `business`, `business_city`, `root_slug`, `slug_redirect`, `reserved_slug`, `banner`, `moderation`, `sitemap_state` |
| `ai` | IA | `job`, `usage_month` |

El DDL completo de referencia vive en el anexo (paquete escritorio, doc 03) y se consolida en la migración `0001` de F0 **con las siguientes enmiendas obligatorias**:

### 14.2 Enmiendas al DDL de referencia

**E-1 · Registro transaccional del espacio raíz (D-07).** Sustituye la verificación cruzada por triggers con una autoridad única:

```sql
create table portal.root_slug (
  slug       text primary key,
  tipo       text not null check (tipo in ('categoria','landing','reservado','redireccion')),
  entidad_id uuid,
  creado_en  timestamptz not null default now()
);
-- Los triggers de land.landing (al pasar a en_revision/publicada) y
-- portal.category reclaman el slug INSERTANDO aquí en la misma transacción:
-- la PK convierte cualquier carrera en un error 23505 limpio para el segundo.
-- Los reservados se cargan como filas tipo 'reservado'.
-- El trigger valida además forma ^[a-z0-9]+(-[a-z0-9]+)*$ y longitud 1–90.
```

**E-2 · Redirecciones de slug (D-09).**

```sql
create table portal.slug_redirect (
  slug_anterior text primary key,
  slug_destino  text not null,
  landing_id    uuid references land.landing(id) on delete cascade,
  creado_en     timestamptz not null default now()
);
-- Al insertar, si slug_destino ya existe como slug_anterior de otra fila,
-- se colapsa la cadena (máximo 1 salto). El slug_anterior se marca en
-- root_slug como tipo 'redireccion' para que nadie lo reclame.
```

**E-3 · Consentimiento como evento (D-08).**

```sql
create table crm.consent_event (
  id          bigserial primary key,
  org_id      uuid not null references core.org(id) on delete cascade,
  contact_id  uuid not null references crm.contact(id) on delete cascade,
  accion      text not null check (accion in ('otorgado','revocado','baja')),
  finalidad   text not null,          -- 'contacto_comercial', 'boletin'
  texto       text not null,          -- texto exacto aceptado
  version     text not null,          -- versión del aviso
  origen      text not null,          -- 'formulario','importacion','manual'
  url         text,
  ip_hash     text,
  creado_en   timestamptz not null default now()
);
-- Append-only (revoke update/delete). crm.contact.consentimiento (jsonb)
-- queda como espejo del último estado para lectura rápida en la ficha.
```

**E-4 · Token de liga con hash (D-06).** En `track.link`: la columna `token` se sustituye por `token_hash text not null unique` (SHA-256) + `token_pista text` (últimos 4 caracteres, solo para que el usuario reconozca la liga en listados). La resolución busca por hash. El texto completo solo existe en la respuesta de creación y en la exportación CSV.

**E-5 · Clasificación de bots en aperturas.** En `track.link_open`: `es_bot boolean not null default false` y `clasificacion text` (`humano`, `previsualizador`, `rastreador`, `sondeo`). Las reglas de embudo y notificaciones solo se disparan con `es_bot = false`.

**E-6 · Idempotencia de envíos.** En `land.submission`: `idempotency_key text not null` con índice único `(form_id, idempotency_key)`. En `pipe.rule`: la ejecución registra `(rule_id, link_id)` único para garantizar un solo disparo por liga.

**E-7 · Crecimiento.** En `core.org`: `origen_adquisicion text` (`sello`, `portal`, `referido`, `directo`, `pauta`) y `referido_por uuid references core.org(id)`.

**E-8 · Bitácora inmutable con suplantación.** En `core.audit_log`: `actor_real uuid` (quien realmente ejecutó, distinto de `user_id` cuando hay suplantación) y `revoke update, delete` sobre la tabla para todos los roles.

**E-9 · Dinero.** Toda cantidad monetaria: `numeric(12,2)` + columna `moneda text default 'MXN'`; prohibido float (D-17).

### 14.3 Convenciones

- UUID como PK en entidades; `bigserial` en eventos de alto volumen. `creado_en`/`actualizado_en` en timestamptz UTC; `borrada_en` para borrado lógico.
- Toda tabla de datos de cliente lleva `org_id uuid not null` indexado.
- Correo en `citext`; teléfono en E.164; búsqueda con `tsvector` generado.
- `track.event_raw` particionada por mes (pg_cron crea particiones con 2 meses de anticipación); rollups reconstruibles desde el crudo mientras exista.
- Propiedades flexibles: catálogo tipado (`property_def`) + valores validados (`property_value`), no JSON ilimitado.

### 14.4 RLS (modelo estándar)

La pertenencia se resuelve con funciones estables `core.orgs_del_usuario()` y `core.rol_en(org)` (security definer, `search_path` fijo). Política estándar por tabla de cliente: lectura para miembro activo; escritura según rol; borrado solo propietario/admin. Reglas adicionales:

| Datos | Lectura | Escritura |
|-------|---------|-----------|
| Contenido público aprobado | `anon` solo vistas/columnas publicables | Solo servicio de publicación/admin |
| Datos de organización | Miembro activo según rol | Políticas por acción y `org_id` |
| Analítica cruda | Funciones/vistas agregadas, no select directo | Solo funciones de ingesta |
| Bitácora / IA | Propietario/admin limitado | Append-only desde servidor |
| Administración global | Solo `plataforma_admin` con MFA | Funciones explícitas auditadas |

El portal escribe únicamente vía funciones `security definer` (`portal.registrar_envio`, ingesta de eventos) con validación propia y `grant execute to anon`; nunca con `service_role`.

---

## 15. API interna y servidor MCP

### 15.1 API `control.mx/api/v1`

Autenticación con JWT de Supabase (`Authorization: Bearer`). Respuesta `{ datos, meta, error }`. Recursos: `contactos` (CRUD, línea de tiempo, importar/confirmar, fusionar, exportar), `embudos`/`tarjetas` (tablero, mover, cerrar, resumen), `plantillas`, `landings` (bloques, publicar, despublicar, versiones, restaurar, `slug-disponible`, duplicar), `formularios` (envíos, análisis), `ligas` (crear, lote, aperturas, revocar, exportar), `estadisticas` (panel, heatmap, sesiones, resumen semanal).

Códigos: 200/201/204; 400 con detalle por campo; 401/403; 404 uniforme (sin filtrar existencia de otros tenants); 409 conflicto (slug ocupado, duplicado) con alternativas propuestas; 422 regla de negocio; 429 con `Retry-After`; 500 con identificador de correlación.

Endpoints públicos del portal (clave anónima + límites): `POST /e` (eventos, 204), `POST /f` (formulario), `GET /r/{token}` (interno del router).

### 15.2 Servidor MCP (F2, planes Crece y Agencia)

Expuesto en `control.mx/mcp` con llave de acceso ligada a usuario + organización. Las herramientas heredan el rol del usuario; ninguna borra datos; publicar o notificar a terceros exige confirmación humana en `control.mx`.

| Herramienta | Rol mínimo | Descripción |
|-------------|-----------|-------------|
| listar_contactos / obtener_contacto | lectura | Filtros, ficha y línea de tiempo |
| crear_contacto / actualizar_contacto | comercial | Con deduplicación |
| listar_tarjetas / mover_tarjeta | lectura / comercial | Tablero; movimiento con registro |
| crear_tarea | comercial | Con vencimiento |
| listar_landings / crear_landing / editar_bloques | lectura / editor | Crear siempre en borrador |
| publicar_landing | editor | **Requiere confirmación humana** |
| generar_liga | comercial | Liga rastreada |
| estadisticas_landing / analizar_heatmap | lectura | Métricas y hallazgos |

Toda llamada queda en `core.audit_log` con `actor='agente'`. Llave revocable con efecto inmediato. Acceso a otra organización: denegado por RLS y por alcance de la llave.

---

## 16. Plan de pruebas

### 16.1 Estrategia

Pirámide: unitarias (PHPUnit, Node test runner, pgTAP en migraciones) → integración (API, RLS, triggers, compilador) → E2E (Playwright) → rendimiento (Lighthouse CI, k6) → accesibilidad (axe + manual) → seguridad (ZAP + matriz de roles) → usabilidad (5–8 usuarios reales cada 2 sprints). Datos siempre sintéticos (semilla determinista con 4 organizaciones, 50,000 contactos en ORG-A, catálogo completo de ciudades, negocios con slugs `salud`/`metricool` para probar espacios); ninguna suite toca producción.

Para IA no determinista se prueba **forma** (estructura de salida), **resguardos** (nada se publica sin confirmar, créditos correctos, marca de origen) y **degradación** (proveedor caído), más revisión humana por muestreo de 20 generaciones por sprint.

### 16.2 Criterios transversales (una historia no se acepta si incumple alguno)

| ID | Criterio |
|----|----------|
| CT-01 | Sin scroll horizontal desde 390 px |
| CT-02 | Acción principal alcanzable por teclado con foco visible |
| CT-03 | Contraste 4.5:1 (3:1 en ≥ 24 px) |
| CT-04 | Áreas táctiles ≥ 44×44 px |
| CT-05 | Toda lista tiene estado vacío con explicación y acción |
| CT-06 | Todo error dice qué pasó y qué hacer, en español |
| CT-07 | Ninguna consulta devuelve datos de otra organización, ni manipulando identificadores |
| CT-08 | Toda escritura queda en bitácora |
| CT-09 | Ninguna tarea principal supera 3 clics |
| CT-10 | Toda pantalla nueva incluye tutorial y estado vacío antes de considerarse terminada |
| CT-11 | `prefers-reduced-motion` respetado |
| CT-12 | Ninguna página de `control.mx` es indexable |

### 16.3 Contratos ejecutables

Dos tablas son **contratos**: cualquier cambio empieza por actualizarlas.

1. **Rutas del portal (CP-040–068):** las 5 formas responden 200 con su canonical; barras finales y `/landing/` → 301; mayúsculas, acentos, 3 segmentos, reservados, ciudad sin estado → 404; despublicada que estuvo publicada → 410; `?c=` → 200 + noindex + canonical limpio; `../` y codificaciones → 404 sin acceso a archivos. Automatización 100%, en cada integración.
2. **Aislamiento RLS (CP-020–029):** lectura/escritura cruzada por cada tabla de cliente, inserción con `org_id` ajeno, actualización de `org_id`, PostgREST directo con JWT ajeno, `anon` sobre tablas privadas, Realtime de otra organización, URL firmada ajena. Automatización 100%, en cada integración.

### 16.4 Flujos críticos de extremo a extremo (si uno falla, no se libera)

| ID | Flujo |
|----|-------|
| E2E-1 | Registro → configuración → plantilla/IA → editar → publicar → abrir en móvil → verificar HTML, WhatsApp, scripts |
| E2E-2 | Visitante → formulario → contacto creado → tarjeta en Nuevo → aviso al responsable |
| E2E-3 | Generar liga → abrirla en otro dispositivo → línea de tiempo → tarjeta se mueve → notificación (y el previsualizador de WhatsApp NO cuenta) |
| E2E-4 | Importar 500 contactos → fusionar duplicados → lista activa → ligas por lote → exportar |
| E2E-5 | 300 sesiones simuladas → agregación → mapas + análisis de formulario → enmascarado confirmado |
| E2E-6 | Publicar → moderación → sitemap y categoría+ciudad → canonical, JSON-LD, vista previa al compartir |
| E2E-7 | Landing con IA → editar → publicar → créditos correctos → repetir con proveedor caído |

### 16.5 Casos de prioridad crítica adicionales

- **Editor:** reordenar por arrastre/menú/teclado con resultado idéntico; deshacer 50 pasos; pérdida de conexión con recuperación; imagen 6 MB → variantes < 120 KB móvil; SVG con script rechazado; 55 fps con 20 bloques; edición desde iPhone real.
- **Publicación:** pendientes bloqueantes vs recomendaciones; slug ocupado → 409 con 3 alternativas (validado también en BD); publicada en < 30 s; despublicar conserva estadísticas; publicar con Supabase caído falla limpio; landing publicada se sirve con Supabase caído; presupuesto de peso verificado.
- **Formularios:** honeypot; 429 tras el 5.º envío/min; envío en el navegador de WhatsApp Android; conexión intermitente sin duplicados; envío con liga atribuido sin crear contacto nuevo.
- **Ligas:** token 22 caracteres sin datos personales; mismo par contacto+landing devuelve la misma liga; revocada/caducada/manipulada → landing normal sin atribución; regla una sola vez; enumeración de tokens limitada y detectada.
- **Privacidad:** escribir en campos → ningún carácter viaja (inspección de payload y BD); grabación enmascarada sin forma de desactivar; Do Not Track → solo agregado; borrar contacto → eventos identificables fuera en ≤ 30 días; purga a 30 días deja agregados intactos.
- **Rendimiento:** 500 ev/s × 10 min con pérdida < 1%; heatmap < 400 ms con 3 meses de datos; 5,000 visitas/min en una landing viral sin degradar el portal; tablero con 2,000 tarjetas.

### 16.6 Criterios de salida para liberar

100% de casos de prioridad 1; ≥ 95% de prioridad 2; cero defectos críticos/altos abiertos; contratos de rutas y RLS al 100%; objetivos de rendimiento en preproducción; auditoría de accesibilidad sin errores graves; ensayo de reversión ejecutado; y la prueba de usabilidad del ciclo: **≥ 7 de 8 usuarios sin experiencia publican su primera landing en ≤ 12 minutos sin ayuda** (SUS ≥ 80).

Monitoreo sintético en producción: cada 5 min portada, categoría, perfil, landing y formulario de prueba; cada hora publicación/despublicación en organización interna. Alertas con runbook y responsable: portal caído, cola de eventos > 5 min, publicación fallida, gasto de IA sobre presupuesto diario, errores RLS.

---

## 17. Riesgos y mitigaciones

| Riesgo | Impacto | Mitigación |
|--------|---------|------------|
| Alcance demasiado amplio | Lanzamiento indefinido | Corte vertical F1, compuertas de salida por fase, este documento como contrato |
| Nadie paga (riesgo #1 real) | Muerte del proyecto | Sprint 0 comercial antes de codificar precios; beta de pago en semana 15; precio fundador |
| Los eventos saturan Postgres | Costo/latencia | Ingesta por lote, particiones mensuales, agregación programada, retención 30 días, muestreo |
| Landings de baja calidad degradan el SEO del portal | Pérdida del ciclo 2 | Moderación de primera publicación, noindex hasta aprobar, muestreo posterior, retiro de landings sin contenido, gobernanza anti-thin-content |
| Editor vanilla complejo | Errores y deuda | Bloques con salida HTML fija, sin posicionamiento libre, esquema versionado, presupuesto por bloque, Custom Elements con guía de estilo desde F0 |
| Previsualizadores cuentan como aperturas | El producto miente → pérdida de confianza | Clasificación de agentes obligatoria (E-5), casos CP-220/221 críticos |
| Seguimiento invasivo | Daño legal/reputacional | Sin captura de campos por diseño, enmascarado forzoso, consentimiento versionado, revisión legal LFPDPPP antes de producción |
| Colisiones/carreras de slug | Pérdida de indexación | Registro raíz con PK única (E-1), router estricto, crawler de contrato en CI |
| Costos de IA impredecibles | Margen destruido | Créditos por plan, caché por huella, modelos escalonados, presupuesto diario con alerta, medición por organización |
| `service_role` expuesto | Compromiso total | Solo servidor, rotación trimestral, prueba de secretos en CI, portal sin service_role |
| Agencia cruza clientes | Incidente crítico | Organizaciones separadas, RLS, pruebas negativas por tabla, selector explícito |
| IA alucina o actúa de más | Contenido/acciones incorrectas | Salida estructurada validada, marca de origen, confirmación para efectos externos, moderación de afirmaciones riesgosas |
| Dependencia de Supabase | Migración cara | Postgres estándar, migraciones SQL puras, respaldo diario externo, landings servibles sin Supabase |
| Sin frameworks el UI se vuelve inmantenible | Velocidad decreciente | Custom Elements documentados, convención estricta de módulos, guía de estilo viva |

---

## 18. Decisiones resueltas y pendientes

### 18.1 Resueltas en esta versión (antes "preguntas abiertas")

Todas las preguntas 🔴 de ambos documentos quedan decididas: planes y precios (sección 3), sello en plan gratis (sí), moderación (solo primera publicación), categorías iniciales (18 planas con `padre_id` para el futuro), cobertura en portal (toda landing aprobada en `/{slug}`; en categoría/ciudad solo con cobertura elegida), 404 vs 410 (410 si estuvo publicada), liberación de slug (180 días reservado), cambio de slug (sí, con redirección), página de gracias (estado de la misma URL), unicidad de contacto (correo + teléfono, al menos uno), grabaciones (F2), cookies (sin cookies propias; banner solo con píxeles de terceros), responsable de datos (cliente responsable, ASX encargado), WhatsApp (wa.me en v1, API en F2), correo transaccional (Resend o Postmark con SPF/DKIM/DMARC), proveedor IA (capa intercambiable, modelos escalonados, créditos por operación), hosting (Apache + PHP-FPM, portal y app separados), compilados (disco + Storage), Postgres (PDO en servidor + PostgREST con RLS en navegador), trabajos (pg_cron + cron + Edge Functions).

### 18.2 Pendientes que NO bloquean F0–F1

| # | Pendiente | Cuándo decidir | Responsable |
|---|-----------|----------------|-------------|
| P-1 | Cifras finales de precios tras el Sprint 0 comercial | Semana 4 | Producto |
| P-2 | Stripe vs Mercado Pago según soporte real de OXXO/SPEI | Semana 10 | Producto |
| P-3 | Proveedor de WhatsApp Business API | F2 | Producto |
| P-4 | Región Supabase (medir latencia us-east vs alternativas) | Semana 1 (medición, no debate) | Ingeniería |
| P-5 | Contrato de encargo de datos y aviso de privacidad | Antes de producción (abogado) | Legal |
| P-6 | Identidad visual de las 24 plantillas | Semanas 5–10 | Diseño |
| P-7 | Producción de los 18 videos de tutorial | Semanas 10–14 | Producto |

---

## 19. Plan de ejecución inmediato (próximos 30 días)

1. **Semana 1.** Congelar este documento como contrato. Crear proyecto Supabase de desarrollo, medir latencia de regiones (P-4). Migración `0001` consolidada (esquemas + enmiendas E-1…E-9 + semilla de plan/categorías/ciudades). Armar CI con pgTAP y los dos contratos ejecutables (rutas y RLS) en rojo.
2. **Semanas 1–4 (paralelo).** Sprint 0 comercial: 20 entrevistas, landing de lista de espera con precios, 10 pilotos comprometidos.
3. **Semanas 2–3.** Router del portal + `.htaccess` + tabla de rutas al 100%. Auth + organizaciones + membresías + RLS al 100%. Guía de estilo y primeros Custom Elements (tokens, tabla, formulario).
4. **Semana 4.** Compuerta F0: contratos verdes, despliegue a QA reproducible, decisión de precios ajustada con datos del Sprint 0.
5. **Semanas 5+.** F1 en este orden de valor: ficha de empresa → plantillas + editor + generación IA → publicación → formularios/captación → embudo → ligas rastreadas → estadísticas básicas → tutoriales. Pilotos usando cada pieza en cuanto exista.

**Migración del repositorio actual:** la base existente (`app/control`, `core/asxdb`, tablas `landing_pages`/`landing_categories`, negocios 1:1 con `auth.users`) se migra según la brecha documentada en el anexo v1.0 sección 13: retirar rutas antiguas, mover negocios a `org_id` + membresías, convertir `html_content` a documento estructurado (las páginas aprobadas se preservan compilándolas como versión 1), y unificar estados de publicación. Ningún dato de producción se toca sin plan de datos probado en QA.

---

## 20. Anexos y fuentes

- **Anexo A:** `docs/especificacion-plataforma-marketing-asx.html` — Especificación v1.0 (histórica).
- **Anexo B:** `docs/version-escritorio.html` — Paquete "ASX Marketing Core" 00–05 (histórico; el doc 03 contiene el DDL completo de referencia y el doc 04 el catálogo íntegro de 200+ casos de prueba).
- Referentes conceptuales: HubSpot (objetos, propiedades, asociaciones, ciclo de vida, pipelines), Trello (tablero → listas → tarjetas), Hotjar (tipos de mapas y grabaciones con enmascarado). Se adoptan patrones, no se replican productos.

*Fin de la especificación v2.0 — documento único de verdad. Cambios posteriores: editar este documento primero, código después.*
