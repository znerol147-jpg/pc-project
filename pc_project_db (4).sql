-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2026 at 06:32 AM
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
-- Database: `pc_project_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `timestamp`) VALUES
(626, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-01-25 15:43:12'),
(627, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-01-29 19:21:17'),
(628, 2, 'branch_manager', 'User Login', 'User logged in successfully.', '::1', '2026-01-29 19:22:30'),
(629, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-01-29 19:25:56'),
(630, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-01-29 20:39:03'),
(631, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-01-29 20:43:13'),
(632, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 00:38:09'),
(633, 1, 'admin', 'Inventory Archive', 'Archived Item ID: 24 (Xeon)', '::1', '2026-01-30 00:39:02'),
(634, 1, 'admin', 'Inventory Restore', 'Restored Item ID: 24', '::1', '2026-01-30 00:39:03'),
(635, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 42 (qwe)', '::1', '2026-01-30 00:39:31'),
(636, 1, 'admin', 'Inventory Edit', 'Updated Product #24: Supplier', '::1', '2026-01-30 00:40:59'),
(637, 1, 'admin', 'Inventory Archive', 'Archived Item ID: 24 (Xeon)', '::1', '2026-01-30 00:44:41'),
(638, 1, 'admin', 'Inventory Restore', 'Restored Item ID: 24', '::1', '2026-01-30 00:44:44'),
(639, 1, 'admin', 'Inventory Archive', 'Archived Item ID: 43 (wqeq)', '::1', '2026-01-30 00:48:57'),
(640, 1, 'admin', 'Inventory Restore', 'Restored Item ID: 43', '::1', '2026-01-30 00:48:59'),
(641, 1, 'admin', 'Inventory Archive', 'Archived Item ID: 43 (wqeq)', '::1', '2026-01-30 01:00:15'),
(642, 1, 'admin', 'Inventory Restore', 'Restored Item ID: 43', '::1', '2026-01-30 01:00:19'),
(643, 1, 'admin', 'Inventory Add', 'Added New Product: wr', '::1', '2026-01-30 01:00:36'),
(644, 1, 'admin', 'Supplier Archive', 'Archived Supplier: Everline Global Services', '::1', '2026-01-30 01:06:20'),
(645, 1, 'admin', 'Supplier Restore', 'Restored Supplier: Everline Global Services (ID: 8)', '::1', '2026-01-30 01:06:22'),
(646, 1, 'admin', 'Supplier Create', 'Added New Supplier: 234 (ID: 10)', '::1', '2026-01-30 01:07:18'),
(647, 1, 'admin', 'Supplier Hard Delete', 'Permanently Deleted Supplier: 234', '::1', '2026-01-30 01:07:20'),
(648, 1, 'admin', 'Supplier Create', 'Added New Supplier: we123 (ID: 11)', '::1', '2026-01-30 01:07:46'),
(649, 1, 'admin', 'Inventory Add', 'Added New Product: Toshiba P300 HDD', '::1', '2026-01-30 01:08:03'),
(650, 1, 'admin', 'Supplier Hard Delete', 'Permanently Deleted Supplier: we123', '::1', '2026-01-30 01:20:21'),
(651, 1, 'admin', 'Inventory Edit', 'Updated Product #45: Supplier', '::1', '2026-01-30 01:27:37'),
(652, 1, 'admin', 'Build Restored', 'Restored Quotation ID: 30', '::1', '2026-01-30 01:39:07'),
(653, 1, 'admin', 'Build Archived', 'Archived ID: 30', '::1', '2026-01-30 01:39:10'),
(654, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 22', '::1', '2026-01-30 01:39:13'),
(655, 1, 'admin', 'Build Restored', 'Restored Quotation ID: 30', '::1', '2026-01-30 01:41:55'),
(656, 1, 'admin', 'Build Created', 'New Quotation #31', '::1', '2026-01-30 01:42:39'),
(657, 1, 'admin', 'Build Created', 'New Quotation #32', '::1', '2026-01-30 01:42:56'),
(658, 1, 'admin', 'Build Edited', 'Updated Quotation #32', '::1', '2026-01-30 01:43:30'),
(659, 1, 'admin', 'Build Edited', 'Updated Quotation #32', '::1', '2026-01-30 01:43:41'),
(660, 1, 'admin', 'Build Created', 'New Quotation #33', '::1', '2026-01-30 01:44:34'),
(661, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 30', '::1', '2026-01-30 01:45:26'),
(662, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 24', '::1', '2026-01-30 01:45:27'),
(663, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 23', '::1', '2026-01-30 01:45:29'),
(664, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 21', '::1', '2026-01-30 01:45:30'),
(665, 1, 'admin', 'Build Edited', 'Updated Quotation #33', '::1', '2026-01-30 01:46:16'),
(666, 1, 'admin', 'Status Update', 'Updated Build #31 to Completed', '::1', '2026-01-30 01:46:20'),
(667, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 31', '::1', '2026-01-30 01:46:22'),
(668, 1, 'admin', 'Build Created', 'New Quotation #34', '::1', '2026-01-30 01:49:02'),
(669, 1, 'admin', 'Build Edited', 'Updated Quotation #34', '::1', '2026-01-30 01:49:10'),
(670, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 34', '::1', '2026-01-30 01:49:32'),
(671, 1, 'admin', 'Order Archive', 'Archived Order #27', '::1', '2026-01-30 02:05:26'),
(672, 1, 'admin', 'Order Restore', 'Restored Order #27', '::1', '2026-01-30 02:05:28'),
(673, 1, 'admin', 'Order Create', 'New Order #30: wqeq (Qty: 2)', '::1', '2026-01-30 02:05:43'),
(674, 1, 'admin', 'Stock Added', 'Restocked wqeq (+ 2) from Order #30', '::1', '2026-01-30 02:05:43'),
(675, 1, 'admin', 'Order Voided', 'Voided Order #30: wqeq (Stock Removed: 2)', '::1', '2026-01-30 02:06:05'),
(676, 1, 'admin', 'Order Create', 'New Order #31: wqeq (Qty: 2)', '::1', '2026-01-30 02:06:13'),
(677, 1, 'admin', 'Stock Added', 'Restocked Toshiba P300 HDD (+ 11) from Order #26', '::1', '2026-01-30 02:06:25'),
(678, 1, 'admin', 'Order Status', 'Order #26 changed to Delivered', '::1', '2026-01-30 02:06:25'),
(679, 1, 'admin', 'Stock Added', 'Restocked LOGITECH K120 USB keyboard (+ 10) from Order #27', '::1', '2026-01-30 02:07:00'),
(680, 1, 'admin', 'Order Status', 'Order #27 changed to Delivered', '::1', '2026-01-30 02:07:00'),
(681, 1, 'admin', 'Order Voided', 'Voided Order #27: LOGITECH K120 USB keyboard (Stock Removed: 10)', '::1', '2026-01-30 02:07:12'),
(682, 1, 'admin', 'Order Voided', 'Voided Order #26: Toshiba P300 HDD (Stock Removed: 11)', '::1', '2026-01-30 02:07:13'),
(683, 1, 'admin', 'Order Voided', 'Voided Order #24: Solid-State Drives (SSDs) (Stock Removed: 3)', '::1', '2026-01-30 02:07:15'),
(684, 1, 'admin', 'Order Voided', 'Voided Order #23: Xeon (Stock Removed: 3)', '::1', '2026-01-30 02:07:16'),
(685, 1, 'admin', 'Order Voided', 'Voided Order #22: CPU cooler EX6000 (Stock Removed: 2)', '::1', '2026-01-30 02:07:17'),
(686, 1, 'admin', 'Order Create', 'New Order #32: Toshiba P300 HDD (Qty: 4)', '::1', '2026-01-30 02:08:10'),
(687, 1, 'admin', 'Stock Added', 'Restocked Toshiba P300 HDD (+ 4) from Order #32', '::1', '2026-01-30 02:08:15'),
(688, 1, 'admin', 'Order Status', 'Order #32 changed to Delivered', '::1', '2026-01-30 02:08:15'),
(689, 1, 'admin', 'Order Voided', 'Voided Order #32: Toshiba P300 HDD (Stock Removed: 4)', '::1', '2026-01-30 02:09:05'),
(690, 1, 'admin', 'Order Create', 'New Order #33: Toshiba P300 HDD (Qty: 4)', '::1', '2026-01-30 02:12:29'),
(691, 1, 'admin', 'Stock Added', 'Restocked Toshiba P300 HDD (+ 4) from Order #33', '::1', '2026-01-30 02:12:39'),
(692, 1, 'admin', 'Order Status', 'Order #33 changed to Delivered', '::1', '2026-01-30 02:12:39'),
(693, 1, 'admin', 'Supplier Archive', 'Archived Supplier: Everline Global Services', '::1', '2026-01-30 02:13:05'),
(694, 1, 'admin', 'Supplier Restore', 'Restored Supplier: Everline Global Services (ID: 8)', '::1', '2026-01-30 02:13:07'),
(695, 1, 'admin', 'Supplier Hard Delete', 'Permanently Deleted Supplier: EasyPC Wholesale', '::1', '2026-01-30 02:13:28'),
(696, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130021655-533', '::1', '2026-01-30 02:16:55'),
(697, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130021710-138', '::1', '2026-01-30 02:17:10'),
(698, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130021758-776', '::1', '2026-01-30 02:17:58'),
(699, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130022216-253', '::1', '2026-01-30 02:22:16'),
(700, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130022411-488', '::1', '2026-01-30 02:24:11'),
(701, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130022428-202', '::1', '2026-01-30 02:24:28'),
(702, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130022608-505', '::1', '2026-01-30 02:26:08'),
(703, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130023008-153', '::1', '2026-01-30 02:30:08'),
(704, 1, 'admin', 'Order Archive', 'Archived Order #33', '::1', '2026-01-30 02:30:19'),
(705, 1, 'admin', 'Order Restore', 'Restored Order #33', '::1', '2026-01-30 02:30:20'),
(706, 1, 'admin', 'Order Create', 'New Order #34: wqeq (Qty: 3)', '::1', '2026-01-30 02:30:29'),
(707, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130023130-157', '::1', '2026-01-30 02:31:30'),
(708, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130023431-239', '::1', '2026-01-30 02:34:31'),
(709, 1, 'admin', 'Sale Voided', 'Voided Sale #91 (Toshiba P300 HDD)', '::1', '2026-01-30 02:34:45'),
(710, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130023456-873', '::1', '2026-01-30 02:34:56'),
(711, 1, 'admin', 'Sale Voided', 'Voided Sale #90 (wqeq)', '::1', '2026-01-30 02:35:11'),
(712, 1, 'admin', 'Sale Voided', 'Voided Sale #89 (Toshiba P300 HDD)', '::1', '2026-01-30 02:35:13'),
(717, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 02:37:03'),
(718, 6, 'Sales_associate', 'Logout', 'Success', '::1', '2026-01-30 02:37:20'),
(719, 5, 'cashier1', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 02:37:26'),
(720, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-01-30 02:37:29'),
(721, 1, 'admin', 'User Edit', 'Updated User ID: 3', '::1', '2026-01-30 02:43:39'),
(722, 1, 'admin', 'User Edit', 'Updated User ID: 3', '::1', '2026-01-30 02:43:51'),
(723, 3, 'sales', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 02:44:00'),
(724, 1, 'admin', 'Status Update', 'Updated Build #33 to Completed', '::1', '2026-01-30 02:48:31'),
(725, 1, 'admin', 'Sale Voided', 'Voided Sale #92 (Xeon)', '::1', '2026-01-30 02:48:49'),
(726, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 33', '::1', '2026-01-30 02:48:52'),
(727, 3, 'Sales Associate', 'Logout', 'Success', '::1', '2026-01-30 02:52:21'),
(728, 1, 'admin', 'User Edit', 'Updated User ID: 2', '::1', '2026-01-30 02:57:14'),
(729, 1, 'admin', 'User Edit', 'Updated User ID: 2', '::1', '2026-01-30 02:57:33'),
(730, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 02:57:43'),
(731, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-01-30 02:57:54'),
(732, 1, 'admin', 'User Edit', 'Updated User ID: 5', '::1', '2026-01-30 02:58:24'),
(733, 5, 'cashier', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 03:08:58'),
(734, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-01-30 03:11:21'),
(735, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 03:11:26'),
(736, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-01-30 03:11:44'),
(737, 3, 'sales', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 03:11:56'),
(738, 3, 'Sales Associate', 'Logout', 'Success', '::1', '2026-01-30 03:12:45'),
(739, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 03:12:55'),
(740, 6, 'Sales_associate', 'Logout', 'Success', '::1', '2026-01-30 03:12:59'),
(741, 3, 'sales', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 03:13:31'),
(742, 3, 'Sales Associate', 'Logout', 'Success', '::1', '2026-01-30 03:15:10'),
(743, 5, 'cashier', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 03:15:17'),
(744, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-01-30 03:27:46'),
(745, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130032806-863', '::1', '2026-01-30 03:28:06'),
(746, 1, 'admin', 'Sale Voided', 'Voided Sale #93 (Toshiba P300 HDD)', '::1', '2026-01-30 03:28:12'),
(747, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130034729-104', '::1', '2026-01-30 03:47:29'),
(748, 1, 'admin', 'Sale Voided', 'Voided Sale #94 (Toshiba P300 HDD)', '::1', '2026-01-30 03:47:33'),
(749, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130034805-312', '::1', '2026-01-30 03:48:05'),
(750, 1, 'admin', 'Sale Voided', 'Voided Sale #95 (Toshiba P300 HDD)', '::1', '2026-01-30 03:48:33'),
(751, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130035114-275', '::1', '2026-01-30 03:51:14'),
(752, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 04:38:40'),
(753, 6, 'Sales_associate', 'Logout', 'Success', '::1', '2026-01-30 04:38:54'),
(756, 3, 'sales', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 04:51:33'),
(757, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 05:40:15'),
(758, 1, 'admin', 'User Edit', 'Updated User ID: 7', '::1', '2026-01-30 05:51:16'),
(759, 1, 'admin', 'User Edit', 'Updated User ID: 7', '::1', '2026-01-30 05:54:00'),
(760, 1, 'admin', 'Logout', 'Success', '::1', '2026-01-30 05:59:51'),
(761, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 05:59:56'),
(762, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130061347-514', '::1', '2026-01-30 06:13:47'),
(763, 1, 'admin', 'Sale Voided', 'Voided Sale #97', '::1', '2026-01-30 06:17:07'),
(764, 1, 'admin', 'Sale Voided', 'Voided Sale #96', '::1', '2026-01-30 06:17:10'),
(765, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130061748-962', '::1', '2026-01-30 06:17:48'),
(766, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130062254-579', '::1', '2026-01-30 06:22:54'),
(767, 1, 'admin', 'Sale Voided', 'Voided Sale #99', '::1', '2026-01-30 06:23:05'),
(768, 1, 'admin', 'Sale Voided', 'Voided Sale #98', '::1', '2026-01-30 06:23:07'),
(769, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260130062315-296', '::1', '2026-01-30 06:23:15'),
(770, 1, 'admin', 'Sale Voided', 'Voided Sale #100', '::1', '2026-01-30 06:23:29'),
(771, 1, 'admin', 'System Reset', 'Factory Reset Sales Data', '::1', '2026-01-30 06:23:50'),
(772, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 45 (Toshiba P300 HDD)', '::1', '2026-01-30 06:24:06'),
(773, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 44 (wr)', '::1', '2026-01-30 06:24:07'),
(774, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 43 (wqeq)', '::1', '2026-01-30 06:24:09'),
(775, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 24 (Xeon)', '::1', '2026-01-30 06:24:10'),
(776, 1, 'admin', 'Logout', 'Success', '::1', '2026-01-30 06:26:02'),
(778, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-01-30 06:35:54'),
(779, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-01 12:26:00'),
(780, 1, 'admin', 'Inventory Add', 'Added New Product: qwee', '::1', '2026-02-01 12:26:30'),
(781, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 46 (qwee)', '::1', '2026-02-01 12:39:21'),
(782, 1, 'admin', 'Inventory Add', 'Added New Product: qwe', '::1', '2026-02-01 12:39:54'),
(783, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 47 (qwe)', '::1', '2026-02-01 12:40:00'),
(784, 1, 'admin', 'Inventory Add', 'Added New Product: qwe', '::1', '2026-02-01 12:47:41'),
(785, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 48 (qwe)', '::1', '2026-02-01 12:47:56'),
(786, 1, 'admin', 'Inventory Add', 'Added New Product: qwe', '::1', '2026-02-01 12:51:33'),
(787, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 49 (qwe)', '::1', '2026-02-01 12:51:35'),
(788, 1, 'admin', 'Inventory Add', 'Added New Product: qwe', '::1', '2026-02-01 12:55:36'),
(789, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 50 (qwe)', '::1', '2026-02-01 12:56:00'),
(790, 1, 'admin', 'Inventory Add', 'Added New Product: qwe', '::1', '2026-02-01 12:56:23'),
(791, 1, 'admin', 'Inventory Add', 'Added New Product: Maintenance', '::1', '2026-02-01 14:04:17'),
(792, 1, 'admin', 'Inventory Edit', 'Updated Product #52: Price', '::1', '2026-02-01 14:04:26'),
(793, 1, 'admin', 'Inventory Add', 'Added New Product: deep', '::1', '2026-02-01 14:14:33'),
(794, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 52 (Maintenance)', '::1', '2026-02-01 14:14:37'),
(795, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 53 (deep)', '::1', '2026-02-01 14:15:52'),
(796, 1, 'admin', 'Inventory Add', 'Added New Product: clean', '::1', '2026-02-01 14:29:39'),
(797, 1, 'admin', 'Build Created', 'New Quotation #1', '::1', '2026-02-01 14:29:59'),
(798, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 1', '::1', '2026-02-01 14:31:15'),
(799, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 54 (clean)', '::1', '2026-02-01 14:31:19'),
(800, 1, 'admin', 'Inventory Add', 'Added New Product: qwe', '::1', '2026-02-01 14:32:27'),
(801, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 55 (qwe)', '::1', '2026-02-01 14:32:55'),
(802, 1, 'admin', 'Inventory Add', 'Added New Product: clean', '::1', '2026-02-01 14:33:05'),
(803, 1, 'admin', 'Build Created', 'New Quotation #2', '::1', '2026-02-01 14:34:26'),
(804, 1, 'admin', 'Build Edited', 'Updated Quotation #2', '::1', '2026-02-01 14:34:50'),
(805, 1, 'admin', 'Build Edited', 'Updated Quotation #2', '::1', '2026-02-01 14:38:54'),
(806, 1, 'admin', 'Order Create', 'New Order #1: qwe (Qty: 2)', '::1', '2026-02-01 14:39:57'),
(807, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 2', '::1', '2026-02-01 14:40:03'),
(808, 1, 'admin', 'Build Created', 'New Quotation #3', '::1', '2026-02-01 14:41:33'),
(809, 1, 'admin', 'Status Update', 'Updated Build #3 to Completed', '::1', '2026-02-01 14:41:36'),
(810, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 3', '::1', '2026-02-01 14:41:44'),
(811, 1, 'admin', 'Build Created', 'New Quotation #4', '::1', '2026-02-01 14:45:23'),
(812, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 4', '::1', '2026-02-01 14:48:32'),
(813, 1, 'admin', 'Build Created', 'New Quotation #5', '::1', '2026-02-01 14:48:56'),
(814, 1, 'admin', 'Status Update', 'Updated Build #5 to Completed', '::1', '2026-02-01 15:01:43'),
(815, 1, 'admin', 'Sale Voided', 'Voided Sale #1', '::1', '2026-02-01 15:02:51'),
(816, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 5', '::1', '2026-02-01 15:02:55'),
(817, 1, 'admin', 'Build Created', 'New Quotation #6', '::1', '2026-02-01 15:03:05'),
(818, 1, 'admin', 'Status Update', 'Updated QUOTATION #6 to Completed', '::1', '2026-02-01 15:03:07'),
(819, 1, 'admin', 'Sale Voided', 'Voided Sale #2', '::1', '2026-02-01 15:17:40'),
(820, 1, 'admin', 'Build Deleted', 'Permanently Deleted ID: 6', '::1', '2026-02-01 15:17:47'),
(821, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260201151805-589', '::1', '2026-02-01 15:18:05'),
(822, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-01 15:28:58'),
(823, 1, 'admin', 'Logout', 'Success', '::1', '2026-02-01 16:30:16'),
(824, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-01 16:30:21'),
(825, 1, 'admin', 'Sale Recorded', 'Sale (Cash): TXN-20260201163056-702', '::1', '2026-02-01 16:30:56'),
(826, 1, 'admin', 'User Edit', 'Updated User ID: 1', '::1', '2026-02-01 16:35:11'),
(827, 1, 'admin', 'User Edit', 'Updated User ID: 1', '::1', '2026-02-01 16:35:38'),
(828, 1, 'admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 56 (clean)', '::1', '2026-02-01 21:43:20'),
(829, 1, 'admin', 'Inventory Add', 'Added New Product: Maintenance', '::1', '2026-02-01 21:43:39'),
(830, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 04:57:30'),
(831, 1, 'Admin', 'Build Created', 'New Quotation #7', '::1', '2026-02-03 05:12:30'),
(832, 1, 'Admin', 'Status Update', 'Updated Build #7 to Completed', '::1', '2026-02-03 05:12:33'),
(833, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 7', '::1', '2026-02-03 05:13:05'),
(834, 1, 'Admin', 'Sale Voided', 'Voided Sale #5', '::1', '2026-02-03 05:13:11'),
(835, 1, 'Admin', 'Build Created', 'New Quotation #8', '::1', '2026-02-03 05:13:25'),
(836, 1, 'Admin', 'Status Update', 'Updated Build #8 to Completed', '::1', '2026-02-03 05:13:27'),
(837, 1, 'Admin', 'Build Created', 'New Quotation #9', '::1', '2026-02-03 05:28:32'),
(838, 1, 'Admin', 'Inventory Edit', 'Updated Product #51: Stock', '::1', '2026-02-03 05:29:56'),
(839, 1, 'Admin', 'Sale Recorded', 'Sale (Cheque (Ref: 21541235)): TXN-20260203054719-151', '::1', '2026-02-03 05:47:19'),
(840, 1, 'Admin', 'Sale Voided', 'Voided Sale #7', '::1', '2026-02-03 05:47:43'),
(841, 1, 'Admin', 'Sale Recorded', 'Sale (GCash (Ref: 21541235)): TXN-20260203054756-309', '::1', '2026-02-03 05:47:56'),
(842, 1, 'Admin', 'Sale Voided', 'Voided Sale #8', '::1', '2026-02-03 05:48:02'),
(843, 1, 'Admin', 'Sale Recorded', 'Sale (Bank Transfer (Ref: 21541235)): TXN-20260203054815-713', '::1', '2026-02-03 05:48:15'),
(844, 1, 'Admin', 'Sale Recorded', 'Sale (Bank Transfer (Ref: 3263126)): TXN-20260203054845-384', '::1', '2026-02-03 05:48:45'),
(845, 1, 'Admin', 'Sale Voided', 'Voided Sale #10', '::1', '2026-02-03 05:48:57'),
(846, 1, 'Admin', 'Sale Voided', 'Voided Sale #9', '::1', '2026-02-03 05:48:59'),
(847, 1, 'Admin', 'Sale Recorded', 'Sale (Bank Transfer (Ref: 136156)): TXN-20260203055015-440', '::1', '2026-02-03 05:50:15'),
(848, 1, 'Admin', 'Sale Recorded', 'Sale (GCash (Ref: 458345)): TXN-20260203055329-358', '::1', '2026-02-03 05:53:29'),
(849, 1, 'Admin', 'Sale Voided', 'Voided Sale #12', '::1', '2026-02-03 05:56:54'),
(850, 1, 'Admin', 'Sale Voided', 'Voided Sale #11', '::1', '2026-02-03 05:56:55'),
(851, 1, 'Admin', 'Sale Recorded', 'Sale (Bank Transfer (Ref: 1236112)): TXN-20260203055706-277', '::1', '2026-02-03 05:57:06'),
(852, 1, 'Admin', 'Sale Voided', 'Voided Sale #13', '::1', '2026-02-03 05:57:18'),
(853, 1, 'Admin', 'Sale Recorded', 'Sale (Bank Transfer (Ref: 3474352345235)): TXN-20260203055729-130', '::1', '2026-02-03 05:57:29'),
(854, 1, 'Admin', 'Sale Voided', 'Voided Sale #14', '::1', '2026-02-03 05:57:33'),
(855, 1, 'Admin', 'Sale Recorded', 'Sale (Bank Transfer (Ref: 3474352345235)): TXN-20260203055752-341', '::1', '2026-02-03 05:57:52'),
(856, 1, 'Admin', 'Sale Recorded', 'Sale (GCash (Ref: 31262314123)): TXN-20260203060010-483', '::1', '2026-02-03 06:00:10'),
(857, 1, 'Admin', 'Inventory Add', 'Added New Product: www', '::1', '2026-02-03 06:08:31'),
(858, 1, 'Admin', 'Build Edited', 'Updated Quotation #9', '::1', '2026-02-03 06:08:50'),
(859, 1, 'Admin', 'Status Update', 'Updated Build #9 to Completed', '::1', '2026-02-03 06:08:55'),
(860, 1, 'Admin', 'Sale Voided', 'Voided Sale #18', '::1', '2026-02-03 06:18:32'),
(861, 1, 'Admin', 'Sale Voided', 'Voided Sale #19', '::1', '2026-02-03 06:18:34'),
(862, 1, 'Admin', 'Sale Recorded', 'Sale (GCash (Ref: 3262345)): TXN-20260203061848-758', '::1', '2026-02-03 06:18:48'),
(863, 1, 'Admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 58 (www)', '::1', '2026-02-03 06:28:45'),
(864, 1, 'Admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 51 (qwe)', '::1', '2026-02-03 06:28:46'),
(865, 1, 'Admin', 'Sale Voided', 'Voided Sale #20', '::1', '2026-02-03 06:28:50'),
(866, 1, 'Admin', 'Sale Voided', 'Voided Sale #16', '::1', '2026-02-03 06:28:51'),
(867, 1, 'Admin', 'Sale Voided', 'Voided Sale #17', '::1', '2026-02-03 06:28:53'),
(868, 1, 'Admin', 'Sale Voided', 'Voided Sale #15', '::1', '2026-02-03 06:28:54'),
(869, 1, 'Admin', 'Sale Voided', 'Voided Sale #6', '::1', '2026-02-03 06:28:55'),
(870, 1, 'Admin', 'Sale Voided', 'Voided Sale #4', '::1', '2026-02-03 06:28:57'),
(871, 1, 'Admin', 'Sale Voided', 'Voided Sale #3', '::1', '2026-02-03 06:28:58'),
(872, 1, 'Admin', 'Inventory Add', 'Added New Product: q1', '::1', '2026-02-03 06:29:30'),
(873, 1, 'Admin', 'Sale Recorded', 'Sale (GCash (Ref: 1231235345)): TXN-20260203063157-470', '::1', '2026-02-03 06:31:57'),
(874, 1, 'Admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 59 (q1)', '::1', '2026-02-03 06:36:19'),
(875, 1, 'Admin', 'Inventory Add', 'Added New Product: 1231234', '::1', '2026-02-03 06:36:35'),
(876, 1, 'Admin', 'Sale Voided', 'Voided Sale #21', '::1', '2026-02-03 06:36:40'),
(877, 1, 'Admin', 'Sale Recorded', 'Sale (GCash (Ref: 15345435)): TXN-20260203063650-550', '::1', '2026-02-03 06:36:50'),
(878, 1, 'Admin', 'Sale Voided', 'Voided Sale #22', '::1', '2026-02-03 06:42:00'),
(879, 1, 'Admin', 'Sale Recorded', 'Sale (Cash): TXN-20260203064407-115', '::1', '2026-02-03 06:44:07'),
(880, 1, 'Admin', 'Sale Recorded', 'Sale (Cash): TXN-20260203064437-356', '::1', '2026-02-03 06:44:37'),
(881, 1, 'Admin', 'Sale Voided', 'Voided Sale #24', '::1', '2026-02-03 06:44:41'),
(882, 1, 'Admin', 'Sale Voided', 'Voided Sale #23', '::1', '2026-02-03 06:44:43'),
(883, 1, 'Admin', 'Sale Recorded', 'Sale (Cash): TXN-20260203064549-454', '::1', '2026-02-03 06:45:49'),
(884, 1, 'Admin', 'Sale Voided', 'Voided Sale #25', '::1', '2026-02-03 06:45:54'),
(885, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 9', '::1', '2026-02-03 06:54:36'),
(886, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 8', '::1', '2026-02-03 06:54:38'),
(887, 1, 'Admin', 'Sale Recorded', 'Sale (Cash): TXN-20260203070524-806', '::1', '2026-02-03 07:05:24'),
(888, 1, 'Admin', 'Sale Recorded', 'Sale (Bank Transfer (Ref: 123123)): TXN-20260203070826-279', '::1', '2026-02-03 07:08:26'),
(889, 1, 'Admin', 'Inventory Edit', 'Updated Product #60: Stock', '::1', '2026-02-03 07:12:05'),
(890, 1, 'Admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 60 (1231234)', '::1', '2026-02-03 07:18:34'),
(891, 1, 'Admin', 'Inventory Add', 'Added New Product: 3333', '::1', '2026-02-03 07:19:22'),
(892, 1, 'Admin', 'Sale Recorded', 'Sale (GCash (Ref: 234523)): TXN-20260203071947-460', '::1', '2026-02-03 07:19:47'),
(893, 1, 'Admin', 'Inventory Add', 'Added New Product: 2222', '::1', '2026-02-03 07:20:53'),
(894, 1, 'Admin', 'Build Created', 'New Quotation #10', '::1', '2026-02-03 07:21:36'),
(895, 1, 'Admin', 'Status Update', 'Updated Build #10 to Completed', '::1', '2026-02-03 07:22:12'),
(896, 1, 'Admin', 'Sale Recorded', 'Sale (Cash): TXN-20260203072328-648', '::1', '2026-02-03 07:23:28'),
(897, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 10', '::1', '2026-02-03 07:24:08'),
(898, 1, 'Admin', 'Build Created', 'New Quotation #11', '::1', '2026-02-03 07:48:15'),
(899, 1, 'Admin', 'Status Update', 'Updated Build #11 to Completed', '::1', '2026-02-03 07:48:18'),
(900, 1, 'Admin', 'Sale Voided', 'Voided Sale #32', '::1', '2026-02-03 08:13:04'),
(901, 1, 'Admin', 'Sale Voided', 'Voided Sale #33', '::1', '2026-02-03 08:13:08'),
(902, 1, 'Admin', 'Sale Voided', 'Voided Sale #31', '::1', '2026-02-03 08:13:11'),
(903, 1, 'Admin', 'Sale Voided', 'Voided Sale #29', '::1', '2026-02-03 08:13:18'),
(904, 1, 'Admin', 'Sale Voided', 'Voided Sale #30', '::1', '2026-02-03 08:13:21'),
(905, 1, 'Admin', 'Sale Voided', 'Voided Sale #28', '::1', '2026-02-03 08:13:24'),
(906, 1, 'Admin', 'Sale Voided', 'Voided Sale #27', '::1', '2026-02-03 08:13:26'),
(907, 1, 'Admin', 'Sale Voided', 'Voided Sale #26', '::1', '2026-02-03 08:13:29'),
(908, 1, 'Admin', 'Inventory Add', 'Added New Product: ABUS RGB', '::1', '2026-02-03 08:30:27'),
(909, 1, 'Admin', 'Build Created', 'New Quotation #12', '::1', '2026-02-03 08:33:29'),
(910, 1, 'Admin', 'Balance Paid', 'Paid ₱5 on Build #12', '::1', '2026-02-03 08:43:10'),
(911, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 11', '::1', '2026-02-03 08:43:34'),
(912, 1, 'Admin', 'Build Archived', 'Archived ID: 12', '::1', '2026-02-03 08:45:26'),
(913, 1, 'Admin', 'Build Restored', 'Restored Quotation ID: 12', '::1', '2026-02-03 08:45:29'),
(914, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 12', '::1', '2026-02-03 08:50:44'),
(915, 1, 'Admin', 'Build Created', 'New Quotation #13', '::1', '2026-02-03 08:51:09'),
(916, 1, 'Admin', 'Balance Paid', 'Paid ₱8 on Build #13. Status: Paid', '::1', '2026-02-03 09:01:21'),
(917, 1, 'Admin', 'Status Update', 'Completed & Archived Build #13', '::1', '2026-02-03 09:01:26'),
(918, 1, 'Admin', 'Build Restored', 'Restored Quotation ID: 13', '::1', '2026-02-03 09:01:29'),
(919, 1, 'Admin', 'Order Delete', 'Permanently Deleted Order #1', '::1', '2026-02-03 09:03:09'),
(920, 1, 'Admin', 'Order Delete', 'Permanently Deleted Order #1', '::1', '2026-02-03 09:03:09'),
(921, 1, 'Admin', 'Order Delete', 'Permanently Deleted Order #1', '::1', '2026-02-03 09:03:09'),
(922, 1, 'Admin', 'Order Delete', 'Permanently Deleted Order #1', '::1', '2026-02-03 09:03:09'),
(923, 1, 'Admin', 'Order Create', 'New Order #2: ABUS RGB (Qty: 5)', '::1', '2026-02-03 09:03:36'),
(924, 1, 'Admin', 'Stock Added', 'Restocked ABUS RGB (+ 5) from Order #2', '::1', '2026-02-03 09:03:48'),
(925, 1, 'Admin', 'Order Status', 'Order #2 changed to Delivered', '::1', '2026-02-03 09:03:48'),
(926, 1, 'Admin', 'Order Create', 'New Order #3: 3333 (Qty: 2)', '::1', '2026-02-03 09:04:56'),
(927, 1, 'Admin', 'Stock Added', 'Restocked 3333 (+ 2) from Order #3', '::1', '2026-02-03 09:05:20'),
(928, 1, 'Admin', 'Order Status', 'Order #3 changed to Delivered', '::1', '2026-02-03 09:05:20'),
(929, 1, 'Admin', 'Build Archived', 'Archived ID: 13', '::1', '2026-02-03 09:06:30'),
(930, 1, 'Admin', 'Build Restored', 'Restored Quotation ID: 13', '::1', '2026-02-03 09:06:36'),
(931, 1, 'Admin', 'Order Voided', 'Voided Order #3: 3333 (Stock Removed: 2)', '::1', '2026-02-03 09:29:17'),
(932, 1, 'Admin', 'Order Voided', 'Voided Order #2: ABUS RGB (Stock Removed: 5)', '::1', '2026-02-03 09:29:18'),
(933, 1, 'Admin', 'Order Create', 'New Order #4: ABUS RGB (Qty: 3)', '::1', '2026-02-03 09:31:19'),
(934, 1, 'Admin', 'Sale Recorded', 'Sale (Bank Transfer (Ref: wetew)): TXN-20260203093327-981', '::1', '2026-02-03 09:33:27'),
(935, 1, 'Admin', 'Build Created', 'New Quotation #14', '::1', '2026-02-03 09:34:55'),
(936, 1, 'Admin', 'Balance Paid', 'Paid ₱117 on Build #14. Status: Paid', '::1', '2026-02-03 09:35:05'),
(937, 1, 'Admin', 'Status Update', 'Completed & Archived Build #14', '::1', '2026-02-03 09:35:15'),
(938, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 09:35:57'),
(939, 1, 'Admin', 'Stock Added', 'Received & Archived Order #4', '::1', '2026-02-03 09:38:22'),
(940, 1, 'Admin', 'Order Status', 'Order #4 changed to Delivered', '::1', '2026-02-03 09:38:22'),
(941, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 13', '::1', '2026-02-03 16:21:04'),
(942, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 14', '::1', '2026-02-03 16:21:07'),
(943, 1, 'Admin', 'Sale Voided', 'Voided Sale #36', '::1', '2026-02-03 16:21:11'),
(944, 1, 'Admin', 'Sale Voided', 'Voided Sale #37', '::1', '2026-02-03 16:21:14'),
(945, 1, 'Admin', 'Sale Voided', 'Voided Sale #34', '::1', '2026-02-03 16:21:26'),
(946, 1, 'Admin', 'Build Created', 'New Quotation #15', '::1', '2026-02-03 16:27:02'),
(947, 1, 'Admin', 'Balance Paid', 'Paid ₱17 on Build #15. Status: Paid', '::1', '2026-02-03 16:27:10'),
(948, 1, 'Admin', 'Status Update', 'Completed & Archived Build #15', '::1', '2026-02-03 16:27:15'),
(949, 1, 'Admin', 'Sale Voided', 'Voided Sale #38', '::1', '2026-02-03 16:29:29'),
(950, 1, 'Admin', 'Sale Voided', 'Voided Sale #39', '::1', '2026-02-03 16:29:32'),
(951, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 15', '::1', '2026-02-03 16:29:43'),
(952, 1, 'Admin', 'Build Created', 'New Quotation #16', '::1', '2026-02-03 16:31:58'),
(953, 1, 'Admin', 'Status Update', 'Completed & Archived Build #16', '::1', '2026-02-03 16:32:04'),
(954, 1, 'Admin', 'Build Created', 'New Quotation #17', '::1', '2026-02-03 16:34:18'),
(955, 1, 'Admin', 'Status Update', 'Completed & Archived Build #17', '::1', '2026-02-03 16:34:22'),
(956, 1, 'Admin', 'Sale Voided', 'Voided Sale #41', '::1', '2026-02-03 16:40:49'),
(957, 1, 'Admin', 'Build Created', 'New Quotation #18', '::1', '2026-02-03 16:41:53'),
(958, 1, 'Admin', 'Status Update', 'Completed & Archived Build #18', '::1', '2026-02-03 16:41:55'),
(959, 1, 'Admin', 'Client Archive', 'Archived Client ID: 32', '::1', '2026-02-03 16:45:17'),
(960, 1, 'Admin', 'Client Create', 'Added Client: 123', '::1', '2026-02-03 16:45:37'),
(961, 1, 'Admin', 'Client Archive', 'Archived Client ID: 33', '::1', '2026-02-03 16:45:44'),
(962, 1, 'Admin', 'Client Archive', 'Archived Client ID: 31', '::1', '2026-02-03 16:45:46'),
(963, 1, 'Admin', 'Client Archive', 'Archived Client ID: 30', '::1', '2026-02-03 16:45:48'),
(964, 1, 'Admin', 'Client Archive', 'Archived Client ID: 29', '::1', '2026-02-03 16:45:51'),
(965, 1, 'Admin', 'Sale Voided', 'Voided Sale #43', '::1', '2026-02-03 16:45:57'),
(966, 1, 'Admin', 'Sale Voided', 'Voided Sale #42', '::1', '2026-02-03 16:45:59'),
(967, 1, 'Admin', 'Sale Voided', 'Voided Sale #40', '::1', '2026-02-03 16:46:02'),
(968, 1, 'Admin', 'Sale Voided', 'Voided Sale #35', '::1', '2026-02-03 16:46:05'),
(969, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 18', '::1', '2026-02-03 16:46:10'),
(970, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 17', '::1', '2026-02-03 16:46:11'),
(971, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 16', '::1', '2026-02-03 16:46:12'),
(972, 1, 'Admin', 'Logout', 'Success', '::1', '2026-02-03 16:57:03'),
(973, 5, 'cashier', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 16:57:13'),
(974, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-02-03 16:57:24'),
(975, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 16:58:03'),
(976, 1, 'Admin', 'Build Created', 'New Quotation #19', '::1', '2026-02-03 17:12:38'),
(977, 1, 'Admin', 'Build Deleted', 'Permanently Deleted ID: 19', '::1', '2026-02-03 17:12:41'),
(978, 1, 'Admin', 'Logout', 'Success', '::1', '2026-02-03 17:14:11'),
(979, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 17:14:13'),
(980, 1, 'Admin', 'Sale Recorded', 'Sale (GCash (Ref: 2342341)): TXN-20260203171548-285', '::1', '2026-02-03 17:15:48'),
(981, 1, 'Admin', 'Sale Voided', 'Voided Sale #44', '::1', '2026-02-03 17:19:42'),
(982, 1, 'Admin', 'Sale Recorded', 'Sale (GCash (Ref: 234231)): TXN-20260203172013-660', '::1', '2026-02-03 17:20:13'),
(983, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 17:24:22'),
(984, 2, 'Operation Manager', 'Order Create', 'New Order #5: ABUS RGB (Qty: 5)', '::1', '2026-02-03 17:27:06'),
(985, 2, 'Operation Manager', 'Stock Added', 'Received & Archived Order #5', '::1', '2026-02-03 17:27:34'),
(986, 2, 'Operation Manager', 'Order Status', 'Order #5 changed to Delivered', '::1', '2026-02-03 17:27:34'),
(987, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-02-03 17:35:58'),
(988, 5, 'cashier', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 17:36:06'),
(989, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-02-03 17:36:32'),
(990, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 17:36:50'),
(991, 6, 'Sales_associate', 'Logout', 'Success', '::1', '2026-02-03 17:38:54'),
(992, 5, 'cashier', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 17:38:58'),
(993, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-02-03 17:40:59'),
(994, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 17:41:04'),
(995, 6, 'Sales_associate', 'Logout', 'Success', '::1', '2026-02-03 17:49:24'),
(996, 5, 'cashier', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 17:49:29'),
(997, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-02-03 17:49:38'),
(998, 1, 'Admin', 'User Edit', 'Updated User ID: 2', '::1', '2026-02-03 17:51:10'),
(999, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 17:51:18'),
(1000, 2, 'Operation Manager', 'Inventory Archive', 'Archived Item ID: 63 (ABUS RGB)', '::1', '2026-02-03 18:00:21'),
(1001, 2, 'Operation Manager', 'Inventory Restore', 'Restored Item ID: 63', '::1', '2026-02-03 18:00:23'),
(1002, 2, 'Operation Manager', 'Inventory Add', 'Added New Product: 123', '::1', '2026-02-03 18:00:41'),
(1003, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-02-03 18:01:10'),
(1004, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 18:01:20'),
(1005, 6, 'Sales_associate', 'Logout', 'Success', '::1', '2026-02-03 18:02:03'),
(1006, 5, 'cashier', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 18:02:08'),
(1007, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-02-03 18:02:44'),
(1010, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 18:21:31'),
(1011, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-02-03 18:21:54'),
(1014, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 18:22:42'),
(1015, 6, 'Sales_associate', 'Logout', 'Success', '::1', '2026-02-03 18:25:12'),
(1016, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 18:25:29'),
(1017, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-02-03 18:29:51'),
(1018, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 18:29:55'),
(1019, 6, 'Sales_associate', 'Logout', 'Success', '::1', '2026-02-03 18:31:20'),
(1020, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 18:31:38'),
(1021, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 18:58:54'),
(1022, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-02-03 19:05:24'),
(1023, 6, 'sales2', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 19:05:31'),
(1024, 6, 'Sales_associate', 'Logout', 'Success', '::1', '2026-02-03 19:06:08'),
(1025, 5, 'cashier', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 19:06:13'),
(1026, 5, 'Cashier', 'Logout', 'Success', '::1', '2026-02-03 19:06:24'),
(1027, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 19:06:47'),
(1028, 1, 'Admin', 'Inventory Add', 'Added New Product: clean', '::1', '2026-02-03 19:13:50'),
(1029, 1, 'Admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 65 (clean)', '::1', '2026-02-03 19:14:08'),
(1030, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-02-03 19:14:31'),
(1031, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 19:14:35'),
(1032, 1, 'Admin', 'Logout', 'Success', '::1', '2026-02-03 19:14:44'),
(1033, 1, 'Admin', 'Inventory Add', 'Added New Product: clean', '::1', '2026-02-03 19:17:21'),
(1034, 1, 'Admin', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 66 (clean)', '::1', '2026-02-03 19:28:32'),
(1035, 1, 'Admin', 'Inventory Add', 'Added New Product: Maintenance', '::1', '2026-02-03 19:28:49'),
(1036, 1, 'Admin', 'Logout', 'Success', '::1', '2026-02-03 19:30:55'),
(1037, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 19:31:18'),
(1038, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-02-03 19:43:29'),
(1039, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-03 19:43:32'),
(1040, 1, 'Admin', 'Inventory Add', 'Added New Product: qwe', '::1', '2026-02-03 19:44:24'),
(1041, 1, 'Admin', 'Build Created', 'New Quotation #20', '::1', '2026-02-03 19:47:30'),
(1042, 1, 'Admin', 'Balance Paid', 'Paid ₱25 on Build #20. Status: Paid', '::1', '2026-02-03 19:47:33'),
(1043, 1, 'Admin', 'Status Update', 'Completed & Archived Build #20', '::1', '2026-02-03 19:47:48'),
(1044, 1, 'Admin', 'Build Created', 'New Quotation #21', '::1', '2026-02-03 19:49:10'),
(1045, 1, 'Admin', 'Balance Paid', 'Paid ₱3 on Build #21. Status: Paid', '::1', '2026-02-03 19:49:24'),
(1046, 1, 'Admin', 'Status Update', 'Completed & Archived Build #21', '::1', '2026-02-03 19:49:27'),
(1047, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-04 10:22:35'),
(1048, 1, 'Admin', 'Logout', 'Success', '::1', '2026-02-04 10:36:57'),
(1053, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-12 23:00:43'),
(1054, 1, 'Cloud', 'Order Create', 'New Order #6: 2222 (Qty: 3)', '::1', '2026-02-12 23:20:08'),
(1055, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-13 01:04:43'),
(1056, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-02-13 01:24:10'),
(1057, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-13 01:32:52'),
(1058, 1, 'Cloud', 'Build Created', 'New Quotation #22', '::1', '2026-02-13 01:44:52'),
(1059, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-13 01:45:04'),
(1060, 1, 'Cloud', 'User Edit', 'Updated User ID: 2', '::1', '2026-02-13 02:25:18'),
(1061, 1, 'Cloud', 'User Edit', 'Updated User ID: 3', '::1', '2026-02-13 02:25:30'),
(1062, 1, 'Cloud', 'User Edit', 'Updated User ID: 5', '::1', '2026-02-13 02:25:34'),
(1063, 1, 'Cloud', 'User Edit', 'Updated User ID: 6', '::1', '2026-02-13 02:25:39'),
(1064, 1, 'Cloud', 'User Deleted', 'Deleted User ID: 7', '::1', '2026-02-13 02:25:41'),
(1065, 1, 'Cloud', 'Build Edited', 'Updated Quotation #22', '::1', '2026-02-13 02:27:40'),
(1066, 1, 'Cloud', 'User Edit', 'Updated User ID: 2', '::1', '2026-02-13 02:31:02'),
(1067, 1, 'Cloud', 'User Edit', 'Updated User ID: 3', '::1', '2026-02-13 02:31:15'),
(1068, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-02-13 02:31:21'),
(1069, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-02-13 02:31:27'),
(1070, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-02-13 02:32:51'),
(1071, 3, 'sales', 'User Login', 'User logged in successfully.', '::1', '2026-02-13 02:32:57'),
(1072, 3, 'Sales Associate', 'Logout', 'Success', '::1', '2026-02-13 02:34:57'),
(1073, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-13 02:35:02'),
(1074, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-13 13:58:47'),
(1075, 1, 'Cloud', 'Build Created', 'New Quotation #23', '::1', '2026-02-13 14:02:03'),
(1076, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-02-22 22:47:48'),
(1077, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-02-22 22:48:23'),
(1078, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-02-22 22:48:30'),
(1079, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-22 22:56:39'),
(1080, 1, 'Cloud', 'Balance Paid', 'Paid ₱20 on Build #24. Status: Partial', '::1', '2026-02-22 22:57:44'),
(1081, 1, 'Cloud', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 68 (qwe)', '::1', '2026-02-22 23:23:39'),
(1082, 1, 'Cloud', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 64 (123)', '::1', '2026-02-22 23:23:40'),
(1083, 1, 'Cloud', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 63 (ABUS RGB)', '::1', '2026-02-22 23:23:42'),
(1084, 1, 'Cloud', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 62 (2222)', '::1', '2026-02-22 23:23:44'),
(1085, 1, 'Cloud', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 61 (3333)', '::1', '2026-02-22 23:23:46'),
(1086, 1, 'Cloud', 'Inventory Add', 'Added New Product: Asrock Am4 B450m Hdv R4.0 Motherboard', '::1', '2026-02-22 23:26:37'),
(1087, 1, 'Cloud', 'Inventory Add', 'Added New Product: INTEL Core i9-10980XE 3.0GHz Box CPU', '::1', '2026-02-22 23:36:06'),
(1088, 1, 'Cloud', 'Inventory Add', 'Added New Product: G. Skill Tridentz RGB Series 16GB', '::1', '2026-02-22 23:39:16'),
(1089, 1, 'Cloud', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 71 (G. Skill Tridentz RGB Series 16GB)', '::1', '2026-02-22 23:40:19'),
(1090, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-02-22 23:41:47'),
(1091, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-22 23:41:53'),
(1092, 1, 'Cloud', 'Inventory Add', 'Added New Product: Evga GeForce Rtx 3090', '::1', '2026-02-22 23:43:54'),
(1093, 1, 'Cloud', 'Inventory Add', 'Added New Product: YGT PSU KY-750ATX', '::1', '2026-02-22 23:46:16'),
(1094, 1, 'Cloud', 'Inventory Add', 'Added New Product: Wd Usb 3.0 External Hdd', '::1', '2026-02-22 23:48:19'),
(1095, 1, 'Cloud', 'Inventory Add', 'Added New Product: Thermalright Aqua Elite 240 V3 ARGB', '::1', '2026-02-22 23:50:13'),
(1096, 1, 'Cloud', 'Inventory Add', 'Added New Product: Asus Ax 1800 Wifi Pci-e Expansion Card', '::1', '2026-02-22 23:53:13'),
(1097, 1, 'Cloud', 'Inventory Add', 'Added New Product: Acer Nitro VG240Y 24\" Gaming Monitor', '::1', '2026-02-22 23:55:32'),
(1098, 1, 'Cloud', 'Inventory Add', 'Added New Product: RK Royal Kludge RK96', '::1', '2026-02-22 23:57:31'),
(1099, 1, 'Cloud', 'Inventory Add', 'Added New Product: Asus Rog Strix Impact', '::1', '2026-02-22 23:59:13'),
(1100, 1, 'Cloud', 'Inventory Add', 'Added New Product: Logitech G335 Wired Gaming Headset', '::1', '2026-02-23 00:00:55'),
(1101, 1, 'Cloud', 'Inventory Add', 'Added New Product: Cooler Master TD300 Mesh Mid-Tower', '::1', '2026-02-23 00:02:47'),
(1102, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 25', '::1', '2026-02-23 00:04:00'),
(1103, 1, 'Cloud', 'Inventory Add', 'Added New Product: AMD Ryzen 5 5600', '::1', '2026-02-23 00:32:53'),
(1104, 1, 'Cloud', 'Inventory Add', 'Added New Product: MSI B550M PRO', '::1', '2026-02-23 00:34:10'),
(1105, 1, 'Cloud', 'Inventory Add', 'Added New Product: Corsair 16GB DDR4', '::1', '2026-02-23 00:35:10'),
(1106, 1, 'Cloud', 'Inventory Edit', 'Updated Product #83: Price', '::1', '2026-02-23 00:35:45'),
(1107, 1, 'Cloud', 'Inventory Edit', 'Updated Product #82: Price', '::1', '2026-02-23 00:35:59'),
(1108, 1, 'Cloud', 'Inventory Add', 'Added New Product: Samsung 1TB NVMe SSD', '::1', '2026-02-23 00:37:23'),
(1109, 1, 'Cloud', 'Inventory Add', 'Added New Product: Corsair 650W', '::1', '2026-02-23 00:38:21'),
(1110, 1, 'Cloud', 'Inventory Add', 'Added New Product: NZXT H510', '::1', '2026-02-23 00:39:27'),
(1111, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 24', '::1', '2026-02-23 01:03:24'),
(1112, 1, 'Cloud', 'Build Edited', 'Updated Quotation #26', '::1', '2026-02-23 01:07:42'),
(1113, 1, 'Cloud', 'Build Edited', 'Updated Quotation #26', '::1', '2026-02-23 01:18:59'),
(1114, 1, 'Cloud', 'Build Edited', 'Updated Quotation #26', '::1', '2026-02-23 01:19:10'),
(1115, 1, 'Cloud', 'Build Edited', 'Updated Quotation #26', '::1', '2026-02-23 01:19:12'),
(1116, 1, 'Cloud', 'Build Edited', 'Updated Quotation #26', '::1', '2026-02-23 01:19:16'),
(1117, 1, 'Cloud', 'Build Edited', 'Updated Quotation #26', '::1', '2026-02-23 01:19:19'),
(1118, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 26', '::1', '2026-02-23 01:19:24'),
(1119, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 01:20:15'),
(1120, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 01:20:28'),
(1121, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 01:25:19'),
(1122, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 01:27:06'),
(1123, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 01:33:21'),
(1124, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 01:34:14'),
(1125, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-02-23 01:40:32'),
(1126, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 01:40:45'),
(1127, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 02:01:37'),
(1128, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 02:01:46'),
(1129, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 02:10:45'),
(1130, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-02-23 02:10:57'),
(1131, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 02:13:41'),
(1132, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-02-23 02:13:44'),
(1133, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 03:07:12'),
(1134, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-02-23 03:07:25'),
(1135, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 03:07:35'),
(1136, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-02-23 03:07:56'),
(1137, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 03:08:06'),
(1138, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 03:59:29'),
(1139, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 04:04:24'),
(1140, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-02-23 04:04:30'),
(1141, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 04:06:04'),
(1142, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-02-23 04:06:06'),
(1143, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 04:06:50'),
(1144, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-02-23 04:06:51'),
(1145, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 04:06:56'),
(1146, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-02-23 04:06:59'),
(1147, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-02-23 04:07:04'),
(1148, 1, 'Cloud', 'Build Edited', 'Updated Quotation #28', '::1', '2026-02-23 05:25:40'),
(1149, 1, 'Cloud', 'Build Edited', 'Updated Quotation #29', '::1', '2026-02-23 08:43:36'),
(1150, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 09:17:03'),
(1151, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 23', '::1', '2026-02-23 09:17:09'),
(1152, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 22', '::1', '2026-02-23 09:17:11'),
(1153, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 28', '::1', '2026-02-23 09:17:14'),
(1154, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 09:19:30'),
(1155, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 30', '::1', '2026-02-23 09:28:02'),
(1156, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 09:36:18'),
(1157, 1, 'Cloud', 'Build Edited', 'Updated Quotation #27', '::1', '2026-02-23 09:36:21'),
(1158, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-26 15:09:45'),
(1159, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-02-26 15:10:02'),
(1160, 1, 'Cloud', 'Build Edited', 'Updated Quotation #31', '::1', '2026-02-26 15:12:42'),
(1161, 1, 'Cloud', 'Build Edited', 'Updated Quotation #31', '::1', '2026-02-26 15:12:44'),
(1162, 1, 'Cloud', 'Sale Recorded', 'Sale (Cash): TXN-20260226161826-718', '::1', '2026-02-26 16:18:26'),
(1163, 1, 'Cloud', 'Sale Recorded', 'Sale (Cash): TXN-20260226163431-124', '::1', '2026-02-26 16:34:31'),
(1164, 1, 'Cloud', 'Sale Voided', 'Voided Sale #53', '::1', '2026-02-26 16:34:41'),
(1165, 1, 'Cloud', 'Balance Paid', 'Paid ₱3000 on Build #31. Status: Partial', '::1', '2026-02-26 18:17:33'),
(1166, 1, 'Cloud', 'Build Archived', 'Archived ID: 31', '::1', '2026-02-26 18:17:35'),
(1167, 1, 'Cloud', 'Build Restored', 'Restored Quotation ID: 31', '::1', '2026-02-26 18:17:38'),
(1168, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 21', '::1', '2026-02-26 18:17:40');
INSERT INTO `audit_logs` (`id`, `user_id`, `username`, `action`, `details`, `ip_address`, `timestamp`) VALUES
(1169, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 20', '::1', '2026-02-26 18:17:42'),
(1170, 1, 'Cloud', 'Sale Voided', 'Voided Sale #51', '::1', '2026-02-26 18:17:58'),
(1171, 1, 'Cloud', 'Sale Voided', 'Voided Sale #46', '::1', '2026-02-26 18:18:02'),
(1172, 1, 'Cloud', 'Sale Voided', 'Voided Sale #47', '::1', '2026-02-26 18:18:05'),
(1173, 1, 'Cloud', 'Sale Voided', 'Voided Sale #45', '::1', '2026-02-26 18:18:10'),
(1174, 1, 'Cloud', 'Sale Voided', 'Voided Sale #50', '::1', '2026-02-26 18:18:12'),
(1175, 1, 'Cloud', 'Sale Voided', 'Voided Sale #49', '::1', '2026-02-26 18:18:15'),
(1176, 1, 'Cloud', 'Sale Voided', 'Voided Sale #48', '::1', '2026-02-26 18:18:17'),
(1177, 1, 'Cloud', 'Balance Paid', 'Paid ₱58411 on Build #31. Status: Paid', '::1', '2026-02-26 19:01:51'),
(1178, 1, 'Cloud', 'Status Update', 'Completed & Archived Build #31', '::1', '2026-02-26 19:01:56'),
(1179, 1, 'Cloud', 'Status Update', 'Completed & Archived Build #31', '::1', '2026-02-26 19:01:58'),
(1184, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 29', '::1', '2026-02-26 20:00:18'),
(1185, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 27', '::1', '2026-02-26 20:00:19'),
(1186, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 33', '::1', '2026-02-26 20:39:06'),
(1187, 1, 'Cloud', 'Build Edited', 'Updated Quotation #32', '::1', '2026-02-26 20:39:57'),
(1188, 1, 'Cloud', 'Build Edited', 'Updated Quotation #32', '::1', '2026-02-26 20:40:32'),
(1189, 1, 'Cloud', 'Status Update', 'Completed & Archived Build #32', '::1', '2026-02-26 20:41:02'),
(1190, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 32', '::1', '2026-02-26 20:46:55'),
(1191, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 31', '::1', '2026-02-26 20:46:57'),
(1192, 1, 'Cloud', 'Build Edited', 'Updated Quotation #34', '::1', '2026-02-26 20:47:33'),
(1193, 1, 'Cloud', 'Build Edited', 'Updated Quotation #34', '::1', '2026-02-26 20:47:35'),
(1194, 1, 'Cloud', 'Sale Voided', 'Voided Sale #66', '::1', '2026-02-26 20:48:08'),
(1195, 1, 'Cloud', 'Sale Voided', 'Voided Sale #67', '::1', '2026-02-26 20:48:10'),
(1196, 1, 'Cloud', 'Sale Voided', 'Voided Sale #68', '::1', '2026-02-26 20:48:12'),
(1197, 1, 'Cloud', 'Sale Voided', 'Voided Sale #69', '::1', '2026-02-26 20:48:14'),
(1198, 1, 'Cloud', 'Sale Voided', 'Voided Sale #70', '::1', '2026-02-26 20:48:16'),
(1199, 1, 'Cloud', 'Sale Voided', 'Voided Sale #71', '::1', '2026-02-26 20:48:18'),
(1200, 1, 'Cloud', 'Sale Voided', 'Voided Sale #72', '::1', '2026-02-26 20:48:20'),
(1201, 1, 'Cloud', 'Sale Voided', 'Voided Sale #60', '::1', '2026-02-26 20:48:23'),
(1202, 1, 'Cloud', 'Sale Voided', 'Voided Sale #61', '::1', '2026-02-26 20:48:28'),
(1203, 1, 'Cloud', 'Build Edited', 'Updated Quotation #34', '::1', '2026-02-26 20:49:52'),
(1204, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 34', '::1', '2026-02-26 20:51:37'),
(1205, 1, 'Cloud', 'Sale Voided', 'Voided Sale #62', '::1', '2026-02-26 20:51:42'),
(1206, 1, 'Cloud', 'Sale Voided', 'Voided Sale #63', '::1', '2026-02-26 20:51:45'),
(1207, 1, 'Cloud', 'Sale Voided', 'Voided Sale #64', '::1', '2026-02-26 20:51:47'),
(1208, 1, 'Cloud', 'Sale Voided', 'Voided Sale #65', '::1', '2026-02-26 20:51:51'),
(1209, 1, 'Cloud', 'Build Edited', 'Updated Quotation #35', '::1', '2026-02-26 20:56:23'),
(1210, 1, 'Cloud', 'Balance Paid', 'Paid ₱38837 on Build #35. Status: Paid', '::1', '2026-02-26 21:00:15'),
(1211, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-02-26 21:04:50'),
(1212, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-02-26 21:08:01'),
(1213, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-02-26 21:08:23'),
(1214, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-02-26 21:08:43'),
(1215, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-02-26 21:08:47'),
(1216, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-02-26 21:13:57'),
(1217, 1, 'Cloud', 'Build Edited', 'Updated Quotation #36', '::1', '2026-02-27 01:05:54'),
(1218, 1, 'Cloud', 'Build Edited', 'Updated Quotation #36', '::1', '2026-02-27 01:06:22'),
(1219, 1, 'Cloud', 'Build Edited', 'Updated Quotation #36', '::1', '2026-02-27 01:06:24'),
(1220, 1, 'Cloud', 'Balance Paid', 'Paid ₱8216 on Build #36. Status: Paid', '::1', '2026-02-27 01:07:12'),
(1221, 1, 'Cloud', 'Build Edited', 'Updated Quotation #36', '::1', '2026-02-27 01:07:59'),
(1222, 1, 'Cloud', 'Build Edited', 'Updated Quotation #36', '::1', '2026-02-27 01:08:01'),
(1223, 1, 'Cloud', 'Status Update', 'Completed & Archived Build #36', '::1', '2026-02-27 01:08:07'),
(1224, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 35', '::1', '2026-02-27 01:11:54'),
(1225, 1, 'Cloud', 'Build Deleted', 'Permanently Deleted ID: 36', '::1', '2026-02-27 01:11:56'),
(1226, 1, 'Cloud', 'Return Processed', 'Returned Sale #73', '::1', '2026-02-27 01:12:23'),
(1227, 1, 'Cloud', 'Sale Voided', 'Voided Sale #74', '::1', '2026-02-27 01:12:41'),
(1228, 1, 'Cloud', 'Sale Voided', 'Voided Sale #52', '::1', '2026-02-27 01:13:46'),
(1229, 1, 'Cloud', 'Sale Recorded', 'Sale (Cash): TXN-20260227012840-597', '::1', '2026-02-27 01:28:40'),
(1230, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-08 06:57:08'),
(1231, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-08 07:03:26'),
(1232, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 08:34:18'),
(1233, 1, 'Cloud', 'Order Create', 'New Order #7: AMD Ryzen 5 5600 (Qty: 3)', '::1', '2026-03-25 08:34:50'),
(1234, 1, 'Cloud', 'Build Created', 'New Quotation #37', '::1', '2026-03-25 08:35:52'),
(1235, 1, 'Cloud', 'Balance Paid', 'Paid ₱3000 on Build #37. Status: Paid', '::1', '2026-03-25 08:36:23'),
(1236, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-25 08:39:04'),
(1237, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 08:39:18'),
(1238, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-25 08:51:36'),
(1239, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 08:51:44'),
(1240, 1, 'Cloud', 'Inventory Add', 'Added New Product: intel core i5‐12400', '::1', '2026-03-25 08:53:30'),
(1241, 1, 'Cloud', 'Inventory Add', 'Added New Product: ASUS Prime B660M-A', '::1', '2026-03-25 08:55:13'),
(1242, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-25 08:55:37'),
(1243, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 08:55:46'),
(1244, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-25 08:55:50'),
(1245, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 08:56:01'),
(1246, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-25 08:57:34'),
(1247, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 08:57:42'),
(1248, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-25 08:58:02'),
(1249, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 08:58:13'),
(1250, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-25 08:59:27'),
(1251, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 08:59:45'),
(1252, 1, 'Cloud', 'Sale Recorded', 'Sale (Cash): TXN-20260325090230-186', '::1', '2026-03-25 09:02:30'),
(1253, 1, 'Cloud', 'Sale Recorded', 'Sale (Cash): TXN-20260325090254-503', '::1', '2026-03-25 09:02:54'),
(1254, 1, 'Cloud', 'Sale Recorded', 'Sale (Cash): TXN-20260325090325-806', '::1', '2026-03-25 09:03:25'),
(1255, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-25 13:55:21'),
(1256, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 13:55:31'),
(1257, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-25 13:57:40'),
(1258, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 13:57:57'),
(1259, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-25 13:58:14'),
(1260, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 14:02:02'),
(1261, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 14:03:56'),
(1262, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-25 14:05:13'),
(1263, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 14:05:29'),
(1264, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-25 14:05:44'),
(1265, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 14:06:26'),
(1266, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-25 14:06:55'),
(1267, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 14:07:02'),
(1268, 1, 'Cloud', 'Build Created', 'New Quotation #38', '::1', '2026-03-25 14:09:25'),
(1269, 1, 'Cloud', 'Balance Paid', 'Paid ₱2,000.00 on Build #38. Method: GCash', '::1', '2026-03-25 14:33:36'),
(1270, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-25 18:10:59'),
(1271, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 18:11:10'),
(1272, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-25 19:52:08'),
(1273, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 20:16:59'),
(1274, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-25 20:40:06'),
(1275, 1, 'Cloud', 'Inventory Add', 'Added New Product: qwe', '::1', '2026-03-25 21:16:59'),
(1276, 1, 'Cloud', 'Sale Recorded', 'Sale (Cash): TXN-20260325211712-408', '::1', '2026-03-25 21:17:12'),
(1277, 1, 'Cloud', 'Sale Voided', 'Voided Transaction TXN-20260325211712-408', '::1', '2026-03-25 21:17:21'),
(1278, 1, 'Cloud', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 90 (qwe)', '::1', '2026-03-25 21:17:25'),
(1279, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-26 09:26:29'),
(1280, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-26 09:26:53'),
(1281, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-26 09:33:26'),
(1282, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-26 09:34:42'),
(1283, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-26 09:34:50'),
(1284, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-26 09:36:34'),
(1285, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-26 09:37:35'),
(1286, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-26 09:38:46'),
(1287, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-26 09:38:54'),
(1288, 1, 'Cloud', 'Stock Added', 'Received & Archived Order #7', '::1', '2026-03-26 09:39:26'),
(1289, 1, 'Cloud', 'Order Status', 'Order #7 changed to Delivered', '::1', '2026-03-26 09:39:26'),
(1290, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-26 09:41:21'),
(1291, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-26 09:42:12'),
(1292, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-03-26 09:43:12'),
(1293, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-26 09:43:22'),
(1294, 1, 'Cloud', 'Order Create', 'New Order #8: AMD Ryzen 5 5600 (Qty: 2)', '::1', '2026-03-26 09:43:33'),
(1295, 1, 'Cloud', 'Stock Added', 'Received & Archived Order #8', '::1', '2026-03-26 09:44:00'),
(1296, 1, 'Cloud', 'Order Status', 'Order #8 changed to Delivered', '::1', '2026-03-26 09:44:00'),
(1297, 1, 'Cloud', 'Balance Paid', 'Paid ₱23,500.00 on Build #41. Method: Cash', '::1', '2026-03-26 09:45:08'),
(1298, 1, 'Cloud', 'Build Edited', 'Updated Quotation #41', '::1', '2026-03-26 09:45:55'),
(1299, 1, 'Cloud', 'Build Edited', 'Updated Quotation #41', '::1', '2026-03-26 09:45:57'),
(1300, 1, 'Cloud', 'Status Update', 'Completed & Archived Build #41', '::1', '2026-03-26 09:46:05'),
(1301, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-30 13:34:10'),
(1302, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-03-30 13:47:05'),
(1303, 1, 'Cloud', 'Balance Paid', 'Paid ₱19,700.00 on Build #39. Method: GCash', '::1', '2026-03-30 14:08:24'),
(1304, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 09:17:59'),
(1305, 1, 'Cloud', 'Balance Paid', 'Paid ₱23500 on Build #40. Status: Paid', '::1', '2026-03-31 10:04:06'),
(1306, 1, 'Cloud', 'Supplier Create', 'Added New Supplier: cloud (ID: 12)', '::1', '2026-03-31 10:27:38'),
(1307, 1, 'Cloud', 'Inventory Add', 'Added New Product: qww', '::1', '2026-03-31 10:28:02'),
(1308, 1, 'Cloud', 'Order Create', 'New Order #9: AMD Ryzen 5 5600 (Qty: 2)', '::1', '2026-03-31 10:46:59'),
(1309, 1, 'Cloud', 'Stock Added', 'Received & Archived Order #9', '::1', '2026-03-31 10:47:22'),
(1310, 1, 'Cloud', 'Order Status', 'Order #9 changed to Delivered', '::1', '2026-03-31 10:47:22'),
(1311, 1, 'Cloud', 'Order Create', 'New Order #10: Acer Nitro VG240Y 24\" Gaming Monitor (Qty: 2)', '::1', '2026-03-31 11:10:14'),
(1312, 1, 'Cloud', 'Stock Added', 'Received & Archived Order #10', '::1', '2026-03-31 11:10:27'),
(1313, 1, 'Cloud', 'Order Status', 'Order #10 changed to Delivered', '::1', '2026-03-31 11:10:27'),
(1314, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-31 11:31:22'),
(1315, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 11:31:28'),
(1316, 1, 'Cloud', 'User Edit', 'Updated User ID: 2', '::1', '2026-03-31 11:33:53'),
(1317, 1, 'Cloud', 'User Edit', 'Updated User ID: 3', '::1', '2026-03-31 11:34:04'),
(1318, 1, 'Cloud', 'User Edit', 'Updated User ID: 5', '::1', '2026-03-31 11:34:20'),
(1319, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-31 11:34:23'),
(1320, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 11:34:28'),
(1321, 3, 'sales', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 11:34:48'),
(1322, 3, 'Sales Associate', 'Logout', 'Success', '::1', '2026-03-31 11:35:39'),
(1323, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 11:35:48'),
(1324, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-03-31 11:36:24'),
(1325, 3, 'sales', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 11:36:36'),
(1326, 3, 'Sales Associate', 'Logout', 'Success', '::1', '2026-03-31 11:41:13'),
(1327, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 13:33:55'),
(1328, 3, 'sales', 'User Login', 'User logged in successfully.', '192.168.1.15', '2026-03-31 13:39:01'),
(1329, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-03-31 13:56:23'),
(1330, 3, 'sales', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 13:56:29'),
(1331, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-03-31 14:00:59'),
(1332, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 14:01:10'),
(1333, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-03-31 14:04:37'),
(1334, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 14:04:43'),
(1335, 1, 'Cloud', 'Supplier Edit', 'Updated Supplier #12: Status', '::1', '2026-03-31 14:06:19'),
(1336, 1, 'Cloud', 'User Create', 'Created User: inventory', '::1', '2026-03-31 14:47:43'),
(1337, 3, 'Sales Associate', 'Logout', 'Success', '::1', '2026-03-31 14:48:52'),
(1338, 9, 'inventory', 'User Login', 'User logged in successfully.', '::1', '2026-03-31 14:49:00'),
(1339, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-04-06 11:31:27'),
(1340, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-04-06 11:48:09'),
(1341, 1, 'Cloud', 'Inventory Export', 'Downloaded CSV Backup', '::1', '2026-04-06 11:50:28'),
(1342, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-04-30 04:57:29'),
(1343, 1, 'Cloud', 'User Edit', 'Updated User ID: 2', '::1', '2026-04-30 04:57:54'),
(1344, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-04-30 04:57:59'),
(1345, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-04-30 04:58:05'),
(1346, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-04-30 05:21:47'),
(1347, 2, 'Operation Manager', 'Purchase Request', 'Created Request #1 for Everline Global Services', '::1', '2026-04-30 05:24:25'),
(1348, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #1', '::1', '2026-04-30 05:25:18'),
(1349, 1, 'Cloud', 'Inventory Hard Delete', 'Permanently Deleted Item ID: 91 (qww)', '::1', '2026-04-30 05:41:11'),
(1350, 2, 'Operation Manager', 'Purchase Request', 'Created Request #2 for PCsale', '::1', '2026-04-30 05:48:25'),
(1351, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #2', '::1', '2026-04-30 05:48:46'),
(1352, 2, 'Operation Manager', 'Stock Received', 'Processed receiving for PO #1. Status: Completed', '::1', '2026-04-30 05:55:18'),
(1353, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-05-12 16:51:09'),
(1354, 1, 'Cloud', 'User Edit', 'Updated User ID: 2', '::1', '2026-05-12 16:55:28'),
(1355, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-05-12 16:55:37'),
(1356, 2, 'Operation Manager', 'Purchase Request', 'Created Request #3 for Everline Global Services', '::1', '2026-05-12 16:56:43'),
(1357, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #3', '::1', '2026-05-12 16:57:17'),
(1358, 2, 'Operation Manager', 'Stock Received', 'Processed receiving for PO #3. Status: Completed', '::1', '2026-05-12 16:57:51'),
(1359, 2, 'Operation Manager', 'Purchase Request', 'Created Request #4 for BlueTitan Enterprises', '::1', '2026-05-12 17:12:13'),
(1360, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #4', '::1', '2026-05-12 17:12:27'),
(1361, 1, 'Cloud', 'Stock Received', 'Processed receiving for PO #4. Status: Completed', '::1', '2026-05-12 17:50:43'),
(1362, 1, 'Cloud', 'Inventory Archive', 'Archived Item ID: 93 (Intel)', '::1', '2026-05-12 17:55:30'),
(1363, 1, 'Cloud', 'Inventory Restore', 'Restored Item ID: 93', '::1', '2026-05-12 17:55:34'),
(1364, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-05-12 22:08:46'),
(1365, 1, 'Cloud', 'Inventory Archive', 'Archived Item ID: 93 (Intel)', '::1', '2026-05-12 22:09:02'),
(1366, 1, 'Cloud', 'Inventory Archive', 'Archived Item ID: 92 (ISOS)', '::1', '2026-05-12 22:09:04'),
(1367, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:04:55'),
(1368, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-06-07 14:05:16'),
(1369, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:05:23'),
(1370, 1, 'Cloud', 'User Edit', 'Updated User ID: 2', '::1', '2026-06-07 14:05:51'),
(1371, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-06-07 14:05:53'),
(1372, 2, 'op_manager', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:06:01'),
(1373, 2, 'Operation Manager', 'Purchase Request', 'Created Request #5 for BlueTitan Enterprises', '::1', '2026-06-07 14:07:21'),
(1374, 2, 'Operation Manager', 'Logout', 'Success', '::1', '2026-06-07 14:07:24'),
(1375, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:07:29'),
(1376, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #5', '::1', '2026-06-07 14:08:12'),
(1377, 1, 'Cloud', 'Stock Received', 'Processed receiving for PO #2. Status: Completed', '::1', '2026-06-07 14:08:47'),
(1378, 1, 'Cloud', 'User Edit', 'Updated User ID: 8', '::1', '2026-06-07 14:09:30'),
(1379, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-06-07 14:09:33'),
(1380, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:09:40'),
(1381, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-06-07 14:12:06'),
(1382, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:18:46'),
(1383, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-06-07 14:18:49'),
(1384, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:18:54'),
(1385, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-06-07 14:21:52'),
(1386, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:21:59'),
(1387, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-06-07 14:22:02'),
(1388, 8, 'cloudex147', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:22:10'),
(1389, 8, 'lorenz cloud', 'Logout', 'Success', '::1', '2026-06-07 14:23:38'),
(1390, 10, 'krill', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 14:24:44'),
(1391, 10, 'krill', 'User Login', 'User logged in successfully.', '::1', '2026-06-07 18:09:50'),
(1392, 10, 'krill', 'User Login', 'User logged in successfully.', '::1', '2026-06-10 10:25:27'),
(1393, 10, 'krill zel', 'Logout', 'Success', '::1', '2026-06-10 10:26:46'),
(1394, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-06-11 02:21:59'),
(1395, 1, 'Cloud', 'Purchase Request', 'Created Request #6 for QuantumVista Corp.', '::1', '2026-06-11 04:12:22'),
(1396, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #6', '::1', '2026-06-11 04:12:50'),
(1397, 1, 'Cloud', 'Purchase Request', 'Created Request #7 for QuantumVista Corp.', '::1', '2026-06-11 04:13:32'),
(1398, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #7', '::1', '2026-06-11 04:13:46'),
(1399, 1, 'Cloud', 'Purchase Request', 'Created Request #8 for Everline Global Services', '::1', '2026-06-11 04:33:46'),
(1400, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-07-09 21:08:04'),
(1401, 1, 'Cloud', 'Purchase Request', 'Created Request #9 for QuantumVista Corp.', '::1', '2026-07-09 22:08:09'),
(1402, 1, 'Cloud', 'Purchase Request', 'Created Request #10 for Everline Global Services', '::1', '2026-07-09 22:08:09'),
(1403, 1, 'Cloud', 'Purchase Request', 'Created Request #11 for PCsale', '::1', '2026-07-09 22:10:43'),
(1404, 1, 'Cloud', 'Purchase Request', 'Created Request #12 for QuantumVista Corp.', '::1', '2026-07-09 22:10:43'),
(1405, 1, 'Cloud', 'Purchase Request', 'Created Request #13 for Everline Global Services', '::1', '2026-07-09 22:10:43'),
(1406, 1, 'Cloud', 'Purchase Request', 'Created Request #14 for QuantumVista Corp.', '::1', '2026-07-09 22:14:40'),
(1407, 1, 'Cloud', 'Purchase Request', 'Created Request #15 for Everline Global Services', '::1', '2026-07-09 22:14:40'),
(1408, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #15', '::1', '2026-07-09 22:22:54'),
(1409, 1, 'Cloud', 'Purchase Request', 'Created Request #16 for QuantumVista Corp.', '::1', '2026-07-09 22:35:26'),
(1410, 1, 'Cloud', 'Purchase Request', 'Created Request #17 for Everline Global Services', '::1', '2026-07-09 22:35:26'),
(1411, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #17', '::1', '2026-07-09 22:35:37'),
(1412, 1, 'Cloud', 'Stock Received', 'Processed receiving for PO #17. Status: Completed', '::1', '2026-07-09 22:36:28'),
(1413, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #16', '::1', '2026-07-09 22:36:57'),
(1414, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-07-10 13:03:40'),
(1415, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-07-24 00:51:21'),
(1416, 1, 'Cloud', 'Stock Received', 'Processed receiving for PO #16. Status: Completed', '::1', '2026-07-24 01:09:52'),
(1417, 1, 'Cloud', 'Purchase Request', 'Created Request #18 for PCsale', '::1', '2026-07-24 01:10:38'),
(1418, 1, 'Cloud', 'Purchase Request', 'Created Request #19 for Everline Global Services', '::1', '2026-07-24 01:10:38'),
(1419, 1, 'Cloud', 'Order Approved', 'Admin Approved & Ordered Request #19', '::1', '2026-07-24 01:11:18'),
(1420, 1, 'Cloud', 'Stock Received', 'Processed receiving for PO #19. Status: Completed (Partial)', '::1', '2026-07-24 01:11:39'),
(1421, 1, 'Cloud', 'Purchase Request', 'Created Request #20 for QuantumVista Corp.', '::1', '2026-07-24 01:21:52'),
(1422, 1, 'Cloud', 'Order Approved', 'Admin Approved PO #20 (Bank Transfer)', '::1', '2026-07-24 01:22:52'),
(1423, 1, 'Cloud', 'Purchase Request', 'Created Request #21 for Everline Global Services', '::1', '2026-07-24 01:24:55'),
(1424, 1, 'Cloud', 'Order Approved', 'Admin Approved PO #21 (Cash on Delivery (COD))', '::1', '2026-07-24 01:25:10'),
(1425, 1, 'Cloud', 'Stock Received', 'Processed receiving for PO #21. Status: Completed (Partial)', '::1', '2026-07-24 01:25:53'),
(1426, 1, 'Cloud', 'Stock Received', 'Processed receiving for PO #21. Status: Completed (Partial)', '::1', '2026-07-24 01:26:37'),
(1427, 1, 'Cloud', 'Purchase Request', 'Created Request #22 for QuantumVista Corp.', '::1', '2026-07-24 01:56:32'),
(1428, 1, 'Cloud', 'Order Approved', 'Admin Approved PO #22 (Cash on Delivery (COD))', '::1', '2026-07-24 02:13:21'),
(1429, 1, 'Cloud', 'Stock Received', 'Processed receiving for PO #22. Status: Completed (Partial)', '::1', '2026-07-24 02:14:21'),
(1430, 1, 'Cloud', 'Stock Received', 'Processed receiving for PO #22. Status: Completed', '::1', '2026-07-24 02:15:31'),
(1431, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-07-25 02:24:13'),
(1432, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-07-25 03:19:27'),
(1433, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-07-25 03:19:31'),
(1434, 1, 'Cloud', 'Purchase Request', 'Submitted PR #1', '::1', '2026-07-25 03:21:48'),
(1435, 1, 'Cloud', 'Purchase Request', 'Submitted PR #2', '::1', '2026-07-25 03:21:48'),
(1436, 1, 'Cloud', 'Purchase Request', 'Submitted PR #3', '::1', '2026-07-25 03:30:37'),
(1437, 1, 'Cloud', 'Logout', 'Success', '::1', '2026-07-25 03:35:34'),
(1438, 1, 'admin', 'User Login', 'User logged in successfully.', '::1', '2026-07-25 03:35:41'),
(1439, 1, 'Cloud', 'PO Issued', 'Issued PO-2026-2356 to Supplier #8', '::1', '2026-07-25 04:29:40'),
(1440, 1, 'Cloud', 'Purchase Request', 'Submitted PR #4', '::1', '2026-07-25 04:44:11'),
(1441, 1, 'Cloud', 'Purchase Request', 'Submitted PR #5', '::1', '2026-07-25 04:44:11'),
(1442, 1, 'Cloud', 'PO Issued', 'Issued PO-2026-2384 to Supplier #4', '::1', '2026-07-25 04:47:30'),
(1443, 1, 'Cloud', 'Stock Received', 'Logged delivery for PO #20. Status: Partially Received', '::1', '2026-07-25 05:01:11'),
(1444, 1, 'Cloud', 'PO Issued', 'Issued PO-2026-4153 to Supplier #8', '::1', '2026-07-25 05:18:48'),
(1445, 1, 'Cloud', 'Stock Received', 'Logged delivery for PO #21. Status: Partially Received', '::1', '2026-07-25 05:25:49'),
(1446, 1, 'Cloud', 'Stock Received', 'Logged delivery for PO #21. Status: Partially Received', '::1', '2026-07-25 05:28:10'),
(1447, 1, 'Cloud', 'Purchase Request', 'Submitted PR #6', '::1', '2026-07-25 05:29:08'),
(1448, 1, 'Cloud', 'PO Issued', 'Issued PO-2026-3354 to Supplier #8', '::1', '2026-07-25 05:29:28'),
(1449, 1, 'Cloud', 'Stock Received', 'Logged delivery for PO #22. Status: Partially Received', '::1', '2026-07-25 05:29:54'),
(1450, 1, 'Cloud', 'Stock Received', 'Logged delivery for PO #22. Status: Partially Received', '::1', '2026-07-25 05:34:09'),
(1451, 1, 'Cloud', 'Stock Received', 'Logged delivery for PO #22. Status: Fully Received', '::1', '2026-07-25 05:37:01');

-- --------------------------------------------------------

--
-- Table structure for table `build_items`
--

CREATE TABLE `build_items` (
  `id` int(11) NOT NULL,
  `build_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `serial_number` text DEFAULT NULL,
  `price_at_time` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `build_items`
