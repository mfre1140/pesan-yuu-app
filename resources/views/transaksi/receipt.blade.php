@extends('layouts.legacy')

@section('title', 'Struk Pembayaran')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Struk Pembayaran</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold mb-4">Detail Pembayaran</h2>
        <p><strong>No Nota:</strong> {{ $struk->no_nota }}</p>
        <p><strong>Nama Pelanggan:</strong> {{ $transaksi->nama_pelanggan }}</p>
        <p><strong>Total Harga:</strong> Rp. {{ number_format($totalHarga, 0, ',', '.') }}</p>
        <p><strong>Metode Pembayaran:</strong> {{ $struk->metode_pembayaran }}</p>
        <p><strong>Uang Dibayar:</strong> Rp. {{ number_format($struk->uang_dibayar ?? 0, 0, ',', '.') }}</p>
        <p><strong>Kembalian:</strong> Rp. {{ number_format($kembalian, 0, ',', '.') }}</p>
        <p><strong>Tanggal Transaksi:</strong> {{ $struk->tanggal_transaksi }}</p>
        <p><strong>Pegawai:</strong> {{ $struk->pegawai }}</p>

        <h3 class="text-lg font-semibold mt-4 mb-2">Item Pesanan</h3>
        <ul class="list-disc list-inside">
            @foreach($transaksi->detailOrders as $detail)
                <li>{{ $detail->menu->nama_menu }} x {{ $detail->jumlah }} = Rp. {{ number_format($detail->jumlah * $detail->harga_satuan, 0, ',', '.') }}</li>
            @endforeach
        </ul>

        <div class="mt-6">
            <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-4">Cetak Struk</button>
            <a href="{{ route('pesanan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Kembali</a>
        </div>
    </div>
@endsection
