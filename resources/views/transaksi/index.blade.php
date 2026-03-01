<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Transaksi
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <!-- Tombol Tambah Transaksi -->
        <div class="flex justify-end">
            <a href="{{ route('transaksi.create') }}" class="bg-red-600 text-white px-4 py-2 rounded">
              + Tambah Pengeluaran
            </a>
        </div>

        <!-- Grafik Ringkasan -->
        <div class="grid grid-cols-2 gap-6">
            <!-- Grafik Pengeluaran -->
            <div class="bg-white shadow p-4 rounded-lg">
                <h3 class="font-semibold mb-4">Ringkasan Pengeluaran</h3>
                <canvas id="grafikPengeluaran"></canvas>
            </div>

            <!-- Grafik Pemasukan -->
            <div class="bg-white shadow p-4 rounded-lg">
                <h3 class="font-semibold mb-4">Ringkasan Pemasukan</h3>
                <canvas id="grafikPemasukan"></canvas>
            </div>
        </div>

        <!-- Riwayat Transaksi -->
        <div class="bg-white shadow p-4 rounded-lg">
            <h3 class="font-semibold mb-4">Riwayat Transaksi</h3>

            <div class="overflow-y-auto" style="max-height: 260px;"> <!-- tinggi kotak cukup untuk 5 transaksi -->
                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="p-2">Tanggal</th>
                            <th class="p-2">Jenis</th>
                            <th class="p-2">Jumlah</th>
                            <th class="p-2">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $transaksi)
                        <tr class="border-t">
                            <td class="p-2">{{ $transaksi->tanggal }}</td>
                            <td class="p-2">{{ $transaksi->jenis }}</td>
                            <td class="p-2">Rp {{ number_format($transaksi->jumlah) }}</td>
                            <td class="p-2">{{ $transaksi->keterangan }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center p-4">
                                Belum ada data transaksi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const transaksis = @json($transaksis);

        function ringkasanKategori(jenis) {
            const kategori = {};
            transaksis.filter(t => t.jenis.toLowerCase() === jenis.toLowerCase()).forEach(t => {
                if(kategori[t.keterangan]) {
                    kategori[t.keterangan] += t.jumlah;
                } else {
                    kategori[t.keterangan] = t.jumlah;
                }
            });
            return kategori;
        }

        // Pengeluaran
        const dataPengeluaran = ringkasanKategori('pengeluaran');
        const ctxPengeluaran = document.getElementById('grafikPengeluaran').getContext('2d');
        new Chart(ctxPengeluaran, {
            type: 'bar',
            data: {
                labels: Object.keys(dataPengeluaran),
                datasets: [{
                    label: 'Jumlah Pengeluaran',
                    data: Object.values(dataPengeluaran),
                    backgroundColor: 'rgba(239, 68, 68, 0.7)'
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });

        // Pemasukan
        const dataPemasukan = ringkasanKategori('pemasukan');
        const ctxPemasukan = document.getElementById('grafikPemasukan').getContext('2d');
        new Chart(ctxPemasukan, {
            type: 'bar',
            data: {
                labels: Object.keys(dataPemasukan),
                datasets: [{
                    label: 'Jumlah Pemasukan',
                    data: Object.values(dataPemasukan),
                    backgroundColor: 'rgba(34, 197, 94, 0.7)'
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });
    </script>
</x-app-layout>