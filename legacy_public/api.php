<?php
// public/api.php

// Header untuk mengizinkan CORS (Cross-Origin Resource Sharing)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Izinkan dari semua domain (untuk pengembangan)
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS'); // Metode HTTP yang diizinkan
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With'); // Header yang diizinkan

// Handle preflight request untuk CORS (permintaan OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200); // Respon OK untuk preflight
    exit(); // Hentikan eksekusi script
}

// Sertakan file koneksi database
include_once __DIR__ . '/../config/database.php';

$conn = null; // Inisialisasi variabel koneksi

try {
    $conn = getDbConnection(); // Dapatkan koneksi database

    // --- Perbaikan Utama untuk Membaca Query String dengan filter_input() ---
    // Baca metode HTTP asli dari query string (untuk PUT/DELETE yang dikirim via POST)
    $method = filter_input(INPUT_SERVER, 'REQUEST_METHOD', FILTER_UNSAFE_RAW); // Menggunakan filter_input
    if (isset($_GET['method'])) { // Jika method eksplisit ada di URL query string
        $method = strtoupper(filter_input(INPUT_GET, 'method', FILTER_UNSAFE_RAW)); // Menggunakan filter_input
    } else if (isset($_POST['_METHOD'])) { // Jika method disembunyikan di body POST (kurang umum dengan fetch API JSON)
        $method = strtoupper(filter_input(INPUT_POST, '_METHOD', FILTER_UNSAFE_RAW)); // Menggunakan filter_input
    }

    // Ambil resource dan ID dari query string
    $resource = filter_input(INPUT_GET, 'resource', FILTER_UNSAFE_RAW); // Menggunakan filter_input
    $id = filter_input(INPUT_GET, 'id', FILTER_UNSAFE_RAW);        // Menggunakan filter_input
    // --- AKHIR Perbaikan Utama ---

    // Routing: Panggil fungsi handler yang sesuai berdasarkan resource
    switch ($resource) {
        case 'menu':
            handleMenuRequest($method, $id, $conn);
            break;
        case 'pesanan':
            handlePesananRequest($method, $id, $conn);
            break;
        case 'detail_order':
            handleDetailOrderRequest($method, $id, $conn);
            break;
        case 'meja':
            handleMejaRequest($method, $id, $conn);
            break;
        case 'bahanbaku':
            handleBahanBakuRequest($method, $id, $conn);
            break;
        case 'laporankeuangan':
            handleLaporanKeuanganRequest($method, $id, $conn);
            break;
        case 'transaksi':
            handleTransaksiRequest($method, $id, $conn);
            break;
        default:
            http_response_code(404); // Respon Not Found jika resource tidak dikenal
            echo json_encode(['message' => 'Resource not found']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500); // Respon Internal Server Error untuk error tak terduga
    echo json_encode(['message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
    error_log("API Error: " . $e->getMessage()); // Catat error ke log PHP
} finally {
    if ($conn) {
        $conn->close(); // Pastikan koneksi database ditutup
    }
}


// --- Handler untuk Resource 'Menu' ---
function handleMenuRequest($method, $id, $conn)
{
    switch ($method) {
        case 'GET':
            if ($id) {
                $stmt = $conn->prepare("SELECT kode_menu, nama_menu, kategori, harga, stok FROM Menu WHERE kode_menu = ?");
                $stmt->bind_param("s", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                echo json_encode($result->fetch_assoc());
            } else {
                $searchTerm = filter_input(INPUT_GET, 'term', FILTER_UNSAFE_RAW) ?? ''; // Menggunakan filter_input
                if ($searchTerm) {
                    $stmt = $conn->prepare("SELECT kode_menu, nama_menu, kategori, harga, stok FROM Menu WHERE nama_menu LIKE ?");
                    $searchTerm = '%' . $searchTerm . '%';
                    $stmt->bind_param("s", $searchTerm);
                } else {
                    $stmt = $conn->prepare("SELECT kode_menu, nama_menu, kategori, harga, stok FROM Menu ORDER BY kode_menu ASC");
                }
                $stmt->execute();
                $result = $stmt->get_result();
                echo json_encode($result->fetch_all(MYSQLI_ASSOC));
            }
            break;
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);

            if (!isset($data['kode_menu'], $data['nama_menu'], $data['kategori'], $data['harga'], $data['stok'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data tidak lengkap. Harap isi semua bidang yang diperlukan.']);
                return;
            }

            $kode_menu = $data['kode_menu'];
            $nama_menu = $data['nama_menu'];
            $kategori = $data['kategori'];
            $harga = (int)$data['harga'];
            $stok = (int)$data['stok'];

            $checkStmt = $conn->prepare("SELECT kode_menu FROM Menu WHERE kode_menu = ?");
            $checkStmt->bind_param("s", $kode_menu);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            if ($checkResult->num_rows > 0) {
                http_response_code(409);
                echo json_encode(['message' => 'Kode menu sudah ada. Silakan gunakan kode lain.']);
                return;
            }

            $stmt = $conn->prepare("INSERT INTO Menu (kode_menu, nama_menu, kategori, harga, stok) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssid", $kode_menu, $nama_menu, $kategori, $harga, $stok);
            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(['message' => 'Menu berhasil ditambahkan']);
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menambahkan menu: ' . $stmt->error]);
            }
            break;
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['message' => 'Kode menu tidak disediakan untuk pembaruan.']);
                return;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['nama_menu'], $data['kategori'], $data['harga'], $data['stok'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data tidak lengkap. Harap isi semua bidang yang diperlukan.']);
                return;
            }
            $nama_menu = $data['nama_menu'];
            $kategori = $data['kategori'];
            $harga = (int)$data['harga'];
            $stok = (int)$data['stok'];
            $stmt = $conn->prepare("UPDATE Menu SET nama_menu = ?, kategori = ?, harga = ?, stok = ? WHERE kode_menu = ?");
            $stmt->bind_param("ssdis", $nama_menu, $kategori, $harga, $stok, $id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode(['message' => 'Menu berhasil diperbarui.']);
                } else {
                    http_response_code(404);
                    echo json_encode(['message' => 'Menu dengan kode tersebut tidak ditemukan atau tidak ada perubahan data.']);
                }
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal memperbarui menu: ' . $stmt->error]);
            }
            break;
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['message' => 'Kode menu tidak disediakan untuk penghapusan.']);
                return;
            }

            // Mulai transaksi
            $conn->begin_transaction();
            try {
                // 1. Hapus entri terkait di Detail_Order terlebih dahulu
                $stmt_delete_detail = $conn->prepare("DELETE FROM Detail_Order WHERE kode_menu = ?");
                $stmt_delete_detail->bind_param("s", $id);
                if (!$stmt_delete_detail->execute()) {
                    throw new Exception("Gagal menghapus detail order terkait: " . $stmt_delete_detail->error);
                }

                // 2. Kemudian hapus menu dari tabel Menu
                $stmt = $conn->prepare("DELETE FROM Menu WHERE kode_menu = ?");
                $stmt->bind_param("s", $id);
                if ($stmt->execute()) {
                    if ($stmt->affected_rows > 0) {
                        $conn->commit(); // Commit transaksi jika kedua operasi berhasil
                        echo json_encode(['message' => 'Menu berhasil dihapus.']);
                    } else {
                        $conn->rollback(); // Rollback jika menu tidak ditemukan
                        http_response_code(404);
                        echo json_encode(['message' => 'Menu dengan kode tersebut tidak ditemukan.']);
                    }
                } else {
                    throw new Exception("Gagal menghapus menu: " . $stmt->error); // Biarkan catch block menangani ini
                }
            } catch (Exception $e) {
                $conn->rollback(); // Rollback transaksi jika terjadi error
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menghapus menu: ' . $e->getMessage()]);
                error_log("Menu Delete Error: " . $e->getMessage()); // Catat error yang lebih spesifik
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['message' => 'Method Not Allowed']);
            break;
    }
}