--

INSERT INTO `build_items` (`id`, `build_id`, `product_id`, `quantity`, `serial_number`, `price_at_time`) VALUES
(324, 37, 82, 1, '', 3000.00),
(325, 38, 88, 1, 'SN-EQ62-8P19-5734', 14000.00),
(326, 39, 72, 1, NULL, 17300.00),
(327, 39, 75, 1, NULL, 2400.00),
(328, 40, 88, 1, NULL, 14000.00),
(329, 40, 89, 1, NULL, 9500.00),
(334, 41, 88, 1, 'SN-AX45-9K21-0012', 14000.00),
(335, 41, 89, 1, 'SN-GH90-6X55-7916', 9500.00);

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `company` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_archived` tinyint(4) DEFAULT 0,
  `contact_info` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `user_id`, `name`, `email`, `phone`, `company`, `address`, `notes`, `date_added`, `is_archived`, `contact_info`) VALUES
(1, NULL, 'John Dela Cruz', 'john@gmail.com', '0917-123-4567', 'Freelancer', 'Cagayan de Oro City', NULL, '2025-11-30 14:30:11', 0, NULL),
(2, NULL, 'TechCorp Manila', 'purchasing@techcorp.ph', '02-8123-1234', 'TechCorp Inc.', 'Makati City, Manila', '', '2025-11-30 14:30:11', 0, NULL),
(7, NULL, 'qwe', 'qwe12@gmail.com', '02-8123-4569', '', 'qwe', '', '2025-12-07 21:24:05', 1, NULL),
(8, NULL, 'qwe', 'purchasing@techcorp.ph', 'qwe', 'qwe', 'qwe', '', '2025-12-07 21:25:49', 1, NULL),
(9, NULL, 'qwe', 'purchasing@techcorp.ph', 'qwe', 'qwe', 'qwe', '', '2025-12-07 21:26:15', 1, NULL),
(10, NULL, 'qwe', 'qwe@gmail.com', '123213', '123', 'qwe', '', '2025-12-08 15:49:46', 1, NULL),
(11, NULL, 'Adrian Miles Navarro', 'adrian.navarro@gmail.com', '02-5842-9137', 'SilverPeak Industries', 'Maple St., Quezon City, Metro Manila', '', '2025-12-08 17:48:07', 0, NULL),
(12, NULL, 'Liana Rose Hartwell', 'liana.hartwell@gmail.com', '02-7319-2248', '', 'San Rafael Road, Cebu City, Cebu', '', '2025-12-08 17:48:34', 0, NULL),
(13, NULL, 'Damien Cole Vargas', 'damien.vargas@gmail.com', '02-4927-8816', '', 'Mabini Extension, Davao City, Davao del Sur', '', '2025-12-08 17:49:21', 0, NULL),
(14, NULL, 'Mira Elaine Sutton', 'ira.sutton@gmail.com', '02-6021-3459', 'Northbridge Solutions', 'Golden Palm St., Iloilo City, Iloilo', '', '2025-12-08 17:49:55', 0, NULL),
(15, NULL, 'Jaxon Reed Morrell', 'jaxon.morrell@gmail.com', '02-7384-9105', 'CircuitWave PC Hub', 'Riverbend Drive, Baguio City, Benguet', '', '2025-12-08 17:50:41', 0, NULL),
(16, NULL, 'Selene Maynard Cruz', 'selene.cruz@gmail.com', '02-7384-9105', '', 'Acacia Lane, Angeles City, Pampanga', '', '2025-12-08 17:51:16', 0, NULL),
(17, NULL, 'Tobias Grant Holloway', 'tobias.holloway@gmail.com', '02-8612-5573', 'TechForge Components', 'Hillcrest Ave., Cagayan de Oro City, Misamis Oriental', '', '2025-12-08 17:51:57', 0, NULL),
(18, NULL, 'Felix Orion Hale', 'felix.hale@gmail.com', '02-6749-1284', '', 'Sunview St., Legazpi City, Albay', '', '2025-12-08 17:52:23', 0, NULL),
(19, NULL, 'Liam Cortez', 'liam.cortez12@gmail.com', '0927-814-2335', 'TechCore Solutions Inc.', '24 Mabini St., Pasig City, Metro Manila', '', '2025-12-09 10:21:46', 0, NULL),
(20, NULL, 'Janelle Romero', 'janelle.romero89@yahoo.com', '0956-221-9084', 'RapidEdge Electronics Trading', '87 P. Burgos Ave., Calamba City, Laguna', '', '2025-12-09 10:22:16', 0, NULL),
(21, NULL, 'Harvey Dizon', 'harvey.dizon45@outlook.com', '0915-734-6621', '', '52 Rizal Blvd., San Fernando City, Pampanga', '', '2025-12-09 10:22:57', 0, NULL),
(22, NULL, 'Clarisse Villareal', 'clarisse.vr25@gmail.com', '0938-112-5874', '', '10 Del Pilar St., Malolos City, Bulacan', '', '2025-12-09 10:23:22', 0, NULL),
(23, NULL, 'Markus Delos Reyes', 'markus.reyes77@hotmail.com', '0991-442-7850', 'SilverByte Innovations', '143 Magsaysay Rd., Antipolo City, Rizal', '', '2025-12-09 10:24:18', 0, NULL),
(24, NULL, 'Sofia Lagman', 'sofia.lagman23@gmail.com', '0943-882-1135', '', '35 Aguinaldo Hwy., Imus City, Cavite', '', '2025-12-09 10:24:41', 0, NULL),
(25, NULL, 'Ezekiel Navarro', 'ezekiel.nav98@protonmail.com', '0977-553-9018', '', '78 Bonifacio St., Iloilo City, Iloilo', '', '2025-12-09 10:25:24', 0, NULL),
(26, NULL, 'Rhea Manalansan', 'rhea.mnl04@yahoo.com', '0908-721-4403', 'PrimeGear Technologies', '16 Gen. Luna St., Lucena City, Quezon', '', '2025-12-09 10:25:54', 0, NULL),
(27, NULL, 'Adrian Santos', 'rhea.mnl04@yahoo.com', '0908-721-4403', '', '204 Osmeña Blvd., Cebu City, Cebu', '', '2025-12-09 10:26:25', 0, NULL),
(28, NULL, 'Trisha Mendoza', 'trisha.mendoza02@icloud.com', '0912-877-6629', 'NorthPeak Digital Systems', '91 Malvar St., Davao City, Davao del Sur', '', '2025-12-09 10:27:07', 0, NULL),
(29, NULL, 'qwe', '', '', NULL, 'qweq', NULL, '2026-01-29 17:44:34', 1, '5235'),
(30, NULL, 'lorenz', '', '', NULL, 'sj2', NULL, '2026-02-03 08:27:02', 1, '1782364'),
(31, NULL, 'rener', '', '', NULL, 'sj3', NULL, '2026-02-03 08:31:58', 1, '237846'),
(32, NULL, 'cloudex', '', '234687', NULL, 'sj10', NULL, '2026-02-03 08:41:53', 1, NULL),
(33, NULL, '123', '21312@g.com', '234768', '182796', '78236', '', '2026-02-03 08:45:37', 1, NULL),
(34, NULL, 'syaro lage', '', '0912753723', NULL, 'Lapasan', NULL, '2026-02-03 11:47:30', 0, NULL),
(35, 8, 'lorenz cloud', 'znerol147@gmail.com', '09678707409', NULL, 'San Juan 2, Lapasan Cagayan de Oro City', NULL, '2026-02-22 14:41:18', 0, NULL),
(36, 10, 'krill zel', 'logu.balacuit.coc@phinmaed.com', '09678707409', NULL, 'SJ2', NULL, '2026-06-07 06:24:33', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `custom_builds`
--

CREATE TABLE `custom_builds` (
  `id` int(11) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `technician` varchar(255) DEFAULT NULL,
  `build_type` varchar(100) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `labor_fee` decimal(10,2) DEFAULT 0.00,
  `status` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_archived` tinyint(4) DEFAULT 0,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance_due` decimal(10,2) DEFAULT 0.00,
  `payment_status` enum('Unpaid','Partial','Paid') DEFAULT 'Unpaid',
  `payment_method` varchar(50) DEFAULT 'Cash',
  `reference_number` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `custom_builds`
--

INSERT INTO `custom_builds` (`id`, `client_id`, `customer_name`, `technician`, `build_type`, `total_price`, `labor_fee`, `status`, `notes`, `date_added`, `is_archived`, `amount_paid`, `balance_due`, `payment_status`, `payment_method`, `reference_number`) VALUES
(37, 17, 'Tobias Grant Holloway', 'qwe', '', 3000.00, 0.00, 'Pending Approval', '', '2026-03-25 00:35:52', 0, 3000.00, 0.00, 'Paid', 'GCash', NULL),
(38, 13, 'Damien Cole Vargas', '', '', 14000.00, 0.00, 'Pending Approval', '', '2026-03-25 06:09:25', 0, 2000.00, 12000.00, 'Partial', 'GCash', ''),
(39, 35, 'lorenz cloud', NULL, '', 19700.00, 0.00, 'Pending Approval', '', '2026-03-25 12:40:17', 0, 19700.00, 0.00, 'Paid', 'GCash', '346578632874'),
(40, 35, 'lorenz cloud', NULL, '', 23500.00, 0.00, 'Approved', '', '2026-03-26 01:34:37', 0, 23500.00, 0.00, 'Paid', 'GCash (Ref: 1123)', NULL),
(41, 35, 'lorenz cloud', '', '', 23500.00, 0.00, 'Completed', '', '2026-03-26 01:38:42', 1, 23500.00, 0.00, 'Paid', 'Cash', '');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `specs` text DEFAULT NULL,
  `cost_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(255) DEFAULT 'default.png',
  `is_archived` tinyint(4) DEFAULT 0,
  `date_added` datetime DEFAULT current_timestamp(),
  `supplier_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `sku`, `name`, `category`, `specs`, `cost_price`, `price`, `stock`, `image`, `is_archived`, `date_added`, `supplier_id`) VALUES
(67, 'SVC-1770118129909', 'Maintenance', 'Service', '', 0.00, 500.00, 9999, 'default.png', 0, '2026-02-03 19:28:49', NULL),
(69, 'AUTO-1771773997212', 'Asrock Am4 B450m Hdv R4.0 Motherboard', 'Motherboard', 'AMD AM4 Socket, B450 Chipset, Micro-ATX (20.1 cm x 23.0 cm), 2x DDR4 DIMM slots, dual-channel, max. 64GB, up to 3200+(OC) MHz, 1x PCIe 3.0 x16, 1x PCIe 2.0 x1, 1x Ultra M.2 Socket (PCIe Gen3 x4 & SATA3), 4x SATA3 6.0 Gb/s connectors, 1x HDMI, 1x DVI-D, 1x D-Sub', 4500.00, 5216.00, 5, '1771773997_e1095062be5c364b.webp', 0, '2026-02-22 23:26:37', 8),
(70, 'AUTO-1771774566420', 'INTEL Core i9-10980XE 3.0GHz Box CPU', 'Processor', '18-core, 36-thread HEDT processor from the Cascade Lake-X series, operating at a 3.0 GHz base clock with up to 4.8 GHz turbo boost', 14000.00, 16000.00, 10, '1771774566_b6f8e8d0e22748c7.webp', 0, '2026-02-22 23:36:06', 8),
(72, 'AUTO-1771775034252', 'Evga GeForce Rtx 3090', 'Graphics Card', 'Evga GeForce Rtx 3090 Xc3 Hybrid Gaming Graphics Card 24gb Gddr6x, Pcie 4.0, with 240 Rad, Upto', 15000.00, 17300.00, 1, '1771775034_826887c32d38c470.webp', 0, '2026-02-22 23:43:54', 8),
(73, 'AUTO-1771775175948', 'YGT PSU KY-750ATX', 'Power Supply', 'KY-750ATX Plus-II / KY-280, 750 Watts (Advertised), Approximately 350W, 80-240V (5A, 50Hz)', 3500.00, 4200.00, 5, '1771775182_5ae9d70054361e55.webp', 0, '2026-02-22 23:46:16', 4),
(74, 'AUTO-1771775299613', 'Wd Usb 3.0 External Hdd', 'Storage', '2.5-inch portable drives offering up to 5TB–6TB capacity, featuring USB 3.0 (up to 5 Gbps, backward compatible with USB 2.0)', 6300.00, 7100.00, 7, '1771775299_bbe4e0b459d5f36f.webp', 0, '2026-02-22 23:48:19', 7),
(75, 'AUTO-1771775413628', 'Thermalright Aqua Elite 240 V3 ARGB', 'Cooling System', '240mm AIO liquid cooler featuring a 3300 RPM pump, dual 120mm TL-C12B-S V2 PWM fans', 1800.00, 2400.00, 8, '1771775413_4fd3f116766dbf0b.webp', 0, '2026-02-22 23:50:13', 8),
(76, 'AUTO-1771775593508', 'Asus Ax 1800 Wifi Pci-e Expansion Card', 'Peripherals', 'speeds up to 1800 Mbps (1201 Mbps on 5GHz, 574 Mbps on 2.4GHz) and supports Bluetooth 5.2', 1450.00, 1660.00, 9, '1771775593_5527359ffe5376f2.webp', 0, '2026-02-22 23:53:13', 4),
(77, 'AUTO-1771775731980', 'Acer Nitro VG240Y 24\" Gaming Monitor', 'Peripherals', 'high refresh rates (165Hz to 200Hz) and fast response times (0.5ms to 1ms)', 1.00, 6195.00, 8, '1771775731_c2831ad3e2728883.webp', 0, '2026-02-22 23:55:31', 8),
(78, 'AUTO-1771775851196', 'RK Royal Kludge RK96', 'Peripherals', 'triple-mode connectivity (Bluetooth 5.0, 2.4GHz wireless, and USB-C wired) and is equipped with hot-swappable switches', 5000.00, 5400.00, 8, '1771775851_07f5bd114baf99fa.webp', 0, '2026-02-22 23:57:31', 8),
(79, 'AUTO-1771775953365', 'Asus Rog Strix Impact', 'Peripherals', '12,000 DPI optical sensor (Pixart 3311), 300 ips tracking, and 35g acceleration', 1.00, 4175.00, 8, '1771775953_cc65c98f69785b9c.webp', 0, '2026-02-22 23:59:13', 4),
(80, 'AUTO-1771776055357', 'Logitech G335 Wired Gaming Headset', 'Peripherals', '40mm drivers, a flip-to-mute cardioid microphone, and a 3.5mm audio jack', 2530.00, 2966.00, 7, '1771776055_5e4a77842c514656.webp', 0, '2026-02-23 00:00:55', 6),
(81, 'AUTO-1771776167236', 'Cooler Master TD300 Mesh Mid-Tower', 'Case', 'Case White, w/ Window Gaming s, Mini ITX microATX, No Power Supply, 2 x 3.5', 1845.00, 2012.00, 8, '1771776167_a1efa06c7a49e8e1.webp', 0, '2026-02-23 00:02:47', 8),
(82, 'AUTO-1771777973741', 'AMD Ryzen 5 5600', 'Processor', 'Zen 3 “Vermeer”, AM4, 6 cores / 12 threads (SMT), 65 W, AMD Wraith Stealth (in boxed versions), Up to 4.4 GHz', 2500.00, 3000.00, 8, '1771778182_124f52b0273c3aca.jpg', 0, '2026-02-23 00:32:53', 8),
(83, 'AUTO-1771778050269', 'MSI B550M PRO', 'Motherboard', 'AMD Socket AM4, AMD Socket AM4, Micro-ATX', 2000.00, 5500.00, 8, '1771778187_bce8801dc39858d2.webp', 0, '2026-02-23 00:34:10', 8),
(84, 'AUTO-1771778110837', 'Corsair 16GB DDR4', 'Memory', 'DDR4 SDRAM, 16 GB, 288-pin DIMM (desktop), 2133 MHz (base DDR4 standard)', 1000.00, 8400.00, 8, '1771778110_08018ebdcff6e0c3.webp', 0, '2026-02-23 00:35:10', 6),
(85, 'AUTO-1771778243293', 'Samsung 1TB NVMe SSD', 'Storage', '1 TB, M.2 2280 (NGFF, 22 × 80 mm), PCIe Gen 4.0 ×4 with NVMe protocol', 3800.00, 4500.00, 6, '1771778243_146d5d3c3669b985.webp', 0, '2026-02-23 00:37:23', 4),
(86, 'AUTO-1771778301357', 'Corsair 650W', 'Power Supply', 'Corsair 650W, ATX12V v2.4, ATX12V v2.4, 100–240 VAC, 47–63 Hz', 3299.00, 3500.00, 6, '1771778301_56f9a8cf33418d1a.webp', 0, '2026-02-23 00:38:21', 8),
(87, 'AUTO-1771778367669', 'NZXT H510', 'Case', 'Compact ATX mid-tower, ATX, Micro-ATX, Mini-ITX', 3799.00, 4000.00, 7, '1771778383_baa5182912c6f416.webp', 0, '2026-02-23 00:39:27', 7),
(88, 'AUTO-1774400010235', 'intel core i5‐12400', 'Processor', '2.50 GHz base clock, up to 4.40 GHz boost clock, 18 MB of L3 cache, and 65 W base power. Socket: LGA 1700', 4000.00, 14000.00, 9, '1774400278_20c0e307ad3942ea.webp', 0, '2026-03-25 08:53:30', 8),
(89, 'AUTO-1774400113523', 'ASUS Prime B660M-A', 'Motherboard', 'DDR4 support, PCIe 4.0, dual M.2 slots, Intel 1Gb Ethernet, and comprehensive cooling (VRM and M.2 heatsinks). It supports up to 128GB DDR4 RAM, DDR4-5333(OC) speed, USB 3.2 Gen 2, and Aura Sync RGB lighting. \r\nSocket: LGA 1700', 2000.00, 9500.00, 7, '1774400113_16b082f73f2d319a.png', 0, '2026-03-25 08:55:13', 6),
(92, 'DRAFT-1778576203569', 'ISOS', 'Uncategorized', NULL, 0.00, 0.00, 2, 'default.png', 1, '2026-05-12 16:56:43', 8),
(93, 'DRAFT-1778577133771', 'Intel', 'Graphics Card', '', 20000.00, 25000.00, 5, 'default.png', 1, '2026-05-12 17:12:13', 7);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`, `created_at`) VALUES
(1, 'branch@pcproject.com', '89d3f56d4b21fb00bb984ce2bd0ce21fa5965e7aed16bdf93f82ec9844efe8e4', '2025-12-08 07:26:32', '2025-12-07 22:26:32'),
(2, 'admin@pcproject.com', '79bd7d1947803be1146fca8bbe4bccda448343deb6b83b9fa7682777605f57e0', '2025-12-11 21:04:41', '2025-12-11 12:04:41');

