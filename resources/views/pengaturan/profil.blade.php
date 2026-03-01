<x-app-layout>
<div class="p-6 max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Data Pribadi</h2>
    <p class="text-gray-700 dark:text-gray-300 mb-6">Halaman ini untuk mengatur data pribadi Anda.</p>

    <!-- Notifikasi sukses -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pengaturan.profil.update') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Nama -->
        <div>
            <label class="block text-gray-700 dark:text-gray-300">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                class="w-full p-2 border border-gray-300 rounded dark:bg-gray-700 dark:text-gray-100">
            @error('name')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label class="block text-gray-700 dark:text-gray-300">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                class="w-full p-2 border border-gray-300 rounded dark:bg-gray-700 dark:text-gray-100">
            @error('email')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            Simpan Perubahan
        </button>
    </form>
</div>
</x-app-layout>