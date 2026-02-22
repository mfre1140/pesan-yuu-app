<div id="editBahanBakuModal" class="modal hidden">
    <div class="modal-content">
        <h2 class="text-2xl font-bold mb-4 text-center">Edit Bahan Baku</h2>
        <form id="editBahanBakuForm">
            <input type="hidden" name="original_kode_bahan" id="edit_original_kode_bahan">
            <div class="mb-4">
                <label for="edit_bahanbaku_kode_display" class="block text-gray-700 text-sm font-bold mb-2">Kode Bahan:</label>
                <input type="text" id="edit_bahanbaku_kode_display" class="w-full p-2 border rounded-md bg-gray-200" readonly>
            </div>
            <div class="mb-4">
                <label for="edit_bahanbaku_nama" class="block text-gray-700 text-sm font-bold mb-2">Nama Bahan Baku:</label>
                <input type="text" name="nama_bahan" id="edit_bahanbaku_nama" class="w-full p-2 border rounded-md" required>
            </div>
            <div class="mb-4">
                <label for="edit_bahanbaku_jumlah" class="block text-gray-700 text-sm font-bold mb-2">Jumlah:</label>
                <input type="number" name="jumlah" id="edit_bahanbaku_jumlah" class="w-full p-2 border rounded-md" min="0" required>
            </div>
            <div class="mb-4">
                <label for="edit_bahanbaku_tanggal_restock" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Restok:</label>
                <input type="date" name="tanggal_restock" id="edit_bahanbaku_tanggal_restock" class="w-full p-2 border rounded-md" required>
            </div>
            <div class="flex justify-around mt-6">
                <button type="submit" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    &#10003;
                </button>
                <button type="button" onclick="openDeleteBahanBakuModal(document.getElementById('edit_original_kode_bahan').value, document.getElementById('edit_bahanbaku_nama').value); closeModal('editBahanBakuModal');" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>