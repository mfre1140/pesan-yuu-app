// public/js/script.js

// Variabel global untuk menyimpan daftar menu yang tersedia dan pesanan sementara
let availableMenus = []; // Ini akan menampung semua menu dari DB
let currentOrderItems = {}; // { kode_menu: { menu_obj, jumlah_dipilih } }

// Fungsi umum untuk menampilkan atau menyembunyikan modal
function openModal(modalId, data = {}) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');

        // Logika pengisian data jika modal adalah edit menu
        if (modalId === 'editMenuModal') {
            document.getElementById('edit_original_kode_menu').value = data.kode_menu || '';
            document.getElementById('edit_kode_menu_display').value = data.kode_menu || '';
            document.getElementById('edit_nama_menu').value = data.nama_menu || '';
            document.getElementById('edit_kategori').value = data.kategori || '';
            document.getElementById('edit_harga').value = data.harga || '';
            document.getElementById('edit_stok').value = data.stok || '';
        }
        // Logika pengisian data jika modal adalah konfirmasi hapus menu
        else if (modalId === 'deleteConfirmationModal') {
            document.getElementById('deleteConfirmMessage').innerHTML = `Hapus Menu <b>${data.nama_menu || ''}</b>?`;
            document.getElementById('deleteMenuKode').value = data.kode_menu || '';
        }
        // Logika pengisian data jika modal adalah detail order (T02)
        else if (modalId === 'detailOrderModal') {
            loadDetailOrder(data.no_nota);
        }
        // Logika pengisian data jika modal adalah pembayaran (T05/T06)
        else if (modalId === 'pembayaranModal') {
            document.getElementById('pembayaran_no_nota').value = data.no_nota || '';
            document.getElementById('pembayaran_nama_pelanggan').value = data.nama_pelanggan || '';
            document.getElementById('pembayaran_no_meja').value = data.no_meja || '';

            const totalHarga = parseFloat(data.total_harga);
            document.getElementById('pembayaran_total_harga').value = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(totalHarga || 0);

            document.getElementById('pembayaran_total_harga_raw').value = totalHarga || 0; // Pastikan ini ada di HTML

            document.getElementById('metode_pembayaran_select').value = 'Cash';
            togglePembayaranMethod('Cash');
            document.getElementById('pembayaran_uang_pelanggan').value = '';
            document.getElementById('pembayaran_kembalian').value = 'Rp. 0';
            document.getElementById('qris_code_area').classList.add('hidden');
            document.getElementById('qris_belum_dibayar_button').classList.add('hidden');
        }
        // Logika pengisian data jika modal adalah tambah pesanan (T03)
        else if (modalId === 'addPesananModal') {
             document.getElementById('addPesananForm').reset();
             document.getElementById('add_pesanan_total_harga').textContent = 'Rp. 0';
             document.getElementById('total_pesanan_value').value = '0';
             document.getElementById('add_pesanan_items').innerHTML = '<p class="text-gray-500 text-center" id="emptyOrderMessage">Belum ada pesanan yang dipilih.</p>';
             document.getElementById('emptyOrderMessage').classList.remove('hidden');
             currentOrderItems = {};

             loadMenusForSelection();
        }
        // Logika untuk modal konfirmasi hapus pesanan
        else if (modalId === 'deletePesananConfirmationModal') {
            document.getElementById('deletePesananConfirmMessage').innerHTML = `Hapus Data Pesanan <b>${data.no_nota || ''} (${data.nama_pelanggan || ''})</b>?`;
            document.getElementById('deletePesananNoNota').value = data.no_nota || '';
        }
        // Logika pengisian data jika modal adalah tambah meja (T12)
        else if (modalId === 'addMejaModal') {
            document.getElementById('addMejaForm').reset();
            document.getElementById('add_meja_status').value = 'Tersedia'; // Default status
        }
        // Logika pengisian data jika modal adalah edit meja (T13)
        else if (modalId === 'editMejaModal') {
            document.getElementById('edit_original_no_meja').value = data.no_meja || '';
            document.getElementById('edit_meja_no_meja_display').value = data.no_meja || '';
            document.getElementById('edit_meja_kapasitas').value = data.kapasitas || '';
            document.getElementById('edit_meja_status').value = data.status_meja || 'Tersedia';
        }
        // Logika pengisian data jika modal adalah konfirmasi hapus meja (T14)
        else if (modalId === 'deleteMejaConfirmationModal') {
            document.getElementById('deleteMejaConfirmMessage').innerHTML = `Hapus Meja Nomor <b>${data.no_meja || ''}</b>?`;
            document.getElementById('deleteMejaNoMeja').value = data.no_meja || '';
        }
        // Logika pengisian data jika modal adalah tambah bahan baku (T16)
        else if (modalId === 'addBahanBakuModal') {
            document.getElementById('addBahanBakuForm').reset();
            document.getElementById('add_bahanbaku_tanggal_restock').valueAsDate = new Date(); // Set default to today
        }
        // Logika pengisian data jika modal adalah edit bahan baku (T17)
        else if (modalId === 'editBahanBakuModal') {
            document.getElementById('edit_original_kode_bahan').value = data.kode_bahan || '';
            document.getElementById('edit_bahanbaku_kode_display').value = data.kode_bahan || '';
            document.getElementById('edit_bahanbaku_nama').value = data.nama_bahan || '';
            document.getElementById('edit_bahanbaku_jumlah').value = data.jumlah || '';
            document.getElementById('edit_bahanbaku_tanggal_restock').value = data.tanggal_restock || ''; // Tanggal harus formatYYYY-MM-DD
        }
        // Logika pengisian data jika modal adalah konfirmasi hapus bahan baku (T18)
        else if (modalId === 'deleteBahanBakuConfirmationModal') {
            document.getElementById('deleteBahanBakuConfirmMessage').innerHTML = `Hapus Bahan Baku <b>${data.nama_bahan || ''}</b>?`;
            document.getElementById('deleteBahanBakuKode').value = data.kode_bahan || '';
        }
        // Logika pengisian data jika modal adalah tambah laporan keuangan (T20)
        else if (modalId === 'addLaporanKeuanganModal') {
            document.getElementById('addLaporanKeuanganForm').reset();
            document.getElementById('add_laporan_tanggal').valueAsDate = new Date(); // Set default to today
            document.getElementById('add_laporan_kategori').value = ''; // Reset kategori
            document.getElementById('add_laporan_harga').value = '';
            document.getElementById('add_laporan_keterangan').value = '';
        }
        // Logika pengisian data jika modal adalah edit laporan keuangan (T21)
        else if (modalId === 'editLaporanKeuanganModal') {
            document.getElementById('edit_original_laporan_id').value = data.id || '';
            document.getElementById('edit_laporan_kategori').value = data.kategori || '';
            document.getElementById('edit_laporan_keterangan').value = data.keterangan || '';
            document.getElementById('edit_laporan_harga').value = data.harga || '';
            document.getElementById('edit_laporan_tanggal').value = data.tanggal || '';
        }
        // Logika pengisian data jika modal adalah konfirmasi hapus laporan keuangan (T22)
        else if (modalId === 'deleteLaporanKeuanganConfirmationModal') {
            document.getElementById('deleteLaporanKeuanganConfirmMessage').innerHTML = `Hapus Laporan Keuangan ID <b>${data.id || ''}</b>?`;
            document.getElementById('deleteLaporanKeuanganId').value = data.id || '';
        }
    }
}

