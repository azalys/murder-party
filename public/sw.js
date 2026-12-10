// Service worker : rend le site installable et affiche une page claire hors ligne.
// Les pages (inscrits, fiches…) ne sont JAMAIS mises en cache : elles sont privées et changent souvent.
const CACHE = 'murder-party-v1';
const OFFLINE = '/hors-ligne.html';
const PRECACHE = [OFFLINE, '/assets/app.css', '/icons/icon.svg', '/icons/icon-192.png'];

self.addEventListener('install', (event) => {
  event.waitUntil(caches.open(CACHE).then((cache) => cache.addAll(PRECACHE)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys.filter((key) => key !== CACHE).map((key) => caches.delete(key))))
      .then(() => self.clients.claim()),
  );
});

self.addEventListener('fetch', (event) => {
  const request = event.request;
  if (request.method !== 'GET') return;
  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;

  // Pages : toujours le réseau ; la page hors ligne seulement si le réseau échoue.
  if (request.mode === 'navigate') {
    event.respondWith(fetch(request).catch(() => caches.match(OFFLINE)));
    return;
  }

  // Styles, scripts, icônes et avatars : le cache d'abord, mis à jour en arrière-plan.
  if (/^\/(assets|icons|avatars)\//.test(url.pathname)) {
    event.respondWith(caches.open(CACHE).then(async (cache) => {
      const cached = await cache.match(request);
      const network = fetch(request).then((response) => {
        if (response.ok) cache.put(request, response.clone());
        return response;
      }).catch(() => cached);
      return cached || network;
    }));
  }
});
