<?php
require 'includes/bd.php';
require 'includes/funcoes.php';

// Categorias existentes (para o filtro), pela ordem em que foram criadas;
// assim uma categoria nova criada no admin aparece sozinha
$categorias = $bd->query('SELECT categoria FROM produtos WHERE ativo = 1 GROUP BY categoria ORDER BY MIN(id)')->fetchAll(PDO::FETCH_COLUMN);

// Valores do filtro, que chegam pelo endereço (ex.: produtos.php?q=nata&categoria=Pastelaria)
$pesquisa = trim($_GET['q'] ?? '');
$categoria_escolhida = $_GET['categoria'] ?? 'Todas';
if (!in_array($categoria_escolhida, $categorias, true)) {
  $categoria_escolhida = 'Todas';
}

// O SQL é montado aos bocados conforme o filtro; os valores vão sempre como parâmetros (?)
// para o que o utilizador escreve nunca ser executado como SQL (proteção contra SQL injection)
$sql = 'SELECT * FROM produtos WHERE ativo = 1';
$parametros = [];
if ($categoria_escolhida !== 'Todas') {
  $sql .= ' AND categoria = ?';
  $parametros[] = $categoria_escolhida;
}
if ($pesquisa !== '') {
  $sql .= ' AND (nome LIKE ? OR descricao LIKE ?)';
  $parametros[] = '%' . $pesquisa . '%';
  $parametros[] = '%' . $pesquisa . '%';
}
$sql .= ' ORDER BY id';

$consulta = $bd->prepare($sql);
$consulta->execute($parametros);
$produtos = $consulta->fetchAll();

// Tamanhos de cada produto, e agrupa os produtos por categoria para os mostrar em secções
$consulta_tamanhos = $bd->prepare('SELECT * FROM tamanhos WHERE produto_id = ? ORDER BY preco');
$por_categoria = [];
foreach ($produtos as $produto) {
  $consulta_tamanhos->execute([$produto['id']]);
  $produto['tamanhos'] = $consulta_tamanhos->fetchAll();
  $por_categoria[$produto['categoria']][] = $produto;
}

$total = count($produtos);
if ($total === 0) {
  $texto_total = 'Nenhum produto encontrado';
} elseif ($total === 1) {
  $texto_total = '1 produto';
} else {
  $texto_total = $total . ' produtos';
}

$titulo_pagina = 'Produtos';
$descricao_pagina = 'Catálogo da Doce Encomenda: bolos, doces tradicionais e pastelaria, com tamanhos e preços. Pesquisa e filtra por categoria.';
$pagina_ativa = 'produtos';
require 'includes/cabecalho.php';
?>

<div class="contentor py-8">
  <header class="mb-8">
    <h1 class="text-3xl md:text-4xl font-extrabold">Os nossos produtos</h1>
    <p class="text-base md:text-lg text-castanho/80 mt-2">
      Descobre a nossa seleção de doçaria portuguesa confecionada com receitas tradicionais e ingredientes selecionados.
    </p>
  </header>

  <form action="produtos.php" method="get" class="caixa p-4 md:p-6 mb-8 flex flex-col md:flex-row gap-4 items-stretch md:items-end">
    <div class="grow space-y-1">
      <label for="campo-q" class="rotulo">Pesquisar</label>
      <input type="search" id="campo-q" name="q" value="<?= e($pesquisa) ?>" placeholder="Ex.: nata, chocolate..." class="campo">
    </div>
    <div class="w-full md:w-56 space-y-1">
      <label for="campo-categoria" class="rotulo">Categoria</label>
      <select id="campo-categoria" name="categoria" class="campo" data-enviar-ao-mudar>
        <option value="Todas">Todas</option>
        <?php foreach ($categorias as $categoria): ?>
          <option value="<?= e($categoria) ?>"<?= $categoria === $categoria_escolhida ? ' selected' : '' ?>><?= e($categoria) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="botao">Filtrar</button>
  </form>

  <p class="text-sm font-medium text-castanho/80 mb-6" aria-live="polite"><?= $texto_total ?></p>

  <?php foreach ($por_categoria as $categoria => $lista): ?>
    <section class="mb-12">
      <h2 class="text-2xl font-bold mb-4"><?= e($categoria) ?></h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($lista as $produto): ?>
          <article id="produto-<?= $produto['id'] ?>" class="cartao scroll-mt-24">
            <img src="<?= e(caminho_imagem($produto['imagem'])) ?>" alt="<?= e($produto['nome']) ?>" width="400" height="300" loading="lazy" class="w-full h-48 object-cover rounded-xl mb-4 bg-creme">
            <h3 class="text-xl font-bold"><?= e($produto['nome']) ?></h3>
            <p class="text-sm text-castanho/80 mt-2 mb-4"><?= e($produto['descricao']) ?></p>
            <div class="mt-auto pt-3 border-t border-castanho/15">
              <p class="text-xs font-semibold uppercase tracking-wider mb-2">Tamanhos e preços:</p>
              <ul class="text-sm space-y-1">
                <?php foreach ($produto['tamanhos'] as $tamanho): ?>
                  <li class="flex justify-between">
                    <span class="font-medium"><?= e($tamanho['nome']) ?></span>
                    <span><?= formatar_preco($tamanho['preco']) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>

              <form action="carrinho.php" method="post" class="mt-4 space-y-3">
                <?= campo_csrf() ?>
                <input type="hidden" name="acao" value="adicionar">
                <div class="flex flex-wrap gap-3 items-end">
                  <?php if (count($produto['tamanhos']) > 1): ?>
                    <div class="grow min-w-32 space-y-1">
                      <label for="tamanho-<?= $produto['id'] ?>" class="rotulo">Tamanho</label>
                      <select id="tamanho-<?= $produto['id'] ?>" name="tamanho_id" class="campo">
                        <?php foreach ($produto['tamanhos'] as $tamanho): ?>
                          <option value="<?= $tamanho['id'] ?>"><?= e($tamanho['nome']) ?> · <?= formatar_preco($tamanho['preco']) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  <?php else: ?>
                    <!-- Só há um tamanho: vai escondido, não é preciso escolher -->
                    <input type="hidden" name="tamanho_id" value="<?= $produto['tamanhos'][0]['id'] ?>">
                  <?php endif; ?>
                  <div class="space-y-1">
                    <label for="quantidade-<?= $produto['id'] ?>" class="rotulo">Quantidade</label>
                    <div class="seletor-quantidade">
                      <button type="button" class="botao-quantidade" data-passo="-1" aria-label="Diminuir quantidade">−</button>
                      <input type="number" id="quantidade-<?= $produto['id'] ?>" name="quantidade" value="1" min="1" max="20" required class="campo">
                      <button type="button" class="botao-quantidade" data-passo="1" aria-label="Aumentar quantidade">+</button>
                    </div>
                  </div>
                </div>
                <button type="submit" class="botao w-full">Adicionar ao carrinho <span class="sr-only"><?= e($produto['nome']) ?></span></button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>
</div>

<?php require 'includes/rodape.php'; ?>
