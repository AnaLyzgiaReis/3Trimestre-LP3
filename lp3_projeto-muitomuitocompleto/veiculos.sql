CREATE TABLE veiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    placa CHAR(7) NOT NULL UNIQUE,
    marca VARCHAR(50) NOT NULL,
    modelo VARCHAR(60) NOT NULL,
    ano_fabricacao INT,
    quilometragem DECIMAL(10,1),
    observacoes TEXT,
    disponivel BOOLEAN DEFAULT TRUE
);

/* COMO O PROFESSOR ENTREGOU
CREATE TABLE veiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    placa CHAR(7) NOT NULL UNIQUE,
    marca VARCHAR(50) NOT NULL,
    modelo VARCHAR(60) NOT NULL,
    ano_fabricacao INT,
    quilometragem DECIMAL(10,1),
    observacoes TEXT,
    disponivel BOOLEAN DEFAULT TRUE
);