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
) ENGINE=InnoDB AUTO_INCREMENT=155 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gym_settings`
--

LOCK TABLES `gym_settings` WRITE;
/*!40000 ALTER TABLE `gym_settings` DISABLE KEYS */;
INSERT INTO `gym_settings` VALUES (11,10,'expiry_warning_days','7','2026-12-02 20:16:00','2026-12-02 20:16:00'),(12,10,'currency_symbol','₹','2026-12-02 20:16:00','2026-12-02 20:16:00'),(13,10,'currency_code','INR','2026-12-02 20:16:00','2026-12-02 20:16:00'),(14,10,'whatsapp_reminder_template','Hi {name}, your membership at {gym_name} expires on {expiry_date}. Please renew to continue your workout streak!','2026-12-02 20:16:00','2026-12-02 20:16:00'),(15,6,'expiry_warning_days','7','2026-12-02 20:16:12','2026-12-02 20:16:12'),(16,6,'currency_symbol','₹','2026-12-02 20:16:12','2026-12-02 20:16:12'),(17,6,'currency_code','INR','2026-12-02 20:16:13','2026-12-02 20:16:13'),(18,6,'whatsapp_reminder_template','Hi {name}, your membership at A2D gym expires on {expiry_date}. Please renew to maintain your workout streak!','2026-12-02 20:16:13','2026-12-02 20:16:13');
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
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gym_users`
--

LOCK TABLES `gym_users` WRITE;
/*!40000 ALTER TABLE `gym_users` DISABLE KEYS */;
INSERT INTO `gym_users` VALUES (21,10,22,'owner',1,'2026-12-02 20:15:56','2026-12-02 20:15:56'),(22,10,23,'staff',1,'2026-12-02 20:15:56','2026-12-02 20:15:56'),(23,6,25,'owner',1,'2026-12-02 20:16:01','2026-12-02 20:16:01'),(24,6,26,'staff',1,'2026-12-02 20:16:01','2026-12-02 20:16:01'),(25,6,27,'trainer',1,'2026-12-02 20:16:02','2026-12-02 20:16:02'),(26,6,28,'member',1,'2026-12-02 20:16:02','2026-12-02 20:16:02');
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gyms`
--

LOCK TABLES `gyms` WRITE;
/*!40000 ALTER TABLE `gyms` DISABLE KEYS */;
INSERT INTO `gyms` VALUES (6,'a2d-gym-cb23','A2D gym','+91 98400 12345','contact@a2dgym.test','Anna Nagar, Chennai','₹','INR','Asia/Kolkata','active','2026-12-02 20:16:01','2026-12-02 20:16:01'),(10,'gold-fitness-gym','Gold Fitness Gym','+91 98765 43210','contact@goldfitness.test','100 Feet Road, Indiranagar, Bengaluru','₹','INR','Asia/Kolkata','active','2026-12-02 20:15:55','2026-12-02 20:15:55');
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_attendances`
--

