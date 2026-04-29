<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Populasi;
use App\Models\Transaksi;
use App\Models\Periode;

class DashboardController extends Controller
{
   public function index(Request $request)
    {
        // =========================
        // AMBIL PERIODE AKTIF DULU, JIKA TIDAK ADA AMBIL TERAKHIR
        // =========================
        $periode = Periode::where('status', 'aktif')->first();

        if (!$periode) {
            $periode = Periode::latest()->first();
        }
        // default nilai
        $pemasukan = 0;
        $pengeluaran = 0;
        $populasi_awal = 0;
        $ayam_mati = 0;

        if ($periode) {

            $populasi = Populasi::where('periode_id', $periode->id)
                ->latest()
                ->first();

            if ($populasi) {
                $populasi_awal = $populasi->ayam_masuk;
                $ayam_mati = $populasi->ayam_mati;
            }

            $pemasukan = Transaksi::where('periode_id', $periode->id)
                ->where('jenis', 'pemasukan')
                ->sum('jumlah');

            $pengeluaran = Transaksi::where('periode_id', $periode->id)
                ->where('jenis', 'pengeluaran')
                ->sum('jumlah');
        }

        // =========================
        // GRAFIK
        // =========================
        $tahun = $request->tahun ?? date('Y');

        $dataBulanan = Transaksi::selectRaw('
                MONTH(tanggal) as bulan,
                SUM(CASE WHEN jenis = "pemasukan" THEN jumlah ELSE 0 END) as pemasukan,
                SUM(CASE WHEN jenis = "pengeluaran" THEN jumlah ELSE 0 END) as pengeluaran
            ')
            ->whereYear('tanggal', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $grafikPemasukan = array_fill(0, 12, 0);
        $grafikPengeluaran = array_fill(0, 12, 0);

        foreach ($dataBulanan as $d) {
            $i = $d->bulan - 1;
            $grafikPemasukan[$i] = $d->pemasukan;
            $grafikPengeluaran[$i] = $d->pengeluaran;
        }

        return view('dashboard', compact(
            'periode',
            'pemasukan',
            'pengeluaran',
            'populasi_awal',
            'ayam_mati',
            'tahun',
            'grafikPemasukan',
            'grafikPengeluaran'
        ));
    }
}