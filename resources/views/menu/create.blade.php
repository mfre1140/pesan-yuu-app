@extends('layouts.legacy')

@section('title', 'Tambah Menu')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Tambah Menu</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="{{ route('menu.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="kode_menu" class="block text-sm font-medium text-gray-700">Kode Menu</label>
                <input type="text" name="kode_menu" id="kode_menu" value="{{ old('kode_menu') }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('kode_menu')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="nama_menu" class="block text-sm font-medium text-gray-700">Nama Menu</label>
                <input type="text" name="nama_menu" id="nama_menu" value="{{ old('nama_menu') }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('nama_menu')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="kategori" id="kategori" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Makanan Berat" {{ old('kategori') == 'Makanan Berat' ? 'selected' : '' }}>Makanan Berat</option>
                    <option value="Makanan Ringan" {{ old('kategori') == 'Makanan Ringan' ? 'selected' : '' }}>Makanan Ringan</option>
                    <option value="Minuman" {{ old('kategori') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                </select>
                @error('kategori')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="harga" class="block text-sm font-medium text-gray-700">Harga</label>
                <input type="number" name="harga" id="harga" value="{{ old('harga') }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('harga')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="stok" class="block text-sm font-medium text-gray-700">Stok</label>
                <input type="number" name="stok" id="stok" value="{{ old('stok', 0) }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('stok')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Bahan Baku</label>
                <div id="bahan-baku-container">
                </div>
                <button type="button" id="add-bahan-baku" class="mt-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Tambah Bahan Baku</button>
            </div>
            <div class="flex items-center justify-end">
                <a href="{{ route('menu.index') }}" class="mr-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                <button type="submit" class="bg-accent-gold hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Simpan</button>
            </div>
        </form>
    </div>
    <script>
    let bahanBakuIndex = 0;
    const bahanBakus = @json($bahanBakus ?? []);
    function addBahanBakuRow(bahanBakuId = '', jumlah = '') {
        const container = document.getElementById('bahan-baku-container');
        const row = document.createElement('div');
        row.className = 'flex items-center mb-2';
        row.innerHTML = `
            <select name="bahan_baku[${bahanBakuIndex}][id]" class="mr-2 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                <option value="">Pilih Bahan Baku</option>
                ${bahanBakus.map(bb => `<option value="${bb.kode_bahan_baku}" ${bb.kode_bahan_baku === bahanBakuId ? 'selected' : ''}>${bb.nama_bahan_baku}</option>`).join('')}
            </select>
            <input type="number" name="bahan_baku[${bahanBakuIndex}][jumlah]" value="${jumlah}" placeholder="Jumlah" class="mr-2 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required min="1">
            <button type="button" onclick="this.parentElement.remove()" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">Hapus</button>
        `;
        container.appendChild(row);
        bahanBakuIndex++;
    }
    document.getElementById('add-bahan-baku').addEventListener('click', () => addBahanBakuRow());
    </script>
@endsection
