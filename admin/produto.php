<?php
require '../includes/bd.php';
require '../includes/funcoes.php';
exigir_admin();

// A mesma página serve para criar (sem id no endereço) e para editar (produto.php?id=3)
$id = (int)($_GET['id'] ?? 0);
$produto = ['nome' => '', 'categoria' => '', 'descricao' => '', 'imagem' => '', 'destaque' => 0, 'ativo' => 1];
$linhas_tamanhos = [];

if ($id > 0) {
  $consulta = $bd->prepare('SELECT * FROM produtos WHERE id = ?');
  $consulta->execute([$id]);
  $produto = $consulta->fetch();
  if (!$produto) {
    guardar_mensagem('Esse produto não existe.', 'erro');
    header('Location: produtos.php');
    exit;
  }
  $consulta = $bd->prepare('SELECT id, nome, preco FROM tamanhos WHERE produto_id = ? ORDER BY preco');
  $consulta->execute([$id]);
  $linhas_tamanhos = $consulta->fetchAll();
}
// Duas linhas vazias para acrescentar tamanhos novos
$linhas_tamanhos[] = ['id' => '', 'nome' => '', 'preco' => ''];
$linhas_tamanhos[] = ['id' => '', 'nome' => '', 'preco' => ''];

// Imagens que já estão na pasta imagens/, para se poder escolher uma sem fazer upload
$imagens_existentes = [];
foreach (glob('../imagens/*') as $ficheiro) {
  $extensao = strtolower(pathinfo($ficheiro, PATHINFO_EXTENSION));
  if (in_array($extensao, ['jpg', 'jpeg', 'png', 'webp'], true)) {
    $imagens_existentes[] = 'imagens/' . basename($ficheiro);
  }
}

// Categorias já usadas, sugeridas no campo da categoria (pode-se escrever uma nova)
$categorias = $bd->query('SELECT DISTINCT categoria FROM produtos ORDER BY categoria')->fetchAll(PDO::FETCH_COLUMN);

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $produto['nome'] = trim($_POST['nome'] ?? '');
  $produto['categoria'] = trim($_POST['categoria'] ?? '');
  $produto['descricao'] = trim($_POST['descricao'] ?? '');
  $produto['imagem'] = $_POST['imagem'] ?? '';
  $produto['destaque'] = isset($_POST['destaque']) ? 1 : 0;  // uma checkbox não marcada não é enviada
  $produto['ativo'] = isset($_POST['ativo']) ? 1 : 0;

  if (mb_strlen($produto['nome']) < 2 || mb_strlen($produto['nome']) > 60) {
    $erros['nome'] = 'O nome tem de ter entre 2 e 60 caracteres.';
  }
  if ($produto['categoria'] === '' || mb_strlen($produto['categoria']) > 40) {
    $erros['categoria'] = 'Indica a categoria (até 40 caracteres).';
  }
  if ($produto['descricao'] === '' || mb_strlen($produto['descricao']) > 300) {
    $erros['descricao'] = 'Escreve uma descrição (até 300 caracteres).';
  }

  // Tamanhos: cada linha traz id (vazio nas novas), nome, preço e, nas existentes, a opção "remover"
  $linhas_tamanhos = [];
  $tamanhos_que_ficam = 0;
  foreach ($_POST['tamanhos'] ?? [] as $linha) {
    $id_tamanho = (int)($linha['id'] ?? 0);
    $linha = [
      'id' => $id_tamanho > 0 ? $id_tamanho : '',
      'nome' => trim($linha['nome'] ?? ''),
      'preco' => str_replace(',', '.', trim($linha['preco'] ?? '')),  // aceita 2,50 e 2.50
      'remover' => isset($linha['remover'])
    ];
    $linhas_tamanhos[] = $linha;

    if ($linha['id'] === '' && $linha['nome'] === '' && $linha['preco'] === '') {
      continue;  // linha nova deixada em branco
    }
    if ($linha['remover']) {
      continue;
    }
    if ($linha['nome'] === '' || !is_numeric($linha['preco']) || $linha['preco'] <= 0) {
      $erros['tamanhos'] = 'Cada tamanho precisa de um nome e de um preço maior que zero.';
    }
    $tamanhos_que_ficam++;
  }
  if ($tamanhos_que_ficam === 0) {
    $erros['tamanhos'] = 'O produto precisa de pelo menos um tamanho com preço.';
  }

  // Imagem: um ficheiro novo enviado tem prioridade sobre a imagem escolhida da lista
  $envio = $_FILES['nova_imagem'] ?? null;
  $tipos_aceites = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
  $extensao_nova = '';
  if ($envio && $envio['error'] !== UPLOAD_ERR_NO_FILE) {
    // getimagesize() lê o conteúdo do ficheiro: assim não se aceita um ficheiro qualquer só porque se chama .jpg
    $info = $envio['error'] === UPLOAD_ERR_OK ? getimagesize($envio['tmp_name']) : false;
    if (!$info || !isset($tipos_aceites[$info['mime']])) {
      $erros['imagem'] = 'A imagem tem de ser JPG, PNG ou WebP.';
    } elseif ($envio['size'] > 2 * 1024 * 1024) {
      $erros['imagem'] = 'A imagem pode ter no máximo 2 MB.';
    } else {
      $extensao_nova = $tipos_aceites[$info['mime']];
    }
  } elseif (!in_array($produto['imagem'], $imagens_existentes, true)) {
    $erros['imagem'] = 'Escolhe uma imagem da lista ou envia uma nova.';
  }

  if (count($erros) === 0) {
    if ($extensao_nova !== '') {
      // Nome único para não substituir nenhuma imagem que já exista
      $produto['imagem'] = 'imagens/produto-' . time() . '.' . $extensao_nova;
      move_uploaded_file($envio['tmp_name'], '../' . $produto['imagem']);
    }

    // Produto e tamanhos são gravados juntos numa transação
    $bd->beginTransaction();

    $dados = [$produto['nome'], $produto['categoria'], $produto['descricao'], $produto['imagem'], $produto['destaque'], $produto['ativo']];
    if ($id === 0) {
      $guardar = $bd->prepare('INSERT INTO produtos (nome, categoria, descricao, imagem, destaque, ativo) VALUES (?, ?, ?, ?, ?, ?)');
      $guardar->execute($dados);
      $id = (int)$bd->lastInsertId();
    } else {
      $dados[] = $id;
      $guardar = $bd->prepare('UPDATE produtos SET nome = ?, categoria = ?, descricao = ?, imagem = ?, destaque = ?, ativo = ? WHERE id = ?');
      $guardar->execute($dados);
    }

    // Em todas as instruções dos tamanhos existentes vai "AND produto_id = ?", para que um id
    // alterado no formulário nunca mexa nos tamanhos de outro produto
    $inserir = $bd->prepare('INSERT INTO tamanhos (produto_id, nome, preco) VALUES (?, ?, ?)');
    $atualizar = $bd->prepare('UPDATE tamanhos SET nome = ?, preco = ? WHERE id = ? AND produto_id = ?');
    $apagar = $bd->prepare('DELETE FROM tamanhos WHERE id = ? AND produto_id = ?');
    foreach ($linhas_tamanhos as $linha) {
      if ($linha['id'] === '') {
        if ($linha['nome'] !== '') {
          $inserir->execute([$id, $linha['nome'], $linha['preco']]);
        }
      } elseif ($linha['remover']) {
        $apagar->execute([$linha['id'], $id]);
      } else {
        $atualizar->execute([$linha['nome'], $linha['preco'], $linha['id'], $id]);
      }
    }

    $bd->commit();

    guardar_mensagem('Produto "' . $produto['nome'] . '" guardado.');
    header('Location: produtos.php');
    exit;
  }
}

