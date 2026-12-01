-- Banco de dados do Cineflix (versão completa, com diretores e filmes cadastrados)

CREATE DATABASE IF NOT EXISTS cinema_senai;

USE cinema_senai;

-- Usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    foto_url VARCHAR(255)
);

-- Diretores
CREATE TABLE diretores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    estilo VARCHAR(100) NOT NULL,
    pais VARCHAR(80) NOT NULL,
    foto_url VARCHAR(255)
);

-- Filmes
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

-- Avaliações (uma por usuário e filme)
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

-- Minha lista
CREATE TABLE favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filme_id INT NOT NULL,
    usuario_id INT NOT NULL,
    UNIQUE (filme_id, usuario_id),
    FOREIGN KEY (filme_id) REFERENCES filmes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Índices da busca
CREATE INDEX idx_filmes_titulo ON filmes(titulo);
CREATE INDEX idx_filmes_genero ON filmes(genero);

-- Usuário admin (senha 123, em hash bcrypt)
INSERT INTO usuarios (usuario, senha) VALUES
('admin', '$2y$12$zw1c2aDgt4HHnAzXc3g3dOV6Mn96Dm2UaSIketIhYe1xmtuaJG6qa');

-- Diretores (as fotos ficam na pasta img)
INSERT INTO diretores (nome, estilo, pais, foto_url) VALUES
('Frank Darabont', 'Drama carcerário e adaptações de Stephen King', 'Estados Unidos', 'img/diretor_frank-darabont.jpg'),
('Francis Ford Coppola', 'Épicos de crime e drama familiar', 'Estados Unidos', 'img/diretor_francis-ford-coppola.jpg'),
('Christopher Nolan', 'Narrativas complexas e grandes produções autorais', 'Reino Unido', 'img/diretor_christopher-nolan.jpg'),
('Sidney Lumet', 'Drama judicial e realismo urbano', 'Estados Unidos', 'img/diretor_sidney-lumet.jpg'),
('Steven Spielberg', 'Aventura, ficção científica e dramas históricos', 'Estados Unidos', 'img/diretor_steven-spielberg.jpg'),
('Peter Jackson', 'Fantasia épica', 'Nova Zelândia', 'img/diretor_peter-jackson.jpg'),
('Quentin Tarantino', 'Violência estilizada, diálogos longos e narrativa fora de ordem', 'Estados Unidos', 'img/diretor_quentin-tarantino.jpg'),
('Sergio Leone', 'Faroeste espaguete', 'Itália', 'img/diretor_sergio-leone.jpg'),
('Robert Zemeckis', 'Efeitos visuais e histórias emocionantes', 'Estados Unidos', 'img/diretor_robert-zemeckis.jpg'),
('Irvin Kershner', 'Ficção científica e aventura', 'Estados Unidos', 'img/diretor_irvin-kershner.jpg'),
('David Fincher', 'Suspense sombrio e psicológico', 'Estados Unidos', 'img/diretor_david-fincher.jpg');