-- --------------------------------------------------------

--
-- Table structure for table `po_items`
--

CREATE TABLE `po_items` (
  `id` int(11) NOT NULL,
  `po_id` int(11) NOT NULL,
  `request_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `ordered_qty` int(11) DEFAULT 0,
  `received_qty` int(11) DEFAULT 0,
  `defective_qty` int(11) DEFAULT 0,
  `unit_cost` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `po_items`
--

INSERT INTO `po_items` (`id`, `po_id`, `request_id`, `product_id`, `product_name`, `ordered_qty`, `received_qty`, `defective_qty`, `unit_cost`) VALUES
(44, 22, 6, 88, 'intel core i5‐12400', 5, 5, 0, 4000.00),
(45, 22, 6, 75, 'Thermalright Aqua Elite 240 V3 ARGB', 3, 3, 0, 1800.00);

-- --------------------------------------------------------

--
-- Table structure for table `po_receiving`
--

CREATE TABLE `po_receiving` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty_good` int(11) DEFAULT 0,
  `qty_defective` int(11) DEFAULT 0,
  `remarks` text DEFAULT NULL,
  `received_by` varchar(100) DEFAULT NULL,
  `receive_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `po_requests`
--

CREATE TABLE `po_requests` (
  `id` int(11) NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_archived` tinyint(4) DEFAULT 0,
  `payment_mode` varchar(50) DEFAULT 'Cash on Delivery (COD)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_serials`
--

CREATE TABLE `product_serials` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `serial_number` varchar(100) NOT NULL,
  `status` varchar(20) DEFAULT 'Available',
  `date_added` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_serials`
--

INSERT INTO `product_serials` (`id`, `product_id`, `serial_number`, `status`, `date_added`) VALUES
(69, 69, '1236467', 'Available', '2026-02-22 23:26:37'),
(70, 69, '782364592389', 'Sold', '2026-02-22 23:26:37'),
(71, 69, '76278364923698', 'Defective', '2026-02-22 23:26:37'),
(72, 69, '78236487236589', 'Available', '2026-02-22 23:26:37'),
(73, 69, '273647892364789', 'Available', '2026-02-22 23:26:37'),
(74, 69, '287364782364', 'Available', '2026-02-22 23:26:37'),
(75, 69, '92364789623784', 'Sold', '2026-02-22 23:26:37'),
(76, 69, '23986477892364', 'Available', '2026-02-22 23:26:37'),
(77, 69, '62378462378', 'Available', '2026-02-22 23:26:37'),
(78, 70, '6723547', 'Available', '2026-02-22 23:36:06'),
(79, 70, '6754671234', 'Available', '2026-02-22 23:36:06'),
(80, 70, '687326403427890', 'Available', '2026-02-22 23:36:06'),
(81, 70, '9843095889', 'Available', '2026-02-22 23:36:06'),
(82, 70, '8324758962387', 'Sold', '2026-02-22 23:36:06'),
(83, 70, '6394876578', 'Available', '2026-02-22 23:36:06'),
(84, 70, '6723457863478', 'Available', '2026-02-22 23:36:06'),
(85, 70, '6342785678', 'Available', '2026-02-22 23:36:06'),
(86, 70, '8374265783', 'Available', '2026-02-22 23:36:06'),
(87, 70, '634785678', 'Available', '2026-02-22 23:36:06'),
(88, 70, '7823645786', 'Available', '2026-02-22 23:36:06'),
(89, 70, '78236478', 'Available', '2026-02-22 23:36:06'),
(96, 72, '345345', 'Available', '2026-02-22 23:43:54'),
(97, 72, '12343543', 'Available', '2026-02-22 23:43:54'),
(98, 72, '2342345', 'Available', '2026-02-22 23:43:54'),
(99, 72, '345646', 'Available', '2026-02-22 23:43:54'),
(100, 72, '54645', 'Available', '2026-02-22 23:43:54'),
(101, 73, '345345', 'Available', '2026-02-22 23:46:16'),
(102, 73, '234325', 'Available', '2026-02-22 23:46:16'),
(103, 73, '2341234', 'Sold', '2026-02-22 23:46:16'),
(104, 73, '23453', 'Available', '2026-02-22 23:46:16'),
(105, 73, '534653452', 'Available', '2026-02-22 23:46:16'),
(106, 73, '3423', 'Available', '2026-02-22 23:46:16'),
(107, 74, '3453451234', 'Sold', '2026-02-22 23:48:19'),
(108, 74, '234325345', 'Available', '2026-02-22 23:48:19'),
(109, 74, '23435646', 'Available', '2026-02-22 23:48:19'),
(110, 74, '547345345', 'Available', '2026-02-22 23:48:19'),
(111, 74, '457654', 'Available', '2026-02-22 23:48:19'),
(112, 74, '23436456', 'Available', '2026-02-22 23:48:19'),
(113, 74, '2343654', 'Available', '2026-02-22 23:48:19'),
(114, 75, '23456789', 'Available', '2026-02-22 23:50:13'),
(115, 75, '7823465783264', 'Available', '2026-02-22 23:50:13'),
(116, 75, '8324578638', 'Available', '2026-02-22 23:50:13'),
(117, 75, '983645786387', 'Available', '2026-02-22 23:50:13'),
(118, 75, '3465876378', 'Available', '2026-02-22 23:50:13'),
(119, 75, '6734576', 'Available', '2026-02-22 23:50:13'),
(120, 75, '78346578', 'Available', '2026-02-22 23:50:13'),
(121, 75, '6783456', 'Available', '2026-02-22 23:50:13'),
(122, 76, '267348765', 'Available', '2026-02-22 23:53:13'),
(123, 76, '6325476581', 'Available', '2026-02-22 23:53:13'),
(124, 76, '8762348768698', 'Available', '2026-02-22 23:53:13'),
(125, 76, '78234659837987', 'Available', '2026-02-22 23:53:13'),
(126, 76, '346567354675', 'Available', '2026-02-22 23:53:13'),
(127, 77, '782345678', 'Sold', '2026-02-22 23:55:32'),
(128, 77, '83465767', 'Available', '2026-02-22 23:55:32'),
(129, 77, '83475667', 'Available', '2026-02-22 23:55:32'),
(130, 77, '9345879678', 'Available', '2026-02-22 23:55:32'),
(131, 77, '234567', 'Sold', '2026-02-22 23:55:32'),
(132, 77, '876348756987', 'Available', '2026-02-22 23:55:32'),
(133, 77, '98734985789', 'Available', '2026-02-22 23:55:32'),
(134, 78, '23476579876987', 'Sold', '2026-02-22 23:57:31'),
(135, 78, '983749587430875', 'Available', '2026-02-22 23:57:31'),
(136, 78, '0778934650978', 'Available', '2026-02-22 23:57:31'),
(137, 78, '983475978629837', 'Sold', '2026-02-22 23:57:31'),
(138, 78, '987349560', 'Available', '2026-02-22 23:57:31'),
(139, 78, '87098348905789', 'Available', '2026-02-22 23:57:31'),
(140, 78, '98734589639478', 'Available', '2026-02-22 23:57:31'),
(141, 78, '734895934687', 'Available', '2026-02-22 23:57:31'),
(142, 78, '0734897589634689', 'Available', '2026-02-22 23:57:31'),
(143, 78, '8734895678934', 'Available', '2026-02-22 23:57:31'),
(144, 79, '3485677896', 'Available', '2026-02-22 23:59:13'),
(145, 79, '7834658736', 'Available', '2026-02-22 23:59:13'),
(146, 79, '986347865786', 'Available', '2026-02-22 23:59:13'),
(147, 79, '98634785678', 'Available', '2026-02-22 23:59:13'),
(148, 79, '7834786587', 'Available', '2026-02-22 23:59:13'),
(149, 80, '2378645786', 'Available', '2026-02-23 00:00:55'),
(150, 80, '893475897430895', 'Available', '2026-02-23 00:00:55'),
(151, 80, '897346589349786', 'Available', '2026-02-23 00:00:55'),
(152, 80, '8973489569734869', 'Available', '2026-02-23 00:00:55'),
(153, 80, '0985904869045', 'Available', '2026-02-23 00:00:55'),
(154, 80, '876783456725', 'Available', '2026-02-23 00:00:55'),
(155, 80, '3784658743', 'Available', '2026-02-23 00:00:55'),
(156, 80, '78364587634', 'Available', '2026-02-23 00:00:55'),
(157, 81, '2384965789', 'Available', '2026-02-23 00:02:47'),
(158, 81, '78364876578', 'Available', '2026-02-23 00:02:47'),
(159, 81, '8763467567', 'Available', '2026-02-23 00:02:47'),
(160, 81, '8736458763', 'Available', '2026-02-23 00:02:47'),
(161, 81, '983487657843', 'Available', '2026-02-23 00:02:47'),
(162, 81, '9873894589346', 'Available', '2026-02-23 00:02:47'),
(163, 81, '786347856', 'Available', '2026-02-23 00:02:47'),
(164, 81, '093847589734', 'Available', '2026-02-23 00:02:47'),
(165, 81, '89634785678', 'Available', '2026-02-23 00:02:47'),
(166, 82, '27836478', 'Sold', '2026-02-23 00:32:53'),
(167, 82, '78326478653287', 'Available', '2026-02-23 00:32:53'),
(168, 82, '8763297498', 'Sold', '2026-02-23 00:32:53'),
(169, 82, '623784678', 'Available', '2026-02-23 00:32:53'),
(170, 82, '7896327846', 'Available', '2026-02-23 00:32:53'),
(171, 83, '2783645978', 'Available', '2026-02-23 00:34:10'),
(172, 83, '897329486789', 'Available', '2026-02-23 00:34:10'),
(173, 83, '7893264786378', 'Available', '2026-02-23 00:34:10'),
(174, 83, '98634678567', 'Available', '2026-02-23 00:34:10'),
(175, 83, '875236745', 'Available', '2026-02-23 00:34:10'),
(176, 83, '765236745', 'Available', '2026-02-23 00:34:10'),
(177, 84, '26354678', 'Available', '2026-02-23 00:35:10'),
(178, 84, '87623874678', 'Available', '2026-02-23 00:35:10'),
(179, 84, '67345786', 'Available', '2026-02-23 00:35:10'),
(180, 84, '8927893648973269', 'Available', '2026-02-23 00:35:10'),
(181, 84, '637846578', 'Sold', '2026-02-23 00:35:10'),
(182, 84, '7863278465', 'Available', '2026-02-23 00:35:10'),
(183, 85, '3214589723987', 'Available', '2026-02-23 00:37:23'),
(184, 85, '8963724786', 'Available', '2026-02-23 00:37:23'),
(185, 85, '987389264879', 'Available', '2026-02-23 00:37:23'),
(186, 85, '7863278468', 'Available', '2026-02-23 00:37:23'),
(187, 85, '76327854678', 'Available', '2026-02-23 00:37:23'),
(188, 85, '67623784', 'Available', '2026-02-23 00:37:23'),
(189, 86, '2189376489', 'Available', '2026-02-23 00:38:21'),
(190, 86, '783628746', 'Available', '2026-02-23 00:38:21'),
(191, 86, '98632786478', 'Available', '2026-02-23 00:38:21'),
(192, 86, '98634978', 'Available', '2026-02-23 00:38:21'),
(193, 87, '27364589', 'Sold', '2026-02-23 00:39:27'),
(194, 87, '98734895790', 'Defective', '2026-02-23 00:39:27'),
(195, 87, '86349856897', 'Available', '2026-02-23 00:39:27'),
(196, 87, '807349875098', 'Available', '2026-02-23 00:39:27'),
(197, 87, '98634985987', 'Available', '2026-02-23 00:39:27'),
(198, 87, '734895689', 'Available', '2026-02-23 00:39:27'),
(199, 87, '9843758979826', 'Available', '2026-02-23 00:39:27'),
(200, 87, '9863489589', 'Sold', '2026-02-23 00:39:27'),
(201, 87, '982364786', 'Available', '2026-02-23 00:39:27'),
(202, 88, 'SN-AX45-9K21-0012', 'Defective', '2026-03-25 08:53:30'),
(203, 88, 'SN-BT73-4F88-1025', 'Sold', '2026-03-25 08:53:30'),
(204, 88, 'SN-CP91-7H66-2380', 'Available', '2026-03-25 08:53:30'),
(205, 88, 'SN-DL58-3M44-4591', 'Available', '2026-03-25 08:53:30'),
(206, 88, 'SN-EQ62-8P19-5734', 'Available', '2026-03-25 08:53:30'),
(207, 88, 'SN-FR77-2Z81-6842', 'Available', '2026-03-25 08:53:30'),
(208, 89, 'SN-GH90-6X55-7916', 'Sold', '2026-03-25 08:55:13'),
(209, 89, 'SN-HJ34-1N73-8450', 'Available', '2026-03-25 08:55:13'),
(210, 89, 'SN-KL88-5Q29-9037', 'Available', '2026-03-25 08:55:13'),
(211, 89, 'SN-MN41-9V64-1178', 'Available', '2026-03-25 08:55:13'),
(214, 82, '278346786', 'Available', '2026-03-26 09:39:26'),
(215, 82, '28364897276', 'Available', '2026-03-26 09:39:26'),
(216, 82, '26734898923', 'Available', '2026-03-26 09:39:26'),
(217, 82, '72836478', 'Available', '2026-03-26 09:44:00'),
(218, 82, '892734899283', 'Available', '2026-03-26 09:44:00'),
(223, 82, '1253244', 'Available', '2026-03-31 10:47:22'),
(224, 82, '21342', 'Available', '2026-03-31 10:47:22'),
(225, 77, '45435', 'Available', '2026-03-31 11:10:27'),
(226, 77, '23423', 'Available', '2026-03-31 11:10:27'),
(227, 79, '12312312', 'Available', '2026-04-30 05:55:18'),
(228, 79, '123123123', 'Available', '2026-04-30 05:55:18'),
(229, 79, '123123', 'Available', '2026-04-30 05:55:18'),
(230, 84, '234234', 'Available', '2026-04-30 05:55:18'),
(231, 76, '32423423', 'Available', '2026-04-30 05:55:18'),
(232, 80, '234234', 'Available', '2026-04-30 05:55:18'),
(240, 77, '234234', 'Available', '2026-06-07 14:08:47'),
(241, 79, '1234324', 'Available', '2026-06-07 14:08:47'),
(242, 88, '345346546', 'Available', '2026-06-07 14:08:47'),
(243, 88, '345346345', 'Available', '2026-07-09 22:36:28'),
(244, 89, '346dftg', 'Available', '2026-07-24 01:09:52'),
(245, 86, '34564', 'Available', '2026-07-24 01:11:39'),
(246, 86, '45645', 'Available', '2026-07-24 01:11:39'),
(247, 86, '123swdf', 'Available', '2026-07-24 01:11:39'),
(248, 83, '34564dfg', 'Available', '2026-07-24 01:25:53'),
(249, 83, '2234sdf', 'Available', '2026-07-24 01:25:53'),
(250, 83, 'er534534', 'Available', '2026-07-24 01:26:37'),
(251, 83, '345234', 'Available', '2026-07-24 01:26:37'),
(252, 75, '`125tsdgfswe', 'Available', '2026-07-24 01:26:37'),
(253, 89, '23534edfged', 'Available', '2026-07-24 02:14:21'),
(254, 89, '3456dfgdf', 'Available', '2026-07-24 02:14:21'),
(255, 84, '2134efddfty', 'Available', '2026-07-24 02:14:21'),
(256, 89, '3456dfg', 'Available', '2026-07-24 02:15:31'),
(257, 89, '345sdfsdty', 'Available', '2026-07-24 02:15:31'),
(258, 84, '345dfg', 'Available', '2026-07-24 02:15:31'),
(259, 84, '2345sgdfy', 'Available', '2026-07-24 02:15:31'),
(260, 88, '346534rer', 'Available', '2026-07-25 05:34:09'),
(261, 88, '238uasgd', 'Available', '2026-07-25 05:34:09'),
(262, 88, '235984yuisg\'', 'Available', '2026-07-25 05:34:09'),
(263, 75, '34985yuisd', 'Available', '2026-07-25 05:34:09'),
(264, 75, '3984y5iusgdui', 'Available', '2026-07-25 05:34:09'),
(265, 88, '3465df', 'Available', '2026-07-25 05:37:01'),
(266, 88, '453o6i', 'Available', '2026-07-25 05:37:01'),
(267, 75, '34i5uiod', 'Available', '2026-07-25 05:37:01');

-- --------------------------------------------------------

--
-- Table structure for table `pr_items`
--

CREATE TABLE `pr_items` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `item_name` varchar(255) NOT NULL,
  `requested_qty` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pr_items`
--

INSERT INTO `pr_items` (`id`, `request_id`, `product_id`, `item_name`, `requested_qty`) VALUES
(7, 6, 88, 'intel core i5‐12400', 1),
(8, 6, 75, 'Thermalright Aqua Elite 240 V3 ARGB', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pr_requests`
--

CREATE TABLE `pr_requests` (
  `id` int(11) NOT NULL,
  `requested_by` int(11) NOT NULL,
  `request_date` datetime DEFAULT current_timestamp(),
  `remarks` text DEFAULT NULL,
  `status` enum('Draft','Pending Approval','Approved','Rejected','Canceled') DEFAULT 'Pending Approval',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pr_requests`
--

INSERT INTO `pr_requests` (`id`, `requested_by`, `request_date`, `remarks`, `status`, `created_at`) VALUES
(6, 1, '2026-07-25 05:29:08', '', 'Approved', '2026-07-24 21:29:08');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` int(11) NOT NULL,
  `po_number` varchar(50) DEFAULT NULL,
  `pr_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `payment_terms` varchar(100) DEFAULT 'Cash on Delivery (COD)',
  `created_by` int(11) DEFAULT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_cost` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_archived` tinyint(4) DEFAULT 0,
  `delivered_date` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `po_number`, `pr_id`, `supplier_id`, `payment_terms`, `created_by`, `supplier_name`, `product_id`, `product_name`, `quantity`, `total_cost`, `status`, `order_date`, `is_archived`, `delivered_date`, `created_at`) VALUES
(22, 'PO-2026-3354', 6, 8, 'Bank Transfer', 1, '', NULL, '', 0, 0.00, 'Fully Received', '2026-07-24 21:29:28', 0, NULL, '2026-07-24 21:29:28');

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `refund_amount` decimal(10,2) NOT NULL,
  `reason` text NOT NULL,
  `returned_by` varchar(50) NOT NULL,
  `date_returned` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `transaction_id` varchar(50) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `sale_date` datetime DEFAULT current_timestamp(),
  `status` enum('Sold','Returned') DEFAULT 'Sold',
  `cost_price` decimal(10,2) DEFAULT 0.00,
  `payment_method` varchar(50) DEFAULT 'Cash'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `transaction_id`, `product_id`, `product_name`, `serial_number`, `quantity`, `total_price`, `sale_date`, `status`, `cost_price`, `payment_method`) VALUES
(75, 'TXN-20260227012840-597', 87, 'NZXT H510', '9863489589', 1, 4000.00, '2026-02-27 01:28:40', 'Sold', 3799.00, 'Cash'),
(76, 'TXN-20260325090230-186', 78, 'RK Royal Kludge RK96', '23476579876987', 1, 5400.00, '2026-03-25 09:02:30', 'Sold', 5000.00, 'Cash'),
(77, 'TXN-20260325090254-503', 70, 'INTEL Core i9-10980XE 3.0GHz Box CPU', '8324758962387', 1, 16000.00, '2026-03-25 09:02:54', 'Sold', 14000.00, 'Cash'),
(78, 'TXN-20260325090325-806', 77, 'Acer Nitro VG240Y 24\" Gaming Monitor', '234567', 1, 6195.00, '2026-03-25 09:03:25', 'Sold', 5649.00, 'Cash'),
(80, 'BUILD-41', 88, 'intel core i5‐12400', 'SN-AX45-9K21-0012', 1, 14000.00, '2026-03-26 09:46:03', 'Sold', 13000.00, 'Cash'),
(81, 'BUILD-41', 89, 'ASUS Prime B660M-A', 'SN-GH90-6X55-7916', 1, 9500.00, '2026-03-26 09:46:03', 'Sold', 8000.00, 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `shipment_items`
--

CREATE TABLE `shipment_items` (
  `id` int(11) NOT NULL,
  `receipt_id` int(11) NOT NULL,
  `po_item_id` int(11) NOT NULL,
  `qty_good` int(11) NOT NULL DEFAULT 0,
  `qty_defective` int(11) NOT NULL DEFAULT 0,
  `subtotal_payable` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipment_items`
--

INSERT INTO `shipment_items` (`id`, `receipt_id`, `po_item_id`, `qty_good`, `qty_defective`, `subtotal_payable`) VALUES
(3, 5, 44, 3, 0, 12000.00),
(4, 5, 45, 2, 0, 3600.00),
(5, 6, 44, 2, 0, 8000.00),
(6, 6, 45, 1, 0, 1800.00);

-- --------------------------------------------------------

--
-- Table structure for table `shipment_receipts`
--

CREATE TABLE `shipment_receipts` (
  `id` int(11) NOT NULL,
  `po_id` int(11) NOT NULL,
  `dr_number` varchar(100) NOT NULL,
  `delivery_date` date NOT NULL,
  `courier_name` varchar(150) DEFAULT NULL,
  `received_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipment_receipts`
--

INSERT INTO `shipment_receipts` (`id`, `po_id`, `dr_number`, `delivery_date`, `courier_name`, `received_by`, `created_at`) VALUES
(4, 22, '457564', '2026-07-24', 'N/A', 1, '2026-07-24 21:29:54'),
(5, 22, '45654', '2026-07-24', 'N/A', 1, '2026-07-24 21:34:09'),
(6, 22, '45364', '2026-07-24', 'N/A', 1, '2026-07-24 21:37:01');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `products_supplied` text DEFAULT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Active',
  `total_spend` decimal(10,2) DEFAULT 0.00,
  `last_order_date` date DEFAULT NULL,
  `is_archived` tinyint(4) DEFAULT 0,
  `phone_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `company_name`, `contact_person`, `email`, `phone`, `address`, `products_supplied`, `date_added`, `status`, `total_spend`, `last_order_date`, `is_archived`, `phone_number`) VALUES
(4, 'PCsale', 'kevin brand', 'kivenbrand@gmail.com', '091237893', 'santa ana, Cagayan de Oro City', 'Peripherals, Cases', '2025-11-30 23:54:55', 'Active', 40000.00, '2025-12-02', 0, NULL),
(6, 'QuantumVista Corp.', 'Aubrey Jade Callister', 'aubrey.callister@gmail.com', '02-8295-4407', 'Luna Ridge Road, General Santos City, South Cotabato', 'Memory, Cooling System', '2025-12-08 17:55:28', 'Active', 15000.00, '2025-12-09', 0, NULL),
(7, 'BlueTitan Enterprises', 'Felix Orion Hale', 'felix.hale@gmail.com', '02-6749-1284', 'Harborview Lane, Bacolod City, Negros Occidental', 'Storage, Case, Processor ', '2025-12-08 17:56:49', 'Active', 0.00, '0000-00-00', 0, NULL),
(8, 'Everline Global Services', 'Keira Lynn Marston', 'sales@everline.com', '02-5430-4444', 'Purok 5, Gusa, Cagayan de Oro City', 'Grapics Card, Memory, Storage', '2025-12-08 17:58:41', 'Active', 0.00, '0000-00-00', 0, '0917-123-4567'),
(12, 'cloud', 'cloudex', 'logu.balacuit.coc@phinmaed.com', '9678707409', 'San Juan 2', 'Processor', '2026-03-31 02:27:38', 'Inactive', 0.00, '0000-00-00', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) DEFAULT 'PC Project',
  `company_address` text DEFAULT NULL,
  `company_phone` varchar(50) DEFAULT NULL,
  `company_email` varchar(100) DEFAULT NULL,
  `currency_symbol` varchar(10) DEFAULT '₱',
  `tax_rate` decimal(5,2) DEFAULT 0.00,
  `low_stock_threshold` int(11) DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `company_name`, `company_address`, `company_phone`, `company_email`, `currency_symbol`, `tax_rate`, `low_stock_threshold`) VALUES
(1, 'PC Project', 'Cagayan de Oro City, Philippines', '0917-123-4567', 'admin@pcproject.com', '₱', 0.00, 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `role` varchar(20) NOT NULL,
  `status` varchar(20) DEFAULT 'Active',
  `full_name` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `last_active` timestamp NULL DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `name`, `role`, `status`, `full_name`, `email`, `last_active`, `login_attempts`, `locked_until`, `avatar`) VALUES
(1, 'admin', '$2y$10$2eHKIXzb8LIaj9J1cJTg.Ox5EN96u1G5qIi3iH7gKMKKrjBZTMvF6', NULL, 'admin', 'Active', 'Cloud', 'admin@pcproject.com', '2026-07-25 04:31:42', 0, NULL, 'user_1_1765333106.webp'),
(2, 'op_manager', '$2y$10$yv8Kis9eNn4o0uU8/iTdYOGKmQ3ETWlZVqtQrN5BkhMmxv62UoIS.', NULL, 'operation_manager', 'Active', 'Operation Manager', 'branch@pcproject.com', '2026-06-07 06:06:07', 0, NULL, 'user_2_1765333911.png'),
(3, 'sales', '$2y$10$5UzhXIBiBTTCg1F2DKCcM.NrWN5EAmUMqLYUVddKQ38DLz0O7P8ea', NULL, 'sales_associate', 'Active', 'Sales Associate', 'sales@pcproject.com', '2026-03-31 06:48:50', 0, NULL, 'user_3_1765333631.webp'),
(5, 'cashier', '$2y$10$76mZy8rpktetri1RJPPmxuk86Ce1t8zsEb9ScMPWEIO2JRl9fQ6cG', 'Cashier One', 'cashier', 'Active', 'Cashier', 'cashier1@pcproject.com', '2026-02-03 11:06:20', 0, NULL, 'default.png'),
(6, 'sales2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sales Assoc 2', 'sales_associate', 'Active', 'Sales_associate', 'sales2@pcproject.com', '2026-02-03 11:06:01', 0, NULL, 'default.png'),
(8, 'cloudex147', '$2y$10$BxD0OsFRRdUnZ2CUAGeH5Ot5QHbvYllmHsh30XxBSOFO3gOISvXki', NULL, '', 'Active', 'lorenz cloud', 'znerol147@gmail.com', '2026-06-07 06:23:34', 0, NULL, 'customer_8_1771791315.png'),
(9, 'inventory', '$2y$10$h5UaY7MVUYLTD6/xxfSvEeZRphN93/NLLjAbIuA/lb.PIqyb2Fo0O', NULL, 'inventory_manager', 'Active', 'Inventory Manager', 'Inventory@gmail.com', '2026-03-31 10:41:39', 0, NULL, NULL),
(10, 'krill', '$2y$10$0Gzhytlq5qkPS2E6ziDHH.3xTs3AGP8z1G1my6GyHKXXClGZf7Yfa', NULL, 'customer', 'Active', 'krill zel', 'logu.balacuit.coc@phinmaed.com', NULL, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warranty_claims`
--

CREATE TABLE `warranty_claims` (
  `id` int(11) NOT NULL,
  `transaction_id` varchar(50) NOT NULL,
  `product_id` int(11) NOT NULL,
  `serial_number` varchar(100) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `claim_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending Examination','Defect Verified','Rejected','Resolved') DEFAULT 'Pending Examination',
  `technician` varchar(100) DEFAULT NULL,
  `tech_notes` text DEFAULT NULL,
  `final_defect_reason` text DEFAULT NULL,
  `processed_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warranty_claims`
--

INSERT INTO `warranty_claims` (`id`, `transaction_id`, `product_id`, `serial_number`, `customer_name`, `claim_date`, `status`, `technician`, `tech_notes`, `final_defect_reason`, `processed_by`) VALUES
(3, 'TXN-20260226161826-718', 87, '98734895790', 'Lorenz Cloud', '2026-02-26 18:49:37', 'Resolved', 'Cloud', 'dead on arrival', 'new unit\n\n[SYSTEM: Swapped with new unit SN: 27364589. Old item marked as Defective.]', 1),
(4, 'quote-36', 69, '76278364923698', 'lorenz cloud', '2026-02-27 01:09:46', 'Resolved', 'Cloud', 'capacitor blown', 'customer given new unit\n\n[SYSTEM: Swapped with new unit SN: 92364789623784. Old item marked as Defective.]', 1),
(5, 'QUOTE-41', 88, 'SN-AX45-9K21-0012', 'lorenz cloud', '2026-03-26 09:47:40', 'Resolved', 'Cloud', 'capacitor blown', 'customer given unit\n\n[SYSTEM: Swapped with new unit SN: SN-BT73-4F88-1025. Old item marked as Defective.]', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_audit_user` (`user_id`);

--
-- Indexes for table `build_items`
--
ALTER TABLE `build_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bi_build` (`build_id`),
  ADD KEY `fk_bi_product` (`product_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_client_user` (`user_id`);

--
-- Indexes for table `custom_builds`
--
ALTER TABLE `custom_builds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_build_client` (`client_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inventory_supplier` (`supplier_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `po_items`
--
ALTER TABLE `po_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `po_receiving`
--
ALTER TABLE `po_receiving`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`);

--
-- Indexes for table `po_requests`
--
ALTER TABLE `po_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_serials`
--
ALTER TABLE `product_serials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_serial_product` (`product_id`);

--
-- Indexes for table `pr_items`
--
ALTER TABLE `pr_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`);

--
-- Indexes for table `pr_requests`
--
ALTER TABLE `pr_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_po_product` (`product_id`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_returns_sale` (`sale_id`),
  ADD KEY `fk_returns_product` (`product_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sales_product` (`product_id`);

--
-- Indexes for table `shipment_items`
--
ALTER TABLE `shipment_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receipt_id` (`receipt_id`),
  ADD KEY `po_item_id` (`po_item_id`);

--
-- Indexes for table `shipment_receipts`
--
ALTER TABLE `shipment_receipts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `po_id` (`po_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warranty_claims`
--
ALTER TABLE `warranty_claims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_warranty_product` (`product_id`),
  ADD KEY `fk_warranty_user` (`processed_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1452;

--
-- AUTO_INCREMENT for table `build_items`
--
ALTER TABLE `build_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=336;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `custom_builds`
--
ALTER TABLE `custom_builds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `po_items`
--
ALTER TABLE `po_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `po_receiving`
--
ALTER TABLE `po_receiving`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `po_requests`
--
ALTER TABLE `po_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `product_serials`
--
ALTER TABLE `product_serials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=268;

--
-- AUTO_INCREMENT for table `pr_items`
--
ALTER TABLE `pr_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pr_requests`
--
ALTER TABLE `pr_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `shipment_items`
--
ALTER TABLE `shipment_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shipment_receipts`
--
ALTER TABLE `shipment_receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `warranty_claims`
--
ALTER TABLE `warranty_claims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `build_items`
--
ALTER TABLE `build_items`
  ADD CONSTRAINT `build_items_ibfk_1` FOREIGN KEY (`build_id`) REFERENCES `custom_builds` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_bi_build` FOREIGN KEY (`build_id`) REFERENCES `custom_builds` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bi_product` FOREIGN KEY (`product_id`) REFERENCES `inventory` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `fk_client_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `custom_builds`
--
ALTER TABLE `custom_builds`
  ADD CONSTRAINT `fk_build_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `fk_inventory_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `po_items`
--
ALTER TABLE `po_items`
  ADD CONSTRAINT `po_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `inventory` (`id`);

--
-- Constraints for table `po_receiving`
--
ALTER TABLE `po_receiving`
  ADD CONSTRAINT `po_receiving_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `po_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_serials`
--
ALTER TABLE `product_serials`
  ADD CONSTRAINT `fk_serial_product` FOREIGN KEY (`product_id`) REFERENCES `inventory` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `product_serials_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `inventory` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pr_items`
--
ALTER TABLE `pr_items`
  ADD CONSTRAINT `pr_items_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `pr_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `fk_po_product` FOREIGN KEY (`product_id`) REFERENCES `inventory` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `fk_returns_product` FOREIGN KEY (`product_id`) REFERENCES `inventory` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_returns_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_product` FOREIGN KEY (`product_id`) REFERENCES `inventory` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `shipment_items`
--
ALTER TABLE `shipment_items`
  ADD CONSTRAINT `shipment_items_ibfk_1` FOREIGN KEY (`receipt_id`) REFERENCES `shipment_receipts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `shipment_items_ibfk_2` FOREIGN KEY (`po_item_id`) REFERENCES `po_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shipment_receipts`
--
ALTER TABLE `shipment_receipts`
  ADD CONSTRAINT `shipment_receipts_ibfk_1` FOREIGN KEY (`po_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `warranty_claims`
--
ALTER TABLE `warranty_claims`
  ADD CONSTRAINT `fk_warranty_product` FOREIGN KEY (`product_id`) REFERENCES `inventory` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_warranty_user` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
