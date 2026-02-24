@extends('layouts.legacy')

@section('title', 'Struk Pembayaran')

@section('content')
    <style>
    @media print {
        .no-print { display: none; }
        aside { display: none; }
        main { margin-left: 0; width: 100%; }
    }
    </style>

    <div class="no-print">
        <h1 class="text-3xl font-bold mb-6">Struk Pembayaran</h1>
    </div>

    <div class="receipt" style="width: 300px; margin: auto; font-family: 'Courier New', monospace; font-size: 12px; text-align: center; border: 1px solid #000; padding: 10px; background: white;">
        <h2 style="margin: 0;">Pesan yUU</h2>
        <p style="margin: 5px 0;">Restaurant Management</p>
        <p style="margin: 5px 0;">-----------------------------</p>
        <p style="margin: 5px 0;">Nota: {{ $struk->no_nota }}</p>
        <p style="margin: 5px 0;">Pelanggan: {{ $transaksi->nama_pelanggan }}</p>
        <p style="margin: 5px 0;">No Meja: {{ $transaksi->no_meja }}</p>
        <p style="margin: 5px 0;">Pembayaran: {{ $struk->metode_pembayaran }}</p>
        <p style="margin: 5px 0;">-----------------------------</p>
        @foreach($transaksi->detailOrders as $detail)
            <p style="margin: 5px 0; text-align: left;">{{ $detail->menu->nama_menu }}<br>x{{ $detail->jumlah }} = Rp{{ number_format($detail->jumlah * $detail->harga_satuan, 0, ',', '.') }}</p>
        @endforeach
        <p style="margin: 5px 0;">-----------------------------</p>
        <p style="margin: 5px 0;">Total: Rp{{ number_format($totalHarga, 0, ',', '.') }}</p>
        <p style="margin: 5px 0;">Bayar: Rp{{ $struk->metode_pembayaran == 'Cash' ? number_format($struk->uang_dibayar, 0, ',', '.') : number_format($totalHarga, 0, ',', '.') }}</p>
        <p style="margin: 5px 0;">Kembali: Rp{{ number_format($kembalian, 0, ',', '.') }}</p>
        <p style="margin: 5px 0;">Tanggal: {{ \Carbon\Carbon::parse($struk->tanggal_transaksi)->format('d/m/Y H:i') }}</p>
        <p style="margin: 5px 0;">Pegawai: {{ $struk->pegawai }}</p>
        <p style="margin: 5px 0;">Terima Kasih</p>
    </div>

    <div class="no-print mt-6 text-center">
        <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-4">Cetak Struk</button>
        <a href="{{ route('pesanan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Kembali</a>
    </div>
@endsection