// Fungsi umum untuk menutup modal
function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('hidden');
        // Reset form di dalam modal jika perlu
        if (modalId === 'addMenuModal') {
            const form = document.getElementById('addMenuForm');
            if (form) form.reset();
        }
        if (modalId === 'editMenuModal') {
             const form = document.getElementById('editMenuForm');
             if (form) form.reset();
        }
        if (modalId === 'addPesananModal') {
             const form = document.getElementById('addPesananForm');
             if (form) form.reset();
             document.getElementById('add_pesanan_total_harga').textContent = 'Rp. 0';
             document.getElementById('total_pesanan_value').value = '0';
             document.getElementById('add_pesanan_items').innerHTML = '<p class="text-gray-500 text-center" id="emptyOrderMessage">Belum ada pesanan yang dipilih.</p>';
             document.getElementById('emptyOrderMessage').classList.remove('hidden');
             currentOrderItems = {};
        }
        if (modalId === 'pembayaranModal') {
            const form = document.getElementById('pembayaranForm');
            if (form) form.reset();
        }
        if (modalId === 'addMejaModal') {
            const form = document.getElementById('addMejaForm');
            if (form) form.reset();
        }
        if (modalId === 'editMejaModal') {
            const form = document.getElementById('editMejaForm');
            if (form) form.reset();
        }
        // Reset form Bahan Baku
        if (modalId === 'addBahanBakuModal') {
            const form = document.getElementById('addBahanBakuForm');
            if (form) form.reset();
        }
        if (modalId === 'editBahanBakuModal') {
            const form = document.getElementById('editBahanBakuForm');
            if (form) form.reset();
        }
        // Reset form Laporan Keuangan
        if (modalId === 'addLaporanKeuanganModal') {
            const form = document.getElementById('addLaporanKeuanganForm');
            if (form) form.reset();
        }
        if (modalId === 'editLaporanKeuanganModal') {
            const form = document.getElementById('editLaporanKeuanganForm');
            if (form) form.reset();
        }
    }
}

// Fungsi spesifik untuk membuka modal Edit Menu
function openEditMenuModal(kode_menu, nama_menu, kategori, harga, stok) {
    openModal('editMenuModal', { kode_menu, nama_menu, kategori, harga, stok });
}

// Fungsi spesifik untuk membuka modal Hapus Menu
function openDeleteMenuModal(kode_menu, nama_menu) {
    openModal('deleteConfirmationModal', { kode_menu, nama_menu });
}

// Fungsi untuk membuka modal Detail Order (T02)
function openDetailOrderModal(no_nota) {
    openModal('detailOrderModal', { no_nota });
}

// Fungsi untuk membuka modal Pembayaran (T05 & T06)
function openPembayaranModal(no_nota, nama_pelanggan, total_harga, no_meja) {
    openModal('pembayaranModal', { no_nota, nama_pelanggan, total_harga, no_meja });

    // Saat modal dibuka, isi nilai total harga ke kedua input
    const totalHargaNum = parseFloat(total_harga);
    document.getElementById('pembayaran_total_harga').value = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(totalHargaNum || 0);
    document.getElementById('pembayaran_total_harga_raw').value = totalHargaNum || 0; // PENTING: Isi ini dengan nilai numerik murni
}


