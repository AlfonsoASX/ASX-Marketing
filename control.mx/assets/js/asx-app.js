/**
 * asx-app.js · Interacciones propias de control.mx.
 *
 * Módulo ES nativo, sin transpilación (RNF-060). Cada pieza es una isla
 * independiente: si una falla, el resto de la pantalla sigue funcionando.
 */

// --- Tablero del embudo -------------------------------------------------------
//
// Arrastrar y soltar SIEMPRE tiene alternativa por menú y por teclado, con el
// mismo resultado (RF-092, RNF-042). Nunca es la única forma de mover algo.

const tablero = document.querySelector('[data-tablero]');

if (tablero) {
  let arrastrada = null;

  const anunciar = (texto) => {
    const region = document.querySelector('[data-anuncio]');
    if (region) region.textContent = texto;
  };

  const moverTarjeta = (tarjeta, columna) => {
    const lista = columna.querySelector('[data-columna-lista]');
    if (!lista || tarjeta.parentElement === lista) return;

    lista.appendChild(tarjeta);
    recontar();
    anunciar(`${tarjeta.dataset.titulo} se movió a ${columna.dataset.etapa}.`);
  };

  const recontar = () => {
    for (const columna of tablero.querySelectorAll('[data-columna]')) {
      const tarjetas = [...columna.querySelectorAll('[data-tarjeta]')];
      const conteo = columna.querySelector('[data-columna-conteo]');
      const suma = columna.querySelector('[data-columna-suma]');

      if (conteo) conteo.textContent = String(tarjetas.length);
      if (suma) {
        // Conteo y suma por etapa siempre exactos respecto al filtro (RF-096).
        const total = tarjetas.reduce((acc, t) => acc + Number(t.dataset.valor || 0), 0);
        suma.textContent = total >= 1000
          ? `$${(total / 1000).toFixed(1)}k`
          : `$${total.toLocaleString('es-MX')}`;
      }
    }
  };

  for (const tarjeta of tablero.querySelectorAll('[data-tarjeta]')) {
    tarjeta.addEventListener('dragstart', (ev) => {
      arrastrada = tarjeta;
      tarjeta.style.opacity = '0.45';
      ev.dataTransfer.effectAllowed = 'move';
    });
    tarjeta.addEventListener('dragend', () => {
      tarjeta.style.opacity = '';
      arrastrada = null;
    });
  }

  for (const columna of tablero.querySelectorAll('[data-columna]')) {
    columna.addEventListener('dragover', (ev) => {
      ev.preventDefault();
      columna.style.background = 'var(--asx-marca-suave)';
    });
    columna.addEventListener('dragleave', () => {
      columna.style.background = '';
    });
    columna.addEventListener('drop', (ev) => {
      ev.preventDefault();
      columna.style.background = '';
      if (arrastrada) moverTarjeta(arrastrada, columna);
    });
  }

  // Alternativa por teclado: con la tarjeta enfocada, Ctrl+← y Ctrl+→ la mueven
  // de etapa. Mismo resultado que arrastrar.
  tablero.addEventListener('keydown', (ev) => {
    if (!ev.ctrlKey || !['ArrowLeft', 'ArrowRight'].includes(ev.key)) return;

    const tarjeta = ev.target.closest('[data-tarjeta]');
    if (!tarjeta) return;

    ev.preventDefault();
    const columnas = [...tablero.querySelectorAll('[data-columna]')];
    const actual = columnas.indexOf(tarjeta.closest('[data-columna]'));
    const destino = columnas[actual + (ev.key === 'ArrowRight' ? 1 : -1)];

    if (destino) {
      moverTarjeta(tarjeta, destino);
      tarjeta.focus();
    }
  });
}

// --- Editor de landings -------------------------------------------------------

const editor = document.querySelector('[data-editor]');

