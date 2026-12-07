<?php
// Funções usadas em várias páginas

// A sessão guarda o carrinho e as mensagens entre páginas; tem de começar antes de qualquer HTML
session_start();

// Escapa o texto antes de o pôr no HTML, para não ser interpretado como código (proteção contra XSS)
function e($texto) {
  return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Formata o valor com vírgula e símbolo colado (ex.: 18€ ou 1,20€)
function formatar_preco($valor) {
  // Arredonda primeiro: contas como 1.2 * 5 dão 6.000000000000001 em vírgula flutuante
  $valor = round((float)$valor, 2);
  if (fmod($valor, 1.0) == 0.0) {
    return number_format($valor, 0, ',', '') . '€';
  }
  return number_format($valor, 2, ',', '') . '€';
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

// Guarda uma mensagem para mostrar na página seguinte (depois de um redirecionamento).
// O cabeçalho mostra-a uma vez e apaga-a.
function guardar_mensagem($texto, $tipo = 'sucesso') {
  $_SESSION['mensagem'] = ['texto' => $texto, 'tipo' => $tipo];
}

// Número de artigos no carrinho (soma das quantidades de todas as linhas)
function artigos_no_carrinho() {
  $total = 0;
  foreach ($_SESSION['carrinho'] ?? [] as $linha) {
    $total += $linha['quantidade'];
  }
  return $total;
}

// Valor total do carrinho
function total_carrinho() {
  $total = 0;
  foreach ($_SESSION['carrinho'] ?? [] as $linha) {
    $total += $linha['preco'] * $linha['quantidade'];
  }
  return $total;
}
