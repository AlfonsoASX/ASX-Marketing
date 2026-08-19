/**
 * asx.js · Recolector propio de ASX.
 *
 * Presupuesto: < 12 KB comprimido, `defer`, cero dependencias. Si falla o lo
 * bloquean, la landing y el formulario siguen funcionando (RF-130): todo lo
 * que hace este archivo vive dentro de try/catch y nada del formulario depende
 * de él.
 *
 * Privacidad por diseño (RF-141, RNF-032): NUNCA se captura contenido de
 * campos, pulsaciones de teclado, portapapeles ni elementos marcados con
 * `data-asx-private`. No hay ruta de código que lea el valor de un input.
 */

(function () {
  'use strict';

  // --- Puertas de salida antes de hacer nada --------------------------------

  // Do Not Track: solo se cuenta agregado, sin sesión ni eventos (RF-133).
  var dnt = navigator.doNotTrack === '1' || window.doNotTrack === '1' || navigator.msDoNotTrack === '1';
  if (dnt) return;

  var raiz = document.currentScript;
  var config = {
    endpoint: (raiz && raiz.dataset.endpoint) || '/e',
    landing: (raiz && raiz.dataset.landing) || '',
    version: (raiz && raiz.dataset.version) || '1',
    // Token de liga rastreada: se manda opaco, tal cual venía en la URL.
    token: null
  };

  try {
    var params = new URLSearchParams(location.search);
    config.token = params.get('c');
  } catch (e) { /* sin URLSearchParams no hay atribución, la página sigue */ }

  // --- Sesión de primera parte, sin cookies (D-11, RF-133) -------------------

  var LLAVE = 'asx.s';
  var VENTANA = 30 * 60 * 1000; // 30 minutos
  var sesion;

  try {
    var guardado = JSON.parse(sessionStorage.getItem(LLAVE) || 'null');
    var ahora = Date.now();
    if (guardado && ahora - guardado.v < VENTANA) {
      sesion = guardado;
      sesion.v = ahora;
    } else {
      sesion = { id: id22(), i: ahora, v: ahora, n: 0 };
    }
    sessionStorage.setItem(LLAVE, JSON.stringify(sesion));
  } catch (e) {
    // Modo privado sin sessionStorage: sesión efímera en memoria.
    sesion = { id: id22(), i: Date.now(), v: Date.now(), n: 0 };
  }

  function id22() {
    var abc = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    var salida = '';
    var bytes = new Uint8Array(22);
    (window.crypto || window.msCrypto).getRandomValues(bytes);
    for (var i = 0; i < 22; i++) salida += abc[bytes[i] % 62];
    return salida;
  }

  // --- Cola y envío por lote -------------------------------------------------

  var cola = [];
  var secuencia = 0;
  var INTERVALO = 5000;
  var TOPE_COLA = 60;

  function encolar(tipo, extra) {
    try {
      var evento = {
        t: tipo,
        s: sesion.id,
        seq: ++secuencia,
        ts: Date.now(),
        l: config.landing,
        v: config.version
      };
      if (config.token) evento.c = config.token;
      if (extra) for (var k in extra) if (Object.prototype.hasOwnProperty.call(extra, k)) evento[k] = extra[k];

      cola.push(evento);
      if (cola.length >= TOPE_COLA) vaciar(false);
    } catch (e) { /* un evento perdido nunca rompe la página */ }
  }

  function vaciar(alSalir) {
    if (!cola.length) return;
    var lote = JSON.stringify({ eventos: cola.splice(0, cola.length) });

    try {
      if (alSalir && navigator.sendBeacon) {
        navigator.sendBeacon(config.endpoint, new Blob([lote], { type: 'application/json' }));
        return;
      }
      fetch(config.endpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: lote,
        keepalive: true,
        credentials: 'omit'
      })['catch'](function () { /* la ingesta es best-effort */ });
    } catch (e) { /* sin red no pasa nada: la landing ya está pintada */ }
  }

  setInterval(function () { vaciar(false); }, INTERVALO);

  // --- Selector estable ------------------------------------------------------

  /**
   * Devuelve un selector reproducible entre versiones. Se prefiere el
   * identificador de bloque que pone el compilador, porque sobrevive a
   * reordenamientos del editor.
   */
  function selector(el) {
    try {
      var bloque = el.closest('[data-asx-bloque]');
      var base = bloque ? '[data-asx-bloque="' + bloque.dataset.asxBloque + '"]' : '';
      if (el.id) return base + ' #' + el.id;

      var etiqueta = el.tagName.toLowerCase();
      var padre = el.parentElement;
      if (!padre) return base + ' ' + etiqueta;

      var hermanos = Array.prototype.filter.call(padre.children, function (h) {
        return h.tagName === el.tagName;
      });
      var indice = hermanos.indexOf(el) + 1;
      return base + ' ' + etiqueta + ':nth-of-type(' + indice + ')';
    } catch (e) {
      return 'desconocido';
    }
  }

  function esPrivado(el) {
    return !!(el && el.closest && el.closest('[data-asx-private]'));
  }

  // --- Vista de página -------------------------------------------------------

  encolar('pageview', {
    p: location.pathname,
    r: document.referrer ? new URL(document.referrer).origin : '',
    w: window.innerWidth,
    h: window.innerHeight,
    // Referencia de origen desde parámetros de campaña; nunca datos personales.
    src: obtenerParametro('utm_source') || obtenerParametro('origen') || ''
  });

  function obtenerParametro(nombre) {
    try { return new URLSearchParams(location.search).get(nombre) || ''; } catch (e) { return ''; }
  }

  // --- Scroll por umbrales ---------------------------------------------------

  var umbrales = [25, 50, 75, 90, 100];
  var alcanzados = {};
  var pendienteScroll = false;

  addEventListener('scroll', function () {
    if (pendienteScroll) return;
    pendienteScroll = true;
    requestAnimationFrame(function () {
      pendienteScroll = false;
      try {
        var alto = document.documentElement.scrollHeight - window.innerHeight;
        if (alto <= 0) return;
        var pct = Math.min(100, Math.round((window.scrollY / alto) * 100));
        for (var i = 0; i < umbrales.length; i++) {
          var u = umbrales[i];
          if (pct >= u && !alcanzados[u]) {
            alcanzados[u] = true;
            encolar('scroll', { pct: u });
          }
        }
      } catch (e) { /* ignorado */ }
    });
  }, { passive: true });

  // --- Clic y tap ------------------------------------------------------------

  addEventListener('click', function (ev) {
    try {
      var el = ev.target;
      if (!el || el.nodeType !== 1 || esPrivado(el)) return;

      var accionable = el.closest('a, button, [role="button"]') || el;
      var caja = accionable.getBoundingClientRect();

      // Coordenadas RELATIVAS al elemento: el mapa de calor no se rompe cuando
      // cambia el ancho de la ventana ni el diseño (RF-135).
      encolar('click', {
        sel: selector(accionable),
        x: caja.width ? +((ev.clientX - caja.left) / caja.width).toFixed(4) : 0,
        y: caja.height ? +((ev.clientY - caja.top) / caja.height).toFixed(4) : 0,
        w: window.innerWidth,
        // Texto del control para leer el mapa, recortado y solo de botones y
        // enlaces; jamás de un campo de captura.
        et: (accionable.tagName === 'A' || accionable.tagName === 'BUTTON')
          ? (accionable.textContent || '').trim().slice(0, 40)
          : ''
      });

      // Clic en WhatsApp: evento propio, es el que dispara puntaje de contacto.
      var enlace = el.closest('a[href^="https://wa.me"], a[href^="whatsapp:"], [data-asx-wa]');
      if (enlace) encolar('wa_click', { sel: selector(enlace) });
    } catch (e) { /* ignorado */ }
  }, { passive: true, capture: true });

  // --- Formularios: inicio y envío -------------------------------------------
  // Se mide QUE el usuario interactuó, nunca QUÉ escribió.

  var iniciados = {};

  addEventListener('focusin', function (ev) {
    try {
      var campo = ev.target;
      if (!campo || !campo.form || esPrivado(campo)) return;

      var formulario = campo.form;
      var clave = formulario.id || selector(formulario);
      if (!iniciados[clave]) {
        iniciados[clave] = true;
        encolar('form_start', { f: clave });
      }

      // Atención de formularios (F2): orden real y tiempo por campo. Solo se
      // manda el NOMBRE del campo, jamás su valor.
      encolar('field_focus', { f: clave, campo: campo.name || campo.id || 'sin-nombre' });
    } catch (e) { /* ignorado */ }
  }, { passive: true });

  addEventListener('focusout', function (ev) {
    try {
      var campo = ev.target;
      if (!campo || !campo.form || esPrivado(campo)) return;
      encolar('field_blur', {
        f: campo.form.id || selector(campo.form),
        campo: campo.name || campo.id || 'sin-nombre',
        // Solo si quedó lleno o vacío: un booleano, no el contenido.
        lleno: !!(campo.value && String(campo.value).length)
      });
    } catch (e) { /* ignorado */ }
  }, { passive: true });

  addEventListener('submit', function (ev) {
    try {
      var formulario = ev.target;
      if (!formulario || esPrivado(formulario)) return;
      encolar('form_submit', { f: formulario.id || selector(formulario) });
      vaciar(true);
    } catch (e) { /* ignorado */ }
  }, { passive: true, capture: true });

  // --- Salida ----------------------------------------------------------------

  var salidaEnviada = false;
  function alSalir() {
    if (salidaEnviada) return;
    salidaEnviada = true;
    try {
      encolar('exit', { dur: Math.round((Date.now() - sesion.i) / 1000) });
      vaciar(true);
    } catch (e) { /* ignorado */ }
  }

  addEventListener('visibilitychange', function () {
    if (document.visibilityState === 'hidden') alSalir();
  });
  addEventListener('pagehide', alSalir);

  // --- Métricas web reales (RNF-064) -----------------------------------------

  try {
    if ('PerformanceObserver' in window) {
      var lcp = 0;
      new PerformanceObserver(function (lista) {
        var entradas = lista.getEntries();
        lcp = entradas[entradas.length - 1].startTime;
      }).observe({ type: 'largest-contentful-paint', buffered: true });

      var cls = 0;
      new PerformanceObserver(function (lista) {
        lista.getEntries().forEach(function (entrada) {
          if (!entrada.hadRecentInput) cls += entrada.value;
        });
      }).observe({ type: 'layout-shift', buffered: true });

      addEventListener('pagehide', function () {
        encolar('vitals', { lcp: Math.round(lcp), cls: +cls.toFixed(3) });
      });
    }
  } catch (e) { /* las métricas son opcionales */ }
})();
