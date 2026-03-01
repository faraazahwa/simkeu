<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; font-size: 12px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

    <h2>Laporan Keuangan Bulan {{ $bulan }} / {{ $tahun }}</h2>

    <p><strong>Total Pemasukan:</strong> Rp {{ number_format($pemasukanBulanan,0,',','.') }}</p>
    <p><strong>Total Pengeluaran:</strong> Rp {{ number_format($pengeluaranBulanan,0,',','.') }}</p>
    <p><strong>Laba / Rugi:</strong> Rp {{ number_format($labaBulanan,0,',','.') }}</p>

    <h3>Detail Transaksi</h3>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detailBulanan as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>{{ ucfirst($item->jenis) }}</td>
                    <td>Rp {{ number_format($item->jumlah,0,',','.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>