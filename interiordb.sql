-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 14, 2025 at 08:30 PM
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
-- Database: `interiordb`
--

-- --------------------------------------------------------

--
-- Table structure for table `degine`
--

CREATE TABLE `degine` (
  `id` int(11) NOT NULL,
  `b` varchar(255) NOT NULL,
  `img1` varchar(255) NOT NULL,
  `img2` varchar(255) NOT NULL,
  `img3` varchar(255) NOT NULL,
  `img4` varchar(255) NOT NULL,
  `h3` text NOT NULL,
  `td1` varchar(255) NOT NULL,
  `td2` varchar(255) NOT NULL,
  `td3` varchar(255) NOT NULL,
  `td4` text NOT NULL,
  `td5` varchar(255) NOT NULL,
  `btn1` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `degine`
--

INSERT INTO `degine` (`id`, `b`, `img1`, `img2`, `img3`, `img4`, `h3`, `td1`, `td2`, `td3`, `td4`, `td5`, `btn1`) VALUES
(10, 'LUXURY', 'luxe.jpg', 'luxebal.jpg', 'luxek.jpg', 'luxeb2.jpg', 'Luxurye`s                                  High-end interior solutions for the ultimate home interior experience you deserve.', 'Elite pricing', 'Lavish designs', 'Extensive range of accessories', '  Avilable only  3BHK  4BHK  5BHK', ' Price Between 8.45 lac - 16.00 Lac', 'Get Luxury !'),
(14, 'PREMIUM', 'pre.jpg', 'prebac.jpg', 'prek.png', 'preb.jpg', 'Premium Superior home interior solutions that will take your interiors to the next level.', 'Mid-range pricing', 'Premium designs', 'Wide range of accessories', '  Avilable only  2BHK  3BHK  4BHK  5BHK', 'Price Between 4.20 Lac - 9.50 Lac', 'Get Premium !'),
(15, 'LUXURY', 'luxe.jpg', 'luxebal.jpg', 'luxek.jpg', 'luxeb2.jpg', 'Luxurye`s                                  High-end interior solutions for the ultimate home interior experience you deserve.', 'Elite pricing', 'Lavish designs', 'Extensive range of accessories', '  Avilable only  3BHK  4BHK  5BHK', ' Price Between 8.45 lac - 16.00 Lac', 'Get Luxury !');

-- --------------------------------------------------------

--
-- Table structure for table `interior`
--

CREATE TABLE `interior` (
  `id` int(11) NOT NULL,
  `img` varchar(255) NOT NULL,
  `h4` varchar(255) NOT NULL,
  `p` text NOT NULL,
  `btn` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `interior`
--

INSERT INTO `interior` (`id`, `img`, `h4`, `p`, `btn`, `type`) VALUES
(1, 'IMG/lir1.jpg', 'Modern Living Room Design With A Red Ottoman And Off White Sofa', 'Style: Modern Room <br>Dimension: 13x10 Feet <br>                              Furniture Highlights:Red ottoman with wood legs Wood coffee table with a round top Wooden console table acts as a TV unit Wood side table with a golden frame Off white sofa ', 'Buy Now!', 'livingroom'),
(2, 'IMG/lir2.jpg', 'Mid Century Modern Living Room Design With A 4 Seater Sofa', 'Style: Mid-century Modern Room Dimension: 13x10 Feet                                     Furniture Highlights:3 seater rectangular sofa with grey upholstery Bamboo rattan accent chair Wall-mounted TV unit with a wooden carcass, white shutters, and gold handles Wooden side table and coffee table', 'Buy Now!', 'livingroom'),
(3, 'IMG/lir3.jpg', 'Contemporary Living Room Design With An L-Shaped Sectional Sofa', 'Style: Contemporary <br>\r\nRoom Dimension: 14x13 feet <br> \r\nFurniture Highlights: L-shaped sofa with white upholstery Coffee table with a round glass top Also Have a Golden-Metal Grills And Wooden Furniture Or Green and White Background Walls', 'Buy Now!', 'livingroom'),
(4, 'IMG/lir5.jpg', 'Room Design With Grey And Blue Sofas', 'Style: Modern<br>\r\nRoom Dimension: 12x10 feet <br>               Furniture Highlights:2-seater rectangular sofa with light blue upholstery <br>Two single-seater sofas with light grey upholstery also two luxurye`s light brown \r\nbalcony windows curtains, background wall with off blue tiles ', 'Buy Now!', 'livingroom'),
(5, 'IMG/lir33.jpg', 'Contemporary Living Room Design With A 2 Seater Beige Upholstered Sofa', 'Style: Contemporary <br>\r\nRoom Dimension: 11x10 feet <br>                             Furniture Highlights:2-seater sofa with beige upholstery A bench with beige upholstery and wooden legs Coffee table with a black and a white table top Wooden storage unit with built-in seating', 'Buy Now!', 'livingroom'),
(6, 'IMG/lir66.jpg ', 'Modern Living Room Design With A-3 Seater Sofa', 'Style: Modern <br>Room Dimension: 16x12 feet <br>    Furniture Highlights: L - Shape Grey velvet sectional sofa and a 3 seater cream sofa with wooden legs is perfect for the huge living space Also Have Wooden Coffee Table Best Lightning,Two olive green Curtain For balcony window', 'Buy Now', 'livingroom'),
(7, 'IMG/kitt1.jpg', 'Modern Open Kitchen Design With Profile Lighting', 'Layout: Open Kitchen <br>\r\nRoom Dimension: 12x9 feet <br>\r\nStyle: Modern <br>\r\nColour:Base and tall units: Royal pearl &emsp;&emsp;&emsp;&nbsp;Wall and loft units: Frosty white <br>\r\nMaterial and Finish: Base and tall units: PU in a high-gloss finish Wall and loft units: Laminate in a suede finish', 'Buy Now!', 'kitchen'),
(8, 'IMG/kitt2.jpg', 'Modern U Shaped Kitchen Design With Profiled Cove Lighting', 'Layout: U-Shaped Kitchen Design <br>\r\nRoom dimension: 10x8 feet <br>\r\nStyle: Modern <br>\r\nColour: Base unit: Silver frost <br>&emsp;&emsp;&emsp;&nbsp;Wall unit: Frosty white <br>\r\nMaterial and Finish:<br>Base & Wall unit: Laminate with a suede finish', 'Buy Now!', 'kitchen'),
(9, 'IMG/kitt3.jpg', 'Modern L-Shaped Kitchen Design With A Granite Countertop', 'Layout: L-Shaped Kitchen <br>\r\nRoom Dimension: 10x6 feet <br>\r\nStyle: Modern <br>\r\nColour:Base unit: Montana\r\n<br>&emsp;&emsp;&emsp;&nbsp;Wall and loft units: Kingfisher blue <br>\r\nMaterial and Finish:\r\nBase unit: Membrane in a suede finish \r\nWall and loft units: Laminate in a suede finish', 'Buy Now!', 'kitchen'),
(10, 'IMG/kitt5.jpg', 'Modern Modular Indian Kitchen Design With Metallic Beige Cabinets</h4>', 'Layout: U-Shaped Kitchen <br>\r\nRoom Dimension: 9x12 feet <br>                                   Style: Modern <br>\r\nColour:Base unit : Metallic Beige \r\n<br>&emsp;&emsp;&emsp;&nbsp;Wall unit : Metallic Beige <br>                                    Shutter Finish:\r\nBase unit : Arylic in High Gloss finish\r\nWall unit : Arylic in High Gloss finish', 'Buy Now!', 'kitchen'),
(11, 'IMG/kitt4.jpg', 'Classic Modular Kitchen Design With Moroccan Dado Tiles', 'Layout: Straight layout <br>\r\nRoom Dimension: 14x11 feet <br>\r\nStyle: Classic <br>\r\nColour:Base unit: Champagne\r\n<br>&emsp;&emsp;&nbsp;Wall unit: Champagne <br>\r\nShutter finish:Base unit: Laminate in simple suede finish &emsp;Wall unit: Laminate in designing suede finish', 'Buy Now!', 'kitchen'),
(12, 'IMG/kitt6.jpg', 'Modern Island Kitchen Design With Marble Backsplash Tiles', 'Layout: Island Kitchen Design <br>\r\nRoom Dimension: 13x13 feet <br>\r\nStyle: Modern <br>\r\nColour:Base and Tall unit: Dove grey \r\n<br>&emsp;&emsp;&nbsp;Wall and Loft unit: Frosty white <br>\r\nShutter finish:Base and Tall unit: Laminate with high gloss finish &emsp;Wall and Loft unit: Laminate with high gloss finish', 'Buy Now!', 'kitchen'),
(13, 'IMG/bdrm1.jpg', 'Modern Bedroom Design With A King Size Bed With A Red Upholstered', 'Style: Modern <br>\r\nRoom Dimension: 14x12 feet <br>\r\nFurniture Highlights:Beige upholstered bed with a tufted headboard Bedside table with a creamy white finish', 'Buy Now!', 'badroom'),
(14, 'IMG/bdrm2.jpg', 'Modern Bedroom Design With A King Size Bed With Blue Tufted Headboard', 'Style: Modern <br>\r\nRoom Dimension: 13x11 feet <br>\r\nFurniture Highlights:Blue king size bed with a tufted headboard Light nightstands with drawers A green armchair and a blue', 'Buy Now!', 'badroom'),
(15, 'IMG/bdrm3.jpg', 'Contemporary Bedroom Design With A King Size Bed And White Side Tables', 'Style: Contemporary <br>\r\nRoom Dimension: 15x15 feet <br>\r\nFurniture Highlights:King size bed with gray upholstery and a tufted headboard\r\nWhite side tables with closed storage', 'Buy Now!', 'badroom'),
(16, 'IMG/bdrm5.jpg', 'Contemporary Master Bedroom Design With Green Textured Wall Paint', 'Style: Contemporary <br>\r\nRoom Dimension: 12x12 feet <br>\r\nFurniture Highlights:King bed with grey tufted headboard Bedroom with side tables\r\nor two dark creem curtains', 'Buy Now!', 'badroom'),
(17, 'IMG/bdrm4.jpg', 'Classic Modular Badroom Design With ittalian Dado Tiles and furniture`s\r\n', 'Style: Contemporary <br>\r\nRoom Dimension: 16x14 feet <br>\r\nFurniture Highlights: Beige king size bed Bedroom design with side tables, a sofa bench, wardrobe, and accent chair', 'Buy Now!', 'badroom'),
(18, 'IMG/bdrm6.jpg', 'Eclectic Master Bedroom Design With Tropical Wallpaper And Beige Headboard</h4>', 'Style: Eclectic <br>\r\nRoom Dimension: 10x10 feet <br>\r\nFurniture Highlights: King-size bed with beige headboard Bedroom comes with a hinged wardrobe and a nightstand', 'Buy Now!', 'badroom'),
(19, 'IMG/dgra1.jpg', 'Modern 6 Seater Dining Room Design With A White Chest Of Drawers', 'Style: Modern <br>\r\nRoom Dimension: 12x14 feet <br>\r\nFurniture Highlights:6-seater dining table with a white top and wooden legs Grey and purple upholstered dining chairs with wodden legs<br>', 'Buy Now!', 'dinning'),
(20, 'IMG/dgra2.jpg', 'Modern Dining Room Design With Blue Bench And Grey Chairs', 'Style: Modern <br>\r\nRoom Dimension: 15x18 feet <br>              Furniture Highlights: 6-seater dining table with a marble top and metal legs Blue and grey upholstered dining chairs\r\nwith metal legs', 'Buy Now!', 'dinning'),
(21, 'IMG/dgra3.jpg', 'Contemporary 6 Seater Dining Room Design With Grey Tufted Chairs and one sealing showpiece', 'Style: Contemporary <br>\r\nRoom Dimension: 10x10 feet <br>\r\nFurniture Highlights:6-seater dining table with a light gray splashed marble table top and wooden base Grey tufted chairs and wooden legs', 'Buy Now!', 'dinning'),
(22, 'IMG/dgra5.jpg', 'Modern Dining Room Design With Drop Lights', 'Style: Modern <br>\r\nRoom Dimension: 8x10 feet <br>\r\nFurniture Highlights:8-seater dining table with white top and wooden legs Dining chairs with light tan upholstery and wooden legs', 'Buy Now!', 'dinning'),
(23, 'IMG/dgra4.jpg', 'Contemporary 6 Seater Dining Room Design With A Crockery Unit', 'Style: Contemporary <br>\r\nRoom Dimension: 12x11 feet <br>\r\nFurniture Highlights:6-seater dining table with a white countertop and wooden legs Dining chairs with green upholstery and wooden legs', 'Buy Now!', 'dinning'),
(24, 'IMG/dgra6.jpg', 'Contemporary 6 Seater Dining Hall Design', 'Style: Contemporary <br>\r\nRoom Dimension: 15x14 feet <br>\r\nFurniture Highlights:6-seater dining with white countertop and wooden legs Dining chairs with orange upholstery and wooden legs', 'Buy Now!', 'dinning'),
(25, 'IMG/offi1.jpg', 'Red & white Home Office Design', 'Style: Modern<br>\r\nRoom Dimension: 10x5 feetM<br>                                    Colour: Poppy and frosty white<br>   Cabinet shutters: Laminate in suede finish <br>Furniture Highlights:Study table with two drawers Dual-tone storage wardrobe Study chair with grey fabric upholstery and wood legs on the upside also two white drawers and right side also big red & white drawers', 'Buy Now!', 'office'),
(26, 'IMG/offi2.jpg', 'Modern Frosty White Home Office', 'Style: Modern <br>\r\nRoom Dimension: 10x10 feet <br>\r\nColour:Study table: Frosty white\r\n<br>&emsp;&emsp;&nbsp;Wall storage: Frosty white <br>                                    Shutter finish:Study table: Laminate in high gloss finish &emsp;Wall storage: Laminate in high gloss finish <br>              Furniture Highlights: Two black swivel chairs for easy movement.', 'Buy Now!', 'office'),
(27, 'IMG/offi3.jpg', 'Contemporary Home Office Design With White Pull Out Drawers', 'Style: Contemporary <br>\r\nRoom Dimension: 3x5 feet <br>\r\nColour:Study table: Frosty White\r\n<br>&emsp;&emsp;&nbsp;Wall storage: Autumn leaf <br>\r\nCabinet shutters:Study table: Laminate in Suede finish Wall storage: Laminate in Suede finish <br>                       Furniture Highlights: Closed and open units for storing important decor and curios and also with brown award shell', 'Buy Now!', 'office'),
(28, 'IMG/offi4.jpg', 'Modern Home Office Design With A Wide L Shaped Study Table', 'Style: Modern <br>\r\nRoom Dimension: 12x8 feet <br>\r\nColour: Acacia Exodus Cabinet shutters: Laminate with Suede finish <br>              Furniture Highlights:The 7 feet wide L shape study table and a wall mounted book shelves Height adjustable study chair and also before the table two wooden drawers and on the side of the table is Big book shelfs', 'Buy Now!', 'office'),
(29, 'IMG/offi5.jpg', 'Modern Home Office Design Wall Mounted Study Units', 'Style: Modern <br>\r\nRoom Dimension: 12x6 feet <br>\r\nColour: Frosty white and Persian walnut <br>\r\nCabinet shutters: Laminate in suede finish <br>\r\nFurniture Highlights:two wooden Study table with drawers and study chair wall shelves Open ledge for storing books on the side of study table is big Mirror and two flat chairs with inside drawers', 'Buy Now!', 'office'),
(30, 'IMG/offi6.jpg', 'Modern Home Office Design With Ambient Lighting', 'Style: Modern <br>\r\nRoom Dimension:12x12 feet <br>                         Colour:Light brown desk & chairs<br>\r\nwall storage: Hooked acacia and gothic grey <br>                    \r\nCabinet shutters:Made by pure wooden\r\n<br>                                    Study table & Wall storage: Laminate in suede finish<br>\r\nFurniture Highlights:\r\nWooden table unit with black metal legs Tan leatherette chair', 'Buy Now!', 'office'),
(31, 'IMG/balc1.jpg', 'Modern Balcony Design With Two Grey Accent Chairs And A Wooden Swing', 'Room Dimension: 8x10 feet<br>\r\nStyle: Modern<br>\r\nWall Feature: Grey wall tiles<br>\r\nSpecial Features: The wooden swing adds a perfect visual aesthetic and offers additional seating space in the spacious balcony design The accent chairs with cushions add a beautiful aesthetic to the space', 'Buy Now!', 'balcony'),
(32, 'IMG/balc2.jpg', 'Tropical Balcony Design With Wooden Flooring And Yellow Accents', 'Style: Tropical<br>\r\nRoom Dimension: 10x7 feet<br>\r\nWall Feature: Yellow wall planters<br>\r\nSpecial Features: Wooden and artificial grass flooring gives the balcony design a natural aesthetic The pops of yellow give the balcony a bright, vibrant aesthetic you also attaches wooden component above the balcony plant trunks', 'Buy Now!', 'balcony'),
(33, 'IMG/balc3.jpg', 'Tropical Balcony Design With Vertical Garden', 'Style: Contemporary <br>Room Dimension: 10x12 feet <br>Wall Feature: Cream wall planters Special Features: Wooden styles flooring gives the balcony design a classic aesthetic The pops of blue chairs and sofa and also white coffee table give the balcony a bright, vibrant aesthetic also add plant trunks too also right side brick wall with fency lanps', 'Buy Now!', 'balcony'),
(34, 'IMG/balc4.jpg', 'Compact Sized Modern Style Balcony Design With White Chairs', 'Style: Modern<br> Room Dimension: 10x8 feet<br> Wall Feature: off white <br>Special Features: cream tiles on flooring and two wooden white leather chairs with golden metal legs also one wooden glass coffee table also have wooden and metal grills attaches with so many plants trunks', 'Buy Now!', 'balcony'),
(35, 'IMG/balc5.jpg', 'Compact Sized Modern Style Balcony Design', 'Style: Modern<br>\r\nRoom Dimension: 10x8 feet<br>\r\nWall Feature: off white <br>\r\nSpecial Features: Wooden and artificial grass flooring gives the balcony design a natural aesthetic The pops of wooden Chairs and also ine coffee table give the balcony a bright, vibrant aesthetic', 'Buy Now!', 'balcony'),
(36, 'IMG/balc6.jpg', 'Luxurious Modern Balcony Design with Floor Cushions and Bar Unit', 'Style: Modern<br>\r\nRoom Dimension: 12x15 feet<br>\r\nWall Feature: dark cream also other side cream styles <br>\r\nSpecial Features: Wooden flooring with sofa Cushions and also attaches with your own small bar house side of the balcony glass and metal grills', 'Buy Now!', 'balcony');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `orderid` int(11) NOT NULL,
  `Title` varchar(40) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `phoneno` bigint(20) NOT NULL,
  `Address` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`orderid`, `Title`, `fname`, `lname`, `email`, `phoneno`, `Address`) VALUES
(19, '', 'Prit', 'Varsani', 'pritvarsani17@gmail.com', 2816893355, '496,Vishal Nagar Society V-2,'),
(23, '', 'Prit', 'Varsani', 'pritvarsani17@gmail.com', 8128168933, '496,Vishal Nagar Society V-2,');

-- --------------------------------------------------------

--
-- Table structure for table `user_master`
--

CREATE TABLE `user_master` (
  `Id` int(11) NOT NULL,
  `Fname` varchar(20) NOT NULL,
  `Lname` varchar(20) NOT NULL,
  `Email` varchar(35) NOT NULL,
  `Pass` varchar(20) NOT NULL,
  `type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_master`
--

INSERT INTO `user_master` (`Id`, `Fname`, `Lname`, `Email`, `Pass`, `type`) VALUES
(1, 'Vishwas', 'Jagani', 'vishwas123@gmail.com', 'trust', 'admin'),
(2, 'krish', 'mokasana', 'krishmoko456@yahoo.in', 'krishhhh', 'admin'),
(12, 'jenish', 'panchani', 'jp123@gmail.com', '123564987', 'admin'),
(14, 'prit', 'varsani', 'mvarsani66@gmail.com', '131313', 'user'),
(15, 'tarang', 'vaghani', 'tv5@gmail.com', '123456', 'admin'),
(18, 'prit', 'varsani', 'prit135@gmail.com', '123570', 'user'),
(19, 'neha', 'Varsani', 'prit1335@gmail.com', '123560', 'user'),
(22, 'jenish', 'panchani', 'jp13@gmail.com', '125369', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `degine`
--
ALTER TABLE `degine`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interior`
--
ALTER TABLE `interior`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`orderid`);

--
-- Indexes for table `user_master`
--
ALTER TABLE `user_master`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `degine`
--
ALTER TABLE `degine`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `interior`
--
ALTER TABLE `interior`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `orderid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `user_master`
--
ALTER TABLE `user_master`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
