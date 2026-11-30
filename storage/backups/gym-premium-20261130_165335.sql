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
  `action` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` int unsigned DEFAULT NULL,
  `details` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_audit_gym_action` (`gym_id`,`action`),
  KEY `idx_audit_created` (`created_at`),
  KEY `fk_audit_user` (`user_id`),
  CONSTRAINT `fk_audit_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=154 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,1,1,'payment.created','payment',8,'{\"amount\": 1000, \"method\": \"upi\", \"member_id\": 12, \"membership_id\": 10, \"receipt_number\": \"REC-2026-69077\"}',NULL,NULL,'2026-10-27 23:13:10'),(2,1,1,'payment.created','payment',9,'{\"amount\": 2000, \"method\": \"cash\", \"member_id\": 12, \"membership_id\": 10, \"receipt_number\": \"REC-2026-95859\"}',NULL,NULL,'2026-10-27 23:13:10'),(3,1,1,'payment.voided','payment',9,'{\"amount\": \"2000.00\", \"reason\": \"Customer payment cheque bounced during verification\", \"payment_id\": 9, \"receipt_number\": \"REC-2026-95859\"}',NULL,NULL,'2026-10-27 23:13:11'),(4,1,1,'staff.created','user',6,'{\"role\": \"staff\", \"email\": \"teststaff_4900@gymflow.test\"}',NULL,NULL,'2026-10-27 23:21:16'),(5,1,1,'payment.created','payment',10,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 16, \"membership_id\": 11, \"receipt_number\": \"REC-2026-55389\"}',NULL,NULL,'2026-10-27 23:24:15'),(6,1,1,'payment.created','payment',11,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 16, \"membership_id\": 11, \"receipt_number\": \"REC-2026-13431\"}',NULL,NULL,'2026-10-27 23:24:15'),(7,1,1,'payment.voided','payment',11,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 11, \"receipt_number\": \"REC-2026-13431\"}',NULL,NULL,'2026-10-27 23:24:15'),(8,1,1,'payment.created','payment',12,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 19, \"membership_id\": 14, \"receipt_number\": \"REC-2026-56675\"}',NULL,NULL,'2026-10-27 23:24:49'),(9,1,1,'payment.created','payment',13,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 19, \"membership_id\": 14, \"receipt_number\": \"REC-2026-16496\"}',NULL,NULL,'2026-10-27 23:24:49'),(10,1,1,'payment.voided','payment',13,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 13, \"receipt_number\": \"REC-2026-16496\"}',NULL,NULL,'2026-10-27 23:24:49'),(11,1,1,'payment.created','payment',14,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 22, \"membership_id\": 17, \"receipt_number\": \"REC-2026-36563\"}',NULL,NULL,'2026-10-27 23:25:10'),(12,1,1,'payment.created','payment',15,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 22, \"membership_id\": 17, \"receipt_number\": \"REC-2026-94190\"}',NULL,NULL,'2026-10-27 23:25:11'),(13,1,1,'payment.voided','payment',15,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 15, \"receipt_number\": \"REC-2026-94190\"}',NULL,NULL,'2026-10-27 23:25:11'),(14,1,1,'payment.created','payment',16,'{\"amount\": 1000, \"method\": \"upi\", \"member_id\": 26, \"membership_id\": 22, \"receipt_number\": \"REC-2026-98240\"}',NULL,NULL,'2026-10-27 23:25:24'),(15,1,1,'payment.created','payment',17,'{\"amount\": 2000, \"method\": \"cash\", \"member_id\": 26, \"membership_id\": 22, \"receipt_number\": \"REC-2026-38667\"}',NULL,NULL,'2026-10-27 23:25:24'),(16,1,1,'payment.voided','payment',17,'{\"amount\": \"2000.00\", \"reason\": \"Customer payment cheque bounced during verification\", \"payment_id\": 17, \"receipt_number\": \"REC-2026-38667\"}',NULL,NULL,'2026-10-27 23:25:24'),(17,1,1,'staff.created','user',8,'{\"role\": \"staff\", \"email\": \"teststaff_2692@gymflow.test\"}',NULL,NULL,'2026-10-27 23:25:25'),(18,1,1,'payment.created','payment',18,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 30, \"membership_id\": 23, \"receipt_number\": \"REC-2026-63292\"}',NULL,NULL,'2026-10-27 23:25:26'),(19,1,1,'payment.created','payment',19,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 30, \"membership_id\": 23, \"receipt_number\": \"REC-2026-79478\"}',NULL,NULL,'2026-10-27 23:25:26'),(20,1,1,'payment.voided','payment',19,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 19, \"receipt_number\": \"REC-2026-79478\"}',NULL,NULL,'2026-10-27 23:25:26'),(21,1,1,'payment.created','payment',20,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 33, \"membership_id\": 26, \"receipt_number\": \"REC-2026-87484\"}',NULL,NULL,'2026-10-27 23:33:11'),(22,1,1,'payment.created','payment',21,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 33, \"membership_id\": 26, \"receipt_number\": \"REC-2026-96526\"}',NULL,NULL,'2026-10-27 23:33:11'),(23,1,1,'payment.voided','payment',21,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 21, \"receipt_number\": \"REC-2026-96526\"}',NULL,NULL,'2026-10-27 23:33:12'),(24,1,1,'payment.created','payment',22,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 36, \"membership_id\": 29, \"receipt_number\": \"REC-2026-92519\"}',NULL,NULL,'2026-10-28 20:37:20'),(25,1,1,'payment.created','payment',23,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 36, \"membership_id\": 29, \"receipt_number\": \"REC-2026-66046\"}',NULL,NULL,'2026-10-28 20:37:20'),(26,1,1,'payment.voided','payment',23,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 23, \"receipt_number\": \"REC-2026-66046\"}',NULL,NULL,'2026-10-28 20:37:20'),(27,1,1,'payment.created','payment',24,'{\"amount\": 1000, \"method\": \"upi\", \"member_id\": 40, \"membership_id\": 34, \"receipt_number\": \"REC-2026-87091\"}',NULL,NULL,'2026-10-28 20:38:57'),(28,1,1,'payment.created','payment',25,'{\"amount\": 2000, \"method\": \"cash\", \"member_id\": 40, \"membership_id\": 34, \"receipt_number\": \"REC-2026-93799\"}',NULL,NULL,'2026-10-28 20:38:57'),(29,1,1,'payment.voided','payment',25,'{\"amount\": \"2000.00\", \"reason\": \"Customer payment cheque bounced during verification\", \"payment_id\": 25, \"receipt_number\": \"REC-2026-93799\"}',NULL,NULL,'2026-10-28 20:38:57'),(30,1,1,'staff.created','user',11,'{\"role\": \"staff\", \"email\": \"teststaff_7866@gymflow.test\"}',NULL,NULL,'2026-10-28 20:39:27'),(31,1,1,'payment.created','payment',26,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 44, \"membership_id\": 35, \"receipt_number\": \"REC-2026-83498\"}',NULL,NULL,'2026-10-28 20:40:36'),(32,1,1,'payment.created','payment',27,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 44, \"membership_id\": 35, \"receipt_number\": \"REC-2026-79072\"}',NULL,NULL,'2026-10-28 20:40:36'),(33,1,1,'payment.voided','payment',27,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 27, \"receipt_number\": \"REC-2026-79072\"}',NULL,NULL,'2026-10-28 20:40:36'),(34,1,1,'payment.created','payment',28,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 47, \"membership_id\": 38, \"receipt_number\": \"REC-2026-30553\"}',NULL,NULL,'2026-10-28 21:32:48'),(35,1,1,'payment.created','payment',29,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 47, \"membership_id\": 38, \"receipt_number\": \"REC-2026-55581\"}',NULL,NULL,'2026-10-28 21:32:49'),(36,1,1,'payment.voided','payment',29,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 29, \"receipt_number\": \"REC-2026-55581\"}',NULL,NULL,'2026-10-28 21:32:49'),(37,1,12,'supreme_leader_provisioned','user',12,'{\"name\": \"Supreme Leader\", \"email\": \"supreme@gymflow.local\", \"channel\": \"cli_provisioning\"}',NULL,NULL,'2026-10-28 21:42:32'),(38,1,1,'owner_provisioned','user',1,'{\"name\": \"Gold Owner\", \"email\": \"owner@gymflow.test\", \"gym_id\": 1, \"gym_name\": \"Gold Fitness Gym\"}',NULL,NULL,'2026-10-28 21:49:25'),(39,1,1,'payment.created','payment',30,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 50, \"membership_id\": 41, \"receipt_number\": \"REC-2026-33922\"}',NULL,NULL,'2026-10-28 22:07:11'),(40,1,1,'payment.created','payment',31,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 50, \"membership_id\": 41, \"receipt_number\": \"REC-2026-84297\"}',NULL,NULL,'2026-10-28 22:07:11'),(41,1,1,'payment.voided','payment',31,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 31, \"receipt_number\": \"REC-2026-84297\"}',NULL,NULL,'2026-10-28 22:07:11'),(42,1,1,'trainer_member_assigned','trainer_assignment',1,'{\"member_id\": 52, \"trainer_id\": 13, \"member_name\": \"Alice Athlete\", \"trainer_name\": \"Coach Test\"}',NULL,NULL,'2026-10-28 22:24:50'),(43,1,13,'training_session_scheduled','training_session',1,'{\"end\": \"11:00:00\", \"date\": \"2026-10-29\", \"start\": \"10:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-28 22:24:51'),(44,1,13,'training_session_scheduled','training_session',2,'{\"end\": \"12:00:00\", \"date\": \"2026-10-29\", \"start\": \"11:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-28 22:24:51'),(45,1,13,'training_session_status_updated','training_session',1,'{\"new_status\": \"completed\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-28 22:24:51'),(46,1,13,'training_session_status_updated','training_session',2,'{\"new_status\": \"no_show\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-28 22:24:51'),(47,1,13,'training_progress_recorded','training_progress',1,'{\"body_fat\": 16.8, \"member_id\": 52, \"weight_kg\": 75.4, \"record_date\": \"2026-10-28\"}',NULL,NULL,'2026-10-28 22:24:52'),(48,1,1,'trainer_member_unassigned','trainer_assignment',1,'{\"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-28 22:24:52'),(49,1,1,'payment.created','payment',32,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 55, \"membership_id\": 44, \"receipt_number\": \"REC-2026-99335\"}',NULL,NULL,'2026-10-28 22:25:20'),(50,1,1,'payment.created','payment',33,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 55, \"membership_id\": 44, \"receipt_number\": \"REC-2026-63226\"}',NULL,NULL,'2026-10-28 22:25:20'),(51,1,1,'payment.voided','payment',33,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 33, \"receipt_number\": \"REC-2026-63226\"}',NULL,NULL,'2026-10-28 22:25:20'),(52,1,NULL,'payment_request.submitted','payment_request',1,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"reference\": \"UPI-TEST-123456\", \"membership_id\": 47}',NULL,NULL,'2026-10-28 22:38:49'),(53,1,1,'payment.created','payment',34,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"membership_id\": 47, \"receipt_number\": \"REC-2026-35267\", \"payment_request_id\": 1}',NULL,NULL,'2026-10-28 22:38:49'),(54,1,1,'payment_request.approved','payment_request',1,'{\"amount\": 1500, \"payment_id\": 34, \"receipt_number\": \"REC-2026-35267\"}',NULL,NULL,'2026-10-28 22:38:49'),(55,1,NULL,'payment_request.submitted','payment_request',2,'{\"amount\": 500, \"method\": \"bank_transfer\", \"member_id\": 57, \"reference\": \"NEFT-FAKE-999\", \"membership_id\": 47}',NULL,NULL,'2026-10-28 22:38:49'),(56,1,1,'payment_request.rejected','payment_request',2,'{\"amount\": \"500.00\", \"reason\": \"UTR reference number not found in bank statement\", \"member_id\": 57}',NULL,NULL,'2026-10-28 22:38:49'),(57,1,1,'payment.voided','payment',34,'{\"amount\": \"1500.00\", \"reason\": \"Member cheque bounced or reversed\", \"payment_id\": 34, \"receipt_number\": \"REC-2026-35267\"}',NULL,NULL,'2026-10-28 22:38:50'),(58,1,1,'trainer_member_assigned','trainer_assignment',2,'{\"member_id\": 52, \"trainer_id\": 13, \"member_name\": \"Alice Athlete\", \"trainer_name\": \"Coach Test\"}',NULL,NULL,'2026-10-28 22:39:17'),(59,1,13,'training_session_scheduled','training_session',3,'{\"end\": \"11:00:00\", \"date\": \"2026-10-29\", \"start\": \"10:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-28 22:39:18'),(60,1,13,'training_session_scheduled','training_session',4,'{\"end\": \"12:00:00\", \"date\": \"2026-10-29\", \"start\": \"11:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-28 22:39:18'),(61,1,13,'training_session_status_updated','training_session',3,'{\"new_status\": \"completed\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-28 22:39:18'),(62,1,13,'training_session_status_updated','training_session',4,'{\"new_status\": \"no_show\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-28 22:39:18'),(63,1,13,'training_progress_recorded','training_progress',2,'{\"body_fat\": 16.8, \"member_id\": 52, \"weight_kg\": 75.4, \"record_date\": \"2026-10-28\"}',NULL,NULL,'2026-10-28 22:39:18'),(64,1,1,'trainer_member_unassigned','trainer_assignment',2,'{\"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-28 22:39:18'),(65,1,1,'payment.created','payment',35,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 60, \"membership_id\": 48, \"receipt_number\": \"REC-2026-47648\"}',NULL,NULL,'2026-10-28 22:39:28'),(66,1,1,'payment.created','payment',36,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 60, \"membership_id\": 48, \"receipt_number\": \"REC-2026-69956\"}',NULL,NULL,'2026-10-28 22:39:29'),(67,1,1,'payment.voided','payment',36,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 36, \"receipt_number\": \"REC-2026-69956\"}',NULL,NULL,'2026-10-28 22:39:29'),(68,1,12,'support_mode_entered','gym',1,'{\"reason\": \"Audited investigation of Phase E support workflows\"}',NULL,NULL,'2026-10-28 22:47:01'),(69,1,12,'support_mode_entered','gym',1,'{\"reason\": \"Audited investigation of Phase E support workflows\"}',NULL,NULL,'2026-10-28 22:48:23'),(70,1,12,'support_mode_entered','gym',1,'{\"reason\": \"Audited investigation of Phase E support workflows\"}',NULL,NULL,'2026-10-28 22:49:50'),(71,1,12,'support_mode_entered','gym',1,'{\"reason\": \"Audited investigation of Phase E support workflows\"}',NULL,NULL,'2026-10-28 22:50:46'),(72,1,1,'trainer_member_assigned','trainer_assignment',3,'{\"member_id\": 52, \"trainer_id\": 13, \"member_name\": \"Alice Athlete\", \"trainer_name\": \"Coach Test\"}',NULL,NULL,'2026-10-28 22:51:14'),(73,1,13,'training_session_scheduled','training_session',5,'{\"end\": \"11:00:00\", \"date\": \"2026-10-29\", \"start\": \"10:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-28 22:51:15'),(74,1,13,'training_session_scheduled','training_session',6,'{\"end\": \"12:00:00\", \"date\": \"2026-10-29\", \"start\": \"11:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-28 22:51:15'),(75,1,13,'training_session_status_updated','training_session',5,'{\"new_status\": \"completed\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-28 22:51:15'),(76,1,13,'training_session_status_updated','training_session',6,'{\"new_status\": \"no_show\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-28 22:51:15'),(77,1,13,'training_progress_recorded','training_progress',3,'{\"body_fat\": 16.8, \"member_id\": 52, \"weight_kg\": 75.4, \"record_date\": \"2026-10-28\"}',NULL,NULL,'2026-10-28 22:51:16'),(78,1,1,'trainer_member_unassigned','trainer_assignment',3,'{\"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-28 22:51:16'),(79,1,NULL,'payment_request.submitted','payment_request',3,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"reference\": \"UPI-TEST-123456\", \"membership_id\": 47}',NULL,NULL,'2026-10-28 22:51:25'),(80,1,1,'payment.created','payment',37,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"membership_id\": 47, \"receipt_number\": \"REC-2026-64629\", \"payment_request_id\": 3}',NULL,NULL,'2026-10-28 22:51:25'),(81,1,1,'payment_request.approved','payment_request',3,'{\"amount\": 1500, \"payment_id\": 37, \"receipt_number\": \"REC-2026-64629\"}',NULL,NULL,'2026-10-28 22:51:25'),(82,1,NULL,'payment_request.submitted','payment_request',4,'{\"amount\": 500, \"method\": \"bank_transfer\", \"member_id\": 57, \"reference\": \"NEFT-FAKE-999\", \"membership_id\": 47}',NULL,NULL,'2026-10-28 22:51:26'),(83,1,1,'payment_request.rejected','payment_request',4,'{\"amount\": \"500.00\", \"reason\": \"UTR reference number not found in bank statement\", \"member_id\": 57}',NULL,NULL,'2026-10-28 22:51:26'),(84,1,1,'payment.voided','payment',37,'{\"amount\": \"1500.00\", \"reason\": \"Member cheque bounced or reversed\", \"payment_id\": 37, \"receipt_number\": \"REC-2026-64629\"}',NULL,NULL,'2026-10-28 22:51:26'),(85,1,12,'support_mode_entered','gym',1,'{\"reason\": \"Audited investigation of Phase E support workflows\"}',NULL,NULL,'2026-10-28 22:51:40'),(86,1,1,'payment.created','payment',38,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 64, \"membership_id\": 51, \"receipt_number\": \"REC-2026-17059\"}',NULL,NULL,'2026-10-28 22:51:51'),(87,1,1,'payment.created','payment',39,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 64, \"membership_id\": 51, \"receipt_number\": \"REC-2026-93359\"}',NULL,NULL,'2026-10-28 22:51:51'),(88,1,1,'payment.voided','payment',39,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 39, \"receipt_number\": \"REC-2026-93359\"}',NULL,NULL,'2026-10-28 22:51:51'),(89,1,1,'payment.created','payment',40,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 67, \"membership_id\": 54, \"receipt_number\": \"REC-2026-48303\"}',NULL,NULL,'2026-10-31 10:09:17'),(90,1,1,'payment.created','payment',41,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 67, \"membership_id\": 54, \"receipt_number\": \"REC-2026-84868\"}',NULL,NULL,'2026-10-31 10:09:17'),(91,1,1,'payment.voided','payment',41,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 41, \"receipt_number\": \"REC-2026-84868\"}',NULL,NULL,'2026-10-31 10:09:18'),(92,1,1,'payment.created','payment',42,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 70, \"membership_id\": 57, \"receipt_number\": \"REC-2026-22090\"}',NULL,NULL,'2026-10-31 10:09:28'),(93,1,1,'payment.created','payment',43,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 70, \"membership_id\": 57, \"receipt_number\": \"REC-2026-54767\"}',NULL,NULL,'2026-10-31 10:09:28'),(94,1,1,'payment.voided','payment',43,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 43, \"receipt_number\": \"REC-2026-54767\"}',NULL,NULL,'2026-10-31 10:09:28'),(95,1,1,'payment.created','payment',44,'{\"amount\": 1000, \"method\": \"upi\", \"member_id\": 74, \"membership_id\": 62, \"receipt_number\": \"REC-2026-33962\"}',NULL,NULL,'2026-10-31 10:09:36'),(96,1,1,'payment.created','payment',45,'{\"amount\": 2000, \"method\": \"cash\", \"member_id\": 74, \"membership_id\": 62, \"receipt_number\": \"REC-2026-80603\"}',NULL,NULL,'2026-10-31 10:09:36'),(97,1,1,'payment.voided','payment',45,'{\"amount\": \"2000.00\", \"reason\": \"Customer payment cheque bounced during verification\", \"payment_id\": 45, \"receipt_number\": \"REC-2026-80603\"}',NULL,NULL,'2026-10-31 10:09:36'),(98,1,1,'staff.created','user',16,'{\"role\": \"staff\", \"email\": \"teststaff_9801@gymflow.test\"}',NULL,NULL,'2026-10-31 10:09:37'),(99,1,1,'trainer_member_assigned','trainer_assignment',4,'{\"member_id\": 52, \"trainer_id\": 13, \"member_name\": \"Alice Athlete\", \"trainer_name\": \"Coach Test\"}',NULL,NULL,'2026-10-31 10:09:40'),(100,1,13,'training_session_scheduled','training_session',7,'{\"end\": \"11:00:00\", \"date\": \"2026-11-01\", \"start\": \"10:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-31 10:09:41'),(101,1,13,'training_session_scheduled','training_session',8,'{\"end\": \"12:00:00\", \"date\": \"2026-11-01\", \"start\": \"11:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-31 10:09:41'),(102,1,13,'training_session_status_updated','training_session',7,'{\"new_status\": \"completed\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-31 10:09:42'),(103,1,13,'training_session_status_updated','training_session',8,'{\"new_status\": \"no_show\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-31 10:09:42'),(104,1,13,'training_progress_recorded','training_progress',4,'{\"body_fat\": 16.8, \"member_id\": 52, \"weight_kg\": 75.4, \"record_date\": \"2026-10-31\"}',NULL,NULL,'2026-10-31 10:09:42'),(105,1,1,'trainer_member_unassigned','trainer_assignment',4,'{\"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-31 10:09:42'),(106,1,NULL,'payment_request.submitted','payment_request',5,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"reference\": \"UPI-TEST-123456\", \"membership_id\": 47}',NULL,NULL,'2026-10-31 10:09:43'),(107,1,1,'payment.created','payment',46,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"membership_id\": 47, \"receipt_number\": \"REC-2026-75059\", \"payment_request_id\": 5}',NULL,NULL,'2026-10-31 10:09:43'),(108,1,1,'payment_request.approved','payment_request',5,'{\"amount\": 1500, \"payment_id\": 46, \"receipt_number\": \"REC-2026-75059\"}',NULL,NULL,'2026-10-31 10:09:43'),(109,1,NULL,'payment_request.submitted','payment_request',6,'{\"amount\": 500, \"method\": \"bank_transfer\", \"member_id\": 57, \"reference\": \"NEFT-FAKE-999\", \"membership_id\": 47}',NULL,NULL,'2026-10-31 10:09:43'),(110,1,1,'payment_request.rejected','payment_request',6,'{\"amount\": \"500.00\", \"reason\": \"UTR reference number not found in bank statement\", \"member_id\": 57}',NULL,NULL,'2026-10-31 10:09:43'),(111,1,1,'payment.voided','payment',46,'{\"amount\": \"1500.00\", \"reason\": \"Member cheque bounced or reversed\", \"payment_id\": 46, \"receipt_number\": \"REC-2026-75059\"}',NULL,NULL,'2026-10-31 10:09:43'),(112,1,12,'support_mode_entered','gym',1,'{\"reason\": \"Audited investigation of Phase E support workflows\"}',NULL,NULL,'2026-10-31 10:09:44'),(113,1,1,'payment.created','payment',47,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 79, \"membership_id\": 63, \"receipt_number\": \"REC-2026-18494\"}',NULL,NULL,'2026-10-31 10:14:04'),(114,1,1,'payment.created','payment',48,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 79, \"membership_id\": 63, \"receipt_number\": \"REC-2026-71833\"}',NULL,NULL,'2026-10-31 10:14:04'),(115,1,1,'payment.voided','payment',48,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 48, \"receipt_number\": \"REC-2026-71833\"}',NULL,NULL,'2026-10-31 10:14:04'),(116,1,12,'support_mode_entered','gym',1,'{\"reason\": \"Audited investigation of Phase E support workflows\"}',NULL,NULL,'2026-10-31 10:14:15'),(117,1,NULL,'payment_request.submitted','payment_request',7,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"reference\": \"UPI-TEST-123456\", \"membership_id\": 47}',NULL,NULL,'2026-10-31 10:14:22'),(118,1,1,'payment.created','payment',49,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"membership_id\": 47, \"receipt_number\": \"REC-2026-70759\", \"payment_request_id\": 7}',NULL,NULL,'2026-10-31 10:14:22'),(119,1,1,'payment_request.approved','payment_request',7,'{\"amount\": 1500, \"payment_id\": 49, \"receipt_number\": \"REC-2026-70759\"}',NULL,NULL,'2026-10-31 10:14:22'),(120,1,NULL,'payment_request.submitted','payment_request',8,'{\"amount\": 500, \"method\": \"bank_transfer\", \"member_id\": 57, \"reference\": \"NEFT-FAKE-999\", \"membership_id\": 47}',NULL,NULL,'2026-10-31 10:14:22'),(121,1,1,'payment_request.rejected','payment_request',8,'{\"amount\": \"500.00\", \"reason\": \"UTR reference number not found in bank statement\", \"member_id\": 57}',NULL,NULL,'2026-10-31 10:14:23'),(122,1,1,'payment.voided','payment',49,'{\"amount\": \"1500.00\", \"reason\": \"Member cheque bounced or reversed\", \"payment_id\": 49, \"receipt_number\": \"REC-2026-70759\"}',NULL,NULL,'2026-10-31 10:14:23'),(123,1,1,'payment.created','payment',50,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 83, \"membership_id\": 66, \"receipt_number\": \"REC-2026-25775\"}',NULL,NULL,'2026-10-31 10:15:33'),(124,1,1,'payment.created','payment',51,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 83, \"membership_id\": 66, \"receipt_number\": \"REC-2026-22896\"}',NULL,NULL,'2026-10-31 10:15:34'),(125,1,1,'payment.voided','payment',51,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 51, \"receipt_number\": \"REC-2026-22896\"}',NULL,NULL,'2026-10-31 10:15:34'),(126,1,1,'payment.created','payment',52,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 86, \"membership_id\": 69, \"receipt_number\": \"REC-2026-35252\"}',NULL,NULL,'2026-10-31 13:24:59'),(127,1,1,'payment.created','payment',53,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 86, \"membership_id\": 69, \"receipt_number\": \"REC-2026-71906\"}',NULL,NULL,'2026-10-31 13:24:59'),(128,1,1,'payment.voided','payment',53,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 53, \"receipt_number\": \"REC-2026-71906\"}',NULL,NULL,'2026-10-31 13:24:59'),(129,1,1,'payment.created','payment',54,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 89, \"membership_id\": 72, \"receipt_number\": \"REC-2026-19457\"}',NULL,NULL,'2026-10-31 13:25:10'),(130,1,1,'payment.created','payment',55,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 89, \"membership_id\": 72, \"receipt_number\": \"REC-2026-60709\"}',NULL,NULL,'2026-10-31 13:25:10'),(131,1,1,'payment.voided','payment',55,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 55, \"receipt_number\": \"REC-2026-60709\"}',NULL,NULL,'2026-10-31 13:25:10'),(132,1,1,'payment.created','payment',56,'{\"amount\": 1000, \"method\": \"upi\", \"member_id\": 93, \"membership_id\": 77, \"receipt_number\": \"REC-2026-78027\"}',NULL,NULL,'2026-10-31 13:25:17'),(133,1,1,'payment.created','payment',57,'{\"amount\": 2000, \"method\": \"cash\", \"member_id\": 93, \"membership_id\": 77, \"receipt_number\": \"REC-2026-49229\"}',NULL,NULL,'2026-10-31 13:25:17'),(134,1,1,'payment.voided','payment',57,'{\"amount\": \"2000.00\", \"reason\": \"Customer payment cheque bounced during verification\", \"payment_id\": 57, \"receipt_number\": \"REC-2026-49229\"}',NULL,NULL,'2026-10-31 13:25:17'),(135,1,1,'staff.created','user',18,'{\"role\": \"staff\", \"email\": \"teststaff_2243@gymflow.test\"}',NULL,NULL,'2026-10-31 13:25:18'),(136,1,1,'trainer_member_assigned','trainer_assignment',5,'{\"member_id\": 52, \"trainer_id\": 13, \"member_name\": \"Alice Athlete\", \"trainer_name\": \"Coach Test\"}',NULL,NULL,'2026-10-31 13:25:20'),(137,1,13,'training_session_scheduled','training_session',9,'{\"end\": \"11:00:00\", \"date\": \"2026-11-01\", \"start\": \"10:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-31 13:25:20'),(138,1,13,'training_session_scheduled','training_session',10,'{\"end\": \"12:00:00\", \"date\": \"2026-11-01\", \"start\": \"11:00:00\", \"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-31 13:25:21'),(139,1,13,'training_session_status_updated','training_session',9,'{\"new_status\": \"completed\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-31 13:25:21'),(140,1,13,'training_session_status_updated','training_session',10,'{\"new_status\": \"no_show\", \"old_status\": \"scheduled\"}',NULL,NULL,'2026-10-31 13:25:21'),(141,1,13,'training_progress_recorded','training_progress',5,'{\"body_fat\": 16.8, \"member_id\": 52, \"weight_kg\": 75.4, \"record_date\": \"2026-10-31\"}',NULL,NULL,'2026-10-31 13:25:21'),(142,1,1,'trainer_member_unassigned','trainer_assignment',5,'{\"member_id\": 52, \"trainer_id\": 13}',NULL,NULL,'2026-10-31 13:25:21'),(143,1,NULL,'payment_request.submitted','payment_request',9,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"reference\": \"UPI-TEST-123456\", \"membership_id\": 47}',NULL,NULL,'2026-10-31 13:25:22'),(144,1,1,'payment.created','payment',58,'{\"amount\": 1500, \"method\": \"upi\", \"member_id\": 57, \"membership_id\": 47, \"receipt_number\": \"REC-2026-29033\", \"payment_request_id\": 9}',NULL,NULL,'2026-10-31 13:25:22'),(145,1,1,'payment_request.approved','payment_request',9,'{\"amount\": 1500, \"payment_id\": 58, \"receipt_number\": \"REC-2026-29033\"}',NULL,NULL,'2026-10-31 13:25:22'),(146,1,NULL,'payment_request.submitted','payment_request',10,'{\"amount\": 500, \"method\": \"bank_transfer\", \"member_id\": 57, \"reference\": \"NEFT-FAKE-999\", \"membership_id\": 47}',NULL,NULL,'2026-10-31 13:25:22'),(147,1,1,'payment_request.rejected','payment_request',10,'{\"amount\": \"500.00\", \"reason\": \"UTR reference number not found in bank statement\", \"member_id\": 57}',NULL,NULL,'2026-10-31 13:25:22'),(148,1,1,'payment.voided','payment',58,'{\"amount\": \"1500.00\", \"reason\": \"Member cheque bounced or reversed\", \"payment_id\": 58, \"receipt_number\": \"REC-2026-29033\"}',NULL,NULL,'2026-10-31 13:25:23'),(149,1,12,'support_mode_entered','gym',1,'{\"reason\": \"Audited investigation of Phase E support workflows\"}',NULL,NULL,'2026-10-31 13:25:23'),(150,1,1,'payment.created','payment',75,'{\"amount\": 1500, \"method\": \"card\", \"member_id\": 114, \"membership_id\": 94, \"receipt_number\": \"REC-2026-85156\"}',NULL,NULL,'2026-10-31 13:37:38'),(151,1,1,'payment.created','payment',76,'{\"amount\": 3500, \"method\": \"cash\", \"member_id\": 114, \"membership_id\": 94, \"receipt_number\": \"REC-2026-60446\"}',NULL,NULL,'2026-10-31 13:37:38'),(152,1,1,'payment.voided','payment',76,'{\"amount\": \"3500.00\", \"reason\": \"Audited reversal test\", \"payment_id\": 76, \"receipt_number\": \"REC-2026-60446\"}',NULL,NULL,'2026-10-31 13:37:38'),(153,1,12,'support_mode_entered','gym',1,'{\"reason\": \"Audited investigation of Phase E support workflows\"}',NULL,NULL,'2026-10-31 13:37:46');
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
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_gym_setting` (`gym_id`,`setting_key`),
  CONSTRAINT `fk_settings_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gym_settings`
