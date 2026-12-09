DROP TABLE IF EXISTS consultas;
CREATE TABLE consultas (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id     INT NOT NULL,
    funcionario_id INT NOT NULL,
    data_consulta  DATETIME NOT NULL,
    valor          DECIMAL(10,2) NULL,
    diagnostico    TEXT NULL,
    realizada      BOOLEAN DEFAULT FALSE,
    CONSTRAINT fk_consultas_cliente     FOREIGN KEY (cliente_id)     REFERENCES clientes(id),
    CONSTRAINT fk_consultas_funcionario FOREIGN KEY (funcionario_id) REFERENCES funcionarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;