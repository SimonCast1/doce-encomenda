<?php
require 'includes/funcoes.php';
require 'includes/bolo-opcoes.php';

// Escolha que aparece marcada quando se abre a página
$escolha = ['tamanho' => '1kg', 'massa' => 'chocolate', 'recheio' => 'brigadeiro', 'cobertura' => 'ganache'];
$decoracoes = [];
$mensagem = '';
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach (array_keys($escolha) as $campo) {
    $escolha[$campo] = $_POST[$campo] ?? '';
  }
  // As decorações são checkboxes: chegam como uma lista (name="decoracoes[]"), ou não chegam se nenhuma estiver marcada
  $decoracoes = $_POST['decoracoes'] ?? [];
  if (!is_array($decoracoes)) {
    $decoracoes = [];
  }
  $mensagem = trim($_POST['mensagem'] ?? '');

  // Cada código tem de existir nas listas de opções (o formulário pode ter sido alterado no browser)
  if (!isset(BOLO_TAMANHOS[$escolha['tamanho']])) {
    $erros['tamanho'] = 'Escolhe o tamanho do bolo.';
  }
  if (!isset(BOLO_MASSAS[$escolha['massa']])) {
    $erros['massa'] = 'Escolhe a massa.';
  }
  if (!isset(BOLO_RECHEIOS[$escolha['recheio']])) {
    $erros['recheio'] = 'Escolhe o recheio.';
  }
  if (!isset(BOLO_COBERTURAS[$escolha['cobertura']])) {
    $erros['cobertura'] = 'Escolhe a cobertura.';
  }
  foreach ($decoracoes as $codigo) {
    if (!isset(BOLO_DECORACOES[$codigo])) {
      $erros['decoracoes'] = 'Escolhe as decorações da lista.';
    }
  }

  if (mb_strlen($mensagem) > 40) {
    $erros['mensagem'] = 'A mensagem pode ter no máximo 40 caracteres.';
  } elseif ($mensagem === '' && in_array('topo', $decoracoes, true)) {
    $erros['mensagem'] = 'Escreve o nome que vai no topo do bolo.';
  }

  if (count($erros) === 0) {
    // Descrição que aparece no carrinho, na encomenda e no admin, com tudo o que o cliente escolheu
    $partes = [
      'Bolo personalizado',
      BOLO_TAMANHOS[$escolha['tamanho']]['nome'],
      'Massa: ' . BOLO_MASSAS[$escolha['massa']]['nome'],
      'Recheio: ' . BOLO_RECHEIOS[$escolha['recheio']]['nome'],
      'Cobertura: ' . BOLO_COBERTURAS[$escolha['cobertura']]['nome']
    ];
    $nomes_decoracoes = [];
    foreach ($decoracoes as $codigo) {
      $nomes_decoracoes[] = BOLO_DECORACOES[$codigo]['nome'];
    }
    if (count($nomes_decoracoes) > 0) {
      $partes[] = 'Decoração: ' . implode(', ', $nomes_decoracoes);
    }
    if ($mensagem !== '') {
      $partes[] = 'Mensagem: "' . $mensagem . '"';
    }

    // Cada bolo é uma linha própria do carrinho (dois bolos podem ter escolhas diferentes),
    // por isso a chave leva um código único. Não vem do catálogo, logo não tem tamanho_id.
    $_SESSION['carrinho']['bolo-' . uniqid()] = [
      'tamanho_id' => null,
      'descricao' => implode(' · ', $partes),
      'imagem' => BOLO_IMAGEM,
      'preco' => preco_bolo($escolha, $decoracoes),
      'quantidade' => 1
    ];

    guardar_mensagem('Bolo personalizado adicionado ao carrinho.');
    header('Location: carrinho.php');
    exit;
  }
}

// Massa, recheio e cobertura mostram-se da mesma forma, por isso passam pelo mesmo ciclo
$grupos = [
  'massa' => ['titulo' => 'Massa', 'opcoes' => BOLO_MASSAS],
  'recheio' => ['titulo' => 'Recheio', 'opcoes' => BOLO_RECHEIOS],
  'cobertura' => ['titulo' => 'Cobertura', 'opcoes' => BOLO_COBERTURAS]
];

// Texto do preço de cada extra
function texto_extra($preco) {
  if ($preco > 0) {
    return '+' . formatar_preco($preco);
  }
  return 'Incluído';
}

$titulo_pagina = 'Bolo personalizado';
$descricao_pagina = 'Cria o teu bolo na Doce Encomenda: escolhe o tamanho, a massa, o recheio, a cobertura e a decoração, e vê o preço na hora.';
$pagina_ativa = 'bolo';
require 'includes/cabecalho.php';
?>

