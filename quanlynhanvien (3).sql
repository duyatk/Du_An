-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 29, 2025 lúc 01:05 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `quanlynhanvien`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `backups`
--

CREATE TABLE `backups` (
  `id` int(11) NOT NULL,
  `backup_name` varchar(255) NOT NULL,
  `backup_path` varchar(255) NOT NULL,
  `backup_size` int(11) NOT NULL,
  `backup_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `backups`
--

INSERT INTO `backups` (`id`, `backup_name`, `backup_path`, `backup_size`, `backup_date`) VALUES
(1, 'Sao lưu thủ công 27/04/2025 04:23:24', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-04-27_145747.sql', 17873, '2025-04-27 14:57:47'),
(2, 'Sao lưu thủ công 30/04/2025 23:48:15', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-04-30_234819.sql', 18295, '2025-04-30 23:48:19'),
(3, 'Tự động sao lưu 2025-05-01 02:33:10', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-01_023310.sql', 18456, '2025-05-01 02:33:10'),
(4, 'Sao lưu thủ công 03/05/2025 02:27:30', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-03_022734.sql', 13846, '2025-05-03 02:27:34'),
(5, 'Sao lưu thủ công 12/05/2025 02:55:30', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-12_025533.sql', 17945, '2025-05-12 02:55:34'),
(6, 'Sao lưu thủ công 15/05/2025 14:38:45', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-15_143852.sql', 22443, '2025-05-15 14:38:52'),
(7, 'Sao lưu thủ công 17/05/2025 04:14:42', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-17_041445.sql', 27255, '2025-05-17 04:14:45'),
(8, 'Tự động sao lưu 2025-05-18 10:02:56', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-18_100256.sql', 29228, '2025-05-18 10:02:56'),
(9, 'Tự động sao lưu 2025-05-27 10:25:36', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-27_102536.sql', 29831, '2025-05-27 10:25:36'),
(10, 'Tự động sao lưu 2025-05-27 10:25:46', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-27_102546.sql', 29991, '2025-05-27 10:25:46'),
(11, 'Tự động sao lưu 2025-05-27 23:00:01', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-27_230000.sql', 30151, '2025-05-27 23:00:01'),
(12, 'Tự động sao lưu 2025-05-28 23:00:02', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-28_230001.sql', 50170, '2025-05-28 23:00:02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bangluongthang`
--

CREATE TABLE `bangluongthang` (
  `MaBangLuong` varchar(20) NOT NULL,
  `MaNV` varchar(10) NOT NULL,
  `Thang` varchar(2) NOT NULL,
  `Nam` varchar(4) NOT NULL,
  `LuongCoBan` decimal(15,2) NOT NULL,
  `NgayCongThucTe` decimal(5,1) NOT NULL,
  `LuongTheoNgayCong` decimal(15,2) NOT NULL,
  `GioTangCa` decimal(5,1) NOT NULL,
  `LuongTangCa` decimal(15,2) NOT NULL,
  `PhuCap` decimal(15,2) NOT NULL,
  `Thuong` decimal(15,2) NOT NULL,
  `Phat` decimal(15,2) NOT NULL,
  `BHXH` decimal(15,2) NOT NULL,
  `BHYT` decimal(15,2) NOT NULL,
  `ThueTNCN` decimal(15,2) NOT NULL,
  `ThucLanh` decimal(15,2) NOT NULL,
  `NgayCapNhat` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chamcong`
--

CREATE TABLE `chamcong` (
  `macc` varchar(20) NOT NULL,
  `MaNV` varchar(10) DEFAULT NULL,
  `Ngay` date NOT NULL,
  `GioVao` time DEFAULT NULL,
  `GioRa` time DEFAULT NULL,
  `GioTangCa` decimal(5,2) DEFAULT NULL,
  `SoGioLam` decimal(5,2) DEFAULT NULL,
  `TrangThai` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `GhiChu` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `HinhAnhVao` varchar(255) DEFAULT NULL,
  `HinhAnhRa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chamcong`
--

INSERT INTO `chamcong` (`macc`, `MaNV`, `Ngay`, `GioVao`, `GioRa`, `GioTangCa`, `SoGioLam`, `TrangThai`, `GhiChu`, `HinhAnhVao`, `HinhAnhRa`) VALUES
('CC2025050103', 'HPSF002', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050104', 'HPSF003', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050105', 'HPSF004', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050106', 'HPSF005', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050107', 'HPSF006', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050108', 'HPSF008', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050109', 'HPSF009', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050110', 'HPSF010', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050111', 'HPSF011', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050112', 'HPSF012', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050113', 'HPSF013', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050114', 'HPSF014', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050115', 'HPSF015', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050116', 'HPSF016', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050117', 'HPSF017', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050118', 'HPSF018', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050119', 'HPSF019', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050120', 'HPSF020', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050121', 'HPSF021', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050122', 'HPSF022', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050123', 'HPSF023', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050124', 'HPSF024', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050125', 'HPSF025', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_01', '90504', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_02', 'HPSF001', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_03', 'HPSF002', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_04', 'HPSF003', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_05', 'HPSF004', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_06', 'HPSF005', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_07', 'HPSF006', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_08', 'HPSF008', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_09', 'HPSF009', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_10', 'HPSF010', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_11', 'HPSF011', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_12', 'HPSF012', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_13', 'HPSF013', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_14', 'HPSF014', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_15', 'HPSF015', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_16', 'HPSF016', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_17', 'HPSF017', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_18', 'HPSF018', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_19', 'HPSF019', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_20', 'HPSF020', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_21', 'HPSF021', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_22', 'HPSF022', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_23', 'HPSF023', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_24', 'HPSF024', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC20250501_25', 'HPSF025', '2025-05-01', NULL, NULL, NULL, NULL, 'Nghỉ lễ', 'Ngày Quốc tế Lao động', NULL, NULL),
('CC2025050201', '90504', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050202', 'HPSF001', '2025-05-02', '08:05:00', '17:15:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050203', 'HPSF002', '2025-05-02', '07:55:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050204', 'HPSF003', '2025-05-02', '08:10:00', '17:05:00', 0.00, 8.00, 'Đi muộn - Đã hoàn thành', 'Đi muộn 10 phút', NULL, NULL),
('CC2025050205', 'HPSF004', '2025-05-02', '08:00:00', '18:30:00', 1.50, 9.50, 'Đã hoàn thành', 'Tăng ca', NULL, NULL),
('CC2025050206', 'HPSF005', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050207', 'HPSF006', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050208', 'HPSF008', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050209', 'HPSF009', '2025-05-02', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', 'Giám đốc', NULL, NULL),
('CC2025050210', 'HPSF010', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050211', 'HPSF011', '2025-05-02', '08:00:00', '19:00:00', 2.00, 10.00, 'Đã hoàn thành', 'Tăng ca kiểm toán', NULL, NULL),
('CC2025050212', 'HPSF012', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050213', 'HPSF013', '2025-05-02', '08:15:00', '17:00:00', 0.00, 7.75, 'Đi muộn - Đã hoàn thành', 'Đi muộn 15 phút', NULL, NULL),
('CC2025050214', 'HPSF014', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050215', 'HPSF015', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050216', 'HPSF016', '2025-05-02', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép cá nhân', NULL, NULL),
('CC2025050217', 'HPSF017', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050218', 'HPSF018', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050219', 'HPSF019', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050220', 'HPSF020', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050221', 'HPSF021', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050222', 'HPSF022', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050223', 'HPSF023', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050224', 'HPSF024', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050225', 'HPSF025', '2025-05-02', '08:30:00', '16:30:00', 0.00, 7.00, 'Đi muộn - Về sớm', 'Đi muộn 30 phút, về sớm 30 phút', NULL, NULL),
('CC20250502_01', '90504', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_02', 'HPSF001', '2025-05-02', '08:05:00', '17:15:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_03', 'HPSF002', '2025-05-02', '07:55:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_04', 'HPSF003', '2025-05-02', '08:10:00', '17:05:00', 0.00, 8.00, 'Đi muộn - Đã hoàn thành', 'Đi muộn 10 phút', NULL, NULL),
('CC20250502_05', 'HPSF004', '2025-05-02', '08:00:00', '18:30:00', 1.50, 9.50, 'Đã hoàn thành', 'Tăng ca', NULL, NULL),
('CC20250502_06', 'HPSF005', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_07', 'HPSF006', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_08', 'HPSF008', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_09', 'HPSF009', '2025-05-02', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', 'Giám đốc', NULL, NULL),
('CC20250502_10', 'HPSF010', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_11', 'HPSF011', '2025-05-02', '08:00:00', '19:00:00', 2.00, 10.00, 'Đã hoàn thành', 'Tăng ca kiểm toán', NULL, NULL),
('CC20250502_12', 'HPSF012', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_13', 'HPSF013', '2025-05-02', '08:15:00', '17:00:00', 0.00, 7.75, 'Đi muộn - Đã hoàn thành', 'Đi muộn 15 phút', NULL, NULL),
('CC20250502_14', 'HPSF014', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_15', 'HPSF015', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_16', 'HPSF016', '2025-05-02', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép cá nhân', NULL, NULL),
('CC20250502_17', 'HPSF017', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_18', 'HPSF018', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_19', 'HPSF019', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_20', 'HPSF020', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_21', 'HPSF021', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_22', 'HPSF022', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_23', 'HPSF023', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_24', 'HPSF024', '2025-05-02', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250502_25', 'HPSF025', '2025-05-02', '08:30:00', '16:30:00', 0.00, 7.00, 'Đi muộn - Về sớm', 'Đi muộn 30 phút, về sớm 30 phút', NULL, NULL),
('CC2025050503', 'HPSF002', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050504', 'HPSF003', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050505', 'HPSF004', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050506', 'HPSF005', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050507', 'HPSF006', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050508', 'HPSF008', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050509', 'HPSF009', '2025-05-05', '07:30:00', '18:00:00', 0.00, 9.50, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050510', 'HPSF010', '2025-05-05', '08:00:00', '19:00:00', 2.00, 10.00, 'Đã hoàn thành', 'Tăng ca dự án', NULL, NULL),
('CC2025050511', 'HPSF011', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050512', 'HPSF012', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050513', 'HPSF013', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050514', 'HPSF014', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050515', 'HPSF015', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050516', 'HPSF016', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050517', 'HPSF017', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050518', 'HPSF018', '2025-05-05', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Không phép', NULL, NULL),
('CC2025050519', 'HPSF019', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050520', 'HPSF020', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050521', 'HPSF021', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050522', 'HPSF022', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050523', 'HPSF023', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050524', 'HPSF024', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050525', 'HPSF025', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_01', '90504', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_02', 'HPSF001', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_03', 'HPSF002', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_04', 'HPSF003', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_05', 'HPSF004', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_06', 'HPSF005', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_07', 'HPSF006', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_08', 'HPSF008', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_09', 'HPSF009', '2025-05-05', '07:30:00', '18:00:00', 0.00, 9.50, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_10', 'HPSF010', '2025-05-05', '08:00:00', '19:00:00', 2.00, 10.00, 'Đã hoàn thành', 'Tăng ca dự án', NULL, NULL),
('CC20250505_11', 'HPSF011', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_12', 'HPSF012', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_13', 'HPSF013', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_14', 'HPSF014', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_15', 'HPSF015', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_16', 'HPSF016', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_17', 'HPSF017', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_18', 'HPSF018', '2025-05-05', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Không phép', NULL, NULL),
('CC20250505_19', 'HPSF019', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_20', 'HPSF020', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_21', 'HPSF021', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_22', 'HPSF022', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_23', 'HPSF023', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_24', 'HPSF024', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250505_25', 'HPSF025', '2025-05-05', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050603', 'HPSF002', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050604', 'HPSF003', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050605', 'HPSF004', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050606', 'HPSF005', '2025-05-06', '08:20:00', '17:00:00', 0.00, 7.67, 'Đi muộn - Đã hoàn thành', 'Đi muộn 20 phút', NULL, NULL),
('CC2025050607', 'HPSF006', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050608', 'HPSF008', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050609', 'HPSF009', '2025-05-06', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050610', 'HPSF010', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050611', 'HPSF011', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050612', 'HPSF012', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050613', 'HPSF013', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050614', 'HPSF014', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050615', 'HPSF015', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050616', 'HPSF016', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050617', 'HPSF017', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050618', 'HPSF018', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050619', 'HPSF019', '2025-05-06', '08:00:00', '18:30:00', 1.50, 9.50, 'Đã hoàn thành', 'Tăng ca', NULL, NULL),
('CC2025050620', 'HPSF020', '2025-05-06', NULL, NULL, NULL, NULL, 'Nghỉ ốm', 'Nghỉ ốm có giấy', NULL, NULL),
('CC2025050621', 'HPSF021', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050622', 'HPSF022', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050623', 'HPSF023', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050624', 'HPSF024', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050625', 'HPSF025', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_01', '90504', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_02', 'HPSF001', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_03', 'HPSF002', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_04', 'HPSF003', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_05', 'HPSF004', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_06', 'HPSF005', '2025-05-06', '08:20:00', '17:00:00', 0.00, 7.67, 'Đi muộn - Đã hoàn thành', 'Đi muộn 20 phút', NULL, NULL),
('CC20250506_07', 'HPSF006', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_08', 'HPSF008', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_09', 'HPSF009', '2025-05-06', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_10', 'HPSF010', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_11', 'HPSF011', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_12', 'HPSF012', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_13', 'HPSF013', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_14', 'HPSF014', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_15', 'HPSF015', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_16', 'HPSF016', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_17', 'HPSF017', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_18', 'HPSF018', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_19', 'HPSF019', '2025-05-06', '08:00:00', '18:30:00', 1.50, 9.50, 'Đã hoàn thành', 'Tăng ca', NULL, NULL),
('CC20250506_20', 'HPSF020', '2025-05-06', NULL, NULL, NULL, NULL, 'Nghỉ ốm', 'Nghỉ ốm có giấy', NULL, NULL),
('CC20250506_21', 'HPSF021', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_22', 'HPSF022', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_23', 'HPSF023', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_24', 'HPSF024', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250506_25', 'HPSF025', '2025-05-06', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050703', 'HPSF002', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050704', 'HPSF003', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050705', 'HPSF004', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050706', 'HPSF005', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050707', 'HPSF006', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050708', 'HPSF008', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050709', 'HPSF009', '2025-05-07', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050710', 'HPSF010', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050711', 'HPSF011', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050712', 'HPSF012', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050713', 'HPSF013', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050714', 'HPSF014', '2025-05-07', '08:00:00', '20:00:00', 3.00, 11.00, 'Đã hoàn thành', 'Tăng ca khẩn cấp', NULL, NULL),
('CC2025050715', 'HPSF015', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050716', 'HPSF016', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050717', 'HPSF017', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050718', 'HPSF018', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050719', 'HPSF019', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050720', 'HPSF020', '2025-05-07', NULL, NULL, NULL, NULL, 'Nghỉ ốm', 'Nghỉ ốm có giấy', NULL, NULL),
('CC2025050721', 'HPSF021', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050722', 'HPSF022', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050723', 'HPSF023', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050724', 'HPSF024', '2025-05-07', NULL, NULL, NULL, NULL, 'Công tác', 'Đi công tác', NULL, NULL),
('CC2025050725', 'HPSF025', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_01', '90504', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_02', 'HPSF001', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_03', 'HPSF002', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_04', 'HPSF003', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_05', 'HPSF004', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_06', 'HPSF005', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_07', 'HPSF006', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_08', 'HPSF008', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_09', 'HPSF009', '2025-05-07', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_10', 'HPSF010', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_11', 'HPSF011', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_12', 'HPSF012', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_13', 'HPSF013', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_14', 'HPSF014', '2025-05-07', '08:00:00', '20:00:00', 3.00, 11.00, 'Đã hoàn thành', 'Tăng ca khẩn cấp', NULL, NULL),
('CC20250507_15', 'HPSF015', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_16', 'HPSF016', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_17', 'HPSF017', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_18', 'HPSF018', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_19', 'HPSF019', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_20', 'HPSF020', '2025-05-07', NULL, NULL, NULL, NULL, 'Nghỉ ốm', 'Nghỉ ốm có giấy', NULL, NULL),
('CC20250507_21', 'HPSF021', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_22', 'HPSF022', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_23', 'HPSF023', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250507_24', 'HPSF024', '2025-05-07', NULL, NULL, NULL, NULL, 'Công tác', 'Đi công tác', NULL, NULL),
('CC20250507_25', 'HPSF025', '2025-05-07', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050803', 'HPSF002', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050804', 'HPSF003', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050805', 'HPSF004', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050806', 'HPSF005', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050807', 'HPSF006', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050808', 'HPSF008', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050809', 'HPSF009', '2025-05-08', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050810', 'HPSF010', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050811', 'HPSF011', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050812', 'HPSF012', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050813', 'HPSF013', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050814', 'HPSF014', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050815', 'HPSF015', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050816', 'HPSF016', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050817', 'HPSF017', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050818', 'HPSF018', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050819', 'HPSF019', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050820', 'HPSF020', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050821', 'HPSF021', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050822', 'HPSF022', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050823', 'HPSF023', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050824', 'HPSF024', '2025-05-08', NULL, NULL, NULL, NULL, 'Công tác', 'Đi công tác', NULL, NULL),
('CC2025050825', 'HPSF025', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_01', '90504', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_02', 'HPSF001', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_03', 'HPSF002', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_04', 'HPSF003', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_05', 'HPSF004', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_06', 'HPSF005', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_07', 'HPSF006', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_08', 'HPSF008', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_09', 'HPSF009', '2025-05-08', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_10', 'HPSF010', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_11', 'HPSF011', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_12', 'HPSF012', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_13', 'HPSF013', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_14', 'HPSF014', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_15', 'HPSF015', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_16', 'HPSF016', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_17', 'HPSF017', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_18', 'HPSF018', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_19', 'HPSF019', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_20', 'HPSF020', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_21', 'HPSF021', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_22', 'HPSF022', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_23', 'HPSF023', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250508_24', 'HPSF024', '2025-05-08', NULL, NULL, NULL, NULL, 'Công tác', 'Đi công tác', NULL, NULL),
('CC20250508_25', 'HPSF025', '2025-05-08', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050903', 'HPSF002', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050904', 'HPSF003', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050905', 'HPSF004', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050906', 'HPSF005', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050907', 'HPSF006', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050908', 'HPSF008', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050909', 'HPSF009', '2025-05-09', '07:30:00', '17:00:00', 0.00, 8.50, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050910', 'HPSF010', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050911', 'HPSF011', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050912', 'HPSF012', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050913', 'HPSF013', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050914', 'HPSF014', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050915', 'HPSF015', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050916', 'HPSF016', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050917', 'HPSF017', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050918', 'HPSF018', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050919', 'HPSF019', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050920', 'HPSF020', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050921', 'HPSF021', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050922', 'HPSF022', '2025-05-09', '08:35:00', '17:00:00', 0.00, 7.42, 'Đi muộn - Đã hoàn thành', 'Đi muộn 35 phút', NULL, NULL),
('CC2025050923', 'HPSF023', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050924', 'HPSF024', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025050925', 'HPSF025', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_01', '90504', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_02', 'HPSF001', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_03', 'HPSF002', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_04', 'HPSF003', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_05', 'HPSF004', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_06', 'HPSF005', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_07', 'HPSF006', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_08', 'HPSF008', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_09', 'HPSF009', '2025-05-09', '07:30:00', '17:00:00', 0.00, 8.50, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_10', 'HPSF010', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_11', 'HPSF011', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_12', 'HPSF012', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_13', 'HPSF013', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_14', 'HPSF014', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_15', 'HPSF015', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_16', 'HPSF016', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_17', 'HPSF017', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_18', 'HPSF018', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_19', 'HPSF019', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_20', 'HPSF020', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_21', 'HPSF021', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_22', 'HPSF022', '2025-05-09', '08:35:00', '17:00:00', 0.00, 7.42, 'Đi muộn - Đã hoàn thành', 'Đi muộn 35 phút', NULL, NULL),
('CC20250509_23', 'HPSF023', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_24', 'HPSF024', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250509_25', 'HPSF025', '2025-05-09', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051203', 'HPSF002', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051204', 'HPSF003', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051205', 'HPSF004', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051206', 'HPSF005', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051207', 'HPSF006', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051208', 'HPSF008', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051209', 'HPSF009', '2025-05-12', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051210', 'HPSF010', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051211', 'HPSF011', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051212', 'HPSF012', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051213', 'HPSF013', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051214', 'HPSF014', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051215', 'HPSF015', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051216', 'HPSF016', '2025-05-12', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép năm', NULL, NULL),
('CC2025051217', 'HPSF017', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051218', 'HPSF018', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051219', 'HPSF019', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051220', 'HPSF020', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051221', 'HPSF021', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051222', 'HPSF022', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051223', 'HPSF023', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051224', 'HPSF024', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051225', 'HPSF025', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_01', '90504', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_02', 'HPSF001', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_03', 'HPSF002', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_04', 'HPSF003', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_05', 'HPSF004', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_06', 'HPSF005', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_07', 'HPSF006', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_08', 'HPSF008', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_09', 'HPSF009', '2025-05-12', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_10', 'HPSF010', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_11', 'HPSF011', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_12', 'HPSF012', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_13', 'HPSF013', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_14', 'HPSF014', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_15', 'HPSF015', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_16', 'HPSF016', '2025-05-12', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép năm', NULL, NULL),
('CC20250512_17', 'HPSF017', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_18', 'HPSF018', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_19', 'HPSF019', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_20', 'HPSF020', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_21', 'HPSF021', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_22', 'HPSF022', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_23', 'HPSF023', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_24', 'HPSF024', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250512_25', 'HPSF025', '2025-05-12', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051303', 'HPSF002', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051304', 'HPSF003', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051305', 'HPSF004', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051306', 'HPSF005', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051307', 'HPSF006', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051308', 'HPSF008', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051309', 'HPSF009', '2025-05-13', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051310', 'HPSF010', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051311', 'HPSF011', '2025-05-13', '08:00:00', '19:30:00', 2.50, 10.50, 'Đã hoàn thành', 'Tăng ca báo cáo tài chính', NULL, NULL),
('CC2025051312', 'HPSF012', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051313', 'HPSF013', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051314', 'HPSF014', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051315', 'HPSF015', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051316', 'HPSF016', '2025-05-13', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép năm', NULL, NULL),
('CC2025051317', 'HPSF017', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051318', 'HPSF018', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051319', 'HPSF019', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051320', 'HPSF020', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051321', 'HPSF021', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051322', 'HPSF022', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051323', 'HPSF023', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051324', 'HPSF024', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051325', 'HPSF025', '2025-05-13', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Không phép', NULL, NULL),
('CC20250513_01', '90504', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_02', 'HPSF001', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_03', 'HPSF002', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_04', 'HPSF003', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_05', 'HPSF004', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_06', 'HPSF005', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_07', 'HPSF006', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_08', 'HPSF008', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_09', 'HPSF009', '2025-05-13', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_10', 'HPSF010', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_11', 'HPSF011', '2025-05-13', '08:00:00', '19:30:00', 2.50, 10.50, 'Đã hoàn thành', 'Tăng ca báo cáo tài chính', NULL, NULL),
('CC20250513_12', 'HPSF012', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_13', 'HPSF013', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_14', 'HPSF014', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_15', 'HPSF015', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_16', 'HPSF016', '2025-05-13', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép năm', NULL, NULL),
('CC20250513_17', 'HPSF017', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_18', 'HPSF018', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_19', 'HPSF019', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_20', 'HPSF020', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_21', 'HPSF021', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_22', 'HPSF022', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_23', 'HPSF023', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_24', 'HPSF024', '2025-05-13', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250513_25', 'HPSF025', '2025-05-13', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Không phép', NULL, NULL),
('CC2025051403', 'HPSF002', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051404', 'HPSF003', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051405', 'HPSF004', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051406', 'HPSF005', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051407', 'HPSF006', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051408', 'HPSF008', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL);
INSERT INTO `chamcong` (`macc`, `MaNV`, `Ngay`, `GioVao`, `GioRa`, `GioTangCa`, `SoGioLam`, `TrangThai`, `GhiChu`, `HinhAnhVao`, `HinhAnhRa`) VALUES
('CC2025051409', 'HPSF009', '2025-05-14', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051410', 'HPSF010', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051411', 'HPSF011', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051412', 'HPSF012', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051413', 'HPSF013', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051414', 'HPSF014', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051415', 'HPSF015', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051416', 'HPSF016', '2025-05-14', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép năm', NULL, NULL),
('CC2025051417', 'HPSF017', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051418', 'HPSF018', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051419', 'HPSF019', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051420', 'HPSF020', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051421', 'HPSF021', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051422', 'HPSF022', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051423', 'HPSF023', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051424', 'HPSF024', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051425', 'HPSF025', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_01', '90504', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_02', 'HPSF001', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_03', 'HPSF002', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_04', 'HPSF003', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_05', 'HPSF004', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_06', 'HPSF005', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_07', 'HPSF006', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_08', 'HPSF008', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_09', 'HPSF009', '2025-05-14', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_10', 'HPSF010', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_11', 'HPSF011', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_12', 'HPSF012', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_13', 'HPSF013', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_14', 'HPSF014', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_15', 'HPSF015', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_16', 'HPSF016', '2025-05-14', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép năm', NULL, NULL),
('CC20250514_17', 'HPSF017', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_18', 'HPSF018', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_19', 'HPSF019', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_20', 'HPSF020', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_21', 'HPSF021', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_22', 'HPSF022', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_23', 'HPSF023', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_24', 'HPSF024', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250514_25', 'HPSF025', '2025-05-14', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051503', 'HPSF002', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051508', 'HPSF008', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051509', 'HPSF009', '2025-05-15', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051510', 'HPSF010', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051511', 'HPSF011', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051512', 'HPSF012', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051513', 'HPSF013', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051514', 'HPSF014', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051515', 'HPSF015', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051516', 'HPSF016', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051517', 'HPSF017', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051518', 'HPSF018', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051519', 'HPSF019', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051520', 'HPSF020', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051521', 'HPSF021', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051522', 'HPSF022', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051523', 'HPSF023', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051524', 'HPSF024', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051525', 'HPSF025', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_01', '90504', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_02', 'HPSF001', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_03', 'HPSF002', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_08', 'HPSF008', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_09', 'HPSF009', '2025-05-15', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_10', 'HPSF010', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_11', 'HPSF011', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_12', 'HPSF012', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_13', 'HPSF013', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_14', 'HPSF014', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_15', 'HPSF015', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_16', 'HPSF016', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_17', 'HPSF017', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_18', 'HPSF018', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_19', 'HPSF019', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_20', 'HPSF020', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_21', 'HPSF021', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_22', 'HPSF022', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_23', 'HPSF023', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_24', 'HPSF024', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250515_25', 'HPSF025', '2025-05-15', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051603', 'HPSF002', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051604', 'HPSF004', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051605', 'HPSF005', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051607', 'HPSF007', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051608', 'HPSF008', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051609', 'HPSF009', '2025-05-16', '07:30:00', '17:00:00', 0.00, 8.50, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051610', 'HPSF010', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051611', 'HPSF011', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051612', 'HPSF012', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051613', 'HPSF013', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051614', 'HPSF014', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051615', 'HPSF015', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051616', 'HPSF016', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051617', 'HPSF017', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051618', 'HPSF018', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051619', 'HPSF019', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051620', 'HPSF020', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051621', 'HPSF021', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051622', 'HPSF022', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051623', 'HPSF023', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051624', 'HPSF024', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051625', 'HPSF025', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_01', '90504', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_02', 'HPSF001', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_03', 'HPSF002', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_04', 'HPSF004', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_05', 'HPSF005', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_07', 'HPSF007', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_08', 'HPSF008', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_09', 'HPSF009', '2025-05-16', '07:30:00', '17:00:00', 0.00, 8.50, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_10', 'HPSF010', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_11', 'HPSF011', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_12', 'HPSF012', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_13', 'HPSF013', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_14', 'HPSF014', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_15', 'HPSF015', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_16', 'HPSF016', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_17', 'HPSF017', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_18', 'HPSF018', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_19', 'HPSF019', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_20', 'HPSF020', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_21', 'HPSF021', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_22', 'HPSF022', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_23', 'HPSF023', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_24', 'HPSF024', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250516_25', 'HPSF025', '2025-05-16', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051903', 'HPSF002', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051904', 'HPSF003', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051905', 'HPSF004', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051906', 'HPSF005', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051907', 'HPSF007', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051908', 'HPSF008', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051909', 'HPSF009', '2025-05-19', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051910', 'HPSF010', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051911', 'HPSF011', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051912', 'HPSF012', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051913', 'HPSF013', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051914', 'HPSF014', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051915', 'HPSF015', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051916', 'HPSF016', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051917', 'HPSF017', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051918', 'HPSF018', '2025-05-19', '08:25:00', '17:00:00', 0.00, 7.58, 'Đi muộn - Đã hoàn thành', 'Đi muộn 25 phút', NULL, NULL),
('CC2025051919', 'HPSF019', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051920', 'HPSF020', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051921', 'HPSF021', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051922', 'HPSF022', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051923', 'HPSF023', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051924', 'HPSF024', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025051925', 'HPSF025', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_01', '90504', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_02', 'HPSF001', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_03', 'HPSF002', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_04', 'HPSF003', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_05', 'HPSF004', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_06', 'HPSF005', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_07', 'HPSF007', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_08', 'HPSF008', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_09', 'HPSF009', '2025-05-19', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_10', 'HPSF010', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_11', 'HPSF011', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_12', 'HPSF012', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_13', 'HPSF013', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_14', 'HPSF014', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_15', 'HPSF015', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_16', 'HPSF016', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_17', 'HPSF017', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_18', 'HPSF018', '2025-05-19', '08:25:00', '17:00:00', 0.00, 7.58, 'Đi muộn - Đã hoàn thành', 'Đi muộn 25 phút', NULL, NULL),
('CC20250519_19', 'HPSF019', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_20', 'HPSF020', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_21', 'HPSF021', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_22', 'HPSF022', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_23', 'HPSF023', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_24', 'HPSF024', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250519_25', 'HPSF025', '2025-05-19', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052003', 'HPSF002', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052004', 'HPSF003', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052005', 'HPSF004', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052006', 'HPSF005', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052007', 'HPSF006', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052008', 'HPSF007', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052009', 'HPSF008', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052010', 'HPSF009', '2025-05-20', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052011', 'HPSF010', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052012', 'HPSF011', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052013', 'HPSF012', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052014', 'HPSF013', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052015', 'HPSF014', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052016', 'HPSF015', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052017', 'HPSF016', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052018', 'HPSF017', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052019', 'HPSF018', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052020', 'HPSF019', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052021', 'HPSF020', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052022', 'HPSF021', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052023', 'HPSF022', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052024', 'HPSF023', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052025', 'HPSF024', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC2025052026', 'HPSF025', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_01', '90504', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_02', 'HPSF001', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_03', 'HPSF002', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_04', 'HPSF003', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_05', 'HPSF004', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_06', 'HPSF005', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_07', 'HPSF006', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_08', 'HPSF007', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_09', 'HPSF008', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_10', 'HPSF009', '2025-05-20', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_11', 'HPSF010', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_12', 'HPSF011', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_13', 'HPSF012', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_14', 'HPSF013', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_15', 'HPSF014', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_16', 'HPSF015', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_17', 'HPSF016', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_18', 'HPSF017', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_19', 'HPSF018', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_20', 'HPSF019', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_21', 'HPSF020', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_22', 'HPSF021', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_23', 'HPSF022', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_24', 'HPSF023', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_25', 'HPSF024', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250520_26', 'HPSF025', '2025-05-20', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_03', 'HPSF002', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_04', 'HPSF003', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_05', 'HPSF004', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_06', 'HPSF005', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_07', 'HPSF006', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_08', 'HPSF007', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_09', 'HPSF008', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_10', 'HPSF009', '2025-05-21', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_11', 'HPSF010', '2025-05-21', '08:00:00', '18:00:00', 1.00, 9.00, 'Đã hoàn thành', 'Tăng ca', NULL, NULL),
('CC20250521_12', 'HPSF011', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_13', 'HPSF012', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_14', 'HPSF013', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_15', 'HPSF014', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_16', 'HPSF015', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_17', 'HPSF016', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_18', 'HPSF017', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_19', 'HPSF018', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_20', 'HPSF019', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_21', 'HPSF020', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_22', 'HPSF021', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_23', 'HPSF022', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_24', 'HPSF023', '2025-05-21', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép năm', NULL, NULL),
('CC20250521_25', 'HPSF024', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250521_26', 'HPSF025', '2025-05-21', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_03', 'HPSF002', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_04', 'HPSF003', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_05', 'HPSF004', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_06', 'HPSF005', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_07', 'HPSF006', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_08', 'HPSF007', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_09', 'HPSF008', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_10', 'HPSF009', '2025-05-22', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_11', 'HPSF010', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_12', 'HPSF011', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_13', 'HPSF012', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_14', 'HPSF013', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_15', 'HPSF014', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_16', 'HPSF015', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_17', 'HPSF016', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_18', 'HPSF017', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_19', 'HPSF018', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_20', 'HPSF019', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_21', 'HPSF020', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_22', 'HPSF021', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_23', 'HPSF022', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_24', 'HPSF023', '2025-05-22', NULL, NULL, NULL, NULL, 'Nghỉ phép', 'Nghỉ phép năm', NULL, NULL),
('CC20250522_25', 'HPSF024', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250522_26', 'HPSF025', '2025-05-22', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_03', 'HPSF002', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_04', 'HPSF003', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_05', 'HPSF004', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_06', 'HPSF005', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_07', 'HPSF006', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_08', 'HPSF007', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_09', 'HPSF008', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_10', 'HPSF009', '2025-05-23', '07:30:00', '17:00:00', 0.00, 8.50, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_11', 'HPSF010', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_12', 'HPSF011', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_13', 'HPSF012', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_14', 'HPSF013', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_15', 'HPSF014', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_16', 'HPSF015', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_17', 'HPSF016', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_18', 'HPSF017', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_19', 'HPSF018', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_20', 'HPSF019', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_21', 'HPSF020', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_22', 'HPSF021', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_23', 'HPSF022', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_24', 'HPSF023', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_25', 'HPSF024', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250523_26', 'HPSF025', '2025-05-23', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_03', 'HPSF002', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_04', 'HPSF003', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_05', 'HPSF004', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_06', 'HPSF005', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_07', 'HPSF006', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_08', 'HPSF007', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_09', 'HPSF008', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_10', 'HPSF009', '2025-05-26', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_11', 'HPSF010', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_12', 'HPSF011', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_13', 'HPSF012', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_14', 'HPSF013', '2025-05-26', '08:15:00', '17:00:00', 0.00, 7.75, 'Đi muộn - Đã hoàn thành', 'Đi muộn 15 phút', NULL, NULL),
('CC20250526_15', 'HPSF014', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_16', 'HPSF015', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_17', 'HPSF016', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_18', 'HPSF017', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_19', 'HPSF018', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_20', 'HPSF019', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_21', 'HPSF020', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_22', 'HPSF021', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_23', 'HPSF022', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_24', 'HPSF023', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_25', 'HPSF024', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250526_26', 'HPSF025', '2025-05-26', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_03', 'HPSF002', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_04', 'HPSF003', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_05', 'HPSF004', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_06', 'HPSF005', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_07', 'HPSF006', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_08', 'HPSF007', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_09', 'HPSF008', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_10', 'HPSF009', '2025-05-27', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_11', 'HPSF010', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_12', 'HPSF011', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_13', 'HPSF012', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_14', 'HPSF013', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_15', 'HPSF014', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_16', 'HPSF015', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_17', 'HPSF016', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_18', 'HPSF017', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_19', 'HPSF018', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_20', 'HPSF019', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_21', 'HPSF020', '2025-05-27', NULL, NULL, NULL, NULL, 'Nghỉ ốm', 'Nghỉ ốm có giấy', NULL, NULL),
('CC20250527_22', 'HPSF021', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_23', 'HPSF022', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_24', 'HPSF023', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_25', 'HPSF024', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250527_26', 'HPSF025', '2025-05-27', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_03', 'HPSF002', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_04', 'HPSF003', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_05', 'HPSF004', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_06', 'HPSF005', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_07', 'HPSF006', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_08', 'HPSF007', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_09', 'HPSF008', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_10', 'HPSF009', '2025-05-28', '07:30:00', '17:30:00', 0.00, 9.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_11', 'HPSF010', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_12', 'HPSF011', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_13', 'HPSF012', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_14', 'HPSF013', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_15', 'HPSF014', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_16', 'HPSF015', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_17', 'HPSF016', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_18', 'HPSF017', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_19', 'HPSF018', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_20', 'HPSF019', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_21', 'HPSF020', '2025-05-28', NULL, NULL, NULL, NULL, 'Nghỉ ốm', 'Nghỉ ốm có giấy', NULL, NULL),
('CC20250528_22', 'HPSF021', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_23', 'HPSF022', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_24', 'HPSF023', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_25', 'HPSF024', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL),
('CC20250528_26', 'HPSF025', '2025-05-28', '08:00:00', '17:00:00', 0.00, 8.00, 'Đã hoàn thành', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chucvu`
--

CREATE TABLE `chucvu` (
  `MaChucVu` varchar(10) NOT NULL,
  `TenChucVu` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chucvu`
--

INSERT INTO `chucvu` (`MaChucVu`, `TenChucVu`) VALUES
('ad', 'admin'),
('GĐ', 'Giám đốc'),
('NV', 'Nhân viên'),
('PGĐ', 'Phó giám đốc'),
('PP', 'Phó phòng'),
('TP', 'Trưởng phòng'),
('TTS', 'Thực tập sinh');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hopdonglaodong`
--

CREATE TABLE `hopdonglaodong` (
  `MaHD` int(11) NOT NULL,
  `MaNV` varchar(50) NOT NULL,
  `TenHopDong` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `FilePath` varchar(255) NOT NULL,
  `NgayTao` datetime DEFAULT current_timestamp(),
  `NgayHetHan` date DEFAULT NULL,
  `GhiChu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `ktkl`
--

CREATE TABLE `ktkl` (
  `MaKTKL` varchar(10) NOT NULL,
  `MaNV` varchar(10) DEFAULT NULL,
  `LoaiSuKien` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `MoTa` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `HinhAnh` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `SoTien` decimal(15,2) DEFAULT NULL,
  `NgayApDung` date NOT NULL,
  `GhiChu` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `ktkl`
--

INSERT INTO `ktkl` (`MaKTKL`, `MaNV`, `LoaiSuKien`, `MoTa`, `HinhAnh`, `SoTien`, `NgayApDung`, `GhiChu`) VALUES
('KL17472005', 'HPSF024', 'Kỷ luật', 'Vắng mặt không phép ngày 06/05/2025', NULL, 300000.00, '2025-05-06', 'Violation of Attendance Policy'),
('KL17472006', 'HPSF025', 'Kỷ luật', 'Đi muộn liên tục trong tuần đầu', NULL, 150000.00, '2025-05-06', 'First Warning - Punctuality'),
('KL17472007', 'HPSF018', 'Kỷ luật', 'Vi phạm quy trình code review', NULL, 200000.00, '2025-05-03', 'Technical Process Violation'),
('KT17472001', 'HPSF010', 'Khen thưởng', 'Triển khai thành công hệ thống quản lý nhân viên', 'kt_hpsf010.jpg', 5000000.00, '2025-05-01', 'Excellence in Project Management'),
('KT17472002', 'HPSF011', 'Khen thưởng', 'Hoàn thành báo cáo tài chính Q1 xuất sắc', 'kt_hpsf011.jpg', 3000000.00, '2025-04-30', 'Financial Excellence Award'),
('KT17472003', 'HPSF021', 'Khen thưởng', 'Phát hiện sai sót trong quy trình kế toán', 'kt_hpsf021.jpg', 1000000.00, '2025-05-02', 'Detail-oriented Performance'),
('KT17472004', 'HPSF019', 'Khen thưởng', 'Giải quyết bug critical trong production', 'kt_hpsf019.jpg', 2000000.00, '2025-05-07', 'Technical Problem Solving');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichsucongtac`
--

CREATE TABLE `lichsucongtac` (
  `ID` int(11) NOT NULL,
  `MaNV` varchar(10) NOT NULL,
  `NgayBatDau` date NOT NULL,
  `NgayKetThuc` date DEFAULT NULL,
  `MaChucVu` varchar(10) DEFAULT NULL,
  `MaPhongBan` varchar(10) DEFAULT NULL,
  `Luong` decimal(15,2) DEFAULT NULL,
  `LyDoThayDoi` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `NguoiCapNhat` varchar(10) DEFAULT NULL,
  `NgayCapNhat` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `lichsucongtac`
--

INSERT INTO `lichsucongtac` (`ID`, `MaNV`, `NgayBatDau`, `NgayKetThuc`, `MaChucVu`, `MaPhongBan`, `Luong`, `LyDoThayDoi`, `NguoiCapNhat`, `NgayCapNhat`) VALUES
(1, '90504', '2025-02-10', NULL, 'ad', 'ad', 0.00, 'Vị trí hiện tại', '90504', '2025-05-17 13:16:08'),
(2, 'HPSF008', '0000-00-00', NULL, 'NV', 'BV', 0.00, 'Vị trí hiện tại', '90504', '2025-05-17 17:37:10'),
(3, 'HPSF006', '2025-05-11', '2025-05-17', 'NV', 'BV', 5000000.00, 'Vị trí hiện tại', '90504', '2025-05-17 17:41:45'),
(4, 'HPSF006', '2025-05-18', NULL, 'TP', 'BV', 6000000.00, 'Thăng chức - Tăng lương', '90504', '2025-05-17 17:45:40'),
(5, 'HPSF003', '2025-05-03', NULL, 'NV', 'KT', 7000000.00, 'Vị trí hiện tại', '90504', '2025-05-23 09:08:21');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loainghiphep`
--

CREATE TABLE `loainghiphep` (
  `MaLoai` varchar(10) NOT NULL,
  `TenLoai` varchar(100) NOT NULL,
  `CoLuong` tinyint(1) DEFAULT 1,
  `TinhVaoPhepNam` tinyint(1) DEFAULT 1,
  `GhiChu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `loainghiphep`
--

INSERT INTO `loainghiphep` (`MaLoai`, `TenLoai`, `CoLuong`, `TinhVaoPhepNam`, `GhiChu`) VALUES
('CT', 'Công tác', 1, 0, NULL),
('NLTT', 'Nghỉ lễ, tết', 1, 0, NULL),
('OM', 'Nghỉ ốm', 1, 0, NULL),
('PN', 'Phép năm', 1, 1, NULL),
('TD', 'Tự do', 0, 1, NULL),
('TS', 'Thai sản', 1, 0, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `luong`
--

CREATE TABLE `luong` (
  `MaLuong` varchar(10) NOT NULL,
  `MaNV` varchar(10) DEFAULT NULL,
  `LuongCoBan` decimal(15,2) NOT NULL,
  `PhuCapAnTrua` decimal(15,2) DEFAULT NULL,
  `PhuCapDiLai` decimal(15,2) DEFAULT NULL,
  `Thuong` decimal(15,2) DEFAULT NULL,
  `Phat` decimal(15,2) DEFAULT NULL,
  `BHXH` decimal(15,2) DEFAULT NULL,
  `BHYT` decimal(15,2) DEFAULT NULL,
  `ThueTNCN` decimal(15,2) DEFAULT NULL,
  `NgayCapNhat` date NOT NULL,
  `GhiChu` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `luong`
--

INSERT INTO `luong` (`MaLuong`, `MaNV`, `LuongCoBan`, `PhuCapAnTrua`, `PhuCapDiLai`, `Thuong`, `Phat`, `BHXH`, `BHYT`, `ThueTNCN`, `NgayCapNhat`, `GhiChu`) VALUES
('L174629405', 'HPSF002', 6000000.00, 0.00, 0.00, 0.00, 0.00, 8.00, 1.50, 10.00, '2025-05-12', ''),
('L174635035', 'HPSF003', 7000000.00, 45435.00, 100000.00, 0.00, 0.00, 8.00, 1.50, 10.00, '2025-05-12', ''),
('L174695361', 'HPSF006', 6000000.00, 200000.00, 500000.00, 0.00, 0.00, 8.00, 1.50, 10.00, '2025-05-17', 'Được tạo bởi: Nguyễn Trần Kế Toán vào ngày 11/05/2025 15:53:35'),
('L174708002', 'HPSF009', 24000000.00, 1000000.00, 800000.00, 0.00, 0.00, 8.00, 1.50, 20.00, '2025-05-01', 'Phó GĐ Tài chính - Mức lương cạnh tranh'),
('L174708003', 'HPSF010', 15000000.00, 700000.00, 600000.00, 0.00, 0.00, 8.00, 1.50, 15.00, '2025-05-01', 'TP IT - Lương cạnh tranh ngành công nghệ'),
('L174708004', 'HPSF011', 16000000.00, 700000.00, 600000.00, 0.00, 0.00, 8.00, 1.50, 16.00, '2025-05-01', 'TP Kế toán - Premium cho chuyên môn cao'),
('L174708005', 'HPSF012', 14000000.00, 650000.00, 550000.00, 0.00, 0.00, 8.00, 1.50, 14.00, '2025-05-01', 'TP HR - Đầu tư vào nguồn nhân lực'),
('L174708006', 'HPSF013', 13500000.00, 650000.00, 550000.00, 0.00, 0.00, 8.00, 1.50, 13.50, '2025-05-01', 'TP Marketing - Thúc đẩy tăng trưởng'),
('L174708007', 'HPSF014', 11000000.00, 500000.00, 400000.00, 0.00, 0.00, 8.00, 1.50, 12.00, '2025-05-01', 'PP IT - Bridge Management Role'),
('L174708008', 'HPSF015', 11500000.00, 500000.00, 400000.00, 0.00, 0.00, 8.00, 1.50, 12.50, '2025-05-01', 'PP Kế toán - Trách nhiệm tài chính'),
('L174708009', 'HPSF016', 10500000.00, 450000.00, 350000.00, 0.00, 0.00, 8.00, 1.50, 11.00, '2025-05-01', 'PP HR - Quản lý nhân sự cấp trung'),
('L174708010', 'HPSF017', 10000000.00, 450000.00, 350000.00, 0.00, 0.00, 8.00, 1.50, 10.50, '2025-05-01', 'PP Marketing - Sáng tạo và thực thi'),
('L174708011', 'HPSF018', 8500000.00, 400000.00, 300000.00, 0.00, 0.00, 8.00, 1.50, 9.00, '2025-05-01', 'Dev IT - Competitive tech salary'),
('L174708012', 'HPSF019', 8000000.00, 400000.00, 300000.00, 0.00, 0.00, 8.00, 1.50, 8.50, '2025-05-01', 'NV IT - Junior level'),
('L174708013', 'HPSF020', 7500000.00, 350000.00, 250000.00, 0.00, 0.00, 8.00, 1.50, 8.00, '2025-05-01', 'NV Kế toán - Entry accounting'),
('L174708014', 'HPSF021', 7200000.00, 350000.00, 250000.00, 0.00, 0.00, 8.00, 1.50, 7.50, '2025-05-01', 'NV Kế toán - Fresh graduate'),
('L174708015', 'HPSF022', 7800000.00, 380000.00, 280000.00, 0.00, 0.00, 8.00, 1.50, 8.20, '2025-05-01', 'NV HR - People operations'),
('L174708016', 'HPSF023', 7300000.00, 350000.00, 250000.00, 0.00, 0.00, 8.00, 1.50, 7.80, '2025-05-01', 'NV HR - Recruitment focus'),
('L174708017', 'HPSF024', 7600000.00, 370000.00, 270000.00, 0.00, 0.00, 8.00, 1.50, 8.00, '2025-05-01', 'NV Marketing - Creative role'),
('L174708018', 'HPSF025', 7000000.00, 350000.00, 250000.00, 0.00, 0.00, 8.00, 1.50, 7.50, '2025-05-01', 'NV Marketing - Junior position');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nghiphep`
--

CREATE TABLE `nghiphep` (
  `MaNP` varchar(10) NOT NULL,
  `MaNV` varchar(10) NOT NULL,
  `MaLoai` varchar(10) NOT NULL,
  `NgayBatDau` date NOT NULL,
  `NgayKetThuc` date NOT NULL,
  `SoNgayNghi` int(11) GENERATED ALWAYS AS (to_days(`NgayKetThuc`) - to_days(`NgayBatDau`) + 1) STORED,
  `LyDoChiTiet` varchar(255) DEFAULT NULL,
  `TrangThai` enum('Chờ duyệt','Đã duyệt','Từ chối','Đã hủy') DEFAULT 'Chờ duyệt',
  `NgayTao` date DEFAULT curdate(),
  `NguoiTao` varchar(10) DEFAULT NULL,
  `GhiChu` varchar(255) DEFAULT NULL,
  `NgayCapNhat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nghiphep`
--

INSERT INTO `nghiphep` (`MaNP`, `MaNV`, `MaLoai`, `NgayBatDau`, `NgayKetThuc`, `LyDoChiTiet`, `TrangThai`, `NgayTao`, `NguoiTao`, `GhiChu`, `NgayCapNhat`) VALUES
('NP02789', 'HPSF022', 'TD', '2025-05-28', '2025-05-29', 'Nghỉ là nghỉ', 'Từ chối', '2025-05-28', NULL, 'Đã bị từ chối bởi Nguyễn Tuấn Minh (ad) vào ngày 28/05/2025', '2025-05-27 17:53:18'),
('NP17472001', 'HPSF020', 'OM', '2025-05-03', '2025-05-03', 'Cảm cúm, sốt cao 38.5°C', 'Đã duyệt', '2025-05-02', 'HPSF015', 'Có giấy bác sĩ - BV Việt Tiệp', '2025-05-27 17:18:03'),
('NP17472002', 'HPSF016', 'PN', '2025-05-07', '2025-05-07', 'Việc gia đình cấp thiết', 'Đã duyệt', '2025-05-06', 'HPSF012', 'Phép năm - Family emergency', '2025-05-27 17:18:03'),
('NP17472004', 'HPSF013', 'CT', '2025-05-20', '2025-05-22', 'Hội thảo Marketing - TP.HCM', 'Đã duyệt', '2025-05-15', 'HPSF009', 'Professional Development', '2025-05-27 17:18:03'),
('NP17472005', 'HPSF025', 'TD', '2025-05-25', '2025-05-26', 'Nghỉ cá nhân - thích ứng môi trường mới', 'Từ chối', '2025-05-20', 'HPSF017', 'Nhân viên mới - cần ổn định công việc trước', '2025-05-27 17:18:03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nghiviec`
--

CREATE TABLE `nghiviec` (
  `MaNghiViec` varchar(10) NOT NULL,
  `MaNV` varchar(10) DEFAULT NULL,
  `NgayThongBao` date NOT NULL,
  `NgayNghiViec` date NOT NULL,
  `LyDo` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `TinhTrangBanGiao` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `GhiChu` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhanvien`
--

CREATE TABLE `nhanvien` (
  `MaNV` varchar(10) NOT NULL,
  `Avatar` varchar(255) DEFAULT NULL,
  `Hoten` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `SDT` varchar(15) DEFAULT NULL,
  `Email` varchar(255) DEFAULT NULL,
  `CCCD` varchar(20) DEFAULT NULL,
  `DiaChi` text DEFAULT NULL,
  `GioiTinh` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `NgaySinh` date DEFAULT NULL,
  `NgayVaoLam` date NOT NULL,
  `MaChucVu` varchar(10) DEFAULT NULL,
  `MaPb` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nhanvien`
--

INSERT INTO `nhanvien` (`MaNV`, `Avatar`, `Hoten`, `SDT`, `Email`, `CCCD`, `DiaChi`, `GioiTinh`, `NgaySinh`, `NgayVaoLam`, `MaChucVu`, `MaPb`) VALUES
('90504', '90504_1747477909.jpg', 'Nguyễn Tuấn Minh', '0343523200', 'nguyentuanminhk3@gmail.com', '031203000456', '', 'Nam', '2003-05-24', '2025-02-10', 'ad', 'ad'),
('HPSF001', 'HPSF001_1747477925.jpg', 'Nguyễn Tuấn Minh', '1', 'admin@gmail.com', '1', '1', 'Nam', '2003-05-24', '2025-04-30', 'ad', 'ad'),
('HPSF002', 'HPSF002_1747477941.jpg', 'Nguyễn Văn A', '0901234567', 'Huethinguyen1111@gmail.com', '012345678902', 'Hải Phòng', 'Nam', '2025-05-03', '2025-05-03', 'NV', 'MKT'),
('HPSF003', 'HPSF003_1747477984.jpg', 'Nguyễn Văn B', '64563', 'hoanghuongsp@gmail.com', '436532465', '', 'Nữ', '2025-05-03', '2025-05-03', 'NV', 'KT'),
('HPSF004', 'HPSF004_1747477995.png', 'Nguyễn Nhân Sự', '3423423', 'nhansu@gmail.com', '541234', 'HP', 'Nam', '2003-05-11', '2025-05-11', 'NV', 'HR'),
('HPSF005', 'HPSF005_1747478005.jpg', 'Nguyễn Trần Kế Toán', '34523534265234', 'ketoan@gmail.com', '345235442', 'HP', 'Nữ', '2004-05-11', '2025-05-11', 'NV', 'KT'),
('HPSF006', 'HPSF006_1746948345.JPG', 'Nhân viên thông thường', '4523456234556', 'nhanvien@gmail.com', '254624562546245 ', 'HP', 'Nam', '2006-05-11', '2025-05-11', 'TP', 'BV'),
('HPSF007', 'HPSF026_1748453855.JPG', 'Nguyễn Trần Khánh Hà', '0383601348', 'anh1234@gmail.com', '031203000457', 'Hải Phòng', 'Nữ', '1975-05-17', '2025-05-01', 'NV', 'LU'),
('HPSF008', 'HPSF008_1747426887.JPG', 'Nhân viên  mới', '243655234', 'nhanvien2@gmail.com', '35413452345', 'hgfh', 'Nam', '0000-00-00', '0000-00-00', 'NV', 'BV'),
('HPSF009', '', 'Giám đốc', '567345676354', 'giamdoc@gmail.com', '5547634657345', 'An Lão', 'Nam', '0000-00-00', '0000-00-00', 'GĐ', 'GĐ'),
('HPSF010', 'HPSF010_avatar.jpg', 'Lê Văn Hùng', '0965432109', 'hung.le@company.com', '012345678905', 'Số 8 Trần Phú, Hải Phòng', 'Nam', '1990-12-10', '2022-05-15', 'TP', 'IT1'),
('HPSF011', 'HPSF011_avatar.jpg', 'Phạm Thị Mai', '0954321098', 'mai.pham@company.com', '012345678906', 'Số 33 Lê Thánh Tông, Hải Phòng', 'Nữ', '1987-09-25', '2021-08-20', 'TP', 'KT'),
('HPSF012', 'HPSF012_avatar.jpg', 'Hoàng Minh Tuấn', '0943210987', 'tuan.hoang@company.com', '012345678907', 'Số 12 Hàng Kenh, Hải Phòng', 'Nam', '1989-04-18', '2022-01-10', 'TP', 'HR'),
('HPSF013', 'HPSF013_avatar.jpg', 'Vũ Thị Hương', '0932109876', 'huong.vu@company.com', '012345678908', 'Số 45 Điện Biên Phủ, Hải Phòng', 'Nữ', '1990-11-30', '2022-06-01', 'TP', 'MKT'),
('HPSF014', 'HPSF014_avatar.jpg', 'Đặng Quốc Việt', '0921098765', 'viet.dang@company.com', '012345678909', 'Số 67 Cát Linh, Hải Phòng', 'Nam', '1993-08-14', '2023-09-15', 'PP', 'IT1'),
('HPSF015', 'HPSF015_avatar.jpg', 'Ngô Thị Thúy', '0910987654', 'thuy.ngo@company.com', '012345678910', 'Số 89 Lạch Tray, Hải Phòng', 'Nữ', '1994-02-28', '2023-11-01', 'PP', 'KT'),
('HPSF016', 'HPSF016_avatar.jpg', 'Bùi Văn Nam', '0909876543', 'nam.bui@company.com', '012345678911', 'Số 101 Tô Hiệu, Hải Phòng', 'Nam', '1992-06-12', '2023-12-15', 'PP', 'HR'),
('HPSF017', 'HPSF017_avatar.jpg', 'Lý Thị Hoa', '0898765432', 'hoa.ly@company.com', '012345678912', 'Số 123 Lách Tray, Hải Phòng', 'Nữ', '1995-09-18', '2024-01-10', 'PP', 'MKT'),
('HPSF018', 'HPSF018_avatar.jpg', 'Trần Văn Dũng', '0887654321', 'dung.tran@company.com', '012345678913', 'Số 145 Nguyễn Công Trứ, Hải Phòng', 'Nam', '1996-03-22', '2024-02-01', 'NV', 'IT1'),
('HPSF019', 'HPSF019_avatar.jpg', 'Phạm Thị Linh', '0876543210', 'linh.pham@company.com', '012345678914', 'Số 167 Lê Thánh Tông, Hải Phòng', 'Nữ', '1997-07-15', '2024-03-01', 'NV', 'IT1'),
('HPSF020', 'HPSF020_avatar.jpg', 'Nguyễn Hoàng Long', '0865432109', 'long.nguyen@company.com', '012345678915', 'Số 189 Trần Phú, Hải Phòng', 'Nam', '1995-12-08', '2024-01-15', 'NV', 'KT'),
('HPSF021', 'HPSF021_avatar.jpg', 'Lê Thị Minh', '0854321098', 'minh.le@company.com', '012345678916', 'Số 201 Điện Biên Phủ, Hải Phòng', 'Nữ', '1998-05-12', '2024-04-01', 'NV', 'KT'),
('HPSF022', 'HPSF022_avatar.jpg', 'Hoàng Văn Đức', '0843210987', 'duc.hoang@company.com', '012345678917', 'Số 223 Cát Linh, Hải Phòng', 'Nam', '1994-11-25', '2023-10-01', 'NV', 'HR'),
('HPSF023', 'HPSF023_avatar.jpg', 'Vũ Thị Lan', '0832109876', 'lan.vu@company.com', '012345678918', 'Số 245 Lạch Tray, Hải Phòng', 'Nữ', '1996-08-30', '2024-02-15', 'NV', 'HR'),
('HPSF024', 'HPSF024_avatar.jpg', 'Đỗ Văn Hải', '0821098765', 'hai.do@company.com', '012345678919', 'Số 267 Tô Hiệu, Hải Phòng', 'Nam', '1997-01-18', '2024-03-15', 'NV', 'MKT'),
('HPSF025', 'HPSF025_avatar.jpg', 'Phan Thị Thu', '0810987654', 'thu.phan@company.com', '012345678920', 'Số 289 Nguyễn Trãi, Hải Phòng', 'Nữ', '1999-04-05', '2024-05-01', 'NV', 'MKT');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `otp_requests`
--

CREATE TABLE `otp_requests` (
  `id` int(11) NOT NULL,
  `MaNV` varchar(10) DEFAULT NULL,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phongban`
--

CREATE TABLE `phongban` (
  `MaPb` varchar(10) NOT NULL,
  `TenPhongBan` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `phongban`
--

INSERT INTO `phongban` (`MaPb`, `TenPhongBan`) VALUES
('ad', 'admin'),
('BV', 'Bảo vệ'),
('GĐ', 'Giám đốc'),
('HR', 'Nhân sự'),
('IT1', 'Internet'),
('KT', 'Kế toán'),
('LU', 'Luật'),
('MKT', 'Marketing');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `soduphep`
--

CREATE TABLE `soduphep` (
  `MaNV` varchar(10) NOT NULL,
  `MaLoai` varchar(10) NOT NULL,
  `Nam` int(11) NOT NULL,
  `SoNgayConLai` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `soduphep`
--

INSERT INTO `soduphep` (`MaNV`, `MaLoai`, `Nam`, `SoNgayConLai`) VALUES
('90504', 'PN', 2025, 12),
('HPSF008', 'PN', 2025, 12),
('HPSF009', 'PN', 2025, 16),
('HPSF010', 'PN', 2025, 12),
('HPSF011', 'PN', 2025, 14),
('HPSF012', 'PN', 2025, 10),
('HPSF013', 'PN', 2025, 9),
('HPSF014', 'PN', 2025, 11),
('HPSF015', 'PN', 2025, 13),
('HPSF016', 'PN', 2025, 11),
('HPSF017', 'PN', 2025, 12),
('HPSF018', 'PN', 2025, 12),
('HPSF019', 'PN', 2025, 12),
('HPSF020', 'PN', 2025, 11),
('HPSF021', 'PN', 2025, 12),
('HPSF022', 'PN', 2025, 9),
('HPSF023', 'PN', 2025, 12),
('HPSF024', 'PN', 2025, 12),
('HPSF025', 'PN', 2025, 12),
('HPSF025', 'TD', 2025, 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `suckhoe`
--

CREATE TABLE `suckhoe` (
  `MaSK` varchar(10) NOT NULL,
  `MaNV` varchar(10) NOT NULL,
  `NgayKham` varchar(10) NOT NULL,
  `ChieuCao` float NOT NULL,
  `CanNang` float NOT NULL,
  `NhomMau` varchar(5) DEFAULT NULL,
  `HuyetAp` varchar(10) DEFAULT NULL,
  `DuongHuyet` float DEFAULT NULL,
  `Cholesterol` float DEFAULT NULL,
  `Triglyceride` float DEFAULT NULL,
  `HDL` float DEFAULT NULL,
  `LDL` float DEFAULT NULL,
  `DiemRuiRo` int(11) DEFAULT NULL,
  `MucDoRuiRo` varchar(20) DEFAULT NULL,
  `KetLuanBS` text DEFAULT NULL,
  `GhiChu` text DEFAULT NULL,
  `NgayTao` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `taikhoan`
--

CREATE TABLE `taikhoan` (
  `Taikhoan` varchar(50) NOT NULL,
  `Matkhau` varchar(255) NOT NULL,
  `MaChucVu` varchar(50) NOT NULL,
  `MaNV` varchar(10) DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `last_failed_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `taikhoan`
--

INSERT INTO `taikhoan` (`Taikhoan`, `Matkhau`, `MaChucVu`, `MaNV`, `login_attempts`, `last_failed_login`, `created_at`, `updated_at`) VALUES
('admin', '$2y$10$9JHMawer9cZ.SpzZWG6aN.NLU/O7ZdzerbePaW8J2SlgwWH07e.OO', 'ad', '90504', 0, NULL, '2025-05-03 16:16:39', '2025-05-27 17:36:18'),
('HPSF001', '$2y$10$qVxOyIfYvvB1BJsh1TxhveGk7CqOkTj8/ycYhYEshNzZxR0uv5sGa', 'ad', 'HPSF001', 0, NULL, '2025-05-03 16:16:39', '2025-05-03 16:37:05'),
('HPSF002', '$2y$10$A8MnReFOUz0LCef6ZpRzy..NRYlTe9.Hng.bfsevK2yXdqhGqiJTC', 'NV', 'HPSF002', 0, NULL, '2025-05-04 08:55:44', '2025-05-04 08:55:44'),
('HPSF003', '$2y$10$au.uQlGVQM7kKaZ1WsDL/OFROMIoLZUmzC.qkRh2ts8dTaKFZuS3W', 'NV', 'HPSF003', 1, '2025-05-27 02:24:44', '2025-05-03 16:20:33', '2025-05-26 19:24:44'),
('HPSF004', '$2y$10$MrGNvxAgFNjrNRUqoBv//uPTayyVoboCIlMnashc1Y/liV68a3dFC', 'NV', 'HPSF004', 0, NULL, '2025-05-10 17:29:57', '2025-05-10 17:29:57'),
('HPSF005', '$2y$10$J719hXo3EAJu/YfL26X57OuKkUaFhBUxHPWWo2s9VIxaxcn664wkW', 'NV', 'HPSF005', 0, NULL, '2025-05-10 17:30:28', '2025-05-10 17:30:28'),
('HPSF006', '$2y$10$1Eeg7SUpT33ALl4k9PGqUOwuXibSrYszDL0nud4AK3PnG54BAe/Ie', 'TP', 'HPSF006', 0, NULL, '2025-05-23 14:57:40', '2025-05-23 14:58:06'),
('HPSF008', '$2y$10$NwqcRlHv.GxnS.sGXNx0vOKdhn4Zs7gQND42dBLDSm1zWJHlQGqjK', 'NV', 'HPSF008', 0, NULL, '2025-05-26 16:35:05', '2025-05-26 16:35:05'),
('HPSF009', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO1', 'PGĐ', 'HPSF009', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF010', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO2', 'TP', 'HPSF010', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF011', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO3', 'TP', 'HPSF011', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF012', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO4', 'TP', 'HPSF012', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF013', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO5', 'TP', 'HPSF013', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF014', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO6', 'PP', 'HPSF014', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF015', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO7', 'PP', 'HPSF015', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF016', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO8', 'PP', 'HPSF016', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF017', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO9', 'PP', 'HPSF017', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF018', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOa', 'NV', 'HPSF018', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF019', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOb', 'NV', 'HPSF019', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF020', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOc', 'NV', 'HPSF020', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF021', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOd', 'NV', 'HPSF021', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF022', '$2y$10$lS8uRY5xqe1I86yGwuWeEu/JkJBglI6IcGKyvWTRo/oRiIYkeT08i', 'NV', 'HPSF022', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:50:28'),
('HPSF023', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOf', 'NV', 'HPSF023', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF024', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOg', 'NV', 'HPSF024', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03'),
('HPSF025', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOh', 'NV', 'HPSF025', 0, NULL, '2025-05-27 17:18:03', '2025-05-27 17:18:03');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thongbaosuckhoe`
--

CREATE TABLE `thongbaosuckhoe` (
  `MaTB` varchar(10) NOT NULL,
  `MaNV` varchar(10) NOT NULL,
  `MaSK` varchar(10) DEFAULT NULL,
  `LoaiTB` varchar(20) NOT NULL,
  `NoiDung` text NOT NULL,
  `DaDoc` tinyint(1) NOT NULL DEFAULT 0,
  `NgayTao` varchar(10) NOT NULL,
  `NgayDoc` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tiensubenh`
--

CREATE TABLE `tiensubenh` (
  `MaTSB` varchar(10) NOT NULL,
  `MaNV` varchar(10) NOT NULL,
  `TenBenh` varchar(100) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `NgayPhatHien` varchar(10) NOT NULL,
  `TinhTrang` varchar(20) NOT NULL,
  `GhiChu` text DEFAULT NULL,
  `NgayTao` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `backups`
--
ALTER TABLE `backups`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `bangluongthang`
--
ALTER TABLE `bangluongthang`
  ADD PRIMARY KEY (`MaBangLuong`),
  ADD KEY `MaNV` (`MaNV`);

--
-- Chỉ mục cho bảng `chamcong`
--
ALTER TABLE `chamcong`
  ADD PRIMARY KEY (`macc`),
  ADD KEY `MaNV` (`MaNV`);

--
-- Chỉ mục cho bảng `chucvu`
--
ALTER TABLE `chucvu`
  ADD PRIMARY KEY (`MaChucVu`);

--
-- Chỉ mục cho bảng `hopdonglaodong`
--
ALTER TABLE `hopdonglaodong`
  ADD PRIMARY KEY (`MaHD`),
  ADD KEY `MaNV` (`MaNV`);

--
-- Chỉ mục cho bảng `ktkl`
--
ALTER TABLE `ktkl`
  ADD PRIMARY KEY (`MaKTKL`),
  ADD KEY `MaNV` (`MaNV`);

--
-- Chỉ mục cho bảng `lichsucongtac`
--
ALTER TABLE `lichsucongtac`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `MaNV` (`MaNV`),
  ADD KEY `MaChucVu` (`MaChucVu`),
  ADD KEY `MaPhongBan` (`MaPhongBan`),
  ADD KEY `NguoiCapNhat` (`NguoiCapNhat`);

--
-- Chỉ mục cho bảng `loainghiphep`
--
ALTER TABLE `loainghiphep`
  ADD PRIMARY KEY (`MaLoai`);

--
-- Chỉ mục cho bảng `luong`
--
ALTER TABLE `luong`
  ADD PRIMARY KEY (`MaLuong`),
  ADD KEY `MaNV` (`MaNV`);

--
-- Chỉ mục cho bảng `nghiphep`
--
ALTER TABLE `nghiphep`
  ADD PRIMARY KEY (`MaNP`),
  ADD KEY `MaNV` (`MaNV`),
  ADD KEY `MaLoai` (`MaLoai`),
  ADD KEY `NguoiTao` (`NguoiTao`);

--
-- Chỉ mục cho bảng `nghiviec`
--
ALTER TABLE `nghiviec`
  ADD PRIMARY KEY (`MaNghiViec`),
  ADD KEY `MaNV` (`MaNV`);

--
-- Chỉ mục cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD PRIMARY KEY (`MaNV`),
  ADD UNIQUE KEY `SDT` (`SDT`),
  ADD UNIQUE KEY `CCCD` (`CCCD`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `MaChucVu` (`MaChucVu`),
  ADD KEY `MaPb` (`MaPb`),
  ADD KEY `MaChucVu_2` (`MaChucVu`),
  ADD KEY `MaPb_2` (`MaPb`);

--
-- Chỉ mục cho bảng `otp_requests`
--
ALTER TABLE `otp_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `otp_code` (`otp_code`),
  ADD KEY `MaNV` (`MaNV`);

--
-- Chỉ mục cho bảng `phongban`
--
ALTER TABLE `phongban`
  ADD PRIMARY KEY (`MaPb`);

--
-- Chỉ mục cho bảng `soduphep`
--
ALTER TABLE `soduphep`
  ADD PRIMARY KEY (`MaNV`,`MaLoai`,`Nam`),
  ADD KEY `MaLoai` (`MaLoai`);

--
-- Chỉ mục cho bảng `suckhoe`
--
ALTER TABLE `suckhoe`
  ADD PRIMARY KEY (`MaSK`),
  ADD KEY `fk_suckhoe_nhanvien` (`MaNV`);

--
-- Chỉ mục cho bảng `taikhoan`
--
ALTER TABLE `taikhoan`
  ADD PRIMARY KEY (`Taikhoan`),
  ADD UNIQUE KEY `MaNV` (`MaNV`),
  ADD KEY `MaChucVu` (`MaChucVu`);

--
-- Chỉ mục cho bảng `thongbaosuckhoe`
--
ALTER TABLE `thongbaosuckhoe`
  ADD PRIMARY KEY (`MaTB`),
  ADD KEY `fk_thongbao_nhanvien` (`MaNV`),
  ADD KEY `fk_thongbao_suckhoe` (`MaSK`);

--
-- Chỉ mục cho bảng `tiensubenh`
--
ALTER TABLE `tiensubenh`
  ADD PRIMARY KEY (`MaTSB`),
  ADD KEY `fk_tiensubenh_nhanvien` (`MaNV`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `backups`
--
ALTER TABLE `backups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `hopdonglaodong`
--
ALTER TABLE `hopdonglaodong`
  MODIFY `MaHD` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `lichsucongtac`
--
ALTER TABLE `lichsucongtac`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `otp_requests`
--
ALTER TABLE `otp_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `bangluongthang`
--
ALTER TABLE `bangluongthang`
  ADD CONSTRAINT `bangluongthang_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`);

--
-- Các ràng buộc cho bảng `chamcong`
--
ALTER TABLE `chamcong`
  ADD CONSTRAINT `chamcong_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`);

--
-- Các ràng buộc cho bảng `hopdonglaodong`
--
ALTER TABLE `hopdonglaodong`
  ADD CONSTRAINT `hopdonglaodong_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`);

--
-- Các ràng buộc cho bảng `ktkl`
--
ALTER TABLE `ktkl`
  ADD CONSTRAINT `ktkl_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`);

--
-- Các ràng buộc cho bảng `lichsucongtac`
--
ALTER TABLE `lichsucongtac`
  ADD CONSTRAINT `lichsucongtac_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`),
  ADD CONSTRAINT `lichsucongtac_ibfk_2` FOREIGN KEY (`MaChucVu`) REFERENCES `chucvu` (`MaChucVu`),
  ADD CONSTRAINT `lichsucongtac_ibfk_3` FOREIGN KEY (`MaPhongBan`) REFERENCES `phongban` (`MaPb`),
  ADD CONSTRAINT `lichsucongtac_ibfk_4` FOREIGN KEY (`NguoiCapNhat`) REFERENCES `nhanvien` (`MaNV`);

--
-- Các ràng buộc cho bảng `luong`
--
ALTER TABLE `luong`
  ADD CONSTRAINT `luong_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`);

--
-- Các ràng buộc cho bảng `nghiphep`
--
ALTER TABLE `nghiphep`
  ADD CONSTRAINT `nghiphep_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`),
  ADD CONSTRAINT `nghiphep_ibfk_2` FOREIGN KEY (`MaLoai`) REFERENCES `loainghiphep` (`MaLoai`),
  ADD CONSTRAINT `nghiphep_ibfk_3` FOREIGN KEY (`NguoiTao`) REFERENCES `nhanvien` (`MaNV`);

--
-- Các ràng buộc cho bảng `nghiviec`
--
ALTER TABLE `nghiviec`
  ADD CONSTRAINT `nghiviec_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`);

--
-- Các ràng buộc cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD CONSTRAINT `nhanvien_ibfk_1` FOREIGN KEY (`MaChucVu`) REFERENCES `chucvu` (`MaChucVu`),
  ADD CONSTRAINT `nhanvien_ibfk_2` FOREIGN KEY (`MaPb`) REFERENCES `phongban` (`MaPb`);

--
-- Các ràng buộc cho bảng `otp_requests`
--
ALTER TABLE `otp_requests`
  ADD CONSTRAINT `otp_requests_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
