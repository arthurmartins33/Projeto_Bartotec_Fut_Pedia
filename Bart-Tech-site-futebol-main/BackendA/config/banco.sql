-- Criar o banco de dados
CREATE DATABASE IF NOT EXISTS futebolpedia;
USE futebolpedia;

-- ==============================
-- TABELA: usuários
-- ==============================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('comum', 'reporter') DEFAULT 'comum',
    pontuacao_total INT DEFAULT 0,
    idade INT,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- TABELA: times
-- ==============================
CREATE TABLE IF NOT EXISTS times (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    pais VARCHAR(50),
    escudo_url VARCHAR(255),
    fundacao YEAR,
    estadio VARCHAR(100)
);

-- ==============================
-- TABELA: campeonatos
-- ==============================
CREATE TABLE IF NOT EXISTS campeonatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    pais VARCHAR(50),
    temporada YEAR,
    organizador VARCHAR(100)
);

-- ==============================
-- TABELA: partidas
-- ==============================
CREATE TABLE IF NOT EXISTS partidas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campeonato_id INT,
    time_casa_id INT,
    time_fora_id INT,
    gols_casa INT DEFAULT 0,
    gols_fora INT DEFAULT 0,
    data_partida DATETIME,
    FOREIGN KEY (campeonato_id) REFERENCES campeonatos(id) ON DELETE CASCADE,
    FOREIGN KEY (time_casa_id) REFERENCES times(id) ON DELETE CASCADE,
    FOREIGN KEY (time_fora_id) REFERENCES times(id) ON DELETE CASCADE
);

-- ==============================
-- TABELA: notícias
-- ==============================
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    resumo TEXT,
    conteudo TEXT,
    imagem_url VARCHAR(255),
    reporter_id INT NULL,
    fonte_api VARCHAR(100) NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reporter_id) REFERENCES usuarios(id) ON DELETE SET NULL
);