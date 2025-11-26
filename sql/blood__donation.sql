-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 07:03 PM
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
-- Database: `blood _donation`
--

-- --------------------------------------------------------

--
-- Table structure for table `donation_detail`
--

CREATE TABLE `donation_detail` (
  `id` int(11) NOT NULL,
  `hospital_name` longtext DEFAULT NULL,
  `personal_id` int(11) DEFAULT NULL,
  `mobile_no` longtext DEFAULT NULL,
  `blood_group` longtext DEFAULT NULL,
  `img` longtext DEFAULT NULL,
  `donated_at_hospital` longtext DEFAULT NULL,
  `donated_date` date DEFAULT NULL,
  `blood_type` longtext DEFAULT NULL,
  `cdate` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donation_detail`
--

INSERT INTO `donation_detail` (`id`, `hospital_name`, `personal_id`, `mobile_no`, `blood_group`, `img`, `donated_at_hospital`, `donated_date`, `blood_type`, `cdate`, `status`) VALUES
(1, 'choudhary', 234, NULL, 'o-', 'total-care-image-3.jpg', 'sector 4', '0000-00-00', 'Spd Donation', '2025-04-19 15:58:41', 'Active'),
(2, 'paras', 235, NULL, 'a+', 'total-care-image-8.jpg', 'sector 4', '0000-00-00', 'Blood Donation', '2025-04-19 15:58:41', 'Active'),
(3, 'madhuban', 236, NULL, 'o+', 'total-care-image-9.jpg', 'sector 4', '0000-00-00', 'Spd Donation', '2025-04-19 15:58:41', 'Active'),
(4, 'court', 237, NULL, 'a-', 'total-care-image-10.jpg', 'sector 4', '0000-00-00', 'Blood Donation', '2025-04-22 16:57:54', 'Deactive'),
(5, 'dsfsdf', 1, NULL, 'O positive (O+)', '../img/1745211500_total-care-image-3.jpg', 'sdfsdf', '2025-04-21', 'blooddonation', '2025-04-21 10:28:20', 'Active'),
(6, 'ddsfsdf', 1, NULL, 'O positive (O+)', '../img/1745211749_sdff.jpg', 'sdfsdf', '2025-04-22', 'spddonation', '2025-04-21 10:32:29', 'Active'),
(7, 'dsfsdf', 1, NULL, 'O positive (O+)', '../img/1745211964_heart.png', 'sdfsdf', '2025-04-21', 'blooddonation', '2025-04-21 10:36:04', 'Active'),
(8, 'sdfsdf', 1, NULL, 'O positive (O+)', '../img/1745212338_total-care-image-3.jpg', 'sdfsdf', '2025-04-21', 'blooddonation', '2025-04-22 16:58:02', 'Deactive'),
(9, 'dsfsdf', 1, NULL, 'O positive (O+)', '../img/1745212377_total-care-image-6-1.jpg', 'sdfsdf', '2025-04-20', 'spddonation', '2025-04-21 10:42:57', 'Active'),
(10, 'ddsfsdf', 1, NULL, 'O positive (O+)', '../img/1745212425_plus.jpg', 'sdfsdf', '2025-04-21', 'blooddonation', '2025-04-21 10:43:45', 'Active'),


-- --------------------------------------------------------

--
-- Table structure for table `personal_detail`
--

CREATE TABLE `personal_detail` (
  `id` int(11) NOT NULL,
  `name` longtext DEFAULT NULL,
  `mobile_no` longtext DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `email_id` longtext DEFAULT NULL,
  `aadharno` longtext DEFAULT NULL,
  `member_id` longtext DEFAULT NULL,
  `image` longtext DEFAULT NULL,
  `bloodgroup` longtext DEFAULT NULL,
  `dob` longtext DEFAULT NULL,
  `cdate` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(50) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personal_detail`
--

INSERT INTO `personal_detail` (`id`, `name`, `mobile_no`, `address`, `email_id`, `aadharno`, `member_id`, `image`, `bloodgroup`, `dob`, `cdate`, `status`) VALUES
(1, 'kishan', '9876543210', 'sdfsdffsf', NULL, '6.59957E+11', '99665656', '../img/1745065845_knee.jpg', 'abc+', '16-02-2025', '2025-04-22 11:24:32', 'Active'),
(2, 'Jitendra Singh  Deora', '7727091214', 'Varda, Badi Road, Udaipur', NULL, '', 'RDJ25JIT1214D', '', 'A positive (A+)', '1/1/1970', '2025-04-22 16:06:22', 'Active'),
(3, 'Ramesh Kumar  Tawad', '9929555776', '1160, Gayriyawas, Udaipur', NULL, '', 'RDF3RAM5776T', '', 'O positive (O+)', '1/1/1970', '2025-04-22 11:24:31', 'Active'),
(4, 'Kaushal  Joshi', '9887074965', 'Chhota Bedla, Tehsil Badgaon, Udaipur', NULL, '', 'RDM24KAU4965J', '', 'B positive (B+)', '1/1/1970', '2025-04-22 11:24:31', 'Active'),
(5, 'Jeetendra Kumar  Derashri', '9983307592', 'A-2 Shalibhadra Nagar, Bedla, Tehsil Badgaon, Udaipur', NULL, '', 'RDA1JEE7592D', '', 'B positive (B+)', '1/1/1970', '2025-04-22 11:24:31', 'Active'),
(6, 'Manish  Teli', '8209597040', 'Village Bujhda, Tehsil Girwa, Udaipur', NULL, '', 'RDA7MAN7040T', '', 'O positive (O+)', '1/1/1970', '2025-04-22 11:24:31', 'Active'),
(7, 'Anil  Joshi', '9166331010', '5/68 RHB, Rajasthan Hospital, H.M.Sec 14, Udaipur', NULL, '', 'RDJ21ANI1010J', '', 'B positive (B+)', '1/1/1970', '2025-04-22 11:24:31', 'Active'),
(8, 'Vijay  Menaria', '6350394202', 'Panerion Ki Madri, Udaipur', NULL, '', 'RDA6VIJ4202M', '', 'B positive (B+)', '1/1/1970', '2025-04-22 11:24:31', 'Active'),
(9, 'Vishnu Kumar  Acharya', '9829262992', 'Aasna Village, Tehsil Mavli, Udaipur', NULL, '', 'RDF4VIS2992A', '', 'A positive (A+)', '1/1/1970', '2025-04-22 11:24:31', 'Active'),
(10, 'Ajay  Vyas', '9001811481', 'Lakshmi Narayan Colony, Ward 4, Village Bujhda, Tehsil Girwa, Udaipur', NULL, '', 'RDJ17AJA1481V', '', 'O negative (O-)', '1/1/1970', '2025-04-22 15:31:39', 'Deactive'),

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login`
--

CREATE TABLE `tbl_login` (
  `id` int(11) NOT NULL,
  `email_id` longtext DEFAULT NULL,
  `password` longtext DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `mobile_no` longtext DEFAULT NULL,
  `status` longtext DEFAULT NULL,
  `cdate` datetime DEFAULT NULL,
  `type_user` longtext DEFAULT NULL,
  `name` longtext DEFAULT NULL,
  `created_by` longtext DEFAULT NULL,
  `updated_by` longtext DEFAULT NULL,
  `updated_date` date DEFAULT NULL,
  `permanent_address` longtext DEFAULT NULL,
  `token` longtext DEFAULT NULL,
  `verified` int(11) DEFAULT NULL,
  `update_verify` datetime DEFAULT NULL,
  `userlogin` int(11) DEFAULT NULL,
  `player_id` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_login`
--

INSERT INTO `tbl_login` (`id`, `email_id`, `password`, `role_id`, `mobile_no`, `status`, `cdate`, `type_user`, `name`, `created_by`, `updated_by`, `updated_date`, `permanent_address`, `token`, `verified`, `update_verify`, `userlogin`, `player_id`) VALUES
(3, 'admin@gmail.com', '21232f297a57a5a743894a0e4a801fc3', 2, '9876543210', 'Active', '2023-01-10 14:37:14', 'Admin', 'Admin', NULL, '3', '2025-03-17', 'Udaipur', '67b9aebea12b85357824', 1, NULL, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pages`
--

CREATE TABLE `tbl_pages` (
  `id` int(11) NOT NULL,
  `page_url` varchar(500) NOT NULL,
  `page_name` varchar(500) NOT NULL,
  `head` varchar(50) NOT NULL,
  `sort` int(11) DEFAULT NULL,
  `icon` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tbl_pages`
--

INSERT INTO `tbl_pages` (`id`, `page_url`, `page_name`, `head`, `sort`, `icon`) VALUES
(4, 'manage_permission', 'Manage Permissions', 'Admin', 2, 'fa-lock'),
(5, 'manage_role', 'Manage Roles', 'Admin', 1, 'fa-tasks'),
(7, 'import_product', 'Import Product', 'Master', 6, 'fa-sort-amount-asc'),
(10, 'donationdetail', 'Donation Detail', 'Admin', 1, 'fa-heartbeat'),
(11, 'manage_users', 'Manage Users', 'Admin', 3, 'fa-users'),
(41, 'missing_data_report', 'Missing Data Report', 'Admin', 3, 'fa-th-list'),
(42, 'addvideo', 'Video List', 'Admin', 3, 'fa-video-camera'),
(43, 'print', 'Qr Code List', 'Admin', 3, 'fa-list'),
(44, 'manage_customer', 'Manage Customer', 'Admin', 3, 'fa-list');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_permission`
--

CREATE TABLE `tbl_permission` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `page_ids` varchar(5000) DEFAULT NULL,
  `cdate` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) NOT NULL,
  `updated_by` varchar(500) DEFAULT NULL,
  `updated_date` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `tbl_permission`
--

INSERT INTO `tbl_permission` (`id`, `role_id`, `page_ids`, `cdate`, `created_by`, `updated_by`, `updated_date`) VALUES
(1, 2, '10,41', '2023-10-30 15:13:17', 1, '3', '2025-04-12 18:04:55');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_role`
--

CREATE TABLE `tbl_role` (
  `id` int(11) NOT NULL,
  `role` varchar(500) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_date` datetime DEFAULT NULL,
  `status` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_role`
--

INSERT INTO `tbl_role` (`id`, `role`, `created_by`, `updated_by`, `updated_date`, `status`) VALUES
(2, 'Admin', 1, 3, '2024-03-27 18:10:54', 'Active'),
(3, 'User', 1, NULL, NULL, 'Active'),
(4, 'Customer', 3, NULL, NULL, 'Active'),
(5, 'laber', 3, NULL, NULL, 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `donation_detail`
--
ALTER TABLE `donation_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_detail`
--
ALTER TABLE `personal_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_login`
--
ALTER TABLE `tbl_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pages`
--
ALTER TABLE `tbl_pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_permission`
--
ALTER TABLE `tbl_permission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_role`
--
ALTER TABLE `tbl_role`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `donation_detail`
--
ALTER TABLE `donation_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `personal_detail`
--
ALTER TABLE `personal_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=261;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
