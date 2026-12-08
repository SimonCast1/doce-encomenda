<?php
require 'includes/bd.php';
require 'includes/funcoes.php';

// Confirma o carrinho na base de dados: desde que o produto foi adicionado, o admin pode tê-lo
// escondido ou mudado o preço. Linhas sem produto à venda saem do carrinho; os preços são atualizados.
$consulta = $bd->prepare('
  SELECT t.preco FROM tamanhos t
  JOIN produtos p ON p.id = t.produto_id
  WHERE t.id = ? AND p.ativo = 1
');
$houve_remocao = false;
foreach ($_SESSION['carrinho'] ?? [] as $chave => $linha) {
  if ($linha['tamanho_id'] === null) {
    continue;  // bolo personalizado: não vem do catálogo
  }
  $consulta->execute([$linha['tamanho_id']]);
  $preco_atual = $consulta->fetchColumn();
  if ($preco_atual === false) {
    unset($_SESSION['carrinho'][$chave]);
    guardar_mensagem($linha['descricao'] . ' deixou de estar disponível e saiu do carrinho.', 'erro');
    $houve_remocao = true;
  } else {
    $_SESSION['carrinho'][$chave]['preco'] = $preco_atual;
  }
}

// Sem produtos no carrinho não há nada para encomendar
$carrinho = $_SESSION['carrinho'] ?? [];
if (count($carrinho) === 0) {
  header('Location: carrinho.php');
  exit;
}

// Se saiu alguma linha, não se grava nada: a página abre outra vez para o cliente rever o resumo
if ($houve_remocao) {
  header('Location: checkout.php');
  exit;
}

// Valores do formulário (vazios na primeira visita; preenchidos se houver erros, para não se perder o que foi escrito)
$v = [];
foreach (['data', 'hora', 'nome', 'telefone', 'email', 'observacoes', 'pagamento'] as $campo) {
  $v[$campo] = trim($_POST[$campo] ?? '');
}

$erros = [];
$antecedencia = horas_antecedencia();  // 48 horas, ou 72 se houver um bolo personalizado no carrinho
$data_minima = new DateTime('+' . $antecedencia . ' hours');
$data_maxima = new DateTime('+3 months');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Data e hora de levantamento: primeiro cada uma tem de ser válida (31/02 não passa);
  // depois, juntas, têm de respeitar a antecedência e o horário de domingo
  $data = DateTime::createFromFormat('Y-m-d', $v['data']);
  if (!$data || $data->format('Y-m-d') !== $v['data']) {
    $erros['data'] = 'Escolhe a data de levantamento.';
  }
  if (!in_array($v['hora'], horas_levantamento(false), true)) {
    $erros['hora'] = 'Escolhe a hora de levantamento.';
  }

  if (!isset($erros['data']) && !isset($erros['hora'])) {
    $levantamento = new DateTime($v['data'] . ' ' . $v['hora']);
    $domingo = $levantamento->format('w') === '0';
    if ($levantamento < $data_minima) {
      $erros['data'] = 'A encomenda tem de ser feita com pelo menos ' . $antecedencia . ' horas de antecedência.';
    } elseif ($levantamento > $data_maxima) {
      $erros['data'] = 'Só aceitamos encomendas até 3 meses de antecedência.';
    } elseif ($domingo && !in_array($v['hora'], horas_levantamento(true), true)) {
      $erros['hora'] = 'Ao domingo fechamos às 13h: escolhe uma hora até às 13:00.';
    }
  }

  if (mb_strlen($v['nome']) < 3 || mb_strlen($v['nome']) > 80) {
    $erros['nome'] = 'Escreve o teu nome (entre 3 e 80 letras).';
  }

  $telefone = normalizar_telefone($v['telefone']);
  if (!preg_match('/^[29]\d{8}$/', $telefone)) {
    $erros['telefone'] = 'Indica um telefone com 9 dígitos, por exemplo 912 345 678.';
  }

  if ($v['email'] !== '' && !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
    $erros['email'] = 'O email não parece válido. Exemplo: nome@dominio.pt';
  }

  if (mb_strlen($v['observacoes']) > 200) {
    $erros['observacoes'] = 'As observações podem ter no máximo 200 caracteres.';
  }

  if (!in_array($v['pagamento'], ['multibanco', 'loja'], true)) {
    $erros['pagamento'] = 'Escolhe como queres pagar.';
  }

  if (count($erros) === 0) {
    // Multibanco simulado: uma referência de 9 dígitos ao acaso (não há ligação a nenhum banco)
    $referencia = '';
    if ($v['pagamento'] === 'multibanco') {
      $referencia = (string)random_int(100000000, 999999999);
    }

    // Transação: a encomenda e os seus produtos são gravados todos juntos.
    // Se alguma instrução falhar a meio, o commit não chega a acontecer e nada fica gravado.
    $bd->beginTransaction();

    $inserir = $bd->prepare('
      INSERT INTO encomendas (nome, telefone, email, data_levantamento, observacoes, pagamento, referencia_mb, total)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $inserir->execute([
      $v['nome'],
      $telefone,
      $v['email'],
      $levantamento->format('Y-m-d H:i'),
      $v['observacoes'],
      $v['pagamento'],
      $referencia,
      total_carrinho()
    ]);
    $encomenda_id = (int)$bd->lastInsertId();  // id que o SQLite deu à encomenda acabada de inserir

    $inserir_item = $bd->prepare('
      INSERT INTO encomenda_itens (encomenda_id, tamanho_id, descricao, preco, quantidade)
      VALUES (?, ?, ?, ?, ?)
    ');
    foreach ($carrinho as $linha) {
      $inserir_item->execute([$encomenda_id, $linha['tamanho_id'], $linha['descricao'], $linha['preco'], $linha['quantidade']]);
    }

    $bd->commit();

    // Encomenda feita: esvazia o carrinho e guarda o número para a página de confirmação
    unset($_SESSION['carrinho']);
    $_SESSION['ultima_encomenda'] = $encomenda_id;
    $_SESSION['encomenda_consultada'] = $encomenda_id;
    header('Location: confirmacao.php');
    exit;
  }
}

$titulo_pagina = 'Finalizar encomenda';
$descricao_pagina = 'Escolhe a data de levantamento, deixa os teus contactos e escolhe como pagar a tua encomenda na Doce Encomenda.';
$pagina_ativa = 'carrinho';
require 'includes/cabecalho.php';
?>

<div class="contentor py-8">
  <header class="mb-8">
    <h1 class="text-3xl md:text-4xl font-extrabold">Finalizar encomenda</h1>
    <p class="text-base md:text-lg text-castanho/80 mt-2">
      Levantamento na pastelaria, com pelo menos <?= $antecedencia ?> horas de antecedência.
      <?php if ($antecedencia === 72): ?>
        O carrinho tem um bolo personalizado, que precisa de mais tempo.
      <?php endif; ?>
    </p>
  </header>

  <?php if (count($erros) > 0): ?>
    <div class="aviso-erro mb-6" role="alert">Há campos por corrigir. Vê as mensagens abaixo.</div>
  <?php endif; ?>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <!-- data-validar: o js/main.js valida os campos ao sair de cada um e antes do envio,
         com as mensagens de data-erro. A validação que conta é sempre a do PHP, acima. -->
    <form action="checkout.php" method="post" novalidate data-validar class="caixa space-y-8 lg:col-span-2">
      <?= campo_csrf() ?>
      <p class="text-sm">Os campos marcados com <span class="text-erro font-bold">*</span> são obrigatórios.</p>

      <fieldset class="space-y-4">
        <legend class="text-xl font-bold pb-2 border-b border-castanho/15 w-full">Levantamento</legend>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="space-y-1">
            <label for="campo-data" class="rotulo">Data <span class="text-erro">*</span></label>
            <input type="date" id="campo-data" name="data" value="<?= e($v['data']) ?>" min="<?= $data_minima->format('Y-m-d') ?>" max="<?= $data_maxima->format('Y-m-d') ?>" required data-erro="Escolhe uma data entre <?= $data_minima->format('d/m/Y') ?> e <?= $data_maxima->format('d/m/Y') ?>." class="campo"<?= attr_erro($erros, 'data', true) ?>>
            <?= erro_campo($erros, 'data') ?>
            <p id="ajuda-data" class="ajuda-campo">A partir de <?= $data_minima->format('d/m/Y') ?> (<?= $antecedencia ?> horas de antecedência).</p>
          </div>
          <div class="space-y-1">
            <label for="campo-hora" class="rotulo">Hora <span class="text-erro">*</span></label>
            <!-- Ao domingo o js/main.js esconde as horas depois das 13:00 (a loja fecha às 13h) -->
            <select id="campo-hora" name="hora" required data-erro="Escolhe a hora de levantamento." class="campo"<?= attr_erro($erros, 'hora', true) ?>>
              <option value="">Escolhe a hora</option>
              <?php foreach (horas_levantamento(false) as $hora): ?>
                <option value="<?= $hora ?>"<?= $hora === $v['hora'] ? ' selected' : '' ?>><?= $hora ?></option>
              <?php endforeach; ?>
            </select>
            <?= erro_campo($erros, 'hora') ?>
            <p id="ajuda-hora" class="ajuda-campo">Segunda a sábado até às 19:00, domingo até às 13:00.</p>
          </div>
        </div>
      </fieldset>

      <fieldset class="space-y-4">
        <legend class="text-xl font-bold pb-2 border-b border-castanho/15 w-full">Os teus dados</legend>
        <div class="space-y-1">
          <label for="campo-nome" class="rotulo">Nome <span class="text-erro">*</span></label>
          <input type="text" id="campo-nome" name="nome" value="<?= e($v['nome']) ?>" required minlength="3" maxlength="80" autocomplete="name" data-erro="Escreve o teu nome (entre 3 e 80 letras)." class="campo"<?= attr_erro($erros, 'nome') ?>>
          <?= erro_campo($erros, 'nome') ?>
        </div>
        <div class="space-y-1">
          <label for="campo-telefone" class="rotulo">Telefone <span class="text-erro">*</span></label>
          <!-- pattern: 9 dígitos a começar por 2 ou 9, com espaços opcionais e +351 opcional à frente -->
          <input type="tel" id="campo-telefone" name="telefone" value="<?= e($v['telefone']) ?>" required pattern="(\+351)? ?[29]\d{2} ?\d{3} ?\d{3}" autocomplete="tel" data-erro="Indica um telefone com 9 dígitos, por exemplo 912 345 678." class="campo"<?= attr_erro($erros, 'telefone', true) ?>>
          <?= erro_campo($erros, 'telefone') ?>
          <p id="ajuda-telefone" class="ajuda-campo">Por exemplo 912 345 678. Também serve para acompanhares a encomenda.</p>
        </div>
        <div class="space-y-1">
          <label for="campo-email" class="rotulo">Email <span class="text-sm font-normal text-castanho/70">(opcional)</span></label>
          <input type="email" id="campo-email" name="email" value="<?= e($v['email']) ?>" autocomplete="email" data-erro="O email não parece válido. Exemplo: nome@dominio.pt" class="campo"<?= attr_erro($erros, 'email', true) ?>>
          <?= erro_campo($erros, 'email') ?>
          <p id="ajuda-email" class="ajuda-campo">Por exemplo nome@dominio.pt</p>
        </div>
        <div class="space-y-1">
          <label for="campo-observacoes" class="rotulo">Observações <span class="text-sm font-normal text-castanho/70">(opcional)</span></label>
          <textarea id="campo-observacoes" name="observacoes" maxlength="200" rows="3" data-contador class="campo py-3"<?= attr_erro($erros, 'observacoes', true) ?>><?= e($v['observacoes']) ?></textarea>
          <?= erro_campo($erros, 'observacoes') ?>
          <p id="ajuda-observacoes" class="ajuda-campo">
            Alergias ou outro pedido especial.
            <span id="contador-observacoes"><?= mb_strlen($v['observacoes']) ?></span>/200 caracteres.
          </p>
        </div>
      </fieldset>

      <fieldset class="space-y-3">
        <legend class="text-xl font-bold pb-2 border-b border-castanho/15 w-full mb-4">Pagamento <span class="text-erro">*</span></legend>
        <!-- Nos radios não se pode usar aria-invalid; a mensagem de erro fica ligada só com aria-describedby -->
        <label class="opcao">
          <input type="radio" name="pagamento" value="multibanco" required data-erro="Escolhe como queres pagar." class="mt-1 w-5 h-5 accent-framboesa"<?= $v['pagamento'] === 'multibanco' ? ' checked' : '' ?> aria-describedby="erro-pagamento">
          <span>
            <span class="block font-semibold">Multibanco</span>
            <span class="block text-sm text-castanho/80">Recebes uma referência para pagar num multibanco ou no homebanking.</span>
          </span>
        </label>
        <label class="opcao">
          <input type="radio" name="pagamento" value="loja" required data-erro="Escolhe como queres pagar." class="mt-1 w-5 h-5 accent-framboesa"<?= $v['pagamento'] === 'loja' ? ' checked' : '' ?> aria-describedby="erro-pagamento">
          <span>
            <span class="block font-semibold">Na loja, ao levantar</span>
            <span class="block text-sm text-castanho/80">Pagas em dinheiro ou cartão quando vieres buscar a encomenda.</span>
          </span>
        </label>
        <?= erro_campo($erros, 'pagamento') ?>
      </fieldset>

      <button type="submit" class="botao w-full sm:w-auto">Confirmar encomenda</button>
    </form>

    <aside class="caixa space-y-4" aria-labelledby="titulo-resumo">
      <h2 id="titulo-resumo" class="text-xl font-bold">Resumo</h2>
      <ul class="space-y-2 text-sm">
        <?php foreach ($carrinho as $linha): ?>
          <li class="flex justify-between gap-4">
            <span><?= $linha['quantidade'] ?> × <?= e($linha['descricao']) ?></span>
            <span class="whitespace-nowrap"><?= formatar_preco($linha['preco'] * $linha['quantidade']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="pt-3 border-t border-castanho/15 text-lg flex justify-between">
        <span>Total</span>
        <strong><?= formatar_preco(total_carrinho()) ?></strong>
      </p>
      <a href="carrinho.php" class="link text-sm">Alterar o carrinho</a>
    </aside>
  </div>
</div>

<?php require 'includes/rodape.php'; ?>
