const CACHE_NAME = 'redecrista-v1';
const urlsToCache = [
  '/',
  '/login.php',
  '/estilo.css'
];

// Instala o App no celular
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        return cache.addAll(urlsToCache);
      })
  );
});

// Busca os arquivos salvos
self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        if (response) {
          return response;
        }
        return fetch(event.request);
      }
    )
  );
});