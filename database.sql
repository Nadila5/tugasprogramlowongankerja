CREATE DATABASE IF NOT EXISTS db_lowongan;
USE db_lowongan;
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Des 2026 pada 10.20
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_lowongan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama`) VALUES
(1, 'Instansi Pemerintah'),
(2, 'Perusahaan'),
(3, 'Sekolah'),
(4, 'Pertambangan'),
(5, 'Kesehatan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lamaran`
--

CREATE TABLE `lamaran` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lowongan_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `noHP` varchar(20) NOT NULL,
  `pendidikan` varchar(20) NOT NULL,
  `status` enum('Diproses','Diterima','Ditolak') NOT NULL DEFAULT 'Diproses',
  `cv` varchar(100) DEFAULT NULL,
  `ijazah` varchar(100) DEFAULT NULL,
  `foto` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `lamaran`
--

INSERT INTO `lamaran` (`id`, `user_id`, `lowongan_id`, `nama`, `alamat`, `noHP`, `pendidikan`, `status`, `cv`, `ijazah`, `foto`) VALUES
(1, 3, 1, 'akubatman', 'jalanjalan', '81234', 'D3', 'Diterima', NULL, NULL, NULL),
(2, 3, 5, 'uhuyyy', 'jalan jalan', '81234', 'D3', 'Diterima', NULL, NULL, NULL),
(3, 3, 4, 'hsan', 'yipyip', '81234', 'D3', 'Ditolak', NULL, NULL, NULL),
(4, 1, 4, 'hsan', 'yipyip', '81234', 'D3', 'Diproses', NULL, NULL, NULL),
(5, 3, 2, 'yihu', 'yapyapyap', '81234', 'D3', 'Diterima', 'cv_6b23a7d17513f3.77175792.pdf', 'ijazah_6b23a7d17516c1.31184497.pdf', 'foto_6b23a7d17517c3.21848621.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lowongan`
--

CREATE TABLE `lowongan` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `tempat` varchar(100) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `lowongan`
--

INSERT INTO `lowongan` (`id`, `kategori_id`, `posisi`, `tempat`, `keterangan`) VALUES
(1, 1, 'Staf Pengelola Data', 'Kantor Kecamatan', 'Lulusan D3 Manajemen Informatika. Menguasai Microsoft Excel dan database.'),
(2, 2, 'System Analyst', 'PT Maju Digital', 'Lulusan S1 Sistem Informasi. Mampu menganalisis kebutuhan dan merancang sistem.'),
(3, 3, 'Laboran Komputer', 'SMK Harapan', 'Lulusan D3 Teknik Informatika. Menguasai dasar pemrograman dan mampu mengelola lab komputer.'),
(4, 4, 'Teknisi Jaringan', 'PT Tambang Sejahtera', 'Lulusan D3 Teknik Komputer. Menguasai perakitan komputer dan jaringan LAN.'),
(5, 5, 'Staf Akuntansi', 'Klinik Sehat', 'Lulusan D3 Komputerisasi Akuntansi. Menguasai pembukuan dan aplikasi akuntansi.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pelamar','admin') NOT NULL DEFAULT 'pelamar'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Admin', 'admin@loker.test', '$2y$12$KS6ntwYp1IS4/ELHFnZlZ.gNOnOd/Trp0.1e6IrOkc7QcbxC6ADmi', 'admin'),
(2, 'yayaya@gmail.com', 'yayaya@gmail.com', '$2y$10$cY5QqLiHwsk5mEQdy7WBWuSGAoZcnqxeBr7BWHgAjoyH/3nCws6vG', 'pelamar'),
(3, 'akubatman', 'uhuy@gmail.com', '$2y$10$hb1Kd5tgVn5CEAHP8P4EaepOp7UKo04VAbcgl6s..LjmguaZT9.w2', 'pelamar');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lamaran`
--
ALTER TABLE `lamaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `lowongan_id` (`lowongan_id`);

--
-- Indeks untuk tabel `lowongan`
--
ALTER TABLE `lowongan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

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
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `lamaran`
--
ALTER TABLE `lamaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `lowongan`
--
ALTER TABLE `lowongan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `lamaran`
--
ALTER TABLE `lamaran`
  ADD CONSTRAINT `lamaran_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `lamaran_ibfk_2` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan` (`id`);

--
-- Ketidakleluasaan untuk tabel `lowongan`
--
ALTER TABLE `lowongan`
  ADD CONSTRAINT `lowongan_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
