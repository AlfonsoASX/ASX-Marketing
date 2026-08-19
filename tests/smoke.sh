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

ASX_200=(/ /categorias /salud /salud/merida-yucatan /@clinica-nova /impulsa-tu-negocio /buscar /privacidad /terminos /contacto /robots.txt /sitemap.xml)
for route in "${ASX_200[@]}"; do check_status "$ASX_URL" "$route" 200; done
check_status "$ASX_URL" /salud/merida 404
check_status "$ASX_URL" /Metricool 404
check_status "$ASX_URL" /salud/merida-yucatan/extra 404
check_status "$ASX_URL" '/salud/m%C3%A9rida-yucatan' 404
check_status "$ASX_URL" /no-existe 404
check_status "$ASX_URL" /pagina-retirada 410
check_status "$ASX_URL" /salud/ 301
check_status "$ASX_URL" /landing/impulsa-tu-negocio 301
check_contains "$ASX_URL" / '<link rel="canonical" href="https://asx.mx/">'
check_contains "$ASX_URL" '/impulsa-tu-negocio?c=demo' 'noindex, follow'
check_contains "$ASX_URL" '/impulsa-tu-negocio?c=demo' '<link rel="canonical" href="https://asx.mx/impulsa-tu-negocio">'
check_contains "$ASX_URL" /@clinica-nova 'LocalBusiness'
check_contains "$ASX_URL" / 'SearchAction'
check_contains "$ASX_URL" /sitemap.xml 'salud/merida-yucatan'
check_contains "$ASX_URL" '/buscar?q=sin-coincidencias-xyz' 'No encontramos coincidencias'
check_count "$ASX_URL" /categorias 'class="card-link"' 18
check_contains "$ASX_URL" /salud/puebla-puebla 'noindex, follow'
check_header "$ASX_URL" '/impulsa-tu-negocio?c=demo' '^Cache-Control: no-store$'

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
