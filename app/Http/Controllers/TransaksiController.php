<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksis = Transaksi::latest()->get(); // ambil semua transaksi
        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('transaksi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
        'tanggal' => 'required|date',
        'jenis' => 'required|in:pemasukan,pengeluaran',
        'jumlah' => 'required|numeric|min:0',
        'keterangan' => 'required|string'
    ]);

    Transaksi::create([
        'tanggal' => $validated['tanggal'],
        'jenis' => strtolower($validated['jenis']), // pastikan huruf kecil
        'jumlah' => $validated['jumlah'],
        'keterangan' => $validated['keterangan'],
    ]);

    return redirect()->route('transaksi.index')
        ->with('success', 'Transaksi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        //
    }
}
