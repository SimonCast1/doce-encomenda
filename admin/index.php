<?php
require '../includes/bd.php';
require '../includes/funcoes.php';
exigir_admin();

// Quantas encomendas há em cada estado, ex.: ['pendente' => 3, 'pronta' => 1]
$contagem = $bd->query('SELECT estado, COUNT(*) FROM encomendas GROUP BY estado')->fetchAll(PDO::FETCH_KEY_PAIR);
$por_tratar = 0;
foreach ($contagem as $estado => $quantas) {
  if ($estado !== 'levantada' && $estado !== 'cancelada') {
    $por_tratar += $quantas;
  }
}

// Filtro por estado. Por defeito mostra as que ainda precisam de ser tratadas (nem levantadas nem canceladas)
$filtro = $_GET['estado'] ?? 'por_tratar';
if ($filtro === 'todas') {
  $consulta = $bd->query('SELECT * FROM encomendas ORDER BY data_levantamento DESC');
} elseif (isset(ESTADOS[$filtro])) {
  $consulta = $bd->prepare('SELECT * FROM encomendas WHERE estado = ? ORDER BY data_levantamento');
  $consulta->execute([$filtro]);
} else {
  $filtro = 'por_tratar';
  $consulta = $bd->query("SELECT * FROM encomendas WHERE estado NOT IN ('levantada', 'cancelada') ORDER BY data_levantamento");
}
$encomendas = $consulta->fetchAll();

$titulo_pagina = 'Encomendas';
$pagina_ativa = 'encomendas';
require '../includes/admin-cabecalho.php';
?>

<div class="contentor py-8">
  <h1 class="text-3xl font-extrabold mb-6">Encomendas</h1>

  <form action="index.php" method="get" class="flex flex-wrap items-end gap-3 mb-6">
    <div class="space-y-1">
      <label for="campo-estado" class="rotulo">Mostrar</label>
      <select id="campo-estado" name="estado" class="campo" data-enviar-ao-mudar>
        <option value="por_tratar"<?= $filtro === 'por_tratar' ? ' selected' : '' ?>>Por tratar (<?= $por_tratar ?>)</option>
        <?php foreach (ESTADOS as $codigo => $nome): ?>
          <option value="<?= $codigo ?>"<?= $filtro === $codigo ? ' selected' : '' ?>><?= $nome ?> (<?= $contagem[$codigo] ?? 0 ?>)</option>
        <?php endforeach; ?>
        <option value="todas"<?= $filtro === 'todas' ? ' selected' : '' ?>>Todas (<?= array_sum($contagem) ?>)</option>
      </select>
    </div>
    <button type="submit" class="botao-secundario">Filtrar</button>
  </form>

  <?php if (count($encomendas) === 0): ?>
    <p class="caixa">Não há encomendas neste estado.</p>
  <?php else: ?>
    <!-- Em ecrãs pequenos a tabela desliza na horizontal em vez de sair da página -->
    <div class="caixa p-0 md:p-0 overflow-x-auto">
      <table class="tabela">
        <thead>
          <tr>
            <th scope="col">N.º</th>
            <th scope="col">Levantamento</th>
            <th scope="col">Cliente</th>
            <th scope="col">Pagamento</th>
            <th scope="col">Total</th>
            <th scope="col">Estado</th>
            <th scope="col"><span class="sr-only">Ações</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($encomendas as $encomenda): ?>
            <tr>
              <td><?= $encomenda['id'] ?></td>
              <td class="whitespace-nowrap"><?= formatar_data_hora($encomenda['data_levantamento']) ?></td>
              <td><?= e($encomenda['nome']) ?><br><span class="text-castanho/70"><?= formatar_telefone($encomenda['telefone']) ?></span></td>
              <td><?= $encomenda['pagamento'] === 'multibanco' ? 'Multibanco' : 'Na loja' ?></td>
              <td class="whitespace-nowrap"><?= formatar_preco($encomenda['total']) ?></td>
              <td><span class="etiqueta"><?= ESTADOS[$encomenda['estado']] ?></span></td>
              <td><a href="encomenda.php?id=<?= $encomenda['id'] ?>" class="link whitespace-nowrap">Ver <span class="sr-only">encomenda <?= $encomenda['id'] ?></span></a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require '../includes/admin-rodape.php'; ?>
