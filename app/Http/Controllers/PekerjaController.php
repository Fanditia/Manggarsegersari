<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePekerjaRequest;
use App\Http\Requests\StorePekerjaRequest;
use App\Models\Pekerja;
use Illuminate\Http\Request;

class PekerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pekerja = Pekerja::query()
        ->when($request->q, fn ($q, $k) => $q->where('nama', 'like', "%{$k}%"))
        ->when($request->divisi, fn ($q, $d) => $q->where('divisi', $d))
        ->orderBy('nama')
        ->paginate(10)
        ->withQueryString();

    return view('pekerja.index', compact('pekerja'));
    }

    public function store(StorePekerjaRequest $request)
{
    Pekerja::create($request->validated());
    return redirect()->route('pekerja.index')->with('success', 'Pekerja berhasil ditambahkan');
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pekerja.create');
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
    public function edit(Pekerja $pekerja)
    {
        return view('pekerja.edit', compact('pekerja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePekerjaRequest $request, Pekerja $pekerja)
    {
        $pekerja->update($request->validated());
        return redirect()->route('pekerja.index')->with('success', 'Data pekerja diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pekerja $pekerja)
    {
        if ($pekerja->outputPekerja()->exists()) {
        return back()->withErrors(['hapus' => 'Pekerja ini sudah punya catatan output dan tidak dapat dihapus. Ubah statusnya menjadi nonaktif.']);
    }

        $pekerja->delete();
        return redirect()->route('pekerja.index')->with('success', 'Pekerja dihapus');
    }

    public function apiIndex()
    {
        return response()->json(Pekerja::all());
    }

}
