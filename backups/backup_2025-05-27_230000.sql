-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: quanlynhanvien
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `backups`
--

DROP TABLE IF EXISTS `backups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `backups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `backup_name` varchar(255) NOT NULL,
  `backup_path` varchar(255) NOT NULL,
  `backup_size` int(11) NOT NULL,
  `backup_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `backups`
--

LOCK TABLES `backups` WRITE;
/*!40000 ALTER TABLE `backups` DISABLE KEYS */;
INSERT INTO `backups` VALUES (1,'Sao lưu thủ công 27/04/2025 04:23:24','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-04-27_145747.sql',17873,'2025-04-27 14:57:47'),(2,'Sao lưu thủ công 30/04/2025 23:48:15','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-04-30_234819.sql',18295,'2025-04-30 23:48:19'),(3,'Tự động sao lưu 2025-05-01 02:33:10','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-01_023310.sql',18456,'2025-05-01 02:33:10'),(4,'Sao lưu thủ công 03/05/2025 02:27:30','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-03_022734.sql',13846,'2025-05-03 02:27:34'),(5,'Sao lưu thủ công 12/05/2025 02:55:30','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-12_025533.sql',17945,'2025-05-12 02:55:34'),(6,'Sao lưu thủ công 15/05/2025 14:38:45','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-15_143852.sql',22443,'2025-05-15 14:38:52'),(7,'Sao lưu thủ công 17/05/2025 04:14:42','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-17_041445.sql',27255,'2025-05-17 04:14:45'),(8,'Tự động sao lưu 2025-05-18 10:02:56','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-18_100256.sql',29228,'2025-05-18 10:02:56'),(9,'Tự động sao lưu 2025-05-27 10:25:36','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-27_102536.sql',29831,'2025-05-27 10:25:36'),(10,'Tự động sao lưu 2025-05-27 10:25:46','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-27_102546.sql',29991,'2025-05-27 10:25:46');
/*!40000 ALTER TABLE `backups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bangluongthang`
--

DROP TABLE IF EXISTS `bangluongthang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `NgayCapNhat` datetime NOT NULL,
  PRIMARY KEY (`MaBangLuong`),
  KEY `MaNV` (`MaNV`),
  CONSTRAINT `bangluongthang_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bangluongthang`
--

