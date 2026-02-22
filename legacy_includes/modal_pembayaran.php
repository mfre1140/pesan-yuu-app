<div id="pembayaranModal" class="modal hidden">
    <div class="modal-content relative bg-white p-6 rounded-lg shadow-xl w-11/12 max-w-md">
        <button onclick="closeModal('pembayaranModal')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-2xl font-bold">
            &times;
        </button>
        <h2 class="text-2xl font-bold mb-4 text-accent-gold text-center">Pembayaran</h2>

        <form id="pembayaranForm">
            <input type="hidden" name="no_nota" id="pembayaran_no_nota">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Pelanggan:</label>
                <input type="text" id="pembayaran_nama_pelanggan" class="w-full p-2 border rounded-md bg-gray-100" readonly>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Meja:</label>
                <input type="text" id="pembayaran_no_meja" class="w-full p-2 border rounded-md bg-gray-100" readonly>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Total Harga:</label>
                <input type="text" id="pembayaran_total_harga" class="w-full p-2 border rounded-md bg-gray-100 font-bold text-lg" readonly>
                <input type="hidden" id="pembayaran_total_harga_raw">
            </div>

            <div class="mb-4">
                <label for="metode_pembayaran_select" class="block text-gray-700 text-sm font-bold mb-2">Metode Pembayaran:</label>
                <select name="metode_pembayaran" id="metode_pembayaran_select" class="w-full p-2 border rounded-md" onchange="togglePembayaranMethod(this.value)">
                    <option value="Cash">Cash</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>

            <div id="pembayaran_cash_section">
                <div class="mb-4">
                    <label for="pembayaran_uang_pelanggan" class="block text-gray-700 text-sm font-bold mb-2">Uang Pelanggan:</label>
                    <input type="number" name="uang_pelanggan" id="pembayaran_uang_pelanggan" class="w-full p-2 border rounded-md" placeholder="Masukkan jumlah uang" min="0">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kembalian:</label>
                    <input type="text" id="pembayaran_kembalian" class="w-full p-2 border rounded-md bg-gray-100 font-bold" readonly value="Rp. 0">
                </div>
            </div>

            <div id="pembayaran_qris_section" class="hidden text-center">
                <button type="button" class="bg-yellow-500 text-white py-2 px-4 rounded-md mb-4" onclick="generateQRIS()">Buat QRIS</button>
                <div id="qris_code_area" class="border p-4 rounded-md mb-4 hidden">
                    <img src="img/qris_placeholder.png" alt="QRIS Code" class="w-48 h-48 mx-auto">
                    <p class="text-sm text-gray-600 mt-2">Scan QRIS ini untuk pembayaran</p>
                </div>
                <button type="button" class="bg-red-500 text-white py-2 px-4 rounded-md mb-4 hidden" id="qris_belum_dibayar_button">Belum Dibayar</button>
            </div>

            <div class="flex justify-center mt-6">
                <button type="submit" class="bg-success-green text-white py-3 px-6 rounded-md text-lg font-bold">
                    Cetak Struk
                </button>
            </div>
        </form>
    </div>
</div>