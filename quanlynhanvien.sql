-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 17, 2025 lúc 08:16 AM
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
(7, 'Sao lưu thủ công 17/05/2025 04:14:42', 'C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-17_041445.sql', 27255, '2025-05-17 04:14:45');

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

--
-- Đang đổ dữ liệu cho bảng `bangluongthang`
--

INSERT INTO `bangluongthang` (`MaBangLuong`, `MaNV`, `Thang`, `Nam`, `LuongCoBan`, `NgayCongThucTe`, `LuongTheoNgayCong`, `GioTangCa`, `LuongTangCa`, `PhuCap`, `Thuong`, `Phat`, `BHXH`, `BHYT`, `ThueTNCN`, `ThucLanh`, `NgayCapNhat`) VALUES
('BL1746300536', 'HPSF002', '05', '2025', 6000000.00, 1.0, 272727.27, 0.0, 0.00, 0.00, 324234.00, 0.00, 480000.00, 90000.00, 2696.13, 24265.15, '2025-05-17 03:51:41'),
('BL17469535081694', 'HPSF003', '05', '2025', 7000000.00, 1.0, 318181.82, 0.0, 0.00, 145435.00, 0.00, 0.00, 560000.00, 105000.00, 0.00, -201383.18, '2025-05-17 03:51:44'),
('BL17469554925102', 'HPSF006', '05', '2025', 5000000.00, 1.0, 227272.73, 0.0, 0.00, 700000.00, 0.00, 0.00, 400000.00, 75000.00, 45227.27, 407045.45, '2025-05-17 03:51:41');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chamcong`
--

CREATE TABLE `chamcong` (
  `MaCC` varchar(10) NOT NULL,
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

INSERT INTO `chamcong` (`MaCC`, `MaNV`, `Ngay`, `GioVao`, `GioRa`, `GioTangCa`, `SoGioLam`, `TrangThai`, `GhiChu`, `HinhAnhVao`, `HinhAnhRa`) VALUES
('CC17462862', '90504', '2025-05-03', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Tự động cập nhật', NULL, NULL),
('CC17462864', 'HPSF001', '2025-05-03', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Tự động cập nhật', NULL, NULL),
('CC17462882', 'HPSF002', '2025-05-03', '23:03:37', '23:03:42', 0.00, 0.00, 'Đi muộn - Đã hoàn thành', ' | ', NULL, NULL),
('CC17463740', '90504', '2025-05-04', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Tự động cập nhật', NULL, NULL),
('CC17469930', 'HPSF006', '2025-05-12', '08:59:00', '17:05:00', 0.00, 8.00, 'Đã hoàn thành', ' | ', NULL, NULL),
('CC17472584', 'HPSF006', '2025-05-16', '09:00:00', '17:00:00', NULL, 8.00, 'Nghỉ phép - Đã hoàn thành', 'Tự động tạo từ đơn nghỉ phép NP03956', NULL, NULL),
('CC17473272', '90504', '2025-05-15', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Tự động cập nhật', NULL, NULL),
('CC17473273', 'HPSF001', '2025-05-15', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Tự động cập nhật', NULL, NULL),
('CC17473275', 'HPSF006', '2025-05-15', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Tự động cập nhật', NULL, NULL),
('CC17473276', 'HPSF007', '2025-05-15', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Tự động cập nhật', NULL, NULL),
('CC17473278', 'HPSF004', '2025-05-15', NULL, NULL, NULL, NULL, 'Vắng mặt', 'Tự động cập nhật', NULL, NULL),
('CC17473316', 'HPSF003', '2025-05-16', '00:54:52', '01:18:03', 0.00, 0.38, 'Đã hoàn thành', ' | ', 'HPSF003_20250516_005454_vao.png', 'HPSF003_20250516_011805_ra.png'),
('CC17473717', 'HPSF005', '2025-05-15', NULL, NULL, NULL, NULL, 'Chưa chấm công', 'Tạo bởi Admin', NULL, NULL),
('CC63ba3c59', '90504', '2025-05-21', '09:00:00', '17:00:00', NULL, 8.00, 'Nghỉ phép - Đã hoàn thành', 'Tự động tạo từ đơn nghỉ phép NP99175', NULL, NULL),
('CCcfc76dbd', 'HPSF006', '2025-05-19', '09:00:00', '17:00:00', NULL, 8.00, 'Nghỉ phép - Đã hoàn thành', 'Tự động tạo từ đơn nghỉ phép NP03956', NULL, NULL),
('CCe055b02b', 'HPSF006', '2025-05-17', '09:00:00', '17:00:00', NULL, 8.00, 'Nghỉ phép - Đã hoàn thành', 'Tự động tạo từ đơn nghỉ phép NP03956', NULL, NULL),
('CCe2b99f14', '90504', '2025-05-22', '09:00:00', '17:00:00', NULL, 8.00, 'Nghỉ phép - Đã hoàn thành', 'Tự động tạo từ đơn nghỉ phép NP99175', NULL, NULL);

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
('KT17462870', 'HPSF002', 'Khen thưởng', 'test', 'khenthuong_1746287018.jpg', 324234.00, '2025-05-03', '');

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
(1, '90504', '2025-02-10', NULL, 'ad', 'ad', 0.00, 'Vị trí hiện tại', '90504', '2025-05-17 13:16:08');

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
('L174695361', 'HPSF006', 5000000.00, 200000.00, 500000.00, 0.00, 0.00, 8.00, 1.50, 10.00, '2025-05-11', 'Được tạo bởi: Nguyễn Trần Kế Toán vào ngày 11/05/2025 15:53:35');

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
('90504', '90504_1746213121.jpg', 'Nguyễn Tuấn Minh', '0343523200', 'nguyentuanminhk3@gmail.com', '031203000456', '', 'Nam', '2003-05-24', '2025-02-10', 'ad', 'ad'),
('HPSF001', 'HPSF001_1747427163.png', 'Nguyễn Tuấn Minh', '1', 'admin@gmail.com', '1', '1', 'Nam', '2003-05-24', '2025-04-30', 'ad', 'ad'),
('HPSF002', 'HPSF002_1746264501.jpg', 'Nguyễn Văn A', '0901234567', 'Huethinguyen1111@gmail.com', '012345678902', 'Hải Phòng', 'Nam', '2025-05-03', '2025-05-03', 'NV', 'MKT'),
('HPSF003', 'HPSF003_1746289182.jpg', 'Nguyễn Văn B', '64563', 'hoanghuongsp@gmail.com', '436532465', NULL, 'Nữ', '2025-05-03', '2025-05-03', 'NV', 'KT'),
('HPSF004', 'HPSF004_1746898148.jpg', 'Nguyễn Nhân Sự', '3423423', 'nhansu@gmail.com', '541234', 'HP', 'Nam', '2003-05-11', '2025-05-11', 'NV', 'HR'),
('HPSF005', 'HPSF005_1746898185.png', 'Nguyễn Trần Kế Toán', '34523534265234', 'ketoan@gmail.com', '345235442', 'HP', 'Nữ', '2004-05-11', '2025-05-11', 'NV', 'KT'),
('HPSF006', 'HPSF006_1746948345.JPG', 'Nhân viên thông thường', '4523456234556', 'nhanvien@gmail.com', '254624562546245 ', 'HP', 'Nam', '2006-05-11', '2025-05-11', 'NV', 'BV'),
('HPSF007', 'HPSF007_1747242093.JPG', 'Nam', '8745789', 'a@gmail.com', '36865838', NULL, 'Nam', '0000-00-00', '0000-00-00', 'NV', 'BV'),
('HPSF008', 'HPSF008_1747426887.JPG', 'Nhân viên  mới', '243655234', 'nhanvien2@gmail.com', '35413452345', 'hgfh', 'Nam', '0000-00-00', '0000-00-00', 'NV', 'BV');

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
('90504', 'PN', 2025, 12);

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
('admin', '$2y$10$9JHMawer9cZ.SpzZWG6aN.NLU/O7ZdzerbePaW8J2SlgwWH07e.OO', 'ad', '90504', 0, NULL, '2025-05-03 16:16:39', '2025-05-08 17:56:33'),
('HPSF001', '$2y$10$qVxOyIfYvvB1BJsh1TxhveGk7CqOkTj8/ycYhYEshNzZxR0uv5sGa', 'ad', 'HPSF001', 0, NULL, '2025-05-03 16:16:39', '2025-05-03 16:37:05'),
('HPSF002', '$2y$10$A8MnReFOUz0LCef6ZpRzy..NRYlTe9.Hng.bfsevK2yXdqhGqiJTC', 'NV', 'HPSF002', 0, NULL, '2025-05-04 08:55:44', '2025-05-04 08:55:44'),
('HPSF003', '$2y$10$au.uQlGVQM7kKaZ1WsDL/OFROMIoLZUmzC.qkRh2ts8dTaKFZuS3W', 'NV', 'HPSF003', 0, NULL, '2025-05-03 16:20:33', '2025-05-17 06:08:50'),
('HPSF004', '$2y$10$MrGNvxAgFNjrNRUqoBv//uPTayyVoboCIlMnashc1Y/liV68a3dFC', 'NV', 'HPSF004', 0, NULL, '2025-05-10 17:29:57', '2025-05-10 17:29:57'),
('HPSF005', '$2y$10$J719hXo3EAJu/YfL26X57OuKkUaFhBUxHPWWo2s9VIxaxcn664wkW', 'NV', 'HPSF005', 0, NULL, '2025-05-10 17:30:28', '2025-05-10 17:30:28'),
('HPSF006', '$2y$10$MmKrtEv8Y7GvdB/hqYnc2.eYtx9itrrUMggJ/YmEGZG7DRJIllFSe', 'NV', 'HPSF006', 0, NULL, '2025-05-11 07:26:08', '2025-05-11 07:26:08');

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
  ADD PRIMARY KEY (`MaCC`),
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `hopdonglaodong`
--
ALTER TABLE `hopdonglaodong`
  MODIFY `MaHD` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `lichsucongtac`
--
ALTER TABLE `lichsucongtac`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