LOCK TABLES `bangluongthang` WRITE;
/*!40000 ALTER TABLE `bangluongthang` DISABLE KEYS */;
INSERT INTO `bangluongthang` VALUES ('BL1746300536','HPSF002','05','2025',6000000.00,1.0,272727.27,0.0,0.00,0.00,324234.00,0.00,480000.00,90000.00,2696.13,24265.15,'2025-05-17 03:51:41'),('BL17469535081694','HPSF003','05','2025',7000000.00,1.0,318181.82,0.0,0.00,145435.00,0.00,0.00,560000.00,105000.00,0.00,-201383.18,'2025-05-17 03:51:44'),('BL17469554925102','HPSF006','05','2025',5000000.00,1.0,227272.73,0.0,0.00,700000.00,0.00,0.00,400000.00,75000.00,45227.27,407045.45,'2025-05-17 03:51:41');
/*!40000 ALTER TABLE `bangluongthang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chamcong`
--

DROP TABLE IF EXISTS `chamcong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `HinhAnhRa` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`MaCC`),
  KEY `MaNV` (`MaNV`),
  CONSTRAINT `chamcong_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chamcong`
--

LOCK TABLES `chamcong` WRITE;
/*!40000 ALTER TABLE `chamcong` DISABLE KEYS */;
INSERT INTO `chamcong` VALUES ('CC17462862','90504','2025-05-03',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17462864','HPSF001','2025-05-03',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17462882','HPSF002','2025-05-03','23:03:37','23:03:42',0.00,0.00,'Đi muộn - Đã hoàn thành',' | ',NULL,NULL),('CC17463740','90504','2025-05-04',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17469930','HPSF006','2025-05-12','08:59:00','17:05:00',0.00,8.00,'Đã hoàn thành',' | ',NULL,NULL),('CC17472584','HPSF006','2025-05-16','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP03956',NULL,NULL),('CC17473272','90504','2025-05-15',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17473273','HPSF001','2025-05-15',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17473275','HPSF006','2025-05-15',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17473278','HPSF004','2025-05-15',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17473316','HPSF003','2025-05-16','00:54:52','01:18:03',0.00,0.38,'Đã hoàn thành',' | ','HPSF003_20250516_005454_vao.png','HPSF003_20250516_011805_ra.png'),('CC17473717','HPSF005','2025-05-15',NULL,NULL,NULL,NULL,'Chưa chấm công','Tạo bởi Admin',NULL,NULL),('CC17482822','HPSF008','2025-05-27','00:58:14',NULL,NULL,NULL,'Đang làm việc','','HPSF008_20250527_005815_vao.png',NULL),('CC63ba3c59','90504','2025-05-21','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP99175',NULL,NULL),('CCcfc76dbd','HPSF006','2025-05-19','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP03956',NULL,NULL),('CCe055b02b','HPSF006','2025-05-17','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP03956',NULL,NULL),('CCe2b99f14','90504','2025-05-22','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP99175',NULL,NULL);
/*!40000 ALTER TABLE `chamcong` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chucvu`
--

DROP TABLE IF EXISTS `chucvu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chucvu` (
  `MaChucVu` varchar(10) NOT NULL,
  `TenChucVu` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  PRIMARY KEY (`MaChucVu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chucvu`
--

LOCK TABLES `chucvu` WRITE;
/*!40000 ALTER TABLE `chucvu` DISABLE KEYS */;
INSERT INTO `chucvu` VALUES ('ad','admin'),('GĐ','Giám đốc'),('NV','Nhân viên'),('PGĐ','Phó giám đốc'),('PP','Phó phòng'),('TP','Trưởng phòng'),('TTS','Thực tập sinh');
/*!40000 ALTER TABLE `chucvu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hopdonglaodong`
--

DROP TABLE IF EXISTS `hopdonglaodong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hopdonglaodong` (
  `MaHD` int(11) NOT NULL AUTO_INCREMENT,
  `MaNV` varchar(50) NOT NULL,
  `TenHopDong` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `FilePath` varchar(255) NOT NULL,
  `NgayTao` datetime DEFAULT current_timestamp(),
  `NgayHetHan` date DEFAULT NULL,
  `GhiChu` text DEFAULT NULL,
  PRIMARY KEY (`MaHD`),
  KEY `MaNV` (`MaNV`),
  CONSTRAINT `hopdonglaodong_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hopdonglaodong`
--

LOCK TABLES `hopdonglaodong` WRITE;
/*!40000 ALTER TABLE `hopdonglaodong` DISABLE KEYS */;
/*!40000 ALTER TABLE `hopdonglaodong` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ktkl`
--

DROP TABLE IF EXISTS `ktkl`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ktkl` (
  `MaKTKL` varchar(10) NOT NULL,
  `MaNV` varchar(10) DEFAULT NULL,
  `LoaiSuKien` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `MoTa` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `HinhAnh` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `SoTien` decimal(15,2) DEFAULT NULL,
  `NgayApDung` date NOT NULL,
  `GhiChu` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`MaKTKL`),
  KEY `MaNV` (`MaNV`),
  CONSTRAINT `ktkl_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ktkl`
--

LOCK TABLES `ktkl` WRITE;
/*!40000 ALTER TABLE `ktkl` DISABLE KEYS */;
/*!40000 ALTER TABLE `ktkl` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lichsucongtac`
--

DROP TABLE IF EXISTS `lichsucongtac`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lichsucongtac` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `MaNV` varchar(10) NOT NULL,
  `NgayBatDau` date NOT NULL,
  `NgayKetThuc` date DEFAULT NULL,
  `MaChucVu` varchar(10) DEFAULT NULL,
  `MaPhongBan` varchar(10) DEFAULT NULL,
  `Luong` decimal(15,2) DEFAULT NULL,
  `LyDoThayDoi` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `NguoiCapNhat` varchar(10) DEFAULT NULL,
  `NgayCapNhat` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`ID`),
  KEY `MaNV` (`MaNV`),
  KEY `MaChucVu` (`MaChucVu`),
  KEY `MaPhongBan` (`MaPhongBan`),
  KEY `NguoiCapNhat` (`NguoiCapNhat`),
  CONSTRAINT `lichsucongtac_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`),
  CONSTRAINT `lichsucongtac_ibfk_2` FOREIGN KEY (`MaChucVu`) REFERENCES `chucvu` (`MaChucVu`),
  CONSTRAINT `lichsucongtac_ibfk_3` FOREIGN KEY (`MaPhongBan`) REFERENCES `phongban` (`MaPb`),
  CONSTRAINT `lichsucongtac_ibfk_4` FOREIGN KEY (`NguoiCapNhat`) REFERENCES `nhanvien` (`MaNV`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lichsucongtac`
--

LOCK TABLES `lichsucongtac` WRITE;
/*!40000 ALTER TABLE `lichsucongtac` DISABLE KEYS */;
INSERT INTO `lichsucongtac` VALUES (1,'90504','2025-02-10',NULL,'ad','ad',0.00,'Vị trí hiện tại','90504','2025-05-17 13:16:08'),(2,'HPSF008','0000-00-00',NULL,'NV','BV',0.00,'Vị trí hiện tại','90504','2025-05-17 17:37:10'),(3,'HPSF006','2025-05-11','2025-05-17','NV','BV',5000000.00,'Vị trí hiện tại','90504','2025-05-17 17:41:45'),(4,'HPSF006','2025-05-18',NULL,'TP','BV',6000000.00,'Thăng chức - Tăng lương','90504','2025-05-17 17:45:40'),(5,'HPSF003','2025-05-03',NULL,'NV','KT',7000000.00,'Vị trí hiện tại','90504','2025-05-23 09:08:21');
/*!40000 ALTER TABLE `lichsucongtac` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `loainghiphep`
--

DROP TABLE IF EXISTS `loainghiphep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `loainghiphep` (
  `MaLoai` varchar(10) NOT NULL,
  `TenLoai` varchar(100) NOT NULL,
  `CoLuong` tinyint(1) DEFAULT 1,
  `TinhVaoPhepNam` tinyint(1) DEFAULT 1,
  `GhiChu` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`MaLoai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loainghiphep`
--

LOCK TABLES `loainghiphep` WRITE;
/*!40000 ALTER TABLE `loainghiphep` DISABLE KEYS */;
INSERT INTO `loainghiphep` VALUES ('CT','Công tác',1,0,NULL),('NLTT','Nghỉ lễ, tết',1,0,NULL),('OM','Nghỉ ốm',1,0,NULL),('PN','Phép năm',1,1,NULL),('TD','Tự do',0,1,NULL),('TS','Thai sản',1,0,NULL);
/*!40000 ALTER TABLE `loainghiphep` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `luong`
--

DROP TABLE IF EXISTS `luong`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `GhiChu` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`MaLuong`),
  KEY `MaNV` (`MaNV`),
  CONSTRAINT `luong_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `luong`
--

LOCK TABLES `luong` WRITE;
/*!40000 ALTER TABLE `luong` DISABLE KEYS */;
INSERT INTO `luong` VALUES ('L174629405','HPSF002',6000000.00,0.00,0.00,0.00,0.00,8.00,1.50,10.00,'2025-05-12',''),('L174635035','HPSF003',7000000.00,45435.00,100000.00,0.00,0.00,8.00,1.50,10.00,'2025-05-12',''),('L174695361','HPSF006',6000000.00,200000.00,500000.00,0.00,0.00,8.00,1.50,10.00,'2025-05-17','Được tạo bởi: Nguyễn Trần Kế Toán vào ngày 11/05/2025 15:53:35');
/*!40000 ALTER TABLE `luong` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nghiphep`
--

DROP TABLE IF EXISTS `nghiphep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `NgayCapNhat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`MaNP`),
  KEY `MaNV` (`MaNV`),
  KEY `MaLoai` (`MaLoai`),
  KEY `NguoiTao` (`NguoiTao`),
  CONSTRAINT `nghiphep_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`),
  CONSTRAINT `nghiphep_ibfk_2` FOREIGN KEY (`MaLoai`) REFERENCES `loainghiphep` (`MaLoai`),
  CONSTRAINT `nghiphep_ibfk_3` FOREIGN KEY (`NguoiTao`) REFERENCES `nhanvien` (`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nghiphep`
--

LOCK TABLES `nghiphep` WRITE;
/*!40000 ALTER TABLE `nghiphep` DISABLE KEYS */;
/*!40000 ALTER TABLE `nghiphep` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nghiviec`
--

DROP TABLE IF EXISTS `nghiviec`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `nghiviec` (
  `MaNghiViec` varchar(10) NOT NULL,
  `MaNV` varchar(10) DEFAULT NULL,
  `NgayThongBao` date NOT NULL,
  `NgayNghiViec` date NOT NULL,
  `LyDo` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `TinhTrangBanGiao` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `GhiChu` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`MaNghiViec`),
  KEY `MaNV` (`MaNV`),
  CONSTRAINT `nghiviec_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nghiviec`
--

LOCK TABLES `nghiviec` WRITE;
/*!40000 ALTER TABLE `nghiviec` DISABLE KEYS */;
/*!40000 ALTER TABLE `nghiviec` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nhanvien`
--

DROP TABLE IF EXISTS `nhanvien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `MaPb` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`MaNV`),
  UNIQUE KEY `SDT` (`SDT`),
  UNIQUE KEY `CCCD` (`CCCD`),
  UNIQUE KEY `Email` (`Email`),
  KEY `MaChucVu` (`MaChucVu`),
  KEY `MaPb` (`MaPb`),
  KEY `MaChucVu_2` (`MaChucVu`),
  KEY `MaPb_2` (`MaPb`),
  CONSTRAINT `nhanvien_ibfk_1` FOREIGN KEY (`MaChucVu`) REFERENCES `chucvu` (`MaChucVu`),
  CONSTRAINT `nhanvien_ibfk_2` FOREIGN KEY (`MaPb`) REFERENCES `phongban` (`MaPb`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nhanvien`
--

LOCK TABLES `nhanvien` WRITE;
/*!40000 ALTER TABLE `nhanvien` DISABLE KEYS */;
INSERT INTO `nhanvien` VALUES ('90504','90504_1747477909.jpg','Nguyễn Tuấn Minh','0343523200','nguyentuanminhk3@gmail.com','031203000456','','Nam','2003-05-24','2025-02-10','ad','ad'),('HPSF001','HPSF001_1747477925.jpg','Nguyễn Tuấn Minh','1','admin@gmail.com','1','1','Nam','2003-05-24','2025-04-30','ad','ad'),('HPSF002','HPSF002_1747477941.jpg','Nguyễn Văn A','0901234567','Huethinguyen1111@gmail.com','012345678902','Hải Phòng','Nam','2025-05-03','2025-05-03','NV','MKT'),('HPSF003','HPSF003_1747477984.jpg','Nguyễn Văn B','64563','hoanghuongsp@gmail.com','436532465','','Nữ','2025-05-03','2025-05-03','NV','KT'),('HPSF004','HPSF004_1747477995.png','Nguyễn Nhân Sự','3423423','nhansu@gmail.com','541234','HP','Nam','2003-05-11','2025-05-11','NV','HR'),('HPSF005','HPSF005_1747478005.jpg','Nguyễn Trần Kế Toán','34523534265234','ketoan@gmail.com','345235442','HP','Nữ','2004-05-11','2025-05-11','NV','KT'),('HPSF006','HPSF006_1746948345.JPG','Nhân viên thông thường','4523456234556','nhanvien@gmail.com','254624562546245 ','HP','Nam','2006-05-11','2025-05-11','TP','BV'),('HPSF008','HPSF008_1747426887.JPG','Nhân viên  mới','243655234','nhanvien2@gmail.com','35413452345','hgfh','Nam','0000-00-00','0000-00-00','NV','BV'),('HPSF009','','Giám đốc','567345676354','giamdoc@gmail.com','5547634657345','An Lão','Nam','0000-00-00','0000-00-00','GĐ','GĐ');
/*!40000 ALTER TABLE `nhanvien` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `otp_requests`
--

DROP TABLE IF EXISTS `otp_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `otp_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `MaNV` varchar(10) DEFAULT NULL,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `otp_code` (`otp_code`),
  KEY `MaNV` (`MaNV`),
  CONSTRAINT `otp_requests_ibfk_1` FOREIGN KEY (`MaNV`) REFERENCES `nhanvien` (`MaNV`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `otp_requests`
--

LOCK TABLES `otp_requests` WRITE;
/*!40000 ALTER TABLE `otp_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `otp_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `phongban`
--

DROP TABLE IF EXISTS `phongban`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `phongban` (
  `MaPb` varchar(10) NOT NULL,
  `TenPhongBan` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  PRIMARY KEY (`MaPb`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `phongban`
--

LOCK TABLES `phongban` WRITE;
/*!40000 ALTER TABLE `phongban` DISABLE KEYS */;
INSERT INTO `phongban` VALUES ('ad','admin'),('BV','Bảo vệ'),('GĐ','Giám đốc'),('HR','Nhân sự'),('IT1','Internet'),('KT','Kế toán'),('LU','Luật'),('MKT','Marketing');
/*!40000 ALTER TABLE `phongban` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `soduphep`
--

DROP TABLE IF EXISTS `soduphep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `soduphep` (
  `MaNV` varchar(10) NOT NULL,
  `MaLoai` varchar(10) NOT NULL,
  `Nam` int(11) NOT NULL,
  `SoNgayConLai` int(11) DEFAULT 0,
  PRIMARY KEY (`MaNV`,`MaLoai`,`Nam`),
  KEY `MaLoai` (`MaLoai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `soduphep`
--

LOCK TABLES `soduphep` WRITE;
/*!40000 ALTER TABLE `soduphep` DISABLE KEYS */;
INSERT INTO `soduphep` VALUES ('90504','PN',2025,12),('HPSF008','PN',2025,12);
/*!40000 ALTER TABLE `soduphep` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suckhoe`
--

DROP TABLE IF EXISTS `suckhoe`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
  `NgayTao` varchar(10) NOT NULL,
  PRIMARY KEY (`MaSK`),
  KEY `fk_suckhoe_nhanvien` (`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suckhoe`
--

LOCK TABLES `suckhoe` WRITE;
/*!40000 ALTER TABLE `suckhoe` DISABLE KEYS */;
/*!40000 ALTER TABLE `suckhoe` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `taikhoan`
--

DROP TABLE IF EXISTS `taikhoan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `taikhoan` (
  `Taikhoan` varchar(50) NOT NULL,
  `Matkhau` varchar(255) NOT NULL,
  `MaChucVu` varchar(50) NOT NULL,
  `MaNV` varchar(10) DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `last_failed_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`Taikhoan`),
  UNIQUE KEY `MaNV` (`MaNV`),
  KEY `MaChucVu` (`MaChucVu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `taikhoan`
--

LOCK TABLES `taikhoan` WRITE;
/*!40000 ALTER TABLE `taikhoan` DISABLE KEYS */;
INSERT INTO `taikhoan` VALUES ('admin','$2y$10$9JHMawer9cZ.SpzZWG6aN.NLU/O7ZdzerbePaW8J2SlgwWH07e.OO','ad','90504',0,NULL,'2025-05-03 16:16:39','2025-05-08 17:56:33'),('HPSF001','$2y$10$qVxOyIfYvvB1BJsh1TxhveGk7CqOkTj8/ycYhYEshNzZxR0uv5sGa','ad','HPSF001',0,NULL,'2025-05-03 16:16:39','2025-05-03 16:37:05'),('HPSF002','$2y$10$A8MnReFOUz0LCef6ZpRzy..NRYlTe9.Hng.bfsevK2yXdqhGqiJTC','NV','HPSF002',0,NULL,'2025-05-04 08:55:44','2025-05-04 08:55:44'),('HPSF003','$2y$10$au.uQlGVQM7kKaZ1WsDL/OFROMIoLZUmzC.qkRh2ts8dTaKFZuS3W','NV','HPSF003',1,'2025-05-27 02:24:44','2025-05-03 16:20:33','2025-05-26 19:24:44'),('HPSF004','$2y$10$MrGNvxAgFNjrNRUqoBv//uPTayyVoboCIlMnashc1Y/liV68a3dFC','NV','HPSF004',0,NULL,'2025-05-10 17:29:57','2025-05-10 17:29:57'),('HPSF005','$2y$10$J719hXo3EAJu/YfL26X57OuKkUaFhBUxHPWWo2s9VIxaxcn664wkW','NV','HPSF005',0,NULL,'2025-05-10 17:30:28','2025-05-10 17:30:28'),('HPSF006','$2y$10$1Eeg7SUpT33ALl4k9PGqUOwuXibSrYszDL0nud4AK3PnG54BAe/Ie','TP','HPSF006',0,NULL,'2025-05-23 14:57:40','2025-05-23 14:58:06'),('HPSF008','$2y$10$NwqcRlHv.GxnS.sGXNx0vOKdhn4Zs7gQND42dBLDSm1zWJHlQGqjK','NV','HPSF008',0,NULL,'2025-05-26 16:35:05','2025-05-26 16:35:05');
/*!40000 ALTER TABLE `taikhoan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `thongbaosuckhoe`
--

DROP TABLE IF EXISTS `thongbaosuckhoe`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `thongbaosuckhoe` (
  `MaTB` varchar(10) NOT NULL,
  `MaNV` varchar(10) NOT NULL,
  `MaSK` varchar(10) DEFAULT NULL,
  `LoaiTB` varchar(20) NOT NULL,
  `NoiDung` text NOT NULL,
  `DaDoc` tinyint(1) NOT NULL DEFAULT 0,
  `NgayTao` varchar(10) NOT NULL,
  `NgayDoc` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`MaTB`),
  KEY `fk_thongbao_nhanvien` (`MaNV`),
  KEY `fk_thongbao_suckhoe` (`MaSK`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `thongbaosuckhoe`
--

LOCK TABLES `thongbaosuckhoe` WRITE;
/*!40000 ALTER TABLE `thongbaosuckhoe` DISABLE KEYS */;
/*!40000 ALTER TABLE `thongbaosuckhoe` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tiensubenh`
--

DROP TABLE IF EXISTS `tiensubenh`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tiensubenh` (
  `MaTSB` varchar(10) NOT NULL,
  `MaNV` varchar(10) NOT NULL,
  `TenBenh` varchar(100) NOT NULL,
  `MoTa` text DEFAULT NULL,
  `NgayPhatHien` varchar(10) NOT NULL,
  `TinhTrang` varchar(20) NOT NULL,
  `GhiChu` text DEFAULT NULL,
  `NgayTao` varchar(10) NOT NULL,
  PRIMARY KEY (`MaTSB`),
  KEY `fk_tiensubenh_nhanvien` (`MaNV`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tiensubenh`
--

LOCK TABLES `tiensubenh` WRITE;
/*!40000 ALTER TABLE `tiensubenh` DISABLE KEYS */;
/*!40000 ALTER TABLE `tiensubenh` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-05-27 23:00:01
