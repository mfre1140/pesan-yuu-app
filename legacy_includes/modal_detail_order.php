<div id="detailOrderModal" class="modal hidden">
    <div class="modal-content relative bg-white p-6 rounded-lg shadow-xl w-11/12 max-w-md">
        <button onclick="closeModal('detailOrderModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-2xl font-bold">
            &times;
        </button>
        <h2 class="text-2xl font-bold mb-4 text-accent-gold text-center">Order Pesanan</h2>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nomor Nota:</label>
            <input type="text" id="detail_order_no_nota" class="w-full p-2 border rounded-md bg-gray-100" readonly>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Pelanggan:</label>
            <input type="text" id="detail_order_pelanggan" class="w-full p-2 border rounded-md bg-gray-100" readonly>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Meja:</label>
            <input type="text" id="detail_order_meja" class="w-full p-2 border rounded-md bg-gray-100" readonly>
        </div>

        <h3 class="font-bold text-lg mt-6 mb-3">Daftar Pesanan:</h3>
        <div id="detail_order_items" class="max-h-60 overflow-y-auto border p-2 rounded-md bg-gray-50">
            <p class="text-gray-500 text-center">Memuat detail pesanan...</p>
        </div>

        <div class="mt-6 text-right">
            <label class="block text-gray-700 text-sm font-bold mb-2">Total Pembayaran:</label>
            <input type="text" id="detail_order_total_bayar" class="w-full p-2 border rounded-md bg-gray-100 text-right font-bold text-lg" readonly>
        </div>

        <div class="flex justify-end mt-4">
            <button onclick="closeModal('detailOrderModal')" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                X
            </button>
        </div>
    </div>
</div>