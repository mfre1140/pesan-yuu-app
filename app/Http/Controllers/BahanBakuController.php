<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bahanBakus = BahanBaku::orderBy('kode_bahan_baku', 'asc')->get();

        $lowStock = $bahanBakus->where('jumlah', '<', 50);
        if ($lowStock->count() > 0) {
            $names = $lowStock->pluck('nama_bahan_baku')->join(', ');
            session()->flash('warning', 'Stok bahan baku rendah: ' . $names);
        }

        return view('bahanbaku.index', compact('bahanBakus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bahanbaku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_bahan_baku' => 'required|string|max:10|unique:bahan_baku,kode_bahan_baku',
            'nama_bahan_baku' => 'required|string|max:50',
            'jumlah' => 'required|integer|min:0',
            'tanggal_restock' => 'nullable|date',
        ]);

        BahanBaku::create($request->all());

        return redirect()->route('bahanbaku.index')->with('success', 'Bahan Baku berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(BahanBaku $bahanbaku)
    {
        return view('bahanbaku.show', compact('bahanbaku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BahanBaku $bahanbaku)
    {
        return view('bahanbaku.edit', compact('bahanbaku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BahanBaku $bahanbaku)
    {
        $request->validate([
            'nama_bahan_baku' => 'required|string|max:50',
            'jumlah' => 'required|integer|min:0',
            'tanggal_restock' => 'nullable|date',
        ]);

        $bahanbaku->update($request->only(['nama_bahan_baku', 'jumlah', 'tanggal_restock'])); // Don't allow changing kode_bahan_baku

        return redirect()->route('bahanbaku.index')->with('success', 'Bahan Baku berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BahanBaku $bahanbaku)
    {
        $bahanbaku->delete();

        return redirect()->route('bahanbaku.index')->with('success', 'Bahan Baku berhasil dihapus');
    }
}
