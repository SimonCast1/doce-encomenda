<?php
// Funções usadas em várias páginas

// A sessão guarda o carrinho e as mensagens entre páginas; tem de começar antes de qualquer HTML
session_start();

// Proteção CSRF: cada sessão recebe um código secreto ao acaso, que vai escondido em todos os
// formulários (função campo_csrf). Outro site consegue pôr o browser a enviar um formulário para cá,
// mas não sabe este código; por isso um POST sem o código certo é recusado antes de fazer seja o que for.
if (!isset($_SESSION['token_csrf'])) {
  $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // hash_equals compara os dois textos sempre no mesmo tempo, para não dar pistas sobre o código
  if (!hash_equals($_SESSION['token_csrf'], (string)($_POST['token_csrf'] ?? ''))) {
    http_response_code(403);
    exit('O formulário expirou. Volta à página anterior, atualiza-a e tenta outra vez.');
  }
}

// Estados de uma encomenda: o código que fica na base de dados e o texto que se mostra
const ESTADOS = [
  'pendente' => 'Pendente',
  'paga' => 'Paga',
  'em_preparacao' => 'Em preparação',
  'pronta' => 'Pronta a levantar',
  'levantada' => 'Levantada',
  'cancelada' => 'Cancelada'
];

// Entidade fictícia para as referências Multibanco (o pagamento é simulado)
const ENTIDADE_MB = '21734';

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

// Campo escondido com o código CSRF da sessão; vai dentro de cada formulário com method="post"
function campo_csrf() {
  return '<input type="hidden" name="token_csrf" value="' . $_SESSION['token_csrf'] . '">';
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

// Antecedência mínima da encomenda: 72 horas se o carrinho tiver um bolo personalizado
// (as linhas do bolo não têm tamanho do catálogo), 48 horas nos outros casos
function horas_antecedencia() {
  foreach ($_SESSION['carrinho'] ?? [] as $linha) {
    if ($linha['tamanho_id'] === null) {
      return 72;
    }
  }
  return 48;
}

// Horas de levantamento, de 30 em 30 minutos, até meia hora antes do fecho
// (de segunda a sábado fecha às 19h, ao domingo às 13h)
function horas_levantamento($domingo) {
  $horas = [];
  $hora = new DateTime('08:00');
  $ultima = new DateTime($domingo ? '12:30' : '18:30');
  while ($hora <= $ultima) {
    $horas[] = $hora->format('H:i');
    $hora->modify('+30 minutes');
  }
  return $horas;
}

// Fica só com os 9 dígitos do telefone (tira espaços e o +351),
// para "912 345 678" e "+351912345678" serem o mesmo número
function normalizar_telefone($telefone) {
  $digitos = preg_replace('/\D/', '', $telefone);
  if (strlen($digitos) === 12 && str_starts_with($digitos, '351')) {
    $digitos = substr($digitos, 3);
  }
  return $digitos;
}

// Mostra "12/12/2026 às 10:30" a partir de "2026-12-12 10:30" (formato guardado na base de dados)
function formatar_data_hora($data) {
  $data = new DateTime($data);
  return $data->format('d/m/Y') . ' às ' . $data->format('H:i');
}

// Mostra "912 345 678" a partir de "912345678"
function formatar_telefone($telefone) {
  return substr($telefone, 0, 3) . ' ' . substr($telefone, 3, 3) . ' ' . substr($telefone, 6);
}

// Parágrafo da mensagem de erro de um campo. Fica sempre na página, escondido quando não há erro,
// para o JavaScript (js/main.js) também lá poder escrever ao validar o campo antes do envio.
function erro_campo($erros, $campo) {
  if (!isset($erros[$campo])) {
    return '<p id="erro-' . $campo . '" class="erro-campo" hidden></p>';
  }
  return '<p id="erro-' . $campo . '" class="erro-campo">' . e($erros[$campo]) . '</p>';
}

// Atributos que ligam o campo à mensagem de erro e, se houver, ao texto de ajuda (id "ajuda-campo"),
// para os leitores de ecrã os lerem quando o campo recebe o foco
function attr_erro($erros, $campo, $com_ajuda = false) {
  $descricao = 'erro-' . $campo;
  if ($com_ajuda) {
    $descricao = 'ajuda-' . $campo . ' ' . $descricao;
  }
  $atributos = ' aria-describedby="' . $descricao . '"';
  if (isset($erros[$campo])) {
    $atributos = ' aria-invalid="true"' . $atributos;
  }
  return $atributos;
}

// Usada no topo de todas as páginas do admin: quem não fez login é enviado para o formulário de login
function exigir_admin() {
  if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
  }
}

// Estado seguinte de uma encomenda (null quando já não há próximo passo).
// No pagamento na loja não há o passo "paga": a encomenda passa logo para preparação.
function proximo_estado($encomenda) {
  $seguinte = [
    'pendente' => $encomenda['pagamento'] === 'multibanco' ? 'paga' : 'em_preparacao',
    'paga' => 'em_preparacao',
    'em_preparacao' => 'pronta',
    'pronta' => 'levantada'
  ];
  return $seguinte[$encomenda['estado']] ?? null;
}

// Lê uma encomenda e os seus produtos; devolve null se não existir
function buscar_encomenda($bd, $id) {
  $consulta = $bd->prepare('SELECT * FROM encomendas WHERE id = ?');
  $consulta->execute([$id]);
  $encomenda = $consulta->fetch();
  if (!$encomenda) {
    return null;
  }

  $consulta = $bd->prepare('SELECT * FROM encomenda_itens WHERE encomenda_id = ? ORDER BY id');
  $consulta->execute([$id]);
  $encomenda['itens'] = $consulta->fetchAll();
  return $encomenda;
}
