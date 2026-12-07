<?php
require 'includes/bd.php';
require 'includes/funcoes.php';

// Só mostra a última encomenda feita nesta sessão: assim ninguém vê encomendas de outros
// só por mudar um número no endereço
$encomenda = buscar_encomenda($bd, $_SESSION['ultima_encomenda'] ?? 0);
if (!$encomenda) {
  header('Location: index.php');
  exit;
}

$titulo_pagina = 'Encomenda registada';
$descricao_pagina = 'Confirmação da tua encomenda na Doce Encomenda.';
$pagina_ativa = '';
require 'includes/cabecalho.php';
?>

<div class="contentor py-8 max-w-3xl">
  <h1 class="text-3xl md:text-4xl font-extrabold mb-2">Obrigado, <?= e($encomenda['nome']) ?>!</h1>
  <p class="text-lg text-castanho/80 mb-8">
    A tua encomenda n.º <strong><?= $encomenda['id'] ?></strong> foi registada.
    Guarda este número: com ele e o teu telefone podes <a href="acompanhar.php" class="link">acompanhar a encomenda</a>.
  </p>

  <div class="caixa">
    <?php require 'includes/resumo-encomenda.php'; ?>
  </div>
</div>

<?php require 'includes/rodape.php'; ?>
