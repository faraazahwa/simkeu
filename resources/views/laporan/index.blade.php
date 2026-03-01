<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Laporan Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div x-data="{ tab: '{{ request('tab', 'bulanan') }}' }"
                 class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 transition-colors duration-300">

                <!-- TAB BUTTON -->
                <div class="flex space-x-4 border-b pb-3 mb-6">
                    <button 
                        @click="tab = 'bulanan'"
                        :class="tab === 'bulanan' ? 'border-b-2 border-blue-500 text-blue-600 font-semibold' : 'text-gray-500 dark:text-gray-400'"
                        class="pb-2">
                        Laporan Bulanan
                    </button>

                    <button 
                        @click="tab = 'tahunan'"
                        :class="tab === 'tahunan' ? 'border-b-2 border-blue-500 text-blue-600 font-semibold' : 'text-gray-500 dark:text-gray-400'"
                        class="pb-2">
                        Laporan Tahunan
                    </button>
                </div>

                <!-- TAB BULANAN -->
                <div x-show="tab === 'bulanan'">

                    <!-- FILTER BULAN -->
                    <form method="GET" class="mb-6 flex items-center space-x-4">
                        <input type="hidden" name="tab" value="bulanan">
                        <input type="month"
                               name="bulan_tahun"
                               value="{{ $tahun }}-{{ str_pad($bulan,2,'0',STR_PAD_LEFT) }}"
                               onchange="this.form.submit()"
                               class="border rounded px-3 py-2 bg-white text-gray-900 dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-300">

                        <a href="{{ route('laporan.export.pdf', [
                                'bulan_tahun' => $tahun.'-'.str_pad($bulan,2,'0',STR_PAD_LEFT),
                                'tab' => 'bulanan'
                            ]) }}"
                            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition-colors duration-300">
                            Export PDF
                        </a>
                    </form>

                    <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">
                        Bulan {{ $bulan }} / {{ $tahun }}
                    </h3>

                    <!-- CARD REKAP BULANAN -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow transition-colors duration-300">
                            <p class="text-sm text-gray-500 dark:text-gray-300">Total Pemasukan</p>
                            <p class="text-xl font-bold text-green-700 dark:text-green-300">
                                Rp {{ number_format($pemasukanBulanan,0,',','.') }}
                            </p>
                        </div>

                        <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow transition-colors duration-300">
                            <p class="text-sm text-gray-500 dark:text-gray-300">Total Pengeluaran</p>
                            <p class="text-xl font-bold text-red-700 dark:text-red-300">
                                Rp {{ number_format($pengeluaranBulanan,0,',','.') }}
                            </p>
                        </div>

                        <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow transition-colors duration-300">
                            <p class="text-sm text-gray-500 dark:text-gray-300">Laba / Rugi</p>
                            <p class="text-xl font-bold {{ $labaBulanan >= 0 ? 'text-blue-700 dark:text-blue-300' : 'text-red-700 dark:text-red-300' }}">
                                Rp {{ number_format($labaBulanan,0,',','.') }}
                            </p>
                        </div>
                    </div>

                    <!-- DETAIL TRANSAKSI BULANAN -->
                    <h4 class="text-md font-semibold mb-4 text-gray-900 dark:text-gray-100">Detail Transaksi Bulan Ini</h4>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white dark:bg-gray-700 rounded-lg overflow-hidden shadow transition-colors duration-300">
                            <thead class="bg-gray-200 dark:bg-gray-600 transition-colors duration-300">
                                <tr>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
                                    <th class="px-4 py-2 text-left">Keterangan</th>
                                    <th class="px-4 py-2 text-left">Jenis</th>
                                    <th class="px-4 py-2 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($detailBulanan as $item)
                                    <tr class="border-b dark:border-gray-600">
                                        <td class="px-4 py-2 text-gray-900 dark:text-gray-100">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                        <td class="px-4 py-2 text-gray-900 dark:text-gray-100">{{ $item->keterangan ?? '-' }}</td>
                                        <td class="px-4 py-2">
                                            <span class="{{ $item->jenis == 'pemasukan' ? 'text-green-600 dark:text-green-300' : 'text-red-600 dark:text-red-300' }}">
                                                {{ ucfirst($item->jenis) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 text-right text-gray-900 dark:text-gray-100">
                                            Rp {{ number_format($item->jumlah,0,',','.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                                            Tidak ada transaksi pada bulan ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                <!-- TAB TAHUNAN -->
                <div x-show="tab === 'tahunan'">

                    <!-- FILTER TAHUN -->
                    <form method="GET" class="mb-6 flex items-center space-x-4">
                        <input type="hidden" name="tab" value="tahunan">
                        <select name="tahun"
                                onchange="this.form.submit()"
                                class="border rounded px-4 py-2 pr-10 bg-white text-gray-900 dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-300">
                            @for($i = date('Y') - 5; $i <= date('Y') + 1; $i++)
                                <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>

                        <a href="{{ route('laporan.export.tahunan', ['tahun' => $tahun, 'tab' => 'tahunan']) }}"
                           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition-colors duration-300">
                            Export PDF
                        </a>
                    </form>

                    <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">Tahun {{ $tahun }}</h3>

                    <!-- CARD TAHUNAN -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow transition-colors duration-300">
                            <p class="text-sm text-gray-500 dark:text-gray-300">Total Pemasukan</p>
                            <p class="text-xl font-bold text-green-700 dark:text-green-300">
                                Rp {{ number_format($pemasukanTahunan,0,',','.') }}
                            </p>
                        </div>
                        <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow transition-colors duration-300">
                            <p class="text-sm text-gray-500 dark:text-gray-300">Total Pengeluaran</p>
                            <p class="text-xl font-bold text-red-700 dark:text-red-300">
                                Rp {{ number_format($pengeluaranTahunan,0,',','.') }}
                            </p>
                        </div>
                        <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow transition-colors duration-300">
                            <p class="text-sm text-gray-500 dark:text-gray-300">Laba / Rugi</p>
                            <p class="text-xl font-bold {{ $labaTahunan >= 0 ? 'text-blue-700 dark:text-blue-300' : 'text-red-700 dark:text-red-300' }}">
                                Rp {{ number_format($labaTahunan,0,',','.') }}
                            </p>
                        </div>
                    </div>

                    <!-- REKAP 12 BULAN -->
                    <h4 class="text-md font-semibold mb-4 text-gray-900 dark:text-gray-100">Rekap 12 Bulan</h4>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white dark:bg-gray-700 rounded-lg overflow-hidden shadow transition-colors duration-300">
                            <thead class="bg-gray-200 dark:bg-gray-600 transition-colors duration-300">
                                <tr>
                                    <th class="px-4 py-2 text-left">Bulan</th>
                                    <th class="px-4 py-2 text-right">Pemasukan</th>
                                    <th class="px-4 py-2 text-right">Pengeluaran</th>
                                    <th class="px-4 py-2 text-right">Laba / Rugi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rekapTahunan as $data)
                                    <tr class="border-b dark:border-gray-600">
                                        <td class="px-4 py-2 text-gray-900 dark:text-gray-100">{{ \Carbon\Carbon::create()->month($data['bulan'])->translatedFormat('F') }}</td>
                                        <td class="px-4 py-2 text-right text-green-600 dark:text-green-300">
                                            Rp {{ number_format($data['pemasukan'],0,',','.') }}
                                        </td>
                                        <td class="px-4 py-2 text-right text-red-600 dark:text-red-300">
                                            Rp {{ number_format($data['pengeluaran'],0,',','.') }}
                                        </td>
                                        <td class="px-4 py-2 text-right {{ $data['laba'] >= 0 ? 'text-blue-600 dark:text-blue-300' : 'text-red-600 dark:text-red-300' }}">
                                            Rp {{ number_format($data['laba'],0,',','.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>