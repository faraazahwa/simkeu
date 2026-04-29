<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Tahunan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1, h2, h3 {
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
        }

        .box-summary {
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .box-summary table {
            width: 100%;
            border-collapse: collapse;
        }

        .box-summary th {
            text-align: left;
            background: #f3f4f6;
        }

        .box-summary td, .box-summary th {
            padding: 8px;
            border: 1px solid #ddd;
        }

        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .table-data th {
            background: #e5e7eb;
            text-align: center;
        }

        .table-data td {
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
            font-size: 11px;
            text-align: right;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <h2>LAPORAN KEUANGAN TAHUNAN</h2>
        <p>Tahun {{ $tahun }}</p>
    </div>

    <!-- RINGKASAN -->
    <div class="box-summary">
        <h3>Ringkasan Keuangan</h3>

        <table>
            <tr>
                <th>Total Pemasukan</th>
                <td class="text-right pemasukan">
                    Rp {{ number_format($pemasukanTahunan,0,',','.') }}
                </td>
            </tr>
            <tr>
                <th>Total Pengeluaran</th>
                <td class="text-right pengeluaran">
                    Rp {{ number_format($pengeluaranTahunan,0,',','.') }}
                </td>
            </tr>
            <tr>
                <th>Laba / Rugi</th>
                <td class="text-right">
                    Rp {{ number_format($labaTahunan,0,',','.') }}
                </td>
            </tr>
        </table>
    </div>

    <!-- REKAP BULAN -->
    <h3>Rekapitulasi Bulanan</h3>

    <table class="table-data">
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Pemasukan</th>
                <th>Pengeluaran</th>
                <th>Laba / Rugi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rekapTahunan as $data)
            <tr>
                <td class="text-center">
                    {{ \Carbon\Carbon::create()->month($data['bulan'])->translatedFormat('F') }}
                </td>

                <td class="text-right pemasukan">
                    Rp {{ number_format($data['pemasukan'],0,',','.') }}
                </td>

                <td class="text-right pengeluaran">
                    Rp {{ number_format($data['pengeluaran'],0,',','.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($data['laba'],0,',','.') }}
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