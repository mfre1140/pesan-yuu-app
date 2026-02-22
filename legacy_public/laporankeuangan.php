<?php
// public/laporankeuangan.php

// Set judul halaman untuk digunakan di header
$pageTitle = 'Laporan Keuangan - Pesan yUU';

// Sertakan file koneksi database
include_once __DIR__ . '/../config/database.php';

// Sertakan header HTML
include_once __DIR__ . '/../includes/header.php';

// Sertakan sidebar navigasi
include_once __DIR__ . '/../includes/sidebar.php';

// --- Logika PHP untuk Mengambil Data Laporan Keuangan ---
$conn = null;
$laporan_data = [];
$summary = [
    'pemasukan' => 0,
    'pengeluaran' => 0,
    'profit' => 0
];
$errorMessage = null;

// Ambil parameter filter dari URL jika ada
$startDate = $_GET['start_date'] ?? date('Y-m-01'); // Default awal bulan ini
$endDate = $_GET['end_date'] ?? date('Y-m-d');     // Default hari ini
$categoryFilter = $_GET['category'] ?? ''; // Default semua kategori

try {
    $conn = getDbConnection();

    // Mengambil data dari Struk_Transaksi (Pemasukan)
    $sql_pemasukan = "SELECT no_resi AS id, 'Penjualan' AS keterangan, total AS harga, DATE(waktu_transaksi) AS tanggal, 'Pemasukan' AS kategori FROM Struk_Transaksi WHERE 1=1";
    $params_pemasukan = [];
    $types_pemasukan = "";

    // Filter tanggal untuk pemasukan
    if ($startDate) {
        $sql_pemasukan .= " AND DATE(waktu_transaksi) >= ?";
        $params_pemasukan[] = $startDate;
        $types_pemasukan .= "s";
    }
    if ($endDate) {
        $sql_pemasukan .= " AND DATE(waktu_transaksi) <= ?";
        $params_pemasukan[] = $endDate;
        $types_pemasukan .= "s";
    }
    // Filter kategori jika 'Pemasukan' dipilih
    if ($categoryFilter === '' || $categoryFilter === 'Pemasukan') {
        $stmt_pemasukan = $conn->prepare($sql_pemasukan);
        if ($params_pemasukan) {
            $stmt_pemasukan->bind_param($types_pemasukan, ...$params_pemasukan);
        }
        $stmt_pemasukan->execute();
        $result_pemasukan = $stmt_pemasukan->get_result();
        while ($row = $result_pemasukan->fetch_assoc()) {
            $laporan_data[] = $row;
            $summary['pemasukan'] += $row['harga'];
        }
    }

    // Mengambil data dari Laporan_Keuangan (Pengeluaran/Pemasukan Manual)
    // HANYA JIKA TABEL LAPORAN_KEUANGAN SUDAH ADA
    $sql_manual = "SELECT id, keterangan, harga, tanggal, kategori FROM Laporan_Keuangan WHERE 1=1";
    $params_manual = [];
    $types_manual = "";

    // Filter tanggal untuk laporan manual
    if ($startDate) {
        $sql_manual .= " AND tanggal >= ?";
        $params_manual[] = $startDate;
        $types_manual .= "s";
    }
    if ($endDate) {
        $sql_manual .= " AND tanggal <= ?";
        $params_manual[] = $endDate;
        $types_manual .= "s";
    }
    // Filter kategori untuk laporan manual
    if ($categoryFilter !== '') {
        $sql_manual .= " AND kategori = ?";
        $params_manual[] = $categoryFilter;
        $types_manual .= "s";
    }

    // Cek apakah tabel Laporan_Keuangan ada sebelum di query
    $tableExists = $conn->query("SHOW TABLES LIKE 'Laporan_Keuangan'")->num_rows > 0;

    if ($tableExists) {
        $stmt_manual = $conn->prepare($sql_manual);
        if ($params_manual) {
            $stmt_manual->bind_param($types_manual, ...$params_manual);
        }
        $stmt_manual->execute();
        $result_manual = $stmt_manual->get_result();
        while ($row = $result_manual->fetch_assoc()) {
            $laporan_data[] = $row;
            if ($row['kategori'] === 'Pemasukan') {
                $summary['pemasukan'] += $row['harga'];
            } elseif ($row['kategori'] === 'Pengeluaran') {
                $summary['pengeluaran'] += $row['harga'];
            }
        }
    }

    // Urutkan semua data laporan berdasarkan tanggal (terbaru ke terlama)
    usort($laporan_data, function ($a, $b) {
        return strtotime($b['tanggal']) - strtotime($a['tanggal']);
    });

    $summary['profit'] = $summary['pemasukan'] - $summary['pengeluaran'];
} catch (Exception $e) {
    error_log($e->getMessage());
    $errorMessage = "Terjadi masalah saat memuat laporan keuangan. Silakan coba lagi nanti. (" . $e->getMessage() . ")";
    echo "<script>console.error('PHP Error: " . addslashes($e->getMessage()) . "');</script>";
} finally {
    if ($conn) {
        $conn->close();
    }
}
?>

