<?php
// Funções da API do OMDb
include('config_api.php');

// Filmes do catálogo (código do IMDb => título em português)
$lista_aclamados = [
    'tt0111161' => 'Um Sonho de Liberdade',
    'tt0068646' => 'O Poderoso Chefão',
    'tt0468569' => 'Batman: O Cavaleiro das Trevas',
    'tt0071562' => 'O Poderoso Chefão: Parte II',
    'tt0167260' => 'O Senhor dos Anéis: O Retorno do Rei',
    'tt0050083' => '12 Homens e uma Sentença',
    'tt0108052' => 'A Lista de Schindler',
    'tt0120737' => 'O Senhor dos Anéis: A Sociedade do Anel',
    'tt0110912' => 'Pulp Fiction: Tempo de Violência',
    'tt0167261' => 'O Senhor dos Anéis: As Duas Torres',
    'tt0060196' => 'Três Homens em Conflito',
    'tt0109830' => 'Forrest Gump - O Contador de Histórias',
    'tt1375666' => 'A Origem',
    'tt0137523' => 'Clube da Luta',
    'tt0080684' => 'Star Wars: Episódio V - O Império Contra-Ataca'
];

$lista_classicos = [
    'tt0816692' => 'Interestelar',
    'tt0133093' => 'Matrix',
    'tt0114369' => 'Se7en: Os Sete Crimes Capitais',
    'tt0102926' => 'O Silêncio dos Inocentes',
    'tt0038650' => 'A Felicidade Não Se Compra',
    'tt0076759' => 'Star Wars: Episódio IV - Uma Nova Esperança',
    'tt0245429' => 'A Viagem de Chihiro',
    'tt0120815' => 'O Resgate do Soldado Ryan',
    'tt0099685' => 'Os Bons Companheiros',
    'tt0073486' => 'Um Estranho no Ninho',
    'tt0096895' => 'Batman'
];

// Motivo da falha da API
function motivoFalhaApi($detalhe_php) {
    if (!ini_get('allow_url_fopen')) {
        return "O PHP está com o allow_url_fopen desligado. No php.ini coloque allow_url_fopen = On e reinicie o Apache.";
    }
    return "Não foi possível falar com a API do OMDb. Verifique a internet. Detalhe técnico: " . $detalhe_php;
}

// Chama a API e devolve um array (com 'erro' se falhar)
function chamarOmdb($parametros, $usar_cache = true) {
    global $chave_omdb;

    if (empty($chave_omdb)) {
        return ['erro' => 'A chave da API ainda não foi configurada. Abra o arquivo config_api.php e cole a chave do OMDb.'];
    }

    // O OMDb funciona por http
    $url = "http://www.omdbapi.com/?apikey=" . urlencode($chave_omdb) . $parametros;

    if (!file_exists("cache")) {
        mkdir("cache", 0777, true);
    }
    $arquivo = "cache/" . md5($url) . ".json";

    // Usa o cache se tem menos de 24 horas
    if ($usar_cache && file_exists($arquivo) && (time() - filemtime($arquivo)) < 86400) {
        return json_decode(file_get_contents($arquivo), true);
    }

    $contexto = stream_context_create(['http' => ['timeout' => 10, 'ignore_errors' => true]]);
    $resposta = @file_get_contents($url, false, $contexto);
    $detalhe = error_get_last()['message'] ?? 'sem detalhes';

    if ($resposta !== false) {
        $dados = json_decode($resposta, true);

        if (is_array($dados)) {
            // Response vem como texto
            if (($dados['Response'] ?? '') === 'False') {
                return ['erro' => 'A API respondeu com erro: ' . ($dados['Error'] ?? 'erro desconhecido')];
            }
            file_put_contents($arquivo, $resposta); // Guarda no cache
            return $dados;
        }
    }

    // Se falhou, usa o cache antigo
    if (file_exists($arquivo)) {
        return json_decode(file_get_contents($arquivo), true);
    }
    return ['erro' => motivoFalhaApi($detalhe)];
}

// Busca um filme pelo código do IMDb
function buscarFilmeOmdb($imdb_id, $sinopse = 'short') {
    return chamarOmdb("&i=" . urlencode($imdb_id) . "&plot=" . $sinopse);
}

// Troca N/A por texto vazio
function valorOmdb($filme, $campo) {
    $valor = $filme[$campo] ?? '';
    if ($valor == 'N/A') {
        return '';
    }
    return $valor;
}

// Cartão de um filme da API
function mostrarCartaoOmdb($filme, $titulo_pt = '', $posicao = 0) {
    $titulo = $titulo_pt != '' ? $titulo_pt : $filme['Title'];
    $poster = valorOmdb($filme, 'Poster');
    $diretor = trim(explode(',', valorOmdb($filme, 'Director'))[0]);
    $nota = valorOmdb($filme, 'imdbRating');

    echo '<div class="cartao-filme">';
    echo '<a href="catalogo_filme.php?id=' . htmlspecialchars($filme['imdbID']) . '" class="cartao-link">';

    if ($poster != '') {
        echo '<img class="cartao-poster" src="' . htmlspecialchars($poster) . '" alt="Pôster" loading="lazy">';
    } else {
        echo '<div class="cartao-sem-poster"></div>';
    }

    echo '<div class="cartao-info">';
    if ($posicao > 0) {
        echo '<div class="cartao-posicao">' . $posicao . 'º</div>';
    }
    echo '<div class="cartao-titulo">' . htmlspecialchars($titulo) . '</div>';
    echo '<div class="cartao-sub">' . htmlspecialchars(valorOmdb($filme, 'Year')) . '</div>';
    if ($diretor != '') {
        echo '<div class="cartao-sub">' . htmlspecialchars($diretor) . '</div>';
    }
    if ($nota != '') {
        echo '<div class="cartao-nota"><span class="estrelas">★</span> ' . str_replace('.', ',', $nota) . '</div>';
    }
    echo '</div></a></div>';
}