// --- Handler untuk Resource 'Pesanan' ---
function handlePesananRequest($method, $id, $conn)
{
    switch ($method) {
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);

            if (!isset($data['no_nota'], $data['nama_pelanggan'], $data['no_meja'], $data['items']) || !is_array($data['items'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data pesanan tidak lengkap atau format salah.']);
                return;
            }

            $no_nota = $data['no_nota'];
            $nama_pelanggan = $data['nama_pelanggan'];
            $no_meja = (int)$data['no_meja'];
            $order_items = $data['items'];
            $total_harga_pesanan = 0;
            $total_jumlah_item = 0;

            $conn->begin_transaction();

            try {
                // 1. Masukkan ke Nota_Pemesanan
                $checkStmt = $conn->prepare("SELECT no_nota FROM Nota_Pemesanan WHERE no_nota = ?");
                $checkStmt->bind_param("s", $no_nota);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();
                if ($checkResult->num_rows > 0) {
                    throw new Exception("Nomor nota sudah ada. Gunakan nomor lain.");
                }

                foreach ($order_items as $item) {
                    $total_harga_pesanan += (int)$item['harga'] * (int)$item['jumlah'];
                    $total_jumlah_item += (int)$item['jumlah'];
                }

                $pesanan_ringkasan_arr = [];
                foreach ($order_items as $item) {
                    $pesanan_ringkasan_arr[] = $item['nama_menu'] . ' (' . $item['jumlah'] . 'x)';
                }
                $pesanan_ringkasan = implode(', ', $pesanan_ringkasan_arr);
                if (strlen($pesanan_ringkasan) > 255) {
                    $pesanan_ringkasan = substr($pesanan_ringkasan, 0, 252) . '...';
                }


                $stmt = $conn->prepare("INSERT INTO Nota_Pemesanan (no_nota, nama_pelanggan, pesanan, harga_pesanan, jumlah, no_meja) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssiii", $no_nota, $nama_pelanggan, $pesanan_ringkasan, $total_harga_pesanan, $total_jumlah_item, $no_meja);
                if (!$stmt->execute()) {
                    throw new Exception("Gagal menyimpan nota pesanan: " . $stmt->error);
                }

                // 2. Masukkan ke Detail_Order untuk setiap item
                $stmt_detail = $conn->prepare("INSERT INTO Detail_Order (no_order, waktu_order, no_nota, kode_menu, jumlah_pesanan) VALUES (?, NOW(), ?, ?, ?)");
                foreach ($order_items as $item) {
                    $unique_id_part = str_replace('.', '', microtime(true));
                    $no_order_detail = 'DO_' . $no_nota . '_' . $item['kode_menu'] . '_' . $unique_id_part . '_' . mt_rand(1000, 9999);

                    $kode_menu = $item['kode_menu'];
                    $jumlah_pesanan = (int)$item['jumlah'];

                    $stmt_detail->bind_param("sssi", $no_order_detail, $no_nota, $kode_menu, $jumlah_pesanan);
                    if (!$stmt_detail->execute()) {
                        throw new Exception("Gagal menyimpan detail order untuk menu " . $kode_menu . ": " . $stmt_detail->error);
                    }

                    // --- Kurangi stok menu di sini ---
                    $check_stok_stmt = $conn->prepare("SELECT stok FROM Menu WHERE kode_menu = ?");
                    $check_stok_stmt->bind_param("s", $kode_menu);
                    $check_stok_stmt->execute();
                    $stok_result = $check_stok_stmt->get_result();
                    $current_stok = $stok_result->fetch_assoc()['stok'] ?? 0;

                    if ($current_stok < $jumlah_pesanan) {
                        throw new Exception("Stok untuk menu " . $item['nama_menu'] . " tidak cukup. Tersedia: " . $current_stok);
                    }

                    $update_stok_menu_stmt = $conn->prepare("UPDATE Menu SET stok = stok - ? WHERE kode_menu = ?");
                    $update_stok_menu_stmt->bind_param("is", $jumlah_pesanan, $kode_menu);
                    if (!$update_stok_menu_stmt->execute()) {
                        throw new Exception("Gagal mengurangi stok untuk menu " . $item['nama_menu'] . ": " . $update_stok_menu_stmt->error);
                    }
                }
                
                // Update status meja menjadi 'Terisi'
                $stmt_update_meja = $conn->prepare("UPDATE Meja SET status_meja = 'Terisi' WHERE no_meja = ?");
                $stmt_update_meja->bind_param("i", $no_meja);
                if (!$stmt_update_meja->execute()) {
                    throw new Exception("Gagal memperbarui status meja: " . $stmt_update_meja->error);
                }


                $conn->commit();
                http_response_code(201);
                echo json_encode(['message' => 'Pesanan berhasil ditambahkan', 'no_nota' => $no_nota]);

            } catch (Exception $e) {
                $conn->rollback();
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menambahkan pesanan: ' . $e->getMessage()]);
            }
            break;

        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['message' => 'Nomor nota tidak disediakan untuk penghapusan.']);
                return;
            }

            $conn->begin_transaction();
            try {
                // Sebelum menghapus detail order, kembalikan stok menu
                $get_items_stmt = $conn->prepare("SELECT kode_menu, jumlah_pesanan FROM Detail_Order WHERE no_nota = ?");
                $get_items_stmt->bind_param("s", $id);
                $get_items_stmt->execute();
                $items_to_restore = $get_items_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

                foreach ($items_to_restore as $item) {
                    $update_stok_stmt = $conn->prepare("UPDATE Menu SET stok = stok + ? WHERE kode_menu = ?");
                    $update_stok_stmt->bind_param("is", $item['jumlah_pesanan'], $item['kode_menu']);
                    $update_stok_stmt->execute();
                }

                // Hapus detail order terkait
                $stmt_detail = $conn->prepare("DELETE FROM Detail_Order WHERE no_nota = ?");
                $stmt_detail->bind_param("s", $id);
                if (!$stmt_detail->execute()) {
                    throw new Exception("Gagal menghapus detail order: " . $stmt_detail->error);
                }

                // Hapus nota pesanan
                $stmt_nota = $conn->prepare("DELETE FROM Nota_Pemesanan WHERE no_nota = ?");
                $stmt_nota->bind_param("s", $id);
                if (!$stmt_nota->execute()) {
                    throw new Exception("Gagal menghapus nota pesanan: " . $stmt_nota->error);
                }

                if ($stmt_nota->affected_rows > 0) {
                    // Ambil nomor meja yang terkait dengan nota yang dihapus
                    // Perbaikan: Ambil no_meja sebelum Nota_Pemesanan dihapus
                    // Karena Nota_Pemesanan sudah dihapus, kita tidak bisa lagi mengambil no_meja dari sana.
                    // SOLUSI UNTUK UPDATE MEJA JIKA NOTA DIHAPUS:
                    // Meja harus diupdate dari transaksi pembayaran, BUKAN dari penghapusan nota.
                    // Karena penghapusan nota bisa jadi karena kesalahan input, bukan pembatalan pembayaran.
                    // Jika Nota_Pemesanan dihapus dan sebelumnya meja sudah terisi, meja akan tetap 'terisi' jika tidak ada update dari pembayaran.
                    // Disarankan: Pisahkan logic status meja ke handler transaksi atau buat API khusus untuk status meja.
                    // Untuk konsistensi saat ini, saya hapus baris yang mencari meja dari nota yang sudah dihapus.
                    // Jika Anda ingin mengupdate status meja saat nota dihapus, Anda harus ambil `no_meja` dari Nota_Pemesanan *sebelum* `DELETE FROM Nota_Pemesanan`.

                    $conn->commit();
                    echo json_encode(['message' => 'Pesanan berhasil dihapus.']);
                } else {
                    $conn->rollback();
                    http_response_code(404);
                    echo json_encode(['message' => 'Pesanan dengan nomor nota tersebut tidak ditemukan.']);
                }
            } catch (Exception $e) {
                $conn->rollback();
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menghapus pesanan: ' . $e->getMessage()]);
            }
            break;

        case 'GET': // Untuk mencari pesanan
            $searchTerm = filter_input(INPUT_GET, 'term', FILTER_UNSAFE_RAW) ?? '';
            if ($searchTerm) {
                $stmt = $conn->prepare("SELECT no_nota, nama_pelanggan, pesanan, harga_pesanan, jumlah, no_meja FROM Nota_Pemesanan WHERE nama_pelanggan LIKE ? ORDER BY no_nota DESC");
                $searchTerm = '%' . $searchTerm . '%';
                $stmt->bind_param("s", $searchTerm);
            } else {
                $stmt = $conn->prepare("SELECT no_nota, nama_pelanggan, pesanan, harga_pesanan, jumlah, no_meja FROM Nota_Pemesanan ORDER BY no_nota DESC");
            }
            $stmt->execute();
            $result = $stmt->get_result();
            echo json_encode($result->fetch_all(MYSQLI_ASSOC));
            break;

        default:
            http_response_code(405);
            echo json_encode(['message' => 'Method Not Allowed']);
            break;
    }
    
}


