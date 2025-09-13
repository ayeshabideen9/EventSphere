-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 02:40 PM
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
-- Database: `eventsphere`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `attended` tinyint(1) DEFAULT 0,
  `marked_on` timestamp NULL DEFAULT NULL,
  `marked_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `event_id`, `student_id`, `attended`, `marked_on`, `marked_by`) VALUES
(4, 9, 13, 1, NULL, NULL),
(6, 15, 6, 1, '2025-09-13 06:48:04', 6),
(13, 25, 6, 1, '2025-09-13 12:00:12', 6);

-- --------------------------------------------------------

--
-- Table structure for table `calendar_sync`
--

CREATE TABLE `calendar_sync` (
  `sync_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `calendar_type` varchar(50) NOT NULL,
  `sync_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `calendar_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `certificate_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `certificate_url` varchar(255) DEFAULT NULL,
  `fee_paid` tinyint(1) DEFAULT 0,
  `fee_amount` decimal(10,2) DEFAULT 0.00,
  `issued_on` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `venue` varchar(100) NOT NULL,
  `max_participants` int(11) DEFAULT 0,
  `current_participants` int(11) NOT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `organizer_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `title`, `description`, `category`, `event_date`, `event_time`, `venue`, `max_participants`, `current_participants`, `banner_image`, `organizer_id`, `status`, `created_at`, `updated_at`) VALUES
(9, 'jhsiadvljsh', 'dccdsjkjdcb wbcncwiucbdcuwdckjhdianmhq skjndiuhdknzn', 'cjsjdbci bsbs', '2025-09-26', '17:45:00', 'defwc', 25, 0, '5.png', 2, 'rejected', '2025-09-09 20:44:44', '2025-09-09 20:52:57'),
(10, 'abcxbyubgr', 'abc', 'abc', '2026-06-05', '20:55:00', 'abc', 10, 0, '1.png', 2, 'approved', '2025-09-09 20:46:10', '2025-09-11 04:17:56'),
(11, 'Morcha', 'hnfgbdfvdcj', 'cjnhbgfvfdcvbhnjmkkurutuy', '2025-09-18', '02:10:00', 'Website', 20, 0, 'Mizaaj.mp4', 2, 'rejected', '2025-09-09 21:10:33', '2025-09-12 05:58:32'),
(14, 'qkjhnhfcihhhhhdfgsfgsdgfg', 'xbgyuegcfnex', 'grcgeref', '2025-09-22', '18:54:00', 'drfgdfgf', 1000, 0, 'c_bg.png', 2, 'rejected', '2025-09-10 13:54:16', '2025-09-12 05:52:08'),
(15, 'ysgcgee', 'dfgbc', 'gcgeegdg', '2025-09-23', '09:31:00', 'cvxvx', 20, 0, '', 2, 'approved', '2025-09-11 04:31:59', '2025-09-11 04:32:05'),
(16, 'dthmjtcdd', 'tfrdewesdfnfgfdsdw', 'utbghfgdsadhfdrse', '2025-09-24', '11:14:00', 'trt', 4, 0, '2.png', 2, 'approved', '2025-09-11 06:15:04', '2025-09-11 06:15:16'),
(17, 'dzdf', 'fgdfgg', 'dasfas', '2025-10-11', '10:24:00', 'sdfs', 2020, 0, '', 2, 'approved', '2025-09-12 05:24:41', '2025-09-12 06:07:21'),
(18, 'dzdf', 'fsddf', 'dasfas', '2025-10-11', '10:24:00', 'sdfs', 20, 0, '', 2, 'approved', '2025-09-12 05:24:51', '2025-09-12 05:25:30'),
(19, 'sdsd', 'sddsd', 'ASDAds', '2025-10-04', '10:25:00', 'sdfasdf', 20, 0, '', 2, 'approved', '2025-09-12 05:25:26', '2025-09-12 05:25:41'),
(20, 'sdsd', 'sddsdjl;j;jkl;kj;jk', 'ASDAds', '2025-10-04', '10:25:00', 'sdfasdf', 20, 0, '', 2, 'approved', '2025-09-12 05:25:34', '2025-09-12 06:36:58'),
(21, 'fsgrtutytr', 'sgdftvvfg', 'sdgs', '2025-09-27', '10:37:00', 'sgfs', 20, 0, '', 2, 'approved', '2025-09-12 05:37:55', '2025-09-12 06:33:01'),
(22, 'ffdf', 'sdgdfgsd', 'sdgfgdsfg', '2025-09-23', '10:51:00', 'sdfgdsfg', 20, 0, '', 2, 'rejected', '2025-09-12 05:51:17', '2025-09-12 05:51:35'),
(23, 'dhbjhjnghbfvdcsaa', 'ssdffgnhjjngbfvdsda', 'sdsfgghhjngbfvdcsxa', '2025-10-11', '10:51:00', 'ddfvgfbhhnj', 11, 0, '', 2, 'approved', '2025-09-12 05:51:29', '2025-09-12 05:51:34'),
(24, 'ghjgfdsf', 'FDFSAasadf', 'FGDSASaaSADFG', '2025-09-17', '11:48:00', 'fdsaASDSFGHJG', 3, 0, '', 2, 'approved', '2025-09-12 06:48:06', '2025-09-12 06:48:55'),
(25, 'ayesha abideen', 'dgsagdhjh fdgdf', 'dasfas', '2025-09-25', '16:38:00', 'dfgdfg', 10, 0, 'download.jfif', 2, 'approved', '2025-09-13 11:38:29', '2025-09-13 11:40:39');

