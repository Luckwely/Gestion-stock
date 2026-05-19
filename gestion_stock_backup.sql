-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: gestion_stock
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
-- Table structure for table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `inCorbeille` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorie`
--

LOCK TABLES `categorie` WRITE;
/*!40000 ALTER TABLE `categorie` DISABLE KEYS */;
INSERT INTO `categorie` VALUES (7,'Téléphones','Smartphones Android, iPhones et téléphones à touches.','2026-03-02 15:08:11',0),(8,'Accessoires','Chargeurs, coques, protections d\'écran et câbles USB.','2026-03-02 15:08:21',0),(9,'Audio','Écouteurs sans fil, casques Bluetooth et enceintes nomades.','2026-03-02 15:08:32',0),(10,'Objets Connectés','Montres intelligentes, bracelets fitness et domotique.','2026-03-02 15:08:44',0),(11,'Informatique','Ordinateurs portables, tablettes et périphériques (souris, claviers).','2026-03-02 15:09:22',0);
/*!40000 ALTER TABLE `categorie` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client`
--

DROP TABLE IF EXISTS `client`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `client` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `adresse` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_location` int NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_guest` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client`
--

LOCK TABLES `client` WRITE;
/*!40000 ALTER TABLE `client` DISABLE KEYS */;
INSERT INTO `client` VALUES (11,'John','john@gmail.com','034 85 962 12','Itaosy',2,'2026-03-02 16:09:55',1),(12,'Nathalie','nathalie@gmail.com','034 45 789 52','Itaosy',1,'2026-03-02 16:10:59',1),(13,'Narcisse','narcisse@gmail.com','032 45 789 56','Ampefiloha',1,'2026-03-02 16:11:46',0),(14,'Phil','philber@gmail.com','032 45 795 20','Andavamamba',2,'2026-03-02 16:12:58',0),(15,'Keth','Keth@gmail.com','032 45 789 63','Ampatsakana',2,'2026-03-02 16:14:45',0),(16,'Pascal','pascal@gmail.com','032 45 789 35','Ankorondrano',1,'2026-03-02 16:15:25',0),(17,'Willy','willy@gmail.com','033 45 789 63','Anjezika',2,'2026-03-02 16:17:51',1),(18,'Noah','noah@gmail.com','032 45 789 32','Ampasika',2,'2026-03-02 16:18:53',1);
/*!40000 ALTER TABLE `client` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `commade`
--

DROP TABLE IF EXISTS `commade`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commade` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_client` bigint DEFAULT NULL,
  `id_location` int NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commade`
--

