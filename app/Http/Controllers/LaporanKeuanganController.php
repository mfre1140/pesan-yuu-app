<?php

namespace App\Http\Controllers;

use App\Models\LaporanKeuangan;
use Illuminate\Http\Request;

class LaporanKeuanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $laporanKeuangans = LaporanKeuangan::when($request->filled('start_date'), fn($q) => $q->where('tanggal', '>=', $request->start_date))
            ->when($request->filled('end_date'), fn($q) => $q->where('tanggal', '<=', $request->end_date))
            ->orderBy('tanggal', 'desc')->get();

        // Calculate totals
        $totalPemasukan = $laporanKeuangans->where('jenis', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = $laporanKeuangans->where('jenis', 'Pengeluaran')->sum('jumlah');
        $totalProfit = $totalPemasukan - $totalPengeluaran;

        return view('laporankeuangan.index', compact('laporanKeuangans', 'totalPemasukan', 'totalPengeluaran', 'totalProfit'));
    }

    /**
     * Export to CSV
     */
    public function exportCsv(Request $request)
    {
        $laporanKeuangans = LaporanKeuangan::when($request->filled('start_date'), fn($q) => $q->where('tanggal', '>=', $request->start_date))
            ->when($request->filled('end_date'), fn($q) => $q->where('tanggal', '<=', $request->end_date))
            ->orderBy('tanggal', 'desc')->get();

        $csv = "Tanggal,Jenis,Jumlah,Keterangan,Kategori\n";
        foreach ($laporanKeuangans as $l) {
            $csv .= '"' . $l->tanggal . '","' . $l->jenis . '","' . $l->jumlah . '","' . str_replace('"', '""', $l->keterangan ?? '') . '","' . $l->kategori . "\"\n";
        }

        return response($csv)->header('Content-Type', 'text/csv; charset=utf-8')->header('Content-Disposition', 'attachment; filename="laporan_keuangan_' . now()->format('Y-m-d') . '.csv"');
    }

    /**
        return view('laporankeuangan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:Pemasukan,Pengeluaran',
            'jumlah' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
            'kategori' => 'nullable|string|max:50',
        ]);

        LaporanKeuangan::create($request->all());

        return redirect()->route('laporankeuangan.index')->with('success', 'Laporan Keuangan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(LaporanKeuangan $laporankeuangan)
    {
        return view('laporankeuangan.show', compact('laporankeuangan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LaporanKeuangan $laporankeuangan)
    {
        return view('laporankeuangan.edit', compact('laporankeuangan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LaporanKeuangan $laporankeuangan)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:Pemasukan,Pengeluaran',
            'jumlah' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
            'kategori' => 'nullable|string|max:50',
        ]);

        $laporankeuangan->update($request->all());

        return redirect()->route('laporankeuangan.index')->with('success', 'Laporan Keuangan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LaporanKeuangan $laporankeuangan)
    {
        $laporankeuangan->delete();

        return redirect()->route('laporankeuangan.index')->with('success', 'Laporan Keuangan berhasil dihapus');
    }
}
