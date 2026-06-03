<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Populasi;
use App\Models\Periode;

class TransaksiController extends Controller
{
    // =============================
    // LIST
    // =============================
    public function index()
    {
        $transaksis = Transaksi::orderBy('tanggal', 'desc')->get();
        
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $periode = \App\Models\Periode::where('status', 'aktif')->first();

        return view('transaksi.create', compact('periode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required',
            'jenis' => 'required',
            'jumlah' => 'required',
            'keterangan' => 'required',
            'periode_id' => 'required'
        ]);

        Transaksi::firstOrCreate(
            [
                'tanggal' => $request->tanggal,
                'jenis' => $request->jenis,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'periode_id' => $request->periode_id
            ],
            [
                'tanggal' => $request->tanggal,
                'jenis' => $request->jenis,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'periode_id' => $request->periode_id
            ]
        );

        return response()->json([
            'message' => 'success'
        ]);
    }
}
