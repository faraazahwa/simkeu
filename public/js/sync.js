// =============================
// INIT STATE
// =============================
const savedOffline = localStorage.getItem("forceOffline");

window.SyncState = {
    forceOffline: savedOffline === "true",
    wasOffline: false
};

// =============================
// OFFLINE CHECK
// =============================
function isOffline() {
    return (
        window.SyncState.forceOffline === true ||
        navigator.onLine === false
    );
}

// =============================
// MANUAL CONTROL
// =============================
window.setOffline = () => {
    window.SyncState.forceOffline = true;
    localStorage.setItem("forceOffline", "true");
    console.log("🔴 FORCE OFFLINE AKTIF");
};

window.setOnline = async () => {
    window.SyncState.forceOffline = false;
    localStorage.setItem("forceOffline", "false");

    console.log("🟢 FORCE ONLINE AKTIF");

    await syncQueue();
};

// =============================
// QUEUE
// =============================
window.getQueue = function () {
    return JSON.parse(localStorage.getItem("offlineQueue")) || [];
};

window.setQueue = function (value) {
    localStorage.setItem("offlineQueue", JSON.stringify(value));
};

window.addToQueue = function (item) {
    let queue = getQueue();
    queue.push(item);
    setQueue(queue);
    console.log("🔥 QUEUE TERBARU:", queue);
};

// =============================
// SYNC ENGINE
// =============================
async function syncQueue() {

    if (isOffline()) {
        console.log("⛔ SKIP SYNC - MASIH OFFLINE");
        return;
    }

    let queue = getQueue();
    if (!queue.length) return;

    console.log("🚀 MULAI SYNC:", queue);

    let sisa = [];

    for (let item of queue) {

        try {

            let response;

            // =============================
            // FORM DATA
            // =============================
            if (["mati", "panen", "populasi"].includes(item.type)) {

                const formData = new FormData();

                for (let key in item.data) {
                    formData.append(key, item.data[key]);
                }

                response = await fetch(item.url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });
            }

            // =============================
            // JSON
            // =============================
            if (["transaksi", "profil", "theme"].includes(item.type)) {

                response = await fetch(item.url, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(item.data)
                });
            }

            if (!response || !response.ok) {
                const text = response ? await response.text() : "NO RESPONSE";
                console.error("❌ GAGAL:", item, text);
                throw new Error();
            }

            console.log("✅ SUCCESS:", item.type);

        } catch (err) {
            console.warn("❌ MASUK ULANG QUEUE:", item);
            sisa.push(item);
        }
    }

    // =============================
// UPDATE QUEUE
// =============================
if (sisa.length > 0) {
    setQueue(sisa);

    console.log("⚠️ MASIH ADA DATA BELUM SYNC");

} else {
    localStorage.removeItem("offlineQueue");

    console.log("✅ SEMUA DATA BERHASIL SYNC");

    // 🔥 TAMBAHKAN NOTIF DI SINI
    if (typeof notif === "function") {
        notif("✅ Data berhasil disinkronkan");
    } else {
        alert("Data berhasil disinkronkan");
    }
}
}

// =============================
// ONLINE EVENT (VALIDASI)
// =============================
window.addEventListener("online", async () => {

    console.log("🌐 EVENT ONLINE TERPICU");

    try {
        await fetch("/ping", { method: "GET", cache: "no-store" });

        console.log("✅ BENAR-BENAR ONLINE");

        window.SyncState.forceOffline = false;

        await syncQueue();

    } catch {
        console.log("❌ MASIH OFFLINE (PALSU)");
        window.SyncState.forceOffline = true;
    }
});

// =============================
// LOAD
// =============================
window.addEventListener("load", () => {
    console.log("🔄 LOAD → CEK QUEUE");
    syncQueue();
});

// =============================
// TAB ACTIVE
// =============================
document.addEventListener("visibilitychange", () => {
    if (document.visibilityState === "visible") {
        if (!isOffline()) {
            console.log("👀 TAB AKTIF → CEK SYNC");
            syncQueue();
        }
    }
});