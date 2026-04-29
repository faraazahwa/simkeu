<x-guest-layout>

    <div class="w-full max-w-4xl">

        <!-- Judul Sistem -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 dark:text-white tracking-wide">
                SIM Keuangan
            </h1>
            <p class="text-xl mt-2 text-gray-600 dark:text-gray-300">
                Peternak Ayam Kemitraan
            </p>
        </div>

        <!-- Card Login -->
        <div class="bg-white shadow-2xl rounded-2xl px-20 py-14">

            <h2 class="text-center text-2xl font-semibold mb-6 text-gray-700">
                LOGIN
            </h2>

            <!-- Error Message -->
           @if ($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-700 border border-red-300 text-center font-medium">
                    Email atau password yang Anda masukkan salah.
                </div>
            @endif

            @if (session('status'))
                <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-700 border border-green-300">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-8">
                    <label class="block text-lg font-medium text-gray-700">
                        Email
                    </label>
                    <input type="email" name="email" required
                        value="{{ old('email') }}"
                        class="mt-3 w-full h-14 rounded-lg border border-gray-300
                            bg-gray-50 text-gray-900 px-5 text-lg
                            focus:ring-2 focus:ring-indigo-500
                            focus:border-indigo-500">
                </div>

                <!-- Password -->
                <div class="mb-10 relative">
                    <label class="block text-lg font-medium text-gray-700">
                        Password
                    </label>

                    <input id="password" type="password" name="password" required
                        class="mt-3 w-full h-14 rounded-lg border border-gray-300
                            bg-gray-50 text-gray-900 px-5 pr-14 text-lg
                            focus:ring-2 focus:ring-indigo-500
                            focus:border-indigo-500">

                    <button type="button"
                        onclick="togglePassword()"
                        class="absolute right-4 top-[52px] text-gray-500 hover:text-gray-700">

                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5
                                c4.477 0 8.268 2.943 9.542 7
                                -1.274 4.057-5.065 7-9.542 7
                                -4.477 0-8.268-2.943-9.542-7z" />
                        </svg>

                    </button>
                </div>

                <!-- Button -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-10 py-3 rounded-lg
                            border border-indigo-600
                            text-indigo-600 font-semibold text-lg
                            hover:bg-indigo-600 hover:text-white
                            transition duration-200">
                        Login
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Toggle Password -->
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            password.type = password.type === 'password' ? 'text' : 'password';
        }
    </script>

</x-guest-layout>