// --- New: Handle Detail Order API Requests ---
function handleDetailOrderRequest($method, $no_nota, $conn)
{
    if ($method === 'GET' && $no_nota) {
        try {
            $nota_info = null;
            $order_items = [];

            // Fetch nota info
            $stmt_nota = $conn->prepare("SELECT no_nota, nama_pelanggan, harga_pesanan, no_meja FROM Nota_Pemesanan WHERE no_nota = ?");
            $stmt_nota->bind_param("s", $no_nota);
            $stmt_nota->execute();
            $result_nota = $stmt_nota->get_result();
            if ($result_nota->num_rows > 0) {
                $nota_info = $result_nota->fetch_assoc();
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Nota pesanan tidak ditemukan.']);
                return;
            }

            // Fetch order items with menu details
            $stmt_items = $conn->prepare("SELECT do.jumlah_pesanan, m.nama_menu, m.harga, m.kode_menu FROM Detail_Order do JOIN Menu m ON do.kode_menu = m.kode_menu WHERE do.no_nota = ?");
            $stmt_items->bind_param("s", $no_nota);
            $stmt_items->execute();
            $result_items = $stmt_items->get_result();
            while ($row_item = $result_items->fetch_assoc()) {
                $order_items[] = $row_item;
            }

            echo json_encode([
                'nota_info' => $nota_info,
                'order_items' => $order_items
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['message' => 'Gagal memuat detail order: ' . $e->getMessage()]);
            error_log("API Error (Detail Order): " . $e->getMessage());
        }
    } else {
        http_response_code(405);
        echo json_encode(['message' => 'Method Not Allowed or Missing ID']);
    }
}


// --- New: Handle Transaksi/Pembayaran API Requests ---
function handleTransaksiRequest($method, $id, $conn)
{
    switch ($method) {
        case 'POST': // Untuk menyimpan transaksi pembayaran
            $data = json_decode(file_get_contents('php://input'), true);

            if (!isset($data['no_nota'], $data['metode_pembayaran'], $data['total'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data pembayaran tidak lengkap.']);
                return;
            }

            $no_nota = $data['no_nota'];
            $metode_pembayaran = $data['metode_pembayaran'];
            $total = (int)$data['total'];
            $status = "Selesai"; // Default status setelah pembayaran

            // Generate no_resi unik
            $no_resi = 'TRX' . uniqid();

            // Mulai transaksi database
            $conn->begin_transaction();
            try {
                // 1. Masukkan ke Struk_Transaksi
                // Pastikan kolom waktu_transaksi ada di tabel Struk_Transaksi
                $stmt = $conn->prepare("INSERT INTO Struk_Transaksi (no_resi, status, metode_pembayaran, total, no_nota, waktu_transaksi) VALUES (?, ?, ?, ?, ?, NOW())");
                $stmt->bind_param("sssis", $no_resi, $status, $metode_pembayaran, $total, $no_nota);
                if (!$stmt->execute()) {
                    throw new Exception("Gagal menyimpan transaksi: " . $stmt->error);
                }

                // 2. Update status meja menjadi 'Tersedia' setelah pembayaran selesai
                // Pertama, ambil no_meja dari Nota_Pemesanan
                $stmt_get_meja = $conn->prepare("SELECT no_meja FROM Nota_Pemesanan WHERE no_nota = ?");
                $stmt_get_meja->bind_param("s", $no_nota);
                $stmt_get_meja->execute();
                $result_meja = $stmt_get_meja->get_result();
                $meja_row = $result_meja->fetch_assoc();
                $no_meja_terkait = $meja_row['no_meja'] ?? null;

                if ($no_meja_terkait) {
                    $stmt_update_meja = $conn->prepare("UPDATE Meja SET status_meja = 'Tersedia' WHERE no_meja = ?");
                    $stmt_update_meja->bind_param("i", $no_meja_terkait);
                    if (!$stmt_update_meja->execute()) {
                        throw new Exception("Gagal memperbarui status meja: " . $stmt_update_meja->error);
                    }
                }

                $conn->commit();
                http_response_code(201);
                echo json_encode(['message' => 'Pembayaran berhasil. Struk berhasil dicetak.', 'no_resi' => $no_resi, 'no_nota' => $no_nota, 'metode_pembayaran' => $metode_pembayaran, 'total_bayar' => $total]);
            } catch (Exception $e) {
                $conn->rollback();
                http_response_code(500);
                echo json_encode(['message' => 'Gagal memproses pembayaran: ' . $e->getMessage()]);
            }
            break;
        // GET, PUT, DELETE untuk transaksi jika dibutuhkan
        default:
            http_response_code(405);
            echo json_encode(['message' => 'Method Not Allowed']);
            break;
    }
}


// --- Handler untuk Resource 'Meja' ---
function handleMejaRequest($method, $id, $conn) {
    switch ($method) {
        case 'GET':
            if ($id) {
                $stmt = $conn->prepare("SELECT no_meja, kapasitas, status_meja FROM Meja WHERE no_meja = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                echo json_encode($result->fetch_assoc());
            } else {
                $searchTerm = filter_input(INPUT_GET, 'term', FILTER_UNSAFE_RAW) ?? '';
                if ($searchTerm) {
                    $stmt = $conn->prepare("SELECT no_meja, kapasitas, status_meja FROM Meja WHERE no_meja LIKE ? ORDER BY no_meja ASC");
                    $searchTerm = '%' . $searchTerm . '%';
                    $stmt->bind_param("s", $searchTerm);
                } else {
                    $stmt = $conn->prepare("SELECT no_meja, kapasitas, status_meja FROM Meja ORDER BY no_meja ASC");
                }
                $stmt->execute();
                $result = $stmt->get_result();
                echo json_encode($result->fetch_all(MYSQLI_ASSOC));
            }
            break;
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['no_meja'], $data['kapasitas'], $data['status_meja'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data meja tidak lengkap.']);
                return;
            }
            $no_meja = (int)$data['no_meja'];
            $kapasitas = $data['kapasitas'];
            $status_meja = $data['status_meja'];

            $checkStmt = $conn->prepare("SELECT no_meja FROM Meja WHERE no_meja = ?");
            $checkStmt->bind_param("i", $no_meja);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            if ($checkResult->num_rows > 0) {
                http_response_code(409);
                echo json_encode(['message' => 'Nomor meja sudah ada.']);
                return;
            }

            $stmt = $conn->prepare("INSERT INTO Meja (no_meja, kapasitas, status_meja) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $no_meja, $kapasitas, $status_meja);
            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(['message' => 'Meja berhasil ditambahkan.']);
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menambahkan meja: ' . $stmt->error]);
            }
            break;
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['message' => 'Nomor meja tidak disediakan untuk pembaruan.']);
                return;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['kapasitas'], $data['status_meja'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data meja tidak lengkap.']);
                return;
            }
            $kapasitas = $data['kapasitas'];
            $status_meja = $data['status_meja'];
            $stmt = $conn->prepare("UPDATE Meja SET kapasitas = ?, status_meja = ? WHERE no_meja = ?");
            $stmt->bind_param("ssi", $kapasitas, $status_meja, $id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode(['message' => 'Meja berhasil diperbarui.']);
                } else {
                    http_response_code(404);
                    echo json_encode(['message' => 'Meja tidak ditemukan atau tidak ada perubahan.']);
                }
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal memperbarui meja: ' . $stmt->error]);
            }
            break;
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['message' => 'Nomor meja tidak disediakan untuk penghapusan.']);
                return;
            }
            $stmt = $conn->prepare("DELETE FROM Meja WHERE no_meja = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode(['message' => 'Meja berhasil dihapus.']);
                } else {
                    http_response_code(404);
                    echo json_encode(['message' => 'Meja tidak ditemukan.']);
                }
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menghapus meja: ' . $stmt->error]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['message' => 'Method Not Allowed']);
            break;
    }
}


