<?php
// public/meja.php

// Set judul halaman untuk digunakan di header
$pageTitle = 'Mengelola Meja - Pesan yUU';

// Sertakan file koneksi database
include_once __DIR__ . '/../config/database.php';

// Sertakan header HTML
include_once __DIR__ . '/../includes/header.php';

// Sertakan sidebar navigasi
include_once __DIR__ . '/../includes/sidebar.php';

// --- Logika PHP untuk Mengambil Data Meja ---
$conn = null;
$meja_list = []; // Inisialisasi array untuk menyimpan data meja
$errorMessage = null;

try {
    $conn = getDbConnection();

    // Query SQL untuk mengambil semua data dari tabel Meja
    $sql = "SELECT no_meja, kapasitas, status_meja FROM Meja ORDER BY no_meja ASC";
    $result = $conn->query($sql);

    if ($result === false) {
        throw new Exception("Error saat menjalankan query: " . $conn->error);
    }

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $meja_list[] = $row;
        }
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    $errorMessage = "Terjadi masalah saat memuat data meja. Silakan coba lagi nanti. (" . $e->getMessage() . ")";
    echo "<script>console.error('PHP Error: " . addslashes($e->getMessage()) . "');</script>";
} finally {
    if ($conn) {
        $conn->close();
    }
}
?>

<main class="flex-1 p-8 bg-gray-100">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Meja</h1>

    <div class="flex items-center justify-between mb-6">
        <div class="relative w-64">
            <input
                type="text"
                placeholder="Cari Nomor Meja"
                class="w-full pr-4 py-2 border rounded-full focus:outline-none focus:ring-2 focus:ring-accent-gold"
                id="searchMeja">
            <svg class="absolute text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        <button
            class="bg-accent-gold text-white rounded-full p-2 text-xl font-bold w-10 h-10 flex items-center justify-center"
            onclick="openModal('addMejaModal')">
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Meja</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kapasitas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status Meja</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="mejaTableBody">
                <?php $no = 1; ?>
                <?php if (empty($meja_list) && !isset($errorMessage)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data meja.</td>
                    </tr>
                <?php elseif (!empty($meja_list)): ?>
                    <?php foreach ($meja_list as $meja) : ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $no++ ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($meja['no_meja']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($meja['kapasitas']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php
                                $statusClass = '';
                                if ($meja['status_meja'] === 'Tersedia') {
                                    $statusClass = 'text-green-600 font-semibold';
                                } elseif ($meja['status_meja'] === 'Terisi') {
                                    $statusClass = 'text-red-600 font-semibold';
                                }
                                ?>
                                <span class="<?= $statusClass ?>"><?= htmlspecialchars($meja['status_meja']) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-md mr-2"
                                    onclick="openEditMejaModal('<?= htmlspecialchars($meja['no_meja']) ?>', '<?= htmlspecialchars($meja['kapasitas']) ?>', '<?= htmlspecialchars($meja['status_meja']) ?>')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button
                                    class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md"
                                    onclick="openDeleteMejaModal('<?= htmlspecialchars($meja['no_meja']) ?>')">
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
// --- Sertakan Modal HTML untuk Meja ---
include_once __DIR__ . '/../includes/modal_add_meja.php';
include_once __DIR__ . '/../includes/modal_edit_meja.php';
include_once __DIR__ . '/../includes/modal_delete_meja_confirm.php';
?>

<script src="js/script.js"></script>
</body>

</html>