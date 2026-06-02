<x-app-layout>

<style>
.card-summary { background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); color: #111827; }
.bg-primary { border-left: 5px solid #3b82f6; }
.bg-success { border-left: 5px solid #22c55e; }
.bg-info { border-left: 5px solid #06b6d4; }
.bg-danger { border-left: 5px solid #ef4444; }
.clean-box { background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); color: #111827; }
</style>

    <x-slot name="header">
        Populasi Ayam
    </x-slot>

    @php
    $adaAktif = $data->where('status', 'aktif')->count() > 0;
    @endphp

<div class="p-4 md:p-6 min-h-screen">

    <!-- NOTIF -->
    <div id="globalNotification" class="hidden mb-4 p-4 rounded-lg text-center font-medium transition"></div>

    <!-- SUMMARY -->
    <div class="flex gap-4">

        <!-- TOTAL POPULASI -->
        <div class="card-summary bg-primary flex-1">
            <h4>Total Populasi (Hidup)</h4>
            <h2>
                {{ $data->sum('ayam_masuk') - $data->sum('ayam_mati') }}
            </h2>
        </div>

        <!-- AYAM MASUK -->
        <div class="card-summary bg-success flex-1">
            <h4>Total Ayam Masuk</h4>
            <h2>
                {{ $data->sum('ayam_masuk') }}
            </h2>
        </div>

        <!-- AYAM MATI -->
        <div class="card-summary bg-danger flex-1">
            <h4>Total Ayam Mati</h4>
            <h2>
                {{ $data->sum('ayam_mati') }}
            </h2>
        </div>

    </div>

    <!-- GRID BAWAH -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-4 items-start">

        <!-- KIRI -->
        <div class="lg:col-span-2 space-y-6">

        <div class="clean-box">
            <h4 class="mb-3">Statistik Populasi Ayam</h4>

            <div class="relative h-[300px]">
                <canvas id="populasiChart" style="height:260px !important; width:100% !important;"></canvas>
            </div>
        </div>

            <div class="clean-box max-h-[350px] overflow-y-auto">
                <h5 class="mb-3">Riwayat Populasi</h5>

                @php
                    $sortedData = $data->sortByDesc(function($item) {
                        return $item->status === 'aktif' ? 1 : 0;
                    })->sortByDesc('created_at');
                @endphp

                @foreach($sortedData as $item)
                    <div class="border-b py-3 flex flex-col md:flex-row md:justify-between md:items-center gap-2">
                        <div>
                            {{ optional($item->periode)->periode ?? 'Periode tidak ditemukan' }}
                            Masuk: {{ $item->ayam_masuk }} |
                            Mati: {{ $item->ayam_mati }} |
                            Sisa Populasi: {{ $item->ayam_terjual }}
                        </div>

                        <div class="flex gap-2">
                            @if($item->status == 'aktif')
                                <button onclick="openMatiModal({{ $item->id }}, {{ $item->ayam_masuk }}, {{ $item->ayam_mati }})"
                                    class="bg-red-500 text-white px-3 py-1 rounded">
                                    Update Mati
                                </button>

                                <button onclick="openModal({{ $item->id }})"
                                    class="bg-green-500 text-white px-3 py-1 rounded">
                                    Selesaikan
                                </button>
                            @else
                                <span class="text-green-600">✔ Selesai</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        <!-- KANAN -->
        <div class="w-full">
            <div class="clean-box">
                <h4 class="mb-4">Tambah Periode</h4>

                @if($adaAktif)
                    <div class="mb-3 p-3 bg-yellow-100 text-yellow-700 rounded">
                        ⚠️ Masih ada periode aktif, selesaikan dulu sebelum tambah periode baru
                    </div>
                @endif

                <form id="formPopulasi" method="POST" action="{{ route('populasi.store') }}">
                    @csrf

                    <input type="text" name="periode" placeholder="Nama Periode" required
                        class="w-full p-2 mb-3 border rounded"
                        {{ $adaAktif ? 'disabled' : '' }}>

                    <input type="date" name="tanggal_mulai" required
                        class="w-full p-2 mb-3 border rounded"
                        {{ $adaAktif ? 'disabled' : '' }}>

                    <input type="number" name="ayam_masuk" placeholder="Ayam Masuk" required
                        class="w-full p-2 mb-4 border rounded"
                        {{ $adaAktif ? 'disabled' : '' }}>

                    <button type="submit"
                        class="w-full bg-blue-500 text-white py-2 rounded
                            {{ $adaAktif ? 'opacity-50 cursor-not-allowed' : '' }}"
                        {{ $adaAktif ? 'disabled' : '' }}>
                        Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PANEN -->
<div id="modalPanen" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">
    <div class="dark-box" style="width:400px;">
        <h3>Selesaikan Periode</h3>
        <form id="formPanen" method="POST">
            @csrf
            <label>Tanggal Panen</label>
            <input type="date" name="tanggal_panen" required
                style="width:100%; margin-bottom:15px; padding:8px; background:#334155; color:white; border:1px solid #475569; border-radius:6px;">
            <label>Total Pembayaran (Rp)</label>
            <input type="number" name="total_pembayaran" required
                style="width:100%; margin-bottom:20px; padding:8px; background:#334155; color:white; border:1px solid #475569; border-radius:6px;">
            <button type="submit" style="background:#22c55e; padding:8px 12px; border:none; border-radius:6px; color:white;">Simpan</button>
            <button type="button" onclick="closeModal()"
                style="background:#ef4444; padding:8px 12px; border:none; border-radius:6px; color:white;">Batal</button>
        </form>
    </div>
</div>

<!-- MODAL UPDATE MATI -->
<div id="modalMati" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">
    <div class="dark-box" style="width:400px;">
        <h3>Jumlah Ayam Mati</h3>
        <form id="formMati" method="POST">
            @csrf
            <input type="number" name="ayam_mati" id="inputAyamMati" required
                style="width:100%; margin-bottom:20px; padding:8px; background:#334155; color:white; border:1px solid #475569; border-radius:6px;">
            <button type="submit" style="background:#ef4444; padding:8px 12px; border:none; border-radius:6px; color:white;">Simpan</button>
            <button type="button" onclick="closeMatiModal()"
                style="background:#64748b; padding:8px 12px; border:none; border-radius:6px; color:white;">Batal</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* =========================
   GLOBAL OFFLINE STATE
========================= */

function isOffline() {
    return (
        window.SyncState?.forceOffline === true ||
        navigator.onLine === false
    );
}

/* =========================
   NOTIF (SINGLE VERSION FIXED)
========================= */
function notif(msg, type = "success") {
    const el = document.getElementById("globalNotification");
    if (!el) return;

    el.classList.remove("hidden");

    const color =
        type === "success"
            ? "bg-green-100 text-green-700"
            : type === "info"
            ? "bg-blue-100 text-blue-700"
            : "bg-red-100 text-red-700";

    el.className = `mb-4 p-4 rounded-lg text-center font-medium ${color}`;
    el.innerText = msg;

    setTimeout(() => el.classList.add("hidden"), 2500);
}

/* =========================
   CHART (SAFE INIT)
========================= */
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('populasiChart');
    if (!ctx) return;

    const labels = @json($labels ?? []);
    const masuk = @json($ayamMasuk ?? []);
    const mati = @json($ayamMati ?? []);
    const sisa = @json($ayamTerjual ?? []);

    if (!labels.length) return; // ❗ penting biar ga error

    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                { label: 'Ayam Masuk', data: masuk, borderColor: '#22c55e' },
                { label: 'Ayam Mati', data: mati, borderColor: '#ef4444' },
                { label: 'Sisa', data: sisa, borderColor: '#3b82f6' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: 0
            }
        }
    });
});

