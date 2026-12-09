DROP TABLE IF EXISTS animais;
CREATE TABLE animais (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(80) NOT NULL,
    especie         ENUM('cachorro','gato','ave','roedor','outro') NOT NULL,
    raca            VARCHAR(60) NULL,
    data_nascimento DATE NULL,
    cliente_id      INT NOT NULL,
    peso            DECIMAL(6,2) NULL,
    castrado        BOOLEAN DEFAULT FALSE,
    CONSTRAINT fk_animais_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;