// Fungsi untuk membuka modal Hapus Pesanan (T04)
function openDeletePesananModal(no_nota, nama_pelanggan) {
    openModal('deletePesananConfirmationModal', { no_nota, nama_pelanggan });
}

// --- Fungsi Spesifik untuk Meja ---

// Fungsi untuk membuka modal Tambah Meja (T12)
function openAddMejaModal() {
    openModal('addMejaModal');
}

// Fungsi untuk membuka modal Edit Meja (T13)
function openEditMejaModal(no_meja, kapasitas, status_meja) {
    openModal('editMejaModal', { no_meja, kapasitas, status_meja });
}

// Fungsi untuk membuka modal Hapus Meja (T14)
function openDeleteMejaModal(no_meja) {
    openModal('deleteMejaConfirmationModal', { no_meja });
}

// --- Fungsi Spesifik untuk Bahan Baku ---

// Fungsi untuk membuka modal Tambah Bahan Baku (T16)
function openAddBahanBakuModal() {
    openModal('addBahanBakuModal');
}

// Fungsi untuk membuka modal Edit Bahan Baku (T17)
function openEditBahanBakuModal(kode_bahan, nama_bahan, jumlah, tanggal_restock) {
    openModal('editBahanBakuModal', { kode_bahan, nama_bahan, jumlah, tanggal_restock });
}

// Fungsi untuk membuka modal Hapus Bahan Baku (T18)
function openDeleteBahanBakuModal(kode_bahan, nama_bahan) {
    openModal('deleteBahanBakuConfirmationModal', { kode_bahan, nama_bahan });
}

// --- Fungsi Spesifik untuk Laporan Keuangan ---

// Fungsi untuk membuka modal Tambah Laporan Keuangan (T20)
function openAddLaporanKeuanganModal() {
    openModal('addLaporanKeuanganModal');
}

// Fungsi untuk membuka modal Edit Laporan Keuangan (T21)
function openEditLaporanKeuanganModal(id, keterangan, harga, tanggal, kategori) {
    openModal('editLaporanKeuanganModal', { id, keterangan, harga, tanggal, kategori });
}

// Fungsi untuk membuka modal Hapus Laporan Keuangan (T22)
function openDeleteLaporanKeuanganModal(id) {
    openModal('deleteLaporanKeuanganConfirmationModal', { id });
}


// --- Fungsionalitas AJAX (Menggunakan Fetch API) ---

// Fungsi untuk me-refresh tabel tertentu
async function refreshTable(tableType) {
    // Reload halaman sesuai tipe tabel
    // URL dasar aplikasi Anda (misal: http://localhost/pesan-yuu-app/public/)
    const baseUrl = window.location.origin + window.location.pathname.replace(/\/public\/.*$/, '/public/');
    window.location.href = `${baseUrl}${tableType}.php`;
}

// Fungsi untuk mengambil detail order dari API
async function loadDetailOrder(no_nota) {
    try {
        // PERBAIKAN URL API
        const response = await fetch(`api.php?resource=detail_order&id=${no_nota}`);
        const data = await response.json();

        const itemsContainer = document.getElementById('detail_order_items');
        itemsContainer.innerHTML = '';

        if (response.ok) {
            document.getElementById('detail_order_no_nota').value = data.nota_info.no_nota; // Menggunakan .value untuk input
            document.getElementById('detail_order_pelanggan').value = data.nota_info.nama_pelanggan; // Menggunakan .value untuk input
            document.getElementById('detail_order_meja').value = `Meja ${data.nota_info.no_meja}`; // Menggunakan .value untuk input
            document.getElementById('detail_order_total_bayar').value = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(data.nota_info.harga_pesanan);

            if (data.order_items.length === 0) {
                itemsContainer.innerHTML = '<p class="text-gray-500 text-center">Tidak ada item pesanan.</p>';
            } else {
                data.order_items.forEach(item => {
                    const itemDiv = `
                        <div class="flex items-center mb-2 p-2 bg-white rounded-md shadow-sm">
                                <p class="font-semibold">${item.nama_menu}</p>
                                <p class="text-sm text-gray-600">${item.jumlah_pesanan} x Rp. ${new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(item.harga)}</p>
                            </div>
                        </div>
                    `;
                    itemsContainer.insertAdjacentHTML('beforeend', itemDiv);
                });
            }
        } else {
            alert('Gagal memuat detail order: ' + (data.message || 'Error tidak diketahui.'));
            console.error('API Error (Detail Order):', data);
            closeModal('detailOrderModal');
        }
    } catch (error) {
        console.error('Error loading detail order:', error);
        alert('Terjadi kesalahan saat memuat detail order.');
        closeModal('detailOrderModal');
    }
}

// --- Fungsionalitas Modul Tambah Pesanan (T03) ---

