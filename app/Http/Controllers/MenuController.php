<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::orderBy('kode_menu', 'asc')->get();

        $lowStock = $menus->where('stok', '<', 10);
        if ($lowStock->count() > 0) {
            $names = $lowStock->pluck('nama_menu')->join(', ');
            session()->flash('warning', 'Stok menu rendah: ' . $names);
        }

        return view('menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bahanBakus = \App\Models\BahanBaku::all();
        return view('menu.create', compact('bahanBakus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_menu' => 'required|string|max:3|unique:menu,kode_menu',
            'nama_menu' => 'required|string|max:20',
            'kategori' => 'required|string|max:15',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Menu::create($request->all());

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        return view('menu.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        $bahanBakus = \App\Models\BahanBaku::all();
        $menu->load('menuBahan');
        return view('menu.edit', compact('menu', 'bahanBakus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:20',
            'kategori' => 'required|string|max:15',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $menu->update($request->except('kode_menu')); // Don't allow changing kode_menu

        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        // Note: Legacy had cascade delete for detail_order, but for now simple delete
        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus');
    }
}
