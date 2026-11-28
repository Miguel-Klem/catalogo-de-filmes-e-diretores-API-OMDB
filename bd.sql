-- Banco de dados do Cineflix (catálogo de filmes e diretores)

CREATE DATABASE IF NOT EXISTS cinema_senai;

USE cinema_senai;

-- Tabela de usuários (login e perfil)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto_url VARCHAR(255)
);

-- Tabela de diretores
CREATE TABLE diretores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    estilo VARCHAR(100) NOT NULL,
    pais VARCHAR(80) NOT NULL,
    foto_url VARCHAR(255)
);

-- Tabela de filmes (cada filme pertence a um diretor)
CREATE TABLE filmes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    diretor_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    ano_estudio VARCHAR(100),
    genero VARCHAR(80) NOT NULL,
    trailer_url VARCHAR(255),
    poster_url VARCHAR(255),
    sinopse TEXT,
    FOREIGN KEY (diretor_id) REFERENCES diretores(id)
);

-- Tabela de avaliações (cada usuário avalia um filme uma vez, nota de 1 a 5)
CREATE TABLE avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filme_id INT NOT NULL,
    usuario_id INT NOT NULL,
    nota INT NOT NULL,
    comentario TEXT,
    UNIQUE (filme_id, usuario_id),
    FOREIGN KEY (filme_id) REFERENCES filmes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabela de favoritos (a "Minha lista" de cada usuário)
CREATE TABLE favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filme_id INT NOT NULL,
    usuario_id INT NOT NULL,
    UNIQUE (filme_id, usuario_id),
    FOREIGN KEY (filme_id) REFERENCES filmes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Índices para a busca e os filtros da Biblioteca
CREATE INDEX idx_filmes_titulo ON filmes(titulo);
CREATE INDEX idx_filmes_genero ON filmes(genero);

-- Usuário padrão: admin / senha 123 (a senha fica em hash bcrypt)
INSERT INTO usuarios (usuario, senha) VALUES
('admin', '$2y$12$zw1c2aDgt4HHnAzXc3g3dOV6Mn96Dm2UaSIketIhYe1xmtuaJG6qa');

