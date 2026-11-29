<?php
// Página inicial
include('valida_sessao.php');
include('conexao.php');
include('funcoes.php');
include('omdb.php');

$id_usuario = intval($_SESSION['usuario_id']);

// Totais do sistema
$total_diretores = $conexao->query("SELECT COUNT(*) AS total FROM diretores")->fetch_assoc()['total'];
$total_filmes = $conexao->query("SELECT COUNT(*) AS total FROM filmes")->fetch_assoc()['total'];

$comando = $conexao->prepare("SELECT COUNT(*) AS total FROM favoritos WHERE usuario_id = ?");
$comando->bind_param("i", $id_usuario);
$comando->execute();
$total_lista = $comando->get_result()->fetch_assoc()['total'];
$comando->close();

// Seções do catálogo
$secoes = [
    ['titulo' => 'Aclamados pela crítica', 'filmes' => $lista_aclamados, 'posicao' => true],
    ['titulo' => 'Clássicos e sucessos',   'filmes' => $lista_classicos, 'posicao' => false]
];

// Busca os filmes na API (para no primeiro erro)
$catalogo = [];
$erro_api = '';
foreach ($secoes as $indice => $secao) {
    foreach ($secao['filmes'] as $imdb_id => $titulo_pt) {
        $dados = buscarFilmeOmdb($imdb_id);
        if (isset($dados['erro'])) {
            $erro_api = $dados['erro'];
            break 2; // Sai dos dois foreach
        }
        $catalogo[$indice][] = ['dados' => $dados, 'titulo_pt' => $titulo_pt];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início — Cineflix</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27><rect width=%27100%27 height=%27100%27 rx=%2718%27 fill=%27%23e50914%27/><text x=%2750%27 y=%2772%27 font-size=%2770%27 text-anchor=%27middle%27 fill=%27white%27 font-family=%27Arial%27 font-weight=%27bold%27>C</text></svg>">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php $pagina_atual = 'inicio'; include('menu.php'); ?>

<div class="conteudo">

    <!-- Boas-vindas -->
    <section class="destaque">
        <p class="destaque-pequeno">Cineflix</p>
        <h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h1>
        <p>Veja os filmes mais aclamados e acompanhe o seu catálogo.</p>
    </section>

    <!-- Atalhos -->
    <section class="numeros">
        <a href="cadastro_diretor.php" class="numero-cartao">
            <div class="numero-valor"><?php echo $total_diretores; ?></div>
            <div class="numero-texto">Gerenciar diretores</div>
        </a>
        <a href="cadastro_filme.php" class="numero-cartao">
            <div class="numero-valor"><?php echo $total_filmes; ?></div>
            <div class="numero-texto">Cadastrar filmes</div>
        </a>
        <a href="biblioteca.php" class="numero-cartao">
            <div class="numero-valor"><?php echo $total_filmes; ?></div>
            <div class="numero-texto">Biblioteca de filmes</div>
        </a>
        <a href="minha_lista.php" class="numero-cartao">
            <div class="numero-valor"><?php echo $total_lista; ?></div>
            <div class="numero-texto">Minha lista</div>
        </a>
    </section>

    <!-- Catálogo -->
    <?php if ($erro_api != ''): ?>
        <div class="mensagem erro"><?php echo htmlspecialchars($erro_api); ?></div>
    <?php else: ?>
        <?php foreach ($secoes as $indice => $secao): ?>
            <h2 class="titulo-secao"><?php echo $secao['titulo']; ?></h2>
            <div class="grade-top">
                <?php
                $contador = 0;
                foreach ($catalogo[$indice] as $item) {
                    $contador = $contador + 1;
                    mostrarCartaoOmdb($item['dados'], $item['titulo_pt'], $secao['posicao'] ? $contador : 0);
                }
                ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
<?php include('rodape.php'); ?>
</body>
</html>
