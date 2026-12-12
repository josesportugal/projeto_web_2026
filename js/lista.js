/* LISTAS COM FILTROS */

const lista = document.getElementById("lista");
const tipo = lista.dataset.tipo;
const servico = lista.dataset.servico;
const pagina = tipo + ".html";

const campoPesquisa = document.getElementById("pesquisa");
const campoPreco = document.getElementById("filtro-preco");
const selects = document.querySelectorAll("select[data-filtro]");

let itens = [];


/* ---------- 1. Carregar os dados do servidor ---------- */

async function carregar() {
  try {
    const resposta = await fetch(PASTA_PHP + tipo + ".php");
    itens = await resposta.json();
  } catch (erro) {
    document.getElementById("contador").textContent = "Não foi possível carregar os dados. Tenta mais tarde.";
    return;
  }

  let html = "";
  for (const item of itens) {
    html += htmlCartao(item, pagina, "h2");
  }
  lista.innerHTML = html;

  prepararFiltros();

  const textoDoEndereco = new URLSearchParams(window.location.search).get("q");
  if (textoDoEndereco) {
    campoPesquisa.value = textoDoEndereco;
  }

  filtrar();
  mostrarVista();
}


/* ---------- 2. Opções dos filtros, a partir dos dados ---------- */

function prepararFiltros() {
  for (const select of selects) {
    const valores = [];
    for (const item of itens) {
      const valor = item.filtros[select.dataset.filtro];
      if (!valores.includes(valor)) {
        valores.push(valor);
      }
    }
    valores.sort();
    for (const valor of valores) {
      select.innerHTML += `<option>${valor}</option>`;
    }
  }

  let maisCaro = 0;
  for (const item of itens) {
    if (item.preco > maisCaro) maisCaro = item.preco;
  }
  campoPreco.max = maisCaro;
  campoPreco.value = maisCaro;
}


/* ---------- 3. Filtrar ---------- */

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


/* ---------- 4. Lista ou detalhe ---------- */

function mostrarVista() {
  const id = Number(window.location.hash.replace("#item-", ""));

  let escolhido = null;
  for (const item of itens) {
    if (item.id === id) {
      escolhido = item;
    }
  }

  if (escolhido !== null) {
    document.getElementById("vista-detalhe").innerHTML = htmlDetalhe(escolhido);
  }
  document.getElementById("vista-lista").hidden = (escolhido !== null);
  document.getElementById("vista-detalhe").hidden = (escolhido === null);
  window.scrollTo(0, 0);
}

function htmlDetalhe(item) {
  let linhas = "";
  for (const titulo in item.detalhes) {
    linhas += `<tr><th>${titulo}</th><td>${item.detalhes[titulo]}</td></tr>`;
  }

  return `
    <div class="grelha-2">
      <div class="detalhe-foto">
        <img src="../${item.imagem}" alt="${item.nome}">
      </div>
      <div class="detalhe-info">
        <h2>${item.nome}</h2>
        <p>${item.descricao}</p>
        <span class="preco">${item.preco} € / ${item.unidade}</span>
        <table class="tabela-info"><tbody>${linhas}</tbody></table>
        <a class="btn btn-verde" href="reservas.html?servico=${servico}&item=${item.id}">Reservar</a>
      </div>
    </div>`;
}

window.addEventListener("hashchange", mostrarVista);


carregar();
