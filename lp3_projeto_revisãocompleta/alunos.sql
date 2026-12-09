DROP TABLE IF EXISTS alunos;
CREATE TABLE alunos (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(120) NOT NULL,
    matricula       VARCHAR(20)  NOT NULL UNIQUE,
    email           VARCHAR(100) NULL,
    telefone        VARCHAR(20)  NULL,
    data_nascimento DATE         NULL,
    curso           VARCHAR(80)  NULL,
    ativo           BOOLEAN      DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;