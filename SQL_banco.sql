CREATE DATABASE  IF NOT EXISTS `gestao_financeira` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `gestao_financeira`;
-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: localhost    Database: gestao_financeira
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `caixa`
--

DROP TABLE IF EXISTS `caixa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `caixa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `dinheiro` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `caixa`
--

LOCK TABLES `caixa` WRITE;
/*!40000 ALTER TABLE `caixa` DISABLE KEYS */;
INSERT INTO `caixa` VALUES (1,51212);
/*!40000 ALTER TABLE `caixa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clientes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(200) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `email` varchar(60) NOT NULL,
  `endereco` varchar(400) NOT NULL,
  `site` varchar(200) NOT NULL,
  `telefone` varchar(14) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES (24,'Lucas Oliveira de Campos','548.749.650-41','lucas@gmail.com','rua, 45 - Vila, Cidade','www.lucas.com.br','(12)31231-2321'),(25,'Julia Campos Almeida','498.704.512-30','julia@hotmail.com','Av. Morumbi, 8076','www.julia.com.br','(21)54987-5444'),(26,'Manoela de Assis','122.489.745-66','manu@gmail.com','atlantida sul','www.atlantida.com.br','(12)35645-6566'),(27,'Carlos joaquim','446.545.654-64','carlos@icloud.com','julio renner 548','www.carlos.com.br','(12)35645-6465'),(28,'Monica','264.810.054-79','monica@gmail.com','joao pessoa 1208','www.monica.com.br','(15)48794-5441');
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `despesas`
--

DROP TABLE IF EXISTS `despesas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `despesas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cliente` varchar(500) NOT NULL,
  `valor` int NOT NULL,
  `data_vencimento` date NOT NULL,
  `nome` varchar(500) NOT NULL,
  `data_pagamento` datetime DEFAULT NULL,
  `pagar` int NOT NULL,
  `tipo_conta` varchar(10) NOT NULL,
  `comprovante` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `despesas`
--

LOCK TABLES `despesas` WRITE;
/*!40000 ALTER TABLE `despesas` DISABLE KEYS */;
INSERT INTO `despesas` VALUES (56,'Materiais de instalação e construção - 18.794.012/4598-44',15041,'2018-12-27','Reforma','2018-12-16 00:00:00',1,'1',NULL),(60,'Manoela de Assis - 122.489.745-66',5700,'2018-12-31','Galax s9','2018-12-17 00:00:00',1,'2',NULL),(61,'Celulares Importados e acessorios - 56.498.787/9889-89',132132,'2018-12-01','Galax s9','2018-12-17 00:00:00',1,'1',NULL),(62,'Celulares Importados e acessorios - 56.498.787/9889-89',123123,'2019-04-23','Galax s9 plus','2026-02-02 22:24:33',1,'1',NULL),(63,'Monica luiza dos santos - 264.810.054-79',1500,'2019-03-21','Caixa de som ','2018-12-17 00:00:00',1,'2',NULL),(64,'Computadores e aparelho eletronicos - 44.689.745/1201-22',132,'2018-12-04','asd','0000-00-00 00:00:00',0,'1',NULL),(65,'Manoela de Assis - 122.489.745-66',12331,'2018-12-31','asdas','2026-02-02 22:27:18',1,'2',NULL),(66,'Materiais de instalação e construção - 18.794.012/4598-44',123,'2026-02-04','teste',NULL,0,'1',NULL),(67,'Celulares Importados e acessorios - 56.498.787/9889-89',777,'2026-02-24','teste',NULL,0,'1',NULL),(68,'Celulares Importados e acessorios - 56.498.787/9889-89',987,'2026-06-29','outro celular',NULL,0,'1',NULL),(69,'Manoela de Assis - 122.489.745-66',665,'2026-02-02','pix','2026-02-02 00:00:00',1,'2',NULL),(70,'Lucas Oliveira de Campos - 548.749.650-41',3222,'2026-02-19','pix novo','2026-02-19 00:00:00',1,'2',NULL),(71,'Monica luiza dos santos - 264.810.054-79',873,'2026-02-26','Divida','2026-02-26 00:00:00',1,'2',NULL),(72,'Monica luiza dos santos - 264.810.054-79',123,'2026-02-11','pix','2026-02-11 00:00:00',1,'2',NULL),(73,'Monica luiza dos santos - 264.810.054-79',333,'2026-02-26','teste',NULL,0,'2',NULL);
/*!40000 ALTER TABLE `despesas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fornecedores`
--

DROP TABLE IF EXISTS `fornecedores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fornecedores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(200) NOT NULL,
  `cnpj` varchar(18) NOT NULL,
  `email` varchar(60) NOT NULL,
  `endereco` varchar(400) NOT NULL,
  `site` varchar(200) NOT NULL,
  `telefone` varchar(14) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fornecedores`
--

LOCK TABLES `fornecedores` WRITE;
/*!40000 ALTER TABLE `fornecedores` DISABLE KEYS */;
INSERT INTO `fornecedores` VALUES (33,'Materiais de instalação e construção','18.794.012/4598-44','construcao@materiais.com','Assis Brasil 3535 - Porto Alegre','www.construcao.com.br','(51)98754-6804'),(34,'Computadores e aparelho eletronicos','44.689.745/1201-22','pc@computadores.com','Machado de Assis 291 - Porto Alegre','www.pc.com.br','(45)87945-6412'),(35,'Celulares Importados e acessorios','56.498.787/9889-89','celular@importados.com','Av paulista 12341 - sp','www.importados.com.br','(21)65497-4211'),(36,'fornecedor teste','12.312.312/3123-12','forn@forn.com','eqweqw','qeqwe','(12)31231-2312');
/*!40000 ALTER TABLE `fornecedores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `idusuario` int NOT NULL,
  `data` datetime NOT NULL,
  `acao` varchar(500) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` VALUES (30,2,'2018-12-16 00:00:00','cadastro de fornecedor Materiais de instalação e construção'),(31,2,'2018-12-16 00:00:00','cadastro de contas a pagar Reforma'),(32,2,'2018-12-16 00:00:00','cadastro de cliente Lucas Oliveira de Campos'),(33,2,'2018-12-16 00:00:00','cadastro de contas a receber Computador'),(34,2,'2018-12-16 00:00:00','cadastro de fornecedor Computadores e aparelho eletronicos'),(35,2,'2018-12-16 00:00:00','cadastro de contas a pagar qwe'),(36,2,'2018-12-16 00:00:00','pagar conta 57'),(37,2,'2018-12-16 00:00:00','pagar conta 56'),(38,2,'2018-12-16 00:00:00','O usuario2Joao pagou a conta id=58 e Nome=qwe'),(47,2,'2018-12-17 12:28:06','cadastro de usuario administrador'),(48,11,'2018-12-17 12:30:12','cadastro de cliente Monica luiza dos santos'),(49,11,'2018-12-17 12:32:47','cadastro de contas a receber Caixa de som '),(50,11,'2018-12-17 12:52:41','ajuste de caixa adicionou 2500'),(51,11,'2018-12-17 12:55:00','ajuste de caixa adicionou 12'),(52,11,'2018-12-17 12:55:09','ajuste de caixa removeu 12'),(53,2,'2018-12-17 12:56:10','O usuario Joao pagou a conta 59 dasd'),(54,2,'2018-12-17 13:06:02','editar despesa 59'),(55,2,'2018-12-17 13:06:37','editar despesa '),(56,2,'2018-12-17 13:08:44','editar despesa 57'),(57,2,'2018-12-17 13:12:27','editar despesa 57'),(58,2,'2018-12-17 13:14:27','editar despesa 58'),(59,2,'2018-12-17 13:34:48','O usuario Joao pagou a conta 61 Galax s9'),(60,2,'2018-12-17 13:35:27','ajuste de caixa adicionou 124608'),(61,2,'2018-12-17 13:35:36','ajuste de caixa adicionou 1'),(62,2,'2018-12-17 16:43:16','ajuste de caixa removeu 1'),(63,2,'2018-12-17 16:44:54','ajuste de caixa adicionou 2'),(64,2,'2018-12-17 16:45:01','ajuste de caixa removeu 1'),(65,2,'2018-12-17 16:45:26','ajuste de caixa removeu 1'),(66,2,'2018-12-17 16:45:32','ajuste de caixa adicionou 123123'),(67,2,'2018-12-17 16:45:56','ajuste de caixa removeu 2'),(68,2,'2018-12-17 16:46:16','ajuste de caixa removeu 123'),(69,2,'2018-12-17 16:47:30','ajuste de caixa removeu 122998'),(70,2,'2018-12-17 16:55:50','O usuario Joao recebeu a conta 63 Caixa de som '),(71,2,'2018-12-17 16:55:58','O usuario Joao recebeu a conta 60 Galax s9'),(72,2,'2018-12-17 17:07:06','ajuste de caixa adicionou 154804'),(73,2,'2018-12-17 21:07:08','ajuste de caixa removeu 1'),(74,2,'2018-12-17 21:08:07','cadastro de contas a pagar asd'),(75,2,'2018-12-17 21:08:59','cadastro de contas a receber asdas'),(76,2,'2018-12-17 21:12:49','cadastro de usuario bruno'),(77,2,'2026-02-02 21:09:06','cadastro de contas a pagar teste'),(78,2,'2026-02-02 21:10:03','cadastro de contas a pagar teste'),(79,2,'2026-02-02 21:13:49','cadastro de contas a pagar outro celular'),(80,2,'2026-02-02 21:15:34','cadastro de contas a receber pix'),(81,2,'2026-02-02 21:18:20','cadastro de contas a receber pix novo'),(82,2,'2026-02-02 21:18:33','ajuste de caixa adicionou 1'),(83,2,'2026-02-02 21:18:55','cadastro de cliente Cliente teste'),(84,2,'2026-02-02 21:19:27','cadastro de fornecedor fornecedor teste'),(85,2,'2026-02-02 21:19:57','cadastro de usuario usuario jao'),(86,2,'2026-02-02 21:35:44','cadastro de usuario usuario lol'),(87,2,'2026-02-02 22:24:33','O usuario Joao pagou a conta 62 Galax s9 plus'),(88,2,'2026-02-02 22:27:18','O usuario Joao recebeu a conta 65 asdas'),(89,2,'2026-02-02 22:28:00','cadastro de contas a receber Divida'),(90,2,'2026-02-02 22:28:22','cadastro de contas a receber pix'),(91,2,'2026-02-02 22:31:20','cadastro de contas a receber teste');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(200) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `email` varchar(60) NOT NULL,
  `endereco` varchar(400) NOT NULL,
  `senha` varchar(80) NOT NULL,
  `telefone` varchar(14) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (2,'Joao','097.487.549-78','teste@teste.com','asd asd qwe zxc','$2y$10$B.D7QS9NmEbWfdFpAeltaO2ZrToqwe87asedLD5KwqhQS8O5/djX.','(71)987849654'),(13,'usuario jao','123.123.123-12','jao@gmail.com','qweqweq','$2y$10$yCQml3qU.pnIWxNKKXJNGu8Oxq7ZrBsqjqfOP5c5FmTH.U4oN8Qrm','(12)31231-2312'),(14,'usuario lol','123.123.123-12','lol@gmail.com','123123123','$2y$10$Q/i0sN7a1uKRmpEPqwcDReD.bzavhd.z2GtiIi4/IJ/RBuRLvwM2G','(12)31231-2312');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'gestao_financeira'
--

--
-- Dumping routines for database 'gestao_financeira'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
