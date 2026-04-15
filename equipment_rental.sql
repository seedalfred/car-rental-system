-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 12, 2026 at 03:01 PM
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
-- Database: `equipment_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `serial_number` varchar(255) NOT NULL,
  `condition` enum('excellent','good','fair','poor') DEFAULT 'good',
  `quantity` int(11) DEFAULT 1,
  `available_qty` int(11) DEFAULT 1,
  `daily_rate` decimal(10,2) DEFAULT 50.00,
  `image` varchar(500) DEFAULT NULL,
  `passengers` int(11) DEFAULT 5,
  `fuel_type` varchar(50) DEFAULT 'Petrol',
  `transmission` varchar(50) DEFAULT 'Automatic',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`id`, `name`, `category`, `serial_number`, `condition`, `quantity`, `available_qty`, `daily_rate`, `image`, `passengers`, `fuel_type`, `transmission`, `created_at`) VALUES
(1, 'Porsche 911 Carrera', 'Luxury', 'LUX-001-911', 'excellent', 2, 1, 200.00, 'assets/images/cars/fleets-image-1.jpg', 2, 'Petrol', 'Automatic', '2026-04-12 10:49:08'),
(2, 'Rolls Royce Phantom', 'Luxury', 'LUX-002-RP', 'excellent', 1, 0, 350.00, 'assets/images/cars/fleets-image-2.jpg', 5, 'Petrol', 'Automatic', '2026-04-12 10:49:08'),
(3, 'Mercedes S-Class', 'Luxury', 'LUX-003-SC', 'excellent', 2, 2, 380.00, 'assets/images/cars/fleets-image-4.jpg', 5, 'Diesel', 'Automatic', '2026-04-12 10:49:08'),
(4, 'Ferrari Daytona', 'Luxury', 'LUX-004-FD', 'excellent', 1, 1, 450.00, 'assets/images/cars/fleets-image-5.jpg', 2, 'Petrol', 'Automatic', '2026-04-12 10:49:08'),
(5, 'BMW X6', 'SUV', 'SUV-001-X6', 'excellent', 3, 2, 180.00, 'assets/images/cars/fleets-image-3.jpg', 7, 'Diesel', 'Automatic', '2026-04-12 10:49:08'),
(6, 'Audi Q8', 'SUV', 'SUV-002-Q8', 'good', 2, 2, 160.00, 'assets/images/cars/fleets-image-6.jpg', 5, 'Diesel', 'Automatic', '2026-04-12 10:49:08'),
(7, 'Range Rover Sport', 'SUV', 'SUV-003-RR', 'excellent', 2, 0, 190.00, 'assets/images/cars/car-image-1.jpg', 7, 'Diesel', 'Automatic', '2026-04-12 10:49:08'),
(8, 'Toyota Land Cruiser', 'SUV', 'SUV-004-LC', 'good', 3, 3, 120.00, 'assets/images/cars/car-image-2.jpg', 7, 'Diesel', 'Automatic', '2026-04-12 10:49:08'),
(9, 'Toyota Camry', 'Sedan', 'SED-001-CAM', 'excellent', 4, 3, 55.00, 'assets/images/cars/car-image-3.jpg', 5, 'Petrol', 'Automatic', '2026-04-12 10:49:08'),
(10, 'Honda Accord', 'Sedan', 'SED-002-ACC', 'good', 3, 3, 50.00, 'assets/images/cars/car-image-4.jpg', 5, 'Petrol', 'Automatic', '2026-04-12 10:49:08'),
(11, 'BMW 5 Series', 'Sedan', 'SED-003-B5', 'excellent', 2, 3, 120.00, 'assets/images/cars/car-image-5.jpg', 5, 'Diesel', 'Automatic', '2026-04-12 10:49:08'),
(12, 'Mercedes E-Class', 'Sedan', 'SED-004-EC', 'good', 2, 1, 130.00, 'assets/images/cars/car-image-6.jpg', 5, 'Diesel', 'Automatic', '2026-04-12 10:49:08'),
(13, 'Toyota Yaris', 'Economy', 'ECO-001-YAR', 'good', 5, 4, 35.00, 'assets/images/cars/car-collection-image-1-gold.png', 5, 'Petrol', 'Automatic', '2026-04-12 10:49:08'),
(14, 'Honda City', 'Economy', 'ECO-002-CIT', 'good', 4, 5, 38.00, 'assets/images/cars/car-collection-image-2-gold.png', 5, 'Petrol', 'Manual', '2026-04-12 10:49:08'),
(15, 'Hyundai Accent', 'Economy', 'ECO-003-ACC', 'fair', 3, 3, 30.00, 'assets/images/cars/car-collection-image-3-gold.png', 5, 'Petrol', 'Automatic', '2026-04-12 10:49:08'),
(16, 'Kia Rio', 'Economy', 'ECO-004-RIO', 'good', 4, 3, 32.00, 'assets/images/cars/car-collection-image-4-gold.png', 5, 'Petrol', 'Automatic', '2026-04-12 10:49:08'),
(17, 'Ford Mustang GT', 'Sports', 'SPT-001-MUS', 'excellent', 2, 2, 150.00, 'assets/images/cars/car-collection-image-5-gold.png', 4, 'Petrol', 'Manual', '2026-04-12 10:49:08'),
(18, 'Chevrolet Corvette', 'Sports', 'SPT-002-COR', 'excellent', 1, 1, 180.00, 'assets/images/cars/car-collection-image-6-gold.png', 2, 'Petrol', 'Automatic', '2026-04-12 10:49:08'),
(19, 'Tesla Model 3', 'Electric', 'ELE-001-TM3', 'excellent', 2, 2, 90.00, 'assets/images/cars/fleets-image-3.jpg', 5, 'Electric', 'Automatic', '2026-04-12 10:49:08'),
(20, 'Tesla Model X', 'Electric', 'ELE-002-TMX', 'good', 1, 1, 140.00, 'assets/images/cars/fleets-image-6.jpg', 7, 'Electric', 'Automatic', '2026-04-12 10:49:08'),
(21, 'Ford F-150', 'Truck', 'TRK-001-F15', 'good', 2, 2, 85.00, 'assets/images/cars/car-image-1.jpg', 5, 'Diesel', 'Automatic', '2026-04-12 10:49:08'),
(22, 'Toyota Hilux', 'Truck', 'TRK-002-HLX', 'good', 3, 3, 70.00, 'assets/images/cars/car-image-2.jpg', 5, 'Diesel', 'Manual', '2026-04-12 10:49:08'),
(23, 'Mercedes V-Class', 'Van', 'VAN-001-MVC', 'excellent', 2, 2, 110.00, 'assets/images/cars/fleets-image-4.jpg', 8, 'Diesel', 'Automatic', '2026-04-12 10:49:08'),
(24, 'Toyota Hiace', 'Van', 'VAN-002-THC', 'good', 3, 2, 75.00, 'assets/images/cars/fleets-image-5.jpg', 12, 'Diesel', 'Manual', '2026-04-12 10:49:08');

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `rent_qty` int(11) DEFAULT 1,
  `rent_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('active','returned','overdue') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`id`, `user_id`, `equipment_id`, `rent_qty`, `rent_date`, `due_date`, `return_date`, `status`, `created_at`) VALUES
