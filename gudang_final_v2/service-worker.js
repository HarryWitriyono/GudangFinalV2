const CACHE_NAME = 'gudang-final-v2-cache-v1';
const URLS_TO_CACHE = [
  'index.php',
  'assets/css/style.css',
  'assets/js/app.js'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(URLS_TO_CACHE))
  );
});

self.addEventListener('fetch', (event) => {
  event.respondWith(
    caches.match(event.request).then((response) => {
      return response || fetch(event.request);
    })
  );
});
