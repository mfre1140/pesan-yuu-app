<div id="editLaporanKeuanganModal" class="modal hidden">
    <div class="modal-content">
        <h2 class="text-2xl font-bold mb-4 text-center">Edit Laporan Keuangan</h2>
        <form id="editLaporanKeuanganForm">
            <input type="hidden" name="original_laporan_id" id="edit_original_laporan_id">
            <div class="mb-4">
                <label for="edit_laporan_kategori" class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
                <select name="kategori" id="edit_laporan_kategori" class="w-full p-2 border rounded-md" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Pemasukan">Pemasukan</option>
                    <option value="Pengeluaran">Pengeluaran</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="edit_laporan_keterangan" class="block text-gray-700 text-sm font-bold mb-2">Keterangan:</label>
                <textarea name="keterangan" id="edit_laporan_keterangan" class="w-full p-2 border rounded-md" placeholder="Contoh: Belanja bahan baku Indomie 30 biji" rows="3" required></textarea>
            </div>
            <div class="mb-4">
                <label for="edit_laporan_harga" class="block text-gray-700 text-sm font-bold mb-2">Harga:</label>
                <input type="number" name="harga" id="edit_laporan_harga" class="w-full p-2 border rounded-md" placeholder="Contoh: 50000" min="0" required>
            </div>
            <div class="mb-4">
                <label for="edit_laporan_tanggal" class="block text-gray-700 text-sm font-bold mb-2">Tanggal:</label>
                <input type="date" name="tanggal" id="edit_laporan_tanggal" class="w-full p-2 border rounded-md" required>
            </div>
            <div class="flex justify-around mt-6">
                <button type="submit" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    &#10003;
                </button>
                <button type="button" onclick="openDeleteLaporanKeuanganModal(document.getElementById('edit_original_laporan_id').value); closeModal('editLaporanKeuanganModal');" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>