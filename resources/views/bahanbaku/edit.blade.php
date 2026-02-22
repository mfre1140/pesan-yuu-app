@extends('layouts.legacy')

@section('title', 'Edit Bahan Baku')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Edit Bahan Baku</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="{{ route('bahanbaku.update', $bahanbaku) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="kode_bahan_baku" class="block text-sm font-medium text-gray-700">Kode Bahan Baku</label>
                <input type="text" name="kode_bahan_baku" id="kode_bahan_baku" value="{{ $bahanbaku->kode_bahan_baku }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" readonly>
            </div>
            <div class="mb-4">
                <label for="nama_bahan_baku" class="block text-sm font-medium text-gray-700">Nama Bahan Baku</label>
                <input type="text" name="nama_bahan_baku" id="nama_bahan_baku" value="{{ $bahanbaku->nama_bahan_baku }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('nama_bahan_baku')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" value="{{ $bahanbaku->jumlah }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('jumlah')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="tanggal_restock" class="block text-sm font-medium text-gray-700">Tanggal Restock</label>
                <input type="date" name="tanggal_restock" id="tanggal_restock" value="{{ $bahanbaku->tanggal_restock }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                @error('tanggal_restock')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center justify-end">
                <a href="{{ route('bahanbaku.index') }}" class="mr-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                <button type="submit" class="bg-accent-gold hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Update</button>
            </div>
        </form>
    </div>
@endsection
