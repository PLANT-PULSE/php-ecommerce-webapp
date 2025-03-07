-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 06, 2025 at 07:23 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `e-commerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `role` enum('super_admin','admin','editor') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `first_name`, `last_name`, `role`, `created_at`, `last_login`, `is_active`) VALUES
(1, 'Nyarko', 'example', 'nyarko@example.com', 'Emmanuel', 'Nyarko', 'admin', '2025-02-07 00:17:52', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `admin_page`
--

CREATE TABLE `admin_page` (
  `id` int(11) NOT NULL,
  `Item_name` varchar(100) NOT NULL,
  `Item_image` varchar(200) NOT NULL,
  `Description` varchar(200) NOT NULL,
  `Item_price` int(20) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_page`
--

INSERT INTO `admin_page` (`id`, `Item_name`, `Item_image`, `Description`, `Item_price`, `category`) VALUES
(1, 'gg0', '', '', 0, ''),
(2, 'baji', './images/', '', 0, 'fot'),
(3, 'baji', './images/', '', 0, 'fot'),
(4, 'baji', './images/', '', 0, 'fot');

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `blog_popular_posts`
-- (See below for the actual view)
--
CREATE TABLE `blog_popular_posts` (
);

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `author_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `excerpt` text DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `content`, `image_url`, `author_id`, `created_at`, `excerpt`, `status`) VALUES
(3, 'History – 19th century exhibition and prize work footwear', 'This is a special one. Northampton Shoe Museum’s archive gathers some of the most amazing pieces of footwear in history, and especially unique is their collection of exhibition and contest shoes from the 1800’s. Shoegazing has been given exclusive access to photograph and share these remarkable footwear widely for the first time ever.\r\n\r\n\r\n \r\n\r\nNorthampton Museum and Art Gallery is home to one of the largest collections of shoes and shoe heritage in the world, where the shoe section is often referred to as the Northampton Shoe Musum. Arts Council England designates the collection as being of local, national and international importance. The regular shoe exhibitions are always super interesting, and I highly encourage anyone with a shoe interest to pay it a visit if you have the chance. But the museum has much more than this. In their archive they have over 15,000 shoes from ancient Egypt up until today, and on top of that a lot of other shoe related items, all from machines to photos of old factories etc.\r\n\r\nIn a recent visit to Northampton the museum kindly gave me access to the archive and the opportunity to take photos and films to share here on Shoegazing and on my social media. I focused on their spectacular collection of old exhibition and contest shoes, containing fully handmade pieces that were built to push the makers, push the craft and reach new heights of shoemaking. These that were the inspiration of creating the World Championships of Shoemaking, which gladly has started a new era of creations of footwear where makers have an arena to showcase amazing skills and create new, exciting things within the shoemaking craft. Hopefully makers who enter the world champs can be inspired by seeing the museum pieces here. We are in talks with the museum to maybe bring some of these shoes to be showcased at the London Super Trunk Show some time, which would be awesome.', 'uploads/blog/1741114663_DSC01506-1.webp', 1, '2025-03-04 18:57:43', 'REMARKABLE CONTEST SHOES FROM THE 1800\'S', 'published'),
(4, 'The picture – The perfect plain toe derby', 'There’s been many thousands of iterations of the plain toe derby made throughout the years, and of these I’ve seen hundreds. A lot of lovely ones of course. But question is if this one here by last year’s shoemaking world champion Ken Hishinuma of Khish the Work isn’t the one to rule them all, in my book.\r\n\r\n\r\n \r\n\r\nI find many types of plain toe derbies appealing, and personally own everything from my super sleek bespoke three eyelet version in light brown Freudenberg calf and a chiseled toe last by Yohei Fukuda, to chunky bulky toed Carmina ones in natural Chromexcel and thick lug Lactae Hevea soles. This Khish the Work one is somewhere in between. Perfectly balanced last and pattern, colour 8 cordovan (which I can like the look of, even if it’s not my favourite material to wear), reverse stitched facing, distinctly fudged welt and square waist. Subtly unique and just very, very good looking.', 'uploads/blog/1741114875_DSC08371-scaled.webp', 1, '2025-03-04 19:01:15', 'Gentleness', 'published'),
(5, 'Where To Buy The Nike SB Air Jordan 4 “Navy”', 'Raffles for the Air Jordan 4 SB “Navy” have begun to crop up online. The highly-anticipated sneaker is expected to drop sporadically in March via skate shops and select boutiques, carrying a $225 retail price. Our “Where To Buy” section below will update as more raffles open throughout the month. No official Nike SNKRS release info has been announced at the time of this writing, but a release is expected.\r\n\r\nWe’ve been patiently waiting on another Nike SB x Jordan 4 crossover since we got hit with the “Pine Green” in 2023 – a top Sneaker Of The Year pick by general consensus. The “Navy” colorway swatches out “Pine Green” in favor of a different accent color, but importantly, the base is comprised of “Summit White” leather as opposed to “Sail.” We were also expecting a “Varsity Red” Jordan 4 SB in 2025, but events surrounding NBA All-Star Weekend made clear that it’s for Friends & Family only.\r\n\r\nWhat’s particularly significant to note here are the hardware changes. To the uninitiated; the “Pine Green” Jordan 4 SB introduced enhancements and a more true-to-the-original shape that have become the blueprint for every subsequent AJ4. The “Navy” SB 4s stay on that track with durable stitching, increased padding, and flexible materials on the wings and heel tab.\r\n\r\nThis is just one of several Jordan 4s on our March 2025 Jordan Release Dates calendar, joined by a “Seafoam” AJ4 for women and Nigel Sylvester’s “Brick By Brick” Jordan 4.\r\n\r\nAgain; the Air Jordan 4 SB “Navy” releases March 2025 via skate shops and select boutiques. No concrete SNKRS release information has been announced yet, but it’s possible that Nike will give exclusive access to consumers who have purchased SB product in the past (like they did with the Pine Greens). Scroll back up to our “Where To Buy” section to view our updated raffle list.', 'uploads/blog/1741116082_nike-sb-air-jordan-4-navy-store-list-5.webp', 1, '2025-03-04 19:21:23', 'Nike ways', 'published'),
(6, 'The Happy World Of Haribo Comes To The Crocs Classic Clog', 'While everyone’s favorite slip-on company has certainly staked credible streetwear claims with collabs like the Bape Crocs collection, they’re not losing their ability to be playful in the process. Need a pair that comes with a beer koozie attached? The Busch Crocs have you covered. How about pair(s) for your dog? You get the point — regardless of their increase in street validity, the animated personality of Crocs is still shining through, again the case with the incoming Haribo Crocs collection.\r\n\r\nYou probably could have assumed that the bright, sugary tones of Haribo red, green, yellow, and orange bears would’ve had an influence here, immediately apparent with the range of Jibbitz covering the toe. However, considering we’ve waded through many a Crocs collab in our time, we can say that the German candy corps goes the extra mile in this link-up. The front half of the shoe is partially translucent, taken from the clear bear, while their hourglass shape provides texture on the midsole. Rounding out the branding notes, a mini-pack of Goldbears adds another charm option, while the brand’s logo appears on the Sport Mode strap.\r\n\r\nThe Haribo Crocs collection releases on March 11th via Crocs.com, coming in adults’ ($70) and kids’ ($55) size runs. ', 'uploads/blog/1741116316_haribo-crocs-clog-release-date-3.webp', 1, '2025-03-04 19:25:16', 'crock', 'published');

-- --------------------------------------------------------

--
-- Table structure for table `blog_post_tags`
--

CREATE TABLE `blog_post_tags` (
  `post_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_post_tags`
--

INSERT INTO `blog_post_tags` (`post_id`, `tag_id`) VALUES
(3, 1),
(3, 3),
(3, 8),
(4, 1),
(4, 3),
(4, 8),
(5, 2),
(5, 8),
(6, 1),
(6, 2);

-- --------------------------------------------------------

--
-- Stand-in structure for view `blog_related_posts`
-- (See below for the actual view)
--
CREATE TABLE `blog_related_posts` (
`post_id` int(11)
,`related_post_id` int(11)
,`shared_tags` bigint(21)
);

-- --------------------------------------------------------

--
-- Table structure for table `blog_tags`
--

CREATE TABLE `blog_tags` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_tags`
--

