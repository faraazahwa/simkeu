<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Periode;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // ==============================
        // DATA PERIODE (YANG SUDAH SELESAI)
        // ==============================
        $periodes = Periode::where('status', 'selesai')
            ->orderBy('tanggal_selesai', 'desc')
            ->get();

        $periode_id = $request->periode_id ?? optional($periodes->first())->id;
        $periode = $periode_id ? Periode::find($periode_id) : null;

        $pemasukan = 0;
        $pengeluaran = 0;
        $laba = 0;
        $detail = [];

        if ($periode_id) {
            $pemasukan = Transaksi::where('periode_id', $periode_id)
                ->where('jenis', 'pemasukan')
                ->sum('jumlah');

            $pengeluaran = Transaksi::where('periode_id', $periode_id)
                ->where('jenis', 'pengeluaran')
                ->sum('jumlah');

            $laba = $pemasukan - $pengeluaran;

            $detail = Transaksi::where('periode_id', $periode_id)
                ->orderBy('tanggal', 'desc')
                ->get();
        }


        // ==============================
        // 🔥 TAMBAHAN: LAPORAN TAHUNAN
        // ==============================

        $tahun = $request->tahun ?? date('Y');

        // total tahunan
        $pemasukanTahunan = Transaksi::whereYear('tanggal', $tahun)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $pengeluaranTahunan = Transaksi::whereYear('tanggal', $tahun)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $labaTahunan = $pemasukanTahunan - $pengeluaranTahunan;

        // rekap bulanan
        $rekapTahunan = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {

            $pemasukanBulan = Transaksi::whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->where('jenis', 'pemasukan')
                ->sum('jumlah');

            $pengeluaranBulan = Transaksi::whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->where('jenis', 'pengeluaran')
                ->sum('jumlah');

            $rekapTahunan[] = [
                'bulan' => $bulan,
                'pemasukan' => $pemasukanBulan,
                'pengeluaran' => $pengeluaranBulan,
                'laba' => $pemasukanBulan - $pengeluaranBulan
            ];
        }


        return view('laporan.index', compact(
            'periodes',
            'periode',
            'pemasukan',
            'pengeluaran',
            'laba',
            'detail',

            // 🔥 WAJIB TAMBAH INI
            'tahun',
            'pemasukanTahunan',
            'pengeluaranTahunan',
            'labaTahunan',
            'rekapTahunan'
        ));
    }


    // ==========================================
    // EXPORT PDF PER PERIODE
    // ==========================================

    public function exportPdf(Request $request)
    {

        $periode_id = $request->periode_id;

        $periode = Periode::find($periode_id);

        if (!$periode) {
            return redirect()->route('laporan');
        }

        $pemasukan = Transaksi::where('periode_id', $periode_id)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $pengeluaran = Transaksi::where('periode_id', $periode_id)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $laba = $pemasukan - $pengeluaran;

        $detail = Transaksi::where('periode_id', $periode_id)
            ->orderBy('tanggal', 'desc')
            ->get();


        $pdf = Pdf::loadView('laporan.pdf', compact(
            'periode',
            'pemasukan',
            'pengeluaran',
            'laba',
            'detail'
        ));

        return $pdf->download('laporan-periode-' . $periode->periode . '.pdf');
    }


    // ==========================================
    // LAPORAN TAHUNAN
    // ==========================================

    public function exportTahunan(Request $request)
    {

        $tahun = $request->tahun ?? date('Y');


        // TOTAL PEMASUKAN

        $pemasukanTahunan = Transaksi::whereYear('tanggal', $tahun)
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');


        // TOTAL PENGELUARAN

        $pengeluaranTahunan = Transaksi::whereYear('tanggal', $tahun)
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');


        $labaTahunan = $pemasukanTahunan - $pengeluaranTahunan;


        // ==============================
        // REKAP PER BULAN
        // ==============================

        $rekapTahunan = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {

            $pemasukan = Transaksi::whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->where('jenis', 'pemasukan')
                ->sum('jumlah');

            $pengeluaran = Transaksi::whereYear('tanggal', $tahun)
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


        $pdf = Pdf::loadView(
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