const CACHE_NAME = "sim-keuangan-v2";

// ================= INSTALL =================
self.addEventListener("install", (event) => {
  console.log("SW Installing...");
  self.skipWaiting();
});

// ================= ACTIVATE =================
self.addEventListener("activate", (event) => {
  console.log("SW Activating...");

  event.waitUntil(
    caches.keys().then((keys) => {
      return Promise.all(
        keys.map((key) => {
          if (key !== CACHE_NAME) {
            return caches.delete(key);
          }
        })
      );
    })
  );

  return self.clients.claim();
});

// ================= FETCH =================
self.addEventListener("fetch", (event) => {

  if (event.request.method !== "GET") return;

  // Hanya tangani request dari domain sendiri
  if (!event.request.url.startsWith(self.location.origin)) return;

  event.respondWith(

    fetch(event.request)
      .then((response) => {

        // Jangan cache response error / redirect
        if (!response || response.status !== 200 || response.type !== "basic") {
          return response;
        }

        const responseClone = response.clone();

        caches.open(CACHE_NAME).then((cache) => {
          cache.put(event.request, responseClone);
        });

        return response;

      })
      .catch(() => {

        return caches.match(event.request)
          .then((cachedResponse) => {

            if (cachedResponse) {
              return cachedResponse;
            }

            // fallback offline page
            return caches.match("/offline");

          });

      })
  );
});