<?php
require 'includes/bd.php';
require 'includes/funcoes.php';

// Produtos marcados como destaque, com o preço mais baixo e o número de tamanhos de cada um
$destaques = $bd->query('
  SELECT p.*, MIN(t.preco) AS preco_minimo, COUNT(t.id) AS num_tamanhos
  FROM produtos p
  JOIN tamanhos t ON t.produto_id = p.id
  WHERE p.destaque = 1 AND p.ativo = 1
  GROUP BY p.id
  ORDER BY p.id
  LIMIT 3
')->fetchAll();

$titulo_pagina = 'Início';
$descricao_pagina = 'Doce Encomenda: bolos por encomenda e doçaria tradicional portuguesa, com levantamento na pastelaria em Lisboa.';
$pagina_ativa = 'inicio';
require 'includes/cabecalho.php';
?>

<section class="contentor py-8 md:py-16">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center bg-bege/40 rounded-3xl p-6 md:p-12 border border-castanho/10">
    <img src="imagens/hero.webp" alt="Montra com bolos e doçaria tradicional da Doce Encomenda" width="600" height="400" fetchpriority="high" class="w-full h-64 md:h-80 object-cover rounded-2xl shadow-sm">
    <div class="space-y-4">
      <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Bolos por encomenda</h1>
      <p class="text-base md:text-lg text-castanho/80">
        Criamos bolos artesanais e doces tradicionais portugueses para os teus momentos especiais, preparados diariamente na nossa pastelaria em Lisboa.
      </p>
      <div class="pt-2 flex flex-col sm:flex-row gap-3">
        <a href="produtos.php" class="botao">Fazer encomenda</a>
        <a href="bolo-personalizado.php" class="botao-secundario">Criar bolo personalizado</a>
      </div>
    </div>
  </div>
</section>

<section class="contentor py-8">
  <h2 class="text-2xl md:text-3xl font-bold mb-6">Produtos em destaque</h2>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php foreach ($destaques as $produto): ?>
      <article class="cartao">
        <img src="<?= e(caminho_imagem($produto['imagem'])) ?>" alt="<?= e($produto['nome']) ?>" width="400" height="300" loading="lazy" class="w-full h-48 object-cover rounded-xl mb-4 bg-creme">
        <h3 class="text-xl font-bold"><?= e($produto['nome']) ?></h3>
        <p class="text-sm font-semibold text-framboesa-escura mt-1 mb-4"><?= e(texto_preco($produto)) ?></p>
        <div class="mt-auto pt-2">
          <a href="produtos.php#produto-<?= $produto['id'] ?>" class="botao-secundario w-full">Ver <span class="sr-only"><?= e($produto['nome']) ?></span></a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="contentor py-8">
  <div class="caixa text-center">
    <h2 class="text-xl md:text-2xl font-bold mb-3">Horário de funcionamento</h2>
    <p class="font-medium">Seg-Sáb 08h-19h</p>
    <p class="font-medium">Dom 08h-13h</p>
  </div>
</section>

<?php require 'includes/rodape.php'; ?>
