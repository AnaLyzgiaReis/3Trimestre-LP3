DROP TABLE IF EXISTS `treinos`;
CREATE TABLE treinos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    grupo_muscular VARCHAR(50),
    series INT,
    repeticoes INT,
    carga DECIMAL(6,2),
    dia_semana VARCHAR(20),
    duracao INT,
    observacoes TEXT,
    ativo BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;