// Fungsi untuk memuat daftar menu ke area pilihan di modal tambah pesanan
async function loadMenusForSelection() {
    const menuSelectionArea = document.getElementById('menuSelectionArea');
    const loadingMessage = document.getElementById('loadingMenuMessage');

    menuSelectionArea.innerHTML = '';
    loadingMessage.classList.remove('hidden');
    menuSelectionArea.appendChild(loadingMessage);

    try {
        // PERBAIKAN URL API
        const response = await fetch('api.php?resource=menu');
        const menus = await response.json();
        availableMenus = menus;

        loadingMessage.classList.add('hidden');

        if (menus.length === 0) {
            menuSelectionArea.innerHTML = '<p class="text-gray-500 text-center col-span-3">Tidak ada menu tersedia.</p>';
            return;
        }

        menus.forEach(menu => {
            const menuItemHtml = `
                <div class="bg-white p-3 rounded-lg shadow-sm text-center border relative">
                    <p class="font-semibold text-sm">${menu.nama_menu}</p>
                    <p class="text-sm text-gray-600">Rp. ${new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(menu.harga)}</p>
                    <p class="text-xs text-gray-500">Stok: ${menu.stok}</p>
                    <button type="button" class="absolute bottom-2 right-2 bg-info-blue text-white rounded-full w-8 h-8 flex items-center justify-center text-xl font-bold"
                            onclick="addMenuItemToOrder('${menu.kode_menu}')"
                            ${menu.stok !== null && menu.stok !== undefined && menu.stok <= 0 ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''}>
                        +
                    </button>
                </div>
            `;
            menuSelectionArea.insertAdjacentHTML('beforeend', menuItemHtml);
        });
        updateMenuSelectionButtons();
    } catch (error) {
        console.error('Error loading menus for selection:', error);
        loadingMessage.classList.add('hidden');
        menuSelectionArea.innerHTML = '<p class="text-red-500 text-center col-span-3">Gagal memuat daftar menu.</p>';
    }
}

// Fungsi untuk menambah/mengurangi item menu ke pesanan sementara
function addMenuItemToOrder(kode_menu) {
    const menu = availableMenus.find(m => m.kode_menu === kode_menu);
    if (!menu) return;

    // Cek stok yang sebenarnya dari availableMenus
    const currentStock = availableMenus.find(m => m.kode_menu === kode_menu).stok;
    const currentSelectedAmount = currentOrderItems[kode_menu] ? currentOrderItems[kode_menu].jumlah_dipilih : 0;

    if (currentStock !== null && currentStock !== undefined && currentStock <= currentSelectedAmount) {
        alert(`Maaf, stok ${menu.nama_menu} tidak cukup. Stok tersedia: ${currentStock}`);
        return;
    }

    if (currentOrderItems[kode_menu]) {
        currentOrderItems[kode_menu].jumlah_dipilih++;
    } else {
        currentOrderItems[kode_menu] = {
            ...menu,
            jumlah_dipilih: 1
        };
    }

    // Tidak perlu mengurangi stok di `availableMenus` di sini, karena `availableMenus` adalah data awal.
    // Stok akan dikurangi di database saat pesanan disubmit.
    // Jika ingin simulasi stok di UI, Anda perlu membuat salinan `availableMenus` atau mengelola stok di `currentOrderItems` secara terpisah.
    // Untuk saat ini, kita biarkan `availableMenus` tetap sebagai referensi stok awal.

    updateOrderSummary();
    updateMenuSelectionButtons(); // Perbarui tombol + jika stok habis
}

function removeMenuItemFromOrder(kode_menu) {
    if (currentOrderItems[kode_menu]) {
        currentOrderItems[kode_menu].jumlah_dipilih--;
        
        // Tidak perlu menambah stok di `availableMenus` di sini, sama seperti di `addMenuItemToOrder`.

        if (currentOrderItems[kode_menu].jumlah_dipilih <= 0) {
            delete currentOrderItems[kode_menu];
        }
    }
    updateOrderSummary();
    updateMenuSelectionButtons(); // Perbarui tombol + jika stok tersedia lagi
}

// Fungsi untuk memperbarui tampilan daftar pesanan yang dipilih dan total harga
function updateOrderSummary() {
    const orderItemsContainer = document.getElementById('add_pesanan_items');
    const totalHargaElement = document.getElementById('add_pesanan_total_harga');
    const totalHargaValueInput = document.getElementById('total_pesanan_value');
    const emptyMessage = document.getElementById('emptyOrderMessage');

    let totalHarga = 0;

    // Hapus semua item pesanan, tapi biarkan elemen emptyMessage tetap ada
    const existingItems = Array.from(orderItemsContainer.children).filter(child => child.id !== 'emptyOrderMessage');
    existingItems.forEach(item => item.remove());

    const sortedItems = Object.values(currentOrderItems).sort((a, b) => a.nama_menu.localeCompare(b.nama_menu));

    if (sortedItems.length === 0) {
        emptyMessage.classList.remove('hidden');
    } else {
        emptyMessage.classList.add('hidden');

        sortedItems.forEach(item => {
            const itemTotal = item.jumlah_dipilih * item.harga;
            totalHarga += itemTotal;

            const itemDiv = document.createElement('div');
            itemDiv.className = "flex items-center justify-between p-2 mb-2 bg-white rounded-md shadow-sm";
            itemDiv.id = `ordered_item_${item.kode_menu}`;
            itemDiv.innerHTML = `
                <div class="flex items-center">
                        <p class="font-semibold text-sm">${item.nama_menu}</p>
                        <p class="text-xs text-gray-600">Rp. ${new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(item.harga)}</p>
                    </div>
                </div>
                <div class="flex items-center">
                    <button type="button" class="bg-red-400 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold mr-2" onclick="removeMenuItemFromOrder('${item.kode_menu}')">-</button>
                    <span class="font-bold text-base">${item.jumlah_dipilih}</span>
                    <button type="button" class="bg-info-blue text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-bold ml-2" onclick="addMenuItemToOrder('${item.kode_menu}')">+</button>
                </div>
            `;
            orderItemsContainer.appendChild(itemDiv);
        });
    }

    totalHargaElement.textContent = 'Rp. ' + new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(totalHarga);
    totalHargaValueInput.value = totalHarga;
}


