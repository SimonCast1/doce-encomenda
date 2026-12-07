<?php
require '../includes/bd.php';
require '../includes/funcoes.php';

// Quem já tem sessão iniciada vai diretamente para as encomendas
if (isset($_SESSION['admin_id'])) {
  header('Location: index.php');
  exit;
}

$utilizador = trim($_POST['utilizador'] ?? '');
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $consulta = $bd->prepare('SELECT * FROM administradores WHERE utilizador = ?');
  $consulta->execute([$utilizador]);
  $admin = $consulta->fetch();

  // password_verify() compara a password escrita com o hash guardado na base de dados
  if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
    // Novo id de sessão depois do login, para ninguém reaproveitar um id de sessão antigo
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_utilizador'] = $admin['utilizador'];
    header('Location: index.php');
    exit;
  }
  // Mensagem igual para utilizador e password errados: não se revela qual dos dois falhou
  $erro = 'Utilizador ou password incorretos.';
}

$titulo_pagina = 'Entrar';
$pagina_ativa = '';
require '../includes/admin-cabecalho.php';
?>

<div class="contentor py-12 max-w-md">
  <h1 class="text-3xl font-extrabold mb-6">Entrar na administração</h1>

  <form action="login.php" method="post" class="caixa space-y-4">
    <?= campo_csrf() ?>
    <?php if ($erro !== ''): ?>
      <p class="aviso-erro" role="alert"><?= $erro ?></p>
    <?php endif; ?>
    <div class="space-y-1">
      <label for="campo-utilizador" class="rotulo">Utilizador</label>
      <input type="text" id="campo-utilizador" name="utilizador" value="<?= e($utilizador) ?>" required autocomplete="username" class="campo">
    </div>
    <div class="space-y-1">
      <label for="campo-password" class="rotulo">Password</label>
      <input type="password" id="campo-password" name="password" required autocomplete="current-password" class="campo">
    </div>
    <button type="submit" class="botao w-full">Entrar</button>
  </form>

  <p class="mt-6 text-center"><a href="../index.php" class="link">Voltar ao site</a></p>
</div>

<?php require '../includes/admin-rodape.php'; ?>
