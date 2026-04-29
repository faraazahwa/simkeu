<x-app-layout>

    <!-- HEADER -->
     <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-6">

            <!-- ============================= -->
            <!-- INFORMASI PERIODE AKTIF -->
            <!-- ============================= -->
            <div class="relative bg-gradient-to-r from-green-200 to-green-400 shadow-xl rounded-xl p-6 transform transition hover:scale-105 duration-300 flex items-center justify-between">
                
                <div>
                    <h3 class="text-lg font-bold text-green-800 mb-2">
                        <i class="fas fa-calendar-alt mr-2"></i>Periode Aktif
                    </h3>

                    @if($periode)
                        @if($periode->status == 'aktif')
                            <p class="text-gray-700">
                                Mulai: <b>{{ \Carbon\Carbon::parse($periode->tanggal_mulai)->format('d M Y') }}</b> - Sekarang
                            </p>
                            <span class="inline-block mt-2 px-3 py-1 text-sm font-semibold text-white bg-green-600 rounded-full">
                                Aktif
                            </span>
                        @else
                            <p class="text-gray-700">
                                Mulai: <b>{{ \Carbon\Carbon::parse($periode->tanggal_mulai)->format('d M Y') }}</b> -
                                Selesai: <b>{{ \Carbon\Carbon::parse($periode->tanggal_selesai)->format('d M Y') }}</b>
                            </p>
                            <span class="inline-block mt-2 px-3 py-1 text-sm font-semibold text-gray-700 bg-gray-300 rounded-full">
                                Selesai
                            </span>
                        @endif
                    @else
                        <p class="text-gray-700 font-semibold">Belum ada periode</p>
                    @endif
                </div>

                <div class="text-5xl text-green-800 opacity-30">
                    <i class="fas fa-dove"></i>
                </div>
            </div>

            <!-- ============================= -->
            <!-- STATISTIK UTAMA -->
            <!-- ============================= -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- POPULASI AWAL -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 transform transition hover:scale-105 duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Populasi Awal</p>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $populasi_awal ?? 0 }}</h2>
                        </div>
                        <div class="text-blue-500 text-3xl">
                            <i class="fas fa-dove"></i>
                        </div>
                    </div>
                </div>

               <!-- AYAM MATI -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 transform transition hover:scale-105 duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Ayam Mati</p>
                            <h2 class="text-2xl font-bold text-red-500">{{ $ayam_mati ?? 0 }}</h2>
                        </div>

                        <div class="text-red-500 text-3xl">
                            <i class="fas fa-skull-crossbones"></i>
                        </div>
                    </div>

                    @php
                        $persentaseMati = ($populasi_awal ?? 0) > 0 
                            ? (($ayam_mati ?? 0) / $populasi_awal) * 100 
                            : 0;
                    @endphp

                    @if($persentaseMati > 5)
                        <span class="inline-block mt-2 px-2 py-1 text-xs font-semibold text-white bg-red-600 rounded-full">
                            ⚠ Perhatian
                        </span>
                    @endif
                </div>

                <!-- TOTAL PEMASUKAN -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 transform transition hover:scale-105 duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Pemasukan</p>
                            <h2 class="text-2xl font-bold text-green-500">Rp {{ number_format($pemasukan ?? 0, 0, ',', '.') }}</h2>
                        </div>
                        <div class="text-green-500 text-3xl">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>

                <!-- TOTAL PENGELUARAN -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 transform transition hover:scale-105 duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Pengeluaran</p>
                            <h2 class="text-2xl font-bold text-yellow-500">Rp {{ number_format($pengeluaran ?? 0, 0, ',', '.') }}</h2>
                        </div>
                        <div class="text-yellow-500 text-3xl">
                            <i class="fas fa-credit-card"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ============================= -->
            <!-- RINGKASAN KEUANGAN -->
            <!-- ============================= -->
            <div class="bg-gradient-to-r from-indigo-200 to-indigo-400 shadow-xl rounded-xl p-6 transform transition hover:scale-105 duration-300 relative">
                <h3 class="text-lg font-semibold text-indigo-800 mb-3">Ringkasan Keuangan</h3>
                <p class="text-gray-700 dark:text-gray-300">Total Keuntungan</p>
                <h2 class="text-3xl font-bold text-blue-600 mt-2">
                    Rp {{ number_format(($pemasukan ?? 0) - ($pengeluaran ?? 0), 0, ',', '.') }}
                </h2>
                @if(($pemasukan ?? 0) - ($pengeluaran ?? 0) < 0)
                    <span class="absolute top-4 right-4 px-3 py-1 text-xs font-semibold text-white bg-red-600 rounded-full">
                        ❌ Rugi!
                    </span>
                @else
                    <span class="absolute top-4 right-4 px-3 py-1 text-xs font-semibold text-white bg-green-600 rounded-full">
                        ✔ Profit
                    </span>
                @endif
            </div>

            <!-- ============================= -->
            <!-- GRAFIK KEUANGAN -->
            <!-- ============================= -->
            <div class="bg-white dark:bg-gray-800 shadow-xl rounded-xl p-6 transform transition hover:scale-105 duration-300">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                        Grafik Keuangan
                    </h3>
                        <!-- FILTER TAHUN -->
                        <form method="GET">
                            <select name="tahun" onchange="this.form.submit()"
                                class="border border-gray-300 bg-white text-gray-800 rounded-lg pl-3 pr-10 py-1 text-sm shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
                                
                                @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                                    <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor

                            </select>
                        </form>
                    </div>
                <canvas id="grafikKeuangan"></canvas>
            </div>

        </div>
    </div>

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('grafikKeuangan');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($grafikPemasukan),
                        borderWidth: 3,
                        borderColor: '#22c55e',
                        backgroundColor: 'rgba(34, 197, 94, 0.2)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($grafikPengeluaran),
                        borderWidth: 3,
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.2)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true },
                    tooltip: { mode: 'index', intersect: false }
                },
                interaction: { mode: 'nearest', axis: 'x', intersect: false },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    </script>

</x-app-layout>