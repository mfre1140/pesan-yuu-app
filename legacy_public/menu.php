<?php
// public/menu.php

// Set judul halaman untuk digunakan di header
$pageTitle = 'Mengelola Menu - Pesan yUU';

// Sertakan file koneksi database
include_once __DIR__ . '/../config/database.php';

// Sertakan header HTML
include_once __DIR__ . '/../includes/header.php';

// Sertakan sidebar navigasi
include_once __DIR__ . '/../includes/sidebar.php';

// --- Logika PHP untuk Mengambil Data Menu ---
$conn = null; // Inisialisasi koneksi sebagai null
$menus = []; // Inisialisasi array untuk menyimpan data menu
$errorMessage = null; // Inisialisasi pesan error

try {
    $conn = getDbConnection(); // Mendapatkan koneksi database

    // Query SQL untuk mengambil semua data dari tabel Menu
    // Kolom 'stok' diasumsikan sudah ada di tabel Anda
    $sql = "SELECT kode_menu, nama_menu, kategori, harga, stok FROM Menu ORDER BY kode_menu ASC";
    $result = $conn->query($sql); // Eksekusi query

    if ($result === false) {
        // Penanganan error jika query gagal
        throw new Exception("Error saat menjalankan query: " . $conn->error);
    }

    if ($result->num_rows > 0) {
        // Jika ada data, ambil setiap baris dan masukkan ke array $menus
        while ($row = $result->fetch_assoc()) {
            $menus[] = $row;
        }
    }
} catch (Exception $e) {
    // Tangani error koneksi atau query
    error_log($e->getMessage()); // Catat error ke log server
    // Tampilkan pesan error yang lebih ramah pengguna
    $errorMessage = "Terjadi masalah saat memuat data menu. Silakan coba lagi nanti. (" . $e->getMessage() . ")";
    // Anda bisa tambahkan log error ke konsol browser untuk debugging selama pengembangan
    echo "<script>console.error('PHP Error: " . addslashes($e->getMessage()) . "');</script>";
} finally {
    // Pastikan koneksi database ditutup, baik berhasil atau gagal
    if ($conn) {
        $conn->close();
    }
}
?>

<main class="flex-1 p-8 bg-gray-100">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Menu</h1>

    <div class="flex items-center justify-between mb-6"> <div class="relative w-64">
            <input
                type="text"
                placeholder="Cari Nama Menu"
                class="w-full pl-10 pr-4 py-2 border rounded-full focus:outline-none focus:ring-2 focus:ring-accent-gold"
                id="searchMenu">
            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>

        <button
            class="bg-accent-gold text-white rounded-full p-2 text-xl font-bold w-10 h-10 flex items-center justify-center"
            onclick="openModal('addMenuModal')">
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Menu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Menu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="menuTableBody">
                <?php $no = 1; // Inisialisasi nomor urut 
                ?>
                <?php if (empty($menus) && !isset($errorMessage)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data menu.</td>
                    </tr>
                <?php elseif (!empty($menus)): ?>
                    <?php foreach ($menus as $menu) : ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $no++ ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($menu['kode_menu']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($menu['nama_menu']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($menu['kategori']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. <?= number_format($menu['harga'], 0, ',', '.') ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($menu['stok']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-md mr-2"
                                    onclick="openEditMenuModal('<?= htmlspecialchars($menu['kode_menu']) ?>', '<?= htmlspecialchars($menu['nama_menu']) ?>', '<?= htmlspecialchars($menu['kategori']) ?>', '<?= htmlspecialchars($menu['harga']) ?>', '<?= htmlspecialchars($menu['stok']) ?>')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button
                                    class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md"
                                    onclick="openDeleteMenuModal('<?= htmlspecialchars($menu['kode_menu']) ?>', '<?= htmlspecialchars($menu['nama_menu']) ?>')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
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
// --- Sertakan Modal HTML ---
include_once __DIR__ . '/../includes/modal_add_menu.php';
include_once __DIR__ . '/../includes/modal_edit_menu.php';
include_once __DIR__ . '/../includes/modal_delete_confirm.php';
?>

<script src="js/script.js"></script>
</body>

</html>