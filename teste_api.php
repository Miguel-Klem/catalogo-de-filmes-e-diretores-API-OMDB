<?php
// teste_api.php - testa se o PHP consegue falar com a API do OMDb
// abra no navegador: http://localhost/catalogo-de-filmes-e-diretores/teste_api.php
// (pode apagar este arquivo depois que tudo estiver funcionando)
include('omdb.php');

function linha($texto, $ok) {
    echo ($ok ? '[ OK ]  ' : '[ ERRO ] ') . htmlspecialchars($texto) . "\n";
}

echo '<pre style="font-family: monospace; font-size: 15px; padding: 20px;">';
echo "TESTE DA API DO OMDb\n\n";

echo "Versão do PHP: " . PHP_VERSION . "\n\n";
linha('allow_url_fopen ligado (precisa estar ligado)', (bool) ini_get('allow_url_fopen'));
linha('chave configurada no config_api.php', !empty($chave_omdb));

echo "\nChamando a API (filme de teste)...\n";
$resposta = chamarOmdb("&i=tt0111161", false);

if (isset($resposta['erro'])) {
    linha('A chamada falhou', false);
    echo "\nMOTIVO:\n" . htmlspecialchars($resposta['erro']) . "\n";
} else {
    linha('A chamada funcionou! Filme recebido: ' . $resposta['Title'] . ' (diretor: ' . $resposta['Director'] . ')', true);
    echo "\nTudo certo. Pode abrir o index.php.\n";
}
echo '</pre>';
