<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Transaksi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal"
                            class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label>Jenis</label>
                        <select name="jenis" class="w-full border rounded p-2">
                            <option value="pemasukan">Pemasukan</option>
                            <option value="pengeluaran">Pengeluaran</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah"
                            class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label>Keterangan</label>
                        <textarea name="keterangan"
                            class="w-full border rounded p-2"></textarea>
                    </div>

                    <button type="submit"
                         style="background-color:#2563eb; color:white; padding:10px 20px; border-radius:8px; border:none; cursor:pointer;">
                        Simpan
                    </button>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>