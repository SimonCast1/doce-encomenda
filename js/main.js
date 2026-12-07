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

// ---------- Produtos: ao mudar a categoria, o filtro é aplicado logo ----------
const campoCategoria = document.getElementById('campo-categoria');

if (campoCategoria) {
  campoCategoria.addEventListener('change', function () {
    campoCategoria.form.submit();
  });
}
