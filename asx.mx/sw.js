const CACHE = 'asx-shell-v3';
const SHELL = ['/assets/site.css', '/assets/landing.css', '/assets/site.js', '/img/logoasx.png', '/img/circulogo.png', '/manifest.webmanifest'];
self.addEventListener('install', event => event.waitUntil(caches.open(CACHE).then(cache => cache.addAll(SHELL))));
self.addEventListener('activate', event => event.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(key => key !== CACHE).map(key => caches.delete(key))))));
self.addEventListener('fetch', event => {
  if (event.request.method !== 'GET' || event.request.mode === 'navigate') return;
  event.respondWith(caches.match(event.request).then(hit => hit || fetch(event.request)));
});
