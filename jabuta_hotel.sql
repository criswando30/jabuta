-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2025 at 02:12 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jabuta_hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`log_id`, `user_id`, `action`, `description`, `ip_address`, `created_at`) VALUES
(1, 1, 'login', 'User login ke sistem', '::1', '2025-12-29 10:30:38'),
(2, 1, 'logout', 'User logout dari sistem', '::1', '2025-12-29 10:34:34'),
(3, 2, 'register', 'User baru mendaftar', '::1', '2025-12-29 10:36:49'),
(4, 2, 'login', 'User login ke sistem', '::1', '2025-12-29 10:37:07'),
(5, 2, 'logout', 'User logout dari sistem', '::1', '2025-12-29 10:41:38'),
(6, 2, 'login', 'User login ke sistem', '::1', '2025-12-29 11:20:36'),
(7, 2, 'logout', 'User logout dari sistem', '::1', '2025-12-29 11:22:29'),
(8, 1, 'login', 'User login ke sistem', '::1', '2025-12-29 11:23:04'),
(9, 1, 'update_room_type', 'Update tipe kamar ID: 6', '::1', '2025-12-29 17:03:45'),
(10, 1, 'create_hotel', 'Menambah hotel baru: Marianna Resort', '::1', '2025-12-29 17:24:14'),
(32, 1, 'update_blog', 'Update artikel blog ID: 1', '::1', '2025-12-30 06:07:24'),
(33, 1, 'update_blog', 'Update artikel blog ID: 2', '::1', '2025-12-30 06:08:24'),
(34, 1, 'update_blog', 'Update artikel blog ID: 3', '::1', '2025-12-30 06:09:33'),
(35, 1, 'delete_hotel', 'Menghapus hotel ID: 5', '::1', '2025-12-30 06:14:34'),
(36, 1, 'delete_hotel', 'Menghapus hotel ID: 6', '::1', '2025-12-30 06:14:38'),
(37, 1, 'create_hotel', 'Menambah hotel baru: Niagara Hotel', '::1', '2025-12-30 06:15:10'),
(38, 1, 'delete_hotel', 'Menghapus hotel ID: 7', '::1', '2025-12-30 06:17:04'),
(39, 1, 'update_hotel', 'Update hotel ID: 4', '::1', '2025-12-30 06:25:11'),
(40, 1, 'update_hotel', 'Update hotel ID: 4', '::1', '2025-12-30 06:31:46'),
(41, 1, 'update_hotel', 'Update hotel ID: 4', '::1', '2025-12-30 06:31:58'),
(42, 1, 'update_hotel', 'Update hotel ID: 4', '::1', '2025-12-30 06:34:34'),
(43, 1, 'update_hotel', 'Update hotel ID: 4', '::1', '2025-12-30 06:37:53'),
(44, 1, 'update_hotel', 'Update hotel ID: 4', '::1', '2025-12-30 06:39:28'),
(45, 1, 'update_hotel', 'Update hotel ID: 4', '::1', '2025-12-30 06:41:00'),
(46, 1, 'create_hotel', 'Menambah hotel baru: Niagara Hotel', '::1', '2025-12-30 07:36:34'),
(47, 1, 'create_hotel', 'Menambah hotel baru: Labersa Hotel', '::1', '2025-12-30 07:40:57'),
(48, 1, 'create_room_type', 'Menambah tipe kamar: Rumah Adat Various', '::1', '2025-12-30 07:43:07'),
(49, 1, 'create_room_type', 'Menambah tipe kamar: Toba Suite', '::1', '2025-12-30 07:44:59'),
(50, 1, 'create_reservation', 'Membuat reservasi JBT-20251230-9BE6F4', '::1', '2025-12-30 08:07:32'),
(51, 1, 'request_cancellation', 'Mengajukan pembatalan untuk reservation ID: 2', '::1', '2025-12-30 08:08:06'),
(52, 1, 'update_reservation', 'Update reservasi ID: 2', '::1', '2025-12-30 08:11:23'),
(53, 1, 'delete_reservation', 'Menghapus reservasi ID: 2', '::1', '2025-12-30 08:11:46'),
(54, 1, 'logout', 'User logout dari sistem', '::1', '2025-12-30 09:33:24'),
(55, 2, 'login', 'User login ke sistem', '::1', '2025-12-30 09:33:42'),
(56, 2, 'create_reservation', 'Membuat reservasi JBT-20251230-925933', '::1', '2025-12-30 09:33:58'),
(57, 2, 'request_cancellation', 'Mengajukan pembatalan untuk reservation ID: 3', '::1', '2025-12-30 09:36:16'),
(58, 2, 'logout', 'User logout dari sistem', '::1', '2025-12-30 09:36:21'),
(59, 1, 'login', 'User login ke sistem', '::1', '2025-12-30 09:36:31'),
(60, 1, 'update_reservation', 'Update reservasi ID: 3', '::1', '2025-12-30 09:36:52'),
(61, 1, 'create_room', 'Menambah kamar: 001', '::1', '2025-12-30 09:50:52'),
(62, 1, 'create_room', 'Menambah kamar: 002', '::1', '2025-12-30 09:50:59'),
(63, 1, 'create_room', 'Menambah kamar: 003', '::1', '2025-12-30 09:51:06');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `post_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `excerpt` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `author_id` int(11) NOT NULL,
  `category` enum('tips','info','promo','destinasi') DEFAULT 'info',
  `is_published` tinyint(1) DEFAULT 1,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`post_id`, `title`, `slug`, `content`, `excerpt`, `image`, `author_id`, `category`, `is_published`, `views`, `created_at`, `updated_at`) VALUES
(1, '5 Tips Liburan Hemat ke Danau Toba', '5-tips-liburan-hemat-ke-danau-toba', 'Danau Toba adalah destinasi wisata yang menakjubkan di Sumatera Utara. Berikut 5 tips untuk liburan hemat: 1. Pilih waktu kunjungan di luar peak season, 2. Booking hotel lebih awal, 3. Coba kuliner lokal, 4. Gunakan transportasi umum, 5. Manfaatkan paket wisata.', 'Nikmati keindahan Danau Toba tanpa menguras kantong dengan 5 tips hemat ini!', '69536c1cd6579.jpeg', 1, 'tips', 1, 44, '2025-12-29 10:05:24', '2025-12-30 09:03:28'),
(2, 'Mengenal Budaya Batak di Sekitar Danau Toba', 'mengenal-budaya-batak-di-sekitar-danau-toba', 'Budaya Batak kaya akan tradisi dan sejarah. Di sekitar Danau Toba, Anda dapat menemukan berbagai peninggalan budaya seperti rumah adat, tarian tradisional Tor-Tor, dan ukiran Gorga yang indah. Jangan lewatkan mengunjungi Museum Batak dan menyaksikan pertunjukan musik gondang.', 'Eksplorasi kekayaan budaya Batak yang memukau di sekitar Danau Toba.', '69536c58ba6e1.jpeg', 1, 'info', 1, 1, '2025-12-29 10:05:24', '2025-12-30 06:08:24'),
(3, 'Destinasi Wisata Wajib di Danau Toba', 'destinasi-wisata-wajib-di-danau-toba', 'Beberapa destinasi yang wajib dikunjungi: 1. Pulau Samosir - jantung wisata Danau Toba, 2. Air Terjun Sipiso-piso, 3. Bukit Holbung, 4. Desa Tomok dengan makam Raja Sidabutar, 5. Pemandian Air Panas Pangururan. Setiap lokasi menawarkan pengalaman unik!', 'Jelajahi keindahan Danau Toba melalui 5 destinasi wisata yang tak boleh dilewatkan.', '69536c9d5076b.jpg', 1, 'destinasi', 1, 1, '2025-12-29 10:05:24', '2025-12-30 06:10:05');

-- --------------------------------------------------------

--
-- Table structure for table `cancellations`
--

CREATE TABLE `cancellations` (
  `cancellation_id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reason` text NOT NULL,
  `cancellation_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `refund_amount` decimal(10,2) DEFAULT 0.00,
  `admin_notes` text DEFAULT NULL,
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `processed_at` datetime DEFAULT NULL,
  `processed_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cancellations`
