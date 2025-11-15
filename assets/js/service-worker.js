const CACHE_NAME = 'kigali-wildlife-v1';
const urlsToCache = [
  '/',
  '/index.php',
  '/logger.php',
  '/login',
  '/dashboard',
  '/map.php',
  '/style.css',
  '/script.js',
  'navbar.js',
  'footer.js',
  'modal.js',
  'toast.js',
  'image-viewer.js',
  'https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => response || fetch(event.request))
  );
});