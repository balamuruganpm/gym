-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: gym_flow_demo_build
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
) ENGINE=InnoDB AUTO_INCREMENT=177 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (175,6,15,'payment.voided','payment',87,'{\"amount\": \"500.00\", \"reason\": \"Duplicate entry\", \"receipt_number\": \"REC-2026-VOID0001\"}','127.0.0.1',NULL,'2026-12-06 20:44:28'),(176,6,15,'settings.updated','gym',6,'{\"currency\": \"INR\", \"gym_name\": \"A2D gym\"}','127.0.0.1',NULL,'2026-12-06 20:44:28');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gym_settings`
--

LOCK TABLES `gym_settings` WRITE;
/*!40000 ALTER TABLE `gym_settings` DISABLE KEYS */;
INSERT INTO `gym_settings` VALUES (11,5,'expiry_warning_days','7','2026-12-06 20:44:08','2026-12-06 20:44:08'),(12,5,'currency_symbol','₹','2026-12-06 20:44:08','2026-12-06 20:44:08'),(13,5,'currency_code','INR','2026-12-06 20:44:08','2026-12-06 20:44:08'),(14,5,'whatsapp_reminder_template','Hi {name}, your membership at {gym_name} expires on {expiry_date}. Please renew to continue your workout streak!','2026-12-06 20:44:08','2026-12-06 20:44:08'),(15,6,'expiry_warning_days','7','2026-12-06 20:44:25','2026-12-06 20:44:25'),(16,6,'currency_symbol','₹','2026-12-06 20:44:25','2026-12-06 20:44:25'),(17,6,'currency_code','INR','2026-12-06 20:44:25','2026-12-06 20:44:25'),(18,6,'whatsapp_reminder_template','Hi {name}, your membership at A2D gym expires on {expiry_date}. Please renew to maintain your workout streak!','2026-12-06 20:44:26','2026-12-06 20:44:26'),(19,5,'razorpay_enabled','1','2026-12-06 20:44:28','2026-12-06 20:44:28'),(20,5,'razorpay_key_id','rzp_test_U8nDekXPFsJ06D','2026-12-06 20:44:28','2026-12-06 20:44:28'),(21,5,'razorpay_key_secret','ELKNzCWr4Dfap3gyF6WC1oRl','2026-12-06 20:44:28','2026-12-06 20:44:28'),(22,5,'gym_upi_id','goldfitness@upi','2026-12-06 20:44:28','2026-12-06 20:44:28'),(23,5,'auto_reminders_enabled','1','2026-12-06 20:44:28','2026-12-06 20:44:28'),(24,6,'razorpay_enabled','1','2026-12-06 20:44:29','2026-12-06 20:44:29'),(25,6,'razorpay_key_id','rzp_test_U8nDekXPFsJ06D','2026-12-06 20:44:29','2026-12-06 20:44:29'),(26,6,'razorpay_key_secret','ELKNzCWr4Dfap3gyF6WC1oRl','2026-12-06 20:44:29','2026-12-06 20:44:29'),(27,6,'gym_upi_id','a2dgym@upi','2026-12-06 20:44:29','2026-12-06 20:44:29'),(28,6,'auto_reminders_enabled','1','2026-12-06 20:44:29','2026-12-06 20:44:29');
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
  `user_id` int unsigned NOT NULL,
  `role` enum('owner','staff','trainer','member') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_gym_user` (`gym_id`,`user_id`),
  KEY `fk_gym_users_user` (`user_id`),
  CONSTRAINT `fk_gym_users_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_gym_users_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gym_users`
--

