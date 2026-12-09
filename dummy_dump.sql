-- MySQL dump 10.13  Distrib 8.0.34, for Win64 (x86_64)
--
-- Host: localhost    Database: dummy
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6','i:2;',1796801450),('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6:timer','i:1796801450;',1796801450),('laravel-cache-spatie.permission.cache','a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:206:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:22:\"ViewAny:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:19:\"View:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:21:\"Create:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:21:\"Update:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:21:\"Delete:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:24:\"DeleteAny:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:22:\"Restore:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:26:\"ForceDelete:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:29:\"ForceDeleteAny:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:25:\"RestoreAny:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:24:\"Replicate:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:22:\"Reorder:ChartOfAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:16:\"ViewAny:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:13:\"View:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:15:\"Create:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:15:\"Update:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:15:\"Delete:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:18:\"DeleteAny:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:16:\"Restore:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:20:\"ForceDelete:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:23:\"ForceDeleteAny:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:19:\"RestoreAny:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:18:\"Replicate:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:16:\"Reorder:Customer\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:16:\"ViewAny:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:13:\"View:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:15:\"Create:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:15:\"Update:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:15:\"Delete:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:18:\"DeleteAny:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:16:\"Restore:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:20:\"ForceDelete:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:23:\"ForceDeleteAny:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:19:\"RestoreAny:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:18:\"Replicate:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:16:\"Reorder:Employee\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:20:\"ViewAny:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:17:\"View:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:19:\"Create:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:19:\"Update:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:19:\"Delete:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:22:\"DeleteAny:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:20:\"Restore:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:24:\"ForceDelete:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:27:\"ForceDeleteAny:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:23:\"RestoreAny:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:22:\"Replicate:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:20:\"Reorder:JournalEntry\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:16:\"ViewAny:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:13:\"View:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:15:\"Create:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:15:\"Update:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:15:\"Delete:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:18:\"DeleteAny:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:16:\"Restore:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:20:\"ForceDelete:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:23:\"ForceDeleteAny:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:19:\"RestoreAny:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:18:\"Replicate:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:16:\"Reorder:Material\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:26:\"ViewAny:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:23:\"View:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:25:\"Create:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:25:\"Update:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:25:\"Delete:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:28:\"DeleteAny:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:66;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:26:\"Restore:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:67;a:4:{s:1:\"a\";i:68;s:1:\"b\";s:30:\"ForceDelete:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:68;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:33:\"ForceDeleteAny:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:69;a:4:{s:1:\"a\";i:70;s:1:\"b\";s:29:\"RestoreAny:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:70;a:4:{s:1:\"a\";i:71;s:1:\"b\";s:28:\"Replicate:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:71;a:4:{s:1:\"a\";i:72;s:1:\"b\";s:26:\"Reorder:OperationalExpense\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:72;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:22:\"ViewAny:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:73;a:4:{s:1:\"a\";i:74;s:1:\"b\";s:19:\"View:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:74;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:21:\"Create:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:75;a:4:{s:1:\"a\";i:76;s:1:\"b\";s:21:\"Update:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:76;a:4:{s:1:\"a\";i:77;s:1:\"b\";s:21:\"Delete:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:77;a:4:{s:1:\"a\";i:78;s:1:\"b\";s:24:\"DeleteAny:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:78;a:4:{s:1:\"a\";i:79;s:1:\"b\";s:22:\"Restore:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:79;a:4:{s:1:\"a\";i:80;s:1:\"b\";s:26:\"ForceDelete:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:80;a:4:{s:1:\"a\";i:81;s:1:\"b\";s:29:\"ForceDeleteAny:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:81;a:4:{s:1:\"a\";i:82;s:1:\"b\";s:25:\"RestoreAny:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:82;a:4:{s:1:\"a\";i:83;s:1:\"b\";s:24:\"Replicate:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:83;a:4:{s:1:\"a\";i:84;s:1:\"b\";s:22:\"Reorder:PaymentAccount\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:84;a:4:{s:1:\"a\";i:85;s:1:\"b\";s:15:\"ViewAny:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:85;a:4:{s:1:\"a\";i:86;s:1:\"b\";s:12:\"View:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:86;a:4:{s:1:\"a\";i:87;s:1:\"b\";s:14:\"Create:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:87;a:4:{s:1:\"a\";i:88;s:1:\"b\";s:14:\"Update:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:88;a:4:{s:1:\"a\";i:89;s:1:\"b\";s:14:\"Delete:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:89;a:4:{s:1:\"a\";i:90;s:1:\"b\";s:17:\"DeleteAny:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:90;a:4:{s:1:\"a\";i:91;s:1:\"b\";s:15:\"Restore:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:91;a:4:{s:1:\"a\";i:92;s:1:\"b\";s:19:\"ForceDelete:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:92;a:4:{s:1:\"a\";i:93;s:1:\"b\";s:22:\"ForceDeleteAny:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:93;a:4:{s:1:\"a\";i:94;s:1:\"b\";s:18:\"RestoreAny:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:94;a:4:{s:1:\"a\";i:95;s:1:\"b\";s:17:\"Replicate:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:95;a:4:{s:1:\"a\";i:96;s:1:\"b\";s:15:\"Reorder:Payroll\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:96;a:4:{s:1:\"a\";i:97;s:1:\"b\";s:23:\"ViewAny:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:97;a:4:{s:1:\"a\";i:98;s:1:\"b\";s:20:\"View:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:98;a:4:{s:1:\"a\";i:99;s:1:\"b\";s:22:\"Create:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:99;a:4:{s:1:\"a\";i:100;s:1:\"b\";s:22:\"Update:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:100;a:4:{s:1:\"a\";i:101;s:1:\"b\";s:22:\"Delete:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:101;a:4:{s:1:\"a\";i:102;s:1:\"b\";s:25:\"DeleteAny:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:102;a:4:{s:1:\"a\";i:103;s:1:\"b\";s:23:\"Restore:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:103;a:4:{s:1:\"a\";i:104;s:1:\"b\";s:27:\"ForceDelete:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:104;a:4:{s:1:\"a\";i:105;s:1:\"b\";s:30:\"ForceDeleteAny:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:105;a:4:{s:1:\"a\";i:106;s:1:\"b\";s:26:\"RestoreAny:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:106;a:4:{s:1:\"a\";i:107;s:1:\"b\";s:25:\"Replicate:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:107;a:4:{s:1:\"a\";i:108;s:1:\"b\";s:23:\"Reorder:ProductCategory\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:108;a:4:{s:1:\"a\";i:109;s:1:\"b\";s:23:\"ViewAny:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:109;a:4:{s:1:\"a\";i:110;s:1:\"b\";s:20:\"View:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:110;a:4:{s:1:\"a\";i:111;s:1:\"b\";s:22:\"Create:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:111;a:4:{s:1:\"a\";i:112;s:1:\"b\";s:22:\"Update:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:112;a:4:{s:1:\"a\";i:113;s:1:\"b\";s:22:\"Delete:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:113;a:4:{s:1:\"a\";i:114;s:1:\"b\";s:25:\"DeleteAny:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:114;a:4:{s:1:\"a\";i:115;s:1:\"b\";s:23:\"Restore:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:115;a:4:{s:1:\"a\";i:116;s:1:\"b\";s:27:\"ForceDelete:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:116;a:4:{s:1:\"a\";i:117;s:1:\"b\";s:30:\"ForceDeleteAny:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:117;a:4:{s:1:\"a\";i:118;s:1:\"b\";s:26:\"RestoreAny:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:118;a:4:{s:1:\"a\";i:119;s:1:\"b\";s:25:\"Replicate:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:119;a:4:{s:1:\"a\";i:120;s:1:\"b\";s:23:\"Reorder:ProductionOrder\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:120;a:4:{s:1:\"a\";i:121;s:1:\"b\";s:15:\"ViewAny:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:121;a:4:{s:1:\"a\";i:122;s:1:\"b\";s:12:\"View:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:122;a:4:{s:1:\"a\";i:123;s:1:\"b\";s:14:\"Create:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:123;a:4:{s:1:\"a\";i:124;s:1:\"b\";s:14:\"Update:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:124;a:4:{s:1:\"a\";i:125;s:1:\"b\";s:14:\"Delete:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:125;a:4:{s:1:\"a\";i:126;s:1:\"b\";s:17:\"DeleteAny:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:126;a:4:{s:1:\"a\";i:127;s:1:\"b\";s:15:\"Restore:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:127;a:4:{s:1:\"a\";i:128;s:1:\"b\";s:19:\"ForceDelete:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:128;a:4:{s:1:\"a\";i:129;s:1:\"b\";s:22:\"ForceDeleteAny:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:129;a:4:{s:1:\"a\";i:130;s:1:\"b\";s:18:\"RestoreAny:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:130;a:4:{s:1:\"a\";i:131;s:1:\"b\";s:17:\"Replicate:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:131;a:4:{s:1:\"a\";i:132;s:1:\"b\";s:15:\"Reorder:Product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:132;a:4:{s:1:\"a\";i:133;s:1:\"b\";s:16:\"ViewAny:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:133;a:4:{s:1:\"a\";i:134;s:1:\"b\";s:13:\"View:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:134;a:4:{s:1:\"a\";i:135;s:1:\"b\";s:15:\"Create:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:135;a:4:{s:1:\"a\";i:136;s:1:\"b\";s:15:\"Update:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:136;a:4:{s:1:\"a\";i:137;s:1:\"b\";s:15:\"Delete:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:137;a:4:{s:1:\"a\";i:138;s:1:\"b\";s:18:\"DeleteAny:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:138;a:4:{s:1:\"a\";i:139;s:1:\"b\";s:16:\"Restore:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:139;a:4:{s:1:\"a\";i:140;s:1:\"b\";s:20:\"ForceDelete:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:140;a:4:{s:1:\"a\";i:141;s:1:\"b\";s:23:\"ForceDeleteAny:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:141;a:4:{s:1:\"a\";i:142;s:1:\"b\";s:19:\"RestoreAny:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:142;a:4:{s:1:\"a\";i:143;s:1:\"b\";s:18:\"Replicate:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:143;a:4:{s:1:\"a\";i:144;s:1:\"b\";s:16:\"Reorder:Purchase\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:144;a:4:{s:1:\"a\";i:145;s:1:\"b\";s:12:\"ViewAny:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:145;a:4:{s:1:\"a\";i:146;s:1:\"b\";s:9:\"View:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:146;a:4:{s:1:\"a\";i:147;s:1:\"b\";s:11:\"Create:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:147;a:4:{s:1:\"a\";i:148;s:1:\"b\";s:11:\"Update:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:148;a:4:{s:1:\"a\";i:149;s:1:\"b\";s:11:\"Delete:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:149;a:4:{s:1:\"a\";i:150;s:1:\"b\";s:14:\"DeleteAny:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:150;a:4:{s:1:\"a\";i:151;s:1:\"b\";s:12:\"Restore:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:151;a:4:{s:1:\"a\";i:152;s:1:\"b\";s:16:\"ForceDelete:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:152;a:4:{s:1:\"a\";i:153;s:1:\"b\";s:19:\"ForceDeleteAny:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:153;a:4:{s:1:\"a\";i:154;s:1:\"b\";s:15:\"RestoreAny:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:154;a:4:{s:1:\"a\";i:155;s:1:\"b\";s:14:\"Replicate:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:155;a:4:{s:1:\"a\";i:156;s:1:\"b\";s:12:\"Reorder:Sale\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:156;a:4:{s:1:\"a\";i:157;s:1:\"b\";s:12:\"ViewAny:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:157;a:4:{s:1:\"a\";i:158;s:1:\"b\";s:9:\"View:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:158;a:4:{s:1:\"a\";i:159;s:1:\"b\";s:11:\"Create:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:159;a:4:{s:1:\"a\";i:160;s:1:\"b\";s:11:\"Update:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:160;a:4:{s:1:\"a\";i:161;s:1:\"b\";s:11:\"Delete:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:161;a:4:{s:1:\"a\";i:162;s:1:\"b\";s:14:\"DeleteAny:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:162;a:4:{s:1:\"a\";i:163;s:1:\"b\";s:12:\"Restore:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:163;a:4:{s:1:\"a\";i:164;s:1:\"b\";s:16:\"ForceDelete:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:164;a:4:{s:1:\"a\";i:165;s:1:\"b\";s:19:\"ForceDeleteAny:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:165;a:4:{s:1:\"a\";i:166;s:1:\"b\";s:15:\"RestoreAny:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:166;a:4:{s:1:\"a\";i:167;s:1:\"b\";s:14:\"Replicate:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:167;a:4:{s:1:\"a\";i:168;s:1:\"b\";s:12:\"Reorder:User\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:168;a:4:{s:1:\"a\";i:169;s:1:\"b\";s:14:\"ViewAny:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:169;a:4:{s:1:\"a\";i:170;s:1:\"b\";s:11:\"View:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:170;a:4:{s:1:\"a\";i:171;s:1:\"b\";s:13:\"Create:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:171;a:4:{s:1:\"a\";i:172;s:1:\"b\";s:13:\"Update:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:172;a:4:{s:1:\"a\";i:173;s:1:\"b\";s:13:\"Delete:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:173;a:4:{s:1:\"a\";i:174;s:1:\"b\";s:16:\"DeleteAny:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:174;a:4:{s:1:\"a\";i:175;s:1:\"b\";s:14:\"Restore:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:175;a:4:{s:1:\"a\";i:176;s:1:\"b\";s:18:\"ForceDelete:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:176;a:4:{s:1:\"a\";i:177;s:1:\"b\";s:21:\"ForceDeleteAny:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:177;a:4:{s:1:\"a\";i:178;s:1:\"b\";s:17:\"RestoreAny:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:178;a:4:{s:1:\"a\";i:179;s:1:\"b\";s:16:\"Replicate:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:179;a:4:{s:1:\"a\";i:180;s:1:\"b\";s:14:\"Reorder:Vendor\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:2;i:1;i:3;}}i:180;a:4:{s:1:\"a\";i:181;s:1:\"b\";s:12:\"ViewAny:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:181;a:4:{s:1:\"a\";i:182;s:1:\"b\";s:9:\"View:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:182;a:4:{s:1:\"a\";i:183;s:1:\"b\";s:11:\"Create:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:183;a:4:{s:1:\"a\";i:184;s:1:\"b\";s:11:\"Update:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:184;a:4:{s:1:\"a\";i:185;s:1:\"b\";s:11:\"Delete:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:185;a:4:{s:1:\"a\";i:186;s:1:\"b\";s:14:\"DeleteAny:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:186;a:4:{s:1:\"a\";i:187;s:1:\"b\";s:12:\"Restore:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:187;a:4:{s:1:\"a\";i:188;s:1:\"b\";s:16:\"ForceDelete:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:188;a:4:{s:1:\"a\";i:189;s:1:\"b\";s:19:\"ForceDeleteAny:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:189;a:4:{s:1:\"a\";i:190;s:1:\"b\";s:15:\"RestoreAny:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:190;a:4:{s:1:\"a\";i:191;s:1:\"b\";s:14:\"Replicate:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:191;a:4:{s:1:\"a\";i:192;s:1:\"b\";s:12:\"Reorder:Role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:192;a:4:{s:1:\"a\";i:193;s:1:\"b\";s:22:\"View:SaleStatsOverview\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:193;a:4:{s:1:\"a\";i:194;s:1:\"b\";s:22:\"View:SalesRevenueChart\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:194;a:4:{s:1:\"a\";i:195;s:1:\"b\";s:24:\"View:SalesStatusPieChart\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:195;a:4:{s:1:\"a\";i:196;s:1:\"b\";s:28:\"View:TopSellingVariantsChart\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:196;a:4:{s:1:\"a\";i:197;s:1:\"b\";s:26:\"View:UpcomingDeadlineTable\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:197;a:4:{s:1:\"a\";i:198;s:1:\"b\";s:25:\"View:ProductionQueueTable\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:198;a:4:{s:1:\"a\";i:199;s:1:\"b\";s:28:\"View:ProductionStatsOverview\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:199;a:4:{s:1:\"a\";i:200;s:1:\"b\";s:25:\"View:ProductionStageChart\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:200;a:4:{s:1:\"a\";i:201;s:1:\"b\";s:26:\"View:ProductionOutputChart\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:201;a:4:{s:1:\"a\";i:202;s:1:\"b\";s:26:\"View:ProductionOrdersTable\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:202;a:4:{s:1:\"a\";i:203;s:1:\"b\";s:24:\"View:ProductionCostTable\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:203;a:4:{s:1:\"a\";i:204;s:1:\"b\";s:25:\"View:PayrollStatsOverview\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:204;a:4:{s:1:\"a\";i:205;s:1:\"b\";s:31:\"View:UnpaidProductionWagesTable\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:205;a:4:{s:1:\"a\";i:206;s:1:\"b\";s:24:\"View:PayrollExpenseChart\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}}s:5:\"roles\";a:2:{i:0;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:11:\"super_admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:9:\"secretary\";s:1:\"c\";s:3:\"web\";}}}',1796887800);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chart_of_accounts`
--

