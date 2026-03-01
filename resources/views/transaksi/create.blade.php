<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Pengeluaran
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">

            <form id="formTransaksi" action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <!-- Tanggal -->
                <div class="mb-4">
                    <label class="block mb-1">Tanggal</label>
                    <input type="date" name="tanggal" 
                        class="w-full border rounded p-2" required>
                </div>

                <!-- Jenis (hidden, selalu pengeluaran) -->
                <input type="hidden" name="jenis" value="pengeluaran">

                <!-- Jumlah -->
                <div class="mb-4">
                    <label class="block mb-1">Jumlah</label>
                    <input type="number" name="jumlah" 
                        class="w-full border rounded p-2" required>
                </div>

                <!-- Keterangan -->
                <div class="mb-4">
                    <label class="block mb-1">Keterangan</label>
                    <select name="keterangan" id="keterangan" 
                        class="w-full border rounded p-2" required>
                        <option value="">-- Pilih Keterangan --</option>
                        <option value="Listrik">Listrik</option>
                        <option value="Air">Air</option>
                        <option value="Sekam">Sekam</option>
                        <option value="Tenaga Kerja">Tenaga Kerja</option>
                        <option value="Pemeliharaan">Pemeliharaan</option>
                        <option value="Operasional">Operasional</option>
                        <option value="Pakan">Pakan</option>
                        <option value="Lain-lain">Lain-lain</option>
                    </select>
                </div>

                <button type="submit"
                    class="bg-red-600 text-white px-4 py-2 rounded">
                    Simpan Pengeluaran
                </button>

            </form>

        </div>
    </div>

    <script>
        document.getElementById('formTransaksi').addEventListener('submit', function(e) {

            if (!navigator.onLine) {
                e.preventDefault(); // cegah form kirim ke server

                const formData = new FormData(this);

                const data = {
                    tanggal: formData.get('tanggal'),
                    jenis: formData.get('jenis'),
                    jumlah: formData.get('jumlah'),
                    keterangan: formData.get('keterangan'),
                    waktu_simpan: new Date().toISOString()
                };

                // Ambil data lama dari localStorage
                let pending = JSON.parse(localStorage.getItem('pendingTransaksi')) || [];

                // Tambahkan data baru
                pending.push(data);

                // Simpan kembali
                localStorage.setItem('pendingTransaksi', JSON.stringify(pending));

                alert("📌 Anda sedang offline.\nData disimpan sementara dan akan dikirim saat online.");

                this.reset();
            }
        });
</script>

    <script>
        async function kirimPendingTransaksi() {

            let pending = JSON.parse(localStorage.getItem('pendingTransaksi')) || [];

            if (pending.length === 0) return;

            for (let i = 0; i < pending.length; i++) {

                try {
                    await fetch("{{ route('transaksi.store') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify(pending[i])
                    });

                } catch (error) {
                    console.log("Masih gagal kirim:", error);
                    return;
                }
            }

            localStorage.removeItem('pendingTransaksi');

            alert("✅ Data offline berhasil dikirim ke server.");
        }

        // Jalankan saat koneksi kembali
        window.addEventListener('online', () => {
            kirimPendingTransaksi();
        });

        // Jalankan juga saat halaman dibuka (kalau sudah online)
        if (navigator.onLine) {
            kirimPendingTransaksi();
        }
        </script>

</x-app-layout>