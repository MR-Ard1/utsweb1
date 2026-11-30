-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 30 Nov 2026 pada 06.21
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `piguraku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `ukuran` varchar(50) DEFAULT NULL,
  `bahan` varchar(50) DEFAULT NULL,
  `warna` varchar(30) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama`, `kategori`, `ukuran`, `bahan`, `warna`, `harga`, `stok`, `deskripsi`, `foto`, `dibuat_pada`) VALUES
(1, 'Pigura Kayu Minimalis 4R', 'Foto', '10x15 cm', 'Kayu Jati', 'Cokelat Tua', 45000, 25, 'Pigura kayu sederhana untuk foto ukuran 4R, cocok untuk meja kerja atau rak.', NULL, '2026-11-30 02:57:37'),
(2, 'Pigura Sertifikat A4 Emas', 'Sertifikat', 'A4 (21x29,7 cm)', 'Aluminium', 'Emas', 85000, 12, 'Bingkai tipis berwarna emas untuk sertifikat, ijazah, atau piagam.', NULL, '2026-11-30 02:57:37'),
(3, 'Pigura Lukisan Klasik 40x60', 'Lukisan', '40x60 cm', 'Kayu Mahoni', 'Emas Antik', 175000, 6, 'Bingkai ukir klasik dengan kesan mewah untuk lukisan atau cetak kanvas.', NULL, '2026-11-30 02:57:37'),
(4, 'Pigura Poster Hitam A3', 'Poster', 'A3 (29,7x42 cm)', 'Aluminium', 'Hitam', 95000, 100, 'Bingkai aluminium ramping dengan kaca bening untuk poster.', NULL, '2026-11-30 02:57:37'),
(5, 'Pigura Kolase Putih 5 Foto', 'Foto', '30x40 cm', 'Kayu Pinus', 'Putih', 120000, 5, 'Satu bingkai berisi lima slot foto dengan susunan kolase.', NULL, '2026-11-30 02:57:37'),
(6, 'plastik', 'Sertifikat', 'A3 (29,7x42 cm)', 'carbon', 'hijau metalik', 340000, 23, 'tahan banting', NULL, '2026-11-30 05:50:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','customer') NOT NULL DEFAULT 'customer',
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `dibuat_pada`) VALUES
(1, 'Admin PiguraKu', 'admin@piguraku.id', '$2y$10$ipwv.Q6S1UMBzVgHUzTQHuHiFHATPtZjW.cjBgR74mJe6N9vlWHIe', 'admin', '2026-11-29 17:43:03'),
(2, 'Agung', 'staff1@piguraku.id', '$2y$12$RXu3LucdVg3Kh2zLd0TntORSUGjE2wzhC2nSW2gAmRC6DHqNtRUs.', 'staff', '2026-11-30 04:57:18'),
(3, 'agus sahnudin', 'agus@mail.com', '$2y$12$X6GGc9T1pDT8yCEz6ZRF0eNLP2RQdwTiWBpT006bR49DNFaQLJVCu', 'customer', '2026-11-30 04:59:46');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
