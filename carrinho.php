<?php
require 'includes/bd.php';
require 'includes/funcoes.php';

// O carrinho fica na sessão: $_SESSION['carrinho'] é uma lista de linhas, cada uma com
// descrição, imagem, preço e quantidade. A chave de cada linha é "produto-" + id do tamanho,
// para que adicionar o mesmo produto duas vezes some as quantidades em vez de criar outra linha.

$acao = $_POST['acao'] ?? '';

if ($acao === 'adicionar') {
  $tamanho_id = (int)($_POST['tamanho_id'] ?? 0);
  $quantidade = (int)($_POST['quantidade'] ?? 0);

  // Os dados vêm do formulário, por isso confirma-se na base de dados que o tamanho existe
  // e que o produto está à venda; o preço é sempre o da base de dados, nunca o do formulário
  $consulta = $bd->prepare('
    SELECT t.id, t.nome AS tamanho, t.preco, p.nome, p.imagem
    FROM tamanhos t
    JOIN produtos p ON p.id = t.produto_id
    WHERE t.id = ? AND p.ativo = 1
  ');
  $consulta->execute([$tamanho_id]);
  $tamanho = $consulta->fetch();

  if (!$tamanho) {
    guardar_mensagem('Esse produto não está disponível.', 'erro');
    header('Location: produtos.php');
    exit;
  }
  if ($quantidade < 1 || $quantidade > 20) {
    guardar_mensagem('A quantidade tem de ser entre 1 e 20.', 'erro');
    header('Location: produtos.php');
    exit;
  }

  $chave = 'produto-' . $tamanho['id'];
  if (isset($_SESSION['carrinho'][$chave])) {
    // Já estava no carrinho: soma, sem passar do máximo de 20
    $nova_quantidade = $_SESSION['carrinho'][$chave]['quantidade'] + $quantidade;
    $_SESSION['carrinho'][$chave]['quantidade'] = min($nova_quantidade, 20);
  } else {
    $_SESSION['carrinho'][$chave] = [
      'tamanho_id' => $tamanho['id'],
      'descricao' => $tamanho['nome'] . ' · ' . $tamanho['tamanho'],
      'imagem' => $tamanho['imagem'],
      'preco' => $tamanho['preco'],
      'quantidade' => $quantidade
    ];
  }

  guardar_mensagem($tamanho['nome'] . ' adicionado ao carrinho.');
  header('Location: carrinho.php');
  exit;
}

if ($acao === 'atualizar' || $acao === 'remover') {
  $chave = $_POST['chave'] ?? '';
  $quantidade = (int)($_POST['quantidade'] ?? 0);

  // Se a linha já não existir (ex.: formulário enviado duas vezes), não se faz nada
  if (isset($_SESSION['carrinho'][$chave])) {
    if ($acao === 'remover' || $quantidade === 0) {
      unset($_SESSION['carrinho'][$chave]);
      guardar_mensagem('Produto removido do carrinho.');
    } elseif ($quantidade < 0 || $quantidade > 20) {
      guardar_mensagem('A quantidade tem de ser entre 1 e 20.', 'erro');
    } else {
      $_SESSION['carrinho'][$chave]['quantidade'] = $quantidade;
      guardar_mensagem('Quantidade atualizada.');
    }
  }

  header('Location: carrinho.php');
  exit;
}

// Depois de um POST redireciona-se sempre (acima) para esta página com GET:
// assim, ao atualizar a página no browser, o formulário não é enviado outra vez.

$carrinho = $_SESSION['carrinho'] ?? [];

$titulo_pagina = 'Carrinho';
$descricao_pagina = 'Os produtos que escolheste na Doce Encomenda, prontos para finalizar a encomenda.';
$pagina_ativa = 'carrinho';
require 'includes/cabecalho.php';
?>

<div class="contentor py-8">
  <h1 class="text-3xl md:text-4xl font-extrabold mb-8">O teu carrinho</h1>

  <?php if (count($carrinho) === 0): ?>
    <div class="caixa text-center space-y-4">
      <p class="text-lg">O carrinho está vazio.</p>
      <a href="produtos.php" class="botao">Ver produtos</a>
    </div>
  <?php else: ?>
    <ul class="space-y-4">
      <?php foreach ($carrinho as $chave => $linha): ?>
        <li class="caixa p-4 md:p-6 flex flex-col sm:flex-row gap-4 sm:items-center">
          <img src="<?= e(caminho_imagem($linha['imagem'])) ?>" alt="" width="96" height="96" loading="lazy" class="w-24 h-24 object-cover rounded-xl bg-creme">

          <div class="grow">
            <h2 class="text-lg font-bold"><?= e($linha['descricao']) ?></h2>
            <p class="text-sm text-castanho/80"><?= formatar_preco($linha['preco']) ?> cada</p>
          </div>

          <form action="carrinho.php" method="post" class="flex flex-wrap items-end gap-2">
            <?= campo_csrf() ?>
            <input type="hidden" name="chave" value="<?= e($chave) ?>">
            <div class="space-y-1">
              <label for="quantidade-<?= e($chave) ?>" class="rotulo">Quantidade</label>
              <div class="seletor-quantidade">
                <button type="button" class="botao-quantidade" data-passo="-1" aria-label="Diminuir quantidade">−</button>
                <input type="number" id="quantidade-<?= e($chave) ?>" name="quantidade" value="<?= $linha['quantidade'] ?>" min="0" max="20" required class="campo">
                <button type="button" class="botao-quantidade" data-passo="1" aria-label="Aumentar quantidade">+</button>
              </div>
            </div>
            <!-- Dois botões no mesmo formulário: o "name/value" do botão carregado diz ao PHP qual é a ação -->
            <button type="submit" name="acao" value="atualizar" class="botao-secundario">Atualizar</button>
            <button type="submit" name="acao" value="remover" class="botao-secundario">Remover <span class="sr-only"><?= e($linha['descricao']) ?></span></button>
          </form>

          <p class="sm:w-24 sm:text-right font-bold text-lg"><?= formatar_preco($linha['preco'] * $linha['quantidade']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>

    <div class="caixa mt-6 flex flex-col sm:flex-row gap-4 sm:items-center sm:justify-between">
      <p class="text-xl">Total: <strong><?= formatar_preco(total_carrinho()) ?></strong></p>
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="produtos.php" class="botao-secundario">Continuar a comprar</a>
        <a href="checkout.php" class="botao">Finalizar encomenda</a>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require 'includes/rodape.php'; ?>
