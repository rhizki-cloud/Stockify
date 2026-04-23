-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Apr 2026 pada 14.58
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stockify`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `app_settings`
--

CREATE TABLE `app_settings` (
  `id` int(11) NOT NULL,
  `app_name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `app_settings`
--

INSERT INTO `app_settings` (`id`, `app_name`, `logo`, `updated_at`) VALUES
(1, 'Stockify', 'app_settings/BkrfGfgG5pywXo3wSKU077nLkyJsWYmw7OPzwbcJ.jpg', '2026-04-23 04:51:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Elektronik', 'Kategori alat elektronik'),
(2, 'Aksesoris', 'Kategori untuk aksesoris'),
(5, 'Peralatan Dapur', 'Peralatan untuk di gunakan di bagian dapur');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `sku` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `purchase_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `minimum_stock` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `category_id`, `supplier_id`, `name`, `sku`, `description`, `purchase_price`, `selling_price`, `image`, `minimum_stock`) VALUES
(1, 1, 1, 'Laptop Lenovo Slime 3', 'LAP-001', 'Laptop untuk kebutuhan kerja kantor', 7500000.00, 8200000.00, 'products/lkfkaJ8IPT2kK1ktBRbeKJNStAdk8UjeK5kQych3.jpg', 5),
(6, 2, 6, 'Gelang', 'GEL-001', 'Kategori Gelang', 10000.00, 15000.00, 'products/1iZrppB5qJ35wPc7iZIkRW3iO0zek06hGU7opYkK.jpg', 5),
(8, 1, 2, 'Wireless Mouse', 'MOU-001', 'Mouse wireless ergonomis', 85000.00, 125000.00, 'products/84elTmi81Zx84D7EYGf4TBxzZlapX6HiD4BsDaPV.png', 10),
(10, 5, 6, 'Pisau', 'PI-001', 'Pisau untuk digunakan dibagian dapur', 20000.00, 25000.00, 'products/eSp7gjcmVCXJnhJ9kerrlf5LxlNOmIZiMca4ZMco.png', 10),
(11, 5, 6, 'Wajan', 'WJ-001', 'Wajan untuk memasak', 30000.00, 39999.98, 'products/2IEtaplLrqXEqL4teu7IFAaxIqqfrDYHHjXsgmuo.png', 5),
(12, 1, 1, 'TV', 'TV-001', 'Untuk menonton berbagai hal', 2000000.00, 2500000.00, 'products/khQWYio97Hor5IXB9nArWUmHSTUKizGUNRonxmSW.jpg', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_attributes`
--

CREATE TABLE `product_attributes` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `product_attributes`
--

