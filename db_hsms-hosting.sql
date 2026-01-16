-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2026 at 10:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_hsms`
--

-- --------------------------------------------------------

--
-- Table structure for table `backup_restore`
--

CREATE TABLE `backup_restore` (
  `id_backup` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_file` varchar(200) NOT NULL,
  `jenis_backup` enum('backup','restore') NOT NULL,
  `tanggal_aktivitas` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `id_artikel` int(11) NOT NULL,
  `judul_blog` varchar(255) NOT NULL,
  `isi_blog` text NOT NULL,
  `gambar_header_blog` varchar(200) DEFAULT NULL,
  `gambar_blog` varchar(100) DEFAULT NULL,
  `tanggal_blog` datetime NOT NULL,
  `slug` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id_artikel`, `judul_blog`, `isi_blog`, `gambar_header_blog`, `gambar_blog`, `tanggal_blog`, `slug`) VALUES
(1, 'Cara Mengelola Stok Barang Agar Tidak Rugi', 'Mengelola stok barang adalah kunci utama dalam keberhasilan bisnis ritel. Dengan sistem HSMS, Anda bisa memantau pergerakan barang secara real-time dan menghindari penumpukan stok mati...', 'blog_stok.jpg', NULL, '2026-01-13 19:14:02', 'cara-mengelola-stok-barang-agar-tidak-rugi'),
(2, 'Keuntungan Menggunakan Pembayaran QRIS di Toko', 'Zaman sekarang pelanggan lebih suka transaksi cashless. QRIS mempermudah pemilik toko menerima pembayaran dari aplikasi apa saja seperti GoPay, OVO, Dana, hingga Mobile Banking...', 'blog_qris.jpg', NULL, '2026-01-13 19:14:02', 'keuntungan-menggunakan-pembayaran-qris-di-toko'),
(3, 'Tips Mencatat Keuangan Toko untuk Pemula', 'Banyak pemilik toko kecil mencampur uang pribadi dan uang usaha. Artikel ini akan membahas mengapa pencatatan keuangan yang terpisah sangat penting bagi pertumbuhan bisnis Anda...', 'blog_keuangan.jpg', NULL, '2026-01-13 19:14:02', 'tips-mencatat-keuangan-toko-untuk-pemula');

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `qty` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_jual_beli` int(11) NOT NULL,
  `harga_modal_beli` int(11) NOT NULL,
  `subtotal_transaksi` int(11) NOT NULL,
  `laba_subtotal` int(11) NOT NULL,
  `pajak_transaksi` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `id_produk`, `qty`, `jumlah`, `harga_jual_beli`, `harga_modal_beli`, `subtotal_transaksi`, `laba_subtotal`, `pajak_transaksi`) VALUES
(9, 7, 1, 1, 1, 75000, 60000, 75000, 15000, 0),
(10, 7, 4, 1, 1, 15000, 10000, 15000, 5000, 0),
(11, 8, 1, 1, 1, 75000, 60000, 75000, 15000, 0),
(12, 9, 2, 1, 1, 34000, 28000, 34000, 6000, 0),
(13, 10, 2, 1, 1, 34000, 28000, 34000, 6000, 0),
(14, 11, 4, 1, 1, 15000, 10000, 15000, 5000, 0),
(15, 12, 7, 1, 1, 15000, 12000, 15000, 3000, 0),
(16, 12, 6, 1, 1, 8000, 6500, 8000, 1500, 0),
(17, 13, 6, 2, 0, 8000, 6500, 16000, 3000, 0),
(18, 14, 7, 1, 0, 15000, 12000, 15000, 3000, 0),
(19, 14, 3, 1, 0, 16000, 12000, 16000, 4000, 0),
(20, 15, 6, 1, 0, 8000, 6500, 8000, 1500, 0),
(21, 16, 6, 1, 0, 8000, 6500, 8000, 1500, 0),
(22, 17, 6, 1, 0, 8000, 6500, 8000, 1500, 0),
(23, 18, 11, 1, 0, 13000, 10000, 13000, 3000, 0),
(24, 18, 7, 1, 0, 15000, 12000, 15000, 3000, 0),
(25, 19, 6, 1, 0, 8000, 6500, 8000, 1500, 0),
(26, 20, 11, 1, 0, 13000, 10000, 13000, 3000, 0),
(27, 21, 11, 1, 0, 13000, 10000, 13000, 3000, 0),
(28, 21, 4, 1, 0, 15000, 10000, 15000, 5000, 0),
(29, 21, 6, 1, 0, 8000, 6500, 8000, 1500, 0);

