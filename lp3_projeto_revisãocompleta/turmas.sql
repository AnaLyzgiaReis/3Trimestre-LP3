DROP TABLE IF EXISTS turmas;
CREATE TABLE turmas (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    codigo     VARCHAR(20) NOT NULL UNIQUE,
    curso_id   INT NOT NULL,
    professor  VARCHAR(100) NULL,
    sala       VARCHAR(20)  NULL,
    horario    VARCHAR(50)  NULL,
    vagas      INT          NULL,
    ativa      BOOLEAN      DEFAULT TRUE,
    CONSTRAINT fk_turmas_curso FOREIGN KEY (curso_id) REFERENCES cursos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;