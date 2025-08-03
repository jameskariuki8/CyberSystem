-- MySQL dump 10.13  Distrib 9.2.0, for Win64 (x86_64)
--
-- Host: localhost    Database: cms
-- ------------------------------------------------------
-- Server version	9.2.0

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
-- Table structure for table `cyber_services`
--

DROP TABLE IF EXISTS `cyber_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cyber_services` (
  `id` int NOT NULL AUTO_INCREMENT,
  `service_name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `service_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cyber_services`
--

LOCK TABLES `cyber_services` WRITE;
/*!40000 ALTER TABLE `cyber_services` DISABLE KEYS */;
/*!40000 ALTER TABLE `cyber_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employees` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES (1,'Doris Moraa','2025-07-19 12:07:55'),(2,'Elizabeth Mbogo','2025-07-19 12:08:07'),(3,'Emmanuel Lang','2025-07-21 08:48:03'),(4,'Kelvin Kamau','2025-07-21 09:04:07');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `report_type` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `generated_by` varchar(100) DEFAULT NULL,
  `generated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reports`
--

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` int NOT NULL AUTO_INCREMENT,
  `service_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `service_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `employee_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `employee_id` (`employee_id`),
  CONSTRAINT `services_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'Printing and scanning',300.00,'2025-07-20 11:36:15',2),(2,'Lamination',5.00,'2025-07-20 11:46:38',2),(3,'Printing & binding',1000.00,'2025-07-20 11:49:41',1),(4,'Printing ',50.00,'2025-07-20 14:08:01',1),(5,'Lamination',20.00,'2025-07-21 05:31:12',1),(6,'Printing & binding',500.00,'2025-07-22 18:24:49',2),(7,'Lamination',50.00,'2025-07-23 07:40:25',3);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock`
--

DROP TABLE IF EXISTS `stock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock` (
  `id` int NOT NULL AUTO_INCREMENT,
  `item_name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `quantity` int NOT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `added_date` datetime DEFAULT NULL,
  `description` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock`
--

LOCK TABLES `stock` WRITE;
/*!40000 ALTER TABLE `stock` DISABLE KEYS */;
INSERT INTO `stock` VALUES (1,'A4','Stationery',10,100.00,300.00,'2025-07-18 13:26:59','200pages'),(2,'Sets','Stationery',12,70.00,200.00,'2025-07-18 13:33:30','Oxford'),(3,'Pens','Stationery',100,5.00,20.00,'2025-07-18 14:45:17','Bic'),(4,'Rubber','Stationery',91,50.00,100.00,'2025-07-19 13:30:01','Blue red'),(5,'A3','Stationery',90,50.00,150.00,'2025-07-19 13:31:00','Hard books'),(6,'Marker Pen','Stationery',28,60.00,100.00,'2025-07-22 21:06:19','Black '),(7,'Manilla Paper','Stationery',30,10.00,50.00,'2025-07-23 14:38:59','Blue'),(8,'Ruler','Stationery',20,10.00,50.00,'2025-07-25 07:05:44','Haco'),(9,'Envelops','Stationery',80,5.00,10.00,'2025-07-25 07:51:07','Brown Envelopes');
/*!40000 ALTER TABLE `stock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_restock_log`
--

DROP TABLE IF EXISTS `stock_restock_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_restock_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `stock_id` int NOT NULL,
  `quantity` int NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `restocked_by` int DEFAULT NULL,
  `restocked_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_restock_log`
--

