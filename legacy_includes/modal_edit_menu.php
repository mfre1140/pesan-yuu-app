<div id="editMenuModal" class="modal hidden">
    <div class="modal-content">
        <h2 class="text-2xl font-bold mb-4 text-center">Edit Menu</h2>
        <form id="editMenuForm">
            <input type="hidden" name="original_kode_menu" id="edit_original_kode_menu">
            <div class="mb-4 text-center">
            </div>
            <div class="mb-4">
                <label for="edit_kode_menu_display" class="block text-gray-700 text-sm font-bold mb-2">Kode Menu:</label>
                <input type="text" id="edit_kode_menu_display" class="w-full p-2 border rounded-md bg-gray-200" readonly>
            </div>
            <div class="mb-4">
                <label for="edit_nama_menu" class="block text-gray-700 text-sm font-bold mb-2">Nama Menu:</label>
                <input type="text" name="nama_menu" id="edit_nama_menu" placeholder="Nama Menu" class="w-full p-2 border rounded-md" required>
            </div>
            <div class="mb-4">
                <label for="edit_kategori" class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
                <select name="kategori" id="edit_kategori" class="w-full p-2 border rounded-md" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Makanan Berat">Makanan Berat</option>
                    <option value="Makanan Ringan">Makanan Ringan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="edit_harga" class="block text-gray-700 text-sm font-bold mb-2">Harga:</label>
                <input type="number" name="harga" id="edit_harga" placeholder="Harga" class="w-full p-2 border rounded-md" min="0" required>
            </div>
            <div class="mb-4">
                <label for="edit_stok" class="block text-gray-700 text-sm font-bold mb-2">Stok:</label>
                <input type="number" name="stok" id="edit_stok" placeholder="Stok" class="w-full p-2 border rounded-md" min="0" required>
            </div>
            <div class="mb-4">
                <label for="edit_bahan_baku" class="block text-gray-700 text-sm font-bold mb-2">Bahan Baku (Opsional):</label>
                <select name="bahan_baku" id="edit_bahan_baku" class="w-full p-2 border rounded-md">
                    <option value="">Pilih Bahan Baku</option>
                </select>
            </div>
            <div class="flex justify-around mt-6">
                <button type="submit" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    &#10003;
                </button>
                <button type="button" onclick="openDeleteMenuModal(document.getElementById('edit_original_kode_menu').value, document.getElementById('edit_nama_menu').value); closeModal('editMenuModal');" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>