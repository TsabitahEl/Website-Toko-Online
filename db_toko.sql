-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2025 at 10:01 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_toko`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `stock`) VALUES
(1, 'Baju Kaos', '75000.00', 'assets/images/products/product_1754984633_689af0b96ef30.jpg', 99),
(2, 'Celana Jeans', '150000.00', 'assets/images/products/product_1754984622_689af0aeee9e4.jpg', 97),
(3, 'Sepatu Sneakers', '250000.00', 'assets/images/products/product_1754984595_689af093626a3.jpg', 99),
(4, 'Celana Kerja', '29000.00', 'assets/images/products/product_1754984566_689af07633f99.jpg', 56),
(5, 'Pasmina Kaos', '19000.00', 'assets/images/products/product_1754984798_689af15ed5263.jpg', 29),
(6, 'Tas Sekolah', '135000.00', 'assets/images/products/product_1754985642_689af4aa6c20e.jpg', 142),
(7, 'Tote Bag', '35000.00', 'assets/images/products/product_1754985668_689af4c4db501.jpg', 23);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','completed','cancelled') DEFAULT 'completed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `total_amount`, `payment_method`, `transaction_date`, `status`, `created_at`) VALUES
(1, 1, '458000.00', 'cash', '2025-08-12 06:58:53', 'completed', '2025-08-12 07:17:27'),
(2, 1, '225000.00', 'cash', '2025-08-12 07:05:22', 'completed', '2025-08-12 07:17:27'),
(3, 4, '198000.00', 'ewallet', '2025-08-12 07:58:10', 'completed', '2025-08-12 07:58:10');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `transaction_items`
--

INSERT INTO `transaction_items` (`id`, `transaction_id`, `product_id`, `product_name`, `quantity`, `price`, `subtotal`) VALUES
(1, 1, 3, 'Sepatu Sneakers', 1, '250000.00', '250000.00'),
(2, 1, 2, 'Celana Jeans', 1, '150000.00', '150000.00'),
(3, 1, 4, 'Celana Kerja', 2, '29000.00', '58000.00'),
(4, 2, 1, 'Baju Kaos', 1, '75000.00', '75000.00'),
(5, 2, 2, 'Celana Jeans', 1, '150000.00', '150000.00'),
(6, 3, 2, 'Celana Jeans', 1, '150000.00', '150000.00'),
(7, 3, 4, 'Celana Kerja', 1, '29000.00', '29000.00'),
(8, 3, 5, 'Pasmina Kaos', 1, '19000.00', '19000.00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'coba@gmail.com', '$2y$10$BwgyYeEyEei/bOV.zKkaU.bC0Zo7045uElHiTxZAQyMk6yPJWHXVq', 'user'),
(2, 'admin', '$2y$10$RVuRFFw6chu2TRKDFtMAFOpldxFBzhd37v2PQITEP2Pk4h/AdTb3.', 'admin'),
(3, 'admin1', '$2y$10$24c5j5iYvOMbCJKYu7wnIOl2p2wMXeNe94pr.ddhkcp0r3htNHgOy', 'admin'),
(4, 'user1', '$2y$10$bwPaROHKRKI93Y1IdnWJ6uF9cFUVxR8IY60MCuObGcDM9WIjeEBiO', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `product_id` (`product_id`);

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
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`),
  ADD CONSTRAINT `transaction_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
