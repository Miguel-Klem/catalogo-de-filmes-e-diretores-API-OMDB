<?php
// Funções usadas em mais de uma página

// Pega o id do vídeo do YouTube
function pegarIdYoutube(string $link) {
    // Formatos de link do YouTube
    $padroes = [
        '/youtube\.com\/watch\?v=([^\&\?\/]+)/',
        '/youtube\.com\/embed\/([^\&\?\/]+)/',
        '/youtube\.com\/v\/([^\&\?\/]+)/',
        '/youtu\.be\/([^\&\?\/]+)/'
    ];

    foreach ($padroes as $padrao) {
        // Testa se o link bate com o formato
        if (preg_match($padrao, $link, $achados)) {
            return $achados[1];
        }
    }
    return ""; // Link inválido
}

// Valida, redimensiona e salva a imagem
function redimensionarESalvarImagem(array $arquivo, $largura = 300, $altura = 300) {
    $caminho = "img/" . uniqid() . '_' . basename($arquivo["name"]);
    $tipo = strtolower(pathinfo($caminho, PATHINFO_EXTENSION));

    // Validações
    if (!getimagesize($arquivo["tmp_name"])) return "Arquivo não é uma imagem válida.";
    if ($arquivo["size"] > 5000000) return "Imagem muito grande. Máximo: 5 MB.";
    if (!in_array($tipo, ["jpg", "jpeg", "png"])) return "Apenas JPG e PNG são aceitos.";

    // Novo tamanho, mantendo a proporção
    $original = imagecreatefromstring(file_get_contents($arquivo["tmp_name"]));
    $largura_original = imagesx($original);
    $altura_original = imagesy($original);
    $proporcao = min($largura / $largura_original, $altura / $altura_original);
    $nova_largura = (int)($largura_original * $proporcao);
    $nova_altura = (int)($altura_original * $proporcao);

    // Cria e salva a imagem menor
    $nova = imagecreatetruecolor($nova_largura, $nova_altura);
    imagecopyresampled($nova, $original, 0, 0, 0, 0, $nova_largura, $nova_altura, $largura_original, $altura_original);

    if ($tipo === "png") {
        imagepng($nova, $caminho);
    } else {
        imagejpeg($nova, $caminho, 90);
    }

    return $caminho;
}

// Média das notas de um filme
function mediaDoFilme($conexao, $filme_id) {
    $comando = $conexao->prepare("SELECT nota FROM avaliacoes WHERE filme_id = ?");
    $comando->bind_param("i", $filme_id);
    $comando->execute();
    $resultado = $comando->get_result();

    $soma = 0;
    $total = 0;
    while ($linha = $resultado->fetch_assoc()) {
        $soma = $soma + $linha['nota'];
        $total = $total + 1;
    }
    $comando->close();

    $media = 0;
    if ($total > 0) {
        $media = $soma / $total;
    }
    return ['media' => $media, 'total' => $total];
}

// Nota em estrelas
function estrelas($nota) {
    $cheias = intval($nota + 0.5);
    return str_repeat('★', $cheias) . str_repeat('☆', 5 - $cheias);
}

// Apaga avaliações e favoritos do filme
function excluirAvaliacoesEFavoritos($conexao, $filme_id) {
    $comando = $conexao->prepare("DELETE FROM avaliacoes WHERE filme_id = ?");
    $comando->bind_param("i", $filme_id);
    $comando->execute();
    $comando->close();

    $comando = $conexao->prepare("DELETE FROM favoritos WHERE filme_id = ?");
    $comando->bind_param("i", $filme_id);
    $comando->execute();
    $comando->close();
}

// Cartão de um filme
function mostrarCartaoFilme($conexao, $filme, $extra = '', $posicao = 0) {
    $avaliacao = mediaDoFilme($conexao, $filme['id']);

    echo '<div class="cartao-filme">';
    echo '<a href="filme.php?id=' . $filme['id'] . '" class="cartao-link">';

    // Sem pôster, mostra um quadro em branco
    if (!empty($filme['poster_url']) && file_exists($filme['poster_url'])) {
        echo '<img class="cartao-poster" src="' . htmlspecialchars($filme['poster_url']) . '" alt="Pôster">';
    } else {
        echo '<div class="cartao-sem-poster"></div>';
    }

    echo '<div class="cartao-info">';
    if ($posicao > 0) {
        echo '<div class="cartao-posicao">' . $posicao . 'º</div>';
    }
    echo '<div class="cartao-titulo">' . htmlspecialchars($filme['titulo']) . '</div>';
    if (!empty($filme['diretor_nome'])) {
        echo '<div class="cartao-sub">' . htmlspecialchars($filme['diretor_nome']) . '</div>';
    }
    if ($avaliacao['total'] > 0) {
        echo '<div class="cartao-nota"><span class="estrelas">' . estrelas($avaliacao['media']) . '</span> '
            . number_format($avaliacao['media'], 1, ',', '') . ' (' . $avaliacao['total'] . ')</div>';
    } else {
        echo '<div class="cartao-nota sem-nota">Sem avaliações</div>';
    }
    echo '</div></a>';

    if ($extra != '') {
        echo '<div class="cartao-acoes">' . $extra . '</div>';
    }
    echo '</div>';
}
