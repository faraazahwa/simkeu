<x-app-layout>

    <x-slot name="header">
       Tambah Pengeluaran
     </x-slot>

<div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">

    <!-- NOTIFIKASI -->
    <div id="globalNotification"
         class="hidden mb-4 p-4 rounded-lg text-center font-medium transition">
    </div>

    <div class="bg-white shadow-sm sm:rounded-lg p-6">

        {{-- =============================
             CEK PERIODE AKTIF
        ============================== --}}

        @if ($periode)
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                Periode Aktif : <b>{{ $periode->periode }}</b>
            </div>
        @else
            <div class="bg-yellow-100 text-yellow-700 p-3 rounded mb-4">
                ⚠️ Tidak ada periode aktif. Pengeluaran tidak dapat disimpan.
            </div>
        @endif


        {{-- =============================
             FORM PENGELUARAN
        ============================== --}}

        <form id="formTransaksi"
            action="{{ route('transaksi.store') }}"
            method="POST"
            onsubmit="return false;">

            @csrf

            <!-- TANGGAL -->
            <div class="mb-4">
                <label class="block mb-1">Tanggal</label>
                <input
                    type="date"
                    name="tanggal"
                    class="w-full border rounded p-2"
                    required>
            </div>

            <input type="hidden" name="jenis" value="pengeluaran">
            <input type="hidden" name="periode_id" value="{{ $periode->id ?? '' }}">


            <!-- JUMLAH -->
            <div class="mb-4">
                <label class="block mb-1">Jumlah</label>
                <input
                    type="number"
                    name="jumlah"
                    class="w-full border rounded p-2"
                    required>
            </div>


            <!-- KETERANGAN -->
            <div class="mb-4">
                <label class="block mb-1">Keterangan</label>

                <select
                    name="keterangan"
                    class="w-full border rounded p-2"
                    required>

                    <option value="">-- Pilih Keterangan --</option>

                    <option value="Listrik">Listrik</option>
                    <option value="Air">Air</option>
                    <option value="Sekam">Sekam</option>
                    <option value="Tenaga Kerja">Tenaga Kerja</option>
                    <option value="Pemeliharaan">Pemeliharaan</option>
                    <option value="Operasional">Operasional</option>
                    <option value="Pakan">Pakan</option>
                    <option value="Lain-lain">Lain-lain</option>

                </select>
            </div>


            <!-- BUTTON -->
            <div class="mt-4">

                @if ($periode)

                    <button
                        type="button" id="btnSimpan"
                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">

                        Simpan Pengeluaran

                    </button>

                @else

                    <button
                        type="button"
                        disabled
                        class="bg-gray-400 text-white px-4 py-2 rounded cursor-not-allowed">

                        Tidak ada periode aktif

                    </button>

                @endif

            </div>

        </form>

    </div>
</div>


{{-- =========================================
                SCRIPT
========================================= --}}

<script>

const adaPeriode = {{ $periode ? 'true' : 'false' }};
const periodeId = {{ $periode->id ?? 'null' }};

/* =========================
   STORAGE
========================= */
function getStorage(key) {
    return JSON.parse(localStorage.getItem(key)) || [];
}

function setStorage(key, data) {
    localStorage.setItem(key, JSON.stringify(data));
}

/* =========================
   NOTIF
========================= */
function tampilkanNotif(pesan, tipe = "success") {

    const notif = document.getElementById("globalNotification");

    notif.classList.remove("hidden");

    notif.className = "mb-4 p-4 rounded-lg text-center font-medium border";

    if (tipe === "success") {
        notif.classList.add("bg-green-100", "text-green-700", "border-green-300");
    } else {
        notif.classList.add("bg-blue-100", "text-blue-700", "border-blue-300");
    }

    notif.innerText = pesan;

    setTimeout(() => {
        notif.classList.add("hidden");
    }, 3000);
}

/* =========================
   MAIN LOGIC
========================= */
document.addEventListener("DOMContentLoaded", () => {

    const btn = document.getElementById("btnSimpan");
    const form = document.getElementById("formTransaksi");

    if (!btn || !form) return;

   btn.addEventListener("click", async () => {

    if (!adaPeriode) {
        tampilkanNotif("Tidak ada periode aktif", "info");
        return;
    }

    const formData = new FormData(form);

    // =========================
    // 🔥 OFFLINE MODE
    // =========================
    console.log("DEBUG OFFLINE:", {
    forceOffline: window.SyncState?.forceOffline,
    navigatorOnline: navigator.onLine,
    result: isOffline()
    });

    if (isOffline()) {

        const data = Object.fromEntries(formData);
        data._id = Date.now();

        addToQueue({
            id: Date.now(),
            type: "transaksi",
            url: "/transaksi",
            method: "POST",
            data: data
        });

        tampilkanNotif("📌 Disimpan offline (menunggu koneksi)");
        form.reset();
        return;
    }

    // =========================
    // 🌐 ONLINE MODE
    // =========================
    try {
        const res = await fetch("/transaksi", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        if (!res.ok) throw new Error();

        tampilkanNotif("✅ Berhasil disimpan");
        form.reset();

    } catch {
        tampilkanNotif("❌ Gagal simpan");
    }
});

});

</script>

</x-app-layout>
