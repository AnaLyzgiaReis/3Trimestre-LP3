DROP TABLE IF EXISTS `receitas`;
CREATE TABLE `receitas` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `titulo` varchar(120) NOT NULL,
    `ingredientes` text NOT NULL,
    `modo_preparo` text NOT NULL,
    `tempo_preparo` int(11) DEFAULT NULL,
    `porcoes` int(11) DEFAULT NULL,
    `dificuldade` varchar(20) DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;