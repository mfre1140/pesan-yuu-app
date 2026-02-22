@extends('layouts.legacy')

@section('title', 'Detail Pesanan')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Detail Pesanan</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="mb-4">
            <strong>No Nota:</strong> {{ $pesanan->no_nota }}
        </div>
        <div class="mb-4">
            <strong>Tanggal:</strong> {{ $pesanan->tanggal }}
        </div>
        <div class="mb-4">
            <strong>Nama Pelanggan:</strong> {{ $pesanan->nama_pelanggan }}
        </div>
        <div class="mb-4">
            <strong>No Meja:</strong> {{ $pesanan->no_meja }}
        </div>
        <div class="mb-4">
            <strong>Status Pembayaran:</strong> {{ $pesanan->status_pembayaran }}
        </div>

        <h2 class="text-xl font-bold mb-4">Detail Item</h2>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Menu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Satuan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($pesanan->detailOrders as $detail)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $detail->menu->nama_menu }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $detail->jumlah }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            <strong>Total Harga:</strong> Rp. {{ number_format($pesanan->total_harga, 0, ',', '.') }}
        </div>

        <div class="flex items-center justify-end mt-6">
            <a href="{{ route('pesanan.index') }}" class="mr-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Kembali</a>
            @if($pesanan->status_pembayaran == 'Belum Dibayar')
                <a href="{{ route('pesanan.edit', $pesanan) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Edit</a>
            @endif
        </div>
    </div>
@endsection
