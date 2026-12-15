DROP TABLE IF EXISTS `viagens`;
CREATE TABLE viagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destino VARCHAR(150) NOT NULL,
    pais VARCHAR(100),
    cidade VARCHAR(100),
    data_ida DATE NOT NULL,
    data_volta DATE,
    transporte VARCHAR(50),
    hospedagem VARCHAR(150),
    valor DECIMAL(10,2),
    quantidade_pessoas INT DEFAULT 1,
    duracao_dias INT,
    observacoes TEXT,
    realizada BOOLEAN DEFAULT FALSE,
    foto VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;