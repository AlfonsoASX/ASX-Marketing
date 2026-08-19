const $ = (selector, scope = document) => scope.querySelector(selector);
const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];

const menuButton = $('[data-menu-button]');
const menu = $('[data-menu]');
menuButton?.addEventListener('click', () => {
  const open = menuButton.getAttribute('aria-expanded') === 'true';
  menuButton.setAttribute('aria-expanded', String(!open));
  menu?.toggleAttribute('data-open', !open);
});

$$('[data-favorite]').forEach((button) => button.addEventListener('click', () => {
  const selected = button.getAttribute('aria-pressed') === 'true';
  button.setAttribute('aria-pressed', String(!selected));
  button.textContent = selected ? '♡' : '♥';
}));

$$('[data-demo-form]').forEach((form) => form.addEventListener('submit', (event) => {
  event.preventDefault();
  const status = $('[data-form-status]', form);
  const button = $('button[type="submit"]', form);
  button.disabled = true;
  button.textContent = 'Enviando…';
  window.setTimeout(() => {
    form.reset();
    form.dataset.sent = 'true';
    if (status) status.textContent = '¡Listo! Recibimos tus datos. El negocio se pondrá en contacto contigo.';
    button.textContent = 'Enviado';
  }, 450);
}));

const searchInput = $('[data-live-search]');
searchInput?.addEventListener('input', () => {
  const term = searchInput.value.trim().toLocaleLowerCase('es-MX');
  $$('[data-search-item]').forEach((item) => {
    item.hidden = term !== '' && !item.textContent.toLocaleLowerCase('es-MX').includes(term);
  });
});

if ('serviceWorker' in navigator && location.protocol === 'https:') {
  navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
}