--

INSERT INTO `cancellations` (`cancellation_id`, `reservation_id`, `user_id`, `reason`, `cancellation_status`, `refund_amount`, `admin_notes`, `requested_at`, `processed_at`, `processed_by`) VALUES
(2, 3, 2, 'adas', 'pending', 0.00, NULL, '2025-12-30 09:36:16', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `checkins`
--

CREATE TABLE `checkins` (
  `checkin_id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `checkin_date` datetime NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `hotel_id` int(11) NOT NULL,
  `hotel_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `facilities` text DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT 0.0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`hotel_id`, `hotel_name`, `description`, `address`, `phone`, `email`, `image`, `facilities`, `rating`, `is_active`, `created_at`, `updated_at`) VALUES
(4, 'Marianna Resort', 'Selamat datang di Marianna Resort, tempat perlindungan di mana kemewahan berpadu dengan keindahan alam Danau Toba, surga yang tak tertandingi. Sebagai resor bintang lima mewah pertama di kawasan ini, kami mengundang Anda dalam perjalanan yang semarak melalui lanskap Pulau Samosir yang mempesona.', 'Jl. Paud, Kel. Tuktuk, Kec. Siadong Simanindo, Samosir.', '06258000999', 'info@mariannaresort.com', '6953727ad0e3f.jpg', 'AC, Aula, Banquet, Kamar dengan pintu penghubung, Ruang keluarga, Alat pemanas, Kolam renang,', 4.9, 1, '2025-12-29 17:24:14', '2025-12-30 06:41:00'),
(8, 'Niagara Hotel', 'Panorama Danau Toba bisa dinikmati dalam Hotel Niagara yang berada di Jalan Pembangunan No 1, Parapat.Akomodasi bintang 4 ini menawarkan penginapan mewah dengan beberapa tipe kamar yaitu Rumah Adat, Superior, Standard, dan masih banyak lagi.Ada beberapa fasilitas umum yang tersedia, seperti kolam renang, restoran, dan lainnya.', 'Jl. Pembangunan No. 1, Parapat, Simalungun', '062541028', 'mail@niagaralaketoba.com', '6953810212a39.jpeg', 'Area parkir, Restoran, WiFi di area umum, Kolam renang outdoor, Tennis', 4.0, 1, '2025-12-30 07:36:34', '2025-12-30 07:36:34'),
(9, 'Labersa Hotel', 'Labersa Toba Hotel &amp; Convention Centre menjadi salah satu hotel Bintang 4 yang siap memberikan pengalaman menginap terbaik di Kota Toba, Tempatnya yang sangat Strategis tepat di Jalan Lintas Raya Pematangsiantar.', 'Saribu Raja Janji Maria, Kec. Balige, Toba', '06324321555', 'info@labersatoba.com', '69538209354c5.jpeg', 'AC, Restoran, Kolam Renang, Parkir, Lift, Wifi', 4.0, 1, '2025-12-30 07:40:57', '2025-12-30 07:40:57');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('credit_card','bank_transfer','e_wallet') NOT NULL,
  `payment_status` enum('pending','success','failed') DEFAULT 'pending',
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `reservation_id`, `amount`, `payment_method`, `payment_status`, `transaction_id`, `payment_date`, `notes`, `created_at`) VALUES
(3, 3, 1600000.00, 'credit_card', 'pending', 'TRX-1767087238', NULL, NULL, '2025-12-30 09:33:58');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_type_id` int(11) NOT NULL,
  `booking_code` varchar(20) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `num_rooms` int(11) NOT NULL,
  `num_adults` int(11) NOT NULL,
  `num_children` int(11) DEFAULT 0,
  `total_price` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','cancelled','refunded') DEFAULT 'pending',
  `booking_status` enum('pending','confirmed','checked_in','checked_out','cancelled') DEFAULT 'pending',
  `special_requests` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `user_id`, `hotel_id`, `room_type_id`, `booking_code`, `check_in_date`, `check_out_date`, `num_rooms`, `num_adults`, `num_children`, `total_price`, `payment_status`, `booking_status`, `special_requests`, `created_at`, `updated_at`) VALUES
(3, 2, 4, 7, 'JBT-20251230-925933', '2025-12-30', '2025-12-31', 1, 1, 0, 1600000.00, 'pending', 'cancelled', '0', '2025-12-30 09:33:58', '2025-12-30 09:36:52');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `room_type_id` int(11) NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `status` enum('available','occupied','maintenance') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_type_id`, `room_number`, `status`, `created_at`) VALUES
(1, 11, '001', 'available', '2025-12-30 09:50:52'),
(2, 7, '002', 'available', '2025-12-30 09:50:59'),
(3, 10, '003', 'available', '2025-12-30 09:51:06');