// --- Handler untuk Resource 'BahanBaku' ---
function handleBahanBakuRequest($method, $id, $conn) {
    switch ($method) {
        case 'GET':
            if ($id) {
                $stmt = $conn->prepare("SELECT kode_bahan, nama_bahan, jumlah, tanggal_restock FROM Bahan_Baku WHERE kode_bahan = ?");
                $stmt->bind_param("s", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                echo json_encode($result->fetch_assoc());
            } else {
                $searchTerm = filter_input(INPUT_GET, 'term', FILTER_UNSAFE_RAW) ?? '';
                if ($searchTerm) {
                    $stmt = $conn->prepare("SELECT kode_bahan, nama_bahan, jumlah, tanggal_restock FROM Bahan_Baku WHERE nama_bahan LIKE ? ORDER BY kode_bahan ASC");
                    $searchTerm = '%' . $searchTerm . '%';
                    $stmt->bind_param("s", $searchTerm);
                } else {
                    $stmt = $conn->prepare("SELECT kode_bahan, nama_bahan, jumlah, tanggal_restock FROM Bahan_Baku ORDER BY kode_bahan ASC");
                }
                $stmt->execute();
                $result = $stmt->get_result();
                echo json_encode($result->fetch_all(MYSQLI_ASSOC));
            }
            break;
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['kode_bahan'], $data['nama_bahan'], $data['jumlah'], $data['tanggal_restock'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data bahan baku tidak lengkap.']);
                return;
            }
            $kode_bahan = $data['kode_bahan'];
            $nama_bahan = $data['nama_bahan'];
            $jumlah = (int)$data['jumlah'];
            $tanggal_restock = $data['tanggal_restock'];

            $checkStmt = $conn->prepare("SELECT kode_bahan FROM Bahan_Baku WHERE kode_bahan = ?");
            $checkStmt->bind_param("s", $kode_bahan);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            if ($checkResult->num_rows > 0) {
                http_response_code(409);
                echo json_encode(['message' => 'Kode bahan baku sudah ada.']);
                return;
            }

            $stmt = $conn->prepare("INSERT INTO Bahan_Baku (kode_bahan, nama_bahan, jumlah, tanggal_restock) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssis", $kode_bahan, $nama_bahan, $jumlah, $tanggal_restock);
            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(['message' => 'Bahan baku berhasil ditambahkan.']);
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menambahkan bahan baku: ' . $stmt->error]);
            }
            break;
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['message' => 'Kode bahan baku tidak disediakan untuk pembaruan.']);
                return;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['nama_bahan'], $data['jumlah'], $data['tanggal_restock'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data bahan baku tidak lengkap.']);
                return;
            }
            $nama_bahan = $data['nama_bahan'];
            $jumlah = (int)$data['jumlah'];
            $tanggal_restock = $data['tanggal_restock'];
            $stmt = $conn->prepare("UPDATE Bahan_Baku SET nama_bahan = ?, jumlah = ?, tanggal_restock = ? WHERE kode_bahan = ?");
            $stmt->bind_param("siss", $nama_bahan, $jumlah, $tanggal_restock, $id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode(['message' => 'Bahan baku berhasil diperbarui.']);
                } else {
                    http_response_code(404);
                    echo json_encode(['message' => 'Bahan baku tidak ditemukan atau tidak ada perubahan.']);
                }
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal memperbarui bahan baku: ' . $stmt->error]);
            }
            break;
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['message' => 'Kode bahan baku tidak disediakan untuk penghapusan.']);
                return;
            }
            $stmt = $conn->prepare("DELETE FROM Bahan_Baku WHERE kode_bahan = ?");
            $stmt->bind_param("s", $id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode(['message' => 'Bahan baku berhasil dihapus.']);
                } else {
                    http_response_code(404);
                    echo json_encode(['message' => 'Bahan baku tidak ditemukan.']);
                }
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menghapus bahan baku: ' . $stmt->error]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['message' => 'Method Not Allowed']);
            break;
    }
}

