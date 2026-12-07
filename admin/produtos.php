<?php
require '../includes/bd.php';
require '../includes/funcoes.php';
exigir_admin();

// Ativar ou desativar um produto. Não se apagam produtos: um produto desativado
// deixa de aparecer no site, mas as encomendas antigas continuam intactas.
if (($_POST['acao'] ?? '') === 'ativar_desativar') {
  $alterar = $bd->prepare('UPDATE produtos SET ativo = 1 - ativo WHERE id = ?');
  $alterar->execute([(int)($_POST['id'] ?? 0)]);
  guardar_mensagem('Produto atualizado.');
  header('Location: produtos.php');
  exit;
}

// LEFT JOIN para aparecerem também produtos que (ainda) não tenham tamanhos
$produtos = $bd->query('
  SELECT p.*, MIN(t.preco) AS preco_minimo, COUNT(t.id) AS num_tamanhos
  FROM produtos p
  LEFT JOIN tamanhos t ON t.produto_id = p.id
  GROUP BY p.id
  ORDER BY p.categoria, p.nome
')->fetchAll();

$titulo_pagina = 'Produtos';
$pagina_ativa = 'produtos';
require '../includes/admin-cabecalho.php';
?>

<div class="contentor py-8">
  <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <h1 class="text-3xl font-extrabold">Produtos</h1>
    <a href="produto.php" class="botao">Novo produto</a>
  </div>

  <div class="caixa p-0 md:p-0 overflow-x-auto">
    <table class="tabela">
      <thead>
        <tr>
          <th scope="col"><span class="sr-only">Imagem</span></th>
          <th scope="col">Produto</th>
          <th scope="col">Categoria</th>
          <th scope="col">Preço</th>
          <th scope="col">Destaque</th>
          <th scope="col">No site</th>
          <th scope="col"><span class="sr-only">Ações</span></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produtos as $produto): ?>
          <tr<?= $produto['ativo'] ? '' : ' class="text-castanho/60"' ?>>
            <td><img src="../<?= e(caminho_imagem($produto['imagem'])) ?>" alt="" width="56" height="56" loading="lazy" class="w-14 h-14 object-cover rounded-lg bg-creme"></td>
            <td class="font-semibold"><?= e($produto['nome']) ?></td>
            <td><?= e($produto['categoria']) ?></td>
            <td class="whitespace-nowrap"><?= $produto['num_tamanhos'] > 0 ? e(texto_preco($produto)) : 'Sem tamanhos' ?></td>
            <td><?= $produto['destaque'] ? 'Sim' : 'Não' ?></td>
            <td><span class="etiqueta"><?= $produto['ativo'] ? 'Visível' : 'Escondido' ?></span></td>
            <td>
              <div class="flex flex-wrap gap-2">
                <a href="produto.php?id=<?= $produto['id'] ?>" class="botao-secundario">Editar <span class="sr-only"><?= e($produto['nome']) ?></span></a>
                <form action="produtos.php" method="post">
                  <?= campo_csrf() ?>
                  <input type="hidden" name="acao" value="ativar_desativar">
                  <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                  <button type="submit" class="botao-secundario"><?= $produto['ativo'] ? 'Esconder' : 'Mostrar' ?> <span class="sr-only"><?= e($produto['nome']) ?></span></button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require '../includes/admin-rodape.php'; ?>
