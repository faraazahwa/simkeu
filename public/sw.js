const CACHE_NAME = "sim-keuangan-v3";

self.addEventListener("install", (event) => {
    self.skipWaiting();

    event.waitUntil(
        caches.open(CACHE_NAME).then(async (cache) => {

            const urlsToCache = [
                "/",
                "/populasi",
                "/offline"
            ];

            for (const url of urlsToCache) {
                try {
                    await cache.add(url);
                } catch (e) {
                    console.warn("Gagal cache:", url);
                }
            }
        })
    );
});

// ================= ACTIVATE =================
self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.map((key) => {
                    if (key !== CACHE_NAME) {
                        return caches.delete(key);
                    }
                })
            )
        ).then(() => self.clients.claim())
    );
});

// ================= FETCH =================
self.addEventListener("fetch", (event) => {
    const request = event.request;

    // =========================
    // HANDLE POST (QUEUE)
    // =========================
    // if (request.method === "POST") {
    //     event.respondWith(
    //         fetch(request.clone())
    //             .catch(() => {
    //                 return new Response(JSON.stringify({
    //                     error: "offline"
    //                 }), {
    //                     headers: { "Content-Type": "application/json" }
    //                 });
    //             })
    //     );
    //     return;
    // }

    if (request.method === "POST") {
    return; // biarin langsung ke browser
}

    // =========================
    // HANDLE GET (CACHE DINAMIS)
    // =========================
    event.respondWith(
        fetch(request)
            .then((response) => {

                // 🔥 clone response
                const responseClone = response.clone();

                // 🔥 simpan ke cache
                caches.open(CACHE_NAME).then((cache) => {
                    cache.put(request, responseClone);
                });

                return response;
            })
            .catch(async () => {
                const cache = await caches.open(CACHE_NAME);

                // 🔥 ambil halaman yang pernah dibuka
                const cachedResponse = await cache.match(request);

                if (cachedResponse) {
                    return cachedResponse;
                }

                // 🔥 fallback kalau belum pernah buka
                return cache.match("/offline");
            })
    );
});