LOCK TABLES `member_attendances` WRITE;
/*!40000 ALTER TABLE `member_attendances` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_payment_requests`
--

LOCK TABLES `member_payment_requests` WRITE;
/*!40000 ALTER TABLE `member_payment_requests` DISABLE KEYS */;
INSERT INTO `member_payment_requests` VALUES (12,6,123,104,1500.00,'upi','2026-12-02','UPI93382911','Pre-payment submitted via Google Pay for upcoming extension.','pending',NULL,NULL,NULL,NULL,'2026-12-02 20:16:12',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=139 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `members`
--

LOCK TABLES `members` WRITE;
/*!40000 ALTER TABLE `members` DISABLE KEYS */;
INSERT INTO `members` VALUES (116,10,NULL,'GF-2026-0001','Rajesh','Kumar','9845112233','rajesh.kumar@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-02 20:15:57','2026-12-02 20:15:57'),(117,10,NULL,'GF-2026-0002','Priya','Sharma','9845223344','priya.sharma@example.com','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-02 20:15:58','2026-12-02 20:15:58'),(118,10,NULL,'GF-2026-0003','Arjun','Mehta','9845334455','arjun.mehta@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-02 20:15:58','2026-12-02 20:15:58'),(119,10,NULL,'GF-2026-0004','Sneha','Patel','9845445566','sneha.patel@example.com','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-02 20:15:59','2026-12-02 20:15:59'),(120,10,NULL,'GF-2026-0005','Vikram','Singh','9845556677','vikram.singh@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-02 20:15:59','2026-12-02 20:15:59'),(121,10,NULL,'GF-2026-0006','Ananya','Rao','9845667788','ananya.rao@example.com','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-02 20:15:59','2026-12-02 20:15:59'),(122,10,NULL,'GF-2026-0007','Karthik','Subramanian','9845778899','karthik.sub@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-02 20:16:00','2026-12-02 20:16:00'),(123,6,28,'A2D-2026-0001','Rohan','Varma','9840234567','member@a2dgym.test','male',NULL,NULL,NULL,NULL,NULL,'Dedicated morning trainee, focus on functional hypertrophy.',0,'2026-11-02 08:30:00','2026-12-02 20:16:04'),(124,6,NULL,'A2D-2026-0002','Aishwarya','Natarajan','9840345678','aishwarya.nat@example.com','female',NULL,NULL,NULL,NULL,NULL,'Crossfit enthusiast and marathon runner.',0,'2026-10-03 08:30:00','2026-12-02 20:16:05'),(125,6,NULL,'A2D-2026-0003','Dinesh','Karthikeyan','9840456789','dinesh.k@example.com','male',NULL,NULL,NULL,NULL,NULL,'Interested in upgrading to 3 Months Pro on renewal.',0,'2026-11-04 08:30:00','2026-12-02 20:16:06'),(126,6,NULL,'A2D-2026-0004','Kavitha','Ramesh','9840567890','kavitha.ramesh@example.com','female',NULL,NULL,NULL,NULL,NULL,'Prefers evening strength workouts.',0,'2026-09-08 08:30:00','2026-12-02 20:16:06'),(127,6,NULL,'A2D-2026-0005','Siddharth','Menon','9840678901','sid.menon@example.com','male',NULL,NULL,NULL,NULL,NULL,'Balance ₹4,800 promised next Monday via bank transfer.',0,'2026-11-17 08:30:00','2026-12-02 20:16:06'),(128,6,NULL,'A2D-2026-0006','Pooja','Sundaram','9840789012','pooja.s@example.com','female',NULL,NULL,NULL,NULL,NULL,'College student, paying installments.',0,'2026-11-22 08:30:00','2026-12-02 20:16:07'),(129,6,NULL,'A2D-2026-0007','Manoj','Prabhakar','9840890123','manoj.p@example.com','male',NULL,NULL,NULL,NULL,NULL,'Followed up on WhatsApp, requested callback.',0,'2026-10-25 08:30:00','2026-12-02 20:16:07'),(130,6,NULL,'A2D-2026-0008','Divya','Bharathi','9840901234','divya.b@example.com','female',NULL,NULL,NULL,NULL,NULL,'Relocated temporarily for work.',0,'2026-08-09 08:30:00','2026-12-02 20:16:07'),(131,6,NULL,'A2D-2026-0009','Harish','Balaji','9840012345','harish.balaji@example.com','male',NULL,NULL,NULL,NULL,NULL,'Joined today after demo session.',0,'2026-12-02 08:30:00','2026-12-02 20:16:08'),(132,6,NULL,'A2D-2026-0010','Meera','Krishnan','9840123450','meera.k@example.com','female',NULL,NULL,NULL,NULL,NULL,'Renewed at desk this morning.',0,'2026-12-02 08:30:00','2026-12-02 20:16:09'),(133,6,NULL,'A2D-2026-0011','Venkatesh','Iyer','9840234501','venkatesh.iyer@example.com','male',NULL,NULL,NULL,NULL,NULL,'Consistent attendance, 5x per week.',0,'2026-10-18 08:30:00','2026-12-02 20:16:09'),(134,6,NULL,'A2D-2026-0012','Anand','Srinivasan','9840345612','anand.srini@example.com','male',NULL,NULL,NULL,NULL,NULL,'Annual package with nutrition consulting.',0,'2026-08-04 08:30:00','2026-12-02 20:16:09'),(135,6,NULL,'A2D-2026-0013','Revathi','Chandran','9840456723','revathi.c@example.com','female',NULL,NULL,NULL,NULL,NULL,'Pre-booked annual renewal on expiry.',0,'2026-09-23 08:30:00','2026-12-02 20:16:10'),(136,6,NULL,'A2D-2026-0014','Gautam','Rajesh','9840567834','gautam.r@example.com','male',NULL,NULL,NULL,NULL,NULL,'Focusing on weight loss & cardio.',0,'2026-11-20 08:30:00','2026-12-02 20:16:11'),(137,6,NULL,'A2D-2026-0015','Swetha','Manikandan','9840678945','swetha.m@example.com','female',NULL,NULL,NULL,NULL,NULL,'Zumba and functional fitness fan.',0,'2026-10-23 08:30:00','2026-12-02 20:16:11'),(138,6,NULL,'A2D-2026-0016','Kishore','Kumar','9840789056','kishore.k@example.com','male',NULL,NULL,NULL,NULL,NULL,'Corporate employee, 2-part corporate fee scheme.',0,'2026-11-22 08:30:00','2026-12-02 20:16:11');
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
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `membership_plans`
--

LOCK TABLES `membership_plans` WRITE;
/*!40000 ALTER TABLE `membership_plans` DISABLE KEYS */;
INSERT INTO `membership_plans` VALUES (57,10,'Gym 1 Month','months',1,2000.00,NULL,1,'2026-12-02 20:15:56','2026-12-02 20:15:56'),(58,10,'Gym 3 Months','months',3,5000.00,NULL,1,'2026-12-02 20:15:57','2026-12-02 20:15:57'),(59,10,'Gym 6 Months','months',6,8500.00,NULL,1,'2026-12-02 20:15:57','2026-12-02 20:15:57'),(60,10,'Gym 1 Year Annual','months',12,15000.00,NULL,1,'2026-12-02 20:15:57','2026-12-02 20:15:57'),(61,6,'1 Month Basic','months',1,1500.00,'Standard floor gym access, cardio machines & free weights.',1,'2026-12-02 20:16:04','2026-12-02 20:16:04'),(62,6,'3 Months Pro','months',3,3800.00,'Quarterly membership including steam bath & locker access.',1,'2026-12-02 20:16:04','2026-12-02 20:16:04'),(63,6,'6 Months Premium','months',6,6800.00,'Half-yearly plan with complimentary dietary assessment & fitness tracking.',1,'2026-12-02 20:16:04','2026-12-02 20:16:04'),(64,6,'1 Year Elite','months',12,12000.00,'Annual VIP membership including unlimited floor training & guest passes.',1,'2026-12-02 20:16:04','2026-12-02 20:16:04');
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
) ENGINE=InnoDB AUTO_INCREMENT=120 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `memberships`
--