INSERT INTO `product_attributes` (`id`, `product_id`, `name`, `value`) VALUES
(5, 10, 'Warna', 'Cokelat'),
(6, 11, 'Ukuran', 'Besar'),
(7, 1, 'Warna', 'Hitam'),
(8, 6, 'Warna', 'Emas'),
(9, 11, 'Ukuran', '30 Inch'),
(10, 8, 'Warna', 'Hitam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stock_opnames`
--

CREATE TABLE `stock_opnames` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `system_stock` int(11) NOT NULL,
  `physical_stock` int(11) NOT NULL,
  `difference` int(11) NOT NULL,
  `note` text DEFAULT NULL,
  `opname_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `stock_opnames`
--

INSERT INTO `stock_opnames` (`id`, `product_id`, `user_id`, `system_stock`, `physical_stock`, `difference`, `note`, `opname_date`) VALUES
(1, 6, 1, 15, 10, -5, NULL, '2026-04-22'),
(2, 1, 2, 11, 50, 39, NULL, '2026-04-22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stock_transactions`
--

CREATE TABLE `stock_transactions` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('in','out') NOT NULL,
  `quantity` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` enum('pending','completed','cancelled') NOT NULL DEFAULT 'completed',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `stock_transactions`
--

INSERT INTO `stock_transactions` (`id`, `product_id`, `user_id`, `type`, `quantity`, `date`, `status`, `notes`) VALUES
(1, 1, 1, 'in', 11, '2026-04-21', 'completed', 'Stok awal laptop'),
(6, 6, 2, 'out', 5, '2026-04-22', 'completed', 'Terjual'),
(7, 10, 2, 'in', 15, '2026-04-22', 'pending', 'Stok awal pisau'),
(8, 10, 2, 'out', 3, '2026-04-22', 'completed', NULL),
(9, 6, 2, 'in', 20, '2026-04-22', 'completed', 'Stok Gelang'),
(10, 8, 2, 'in', 15, '2026-04-22', 'completed', 'Stok awal'),
(11, 6, 1, 'out', 5, '2026-04-22', 'completed', 'Penyesuaian stock opname #1'),
(14, 1, 2, 'in', 39, '2026-04-22', 'completed', 'Penyesuaian stock opname #2'),
(15, 12, 5, 'in', 10, '2026-04-23', 'pending', 'Stock awal'),
(16, 11, 5, 'in', 30, '2026-04-23', 'completed', 'Stock awal wajan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `address`, `phone`, `email`) VALUES
(1, 'PT Sumber Teknologi', 'Jl. Malioboro No. 10, Yogyakarta', '081234567890', 'sales@sumberteknologi.id'),
(2, 'CV Digital Nusantara', 'Jl. Kaliurang No. 25, Sleman', '082345678901', 'order@digitalnusantara.id'),
(6, 'PT. Nasional', 'Jl. Raya Bantul No.45', '08675346781', 'nasionaljaya@gmail.com');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','manager') NOT NULL DEFAULT 'staff'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Admin', 'admin@stockify.local', '$2y$10$NFMsGlSMN.sl1mvh.9kZOu79V232qjxuPjHGYd8oPITuGcO3wPWE2', 'admin'),
(2, 'Staff', 'staff@stockify.local', '$2y$10$IxPMHhbrwvNRX.zjr9soYODDgUekFii19.LiRHl9cyTI9iYWVXCOK', 'staff'),
(3, 'Manager', 'manager@stockify.local', '$2y$10$B16A9NrZnGJI01HIX.g.R.RC2ao9WdtGdt1Jobm1FwAZmxNo8KJim', 'manager'),
(5, 'Ahmad', 'ahmad@stockify.local', '$2y$10$ODs3pK2qa9ptrWC02vxb/.OFe.GURhWH7uacxVwwazHpdYJ5LuYy.', 'staff');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_activities`
--

CREATE TABLE `user_activities` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `activity` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `user_activities`
--

INSERT INTO `user_activities` (`id`, `user_id`, `activity`, `description`, `created_at`) VALUES
(1, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-22 01:06:25'),
(2, 1, 'Tambah Produk', 'Menambahkan produk: Gelang (GEL-001)', '2026-04-22 01:30:39'),
(3, 1, 'Barang Masuk', 'Menambahkan transaksi barang masuk untuk produk ID 6 sebanyak 10', '2026-04-22 01:31:42'),
(4, 1, 'Barang Keluar', 'Menambahkan transaksi barang keluar untuk produk ID 6 sebanyak 5', '2026-04-22 01:32:06'),
(5, 1, 'Logout', 'User logout dari sistem.', '2026-04-22 01:37:08'),
(6, 2, 'Login', 'User berhasil login ke sistem.', '2026-04-22 01:37:25'),
(7, 2, 'Logout', 'User logout dari sistem.', '2026-04-22 01:37:45'),
(8, 3, 'Login', 'User berhasil login ke sistem.', '2026-04-22 01:37:53'),
(9, 3, 'Logout', 'User logout dari sistem.', '2026-04-22 01:38:02'),
(10, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-22 01:38:11'),
(11, 1, 'Update Atribut Produk', 'Mengubah atribut dari \"Color: Black\" menjadi \"Color: Red\"', '2026-04-22 01:56:24'),
(12, 1, 'Hapus Atribut Produk', 'Menghapus atribut \"Color: Red\" dari produk ID 2', '2026-04-22 01:56:31'),
(13, 1, 'Tambah Atribut Produk', 'Menambahkan atribut \"Warna\" untuk produk ID 2', '2026-04-22 01:56:58'),
(14, 1, 'Logout', 'User logout dari sistem.', '2026-04-22 02:21:52'),
(15, 3, 'Login', 'User berhasil login ke sistem.', '2026-04-22 02:22:00'),
(16, 3, 'Logout', 'User logout dari sistem.', '2026-04-22 02:22:10'),
(17, 2, 'Login', 'User berhasil login ke sistem.', '2026-04-22 02:22:18'),
(18, 2, 'Logout', 'User logout dari sistem.', '2026-04-22 02:38:16'),
(19, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-22 02:38:23'),
(20, 1, 'Export Produk', 'Mengunduh data produk ke file CSV', '2026-04-22 02:59:20'),
(21, 1, 'Tambah Produk', 'Menambahkan produk: Elektronik (ELK-001)', '2026-04-22 03:03:58'),
(22, 1, 'Update Produk', 'Mengubah produk dari \"Gelang (GEL-001)\" menjadi \"Gelang (GEL-001)\"', '2026-04-22 03:04:18'),
(23, 1, 'Update Pengaturan Aplikasi', 'Mengubah nama aplikasi menjadi: Stockify', '2026-04-22 03:59:43'),
(24, 1, 'Logout', 'User logout dari sistem.', '2026-04-22 04:07:07'),
(25, 3, 'Login', 'User berhasil login ke sistem.', '2026-04-22 04:07:13'),
(26, 3, 'Logout', 'User logout dari sistem.', '2026-04-22 04:07:55'),
(27, 2, 'Login', 'User berhasil login ke sistem.', '2026-04-22 04:08:04'),
(28, 2, 'Logout', 'User logout dari sistem.', '2026-04-22 04:10:24'),
(29, 3, 'Login', 'User berhasil login ke sistem.', '2026-04-22 04:10:30'),
(30, 3, 'Logout', 'User logout dari sistem.', '2026-04-22 04:14:05'),
(31, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-22 04:14:10'),
(32, 1, 'Export Produk', 'Mengunduh data produk ke file CSV', '2026-04-22 04:33:22'),
(33, 1, 'Import Produk', 'Import produk selesai. Ditambahkan: 0, diupdate: 4, error: 0', '2026-04-22 04:33:35'),
(34, 1, 'Hapus Produk', 'Menghapus produk: Wireless Mouse (MOU-001)', '2026-04-22 04:33:56'),
(35, 1, 'Hapus Produk', 'Menghapus produk: Elektronik (ELK-001)', '2026-04-22 04:33:58'),
(36, 1, 'Import Produk', 'Import produk selesai. Ditambahkan: 2, diupdate: 2, error: 0', '2026-04-22 04:34:07'),
(37, 1, 'Tambah Kategori', 'Menambahkan kategori: Peralatan Dapur', '2026-04-22 05:59:08'),
(38, 1, 'Hapus Produk', 'Menghapus produk: Elektronik (ELK-001)', '2026-04-22 05:59:36'),
(39, 1, 'Hapus Kategori', 'Menghapus kategori: Peralatan', '2026-04-22 05:59:43'),
(40, 1, 'Update Kategori', 'Mengubah kategori dari \"Elektronik\" menjadi \"Elektronik\"', '2026-04-22 05:59:58'),
(41, 1, 'Update Kategori', 'Mengubah kategori dari \"Aksesoris\" menjadi \"Aksesoris\"', '2026-04-22 06:00:38'),
(42, 1, 'Tambah Supplier', 'Menambahkan supplier: PT. Nasional', '2026-04-22 06:01:44'),
(43, 1, 'Update Supplier', 'Mengubah supplier dari \"Ahmad Ryzen\" menjadi \"Ahmad Ryzen\"', '2026-04-22 06:02:12'),
(44, 1, 'Hapus Supplier', 'Menghapus supplier: Ahmad Ryzen', '2026-04-22 06:02:21'),
(45, 1, 'Tambah User', 'Menambahkan user: Yoga (staff)', '2026-04-22 06:03:34'),
(46, 1, 'Update User', 'Mengubah user dari \"Staf (staff)\" menjadi \"Staff (staff)\"', '2026-04-22 06:03:48'),
(47, 1, 'Hapus User', 'Menghapus user: Yoga (staff)', '2026-04-22 06:03:57'),
(48, 1, 'Update Produk', 'Mengubah produk dari \"Gelang (GEL-001)\" menjadi \"Gelang (GEL-001)\"', '2026-04-22 06:04:57'),
(49, 1, 'Tambah Produk', 'Menambahkan produk: Pisau (PD-001)', '2026-04-22 06:05:55'),
(50, 1, 'Tambah Atribut Produk', 'Menambahkan atribut \"Warna\" untuk produk ID 10', '2026-04-22 06:06:26'),
(51, 1, 'Hapus Atribut Produk', 'Menghapus atribut \"RAM: 8 GB\" dari produk ID 1', '2026-04-22 06:06:34'),
(52, 1, 'Update Atribut Produk', 'Mengubah atribut dari \"Warna: Merah\" menjadi \"Ukuran: Sedang\"', '2026-04-22 06:06:52'),
(53, 1, 'Barang Masuk', 'Menambahkan transaksi barang masuk untuk produk ID 10 sebanyak 20', '2026-04-22 06:10:22'),
(54, 1, 'Update Barang Masuk', 'Mengubah transaksi barang masuk dari produk ID 10 qty 20 menjadi produk ID 10 qty 20', '2026-04-22 06:10:37'),
(55, 1, 'Hapus Barang Masuk', 'Menghapus transaksi barang masuk untuk produk ID 6 sebanyak 10', '2026-04-22 06:10:45'),
(56, 1, 'Barang Keluar', 'Menambahkan transaksi barang keluar untuk produk ID 10 sebanyak 3', '2026-04-22 06:11:07'),
(57, 1, 'Barang Masuk', 'Menambahkan transaksi barang masuk untuk produk ID 6 sebanyak 20', '2026-04-22 06:12:00'),
(58, 1, 'Update Barang Keluar', 'Mengubah transaksi barang keluar dari produk ID 6 qty 5 menjadi produk ID 6 qty 5', '2026-04-22 06:12:15'),
(59, 1, 'Hapus Barang Keluar', 'Menghapus transaksi barang keluar untuk produk ID 1 sebanyak 4', '2026-04-22 06:12:22'),
(60, 1, 'Barang Masuk', 'Menambahkan transaksi barang masuk untuk produk ID 8 sebanyak 15', '2026-04-22 06:13:11'),
(61, 1, 'Stock Opname', 'Melakukan stock opname untuk produk ID 6 | stok fisik: 10 | selisih: -5 | opname ID: 1', '2026-04-22 06:14:17'),
(62, 1, 'Update Pengaturan Aplikasi', 'Mengubah nama aplikasi menjadi: Stockify', '2026-04-22 06:14:55'),
(63, 1, 'Logout', 'User logout dari sistem.', '2026-04-22 06:15:08'),
(64, 2, 'Login', 'User berhasil login ke sistem.', '2026-04-22 06:15:31'),
(65, 2, 'Barang Masuk', 'Menambahkan transaksi barang masuk untuk produk ID 10 sebanyak 5', '2026-04-22 06:15:57'),
(66, 2, 'Hapus Barang Masuk', 'Menghapus transaksi barang masuk untuk produk ID 10 sebanyak 5', '2026-04-22 06:16:06'),
(67, 2, 'Update Barang Masuk', 'Mengubah transaksi barang masuk dari produk ID 8 qty 15 menjadi produk ID 8 qty 15', '2026-04-22 06:16:16'),
(68, 2, 'Barang Keluar', 'Menambahkan transaksi barang keluar untuk produk ID 6 sebanyak 2', '2026-04-22 06:16:38'),
(69, 2, 'Update Barang Keluar', 'Mengubah transaksi barang keluar dari produk ID 6 qty 2 menjadi produk ID 6 qty 2', '2026-04-22 06:16:48'),
(70, 2, 'Hapus Barang Keluar', 'Menghapus transaksi barang keluar untuk produk ID 6 sebanyak 2', '2026-04-22 06:16:56'),
(71, 2, 'Stock Opname', 'Melakukan stock opname untuk produk ID 1 | stok fisik: 50 | selisih: 39 | opname ID: 2', '2026-04-22 06:17:29'),
(72, 2, 'Logout', 'User logout dari sistem.', '2026-04-22 06:17:34'),
(73, 3, 'Login', 'User berhasil login ke sistem.', '2026-04-22 06:17:42'),
(74, 3, 'Update Produk', 'Mengubah produk dari \"Gelang (GEL-001)\" menjadi \"Gelang (GEL-001)\"', '2026-04-22 06:19:10'),
(75, 3, 'Tambah Produk', 'Menambahkan produk: Wajan (PD-002)', '2026-04-22 06:19:58'),
(76, 3, 'Tambah Atribut Produk', 'Menambahkan atribut \"Ukuran\" untuk produk ID 11', '2026-04-22 06:20:22'),
(77, 3, 'Update Atribut Produk', 'Mengubah atribut dari \"Ukuran: Sedang\" menjadi \"Warna: Cokelat\"', '2026-04-22 06:20:35'),
(78, 3, 'Hapus Atribut Produk', 'Menghapus atribut \"Storage: 512 GB SSD\" dari produk ID 1', '2026-04-22 06:20:41'),
(79, 3, 'Update Barang Masuk', 'Mengubah transaksi barang masuk dari produk ID 10 qty 20 menjadi produk ID 10 qty 15', '2026-04-22 06:22:31'),
(80, 3, 'Logout', 'User logout dari sistem.', '2026-04-22 06:27:17'),
(81, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-22 06:27:30'),
(82, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-23 01:03:28'),
(83, 1, 'Update Pengaturan Aplikasi', 'Mengubah nama aplikasi menjadi: Stockify', '2026-04-23 01:04:39'),
(84, 1, 'Update Kategori', 'Mengubah kategori dari \"Elektronik\" menjadi \"Elektronik\"', '2026-04-23 01:05:14'),
(85, 1, 'Update Pengaturan Aplikasi', 'Mengubah nama aplikasi menjadi: Stockify', '2026-04-23 01:09:11'),
(86, 1, 'Update Pengaturan Aplikasi', 'Mengubah nama aplikasi menjadi: Stockify', '2026-04-23 01:09:28'),
(87, 1, 'Update Produk', 'Mengubah produk dari \"Gelang (GEL-001)\" menjadi \"Gelang (GEL-001)\"', '2026-04-23 01:18:03'),
(88, 1, 'Tambah Produk', 'Menambahkan produk: TV (ELK-001)', '2026-04-23 01:19:26'),
(89, 1, 'Update Produk', 'Mengubah produk dari \"Laptop Office Pro (LAP-001)\" menjadi \"Laptop Office Pro (LAP-001)\"', '2026-04-23 01:53:00'),
(90, 1, 'Update Produk', 'Mengubah produk dari \"Wireless Mouse (MOU-001)\" menjadi \"Wireless Mouse (MOU-001)\"', '2026-04-23 01:53:27'),
(91, 1, 'Update Pengaturan Aplikasi', 'Mengubah nama aplikasi menjadi: Stockify', '2026-04-23 01:54:08'),
(92, 1, 'Update Kategori', 'Mengubah kategori dari \"Elektronik\" menjadi \"Elektronik\"', '2026-04-23 03:14:12'),
(93, 1, 'Tambah User', 'Menambahkan user: Ahmad (staff)', '2026-04-23 03:15:01'),
(94, 1, 'Update Produk', 'Mengubah produk dari \"Laptop Office Pro (LAP-001)\" menjadi \"Laptop Lenovo Slime 3 (LAP-001)\"', '2026-04-23 03:19:15'),
(95, 1, 'Update Produk', 'Mengubah produk dari \"Gelang (GEL-001)\" menjadi \"Gelang (GEL-001)\"', '2026-04-23 03:19:46'),
(96, 1, 'Update Produk', 'Mengubah produk dari \"Wireless Mouse (MOU-001)\" menjadi \"Wireless Mouse (MOU-001)\"', '2026-04-23 03:20:15'),
(97, 1, 'Update Produk', 'Mengubah produk dari \"Pisau (PD-001)\" menjadi \"Pisau (PI-001)\"', '2026-04-23 03:20:40'),
(98, 1, 'Update Produk', 'Mengubah produk dari \"Wajan (PD-002)\" menjadi \"Wajan (WJ-001)\"', '2026-04-23 03:21:25'),
(99, 1, 'Update Produk', 'Mengubah produk dari \"TV (ELK-001)\" menjadi \"TV (TV-001)\"', '2026-04-23 03:22:23'),
(100, 1, 'Tambah Atribut Produk', 'Menambahkan atribut \"Warna\" untuk produk ID 1', '2026-04-23 03:23:03'),
(101, 1, 'Tambah Atribut Produk', 'Menambahkan atribut \"Warna\" untuk produk ID 6', '2026-04-23 03:23:20'),
(102, 1, 'Tambah Atribut Produk', 'Menambahkan atribut \"Ukuran\" untuk produk ID 11', '2026-04-23 03:23:48'),
(103, 1, 'Tambah Atribut Produk', 'Menambahkan atribut \"Warna\" untuk produk ID 8', '2026-04-23 03:24:07'),
(104, 1, 'Barang Masuk', 'Menambahkan transaksi barang masuk untuk produk ID 12 sebanyak 10', '2026-04-23 03:25:49'),
(105, 1, 'Barang Masuk', 'Menambahkan transaksi barang masuk untuk produk ID 11 sebanyak 30', '2026-04-23 03:27:52'),
(106, 1, 'Export Produk', 'Mengunduh data produk ke file CSV', '2026-04-23 03:28:54'),
(107, 1, 'Logout', 'User logout dari sistem.', '2026-04-23 03:38:10'),
(108, 5, 'Login', 'User berhasil login ke sistem.', '2026-04-23 03:38:29'),
(109, 5, 'Logout', 'User logout dari sistem.', '2026-04-23 03:38:46'),
(110, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-23 03:38:51'),
(111, 1, 'Logout', 'User logout dari sistem.', '2026-04-23 03:38:59'),
(112, 5, 'Login', 'User berhasil login ke sistem.', '2026-04-23 03:39:05'),
(113, 5, 'Logout', 'User logout dari sistem.', '2026-04-23 03:40:16'),
(114, 3, 'Login', 'User berhasil login ke sistem.', '2026-04-23 03:40:22'),
(115, 3, 'Logout', 'User logout dari sistem.', '2026-04-23 04:10:21'),
(116, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-23 04:10:27'),
(117, 1, 'Logout', 'User logout dari sistem.', '2026-04-23 04:45:08'),
(118, 3, 'Login', 'User berhasil login ke sistem.', '2026-04-23 04:45:17'),
(119, 3, 'Logout', 'User logout dari sistem.', '2026-04-23 04:45:37'),
(120, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-23 04:45:43'),
(121, 1, 'Update Pengaturan Aplikasi', 'Mengubah nama aplikasi menjadi: Stockify', '2026-04-23 04:51:00'),
(122, 1, 'Logout', 'User logout dari sistem.', '2026-04-23 13:13:05'),
(123, 1, 'Login', 'User berhasil login ke sistem.', '2026-04-23 13:13:11'),
(124, 1, 'Logout', 'User logout dari sistem.', '2026-04-23 15:33:00');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `vw_product_stock`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `vw_product_stock` (
`id` int(11)
,`name` varchar(150)
,`sku` varchar(100)
,`minimum_stock` int(11)
,`current_stock` decimal(33,0)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `vw_product_stock`
--
DROP TABLE IF EXISTS `vw_product_stock`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_product_stock`  AS SELECT `p`.`id` AS `id`, `p`.`name` AS `name`, `p`.`sku` AS `sku`, `p`.`minimum_stock` AS `minimum_stock`, coalesce(sum(case when `st`.`type` = 'in' and `st`.`status` = 'completed' then `st`.`quantity` when `st`.`type` = 'out' and `st`.`status` = 'completed' then -`st`.`quantity` else 0 end),0) AS `current_stock` FROM (`products` `p` left join `stock_transactions` `st` on(`st`.`product_id` = `p`.`id`)) GROUP BY `p`.`id`, `p`.`name`, `p`.`sku`, `p`.`minimum_stock` ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `app_settings`
--
ALTER TABLE `app_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `fk_products_category` (`category_id`),
  ADD KEY `fk_products_supplier` (`supplier_id`);

--
-- Indeks untuk tabel `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_attributes_product` (`product_id`);

--
-- Indeks untuk tabel `stock_opnames`
--
ALTER TABLE `stock_opnames`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_stock_opnames_product` (`product_id`),
  ADD KEY `fk_stock_opnames_user` (`user_id`);

--
-- Indeks untuk tabel `stock_transactions`
--
ALTER TABLE `stock_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_stock_transactions_product` (`product_id`),
  ADD KEY `fk_stock_transactions_user` (`user_id`);

--
-- Indeks untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `user_activities`
--
ALTER TABLE `user_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_activities_user` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `app_settings`
--
ALTER TABLE `app_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `product_attributes`
--
ALTER TABLE `product_attributes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `stock_opnames`
--
ALTER TABLE `stock_opnames`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `stock_transactions`
--
ALTER TABLE `stock_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `user_activities`
--
ALTER TABLE `user_activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_products_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD CONSTRAINT `fk_product_attributes_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stock_opnames`
--
ALTER TABLE `stock_opnames`
  ADD CONSTRAINT `fk_stock_opnames_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_stock_opnames_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stock_transactions`
--
ALTER TABLE `stock_transactions`
  ADD CONSTRAINT `fk_stock_transactions_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_stock_transactions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `user_activities`
--
ALTER TABLE `user_activities`
  ADD CONSTRAINT `fk_user_activities_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
