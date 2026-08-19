<?php
/**
 * Endpoints públicos del portal: `/e` ingesta de eventos, `/f` recepción de
 * formularios y `/r/{token}` resolución de liga rastreada (15.1).
 *
 * En esta entrega validan, aplican límites y responden con el contrato
 * definitivo, pero no escriben en base: donde iría la llamada a la función
 * `security definer` correspondiente queda marcado el punto exacto.
 */

declare(strict_types=1);

namespace Asx;

/**
 * @param array<string,mixed> $datos
 * @param array<string,mixed> $consulta
 */
function atenderEndpoint(string $endpoint, array $datos, array $consulta): void
{
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');

    match ($endpoint) {
        'endpoint-e' => ingestaEventos($datos),
        'endpoint-f' => recepcionFormulario($datos),
        'endpoint-r' => resolucionLiga($datos, $consulta),
        default      => responder(404, ['error' => ['codigo' => 'no_encontrado', 'mensaje' => 'Recurso no encontrado.']]),
    };
}

/**
 * `POST /e` · Ingesta por lote del recolector `asx.js`.
 *
 * Responde 204 siempre que el lote sea aceptable: el recolector no debe
 * reintentar por un evento mal formado, y la landing nunca depende de esta
 * respuesta (RF-130).
 *
 * @param array<string,mixed> $datos
 */
function ingestaEventos(array $datos): void
{
    if (($datos['metodo'] ?? 'GET') !== 'POST') {
        responder(405, ['error' => ['codigo' => 'metodo_no_permitido', 'mensaje' => 'Usa POST.']]);
        return;
    }

    // Límite de 60 eventos por minuto por IP (RNF-024).
    if (!dentroDelLimite('eventos', 60)) {
        header('Retry-After: 60');
        responder(429, ['error' => ['codigo' => 'limite_excedido', 'mensaje' => 'Demasiados eventos. Intenta más tarde.']]);
        return;
    }

    $lote = cuerpoJson();
    if (!is_array($lote['eventos'] ?? null)) {
        http_response_code(204);
        return;
    }

    $tiposValidos = ['pageview', 'scroll', 'click', 'form_start', 'form_submit', 'wa_click', 'exit', 'move', 'field_focus', 'field_blur'];

    foreach ($lote['eventos'] as $evento) {
        if (!is_array($evento) || !in_array($evento['t'] ?? '', $tiposValidos, true)) {
            continue;
        }

        // Barrera de privacidad: ningún campo de contenido entra jamás, aunque
        // el cliente lo mande. La captura de texto no existe por diseño (RF-141).
        unset($evento['valor'], $evento['value'], $evento['texto'], $evento['contenido']);

        // → track.ingestar_evento(...): función `security definer` idempotente
        //   por (sesion, t, seq). Aquí no se escribe todavía.
    }

    http_response_code(204);
}

/**
 * `POST /f` · Recepción de un formulario de landing.
 *
 * El envío real es atómico e idempotente (RF-073): en una transacción hace
 * upsert del contacto deduplicado, registra el envío, crea la tarjeta en el
 * embudo y asocia landing, campaña y liga.
 *
 * @param array<string,mixed> $datos
 */
function recepcionFormulario(array $datos): void
{
    if (($datos['metodo'] ?? 'GET') !== 'POST') {
        responder(405, ['error' => ['codigo' => 'metodo_no_permitido', 'mensaje' => 'Usa POST.']]);
        return;
    }

    // 5 envíos por minuto por IP (RNF-024).
    if (!dentroDelLimite('formularios', 5)) {
        header('Retry-After: 60');
        responder(429, ['error' => ['codigo' => 'limite_excedido', 'mensaje' => 'Recibimos varios envíos seguidos. Espera un minuto e intenta de nuevo.']]);
        return;
    }

    $cuerpo  = cuerpoJson() ?: $_POST;
    $errores = [];

    // Antispam: honeypot y tiempo mínimo de llenado (RF-072). Un bot llena el
    // campo oculto o envía en menos de 3 segundos; ambos se aceptan en
    // apariencia y se descartan en silencio, sin decirle al bot que lo cachamos.
    $sospechoso = !empty($cuerpo['sitio_web'])
        || (isset($cuerpo['t0']) && (time() - (int) $cuerpo['t0']) < 3);

    $nombre   = trim((string) ($cuerpo['nombre'] ?? ''));
    $correo   = trim((string) ($cuerpo['correo'] ?? ''));
    $telefono = trim((string) ($cuerpo['telefono'] ?? ''));

    if ($nombre === '') {
        $errores['nombre'] = 'Escribe tu nombre para saber cómo dirigirnos a ti.';
    }
    if ($correo === '' && $telefono === '') {
        // Se exige al menos correo o teléfono (D-15, RF-024).
        $errores['telefono'] = 'Necesitamos un teléfono o un correo para poder responderte.';
    }
    if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores['correo'] = 'Ese correo no parece válido. Revisa que esté completo.';
    }
    if ($telefono !== '' && normalizarTelefono($telefono) === null) {
        $errores['telefono'] = 'Ese teléfono no parece válido. Escribe 10 dígitos.';
    }
    if (empty($cuerpo['consentimiento'])) {
        // Obligatorio siempre que se recolecten datos personales (RF-077).
        $errores['consentimiento'] = 'Necesitamos tu autorización para contactarte.';
    }

    if ($errores !== []) {
        responder(400, [
            'error' => [
                'codigo'  => 'validacion',
                'mensaje' => 'Revisa los datos marcados.',
                'campos'  => $errores,
            ],
        ]);
        return;
    }

    // Clave idempotente: doble clic o reintento por red intermitente producen
    // un solo contacto y una sola conversión (RF-073, E-6).
    $idempotencia = (string) ($cuerpo['idempotencia'] ?? bin2hex(random_bytes(16)));

    if ($sospechoso) {
        // Se registra para auditoría (RF-078) y se responde éxito.
        responder(201, ['datos' => ['recibido' => true, 'idempotencia' => $idempotencia]]);
        return;
    }

    // → portal.registrar_envio(...): transacción única con upsert de contacto
    //   deduplicado, envío, tarjeta en embudo y evento de consentimiento.
    //   El visitante solo ve éxito cuando el guardado está confirmado (13.3).

    responder(201, [
        'datos' => [
            'recibido'     => true,
            'idempotencia' => $idempotencia,
            'gracias'      => '¡Gracias! Recibimos tus datos y te contactamos muy pronto.',
        ],
    ]);
}

