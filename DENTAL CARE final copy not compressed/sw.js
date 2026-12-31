const CACHE_VERSION = "pdc-cache-v2";
const STATIC_CACHE = `${CACHE_VERSION}-static`;
const PAGE_CACHE = `${CACHE_VERSION}-pages`;

const IS_LOCALHOST =
  self.location.hostname === "localhost" ||
  self.location.hostname === "127.0.0.1";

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
  "/app.css"
];

// 1. INSTALL
self.addEventListener("install", (event) => {
  self.skipWaiting();
  if (IS_LOCALHOST) return;

  event.waitUntil(
    caches.open(STATIC_CACHE).then((cache) =>
      cache.addAll(PRECACHE_ASSETS).catch((err) => {
        console.warn("SW precache skipped some missing files:", err);
      })
    )
  );
});

// 2. ACTIVATE: Wipe all caches on localhost; clean outdated versions in production
self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(
        keys
          .filter((key) => IS_LOCALHOST || !key.startsWith(CACHE_VERSION))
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

  // Bypass service worker completely on localhost so edits appear immediately
  if (IS_LOCALHOST) return;

  // Skip non-GET requests, external APIs, server endpoints, and admin pages
  if (
    request.method !== "GET" ||
    url.origin !== self.location.origin ||
    url.pathname.startsWith("/server/") ||
    url.pathname.includes("admin")
  ) {
    return;
  }

  // Strategy A: Network-First for HTML pages
  if (request.headers.get("accept")?.includes("text/html")) {
    event.respondWith(
      fetch(request)
        .then((networkRes) => {
          if (networkRes && networkRes.status === 200) {
            const copy = networkRes.clone();
            caches.open(PAGE_CACHE).then((cache) => cache.put(request, copy));
          }
          return networkRes;
        })
        .catch(() =>
          caches.match(request).then((cached) => cached || caches.match("/"))
        )
    );
    return;
  }

  // Strategy B: Stale-While-Revalidate for CSS, JS, Fonts, and Images
  // Serves fast from cache while fetching the updated file in the background
  event.respondWith(
    caches.open(STATIC_CACHE).then((cache) =>
      cache.match(request).then((cachedRes) => {
        const networkFetch = fetch(request)
          .then((networkRes) => {
            if (networkRes && networkRes.status === 200) {
              cache.put(request, networkRes.clone());
            }
            return networkRes;
          })
          .catch(() => cachedRes);

        return cachedRes || networkFetch;
      })
    )
  );
});

