-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2025 at 02:52 PM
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
-- Database: `chocotales`
--

-- --------------------------------------------------------

--
-- Table structure for table `chocotales_admin_registrations`
--

CREATE TABLE `chocotales_admin_registrations` (
  `admin_id` int(11) NOT NULL,
  `admin_username` varchar(100) NOT NULL,
  `admin_email` varchar(150) NOT NULL,
  `admin_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chocotales_admin_registrations`
--

INSERT INTO `chocotales_admin_registrations` (`admin_id`, `admin_username`, `admin_email`, `admin_password`) VALUES
(1, 'admin', 'ad@cake.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `chocotales_category`
--

CREATE TABLE `chocotales_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `category_image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chocotales_category`
--

INSERT INTO `chocotales_category` (`category_id`, `category_name`, `category_image`) VALUES
(12, 'Kinder', '240910094607.png'),
(13, 'Cadbury', '240910094622.png'),
(14, 'Nestle', '240910094636.png'),
(15, 'Lindt', '240910094653.png'),
(16, 'Ferrero', '240910094706.png'),
(17, 'Hersheys', '240910094718.png');

-- --------------------------------------------------------

--
-- Table structure for table `chocotales_orders`
--

CREATE TABLE `chocotales_orders` (
  `orders_id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `delivery_date` varchar(100) NOT NULL,
  `total_amount` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chocotales_orders`
--

INSERT INTO `chocotales_orders` (`orders_id`, `users_id`, `delivery_date`, `total_amount`) VALUES
(17, 3, '2025-09-24', '160');

-- --------------------------------------------------------

--
-- Table structure for table `chocotales_orders_detail`
--

CREATE TABLE `chocotales_orders_detail` (
  `orders_detail_id` int(11) NOT NULL,
  `orders_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chocotales_orders_detail`
--

INSERT INTO `chocotales_orders_detail` (`orders_detail_id`, `orders_id`, `product_name`, `quantity`) VALUES
(1, 1, 'Red velvet', 1),
(2, 1, 'Oreo', 1),
(3, 2, 'Roundies', 1),
(4, 3, 'Milk Chocolate', 1),
(5, 4, 'Ferrero Roucher Bar', 1),
(6, 5, 'Munch', 1),
(7, 6, 'HERSHEYS CHOCOLATE BARS', 1),
(8, 6, 'Kinder Joy', 1),
(9, 7, 'Roundies', 1),
(10, 8, 'Milk Chocolate', 1),
(11, 9, 'Kinder Joy', 1),
(12, 10, 'Schoco Bons', 1),
(13, 10, 'Dark Chocolate', 1),
(14, 11, 'Kinder Joy', 1),
(15, 11, 'Kinder Chocolate', 1),
(16, 11, 'Schoco Bons', 1),
(17, 11, 'ChocoBakes', 1),
(18, 11, 'Roundies', 1),
(19, 12, 'Milky Bar', 1),
(20, 13, 'Mousee', 1),
(21, 14, 'ChocoBakes', 1),
(22, 15, 'Milk Chocolate', 1),
(23, 15, 'Kinder Joy', 1),
(24, 15, 'Ferrero Roucher Bar', 1),
(25, 16, 'Munch', 1),
(26, 17, 'Munch', 1);

-- --------------------------------------------------------

--
-- Table structure for table `chocotales_product`
--

CREATE TABLE `chocotales_product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_category` int(11) NOT NULL,
  `product_price` varchar(100) NOT NULL,
  `product_description` varchar(300) NOT NULL,
  `product_image` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chocotales_product`
--

INSERT INTO `chocotales_product` (`product_id`, `product_name`, `product_category`, `product_price`, `product_description`, `product_image`) VALUES
(1, 'Black choco', 1, '500', 'This is cake made of pure chocolate.', '2007310437280.jpg, 2007310437281.jpg, 2007310437282.jpg'),
(2, 'Red velvet', 1, '500', 'This cake is inspired by red velvet.', '2007310439020.jpg, 2007310439021.jpg, 2007310439022.jpg'),
(3, 'Black forest', 1, '500', 'It is a simple black forest cake.', '2007310440210.jpg, 2007310440211.jpg, 2007310440212.jpg'),
(4, 'Oreo', 1, '500', 'Made out of oreo.', '2007310441020.jpg, 2007310441021.jpg, 2007310441022.jpg'),
(5, 'Black Choco', 2, '100', 'This is a black chocolate.', '2007310442250.jpg'),
(6, 'Strawberry', 2, '100', 'This is a strawberry.', '2007310443190.jpg'),
(7, 'Butterscotch', 2, '100', 'This is a butterscotch.', '2007310444030.jpg'),
(8, 'Choco chips', 4, '050', 'This a chocolate chip cookie.', '2007310445280.jpg'),
(9, 'Chocolate', 3, '025', 'Chocolate flavoured dessert.', '2007310446340.jpg'),
(10, 'Vanilla', 3, '025', 'Vanilla flavoured dessert.', '2007310448270.jpg'),
(11, 'A Rose in Pistachio Skies - 55% Dark Rose Pistachio Chocolate - Mini', 6, '150', 'A Rose in Pistachio Skies - 55% Dark Rose Pistachio Chocolate - Mini', '2409040359490.jpg'),
(12, 'The Mango Menace - 55% Dark Alphonso Mango Chilli Chocolate - Mini', 6, '115', 'The Mango Menace - 55% Dark Alphonso Mango Chilli Chocolate - Mini', '2409040402150.jpg'),
(13, 'Lost in An Orange Haze - 64% Dark Orange Cinnamon Chocolate - Mini', 6, '115', 'Lost in An Orange Haze - 64% Dark Orange Cinnamon Chocolate - Mini', '2409040402470.jpg'),
(14, 'The Coconut Covenant- 55% Coconut Mylk And Coconut Sugar - Mini', 6, '115', 'The Coconut Covenant- 55% Coconut Mylk And Coconut Sugar - Mini', '2409040403110.jpg'),
(15, 'The White Paradox - 35.2% White Chocolate - Mini', 6, '115', 'The White Paradox - 35.2% White Chocolate - Mini', '2409040403340.jpg'),
(16, 'Matcha Prince And The Blue Pea - White Chocolate With Blue Pea Tea And Blueberies - Mini', 6, '115', 'Matcha Prince And The Blue Pea - White Chocolate With Blue Pea Tea And Blueberies - Mini', '2409040403590.jpg'),
(17, 'A Marvellous Mint Life - 64% Dark Peppermint Chocolate - Mini', 6, '115', 'A Marvellous Mint Life - 64% Dark Peppermint Chocolate - Mini', '2409040404250.jpg'),
(18, 'The Cranberry Chilli Chase - 64% Dark Cranberry Chilli Chocolate - Mini', 6, '115', 'The Cranberry Chilli Chase - 64% Dark Cranberry Chilli Chocolate - Mini', '2409040404510.jpg'),
(19, 'ewagsafhb', 11, '120', 'abcd', '2409050919460.jpg'),
(20, 'Kinder Joy', 12, '400', 'Kinder Joy is a candy made by Italian confectionery company Ferrero as part of its Kinder brand of products.', '2409101000520.jpg'),
(21, 'Kinder Chocolate', 12, '200', 'A delicious treat of smooth milk chocolate with a creamy milky filling.', '2409101003390.jpg'),
(22, 'Schoco Bons', 12, '100', 'Kinder Schoko-Bons Crispy is a bite sized, oval shaped treat. It has delicious milky and cocoa filling inside a crunchy milk chocolate coated wafer biscuit covered with tasty cocoa sprinkles', '2409101043320.jfif'),
(23, 'Mousee', 13, '110', 'Cadbury Dairy Milk Silk is made with a glass and a half of milk. This milk chocolate bar is a perfect sweet to indulge in all alone', '2409101007140.jpeg'),
(24, 'ChocoBakes', 13, '100', ' Experience the new exciting Chocobakes chocolate layered cakes – Your loved Cadbury, now inside a chocolate cake.\r\n', '2409101010130.jpeg'),
(25, 'Roundies', 13, '599', 'Cadbury Biscuits Roundies is a light crunchy wafer stuffed cream chocolate. This confectioner and cocoa coated with milk chocolate of high quality.', '2409101048000.jpeg'),
(26, 'Ferrero Roucher Bar', 16, '499', 'Made with a combination of carefully selected ingredients: crunchy hazelnut pieces, smooth chocolate and exquisite creamy filling.', '2409101015310.jpeg'),
(27, 'Nutella', 16, '375', 'This chocolate and hazelnut spread is consumed in many ways and commonly used as a topping for breakfast toast, pancakes and waffles. ', '2409101017280.png'),
(28, 'Ferrero Rocher', 16, '729', 'IRRESISTIBLE TASTE EXPERIENCE. The beauty of gold, care and infinite attention for quality ingredients', '2409101048260.jpeg'),
(29, 'HERSHEYS CHOCOLATE BARS', 17, '900', 'HERSHEYS CHOCOLATE BARS A feast for your taste buds with creamy, chocolate bars', '2409101024150.jpeg'),
(30, 'Hersheys Kisses', 17, '150', 'Unwrap a sweet moment with classic HERSHEYS KISSES Candy. Shop limited edition products, browse cookie and dessert recipes, and explore brand history.', '2409101027100.jpeg'),
(31, 'Hersheys Spread', 17, '289', 'Enjoy the amazing chocolatey taste of HERSHEYS SPREADS Cocoa that is rich in cocoa and smooth in texture.', '2409101028110.jpg'),
(32, 'Double Chocolate', 15, '975', 'Lindt LINDOR Double Chocolate Truffles are a journey of sensory delight, with a delicate chocolate shell and an irresistibly smooth and velvety center.', '2409101029460.jpeg'),
(33, 'Dark Chocolate', 15, '916', 'Experience bliss with Lindt Lindor smooth melting extra dark chocolate truffles. The Lindt Master Chocolatiers combine expertise and the finest ingredients ', '2409101031300.jpeg'),
(34, 'Milk Chocolate', 15, '719', ' selection of smooth, creamy and indulgent magnificent milk chocolate truffles, bars and treats created by Lindt', '2409101032310.jpeg'),
(35, 'KitKat Rich Chocolate', 14, '170', 'Nestle Kitkat Rich Chocolate Coated Wafer where layers of delicious chocolate meet crispy cocoa wafer. Each bite offers a truly rich experience', '2409101034400.jpeg'),
(36, 'Munch', 14, '160', 'Nestle Munch..It is a wafer-based treat that promises an extra crunchy, extra choco taste with a crispy wafer centre.', '2409101036250.jpeg'),
(37, 'Milky Bar', 14, '600', 'NESTLE MILKYBAR is a yummy milky treat that kids adore. Its calcium-rich recipe makes it a preferred choice among parents who seek to treat their little ones.', '2409101037400.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `chocotales_users_registrations`
--

CREATE TABLE `chocotales_users_registrations` (
  `users_id` int(11) NOT NULL,
  `users_username` varchar(100) NOT NULL,
  `users_email` varchar(150) NOT NULL,
  `users_password` varchar(100) NOT NULL,
  `users_mobile` varchar(50) NOT NULL,
  `users_address` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chocotales_users_registrations`
--

INSERT INTO `chocotales_users_registrations` (`users_id`, `users_username`, `users_email`, `users_password`, `users_mobile`, `users_address`) VALUES
(3, 'nikhil', 'nikhil12@gmail.com', 'nikhil', '1234567899', 'rajkot'),
(4, 'testuser', 'test@gmail.com', 'test@123', '1234657980', 'raiya road');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chocotales_admin_registrations`
--
ALTER TABLE `chocotales_admin_registrations`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `chocotales_category`
--
ALTER TABLE `chocotales_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `chocotales_orders`
--
ALTER TABLE `chocotales_orders`
  ADD PRIMARY KEY (`orders_id`);

--
-- Indexes for table `chocotales_orders_detail`
--
ALTER TABLE `chocotales_orders_detail`
  ADD PRIMARY KEY (`orders_detail_id`);

--
-- Indexes for table `chocotales_product`
--
ALTER TABLE `chocotales_product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `chocotales_users_registrations`
--
ALTER TABLE `chocotales_users_registrations`
  ADD PRIMARY KEY (`users_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chocotales_admin_registrations`
--
ALTER TABLE `chocotales_admin_registrations`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chocotales_category`
--
ALTER TABLE `chocotales_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `chocotales_orders`
--
ALTER TABLE `chocotales_orders`
  MODIFY `orders_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `chocotales_orders_detail`
--
ALTER TABLE `chocotales_orders_detail`
  MODIFY `orders_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `chocotales_product`
--
ALTER TABLE `chocotales_product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `chocotales_users_registrations`
--
ALTER TABLE `chocotales_users_registrations`
  MODIFY `users_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
