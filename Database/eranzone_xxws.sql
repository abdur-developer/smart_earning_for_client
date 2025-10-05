-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 14, 2024 at 12:26 PM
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
-- Database: `eranzone_xxws`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(11) NOT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'abdurrahman', '$2y$10$v6IYQJvA59Sn9OpTkh2pDu8lilVVNVFSPywtCIv3NpBiZgWQAg3G6');

-- --------------------------------------------------------

--
-- Table structure for table `buy_plans`
--

CREATE TABLE `buy_plans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buy_plans`
--

INSERT INTO `buy_plans` (`id`, `user_id`, `plan_id`, `amount`, `create_at`) VALUES
(8, 3, 1, 300, '2024-10-13 13:51:01'),
(9, 3, 4, 300, '2024-10-14 06:08:26'),
(10, 4, 4, 300, '2024-10-14 09:58:56'),
(11, 4, 1, 300, '2024-10-14 10:04:01');

-- --------------------------------------------------------

--
-- Table structure for table `comp_task`
--

CREATE TABLE `comp_task` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comp_task`
--

INSERT INTO `comp_task` (`id`, `user_id`, `task_id`, `amount`) VALUES
(13, 3, 1, 100),
(14, 3, 7, 100);

-- --------------------------------------------------------

--
-- Table structure for table `deposit`
--

CREATE TABLE `deposit` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trx_id` varchar(20) NOT NULL,
  `amount` int(11) NOT NULL,
  `method` varchar(10) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=>pending, 1=>approve, 2=>reject',
  `time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deposit`
--

INSERT INTO `deposit` (`id`, `user_id`, `trx_id`, `amount`, `method`, `status`, `time`) VALUES
(3, 3, '01709409266', 1000, 'rocket', 1, '2024-07-31 12:29:01'),
(4, 4, 'Vahsvsv', 10000, 'bkash', 1, '2024-10-14 09:58:23');

-- --------------------------------------------------------

--
-- Table structure for table `method`
--

