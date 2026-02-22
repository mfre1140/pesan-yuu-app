<div id="addLaporanKeuanganModal" class="modal hidden">
    <div class="modal-content">
        <h2 class="text-2xl font-bold mb-4 text-center">Tambah Laporan Keuangan</h2>
        <form id="addLaporanKeuanganForm">
            <div class="mb-4">
                <label for="add_laporan_kategori" class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
                <select name="kategori" id="add_laporan_kategori" class="w-full p-2 border rounded-md" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Pemasukan">Pemasukan</option>
                    <option value="Pengeluaran">Pengeluaran</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="add_laporan_keterangan" class="block text-gray-700 text-sm font-bold mb-2">Keterangan:</label>
                <textarea name="keterangan" id="add_laporan_keterangan" class="w-full p-2 border rounded-md" placeholder="Contoh: Belanja bahan baku Indomie 30 biji" rows="3" required></textarea>
            </div>
            <div class="mb-4">
                <label for="add_laporan_harga" class="block text-gray-700 text-sm font-bold mb-2">Harga:</label>
                <input type="number" name="harga" id="add_laporan_harga" class="w-full p-2 border rounded-md" placeholder="Contoh: 50000" min="0" required>
            </div>
            <div class="mb-4">
                <label for="add_laporan_tanggal" class="block text-gray-700 text-sm font-bold mb-2">Tanggal:</label>
                <input type="date" name="tanggal" id="add_laporan_tanggal" class="w-full p-2 border rounded-md" required>
            </div>
            <div class="flex justify-around mt-6">
                <button type="submit" class="bg-success-green text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    &#10003;
                </button>
                <button type="button" onclick="closeModal('addLaporanKeuanganModal')" class="bg-danger-red text-white p-3 rounded-full w-12 h-12 flex items-center justify-center text-xl font-bold">
                    X
                </button>
            </div>
        </form>
    </div>
</div>