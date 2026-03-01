<x-app-layout>
<div class="p-6 max-w-3xl mx-auto">

    <!-- Konten utama -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 space-y-6 transition-colors duration-300">

        <!-- AKUN -->
        <div>
            <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-3 transition-colors duration-300">Akun</h3>

            <div class="space-y-2">

                <a href="{{ route('profile.edit') }}"
                   class="flex justify-between items-center p-3 rounded-lg bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-300 text-gray-900 dark:text-gray-100">
                    <span>Data Pribadi</span>
                    <span>›</span>
                </a>

                <a href="{{ route('pengaturan.preferensi') }}"
                   class="flex justify-between items-center p-3 rounded-lg bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-300 text-gray-900 dark:text-gray-100">
                    <span>Preferensi Tampilan</span>
                    <span>›</span>
                </a>

            </div>
        </div>

        <!-- LAINNYA -->
        <div>
            <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-3 transition-colors duration-300">Lainnya</h3>

            <div class="space-y-2">

                <a href="{{ route('pengaturan.bantuan') }}"
                   class="flex justify-between items-center p-3 rounded-lg bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-300 text-gray-900 dark:text-gray-100">
                    <span>Bantuan</span>
                    <span>›</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left flex justify-between items-center p-3 rounded-lg bg-white dark:bg-gray-700 hover:bg-red-100 dark:hover:bg-red-700 transition-colors duration-300 text-red-600">
                        <span>Keluar</span>
                        <span>›</span>
                    </button>
                </form>

            </div>
        </div>

    </div>

</div>
</x-app-layout>