// --- Handler untuk Resource 'LaporanKeuangan' ---
function handleLaporanKeuanganRequest($method, $id, $conn) {
    switch ($method) {
        case 'GET':
            $startDate = filter_input(INPUT_GET, 'start_date', FILTER_UNSAFE_RAW) ?? null;
            $endDate = filter_input(INPUT_GET, 'end_date', FILTER_UNSAFE_RAW) ?? null;
            $category = filter_input(INPUT_GET, 'category', FILTER_UNSAFE_RAW) ?? null;

            $laporanData = [];
            $pemasukan = 0;
            $pengeluaran = 0;

            // 1. Ambil data dari Struk_Transaksi (Penjualan/Pemasukan Otomatis)
            $sql_penjualan = "SELECT no_resi AS id, 'Penjualan' AS keterangan, total AS harga, DATE(waktu_transaksi) AS tanggal, 'Pemasukan' AS kategori FROM Struk_Transaksi WHERE 1=1";
            $params_penjualan = [];
            $types_penjualan = "";

            if ($startDate) {
                $sql_penjualan .= " AND DATE(waktu_transaksi) >= ?";
                $params_penjualan[] = $startDate;
                $types_penjualan .= "s";
            }
            if ($endDate) {
                $sql_penjualan .= " AND DATE(waktu_transaksi) <= ?";
                $params_penjualan[] = $endDate;
                $types_penjualan .= "s";
            }

            if ($category === null || $category === '' || $category === 'Pemasukan') {
                $stmt_penjualan = $conn->prepare($sql_penjualan);
                if ($params_penjualan) {
                    $stmt_penjualan->bind_param($types_penjualan, ...$params_penjualan);
                }
                $stmt_penjualan->execute();
                $result_penjualan = $stmt_penjualan->get_result();
                while($row = $result_penjualan->fetch_assoc()) {
                    $laporanData[] = $row;
                    $pemasukan += $row['harga'];
                }
            }


            // 2. Ambil data dari Laporan_Keuangan (Pemasukan/Pengeluaran Manual)
            $tableExists = $conn->query("SHOW TABLES LIKE 'Laporan_Keuangan'")->num_rows > 0;

            if ($tableExists) {
                $sql_manual = "SELECT id, keterangan, harga, tanggal, kategori FROM Laporan_Keuangan WHERE 1=1";
                $params_manual = [];
                $types_manual = "";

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
                if ($category !== null && $category !== '') {
                    $sql_manual .= " AND kategori = ?";
                    $params_manual[] = $category;
                    $types_manual .= "s";
                }

                $stmt_manual = $conn->prepare($sql_manual);
                if ($params_manual) {
                    $stmt_manual->bind_param($types_manual, ...$params_manual);
                }
                $stmt_manual->execute();
                $result_manual = $stmt_manual->get_result();
                while($row = $result_manual->fetch_assoc()) {
                    $laporanData[] = $row; // Removed array_merge with editable_id as it's not consistently used
                    if ($row['kategori'] === 'Pemasukan') {
                        $pemasukan += $row['harga'];
                    } elseif ($row['kategori'] === 'Pengeluaran') {
                        $pengeluaran += $row['harga'];
                    }
                }
            }

            // Urutkan semua data laporan berdasarkan tanggal (terbaru ke terlama)
            usort($laporanData, function($a, $b) {
                return strtotime($b['tanggal']) - strtotime($a['tanggal']);
            });

            $profit = $pemasukan - $pengeluaran;

            echo json_encode([
                'data' => $laporanData,
                'summary' => [
                    'pemasukan' => $pemasukan,
                    'pengeluaran' => $pengeluaran,
                    'profit' => $profit
                ],
                'message' => 'Laporan keuangan berhasil dimuat.'
            ]);
            break;
        case 'POST': // Untuk menambahkan entri laporan keuangan manual
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['keterangan'], $data['harga'], $data['tanggal'], $data['kategori'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data laporan tidak lengkap.']);
                return;
            }
            $keterangan = $data['keterangan'];
            $harga = (int)$data['harga'];
            $tanggal = $data['tanggal'];
            $kategori = $data['kategori'];

            $tableExists = $conn->query("SHOW TABLES LIKE 'Laporan_Keuangan'")->num_rows > 0;
            if (!$tableExists) {
                    http_response_code(500);
                    echo json_encode(['message' => 'Tabel Laporan_Keuangan tidak ditemukan.']);
                    return;
            }

            $stmt = $conn->prepare("INSERT INTO Laporan_Keuangan (keterangan, harga, tanggal, kategori) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("siss", $keterangan, $harga, $tanggal, $kategori);
            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(['message' => 'Entri laporan keuangan berhasil ditambahkan.']);
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menambahkan entri laporan keuangan: ' . $stmt->error]);
            }
            break;
        case 'PUT': // Edit laporan keuangan manual
            if (!$id) {
                http_response_code(400);
                echo json_encode(['message' => 'ID laporan tidak disediakan untuk pembaruan.']);
                return;
            }
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['keterangan'], $data['harga'], $data['tanggal'], $data['kategori'])) {
                http_response_code(400);
                echo json_encode(['message' => 'Data laporan tidak lengkap.']);
                return;
            }
            $keterangan = $data['keterangan'];
            $harga = (int)$data['harga'];
            $tanggal = $data['tanggal'];
            $kategori = $data['kategori'];

            $tableExists = $conn->query("SHOW TABLES LIKE 'Laporan_Keuangan'")->num_rows > 0;
            if (!$tableExists) {
                    http_response_code(500);
                    echo json_encode(['message' => 'Tabel Laporan_Keuangan tidak ditemukan.']);
                    return;
            }

            $stmt = $conn->prepare("UPDATE Laporan_Keuangan SET keterangan = ?, harga = ?, tanggal = ?, kategori = ? WHERE id = ?");
            $stmt->bind_param("sissi", $keterangan, $harga, $tanggal, $kategori, $id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode(['message' => 'Entri laporan keuangan berhasil diperbarui.']);
                } else {
                    http_response_code(404);
                    echo json_encode(['message' => 'Entri laporan tidak ditemukan atau tidak ada perubahan.']);
                }
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal memperbarui entri laporan keuangan: ' . $stmt->error]);
            }
            break;
        case 'DELETE': // Hapus laporan keuangan manual
            if (!$id) {
                http_response_code(400);
                echo json_encode(['message' => 'ID laporan tidak disediakan untuk penghapusan.']);
                return;
            }
            $tableExists = $conn->query("SHOW TABLES LIKE 'Laporan_Keuangan'")->num_rows > 0;
            if (!$tableExists) {
                    http_response_code(500);
                    echo json_encode(['message' => 'Tabel Laporan_Keuangan tidak ditemukan.']);
                    return;
            }
            $stmt = $conn->prepare("DELETE FROM Laporan_Keuangan WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode(['message' => 'Entri laporan keuangan berhasil dihapus.']);
                } else {
                    http_response_code(404);
                    echo json_encode(['message' => 'Entri laporan tidak ditemukan.']);
                }
            } else {
                http_response_code(500);
                echo json_encode(['message' => 'Gagal menghapus entri laporan keuangan: ' . $stmt->error]);
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['message' => 'Method Not Allowed']);
            break;
    }
}