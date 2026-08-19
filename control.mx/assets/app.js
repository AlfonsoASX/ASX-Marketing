const $ = (selector, scope = document) => scope.querySelector(selector);
const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];

class AsxToast extends HTMLElement {
  show(message, tone = 'success') {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `<span>${tone === 'success' ? '✓' : '!'}</span><span>${message}</span><button class="icon-button" aria-label="Cerrar">×</button>`;
    $('button', toast).addEventListener('click', () => toast.remove());
    this.append(toast);
    setTimeout(() => toast.remove(), 3800);
  }
}

class AsxModal extends HTMLElement {
  open({ title = 'Confirmar acción', body = '', confirm = 'Confirmar', danger = false, onConfirm = null } = {}) {
    this.hidden = false;
    this.innerHTML = `<section class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modal-title"><header class="modal-head"><h2 id="modal-title">${title}</h2><button class="icon-button" data-close aria-label="Cerrar">×</button></header><div class="modal-body">${body}</div><footer class="modal-foot"><button class="button button--secondary" data-close>Cancelar</button><button class="button ${danger ? 'button--danger' : ''}" data-confirm>${confirm}</button></footer></section>`;
    $$('[data-close]', this).forEach(button => button.addEventListener('click', () => this.close()));
    $('[data-confirm]', this)?.addEventListener('click', () => { onConfirm?.(); this.close(); });
    this.addEventListener('click', event => { if (event.target === this) this.close(); }, { once: true });
    requestAnimationFrame(() => $('[data-confirm]', this)?.focus());
  }
  close() { this.hidden = true; this.innerHTML = ''; }
}

class AsxCommand extends HTMLElement {
  connectedCallback() { this.render(); }
  render() {
    const links = [
      ['/contactos/nuevo','Crear contacto','Personas'],['/paginas/nueva','Crear página','Contenido'],['/ligas/nueva','Generar liga rastreada','Ventas'],
      ['/contactos','Buscar contacto','Personas'],['/embudo','Abrir embudo','Ventas'],['/estadisticas','Ver estadísticas','Resultados'],['/ayuda','Buscar ayuda','Soporte'],
    ];
    this.innerHTML = `<section class="command-card" role="dialog" aria-modal="true" aria-label="Buscador rápido"><div class="command-input">⌕<input data-command-input placeholder="Busca una pantalla o acción…" autocomplete="off"><kbd>Esc</kbd></div><div class="command-results">${links.map(([url,label,group]) => `<a href="${url}" data-command-item><span class="metric-icon">→</span><span><strong>${label}</strong><small style="display:block">${group}</small></span></a>`).join('')}</div></section>`;
    $('[data-command-input]', this)?.addEventListener('input', event => {
      const term = event.target.value.toLocaleLowerCase('es-MX');
      $$('[data-command-item]', this).forEach(item => item.hidden = !item.textContent.toLocaleLowerCase('es-MX').includes(term));
    });
    this.addEventListener('click', event => { if (event.target === this) this.close(); });
  }
  open() { this.hidden = false; requestAnimationFrame(() => $('[data-command-input]', this)?.focus()); }
  close() { this.hidden = true; }
}

customElements.define('asx-toast', AsxToast);
customElements.define('asx-modal', AsxModal);
customElements.define('asx-command', AsxCommand);

const toast = $('asx-toast');
const modal = $('asx-modal');
const command = $('asx-command');
const notify = (message, tone) => toast?.show(message, tone);

const sidebar = $('[data-sidebar]');
const scrim = $('[data-scrim]');
const closeSidebar = () => { sidebar?.removeAttribute('data-open'); scrim?.removeAttribute('data-open'); };
$('[data-sidebar-open]')?.addEventListener('click', () => { sidebar?.setAttribute('data-open', ''); scrim?.setAttribute('data-open', ''); });
$('[data-sidebar-close]')?.addEventListener('click', closeSidebar);
scrim?.addEventListener('click', closeSidebar);

