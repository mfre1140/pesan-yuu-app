<?php

namespace App\Http\Controllers;

use App\Models\NotaPemesanan;
use App\Models\DetailOrder;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesanans = NotaPemesanan::with('detailOrders.menu')->orderBy('tanggal', 'desc')->get();
        return view('pesanan.index', compact('pesanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Menu::all();
        return view('pesanan.create', compact('menus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:50',
            'no_meja' => 'required|integer',
            'items' => 'required|array|min:1',
            'items.*.kode_menu' => 'required|string|exists:menu,kode_menu',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        // Generate no_nota unique
        $no_nota = 'ORD' . strtoupper(Str::random(7));

        $total_harga = 0;
        foreach ($request->items as $item) {
            $menu = Menu::find($item['kode_menu']);
            $subtotal = $menu->harga * $item['jumlah'];
            $total_harga += $subtotal;
        }

        NotaPemesanan::create([
            'no_nota' => $no_nota,
            'tanggal' => now()->toDateString(),
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_meja' => $request->no_meja,
            'total_harga' => $total_harga,
            'status_pembayaran' => 'Belum Dibayar',
        ]);

        foreach ($request->items as $item) {
            $menu = Menu::find($item['kode_menu']);
            DetailOrder::create([
                'no_nota' => $no_nota,
                'kode_menu' => $item['kode_menu'],
                'jumlah' => $item['jumlah'],
                'harga_satuan' => $menu->harga,
                'subtotal' => $menu->harga * $item['jumlah'],
            ]);
        }

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(NotaPemesanan $pesanan)
    {
        $pesanan->load('detailOrders.menu');
        return view('pesanan.show', compact('pesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NotaPemesanan $pesanan)
    {
        $menus = Menu::all();
        $pesanan->load('detailOrders');
        return view('pesanan.edit', compact('pesanan', 'menus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NotaPemesanan $pesanan)
    {
        // For simplicity, update basic fields, but detail editing is complex
        $request->validate([
            'nama_pelanggan' => 'required|string|max:50',
            'no_meja' => 'required|integer',
            'status_pembayaran' => 'required|in:Belum Dibayar,Dibayar',
        ]);

        $pesanan->update($request->only(['nama_pelanggan', 'no_meja', 'status_pembayaran']));

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NotaPemesanan $pesanan)
    {
        $pesanan->delete(); // Cascade will delete detail_orders

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus');
    }
}
