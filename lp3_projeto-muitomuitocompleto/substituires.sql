DROP TABLE IF EXISTS `substituires`;
CREATE TABLE `substituires` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `texto_caractere` varchar(150) NOT NULL,
  `texto_opcional` varchar(100) DEFAULT NULL,
  `texto_curto` varchar(20) DEFAULT NULL,
  `texto_semcaractere` text DEFAULT NULL,
  `data_simples` date DEFAULT NULL,
  `data_completa` datetime DEFAULT NULL,
  `data_ano` int(11) DEFAULT NULL,
  `numero_inteiro` int(11) DEFAULT NULL,
  `numero_decimal` decimal(10,2) DEFAULT NULL,
  `selecionar_opcao` varchar(50) DEFAULT NULL,
  `disponivel` tinyint(1) DEFAULT 1,
  `imagem` varchar(255) DEFAULT NULL,
  `id_relacionamento` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_substituires_relacionamento` (`id_relacionamento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;