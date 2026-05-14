-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 29, 2025 at 09:13 PM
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
-- Database: `mainbazaar`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(5) NOT NULL,
  `user_id` int(5) NOT NULL,
  `product_id` int(5) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`) VALUES
(8, 4, 1, 1),
(9, 5, 20, 1),
(19, 11, 53, 1),
(24, 9, 38, 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(5) NOT NULL,
  `catname` varchar(100) NOT NULL,
  `is_featured` tinyint(1) NOT NULL,
  `catdesc` text NOT NULL,
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `catname`, `is_featured`, `catdesc`, `image`) VALUES
(1, 'Male', 1, 'Male Collection', '1757502971_062d3cd5898cc5304421e4779b6f3cee[1].jpg'),
(2, 'Female ', 1, 'female Collection', '1757503048_b1e4e5e623867c25f0afd1fb1ddd507e[1].jpg'),
(3, 'Kids', 1, 'kid\\\'s Collection', '1757503183_little-fashionista-colored-background-mom-s-shoes.jpg'),
(4, 'Other', 1, 'other collection', '1757503149_7c2b170d23b2b986b63fef14e5fd5de6[1].jpg');

-- --------------------------------------------------------

--
-- Table structure for table `contact_message`
--

CREATE TABLE `contact_message` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_message`
--

INSERT INTO `contact_message` (`id`, `name`, `subject`, `email`, `message`, `created_at`) VALUES
(1, 'mahendra', 'demo', 'mahidam44@gmail.com', 'demo messamge', '2025-09-20 13:59:43'),
(2, 'demo ', 'demo message', 'demo@gmail.com', 'demo message', '2025-09-20 14:00:24');

-- --------------------------------------------------------

--
-- Table structure for table `homepage_slider`
--

CREATE TABLE `homepage_slider` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homepage_slider`
--

INSERT INTO `homepage_slider` (`id`, `image`, `created_at`) VALUES
(4, '1757503227_banner1.jpg', '2025-09-10 11:20:27'),
(5, '1757503233_banner2.jpg', '2025-09-10 11:20:33');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `payment` varchar(50) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `order_date` datetime NOT NULL,
  `fullname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `email`, `phone`, `address`, `city`, `payment`, `total`, `order_date`, `fullname`) VALUES
(6, 4, 'aaa@gmail.com', '06359731576', 'Dalkhaniya', 'Amreli', 'COD', 4794.00, '2025-09-10 19:27:29', 'Mahendra Mahida'),
(7, 9, 'mahidam11@gmail.com', '06359731576', 'Dalkhaniya', 'Amreli', 'COD', 1699.00, '2025-09-12 12:15:11', 'Mahendra Mahida'),
(8, 9, 'mahidam11@gmail.com', '06359731576', 'Dalkhaniya', 'Amreli', 'COD', 2678.00, '2025-09-12 12:39:05', 'Mahendra Mahida'),
(10, 9, 'mahidam11@gmail.com', '06359731576', 'Dalkhaniya', 'Dalkhaniya', 'COD', 399.00, '2025-09-19 02:01:34', 'Mahi Status'),
(11, 9, 'mahidam11@gmail.com', '06359731576', 'Dalkhaniya', 'Dalkhaniya', 'COD', 1497.00, '2025-09-20 10:52:45', 'Mahi Status'),
(12, 9, 'mahidam44@gmail.com', '06359731576', 'Dalkhaniya', 'Dalkhaniya', 'COD', 1702.00, '2025-09-20 11:39:05', 'dfyuji'),
(13, 9, 'mahidam11@gmail.com', '06359731576', 'Dalkhaniya', 'Dalkhaniya', 'COD', 16999.00, '2025-09-20 11:41:00', 'Mahi Status'),
(14, 9, 'mahidam11@gmail.com', '06359731576', 'Dalkhaniya', 'Dalkhaniya', 'COD', 150.00, '2025-09-21 22:23:38', 'Mahi Status'),
(15, 9, 'mahidam44@gmail.com', '06359731576', 'Dalkhaniya', 'Amreli', 'COD', 1440.00, '2025-09-22 16:55:12', 'Mahendra Mahida'),
(16, 9, 'mahidam11@gmail.com', '06359731576', 'Dalkhaniya', 'Dalkhaniya', 'COD', 1400.00, '2025-09-28 22:25:50', 'mahenrra');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `subtotal`) VALUES
(1, 4, 20, 1, 499.00, 499.00),
(2, 4, 2, 1, 851.00, 851.00),
(3, 4, 21, 1, 299.00, 299.00),
(4, 5, 20, 5, 499.00, 2495.00),
(5, 5, 9, 1, 1200.00, 1200.00),
(6, 6, 5, 6, 799.00, 4794.00),
(7, 7, 18, 1, 1400.00, 1400.00),
(8, 7, 56, 1, 299.00, 299.00),
(9, 8, 49, 1, 288.00, 288.00),
(10, 8, 31, 1, 2390.00, 2390.00),
(11, 9, 23, 1, 499.00, 499.00),
(12, 10, 22, 1, 399.00, 399.00),
(13, 11, 20, 3, 499.00, 1497.00),
(14, 12, 2, 2, 851.00, 1702.00),
(15, 13, 34, 1, 16999.00, 16999.00),
(16, 14, 53, 1, 150.00, 150.00),
(17, 15, 49, 5, 288.00, 1440.00),
(18, 16, 18, 1, 1400.00, 1400.00);

