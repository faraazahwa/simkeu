<x-app-layout>

<style>
input[type="date"]::-webkit-calendar-picker-indicator {
    filter: none;
}

/* SUMMARY CARD */
.card-summary {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    color: #111827;
}

.bg-primary { border-left: 5px solid #3b82f6; }
.bg-success { border-left: 5px solid #22c55e; }
.bg-info { border-left: 5px solid #06b6d4; }
.bg-danger { border-left: 5px solid #ef4444; }

/* BOX PUTIH */
.clean-box {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    color: #111827;
}
</style>

<div style="padding:30px; min-height:100vh;">

    <!-- SUMMARY -->
    <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:20px;">
        
        <div class="card-summary bg-primary">
            <h4>Total Populasi</h4>
            <h2>{{ $data->sum('ayam_masuk') - $data->sum('ayam_mati') }}</h2>
        </div>

        <div class="card-summary bg-success">
            <h4>Ayam Masuk</h4>
            <h2>{{ $data->sum('ayam_masuk') }}</h2>
        </div>

        <div class="card-summary bg-info">
            <h4>Ayam Terjual</h4>
            <h2>{{ $data->sum('ayam_terjual') }}</h2>
        </div>

        <div class="card-summary bg-danger">
            <h4>Ayam Mati</h4>
            <h2>{{ $data->sum('ayam_mati') }}</h2>
        </div>

    </div>

    <!-- GRID BAWAH -->
    <div style="display:grid; grid-template-columns: 2fr 1fr; gap:30px; margin-top:40px; align-items:start;">

        <!-- KIRI -->
        <div>

            <!-- GRAFIK -->
            <div class="clean-box">
                <h4 style="margin-bottom:20px;">Statistik Populasi Ayam</h4>
                <div style="height:250px;">
                    <canvas id="populasiChart"></canvas>
                </div>
            </div>

            <!-- RIWAYAT -->
            <div class="clean-box" style="margin-top:20px; height:300px; overflow-y:auto;">
                <h5>Riwayat Populasi</h5>

                @foreach($data as $item)
                    <div style="border-bottom:1px solid #334155; padding:12px 0; display:flex; justify-content:space-between; align-items:center;">

                        <div>
                            <strong>{{ $item->periode }}</strong><br>
                            Masuk: {{ $item->ayam_masuk }} |
                            Mati: {{ $item->ayam_mati }} |
                            Terjual: {{ $item->ayam_terjual }}
                        </div>

                        <div>
                            @if($item->status == 'berjalan')
                                <button onclick="openMatiModal({{ $item->id }}, {{ $item->ayam_masuk }}, {{ $item->ayam_mati }})"
                                    style="background:#ef4444; padding:6px 10px; border:none; border-radius:6px; color:white; margin-right:5px;">
                                    Update Mati
                                </button>
                                <button onclick="openModal({{ $item->id }})"
                                    style="background:#22c55e; padding:6px 10px; border:none; border-radius:6px; color:white;">
                                    Selesaikan
                                </button>
                            @else
                                <span style="color:#22c55e;">✔ Selesai</span>
                            @endif
                        </div>

                    </div>
                @endforeach

            </div>

        </div>

        <!-- KANAN -->
        <div>
            <div class="light-box">
                <h4 style="margin-bottom:20px;">Tambah Periode</h4>

                <form method="POST" action="{{ route('populasi.store') }}">
                    @csrf

                    <input type="text" name="periode" placeholder="Nama Periode" required
                        style="width:100%; padding:8px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc;">

                    <input type="date" name="tanggal_mulai" required
                        style="width:100%; padding:8px; margin-bottom:10px; border-radius:6px; border:1px solid #ccc;">

                    <input type="number" name="ayam_masuk" placeholder="Ayam Masuk" required
                        style="width:100%; padding:8px; margin-bottom:15px; border-radius:6px; border:1px solid #ccc;">

                    <button type="submit"
                        style="width:100%; background:#3b82f6; padding:8px; border:none; border-radius:6px; color:white;">
                        Simpan
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>

        <!-- MODAL PANEN-->
        <div id="modalPanen" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">

            <div class="dark-box" style="width:400px;">
                <h3>Selesaikan Periode</h3>

                <form id="formPanen" method="POST">
                    @csrf

                    <label>Tanggal Panen</label>
                    <input type="date" name="tanggal_panen" required
                        style="width:100%; margin-bottom:15px; padding:8px; background:#334155; color:white; border:1px solid #475569; border-radius:6px;">

                    <label>Total Pembayaran (Rp)</label>
                    <input type="number" name="total_pembayaran" required
                        style="width:100%; margin-bottom:20px; padding:8px; background:#334155; color:white; border:1px solid #475569; border-radius:6px;">

                    <button type="submit"
                        style="background:#22c55e; padding:8px 12px; border:none; border-radius:6px; color:white;">
                        Simpan
                    </button>

                    <button type="button" onclick="closeModal()"
                        style="background:#ef4444; padding:8px 12px; border:none; border-radius:6px; color:white;">
                        Batal
                    </button>
                </form>
            </div>
        </div>


                <!-- MODAL UPDATE MATI -->
        <div id="modalMati" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">

            <div class="dark-box" style="width:400px;">
                <h3>Jumlah Ayam Mati</h3>

                <form id="formMati" method="POST">
                    @csrf

            
                    <input type="number" name="ayam_mati" id="inputAyamMati" required
                        style="width:100%; margin-bottom:20px; padding:8px;
                        background:#334155; color:white; border:1px solid #475569; border-radius:6px;">

                    <button type="submit"
                        style="background:#ef4444; padding:8px 12px; border:none; border-radius:6px; color:white;">
                        Simpan
                    </button>

                    <button type="button" onclick="closeMatiModal()"
                        style="background:#64748b; padding:8px 12px; border:none; border-radius:6px; color:white;">
                        Batal
                    </button>
                </form>
            </div>
        </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById('populasiChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Ayam Masuk',
                    data: @json($ayamMasuk),
                    borderColor: '#22c55e',
                    backgroundColor: '#22c55e',
                    tension: 0.3
                },
                {
                    label: 'Ayam Mati',
                    data: @json($ayamMati),
                    borderColor: '#ef4444',
                    backgroundColor: '#ef4444',
                    tension: 0.3
                },
                {
                    label: 'Ayam Terjual',
                    data: @json($ayamTerjual),
                    borderColor: '#3b82f6',
                    backgroundColor: '#3b82f6',
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: '#111827' }
                }
            },
            scales: {
                x: { ticks: { color: '#111827' } },
                y: { ticks: { color: '#111827' } }
            }
        }
    });

});

function openModal(id) {
    document.getElementById('modalPanen').style.display = 'flex';
    document.getElementById('formPanen').action = "{{ url('/populasi') }}/" + id + "/selesaikan";
}

function closeModal() {
    document.getElementById('modalPanen').style.display = 'none';
}

function openMatiModal(id, ayamMasuk, ayamMati) {
    document.getElementById('modalMati').style.display = 'flex';
    document.getElementById('formMati').action = "{{ url('/populasi') }}/" + id + "/update-mati";
    document.getElementById('inputAyamMati').value = ayamMati;
}

function closeMatiModal() {
    document.getElementById('modalMati').style.display = 'none';
}

</script>

</x-app-layout>