LOCK TABLES `stock_restock_log` WRITE;
/*!40000 ALTER TABLE `stock_restock_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `stock_restock_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_sales`
--

DROP TABLE IF EXISTS `stock_sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_sales` (
  `id` int NOT NULL AUTO_INCREMENT,
  `stock_id` int DEFAULT NULL,
  `quantity_sold` int NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `selling_date` datetime DEFAULT NULL,
  `employee_id` int DEFAULT NULL,
  `description` text,
  `payment_mode` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_id` (`stock_id`),
  KEY `employee_id` (`employee_id`),
  CONSTRAINT `stock_sales_ibfk_1` FOREIGN KEY (`stock_id`) REFERENCES `stock` (`id`),
  CONSTRAINT `stock_sales_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_sales`
--

LOCK TABLES `stock_sales` WRITE;
/*!40000 ALTER TABLE `stock_sales` DISABLE KEYS */;
INSERT INTO `stock_sales` VALUES (2,1,1,300.00,300.00,'2025-07-22 21:15:39',1,NULL,NULL),(3,5,1,150.00,150.00,'2025-07-22 21:15:51',1,NULL,NULL),(4,5,2,150.00,300.00,'2025-07-20 09:16:00',1,NULL,NULL),(5,5,2,150.00,300.00,'2025-07-22 21:16:02',1,NULL,NULL),(6,2,2,200.00,400.00,'2025-07-22 21:16:23',2,NULL,NULL),(7,1,2,300.00,600.00,'2025-07-20 14:47:48',2,NULL,NULL),(8,5,2,150.00,300.00,'2025-07-22 21:16:40',2,NULL,NULL),(9,2,1,200.00,200.00,'2025-07-22 21:15:07',1,NULL,NULL),(10,4,7,100.00,700.00,'2025-07-22 21:16:53',2,NULL,NULL),(11,6,5,100.00,500.00,'2025-07-22 21:17:04',4,NULL,NULL),(12,1,1,300.00,300.00,'2025-07-22 21:23:39',3,NULL,NULL),(13,1,1,300.00,300.00,'2025-07-23 16:36:12',3,NULL,NULL),(14,1,1,300.00,300.00,'2025-07-23 16:36:32',4,NULL,NULL),(15,9,20,10.00,200.00,'2025-07-25 07:52:06',1,NULL,NULL),(16,2,3,200.00,600.00,'2025-07-25 12:53:14',4,NULL,NULL),(17,1,1,300.00,300.00,'2025-07-25 19:09:38',3,NULL,'Cash'),(18,2,2,200.00,400.00,'2025-07-25 19:19:51',2,NULL,'Till'),(19,4,2,100.00,200.00,'2025-07-25 19:36:35',4,NULL,'Till');
/*!40000 ALTER TABLE `stock_sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `role` enum('admin','staff','superadmin') NOT NULL DEFAULT 'staff',
  `auth_key` varchar(255) DEFAULT NULL,

  /* added this to enable or disable admin if they have paid their subscription */
  `status` ENUM('active', 'disabled') NOT NULL DEFAULT 'active';

  INSERT INTO users (username, email, password, auth_key, role, status)
VALUES
('super1', 'super1@example.com', '2025@cyber', 'b7e3a6d9a4f3e2f1c8d9a6e5b7c8d9f1', 'superadmin', 'active'),
('super2', 'super2@example.com', '2025@cyber', 'c1d2e3f4a5b6c7d8e9f0a1b2c3d4e5f6', 'superadmin', 'active');

  


  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (2,'admin','admin123','admin@example.com','2025-07-19 03:01:38','admin',NULL),(5,'Brian','admin123','dylanemaiko@gmail.com','2025-07-20 18:01:24','admin',NULL),(7,'edu','admin123','bethmumbi.bm@gmail.com','2025-07-20 18:26:11','admin',NULL),(9,'mum','user@123','user@gmail.com','2025-07-21 08:14:15','staff',NULL),(10,'kamum','kamum123','ohd@gmail.com','2025-07-22 21:41:39','staff',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-07-26 16:59:17


DROP TABLE IF EXISTS `stock_restock_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_restock_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `stock_id` int NOT NULL,
  `quantity_restocked` int NOT NULL,
  `restock_price` decimal(10,2) DEFAULT NULL,
  `restocked_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `stock_id` (`stock_id`),
  CONSTRAINT `stock_restock_log_ibfk_1` FOREIGN KEY (`stock_id`) REFERENCES `stock` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_restock_log`
--

LOCK TABLES `stock_restock_log` WRITE;
/*!40000 ALTER TABLE `stock_restock_log` DISABLE KEYS */;
INSERT INTO `stock_restock_log` VALUES (1,21,10,95.00,'2025-08-02 11:34:10'),(2,1,20,109.00,'2025-08-02 16:24:21'),(4,13,8,56.70,'2025-08-03 12:15:53');
/*!40000 ALTER TABLE `stock_restock_log` ENABLE KEYS */;
UNLOCK TABLES;

--
