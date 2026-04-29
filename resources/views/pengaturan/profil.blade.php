<x-app-layout>
<x-slot name="header">
    Data Pribadi
</x-slot>

<div class="p-6 w-full max-w-7xl mx-auto space-y-6">

    <!-- ================== NOTIF ================== -->
    <div id="notif" class="hidden mb-4 p-3 rounded text-center font-medium"></div>

    <!-- ================== PROFIL ================== -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
        <h2 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">
            Informasi Profil
        </h2>
        <p class="text-sm text-gray-500 mb-4">
            Perbarui informasi profil dan alamat email akun Anda.
        </p>

        <form id="formProfil" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm mb-1">Nama</label>
                <input type="text" name="name"
                    value="{{ auth()->user()->name }}"
                    class="w-full max-w-xl p-2 border border-gray-300 rounded-md">
            </div>

            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email"
                    value="{{ auth()->user()->email }}"
                    class="w-full max-w-xl p-2 border border-gray-300 rounded-md">
            </div>

            <button type="submit"
                style="background-color:#000; color:#fff;"
                class="px-4 py-1.5 rounded-md">
                SIMPAN
            </button>
        </form>
    </div>

    <!-- ================== PASSWORD ================== -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
        <h2 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">
            Ubah Password
        </h2>
        <p class="text-sm text-gray-500 mb-4">
            Pastikan menggunakan password yang kuat agar akun tetap aman.
        </p>

        <form id="formPassword" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm mb-1">Password Saat Ini</label>
                <input type="password" name="current_password"
                    class="w-full max-w-xl p-2 border border-gray-300 rounded-md">
            </div>

            <div>
                <label class="block text-sm mb-1">Password Baru</label>
                <input type="password" name="new_password"
                    class="w-full max-w-xl p-2 border border-gray-300 rounded-md">
            </div>

            <div>
                <label class="block text-sm mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation"
                    class="w-full max-w-xl p-2 border border-gray-300 rounded-md">
            </div>

            <button type="submit"
                style="background-color:#000; color:#fff;"
                class="px-4 py-1.5 rounded-md">
                SIMPAN
            </button>
        </form>
    </div>

    <!-- ================== HAPUS AKUN ================== -->
    <div class="bg-white p-6 rounded-xl shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900 mb-1">
            Hapus Akun
        </h2>

        <p class="text-sm text-gray-500 leading-relaxed mb-4 max-w-xl">
            Fitur penghapusan akun dinonaktifkan untuk menjaga keamanan data pengguna.
            Silakan hubungi administrator jika membutuhkan bantuan lebih lanjut.
        </p>

        <button disabled
            class="px-4 py-2 bg-gray-300 text-gray-600 text-sm font-medium rounded-md cursor-not-allowed">
            Hapus Akun (Dinonaktifkan)
        </button>

    </div>

</div>

<!-- ================== SCRIPT ================== -->
<script>
function notif(msg, type="info"){
    const n = document.getElementById("notif");
    n.className = "p-3 rounded text-center font-medium";

    if(type==="success") n.classList.add("bg-green-100","text-green-700");
    else if(type==="error") n.classList.add("bg-red-100","text-red-700");
    else n.classList.add("bg-blue-100","text-blue-700");

    n.innerText = msg;
    n.classList.remove("hidden");

    setTimeout(()=>n.classList.add("hidden"),3000);
}

/* ================= PROFIL ================= */
document.getElementById("formProfil").addEventListener("submit", async function(e){
    e.preventDefault();

    const data = {
        name: this.name.value,
        email: this.email.value
    };

    // 🔴 OFFLINE
    if (isOffline()) {

        addToQueue({
            type: "profil",
            url: "{{ route('pengaturan.profil.update') }}",
            method: "POST",
            data: data
        });

        notif("📌 Disimpan offline");
        return;
    }

    // 🟢 ONLINE
    try {
        await fetch("{{ route('pengaturan.profil.update') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            body: JSON.stringify(data)
        });

        notif("✅ Profil berhasil disimpan","success");

    } catch {
        notif("❌ Gagal simpan","error");
    }
});

/* ================= PASSWORD ================= */
document.getElementById("formPassword").addEventListener("submit", async function(e){
    e.preventDefault();

    if (isOffline()) {
        notif("❌ Tidak bisa ubah password saat offline","error");
        return;
    }

    const formData = new FormData(this);

    try {
        await fetch("{{ route('pengaturan.password.update') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            body: formData
        });

        notif("✅ Password berhasil diubah","success");
        this.reset();
    } catch {
        notif("❌ Gagal update password","error");
    }
});
</script>

</x-app-layout>