$$('[data-command-open]').forEach(button => button.addEventListener('click', () => command?.open()));
document.addEventListener('keydown', event => {
  if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') { event.preventDefault(); command?.open(); }
  if (event.key === 'Escape') { command?.close(); modal?.close(); closeSidebar(); }
});

const savedTheme = localStorage.getItem('control-theme');
if (savedTheme === 'dark') document.documentElement.dataset.themeMode = 'dark';
$('[data-theme]')?.addEventListener('click', () => {
  const dark = document.documentElement.dataset.themeMode === 'dark';
  document.documentElement.toggleAttribute('data-theme-mode', !dark);
  if (!dark) document.documentElement.dataset.themeMode = 'dark'; else delete document.documentElement.dataset.themeMode;
  localStorage.setItem('control-theme', dark ? 'light' : 'dark');
});

const pageActions = $('[data-page-actions]');
const path = document.body.dataset.page || location.pathname;
const actions = {
  '/inicio': [['Ver tutorial','secondary','/ayuda'],['Crear página','','/paginas/nueva']],
  '/contactos': [['Importar','secondary','/contactos/importar'],['Nuevo contacto','','/contactos/nuevo']],
  '/empresa': [['Vista previa','secondary','#preview'],['Guardar cambios','','#save']],
  '/paginas': [['Ver plantillas','secondary','/paginas/plantillas'],['Crear página','','/paginas/nueva']],
  '/paginas/plantillas': [['Mis plantillas','secondary','#mine'],['Crear con IA','','/paginas/nueva']],
  '/formularios': [['Ver envíos','secondary','/formularios/contacto/envios'],['Nuevo formulario','','/formularios/nuevo']],
  '/embudo': [['Resumen','secondary','#summary'],['Nueva oportunidad','','#new-card']],
  '/ligas': [['Exportar','secondary','#export'],['Nueva liga','','/ligas/nueva']],
  '/estadisticas': [['Exportar reporte','secondary','/estadisticas/reportes'],['Comparar periodos','','#compare']],
  '/automatizaciones': [['Ver registro','secondary','#log'],['Nueva automatización','','#new-automation']],
  '/admin/moderacion': [['Criterios','secondary','#criteria']],
};
if (pageActions) {
  const chosen = Object.entries(actions).find(([key]) => path === key)?.[1] || (path.includes('/editor') ? [['Vista previa','secondary','#preview'],['Publicar','','#publish']] : []);
  pageActions.innerHTML = chosen.map(([label,tone,url]) => `<a class="button ${tone === 'secondary' ? 'button--secondary' : ''}" href="${url}">${label}</a>`).join('');
}

document.addEventListener('click', event => {
  const link = event.target.closest('a[href^="#"]');
  if (link) {
    event.preventDefault();
    const action = link.getAttribute('href').slice(1);
    if (['publish','save','new-card','new-automation','compare','export'].includes(action)) {
      const labels = { publish:['Publicar esta página','La versión actual quedará visible en ASX.mx. La demostración no enviará datos.','Publicar'], save:['Guardar cambios','Los cambios quedarán guardados localmente en esta demostración.','Guardar'], 'new-card':['Nueva oportunidad','<label>Nombre de la oportunidad<input placeholder="Ej. Rediseño de consultorio"></label><label class="mt">Contacto<input placeholder="Buscar contacto"></label>','Crear'], 'new-automation':['Nueva automatización','<p>Primero elige el evento que inicia el flujo. Podrás añadir una condición y una acción.</p>','Continuar'], compare:['Comparar periodos','<label>Periodo base<select><option>30 días anteriores</option><option>Mismo periodo del año anterior</option></select></label>','Aplicar'], export:['Preparar exportación','<p>Se generará un archivo de demostración con la vista filtrada.</p>','Generar'] };
      const [title,body,confirm] = labels[action];
      modal?.open({ title, body, confirm, onConfirm: () => notify(action === 'publish' ? 'Página enviada a publicación' : 'Acción completada en la demostración') });
    } else if (action === 'preview') notify('Vista previa abierta en modo demostración');
    else notify('Esta acción está lista para conectarse al servicio correspondiente');
  }
  const demoButton = event.target.closest('[data-demo-action]');
  if (demoButton) notify(demoButton.dataset.message || 'Cambio aplicado en esta demostración');
});

