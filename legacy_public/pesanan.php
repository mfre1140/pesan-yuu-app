<?php
// public/pesanan.php

// Set judul halaman untuk digunakan di header
$pageTitle = 'Pesanan Pelanggan - Pesan yUU';

// Sertakan file koneksi database
include_once __DIR__ . '/../config/database.php';

// Sertakan header HTML
include_once __DIR__ . '/../includes/header.php';

// Sertakan sidebar navigasi
include_once __DIR__ . '/../includes/sidebar.php';

// --- Logika PHP untuk Mengambil Data Pesanan Pelanggan ---
$conn = null; // Inisialisasi koneksi sebagai null
$pesanan_pelanggan = []; // Inisialisasi array untuk menyimpan data pesanan
$errorMessage = null; // Inisialisasi pesan error

try {
    $conn = getDbConnection(); // Mendapatkan koneksi database

    // Query SQL untuk mengambil data dari tabel Nota_Pemesanan
    // Kolom 'pesanan' sekarang diasumsikan sudah ada di database Anda
    $sql = "SELECT no_nota, nama_pelanggan, pesanan, harga_pesanan, jumlah, no_meja FROM Nota_Pemesanan ORDER BY no_nota DESC";
    $result = $conn->query($sql);

    if ($result === false) {
        throw new Exception("Error saat menjalankan query: " . $conn->error);
    }

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pesanan_pelanggan[] = $row;
        }
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    $errorMessage = "Terjadi masalah saat memuat data pesanan. Silakan coba lagi nanti. (" . $e->getMessage() . ")";
    echo "<script>console.error('PHP Error: " . addslashes($e->getMessage()) . "');</script>";
} finally {
    if ($conn) {
        $conn->close();
    }
}
?>

<main class="flex-1 p-8 bg-gray-100">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Pesanan Pelanggan</h1>

    <div class="flex items-center justify-between mb-6"> <div class="relative w-64">
            <input
                type="text"
                placeholder="Cari Nama Pelanggan"
                class="w-full pl-10 pr-4 py-2 border rounded-full focus:outline-none focus:ring-2 focus:ring-accent-gold"
                id="searchPelanggan">
            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>

        <button
            class="bg-accent-gold text-white rounded-full p-2 text-xl font-bold w-10 h-10 flex items-center justify-center"
            onclick="openModal('addPesananModal')">
            +
        </button>
    </div>

    <?php if (isset($errorMessage)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline"><?= htmlspecialchars($errorMessage) ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Nota</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pelanggan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pesanan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pesanan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Meja</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="pesananTableBody">
                <?php $no = 1; ?>
                <?php if (empty($pesanan_pelanggan) && !isset($errorMessage)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada pesanan.</td>
                    </tr>
                <?php elseif (!empty($pesanan_pelanggan)): ?>
                    <?php foreach ($pesanan_pelanggan as $pesanan) : ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $no++ ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($pesanan['no_nota']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($pesanan['nama_pelanggan']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= htmlspecialchars($pesanan['pesanan'] ?? 'Detail belum dimuat') ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. <?= number_format($pesanan['harga_pesanan'] ?? 0, 0, ',', '.') ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($pesanan['no_meja'] ?? '-') ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button
                                    class="bg-info-blue hover:bg-blue-600 text-white p-2 rounded-md mr-2"
                                    onclick="openDetailOrderModal('<?= htmlspecialchars($pesanan['no_nota']) ?>')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </button>
                                <button
                                    class="bg-success-green hover:bg-green-600 text-white p-2 rounded-md"
                                    onclick="openPembayaranModal('<?= htmlspecialchars($pesanan['no_nota']) ?>', '<?= htmlspecialchars($pesanan['nama_pelanggan']) ?>', '<?= htmlspecialchars($pesanan['harga_pesanan'] ?? 0) ?>', '<?= htmlspecialchars($pesanan['no_meja'] ?? '') ?>')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
// --- Sertakan Modal HTML untuk Pesanan ---
include_once __DIR__ . '/../includes/modal_detail_order.php';
include_once __DIR__ . '/../includes/modal_add_pesanan.php';
include_once __DIR__ . '/../includes/modal_delete_pesanan_confirm.php'; // Hapus pesanan juga ada di DDPL
include_once __DIR__ . '/../includes/modal_pembayaran.php'; // Modal pembayaran
?>

<script src="js/script.js"></script>
</body>

</html>