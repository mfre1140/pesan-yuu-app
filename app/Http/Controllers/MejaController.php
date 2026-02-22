<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Http\Request;

class MejaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mejas = Meja::orderBy('kode_meja', 'asc')->get();
        return view('meja.index', compact('mejas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('meja.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_meja' => 'required|string|max:3|unique:meja,kode_meja',
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|in:Tersedia,Terisi',
        ]);

        Meja::create($request->all());

        return redirect()->route('meja.index')->with('success', 'Meja berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Meja $meja)
    {
        return view('meja.show', compact('meja'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meja $meja)
    {
        return view('meja.edit', compact('meja'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meja $meja)
    {
        $request->validate([
            'kapasitas' => 'required|integer|min:1',
            'status' => 'required|in:Tersedia,Terisi',
        ]);

        $meja->update($request->only(['kapasitas', 'status'])); // Don't allow changing kode_meja

        return redirect()->route('meja.index')->with('success', 'Meja berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meja $meja)
    {
        $meja->delete();

        return redirect()->route('meja.index')->with('success', 'Meja berhasil dihapus');
    }
}
