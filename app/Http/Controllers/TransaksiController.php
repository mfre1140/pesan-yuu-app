<?php

namespace App\Http\Controllers;

use App\Models\NotaPemesanan;
use App\Models\StrukTransaksi;
use App\Models\LaporanKeuangan;
use App\Models\Meja;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesanans = NotaPemesanan::where('status_pembayaran', 'Belum Dibayar')->with('detailOrders.menu')->get();
        return view('transaksi.index', compact('pesanans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(NotaPemesanan $transaksi)
    {
        $totalHarga = $transaksi->detailOrders->sum(function ($detail) {
            return $detail->jumlah * $detail->harga_satuan;
        });
        return view('transaksi.edit', compact('transaksi', 'totalHarga'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NotaPemesanan $transaksi)
    {
        $transaksi->load('detailOrders.menu');
        $request->validate([
            'metode_pembayaran' => 'required|in:Cash,QRIS',
            'uang_dibayar' => 'nullable|integer|min:0|required_if:metode_pembayaran,Cash',
        ]);

        $totalHarga = $transaksi->detailOrders->sum(function ($detail) {
            return $detail->jumlah * $detail->harga_satuan;
        });

        $kembalian = 0;
        if ($request->metode_pembayaran == 'Cash') {
            $kembalian = $request->uang_dibayar - $totalHarga;

            if ($request->uang_dibayar < $totalHarga) {
                return back()->withErrors(['uang_dibayar' => 'Uang yang dibayar kurang dari total harga. Total: Rp' . number_format($totalHarga, 0, ',', '.') . ', Dibayar: Rp' . number_format($request->uang_dibayar, 0, ',', '.')]);
            }

            $struk = StrukTransaksi::create([
                'no_nota' => $transaksi->no_nota,
                'total_harga' => $totalHarga,
                'metode_pembayaran' => 'Cash',
                'uang_dibayar' => $request->uang_dibayar,
                'kembalian' => $kembalian,
                'tanggal_transaksi' => now(),
                'pegawai' => auth()->user()->name,
            ]);

            // Buat entri Laporan Keuangan
            LaporanKeuangan::create([
                'tanggal' => now()->toDateString(),
                'jenis' => 'Pemasukan',
                'jumlah' => $totalHarga,
                'keterangan' => 'Pembayaran pesanan ' . $transaksi->no_nota,
                'kategori' => 'Penjualan',
            ]);

            $transaksi->status_pembayaran = 'Dibayar';
            $transaksi->save();

            // Update meja status to Tersedia
            Meja::where('no_meja', $transaksi->no_meja)->update(['status' => 'Tersedia']);

            return view('transaksi.receipt', compact('transaksi', 'totalHarga', 'kembalian', 'struk'));
        } elseif ($request->metode_pembayaran == 'QRIS') {
            // Create StrukTransaksi
            StrukTransaksi::create([
                'no_nota' => $transaksi->no_nota,
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $request->metode_pembayaran,
                'uang_dibayar' => $request->uang_dibayar,
                'kembalian' => 0,
                'tanggal_transaksi' => now(),
                'pegawai' => auth()->user()->name ?? 'Admin',
            ]);

            // Update NotaPemesanan status to Dibayar
            $transaksi->update(['status_pembayaran' => 'Dibayar']);

            // Update meja status to Tersedia
            Meja::where('no_meja', $transaksi->no_meja)->update(['status' => 'Tersedia']);

            // Add to LaporanKeuangan as Pemasukan
            LaporanKeuangan::create([
                'tanggal' => now()->toDateString(),
                'jenis' => 'Pemasukan',
                'jumlah' => $totalHarga,
                'keterangan' => 'Pembayaran pesanan ' . $transaksi->no_nota,
                'kategori' => 'Penjualan',
            ]);

            return view('transaksi.qris', compact('transaksi', 'totalHarga'));
        }
    }

    /**
     * Confirm QRIS payment and show receipt
     */
    public function confirmQris($id)
    {
        $transaksi = NotaPemesanan::with('detailOrders.menu')->findOrFail($id);
        $struk = StrukTransaksi::where('no_nota', $id)->firstOrFail();
        $totalHarga = $transaksi->detailOrders->sum(fn($detail) => $detail->jumlah * $detail->harga_satuan);
        $kembalian = 0;
        return view('transaksi.receipt', compact('transaksi', 'totalHarga', 'kembalian', 'struk'));
    }

}
