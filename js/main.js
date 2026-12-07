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

// ---------- Validação dos formulários enquanto se preenchem ----------
// Só nos formulários com data-validar. As regras são as do próprio HTML (required, minlength,
// pattern, min, max...) e a mensagem é a do atributo data-erro do campo. A mensagem vai para o
// parágrafo "erro-" + nome do campo, que o PHP deixa na página (função erro_campo).
// Isto só avisa mais cedo: a validação que conta é sempre a do PHP.

// Mostra ou apaga o erro de um campo; devolve true se o campo estiver certo
function validarCampo(campo) {
  const valido = campo.validity.valid;

  // Nos radios a regra é do grupo (um deles tem de estar escolhido), por isso marcam-se todos
  let campos = [campo];
  if (campo.type === 'radio') {
    campos = campo.form.querySelectorAll('input[name="' + campo.name + '"]');
  }
  campos.forEach(function (c) {
    if (valido) {
      c.removeAttribute('aria-invalid');
    } else {
      c.setAttribute('aria-invalid', 'true');
    }
  });

  const erro = document.getElementById('erro-' + campo.name);
  if (erro) {
    erro.textContent = valido ? '' : (campo.dataset.erro || campo.validationMessage);
    erro.hidden = valido;
  }
  return valido;
}

document.querySelectorAll('form[data-validar]').forEach(function (formulario) {
  const campos = formulario.querySelectorAll('input, select, textarea');

  campos.forEach(function (campo) {
    // "change" acontece ao sair de um campo de texto que foi alterado, ou logo ao escolher
    // uma opção; assim não aparecem erros em campos onde ainda nem se escreveu
    campo.addEventListener('change', function () {
      validarCampo(campo);
    });
    // Num campo com erro, a mensagem desaparece assim que o valor fica certo
    campo.addEventListener('input', function () {
      if (campo.getAttribute('aria-invalid') === 'true') {
        validarCampo(campo);
      }
    });
  });

  // Ao enviar, valida tudo; se houver erros, não envia e põe o foco no primeiro campo errado
  formulario.addEventListener('submit', function (evento) {
    let primeiroErro = null;
    campos.forEach(function (campo) {
      if (!validarCampo(campo) && primeiroErro === null) {
        primeiroErro = campo;
      }
    });
    if (primeiroErro) {
      evento.preventDefault();
      primeiroErro.focus();
    }
  });
});

// Quando o PHP devolve a página com erros, o foco vai logo para o primeiro campo a corrigir
const campoComErro = document.querySelector('[aria-invalid="true"]');
if (campoComErro) {
  campoComErro.focus();
}

// ---------- Contador de caracteres (campos com data-contador) ----------
// Atualiza o número do elemento "contador-" + nome do campo, que está no texto de ajuda
document.querySelectorAll('[data-contador]').forEach(function (campo) {
  const contador = document.getElementById('contador-' + campo.name);
  campo.addEventListener('input', function () {
    contador.textContent = campo.value.length;
  });
});

// ---------- Botões - e + ao lado da quantidade ----------
// Cada botão tem data-passo="-1" ou "1"; stepDown() e stepUp() respeitam o min e o max do campo
document.querySelectorAll('[data-passo]').forEach(function (botao) {
  botao.addEventListener('click', function () {
    const campo = botao.parentElement.querySelector('input');
    if (botao.dataset.passo === '1') {
      campo.stepUp();
    } else {
      campo.stepDown();
    }
  });
});

// ---------- Horas de levantamento: ao domingo a loja fecha às 13h ----------
const campoData = document.getElementById('campo-data');
const campoHora = document.getElementById('campo-hora');

// Ao domingo esconde as horas depois das 12:30; nos outros dias mostra-as todas
function atualizarHoras() {
  // getDay() dá 0 ao domingo; o "T12:00" evita que o fuso horário passe a data para o dia anterior
  const domingo = campoData.value !== '' && new Date(campoData.value + 'T12:00').getDay() === 0;
  campoHora.querySelectorAll('option').forEach(function (opcao) {
    // As horas estão no formato HH:MM, por isso comparar o texto chega ("13:00" > "12:30")
    const fechado = domingo && opcao.value > '12:30';
    opcao.hidden = fechado;
    opcao.disabled = fechado;
  });
  // Se a hora que estava escolhida deixou de estar disponível, volta a "Escolhe a hora"
  if (campoHora.selectedOptions[0].disabled) {
    campoHora.value = '';
  }
}

if (campoData && campoHora) {
  campoData.addEventListener('change', atualizarHoras);
  atualizarHoras();  // também ao abrir a página (ex.: o PHP devolveu erros com a data já escolhida)
}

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
  const topo = formularioBolo.querySelector('input[value="topo"]');
  const campoMensagem = document.getElementById('campo-mensagem');

  formularioBolo.addEventListener('change', function () {
    let total = 0;
    formularioBolo.querySelectorAll('input[data-preco]:checked').forEach(function (opcao) {
      total += Number(opcao.dataset.preco);
    });
    precoBolo.textContent = formatarPreco(total);

    // O topo de bolo com nome precisa do texto: com ele escolhido, a mensagem passa a obrigatória
    campoMensagem.required = topo.checked;
    if (campoMensagem.getAttribute('aria-invalid') === 'true') {
      validarCampo(campoMensagem);
    }
  });
}

// ---------- Filtros: ao mudar a opção, o filtro é aplicado logo ----------
// Usado na categoria dos produtos e no estado das encomendas do admin (atributo data-enviar-ao-mudar)
document.querySelectorAll('select[data-enviar-ao-mudar]').forEach(function (lista) {
  lista.addEventListener('change', function () {
    lista.form.submit();
  });
});
