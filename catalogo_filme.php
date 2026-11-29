<?php
// Detalhes de um filme da API
include('valida_sessao.php');
include('conexao.php');
include('funcoes.php');
include('omdb.php');

$imdb_id = $_GET['id'] ?? '';
$erro = '';

// Código do IMDb: "tt" + números
if (!preg_match('/^tt[0-9]+$/', $imdb_id)) {
    $erro = 'Filme inválido.';
} else {
    $filme = buscarFilmeOmdb($imdb_id, 'full');
    if (isset($filme['erro'])) {
        $erro = $filme['erro'];
    }
}

if ($erro == '') {
    // Título em português (se estiver na lista)
    $titulo = $filme['Title'];
    if (isset($lista_aclamados[$imdb_id])) {
        $titulo = $lista_aclamados[$imdb_id];
    } elseif (isset($lista_classicos[$imdb_id])) {
        $titulo = $lista_classicos[$imdb_id];
    }

    $poster = valorOmdb($filme, 'Poster');
    $sinopse = valorOmdb($filme, 'Plot');
    $nota = valorOmdb($filme, 'imdbRating');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $erro == '' ? htmlspecialchars($titulo) : 'Filme'; ?> — Cineflix</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27><rect width=%27100%27 height=%27100%27 rx=%2718%27 fill=%27%23e50914%27/><text x=%2750%27 y=%2772%27 font-size=%2770%27 text-anchor=%27middle%27 fill=%27white%27 font-family=%27Arial%27 font-weight=%27bold%27>C</text></svg>">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php $pagina_atual = 'inicio'; include('menu.php'); ?>

<div class="conteudo">

    <?php if ($erro != ''): ?>
        <div class="mensagem erro"><?php echo htmlspecialchars($erro); ?></div>
        <a href="index.php" class="botao-voltar">Voltar ao início</a>

    <?php else: ?>
        <section class="filme-topo">
            <div class="filme-poster">
                <?php if ($poster != ''): ?>
                    <img src="<?php echo htmlspecialchars($poster); ?>" alt="Pôster de <?php echo htmlspecialchars($titulo); ?>">
                <?php else: ?>
                    <div class="cartao-sem-poster grande"></div>
                <?php endif; ?>
            </div>

            <div class="filme-dados">
                <h1><?php echo htmlspecialchars($titulo); ?></h1>

                <?php if ($titulo != $filme['Title']): ?>
                    <p class="filme-linha">Título original: <?php echo htmlspecialchars($filme['Title']); ?></p>
                <?php endif; ?>

                <p class="filme-linha">
                    <?php echo htmlspecialchars(valorOmdb($filme, 'Year')); ?>
                    <?php if (valorOmdb($filme, 'Runtime') != ''): ?> · <?php echo htmlspecialchars($filme['Runtime']); ?><?php endif; ?>
                    <?php if (valorOmdb($filme, 'Genre') != ''): ?> · <?php echo htmlspecialchars($filme['Genre']); ?><?php endif; ?>
                </p>

                <?php if (valorOmdb($filme, 'Director') != ''): ?>
                    <p class="filme-linha">Dirigido por <strong><?php echo htmlspecialchars($filme['Director']); ?></strong></p>
                <?php endif; ?>
                <?php if (valorOmdb($filme, 'Actors') != ''): ?>
                    <p class="filme-linha">Elenco: <?php echo htmlspecialchars($filme['Actors']); ?></p>
                <?php endif; ?>
                <?php if (valorOmdb($filme, 'Country') != ''): ?>
                    <p class="filme-linha">País: <?php echo htmlspecialchars($filme['Country']); ?></p>
                <?php endif; ?>

                <?php if ($nota != ''): ?>
                    <p class="filme-nota">
                        <span class="estrelas grande">★</span>
                        <strong><?php echo str_replace('.', ',', $nota); ?></strong>
                        <span class="texto-suave">/ 10 (<?php echo htmlspecialchars(valorOmdb($filme, 'imdbVotes')); ?> votos no IMDb)</span>
                    </p>
                <?php endif; ?>

                <h3>Sinopse (em inglês)</h3>
                <p class="filme-sinopse"><?php echo $sinopse != '' ? htmlspecialchars($sinopse) : 'Sem sinopse.'; ?></p>

                <div class="botoes-acao">
                    <a href="https://www.youtube.com/results?search_query=<?php echo urlencode($filme['Title'] . ' ' . substr(valorOmdb($filme, 'Year'), 0, 4) . ' official trailer'); ?>" target="_blank" rel="noopener noreferrer" class="botao-trailer">Assistir ao trailer</a>
                    <a href="https://www.imdb.com/title/<?php echo htmlspecialchars($imdb_id); ?>/" target="_blank" rel="noopener noreferrer" class="botao-trailer">Ver no IMDb</a>
                    <a href="index.php" class="botao-voltar">Voltar ao início</a>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>
<?php include('rodape.php'); ?>
</body>
</html>
