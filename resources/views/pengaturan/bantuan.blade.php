<x-app-layout>
@php
    $theme = Auth::check() ? Auth::user()->theme : 'system';
@endphp

<div class="p-6 max-w-3xl mx-auto">

    <h2 class="text-2xl font-bold mb-2 {{ $theme == 'light' ? 'text-gray-900' : 'text-gray-100' }}">
        Bantuan
    </h2>
    <p class="mb-6 {{ $theme == 'light' ? 'text-gray-700' : 'text-gray-300' }}">
        Jika kamu mengalami kendala atau memiliki pertanyaan, silakan lihat panduan di bawah atau hubungi tim support.
    </p>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 space-y-4">

        <!-- FAQ / Panduan -->
        <div>
            <h3 class="font-semibold mb-2 {{ $theme == 'light' ? 'text-gray-800' : 'text-gray-200' }}">
                1. Cara Mengubah Password
            </h3>
            <p class="{{ $theme == 'light' ? 'text-gray-700' : 'text-gray-300' }}">
                Masuk ke menu <strong>Ubah Password</strong> di halaman Pengaturan. Masukkan password lama dan password baru, lalu klik <strong>Simpan</strong>.
            </p>
        </div>

        <div>
            <h3 class="font-semibold mb-2 {{ $theme == 'light' ? 'text-gray-800' : 'text-gray-200' }}">
                2. Mengubah Preferensi Tema
            </h3>
            <p class="{{ $theme == 'light' ? 'text-gray-700' : 'text-gray-300' }}">
                Masuk ke menu <strong>Preferensi Tampilan</strong>. Pilih mode Terang, Gelap, atau Sistem, lalu klik <strong>Simpan</strong>.
            </p>
        </div>

        <div>
            <h3 class="font-semibold mb-2 {{ $theme == 'light' ? 'text-gray-800' : 'text-gray-200' }}">
                3. Kontak Support
            </h3>
            <p class="{{ $theme == 'light' ? 'text-gray-700' : 'text-gray-300' }}">
                Jika ada kendala teknis, hubungi tim support melalui email 
                <a href="mailto:support@simkeu.com" class="underline">support@simkeu.com</a>.
            </p>
        </div>

    </div>

    <!-- Tombol Kembali -->
    <div class="mt-6">
        <a href="{{ route('pengaturan') }}"
            class="inline-block px-6 py-3 rounded-lg 
            {{ $theme == 'light' ? 'bg-gray-200 text-gray-900 hover:bg-gray-300' : 'bg-gray-700 text-gray-100 hover:bg-gray-600' }}
            transition">
            ← Kembali ke Pengaturan
        </a>
    </div>

</div>
</x-app-layout>