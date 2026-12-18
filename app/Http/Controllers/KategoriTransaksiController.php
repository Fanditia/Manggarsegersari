<?php

namespace App\Http\Controllers;

use App\Models\KategoriTransaksi;
use App\Http\Requests\StoreKategoriTransaksiRequest;
use App\Http\Requests\UpdateKategoriTransaksiRequest;
use Illuminate\Http\Request;

class KategoriTransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori_transaksi = KategoriTransaksi::latest()->paginate(10);
        return view('kategori_transaksi.index', compact('kategori_transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kategori_transaksi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKategoriTransaksiRequest $request)
    {
        KategoriTransaksi::create($request->validated());
        return redirect()->route('kategori_transaksi.index')->with('success', 'KategoriTransaksi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriTransaksi $kategori_transaksi)
    {
        return view('kategori_transaksi.edit', compact('kategori_transaksi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKategoriTransaksiRequest $request, KategoriTransaksi $kategori_transaksi)
    {
        $kategori_transaksi->update($request->validated());
        return redirect()->route('kategori_transaksi.index')->with('success', 'KategoriTransaksi berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriTransaksi $kategori_transaksi)
    {
        $kategori_transaksi->delete();
        return redirect()->route('kategori_transaksi.index')->with('success', 'KategoriTransaksi dihapus');
    }

    public function apiIndex()
    {
        return response()->json(KategoriTransaksi::all());
    }
}
