DROP TABLE IF EXISTS `animais`;
CREATE TABLE `animais` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome_animal` varchar(100) NOT NULL,
  `especie` varchar(50) DEFAULT NULL,
  `raca` varchar(50) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `peso` decimal(6,2) DEFAULT NULL,
  `nome_tutor` varchar(100) DEFAULT NULL,
  `telefone_tutor` varchar(20) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `vacinado` tinyint(1) DEFAULT 0,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;