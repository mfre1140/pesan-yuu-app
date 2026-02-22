-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 07, 2025 at 02:36 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pesanyuu`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `kode_bahan` varchar(3) NOT NULL,
  `nama_bahan` varchar(35) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal_restock` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`kode_bahan`, `nama_bahan`, `jumlah`, `tanggal_restock`) VALUES
('B01', 'Indomie', 100, '2025-07-31'),
('B02', 'Telor', 200, '2025-07-31'),
('B03', 'Roti Tawar', 50, '2025-07-30'),
('B04', 'Susu Kental Manis', 75, '2025-07-29');

-- --------------------------------------------------------

--
-- Table structure for table `detail_order`
--

CREATE TABLE `detail_order` (
  `no_order` varchar(50) NOT NULL,
  `waktu_order` datetime NOT NULL,
  `no_nota` varchar(15) DEFAULT NULL,
  `kode_menu` varchar(3) DEFAULT NULL,
  `jumlah_pesanan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_order`
--

INSERT INTO `detail_order` (`no_order`, `waktu_order`, `no_nota`, `kode_menu`, `jumlah_pesanan`) VALUES
('DO001', '2025-07-06 12:00:00', 'NT001', 'M01', 1),
('DO002', '2025-07-06 12:01:00', 'NT001', 'M02', 1),
('DO003', '2025-07-06 12:02:00', 'NT001', 'M03', 1),
('DO004', '2025-07-06 12:05:00', 'NT002', 'M03', 1),
('DO_NT003_M01_17518788768919_6723', '2025-07-07 16:01:16', 'NT003', 'M01', 2),
('DO_NT003_M02_17518788768991_3825', '2025-07-07 16:01:16', 'NT003', 'M02', 1),
('DO_NT004_M01_17518790016008_3531', '2025-07-07 16:03:21', 'NT004', 'M01', 2),
('DO_NT004_M02_17518790016111_2482', '2025-07-07 16:03:21', 'NT004', 'M02', 2),
('DO_NT004_M03_17518790016122_4572', '2025-07-07 16:03:21', 'NT004', 'M03', 2);

-- --------------------------------------------------------

--
-- Table structure for table `laporan_keuangan`
--

CREATE TABLE `laporan_keuangan` (
  `id` int(11) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meja`
--

CREATE TABLE `meja` (
  `no_meja` int(11) NOT NULL,
  `kapasitas` varchar(10) NOT NULL,
  `status_meja` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meja`
--

INSERT INTO `meja` (`no_meja`, `kapasitas`, `status_meja`) VALUES
(1, '4 orang', 'Tersedia'),
(2, '2 orang', 'Tersedia'),
(3, '6 orang', 'Terisi'),
(4, '4 orang', 'Tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `kode_menu` varchar(3) NOT NULL,
  `nama_menu` varchar(20) NOT NULL,
  `kategori` varchar(15) NOT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`kode_menu`, `nama_menu`, `kategori`, `harga`, `stok`) VALUES
('M01', 'Indomie Double Telor', 'Makanan Berat', 15000, 96),
('M02', 'Roti Bakar', 'Makanan Ringan', 10000, 97),
('M03', 'Extra Joss Susu', 'Minuman', 7000, 98);

-- --------------------------------------------------------

--
-- Table structure for table `menu_bahanbaku`
--

CREATE TABLE `menu_bahanbaku` (
  `kode_menu` varchar(3) NOT NULL,
  `kode_bahan` varchar(3) NOT NULL,
  `jumlah_digunakan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_bahanbaku`
--

INSERT INTO `menu_bahanbaku` (`kode_menu`, `kode_bahan`, `jumlah_digunakan`) VALUES
('M01', 'B01', 1),
('M01', 'B02', 2),
('M02', 'B03', 1),
('M03', 'B04', 1);

-- --------------------------------------------------------

--
-- Table structure for table `nota_pemesanan`
--

CREATE TABLE `nota_pemesanan` (
  `no_nota` varchar(15) NOT NULL,
  `nama_pelanggan` varchar(50) NOT NULL,
  `harga_pesanan` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `nik` varchar(16) DEFAULT NULL,
  `no_meja` int(11) DEFAULT NULL,
  `pesanan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nota_pemesanan`
--

INSERT INTO `nota_pemesanan` (`no_nota`, `nama_pelanggan`, `harga_pesanan`, `jumlah`, `nik`, `no_meja`, `pesanan`) VALUES
('NT001', 'Asep', 32000, 3, '10122450', 1, NULL),
('NT002', 'Jamal', 7000, 1, '10122454', 2, NULL),
('NT003', 'alfi', 100000, 7, NULL, 3, 'Mie bangladesh (4x), Indomie Double Telor (2x), Roti Bakar (1x)'),
('NT004', 'sania', 94000, 8, NULL, 1, 'Indomie Double Telor (2x), Roti Bakar (2x), Extra Joss Susu (2x), Mie bangladesh (2x)');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `nik` varchar(16) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `status` varchar(15) NOT NULL,
  `no_telepon` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`nik`, `nama`, `status`, `no_telepon`) VALUES
('10122450', 'Devando Rizkia Romulus', 'Kasir', '081234567890'),
('10122454', 'M Arfhie', 'Pelayan', '081234567891');

-- --------------------------------------------------------

--
-- Table structure for table `struk_transaksi`
--

CREATE TABLE `struk_transaksi` (
  `no_resi` varchar(16) NOT NULL,
  `status` varchar(15) NOT NULL,
  `metode_pembayaran` varchar(15) NOT NULL,
  `total` int(11) DEFAULT NULL,
  `no_nota` varchar(15) DEFAULT NULL,
  `waktu_transaksi` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `struk_transaksi`
--

INSERT INTO `struk_transaksi` (`no_resi`, `status`, `metode_pembayaran`, `total`, `no_nota`, `waktu_transaksi`) VALUES
('TRX001', 'Selesai', 'Cash', 32000, 'NT001', '2025-07-06 22:36:14'),
('TRX686bbb9f54052', 'Selesai', 'Cash', 94000, 'NT004', '2025-07-07 19:20:47'),
('TRX686bbbbd32a37', 'Selesai', 'QRIS', 94000, 'NT004', '2025-07-07 19:21:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`kode_bahan`);

--
-- Indexes for table `detail_order`
--
ALTER TABLE `detail_order`
  ADD PRIMARY KEY (`no_order`),
  ADD KEY `no_nota` (`no_nota`),
  ADD KEY `kode_menu` (`kode_menu`);

--
-- Indexes for table `laporan_keuangan`
--
ALTER TABLE `laporan_keuangan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meja`
--
ALTER TABLE `meja`
  ADD PRIMARY KEY (`no_meja`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`kode_menu`);

--
-- Indexes for table `menu_bahanbaku`
--
ALTER TABLE `menu_bahanbaku`
  ADD PRIMARY KEY (`kode_menu`,`kode_bahan`),
  ADD KEY `kode_bahan` (`kode_bahan`);

--
-- Indexes for table `nota_pemesanan`
--
ALTER TABLE `nota_pemesanan`
  ADD PRIMARY KEY (`no_nota`),
  ADD KEY `nik` (`nik`),
  ADD KEY `no_meja` (`no_meja`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`nik`);

--
-- Indexes for table `struk_transaksi`
--
ALTER TABLE `struk_transaksi`
  ADD PRIMARY KEY (`no_resi`),
  ADD KEY `no_nota` (`no_nota`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `laporan_keuangan`
--
ALTER TABLE `laporan_keuangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_order`
--
ALTER TABLE `detail_order`
  ADD CONSTRAINT `detail_order_ibfk_1` FOREIGN KEY (`no_nota`) REFERENCES `nota_pemesanan` (`no_nota`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_order_ibfk_2` FOREIGN KEY (`kode_menu`) REFERENCES `menu` (`kode_menu`) ON UPDATE CASCADE;

--
-- Constraints for table `menu_bahanbaku`
--
ALTER TABLE `menu_bahanbaku`
  ADD CONSTRAINT `menu_bahanbaku_ibfk_1` FOREIGN KEY (`kode_menu`) REFERENCES `menu` (`kode_menu`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `menu_bahanbaku_ibfk_2` FOREIGN KEY (`kode_bahan`) REFERENCES `bahan_baku` (`kode_bahan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `nota_pemesanan`
--
ALTER TABLE `nota_pemesanan`
  ADD CONSTRAINT `nota_pemesanan_ibfk_1` FOREIGN KEY (`nik`) REFERENCES `pegawai` (`nik`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `nota_pemesanan_ibfk_2` FOREIGN KEY (`no_meja`) REFERENCES `meja` (`no_meja`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `struk_transaksi`
--
ALTER TABLE `struk_transaksi`
  ADD CONSTRAINT `struk_transaksi_ibfk_1` FOREIGN KEY (`no_nota`) REFERENCES `nota_pemesanan` (`no_nota`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