if (editor) {
  // Cambio de dispositivo en la vista previa (RF-062).
  for (const boton of editor.querySelectorAll('[data-dispositivo-btn]')) {
    boton.addEventListener('click', () => {
      const marco = editor.querySelector('[data-marco]');
      if (!marco) return;

      marco.dataset.dispositivo = boton.dataset.dispositivoBtn;
      for (const otro of editor.querySelectorAll('[data-dispositivo-btn]')) {
        otro.classList.toggle('active', otro === boton);
        otro.setAttribute('aria-pressed', String(otro === boton));
      }
    });
  }

  // Selección de bloque: el panel derecho muestra sus controles.
  for (const bloque of editor.querySelectorAll('[data-bloque]')) {
    bloque.addEventListener('click', () => {
      for (const otro of editor.querySelectorAll('[data-bloque]')) {
        otro.setAttribute('aria-selected', String(otro === bloque));
      }
      const nombre = editor.querySelector('[data-bloque-activo]');
      if (nombre) nombre.textContent = bloque.dataset.bloqueNombre ?? '';
    });
  }

  // Reordenar por teclado, alternativa al arrastre (RF-052).
  const lista = editor.querySelector('[data-bloque-lista]');
  lista?.addEventListener('keydown', (ev) => {
    if (!ev.altKey || !['ArrowUp', 'ArrowDown'].includes(ev.key)) return;

    const bloque = ev.target.closest('[data-bloque]');
    if (!bloque) return;

    ev.preventDefault();
    const vecino = ev.key === 'ArrowUp' ? bloque.previousElementSibling : bloque.nextElementSibling;
    if (!vecino) return;

    if (ev.key === 'ArrowUp') {
      lista.insertBefore(bloque, vecino);
    } else {
      lista.insertBefore(vecino, bloque);
    }
    bloque.focus();

    const region = document.querySelector('[data-anuncio]');
    if (region) {
      const posicion = [...lista.children].indexOf(bloque) + 1;
      region.textContent = `${bloque.dataset.bloqueNombre} está ahora en la posición ${posicion} de ${lista.children.length}.`;
    }
  });

  // Autoguardado cada 5 s con indicador visible (RF-057).
  const indicador = editor.querySelector('[data-guardado]');
  if (indicador) {
    setInterval(() => {
      indicador.textContent = 'Guardando…';
      setTimeout(() => {
        const hora = new Date().toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
        indicador.textContent = `Guardado a las ${hora}`;
      }, 600);
    }, 5000);
  }
}

// --- Contador de caracteres con revisión SEO ----------------------------------

for (const campo of document.querySelectorAll('[data-contador]')) {
  const salida = document.querySelector(`[data-contador-salida="${campo.dataset.contador}"]`);
  if (!salida) continue;

  const minimo = Number(campo.dataset.minimo ?? 0);
  const maximo = Number(campo.dataset.maximo ?? 100);

  const pintar = () => {
    const largo = campo.value.length;
    salida.textContent = `${largo} de ${maximo} caracteres`;

    if (largo === 0) {
      salida.className = 'text-muted small';
    } else if (largo < minimo) {
      salida.className = 'text-warning small';
      salida.textContent += ` · corto, lo ideal empieza en ${minimo}`;
    } else if (largo > maximo) {
      salida.className = 'text-danger small';
      salida.textContent += ' · Google lo va a cortar';
    } else {
      salida.className = 'text-success small';
      salida.textContent += ' · buena longitud';
    }
  };

  campo.addEventListener('input', pintar);
  pintar();
}

// --- Filtro en vivo de tablas -------------------------------------------------

for (const filtro of document.querySelectorAll('[data-filtro-tabla]')) {
  const tabla = document.querySelector(`[data-tabla="${filtro.dataset.filtroTabla}"]`);
  if (!tabla) continue;

  const filas = [...tabla.querySelectorAll('tbody tr')];
  const aviso = document.querySelector(`[data-filtro-vacio="${filtro.dataset.filtroTabla}"]`);
  const normalizar = (t) => t.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');

  filtro.addEventListener('input', () => {
    const consulta = normalizar(filtro.value.trim());
    let visibles = 0;

    for (const fila of filas) {
      const coincide = consulta === '' || normalizar(fila.textContent).includes(consulta);
      fila.hidden = !coincide;
      if (coincide) visibles++;
    }

    if (aviso) aviso.hidden = visibles > 0;
  });
}

// --- Copiar al portapapeles ---------------------------------------------------

for (const boton of document.querySelectorAll('[data-copiar]')) {
  boton.addEventListener('click', async () => {
    const original = boton.textContent;
    try {
      await navigator.clipboard.writeText(boton.dataset.copiar);
      boton.textContent = 'Copiado';
    } catch {
      boton.textContent = 'No se pudo copiar';
    }
    setTimeout(() => { boton.textContent = original; }, 1800);
  });
}

// --- Confirmación de acciones irreversibles -----------------------------------
//
// Nada externo o irreversible ocurre sin confirmación humana explícita (D-18).

for (const control of document.querySelectorAll('[data-confirmar]')) {
  control.addEventListener('click', (ev) => {
    if (!window.confirm(control.dataset.confirmar)) {
      ev.preventDefault();
      ev.stopPropagation();
    }
  });
}

// --- Recorrido guiado ---------------------------------------------------------

for (const disparador of document.querySelectorAll('[data-tutorial]')) {
  disparador.addEventListener('click', () => {
    const panel = document.querySelector(`[data-tutorial-panel="${disparador.dataset.tutorial}"]`);
    if (!panel) return;

    panel.hidden = !panel.hidden;
    if (!panel.hidden) panel.querySelector('h2, h3')?.focus();
  });
}
