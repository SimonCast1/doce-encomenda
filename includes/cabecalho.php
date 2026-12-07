<?php
// Cabeçalho comum a todas as páginas.
// Antes de o incluir, cada página define $titulo_pagina, $descricao_pagina e $pagina_ativa.
$itens_menu = [
  'inicio' => ['texto' => 'Início', 'url' => 'index.php'],
  'sobre' => ['texto' => 'Sobre nós', 'url' => 'sobre.php'],
  'produtos' => ['texto' => 'Produtos', 'url' => 'produtos.php'],
  'bolo' => ['texto' => 'Bolo personalizado', 'url' => 'bolo-personalizado.php'],
  'contactos' => ['texto' => 'Contactos', 'url' => 'contactos.php']
];
?>
<!DOCTYPE html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo_pagina) ?> | Doce Encomenda</title>
    <meta name="description" content="<?= e($descricao_pagina) ?>">
    <!-- Favicon em SVG para os browsers que o aceitam, PNG para os outros e ícone para o ecrã inicial do iPhone -->
    <link rel="icon" type="image/svg+xml" href="imagens/icones/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="imagens/icones/favicon-32.png">
    <link rel="apple-touch-icon" href="imagens/icones/apple-touch-icon.png">

    <?php require __DIR__ . '/estilos.php'; ?>
    <!-- Regras complementares que não dependem do Tailwind -->
    <link rel="stylesheet" href="css/estilo.css">
    <script src="js/main.js" defer></script>
  </head>
  <body class="bg-creme text-castanho min-h-screen flex flex-col antialiased">
    <a href="#conteudo-principal" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:p-3 focus:bg-framboesa focus:text-creme focus:rounded-md">
      Saltar para o conteúdo
    </a>

    <header class="bg-creme border-b border-castanho/15 sticky top-0 z-40">
      <div class="contentor py-3 flex items-center justify-between">
        <a href="index.php" class="flex items-center min-h-11 text-lg sm:text-xl font-bold tracking-tight text-castanho hover:text-framboesa">
          Doce Encomenda
        </a>

        <!-- O menu só fica na horizontal a partir de lg (1024px): abaixo disso não cabe com o carrinho -->
        <div class="flex items-center gap-2 lg:gap-6">
          <nav id="menu-principal" aria-label="Menu principal" class="hidden lg:flex absolute lg:static top-full left-0 right-0 bg-creme lg:bg-transparent border-b lg:border-b-0 border-castanho/15 px-4 py-4 lg:p-0 shadow-md lg:shadow-none">
            <ul class="flex flex-col lg:flex-row lg:items-center gap-1 lg:gap-2 w-full lg:w-auto">
              <?php foreach ($itens_menu as $chave => $item): ?>
                <li>
                  <a href="<?= $item['url'] ?>" class="link-menu"<?= $chave === $pagina_ativa ? ' aria-current="page"' : '' ?>><?= $item['texto'] ?></a>
                </li>
              <?php endforeach; ?>
            </ul>
          </nav>

          <!-- Carrinho: fica fora do menu para estar sempre visível, também no telemóvel -->
          <a href="carrinho.php" class="link-menu gap-2 border border-castanho/20"<?= $pagina_ativa === 'carrinho' ? ' aria-current="page"' : '' ?>>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l2.4 12.2a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L20 7H6M9 20a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"></path>
            </svg>
            <!-- No telemóvel só se vê o ícone, para caber tudo numa linha; o texto continua a ser lido pelos leitores de ecrã -->
            <span class="sr-only sm:not-sr-only">Carrinho</span>
            <?php if (artigos_no_carrinho() > 0): ?>
              <span class="min-w-6 px-1.5 rounded-full bg-framboesa text-creme text-sm text-center"><?= artigos_no_carrinho() ?><span class="sr-only"> artigos</span></span>
            <?php endif; ?>
          </a>

          <!-- Botão do menu, só aparece em ecrãs pequenos -->
          <button type="button" id="botao-menu" aria-controls="menu-principal" aria-expanded="false" class="lg:hidden flex items-center gap-2 min-h-11 px-3 rounded-lg border border-castanho/20 text-castanho font-medium hover:bg-bege">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            Menu
          </button>
        </div>
      </div>
    </header>

    <main id="conteudo-principal" class="grow">
      <?php if (isset($_SESSION['mensagem'])): ?>
        <div class="contentor mt-6">
          <p class="aviso-<?= $_SESSION['mensagem']['tipo'] ?>" role="status"><?= e($_SESSION['mensagem']['texto']) ?></p>
        </div>
        <?php unset($_SESSION['mensagem']); ?>
      <?php endif; ?>
