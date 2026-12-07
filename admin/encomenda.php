<?php
require '../includes/bd.php';
require '../includes/funcoes.php';
exigir_admin();

$id = (int)($_GET['id'] ?? 0);
$encomenda = buscar_encomenda($bd, $id);
if (!$encomenda) {
  guardar_mensagem('Essa encomenda não existe.', 'erro');
  header('Location: index.php');
  exit;
}

$acao = $_POST['acao'] ?? '';

if ($acao !== '') {
  // O formulário envia o estado que a página mostrava. Se for diferente do atual, alguém já mudou
  // a encomenda (ou o botão foi carregado duas vezes) e não se faz nada, para não saltar um estado.
  if (($_POST['estado_atual'] ?? '') !== $encomenda['estado']) {
    guardar_mensagem('A encomenda foi alterada entretanto. Confirma o estado atual.', 'erro');
  } elseif ($acao === 'avancar' && proximo_estado($encomenda) !== null) {
    $novo_estado = proximo_estado($encomenda);
    $atualizar = $bd->prepare('UPDATE encomendas SET estado = ? WHERE id = ?');
    $atualizar->execute([$novo_estado, $id]);
    guardar_mensagem('Encomenda n.º ' . $id . ' passou a "' . ESTADOS[$novo_estado] . '".');
  } elseif ($acao === 'cancelar' && !in_array($encomenda['estado'], ['levantada', 'cancelada'], true)) {
    // O admin pode cancelar em qualquer estado, menos depois de levantada
    $atualizar = $bd->prepare("UPDATE encomendas SET estado = 'cancelada' WHERE id = ?");
    $atualizar->execute([$id]);
    guardar_mensagem('Encomenda n.º ' . $id . ' cancelada.');
  }

  header('Location: encomenda.php?id=' . $id);
  exit;
}

// Texto do botão para cada estado seguinte
$textos_botao = [
  'paga' => 'Confirmar pagamento',
  'em_preparacao' => 'Começar a preparar',
  'pronta' => 'Marcar como pronta a levantar',
  'levantada' => 'Marcar como levantada'
];
$proximo = proximo_estado($encomenda);

$titulo_pagina = 'Encomenda n.º ' . $encomenda['id'];
$pagina_ativa = 'encomendas';
require '../includes/admin-cabecalho.php';
?>

<div class="contentor py-8 max-w-3xl">
  <p class="mb-4"><a href="index.php" class="link">&larr; Voltar às encomendas</a></p>
  <h1 class="text-3xl font-extrabold mb-1">Encomenda n.º <?= $encomenda['id'] ?></h1>
  <p class="text-sm text-castanho/70 mb-6">Feita em <?= formatar_data_hora($encomenda['criada_em']) ?></p>

  <div class="caixa mb-6">
    <?php require '../includes/resumo-encomenda.php'; ?>
  </div>

  <?php if (!in_array($encomenda['estado'], ['levantada', 'cancelada'], true)): ?>
    <section class="caixa space-y-4" aria-labelledby="titulo-estado">
      <h2 id="titulo-estado" class="text-xl font-bold">Mudar o estado</h2>
      <p>Estado atual: <span class="etiqueta"><?= ESTADOS[$encomenda['estado']] ?></span></p>

      <div class="flex flex-wrap gap-3">
        <form action="encomenda.php?id=<?= $encomenda['id'] ?>" method="post">
          <?= campo_csrf() ?>
          <input type="hidden" name="acao" value="avancar">
          <input type="hidden" name="estado_atual" value="<?= $encomenda['estado'] ?>">
          <button type="submit" class="botao"><?= $textos_botao[$proximo] ?></button>
        </form>

        <form action="encomenda.php?id=<?= $encomenda['id'] ?>" method="post" data-confirmar="Cancelar a encomenda n.º <?= $encomenda['id'] ?>? Esta ação não se pode desfazer.">
          <?= campo_csrf() ?>
          <input type="hidden" name="acao" value="cancelar">
          <input type="hidden" name="estado_atual" value="<?= $encomenda['estado'] ?>">
          <button type="submit" class="botao-secundario">Cancelar encomenda</button>
        </form>
      </div>

      <?php if ($encomenda['estado'] === 'pendente' && $encomenda['pagamento'] === 'multibanco'): ?>
        <p class="text-sm text-castanho/80">Confirma o pagamento só depois de o valor aparecer na conta da pastelaria.</p>
      <?php endif; ?>
    </section>
  <?php endif; ?>
</div>

<?php require '../includes/admin-rodape.php'; ?>
