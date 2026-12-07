<?php
// Cabeçalho da área de administração (páginas dentro da pasta admin/).
// Os caminhos começam por ../ porque estas páginas estão uma pasta abaixo da raiz do site.
// Antes de o incluir, cada página define $titulo_pagina e $pagina_ativa.
$itens_menu = [
  'encomendas' => ['texto' => 'Encomendas', 'url' => 'index.php'],
  'produtos' => ['texto' => 'Produtos', 'url' => 'produtos.php']
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo_pagina) ?> | Administração Doce Encomenda</title>
    <meta name="description" content="Área de administração da Doce Encomenda: encomendas e produtos.">
    <!-- A área de administração não deve aparecer nos motores de pesquisa -->
    <meta name="robots" content="noindex">
    <link rel="icon" type="image/svg+xml" href="../imagens/icones/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="../imagens/icones/favicon-32.png">
    <link rel="apple-touch-icon" href="../imagens/icones/apple-touch-icon.png">

    <?php require __DIR__ . '/estilos.php'; ?>
    <link rel="stylesheet" href="../css/estilo.css">
    <script src="../js/main.js" defer></script>
  </head>
  <body class="bg-creme text-castanho min-h-screen flex flex-col antialiased">
    <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:p-3 focus:bg-framboesa focus:text-creme focus:rounded-md">
      Saltar para o conteúdo
    </a>

    <header class="bg-castanho text-creme">
      <div class="contentor py-3 flex flex-wrap items-center justify-between gap-2">
        <p class="text-lg font-bold">Doce Encomenda · Administração</p>

        <?php if (isset($_SESSION['admin_id'])): ?>
          <nav aria-label="Menu da administração">
            <ul class="flex flex-wrap items-center gap-1">
              <?php foreach ($itens_menu as $chave => $item): ?>
                <li>
                  <a href="<?= $item['url'] ?>" class="flex items-center min-h-11 px-3 rounded-md hover:underline<?= $chave === $pagina_ativa ? ' font-bold underline' : '' ?>"<?= $chave === $pagina_ativa ? ' aria-current="page"' : '' ?>><?= $item['texto'] ?></a>
                </li>
              <?php endforeach; ?>
              <li><a href="../index.php" class="flex items-center min-h-11 px-3 rounded-md hover:underline">Ver o site</a></li>
              <li><a href="logout.php" class="flex items-center min-h-11 px-3 rounded-md hover:underline">Sair (<?= e($_SESSION['admin_utilizador']) ?>)</a></li>
            </ul>
          </nav>
        <?php endif; ?>
      </div>
    </header>

    <main id="conteudo-principal" class="grow">
      <?php if (isset($_SESSION['mensagem'])): ?>
        <div class="contentor mt-6">
          <p class="aviso-<?= $_SESSION['mensagem']['tipo'] ?>" role="status"><?= e($_SESSION['mensagem']['texto']) ?></p>
        </div>
        <?php unset($_SESSION['mensagem']); ?>
      <?php endif; ?>
