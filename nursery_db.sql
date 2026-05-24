-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2025 at 01:14 PM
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
-- Database: `nursery_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'Khushi Khate', 'khushi@gmail.com', '$2y$10$2pDocaqmjCo839M8vjBTOuINklGc5sdp9fpRxPsP06TNqB7FFN5OO');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`) VALUES
(1, 'Indoor', 'assets/images/categories/indoor.jpg'),
(2, 'Medicinal', 'assets/images/categories/medicinal.jpg'),
(3, 'Fruits', 'assets/images/categories/fruits.jpg'),
(4, 'Flowers', 'assets/images/categories/flowers.jpg'),
(5, 'Bonsai', 'assets/images/categories/bonsai.jpg'),
(6, 'Cactus', 'assets/images/categories/cactus.jpg'),
(7, 'Religious', 'assets/images/categories/religious.jfif'),
(9, 'Trending Products', 'Images/Beautiful Indoor Plants.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `number` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `number`, `email`, `message`, `submitted_at`) VALUES
(1, 'Mayuri Likhitkar', '0987654321', 'mayuri@gmail.com', 'This is simple message', '2025-04-03 15:35:59'),
(3, 'Manasvi Mohod', '9960265154', 'manasvi@gmail.com', 'bhgh', '2025-04-05 05:06:19');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `user_id`, `product_id`) VALUES
(5, 1, 2),
(7, 1, 6),
(13, 1, 31),
(18, 1, 4),
(20, 1, 23),
(21, 1, 15),
(22, 1, 19);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` varchar(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `alternate_number` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `district` varchar(50) DEFAULT NULL,
  `taluka` varchar(50) DEFAULT NULL,
  `village_city` varchar(50) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `order_status` enum('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `product_id`, `quantity`, `total_price`, `full_name`, `mobile_number`, `alternate_number`, `address`, `pincode`, `state`, `district`, `taluka`, `village_city`, `payment_method`, `order_status`, `order_date`, `payment_id`) VALUES
('ORD1742116156', 4, 1, 0, 500.00, 'Khushi Khate', '7558427950', '98567456546', 'Pravin nagar', '443605', 'Maharashtra', 'Amravati', 'Amravati', 'Amravati', 'Cash on Delivery', 'Processing', '2025-03-16 09:09:16', NULL),
('ORD1743919340', 1, 23, 2, 138.00, 'Rohit Sen ', '7058885263', '98567456546', 'cfewv', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Cash on Delivery', 'Delivered', '2025-04-06 06:02:20', NULL),
('ORD1743993867', 1, 40, 1, 999.00, 'Manasvi Mohod', '9960286184', '98567456546', 'Amravati', '444604', 'Maharashtra', 'Amravati', 'Amravati', 'Amravati', 'Online Payment', 'Pending', '2025-04-07 02:44:27', NULL),
('ORD1743994954', 1, 39, 1, 299.00, 'Manasvi Mohod', '9960286184', '98567456546', 'Amravati', '444604', 'Maharashtra', 'Amravati', 'Amravati', 'Amravati', 'Online Payment', 'Pending', '2025-04-07 03:02:34', NULL),
('ORD1743995742', 1, 39, 1, 299.00, 'Manasvi Mohod', '9960286184', '98567456546', 'Amravati', '444604', 'Maharashtra', 'Amravati', 'Amravati', 'Amravati', 'Online Payment', 'Pending', '2025-04-07 03:15:42', NULL),
('ORD1743997455', 1, 31, 1, 79.00, 'Ayush Gayki', '7058885263', '98567456546', 'axaxa', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Amravati', 'Online Payment', 'Pending', '2025-04-07 03:44:15', NULL),
('ORD1744000007', 1, 36, 2, 138.00, 'Rohit Sen ', '7058885263', '98567456546', 'Address', '443404', 'Maharashtra', 'Amravati', 'Amravati', 'Amravati', 'Cash on Delivery', 'Pending', '2025-04-07 04:26:47', NULL),
('ORD1744000740', 1, 67, 1, 1.00, 'Ayush Gayki', '7058885263', '7058885263', 'Amravati', '443404', 'Maharashtra', 'Amravati', 'Amravati', 'Amravati', 'Online Payment', 'Pending', '2025-04-07 04:39:00', 'pay_QG2LtBY5CZRnfe'),
('ORD1744000809', 1, 67, 3, 3.00, 'Ayush Gayki', '7058885263', '98567456546', 'Amravati', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Online Payment', 'Pending', '2025-04-07 04:40:09', ''),
('ORD1744000894', 1, 40, 1, 999.00, 'Ayush Gayki', '7058885263', '98567456546', 'Amravati', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Online Payment', 'Shipped', '2025-04-07 04:41:34', 'pay_QG2V5LNncB7O2i'),
('ORD1744001000', 1, 28, 1, 59.00, 'Ayush Gayki', '7058885263', '98567456546', 'fgrehr', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Online Payment', 'Pending', '2025-04-07 04:43:20', 'pay_QG2WxLRq2x3JhP'),
('ORD1744001521', 1, 28, 1, 59.00, 'Ayush Gayki', '7058885263', '98567456546', 'cv vdsc', '443404', 'Maharashtra', 'Amravati', 'Nandura', 'Nimgaon', 'Online Payment', 'Pending', '2025-04-07 04:52:01', 'pay_QG2g7DMHVZnwTi'),
('ORD1744001652', 1, 22, 1, 79.00, 'Ayush Gayki', '7058885263', '98567456546', 'dsvdee', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Online Payment', 'Pending', '2025-04-07 04:54:12', 'pay_QG2iNTWisQCsgR'),
('ORD1744002738', 1, 31, 1, 79.00, 'Ayush Gayki', '7058885263', '98567456546', 'csdsf', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Cash on Delivery', 'Pending', '2025-04-07 05:12:18', ''),
('ORD1744002872', 1, 31, 1, 79.00, 'Ayush Gayki', '7058885263', '98567456546', 'ssfsf', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Online Payment', 'Pending', '2025-04-07 05:14:32', 'pay_QG33udf6IP6vSK'),
('ORD1744003248', 1, 31, 1, 79.00, 'Ayush Gayki', '7058885263', '98567456546', 'ssfsf', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Online Payment', 'Pending', '2025-04-07 05:20:48', 'pay_QG3AX4Kyg9oJKR'),
('ORD1744003570', 1, 31, 1, 79.00, 'Ayush Gayki', '7058885263', '98567456546', 'efef4f', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Online Payment', 'Pending', '2025-04-07 05:26:10', 'pay_QG3G9aY9pRZfJW'),
('ORD1744003647', 1, 31, 1, 79.00, 'Ayush Gayki', '7058885263', '98567456546', 'csfsf', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Amravati', 'Cash on Delivery', 'Pending', '2025-04-07 05:27:27', ''),
('ORD1744003697', 1, 40, 1, 999.00, 'Ayush Gayki', '7058885263', '98567456546', 'sffwfwfw', '444601', 'Maharashtra', 'Amravati', 'Amravati', 'Amravati', 'Online Payment', 'Pending', '2025-04-07 05:28:17', 'pay_QG3IQWukNwS0mI'),
('ORD1744004361', 1, 31, 1, 79.00, 'Balaji Hiware', '7507291222', '98567456546', 'Shelubazar', '444402', 'Maharashtra', 'washim', 'Mangrulpir', 'Shelubazar', 'Cash on Delivery', 'Pending', '2025-04-07 05:39:21', ''),
('ORD1744004914', 1, 40, 1, 999.00, 'Balaji Hiware', '7058885263', '98567456546', 'asd', 'aasd', 'asd', 'asd', 'asd', 'asd', 'Cash on Delivery', 'Pending', '2025-04-07 05:48:34', ''),
('ORD1744004981', 1, 40, 1, 999.00, 'Balaji Hiware', '7058885263', '98567456546', 'asd', 'aasd', 'asd', 'asd', 'asd', 'asd', 'Online Payment', 'Pending', '2025-04-07 05:49:41', 'pay_QG3f1vhAPBBiIr'),
('ORD1744005063', 1, 40, 1, 999.00, 'Bala Hiware', '7507291222', '235245262', 'asd', 'aasd', 'asd', 'asd', 'asd', 'asd', 'Cash on Delivery', 'Pending', '2025-04-07 05:51:03', 'pay_QG3f1vhAPBBiIr'),
('ORD1744005122', 1, 40, 1, 999.00, 'Bala Hiware', '7507291222', '235245262', 'asd', 'aasd', 'asd', 'asd', 'asd', 'asd', '', 'Pending', '2025-04-07 05:52:02', 'pay_QG3f1vhAPBBiIr'),
('ORD1744005556', 1, 40, 1, 999.00, 'Bala Hiware', '7507291222', '235245262', 'asd', 'aasd', 'asd', 'asd', 'asd', 'asd', 'Online Payment', 'Pending', '2025-04-07 05:59:16', 'pay_QG3p4LoVAOsQuA'),
('ORD1744006288', 1, 31, 3, 237.00, 'Balaji Hiware', '7507291222', '7058885263', 'Asta Nagar, Shelubazar', '444402', 'Maharashtra', 'washim', 'Mangrulpir', 'Shelubazar', 'Cash on Delivery', 'Pending', '2025-04-07 06:11:28', ''),
('ORD1744006317', 1, 31, 3, 237.00, 'Balaji Hiware', '7507291222', '7058885263', 'Asta Nagar, Shelubazar', '444402', 'Maharashtra', 'washim', 'Mangrulpir', 'Shelubazar', 'Online Payment', 'Pending', '2025-04-07 06:11:57', 'pay_QG42YnEc4csJkL'),
('ORD1744011162', 1, 31, 1, 79.00, 'Khushi Khate', '7058885263', '98567456546', 'pravin nagar', '444604', 'Maharashtra', 'Amravati', 'Amravati', 'Amravati', 'Online Payment', 'Pending', '2025-04-07 07:32:42', 'pay_QG5PqbcdI6nwtJ'),
('ORD1744535828', 1, 22, 2, 158.00, 'Ayush Gayki', '7058885263', '98567456546', 'Nimgaon', '443404', 'Maharashtra', 'Buldhana', 'Nandura', 'Nimgaon', 'Online Payment', 'Pending', '2025-04-13 09:17:08', 'pay_QIUN8mJMDog3Df'),
('ORD1744538040', 1, 19, 1, 69.00, 'Ayush Gayki', '7058885263', '98567456546', 'nf', '444604', 'Maharashtra', '', '', '', 'Cash on Delivery', 'Pending', '2025-04-13 09:54:00', '');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(500) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `image`, `price`, `description`, `stock`) VALUES
(1, 9, 'The Top 4 Die Hard Succulents Pack ', 'Images/tending1.jpg', 399.00, '\"The Top 4 Die Hard Succulents Pack is\r\na perfect choice for plant lovers who want\r\nlow-maintenance yet stunning greenery.\r\nThese hardy succulents thrive in various\r\nconditions, requiring minimal care while\r\nadding a touch of nature to your space\r\nIdeal for home, office, or gifting, these\r\nsucculents are drought-resistant, long-\r\nlasting, and easy to grow. Bring home\r\nthese resilient beauties today!\"', 15),
(2, 9, 'Set of 3 Outdoor Flowering Plants', 'Images/tending2.webp', 249.00, 'Enhance your garden with the vibrant\r\ncharm of our Set of 3 Outdoor Flowering\r\nPlants. This carefully selected trio\r\nbrings a burst of color and freshness to\r\nany outdoor space, blooming beautifully\r\nwith minimal care. Perfect for balconies\r\npatios, and gardens, these hardy flowering\r\nplants thrive in sunlight and add\r\nnatural touch to your surroundings\r\nElevate your outdoor décor with this\r\nstunning floral set!', 15),
(3, 9, 'Top 4 Plants For Healthy Homes', 'Images/tending3.jpg', 499.00, 'Create a healthier and greener living\r\nspace with our Top 4 Plants for Healthy\r\nHomes. This set includes air-purifying and mood-boosting plants that help reduce toxins, improve air quality, and bring\r\nrefreshing touch to your home. Easy to\r\nmaintain and perfect for indoor spaces, these plants are must-have for a cleaner, more vibrant environment. Breathe fresh, live green!', 15),
(4, 9, 'Best 4 plants to Kill Indoor Pollution', 'Images/tending4.jpg', 299.00, 'Breathe cleaner air with our Best 4\r\nPlants to Kill Indoor Pollution! These\r\nair-purifying plants naturally filter\r\ntoxins, improve oxygen levels\r\nand create a fresher, healthier indoor environment Perfect for homes and offices, they require minimal care while enhancing your space with greenery and positivity. Bring home nature\'s best air purifiers today!', 15),
(5, 1, 'Snake Plant', 'Images/Indoor/Snake_Plant.webp', 29.00, 'This is snake plant', 15),
(6, 1, 'Chinese Money Plant', 'Images/Indoor/Chinese_Money_Plant.webp', 59.00, 'This is Chinese Money plant', 15),
(7, 1, 'Rubber Plant', 'Images/Indoor/Rubber_plant.webp', 200.00, 'This is Rubber Plant', 15),
(8, 1, 'Blue Star Fern', 'Images/Indoor/Blue_Star_Fern.webp', 69.00, '[value-6]', 15),
(9, 1, 'Bird of Paradise', 'Images/Indoor/Bird_of_Paradise.webp', 79.00, '[value-6]', 15),
(10, 1, 'Air plant', 'Images/Indoor/Air_plant.webp', 49.00, '[value-6]', 15),
(11, 1, 'Areca Palm', 'Images/Indoor/Areca_Palm.webp', 59.00, '[value-6]', 15),
(12, 1, 'Corkscrew rush plant', 'Images/Indoor/Corkscrew_rush_plant.webp', 79.00, '[value-6]', 15),
(13, 2, 'Adusa Plant', 'Images/Medicinal/Adusa_0.jpg', 45.00, 'A traditional medicinal plant used in Ayurvedic remedies.', 15),
(14, 2, 'Aloe Vera Plant', 'Images/Medicinal/aloe vera.jpg', 70.00, 'Popular for skin treatment and digestive health.', 15),
(15, 2, 'Babool Plant', 'Images/Medicinal/babool.jpg', 49.00, 'Used in Ayurveda for oral and wound care.', 15),
(16, 2, 'Basil plant', 'Images/Medicinal/basil plant.jpg', 69.00, 'Holy plant with medicinal and culinary uses.', 15),
(17, 2, 'Black Turmeric Plant', 'Images/Medicinal/black-turmeric-plant.jpg', 79.00, 'Rare turmeric variety with powerful healing properties.', 15),
(18, 2, 'Mint Plant', 'Images/Medicinal/mint plant.jpg', 69.00, 'Aromatic herb used in tea and medicines.', 15),
(19, 2, 'Neem Plant', 'Images/Medicinal/neem.jpg', 69.00, 'Known for its antibacterial and healing properties.', 15),
(20, 2, 'Tulasi Plant', 'Images/Medicinal/Tulasi.jpg', 59.00, 'Sacred plant known for its spiritual and health benefits.', 15),
(22, 3, 'Chikoo Plant', 'Images/Fruits/chikoo.jpg', 79.00, 'Sweet tropical fruit with many health benefits.', 15),
(23, 3, 'Custard Apple Plant', 'Images/Fruits/custard apple.jpg', 69.00, 'Produces delicious creamy fruit.', 15),
(24, 3, 'Mango Plant', 'Images/Fruits/mango).jfif', 69.00, 'King of fruits – enjoy fresh mangoes from your garden.', 15),
(25, 3, 'Orange Plant', 'Images/Fruits/orange.webp', 69.00, 'Citrus plant bearing vitamin-rich fruits.', 15),
(26, 3, 'Peru Plant', 'Images/Fruits/Peru.jpg', 69.00, 'Produces delicious guava fruits.', 15),
(27, 3, 'Star Fruit Plant', 'Images/Fruits/star fruit.jpg', 49.00, 'Exotic fruit with a unique star shape.', 15),
(28, 3, 'Strawberry Plant', 'Images/Fruits/strawberry.jpeg', 59.00, 'Grow sweet strawberries in your backyard.', 15),
(29, 4, 'Mogra Plant', 'Images/Flowers/Jasminum sambac, Mogra Plant.jpg', 89.00, 'Fragrant white flowers loved for decoration.', 15),
(30, 4, 'Madhumalti Plant', 'Images/Flowers/Madhumalti_Plant.webp', 89.00, 'Climber with aromatic pink-red flowers.', 15),
(31, 4, 'Krishna Kamal Plant', 'Images/Flowers/Krishna Kamal.webp', 79.00, 'Unique flowers often used in worship.', 15),
(32, 4, 'Rose Button Pink Plant', 'Images/Flowers/rose-button pink-plant.webp', 79.00, 'Compact rose plant with soft pink blooms.', 15),
(33, 4, 'Hibiscus Plant', 'Images/Flowers/hibiscus plant.webp', 59.00, 'Bright flowers that attract butterflies.', 15),
(34, 4, 'Plumeria Plant', 'Images/Flowers/Plumeria Plant.webp', 79.00, 'Fragrant tropical flower often used in garlands.', 15),
(35, 4, 'Levandr Plant', 'Images/Flowers/levandr.jpg', 60.00, 'Beautiful and aromatic lavender plant.', 15),
(36, 4, 'Rose peach', 'Images/Flowers/Rose peach.jpg', 69.00, 'Peach-colored roses for home gardening.', 15),
(37, 5, 'Ficus-Bonsai-Plant', 'Images/Bonsai/ficus-bonsai-plant.jpg', 759.00, 'Elegant indoor bonsai tree.', 15),
(38, 5, 'Buxus-Bonsai-Plant', 'Images/Bonsai/buxus-bonsai-plant.webp', 199.00, 'Hardy bonsai with lush green leaves.', 15),
(39, 5, 'Jade Bonsai Plant', 'Images/Bonsai/jade bonsai.jfif', 299.00, 'Lucky plant perfect for indoors.', 15),
(40, 5, 'Boxwood Bonsai Plant', 'Images/Bonsai/Boxwood Bonsai.jpg', 999.00, 'Graceful ornamental bonsai.', 15),
(41, 5, 'Banyan Tree Plant', 'Images/Bonsai/banyan-tree-plant.jpg', 899.00, 'Miniature version of the majestic banyan tree.', 15),
(42, 5, 'Sliver Cypress Bonsai Plant', 'Images/Bonsai/Sliver cypress bonsai.jfif', 128.00, 'Decorative bonsai with silvery leaves.', 15),
(43, 5, 'Chaina Bot Plant', 'Images/Bonsai/chaina bot.webp', 249.00, 'Bonsai variant with beautiful foliage.', 15),
(44, 5, 'Kamini Plant', 'Images/Bonsai/kamini.jpg', 299.00, 'Flowering bonsai for your home garden.', 15),
(45, 6, 'Sliver Torch Cactus Plant', 'Images/Cactus/sliver torch cactus.jpg', 279.00, 'Tall cactus with silver-blue hues.', 15),
(46, 6, 'Maihueniopsis_ Plant', 'Images/Cactus/Maihueniopsis_.jpg', 209.00, 'Unique cactus variety for collectors.', 15),
(47, 6, 'Opuntia-Species-Plant', 'Images/Cactus/opuntia-species-plant.webp', 209.00, 'Prickly pear cactus variety.', 15),
(48, 6, 'Euphorbia-Crested-Plant', 'Images/Cactus/euphorbia-crested-plant.jpg', 804.00, 'Stunning cactus with a crested shape.', 15),
(49, 6, 'Elongated-Opuntia-Cactus-Plant', 'Images/Cactus/elongated-opuntia-cactus-plant.webp', 199.00, 'Elongated cactus with paddle-like stems.', 15),
(50, 6, 'Moon-Cactus Plant', 'Images/Cactus/moon-cactus plant.jpg', 300.00, 'Colorful grafted cactus variety.', 15),
(51, 6, 'Red-Bunny-Cactus Plant', 'Images/Cactus/red-bunny-cactus plant.webp', 359.00, 'Rare red cactus resembling bunny ears.', 15),
(52, 6, 'Echinopsis-Species-Cactus-Plant', 'Images/Cactus/echinopsis-species-cactus-plant.jpg', 299.00, 'Round cactus with beautiful flowers.', 15),
(53, 7, 'Sandalwood Plant', 'Images/Religious/sandelwood.webp', 279.00, 'Sacred and fragrant tree.', 15),
(54, 7, 'Bilva Patra Plant', 'Images/Religious/bilva patra.jpg', 209.00, 'Holy plant offered to Lord Shiva.', 15),
(55, 7, 'ParijatPlant', 'Images/Religious/ParijatPlant.webp', 209.00, 'Night flowering fragrant plant.', 15),
(56, 7, 'Lotus Plant', 'Images/Religious/lotus plant.jpg', 800.00, 'Symbolic flower in Hindu tradition.', 15),
(57, 7, 'Peepal Plant', 'Images/Religious/peepal.jpg', 199.00, 'Sacred fig tree used in rituals.', 15),
(58, 7, 'Banyan Plant', 'Images/Religious/banyan.jpg', 300.00, 'Ficus tree considered holy.', 15),
(59, 7, 'Coconut Plant', 'Images/Religious/coconut.jpg', 359.00, 'Tropical plant used in all pujas.', 15),
(60, 7, 'Ashok-Plant', 'Images/Religious/ashok-plant.jpg', 299.00, 'Plant associated with happiness and festivals.', 15),
(67, 3, 'Apple Plant', 'Images/Fruits/apple.jpg', 99.00, 'Apple Plant', 15);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `age` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL COMMENT 'Stores path to profile image'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `mobile`, `age`, `email`, `password`, `profile_image`) VALUES
(1, 'Ayush Gayki', '7058885263', 20, 'ayushgayki1008@gmail.com', '$2y$10$hcNoXuxW.lOMrZyqE7CRNuJK0Yh2CcYElUI9kiyC3/yJT1YS/bFR6', 'user_1_1743002931.jpg'),
(4, 'Khushi Khate', '7558427950', 20, 'khushi@gmail.com', '$2y$10$bW5EK2ZwLkXhxvYCmeNHM.XUtHjt3gU8R5OXJ8BfDNs8.jFXgTSya', NULL),
(6, 'Ayush Gayki', '7058885263', 20, 'ayushgayki@gmail.com', '$2y$10$II1F3cW0mYS4MH8yyuPxhuHacyzTFWqCTuOQFWd7TT6fn1cWgZpKm', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
