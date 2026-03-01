@php
    $theme = Auth::check() ? Auth::user()->theme : 'system';
@endphp

<nav class="flex flex-col h-full w-64
    {{ $theme == 'light' ? 'bg-white text-gray-900 border-gray-200' : 'bg-gray-800 text-gray-100 border-gray-700' }}
    border-r p-4 transition-colors duration-300">

    <!-- Logo (besar & di tengah) -->
    <div class="flex justify-center items-center mb-8">
        <a href="{{ route('dashboard') }}">
            <img src="{{ asset('images/logo.png') }}" 
                 alt="Logo Sistem" 
                 class="h-20 w-auto">
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex flex-col space-y-2 flex-grow">

        @php
            function menuClass($active, $theme) {
                $base = "flex items-center gap-3 w-full px-4 py-3 rounded-lg text-base font-medium transition-all duration-200";

                if($active) {
                    return $theme == 'light'
                        ? $base . " bg-blue-500 text-white"
                        : $base . " bg-blue-600 text-white";
                }

                return $theme == 'light'
                    ? $base . " hover:bg-gray-100 text-gray-900"
                    : $base . " hover:bg-gray-700 text-gray-100";
            }
        @endphp

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="{{ menuClass(request()->routeIs('dashboard'), $theme) }}">
            <img src="{{ asset('images/dashboard.png') }}" alt="Dashboard" class="h-5 w-5 object-contain">
            <span>Dashboard</span>
        </a>

        <!-- Transaksi -->
        <a href="{{ route('transaksi.index') }}" class="{{ menuClass(request()->routeIs('transaksi.*'), $theme) }}">
            <img src="{{ asset('images/transaksi.png') }}" alt="Transaksi" class="h-5 w-5 object-contain">
            <span>Transaksi</span>
        </a>

        <!-- Populasi Ayam -->
        <a href="{{ route('populasi.index') }}" class="{{ menuClass(request()->routeIs('populasi.*'), $theme) }}">
            <img src="{{ asset('images/populasi.png') }}" alt="Populasi Ayam" class="h-5 w-5 object-contain">
            <span>Populasi Ayam</span>
        </a>

        <!-- Laporan -->
        <a href="{{ route('laporan') }}" class="{{ menuClass(request()->routeIs('laporan'), $theme) }}">
            <img src="{{ asset('images/laporan.png') }}" alt="Laporan" class="h-5 w-5 object-contain">
            <span>Laporan</span>
        </a>

        <!-- Pengaturan -->
        <a href="{{ route('pengaturan') }}" class="{{ menuClass(request()->routeIs('pengaturan'), $theme) }}">
            <img src="{{ asset('images/pengaturan.png') }}" alt="Pengaturan" class="h-5 w-5 object-contain">
            <span>Pengaturan</span>
        </a>

    </div>

</nav>