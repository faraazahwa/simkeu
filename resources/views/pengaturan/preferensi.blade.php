<x-app-layout>
<div class="p-6 max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Preferensi Tampilan</h2>
    <p class="text-gray-700 dark:text-gray-300 mb-6">Pilih mode tampilan aplikasi sesuai preferensi Anda.</p>

    <!-- Notifikasi sukses -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pengaturan.preferensi.update') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Mode Tampilan -->
        <div>
            <label class="block text-gray-700 dark:text-gray-300 mb-2">Mode Tampilan</label>
            <select name="theme" class="w-full p-2 border border-gray-300 rounded dark:bg-gray-700 dark:text-gray-100">
                <option value="light" {{ old('theme', $user->theme) == 'light' ? 'selected' : '' }}>Terang</option>
                <option value="dark" {{ old('theme', $user->theme) == 'dark' ? 'selected' : '' }}>Gelap</option>
                <option value="system" {{ old('theme', $user->theme) == 'system' ? 'selected' : '' }}>Sistem</option>
            </select>
            @error('theme')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            Simpan Preferensi
        </button>
    </form>
</div>
</x-app-layout>