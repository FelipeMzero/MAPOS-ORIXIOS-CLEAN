-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: mapos
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Current Database: `mapos`
--

/*!40000 DROP DATABASE IF EXISTS `mapos`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `mapos` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `mapos`;

--
-- Table structure for table `anexos`
--

DROP TABLE IF EXISTS `anexos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `anexos` (
  `idAnexos` int(11) NOT NULL AUTO_INCREMENT,
  `anexo` varchar(45) DEFAULT NULL,
  `thumb` varchar(45) DEFAULT NULL,
  `url` varchar(300) DEFAULT NULL,
  `path` varchar(300) DEFAULT NULL,
  `os_id` int(11) NOT NULL,
  PRIMARY KEY (`idAnexos`),
  KEY `fk_anexos_os1` (`os_id`),
  CONSTRAINT `fk_anexos_os1` FOREIGN KEY (`os_id`) REFERENCES `os` (`idOs`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anexos`
--

LOCK TABLES `anexos` WRITE;
/*!40000 ALTER TABLE `anexos` DISABLE KEYS */;
/*!40000 ALTER TABLE `anexos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anotacoes_os`
--

DROP TABLE IF EXISTS `anotacoes_os`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `anotacoes_os` (
  `idAnotacoes` int(11) NOT NULL AUTO_INCREMENT,
  `anotacao` varchar(255) NOT NULL,
  `data_hora` datetime NOT NULL,
  `os_id` int(11) NOT NULL,
  PRIMARY KEY (`idAnotacoes`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anotacoes_os`
--

LOCK TABLES `anotacoes_os` WRITE;
/*!40000 ALTER TABLE `anotacoes_os` DISABLE KEYS */;
/*!40000 ALTER TABLE `anotacoes_os` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campanhas`
--

DROP TABLE IF EXISTS `campanhas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campanhas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(150) NOT NULL,
  `template_id` int(11) NOT NULL,
  `segmento` enum('Todos','Grupo') DEFAULT 'Todos',
  `grupo_filtro` varchar(100) DEFAULT NULL,
  `agendado_para` datetime DEFAULT NULL,
  `status` enum('rascunho','agendado','enviando','concluido','erro') DEFAULT 'rascunho',
  `total_alvos` int(11) DEFAULT 0,
  `total_enviados` int(11) DEFAULT 0,
  `total_erros` int(11) DEFAULT 0,
  `criado_em` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campanhas`
--

LOCK TABLES `campanhas` WRITE;
/*!40000 ALTER TABLE `campanhas` DISABLE KEYS */;
/*!40000 ALTER TABLE `campanhas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campanhas_log`
--

DROP TABLE IF EXISTS `campanhas_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campanhas_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `campanha_id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `status` enum('enviado','erro') NOT NULL,
  `resposta` text DEFAULT NULL,
  `enviado_em` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campanhas_log`
--

LOCK TABLES `campanhas_log` WRITE;
/*!40000 ALTER TABLE `campanhas_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `campanhas_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categorias` (
  `idCategorias` int(11) NOT NULL AUTO_INCREMENT,
  `categoria` varchar(80) DEFAULT NULL,
  `cadastro` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `tipo` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`idCategorias`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ci_sessions`
--

DROP TABLE IF EXISTS `ci_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ci_sessions` (
  `id` varchar(128) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) unsigned NOT NULL DEFAULT 0,
  `data` blob NOT NULL,
  KEY `ci_sessions_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ci_sessions`
--

LOCK TABLES `ci_sessions` WRITE;
/*!40000 ALTER TABLE `ci_sessions` DISABLE KEYS */;
INSERT INTO `ci_sessions` VALUES ('proi62k7j2r3qkgnqr7iu7qsaak435mv','::1',1782506885,'__ci_last_regenerate|i:1782506885;'),('shf6rpdak2uo4e0daupk7nplle9ndpf1','::1',1782507203,'__ci_last_regenerate|i:1782507203;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('56m1kpan65bi0h4ljfi298hvk6jaac15','::1',1782506998,'__ci_last_regenerate|i:1782506998;'),('53puvluqv0sp6nhpsa7hgurpuvc7jk3f','::1',1782507008,'__ci_last_regenerate|i:1782507008;'),('60b5o0peitoi9s1k3cphhlh379qvjvlf','::1',1782507504,'__ci_last_regenerate|i:1782507504;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('3oi30cr49cnrpglmei25kn4t3t3sav0f','::1',1782507834,'__ci_last_regenerate|i:1782507834;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('jc1feeatrlomji6deem7nq9r73nq06jj','::1',1782508215,'__ci_last_regenerate|i:1782508215;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;success|s:51:\"Configurações do sistema atualizadas com sucesso!\";__ci_vars|a:1:{s:7:\"success\";s:3:\"old\";}'),('ihdrc94js63h8r7klti7upanclacbqnr','::1',1782508582,'__ci_last_regenerate|i:1782508582;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('1av2bqtsctq15sbb7q5ban56lg8gc3un','::1',1782508929,'__ci_last_regenerate|i:1782508929;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('tplqr993vpg4i7qtbovbk0g5s6v80ig5','::1',1782510545,'__ci_last_regenerate|i:1782510545;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('0qjriplcrv3av54t3iu3nq13ila74ut7','::1',1782510871,'__ci_last_regenerate|i:1782510871;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('iuci9jlvq95tj2vhmk00c8b1frm61juh','::1',1782511322,'__ci_last_regenerate|i:1782511322;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('kcgheon50971h8qk3kcvoj8e3krf7gug','::1',1782511679,'__ci_last_regenerate|i:1782511679;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('tkoerulo6n7hfbahq2rvgthhcuaj410c','::1',1782512099,'__ci_last_regenerate|i:1782512099;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('ui6ref6fh0th7fpmjkeomb7jgh1q310p','::1',1782512447,'__ci_last_regenerate|i:1782512447;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('g9d1ngs3crchn0hpm10opn2b4meq4thn','::1',1782512884,'__ci_last_regenerate|i:1782512884;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('q0i92gtiubvbmdqb1l6q47lr66m9b0tb','::1',1782513382,'__ci_last_regenerate|i:1782513382;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('s1vm5hjqbfml3n55b1bta0hbtohrvi4f','::1',1782513704,'__ci_last_regenerate|i:1782513704;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('4aebjcdfve2visa81aignps2sidl1bbe','::1',1782514022,'__ci_last_regenerate|i:1782514022;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('f9ssa3fvrl4uj5712nt6up6588trej3u','::1',1782517224,'__ci_last_regenerate|i:1782517224;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('8oe000mnef04knu3416g3f1lkusju308','::1',1782517541,'__ci_last_regenerate|i:1782517541;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('plm40646jd4qeie14uuoa2h99jplslcj','::1',1782517243,'__ci_last_regenerate|i:1782517243;'),('qs8jeliu3ns2aeg56gjhgsdqv3qkdumg','::1',1782517254,'__ci_last_regenerate|i:1782517254;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('gm97ov004rr4fq4aec6k21hrrfnqe2gr','::1',1782520061,'__ci_last_regenerate|i:1782520061;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('001kibq1c2mu9tbggv360bhkliqdeje0','::1',1782517859,'__ci_last_regenerate|i:1782517859;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('b0q3dkdjrf6k006okrpd36klhd1rt4mj','::1',1782520503,'__ci_last_regenerate|i:1782520503;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('5sbcqnj3unkm71eac6mtm16nfngmu2mh','::1',1782520503,'__ci_last_regenerate|i:1782520503;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('mdo6bg8mcea7vg18db39jloe8v2i0mr9','::1',1782575191,'__ci_last_regenerate|i:1782575191;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('09nv4js4in0blfu2d91dl5habrmfb3ea','::1',1782570288,'__ci_last_regenerate|i:1782570288;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;'),('6d9s2s246h6g9lbaht8o0jdudcge0b8d','::1',1782575191,'__ci_last_regenerate|i:1782575191;nome_admin|s:5:\"Admin\";email_admin|s:15:\"admin@admin.com\";url_image_user_admin|N;id_admin|s:1:\"1\";permissao|s:1:\"1\";logado|b:1;');
/*!40000 ALTER TABLE `ci_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clientes` (
  `idClientes` int(11) NOT NULL AUTO_INCREMENT,
  `asaas_id` varchar(255) DEFAULT NULL,
  `nomeCliente` varchar(255) NOT NULL,
  `sexo` varchar(20) DEFAULT NULL,
  `pessoa_fisica` tinyint(1) NOT NULL DEFAULT 1,
  `documento` varchar(20) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `celular` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(200) NOT NULL,
  `dataCadastro` date DEFAULT NULL,
  `rua` varchar(70) DEFAULT NULL,
  `numero` varchar(15) DEFAULT NULL,
  `bairro` varchar(45) DEFAULT NULL,
  `cidade` varchar(45) DEFAULT NULL,
  `estado` varchar(20) DEFAULT NULL,
  `cep` varchar(20) DEFAULT NULL,
  `contato` varchar(45) DEFAULT NULL,
  `complemento` varchar(45) DEFAULT NULL,
  `fornecedor` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`idClientes`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES (1,NULL,'João da Silva','Masculino',1,'123.456.789-00','(93) 99123-4567','(93) 99123-4567','joao.silva@email.com','$2y$12$i8KPRXBqAZN2NIm15Scm7.CfP2140HQd.2XEETj3UndfyO4HdDcni','2026-06-27','Rua das Flores','123','Fátima','Oriximiná','PA','68270-000',NULL,NULL,0),(2,NULL,'Maria Souza de Oliveira','Feminino',0,'98.765.432/0001-00','(93) 3544-5678','(93) 99876-5432','contato@mariasouza.com','$2y$12$FxdPIm0zUNtqvzG/goX.Buegao0/2u0CvFtmSzozpgFIVBRAjXOj2','2026-06-27','Travessa Santo Antônio','456','Santana','Oriximiná','PA','68270-000',NULL,NULL,0);
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cobrancas`
--

DROP TABLE IF EXISTS `cobrancas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cobrancas` (
  `idCobranca` int(11) NOT NULL AUTO_INCREMENT,
  `charge_id` varchar(255) DEFAULT NULL,
  `conditional_discount_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `custom_id` int(11) DEFAULT NULL,
  `expire_at` date NOT NULL,
  `message` varchar(255) NOT NULL,
  `payment_method` varchar(11) DEFAULT NULL,
  `payment_url` varchar(255) DEFAULT NULL,
  `request_delivery_address` varchar(64) DEFAULT NULL,
  `status` varchar(36) NOT NULL,
  `total` decimal(10,2) DEFAULT 0.00,
  `barcode` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `payment_gateway` varchar(255) DEFAULT NULL,
  `payment` varchar(64) NOT NULL,
  `pdf` varchar(255) DEFAULT NULL,
  `vendas_id` int(11) DEFAULT NULL,
  `os_id` int(11) DEFAULT NULL,
  `clientes_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`idCobranca`),
  KEY `fk_cobrancas_os1` (`os_id`),
  KEY `fk_cobrancas_vendas1` (`vendas_id`),
  KEY `fk_cobrancas_clientes1` (`clientes_id`),
  CONSTRAINT `fk_cobrancas_clientes1` FOREIGN KEY (`clientes_id`) REFERENCES `clientes` (`idClientes`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_cobrancas_os1` FOREIGN KEY (`os_id`) REFERENCES `os` (`idOs`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_cobrancas_vendas1` FOREIGN KEY (`vendas_id`) REFERENCES `vendas` (`idVendas`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cobrancas`
--

LOCK TABLES `cobrancas` WRITE;
/*!40000 ALTER TABLE `cobrancas` DISABLE KEYS */;
/*!40000 ALTER TABLE `cobrancas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configuracoes`
--

DROP TABLE IF EXISTS `configuracoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `configuracoes` (
  `idConfig` int(11) NOT NULL AUTO_INCREMENT,
  `config` varchar(20) NOT NULL,
  `valor` text DEFAULT NULL,
  PRIMARY KEY (`idConfig`),
  UNIQUE KEY `config` (`config`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configuracoes`
--

LOCK TABLES `configuracoes` WRITE;
/*!40000 ALTER TABLE `configuracoes` DISABLE KEYS */;
INSERT INTO `configuracoes` VALUES (2,'app_name','OrixiOs'),(3,'app_theme','white'),(4,'per_page','10'),(5,'os_notification','cliente'),(6,'control_estoque','1'),(7,'notifica_whats','Prezado(a), {CLIENTE_NOME} a OS de nº {NUMERO_OS} teve o status alterado para: {STATUS_OS} segue a descrição {DESCRI_PRODUTOS} com valor total de {VALOR_OS}! Para mais informações entre em contato conosco. Atenciosamente, {EMITENTE} {TELEFONE_EMITENTE}.'),(8,'control_baixa','0'),(9,'control_editos','1'),(10,'control_datatable','1'),(11,'pix_key',''),(12,'os_status_list','[\"Aberto\",\"Or\\u00e7amento\",\"Negocia\\u00e7\\u00e3o\",\"Aprovado\",\"Aguardando Pe\\u00e7as\",\"Em Andamento\",\"Finalizado\",\"Faturado\",\"Cancelado\"]'),(13,'control_edit_vendas','1'),(14,'email_automatico','1'),(15,'control_2vias','0');
/*!40000 ALTER TABLE `configuracoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contas`
--

DROP TABLE IF EXISTS `contas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contas` (
  `idContas` int(11) NOT NULL AUTO_INCREMENT,
  `conta` varchar(45) DEFAULT NULL,
  `banco` varchar(45) DEFAULT NULL,
  `numero` varchar(45) DEFAULT NULL,
  `saldo` decimal(10,2) DEFAULT NULL,
  `cadastro` date DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `tipo` varchar(80) DEFAULT NULL,
  PRIMARY KEY (`idContas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contas`
--

LOCK TABLES `contas` WRITE;
/*!40000 ALTER TABLE `contas` DISABLE KEYS */;
/*!40000 ALTER TABLE `contas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documentos`
--

DROP TABLE IF EXISTS `documentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `documentos` (
  `idDocumentos` int(11) NOT NULL AUTO_INCREMENT,
  `documento` varchar(70) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `file` varchar(100) DEFAULT NULL,
  `path` varchar(300) DEFAULT NULL,
  `url` varchar(300) DEFAULT NULL,
  `cadastro` date DEFAULT NULL,
  `categoria` varchar(80) DEFAULT NULL,
  `tipo` varchar(15) DEFAULT NULL,
  `tamanho` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idDocumentos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documentos`
--

LOCK TABLES `documentos` WRITE;
/*!40000 ALTER TABLE `documentos` DISABLE KEYS */;
/*!40000 ALTER TABLE `documentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_queue`
--

DROP TABLE IF EXISTS `email_queue`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_queue` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `to` varchar(255) NOT NULL,
  `cc` varchar(255) DEFAULT NULL,
  `bcc` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('pending','sending','sent','failed') DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  `headers` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_queue`
--

LOCK TABLES `email_queue` WRITE;
/*!40000 ALTER TABLE `email_queue` DISABLE KEYS */;
/*!40000 ALTER TABLE `email_queue` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `emitente`
--

DROP TABLE IF EXISTS `emitente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `emitente` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) DEFAULT NULL,
  `cnpj` varchar(45) DEFAULT NULL,
  `cpf` varchar(20) DEFAULT NULL,
  `ie` varchar(50) DEFAULT NULL,
  `rua` varchar(70) DEFAULT NULL,
  `numero` varchar(15) DEFAULT NULL,
  `bairro` varchar(45) DEFAULT NULL,
  `cidade` varchar(45) DEFAULT NULL,
  `uf` varchar(20) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `url_logo` varchar(225) DEFAULT NULL,
  `cep` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `emitente`
--

LOCK TABLES `emitente` WRITE;
/*!40000 ALTER TABLE `emitente` DISABLE KEYS */;
INSERT INTO `emitente` VALUES (1,'OrixiOs Serviþos de Tecnologia LTDA','12.345.678/0001-90','','111.222.333.444','Avenida Principal','1000','Centro','Oriximiná','PA','(93) 3544-1234','contato@orixios.com.br','','68270-000');
/*!40000 ALTER TABLE `emitente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `equipamentos`
--

DROP TABLE IF EXISTS `equipamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `equipamentos` (
  `idEquipamentos` int(11) NOT NULL AUTO_INCREMENT,
  `equipamento` varchar(150) NOT NULL,
  `num_serie` varchar(80) DEFAULT NULL,
  `modelo` varchar(80) DEFAULT NULL,
  `cor` varchar(45) DEFAULT NULL,
  `descricao` varchar(150) DEFAULT NULL,
  `tensao` varchar(45) DEFAULT NULL,
  `potencia` varchar(45) DEFAULT NULL,
  `voltagem` varchar(45) DEFAULT NULL,
  `data_fabricacao` date DEFAULT NULL,
  `marcas_id` int(11) DEFAULT NULL,
  `clientes_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`idEquipamentos`),
  KEY `fk_equipanentos_marcas1_idx` (`marcas_id`),
  KEY `fk_equipanentos_clientes1_idx` (`clientes_id`),
  CONSTRAINT `fk_equipanentos_clientes1` FOREIGN KEY (`clientes_id`) REFERENCES `clientes` (`idClientes`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_equipanentos_marcas1` FOREIGN KEY (`marcas_id`) REFERENCES `marcas` (`idMarcas`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `equipamentos`
--

LOCK TABLES `equipamentos` WRITE;
/*!40000 ALTER TABLE `equipamentos` DISABLE KEYS */;
/*!40000 ALTER TABLE `equipamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `equipamentos_os`
--

DROP TABLE IF EXISTS `equipamentos_os`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `equipamentos_os` (
  `idEquipamentos_os` int(11) NOT NULL AUTO_INCREMENT,
  `defeito_declarado` varchar(200) DEFAULT NULL,
  `defeito_encontrado` varchar(200) DEFAULT NULL,
  `solucao` varchar(45) DEFAULT NULL,
  `equipamentos_id` int(11) DEFAULT NULL,
  `os_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`idEquipamentos_os`),
  KEY `fk_equipamentos_os_equipanentos1_idx` (`equipamentos_id`),
  KEY `fk_equipamentos_os_os1_idx` (`os_id`),
  CONSTRAINT `fk_equipamentos_os_equipanentos1` FOREIGN KEY (`equipamentos_id`) REFERENCES `equipamentos` (`idEquipamentos`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_equipamentos_os_os1` FOREIGN KEY (`os_id`) REFERENCES `os` (`idOs`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `equipamentos_os`
--

LOCK TABLES `equipamentos_os` WRITE;
/*!40000 ALTER TABLE `equipamentos_os` DISABLE KEYS */;
/*!40000 ALTER TABLE `equipamentos_os` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `garantias`
--

DROP TABLE IF EXISTS `garantias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `garantias` (
  `idGarantias` int(11) NOT NULL AUTO_INCREMENT,
  `dataGarantia` date DEFAULT NULL,
  `refGarantia` varchar(15) DEFAULT NULL,
  `textoGarantia` text DEFAULT NULL,
  `usuarios_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`idGarantias`),
  KEY `fk_garantias_usuarios1` (`usuarios_id`),
  CONSTRAINT `fk_garantias_usuarios1` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`idUsuarios`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `garantias`
--

LOCK TABLES `garantias` WRITE;
/*!40000 ALTER TABLE `garantias` DISABLE KEYS */;
/*!40000 ALTER TABLE `garantias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `informativos`
--

DROP TABLE IF EXISTS `informativos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `informativos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(150) NOT NULL,
  `mensagem` text NOT NULL,
  `tipo` enum('horario','novo_servico','manutencao','aviso','evento') NOT NULL,
  `agendado` datetime DEFAULT NULL,
  `enviado` tinyint(1) DEFAULT 0,
  `criado_em` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `informativos`
--

LOCK TABLES `informativos` WRITE;
/*!40000 ALTER TABLE `informativos` DISABLE KEYS */;
/*!40000 ALTER TABLE `informativos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `itens_de_vendas`
--

DROP TABLE IF EXISTS `itens_de_vendas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `itens_de_vendas` (
  `idItens` int(11) NOT NULL AUTO_INCREMENT,
  `subTotal` decimal(10,2) DEFAULT 0.00,
  `quantidade` int(11) DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT 0.00,
  `vendas_id` int(11) NOT NULL,
  `produtos_id` int(11) NOT NULL,
  PRIMARY KEY (`idItens`),
  KEY `fk_itens_de_vendas_vendas1` (`vendas_id`),
  KEY `fk_itens_de_vendas_produtos1` (`produtos_id`),
  CONSTRAINT `fk_itens_de_vendas_produtos1` FOREIGN KEY (`produtos_id`) REFERENCES `produtos` (`idProdutos`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_itens_de_vendas_vendas1` FOREIGN KEY (`vendas_id`) REFERENCES `vendas` (`idVendas`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `itens_de_vendas`
--

LOCK TABLES `itens_de_vendas` WRITE;
/*!40000 ALTER TABLE `itens_de_vendas` DISABLE KEYS */;
/*!40000 ALTER TABLE `itens_de_vendas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lancamentos`
--

DROP TABLE IF EXISTS `lancamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lancamentos` (
  `idLancamentos` int(11) NOT NULL AUTO_INCREMENT,
  `descricao` varchar(255) DEFAULT NULL,
  `valor` decimal(10,2) NOT NULL DEFAULT 0.00,
  `desconto` decimal(10,2) DEFAULT 0.00,
  `valor_desconto` decimal(10,2) DEFAULT 0.00,
  `tipo_desconto` varchar(8) DEFAULT NULL,
  `data_vencimento` date NOT NULL,
  `data_pagamento` date DEFAULT NULL,
  `baixado` tinyint(1) DEFAULT 0,
  `cliente_fornecedor` varchar(255) DEFAULT NULL,
  `forma_pgto` varchar(100) DEFAULT NULL,
  `tipo` varchar(45) DEFAULT NULL,
  `anexo` varchar(250) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `clientes_id` int(11) DEFAULT NULL,
  `categorias_id` int(11) DEFAULT NULL,
  `contas_id` int(11) DEFAULT NULL,
  `vendas_id` int(11) DEFAULT NULL,
  `usuarios_id` int(11) NOT NULL,
  PRIMARY KEY (`idLancamentos`),
  KEY `fk_lancamentos_clientes1` (`clientes_id`),
  KEY `fk_lancamentos_categorias1_idx` (`categorias_id`),
  KEY `fk_lancamentos_contas1_idx` (`contas_id`),
  KEY `fk_lancamentos_usuarios1` (`usuarios_id`),
  CONSTRAINT `fk_lancamentos_categorias1` FOREIGN KEY (`categorias_id`) REFERENCES `categorias` (`idCategorias`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_lancamentos_clientes1` FOREIGN KEY (`clientes_id`) REFERENCES `clientes` (`idClientes`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_lancamentos_contas1` FOREIGN KEY (`contas_id`) REFERENCES `contas` (`idContas`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_lancamentos_usuarios1` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`idUsuarios`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lancamentos`
--

LOCK TABLES `lancamentos` WRITE;
/*!40000 ALTER TABLE `lancamentos` DISABLE KEYS */;
/*!40000 ALTER TABLE `lancamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `logs` (
  `idLogs` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(80) DEFAULT NULL,
  `tarefa` varchar(100) DEFAULT NULL,
  `data` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idLogs`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` VALUES (1,'Admin','Efetuou login no sistema','2026-06-27','11:24:47','::1');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marcas`
--

DROP TABLE IF EXISTS `marcas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `marcas` (
  `idMarcas` int(11) NOT NULL AUTO_INCREMENT,
  `marca` varchar(100) DEFAULT NULL,
  `cadastro` date DEFAULT NULL,
  `situacao` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`idMarcas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marcas`
--

LOCK TABLES `marcas` WRITE;
/*!40000 ALTER TABLE `marcas` DISABLE KEYS */;
/*!40000 ALTER TABLE `marcas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `version` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (20240503170400);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `msg_log`
--

DROP TABLE IF EXISTS `msg_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `msg_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `destinatario` varchar(50) NOT NULL,
  `mensagem` text NOT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pendente',
  `erro` text DEFAULT NULL,
  `data_envio` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `msg_log`
--

LOCK TABLES `msg_log` WRITE;
/*!40000 ALTER TABLE `msg_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `msg_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `msg_templates`
--

DROP TABLE IF EXISTS `msg_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `msg_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(100) NOT NULL,
  `categoria` enum('Promocao','Informativo','Cobranca','Confirmacao','Lembrete','Satisfacao') NOT NULL,
  `mensagem` text NOT NULL,
  `variaveis` varchar(500) DEFAULT NULL,
  `criado_em` datetime DEFAULT current_timestamp(),
  `atualizado` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `msg_templates`
--

LOCK TABLES `msg_templates` WRITE;
/*!40000 ALTER TABLE `msg_templates` DISABLE KEYS */;
INSERT INTO `msg_templates` VALUES (7,'Cadastro de Cliente','Confirmacao','Olá, *{nome_cliente}*! Seja bem-vindo(a) à *{empresa}*!\n\nSeu cadastro foi realizado com sucesso em nossa base de clientes.\n\nEstamos à disposição para qualquer dúvida ou serviço que precisar.\n\nAtenciosamente,\n*{empresa}*','{nome_cliente},{empresa}','2026-06-26 17:56:28','2026-06-26 20:44:58'),(8,'Ordem de Serviço Iniciada','Confirmacao','Olá, *{nome_cliente}*!\n\nSua *Ordem de Serviço nº {num_os}* foi iniciada!\n\n*Técnico responsável:* {tecnico}\n*Data de abertura:* {data_hora}\n\nAcompanharemos seu atendimento e avisaremos quando houver novidades.\n\nQualquer dúvida, entre em contato conosco.\n\n*{empresa}*','{nome_cliente},{num_os},{tecnico},{data_hora},{empresa}','2026-06-26 17:56:28','2026-06-26 20:44:58'),(9,'Ordem de Serviço Finalizada','Cobranca','Olá, *{nome_cliente}*!\n\nSua *Ordem de Serviço nº {num_os}* foi *concluída com sucesso*!\n\n*Valor total:* {valor}\n\nClique no link abaixo para realizar o pagamento:\n{link_cobranca}\n\nAceitamos PIX, Cartão de Crédito e Boleto.\n\nAgradecemos a preferência! Em caso de dúvidas, estamos à disposição.\n\nAtenciosamente,\n*{empresa}*','{nome_cliente},{num_os},{valor},{link_cobranca},{empresa}','2026-06-26 17:56:28','2026-06-26 20:44:58'),(10,'Aviso Importante','Informativo','*Aviso Importante* - *{empresa}*\n\nOlá, *{nome_cliente}*!\n\nGostaríamos de comunicar uma informação importante sobre nossos serviços.\n\nFique atento às nossas atualizações e não hesite em entrar em contato caso precise de suporte.\n\n*{empresa}*','{nome_cliente},{empresa}','2026-06-26 17:56:28','2026-06-26 20:44:58'),(11,'Promoção Especial','Promocao','*PROMOÇÃO ESPECIAL*\n\nOlá, *{nome_cliente}*!\n\nTemos uma oferta exclusiva para você!\n\nNão perca essa oportunidade de aproveitar nossos melhores preços e condições.\n\nEntre em contato agora mesmo e garanta a sua!\n\n*{empresa}*','{nome_cliente},{empresa}','2026-06-26 17:56:28','2026-06-26 20:44:58'),(12,'Lembrete de Cobrança','Cobranca','*Lembrete de Pagamento*\n\nOlá, *{nome_cliente}*!\n\nIdentificamos que o pagamento referente à *OS nº {num_os}* no valor de *{valor}* ainda está em aberto.\n\nAcesse o link abaixo para pagar:\n{link_cobranca}\n\nAceitamos PIX, Cartão de Crédito e Boleto.\n\nCaso já tenha efetuado o pagamento, por favor desconsidere esta mensagem.\n\nDúvidas? Estamos à disposição!\n\n*{empresa}*','{nome_cliente},{num_os},{valor},{link_cobranca},{empresa}','2026-06-26 17:56:28','2026-06-26 20:44:58'),(13,'Pagamento Confirmado','Confirmacao','*Pagamento Confirmado*\n\nOlá, *{nome_cliente}*!\n\nO pagamento da sua *Ordem de Serviço nº {num_os}* no valor de *{valor}* foi *confirmado com sucesso*!\n\nAgradecemos pela preferência e confiança em nossos serviços.\n\nQualquer dúvida, estamos à disposição.\n\nAtenciosamente,\n*{empresa}*','{nome_cliente},{num_os},{valor},{data_hora},{empresa}','2026-06-26 19:11:21','2026-06-26 20:44:58');
/*!40000 ALTER TABLE `msg_templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `os`
--

DROP TABLE IF EXISTS `os`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `os` (
  `idOs` int(11) NOT NULL AUTO_INCREMENT,
  `dataInicial` date DEFAULT NULL,
  `dataFinal` date DEFAULT NULL,
  `garantia` varchar(45) DEFAULT NULL,
  `descricaoProduto` text DEFAULT NULL,
  `defeito` text DEFAULT NULL,
  `status` varchar(45) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `laudoTecnico` text DEFAULT NULL,
  `valorTotal` decimal(10,2) DEFAULT 0.00,
  `desconto` decimal(10,2) DEFAULT 0.00,
  `valor_desconto` decimal(10,2) DEFAULT 0.00,
  `tipo_desconto` varchar(8) DEFAULT NULL,
  `clientes_id` int(11) NOT NULL,
  `usuarios_id` int(11) NOT NULL,
  `lancamento` int(11) DEFAULT NULL,
  `faturado` tinyint(1) NOT NULL,
  `garantias_id` int(11) DEFAULT NULL,
  `tecnico_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`idOs`),
  KEY `fk_os_clientes1` (`clientes_id`),
  KEY `fk_os_usuarios1` (`usuarios_id`),
  KEY `fk_os_lancamentos1` (`lancamento`),
  KEY `fk_os_garantias1` (`garantias_id`),
  KEY `fk_os_tecnicos` (`tecnico_id`),
  CONSTRAINT `fk_os_clientes1` FOREIGN KEY (`clientes_id`) REFERENCES `clientes` (`idClientes`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_os_lancamentos1` FOREIGN KEY (`lancamento`) REFERENCES `lancamentos` (`idLancamentos`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_os_tecnicos` FOREIGN KEY (`tecnico_id`) REFERENCES `tecnicos` (`idTecnicos`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_os_usuarios1` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`idUsuarios`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `os`
--

LOCK TABLES `os` WRITE;
/*!40000 ALTER TABLE `os` DISABLE KEYS */;
INSERT INTO `os` VALUES (1,'2026-06-01','2026-06-05','90 dias','Notebook Dell Inspiron 15','Lentidão extrema e travamentos constantes','Finalizado','Realizada a formatação com instalação de SSD de alta velocidade.','Substituído o HDD defeituoso por SSD Kingston 480GB e reinstalado o Windows 11 com todos os drivers.',300.00,19.00,19.00,'real',1,1,NULL,1,NULL,2),(2,'2026-06-10',NULL,'','Infraestrutura da Loja Física (Rede local)','Configurar novos pontos de acesso Wi-Fi e organizar cabos.','Em Andamento','Requer passagem de cabo de rede Cat6.','',379.90,0.00,0.00,NULL,2,1,NULL,0,NULL,1);
/*!40000 ALTER TABLE `os` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissoes`
--

DROP TABLE IF EXISTS `permissoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permissoes` (
  `idPermissao` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(80) NOT NULL,
  `permissoes` text DEFAULT NULL,
  `situacao` tinyint(1) DEFAULT NULL,
  `data` date DEFAULT NULL,
  PRIMARY KEY (`idPermissao`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissoes`
--

LOCK TABLES `permissoes` WRITE;
/*!40000 ALTER TABLE `permissoes` DISABLE KEYS */;
INSERT INTO `permissoes` VALUES (1,'Administrador','a:57:{s:8:\"aCliente\";s:1:\"1\";s:8:\"eCliente\";s:1:\"1\";s:8:\"dCliente\";s:1:\"1\";s:8:\"vCliente\";s:1:\"1\";s:8:\"aProduto\";s:1:\"1\";s:8:\"eProduto\";s:1:\"1\";s:8:\"dProduto\";s:1:\"1\";s:8:\"vProduto\";s:1:\"1\";s:8:\"aServico\";s:1:\"1\";s:8:\"eServico\";s:1:\"1\";s:8:\"dServico\";s:1:\"1\";s:8:\"vServico\";s:1:\"1\";s:3:\"aOs\";s:1:\"1\";s:3:\"eOs\";s:1:\"1\";s:3:\"dOs\";s:1:\"1\";s:3:\"vOs\";s:1:\"1\";s:6:\"aVenda\";s:1:\"1\";s:6:\"eVenda\";s:1:\"1\";s:6:\"dVenda\";s:1:\"1\";s:6:\"vVenda\";s:1:\"1\";s:9:\"aGarantia\";s:1:\"1\";s:9:\"eGarantia\";s:1:\"1\";s:9:\"dGarantia\";s:1:\"1\";s:9:\"vGarantia\";s:1:\"1\";s:8:\"aArquivo\";s:1:\"1\";s:8:\"eArquivo\";s:1:\"1\";s:8:\"dArquivo\";s:1:\"1\";s:8:\"vArquivo\";s:1:\"1\";s:10:\"aPagamento\";N;s:10:\"ePagamento\";N;s:10:\"dPagamento\";N;s:10:\"vPagamento\";N;s:11:\"aLancamento\";s:1:\"1\";s:11:\"eLancamento\";s:1:\"1\";s:11:\"dLancamento\";s:1:\"1\";s:11:\"vLancamento\";s:1:\"1\";s:8:\"cUsuario\";s:1:\"1\";s:9:\"cEmitente\";s:1:\"1\";s:10:\"cPermissao\";s:1:\"1\";s:7:\"cBackup\";s:1:\"1\";s:10:\"cAuditoria\";s:1:\"1\";s:6:\"cEmail\";s:1:\"1\";s:8:\"cSistema\";s:1:\"1\";s:8:\"rCliente\";s:1:\"1\";s:8:\"rProduto\";s:1:\"1\";s:8:\"rServico\";s:1:\"1\";s:3:\"rOs\";s:1:\"1\";s:6:\"rVenda\";s:1:\"1\";s:11:\"rFinanceiro\";s:1:\"1\";s:9:\"aCobranca\";s:1:\"1\";s:9:\"eCobranca\";s:1:\"1\";s:9:\"dCobranca\";s:1:\"1\";s:9:\"vCobranca\";s:1:\"1\";s:8:\"aTecnico\";s:1:\"1\";s:8:\"eTecnico\";s:1:\"1\";s:8:\"dTecnico\";s:1:\"1\";s:8:\"vTecnico\";s:1:\"1\";}',1,'2026-06-26');
/*!40000 ALTER TABLE `permissoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produtos`
--

DROP TABLE IF EXISTS `produtos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produtos` (
  `idProdutos` int(11) NOT NULL AUTO_INCREMENT,
  `codDeBarra` varchar(70) NOT NULL,
  `descricao` varchar(80) NOT NULL,
  `unidade` varchar(10) DEFAULT NULL,
  `precoCompra` decimal(10,2) DEFAULT NULL,
  `precoVenda` decimal(10,2) NOT NULL,
  `estoque` int(11) NOT NULL,
  `estoqueMinimo` int(11) DEFAULT NULL,
  `saida` tinyint(1) DEFAULT NULL,
  `entrada` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`idProdutos`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produtos`
--

LOCK TABLES `produtos` WRITE;
/*!40000 ALTER TABLE `produtos` DISABLE KEYS */;
INSERT INTO `produtos` VALUES (1,'7891234567890','Roteador Wi-Fi TP-Link Archer C6','UN',120.00,220.00,50,5,0,1),(2,'7891234567891','Cabo de Rede Cat6 305m','CX',180.00,299.90,15,2,0,1),(3,'7891234567892','SSD Kingston 480GB SATA3','UN',110.00,199.00,30,3,0,1);
/*!40000 ALTER TABLE `produtos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produtos_os`
--

DROP TABLE IF EXISTS `produtos_os`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produtos_os` (
  `idProdutos_os` int(11) NOT NULL AUTO_INCREMENT,
  `quantidade` int(11) NOT NULL,
  `descricao` varchar(80) DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT 0.00,
  `os_id` int(11) NOT NULL,
  `produtos_id` int(11) NOT NULL,
  `subTotal` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`idProdutos_os`),
  KEY `fk_produtos_os_os1` (`os_id`),
  KEY `fk_produtos_os_produtos1` (`produtos_id`),
  CONSTRAINT `fk_produtos_os_os1` FOREIGN KEY (`os_id`) REFERENCES `os` (`idOs`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_produtos_os_produtos1` FOREIGN KEY (`produtos_id`) REFERENCES `produtos` (`idProdutos`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produtos_os`
--

LOCK TABLES `produtos_os` WRITE;
/*!40000 ALTER TABLE `produtos_os` DISABLE KEYS */;
INSERT INTO `produtos_os` VALUES (1,1,'SSD Kingston 480GB SATA3',199.00,1,3,199.00),(2,1,'Cabo de Rede Cat6 305m',299.90,2,2,299.90);
/*!40000 ALTER TABLE `produtos_os` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resets_de_senha`
--

DROP TABLE IF EXISTS `resets_de_senha`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `resets_de_senha` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(200) NOT NULL,
  `token` varchar(255) NOT NULL,
  `data_expiracao` datetime NOT NULL,
  `token_utilizado` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resets_de_senha`
--

LOCK TABLES `resets_de_senha` WRITE;
/*!40000 ALTER TABLE `resets_de_senha` DISABLE KEYS */;
/*!40000 ALTER TABLE `resets_de_senha` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `servicos`
--

DROP TABLE IF EXISTS `servicos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `servicos` (
  `idServicos` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(45) NOT NULL,
  `descricao` varchar(45) DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  PRIMARY KEY (`idServicos`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servicos`
--

LOCK TABLES `servicos` WRITE;
/*!40000 ALTER TABLE `servicos` DISABLE KEYS */;
INSERT INTO `servicos` VALUES (1,'Formatação de Computador','Instalação de S.O., drivers e backup de dados',120.00),(2,'Configuração de Roteador / Rede Wi-Fi','Configuração de redes domésticas ou corporati',80.00),(3,'Instalação de Câmeras de Segurança (CFTV)','Instalação física e configuração de acesso re',150.00);
/*!40000 ALTER TABLE `servicos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `servicos_os`
--

DROP TABLE IF EXISTS `servicos_os`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `servicos_os` (
  `idServicos_os` int(11) NOT NULL AUTO_INCREMENT,
  `servico` varchar(80) DEFAULT NULL,
  `quantidade` double DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT 0.00,
  `os_id` int(11) NOT NULL,
  `servicos_id` int(11) NOT NULL,
  `subTotal` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`idServicos_os`),
  KEY `fk_servicos_os_os1` (`os_id`),
  KEY `fk_servicos_os_servicos1` (`servicos_id`),
  CONSTRAINT `fk_servicos_os_os1` FOREIGN KEY (`os_id`) REFERENCES `os` (`idOs`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_servicos_os_servicos1` FOREIGN KEY (`servicos_id`) REFERENCES `servicos` (`idServicos`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servicos_os`
--

LOCK TABLES `servicos_os` WRITE;
/*!40000 ALTER TABLE `servicos_os` DISABLE KEYS */;
INSERT INTO `servicos_os` VALUES (1,'Formatação de Computador',1,120.00,1,1,120.00),(2,'Configuração de Roteador / Rede Wi-Fi',1,80.00,2,2,80.00);
/*!40000 ALTER TABLE `servicos_os` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tecnicos`
--

DROP TABLE IF EXISTS `tecnicos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tecnicos` (
  `idTecnicos` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(80) DEFAULT NULL,
  `logradouro` varchar(100) DEFAULT NULL,
  `numero` varchar(10) DEFAULT NULL,
  `bairro` varchar(60) DEFAULT NULL,
  `cidade` varchar(60) DEFAULT NULL,
  `estado` varchar(2) DEFAULT NULL,
  `cep` varchar(9) DEFAULT NULL,
  `cargo` varchar(60) DEFAULT NULL,
  `situacao` enum('Ativo','Inativo') DEFAULT 'Ativo',
  `foto` varchar(200) DEFAULT NULL,
  `criado_em` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`idTecnicos`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tecnicos`
--

LOCK TABLES `tecnicos` WRITE;
/*!40000 ALTER TABLE `tecnicos` DISABLE KEYS */;
INSERT INTO `tecnicos` VALUES (1,'Carlos Souza','234.567.890-11','(93) 99111-2222','carlos.tecnico@orixios.com.br','Rua 24 de Dezembro','789','Cidade Nova','Oriximiná','PA','68270-000','Técnico de Redes','Ativo',NULL,'2026-06-27 11:17:56'),(2,'Ana Paula Costa','345.678.901-22','(93) 99222-3333','ana.tecnica@orixios.com.br','Rua Barão do Rio Branco','321','Centro','Oriximiná','PA','68270-000','Técnica em Hardware','Ativo',NULL,'2026-06-27 11:17:56');
/*!40000 ALTER TABLE `tecnicos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `idUsuarios` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(80) NOT NULL,
  `rg` varchar(20) DEFAULT NULL,
  `cpf` varchar(20) NOT NULL,
  `cep` varchar(9) NOT NULL,
  `rua` varchar(70) DEFAULT NULL,
  `numero` varchar(15) DEFAULT NULL,
  `bairro` varchar(45) DEFAULT NULL,
  `cidade` varchar(45) DEFAULT NULL,
  `estado` varchar(20) DEFAULT NULL,
  `email` varchar(80) NOT NULL,
  `senha` varchar(200) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `celular` varchar(20) DEFAULT NULL,
  `situacao` tinyint(1) NOT NULL,
  `dataCadastro` date NOT NULL,
  `permissoes_id` int(11) NOT NULL,
  `dataExpiracao` date DEFAULT NULL,
  `url_image_user` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`idUsuarios`),
  KEY `fk_usuarios_permissoes1_idx` (`permissoes_id`),
  CONSTRAINT `fk_usuarios_permissoes1` FOREIGN KEY (`permissoes_id`) REFERENCES `permissoes` (`idPermissao`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Admin','MG-25.502.560','517.565.356-39','01024-900','R. Cantareira','306','Centro Histórico de São Paulo','São Paulo','SP','admin@admin.com','$2y$10$lAW0AXb0JLZxR0yDdfcBcu3BN9c2AXKKjKTdug7Or0pr6cSGtgyGO','0000-0000','',1,'2018-09-09',1,'2030-01-01',NULL);
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendas`
--

DROP TABLE IF EXISTS `vendas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendas` (
  `idVendas` int(11) NOT NULL AUTO_INCREMENT,
  `dataVenda` date DEFAULT NULL,
  `valorTotal` decimal(10,2) DEFAULT 0.00,
  `desconto` decimal(10,2) DEFAULT 0.00,
  `valor_desconto` decimal(10,2) DEFAULT 0.00,
  `tipo_desconto` varchar(8) DEFAULT NULL,
  `faturado` tinyint(1) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `observacoes_cliente` text DEFAULT NULL,
  `clientes_id` int(11) NOT NULL,
  `usuarios_id` int(11) DEFAULT NULL,
  `lancamentos_id` int(11) DEFAULT NULL,
  `status` varchar(45) DEFAULT NULL,
  `garantia` int(11) DEFAULT NULL,
  PRIMARY KEY (`idVendas`),
  KEY `fk_vendas_clientes1` (`clientes_id`),
  KEY `fk_vendas_usuarios1` (`usuarios_id`),
  KEY `fk_vendas_lancamentos1` (`lancamentos_id`),
  CONSTRAINT `fk_vendas_clientes1` FOREIGN KEY (`clientes_id`) REFERENCES `clientes` (`idClientes`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_vendas_lancamentos1` FOREIGN KEY (`lancamentos_id`) REFERENCES `lancamentos` (`idLancamentos`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_vendas_usuarios1` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`idUsuarios`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendas`
--

LOCK TABLES `vendas` WRITE;
/*!40000 ALTER TABLE `vendas` DISABLE KEYS */;
/*!40000 ALTER TABLE `vendas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `whatsapp_config`
--

DROP TABLE IF EXISTS `whatsapp_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `whatsapp_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `instancia` varchar(80) NOT NULL,
  `apikey` varchar(200) NOT NULL,
  `base_url` varchar(200) NOT NULL,
  `status` enum('conectado','desconectado','pendente') DEFAULT 'pendente',
  `atualizado` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `whatsapp_config`
--

LOCK TABLES `whatsapp_config` WRITE;
/*!40000 ALTER TABLE `whatsapp_config` DISABLE KEYS */;
/*!40000 ALTER TABLE `whatsapp_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'mapos'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-27 15:51:42
