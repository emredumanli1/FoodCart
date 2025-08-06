-- MySQL dump 10.13  Distrib 9.1.0, for macos14 (arm64)
--
-- Host: localhost    Database: foodcart
-- ------------------------------------------------------
-- Server version	9.1.0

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
-- Table structure for table `Item`
--

DROP TABLE IF EXISTS `Item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Item` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `calories` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Item`
--

LOCK TABLES `Item` WRITE;
/*!40000 ALTER TABLE `Item` DISABLE KEYS */;
INSERT INTO `Item` VALUES (1,'Burger',550),(2,'Fries',300),(3,'Cheese',100),(4,'PepperoniPizza',600),(5,'Soda',50),(6,'Kebab',700),(7,'Salad',150),(8,'Margharita Pizza',500),(9,'Spaghetti Bolognese',500),(10,'Margherita Pizza',300),(11,'Sushi Rolls',350),(12,'California Rolls',400),(13,'Tacos',250),(14,'Burrito',450),(15,'Beef Wellington',600),(16,'Croissant',200),(17,'Cheeseburger',550),(18,'Chicken Nuggets',300),(19,'Pad Thai',500),(20,'Green Curry',450),(21,'Cappuccino',150),(22,'Sandwich',300),(23,'Four Cheese Pizza',600),(24,'Butter Chicken',650),(25,'Lamb Curry',700),(26,'Vegan Burger',350),(27,'Vegan Pizza',400),(28,'Adana Kebab',600),(29,'Urfa Kebab',550),(30,'Ayran',50),(31,'Cola',70),(32,'Fanta',65),(33,'Water',0);
/*!40000 ALTER TABLE `Item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Menu`
--

DROP TABLE IF EXISTS `Menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `restaurant_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `restaurant_id` (`restaurant_id`),
  CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`restaurant_id`) REFERENCES `Restaurant` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Menu`
--

