<?php
// Opções do bolo personalizado e o que cada uma custa.
// O preço final é: preço do tamanho + extras da massa, do recheio e da cobertura + decorações escolhidas.
// Cada opção tem um código (o que o formulário envia) e o nome que aparece ao cliente.

const BOLO_TAMANHOS = [
  '1kg' => ['nome' => '1 kg', 'pessoas' => '8 a 10 pessoas', 'preco' => 24],
  '1.5kg' => ['nome' => '1,5 kg', 'pessoas' => '12 a 15 pessoas', 'preco' => 34],
  '2kg' => ['nome' => '2 kg', 'pessoas' => '16 a 20 pessoas', 'preco' => 44],
  '3kg' => ['nome' => '3 kg', 'pessoas' => '25 a 30 pessoas', 'preco' => 64]
];

const BOLO_MASSAS = [
  'chocolate' => ['nome' => 'Chocolate', 'preco' => 0],
  'baunilha' => ['nome' => 'Baunilha', 'preco' => 0],
  'limao' => ['nome' => 'Limão', 'preco' => 0],
  'cenoura' => ['nome' => 'Cenoura', 'preco' => 0],
  'red_velvet' => ['nome' => 'Red velvet', 'preco' => 3]
];

const BOLO_RECHEIOS = [
  'brigadeiro' => ['nome' => 'Brigadeiro', 'preco' => 0],
  'doce_ovos' => ['nome' => 'Doce de ovos', 'preco' => 0],
  'chocolate_branco' => ['nome' => 'Mousse de chocolate branco', 'preco' => 2],
  'frutos_vermelhos' => ['nome' => 'Frutos vermelhos', 'preco' => 3],
  'avela' => ['nome' => 'Creme de avelã', 'preco' => 3]
];

const BOLO_COBERTURAS = [
  'ganache' => ['nome' => 'Ganache de chocolate', 'preco' => 0],
  'chantilly' => ['nome' => 'Chantilly', 'preco' => 0],
  'buttercream' => ['nome' => 'Creme de manteiga', 'preco' => 4],
  'pasta_acucar' => ['nome' => 'Pasta de açúcar', 'preco' => 8]
];

const BOLO_DECORACOES = [
  'frutos_frescos' => ['nome' => 'Frutos frescos', 'preco' => 5],
  'flores' => ['nome' => 'Flores comestíveis', 'preco' => 7],
  'topo' => ['nome' => 'Topo de bolo com nome', 'preco' => 6]
];

// Imagem usada no carrinho e na página do bolo personalizado
const BOLO_IMAGEM = 'imagens/galeria-5.webp';

// Preço do bolo a partir das escolhas (as opções que não existam contam 0)
function preco_bolo($escolha, $decoracoes) {
  $preco = (BOLO_TAMANHOS[$escolha['tamanho']]['preco'] ?? 0)
    + (BOLO_MASSAS[$escolha['massa']]['preco'] ?? 0)
    + (BOLO_RECHEIOS[$escolha['recheio']]['preco'] ?? 0)
    + (BOLO_COBERTURAS[$escolha['cobertura']]['preco'] ?? 0);
  foreach ($decoracoes as $codigo) {
    $preco += BOLO_DECORACOES[$codigo]['preco'] ?? 0;
  }
  return $preco;
}
