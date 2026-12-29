-- ============================================================================
-- Ruang Rasa POS - Complete MySQL / MariaDB Database Dump
-- Kompatibel dengan phpMyAdmin, MySQL CLI, XAMPP (MariaDB 10.4+), setup.php & config.php
-- Total Tabel: 20 Tabel (Master, Transaksi, Voucher/Promo, Poin, Membership, Menu Sync)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = "+07:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `ruang_rasa_pos` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ruang_rasa_pos`;

-- ----------------------------------------------------------------------------
-- 1. Tabel `toko`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `toko`;
CREATE TABLE `toko` (
  `id_toko` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_toko` varchar(10) NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `status_toko` enum('AKTIF','NONAKTIF') NOT NULL DEFAULT 'AKTIF',
  PRIMARY KEY (`id_toko`),
  UNIQUE KEY `kode_toko` (`kode_toko`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `toko` (`id_toko`, `kode_toko`, `nama_toko`, `alamat`, `no_telepon`, `status_toko`) VALUES
(1, 'TK001', 'Ruang Rasa Pusat', 'Jl. Merdeka No. 1', '081200000001', 'AKTIF'),
(2, 'TK002', 'Ruang Rasa Utara', 'Jl. Melati No. 2', '081200000002', 'AKTIF'),
(3, 'TK003', 'Ruang Rasa Selatan', 'Jl. Mawar No. 3', '081200000003', 'AKTIF'),
(4, 'TK004', 'Ruang Rasa Barat', 'Jl. Kenanga No. 4', '081200000004', 'AKTIF'),
(5, 'TK005', 'Ruang Rasa Timur', 'Jl. Anggrek No. 5', '081200000005', 'AKTIF');

-- ----------------------------------------------------------------------------
-- 2. Tabel `admin`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id_admin` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_toko` int(10) UNSIGNED NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status_akun` enum('AKTIF','NONAKTIF') NOT NULL DEFAULT 'AKTIF',
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `username` (`username`),
  KEY `fk_admin_toko` (`id_toko`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admin` (`id_admin`, `id_toko`, `nama_admin`, `username`, `password_hash`, `status_akun`) VALUES
(1, 2, 'Jundi Amru Abbas Difaullah ', 'admin01', 'Jundi01', 'AKTIF'),
(2, 2, 'Devi Yuliana ', 'admin02', 'Devi02', 'AKTIF'),
(3, 3, 'Fandika Primadani', 'admin03', 'Fandika03', 'AKTIF'),
(4, 4, 'Zalfa Athallah Pasha H', 'admin04', 'Zalfa04', 'AKTIF');

-- ----------------------------------------------------------------------------
-- 3. Tabel `kasir`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `kasir`;
CREATE TABLE `kasir` (
  `id_kasir` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_toko` int(10) UNSIGNED NOT NULL,
  `kode_kasir` varchar(10) NOT NULL,
  `nama_kasir` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status_akun` enum('AKTIF','NONAKTIF') NOT NULL DEFAULT 'AKTIF',
  PRIMARY KEY (`id_kasir`),
  UNIQUE KEY `kode_kasir` (`kode_kasir`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `uq_kasir_id_toko` (`id_kasir`,`id_toko`),
  KEY `fk_kasir_toko` (`id_toko`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `kasir` (`id_kasir`, `id_toko`, `kode_kasir`, `nama_kasir`, `username`, `password_hash`, `status_akun`) VALUES
(1, 1, 'KS001', 'Jundi Amru Abbas Difaullah', 'kasir01', 'Jundi01', 'AKTIF'),
(2, 2, 'KS002', 'Devi Yuliana', 'kasir02', 'Devi02', 'AKTIF'),
(3, 3, 'KS003', 'Fandika Primadani', 'kasir03', 'Fandika03', 'AKTIF'),
(4, 4, 'KS004', 'Zalfa Athallah Pasha H ', 'kasir04', 'Zalfa04', 'AKTIF'),
(5, 5, 'KS005', '', 'kasir05', '', 'NONAKTIF');

-- ----------------------------------------------------------------------------
-- 4. Tabel `kategori`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `kategori`;
CREATE TABLE `kategori` (
  `id_kategori` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(60) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `nama_kategori` (`nama_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Combo Hemat', 'Menu paket hemat'),
(2, 'Teman Rasa', 'Menu pendamping'),
(3, 'Rasa Utama', 'Menu minuman utama'),
(4, 'Tanpa Ragu', 'Pilihan menu khusus'),
(5, 'Segar Rasa', 'Menu minuman segar'),
(6, 'Ruang Gigit', 'Menu makanan ringan'),
(7, 'Kunyah Rasa', 'Menu makanan'),
(8, 'Rasa Lebih', 'Menu tambahan');

-- ----------------------------------------------------------------------------
-- 5. Tabel `produk`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `produk`;
CREATE TABLE `produk` (
  `KodeProduk` varchar(10) NOT NULL,
  `id_kategori` int(10) UNSIGNED NOT NULL,
  `NamaProduk` varchar(120) NOT NULL,
  `Satuan` varchar(30) NOT NULL,
  `HargaSatuan` decimal(12,2) UNSIGNED NOT NULL,
  `StockMin` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `Stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status_produk` enum('TERSEDIA','HABIS','NONAKTIF') NOT NULL DEFAULT 'TERSEDIA',
  PRIMARY KEY (`KodeProduk`),
  KEY `fk_produk_kategori` (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `produk` (`KodeProduk`, `id_kategori`, `NamaProduk`, `Satuan`, `HargaSatuan`, `StockMin`, `Stock`, `status_produk`) VALUES
('PR001', 3, 'Vanilla Latte', 'Cup', 23000.00, 5, 40, 'TERSEDIA'),
('PR002', 1, 'Combo Minuman dan Toast', 'Paket', 25000.00, 3, 25, 'TERSEDIA'),
('PR003', 3, 'Americano', 'Cup', 18000.00, 5, 35, 'TERSEDIA'),
('PR004', 2, 'Caramel Latte', 'Cup', 20000.00, 5, 30, 'TERSEDIA'),
('PR005', 6, 'Toast', 'Porsi', 15000.00, 4, 20, 'TERSEDIA');

-- ----------------------------------------------------------------------------
-- 6. Tabel `meja`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `meja`;
CREATE TABLE `meja` (
  `id_meja` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_toko` int(10) UNSIGNED NOT NULL,
  `no_meja` varchar(30) NOT NULL,
  `kapasitas` int(10) UNSIGNED NOT NULL DEFAULT 4,
  `qr_payload` varchar(150) NOT NULL,
  `status_meja` enum('TERSEDIA','DIGUNAKAN','NONAKTIF') NOT NULL DEFAULT 'TERSEDIA',
  PRIMARY KEY (`id_meja`),
  UNIQUE KEY `qr_payload` (`qr_payload`),
  UNIQUE KEY `uq_meja_toko` (`id_toko`,`no_meja`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `meja` (`id_meja`, `id_toko`, `no_meja`, `kapasitas`, `qr_payload`, `status_meja`) VALUES
(1, 1, 'M01', 2, 'QR-TK001-M01', 'TERSEDIA'),
(2, 2, 'M01', 2, 'QR-TK002-M01', 'TERSEDIA'),
(3, 3, 'M01', 2, 'QR-TK003-M01', 'TERSEDIA'),
(4, 4, 'M01', 2, 'QR-TK004-M01', 'TERSEDIA'),
(5, 5, 'M01', 2, 'QR-TK005-M01', 'TERSEDIA'),
(6, 1, 'M02', 4, 'QR-TK001-M02', 'TERSEDIA'),
(7, 1, 'M03', 2, 'QR-TK001-M03', 'TERSEDIA'),
(8, 1, 'M04', 4, 'QR-TK001-M04', 'TERSEDIA'),
(9, 1, 'M05', 6, 'QR-TK001-M05', 'TERSEDIA'),
(10, 1, 'M06', 2, 'QR-TK001-M06', 'TERSEDIA'),
(11, 1, 'M07', 4, 'QR-TK001-M07', 'TERSEDIA'),
(12, 1, 'M08', 8, 'QR-TK001-M08', 'TERSEDIA');

-- ----------------------------------------------------------------------------
-- 7. Tabel `pelanggan` (termasuk kolom referral)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `pelanggan`;
CREATE TABLE `pelanggan` (
  `id_pelanggan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_telpon` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `rasa_point` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `total_xp` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `kode_referral` varchar(20) DEFAULT NULL,
  `referred_by` varchar(20) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pelanggan`),
  UNIQUE KEY `no_telpon` (`no_telpon`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Tabel `voucher` (termasuk kolom nama & tipe promo/voucher)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `voucher`;
CREATE TABLE `voucher` (
  `id_voucher` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(120) DEFAULT NULL,
  `tipe` varchar(20) NOT NULL DEFAULT 'voucher',
  `jenis_diskon` enum('PERSEN','NOMINAL') NOT NULL,
  `nilai_diskon` decimal(12,2) UNSIGNED NOT NULL,
  `min_belanja` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `owner_phone` varchar(25) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_voucher`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `voucher` (`id_voucher`, `kode`, `nama`, `tipe`, `jenis_diskon`, `nilai_diskon`, `min_belanja`, `aktif`) VALUES
(1, 'RASA20', 'Diskon 20% Pelanggan Setia', 'voucher', 'PERSEN', 20.00, 20000.00, 1),
(2, 'HEMAT5000', 'Potongan Rp 5.000', 'voucher', 'NOMINAL', 5000.00, 20000.00, 1),
(3, 'NEW10', 'Diskon Pengguna Baru 10%', 'voucher', 'PERSEN', 10.00, 20000.00, 1),
(4, 'KOPI15', 'Diskon Kopi 15%', 'voucher', 'PERSEN', 15.00, 30000.00, 1),
(5, 'HEMAT3000', 'Potongan Hemat Rp 3.000', 'voucher', 'NOMINAL', 3000.00, 10000.00, 1),
(6, 'NEW50', 'Promo Spesial 50% (Kode Rahasia)', 'promo', 'PERSEN', 50.00, 0.00, 1),
(7, 'HEMAT20K', 'Potongan Rp 20.000', 'voucher', 'NOMINAL', 20000.00, 50000.00, 1),
(8, 'DISKON10', 'Diskon 10% Treats Everyday', 'voucher', 'PERSEN', 10.00, 25000.00, 1),
(9, 'DUORASA', 'Promo Rahasia Duo Rasa Rp 5.000', 'promo', 'NOMINAL', 5000.00, 20000.00, 1);

-- ----------------------------------------------------------------------------
-- 9. Tabel `penjualan`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `penjualan`;
CREATE TABLE `penjualan` (
  `KodeJual` varchar(20) NOT NULL,
  `id_toko` int(10) UNSIGNED NOT NULL,
  `id_pelanggan` int(10) UNSIGNED DEFAULT NULL,
  `id_kasir` int(10) UNSIGNED DEFAULT NULL,
  `id_voucher` int(10) UNSIGNED DEFAULT NULL,
  `id_meja` int(10) UNSIGNED DEFAULT NULL,
  `TglJual` datetime NOT NULL,
  `moda` enum('TAKE_AWAY','DELIVERY','DINE_IN') NOT NULL,
  `Status` enum('ONGOING','SIAP_DIAMBIL','SELESAI','DIBATALKAN') NOT NULL DEFAULT 'ONGOING',
  `Subtotal` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `Diskon` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `Total` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `customer_hidden` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`KodeJual`),
  KEY `fk_penjualan_toko` (`id_toko`),
  KEY `fk_penjualan_pelanggan` (`id_pelanggan`),
  KEY `fk_penjualan_kasir_toko` (`id_kasir`,`id_toko`),
  KEY `fk_penjualan_voucher` (`id_voucher`),
  KEY `fk_penjualan_meja` (`id_meja`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. Tabel `penjualan_detail`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `penjualan_detail`;
CREATE TABLE `penjualan_detail` (
  `id_detail` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `KodeJual` varchar(20) NOT NULL,
  `KodeProduk` varchar(10) NOT NULL,
  `Quantity` int(10) UNSIGNED NOT NULL,
  `HargaSatuanSaatJual` decimal(12,2) UNSIGNED NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `fk_detail_penjualan` (`KodeJual`),
  KEY `fk_detail_produk` (`KodeProduk`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 11. Tabel `penjualan_detail_kustomisasi`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `penjualan_detail_kustomisasi`;
CREATE TABLE `penjualan_detail_kustomisasi` (
  `id_kustom_detail` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_detail` int(10) UNSIGNED NOT NULL,
  `jenis_opsi` varchar(30) NOT NULL,
  `nilai_opsi` varchar(60) NOT NULL,
  PRIMARY KEY (`id_kustom_detail`),
  UNIQUE KEY `uq_detail_opsi` (`id_detail`,`jenis_opsi`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 12. Tabel `pembayaran` (termasuk kode_bayar untuk verifikasi Tunai Kasir)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `pembayaran`;
CREATE TABLE `pembayaran` (
  `id_pembayaran` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `KodeJual` varchar(20) NOT NULL,
  `metode` enum('CASH','QRIS') NOT NULL,
  `jumlah_bayar` decimal(12,2) UNSIGNED NOT NULL,
  `status_bayar` enum('MENUNGGU','TERVERIFIKASI','DITOLAK') NOT NULL DEFAULT 'MENUNGGU',
  `kode_bayar` varchar(30) DEFAULT NULL,
  `id_kasir_verifikasi` int(10) UNSIGNED DEFAULT NULL,
  `waktu_bayar` datetime DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`),
  KEY `fk_pembayaran_penjualan` (`KodeJual`),
  KEY `fk_pembayaran_kasir` (`id_kasir_verifikasi`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 13. Tabel `keranjang_detail`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `keranjang_detail`;
CREATE TABLE `keranjang_detail` (
  `id_temp` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(10) UNSIGNED NOT NULL,
  `KodeProduk` varchar(10) NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL,
  `harga_satuan` decimal(12,2) UNSIGNED NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_temp`),
  KEY `fk_keranjang_pelanggan` (`id_pelanggan`),
  KEY `fk_keranjang_produk` (`KodeProduk`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 14. Tabel `keranjang_kustomisasi`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `keranjang_kustomisasi`;
CREATE TABLE `keranjang_kustomisasi` (
  `id_kustom_temp` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_temp` int(10) UNSIGNED NOT NULL,
  `jenis_opsi` varchar(30) NOT NULL,
  `nilai_opsi` varchar(60) NOT NULL,
  PRIMARY KEY (`id_kustom_temp`),
  UNIQUE KEY `uq_keranjang_opsi` (`id_temp`,`jenis_opsi`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 15. Tabel `rating_review` (termasuk kolom saran/komentar pelanggan)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `rating_review`;
CREATE TABLE `rating_review` (
  `id_review` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `KodeJual` varchar(20) NOT NULL,
  `id_pelanggan` int(10) UNSIGNED DEFAULT NULL,
  `skor_bintang` tinyint(3) UNSIGNED NOT NULL,
  `komentar` text DEFAULT NULL,
  `tgl_review` date NOT NULL,
  PRIMARY KEY (`id_review`),
  UNIQUE KEY `KodeJual` (`KodeJual`),
  KEY `fk_rating_pelanggan` (`id_pelanggan`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 16. Tabel `point_history` (Riwayat perolehan & penukaran Rasa Point)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `point_history`;
CREATE TABLE `point_history` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pelanggan` int(10) UNSIGNED DEFAULT NULL,
  `no_telpon` varchar(25) DEFAULT NULL,
  `tipe` enum('EARN','REDEEM') NOT NULL DEFAULT 'EARN',
  `poin` int(11) NOT NULL DEFAULT 0,
  `keterangan` varchar(255) NOT NULL,
  `kode_voucher` varchar(40) DEFAULT NULL,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_point_history_pelanggan` (`id_pelanggan`),
  KEY `idx_point_history_telpon` (`no_telpon`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 17. Tabel `point_rewards` (Katalog voucher penukaran Rasa Point)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `point_rewards`;
CREATE TABLE `point_rewards` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `poin_dibutuhkan` int(10) UNSIGNED NOT NULL DEFAULT 100,
  `jenis_diskon` enum('NOMINAL','PERSEN') NOT NULL DEFAULT 'NOMINAL',
  `nilai_diskon` decimal(12,2) UNSIGNED NOT NULL DEFAULT 5000.00,
  `min_belanja` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `deskripsi` varchar(255) DEFAULT '',
  `badge` varchar(40) DEFAULT 'Spesial',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `point_rewards` (`id`, `nama`, `poin_dibutuhkan`, `jenis_diskon`, `nilai_diskon`, `min_belanja`, `deskripsi`, `badge`, `aktif`) VALUES
(1, 'Voucher Potongan Rp 5.000', 100, 'NOMINAL', 5000.00, 15000.00, 'Min. belanja Rp 15.000', 'Hemat', 1),
(2, 'Voucher Potongan Rp 12.000', 200, 'NOMINAL', 12000.00, 30000.00, 'Min. belanja Rp 30.000', 'Populer', 1),
(3, 'Voucher Diskon 25%', 350, 'PERSEN', 25.00, 25000.00, 'Diskon 25% semua menu', 'Spesial', 1),
(4, 'Voucher Spesial Rp 25.000', 500, 'NOMINAL', 25000.00, 30000.00, 'Setara gratis 1 menu favorit', 'Terbaik', 1);

-- ----------------------------------------------------------------------------
-- 18. Tabel `subscription_packages` (Katalog master paket langganan / membership)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `subscription_packages`;
CREATE TABLE `subscription_packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_code` varchar(50) NOT NULL,
  `name` varchar(120) NOT NULL,
  `badge` varchar(40) DEFAULT 'Hemat',
  `period_label` varchar(30) DEFAULT '/bulan',
  `harga_paket` int(11) NOT NULL DEFAULT 0,
  `harga_coret` int(11) NOT NULL DEFAULT 0,
  `duration_days` int(11) NOT NULL DEFAULT 30,
  `kuota_total` int(11) NOT NULL DEFAULT 5,
  `kuota_unit` varchar(30) DEFAULT 'Cup',
  `disc_percent` int(11) NOT NULL DEFAULT 0,
  `disc_nominal` int(11) NOT NULL DEFAULT 0,
  `free_delivery` tinyint(1) NOT NULL DEFAULT 0,
  `benefit_text` varchar(255) DEFAULT '',
  `menus_text` text DEFAULT NULL,
  `menu_tags` text DEFAULT NULL,
  `filter_category` varchar(60) DEFAULT 'Teman Rasa',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `subscription_packages` (`id`, `package_code`, `name`, `badge`, `period_label`, `harga_paket`, `harga_coret`, `duration_days`, `kuota_total`, `kuota_unit`, `disc_percent`, `disc_nominal`, `free_delivery`, `benefit_text`, `menus_text`, `menu_tags`, `filter_category`, `aktif`) VALUES
(1, 'SUB_PASS', 'Ruang Rasa Pass', 'Paling Populer', '/bulan', 29000, 65000, 30, 10, 'Transaksi', 30, 0, 1, 'Diskon 30% semua menu + Gratis Ongkir setiap pesan', 'Semua Menu: Kopi, Non-Kopi, Makanan & Toast', '["Semua Kopi","Non-Kopi","Makanan","Gratis Ongkir"]', 'Teman Rasa', 1),
(2, 'SUB_COFFEE5', 'Coffee Pass 5 Cup', 'Terlaris', '/5 cup', 69000, 115000, 30, 5, 'Cup', 0, 20000, 0, 'Potongan Rp 20.000 per cup untuk kopi favorit harianmu', 'Es Duo Rasa, Americano Klasik, Duo Latte & Vanilla Latte', '["Es Duo Rasa","Americano Klasik","Duo Latte","Vanilla Latte"]', 'Teman Rasa', 1),
(3, 'SUB_TEA4', 'Segar & Toast Pass 4x', 'Hemat 42%', '/4 paket', 49000, 85000, 30, 4, 'Paket', 35, 0, 0, 'Diskon 35% minuman teh segar & roti panggang pilihan', 'Teh Buah Cerita, Lemon Tea, Peach Tea & Klasik Toast', '["Teh Buah Cerita","Lemon Tea","Peach Tea","Klasik Toast"]', 'Segar Rasa', 1),
(4, 'SUB_SULTAN10', 'Sultan Bundle 10 Cup', 'Best Value', '/10 cup', 129000, 230000, 45, 10, 'Cup', 0, 23000, 1, 'Potongan Rp 23.000/cup + Gratis Ongkir berlaku 45 hari', 'Semua Minuman Teman Rasa, Segar Rasa & Tanpa Ragu', '["Teman Rasa","Segar Rasa","Tanpa Ragu","Gratis Ongkir"]', 'Teman Rasa', 1);

-- ----------------------------------------------------------------------------
-- 19. Tabel `customer_subscriptions` (Langganan aktif milik pelanggan)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `customer_subscriptions`;
CREATE TABLE `customer_subscriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_telpon` varchar(30) DEFAULT '',
  `package_id` varchar(50) NOT NULL,
  `package_name` varchar(120) NOT NULL,
  `badge` varchar(40) DEFAULT 'Hemat',
  `harga_paket` int(11) NOT NULL DEFAULT 0,
  `harga_normal` int(11) NOT NULL DEFAULT 0,
  `disc_percent` int(11) NOT NULL DEFAULT 0,
  `disc_nominal` int(11) NOT NULL DEFAULT 0,
  `free_delivery` tinyint(1) DEFAULT 0,
  `kuota_total` int(11) NOT NULL DEFAULT 1,
  `kuota_sisa` int(11) NOT NULL DEFAULT 1,
  `kuota_unit` varchar(30) DEFAULT 'Cup',
  `applicable_menus` text DEFAULT NULL,
  `filter_category` varchar(60) DEFAULT '',
  `payment_method` varchar(50) DEFAULT 'QRIS',
  `bought_at` datetime DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  `aktif` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_sub_telpon` (`no_telpon`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 20. Tabel `menu_states` (Sinkronisasi status stok HABIS/TERSEDIA & menu custom Admin)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `menu_states`;
CREATE TABLE `menu_states` (
  `item_id` varchar(60) NOT NULL,
  `kategori` varchar(60) NOT NULL DEFAULT 'Teman Rasa',
  `nama` varchar(120) NOT NULL DEFAULT '',
  `harga` int(11) NOT NULL DEFAULT 0,
  `gambar` mediumtext DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'TERSEDIA',
  `is_custom` tinyint(1) NOT NULL DEFAULT 0,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Relasi Foreign Key (Constraints)
-- ----------------------------------------------------------------------------
ALTER TABLE `admin`
  ADD CONSTRAINT `fk_admin_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON UPDATE CASCADE;

ALTER TABLE `kasir`
  ADD CONSTRAINT `fk_kasir_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON UPDATE CASCADE;

ALTER TABLE `keranjang_detail`
  ADD CONSTRAINT `fk_keranjang_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_keranjang_produk` FOREIGN KEY (`KodeProduk`) REFERENCES `produk` (`KodeProduk`) ON UPDATE CASCADE;

ALTER TABLE `keranjang_kustomisasi`
  ADD CONSTRAINT `fk_kustom_keranjang` FOREIGN KEY (`id_temp`) REFERENCES `keranjang_detail` (`id_temp`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `meja`
  ADD CONSTRAINT `fk_meja_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON UPDATE CASCADE;

ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_kasir` FOREIGN KEY (`id_kasir_verifikasi`) REFERENCES `kasir` (`id_kasir`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_penjualan` FOREIGN KEY (`KodeJual`) REFERENCES `penjualan` (`KodeJual`) ON UPDATE CASCADE;

ALTER TABLE `penjualan`
  ADD CONSTRAINT `fk_penjualan_kasir_toko` FOREIGN KEY (`id_kasir`,`id_toko`) REFERENCES `kasir` (`id_kasir`, `id_toko`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penjualan_meja` FOREIGN KEY (`id_meja`) REFERENCES `meja` (`id_meja`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penjualan_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penjualan_toko` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penjualan_voucher` FOREIGN KEY (`id_voucher`) REFERENCES `voucher` (`id_voucher`) ON UPDATE CASCADE;

ALTER TABLE `penjualan_detail`
  ADD CONSTRAINT `fk_detail_penjualan` FOREIGN KEY (`KodeJual`) REFERENCES `penjualan` (`KodeJual`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`KodeProduk`) REFERENCES `produk` (`KodeProduk`) ON UPDATE CASCADE;

ALTER TABLE `penjualan_detail_kustomisasi`
  ADD CONSTRAINT `fk_kustom_detail` FOREIGN KEY (`id_detail`) REFERENCES `penjualan_detail` (`id_detail`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE;

ALTER TABLE `rating_review`
  ADD CONSTRAINT `fk_rating_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rating_penjualan` FOREIGN KEY (`KodeJual`) REFERENCES `penjualan` (`KodeJual`) ON UPDATE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
