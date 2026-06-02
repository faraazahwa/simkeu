<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Populasi;
use App\Models\Transaksi;
use App\Models\Periode;

class PopulasiController extends Controller
{
    // =============================
    // TAMPIL DATA
    // =============================
    public function index()
    {
        $data = Populasi::with('periode')->orderBy('created_at', 'asc')->get();

        // untuk chart (biar ga error)
        $labels = $data->map(fn($item) => $item->periode->periode ?? '-')->toArray();
        $ayamMasuk = $data->pluck('ayam_masuk')->toArray();
        $ayamMati = $data->pluck('ayam_mati')->toArray();
        $ayamTerjual = $data->pluck('ayam_terjual')->toArray();

        return view('populasi.index', compact(
            'data',
            'labels',
            'ayamMasuk',
            'ayamMati',
            'ayamTerjual'
        ));
    }

    // =============================
    // TAMBAH PERIODE
    // =============================
    public function store(Request $request)
    {
        $request->validate([
            'periode' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'ayam_masuk' => 'required|numeric',
        ]);

        // =============================
        // CEK DUPLIKAT DULU
        // =============================
        $periodeLama = Periode::where('periode', $request->periode)->first();

        if ($periodeLama) {
            return response()->json([
                'success' => true,
                'message' => 'Periode sudah ada'
            ]);
        }

        // =============================
        // CEK PERIODE AKTIF
        // =============================
        $periodeAktif = Periode::where('status', 'aktif')->first();

        if ($periodeAktif) {
            return response()->json([
                'success' => false,
                'message' => 'Masih ada periode aktif, selesaikan dulu!'
            ], 400);
        }

        DB::beginTransaction();

        try {

            $periode = Periode::create([
                'client_id' => uniqid(),
                'periode' => $request->periode,
                'tanggal_mulai' => $request->tanggal_mulai,
                'status' => 'aktif'
            ]);

            Periode::where('id', '!=', $periode->id)
                ->where('status', 'aktif')
                ->update([
                    'status' => 'selesai',
                    'tanggal_selesai' => now()
                ]);

            Populasi::updateOrCreate(
                ['periode_id' => $periode->id],
                [
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'ayam_masuk' => $request->ayam_masuk,
                    'ayam_mati' => $request->ayam_mati ?? 0,
                    'status' => 'aktif'
                ]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Periode berhasil ditambahkan'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // =================
    // UPDATE AYAM MATI
    // =================
    public function updateMati(Request $request, $id)
    {
        $populasi = Populasi::findOrFail($id);

        if ($populasi->status != 'aktif') {
            return response()->json([
                'success' => false,
                'message' => 'Periode sudah selesai.'
            ], 422);
        }

        $request->validate([
            'ayam_mati' => 'required|integer|min:0'
        ]);

        if ($request->ayam_mati > $populasi->ayam_masuk) {
            return response()->json([
                'success' => false,
                'message' => 'Ayam mati tidak boleh lebih dari ayam masuk.'
            ], 422);
        }

        $populasi->update([
            'ayam_mati' => $request->ayam_mati
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data ayam mati berhasil diperbarui.'
        ]);
    }

    // =============================
    // SELESAIKAN PERIODE
    // =============================
    public function selesaikan(Request $request, $id)
    {
        $populasi = Populasi::findOrFail($id);

        if ($populasi->status != 'aktif') {
            return back()->with('error', 'Periode sudah selesai.');
        }

        $request->validate([
            'tanggal_panen' => 'required|date',
            'total_pembayaran' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $populasi) {

            $ayamTerjual = $populasi->ayam_masuk - $populasi->ayam_mati;

            $populasi->update([
                'tanggal_panen' => $request->tanggal_panen,
                'total_pembayaran' => $request->total_pembayaran,
                'ayam_terjual' => $ayamTerjual,
                'status' => 'selesai'
            ]);

            $periode = Periode::find($populasi->periode_id);

            if ($periode) {
                $periode->update([
                    'tanggal_selesai' => $request->tanggal_panen,
                    'status' => 'selesai'
                ]);
            }

            Transaksi::updateOrCreate(
                [
                    'periode_id' => $periode?->id,
                    'jenis' => 'pemasukan'
                ],
                [
                    'tanggal' => $request->tanggal_panen,
                    'jumlah' => $request->total_pembayaran,
                    'keterangan' => 'Panen ' . ($periode?->periode ?? '')
                ]
            );
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Periode selesai & pemasukan tercatat.'
            ]);
        }

        return redirect()->route('populasi.index')
            ->with('success', 'Periode selesai & pemasukan tercatat.');
    }
}