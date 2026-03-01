<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      class="{{ Auth::check() && Auth::user()->theme === 'dark' ? 'dark' : '' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SIM Keuangan Peternak Ayam</title>

    <!-- PWA -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1f2937">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 transition-colors duration-300">

<!-- STATUS KONEKSI -->
<div id="statusKoneksi"
     class="fixed top-4 left-1/2 -translate-x-1/2 
            px-6 py-3 rounded-xl shadow-lg 
            text-sm font-semibold
            transition-all duration-500
            opacity-0 pointer-events-none
            z-[9999]">
</div>

<div x-data="{ open: true, profileOpen: false }"
     class="h-screen flex overflow-hidden">

    <!-- SIDEBAR -->
    <aside x-show="open"
           x-transition
           class="w-64 bg-white dark:bg-gray-800 shadow-md flex-shrink-0 transition-colors duration-300">

        @include('layouts.navigation-sidebar')
    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col">

        <!-- NAVBAR -->
        <header class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100
                       shadow px-6 py-4 flex items-center justify-between
                       transition-colors duration-300">

            <div class="flex items-center gap-4">
                <button @click="open = !open"
                        class="text-gray-600 dark:text-gray-300 text-xl">
                    ☰
                </button>

                <h1 class="font-semibold">{{ $title ?? 'Dashboard' }}</h1>
            </div>

            <!-- RIGHT AREA -->
            <div class="flex items-center gap-4">

                <!-- INSTALL BUTTON -->
                <button id="installBtn"
                        class="hidden bg-gray-800/80 hover:bg-gray-700 
                               text-white text-xs px-4 py-2 rounded-lg shadow 
                               transition">
                    Install App
                </button>

                <!-- PROFILE -->
                <div class="relative">
                    <button @click="profileOpen = !profileOpen"
                            class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gray-300 rounded-full"></div>
                        <span class="text-sm">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </button>

                    <div x-show="profileOpen"
                         @click.outside="profileOpen = false"
                         x-transition.opacity.duration.200ms
                         class="absolute right-0 mt-2 w-40 rounded shadow
                                bg-white dark:bg-gray-700
                                text-gray-900 dark:text-gray-100
                                transition-colors duration-300">

                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                            Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </header>

        <!-- CONTENT -->
        <main class="flex-1 p-6 overflow-y-auto">
            {{ $slot ?? '' }}
        </main>

    </div>
</div>

<!-- SERVICE WORKER -->
<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').then(registration => {

        registration.addEventListener('updatefound', () => {
            const newWorker = registration.installing;

            newWorker.addEventListener('statechange', () => {
                if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {

                    if (confirm("Versi baru tersedia. Muat ulang sekarang?")) {
                        newWorker.postMessage('SKIP_WAITING');
                    }
                }
            });
        });

    });

    navigator.serviceWorker.addEventListener('controllerchange', () => {
        window.location.reload();
    });
}
</script>

<!-- STATUS ONLINE / OFFLINE -->
<script>
const statusBar = document.getElementById('statusKoneksi');
let wasOffline = false;

function showStatus(message, bgColor) {
    statusBar.textContent = message;

    statusBar.className =
        "fixed top-4 left-1/2 -translate-x-1/2 " +
        "px-6 py-3 rounded-xl shadow-lg backdrop-blur-md " +
        "text-sm font-semibold text-white " +
        "transition-all duration-500 z-[9999] " + bgColor;

    statusBar.classList.remove("opacity-0", "pointer-events-none");
    statusBar.classList.add("opacity-100");

    setTimeout(() => {
        statusBar.classList.add("opacity-0");
        statusBar.classList.remove("opacity-100");
    }, 3000);
}

window.addEventListener('offline', () => {
    wasOffline = true;
    showStatus("Anda sedang offline", "bg-rose-500/50");
});

window.addEventListener('online', () => {
    if (wasOffline) {
        showStatus("Koneksi kembali online", "bg-emerald-500/50");
        wasOffline = false;
    }
});
</script>

<!-- INSTALL PWA -->
<script>
let deferredPrompt;
const installBtn = document.getElementById('installBtn');

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    installBtn.classList.remove('hidden');
});

installBtn.addEventListener('click', async () => {
    installBtn.classList.add('hidden');

    if (deferredPrompt) {
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;

        if (outcome === 'accepted') {
            console.log('User accepted install');
        }

        deferredPrompt = null;
    }
});
</script>

</body>
</html>