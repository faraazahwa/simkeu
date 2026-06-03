const CACHE_NAME = "sim-keuangan-v2";

// ================= INSTALL =================
self.addEventListener("install", (event) => {
self.skipWaiting();

event.waitUntil(
    caches.open(CACHE_NAME).then(async (cache) => {

        const urlsToCache = [
            "/",
            "/dashboard",
            "/transaksi",
            "/transaksi/create",
            "/populasi",
            "/laporan",
            "/pengaturan",
            "/profile",
            "/offline"
        ];

        await cache.addAll(urlsToCache);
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

if (request.method !== "GET") return;

const url = new URL(request.url);
const cleanUrl = url.origin + url.pathname;

event.respondWith(

    caches.match(cleanUrl).then((cachedResponse) => {

        // kalau ada cache → langsung tampil
        if (cachedResponse) {
            return cachedResponse;
        }

        // kalau belum ada → ambil dari server
        return fetch(request)
            .then((response) => {

                const responseClone = response.clone();

                caches.open(CACHE_NAME).then((cache) => {
                    cache.put(cleanUrl, responseClone);
                });

                return response;
            })
            .catch(() => {

                // kalau offline dan halaman tidak ada di cache
                return caches.match("/offline");
            });
    })
);

});
