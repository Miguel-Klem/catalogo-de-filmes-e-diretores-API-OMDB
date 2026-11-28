<?php
// index.php - página inicial
// boas-vindas, números do sistema (clicáveis) e o catálogo de filmes que vem da API do OMDb
include('valida_sessao.php');
include('conexao.php');
include('funcoes.php');
include('omdb.php');

$id_usuario = intval($_SESSION['usuario_id']);

// números do sistema (são os filmes e diretores cadastrados no nosso banco)
$total_diretores = $conexao->query("SELECT COUNT(*) AS total FROM diretores")->fetch_assoc()['total'];
$total_filmes = $conexao->query("SELECT COUNT(*) AS total FROM filmes")->fetch_assoc()['total'];

$comando = $conexao->prepare("SELECT COUNT(*) AS total FROM favoritos WHERE usuario_id = ?");
$comando->bind_param("i", $id_usuario);
$comando->execute();
$total_lista = $comando->get_result()->fetch_assoc()['total'];
$comando->close();

// seções do catálogo (as listas de filmes ficam no omdb.php)
$secoes = [
    ['titulo' => 'Aclamados pela crítica', 'filmes' => $lista_aclamados, 'posicao' => true],
    ['titulo' => 'Clássicos e sucessos',   'filmes' => $lista_classicos, 'posicao' => false]
];

// busca na API os dados de cada filme (um por vez)
// se a primeira chamada der erro, para tudo e mostra o motivo (não adianta tentar os outros)
$catalogo = [];
$erro_api = '';
foreach ($secoes as $indice => $secao) {
    foreach ($secao['filmes'] as $imdb_id => $titulo_pt) {
        $dados = buscarFilmeOmdb($imdb_id);
        if (isset($dados['erro'])) {
            $erro_api = $dados['erro'];
            break 2; // sai dos dois foreach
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

    <!-- faixa de boas-vindas -->
    <section class="destaque">
        <p class="destaque-pequeno">Bem-vindo de volta</p>
        <h1>Olá, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h1>
        <p>Veja os filmes mais aclamados e acompanhe o seu catálogo.</p>
    </section>

    <!-- números do sistema (cada um leva para a página da função) -->
    <section class="numeros">
        <a href="biblioteca.php" class="numero-cartao">
            <div class="numero-valor"><?php echo $total_filmes; ?></div>
            <div class="numero-texto">Filmes cadastrados</div>
        </a>
        <a href="cadastro_diretor.php" class="numero-cartao">
            <div class="numero-valor"><?php echo $total_diretores; ?></div>
            <div class="numero-texto">Diretores cadastrados</div>
        </a>
        <a href="minha_lista.php" class="numero-cartao">
            <div class="numero-valor"><?php echo $total_lista; ?></div>
            <div class="numero-texto">Filmes na sua lista</div>
        </a>
    </section>

    <!-- catálogo: uma seção embaixo da outra, é só rolar a página -->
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
