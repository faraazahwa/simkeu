<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Sistem Manajemen Keuangan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div style="background:#22c55e;color:white;padding:20px;border-radius:12px;">
                    <h3>Pemasukan Bulan Ini</h3>
                    <h2 style="font-size:24px;">
                        Rp {{ number_format($pemasukanBulanIni ?? 0, 0, ',', '.') }}
                    </h2>
                </div>

                <div style="background:#ef4444;color:white;padding:20px;border-radius:12px;">
                    <h3>Pengeluaran Bulan Ini</h3>
                    <h2 style="font-size:24px;">
                        Rp {{ number_format($pengeluaranBulanIni ?? 0, 0, ',', '.') }}
                    </h2>
                </div>

                <div style="background:#3b82f6;color:white;padding:20px;border-radius:12px;">
                    <h3>Saldo Bulan Ini</h3>
                    <h2 style="font-size:24px;">
                        Rp {{ number_format($saldo ?? 0, 0, ',', '.') }}
                    </h2>
                </div>
            </div>

            <!-- Line Chart dengan Kotak Background -->
            <div style="margin-top:40px; grid-column: span 3;">
                <div style="background:white; padding:20px; border-radius:12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <h3 style="font-weight:bold; margin-bottom:20px;">Statistik Keuangan</h3>
                    <canvas id="keuanganChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('keuanganChart').getContext('2d');

    const labels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: [
                        {{ $pemasukanPerBulan['Jan'] ?? 0 }},
                        {{ $pemasukanPerBulan['Feb'] ?? 0 }},
                        {{ $pemasukanPerBulan['Mar'] ?? 0 }},
                        {{ $pemasukanPerBulan['Apr'] ?? 0 }},
                        {{ $pemasukanPerBulan['Mei'] ?? 0 }},
                        {{ $pemasukanPerBulan['Jun'] ?? 0 }},
                        {{ $pemasukanPerBulan['Jul'] ?? 0 }},
                        {{ $pemasukanPerBulan['Agu'] ?? 0 }},
                        {{ $pemasukanPerBulan['Sep'] ?? 0 }},
                        {{ $pemasukanPerBulan['Okt'] ?? 0 }},
                        {{ $pemasukanPerBulan['Nov'] ?? 0 }},
                        {{ $pemasukanPerBulan['Des'] ?? 0 }}
                    ],
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34,197,94,0.2)',
                    fill: true,
                    tension: 0, // garis lurus
                    pointRadius: 5,
                },
                {
                    label: 'Pengeluaran',
                    data: [
                        {{ $pengeluaranPerBulan['Jan'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Feb'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Mar'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Apr'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Mei'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Jun'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Jul'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Agu'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Sep'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Okt'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Nov'] ?? 0 }},
                        {{ $pengeluaranPerBulan['Des'] ?? 0 }}
                    ],
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239,68,68,0.2)',
                    fill: true,
                    tension: 0, // garis lurus
                    pointRadius: 5,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Bulan'
                    }
                },
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Nominal (Rp)'
                    },
                    ticks: {
                        callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
                    }
                }
            }
        }
    });
    </script>
</x-app-layout>