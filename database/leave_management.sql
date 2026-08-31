-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 01, 2026 at 12:03 AM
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
-- Database: `leave_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_years`
--

CREATE TABLE `academic_years` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `year_name` varchar(10) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_current` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `academic_years`
--

INSERT INTO `academic_years` (`id`, `year_name`, `start_date`, `end_date`, `is_current`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '2026-27', '2026-04-01', '2027-03-31', 1, 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42'),
(2, '2030-31', '2030-04-01', '2031-03-31', 0, 1, '2026-08-31 21:03:05', '2026-08-31 21:03:05'),
(3, '2031-32', '2031-04-01', '2032-03-31', 0, 1, '2026-08-31 21:03:51', '2026-08-31 21:03:51');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(50) NOT NULL,
  `record_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:30:31'),
(2, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:30:51'),
(3, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:31:23'),
(4, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:32:19'),
(5, 2, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:32:57'),
(6, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:33:03'),
(7, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:33:51'),
(8, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:33:55'),
(9, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:34:25'),
(10, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:34:34'),
(11, 2, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:35:11'),
(12, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:35:18'),
(13, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:37:06'),
(14, NULL, 'LEAVE_CREATED', 'leave_management', 1, NULL, '{\"faculty_id\":1,\"leave_type_id\":\"1\",\"days\":3}', '::1', 'curl/8.9.0', '2026-08-31 20:37:07'),
(15, 1, 'LEAVE_CREATED', 'leaves', 1, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:37:07'),
(16, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:37:19'),
(17, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:38:05'),
(18, 2, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:38:46'),
(19, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:38:52'),
(20, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', '2026-08-31 20:50:56'),
(21, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:53:41'),
(22, NULL, 'LEAVE_CREATED', 'leave_management', 2, NULL, '{\"faculty_id\":1,\"leave_type_id\":\"2\",\"days\":2}', '::1', 'curl/8.9.0', '2026-08-31 20:53:52'),
(23, 1, 'LEAVE_CREATED', 'leaves', 2, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:53:52'),
(24, 1, 'USER_CREATED', 'users', 0, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:53:57'),
(25, 2, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 20:54:01'),
(26, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:00:25'),
(27, 1, 'DEPARTMENT_CREATED', 'departments', 6, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:00:26'),
(28, 1, 'FACULTY_CREATED', 'faculty', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:00:29'),
(29, 1, 'LEAVE_TYPE_CREATED', 'leave_types', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:00:31'),
(30, NULL, 'LEAVE_CREATED', 'leave_management', 3, NULL, '{\"faculty_id\":1,\"leave_type_id\":\"2\",\"days\":2}', '::1', 'curl/8.9.0', '2026-08-31 21:00:36'),
(31, 1, 'LEAVE_CREATED', 'leaves', 3, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:00:36'),
(32, 1, 'USER_CREATED', 'users', 0, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:00:40'),
(33, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:03:04'),
(34, 1, 'ACADEMIC_YEAR_CREATED', 'academic_years', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:03:05'),
(35, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:03:42'),
(36, 1, 'DEPARTMENT_CREATED', 'departments', 7, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:03:44'),
(37, 1, 'FACULTY_CREATED', 'faculty', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:03:46'),
(38, 1, 'LEAVE_TYPE_CREATED', 'leave_types', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:03:48'),
(39, 1, 'ACADEMIC_YEAR_CREATED', 'academic_years', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:03:51'),
(40, NULL, 'LEAVE_CREATED', 'leave_management', 4, NULL, '{\"faculty_id\":1,\"leave_type_id\":\"2\",\"days\":2}', '::1', 'curl/8.9.0', '2026-08-31 21:03:53'),
(41, 1, 'LEAVE_CREATED', 'leaves', 4, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:03:53'),
(42, 1, 'USER_CREATED', 'users', 0, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:03:57'),
(43, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:21:39'),
(44, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:21:54'),
(45, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:22:34'),
(46, 1, 'DEPARTMENT_CREATED', 'departments', 8, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:22:36'),
(47, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:33:42'),
(48, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:34:27'),
(49, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:36:31'),
(50, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:37:05'),
(51, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:37:39'),
(52, 1, 'DEPARTMENT_UPDATED', 'departments', 1, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:37:40'),
(53, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:38:10'),
(54, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:38:55'),
(55, 1, 'DEPARTMENT_UPDATED', 'departments', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', '2026-08-31 21:39:09'),
(56, 1, 'DEPARTMENT_DEACTIVATED', 'departments', 1, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', '2026-08-31 21:39:14'),
(57, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:41:14'),
(58, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:41:26'),
(59, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:42:07'),
(60, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:43:05'),
(61, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:44:09'),
(62, NULL, 'LEAVE_CREATED', 'leave_management', 5, NULL, '{\"faculty_id\":1,\"leave_type_id\":\"1\",\"days\":3}', '::1', 'curl/8.9.0', '2026-08-31 21:44:10'),
(63, 1, 'LEAVE_CREATED', 'leaves', 5, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:44:10'),
(64, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:44:28'),
(65, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:45:15'),
(66, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:45:31'),
(67, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:45:41'),
(68, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:45:52'),
(69, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:46:02'),
(70, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:46:34'),
(71, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:48:33'),
(72, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:48:52'),
(73, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:49:01'),
(74, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:51:10'),
(75, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:51:16'),
(76, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:51:29'),
(77, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:51:37'),
(78, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:52:53'),
(79, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:53:19'),
(80, NULL, 'LEAVE_CREATED', 'leave_management', 6, NULL, '{\"faculty_id\":1,\"leave_type_id\":\"1\",\"days\":1}', '::1', 'curl/8.9.0', '2026-08-31 21:53:22'),
(81, 1, 'LEAVE_CREATED', 'leaves', 6, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:53:22'),
(82, NULL, 'LEAVE_CREATED', 'leave_management', 7, NULL, '{\"faculty_id\":1,\"leave_type_id\":\"1\",\"days\":1}', '::1', 'curl/8.9.0', '2026-08-31 21:53:24'),
(83, 1, 'LEAVE_CREATED', 'leaves', 7, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:53:24'),
(84, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:53:49'),
(85, NULL, 'LEAVE_CREATED', 'leave_management', 8, NULL, '{\"faculty_id\":1,\"leave_type_id\":\"1\",\"days\":1}', '::1', 'curl/8.9.0', '2026-08-31 21:53:53'),
(86, 1, 'LEAVE_CREATED', 'leaves', 8, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:53:53'),
(87, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:54:06'),
(88, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:55:52'),
(89, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:56:00'),
(90, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:58:03'),
(91, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:58:05'),
(92, 1, 'DEPARTMENT_CREATED', 'departments', 9, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:58:07'),
(93, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:58:30'),
(94, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:58:39'),
(95, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:58:41'),
(96, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:58:53'),
(97, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:59:00'),
(98, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:59:14'),
(99, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 21:59:59'),
(100, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 22:00:22'),
(101, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 22:00:32'),
(102, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 22:00:34'),
(103, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 22:00:50'),
(104, 3, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 22:00:52'),
(105, 1, 'LOGIN_SUCCESS', 'authentication', NULL, NULL, NULL, '::1', 'curl/8.9.0', '2026-08-31 22:01:22');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_code` varchar(20) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department_code`, `department_name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'CSE', 'Computer Science Edited', 1, '2026-08-31 20:28:47', '2026-08-31 21:42:25'),
(2, 'ECE', 'Electronics', 1, '2026-08-31 20:28:47', '2026-08-31 20:28:47'),
(3, 'ME', 'Mechanical', 1, '2026-08-31 20:28:47', '2026-08-31 20:28:47'),
(4, 'CHE', 'Chemical', 1, '2026-08-31 20:53:42', '2026-08-31 20:53:42'),
(6, 'TST17882', 'TestDept1788210025', 1, '2026-08-31 21:00:26', '2026-08-31 21:00:26'),
(7, 'TST0223', 'TestDept1788210223', 1, '2026-08-31 21:03:44', '2026-08-31 21:03:44'),
(8, 'TST1355', 'TestDept1788211355', 1, '2026-08-31 21:22:36', '2026-08-31 21:22:36'),
(9, 'XSS1', 'alert(1)', 1, '2026-08-31 21:58:07', '2026-08-31 21:58:07');

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_of_joining` date DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`id`, `employee_id`, `full_name`, `designation`, `department_id`, `date_of_joining`, `date_of_birth`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'EMP001', 'Amit Kumar', 'Professor', 1, NULL, NULL, 1, '2026-08-31 20:28:47', '2026-08-31 20:28:47'),
(2, 'EMP002', 'Priya Singh', 'Associate Professor', 1, NULL, NULL, 1, '2026-08-31 20:28:47', '2026-08-31 20:28:47'),
(3, 'EMP003', 'Rajesh Verma', 'Assistant Professor', 2, NULL, NULL, 1, '2026-08-31 20:28:47', '2026-08-31 20:28:47'),
(4, 'EMP005', 'Validation Faculty', 'Lecturer', 1, NULL, NULL, 1, '2026-08-31 20:53:44', '2026-08-31 20:53:44'),
(6, 'EMP1788210025', 'Valid Faculty 1788210025', 'Lecturer', 1, NULL, NULL, 1, '2026-08-31 21:00:29', '2026-08-31 21:00:29'),
(7, 'EMP0223', 'Valid Faculty 1788210223', 'Lecturer', 1, NULL, NULL, 1, '2026-08-31 21:03:46', '2026-08-31 21:03:46');

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `faculty_id` bigint(20) UNSIGNED NOT NULL,
  `academic_year_id` bigint(20) UNSIGNED NOT NULL,
  `leave_type_id` bigint(20) UNSIGNED NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `number_of_days` int(11) NOT NULL,
  `remarks` text DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0,
  `entered_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leaves`
--

INSERT INTO `leaves` (`id`, `faculty_id`, `academic_year_id`, `leave_type_id`, `from_date`, `to_date`, `number_of_days`, `remarks`, `is_deleted`, `entered_by`, `created_at`, `updated_at`, `deleted_at`, `deleted_by`) VALUES
(1, 1, 1, 1, '2026-08-10', '2026-08-12', 3, 'TestLeave', 0, 1, '2026-08-31 20:37:07', '2026-08-31 20:37:07', NULL, NULL),
(2, 1, 1, 2, '2026-09-15', '2026-09-16', 2, 'Validation', 0, 1, '2026-08-31 20:53:52', '2026-08-31 20:53:52', NULL, NULL),
(3, 1, 1, 2, '2026-09-20', '2026-09-21', 2, 'FinalValidation1788210025', 0, 1, '2026-08-31 21:00:36', '2026-08-31 21:00:36', NULL, NULL),
(4, 1, 1, 2, '2026-09-22', '2026-09-23', 2, 'FinalValidation1788210223', 0, 1, '2026-08-31 21:03:53', '2026-08-31 21:03:53', NULL, NULL),
(5, 1, 1, 1, '2026-11-10', '2026-11-12', 3, 'TestDeptFacDays', 0, 1, '2026-08-31 21:44:10', '2026-08-31 21:44:10', NULL, NULL),
(6, 1, 1, 1, '2026-09-01', '2026-09-01', 1, 'FutureTest', 0, 1, '2026-08-31 21:53:22', '2026-08-31 21:53:22', NULL, NULL),
(7, 1, 1, 1, '2026-08-30', '2026-08-30', 1, 'PastTest', 0, 1, '2026-08-31 21:53:24', '2026-08-31 21:53:24', NULL, NULL),
(8, 1, 1, 1, '2026-08-31', '2026-08-31', 1, 'Test2026-08-31', 0, 1, '2026-08-31 21:53:53', '2026-08-31 21:53:53', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `leave_code` varchar(10) NOT NULL,
  `leave_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_types`
--

INSERT INTO `leave_types` (`id`, `leave_code`, `leave_name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'CL', 'Casual Leave', 'Casual leave', 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42'),
(2, 'EL', 'Earned Leave', 'Earned leave', 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42'),
(3, 'PL', 'Privilege Leave', 'Privilege leave', 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42'),
(4, 'ML', 'Medical Leave', 'Medical leave', 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42'),
(5, 'SL', 'Sick Leave', NULL, 1, '2026-08-31 20:53:46', '2026-08-31 20:53:46'),
(7, 'LT0025', 'TestLeave1788210025', NULL, 1, '2026-08-31 21:00:31', '2026-08-31 21:00:31'),
(8, 'LT0223', 'TestLeave1788210223', NULL, 1, '2026-08-31 21:03:48', '2026-08-31 21:03:48');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `success` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `username`, `ip_address`, `user_agent`, `attempted_at`, `success`) VALUES
(1, 'admin', '::1', 'curl/8.9.0', '2026-08-31 20:30:31', 1),
(2, 'admin', '::1', 'curl/8.9.0', '2026-08-31 20:30:51', 1),
(3, 'admin', '::1', 'curl/8.9.0', '2026-08-31 20:31:23', 1),
(4, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:32:19', 1),
(5, 'viewer', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:32:57', 1),
(6, 'amit', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:33:03', 1),
(7, 'admin', '::1', 'curl/8.9.0', '2026-08-31 20:33:51', 1),
(8, 'amit', '::1', 'curl/8.9.0', '2026-08-31 20:33:55', 1),
(9, 'amit', '::1', 'curl/8.9.0', '2026-08-31 20:34:25', 1),
(10, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:34:34', 1),
(11, 'viewer', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:35:11', 1),
(12, 'amit', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:35:18', 1),
(13, 'admin', '::1', 'curl/8.9.0', '2026-08-31 20:37:06', 1),
(14, 'amit', '::1', 'curl/8.9.0', '2026-08-31 20:37:19', 1),
(15, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:38:05', 1),
(16, 'viewer', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:38:46', 1),
(17, 'amit', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', '2026-08-31 20:38:52', 1),
(18, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', '2026-08-31 20:50:56', 1),
(19, 'admin', '::1', 'curl/8.9.0', '2026-08-31 20:53:41', 1),
(20, 'viewer', '::1', 'curl/8.9.0', '2026-08-31 20:54:01', 1),
(21, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:00:25', 1),
(22, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:03:04', 1),
(23, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:03:42', 1),
(24, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:21:39', 1),
(25, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:21:54', 1),
(26, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:22:34', 1),
(27, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:33:42', 1),
(28, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:34:27', 1),
(29, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:36:31', 1),
(30, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:37:05', 1),
(31, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:37:39', 1),
(32, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:38:09', 1),
(33, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:38:55', 1),
(34, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:41:14', 1),
(35, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:41:26', 1),
(36, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:42:07', 1),
(37, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:43:05', 1),
(38, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:44:09', 1),
(39, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:44:28', 1),
(40, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:45:15', 1),
(41, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:45:31', 1),
(42, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:45:41', 1),
(43, 'amit', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:45:52', 1),
(44, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:46:02', 1),
(45, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:46:34', 1),
(46, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:48:33', 1),
(47, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:48:52', 1),
(48, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:49:01', 1),
(49, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:51:09', 1),
(50, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:51:16', 1),
(51, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:51:29', 1),
(52, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:51:37', 1),
(53, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:52:53', 1),
(54, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:53:19', 1),
(55, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:53:49', 1),
(56, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:54:06', 1),
(57, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:55:52', 1),
(58, 'admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/151.0.7922.34 Safari/537.36', '2026-08-31 21:56:00', 1),
(59, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:58:03', 1),
(60, 'amit', '::1', 'curl/8.9.0', '2026-08-31 21:58:05', 1),
(61, 'admin&#039; OR &#039;1&#039;=&#039;1', '::1', 'curl/8.9.0', '2026-08-31 21:58:06', 0),
(62, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:58:30', 1),
(63, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:58:39', 1),
(64, 'amit', '::1', 'curl/8.9.0', '2026-08-31 21:58:41', 1),
(65, 'admin&#039; OR &#039;1&#039;=&#039;1', '::1', 'curl/8.9.0', '2026-08-31 21:58:43', 0),
(66, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:58:53', 1),
(67, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:59:00', 1),
(68, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:59:14', 1),
(69, 'admin', '::1', 'curl/8.9.0', '2026-08-31 21:59:59', 1),
(70, 'admin', '::1', 'curl/8.9.0', '2026-08-31 22:00:22', 1),
(71, 'admin', '::1', 'curl/8.9.0', '2026-08-31 22:00:32', 1),
(72, 'amit', '::1', 'curl/8.9.0', '2026-08-31 22:00:34', 1),
(73, 'admin&#039; OR &#039;1&#039;=&#039;1', '::1', 'curl/8.9.0', '2026-08-31 22:00:36', 0),
(74, 'admin', '::1', 'curl/8.9.0', '2026-08-31 22:00:50', 1),
(75, 'amit', '::1', 'curl/8.9.0', '2026-08-31 22:00:52', 1),
(76, 'admin&#039; OR &#039;1&#039;=&#039;1', '::1', 'curl/8.9.0', '2026-08-31 22:00:54', 0),
(77, 'admin', '::1', 'curl/8.9.0', '2026-08-31 22:01:22', 1);

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `permission_code` varchar(50) NOT NULL,
  `permission_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `permission_code`, `permission_name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'FACULTY_SELF_VIEW', 'View Own Profile', 'Faculty can view their own profile', 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42'),
(2, 'FACULTY_SELF_LEAVE_VIEW', 'View Own Leave', 'Faculty can view own leave', 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42'),
(3, 'FACULTY_SELF_LEAVE_DETAIL', 'View Own Leave Details', 'Faculty can view detailed own leave', 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42'),
(4, 'FACULTY_SELF_REPORT_VIEW', 'View Own Reports', 'Faculty can view own reports', 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42'),
(5, 'FACULTY_SELF_EXPORT', 'Export Own Leave Report', 'Faculty can export own reports', 1, '2026-08-31 20:28:42', '2026-08-31 20:28:42');

-- --------------------------------------------------------

--
-- Table structure for table `sanctioned_leaves`
--

CREATE TABLE `sanctioned_leaves` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `academic_year_id` bigint(20) UNSIGNED NOT NULL,
  `leave_type_id` bigint(20) UNSIGNED NOT NULL,
  `sanctioned_days` int(11) NOT NULL DEFAULT 0,
  `applicable_to` varchar(50) NOT NULL DEFAULT 'ALL_FACULTY',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sanctioned_leaves`
--

INSERT INTO `sanctioned_leaves` (`id`, `academic_year_id`, `leave_type_id`, `sanctioned_days`, `applicable_to`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 12, 'ALL_FACULTY', '2026-08-31 20:28:44', '2026-08-31 20:28:44'),
(2, 1, 2, 30, 'ALL_FACULTY', '2026-08-31 20:28:44', '2026-08-31 20:28:44'),
(3, 1, 3, 15, 'ALL_FACULTY', '2026-08-31 20:28:44', '2026-08-31 20:28:44'),
(4, 1, 4, 10, 'ALL_FACULTY', '2026-08-31 20:28:44', '2026-08-31 20:28:44');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('SUPER_ADMIN','VIEWER','FACULTY') NOT NULL DEFAULT 'VIEWER',
  `faculty_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `failed_login_attempts` int(11) DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `password_changed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `full_name`, `email`, `role`, `faculty_id`, `is_active`, `failed_login_attempts`, `locked_until`, `last_login_at`, `last_login_ip`, `password_changed_at`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$argon2id$v=19$m=65536,t=4,p=1$Y3RWRXNvL3dYaFdkR3EwQg$iLkcK4cfqCJevaUY+r2c0n4G0pbbkoxWcSrrYOCzBQk', 'Super Admin', 'admin@jrsu.local', 'SUPER_ADMIN', NULL, 1, 0, NULL, '2026-09-01 03:31:22', '::1', '2026-08-31 20:28:47', '2026-08-31 20:28:47', '2026-08-31 22:01:22'),
(2, 'viewer', '$argon2id$v=19$m=65536,t=4,p=1$SjJsUmJqSk8yd0V6NVdKaw$xMEoHtVCFdoThFhh6aWGnVQglCQ8KHf2sCW/D01VmUA', 'Viewer User', NULL, 'VIEWER', NULL, 1, 0, NULL, '2026-09-01 02:24:01', '::1', '2026-08-31 20:29:02', '2026-08-31 20:29:02', '2026-08-31 20:54:01'),
(3, 'amit', '$argon2id$v=19$m=65536,t=4,p=1$ZlZlT042THZtT3NvbXBjTQ$kLJ2QcvWyq4u6Lz7OV2C8Q/LVnttymC6YFOWPQoudvA', 'Amit Kumar', NULL, 'FACULTY', 1, 1, 0, NULL, '2026-09-01 03:30:52', '::1', '2026-08-31 20:29:02', '2026-08-31 20:29:02', '2026-08-31 22:00:52'),
(4, 'testuser1788209636', '$argon2id$v=19$m=65536,t=4,p=1$RW9BVm9IQXdqVWQ3cmVpZQ$yAGi/4Z8AATDRJfDZTTfwzsFO3pqrH2f+X0YCIe/cG8', 'Test User', 'test@example.com', 'VIEWER', NULL, 1, 0, NULL, NULL, NULL, '2026-08-31 20:53:57', '2026-08-31 20:53:57', '2026-08-31 20:53:57'),
(5, 'usr1788210025', '$argon2id$v=19$m=65536,t=4,p=1$WE9idjd5LnB5bHRhQkI3dw$VEpzYvGcEc61wzCNc5ptL/sDTztVzBjP5V2hVOh23TQ', 'Test User 1788210025', 'test1788210025@example.com', 'VIEWER', NULL, 1, 0, NULL, NULL, NULL, '2026-08-31 21:00:40', '2026-08-31 21:00:40', '2026-08-31 21:00:40'),
(6, 'usr0223', '$argon2id$v=19$m=65536,t=4,p=1$ak85T2l1RnZkN0VVUDBwRQ$eDWvfEEQ+78ODz0N3oaL3+gjwNAipvjjw67aviPuYHA', 'Test User 1788210223', 'test1788210223@example.com', 'VIEWER', NULL, 1, 0, NULL, NULL, NULL, '2026-08-31 21:03:57', '2026-08-31 21:03:57', '2026-08-31 21:03:57');

-- --------------------------------------------------------

--
-- Table structure for table `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `granted_by` bigint(20) UNSIGNED NOT NULL,
  `granted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `revoked_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_permissions`
--

INSERT INTO `user_permissions` (`id`, `user_id`, `permission_id`, `granted_by`, `granted_at`, `revoked_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 3, 5, 1, '2026-08-31 20:34:23', NULL, 1, '2026-08-31 20:34:23', '2026-08-31 20:34:23'),
(2, 3, 3, 1, '2026-08-31 20:34:23', NULL, 1, '2026-08-31 20:34:23', '2026-08-31 20:34:23'),
(3, 3, 2, 1, '2026-08-31 20:34:23', NULL, 1, '2026-08-31 20:34:23', '2026-08-31 20:34:23'),
(4, 3, 4, 1, '2026-08-31 20:34:23', NULL, 1, '2026-08-31 20:34:23', '2026-08-31 20:34:23'),
(5, 3, 1, 1, '2026-08-31 20:34:23', NULL, 1, '2026-08-31 20:34:23', '2026-08-31 20:34:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_years`
--
ALTER TABLE `academic_years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_year_name` (`year_name`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_al_user` (`user_id`),
  ADD KEY `idx_al_action` (`action`),
  ADD KEY `idx_al_module` (`module`),
  ADD KEY `idx_al_created` (`created_at`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_department_code` (`department_code`),
  ADD UNIQUE KEY `uk_department_name` (`department_name`);

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_employee_id` (`employee_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `entered_by` (`entered_by`),
  ADD KEY `idx_leaves_faculty` (`faculty_id`),
  ADD KEY `idx_leaves_year` (`academic_year_id`),
  ADD KEY `idx_leaves_type` (`leave_type_id`),
  ADD KEY `idx_leaves_from` (`from_date`),
  ADD KEY `idx_leaves_to` (`to_date`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_leave_code` (`leave_code`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_la_username` (`username`),
  ADD KEY `idx_la_ip` (`ip_address`),
  ADD KEY `idx_la_attempted` (`attempted_at`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_permission_code` (`permission_code`);

--
-- Indexes for table `sanctioned_leaves`
--
ALTER TABLE `sanctioned_leaves`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_year_type` (`academic_year_id`,`leave_type_id`),
  ADD KEY `leave_type_id` (`leave_type_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_username` (`username`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_permission` (`user_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`),
  ADD KEY `granted_by` (`granted_by`),
  ADD KEY `idx_up_user` (`user_id`),
  ADD KEY `idx_up_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_years`
--
ALTER TABLE `academic_years`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `faculty`
--
ALTER TABLE `faculty`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `leave_types`
--
ALTER TABLE `leave_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sanctioned_leaves`
--
ALTER TABLE `sanctioned_leaves`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `faculty`
--
ALTER TABLE `faculty`
  ADD CONSTRAINT `faculty_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `leaves`
--
ALTER TABLE `leaves`
  ADD CONSTRAINT `leaves_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leaves_ibfk_2` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leaves_ibfk_3` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leaves_ibfk_4` FOREIGN KEY (`entered_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `sanctioned_leaves`
--
ALTER TABLE `sanctioned_leaves`
  ADD CONSTRAINT `sanctioned_leaves_ibfk_1` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sanctioned_leaves_ibfk_2` FOREIGN KEY (`leave_type_id`) REFERENCES `leave_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `user_permissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_permissions_ibfk_3` FOREIGN KEY (`granted_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
