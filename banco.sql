-- TechSupport | MySQL 8 / MariaDB compatível com XAMPP.
-- Crie e selecione o banco techsupport (ou o banco fornecido pela hospedagem) antes de importar.
-- Não inclui credenciais nem dados pessoais. Não apaga tabelas existentes.
SET NAMES utf8mb4;
CREATE TABLE IF NOT EXISTS usuarios (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(150) NOT NULL UNIQUE,
 email VARCHAR(190) NOT NULL UNIQUE,
 senha VARCHAR(255) NOT NULL,
 tipo ENUM('Administrador','Técnico','Usuário') NOT NULL,
 status ENUM('Ativo','Inativo') NOT NULL DEFAULT 'Ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS equipamentos (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(150) NOT NULL,
 tipo VARCHAR(100) NOT NULL,
 patrimonio VARCHAR(100) NOT NULL UNIQUE,
 setor VARCHAR(150) NOT NULL,
 status VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS chamados (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 titulo VARCHAR(255) NOT NULL,
 descricao TEXT NOT NULL,
 usuario VARCHAR(150) NOT NULL,
 equipamento VARCHAR(150) NOT NULL DEFAULT '',
 categoria ENUM('Hardware','Software','Rede/Internet','Acesso','Impressora','E-mail','Outros') NOT NULL DEFAULT 'Outros',
 prioridade ENUM('Baixa','Média','Alta','Crítica') NOT NULL,
 tecnico VARCHAR(150) NOT NULL DEFAULT '',
 status ENUM('Aberto','Em andamento','Encerrado') NOT NULL DEFAULT 'Aberto',
 INDEX idx_usuario(usuario), INDEX idx_tecnico(tecnico), INDEX idx_status(status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS comentarios (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 chamado_id INT UNSIGNED NOT NULL,
 usuario VARCHAR(150) NOT NULL,
 comentario TEXT NOT NULL,
 data VARCHAR(19) NOT NULL,
 CONSTRAINT fk_comentario_chamado FOREIGN KEY (chamado_id) REFERENCES chamados(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS historico (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 chamado_id INT UNSIGNED NOT NULL,
 usuario VARCHAR(150) NOT NULL,
 acao TEXT NOT NULL,
 status VARCHAR(50) NOT NULL,
 data VARCHAR(19) NOT NULL,
 CONSTRAINT fk_historico_chamado FOREIGN KEY (chamado_id) REFERENCES chamados(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
