<?php
// Resumo de uma encomenda: dados, produtos, total e, se for o caso, a referência Multibanco.
// Usado na confirmação e no acompanhamento; antes de o incluir é preciso ter $encomenda (de buscar_encomenda()).
/** @var array $encomenda */
?>
<dl class="grid grid-cols-1 sm:grid-cols-[auto_1fr] gap-x-6 gap-y-2">
  <dt class="font-semibold">Encomenda n.º</dt>
  <dd><?= $encomenda['id'] ?></dd>
  <dt class="font-semibold">Estado</dt>
  <dd><?= ESTADOS[$encomenda['estado']] ?></dd>
  <dt class="font-semibold">Levantamento</dt>
  <dd><?= formatar_data_hora($encomenda['data_levantamento']) ?></dd>
  <dt class="font-semibold">Nome</dt>
  <dd><?= e($encomenda['nome']) ?></dd>
  <dt class="font-semibold">Telefone</dt>
  <dd><?= formatar_telefone($encomenda['telefone']) ?></dd>
  <?php if ($encomenda['email'] !== ''): ?>
    <dt class="font-semibold">Email</dt>
    <dd><?= e($encomenda['email']) ?></dd>
  <?php endif; ?>
  <dt class="font-semibold">Pagamento</dt>
  <dd><?= $encomenda['pagamento'] === 'multibanco' ? 'Multibanco' : 'Na loja, ao levantar' ?></dd>
  <?php if ($encomenda['observacoes'] !== ''): ?>
    <dt class="font-semibold">Observações</dt>
    <dd><?= e($encomenda['observacoes']) ?></dd>
  <?php endif; ?>
</dl>

<h2 class="text-xl font-bold mt-6 mb-2">Produtos</h2>
<ul class="space-y-1">
  <?php foreach ($encomenda['itens'] as $item): ?>
    <li class="flex justify-between gap-4">
      <span><?= $item['quantidade'] ?> × <?= e($item['descricao']) ?></span>
      <span class="whitespace-nowrap"><?= formatar_preco($item['preco'] * $item['quantidade']) ?></span>
    </li>
  <?php endforeach; ?>
</ul>
<p class="mt-3 pt-3 border-t border-castanho/15 text-lg flex justify-between">
  <span>Total</span>
  <strong><?= formatar_preco($encomenda['total']) ?></strong>
</p>

<?php if ($encomenda['pagamento'] === 'multibanco' && $encomenda['estado'] === 'pendente'): ?>
  <section class="mt-6 p-5 rounded-xl border-2 border-framboesa bg-creme" aria-labelledby="titulo-multibanco">
    <h2 id="titulo-multibanco" class="text-xl font-bold mb-3">Pagamento por Multibanco</h2>
    <dl class="grid grid-cols-[auto_1fr] gap-x-6 gap-y-1 text-lg">
      <dt>Entidade</dt>
      <dd class="font-bold"><?= ENTIDADE_MB ?></dd>
      <dt>Referência</dt>
      <dd class="font-bold"><?= trim(chunk_split($encomenda['referencia_mb'], 3, ' ')) ?></dd>
      <dt>Valor</dt>
      <dd class="font-bold"><?= formatar_preco($encomenda['total']) ?></dd>
    </dl>
    <p class="text-sm text-castanho/80 mt-3">
      A encomenda começa a ser preparada depois de confirmarmos o pagamento.
    </p>
  </section>
<?php endif; ?>
