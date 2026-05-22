CREATE DATABASE IF NOT EXISTS stock_system;
USE stock_system;

-- USERS

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(100) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL

);

-- PRODUTOS

CREATE TABLE produtos (

    id INT AUTO_INCREMENT PRIMARY KEY,

    nome VARCHAR(255) NOT NULL,

    status ENUM(
        'Disponível',
        'Emprestado'
    ) DEFAULT 'Disponível',

    utilizador VARCHAR(255) DEFAULT NULL,

    observacoes TEXT DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- MOVIMENTOS

CREATE TABLE movimentos (

    id INT AUTO_INCREMENT PRIMARY KEY,

    produto_id INT NOT NULL,

    tipo ENUM(
        'criado',
        'emprestado',
        'devolvido',
        'eliminado'
    ) NOT NULL,

    observacoes TEXT DEFAULT NULL,

    user_id INT DEFAULT NULL,

    data TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (produto_id)
    REFERENCES produtos(id)
    ON DELETE CASCADE,

    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE SET NULL

);


