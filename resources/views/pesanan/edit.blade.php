@extends('layouts.legacy')

@section('title', 'Edit Pesanan')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Edit Pesanan</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="{{ route('pesanan.update', $pesanan) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="nama_pelanggan" class="block text-sm font-medium text-gray-700">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan" value="{{ $pesanan->nama_pelanggan }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('nama_pelanggan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="no_meja" class="block text-sm font-medium text-gray-700">No Meja</label>
                <input type="number" name="no_meja" id="no_meja" value="{{ $pesanan->no_meja }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('no_meja')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="status_pembayaran" class="block text-sm font-medium text-gray-700">Status Pembayaran</label>
                <select name="status_pembayaran" id="status_pembayaran" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                    <option value="Belum Dibayar" {{ $pesanan->status_pembayaran == 'Belum Dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="Dibayar" {{ $pesanan->status_pembayaran == 'Dibayar' ? 'selected' : '' }}>Dibayar</option>
                </select>
                @error('status_pembayaran')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end">
                <a href="{{ route('pesanan.index') }}" class="mr-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                <button type="submit" class="bg-accent-gold hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Update Pesanan</button>
            </div>
        </form>
    </div>
@endsection
