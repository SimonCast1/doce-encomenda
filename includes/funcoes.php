<?php
// Funções usadas em várias páginas

// Escapa o texto antes de o pôr no HTML, para não ser interpretado como código (proteção contra XSS)
function e($texto) {
  return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Formata o valor com vírgula e símbolo colado (ex.: 18€ ou 1,20€)
function formatar_preco($valor) {
  if (fmod((float)$valor, 1.0) == 0.0) {
    return number_format((float)$valor, 0, ',', '') . '€';
  }
  return number_format((float)$valor, 2, ',', '') . '€';
}

// Mostra "desde X€" quando o produto tem vários tamanhos
function texto_preco($produto) {
  $preco = formatar_preco($produto['preco_minimo']);
  if ($produto['num_tamanhos'] > 1) {
    return 'desde ' . $preco;
  }
  return $preco;
}

// Usa uma imagem alternativa se o ficheiro não existir no disco
function caminho_imagem($caminho) {
  if ($caminho !== '' && file_exists(__DIR__ . '/../' . $caminho)) {
    return $caminho;
  }
  return 'imagens/placeholder.svg';
}
