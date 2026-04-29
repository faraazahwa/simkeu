<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Periode</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .summary {
            margin-bottom: 20px;
        }

        .summary table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary td, .summary th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .summary th {
            background: #f3f4f6;
            text-align: left;
        }

        .table-data {
            width: 100%;
            border-collapse: collapse;
        }

        .table-data th {
            background: #e5e7eb;
        }

        .table-data td, .table-data th {
            border: 1px solid #ddd;
            padding: 6px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .pemasukan {
            color: green;
        }

        .pengeluaran {
            color: red;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <h2>LAPORAN KEUANGAN PERIODE</h2>
        <p>{{ $periode->periode }}</p>
    </div>

    <!-- RINGKASAN -->
    <div class="summary">
        <h3>Ringkasan</h3>

        <table>
            <tr>
                <th>Total Pemasukan</th>
                <td class="text-right pemasukan">
                    Rp {{ number_format($pemasukan,0,',','.') }}
                </td>
            </tr>
            <tr>
                <th>Total Pengeluaran</th>
                <td class="text-right pengeluaran">
                    Rp {{ number_format($pengeluaran,0,',','.') }}
                </td>
            </tr>
            <tr>
                <th>Laba / Rugi</th>
                <td class="text-right">
                    Rp {{ number_format($laba,0,',','.') }}
                </td>
            </tr>
        </table>
    </div>

    <!-- DETAIL -->
    <h3>Detail Transaksi</h3>

    <table class="table-data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @foreach($detail as $item)
            <tr>
                <td class="text-center">
                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                </td>

                <td>
                    {{ $item->keterangan ?? '-' }}
                </td>

                <td class="text-center {{ $item->jenis == 'pemasukan' ? 'pemasukan' : 'pengeluaran' }}">
                    {{ ucfirst($item->jenis) }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item->jumlah,0,',','.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        Dicetak pada: {{ date('d M Y') }}
    </div>

</body>
</html>