// Ruang Rasa Service Worker for PWA
const CACHE_NAME = 'ruang-rasa-v3';

self.addEventListener('install', (e) => {
  self.skipWaiting();
});

self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches.keys().then((keys) => Promise.all(keys.map((k) => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (e) => {
  // Jangan cache API, file PHP, atau non-GET agar pembaruan halaman & login selalu langsung tampil
  if (e.request.method !== 'GET' || e.request.url.includes('api.php') || e.request.url.includes('.php')) {
    return;
  }
  e.respondWith(
    fetch(e.request).catch(() => caches.match(e.request))
  );
});
