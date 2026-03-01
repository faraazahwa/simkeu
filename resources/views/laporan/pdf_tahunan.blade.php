<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Tahunan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

    <h2 style="text-align:center;">Laporan Keuangan Tahunan</h2>
    <p style="text-align:center;">Tahun {{ $tahun }}</p>

    <h4>Ringkasan Tahunan</h4>
    <table>
        <tr>
            <th>Total Pemasukan</th>
            <td class="text-right">Rp {{ number_format($pemasukanTahunan,0,',','.') }}</td>
        </tr>
        <tr>
            <th>Total Pengeluaran</th>
            <td class="text-right">Rp {{ number_format($pengeluaranTahunan,0,',','.') }}</td>
        </tr>
        <tr>
            <th>Laba / Rugi</th>
            <td class="text-right">Rp {{ number_format($labaTahunan,0,',','.') }}</td>
        </tr>
    </table>

    <h4>Rekap 12 Bulan</h4>

    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th class="text-right">Pemasukan</th>
                <th class="text-right">Pengeluaran</th>
                <th class="text-right">Laba / Rugi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekapTahunan as $data)
                <tr>
                    <td>
                        {{ \Carbon\Carbon::create()->month($data['bulan'])->translatedFormat('F') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($data['pemasukan'],0,',','.') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($data['pengeluaran'],0,',','.') }}
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($data['laba'],0,',','.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>