-- --------------------------------------------------------

--
-- Table structure for table `room_types`
--

CREATE TABLE `room_types` (
  `room_type_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `type_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `capacity` int(11) NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `facilities` text DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_types`
--

INSERT INTO `room_types` (`room_type_id`, `hotel_id`, `type_name`, `description`, `capacity`, `price_per_night`, `image`, `facilities`, `is_available`, `created_at`) VALUES
(7, 4, 'Deluxe King Garden View', 'Rasakan ketenangan saat anda menghirup keharuman hijau alam dari kamar Deluxe King Garden kami.', 2, 1600000.00, '6952baa803c47.jpg', 'AC, TV, Minibar, Desk, Setrika, Brankas', 1, '2025-12-29 17:30:16'),
(10, 8, 'Rumah Adat Various', 'Feel the vibe of living in one of the room available inside the traditional housing of Batak cultural tribe, one of the most respected local tribe of North Sumatra.', 2, 1000000.00, '6953828bde6f5.jpeg', 'AC, TV, Pembuat kopi, Balkon, Kamar Mandi Pribadi', 1, '2025-12-30 07:43:07'),
(11, 9, 'Toba Suite', 'Hanya tersedia QUEEN BED utk semua tipe kamar di Labersa toba hotel &amp; Convention Centre.', 2, 2000000.00, '695382fb0d848.jpeg', 'AC, Pembuat Kopi, Desk, Televisi, Balkon', 1, '2025-12-30 07:44:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `user_level` enum('admin','staff','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `full_name`, `phone`, `user_level`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@jabuta.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator JABUTA', '081234567890', 'admin', '2025-12-29 10:05:24', '2025-12-29 10:05:24'),
(2, 'olo', 'olo@gmail.com', '$2y$10$YXJBNNsoq43jCeFXKhDo5O3YBZZiAa8hH09Tm6bQ/eqMRO9ANXjaK', 'olo', '08765432111', 'user', '2025-12-29 10:36:49', '2025-12-29 10:36:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`post_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `cancellations`
--
ALTER TABLE `cancellations`
  ADD PRIMARY KEY (`cancellation_id`),
  ADD KEY `reservation_id` (`reservation_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `processed_by` (`processed_by`);

--
-- Indexes for table `checkins`
--
ALTER TABLE `checkins`
  ADD PRIMARY KEY (`checkin_id`),
  ADD KEY `reservation_id` (`reservation_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`hotel_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `reservation_id` (`reservation_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `hotel_id` (`hotel_id`),
  ADD KEY `room_type_id` (`room_type_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`),
  ADD KEY `room_type_id` (`room_type_id`);

--
-- Indexes for table `room_types`
--
ALTER TABLE `room_types`
  ADD PRIMARY KEY (`room_type_id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cancellations`
--
ALTER TABLE `cancellations`
  MODIFY `cancellation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `checkins`
--
ALTER TABLE `checkins`
  MODIFY `checkin_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `hotel_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `room_types`
--
ALTER TABLE `room_types`
  MODIFY `room_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `cancellations`
--
ALTER TABLE `cancellations`
  ADD CONSTRAINT `cancellations_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cancellations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cancellations_ibfk_3` FOREIGN KEY (`processed_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `checkins`
--
ALTER TABLE `checkins`
  ADD CONSTRAINT `checkins_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `checkins_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`hotel_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_3` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`room_type_id`) ON DELETE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`room_type_id`) ON DELETE CASCADE;

--
-- Constraints for table `room_types`
--
ALTER TABLE `room_types`
  ADD CONSTRAINT `room_types_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`hotel_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
