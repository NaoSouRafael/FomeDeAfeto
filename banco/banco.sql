CREATE DATABASE IF NOT EXISTS adocao_pets;
USE adocao_pets;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    tipo ENUM('comum', 'ong', 'adm') DEFAULT 'comum',
    
    -- Campos específicos da ONG
    cnpj VARCHAR(20),
    chave_pix VARCHAR(100),
    redes_sociais VARCHAR(255),
    foto_url VARCHAR(255),
    
    -- Preferências de notificação do adotante comum
    pref_especie VARCHAR(50),
    pref_porte VARCHAR(50),
    pref_raca VARCHAR(100),
    pref_cor VARCHAR(50),
    
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS animais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    especie ENUM('cachorro', 'gato', 'outro') NOT NULL,
    porte ENUM('pequeno', 'medio', 'grande') NOT NULL,
    sexo ENUM('macho', 'femea') NOT NULL,
    idade_aproximada VARCHAR(50),
    descricao TEXT,
    foto_url VARCHAR(255),
    status ENUM('disponivel', 'adotado', 'em_processo') DEFAULT 'disponivel',
    cadastrado_por INT,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cadastrado_por) REFERENCES usuarios(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS pedidos_adocao (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    animal_id INT NOT NULL,
    mensagem TEXT,
    status ENUM('pendente', 'aprovada', 'rejeitada') DEFAULT 'pendente',
    data_solicitacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (animal_id) REFERENCES animais(id) ON DELETE CASCADE
);

CREATE DATABASE IF NOT EXISTS adocao_pets 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE adocao_pets;

-- Adicione raca e cor na tabela animais:
ALTER TABLE animais 
ADD COLUMN raca VARCHAR(100) AFTER porte,
ADD COLUMN cor VARCHAR(50) AFTER raca;

ALTER TABLE animais
ADD COLUMN raca VARCHAR(100) AFTER especie,
ADD COLUMN cor VARCHAR(50) AFTER idade_aproximada,
ADD COLUMN castrado TINYINT(1) DEFAULT 0 AFTER cor,
ADD COLUMN vacinado TINYINT(1) DEFAULT 0 AFTER castrado,
ADD COLUMN desvermifugado TINYINT(1) DEFAULT 0 AFTER vacinado,
ADD COLUMN necessidades_especiais TINYINT(1) DEFAULT 0 AFTER desvermifugado,
ADD COLUMN detalhe_especial VARCHAR(255) NULL AFTER necessidades_especiais;