--

LOCK TABLES `gym_settings` WRITE;
/*!40000 ALTER TABLE `gym_settings` DISABLE KEYS */;
INSERT INTO `gym_settings` VALUES (1,1,'expiry_warning_days','7','2026-10-27 22:50:56','2026-10-27 22:50:56'),(2,1,'currency_symbol','₹','2026-10-27 22:50:56','2026-10-27 22:50:56'),(3,1,'currency_code','INR','2026-10-27 22:50:56','2026-10-27 22:50:56'),(4,1,'whatsapp_reminder_template','Hi {name}, your membership at {gym_name} expires on {expiry_date}. Please renew to continue your workout streak!','2026-10-27 22:50:56','2026-10-27 22:50:56'),(5,6,'expiry_warning_days','7','2026-10-28 20:29:24','2026-10-28 20:29:24'),(6,6,'currency_symbol','₹','2026-10-28 20:29:24','2026-10-28 20:29:24'),(9,6,'currency_code','INR','2026-10-31 13:35:52','2026-10-31 13:35:52'),(10,6,'whatsapp_reminder_template','Hi {name}, your membership at A2D gym expires on {expiry_date}. Please renew to maintain your workout streak!','2026-10-31 13:35:52','2026-10-31 13:35:52');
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
  `role` enum('owner','staff','trainer','member') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_gym_user` (`gym_id`,`user_id`),
  KEY `fk_gym_users_user` (`user_id`),
  CONSTRAINT `fk_gym_users_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_gym_users_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gym_users`
--

LOCK TABLES `gym_users` WRITE;
/*!40000 ALTER TABLE `gym_users` DISABLE KEYS */;
INSERT INTO `gym_users` VALUES (1,1,1,'owner',1,'2026-10-27 22:50:53','2026-10-31 13:37:47'),(2,1,2,'staff',1,'2026-10-27 22:50:53','2026-10-27 22:50:53'),(6,1,6,'staff',1,'2026-10-27 23:21:16','2026-10-27 23:21:16'),(8,1,8,'staff',1,'2026-10-27 23:25:25','2026-10-27 23:25:25'),(9,6,9,'owner',1,'2026-10-28 20:29:24','2026-10-28 20:29:24'),(11,1,11,'staff',1,'2026-10-28 20:39:26','2026-10-28 20:39:26'),(12,1,13,'trainer',1,'2026-10-28 22:22:05','2026-10-28 22:22:05'),(13,1,14,'member',1,'2026-10-28 22:38:07','2026-10-28 22:38:07'),(15,1,16,'staff',1,'2026-10-31 10:09:37','2026-10-31 10:09:37'),(17,1,18,'staff',1,'2026-10-31 13:25:18','2026-10-31 13:25:18'),(18,6,19,'staff',1,'2026-10-31 13:34:55','2026-10-31 13:34:55'),(19,6,20,'trainer',1,'2026-10-31 13:34:56','2026-10-31 13:34:56'),(20,6,21,'member',1,'2026-10-31 13:34:56','2026-10-31 13:34:56');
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
  `slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `currency_symbol` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT '₹',
  `currency_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'INR',
  `timezone` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT 'Asia/Kolkata',
  `status` enum('active','inactive','suspended') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_gyms_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gyms`
