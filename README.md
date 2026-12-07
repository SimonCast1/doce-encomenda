# Doce Encomenda

Site de uma pastelaria de bairro em Lisboa (bolos por encomenda e doçaria tradicional). Trabalho da unidade curricular Aplicações Web (ISCAC), por Simão Castelhano e Hugo Rua.

Os dados da loja (morada, telefone, nomes da equipa) são fictícios.

## Como ver o site

O site é em PHP e precisa de um servidor com PHP 8 e a extensão `pdo_sqlite` (já vem ativa no XAMPP). Duas formas:

- **XAMPP:** copiar a pasta do projeto para `C:\xampp\htdocs\`, ligar o Apache no painel do XAMPP e abrir `http://localhost/doce-encomenda/`.
- **Servidor do PHP:** na pasta do projeto, correr `C:\xampp\php\php.exe -S localhost:8000` e abrir `http://localhost:8000`.

A base de dados (`bd/doce-encomenda.sqlite`) é criada sozinha na primeira visita, a partir de `bd/esquema.sql` e `bd/dados.sql`. Para voltar aos dados iniciais basta apagar esse ficheiro. É preciso ligação à internet para o Tailwind CSS (CDN) e o mapa.

## Área de administração

Em `admin/` (por exemplo `http://localhost:8000/admin/`). Utilizador de teste: **admin**, password **doce2026**.

- Encomendas: lista com filtro por estado e mudança de estado (pendente → paga → em preparação → pronta → levantada, ou cancelada; no pagamento na loja não há o passo "paga").
- Produtos: criar, editar (tamanhos, preços, imagem) e esconder/mostrar no site.

## Estrutura

```
index.php            página inicial (destaques e horário)
sobre.php            história, equipa e galeria
produtos.php         catálogo por categoria, com pesquisa, filtro e botão para adicionar ao carrinho
bolo-personalizado.php  bolo à medida (tamanho, massa, recheio, cobertura, decoração), com preço calculado
carrinho.php         carrinho guardado na sessão (adicionar, alterar quantidade, remover)
checkout.php         dados do cliente, levantamento e pagamento (Multibanco ou na loja); grava a encomenda
confirmacao.php      número da encomenda e referência Multibanco
acompanhar.php       estado da encomenda (com número e telefone) e cancelamento pelo cliente
contactos.php        morada, telefone, email, horário e mapa
admin/login.php      entrada na administração (logout.php termina a sessão)
admin/index.php      lista de encomendas com filtro por estado
admin/encomenda.php  detalhe de uma encomenda e mudança de estado
admin/produtos.php   lista de produtos (mostrar/esconder no site)
admin/produto.php    criar ou editar um produto, com tamanhos e imagem
includes/bd.php      ligação à base de dados SQLite (e criação na primeira visita)
includes/funcoes.php funções usadas em várias páginas
includes/bolo-opcoes.php  opções e preços do bolo personalizado
includes/cabecalho.php e rodape.php   partes comuns a todas as páginas do site
includes/admin-cabecalho.php e admin-rodape.php   partes comuns da administração
includes/estilos.php Tailwind e classes próprias (partilhado pelo site e pela administração)
includes/resumo-encomenda.php         resumo de uma encomenda (confirmação, acompanhamento e admin)
bd/esquema.sql       tabelas da base de dados
bd/dados.sql         produtos iniciais
css/estilo.css       estilos extra, além do Tailwind
js/main.js           menu em mobile, validação dos formulários, botões - e +, horas de domingo, preço do bolo e confirmações
imagens/             fotografias dos produtos, equipa e galeria
docs/                mockups da Entrega 1 e esquemas (draw.io)
```

## Tecnologias

HTML5, PHP 8 com SQLite (PDO), Tailwind CSS 4 via CDN (`@tailwindcss/browser@4`), JavaScript. Site responsivo (mobile e desktop).

## Imagens

As fotografias foram geradas com IA (Google AI Studio) e comprimidas para JPG.
