<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Transaksi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                
                <a href="{{ route('transaksi.create') }}" 
                  style="background-color:#2563eb; color:white; padding:10px 20px; border-radius:8px; display:inline-block; text-decoration:none;">
                + Tambah Transaksi
                </a>

                <table class="mt-4 w-full border">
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
</x-app-layout>