-- --------------------------------------------------------

--
-- Table structure for table `kategori_produk`
--

CREATE TABLE `kategori_produk` (
  `id_kategori` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `keterangan_kategori` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_produk`
--

INSERT INTO `kategori_produk` (`id_kategori`, `id_user`, `nama_kategori`, `keterangan_kategori`) VALUES
(4, 4, 'Minuman', ''),
(5, 4, 'Snack', ''),
(6, 4, 'Bumbu dapur', ''),
(7, 4, 'Sembako', ''),
(8, 4, 'Alat Tulis', ''),
(9, 4, 'Alat Dapur', ''),
(10, 4, 'Manisan', ''),
(11, 4, 'Es Krim', ''),
(12, 4, 'Obat-obatan', '');

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `id_metode` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_metode` varchar(100) NOT NULL,
  `jenis_metode` enum('qris','transfer','e-wallet','kartu','tunai') NOT NULL,
  `keterangan_metode` varchar(255) DEFAULT NULL,
  `foto_qr` varchar(255) DEFAULT NULL,
  `nomor_dompet` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `metode_pembayaran`
--

INSERT INTO `metode_pembayaran` (`id_metode`, `id_user`, `nama_metode`, `jenis_metode`, `keterangan_metode`, `foto_qr`, `nomor_dompet`, `is_active`) VALUES
(1, 4, 'Tunai (Cash)', '', NULL, '', '', 1),
(2, 4, 'QRIS', 'tunai', NULL, 'qr-1766561161.png', '', 1),
(3, 4, 'E-Wallet Shopeepay', 'e-wallet', NULL, '', '087943692199', 1),
(6, 4, 'BCA', 'transfer', NULL, NULL, '0231 2324 2184 2859', 1),
(7, 4, 'BRI', 'transfer', NULL, NULL, '2384 9203 8843 1219', 1),
(8, 4, 'Bank Jateng', 'transfer', NULL, NULL, '0938-72728-39448-227', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran_langganan`
--

CREATE TABLE `pembayaran_langganan` (
  `id_bayar` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `paket` varchar(50) NOT NULL,
  `metode_bayar` varchar(100) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `status_pembayaran` enum('pending','success','expired') DEFAULT 'pending',
  `tanggal_request` datetime DEFAULT NULL,
  `bukti_langganan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembayaran_langganan`
--

INSERT INTO `pembayaran_langganan` (`id_bayar`, `id_user`, `paket`, `metode_bayar`, `total_harga`, `status_pembayaran`, `tanggal_request`, `bukti_langganan`) VALUES
(9, 4, '1 Bulan', 'Transfer BNI', 16000, 'pending', '2026-01-09 12:08:01', 'bukti_9_1767935287.jpeg'),
(10, 4, '1 Bulan', 'Otomatis (Midtrans)', 16000, 'pending', '2026-01-12 19:37:16', 'SUB-1768221436-4'),
(11, 4, '1 Bulan', 'Otomatis (Midtrans)', 16000, 'pending', '2026-01-12 19:37:22', 'SUB-1768221442-4'),
(12, 4, '1 Bulan', 'Otomatis (Midtrans)', 16000, 'success', '2026-01-12 19:43:46', 'SUB-1768221826-4'),
(13, 4, '1 Bulan', 'Otomatis (Midtrans)', 16000, 'success', '2026-01-12 19:46:03', 'SUB-1768221963-4'),
(14, 4, '1 Bulan', 'Otomatis (Midtrans)', 16000, 'pending', '2026-01-13 18:53:24', 'SUB-1768305204-4'),
(15, 4, '1 Bulan', 'Otomatis (Midtrans)', 16000, 'pending', '2026-01-13 18:53:29', 'SUB-1768305209-4'),
(16, 4, '1 Bulan', 'Otomatis (Midtrans)', 16000, 'pending', '2026-01-13 18:54:34', 'SUB-1768305274-4'),
(17, 4, '1 Bulan', 'Otomatis (Midtrans)', 16000, 'success', '2026-01-13 18:55:17', 'SUB-1768305317-4');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `barcode` varchar(50) DEFAULT NULL,
  `harga_modal` int(11) DEFAULT NULL,
  `harga_jual` int(11) DEFAULT NULL,
  `harga_satuan_produk` int(11) DEFAULT NULL,
  `stok_produk` int(11) DEFAULT NULL,
  `stok_minimal` int(11) DEFAULT NULL,
  `satuan_produk` varchar(50) DEFAULT NULL,
  `foto_produk` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_user`, `id_kategori`, `nama_produk`, `barcode`, `harga_modal`, `harga_jual`, `harga_satuan_produk`, `stok_produk`, `stok_minimal`, `satuan_produk`, `foto_produk`) VALUES
(1, 4, 1, 'Sumo Beras Premium 5kg', NULL, 60000, 75000, 75000, 46, 5, 'Sack', 'prod-1766405596.jpg'),
(2, 4, 7, 'Tropical Minyak Goreng 2L', NULL, 28000, 34000, 34000, 96, 10, 'Pouch', 'prod-1767762962.jpg'),
(3, 4, 1, 'Gulaku Gula Pasir 1kg', NULL, 12000, 16000, 16000, 79, 10, 'Pcs', 'gulaku.jpg'),
(4, 4, 1, 'Indocafe Kopi Instan Box', NULL, 10000, 15000, 15000, 23, 5, 'Box', 'indocafe.jpg'),
(6, 4, 4, 'Ultramilk Fullcream 250ml', NULL, 6500, 8000, NULL, 22, 7, 'Pcs', 'prod-1766560406.jpeg'),
(7, 4, 7, 'Bango Kecap', NULL, 12000, 15000, NULL, 17, 6, 'Pcs', 'prod-1767763502.jpeg'),
(11, 4, 5, 'Lays Kentang', NULL, 10000, 13000, NULL, 4, 5, 'Pcs', 'prod-1767774124.jpeg'),
(12, 4, 4, 'Energen Cokelat', NULL, 6000, 8000, NULL, 30, 4, 'Pcs', 'prod-1768411801.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(150) NOT NULL,
  `site_tagline` varchar(255) DEFAULT NULL,
  `site_description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `footer_description` text DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `site_tagline`, `site_description`, `logo`, `favicon`, `hero_image`, `footer_description`, `facebook`, `instagram`, `whatsapp`, `updated_at`) VALUES
(1, 'HSMS', 'Sistem Kasir Modern untuk UMKM', 'Upgrade Bisnis Anda! Kelola stok, transaksi, dan laporan secara real-time dari genggaman Anda. Dengan HSMS, Anda tidak hanya mencatat, tetapi menguasai setiap detik keuntungan toko Anda, didukung pembayaran QRIS dan laporan laba rugi instan. Sistem kasir modern untuk UMKM yang menjamin keputusan cepat dan akurat.', 'logo.png', NULL, NULL, 'Aplikasi HSMS adalah sistem POS modern yang membantu UMKM mengelola toko lebih efisien dan terorganisir.', NULL, NULL, NULL, '2025-12-10 06:59:38');

-- --------------------------------------------------------

--
-- Table structure for table `stok_log`
--

CREATE TABLE `stok_log` (
  `id_stok_log` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jenis_stok` enum('masuk','keluar') NOT NULL,
  `jumlah_stok` int(11) NOT NULL,
  `stok_sebelum` int(11) NOT NULL,
  `stok_sesudah` int(11) NOT NULL,
  `keterangan_stok` varchar(255) DEFAULT NULL,
  `tanggal_stok` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `alamat_supplier` varchar(255) DEFAULT NULL,
  `no_supplier` varchar(15) DEFAULT NULL,
  `email_supplier` varchar(100) DEFAULT NULL,
  `status_aktif` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `id_user`, `nama_supplier`, `alamat_supplier`, `no_supplier`, `email_supplier`, `status_aktif`) VALUES
(2, 4, 'PT. Walls (Es krim)', 'Jl. Magelang, DIY', '094723281290', 'walls@gmail.com', 'nonaktif'),
(3, 4, 'PT. Sinarmas', 'Jl. Melati Arga Jaya', '093728374664', 'sinarmas@gmail.com', 'nonaktif'),
(4, 4, 'PT. Gudang Beras', 'J. Melati Indah, No 24', '09422839476', 'gudangberas@gmail.com', 'nonaktif');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `no_invoice` varchar(50) NOT NULL,
  `id_user` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `total_modal` int(11) NOT NULL,
  `laba_bersih` int(11) NOT NULL,
  `id_metode` int(11) NOT NULL,
  `uang_dibayar` int(11) NOT NULL,
  `kembalian_transaksi` int(11) NOT NULL,
  `tanggal_transaksi` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `no_invoice`, `id_user`, `total_harga`, `total_modal`, `laba_bersih`, `id_metode`, `uang_dibayar`, `kembalian_transaksi`, `tanggal_transaksi`) VALUES
