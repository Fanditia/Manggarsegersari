<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePekerjaRequest;
use App\Models\Pekerja;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;

class PekerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pekerja = Pekerja::latest()->paginate(10);
        return view('pekerja.index', compact('pekerja'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pekerja.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePekerjaRequest $request)
    {
        Pekerja::creat($request->validated());
        return redirect()->route('pekerja.index')->with('success', 'Pekerja berhasil ditambah');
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
    public function update(StorePekerjaRequest $request, Pekerja $pekerja)
    {
        $pekerja->update($request->validated());
        return redirect()->route('pekerja.index')->with('success', 'Data pekerja diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pekerja $pekerja)
    {
        $pekerja->delete();
        return redirect()->route('pekerja.index')->with('success', 'Pekerja dihapus');
    }
}
