DROP TABLE IF EXISTS `pedidos`;
CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_cliente` int(11) DEFAULT NULL,
  `id_produto` int(11) DEFAULT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `valor_unitario` decimal(10,2) NOT NULL,
  `data_pedido` datetime DEFAULT CURRENT_TIMESTAMP,
  `observacoes` text DEFAULT NULL,
  `entregue` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_pedidos_cliente` (`id_cliente`),
  KEY `idx_pedidos_produto` (`id_produto`),
  CONSTRAINT `fk_pedidos_cliente`
    FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL,
  CONSTRAINT `fk_pedidos_produto`
    FOREIGN KEY (`id_produto`) REFERENCES `produtos` (`id`)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;