(7, 'INV-20251224035145', 4, 90000, 70000, 20000, 1, 100000, 10000, '2025-12-24 03:51:45'),
(8, 'INV-20251224035440', 4, 75000, 60000, 15000, 1, 80000, 5000, '2025-12-24 03:54:40'),
(9, 'INV-20251224041913', 4, 34000, 28000, 6000, 1, 35000, 1000, '2025-12-24 04:19:13'),
(10, 'INV-20251224042002', 4, 34000, 28000, 6000, 1, 35000, 1000, '2025-12-24 04:20:02'),
(11, 'INV-20251224113201', 4, 15000, 10000, 5000, 1, 15000, 0, '2025-12-24 11:32:01'),
(12, 'INV-20260107115451', 4, 23000, 18500, 4500, 1, 24000, 1000, '2026-01-07 11:54:51'),
(13, 'INV-20260107145958', 4, 16000, 13000, 3000, 3, 16000, 0, '2026-01-07 14:59:58'),
(14, 'INV-20260107152306', 4, 31000, 24000, 7000, 1, 31000, 0, '2026-01-07 15:23:06'),
(15, 'INV-20260109122752', 4, 8000, 6500, 1500, 2, 8000, 0, '2026-01-09 12:27:52'),
(16, 'INV-20260109123055', 4, 8000, 6500, 1500, 2, 8000, 0, '2026-01-09 12:30:55'),
(17, 'INV-20260109123802', 4, 8000, 6500, 1500, 3, 8000, 0, '2026-01-09 12:38:02'),
(18, 'INV-20260109125152', 4, 28000, 22000, 6000, 3, 28000, 0, '2026-01-09 12:51:52'),
(19, 'INV-20260109155131', 4, 8000, 6500, 1500, 2, 8000, 0, '2026-01-09 15:51:31'),
(20, 'INV-20260113161542', 4, 13000, 10000, 3000, 1, 13000, 0, '2026-01-13 16:15:42'),
(21, 'INV-20260113185231', 4, 36000, 26500, 9500, 1, 37000, 1000, '2026-01-13 18:52:31');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `id_owner` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `nama_user` varchar(100) NOT NULL,
  `email_user` varchar(100) NOT NULL,
  `password_user` varchar(100) NOT NULL,
  `role` enum('admin','kasir','owner') DEFAULT NULL,
  `status_login` tinyint(1) NOT NULL DEFAULT 0,
  `nama_toko` varchar(150) DEFAULT NULL,
  `alamat_toko` varchar(200) DEFAULT NULL,
  `deskripsi_toko` varchar(200) DEFAULT NULL,
  `deskripsi_website` varchar(200) DEFAULT NULL,
  `email_toko` varchar(120) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(200) DEFAULT NULL,
  `subscription_status` enum('training','premium') DEFAULT 'training',
  `subscription_until` datetime DEFAULT NULL,
  `last_plan` enum('1_month','3_months','12_months') DEFAULT NULL,
  `is_premium` tinyint(1) DEFAULT 0,
  `subscription_end` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `id_owner`, `username`, `nama_user`, `email_user`, `password_user`, `role`, `status_login`, `nama_toko`, `alamat_toko`, `deskripsi_toko`, `deskripsi_website`, `email_toko`, `nomor_hp`, `foto_profil`, `subscription_status`, `subscription_until`, `last_plan`, `is_premium`, `subscription_end`) VALUES