LOCK TABLES `gym_users` WRITE;
/*!40000 ALTER TABLE `gym_users` DISABLE KEYS */;
INSERT INTO `gym_users` VALUES (11,5,12,'owner',1,'2026-12-06 20:44:03','2026-12-06 20:44:03'),(12,5,13,'staff',1,'2026-12-06 20:44:04','2026-12-06 20:44:04'),(13,6,15,'owner',1,'2026-12-06 20:44:10','2026-12-06 20:44:10'),(14,6,16,'staff',1,'2026-12-06 20:44:11','2026-12-06 20:44:11'),(15,6,17,'trainer',1,'2026-12-06 20:44:11','2026-12-06 20:44:11'),(16,6,18,'member',1,'2026-12-06 20:44:12','2026-12-06 20:44:12');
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
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_gyms_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gyms`
--

LOCK TABLES `gyms` WRITE;
/*!40000 ALTER TABLE `gyms` DISABLE KEYS */;
INSERT INTO `gyms` VALUES (5,'gold-fitness-gym','Gold Fitness Gym','+91 98765 43210','contact@goldfitness.test','100 Feet Road, Indiranagar, Bengaluru','₹','INR','Asia/Kolkata','active','2026-12-06 20:44:03','2026-12-06 20:44:03'),(6,'a2d-gym-cb23','A2D gym','+91 98400 12345','contact@a2dgym.test','Anna Nagar, Chennai','₹','INR','Asia/Kolkata','active','2026-12-06 20:44:09','2026-12-06 20:44:09');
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `import_jobs`
--

LOCK TABLES `import_jobs` WRITE;
/*!40000 ALTER TABLE `import_jobs` DISABLE KEYS */;
INSERT INTO `import_jobs` VALUES (1,6,15,'a2d_members_batch.csv','import_a2d_batch.csv',16,16,0,NULL,'completed','2026-12-06 20:44:28','2026-12-06 20:44:28');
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
  `member_id` int unsigned NOT NULL,
  `check_in_date` date NOT NULL,
  `check_in_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `recorded_by_user_id` int unsigned DEFAULT NULL,
  `notes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_attendance_member_day` (`gym_id`,`member_id`,`check_in_date`),
  KEY `idx_attendance_gym_date` (`gym_id`,`check_in_date`),
  KEY `fk_att_user` (`recorded_by_user_id`),
  CONSTRAINT `fk_att_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_att_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_att_user` FOREIGN KEY (`recorded_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_attendances`
--

LOCK TABLES `member_attendances` WRITE;
/*!40000 ALTER TABLE `member_attendances` DISABLE KEYS */;
INSERT INTO `member_attendances` VALUES (20,6,89,'2026-12-06','2026-12-06 20:44:26',15,'Morning strength session'),(21,6,90,'2026-12-06','2026-12-06 19:44:26',15,'Cardio & mobility'),(22,6,89,'2026-12-05','2026-12-05 20:44:26',15,'Yesterday check-in');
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
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_payment_requests`
--

LOCK TABLES `member_payment_requests` WRITE;
/*!40000 ALTER TABLE `member_payment_requests` DISABLE KEYS */;
INSERT INTO `member_payment_requests` VALUES (25,6,89,72,1500.00,'upi','2026-12-06','UPI88358588','Pre-payment submitted via Google Pay for upcoming extension.','pending',NULL,NULL,NULL,NULL,'2026-12-06 20:44:25',NULL),(26,6,89,72,300.00,'upi','2026-12-06','BAD-REF-00','Screenshot unclear','rejected',15,'2026-12-06 20:44:27','Transaction reference not found in bank statement',NULL,'2026-12-06 20:44:27',NULL),(27,6,90,73,1500.00,'upi','2026-12-06','UPI-TODAY-8821','Approved GPay transfer','approved',15,'2026-12-06 20:44:30',NULL,88,'2026-12-06 20:44:30',NULL);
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
  `user_id` int unsigned DEFAULT NULL,
  `member_number` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
  KEY `idx_members_gym_phone` (`gym_id`,`phone`),
  KEY `idx_members_gym_archived` (`gym_id`,`is_archived`),
  KEY `idx_members_gym_name` (`gym_id`,`first_name`,`last_name`),
  CONSTRAINT `fk_members_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_members_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `members`
--

LOCK TABLES `members` WRITE;
/*!40000 ALTER TABLE `members` DISABLE KEYS */;
INSERT INTO `members` VALUES (82,5,NULL,'GF-2026-0001','Rajesh','Kumar','9845112233','rajesh.kumar@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-06 20:44:05','2026-12-06 20:44:05'),(83,5,NULL,'GF-2026-0002','Priya','Sharma','9845223344','priya.sharma@example.com','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-06 20:44:05','2026-12-06 20:44:05'),(84,5,NULL,'GF-2026-0003','Arjun','Mehta','9845334455','arjun.mehta@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-06 20:44:06','2026-12-06 20:44:06'),(85,5,NULL,'GF-2026-0004','Sneha','Patel','9845445566','sneha.patel@example.com','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-06 20:44:06','2026-12-06 20:44:06'),(86,5,NULL,'GF-2026-0005','Vikram','Singh','9845556677','vikram.singh@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-06 20:44:06','2026-12-06 20:44:06'),(87,5,NULL,'GF-2026-0006','Ananya','Rao','9845667788','ananya.rao@example.com','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-06 20:44:07','2026-12-06 20:44:07'),(88,5,NULL,'GF-2026-0007','Karthik','Subramanian','9845778899','karthik.sub@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-06 20:44:07','2026-12-06 20:44:07'),(89,6,18,'A2D-2026-0001','Rohan','Varma','9840234567','member@a2dgym.test','male',NULL,NULL,NULL,NULL,NULL,'Dedicated morning trainee, focus on functional hypertrophy.',0,'2026-11-06 08:30:00','2026-12-06 20:44:13'),(90,6,NULL,'A2D-2026-0002','Aishwarya','Natarajan','9840345678','aishwarya.nat@example.com','female',NULL,NULL,NULL,NULL,NULL,'Crossfit enthusiast and marathon runner.',0,'2026-10-07 08:30:00','2026-12-06 20:44:14'),(91,6,NULL,'A2D-2026-0003','Dinesh','Karthikeyan','9840456789','dinesh.k@example.com','male',NULL,NULL,NULL,NULL,NULL,'Interested in upgrading to 3 Months Pro on renewal.',0,'2026-11-08 08:30:00','2026-12-06 20:44:15'),(92,6,NULL,'A2D-2026-0004','Kavitha','Ramesh','9840567890','kavitha.ramesh@example.com','female',NULL,NULL,NULL,NULL,NULL,'Prefers evening strength workouts.',0,'2026-09-12 08:30:00','2026-12-06 20:44:16'),(93,6,NULL,'A2D-2026-0005','Siddharth','Menon','9840678901','sid.menon@example.com','male',NULL,NULL,NULL,NULL,NULL,'Balance ₹4,800 promised next Monday via bank transfer.',0,'2026-11-21 08:30:00','2026-12-06 20:44:17'),(94,6,NULL,'A2D-2026-0006','Pooja','Sundaram','9840789012','pooja.s@example.com','female',NULL,NULL,NULL,NULL,NULL,'College student, paying installments.',0,'2026-11-26 08:30:00','2026-12-06 20:44:18'),(95,6,NULL,'A2D-2026-0007','Manoj','Prabhakar','9840890123','manoj.p@example.com','male',NULL,NULL,NULL,NULL,NULL,'Followed up on WhatsApp, requested callback.',0,'2026-10-29 08:30:00','2026-12-06 20:44:18'),(96,6,NULL,'A2D-2026-0008','Divya','Bharathi','9840901234','divya.b@example.com','female',NULL,NULL,NULL,NULL,NULL,'Relocated temporarily for work.',0,'2026-08-13 08:30:00','2026-12-06 20:44:19'),(97,6,NULL,'A2D-2026-0009','Harish','Balaji','9840012345','harish.balaji@example.com','male',NULL,NULL,NULL,NULL,NULL,'Joined today after demo session.',0,'2026-12-06 08:30:00','2026-12-06 20:44:19'),(98,6,NULL,'A2D-2026-0010','Meera','Krishnan','9840123450','meera.k@example.com','female',NULL,NULL,NULL,NULL,NULL,'Renewed at desk this morning.',0,'2026-12-06 08:30:00','2026-12-06 20:44:20'),(99,6,NULL,'A2D-2026-0011','Venkatesh','Iyer','9840234501','venkatesh.iyer@example.com','male',NULL,NULL,NULL,NULL,NULL,'Consistent attendance, 5x per week.',0,'2026-10-22 08:30:00','2026-12-06 20:44:20'),(100,6,NULL,'A2D-2026-0012','Anand','Srinivasan','9840345612','anand.srini@example.com','male',NULL,NULL,NULL,NULL,NULL,'Annual package with nutrition consulting.',0,'2026-08-08 08:30:00','2026-12-06 20:44:22'),(101,6,NULL,'A2D-2026-0013','Revathi','Chandran','9840456723','revathi.c@example.com','female',NULL,NULL,NULL,NULL,NULL,'Pre-booked annual renewal on expiry.',0,'2026-09-27 08:30:00','2026-12-06 20:44:23'),(102,6,NULL,'A2D-2026-0014','Gautam','Rajesh','9840567834','gautam.r@example.com','male',NULL,NULL,NULL,NULL,NULL,'Focusing on weight loss & cardio.',0,'2026-11-24 08:30:00','2026-12-06 20:44:23'),(103,6,NULL,'A2D-2026-0015','Swetha','Manikandan','9840678945','swetha.m@example.com','female',NULL,NULL,NULL,NULL,NULL,'Zumba and functional fitness fan.',1,'2026-10-27 08:30:00','2026-12-06 20:44:30'),(104,6,NULL,'A2D-2026-0016','Kishore','Kumar','9840789056','kishore.k@example.com','male',NULL,NULL,NULL,NULL,NULL,'Corporate employee, 2-part corporate fee scheme.',0,'2026-11-26 08:30:00','2026-12-06 20:44:24');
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
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `membership_plans`
--

LOCK TABLES `membership_plans` WRITE;
/*!40000 ALTER TABLE `membership_plans` DISABLE KEYS */;
INSERT INTO `membership_plans` VALUES (39,5,'Gym 1 Month','months',1,2000.00,NULL,1,'2026-12-06 20:44:04','2026-12-06 20:44:04'),(40,5,'Gym 3 Months','months',3,5000.00,NULL,1,'2026-12-06 20:44:04','2026-12-06 20:44:04'),(41,5,'Gym 6 Months','months',6,8500.00,NULL,1,'2026-12-06 20:44:04','2026-12-06 20:44:04'),(42,5,'Gym 1 Year Annual','months',12,15000.00,NULL,1,'2026-12-06 20:44:04','2026-12-06 20:44:04'),(43,6,'1 Month Basic','months',1,1500.00,'Standard floor gym access, cardio machines & free weights.',1,'2026-12-06 20:44:13','2026-12-06 20:44:13'),(44,6,'3 Months Pro','months',3,3800.00,'Quarterly membership including steam bath & locker access.',1,'2026-12-06 20:44:13','2026-12-06 20:44:13'),(45,6,'6 Months Premium','months',6,6800.00,'Half-yearly plan with complimentary dietary assessment & fitness tracking.',1,'2026-12-06 20:44:13','2026-12-06 20:44:13'),(46,6,'1 Year Elite','months',12,12000.00,'Annual VIP membership including unlimited floor training & guest passes.',1,'2026-12-06 20:44:13','2026-12-06 20:44:13');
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
  CONSTRAINT `fk_memberships_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_memberships_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_memberships_parent` FOREIGN KEY (`renewal_of_id`) REFERENCES `memberships` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_memberships_plan` FOREIGN KEY (`plan_id`) REFERENCES `membership_plans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_memberships_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `chk_memberships_amounts_non_neg` CHECK (((`original_price` >= 0) and (`discount_amount` >= 0) and (`agreed_price` >= 0))),
  CONSTRAINT `chk_memberships_dates_valid` CHECK ((`expiry_date` >= `start_date`))
) ENGINE=InnoDB AUTO_INCREMENT=88 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `memberships`
--

