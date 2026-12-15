DROP TABLE IF EXISTS `emprestimos`;
CREATE TABLE `emprestimos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_livro` int(11) UNSIGNED DEFAULT NULL,
  `id_filme` int(11) DEFAULT NULL,
  `nome_locatario` varchar(100) NOT NULL,
  `telefone_locatario` varchar(20) DEFAULT NULL,
  `data_emprestimo` date NOT NULL,
  `data_devolucao_prevista` date DEFAULT NULL,
  `data_devolucao_real` date DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `devolvido` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_emprestimos_livro` (`id_livro`),
  KEY `idx_emprestimos_filme` (`id_filme`),
  CONSTRAINT `fk_emprestimos_livro`
    FOREIGN KEY (`id_livro`) REFERENCES `livros` (`id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL,
  CONSTRAINT `fk_emprestimos_filme`
    FOREIGN KEY (`id_filme`) REFERENCES `filmes` (`id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;