<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // ==============================
        // Ambil input bulan-tahun (format: 2026-02)
        // ==============================

        // Ambil input filter
        $bulanInput = $request->input('bulan_tahun');
        $tahunInput = $request->input('tahun');

        // Default tanggal sekarang
        if ($bulanInput) {
            $tanggal = Carbon::createFromFormat('Y-m', $bulanInput);
        } else {
            $tanggal = Carbon::now();
        }

        // Tentukan bulan & tahun
        $bulan = $tanggal->month;
        $tahun = $tahunInput ?? $tanggal->year;

        // ==============================
        // LAPORAN BULANAN
        // ==============================

        $pemasukanBulanan = Transaksi::where('jenis', 'pemasukan')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('jumlah');

        $pengeluaranBulanan = Transaksi::where('jenis', 'pengeluaran')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('jumlah');

        $labaBulanan = $pemasukanBulanan - $pengeluaranBulanan;

        // ==============================
        // DETAIL TRANSAKSI BULANAN
        // ==============================

        $detailBulanan = Transaksi::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        // ==============================
        // LAPORAN TAHUNAN
        // ==============================

        $pemasukanTahunan = Transaksi::where('jenis', 'pemasukan')
            ->whereYear('tanggal', $tahun)
            ->sum('jumlah');

        $pengeluaranTahunan = Transaksi::where('jenis', 'pengeluaran')
            ->whereYear('tanggal', $tahun)
            ->sum('jumlah');

        $labaTahunan = $pemasukanTahunan - $pengeluaranTahunan;

        // ==============================
        // REKAP 12 BULAN DALAM 1 TAHUN
        // ==============================

        $rekapTahunan = [];

        for ($i = 1; $i <= 12; $i++) {

            $pemasukan = Transaksi::where('jenis', 'pemasukan')
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $i)
                ->sum('jumlah');

            $pengeluaran = Transaksi::where('jenis', 'pengeluaran')
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $i)
                ->sum('jumlah');

            $rekapTahunan[] = [
                'bulan' => $i,
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'laba' => $pemasukan - $pengeluaran,
            ];
        }

        // ==============================
        // Kirim ke View
        // ==============================

        return view('laporan.index', compact(
            'bulan',
            'tahun',
            'pemasukanBulanan',
            'pengeluaranBulanan',
            'labaBulanan',
            'detailBulanan',
            'pemasukanTahunan',
            'pengeluaranTahunan',
            'labaTahunan',
            'rekapTahunan'
        ));
    }

        public function exportPdf(Request $request)
    {
        $bulanInput = $request->input('bulan_tahun');

        if ($bulanInput) {
            $tanggal = \Carbon\Carbon::createFromFormat('Y-m', $bulanInput);
        } else {
            $tanggal = \Carbon\Carbon::now();
        }

        $bulan = $tanggal->month;
        $tahun = $tanggal->year;

        $pemasukanBulanan = \App\Models\Transaksi::where('jenis', 'pemasukan')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('jumlah');

        $pengeluaranBulanan = \App\Models\Transaksi::where('jenis', 'pengeluaran')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('jumlah');

        $labaBulanan = $pemasukanBulanan - $pengeluaranBulanan;

        $detailBulanan = \App\Models\Transaksi::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'bulan',
            'tahun',
            'pemasukanBulanan',
            'pengeluaranBulanan',
            'labaBulanan',
            'detailBulanan'
        ));

        return $pdf->download('laporan-bulanan-'.$bulan.'-'.$tahun.'.pdf');
    }

    public function exportTahunan(Request $request)
    {
        $tahun = $request->tahun ?? date('Y');

        // Total Tahunan
        $pemasukanTahunan = \App\Models\Transaksi::whereYear('tanggal', $tahun)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $pengeluaranTahunan = \App\Models\Transaksi::whereYear('tanggal', $tahun)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $labaTahunan = $pemasukanTahunan - $pengeluaranTahunan;

        // Rekap 12 bulan
        $rekapTahunan = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {

            $pemasukan = \App\Models\Transaksi::whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->where('jenis', 'pemasukan')
                ->sum('jumlah');

            $pengeluaran = \App\Models\Transaksi::whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->where('jenis', 'pengeluaran')
                ->sum('jumlah');

            $rekapTahunan[] = [
                'bulan' => $bulan,
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'laba' => $pemasukan - $pengeluaran
            ];
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'laporan.pdf_tahunan',
            compact(
                'tahun',
                'pemasukanTahunan',
                'pengeluaranTahunan',
                'labaTahunan',
                'rekapTahunan'
            )
        );

        return $pdf->download('laporan-tahunan-' . $tahun . '.pdf');
    }

}