<x-app-layout>
<x-slot name="header">
    Bantuan
</x-slot>

<div class="px-8 py-6 w-full max-w-5xl mx-auto">

    <!-- JUDUL -->
    <h1 class="text-2xl font-semibold text-gray-900 mb-2">
        Bantuan
    </h1>

    <p class="text-gray-600 mb-6 max-w-2xl">
        Jika kamu mengalami kendala atau memiliki pertanyaan, silakan lihat panduan di bawah atau hubungi tim support.
    </p>

    <!-- CARD -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">

        <!-- 1 -->
        <div class="mb-4">
            <h3 class="font-semibold text-gray-900 mb-1">
                1. Cara Mengubah Password
            </h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Masuk ke menu <span class="font-medium">Ubah Password</span> di halaman Pengaturan.
                Masukkan password lama dan password baru, lalu klik <span class="font-medium">Simpan</span>.
            </p>
        </div>

        <!-- 2 -->
        <div class="mb-4">
            <h3 class="font-semibold text-gray-900 mb-1">
                2. Mengubah Preferensi Tema
            </h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Masuk ke menu <span class="font-medium">Preferensi Tampilan</span>.
                Pilih mode Terang, Gelap, atau Sistem, lalu klik <span class="font-medium">Simpan</span>.
            </p>
        </div>

        <!-- 3 -->
        <div>
            <h3 class="font-semibold text-gray-900 mb-1">
                3. Kontak Support
            </h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Jika ada kendala teknis, hubungi tim support melalui email
                <a href="#" class="text-blue-600 underline">support@simkeu.com</a>.
            </p>
        </div>

    </div>

    <!-- BUTTON KEMBALI -->
    <a href="/pengaturan"
    class="inline-block px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md hover:bg-gray-300 transition">
        ← Kembali ke Pengaturan
    </a>

</div>
</x-app-layout>