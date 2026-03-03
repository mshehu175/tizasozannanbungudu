const CACHE_NAME = "tizaso-v1";
const urlsToCache = [
  "index.php",
  "TIZASO.png",
  "tinibu.jpg",
  "zanna.jpg",
  "shehi.jpg",
  "belmat.jpeg",
  "icon-192.png",
  "icon-512.png"
];

self.addEventListener("install", event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

self.addEventListener("fetch", event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        return response || fetch(event.request);
      })
  );
});