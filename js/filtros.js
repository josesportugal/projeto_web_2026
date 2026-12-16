/* LISTAS COM FILTROS (campos, cavalos e equipamento) */
/* Os cartões e as opções dos filtros já vêm feitos do servidor (PHP).
   Aqui fica só a interação: filtrar sem recarregar a página. */

const lista = document.getElementById("lista");
const campoPesquisa = document.getElementById("pesquisa");
const campoPreco = document.getElementById("filtro-preco");
const selects = document.querySelectorAll("select[data-filtro]");


/*  Filtrar  */

function filtrar() {
  const texto = campoPesquisa.value.trim().toLowerCase();
  const precoMaximo = Number(campoPreco.value);

  document.getElementById("valor-preco").textContent = precoMaximo + " " + campoPreco.dataset.unidade;

  let visiveis = 0;

  for (const cartao of lista.querySelectorAll(".cartao")) {
    let mostrar = true;

    if (Number(cartao.dataset.preco) > precoMaximo) {
      mostrar = false;
    }

    if (!cartao.textContent.toLowerCase().includes(texto)) {
      mostrar = false;
    }

    for (const select of selects) {
      const atributo = select.dataset.filtro;
      if (select.value !== "" && cartao.dataset[atributo] !== select.value) {
        mostrar = false;
      }
    }

    cartao.hidden = !mostrar;
    if (mostrar) {
      visiveis++;
    }
  }

  if (visiveis === 1) {
    document.getElementById("contador").textContent = "1 resultado";
  } else {
    document.getElementById("contador").textContent = visiveis + " resultados";
  }
  document.getElementById("sem-resultados").hidden = (visiveis > 0);
}

campoPesquisa.addEventListener("input", filtrar);
campoPreco.addEventListener("input", filtrar);
for (const select of selects) {
  select.addEventListener("change", filtrar);
}

document.getElementById("limpar").addEventListener("click", function () {
  campoPesquisa.value = "";
  for (const select of selects) {
    select.value = "";
  }
  campoPreco.value = campoPreco.max;
  filtrar();
});


/* Ao abrir a página: aplica o texto que veio da pesquisa rápida (ex.: cavalos.php?q=lusitano) */
filtrar();
