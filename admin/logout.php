<?php
require '../includes/funcoes.php';

// Termina a sessão do administrador (o carrinho de quem estiver a usar o site não é apagado)
unset($_SESSION['admin_id'], $_SESSION['admin_utilizador']);
guardar_mensagem('Sessão terminada.');
header('Location: login.php');
exit;
