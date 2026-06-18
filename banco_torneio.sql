-- banco da missao do torneio infinito
-- roda isso no phpmyadmin antes de abrir o index.php

CREATE DATABASE IF NOT EXISTS torneio_infinito;
USE torneio_infinito;

CREATE TABLE IF NOT EXISTS jogadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    curso VARCHAR(80) NOT NULL,
    data_inscricao DATE NOT NULL
);

-- uns registros fake pra testar a paginacao (sao 12 no total, da 3 paginas de 5)
INSERT INTO jogadores (nome, curso, data_inscricao) VALUES
('Ana Silva', 'ADS', '2026-06-01'),
('Bruno Costa', 'Ciencia da Computacao', '2026-06-01'),
('Carla Mendes', 'Engenharia de Software', '2026-06-02'),
('Diego Souza', 'ADS', '2026-06-02'),
('Eduarda Lima', 'Sistemas de Informacao', '2026-06-03'),
('Felipe Rocha', 'ADS', '2026-06-03'),
('Gabriela Alves', 'Ciencia da Computacao', '2026-06-04'),
('Henrique Dias', 'Engenharia de Software', '2026-06-04'),
('Isabela Nunes', 'ADS', '2026-06-05'),
('Joao Pedro', 'Sistemas de Informacao', '2026-06-05'),
('Karina Freitas', 'ADS', '2026-06-06'),
('Lucas Martins', 'Ciencia da Computacao', '2026-06-06');
