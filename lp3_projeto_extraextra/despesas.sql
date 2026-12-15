DROP TABLE IF EXISTS `despesas`;
CREATE TABLE despesas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(150) NOT NULL,
    categoria VARCHAR(50),
    valor DECIMAL(10,2) NOT NULL,
    quantidade INT DEFAULT 1,
    data_despesa DATE NOT NULL,
    forma_pagamento VARCHAR(30),
    observacoes TEXT,
    pago BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;