/* =========================
   MODAL
========================= */
function openModal(id) {
    document.getElementById('modalPanen').style.display = 'flex';
    document.getElementById('formPanen').action = "/populasi/" + id + "/selesaikan";
}

function closeModal() {
    document.getElementById('modalPanen').style.display = 'none';
}

function openMatiModal(id, ayamMasuk, ayamMati) {
    document.getElementById('modalMati').style.display = 'flex';
    document.getElementById('formMati').action = "/populasi/" + id + "/update-mati";
    document.getElementById('inputAyamMati').value = ayamMati;
}

function closeMatiModal() {
    document.getElementById('modalMati').style.display = 'none';
}


// =======================
// FORM POPULASI (OFFLINE READY)
// =======================
document.getElementById("formPopulasi")?.addEventListener("submit", async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    // 🔥 OFFLINE MODE
    if (isOffline()) {

        const data = Object.fromEntries(formData);

        // 🔥 JANGAN SIMPAN TOKEN KE QUEUE
        delete data._token;

        addToQueue({
            type: "populasi",
            url: this.action,
            method: "POST",
            data: data
        });

        notif("📌 Disimpan offline");
        this.reset();
        return;
    }

    // 🌐 ONLINE MODE
    try {
        const res = await fetch(this.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        if (!res.ok) throw new Error();

        notif("✅ Berhasil disimpan");
        this.reset();

    } catch {
        notif("❌ Gagal simpan");
    }
});


// =======================
// FORM MATI (OFFLINE READY)
// =======================
document.getElementById("formMati")?.addEventListener("submit", async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    if (isOffline()) {

        addToQueue({
            type: "mati",
            url: this.action,
            method: "POST",
            data: {
                ayam_mati: formData.get("ayam_mati")
            }
        });

        notif("📌 Disimpan offline");
        closeMatiModal();
        return;
    }

    try {
        const res = await fetch(this.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        const data = await res.json();

        if (!res.ok) {
            notif("❌ " + data.message, "error");
            closeMatiModal();
            return;
        }

        notif("✅ " + data.message);
        closeMatiModal();

    } catch {
        notif("❌ gagal update");
        closeMatiModal();
    }
});


// =======================
// FORM PANEN (OFFLINE READY)
// =======================
document.getElementById("formPanen")?.addEventListener("submit", async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    if (isOffline()) {

        addToQueue({
            type: "panen",
            url: this.action,
            method: "POST",
            data: {
                tanggal_panen: formData.get("tanggal_panen"),
                total_pembayaran: formData.get("total_pembayaran")
            }
        });

        notif("📌 Disimpan offline");
        closeModal();
        return;
    }

    try {
        const res = await fetch(this.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        if (!res.ok) throw new Error();

        notif("✅ Periode selesai");
        closeModal();

    } catch {
        notif("❌ gagal");
    }
});
</script>

</x-app-layout>