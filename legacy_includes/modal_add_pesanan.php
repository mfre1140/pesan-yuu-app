<div id="addPesananModal" class="modal hidden">
    <div class="modal-content relative bg-white p-6 rounded-lg shadow-xl w-11/12 max-w-2xl">
        <button onclick="closeModal('addPesananModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-2xl font-bold">
            &times;
        </button>
        <h2 class="text-2xl font-bold mb-4 text-accent-gold text-center">Tambah Pesanan</h2>

        <form id="addPesananForm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="add_pesanan_no_nota" class="block text-gray-700 text-sm font-bold mb-2">Nomor Nota:</label>
                    <input type="text" name="no_nota" id="add_pesanan_no_nota" class="w-full p-2 border rounded-md" placeholder="Contoh: NT001" required>
                </div>
                <div>
                    <label for="add_pesanan_nama_pelanggan" class="block text-gray-700 text-sm font-bold mb-2">Nama Pelanggan:</label>
                    <input type="text" name="nama_pelanggan" id="add_pesanan_nama_pelanggan" class="w-full p-2 border rounded-md" placeholder="Nama Pelanggan" required>
                </div>
                <div>
                    <label for="add_pesanan_no_meja" class="block text-gray-700 text-sm font-bold mb-2">Nomor Meja:</label>
                    <input type="number" name="no_meja" id="add_pesanan_no_meja" class="w-full p-2 border rounded-md" placeholder="Nomor Meja" min="1" required>
                </div>
            </div>

            <h3 class="font-bold text-lg mt-6 mb-3">Pilih Menu:</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 max-h-80 overflow-y-auto p-2 border rounded-md bg-gray-50 mb-6" id="menuSelectionArea">
                <p class="text-gray-500 text-center col-span-3" id="loadingMenuMessage">Memuat daftar menu...</p>
            </div>

            <h3 class="font-bold text-lg mt-6 mb-3">Pesanan Anda:</h3>
            <div id="add_pesanan_items" class="max-h-40 overflow-y-auto border p-2 rounded-md bg-gray-50 mb-6">
                <p class="text-gray-500 text-center" id="emptyOrderMessage">Belum ada pesanan yang dipilih.</p>
            </div>

            <div class="mt-6 text-right">
                <label class="block text-gray-700 text-lg font-bold mb-2">Total Pembayaran:</label>
                <p id="add_pesanan_total_harga" class="text-right font-bold text-2xl text-accent-gold">Rp. 0</p>
                <input type="hidden" name="total_pesanan_value" id="total_pesanan_value" value="0">
            </div>

            <div class="flex justify-around mt-6">
                <button type="submit" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    &#10003;
                </button>
                <button type="button" onclick="openDeletePesananModal(document.getElementById('add_pesanan_no_nota').value, document.getElementById('add_pesanan_nama_pelanggan').value); closeModal('addPesananModal');" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>