LOCK TABLES `memberships` WRITE;
/*!40000 ALTER TABLE `memberships` DISABLE KEYS */;
INSERT INTO `memberships` VALUES (97,10,116,58,'Gym 3 Months','2026-09-05','2026-12-04',5000.00,0.00,5000.00,'active',NULL,NULL,'2026-12-02 20:15:57','2026-12-02 20:15:57'),(98,10,117,59,'Gym 6 Months','2026-06-09','2026-12-06',8500.00,0.00,8500.00,'active',NULL,NULL,'2026-12-02 20:15:58','2026-12-02 20:15:58'),(99,10,118,57,'Gym 1 Month','2026-11-08','2026-12-08',2000.00,0.00,2000.00,'active',NULL,NULL,'2026-12-02 20:15:58','2026-12-02 20:15:58'),(100,10,119,58,'Gym 3 Months','2026-09-12','2026-12-11',5000.00,0.00,5000.00,'active',NULL,NULL,'2026-12-02 20:15:59','2026-12-02 20:15:59'),(101,10,120,59,'Gym 6 Months','2026-06-16','2026-12-13',8500.00,0.00,8500.00,'active',NULL,NULL,'2026-12-02 20:15:59','2026-12-02 20:15:59'),(102,10,121,60,'Gym 1 Year Annual','2026-11-02','2027-11-02',15000.00,0.00,15000.00,'active',NULL,NULL,'2026-12-02 20:16:00','2026-12-02 20:16:00'),(103,10,122,57,'Gym 1 Month','2026-10-23','2026-11-22',2000.00,0.00,2000.00,'expired',NULL,NULL,'2026-12-02 20:16:00','2026-12-02 20:16:00'),(104,6,123,62,'3 Months Pro','2026-11-02','2027-01-31',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-11-02 08:35:00','2026-12-02 20:16:04'),(105,6,124,64,'1 Year Elite','2026-10-03','2027-10-03',12000.00,0.00,12000.00,'active',NULL,NULL,'2026-10-03 08:35:00','2026-12-02 20:16:05'),(106,6,125,61,'1 Month Basic','2026-11-04','2026-12-04',1500.00,0.00,1500.00,'active',NULL,NULL,'2026-11-04 08:35:00','2026-12-02 20:16:06'),(107,6,126,62,'3 Months Pro','2026-09-08','2026-12-07',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-09-08 08:35:00','2026-12-02 20:16:06'),(108,6,127,63,'6 Months Premium','2026-11-17','2027-05-16',6800.00,0.00,6800.00,'active',NULL,NULL,'2026-11-17 08:35:00','2026-12-02 20:16:06'),(109,6,128,62,'3 Months Pro','2026-11-22','2027-02-20',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-11-22 08:35:00','2026-12-02 20:16:07'),(110,6,129,61,'1 Month Basic','2026-10-25','2026-11-24',1500.00,0.00,1500.00,'expired',NULL,NULL,'2026-10-25 08:35:00','2026-12-02 20:16:07'),(111,6,130,62,'3 Months Pro','2026-08-09','2026-11-07',3800.00,0.00,3800.00,'expired',NULL,NULL,'2026-08-09 08:35:00','2026-12-02 20:16:08'),(112,6,131,62,'3 Months Pro','2026-12-02','2027-03-02',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-12-02 08:35:00','2026-12-02 20:16:08'),(113,6,132,61,'1 Month Basic','2026-12-02','2027-01-01',1500.00,0.00,1500.00,'active',NULL,NULL,'2026-12-02 08:35:00','2026-12-02 20:16:09'),(114,6,133,63,'6 Months Premium','2026-10-18','2027-04-16',6800.00,0.00,6800.00,'active',NULL,NULL,'2026-10-18 08:35:00','2026-12-02 20:16:09'),(115,6,134,64,'1 Year Elite','2026-08-04','2027-08-04',12000.00,0.00,12000.00,'active',NULL,NULL,'2026-08-04 08:35:00','2026-12-02 20:16:09'),(116,6,135,62,'3 Months Pro','2026-09-23','2026-12-22',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-09-23 08:35:00','2026-12-02 20:16:10'),(117,6,136,61,'1 Month Basic','2026-11-20','2026-12-20',1500.00,0.00,1500.00,'active',NULL,NULL,'2026-11-20 08:35:00','2026-12-02 20:16:11'),(118,6,137,62,'3 Months Pro','2026-10-23','2027-01-21',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-10-23 08:35:00','2026-12-02 20:16:11'),(119,6,138,64,'1 Year Elite','2026-11-22','2027-11-22',12000.00,0.00,12000.00,'active',NULL,NULL,'2026-11-22 08:35:00','2026-12-02 20:16:11');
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
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (77,10,97,116,22,'REC-2026-0001',5000.00,'upi','2026-09-05',NULL,NULL,NULL,'paid','2026-12-02 20:15:58','2026-12-02 20:15:58'),(78,10,98,117,22,'REC-2026-0002',8500.00,'cash','2026-06-09',NULL,NULL,NULL,'paid','2026-12-02 20:15:58','2026-12-02 20:15:58'),(79,10,99,118,22,'REC-2026-0003',2000.00,'bank_transfer','2026-11-08',NULL,NULL,NULL,'paid','2026-12-02 20:15:58','2026-12-02 20:15:58'),(80,10,100,119,22,'REC-2026-0004',2500.00,'upi','2026-09-12',NULL,NULL,NULL,'paid','2026-12-02 20:15:59','2026-12-02 20:15:59'),(81,10,101,120,22,'REC-2026-0005',8500.00,'cash','2026-06-16',NULL,NULL,NULL,'paid','2026-12-02 20:15:59','2026-12-02 20:15:59'),(82,10,102,121,22,'REC-2026-0006',15000.00,'card','2026-11-02',NULL,NULL,NULL,'paid','2026-12-02 20:16:00','2026-12-02 20:16:00'),(83,10,103,122,22,'REC-2026-0007',2000.00,'cash','2026-10-23',NULL,NULL,NULL,'paid','2026-12-02 20:16:00','2026-12-02 20:16:00'),(84,6,104,123,25,'REC-2026-87826',3800.00,'upi','2026-11-02','UPI57051600',NULL,'Enrolment fee payment','paid','2026-11-02 08:40:00','2026-12-02 20:16:05'),(85,6,105,124,25,'REC-2026-79974',12000.00,'card','2026-10-03','TXN17541614',NULL,'Enrolment fee payment','paid','2026-10-03 08:40:00','2026-12-02 20:16:05'),(86,6,106,125,25,'REC-2026-41058',1500.00,'cash','2026-11-04',NULL,NULL,'Enrolment fee payment','paid','2026-11-04 08:40:00','2026-12-02 20:16:06'),(87,6,107,126,25,'REC-2026-25872',3800.00,'upi','2026-09-08','UPI17335430',NULL,'Enrolment fee payment','paid','2026-09-08 08:40:00','2026-12-02 20:16:06'),(88,6,108,127,25,'REC-2026-68914',2000.00,'upi','2026-11-17','UPI47372103',NULL,'Enrolment fee payment','paid','2026-11-17 08:40:00','2026-12-02 20:16:06'),(89,6,109,128,25,'REC-2026-99298',1800.00,'cash','2026-11-22',NULL,NULL,'Enrolment fee payment','paid','2026-11-22 08:40:00','2026-12-02 20:16:07'),(90,6,110,129,25,'REC-2026-19592',1500.00,'cash','2026-10-25',NULL,NULL,'Enrolment fee payment','paid','2026-10-25 08:40:00','2026-12-02 20:16:07'),(91,6,111,130,25,'REC-2026-74934',3800.00,'bank_transfer','2026-08-09',NULL,NULL,'Enrolment fee payment','paid','2026-08-09 08:40:00','2026-12-02 20:16:08'),(92,6,112,131,25,'REC-2026-49458',3800.00,'upi','2026-12-02','UPI62505889',NULL,'Enrolment fee payment','paid','2026-12-02 08:40:00','2026-12-02 20:16:08'),(93,6,113,132,25,'REC-2026-59968',1500.00,'cash','2026-12-02',NULL,NULL,'Enrolment fee payment','paid','2026-12-02 08:40:00','2026-12-02 20:16:09'),(94,6,114,133,25,'REC-2026-41314',6800.00,'bank_transfer','2026-10-18',NULL,NULL,'Enrolment fee payment','paid','2026-10-18 08:40:00','2026-12-02 20:16:09'),(95,6,115,134,25,'REC-2026-54952',12000.00,'card','2026-08-04','TXN68760956',NULL,'Enrolment fee payment','paid','2026-08-04 08:40:00','2026-12-02 20:16:10'),(96,6,116,135,25,'REC-2026-17654',3800.00,'upi','2026-09-23','UPI28726379',NULL,'Enrolment fee payment','paid','2026-09-23 08:40:00','2026-12-02 20:16:10'),(97,6,117,136,25,'REC-2026-33352',1500.00,'cash','2026-11-20',NULL,NULL,'Enrolment fee payment','paid','2026-11-20 08:40:00','2026-12-02 20:16:11'),(98,6,118,137,25,'REC-2026-98838',3800.00,'upi','2026-10-23','UPI11413956',NULL,'Enrolment fee payment','paid','2026-10-23 08:40:00','2026-12-02 20:16:11'),(99,6,119,138,25,'REC-2026-76914',5000.00,'bank_transfer','2026-11-22',NULL,NULL,'Enrolment fee payment','paid','2026-11-22 08:40:00','2026-12-02 20:16:12');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schema_migrations`
--

LOCK TABLES `schema_migrations` WRITE;
/*!40000 ALTER TABLE `schema_migrations` DISABLE KEYS */;
INSERT INTO `schema_migrations` VALUES (3,'2026_11_30_000001','2026_11_30_000001_phase_10b_integrity_and_financial_prep','1c6f015f4a0f73812a0d5da325d68cc02f00f08945404b198ddffbda8abd1dbc',1,0,'2026-12-02 20:15:54'),(4,'2026_11_30_000002','2026_11_30_000002_phase_13_member_attendances','964fa8dae55147aeb76ec84237a6ab701f4bd24c431e98538527e29a9845c735',1,0,'2026-12-02 20:15:54');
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
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trainer_availabilities`
--

