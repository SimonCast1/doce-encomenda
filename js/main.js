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

// ---------- Preço com vírgula e símbolo colado, igual à função formatar_preco() do PHP ----------
function formatarPreco(valor) {
  if (Number.isInteger(valor)) {
    return valor + '€';
  }
  return valor.toFixed(2).replace('.', ',') + '€';
}

// ---------- Bolo personalizado: o preço vai mudando enquanto se escolhem as opções ----------
// Cada opção tem o seu preço em data-preco; soma-se o das que estão marcadas
const formularioBolo = document.getElementById('formulario-bolo');
const precoBolo = document.getElementById('preco-bolo');

if (formularioBolo && precoBolo) {
  formularioBolo.addEventListener('change', function () {
    let total = 0;
    formularioBolo.querySelectorAll('input[data-preco]:checked').forEach(function (opcao) {
      total += Number(opcao.dataset.preco);
    });
    precoBolo.textContent = formatarPreco(total);
  });
}

// ---------- Filtros: ao mudar a opção, o filtro é aplicado logo ----------
// Usado na categoria dos produtos e no estado das encomendas do admin (atributo data-enviar-ao-mudar)
document.querySelectorAll('select[data-enviar-ao-mudar]').forEach(function (lista) {
  lista.addEventListener('change', function () {
    lista.form.submit();
  });
});
