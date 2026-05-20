-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 20, 2026 at 03:51 PM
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
-- Database: `hotel_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_id` int(11) DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'cash',
  `selected_rooms` text DEFAULT NULL,
  `proof_payment` varchar(255) DEFAULT NULL,
  `down_payment` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `room_id`, `check_in`, `check_out`, `guests`, `total_price`, `status`, `created_at`, `customer_id`, `payment_method`, `selected_rooms`, `proof_payment`, `down_payment`) VALUES
(16, 17, 3, '2026-05-23', '2026-05-25', 10, 20.00, 'pending', '2026-05-20 12:28:40', 8, 'card', '11', '1779280120_Screenshot 2026-05-13 205829.png', 5.00),
(17, 17, 4, '2026-05-22', '2026-05-23', 10, 600.00, 'pending', '2026-05-20 13:05:26', 9, 'card', '1,2', '1779282326_Screenshot 2026-05-15 004116.png', 150.00),
(18, 18, 5, '2026-05-20', '2026-05-23', 2, 9000.00, 'pending', '2026-05-20 13:48:12', 10, 'cash', '31', '1779284892_lavista.jpg', 600.00);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `full_name`, `email`, `phone`, `address`, `created_at`) VALUES
(5, 14, 'Jamie Bantugan', 'jamiebantugan@gmail.com', '0912345698', NULL, '2026-05-03 14:38:09'),
(6, 15, 'Jannel Puke', 'jannelpuke@gmail.com', '0954662122', NULL, '2026-05-03 14:42:03'),
(7, 16, 'Lita Bantugan', 'litabantugan@gmail.com', '09504840964', NULL, '2026-05-06 14:11:40'),
(8, 17, 'jebi bading', 'jamiebantugan@gmail.com', '0912345698', NULL, '2026-05-20 12:28:40'),
(9, 17, 'Jannel Puke', 'litabantugan@gmail.com', '09504840964', NULL, '2026-05-20 13:05:26'),
(10, 18, 'Jonas Hernandez', 'hernandez@gmail.com', '0912345698', NULL, '2026-05-20 13:48:12');

-- --------------------------------------------------------

--
-- Table structure for table `resort_rooms`
--

CREATE TABLE `resort_rooms` (
  `id` int(11) NOT NULL,
  `resort_id` int(11) NOT NULL,
  `room_number` int(11) NOT NULL,
  `status` enum('available','booked') NOT NULL DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resort_rooms`
--

INSERT INTO `resort_rooms` (`id`, `resort_id`, `room_number`, `status`) VALUES
(1, 4, 1, 'booked'),
(2, 4, 2, 'booked'),
(3, 4, 3, 'available'),
(4, 4, 4, 'available'),
(5, 4, 5, 'available'),
(6, 4, 6, 'available'),
(7, 4, 7, 'available'),
(8, 4, 8, 'available'),
(9, 4, 9, 'available'),
(10, 4, 10, 'available'),
(11, 3, 1, 'booked'),
(12, 3, 2, 'available'),
(13, 3, 3, 'available'),
(14, 3, 4, 'available'),
(15, 3, 5, 'available'),
(16, 3, 6, 'available'),
(17, 3, 7, 'available'),
(18, 3, 8, 'available'),
(19, 3, 9, 'available'),
(20, 3, 10, 'available'),
(21, 2, 1, 'available'),
(22, 2, 2, 'available'),
(23, 2, 3, 'available'),
(24, 2, 4, 'available'),
(25, 2, 5, 'available'),
(26, 2, 6, 'available'),
(27, 2, 7, 'available'),
(28, 2, 8, 'available'),
(29, 2, 9, 'available'),
(30, 2, 10, 'available'),
(31, 5, 1, 'booked'),
(32, 5, 2, 'available'),
(33, 5, 3, 'available'),
(34, 5, 4, 'available'),
(35, 5, 5, 'available'),
(36, 5, 6, 'available'),
(37, 5, 7, 'available'),
(38, 5, 8, 'available'),
(39, 5, 9, 'available'),
(40, 5, 10, 'available');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `resort_name` varchar(255) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `capacity` int(11) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` enum('available','booked') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_rooms` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `resort_name`, `room_type`, `price`, `capacity`, `description`, `image`, `status`, `created_at`, `total_rooms`) VALUES
(2, 'La Jolla', 'Deluxe', 3000.00, 100, 'A deluxe villa for your family or friends to stay in with a overlooking view of the ocean', '1777290022_la jolla.jpg', 'available', '2026-04-27 11:40:22', 1),
(3, 'Las Casas Filipinas De Acuzar', 'Luxury', 10.00, 100, 'Looking for 1800\'s vibe? heres a perfect luxary resort villa for you', '1777299935_acuzar.jpg', 'available', '2026-04-27 14:25:35', 1),
(4, 'Villa Amanda', 'Family', 300.00, 100, 'dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddsfasfsfafad', '1777698842_One pièce best moment.jpg', 'available', '2026-05-02 05:14:02', 1),
(5, 'La Vista', 'Family', 3000.00, 100, 'A nice place to relax with your love ones', '1779284677_lavista.jpg', 'available', '2026-05-20 13:44:37', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(8, 'Jamiehey', '$2y$10$QM8qrc6dsN5yeImUqpFAG.UxkUH4Iry6rWE77kmQNqYfLZMgftf4m', 'admin', '2026-05-03 13:22:26'),
(9, 'Jannelhey', '$2y$10$KwcWirOznX76RqsLx2gXMeHU9dWnSluyqxUmqbJqyyzsMtY5hApSq', 'admin', '2026-05-03 13:22:26'),
(10, 'Rechiehey', '$2y$10$ktV72Za5jU3bL7DwUdS4VOt2SCuHzYBU6DYkx03v.WEaFY4Q433yq', 'admin', '2026-05-03 13:22:26'),
(14, 'Loki', '$2y$10$yXGgVuUYuPUT8BUP8YLyEu6ncJV5E6Aa/9.DVbG0YPq/qiAA4WxmK', 'user', '2026-05-03 13:48:32'),
(15, 'Buney', '$2y$10$gg1VyXi2mhxBa3Z84s9sC.rN6GvpXfEfCnUoGBGuCTPi/OiIGmgeW', 'user', '2026-05-03 14:41:06'),
(16, 'Alliyah', '$2y$10$zWVVsfbicw/NsMOiGpG/6.tallrus/qjDPDrcgEWdsfcurR9fGVz6', 'user', '2026-05-06 08:39:48'),
(17, 'Jewel', '$2y$10$wVSJdbwWvxUP8A9gAUocJ.ZWttmvOrrDnakOqEgVuTdO.nQb.i6we', 'user', '2026-05-20 10:28:11'),
(18, 'Jonas', '$2y$10$XLq3c7XccbgRItRPHcy20e0dgr.iAf3SyF9d.AcB7ij1Cn3Am0LlS', 'user', '2026-05-20 13:45:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `resort_rooms`
--
ALTER TABLE `resort_rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resort_id` (`resort_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `resort_rooms`
--
ALTER TABLE `resort_rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resort_rooms`
--
ALTER TABLE `resort_rooms`
  ADD CONSTRAINT `resort_rooms_ibfk_1` FOREIGN KEY (`resort_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
