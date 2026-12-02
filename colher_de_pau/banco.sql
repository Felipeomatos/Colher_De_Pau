SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS bd_colher_de_pau
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE bd_colher_de_pau;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(60) NOT NULL UNIQUE,
    descricao VARCHAR(255),
    ilustracao VARCHAR(20) NOT NULL DEFAULT 'generico'
);

CREATE TABLE receitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    tipo ENUM('Receita', 'Tutorial') NOT NULL DEFAULT 'Receita',
    resumo VARCHAR(255) NOT NULL,
    modo_preparo TEXT NOT NULL,
    tempo_preparo SMALLINT UNSIGNED NOT NULL,
    rendimento VARCHAR(50) NOT NULL,
    dificuldade ENUM('Fácil', 'Média', 'Difícil') NOT NULL DEFAULT 'Fácil',
    imagem VARCHAR(120) NULL,
    destaque TINYINT(1) NOT NULL DEFAULT 0,
    visualizacoes INT UNSIGNED NOT NULL DEFAULT 0,
    categoria_id INT NOT NULL,
    usuario_id INT NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_receitas_titulo (titulo),
    INDEX idx_receitas_criado (criado_em)
);

CREATE TABLE ingredientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receita_id INT NOT NULL,
    quantidade VARCHAR(50) NOT NULL DEFAULT '',
    descricao VARCHAR(150) NOT NULL,
    ordem SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    FOREIGN KEY (receita_id) REFERENCES receitas(id) ON DELETE CASCADE
);

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    categoria_id INT NULL,
    titulo VARCHAR(120) NOT NULL,
    descricao TEXT NOT NULL,
    status ENUM('Pendente', 'Em produção', 'Atendido', 'Recusado') NOT NULL DEFAULT 'Pendente',
    resposta VARCHAR(255) NULL,
    receita_id INT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    FOREIGN KEY (receita_id) REFERENCES receitas(id)
);
