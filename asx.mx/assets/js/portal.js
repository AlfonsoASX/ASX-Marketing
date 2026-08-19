/**
 * portal.js · Interacciones del portal público.
 *
 * Módulo ES nativo, sin transpilación ni dependencias (RNF-060). Todo lo que
 * hay aquí es mejora progresiva: el portal navega y busca sin JavaScript.
 */

// --- Menú móvil --------------------------------------------------------------

const abrir = document.querySelector('[data-menu-abrir]');
const panel = document.querySelector('[data-menu-panel]');

if (abrir && panel) {
  const cerrar = panel.querySelector('[data-menu-cerrar]');
  let ultimoFoco = null;

  const abrirMenu = () => {
    ultimoFoco = document.activeElement;
    panel.setAttribute('open', '');
    abrir.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    cerrar?.focus();
  };

  const cerrarMenu = () => {
    panel.removeAttribute('open');
    abrir.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    ultimoFoco?.focus();
  };

  abrir.addEventListener('click', abrirMenu);
  cerrar?.addEventListener('click', cerrarMenu);

  // Clic fuera de la caja cierra el panel.
  panel.addEventListener('click', (ev) => {
    if (ev.target === panel) cerrarMenu();
  });

  document.addEventListener('keydown', (ev) => {
    if (ev.key === 'Escape' && panel.hasAttribute('open')) cerrarMenu();
  });

  // El foco no debe escapar del panel mientras está abierto (RNF-042).
  panel.addEventListener('keydown', (ev) => {
    if (ev.key !== 'Tab') return;
    const focables = panel.querySelectorAll('a[href], button:not([disabled])');
    if (!focables.length) return;
    const primero = focables[0];
    const ultimo = focables[focables.length - 1];

    if (ev.shiftKey && document.activeElement === primero) {
      ev.preventDefault();
      ultimo.focus();
    } else if (!ev.shiftKey && document.activeElement === ultimo) {
      ev.preventDefault();
      primero.focus();
    }
  });
}

// --- Filtro en vivo del listado de categorías --------------------------------

const filtroCat = document.querySelector('[data-filtro-categorias]');

if (filtroCat) {
  const tarjetas = [...document.querySelectorAll('[data-categoria-nombre]')];
  const aviso = document.querySelector('[data-filtro-vacio]');

  const normalizar = (texto) =>
    texto.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');

  filtroCat.addEventListener('input', () => {
    const consulta = normalizar(filtroCat.value.trim());
    let visibles = 0;

    for (const tarjeta of tarjetas) {
      const paja = normalizar(tarjeta.dataset.categoriaNombre);
      const coincide = consulta === '' || paja.includes(consulta);
      tarjeta.hidden = !coincide;
      if (coincide) visibles++;
    }

    if (aviso) aviso.hidden = visibles > 0;
  });
}

// --- Formularios del portal ---------------------------------------------------

for (const formulario of document.querySelectorAll('[data-formulario-asx]')) {
  // Marca de tiempo de apertura: el servidor descarta envíos con menos de 3
  // segundos de llenado, que es una firma de bot (RF-072).
  const t0 = formulario.querySelector('[name="t0"]');
  if (t0) t0.value = String(Math.floor(Date.now() / 1000));

  // Clave idempotente por sesión de llenado: doble clic o reintento por red
  // intermitente producen un solo contacto (RF-073).
  const idem = formulario.querySelector('[name="idempotencia"]');
  if (idem && !idem.value) idem.value = crypto.randomUUID();

  formulario.addEventListener('submit', async (ev) => {
    ev.preventDefault();

    const boton = formulario.querySelector('[type="submit"]');
    const textoOriginal = boton?.textContent;
    const caja = formulario.closest('[data-caja-formulario]') ?? formulario;

    // Limpia errores del intento anterior sin perder lo escrito (RF-071).
    for (const error of formulario.querySelectorAll('[data-error]')) {
      error.textContent = '';
    }
    for (const campo of formulario.querySelectorAll('[aria-invalid]')) {
      campo.removeAttribute('aria-invalid');
    }

    if (boton) {
      boton.disabled = true;
      boton.textContent = 'Enviando…';
    }

    try {
      const respuesta = await fetch(formulario.action || '/f', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(Object.fromEntries(new FormData(formulario)))
      });

      const cuerpo = await respuesta.json().catch(() => ({}));

      if (respuesta.ok) {
        // La página de gracias es un estado de la misma URL, sin ruta nueva
        // ni recarga (D-10, RF-076).
        caja.dataset.estado = 'enviado';
        const mensaje = caja.querySelector('[data-gracias-texto]');
        if (mensaje && cuerpo?.datos?.gracias) mensaje.textContent = cuerpo.datos.gracias;
        caja.querySelector('[data-gracias]')?.focus();
        return;
      }

      const campos = cuerpo?.error?.campos ?? {};
      let primero = null;

      for (const [nombre, texto] of Object.entries(campos)) {
        const campo = formulario.querySelector(`[name="${CSS.escape(nombre)}"]`);
        const destino = formulario.querySelector(`[data-error="${CSS.escape(nombre)}"]`);
        if (destino) destino.textContent = texto;
        if (campo) {
          campo.setAttribute('aria-invalid', 'true');
          primero ??= campo;
        }
      }

      if (primero) {
        primero.focus();
      } else {
        const general = formulario.querySelector('[data-error="general"]');
        if (general) {
          general.textContent = cuerpo?.error?.mensaje
            ?? 'No pudimos enviar tus datos. Revisa tu conexión e inténtalo de nuevo.';
        }
      }
    } catch {
      const general = formulario.querySelector('[data-error="general"]');
      if (general) {
        general.textContent = 'Se perdió la conexión. Tus datos siguen escritos: inténtalo otra vez.';
      }
    } finally {
      if (boton) {
        boton.disabled = false;
        boton.textContent = textoOriginal ?? 'Enviar';
      }
    }
  });
}

// --- Cuenta regresiva ---------------------------------------------------------

for (const reloj of document.querySelectorAll('[data-regresiva]')) {
  const limite = new Date(reloj.dataset.regresiva).getTime();
  if (Number.isNaN(limite)) continue;

  const casillas = {
    dias: reloj.querySelector('[data-dias]'),
    horas: reloj.querySelector('[data-horas]'),
    minutos: reloj.querySelector('[data-minutos]'),
    segundos: reloj.querySelector('[data-segundos]')
  };

  const pintar = () => {
    const resto = Math.max(0, limite - Date.now());
    const segundosTotales = Math.floor(resto / 1000);
    const dos = (n) => String(n).padStart(2, '0');

    if (casillas.dias) casillas.dias.textContent = dos(Math.floor(segundosTotales / 86400));
    if (casillas.horas) casillas.horas.textContent = dos(Math.floor((segundosTotales % 86400) / 3600));
    if (casillas.minutos) casillas.minutos.textContent = dos(Math.floor((segundosTotales % 3600) / 60));
    if (casillas.segundos) casillas.segundos.textContent = dos(segundosTotales % 60);

    if (resto === 0) clearInterval(temporizador);
  };

  pintar();
  const temporizador = setInterval(pintar, 1000);
}