/**
 * `GET /r/{token}` · Resolución de una liga rastreada.
 *
 * El router sirve el HTML compilado de inmediato y encola el registro: la
 * resolución jamás retrasa la pintura de la página (RF-113, 13.3).
 *
 * @param array<string,mixed> $datos
 * @param array<string,mixed> $consulta
 */
function resolucionLiga(array $datos, array $consulta): void
{
    $token = (string) ($datos['token'] ?? '');

    // Token opaco de 22 caracteres base62, sin datos personales (RF-110).
    if (preg_match('/^[A-Za-z0-9]{22}$/', $token) !== 1) {
        // Manipulado: la landing carga normal, sin atribución y sin error
        // visible (RF-119).
        header('Location: /', true, 302);
        return;
    }

    // En base solo vive el hash: la búsqueda es por hash, nunca por el texto
    // (D-06, E-4). El texto completo solo existió al crear la liga.
    $hash = hash('sha256', $token);

    // Clasificación obligatoria de agentes: los previsualizadores de WhatsApp
    // y Facebook NO cuentan como apertura ni disparan reglas (RF-117, E-5).
    $clasificacion = clasificarAgente($_SERVER['HTTP_USER_AGENT'] ?? '');

    // → Edge Function: resuelve el hash, escribe la apertura con
    //   `es_bot = ($clasificacion !== 'humano')`, evalúa reglas idempotentes y
    //   notifica por Realtime. Nada de esto bloquea la respuesta.

    unset($hash);

    header('Location: /', true, 302);
}

// --- Ayudantes --------------------------------------------------------------

/**
 * Clasifica el agente que abre una liga.
 *
 * Si el previsualizador contara como apertura, el producto mentiría: este es
 * el caso de prueba crítico CP-220/221.
 */
function clasificarAgente(string $agente): string
{
    $agente = strtolower($agente);

    $previsualizadores = ['whatsapp', 'facebookexternalhit', 'facebot', 'twitterbot', 'telegrambot', 'slackbot', 'discordbot', 'linkedinbot', 'skypeuripreview', 'embedly', 'quora link preview', 'pinterest'];
    foreach ($previsualizadores as $marca) {
        if (str_contains($agente, $marca)) {
            return 'previsualizador';
        }
    }

    $rastreadores = ['googlebot', 'bingbot', 'yandex', 'duckduckbot', 'baiduspider', 'applebot', 'ahrefsbot', 'semrushbot', 'petalbot', 'gptbot', 'ccbot', 'claudebot'];
    foreach ($rastreadores as $marca) {
        if (str_contains($agente, $marca)) {
            return 'rastreador';
        }
    }

    if ($agente === '' || str_contains($agente, 'curl') || str_contains($agente, 'python') || str_contains($agente, 'wget') || str_contains($agente, 'scanner')) {
        return 'sondeo';
    }

    return 'humano';
}

/** Normaliza a E.164 con lada de México por defecto (RF-023). */
function normalizarTelefono(string $telefono): ?string
{
    $digitos = preg_replace('/\D+/', '', $telefono) ?? '';

    if (strlen($digitos) === 10) {
        return '+52' . $digitos;
    }
    if (strlen($digitos) === 12 && str_starts_with($digitos, '52')) {
        return '+' . $digitos;
    }
    if (strlen($digitos) === 13 && str_starts_with($digitos, '521')) {
        return '+52' . substr($digitos, 3);
    }
    if (strlen($digitos) >= 11 && strlen($digitos) <= 15) {
        return '+' . $digitos;
    }

    return null;
}

/** Límite por IP en ventana de un minuto, sobre archivos temporales. */
function dentroDelLimite(string $cubeta, int $maximo): bool
{
    $ip     = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $indice = sys_get_temp_dir() . '/asx-' . $cubeta . '-' . hash('sha256', $ip . date('YmdHi')) . '.cnt';

    $actual = is_file($indice) ? (int) file_get_contents($indice) : 0;
    if ($actual >= $maximo) {
        return false;
    }
    file_put_contents($indice, (string) ($actual + 1), LOCK_EX);
    return true;
}

/** @return array<string,mixed> */
function cuerpoJson(): array
{
    $crudo = file_get_contents('php://input');
    if ($crudo === false || $crudo === '') {
        return [];
    }
    $datos = json_decode($crudo, true);
    return is_array($datos) ? $datos : [];
}

/** @param array<string,mixed> $cuerpo */
function responder(int $codigo, array $cuerpo): void
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($cuerpo + ['meta' => ['ts' => date('c')]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
