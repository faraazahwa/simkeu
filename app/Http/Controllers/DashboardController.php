<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        // Total Pemasukan Bulan Ini
        $pemasukanBulanIni = Transaksi::where('jenis', 'pemasukan')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah');

        // Total Pengeluaran Bulan Ini
        $pengeluaranBulanIni = Transaksi::where('jenis', 'pengeluaran')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah');

        // Saldo bulan ini
        $saldo = $pemasukanBulanIni - $pengeluaranBulanIni;

        // Data per bulan untuk grafik
        $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        $pemasukanPerBulan = [];
        $pengeluaranPerBulan = [];

        foreach($bulan as $index => $namaBulan){
            $bulanNumber = $index + 1;

            $pemasukanPerBulan[$namaBulan] = Transaksi::where('jenis','pemasukan')
                ->whereMonth('tanggal', $bulanNumber)
                ->whereYear('tanggal', $tahunIni)
                ->sum('jumlah');

            $pengeluaranPerBulan[$namaBulan] = Transaksi::where('jenis','pengeluaran')
                ->whereMonth('tanggal', $bulanNumber)
                ->whereYear('tanggal', $tahunIni)
                ->sum('jumlah');
        }

        // Total keseluruhan (opsional, kalau mau)
        $totalPemasukan = Transaksi::where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = Transaksi::where('jenis', 'pengeluaran')->sum('jumlah');
        $adaDataTahunIni = Transaksi::whereYear('tanggal', $tahunIni)->exists();

        return view('dashboard', compact(
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'saldo',
            'pemasukanPerBulan',
            'pengeluaranPerBulan',
            'totalPemasukan',
            'totalPengeluaran',
            'tahunIni',
            'adaDataTahunIni'
        ));
    }
}