@extends('layouts.legacy')

@section('title', 'Pembayaran Pesanan')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Pembayaran Pesanan {{ $transaksi->no_nota }}</h1>

    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h2 class="text-xl font-semibold mb-4">Detail Pesanan</h2>
        <p><strong>Nama Pelanggan:</strong> {{ $transaksi->nama_pelanggan }}</p>
        <p><strong>No Meja:</strong> {{ $transaksi->no_meja }}</p>
        <p><strong>Total Harga:</strong> Rp. {{ number_format($totalHarga, 0, ',', '.') }}</p>

        <h3 class="text-lg font-semibold mt-4 mb-2">Item Pesanan</h3>
        <ul class="list-disc list-inside">
            @foreach($transaksi->detailOrders as $detail)
                <li>{{ $detail->menu->nama_menu }} x {{ $detail->jumlah }} = Rp. {{ number_format($detail->jumlah * $detail->harga_satuan, 0, ',', '.') }}</li>
            @endforeach
        </ul>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="{{ route('transaksi.update', $transaksi) }}" method="POST" id="paymentForm">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode_pembayaran" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                    <option value="Cash" {{ old('metode_pembayaran', 'Cash') == 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="QRIS" {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                </select>
                @error('metode_pembayaran')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4" id="cashInput" style="display: {{ old('metode_pembayaran', 'Cash') == 'Cash' ? 'block' : 'none' }};">
                <label for="uang_dibayar" class="block text-sm font-medium text-gray-700">Uang Dibayar</label>
                <input type="number" name="uang_dibayar" id="uang_dibayar" value="{{ old('uang_dibayar') }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                @error('uang_dibayar')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end">
                <a href="{{ route('pesanan.index') }}" class="mr-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</a>
                <button type="submit" class="bg-accent-gold hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Bayar</button>
            </div>
        </form>
    </div>

    <script>
        function updateCashInputVisibility() {
            var cashInput = document.getElementById('cashInput');
            cashInput.style.display = document.getElementById('metode_pembayaran').value === 'Cash' ? 'block' : 'none';
        }

        document.getElementById('metode_pembayaran').addEventListener('change', updateCashInputVisibility);
        updateCashInputVisibility();

        document.getElementById('uang_dibayar').addEventListener('input', function() {
            var total = {{ $totalHarga }};
            var bayar = parseInt(this.value) || 0;
            var kembalian = bayar - total;
            document.getElementById('kembalian').textContent = 'Kembalian: Rp. ' + kembalian.toLocaleString('id-ID');
        });
    </script>
@endsection
