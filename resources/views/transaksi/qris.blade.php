@extends('layouts.legacy')

@section('title', 'Pembayaran QRIS')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Pembayaran QRIS</h1>

    <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <h2 class="text-xl font-semibold mb-4">Scan QRIS untuk Pembayaran</h2>
        <p class="mb-4">Total Pembayaran: Rp. {{ number_format($totalHarga, 0, ',', '.') }}</p>
        <img src="https://via.placeholder.com/200x200?text=QRIS+Barcode" alt="QRIS Barcode" class="mx-auto mb-4" style="width: 200px; height: 200px;">
        <p class="text-sm text-gray-600 mb-4">Tunjukkan barcode ini ke aplikasi pembayaran QRIS Anda</p>
        <form method="POST" action="{{ route('transaksi.confirm-qris', $transaksi->no_nota) }}">
            @csrf
            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Konfirmasi Pembayaran Berhasil</button>
        </form>
    </div>
@endsection
