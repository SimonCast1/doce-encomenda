<?php
require 'includes/funcoes.php';

$titulo_pagina = 'Contactos';
$descricao_pagina = 'Morada, telefone, email, horário e mapa da Doce Encomenda, pastelaria em Lisboa.';
$pagina_ativa = 'contactos';
require 'includes/cabecalho.php';
?>

<div class="contentor py-8">
  <h1 class="text-3xl md:text-4xl font-extrabold mb-8">Contactos</h1>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
    <div class="caixa space-y-6">
      <section>
        <h2 class="text-xl font-bold mb-2">Visita-nos</h2>
        <address class="not-italic text-castanho/90">Rua dos Doces, 12, Lisboa</address>
      </section>

      <section>
        <h2 class="text-xl font-bold mb-2">Contactos diretos</h2>
        <p class="text-castanho/90">Telefone: <a href="tel:+351210000000" class="link">+351 210 000 000</a></p>
        <p class="text-castanho/90 mt-1">Email: <a href="mailto:geral@doceencomenda.pt" class="link">geral@doceencomenda.pt</a></p>
      </section>

      <section>
        <h2 class="text-xl font-bold mb-2">Horário de funcionamento</h2>
        <p class="text-castanho/90">Segunda a Sábado: 08h às 19h</p>
        <p class="text-castanho/90">Domingo: 08h às 13h</p>
      </section>

      <section>
        <h2 class="text-xl font-bold mb-2">Redes sociais</h2>
        <p class="text-castanho/90">
          <a href="#" class="link">Instagram</a> |
          <a href="#" class="link">Facebook</a>
        </p>
      </section>
    </div>

    <div class="space-y-2">
      <div class="rounded-2xl overflow-hidden border border-castanho/10 shadow-sm">
        <iframe title="Mapa da zona da pastelaria" src="https://www.openstreetmap.org/export/embed.html?bbox=-9.1500%2C38.7050%2C-9.1250%2C38.7220&amp;layer=mapnik&amp;marker=38.7139%2C-9.1394" loading="lazy" class="w-full h-80 lg:h-[420px] border-0"></iframe>
      </div>
      <p class="text-xs text-castanho/70 italic text-center">
        Morada fictícia: o mapa mostra apenas a zona do Rossio, em Lisboa
      </p>
    </div>
  </div>
</div>

<?php require 'includes/rodape.php'; ?>
