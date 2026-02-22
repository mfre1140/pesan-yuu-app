<div id="editMejaModal" class="modal hidden">
    <div class="modal-content">
        <h2 class="text-2xl font-bold mb-4 text-center">Edit Data Meja</h2>
        <form id="editMejaForm">
            <input type="hidden" name="original_no_meja" id="edit_original_no_meja">
            <div class="mb-4">
                <label for="edit_meja_no_meja_display" class="block text-gray-700 text-sm font-bold mb-2">Nomor Meja:</label>
                <input type="text" id="edit_meja_no_meja_display" class="w-full p-2 border rounded-md bg-gray-200" readonly>
            </div>
            <div class="mb-4">
                <label for="edit_meja_kapasitas" class="block text-gray-700 text-sm font-bold mb-2">Kapasitas (misal: 4 orang):</label>
                <input type="text" name="kapasitas" id="edit_meja_kapasitas" class="w-full p-2 border rounded-md" placeholder="Contoh: 4 orang" required>
            </div>
            <div class="mb-4">
                <label for="edit_meja_status" class="block text-gray-700 text-sm font-bold mb-2">Status Meja:</label>
                <select name="status_meja" id="edit_meja_status" class="w-full p-2 border rounded-md" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Terisi">Terisi</option>
                </select>
            </div>
            <div class="flex justify-around mt-6">
                <button type="submit" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    &#10003;
                </button>
                <button type="button" onclick="openDeleteMejaModal(document.getElementById('edit_original_no_meja').value); closeModal('editMejaModal');" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>