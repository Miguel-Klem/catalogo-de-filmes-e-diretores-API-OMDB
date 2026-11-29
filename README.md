# Cineflix

Sistema web de catálogo de filmes e diretores, desenvolvido como Projeto do Semestre do curso Técnico em Desenvolvimento de Sistemas. Com ele é possível cadastrar diretores e filmes, avaliar filmes com estrelas, montar uma lista pessoal e explorar um catálogo de filmes aclamados que vem da API do OMDb (dados do IMDb).

O projeto segue a base do sistema "Artistas e Músicas", visto em aula, trocando artistas e músicas por diretores e filmes.

## Informações do trabalho

| | |
|---|---|
| Instituição | Escola SENAI A. Jacob Lafer, Santo André - SP |
| Curso | Técnico em Desenvolvimento de Sistemas |
| Turma | 1IE-DS |
| Atividade | Projeto do Semestre - Desenvolvimento do Sistema Próprio, Fase 2: Backend com PHP e MySQL |
| Professor | Ignacio Antonio da Cunha Neto |
| Ano | 2026 |

## Equipe

| Integrante | Papel no Scrum | Responsabilidades |
|---|---|---|
| Felipe de Souza Ferreira | Desenvolvedor | HTML e CSS |
| Levi Lemos | Desenvolvedor | Protótipo no Figma e desenvolvimento |
| Miguel Bompadre Klem | Scrum Master | Back-end em PHP, relatório e apresentação |
| Pedro Ruan Xavier Cavalcanti | Product Owner | HTML e CSS |
| Vitor Nogueira dos Santos | Desenvolvedor | Banco de dados e desenvolvimento |

## Funcionalidades

- Cadastro de conta (usuário e senha) e login com sessão. As senhas são guardadas com bcrypt.
- Página inicial com atalhos para as telas e um catálogo de filmes vindo da API do OMDb, com diretor, nota do IMDb e página de detalhes.
- CRUD de diretores, com foto enviada e redimensionada automaticamente.
- CRUD de filmes ligados a um diretor, com pôster, sinopse e link do trailer (validado como link do YouTube).
- Regra de negócio: um diretor que tem filmes cadastrados não pode ser excluído.
- Biblioteca com busca geral, filtro por diretor e por gênero (usados juntos), ordenação e duas visões (cartões ou tabela). Os filtros continuam ativos ao editar ou excluir.
- Avaliação de filmes por estrelas (1 a 5) com comentário.
- Minha lista de filmes.
- Perfil do usuário, com foto de perfil e exclusão da conta.
- Layout responsivo, com menu no topo e rodapé.

## Tecnologias

- HTML5 e CSS3 puro, sem framework
- PHP com mysqli e prepared statements
- MySQL
- API do OMDb
- Figma, para o protótipo
- GitHub, para o código

## Estrutura dos arquivos

| Arquivo | O que faz |
|---|---|
| `cadastro.php` | Tela inicial para criar conta |
| `login.php` / `logout.php` | Entrar e sair |
| `index.php` | Página inicial e catálogo da API |
| `catalogo_filme.php` | Detalhes de um filme da API |
| `cadastro_diretor.php` | CRUD de diretores |
| `cadastro_filme.php` | CRUD de filmes |
| `biblioteca.php` | Biblioteca com filtros |
| `filme.php` | Página de um filme cadastrado, com avaliação |
| `minha_lista.php` | Lista de filmes do usuário |
| `perfil.php` | Perfil do usuário |
| `conexao.php` | Conexão com o banco |
| `valida_sessao.php` | Bloqueia quem não fez login |
| `funcoes.php` | Funções usadas em várias páginas |
| `omdb.php` | Funções da API do OMDb |
| `config_api.php` | Chave da API |
| `menu.php` / `rodape.php` | Menu do topo e rodapé |
| `geraSenha.php` | Gera o hash bcrypt de uma senha |
| `styles.css` | Estilos do sistema |
| `bd.sql` | Script completo do banco de dados |
| `img/` | Fotos e pôsteres enviados |

## Como executar

1. Tenha um servidor Apache com PHP 8 (extensões `mysqli` e `gd` ligadas no `php.ini`) e o MySQL.
2. Copie a pasta do projeto para a pasta do servidor (por exemplo, `htdocs`).
3. No MySQL Workbench, abra o `bd.sql` e execute tudo. Ele cria o banco `cinema_senai`.
4. Em `conexao.php`, confira o usuário e a senha do seu MySQL.
5. Peça uma chave gratuita em https://www.omdbapi.com/apikey.aspx, ative pelo link do e-mail e cole a chave em `config_api.php`. Não envie a sua chave real para o GitHub.
6. Abra `http://localhost/catalogo-de-filmes-e-diretores/` no navegador.
7. Para o primeiro acesso, crie uma conta na tela inicial ou entre com o usuário `admin` e a senha `123`.

## Banco de dados

O banco `cinema_senai` tem cinco tabelas: `usuarios`, `diretores`, `filmes`, `avaliacoes` e `favoritos`. Cada filme pertence a um diretor (chave estrangeira `diretor_id`), e as avaliações e a lista ligam usuários e filmes.

## Segurança

- Senhas com `password_hash` e `password_verify` (bcrypt)
- Consultas com prepared statements
- Páginas internas protegidas por sessão
- Validação do link do trailer, do tipo e do tamanho das imagens
- `htmlspecialchars` ao mostrar dados na tela

## Observações

- O sistema de avaliação por estrelas e a integração com a API foram pesquisados à parte, com apoio de uma ferramenta de inteligência artificial.
- A API do OMDb devolve a sinopse em inglês. Os títulos do catálogo da página inicial estão em português no arquivo `omdb.php`.

## Documentação

O relatório técnico completo (padrão ABNT) e a apresentação do projeto acompanham este trabalho.

Protótipo no Figma: [inserir o link]
