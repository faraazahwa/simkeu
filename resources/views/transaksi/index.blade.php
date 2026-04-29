<x-app-layout>
     <x-slot name="header">
        Transaksi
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
            <h3 class="font-semibold mb-4 text-left">Riwayat Transaksi</h3>

            <div class="overflow-y-auto" style="max-height: 260px;">
                <table class="w-full border border-gray-300 text-center">

                    <!-- HEADER -->
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="p-2 border border-gray-300">Tanggal</th>
                            <th class="p-2 border border-gray-300">Jenis</th>
                            <th class="p-2 border border-gray-300">Jumlah</th>
                            <th class="p-2 border border-gray-300">Keterangan</th>
                        </tr>
                    </thead>

                    <!-- BODY -->
                    <tbody>
                        @forelse($transaksis as $transaksi)
                        <tr class="hover:bg-gray-100">
                            <td class="p-2 border border-gray-300">
                                {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y') }}
                            </td>

                            <td class="p-2 border border-gray-300 capitalize font-semibold">
                                <span class="{{ $transaksi->jenis == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaksi->jenis }}
                                </span>
                            </td>

                            <td class="p-2 border border-gray-300">
                                Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="p-2 border border-gray-300">
                                {{ $transaksi->keterangan }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center p-4 text-gray-500">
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


        const offlineData = JSON.parse(localStorage.getItem("offlineQueue")) || [];

        offlineData
            .filter(i => i.type === "transaksi")
            .forEach(item => {
                console.log("Tampilkan di UI:", item);
            });
    </script>
</x-app-layout>