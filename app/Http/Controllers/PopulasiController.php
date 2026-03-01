<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Populasi;
use App\Models\Transaksi;

class PopulasiController extends Controller
{
    // =============================
    // TAMPIL HALAMAN POPULASI
    // =============================
    public function index()
    {
        $data = Populasi::orderBy('created_at', 'asc')->get();

        $labels = $data->pluck('periode');
        $ayamMasuk = $data->pluck('ayam_masuk');
        $ayamMati = $data->pluck('ayam_mati');
        $ayamTerjual = $data->pluck('ayam_terjual');

        return view('populasi.index', compact(
            'data',
            'labels',
            'ayamMasuk',
            'ayamMati',
            'ayamTerjual'
        ));
    }

    // =============================
    // SIMPAN PERIODE BARU
    // =============================
    public function store(Request $request)
    {
        $request->validate([
            'periode' => 'required',
            'tanggal_mulai' => 'required|date',
            'ayam_masuk' => 'required|integer|min:1',
        ]);

        Populasi::create([
            'periode' => $request->periode,
            'tanggal_mulai' => $request->tanggal_mulai,
            'ayam_masuk' => $request->ayam_masuk,
            'ayam_mati' => 0,
            'ayam_terjual' => 0,
            'status' => 'berjalan'
        ]);

        return redirect()->back()->with('success', 'Periode berhasil ditambahkan.');
    }

    // =============================
    // UPDATE AYAM MATI
    // =============================
        public function updateMati(Request $request, $id)
    {
        $populasi = Populasi::findOrFail($id);

        if ($populasi->status != 'berjalan') {
            return redirect()->back()->with('error', 'Periode sudah selesai.');
        }

        $request->validate([
            'ayam_mati' => 'required|integer|min:0'
        ]);

        if ($request->ayam_mati > $populasi->ayam_masuk) {
            return redirect()->back()->with('error', 'Ayam mati tidak boleh lebih dari ayam masuk.');
        }

        $populasi->ayam_mati = $request->ayam_mati;
        $populasi->save();

        return redirect()->route('populasi.index')
            ->with('success', 'Data ayam mati berhasil diperbarui.');
    }

    // =============================
    // SELESAIKAN PERIODE (PANEN)
    // =============================
    public function selesaikan(Request $request, $id)
    {
        $populasi = Populasi::findOrFail($id);

        $request->validate([
            'tanggal_panen' => 'required|date',
            'total_pembayaran' => 'required|numeric|min:0',
        ]);

        // Hitung otomatis ayam terjual
        $ayamTerjual = $populasi->ayam_masuk - $populasi->ayam_mati;

        // Update data populasi
        $populasi->update([
            'tanggal_panen' => $request->tanggal_panen,
            'total_pembayaran' => $request->total_pembayaran,
            'ayam_terjual' => $ayamTerjual,
            'status' => 'selesai'
        ]);

        // Otomatis buat transaksi pemasukan
        Transaksi::create([
            'jenis' => 'pemasukan',
            'jumlah' => $request->total_pembayaran,
            'tanggal' => $request->tanggal_panen,
            'keterangan' => 'Pembayaran hasil panen ' . $populasi->periode
        ]);

        return redirect()->route('populasi.index')
        ->with('success', 'Periode berhasil diselesaikan & pemasukan tercatat otomatis.');
    }
}