INSERT INTO `blog_tags` (`id`, `name`) VALUES
(6, 'accessories'),
(7, 'clothing'),
(1, 'fashion'),
(8, 'shoes'),
(3, 'style'),
(4, 'summer'),
(2, 'trends'),
(5, 'winter');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `added_at`) VALUES
(5, 6, 3, 4, '2025-03-03 21:03:22');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 10, 5.00, 'pending', '2025-03-06 03:09:34', '2025-03-06 03:09:34');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `discount` decimal(5,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `featured` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image_url`, `category`, `stock`, `discount`, `created_at`, `updated_at`, `featured`) VALUES
(1, 'Green and Teal Athletic Shoes', 'Gear up for your outdoor adventures with these Green and Teal Athletic Shoes. Designed for rugged terrain, these shoes feature a thick, textured black sole for exceptional grip and stability. The upper part of the shoe is made of durable green and teal fabric, ensuring breathability and comfort. Green laces provide a secure fit, while the padded collar adds an extra layer of comfort for those long hikes. Perfect for hiking, trail running, or any outdoor activity, these shoes combine functionality with a stylish design. Conquer the great outdoors with confidence in these dependable athletic shoes.', 80.00, 'uploads/hiking.jpg', 'Footwear', 0, 0.00, '2025-02-07 01:41:00', '2025-03-06 04:28:49', 1),
(2, 'Brown Woven Strap Sandals', 'Elevate your summer footwear with these Brown Woven Strap Sandals. Featuring a unique woven pattern on the straps, these sandals are both chic and comfortable. The two main straps cross elegantly over the top of the foot, while an additional strap around the heel ensures a secure fit. The cushioned sole provides all-day comfort, and the textured bottom offers excellent grip. Perfect for casual outings or beach days, these sandals are designed to keep you stylish and comfortable. Step into effortless summer style with these must-have woven sandals.', 59.99, 'uploads/brownsandal.jpg', 'Footwear', 0, 0.00, '2025-02-07 21:46:22', '2025-03-05 23:15:26', 0),
(3, 'Waterproof Hiking Boots', 'These Women\'s Waterproof Hiking Boots are designed for rugged outdoor adventures and all-day comfort. Featuring a durable suede and mesh upper, a waterproof membrane to keep your feet dry, and a cushioned insole for superior support, these boots are perfect for hiking, trekking, and exploring the outdoors. The high-traction rubber outsole provides excellent grip on various terrains, while the stylish pink and black color combination adds a touch of flair to your adventure gear', 30.00, 'uploads/pinky(5).jpg', 'Footwear', 0, 0.00, '2025-02-09 01:39:55', '2025-03-06 04:30:07', 1),
(4, 'Blue Performance Running Shoes', ' Designed for comfort, durability, and style, these Blue Performance Running Shoes are perfect for athletes and casual wearers alike. Featuring a breathable mesh upper, cushioned sole for superior comfort, and a high-traction rubber outsole for enhanced grip, these shoes provide excellent support for running, walking, or everyday activities. The stylish blue and gray color combination makes them a versatile addition to any wardrobe.', 80.00, 'uploads/bluetrainer(3).jpg', 'Footwear', 0, 0.00, '2025-02-09 01:43:39', '2025-03-05 23:15:26', 1),
(5, 'KEEN Newport H2 Outdoor Sandals', 'Built for adventure, the KEEN Newport H2 Outdoor Sandals offer a perfect blend of durability, protection, and comfort. Featuring a rugged rubber outsole for superior traction, a washable polyester webbing upper, and a cushioned EVA midsole, these sandals are designed to handle water, trails, and urban environments with ease. The secure lace-lock system ensures a snug fit, while the protective toe cap guards against impact. Ideal for hiking, water sports, and everyday wear.', 87.00, 'uploads/ghetto(2).jpg', 'Footwear', 0, 0.00, '2025-02-09 01:56:56', '2025-03-05 23:15:26', 0),
(8, 'Vintage Brown Leather Brogue Shoes', 'Add a touch of timeless elegance to your wardrobe with these Vintage Brown Leather Brogue Shoes. Crafted from premium genuine leather, these shoes feature classic brogue detailing and a sleek wingtip design. The rich brown tone pairs perfectly with both formal and smart-casual attire. Designed for style and comfort, these shoes come with a cushioned insole and a durable rubber sole for long-lasting wear.\r\n\r\nFeatures:\r\n\r\nPremium genuine leather upper\r\nClassic brogue perforations and wingtip design\r\nCushioned insole for all-day comfort\r\nDurable rubber outsole for superior traction\r\nIdeal for formal events, business meetings, or smart-casual occasions', 73.00, 'uploads/derby-shoes-men-formal-wear_53876-96609.jpg', 'Footwear', 0, 0.00, '2025-03-06 04:13:23', '2025-03-06 04:13:23', 0),
(9, 'Luxury Crystal Embellished Loafers', 'Step into opulence with these Luxury Crystal Embellished Loafers. Featuring a dazzling crystal-studded design, these statement shoes are crafted for those who appreciate bold fashion and premium craftsmanship. The gold-tone medallion detail adds a touch of royalty, while the soft leather interior ensures maximum comfort. Perfect for special occasions, gala events, or luxury casual wear, these loafers deliver unmatched style and sophistication.\r\n\r\nFeatures:\r\n\r\nCrystal-embellished exterior for a luxurious finish\r\nGold-tone medallion accent for a regal touch\r\nSoft leather lining for superior comfort\r\nDurable rubber outsole for long-lasting wear\r\nIdeal for formal events, luxury parties, or high-end fashion statements', 65.00, 'uploads/download (6).jfif', 'Footwear', 0, 0.00, '2025-03-06 04:17:07', '2025-03-06 04:17:07', 1),
(10, 'Premium Black Leather Oxford Shoes', 'Elevate your formal wardrobe with these Premium Black Leather Oxford Shoes. Designed for the modern gentleman, these shoes feature a sleek, polished leather finish with subtle brogue detailing on the toe for added sophistication. The classic closed-lace construction offers a refined silhouette, making them perfect for business meetings, formal events, or weddings. With a cushioned insole and a durable outsole, these Oxfords provide both style and all-day comfort.\r\n\r\nFeatures:\r\n\r\nGenuine polished black leather upper\r\nClassic Oxford closed-lace design\r\nSubtle brogue detailing for a touch of elegance\r\nSoft leather lining and cushioned insole for comfort\r\nDurable outsole for long-lasting wear\r\nIdeal for formal occasions, office wear, and special events', 78.99, 'uploads/download (3).jfif', 'Footwear', 0, 0.00, '2025-03-06 04:20:39', '2025-03-06 04:20:39', 0),
(11, 'Elegant Black Stiletto Heels', 'Add a touch of timeless elegance to your wardrobe with these Elegant Black Stiletto Heels. Crafted from premium synthetic leather, these heels feature a sleek pointed-toe design and a tall, slender stiletto heel for a bold and sophisticated look. Perfect for formal occasions, evening events, or elevating your everyday style, these versatile heels combine luxury and comfort effortlessly.\r\n\r\nFeatures:\r\n\r\nPremium synthetic leather upper with a polished finish\r\nClassic pointed-toe silhouette for a chic appearance\r\n4-inch (10 cm) stiletto heel for added height and elegance\r\nCushioned insole for superior comfort during extended wear\r\nDurable, anti-slip outsole for stability and traction\r\nIdeal for parties, weddings, or professional settings', 54.99, 'uploads/images (5).jfif', 'Footwear', 0, 0.00, '2025-03-06 04:23:25', '2025-03-06 04:23:25', 0);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 4, 10, 3, 'This shoe is very good for sports activities', '2025-03-05 23:37:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `created_at`, `updated_at`) VALUES
(1, 'Nana', 'nana@example.com', 'ghanacoast', '2025-02-06 23:30:42', '2025-02-06 23:30:42'),
(3, 'linda', 'linda@prestige.com', '$2y$10$KVDenwYtT3chcgkqJUrpHeG6mHUEztG6xxHe5YQxZIpXRC3c9K1WS', '2025-02-06 23:53:17', '2025-02-06 23:53:17'),
(4, 'Emmanuel Nyarko', 'emmnuelnyarko284@gmail.com', '$2y$10$Fy2VmMLvSbmq7g7iTblp9eCY75y.JlVTMpjgHh.Rb9.R.7b2yYz9O', '2025-02-07 13:23:09', '2025-02-07 13:23:09'),
(5, 'Jamiel', 'adimat@gmail.com', '$2y$10$r.ENdp2f4JHSFOD9I8qhxuPg.aM/5BELxweb9k7r6JG6SFte/Y47e', '2025-03-01 01:27:54', '2025-03-01 01:27:54'),
(6, 'aadil', 'aadil@adi.com', '$2y$10$J0hzKyrdLHeHqUABFgFq5uHlmEl9Q1pJauQAp/0ISj7bGY3qSuaD2', '2025-03-03 21:02:48', '2025-03-03 21:02:48'),
(7, 'Gideon', 'gideonebbsnr100@gmail.com', '$2y$10$sqHSouqahASu9cMUF5Lmu.hdd0bUzDVSvw4C1Nzsq/ioc42V8DCXu', '2025-03-04 11:25:12', '2025-03-04 11:25:12'),
(8, 'elvis', 'elvscobb234@mail.com', '$2y$10$ZVbissplOXY2l/DwmKWX5ei.eFlG3gS248oFNnE5Qek9W6Mkfh/MS', '2025-03-04 12:06:46', '2025-03-04 12:06:46'),
(9, 'yu', 'g@adi.com', '$2y$10$/0FBBGp/IXdQq7QoW8TDue0otPm.PcUEyf0h9z6DGAsaVoa.Zd2Xq', '2025-03-05 22:44:32', '2025-03-05 22:44:32'),
(10, 'anah', 'anah@gmail.com', '$2y$10$0bSE5ToycHFD0NVmWdU/P.H.n2tGETCocR1XsFeh9cJjKAnh0rYBG', '2025-03-05 22:48:32', '2025-03-05 22:48:32');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `added_at`) VALUES
(1, 10, 2, '2025-03-05 23:28:43'),
(2, 10, 4, '2025-03-05 23:35:57'),
(5, 10, 9, '2025-03-06 04:30:27');

-- --------------------------------------------------------

--
-- Structure for view `blog_popular_posts`
--
DROP TABLE IF EXISTS `blog_popular_posts`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `blog_popular_posts`  AS SELECT `p`.`id` AS `id`, `p`.`title` AS `title`, `p`.`slug` AS `slug`, `p`.`excerpt` AS `excerpt`, `p`.`content` AS `content`, `p`.`image_url` AS `image_url`, `p`.`author_id` AS `author_id`, `p`.`status` AS `status`, `p`.`views` AS `views`, `p`.`created_at` AS `created_at`, `p`.`updated_at` AS `updated_at`, `p`.`published_at` AS `published_at`, `p`.`meta_description` AS `meta_description`, `p`.`meta_keywords` AS `meta_keywords`, count(distinct `v`.`id`) AS `view_count`, count(distinct `l`.`user_id`) AS `like_count`, count(distinct `c`.`id`) AS `comment_count` FROM (((`blog_posts` `p` left join `blog_post_views` `v` on(`p`.`id` = `v`.`post_id`)) left join `blog_likes` `l` on(`p`.`id` = `l`.`post_id`)) left join `blog_comments` `c` on(`p`.`id` = `c`.`post_id` and `c`.`status` = 'approved')) WHERE `p`.`status` = 'published' GROUP BY `p`.`id` ORDER BY count(distinct `v`.`id`) DESC, count(distinct `l`.`user_id`) DESC, count(distinct `c`.`id`) DESC ;

-- --------------------------------------------------------

--
-- Structure for view `blog_related_posts`
--
DROP TABLE IF EXISTS `blog_related_posts`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `blog_related_posts`  AS SELECT `p1`.`id` AS `post_id`, `p2`.`id` AS `related_post_id`, count(distinct `t1`.`tag_id`) AS `shared_tags` FROM (((`blog_posts` `p1` join `blog_post_tags` `t1` on(`p1`.`id` = `t1`.`post_id`)) join `blog_post_tags` `t2` on(`t1`.`tag_id` = `t2`.`tag_id`)) join `blog_posts` `p2` on(`t2`.`post_id` = `p2`.`id`)) WHERE `p1`.`id` <> `p2`.`id` AND `p1`.`status` = 'published' AND `p2`.`status` = 'published' GROUP BY `p1`.`id`, `p2`.`id` ORDER BY count(distinct `t1`.`tag_id`) DESC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_page`
--
ALTER TABLE `admin_page`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `blog_post_tags`
--
ALTER TABLE `blog_post_tags`
  ADD PRIMARY KEY (`post_id`,`tag_id`),
  ADD KEY `tag_id` (`tag_id`);

--
-- Indexes for table `blog_tags`
--
ALTER TABLE `blog_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_page`
--
ALTER TABLE `admin_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `blog_tags`
--
ALTER TABLE `blog_tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD CONSTRAINT `blog_comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `blog_post_tags`
--
ALTER TABLE `blog_post_tags`
  ADD CONSTRAINT `blog_post_tags_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_post_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `blog_tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