$$('form[data-demo-form]').forEach(form => form.addEventListener('submit', event => {
  event.preventDefault();
  const button = $('button[type="submit"]', form);
  if (button) { button.disabled = true; const original = button.textContent; button.textContent = 'Guardando…'; setTimeout(() => { button.disabled = false; button.textContent = original; notify(form.dataset.success || 'Cambios guardados localmente'); }, 500); }
}));

$$('[data-tab]').forEach(tab => tab.addEventListener('click', event => {
  event.preventDefault();
  const group = tab.closest('[role="tablist"]');
  $$('[data-tab]', group).forEach(item => item.setAttribute('aria-selected','false'));
  tab.setAttribute('aria-selected','true');
  const target = tab.dataset.tab;
  $$('[data-tab-panel]').forEach(panel => panel.hidden = panel.dataset.tabPanel !== target);
}));

const liveSearch = $('[data-table-search]');
liveSearch?.addEventListener('input', () => {
  const term = liveSearch.value.toLocaleLowerCase('es-MX').trim();
  $$('[data-filter-row]').forEach(row => row.hidden = term && !row.textContent.toLocaleLowerCase('es-MX').includes(term));
});

$$('[data-option]').forEach(option => option.addEventListener('click', () => {
  const group = option.closest('[data-option-group]');
  $$('[data-option]', group).forEach(item => item.setAttribute('aria-pressed','false'));
  option.setAttribute('aria-pressed','true');
}));

const dropzone = $('[data-dropzone]');
if (dropzone) {
  ['dragenter','dragover'].forEach(type => dropzone.addEventListener(type, event => { event.preventDefault(); dropzone.classList.add('dragging'); }));
  ['dragleave','drop'].forEach(type => dropzone.addEventListener(type, event => { event.preventDefault(); dropzone.classList.remove('dragging'); if (type === 'drop') notify('Archivo listo para revisar'); }));
  $('input[type="file"]', dropzone)?.addEventListener('change', () => notify('Archivo listo para revisar'));
}

$$('.kanban-card[draggable="true"]').forEach(card => {
  card.addEventListener('dragstart', () => card.classList.add('dragging'));
  card.addEventListener('dragend', () => { card.classList.remove('dragging'); $$('.kanban-column').forEach(col => col.classList.remove('drop-target')); notify('Oportunidad movida; el cambio quedó en la línea de tiempo'); });
});
$$('.kanban-column').forEach(column => {
  column.addEventListener('dragover', event => { event.preventDefault(); column.classList.add('drop-target'); });
  column.addEventListener('dragleave', () => column.classList.remove('drop-target'));
  column.addEventListener('drop', event => { event.preventDefault(); const card = $('.kanban-card.dragging'); if (card) column.insertBefore(card, $('.kanban-add', column)); column.classList.remove('drop-target'); });
});

$$('[data-add-block]').forEach(block => block.addEventListener('click', () => {
  const canvas = $('.canvas-section');
  if (!canvas) return;
  const article = document.createElement('article'); article.className = 'canvas-selected'; article.innerHTML = `<h3>${block.dataset.addBlock}</h3><p>Contenido de ejemplo listo para editar.</p>`; canvas.append(article); notify(`Bloque “${block.dataset.addBlock}” agregado`);
}));

$$('[data-add-field]').forEach(field => field.addEventListener('click', () => {
  const preview = $('.form-preview-card');
  if (!preview) return;
  const label = document.createElement('label'); label.className = 'preview-field'; label.innerHTML = `${field.dataset.addField}<input placeholder="Escribe aquí">`; const submit = $('button[type="submit"]', preview); preview.insertBefore(label, submit); notify(`Campo “${field.dataset.addField}” agregado`);
}));

if ('serviceWorker' in navigator && location.protocol === 'https:') navigator.serviceWorker.register('/sw.js').catch(() => {});