--

LOCK TABLES `gyms` WRITE;
/*!40000 ALTER TABLE `gyms` DISABLE KEYS */;
INSERT INTO `gyms` VALUES (1,'gold-fitness-gym','Gold Fitness Gym','+91 98765 43210','contact@goldfitness.test','100 Feet Road, Indiranagar, Bengaluru','₹','INR','Asia/Kolkata','active','2026-10-27 22:50:52','2026-10-31 13:25:19'),(2,'iron','Iron Gym Branch 2','9876543211','iron@gym.test',NULL,'₹','INR','Asia/Kolkata','active','2026-10-27 23:04:44','2026-10-27 23:04:44'),(6,'a2d-gym-cb23','A2D gym','9677804820','root@gmail.com',NULL,'₹','INR','Asia/Kolkata','active','2026-10-28 20:29:22','2026-10-28 20:29:22');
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
  `original_filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stored_filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_rows` int unsigned DEFAULT '0',
  `imported_rows` int unsigned DEFAULT '0',
  `failed_rows` int unsigned DEFAULT '0',
  `error_summary` json DEFAULT NULL,
  `status` enum('pending','previewed','completed','failed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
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
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `payment_method` enum('cash','upi','bank_transfer','other') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'upi',
  `payment_date` date NOT NULL,
  `reference_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reviewed_by_user_id` int unsigned DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `rejection_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `member_payment_requests`
--

LOCK TABLES `member_payment_requests` WRITE;
/*!40000 ALTER TABLE `member_payment_requests` DISABLE KEYS */;
INSERT INTO `member_payment_requests` VALUES (9,1,57,47,1500.00,'upi','2026-10-31','UPI-TEST-123456','GooglePay payment submitted for verification','approved',1,'2026-10-31 13:25:22',NULL,58,'2026-10-31 13:25:22','2026-10-31 13:25:22'),(10,1,57,47,500.00,'bank_transfer','2026-10-31','NEFT-FAKE-999','Attempting fake transaction','rejected',1,'2026-10-31 13:25:22','UTR reference number not found in bank statement',NULL,'2026-10-31 13:25:22','2026-10-31 13:25:22'),(11,6,97,78,1500.00,'upi','2026-10-31','UPI83189479','Pre-payment submitted via Google Pay for upcoming extension.','pending',NULL,NULL,NULL,NULL,'2026-10-31 13:35:52',NULL);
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
  `member_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `emergency_contact_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `emergency_contact_phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=116 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `members`
--

LOCK TABLES `members` WRITE;
/*!40000 ALTER TABLE `members` DISABLE KEYS */;
INSERT INTO `members` VALUES (1,1,NULL,'GF-2026-0001','Rajesh','Kumar','9845112233','rajesh.kumar@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 22:50:54','2026-10-27 22:50:54'),(2,1,NULL,'GF-2026-0002','Priya','Sharma','9845223344','priya.sharma@example.com','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 22:50:54','2026-10-27 22:50:54'),(3,1,NULL,'GF-2026-0003','Arjun','Mehta','9845334455','arjun.mehta@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 22:50:54','2026-10-27 22:50:54'),(4,1,NULL,'GF-2026-0004','Sneha','Patel','9845445566','sneha.patel@example.com','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 22:50:55','2026-10-27 22:50:55'),(5,1,NULL,'GF-2026-0005','Vikram','Singh','9845556677','vikram.singh@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 22:50:55','2026-10-27 22:50:55'),(6,1,NULL,'GF-2026-0006','Ananya','Rao','9845667788','ananya.rao@example.com','female',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 22:50:55','2026-10-27 22:50:55'),(7,1,NULL,'GF-2026-0007','Karthik','Subramanian','9845778899','karthik.sub@example.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 22:50:56','2026-10-27 22:50:56'),(8,1,NULL,'TEST-89975','Vikram','Sharma','9988776655','vikram@test.com','male',NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:04:45','2026-10-27 23:04:45'),(9,1,NULL,'TEST-49910','Vikram Updated','Sharma','9988776655','vikram.updated@test.com','male','1995-05-15','42 Test Street, Mumbai','Anil Sharma','9988776600',NULL,'Testing note',0,'2026-10-27 23:05:25','2026-10-27 23:05:26'),(10,1,NULL,'TEST-80534','Vikram Updated','Sharma','9988776655','vikram.updated@test.com','male','1995-05-15','42 Test Street, Mumbai','Anil Sharma','9988776600',NULL,'Testing note',0,'2026-10-27 23:06:03','2026-10-27 23:06:03'),(11,1,NULL,'MEM-4473','Kavita','Patel','9876543210',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:09:33','2026-10-27 23:09:33'),(12,1,NULL,'BILL-6138','Arjun','Kapoor','9876500001',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:13:10','2026-10-27 23:13:10'),(13,1,NULL,'GF-2026-0008','TestBatchUser1','Singh','9988112233','batch1@test.com','male','1992-04-10','Street 1','Contact 1','9988000001',NULL,'CSV Import test',0,'2026-10-27 23:17:04','2026-10-27 23:17:04'),(14,1,NULL,'GF-2026-0009','TestBatchUser2','Kaur','9988112244','batch2@test.com','female','1995-09-12','Street 2','Contact 2','9988000002',NULL,'CSV Import test',0,'2026-10-27 23:17:04','2026-10-27 23:17:04'),(15,1,NULL,'ISOL-8303','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:24:14','2026-10-27 23:24:14'),(16,1,NULL,'FIN-4905','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:24:15','2026-10-27 23:24:15'),(17,1,NULL,'CHAIN-8624','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:24:15','2026-10-27 23:24:15'),(18,1,NULL,'ISOL-6433','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:24:48','2026-10-27 23:24:48'),(19,1,NULL,'FIN-3705','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:24:48','2026-10-27 23:24:48'),(20,1,NULL,'CHAIN-3022','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:24:49','2026-10-27 23:24:49'),(21,1,NULL,'ISOL-5413','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:25:10','2026-10-27 23:25:10'),(22,1,NULL,'FIN-7945','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:25:10','2026-10-27 23:25:10'),(23,1,NULL,'CHAIN-1099','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:25:11','2026-10-27 23:25:11'),(24,1,NULL,'TEST-92156','Vikram Updated','Sharma','9988776655','vikram.updated@test.com','male','1995-05-15','42 Test Street, Mumbai','Anil Sharma','9988776600',NULL,'Testing note',0,'2026-10-27 23:25:22','2026-10-27 23:25:22'),(25,1,NULL,'MEM-6084','Kavita','Patel','9876543210',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:25:23','2026-10-27 23:25:23'),(26,1,NULL,'BILL-3547','Arjun','Kapoor','9876500001',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:25:23','2026-10-27 23:25:23'),(27,1,NULL,'GF-2026-0010','TestBatchUser1','Singh','9988112233','batch1@test.com','male','1992-04-10','Street 1','Contact 1','9988000001',NULL,'CSV Import test',0,'2026-10-27 23:25:24','2026-10-27 23:25:24'),(28,1,NULL,'GF-2026-0011','TestBatchUser2','Kaur','9988112244','batch2@test.com','female','1995-09-12','Street 2','Contact 2','9988000002',NULL,'CSV Import test',0,'2026-10-27 23:25:24','2026-10-27 23:25:24'),(29,1,NULL,'ISOL-5694','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:25:26','2026-10-27 23:25:26'),(30,1,NULL,'FIN-2570','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:25:26','2026-10-27 23:25:26'),(31,1,NULL,'CHAIN-5396','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:25:27','2026-10-27 23:25:27'),(32,1,NULL,'ISOL-2633','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:33:10','2026-10-27 23:33:10'),(33,1,NULL,'FIN-9213','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:33:11','2026-10-27 23:33:11'),(34,1,NULL,'CHAIN-9504','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-27 23:33:12','2026-10-27 23:33:12'),(35,1,NULL,'ISOL-6248','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 20:37:19','2026-10-28 20:37:19'),(36,1,NULL,'FIN-3570','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 20:37:19','2026-10-28 20:37:19'),(37,1,NULL,'CHAIN-3837','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 20:37:20','2026-10-28 20:37:20'),(38,1,NULL,'TEST-93795','Vikram Updated','Sharma','9988776655','vikram.updated@test.com','male','1995-05-15','42 Test Street, Mumbai','Anil Sharma','9988776600',NULL,'Testing note',0,'2026-10-28 20:38:36','2026-10-28 20:38:37'),(39,1,NULL,'MEM-5691','Kavita','Patel','9876543210',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 20:38:46','2026-10-28 20:38:46'),(40,1,NULL,'BILL-9183','Arjun','Kapoor','9876500001',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 20:38:56','2026-10-28 20:38:56'),(41,1,NULL,'GF-2026-0012','TestBatchUser1','Singh','9988112233','batch1@test.com','male','1992-04-10','Street 1','Contact 1','9988000001',NULL,'CSV Import test',0,'2026-10-28 20:39:12','2026-10-28 20:39:12'),(42,1,NULL,'GF-2026-0013','TestBatchUser2','Kaur','9988112244','batch2@test.com','female','1995-09-12','Street 2','Contact 2','9988000002',NULL,'CSV Import test',0,'2026-10-28 20:39:12','2026-10-28 20:39:12'),(43,1,NULL,'ISOL-3508','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 20:40:35','2026-10-28 20:40:35'),(44,1,NULL,'FIN-2502','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 20:40:36','2026-10-28 20:40:36'),(45,1,NULL,'CHAIN-9544','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 20:40:37','2026-10-28 20:40:37'),(46,1,NULL,'ISOL-2004','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 21:32:47','2026-10-28 21:32:47'),(47,1,NULL,'FIN-7417','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 21:32:48','2026-10-28 21:32:48'),(48,1,NULL,'CHAIN-4405','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 21:32:49','2026-10-28 21:32:49'),(49,1,NULL,'ISOL-6491','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:07:11','2026-10-28 22:07:11'),(50,1,NULL,'FIN-5164','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:07:11','2026-10-28 22:07:11'),(51,1,NULL,'CHAIN-9223','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:07:12','2026-10-28 22:07:12'),(52,1,NULL,'TR-MEMBER-A','Alice','Athlete','9876500001',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:24:50','2026-10-28 22:24:50'),(53,1,NULL,'TR-MEMBER-B','Bob','Bodybuilder','9876500002',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:24:50','2026-10-28 22:24:50'),(54,1,NULL,'ISOL-7591','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:25:19','2026-10-28 22:25:19'),(55,1,NULL,'FIN-5512','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:25:20','2026-10-28 22:25:20'),(56,1,NULL,'CHAIN-3368','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:25:20','2026-10-28 22:25:20'),(57,1,14,'TEST-PORTAL-01','Portal','Tester','9876543210','member.test.portal@gymflow.local',NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:38:07','2026-10-28 22:38:07'),(59,1,NULL,'ISOL-7331','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:39:28','2026-10-28 22:39:28'),(60,1,NULL,'FIN-5463','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:39:28','2026-10-28 22:39:28'),(61,1,NULL,'CHAIN-6716','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:39:29','2026-10-28 22:39:29'),(63,1,NULL,'ISOL-5357','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:51:50','2026-10-28 22:51:50'),(64,1,NULL,'FIN-7598','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:51:50','2026-10-28 22:51:50'),(65,1,NULL,'CHAIN-9177','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-28 22:51:51','2026-10-28 22:51:51'),(66,1,NULL,'ISOL-7134','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:09:16','2026-10-31 10:09:16'),(67,1,NULL,'FIN-8851','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:09:16','2026-10-31 10:09:16'),(68,1,NULL,'CHAIN-8335','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:09:18','2026-10-31 10:09:18'),(69,1,NULL,'ISOL-2750','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:09:27','2026-10-31 10:09:27'),(70,1,NULL,'FIN-9582','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:09:28','2026-10-31 10:09:28'),(71,1,NULL,'CHAIN-8285','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:09:29','2026-10-31 10:09:29'),(72,1,NULL,'TEST-20234','Vikram Updated','Sharma','9988776655','vikram.updated@test.com','male','1995-05-15','42 Test Street, Mumbai','Anil Sharma','9988776600',NULL,'Testing note',0,'2026-10-31 10:09:33','2026-10-31 10:09:34'),(73,1,NULL,'MEM-3577','Kavita','Patel','9876543210',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:09:35','2026-10-31 10:09:35'),(74,1,NULL,'BILL-4463','Arjun','Kapoor','9876500001',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:09:35','2026-10-31 10:09:35'),(75,1,NULL,'GF-2026-0014','TestBatchUser1','Singh','9988112233','batch1@test.com','male','1992-04-10','Street 1','Contact 1','9988000001',NULL,'CSV Import test',0,'2026-10-31 10:09:37','2026-10-31 10:09:37'),(76,1,NULL,'GF-2026-0015','TestBatchUser2','Kaur','9988112244','batch2@test.com','female','1995-09-12','Street 2','Contact 2','9988000002',NULL,'CSV Import test',0,'2026-10-31 10:09:37','2026-10-31 10:09:37'),(78,1,NULL,'ISOL-3799','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:14:03','2026-10-31 10:14:03'),(79,1,NULL,'FIN-7793','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:14:04','2026-10-31 10:14:04'),(80,1,NULL,'CHAIN-1227','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:14:05','2026-10-31 10:14:05'),(82,1,NULL,'ISOL-4209','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:15:32','2026-10-31 10:15:32'),(83,1,NULL,'FIN-8090','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:15:33','2026-10-31 10:15:33'),(84,1,NULL,'CHAIN-8070','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 10:15:34','2026-10-31 10:15:34'),(85,1,NULL,'ISOL-9043','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:24:58','2026-10-31 13:24:58'),(86,1,NULL,'FIN-2509','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:24:59','2026-10-31 13:24:59'),(87,1,NULL,'CHAIN-7561','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:24:59','2026-10-31 13:24:59'),(88,1,NULL,'ISOL-5940','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:25:08','2026-10-31 13:25:08'),(89,1,NULL,'FIN-1445','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:25:10','2026-10-31 13:25:10'),(90,1,NULL,'CHAIN-4825','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:25:11','2026-10-31 13:25:11'),(91,1,NULL,'TEST-19615','Vikram Updated','Sharma','9988776655','vikram.updated@test.com','male','1995-05-15','42 Test Street, Mumbai','Anil Sharma','9988776600',NULL,'Testing note',0,'2026-10-31 13:25:15','2026-10-31 13:25:16'),(92,1,NULL,'MEM-3601','Kavita','Patel','9876543210',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:25:16','2026-10-31 13:25:16'),(93,1,NULL,'BILL-1082','Arjun','Kapoor','9876500001',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:25:17','2026-10-31 13:25:17'),(94,1,NULL,'GF-2026-0016','TestBatchUser1','Singh','9988112233','batch1@test.com','male','1992-04-10','Street 1','Contact 1','9988000001',NULL,'CSV Import test',0,'2026-10-31 13:25:18','2026-10-31 13:25:18'),(95,1,NULL,'GF-2026-0017','TestBatchUser2','Kaur','9988112244','batch2@test.com','female','1995-09-12','Street 2','Contact 2','9988000002',NULL,'CSV Import test',0,'2026-10-31 13:25:18','2026-10-31 13:25:18'),(97,6,21,'A2D-2026-0001','Rohan','Varma','9840234567','member@a2dgym.test','male',NULL,NULL,NULL,NULL,NULL,'Dedicated morning trainee, focus on functional hypertrophy.',0,'2026-10-01 08:30:00','2026-10-31 13:34:57'),(98,6,NULL,'A2D-2026-0002','Aishwarya','Natarajan','9840345678','aishwarya.nat@example.com','female',NULL,NULL,NULL,NULL,NULL,'Crossfit enthusiast and marathon runner.',0,'2026-09-01 08:30:00','2026-10-31 13:35:19'),(99,6,NULL,'A2D-2026-0003','Dinesh','Karthikeyan','9840456789','dinesh.k@example.com','male',NULL,NULL,NULL,NULL,NULL,'Interested in upgrading to 3 Months Pro on renewal.',0,'2026-10-03 08:30:00','2026-10-31 13:35:45'),(100,6,NULL,'A2D-2026-0004','Kavitha','Ramesh','9840567890','kavitha.ramesh@example.com','female',NULL,NULL,NULL,NULL,NULL,'Prefers evening strength workouts.',0,'2026-08-07 08:30:00','2026-10-31 13:35:46'),(101,6,NULL,'A2D-2026-0005','Siddharth','Menon','9840678901','sid.menon@example.com','male',NULL,NULL,NULL,NULL,NULL,'Balance ₹4,800 promised next Monday via bank transfer.',0,'2026-10-16 08:30:00','2026-10-31 13:35:46'),(102,6,NULL,'A2D-2026-0006','Pooja','Sundaram','9840789012','pooja.s@example.com','female',NULL,NULL,NULL,NULL,NULL,'College student, paying installments.',0,'2026-10-21 08:30:00','2026-10-31 13:35:47'),(103,6,NULL,'A2D-2026-0007','Manoj','Prabhakar','9840890123','manoj.p@example.com','male',NULL,NULL,NULL,NULL,NULL,'Followed up on WhatsApp, requested callback.',0,'2026-09-23 08:30:00','2026-10-31 13:35:47'),(104,6,NULL,'A2D-2026-0008','Divya','Bharathi','9840901234','divya.b@example.com','female',NULL,NULL,NULL,NULL,NULL,'Relocated temporarily for work.',0,'2026-07-08 08:30:00','2026-10-31 13:35:47'),(105,6,NULL,'A2D-2026-0009','Harish','Balaji','9840012345','harish.balaji@example.com','male',NULL,NULL,NULL,NULL,NULL,'Joined today after demo session.',0,'2026-10-31 08:30:00','2026-10-31 13:35:48'),(106,6,NULL,'A2D-2026-0010','Meera','Krishnan','9840123450','meera.k@example.com','female',NULL,NULL,NULL,NULL,NULL,'Renewed at desk this morning.',0,'2026-10-31 08:30:00','2026-10-31 13:35:48'),(107,6,NULL,'A2D-2026-0011','Venkatesh','Iyer','9840234501','venkatesh.iyer@example.com','male',NULL,NULL,NULL,NULL,NULL,'Consistent attendance, 5x per week.',0,'2026-09-16 08:30:00','2026-10-31 13:35:48'),(108,6,NULL,'A2D-2026-0012','Anand','Srinivasan','9840345612','anand.srini@example.com','male',NULL,NULL,NULL,NULL,NULL,'Annual package with nutrition consulting.',0,'2026-07-03 08:30:00','2026-10-31 13:35:49'),(109,6,NULL,'A2D-2026-0013','Revathi','Chandran','9840456723','revathi.c@example.com','female',NULL,NULL,NULL,NULL,NULL,'Pre-booked annual renewal on expiry.',0,'2026-08-22 08:30:00','2026-10-31 13:35:49'),(110,6,NULL,'A2D-2026-0014','Gautam','Rajesh','9840567834','gautam.r@example.com','male',NULL,NULL,NULL,NULL,NULL,'Focusing on weight loss & cardio.',0,'2026-10-19 08:30:00','2026-10-31 13:35:50'),(111,6,NULL,'A2D-2026-0015','Swetha','Manikandan','9840678945','swetha.m@example.com','female',NULL,NULL,NULL,NULL,NULL,'Zumba and functional fitness fan.',0,'2026-09-21 08:30:00','2026-10-31 13:35:50'),(112,6,NULL,'A2D-2026-0016','Kishore','Kumar','9840789056','kishore.k@example.com','male',NULL,NULL,NULL,NULL,NULL,'Corporate employee, 2-part corporate fee scheme.',0,'2026-10-21 08:30:00','2026-10-31 13:35:50'),(113,1,NULL,'ISOL-4363','TenantTest',NULL,'9998887776',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:37:36','2026-10-31 13:37:36'),(114,1,NULL,'FIN-5947','FinanceUser',NULL,'9990001112',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:37:38','2026-10-31 13:37:38'),(115,1,NULL,'CHAIN-2688','ChainUser',NULL,'9991112223',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-10-31 13:37:38','2026-10-31 13:37:38');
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
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_type` enum('days','months') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'months',
  `duration_value` int unsigned NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_plans_gym_id` (`gym_id`,`id`),
  KEY `idx_plans_gym_active` (`gym_id`,`is_active`),
  CONSTRAINT `fk_plans_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `membership_plans`
--

LOCK TABLES `membership_plans` WRITE;
/*!40000 ALTER TABLE `membership_plans` DISABLE KEYS */;
INSERT INTO `membership_plans` VALUES (1,1,'Gym 1 Month','months',1,2000.00,NULL,1,'2026-10-27 22:50:54','2026-10-27 22:50:54'),(2,1,'Gym 3 Months','months',3,5000.00,NULL,1,'2026-10-27 22:50:54','2026-10-27 22:50:54'),(3,1,'Gym 6 Months','months',6,8500.00,NULL,1,'2026-10-27 22:50:54','2026-10-27 22:50:54'),(4,1,'Gym 1 Year Annual','months',12,15000.00,NULL,1,'2026-10-27 22:50:54','2026-10-27 22:50:54'),(5,1,'Test Plan 604 Updated','months',6,8000.00,'Updated description',1,'2026-10-27 23:09:32','2026-10-27 23:09:32'),(6,1,'Billing Test Plan','months',1,3000.00,NULL,1,'2026-10-27 23:13:10','2026-10-27 23:13:10'),(7,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-27 23:24:15','2026-10-27 23:24:15'),(8,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-27 23:24:15','2026-10-27 23:24:15'),(9,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-27 23:24:48','2026-10-27 23:24:48'),(10,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-27 23:24:49','2026-10-27 23:24:49'),(11,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-27 23:25:10','2026-10-27 23:25:10'),(12,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-27 23:25:11','2026-10-27 23:25:11'),(13,1,'Test Plan 478 Updated','months',6,8000.00,'Updated description',1,'2026-10-27 23:25:23','2026-10-27 23:25:23'),(14,1,'Billing Test Plan','months',1,3000.00,NULL,1,'2026-10-27 23:25:24','2026-10-27 23:25:24'),(15,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-27 23:25:26','2026-10-27 23:25:26'),(16,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-27 23:25:26','2026-10-27 23:25:26'),(17,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-27 23:33:11','2026-10-27 23:33:11'),(18,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-27 23:33:12','2026-10-27 23:33:12'),(19,6,'1 Month Basic','months',1,1500.00,NULL,1,'2026-10-28 20:29:24','2026-10-28 20:29:24'),(20,6,'3 Months Pro','months',3,3800.00,NULL,1,'2026-10-28 20:29:24','2026-10-28 20:29:24'),(21,6,'6 Months Premium','months',6,6800.00,NULL,1,'2026-10-28 20:29:24','2026-10-28 20:29:24'),(22,6,'1 Year Elite','months',12,12000.00,NULL,1,'2026-10-28 20:29:24','2026-10-28 20:29:24'),(23,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-28 20:37:19','2026-10-28 20:37:19'),(24,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-28 20:37:20','2026-10-28 20:37:20'),(25,1,'Test Plan 271 Updated','months',6,8000.00,'Updated description',1,'2026-10-28 20:38:45','2026-10-28 20:38:46'),(26,1,'Billing Test Plan','months',1,3000.00,NULL,1,'2026-10-28 20:38:56','2026-10-28 20:38:56'),(27,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-28 20:40:36','2026-10-28 20:40:36'),(28,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-28 20:40:37','2026-10-28 20:40:37'),(29,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-28 21:32:48','2026-10-28 21:32:48'),(30,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-28 21:32:49','2026-10-28 21:32:49'),(31,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-28 22:07:11','2026-10-28 22:07:11'),(32,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-28 22:07:12','2026-10-28 22:07:12'),(33,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-28 22:25:19','2026-10-28 22:25:19'),(34,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-28 22:25:20','2026-10-28 22:25:20'),(35,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-28 22:39:28','2026-10-28 22:39:28'),(36,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-28 22:39:29','2026-10-28 22:39:29'),(37,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-28 22:51:50','2026-10-28 22:51:50'),(38,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-28 22:51:51','2026-10-28 22:51:51'),(39,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-31 10:09:16','2026-10-31 10:09:16'),(40,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-31 10:09:18','2026-10-31 10:09:18'),(41,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-31 10:09:27','2026-10-31 10:09:27'),(42,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-31 10:09:28','2026-10-31 10:09:28'),(43,1,'Test Plan 937 Updated','months',6,8000.00,'Updated description',1,'2026-10-31 10:09:34','2026-10-31 10:09:34'),(44,1,'Billing Test Plan','months',1,3000.00,NULL,1,'2026-10-31 10:09:36','2026-10-31 10:09:36'),(45,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-31 10:14:04','2026-10-31 10:14:04'),(46,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-31 10:14:04','2026-10-31 10:14:04'),(47,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-31 10:15:33','2026-10-31 10:15:33'),(48,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-31 10:15:34','2026-10-31 10:15:34'),(49,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-31 13:24:58','2026-10-31 13:24:58'),(50,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-31 13:24:59','2026-10-31 13:24:59'),(51,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-31 13:25:10','2026-10-31 13:25:10'),(52,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-31 13:25:11','2026-10-31 13:25:11'),(53,1,'Test Plan 292 Updated','months',6,8000.00,'Updated description',1,'2026-10-31 13:25:16','2026-10-31 13:25:16'),(54,1,'Billing Test Plan','months',1,3000.00,NULL,1,'2026-10-31 13:25:17','2026-10-31 13:25:17'),(55,1,'Precision Plan','months',1,5500.50,NULL,1,'2026-10-31 13:37:38','2026-10-31 13:37:38'),(56,1,'Quarterly Chain Plan','months',3,4500.00,NULL,1,'2026-10-31 13:37:38','2026-10-31 13:37:38');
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
  `plan_name_snapshot` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `original_price` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `agreed_price` decimal(12,2) NOT NULL,
  `status` enum('active','expired','cancelled','renewed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `renewal_of_id` int unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `memberships`
--

LOCK TABLES `memberships` WRITE;
/*!40000 ALTER TABLE `memberships` DISABLE KEYS */;
INSERT INTO `memberships` VALUES (1,1,1,2,'Gym 3 Months','2026-07-31','2026-10-29',5000.00,0.00,5000.00,'active',NULL,NULL,'2026-10-27 22:50:54','2026-10-27 22:50:54'),(2,1,2,3,'Gym 6 Months','2026-05-04','2026-10-31',8500.00,0.00,8500.00,'active',NULL,NULL,'2026-10-27 22:50:54','2026-10-27 22:50:54'),(3,1,3,1,'Gym 1 Month','2026-10-03','2026-11-02',2000.00,0.00,2000.00,'active',NULL,NULL,'2026-10-27 22:50:55','2026-10-27 22:50:55'),(4,1,4,2,'Gym 3 Months','2026-08-07','2026-11-05',5000.00,0.00,5000.00,'active',NULL,NULL,'2026-10-27 22:50:55','2026-10-27 22:50:55'),(5,1,5,3,'Gym 6 Months','2026-05-11','2026-11-07',8500.00,0.00,8500.00,'active',NULL,NULL,'2026-10-27 22:50:55','2026-10-27 22:50:55'),(6,1,6,4,'Gym 1 Year Annual','2026-09-27','2027-09-27',15000.00,0.00,15000.00,'active',NULL,NULL,'2026-10-27 22:50:55','2026-10-27 22:50:55'),(7,1,7,1,'Gym 1 Month','2026-09-17','2026-10-17',2000.00,0.00,2000.00,'expired',NULL,NULL,'2026-10-27 22:50:56','2026-10-27 22:50:56'),(8,1,11,5,'Test Plan 604 Updated','2026-05-01','2026-11-01',8000.00,0.00,8000.00,'active',NULL,NULL,'2026-10-27 23:09:33','2026-10-27 23:09:33'),(9,1,11,5,'Test Plan 604 Updated','2026-11-02','2027-05-02',8000.00,500.00,7500.00,'active',NULL,NULL,'2026-10-27 23:09:33','2026-10-27 23:09:33'),(10,1,12,6,'Billing Test Plan','2026-10-27','2026-11-27',3000.00,0.00,3000.00,'active',NULL,NULL,'2026-10-27 23:13:10','2026-10-27 23:13:10'),(11,1,16,7,'Precision Plan','2026-10-27','2026-11-27',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-27 23:24:15','2026-10-27 23:24:15'),(12,1,17,8,'Quarterly Chain Plan','2026-06-01','2026-09-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:24:15','2026-10-27 23:24:15'),(13,1,17,8,'Quarterly Chain Plan','2026-10-27','2027-01-27',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:24:15','2026-10-27 23:24:15'),(14,1,19,9,'Precision Plan','2026-10-27','2026-11-27',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-27 23:24:49','2026-10-27 23:24:49'),(15,1,20,10,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:24:49','2026-10-27 23:24:49'),(16,1,20,10,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:24:49','2026-10-27 23:24:49'),(17,1,22,11,'Precision Plan','2026-10-27','2026-11-27',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-27 23:25:10','2026-10-27 23:25:10'),(18,1,23,12,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:25:11','2026-10-27 23:25:11'),(19,1,23,12,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:25:11','2026-10-27 23:25:11'),(20,1,25,13,'Test Plan 478 Updated','2026-05-01','2026-11-01',8000.00,0.00,8000.00,'active',NULL,NULL,'2026-10-27 23:25:23','2026-10-27 23:25:23'),(21,1,25,13,'Test Plan 478 Updated','2026-11-02','2027-05-02',8000.00,500.00,7500.00,'active',NULL,NULL,'2026-10-27 23:25:23','2026-10-27 23:25:23'),(22,1,26,14,'Billing Test Plan','2026-10-27','2026-11-27',3000.00,0.00,3000.00,'active',NULL,NULL,'2026-10-27 23:25:24','2026-10-27 23:25:24'),(23,1,30,15,'Precision Plan','2026-10-27','2026-11-27',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-27 23:25:26','2026-10-27 23:25:26'),(24,1,31,16,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:25:27','2026-10-27 23:25:27'),(25,1,31,16,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:25:27','2026-10-27 23:25:27'),(26,1,33,17,'Precision Plan','2026-10-27','2026-11-27',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-27 23:33:11','2026-10-27 23:33:11'),(27,1,34,18,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:33:12','2026-10-27 23:33:12'),(28,1,34,18,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-27 23:33:12','2026-10-27 23:33:12'),(29,1,36,23,'Precision Plan','2026-10-28','2026-11-28',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-28 20:37:19','2026-10-28 20:37:19'),(30,1,37,24,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 20:37:21','2026-10-28 20:37:21'),(31,1,37,24,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 20:37:21','2026-10-28 20:37:21'),(32,1,39,25,'Test Plan 271 Updated','2026-05-01','2026-11-01',8000.00,0.00,8000.00,'active',NULL,NULL,'2026-10-28 20:38:46','2026-10-28 20:38:46'),(33,1,39,25,'Test Plan 271 Updated','2026-11-02','2027-05-02',8000.00,500.00,7500.00,'active',NULL,NULL,'2026-10-28 20:38:46','2026-10-28 20:38:46'),(34,1,40,26,'Billing Test Plan','2026-10-28','2026-11-28',3000.00,0.00,3000.00,'active',NULL,NULL,'2026-10-28 20:38:56','2026-10-28 20:38:56'),(35,1,44,27,'Precision Plan','2026-10-28','2026-11-28',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-28 20:40:36','2026-10-28 20:40:36'),(36,1,45,28,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 20:40:37','2026-10-28 20:40:37'),(37,1,45,28,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 20:40:37','2026-10-28 20:40:37'),(38,1,47,29,'Precision Plan','2026-10-28','2026-11-28',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-28 21:32:48','2026-10-28 21:32:48'),(39,1,48,30,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 21:32:49','2026-10-28 21:32:49'),(40,1,48,30,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 21:32:49','2026-10-28 21:32:49'),(41,1,50,31,'Precision Plan','2026-10-28','2026-11-28',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-28 22:07:11','2026-10-28 22:07:11'),(42,1,51,32,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 22:07:12','2026-10-28 22:07:12'),(43,1,51,32,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 22:07:12','2026-10-28 22:07:12'),(44,1,55,33,'Precision Plan','2026-10-28','2026-11-28',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-28 22:25:20','2026-10-28 22:25:20'),(45,1,56,34,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 22:25:20','2026-10-28 22:25:20'),(46,1,56,34,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 22:25:21','2026-10-28 22:25:21'),(47,1,57,1,'Phase D Test Pass','2026-10-28','2026-12-27',3000.00,0.00,3000.00,'active',NULL,NULL,'2026-10-28 22:38:48','2026-10-28 22:38:48'),(48,1,60,35,'Precision Plan','2026-10-28','2026-11-28',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-28 22:39:28','2026-10-28 22:39:28'),(49,1,61,36,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 22:39:29','2026-10-28 22:39:29'),(50,1,61,36,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 22:39:29','2026-10-28 22:39:29'),(51,1,64,37,'Precision Plan','2026-10-28','2026-11-28',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-28 22:51:51','2026-10-28 22:51:51'),(52,1,65,38,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 22:51:51','2026-10-28 22:51:51'),(53,1,65,38,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-28 22:51:52','2026-10-28 22:51:52'),(54,1,67,39,'Precision Plan','2026-10-31','2026-12-01',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-31 10:09:16','2026-10-31 10:09:16'),(55,1,68,40,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 10:09:18','2026-10-31 10:09:18'),(56,1,68,40,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 10:09:18','2026-10-31 10:09:18'),(57,1,70,41,'Precision Plan','2026-10-31','2026-12-01',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-31 10:09:28','2026-10-31 10:09:28'),(58,1,71,42,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 10:09:29','2026-10-31 10:09:29'),(59,1,71,42,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 10:09:29','2026-10-31 10:09:29'),(60,1,73,43,'Test Plan 937 Updated','2026-05-01','2026-11-01',8000.00,0.00,8000.00,'active',NULL,NULL,'2026-10-31 10:09:35','2026-10-31 10:09:35'),(61,1,73,43,'Test Plan 937 Updated','2026-11-02','2027-05-02',8000.00,500.00,7500.00,'active',NULL,NULL,'2026-10-31 10:09:35','2026-10-31 10:09:35'),(62,1,74,44,'Billing Test Plan','2026-10-31','2026-12-01',3000.00,0.00,3000.00,'active',NULL,NULL,'2026-10-31 10:09:36','2026-10-31 10:09:36'),(63,1,79,45,'Precision Plan','2026-10-31','2026-12-01',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-31 10:14:04','2026-10-31 10:14:04'),(64,1,80,46,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 10:14:05','2026-10-31 10:14:05'),(65,1,80,46,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 10:14:05','2026-10-31 10:14:05'),(66,1,83,47,'Precision Plan','2026-10-31','2026-12-01',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-31 10:15:33','2026-10-31 10:15:33'),(67,1,84,48,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 10:15:34','2026-10-31 10:15:34'),(68,1,84,48,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 10:15:34','2026-10-31 10:15:34'),(69,1,86,49,'Precision Plan','2026-10-31','2026-12-01',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-31 13:24:59','2026-10-31 13:24:59'),(70,1,87,50,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 13:24:59','2026-10-31 13:24:59'),(71,1,87,50,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 13:25:00','2026-10-31 13:25:00'),(72,1,89,51,'Precision Plan','2026-10-31','2026-12-01',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-31 13:25:10','2026-10-31 13:25:10'),(73,1,90,52,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 13:25:11','2026-10-31 13:25:11'),(74,1,90,52,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 13:25:11','2026-10-31 13:25:11'),(75,1,92,53,'Test Plan 292 Updated','2026-05-01','2026-11-01',8000.00,0.00,8000.00,'active',NULL,NULL,'2026-10-31 13:25:17','2026-10-31 13:25:17'),(76,1,92,53,'Test Plan 292 Updated','2026-11-02','2027-05-02',8000.00,500.00,7500.00,'active',NULL,NULL,'2026-10-31 13:25:17','2026-10-31 13:25:17'),(77,1,93,54,'Billing Test Plan','2026-10-31','2026-12-01',3000.00,0.00,3000.00,'active',NULL,NULL,'2026-10-31 13:25:17','2026-10-31 13:25:17'),(78,6,97,20,'3 Months Pro','2026-10-01','2026-12-30',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-10-01 08:35:00','2026-10-31 13:34:57'),(79,6,98,22,'1 Year Elite','2026-09-01','2027-09-01',12000.00,0.00,12000.00,'active',NULL,NULL,'2026-09-01 08:35:00','2026-10-31 13:35:19'),(80,6,99,19,'1 Month Basic','2026-10-03','2026-11-02',1500.00,0.00,1500.00,'active',NULL,NULL,'2026-10-03 08:35:00','2026-10-31 13:35:46'),(81,6,100,20,'3 Months Pro','2026-08-07','2026-11-05',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-08-07 08:35:00','2026-10-31 13:35:46'),(82,6,101,21,'6 Months Premium','2026-10-16','2027-04-14',6800.00,0.00,6800.00,'active',NULL,NULL,'2026-10-16 08:35:00','2026-10-31 13:35:46'),(83,6,102,20,'3 Months Pro','2026-10-21','2027-01-19',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-10-21 08:35:00','2026-10-31 13:35:47'),(84,6,103,19,'1 Month Basic','2026-09-23','2026-10-23',1500.00,0.00,1500.00,'expired',NULL,NULL,'2026-09-23 08:35:00','2026-10-31 13:35:47'),(85,6,104,20,'3 Months Pro','2026-07-08','2026-10-06',3800.00,0.00,3800.00,'expired',NULL,NULL,'2026-07-08 08:35:00','2026-10-31 13:35:47'),(86,6,105,20,'3 Months Pro','2026-10-31','2027-01-29',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-10-31 08:35:00','2026-10-31 13:35:48'),(87,6,106,19,'1 Month Basic','2026-10-31','2026-11-30',1500.00,0.00,1500.00,'active',NULL,NULL,'2026-10-31 08:35:00','2026-10-31 13:35:48'),(88,6,107,21,'6 Months Premium','2026-09-16','2027-03-15',6800.00,0.00,6800.00,'active',NULL,NULL,'2026-09-16 08:35:00','2026-10-31 13:35:49'),(89,6,108,22,'1 Year Elite','2026-07-03','2027-07-03',12000.00,0.00,12000.00,'active',NULL,NULL,'2026-07-03 08:35:00','2026-10-31 13:35:49'),(90,6,109,20,'3 Months Pro','2026-08-22','2026-11-20',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-08-22 08:35:00','2026-10-31 13:35:49'),(91,6,110,19,'1 Month Basic','2026-10-19','2026-11-18',1500.00,0.00,1500.00,'active',NULL,NULL,'2026-10-19 08:35:00','2026-10-31 13:35:50'),(92,6,111,20,'3 Months Pro','2026-09-21','2026-12-20',3800.00,0.00,3800.00,'active',NULL,NULL,'2026-09-21 08:35:00','2026-10-31 13:35:50'),(93,6,112,22,'1 Year Elite','2026-10-21','2027-10-21',12000.00,0.00,12000.00,'active',NULL,NULL,'2026-10-21 08:35:00','2026-10-31 13:35:50'),(94,1,114,55,'Precision Plan','2026-10-31','2026-12-01',5500.50,500.50,5000.00,'active',NULL,NULL,'2026-10-31 13:37:38','2026-10-31 13:37:38'),(95,1,115,56,'Quarterly Chain Plan','2026-11-01','2027-02-01',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 13:37:39','2026-10-31 13:37:39'),(96,1,115,56,'Quarterly Chain Plan','2027-02-02','2027-05-02',4500.00,0.00,4500.00,'active',NULL,NULL,'2026-10-31 13:37:39','2026-10-31 13:37:39');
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
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
INSERT INTO `payment_reversals` VALUES (1,1,9,1,2000.00,'Customer payment cheque bounced during verification','2026-10-27 23:13:11'),(2,1,11,1,3500.00,'Audited reversal test','2026-10-27 23:24:15'),(3,1,13,1,3500.00,'Audited reversal test','2026-10-27 23:24:49'),(4,1,15,1,3500.00,'Audited reversal test','2026-10-27 23:25:11'),(5,1,17,1,2000.00,'Customer payment cheque bounced during verification','2026-10-27 23:25:24'),(6,1,19,1,3500.00,'Audited reversal test','2026-10-27 23:25:26'),(7,1,21,1,3500.00,'Audited reversal test','2026-10-27 23:33:12'),(8,1,23,1,3500.00,'Audited reversal test','2026-10-28 20:37:20'),(9,1,25,1,2000.00,'Customer payment cheque bounced during verification','2026-10-28 20:38:57'),(10,1,27,1,3500.00,'Audited reversal test','2026-10-28 20:40:36'),(11,1,29,1,3500.00,'Audited reversal test','2026-10-28 21:32:49'),(12,1,31,1,3500.00,'Audited reversal test','2026-10-28 22:07:11'),(13,1,33,1,3500.00,'Audited reversal test','2026-10-28 22:25:20'),(14,1,34,1,1500.00,'Member cheque bounced or reversed','2026-10-28 22:38:50'),(15,1,36,1,3500.00,'Audited reversal test','2026-10-28 22:39:29'),(16,1,37,1,1500.00,'Member cheque bounced or reversed','2026-10-28 22:51:26'),(17,1,39,1,3500.00,'Audited reversal test','2026-10-28 22:51:51'),(18,1,41,1,3500.00,'Audited reversal test','2026-10-31 10:09:17'),(19,1,43,1,3500.00,'Audited reversal test','2026-10-31 10:09:28'),(20,1,45,1,2000.00,'Customer payment cheque bounced during verification','2026-10-31 10:09:36'),(21,1,46,1,1500.00,'Member cheque bounced or reversed','2026-10-31 10:09:43'),(22,1,48,1,3500.00,'Audited reversal test','2026-10-31 10:14:04'),(23,1,49,1,1500.00,'Member cheque bounced or reversed','2026-10-31 10:14:23'),(24,1,51,1,3500.00,'Audited reversal test','2026-10-31 10:15:34'),(25,1,53,1,3500.00,'Audited reversal test','2026-10-31 13:24:59'),(26,1,55,1,3500.00,'Audited reversal test','2026-10-31 13:25:10'),(27,1,57,1,2000.00,'Customer payment cheque bounced during verification','2026-10-31 13:25:17'),(28,1,58,1,1500.00,'Member cheque bounced or reversed','2026-10-31 13:25:23'),(29,1,76,1,3500.00,'Audited reversal test','2026-10-31 13:37:38');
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
  `receipt_number` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cash','upi','card','bank_transfer','other') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cash',
  `payment_date` date NOT NULL,
  `reference_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `idempotency_key` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` enum('paid','voided','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paid',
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
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,1,1,1,'REC-2026-0001',5000.00,'upi','2026-07-31',NULL,NULL,NULL,'paid','2026-10-27 22:50:54','2026-10-27 22:50:54'),(2,1,2,2,1,'REC-2026-0002',8500.00,'cash','2026-05-04',NULL,NULL,NULL,'paid','2026-10-27 22:50:54','2026-10-27 22:50:54'),(3,1,3,3,1,'REC-2026-0003',2000.00,'bank_transfer','2026-10-03',NULL,NULL,NULL,'paid','2026-10-27 22:50:55','2026-10-27 22:50:55'),(4,1,4,4,1,'REC-2026-0004',2500.00,'upi','2026-08-07',NULL,NULL,NULL,'paid','2026-10-27 22:50:55','2026-10-27 22:50:55'),(5,1,5,5,1,'REC-2026-0005',8500.00,'cash','2026-05-11',NULL,NULL,NULL,'paid','2026-10-27 22:50:55','2026-10-27 22:50:55'),(6,1,6,6,1,'REC-2026-0006',15000.00,'card','2026-09-27',NULL,NULL,NULL,'paid','2026-10-27 22:50:55','2026-10-27 22:50:55'),(7,1,7,7,1,'REC-2026-0007',2000.00,'cash','2026-09-17',NULL,NULL,NULL,'paid','2026-10-27 22:50:56','2026-10-27 22:50:56'),(8,1,10,12,1,'REC-2026-69077',1000.00,'upi','2026-10-27','UPI-TEST-1234',NULL,NULL,'paid','2026-10-27 23:13:10','2026-10-27 23:13:10'),(9,1,10,12,1,'REC-2026-95859',2000.00,'cash','2026-10-27',NULL,NULL,NULL,'voided','2026-10-27 23:13:10','2026-10-27 23:13:11'),(10,1,11,16,1,'REC-2026-55389',1500.00,'card','2026-10-27',NULL,NULL,NULL,'paid','2026-10-27 23:24:15','2026-10-27 23:24:15'),(11,1,11,16,1,'REC-2026-13431',3500.00,'cash','2026-10-27',NULL,NULL,NULL,'voided','2026-10-27 23:24:15','2026-10-27 23:24:15'),(12,1,14,19,1,'REC-2026-56675',1500.00,'card','2026-10-27',NULL,NULL,NULL,'paid','2026-10-27 23:24:49','2026-10-27 23:24:49'),(13,1,14,19,1,'REC-2026-16496',3500.00,'cash','2026-10-27',NULL,NULL,NULL,'voided','2026-10-27 23:24:49','2026-10-27 23:24:49'),(14,1,17,22,1,'REC-2026-36563',1500.00,'card','2026-10-27',NULL,NULL,NULL,'paid','2026-10-27 23:25:10','2026-10-27 23:25:10'),(15,1,17,22,1,'REC-2026-94190',3500.00,'cash','2026-10-27',NULL,NULL,NULL,'voided','2026-10-27 23:25:11','2026-10-27 23:25:11'),(16,1,22,26,1,'REC-2026-98240',1000.00,'upi','2026-10-27','UPI-TEST-1234',NULL,NULL,'paid','2026-10-27 23:25:24','2026-10-27 23:25:24'),(17,1,22,26,1,'REC-2026-38667',2000.00,'cash','2026-10-27',NULL,NULL,NULL,'voided','2026-10-27 23:25:24','2026-10-27 23:25:24'),(18,1,23,30,1,'REC-2026-63292',1500.00,'card','2026-10-27',NULL,NULL,NULL,'paid','2026-10-27 23:25:26','2026-10-27 23:25:26'),(19,1,23,30,1,'REC-2026-79478',3500.00,'cash','2026-10-27',NULL,NULL,NULL,'voided','2026-10-27 23:25:26','2026-10-27 23:25:26'),(20,1,26,33,1,'REC-2026-87484',1500.00,'card','2026-10-27',NULL,NULL,NULL,'paid','2026-10-27 23:33:11','2026-10-27 23:33:11'),(21,1,26,33,1,'REC-2026-96526',3500.00,'cash','2026-10-27',NULL,NULL,NULL,'voided','2026-10-27 23:33:11','2026-10-27 23:33:12'),(22,1,29,36,1,'REC-2026-92519',1500.00,'card','2026-10-28',NULL,NULL,NULL,'paid','2026-10-28 20:37:20','2026-10-28 20:37:20'),(23,1,29,36,1,'REC-2026-66046',3500.00,'cash','2026-10-28',NULL,NULL,NULL,'voided','2026-10-28 20:37:20','2026-10-28 20:37:20'),(24,1,34,40,1,'REC-2026-87091',1000.00,'upi','2026-10-28','UPI-TEST-1234',NULL,NULL,'paid','2026-10-28 20:38:57','2026-10-28 20:38:57'),(25,1,34,40,1,'REC-2026-93799',2000.00,'cash','2026-10-28',NULL,NULL,NULL,'voided','2026-10-28 20:38:57','2026-10-28 20:38:57'),(26,1,35,44,1,'REC-2026-83498',1500.00,'card','2026-10-28',NULL,NULL,NULL,'paid','2026-10-28 20:40:36','2026-10-28 20:40:36'),(27,1,35,44,1,'REC-2026-79072',3500.00,'cash','2026-10-28',NULL,NULL,NULL,'voided','2026-10-28 20:40:36','2026-10-28 20:40:36'),(28,1,38,47,1,'REC-2026-30553',1500.00,'card','2026-10-28',NULL,NULL,NULL,'paid','2026-10-28 21:32:48','2026-10-28 21:32:48'),(29,1,38,47,1,'REC-2026-55581',3500.00,'cash','2026-10-28',NULL,NULL,NULL,'voided','2026-10-28 21:32:49','2026-10-28 21:32:49'),(30,1,41,50,1,'REC-2026-33922',1500.00,'card','2026-10-28',NULL,NULL,NULL,'paid','2026-10-28 22:07:11','2026-10-28 22:07:11'),(31,1,41,50,1,'REC-2026-84297',3500.00,'cash','2026-10-28',NULL,NULL,NULL,'voided','2026-10-28 22:07:11','2026-10-28 22:07:11'),(32,1,44,55,1,'REC-2026-99335',1500.00,'card','2026-10-28',NULL,NULL,NULL,'paid','2026-10-28 22:25:20','2026-10-28 22:25:20'),(33,1,44,55,1,'REC-2026-63226',3500.00,'cash','2026-10-28',NULL,NULL,NULL,'voided','2026-10-28 22:25:20','2026-10-28 22:25:20'),(34,1,47,57,1,'REC-2026-35267',1500.00,'upi','2026-10-28','UPI-TEST-123456',NULL,'Approved from Offline Payment Request #1. GooglePay payment submitted for verification','voided','2026-10-28 22:38:49','2026-10-28 22:38:50'),(35,1,48,60,1,'REC-2026-47648',1500.00,'card','2026-10-28',NULL,NULL,NULL,'paid','2026-10-28 22:39:28','2026-10-28 22:39:28'),(36,1,48,60,1,'REC-2026-69956',3500.00,'cash','2026-10-28',NULL,NULL,NULL,'voided','2026-10-28 22:39:29','2026-10-28 22:39:29'),(37,1,47,57,1,'REC-2026-64629',1500.00,'upi','2026-10-28','UPI-TEST-123456',NULL,'Approved from Offline Payment Request #3. GooglePay payment submitted for verification','voided','2026-10-28 22:51:25','2026-10-28 22:51:26'),(38,1,51,64,1,'REC-2026-17059',1500.00,'card','2026-10-28',NULL,NULL,NULL,'paid','2026-10-28 22:51:51','2026-10-28 22:51:51'),(39,1,51,64,1,'REC-2026-93359',3500.00,'cash','2026-10-28',NULL,NULL,NULL,'voided','2026-10-28 22:51:51','2026-10-28 22:51:51'),(40,1,54,67,1,'REC-2026-48303',1500.00,'card','2026-10-31',NULL,NULL,NULL,'paid','2026-10-31 10:09:17','2026-10-31 10:09:17'),(41,1,54,67,1,'REC-2026-84868',3500.00,'cash','2026-10-31',NULL,NULL,NULL,'voided','2026-10-31 10:09:17','2026-10-31 10:09:17'),(42,1,57,70,1,'REC-2026-22090',1500.00,'card','2026-10-31',NULL,NULL,NULL,'paid','2026-10-31 10:09:28','2026-10-31 10:09:28'),(43,1,57,70,1,'REC-2026-54767',3500.00,'cash','2026-10-31',NULL,NULL,NULL,'voided','2026-10-31 10:09:28','2026-10-31 10:09:28'),(44,1,62,74,1,'REC-2026-33962',1000.00,'upi','2026-10-31','UPI-TEST-1234',NULL,NULL,'paid','2026-10-31 10:09:36','2026-10-31 10:09:36'),(45,1,62,74,1,'REC-2026-80603',2000.00,'cash','2026-10-31',NULL,NULL,NULL,'voided','2026-10-31 10:09:36','2026-10-31 10:09:36'),(46,1,47,57,1,'REC-2026-75059',1500.00,'upi','2026-10-31','UPI-TEST-123456',NULL,'Approved from Offline Payment Request #5. GooglePay payment submitted for verification','voided','2026-10-31 10:09:43','2026-10-31 10:09:43'),(47,1,63,79,1,'REC-2026-18494',1500.00,'card','2026-10-31',NULL,NULL,NULL,'paid','2026-10-31 10:14:04','2026-10-31 10:14:04'),(48,1,63,79,1,'REC-2026-71833',3500.00,'cash','2026-10-31',NULL,NULL,NULL,'voided','2026-10-31 10:14:04','2026-10-31 10:14:04'),(49,1,47,57,1,'REC-2026-70759',1500.00,'upi','2026-10-31','UPI-TEST-123456',NULL,'Approved from Offline Payment Request #7. GooglePay payment submitted for verification','voided','2026-10-31 10:14:22','2026-10-31 10:14:23'),(50,1,66,83,1,'REC-2026-25775',1500.00,'card','2026-10-31',NULL,NULL,NULL,'paid','2026-10-31 10:15:33','2026-10-31 10:15:33'),(51,1,66,83,1,'REC-2026-22896',3500.00,'cash','2026-10-31',NULL,NULL,NULL,'voided','2026-10-31 10:15:34','2026-10-31 10:15:34'),(52,1,69,86,1,'REC-2026-35252',1500.00,'card','2026-10-31',NULL,NULL,NULL,'paid','2026-10-31 13:24:59','2026-10-31 13:24:59'),(53,1,69,86,1,'REC-2026-71906',3500.00,'cash','2026-10-31',NULL,NULL,NULL,'voided','2026-10-31 13:24:59','2026-10-31 13:24:59'),(54,1,72,89,1,'REC-2026-19457',1500.00,'card','2026-10-31',NULL,NULL,NULL,'paid','2026-10-31 13:25:10','2026-10-31 13:25:10'),(55,1,72,89,1,'REC-2026-60709',3500.00,'cash','2026-10-31',NULL,NULL,NULL,'voided','2026-10-31 13:25:10','2026-10-31 13:25:10'),(56,1,77,93,1,'REC-2026-78027',1000.00,'upi','2026-10-31','UPI-TEST-1234',NULL,NULL,'paid','2026-10-31 13:25:17','2026-10-31 13:25:17'),(57,1,77,93,1,'REC-2026-49229',2000.00,'cash','2026-10-31',NULL,NULL,NULL,'voided','2026-10-31 13:25:17','2026-10-31 13:25:17'),(58,1,47,57,1,'REC-2026-29033',1500.00,'upi','2026-10-31','UPI-TEST-123456',NULL,'Approved from Offline Payment Request #9. GooglePay payment submitted for verification','voided','2026-10-31 13:25:22','2026-10-31 13:25:23'),(59,6,78,97,9,'REC-2026-00101',3800.00,'upi','2026-10-01','UPI84042717',NULL,'Enrolment fee payment','paid','2026-10-01 08:40:00','2026-10-31 13:34:57'),(61,6,80,99,9,'REC-2026-35244',1500.00,'cash','2026-10-03',NULL,NULL,'Enrolment fee payment','paid','2026-10-03 08:40:00','2026-10-31 13:35:46'),(62,6,81,100,9,'REC-2026-17067',3800.00,'upi','2026-08-07','UPI12273866',NULL,'Enrolment fee payment','paid','2026-08-07 08:40:00','2026-10-31 13:35:46'),(63,6,82,101,9,'REC-2026-27934',2000.00,'upi','2026-10-16','UPI56564588',NULL,'Enrolment fee payment','paid','2026-10-16 08:40:00','2026-10-31 13:35:47'),(64,6,83,102,9,'REC-2026-28190',1800.00,'cash','2026-10-21',NULL,NULL,'Enrolment fee payment','paid','2026-10-21 08:40:00','2026-10-31 13:35:47'),(65,6,84,103,9,'REC-2026-54680',1500.00,'cash','2026-09-23',NULL,NULL,'Enrolment fee payment','paid','2026-09-23 08:40:00','2026-10-31 13:35:47'),(66,6,85,104,9,'REC-2026-69156',3800.00,'bank_transfer','2026-07-08',NULL,NULL,'Enrolment fee payment','paid','2026-07-08 08:40:00','2026-10-31 13:35:48'),(67,6,86,105,9,'REC-2026-62602',3800.00,'upi','2026-10-31','UPI32954914',NULL,'Enrolment fee payment','paid','2026-10-31 08:40:00','2026-10-31 13:35:48'),(68,6,87,106,9,'REC-2026-58134',1500.00,'cash','2026-10-31',NULL,NULL,'Enrolment fee payment','paid','2026-10-31 08:40:00','2026-10-31 13:35:48'),(69,6,88,107,9,'REC-2026-35472',6800.00,'bank_transfer','2026-09-16',NULL,NULL,'Enrolment fee payment','paid','2026-09-16 08:40:00','2026-10-31 13:35:49'),(70,6,89,108,9,'REC-2026-54440',12000.00,'card','2026-07-03','TXN39937448',NULL,'Enrolment fee payment','paid','2026-07-03 08:40:00','2026-10-31 13:35:49'),(71,6,90,109,9,'REC-2026-47223',3800.00,'upi','2026-08-22','UPI42713128',NULL,'Enrolment fee payment','paid','2026-08-22 08:40:00','2026-10-31 13:35:50'),(72,6,91,110,9,'REC-2026-49206',1500.00,'cash','2026-10-19',NULL,NULL,'Enrolment fee payment','paid','2026-10-19 08:40:00','2026-10-31 13:35:50'),(73,6,92,111,9,'REC-2026-43590',3800.00,'upi','2026-09-21','UPI49135840',NULL,'Enrolment fee payment','paid','2026-09-21 08:40:00','2026-10-31 13:35:50'),(74,6,93,112,9,'REC-2026-24448',5000.00,'bank_transfer','2026-10-21',NULL,NULL,'Enrolment fee payment','paid','2026-10-21 08:40:00','2026-10-31 13:35:51'),(75,1,94,114,1,'REC-2026-85156',1500.00,'card','2026-10-31',NULL,NULL,NULL,'paid','2026-10-31 13:37:38','2026-10-31 13:37:38'),(76,1,94,114,1,'REC-2026-60446',3500.00,'cash','2026-10-31',NULL,NULL,NULL,'voided','2026-10-31 13:37:38','2026-10-31 13:37:38');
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
  `version` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `checksum` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int unsigned NOT NULL,
  `execution_time_ms` int unsigned NOT NULL DEFAULT '0',
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_schema_migrations_version` (`version`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `schema_migrations`
--

LOCK TABLES `schema_migrations` WRITE;
/*!40000 ALTER TABLE `schema_migrations` DISABLE KEYS */;
INSERT INTO `schema_migrations` VALUES (1,'2026_11_30_000001','2026_11_30_000001_phase_10b_integrity_and_financial_prep','1c6f015f4a0f73812a0d5da325d68cc02f00f08945404b198ddffbda8abd1dbc',1,60790,'2026-11-30 21:45:31'),(2,'2026_11_30_000002','2026_11_30_000002_phase_13_member_attendances','6ae9d1d4eead9840da612ebc30c96a14fcc3da06d4a4db5dbe72a3781cc97d55',2,1106,'2026-11-30 22:12:38');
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
  `type` enum('recurring','exception','unavailable') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'recurring',
  `day_of_week` tinyint unsigned DEFAULT NULL COMMENT '0=Sunday, 1=Monday... 6=Saturday',
  `specific_date` date DEFAULT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `slot_duration_minutes` int unsigned NOT NULL DEFAULT '60',
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trainer_availabilities`
--

LOCK TABLES `trainer_availabilities` WRITE;
/*!40000 ALTER TABLE `trainer_availabilities` DISABLE KEYS */;
INSERT INTO `trainer_availabilities` VALUES (9,1,13,'recurring',2,NULL,'08:00:00','17:00:00',1,60,'Tuesday standard shift','2026-10-31 13:25:20',NULL),(11,6,20,'recurring',1,NULL,'06:00:00','11:00:00',1,60,'Monday Morning Strength & Conditioning','2026-10-31 13:34:56',NULL),(12,6,20,'recurring',1,NULL,'17:00:00','21:00:00',1,60,'Monday Evening Personal Training','2026-10-31 13:34:56',NULL),(13,6,20,'recurring',3,NULL,'06:00:00','11:00:00',1,60,'Wednesday Morning Hypertrophy','2026-10-31 13:34:57',NULL),(14,6,20,'recurring',3,NULL,'17:00:00','21:00:00',1,60,'Wednesday Evening Cardio & Core','2026-10-31 13:34:57',NULL),(15,6,20,'recurring',5,NULL,'06:00:00','11:00:00',1,60,'Friday Morning Powerlifting','2026-10-31 13:34:57',NULL),(16,6,20,'recurring',6,NULL,'07:00:00','12:00:00',1,60,'Saturday Weekend Special Clinics','2026-10-31 13:34:57',NULL);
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
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `assigned_by_user_id` int unsigned NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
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
INSERT INTO `trainer_member_assignments` VALUES (5,1,13,52,'inactive',1,'Initial coaching program','2026-10-31 13:25:20','2026-10-31 13:25:21','2026-10-31 13:25:20','2026-10-31 13:25:21'),(6,6,20,97,'active',9,'Assigned by management upon enrolment','2026-10-01 09:00:00',NULL,'2026-10-31 13:34:57',NULL),(7,6,20,101,'active',9,'Assigned by management upon enrolment','2026-10-16 09:00:00',NULL,'2026-10-31 13:35:47',NULL),(8,6,20,105,'active',9,'Assigned by management upon enrolment','2026-10-31 09:00:00',NULL,'2026-10-31 13:35:48',NULL),(9,6,20,108,'active',9,'Assigned by management upon enrolment','2026-07-03 09:00:00',NULL,'2026-10-31 13:35:49',NULL),(10,6,20,112,'active',9,'Assigned by management upon enrolment','2026-10-21 09:00:00',NULL,'2026-10-31 13:35:51',NULL);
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
  `workout_summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `trainer_feedback` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_progress_records`
--

LOCK TABLES `training_progress_records` WRITE;
/*!40000 ALTER TABLE `training_progress_records` DISABLE KEYS */;
INSERT INTO `training_progress_records` VALUES (5,1,13,52,9,'2026-10-31','Bench Press 4x10 (70kg)\nIncline Dumbbell Press 3x12 (22kg)\nDips 3x15','Consistent strength gain, keep elbow angle tight.',75.40,16.8,'2026-10-31 13:25:21',NULL),(6,6,20,108,NULL,'2026-10-26','Bench Press 4x8 (60kg), Incline Dumbbell Press 3x10 (22kg each), Cable Flyes 3x12, Tricep Rope Pushdowns 4x12.','Solid form on presses. Recommend increasing protein intake by 20g and staying well hydrated during sessions.',74.50,16.2,'2026-10-31 13:35:49',NULL);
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
  `status` enum('scheduled','completed','cancelled','no_show') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `session_notes` text COLLATE utf8mb4_unicode_ci,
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_sessions`
--

LOCK TABLES `training_sessions` WRITE;
/*!40000 ALTER TABLE `training_sessions` DISABLE KEYS */;
INSERT INTO `training_sessions` VALUES (9,1,13,52,'2026-11-01','10:00:00','11:00:00','completed','Completed with excellent form',13,'2026-10-31 13:25:20','2026-10-31 13:25:21'),(10,1,13,52,'2026-11-01','11:00:00','12:00:00','no_show','Trainee did not attend',13,'2026-10-31 13:25:21','2026-10-31 13:25:21'),(11,6,20,97,'2026-11-01','07:00:00','08:00:00','scheduled','Upper Body Power & Core Stabilization',9,'2026-10-31 13:35:51',NULL),(12,6,20,97,'2026-11-04','07:00:00','08:00:00','scheduled','Squats, Deadlifts & Posterior Chain',9,'2026-10-31 13:35:52',NULL);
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
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_supreme_leader` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('active','inactive','locked') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `failed_logins` tinyint unsigned DEFAULT '0',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_email` (`email`),
  KEY `idx_users_supreme_leader` (`is_supreme_leader`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Gold Owner','owner@gymflow.test','$2y$10$dM3FNoo3MIvalPCxTdfRsuHAeArCAaTmxxr0/2lTnB0VQJ4pfTwUu','+91 98765 00001',NULL,0,'active',0,'2026-11-30 21:36:44','2026-10-27 22:50:53','2026-11-30 21:36:44'),(2,'Kavitha Trainer','staff@gymflow.test','$2y$10$oZgLy0ZCOh.j9TJE8NN99.8lkcWCShg4udeWVsGxCO80skl4FPVk2','+91 98765 00002',NULL,0,'active',0,NULL,'2026-10-27 22:50:53','2026-10-27 22:50:53'),(6,'Deepak Trainer','teststaff_4900@gymflow.test','$2y$10$GHV5xBdF8.cNDB3SmLMgEuDM/xlUXpjDrmuLrI3I7S.KqgTqDmyTm','9876599999',NULL,0,'active',0,NULL,'2026-10-27 23:21:16','2026-10-27 23:21:16'),(8,'Deepak Trainer','teststaff_2692@gymflow.test','$2y$10$PcpS1MtVj4PZTq.vmL.RpuOf8uAYKrde7GMzcXsIV.9/25bse5fRW','9876599999',NULL,0,'active',0,NULL,'2026-10-27 23:25:25','2026-10-27 23:25:25'),(9,'Bala','root@gmail.com','$2y$10$/Y764L3AJW6qaiRRIzzAF.i4XjYmGEL9v2i1p.qlzd3vPioh4XkZK','9677804820',NULL,0,'active',0,'2026-10-31 13:57:27','2026-10-28 20:29:24','2026-10-31 13:57:27'),(11,'Deepak Trainer','teststaff_7866@gymflow.test','$2y$10$F0sMCo6CPWdve8ZWYCPgyOgPebYDl/mEFx.OJmnUHGI7vvzicflK.','9876599999',NULL,0,'active',0,NULL,'2026-10-28 20:39:26','2026-10-28 20:39:26'),(12,'Supreme Leader','supreme@gymflow.local','$2y$10$d9wygC5zhbgELIDVYcvKDeXplC4f7pSM4WJShfUv/DGSJLyGjgx3G',NULL,NULL,1,'active',3,NULL,'2026-10-28 21:42:32','2026-10-31 13:51:20'),(13,'Coach Test','trainer.test@gymflow.local','$2y$10$.cblAoeSXksf4k0MNoioAe1EzHPE4WuKsniCtC6aq8x0HIczxeaAG',NULL,NULL,0,'active',0,NULL,'2026-10-28 22:22:05','2026-10-28 22:22:05'),(14,'Test Portal Member','member.test.portal@gymflow.local','$2y$10$zHmErq66QkJymO5QcGYBXO9JqB38wEEp41biQg9GTden29e4tg582','9876543210',NULL,0,'active',0,NULL,'2026-10-28 22:38:07','2026-10-28 22:38:07'),(16,'Deepak Trainer','teststaff_9801@gymflow.test','$2y$10$RWn/ah4M77biatW6wyf8c.VM0Mjy02.3IrkWBVaCfsAE.Sh2tbZVG','9876599999',NULL,0,'active',0,NULL,'2026-10-31 10:09:37','2026-10-31 10:09:37'),(18,'Deepak Trainer','teststaff_2243@gymflow.test','$2y$10$ZSjWqBOFbL1Qjloq6jPyXe2MAALeCBLVZ1R.o81hpf6FZnRi1uEmy','9876599999',NULL,0,'active',0,NULL,'2026-10-31 13:25:18','2026-10-31 13:25:18'),(19,'Vignesh Frontdesk','staff@a2dgym.test','$2y$10$j1XgfIuefCgrVT1XGCDMNunf6M/dD6M6ztyKUTEvlZXwAT2VY08Cq','+91 98400 11223',NULL,0,'active',0,'2026-11-30 15:22:48','2026-10-31 13:34:54','2026-11-30 15:22:48'),(20,'Coach Surya (Master Trainer)','trainer@a2dgym.test','$2y$10$PTyGmlPM6cUnaT6BoJ2UZu2x/RtzsJ7Ptxb/VAJYx5Ooxtqs9D0hu','+91 98401 23456',NULL,0,'active',0,'2026-10-31 13:41:13','2026-10-31 13:34:55','2026-10-31 13:41:13'),(21,'Rohan Varma','member@a2dgym.test','$2y$10$J3RDzkKO1ryq9DBik0TT9O0gQhH29zmqu8Fps5TLaUbOwoUokBIx6','+91 98402 34567',NULL,0,'active',0,'2026-10-31 13:53:45','2026-10-31 13:34:56','2026-10-31 13:53:45');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'gym-premium'
--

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

-- Dump completed on 2026-11-30 22:23:37
