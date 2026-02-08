-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 08, 2026 at 11:53 AM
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
-- Database: `car_rental_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `pickup_type` varchar(20) NOT NULL,
  `delivery_location` text DEFAULT NULL,
  `driver_name` varchar(100) DEFAULT NULL,
  `driver_ic` varchar(30) DEFAULT NULL,
  `driver_license_no` varchar(20) DEFAULT NULL,
  `driver_contact` varchar(20) DEFAULT NULL,
  `driver_address` text DEFAULT NULL,
  `booking_status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `payment_status` varchar(20) DEFAULT 'unpaid',
  `payment_method` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `car_id`, `start_date`, `end_date`, `total_price`, `pickup_type`, `delivery_location`, `driver_name`, `driver_ic`, `driver_license_no`, `driver_contact`, `driver_address`, `booking_status`, `payment_status`, `payment_method`, `created_at`) VALUES
(5, 2, 4, '2026-02-08 18:15:00', '2026-02-14 18:15:00', 1220.00, 'self', '', 'jason', '12323131', '1234567dsakdjas', '0166251683', 'jason', 'pending', 'paid', 'online', '2026-02-08 10:14:23'),
(6, 2, 81, '2026-02-08 19:42:00', '2026-02-09 19:42:00', 670.00, 'delivery', 'dsadasdk', 'dasdasd', 'dasdsad', '1234567dsakdjas', '0166251683', 'dsadasd', 'cancelled', 'paid', 'online', '2026-02-08 10:43:06'),
(7, 2, 81, '2026-02-08 19:44:00', '2026-02-09 19:44:00', 620.00, 'self', '', 'jason', '123213', '1234567dsakdjas', '0166251683', '1313', 'pending', 'paid', 'online', '2026-02-08 10:44:49');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `car_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `car_name` varchar(100) NOT NULL,
  `car_brand` varchar(100) DEFAULT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `car_image` varchar(255) DEFAULT NULL,
  `status` enum('available','rented') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`car_id`, `category_id`, `car_name`, `car_brand`, `price_per_day`, `car_image`, `status`) VALUES
(4, 5, 'Myvi 1.5', 'Perodua', 120.00, 'myvi.webp', 'available'),
(81, 4, 'Axia', 'Perodua', 120.00, '698848aaa36a6.jfif', 'available'),
(82, 4, 'Bezza', 'Perodua', 180.00, '6988488d1980e.jfif', 'available'),
(83, 4, 'Saga', 'Proton', 95.00, '698848862b626.jfif', 'available'),
(84, 4, 'Wigo', 'Toyota', 110.00, '698848782ba43.jfif', 'available'),
(85, 4, 'Brio', 'Honda', 100.00, '6988486d1e25c.jfif', 'available'),
(86, 4, 'Celerio', 'Suzuki', 88.00, '6988486755b23.jfif', 'available'),
(87, 5, 'Vios', 'Toyota', 120.00, '698848612cc51.jfif', 'available'),
(88, 5, 'City', 'Honda', 140.00, '6988485ae47d1.jfif', 'available'),
(89, 5, 'Persona', 'Proton', 110.00, '6988484e88bc4.jfif', 'available'),
(90, 5, 'Camry', 'Toyota', 220.00, '6988483f17040.jfif', 'available'),
(91, 5, 'Accord', 'Honda', 230.00, '698848312616d.jfif', 'available'),
(92, 5, 'Myvi', 'Mazda', 100.00, '698848297c4cf.webp', 'available'),
(93, 6, 'Alza', 'Perodua', 160.00, '6988481e9ab4f.webp', 'available'),
(94, 6, 'Innova', 'Toyota', 200.00, '698848100cf4f.jfif', 'available'),
(95, 6, 'BR-V', 'Honda', 170.00, '6988481825695.jfif', 'available'),
(96, 6, 'Vellfire', 'Toyota', 400.00, '6988480846644.jfif', 'available'),
(97, 6, 'Alphard', 'Toyota', 420.00, '69884801e4ad0.jfif', 'available'),
(98, 6, 'Carnival', 'Kia', 350.00, '698847f979f8d.jfif', 'available'),
(99, 7, 'Corolla Cross', 'Toyota', 250.00, '698847f1c1c9f.jfif', 'available'),
(100, 7, 'CR-V', 'Honda', 280.00, '698847e99f1c6.jfif', 'available'),
(101, 7, 'CX-5', 'Mazda', 260.00, '698847e07e50f.jfif', 'available'),
(102, 7, 'X70', 'Proton', 220.00, '698847d959b5b.jfif', 'available'),
(103, 7, 'HR-V', 'Honda', 230.00, '698847d1a2d4e.jfif', 'available'),
(104, 7, 'Fortuner', 'Toyota', 300.00, '698847c9a04b3.jfif', 'available'),
(105, 8, 'GR86', 'Toyota', 450.00, '698847ada4909.jfif', 'available'),
(106, 8, 'GT-R', 'Nissan', 900.00, '698847a64f53e.jfif', 'available'),
(107, 8, 'M4', 'BMW', 650.00, '6988479cb9577.jfif', 'available'),
(108, 8, '911', 'Porsche', 1200.00, '6988478f06bb6.jfif', 'available'),
(109, 8, 'R8', 'Audi', 1000.00, '69884786273c6.jfif', 'available'),
(110, 8, 'Supra', 'Toyota', 550.00, '6988477bc413e.webp', 'available');

-- --------------------------------------------------------

--
-- Table structure for table `car_categories`
--

CREATE TABLE `car_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_categories`
--

INSERT INTO `car_categories` (`category_id`, `category_name`) VALUES
(4, 'Compart'),
(5, 'Sedan'),
(6, 'MPV'),
(7, 'SUV'),
(8, 'Sport');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','blacklisted') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `phone`, `password`, `role`, `created_at`, `status`) VALUES
(1, 'Admin', 'admin@carental.com', '0166251683', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-01-30 09:26:27', 'active'),
(2, 'Goh Jason', 'jason@gmail.com', '0166251683', '$2y$10$T6ob/hIFJsuQT6Bvt9sh1OQpnP8JON7vqpd6zze8vGvJXaB.BeE1i', 'user', '2026-02-06 21:51:39', 'active'),
(3, 'Goh Jason', 'limeexuan@gmail.com', '0166251683', '$2y$10$QmxNq/ItSoyV6/FSjhK37Odx5RD8hemw4B60.3qNp8TCnURxsrhWW', 'user', '2026-02-06 21:55:53', 'active'),
(4, 'jason', 'jason0208@gmail.com', '0169036998', '$2y$10$Tb5jFI1wqlVE48RXkTgVZuLLy4bVy6ZxS6K2CKMmEZF.F5caBO2KO', 'user', '2026-02-08 08:49:29', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`car_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `car_categories`
--
ALTER TABLE `car_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`),
  ADD UNIQUE KEY `email_3` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `car_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `car_categories`
--
ALTER TABLE `car_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`) ON DELETE CASCADE;

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `cars_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `car_categories` (`category_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
