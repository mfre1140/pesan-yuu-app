@extends('layouts.legacy')

@section('title', 'Edit Meja')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Edit Meja</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="{{ route('meja.update', $meja) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="kode_meja" class="block text-sm font-medium text-gray-700">Kode Meja</label>
                <input type="text" name="kode_meja" id="kode_meja" value="{{ $meja->kode_meja }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" readonly>
            </div>
            <div class="mb-4">
                <label for="kapasitas" class="block text-sm font-medium text-gray-700">Kapasitas</label>
                <input type="number" name="kapasitas" id="kapasitas" value="{{ $meja->kapasitas }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('kapasitas')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                    <option value="Tersedia" {{ $meja->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Terisi" {{ $meja->status == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                </select>
                @error('status')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center justify-end">
                <a href="{{ route('meja.index') }}" class="mr-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                <button type="submit" class="bg-accent-gold hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Update</button>
            </div>
        </form>
    </div>
@endsection
