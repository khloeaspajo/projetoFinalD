-- ==========================================
-- BANCO DE DADOS — JU'KHLO BEAUTY (lulu)
-- Importe este arquivo no phpMyAdmin (XAMPP)
-- ==========================================

CREATE DATABASE IF NOT EXISTS lulu
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE lulu;

-- Tabela de usuários (clientes e administradores)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    cpf VARCHAR(20) DEFAULT '',
    telefone VARCHAR(20) NOT NULL,
    endereco VARCHAR(255) DEFAULT '',
    senha VARCHAR(255) NOT NULL,
    tipo VARCHAR(20) NOT NULL DEFAULT 'cliente'
);

-- Tabela de produtos
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    quantidade INT NOT NULL DEFAULT 0,
    imagem VARCHAR(255) NOT NULL,
    desconto INT NOT NULL DEFAULT 0
);

-- Tabela de avaliações dos produtos
CREATE TABLE IF NOT EXISTS avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    usuario_id INT NULL,
    nome_avaliador VARCHAR(100) NOT NULL,
    estrelas INT NOT NULL,
    comentario TEXT NOT NULL,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabela do carrinho de compras
CREATE TABLE IF NOT EXISTS carrinho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
);

-- Tabela de pedidos realizados
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_pedido VARCHAR(20) NOT NULL,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    valor_total DECIMAL(10, 2) NOT NULL,
    cupom VARCHAR(30) DEFAULT '',
    data_pedido DATE NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'ativo',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
);

-- ==========================================
-- DADOS INICIAIS
-- Senha padrão dos usuários abaixo: 1234
-- ==========================================

INSERT INTO usuarios (nome, email, cpf, telefone, endereco, senha, tipo) VALUES
('admin', 'admin@jukhlo.com', '000.000.000-00', '(00) 00000-0000', 'Sede Ju''Khlo Beauty', '$2y$10$eB9NbdwufNxHa33utOeIZukvLwu0aXa8.v8IomDNDaatAdi0WN2tm', 'admin'),
('Maria Clara Silva', 'mariaclara@exemplo.com', '000.000.000-00', '(00) 90000-0000', 'Rua das Flores, 123, Centro', '$2y$10$eB9NbdwufNxHa33utOeIZukvLwu0aXa8.v8IomDNDaatAdi0WN2tm', 'cliente');

INSERT INTO produtos (nome, preco, quantidade, imagem, desconto) VALUES
('Batom', 100.00, 10, 'imagens/baton.avif', 10),
('Rímel', 50.00, 15, 'imagens/rimel.webp', 15),
('Pincel', 30.00, 20, 'imagens/pincelaa.webp', 10),
('Paleta 1', 150.00, 8, 'imagens/paleta.png', 10),
('Corretivo', 80.00, 12, 'imagens/corretivo.webp', 10),
('Esponja', 50.00, 25, 'imagens/esponja.webp', 10),
('Pó compacto', 50.00, 14, 'imagens/poc.webp', 10),
('Gloss', 100.00, 18, 'imagens/gloss.png', 10),
('Paleta 2', 200.00, 6, 'imagens/paletadesombras.png', 10),
('Base', 200.00, 9, 'imagens/base.png', 10);

INSERT INTO avaliacoes (produto_id, nome_avaliador, estrelas, comentario) VALUES
(1, 'Claudia', 5, 'O batom é original e tem a qualidade que eu já conhecia. Recomendo.'),
(1, 'Mariana', 3, 'A cor é diferente do anúncio.'),
(2, 'Beatriz', 5, 'Alonga muito os cílios e não borra durante o dia.'),
(2, 'Larissa', 4, 'Gostei bastante, seca rápido e tem boa fixação.'),
(3, 'Camila', 5, 'Cerdas super macias, esfuma muito bem o pó e o blush.'),
(3, 'Fernanda', 4, 'Ótimo custo-benefício, chegou bem embalado.'),
(4, 'Juliana', 5, 'Cores lindas e muito pigmentadas, uso todos os dias!'),
(4, 'Amanda', 4, 'A embalagem com espelho é muito prática para levar na bolsa.'),
(5, 'Rafaela', 5, 'Cobre bem as olheiras sem acumular nas linhas.'),
(5, 'Bianca', 4, 'Textura leve e fácil de espalhar com a esponja.'),
(6, 'Letícia', 5, 'Fica bem fofinha quando umedecida e deixa a base uniforme.'),
(6, 'Sofia', 4, 'Muito boa e fácil de lavar depois do uso.'),
(7, 'Gabriela', 5, 'Controla bem o brilho da pele e o acabamento é bem fininho.'),
(7, 'Bruna', 4, 'A embalagem lilás é linda e o pó tem ótima duração.'),
(8, 'Isabela', 5, 'Brilho incrível e não deixa os lábios grudentos.'),
(8, 'Carolina', 5, 'Cheirinho maravilhoso e hidrata muito bem!'),
(9, 'Natália', 5, 'Os tons brilhantes são perfeitos para maquiagem de festa!'),
(9, 'Vitória', 4, 'Pigmentação excelente e ainda acompanha pincel.'),
(10, 'Patrícia', 5, 'Deixa a pele aveludada e dura o dia inteiro.'),
(10, 'Helena', 4, 'Boa cobertura sem pesar no rosto.');
