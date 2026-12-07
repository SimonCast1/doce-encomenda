// Comportamentos do site em JavaScript (o site funciona sem eles; só melhoram a utilização)

// ---------- Menu: abrir e fechar em ecrãs pequenos ----------
const botaoMenu = document.getElementById('botao-menu');
const menuPrincipal = document.getElementById('menu-principal');

if (botaoMenu && menuPrincipal) {
  botaoMenu.addEventListener('click', function () {
    const estaAberto = botaoMenu.getAttribute('aria-expanded') === 'true';
    botaoMenu.setAttribute('aria-expanded', String(!estaAberto));
    menuPrincipal.classList.toggle('hidden');
  });
}

// ---------- Pedir confirmação antes de ações que não se podem desfazer ----------
// Basta pôr data-confirmar="pergunta" no formulário (ex.: cancelar uma encomenda)
document.querySelectorAll('form[data-confirmar]').forEach(function (formulario) {
  formulario.addEventListener('submit', function (evento) {
    if (!confirm(formulario.dataset.confirmar)) {
      evento.preventDefault();
    }
  });
});

// ---------- Filtros: ao mudar a opção, o filtro é aplicado logo ----------
// Usado na categoria dos produtos e no estado das encomendas do admin (atributo data-enviar-ao-mudar)
document.querySelectorAll('select[data-enviar-ao-mudar]').forEach(function (lista) {
  lista.addEventListener('change', function () {
    lista.form.submit();
  });
});