-- --------------------------------------------------------

--
-- Table structure for table `event_seating`
--

CREATE TABLE `event_seating` (
  `seating_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `total_seats` int(11) NOT NULL,
  `seats_booked` int(11) DEFAULT 0,
  `seats_available` int(11) GENERATED ALWAYS AS (`total_seats` - `seats_booked`) STORED,
  `waitlist_enabled` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_share_log`
--

CREATE TABLE `event_share_log` (
  `share_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `event_id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL,
  `share_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `share_message` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_waitlist`
--

CREATE TABLE `event_waitlist` (
  `waitlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `waitlist_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('waiting','confirmed','cancelled') DEFAULT 'waiting'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `venue_rating` int(11) DEFAULT NULL CHECK (`venue_rating` >= 1 and `venue_rating` <= 5),
  `coordination_rating` int(11) DEFAULT NULL CHECK (`coordination_rating` >= 1 and `coordination_rating` <= 5),
  `technical_rating` int(11) DEFAULT NULL CHECK (`technical_rating` >= 1 and `technical_rating` <= 5),
  `hospitality_rating` int(11) DEFAULT NULL CHECK (`hospitality_rating` >= 1 and `hospitality_rating` <= 5),
  `comments` text DEFAULT NULL,
  `submitted_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_gallery`
--

CREATE TABLE `media_gallery` (
  `media_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `file_type` enum('image','video') NOT NULL,
  `file_url` varchar(255) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  `caption` varchar(150) DEFAULT NULL,
  `uploaded_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `media_gallery`
--

INSERT INTO `media_gallery` (`media_id`, `event_id`, `file_type`, `file_url`, `thumbnail_url`, `uploaded_by`, `caption`, `uploaded_on`, `status`) VALUES
(1, 9, 'image', 'uploads/gallery/1757667010_1.png', NULL, 5, 'hggffhgffhgfgf ff f yyf fhf f', '2025-09-12 08:50:10', 'active'),
(2, 9, 'image', 'uploads/gallery/1757667305_4.png', NULL, 5, 'utbutytgh', '2025-09-12 08:55:05', 'active'),
(3, 18, 'image', 'uploads/gallery/1757667315_c_bg.png', NULL, 5, 'ugrhryhuy', '2025-09-12 08:55:15', 'active'),
(4, 23, 'image', 'uploads/gallery/1757667328_Mizaaj.mp4', NULL, 5, 'gbtubyyhgfg', '2025-09-12 08:55:28', 'active'),
(5, 9, 'image', 'uploads/gallery/1757667337_2.png', NULL, 5, 'vyyfytybguyytg', '2025-09-12 08:55:37', 'active'),
(6, 9, 'image', 'uploads/gallery/1757667348_Hassan Aslam.png', NULL, 5, 'gbtubyyhgfg', '2025-09-12 08:55:48', 'active'),
(7, 9, 'video', 'uploads/gallery/1757667902_Mizaaj.mp4', NULL, 5, 'gbtubyyhgfg', '2025-09-12 09:05:02', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('event','system','registration','reminder') DEFAULT 'system',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `title`, `message`, `type`, `is_read`, `created_at`) VALUES
(29, 2, 'Request Accepted!!', 'Your event has been approved. Please add notification for participants.', '', 0, '2025-09-11 04:17:56'),
(35, 6, 'g nbvcc', 'grhtvcnbvc', 'system', 1, '2025-09-11 06:10:54'),
(36, 13, 'g nbvcc', 'grhtvcnbvc', 'system', 0, '2025-09-11 06:10:54'),
(37, 14, 'g nbvcc', 'grhtvcnbvc', 'system', 0, '2025-09-11 06:10:54'),
(39, 6, 'g nbvcc', 'grhtvcnbvc', 'system', 1, '2025-09-11 06:11:37'),
(40, 13, 'g nbvcc', 'grhtvcnbvc', 'system', 0, '2025-09-11 06:11:37'),
(41, 14, 'g nbvcc', 'grhtvcnbvc', 'system', 0, '2025-09-11 06:11:37'),
(43, 6, 'xyzabc', 'hdjwgBNXBADGJCWSBCKWFIKDJFICI', 'reminder', 1, '2025-09-11 06:11:59'),
(44, 13, 'xyzabc', 'hdjwgBNXBADGJCWSBCKWFIKDJFICI', 'reminder', 0, '2025-09-11 06:11:59'),
(45, 14, 'xyzabc', 'hdjwgBNXBADGJCWSBCKWFIKDJFICI', 'reminder', 0, '2025-09-11 06:11:59'),
(46, 14, 'HFJHJjaindhdch', 'rv fvvdfefwff', 'registration', 0, '2025-09-11 06:12:26'),
(47, 2, 'efbsdfhgd', 'jhdhusafdj', 'system', 0, '2025-09-11 21:49:44'),
(48, 5, 'efbsdfhgd', 'jhdhusafdj', 'system', 0, '2025-09-11 21:49:44'),
(49, 9, 'efbsdfhgd', 'jhdhusafdj', 'system', 0, '2025-09-11 21:49:44'),
(50, 11, 'efbsdfhgd', 'jhdhusafdj', 'system', 0, '2025-09-11 21:49:44'),
(52, 6, 'sv', 'xv', 'registration', 1, '2025-09-12 05:24:12'),
(53, 13, 'sv', 'xv', 'registration', 0, '2025-09-12 05:24:12'),
(54, 14, 'sv', 'xv', 'registration', 0, '2025-09-12 05:24:12'),
(56, 6, 'asdfasf', 'sadfsadf', 'reminder', 1, '2025-09-12 05:28:46'),
(57, 13, 'asdfasf', 'sadfsadf', 'reminder', 0, '2025-09-12 05:28:46'),
(58, 14, 'asdfasf', 'sadfsadf', 'reminder', 0, '2025-09-12 05:28:46'),
(60, 6, 'enns', 'event is added', 'event', 1, '2025-09-12 06:49:21'),
(61, 13, 'enns', 'event is added', 'event', 0, '2025-09-12 06:49:21'),
(62, 14, 'enns', 'event is added', 'event', 0, '2025-09-12 06:49:21'),
(63, 2, 'this is for organizer', 'organizer', 'system', 0, '2025-09-12 06:54:55'),
(64, 5, 'this is for organizer', 'organizer', 'system', 0, '2025-09-12 06:54:55'),
(65, 9, 'this is for organizer', 'organizer', 'system', 0, '2025-09-12 06:54:55'),
(66, 11, 'this is for organizer', 'organizer', 'system', 0, '2025-09-12 06:54:55'),
(68, 6, 'participants', 'This is for participants ', 'registration', 1, '2025-09-12 06:57:35'),
(69, 13, 'participants', 'This is for participants ', 'registration', 0, '2025-09-12 06:57:35'),
(70, 14, 'participants', 'This is for participants ', 'registration', 0, '2025-09-12 06:57:35'),
(72, 6, 'for particiants', 'gsdgsdgsdg', 'registration', 1, '2025-09-12 07:00:42'),
(73, 13, 'for particiants', 'gsdgsdgsdg', 'registration', 0, '2025-09-12 07:00:42'),
(74, 14, 'for particiants', 'gsdgsdgsdg', 'registration', 0, '2025-09-12 07:00:42'),
(76, 6, 'prtiyyy', 'gfdgdg', 'event', 1, '2025-09-12 07:10:39'),
(77, 13, 'prtiyyy', 'gfdgdg', 'event', 0, '2025-09-12 07:10:39'),
(78, 14, 'prtiyyy', 'gfdgdg', 'event', 0, '2025-09-12 07:10:39'),
(80, 6, 'prtiyyy', 'gfdgdg', 'event', 0, '2025-09-12 08:17:28'),
(81, 13, 'prtiyyy', 'gfdgdg', 'event', 0, '2025-09-12 08:17:28'),
(82, 14, 'prtiyyy', 'gfdgdg', 'event', 0, '2025-09-12 08:17:28'),
(83, 6, 'for participants', 'for participants', 'registration', 0, '2025-09-13 11:41:12'),
(84, 13, 'for participants', 'for participants', 'registration', 0, '2025-09-13 11:41:12'),
(85, 15, 'for participants', 'for participants', 'registration', 0, '2025-09-13 11:41:12'),
(86, 18, 'for participants', 'for participants', 'registration', 0, '2025-09-13 11:41:12'),
(87, 23, 'for participants', 'for participants', 'registration', 0, '2025-09-13 11:41:12'),
(88, 25, 'for participants', 'for participants', 'registration', 0, '2025-09-13 11:41:12'),
(89, 6, 'hhhhhhhhhhhhhhhhhh', 'hhhhhhhhhhhhhhhhhh', 'event', 0, '2025-09-13 11:42:16'),
(90, 13, 'hhhhhhhhhhhhhhhhhh', 'hhhhhhhhhhhhhhhhhh', 'event', 0, '2025-09-13 11:42:16'),
(91, 15, 'hhhhhhhhhhhhhhhhhh', 'hhhhhhhhhhhhhhhhhh', 'event', 0, '2025-09-13 11:42:16'),
(92, 18, 'hhhhhhhhhhhhhhhhhh', 'hhhhhhhhhhhhhhhhhh', 'event', 0, '2025-09-13 11:42:16'),
(93, 23, 'hhhhhhhhhhhhhhhhhh', 'hhhhhhhhhhhhhhhhhh', 'event', 0, '2025-09-13 11:42:16'),
(94, 25, 'hhhhhhhhhhhhhhhhhh', 'hhhhhhhhhhhhhhhhhh', 'event', 0, '2025-09-13 11:42:16');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_requests`
--

CREATE TABLE `password_reset_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(100) DEFAULT NULL,
  `status` enum('pending','approved','rejected','used') DEFAULT 'pending',
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_reset_requests`
--

INSERT INTO `password_reset_requests` (`id`, `user_id`, `token`, `status`, `requested_at`) VALUES
(1, 6, '4f100df0bc', 'used', '2025-09-13 04:47:23'),
(2, 15, '5af1213370', 'approved', '2025-09-13 04:47:48'),
(3, 18, 'b49029ade6', 'approved', '2025-09-13 04:58:31'),
(4, 18, NULL, 'pending', '2025-09-13 04:59:21'),
(5, 6, '9a504d1607', 'approved', '2025-09-13 11:45:54');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid') DEFAULT 'pending',
  `paid_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `event_id`, `student_id`, `amount`, `status`, `paid_on`) VALUES
(1, 15, 6, 500.00, 'paid', '2025-09-13 07:36:14'),
(2, 15, 6, 500.00, 'paid', '2025-09-13 07:36:54'),
(3, 15, 6, 500.00, 'paid', '2025-09-13 07:40:04'),
(4, 25, 6, 500.00, 'paid', '2025-09-13 12:01:22');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `registration_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `registered_on` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('confirmed','cancelled','waitlist') DEFAULT 'confirmed',
  `qr_code` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`registration_id`, `event_id`, `student_id`, `registered_on`, `status`, `qr_code`, `created_at`) VALUES
(9, 11, 13, '2025-09-10 06:19:25', 'confirmed', NULL, '2025-09-10 11:19:25'),
(10, 9, 13, '2025-09-10 06:33:14', 'confirmed', NULL, '2025-09-10 11:33:14'),
(12, 10, 13, '2025-09-10 06:41:41', '', NULL, '2025-09-10 11:41:41'),
(14, 11, 14, '2025-09-10 07:35:24', 'confirmed', NULL, '2025-09-10 12:35:24'),
(15, 9, 14, '2025-09-10 07:35:26', 'confirmed', NULL, '2025-09-10 12:35:26'),
(18, 10, 14, '2025-09-10 08:19:23', 'confirmed', 'qrcodes/10_14.png', '2025-09-10 13:19:23'),
(20, 24, 6, '2025-09-13 06:24:27', 'confirmed', NULL, '2025-09-13 11:24:27'),
(21, 16, 6, '2025-09-13 06:24:29', 'confirmed', NULL, '2025-09-13 11:24:29'),
(22, 15, 6, '2025-09-13 06:24:31', 'confirmed', NULL, '2025-09-13 11:24:31'),
(23, 25, 6, '2025-09-13 11:58:28', 'waitlist', NULL, '2025-09-13 16:58:28');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `setting_id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`setting_id`, `setting_key`, `setting_value`, `description`, `updated_at`) VALUES
(1, 'site_name', 'EventSphere', 'Website Name', '2025-09-09 18:07:03'),
(2, 'site_email', 'admin@eventsphere.com', 'System Email', '2025-09-09 18:07:03'),
(3, 'default_event_capacity', '100', 'Default Event Capacity', '2025-09-09 18:07:03'),
(4, 'certificate_fee', '50.00', 'Default Certificate Fee', '2025-09-09 18:07:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('participant','organizer','admin') NOT NULL DEFAULT 'participant',
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `login_count` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password`, `role`, `status`, `login_count`, `created_at`, `updated_at`) VALUES
(2, 'organizer@college.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'organizer', 'inactive', 0, '2025-09-09 18:07:02', '2025-09-12 22:55:59'),
(4, '', '$2y$10$uDUuXvt6zKg88Z.fwzIQTeYcCuYyKYrRMj9b.Px2okEnyMpYZjszi', '', 'inactive', 0, '2025-09-09 22:36:30', '2025-09-12 22:55:59'),
(5, 'ayeshabideen9@gmail.com', '$2y$10$Qeml3WfSKqG3gfA2DSCWt.mTktlSUss1s5oExCCPsOAhdI4sf2pd2', 'organizer', 'inactive', 0, '2025-09-09 22:36:51', '2025-09-12 22:55:59'),
(6, 'muhibkhan2299@gmail.com', '$2y$10$HPdAX9YOm44azA5aNCm9gen1M3tif8SK2hj2U3vgfmHiQHb3NSr..', 'participant', 'active', 6, '2025-09-09 22:44:55', '2025-09-13 11:53:23'),
(8, 'admin@gmail.com', '$2y$10$FpCMikwfw2KdKmR9Xqea5ukzF5MCrSJ8iyFRDJdCMYhb7T85F2ezy', 'admin', 'inactive', 0, '2025-09-09 22:46:12', '2025-09-12 22:55:59'),
(9, 'aneesha123@gmail.com', '$2y$10$kLOUMod5jM93a1HgqaggE.V9AV1YdUBwhO/aPu.7WLiUM.SPkNLve', 'organizer', 'inactive', 0, '2025-09-09 22:46:44', '2025-09-12 22:55:59'),
(11, 'aneesha@gmail.com', '$2y$10$1QRWWh0goR96Tsvl4UZSYO6Dbzcml51GUeHSOTGp44Ygj8olOlYcS', 'organizer', 'inactive', 0, '2025-09-09 22:47:21', '2025-09-12 22:55:59'),
(13, 'ali@gmail.com', '$2y$10$clZ4EiIqcQybj6ZLP2QI..jTFtdpm4B2eIvKxdSu4AgxT5Du1ARPK', 'participant', 'inactive', 0, '2025-09-10 05:49:33', '2025-09-12 22:55:59'),
(14, 'zz@gmail.com', '$2y$10$2/dqgmADv26vYiZO3ZMQf.7xDYrOO2dQPei9LBO3aUh.Q6LuzFoYm', 'organizer', 'inactive', 0, '2025-09-10 07:34:15', '2025-09-12 22:55:59'),
(15, 'fareeha@gmail.com', '$2y$10$VTvLJI.RA0.95Fm2A6/hgOfAdSoGKJCs5mMmZ8Z06nkOisO85X/Sa', 'participant', 'inactive', 0, '2025-09-12 20:55:59', '2025-09-12 22:55:59'),
(18, 'abdullah@gmail.com', '$2y$10$FsUEru9PdFNnuA1Jfk2m8OCvwWYsk9OBOwZqz8MSSjgljEfray/Wa', 'participant', 'active', 0, '2025-09-12 21:08:06', '2025-09-13 11:44:59'),
(19, 'abdullah1111@gmail.com', '$2y$10$yevicLXeeZPkxcNxSO2A../ffEwWmq5.BgMBLIIkWpr8XbLd58U16', 'organizer', 'inactive', 0, '2025-09-12 21:18:06', '2025-09-12 23:10:05'),
(20, 'ayeshabideen99@gmail.com', '$2y$10$Uk/D5yqN.JoDfWZVUKAajuXqH.67dIv/FeoOEDF2sXN0rzghnFV1i', 'organizer', 'inactive', 0, '2025-09-12 21:19:58', '2025-09-12 22:55:59'),
(23, 'allli@gmail.com', '$2y$10$H.Ehg8txpahSPNRWxBgKgekb0ncSMqGZk4HJIbSC14SZ50qN4ccnW', 'organizer', 'active', 0, '2025-09-12 22:57:42', '2025-09-13 11:44:23'),
(25, 'muan2299@gmail.com', '$2y$10$pgkZgAZyO4RocqpsuxGR7e6weqP7ttYKMZtojYWHiym8/PGsEp9B2', 'participant', 'active', 0, '2025-09-13 05:38:31', '2025-09-13 05:38:31');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `detail_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `enrollment_no` varchar(50) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`detail_id`, `user_id`, `full_name`, `mobile`, `department`, `enrollment_no`, `profile_image`) VALUES
(2, 2, 'John Organizer', NULL, 'Computer Science', 'ORG001', NULL),
(4, 4, '', '', '', '', NULL),
(5, 5, 'Ayesha Abideen', '03198423524', 'nahi bata rahi', '123', NULL),
(6, 6, 'Muhib Hussain', '000', 'xyz', '000', NULL),
(7, 8, 'admin', '00011', 'abc', '000111', NULL),
(8, 9, 'aaa', '000112', 'abc', '0001112165', NULL),
(9, 11, 'aaa', '000112', 'abc', '0001112165', NULL),
(11, 13, 'Ayesha Abideen', '000112', 'xyz', '000', NULL),
(12, 14, 'aaa', '000', 'xyz', '', NULL),
(13, 15, 'fareeha', '03198423524', 'xyz', '01', NULL),
(14, 18, 'Ayesha Abideen', '03198423524', 'xyz', '0001112165', NULL),
(15, 19, 'dasdas', '000', 'nahi bata rahi', '01', NULL),
(16, 20, 'Ayesha Abideen', '03198423524', 'abc', '000', NULL),
(19, 23, 'admin', '000', 'nahi bata rahi', '01', NULL),
(21, 25, 'dasdas', '03198423524', 'xyz\'', '000111', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `marked_by` (`marked_by`);

--
-- Indexes for table `calendar_sync`
--
ALTER TABLE `calendar_sync`
  ADD PRIMARY KEY (`sync_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`certificate_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`),
  ADD KEY `organizer_id` (`organizer_id`),
  ADD KEY `idx_events_date` (`event_date`),
  ADD KEY `idx_events_status` (`status`);

--
-- Indexes for table `event_seating`
--
ALTER TABLE `event_seating`
  ADD PRIMARY KEY (`seating_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `event_share_log`
--
ALTER TABLE `event_share_log`
  ADD PRIMARY KEY (`share_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `event_waitlist`
--
ALTER TABLE `event_waitlist`
  ADD PRIMARY KEY (`waitlist_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD UNIQUE KEY `unique_feedback` (`event_id`,`student_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `idx_feedback_event` (`event_id`);

--
-- Indexes for table `media_gallery`
--
ALTER TABLE `media_gallery`
  ADD PRIMARY KEY (`media_id`),
  ADD KEY `uploaded_by` (`uploaded_by`),
  ADD KEY `idx_media_event` (`event_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`registration_id`),
  ADD UNIQUE KEY `unique_registration` (`event_id`,`student_id`),
  ADD KEY `idx_registrations_event` (`event_id`),
  ADD KEY `idx_registrations_student` (`student_id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`setting_id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_email` (`email`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`detail_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `calendar_sync`
--
ALTER TABLE `calendar_sync`
  MODIFY `sync_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `certificate_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `event_seating`
--
ALTER TABLE `event_seating`
  MODIFY `seating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `event_share_log`
--
ALTER TABLE `event_share_log`
  MODIFY `share_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_waitlist`
--
ALTER TABLE `event_waitlist`
  MODIFY `waitlist_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `media_gallery`
--
ALTER TABLE `media_gallery`
  MODIFY `media_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `registration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `setting_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`),
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `attendance_ibfk_3` FOREIGN KEY (`marked_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `calendar_sync`
--
ALTER TABLE `calendar_sync`
  ADD CONSTRAINT `calendar_sync_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `calendar_sync_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`);

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`),
  ADD CONSTRAINT `certificates_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `event_seating`
--
ALTER TABLE `event_seating`
  ADD CONSTRAINT `event_seating_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `event_share_log`
--
ALTER TABLE `event_share_log`
  ADD CONSTRAINT `event_share_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `event_share_log_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`);

--
-- Constraints for table `event_waitlist`
--
ALTER TABLE `event_waitlist`
  ADD CONSTRAINT `event_waitlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `event_waitlist_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`),
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `media_gallery`
--
ALTER TABLE `media_gallery`
  ADD CONSTRAINT `media_gallery_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`),
  ADD CONSTRAINT `media_gallery_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `password_reset_requests`
--
ALTER TABLE `password_reset_requests`
  ADD CONSTRAINT `password_reset_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`),
  ADD CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `user_details`
--
ALTER TABLE `user_details`
  ADD CONSTRAINT `user_details_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
