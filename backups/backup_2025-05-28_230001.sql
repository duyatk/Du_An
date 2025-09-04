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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `backups`
--

LOCK TABLES `backups` WRITE;
/*!40000 ALTER TABLE `backups` DISABLE KEYS */;
INSERT INTO `backups` VALUES (1,'Sao lưu thủ công 27/04/2025 04:23:24','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-04-27_145747.sql',17873,'2025-04-27 14:57:47'),(2,'Sao lưu thủ công 30/04/2025 23:48:15','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-04-30_234819.sql',18295,'2025-04-30 23:48:19'),(3,'Tự động sao lưu 2025-05-01 02:33:10','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-01_023310.sql',18456,'2025-05-01 02:33:10'),(4,'Sao lưu thủ công 03/05/2025 02:27:30','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-03_022734.sql',13846,'2025-05-03 02:27:34'),(5,'Sao lưu thủ công 12/05/2025 02:55:30','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-12_025533.sql',17945,'2025-05-12 02:55:34'),(6,'Sao lưu thủ công 15/05/2025 14:38:45','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-15_143852.sql',22443,'2025-05-15 14:38:52'),(7,'Sao lưu thủ công 17/05/2025 04:14:42','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../../backups/backup_2025-05-17_041445.sql',27255,'2025-05-17 04:14:45'),(8,'Tự động sao lưu 2025-05-18 10:02:56','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-18_100256.sql',29228,'2025-05-18 10:02:56'),(9,'Tự động sao lưu 2025-05-27 10:25:36','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-27_102536.sql',29831,'2025-05-27 10:25:36'),(10,'Tự động sao lưu 2025-05-27 10:25:46','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-27_102546.sql',29991,'2025-05-27 10:25:46'),(11,'Tự động sao lưu 2025-05-27 23:00:01','C:\\xampp\\htdocs\\quanlynhanvien\\pages/../backups/backup_2025-05-27_230000.sql',30151,'2025-05-27 23:00:01');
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
INSERT INTO `bangluongthang` VALUES ('BL17483664007958','HPSF025','05','2025',7000000.00,3.0,954545.45,0.0,0.00,600000.00,0.00,150000.00,560000.00,105000.00,55465.91,684079.55,'2025-05-28 00:40:29');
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
INSERT INTO `chamcong` VALUES ('CC17462862','90504','2025-05-03',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17462864','HPSF001','2025-05-03',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17462882','HPSF002','2025-05-03','23:03:37','23:03:42',0.00,0.00,'Đi muộn - Đã hoàn thành',' | ',NULL,NULL),('CC17463740','90504','2025-05-04',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17469930','HPSF006','2025-05-12','08:59:00','17:05:00',0.00,8.00,'Đã hoàn thành',' | ',NULL,NULL),('CC17472002','HPSF009','2025-05-02','07:45:00','17:45:00',1.50,8.00,'Đã hoàn thành','Phó GĐ TC - Quản lý thời gian hiệu quả','HPSF009_vao.jpg','HPSF009_ra.jpg'),('CC17472003','HPSF010','2025-05-02','08:00:00','17:30:00',1.00,8.00,'Đã hoàn thành','TP IT - Họp review sprint','HPSF010_vao.jpg','HPSF010_ra.jpg'),('CC17472004','HPSF011','2025-05-02','08:00:00','18:00:00',2.00,8.00,'Đã hoàn thành','TP KT - Đóng sổ tháng 4','HPSF011_vao.jpg','HPSF011_ra.jpg'),('CC17472005','HPSF014','2025-05-02','08:15:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','PP IT - Tắc đường sáng','HPSF014_vao.jpg','HPSF014_ra.jpg'),('CC17472006','HPSF018','2025-05-02','08:30:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','Dev - Setup môi trường mới','HPSF018_vao.jpg','HPSF018_ra.jpg'),('CC17472007','HPSF020','2025-05-03',NULL,NULL,NULL,NULL,'Nghỉ ốm','NV KT - Cảm cúm',NULL,NULL),('CC17472008','HPSF021','2025-05-03','08:00:00','19:00:00',3.00,8.00,'Đã hoàn thành','NV KT - Tăng ca thay người nghỉ','HPSF021_vao.jpg','HPSF021_ra.jpg'),('CC17472009','HPSF012','2025-05-06','07:45:00','19:30:00',3.50,8.00,'Đã hoàn thành','TP HR - Tuyển dụng khẩn cấp','HPSF012_vao.jpg','HPSF012_ra.jpg'),('CC17472010','HPSF024','2025-05-06',NULL,NULL,NULL,NULL,'Vắng mặt','NV MKT - Không báo trước',NULL,NULL),('CC17472011','HPSF025','2025-05-06','09:15:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','NV MKT mới - Còn thích ứng','HPSF025_vao.jpg','HPSF025_ra.jpg'),('CC17472012','HPSF016','2025-05-07','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','PP HR - Phép cá nhân',NULL,NULL),('CC17472013','HPSF019','2025-05-07','08:00:00','20:00:00',4.00,8.00,'Đã hoàn thành','NV IT - Deploy production','HPSF019_vao.jpg','HPSF019_ra.jpg'),('CC17472020','HPSF008','2025-05-20','07:45:00','18:15:00',2.50,8.00,'Đã hoàn thành','Phó GĐ - Meeting với board directors','HPSF008_20250520_vao.jpg','HPSF008_20250520_ra.jpg'),('CC17472021','HPSF009','2025-05-20','08:00:00','17:30:00',1.00,8.00,'Đã hoàn thành','Phó GĐ TC - Báo cáo tài chính tháng 4','HPSF009_20250520_vao.jpg','HPSF009_20250520_ra.jpg'),('CC17472022','HPSF010','2025-05-20','08:15:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','TP IT - Traffic jam syndrome','HPSF010_20250520_vao.jpg','HPSF010_20250520_ra.jpg'),('CC17472023','HPSF013','2025-05-20','08:30:00','19:00:00',3.00,8.00,'Đi muộn - Đã hoàn thành','TP MKT - Campaign launch preparation','HPSF013_20250520_vao.jpg','HPSF013_20250520_ra.jpg'),('CC17472024','HPSF015','2025-05-20','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','PP KT - Routine financial check','HPSF015_20250520_vao.jpg','HPSF015_20250520_ra.jpg'),('CC17472025','HPSF018','2025-05-20','08:45:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','Dev - Monday morning debugging','HPSF018_20250520_vao.jpg','HPSF018_20250520_ra.jpg'),('CC17472026','HPSF023','2025-05-20',NULL,NULL,NULL,NULL,'Nghỉ ốm','HR - Stress-related absence',NULL,NULL),('CC17472027','HPSF008','2025-05-21','07:30:00','17:45:00',2.00,8.00,'Đã hoàn thành','Phó GĐ - Strategic planning session','HPSF008_20250521_vao.jpg','HPSF008_20250521_ra.jpg'),('CC17472028','HPSF011','2025-05-21','08:00:00','18:30:00',2.50,8.00,'Đã hoàn thành','TP KT - Month-end closing activities','HPSF011_20250521_vao.jpg','HPSF011_20250521_ra.jpg'),('CC17472029','HPSF012','2025-05-21','08:00:00','17:15:00',0.50,8.00,'Đã hoàn thành','TP HR - Recruitment interview marathon','HPSF012_20250521_vao.jpg','HPSF012_20250521_ra.jpg'),('CC17472030','HPSF014','2025-05-21','08:00:00','20:00:00',4.00,8.00,'Đã hoàn thành','PP IT - System maintenance window','HPSF014_20250521_vao.jpg','HPSF014_20250521_ra.jpg'),('CC17472031','HPSF019','2025-05-21','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','Dev - Peak productivity day','HPSF019_20250521_vao.jpg','HPSF019_20250521_ra.jpg'),('CC17472032','HPSF021','2025-05-21','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','NV KT - Data reconciliation','HPSF021_20250521_vao.jpg','HPSF021_20250521_ra.jpg'),('CC17472033','HPSF024','2025-05-21','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','NV MKT - Content creation flow','HPSF024_20250521_vao.jpg','HPSF024_20250521_ra.jpg'),('CC17472034','HPSF009','2025-05-22','08:00:00','17:30:00',1.00,8.00,'Đã hoàn thành','Phó GĐ TC - Mid-week financial review','HPSF009_20250522_vao.jpg','HPSF009_20250522_ra.jpg'),('CC17472035','HPSF010','2025-05-22','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','TP IT - Wednesday routine maintenance','HPSF010_20250522_vao.jpg','HPSF010_20250522_ra.jpg'),('CC17472036','HPSF013','2025-05-22','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','TP MKT - Campaign performance analysis','HPSF013_20250522_vao.jpg','HPSF013_20250522_ra.jpg'),('CC17472037','HPSF016','2025-05-22','08:30:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','PP HR - Hump day sluggishness','HPSF016_20250522_vao.jpg','HPSF016_20250522_ra.jpg'),('CC17472038','HPSF020','2025-05-22','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','NV KT - Mid-week consistency','HPSF020_20250522_vao.jpg','HPSF020_20250522_ra.jpg'),('CC17472039','HPSF022','2025-05-22',NULL,NULL,NULL,NULL,'Nghỉ phép','NV HR - Personal leave day',NULL,NULL),('CC17472040','HPSF025','2025-05-22','09:00:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','NV MKT mới - Still adapting to schedule','HPSF025_20250522_vao.jpg','HPSF025_20250522_ra.jpg'),('CC17472041','HPSF008','2025-05-23','07:45:00','18:00:00',2.25,8.00,'Đã hoàn thành','Phó GĐ - Pre-weekend strategy finalization','HPSF008_20250523_vao.jpg','HPSF008_20250523_ra.jpg'),('CC17472042','HPSF011','2025-05-23','08:00:00','19:00:00',3.00,8.00,'Đã hoàn thành','TP KT - Final push for monthly close','HPSF011_20250523_vao.jpg','HPSF011_20250523_ra.jpg'),('CC17472043','HPSF012','2025-05-23','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','TP HR - Interview scheduling','HPSF012_20250523_vao.jpg','HPSF012_20250523_ra.jpg'),('CC17472044','HPSF017','2025-05-23','08:00:00','17:30:00',1.00,8.00,'Đã hoàn thành','PP MKT - Campaign wrap-up preparations','HPSF017_20250523_vao.jpg','HPSF017_20250523_ra.jpg'),('CC17472045','HPSF018','2025-05-23','08:00:00','18:00:00',2.00,8.00,'Đã hoàn thành','Dev - Thursday code review marathon','HPSF018_20250523_vao.jpg','HPSF018_20250523_ra.jpg'),('CC17472046','HPSF023','2025-05-23','08:15:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','NV HR - Recovered from Tuesday absence','HPSF023_20250523_vao.jpg','HPSF023_20250523_ra.jpg'),('CC17472047','HPSF009','2025-05-24','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','Phó GĐ TC - Friday financial summary','HPSF009_20250524_vao.jpg','HPSF009_20250524_ra.jpg'),('CC17472048','HPSF010','2025-05-24','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','TP IT - End-of-week system backup','HPSF010_20250524_vao.jpg','HPSF010_20250524_ra.jpg'),('CC17472049','HPSF013','2025-05-24','08:30:00','18:00:00',2.00,8.00,'Đi muộn - Đã hoàn thành','TP MKT - Last-minute campaign adjustments','HPSF013_20250524_vao.jpg','HPSF013_20250524_ra.jpg'),('CC17472050','HPSF014','2025-05-24','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','PP IT - Friday maintenance routine','HPSF014_20250524_vao.jpg','HPSF014_20250524_ra.jpg'),('CC17472051','HPSF015','2025-05-24','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','PP KT - Week-end financial reconciliation','HPSF015_20250524_vao.jpg','HPSF015_20250524_ra.jpg'),('CC17472052','HPSF019','2025-05-24','08:45:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','Dev - Friday morning coffee extension','HPSF019_20250524_vao.jpg','HPSF019_20250524_ra.jpg'),('CC17472053','HPSF021','2025-05-24','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','NV KT - Closing week financial tasks','HPSF021_20250524_vao.jpg','HPSF021_20250524_ra.jpg'),('CC17472054','HPSF024','2025-05-24','08:15:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','NV MKT - Friday creative burst','HPSF024_20250524_vao.jpg','HPSF024_20250524_ra.jpg'),('CC17472055','HPSF008','2025-05-26','09:00:00','15:00:00',0.00,6.00,'Đã hoàn thành','Phó GĐ - Sunday strategic thinking','HPSF008_20250526_vao.jpg','HPSF008_20250526_ra.jpg'),('CC17472056','HPSF016','2025-05-26','19:00:00','07:00:00',0.00,8.00,'Đã hoàn thành','PP HR - Sunday night shift coverage','HPSF016_20250526_vao.jpg','HPSF016_20250527_ra.jpg'),('CC17472057','HPSF008','2025-05-27','07:30:00','17:30:00',1.50,8.00,'Đã hoàn thành','Phó GĐ - New week leadership kickoff','HPSF008_20250527_vao.jpg','HPSF008_20250527_ra.jpg'),('CC17472058','HPSF009','2025-05-27','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','Phó GĐ TC - Monday financial planning','HPSF009_20250527_vao.jpg','HPSF009_20250527_ra.jpg'),('CC17472059','HPSF011','2025-05-27','08:00:00','18:00:00',2.00,8.00,'Đã hoàn thành','TP KT - New week financial initiatives','HPSF011_20250527_vao.jpg','HPSF011_20250527_ra.jpg'),('CC17472060','HPSF012','2025-05-27','08:15:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','TP HR - Monday morning recruitment','HPSF012_20250527_vao.jpg','HPSF012_20250527_ra.jpg'),('CC17472061','HPSF017','2025-05-27','08:30:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','PP MKT - Monday motivation needed','HPSF017_20250527_vao.jpg','HPSF017_20250527_ra.jpg'),('CC17472062','HPSF020','2025-05-27','08:00:00','17:00:00',0.00,8.00,'Đã hoàn thành','NV KT - Consistent Monday performance','HPSF020_20250527_vao.jpg','HPSF020_20250527_ra.jpg'),('CC17472063','HPSF022','2025-05-27',NULL,NULL,NULL,NULL,'Nghỉ phép','NV HR - Extended weekend break',NULL,NULL),('CC17472064','HPSF025','2025-05-27','09:30:00','17:00:00',0.00,8.00,'Đi muộn - Đã hoàn thành','NV MKT mới - Monday adjustment disorder','HPSF025_20250527_vao.jpg','HPSF025_20250527_ra.jpg'),('CC17472584','HPSF006','2025-05-16','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP03956',NULL,NULL),('CC17473272','90504','2025-05-15',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17473273','HPSF001','2025-05-15',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17473275','HPSF006','2025-05-15',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17473278','HPSF004','2025-05-15',NULL,NULL,NULL,NULL,'Vắng mặt','Tự động cập nhật',NULL,NULL),('CC17473316','HPSF003','2025-05-16','00:54:52','01:18:03',0.00,0.38,'Đã hoàn thành',' | ','HPSF003_20250516_005454_vao.png','HPSF003_20250516_011805_ra.png'),('CC17473717','HPSF005','2025-05-15',NULL,NULL,NULL,NULL,'Chưa chấm công','Tạo bởi Admin',NULL,NULL),('CC17482822','HPSF008','2025-05-27','00:58:14',NULL,NULL,NULL,'Đang làm việc','','HPSF008_20250527_005815_vao.png',NULL),('CC63ba3c59','90504','2025-05-21','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP99175',NULL,NULL),('CCcfc76dbd','HPSF006','2025-05-19','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP03956',NULL,NULL),('CCe055b02b','HPSF006','2025-05-17','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP03956',NULL,NULL),('CCe2b99f14','90504','2025-05-22','09:00:00','17:00:00',NULL,8.00,'Nghỉ phép - Đã hoàn thành','Tự động tạo từ đơn nghỉ phép NP99175',NULL,NULL);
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
INSERT INTO `ktkl` VALUES ('KL17472005','HPSF024','Kỷ luật','Vắng mặt không phép ngày 06/05/2025',NULL,300000.00,'2025-05-06','Violation of Attendance Policy'),('KL17472006','HPSF025','Kỷ luật','Đi muộn liên tục trong tuần đầu',NULL,150000.00,'2025-05-06','First Warning - Punctuality'),('KL17472007','HPSF018','Kỷ luật','Vi phạm quy trình code review',NULL,200000.00,'2025-05-03','Technical Process Violation'),('KT17472001','HPSF010','Khen thưởng','Triển khai thành công hệ thống quản lý nhân viên','kt_hpsf010.jpg',5000000.00,'2025-05-01','Excellence in Project Management'),('KT17472002','HPSF011','Khen thưởng','Hoàn thành báo cáo tài chính Q1 xuất sắc','kt_hpsf011.jpg',3000000.00,'2025-04-30','Financial Excellence Award'),('KT17472003','HPSF021','Khen thưởng','Phát hiện sai sót trong quy trình kế toán','kt_hpsf021.jpg',1000000.00,'2025-05-02','Detail-oriented Performance'),('KT17472004','HPSF019','Khen thưởng','Giải quyết bug critical trong production','kt_hpsf019.jpg',2000000.00,'2025-05-07','Technical Problem Solving');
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
INSERT INTO `luong` VALUES ('L174629405','HPSF002',6000000.00,0.00,0.00,0.00,0.00,8.00,1.50,10.00,'2025-05-12',''),('L174635035','HPSF003',7000000.00,45435.00,100000.00,0.00,0.00,8.00,1.50,10.00,'2025-05-12',''),('L174695361','HPSF006',6000000.00,200000.00,500000.00,0.00,0.00,8.00,1.50,10.00,'2025-05-17','Được tạo bởi: Nguyễn Trần Kế Toán vào ngày 11/05/2025 15:53:35'),('L174708002','HPSF009',24000000.00,1000000.00,800000.00,0.00,0.00,8.00,1.50,20.00,'2025-05-01','Phó GĐ Tài chính - Mức lương cạnh tranh'),('L174708003','HPSF010',15000000.00,700000.00,600000.00,0.00,0.00,8.00,1.50,15.00,'2025-05-01','TP IT - Lương cạnh tranh ngành công nghệ'),('L174708004','HPSF011',16000000.00,700000.00,600000.00,0.00,0.00,8.00,1.50,16.00,'2025-05-01','TP Kế toán - Premium cho chuyên môn cao'),('L174708005','HPSF012',14000000.00,650000.00,550000.00,0.00,0.00,8.00,1.50,14.00,'2025-05-01','TP HR - Đầu tư vào nguồn nhân lực'),('L174708006','HPSF013',13500000.00,650000.00,550000.00,0.00,0.00,8.00,1.50,13.50,'2025-05-01','TP Marketing - Thúc đẩy tăng trưởng'),('L174708007','HPSF014',11000000.00,500000.00,400000.00,0.00,0.00,8.00,1.50,12.00,'2025-05-01','PP IT - Bridge Management Role'),('L174708008','HPSF015',11500000.00,500000.00,400000.00,0.00,0.00,8.00,1.50,12.50,'2025-05-01','PP Kế toán - Trách nhiệm tài chính'),('L174708009','HPSF016',10500000.00,450000.00,350000.00,0.00,0.00,8.00,1.50,11.00,'2025-05-01','PP HR - Quản lý nhân sự cấp trung'),('L174708010','HPSF017',10000000.00,450000.00,350000.00,0.00,0.00,8.00,1.50,10.50,'2025-05-01','PP Marketing - Sáng tạo và thực thi'),('L174708011','HPSF018',8500000.00,400000.00,300000.00,0.00,0.00,8.00,1.50,9.00,'2025-05-01','Dev IT - Competitive tech salary'),('L174708012','HPSF019',8000000.00,400000.00,300000.00,0.00,0.00,8.00,1.50,8.50,'2025-05-01','NV IT - Junior level'),('L174708013','HPSF020',7500000.00,350000.00,250000.00,0.00,0.00,8.00,1.50,8.00,'2025-05-01','NV Kế toán - Entry accounting'),('L174708014','HPSF021',7200000.00,350000.00,250000.00,0.00,0.00,8.00,1.50,7.50,'2025-05-01','NV Kế toán - Fresh graduate'),('L174708015','HPSF022',7800000.00,380000.00,280000.00,0.00,0.00,8.00,1.50,8.20,'2025-05-01','NV HR - People operations'),('L174708016','HPSF023',7300000.00,350000.00,250000.00,0.00,0.00,8.00,1.50,7.80,'2025-05-01','NV HR - Recruitment focus'),('L174708017','HPSF024',7600000.00,370000.00,270000.00,0.00,0.00,8.00,1.50,8.00,'2025-05-01','NV Marketing - Creative role'),('L174708018','HPSF025',7000000.00,350000.00,250000.00,0.00,0.00,8.00,1.50,7.50,'2025-05-01','NV Marketing - Junior position');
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
INSERT INTO `nghiphep` VALUES ('NP02789','HPSF022','TD','2025-05-28','2025-05-29',2,'Nghỉ là nghỉ','Từ chối','2025-05-28',NULL,'Đã bị từ chối bởi Nguyễn Tuấn Minh (ad) vào ngày 28/05/2025','2025-05-27 17:53:18'),('NP17472001','HPSF020','OM','2025-05-03','2025-05-03',1,'Cảm cúm, sốt cao 38.5°C','Đã duyệt','2025-05-02','HPSF015','Có giấy bác sĩ - BV Việt Tiệp','2025-05-27 17:18:03'),('NP17472002','HPSF016','PN','2025-05-07','2025-05-07',1,'Việc gia đình cấp thiết','Đã duyệt','2025-05-06','HPSF012','Phép năm - Family emergency','2025-05-27 17:18:03'),('NP17472004','HPSF013','CT','2025-05-20','2025-05-22',3,'Hội thảo Marketing - TP.HCM','Đã duyệt','2025-05-15','HPSF009','Professional Development','2025-05-27 17:18:03'),('NP17472005','HPSF025','TD','2025-05-25','2025-05-26',2,'Nghỉ cá nhân - thích ứng môi trường mới','Từ chối','2025-05-20','HPSF017','Nhân viên mới - cần ổn định công việc trước','2025-05-27 17:18:03');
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
INSERT INTO `nhanvien` VALUES ('90504','90504_1747477909.jpg','Nguyễn Tuấn Minh','0343523200','nguyentuanminhk3@gmail.com','031203000456','','Nam','2003-05-24','2025-02-10','ad','ad'),('HPSF001','HPSF001_1747477925.jpg','Nguyễn Tuấn Minh','1','admin@gmail.com','1','1','Nam','2003-05-24','2025-04-30','ad','ad'),('HPSF002','HPSF002_1747477941.jpg','Nguyễn Văn A','0901234567','Huethinguyen1111@gmail.com','012345678902','Hải Phòng','Nam','2025-05-03','2025-05-03','NV','MKT'),('HPSF003','HPSF003_1747477984.jpg','Nguyễn Văn B','64563','hoanghuongsp@gmail.com','436532465','','Nữ','2025-05-03','2025-05-03','NV','KT'),('HPSF004','HPSF004_1747477995.png','Nguyễn Nhân Sự','3423423','nhansu@gmail.com','541234','HP','Nam','2003-05-11','2025-05-11','NV','HR'),('HPSF005','HPSF005_1747478005.jpg','Nguyễn Trần Kế Toán','34523534265234','ketoan@gmail.com','345235442','HP','Nữ','2004-05-11','2025-05-11','NV','KT'),('HPSF006','HPSF006_1746948345.JPG','Nhân viên thông thường','4523456234556','nhanvien@gmail.com','254624562546245 ','HP','Nam','2006-05-11','2025-05-11','TP','BV'),('HPSF008','HPSF008_1747426887.JPG','Nhân viên  mới','243655234','nhanvien2@gmail.com','35413452345','hgfh','Nam','0000-00-00','0000-00-00','NV','BV'),('HPSF009','','Giám đốc','567345676354','giamdoc@gmail.com','5547634657345','An Lão','Nam','0000-00-00','0000-00-00','GĐ','GĐ'),('HPSF010','HPSF010_avatar.jpg','Lê Văn Hùng','0965432109','hung.le@company.com','012345678905','Số 8 Trần Phú, Hải Phòng','Nam','1990-12-10','2022-05-15','TP','IT1'),('HPSF011','HPSF011_avatar.jpg','Phạm Thị Mai','0954321098','mai.pham@company.com','012345678906','Số 33 Lê Thánh Tông, Hải Phòng','Nữ','1987-09-25','2021-08-20','TP','KT'),('HPSF012','HPSF012_avatar.jpg','Hoàng Minh Tuấn','0943210987','tuan.hoang@company.com','012345678907','Số 12 Hàng Kenh, Hải Phòng','Nam','1989-04-18','2022-01-10','TP','HR'),('HPSF013','HPSF013_avatar.jpg','Vũ Thị Hương','0932109876','huong.vu@company.com','012345678908','Số 45 Điện Biên Phủ, Hải Phòng','Nữ','1990-11-30','2022-06-01','TP','MKT'),('HPSF014','HPSF014_avatar.jpg','Đặng Quốc Việt','0921098765','viet.dang@company.com','012345678909','Số 67 Cát Linh, Hải Phòng','Nam','1993-08-14','2023-09-15','PP','IT1'),('HPSF015','HPSF015_avatar.jpg','Ngô Thị Thúy','0910987654','thuy.ngo@company.com','012345678910','Số 89 Lạch Tray, Hải Phòng','Nữ','1994-02-28','2023-11-01','PP','KT'),('HPSF016','HPSF016_avatar.jpg','Bùi Văn Nam','0909876543','nam.bui@company.com','012345678911','Số 101 Tô Hiệu, Hải Phòng','Nam','1992-06-12','2023-12-15','PP','HR'),('HPSF017','HPSF017_avatar.jpg','Lý Thị Hoa','0898765432','hoa.ly@company.com','012345678912','Số 123 Lách Tray, Hải Phòng','Nữ','1995-09-18','2024-01-10','PP','MKT'),('HPSF018','HPSF018_avatar.jpg','Trần Văn Dũng','0887654321','dung.tran@company.com','012345678913','Số 145 Nguyễn Công Trứ, Hải Phòng','Nam','1996-03-22','2024-02-01','NV','IT1'),('HPSF019','HPSF019_avatar.jpg','Phạm Thị Linh','0876543210','linh.pham@company.com','012345678914','Số 167 Lê Thánh Tông, Hải Phòng','Nữ','1997-07-15','2024-03-01','NV','IT1'),('HPSF020','HPSF020_avatar.jpg','Nguyễn Hoàng Long','0865432109','long.nguyen@company.com','012345678915','Số 189 Trần Phú, Hải Phòng','Nam','1995-12-08','2024-01-15','NV','KT'),('HPSF021','HPSF021_avatar.jpg','Lê Thị Minh','0854321098','minh.le@company.com','012345678916','Số 201 Điện Biên Phủ, Hải Phòng','Nữ','1998-05-12','2024-04-01','NV','KT'),('HPSF022','HPSF022_avatar.jpg','Hoàng Văn Đức','0843210987','duc.hoang@company.com','012345678917','Số 223 Cát Linh, Hải Phòng','Nam','1994-11-25','2023-10-01','NV','HR'),('HPSF023','HPSF023_avatar.jpg','Vũ Thị Lan','0832109876','lan.vu@company.com','012345678918','Số 245 Lạch Tray, Hải Phòng','Nữ','1996-08-30','2024-02-15','NV','HR'),('HPSF024','HPSF024_avatar.jpg','Đỗ Văn Hải','0821098765','hai.do@company.com','012345678919','Số 267 Tô Hiệu, Hải Phòng','Nam','1997-01-18','2024-03-15','NV','MKT'),('HPSF025','HPSF025_avatar.jpg','Phan Thị Thu','0810987654','thu.phan@company.com','012345678920','Số 289 Nguyễn Trãi, Hải Phòng','Nữ','1999-04-05','2024-05-01','NV','MKT');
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
INSERT INTO `soduphep` VALUES ('90504','PN',2025,12),('HPSF008','PN',2025,12),('HPSF009','PN',2025,16),('HPSF010','PN',2025,12),('HPSF011','PN',2025,14),('HPSF012','PN',2025,10),('HPSF013','PN',2025,9),('HPSF014','PN',2025,11),('HPSF015','PN',2025,13),('HPSF016','PN',2025,11),('HPSF017','PN',2025,12),('HPSF018','PN',2025,12),('HPSF019','PN',2025,12),('HPSF020','PN',2025,11),('HPSF021','PN',2025,12),('HPSF022','PN',2025,9),('HPSF023','PN',2025,12),('HPSF024','PN',2025,12),('HPSF025','PN',2025,12),('HPSF025','TD',2025,2);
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
INSERT INTO `taikhoan` VALUES ('admin','$2y$10$9JHMawer9cZ.SpzZWG6aN.NLU/O7ZdzerbePaW8J2SlgwWH07e.OO','ad','90504',0,NULL,'2025-05-03 16:16:39','2025-05-27 17:36:18'),('HPSF001','$2y$10$qVxOyIfYvvB1BJsh1TxhveGk7CqOkTj8/ycYhYEshNzZxR0uv5sGa','ad','HPSF001',0,NULL,'2025-05-03 16:16:39','2025-05-03 16:37:05'),('HPSF002','$2y$10$A8MnReFOUz0LCef6ZpRzy..NRYlTe9.Hng.bfsevK2yXdqhGqiJTC','NV','HPSF002',0,NULL,'2025-05-04 08:55:44','2025-05-04 08:55:44'),('HPSF003','$2y$10$au.uQlGVQM7kKaZ1WsDL/OFROMIoLZUmzC.qkRh2ts8dTaKFZuS3W','NV','HPSF003',1,'2025-05-27 02:24:44','2025-05-03 16:20:33','2025-05-26 19:24:44'),('HPSF004','$2y$10$MrGNvxAgFNjrNRUqoBv//uPTayyVoboCIlMnashc1Y/liV68a3dFC','NV','HPSF004',0,NULL,'2025-05-10 17:29:57','2025-05-10 17:29:57'),('HPSF005','$2y$10$J719hXo3EAJu/YfL26X57OuKkUaFhBUxHPWWo2s9VIxaxcn664wkW','NV','HPSF005',0,NULL,'2025-05-10 17:30:28','2025-05-10 17:30:28'),('HPSF006','$2y$10$1Eeg7SUpT33ALl4k9PGqUOwuXibSrYszDL0nud4AK3PnG54BAe/Ie','TP','HPSF006',0,NULL,'2025-05-23 14:57:40','2025-05-23 14:58:06'),('HPSF008','$2y$10$NwqcRlHv.GxnS.sGXNx0vOKdhn4Zs7gQND42dBLDSm1zWJHlQGqjK','NV','HPSF008',0,NULL,'2025-05-26 16:35:05','2025-05-26 16:35:05'),('HPSF009','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO1','PGĐ','HPSF009',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF010','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO2','TP','HPSF010',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF011','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO3','TP','HPSF011',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF012','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO4','TP','HPSF012',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF013','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO5','TP','HPSF013',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF014','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO6','PP','HPSF014',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF015','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO7','PP','HPSF015',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF016','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO8','PP','HPSF016',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF017','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNO9','PP','HPSF017',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF018','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOa','NV','HPSF018',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF019','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOb','NV','HPSF019',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF020','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOc','NV','HPSF020',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF021','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOd','NV','HPSF021',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF022','$2y$10$lS8uRY5xqe1I86yGwuWeEu/JkJBglI6IcGKyvWTRo/oRiIYkeT08i','NV','HPSF022',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:50:28'),('HPSF023','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOf','NV','HPSF023',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF024','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOg','NV','HPSF024',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03'),('HPSF025','$2y$10$abcdefghijklmnopqrstuvwxyz1234567890ABCDEFGHIJKLMNOh','NV','HPSF025',0,NULL,'2025-05-27 17:18:03','2025-05-27 17:18:03');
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

-- Dump completed on 2025-05-28 23:00:01
