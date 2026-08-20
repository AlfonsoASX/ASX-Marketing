const $ = (selector, scope = document) => scope.querySelector(selector);
const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];

const SESSION_KEY = 'asx_session';
const FAVORITES_KEY = 'asx_favorites';
const HISTORY_KEY = 'asx_search_history';
const readJson = (key, fallback = null) => {
  try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch { return fallback; }
};
const writeJson = (key, value) => localStorage.setItem(key, JSON.stringify(value));
const session = () => readJson(SESSION_KEY);
const scopedKey = (base) => session()?.email ? `${base}:${session().email.toLocaleLowerCase('es-MX')}` : base;

const menuButton = $('[data-menu-button]');
const menu = $('[data-menu]');
menuButton?.addEventListener('click', () => {
  const open = menuButton.getAttribute('aria-expanded') === 'true';
  menuButton.setAttribute('aria-expanded', String(!open));
  menu?.toggleAttribute('data-open', !open);
});

const accountLink = $('[data-account-link]');
if (accountLink && session()) {
  accountLink.href = '/cuenta';
  accountLink.textContent = 'Mi cuenta';
}

$$('[data-search-form], form[action="/buscar"]').forEach((form) => form.addEventListener('submit', () => {
  if (!session()) return;
  const term = new FormData(form).get('q')?.toString().trim();
  if (!term) return;
  const history = readJson(scopedKey(HISTORY_KEY), []).filter((item) => item.term.toLocaleLowerCase('es-MX') !== term.toLocaleLowerCase('es-MX'));
  history.unshift({ term, searchedAt: new Date().toISOString() });
  writeJson(scopedKey(HISTORY_KEY), history.slice(0, 12));
}));

const favoriteDetails = (button) => {
  const source = button.closest('[data-business-slug]') || button;
  const slug = source.dataset.businessSlug;
  return slug ? {
    slug,
    name: source.dataset.businessName || 'Página guardada',
    place: source.dataset.businessPlace || 'ASX',
    url: slug.startsWith('landing-') ? `/${slug.replace(/^landing-/, '')}` : `/@${slug}`,
    savedAt: new Date().toISOString(),
  } : null;
};

const setFavoriteButton = (button, selected) => {
  button.setAttribute('aria-pressed', String(selected));
  button.textContent = button.hasAttribute('data-favorite-label') ? (selected ? '♥ Guardado' : '♡ Guardar') : (selected ? '♥' : '♡');
};

$$('[data-favorite]').forEach((button) => {
  const details = favoriteDetails(button);
  const selected = details && readJson(scopedKey(FAVORITES_KEY), []).some((item) => item.slug === details.slug);
  setFavoriteButton(button, Boolean(selected));
  button.addEventListener('click', () => {
    if (!session()) {
      location.assign('/ingresar');
      return;
    }
    const item = favoriteDetails(button);
    if (!item) return;
    const favorites = readJson(scopedKey(FAVORITES_KEY), []);
    const index = favorites.findIndex((favorite) => favorite.slug === item.slug);
    if (index >= 0) favorites.splice(index, 1);
    else favorites.unshift(item);
    writeJson(scopedKey(FAVORITES_KEY), favorites.slice(0, 50));
    setFavoriteButton(button, index < 0);
  });
});

$$('[data-demo-form]').forEach((form) => form.addEventListener('submit', (event) => {
  event.preventDefault();
  const status = $('[data-form-status]', form);
  const button = $('button[type="submit"]', form);
  button.disabled = true;
  button.textContent = 'Enviando…';
  window.setTimeout(() => {
    form.reset();
    form.dataset.sent = 'true';
    if (status) status.textContent = '¡Listo! Esta demostración confirmó el flujo sin almacenar tus datos.';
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

const signInForm = $('[data-signin-form]');
signInForm?.addEventListener('submit', (event) => {
  event.preventDefault();
  const email = new FormData(signInForm).get('email').toString().trim();
  const rawName = email.split('@')[0].replace(/[._-]+/g, ' ').trim();
  const name = rawName.replace(/(^|\s)\p{L}/gu, (letter) => letter.toLocaleUpperCase('es-MX')) || 'Usuario ASX';
  writeJson(SESSION_KEY, { email, name, signedInAt: new Date().toISOString() });
  const status = $('[data-auth-status]', signInForm);
  if (status) status.textContent = 'Sesión iniciada. Abriendo tu cuenta…';
  window.setTimeout(() => location.assign('/cuenta'), 250);
});

const renderAccount = () => {
  const content = $('[data-account-content]');
  if (!content) return;
  const user = session();
  const loggedOut = $('[data-account-logged-out]');
  if (!user) {
    loggedOut.hidden = false;
    content.hidden = true;
    return;
  }
  loggedOut.hidden = true;
  content.hidden = false;
  $('[data-account-name]').textContent = user.name;
  $('[data-account-email]').textContent = user.email;
  $('[data-account-initial]').textContent = user.name.charAt(0).toLocaleUpperCase('es-MX');

  const favorites = readJson(scopedKey(FAVORITES_KEY), []);
  const favoriteList = $('[data-favorite-list]');
  $('[data-favorite-count]').textContent = String(favorites.length);
  $('[data-favorite-empty]').hidden = favorites.length > 0;
  favorites.forEach((item) => {
    const row = document.createElement('div');
    row.className = 'saved-item';
    const copy = document.createElement('div');
    const link = document.createElement('a');
    link.href = item.url;
    link.textContent = item.name;
    const place = document.createElement('small');
    place.textContent = item.place;
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'remove-saved';
    remove.dataset.removeFavorite = item.slug;
    remove.setAttribute('aria-label', `Quitar ${item.name} de favoritos`);
    remove.textContent = 'Quitar';
    copy.append(link, place);
    row.append(copy, remove);
    favoriteList.append(row);
  });

  const history = readJson(scopedKey(HISTORY_KEY), []);
  const historyList = $('[data-history-list]');
  $('[data-history-empty]').hidden = history.length > 0;
  history.forEach((item) => {
    const row = document.createElement('div');
    row.className = 'history-item';
    const link = document.createElement('a');
    link.href = `/buscar?q=${encodeURIComponent(item.term)}`;
    link.textContent = item.term;
    const time = document.createElement('time');
    time.dateTime = item.searchedAt;
    time.textContent = new Intl.DateTimeFormat('es-MX', { dateStyle: 'medium' }).format(new Date(item.searchedAt));
    row.append(link, time);
    historyList.append(row);
  });
};

document.addEventListener('click', (event) => {
  const remove = event.target.closest('[data-remove-favorite]');
  if (remove) {
    writeJson(scopedKey(FAVORITES_KEY), readJson(scopedKey(FAVORITES_KEY), []).filter((item) => item.slug !== remove.dataset.removeFavorite));
    location.reload();
  }
});

$('[data-clear-history]')?.addEventListener('click', () => {
  localStorage.removeItem(scopedKey(HISTORY_KEY));
  location.reload();
});

$('[data-signout]')?.addEventListener('click', () => {
  localStorage.removeItem(SESSION_KEY);
  location.assign('/');
});

renderAccount();

if ('serviceWorker' in navigator && location.protocol === 'https:') {
  navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
}