-- Filmes (os pôsteres ficam na pasta img; trailer_url fica vazio por enquanto)
INSERT INTO filmes (diretor_id, titulo, ano_estudio, genero, trailer_url, poster_url, sinopse) VALUES
(1, 'Um Sonho de Liberdade', '1994 - Castle Rock Entertainment', 'Drama', '', 'img/poster_um-sonho-de-liberdade.jpg', 'Andy Dufresne, um banqueiro condenado pela morte da esposa, vai parar na penitenciária de Shawshank. Lá dentro ele faz amizade com Red e, ao longo de quase vinte anos, nunca perde a esperança de ser livre.'),
(2, 'O Poderoso Chefão', '1972 - Paramount Pictures', 'Crime', '', 'img/poster_o-poderoso-chefao.jpg', 'A família Corleone é uma das mais poderosas da máfia de Nova York. Quando o chefe Vito sofre um atentado, o filho mais novo, Michael, que queria ficar fora dos negócios, acaba assumindo o comando da família.'),
(2, 'O Poderoso Chefão II', '1974 - Paramount Pictures', 'Crime', '', 'img/poster_o-poderoso-chefao-2.jpg', 'O filme mostra Michael Corleone tentando expandir os negócios da família enquanto enfrenta traições, e conta em paralelo como o jovem Vito saiu da Sicília e começou a construir seu poder em Nova York.'),
(3, 'Batman: O Cavaleiro das Trevas', '2008 - Warner Bros.', 'Ação', '', 'img/poster_batman-o-cavaleiro-das-trevas.jpg', 'Batman, o tenente Gordon e o promotor Harvey Dent tentam acabar com o crime em Gotham, mas aparece o Coringa, um criminoso sem limites que quer espalhar o caos na cidade e testar até onde vai a moral do herói.'),
(4, '12 Homens e uma Sentença', '1957 - United Artists', 'Drama', '', 'img/poster_12-homens-e-uma-sentenca.jpg', 'Doze jurados se trancam numa sala para decidir se um jovem acusado de matar o pai é culpado. Todos parecem ter certeza do voto, até que um deles começa a levantar dúvidas e a discussão toma conta da sala.'),
(5, 'A Lista de Schindler', '1993 - Universal Pictures', 'Drama', '', 'img/poster_a-lista-de-schindler.jpg', 'Durante a Segunda Guerra Mundial, o empresário alemão Oskar Schindler vê o que acontece com os judeus poloneses e usa sua fábrica e seu dinheiro para salvar mais de mil pessoas da morte.'),
(6, 'O Senhor dos Anéis: O Retorno do Rei', '2003 - New Line Cinema', 'Fantasia', '', 'img/poster_senhor-dos-aneis-o-retorno-do-rei.jpg', 'Na parte final da trilogia, Gandalf e Aragorn reúnem os povos livres para a batalha contra o exército de Sauron, enquanto Frodo e Sam seguem rumo à Montanha da Perdição para destruir o Anel.'),
(7, 'Pulp Fiction: Tempo de Violência', '1994 - Miramax', 'Crime', '', 'img/poster_pulp-fiction.jpg', 'Vários personagens do mundo do crime de Los Angeles, como dois assassinos de aluguel, um boxeador e a esposa de um chefão, têm as histórias cruzadas em episódios contados fora de ordem.'),
(8, 'Três Homens em Conflito', '1966 - United Artists', 'Faroeste', '', 'img/poster_tres-homens-em-conflito.jpg', 'Durante a Guerra Civil americana, três pistoleiros, conhecidos como o Bom, o Mau e o Feio, disputam um tesouro enterrado em um cemitério e cada um quer chegar primeiro.'),
(6, 'O Senhor dos Anéis: A Sociedade do Anel', '2001 - New Line Cinema', 'Fantasia', '', 'img/poster_senhor-dos-aneis-a-sociedade-do-anel.jpg', 'O hobbit Frodo recebe um anel poderoso e descobre que precisa destruí-lo. Ele sai do Condado com oito companheiros formando a Sociedade do Anel para atravessar a Terra-média.'),
(9, 'Forrest Gump: O Contador de Histórias', '1994 - Paramount Pictures', 'Drama', '', 'img/poster_forrest-gump.jpg', 'Forrest é um homem simples e de bom coração que, sem planejar, acaba participando de vários momentos marcantes da história americana, sempre pensando em seu grande amor, Jenny.'),
(10, 'Star Wars: Episódio V - O Império Contra-Ataca', '1980 - Lucasfilm', 'Ficção Científica', '', 'img/poster_star-wars-o-imperio-contra-ataca.jpg', 'Depois de uma derrota na base de Hoth, os rebeldes se espalham. Luke vai treinar com o mestre Yoda, enquanto Han e Leia são perseguidos por Darth Vader, que guarda uma revelação sobre Luke.'),
(3, 'A Origem', '2010 - Warner Bros.', 'Ficção Científica', '', 'img/poster_a-origem.jpg', 'Dom Cobb é um ladrão que rouba segredos entrando nos sonhos das pessoas. Para poder voltar para casa, ele aceita um trabalho quase impossível: implantar uma ideia na mente de alguém.'),
(11, 'Clube da Luta', '1999 - 20th Century Fox', 'Drama', '', 'img/poster_clube-da-luta.jpg', 'Um funcionário de escritório com insônia conhece o vendedor de sabão Tyler Durden e os dois criam um clube de lutas clandestino, que aos poucos vira algo muito maior e perigoso.'),
(6, 'O Senhor dos Anéis: As Duas Torres', '2002 - New Line Cinema', 'Fantasia', '', 'img/poster_senhor-dos-aneis-as-duas-torres.jpg', 'A Sociedade se separa: Frodo e Sam seguem para Mordor guiados por Gollum, enquanto Aragorn, Legolas e Gimli ajudam o reino de Rohan a resistir ao ataque de Saruman em Helm.');