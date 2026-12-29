-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: gym-premium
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
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `action` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` int unsigned DEFAULT NULL,
  `details` json DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_gym_action` (`gym_id`,`action`),
  KEY `idx_audit_created` (`created_at`),
  KEY `fk_audit_user` (`user_id`),
  CONSTRAINT `fk_audit_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branches` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_branches_gym_code` (`gym_id`,`code`),
  KEY `idx_branches_gym_status` (`gym_id`,`status`),
  CONSTRAINT `fk_branches_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
INSERT INTO `branches` VALUES (1,1,'Main Branch','MAIN','Anna Nagar East, Chennai','+91 98400 12345','main@g7gym.test','active',1,'2026-12-28 23:39:14','2026-12-28 23:39:14'),(2,1,'RS Puram Branch','RSP','DB Road, RS Puram, Coimbatore','+91 98400 54321','rsp@g7gym.test','active',0,'2026-12-28 23:39:14','2026-12-28 23:39:14');
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gym_settings`
--

DROP TABLE IF EXISTS `gym_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gym_settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `setting_key` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_gym_setting` (`gym_id`,`setting_key`),
  CONSTRAINT `fk_settings_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gym_settings`
--

LOCK TABLES `gym_settings` WRITE;
/*!40000 ALTER TABLE `gym_settings` DISABLE KEYS */;
INSERT INTO `gym_settings` VALUES (1,1,'razorpay_enabled','1','2026-12-29 14:31:34','2026-12-29 14:31:34'),(2,1,'razorpay_key_id','','2026-12-29 14:31:34','2026-12-29 14:31:34'),(3,1,'gym_upi_id','','2026-12-29 14:31:35','2026-12-29 14:31:35'),(4,1,'auto_reminders_enabled','1','2026-12-29 14:31:35','2026-12-29 14:31:35');
/*!40000 ALTER TABLE `gym_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gym_users`
--

DROP TABLE IF EXISTS `gym_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gym_users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `branch_id` int unsigned DEFAULT NULL,
  `user_id` int unsigned NOT NULL,
  `role` enum('owner','staff','branch_manager','trainer','member') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `is_active` tinyint(1) DEFAULT '1',
  `can_register_members` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_gym_user` (`gym_id`,`user_id`),
  KEY `fk_gym_users_user` (`user_id`),
  KEY `idx_gym_users_gym_branch` (`gym_id`,`branch_id`),
  KEY `fk_gym_users_branch` (`branch_id`),
  CONSTRAINT `fk_gym_users_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gym_users_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_gym_users_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gym_users`
--

LOCK TABLES `gym_users` WRITE;
/*!40000 ALTER TABLE `gym_users` DISABLE KEYS */;
INSERT INTO `gym_users` VALUES (1,1,1,20,'owner',1,1,'2026-12-28 23:39:15','2026-12-28 23:39:15'),(2,1,1,21,'trainer',1,1,'2026-12-28 23:39:16','2026-12-28 23:39:16'),(3,1,2,22,'trainer',1,1,'2026-12-28 23:39:17','2026-12-28 23:39:17'),(4,1,1,23,'trainer',1,0,'2026-12-28 23:39:18','2026-12-28 23:39:18'),(5,1,1,24,'member',1,0,'2026-12-28 23:39:21','2026-12-28 23:39:21'),(6,1,1,25,'member',1,0,'2026-12-28 23:39:23','2026-12-28 23:39:23'),(7,1,2,26,'member',1,0,'2026-12-28 23:39:24','2026-12-28 23:39:24'),(8,1,2,27,'member',1,0,'2026-12-28 23:39:26','2026-12-28 23:39:26'),(9,1,1,28,'member',1,0,'2026-12-28 23:39:28','2026-12-28 23:39:28'),(10,1,1,29,'member',1,0,'2026-12-28 23:39:30','2026-12-28 23:39:30'),(11,1,2,30,'member',1,0,'2026-12-28 23:39:31','2026-12-28 23:39:31'),(12,1,1,31,'member',1,0,'2026-12-28 23:39:32','2026-12-28 23:39:32'),(13,1,2,32,'member',1,0,'2026-12-28 23:39:33','2026-12-28 23:39:33'),(14,1,1,33,'member',1,0,'2026-12-28 23:39:35','2026-12-28 23:39:35');
/*!40000 ALTER TABLE `gym_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gyms`
--

DROP TABLE IF EXISTS `gyms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gyms` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `currency_symbol` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '₹',
  `currency_code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'INR',
  `timezone` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Asia/Kolkata',
  `status` enum('active','inactive','suspended') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `plan_tier` enum('basic','advance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'basic',
  `max_branches` int unsigned NOT NULL DEFAULT '1',
  `qr_attendance_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `branch_manager_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_gyms_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gyms`
--

LOCK TABLES `gyms` WRITE;
/*!40000 ALTER TABLE `gyms` DISABLE KEYS */;
INSERT INTO `gyms` VALUES (1,'g7-fitness-gym','G7 Fitness Gym','+91 98400 12345','trainer1@g7gym.test','Anna Nagar, Chennai','₹','INR','Asia/Kolkata','active','advance',5,1,1,'2026-12-28 23:39:14','2026-12-29 21:52:42');
/*!40000 ALTER TABLE `gyms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `import_jobs`
--

DROP TABLE IF EXISTS `import_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `import_jobs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `original_filename` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `stored_filename` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_rows` int unsigned DEFAULT '0',
  `imported_rows` int unsigned DEFAULT '0',
  `failed_rows` int unsigned DEFAULT '0',
  `error_summary` json DEFAULT NULL,
  `status` enum('pending','previewed','completed','failed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `completed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_import_gym` (`gym_id`),
  KEY `fk_import_user` (`user_id`),
  CONSTRAINT `fk_import_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_import_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `import_jobs`
--

LOCK TABLES `import_jobs` WRITE;
/*!40000 ALTER TABLE `import_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `import_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `member_attendances`
--

DROP TABLE IF EXISTS `member_attendances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `member_attendances` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `branch_id` int unsigned DEFAULT NULL,
  `member_id` int unsigned NOT NULL,
  `check_in_date` date NOT NULL,
  `check_in_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `check_out_time` datetime DEFAULT NULL,
  `method` enum('manual','qr') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `status` enum('checked_in','checked_out') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'checked_in',
  `recorded_by_user_id` int unsigned DEFAULT NULL,
  `checked_out_by_user_id` int unsigned DEFAULT NULL,
  `notes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_attendance_member_day` (`gym_id`,`member_id`,`check_in_date`),
  KEY `idx_attendance_gym_date` (`gym_id`,`check_in_date`),
  KEY `fk_att_user` (`recorded_by_user_id`),
  KEY `idx_member_attendances_gym_branch` (`gym_id`,`branch_id`),
  KEY `fk_member_attendances_branch` (`branch_id`),
  KEY `idx_attendance_gym_branch_date` (`gym_id`,`branch_id`,`check_in_date`),
  CONSTRAINT `fk_att_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_att_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_att_user` FOREIGN KEY (`recorded_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_member_attendances_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_attendances`
--

LOCK TABLES `member_attendances` WRITE;
/*!40000 ALTER TABLE `member_attendances` DISABLE KEYS */;
INSERT INTO `member_attendances` VALUES (1,1,1,1,'2026-12-28','2026-12-28 23:39:23','2026-12-28 23:39:23','qr','checked_out',21,NULL,NULL),(2,1,1,2,'2026-12-28','2026-12-28 23:39:24',NULL,'manual','checked_in',22,NULL,NULL),(3,1,2,3,'2026-12-28','2026-12-28 23:39:26','2026-12-28 23:39:26','manual','checked_out',23,NULL,NULL),(4,1,2,4,'2026-12-28','2026-12-28 23:39:27',NULL,'qr','checked_in',21,NULL,NULL),(5,1,1,8,'2026-12-28','2026-12-28 23:39:33',NULL,'manual','checked_in',22,NULL,NULL),(6,1,1,10,'2026-12-28','2026-12-28 23:39:36',NULL,'qr','checked_in',21,NULL,NULL);
/*!40000 ALTER TABLE `member_attendances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `member_payment_requests`
--

DROP TABLE IF EXISTS `member_payment_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `member_payment_requests` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `member_id` int unsigned NOT NULL,
  `membership_id` int unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cash','upi','bank_transfer','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'upi',
  `payment_date` date NOT NULL,
  `reference_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reviewed_by_user_id` int unsigned DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `rejection_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_id` int unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_mpr_payment_id` (`payment_id`),
  KEY `idx_mpr_gym_status` (`gym_id`,`status`),
  KEY `idx_mpr_member` (`member_id`),
  KEY `idx_mpr_membership` (`membership_id`),
  KEY `idx_mpr_payment` (`payment_id`),
  KEY `fk_mpr_reviewer` (`reviewed_by_user_id`),
  KEY `fk_mpr_tenant_member` (`gym_id`,`member_id`),
  KEY `fk_mpr_tenant_membership` (`gym_id`,`membership_id`),
  CONSTRAINT `fk_mpr_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_mpr_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_mpr_membership` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_mpr_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_mpr_reviewer` FOREIGN KEY (`reviewed_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_mpr_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_mpr_tenant_membership` FOREIGN KEY (`gym_id`, `membership_id`) REFERENCES `memberships` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `chk_mpr_amount_positive` CHECK ((`amount` > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_payment_requests`
--

LOCK TABLES `member_payment_requests` WRITE;
/*!40000 ALTER TABLE `member_payment_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `member_payment_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `branch_id` int unsigned DEFAULT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `member_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('male','female','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `emergency_contact_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_contact_phone` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_archived` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_gym_member_number` (`gym_id`,`member_number`),
  UNIQUE KEY `uk_members_gym_id` (`gym_id`,`id`),
  UNIQUE KEY `uk_member_user` (`user_id`),
  UNIQUE KEY `uk_members_qr_token` (`qr_token`),
  KEY `idx_members_gym_phone` (`gym_id`,`phone`),
  KEY `idx_members_gym_archived` (`gym_id`,`is_archived`),
  KEY `idx_members_gym_name` (`gym_id`,`first_name`,`last_name`),
  KEY `idx_members_gym_branch` (`gym_id`,`branch_id`),
  KEY `fk_members_branch` (`branch_id`),
  CONSTRAINT `fk_members_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_members_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_members_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `members`
--

LOCK TABLES `members` WRITE;
/*!40000 ALTER TABLE `members` DISABLE KEYS */;
INSERT INTO `members` VALUES (1,1,1,24,'G7-0001','G7M-1-1-E1358E0D','Karthik','Subramanian','+91 98401 00001','member1@g7gym.test','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:21','2026-12-28 23:39:21'),(2,1,1,25,'G7-0002','G7M-1-2-EC66D7FD','Ananya','Rao','+91 98401 00002','member2@g7gym.test','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:24','2026-12-28 23:39:24'),(3,1,2,26,'G7-0003','G7M-1-3-AD1AFC88','Vikram','Singh','+91 98401 00003','member3@g7gym.test','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:25','2026-12-28 23:39:25'),(4,1,2,27,'G7-0004','G7M-1-4-0C7EC3CE','Sneha','Patel','+91 98401 00004','member4@g7gym.test','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:27','2026-12-28 23:39:27'),(5,1,1,28,'G7-0005','G7M-1-5-C28BFDF1','Arjun','Mehta','+91 98401 00005','member5@g7gym.test','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:28','2026-12-28 23:39:28'),(6,1,1,29,'G7-0006','G7M-1-6-CC67B0DE','Rahul','Menon','+91 98401 00006','member6@g7gym.test','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:30','2026-12-28 23:39:30'),(7,1,2,30,'G7-0007','G7M-1-7-2C6B7666','Priya','Sharma','+91 98401 00007','member7@g7gym.test','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:31','2026-12-28 23:39:31'),(8,1,1,31,'G7-0008','G7M-1-8-0EAAB869','Dinesh','Kumar','+91 98401 00008','member8@g7gym.test','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:33','2026-12-28 23:39:33'),(9,1,2,32,'G7-0009','G7M-1-9-1F8B450E','Nandhini','K','+91 98401 00009','member9@g7gym.test','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:34','2026-12-28 23:39:34'),(10,1,1,33,'G7-0010','G7M-1-10-23708FC3','Sathish','Prabhu','+91 98401 00010','member10@g7gym.test','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-28 23:39:35','2026-12-28 23:39:35');
/*!40000 ALTER TABLE `members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `membership_plans`
--

DROP TABLE IF EXISTS `membership_plans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `membership_plans` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_type` enum('days','months') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'months',
  `duration_value` int unsigned NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_plans_gym_id` (`gym_id`,`id`),
  KEY `idx_plans_gym_active` (`gym_id`,`is_active`),
  CONSTRAINT `fk_plans_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `membership_plans`
--

LOCK TABLES `membership_plans` WRITE;
/*!40000 ALTER TABLE `membership_plans` DISABLE KEYS */;
INSERT INTO `membership_plans` VALUES (1,1,'1 Month Basic','months',1,2000.00,NULL,1,'2026-12-28 23:39:18','2026-12-28 23:39:18'),(2,1,'3 Months Pro','months',3,5500.00,NULL,1,'2026-12-28 23:39:19','2026-12-28 23:39:19'),(3,1,'6 Months Transformation','months',6,9500.00,NULL,1,'2026-12-28 23:39:20','2026-12-28 23:39:20'),(4,1,'1 Year Elite','months',12,16000.00,NULL,1,'2026-12-28 23:39:20','2026-12-28 23:39:20');
/*!40000 ALTER TABLE `membership_plans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `memberships`
--

DROP TABLE IF EXISTS `memberships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `memberships` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `branch_id` int unsigned DEFAULT NULL,
  `member_id` int unsigned NOT NULL,
  `plan_id` int unsigned DEFAULT NULL,
  `plan_name_snapshot` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `original_price` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `agreed_price` decimal(12,2) NOT NULL,
  `status` enum('active','expired','cancelled','renewed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `renewal_of_id` int unsigned DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_memberships_gym_id` (`gym_id`,`id`),
  KEY `idx_memberships_gym_dates` (`gym_id`,`start_date`,`expiry_date`),
  KEY `idx_memberships_status` (`gym_id`,`status`),
  KEY `idx_memberships_member` (`member_id`),
  KEY `fk_memberships_plan` (`plan_id`),
  KEY `fk_memberships_parent` (`renewal_of_id`),
  KEY `idx_memberships_gym_member_status` (`gym_id`,`member_id`,`status`),
  KEY `idx_memberships_gym_branch` (`gym_id`,`branch_id`),
  KEY `fk_memberships_branch` (`branch_id`),
  CONSTRAINT `fk_memberships_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_memberships_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_memberships_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_memberships_parent` FOREIGN KEY (`renewal_of_id`) REFERENCES `memberships` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_memberships_plan` FOREIGN KEY (`plan_id`) REFERENCES `membership_plans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_memberships_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `chk_memberships_amounts_non_neg` CHECK (((`original_price` >= 0) and (`discount_amount` >= 0) and (`agreed_price` >= 0))),
  CONSTRAINT `chk_memberships_dates_valid` CHECK ((`expiry_date` >= `start_date`))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `memberships`
--

LOCK TABLES `memberships` WRITE;
/*!40000 ALTER TABLE `memberships` DISABLE KEYS */;
INSERT INTO `memberships` VALUES (1,1,1,1,3,'6 Months Transformation','2026-11-28','2027-05-27',9500.00,0.00,9500.00,'active',NULL,NULL,'2026-12-28 23:39:22','2026-12-28 23:39:22'),(2,1,1,2,4,'1 Year Elite','2026-10-29','2027-10-29',16000.00,0.00,16000.00,'active',NULL,NULL,'2026-12-28 23:39:24','2026-12-28 23:39:24'),(3,1,2,3,2,'3 Months Pro','2026-12-08','2027-03-08',5500.00,0.00,5500.00,'active',NULL,NULL,'2026-12-28 23:39:25','2026-12-28 23:39:25'),(4,1,2,4,1,'1 Month Basic','2026-11-30','2026-12-30',2000.00,0.00,2000.00,'active',NULL,NULL,'2026-12-28 23:39:27','2026-12-28 23:39:27'),(5,1,1,5,2,'3 Months Pro','2026-10-04','2027-01-02',5500.00,0.00,5500.00,'active',NULL,NULL,'2026-12-28 23:39:29','2026-12-28 23:39:29'),(6,1,1,6,1,'1 Month Basic','2026-11-18','2026-12-18',2000.00,0.00,2000.00,'expired',NULL,NULL,'2026-12-28 23:39:30','2026-12-28 23:39:30'),(7,1,2,7,2,'3 Months Pro','2026-09-04','2026-12-03',5500.00,0.00,5500.00,'expired',NULL,NULL,'2026-12-28 23:39:32','2026-12-28 23:39:32'),(8,1,1,8,3,'6 Months Transformation','2026-12-18','2027-06-16',9500.00,0.00,9500.00,'active',NULL,NULL,'2026-12-28 23:39:33','2026-12-28 23:39:33'),(9,1,2,9,1,'1 Month Basic','2026-12-03','2027-01-01',2000.00,0.00,2000.00,'active',NULL,NULL,'2026-12-28 23:39:34','2026-12-28 23:39:34'),(10,1,1,10,4,'1 Year Elite','2026-12-23','2027-12-23',16000.00,0.00,16000.00,'active',NULL,NULL,'2026-12-28 23:39:35','2026-12-28 23:39:35');
/*!40000 ALTER TABLE `memberships` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_reversals`
--

DROP TABLE IF EXISTS `payment_reversals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_reversals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `payment_id` int unsigned NOT NULL,
  `authorized_by_user_id` int unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reversed_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_reversal_payment` (`payment_id`),
  KEY `fk_reversals_user` (`authorized_by_user_id`),
  KEY `fk_reversals_tenant_payment` (`gym_id`,`payment_id`),
  CONSTRAINT `fk_reversals_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reversals_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reversals_tenant_payment` FOREIGN KEY (`gym_id`, `payment_id`) REFERENCES `payments` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reversals_user` FOREIGN KEY (`authorized_by_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `chk_reversals_amount_positive` CHECK ((`amount` > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_reversals`
--

LOCK TABLES `payment_reversals` WRITE;
/*!40000 ALTER TABLE `payment_reversals` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_reversals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `branch_id` int unsigned DEFAULT NULL,
  `membership_id` int unsigned NOT NULL,
  `member_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `receipt_number` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cash','upi','card','bank_transfer','other') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `payment_date` date NOT NULL,
  `reference_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `idempotency_key` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('paid','voided','refunded') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paid',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_gym_receipt` (`gym_id`,`receipt_number`),
  UNIQUE KEY `uk_payments_gym_id` (`gym_id`,`id`),
  UNIQUE KEY `uk_payments_gym_idempotency` (`gym_id`,`idempotency_key`),
  KEY `idx_payments_gym_date` (`gym_id`,`payment_date`),
  KEY `idx_payments_membership` (`membership_id`),
  KEY `idx_payments_status` (`status`),
  KEY `fk_payments_member` (`member_id`),
  KEY `fk_payments_user` (`user_id`),
  KEY `fk_payments_tenant_member` (`gym_id`,`member_id`),
  KEY `fk_payments_tenant_membership` (`gym_id`,`membership_id`),
  KEY `idx_payments_gym_status_date` (`gym_id`,`status`,`payment_date`),
  KEY `idx_payments_gym_branch` (`gym_id`,`branch_id`),
  KEY `fk_payments_branch` (`branch_id`),
  CONSTRAINT `fk_payments_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_payments_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_membership` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_tenant_membership` FOREIGN KEY (`gym_id`, `membership_id`) REFERENCES `memberships` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `chk_payments_amount_positive` CHECK ((`amount` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,1,1,1,20,'REC-2026-0001',9500.00,'upi','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:22','2026-12-28 23:39:22'),(2,1,1,2,2,20,'REC-2026-0002',16000.00,'card','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:24','2026-12-28 23:39:24'),(3,1,2,3,3,20,'REC-2026-0003',3500.00,'cash','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:25','2026-12-28 23:39:25'),(4,1,2,4,4,20,'REC-2026-0004',2000.00,'upi','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:27','2026-12-28 23:39:27'),(5,1,1,5,5,20,'REC-2026-0005',5500.00,'bank_transfer','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:30','2026-12-28 23:39:30'),(6,1,1,6,6,20,'REC-2026-0006',2000.00,'cash','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:30','2026-12-28 23:39:30'),(7,1,2,7,7,20,'REC-2026-0007',4000.00,'upi','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:32','2026-12-28 23:39:32'),(8,1,1,8,8,20,'REC-2026-0008',9500.00,'card','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:33','2026-12-28 23:39:33'),(9,1,2,9,9,20,'REC-2026-0009',1500.00,'cash','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:34','2026-12-28 23:39:34'),(10,1,1,10,10,20,'REC-2026-0010',12000.00,'upi','2026-12-28',NULL,NULL,NULL,'paid','2026-12-28 23:39:35','2026-12-28 23:39:35');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `razorpay_orders`
--

DROP TABLE IF EXISTS `razorpay_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `razorpay_orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `member_id` int unsigned NOT NULL,
  `membership_id` int unsigned NOT NULL,
  `initiated_by_user_id` int unsigned DEFAULT NULL,
  `razorpay_order_id` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `razorpay_payment_id` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount_paise` bigint unsigned NOT NULL,
  `currency` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INR',
  `status` enum('created','paid','failed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'created',
  `payment_id` int unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `paid_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_rzp_order_id` (`razorpay_order_id`),
  UNIQUE KEY `uk_rzp_payment_id` (`razorpay_payment_id`),
  KEY `idx_rzp_gym_member` (`gym_id`,`member_id`),
  KEY `fk_rzp_tenant_membership` (`gym_id`,`membership_id`),
  CONSTRAINT `fk_rzp_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rzp_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rzp_tenant_membership` FOREIGN KEY (`gym_id`, `membership_id`) REFERENCES `memberships` (`gym_id`, `id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `razorpay_orders`
--

LOCK TABLES `razorpay_orders` WRITE;
/*!40000 ALTER TABLE `razorpay_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `razorpay_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reminder_logs`
--

DROP TABLE IF EXISTS `reminder_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reminder_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `member_id` int unsigned NOT NULL,
  `membership_id` int unsigned NOT NULL,
  `channel` enum('email','whatsapp') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `milestone_days` int DEFAULT NULL,
  `trigger_type` enum('auto','manual') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `recipient` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('sent','failed','queued') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sent',
  `error_message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_rem_gym_date` (`gym_id`,`sent_at`),
  KEY `idx_rem_dedup` (`gym_id`,`membership_id`,`channel`,`milestone_days`,`trigger_type`),
  KEY `fk_rem_tenant_member` (`gym_id`,`member_id`),
  CONSTRAINT `fk_rem_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rem_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rem_tenant_membership` FOREIGN KEY (`gym_id`, `membership_id`) REFERENCES `memberships` (`gym_id`, `id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reminder_logs`
--

LOCK TABLES `reminder_logs` WRITE;
/*!40000 ALTER TABLE `reminder_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `reminder_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `schema_migrations`
--

DROP TABLE IF EXISTS `schema_migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `schema_migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `checksum` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int unsigned NOT NULL,
  `execution_time_ms` int unsigned NOT NULL DEFAULT '0',
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_schema_migrations_version` (`version`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schema_migrations`
--

LOCK TABLES `schema_migrations` WRITE;
/*!40000 ALTER TABLE `schema_migrations` DISABLE KEYS */;
INSERT INTO `schema_migrations` VALUES (5,'2026_11_30_000001','2026_11_30_000001_phase_10b_integrity_and_financial_prep','1c6f015f4a0f73812a0d5da325d68cc02f00f08945404b198ddffbda8abd1dbc',1,0,'2026-12-06 20:44:02'),(6,'2026_11_30_000002','2026_11_30_000002_phase_13_member_attendances','964fa8dae55147aeb76ec84237a6ab701f4bd24c431e98538527e29a9845c735',1,0,'2026-12-06 20:44:02'),(7,'2026_12_06_000001','2026_12_06_000001_phase_19_razorpay_orders','f8bda4a7534e9e9f54b5f77f9b0176bca5465dff4b63da5f3c8fd244923fb552',1,0,'2026-12-06 20:44:03'),(8,'2026_12_06_000002','2026_12_06_000002_phase_20_reminders','16220f047211b71d66c8129d2ab7311e99562da34645cffb88318ecc1488f76f',1,0,'2026-12-06 20:44:03'),(9,'2026_12_24_000001','2026_12_24_000001_g7_gym_os_plans_branches_qr','84aa96ab9bfc182ae12a3cb3f6de7d6f3b8dbe6c6435f3a52a69530da4734f03',2,47359,'2026-12-24 20:28:49'),(10,'2026_12_28_000001','2026_12_28_000001_g7_trainer_member_register_flag','7663118324be68c594dfffa93884e3d2fa5730ce11fbae0f0b08aada71cb43ef',3,3700,'2026-12-28 23:19:46'),(11,'2026_12_29_000001','2026_12_29_000001_g7_trainer_attendances','327170d787766ccf020b55678c26d1af0a2984e5e049f6f7ebbd4cf6d2ca8202',4,1628,'2026-12-29 22:17:54');
/*!40000 ALTER TABLE `schema_migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trainer_attendances`
--

DROP TABLE IF EXISTS `trainer_attendances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trainer_attendances` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `branch_id` int unsigned DEFAULT NULL,
  `trainer_user_id` int unsigned NOT NULL,
  `work_date` date NOT NULL,
  `check_in_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `check_out_time` datetime DEFAULT NULL,
  `status` enum('checked_in','checked_out') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'checked_in',
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_trainer_att_day` (`gym_id`,`trainer_user_id`,`work_date`),
  KEY `idx_trainer_att_gym_date` (`gym_id`,`work_date`),
  KEY `fk_ta_att_user` (`trainer_user_id`),
  CONSTRAINT `fk_ta_att_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ta_att_user` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trainer_attendances`
--

LOCK TABLES `trainer_attendances` WRITE;
/*!40000 ALTER TABLE `trainer_attendances` DISABLE KEYS */;
/*!40000 ALTER TABLE `trainer_attendances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trainer_availabilities`
--

DROP TABLE IF EXISTS `trainer_availabilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trainer_availabilities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `trainer_user_id` int unsigned NOT NULL,
  `type` enum('recurring','exception','unavailable') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'recurring',
  `day_of_week` tinyint unsigned DEFAULT NULL COMMENT '0=Sunday, 1=Monday... 6=Saturday',
  `specific_date` date DEFAULT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `slot_duration_minutes` int unsigned NOT NULL DEFAULT '60',
  `notes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ta_gym` (`gym_id`),
  KEY `idx_ta_trainer` (`trainer_user_id`),
  KEY `idx_ta_type` (`type`),
  KEY `idx_ta_day` (`day_of_week`),
  KEY `idx_ta_date` (`specific_date`),
  CONSTRAINT `fk_ta_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ta_trainer` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trainer_availabilities`
--

LOCK TABLES `trainer_availabilities` WRITE;
/*!40000 ALTER TABLE `trainer_availabilities` DISABLE KEYS */;
/*!40000 ALTER TABLE `trainer_availabilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trainer_member_assignments`
--

DROP TABLE IF EXISTS `trainer_member_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trainer_member_assignments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `trainer_user_id` int unsigned NOT NULL,
  `member_id` int unsigned NOT NULL,
  `status` enum('active','inactive') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `assigned_by_user_id` int unsigned NOT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `assigned_at` datetime NOT NULL,
  `ended_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tma_gym` (`gym_id`),
  KEY `idx_tma_trainer` (`trainer_user_id`),
  KEY `idx_tma_member` (`member_id`),
  KEY `idx_tma_status` (`status`),
  KEY `fk_tma_assigned_by` (`assigned_by_user_id`),
  KEY `fk_tma_tenant_member` (`gym_id`,`member_id`),
  CONSTRAINT `fk_tma_assigned_by` FOREIGN KEY (`assigned_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tma_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tma_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tma_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tma_trainer` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trainer_member_assignments`
--

LOCK TABLES `trainer_member_assignments` WRITE;
/*!40000 ALTER TABLE `trainer_member_assignments` DISABLE KEYS */;
INSERT INTO `trainer_member_assignments` VALUES (1,1,21,1,'active',20,NULL,'2026-12-28 23:39:22',NULL,'2026-12-28 23:39:22',NULL),(2,1,22,2,'active',20,NULL,'2026-12-28 23:39:24',NULL,'2026-12-28 23:39:24',NULL),(3,1,23,3,'active',20,NULL,'2026-12-28 23:39:25',NULL,'2026-12-28 23:39:25',NULL),(4,1,21,4,'active',20,NULL,'2026-12-28 23:39:27',NULL,'2026-12-28 23:39:27',NULL),(5,1,22,5,'active',20,NULL,'2026-12-28 23:39:30',NULL,'2026-12-28 23:39:30',NULL),(6,1,23,6,'active',20,NULL,'2026-12-28 23:39:31',NULL,'2026-12-28 23:39:31',NULL),(7,1,21,7,'active',20,NULL,'2026-12-28 23:39:32',NULL,'2026-12-28 23:39:32',NULL),(8,1,22,8,'active',20,NULL,'2026-12-28 23:39:33',NULL,'2026-12-28 23:39:33',NULL),(9,1,23,9,'active',20,NULL,'2026-12-28 23:39:35',NULL,'2026-12-28 23:39:35',NULL),(10,1,21,10,'active',20,NULL,'2026-12-28 23:39:36',NULL,'2026-12-28 23:39:36',NULL);
/*!40000 ALTER TABLE `trainer_member_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `training_progress_records`
--

DROP TABLE IF EXISTS `training_progress_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_progress_records` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `trainer_user_id` int unsigned NOT NULL,
  `member_id` int unsigned NOT NULL,
  `session_id` int unsigned DEFAULT NULL,
  `record_date` date NOT NULL,
  `workout_summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `trainer_feedback` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `weight_kg` decimal(5,2) DEFAULT NULL,
  `body_fat_percentage` decimal(4,1) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_tpr_gym` (`gym_id`),
  KEY `idx_tpr_trainer` (`trainer_user_id`),
  KEY `idx_tpr_member` (`member_id`),
  KEY `idx_tpr_date` (`record_date`),
  KEY `idx_tpr_session` (`session_id`),
  KEY `fk_tpr_tenant_member` (`gym_id`,`member_id`),
  CONSTRAINT `fk_tpr_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tpr_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tpr_session` FOREIGN KEY (`session_id`) REFERENCES `training_sessions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_tpr_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_tpr_trainer` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_progress_records`
--

LOCK TABLES `training_progress_records` WRITE;
/*!40000 ALTER TABLE `training_progress_records` DISABLE KEYS */;
/*!40000 ALTER TABLE `training_progress_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `training_sessions`
--

DROP TABLE IF EXISTS `training_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `training_sessions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `gym_id` int unsigned NOT NULL,
  `trainer_user_id` int unsigned NOT NULL,
  `member_id` int unsigned NOT NULL,
  `session_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` enum('scheduled','completed','cancelled','no_show') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `session_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by_user_id` int unsigned NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_ts_gym_id` (`gym_id`,`id`),
  KEY `idx_ts_gym` (`gym_id`),
  KEY `idx_ts_trainer` (`trainer_user_id`),
  KEY `idx_ts_member` (`member_id`),
  KEY `idx_ts_date` (`session_date`),
  KEY `idx_ts_status` (`status`),
  KEY `fk_ts_created_by` (`created_by_user_id`),
  KEY `fk_ts_tenant_member` (`gym_id`,`member_id`),
  CONSTRAINT `fk_ts_created_by` FOREIGN KEY (`created_by_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ts_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ts_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ts_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ts_trainer` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_sessions`
--

LOCK TABLES `training_sessions` WRITE;
/*!40000 ALTER TABLE `training_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `training_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_supreme_leader` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('active','inactive','locked') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `failed_logins` tinyint unsigned DEFAULT '0',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_email` (`email`),
  KEY `idx_users_supreme_leader` (`is_supreme_leader`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (19,'SupremeLeader','balaedsty@gmail.com','$2y$10$mttcKBqy4YHMYw1mhpgpouV9lgRWCMnOrC3OiCqZtRDnVD8MRu/Mm',NULL,NULL,1,'active',0,'2026-12-29 14:27:00','2026-12-28 23:39:13','2026-12-29 14:27:00'),(20,'Gowtham Owner','owner@g7gym.test','$2y$10$sWE7c8xpGClUCjtRaI922.fl33C1m8egYRcgGdXnCGmewYgK2a9A.','+91 98400 11111',NULL,0,'active',0,'2026-12-29 21:32:17','2026-12-28 23:39:15','2026-12-29 21:32:17'),(21,'Coach Surya','trainer1@g7gym.test','$2y$10$MoH2sveCVm.wash3ylGkzem1SzJI/Rva.TL/vVvsvsADuPEzCamr2','+91 98400 22201',NULL,0,'active',0,'2026-12-29 21:27:50','2026-12-28 23:39:16','2026-12-29 21:27:50'),(22,'Coach Divya','trainer2@g7gym.test','$2y$10$MoH2sveCVm.wash3ylGkzem1SzJI/Rva.TL/vVvsvsADuPEzCamr2','+91 98400 22202',NULL,0,'active',0,NULL,'2026-12-28 23:39:16','2026-12-28 23:39:16'),(23,'Coach Vikram','trainer3@g7gym.test','$2y$10$MoH2sveCVm.wash3ylGkzem1SzJI/Rva.TL/vVvsvsADuPEzCamr2','+91 98400 22203',NULL,0,'active',0,'2026-12-29 21:28:31','2026-12-28 23:39:18','2026-12-29 21:28:31'),(24,'Karthik Subramanian','member1@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00001',NULL,0,'active',0,'2026-12-29 22:17:24','2026-12-28 23:39:21','2026-12-29 22:17:24'),(25,'Ananya Rao','member2@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00002',NULL,0,'active',0,NULL,'2026-12-28 23:39:23','2026-12-28 23:39:23'),(26,'Vikram Singh','member3@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00003',NULL,0,'active',0,NULL,'2026-12-28 23:39:24','2026-12-28 23:39:24'),(27,'Sneha Patel','member4@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00004',NULL,0,'active',0,NULL,'2026-12-28 23:39:26','2026-12-28 23:39:26'),(28,'Arjun Mehta','member5@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00005',NULL,0,'active',0,NULL,'2026-12-28 23:39:28','2026-12-28 23:39:28'),(29,'Rahul Menon','member6@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00006',NULL,0,'active',0,NULL,'2026-12-28 23:39:30','2026-12-28 23:39:30'),(30,'Priya Sharma','member7@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00007',NULL,0,'active',0,NULL,'2026-12-28 23:39:31','2026-12-28 23:39:31'),(31,'Dinesh Kumar','member8@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00008',NULL,0,'active',0,NULL,'2026-12-28 23:39:32','2026-12-28 23:39:32'),(32,'Nandhini K','member9@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00009',NULL,0,'active',0,NULL,'2026-12-28 23:39:33','2026-12-28 23:39:33'),(33,'Sathish Prabhu','member10@g7gym.test','$2y$10$z44Y1O1WocqYjabxfEGDoetrji4hS1rPd9VF75XzLhE5k9jC/kopW','+91 98401 00010',NULL,0,'active',0,NULL,'2026-12-28 23:39:35','2026-12-28 23:39:35');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'gym-premium'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-29 22:18:05
