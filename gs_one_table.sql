-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- ホスト: localhost
-- 生成日時: 2026 年 1 月 30 日 17:04
-- サーバのバージョン： 10.4.28-MariaDB
-- PHP のバージョン: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- データベース: `gs_db_0123kadai`
--

-- --------------------------------------------------------

--
-- テーブルの構造 `gs_one_table`
--

CREATE TABLE `gs_one_table` (
  `id` int(3) NOT NULL,
  `name` varchar(50) NOT NULL,
  `job_type` varchar(50) NOT NULL,
  `annual_salary` int(10) NOT NULL,
  `evaluation_2025h1` varchar(5) NOT NULL,
  `evaluation_2025h2` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- テーブルのデータのダンプ `gs_one_table`
--

INSERT INTO `gs_one_table` (`id`, `name`, `job_type`, `annual_salary`, `evaluation_2025h1`, `evaluation_2025h2`) VALUES
(482, '山田 太郎', 'エンジニア', 12400000, 'A', 'B'),
(159, '佐藤 結衣', '営業', 8200000, 'S', 'A'),
(734, '鈴木 一真', '経理', 5600000, 'C', 'D'),
(482, '山田 太郎', 'エンジニア', 12400000, 'A', 'B'),
(159, '佐藤 結衣', '営業', 8200000, 'S', 'A'),
(734, '鈴木 一真', '経理', 5600000, 'C', 'D');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
