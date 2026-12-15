DROP TABLE IF EXISTS `jogos`;
CREATE TABLE `jogos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(150) NOT NULL,
  `plataforma` varchar(50) DEFAULT NULL,
  `genero` varchar(50) DEFAULT NULL,
  `desenvolvedora` varchar(100) DEFAULT NULL,
  `ano_lancamento` int(11) DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT NULL,
  `data_aquisicao` date DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `disponivel` tinyint(1) DEFAULT 1,
  `capa` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;