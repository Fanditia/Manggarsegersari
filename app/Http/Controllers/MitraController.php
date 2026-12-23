<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use App\Http\Requests\StoreMitraRequest;
use App\Http\Requests\UpdateMitraRequest;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $mitra = Mitra::query()
        ->when($request->q, fn ($q, $k) => $q->where('nama_perusahaan', 'like', "%{$k}%"))
        ->when($request->kelompok === 'pemasok', fn ($q) => $q->where('jenis', '!=', 'buyer'))
        ->when($request->kelompok === 'buyer', fn ($q) => $q->where('jenis', 'buyer'))
        ->orderBy('nama_perusahaan')
        ->paginate(10)
        ->withQueryString();

    return view('mitra.index', compact('mitra'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mitra.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMitraRequest $request)
    {
        Mitra::create($request->validated());
        return redirect()->route('mitra.index')->with('success', 'Mitra berhasil ditambahkan');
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
    public function edit(Mitra $mitra)
    {
        return view('mitra.edit', compact('mitra'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMitraRequest $request, Mitra $mitra)
    {
        $mitra->update($request->validated());
        return redirect()->route('mitra.index')->with('success', 'Mitra berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mitra $mitra)
    {
        $mitra->delete();
        return redirect()->route('mitra.index')->with('success', 'Mitra dihapus');
    }

    public function apiIndex()
    {
        return response()->json(Mitra::all());
    }
}