<main class="flex-1 p-8 bg-gray-100">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Laporan Keuangan</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-yellow-600 text-white p-6 rounded-lg shadow-md flex flex-col items-center justify-center">
            <p class="text-sm">PEMASUKAN</p>
            <p class="text-3xl font-bold">Rp. <?= number_format($summary['pemasukan'], 0, ',', '.') ?></p>
            <p class="text-xs">Per Hari Ini <?= date('d/m/Y') ?></p>
        </div>
        <div class="bg-red-600 text-white p-6 rounded-lg shadow-md flex flex-col items-center justify-center">
            <p class="text-sm">PENGELUARAN</p>
            <p class="text-3xl font-bold">Rp. <?= number_format($summary['pengeluaran'], 0, ',', '.') ?></p>
            <p class="text-xs">Per Hari Ini <?= date('d/m/Y') ?></p>
        </div>
        <div class="bg-green-600 text-white p-6 rounded-lg shadow-md flex flex-col items-center justify-center">
            <p class="text-sm">PROFIT</p>
            <p class="text-3xl font-bold">Rp. <?= number_format($summary['profit'], 0, ',', '.') ?></p>
            <p class="text-xs">Per Hari Ini <?= date('d/m/Y') ?></p>
        </div>
    </div>

    <form method="GET" action="laporankeuangan.php" class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h2 class="text-xl font-bold mb-4">Filter Laporan Keuangan</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label for="start_date" class="block text-gray-700 text-sm font-bold mb-2">Mulai Tanggal:</label>
                <input type="date" name="start_date" id="start_date" class="w-full p-2 border rounded-md" value="<?= htmlspecialchars($startDate) ?>">
            </div>
            <div>
                <label for="end_date" class="block text-gray-700 text-sm font-bold mb-2">Sampai Tanggal:</label>
                <input type="date" name="end_date" id="end_date" class="w-full p-2 border rounded-md" value="<?= htmlspecialchars($endDate) ?>">
            </div>
            <div>
                <label for="category" class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
                <select name="category" id="category" class="w-full p-2 border rounded-md">
                    <option value="" <?= ($categoryFilter === '' ? 'selected' : '') ?>>-- Semua Kategori --</option>
                    <option value="Pemasukan" <?= ($categoryFilter === 'Pemasukan' ? 'selected' : '') ?>>Pemasukan</option>
                    <option value="Pengeluaran" <?= ($categoryFilter === 'Pengeluaran' ? 'selected' : '') ?>>Pengeluaran</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-accent-gold text-white py-2 px-4 rounded-md mr-2">Tampilkan</button>
                <button type="button" class="bg-accent-gold text-white rounded-full p-2 text-xl font-bold w-10 h-10 flex items-center justify-center" onclick="openModal('addLaporanKeuanganModal')">
                    +
                </button>
            </div>
        </div>
    </form>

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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pemasukan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengeluaran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="laporanTableBody">
                <?php $no = 1; ?>
                <?php if (empty($laporan_data) && !isset($errorMessage)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Tidak ada data laporan.</td>
                    </tr>
                <?php elseif (!empty($laporan_data)): ?>
                    <?php foreach ($laporan_data as $laporan) : ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $no++ ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($laporan['tanggal']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($laporan['keterangan']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($laporan['kategori']) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php if ($laporan['kategori'] === 'Pemasukan'): ?>
                                    Rp. <?= number_format($laporan['harga'], 0, ',', '.') ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php if ($laporan['kategori'] === 'Pengeluaran'): ?>
                                    Rp. <?= number_format($laporan['harga'], 0, ',', '.') ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <?php if ($laporan['kategori'] !== 'Penjualan'): // Hanya izinkan edit/hapus untuk entri manual 
                                ?>
                                    <button
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-md mr-2"
                                        onclick="openEditLaporanKeuanganModal('<?= htmlspecialchars($laporan['id']) ?>', '<?= htmlspecialchars($laporan['keterangan']) ?>', '<?= htmlspecialchars($laporan['harga']) ?>', '<?= htmlspecialchars($laporan['tanggal']) ?>', '<?= htmlspecialchars($laporan['kategori']) ?>')">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <button
                                        class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md"
                                        onclick="openDeleteLaporanKeuanganModal('<?= htmlspecialchars($laporan['id']) ?>')">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                <?php else: ?>
                                    <span class="text-gray-500 text-xs">Otomatis</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-right font-bold">Total</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">Rp. <?= number_format($summary['pemasukan'], 0, ',', '.') ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">Rp. <?= number_format($summary['pengeluaran'], 0, ',', '.') ?></td>
                        <td></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
// --- Sertakan Modal HTML untuk Laporan Keuangan ---
include_once __DIR__ . '/../includes/modal_add_laporan.php';
include_once __DIR__ . '/../includes/modal_edit_laporan.php';
include_once __DIR__ . '/../includes/modal_delete_laporan_confirm.php';
?>

<script src="js/script.js"></script>
</body>

</html>