(1, 2, 1, 1, '2026-04-10', '2026-04-17', NULL, 'active', '2026-04-12 10:49:08'),
(2, 3, 6, 1, '2026-04-08', '2026-04-15', NULL, 'active', '2026-04-12 10:49:08'),
(3, 4, 9, 1, '2026-04-12', '2026-04-19', NULL, 'active', '2026-04-12 10:49:08'),
(5, 6, 22, 1, '2026-04-09', '2026-04-16', NULL, 'active', '2026-04-12 10:49:08'),
(6, 2, 11, 1, '2026-03-25', '2026-04-01', '2026-04-12', 'returned', '2026-04-12 10:49:08'),
(7, 4, 17, 1, '2026-03-28', '2026-04-04', NULL, 'overdue', '2026-04-12 10:49:08'),
(8, 3, 10, 1, '2026-03-15', '2026-03-22', '2026-03-22', 'returned', '2026-04-12 10:49:08'),
(9, 5, 13, 1, '2026-03-10', '2026-03-17', '2026-03-16', 'returned', '2026-04-12 10:49:08'),
(10, 6, 7, 1, '2026-03-20', '2026-03-27', '2026-03-27', 'returned', '2026-04-12 10:49:08'),
(11, 2, 20, 1, '2026-02-28', '2026-03-07', '2026-03-06', 'returned', '2026-04-12 10:49:08'),
(12, 3, 24, 1, '2026-03-01', '2026-03-08', '2026-03-08', 'returned', '2026-04-12 10:49:08'),
(13, 4, 15, 1, '2026-02-20', '2026-02-27', '2026-02-27', 'returned', '2026-04-12 10:49:08'),
(14, 2, 7, 1, '2026-04-12', '2026-04-19', NULL, 'active', '2026-04-12 13:00:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'Admin User', 'admin@driverent.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-04-12 10:49:08'),
(2, 'John Parker', 'john@example.com', 'johnparker', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '2026-04-12 10:49:08'),
(3, 'Sarah Mitchell', 'sarah@example.com', 'sarahm', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '2026-04-12 10:49:08'),
(4, 'David Chen', 'david@example.com', 'davidc', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '2026-04-12 10:49:08'),
(5, 'Emma Williams', 'emma@example.com', 'emmaw', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '2026-04-12 10:49:08'),
(6, 'Michael Brown', 'michael@example.com', 'michaelb', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '2026-04-12 10:49:08'),
(7, 'Lisa Rodriguez', 'lisa@example.com', 'lisar', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '2026-04-12 10:49:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `equipment_id` (`equipment_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
