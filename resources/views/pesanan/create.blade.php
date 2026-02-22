@extends('layouts.legacy')

@section('title', 'Tambah Pesanan')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Tambah Pesanan</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="{{ route('pesanan.store') }}" method="POST" id="orderForm">
            @csrf
            <div class="mb-4">
                <label for="nama_pelanggan" class="block text-sm font-medium text-gray-700">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                @error('nama_pelanggan')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="no_meja" class="block text-sm font-medium text-gray-700">No Meja</label>
                <select name="no_meja" id="no_meja" class="mt-1 block w-full border-gray-300 focus:border-accent-gold focus:ring-accent-gold rounded-md shadow-sm" required>
                    <option value="">Pilih Meja</option>
                    @foreach($mejas as $meja)
                        <option value="{{ $meja->no_meja }}" {{ old('no_meja') == $meja->no_meja ? 'selected' : '' }}>Meja {{ $meja->no_meja }}</option>
                    @endforeach
                </select>
                @error('no_meja')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Menu Items</label>
                <div id="menuItems" class="space-y-2">
                    <!-- Items will be added here -->
                </div>
                <button type="button" id="addItem" class="mt-2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Tambah Item</button>
            </div>

            <div class="flex items-center justify-end">
                <a href="{{ route('pesanan.index') }}" class="mr-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                <button type="submit" class="bg-accent-gold hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Simpan Pesanan</button>
            </div>
        </form>
    </div>

    <script>
        let itemCount = 0;
        const menus = @json($menus);

        document.getElementById('addItem').addEventListener('click', function() {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'flex items-center space-x-2';
            itemDiv.innerHTML = `
                <select name="items[${itemCount}][kode_menu]" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                    <option value="">Pilih Menu</option>
                    ${menus.map(menu => `<option value="${menu.kode_menu}">${menu.nama_menu} - Rp. ${menu.harga.toLocaleString()}</option>`).join('')}
                </select>
                <input type="number" name="items[${itemCount}][jumlah]" min="1" value="1" class="w-20 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                <button type="button" onclick="this.parentElement.remove()" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded">Hapus</button>
            `;
            document.getElementById('menuItems').appendChild(itemDiv);
            itemCount++;
        });
    </script>
@endsection
