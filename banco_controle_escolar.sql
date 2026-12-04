-- =====================================================
--  Sistema de Controle Escolar  (MySQL / MariaDB)
--  Banco mantido como "Alunos" para funcionar com o conexao.php atual
-- =====================================================
CREATE DATABASE IF NOT EXISTS Alunos
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE Alunos;

-- ALUNOS (CRUD já existente)
CREATE TABLE IF NOT EXISTS alunos (
    id_alunos INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100) NOT NULL,
    idade     INT          NOT NULL,
    email     VARCHAR(100) NOT NULL UNIQUE,
    cidade    VARCHAR(80)  NOT NULL
) ENGINE=InnoDB;

-- PROFESSORES (novo CRUD)
CREATE TABLE IF NOT EXISTS professores (
    id_professores INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    telefone   VARCHAR(20)  NOT NULL,
    disciplina VARCHAR(100) NOT NULL,
    titulacao  ENUM('Graduação','Especialização','Mestrado','Doutorado') NOT NULL,
    cidade     VARCHAR(80)  NOT NULL
) ENGINE=InnoDB;

-- ESTRUTURA PARA EVOLUÇÃO DO SISTEMA (ainda sem telas)
CREATE TABLE IF NOT EXISTS disciplinas (
    id_disciplinas INT AUTO_INCREMENT PRIMARY KEY,
    nome           VARCHAR(100) NOT NULL UNIQUE,
    carga_horaria  INT NOT NULL,
    id_professores INT NULL,
    FOREIGN KEY (id_professores) REFERENCES professores(id_professores)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS turmas (
    id_turmas INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(50) NOT NULL,
    ano       INT NOT NULL,
    turno     ENUM('Manhã','Tarde','Noite') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS matriculas (
    id_matriculas INT AUTO_INCREMENT PRIMARY KEY,
    id_alunos INT NOT NULL,
    id_turmas INT NOT NULL,
    data_matricula DATE NOT NULL DEFAULT (CURRENT_DATE),
    UNIQUE (id_alunos, id_turmas),
    FOREIGN KEY (id_alunos) REFERENCES alunos(id_alunos) ON DELETE CASCADE,
    FOREIGN KEY (id_turmas) REFERENCES turmas(id_turmas) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Dados de exemplo
INSERT IGNORE INTO professores (nome,email,telefone,disciplina,titulacao,cidade) VALUES
('Marina Duarte','marina.duarte@escola.com','(11) 98888-1111','Matemática','Mestrado','São Paulo'),
('Carlos Teixeira','carlos.teixeira@escola.com','(11) 97777-2222','História','Especialização','Osasco');
