SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `musik` (
    `id` int(11) NOT NULL,
    `judul` varchar(200) NOT NULL,
    `penyanyi` varchar(100) NOT NULL,
    `tahun_rilis` int(4) NOT NULL,
    `genre` varchar(100) NOT NULL,
    `deskripsi` text NOT NULL,
    `posting` enum('ya','tidak') NOT NULL DEFAULT 'tidak'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `musik` (`id`, `judul`, `penyanyi`, `tahun_rilis`, `genre`, `deskripsi`, `posting`) VALUES
(1, 'Lover, You Shouldve Come Over', 'Jeff Buckley', 1994, 'folk, pop, soul, and alternative rock', '“Lover, You Shouldve Come Over” is a 1994 song by Jeff Buckley from his album Grace about realizing you werent mature enough for a relationship until its already slipping away.', 'tidak'),
(2, 'SUN KISS', 'TUIDE', 2026, 'afro house, contemporary R&B, and bossa nova grooves', '"SUN KISS" is the debut title track by the seven-member South Korean girl group TUIDE, released on August 24, 2026, as part of their debut EP TUNE & PLAY under ABD.', 'tidak'),
(3, 'Angel', 'Massive Attack', 1998, 'rock, electronica, and dub influences', '"Angel" is a dark, hypnotic trip-hop and industrial-rock song by the English group Massive Attack, featuring vocals by Horace Andy. Released on July 13, 1998, as the opening track and third single from their landmark third album, Mezzanine, it is partially based on Andys 1973 song "You Are My Angel".', 'tidak'),
(4, 'Tenderly', 'Chet Baker', 1956, 'jazz', 'Chet Bakers takes on "Tenderly"—a 1946 jazz standard composed by Walter Gross with lyrics by Jack Lawrence—are intimate, understated, and lyrical, matching his cool jazz style.', 'tidak'),
(5, 'Moanin', 'Art Blakey and the Jazz Messengers', 1958, 'hard bop jazz', 'Moanin is a landmark hard bop album and signature song by drummer Art Blakey and the Jazz Messengers, recorded on October 30, 1958, for Blue Note Records. Blending modern jazz with gritty blues and gospel call-and-response, it stands as one of the defining records of the era.', 'tidak');

ALTER TABLE `musik`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `musik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

ALTER TABLE `musik`
    ADD COLUMN `negara` varchar(50) NOT NULL DEFAULT 'Indonesia' AFTER `genre`,
    ADD COLUMN `cover` varchar(255) DEFAULT NULL AFTER `negara`,
    ADD COLUMN `foto_artis` varchar(255) DEFAULT NULL AFTER `cover`,
    ADD COLUMN `audio` varchar(255) DEFAULT NULL AFTER `foto_artis`;

UPDATE `musik` SET `negara` = 'United States' WHERE `id` IN (1, 4, 5);
UPDATE `musik` SET `negara` = 'South Korea'   WHERE `id` = 2;
UPDATE `musik` SET `negara` = 'United Kingdom' WHERE `id` = 3;