LOCK TABLES `commade` WRITE;
/*!40000 ALTER TABLE `commade` DISABLE KEYS */;
INSERT INTO `commade` VALUES (67,11,2,'2026-02-26 16:09:55'),(68,12,1,'2026-02-26 16:10:59'),(69,13,1,'2026-02-27 16:11:49'),(70,13,1,'2026-03-02 16:13:01'),(71,13,1,'2026-03-01 16:16:05'),(72,15,2,'2026-02-27 16:16:24'),(73,17,2,'2026-03-01 16:17:51'),(74,18,2,'2026-03-02 16:18:53');
/*!40000 ALTER TABLE `commade` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `commande_produit`
--

DROP TABLE IF EXISTS `commande_produit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `commande_produit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_produit` int NOT NULL,
  `id_commande` int NOT NULL,
  `quantite` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commande_produit`
--

LOCK TABLES `commande_produit` WRITE;
/*!40000 ALTER TABLE `commande_produit` DISABLE KEYS */;
INSERT INTO `commande_produit` VALUES (40,62,67,2),(41,58,68,1),(42,56,69,1),(43,64,69,1),(44,58,70,3),(45,56,71,1),(46,57,72,1),(47,66,72,1),(48,57,72,1),(49,59,73,2),(50,54,74,1),(51,59,74,2);
/*!40000 ALTER TABLE `commande_produit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employer`
--

DROP TABLE IF EXISTS `employer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employer` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role` enum('superAdmin','admin','magasinier') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'magasinier',
  `id_location` int NOT NULL,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `inCorbeille` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employer`
--

LOCK TABLES `employer` WRITE;
/*!40000 ALTER TABLE `employer` DISABLE KEYS */;
INSERT INTO `employer` VALUES (2,'superAdmin',1,'Luc','superAdmin@gmail.com','$2y$10$TiWn7fjM65mGFvoVdzppbOljFtDSXo6ycnJbZteQjDgsIjpAk1WBe','2026-01-24 18:08:32',0),(8,'admin',1,'Nary','nary@gmail.com','$2y$10$P8KsKuThLjNhCp0Vd0c3veOMpMLqSNzI/IUb7AkMJlwfw7O01tT16','2026-02-24 14:54:11',0),(9,'magasinier',1,'Jean','Jean@gmail.com','$2y$10$hAhDqSSbhpu9s37VMLGLze82HE.SqNT4iBq/M8hkfF281BDnKjbj6','2026-02-24 14:55:59',0),(10,'magasinier',2,'Josoa','josoa@gmail.com','$2y$10$R15N.yrrO/XhFbu7r9maYuzzDQz3ynVdJdK42uwBT5AtV8vKSR05q','2026-02-24 15:05:33',0),(11,'admin',2,'Willy','willy@gmail.com','$2y$10$MNHF5DBICbOUzSY1tydR6.ShQF0DwwThNe5/OeZT7drPwQKOq22kC','2026-02-24 15:07:49',0);
/*!40000 ALTER TABLE `employer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fournisseur`
--

DROP TABLE IF EXISTS `fournisseur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fournisseur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `telephone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `inCorbeille` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fournisseur`
--

LOCK TABLES `fournisseur` WRITE;
/*!40000 ALTER TABLE `fournisseur` DISABLE KEYS */;
INSERT INTO `fournisseur` VALUES (9,'Mada Tech Import','contact@madatech.mg','+261 34 11 222 33','Enceinte Galaxy, Andraharo, Antananarivo 101','2026-03-02 15:10:45',0),(10,'Imerina Distribution','ventes@imerina-distrib.mg','+261 32 44 555 66','Lot II Y 45, Ivandry, Antananarivo 101','2026-03-02 15:11:00',0),(11,'E-Vaka Electronics','info@evaka.mg','+261 33 77 888 99','Rue de la Paix, Behoririka, Antananarivo 101','2026-03-02 15:11:16',0),(12,'Grand Port Grossiste','tamatave@gpg.mg','+261 20 53 312 45','Boulevard Joffre, Toamasina 501','2026-03-02 15:11:34',0),(13,'Tanà Accessoires','admin@tana-acc.mg','+261 34 00 111 22','Près du Leader Price, Ankorondrano, Antananarivo 101','2026-03-02 15:11:49',0);
/*!40000 ALTER TABLE `fournisseur` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `location`
--

DROP TABLE IF EXISTS `location`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `location` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `location`
--

LOCK TABLES `location` WRITE;
/*!40000 ALTER TABLE `location` DISABLE KEYS */;
INSERT INTO `location` VALUES (1,'Analakely','2026-01-27 09:35:05'),(2,'Tanjombato','2026-01-27 09:35:05');
/*!40000 ALTER TABLE `location` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produit`
--

DROP TABLE IF EXISTS `produit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_categorie` bigint NOT NULL,
  `id_fournisseur` int NOT NULL,
  `prix` bigint NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produit`
--

LOCK TABLES `produit` WRITE;
/*!40000 ALTER TABLE `produit` DISABLE KEYS */;
INSERT INTO `produit` VALUES (54,'Itel IT5606','itel-5606_20260302_145218.jpg',7,9,57500,'2026-03-02 15:52:18'),(55,'ZTE Blade A36','ZTE Blade A36_20260302_145308.webp',7,9,269000,'2026-03-02 15:53:08'),(56,'Samsung Galaxy A06','Samsung Galaxy A06_20260302_145345.jpg',7,9,521000,'2026-03-02 15:53:45'),(57,'Nokia 105','Nokia 105 (2024)_20260302_145419.webp',7,9,104000,'2026-03-02 15:54:19'),(58,'Câble USB-C Rampow 1m','Câble USB-C Rampow 1m_20260302_145530.jpg',8,13,10000,'2026-03-02 15:55:30'),(59,'Protection Écran Verre Trempé','Protection Écran Verre Trempé_20260302_145612.jpg',8,13,12000,'2026-03-02 15:56:12'),(60,'Chargeur Secteur 20W','Chargeur Secteur 20W_20260302_145658.webp',8,13,20000,'2026-03-02 15:56:58'),(61,'Power Bank Itel 20000 mAh','ItelStar200_20260302_145746.webp',8,13,50000,'2026-03-02 15:57:46'),(62,'Écouteurs JBL Tune 110','auriculares_jbl_tune_110_in_ear_010_ad_l_20260302_145839.jpg',9,11,8000,'2026-03-02 15:58:39'),(63,'Casque Filaire Philips SHL','Philips-SHL4005_L2_1200_20260302_145939.webp',9,11,60000,'2026-03-02 15:59:39'),(64,'Écouteurs Bluetooth Lenovo XT88','Écouteurs Bluetooth Lenovo XT88_20260302_150014.webp',9,11,30000,'2026-03-02 16:00:14'),(65,'Mini Enceinte Bluetooth RGB','Mini-Enceinte-Bluetooth-RGB_20260302_150202.jpg',9,11,20000,'2026-03-02 16:02:02'),(66,'Souris Filaire USB Standard','Souris Filaire USB Standard_20260302_150245.jpg',11,10,15000,'2026-03-02 16:02:45'),(67,'Clavier Mécanique Gaming','Clavier Mécanique Gaming_20260302_150318.jpg',11,10,60000,'2026-03-02 16:03:18'),(68,'Montre Connectée Konrow','Montre Connectée Konrow_20260302_150502.webp',10,12,100000,'2026-03-02 16:05:02'),(69,'Smartwatch Blackview R30','Smartwatch Blackview R30_20260302_150548.jpg',10,12,110000,'2026-03-02 16:05:48'),(70,'Dizo Watch 2 Sports','Dizo-Watch-2-Sports_20260302_150720.jpg',10,12,105000,'2026-03-02 16:07:20'),(71,'Ampoule Connectée Tapo Wifi','Ampoule Connectée Tapo Wifi_20260302_150802.jpg',10,12,50000,'2026-03-02 16:08:02');
/*!40000 ALTER TABLE `produit` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock`
--

DROP TABLE IF EXISTS `stock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_produit` int NOT NULL,
  `id_location` int NOT NULL,
  `quantite` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock`
--

LOCK TABLES `stock` WRITE;
/*!40000 ALTER TABLE `stock` DISABLE KEYS */;
INSERT INTO `stock` VALUES (41,54,2,19),(42,55,1,15),(43,56,1,8),(44,57,2,23),(45,58,1,26),(46,59,2,46),(47,60,1,20),(48,61,2,10),(49,62,2,13),(50,63,1,10),(51,64,1,19),(52,65,2,20),(53,66,2,19),(54,67,1,10),(55,68,1,5),(56,69,1,5),(57,70,2,5),(58,71,2,10);
/*!40000 ALTER TABLE `stock` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-03-02 17:32:20
