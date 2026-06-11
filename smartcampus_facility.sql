-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Jun 2026 pada 16.45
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
-- Database: `smartcampus_facility`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan`
--

CREATE TABLE `laporan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lokasi_fasilitas` varchar(100) NOT NULL,
  `waktu_laporan` datetime NOT NULL,
  `jumlah_fasilitas_rusak` int(11) NOT NULL,
  `status_kerusakan` enum('Ringan','Sedang','Berat') NOT NULL,
  `deskripsi` text NOT NULL,
  `foto_bukti` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan`
--

INSERT INTO `laporan` (`id`, `user_id`, `lokasi_fasilitas`, `waktu_laporan`, `jumlah_fasilitas_rusak`, `status_kerusakan`, `deskripsi`, `foto_bukti`, `created_at`) VALUES
(1, 1, 'Gedung A', '2025-06-01 08:30:00', 2, 'Ringan', 'Beberapa lampu di koridor padam', 'foto_6a2a7e9399f678.40286171.jpg', '2026-06-10 10:31:55'),
(2, 1, 'Toilet', '2025-06-05 10:15:00', 7, 'Berat', 'Keran bocor dan pintu tidak bisa dikunci', 'foto_6a2a7e8622f5c7.93095610.jpg', '2026-06-10 10:32:44'),
(3, 1, 'Laboratorium', '2025-06-03 14:00:00', 4, 'Sedang', 'Kursi rusak dan meja goyang di Lab Komputer', 'foto_6a2a7e7bbc9f23.38431944.jpg', '2026-06-11 08:19:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `created_at`) VALUES
(1, 'Sely Hilumalo', 'selyhilumalo@gmail.com', '$2y$10$zffL0jcuU3Bt83e7N2k2EOwH4xrSDM.ysSV3k3Y2PBwlhqBpIZlOi', '2026-06-10 10:29:56'),
(2, 'sely', 'sely@gmail.com', '$2y$10$Zr5pUelRJdKBrSF2U9uVZeLtCDs9pnDyfSXeVXIIX7VZRE89.rOEO', '2026-06-11 08:25:05');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT untuk tabel `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