(2, NULL, 'adminhsms', 'Admin HSMS', 'hsmskita@gmail.com', '6077c5b29444415088a2b9a2061aa04c8c52b0d7', 'admin', 0, 'HSMS', 'Alamat belum diisi', 'HSMS adalah sistem kasir modern yang membantu UMKM meningkatkan efisiensi toko.', 'Upgrade Bisnis Anda! Kelola stok, transaksi, dan laporan secara real-time dari genggaman Anda. Dengan HSMS, Anda tidak hanya mencatat, tetapi menguasai setiap detik keuntungan toko Anda, didukung pemb', 'hsmskita@gmail.com', '08123456789', 'profile_hsms.jpg', '', NULL, NULL, 0, NULL),
(4, NULL, 'apelhsms', 'apelkita Owner', 'apelkita@gmail.com', '1260bce23f70a141078d8dd87ed8c17a72bad652', 'owner', 0, 'apelkita', '', '', '', '', '083321218980', 'user_4_1766550440.jpg', 'training', NULL, NULL, 1, '2026-02-13'),
(8, NULL, 'malikapra', 'Malika Toko Owner', 'malika@gmail.com', '9465ac32fdb66aefa4000893799e81cf873a7d8d', 'owner', 0, 'Malika Toko', NULL, NULL, NULL, NULL, '089483728811', NULL, 'training', NULL, NULL, 0, NULL),
(9, NULL, 'malikakita', 'Toko Mundur Abadi Owner', 'malikakita@gmail.com', '77c985c7ecea8d6a9fe2eeb4ca075fa36f186e9e', 'owner', 0, 'Toko Mundur Abadi', NULL, NULL, NULL, NULL, '049827384477', NULL, 'training', NULL, NULL, 0, NULL),
(10, NULL, 'waliamanah', 'Toko amanah wali Owner', 'wali@gmail.com', 'a1381134ed036580c3f3c27f924d794c7823b499', 'owner', 0, 'Toko amanah wali', NULL, NULL, NULL, NULL, '092383472234', NULL, 'training', NULL, NULL, 0, NULL),
(11, NULL, 'abadkejayaan', 'Toko AbadiKeren Owner', 'abad@gmail.com', '7cc1b9fe0c344e7a07ce86d2da0d0110d0b64ec9', 'owner', 0, 'Toko AbadiKeren', NULL, NULL, NULL, NULL, '089374829188', NULL, 'training', NULL, NULL, 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `backup_restore`
--
ALTER TABLE `backup_restore`
  ADD PRIMARY KEY (`id_backup`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id_artikel`);

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `kategori_produk`
--
ALTER TABLE `kategori_produk`
  ADD PRIMARY KEY (`id_kategori`),
  ADD KEY `kategori_produk_ibfk_1` (`id_user`);

--
-- Indexes for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`id_metode`),
  ADD UNIQUE KEY `unique_metode_user` (`id_user`,`nama_metode`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `pembayaran_langganan`
--
ALTER TABLE `pembayaran_langganan`
  ADD PRIMARY KEY (`id_bayar`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `fk_produk_user` (`id_user`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stok_log`
--
ALTER TABLE `stok_log`
  ADD PRIMARY KEY (`id_stok_log`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`),
  ADD UNIQUE KEY `unique_supplier_user` (`id_user`,`nama_supplier`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD UNIQUE KEY `no_invoice` (`no_invoice`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_metode` (`id_metode`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `backup_restore`
--
ALTER TABLE `backup_restore`
  MODIFY `id_backup` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id_artikel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `kategori_produk`
--
ALTER TABLE `kategori_produk`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  MODIFY `id_metode` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pembayaran_langganan`
--
ALTER TABLE `pembayaran_langganan`
  MODIFY `id_bayar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stok_log`
--
ALTER TABLE `stok_log`
  MODIFY `id_stok_log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `backup_restore`
--
ALTER TABLE `backup_restore`
  ADD CONSTRAINT `fk_backup_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`),
  ADD CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE;

--
-- Constraints for table `kategori_produk`
--
ALTER TABLE `kategori_produk`
  ADD CONSTRAINT `fk_kategori_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `kategori_produk_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD CONSTRAINT `fk_metode_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `stok_log`
--
ALTER TABLE `stok_log`
  ADD CONSTRAINT `fk_log_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `supplier`
--
ALTER TABLE `supplier`
  ADD CONSTRAINT `fk_supplier_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_metode` FOREIGN KEY (`id_metode`) REFERENCES `metode_pembayaran` (`id_metode`),
  ADD CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
