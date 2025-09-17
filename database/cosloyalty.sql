-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2024 at 04:52 AM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cosloyalty`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` int(11) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `jenis_barang` varchar(50) DEFAULT NULL,
  `satuan` varchar(50) NOT NULL,
  `harga_jual` int(11) NOT NULL,
  `expired` date NOT NULL,
  `gambar` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `kode_barang`, `nama_barang`, `jenis_barang`, `satuan`, `harga_jual`, `expired`, `gambar`) VALUES
(1, '1001', 'Super Cat Chiken Tuna', '1', '400 Gram', 25000, '2025-01-01', 'gambar_super_cat_chiken_tuna.jpg'),
(2, '1003', 'Sajo White Meat Tuna', '1', '400 Gram', 14500, '2025-01-01', 'gambar_sajo_white_meat_tuna.jpg'),
(3, 'MBK05-025', 'Opti-One Cat Red Tuna & Chicken & Seafood Stick', '1', '90 Gram', 20000, '2025-01-01', 'gambar_opti-one_cat_red_tuna_&_chicken_&_seafood_stick.jpg'),
(4, 'MBK05-024', 'Opti-One Cat Red Tuna & Chicken & Salmon', '1', '90 Gram', 20000, '2025-01-01', 'gambar_opti-one_cat_red_tuna_&_chicken_&_salmon.jpg'),
(5, 'MBK05-023', 'Opti-One Cat White Tuna & Salmon, Flaxseed', '1', '90 Gram', 20000, '2025-01-01', 'gambar_opti-one_cat_white_tuna_&_salmon,_flaxseed_90gr.jpg'),
(6, 'MBK05-007', 'Sajo Catfood Chicken Breast', '1', '90 Gram', 14500, '2025-01-01', 'gambar_sajo_catfood_chicken_breast.jpg'),
(7, 'MBK05-010', 'Sajo Catfood Salmon', '1', '90 Gram', 14500, '2025-01-01', 'gambar_sajo_catfood_salmon.jpg'),
(8, 'MBK05-014', 'Loveat Cat White Tuna & Anchovy', '1', '160 Gram', 19000, '2025-02-02', 'gambar_loveat_cat_white_tuna_&_anchovy.jpg'),
(9, 'MBK05-018', 'Loveat Cat White Tuna & Crab Meat', '1', '160 Gram', 19000, '2025-02-02', 'gambar_loveat_cat_white_tuna_&_crab_meat.jpg'),
(10, 'VIT07-015', 'Green Pett Pet Grass', '2', '180 Gram', 120000, '2025-03-03', 'gambar_green_pett_pet_grass.jpg'),
(11, 'OBT07-001', 'Green Pett OdorLess Cat', '2', '500 mg', 80000, '2025-03-03', 'gambar_green_pett_odorless_cat.jpg'),
(12, 'OBT05-001', 'Vetâ€™s Best Urinary Tract Support', '2', '-', 150000, '2025-04-04', 'gambar_vetâ€™s_best_urinary_tract_support.jpg'),
(13, 'HADIAH-001', 'Daily Delight Cat Mousse with Chicken', '-1', '400 Gram', 3, '2025-01-01', 'gambar_daily_delight_cat_mousse_with_chicken.jpg'),
(14, 'MBA05-026', 'Loveat Dogfood Chicken & Beef', '5', '90 Gram', 20000, '2025-10-10', 'gambar_loveat_dogfood_chicken_&_beef.jpg'),
(15, 'MBA05-020', 'Loveat Dogfood Chicken and Rice', '5', '90 Gram', 20000, '2025-10-10', 'gambar_loveat_dogfood_chicken_and_rice.jpg'),
(16, 'MBA04-012', 'Monge Fresh Pate and Chunkies with Tuna', '5', '100 Gram', 20000, '2025-10-10', 'gambar_monge_fresh_pate_and_chunkies_with_tuna.jpg'),
(17, 'MBA04-013', 'Monge Fresh Pate and Chunkies with Turkey', '5', '100 Gram', 20000, '2025-10-10', 'gambar_monge_fresh_pate_and_chunkies_with_turkey.jpg'),
(18, 'SN09-002', 'Snack Anjing Yummy Jerky Stick Banana', '5', '70 Gram', 23000, '2025-10-10', 'gambar_snack_anjing_yummy_jerky_stick_banana.jpg'),
(19, '1002', 'Loveat Dogfood Chicken and Rice', '5', '90 Gram', 20900, '2024-10-08', 'gambar_333.jpg'),
(20, 'KP001-01', 'Ultima Cat Oatmeal Conditioner', '3', '250 ml', 60000, '2026-10-10', 'gambar_ultima_cat_oatmeal_conditioner.jpg'),
(21, 'KP001-02', 'Ultima Cat Sensitive Skin Shampoo', '3', '250 ml', 60000, '2026-10-10', 'gambar_ultima_cat_sensitive_skin_shampoo.jpg'),
(22, 'KP001-03', 'Ultima Cat Super Cleaning Shampoo', '3', '250 ml', 64500, '2026-10-10', 'gambar_ultima_cat_super_cleaning_shampoo.jpg'),
(23, 'KP001-04', 'Orgo Hypoallegenic Oatmeal', '3', '1000 ml', 100000, '2025-09-09', 'gambar_orgo_hypoallegenic_oatmeal.jpg'),
(24, 'KA001-01', 'Eye Envy ProPowder Applicator Brush Large', '4', '-', 280000, '2030-01-01', 'gambar_eye_envy_propowder_applicator_brush_large.jpg'),
(25, 'KA001-02', 'Ultima Disinfectant Spray Dog & Cat Orchid Flavor ', '4', '250 ml', 94000, '2030-10-10', 'gambar_ultima_disinfectant_spray_dog_&_cat_orchid_flavor_.jpg'),
(26, 'KA001-03', 'Bamboo Double Bowl 28.4cm x 16cm x 5.5cm BO-3028-Z', '4', '-', 38000, '2030-10-10', 'gambar_bamboo_double_bowl_28.4cm_x_16cm_x_5.5cm_bo-3028-z.jpg'),
(27, 'KA001-04', 'Kasur + Bantal Bobo BO-W18062S 55x45x18cm', '4', '-', 285000, '2030-10-10', 'gambar_kasur_+_bantal_bobo_bo-w18062s_55x45x18cm.jpg'),
(28, 'AP001-01', 'Orgo Ocean Breeze Coconut Longlasting ', '7', '250ml', 80000, '2030-10-10', 'gambar_orgo_ocean_breeze_coconut_longlasting_.jpg'),
(29, 'AP001-02', 'Maxima Golden Luster Colour Enhancer', '7', '600 ml', 85000, '2030-10-10', 'gambar_maxima_golden_luster_colour_enhancer.jpg'),
(30, 'AP001-03', 'Remedy + Recovery Medicated Hot Spot Spray for Dog 8oz', '7', '-', 130000, '2030-10-10', 'gambar_remedy_+_recovery_medicated_hot_spot_spray_for_dog_8oz.jpg'),
(31, 'AP001-04', 'K Series Fragrance Free Yorkshire Terrier Shampoo', '7', '600 ml', 95000, '2030-10-10', 'gambar_k_series_fragrance_free_yorkshire_terrier_shampoo.jpg'),
(32, 'AV001-01', 'Vitamin Bulu Anjing Green Pett MaxiCoat Dog Small Breed', '6', '500 mg 100 tab', 70000, '2030-10-10', 'gambar_vitamin_bulu_anjing_green_pett_maxicoat_dog_small_breed_500mg_100_tab.jpg'),
(33, 'AV001-02', 'Vitamin Kesehatan Green Pett BioDerm', '6', '250 gram', 280000, '2030-10-10', 'gambar_vitamin_kesehatan_green_pett_bioderm.jpg'),
(34, 'AA001-01', 'Latex Squeaky Toy', '8', '9 cm', 31000, '2030-10-10', 'gambar_latex_squeaky_toy.jpg'),
(35, 'AA001-02', 'Pet Clipper TP-9980', '8', '-', 629000, '2030-10-10', 'gambar_pet_clipper_tp-9980.jpg'),
(36, 'AA001-03', 'Sisir Chris Christensen Oval Pin Brush 20mm A020', '8', '-', 853000, '2030-10-10', 'gambar_sisir_chris_christensen_oval_pin_brush_20mm_a020.jpg'),
(37, 'AA001-04', 'Alas Pipis 64cm x 47cm x 4cm BO-C019', '8', '-', 297000, '2030-10-10', 'gambar_alas_pipis_64cm_x_47cm_x_4cm_bo-c019.jpg'),
(38, 'HADIAH-002', 'CP Nylon Leash + V Puffy Harness S', '-1', '-', 50, '2030-10-10', 'gambar_cp_nylon_leash_+_v_puffy_harness_s.jpg'),
(39, 'HADIAH-003', 'Bobo Oval Grooming Brush', '-1', '-', 14, '2030-10-10', 'gambar_bobo_oval_grooming_brush.jpg'),
(40, 'PROMO-001', 'Royal Canin Mini Starter Mother & Baby Dog ', '-2', '1 kg', 160000, '2027-10-10', 'gambar_royal_canin_mini_starter_mother_&_baby_dog_.jpg'),
(41, 'KEL-001', 'MORNING SUN RABBIT FOOD ALFALFA', '9', '-', 60000, '2030-10-10', 'gambar_morning_sun_rabbit_food_alfalfa.jpg'),
(42, 'KEL-002', 'WEE-WEE STAIN & ODOR REMOVER TRIGER', '9', '-', 182000, '2030-10-10', 'gambar_wee-wee_stain_&_odor_remover_triger.jpg'),
(43, 'PROMO-002', 'Virgin Coconut Oil 100 persen Organic', '-2', '250 ml', 55000, '2027-10-10', 'gambar_virgin_coconut_oil_100_persen_organic.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `jenis`
--

CREATE TABLE `jenis` (
  `id` int(11) NOT NULL,
  `jenis` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `jenis`
--

INSERT INTO `jenis` (`id`, `jenis`) VALUES
(-2, 'Promo'),
(-1, 'Hadiah'),
(1, 'Kucing - Makanan'),
(2, 'Kucing - Vitamin'),
(3, 'Kucing - Perawatan'),
(4, 'Kucing - Aksesoris'),
(5, 'Anjing - Makanan'),
(6, 'Anjing - Vitamin'),
(7, 'Anjing - Perawatan'),
(8, 'Anjing - Aksesoris'),
(9, 'Kelinci');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan1`
--

CREATE TABLE `penjualan1` (
  `idjual` int(11) NOT NULL,
  `transaksi` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `barang_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `penjualan1`
--

INSERT INTO `penjualan1` (`idjual`, `transaksi`, `tanggal`, `customer_id`, `barang_id`, `status`) VALUES
(1, 1, '2024-10-12', 3, 23, 'Sukses'),
(2, 1, '2024-10-12', 3, 40, 'Sukses'),
(3, 1, '2024-10-12', 3, 12, 'Sukses');

-- --------------------------------------------------------

--
-- Table structure for table `satuan`
--

CREATE TABLE `satuan` (
  `id` int(11) NOT NULL,
  `id_name` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `poin` int(11) NOT NULL,
  `pin` int(11) NOT NULL,
  `stat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `satuan`
--

INSERT INTO `satuan` (`id`, `id_name`, `id_barang`, `poin`, `pin`, `stat`) VALUES
(1, 3, 13, 3, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `akses` int(10) NOT NULL DEFAULT 0,
  `status` int(10) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password`, `akses`, `status`) VALUES
(1, 'Admin', '1', 'c4ca4238a0b923820dcc509a6f75849b', 1, 0),
(3, 'Pengguna', '2', 'c81e728d9d4c2f636f067f89cc14862c', 0, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jenis`
--
ALTER TABLE `jenis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penjualan1`
--
ALTER TABLE `penjualan1`
  ADD PRIMARY KEY (`idjual`);

--
-- Indexes for table `satuan`
--
ALTER TABLE `satuan`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `jenis`
--
ALTER TABLE `jenis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `penjualan1`
--
ALTER TABLE `penjualan1`
  MODIFY `idjual` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `satuan`
--
ALTER TABLE `satuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