LOCK TABLES `trainer_availabilities` WRITE;
/*!40000 ALTER TABLE `trainer_availabilities` DISABLE KEYS */;
INSERT INTO `trainer_availabilities` VALUES (17,6,27,'recurring',1,NULL,'06:00:00','11:00:00',1,60,'Monday Morning Strength & Conditioning','2026-12-02 20:16:02',NULL),(18,6,27,'recurring',1,NULL,'17:00:00','21:00:00',1,60,'Monday Evening Personal Training','2026-12-02 20:16:03',NULL),(19,6,27,'recurring',3,NULL,'06:00:00','11:00:00',1,60,'Wednesday Morning Hypertrophy','2026-12-02 20:16:03',NULL),(20,6,27,'recurring',3,NULL,'17:00:00','21:00:00',1,60,'Wednesday Evening Cardio & Core','2026-12-02 20:16:03',NULL),(21,6,27,'recurring',5,NULL,'06:00:00','11:00:00',1,60,'Friday Morning Powerlifting','2026-12-02 20:16:03',NULL),(22,6,27,'recurring',6,NULL,'07:00:00','12:00:00',1,60,'Saturday Weekend Special Clinics','2026-12-02 20:16:03',NULL);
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
INSERT INTO `trainer_member_assignments` VALUES (11,6,27,123,'active',25,'Assigned by management upon enrolment','2026-11-02 09:00:00',NULL,'2026-12-02 20:16:05',NULL),(12,6,27,124,'active',25,'Assigned by management upon enrolment','2026-10-03 09:00:00',NULL,'2026-12-02 20:16:05',NULL),(13,6,27,127,'active',25,'Assigned by management upon enrolment','2026-11-17 09:00:00',NULL,'2026-12-02 20:16:07',NULL),(14,6,27,131,'active',25,'Assigned by management upon enrolment','2026-12-02 09:00:00',NULL,'2026-12-02 20:16:08',NULL),(15,6,27,134,'active',25,'Assigned by management upon enrolment','2026-08-04 09:00:00',NULL,'2026-12-02 20:16:10',NULL),(16,6,27,138,'active',25,'Assigned by management upon enrolment','2026-11-22 09:00:00',NULL,'2026-12-02 20:16:12',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_progress_records`
--

LOCK TABLES `training_progress_records` WRITE;
/*!40000 ALTER TABLE `training_progress_records` DISABLE KEYS */;
INSERT INTO `training_progress_records` VALUES (7,6,27,123,NULL,'2026-11-27','Bench Press 4x8 (60kg), Incline Dumbbell Press 3x10 (22kg each), Cable Flyes 3x12, Tricep Rope Pushdowns 4x12.','Solid form on presses. Recommend increasing protein intake by 20g and staying well hydrated during sessions.',74.50,16.2,'2026-12-02 20:16:05',NULL),(8,6,27,124,NULL,'2026-11-27','Bench Press 4x8 (60kg), Incline Dumbbell Press 3x10 (22kg each), Cable Flyes 3x12, Tricep Rope Pushdowns 4x12.','Solid form on presses. Recommend increasing protein intake by 20g and staying well hydrated during sessions.',74.50,16.2,'2026-12-02 20:16:05',NULL),(9,6,27,134,NULL,'2026-11-27','Bench Press 4x8 (60kg), Incline Dumbbell Press 3x10 (22kg each), Cable Flyes 3x12, Tricep Rope Pushdowns 4x12.','Solid form on presses. Recommend increasing protein intake by 20g and staying well hydrated during sessions.',74.50,16.2,'2026-12-02 20:16:10',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_sessions`
--

LOCK TABLES `training_sessions` WRITE;
/*!40000 ALTER TABLE `training_sessions` DISABLE KEYS */;
INSERT INTO `training_sessions` VALUES (13,6,27,123,'2026-12-03','07:00:00','08:00:00','scheduled','Upper Body Power & Core Stabilization',25,'2026-12-02 20:16:12',NULL),(14,6,27,123,'2026-12-06','07:00:00','08:00:00','scheduled','Squats, Deadlifts & Posterior Chain',25,'2026-12-02 20:16:12',NULL);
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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (22,'Admin User','owner@gymflow.test','$2y$10$NRF0tU1JDVnJ5uFHfaJWwuOr6XHgM.Jq6KnuC1xAklkL9NYn7rwT2','+91 98765 00001',NULL,0,'active',0,NULL,'2026-12-02 20:15:55','2026-12-02 20:15:55'),(23,'Kavitha Trainer','staff@gymflow.test','$2y$10$hHbcnru0tDvVhn6swRq2O.EcdM7Wgtl0kFvCKlN1NcFmYTuLRqsW.','+91 98765 00002',NULL,0,'active',0,NULL,'2026-12-02 20:15:56','2026-12-02 20:15:56'),(24,'Supreme Leader','supreme@gymflow.local','$2y$10$JTiwZ/Ysxg7gWykRKzIrW.mpBB.LRHS3gBzaQHQzgdGs6cE6fjGzS',NULL,NULL,1,'active',0,NULL,'2026-12-02 20:16:01','2026-12-02 20:16:01'),(25,'Bala','root@gmail.com','$2y$10$2iCU6DAbwPY4HC2YO0Yx8eVCelKg7NhLLPKCWJPOeuCri70/E72Bm',NULL,NULL,0,'active',0,NULL,'2026-12-02 20:16:01','2026-12-02 20:16:01'),(26,'Vignesh Frontdesk','staff@a2dgym.test','$2y$10$nHZpEo/QgilkuKtgcakJ5u4vJiH2nj9J16tSvxKSjEfa8e/JvVCBe','+91 98400 11223',NULL,0,'active',0,NULL,'2026-12-02 20:16:01','2026-12-02 20:16:01'),(27,'Coach Surya (Master Trainer)','trainer@a2dgym.test','$2y$10$OXSern8xQatepnKmiq18KO5nu3f4vr8GimqIGoMAMrZpbIy8l2lj.','+91 98401 23456',NULL,0,'active',0,NULL,'2026-12-02 20:16:02','2026-12-02 20:16:02'),(28,'Rohan Varma','member@a2dgym.test','$2y$10$ihFQBPyFAGA8M6x3mirQR.bXMqhl6yrJ25GI/vglZrlRQoimMc91G','+91 98402 34567',NULL,0,'active',0,NULL,'2026-12-02 20:16:02','2026-12-02 20:16:02');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'gym_flow_demo_build'
--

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

-- Dump completed on 2026-12-02 20:16:22
