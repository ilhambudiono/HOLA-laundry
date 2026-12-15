-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Des 2026 pada 09.41
-- Versi server: 10.11.19-MariaDB
-- Versi PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `hola_laundry`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan`
--

CREATE TABLE `layanan` (
  `id` int(11) NOT NULL,
  `nama_layanan` varchar(50) NOT NULL,
  `harga_per_kg` int(11) NOT NULL,
  `estimasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `layanan`
--

INSERT INTO `layanan` (`id`, `nama_layanan`, `harga_per_kg`, `estimasi`) VALUES
(1, 'Cuci Reguler', 7000, '2-3 Hari'),
(2, 'Cuci Setrika', 9000, '2 Hari'),
(3, 'Express', 12000, '1 Hari'),
(4, 'Setrika Saja', 5000, '1-2 Hari');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `resi_4digit` varchar(4) NOT NULL,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `layanan` varchar(50) NOT NULL,
  `berat` decimal(5,2) NOT NULL,
  `total` int(11) NOT NULL,
  `lunas` tinyint(1) DEFAULT 0,
  `step` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `resi_4digit`, `kode`, `nama`, `layanan`, `berat`, `total`, `lunas`, `step`) VALUES
(1, '1234', 'HOLA-261026-1234', 'Budi S.', 'Cuci Setrika', 3.50, 31500, 0, 0),
(2, '5678', 'HOLA-261025-5678', 'Sari W.', 'Express', 2.00, 24000, 1, 1),
(3, '9012', 'HOLA-261025-9012', 'Andi P.', 'Cuci Reguler', 5.00, 35000, 0, 1),
(4, '7788', 'HOLA-261023-7788', 'Dewi L.', 'Cuci Setrika', 6.00, 54000, 1, 2),
(5, '3456', 'HOLA-261024-3456', 'Rina K.', 'Setrika Saja', 4.00, 20000, 1, 2),
(6, '9846', 'HOLA-141226-9846', 'Ilham', 'Cuci Setrika', 1.80, 16200, 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasan`
--

CREATE TABLE `ulasan` (
  `id` int(11) NOT NULL,
  `resi_4digit` varchar(4) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `komentar` text NOT NULL,
  `dibuat_pada` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ulasan`
--

INSERT INTO `ulasan` (`id`, `resi_4digit`, `nama`, `rating`, `kategori`, `komentar`, `dibuat_pada`) VALUES
(1, '0001', 'Sari W.', 5, 'Kecepatan', 'Express beneran selesai besoknya, bajunya wangi dan rapi.', '2026-12-11 06:23:37'),
(2, '0002', 'Andi P.', 4, 'Keramahan kasir', 'Kasirnya ramah, status cucian mudah dicek dari HP.', '2026-12-11 06:23:37'),
(3, '0003', 'Lina M.', 3, 'Harga', 'Hasil bagus, tapi harga setrika saja agak mahal buat saya.', '2026-12-11 06:23:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` enum('admin','kasir') NOT NULL DEFAULT 'kasir'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(1, 'admin', '$2y$12$YxWEw/CC2BtN8eOhgpfPq.sxaSaROa29fj2kCcAb9uQ3OA2FmnttK', 'Administrator Utama', 'admin'),
(2, 'kasir', '$2y$12$ScFLnJMTMxJq/exiy1S31er5DkFjr.uR2exC6X3unOCp4/5Tx8iCC', 'Kasir Gerai 1', 'kasir');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `resi_4digit` (`resi_4digit`);

--
-- Indeks untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `resi_4digit` (`resi_4digit`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
