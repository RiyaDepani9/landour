-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 05:59 AM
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
-- Database: `landour`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `payment` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `address`, `total`, `payment`, `created_at`) VALUES
(1, 'Dhruvi', 'dhruvi@gmail.com', 'mota mouva, Rajkot ', 750.00, 'Cash on Delivery', '2026-04-09 16:25:28'),
(2, 'khushi', 'khushi@gmail.com', 'morvi', 250.00, 'Cash on Delivery', '2026-04-09 17:21:27'),
(3, 'Dhruvi', 'dhruvi@gmail.com', 'mota mouva, Rajkot ', 2400.00, 'Cash on Delivery', '2026-04-09 18:54:05'),
(4, 'Manav', 'manav@gmail.com', 'morbi', 2600.00, 'Cash on Delivery', '2026-04-09 19:11:12'),
(5, 'adminq', 'admin@rku.ac.in', 'fdgf', 4325.00, 'Cash on Delivery', '2026-04-10 06:08:05'),
(6, 'Dhruvi', 'dhruvi@gmail.com', 'mota mouva, Rajkot ', 240.00, 'Cash on Delivery', '2026-04-14 10:07:04');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `image`, `created_at`, `description`) VALUES
(2, 'Eggless Dutch Truffle Cake', 650.00, 'cakes', 'cake2.jpg', '2026-04-09 11:22:28', 'Layers of dark cocoa ganache and moist chocolate sponge cake.'),
(6, 'Chocoholic Cake', 750.00, 'cakes', 'cake6.jpg', '2026-04-09 11:26:14', 'Layers of smooth dark, milk and white chocolate mousse on a base of moist sponge cake.'),
(8, 'Hazelnut Praline Mousse Cake', 875.00, 'cakes', 'cake8.jpg', '2026-04-09 11:34:00', 'Layers of house-made hazelnut praline, chocolate mousse and chocolate sponge cake, finished with a hazelnut chocolate glaze and toasted hazelnuts.'),
(9, 'Lotus Biscoff Bento Cheesecake', 595.00, 'cakes', 'cake9.jpg', '2026-04-09 11:35:35', 'Fruit compote and a blend of custard with our signature diplomat cream layered between soft vanilla sponge cake, topped with fresh fruits. '),
(10, 'New York Style Baked Cheesecake', 725.00, 'cakes', 'cake10.jpg', '2026-04-09 11:37:30', 'Classic creamy cheesecake baked on a cookie crust and topped with meringue.'),
(11, 'Dutch Truffle Cake', 650.00, 'cakes', 'cake11.jpg', '2026-04-09 11:38:34', 'Layers of dark cocoa ganache and moist chocolate sponge cake.\n\nAllergens - Wheat, Dairy, Soy'),
(12, 'Eggless Red Velvet Cake', 675.00, 'cakes', 'cake12.jpg', '2026-04-09 11:40:01', 'Layers of cream cheese frosting and moist red velvet sponge cake.'),
(13, 'Choco-Vanilla Oreo Cake', 500.00, 'cakes', 'cake13.jpg', '2026-04-09 11:40:47', 'Choco-Vanilla Oreo Cake'),
(14, 'Eggless Fresh Cream Pineapple Cake', 675.00, 'cakes', 'cake14.jpg', '2026-04-09 11:42:23', 'Layers of fresh cream, house-made pinepple compote and vanilla sponge cake.'),
(15, 'Choco Chip Brownie', 115.00, 'brownies', 'b1.jpg', '2026-04-09 11:43:34', 'Dense fudgy brownie made with couverture chocolate, that will simply melt in your mouth!'),
(16, 'Cookie Brownie', 115.00, 'brownies', 'b2.jpg', '2026-04-09 11:44:14', 'Dense and gooey brownie made with couverture chocolate chips.\n\nAllergens'),
(17, 'Millionaire Brownie', 125.00, 'brownies', 'b3.jpg', '2026-04-09 11:47:58', 'Soft buttery caramel sandwiched between our choco chip brownie and a layer of dark chocolate truffle.'),
(18, 'Overload Brownie', 125.00, 'brownies', 'b4.jpg', '2026-04-09 11:48:38', 'Dense and decadant chocolate brownie made with generous amounts of real dark chocolate.'),
(19, 'Walnut Brownie', 115.00, 'brownies', 'b5.jpg', '2026-04-09 11:49:28', 'Fudgy and fabulous brownie made with couverture chocolate and walnuts.'),
(20, 'Eggless Outrageous Chocolate Brownie', 125.00, 'brownies', 'b6.jpg', '2026-04-09 11:50:17', 'Dense brownie made with couverture chocolate, ground almonds and flax.'),
(21, 'Eggless Walnut Brownie', 115.00, 'brownies', 'b7.jpg', '2026-04-09 11:50:59', 'Fudgy and fabulous brownie made with couverture chocolate and walnuts.'),
(22, 'Eggless Millionaire Brownie', 125.00, 'brownies', 'b8.jpg', '2026-04-09 11:52:34', 'Soft buttery caramel sandwiched between our choco chip brownie and a layer of dark chocolate truffle.'),
(23, 'Eggless Choco Chip Brownie', 115.00, 'brownies', 'b9.jpg', '2026-04-09 11:53:46', 'Dense fudgy brownie made with couverture chocolate, that will simply melt in your mouth!'),
(24, 'Almond Biscotti', 240.00, 'cookies', 'c1.jpg', '2026-04-09 11:55:01', 'Double baked Italian biscuits loaded with almonds and flavoured with fennel seeds and a hint of orange.'),
(25, 'Butter Palmiers', 95.00, 'cookies', 'c2.jpg', '2026-04-09 11:55:40', 'Crisp buttery puff pastry rolled in caster sugar and caramelised. Allergens - Wheat, Dairy'),
(26, 'Butter Cookies', 325.00, 'cookies', 'c4.jpg', '2026-04-09 11:56:59', 'Crisp cookies made with almond flour that are the perfect teatime accompaniment.'),
(27, 'Chocolate Coated Biscuits', 300.00, 'cookies', 'c5.jpg', '2026-04-09 11:57:49', 'Crisp biscuits dipped in milk or dark chocolate, these are loved by kids and adults alike.'),
(29, 'Hazelnut Cookies', 420.00, 'cookies', 'c7.jpg', '2026-04-09 11:59:28', 'Crunchy cookies with hazelnut bits and hazelnut praline, coated in dark chocolate. Best enjoyed with milk or on their own.'),
(31, 'Strawberry Jam & Butter Cookies', 280.00, 'cookies', 'c8.jpg', '2026-04-09 12:01:51', 'Crisp buttery cookies with a centre topping of strawberry jam. Enjoy them with a hot beverage or on their own.'),
(32, 'Oats & Raisins Big Cookie', 80.00, 'cookies', 'c10.jpg', '2026-04-09 12:02:44', 'Soft and chewy cookie made with the goodness of super grain oats, raisins, butter and jaggery. With zero maida, it\'s the perfect wholesome snack!'),
(33, 'Double Choco Chip Cookies', 250.00, 'cookies', 'c11.jpg', '2026-04-09 12:07:58', NULL),
(34, ' 1 Eggless Almond Biscotti 150g', 240.00, 'cookies', 'c12.jpg', '2026-04-09 12:09:07', NULL),
(35, 'Chocolate Chip Big Cookie', 95.00, 'cookies', 'c13.jpg', '2026-04-09 12:09:49', NULL),
(36, 'Almond Rocks 250g', 650.00, 'hampers', 'h1.jpg', '2026-04-09 12:14:10', NULL),
(37, 'Almond Rocks 250g', 1300.00, 'hampers', 'h2.jpg', '2026-04-09 12:14:59', NULL),
(38, 'Premium Gift Hamper Basket', 1700.00, 'hampers', 'h3.jpg', '2026-04-09 12:15:55', NULL),
(39, 'Premium Gift Hamper Basket', 2300.00, 'hampers', 'h4.jpg', '2026-04-09 12:17:11', NULL),
(40, 'Indulgence Gift Hamper Basket (Eggless)', 3200.00, 'hampers', 'h5.jpg', '2026-04-09 12:18:01', NULL),
(41, 'Premium Gift Hamper Bag', 800.00, 'hampers', 'h6.jpg', '2026-04-09 12:19:20', NULL),
(42, 'Luxury Gift Hamper Box', 2999.00, 'hampers', 'h7.jpg', '2026-04-09 12:20:27', NULL),
(43, 'Cookies Collection Gift Set (4)', 955.00, 'hampers', 'h8.jpg', '2026-04-09 12:21:25', NULL),
(46, 'Cookies Collection Gift Set (3)', 675.00, 'gift', 'h10.jpg', '2026-04-09 18:55:53', 'dfghbvcxdfghj,mnbvcdrtyukjbv'),
(48, 'Cookies Collection Gift Set (3)', 675.00, 'gift', 'h10.jpg', '2026-04-09 19:47:47', 'asghjkjhgfdfgytryjhghbv'),
(49, 'Cookies Collection Gift Set (3)', 675.00, 'gift', 'h8.jpg', '2026-04-09 19:50:45', 'asdfghjklkjhdsxdcfvgbhj'),
(53, 'Nutella Hazelnut Brownie', 1674.00, 'brownies', 'b10.jpg', '2026-05-04 03:08:20', '100% Wholewheat Double Chocolate Brownies with a generous amount of warm toasted Hazelnuts and Nutella topping\r\n( Zero maida, Zero Artificial Flavoring)');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'Liza Bhundiya', 'liza@gmail.com', '$2y$10$zxJkRAy.ijGgaqm4KOafjObtl5lbs7KeVtT6hwPWwJHH1bITUVDn2', '2026-04-09 10:34:48', 'admin'),
(2, 'Nirali Dave', 'nirali@gmail.com', '$2y$10$gknS618l..BZFcAvsqgv5eKA6iN.5zzXAK1ziPYs9ET3mx.fyAQ/.', '2026-04-09 10:35:08', 'user'),
(3, 'Dhruvi', 'dhruvi@gmail.com', '$2y$10$2CqwYvpLeDja3WOG.Nv.z.XQVACb6w7ZSix5ALOvaLy4jixbh9tJ2', '2026-04-09 13:12:16', 'user'),
(4, 'Riya', 'riya@gmail.com', '$2y$10$Swl14xzwLo9hH/94p/ZfKObHTIDP2VO0Raw.6k.JoAS90ImFxss0G', '2026-04-09 13:46:07', 'admin'),
(6, 'Manav', 'manav@gmail.com', '$2y$10$oMcZyah5Go2p4k3BpXrlZOpN4cJZZxk31.6X3zF2X9aa3ILtXQa7.', '2026-04-09 19:09:01', 'user'),
(7, 'admin', 'admin@gmail.com', '$2y$10$5qGSoMkYp8YyMsxVcd1.3O9u1FVNtVUmZiBThOnNLf2USeDTVHz5i', '2026-04-10 06:09:01', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
