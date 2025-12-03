-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Des 2025 pada 15.24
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
-- Database: `lapak_ranah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `buyer_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `total_harga` decimal(15,2) DEFAULT NULL,
  `status` enum('pending','paid','completed','cancelled') DEFAULT 'pending',
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `buyer_id`, `product_id`, `quantity`, `total_harga`, `status`, `bukti_bayar`, `created_at`) VALUES
(1, 3, 1, 1, 232323223.00, 'completed', 'bukti_1763461919_691c4b1f35c53.webp', '2025-11-18 10:31:59'),
(2, 3, 2, 1, 15000000.00, 'completed', 'bukti_1763462601_691c4dc9a42c6.jpg', '2025-11-18 10:43:21'),
(5, 3, 4, 1, 1000000.00, 'completed', 'bukti_1763556278_691dbbb645c33.jpg', '2025-11-19 12:44:38'),
(6, 3, 6, 2, 9000000.00, 'cancelled', 'bukti_1763629839_691edb0f6aa96.jpg', '2025-11-20 09:10:39'),
(7, 3, 5, 3, 1500000.00, 'completed', 'bukti_1763631253_691ee0959ac04.jpeg', '2025-11-20 09:34:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(15,2) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('available','sold') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `seller_id`, `nama`, `deskripsi`, `harga`, `kategori`, `foto`, `status`, `created_at`) VALUES
(1, 2, 'gdssd', 'sfsefs', 232323223.00, 'fashion', 'product_1763461751_691c4a77270d3.jpeg', 'sold', '2025-11-18 10:29:11'),
(2, 2, 'TOPI GUCCI', 'asasdasdas', 15000000.00, 'fashion', 'product_1763462512_691c4d7023fc1.jpg', 'sold', '2025-11-18 10:41:52'),
(3, 4, 'IPHONE 14 PRO MAX 256GB', 'mulus seperti baru', 13500000.00, 'elektronik', 'product_1763468362_691c644a95762.jpg', 'available', '2025-11-18 12:19:22'),
(4, 4, 'ADLV', 'MULUS TIDAK ADA NODA', 1000000.00, 'fashion', 'product_1763468489_691c64c96d824.jpg', 'sold', '2025-11-18 12:21:29'),
(5, 5, 'MOUSE GAMING MACRO REXUS', 'UDAH SUPPORT MACRO PB', 500000.00, 'elektronik', 'product_1763468692_691c65942335c.jpg', 'sold', '2025-11-18 12:24:52'),
(6, 2, 'Samsung A55 5G', 'Kondisi 98% no minus', 4500000.00, 'gadget', 'product_1763629698_691eda82bf6c9.jpg', 'available', '2025-11-20 09:08:18'),
(7, 4, 'BAJU RUCAS', 'Kondisi baru 100%', 500000.00, 'fashion', 'product_1763639471_691f00af8b1c2.jpg', 'available', '2025-11-20 11:51:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','buyer','seller') NOT NULL,
  `verified` tinyint(1) DEFAULT 0,
  `foto` varchar(255) DEFAULT 'default.jpg',
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nama_bank` varchar(50) DEFAULT NULL,
  `no_rekening` varchar(50) DEFAULT NULL,
  `atas_nama` varchar(100) DEFAULT NULL,
  `saldo` decimal(15,2) DEFAULT 0.00,
  `saldo_admin` decimal(15,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `verified`, `foto`, `no_hp`, `alamat`, `nama_bank`, `no_rekening`, `atas_nama`, `saldo`, `saldo_admin`, `created_at`) VALUES
(1, 'Administrator', 'admin@lapakranah.com', 'admin123', 'admin', 1, 'default.jpg', NULL, NULL, NULL, NULL, NULL, 0.00, 12491161.15, '2025-11-18 09:33:06'),
(2, 'rehan', 'rehan@gmail.com', 'rehan123', 'seller', 1, 'profile_1763558879_691dc5dfe770f.jpeg', '089392822', 'Jln. Minahasa 4', 'BSI', '324324235354', 'REHAN PRATAMA', 0.00, 0.00, '2025-11-18 10:21:25'),
(3, 'havis', 'havis@gmail.com', 'havis123', 'buyer', 1, 'default.jpg', '3123213123', 'dasdasdasdas', NULL, NULL, NULL, 0.00, 0.00, '2025-11-18 10:31:05'),
(4, 'seller1', 'seller1@gmail.com', '123456', 'seller', 1, 'default.jpg', '0838928292', 'Jln', NULL, NULL, NULL, 950000.00, 0.00, '2025-11-18 12:16:27'),
(5, 'seller2', 'seller2@gmail.com', '123456', 'seller', 1, 'default.jpg', '2132112', 'sabdhsa', NULL, NULL, NULL, 1425000.00, 0.00, '2025-11-18 12:22:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `withdrawals`
--

INSERT INTO `withdrawals` (`id`, `seller_id`, `jumlah`, `status`, `created_at`) VALUES
(1, 2, 220707061.85, 'approved', '2025-11-18 10:39:10'),
(2, 2, 14250000.00, 'approved', '2025-11-19 12:32:08');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buyer_id` (`buyer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD CONSTRAINT `withdrawals_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
