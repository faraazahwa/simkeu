<x-app-layout>

    <x-slot name="header">
       Preferensi Tampilan
     </x-slot>

<div class="p-6 max-w-3xl mx-auto">

<div id="notif" class="hidden mb-4 p-3 rounded text-center"></div>

<h2 class="text-xl font-bold mb-4">Preferensi Tampilan</h2>

<form id="formPref" action="{{ route('pengaturan.preferensi.update') }}" method="POST">
@csrf

<select name="theme" class="w-full p-2 border rounded mb-3">
    <option value="light">Terang</option>
    <option value="dark">Gelap</option>
</select>

<button class="bg-blue-600 text-white px-4 py-2 rounded">
    Simpan
</button>

</form>

</div>

<script>

function isOffline() {
    return window.SyncState?.forceOffline === true;
}

function notif(msg) {

    if (typeof tampilkanNotif === "function") {
        tampilkanNotif(msg, "success");
        return;
    }

    console.log(msg);
}


// ================= SYNC =================
document.getElementById("formPref")?.addEventListener("submit", async function(e){
    e.preventDefault();

    const data = {
        theme: this.theme.value
    };

    if (isOffline()) {

        addToQueue({
            type: "theme",
            url: "{{ route('pengaturan.preferensi.update') }}",
            method: "POST",
            data: data
        });

        notif("📌 Disimpan offline");
        return;
    }

    try {
        await fetch(this.action, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify(data)
        });

        notif("✅ Preferensi tersimpan");

    } catch {
        notif("❌ Gagal");
    }
});
</script>

</x-app-layout>