SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `layout` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_layout` varchar(100) NOT NULL,
  `jumlah_foto` int(2) NOT NULL,
  `jenis_layout` varchar(100) NOT NULL,
  `orientasi` enum('portrait','landscape','square') NOT NULL DEFAULT 'portrait',
  `gambar` varchar(255) NOT NULL DEFAULT '',
  `deskripsi` text NOT NULL,
  `posting` enum('ya','tidak') NOT NULL DEFAULT 'tidak',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `layout` (`id`, `nama_layout`, `jumlah_foto`, `jenis_layout`, `orientasi`, `gambar`, `deskripsi`, `posting`) VALUES
(1, 'Strip 4 Pose', 4, 'Strip', 'portrait', '', 'Layout strip klasik dengan 4 slot foto vertikal yang cocok untuk sesi foto beruntun.', 'tidak'),
(2, 'Grid 2x2', 4, 'Grid', 'square', '', 'Layout kotak 2x2 berisi 4 foto dengan jarak bingkai yang seimbang.', 'tidak'),
(3, 'Polaroid Classic', 2, 'Polaroid', 'portrait', '', 'Layout bergaya polaroid dengan ruang kosong di bawah untuk catatan singkat.', 'tidak');

ALTER TABLE `layout`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

COMMIT;