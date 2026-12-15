DROP TABLE IF EXISTS `reservas`;
CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hospede VARCHAR(100) NOT NULL,
    quarto VARCHAR(20),
    data_checkin DATE NOT NULL,
    data_checkout DATE NOT NULL,
    numero_hospedes INT,
    valor_total DECIMAL(10,2),
    observacoes TEXT,
    confirmada BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;