$titulo_pagina = $id > 0 ? 'Editar produto' : 'Novo produto';
$pagina_ativa = 'produtos';
require '../includes/admin-cabecalho.php';
?>

<div class="contentor py-8 max-w-3xl">
  <p class="mb-4"><a href="produtos.php" class="link">&larr; Voltar aos produtos</a></p>
  <h1 class="text-3xl font-extrabold mb-6"><?= $titulo_pagina ?></h1>

  <?php if (count($erros) > 0): ?>
    <div class="aviso-erro mb-6" role="alert">Há campos por corrigir. Vê as mensagens abaixo.</div>
  <?php endif; ?>

  <!-- enctype="multipart/form-data" é obrigatório para o formulário conseguir enviar ficheiros -->
  <form action="produto.php<?= $id > 0 ? '?id=' . $id : '' ?>" method="post" enctype="multipart/form-data" novalidate class="caixa space-y-8">
    <?= campo_csrf() ?>
    <fieldset class="space-y-4">
      <legend class="text-xl font-bold pb-2 border-b border-castanho/15 w-full">Dados do produto</legend>
      <div class="space-y-1">
        <label for="campo-nome" class="rotulo">Nome</label>
        <input type="text" id="campo-nome" name="nome" value="<?= e($produto['nome']) ?>" required maxlength="60" class="campo"<?= attr_erro($erros, 'nome') ?>>
        <?= erro_campo($erros, 'nome') ?>
      </div>
      <div class="space-y-1">
        <label for="campo-categoria" class="rotulo">Categoria</label>
        <input type="text" id="campo-categoria" name="categoria" value="<?= e($produto['categoria']) ?>" list="lista-categorias" required maxlength="40" class="campo"<?= attr_erro($erros, 'categoria') ?>>
        <datalist id="lista-categorias">
          <?php foreach ($categorias as $categoria): ?>
            <option value="<?= e($categoria) ?>">
          <?php endforeach; ?>
        </datalist>
        <p class="text-sm text-castanho/70">Escolhe uma das sugestões ou escreve uma categoria nova.</p>
        <?= erro_campo($erros, 'categoria') ?>
      </div>
      <div class="space-y-1">
        <label for="campo-descricao" class="rotulo">Descrição</label>
        <textarea id="campo-descricao" name="descricao" rows="3" required maxlength="300" class="campo py-3"<?= attr_erro($erros, 'descricao') ?>><?= e($produto['descricao']) ?></textarea>
        <?= erro_campo($erros, 'descricao') ?>
      </div>
      <div class="flex flex-wrap gap-6">
        <label class="flex items-center gap-2 min-h-11">
          <input type="checkbox" name="destaque" value="1" class="w-5 h-5 accent-framboesa"<?= $produto['destaque'] ? ' checked' : '' ?>>
          Destaque na página inicial
        </label>
        <label class="flex items-center gap-2 min-h-11">
          <input type="checkbox" name="ativo" value="1" class="w-5 h-5 accent-framboesa"<?= $produto['ativo'] ? ' checked' : '' ?>>
          Visível no site
        </label>
      </div>
    </fieldset>

    <fieldset class="space-y-4">
      <legend class="text-xl font-bold pb-2 border-b border-castanho/15 w-full">Imagem</legend>
      <?php if ($produto['imagem'] !== ''): ?>
        <img src="../<?= e(caminho_imagem($produto['imagem'])) ?>" alt="Imagem atual do produto" width="160" height="120" class="w-40 h-30 object-cover rounded-xl bg-creme">
      <?php endif; ?>
      <div class="space-y-1">
        <label for="campo-imagem" class="rotulo">Escolher uma imagem que já existe</label>
        <select id="campo-imagem" name="imagem" class="campo"<?= attr_erro($erros, 'imagem') ?>>
          <option value="">Escolhe uma imagem</option>
          <?php foreach ($imagens_existentes as $imagem): ?>
            <option value="<?= e($imagem) ?>"<?= $imagem === $produto['imagem'] ? ' selected' : '' ?>><?= e(basename($imagem)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="space-y-1">
        <label for="campo-nova-imagem" class="rotulo">Ou enviar uma imagem nova</label>
        <input type="file" id="campo-nova-imagem" name="nova_imagem" accept="image/jpeg,image/png,image/webp" class="campo py-2"<?= attr_erro($erros, 'imagem') ?>>
        <p class="text-sm text-castanho/70">JPG, PNG ou WebP, até 2 MB. Se enviares uma imagem, é esta que fica.</p>
      </div>
      <?= erro_campo($erros, 'imagem') ?>
    </fieldset>

    <fieldset class="space-y-4">
      <legend class="text-xl font-bold pb-2 border-b border-castanho/15 w-full">Tamanhos e preços</legend>
      <p class="text-sm text-castanho/70">Preenche as linhas vazias para acrescentar tamanhos. Para mais do que dois novos, guarda e volta a editar.</p>
      <?php foreach ($linhas_tamanhos as $i => $linha): ?>
        <div class="grid grid-cols-[1fr_8rem] sm:grid-cols-[1fr_8rem_auto] gap-3 items-end">
          <input type="hidden" name="tamanhos[<?= $i ?>][id]" value="<?= $linha['id'] ?>">
          <div class="space-y-1">
            <label for="tamanho-nome-<?= $i ?>" class="rotulo">Tamanho</label>
            <input type="text" id="tamanho-nome-<?= $i ?>" name="tamanhos[<?= $i ?>][nome]" value="<?= e($linha['nome']) ?>" placeholder="Ex.: 1 kg" class="campo">
          </div>
          <div class="space-y-1">
            <label for="tamanho-preco-<?= $i ?>" class="rotulo">Preço (€)</label>
            <input type="number" id="tamanho-preco-<?= $i ?>" name="tamanhos[<?= $i ?>][preco]" value="<?= e($linha['preco']) ?>" min="0.01" step="0.01" class="campo">
          </div>
          <?php if ($linha['id'] !== ''): ?>
            <label class="flex items-center gap-2 min-h-11">
              <input type="checkbox" name="tamanhos[<?= $i ?>][remover]" value="1" class="w-5 h-5 accent-framboesa"<?= !empty($linha['remover']) ? ' checked' : '' ?>>
              Remover
            </label>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <?= erro_campo($erros, 'tamanhos') ?>
    </fieldset>

    <button type="submit" class="botao">Guardar produto</button>
  </form>
</div>

<?php require '../includes/admin-rodape.php'; ?>
