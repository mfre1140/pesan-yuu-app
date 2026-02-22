<?php
// includes/sidebar.php
// Mengambil nama file PHP saat ini untuk menandai menu yang aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="w-64 bg-primary-krem p-6 shadow-lg">
    <div class="mb-8 text-center">
        <img src="img/logo_pesanyuu.png" alt="Logo Pesan yUU" class="w-32 mx-auto">
    </div>
    <nav>
        <ul>
            <li class="mb-4">
                <a href="pesanan.php" class="flex items-center p-2 rounded-lg <?= ($current_page == 'pesanan.php' ? 'bg-white text-accent-gold shadow-md' : 'text-gray-700 hover:bg-gray-200') ?> font-semibold transition duration-200 no-underline">
                    <i class="bi bi-basket-fill w-6 h-6 mr-3"></i> Pesanan Pelanggan
                </a>
            </li>
            <li class="mb-4">
                <a href="menu.php" class="flex items-center p-2 rounded-lg <?= ($current_page == 'menu.php' ? 'bg-white text-accent-gold shadow-md' : 'text-gray-700 hover:bg-gray-200') ?> font-semibold transition duration-200 no-underline">
                    <i class="bi bi-book-fill w-6 h-6 mr-3"></i> Menu
                </a>
            </li>
            <li class="mb-4">
                <a href="meja.php" class="flex items-center p-2 rounded-lg <?= ($current_page == 'meja.php' ? 'bg-white text-accent-gold shadow-md' : 'text-gray-700 hover:bg-gray-200') ?> font-semibold transition duration-200 no-underline">
                    <i class="bi bi-tablet-landscape-fill w-6 h-6 mr-3"></i> Meja
                </a>
            </li>
            <li class="mb-4">
                <a href="bahanbaku.php" class="flex items-center p-2 rounded-lg <?= ($current_page == 'bahanbaku.php' ? 'bg-white text-accent-gold shadow-md' : 'text-gray-700 hover:bg-gray-200') ?> font-semibold transition duration-200 no-underline">
                    <i class="bi bi-box-seam-fill w-6 h-6 mr-3"></i> Bahan Baku
                </a>
            </li>
            <li class="mb-4">
                <a href="laporankeuangan.php" class="flex items-center p-2 rounded-lg <?= ($current_page == 'laporankeuangan.php' ? 'bg-white text-accent-gold shadow-md' : 'text-gray-700 hover:bg-gray-200') ?> font-semibold transition duration-200 no-underline">
                    <i class="bi bi-file-earmark-bar-graph-fill w-6 h-6 mr-3"></i> Laporan Keuangan
                </a>
            </li>
        </ul>
    </nav>
</aside>