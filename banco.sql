/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: pratiques_usuarios
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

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
-- Current Database: `pratiques_usuarios`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `pratiques_usuarios` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `pratiques_usuarios`;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `codigo` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `interesses` text DEFAULT NULL,
  `login` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`codigo`),
  UNIQUE KEY `login` (`login`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES
(5,'1','Programação','1','$2y$12$qacrF1qbBQ0qaxmleIoVgOmfPzgBZALU8sLWqRf5PHPy8hvBjLUpS',NULL),
(6,'2','Banco de Dados','2','$2y$12$N1HzTiR7UrFxuyT94QYiIuetfjpeA4oy16CXLQ9RWw/rALvMJhVha',NULL),
(7,'3','Redes','3','$2y$12$EeotJ77AASP2zSnb8AOF/uHK4qaiPm97KgjiaTP0MVNEgF4I6je8e',NULL),
(8,'4','Design','4','$2y$12$8lN.x5hg41f4/zhA49Z7Seo0mPR33JnFjOkT./OGMsw8/i9d/kMjq',NULL),
(9,'5','Segurança','5','$2y$12$PRVtcNd8bQrwXT926VHDU.VW25FXklLssPk67ktZk5iTdDc5BKLPy',NULL),
(10,'6','Inteligência Artificial','6','$2y$12$qld4XMLQAAFWdY8sYIzsJulfhu5JCIAiWVC.b3tulobcu1Lz9GdNi',NULL),
(11,'7','Games','7','$2y$12$JDIbJZErDHTmAnn5qVye.OGgyrg38uZMGRmTS7bixYyzjx92OitWS',NULL),
(12,'8','Robótica','8','$2y$12$Kaj0zgcPt0lUAl.jugDj..zDPhMB4izbDm1jgEFUWPYXdkJuuPFPS',NULL),
(13,'9','Programação, Redes','9','$2y$12$Yls1rKe2pN9QKczmcDWe6.dZUNKC904YPHkXOWCL3x0nvq8hMrDZm',NULL),
(14,'10','Banco de Dados, Segurança','10','$2y$12$KFAEh/0W0.rw9.ktU1c/Zufz6h1HaPA9PvIGktXou7FnsATKIEqdG',NULL);
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 23:31:56
