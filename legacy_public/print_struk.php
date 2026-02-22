<?php
// public/print_struk.php

// Pastikan hanya bisa diakses via GET request dengan parameter yang sesuai
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !isset($_GET['no_nota'])) {
    http_response_code(400);
    echo "Permintaan tidak valid.";
    exit();
}

// Sertakan file koneksi database
include_once __DIR__ . '/../config/database.php';

$conn = null;
$nota_info = [];
$order_items = [];
$errorMessage = null;

$no_nota = $_GET['no_nota'] ?? '';
$nama_pelanggan = $_GET['nama_pelanggan'] ?? '';
$no_meja = $_GET['no_meja'] ?? '';
$total_bayar = floatval($_GET['total_bayar'] ?? 0);
$metode_pembayaran = $_GET['metode_pembayaran'] ?? 'Cash';

// Logika pembayaran dan kembalian
if (strtolower($metode_pembayaran) === 'qris') {
    $uang_pelanggan = $total_bayar;
    $kembalian = 0;
} else {
    $uang_pelanggan = floatval($_GET['uang_pelanggan'] ?? 0);
    $kembalian = max(0, $uang_pelanggan - $total_bayar);
}


// Default value for waktu_transaksi
$waktu_transaksi = date('Y-m-d H:i:s');

try {
    $conn = getDbConnection();

    // Ambil waktu_transaksi dari Struk_Transaksi
    $stmt_transaksi = $conn->prepare("SELECT waktu_transaksi FROM Struk_Transaksi WHERE no_nota = ?");
    $stmt_transaksi->bind_param("s", $no_nota);
    $stmt_transaksi->execute();
    $result_transaksi = $stmt_transaksi->get_result();
    if ($result_transaksi->num_rows > 0) {
        $transaksi_info = $result_transaksi->fetch_assoc();
        $waktu_transaksi = $transaksi_info['waktu_transaksi'];
    }

    // Ambil detail item pesanan dari Detail_Order JOIN Menu
    $stmt_items = $conn->prepare("SELECT do.jumlah_pesanan, m.nama_menu, m.harga FROM Detail_Order do JOIN Menu m ON do.kode_menu = m.kode_menu WHERE do.no_nota = ?");
    $stmt_items->bind_param("s", $no_nota);
    $stmt_items->execute();
    $result_items = $stmt_items->get_result();
    while ($row_item = $result_items->fetch_assoc()) {
        $order_items[] = $row_item;
    }

} catch (Exception $e) {
    error_log("Print Struk Error: " . $e->getMessage());
    $errorMessage = "Terjadi masalah saat memuat data struk: " . $e->getMessage();
} finally {
    if ($conn) {
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Pesan yUU</title>
    <style>
        body {
            font-family: 'Consolas', 'Courier New', monospace; /* Font monospasi untuk kesan struk */
            font-size: 12px;
            width: 80mm; /* Lebar standar untuk thermal printer (80mm) */
            margin: 0 auto;
            padding: 5mm;
        }
        .container {
            width: 100%;
            max-width: 80mm;
            margin: 0 auto;
            border: 1px solid white; /* Set to white so it doesn't show in print */
            box-sizing: border-box;
        }
        .header, .footer {
            text-align: center;
            margin-bottom: 10px;
        }
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .item-table th, .item-table td {
            padding: 2px 0;
            text-align: left;
            vertical-align: top;
        }
        /* Penyesuaian lebar kolom agar sejajar seperti contoh struk */
        .item-table td:nth-child(1) { /* Deskripsi */
            width: 50%;
        }
        .item-table td:nth-child(2) { /* Harga */
            width: 20%;
            text-align: right;
        }
        .item-table td:nth-child(3) { /* Jumlah */
            width: 10%;
            text-align: center; /* Sesuaikan agar 'x 1' di tengah */
        }
        .item-table td:nth-child(4) { /* Subtotal */
            width: 20%;
            text-align: right;
        }
        .separator {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 2px 0;
        }
        .summary-row .label {
            text-align: left;
            flex-basis: 70%;
        }
        .summary-row .value {
            text-align: right;
            flex-basis: 30%;
        }
        .final-amount {
            font-size: 14px;
            font-weight: bold;
        }
        .flex-container {
            display: flex;
            justify-content: space-between;
            width: 100%;
            margin-bottom: 2px;
        }
        .flex-container .left-col {
            text-align: left;
        }
        .flex-container .right-col {
            text-align: right;
        }

        @media print {
            body {
                width: auto;
                margin: 0;
                padding: 0;
            }
            .container {
                border: none;
            }
            /* Hilangkan margin footer yang mungkin mengganggu pemotongan kertas */
            .footer {
                margin-top: 10px; /* Atur ulang jika perlu */
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <div class="header">
            <h3>Pesan yUU</h3>
            <p>Jl. Contoh No. 123, Bandung</p>
            <p>Telp: 0812-3456-7890</p>
        </div>

        <div class="separator"></div>

        <div style="margin-bottom: 5px;">
            <div class="flex-container">
                <span class="left-col">No. Nota:</span>
                <span class="right-col"><?= htmlspecialchars($no_nota) ?></span>
            </div>
            <div class="flex-container">
                <span class="left-col">Pelanggan:</span>
                <span class="right-col"><?= htmlspecialchars($nama_pelanggan) ?></span>
            </div>
            <div class="flex-container">
                <span class="left-col">Meja:</span>
                <span class="right-col"><?= htmlspecialchars($no_meja) ?></span>
            </div>
            <div class="flex-container">
                <span class="left-col">Tanggal:</span>
                <span class="right-col"><?= date('Y-m-d H:i:s', strtotime($waktu_transaksi)) ?></span>
            </div>
        </div>

        <div class="separator"></div>

        <table class="item-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th></th> <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($order_items)): ?>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['nama_menu']) ?></td>
                            <td style="text-align: center;">x</td> <td><?= htmlspecialchars($item['jumlah_pesanan']) ?></td>
                            <td><?= number_format($item['harga'] * $item['jumlah_pesanan'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">Tidak ada item pesanan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="separator"></div>

        <div class="summary">
            <div class="summary-row">
                <span class="label">Total:</span>
                <span class="value">Rp. <?= number_format($total_bayar, 0, ',', '.') ?></span>
            </div>
            <div class="summary-row">
                <span class="label">Metode:</span>
                <span class="value"><?= htmlspecialchars($metode_pembayaran) ?></span>
            </div>
            <div class="summary-row">
                <span class="label">Bayar:</span>
                <span class="value">Rp. <?= number_format($uang_pelanggan, 0, ',', '.') ?></span>
            </div>
            <div class="summary-row final-amount">
                <span class="label">Kembali:</span>
                <span class="value">Rp. <?= number_format($kembalian, 0, ',', '.') ?></span>
            </div>
        </div>

        <div class="separator"></div>

        <div class="footer">
            <p>Terima kasih sudah berbelanja</p>
            <p>Di Pesan yUU</p>
        </div>
    </div>
</body>
</html>