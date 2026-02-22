<div id="addMenuModal" class="modal hidden">
    <div class="modal-content">
        <h2 class="text-2xl font-bold mb-4 text-center">Tambah Menu</h2>
        <form id="addMenuForm">
            <div class="mb-4 text-center">
            </div>
            <div class="mb-4">
                <input type="text" name="kode_menu" placeholder="Kode Menu (misal: M01)" class="w-full p-2 border rounded-md" required>
            </div>
            <div class="mb-4">
                <input type="text" name="nama_menu" placeholder="Nama Menu" class="w-full p-2 border rounded-md" required>
            </div>
            <div class="mb-4">
                <select name="kategori" class="w-full p-2 border rounded-md" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Makanan Berat">Makanan Berat</option>
                    <option value="Makanan Ringan">Makanan Ringan</option>
                    <option value="Minuman">Minuman</option>
                </select>
            </div>
            <div class="mb-4">
                <input type="number" name="harga" placeholder="Harga" class="w-full p-2 border rounded-md" min="0" required>
            </div>
            <div class="mb-4">
                <input type="number" name="stok" placeholder="Stok" class="w-full p-2 border rounded-md" min="0" required>
            </div>
            <div class="mb-4">
                <select name="bahan_baku" class="w-full p-2 border rounded-md">
                    <option value="">Pilih Bahan Baku (Opsional)</option>
                </select>
            </div>
            <div class="flex justify-around mt-6">
                <button type="submit" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    &#10003; </button>
                <button type="button" onclick="closeModal('addMenuModal')" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    X
                </button>
            </div>
        </form>
    </div>
</div>