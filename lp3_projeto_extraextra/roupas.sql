DROP TABLE IF EXISTS `roupas`;
CREATE TABLE roupas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    marca VARCHAR(60),
    tamanho VARCHAR(10),
    cor VARCHAR(30),
    tecido VARCHAR(50),
    preco DECIMAL(10,2),
    estoque INT DEFAULT 0,
    data_cadastro DATE,
    descricao TEXT,
    disponivel BOOLEAN DEFAULT TRUE,
    foto VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;