// Fungsi untuk memperbarui status tombol '+' di daftar pilihan menu (dinonaktifkan jika stok habis)
function updateMenuSelectionButtons() {
    const menuSelectionArea = document.getElementById('menuSelectionArea');
    availableMenus.forEach(menu => {
        const button = menuSelectionArea.querySelector(`button[onclick="addMenuItemToOrder('${menu.kode_menu}')"]`);
        if (button) {
            // Hitung stok yang tersisa setelah dikurangi pesanan saat ini
            const selectedAmount = currentOrderItems[menu.kode_menu] ? currentOrderItems[menu.kode_menu].jumlah_dipilih : 0;
            const remainingStock = menu.stok - selectedAmount;

            if (remainingStock <= 0) {
                button.disabled = true;
                button.style.opacity = 0.5;
                button.style.cursor = 'not-allowed';
            } else {
                button.disabled = false;
                button.style.opacity = 1;
                button.style.cursor = 'pointer';
            }
        }
    });
}


// --- Fungsionalitas Pembayaran (T05 & T06) ---

// Fungsi untuk mengubah tampilan modal pembayaran antara Cash dan QRIS
window.togglePembayaranMethod = (method) => {
    const cashSection = document.getElementById('pembayaran_cash_section');
    const qrisSection = document.getElementById('pembayaran_qris_section');

    if (cashSection && qrisSection) {
        if (method === 'Cash') {
            cashSection.classList.remove('hidden');
            qrisSection.classList.add('hidden');
            document.getElementById('pembayaran_uang_pelanggan').value = '';
            document.getElementById('pembayaran_kembalian').value = 'Rp. 0';
        } else if (method === 'QRIS') {
            qrisSection.classList.remove('hidden');
            cashSection.classList.add('hidden');
            document.getElementById('qris_code_area').classList.add('hidden');
            document.getElementById('qris_belum_dibayar_button').classList.add('hidden');
        }
    }
};
// Logika perhitungan kembalian untuk pembayaran Cash
document.addEventListener('DOMContentLoaded', () => {
    const pembayaranUangPelanggan = document.getElementById('pembayaran_uang_pelanggan');
    const pembayaranTotalHargaRaw = document.getElementById('pembayaran_total_harga_raw');
    const pembayaranKembalian = document.getElementById('pembayaran_kembalian');

    if (pembayaranUangPelanggan && pembayaranTotalHargaRaw && pembayaranKembalian) {
        pembayaranUangPelanggan.addEventListener('input', () => {
            const total = parseFloat(pembayaranTotalHargaRaw.value) || 0;
            const bayar = parseFloat(pembayaranUangPelanggan.value) || 0;
            const kembalian = bayar - total;
            // Memastikan kembalian tidak negatif, jika kurang bayar, tampilkan Rp. 0
            pembayaranKembalian.value = kembalian >= 0 ? new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(kembalian) : 'Rp. 0';
        });
    }
});


// Simulasi Generate QRIS (Tidak ada backend sungguhan)
window.generateQRIS = () => {
    const qrisCodeArea = document.getElementById('qris_code_area');
    const qrisBelumDibayarButton = document.getElementById('qris_belum_dibayar_button');

    qrisCodeArea.classList.remove('hidden');
    qrisBelumDibayarButton.classList.remove('hidden');
    alert('QRIS Code berhasil dibuat! (Simulasi)');
};


