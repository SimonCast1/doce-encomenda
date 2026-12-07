<?php
// Tailwind e estilos próprios, partilhados pelo site e pela área de administração
?>
<!-- Tailwind CSS 4 por CDN, com a versão fixa -->
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<!-- Paleta do projeto e classes próprias para os elementos que se repetem em várias páginas -->
<style type="text/tailwindcss">
  @theme {
    --color-creme: #FFF7EF;
    --color-bege: #F3E4D3;
    --color-castanho: #3E2723;
    --color-framboesa: #B5485D;
    /* Tom mais escuro para o hover dos botões e para texto em framboesa sobre o bege:
       com o framboesa normal o contraste ficava abaixo de 4.5:1 */
    --color-framboesa-escura: #963649;
    --color-erro: #9B1C1C;
    --font-sans: "Segoe UI", system-ui, Arial, sans-serif;
  }

  /* Foco visível igual em todo o site (navegação por teclado) */
  :focus-visible {
    @apply outline-3 outline-solid outline-framboesa outline-offset-2;
  }

  .contentor {
    @apply max-w-6xl mx-auto px-4 sm:px-6;
  }

  .botao {
    @apply inline-flex items-center justify-center min-h-11 px-6 py-2 bg-framboesa text-creme font-semibold rounded-xl hover:bg-framboesa-escura active:scale-95 transition motion-reduce:transition-none;
  }

  .botao-secundario {
    @apply inline-flex items-center justify-center min-h-11 px-4 py-2 border border-castanho/30 bg-creme text-castanho font-medium rounded-xl hover:bg-castanho hover:text-creme transition motion-reduce:transition-none;
  }

  .caixa {
    @apply bg-bege rounded-2xl border border-castanho/10 p-6 md:p-8;
  }

  .cartao {
    @apply flex flex-col bg-bege rounded-2xl border border-castanho/10 shadow-sm p-5;
  }

  .rotulo {
    @apply block text-sm font-semibold text-castanho;
  }

  /* Borda a 60% para ter contraste de pelo menos 3:1 com o fundo (regra para bordas de campos) */
  .campo {
    @apply w-full min-h-11 px-4 bg-creme text-castanho border border-castanho/60 rounded-xl;
  }

  /* Campo com erro: borda vermelha mais grossa (a mensagem em texto aparece por baixo).
     O "ring" é desenhado por fora da borda, por isso o campo não muda de tamanho. */
  .campo[aria-invalid="true"] {
    @apply border-erro ring-1 ring-erro;
  }

  .erro-campo {
    @apply text-sm font-semibold text-erro;
  }

  /* Texto de ajuda por baixo de um campo (exemplos, limites, contador de caracteres) */
  .ajuda-campo {
    @apply text-sm text-castanho/80;
  }

  /* Quantidade com botões - e + de cada lado; o campo do meio fica estreito e centrado */
  .seletor-quantidade {
    @apply flex items-center gap-1;
  }

  .seletor-quantidade .campo {
    @apply w-16 px-1 text-center;
  }

  .botao-quantidade {
    @apply shrink-0 w-11 h-11 rounded-xl border border-castanho/30 bg-creme text-xl font-bold text-castanho hover:bg-castanho hover:text-creme;
  }

  /* Opção de escolha (radio) em caixa: toda a caixa é clicável e fica marcada quando escolhida */
  .opcao {
    @apply flex gap-3 items-start p-4 rounded-xl border border-castanho/20 bg-creme cursor-pointer has-checked:border-framboesa has-checked:ring-1 has-checked:ring-framboesa;
  }

  .link {
    @apply font-medium text-framboesa-escura underline hover:no-underline;
  }

  .link-menu {
    @apply flex items-center whitespace-nowrap min-h-11 px-3 py-2 font-medium rounded-md text-castanho hover:text-framboesa transition motion-reduce:transition-none;
  }

  .link-menu[aria-current="page"] {
    @apply text-framboesa font-semibold border-b-2 border-framboesa;
  }

  .link-rodape {
    @apply inline-flex items-center min-h-11 underline hover:text-framboesa-escura;
  }

  .aviso-sucesso {
    @apply p-4 rounded-xl border border-green-700 bg-green-50 text-green-800 font-semibold;
  }

  .aviso-erro {
    @apply p-4 rounded-xl border border-erro bg-creme text-erro font-semibold;
  }

  /* Tabelas da área de administração */
  .tabela {
    @apply w-full text-left text-sm;
  }

  .tabela th {
    @apply px-3 py-2 font-semibold border-b-2 border-castanho/20 whitespace-nowrap;
  }

  .tabela td {
    @apply px-3 py-2 border-b border-castanho/10 align-top;
  }

  /* Etiqueta com o estado de uma encomenda */
  .etiqueta {
    @apply inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-creme border border-castanho/20 whitespace-nowrap;
  }
</style>