LOCK TABLES `Menu` WRITE;
/*!40000 ALTER TABLE `Menu` DISABLE KEYS */;
INSERT INTO `Menu` VALUES (1,'Classic Burger Menu',8.99,1),(2,'Cheeseburger Menu',9.99,1),(3,'Margherita Pizza Menu',12.99,2),(4,'Pepperoni Pizza Menu',13.99,2),(5,'Mixed Kebab',15.99,3),(6,'Spaghetti Bolognese Menu',12.99,4),(7,'Sushi Roll Menu',15.99,5),(8,'California Roll Menu',13.99,5),(9,'Taco Menu',8.99,6),(10,'Burrito Menu',10.99,6),(11,'Beef Wellington',25.99,7),(12,'Croissant Menu',3.99,7),(13,'King Menu',15.99,8),(14,'Chicken Nuggets',6.99,8),(15,'Pad Thai',11.99,9),(16,'Green Curry Menu',12.99,9),(17,'Cappuccino',4.99,10),(18,'Sandwich',5.99,10),(19,'Four Cheese Pizza',12.99,11),(20,'Butter Chicken Menu',14.99,12),(21,'Lamb Curry Menu',16.99,12),(22,'Vegan Burger Menu',10.99,13),(23,'Vegan Pizza Menu',12.99,13),(25,'Kebab Menu',10.99,3),(26,'Spicy Kebab Menu',10.99,3);
/*!40000 ALTER TABLE `Menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Menu_Item`
--

DROP TABLE IF EXISTS `Menu_Item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Menu_Item` (
  `menu_id` int NOT NULL,
  `item_id` int NOT NULL,
  PRIMARY KEY (`menu_id`,`item_id`),
  KEY `item_id` (`item_id`),
  CONSTRAINT `menu_item_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `Menu` (`id`),
  CONSTRAINT `menu_item_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `Item` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Menu_Item`
--

LOCK TABLES `Menu_Item` WRITE;
/*!40000 ALTER TABLE `Menu_Item` DISABLE KEYS */;
INSERT INTO `Menu_Item` VALUES (1,1),(2,1),(13,1),(1,2),(2,2),(13,2),(2,3),(4,5),(6,5),(5,6),(5,7),(3,8),(6,9),(7,11),(8,12),(9,13),(10,14),(11,15),(12,16),(13,17),(14,18),(15,19),(16,20),(17,21),(18,22),(19,23),(20,24),(21,25),(22,26),(23,27),(26,28),(25,29),(25,30),(26,30),(3,31),(4,31),(11,31),(13,31),(15,31),(19,31),(21,31),(3,32),(10,32),(14,32),(16,32),(20,32),(9,33),(12,33),(22,33),(23,33);
/*!40000 ALTER TABLE `Menu_Item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Order`
--

DROP TABLE IF EXISTS `Order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Order` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `restaurant_id` int NOT NULL,
  `status` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `restaurant_id` (`restaurant_id`),
  CONSTRAINT `order_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `User` (`id`),
  CONSTRAINT `order_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `Restaurant` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=116 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Order`
--

LOCK TABLES `Order` WRITE;
/*!40000 ALTER TABLE `Order` DISABLE KEYS */;
INSERT INTO `Order` VALUES (1,2,1,'waiting','2025-01-09 23:18:00'),(2,1,3,'delivered','2025-01-09 23:20:33'),(3,4,2,'delivered','2025-01-09 23:28:23'),(4,4,2,'canceled','2025-01-09 23:29:24'),(5,4,2,'waiting','2025-01-09 23:29:44'),(6,4,2,'waiting','2025-01-09 23:29:47'),(7,1,3,'waiting','2025-01-09 23:49:02'),(8,1,2,'delivered','2025-01-09 23:49:17'),(9,2,2,'waiting','2025-01-12 14:45:38'),(10,2,5,'canceled','2025-01-16 15:03:12'),(11,1,6,'waiting','2025-01-16 21:41:15'),(12,3,10,'waiting','2025-01-18 16:06:16'),(13,3,8,'canceled','2025-01-18 16:06:27'),(14,3,13,'delivered','2025-01-18 16:06:37'),(15,1,12,'delivered','2025-01-18 21:19:56'),(16,3,2,'canceled','2025-01-18 21:34:48'),(17,1,12,'delivered','2025-01-18 22:13:53'),(18,3,12,'delivered','2025-01-21 13:10:07'),(19,3,12,'delivered','2025-01-21 13:10:16'),(20,3,10,'waiting','2025-01-21 13:10:26'),(21,3,5,'canceled','2025-01-21 13:10:34'),(22,2,11,'waiting','2025-01-21 13:11:06'),(23,2,9,'delivered','2025-01-21 13:11:15'),(24,2,4,'delivered','2025-01-21 13:11:30'),(25,2,3,'canceled','2025-01-21 13:11:44'),(26,4,8,'delivered','2025-01-21 13:12:23'),(27,4,1,'waiting','2025-01-21 13:12:31'),(28,4,7,'waiting','2025-01-21 13:12:39'),(29,4,12,'waiting','2025-01-21 13:12:46'),(30,4,13,'delivered','2025-01-21 13:12:53'),(31,4,5,'waiting','2025-01-21 13:13:01'),(32,4,2,'canceled','2025-01-21 13:13:12'),(33,4,9,'delivered','2025-01-21 13:13:21'),(34,5,13,'delivered','2025-01-21 13:13:50'),(35,5,11,'waiting','2025-01-21 13:13:57'),(36,5,9,'canceled','2025-01-21 13:14:06'),(37,5,8,'delivered','2025-01-21 13:14:15'),(38,5,6,'waiting','2025-01-21 13:14:23'),(39,5,3,'canceled','2025-01-21 13:14:35'),(40,5,5,'delivered','2025-01-21 13:14:52'),(41,5,6,'waiting','2025-01-21 13:15:45'),(42,5,1,'waiting','2025-01-21 13:15:55'),(43,5,9,'canceled','2025-01-21 13:16:01'),(44,6,1,'waiting','2025-01-21 13:16:30'),(45,6,3,'canceled','2025-01-21 13:16:39'),(46,6,5,'waiting','2025-01-21 13:16:48'),(47,6,7,'waiting','2025-01-21 13:16:57'),(48,6,13,'delivered','2025-01-21 13:17:05'),(49,6,9,'canceled','2025-01-21 13:17:10'),(50,6,4,'delivered','2025-01-21 13:17:17'),(51,6,10,'waiting','2025-01-21 13:17:31'),(52,7,11,'waiting','2025-01-21 13:17:51'),(53,7,2,'waiting','2025-01-21 13:17:58'),(54,7,8,'canceled','2025-01-21 13:18:05'),(55,7,12,'waiting','2025-01-21 13:18:12'),(56,7,13,'canceled','2025-01-21 13:18:19'),(57,7,10,'waiting','2025-01-21 13:18:27'),(58,7,6,'waiting','2025-01-21 13:18:37'),(59,7,5,'waiting','2025-01-21 13:18:46'),(60,8,1,'waiting','2025-01-21 13:19:30'),(61,8,2,'canceled','2025-01-21 13:19:36'),(62,8,3,'waiting','2025-01-21 13:19:45'),(63,8,10,'waiting','2025-01-21 13:19:51'),(64,8,8,'waiting','2025-01-21 13:19:58'),(65,8,4,'canceled','2025-01-21 13:20:06'),(66,8,5,'delivered','2025-01-21 13:20:14'),(67,8,2,'delivered','2025-01-21 13:20:21'),(68,9,11,'waiting','2025-01-21 13:21:13'),(69,9,6,'waiting','2025-01-21 13:21:21'),(70,9,2,'waiting','2025-01-21 13:21:28'),(71,9,2,'delivered','2025-01-21 13:21:40'),(72,9,8,'delivered','2025-01-21 13:21:50'),(73,9,12,'canceled','2025-01-21 13:21:56'),(74,9,5,'waiting','2025-01-21 13:22:09'),(75,9,13,'canceled','2025-01-21 13:22:17'),(76,10,1,'waiting','2025-01-21 13:23:04'),(77,10,2,'waiting','2025-01-21 13:23:09'),(78,10,4,'waiting','2025-01-21 13:23:15'),(79,10,6,'waiting','2025-01-21 13:23:21'),(80,10,8,'waiting','2025-01-21 13:23:29'),(81,10,9,'waiting','2025-01-21 13:23:39'),(82,10,6,'waiting','2025-01-21 13:23:46'),(83,11,8,'delivered','2025-01-21 13:24:09'),(84,11,2,'canceled','2025-01-21 13:24:14'),(85,11,4,'canceled','2025-01-21 13:24:22'),(86,11,6,'waiting','2025-01-21 13:24:30'),(87,11,5,'delivered','2025-01-21 13:24:37'),(88,11,11,'waiting','2025-01-21 13:24:44'),(89,12,13,'waiting','2025-01-21 13:25:36'),(90,12,12,'waiting','2025-01-21 13:25:43'),(91,12,11,'waiting','2025-01-21 13:25:49'),(92,12,9,'delivered','2025-01-21 13:25:55'),(93,12,10,'waiting','2025-01-21 13:26:03'),(94,12,13,'waiting','2025-01-21 13:26:11'),(95,12,9,'waiting','2025-01-21 13:26:17'),(96,12,5,'delivered','2025-01-21 13:26:23'),(97,12,2,'waiting','2025-01-21 13:26:29'),(98,13,2,'delivered','2025-01-21 13:28:53'),(99,13,1,'waiting','2025-01-21 13:29:01'),(100,13,10,'waiting','2025-01-21 13:29:08'),(101,13,1,'waiting','2025-01-21 13:29:14'),(102,13,10,'waiting','2025-01-21 13:29:21'),(103,13,13,'delivered','2025-01-21 13:29:28'),(104,14,1,'waiting','2025-01-21 13:30:16'),(105,14,4,'waiting','2025-01-21 13:30:25'),(106,14,7,'waiting','2025-01-21 13:30:32'),(107,14,10,'waiting','2025-01-21 13:30:40'),(108,14,7,'waiting','2025-01-21 13:30:46'),(109,14,6,'waiting','2025-01-21 13:31:13'),(110,15,7,'waiting','2025-01-21 13:31:44'),(111,15,10,'waiting','2025-01-21 13:31:55'),(112,15,13,'waiting','2025-01-21 13:32:01'),(113,15,5,'waiting','2025-01-21 13:32:08'),(114,15,3,'delivered','2025-01-21 13:32:23'),(115,15,3,'waiting','2025-01-21 13:32:29');
/*!40000 ALTER TABLE `Order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Order_Menu`
--

DROP TABLE IF EXISTS `Order_Menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Order_Menu` (
  `order_id` int NOT NULL,
  `menu_id` int NOT NULL,
  `count` int NOT NULL,
  PRIMARY KEY (`order_id`,`menu_id`),
  KEY `menu_id` (`menu_id`),
  CONSTRAINT `order_menu_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `Order` (`id`),
  CONSTRAINT `order_menu_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `Menu` (`id`),
  CONSTRAINT `order_menu_chk_1` CHECK ((`count` > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Order_Menu`
--

LOCK TABLES `Order_Menu` WRITE;
/*!40000 ALTER TABLE `Order_Menu` DISABLE KEYS */;
INSERT INTO `Order_Menu` VALUES (1,1,1),(2,5,2),(3,3,2),(3,4,1),(4,3,2),(4,4,1),(5,3,2),(5,4,1),(6,3,2),(6,4,1),(7,5,3),(8,3,1),(9,3,3),(10,7,1),(10,8,3),(11,9,4),(11,10,1),(12,17,1),(12,18,2),(13,13,1),(14,23,3),(15,20,2),(15,21,1),(16,3,2),(17,20,2),(18,20,3),(19,20,1),(19,21,2),(20,17,1),(20,18,1),(21,7,1),(22,19,2),(23,15,1),(23,16,3),(24,6,2),(25,5,2),(26,14,2),(27,1,1),(28,11,2),(28,12,1),(29,21,4),(30,22,3),(30,23,1),(31,7,2),(32,4,2),(33,15,2),(33,16,4),(34,22,2),(34,23,1),(35,19,2),(36,15,3),(36,16,1),(37,13,1),(37,14,1),(38,9,1),(38,10,1),(39,25,2),(39,26,1),(40,8,2),(41,9,3),(42,2,3),(43,16,1),(44,1,1),(45,5,1),(45,25,1),(45,26,1),(46,7,1),(46,8,1),(47,11,2),(47,12,1),(48,22,2),(48,23,1),(49,15,2),(50,6,3),(51,17,2),(51,18,1),(52,19,2),(53,3,2),(53,4,2),(54,13,2),(55,20,2),(56,22,3),(57,17,5),(58,10,2),(59,7,3),(59,8,3),(60,1,2),(60,2,2),(61,3,3),(62,5,1),(62,25,4),(63,17,3),(64,14,3),(65,6,2),(66,7,3),(67,3,2),(68,19,4),(69,9,2),(69,10,1),(70,3,2),(70,4,1),(71,3,2),(72,13,3),(73,21,2),(74,7,5),(74,8,1),(75,22,2),(75,23,1),(76,1,2),(77,3,2),(78,6,1),(79,9,1),(79,10,1),(80,13,2),(80,14,1),(81,15,2),(81,16,1),(82,9,2),(83,13,2),(83,14,1),(84,3,2),(85,6,1),(86,9,2),(86,10,1),(87,7,2),(88,19,2),(89,22,2),(89,23,1),(90,20,1),(90,21,1),(91,19,2),(92,15,2),(93,17,2),(93,18,2),(94,22,3),(95,16,1),(96,8,2),(97,3,1),(98,3,2),(98,4,1),(99,1,3),(99,2,1),(100,17,2),(100,18,2),(101,1,4),(102,17,2),(103,22,1),(103,23,1),(104,1,3),(105,6,3),(106,11,2),(107,17,1),(107,18,1),(108,11,1),(108,12,1),(109,9,1),(109,10,1),(110,11,3),(111,17,3),(111,18,1),(112,23,2),(113,7,1),(113,8,3),(114,5,2),(114,25,1),(114,26,1),(115,5,3);
/*!40000 ALTER TABLE `Order_Menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `Restaurant`
--

DROP TABLE IF EXISTS `Restaurant`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `Restaurant` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `Restaurant`
--

LOCK TABLES `Restaurant` WRITE;
/*!40000 ALTER TABLE `Restaurant` DISABLE KEYS */;
INSERT INTO `Restaurant` VALUES (1,'Tasty Stop','Fast Food'),(2,'Pizza Paradise','Italian'),(3,'Kebab Palace','Turkish'),(4,'The Italian Place','Italian'),(5,'Sushi World','Japanese'),(6,'Taco Haven','Mexican'),(7,'Bistro 101','French'),(8,'Burger King','American'),(9,'Spicy Thai','Thai'),(10,'Café Delight','Café'),(11,'Pizza Palace','Italian'),(12,'Curry House','Indian'),(13,'Vegan Corner','Vegan');
/*!40000 ALTER TABLE `Restaurant` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `User`
--

DROP TABLE IF EXISTS `User`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `User` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `User`
--

LOCK TABLES `User` WRITE;
/*!40000 ALTER TABLE `User` DISABLE KEYS */;
INSERT INTO `User` VALUES (1,'Alice','pass123'),(2,'Bob','pass123'),(3,'Charlie','pass123'),(4,'David','pass123'),(5,'Eve','pass123'),(6,'Frank','pass123'),(7,'Grace','pass123'),(8,'Heidi','pass123'),(9,'Ivan','pass123'),(10,'Judy','pass123'),(11,'Mallory','pass123'),(12,'Oscar','pass123'),(13,'Peggy','pass123'),(14,'Sybil','pass123'),(15,'Trent','pass123');
/*!40000 ALTER TABLE `User` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `User_Restaurant`
--

DROP TABLE IF EXISTS `User_Restaurant`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `User_Restaurant` (
  `user_id` int NOT NULL,
  `restaurant_id` int NOT NULL,
  PRIMARY KEY (`user_id`,`restaurant_id`),
  KEY `restaurant_id` (`restaurant_id`),
  CONSTRAINT `user_restaurant_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `User` (`id`),
  CONSTRAINT `user_restaurant_ibfk_2` FOREIGN KEY (`restaurant_id`) REFERENCES `Restaurant` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `User_Restaurant`
--

LOCK TABLES `User_Restaurant` WRITE;
/*!40000 ALTER TABLE `User_Restaurant` DISABLE KEYS */;
INSERT INTO `User_Restaurant` VALUES (1,2),(6,3),(10,4),(2,5),(12,8),(5,9),(14,12),(9,13);
/*!40000 ALTER TABLE `User_Restaurant` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-01-21 14:35:30
