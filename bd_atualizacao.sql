-- bd_atualizacao.sql
-- para quem JÁ criou o banco cinema_senai com a versão anterior do bd.sql
-- (se for criar o banco do zero, use só o bd.sql)

USE cinema_senai;

-- o usuário agora só tem usuário e senha, então o nome sai da tabela
ALTER TABLE usuarios DROP COLUMN nome;

-- foto de perfil do usuário (só rode se a coluna ainda não existir)
ALTER TABLE usuarios ADD foto_url VARCHAR(255);

-- avaliações dos filmes (só rode se a tabela ainda não existir)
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

-- minha lista (só rode se a tabela ainda não existir)
CREATE TABLE favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filme_id INT NOT NULL,
    usuario_id INT NOT NULL,
    UNIQUE (filme_id, usuario_id),
    FOREIGN KEY (filme_id) REFERENCES filmes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- OPCIONAL: se você já rodou a versão anterior, que trazia 15 filmes de exemplo,
-- apague eles assim (o catálogo da página inicial agora vem de uma API):
-- DELETE FROM favoritos;
-- DELETE FROM avaliacoes;
-- DELETE FROM filmes;
-- DELETE FROM diretores;
