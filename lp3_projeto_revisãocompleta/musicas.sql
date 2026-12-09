DROP TABLE IF EXISTS musicas;
CREATE TABLE musicas (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    titulo            VARCHAR(120) NOT NULL,
    artista           VARCHAR(100) NOT NULL,
    album             VARCHAR(100) NULL,
    duracao_segundos  INT NULL,
    ano_lancamento    INT NULL,
    genero            VARCHAR(50) NULL,
    favorita          BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;