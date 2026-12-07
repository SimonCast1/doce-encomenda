<?php
// Ligação à base de dados SQLite (fica toda num único ficheiro, dentro da pasta bd/)
$ficheiro_bd = __DIR__ . '/../bd/doce-encomenda.sqlite';
$bd_nova = !file_exists($ficheiro_bd);

$bd = new PDO('sqlite:' . $ficheiro_bd);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);       // erros de SQL passam a exceções
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);  // linhas como arrays ['coluna' => valor]
$bd->exec('PRAGMA foreign_keys = ON');                              // o SQLite só verifica as chaves estrangeiras com isto

// Na primeira visita o ficheiro ainda não existe: cria as tabelas e insere os dados iniciais
if ($bd_nova) {
  $bd->exec(file_get_contents(__DIR__ . '/../bd/esquema.sql'));
  $bd->exec(file_get_contents(__DIR__ . '/../bd/dados.sql'));
}
