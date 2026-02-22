<div id="addMejaModal" class="modal hidden">
    <div class="modal-content">
        <h2 class="text-2xl font-bold mb-4 text-center">Tambah Data Meja</h2>
        <form id="addMejaForm">
            <div class="mb-4">
                <label for="add_meja_no_meja" class="block text-gray-700 text-sm font-bold mb-2">Nomor Meja:</label>
                <input type="number" name="no_meja" id="add_meja_no_meja" class="w-full p-2 border rounded-md" placeholder="Contoh: 4" min="1" required>
            </div>
            <div class="mb-4">
                <label for="add_meja_kapasitas" class="block text-gray-700 text-sm font-bold mb-2">Kapasitas (misal: 4 orang):</label>
                <input type="text" name="kapasitas" id="add_meja_kapasitas" class="w-full p-2 border rounded-md" placeholder="Contoh: 4 orang" required>
            </div>
            <div class="mb-4">
                <label for="add_meja_status" class="block text-gray-700 text-sm font-bold mb-2">Status Meja:</label>
                <select name="status_meja" id="add_meja_status" class="w-full p-2 border rounded-md" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terisi">Terisi</option>
                </select>
            </div>
            <div class="flex justify-around mt-6">
                <button type="submit" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    &#10003;
                </button>
                <button type="button" onclick="closeModal('addMejaModal')" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    X
                </button>
            </div>
        </form>
    </div>
</div>