<div class="contentor py-8">
  <header class="mb-8">
    <h1 class="text-3xl md:text-4xl font-extrabold">Bolo personalizado</h1>
    <p class="text-base md:text-lg text-castanho/80 mt-2">
      Escolhe o tamanho, os sabores e a decoração. Fazemos o bolo à tua medida para aniversários, batizados ou qualquer outra festa.
    </p>
  </header>

  <?php if (count($erros) > 0): ?>
    <div class="aviso-erro mb-6" role="alert">Há escolhas por corrigir. Vê as mensagens abaixo.</div>
  <?php endif; ?>

  <!-- O preço de cada opção vai no atributo data-preco, para o JavaScript somar enquanto se escolhe.
       O preço que conta é sempre o calculado no PHP quando o formulário é enviado. -->
  <form action="bolo-personalizado.php" method="post" id="formulario-bolo" novalidate data-validar class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <?= campo_csrf() ?>
    <div class="caixa space-y-8 lg:col-span-2">
      <fieldset class="space-y-3">
        <legend class="text-xl font-bold pb-2 border-b border-castanho/15 w-full mb-4">Tamanho</legend>
        <!-- Nos radios não se pode usar aria-invalid; a mensagem de erro fica ligada só com aria-describedby -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <?php foreach (BOLO_TAMANHOS as $codigo => $tamanho): ?>
            <label class="opcao">
              <input type="radio" name="tamanho" value="<?= $codigo ?>" data-preco="<?= $tamanho['preco'] ?>" required class="mt-1 w-5 h-5 accent-framboesa"<?= $escolha['tamanho'] === $codigo ? ' checked' : '' ?> aria-describedby="erro-tamanho">
              <span>
                <span class="block font-semibold"><?= $tamanho['nome'] ?> · <?= formatar_preco($tamanho['preco']) ?></span>
                <span class="block text-sm text-castanho/80"><?= $tamanho['pessoas'] ?></span>
              </span>
            </label>
          <?php endforeach; ?>
        </div>
        <?= erro_campo($erros, 'tamanho') ?>
      </fieldset>

      <?php foreach ($grupos as $campo => $grupo): ?>
        <fieldset class="space-y-3">
          <legend class="text-xl font-bold pb-2 border-b border-castanho/15 w-full mb-4"><?= $grupo['titulo'] ?></legend>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <?php foreach ($grupo['opcoes'] as $codigo => $opcao): ?>
              <label class="opcao">
                <input type="radio" name="<?= $campo ?>" value="<?= $codigo ?>" data-preco="<?= $opcao['preco'] ?>" required class="mt-1 w-5 h-5 accent-framboesa"<?= $escolha[$campo] === $codigo ? ' checked' : '' ?> aria-describedby="erro-<?= $campo ?>">
                <span>
                  <span class="block font-semibold"><?= $opcao['nome'] ?></span>
                  <span class="block text-sm text-castanho/80"><?= texto_extra($opcao['preco']) ?></span>
                </span>
              </label>
            <?php endforeach; ?>
          </div>
          <?= erro_campo($erros, $campo) ?>
        </fieldset>
      <?php endforeach; ?>

      <fieldset class="space-y-3">
        <legend class="text-xl font-bold pb-2 border-b border-castanho/15 w-full mb-4">Decoração <span class="text-sm font-normal text-castanho/70">(opcional, podes escolher várias)</span></legend>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <?php foreach (BOLO_DECORACOES as $codigo => $decoracao): ?>
            <label class="opcao">
              <input type="checkbox" name="decoracoes[]" value="<?= $codigo ?>" data-preco="<?= $decoracao['preco'] ?>" class="mt-1 w-5 h-5 accent-framboesa"<?= in_array($codigo, $decoracoes, true) ? ' checked' : '' ?><?= attr_erro($erros, 'decoracoes') ?>>
              <span>
                <span class="block font-semibold"><?= $decoracao['nome'] ?></span>
                <span class="block text-sm text-castanho/80"><?= texto_extra($decoracao['preco']) ?></span>
              </span>
            </label>
          <?php endforeach; ?>
        </div>
        <?= erro_campo($erros, 'decoracoes') ?>

        <div class="space-y-1 pt-2">
          <label for="campo-mensagem" class="rotulo">Mensagem no bolo <span class="text-sm font-normal text-castanho/70">(opcional)</span></label>
          <!-- Com o topo de bolo escolhido, o js/main.js torna este campo obrigatório -->
          <input type="text" id="campo-mensagem" name="mensagem" value="<?= e($mensagem) ?>" maxlength="40"<?= in_array('topo', $decoracoes, true) ? ' required' : '' ?> data-contador data-erro="Escreve o nome que vai no topo do bolo." class="campo"<?= attr_erro($erros, 'mensagem', true) ?>>
          <?= erro_campo($erros, 'mensagem') ?>
          <p id="ajuda-mensagem" class="ajuda-campo">
            Por exemplo "Parabéns, Ana!". Se escolheres o topo de bolo com nome, é este o texto que usamos.
            <span id="contador-mensagem"><?= mb_strlen($mensagem) ?></span>/40 caracteres.
          </p>
        </div>
      </fieldset>
    </div>

    <aside class="caixa space-y-4 lg:sticky lg:top-24" aria-labelledby="titulo-preco">
      <img src="<?= BOLO_IMAGEM ?>" alt="Bolos decorados feitos na Doce Encomenda" width="400" height="300" loading="lazy" class="w-full h-48 object-cover rounded-xl bg-creme">
      <h2 id="titulo-preco" class="text-xl font-bold">O teu bolo</h2>
      <p class="text-lg flex justify-between">
        <span>Preço</span>
        <strong id="preco-bolo" aria-live="polite"><?= formatar_preco(preco_bolo($escolha, $decoracoes)) ?></strong>
      </p>
      <p class="text-sm text-castanho/80">
        Os bolos personalizados precisam de pelo menos 72 horas de antecedência. Se juntares outros produtos ao carrinho, esse prazo aplica-se à encomenda toda.
      </p>
      <button type="submit" class="botao w-full">Adicionar ao carrinho</button>
    </aside>
  </form>
</div>

<?php require 'includes/rodape.php'; ?>
