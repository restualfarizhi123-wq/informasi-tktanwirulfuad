-- SQL Dump untuk TK Tanwirul Fuad
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Struktur tabel `admin`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Struktur tabel `aspirasi`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `aspirasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `kelas` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Struktur tabel `berita`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `berita` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `tanggal_posting` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Struktur tabel `galeri`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `gambar` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Struktur tabel `profil_sekolah`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `profil_sekolah` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_sekolah` varchar(255) NOT NULL,
  `slogan` varchar(255) NOT NULL,
  `tentang` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Data awal untuk `profil_sekolah`
-- --------------------------------------------------------
INSERT INTO `profil_sekolah` (`id`, `nama_sekolah`, `slogan`, `tentang`) VALUES
(1, 'TK Tanwirul Fuad', 'Sentuhan Cinta untuk Tumbuh Kembang Anak', 'TK Tanwirul Fuad berdedikasi tinggi memberikan fondasi pendidikan karakter berbasis akhlakul karimah serta menumbuhkan minat belajar anak secara gembira.');

-- --------------------------------------------------------
-- Contoh User Admin (Username: admin, Password: password123)
-- Catatan: Sebaiknya ganti password menggunakan password_hash() di sistem nyata
-- --------------------------------------------------------
INSERT INTO `admin` (`username`, `password`) VALUES ('admin', 'password123');

COMMIT;