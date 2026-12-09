DROP TABLE IF EXISTS projetos;
CREATE TABLE projetos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nome         VARCHAR(120) NOT NULL,
    descricao    TEXT NULL,
    data_inicio  DATE NULL,
    data_fim     DATE NULL,
    orcamento    DECIMAL(12,2) NULL,
    status       ENUM('planejado','em_andamento','concluido','cancelado') DEFAULT 'planejado',
    responsavel  VARCHAR(100) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;