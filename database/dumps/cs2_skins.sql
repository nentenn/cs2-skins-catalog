-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 08, 2025 at 03:46 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cs2_skins`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-baamkua@gmail.com|127.0.0.1', 'i:2;', 1765014052),
('laravel-cache-baamkua@gmail.com|127.0.0.1:timer', 'i:1765014052;', 1765014052);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Ножі', 'nozhi', NULL, NULL),
(2, 'Рукавички', 'rukavychky', NULL, NULL),
(3, 'Пістолети', 'pistolety', NULL, NULL),
(4, 'Гвинтівки', 'ghvyntivky', NULL, NULL),
(5, 'Снайперські', 'sniper', NULL, NULL),
(6, 'ПП', 'pp', NULL, '2025-11-27 19:42:03');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(3, 1, 2, '2025-11-25 19:37:58', '2025-11-25 19:37:58'),
(4, 1, 1, '2025-11-25 20:00:07', '2025-11-25 20:00:07'),
(11, 1, 51, '2025-11-30 19:49:24', '2025-11-30 19:49:24'),
(12, 1, 48, '2025-11-30 19:49:35', '2025-11-30 19:49:35'),
(13, 1, 44, '2025-11-30 19:49:39', '2025-11-30 19:49:39'),
(14, 1, 34, '2025-11-30 19:51:46', '2025-11-30 19:51:46'),
(15, 1, 6, '2025-11-30 19:51:47', '2025-11-30 19:51:47'),
(17, 1, 55, '2025-12-07 15:03:12', '2025-12-07 15:03:12');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_18_194935_add_role_to_users_table', 1),
(5, '2025_11_18_214726_create_categories_table', 1),
(6, '2025_11_18_221540_create_products_table', 1),
(7, '2025_11_18_231317_create_reviews_table', 1),
(8, '2025_11_18_231852_create_favorites_table', 1),
(9, '2025_11_25_205207_add_skin_fields_to_products', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `image` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `rarity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quality` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stattrak` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `category_id`, `price`, `image`, `description`, `created_at`, `updated_at`, `rarity`, `quality`, `stattrak`) VALUES
(1, 'Автомат \"Галіль\" | Цукерка', 'avtomat-galil-cukerka', 4, 3700.00, 'products/VHlTEpSTaG3EJ1j507EBsbNHtklqgW7DGhW94lqu.png', 'Автомат «Галіль» — відносно дешева штурмова гвинтівка у терористів, яка вважається гарною зброєю на середніх та далеких дистанціях. На корпус нанесено різні візерунки кольору цукрової вати.', '2025-11-25 19:02:55', '2025-11-25 19:22:20', 'Засекречене', 'Після польових випробувань', 0),
(2, 'M4A4 | Безлюдный космос', 'm4a4-bezliudnyi-kosmos', 4, 577.00, 'products/4IeEQFobBvvFu7paQAq0u1lD82ivK36nBZ6sb68C.png', 'zxczxc', '2025-11-25 19:05:25', '2025-11-25 19:35:53', 'Засекречене', 'Після польових випробувань', 0),
(6, 'Glock-18 | Нео-Нуар', 'glock-18-neo-nuar', 3, 21160.58, 'products/QUrf4hAIUaPIin6GlE56nbax6sNT35oqsErztCNz.png', 'Стиль комікс-нуару з яскравими неоновими акцентами. Один із найпопулярніших скінів Glock.', '2025-11-27 18:14:22', '2025-11-27 18:14:22', 'Таємне', 'Прямо з заводу', 0),
(7, 'Glock-18 | Нео-Нуар', 'glock-18-neo-nuar-1', 3, 2478.06, 'products/GkBggW8S6YC6ueMmDp2dJnqW04YVhmh46hM6rjRa.png', 'Злегка потертий, але зберігає глибину кольорів та стильну неонову графіку.', '2025-11-27 18:15:58', '2025-11-27 18:15:58', 'Таємне', 'Після польових випробувань', 0),
(8, 'Glock-18 | Нео-Нуар\"', 'glock-18-neo-nuar-2', 3, 2053.95, 'products/Kv9uo5OAWzNLq2ZyYCoeWbsq5683vtO7O73ookME.png', 'Видимий знос на корпусі додає характеру. Стилізований у тематиці неонового нуару.', '2025-11-27 18:16:56', '2025-11-27 18:16:56', 'Таємне', 'Загартоване в боях', 1),
(9, 'USP-S | Квиток у Пекло', 'usp-s-kvitok-u-peklo', 3, 119.00, 'products/iZG2cnmgfmQcTnNedBzniWNyjNB7Rcd4Aaf7jzJ9.png', 'Чорний техно-дизайн з шістками, штрих-кодами та QR-елементами.', '2025-11-27 18:19:03', '2025-11-27 18:20:36', 'Заборонене', 'Прямо з заводу', 0),
(10, 'USP-S | Квиток у Пекло', 'usp-s-kvitok-u-peklo-1', 3, 156.21, 'products/EZ0Dkj21UzNDb2WBoZC9lxEBQioBlygzRqwsfMuU.png', 'Легкі подряпини, але загальний вигляд скіну залишається чітким і стильним.', '2025-11-27 18:21:31', '2025-11-27 18:22:11', 'Заборонене', 'Трохи поношене', 1),
(11, 'USP-S | Квиток у Пекло', 'usp-s-kvitok-u-peklo-2', 3, 31.79, 'products/le8Gj1f4yZ5IWXDmWU30W8gHYUsoqwiqSsp8WmzU.png', 'Помітні потертості створюють ефект реалістичного техно-зносу.', '2025-11-27 18:22:58', '2025-11-27 18:22:58', 'Заборонене', 'Після польових випробувань', 0),
(12, '\"Desert Eagle | Директива', 'desert-eagle-direktiva', 3, 1896.62, 'products/60M8iJssI2OLeOVocIy5YNzPkwQrIzkmKRGahdmV.png', 'Суворий індустріальний дизайн з металевими панелями та геометричними лініями.', '2025-11-27 18:24:00', '2025-11-27 18:24:00', 'Заборонене', 'Прямо з заводу', 0),
(13, 'Desert Eagle | Директива', 'desert-eagle-direktiva-1', 3, 67.46, 'products/f7tbb01WEj6E79bQnSuTb31QkycpeFO1GFN2u3UJ.png', 'Невеликий знос металу надає зброї більш агресивний вигляд.', '2025-11-27 18:24:59', '2025-11-27 18:24:59', 'Заборонене', 'Після польових випробувань', 0),
(14, 'Five-SeveN | Міська Загроза', 'five-seven-miska-zagroza', 3, 146.74, 'products/DuF7b7PIotY4BlnWA0HMte5z2fZ6EycKGuZqoxGL.png', 'Сірий урбаністичний стиль із яскравими помаранчевими акцентами.', '2025-11-27 18:26:50', '2025-11-27 18:26:50', 'Армійське', 'Прямо з заводу', 0),
(15, 'Five-SeveN | Міська Загроза', 'five-seven-miska-zagroza-1', 3, 108.46, 'products/ZOdKvkysVgDBo3tlfMQmG2XmkJ3XI13rl4e99c8n.png', 'Дешевий але стильний варіант із легким зносом.', '2025-11-27 18:27:56', '2025-11-27 18:27:56', 'Армійське', 'Поношене', 0),
(16, 'AK-47 | Нуво Руж', 'ak-47-nuvo-ruz', 4, 13530.02, 'products/RiwFL3Ssdcp3crqjYPAQJxftdUC1PpE75hU621Lr.png', 'Популярний неоново-коміксний стиль з рожево-синіми акцентами.', '2025-11-27 18:30:13', '2025-11-27 18:30:13', 'Засекречене', 'Прямо з заводу', 0),
(17, 'AK-47 | Нуво Руж', 'ak-47-nuvo-ruz-1', 4, 4302.50, 'products/890jse3DASAbXNRybjNAGq5evTamulKvCRRRj4Wl.png', 'Злегка помітний знос, але кольори залишаються яскравими.', '2025-11-27 18:30:51', '2025-11-27 18:30:51', 'Засекречене', 'Трохи поношене', 0),
(18, 'AK-47 | Нуво Руж', 'ak-47-nuvo-ruz-2', 4, 1603.38, 'products/Ra2keTaYUYHp6YstjBvzbufhN4qPOvOpc5LhGZc3.png', 'Більш помітні потертості, але дизайн усе ще виразний.', '2025-11-27 18:31:20', '2025-11-27 18:31:20', 'Засекречене', 'Після польових випробувань', 0),
(19, 'M4A1-S | Чорний Лотос', 'm4a1-s-cornii-lotos', 4, 2910.62, 'products/R3A2lrnETH4Dg6mOzXvDl4Sg9UDGiG6FgoeiPSLs.png', 'Темна флора, контрастні фіолетові акценти та деталізована графіка.', '2025-11-27 18:32:32', '2025-11-27 18:32:32', 'Засекречене', 'Прямо з заводу', 1),
(20, 'M4A1-S | Чорний Лотос', 'm4a1-s-cornii-lotos-1', 4, 593.06, 'products/9g8TMgzjObcfZR6dHTJF10ycPpbOIQbVhSjGLW4o.png', 'Легкі потертості на корпусі, але рисунок майже не постраждав.', '2025-11-27 18:33:11', '2025-11-27 18:33:11', 'Засекречене', 'Трохи поношене', 0),
(21, 'M4A1-S | Чорний Лотос', 'm4a1-s-cornii-lotos-2', 4, 358.62, 'products/VVyeeGtOoOqpDPfEVyrFfQhFh8wkm3uYY4uTFP0v.png', 'Помітні потертості, але темний стиль зберіг свій характер.', '2025-11-27 18:33:39', '2025-11-27 18:33:39', 'Засекречене', 'Після польових випробувань', 0),
(22, 'M4A4 | Імператор', 'm4a4-imperator', 4, 24494.47, 'products/XK3K9KMsd63TUZUFi4kkrA8w1tDCwPjplCIJDp5i.png', 'Насичений синій дизайн з золотими та карміновими деталями.', '2025-11-27 18:36:00', '2025-11-27 18:36:00', 'Таємне', 'Прямо з заводу', 1),
(23, 'M4A4 | Імператор', 'm4a4-imperator-1', 4, 5629.03, 'products/G3NASZETW9m3VxjfINODDGYxs6WGQDGXUJMI0oq6.png', 'Легкі подряпини, але структура малюнку дуже добре збереглась.', '2025-11-27 18:36:47', '2025-11-27 18:36:47', 'Таємне', 'Трохи поношене', 0),
(24, 'M4A4 | Імператор', 'm4a4-imperator-2', 4, 3117.79, 'products/wKaoZAvfGD5uQOMoj8whBf27I0DMyAJNVEJnzTCC.png', 'Трохи тьмяні кольори, але дизайн залишається дуже впізнаваним.', '2025-11-27 18:37:25', '2025-11-27 18:37:25', 'Таємне', 'Після польових випробувань', 1),
(25, '\"MP9 | Рубіновий Отруйний Дротик', 'mp9-rubinovii-otruinii-drotik', 6, 183.16, 'products/dHL4VgkhuPVxcfFuhyzfGfcR5Yo62vBaHbqjFuKW.png', 'Яскравий малиново-фіолетовий стиль з контрастними лініями.', '2025-11-27 18:38:53', '2025-11-27 18:38:53', 'Заборонене', 'Прямо з заводу', 0),
(26, 'MP9 | Рубіновий Отруйний Дротик', 'mp9-rubinovii-otruinii-drotik-1', 6, 220.38, 'products/Ih5KSQGTGS9uAfth7IYWmN8V6BBQqjI3cEFWWrSH.png', 'Невеликий знос, але яскравість зберігається.', '2025-11-27 18:39:25', '2025-11-27 18:39:25', 'Заборонене', 'Трохи поношене', 1),
(27, 'MP9 | Рубіновий Отруйний Дротик', 'mp9-rubinovii-otruinii-drotik-2', 6, 72.75, 'products/KTUHtC3rCh1HGzhd8cw5mtwGXAXHEM9bLI4tTVGa.png', 'Сильні потертості, але загальний стиль зберігся.', '2025-11-27 18:40:17', '2025-11-27 18:40:17', 'Заборонене', 'Загартоване в боях', 0),
(28, 'UMP-45 | Первісний Саблезуб', 'ump-45-pervisnii-sablezub', 6, 1549.33, 'products/AZdluS4MlrGUV811lihAa08ve6Ne4E9Sx20VudBt.png', '\"Саблезубий хижацький малюнок у неоновій стилістиці.', '2025-11-27 18:42:39', '2025-11-27 18:42:39', 'Засекречене', 'Прямо з заводу', 1),
(29, 'UMP-45 | Первісний Саблезуб', 'ump-45-pervisnii-sablezub-1', 6, 612.04, 'products/wjwLxp69tWzWt8yRW32bjY3fxOWORW2XaU80MqtZ.png', 'Виглядає трошки більш тьмяно, але візуально потужний.', '2025-11-27 18:43:09', '2025-11-27 18:43:15', 'Засекречене', 'Поношене', 0),
(30, 'AWP | Гіпер-Звір', 'awp-giper-zvir', 5, 16505.03, 'products/ZBM45d2r31DDwwlsgUVON96XOhrDbFDQgTIQIKJ7.png', 'Психоделічний звір у неоновій стилістиці.', '2025-11-27 18:44:19', '2025-11-27 18:44:19', 'Таємне', 'Прямо з заводу', 1),
(31, 'AWP | Гіпер-Звір', 'awp-giper-zvir-1', 5, 2248.79, 'products/cdTitlfbfBUH2yLkRNs1F3GahVRiuERppkGB2HFR.png', '\"Втрачена частина яскравості, але вигляд все одно легендарний.', '2025-11-27 18:44:53', '2025-11-27 18:44:53', 'Таємне', 'Після польових випробувань', 0),
(32, '\"SSG 08 | Кров у Воді', 'ssg-08-krov-u-vodi', 5, 10774.17, 'products/D4Ajdxq6RqAGEMX3TdPlyS1wSJOwBb9wrsQb68iF.png', 'Акула, сині тони та ефектний контраст — культовий скіл.', '2025-11-27 18:45:38', '2025-11-27 18:45:38', 'Таємне', 'Прямо з заводу', 0),
(33, 'SSG 08 | Кров у Воді', 'ssg-08-krov-u-vodi-1', 5, 4853.23, 'products/CqCvyfSMojjp0dqoOJ92cdYMzr23StirVr1kiil4.png', '\"Невеликі потертості на корпусі, але акула чітка та контрастна.', '2025-11-27 18:46:18', '2025-11-27 18:46:18', 'Таємне', 'Після польових випробувань', 0),
(34, 'Karambit | Доплер', 'karambit-dopler', 1, 84300.60, 'products/gdQkDjSQf9mRMlOu6xll3x8hA9J5tLSAt0s5anJA.png', 'Культовий ніж з переливами синього та пурпурного кольорів.', '2025-11-27 18:53:30', '2025-11-27 18:54:18', 'Вкрай рідкісний', 'Прямо з заводу', 1),
(35, 'Karambit | Доплер', 'karambit-dopler-1', 1, 68559.61, 'products/0TgR8Gc9geueLSQ3F2K1pwURdrKBYFdi4XgSnXtA.png', 'Легкі потертості по лезу, але блиск все ще вражаючий.', '2025-11-27 18:54:10', '2025-11-27 18:54:10', 'Вкрай рідкісний', 'Трохи поношене', 0),
(36, 'Ніж-метелик | Фейд', 'niz-metelik-feid', 1, 108256.45, 'products/pmZbnB386zwzoxs59JndXX9UNkBHT5HOYam6eXdS.png', 'Переливання жовтого, пурпурного та рожевого — один з найцінніших скінів.', '2025-11-27 18:55:33', '2025-11-27 18:55:33', 'Вкрай рідкісний', 'Прямо з заводу', 1),
(37, 'Ніж-метелик | Фейд', 'niz-metelik-feid-1', 1, 109231.34, 'products/WJnF3aKCZiKpzER7X4XPCw5VAH2wA6Chaw6UuqJ7.png', 'Злегка приглушені кольори, але фейд-ефект читається ідеально.', '2025-11-27 18:56:12', '2025-11-27 18:56:12', 'Вкрай рідкісний', 'Трохи поношене', 0),
(38, 'Мисливський ніж | Мармуровий Фейд', 'mislivskii-niz-marmurovii-feid', 1, 15946.59, 'products/sZ4g8bMCpjfo2Sn1TvKPFtm5PGs9C1BmrBOPsWZw.png', 'Суміш жовтого, червоного та синього створює ефект мармурової палітри.', '2025-11-27 18:57:04', '2025-11-27 18:57:04', 'Вкрай рідкісний', 'Прямо з заводу', 1),
(39, 'Мисливський ніж | Мармуровий Фейд', 'mislivskii-niz-marmurovii-feid-1', 1, 17774.78, 'products/y6caK98iSCVgNpNgddPepdONhoCrhSwCADflKwpd.png', 'Трохи менш насичені переходи кольорів.', '2025-11-27 18:57:39', '2025-11-27 18:57:39', 'Вкрай рідкісний', 'Трохи поношене', 0),
(40, '\"Спортивні рукавички | Скриня Пандори', 'sportivni-rukavicki-skrinia-pandori', 2, 1804587.34, 'products/txamtmwrsu2FvR6pKWq8VHiQSgbrzpYK8LglQ7Xk.png', 'Яскраво-фіолетові панелі та чорні вставки — один з топових скінів на рукавички.', '2025-11-27 18:59:48', '2025-11-27 19:38:52', 'Вкрай рідкісний', 'Прямо з заводу', 0),
(41, 'Спортивні рукавички | Скриня Пандори', 'sportivni-rukavicki-skrinia-pandori-1', 2, 125562.00, 'products/huGBpCCdtJa4JJGpO83vzu1nYmtSlZ45zooQZ4Gm.png', 'Більш тьмяні фіолетові тони та видимий знос тканини.', '2025-11-27 19:00:17', '2025-11-27 19:38:59', 'Вкрай рідкісний', 'Загартоване в боях', 0),
(42, 'Мотоциклетні рукавички | М\'ята', 'motocikletni-rukavicki-miata', 2, 460914.74, 'products/5Kc8Mpnix57QyQ89elZkGmuQFitpSUOna8yiVjOG.png', '\"М\'ятно-білі панелі — один з найпопулярніших висококласних скінів.', '2025-11-27 19:04:32', '2025-11-27 19:39:12', 'Вкрай рідкісний', 'Прямо з заводу', 0),
(43, 'Мотоциклетні рукавички | М\'ята', 'motocikletni-rukavicki-miata-1', 2, 80754.39, 'products/ikdP35M8hWVN3chT3kGZ2P3TXTxXLnRZ9AnOOont.png', 'Темніші вставки та легкі потертості на долонях.', '2025-11-27 19:05:06', '2025-11-27 19:39:07', 'Вкрай рідкісний', 'Поношене', 0),
(44, 'Nova | Полярна сітка', 'nova-poliarna-sitka', 4, 51.15, 'products/iiugSsrFlNnpHGKEWuTzEW4aWQv91Ghw3tbk3kz4.png', 'Бюджетний скин із білою сітчастою текстурою. Один із найпопулярніших у дешевому сегменті.', '2025-11-27 19:17:47', '2025-11-27 19:17:47', 'Ширпотреб', 'Прямо з заводу', 0),
(45, 'Nova | Полярна сітка', 'nova-poliarna-sitka-1', 4, 0.85, 'products/rRcIEE0zvlxnE0jvQPgvRAe0bHdsvHV5os3xkEFU.png', 'Тьмяніший вигляд із помітним зносом, але все ще дуже популярна бюджетна модель.\"', '2025-11-27 19:18:26', '2025-11-27 19:18:26', 'Ширпотреб', 'Поношене', 0),
(46, 'MP7 | Коротка охра', 'mp7-korotka-oxra', 6, 3.93, 'products/kFQ2vU9YwLoylaeAVHpWAlE4DnWLxyxOUVLJJwVI.png', 'Універсальний, але дорогий пістолет-кулемет німецького виробництва MP7 - ідеальний вибір для стрілянини на ближніх дистанціях. Зброя пофарбована у жовті тони.', '2025-11-27 19:21:12', '2025-11-27 19:21:12', 'Ширпотреб', 'Прямо з заводу', 0),
(47, 'MP7 | Коротка охра', 'mp7-korotka-oxra-1', 4, 0.48, 'products/GbHyhyBJTD2Zg1S5jNHtIZet4GNY7PdLSm2y5Mc4.png', 'Універсальний, але дорогий пістолет-кулемет німецького виробництва MP7 - ідеальний вибір для стрілянини на ближніх дистанціях. Зброя пофарбована у жовті тони.', '2025-11-27 19:21:56', '2025-11-27 19:37:19', 'Ширпотреб', 'Після польових випробувань', 0),
(48, 'Galil AR | НВ', 'galil-ar-nv', 4, 30.36, 'products/47uoeyTWy3iBr9pvWLP195ifOgCyFdpy7sj72Ush.png', 'Автомат «Галіль» — відносно дешева штурмова гвинтівка у терористів, яка вважається гарною зброєю на середніх та далеких дистанціях. На корпус нанесений малюнок із темно-сірою основою та зеленими акцентами.', '2025-11-27 19:24:34', '2025-11-27 19:24:34', 'Промислове', 'Прямо з заводу', 0),
(50, 'Galil AR | НВ', 'galil-ar-nv-1', 4, 11.51, 'products/QOzO7Y5BeSfdDMDnqX7HziR0WuGAYyHxnA97ldc2.png', 'Автомат «Галиль» — относительно дешевая штурмовая винтовка у террористов, которая считается хорошим оружием на средних и дальних дистанциях. На корпус нанесён рисунок с тёмно-серой основой и зелёными акцентами.', '2025-11-27 19:25:15', '2025-11-27 19:25:15', 'Промислове', 'Після польових випробувань', 0),
(51, 'P90 | Буйна рослинність', 'p90-buina-roslinnist', 6, 166.11, 'products/gNyqtzQIBRkGQff4LPX3DeQezJuwD4WJI2wgM1PK.png', 'P90 легко дізнатися за унікальним дизайном під назвою «булл-тат». Ця зброя чудово підходить для стрільби на ходу завдяки високій ємності магазину та низькій віддачі. Балончиком нанесений квітковий візерунок різних відтінків зеленого кольору.', '2025-11-27 19:28:06', '2025-11-27 19:28:06', 'Промислове', 'Прямо з заводу', 0),
(52, 'P90 | Буйна рослинність', 'p90-buina-roslinnist-1', 6, 185.27, 'products/m4XlcfkJr3sOYVKFamI55NZRnHVh2nu1bbfnS2rT.png', 'P90 легко дізнатися за унікальним дизайном під назвою «булл-тат». Ця зброя чудово підходить для стрільби на ходу завдяки високій ємності магазину та низькій віддачі. Балончиком нанесений квітковий візерунок різних відтінків зеленого кольору.', '2025-11-27 19:28:59', '2025-11-27 19:28:59', 'Промислове', 'Загартоване в боях', 0),
(53, 'FAMAS | Мяу 36', 'famas-miau-36', 4, 80.87, 'products/8qG1VYqInygqKSzT2RYIMYTV35GDdMsY5j0MxqQv.png', 'Дешевий вибір для не дуже багатих гравців, FAMAS відмінно заповнює нішу між дорожчими автоматами та менш ефективними пістолетами-кулеметами. Корпус покрили зеленою основою, поверх якої нанесли 36.', '2025-11-27 19:31:18', '2025-11-27 19:37:12', 'Армійське', 'Прямо з заводу', 1),
(54, 'FAMAS | Освіження', 'famas-osvizennia', 4, 5.30, 'products/W1z96p3n0kodnDBJhWpugaw4tBUM2gr2G3UMOnfG.png', 'Дешевий вибір для не дуже багатих гравців, FAMAS відмінно заповнює нішу між дорожчими автоматами та менш ефективними пістолетами-кулеметами. Корпус покрили зеленою основою, поверх якої нанесли 36.', '2025-11-27 19:31:50', '2025-11-27 19:31:50', 'Армійське', 'Загартоване в боях', 0),
(55, 'M4A1-S | Кривавий тигр', 'm4a1-s-krivavii-tigr', 4, 976.67, 'products/YL99amTvoPiRA7zLAXTv7VGbflx7BhYLOD5CtSyO.png', 'Безшумний карабін M4A1 оснащений менш містким магазином, ніж його аналог без глушника, зате він забезпечує більш тиху стрілянину з меншою віддачею та підвищеною точністю. Текстура білого тигра та камуфляжу джунглів була нанесена водостійкою фарбою.', '2025-11-27 19:35:08', '2025-11-27 19:35:15', 'Армійське', 'Прямо з заводу', 1);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `rating` tinyint NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('dStuMYk8f7acTycmxPw3mue8C6YN0hBcZwoLE9Cv', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMzFRdmFNSUJyd2lqdmNaRlVYUWJqTmg2WkR0dnROcW9wVFJRa1RDdCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9jczItc2tpbnMtY2F0YWxvZy50ZXN0L3Nob3AvMTIiO3M6NToicm91dGUiO3M6OToic2hvcC5zaG93Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjQ6ImNhcnQiO2E6Mjp7aTo1NTthOjI6e3M6NzoicHJvZHVjdCI7TzoxODoiQXBwXE1vZGVsc1xQcm9kdWN0IjozMzp7czoxMzoiACoAY29ubmVjdGlvbiI7czo1OiJteXNxbCI7czo4OiIAKgB0YWJsZSI7czo4OiJwcm9kdWN0cyI7czoxMzoiACoAcHJpbWFyeUtleSI7czoyOiJpZCI7czoxMDoiACoAa2V5VHlwZSI7czozOiJpbnQiO3M6MTI6ImluY3JlbWVudGluZyI7YjoxO3M6NzoiACoAd2l0aCI7YTowOnt9czoxMjoiACoAd2l0aENvdW50IjthOjA6e31zOjE5OiJwcmV2ZW50c0xhenlMb2FkaW5nIjtiOjA7czoxMDoiACoAcGVyUGFnZSI7aToxNTtzOjY6ImV4aXN0cyI7YjoxO3M6MTg6Indhc1JlY2VudGx5Q3JlYXRlZCI7YjowO3M6Mjg6IgAqAGVzY2FwZVdoZW5DYXN0aW5nVG9TdHJpbmciO2I6MDtzOjEzOiIAKgBhdHRyaWJ1dGVzIjthOjEyOntzOjI6ImlkIjtpOjU1O3M6NDoibmFtZSI7czozNDoiTTRBMS1TIHwg0JrRgNC40LLQsNCy0LjQuSDRgtC40LPRgCI7czo0OiJzbHVnIjtzOjIwOiJtNGExLXMta3JpdmF2aWktdGlnciI7czoxMToiY2F0ZWdvcnlfaWQiO2k6NDtzOjU6InByaWNlIjtzOjY6Ijk3Ni42NyI7czo1OiJpbWFnZSI7czo1MzoicHJvZHVjdHMvWUw5OWFtVHZvUGlSQTd6TEFYVHY3VkdiZmx4N0JoWUxPRDVDdFN5Ty5wbmciO3M6MTE6ImRlc2NyaXB0aW9uIjtzOjQ1NToi0JHQtdC30YjRg9C80L3QuNC5INC60LDRgNCw0LHRltC9IE00QTEg0L7RgdC90LDRidC10L3QuNC5INC80LXQvdGIINC80ZbRgdGC0LrQuNC8INC80LDQs9Cw0LfQuNC90L7QvCwg0L3RltC2INC50L7Qs9C+INCw0L3QsNC70L7QsyDQsdC10Lcg0LPQu9GD0YjQvdC40LrQsCwg0LfQsNGC0LUg0LLRltC9INC30LDQsdC10LfQv9C10YfRg9GUINCx0ZbQu9GM0Ygg0YLQuNGF0YMg0YHRgtGA0ZbQu9GP0L3QuNC90YMg0Lcg0LzQtdC90YjQvtGOINCy0ZbQtNC00LDRh9C10Y4g0YLQsCDQv9GW0LTQstC40YnQtdC90L7RjiDRgtC+0YfQvdGW0YHRgtGOLiDQotC10LrRgdGC0YPRgNCwINCx0ZbQu9C+0LPQviDRgtC40LPRgNCwINGC0LAg0LrQsNC80YPRhNC70Y/QttGDINC00LbRg9C90LPQu9GW0LIg0LHRg9C70LAg0L3QsNC90LXRgdC10L3QsCDQstC+0LTQvtGB0YLRltC50LrQvtGOINGE0LDRgNCx0L7Rji4iO3M6MTA6ImNyZWF0ZWRfYXQiO3M6MTk6IjIwMjUtMTEtMjcgMjE6MzU6MDgiO3M6MTA6InVwZGF0ZWRfYXQiO3M6MTk6IjIwMjUtMTEtMjcgMjE6MzU6MTUiO3M6NjoicmFyaXR5IjtzOjE4OiLQkNGA0LzRltC50YHRjNC60LUiO3M6NzoicXVhbGl0eSI7czoyNjoi0J/RgNGP0LzQviDQtyDQt9Cw0LLQvtC00YMiO3M6ODoic3RhdHRyYWsiO2k6MTt9czoxMToiACoAb3JpZ2luYWwiO2E6MTI6e3M6MjoiaWQiO2k6NTU7czo0OiJuYW1lIjtzOjM0OiJNNEExLVMgfCDQmtGA0LjQstCw0LLQuNC5INGC0LjQs9GAIjtzOjQ6InNsdWciO3M6MjA6Im00YTEtcy1rcml2YXZpaS10aWdyIjtzOjExOiJjYXRlZ29yeV9pZCI7aTo0O3M6NToicHJpY2UiO3M6NjoiOTc2LjY3IjtzOjU6ImltYWdlIjtzOjUzOiJwcm9kdWN0cy9ZTDk5YW1Udm9QaVJBN3pMQVhUdjdWR2JmbHg3QmhZTE9ENUN0U3lPLnBuZyI7czoxMToiZGVzY3JpcHRpb24iO3M6NDU1OiLQkdC10LfRiNGD0LzQvdC40Lkg0LrQsNGA0LDQsdGW0L0gTTRBMSDQvtGB0L3QsNGJ0LXQvdC40Lkg0LzQtdC90Ygg0LzRltGB0YLQutC40Lwg0LzQsNCz0LDQt9C40L3QvtC8LCDQvdGW0LYg0LnQvtCz0L4g0LDQvdCw0LvQvtCzINCx0LXQtyDQs9C70YPRiNC90LjQutCwLCDQt9Cw0YLQtSDQstGW0L0g0LfQsNCx0LXQt9C/0LXRh9GD0ZQg0LHRltC70YzRiCDRgtC40YXRgyDRgdGC0YDRltC70Y/QvdC40L3RgyDQtyDQvNC10L3RiNC+0Y4g0LLRltC00LTQsNGH0LXRjiDRgtCwINC/0ZbQtNCy0LjRidC10L3QvtGOINGC0L7Rh9C90ZbRgdGC0Y4uINCi0LXQutGB0YLRg9GA0LAg0LHRltC70L7Qs9C+INGC0LjQs9GA0LAg0YLQsCDQutCw0LzRg9GE0LvRj9C20YMg0LTQttGD0L3Qs9C70ZbQsiDQsdGD0LvQsCDQvdCw0L3QtdGB0LXQvdCwINCy0L7QtNC+0YHRgtGW0LnQutC+0Y4g0YTQsNGA0LHQvtGOLiI7czoxMDoiY3JlYXRlZF9hdCI7czoxOToiMjAyNS0xMS0yNyAyMTozNTowOCI7czoxMDoidXBkYXRlZF9hdCI7czoxOToiMjAyNS0xMS0yNyAyMTozNToxNSI7czo2OiJyYXJpdHkiO3M6MTg6ItCQ0YDQvNGW0LnRgdGM0LrQtSI7czo3OiJxdWFsaXR5IjtzOjI2OiLQn9GA0Y/QvNC+INC3INC30LDQstC+0LTRgyI7czo4OiJzdGF0dHJhayI7aToxO31zOjEwOiIAKgBjaGFuZ2VzIjthOjA6e31zOjExOiIAKgBwcmV2aW91cyI7YTowOnt9czo4OiIAKgBjYXN0cyI7YTowOnt9czoxNzoiACoAY2xhc3NDYXN0Q2FjaGUiO2E6MDp7fXM6MjE6IgAqAGF0dHJpYnV0ZUNhc3RDYWNoZSI7YTowOnt9czoxMzoiACoAZGF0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', 1765131142),
('g6X6Gy0kpPvBVDa4KN872xra9jLjovTZzFvPzrAU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNk95U296Y1ZFMVpiek1WYnI3VERCb0ZLY3d4NTZZUFdtcXVMc0xuMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9jczItc2tpbnMtY2F0YWxvZy50ZXN0L3Jldmlld3MiO3M6NToicm91dGUiO3M6MTM6InBhZ2VzLnJldmlld3MiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YToxOntzOjg6ImludGVuZGVkIjtzOjM5OiJodHRwOi8vY3MyLXNraW5zLWNhdGFsb2cudGVzdC9mYXZvcml0ZXMiO319', 1765208210),
('sfMxEGLhT5M02m7F8xBSAWbnQmQGPC9Gb2Of5qgb', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiM0Y1cFVYVG9mc241MWlMVXVMRWUzQUNmanVScWlnS0Z3RUo1SmFMMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly9jczItc2tpbnMtY2F0YWxvZy50ZXN0L3Byb2ZpbGUiO3M6NToicm91dGUiO3M6MTI6InVzZXIucHJvZmlsZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czo0OiJjYXJ0IjthOjA6e319', 1765061165);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `api_key` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `api_key`, `avatar_path`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin', 'admin@example.com', NULL, '$2y$12$O/r1Cr8U6UQ0Pa.fXNh20.HMLHe3jQ8IkcgMb1Kag9zpgbtl60VEW', NULL, 'kYFADz8ITVNhvNXw7aerS8p4qMh3OhB52kKOZwOf', 'avatars/7SVJNPqMK4FEcCCsbYSly18GtJAjiczfN6eaIJvV.png', '2025-11-25 18:57:01', '2025-12-07 15:02:29', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `favorites_user_id_foreign` (`user_id`),
  ADD KEY `favorites_product_id_foreign` (`product_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
