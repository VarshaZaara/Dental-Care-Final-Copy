
const CACHE_VERSION = "pdc-cache-v1";
const STATIC_CACHE = `${CACHE_VERSION}-static`;
const PAGE_CACHE = `${CACHE_VERSION}-pages`;

// Core files to pre-cache immediately upon install
const PRECACHE_ASSETS = [
  "/",
  "/index.html",
  "/about.html",
  "/treatment.html",
  "/appointment.html",
  "/contact.html",
  "/faq.html",
  "/blog.html",
  // Add your main CSS and global JS paths here, e.g.:
  "/css/style.min.css",
   "/js/script.min.js"
];

// 1. INSTALL: Pre-cache core shell
self.addEventListener("install", (event) => {
  event.waitUntil(
    caches.open(STATIC_CACHE).then((cache) => {
      return cache.addAll(PRECACHE_ASSETS).catch((err) => {
        console.warn("SW precache skipped some missing files:", err);
      });
    })
  );
  self.skipWaiting();
});

// 2. ACTIVATE: Clean up outdated caches when CACHE_VERSION changes
self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(
        keys
          .filter((key) => !key.startsWith(CACHE_VERSION))
          .map((key) => caches.delete(key))
      )
    )
  );
  self.clients.claim();
});

// 3. FETCH: Smart routing based on request type
self.addEventListener("fetch", (event) => {
  const { request } = event;
  const url = new URL(request.url);

  // Skip non-GET requests (e.g., POST to /server/save_appointment.php), external APIs, and admin pages
  if (
    request.method !== "GET" ||
    url.origin !== self.location.origin ||
    url.pathname.startsWith("/server/") ||
    url.pathname.includes("admin")
  ) {
    return;
  }

  // Strategy A: Network-First for HTML pages (fresh content, offline fallback)
  if (request.headers.get("accept")?.includes("text/html")) {
    event.respondWith(
      fetch(request)
        .then((networkRes) => {
          const copy = networkRes.clone();
          caches.open(PAGE_CACHE).then((cache) => cache.put(request, copy));
          return networkRes;
        })
        // .catch(() => caches.match(request).then((cached) => cached || caches.match("/index.html")))
        
        .catch(() => caches.match(request).then((cached) => cached || caches.match("/")))

    );
    return;
  }

  // Strategy B: Cache-First for CSS, JS, Fonts, and Images
  event.respondWith(
    caches.match(request).then((cachedRes) => {
      if (cachedRes) return cachedRes;

      return fetch(request).then((networkRes) => {
        if (networkRes && networkRes.status === 200) {
          const copy = networkRes.clone();
          caches.open(STATIC_CACHE).then((cache) => cache.put(request, copy));
        }
        return networkRes;
      });
    })
  );
});