CREATE TABLE `method` (
  `id` int(11) NOT NULL,
  `b_number` varchar(11) NOT NULL,
  `n_number` varchar(11) NOT NULL,
  `r_number` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `method`
--

INSERT INTO `method` (`id`, `b_number`, `n_number`, `r_number`) VALUES
(1, '01709409266', '01709409266', '01709409266');

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `price` int(11) NOT NULL,
  `daily_income` int(11) NOT NULL,
  `daily_limit` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1 COMMENT '0=>pending, 1=>approved',
  `ref_level` int(11) NOT NULL DEFAULT 0,
  `validity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `name`, `price`, `daily_income`, `daily_limit`, `status`, `ref_level`, `validity`, `created_at`) VALUES
(1, 'Gold', 300, 200, 5, 1, 0, 30, '2024-06-29 14:30:09'),
(4, 'Dimond', 300, 200, 5, 1, 0, 30, '2024-06-29 14:30:09');

-- --------------------------------------------------------

--
-- Table structure for table `refer`
--

CREATE TABLE `refer` (
  `id` int(11) NOT NULL,
  `one` int(11) NOT NULL,
  `two` int(11) NOT NULL,
  `three` int(11) NOT NULL,
  `four` int(11) NOT NULL,
  `five` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `refer`
--

INSERT INTO `refer` (`id`, `one`, `two`, `three`, `four`, `five`) VALUES
(1, 50, 7, 5, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `link` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `link`) VALUES
(1, 'img/upload/ban1.webp'),
(2, 'img/upload/firebase database rouls.jpg'),
(3, 'img/upload/ban2.webp');

-- --------------------------------------------------------

--
-- Table structure for table `submit_task`
--

CREATE TABLE `submit_task` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `submit_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_set`
--

CREATE TABLE `system_set` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `base_link` varchar(225) NOT NULL,
  `logo` varchar(225) NOT NULL,
  `tg_channel` varchar(225) NOT NULL,
  `tg_group` varchar(225) NOT NULL,
  `tg_support` varchar(225) NOT NULL,
  `tg_ceo` varchar(225) NOT NULL,
  `register_bonus` int(11) NOT NULL,
  `notice` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_set`
--

INSERT INTO `system_set` (`id`, `name`, `base_link`, `logo`, `tg_channel`, `tg_group`, `tg_support`, `tg_ceo`, `register_bonus`, `notice`) VALUES
(1, 'TB Earn', 'http://localhost/tbearn/', '../img/upload/bg.jpeg', 'http://localhost/tbearn/', 'http://localhost/tbearn/', 'http://localhost/tbearn/', 'http://localhost/tbearn/', 20, 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nemo perferendis ducimus ab amet, illo a facilis fugit eaque officiis vero quod, voluptas commodi itaque tempore molestiae nam alias! Non cum vel corrupti veritatis rerum nulla possimus, in dignissimos vitae aut voluptatibus consequuntur veniam quasi facere, quae hic blanditiis ullam asperiores?');

-- --------------------------------------------------------

--
-- Table structure for table `task`
--

CREATE TABLE `task` (
  `id` int(11) NOT NULL,
  `time_s` int(11) NOT NULL,
  `link` varchar(225) NOT NULL,
  `amount` int(11) NOT NULL,
  `describtion` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task`
--

INSERT INTO `task` (`id`, `time_s`, `link`, `amount`, `describtion`) VALUES
(1, 7, 'https://facebook.com/', 100, 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus temporibus labore aperiam accusamus molestiae. Laboriosam, veniam ipsum! Quod tempore molestias vitae recusandae accusantium vel consequuntur animi, excepturi, porro hic soluta rem delectus tempora eveniet quaerat praesentium fugit dolorum, dignissimos dicta cumque qui? Necessitatibus sapiente at incidunt laborum assumenda. Excepturi, explicabo.'),
(7, 7, 'https://facebook.com/', 100, 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus temporibus labore aperiam accusamus molestiae. Laboriosam, veniam ipsum! Quod tempore molestias vitae recusandae accusantium vel consequuntur animi, excepturi, porro hic soluta rem delectus tempora eveniet quaerat praesentium fugit dolorum, dignissimos dicta cumque qui? Necessitatibus sapiente at incidunt laborum assumenda. Excepturi, explicabo.'),
(8, 7, 'https://facebook.com/', 100, 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus temporibus labore aperiam accusamus molestiae. Laboriosam, veniam ipsum! Quod tempore molestias vitae recusandae accusantium vel consequuntur animi, excepturi, porro hic soluta rem delectus tempora eveniet quaerat praesentium fugit dolorum, dignissimos dicta cumque qui? Necessitatibus sapiente at incidunt laborum assumenda. Excepturi, explicabo.'),
(9, 7, 'https://facebook.com/', 100, 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus temporibus labore aperiam accusamus molestiae. Laboriosam, veniam ipsum! Quod tempore molestias vitae recusandae accusantium vel consequuntur animi, excepturi, porro hic soluta rem delectus tempora eveniet quaerat praesentium fugit dolorum, dignissimos dicta cumque qui? Necessitatibus sapiente at incidunt laborum assumenda. Excepturi, explicabo.');

-- --------------------------------------------------------

--
-- Table structure for table `transaction`
--

CREATE TABLE `transaction` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_add` int(11) NOT NULL DEFAULT 0,
  `amount` int(11) NOT NULL DEFAULT 0,
  `massage` varchar(225) NOT NULL,
  `trx_id` varchar(10) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction`
--

INSERT INTO `transaction` (`id`, `user_id`, `is_add`, `amount`, `massage`, `trx_id`, `time`) VALUES
(17, 3, 1, 20, 'Register Bonus', 'v2Em6Sn49d', '2024-07-31 10:54:24'),
(18, 3, 1, 1000, 'deposite', '7Ud3I7anlt', '2024-07-31 12:49:22'),
(19, 3, 0, 500, 'withdraw', 't5VjPU4LOc', '2024-07-31 12:49:44'),
(20, 3, 0, 300, 'buy package', 'IU2kTVekj3', '2024-07-31 12:52:37'),
(21, 3, 0, 300, 'buy package', 'ghyN5QD495', '2024-10-13 13:51:01'),
(22, 3, 1, 100, 'task Complete', '7qKHfQHiLa', '2024-10-13 13:52:18'),
(23, 3, 1, 100, 'task Complete', 'Z8SD0rUd4t', '2024-10-13 13:54:51'),
(24, 3, 1, 100, 'task Complete', '2GyKogckb8', '2024-10-13 13:59:48'),
(25, 3, 1, 100, 'task Complete', 'HQWuj8FLgt', '2024-10-13 14:00:13'),
(26, 3, 1, 100, 'task Complete', 'fsrWsLIPwx', '2024-10-13 14:00:24'),
(27, 3, 1, 100, 'task Complete', 'cEqYahDRgY', '2024-10-13 14:00:34'),
(28, 3, 1, 100, 'task Complete', 'CzUpkRdn9o', '2024-10-13 14:33:53'),
(29, 3, 1, 100, 'task Complete', 'nl0r4rmgTh', '2024-10-13 14:39:23'),
(30, 3, 0, 300, 'buy package', 'Ujv6WAbsuP', '2024-10-14 06:08:26'),
(31, 3, 1, 10, 'earn from spin', 'bHOivwyHvf', '2024-10-14 09:52:54'),
(32, 3, 1, 23, 'earn from spin', 'OuxnIhcyth', '2024-10-14 09:53:05'),
(33, 3, 1, 9, 'earn from spin', 'UgZnh6l7cD', '2024-10-14 09:53:19'),
(34, 3, 1, 23, 'earn from spin', 'DBjIYz5Zg9', '2024-10-14 09:53:35'),
(35, 3, 1, 23, 'earn from spin', 'QPY8XIbrmZ', '2024-10-14 09:54:22'),
(36, 4, 1, 20, 'Register Bonus', 'bLDojd6z5G', '2024-10-14 09:56:47'),
(37, 4, 1, 10000, 'deposite', 'pM00BpgBo6', '2024-10-14 09:58:34'),
(38, 4, 0, 300, 'buy package', 'g6kV6jyNYN', '2024-10-14 09:58:56'),
(39, 4, 0, 300, 'buy package', 'rY4OI6ljqx', '2024-10-14 10:04:01'),
(40, 3, 1, 12, 'earn from spin', '21q6mXlaUS', '2024-10-14 10:04:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` int(11) NOT NULL DEFAULT 0,
  `ref_by` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `ref_code` int(11) NOT NULL,
  `daily_limit` int(11) NOT NULL DEFAULT 0,
  `name` varchar(50) DEFAULT NULL,
  `number` varchar(40) DEFAULT NULL,
  `balance` int(11) NOT NULL DEFAULT 0,
  `spin` int(5) NOT NULL DEFAULT 0,
  `deposit` int(11) NOT NULL DEFAULT 0,
  `withdraw` int(11) NOT NULL DEFAULT 0,
  `total_refer` int(11) NOT NULL DEFAULT 0,
  `buy_first_plan` int(11) NOT NULL DEFAULT 0 COMMENT '0 => plan kine nai,\r\n1 => plan kinche',
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0: banned, 1: active',
  `profile_complete` tinyint(1) NOT NULL DEFAULT 0,
  `ban_reason` varchar(255) DEFAULT NULL,
  `expire_date` datetime DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `today_complete_task` int(11) NOT NULL DEFAULT 0,
  `last_task_submit` date NOT NULL DEFAULT '2021-01-01',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `plan_id`, `ref_by`, `ref_code`, `daily_limit`, `name`, `number`, `balance`, `spin`, `deposit`, `withdraw`, `total_refer`, `buy_first_plan`, `password`, `status`, `profile_complete`, `ban_reason`, `expire_date`, `remember_token`, `today_complete_task`, `last_task_submit`, `created_at`) VALUES
(3, 0, 0, 87791617, 0, 'A For Anamul', '01862648779', 720, 0, 1000, 500, 1, 1, '$2y$10$jwe3v31vp6x5hz/MdUt3.uOxSaFbuaB5Iv5w35mQ2dSB1a2P8otmq', 1, 0, NULL, NULL, NULL, 0, '2024-10-13', '2024-07-31 10:54:24'),
(4, 0, 87791617, 69871611, 0, 'MD ABDUR RAHMAN', '01402536987', 9420, 0, 10000, 0, 0, 1, '$2y$10$T4u9ndXRBLbLFmgdHBiIJemwAyN9zgAiNkd/JHdl6AMS0bNJZawX2', 1, 0, NULL, NULL, NULL, 0, '2021-01-01', '2024-10-14 09:56:47');

-- --------------------------------------------------------

--
-- Table structure for table `withdraw`
--

CREATE TABLE `withdraw` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `number` varchar(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0 => pending, 1 => approved, 2 => reject',
  `method` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `withdraw`
--

INSERT INTO `withdraw` (`id`, `user_id`, `number`, `amount`, `status`, `method`) VALUES
(2, 3, '01862648779', 500, 1, 'nagad');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buy_plans`
--
ALTER TABLE `buy_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comp_task`
--
ALTER TABLE `comp_task`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deposit`
--
ALTER TABLE `deposit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `method`
--
ALTER TABLE `method`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `refer`
--
ALTER TABLE `refer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `submit_task`
--
ALTER TABLE `submit_task`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_set`
--
ALTER TABLE `system_set`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `task`
--
ALTER TABLE `task`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction`
--
ALTER TABLE `transaction`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdraw`
--
ALTER TABLE `withdraw`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `buy_plans`
--
ALTER TABLE `buy_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `comp_task`
--
ALTER TABLE `comp_task`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `deposit`
--
ALTER TABLE `deposit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `refer`
--
ALTER TABLE `refer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `submit_task`
--
ALTER TABLE `submit_task`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `task`
--
ALTER TABLE `task`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `transaction`
--
ALTER TABLE `transaction`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `withdraw`
--
ALTER TABLE `withdraw`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