LOCK TABLES `memberships` WRITE;
/*!40000 ALTER TABLE `memberships` DISABLE KEYS */;
INSERT INTO `memberships` VALUES (65,5,82,40,'Gym 3 Months','2026-09-09','2026-12-08',5000.00,0.00,5000.00,'active',NULL,NULL,'2026-12-06 20:44:05','2026-12-06 20:44:05'),(66,5,83,41,'Gym 6 Months','2026-06-13','2026-12-10',8500.00,0.00,8500.00,'active',NULL,NULL,'2026-12-06 20:44:05','2026-12-06 20:44:05'),(67,5,84,39,'Gym 1 Month','2026-11-12','2026-12-12',2000.00,0.00,2000.00,'active',NULL,NULL,'2026-12-06 20:44:06','2026-12-06 20:44:06'),(68,5,85,40,'Gym 3 Months','2026-09-16','2026-12-15',5000.00,0.00,5000.00,'active',NULL,NULL,'2026-12-06 20:44:06','2026-12-06 20:44:06'),(69,5,86,41,'Gym 6 Months','2026-06-20','2026-12-17',8500.00,0.00,8500.00,'active',NULL,NULL,'2026-12-06 20:44:07','2026-12-06 20:44:07'),(70,5,87,42,'Gym 1 Year Annual','2026-11-06','2027-11-06',15000.00,0.00,15000.00,'active',NULL,NULL,'2026-12-06 20:44:07','2026-12-06 20:44:07'),(71,5,88,39,'Gym 1 Month','2026-10-27','2026-11-26',2000.00,0.00,2000.00,'expired',NULL,NULL,'2026-12-06 20:44:08','2026-12-06 20:44:08'),(72,6,89,44,'3 Months Pro','2026-11-06','2027-02-04',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-11-06 08:35:00','2026-12-06 20:44:14'),(73,6,90,46,'1 Year Elite','2026-10-07','2026-12-09',12000.00,0.00,12000.00,'active',NULL,NULL,'2026-10-07 08:35:00','2026-12-06 20:44:29'),(74,6,91,43,'1 Month Basic','2026-11-08','2026-12-11',1500.00,0.00,1500.00,'active',NULL,NULL,'2026-11-08 08:35:00','2026-12-06 20:44:29'),(75,6,92,44,'3 Months Pro','2026-09-12','2026-12-11',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-09-12 08:35:00','2026-12-06 20:44:17'),(76,6,93,45,'6 Months Premium','2026-11-21','2027-05-20',6800.00,0.00,6800.00,'active',NULL,NULL,'2026-11-21 08:35:00','2026-12-06 20:44:17'),(77,6,94,44,'3 Months Pro','2026-11-26','2027-02-24',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-11-26 08:35:00','2026-12-06 20:44:18'),(78,6,95,43,'1 Month Basic','2026-10-29','2026-11-28',1500.00,0.00,1500.00,'expired',NULL,NULL,'2026-10-29 08:35:00','2026-12-06 20:44:18'),(79,6,96,44,'3 Months Pro','2026-08-13','2026-11-11',3800.00,0.00,3800.00,'expired',NULL,NULL,'2026-08-13 08:35:00','2026-12-06 20:44:19'),(80,6,97,44,'3 Months Pro','2026-12-06','2027-03-06',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-12-06 08:35:00','2026-12-06 20:44:19'),(81,6,98,43,'1 Month Basic','2026-12-06','2027-01-05',1500.00,0.00,1500.00,'active',NULL,NULL,'2026-12-06 08:35:00','2026-12-06 20:44:20'),(82,6,99,45,'6 Months Premium','2026-10-22','2027-04-20',6800.00,0.00,6800.00,'active',NULL,NULL,'2026-10-22 08:35:00','2026-12-06 20:44:20'),(83,6,100,46,'1 Year Elite','2026-08-08','2027-08-08',12000.00,0.00,12000.00,'active',NULL,NULL,'2026-08-08 08:35:00','2026-12-06 20:44:22'),(84,6,101,44,'3 Months Pro','2026-09-27','2026-12-26',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-09-27 08:35:00','2026-12-06 20:44:23'),(85,6,102,43,'1 Month Basic','2026-11-24','2026-12-24',1500.00,0.00,1500.00,'active',NULL,NULL,'2026-11-24 08:35:00','2026-12-06 20:44:23'),(86,6,103,44,'3 Months Pro','2026-10-27','2027-01-25',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-10-27 08:35:00','2026-12-06 20:44:24'),(87,6,104,46,'1 Year Elite','2026-11-26','2027-11-26',12000.00,0.00,12000.00,'active',NULL,NULL,'2026-11-26 08:35:00','2026-12-06 20:44:24');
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
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_reversals`
--

LOCK TABLES `payment_reversals` WRITE;
/*!40000 ALTER TABLE `payment_reversals` DISABLE KEYS */;
INSERT INTO `payment_reversals` VALUES (27,6,87,15,500.00,'Duplicate UPI submission reversed by owner','2026-12-06 20:44:26');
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
  CONSTRAINT `fk_payments_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_membership` FOREIGN KEY (`membership_id`) REFERENCES `memberships` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_tenant_membership` FOREIGN KEY (`gym_id`, `membership_id`) REFERENCES `memberships` (`gym_id`, `id`) ON DELETE CASCADE,
  CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `chk_payments_amount_positive` CHECK ((`amount` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (64,5,65,82,12,'REC-2026-0001',5000.00,'upi','2026-09-09',NULL,NULL,NULL,'paid','2026-12-06 20:44:05','2026-12-06 20:44:05'),(65,5,66,83,12,'REC-2026-0002',8500.00,'cash','2026-06-13',NULL,NULL,NULL,'paid','2026-12-06 20:44:05','2026-12-06 20:44:05'),(66,5,67,84,12,'REC-2026-0003',2000.00,'bank_transfer','2026-11-12',NULL,NULL,NULL,'paid','2026-12-06 20:44:06','2026-12-06 20:44:06'),(67,5,68,85,12,'REC-2026-0004',2500.00,'upi','2026-09-16',NULL,NULL,NULL,'paid','2026-12-06 20:44:06','2026-12-06 20:44:06'),(68,5,69,86,12,'REC-2026-0005',8500.00,'cash','2026-06-20',NULL,NULL,NULL,'paid','2026-12-06 20:44:07','2026-12-06 20:44:07'),(69,5,70,87,12,'REC-2026-0006',15000.00,'card','2026-11-06',NULL,NULL,NULL,'paid','2026-12-06 20:44:07','2026-12-06 20:44:07'),(70,5,71,88,12,'REC-2026-0007',2000.00,'cash','2026-10-27',NULL,NULL,NULL,'paid','2026-12-06 20:44:08','2026-12-06 20:44:08'),(71,6,72,89,15,'REC-2026-53131',3800.00,'upi','2026-11-06','UPI33546814',NULL,'Enrolment fee payment','paid','2026-11-06 08:40:00','2026-12-06 20:44:14'),(72,6,73,90,15,'REC-2026-99777',12000.00,'card','2026-10-07','TXN51078764',NULL,'Enrolment fee payment','paid','2026-10-07 08:40:00','2026-12-06 20:44:15'),(73,6,74,91,15,'REC-2026-21928',1500.00,'cash','2026-11-08',NULL,NULL,'Enrolment fee payment','paid','2026-11-08 08:40:00','2026-12-06 20:44:16'),(74,6,75,92,15,'REC-2026-83054',3800.00,'upi','2026-09-12','UPI53554175',NULL,'Enrolment fee payment','paid','2026-09-12 08:40:00','2026-12-06 20:44:17'),(75,6,76,93,15,'REC-2026-80342',2000.00,'upi','2026-11-21','UPI30024173',NULL,'Enrolment fee payment','paid','2026-11-21 08:40:00','2026-12-06 20:44:17'),(76,6,77,94,15,'REC-2026-65852',1800.00,'cash','2026-11-26',NULL,NULL,'Enrolment fee payment','paid','2026-11-26 08:40:00','2026-12-06 20:44:18'),(77,6,78,95,15,'REC-2026-80851',1500.00,'cash','2026-10-29',NULL,NULL,'Enrolment fee payment','paid','2026-10-29 08:40:00','2026-12-06 20:44:18'),(78,6,79,96,15,'REC-2026-75784',3800.00,'bank_transfer','2026-08-13',NULL,NULL,'Enrolment fee payment','paid','2026-08-13 08:40:00','2026-12-06 20:44:19'),(79,6,80,97,15,'REC-2026-70265',3800.00,'upi','2026-12-06','UPI59889779',NULL,'Enrolment fee payment','paid','2026-12-06 08:40:00','2026-12-06 20:44:20'),(80,6,81,98,15,'REC-2026-98636',1500.00,'cash','2026-12-06',NULL,NULL,'Enrolment fee payment','paid','2026-12-06 08:40:00','2026-12-06 20:44:20'),(81,6,82,99,15,'REC-2026-52079',6800.00,'bank_transfer','2026-10-22',NULL,NULL,'Enrolment fee payment','paid','2026-10-22 08:40:00','2026-12-06 20:44:21'),(82,6,83,100,15,'REC-2026-69774',12000.00,'card','2026-08-08','TXN74821919',NULL,'Enrolment fee payment','paid','2026-08-08 08:40:00','2026-12-06 20:44:22'),(83,6,84,101,15,'REC-2026-79773',3800.00,'upi','2026-09-27','UPI46659211',NULL,'Enrolment fee payment','paid','2026-09-27 08:40:00','2026-12-06 20:44:23'),(84,6,85,102,15,'REC-2026-15395',1500.00,'cash','2026-11-24',NULL,NULL,'Enrolment fee payment','paid','2026-11-24 08:40:00','2026-12-06 20:44:23'),(85,6,86,103,15,'REC-2026-89634',3800.00,'upi','2026-10-27','UPI96109008',NULL,'Enrolment fee payment','paid','2026-10-27 08:40:00','2026-12-06 20:44:24'),(86,6,87,104,15,'REC-2026-98169',5000.00,'bank_transfer','2026-11-26',NULL,NULL,'Enrolment fee payment','paid','2026-11-26 08:40:00','2026-12-06 20:44:24'),(87,6,73,90,15,'REC-2026-VOID0001',500.00,'upi','2026-12-06','UPI-DUP-991',NULL,'Duplicate entry voided','voided','2026-12-06 20:44:26','2026-12-06 20:44:26'),(88,6,73,90,15,'REC-2026-TOD101',1500.00,'upi','2026-12-06','UPI-TODAY-8821',NULL,'Collected today via UPI','paid','2026-12-06 20:44:30','2026-12-06 20:44:30');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reminder_logs`
--

LOCK TABLES `reminder_logs` WRITE;
/*!40000 ALTER TABLE `reminder_logs` DISABLE KEYS */;
INSERT INTO `reminder_logs` VALUES (1,6,89,72,'email',5,'auto','rohan@example.com','sent',NULL,'2026-12-06 20:44:30'),(2,6,90,73,'whatsapp',3,'manual','+919840012346','queued',NULL,'2026-12-06 20:44:30');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schema_migrations`
--

LOCK TABLES `schema_migrations` WRITE;
/*!40000 ALTER TABLE `schema_migrations` DISABLE KEYS */;
INSERT INTO `schema_migrations` VALUES (5,'2026_11_30_000001','2026_11_30_000001_phase_10b_integrity_and_financial_prep','1c6f015f4a0f73812a0d5da325d68cc02f00f08945404b198ddffbda8abd1dbc',1,0,'2026-12-06 20:44:02'),(6,'2026_11_30_000002','2026_11_30_000002_phase_13_member_attendances','964fa8dae55147aeb76ec84237a6ab701f4bd24c431e98538527e29a9845c735',1,0,'2026-12-06 20:44:02'),(7,'2026_12_06_000001','2026_12_06_000001_phase_19_razorpay_orders','f8bda4a7534e9e9f54b5f77f9b0176bca5465dff4b63da5f3c8fd244923fb552',1,0,'2026-12-06 20:44:03'),(8,'2026_12_06_000002','2026_12_06_000002_phase_20_reminders','16220f047211b71d66c8129d2ab7311e99562da34645cffb88318ecc1488f76f',1,0,'2026-12-06 20:44:03');
/*!40000 ALTER TABLE `schema_migrations` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trainer_availabilities`
--

LOCK TABLES `trainer_availabilities` WRITE;
/*!40000 ALTER TABLE `trainer_availabilities` DISABLE KEYS */;
INSERT INTO `trainer_availabilities` VALUES (7,6,17,'recurring',1,NULL,'06:00:00','11:00:00',1,60,'Monday Morning Strength & Conditioning','2026-12-06 20:44:12',NULL),(8,6,17,'recurring',1,NULL,'17:00:00','21:00:00',1,60,'Monday Evening Personal Training','2026-12-06 20:44:12',NULL),(9,6,17,'recurring',3,NULL,'06:00:00','11:00:00',1,60,'Wednesday Morning Hypertrophy','2026-12-06 20:44:12',NULL),(10,6,17,'recurring',3,NULL,'17:00:00','21:00:00',1,60,'Wednesday Evening Cardio & Core','2026-12-06 20:44:12',NULL),(11,6,17,'recurring',5,NULL,'06:00:00','11:00:00',1,60,'Friday Morning Powerlifting','2026-12-06 20:44:13',NULL),(12,6,17,'recurring',6,NULL,'07:00:00','12:00:00',1,60,'Saturday Weekend Special Clinics','2026-12-06 20:44:13',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trainer_member_assignments`
--

LOCK TABLES `trainer_member_assignments` WRITE;
/*!40000 ALTER TABLE `trainer_member_assignments` DISABLE KEYS */;
INSERT INTO `trainer_member_assignments` VALUES (11,6,17,89,'active',15,'Assigned by management upon enrolment','2026-11-06 09:00:00',NULL,'2026-12-06 20:44:14',NULL),(12,6,17,90,'active',15,'Assigned by management upon enrolment','2026-10-07 09:00:00',NULL,'2026-12-06 20:44:15',NULL),(13,6,17,93,'active',15,'Assigned by management upon enrolment','2026-11-21 09:00:00',NULL,'2026-12-06 20:44:17',NULL),(14,6,17,97,'active',15,'Assigned by management upon enrolment','2026-12-06 09:00:00',NULL,'2026-12-06 20:44:20',NULL),(15,6,17,100,'active',15,'Assigned by management upon enrolment','2026-08-08 09:00:00',NULL,'2026-12-06 20:44:22',NULL),(16,6,17,104,'active',15,'Assigned by management upon enrolment','2026-11-26 09:00:00',NULL,'2026-12-06 20:44:25',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_progress_records`
--

LOCK TABLES `training_progress_records` WRITE;
/*!40000 ALTER TABLE `training_progress_records` DISABLE KEYS */;
INSERT INTO `training_progress_records` VALUES (8,6,17,89,NULL,'2026-12-01','Bench Press 4x8 (60kg), Incline Dumbbell Press 3x10 (22kg each), Cable Flyes 3x12, Tricep Rope Pushdowns 4x12.','Solid form on presses. Recommend increasing protein intake by 20g and staying well hydrated during sessions.',74.50,16.2,'2026-12-06 20:44:14',NULL),(9,6,17,90,NULL,'2026-12-01','Bench Press 4x8 (60kg), Incline Dumbbell Press 3x10 (22kg each), Cable Flyes 3x12, Tricep Rope Pushdowns 4x12.','Solid form on presses. Recommend increasing protein intake by 20g and staying well hydrated during sessions.',74.50,16.2,'2026-12-06 20:44:15',NULL),(10,6,17,100,NULL,'2026-12-01','Bench Press 4x8 (60kg), Incline Dumbbell Press 3x10 (22kg each), Cable Flyes 3x12, Tricep Rope Pushdowns 4x12.','Solid form on presses. Recommend increasing protein intake by 20g and staying well hydrated during sessions.',74.50,16.2,'2026-12-06 20:44:22',NULL),(11,6,17,89,13,'2026-11-29','Upper Body Hypertrophy + Core','Strong form on bench press; increase protein intake',76.50,18.2,'2026-12-06 20:44:27',NULL),(12,6,17,89,NULL,'2026-12-06','Lower Body Strength & Conditioning','Improved squat depth and stamina',75.80,17.8,'2026-12-06 20:44:27',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_sessions`
--

LOCK TABLES `training_sessions` WRITE;
/*!40000 ALTER TABLE `training_sessions` DISABLE KEYS */;
INSERT INTO `training_sessions` VALUES (13,6,17,89,'2026-12-07','07:00:00','08:00:00','scheduled','Upper Body Power & Core Stabilization',15,'2026-12-06 20:44:25',NULL),(14,6,17,89,'2026-12-10','07:00:00','08:00:00','scheduled','Squats, Deadlifts & Posterior Chain',15,'2026-12-06 20:44:25',NULL),(15,6,17,89,'2026-12-08','07:00:00','08:00:00','scheduled','Upper Body Strength & Core',17,'2026-12-06 20:44:29',NULL),(16,6,17,89,'2026-12-11','17:30:00','18:30:00','scheduled','HIIT Conditioning & Mobility',17,'2026-12-06 20:44:29',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (12,'Admin User','owner@gymflow.test','$2y$10$BqhNwMRowhXlu1Hh.IviouefxsqmFswMBrDFZWFUpEbUufuH.40e2','+91 98765 00001',NULL,0,'active',0,NULL,'2026-12-06 20:44:03','2026-12-06 20:44:03'),(13,'Kavitha Trainer','staff@gymflow.test','$2y$10$f2zwSdUm/HSYBRypRDYiM.GQx1aTzJbFkYeIexfjvaRlwDOlGftBi','+91 98765 00002',NULL,0,'active',0,NULL,'2026-12-06 20:44:04','2026-12-06 20:44:04'),(14,'Supreme Leader','supreme@gymflow.local','$2y$10$pnawyYjiHh57MUhwe3SbuO09YTW3zfxd.uwbBG.WzYQpsq7oJLevq',NULL,NULL,1,'active',0,NULL,'2026-12-06 20:44:09','2026-12-06 20:44:09'),(15,'Bala','root@gmail.com','$2y$10$.jeuF6kX1uUxFONkc4h2ReRZgulkKADWWSxHPBFHbW.H0aN57sCNW',NULL,NULL,0,'active',0,NULL,'2026-12-06 20:44:09','2026-12-06 20:44:09'),(16,'Vignesh Frontdesk','staff@a2dgym.test','$2y$10$MgF3edT1WYBxhZYxR4nDm.TVLDAoOX2ZymUXr78D1trE1mGOrUhHy','+91 98400 11223',NULL,0,'active',0,NULL,'2026-12-06 20:44:11','2026-12-06 20:44:11'),(17,'Coach Surya (Master Trainer)','trainer@a2dgym.test','$2y$10$ZrEEv6N59OnAnzqD1ceJdOoXxI7HKffsSv.7HfBbC8/zjXe9Hpw92','+91 98401 23456',NULL,0,'active',0,NULL,'2026-12-06 20:44:11','2026-12-06 20:44:11'),(18,'Rohan Varma','member@a2dgym.test','$2y$10$LHU2EKkp2FEb.oCUQXknguidHnqmtecbacelC7QpdPAJ8BrfWhug6','+91 98402 34567',NULL,0,'active',0,NULL,'2026-12-06 20:44:12','2026-12-06 20:44:12');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'gym_flow_demo_build'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 20:44:32
