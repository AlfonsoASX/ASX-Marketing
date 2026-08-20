#!/usr/bin/env bash
set -euo pipefail

ASX_URL="${ASX_URL:-http://127.0.0.1:8081}"
CONTROL_URL="${CONTROL_URL:-http://127.0.0.1:8082}"
FAILURES=0

check_status() {
  local base="$1" route="$2" expected="$3"
  local code
  code="$(curl -sS -o /tmp/asx-marketing-smoke-body -w '%{http_code}' "${base}${route}")"
  if [[ "$code" != "$expected" ]]; then
    echo "FAIL ${route}: esperado ${expected}, recibido ${code}"
    FAILURES=$((FAILURES + 1))
  fi
}

check_contains() {
  local base="$1" route="$2" pattern="$3"
  if ! curl -sS "${base}${route}" | rg -q "$pattern"; then
    echo "FAIL ${route}: falta ${pattern}"
    FAILURES=$((FAILURES + 1))
  fi
}

check_not_contains() {
  local base="$1" route="$2" pattern="$3"
  if curl -sS "${base}${route}" | rg -q "$pattern"; then
    echo "FAIL ${route}: no debe contener ${pattern}"
    FAILURES=$((FAILURES + 1))
  fi
}

check_count() {
  local base="$1" route="$2" pattern="$3" expected="$4"
  local count
  count="$(curl -sS "${base}${route}" | rg -o "$pattern" | wc -l | tr -d ' ')"
  if [[ "$count" != "$expected" ]]; then
    echo "FAIL ${route}: esperado ${expected} × ${pattern}, recibido ${count}"
    FAILURES=$((FAILURES + 1))
  fi
}

check_header() {
  local base="$1" route="$2" pattern="$3"
  if ! curl -sSI "${base}${route}" | tr -d '\r' | rg -qi "$pattern"; then
    echo "FAIL ${route}: falta encabezado ${pattern}"
    FAILURES=$((FAILURES + 1))
  fi
}

check_order() {
  local base="$1" route="$2" first="$3" second="$4" third="$5" body first_line second_line third_line
  body="$(curl -sS "${base}${route}")"
  first_line="$(printf '%s' "$body" | rg -n -m1 "$first" | cut -d: -f1)"
  second_line="$(printf '%s' "$body" | rg -n -m1 "$second" | cut -d: -f1)"
  third_line="$(printf '%s' "$body" | rg -n -m1 "$third" | cut -d: -f1)"
  if [[ -z "$first_line" || -z "$second_line" || -z "$third_line" ]] || ! (( first_line < second_line && second_line < third_line )); then
    echo "FAIL ${route}: orden esperado ${first} → ${second} → ${third}"
    FAILURES=$((FAILURES + 1))
  fi
}

