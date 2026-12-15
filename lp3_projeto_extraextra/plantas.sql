DROP TABLE IF EXISTS `plantas`;
CREATE TABLE plantas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especie VARCHAR(100),
    local_plantio VARCHAR(100),
    data_plantio DATE,
    frequencia_rega INT,
    luz_solar VARCHAR(20),
    altura DECIMAL(5,2),
    observacoes TEXT,
    ativa BOOLEAN DEFAULT TRUE,
    foto VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;