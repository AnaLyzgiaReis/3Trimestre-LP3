DROP TABLE IF EXISTS `consultas`;
CREATE TABLE consultas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente VARCHAR(100) NOT NULL,
    medico VARCHAR(100) NOT NULL,
    especialidade VARCHAR(50),
    data_consulta DATETIME NOT NULL,
    valor DECIMAL(8,2),
    observacoes TEXT,
    realizada BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;