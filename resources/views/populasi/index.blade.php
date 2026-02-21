@extends('layouts.app') <!-- pastikan path benar -->

@section('content')
    <h1 class="text-2xl font-bold mb-4">Halaman Populasi</h1>
    <p>Ini adalah halaman Populasi. Konten bisa ditambahkan di sini.</p>

    <!-- Contoh tabel -->
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Populasi</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Contoh Populasi A</td>
                <td>100</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Contoh Populasi B</td>
                <td>200</td>
            </tr>
        </tbody>
    </table>
@endsection