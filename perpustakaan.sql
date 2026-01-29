-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 07:17 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `author` varchar(100) NOT NULL,
  `published_year` year(4) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `shelf_id` int(11) DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `published_year`, `created_at`, `shelf_id`, `cover`) VALUES
(1, 'Hujan Kepagian', 'Nugroho Notosusanto', '2012', '2024-10-02 04:29:55', 2, '28012026051646_images (1).jpg'),
(2, 'Sangkuriang', 'Yuliadi Soekardi', '2002', '2024-10-02 04:29:55', 4, '28012026051742_6075697.jpg'),
(3, 'Sang Pemimpi', 'Andrea Hirata', '2008', '2024-10-02 04:29:55', 1, '28012026051834_110878_f.jpg'),
(4, 'Muhammad Al Fatih 1453', 'Felix Siauw', '2013', '2024-10-02 04:29:55', 2, '28012026051922_createthumb.jpg'),
(5, '7 Keajaiaban Rezeki', 'Ippho D. Santoso', '2010', '2024-10-02 04:29:55', 2, '28012026052027_unnamed.jpg'),
(31, 'Malin Kundang', 'Aryasatya Ikranegara', '2022', '2026-01-28 06:04:49', 4, '28012026070449_images (2).jpg'),
(32, 'Danau Toba', 'Suroso & Suhartanto', '2016', '2026-01-28 06:06:21', 4, '28012026070621_dbd3ddfdf4add26da2371d945d0608e5.jpeg'),
(33, 'Kata', 'Rintik Sedu', '2018', '2026-01-28 06:08:29', 3, '28012026070829_16440-buku-kata-rintik-sendu-gramedia.jpg'),
(34, 'Dilan1990', 'Pidi Baiq', '2014', '2026-01-28 06:14:25', 3, '28012026071425_images (3).jpg'),
(35, '00.00', 'Penerbit Lovable', '2021', '2026-01-28 11:44:03', 3, '28012026124403_images (21).jpg'),
(36, 'Hello', 'Tere Liye', '2023', '2026-01-28 11:45:15', 3, '28012026124515_5cavrpibsar2kwtnhhbh7p.jpg'),
(37, 'Janji', 'Tere Liye', '2021', '2026-01-28 11:46:06', 3, '28012026124606_tere-liye-janji.webp'),
(38, 'Sesuk', 'Tere Liye', '2022', '2026-01-28 11:47:09', 3, '28012026124709_sesuk.jpg'),
(39, 'Kerumunan Terakhir', ' Gramedia Pustaka Utama', '2026', '2026-01-28 11:48:01', 3, '28012026124801_ID_GPU2016MTH04KTER_B.jpg'),
(40, 'Rapijali', 'Dee Lestari', '2021', '2026-01-28 11:48:48', 3, '28012026124848_images (22).jpg'),
(41, 'Dikta dan Hukum', 'Dhia\'an Farah', '2021', '2026-01-28 11:51:45', 3, '28012026125145_images (23).jpg'),
(42, 'Laut Bercerita', 'Kepustakaan Populer Gramedia', '2017', '2026-01-28 11:52:35', 3, '28012026125235_images (24).jpg'),
(43, 'Bumi Manusia', 'Hasta Mitra/Lentera Dipantara', '1980', '2026-01-28 11:53:32', 3, '28012026125332_bumi-manusia-edit.jpg'),
(44, 'Tentang Kamu', 'Tere Liye', '2016', '2026-01-28 12:07:16', 3, '28012026130716_images (25).jpg'),
(45, 'Negeri Para Bedebah', 'Tere Liye', '2012', '2026-01-28 12:08:16', 3, '28012026130816_images (26).jpg'),
(46, 'Mimpi-Mimpi si Patah Hati ', 'Tere Liye', '2005', '2026-01-28 12:10:19', 3, '28012026131019_images (27).jpg'),
(47, 'Cintaku antara Jakarta & Kuala Lumpur', 'Tere Liye', '2006', '2026-01-28 12:10:59', 3, '28012026131059_images (28).jpg'),
(48, 'Hafalan Shalat Delisa', 'Tere Liye', '2007', '2026-01-28 12:12:06', 3, '28012026131206_images (29).jpg'),
(49, 'Moga Bunda Disayang Allah', 'Tere Liye', '2007', '2026-01-28 12:12:48', 3, '28012026131248_images (30).jpg'),
(50, 'Hujan', 'Tere Liye', '2016', '2026-01-28 12:13:46', 3, '28012026131346_images (31).jpg'),
(51, 'Matahari', 'Tere Liye', '2016', '2026-01-28 12:16:53', 3, '28012026131653_images (32).jpg'),
(52, 'Bintang', 'Tere Liye', '2017', '2026-01-28 12:17:38', 3, '28012026131738_images (33).jpg'),
(53, '#AboutFriends', 'Tere Liye', '2017', '2026-01-28 12:18:37', 3, '28012026131837_images (34).jpg'),
(54, 'Pergi', 'Tere Liye', '2018', '2026-01-28 12:19:30', 3, '28012026131930_images (35).jpg'),
(55, 'Komet', 'Tere Liye', '2018', '2026-01-28 12:20:10', 3, '28012026132010_images (36).jpg'),
(56, 'Nebula', 'Tere Liye', '2020', '2026-01-28 12:20:45', 3, '28012026132045_images (37).jpg'),
(57, 'Ceros dan Batozart', 'Tere Liye', '2018', '2026-01-28 12:21:33', 3, '28012026132133_images (38).jpg'),
(58, 'Selena', 'Tere Liye', '2020', '2026-01-28 12:22:17', 3, '28012026132217_images (39).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `loan_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `user_id`, `book_id`, `loan_date`, `return_date`) VALUES
(20, 4, 3, '2024-10-07', '2024-10-14'),
(21, 2, 2, '2024-10-09', '2024-10-16'),
(22, 3, 4, '2024-10-09', '2024-10-16'),
(25, 4, 1, '2026-01-28', '2026-02-04'),
(27, 4, 2, '2026-01-28', '2026-02-04'),
(28, 4, 3, '2026-01-28', '2026-02-04'),
(29, 4, 33, '2026-01-28', '2026-02-04'),
(30, 26, 33, '2026-01-28', '2026-02-04');

-- --------------------------------------------------------

--
-- Table structure for table `shelves`
--

CREATE TABLE `shelves` (
  `id_shelf` int(11) NOT NULL,
  `shelf_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shelves`
--

INSERT INTO `shelves` (`id_shelf`, `shelf_name`) VALUES
(1, 'Fiksi'),
(2, 'Non-Fiksi'),
(3, 'Novel'),
(4, 'Legenda'),
(11, 'Komik'),
(12, 'Sains');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','member') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin1', 'admin12', 'admin', '2024-10-02 04:07:33'),
(2, 'member1', 'member23', 'member', '2024-10-03 13:37:18'),
(3, 'member2', 'agustina08', 'member', '2024-10-02 04:07:33'),
(4, 'caca', 'caca3', 'member', '2024-10-03 13:37:18'),
(18, 'admin2', 'admn23', 'admin', '2024-10-03 13:32:46'),
(24, 'seliyawww', 'seliyawww', 'member', '2026-01-28 03:43:06'),
(26, 'selia', 'seli89', 'member', '2026-01-28 11:15:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `shelves`
--
ALTER TABLE `shelves`
  ADD PRIMARY KEY (`id_shelf`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `shelves`
--
ALTER TABLE `shelves`
  MODIFY `id_shelf` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
