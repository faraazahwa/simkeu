<x-app-layout>
<div class="p-6 max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Ubah Password</h2>
    <p class="text-gray-700 dark:text-gray-300 mb-6">Halaman ini untuk mengganti password akun Anda.</p>

    <!-- Notifikasi sukses -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pengaturan.password.update') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Password Lama -->
        <div>
            <label class="block text-gray-700 dark:text-gray-300">Password Lama</label>
            <input type="password" name="current_password"
                class="w-full p-2 border border-gray-300 rounded dark:bg-gray-700 dark:text-gray-100">
            @error('current_password')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Baru -->
        <div>
            <label class="block text-gray-700 dark:text-gray-300">Password Baru</label>
            <input type="password" name="new_password"
                class="w-full p-2 border border-gray-300 rounded dark:bg-gray-700 dark:text-gray-100">
            @error('new_password')
                <p class="text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Konfirmasi Password Baru -->
        <div>
            <label class="block text-gray-700 dark:text-gray-300">Konfirmasi Password Baru</label>
            <input type="password" name="new_password_confirmation"
                class="w-full p-2 border border-gray-300 rounded dark:bg-gray-700 dark:text-gray-100">
        </div>

        <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            Simpan Password
        </button>
    </form>
</div>
</x-app-layout>