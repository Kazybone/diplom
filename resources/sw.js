const CACHE_NAME = "educore-v1";

const urlsToCache = [
  "/",
  "/login.html",
  "/dashboard.html",
  "/employees.html",
  "/workload.html",
  "/leave.html",
  "/library.html",
  "/reports.html",
  "/css/style.css",
  "/js/app.js"
];

// Установка
self.addEventListener("install", event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

// Работа offline
self.addEventListener("fetch", event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        return response || fetch(event.request);
      })
  );
});