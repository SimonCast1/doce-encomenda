<?php
require 'includes/bd.php';
require 'includes/funcoes.php';

// O cliente não tem conta: identifica a encomenda com o número e o telefone.
// Depois de encontrada, o número fica guardado na sessão ($_SESSION['encomenda_consultada'])
// para a página a continuar a mostrar depois de um redirecionamento.

$acao = $_POST['acao'] ?? '';
$erros = [];
$numero = trim($_POST['numero'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');

if ($acao === 'procurar') {
  if ($numero === '') {
    $erros['numero'] = 'Escreve o número da encomenda.';
  }
  if ($telefone === '') {
    $erros['telefone'] = 'Escreve o telefone que deste na encomenda.';
  }

  if (count($erros) === 0) {
    $consulta = $bd->prepare('SELECT id FROM encomendas WHERE id = ? AND telefone = ?');
    $consulta->execute([(int)$numero, normalizar_telefone($telefone)]);
    $encontrada = $consulta->fetch();

    if ($encontrada) {
      $_SESSION['encomenda_consultada'] = $encontrada['id'];
      header('Location: acompanhar.php');
      exit;
    }
    // A mesma mensagem para número errado e telefone errado: não se revela se a encomenda existe
    $erros['procura'] = 'Não encontrámos nenhuma encomenda com esse número e telefone.';
  }
  unset($_SESSION['encomenda_consultada']);
}

if ($acao === 'cancelar' && isset($_SESSION['encomenda_consultada'])) {
  // O cliente só pode cancelar antes de a encomenda entrar em preparação.
  // A condição do estado vai no próprio UPDATE: se entretanto mudou, nenhuma linha é alterada.
  $cancelar = $bd->prepare("
    UPDATE encomendas SET estado = 'cancelada'
    WHERE id = ? AND estado IN ('pendente', 'paga')
  ");
  $cancelar->execute([$_SESSION['encomenda_consultada']]);

  if ($cancelar->rowCount() === 1) {
    guardar_mensagem('A encomenda foi cancelada.');
  } else {
    guardar_mensagem('Esta encomenda já não pode ser cancelada. Liga-nos para o +351 210 000 000.', 'erro');
  }
  header('Location: acompanhar.php');
  exit;
}

$encomenda = null;
if (isset($_SESSION['encomenda_consultada'])) {
  $encomenda = buscar_encomenda($bd, $_SESSION['encomenda_consultada']);
}

$titulo_pagina = 'Acompanhar encomenda';
$descricao_pagina = 'Consulta o estado da tua encomenda na Doce Encomenda com o número da encomenda e o teu telefone.';
$pagina_ativa = '';
require 'includes/cabecalho.php';
?>

<div class="contentor py-8 max-w-3xl">
  <h1 class="text-3xl md:text-4xl font-extrabold mb-8">Acompanhar encomenda</h1>

  <form action="acompanhar.php" method="post" novalidate data-validar class="caixa space-y-4 mb-8">
    <?= campo_csrf() ?>
    <input type="hidden" name="acao" value="procurar">
    <?php if (isset($erros['procura'])): ?>
      <p class="aviso-erro" role="alert"><?= e($erros['procura']) ?></p>
    <?php endif; ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div class="space-y-1">
        <label for="campo-numero" class="rotulo">Número da encomenda</label>
        <input type="number" id="campo-numero" name="numero" value="<?= e($numero) ?>" min="1" required data-erro="Escreve o número da encomenda." class="campo"<?= attr_erro($erros, 'numero', true) ?>>
        <?= erro_campo($erros, 'numero') ?>
        <p id="ajuda-numero" class="ajuda-campo">Aparece na página de confirmação da encomenda.</p>
      </div>
      <div class="space-y-1">
        <label for="campo-telefone" class="rotulo">Telefone</label>
        <input type="tel" id="campo-telefone" name="telefone" value="<?= e($telefone) ?>" required autocomplete="tel" data-erro="Escreve o telefone que deste na encomenda." class="campo"<?= attr_erro($erros, 'telefone', true) ?>>
        <?= erro_campo($erros, 'telefone') ?>
        <p id="ajuda-telefone" class="ajuda-campo">O mesmo que deste ao fazer a encomenda.</p>
      </div>
    </div>
    <button type="submit" class="botao">Procurar</button>
  </form>

  <?php if ($encomenda): ?>
    <div class="caixa">
      <?php require 'includes/resumo-encomenda.php'; ?>

      <?php if (in_array($encomenda['estado'], ['pendente', 'paga'], true)): ?>
        <form action="acompanhar.php" method="post" class="mt-6 pt-6 border-t border-castanho/15" data-confirmar="Tens a certeza de que queres cancelar a encomenda n.º <?= $encomenda['id'] ?>?">
          <?= campo_csrf() ?>
          <input type="hidden" name="acao" value="cancelar">
          <p class="text-sm text-castanho/80 mb-3">
            Podes cancelar enquanto a encomenda não entrar em preparação.
            <?php if ($encomenda['estado'] === 'paga'): ?>
              Como já está paga, devolvemos o valor por transferência.
            <?php endif; ?>
          </p>
          <button type="submit" class="botao-secundario">Cancelar encomenda</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<?php require 'includes/rodape.php'; ?>