// --- Kode yang dieksekusi setelah seluruh DOM halaman selesai dimuat ---
document.addEventListener('DOMContentLoaded', () => {

    // --- Fungsionalitas Pencarian Menu (Client-side) ---
    const searchMenuInput = document.getElementById('searchMenu');
    if (searchMenuInput) {
        searchMenuInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableBody = document.getElementById('menuTableBody');
            if (!tableBody) return;
            const rows = tableBody.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const namaMenuCell = rows[i].getElementsByTagName('td')[2];
                if (namaMenuCell) {
                    const namaMenu = namaMenuCell.textContent || namaMenuCell.innerText;
                    if (namaMenu.toLowerCase().includes(searchTerm)) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }
            }
        });
    }

    // --- Fungsionalitas Pencarian Pelanggan (Client-side) ---
    const searchPelangganInput = document.getElementById('searchPelanggan');
    if (searchPelangganInput) {
        searchPelangganInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableBody = document.getElementById('pesananTableBody');
            if (!tableBody) return;
            const rows = tableBody.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const namaPelangganCell = rows[i].getElementsByTagName('td')[2];
                if (namaPelangganCell) {
                    const namaPelanggan = namaPelangganCell.textContent || namaPelangganCell.innerText;
                    if (namaPelanggan.toLowerCase().includes(searchTerm)) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }
            }
        });
    }

    // --- Fungsionalitas Pencarian Meja (Client-side) ---
    const searchMejaInput = document.getElementById('searchMeja');
    if (searchMejaInput) {
        searchMejaInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableBody = document.getElementById('mejaTableBody');
            if (!tableBody) return;
            const rows = tableBody.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const noMejaCell = rows[i].getElementsByTagName('td')[1];
                if (noMejaCell) {
                    const noMeja = noMejaCell.textContent || noMejaCell.innerText;
                    if (noMeja.toLowerCase().includes(searchTerm)) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }
            }
        });
    }

    // --- Fungsionalitas Pencarian Bahan Baku (Client-side) ---
    const searchBahanBakuInput = document.getElementById('searchBahanBaku');
    if (searchBahanBakuInput) {
        searchBahanBakuInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableBody = document.getElementById('bahanbakuTableBody');
            if (!tableBody) return;
            const rows = tableBody.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const namaBahanCell = rows[i].getElementsByTagName('td')[2];
                if (namaBahanCell) {
                    const namaBahan = namaBahanCell.textContent || namaBahanCell.innerText;
                    if (namaBahan.toLowerCase().includes(searchTerm)) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }
            }
        });
    }


    // --- Fungsionalitas Submit Form Tambah Menu ---
    const addMenuForm = document.getElementById('addMenuForm');
    if (addMenuForm) {
        addMenuForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(addMenuForm);
            const data = Object.fromEntries(formData.entries());
            data.harga = parseInt(data.harga);
            data.stok = parseInt(data.stok);

            try {
                // PERBAIKAN URL API
                const response = await fetch('api.php?resource=menu&method=POST', {
                    method: 'POST', // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('addMenuModal');
                    refreshTable('menu');
                } else {
                    alert('Gagal menambahkan menu: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error adding menu:', error);
                alert('Terjadi kesalahan saat menambahkan menu. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Submit Form Edit Menu ---
    const editMenuForm = document.getElementById('editMenuForm');
    if (editMenuForm) {
        editMenuForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const originalKodeMenu = document.getElementById('edit_original_kode_menu').value;
            const formData = new FormData(editMenuForm);
            const data = Object.fromEntries(formData.entries());
            delete data.original_kode_menu;
            data.harga = parseInt(data.harga);
            data.stok = parseInt(data.stok);

            try {
                // PERBAIKAN URL API
                const response = await fetch(`api.php?resource=menu&id=${originalKodeMenu}&method=PUT`, {
                    method: 'POST', // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('editMenuModal');
                    refreshTable('menu');
                } else {
                    alert('Gagal memperbarui menu: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error updating menu:', error);
                alert('Terjadi kesalahan saat memperbarui menu. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Hapus Menu ---
    window.confirmDeleteMenu = async () => {
        const kode_menu_to_delete = document.getElementById('deleteMenuKode').value;
        try {
            // PERBAIKAN URL API
            const response = await fetch(`api.php?resource=menu&id=${kode_menu_to_delete}&method=DELETE`, {
                method: 'POST' // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
            });
            const result = await response.json();
            if (response.ok) {
                alert(result.message);
                closeModal('deleteConfirmationModal');
                refreshTable('menu');
            } else {
                alert('Gagal menghapus menu: ' + result.message);
                console.error('API Error:', result);
            }
        } catch (error) {
            console.error('Error deleting menu:', error);
            alert('Terjadi kesalahan saat menghapus menu. Mohon coba lagi.');
        }
    };

    // --- Fungsionalitas Submit Form Tambah Pesanan (T03) ---
    const addPesananForm = document.getElementById('addPesananForm');
    if (addPesananForm) {
        addPesananForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const noNota = document.getElementById('add_pesanan_no_nota').value;
            const namaPelanggan = document.getElementById('add_pesanan_nama_pelanggan').value;
            const noMeja = document.getElementById('add_pesanan_no_meja').value;
            const totalHarga = parseFloat(document.getElementById('total_pesanan_value').value);

            if (Object.keys(currentOrderItems).length === 0) {
                alert('Silakan pilih menu untuk dipesan.');
                return;
            }

            const itemsToSend = Object.values(currentOrderItems).map(item => ({
                kode_menu: item.kode_menu,
                nama_menu: item.nama_menu,
                jumlah: item.jumlah_dipilih,
                harga: item.harga
            }));

            // Client-side stock check before sending to server
            for (const item of itemsToSend) {
                const availableMenu = availableMenus.find(m => m.kode_menu === item.kode_menu);
                if (availableMenu && availableMenu.stok < item.jumlah) {
                    alert(`Maaf, stok ${item.nama_menu} tidak cukup. Tersedia: ${availableMenu.stok}, Anda memesan: ${item.jumlah}.`);
                    return;
                }
            }


            const payload = {
                no_nota: noNota,
                nama_pelanggan: namaPelanggan,
                no_meja: parseInt(noMeja),
                items: itemsToSend,
                total_harga_pesanan: totalHarga
            };

            try {
                // PERBAIKAN URL API
                const response = await fetch('api.php?resource=pesanan&method=POST', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('addPesananModal');
                    refreshTable('pesanan');
                } else {
                    alert('Gagal menambahkan pesanan: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error adding pesanan:', error);
                alert('Terjadi kesalahan saat menambahkan pesanan. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Hapus Pesanan (T04) ---
    window.confirmDeletePesanan = async () => {
        const no_nota_to_delete = document.getElementById('deletePesananNoNota').value;
        try {
            // PERBAIKAN URL API
            const response = await fetch(`api.php?resource=pesanan&id=${no_nota_to_delete}&method=DELETE`, {
                method: 'POST' // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
            });
            const result = await response.json();
            if (response.ok) {
                alert(result.message);
                closeModal('deletePesananConfirmationModal');
                refreshTable('pesanan');
            } else {
                alert('Gagal menghapus pesanan: ' + result.message);
                console.error('API Error:', result);
            }
        } catch (error) {
            console.error('Error deleting pesanan:', error);
            alert('Terjadi kesalahan saat menghapus pesanan. Mohon coba lagi.');
        }
    };

    
    // --- Fungsionalitas Submit Pembayaran (T05 & T06) ---
    const pembayaranForm = document.getElementById('pembayaranForm');
    if (pembayaranForm) {
        pembayaranForm.addEventListener('submit', async (e) => {
            e.preventDefault(); // Mencegah reload halaman

            const noNota = document.getElementById('pembayaran_no_nota').value;
            const namaPelanggan = document.getElementById('pembayaran_nama_pelanggan').value;
            const noMeja = document.getElementById('pembayaran_no_meja').value;
            const metodePembayaran = document.getElementById('metode_pembayaran_select').value;
            const totalBayar = parseFloat(document.getElementById('pembayaran_total_harga_raw').value);
            const uangPelanggan = parseFloat(document.getElementById('pembayaran_uang_pelanggan').value) || 0;
            const kembalianRaw = uangPelanggan - totalBayar;
            const kembalian = kembalianRaw >= 0 ? kembalianRaw : 0;

            if (metodePembayaran === 'Cash' && uangPelanggan < totalBayar) {
                alert('Uang pelanggan tidak cukup!');
                return;
            }

            const payload = {
                no_nota: noNota,
                metode_pembayaran: metodePembayaran,
                total: totalBayar
            };

            try {
                const response = await fetch('api.php?resource=transaksi&method=POST', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('pembayaranModal');
                    refreshTable('pesanan'); // Merefresh halaman pesanan

                    // --- Membuka jendela cetak struk ---
                    const baseUrl = window.location.origin + window.location.pathname.replace(/\/public\/.*$/, '/public/');
                    const printUrl = `${baseUrl}print_struk.php?no_nota=${encodeURIComponent(noNota)}&nama_pelanggan=${encodeURIComponent(namaPelanggan)}&no_meja=${encodeURIComponent(noMeja)}&total_bayar=${totalBayar}&uang_pelanggan=${uangPelanggan}&kembalian=${kembalian}&metode_pembayaran=${encodeURIComponent(metodePembayaran)}`;
                    window.location.href = printUrl;
                    // --- Akhir Bagian Cetak ---

                } else {
                    alert('Gagal memproses pembayaran: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error processing payment:', error);
                alert('Terjadi kesalahan saat memproses pembayaran. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Submit Form Tambah Meja (T12) ---
    const addMejaForm = document.getElementById('addMejaForm');
    if (addMejaForm) {
        addMejaForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(addMejaForm);
            const data = Object.fromEntries(formData.entries());
            data.no_meja = parseInt(data.no_meja);

            try {
                // PERBAIKAN URL API
                const response = await fetch('api.php?resource=meja&method=POST', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('addMejaModal');
                    refreshTable('meja');
                } else {
                    alert('Gagal menambahkan meja: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error adding meja:', error);
                alert('Terjadi kesalahan saat menambahkan meja. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Submit Form Edit Meja (T13) ---
    const editMejaForm = document.getElementById('editMejaForm');
    if (editMejaForm) {
        editMejaForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const originalNoMeja = document.getElementById('edit_original_no_meja').value;
            const formData = new FormData(editMejaForm);
            const data = Object.fromEntries(formData.entries());
            delete data.original_no_meja;

            try {
                // PERBAIKAN URL API
                const response = await fetch(`api.php?resource=meja&id=${originalNoMeja}&method=PUT`, {
                    method: 'POST', // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('editMejaModal');
                    refreshTable('meja');
                } else {
                    alert('Gagal memperbarui meja: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error updating meja:', error);
                alert('Terjadi kesalahan saat memperbarui meja. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Hapus Meja (T14) ---
    window.confirmDeleteMeja = async () => {
        const no_meja_to_delete = document.getElementById('deleteMejaNoMeja').value;
        try {
            // PERBAIKAN URL API
            const response = await fetch(`api.php?resource=meja&id=${no_meja_to_delete}&method=DELETE`, {
                method: 'POST' // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
            });
            const result = await response.json();
            if (response.ok) {
                alert(result.message);
                closeModal('deleteMejaConfirmationModal');
                refreshTable('meja');
            } else {
                alert('Gagal menghapus meja: ' + result.message);
                console.error('API Error:', result);
            }
        } catch (error) {
            console.error('Error deleting meja:', error);
            alert('Terjadi kesalahan saat menghapus meja. Mohon coba lagi.');
        }
    };

    // --- Fungsionalitas Submit Form Tambah Bahan Baku (T16) ---
    const addBahanBakuForm = document.getElementById('addBahanBakuForm');
    if (addBahanBakuForm) {
        addBahanBakuForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(addBahanBakuForm);
            const data = Object.fromEntries(formData.entries());
            data.jumlah = parseInt(data.jumlah);

            try {
                // PERBAIKAN URL API
                const response = await fetch('api.php?resource=bahanbaku&method=POST', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('addBahanBakuModal');
                    refreshTable('bahanbaku');
                } else {
                    alert('Gagal menambahkan bahan baku: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error adding bahan baku:', error);
                alert('Terjadi kesalahan saat menambahkan bahan baku. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Submit Form Edit Bahan Baku (T17) ---
    const editBahanBakuForm = document.getElementById('editBahanBakuForm');
    if (editBahanBakuForm) {
        editBahanBakuForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const originalKodeBahan = document.getElementById('edit_original_kode_bahan').value;
            const formData = new FormData(editBahanBakuForm);
            const data = Object.fromEntries(formData.entries());
            delete data.original_kode_bahan;
            data.jumlah = parseInt(data.jumlah);

            try {
                // PERBAIKAN URL API
                const response = await fetch(`api.php?resource=bahanbaku&id=${originalKodeBahan}&method=PUT`, {
                    method: 'POST', // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('editBahanBakuModal');
                    refreshTable('bahanbaku');
                } else {
                    alert('Gagal memperbarui bahan baku: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error updating bahan baku:', error);
                alert('Terjadi kesalahan saat memperbarui bahan baku. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Hapus Bahan Baku (T18) ---
    window.confirmDeleteBahanBaku = async () => {
        const kode_bahan_to_delete = document.getElementById('deleteBahanBakuKode').value;
        try {
            // PERBAIKAN URL API
            const response = await fetch(`api.php?resource=bahanbaku&id=${kode_bahan_to_delete}&method=DELETE`, {
                method: 'POST' // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
            });
            const result = await response.json();
            if (response.ok) {
                alert(result.message);
                closeModal('deleteBahanBakuConfirmationModal');
                refreshTable('bahanbaku');
            } else {
                alert('Gagal menghapus bahan baku: ' + result.message);
                console.error('API Error:', result);
            }
        } catch (error) {
            console.error('Error deleting bahan baku:', error);
            alert('Terjadi kesalahan saat menghapus bahan baku. Mohon coba lagi.');
        }
    };

    // --- Fungsionalitas Submit Form Tambah Laporan Keuangan (T20) ---
    const addLaporanKeuanganForm = document.getElementById('addLaporanKeuanganForm');
    if (addLaporanKeuanganForm) {
        addLaporanKeuanganForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(addLaporanKeuanganForm);
            const data = Object.fromEntries(formData.entries());
            data.harga = parseInt(data.harga);

            try {
                // PERBAIKAN URL API
                const response = await fetch('api.php?resource=laporankeuangan&method=POST', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('addLaporanKeuanganModal');
                    refreshTable('laporankeuangan');
                } else {
                    alert('Gagal menambahkan laporan: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error adding laporan:', error);
                alert('Terjadi kesalahan saat menambahkan laporan. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Submit Form Edit Laporan Keuangan (T21) ---
    const editLaporanKeuanganForm = document.getElementById('editLaporanKeuanganForm');
    if (editLaporanKeuanganForm) {
        editLaporanKeuanganForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const originalLaporanId = document.getElementById('edit_original_laporan_id').value;
            const formData = new FormData(editLaporanKeuanganForm);
            const data = Object.fromEntries(formData.entries());
            delete data.original_laporan_id;
            data.harga = parseInt(data.harga);

            try {
                // PERBAIKAN URL API
                const response = await fetch(`api.php?resource=laporankeuangan&id=${originalLaporanId}&method=PUT`, {
                    method: 'POST', // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (response.ok) {
                    alert(result.message);
                    closeModal('editLaporanKeuanganModal');
                    refreshTable('laporankeuangan');
                } else {
                    alert('Gagal memperbarui laporan: ' + result.message);
                    console.error('API Error:', result);
                }
            } catch (error) {
                console.error('Error updating laporan:', error);
                alert('Terjadi kesalahan saat memperbarui laporan. Mohon coba lagi.');
            }
        });
    }

    // --- Fungsionalitas Hapus Laporan Keuangan (T22) ---
    window.confirmDeleteLaporanKeuangan = async () => {
        const laporan_id_to_delete = document.getElementById('deleteLaporanKeuanganId').value;
        try {
            // PERBAIKAN URL API
            const response = await fetch(`api.php?resource=laporankeuangan&id=${laporan_id_to_delete}&method=DELETE`, {
                method: 'POST' // Method Fetch API tetap POST, karena PHP API membaca 'method' dari query string
            });
            const result = await response.json();
            if (response.ok) {
                alert(result.message);
                closeModal('deleteLaporanKeuanganConfirmationModal');
                refreshTable('laporankeuangan');
            } else {
                alert('Gagal menghapus laporan: ' + result.message);
                console.error('API Error:', result);
            }
        } catch (error) {
            console.error('Error deleting laporan:', error);
            alert('Terjadi kesalahan saat menghapus laporan. Mohon coba lagi.');
        }
    };

}); // Penutup DOMContentLoaded