-- --------------------------------------------------------

--
-- Table structure for table `pageviews`
--

CREATE TABLE `pageviews` (
  `id` int(11) NOT NULL,
  `session_id` varchar(100) NOT NULL,
  `page` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `bounced` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pageviews`
--

INSERT INTO `pageviews` (`id`, `session_id`, `page`, `created_at`, `bounced`) VALUES
(51, 'sess1', 'homepage.php', '2025-09-15 15:38:56', 0),
(52, 'sess2', 'homepage.php', '2025-09-15 15:38:56', 1),
(53, 'sess3', 'products.php', '2025-09-16 15:38:56', 0),
(54, 'sess4', 'products.php', '2025-09-17 15:38:56', 1),
(55, 'sess5', 'contact.php', '2025-09-18 15:38:56', 1),
(56, 'sess6', 'homepage.php', '2025-09-19 15:38:56', 0),
(57, 'sess7', 'products.php', '2025-09-20 15:38:56', 0),
(58, 'sess8', 'contact.php', '2025-09-21 15:38:56', 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `catid` int(5) NOT NULL,
  `subcatid` int(5) NOT NULL,
  `productname` varchar(100) NOT NULL,
  `productdesc` text NOT NULL,
  `productprice` int(10) NOT NULL,
  `image` varchar(150) NOT NULL,
  `is_featured` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `catid`, `subcatid`, `productname`, `productdesc`, `productprice`, `image`, `is_featured`) VALUES
(1, 1, 2, 'Van Heusen Men\'s Slim Fit Solid Full Sleeves Formal Shirt', 'A classic formal shirt suitable for office wear.', 1445, '1757504540_936374-11941982.jpg', 0),
(2, 1, 2, 'Arrow Men\'s Solid Full Sleeve Slim Fit Point Collar Shirt', 'A stylish shirt with a point collar, perfect for formal occasions.', 851, '1757504579_8195JvY3YsL._UY1100_.jpg', 0),
(3, 1, 2, 'Levi\'s Men\'s Solid Slim Fit Shirt', 'A premium shirt offering a sleek look for casual outings.', 2079, '1757504752_0024S0010_01_Styleshot.jpg', 0),
(4, 1, 2, 'Denmark Light Pista Green Formal Shirt by Ariser', 'An eco-friendly shirt made from soft Poly Viscose fabric.', 645, '1757504785_02_43fa9159-ad53-4cd8-8f80-4ad21e1dc21d_1024x1024.jpg', 0),
(5, 1, 1, 'Puma Men\'s Solid Classic Fit Tees', 'Whether lounging or lunging, the Outline Graphic Tee redefines casual wear. Perfectly versatile, it transitions effortlessly from couch to gym. The tshirt\'s crowning glory is its bold logo print on the chest, ensuring you\'re always in style. ', 799, '1757505131_51EWHi3htJL._SX679_.jpg', 0),
(6, 1, 2, 'NOBERO Men\'s Cotton Regular Fit Typography T-Shirt', 'Cotton Material: Nobero’s Men’s Printed t-shirts are made entirely from cotton, offering a soft, breathable feel against your skin for maximum comfort and ease of wear.', 799, '1757505184_51V9GF9KUcL._SX679_.jpg', 0),
(7, 1, 1, 'Van Heusen Men\'s Cotton Regular Fit Solid T-Shirt Crew Neck, Short Sleeves', 'Neckline: The t-shirt is framed with a crew neck.\r\nShort Sleeves: The t-shirt is designed with short sleeves.\r\nEmbroidered Logo On Chest: Embroidered branding on chest creates tone, aesthetic and values of the brand.', 455, '1757505315_61QD0G-kI5L._SX679_.jpg', 0),
(8, 1, 3, 'Neeman\'s Commuter Basics Sneakers for Men | Casual Shoes for Men', 'Moves like a Sneaker. Wears like a Slip-On. Do you often find yourself dashing out of your home to catch a bus, auto, or cab? Well, life’s hectic, and our Commuter Basics would love to add some comfort to your busy routine. This is why we made these shoes easy to get into like a slip-on and agile to move around in like a sneaker.', 899, '1757505429_61-glkZF5TL._SX695_.jpg', 0),
(9, 1, 3, 'The Souled Store Mens Ubz Fumes: Hazard Sneaker', 'HOMEGROWN INDIAN BRAND : One-stop-shop for Official Merch of All Your Favorite Superheroes, Films, TV Shows and Cartoons.', 1200, '1757505497_51-22qumkaL._SY695_.jpg', 0),
(10, 1, 3, 'ASIAN Men\'s White Casual Sneaker Hi-Neck Shoes', 'ASIAN Men\'s White Casual Sneaker Hi-Neck Shoes with Synthetic Upper Lightweight Comfortable Mid Top Sneaker Shoes for Men\'s & Boy\'s Boston-11', 1300, '1757505552_71NKQa2cCWL._SY695_.jpg', 0),
(11, 1, 4, 'Spiffy Automatic Mechanical Watch for Men | Automatic Watches | Mechanical Watch for Man', 'AUTOMATIC MECHANISM: Features a sophisticated self-winding mechanical movement that eliminates the need for batteries, powered by natural arm movements', 1345, '1757505672_71inhCb3BCL._SY879_.jpg', 0),
(12, 1, 4, 'SWADESI STUFF Stainless Steel Date Display Mens Wrist Analogue Watch (Blue), Dial-Color:Multicolour,', 'Product Dimensions ‏ : ‎ 9 x 7 x 6 cm; 140 g\r\nDate First Available ‏ : ‎ 25 April 2024\r\nManufacturer ‏ : ‎ SWADESI STUFF SURAT 395017 GUJARAT INDIA\r\nASIN ‏ : ‎ B0DSC4QNLL\r\nItem model number ‏ : ‎ SDS 151', 2300, '1757505741_81d1dMFS-TL._SX679_.jpg', 0),
(13, 1, 4, 'styledose Minimalist Eddy Square Dial Men\'s Watch with Stainless Steel Strap, Analog Watch Display w', 'remium Stainless Steel Strap: Durable, comfortable, and stylish.\r\nClassic Analog Display: Traditional and easy-to-read timekeeping.\r\nSlim Case Design: Low-profile and comfortable for all-day wear.', 345, '1757505868_61mCyIwENaL._SY741_.jpg', 0),
(14, 1, 4, 'styledose Minimalist Crono Print Date Dial with Softest Adjustable Fixable Rubber Belt Quartz Analog', 'Product Dimensions ‏ : ‎ 10 x 3 x 4.99 cm; 130 g\r\nDate First Available ‏ : ‎ 14 April 2025\r\nManufacturer ‏ : ‎ styledose, Sumptuous, Surat, Gujarat, India. Email :: sumptuous.amazon.2020@gmail.com\r\nASIN ‏ : ‎ B0F4RCW4SX\r\nItem model number ‏ : ‎ M 29\r\nCountry of Origin ‏ : ‎ India', 455, '1757505940_71gXGSXNGeL._SY741_.jpg', 1),
(15, 2, 5, 'Cocou Mini Dress', '- short loose-fitting dress \r\n- colourful placement embroidery \r\n- separate slip  ', 2300, '1757506940_0COVER_essgeegoa2510234_1800x1800.jpg', 1),
(16, 2, 5, 'Chella Mini Dress', '- sheer cutwork fabric\r\n- colourful embroideries\r\n- bell sleeves\r\n- unlined', 1200, '1757507019_look49-2_1800x1800.jpg', 0),
(17, 2, 5, 'Chella Skirt', '- sheer cutwork fabric\r\n- colourful embroidery patches\r\n- fringes\r\n- unlined', 1300, '1757507097_esgge254455_ca2199b6-65c1-4da4-83f1-5cd0d45678f3_1800x1800.jpg', 0),
(18, 2, 5, 'NAVI MINI DRESS', 'NAVI MINI DRESS', 1400, '1757507178_2_e081d873-8b8a-448b-9f1d-7dcffd850986_900x.jpg', 1),
(19, 2, 6, 'Women\'s Daily Wear Sandals  -  WL7900 Purple', 'The sole is held on your foot by a toe Thong which gives you good grip. The PU sole from Walkaroo makes it light weight, durable & gives a firm grip. They go along well with your casual outfits & ethnics. Pair these Walkaroo with your different length skirts, salwar kameez, kurtas, tops etc. Care instruction: Minimal care, no maintenance needed.', 566, '1757507295_1_bda5d419-735f-469d-9c8e-d00417b3e992.jpg', 1),
(20, 2, 6, 'Marc Loire Women\'s Comfortable Slip on Casual Open Toe Flats Sandals', 'Material typePolyurethane\r\nClosure typeSlip On\r\nHeel typeFlat\r\nWater resistance levelNot Water Resistant\r\nStyleFashion Sandal\r\nStrap typeSlip On\r\nCountry of OriginIndia', 499, '1757507407_61jZjd8FXUL._SY695_.jpg', 0),
(21, 2, 6, 'Shoetopia Women\'s Heel-317 Heeled Sandal', 'Closure typeSlip On\r\nHeel typeBlock Heel\r\nWater resistance levelNot Water Resistant\r\nStyleClassic\r\nStrap typeAnkle Strap\r\nSole materialResin\r\nCountry of OriginIndia', 299, '1757507454_51m9hYnnrBL._SY695_.jpg', 0),
(22, 2, 7, 'ARURA (LABEL) Versatile Women\'s Bag Shoulder Messenger Handbag Women (Black)', 'Closure typeZipper\r\nOuter materialFaux Leather\r\nStyleSatchel\r\nOccasion typeCasual\r\nNumber of pockets8\r\nLiningFaux Leather\r\nCountry of OriginChina', 399, '1757512392_71lXXXqxrXL._SY695_.jpg', 0),
(23, 2, 7, 'Lyrovo Women Sling Cross-body Handbag', 'Material: Faux Leather.\r\nDimensions: 18H x 23L x 11W cm.\r\nClosure Type: Buckle.\r\nStrap Type: Adjustable Strape.\r\n1 Compartments and 2 Pockets.\r\nCare Instructions: Do not expose to extreme heat.', 499, '1757512449_51YjFk+R+CL._SY695_.jpg', 0),
(24, 2, 7, 'ROYAL SON Retro Square Sunglasses For Men and Women', '【PRODUCT DIMENSION】:- Size : Medium | Lens Width : 54mm (2.12 inch) | Lens Height : 45mm (1.77 Inch) | Nose Bridge : 19mm (0.74 inch) | Temple Length : 140mm (5.51 inch) | Frame Width : 142 mm (5.59 inch)', 200, '1757512542_61ebHG7ezaL._SX679_.jpg', 0),
(25, 2, 7, 'Dervin UV Protected Hexagonal Sunglasses for Men and Women (Silver-Black)', 'UV Protection: Offers UV400 protection to shield your eyes from harmful UVA and UVB rays.', 399, '1757512602_51gC4waUH0L._SX679_.jpg', 0),
(26, 2, 8, 'SUGAR Cosmetics Bling Leader Illuminating Moisturizer with 1% Kojic Acid', 'SUGAR Cosmetics Bling Leader Illuminating Moisturizer with 1% Kojic Acid | Strobe Cream | 2-in-1 Moisturizer + Highlighter | 50ml - 02 Pink Trippin', 300, '1757525785_311QkZ0INEL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(27, 2, 8, 'SUGAR Cosmetics Citrus Got Real Daily Moisturizer Gel', 'SUGAR Cosmetics Citrus Got Real Daily Moisturizer Gel | Ph Balancing Moisturizer With Long-Lasting Hydration - 60 Ml', 399, '1757525838_617ioFZxOWL._SX522_.jpg', 0),
(28, 2, 8, 'SUGAR Cosmetics Tipsy Lips Moisturing Balm with Vitamin E', 'SUGAR Cosmetics Tipsy Lips Moisturing Balm with Vitamin E, Shea Butter and Jojoba Oil | Tinted Lip Balm with SPF | Lip Protection & Nourishment | 4.5gm - 02 Cosmopolitan', 299, '1757525903_615xKRARnaL._SX522_.jpg', 0),
(29, 4, 14, 'amazon basics TWS in-Ear Earbuds', 'amazon basics TWS in-Ear Earbuds (AB-T01B) with Fast Charging up to 80 Hours of Playtime | Dual 10mm Driver | IPX4 Water-Resistance | Bluetooth 5.3 | Charging Case with Mic | Touch Control (Grey)', 1200, '1757527502_41cflmYuccL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(30, 4, 14, 'Leaf Buds X121 True Wireless Earbuds', 'Leaf Buds X121 True Wireless Earbuds AI Sound App, 30H Playtime, Quad Mic with ENC, 50ms Low Latency, Fast Charging(10min=200min), 10mm Driver, IPX5, Bluetooth v5.4 TWS (Carbon Black)', 1399, '1757527549_3101uEHTmjL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(31, 4, 14, 'Sony ZX Series MDR-ZX310AP Wired H', 'Sony ZX Series MDR-ZX310AP Wired Headband Stereo On Ear Headset -Blue', 2390, '1757527602_31OCq8H4lkL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(32, 4, 14, 'CP PLUS 2MP Full HD Smart Wi-Fi CCTV Home Security Camera', 'CP PLUS 2MP Full HD Smart Wi-Fi CCTV Home Security Camera | 360° with Pan Tilt | View & Talk | Motion Alert | Night Vision | SD Card (Upto 128 GB), Alexa & Google Support | IR Distance 10mtr | CP-E25A', 3200, '1757527666_31Kud6Ls9QL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(33, 4, 14, 'Redmi Note 14 Pro+ 5G', 'Redmi Note 14 Pro+ 5G Champagne Gold 8GB RAM 256GB Storage| 50 MP Triple Camera with Telephoto | Corning Gorilla Glass Victus 2 | IP68 IP69 | SD 7s Gen 3', 27999, '1757527728_81R2caZ0vcL._AC_UY327_FMwebp_QL65_.jpg', 0),
(34, 4, 14, 'OnePlus Nord CE4 Lite 5G', 'OnePlus Nord CE4 Lite 5G (Super Silver, 8GB RAM, 128GB Storage) | Lifetime Display Warranty | 5500 mAh Battery, 80W SUPERVOOC and Reverse Charging | 50MP Camera with OIS | 120Hz AMOLED Display', 16999, '1757527784_31hcJbP0BuL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(35, 4, 14, 'realme NARZO 80 Lite 5G', 'realme NARZO 80 Lite 5G (Crystal Purple, 6GB+128GB) | 6000mAh Long-Lasting Battery | MediaTek Dimensity 6300 5G | AI Assist | IP64 Rated Water & Dust Resistance | Military-Grade Durability', 12999, '1757527843_41hyMMjlg2L._SX300_SY300_QL70_FMwebp_.jpg', 0),
(36, 4, 15, 'Nivia Storm Football', 'Nivia Storm Football - Size 5 (White), Rubber', 2300, '1757527948_413t41aFpJL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(37, 4, 15, 'Sportinger 1 or 3 Pack Men\'s Cool Dry Short', 'Sportinger 1 or 3 Pack Men\'s Cool Dry Short Sleeve Compression Shirts, Sports Baselayer T-Shirts Tops, Athletic Workout Shirt', 499, '1757528003_615J0H4BdsL._SX679_.jpg', 0),
(38, 4, 15, 'Boldfit Turf Bat Cricket for Adults Plastic Tenn', 'Boldfit Turf Bat Cricket for Adults Plastic Tennis Bat for Mens Heavy Plastic Bats with Grip for Gully, Tournament Match Standard Full Size Tennis Ball - Black', 899, '1757528060_41NxsxhYEJL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(39, 4, 13, 'SAF flower pot wall painting for Wall Decoration ', 'SAF flower pot wall painting for Wall Decoration - Set Of 3, 3d modern art Painting for Living Room Large Size with Frames for Home Decoration, Hotel, Office Paintings 61 cm x 36 cm SANFS36037\r\n', 2300, '1757528154_41cy9IvixSL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(40, 4, 13, 'SARAL HOME EASY LIVING Microfiber Striped', 'SARAL HOME EASY LIVING Microfiber Striped Rectangle Shaped Anti-Skid Bath Mats Soft & Super Absorbent Mats for Shower Washable,Non-Slip & Quick-Drying Mats,50X70cm Pack of 2(Black)', 299, '1757528229_71mJ3IyLrZL._SX679_.jpg', 0),
(41, 4, 13, 'JIALTO 20 Pcs Self Adhesive Hooks for Secure Wall Hanging', 'JIALTO 20 Pcs Self Adhesive Hooks for Secure Wall Hanging - Versatile 6mm Nail Hook for Photo Frames Hooks, Clocks, and More - Transparent, Heavy-Duty, No-Drill Solution', 499, '1757528300_61GEZ3lkcpL._SX679_.jpg', 0),
(42, 3, 9, 'White Button New Jacket Latest Kids Gown for Girls Maxi Dress', 'Its Ready to Wear Girls Wedding Wear Flared jacket Gown Dress.\r\nGown-art silk With Embroidery & stone work, Gown Inner-cotton & soft crepe.', 1200, '1757578402_51sWN1uBsTL._SY741_.jpg', 0),
(43, 3, 9, 'Buy & Try by Dharmikaay Girl\'s Lycra Floral Printed Frock Dress', 'Buy & Try by Dharmikaay Girl\'s Lycra Floral Printed Frock Dress for Girls Short Frock Baby Princess Western Dresses| Stylish Fancy Kids Clothing for New Year, Fashion.', 1299, '1757578455_61WdX1LsEdL.jpg', 0),
(44, 3, 9, 'BABY WORLD T-Shirt, Shirt and Shorts Set | Kids Printed Dress | 03-06', 'BABY WORLD T-Shirt, Shirt and Shorts Set | Kids Printed Dress | 03-06', 999, '1757578504_51X0VrpkL7L._SY879_.jpg', 0),
(45, 3, 9, 'BABY GO 100% Pure Cotton T-shirt and Shorts Set for Baby Boys', '100% Pure Soft Quality Cotton\r\nIncludes one Half sleeve Round Neck T-Shirt & one pair of Shorts pant', 599, '1757578543_512FJrofBFL._SY879_.jpg', 0),
(46, 3, 9, 'Googo Gaaga Boy\'s Cotton Printed T-shirt with Denim Shorts Set in Red Color', 'Item includes: 1 Red Sweatshirt for Boys Kids with 1 Blue Jeans, Material: Cotton', 474, '1757578595_51oNghxpxUL._SX679_.jpg', 0),
(47, 3, 10, 'KOBURG Unisex Kids Sandals', 'KOBURG Unisex Kids Sandals| Lightweight | EVA Upper & Sole | Flexible & Comfort KS-104', 399, '1757578723_81Oser8h3lL._SY695_.jpg', 0),
(48, 3, 10, 'WALKAROO Kids Unisex-Child Wg5781-boys Sandal', 'Cushioned Footbed: Offers all-day comfort and support.', 509, '1757578750_71OTEZsZiEL._SY625_.jpg', 0),
(49, 3, 10, 'SVAAR Slingback Clog Shoes for Boys & Girls', 'SVAAR Slingback Clog Shoes for Boys & Girls || Indoor & Outdoor Sandals Clogs for Kids with 4 Cartoon Charm', 288, '1757578813_71V6AtWMsJL._SY695_.jpg', 0),
(50, 3, 10, 'ONYC Flip Flop Slippers for Baby Girl and Baby Boy', 'ONYC Flip Flop Slippers for Baby Girl and Baby Boy, Indoor and Outdoor Slipper for Kids with Strap', 399, '1757578855_71mCb6PAc3L._SY695_.jpg', 0),
(51, 3, 11, 'kapimo Fancy Hair Clips For Baby Girls ', 'kapimo Fancy Hair Clips For Baby Girls Toddlers Assorted Stylish Fashion Hair Accessories 18 Pcs Gift Set Box (Dark Pink)', 284, '1757578968_51dTZAYxhoL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(52, 3, 11, 'GRACIOUS MART 18 Pcs. Baby Girl\'s Hair Clips Set', 'GRACIOUS MART 18 Pcs. Baby Girl\'s Hair Clips Set, Hair Ties Elastic for Girls Toddlers Hair Accessory.(18 PCS HAIR CLIPS)', 350, '1757579012_51iWrPA41fL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(53, 3, 11, 'Wazdorf Girls Hair Pins with Clear Bag, Baby Hair Clips', 'Wazdorf Girls Hair Pins with Clear Bag, Baby Hair Clips Cute Cute Fruit Cartoon Animal Hair Pin for Kids Hair Clip for Women Girls Hair Accessories (yellow)', 150, '1757579080_61XVbmKi9vL._SX522_.jpg', 0),
(54, 3, 12, 'FunBlast Unicorn Pouch for Girls - Pencil Box for Boys', 'FunBlast Unicorn Pouch for Girls - Pencil Box for Boys, Pen & Pencil Pouch Bag, Multi-Purpose Zipper Pencil Case, Stationary Organizer for Kids, Hardtop Canvas Pencil Case, Stylish Pencil Pouch Pink', 299, '1757579636_51Y7sURQdcL._SX300_SY300_QL70_FMwebp_.jpg', 0),
(55, 3, 12, 'Supreme Deals Canvas Premium Pencil Case', 'Supreme Deals Canvas Premium Pencil Case, 6 Layer, 3 Compartments, Large Capacity, Cute Aesthetic Design For Girls, Multifunctional Pouch For School Kids, purple', 350, '1757579702_51CHwmO769L._SY300_SX300_.jpg', 0),
(56, 3, 12, 'GRAPHENE Kids Pottery Wheel Kit', 'GRAPHENE Kids Pottery Wheel Kit Battery Operated Pottery Making Machine Painting Kit Clay Moulding Playset for Beginners Modeling Sculpting Clay Tools Arts & Crafts Pot Maker for Kids Boys Girls 8-12', 299, '1757579783_71Sfbu2xKkL._SX522_.jpg', 0),
(57, 1, 1, 'Max URB_N Men Half Sleeves Round Neck Cotton Graphic Print T-Shirt', 'Men Printed Cotton T-Shirt\r\nFabric : 100% Cotton\r\nColour :Green\r\nItem Type :T-Shirt\r\nWash Care: Machine Wash', 299, '1757580010_71NLRoCobZL._SY741_.jpg', 0),
(58, 1, 1, 'Sleepynuts Men\'s Regular Fit Round Neck Half Sleeves Solid Casual Wear T-Shirt', 'IMPORTANT: Please Carefully Refer the Size chart given in the image section to get the proper fit.\r\nCare Instructions: Ensure washing the tee in cold water, don\'t dry in direct sunlight.\r\n', 199, '1757580085_41R6KZtgmaL.jpg', 0),
(59, 4, 14, 'Amazon Echo Dot (5th Gen) | Smart speaker with Bigger sound, Motion Detection, Temperature Sensor, A', '5th (Latest) Generation Echo Dot with Alexa-The best sounding Echo Dot yet! With deeper bass and clearer vocals than all previous generations.\r\nJust ask Alexa to play music from Amazon Music, Spotify, Jio Saavn, Apple Music.(some apps may require subscription)', 5499, '1757580198_81lGxS2ZisL._SY450_.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `special_offer`
--

CREATE TABLE `special_offer` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `discount` varchar(50) NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image1` varchar(255) NOT NULL,
  `image2` varchar(255) NOT NULL,
  `countdown_end` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `special_offer`
--

INSERT INTO `special_offer` (`id`, `title`, `description`, `discount`, `price`, `product_id`, `image1`, `image2`, `countdown_end`) VALUES
(0, 'Mega Smartphone Sale – Up to 40% Off!', 'Grab the latest smartphones at unbeatable prices! Explore top brands with cutting-edge features, high-speed performance, and stunning displays. Limited-time offer – hurry before the stock runs out!', '40', 36000, 0, '1757507886_1_shopping-removebg-preview.png', '1757507886_2_shopping__1_-removebg-preview.png', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(5) NOT NULL,
  `catid` int(5) NOT NULL,
  `subcatname` varchar(100) NOT NULL,
  `subcatdesc` text NOT NULL,
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `catid`, `subcatname`, `subcatdesc`, `image`) VALUES
(1, 1, 'T-Shirt', 'Male t-shirt collection', '1757503311_4d8713d0f481fff00792042569bac6f9[1].jpg'),
(2, 1, 'Shirts ', 'Male Shirts Collection', '1757503344_4b74e9bbe2cf5851a815a84587c6cbbd[1].jpg'),
(3, 1, 'Shoes ', 'Male Shoes Collection', '1757503411_302d73238125a9e4acdb305f2b816df2[1].jpg'),
(4, 1, 'Watches', 'Male Watches Collection', '1757503445_b7e19d0d92856324feb1d0b2ce978c68[1].jpg'),
(5, 2, 'Clothing', 'Female Clothing ', '1757506339_18a30f0686a4af9a78be4004385313fe[1].jpg'),
(6, 2, 'Footwear', 'Female Footwear', '1757506376_7c03a7a2b5cadc6dcb1ef67ea1a994a0[1].jpg'),
(7, 2, 'Accessories', 'Female Accessories', '1757506421_b529b346e19cc32ce1cfec7baa847392[1].jpg'),
(8, 2, 'Beauty & Personal Care', 'Female Beauty & Personal Care  Collection', '1757506465_f2a2df4a6c9d475c7927d003a54494eb[1].jpg'),
(9, 3, 'Clothing', 'kids Clothing collection', '1757526511_93041d06efc02abcff09a2807008e5fd[1].jpg'),
(10, 3, 'Footwear', 'kids footwear collection', '1757526557_cd6a35d2cb0823e1883343e908b1eb4c[1].jpg'),
(11, 3, 'Accessories', 'Accessories for kids ', '1757526654_030f72749d2c83bf87942a6901d75da2[1].jpg'),
(12, 3, 'School & Stationery', 'School & Stationery Collection for kids', '1757526698_33c0d8d61ee79c017ce3f0e2cda9c1a5[1].jpg'),
(13, 4, 'Home & Living', 'Kitchen Essentials\r\nHome Decor\r\nBedsheets & Curtains\r\nStorage & Organizers', '1757527120_7dacfdf658c3d09cfe1e9f59e11e1d97[1].jpg'),
(14, 4, 'Electronics & Gadgets', 'Mobile Accessories\r\nHeadphones & Earphones\r\nSmartwatches\r\nPower Banks', '1757527159_a2c3accd12033ce47358429071c4b170[1].jpg'),
(15, 4, 'Sports', 'Sports items', '1757527199_0deb74421222f139eae2f175e2c25b90[1].jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`) VALUES
(9, 'user', 'user', 'user@gmail.com'),
(10, 'new', 'new', 'new@gmail.com'),
(11, 'bansari', '123456', 'bansari@gmail.com'),
(12, 'new2', 'new', 'new2@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_message`
--
ALTER TABLE `contact_message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_slider`
--
ALTER TABLE `homepage_slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pageviews`
--
ALTER TABLE `pageviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact_message`
--
ALTER TABLE `contact_message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `homepage_slider`
--
ALTER TABLE `homepage_slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pageviews`
--
ALTER TABLE `pageviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
