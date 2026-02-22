<div id="addBahanBakuModal" class="modal hidden">
    <div class="modal-content">
        <h2 class="text-2xl font-bold mb-4 text-center">Tambah Bahan Baku</h2>
        <form id="addBahanBakuForm">
            <div class="mb-4">
                <label for="add_bahanbaku_kode" class="block text-gray-700 text-sm font-bold mb-2">Kode Bahan:</label>
                <input type="text" name="kode_bahan" id="add_bahanbaku_kode" class="w-full p-2 border rounded-md" placeholder="Contoh: BB01" required>
            </div>
            <div class="mb-4">
                <label for="add_bahanbaku_nama" class="block text-gray-700 text-sm font-bold mb-2">Nama Bahan Baku:</label>
                <input type="text" name="nama_bahan" id="add_bahanbaku_nama" class="w-full p-2 border rounded-md" placeholder="Contoh: Indomie" required>
            </div>
            <div class="mb-4">
                <label for="add_bahanbaku_jumlah" class="block text-gray-700 text-sm font-bold mb-2">Jumlah:</label>
                <input type="number" name="jumlah" id="add_bahanbaku_jumlah" class="w-full p-2 border rounded-md" placeholder="Contoh: 100" min="0" required>
            </div>
            <div class="mb-4">
                <label for="add_bahanbaku_tanggal_restock" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Restok:</label>
                <input type="date" name="tanggal_restock" id="add_bahanbaku_tanggal_restock" class="w-full p-2 border rounded-md" required>
            </div>
            <div class="flex justify-around mt-6">
                <button type="submit" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    &#10003;
                </button>
                <button type="button" onclick="closeModal('addBahanBakuModal')" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    X
                </button>
            </div>
        </form>
    </div>
</div>