DROP TABLE IF EXISTS `chart_of_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chart_of_accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_account_id` int DEFAULT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `normal_balance` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_postable` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chart_of_accounts_code_unique` (`code`),
  CONSTRAINT `coa_normal_balance_valid` CHECK ((`normal_balance` in (_utf8mb4'debit',_utf8mb4'credit'))),
  CONSTRAINT `coa_type_valid` CHECK ((`type` in (_utf8mb4'asset',_utf8mb4'liability',_utf8mb4'equity',_utf8mb4'revenue',_utf8mb4'cogs',_utf8mb4'expense')))
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chart_of_accounts`
--

LOCK TABLES `chart_of_accounts` WRITE;
/*!40000 ALTER TABLE `chart_of_accounts` DISABLE KEYS */;
INSERT INTO `chart_of_accounts` VALUES (1,NULL,'1101','Kas','asset','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(2,NULL,'1102','Bank','asset','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(3,NULL,'1201','Piutang Usaha','asset','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(4,NULL,'1301','Persediaan Bahan Baku','asset','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(5,NULL,'1302','Persediaan Barang Jadi','asset','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(6,NULL,'1501','PPN Masukan','asset','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(7,NULL,'2101','Hutang Usaha','liability','credit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(8,NULL,'3101','Modal Pemilik','equity','credit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(9,NULL,'4101','Penjualan','revenue','credit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(10,NULL,'4102','Diskon Penjualan','revenue','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(11,NULL,'4201','Pendapatan Ongkir','revenue','credit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(12,NULL,'5101','Harga Pokok Penjualan','cogs','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(13,NULL,'5201','Biaya Angkut Pembelian','cogs','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(14,NULL,'5202','Potongan Pembelian','cogs','credit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(15,NULL,'6101','Beban Gaji','expense','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(16,NULL,'6102','Beban Listrik & Air','expense','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(17,NULL,'6103','Beban Sewa','expense','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(18,NULL,'6104','Beban Upah Produksi','expense','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(19,NULL,'6199','Beban Lain-lain','expense','debit',1,1,NULL,'2026-11-25 14:42:34','2026-11-25 14:42:34'),(20,2,'1102 - 2','Bank Mandiri','asset','debit',1,1,NULL,'2026-11-25 14:51:36','2026-11-25 14:51:36'),(21,2,'1102 - 1','Bank BCA','asset','debit',1,1,NULL,'2026-11-25 14:51:58','2026-11-25 14:51:58'),(22,1,'1101 - 1','Kas Utama / Cash Drawer','asset','debit',1,1,NULL,'2026-11-25 14:52:22','2026-11-25 14:52:22'),(23,1,'1101 - 2','Kas Kecil','asset','debit',1,1,NULL,'2026-11-25 14:52:37','2026-11-25 14:52:37');
/*!40000 ALTER TABLE `chart_of_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,'Toko Baju Trend','Majalaya, Bandung','+6281112233445','sales@duniabenang.com','Pak Yanto',1,'2026-11-25 14:42:31','2026-11-25 14:42:31'),(2,'Toko Mulia Abadi','Pasar Cipadu, Tangerang','+6281223344556','order@kainmulia.co.id','Bu Siska',1,'2026-11-25 14:42:31','2026-11-25 14:42:31'),(3,'Raja Tren','Jatinegara, Jakarta Timur','+6281334455667','info@warnaindah.com','Ko Aseng',1,'2026-11-25 14:42:31','2026-11-25 14:42:31'),(4,'Ompang Collection','Mangga Dua, Jakarta Pusat','+6281445566778','sales@indokancing.co.id','Ibu Ratna',1,'2026-11-25 14:42:31','2026-11-25 14:42:31'),(5,'Channel','Kapuk, Jakarta Barat','+6281667788990','admin@kemas.com','Denny Kusuma',1,'2026-11-25 14:42:31','2026-11-25 14:42:31'),(6,'Louis Vuitton Batipuah','Pasar Senen, Jakarta Pusat','+6281990011223','kainkiloan.senen@gmail.com','Uda Tarjo',1,'2026-11-25 14:42:31','2026-11-25 14:42:31'),(7,'Toko Trend Mandiri','Kebayoran Lama, Jakarta Selatan','+6282001122334','order@tintamandiri.id','Rizal',1,'2026-11-25 14:42:31','2026-11-25 14:42:31'),(8,'Tidak Mulia Group','Cikarang, Bekasi','+6281889900112','sales@primazip.co.id','Hendra',1,'2026-11-25 14:42:31','2026-11-25 14:42:31'),(9,'Gus Miftah Group','Cempaka Putih, Jakarta Pusat','+6282334455667','kenarikaos@gmail.com','Pak Budi',1,'2026-11-25 14:42:31','2026-11-25 14:42:31'),(10,'Woven JKT','Kalideres, Jakarta Barat','+6282223344556','info@labelwoven.com','Sinta',1,'2026-11-25 14:42:31','2026-11-25 14:42:31');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `salary` decimal(15,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES (1,'Agus Supriyadi','Mandor Konveksi','Laki-Laki','agus.supriyadi@gmail.com','+6281234567890','Pinang Ranti, Jakarta Timur','2024-01-10',NULL,0.00,1,'2026-11-25 14:42:32','2026-11-25 15:42:50'),(2,'Siti Aminah','Tukang Jahit','Perempuan','siti.aminah@gmail.com','+6281298765432','Meruya Selatan, Jakarta Barat','2024-02-15',NULL,0.00,1,'2026-11-25 14:42:32','2026-11-25 15:43:02'),(3,'Budi Santoso','Tukang Potong','Laki-Laki','budi.santoso@gmail.com','+6281312345678','Cengkareng, Jakarta Barat','2024-03-01',NULL,0.00,1,'2026-11-25 14:42:32','2026-11-25 15:43:09'),(4,'Rina Melati','QC Inspector','Perempuan','rina.melati@gmail.com','+6285271352926','Tebet, Jakarta Selatan','2024-04-12',NULL,4500000.00,1,'2026-11-25 14:42:32','2026-11-25 15:43:21'),(5,'Ahmad Fauzi','Tukang Sablon','Laki-Laki','ahmad.fauzi@gmail.com','+6285712345678','Kebayoran Lama, Jakarta Selatan','2024-05-20',NULL,0.00,1,'2026-11-25 14:42:32','2026-11-25 15:43:34'),(6,'Dewi Lestari','Tukang Jahit','Perempuan','dewi.lestari@gmail.com','+6281987654321','Palmerah, Jakarta Barat','2024-06-10',NULL,0.00,1,'2026-11-25 14:42:32','2026-11-25 15:43:42'),(7,'Eko Prasetyo','Admin Gudang','Laki-Laki','eko.prasetyo@gmail.com','+6281123456789','Makasar, Jakarta Timur','2024-07-01',NULL,4000000.00,1,'2026-11-25 14:42:32','2026-11-25 15:43:53'),(8,'Hendra Gunawan','Staff Packing','Laki-Laki','hendra.gunawan@gmail.com','+6281398765432','Ciledug, Tangerang','2024-09-05',NULL,0.00,1,'2026-11-25 14:42:32','2026-11-25 15:44:15'),(9,'Kartika Putri','Admin Keuangan','Perempuan','kartika.putri@gmail.com','+6281912345678','Kemang, Jakarta Selatan','2024-12-01',NULL,5000000.00,1,'2026-11-25 14:42:32','2026-11-25 15:44:27'),(10,'Tono Riyanto','Tukang Jahit','Perempuan','tono.riyanto@gmail.com','+6281298765433','Kramat Jati, Jakarta Timur','2023-10-01','2026-01-15',0.00,0,'2026-11-25 14:42:32','2026-11-25 15:44:43'),(11,'Laundry Alkalin','Laundry','Laki-Laki',NULL,NULL,NULL,'2026-11-26',NULL,0.00,1,'2026-11-25 15:27:56','2026-11-25 15:27:56'),(12,'Sablon','Sablon','Laki-Laki',NULL,NULL,NULL,'2026-11-26',NULL,0.00,1,'2026-11-25 15:28:33','2026-11-25 15:28:33'),(13,'Bordir','Bordir','Laki-Laki',NULL,NULL,NULL,'2026-11-26',NULL,0.00,1,'2026-11-25 15:28:48','2026-11-25 15:28:48');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `journal_entries`
--

DROP TABLE IF EXISTS `journal_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `journal_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entry_date` date NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` int DEFAULT NULL,
  `reference_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reverses_entry_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `journal_entries_number_unique` (`number`),
  KEY `journal_entries_reverses_entry_id_foreign` (`reverses_entry_id`),
  KEY `journal_entries_created_by_foreign` (`created_by`),
  KEY `journal_entries_entry_date_index` (`entry_date`),
  CONSTRAINT `journal_entries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `journal_entries_reverses_entry_id_foreign` FOREIGN KEY (`reverses_entry_id`) REFERENCES `journal_entries` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `journal_entries`
--

LOCK TABLES `journal_entries` WRITE;
/*!40000 ALTER TABLE `journal_entries` DISABLE KEYS */;
INSERT INTO `journal_entries` VALUES (1,'JE-202611-00001','2026-11-25','Set-up saldo usaha ',NULL,NULL,NULL,NULL,1,'2026-11-25 14:50:08','2026-11-25 14:50:08'),(2,'JE-202611-00002','2026-11-25','Penambahan Kas',NULL,NULL,NULL,NULL,1,'2026-11-25 14:54:14','2026-11-25 14:54:14'),(3,'JE-202611-00003','2026-11-25','Pembalik JE-202611-00002: salah jurnal',NULL,NULL,NULL,2,1,'2026-11-25 14:55:40','2026-11-25 14:55:40'),(4,'JE-202611-00004','2026-11-25','Kas',NULL,NULL,NULL,NULL,1,'2026-11-25 14:56:19','2026-11-25 14:56:19'),(5,'JE-202611-00005','2026-11-25','Pembalik JE-202611-00004: asd',NULL,NULL,NULL,4,1,'2026-11-25 14:57:03','2026-11-25 14:57:03'),(6,'JE-202611-00006','2026-11-25','Pembalik JE-202611-00002: asfs',NULL,NULL,NULL,2,1,'2026-11-25 14:57:20','2026-11-25 14:57:20'),(7,'JE-202611-00007','2026-11-25','talang modal',NULL,NULL,NULL,NULL,1,'2026-11-25 14:58:33','2026-11-25 14:58:33'),(8,'JE-202611-00008','2026-11-25','Penambahan Kas',NULL,NULL,NULL,NULL,1,'2026-11-25 14:59:08','2026-11-25 14:59:08'),(9,'JE-202611-00009','2026-11-25','Pembayaran pembelian PB-20261125-001','purchase_payment',1,NULL,NULL,1,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(10,'JE-202611-00010','2026-11-25','Penerimaan pembelian PB-20261125-001','purchase',1,NULL,NULL,1,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(11,'JE-202611-00011','2026-11-25','Pembayaran pembelian PB-20261125-002','purchase_payment',2,NULL,NULL,1,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(12,'JE-202611-00012','2026-11-25','Penerimaan pembelian PB-20261125-002','purchase',2,NULL,NULL,1,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(13,'JE-202611-00013','2026-11-25','Penerimaan pembelian PB-20261125-003','purchase',3,NULL,NULL,1,'2026-11-25 15:18:02','2026-11-25 15:18:02'),(14,'JE-202611-00014','2026-11-25','Pembayaran pembelian PB-20261125-003','purchase_payment',3,NULL,NULL,1,'2026-11-25 15:18:27','2026-11-25 15:18:27'),(15,'JE-202611-00015','2026-11-25','Pembayaran pembelian PB-20261125-004','purchase_payment',4,NULL,NULL,1,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(16,'JE-202611-00016','2026-11-25','Penerimaan pembelian PB-20261125-004','purchase',4,NULL,NULL,1,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(17,'JE-202611-00017','2026-11-25','Pembayaran pembelian PB-20261125-005','purchase_payment',5,NULL,NULL,1,'2026-11-25 15:21:36','2026-11-25 15:21:36'),(18,'JE-202611-00018','2026-11-25','Penerimaan pembelian PB-20261125-005','purchase',5,NULL,NULL,1,'2026-11-25 15:21:36','2026-11-25 15:21:36'),(19,'JE-202611-00019','2026-11-25','Pembayaran penjualan SO-20261125-001','sale_payment',1,NULL,NULL,1,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(20,'JE-202611-00020','2026-11-25','Penjualan SO-20261125-001','sale',1,NULL,NULL,1,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(21,'JE-202611-00021','2026-11-25','Pembayaran penjualan SO-20261125-002','sale_payment',2,NULL,NULL,1,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(22,'JE-202611-00022','2026-11-25','Penjualan SO-20261125-002','sale',2,NULL,NULL,1,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(23,'JE-202611-00023','2026-11-25','Gaji Agus Supriyadi periode 2026-11 (dibayar 25 Nov 2026)','payroll',1,NULL,NULL,1,'2026-11-25 15:38:25','2026-11-25 15:38:25'),(24,'JE-202611-00024','2026-11-25','Gaji Ahmad Fauzi periode 2026-11 (dibayar 25 Nov 2026)','payroll',2,NULL,NULL,1,'2026-11-25 15:38:44','2026-11-25 15:38:44'),(25,'JE-202611-00025','2026-11-25','Gaji Laundry Alkalin periode 2026-11 (dibayar 25 Nov 2026)','payroll',3,NULL,NULL,1,'2026-11-25 15:39:11','2026-11-25 15:39:11'),(26,'JE-202611-00026','2026-11-25','Gaji Budi Santoso periode 2026-11 (dibayar 25 Nov 2026)','payroll',4,NULL,NULL,1,'2026-11-25 15:40:05','2026-11-25 15:40:05'),(27,'JE-202611-00027','2026-11-25','Gaji Dewi Lestari periode 2026-11 (dibayar 25 Nov 2026)','payroll',5,NULL,NULL,1,'2026-11-25 15:40:33','2026-11-25 15:40:33'),(28,'JE-202611-00028','2026-11-25','Gaji Kartika Putri periode 2026-11 (dibayar 25 Nov 2026)','payroll',6,NULL,NULL,1,'2026-11-25 15:42:00','2026-11-25 15:42:00'),(29,'JE-202611-00029','2026-11-25','Gaji Rina Melati periode 2026-11 (dibayar 25 Nov 2026)','payroll',7,NULL,NULL,1,'2026-11-25 15:42:12','2026-11-25 15:42:12'),(30,'JE-202612-00030','2026-12-03','Pembayaran penjualan SO-20261203-001','sale_payment',3,NULL,NULL,1,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(31,'JE-202612-00031','2026-12-03','Penjualan SO-20261203-001','sale',3,NULL,NULL,1,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(32,'JE-202612-00032','2026-12-03','Gaji Agus Supriyadi periode 2026-12 (dibayar 03 Dec 2026)','payroll',8,NULL,NULL,1,'2026-12-03 02:12:40','2026-12-03 02:12:40'),(33,'JE-202612-00033','2026-12-04','Pembayaran pembelian PB-20261204-001','purchase_payment',6,NULL,NULL,1,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(34,'JE-202612-00034','2026-12-04','Penerimaan pembelian PB-20261204-001','purchase',6,NULL,NULL,1,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(35,'JE-202612-00035','2026-12-04','Pembayaran pembelian PB-20261204-002','purchase_payment',7,NULL,NULL,1,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(36,'JE-202612-00036','2026-12-04','Penerimaan pembelian PB-20261204-002','purchase',7,NULL,NULL,1,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(37,'JE-202612-00037','2026-12-04','Pembayaran pembelian PB-20261204-003','purchase_payment',8,NULL,NULL,1,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(38,'JE-202612-00038','2026-12-04','Penerimaan pembelian PB-20261204-003','purchase',8,NULL,NULL,1,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(39,'JE-202612-00039','2026-12-04','Pembayaran pembelian PB-20261204-004','purchase_payment',9,NULL,NULL,1,'2026-12-04 02:27:22','2026-12-04 02:27:22'),(40,'JE-202612-00040','2026-12-04','Penerimaan pembelian PB-20261204-004','purchase',9,NULL,NULL,1,'2026-12-04 02:27:22','2026-12-04 02:27:22'),(41,'JE-202612-00041','2026-12-04','Gaji Agus Supriyadi periode 2026-12 (dibayar 04 Dec 2026)','payroll',9,NULL,NULL,1,'2026-12-04 02:28:15','2026-12-04 02:28:15'),(42,'JE-202612-00042','2026-12-05','Biaya: Beban Listrik & Air','operational_expense',1,NULL,NULL,1,'2026-12-04 23:51:02','2026-12-04 23:51:02'),(43,'JE-202612-00043','2026-12-09','Pembayaran penjualan SO-20261209-001','sale_payment',4,NULL,NULL,1,'2026-12-09 01:20:40','2026-12-09 01:20:40'),(44,'JE-202612-00044','2026-12-09','Penjualan SO-20261209-001','sale',4,NULL,NULL,1,'2026-12-09 01:20:40','2026-12-09 01:20:40');
/*!40000 ALTER TABLE `journal_entries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `journal_lines`
--

DROP TABLE IF EXISTS `journal_lines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `journal_lines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `journal_entry_id` bigint unsigned NOT NULL,
  `account_id` bigint unsigned NOT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `credit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `journal_lines_journal_entry_id_foreign` (`journal_entry_id`),
  KEY `journal_lines_account_id_foreign` (`account_id`),
  CONSTRAINT `journal_lines_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts` (`id`),
  CONSTRAINT `journal_lines_journal_entry_id_foreign` FOREIGN KEY (`journal_entry_id`) REFERENCES `journal_entries` (`id`),
  CONSTRAINT `journal_line_one_side` CHECK ((((`debit` > 0) and (`credit` = 0)) or ((`credit` > 0) and (`debit` = 0))))
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `journal_lines`
--

LOCK TABLES `journal_lines` WRITE;
/*!40000 ALTER TABLE `journal_lines` DISABLE KEYS */;
INSERT INTO `journal_lines` VALUES (1,1,8,0.00,120000000.00,NULL,'2026-11-25 14:50:08','2026-11-25 14:50:08'),(2,1,2,120000000.00,0.00,NULL,'2026-11-25 14:50:08','2026-11-25 14:50:08'),(3,2,22,13000000.00,0.00,NULL,'2026-11-25 14:54:14','2026-11-25 14:54:14'),(4,2,20,0.00,13000000.00,NULL,'2026-11-25 14:54:14','2026-11-25 14:54:14'),(5,3,22,0.00,13000000.00,NULL,'2026-11-25 14:55:40','2026-11-25 14:55:40'),(6,3,20,13000000.00,0.00,NULL,'2026-11-25 14:55:40','2026-11-25 14:55:40'),(7,4,20,0.00,17000000.00,NULL,'2026-11-25 14:56:19','2026-11-25 14:56:19'),(8,4,22,17000000.00,0.00,NULL,'2026-11-25 14:56:19','2026-11-25 14:56:19'),(9,5,20,17000000.00,0.00,NULL,'2026-11-25 14:57:03','2026-11-25 14:57:03'),(10,5,22,0.00,17000000.00,NULL,'2026-11-25 14:57:03','2026-11-25 14:57:03'),(11,6,22,0.00,13000000.00,NULL,'2026-11-25 14:57:20','2026-11-25 14:57:20'),(12,6,20,13000000.00,0.00,NULL,'2026-11-25 14:57:20','2026-11-25 14:57:20'),(13,7,20,0.00,26000000.00,NULL,'2026-11-25 14:58:33','2026-11-25 14:58:33'),(14,7,22,26000000.00,0.00,NULL,'2026-11-25 14:58:33','2026-11-25 14:58:33'),(15,8,20,0.00,26000000.00,NULL,'2026-11-25 14:59:08','2026-11-25 14:59:08'),(16,8,22,26000000.00,0.00,NULL,'2026-11-25 14:59:08','2026-11-25 14:59:08'),(17,9,7,12560000.00,0.00,NULL,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(18,9,20,0.00,12560000.00,NULL,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(19,10,4,12560000.00,0.00,NULL,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(20,10,7,0.00,12560000.00,NULL,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(21,11,7,1500000.00,0.00,NULL,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(22,11,20,0.00,1500000.00,NULL,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(23,12,4,1500000.00,0.00,NULL,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(24,12,7,0.00,1500000.00,NULL,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(25,13,4,875000.00,0.00,NULL,'2026-11-25 15:18:02','2026-11-25 15:18:02'),(26,13,7,0.00,875000.00,NULL,'2026-11-25 15:18:02','2026-11-25 15:18:02'),(27,14,7,875000.00,0.00,NULL,'2026-11-25 15:18:27','2026-11-25 15:18:27'),(28,14,20,0.00,875000.00,NULL,'2026-11-25 15:18:27','2026-11-25 15:18:27'),(29,15,7,2580000.00,0.00,NULL,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(30,15,20,0.00,2580000.00,NULL,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(31,16,4,2580000.00,0.00,NULL,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(32,16,7,0.00,2580000.00,NULL,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(33,17,7,2000000.00,0.00,NULL,'2026-11-25 15:21:36','2026-11-25 15:21:36'),(34,17,20,0.00,2000000.00,NULL,'2026-11-25 15:21:36','2026-11-25 15:21:36'),(35,18,4,2000000.00,0.00,NULL,'2026-11-25 15:21:36','2026-11-25 15:21:36'),(36,18,7,0.00,2000000.00,NULL,'2026-11-25 15:21:36','2026-11-25 15:21:36'),(37,19,21,85800000.00,0.00,NULL,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(38,19,3,0.00,85800000.00,NULL,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(39,20,3,85800000.00,0.00,NULL,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(40,20,9,0.00,85800000.00,NULL,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(41,20,12,5885862.84,0.00,NULL,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(42,20,5,0.00,5885862.84,NULL,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(43,21,20,1000000.00,0.00,NULL,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(44,21,3,0.00,1000000.00,NULL,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(45,22,3,26400000.00,0.00,NULL,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(46,22,9,0.00,26400000.00,NULL,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(47,22,12,1811034.72,0.00,NULL,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(48,22,5,0.00,1811034.72,NULL,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(49,23,18,440000.00,0.00,NULL,'2026-11-25 15:38:25','2026-11-25 15:38:25'),(50,23,20,0.00,440000.00,NULL,'2026-11-25 15:38:25','2026-11-25 15:38:25'),(51,24,18,325000.00,0.00,NULL,'2026-11-25 15:38:44','2026-11-25 15:38:44'),(52,24,20,0.00,325000.00,NULL,'2026-11-25 15:38:44','2026-11-25 15:38:44'),(53,25,18,3960000.00,0.00,NULL,'2026-11-25 15:39:11','2026-11-25 15:39:11'),(54,25,22,0.00,3960000.00,NULL,'2026-11-25 15:39:11','2026-11-25 15:39:11'),(55,26,15,4000000.00,0.00,NULL,'2026-11-25 15:40:05','2026-11-25 15:40:05'),(56,26,18,799500.00,0.00,NULL,'2026-11-25 15:40:05','2026-11-25 15:40:05'),(57,26,20,0.00,4799500.00,NULL,'2026-11-25 15:40:05','2026-11-25 15:40:05'),(58,27,15,3500000.00,0.00,NULL,'2026-11-25 15:40:33','2026-11-25 15:40:33'),(59,27,18,780000.00,0.00,NULL,'2026-11-25 15:40:33','2026-11-25 15:40:33'),(60,27,20,0.00,4280000.00,NULL,'2026-11-25 15:40:33','2026-11-25 15:40:33'),(61,28,15,5000000.00,0.00,NULL,'2026-11-25 15:42:00','2026-11-25 15:42:00'),(62,28,18,500500.00,0.00,NULL,'2026-11-25 15:42:00','2026-11-25 15:42:00'),(63,28,20,0.00,5500500.00,NULL,'2026-11-25 15:42:00','2026-11-25 15:42:00'),(64,29,15,4500000.00,0.00,NULL,'2026-11-25 15:42:12','2026-11-25 15:42:12'),(65,29,18,455000.00,0.00,NULL,'2026-11-25 15:42:12','2026-11-25 15:42:12'),(66,29,20,0.00,4955000.00,NULL,'2026-11-25 15:42:12','2026-11-25 15:42:12'),(67,30,20,27500000.00,0.00,NULL,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(68,30,3,0.00,27500000.00,NULL,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(69,31,3,27500000.00,0.00,NULL,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(70,31,9,0.00,27500000.00,NULL,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(71,31,12,1886494.50,0.00,NULL,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(72,31,5,0.00,1886494.50,NULL,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(73,32,18,720000.00,0.00,NULL,'2026-12-03 02:12:40','2026-12-03 02:12:40'),(74,32,20,0.00,720000.00,NULL,'2026-12-03 02:12:40','2026-12-03 02:12:40'),(75,33,7,82030000.00,0.00,NULL,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(76,33,21,0.00,82030000.00,NULL,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(77,34,4,82030000.00,0.00,NULL,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(78,34,7,0.00,82030000.00,NULL,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(79,35,7,2037500.00,0.00,NULL,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(80,35,21,0.00,2037500.00,NULL,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(81,36,4,2037500.00,0.00,NULL,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(82,36,7,0.00,2037500.00,NULL,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(83,37,7,10885000.00,0.00,NULL,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(84,37,21,0.00,10885000.00,NULL,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(85,38,4,10885000.00,0.00,NULL,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(86,38,7,0.00,10885000.00,NULL,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(87,39,7,5600000.00,0.00,NULL,'2026-12-04 02:27:22','2026-12-04 02:27:22'),(88,39,21,0.00,5600000.00,NULL,'2026-12-04 02:27:22','2026-12-04 02:27:22'),(89,40,4,5600000.00,0.00,NULL,'2026-12-04 02:27:22','2026-12-04 02:27:22'),(90,40,7,0.00,5600000.00,NULL,'2026-12-04 02:27:22','2026-12-04 02:27:22'),(91,41,18,240000.00,0.00,NULL,'2026-12-04 02:28:15','2026-12-04 02:28:15'),(92,41,21,0.00,240000.00,NULL,'2026-12-04 02:28:15','2026-12-04 02:28:15'),(93,42,16,100000.00,0.00,NULL,'2026-12-04 23:51:02','2026-12-04 23:51:02'),(94,42,20,0.00,100000.00,NULL,'2026-12-04 23:51:02','2026-12-04 23:51:02'),(95,43,22,780000.00,0.00,NULL,'2026-12-09 01:20:40','2026-12-09 01:20:40'),(96,43,3,0.00,780000.00,NULL,'2026-12-09 01:20:40','2026-12-09 01:20:40'),(97,44,3,780000.00,0.00,NULL,'2026-12-09 01:20:40','2026-12-09 01:20:40'),(98,44,9,0.00,780000.00,NULL,'2026-12-09 01:20:40','2026-12-09 01:20:40'),(99,44,12,559578.96,0.00,NULL,'2026-12-09 01:20:40','2026-12-09 01:20:40'),(100,44,5,0.00,559578.96,NULL,'2026-12-09 01:20:40','2026-12-09 01:20:40');
/*!40000 ALTER TABLE `journal_lines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `material_stock_movements`
--

DROP TABLE IF EXISTS `material_stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `material_stock_movements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `material_id` bigint unsigned NOT NULL,
  `movement_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` decimal(15,2) NOT NULL,
  `unit_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `reference_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_id` int NOT NULL,
  `moved_at` date NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `material_stock_movements_material_id_foreign` (`material_id`),
  KEY `material_stock_movements_reference_id_index` (`reference_id`),
  KEY `material_stock_movements_moved_at_index` (`moved_at`),
  CONSTRAINT `material_stock_movements_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `msm_qty_nonzero` CHECK ((`quantity` <> 0))
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `material_stock_movements`
--

LOCK TABLES `material_stock_movements` WRITE;
/*!40000 ALTER TABLE `material_stock_movements` DISABLE KEYS */;
INSERT INTO `material_stock_movements` VALUES (1,2,'in',80.00,44500.00,'purchase',1,'2026-11-25','Pembelian PB-20261125-001','2026-11-25 15:12:30','2026-11-25 15:12:30'),(2,1,'in',36.00,250000.00,'purchase',1,'2026-11-25','Pembelian PB-20261125-001','2026-11-25 15:12:30','2026-11-25 15:12:30'),(3,8,'in',1000.00,500.00,'purchase',2,'2026-11-25','Pembelian PB-20261125-002','2026-11-25 15:17:22','2026-11-25 15:17:22'),(4,9,'in',1000.00,1000.00,'purchase',2,'2026-11-25','Pembelian PB-20261125-002','2026-11-25 15:17:22','2026-11-25 15:17:22'),(5,10,'in',2500.00,350.00,'purchase',3,'2026-11-25','Pembelian PB-20261125-003','2026-11-25 15:18:02','2026-11-25 15:18:02'),(6,6,'in',100.00,9000.00,'purchase',4,'2026-11-25','Pembelian PB-20261125-004','2026-11-25 15:20:22','2026-11-25 15:20:22'),(7,5,'in',120.00,14000.00,'purchase',4,'2026-11-25','Pembelian PB-20261125-004','2026-11-25 15:20:22','2026-11-25 15:20:22'),(8,7,'in',500.00,2500.00,'purchase',5,'2026-11-25','Pembelian PB-20261125-005','2026-11-25 15:21:36','2026-11-25 15:21:36'),(9,3,'in',1000.00,250.00,'purchase',5,'2026-11-25','Pembelian PB-20261125-005','2026-11-25 15:21:36','2026-11-25 15:21:36'),(10,4,'in',500.00,1000.00,'purchase',5,'2026-11-25','Pembelian PB-20261125-005','2026-11-25 15:21:36','2026-11-25 15:21:36'),(11,6,'out',40.00,9000.00,'production_order',1,'2026-11-25','Produksi #1','2026-11-25 15:33:03','2026-11-25 15:33:03'),(12,7,'out',441.00,2500.00,'production_order',1,'2026-11-25','Produksi #1','2026-11-25 15:33:03','2026-11-25 15:33:03'),(13,9,'out',440.00,1000.00,'production_order',1,'2026-11-25','Produksi #1','2026-11-25 15:33:03','2026-11-25 15:33:03'),(14,1,'out',29.00,250000.00,'production_order',1,'2026-11-25','Produksi #1','2026-11-25 15:33:03','2026-11-25 15:33:03'),(15,10,'out',440.00,0.00,'production_order',1,'2026-11-25','Produksi #1','2026-11-25 15:33:03','2026-11-25 15:33:03'),(16,2,'out',10.00,44500.00,'production_order',3,'2026-11-30','Produksi #3','2026-11-30 02:24:20','2026-11-30 02:24:20'),(17,6,'out',10.00,9000.00,'production_order',2,'2026-12-03','Produksi #2','2026-12-03 01:19:25','2026-12-03 01:19:25'),(18,1,'out',5.00,250000.00,'production_order',2,'2026-12-03','Produksi #2','2026-12-03 01:19:25','2026-12-03 01:19:25'),(19,8,'out',120.00,500.00,'production_order',2,'2026-12-03','Produksi #2','2026-12-03 01:19:25','2026-12-03 01:19:25'),(20,27,'in',150.00,33000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(21,26,'in',30.00,32000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(22,12,'in',30.00,105000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(23,14,'in',50.00,102000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(24,13,'in',50.00,95000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(25,15,'in',50.00,105000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(26,17,'in',50.00,105000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(27,16,'in',50.00,105000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(28,19,'in',30.00,92000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(29,20,'in',30.00,92000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(30,28,'in',150.00,42000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(31,33,'in',150.00,38000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(32,34,'in',100.00,38000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(33,35,'in',100.00,48000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(34,36,'in',100.00,52000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(35,31,'in',100.00,30000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(36,32,'in',120.00,30000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(37,30,'in',147.00,30000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(38,29,'in',180.00,28000.00,'purchase',6,'2026-12-04','Pembelian PB-20261204-001','2026-12-04 01:02:23','2026-12-04 01:02:23'),(39,44,'in',25.00,14500.00,'purchase',7,'2026-12-04','Pembelian PB-20261204-002','2026-12-04 01:08:11','2026-12-04 01:08:11'),(40,46,'in',25.00,14500.00,'purchase',7,'2026-12-04','Pembelian PB-20261204-002','2026-12-04 01:08:11','2026-12-04 01:08:11'),(41,45,'in',25.00,14500.00,'purchase',7,'2026-12-04','Pembelian PB-20261204-002','2026-12-04 01:08:11','2026-12-04 01:08:11'),(42,47,'in',50.00,9500.00,'purchase',7,'2026-12-04','Pembelian PB-20261204-002','2026-12-04 01:08:11','2026-12-04 01:08:11'),(43,48,'in',50.00,9500.00,'purchase',7,'2026-12-04','Pembelian PB-20261204-002','2026-12-04 01:08:11','2026-12-04 01:08:11'),(44,42,'in',1000.00,350.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(45,43,'in',1000.00,1200.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(46,40,'in',1000.00,150.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(47,40,'in',1000.00,150.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(48,24,'in',150.00,7500.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(49,25,'in',150.00,8500.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(50,23,'in',10.00,112000.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(51,22,'in',10.00,105000.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(52,21,'in',10.00,115000.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(53,50,'in',200.00,6500.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(54,49,'in',200.00,3200.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(55,37,'in',50.00,14000.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(56,51,'in',15.00,45000.00,'purchase',8,'2026-12-04','Pembelian PB-20261204-003','2026-12-04 01:19:28','2026-12-04 01:19:28'),(57,12,'out',25.00,105000.00,'production_order',4,'2026-12-04','Produksi #4','2026-12-04 01:43:15','2026-12-04 01:43:15'),(58,21,'out',3.00,115000.00,'production_order',4,'2026-12-04','Produksi #4','2026-12-04 01:43:15','2026-12-04 01:43:15'),(59,44,'out',4.00,14500.00,'production_order',4,'2026-12-04','Produksi #4','2026-12-04 01:43:15','2026-12-04 01:43:15'),(60,8,'out',122.00,500.00,'production_order',4,'2026-12-04','Produksi #4','2026-12-04 01:43:15','2026-12-04 01:43:15'),(61,10,'out',122.00,0.00,'production_order',4,'2026-12-04','Produksi #4','2026-12-04 01:43:15','2026-12-04 01:43:15'),(62,52,'in',50.00,112000.00,'purchase',9,'2026-12-04','Pembelian PB-20261204-004','2026-12-04 02:27:22','2026-12-04 02:27:22'),(63,14,'out',25.00,102000.00,'production_order',5,'2026-12-09','Produksi #5','2026-12-09 01:13:01','2026-12-09 01:13:01');
/*!40000 ALTER TABLE `material_stock_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `materials`
--

DROP TABLE IF EXISTS `materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `materials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `material_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variety` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gsm` int DEFAULT NULL,
  `uom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_stock` decimal(15,2) NOT NULL DEFAULT '0.00',
  `stock_on_hand` decimal(15,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `materials_code_unique` (`code`),
  KEY `materials_category_index` (`category`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `materials`
--

LOCK TABLES `materials` WRITE;
/*!40000 ALTER TABLE `materials` DISABLE KEYS */;
INSERT INTO `materials` VALUES (1,'Jeans Fetch','jeans-fetch-1','Bahan','Jenas','Biru',NULL,NULL,'KG',0.00,2.00,1,'2026-11-25 15:08:50','2026-12-03 01:19:25'),(2,'Katun Enzywash 24s ','katun-enzywash-24s-1','Bahan','Katun','Polos','Merah',250,'Yard',0.00,70.00,1,'2026-11-25 15:10:35','2026-11-30 02:24:20'),(3,'Kancing Baju','kancing-baju-1','Kancing',NULL,NULL,NULL,NULL,'Pcs',0.00,1000.00,1,'2026-11-25 15:13:02','2026-11-25 15:21:36'),(4,'Kancing Celana','kancing-celana-1','Kancing',NULL,NULL,NULL,NULL,'Pcs',0.00,500.00,1,'2026-11-25 15:13:23','2026-11-25 15:21:36'),(5,'Benang Putih Premium','benang-putih-premium-1','Benang',NULL,NULL,NULL,NULL,'Cone',0.00,120.00,1,'2026-11-25 15:13:48','2026-11-25 15:20:22'),(6,'Benang Hitam ','benang-hitam-1','Benang',NULL,NULL,NULL,NULL,'Cone',0.00,50.00,1,'2026-11-25 15:14:06','2026-12-03 01:19:25'),(7,'Resleting Celana','resleting-celana-1','Resleting',NULL,NULL,NULL,NULL,'Pcs',0.00,59.00,1,'2026-11-25 15:14:27','2026-11-25 15:33:03'),(8,'Tag Baju','tag-baju-1','Aksesoris',NULL,NULL,NULL,NULL,'Pcs',0.00,758.00,1,'2026-11-25 15:14:58','2026-12-04 01:43:15'),(9,'Tag Celana','tag-celana-1','Aksesoris',NULL,NULL,NULL,NULL,'Pcs',0.00,560.00,1,'2026-11-25 15:15:14','2026-11-25 15:33:03'),(10,'Plastik Packaging','plastik-packaging-1','Plastik',NULL,NULL,NULL,NULL,'Pcs',0.00,1938.00,1,'2026-11-25 15:15:39','2026-12-04 01:43:15'),(11,'Rib','rib-1','Bahan',NULL,NULL,NULL,NULL,'Meter',0.00,0.00,1,'2026-11-25 15:16:08','2026-11-25 15:16:08'),(12,'Cotton Combed 20s Jet Black','MAT-CMB20S-JBK','Bahan','20s','Polos','Jet Black',210,'KG',25.00,5.00,1,'2026-12-04 07:51:51','2026-12-04 01:43:15'),(13,'Cotton Combed 24s Putih Netral','MAT-CMB24S-WHT','Bahan','24s','Polos','Putih Netral',185,'KG',25.00,50.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(14,'Cotton Combed 24s Navy','MAT-CMB24S-NVY','Bahan','24s','Polos','Navy',185,'KG',25.00,25.00,1,'2026-12-04 07:51:51','2026-12-09 01:13:01'),(15,'Cotton Combed 30s Maroon','MAT-CMB30S-MRN','Bahan','30s','Polos','Maroon',150,'KG',25.00,50.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(16,'Cotton Combed 30s Sage Green','MAT-CMB30S-SGE','Bahan','30s','Polos','Sage Green',150,'KG',25.00,50.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(17,'Cotton Combed 30s Abu Misty M71','MAT-CMB30S-M71','Bahan','30s','Misty','Abu Misty',150,'KG',25.00,50.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(18,'Cotton Bamboo 30s Putih','MAT-BMB30S-WHT','Bahan','30s','Polos','Putih',160,'KG',15.00,0.00,1,'2026-12-04 07:51:51','2026-12-04 07:51:51'),(19,'CVC Pique Lacoste 24s Hitam','MAT-PIQ24S-BLK','Bahan','24s','Pique','Hitam',220,'KG',20.00,30.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(20,'CVC Pique Lacoste 24s Merah Cabe','MAT-PIQ24S-RED','Bahan','24s','Pique','Merah Cabe',220,'KG',20.00,30.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(21,'Rib Cotton Combed 2x2 Hitam','MAT-RIB2X2-BLK','Rib','2x2','Polos','Hitam',240,'KG',5.00,7.00,1,'2026-12-04 07:51:51','2026-12-04 01:43:15'),(22,'Rib Cotton Combed 1x1 Putih','MAT-RIB1X1-WHT','Rib','1x1','Polos','Putih',220,'KG',5.00,10.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(23,'Rib Cotton Combed 1x1 Navy','MAT-RIB1X1-NVY','Rib','1x1','Polos','Navy',220,'KG',5.00,10.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(24,'Kerah Manset Polo Set Hitam Polos','MAT-KPL-BLK','Kerah','Rajut Polo','Polos','Hitam',NULL,'Pcs',50.00,150.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(25,'Kerah Manset Polo Set Putih List Merah','MAT-KPL-WHTRD','Kerah','Rajut Polo','List Strip','Putih',NULL,'Pcs',50.00,150.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(26,'American Drill Unione Khaki','MAT-DRL-KHK','Bahan','American Drill','Twill','Khaki',235,'Yard',50.00,30.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(27,'American Drill Unione Hitam','MAT-DRL-BLK','Bahan','American Drill','Twill','Hitam',235,'Yard',50.00,150.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(28,'Japan Drill Nagata Navy','MAT-JDRL-NVY','Bahan','Japan Drill','Twill','Navy',260,'Yard',50.00,150.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(29,'Katun Toyobo Fodu Putih','MAT-TYB-WHT','Bahan','Toyobo','Polos','Putih',145,'Yard',40.00,180.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(30,'Katun Toyobo Fodu Cokelat Tua','MAT-TYB-BRW','Bahan','Toyobo','Polos','Cokelat Tua',145,'Yard',40.00,147.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(31,'Katun Oxford Biru Muda','MAT-OXF-LBL','Bahan','Oxford','Anyam','Biru Muda',155,'Yard',40.00,100.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(32,'Katun Poplin 40s Putih Tulang','MAT-POP40S-OFW','Bahan','40s','Polos','Putih Tulang',125,'Yard',30.00,120.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(33,'Cotton Twill Stretch Chino Cream','MAT-TWL-CRM','Bahan','Twill Stretch','Polos','Cream',280,'Yard',40.00,150.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(34,'Cotton Twill Stretch Chino Dark Grey','MAT-TWL-DGR','Bahan','Twill Stretch','Polos','Dark Grey',280,'Yard',40.00,100.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(35,'Denim Raw Indigo 12 oz','MAT-DNM12-IND','Bahan','12 oz','Non-Stretch','Indigo',405,'Yard',30.00,100.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(36,'Denim Stretch Black 11 oz','MAT-DNM11-BLK','Bahan','11 oz','Stretch','Hitam',370,'Yard',30.00,100.00,1,'2026-12-04 07:51:51','2026-12-04 01:02:23'),(37,'Kain Saku Pocketing Katun TC Putih','MAT-PKT-WHT','Bahan','TC Pocketing','Polos','Putih',110,'Meter',30.00,50.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(38,'Kain Keras Kerah M33','MAT-INT-M33','Interlining','M33','Lem Tebal','Putih',180,'Meter',20.00,0.00,1,'2026-12-04 07:51:51','2026-12-04 07:51:51'),(39,'Kain Viselin Lem Tipis','MAT-INT-VSL','Interlining','Viselin','Lem Tipis','Putih',65,'Meter',30.00,0.00,1,'2026-12-04 07:51:51','2026-12-04 07:51:51'),(40,'Kancing Kemeja Lubang 4 11mm Putih','MAT-KNC11-WHT','Kancing','Lubang 4','11mm','Putih',NULL,'Pcs',500.00,2000.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(41,'Kancing Kemeja Lubang 4 11mm Hitam','MAT-KNC11-BLK','Kancing','Lubang 4','11mm','Hitam',NULL,'Pcs',500.00,0.00,1,'2026-12-04 07:51:51','2026-12-04 07:51:51'),(42,'Kancing Celana Chino 15mm Cokelat','MAT-KNC15-BRW','Kancing','Lubang 4','15mm','Cokelat Tua',NULL,'Pcs',200.00,1000.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(43,'Kancing Jeans Shank Button 17mm Silver','MAT-KNCJNS-SLV','Kancing','Shank Button','17mm','Silver',NULL,'Pcs',150.00,1000.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(44,'Benang Jahit Astra 40/2 Hitam 5000Y','MAT-BNG402-BLK','Benang','40/2','Spun Polyester','Hitam',NULL,'Cone',24.00,21.00,1,'2026-12-04 07:51:51','2026-12-04 01:43:15'),(45,'Benang Jahit Astra 40/2 Putih 5000Y','MAT-BNG402-WHT','Benang','40/2','Spun Polyester','Putih',NULL,'Cone',24.00,25.00,1,'2026-12-04 07:51:51','2026-12-04 01:08:11'),(46,'Benang Jahit Astra 40/2 Navy 5000Y','MAT-BNG402-NVY','Benang','40/2','Spun Polyester','Navy',NULL,'Cone',12.00,25.00,1,'2026-12-04 07:51:51','2026-12-04 01:08:11'),(47,'Benang Obras Polyester Hitam 150gr','MAT-OBR-BLK','Benang','Obras 150D','Polyester','Hitam',NULL,'Cone',24.00,50.00,1,'2026-12-04 07:51:51','2026-12-04 01:08:11'),(48,'Benang Obras Polyester Putih 150gr','MAT-OBR-WHT','Benang','Obras 150D','Polyester','Putih',NULL,'Cone',24.00,50.00,1,'2026-12-04 07:51:51','2026-12-04 01:08:11'),(49,'Resleting Celana YKK Coil 18cm Hitam','MAT-ZIP18-BLK','Resleting','Coil Close-End','18cm','Hitam',NULL,'Pcs',100.00,200.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(50,'Resleting Celana Jeans YKK Kuningan 18cm','MAT-ZIPJNS-BRS','Resleting','Metal Brass','18cm','Kuningan',NULL,'Pcs',100.00,200.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(51,'Karet Elastis Pinggang Celana 3.5cm Putih','MAT-KRT35-WHT','Karet','Elastis','3.5cm','Putih',NULL,'Roll',5.00,15.00,1,'2026-12-04 07:51:51','2026-12-04 01:19:28'),(52,'Katun Karded 24s','katun-karded-24s-1','Bahan','Katun',NULL,NULL,NULL,'KG',0.00,50.00,1,'2026-12-04 02:26:18','2026-12-04 02:27:22');
/*!40000 ALTER TABLE `materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000000_create_passkeys_table',1),(5,'2025_08_14_170933_add_two_factor_columns_to_users_table',1),(6,'2026_10_25_205740_create_vendors_table',1),(7,'2026_10_26_185421_create_customers_table',1),(8,'2026_10_26_185556_create_employees_table',1),(9,'2026_10_26_190128_create_product_categories_table',1),(10,'2026_10_26_190129_create_products_table',1),(11,'2026_10_26_191438_create_product_variants_table',1),(12,'2026_10_26_192031_create_materials_table',1),(13,'2026_10_26_192848_create_product_materials_table',1),(14,'2026_10_26_193203_create_sales_table',1),(15,'2026_10_26_193204_create_production_orders_table',1),(16,'2026_10_26_193802_create_production_material_usages_table',1),(17,'2026_10_26_194150_create_production_outputs_table',1),(18,'2026_10_26_194410_create_purchases_table',1),(19,'2026_10_26_194411_create_purchase_items_table',1),(20,'2026_10_26_194414_create_chart_of_accounts_table',1),(21,'2026_10_26_194419_create_payment_accounts_table',1),(22,'2026_10_26_194420_create_payrolls_table',1),(23,'2026_10_26_194421_create_production_tasks_table',1),(24,'2026_10_26_221837_create_production_costs_table',1),(25,'2026_10_27_011233_create_purchase_payments_table',1),(26,'2026_10_27_014155_create_journal_entries_table',1),(27,'2026_10_27_014156_create_journal_lines_table',1),(28,'2026_10_27_014858_create_operational_expenses_table',1),(29,'2026_10_27_023350_create_sale_items_table',1),(30,'2026_10_27_023731_create_sale_payments_table',1),(31,'2026_10_27_024132_create_shipments_table',1),(32,'2026_11_04_071337_create_material_stock_movements_table',1),(33,'2026_11_04_071401_create_product_stock_movements_table',1),(34,'2026_11_13_200431_create_permission_tables',1),(35,'2026_11_14_093806_create_settings_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
INSERT INTO `model_has_roles` VALUES (2,'App\\Models\\User',1),(1,'App\\Models\\User',4),(3,'App\\Models\\User',4);
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `operational_expenses`
--

DROP TABLE IF EXISTS `operational_expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `operational_expenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `expense_date` date NOT NULL,
  `account_id` bigint unsigned NOT NULL,
  `payment_account_id` bigint unsigned NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `receipt_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `operational_expenses_account_id_foreign` (`account_id`),
  KEY `operational_expenses_payment_account_id_foreign` (`payment_account_id`),
  KEY `operational_expenses_employee_id_foreign` (`employee_id`),
  KEY `operational_expenses_created_by_foreign` (`created_by`),
  KEY `operational_expenses_expense_date_index` (`expense_date`),
  CONSTRAINT `operational_expenses_account_id_foreign` FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts` (`id`),
  CONSTRAINT `operational_expenses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `operational_expenses_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `operational_expenses_payment_account_id_foreign` FOREIGN KEY (`payment_account_id`) REFERENCES `payment_accounts` (`id`),
  CONSTRAINT `expense_amount_posistive` CHECK ((`AMOUNT` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `operational_expenses`
--

LOCK TABLES `operational_expenses` WRITE;
/*!40000 ALTER TABLE `operational_expenses` DISABLE KEYS */;
INSERT INTO `operational_expenses` VALUES (1,'2026-12-05',16,1,100000.00,NULL,NULL,1,NULL,'2026-12-04 23:51:02','2026-12-04 23:51:02');
/*!40000 ALTER TABLE `operational_expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `passkeys`
--

DROP TABLE IF EXISTS `passkeys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `passkeys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credential_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credential` json NOT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `passkeys_credential_id_unique` (`credential_id`),
  KEY `passkeys_user_id_index` (`user_id`),
  CONSTRAINT `passkeys_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `passkeys`
--

LOCK TABLES `passkeys` WRITE;
/*!40000 ALTER TABLE `passkeys` DISABLE KEYS */;
/*!40000 ALTER TABLE `passkeys` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_accounts`
--

DROP TABLE IF EXISTS `payment_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `chart_of_account_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_holder` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_balance` decimal(15,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_accounts_chart_of_account_id_foreign` (`chart_of_account_id`),
  CONSTRAINT `payment_accounts_chart_of_account_id_foreign` FOREIGN KEY (`chart_of_account_id`) REFERENCES `chart_of_accounts` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_accounts`
--

LOCK TABLES `payment_accounts` WRITE;
/*!40000 ALTER TABLE `payment_accounts` DISABLE KEYS */;
INSERT INTO `payment_accounts` VALUES (1,20,'Bank Mandiri','Bank','1370012345678','PT Arcadia Software',81865000.00,1,'2026-11-25 14:46:06','2026-12-04 23:51:02'),(2,21,'Bank BCA','Bank','8830123456','PT Arcadia Software',105007500.00,1,'2026-11-25 14:46:27','2026-12-04 02:28:15'),(3,2,'QRIS & E-Wallet Usaha','e-wallet','08112345678','PT Arcadia Software',120000000.00,1,'2026-11-25 14:47:32','2026-11-25 14:50:08'),(4,22,'Kas Utama / Cash Drawer','Cash',NULL,NULL,22820000.00,1,'2026-11-25 14:48:11','2026-12-09 01:20:40'),(5,23,'Kas Kecil','Cash',NULL,NULL,0.00,1,'2026-11-25 14:48:32','2026-11-25 14:55:27');
/*!40000 ALTER TABLE `payment_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payrolls`
--

DROP TABLE IF EXISTS `payrolls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payrolls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint unsigned NOT NULL,
  `period` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_date` date NOT NULL,
  `base_salary` decimal(15,2) NOT NULL DEFAULT '0.00',
  `production_wages` decimal(15,2) NOT NULL DEFAULT '0.00',
  `bonus` decimal(15,2) NOT NULL DEFAULT '0.00',
  `deductions` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_paid` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_account_id` bigint unsigned NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payrolls_employee_id_period_index` (`employee_id`,`period`),
  KEY `payrolls_payment_account_id_foreign` (`payment_account_id`),
  KEY `payrolls_created_by_foreign` (`created_by`),
  CONSTRAINT `payrolls_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payrolls_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `payrolls_payment_account_id_foreign` FOREIGN KEY (`payment_account_id`) REFERENCES `payment_accounts` (`id`),
  CONSTRAINT `payroll_total_consistent` CHECK ((`total_paid` = (((`base_salary` + `production_wages`) + `bonus`) - `deductions`)))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payrolls`
--

LOCK TABLES `payrolls` WRITE;
/*!40000 ALTER TABLE `payrolls` DISABLE KEYS */;
INSERT INTO `payrolls` VALUES (1,1,'2026-11','2026-11-25',0.00,440000.00,0.00,0.00,440000.00,'bank_transfer',1,NULL,1,'2026-11-25 15:38:25','2026-11-25 15:38:25'),(2,5,'2026-11','2026-11-25',0.00,325000.00,0.00,0.00,325000.00,'bank_transfer',1,NULL,1,'2026-11-25 15:38:44','2026-11-25 15:38:44'),(3,11,'2026-11','2026-11-25',0.00,3960000.00,0.00,0.00,3960000.00,'cash',4,NULL,1,'2026-11-25 15:39:11','2026-11-25 15:39:11'),(4,3,'2026-11','2026-11-25',4000000.00,799500.00,0.00,0.00,4799500.00,'bank_transfer',1,NULL,1,'2026-11-25 15:40:05','2026-11-25 15:40:05'),(5,6,'2026-11','2026-11-25',3500000.00,780000.00,0.00,0.00,4280000.00,'bank_transfer',1,NULL,1,'2026-11-25 15:40:33','2026-11-25 15:40:33'),(6,9,'2026-11','2026-11-25',5000000.00,500500.00,0.00,0.00,5500500.00,'bank_transfer',1,NULL,1,'2026-11-25 15:42:00','2026-11-25 15:42:00'),(7,4,'2026-11','2026-11-25',4500000.00,455000.00,0.00,0.00,4955000.00,'bank_transfer',1,NULL,1,'2026-11-25 15:42:12','2026-11-25 15:42:12'),(8,1,'2026-12','2026-12-03',0.00,720000.00,0.00,0.00,720000.00,'bank_transfer',1,NULL,1,'2026-12-03 02:12:40','2026-12-03 02:12:40'),(9,1,'2026-12','2026-12-04',0.00,240000.00,0.00,0.00,240000.00,'bank_transfer',2,NULL,1,'2026-12-04 02:28:15','2026-12-04 02:28:15');
/*!40000 ALTER TABLE `payrolls` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=207 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'ViewAny:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(2,'View:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(3,'Create:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(4,'Update:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(5,'Delete:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(6,'DeleteAny:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(7,'Restore:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(8,'ForceDelete:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(9,'ForceDeleteAny:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(10,'RestoreAny:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(11,'Replicate:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(12,'Reorder:ChartOfAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(13,'ViewAny:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(14,'View:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(15,'Create:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(16,'Update:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(17,'Delete:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(18,'DeleteAny:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(19,'Restore:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(20,'ForceDelete:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(21,'ForceDeleteAny:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(22,'RestoreAny:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(23,'Replicate:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(24,'Reorder:Customer','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(25,'ViewAny:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(26,'View:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(27,'Create:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(28,'Update:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(29,'Delete:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(30,'DeleteAny:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(31,'Restore:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(32,'ForceDelete:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(33,'ForceDeleteAny:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(34,'RestoreAny:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(35,'Replicate:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(36,'Reorder:Employee','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(37,'ViewAny:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(38,'View:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(39,'Create:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(40,'Update:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(41,'Delete:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(42,'DeleteAny:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(43,'Restore:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(44,'ForceDelete:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(45,'ForceDeleteAny:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(46,'RestoreAny:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(47,'Replicate:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(48,'Reorder:JournalEntry','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(49,'ViewAny:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(50,'View:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(51,'Create:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(52,'Update:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(53,'Delete:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(54,'DeleteAny:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(55,'Restore:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(56,'ForceDelete:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(57,'ForceDeleteAny:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(58,'RestoreAny:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(59,'Replicate:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(60,'Reorder:Material','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(61,'ViewAny:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(62,'View:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(63,'Create:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(64,'Update:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(65,'Delete:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(66,'DeleteAny:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(67,'Restore:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(68,'ForceDelete:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(69,'ForceDeleteAny:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(70,'RestoreAny:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(71,'Replicate:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(72,'Reorder:OperationalExpense','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(73,'ViewAny:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(74,'View:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(75,'Create:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(76,'Update:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(77,'Delete:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(78,'DeleteAny:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(79,'Restore:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(80,'ForceDelete:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(81,'ForceDeleteAny:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(82,'RestoreAny:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(83,'Replicate:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(84,'Reorder:PaymentAccount','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(85,'ViewAny:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(86,'View:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(87,'Create:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(88,'Update:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(89,'Delete:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(90,'DeleteAny:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(91,'Restore:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(92,'ForceDelete:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(93,'ForceDeleteAny:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(94,'RestoreAny:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(95,'Replicate:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(96,'Reorder:Payroll','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(97,'ViewAny:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(98,'View:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(99,'Create:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(100,'Update:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(101,'Delete:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(102,'DeleteAny:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(103,'Restore:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(104,'ForceDelete:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(105,'ForceDeleteAny:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(106,'RestoreAny:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(107,'Replicate:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(108,'Reorder:ProductCategory','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(109,'ViewAny:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(110,'View:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(111,'Create:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(112,'Update:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(113,'Delete:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(114,'DeleteAny:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(115,'Restore:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(116,'ForceDelete:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(117,'ForceDeleteAny:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(118,'RestoreAny:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(119,'Replicate:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(120,'Reorder:ProductionOrder','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(121,'ViewAny:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(122,'View:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(123,'Create:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(124,'Update:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(125,'Delete:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(126,'DeleteAny:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(127,'Restore:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(128,'ForceDelete:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(129,'ForceDeleteAny:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(130,'RestoreAny:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(131,'Replicate:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(132,'Reorder:Product','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(133,'ViewAny:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(134,'View:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(135,'Create:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(136,'Update:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(137,'Delete:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(138,'DeleteAny:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(139,'Restore:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(140,'ForceDelete:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(141,'ForceDeleteAny:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(142,'RestoreAny:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(143,'Replicate:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(144,'Reorder:Purchase','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(145,'ViewAny:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(146,'View:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(147,'Create:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(148,'Update:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(149,'Delete:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(150,'DeleteAny:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(151,'Restore:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(152,'ForceDelete:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(153,'ForceDeleteAny:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(154,'RestoreAny:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(155,'Replicate:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(156,'Reorder:Sale','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(157,'ViewAny:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(158,'View:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(159,'Create:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(160,'Update:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(161,'Delete:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(162,'DeleteAny:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(163,'Restore:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(164,'ForceDelete:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(165,'ForceDeleteAny:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(166,'RestoreAny:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(167,'Replicate:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(168,'Reorder:User','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(169,'ViewAny:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(170,'View:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(171,'Create:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(172,'Update:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(173,'Delete:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(174,'DeleteAny:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(175,'Restore:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(176,'ForceDelete:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(177,'ForceDeleteAny:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(178,'RestoreAny:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(179,'Replicate:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(180,'Reorder:Vendor','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(181,'ViewAny:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(182,'View:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(183,'Create:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(184,'Update:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(185,'Delete:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(186,'DeleteAny:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(187,'Restore:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(188,'ForceDelete:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(189,'ForceDeleteAny:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(190,'RestoreAny:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(191,'Replicate:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(192,'Reorder:Role','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(193,'View:SaleStatsOverview','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(194,'View:SalesRevenueChart','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(195,'View:SalesStatusPieChart','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(196,'View:TopSellingVariantsChart','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(197,'View:UpcomingDeadlineTable','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(198,'View:ProductionQueueTable','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(199,'View:ProductionStatsOverview','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(200,'View:ProductionStageChart','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(201,'View:ProductionOutputChart','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(202,'View:ProductionOrdersTable','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(203,'View:ProductionCostTable','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(204,'View:PayrollStatsOverview','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(205,'View:UnpaidProductionWagesTable','web','2026-11-25 14:38:28','2026-11-25 14:38:28'),(206,'View:PayrollExpenseChart','web','2026-11-25 14:38:28','2026-11-25 14:38:28');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_categories`
--

DROP TABLE IF EXISTS `product_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_categories`
--

LOCK TABLES `product_categories` WRITE;
/*!40000 ALTER TABLE `product_categories` DISABLE KEYS */;
INSERT INTO `product_categories` VALUES (1,'Kemeja Lengan Panjang','Kemeja Lengan Panjang',NULL,'2026-11-25 14:59:54','2026-11-25 15:02:34'),(5,'Kaos Boxy','Kaos Boxy',NULL,'2026-11-25 15:00:31','2026-11-25 15:02:23'),(9,'Celana Panjang Bambu','Celana Panjang Bambu',NULL,'2026-11-25 15:01:16','2026-11-25 15:02:14'),(10,'Kemeja Lengan Pendek','Kemeja Lengan Pendek',NULL,'2026-11-25 15:02:43','2026-11-25 15:02:43'),(11,'Kaos','Reguler',NULL,'2026-12-04 01:35:22','2026-12-04 01:35:22');
/*!40000 ALTER TABLE `product_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_materials`
--

DROP TABLE IF EXISTS `product_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_materials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `material_id` bigint unsigned NOT NULL,
  `quantity_per_unit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_materials_product_id_foreign` (`product_id`),
  KEY `product_materials_material_id_foreign` (`material_id`),
  CONSTRAINT `product_materials_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `product_materials_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `quantity_per_unit_non_negative` CHECK ((`quantity_per_unit` >= 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_materials`
--

LOCK TABLES `product_materials` WRITE;
/*!40000 ALTER TABLE `product_materials` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_stock_movements`
--

DROP TABLE IF EXISTS `product_stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_stock_movements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_variant_id` bigint unsigned NOT NULL,
  `movement_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `unit_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `reference_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_id` int NOT NULL,
  `moved_at` date NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_stock_movements_product_variant_id_foreign` (`product_variant_id`),
  KEY `product_stock_movements_reference_id_index` (`reference_id`),
  KEY `product_stock_movements_moved_at_index` (`moved_at`),
  CONSTRAINT `product_stock_movements_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  CONSTRAINT `psm_qty_nonzero` CHECK ((`quantity` <> 0))
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_stock_movements`
--

LOCK TABLES `product_stock_movements` WRITE;
/*!40000 ALTER TABLE `product_stock_movements` DISABLE KEYS */;
INSERT INTO `product_stock_movements` VALUES (1,4,'in',110,37729.89,'production_order',1,'2026-11-25','Produksi #1','2026-11-25 15:33:03','2026-11-25 15:33:03'),(2,5,'in',110,37729.89,'production_order',1,'2026-11-25','Produksi #1','2026-11-25 15:33:03','2026-11-25 15:33:03'),(3,6,'in',215,37729.89,'production_order',1,'2026-11-25','Produksi #1','2026-11-25 15:33:03','2026-11-25 15:33:03'),(4,6,'out',60,37729.89,'sale',1,'2026-11-25','Penjualan SO-20261125-001','2026-11-25 15:34:44','2026-11-25 15:34:44'),(5,4,'out',48,37729.89,'sale',1,'2026-11-25','Penjualan SO-20261125-001','2026-11-25 15:34:44','2026-11-25 15:34:44'),(6,5,'out',48,37729.89,'sale',1,'2026-11-25','Penjualan SO-20261125-001','2026-11-25 15:34:44','2026-11-25 15:34:44'),(7,6,'out',24,37729.89,'sale',2,'2026-11-25','Penjualan SO-20261125-002','2026-11-25 15:36:35','2026-11-25 15:36:35'),(8,4,'out',12,37729.89,'sale',2,'2026-11-25','Penjualan SO-20261125-002','2026-11-25 15:36:35','2026-11-25 15:36:35'),(9,5,'out',12,37729.89,'sale',2,'2026-11-25','Penjualan SO-20261125-002','2026-11-25 15:36:35','2026-11-25 15:36:35'),(10,8,'in',10,44500.00,'production_order',3,'2026-11-30','Produksi #3','2026-11-30 02:24:20','2026-11-30 02:24:20'),(11,1,'in',50,23315.79,'production_order',2,'2026-12-03','Produksi #2','2026-12-03 01:19:25','2026-12-03 01:19:25'),(12,2,'in',45,23315.79,'production_order',2,'2026-12-03','Produksi #2','2026-12-03 01:19:25','2026-12-03 01:19:25'),(13,4,'out',50,37729.89,'sale',3,'2026-12-03','Penjualan SO-20261203-001','2026-12-03 02:09:49','2026-12-03 02:09:49'),(14,11,'in',120,38241.67,'production_order',4,'2026-12-04','Produksi #4','2026-12-04 01:43:15','2026-12-04 01:43:15'),(15,10,'in',120,28250.00,'production_order',5,'2026-12-04','Produksi #5','2026-12-09 01:13:01','2026-12-09 01:13:01'),(16,1,'out',12,23315.79,'sale',4,'2026-12-09','Penjualan SO-20261209-001','2026-12-09 01:20:40','2026-12-09 01:20:40'),(17,2,'out',12,23315.79,'sale',4,'2026-12-09','Penjualan SO-20261209-001','2026-12-09 01:20:40','2026-12-09 01:20:40');
/*!40000 ALTER TABLE `product_stock_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `current_stock` int NOT NULL DEFAULT '0',
  `avg_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_variants_sku_unique` (`sku`),
  KEY `product_variants_product_id_foreign` (`product_id`),
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `variant_stock_non_negative` CHECK ((`current_stock` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,'kaos-boxy-arcadia-m','m',NULL,0.00,38,23315.79,1,'2026-11-25 15:04:14','2026-12-09 01:20:40'),(2,1,'kaos-boxy-arcadia-l','l',NULL,NULL,33,23315.79,1,'2026-11-25 15:04:14','2026-12-09 01:20:40'),(3,1,'kaos-boxy-arcadia-xl','xl',NULL,NULL,0,0.00,1,'2026-11-25 15:04:14','2026-11-25 15:04:14'),(4,2,'levis-28','0',NULL,NULL,0,37729.89,1,'2026-11-25 15:05:44','2026-12-03 02:09:49'),(5,2,'levis-29','0',NULL,NULL,50,37729.89,1,'2026-11-25 15:05:44','2026-11-25 15:36:35'),(6,2,'levis-30','0',NULL,NULL,131,37729.89,1,'2026-11-25 15:05:44','2026-11-25 15:36:35'),(7,3,'kmj-arcadia-m','m',NULL,NULL,0,0.00,1,'2026-11-25 15:22:52','2026-11-25 15:22:52'),(8,3,'kmj-arcadia-l','l',NULL,NULL,10,44500.00,1,'2026-11-25 15:22:52','2026-11-30 02:24:20'),(9,3,'kmj-arcadia-xl','xl',NULL,NULL,0,0.00,1,'2026-11-25 15:22:52','2026-11-25 15:22:52'),(10,4,'product-m','27',NULL,75000.00,130,26076.92,1,'2026-11-30 02:37:43','2026-12-09 01:13:01'),(11,5,'Reguler Makcik Hitam','M/L/XL-SERI','Hitam',0.00,120,38241.67,1,'2026-12-04 01:42:50','2026-12-04 01:43:15');
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `production_costs`
--

DROP TABLE IF EXISTS `production_costs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `production_costs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `production_order_id` bigint unsigned NOT NULL,
  `material_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `labor_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `other_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `overhead_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `cost_per_unit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `finalized_at` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `production_costs_production_order_id_foreign` (`production_order_id`),
  CONSTRAINT `production_costs_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cost_total_consisten` CHECK ((`total_cost` = (((`material_cost` + `labor_cost`) + `other_cost`) + `overhead_cost`)))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_costs`
--

LOCK TABLES `production_costs` WRITE;
/*!40000 ALTER TABLE `production_costs` DISABLE KEYS */;
INSERT INTO `production_costs` VALUES (1,1,9152500.00,7260000.00,0.00,0.00,16412500.00,37729.89,'2026-11-25','2026-11-25 15:33:03','2026-11-25 15:33:03'),(2,3,445000.00,0.00,0.00,0.00,445000.00,44500.00,'2026-11-30','2026-11-30 02:24:20','2026-11-30 02:24:20'),(3,2,1400000.00,815000.00,0.00,0.00,2215000.00,23315.79,'2026-12-03','2026-12-03 01:19:25','2026-12-03 01:19:25'),(4,4,3089000.00,1500000.00,0.00,0.00,4589000.00,38241.67,'2026-12-04','2026-12-04 01:43:15','2026-12-04 01:43:15'),(5,5,2550000.00,840000.00,0.00,0.00,3390000.00,28250.00,'2026-12-09','2026-12-09 01:13:01','2026-12-09 01:13:01');
/*!40000 ALTER TABLE `production_costs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `production_material_usages`
--

DROP TABLE IF EXISTS `production_material_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `production_material_usages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `production_order_id` bigint unsigned NOT NULL,
  `material_id` bigint unsigned NOT NULL,
  `planned_quantity` decimal(15,2) NOT NULL,
  `actual_quantity` decimal(15,2) NOT NULL DEFAULT '0.00',
  `unit_cost` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `production_material_usages_production_order_id_foreign` (`production_order_id`),
  KEY `production_material_usages_material_id_foreign` (`material_id`),
  CONSTRAINT `production_material_usages_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `production_material_usages_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `usage_qty_non_negative` CHECK (((`planned_quantity` >= 0) and (`actual_quantity` >= 0)))
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_material_usages`
--

LOCK TABLES `production_material_usages` WRITE;
/*!40000 ALTER TABLE `production_material_usages` DISABLE KEYS */;
INSERT INTO `production_material_usages` VALUES (1,1,6,40.00,40.00,9000.00,'2026-11-25 15:31:56','2026-11-25 15:31:56'),(2,1,7,440.00,441.00,2500.00,'2026-11-25 15:31:56','2026-11-25 15:31:56'),(3,1,9,440.00,440.00,1000.00,'2026-11-25 15:31:56','2026-11-25 15:31:56'),(4,1,1,28.00,29.00,250000.00,'2026-11-25 15:31:56','2026-11-25 15:31:56'),(5,1,10,440.00,440.00,0.00,'2026-11-25 15:31:56','2026-11-25 15:31:56'),(6,3,2,10.00,10.00,44500.00,'2026-11-30 02:23:34','2026-11-30 02:23:34'),(7,2,6,10.00,10.00,9000.00,'2026-12-02 19:01:23','2026-12-02 19:01:23'),(8,2,1,5.00,5.00,250000.00,'2026-12-02 19:01:23','2026-12-02 19:01:23'),(9,2,8,120.00,120.00,500.00,'2026-12-02 19:01:23','2026-12-02 19:01:23'),(10,4,12,5.00,25.00,105000.00,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(11,4,21,3.00,3.00,115000.00,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(12,4,44,4.00,4.00,14500.00,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(13,4,8,122.00,122.00,500.00,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(14,4,10,125.00,122.00,0.00,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(15,5,14,25.00,25.00,102000.00,'2026-12-04 02:25:20','2026-12-04 02:25:20');
/*!40000 ALTER TABLE `production_material_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `production_orders`
--

DROP TABLE IF EXISTS `production_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `production_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `sale_id` bigint unsigned DEFAULT NULL,
  `planned_quantity` int NOT NULL,
  `start_date` date NOT NULL,
  `estimated_finish_date` date NOT NULL,
  `actual_finish_date` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planned',
  `created_by` bigint unsigned DEFAULT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `production_orders_order_number_unique` (`order_number`),
  KEY `production_orders_product_id_foreign` (`product_id`),
  KEY `production_orders_sale_id_foreign` (`sale_id`),
  KEY `production_orders_created_by_foreign` (`created_by`),
  CONSTRAINT `production_orders_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `production_orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `production_orders_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_orders`
--

LOCK TABLES `production_orders` WRITE;
/*!40000 ALTER TABLE `production_orders` DISABLE KEYS */;
INSERT INTO `production_orders` VALUES (1,'1',2,NULL,440,'2026-11-25','2026-12-15','2026-11-25','completed',1,NULL,'2026-11-25 15:31:56','2026-11-25 15:33:03'),(2,'2',1,NULL,120,'2026-11-25','2026-11-30','2026-12-03','completed',1,NULL,'2026-11-25 15:37:40','2026-12-03 01:19:25'),(3,'3',3,1,10,'2026-11-30','2026-11-30','2026-11-30','completed',1,NULL,'2026-11-30 02:23:34','2026-11-30 02:24:20'),(4,'4',5,NULL,120,'2026-12-04','2026-12-04','2026-12-04','completed',1,NULL,'2026-12-04 01:43:11','2026-12-04 01:43:15'),(5,'5',4,NULL,120,'2026-12-04','2026-12-04','2026-12-09','completed',1,NULL,'2026-12-04 02:25:20','2026-12-09 01:13:01');
/*!40000 ALTER TABLE `production_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `production_outputs`
--

DROP TABLE IF EXISTS `production_outputs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `production_outputs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `production_order_id` bigint unsigned NOT NULL,
  `product_variant_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `defective_quantity` int NOT NULL DEFAULT '0',
  `produced_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `production_outputs_production_order_id_foreign` (`production_order_id`),
  KEY `production_outputs_product_variant_id_foreign` (`product_variant_id`),
  CONSTRAINT `production_outputs_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  CONSTRAINT `production_outputs_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_outputs`
--

LOCK TABLES `production_outputs` WRITE;
/*!40000 ALTER TABLE `production_outputs` DISABLE KEYS */;
INSERT INTO `production_outputs` VALUES (1,1,4,110,0,'2026-11-25','2026-11-25 15:31:56','2026-11-25 15:31:56'),(2,1,5,110,0,'2026-11-25','2026-11-25 15:31:56','2026-11-25 15:31:56'),(3,1,6,215,5,'2026-11-25','2026-11-25 15:31:56','2026-11-25 15:31:56'),(4,3,8,10,0,'2026-11-30','2026-11-30 02:24:06','2026-11-30 02:24:06'),(5,2,1,50,10,'2026-12-03','2026-12-03 01:19:11','2026-12-03 01:19:11'),(6,2,2,45,15,'2026-12-03','2026-12-03 01:19:11','2026-12-03 01:19:11'),(7,4,11,120,0,'2026-12-04','2026-12-04 01:43:11','2026-12-04 01:43:11'),(8,5,10,120,0,'2026-12-04','2026-12-04 02:25:20','2026-12-04 02:25:20');
/*!40000 ALTER TABLE `production_outputs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `production_tasks`
--

DROP TABLE IF EXISTS `production_tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `production_tasks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `production_order_id` bigint unsigned NOT NULL,
  `employee_id` bigint unsigned NOT NULL,
  `task_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `rate` decimal(15,2) NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `task_date` date NOT NULL,
  `payroll_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `production_tasks_production_order_id_foreign` (`production_order_id`),
  KEY `production_tasks_employee_id_foreign` (`employee_id`),
  KEY `production_tasks_payroll_id_foreign` (`payroll_id`),
  CONSTRAINT `production_tasks_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `production_tasks_payroll_id_foreign` FOREIGN KEY (`payroll_id`) REFERENCES `payrolls` (`id`) ON DELETE SET NULL,
  CONSTRAINT `production_tasks_production_order_id_foreign` FOREIGN KEY (`production_order_id`) REFERENCES `production_orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tasnk_valid` CHECK (((`quantity` >= 0) and (`rate` >= 0) and (`total_amount` >= 0)))
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_tasks`
--

LOCK TABLES `production_tasks` WRITE;
/*!40000 ALTER TABLE `production_tasks` DISABLE KEYS */;
INSERT INTO `production_tasks` VALUES (1,1,1,'Potong',440,1000.00,440000.00,'2026-11-25',1,'2026-11-25 15:31:56','2026-11-25 15:38:25'),(2,1,5,'Jahit',50,6500.00,325000.00,'2026-11-25',2,'2026-11-25 15:31:56','2026-11-25 15:38:44'),(3,1,3,'Jahit',123,6500.00,799500.00,'2026-11-25',4,'2026-11-25 15:31:56','2026-11-25 15:40:05'),(4,1,6,'Jahit',120,6500.00,780000.00,'2026-11-25',5,'2026-11-25 15:31:56','2026-11-25 15:40:33'),(5,1,4,'Jahit',70,6500.00,455000.00,'2026-11-25',7,'2026-11-25 15:31:56','2026-11-25 15:42:12'),(6,1,9,'Jahit',77,6500.00,500500.00,'2026-11-25',6,'2026-11-25 15:31:56','2026-11-25 15:42:00'),(7,1,11,'Laundry',440,9000.00,3960000.00,'2026-11-25',3,'2026-11-25 15:31:56','2026-11-25 15:39:11'),(8,2,1,'Jahit',120,6000.00,720000.00,'2026-12-03',8,'2026-12-02 19:01:23','2026-12-03 02:12:40'),(9,2,11,'Laundry',95,1000.00,95000.00,'2026-12-03',NULL,'2026-12-02 19:01:23','2026-12-03 01:19:11'),(10,4,3,'Potong',120,1000.00,120000.00,'2026-12-04',NULL,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(11,4,6,'Jahit',40,6000.00,240000.00,'2026-12-04',NULL,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(12,4,5,'Jahit',40,6000.00,240000.00,'2026-12-04',NULL,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(13,4,4,'Jahit',40,6000.00,240000.00,'2026-12-04',NULL,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(14,4,12,'Finishing',120,4500.00,540000.00,'2026-12-04',NULL,'2026-12-04 01:43:11','2026-12-04 01:43:11'),(15,4,1,'Finishing',120,1000.00,120000.00,'2026-12-04',9,'2026-12-04 01:43:11','2026-12-04 02:28:15'),(16,5,1,'Potong',120,1000.00,120000.00,'2026-12-04',9,'2026-12-04 02:25:20','2026-12-04 02:28:15'),(17,5,5,'Jahit',120,6000.00,720000.00,'2026-12-04',NULL,'2026-12-04 02:25:20','2026-12-04 02:25:20');
/*!40000 ALTER TABLE `production_tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `base_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_product_category_id_foreign` (`product_category_id`),
  CONSTRAINT `products_product_category_id_foreign` FOREIGN KEY (`product_category_id`) REFERENCES `product_categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,5,'Kaos Boxy Arcadia',NULL,65000.00,1,'2026-11-25 15:03:11','2026-11-25 15:03:11'),(2,9,'Celana Panjang Levi\'s',NULL,550000.00,1,'2026-11-25 15:05:44','2026-11-25 15:05:44'),(3,1,'Kemeja Panjang Arcadia',NULL,120000.00,1,'2026-11-25 15:22:52','2026-11-25 15:22:52'),(4,5,'boxy baru',NULL,75000.00,1,'2026-11-30 02:37:43','2026-11-30 02:37:43'),(5,11,'Kaos Reguler Makcik Hitam',NULL,65000.00,1,'2026-12-04 01:35:58','2026-12-04 02:34:04');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_items`
--

DROP TABLE IF EXISTS `purchase_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_id` bigint unsigned NOT NULL,
  `material_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `line_total` decimal(15,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_items_purchase_id_foreign` (`purchase_id`),
  KEY `purchase_items_material_id_foreign` (`material_id`),
  CONSTRAINT `purchase_items_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  CONSTRAINT `purchase_items_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_item_valid` CHECK (((`quantity` > 0) and (`unit_price` > 0) and (`line_total` > 0)))
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_items`
--

LOCK TABLES `purchase_items` WRITE;
/*!40000 ALTER TABLE `purchase_items` DISABLE KEYS */;
INSERT INTO `purchase_items` VALUES (1,1,2,80,44500.00,3560000.00,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(2,1,1,36,250000.00,9000000.00,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(3,2,8,1000,500.00,500000.00,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(4,2,9,1000,1000.00,1000000.00,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(5,3,10,2500,350.00,875000.00,'2026-11-25 15:18:02','2026-11-25 15:18:02'),(6,4,6,100,9000.00,900000.00,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(7,4,5,120,14000.00,1680000.00,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(8,5,7,500,2500.00,1250000.00,'2026-11-25 15:21:35','2026-11-25 15:21:35'),(9,5,3,1000,250.00,250000.00,'2026-11-25 15:21:35','2026-11-25 15:21:35'),(10,5,4,500,1000.00,500000.00,'2026-11-25 15:21:36','2026-11-25 15:21:36'),(11,6,27,150,33000.00,4950000.00,'2026-12-04 01:02:22','2026-12-04 01:02:22'),(12,6,26,30,32000.00,960000.00,'2026-12-04 01:02:22','2026-12-04 01:02:22'),(13,6,12,30,105000.00,3150000.00,'2026-12-04 01:02:22','2026-12-04 01:02:22'),(14,6,14,50,102000.00,5100000.00,'2026-12-04 01:02:22','2026-12-04 01:02:22'),(15,6,13,50,95000.00,4750000.00,'2026-12-04 01:02:22','2026-12-04 01:02:22'),(16,6,15,50,105000.00,5250000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(17,6,17,50,105000.00,5250000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(18,6,16,50,105000.00,5250000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(19,6,19,30,92000.00,2760000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(20,6,20,30,92000.00,2760000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(21,6,28,150,42000.00,6300000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(22,6,33,150,38000.00,5700000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(23,6,34,100,38000.00,3800000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(24,6,35,100,48000.00,4800000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(25,6,36,100,52000.00,5200000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(26,6,31,100,30000.00,3000000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(27,6,32,120,30000.00,3600000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(28,6,30,147,30000.00,4410000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(29,6,29,180,28000.00,5040000.00,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(30,7,44,25,14500.00,362500.00,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(31,7,46,25,14500.00,362500.00,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(32,7,45,25,14500.00,362500.00,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(33,7,47,50,9500.00,475000.00,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(34,7,48,50,9500.00,475000.00,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(35,8,42,1000,350.00,350000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(36,8,43,1000,1200.00,1200000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(37,8,40,1000,150.00,150000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(38,8,40,1000,150.00,150000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(39,8,24,150,7500.00,1125000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(40,8,25,150,8500.00,1275000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(41,8,23,10,112000.00,1120000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(42,8,22,10,105000.00,1050000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(43,8,21,10,115000.00,1150000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(44,8,50,200,6500.00,1300000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(45,8,49,200,3200.00,640000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(46,8,37,50,14000.00,700000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(47,8,51,15,45000.00,675000.00,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(48,9,52,50,112000.00,5600000.00,'2026-12-04 02:27:22','2026-12-04 02:27:22');
/*!40000 ALTER TABLE `purchase_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_payments`
--

DROP TABLE IF EXISTS `purchase_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_id` bigint unsigned NOT NULL,
  `payment_account_id` bigint unsigned NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_date` date NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_payments_purchase_id_foreign` (`purchase_id`),
  KEY `purchase_payments_payment_account_id_foreign` (`payment_account_id`),
  KEY `purchase_payments_created_by_foreign` (`created_by`),
  CONSTRAINT `purchase_payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchase_payments_payment_account_id_foreign` FOREIGN KEY (`payment_account_id`) REFERENCES `payment_accounts` (`id`),
  CONSTRAINT `purchase_payments_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`),
  CONSTRAINT `purchase_payment_amount_positive` CHECK ((`amount` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_payments`
--

LOCK TABLES `purchase_payments` WRITE;
/*!40000 ALTER TABLE `purchase_payments` DISABLE KEYS */;
INSERT INTO `purchase_payments` VALUES (1,1,1,12560000.00,'bank_transfer',NULL,'2026-11-25',NULL,1,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(2,2,1,1500000.00,'bank_transfer',NULL,'2026-11-25',NULL,1,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(3,3,1,875000.00,'bank_transfer',NULL,'2026-11-25',NULL,1,'2026-11-25 15:18:27','2026-11-25 15:18:27'),(4,4,1,2580000.00,'bank_transfer',NULL,'2026-11-25',NULL,1,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(5,5,1,2000000.00,'bank_transfer',NULL,'2026-11-25',NULL,1,'2026-11-25 15:21:36','2026-11-25 15:21:36'),(6,6,2,82030000.00,'bank_transfer',NULL,'2026-12-04',NULL,1,'2026-12-04 01:02:23','2026-12-04 01:02:23'),(7,7,2,2037500.00,'bank_transfer',NULL,'2026-12-04',NULL,1,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(8,8,2,10885000.00,'bank_transfer',NULL,'2026-12-04',NULL,1,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(9,9,2,5600000.00,'bank_transfer',NULL,'2026-12-04',NULL,1,'2026-12-04 02:27:22','2026-12-04 02:27:22');
/*!40000 ALTER TABLE `purchase_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor_id` bigint unsigned NOT NULL,
  `vendor_invoice_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_date` date NOT NULL,
  `due_date` date NOT NULL,
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `tax` decimal(15,2) DEFAULT NULL,
  `total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `amount_paid` decimal(15,2) NOT NULL DEFAULT '0.00',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchases_purchase_number_unique` (`purchase_number`),
  KEY `purchases_vendor_id_foreign` (`vendor_id`),
  KEY `purchases_created_by_foreign` (`created_by`),
  CONSTRAINT `purchases_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `purchases_vendor_id_foreign` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`),
  CONSTRAINT `purchase_total_consistent` CHECK (((`total` = ((`subtotal` - `discount`) + `shipping_cost`)) and (`amount_paid` >= 0)))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchases`
--

LOCK TABLES `purchases` WRITE;
/*!40000 ALTER TABLE `purchases` DISABLE KEYS */;
INSERT INTO `purchases` VALUES (1,'PB-20261125-001',9,NULL,'2026-11-25','2026-11-26',12560000.00,0.00,'received','Lunas',0.00,0.00,12560000.00,12560000.00,NULL,1,'2026-11-25 15:12:30','2026-11-25 15:12:30'),(2,'PB-20261125-002',10,NULL,'2026-11-25','2026-11-26',1500000.00,0.00,'received','Lunas',0.00,0.00,1500000.00,1500000.00,NULL,1,'2026-11-25 15:17:22','2026-11-25 15:17:22'),(3,'PB-20261125-003',5,NULL,'2026-11-25','2026-11-26',875000.00,0.00,'Dikirim','Lunas',0.00,0.00,875000.00,875000.00,NULL,1,'2026-11-25 15:18:02','2026-11-25 15:18:27'),(4,'PB-20261125-004',1,NULL,'2026-11-25','2026-11-26',2580000.00,0.00,'received','Lunas',0.00,0.00,2580000.00,2580000.00,NULL,1,'2026-11-25 15:20:22','2026-11-25 15:20:22'),(5,'PB-20261125-005',8,NULL,'2026-11-25','2026-11-26',2000000.00,0.00,'received','Lunas',0.00,0.00,2000000.00,2000000.00,NULL,1,'2026-11-25 15:21:35','2026-11-25 15:21:36'),(6,'PB-20261204-001',6,NULL,'2026-12-04','2026-12-04',82030000.00,0.00,'received','Lunas',0.00,0.00,82030000.00,82030000.00,NULL,1,'2026-12-04 01:02:22','2026-12-04 01:02:23'),(7,'PB-20261204-002',1,NULL,'2026-12-04','2026-12-04',2037500.00,0.00,'received','Lunas',0.00,0.00,2037500.00,2037500.00,NULL,1,'2026-12-04 01:08:11','2026-12-04 01:08:11'),(8,'PB-20261204-003',4,NULL,'2026-12-04','2026-12-04',10885000.00,0.00,'received','Lunas',0.00,0.00,10885000.00,10885000.00,NULL,1,'2026-12-04 01:19:28','2026-12-04 01:19:28'),(9,'PB-20261204-004',9,NULL,'2026-12-04','2026-12-04',5600000.00,0.00,'received','Lunas',0.00,0.00,5600000.00,5600000.00,NULL,1,'2026-12-04 02:27:22','2026-12-04 02:27:22');
/*!40000 ALTER TABLE `purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
INSERT INTO `role_has_permissions` VALUES (1,2),(2,2),(3,2),(4,2),(5,2),(6,2),(7,2),(8,2),(9,2),(10,2),(11,2),(12,2),(13,2),(14,2),(15,2),(16,2),(17,2),(18,2),(19,2),(20,2),(21,2),(22,2),(23,2),(24,2),(25,2),(26,2),(27,2),(28,2),(29,2),(30,2),(31,2),(32,2),(33,2),(34,2),(35,2),(36,2),(37,2),(38,2),(39,2),(40,2),(41,2),(42,2),(43,2),(44,2),(45,2),(46,2),(47,2),(48,2),(49,2),(50,2),(51,2),(52,2),(53,2),(54,2),(55,2),(56,2),(57,2),(58,2),(59,2),(60,2),(61,2),(62,2),(63,2),(64,2),(65,2),(66,2),(67,2),(68,2),(69,2),(70,2),(71,2),(72,2),(73,2),(74,2),(75,2),(76,2),(77,2),(78,2),(79,2),(80,2),(81,2),(82,2),(83,2),(84,2),(85,2),(86,2),(87,2),(88,2),(89,2),(90,2),(91,2),(92,2),(93,2),(94,2),(95,2),(96,2),(97,2),(98,2),(99,2),(100,2),(101,2),(102,2),(103,2),(104,2),(105,2),(106,2),(107,2),(108,2),(109,2),(110,2),(111,2),(112,2),(113,2),(114,2),(115,2),(116,2),(117,2),(118,2),(119,2),(120,2),(121,2),(122,2),(123,2),(124,2),(125,2),(126,2),(127,2),(128,2),(129,2),(130,2),(131,2),(132,2),(133,2),(134,2),(135,2),(136,2),(137,2),(138,2),(139,2),(140,2),(141,2),(142,2),(143,2),(144,2),(145,2),(146,2),(147,2),(148,2),(149,2),(150,2),(151,2),(152,2),(153,2),(154,2),(155,2),(156,2),(157,2),(158,2),(159,2),(160,2),(161,2),(162,2),(163,2),(164,2),(165,2),(166,2),(167,2),(168,2),(169,2),(170,2),(171,2),(172,2),(173,2),(174,2),(175,2),(176,2),(177,2),(178,2),(179,2),(180,2),(181,2),(182,2),(183,2),(184,2),(185,2),(186,2),(187,2),(188,2),(189,2),(190,2),(191,2),(192,2),(193,2),(194,2),(195,2),(196,2),(197,2),(198,2),(199,2),(200,2),(201,2),(202,2),(203,2),(204,2),(205,2),(206,2),(13,3),(14,3),(15,3),(16,3),(17,3),(18,3),(19,3),(20,3),(21,3),(22,3),(23,3),(24,3),(25,3),(26,3),(27,3),(28,3),(29,3),(30,3),(31,3),(32,3),(33,3),(34,3),(35,3),(36,3),(37,3),(38,3),(39,3),(40,3),(41,3),(42,3),(43,3),(44,3),(45,3),(46,3),(47,3),(48,3),(61,3),(62,3),(63,3),(64,3),(65,3),(66,3),(67,3),(68,3),(69,3),(70,3),(71,3),(72,3),(73,3),(74,3),(75,3),(76,3),(77,3),(78,3),(79,3),(80,3),(81,3),(82,3),(83,3),(84,3),(85,3),(86,3),(87,3),(88,3),(89,3),(90,3),(91,3),(92,3),(93,3),(94,3),(95,3),(96,3),(169,3),(170,3),(171,3),(172,3),(173,3),(174,3),(175,3),(176,3),(177,3),(178,3),(179,3),(180,3);
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'panel_user','web','2026-11-25 14:31:53','2026-11-25 14:31:53'),(2,'super_admin','web','2026-11-25 14:38:27','2026-11-25 14:38:27'),(3,'secretary','web','2026-12-03 00:29:39','2026-12-03 00:29:39');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sale_items`
--

DROP TABLE IF EXISTS `sale_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sale_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint unsigned NOT NULL,
  `product_variant_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `line_total` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_items_sale_id_foreign` (`sale_id`),
  KEY `sale_items_product_variant_id_foreign` (`product_variant_id`),
  CONSTRAINT `sale_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`),
  CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sale_item_valid` CHECK (((`quantity` > 0) and (`unit_price` >= 0) and (`discount` >= 0) and (`line_total` >= 0)))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_items`
--

LOCK TABLES `sale_items` WRITE;
/*!40000 ALTER TABLE `sale_items` DISABLE KEYS */;
INSERT INTO `sale_items` VALUES (1,1,6,60,550000.00,0.00,33000000.00,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(2,1,4,48,550000.00,0.00,26400000.00,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(3,1,5,48,550000.00,0.00,26400000.00,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(4,2,6,24,550000.00,0.00,13200000.00,'2026-11-25 15:36:34','2026-11-25 15:36:34'),(5,2,4,12,550000.00,0.00,6600000.00,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(6,2,5,12,550000.00,0.00,6600000.00,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(7,3,4,50,550000.00,0.00,27500000.00,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(8,4,1,12,0.00,0.00,0.00,'2026-12-09 01:20:40','2026-12-09 01:20:40'),(9,4,2,12,65000.00,0.00,780000.00,'2026-12-09 01:20:40','2026-12-09 01:20:40');
/*!40000 ALTER TABLE `sale_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sale_payments`
--

DROP TABLE IF EXISTS `sale_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sale_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint unsigned NOT NULL,
  `payment_account_id` bigint unsigned NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'full_paid',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_payments_sale_id_foreign` (`sale_id`),
  KEY `sale_payments_payment_account_id_foreign` (`payment_account_id`),
  KEY `sale_payments_created_by_foreign` (`created_by`),
  CONSTRAINT `sale_payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sale_payments_payment_account_id_foreign` FOREIGN KEY (`payment_account_id`) REFERENCES `payment_accounts` (`id`),
  CONSTRAINT `sale_payments_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`),
  CONSTRAINT `sale_payment_positive` CHECK ((`amount` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_payments`
--

LOCK TABLES `sale_payments` WRITE;
/*!40000 ALTER TABLE `sale_payments` DISABLE KEYS */;
INSERT INTO `sale_payments` VALUES (1,1,2,85800000.00,'2026-11-25','payment','bank_transfer',NULL,NULL,NULL,'2026-11-25 15:34:44','2026-11-25 15:34:44'),(2,2,1,1000000.00,'2026-11-25','dp','giro',NULL,NULL,NULL,'2026-11-25 15:36:35','2026-11-25 15:36:35'),(3,3,1,27500000.00,'2026-12-03','payment','bank_transfer',NULL,NULL,NULL,'2026-12-03 02:09:49','2026-12-03 02:09:49'),(4,4,4,780000.00,'2026-12-09','payment','cash',NULL,NULL,NULL,'2026-12-09 01:20:40','2026-12-09 01:20:40');
/*!40000 ALTER TABLE `sale_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `employee_id` bigint unsigned NOT NULL,
  `order_date` date NOT NULL,
  `delivery_date` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_fee` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `amount_paid` decimal(15,2) NOT NULL DEFAULT '0.00',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_sku_unique` (`sku`),
  KEY `sales_customer_id_foreign` (`customer_id`),
  KEY `sales_employee_id_foreign` (`employee_id`),
  KEY `sales_created_by_foreign` (`created_by`),
  KEY `sales_order_date_index` (`order_date`),
  CONSTRAINT `sales_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `sales_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`),
  CONSTRAINT `sales_total_consistent` CHECK (((`total` = ((`subtotal` - `discount`) + `shipping_fee`)) and (`amount_paid` >= 0)))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (1,'SO-20261125-001',6,8,'2026-11-25','2026-11-26','completed','paid',85800000.00,0.00,0.00,85800000.00,85800000.00,NULL,1,'2026-11-25 15:34:44','2026-11-25 15:41:24'),(2,'SO-20261125-002',9,5,'2026-11-25','2027-01-26','shipped','partial',26400000.00,0.00,0.00,26400000.00,1000000.00,NULL,1,'2026-11-25 15:36:34','2026-11-25 15:36:35'),(3,'SO-20261203-001',9,5,'2026-12-03','2026-12-03','completed','paid',27500000.00,0.00,0.00,27500000.00,27500000.00,NULL,1,'2026-12-03 02:09:49','2026-12-03 02:10:27'),(4,'SO-20261209-001',5,5,'2026-12-09','2026-12-12','shipped','paid',780000.00,0.00,0.00,780000.00,780000.00,NULL,1,'2026-12-09 01:20:40','2026-12-09 01:20:40');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('mOV77QdqfqEJkLWadTuFaJ7JJ5ZPbCg2mItDGfHW',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJuY2NTMkZmTVlyRmtrMjdlZ291Sng5MzkzdlYxelZaZE9HbGRKZ1J0IiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoicVZ2bDhrT0NDYkhFRGdkcTJnS05CRUNBYmtGRk9ZSU5hbnJtOEx1MiJ9LCJ0YWJsZXMiOnsiN2M3NmMwZThiNTU3Njc0ZGUzMzAyNjBhMjFhOGUzNjlmZjJiYWU4Yzg4YzhjNGExZDhhMjU3NmVmMThiNWRlYyI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InNrdSIsImxhYmVsIjoiTm8uIFBlbmp1YWxhbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjdXN0b21lci5uYW1lIiwibGFiZWwiOiJQZWxhbmdnYW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGVsaXZlcnlfZGF0ZSIsImxhYmVsIjoiVGFuZ2dhbCBUZW1wbyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdGF0dXMiLCJsYWJlbCI6IlN0YXR1cyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwYXltZW50X3N0YXR1cyIsImxhYmVsIjoiUGVtYmF5YXJhbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJvdXRzdGFuZGluZyIsImxhYmVsIjoiU2lzYSBUYWdpaGFuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiNDE1ZWNlOTdkN2E0NjdlZDcwNTcyZWM1ZWQ1OGQ1NDE3ZDA2MzAzNTM4MThhY2MyZTk2ODE1NTk2Mjg4NzRiZiI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InNrdSIsImxhYmVsIjoiTm8uIFBlbmp1YWxhbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjdXN0b21lci5uYW1lIiwibGFiZWwiOiJQZWxhbmdnYW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoib3JkZXJfZGF0ZSIsImxhYmVsIjoiVGdsIE9yZGVyIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImRlbGl2ZXJ5X2RhdGUiLCJsYWJlbCI6IkRlYWRsaW5lIFwvIFRlbXBvIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Iml0ZW1zX3N1bV9xdWFudGl0eSIsImxhYmVsIjoiVG90YWwgUXR5IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN0YXR1cyIsImxhYmVsIjoiU3RhdHVzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiNjE4YmMxOTg0MDlkMTVjOTg4ZDE0M2Q0MTM1M2MzOTAxNmVjOTE4ODBmOTllY2ExNzAwNmM0ZWYzNjgxYmIxNCI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5vIiwibGFiZWwiOiJOby4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiTmFtYSBCYWhhbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjb2RlIiwibGFiZWwiOiJLb2RlIEJhaGFuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InVvbSIsImxhYmVsIjoiVGlwZSBQZW5ndWt1ciIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdG9ja19vbl9oYW5kIiwibGFiZWwiOiJRdHkiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY2F0ZWdvcnkiLCJsYWJlbCI6IkthdGVnb3JpIEJhaGFuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im1hdGVyaWFsX3R5cGUiLCJsYWJlbCI6IlRpcGUgTWF0ZXJpYWwiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidmFyaWV0eSIsImxhYmVsIjoiVmFyaWFzaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjb2xvciIsImxhYmVsIjoiV2FybmEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY3JlYXRlZF9hdCIsImxhYmVsIjoiQ3JlYXRlZCBhdCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOnRydWUsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6dHJ1ZX0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InVwZGF0ZWRfYXQiLCJsYWJlbCI6IlVwZGF0ZWQgYXQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfV0sInBlcl9wYWdlIjoiNTAifSwiZDFjNDRmNGY1YzVlOWQ4MGNkOWY5OTdjNzdkNDhlMzFlMmJiNmNlZDUyYzZkNzMwMjIxNWY5MjMwOTY4Njk3NiI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im9yZGVyX251bWJlciIsImxhYmVsIjoiTm8uIE9yZGVyIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InByb2R1Y3QubmFtZSIsImxhYmVsIjoiUHJvZHVrIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InNhbGUuY3VzdG9tZXIubmFtZSIsImxhYmVsIjoiUGVsYW5nZ2FuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN0YXR1cyIsImxhYmVsIjoiVGFoYXAiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGxhbm5lZF9xdWFudGl0eSIsImxhYmVsIjoiVGFyZ2V0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN0YXJ0X2RhdGUiLCJsYWJlbCI6Ik11bGFpIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImVzdGltYXRlZF9maW5pc2hfZGF0ZSIsImxhYmVsIjoiRXN0aW1hc2kgU2VsZXNhaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJkYXlzX2xhdGUiLCJsYWJlbCI6IktldGVybGFtYmF0YW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCIwMmI3YTg5NTdlOGVkMTJhZDZhOGM5MjkyODUzZDdlY2FmMDYyZjI4NWM5MmZmOWJjNDIxYjMxOGFhM2YxNzU3Ijp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoib3JkZXJfbnVtYmVyIiwibGFiZWwiOiJOby4gT3JkZXIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicHJvZHVjdC5uYW1lIiwibGFiZWwiOiJQcm9kdWsiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiYWN0dWFsX2ZpbmlzaF9kYXRlIiwibGFiZWwiOiJTZWxlc2FpIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im91dHB1dHNfc3VtX3F1YW50aXR5IiwibGFiZWwiOiJQY3MgQmFndXMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibWF0ZXJpYWxfY29zdCIsImxhYmVsIjoiQmFoYW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibGFib3JfY29zdCIsImxhYmVsIjoiVXBhaCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ0b3RhbF9jb3N0IiwibGFiZWwiOiJUb3RhbCBCaWF5YSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjb3N0X3Blcl91bml0IiwibGFiZWwiOiJCaWF5YSBcLyBQY3MiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCIwYzY1ZGU2OWIxZTk3ZWJjOTA3NjM3ZGI0OTUzMjI1OTQwMGZkYzFlZjlmMzUzNzBiNWM5MzFmNTRhNzcyZGYzIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm8iLCJsYWJlbCI6Ik5vLiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJLYXRlZ29yaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJtb2RlbCIsImxhYmVsIjoiTW9kZWwiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY3JlYXRlZF9hdCIsImxhYmVsIjoiQ3JlYXRlZCBhdCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ1cGRhdGVkX2F0IiwibGFiZWwiOiJVcGRhdGVkIGF0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOmZhbHNlLCJpc1RvZ2dsZWFibGUiOnRydWUsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6dHJ1ZX1dfSwiNTc1Zjg5MjRmZmQzYTJkNzhjMDE1ODkxZGZjZDE5MjMzZmJiODNjODNiZTkxNzM4MWU0M2ZmMzIwMDIxYTAzZSI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImVtcGxveWVlLm5hbWUiLCJsYWJlbCI6Ikthcnlhd2FuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InRhc2tzX2NvdW50IiwibGFiZWwiOiJKdW1sYWggVHVnYXMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidG90YWxfcXR5IiwibGFiZWwiOiJUb3RhbCBRdHkiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoib2xkZXN0X3Rhc2tfZGF0ZSIsImxhYmVsIjoiVHVnYXMgVGVybGFtYSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ0b3RhbF91bnBhaWQiLCJsYWJlbCI6IlRvdGFsIFVwYWgiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCI4ZDljOWU2OTViNDQ5MjI3ZTQzMWM1ZTkxYjIwNjZkZDdlNWJhMzA2YmY5N2Q1MWUzMmM0YTBjMjUwOGFhY2MzIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm8iLCJsYWJlbCI6Ik5vLiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJOYW1hIFBlbGFuZ2dhbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJhZGRyZXNzIiwibGFiZWwiOiJBbGFtYXQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGhvbmVfbnVtYmVyIiwibGFiZWwiOiJOby5UZWxlcG9uIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImVtYWlsIiwibGFiZWwiOiJFbWFpbCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjb250YWN0X3BlcnNvbiIsImxhYmVsIjoiUElDIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNyZWF0ZWRfYXQiLCJsYWJlbCI6IkNyZWF0ZWQgYXQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidXBkYXRlZF9hdCIsImxhYmVsIjoiVXBkYXRlZCBhdCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9XX0sIjkxODg2ZmRjYzlhMzIxYzZjOTMyMGZhOWM3MTllNmE4OTNkYmEzMGY3ZTY5NmM0ZDcwMjYyOGJmMTA3YmJmYjQiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJubyIsImxhYmVsIjoiTm8uIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWUiLCJsYWJlbCI6Ik5hbWEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicG9zaXRpb24iLCJsYWJlbCI6IlBvc2lzaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJnZW5kZXIiLCJsYWJlbCI6IkdlbmRlciIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJlbWFpbCIsImxhYmVsIjoiRW1haWwgQWRkcmVzcyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwaG9uZV9udW1iZXIiLCJsYWJlbCI6Ik5vbW9yIEhQIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImpvaW5fZGF0ZSIsImxhYmVsIjoiVGdsIE1hc3VrIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImVuZF9kYXRlIiwibGFiZWwiOiJUZ2wgS2VsdWFyIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InNhbGFyeSIsImxhYmVsIjoiR2FqaSBQb2tvayIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJhZGRyZXNzIiwibGFiZWwiOiJBbGFtYXQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiaXNfYWN0aXZlIiwibGFiZWwiOiJBY3RpdmUgU3RhdHVzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNyZWF0ZWRfYXQiLCJsYWJlbCI6IkNyZWF0ZWQgYXQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidXBkYXRlZF9hdCIsImxhYmVsIjoiVXBkYXRlZCBhdCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9XX0sIjU1YWNhMzkzMzE0NDU5ZWU4Y2Q5YWMxZGJhMWNlMWQ1MDI4MGY3NjhiNDZiOTE5OTRjZTQxMWVjNTc2ZTlkZWEiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJubyIsImxhYmVsIjoiTm8uIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWUiLCJsYWJlbCI6Ik5hbWUgVmVuZG9yIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImFkZHJlc3MiLCJsYWJlbCI6IkFsYW1hdCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwaG9uZV9udW1iZXIiLCJsYWJlbCI6Ik5vLlRlbGVwb24iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZW1haWwiLCJsYWJlbCI6IkVtYWlsIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNvbnRhY3RfcGVyc29uIiwibGFiZWwiOiJQSUMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY3JlYXRlZF9hdCIsImxhYmVsIjoiQ3JlYXRlZCBhdCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ1cGRhdGVkX2F0IiwibGFiZWwiOiJVcGRhdGVkIGF0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOmZhbHNlLCJpc1RvZ2dsZWFibGUiOnRydWUsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6dHJ1ZX1dfSwiMWNjZmU3YWU5MDlhZGUxZjNmZWQyMTY5ZTJlYjJmZTgxNWEyMDhjOGNlOTAwMTkxMzZlMjQ1NWQwYTM1NjZlNSI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5vIiwibGFiZWwiOiJOby4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY2F0ZWdvcnkubmFtZSIsImxhYmVsIjoiS2F0ZWdvcmkiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiTmFtYSBQcm9kdWsiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiYmFzZV9wcmljZSIsImxhYmVsIjoiSGFyZ2EgRGFzYXIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidmFyaWFudHNfY291bnQiLCJsYWJlbCI6Ikp1bWxhaCBWYXJpYW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidmFyaWFudHNfc3VtX2N1cnJlbnRfc3RvY2siLCJsYWJlbCI6IlRvdGFsIFN0b2siLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3RhdHVzIiwibGFiZWwiOiJTdGF0dXMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGVzY3JpcHRpb24iLCJsYWJlbCI6IkRlc2tyaXBzaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9XX0sIjkxZjQ3YTcyZjRkNWM3ZDg2NmE5NTE2NWUwODJmOTJlMmEyMTA2OTZhOTU0YzY3Zjg5ZjYyYmUxZGIxOGUxMTkiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJubyIsImxhYmVsIjoiTm8uIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InNrdSIsImxhYmVsIjoiU0tVIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImN1c3RvbWVyLm5hbWUiLCJsYWJlbCI6Ik5hbWEgUGVsYW5nZ2FuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImVtcGxveWVlLm5hbWUiLCJsYWJlbCI6Ikthcnlhd2FuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im9yZGVyX2RhdGUiLCJsYWJlbCI6IlRhbmdnYWwgUGVtYmVsaWFuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImRlbGl2ZXJ5X2RhdGUiLCJsYWJlbCI6IlRhbmdnYWwgVGVtcG8iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3RhdHVzIiwibGFiZWwiOiJTdGF0dXMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGF5bWVudF9zdGF0dXMiLCJsYWJlbCI6IlN0YXR1cyBQZW1iYXlhcmFuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN1YnRvdGFsIiwibGFiZWwiOiJTdWJ0b3RhbCBCYXJhbmciLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGlzY291bnQiLCJsYWJlbCI6IkRpc2tvbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzaGlwcGluZ19mZWUiLCJsYWJlbCI6IkJpYXlhIFBlbmdpcmltYW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidG90YWwiLCJsYWJlbCI6IlRvdGFsIFRyYW5zYWtzaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJhbW91bnRfcGFpZCIsImxhYmVsIjoiSnVtbGFoIGRpYmF5YXIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm90ZSIsImxhYmVsIjoiQ2F0YXRhbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sImJlMTFlNjEyNTIwOTBhMTE1ZTUzZmEwMWRkNWY4MDJjMDNjNDM5YmVlYmJkYTU1ZjM3MDg5NzUyZWQxMDc4MDUiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJubyIsImxhYmVsIjoiTm8uIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InB1cmNoYXNlX251bWJlciIsImxhYmVsIjoiTm9tb3IgUGVtYmVsaWFuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InZlbmRvci5uYW1lIiwibGFiZWwiOiJWZW5kb3IiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidmVuZG9yX2ludm9pY2VfbnVtYmVyIiwibGFiZWwiOiJObyBSZXNpIFZlbmRvciIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwdXJjaGFzZV9kYXRlIiwibGFiZWwiOiJUYW5nZ2FsIFRyYW5zYWtzaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJkdWVfZGF0ZSIsImxhYmVsIjoiVGFuZ2dhbCBUZW1wbyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdWJ0b3RhbCIsImxhYmVsIjoiU3VidG90YWwiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGlzY291bnQiLCJsYWJlbCI6IkRpc2tvbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdGF0dXMiLCJsYWJlbCI6IlN0YXR1cyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwYXltZW50X3N0YXR1cyIsImxhYmVsIjoiU3RhdHVzIFBlbWJheWFyYW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic2hpcHBpbmdfY29zdCIsImxhYmVsIjoiQmlheWEgUGVuZ2lyaW1hbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ0YXgiLCJsYWJlbCI6IlBhamFrIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InRvdGFsIiwibGFiZWwiOiJUb3RhbCBUcmFuc2Frc2kiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiYW1vdW50X3BhaWQiLCJsYWJlbCI6IlRvdGFsIERpYmF5YXIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm90ZSIsImxhYmVsIjoiQ2F0YXRhbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjcmVhdG9yLm5hbWUiLCJsYWJlbCI6IkRpYnVhdCBPbGVoIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiN2VhN2M0NjE2YmU3MWIxNjA1MDc1NWQ2MDRiMTJmOTQ0YTYxMTk4ZTQxMGE3MDk0ZTAzZmIwMmJkODQ0NmEyNyI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5vIiwibGFiZWwiOiJOby4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoib3JkZXJfbnVtYmVyIiwibGFiZWwiOiJOby4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicHJvZHVjdC5uYW1lIiwibGFiZWwiOiJQcm9kdWsiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic2FsZS5za3UiLCJsYWJlbCI6IlBlc2FuYW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGxhbm5lZF9xdWFudGl0eSIsImxhYmVsIjoiVGFyZ2V0IFByb2R1a3NpIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im91dHB1dHNfc3VtX3F1YW50aXR5IiwibGFiZWwiOiJIYXNpbCBCYWd1cyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdGF0dXMiLCJsYWJlbCI6IlN0YXR1cyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJlc3RpbWF0ZWRfZmluaXNoX2RhdGUiLCJsYWJlbCI6IkVzdGltYXNpIFNlbGVzYWkiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCJiNTY2M2M0OTA0MWVmYWVhODUxOWUyMjYzYjU3MDU2MDMzNDk1YmZiZTJjMmYzOWViYjEwZDIyYjNjMGZjZjYzIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm8iLCJsYWJlbCI6Ik5vLiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwYXJlbnQuY29kZSIsImxhYmVsIjoiUGFyZW50IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNvZGUiLCJsYWJlbCI6IktvZGUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiTmFtYSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ0eXBlIiwibGFiZWwiOiJUaXBlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5vcm1hbF9iYWxhbmNlIiwibGFiZWwiOiJUaXBlIEFrdW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiaXNfcG9zdGFibGUiLCJsYWJlbCI6IlN0YXR1cyBQb3N0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImlzX2FjdGl2ZSIsImxhYmVsIjoiU3RhdHN1IEFrdGlmIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImRlc2NyaXB0aW9uIiwibGFiZWwiOiJEZXNrcmlwc2kiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCJlMjE2NDc1NDM0M2Y5MzQ4ZDE1YzM2MTExMTUxMzcyYTk0ZGNlYzBhZDNkYzRiYTk3YjQ4ZTRjZWY2YzUyNTFjIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm8iLCJsYWJlbCI6Ik5vLiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJudW1iZXIiLCJsYWJlbCI6Ik5vLiBKdXJuYWwiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZW50cnlfZGF0ZSIsImxhYmVsIjoiVGFuZ2dhbCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJkZXNjcmlwdGlvbiIsImxhYmVsIjoiS2V0ZXJhbmdhbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJyZWZlcmVuY2VfdHlwZSIsImxhYmVsIjoiU3VtYmVyIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImxpbmVzX3N1bV9kZWJpdCIsImxhYmVsIjoiVG90YWwiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3RhdHVzIiwibGFiZWwiOiJTdGF0dXMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCI4NDc4NTU1ZWViYTMxNmI2NjkwMGVjMzYyN2Y4NjgxYzhlMzFhZjM5MjI3MGJkYzFlZWMwM2ZhNzc2ZjBjZjYxIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm8iLCJsYWJlbCI6Ik5vLiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJleHBlbnNlX2RhdGUiLCJsYWJlbCI6IlRhbmdnYWwiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiYWNjb3VudC5uYW1lIiwibGFiZWwiOiJBa3VuIEJpYXlhIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImRlc2NyaXB0aW9uIiwibGFiZWwiOiJLZXRlcmFuZ2FuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InBheW1lbnRBY2NvdW50Lm5hbWUiLCJsYWJlbCI6IkRpYmF5YXIgZGFyaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJlbXBsb3llZS5uYW1lIiwibGFiZWwiOiJLYXJ5YXdhbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJhbW91bnQiLCJsYWJlbCI6Ikp1bWxhaCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJyZWNlaXB0X3BhdGgiLCJsYWJlbCI6Ik5vdGEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCJiNzY1ZGVhZTEzN2E3NWY2MWUxMzNmMTNjNzZhZjk3NjkxYzIyNmIzOTU1N2Q2NzMzNDAwNjg3ZWU3ZGQ3MGUyIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm8iLCJsYWJlbCI6Ik5vLiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjaGFydC5jb2RlIiwibGFiZWwiOiJLb2RlIENPQSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJOYW1hIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InR5cGUiLCJsYWJlbCI6IlRpcGUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiYWNjb3VudF9udW1iZXIiLCJsYWJlbCI6Ik5vbW9yIFJla2VuaW5nIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImFjY291bnRfaG9sZGVyIiwibGFiZWwiOiJBdGFzIE5hbWEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY3VycmVudF9iYWxhbmNlIiwibGFiZWwiOiJTYWxkbyBTYWF0IEluaSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJpc19hY3RpdmUiLCJsYWJlbCI6IklzIGFjdGl2ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sImI3MGYxMTA4NWMwMzcyNTM3MTRkM2Q0NTZlZTUyZTMzNmFiMjQ4ZjlkYWQzZDhhMTVkNTU0ZTVlYTcxNzQ3ZDAiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJubyIsImxhYmVsIjoiTm8uIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImVtcGxveWVlLm5hbWUiLCJsYWJlbCI6Ikthcnlhd2FuIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InBlcmlvZCIsImxhYmVsIjoiUGVyaW9kZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwYXltZW50X2RhdGUiLCJsYWJlbCI6IlRhbmdnYWwgQmF5YXIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoidG90YWxfcGFpZCIsImxhYmVsIjoiVG90YWwgRGliYXlhciIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwYXltZW50X21ldGhvZCIsImxhYmVsIjoiTWV0b2RlIEJheWFyIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiMjc2NDgzZWFhNjAyOGUxNDZhMzIyNGJkZTE4MTQ2MWZjNzEzYzU1MWZkY2I4Yzg0NmYxZjhiYTZlNDYwOWU5OCI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5vIiwibGFiZWwiOiJOby4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiTmFtYSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJlbWFpbCIsImxhYmVsIjoiRW1haWwiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicm9sZXMubmFtZSIsImxhYmVsIjoiUm9sZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjcmVhdGVkX2F0IiwibGFiZWwiOiJEaWJ1YXQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfV19LCJiYjY3YzIwZWVhODIxZTAyODhkOTkyZTE3NDk5NGZkNmJhNTdiOTI0NDdhN2UxYmFiZTAxMzE1ZjY4MmU5YjhmIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiTmFtZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJndWFyZF9uYW1lIiwibGFiZWwiOiJHdWFyZCBOYW1lIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InRlYW0ubmFtZSIsImxhYmVsIjoiVGVhbSIsImlzSGlkZGVuIjp0cnVlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InBlcm1pc3Npb25zX2NvdW50IiwibGFiZWwiOiJQZXJtaXNzaW9ucyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ1cGRhdGVkX2F0IiwibGFiZWwiOiJVcGRhdGVkIEF0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfX19LCJ1cmwiOltdLCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluIiwicm91dGUiOiJmaWxhbWVudC5hZG1pbi5wYWdlcy5kYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiJlMGI0MzJiM2JkNDZlNDMyYzM2YTA0OTdhZDE3NDAwZjI3YzA5NTU5N2I5NzFhMTA3Nzk2OTU3NzQ1OTViNmI1In0=',1796806296);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipments`
--

DROP TABLE IF EXISTS `shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint unsigned NOT NULL,
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expedition_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipped_date` date NOT NULL,
  `arrival_date` date NOT NULL,
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shipments_sale_id_foreign` (`sale_id`),
  CONSTRAINT `shipments_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipments`
--

LOCK TABLES `shipments` WRITE;
/*!40000 ALTER TABLE `shipments` DISABLE KEYS */;
/*!40000 ALTER TABLE `shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super Admin','zxc@gmail.com',NULL,'$2y$12$5JSDGHD8E2pwo69HJx1YSeEwor5IkKdOkCZfN0pST3ar1/d90aBaS',NULL,NULL,NULL,NULL,'2026-11-25 14:31:49','2026-11-25 14:31:49'),(4,'josh','josh@gmail.com',NULL,'$2y$12$8HvBIHzWcdqCbs66zEvs0ey2GRQINv05HVVK2txwXUQ3olJY0Aqp2',NULL,NULL,NULL,NULL,'2026-12-03 00:28:47','2026-12-03 00:28:47');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendors`
--

DROP TABLE IF EXISTS `vendors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vendors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendors`
--

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
INSERT INTO `vendors` VALUES (1,'PT Dunia Benang','Majalaya, Bandung','+6281112233445','sales@duniabenang.com','Pak Yanto',1,'2026-11-25 14:42:32','2026-11-25 14:42:32'),(2,'Toko Kain Mulia Abadi','Pasar Cipadu, Tangerang','+6281223344556','order@kainmulia.co.id','Bu Siska',1,'2026-11-25 14:42:32','2026-11-25 14:42:32'),(3,'CV Warna Indah Sablon','Jatinegara, Jakarta Timur','+6281334455667','info@warnaindah.com','Ko Aseng',1,'2026-11-25 14:42:32','2026-11-25 14:42:32'),(4,'PT Indo Kancing Jaya','Mangga Dua, Jakarta Pusat','+6281445566778','sales@indokancing.co.id','Ibu Ratna',1,'2026-11-25 14:42:32','2026-11-25 14:42:32'),(5,'Supplier Plastik & Packaging Kemas','Kapuk, Jakarta Barat','+6281667788990','admin@kemas.com','Denny Kusuma',1,'2026-11-25 14:42:32','2026-11-25 14:42:32'),(6,'Grosir Kain Kiloan Murah','Pasar Senen, Jakarta Pusat','+6281990011223','kainkiloan.senen@gmail.com','Uda Tarjo',1,'2026-11-25 14:42:32','2026-11-25 14:42:32'),(7,'Tinta Plastisol Mandiri','Kebayoran Lama, Jakarta Selatan','+6282001122334','order@tintamandiri.id','Rizal',1,'2026-11-25 14:42:32','2026-11-25 14:42:32'),(8,'PT Prima Resleting Indonesia','Cikarang, Bekasi','+6281889900112','sales@primazip.co.id','Hendra',1,'2026-11-25 14:42:32','2026-11-25 14:42:32'),(9,'Toko Bahan Kaos Kenari','Cempaka Putih, Jakarta Pusat','+6282334455667','kenarikaos@gmail.com','Pak Budi',1,'2026-11-25 14:42:32','2026-11-25 14:42:32'),(10,'Pabrik Label Woven JKT','Kalideres, Jakarta Barat','+6282223344556','info@labelwoven.com','Sinta',1,'2026-11-25 14:42:32','2026-11-25 14:42:32');
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-09 15:51:50