ASX_200=(/ /categorias /comida-y-bebidas /salud-y-bienestar /salud-y-bienestar/merida-yucatan /@clinica-nova /transformacion-digital /ingresar /cuenta /impulsa-tu-negocio /buscar /privacidad /terminos /contacto /robots.txt /sitemap.xml)
for route in "${ASX_200[@]}"; do check_status "$ASX_URL" "$route" 200; done
check_status "$ASX_URL" /salud/merida 404
check_status "$ASX_URL" /Metricool 404
check_status "$ASX_URL" /salud/merida-yucatan/extra 404
check_status "$ASX_URL" '/salud/m%C3%A9rida-yucatan' 404
check_status "$ASX_URL" /no-existe 404
check_status "$ASX_URL" /pagina-retirada 410
check_status "$ASX_URL" /salud-y-bienestar/ 301
check_status "$ASX_URL" /landing/impulsa-tu-negocio 301
check_contains "$ASX_URL" / '<link rel="canonical" href="https://asx.mx/">'
check_contains "$ASX_URL" '/impulsa-tu-negocio?c=demo' 'noindex, follow'
check_contains "$ASX_URL" '/impulsa-tu-negocio?c=demo' '<link rel="canonical" href="https://asx.mx/impulsa-tu-negocio">'
check_contains "$ASX_URL" /@clinica-nova 'LocalBusiness'
check_contains "$ASX_URL" / 'SearchAction'
check_contains "$ASX_URL" /sitemap.xml 'salud-y-bienestar/merida-yucatan'
check_contains "$ASX_URL" '/buscar?q=sin-coincidencias-xyz' 'No encontramos coincidencias'
check_count "$ASX_URL" /categorias 'class="category-card"' 22
check_count "$ASX_URL" / 'class="category-card"' 22
check_count "$ASX_URL" / 'class="landing-card"' 6
check_count "$ASX_URL" / 'class="landing-card__preview"' 6
check_count "$ASX_URL" / 'Crea tu página gratis' 1
check_order "$ASX_URL" / 'Explora por categoría' 'Páginas recientes' 'Negocios recientes'
check_contains "$ASX_URL" / '<a class="button button--ghost" href="/ingresar" data-account-link>Iniciar sesión</a>'
check_contains "$ASX_URL" /ingresar 'Negocios favoritos'
check_contains "$ASX_URL" /cuenta 'Desde ASX no se crean ni administran páginas de negocio'
check_contains "$ASX_URL" /cuenta 'noindex, nofollow, noarchive'
check_contains "$ASX_URL" /transformacion-digital '/assets/landing.css'
check_contains "$ASX_URL" /transformacion-digital 'class="lp lp--midnight"'
check_not_contains "$ASX_URL" /transformacion-digital '/assets/site.css'
check_not_contains "$ASX_URL" /transformacion-digital 'class="site-header"'
check_not_contains "$ASX_URL" /transformacion-digital 'class="site-footer"'
check_contains "$ASX_URL" /consultoriohomeopaticovizcaino 'class="lp lp--sage"'
check_contains "$ASX_URL" /ruta-charra 'class="lp lp--terracotta"'
check_contains "$ASX_URL" /mejor-hosting-mexico 'class="lp lp--electric"'
check_contains "$ASX_URL" /metricool 'class="lp lp--violet"'
check_contains "$ASX_URL" /lozzania 'class="lp lp--plum"'
check_status "$ASX_URL" /consulta-homeopatica 301
check_contains "$ASX_URL" /salud-y-bienestar/puebla-puebla 'noindex, follow'
check_not_contains "$ASX_URL" /salud-y-bienestar 'Filtrar por nombre o ciudad'
check_not_contains "$ASX_URL" /salud-y-bienestar 'Mejor calificados'
check_header "$ASX_URL" '/impulsa-tu-negocio?c=demo' '^Cache-Control: no-store$'
check_header "$ASX_URL" /cuenta '^Cache-Control: no-store$'
check_header "$ASX_URL" /cuenta '^X-Robots-Tag: noindex, nofollow, noarchive$'

CONTROL_ROUTES=(
  /ingresar /registro /recuperar /verificar /dos-pasos /onboarding /inicio /notificaciones
  /contactos /contactos/nuevo /contactos/luis-ortega /contactos/importar /contactos/empresas /contactos/listas /contactos/tareas /contactos/propiedades
  /empresa /paginas /paginas/plantillas /paginas/nueva /paginas/recursos /paginas/demo/editor /paginas/demo/versiones /paginas/demo/seo
  /formularios /formularios/nuevo /formularios/demo/editar /formularios/demo/envios
  /embudo /embudo/configuracion /ligas /ligas/nueva /ligas/lote /ligas/demo
  /estadisticas /estadisticas/demo /estadisticas/demo/heatmap /estadisticas/demo/formulario /estadisticas/grabaciones /estadisticas/reportes /campanas
  /automatizaciones /secuencias /experimentos /mensajes /referidos /asistente /ayuda
  /ajustes /ajustes/equipo /ajustes/plan /ajustes/integraciones /ajustes/agentes /ajustes/ia /ajustes/fiscal /ajustes/auditoria /ajustes/privacidad
  /admin /admin/organizaciones /admin/moderacion /admin/catalogos /admin/banners /admin/indexacion /admin/ia /admin/errores /admin/soporte
)
for route in "${CONTROL_ROUTES[@]}"; do check_status "$CONTROL_URL" "$route" 200; done
check_status "$CONTROL_URL" /no-existe 404
check_contains "$CONTROL_URL" /inicio '<meta name="robots" content="noindex, nofollow, noarchive">'
check_header "$CONTROL_URL" /inicio '^X-Robots-Tag: noindex, nofollow$'
check_contains "$CONTROL_URL" /inicio 'data-sidebar'
check_contains "$CONTROL_URL" /paginas/demo/editor 'Agregar bloques'
check_contains "$CONTROL_URL" /embudo 'draggable="true"'
check_count "$CONTROL_URL" /paginas/plantillas 'class="panel template-card"' 24
check_count "$CONTROL_URL" /ayuda 'class="tutorial-card"' 18

if (( FAILURES > 0 )); then
  echo "${FAILURES} comprobaciones fallaron"
  exit 1
fi

echo "Smoke tests completos: ${#ASX_200[@]} rutas ASX, ${#CONTROL_ROUTES[@]} rutas Control y contratos clave."
