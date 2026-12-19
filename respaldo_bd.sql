-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: sigac_php
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.24.04.3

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
-- Current Database: `sigac_php`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `sigac_php` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `sigac_php`;

--
-- Table structure for table `auditoria_logs`
--

DROP TABLE IF EXISTS `auditoria_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auditoria_logs` (
  `id_log` bigint NOT NULL AUTO_INCREMENT,
  `tabla_afectada` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_registro` int NOT NULL,
  `accion` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `valores_anteriores` json DEFAULT NULL,
  `valores_nuevos` json DEFAULT NULL,
  `usuario_id` int DEFAULT NULL,
  `ip_origen` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_hora` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  KEY `idx_auditoria_tabla_reg` (`tabla_afectada`,`id_registro`),
  KEY `idx_auditoria_usuario` (`usuario_id`),
  KEY `idx_auditoria_fecha` (`fecha_hora`),
  CONSTRAINT `auditoria_logs_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_auditoria_accion` CHECK ((`accion` in (_utf8mb4'INSERT',_utf8mb4'UPDATE',_utf8mb4'DELETE')))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auditoria_logs`
--

LOCK TABLES `auditoria_logs` WRITE;
/*!40000 ALTER TABLE `auditoria_logs` DISABLE KEYS */;
INSERT INTO `auditoria_logs` VALUES (1,'tipos_comunicacion',8,'DELETE','{\"activo\": 1, \"codigo\": \"SOL_GEN\", \"nombre\": \"Solicitud General Comunitaria\", \"created_at\": \"2026-11-01 20:10:33\", \"deleted_at\": null, \"updated_at\": null, \"modulo_aplicable\": \"TODOS\", \"id_tipo_comunicacion\": 8}',NULL,NULL,'127.0.0.1','2026-11-02 00:16:01'),(2,'tipos_comunicacion',7,'DELETE','{\"activo\": 1, \"codigo\": \"AYU_ENS\", \"nombre\": \"Ayuda Social Técnica / Enseres\", \"created_at\": \"2026-11-01 20:10:33\", \"deleted_at\": null, \"updated_at\": null, \"modulo_aplicable\": \"AYUDAS\", \"id_tipo_comunicacion\": 7}',NULL,NULL,'127.0.0.1','2026-11-02 03:19:44'),(3,'tipos_comunicacion',6,'UPDATE','{\"activo\": 1, \"codigo\": \"AYU_MEDIC\", \"nombre\": \"Donación de Medicamentos\", \"created_at\": \"2026-11-01 20:10:33\", \"deleted_at\": null, \"updated_at\": null, \"modulo_aplicable\": \"AYUDAS\", \"id_tipo_comunicacion\": 6}','{\"activo\": 1, \"codigo\": \"AYU_MEDICO\", \"nombre\": \"Donación de Medicamentos\", \"modulo_aplicable\": \"AYUDAS\"}',NULL,'127.0.0.1','2026-11-02 03:29:45'),(4,'tipos_comunicacion',9,'INSERT',NULL,'{\"activo\": 1, \"codigo\": \"123\", \"nombre\": \"Hola\", \"modulo_aplicable\": \"AYUDAS\", \"id_tipo_comunicacion\": 9}',NULL,'127.0.0.1','2026-11-02 03:33:20');
/*!40000 ALTER TABLE `auditoria_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ayudas_sociales`
--

DROP TABLE IF EXISTS `ayudas_sociales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ayudas_sociales` (
  `id_ayuda` int NOT NULL AUTO_INCREMENT,
  `codigo_solicitud` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_solicitante` int NOT NULL,
  `id_departamento_ejecutor` int NOT NULL,
  `id_tipo_comunicacion` int NOT NULL,
  `id_prioridad` int NOT NULL,
  `id_estado` int NOT NULL,
  `asunto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `monto_solicitado_bs` decimal(14,2) NOT NULL DEFAULT '0.00',
  `monto_solicitado_usd` decimal(14,2) NOT NULL DEFAULT '0.00',
  `monto_aprobado_bs` decimal(14,2) NOT NULL DEFAULT '0.00',
  `monto_aprobado_usd` decimal(14,2) NOT NULL DEFAULT '0.00',
  `fecha_solicitud` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_ayuda`),
  UNIQUE KEY `codigo_solicitud` (`codigo_solicitud`),
  KEY `id_solicitante` (`id_solicitante`),
  KEY `id_departamento_ejecutor` (`id_departamento_ejecutor`),
  KEY `id_tipo_comunicacion` (`id_tipo_comunicacion`),
  KEY `id_prioridad` (`id_prioridad`),
  KEY `id_estado` (`id_estado`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `ayudas_sociales_ibfk_1` FOREIGN KEY (`id_solicitante`) REFERENCES `solicitantes` (`id_solicitante`),
  CONSTRAINT `ayudas_sociales_ibfk_2` FOREIGN KEY (`id_departamento_ejecutor`) REFERENCES `instituciones` (`id_institucion`),
  CONSTRAINT `ayudas_sociales_ibfk_3` FOREIGN KEY (`id_tipo_comunicacion`) REFERENCES `tipos_comunicacion` (`id_tipo_comunicacion`),
  CONSTRAINT `ayudas_sociales_ibfk_4` FOREIGN KEY (`id_prioridad`) REFERENCES `prioridades` (`id_prioridad`),
  CONSTRAINT `ayudas_sociales_ibfk_5` FOREIGN KEY (`id_estado`) REFERENCES `estados_ayudas` (`id_estado_ayuda`),
  CONSTRAINT `ayudas_sociales_ibfk_6` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `ayudas_sociales_ibfk_7` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `ayudas_sociales_ibfk_8` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_ayu_asunto` CHECK ((char_length(trim(`asunto`)) >= 3)),
  CONSTRAINT `chk_ayu_codigo` CHECK ((char_length(trim(`codigo_solicitud`)) >= 2)),
  CONSTRAINT `chk_ayu_montos_bs` CHECK (((`monto_solicitado_bs` >= 0.00) and (`monto_aprobado_bs` >= 0.00))),
  CONSTRAINT `chk_ayu_montos_usd` CHECK (((`monto_solicitado_usd` >= 0.00) and (`monto_aprobado_usd` >= 0.00)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ayudas_sociales`
--

LOCK TABLES `ayudas_sociales` WRITE;
/*!40000 ALTER TABLE `ayudas_sociales` DISABLE KEYS */;
/*!40000 ALTER TABLE `ayudas_sociales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ayudas_sociales_anexos`
--

DROP TABLE IF EXISTS `ayudas_sociales_anexos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ayudas_sociales_anexos` (
  `id_anexo` int NOT NULL AUTO_INCREMENT,
  `id_ayuda` int NOT NULL,
  `nombre_archivo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruta_archivo` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_mime` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tamano_bytes` bigint DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_anexo`),
  KEY `id_ayuda` (`id_ayuda`),
  KEY `created_by` (`created_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `ayudas_sociales_anexos_ibfk_1` FOREIGN KEY (`id_ayuda`) REFERENCES `ayudas_sociales` (`id_ayuda`) ON DELETE CASCADE,
  CONSTRAINT `ayudas_sociales_anexos_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `ayudas_sociales_anexos_ibfk_3` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ayudas_sociales_anexos`
--

LOCK TABLES `ayudas_sociales_anexos` WRITE;
/*!40000 ALTER TABLE `ayudas_sociales_anexos` DISABLE KEYS */;
/*!40000 ALTER TABLE `ayudas_sociales_anexos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ayudas_sociales_historial`
--

DROP TABLE IF EXISTS `ayudas_sociales_historial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ayudas_sociales_historial` (
  `id_historial` int NOT NULL AUTO_INCREMENT,
  `id_ayuda` int NOT NULL,
  `id_estado` int NOT NULL,
  `observacion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_usuario` int DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_historial`),
  KEY `id_ayuda` (`id_ayuda`),
  KEY `id_estado` (`id_estado`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `ayudas_sociales_historial_ibfk_1` FOREIGN KEY (`id_ayuda`) REFERENCES `ayudas_sociales` (`id_ayuda`) ON DELETE CASCADE,
  CONSTRAINT `ayudas_sociales_historial_ibfk_2` FOREIGN KEY (`id_estado`) REFERENCES `estados_ayudas` (`id_estado_ayuda`),
  CONSTRAINT `ayudas_sociales_historial_ibfk_3` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ayudas_sociales_historial`
--

LOCK TABLES `ayudas_sociales_historial` WRITE;
/*!40000 ALTER TABLE `ayudas_sociales_historial` DISABLE KEYS */;
/*!40000 ALTER TABLE `ayudas_sociales_historial` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comunicaciones_externas`
--

DROP TABLE IF EXISTS `comunicaciones_externas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comunicaciones_externas` (
  `id_comunicacion_externa` int NOT NULL AUTO_INCREMENT,
  `nro_oficio` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_direccion` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ENTRANTE',
  `id_institucion_externa` int NOT NULL,
  `id_departamento_interno` int NOT NULL,
  `id_tipo_comunicacion` int NOT NULL,
  `id_prioridad` int NOT NULL,
  `id_estado` int NOT NULL,
  `asunto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_documento` date NOT NULL,
  `persona_contacto` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono_contacto` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_comunicacion_externa`),
  KEY `id_institucion_externa` (`id_institucion_externa`),
  KEY `id_departamento_interno` (`id_departamento_interno`),
  KEY `id_tipo_comunicacion` (`id_tipo_comunicacion`),
  KEY `id_prioridad` (`id_prioridad`),
  KEY `id_estado` (`id_estado`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `comunicaciones_externas_ibfk_1` FOREIGN KEY (`id_institucion_externa`) REFERENCES `instituciones` (`id_institucion`),
  CONSTRAINT `comunicaciones_externas_ibfk_2` FOREIGN KEY (`id_departamento_interno`) REFERENCES `instituciones` (`id_institucion`),
  CONSTRAINT `comunicaciones_externas_ibfk_3` FOREIGN KEY (`id_tipo_comunicacion`) REFERENCES `tipos_comunicacion` (`id_tipo_comunicacion`),
  CONSTRAINT `comunicaciones_externas_ibfk_4` FOREIGN KEY (`id_prioridad`) REFERENCES `prioridades` (`id_prioridad`),
  CONSTRAINT `comunicaciones_externas_ibfk_5` FOREIGN KEY (`id_estado`) REFERENCES `estados_comunicaciones_externas` (`id_estado_externo`),
  CONSTRAINT `comunicaciones_externas_ibfk_6` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `comunicaciones_externas_ibfk_7` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `comunicaciones_externas_ibfk_8` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_ce_asunto` CHECK ((char_length(trim(`asunto`)) >= 3)),
  CONSTRAINT `chk_ce_direccion` CHECK ((`tipo_direccion` in (_utf8mb4'ENTRANTE',_utf8mb4'SALIENTE'))),
  CONSTRAINT `chk_ce_oficio` CHECK ((char_length(trim(`nro_oficio`)) >= 2))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comunicaciones_externas`
--

LOCK TABLES `comunicaciones_externas` WRITE;
/*!40000 ALTER TABLE `comunicaciones_externas` DISABLE KEYS */;
/*!40000 ALTER TABLE `comunicaciones_externas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comunicaciones_externas_anexos`
--

DROP TABLE IF EXISTS `comunicaciones_externas_anexos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comunicaciones_externas_anexos` (
  `id_anexo` int NOT NULL AUTO_INCREMENT,
  `id_comunicacion_externa` int NOT NULL,
  `nombre_archivo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruta_archivo` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_mime` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tamano_bytes` bigint DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_anexo`),
  KEY `id_comunicacion_externa` (`id_comunicacion_externa`),
  KEY `created_by` (`created_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `comunicaciones_externas_anexos_ibfk_1` FOREIGN KEY (`id_comunicacion_externa`) REFERENCES `comunicaciones_externas` (`id_comunicacion_externa`) ON DELETE CASCADE,
  CONSTRAINT `comunicaciones_externas_anexos_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `comunicaciones_externas_anexos_ibfk_3` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comunicaciones_externas_anexos`
--

LOCK TABLES `comunicaciones_externas_anexos` WRITE;
/*!40000 ALTER TABLE `comunicaciones_externas_anexos` DISABLE KEYS */;
/*!40000 ALTER TABLE `comunicaciones_externas_anexos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comunicaciones_externas_historial`
--

DROP TABLE IF EXISTS `comunicaciones_externas_historial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comunicaciones_externas_historial` (
  `id_historial` int NOT NULL AUTO_INCREMENT,
  `id_comunicacion_externa` int NOT NULL,
  `id_estado` int NOT NULL,
  `observacion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_usuario` int DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_historial`),
  KEY `id_comunicacion_externa` (`id_comunicacion_externa`),
  KEY `id_estado` (`id_estado`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `comunicaciones_externas_historial_ibfk_1` FOREIGN KEY (`id_comunicacion_externa`) REFERENCES `comunicaciones_externas` (`id_comunicacion_externa`) ON DELETE CASCADE,
  CONSTRAINT `comunicaciones_externas_historial_ibfk_2` FOREIGN KEY (`id_estado`) REFERENCES `estados_comunicaciones_externas` (`id_estado_externo`),
  CONSTRAINT `comunicaciones_externas_historial_ibfk_3` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comunicaciones_externas_historial`
--

LOCK TABLES `comunicaciones_externas_historial` WRITE;
/*!40000 ALTER TABLE `comunicaciones_externas_historial` DISABLE KEYS */;
/*!40000 ALTER TABLE `comunicaciones_externas_historial` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comunicaciones_internas`
--

DROP TABLE IF EXISTS `comunicaciones_internas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comunicaciones_internas` (
  `id_comunicacion_interna` int NOT NULL AUTO_INCREMENT,
  `nro_oficio` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_emisor` int NOT NULL,
  `id_receptor` int NOT NULL,
  `id_tipo_comunicacion` int NOT NULL,
  `id_prioridad` int NOT NULL,
  `id_estado` int NOT NULL,
  `asunto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_documento` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_comunicacion_interna`),
  UNIQUE KEY `nro_oficio` (`nro_oficio`),
  KEY `id_emisor` (`id_emisor`),
  KEY `id_receptor` (`id_receptor`),
  KEY `id_tipo_comunicacion` (`id_tipo_comunicacion`),
  KEY `id_prioridad` (`id_prioridad`),
  KEY `id_estado` (`id_estado`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `comunicaciones_internas_ibfk_1` FOREIGN KEY (`id_emisor`) REFERENCES `instituciones` (`id_institucion`),
  CONSTRAINT `comunicaciones_internas_ibfk_2` FOREIGN KEY (`id_receptor`) REFERENCES `instituciones` (`id_institucion`),
  CONSTRAINT `comunicaciones_internas_ibfk_3` FOREIGN KEY (`id_tipo_comunicacion`) REFERENCES `tipos_comunicacion` (`id_tipo_comunicacion`),
  CONSTRAINT `comunicaciones_internas_ibfk_4` FOREIGN KEY (`id_prioridad`) REFERENCES `prioridades` (`id_prioridad`),
  CONSTRAINT `comunicaciones_internas_ibfk_5` FOREIGN KEY (`id_estado`) REFERENCES `estados_comunicaciones_internas` (`id_estado_interno`),
  CONSTRAINT `comunicaciones_internas_ibfk_6` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `comunicaciones_internas_ibfk_7` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `comunicaciones_internas_ibfk_8` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_ci_asunto` CHECK ((char_length(trim(`asunto`)) >= 3)),
  CONSTRAINT `chk_ci_distinto_emisor_receptor` CHECK ((`id_emisor` <> `id_receptor`)),
  CONSTRAINT `chk_ci_oficio` CHECK ((char_length(trim(`nro_oficio`)) >= 2))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comunicaciones_internas`
--

LOCK TABLES `comunicaciones_internas` WRITE;
/*!40000 ALTER TABLE `comunicaciones_internas` DISABLE KEYS */;
/*!40000 ALTER TABLE `comunicaciones_internas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comunicaciones_internas_anexos`
--

DROP TABLE IF EXISTS `comunicaciones_internas_anexos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comunicaciones_internas_anexos` (
  `id_anexo` int NOT NULL AUTO_INCREMENT,
  `id_comunicacion_interna` int NOT NULL,
  `nombre_archivo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruta_archivo` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_mime` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tamano_bytes` bigint DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_anexo`),
  KEY `id_comunicacion_interna` (`id_comunicacion_interna`),
  KEY `created_by` (`created_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `comunicaciones_internas_anexos_ibfk_1` FOREIGN KEY (`id_comunicacion_interna`) REFERENCES `comunicaciones_internas` (`id_comunicacion_interna`) ON DELETE CASCADE,
  CONSTRAINT `comunicaciones_internas_anexos_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `comunicaciones_internas_anexos_ibfk_3` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comunicaciones_internas_anexos`
--

LOCK TABLES `comunicaciones_internas_anexos` WRITE;
/*!40000 ALTER TABLE `comunicaciones_internas_anexos` DISABLE KEYS */;
/*!40000 ALTER TABLE `comunicaciones_internas_anexos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comunicaciones_internas_historial`
--

DROP TABLE IF EXISTS `comunicaciones_internas_historial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comunicaciones_internas_historial` (
  `id_historial` int NOT NULL AUTO_INCREMENT,
  `id_comunicacion_interna` int NOT NULL,
  `id_estado` int NOT NULL,
  `observacion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_usuario` int DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_historial`),
  KEY `id_comunicacion_interna` (`id_comunicacion_interna`),
  KEY `id_estado` (`id_estado`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `comunicaciones_internas_historial_ibfk_1` FOREIGN KEY (`id_comunicacion_interna`) REFERENCES `comunicaciones_internas` (`id_comunicacion_interna`) ON DELETE CASCADE,
  CONSTRAINT `comunicaciones_internas_historial_ibfk_2` FOREIGN KEY (`id_estado`) REFERENCES `estados_comunicaciones_internas` (`id_estado_interno`),
  CONSTRAINT `comunicaciones_internas_historial_ibfk_3` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comunicaciones_internas_historial`
--

LOCK TABLES `comunicaciones_internas_historial` WRITE;
/*!40000 ALTER TABLE `comunicaciones_internas_historial` DISABLE KEYS */;
/*!40000 ALTER TABLE `comunicaciones_internas_historial` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_ayudas`
--

DROP TABLE IF EXISTS `estados_ayudas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_ayudas` (
  `id_estado_ayuda` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `es_aprobada` tinyint(1) NOT NULL DEFAULT '0',
  `es_estado_final` tinyint(1) NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_estado_ayuda`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `chk_est_ayu_cod` CHECK ((char_length(trim(`codigo`)) >= 2))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_ayudas`
--

LOCK TABLES `estados_ayudas` WRITE;
/*!40000 ALTER TABLE `estados_ayudas` DISABLE KEYS */;
INSERT INTO `estados_ayudas` VALUES (1,'REGISTRADA','Registrada / Pendiente Evaluación',0,0,1),(2,'APROBADA','Aprobada por Directiva',1,0,1),(3,'NO_APROBADA','No Aprobada / Rechazada',0,1,1),(4,'PLANIFICADA','Planificada para Entrega / Pago',1,0,1),(5,'EJECUTADA','Recursos Entregados al Beneficiario',1,1,1),(6,'CERRADA','Caso Concluido y Liquidado',1,1,1);
/*!40000 ALTER TABLE `estados_ayudas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_comunicaciones_externas`
--

DROP TABLE IF EXISTS `estados_comunicaciones_externas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_comunicaciones_externas` (
  `id_estado_externo` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `es_estado_final` tinyint(1) NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_estado_externo`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `chk_est_ce_cod` CHECK ((char_length(trim(`codigo`)) >= 2))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_comunicaciones_externas`
--

LOCK TABLES `estados_comunicaciones_externas` WRITE;
/*!40000 ALTER TABLE `estados_comunicaciones_externas` DISABLE KEYS */;
INSERT INTO `estados_comunicaciones_externas` VALUES (1,'REGISTRADA','Registrada en Mesa de Entrada',0,1),(2,'EN_REVISION','En Trámite / Despacho',0,1),(3,'RESPONDIDA','Respondida con Documento Saliente',0,1),(4,'ENVIADA','Enviada al Destinatario Externo',0,1),(5,'ARCHIVADA','Trámite Concluido / Archivada',1,1);
/*!40000 ALTER TABLE `estados_comunicaciones_externas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_comunicaciones_internas`
--

DROP TABLE IF EXISTS `estados_comunicaciones_internas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_comunicaciones_internas` (
  `id_estado_interno` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `es_estado_final` tinyint(1) NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_estado_interno`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `chk_est_ci_cod` CHECK ((char_length(trim(`codigo`)) >= 2))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_comunicaciones_internas`
--

LOCK TABLES `estados_comunicaciones_internas` WRITE;
/*!40000 ALTER TABLE `estados_comunicaciones_internas` DISABLE KEYS */;
INSERT INTO `estados_comunicaciones_internas` VALUES (1,'ASIGNADA','Asignada a Dependencia',0,1),(2,'PLANIFICADA','Planificada / En Revisión',0,1),(3,'RESPONDIDA','Respondida con Oficio',0,1),(4,'EJECUTADA','Ejecutada / Concluida',1,1),(5,'CERRADA','Cerrada y Archivada',1,1);
/*!40000 ALTER TABLE `estados_comunicaciones_internas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_instituciones`
--

DROP TABLE IF EXISTS `estados_instituciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_instituciones` (
  `id_estado_institucion` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_estado_institucion`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `chk_est_inst_cod` CHECK ((char_length(trim(`codigo`)) >= 2))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_instituciones`
--

LOCK TABLES `estados_instituciones` WRITE;
/*!40000 ALTER TABLE `estados_instituciones` DISABLE KEYS */;
INSERT INTO `estados_instituciones` VALUES (1,'ACTIVA','Activa',1),(2,'INACTIVA','Inactiva',1);
/*!40000 ALTER TABLE `estados_instituciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_solicitantes`
--

DROP TABLE IF EXISTS `estados_solicitantes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_solicitantes` (
  `id_estado_solicitante` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_estado_solicitante`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `chk_est_sol_cod` CHECK ((char_length(trim(`codigo`)) >= 2))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_solicitantes`
--

LOCK TABLES `estados_solicitantes` WRITE;
/*!40000 ALTER TABLE `estados_solicitantes` DISABLE KEYS */;
INSERT INTO `estados_solicitantes` VALUES (1,'ACTIVO','Activo',1),(2,'OBSERVADO','Con Observaciones',1),(3,'INACTIVO','Inactivo',1);
/*!40000 ALTER TABLE `estados_solicitantes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_usuarios`
--

DROP TABLE IF EXISTS `estados_usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_usuarios` (
  `id_estado_usuario` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_estado_usuario`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `chk_est_usr_cod` CHECK ((char_length(trim(`codigo`)) >= 2))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_usuarios`
--

LOCK TABLES `estados_usuarios` WRITE;
/*!40000 ALTER TABLE `estados_usuarios` DISABLE KEYS */;
INSERT INTO `estados_usuarios` VALUES (1,'ACTIVO','Activo','Usuario habilitado para iniciar sesión',1),(2,'INACTIVO','Inactivo','Usuario inhabilitado',1),(3,'BLOQUEADO','Bloqueado','Acceso suspendido',1);
/*!40000 ALTER TABLE `estados_usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `institucion_correos`
--

DROP TABLE IF EXISTS `institucion_correos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `institucion_correos` (
  `id_institucion_correo` int NOT NULL AUTO_INCREMENT,
  `id_institucion` int NOT NULL,
  `correo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_institucion_correo`),
  KEY `id_institucion` (`id_institucion`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `institucion_correos_ibfk_1` FOREIGN KEY (`id_institucion`) REFERENCES `instituciones` (`id_institucion`) ON DELETE CASCADE,
  CONSTRAINT `institucion_correos_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `institucion_correos_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `institucion_correos_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_inst_correo_formato` CHECK (regexp_like(`correo`,_utf8mb4'^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\\.[A-Za-z]{2,}$'))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institucion_correos`
--

LOCK TABLES `institucion_correos` WRITE;
/*!40000 ALTER TABLE `institucion_correos` DISABLE KEYS */;
INSERT INTO `institucion_correos` VALUES (1,1,'direccion@sigac.gob.ve',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL),(2,2,'desarrollosocial@sigac.gob.ve',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL),(3,4,'contacto@ministerio.gob.ve',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `institucion_correos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `institucion_direcciones`
--

DROP TABLE IF EXISTS `institucion_direcciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `institucion_direcciones` (
  `id_institucion_direccion` int NOT NULL AUTO_INCREMENT,
  `id_institucion` int NOT NULL,
  `direccion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ciudad` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sede Central',
  `sede_edificio` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_institucion_direccion`),
  KEY `id_institucion` (`id_institucion`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `institucion_direcciones_ibfk_1` FOREIGN KEY (`id_institucion`) REFERENCES `instituciones` (`id_institucion`) ON DELETE CASCADE,
  CONSTRAINT `institucion_direcciones_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `institucion_direcciones_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `institucion_direcciones_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_inst_dir_texto` CHECK ((char_length(trim(`direccion`)) >= 5))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institucion_direcciones`
--

LOCK TABLES `institucion_direcciones` WRITE;
/*!40000 ALTER TABLE `institucion_direcciones` DISABLE KEYS */;
INSERT INTO `institucion_direcciones` VALUES (1,1,'Edificio Administrativo Central, Av. Principal','Sede Central','Piso 2, Dirección',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL),(2,2,'Edificio Administrativo Central, Av. Principal','Sede Central','Planta Baja',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `institucion_direcciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `institucion_telefonos`
--

DROP TABLE IF EXISTS `institucion_telefonos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `institucion_telefonos` (
  `id_institucion_telefono` int NOT NULL AUTO_INCREMENT,
  `id_institucion` int NOT NULL,
  `numero` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_telefono` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OFICINA',
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_institucion_telefono`),
  KEY `id_institucion` (`id_institucion`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `institucion_telefonos_ibfk_1` FOREIGN KEY (`id_institucion`) REFERENCES `instituciones` (`id_institucion`) ON DELETE CASCADE,
  CONSTRAINT `institucion_telefonos_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `institucion_telefonos_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `institucion_telefonos_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_inst_telf_formato` CHECK (regexp_like(`numero`,_utf8mb4'^[+]?[0-9]{7,20}$')),
  CONSTRAINT `chk_inst_telf_tipo` CHECK ((`tipo_telefono` in (_utf8mb4'OFICINA',_utf8mb4'MOVIL',_utf8mb4'FAX',_utf8mb4'OTRO')))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institucion_telefonos`
--

LOCK TABLES `institucion_telefonos` WRITE;
/*!40000 ALTER TABLE `institucion_telefonos` DISABLE KEYS */;
INSERT INTO `institucion_telefonos` VALUES (1,1,'+582758810000','OFICINA',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL),(2,2,'+582758810010','OFICINA',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `institucion_telefonos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `instituciones`
--

DROP TABLE IF EXISTS `instituciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `instituciones` (
  `id_institucion` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_institucion` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INTERNO',
  `responsable_contacto` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_estado_institucion` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_institucion`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `id_estado_institucion` (`id_estado_institucion`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `instituciones_ibfk_1` FOREIGN KEY (`id_estado_institucion`) REFERENCES `estados_instituciones` (`id_estado_institucion`),
  CONSTRAINT `instituciones_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `instituciones_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `instituciones_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_inst_cod` CHECK ((char_length(trim(`codigo`)) >= 2)),
  CONSTRAINT `chk_inst_nom` CHECK ((char_length(trim(`nombre`)) >= 3)),
  CONSTRAINT `chk_inst_tipo` CHECK ((`tipo_institucion` in (_utf8mb4'INTERNO',_utf8mb4'EXTERNO')))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `instituciones`
--

LOCK TABLES `instituciones` WRITE;
/*!40000 ALTER TABLE `instituciones` DISABLE KEYS */;
INSERT INTO `instituciones` VALUES (1,'DEP-DIR','Dirección General','INTERNO','Director General',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL),(2,'DEP-DSOC','Gerencia de Desarrollo Social','INTERNO','Gerente de Desarrollo Social',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL),(3,'DEP-ADM','Gerencia de Administración y Finanzas','INTERNO','Gerente de Administración',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL),(4,'EXT-MIN','Ministerio de Desarrollo Social','EXTERNO','Coordinación Institucional',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL),(5,'EXT-SERV','Empresa de Servicios Públicos','EXTERNO','Gerencia Operativa',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `instituciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prioridades`
--

DROP TABLE IF EXISTS `prioridades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `prioridades` (
  `id_prioridad` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nivel_orden` int NOT NULL DEFAULT '1',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_prioridad`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `chk_prio_cod` CHECK ((char_length(trim(`codigo`)) >= 1))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prioridades`
--

LOCK TABLES `prioridades` WRITE;
/*!40000 ALTER TABLE `prioridades` DISABLE KEYS */;
INSERT INTO `prioridades` VALUES (1,'BAJA','Baja',1,1),(2,'MEDIA','Media / Normal',2,1),(3,'ALTA','Alta',3,1),(4,'URGENTE','Urgente',4,1);
/*!40000 ALTER TABLE `prioridades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id_rol` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_rol`),
  UNIQUE KEY `nombre` (`nombre`),
  CONSTRAINT `chk_rol_nombre` CHECK ((char_length(trim(`nombre`)) >= 3))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Administrador','Control total y mantenimiento del sistema',1,'2026-11-02 00:10:33'),(2,'Supervisor','Aprobación de expedientes y visualización directiva',1,'2026-11-02 00:10:33'),(3,'Operador','Recepción y despacho de correspondencia y ayudas',1,'2026-11-02 00:10:33'),(4,'Gestor de Solicitantes','Registro y administración de solicitantes',1,'2026-11-28 23:31:36');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitante_correos`
--

DROP TABLE IF EXISTS `solicitante_correos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitante_correos` (
  `id_solicitante_correo` int NOT NULL AUTO_INCREMENT,
  `id_solicitante` int NOT NULL,
  `correo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_solicitante_correo`),
  KEY `id_solicitante` (`id_solicitante`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `solicitante_correos_ibfk_1` FOREIGN KEY (`id_solicitante`) REFERENCES `solicitantes` (`id_solicitante`) ON DELETE CASCADE,
  CONSTRAINT `solicitante_correos_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `solicitante_correos_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `solicitante_correos_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_sol_correo_formato` CHECK (regexp_like(`correo`,_utf8mb4'^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\\.[A-Za-z]{2,}$'))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitante_correos`
--

LOCK TABLES `solicitante_correos` WRITE;
/*!40000 ALTER TABLE `solicitante_correos` DISABLE KEYS */;
/*!40000 ALTER TABLE `solicitante_correos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitante_direcciones`
--

DROP TABLE IF EXISTS `solicitante_direcciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitante_direcciones` (
  `id_solicitante_direccion` int NOT NULL AUTO_INCREMENT,
  `id_solicitante` int NOT NULL,
  `direccion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sector_barrio` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parroquia` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sector Central',
  `ciudad` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sede Central',
  `punto_referencia` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_solicitante_direccion`),
  KEY `id_solicitante` (`id_solicitante`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `solicitante_direcciones_ibfk_1` FOREIGN KEY (`id_solicitante`) REFERENCES `solicitantes` (`id_solicitante`) ON DELETE CASCADE,
  CONSTRAINT `solicitante_direcciones_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `solicitante_direcciones_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `solicitante_direcciones_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_sol_dir_texto` CHECK ((char_length(trim(`direccion`)) >= 5))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitante_direcciones`
--

LOCK TABLES `solicitante_direcciones` WRITE;
/*!40000 ALTER TABLE `solicitante_direcciones` DISABLE KEYS */;
/*!40000 ALTER TABLE `solicitante_direcciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitante_telefonos`
--

DROP TABLE IF EXISTS `solicitante_telefonos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitante_telefonos` (
  `id_solicitante_telefono` int NOT NULL AUTO_INCREMENT,
  `id_solicitante` int NOT NULL,
  `numero` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_telefono` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MOVIL',
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_solicitante_telefono`),
  KEY `id_solicitante` (`id_solicitante`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `solicitante_telefonos_ibfk_1` FOREIGN KEY (`id_solicitante`) REFERENCES `solicitantes` (`id_solicitante`) ON DELETE CASCADE,
  CONSTRAINT `solicitante_telefonos_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `solicitante_telefonos_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `solicitante_telefonos_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_sol_telf_formato` CHECK (regexp_like(`numero`,_utf8mb4'^[+]?[0-9]{7,20}$')),
  CONSTRAINT `chk_sol_telf_tipo` CHECK ((`tipo_telefono` in (_utf8mb4'MOVIL',_utf8mb4'FIJO',_utf8mb4'TRABAJO',_utf8mb4'FAMILIAR',_utf8mb4'OTRO')))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitante_telefonos`
--

LOCK TABLES `solicitante_telefonos` WRITE;
/*!40000 ALTER TABLE `solicitante_telefonos` DISABLE KEYS */;
/*!40000 ALTER TABLE `solicitante_telefonos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitantes`
--

DROP TABLE IF EXISTS `solicitantes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitantes` (
  `id_solicitante` int NOT NULL AUTO_INCREMENT,
  `id_tipo_solicitante` int NOT NULL,
  `id_estado_solicitante` int NOT NULL,
  `cedula_rif` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombres` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `persona_contacto` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_solicitante`),
  UNIQUE KEY `cedula_rif` (`cedula_rif`),
  KEY `id_tipo_solicitante` (`id_tipo_solicitante`),
  KEY `id_estado_solicitante` (`id_estado_solicitante`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `solicitantes_ibfk_1` FOREIGN KEY (`id_tipo_solicitante`) REFERENCES `tipos_solicitante` (`id_tipo_solicitante`),
  CONSTRAINT `solicitantes_ibfk_2` FOREIGN KEY (`id_estado_solicitante`) REFERENCES `estados_solicitantes` (`id_estado_solicitante`),
  CONSTRAINT `solicitantes_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `solicitantes_ibfk_4` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `solicitantes_ibfk_5` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_sol_ident` CHECK ((char_length(trim(`cedula_rif`)) >= 5)),
  CONSTRAINT `chk_sol_nombres` CHECK ((char_length(trim(`nombres`)) >= 2))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitantes`
--

LOCK TABLES `solicitantes` WRITE;
/*!40000 ALTER TABLE `solicitantes` DISABLE KEYS */;
/*!40000 ALTER TABLE `solicitantes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipos_comunicacion`
--

DROP TABLE IF EXISTS `tipos_comunicacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipos_comunicacion` (
  `id_tipo_comunicacion` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modulo_aplicable` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TODOS',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_tipo_comunicacion`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `chk_tipo_com_mod` CHECK ((`modulo_aplicable` in (_utf8mb4'INTERNO',_utf8mb4'EXTERNO',_utf8mb4'AMBOS',_utf8mb4'AYUDAS',_utf8mb4'TODOS'))),
  CONSTRAINT `chk_tipo_com_nom` CHECK ((char_length(trim(`nombre`)) >= 3))
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipos_comunicacion`
--

LOCK TABLES `tipos_comunicacion` WRITE;
/*!40000 ALTER TABLE `tipos_comunicacion` DISABLE KEYS */;
INSERT INTO `tipos_comunicacion` VALUES (1,'MEMO','Memorando Interno','INTERNO',1,'2026-11-02 00:10:33',NULL,NULL),(2,'CIRCULAR','Circular Administrativa','INTERNO',1,'2026-11-02 00:10:33',NULL,NULL),(3,'OFICIO_ENT','Oficio Recibido de Ente Externo','EXTERNO',1,'2026-11-02 00:10:33',NULL,NULL),(4,'OFICIO_SAL','Oficio Enviado a Ente Externo','EXTERNO',1,'2026-11-02 00:10:33',NULL,NULL),(5,'AYU_MED','Ayuda Médica / Quirúrgica','AYUDAS',1,'2026-11-02 00:10:33',NULL,NULL),(6,'AYU_MEDICO','Donación de Medicamentos','AYUDAS',1,'2026-11-02 00:10:33','2026-11-02 03:29:45',NULL),(7,'AYU_ENS','Ayuda Social Técnica / Enseres','AYUDAS',0,'2026-11-02 00:10:33','2026-11-02 03:19:44','2026-11-02 03:19:44'),(8,'SOL_GEN','Solicitud General Comunitaria','TODOS',0,'2026-11-02 00:10:33','2026-11-02 00:16:01','2026-11-02 00:16:01'),(9,'123','Hola','AYUDAS',1,'2026-11-02 03:33:20',NULL,NULL);
/*!40000 ALTER TABLE `tipos_comunicacion` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_tipos_comunicacion_after_insert` AFTER INSERT ON `tipos_comunicacion` FOR EACH ROW BEGIN
    INSERT INTO auditoria_logs (
        tabla_afectada,
        id_registro,
        accion,
        valores_anteriores,
        valores_nuevos,
        usuario_id,
        ip_origen
    ) VALUES (
        'tipos_comunicacion',
        NEW.id_tipo_comunicacion,
        'INSERT',
        NULL,
        JSON_OBJECT(
            'id_tipo_comunicacion', NEW.id_tipo_comunicacion,
            'codigo', NEW.codigo,
            'nombre', NEW.nombre,
            'modulo_aplicable', NEW.modulo_aplicable,
            'activo', NEW.activo
        ),
        @auditoria_usuario_id,
        COALESCE(@auditoria_ip_origen, SUBSTRING_INDEX(USER(), '@', -1))
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_tipos_comunicacion_after_update` AFTER UPDATE ON `tipos_comunicacion` FOR EACH ROW BEGIN
    DECLARE v_accion VARCHAR(10);
    IF NEW.deleted_at IS NOT NULL AND OLD.deleted_at IS NULL THEN
        SET v_accion = 'DELETE';
    ELSE
        SET v_accion = 'UPDATE';
    END IF;

    INSERT INTO auditoria_logs (
        tabla_afectada,
        id_registro,
        accion,
        valores_anteriores,
        valores_nuevos,
        usuario_id,
        ip_origen
    ) VALUES (
        'tipos_comunicacion',
        NEW.id_tipo_comunicacion,
        v_accion,
        JSON_OBJECT(
            'id_tipo_comunicacion', OLD.id_tipo_comunicacion,
            'codigo', OLD.codigo,
            'nombre', OLD.nombre,
            'modulo_aplicable', OLD.modulo_aplicable,
            'activo', OLD.activo
        ),
        IF(v_accion = 'DELETE', NULL, JSON_OBJECT(
            'id_tipo_comunicacion', NEW.id_tipo_comunicacion,
            'codigo', NEW.codigo,
            'nombre', NEW.nombre,
            'modulo_aplicable', NEW.modulo_aplicable,
            'activo', NEW.activo
        )),
        @auditoria_usuario_id,
        COALESCE(@auditoria_ip_origen, SUBSTRING_INDEX(USER(), '@', -1))
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_tipos_comunicacion_after_delete` AFTER DELETE ON `tipos_comunicacion` FOR EACH ROW BEGIN
    INSERT INTO auditoria_logs (
        tabla_afectada,
        id_registro,
        accion,
        valores_anteriores,
        valores_nuevos,
        usuario_id,
        ip_origen
    ) VALUES (
        'tipos_comunicacion',
        OLD.id_tipo_comunicacion,
        'DELETE',
        JSON_OBJECT(
            'id_tipo_comunicacion', OLD.id_tipo_comunicacion,
            'codigo', OLD.codigo,
            'nombre', OLD.nombre,
            'modulo_aplicable', OLD.modulo_aplicable,
            'activo', OLD.activo
        ),
        NULL,
        @auditoria_usuario_id,
        COALESCE(@auditoria_ip_origen, SUBSTRING_INDEX(USER(), '@', -1))
    );
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `tipos_solicitante`
--

DROP TABLE IF EXISTS `tipos_solicitante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipos_solicitante` (
  `id_tipo_solicitante` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_tipo_solicitante`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `chk_tipo_sol_cod` CHECK ((char_length(trim(`codigo`)) >= 1))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipos_solicitante`
--

LOCK TABLES `tipos_solicitante` WRITE;
/*!40000 ALTER TABLE `tipos_solicitante` DISABLE KEYS */;
INSERT INTO `tipos_solicitante` VALUES (1,'NATURAL','Persona Natural','Ciudadano particular',1),(2,'JURIDICA','Persona Jurídica','Empresa, cooperativa u ONG',1),(3,'COMUNIDAD','Comunidad / Organización Social','Organización de base popular',1);
/*!40000 ALTER TABLE `tipos_solicitante` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario_correos`
--

DROP TABLE IF EXISTS `usuario_correos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario_correos` (
  `id_usuario_correo` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `correo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_usuario_correo`),
  KEY `id_usuario` (`id_usuario`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `usuario_correos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  CONSTRAINT `usuario_correos_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `usuario_correos_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `usuario_correos_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_usr_correo_formato` CHECK (regexp_like(`correo`,_utf8mb4'^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\\.[A-Za-z]{2,}$'))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_correos`
--

LOCK TABLES `usuario_correos` WRITE;
/*!40000 ALTER TABLE `usuario_correos` DISABLE KEYS */;
INSERT INTO `usuario_correos` VALUES (1,1,'admin@sigac.com',1,'2026-11-02 00:10:33',NULL,'2026-11-15 21:08:41',NULL,NULL,NULL),(2,1,'soporte.sigac@gmail.com',0,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL),(3,2,'operador@sigac.com',1,'2026-11-28 23:15:15',NULL,NULL,NULL,NULL,NULL),(4,3,'supervisor@sigac.com',1,'2026-11-28 23:15:15',NULL,NULL,NULL,NULL,NULL),(5,4,'solicitantes@sigac.com',1,'2026-11-28 23:31:36',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `usuario_correos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario_direcciones`
--

DROP TABLE IF EXISTS `usuario_direcciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario_direcciones` (
  `id_usuario_direccion` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `direccion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ciudad` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sede Central',
  `punto_referencia` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_usuario_direccion`),
  KEY `id_usuario` (`id_usuario`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `usuario_direcciones_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  CONSTRAINT `usuario_direcciones_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `usuario_direcciones_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `usuario_direcciones_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_usr_dir_texto` CHECK ((char_length(trim(`direccion`)) >= 5))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_direcciones`
--

LOCK TABLES `usuario_direcciones` WRITE;
/*!40000 ALTER TABLE `usuario_direcciones` DISABLE KEYS */;
INSERT INTO `usuario_direcciones` VALUES (1,1,'Sede Central Administrativa, Av. Principal','Sede Central','Edificio Principal',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `usuario_direcciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario_telefonos`
--

DROP TABLE IF EXISTS `usuario_telefonos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario_telefonos` (
  `id_usuario_telefono` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `numero` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_telefono` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MOVIL',
  `es_principal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_usuario_telefono`),
  KEY `id_usuario` (`id_usuario`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `usuario_telefonos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  CONSTRAINT `usuario_telefonos_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `usuario_telefonos_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `usuario_telefonos_ibfk_4` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_usr_telf_formato` CHECK (regexp_like(`numero`,_utf8mb4'^[+]?[0-9]{7,20}$')),
  CONSTRAINT `chk_usr_telf_tipo` CHECK ((`tipo_telefono` in (_utf8mb4'MOVIL',_utf8mb4'FIJO',_utf8mb4'OFICINA',_utf8mb4'OTRO')))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_telefonos`
--

LOCK TABLES `usuario_telefonos` WRITE;
/*!40000 ALTER TABLE `usuario_telefonos` DISABLE KEYS */;
INSERT INTO `usuario_telefonos` VALUES (1,1,'+584121234567','MOVIL',1,'2026-11-02 00:10:33',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `usuario_telefonos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `id_rol` int NOT NULL,
  `id_estado_usuario` int NOT NULL,
  `cedula` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombres` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `modulo_acceso` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TODOS',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `cedula` (`cedula`),
  UNIQUE KEY `username` (`username`),
  KEY `id_rol` (`id_rol`),
  KEY `id_estado_usuario` (`id_estado_usuario`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `deleted_by` (`deleted_by`),
  CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`),
  CONSTRAINT `usuarios_ibfk_2` FOREIGN KEY (`id_estado_usuario`) REFERENCES `estados_usuarios` (`id_estado_usuario`),
  CONSTRAINT `usuarios_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `usuarios_ibfk_4` FOREIGN KEY (`updated_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `usuarios_ibfk_5` FOREIGN KEY (`deleted_by`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  CONSTRAINT `chk_usr_cedula` CHECK ((char_length(trim(`cedula`)) >= 5)),
  CONSTRAINT `chk_usr_modulo` CHECK ((`modulo_acceso` in (_utf8mb4'INTERNO',_utf8mb4'EXTERNO',_utf8mb4'AMBOS',_utf8mb4'AYUDAS',_utf8mb4'TODOS'))),
  CONSTRAINT `chk_usr_username` CHECK ((char_length(trim(`username`)) >= 3))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,1,1,'V-12345678','Administrador','General SIGAC','admin','$2y$10$kFfJyfm4PM1Z5h8RWq21Ne9in/m5JNgKwUWLYYCr1kciBOaCJNPXy','TODOS','2026-11-02 00:10:33',NULL,'2026-11-15 21:09:02',NULL,NULL,NULL),(2,3,1,'V-20000001','Carlos','Operador','operador','$2y$10$k88srbB9w2KJfim62BvAwOwsJLIf63fLVlzOuRVcHR/xToaMt.4La','AYUDAS','2026-11-28 23:15:15',NULL,'2026-12-19 00:41:50',1,NULL,NULL),(3,2,1,'V-20000002','Ana','Supervisora','supervisor','$2y$10$7scKT7Zl5RLrE9YwE26FgOCsDX7.DnkCvXSm/u.QAXENLlWft9U1m','TODOS','2026-11-28 23:15:15',NULL,NULL,NULL,NULL,NULL),(4,4,1,'V-20000003','Laura','Gestora','solicitantes','$2y$10$ThFdFZixgnwuzi89i.hdIe7yttYD/OG4QtmJ39cHoOIceu7xjIpj2','AYUDAS','2026-11-28 23:31:36',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'sigac_php'
--
/*!50003 DROP PROCEDURE IF EXISTS `sp_autenticar_usuario` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`sigac_user`@`localhost` PROCEDURE `sp_autenticar_usuario`(
    IN p_correo VARCHAR(150)
)
BEGIN
    SELECT 
        u.id_usuario,
        u.id_rol,
        u.password_hash,
        u.nombres,
        u.apellidos,
        u.modulo_acceso,
        c.correo,
        r.nombre AS rol_nombre,
        eu.codigo AS estado_codigo
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol AND r.activo = 1
    INNER JOIN usuario_correos c ON u.id_usuario = c.id_usuario AND c.correo = p_correo AND c.deleted_at IS NULL
    LEFT JOIN estados_usuarios eu ON u.id_estado_usuario = eu.id_estado_usuario
    WHERE u.deleted_at IS NULL
    LIMIT 1;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_obtener_usuario_login` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_obtener_usuario_login`(
    IN p_identificador VARCHAR(150)
)
BEGIN
    SELECT 
        u.id_usuario,
        u.username,
        u.password_hash,
        u.nombres,
        u.apellidos,
        u.modulo_acceso,
        c.correo,
        r.nombre AS rol_nombre,
        eu.codigo AS estado_codigo
    FROM usuarios u
    LEFT JOIN usuario_correos c ON u.id_usuario = c.id_usuario AND c.es_principal = 1
    LEFT JOIN roles r ON u.id_rol = r.id_rol
    LEFT JOIN estados_usuarios eu ON u.id_estado_usuario = eu.id_estado_usuario
    WHERE (u.username = p_identificador OR u.id_usuario IN (
        SELECT uc.id_usuario FROM usuario_correos uc WHERE uc.correo = p_identificador
    ))
      AND u.deleted_at IS NULL
    LIMIT 1;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_obtener_usuario_por_id` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_obtener_usuario_por_id`(
    IN p_id_usuario INT
)
BEGIN
    SELECT 
        u.id_usuario,
        u.username,
        u.nombres,
        u.apellidos,
        u.modulo_acceso,
        c.correo,
        r.nombre AS rol_nombre,
        eu.codigo AS estado_codigo
    FROM usuarios u
    LEFT JOIN usuario_correos c ON u.id_usuario = c.id_usuario AND c.es_principal = 1
    LEFT JOIN roles r ON u.id_rol = r.id_rol
    LEFT JOIN estados_usuarios eu ON u.id_estado_usuario = eu.id_estado_usuario
    WHERE u.id_usuario = p_id_usuario 
      AND u.deleted_at IS NULL
    LIMIT 1;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_usuario_por_id` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`sigac_user`@`localhost` PROCEDURE `sp_usuario_por_id`(
    IN p_id_usuario INT
)
BEGIN
    SELECT 
        u.id_usuario,
        u.id_rol,
        u.nombres,
        u.apellidos,
        u.modulo_acceso,
        c.correo,
        r.nombre AS rol_nombre,
        eu.codigo AS estado_codigo
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol AND r.activo = 1
    LEFT JOIN usuario_correos c ON u.id_usuario = c.id_usuario AND c.es_principal = 1 AND c.deleted_at IS NULL
    LEFT JOIN estados_usuarios eu ON u.id_estado_usuario = eu.id_estado_usuario
    WHERE u.id_usuario = p_id_usuario 
      AND u.deleted_at IS NULL
    LIMIT 1;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-18 22:18:00
