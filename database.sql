-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 04, 2025 at 04:10 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gratis_vehicles`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(3, 'admin', '$2y$10$PR8FVYUTjEOqY6GaB8ks8OXU7h4O7TarD3lbFwSaJ6Mtg/viv/0SO', '2025-11-04 02:28:05');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL,
  `make` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `year` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `mileage` int(11) DEFAULT NULL,
  `vehicle_condition` enum('New','Used') DEFAULT 'New',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `make`, `model`, `year`, `price`, `image_url`, `description`, `mileage`, `vehicle_condition`, `created_at`) VALUES
(1, 'Toyota', 'Camry', 2024, 28999.00, 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=500', 'Brand new Toyota Camry with all the latest features. Excellent fuel economy and reliability.', 15, 'New', '2025-11-04 02:11:41'),
(2, 'Honda', 'Accord', 2024, 30500.00, 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=500', 'Spacious sedan with advanced safety features and comfortable interior.', 8, 'New', '2025-11-04 02:11:41'),
(3, 'Ford', 'F-150', 2024, 45999.00, 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=500', 'Powerful pickup truck, perfect for work and play. Best-in-class towing capacity.', 22, 'New', '2025-11-04 02:11:41'),
(4, 'Tesla', 'Model 3', 2024, 42990.00, 'https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=500', 'Electric sedan with autopilot capabilities and long range battery.', 5, 'New', '2025-11-04 02:11:41'),
(5, 'Chevrolet', 'Silverado', 2024, 43500.00, 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=500', 'Durable and dependable full-size pickup truck with modern technology.', 12, 'New', '2025-11-04 02:11:41'),
(6, 'BMW', '3 Series', 2024, 44500.00, 'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=500', 'Luxury sports sedan with premium interior and dynamic driving experience.', 10, 'New', '2025-11-04 02:11:41'),
(7, 'Mercedes-Benz', 'C-Class', 2024, 46900.00, 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=500', 'Elegant luxury sedan with cutting-edge technology and comfort.', 7, 'New', '2025-11-04 02:11:41'),
(8, 'Mazda', 'CX-5', 2024, 32900.00, 'https://images.unsplash.com/photo-1581540222194-0def2dda95b8?w=500', 'Compact SUV with sporty handling and upscale interior design.', 18, 'New', '2025-11-04 02:11:41'),
(9, 'Nissan', 'Altima', 2024, 27900.00, 'https://images.unsplash.com/photo-1542362567-b07e54358753?w=500', 'Comfortable midsize sedan with excellent safety ratings.', 20, 'New', '2025-11-04 02:11:41'),
(10, 'Hyundai', 'Tucson', 2024, 29500.00, 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=500', 'Stylish compact SUV with great warranty and modern features.', 14, 'New', '2025-11-04 02:11:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
