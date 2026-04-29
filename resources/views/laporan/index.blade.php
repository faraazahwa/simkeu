<x-app-layout>

    @php
        $tahun = request('tahun', date('Y'));

        $pemasukan = $pemasukan ?? 0;
        $pengeluaran = $pengeluaran ?? 0;
        $laba = $laba ?? 0;

        $pemasukanTahunan = $pemasukanTahunan ?? 0;
        $pengeluaranTahunan = $pengeluaranTahunan ?? 0;
        $labaTahunan = $labaTahunan ?? 0;

        $rekapTahunan = $rekapTahunan ?? [];

        \Carbon\Carbon::setLocale('id');
    @endphp


    <x-slot name="header">
        Laporan
    </x-slot>


    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div
                x-data="{ tab: '{{ request('tab','periode') }}' }"
                class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6"
            >

                <!-- TAB -->
                <div class="flex border-b border-gray-300 pb-4 mb-8">

                    <button
                        @click="tab='periode'"
                        class="px-6 py-2"
                        :class="tab === 'periode'
                            ? 'text-blue-600 font-semibold border-b-2 border-blue-600'
                            : 'text-gray-500 hover:text-gray-700'"
                    >
                        Laporan Periode
                    </button>

                    <button
                        @click="tab='tahunan'"
                        class="px-6 py-2"
                        :class="tab === 'tahunan'
                            ? 'text-blue-600 font-semibold border-b-2 border-blue-600'
                            : 'text-gray-500 hover:text-gray-700'"
                    >
                        Laporan Tahunan
                    </button>

                </div>

                <!-- ================================================= -->
                <!-- LAPORAN PERIODE -->
                <!-- ================================================= -->

                <div x-show="tab === 'periode'" class="space-y-6">

                    <!-- FILTER + EXPORT -->
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <form method="GET" action="{{ route('laporan') }}" class="flex items-center gap-3">

                            <select
                                name="periode_id"
                                onchange="this.form.submit()"
                                class="px-4 py-2 rounded-lg border 
                                    bg-white text-gray-800 
                                    dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            >
                                <option value="">Pilih Periode</option>

                                @foreach($periodes ?? [] as $p)
                                    <option value="{{ $p->id }}"
                                        {{ isset($periode) && $periode->id == $p->id ? 'selected' : '' }}>
                                        {{ $p->periode }}
                                    </option>
                                @endforeach

                            </select>

                        </form>

                        @if(isset($periode) && $periode)
                            <a
                                href="{{ isset($periode) ? route('laporan.export.pdf', ['periode_id' => $periode->id]) : '#' }}"
                                class="px-4 py-2 rounded-lg text-white
                                    {{ isset($periode) ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-400 cursor-not-allowed' }}">
                                Export PDF
                            </a>
                        @endif

                    </div>

                    <!-- JUDUL PERIODE -->
                    <div class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        Periode : {{ $periode->periode ?? 'Belum ada periode' }}
                    </div>

                    <!-- CARD SUMMARY -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <!-- PEMASUKAN -->
                        <div class="bg-white dark:bg-gray-700 p-6 rounded-xl shadow">
                            <p class="text-sm text-gray-500 dark:text-gray-300">
                                Total Pemasukan
                            </p>
                            <p class="text-2xl font-bold mt-2 text-green-600">
                                Rp {{ number_format($pemasukan,0,',','.') }}
                            </p>
                        </div>

                        <!-- PENGELUARAN -->
                        <div class="bg-white dark:bg-gray-700 p-6 rounded-xl shadow">
                            <p class="text-sm text-gray-500 dark:text-gray-300">
                                Total Pengeluaran
                            </p>
                            <p class="text-2xl font-bold mt-2 text-red-600">
                                Rp {{ number_format($pengeluaran,0,',','.') }}
                            </p>
                        </div>

                        <!-- LABA -->
                        <div class="bg-white dark:bg-gray-700 p-6 rounded-xl shadow">
                            <p class="text-sm text-gray-500 dark:text-gray-300">
                                Laba
                            </p>
                            <p class="text-2xl font-bold mt-2 
                                {{ $laba >= 0 ? 'text-blue-600' : 'text-red-600' }}">
                                Rp {{ number_format($laba,0,',','.') }}
                            </p>
                        </div>

                    </div>

                    <!-- TABEL -->
                    <div class="flex justify-center">
                        <div class="w-full max-w-5xl overflow-x-auto">

                            <table class="w-full bg-white dark:bg-gray-700 rounded-xl overflow-hidden shadow border border-gray-200">

                                <thead class="bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 text-center">Tanggal</th>
                                        <th class="px-4 py-3 text-center">Keterangan</th>
                                        <th class="px-4 py-3 text-center">Jenis</th>
                                        <th class="px-4 py-3 text-center">Jumlah</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($detail ?? [] as $item)

                                        <tr class="border-b dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600">

                                            <td class="px-4 py-3 text-center">
                                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                            </td>

                                            <td class="px-4 py-3 text-center">
                                                {{ $item->keterangan ?? '-' }}
                                            </td>

                                            <td class="px-4 py-3 text-center">
                                                <span class="{{ $item->jenis == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                                                    {{ ucfirst($item->jenis) }}
                                                </span>
                                            </td>

                                            <td class="px-4 py-3 text-center font-semibold">
                                                Rp {{ number_format($item->jumlah,0,',','.') }}
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="4" class="text-center py-6 text-gray-400">
                                                Tidak ada transaksi
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ================================================= -->
                <!-- LAPORAN TAHUNAN -->
                <!-- ================================================= -->

                <div x-show="tab === 'tahunan'">

                    <div class="flex items-center justify-between mb-6">

                        <form method="GET" class="flex items-center gap-3">

                            <input type="hidden" name="tab" value="tahunan">

                            <select
                                name="tahun"
                                onchange="this.form.submit()"
                                class="px-4 py-2 pr-10 rounded-lg border border-gray-300 bg-white text-gray-800 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                            >
                                @for ($i = date('Y')-5; $i <= date('Y')+1; $i++)
                                    <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>

                        </form>

                        <a
                            href="{{ route('laporan.export.tahunan',['tahun'=>$tahun]) }}"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition"
                        >
                            Export PDF
                        </a>

                    </div>



                    <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">
                        Tahun {{ $tahun }}
                    </h3>



                    <!-- CARD -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                        <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow">

                            <p class="text-sm text-gray-500 dark:text-gray-300">
                                Total Pemasukan
                            </p>

                            <p class="text-xl font-bold text-green-600">
                                Rp {{ number_format($pemasukanTahunan,0,',','.') }}
                            </p>

                        </div>


                        <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow">

                            <p class="text-sm text-gray-500 dark:text-gray-300">
                                Total Pengeluaran
                            </p>

                            <p class="text-xl font-bold text-red-600">
                                Rp {{ number_format($pengeluaranTahunan,0,',','.') }}
                            </p>

                        </div>


                        <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow">

                            <p class="text-sm text-gray-500 dark:text-gray-300">
                                Laba
                            </p>

                            <p class="text-xl font-bold {{ $labaTahunan >= 0 ? 'text-blue-600' : 'text-red-600' }}">
                                Rp {{ number_format($labaTahunan,0,',','.') }}
                            </p>

                        </div>

                    </div>



                    <!-- REKAP BULAN -->
                    <div class="overflow-x-auto flex justify-center">

                        <table class="w-full max-w-5xl bg-white rounded-xl overflow-hidden shadow text-center">

                            <thead class="bg-gray-200 text-gray-800">
                                <tr>
                                    <th class="px-4 py-3 text-center">Bulan</th>
                                    <th class="px-4 py-3 text-center">Pemasukan</th>
                                    <th class="px-4 py-3 text-center">Pengeluaran</th>
                                    <th class="px-4 py-3 text-center">Laba / Rugi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($rekapTahunan as $data)

                                    <tr class="border-b">

                                        <!-- BULAN -->
                                        <td class="px-4 py-3 text-center">
                                            {{ \Carbon\Carbon::create()->month($data['bulan'])->locale('id')->translatedFormat('F') }}
                                        </td>

                                        <!-- PEMASUKAN -->
                                        <td class="px-4 py-3 text-center text-green-600 font-semibold">
                                            Rp {{ number_format($data['pemasukan'],0,',','.') }}
                                        </td>

                                        <!-- PENGELUARAN -->
                                        <td class="px-4 py-3 text-center text-red-600 font-semibold">
                                            Rp {{ number_format($data['pengeluaran'],0,',','.') }}
                                        </td>

                                        <!-- LABA -->
                                        <td class="px-4 py-3 text-center font-semibold">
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